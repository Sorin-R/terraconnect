<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/agent/search.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('X-Robots-Tag: noindex');
try {
    $count = count(tc_agent_index());
} catch (Throwable $e) {
    $count = 0;
}
if (!$count) http_response_code(503);
echo json_encode(['status' => $count ? 'ok' : 'unavailable', 'pages' => $count]);
