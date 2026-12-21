<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/agent/search.php';
header('X-Robots-Tag: noindex');
header('Access-Control-Allow-Origin: *');
header('Content-Type: text/markdown; charset=utf-8');
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET','HEAD'], true)) {
    header('Allow: GET, HEAD');
    http_response_code(405);
    exit;
}
if (!isset($_GET['q'])) {
    echo "# Search Terra Connect\n\nGET https://terraconnect.co.uk/.well-known/search?q={query}\n\n";
    echo "Search public titles, summaries and headings. Use up to 256 UTF-8 bytes. Set limit to 1–10 results (default 5).\n";
    exit;
}
$q = $_GET['q'];
$limit = filter_var($_GET['limit'] ?? '5', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10]]);
if (!$limit || !is_string($q) || strlen($q) > 256 || !preg_match('/\S/u', $q)) {
    http_response_code(400);
    exit("Supply a non-empty q of at most 256 bytes and a limit from 1 to 10.\n");
}
echo tc_agent_search($q, $limit);
