<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/agent/access.php';
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    tc_export_response(['error' => 'invalid_request'], 405);
}
function tc_export_denied(): never {
    header('WWW-Authenticate: Bearer resource_metadata="' . TC_AGENT_ORIGIN . '/.well-known/oauth-protected-resource/agent/export.php", scope="catalog.read"');
    tc_export_response(['error' => 'invalid_token'], 401);
}
$auth = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
if (!preg_match('/^Bearer +([a-f0-9]{64})$/iD', $auth, $matches)) tc_export_denied();
$db = tc_export_db();
$use = $db->prepare('UPDATE clients SET remaining = remaining - 1 WHERE token = ? AND token_until > ? AND remaining > 0');
$use->execute([hash('sha256', $matches[1]), time()]);
if (!$use->rowCount()) tc_export_denied();
require_once dirname(__DIR__) . '/includes/agent/search.php';
tc_export_response(['pages' => tc_agent_index()]);
