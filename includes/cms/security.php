<?php
declare(strict_types=1);

function tc_cms_private_headers(): void {
    header('Cache-Control: private, no-store, max-age=0');
    header('X-Robots-Tag: noindex, nofollow, noarchive');
    header('Referrer-Policy: same-origin');
    header('Vary: Cookie');
    header('X-LiteSpeed-Cache-Control: no-cache');
    header('X-Content-Type-Options: nosniff');
}

function tc_cms_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    session_name('TC_CMS_SESSION');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/',
        'secure' => getenv('TC_CMS_TEST') !== '1',
        'httponly' => true, 'samesite' => 'Lax',
    ]);
    if (!session_start()) throw new RuntimeException('Could not start the admin session.');
    $now = time();
    if (isset($_SESSION['user_id']) && (
        $now - (int)($_SESSION['last_activity'] ?? 0) > 1800 ||
        $now - (int)($_SESSION['authenticated_at'] ?? 0) > 28800
    )) {
        $_SESSION = [];
        session_regenerate_id(true);
    }
    $_SESSION['last_activity'] = $now;
}

function tc_cms_csrf(): string {
    tc_cms_session();
    if (!isset($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function tc_cms_check_csrf(string $token): void {
    tc_cms_session();
    if (!$token || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
        throw new TcCmsError('Your security token expired. Reload the page and try again.', 403);
    }
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    $expected = tc_cms_config()['origin'] ?? (getenv('TC_CMS_TEST') === '1' ? 'http://localhost:8002' : 'https://terraconnect.co.uk');
    if ($origin && rtrim($origin, '/') !== rtrim($expected, '/')) throw new TcCmsError('Invalid request origin.', 403);
}

function tc_cms_user(): ?array {
    static $checked = false, $user = null;
    if ($checked) return $user;
    $checked = true;
    if (!isset($_COOKIE['TC_CMS_SESSION']) && session_status() !== PHP_SESSION_ACTIVE) return null;
    tc_cms_session();
    if (!isset($_SESSION['user_id']) || !tc_cms_config()) return null;
    try {
        $statement = tc_cms_pdo()->prepare('SELECT id,email,session_version FROM tc_cms_users WHERE id=? AND active=1');
        $statement->execute([(int)$_SESSION['user_id']]);
        $candidate = $statement->fetch();
        if ($candidate && (int)$candidate['session_version'] === (int)($_SESSION['session_version'] ?? 0)) {
            $user = $candidate;
        }
    } catch (Throwable $error) {
        error_log('CMS account verification is temporarily unavailable.');
    }
    return $user;
}

function tc_cms_require_user(): array {
    tc_cms_private_headers();
    $user = tc_cms_user();
    if (!$user) throw new TcCmsError('Please sign in to edit the website.', 401);
    return $user;
}

function tc_cms_password_hash(string $password): string {
    preg_match_all('/./us', $password, $characters);
    if (count($characters[0]) < 14) throw new TcCmsError('Choose a password with at least 14 characters.', 422);
    $argon = in_array('argon2id', password_algos(), true);
    if (strlen($password) > ($argon ? 128 : 72)) throw new TcCmsError('The password is too long for this server.', 422);
    return password_hash($password, $argon ? PASSWORD_ARGON2ID : PASSWORD_DEFAULT);
}

function tc_cms_login(string $email, string $password): void {
    $email = strtolower(trim($email));
    $pdo = tc_cms_pdo();
    $keys = [
        hash('sha256', 'ip:' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown')),
        hash('sha256', 'email:' . $email),
    ];
    foreach ($keys as $key) {
        $statement = $pdo->prepare('SELECT attempts,expires_at FROM tc_cms_login_limits WHERE limit_key=?');
        $statement->execute([$key]);
        $limit = $statement->fetch();
        if ($limit && (int)$limit['expires_at'] > time() && (int)$limit['attempts'] >= 8) {
            throw new TcCmsError('Too many sign-in attempts. Please try again in 15 minutes.', 429);
        }
    }
    $statement = $pdo->prepare('SELECT id,email,password_hash,session_version FROM tc_cms_users WHERE email=? AND active=1');
    $statement->execute([$email]);
    $user = $statement->fetch();
    $valid = password_verify($password, $user['password_hash'] ?? '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.');
    if (!$user || !$valid) {
        tc_cms_locked(static function () use ($pdo, $keys) {
            foreach ($keys as $key) {
                $statement = $pdo->prepare('SELECT attempts,expires_at FROM tc_cms_login_limits WHERE limit_key=?');
                $statement->execute([$key]);
                $old = $statement->fetch();
                $attempts = $old && (int)$old['expires_at'] > time() ? (int)$old['attempts'] + 1 : 1;
                $expires = $old && (int)$old['expires_at'] > time() ? (int)$old['expires_at'] : time() + 900;
                if ($old) $pdo->prepare('UPDATE tc_cms_login_limits SET attempts=?,expires_at=? WHERE limit_key=?')->execute([$attempts, $expires, $key]);
                else $pdo->prepare('INSERT INTO tc_cms_login_limits(limit_key,attempts,expires_at) VALUES(?,?,?)')->execute([$key, $attempts, $expires]);
            }
        });
        throw new TcCmsError('The email or password is incorrect.', 401);
    }
    foreach ($keys as $key) $pdo->prepare('DELETE FROM tc_cms_login_limits WHERE limit_key=?')->execute([$key]);
    tc_cms_session();
    session_regenerate_id(true);
    $_SESSION = [
        'user_id' => (int)$user['id'], 'session_version' => (int)$user['session_version'],
        'authenticated_at' => time(), 'last_activity' => time(), 'csrf' => bin2hex(random_bytes(32)),
    ];
}

function tc_cms_logout(): void {
    tc_cms_session();
    $_SESSION = [];
    setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => '/', 'secure' => getenv('TC_CMS_TEST') !== '1', 'httponly' => true, 'samesite' => 'Lax']);
    session_destroy();
}

function tc_cms_return_url(string $url): string {
    $parts = parse_url($url);
    if ($parts === false || isset($parts['host']) || isset($parts['scheme'])) return '/admin/';
    $path = $parts['path'] ?? '/';
    foreach (tc_cms_catalog()['pages'] as $page) {
        if ($page['path'] === $path) return $path . '?edit=1';
    }
    return '/admin/';
}
