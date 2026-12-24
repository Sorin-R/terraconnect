<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli' || getenv('TC_CMS_TEST') !== '1') { http_response_code(404); exit(1); }
require_once dirname(__DIR__) . '/includes/cms/bootstrap.php';

function check(bool $condition, string $message): void {
    if (!$condition) throw new RuntimeException($message);
}
function rejects(callable $operation, int $status): void {
    try { $operation(); } catch (TcCmsError $error) { check($error->status === $status, 'Unexpected rejection status.'); return; }
    throw new RuntimeException('Unsafe or stale operation was accepted.');
}

$dir = tc_cms_private_dir();
check(!is_file($dir . '/config.php'), 'Run tests in a new, isolated private directory.');
$config = [
    'dsn' => getenv('TC_CMS_TEST_DSN') ?: 'sqlite:' . $dir . '/test.sqlite',
    'db_user' => getenv('TC_CMS_TEST_USER') ?: '',
    'db_password' => getenv('TC_CMS_TEST_PASSWORD') ?: '',
    'origin' => 'http://localhost:8002',
];
tc_cms_atomic_write($dir . '/config.php', "<?php\nreturn " . var_export($config, true) . ";\n");
$pdo = tc_cms_pdo();
tc_cms_schema($pdo);
tc_cms_seed_documents($pdo);
tc_cms_write_snapshot($pdo);
// A missing or copied social field should follow the page, and an explicit
// editor override must win without escaping twice or duplicating the tag.
$GLOBALS['tc_cms_page'] = 'home';
$GLOBALS['tc_cms_preview'] = [
    'home.f0001' => 'A revised page title',
    'home.f0002' => '',
    'home.f0004' => 'An Open Graph fallback',
    'home.f0005' => 'Research & "development"',
    'home.f0006' => '',
];
ob_start();
tc_social_card('/missing-image.webp', 'Unavailable');
$card = ob_get_clean();
foreach (['card', 'site', 'creator', 'title', 'description', 'image', 'image:alt'] as $key) {
    check(substr_count($card, 'name="twitter:' . $key . '"') === 1, "Missing or repeated Twitter $key");
}
check(str_contains($card, 'Research &amp; &quot;development&quot;'), 'Custom social title was not escaped correctly.');
check(str_contains($card, 'An Open Graph fallback'), 'Missing OG fallback.');
check(str_contains($card, '/our-services-hero.webp'), 'Missing card fallback image.');
unset($GLOBALS['tc_cms_preview'], $GLOBALS['tc_cms_page']);

$password = 'Test only ' . bin2hex(random_bytes(18));
$hash = tc_cms_password_hash($password);
check(password_verify($password, $hash) && $hash !== $password, 'Passwords must be hashed.');
rejects(fn() => tc_cms_password_hash('short'), 422);
$pdo->prepare('INSERT INTO tc_cms_users(email,password_hash,created_at) VALUES(?,?,?)')->execute(['owner@example.test', $hash, gmdate('c')]);
$uid = (int)$pdo->lastInsertId();
$page = tc_cms_state('home', $uid);
check(count(tc_cms_catalog()['pages']) === 57, 'Public page count changed.');
check(tc_cms_page('services.3d-website-design')['path'] === '/services/3d-website-design/', '3D service missing from the page catalogue.');
check(in_array('/services/3d-website-design/', tc_agent_public_paths(), true), '3D service missing from public search.');
check(in_array('/metaverse/', array_column(tc_cms_scope_fields('services.3d-website-design'), 'seed'), true), '3D service needs a link to the live hub.');
$plainId = $richId = $urlId = $globalId = null;
foreach ($page['fields'] as $id => $field) {
    if ($field['scope'] === 'home') {
        if (!$plainId && $field['kind'] === 'text' && str_starts_with($field['tag'], 'h1')) $plainId = $id;
        if (!$richId && $field['kind'] === 'rich' && $field['tag'] === 'p') $richId = $id;
        if (!$urlId && $field['kind'] === 'url') $urlId = $id;
    }
    if (!$globalId && $field['scope'] === 'global.header' && $field['attribute'] === '' && $field['kind'] === 'text') $globalId = $id;
}
check((bool)($plainId && $richId && $urlId && $globalId), 'Expected text/rich/link/global fields.');
$unsafe = '<strong onclick="alert(1)">Safe</strong><script>alert(1)</script><img src=x onerror=alert(1)><a href="javascript:alert(1)">bad link</a><em>italic</em>';
$clean = tc_cms_sanitize($unsafe, $page['fields'][$richId]);
check($clean === '<strong>Safe</strong>bad link<em>italic</em>', 'Rich HTML sanitizer failed.');
foreach (['javascript:alert(1)', 'data:text/html,x', '//evil.test', '/\\evil.test', "https://x\ny"] as $url) {
    rejects(fn() => tc_cms_sanitize($url, $page['fields'][$urlId]), 422);
}
rejects(fn() => tc_cms_validate_changes('home', ['not-a-field' => 'x']), 422);
rejects(fn() => tc_cms_validate_changes('about-us', [$plainId => 'x']), 422);
$initial = $page['values'][$plainId];
$draftChanges = [$plainId => 'Private draft heading', $richId => $unsafe, $globalId => 'Shared navigation test'];
$version = tc_cms_save_draft('home', $uid, $draftChanges, $page['bases'], 0);
check($version === 1, 'Initial draft version.');
check(tc_cms_value($plainId) === $initial, 'Private draft leaked to public content.');
rejects(fn() => tc_cms_save_draft('home', $uid, [$plainId => 'stale'], $page['bases'], 0), 409);
rejects(fn() => tc_cms_publish('home', $uid, $draftChanges, $page['bases'], 'publish', 0), 409);
$saved = tc_cms_state('home', $uid);
check($saved['draft']['changes'][$richId] === $clean, 'Draft HTML was not sanitized.');
$result = tc_cms_publish('home', $uid, $draftChanges, $page['bases'], 'publish', 1);
check($result['generation'] === 1, 'Publication generation.');
$snapshot = json_decode(file_get_contents($dir . '/published.json'), true);
check($snapshot['documents']['home']['values'][$plainId] === 'Private draft heading', 'Published snapshot mismatch.');
check($snapshot['documents']['home']['values'][$richId] === $clean, 'Published unsafe HTML.');
check(tc_cms_state('about-us', $uid)['values'][$globalId] === 'Shared navigation test', 'Global content did not update across pages.');
$published = tc_cms_state('home', $uid);
check($published['draftVersion'] === 0 && $published['draft'] === null, 'Published draft not cleared.');
rejects(fn() => tc_cms_publish('home', $uid, [$plainId => 'stale publication'], $page['bases']), 409);
check(tc_cms_state('home', $uid)['values'][$plainId] === 'Private draft heading', 'Conflict overwrote published content.');
$history = tc_cms_history('home');
$initialRevision = array_values(array_filter($history, fn($r) => $r['scope'] === 'home' && (int)$r['revision'] === 0))[0];
tc_cms_restore('home', $uid, (int)$initialRevision['id'], $published['bases'], 0);
$restored = tc_cms_state('home', $uid);
check($restored['values'][$plainId] === $initial && $restored['bases']['home'] === 2, 'Rollback must publish a new revision.');
check($restored['values'][$globalId] === 'Shared navigation test', 'Page rollback modified a separate global document.');
check(tc_cms_return_url('https://evil.test') === '/admin/' && tc_cms_return_url('/about-us/') === '/about-us/?edit=1', 'Return URL allowlist failed.');
$migrations = json_decode(file_get_contents(TC_CMS_ROOT . '/content/migrations.json'), true)['migrations'];
$h1 = null; $edited = null;
foreach ($migrations as $m) {
    // Pick an H1 that no later migration changes again, so its 'to' is the final value.
    if (!$h1 && tc_cms_field($m['field'])['tag'] === 'h1' && count(array_filter($migrations, fn($o) => $o['field'] === $m['field'])) === 1) $h1 = $m;
    if (!$edited && tc_cms_field($m['field'])['tag'] === 'title' && $m['field'] !== ($h1['field'] ?? '')) $edited = $m;
}
$web = tc_cms_state(tc_cms_field($h1['field'])['scope'], $uid);
tc_cms_publish(tc_cms_field($h1['field'])['scope'], $uid, [$h1['field'] => $h1['from'][0]], $web['bases']);
$scopeE = tc_cms_field($edited['field'])['scope'];
tc_cms_publish($scopeE, $uid, [$edited['field'] => 'Owner edited title'], tc_cms_state($scopeE, $uid)['bases']);
// New service destinations must update already-published card links, while
// preserving the owner's card copy and any subsequently customised URL.
$cardMigrations = array_values(array_filter($migrations, fn($m) => str_starts_with($m['id'], '2026-12-11-ai-page-')));
check(count($cardMigrations) === 8, 'Expected eight dedicated AI service destinations.');
$oldCardLinks = [];
foreach ($cardMigrations as $m) $oldCardLinks[$m['field']] = $m['from'][0];
$customLink = $cardMigrations[7]['field'];
$oldCardLinks[$customLink] = '/contacts/';
$oldCardLinks['home.f0042'] = 'Owner written AI card title';
tc_cms_publish('home', $uid, $oldCardLinks, tc_cms_state('home', $uid)['bases']);
foreach ($cardMigrations as $m) {
    $newScope = 'services.' . basename(trim($m['to'], '/'));
    $newFields = tc_cms_state($newScope, $uid)['fields'];
    check(count(array_filter($newFields, fn($f) => $f['scope'] === $newScope && $f['tag'] === 'summary')) === 5, 'New service FAQs must be editable.');
}
// Exercise the current production tools directory, which has a newer title than the seed.
tc_cms_publish('free-tools', $uid, [
    'free-tools.f0001' => 'Free Business Tools for Forms, Chat and Sales | Terra Connect',
], tc_cms_state('free-tools', $uid)['bases']);
$report = tc_cms_apply_migrations($pdo);
tc_cms_write_snapshot($pdo);
check(($report[$h1['id']] ?? '') === 'applied' && ($report[$edited['id']] ?? '') === 'skipped', 'Migrations must apply only over expected values.');
check(tc_cms_state($scopeE, $uid)['values'][$edited['field']] === 'Owner edited title', 'Migration overwrote an owner edit.');
check(tc_cms_state(tc_cms_field($h1['field'])['scope'], $uid)['values'][$h1['field']] === $h1['to'], 'Migration was not published.');
$afterCards = tc_cms_state('home', $uid)['values'];
foreach ($cardMigrations as $m) {
    check($afterCards[$m['field']] === ($m['field'] === $customLink ? '/contacts/' : $m['to']), 'Dedicated card URL migration failed.');
}
check($afterCards['home.f0042'] === 'Owner written AI card title', 'Card link migration changed owner-written copy.');
// Check both the fallback text and the values published by the deployment migrations.
$published = tc_cms_documents($pdo);
foreach ($migrations as $migration) {
    if (!str_starts_with($migration['id'], '2026-12-20-snippet-')) continue;
    $id = $migration['field'];
    $field = tc_cms_field($id);
    $length = preg_match_all('/./us', $migration['to']);
    check($field['tag'] === 'title' && $length >= 40 && $length <= 60, "Invalid search title for $id.");
    check(($report[$migration['id']] ?? '') === 'applied', "Title migration failed for $id.");
    check($published[$field['scope']]['values'][$id] === $migration['to'], "Wrong published title for $id.");
}
foreach (tc_cms_registry()['fields'] as $id => $field) {
    if ($field['tag'] !== 'meta' || $field['label'] !== 'description') continue;
    $value = $published[$field['scope']]['values'][$id] ?? $field['seed'];
    foreach ([$field['seed'], $value] as $description) {
        $length = preg_match_all('/./us', $description);
        check($length >= 70 && $length <= 160, "$id must have a 70-160 character description, found $length.");
    }
}
check(tc_cms_apply_migrations($pdo) === [], 'Migrations must run only once.');
$_SERVER['REMOTE_ADDR'] = '192.0.2.1';
for ($i = 0; $i < 8; $i++) rejects(fn() => tc_cms_login('wrong@example.test', 'invalid password'), 401);
rejects(fn() => tc_cms_login('wrong@example.test', 'invalid password'), 429);
echo 'CMS integration passed: ' . $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) . ', drafts, XSS, conflicts, shared content, rollback, migrations, passwords and rate limits.' . PHP_EOL;
