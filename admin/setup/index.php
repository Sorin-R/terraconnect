<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/includes/cms/bootstrap.php';
require_once dirname(__DIR__) . '/view.php';
tc_cms_private_headers();
tc_cms_session();
$grantFile = tc_cms_private_dir() . '/owner-grant.json';
if (is_file(tc_cms_private_dir() . '/config.php')) {
    header('Location: /admin/login/');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'claim') {
    $token = (string)($_POST['token'] ?? '');
    try {
        tc_cms_check_csrf((string)($_POST['csrf'] ?? ''));
        tc_cms_locked(static function () use ($token, $grantFile) {
            $grant = is_file($grantFile) ? json_decode(file_get_contents($grantFile), true) : null;
            if (!preg_match('/^[a-f0-9]{64}$/', $token) || !$grant || !empty($grant['redeemedAt']) ||
                (int)$grant['expiresAt'] < time() || !hash_equals($grant['tokenHash'], hash('sha256', $token))) {
                throw new TcCmsError('This protected setup link is unavailable or expired.', 404);
            }
            session_regenerate_id(true);
            $_SESSION['owner_setup'] = ['id' => $grant['id'], 'email' => $grant['owner'], 'expiresAt' => min((int)$grant['expiresAt'], time() + 1800)];
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        });
        header('Location: /admin/setup/', true, 303);
        exit;
    } catch (TcCmsError $error) {
        http_response_code(404);
        tc_cms_admin_top('Setup link unavailable');
        echo '<div class="cms-admin-card"><h1>Setup link unavailable</h1><p>This link has expired or has already been opened. Request a new protected owner setup link.</p></div>';
        tc_cms_admin_bottom();
        exit;
    }
}
$setup = $_SESSION['owner_setup'] ?? null;
if (!$setup || (int)$setup['expiresAt'] < time()) {
    http_response_code(404);
    tc_cms_admin_top('Protected owner setup');
    echo '<div class="cms-admin-card"><h1>Protected owner setup</h1><p>Open the private setup link provided to the website owner.</p></div>';
    echo '<script type="application/json" id="cms-setup-state">' .
        json_encode(['csrf' => tc_cms_csrf()], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . '</script>' .
        '<script src="/scripts/cms-setup.min.js?v=20261211-carousel-smooth-loop-1" defer></script>';
    tc_cms_admin_bottom();
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        tc_cms_check_csrf((string)($_POST['csrf'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        if ($password !== (string)($_POST['confirm_password'] ?? '')) throw new TcCmsError('The passwords do not match.', 422);
        $hash = tc_cms_password_hash($password);
        $host = (string)($_POST['db_host'] ?? '127.0.0.1');
        $database = (string)($_POST['db_name'] ?? '');
        $databaseUser = (string)($_POST['db_user'] ?? '');
        $testSqlite = getenv('TC_CMS_TEST') === '1' && ($_POST['db_driver'] ?? '') === 'sqlite';
        if (!$testSqlite && (!in_array($host, ['localhost','127.0.0.1'], true) ||
            !preg_match('/^[a-zA-Z0-9_]{1,128}$/', $database) || !preg_match('/^[a-zA-Z0-9_]{1,128}$/', $databaseUser))) {
            throw new TcCmsError('Enter the Hostinger MySQL database name and username, using localhost or 127.0.0.1.', 422);
        }
        $configuration = [
            'dsn' => $testSqlite ? 'sqlite:' . tc_cms_private_dir() . '/test.sqlite' : 'mysql:host=' . $host . ';dbname=' . $database . ';charset=utf8mb4',
            'db_user' => $testSqlite ? '' : $databaseUser,
            'db_password' => $testSqlite ? '' : (string)($_POST['db_password'] ?? ''),
            'origin' => getenv('TC_CMS_TEST') === '1' ? 'http://localhost:8002' : 'https://terraconnect.co.uk',
        ];
        tc_cms_locked(static function () use ($configuration, $setup, $hash, $grantFile) {
            if (is_file(tc_cms_private_dir() . '/config.php')) throw new TcCmsError('Owner setup has already been completed.', 409);
            $grant = json_decode(file_get_contents($grantFile), true, 32, JSON_THROW_ON_ERROR);
            if (!hash_equals($grant['id'], $setup['id']) || (int)$grant['expiresAt'] < time()) throw new TcCmsError('The setup session expired.', 403);
            $pdo = tc_cms_pdo($configuration);
            tc_cms_schema($pdo);
            if ((int)$pdo->query('SELECT COUNT(*) FROM tc_cms_users')->fetchColumn() !== 0) {
                throw new TcCmsError('This database already contains an editor account. Use a new content database.', 409);
            }
            $pdo->beginTransaction();
            try {
                $pdo->prepare('INSERT INTO tc_cms_users(email,password_hash,created_at) VALUES(?,?,?)')->execute([$setup['email'],$hash,gmdate('c')]);
                $userId = (int)$pdo->lastInsertId();
                tc_cms_seed_documents($pdo);
                $pdo->commit();
                tc_cms_atomic_write(tc_cms_private_dir() . '/config.php', "<?php\nreturn " . var_export($configuration, true) . ";\n");
                tc_cms_write_snapshot($pdo);
                unlink($grantFile);
                session_regenerate_id(true);
                $_SESSION = [
                    'user_id' => $userId, 'session_version' => 1, 'authenticated_at' => time(),
                    'last_activity' => time(), 'csrf' => bin2hex(random_bytes(32)),
                ];
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                throw $exception;
            }
        });
        header('Location: /admin/', true, 303);
        exit;
    } catch (TcCmsError $exception) {
        $error = $exception->getMessage();
    } catch (Throwable $exception) {
        error_log('CMS owner setup could not complete: ' . get_class($exception));
        $error = 'Could not connect or finish setup. Check the database details and its permissions. Your public website is unchanged.';
    }
}
tc_cms_admin_top('Owner setup');
?>
<div class="cms-admin-card cms-setup-card">
    <p class="cms-eyebrow">Private owner setup</p><h1>Your editor, ready to connect.</h1>
    <p><span>This one-time setup creates the admin account for </span><strong><?= tc_cms_escape($setup['email']) ?></strong>.</p>
    <?php if ($error): ?><p role="alert" class="cms-error"><?= tc_cms_escape($error) ?></p><?php endif ?>
    <form method="post" autocomplete="off">
        <input type="hidden" name="csrf" value="<?= tc_cms_escape(tc_cms_csrf()) ?>">
        <fieldset><legend>1. Connect content storage</legend>
        <p>Create a MySQL database in Hostinger and enter its details here. These stay in private server storage, outside the website and Git repository.</p>
        <label><span>MySQL host</span><select name="db_host"><option>127.0.0.1</option><option>localhost</option></select></label>
        <label><span>Database name</span><input name="db_name" maxlength="128" required></label>
        <label><span>Database username</span><input name="db_user" maxlength="128" required></label>
        <label><span>Database password</span><input name="db_password" type="password" autocomplete="off" required></label>
        </fieldset>
        <fieldset><legend>2. Create your password</legend>
        <label><span>Password — at least 14 characters</span><input name="password" type="password" minlength="14" autocomplete="new-password" required></label>
        <label><span>Repeat password</span><input name="confirm_password" type="password" minlength="14" autocomplete="new-password" required></label>
        </fieldset>
        <button class="cms-button cms-primary" type="submit">Create my admin account</button>
    </form>
</div>
<?php tc_cms_admin_bottom(); ?>
