<?php
/*
 * Markdown representation of a public page. Reached through an internal
 * rewrite in .htaccess when a client sends "Accept: text/markdown", or
 * via /index.md or /about-us/index.md, or as /agent/markdown.php?path=/about-us/.
 */
declare(strict_types=1);
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/agent/agent.php';

$path = (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (str_ends_with($path, '/index.md')) {
    // The public alias always describes its own directory, even with a path query parameter.
    $path = substr($path, 0, -strlen('index.md'));
} elseif ($path === '/agent/markdown.php' && is_string($_GET['path'] ?? null)) {
    $path = $_GET['path'];
}
if ($path === '' || $path[0] !== '/') $path = '/' . $path;
if (substr($path, -1) !== '/') $path .= '/';

$page = in_array($path, array_keys(tc_agent_catalog()), true) ? tc_agent_render($path) : null;
if (!headers_sent()) header_remove('Link');
tc_agent_representation_headers();
header('X-Robots-Tag: noindex');
if (!$page) {
    http_response_code(404);
    header('Content-Type: text/markdown; charset=utf-8');
    echo "# Not found\n\nNo page at " . TC_AGENT_ORIGIN . htmlspecialchars($path) . ". See " . TC_AGENT_ORIGIN . "/llms.txt for the list of pages.\n";
    exit;
}
header('Content-Type: text/markdown; charset=utf-8');
header('Cache-Control: no-cache, max-age=0, must-revalidate');
header('Link: <' . $page['url'] . '>; rel="canonical"; type="text/html"', false);
header('Link: </llms.txt>; rel="describedby"; type="text/plain"', false);
header('Link: </.well-known/api-catalog>; rel="api-catalog"; type="application/linkset+json"', false);
$markdown = $page['frontMatter'] . $page['markdown'];
header('X-Markdown-Tokens: ' . (int)ceil(strlen($markdown) / 4));
echo $markdown;
