<?php
/*
 * Terra Connect public MCP server (Streamable HTTP, JSON responses only).
 * Served at /mcp through an .htaccess rewrite.
 * Read-only tools over public website content. No auth, no side effects.
 */
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/agent/search.php';

const TC_MCP_VERSION = '1.0.0';
const TC_MCP_PROTOCOLS = ['2025-11-25', '2025-06-18', '2025-03-26', '2024-11-05'];

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept, Mcp-Session-Id, Mcp-Protocol-Version');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'OPTIONS') { http_response_code(204); exit; }
if ($method !== 'POST') {
    http_response_code(405);
    header('Allow: POST, OPTIONS');
    header('Content-Type: application/json');
    echo json_encode(['error' => 'This MCP endpoint uses Streamable HTTP. Send JSON-RPC requests with POST.',
        'serverCard' => TC_AGENT_ORIGIN . '/.well-known/mcp/server-card.json']);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
if (strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '', 2)[0])) !== 'application/json') {
    http_response_code(415);
    exit(json_encode(tc_mcp_error(null, -32600, 'Expected application/json')));
}
$raw = file_get_contents('php://input', false, null, 0, 65537);
if ($raw === false || strlen($raw) > 65536) {
    http_response_code(413);
    exit(json_encode(tc_mcp_error(null, -32600, 'Invalid request size')));
}
try {
    // Preserve the distinction between an empty object, a list and a notification.
    $input = json_decode($raw, false, 32, JSON_THROW_ON_ERROR);
} catch (JsonException) {
    exit(json_encode(tc_mcp_error(null, -32700, 'Parse error')));
}

$batch = is_array($input);
if ($batch && (!$input || count($input) > 16)) {
    exit(json_encode(tc_mcp_error(null, -32600, 'Expected 1 to 16 requests')));
}
$responses = [];
foreach ($batch ? $input : [$input] as $message) {
    $response = $message instanceof stdClass ? tc_mcp_handle((array)$message) : tc_mcp_error(null, -32600, 'Invalid Request');
    if ($response !== null) $responses[] = $response;
}
if (!$responses) { http_response_code(202); exit; }
echo json_encode($batch ? $responses : $responses[0], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);

function tc_mcp_error(int|string|null $id, int $code, string $message): array {
    return ['jsonrpc' => '2.0', 'id' => $id, 'error' => ['code' => $code, 'message' => $message]];
}

function tc_mcp_result(int|string|null $id, array|stdClass $result): array {
    return ['jsonrpc' => '2.0', 'id' => $id, 'result' => $result];
}

function tc_mcp_tools(): array {
    $readOnly = ['readOnlyHint' => true, 'destructiveHint' => false, 'idempotentHint' => true, 'openWorldHint' => false];
    return [
        ['name' => 'get_company_info', 'title' => 'Company information',
         'description' => 'Contact details, location, opening hours and the list of services offered by Terra Connect Ltd, a London AI agency and software studio.',
         'inputSchema' => ['type' => 'object', 'properties' => new stdClass(), 'additionalProperties' => false],
         'annotations' => $readOnly],
        ['name' => 'list_pages', 'title' => 'List website pages',
         'description' => 'List every public page on terraconnect.co.uk with its path, URL and title.',
         'inputSchema' => ['type' => 'object', 'properties' => new stdClass(), 'additionalProperties' => false],
         'annotations' => $readOnly],
        ['name' => 'get_page', 'title' => 'Read a website page',
         'description' => 'Return the content of one terraconnect.co.uk page as Markdown. Use list_pages to find paths.',
         'inputSchema' => ['type' => 'object', 'properties' => ['path' => ['type' => 'string', 'description' => 'Page path, for example "/about-us/" or "/services/web-app-development/".']],
             'required' => ['path'], 'additionalProperties' => false],
         'annotations' => $readOnly],
    ];
}

function tc_mcp_text(string $text, bool $error = false): array {
    return ['content' => [['type' => 'text', 'text' => $text]], 'isError' => $error];
}

function tc_mcp_call(string $name, array $args): array {
    if ($name !== 'get_page' && $args) throw new InvalidArgumentException('This tool accepts no arguments.');
    switch ($name) {
        case 'get_company_info':
            $info = tc_agent_company();
            if ($info['telephone'] === null) unset($info['telephone']);
            return tc_mcp_text(json_encode($info, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) + ['structuredContent' => $info];
        case 'list_pages':
            $pages = [];
            foreach (tc_agent_index() as $row) {
                $pages[] = ['path' => substr($row['url'], strlen(TC_AGENT_ORIGIN)), 'url' => $row['url'], 'title' => $row['title']];
            }
            return tc_mcp_text(json_encode($pages, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) + ['structuredContent' => ['pages' => $pages]];
        case 'get_page':
            $path = $args['path'] ?? null;
            if (count($args) !== 1 || !is_string($path) || trim($path) === '' || strlen($path) > 512) {
                throw new InvalidArgumentException('Supply a page path.');
            }
            if (str_starts_with($path, TC_AGENT_ORIGIN . '/')) $path = substr($path, strlen(TC_AGENT_ORIGIN));
            if (!preg_match('~^/?(?:[a-z0-9-]+/)*[a-z0-9-]*$~D', $path)) {
                throw new InvalidArgumentException('Expected a local page path.');
            }
            $path = rtrim('/' . trim($path, '/'), '/') . '/';
            if (!in_array($path, tc_agent_public_paths(), true)) return tc_mcp_text('Unknown page. Call list_pages for valid paths.', true);
            return tc_mcp_text(tc_agent_render($path)['markdown']);
    }
    throw new InvalidArgumentException('Unknown tool.');
}

function tc_mcp_handle(array $message): ?array {
    $id = $message['id'] ?? null;
    $method = $message['method'] ?? null;
    if (($message['jsonrpc'] ?? null) !== '2.0' || !is_string($method) || $method === ''
        || ($id !== null && !is_int($id) && !is_string($id))) {
        return tc_mcp_error(null, -32600, 'Invalid Request');
    }
    if (!array_key_exists('id', $message)) return null;
    if (array_key_exists('params', $message) && !($message['params'] instanceof stdClass)) {
        return tc_mcp_error($id, -32602, 'Expected an object for params.');
    }
    $params = (array)($message['params'] ?? []);
    try {
        switch ($method) {
            case 'initialize':
                $requested = $params['protocolVersion'] ?? '';
                if (!is_string($requested)) throw new InvalidArgumentException('Invalid protocol version.');
                return tc_mcp_result($id, [
                    'protocolVersion' => in_array($requested, TC_MCP_PROTOCOLS, true) ? $requested : TC_MCP_PROTOCOLS[0],
                    'capabilities' => ['tools' => ['listChanged' => false], 'resources' => ['listChanged' => false]],
                    'serverInfo' => ['name' => 'terraconnect', 'title' => 'Terra Connect', 'version' => TC_MCP_VERSION, 'websiteUrl' => TC_AGENT_ORIGIN . '/'],
                    'instructions' => 'Public information about Terra Connect Ltd, a London AI agency. Use get_company_info for contact details and services, list_pages and get_page to read the website.',
                ]);
            case 'ping':
                return tc_mcp_result($id, new stdClass());
            case 'tools/list':
                return tc_mcp_result($id, ['tools' => tc_mcp_tools()]);
            case 'tools/call':
                if (!is_string($params['name'] ?? null) || (array_key_exists('arguments', $params) && !($params['arguments'] instanceof stdClass))) {
                    throw new InvalidArgumentException('Expected a tool name and argument object.');
                }
                return tc_mcp_result($id, tc_mcp_call($params['name'], (array)($params['arguments'] ?? [])));
            case 'resources/list':
                $resources = [['uri' => TC_AGENT_ORIGIN . '/llms.txt', 'name' => 'llms.txt', 'title' => 'Site summary for AI agents', 'mimeType' => 'text/plain']];
                foreach (tc_agent_public_paths() as $path) {
                    $resources[] = ['uri' => TC_AGENT_ORIGIN . $path, 'name' => $path, 'title' => tc_agent_catalog()[$path]['title'], 'mimeType' => 'text/markdown'];
                }
                return tc_mcp_result($id, ['resources' => $resources]);
            case 'resources/read':
                $uri = $params['uri'] ?? null;
                if (!is_string($uri)) throw new InvalidArgumentException('Expected a resource URI.');
                if ($uri === TC_AGENT_ORIGIN . '/llms.txt') {
                    return tc_mcp_result($id, ['contents' => [['uri' => $uri, 'mimeType' => 'text/plain', 'text' => tc_agent_llms()]]]);
                }
                $path = str_starts_with($uri, TC_AGENT_ORIGIN) ? substr($uri, strlen(TC_AGENT_ORIGIN)) : '';
                if (!in_array($path, tc_agent_public_paths(), true)) return tc_mcp_error($id, -32002, 'Resource not found');
                return tc_mcp_result($id, ['contents' => [['uri' => $uri, 'mimeType' => 'text/markdown', 'text' => tc_agent_render($path)['markdown']]]]);
            case 'resources/templates/list':
                return tc_mcp_result($id, ['resourceTemplates' => []]);
            case 'prompts/list':
                return tc_mcp_result($id, ['prompts' => []]);
        }
        return tc_mcp_error($id, -32601, 'Method not found');
    } catch (InvalidArgumentException $e) {
        return tc_mcp_error($id, -32602, $e->getMessage());
    } catch (Throwable $e) {
        error_log('MCP error: ' . get_class($e));
        return tc_mcp_error($id, -32603, 'Internal error');
    }
}
