<?php
declare(strict_types=1);
require_once __DIR__ . '/agent.php';

// This store has no CMS users, sessions, access to drafts or persistent accounts.
header('Content-Type: application/json');
header('Cache-Control: private, no-store');
header('Pragma: no-cache');
header('X-Robots-Tag: noindex');
ini_set('display_errors', '0');
set_exception_handler(static function (Throwable $e): void {
    error_log('Agent export unavailable: ' . get_class($e));
    tc_export_response(['error' => 'temporarily_unavailable'], 503);
});

function tc_export_response(array $fields, int $status = 200): never {
    http_response_code($status);
    echo json_encode($fields, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

function tc_export_request(string $type): array {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        tc_export_response(['error' => 'invalid_request'], 405);
    }
    $mime = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]));
    if ($mime !== $type) tc_export_response(['error' => 'invalid_request'], 415);
    $body = file_get_contents('php://input', false, null, 0, 4097);
    if ($body === false || strlen($body) > 4096) tc_export_response(['error' => 'invalid_request'], 413);
    if ($type === 'application/json') {
        $data = json_decode($body, true, 8);
        if (!is_array($data) || array_is_list($data)) tc_export_response(['error' => 'invalid_request'], 400);
        return $data;
    }
    if (isset($_SERVER['HTTP_AUTHORIZATION']) || isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) tc_export_response(['error' => 'invalid_request'], 400);
    $data = [];
    foreach (explode('&', $body) as $pair) {
        [$key, $value] = array_pad(explode('=', $pair, 2), 2, '');
        $key = urldecode($key);
        if (isset($data[$key])) tc_export_response(['error' => 'invalid_request'], 400);
        $data[$key] = urldecode($value);
    }
    return $data;
}

function tc_export_db(): PDO {
    $dir = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'agent-credentials';
    umask(0077);
    if (!is_dir($dir) && !mkdir($dir, 0700) && !is_dir($dir)) throw new RuntimeException();
    if (is_link($dir) || realpath($dir) !== $dir) throw new RuntimeException();
    $db = new PDO('sqlite:' . $dir . '/export.sqlite', null, null, [PDO::ATTR_TIMEOUT => 2, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $db->exec('CREATE TABLE IF NOT EXISTS clients (
        id TEXT PRIMARY KEY, secret TEXT NOT NULL, expires INTEGER NOT NULL,
        token TEXT UNIQUE, token_until INTEGER, remaining INTEGER NOT NULL DEFAULT 10
    )');
    $db->exec('CREATE TABLE IF NOT EXISTS registrations (bucket TEXT PRIMARY KEY, expires INTEGER NOT NULL, used INTEGER NOT NULL)');
    return $db;
}

function tc_export_client(PDO $db, array $form): array {
    $stmt = $db->prepare('SELECT id, secret, expires FROM clients WHERE id = ? AND expires > ?');
    $stmt->execute([$form['client_id'] ?? '', time()]);
    $client = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$client || !hash_equals($client['secret'], hash('sha256', $form['client_secret'] ?? ''))) {
        tc_export_response(['error' => 'invalid_client'], 400);
    }
    return $client;
}
