<?php
declare(strict_types=1);

if (!defined('TC_CMS_ROOT')) define('TC_CMS_ROOT', dirname(__DIR__, 2));
require_once __DIR__ . '/store.php';
require_once __DIR__ . '/sanitize.php';
require_once __DIR__ . '/security.php';
require_once dirname(__DIR__) . '/social-card.php';
require_once dirname(__DIR__) . '/agent/agent.php';

function tc_cms_boot(string $page): void {
    $GLOBALS['tc_cms_page'] = $page;
    // Agent responses are public even when rendered in an editor's browser.
    if (defined('TC_AGENT_MARKDOWN')) return;
    tc_agent_html_headers(tc_cms_catalog()['pages'][$page]['path'] ?? '/');
    if (isset($_COOKIE['TC_CMS_SESSION']) || isset($_GET['edit'])) {
        tc_cms_private_headers();
        if (isset($_GET['edit']) && $_GET['edit'] === '1' && !tc_cms_user()) {
            header('Location: /admin/login/?return=' . rawurlencode(tc_cms_page($page)['path'] . '?edit=1'), true, 302);
            exit;
        }
        if (($_GET['edit'] ?? '') === '1') {
            try {
                $state = tc_cms_state($page, (int)tc_cms_user()['id']);
                $GLOBALS['tc_cms_preview'] = $state['draft']['changes'] ?? [];
            } catch (Throwable $error) {
                error_log('CMS preview unavailable: ' . get_class($error));
                http_response_code(503);
                header('Content-Type: text/plain; charset=utf-8');
                exit('The private preview is temporarily unavailable. Your published page is unchanged.');
            }
        }
    }
}

function tc_cms_value(string $id, bool $publicOnly = false): string {
    $field = tc_cms_field($id);
    $preview = !$publicOnly && !defined('TC_AGENT_MARKDOWN') && array_key_exists($id, $GLOBALS['tc_cms_preview'] ?? []);
    $snapshot = tc_cms_public_snapshot();
    $published = $preview ? $GLOBALS['tc_cms_preview'][$id] :
        ($snapshot['documents'][$field['scope']]['values'][$id] ?? null);
    if ($published === null && !empty($snapshot['useDefaults'])) {
        $published = tc_cms_default_value($id, $field);
    }
    if (!is_string($published) || $published === $field['seed']) return $field['seed'];
    // Older snapshots and drafts can outlive the validation rules used at save time.
    if ($field['kind'] === 'url' && !tc_cms_valid_url($published)) return $field['seed'];
    if ($field['kind'] === 'rich') {
        try {
            $published = tc_cms_sanitize($published, $field);
        } catch (TcCmsError) {
            return $field['seed'];
        }
    }
    if ($preview) return $published;

    // Some published snapshots pin former defaults. Only replace those exact
    // values, leaving custom copy, the stored document and editor previews intact.
    if (in_array($id, [
        'blog.how-to-add-a-free-ai-chat-to-your-website.f0049',
        'blog.how-to-add-a-free-ai-chat-to-your-website.f0123',
        'services.ai-chatbot-development.f0063',
    ], true)) {
        // Compare like-for-like after rich text escaping (including apostrophes).
        $default = tc_cms_sanitize($field['seed'], $field);
        return str_replace('/free-tools/', '/terra-chat/', $published) === $default
            ? $field['seed'] : $published;
    }
    if (in_array($id, ['home.f0097', 'home.f0109'], true) && $published === 'Read More...') return $field['seed'];
    if ($id === 'services.ecommerce-development.f0009' &&
        html_entity_decode($published, ENT_QUOTES | ENT_HTML5, 'UTF-8') === 'Ecommerce Development London: Shopify & WooCommerce') {
        return $field['seed'];
    }
    if ($id === 'contacts.f0022' && $published === 'Mon - Fri: 9:00 AM - 6:00 PM') return $field['seed'];
    if ($id === 'contacts.f0024' && preg_replace('/\s+/', ' ', $published) ===
        'Monday - Friday: 9:00 AM - 6:00 PM<br> Saturday: 10:00 AM - 4:00 PM<br> Sunday: Closed') {
        return $field['seed'];
    }
    return $published;
}

function tc_cms_content(string $id, string $variant = ''): string {
    $field = tc_cms_field($id);
    $value = tc_cms_value($id);
    if ($value === $field['seed'] && isset($field['variants'][$variant])) {
        $content = $field['variants'][$variant];
    } else {
        $content = $field['kind'] === 'rich' ? $value : tc_cms_escape($value);
    }
    if ($id === 'blog.how-to-install-terra-desk-with-docker.f0024') {
        // This address only exists on the reader's Docker host.
        return str_replace('<a href="http://127.0.0.1:14320/">http://127.0.0.1:14320/</a>',
            '<code>http://127.0.0.1:14320/</code>', $content);
    }
    return $content;
}

// These selections change form state only. Existing query-string bookmarks still work.
const TC_QUOTE_SERVICES = ['ai-chatbots', 'ai-integration', 'app-development', 'backend-systems', 'web-development'];

function tc_cms_attribute(string $id): string {
    $field = tc_cms_field($id);
    $value = tc_cms_value($id);
    if (str_starts_with($value, '/get-a-quote/?service=')) {
        $service = substr($value, strlen('/get-a-quote/?service='));
        if (in_array($service, TC_QUOTE_SERVICES, true)) return '/get-a-quote/#quote-' . $service;
    }
    return tc_cms_escape($field['kind'] === 'rich' ? html_entity_decode(strip_tags($value), ENT_QUOTES, 'UTF-8') : $value);
}

function tc_cms_attrs(string $id, string $variant = ''): string {
    if (!tc_cms_user()) return '';
    $field = tc_cms_field($id);
    return ' data-cms-id="' . tc_cms_escape($id) . '" data-cms-tag="' . tc_cms_escape($field['tag']) .
        '" data-cms-variant="' . tc_cms_escape($variant) . '"';
}

function tc_cms_bindings(array $bindings): string {
    if (!tc_cms_user()) return '';
    return ' data-cms-bindings="' . tc_cms_escape(tc_cms_json($bindings)) . '"';
}

function tc_cms_toolbar(): string {
    $user = tc_cms_user();
    if (!$user || !isset($GLOBALS['tc_cms_page'])) return '';
    $mode = ($_GET['edit'] ?? '') === '1' ? ((($_GET['preview'] ?? '') === '1') ? 'preview' : 'edit') : 'view';
    $state = [
        'page' => $GLOBALS['tc_cms_page'], 'mode' => $mode,
        'email' => $user['email'], 'csrf' => tc_cms_csrf(),
    ];
    $json = json_encode($state, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
    return ($mode === 'edit' ? '<script>document.body.classList.add("cms-editing")</script>' : '') .
        '<link rel="stylesheet" href="/styles/cms-editor.min.css?v=20261225-1">' .
        '<script type="application/json" id="tc-cms-state">' . $json . '</script>' .
        '<script src="/scripts/cms-editor.min.js?v=20261225-1" defer></script>' .
        '<div id="tc-cms-root" data-cms-ui="true"></div>';
}
