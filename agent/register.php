<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/agent/access.php';
$form = tc_export_request('application/json');
$type = $form['type'] ?? $form['identity']['type'] ?? '';
if ($type !== 'anonymous' || ($form['requested_credential_type'] ?? 'client_credentials') !== 'client_credentials'
    || ($form['scope'] ?? 'catalog.read') !== 'catalog.read') {
    tc_export_response(['error' => 'invalid_request'], 400);
}
$db = tc_export_db();
$now = time();
$bucket = hash('sha256', intdiv($now, 3600) . ':' . $_SERVER['REMOTE_ADDR']);
$db->exec('BEGIN IMMEDIATE');
foreach (['clients', 'registrations'] as $table) {
    $db->prepare("DELETE FROM $table WHERE expires <= ?")->execute([$now]);
}
$limit = $db->prepare('INSERT INTO registrations VALUES (?, ?, 1)
    ON CONFLICT(bucket) DO UPDATE SET used = used + 1 WHERE used < 12');
$limit->execute([$bucket, $now + 3600]);
if (!$limit->rowCount() || $db->query('SELECT COUNT(*) FROM clients')->fetchColumn() >= 2000) {
    $db->exec('ROLLBACK');
    header('Retry-After: 3600');
    tc_export_response(['error' => 'rate_limited'], 429);
}
$id = bin2hex(random_bytes(16));
$secret = bin2hex(random_bytes(32));
$db->prepare('INSERT INTO clients (id, secret, expires) VALUES (?, ?, ?)')->execute([$id, hash('sha256', $secret), $now + 3600]);
$db->exec('COMMIT');
tc_export_response([
    'registration_id' => $id, 'registration_type' => 'anonymous',
    'credential_type' => 'client_credentials', 'client_id' => $id, 'client_secret' => $secret,
    'client_secret_expires_at' => $now + 3600, 'scope' => 'catalog.read',
], 201);
