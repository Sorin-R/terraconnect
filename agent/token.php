<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/agent/access.php';
$form = tc_export_request('application/x-www-form-urlencoded');
if (($form['grant_type'] ?? '') !== 'client_credentials') tc_export_response(['error' => 'unsupported_grant_type'], 400);
if (($form['scope'] ?? 'catalog.read') !== 'catalog.read') tc_export_response(['error' => 'invalid_scope'], 400);
if (($form['resource'] ?? TC_AGENT_ORIGIN . '/agent/export.php') !== TC_AGENT_ORIGIN . '/agent/export.php') {
    tc_export_response(['error' => 'invalid_target'], 400);
}
$db = tc_export_db();
$client = tc_export_client($db, $form);
$now = time();
$expires = min($now + 300, $client['expires']);
$token = bin2hex(random_bytes(32));
$issue = $db->prepare('UPDATE clients SET token = ?, token_until = ? WHERE id = ? AND expires > ? AND remaining > 0');
$issue->execute([hash('sha256', $token), $expires, $client['id'], $now]);
if (!$issue->rowCount()) tc_export_response(['error' => 'invalid_grant'], 400);
tc_export_response(['access_token' => $token, 'token_type' => 'Bearer', 'expires_in' => $expires - $now, 'scope' => 'catalog.read']);
