<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/agent/agent.php';
header('Content-Type: application/linkset+json; profile="https://www.rfc-editor.org/info/rfc9727"');
header('Access-Control-Allow-Origin: *');
header('X-Robots-Tag: noindex');
$api = TC_AGENT_ORIGIN . '/.well-known/search';
echo json_encode(['linkset' => [
    ['anchor' => TC_AGENT_ORIGIN . '/.well-known/api-catalog', 'item' => [['href' => $api]]],
    [
        'anchor' => $api,
        'service-desc' => [['href' => TC_AGENT_ORIGIN . '/agent/openapi.json', 'type' => 'application/json']],
        'service-doc' => [['href' => TC_AGENT_ORIGIN . '/agent/guide.md', 'type' => 'text/markdown']],
        'status' => [['href' => TC_AGENT_ORIGIN . '/agent/status.php', 'type' => 'application/json']],
    ],
]], JSON_UNESCAPED_SLASHES);
