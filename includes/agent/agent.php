<?php
/*
 * Agent-readiness helpers: Markdown rendering of public pages, discovery
 * Link headers, and the shared company facts used by llms.txt, the MCP
 * server and WebMCP. Public, read-only data only.
 */
declare(strict_types=1);

const TC_AGENT_ORIGIN = 'https://terraconnect.co.uk';

function tc_agent_catalog(): array {
    static $pages = null;
    if ($pages === null) {
        $root = dirname(__DIR__, 2);
        $catalog = function_exists('tc_cms_catalog') ? tc_cms_catalog()
            : json_decode(file_get_contents($root . '/content/catalog.json'), true, 64, JSON_THROW_ON_ERROR);
        $pages = [];
        foreach (($catalog['pages'] ?? []) as $id => $page) {
            if (!is_string($page['path'] ?? null) || !preg_match('~^/(?:[a-z0-9-]+/)*$~D', $page['path'])
                || preg_match('~^/(?:admin|agent|includes|tools|tests|content)/~', $page['path'])) continue;
            $file = $root . rtrim($page['path'], '/') . '/index.php';
            if (!is_file($file)) continue;
            $pages[$page['path']] = ['id' => $id, 'path' => $page['path'], 'title' => $page['title'], 'file' => $file];
        }
    }
    return $pages;
}

/** Pages that are published in the sitemap (duplicate service URLs excluded). */
function tc_agent_public_paths(): array {
    $skip = ['/services/ai-workflow-automation/', '/services/marketing-automation-services/'];
    return array_values(array_diff(array_keys(tc_agent_catalog()), $skip));
}

/** Keep the curated summaries, including any site-local entries, in the public directory. */
function tc_agent_llms(): string {
    $text = (string)file_get_contents(dirname(__DIR__, 2) . '/llms.txt');
    $text = str_replace(
        'Every page below is also available as Markdown: request it with the header `Accept: text/markdown`.',
        'Page links open Markdown directly. Remove `index.md` for HTML or request the page with `Accept: text/markdown`.',
        $text
    );
    $links = [];
    $extra = [];
    foreach (tc_agent_public_paths() as $path) {
        $url = TC_AGENT_ORIGIN . $path;
        $direct = '](' . $url . 'index.md)';
        $links['](' . $url . ')'] = $direct;
        if (!str_contains($text, '](' . $url . ')') && !str_contains($text, $direct)) {
            $title = addcslashes(tc_agent_catalog()[$path]['title'], '[]\\');
            $extra[] = '- [' . $title . $direct;
        }
    }
    $text = strtr($text, $links);
    if ($extra) $text = rtrim($text) . "\n\n## Additional pages\n\n" . implode("\n", $extra) . "\n";
    return $text;
}

function tc_agent_company(): array {
    return [
        'name' => 'Terra Connect Ltd',
        'website' => TC_AGENT_ORIGIN . '/',
        'summary' => 'London AI agency and software studio building websites, web apps, mobile apps, AI chatbots and workflow automation for startups and businesses across the UK.',
        'email' => 'hello@terraconnect.co.uk',
        'telephone' => '+44 7537 988738',
        'location' => 'London, England, United Kingdom',
        'openingHours' => 'Monday to Friday from 9:30 am to 5:30 am the next day, and Saturday from 9:30 am to 1 am on Sunday (UK time). We reopen on Monday at 9:30 am.',
        'contactPage' => TC_AGENT_ORIGIN . '/contacts/',
        'quotePage' => TC_AGENT_ORIGIN . '/get-a-quote/',
        'services' => [
            ['name' => 'Custom AI integration', 'url' => TC_AGENT_ORIGIN . '/services/custom-ai-integration/'],
            ['name' => 'AI agents & back-office routing', 'url' => TC_AGENT_ORIGIN . '/services/ai-agents-back-office/'],
            ['name' => 'Workflow & operations automation', 'url' => TC_AGENT_ORIGIN . '/services/ai-operations-automation/'],
            ['name' => 'Marketing & outbound growth', 'url' => TC_AGENT_ORIGIN . '/services/ai-outbound-marketing/'],
            ['name' => 'Customer support & reception', 'url' => TC_AGENT_ORIGIN . '/services/ai-customer-support/'],
            ['name' => 'Knowledge & all-in-one CRM', 'url' => TC_AGENT_ORIGIN . '/services/ai-knowledge-base-crm/'],
            ['name' => 'AI readiness audit', 'url' => TC_AGENT_ORIGIN . '/services/ai-readiness-audit/'],
            ['name' => 'Cross-app automation', 'url' => TC_AGENT_ORIGIN . '/services/cross-app-agentic-automation/'],
            ['name' => 'AI consulting and strategy', 'url' => TC_AGENT_ORIGIN . '/services/ai-consulting-strategy/'],
            ['name' => 'AI chatbot development', 'url' => TC_AGENT_ORIGIN . '/services/ai-chatbot-development/'],
            ['name' => 'AI automation agency and chatbots', 'url' => TC_AGENT_ORIGIN . '/ai-automation-agency/'],
            ['name' => 'AI workflow automation', 'url' => TC_AGENT_ORIGIN . '/ai-workflow-automation/'],
            ['name' => 'Marketing automation', 'url' => TC_AGENT_ORIGIN . '/marketing-automation-services/'],
            ['name' => 'Front-end development', 'url' => TC_AGENT_ORIGIN . '/frontend-development/'],
            ['name' => 'Back-end development', 'url' => TC_AGENT_ORIGIN . '/backend-development/'],
            ['name' => 'Web app development', 'url' => TC_AGENT_ORIGIN . '/services/web-app-development/'],
            ['name' => '3D website design', 'url' => TC_AGENT_ORIGIN . '/services/3d-website-design/'],
            ['name' => 'Custom software development', 'url' => TC_AGENT_ORIGIN . '/services/custom-software-development/'],
            ['name' => 'Ecommerce development', 'url' => TC_AGENT_ORIGIN . '/services/ecommerce-development/'],
            ['name' => 'Mobile applications (iOS and Android)', 'url' => TC_AGENT_ORIGIN . '/mobile-applications/'],
            ['name' => 'iOS app development', 'url' => TC_AGENT_ORIGIN . '/services/ios-app-development/'],
            ['name' => 'Android app development', 'url' => TC_AGENT_ORIGIN . '/services/android-app-development/'],
            ['name' => 'React Native app development', 'url' => TC_AGENT_ORIGIN . '/services/react-native-app-development/'],
            ['name' => 'Cross-platform app development', 'url' => TC_AGENT_ORIGIN . '/services/cross-platform-app-development/'],
        ],
    ];
}

/** Same usage preferences as robots.txt for both public representations. */
function tc_agent_representation_headers(): void {
    header('Vary: Accept', false);
    header('Content-Signal: search=yes, ai-input=yes, ai-train=no');
    header('Link: <' . TC_AGENT_ORIGIN . '/.well-known/search>; rel="search"; type="text/markdown"', false);
}

/** Discovery headers for HTML pages (RFC 8288 Link + Vary for content negotiation). */
function tc_agent_html_headers(string $path): void {
    if (headers_sent() || defined('TC_AGENT_MARKDOWN')) return;
    tc_agent_representation_headers();
    header('Link: <' . TC_AGENT_ORIGIN . $path . '>; rel="alternate"; type="text/markdown"', false);
    header('Link: </llms.txt>; rel="describedby"; type="text/plain"', false);
    header('Link: </.well-known/api-catalog>; rel="api-catalog"; type="application/linkset+json"', false);
    header('Link: </.well-known/ai-catalog.json>; rel="ai-catalog"; type="application/json"', false);
    header('Link: </.well-known/mcp/server-card.json>; rel="mcp-server-card"; type="application/json"', false);
}

/** Render a public page to ['title','description','markdown'] or null if unknown. */
function tc_agent_render(string $path): ?array {
    $page = tc_agent_catalog()[$path] ?? null;
    if (!$page) return null;
    if (!defined('TC_AGENT_MARKDOWN')) define('TC_AGENT_MARKDOWN', true);
    $html = (static function (string $__file): string {
        $level = ob_get_level();
        ob_start();
        try {
            include $__file;
            while (ob_get_level() > $level + 1) ob_end_flush();
            return (string)ob_get_contents();
        } finally {
            while (ob_get_level() > $level) ob_end_clean();
        }
    })($page['file']);
    return tc_agent_html_to_markdown($html, TC_AGENT_ORIGIN . $path);
}

function tc_agent_html_to_markdown(string $html, string $url): array {
    $dom = new DOMDocument();
    $previous = libxml_use_internal_errors(true);
    try {
        $dom->loadHTML('<?xml encoding="UTF-8">' . $html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
    } finally {
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
    }
    $xp = new DOMXPath($dom);
    $title = trim((string)$xp->evaluate('string(//title)'));
    $description = trim((string)$xp->evaluate('string(//meta[@name="description"]/@content)'));

    foreach (['//script', '//style', '//noscript', '//svg', '//template', '//iframe', '//form', '//header', '//nav', '//footer',
              '//*[@aria-hidden="true"]', '//*[@hidden]', '//button[not(contains(concat(" ",normalize-space(@class)," ")," faq-question "))]'] as $query) {
        foreach (iterator_to_array($xp->query($query)) as $node) $node->parentNode?->removeChild($node);
    }
    $root = $xp->query('//main')->item(0) ?? $xp->query('//body')->item(0);
    $body = $root ? tc_agent_md_children($root) : '';
    $body = preg_replace(["/[ \t]+\n/", "/^[ \t]+/m", "/ {2,}/"], ["\n", "", " "], $body);
    $body = trim(preg_replace("/\n{3,}/", "\n\n", $body));

    // Mirror the HTML discovery tags in Markdown. JSON strings are valid quoted YAML scalars.
    $discovery = [];
    foreach (['instructions', 'endpoint', 'method', 'documentation'] as $field) {
        $value = trim((string)$xp->evaluate('string(//meta[@name="agent:' . $field . '"]/@content)'));
        if ($value !== '') $discovery[] = '  ' . $field . ': ' . json_encode($value, JSON_UNESCAPED_SLASHES);
    }
    $frontMatter = count($discovery) === 4 ? "---\nagent:\n" . implode("\n", $discovery) . "\n---\n\n" : '';
    $md = '# ' . ($title ?: 'Terra Connect') . "\n\n";
    if ($description !== '') $md .= '> ' . $description . "\n\n";
    $md .= 'Source: ' . $url . "\n\n" . $body . "\n";
    return ['title' => $title, 'description' => $description, 'url' => $url, 'markdown' => $md, 'frontMatter' => $frontMatter];
}

function tc_agent_md_children(DOMNode $node): string {
    $out = '';
    foreach ($node->childNodes as $child) $out .= tc_agent_md_node($child);
    return $out;
}

function tc_agent_md_inline(string $text): string {
    return trim(preg_replace('/\s+/u', ' ', $text));
}

function tc_agent_md_node(DOMNode $node): string {
    if ($node instanceof DOMText) return preg_replace('/\s+/u', ' ', $node->wholeText);
    if (!$node instanceof DOMElement) return '';
    $tag = strtolower($node->tagName);
    switch ($tag) {
        case 'h1': case 'h2': case 'h3': case 'h4': case 'h5': case 'h6':
            $text = tc_agent_md_inline(tc_agent_md_children($node));
            if ($text === '') return '';
            $level = max(2, (int)$tag[1]);
            return "\n\n" . str_repeat('#', $level) . ' ' . $text . "\n\n";
        case 'summary': case 'button':
            $text = tc_agent_md_inline(tc_agent_md_children($node));
            return $text === '' ? '' : "\n\n### " . $text . "\n\n";
        case 'p': case 'blockquote': case 'figcaption': case 'address':
            $text = tc_agent_md_inline(tc_agent_md_children($node));
            if ($text === '') return '';
            return "\n\n" . ($tag === 'blockquote' ? '> ' : '') . $text . "\n\n";
        case 'br':
            return "\n";
        case 'strong': case 'b':
            $text = tc_agent_md_inline(tc_agent_md_children($node));
            return $text === '' ? '' : ' **' . $text . '** ';
        case 'em': case 'i':
            $text = tc_agent_md_inline(tc_agent_md_children($node));
            return $text === '' ? '' : ' *' . $text . '* ';
        case 'a':
            $href = trim($node->getAttribute('href'));
            // A link wrapping a card must follow the same rules as an inline link.
            if (!preg_match('~^(?:/(?!/)|https?://|mailto:|tel:)~i', $href)
                || preg_match('/[\x00-\x20\x7f<>\\\\]/', $href)) $href = '';
            if (str_starts_with($href, '/')) $href = TC_AGENT_ORIGIN . $href;
            $href = strtr($href, ['(' => '%28', ')' => '%29']);
            $blocks = (new DOMXPath($node->ownerDocument))->query('.//h1|.//h2|.//h3|.//h4|.//h5|.//h6|.//p|.//div|.//ul', $node);
            if ($blocks->length > 0) {
                // A card wrapped in a link: keep its structure, then add the link.
                $heading = (new DOMXPath($node->ownerDocument))->query('.//h1|.//h2|.//h3|.//h4|.//h5|.//h6', $node)->item(0);
                $label = $heading ? tc_agent_md_inline($heading->textContent) : 'Learn more';
                $inner = tc_agent_md_children($node);
                if ($href === '' || $href[0] === '#') return "\n" . $inner . "\n";
                return "\n" . $inner . "\n\n[" . ($label ?: 'Learn more') . '](' . $href . ")\n\n";
            }
            $text = tc_agent_md_inline(tc_agent_md_children($node));
            if ($text === '') $text = tc_agent_md_inline($node->getAttribute('aria-label'));
            if ($text === '') return '';
            if ($href === '' || $href[0] === '#') return ' ' . $text . ' ';
            return ' [' . $text . '](' . $href . ') ';
        case 'img':
            $alt = tc_agent_md_inline($node->getAttribute('alt'));
            return $alt === '' ? '' : ' ' . $alt . ' ';
        case 'ul': case 'ol':
            $items = '';
            $n = 1;
            foreach ($node->childNodes as $child) {
                if (!$child instanceof DOMElement || strtolower($child->tagName) !== 'li') continue;
                $text = tc_agent_md_inline(tc_agent_md_children($child));
                if ($text === '') continue;
                $items .= ($tag === 'ol' ? ($n++) . '. ' : '- ') . $text . "\n";
            }
            return $items === '' ? '' : "\n\n" . $items . "\n";
        case 'tr':
            $cells = [];
            foreach ($node->childNodes as $child) {
                if ($child instanceof DOMElement && in_array(strtolower($child->tagName), ['td', 'th'], true)) {
                    $cells[] = str_replace('|', '\|', tc_agent_md_inline(tc_agent_md_children($child)));
                }
            }
            return $cells ? '| ' . implode(' | ', $cells) . " |\n" : '';
        case 'table':
            return "\n\n" . tc_agent_md_children($node) . "\n";
        case 'div': case 'section': case 'article': case 'aside': case 'li': case 'dl': case 'dd': case 'dt': case 'figure': case 'main':
            $inner = tc_agent_md_children($node);
            return trim($inner) === '' ? '' : "\n" . $inner . "\n";
        default:
            return tc_agent_md_children($node);
    }
}
