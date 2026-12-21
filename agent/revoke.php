<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/agent/access.php';
$form = tc_export_request('application/x-www-form-urlencoded');
if (empty($form['token'])) tc_export_response(['error' => 'invalid_request'], 400);
$db = tc_export_db();
$client = tc_export_client($db, $form);
$db->prepare('UPDATE clients SET token = NULL, token_until = NULL WHERE id = ? AND token = ?')
    ->execute([$client['id'], hash('sha256', $form['token'])]);
http_response_code(200);
