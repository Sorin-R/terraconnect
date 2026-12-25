<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/agent/search.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, A2A-Version');
header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST, OPTIONS');
    http_response_code(405);
    exit;
}
function tc_reply(int|string|null $id, array $fields): never {
    echo tc_cms_json(['jsonrpc' => '2.0', 'id' => $id] + $fields);
    exit;
}
function tc_rpc_error(int|string|null $id, int $code, string $message): never {
    tc_reply($id, ['error' => compact('code','message')]);
}

if (strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '', 2)[0])) !== 'application/json') {
    http_response_code(415);
    tc_rpc_error(null, -32600, 'Expected application/json');
}
$raw = file_get_contents('php://input', false, null, 0, 16385);
if ($raw === false || strlen($raw) > 16384) { http_response_code(413); exit; }
$data = json_decode($raw, true, 20);
if (json_last_error()) tc_rpc_error(null, -32700, 'Parse error');
$id = $data['id'] ?? null;
if (($data['jsonrpc'] ?? '') !== '2.0' || (!is_int($id) && !is_string($id)) || !is_string($data['method'] ?? null)) {
    tc_rpc_error(null, -32600, 'Invalid request');
}
if ($data['method'] !== 'SendMessage') tc_rpc_error($id, -32601, 'Only SendMessage is available');
$msg = $data['params']['message'] ?? [];
$parts = $msg['parts'] ?? [];
if (($msg['role'] ?? '') !== 'ROLE_USER' || !is_string($msg['messageId'] ?? null) || trim($msg['messageId']) === ''
    || !is_array($parts) || !$parts || !array_is_list($parts)) {
    tc_rpc_error($id, -32602, 'Expected a user message with a messageId and text parts');
}
if (isset($msg['taskId'])) tc_rpc_error($id, -32001, 'Task not found');
$text = [];
foreach ($parts as $part) {
    if (!is_string($part['text'] ?? null)) tc_rpc_error($id, -32005, 'Only text is supported');
    $text[] = $part['text'];
}
$query = trim(implode(' ', $text));
if (!preg_match('/\S/u', $query) || strlen($query) > 256) tc_rpc_error($id, -32602, 'Supply a search query of 1 to 256 bytes');
tc_reply($id, ['result' => ['message' => [
    'messageId' => bin2hex(random_bytes(16)), 'role' => 'ROLE_AGENT',
    'parts' => [['text' => tc_agent_search($query, 5), 'mediaType' => 'text/markdown']],
]]]);
