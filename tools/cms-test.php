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
check(getenv('TC_CMS_PRIVATE_DIR') && (!file_exists($dir) || (is_dir($dir) && count(scandir($dir)) === 2)),
    'Set TC_CMS_PRIVATE_DIR to a new, isolated private directory.');
$grantFile = $dir . '/owner-grant.json';
$token = bin2hex(random_bytes(32));
$grant = [
    'id' => bin2hex(random_bytes(16)), 'owner' => 'owner@example.test', 'expiresAt' => time() + 3600,
    'tokenHash' => hash('sha256', $token), 'sealed' => 'fixture', 'redeemedAt' => null,
];
tc_cms_atomic_write($grantFile, tc_cms_json($grant));
rejects(fn() => tc_cms_claim_setup('invalid'), 404);
$setup = tc_cms_claim_setup($token);
check($setup['email'] === $grant['owner'] && $setup['expiresAt'] <= time() + 1800, 'Setup session is not bounded.');
$consumed = json_decode(file_get_contents($grantFile), true, 32, JSON_THROW_ON_ERROR);
check(!empty($consumed['redeemedAt']) && !isset($consumed['tokenHash']) && !isset($consumed['sealed']), 'Setup grant not consumed.');
rejects(fn() => tc_cms_claim_setup($token), 404);
unlink($grantFile);
$grant['expiresAt'] = time() - 1;
tc_cms_atomic_write($grantFile, tc_cms_json($grant));
rejects(fn() => tc_cms_claim_setup($token), 404);
unlink($grantFile);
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
tc_cms_atomic_write($dir . '/published.json', tc_cms_json(['generation' => 0]));
tc_cms_sync_snapshot($pdo);
$fixture = json_decode(file_get_contents($dir . '/published.json'), true, 64, JSON_THROW_ON_ERROR);
check(isset($fixture['documents']['home']), 'Incomplete snapshot was not repaired.');
// Old snapshots stored the literal apostrophe in "We'll". The new rich text
// filter encodes it. Equivalent defaults should migrate, edited prose must stay.
$articleId = 'blog.how-to-add-a-free-ai-chat-to-your-website.f0049';
$article = tc_cms_field($articleId);
$legacy = str_replace('/terra-chat/', '/free-tools/', $article['seed']);
$fixture['documents'][$article['scope']]['values'][$articleId] = $legacy;
$customId = 'services.ai-chatbot-development.f0063';
$custom = 'The owner chose <a href="/free-tools/">our directory</a>.';
$fixture['documents'][tc_cms_field($customId)['scope']]['values'][$customId] = $custom;
tc_cms_atomic_write($dir . '/published.json', tc_cms_json($fixture));
check(tc_cms_value($articleId) === $article['seed'], 'A legacy article lost its direct product link.');
check(tc_cms_value($customId) === $custom, 'A custom directory link was changed.');
tc_cms_write_snapshot($pdo);
$_POST['email'] = ['not text'];
rejects(fn() => tc_cms_form_field('email'), 422);
unset($_POST['email']);
$validRequest = '{"action":"draft","draftVersion":0,"changes":{},"bases":{"home":0}}';
$request = tc_cms_change_request('Application/JSON; charset=utf-8', $validRequest);
check($request['changes'] === [] && $request['bases']['home'] === 0, 'Draft request did not decode.');
rejects(fn() => tc_cms_change_request('application/json-invalid', $validRequest), 415);
rejects(fn() => tc_cms_change_request('application/json', str_repeat(' ', TC_CMS_REQUEST_LIMIT + 1)), 413);
rejects(fn() => tc_cms_change_request('application/json', '{'), 400);
rejects(fn() => tc_cms_change_request('application/json', '{"action":"discard"}'), 422);
rejects(fn() => tc_cms_change_request('application/json', '{"action":"draft","draftVersion":0,"changes":[],"bases":{}}'), 422);
rejects(fn() => tc_cms_change_request('application/json', '{"action":"restore","draftVersion":0,"revisionId":"1","bases":{}}'), 422);
foreach (['0', null, false, -1, [], 1.1] as $invalidVersion) {
    rejects(fn() => tc_cms_change_request('application/json', tc_cms_json(['action' => 'discard', 'draftVersion' => $invalidVersion])), 422);
}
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
rejects(fn() => tc_cms_password_hash(str_repeat('a', 129)), 422);
rejects(fn() => tc_cms_password_hash($password . "\0"), 422);
$longPassword = str_repeat('x', 72);
check(!tc_cms_verify_password($longPassword . 'x', password_hash($longPassword, PASSWORD_BCRYPT)), 'Long bcrypt input was truncated.');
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
foreach (['javascript:alert(1)', 'data:text/html,x', '//evil.test', '/\\evil.test', "https://x\ny", 'https://', 'mailto:', 'https://user@example.test/'] as $url) {
    rejects(fn() => tc_cms_sanitize($url, $page['fields'][$urlId]), 422);
}
foreach (tc_cms_registry()['fields'] as $id => $field) {
    if ($field['kind'] === 'url') check(tc_cms_valid_url($field['seed']), "Invalid default link in $id.");
}
$GLOBALS['tc_cms_preview'] = [$richId => $unsafe, $urlId => '//invalid.test', $plainId => ['bad data']];
check(tc_cms_content($richId) === $clean, 'Legacy preview formatting was not sanitized.');
check(tc_cms_value($urlId) === $page['fields'][$urlId]['seed'], 'Invalid legacy link did not fall back to seed.');
check(tc_cms_value($plainId) === $page['fields'][$plainId]['seed'], 'Malformed field did not fall back to seed.');
unset($GLOBALS['tc_cms_preview']);
rejects(fn() => tc_cms_validate_changes('home', ['not-a-field' => 'x']), 422);
rejects(fn() => tc_cms_validate_changes('about-us', [$plainId => 'x']), 422);
$initial = $page['values'][$plainId];
$draftChanges = [$plainId => 'Private draft heading', $richId => $unsafe, $globalId => 'Shared navigation test'];
rejects(fn() => tc_cms_save_draft('home', $uid, $draftChanges, [], 0), 422);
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
check($snapshot['documents']['home']['updatedAt'] === $pdo->query("SELECT updated_at FROM tc_cms_documents WHERE scope='home'")->fetchColumn(),
    'Snapshot omitted the publication timestamp.');
check(tc_cms_state('about-us', $uid)['values'][$globalId] === 'Shared navigation test', 'Global content did not update across pages.');
$published = tc_cms_state('home', $uid);
check($published['draftVersion'] > $version && $published['draft'] === null && $published['draftUpdated'] === null,
    'Publishing must clear the draft and invalidate its previous version.');
$nextVersion = tc_cms_save_draft('home', $uid, [$plainId => 'New draft'], $published['bases'], $published['draftVersion']);
rejects(fn() => tc_cms_discard_draft('home', $uid, $version), 409);
tc_cms_discard_draft('home', $uid, $nextVersion);
$afterDiscard = tc_cms_state('home', $uid);
check($afterDiscard['draft'] === null && $afterDiscard['draftVersion'] > $nextVersion, 'Discard reused an old version.');
rejects(fn() => tc_cms_save_draft('home', $uid, $draftChanges, $published['bases'], $nextVersion), 409);
rejects(fn() => tc_cms_publish('home', $uid, [$plainId => 'stale publication'], $page['bases']), 409);
check(tc_cms_state('home', $uid)['values'][$plainId] === 'Private draft heading', 'Conflict overwrote published content.');
$history = tc_cms_history('home');
$initialRevision = array_values(array_filter($history, fn($r) => $r['scope'] === 'home' && (int)$r['revision'] === 0))[0];
tc_cms_restore('home', $uid, (int)$initialRevision['id'], $published['bases'], $afterDiscard['draftVersion']);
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
// Reproduce saved contact cards from before the hours and location update.
$contactChanges = [];
foreach ($migrations as $change) {
    if (str_starts_with($change['id'], '20261225-contact-contacts.')) {
        $contactChanges[$change['field']] = $change;
    }
}
$previous = [];
foreach (['contacts.f0016', 'contacts.f0022', 'contacts.f0024', 'contacts.f0087'] as $id) {
    $previous[$id] = $contactChanges[$id]['from'][0];
}
tc_cms_publish('contacts', $uid, $previous, tc_cms_state('contacts', $uid)['bases']);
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
foreach ($previous as $id => $_) {
    check($published['contacts']['values'][$id] === $contactChanges[$id]['to'], "Contact migration failed for $id.");
}
// A later migration may change a title again, so compare with the last applied text.
$latest = [];
foreach ($migrations as $migration) {
    if (($report[$migration['id']] ?? '') === 'applied') $latest[$migration['field']] = $migration['to'];
}
foreach ($migrations as $migration) {
    if (!str_starts_with($migration['id'], '2026-12-20-snippet-')) continue;
    $id = $migration['field'];
    $field = tc_cms_field($id);
    $length = preg_match_all('/./us', $latest[$id] ?? '');
    check($field['tag'] === 'title' && $length >= 40 && $length <= 60, "Invalid search title for $id.");
    check(($report[$migration['id']] ?? '') === 'applied', "Title migration failed for $id.");
    check($published[$field['scope']]['values'][$id] === ($latest[$id] ?? ''), "Wrong published title for $id.");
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
$pdo->exec('UPDATE tc_cms_login_limits SET expires_at=0');
session_save_path($dir);
$csrf = tc_cms_csrf();
$session = session_id();
$_SERVER['HTTP_ORIGIN'] = 'https://other.test';
rejects(fn() => tc_cms_check_csrf($csrf), 403);
$_SERVER['HTTP_ORIGIN'] = $config['origin'];
tc_cms_check_csrf($csrf);
tc_cms_login('owner@example.test', $password);
check((int)tc_cms_require_user()['id'] === $uid && session_id() !== $session, 'Sign-in did not renew the session.');
rejects(fn() => tc_cms_check_csrf($csrf), 403);
check((int)$pdo->query('SELECT COUNT(*) FROM tc_cms_login_limits')->fetchColumn() === 0, 'Expired login limits were not collected.');
tc_cms_logout();
rejects(fn() => tc_cms_require_user(), 401);
echo 'CMS integration passed: ' . $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) . ', drafts, XSS, conflicts, shared content, rollback, migrations, passwords and rate limits.' . PHP_EOL;
