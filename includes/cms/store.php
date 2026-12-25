<?php
declare(strict_types=1);

final class TcCmsError extends RuntimeException {
    public int $status;
    public function __construct(string $message, int $status = 400) {
        parent::__construct($message);
        $this->status = $status;
    }
}

function tc_cms_private_dir(): string {
    return getenv('TC_CMS_PRIVATE_DIR') ?: dirname(TC_CMS_ROOT) . '/terraconnect-cms-private';
}

function tc_cms_json(array $value): string {
    return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
}

function tc_cms_atomic_write(string $file, string $value): void {
    $dir = dirname($file);
    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
        throw new RuntimeException('Private content storage is not writable.');
    }
    $tmp = $dir . '/.cms-' . bin2hex(random_bytes(12));
    $handle = fopen($tmp, 'xb');
    if (!$handle) throw new RuntimeException('Could not create a content transaction.');
    try {
        chmod($tmp, 0600);
        $offset = 0;
        while ($offset < strlen($value)) {
            $written = fwrite($handle, substr($value, $offset));
            if (!$written) throw new RuntimeException('Could not complete a content transaction.');
            $offset += $written;
        }
        if (!fflush($handle)) throw new RuntimeException('Could not flush the content transaction.');
        fclose($handle);
        $handle = null;
        if (!rename($tmp, $file)) throw new RuntimeException('Could not publish the content transaction.');
        chmod($file, 0600);
    } finally {
        if (is_resource($handle)) fclose($handle);
        if (is_file($tmp)) unlink($tmp);
    }
}

function tc_cms_locked(callable $action) {
    $dir = tc_cms_private_dir();
    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
        throw new RuntimeException('Private content storage is unavailable.');
    }
    $handle = fopen($dir . '/write.lock', 'c');
    if (!$handle) throw new RuntimeException('Content storage is busy.');
    try {
        if (!flock($handle, LOCK_EX)) throw new RuntimeException('Content storage is busy.');
        chmod($dir . '/write.lock', 0600);
        return $action();
    } finally {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}

function tc_cms_config(): ?array {
    static $loaded = false, $config = null;
    if (!$loaded) {
        $file = tc_cms_private_dir() . '/config.php';
        if (is_file($file)) $config = require $file;
        $loaded = true;
    }
    return is_array($config) ? $config : null;
}

function tc_cms_pdo(?array $configuration = null): PDO {
    static $connection = null;
    if ($configuration === null && $connection instanceof PDO) return $connection;
    $config = $configuration ?? tc_cms_config();
    if (!$config) throw new TcCmsError('The editor has not been configured.', 503);
    $dsn = $config['dsn'] ?? '';
    $local = getenv('TC_CMS_TEST') === '1';
    if (!str_starts_with($dsn, 'mysql:') && !($local && str_starts_with($dsn, 'sqlite:'))) {
        throw new RuntimeException('Unsupported content database.');
    }
    $pdo = new PDO($dsn, $config['db_user'] ?? '', $config['db_password'] ?? '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
        $pdo->exec('PRAGMA foreign_keys=ON');
        $pdo->exec('PRAGMA busy_timeout=5000');
    }
    if ($configuration === null) $connection = $pdo;
    return $pdo;
}

function tc_cms_catalog(): array {
    static $catalog = null;
    if ($catalog === null) $catalog = json_decode(file_get_contents(TC_CMS_ROOT . '/content/catalog.json'), true, 64, JSON_THROW_ON_ERROR);
    return $catalog;
}

function tc_cms_scope_fields(string $scope): array {
    static $loaded = [];
    if (!isset($loaded[$scope])) {
        $file = tc_cms_catalog()['scopes'][$scope] ?? null;
        if (!$file) throw new TcCmsError('Unknown content document.', 422);
        $loaded[$scope] = json_decode(file_get_contents(TC_CMS_ROOT . '/content/' . $file), true, 64, JSON_THROW_ON_ERROR);
    }
    return $loaded[$scope];
}

function tc_cms_registry(): array {
    $catalog = tc_cms_catalog();
    $catalog['fields'] = [];
    foreach (array_keys($catalog['scopes']) as $scope) $catalog['fields'] += tc_cms_scope_fields($scope);
    return $catalog;
}

function tc_cms_field(string $id): array {
    $scope = tc_cms_catalog()['fieldScopes'][$id] ?? '';
    $field = $scope ? (tc_cms_scope_fields($scope)[$id] ?? null) : null;
    if (!$field) throw new TcCmsError('Unknown content field.', 422);
    return $field;
}

function tc_cms_page(string $page): array {
    $record = tc_cms_catalog()['pages'][$page] ?? null;
    if (!$record) throw new TcCmsError('Unknown website page.', 404);
    return $record;
}

function tc_cms_page_fields(string $page): array {
    tc_cms_page($page);
    $fields = tc_cms_scope_fields($page);
    foreach (array_keys(tc_cms_catalog()['scopes']) as $scope) {
        if (str_starts_with($scope, 'global.')) $fields += tc_cms_scope_fields($scope);
    }
    return $fields;
}

// Resolve only requested fields on a fresh install. A published snapshot always
// takes precedence, including deliberate changes back to the original seed.
function tc_cms_default_value(string $id, array $field): string {
    static $byField = null;
    if ($byField === null) {
        $byField = [];
        $file = TC_CMS_ROOT . '/content/migrations.json';
        if (is_file($file)) {
            $data = json_decode(file_get_contents($file), true, 64, JSON_THROW_ON_ERROR);
            foreach ($data['migrations'] ?? [] as $change) $byField[$change['field']][] = $change;
        }
    }
    $value = $field['seed'];
    foreach ($byField[$id] ?? [] as $change) {
        if (!in_array($value, $change['from'], true)) continue;
        try {
            $value = tc_cms_sanitize($change['to'], $field);
        } catch (TcCmsError) {
            error_log('Invalid default for CMS field ' . $id);
        }
    }
    return $value;
}

function tc_cms_public_snapshot(): array {
    static $snapshot = null;
    if ($snapshot === null) {
        $snapshot = ['generation' => 0, 'documents' => []];
        $file = tc_cms_private_dir() . '/published.json';
        if (!is_file($file) && !is_file(tc_cms_private_dir() . '/config.php')) {
            $snapshot['useDefaults'] = true;
        } elseif (is_file($file)) {
            try {
                $data = json_decode(file_get_contents($file), true, 64, JSON_THROW_ON_ERROR);
                if (is_array($data['documents'] ?? null)) $snapshot = $data;
            } catch (Throwable $error) {
                error_log('CMS published snapshot could not be read.');
            }
        }
    }
    return $snapshot;
}

function tc_cms_schema(PDO $pdo): void {
    $mysql = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
    $auto = $mysql ? 'BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY' : 'INTEGER PRIMARY KEY AUTOINCREMENT';
    $large = $mysql ? 'LONGTEXT' : 'TEXT';
    $suffix = $mysql ? ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci' : '';
    $queries = [
        "CREATE TABLE IF NOT EXISTS tc_cms_users (id $auto, email VARCHAR(254) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, session_version INTEGER NOT NULL DEFAULT 1, active INTEGER NOT NULL DEFAULT 1, created_at VARCHAR(32) NOT NULL)$suffix",
        "CREATE TABLE IF NOT EXISTS tc_cms_documents (scope VARCHAR(128) PRIMARY KEY, revision INTEGER NOT NULL DEFAULT 0, body $large NOT NULL, updated_at VARCHAR(32) NOT NULL)$suffix",
        "CREATE TABLE IF NOT EXISTS tc_cms_revisions (id $auto, scope VARCHAR(128) NOT NULL, revision INTEGER NOT NULL, actor_id BIGINT NOT NULL, action VARCHAR(24) NOT NULL, body $large NOT NULL, created_at VARCHAR(32) NOT NULL)$suffix",
        "CREATE TABLE IF NOT EXISTS tc_cms_drafts (user_id BIGINT NOT NULL, page VARCHAR(128) NOT NULL, version INTEGER NOT NULL, body $large NOT NULL, updated_at VARCHAR(32) NOT NULL, PRIMARY KEY(user_id,page))$suffix",
        "CREATE TABLE IF NOT EXISTS tc_cms_meta (name VARCHAR(64) PRIMARY KEY, value VARCHAR(255) NOT NULL)$suffix",
        "CREATE TABLE IF NOT EXISTS tc_cms_login_limits (limit_key VARCHAR(64) PRIMARY KEY, attempts INTEGER NOT NULL, expires_at BIGINT NOT NULL)$suffix",
    ];
    foreach ($queries as $query) $pdo->exec($query);
    $statement = $pdo->prepare('SELECT value FROM tc_cms_meta WHERE name=?');
    $statement->execute(['generation']);
    if ($statement->fetchColumn() === false) {
        $pdo->prepare('INSERT INTO tc_cms_meta(name,value) VALUES(?,?)')->execute(['generation', '0']);
    }
}

function tc_cms_seed_documents(PDO $pdo): void {
    $documents = [];
    foreach (tc_cms_registry()['fields'] as $id => $field) $documents[$field['scope']][$id] = $field['seed'];
    foreach ($documents as $scope => $values) {
        $query = $pdo->prepare('SELECT scope FROM tc_cms_documents WHERE scope=?');
        $query->execute([$scope]);
        if (!$query->fetch()) {
            $body = tc_cms_json($values);
            $now = gmdate('c');
            $pdo->prepare('INSERT INTO tc_cms_documents(scope,revision,body,updated_at) VALUES(?,0,?,?)')->execute([$scope, $body, $now]);
            $pdo->prepare('INSERT INTO tc_cms_revisions(scope,revision,actor_id,action,body,created_at) VALUES(?,0,0,?,?,?)')
                ->execute([$scope, 'initial', $body, $now]);
        }
    }
}

function tc_cms_documents(PDO $pdo): array {
    $documents = [];
    foreach ($pdo->query('SELECT scope,revision,updated_at,body FROM tc_cms_documents') as $row) {
        $documents[$row['scope']] = [
            'revision' => (int)$row['revision'],
            'updatedAt' => $row['updated_at'],
            'values' => json_decode($row['body'], true, 64, JSON_THROW_ON_ERROR),
        ];
    }
    return $documents;
}

function tc_cms_write_snapshot(PDO $pdo): void {
    $generation = (int)$pdo->query("SELECT value FROM tc_cms_meta WHERE name='generation'")->fetchColumn();
    $documents = tc_cms_documents($pdo);
    // Public requests read only overrides, keeping the initial snapshot small.
    // Full published documents and every revision remain in the database.
    foreach ($documents as $scope => &$document) {
        $fields = tc_cms_scope_fields($scope);
        foreach ($document['values'] as $id => $value) {
            if (isset($fields[$id]) && $value === $fields[$id]['seed']) unset($document['values'][$id]);
        }
    }
    unset($document);
    tc_cms_atomic_write(tc_cms_private_dir() . '/published.json', tc_cms_json([
        'generation' => $generation,
        'documents' => $documents,
    ]));
}

function tc_cms_sync_snapshot(PDO $pdo): void {
    $file = tc_cms_private_dir() . '/published.json';
    $snapshot = is_file($file) ? json_decode(file_get_contents($file), true) : [];
    $generation = (int)$pdo->query("SELECT value FROM tc_cms_meta WHERE name='generation'")->fetchColumn();
    if (!is_array($snapshot['documents'] ?? null) || ($snapshot['generation'] ?? null) !== $generation) {
        tc_cms_locked(static function () use ($pdo) { tc_cms_write_snapshot($pdo); });
    }
}

function tc_cms_state(string $page, int $userId): array {
    $pdo = tc_cms_pdo();
    tc_cms_sync_snapshot($pdo);
    $fields = tc_cms_page_fields($page);
    $documents = tc_cms_documents($pdo);
    $values = $bases = [];
    foreach ($fields as $id => $field) {
        $document = $documents[$field['scope']] ?? ['revision' => 0, 'values' => []];
        $values[$id] = $document['values'][$id] ?? $field['seed'];
        $bases[$field['scope']] = $document['revision'];
    }
    $statement = $pdo->prepare('SELECT version,body,updated_at FROM tc_cms_drafts WHERE user_id=? AND page=?');
    $statement->execute([$userId, $page]);
    $draft = $statement->fetch();
    $draftBody = $draft ? json_decode($draft['body'], true, 64, JSON_THROW_ON_ERROR) : null;
    return [
        'page' => tc_cms_page($page), 'fields' => $fields, 'values' => $values, 'bases' => $bases,
        'draftVersion' => $draft ? (int)$draft['version'] : 0,
        'draft' => $draftBody,
        'draftUpdated' => $draftBody === null ? null : $draft['updated_at'],
    ];
}

function tc_cms_validate_changes(string $page, array $changes): array {
    if (count($changes) > 1000) throw new TcCmsError('Too many content changes.', 422);
    $fields = tc_cms_page_fields($page);
    $clean = [];
    foreach ($changes as $id => $value) {
        if (!is_string($id) || !isset($fields[$id]) || !is_string($value)) throw new TcCmsError('Invalid content field.', 422);
        $clean[$id] = tc_cms_sanitize($value, $fields[$id]);
    }
    return $clean;
}

function tc_cms_validate_bases(array $bases, array $changes): void {
    foreach ($bases as $scope => $revision) {
        if (!is_string($scope) || !isset(tc_cms_catalog()['scopes'][$scope]) || !is_int($revision) || $revision < 0) {
            throw new TcCmsError('Invalid publication version.', 422);
        }
    }
    foreach ($changes as $id => $_) {
        if (!isset($bases[tc_cms_field($id)['scope']])) {
            throw new TcCmsError('Missing publication version for this change.', 422);
        }
    }
}

function tc_cms_check_draft_version(PDO $pdo, string $page, int $userId, int $expectedVersion): void {
    $statement = $pdo->prepare('SELECT version FROM tc_cms_drafts WHERE user_id=? AND page=?');
    $statement->execute([$userId, $page]);
    if ((int)$statement->fetchColumn() !== $expectedVersion) {
        throw new TcCmsError('This draft changed in another tab. Reload before continuing.', 409);
    }
}

// Keep the version when clearing a draft. Otherwise a stale tab can match
// the version of a newly created draft and overwrite or discard its text.
function tc_cms_clear_draft(PDO $pdo, string $page, int $userId): void {
    $pdo->prepare('UPDATE tc_cms_drafts SET version=version+1,body=?,updated_at=? WHERE user_id=? AND page=?')
        ->execute(['null', gmdate('c'), $userId, $page]);
}

function tc_cms_discard_draft(string $page, int $userId, int $expectedVersion): void {
    tc_cms_page($page);
    tc_cms_locked(static function () use ($page, $userId, $expectedVersion): void {
        $pdo = tc_cms_pdo();
        tc_cms_check_draft_version($pdo, $page, $userId, $expectedVersion);
        tc_cms_clear_draft($pdo, $page, $userId);
    });
}

function tc_cms_save_draft(string $page, int $userId, array $changes, array $bases, int $expectedVersion): int {
    $changes = tc_cms_validate_changes($page, $changes);
    tc_cms_validate_bases($bases, $changes);
    return tc_cms_locked(static function () use ($page, $userId, $changes, $bases, $expectedVersion) {
        $pdo = tc_cms_pdo();
        tc_cms_check_draft_version($pdo, $page, $userId, $expectedVersion);
        $version = $expectedVersion + 1;
        $body = tc_cms_json(['changes' => $changes, 'bases' => $bases]);
        if ($expectedVersion === 0) {
            $pdo->prepare('INSERT INTO tc_cms_drafts(user_id,page,version,body,updated_at) VALUES(?,?,?,?,?)')
                ->execute([$userId, $page, $version, $body, gmdate('c')]);
        } else {
            $pdo->prepare('UPDATE tc_cms_drafts SET version=?,body=?,updated_at=? WHERE user_id=? AND page=?')
                ->execute([$version, $body, gmdate('c'), $userId, $page]);
        }
        return $version;
    });
}

function tc_cms_publish(string $page, int $userId, array $changes, array $bases, string $action = 'publish', ?int $expectedDraftVersion = null): array {
    $changes = tc_cms_validate_changes($page, $changes);
    tc_cms_validate_bases($bases, $changes);
    if (!$changes) throw new TcCmsError('There are no changes to publish.', 422);
    return tc_cms_locked(static function () use ($page, $userId, $changes, $bases, $action, $expectedDraftVersion) {
        $pdo = tc_cms_pdo();
        if ($expectedDraftVersion !== null) {
            tc_cms_check_draft_version($pdo, $page, $userId, $expectedDraftVersion);
        }
        $grouped = [];
        foreach ($changes as $id => $value) $grouped[tc_cms_field($id)['scope']][$id] = $value;
        ksort($grouped);
        $pdo->beginTransaction();
        try {
            foreach ($grouped as $scope => $updates) {
                $sql = 'SELECT revision,body FROM tc_cms_documents WHERE scope=?';
                if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql') $sql .= ' FOR UPDATE';
                $statement = $pdo->prepare($sql);
                $statement->execute([$scope]);
                $document = $statement->fetch();
                if (!$document || !isset($bases[$scope]) || (int)$bases[$scope] !== (int)$document['revision']) {
                    throw new TcCmsError('Published content changed in another tab. Reload to review it before publishing.', 409);
                }
                $values = array_replace(json_decode($document['body'], true, 64, JSON_THROW_ON_ERROR), $updates);
                $revision = (int)$document['revision'] + 1;
                $body = tc_cms_json($values);
                $now = gmdate('c');
                $pdo->prepare('UPDATE tc_cms_documents SET revision=?,body=?,updated_at=? WHERE scope=?')->execute([$revision, $body, $now, $scope]);
                $pdo->prepare('INSERT INTO tc_cms_revisions(scope,revision,actor_id,action,body,created_at) VALUES(?,?,?,?,?,?)')
                    ->execute([$scope, $revision, $userId, $action, $body, $now]);
            }
            $generation = (int)$pdo->query("SELECT value FROM tc_cms_meta WHERE name='generation'")->fetchColumn() + 1;
            $pdo->prepare('UPDATE tc_cms_meta SET value=? WHERE name=?')->execute([(string)$generation, 'generation']);
            tc_cms_clear_draft($pdo, $page, $userId);
            $pdo->commit();
            // One atomic file replaces every published document together.
            // A failed cache write is repaired from committed data on the next admin request.
            tc_cms_write_snapshot($pdo);
            return ['generation' => $generation, 'publishedAt' => gmdate('c')];
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
    });
}

function tc_cms_history(string $page): array {
    $scopes = array_values(array_unique(array_column(tc_cms_page_fields($page), 'scope')));
    $marks = implode(',', array_fill(0, count($scopes), '?'));
    $statement = tc_cms_pdo()->prepare("SELECT r.id,r.scope,r.revision,r.action,r.created_at,u.email FROM tc_cms_revisions r LEFT JOIN tc_cms_users u ON u.id=r.actor_id WHERE r.scope IN ($marks) ORDER BY r.id DESC LIMIT 100");
    $statement->execute($scopes);
    return $statement->fetchAll();
}

function tc_cms_restore(string $page, int $userId, int $revisionId, array $bases, ?int $expectedDraftVersion = null): array {
    $statement = tc_cms_pdo()->prepare('SELECT scope,body FROM tc_cms_revisions WHERE id=?');
    $statement->execute([$revisionId]);
    $record = $statement->fetch();
    $fields = tc_cms_page_fields($page);
    if (!$record || !in_array($record['scope'], array_column($fields, 'scope'), true)) {
        throw new TcCmsError('Revision not found for this page.', 404);
    }
    $previous = json_decode($record['body'], true, 64, JSON_THROW_ON_ERROR);
    $changes = [];
    foreach ($fields as $id => $field) {
        if ($field['scope'] === $record['scope']) $changes[$id] = $previous[$id] ?? $field['seed'];
    }
    return tc_cms_publish($page, $userId, $changes, $bases, 'restore', $expectedDraftVersion);
}

/* One-off changes to published content, listed in content/migrations.json and
   applied once by tools/cms-bootstrap.php on deploy. A change is applied only
   while the live value still equals one of its "from" values, so anything the
   owner has since edited in the CMS editor is left alone. */
function tc_cms_apply_migrations(PDO $pdo): array {
    $file = TC_CMS_ROOT . '/content/migrations.json';
    if (!is_file($file)) return [];
    $list = json_decode(file_get_contents($file), true, 64, JSON_THROW_ON_ERROR)['migrations'] ?? [];
    $done = $pdo->prepare('SELECT value FROM tc_cms_meta WHERE name=?');
    $mark = $pdo->prepare('INSERT INTO tc_cms_meta(name,value) VALUES(?,?)');
    $report = [];
    $pdo->beginTransaction();
    try {
        $changed = [];
        foreach ($list as $migration) {
            $key = 'mig:' . $migration['id'];
            if (strlen($key) > 64) throw new RuntimeException('Migration id too long: ' . $migration['id']);
            $done->execute([$key]);
            if ($done->fetchColumn() !== false) continue;
            $field = tc_cms_field($migration['field']);
            $scope = $field['scope'];
            if (!isset($changed[$scope])) {
                $query = $pdo->prepare('SELECT body FROM tc_cms_documents WHERE scope=?');
                $query->execute([$scope]);
                $body = $query->fetchColumn();
                if ($body === false) throw new RuntimeException('Missing CMS document ' . $scope);
                $changed[$scope] = ['values' => json_decode($body, true, 64, JSON_THROW_ON_ERROR), 'dirty' => false];
            }
            $current = $changed[$scope]['values'][$migration['field']] ?? $field['seed'];
            if (in_array($current, $migration['from'], true)) {
                try {
                    $changed[$scope]['values'][$migration['field']] = tc_cms_sanitize($migration['to'], $field);
                    $changed[$scope]['dirty'] = true;
                    $status = 'applied';
                } catch (TcCmsError $invalid) {
                    $status = 'invalid';
                }
            } else {
                $status = 'skipped';
            }
            $mark->execute([$key, $status . ' ' . gmdate('c')]);
            $report[$migration['id']] = $status;
        }
        $now = gmdate('c');
        $any = false;
        foreach ($changed as $scope => $document) {
            if (!$document['dirty']) continue;
            $any = true;
            $query = $pdo->prepare('SELECT revision FROM tc_cms_documents WHERE scope=?');
            $query->execute([$scope]);
            $revision = (int)$query->fetchColumn() + 1;
            $body = tc_cms_json($document['values']);
            $pdo->prepare('UPDATE tc_cms_documents SET revision=?,body=?,updated_at=? WHERE scope=?')->execute([$revision, $body, $now, $scope]);
            $pdo->prepare('INSERT INTO tc_cms_revisions(scope,revision,actor_id,action,body,created_at) VALUES(?,?,0,?,?,?)')
                ->execute([$scope, $revision, 'migration', $body, $now]);
        }
        if ($any) {
            $generation = (int)$pdo->query("SELECT value FROM tc_cms_meta WHERE name='generation'")->fetchColumn() + 1;
            $pdo->prepare('UPDATE tc_cms_meta SET value=? WHERE name=?')->execute([(string)$generation, 'generation']);
        }
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $error;
    }
    return $report;
}
