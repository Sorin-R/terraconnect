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

function tc_cms_form_field(string $name, string $default = ''): string {
    $value = $_POST[$name] ?? $default;
    if (!is_string($value) || str_contains($value, "\0")) {
        throw new TcCmsError('Invalid form field.', 422);
    }
    return $value;
}

function tc_cms_rotate_session(): void {
    if (!session_regenerate_id(true)) {
        $_SESSION = [];
        throw new RuntimeException('Could not renew the editor session.');
    }
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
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
        tc_cms_rotate_session();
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
    if ($origin !== '' && $origin !== rtrim($expected, '/')) throw new TcCmsError('Invalid request origin.', 403);
}

function tc_cms_user(): ?array {
    static $checked = null, $user = null;
    if (defined('TC_AGENT_MARKDOWN')) return null;
    if (!isset($_COOKIE['TC_CMS_SESSION']) && session_status() !== PHP_SESSION_ACTIVE) return null;
    try {
        tc_cms_session();
        if (!isset($_SESSION['user_id'], $_SESSION['session_version']) || !tc_cms_config()) return null;
        $key = [session_id(), $_SESSION['user_id'], $_SESSION['session_version']];
        if ($checked === $key) return $user;
        $checked = $key;
        $user = null;
        $statement = tc_cms_pdo()->prepare('SELECT id,email,session_version FROM tc_cms_users WHERE id=? AND active=1');
        $statement->execute([(int)$_SESSION['user_id']]);
        $candidate = $statement->fetch();
        if ($candidate && (int)$candidate['session_version'] === (int)($_SESSION['session_version'] ?? 0)) {
            $user = $candidate;
        }
    } catch (Throwable $error) {
        error_log('CMS account verification is temporarily unavailable.');
        return null;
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
    $argon = in_array('argon2id', password_algos(), true);
    if (strlen($password) > ($argon ? 128 : 72)) throw new TcCmsError('The password is too long for this server.', 422);
    if (str_contains($password, "\0") || preg_match_all('/./us', $password) < 14) {
        throw new TcCmsError('Choose a password with at least 14 valid characters.', 422);
    }
    return password_hash($password, $argon ? PASSWORD_ARGON2ID : PASSWORD_DEFAULT);
}

function tc_cms_verify_password(string $password, string $hash): bool {
    $maxBytes = password_get_info($hash)['algoName'] === 'bcrypt' ? 72 : 128;
    return strlen($password) <= $maxBytes && !str_contains($password, "\0") && password_verify($password, $hash);
}

function tc_cms_claim_setup(string $token): array {
    return tc_cms_locked(static function () use ($token): array {
        $file = tc_cms_private_dir() . '/owner-grant.json';
        $grant = is_file($file) ? json_decode(file_get_contents($file), true) : null;
        $now = time();
        if (is_file(tc_cms_private_dir() . '/config.php') || !preg_match('/\A[a-f0-9]{64}\z/', $token) ||
            !isset($grant['id'], $grant['owner'], $grant['tokenHash'], $grant['expiresAt']) ||
            !empty($grant['redeemedAt']) || $grant['expiresAt'] <= $now ||
            !hash_equals($grant['tokenHash'], hash('sha256', $token))) {
            throw new TcCmsError('This protected setup link is unavailable or expired.', 404);
        }
        // Consume the invitation before releasing the lock. Only the claiming
        // session may finish setup, even if two requests arrived together.
        $grant['redeemedAt'] = $now;
        $grant['expiresAt'] = min($grant['expiresAt'], $now + 1800);
        unset($grant['tokenHash'], $grant['sealed']);
        tc_cms_atomic_write($file, tc_cms_json($grant));
        return ['id' => $grant['id'], 'email' => $grant['owner'], 'expiresAt' => $grant['expiresAt']];
    });
}

function tc_cms_reserve_login(PDO $pdo, array $keys): void {
    // Count the attempt before verifying credentials. Keep slow password
    // verification outside the lock so it cannot block draft saves.
    tc_cms_locked(static function () use ($pdo, $keys): void {
        $now = time();
        $pdo->prepare('DELETE FROM tc_cms_login_limits WHERE expires_at <= ?')->execute([$now]);
        $query = $pdo->prepare('SELECT attempts FROM tc_cms_login_limits WHERE limit_key=?');
        $counts = [];
        foreach ($keys as $key) {
            $query->execute([$key]);
            $counts[$key] = (int)$query->fetchColumn();
            if ($counts[$key] >= 8) {
                throw new TcCmsError('Too many sign-in attempts. Please try again in 15 minutes.', 429);
            }
        }
        foreach ($counts as $key => $count) {
            if ($count) {
                $pdo->prepare('UPDATE tc_cms_login_limits SET attempts=attempts+1 WHERE limit_key=?')->execute([$key]);
            } else {
                $pdo->prepare('INSERT INTO tc_cms_login_limits(limit_key,attempts,expires_at) VALUES(?,1,?)')->execute([$key, $now + 900]);
            }
        }
    });
}

function tc_cms_login(string $email, string $password): void {
    $email = strtolower(trim($email));
    $pdo = tc_cms_pdo();
    $keys = [
        hash('sha256', 'ip:' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown')),
        hash('sha256', 'email:' . $email),
    ];
    tc_cms_reserve_login($pdo, $keys);
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new TcCmsError('The email or password is incorrect.', 401);
    }
    $statement = $pdo->prepare('SELECT id,email,password_hash,session_version FROM tc_cms_users WHERE email=? AND active=1');
    $statement->execute([$email]);
    $user = $statement->fetch();
    $valid = tc_cms_verify_password($password, $user['password_hash'] ?? '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.');
    if (!$user || !$valid) {
        throw new TcCmsError('The email or password is incorrect.', 401);
    }
    tc_cms_locked(static function () use ($pdo, $keys): void {
        $pdo->prepare('DELETE FROM tc_cms_login_limits WHERE limit_key IN (?,?)')->execute($keys);
    });
    tc_cms_session();
    tc_cms_rotate_session();
    $_SESSION = [
        'user_id' => (int)$user['id'], 'session_version' => (int)$user['session_version'],
        'authenticated_at' => time(), 'last_activity' => time(), 'csrf' => $_SESSION['csrf'],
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
