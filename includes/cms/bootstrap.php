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
    tc_agent_html_headers(tc_cms_catalog()['pages'][$page]['path'] ?? '/');
    if (isset($_COOKIE['TC_CMS_SESSION']) || isset($_GET['edit'])) {
        tc_cms_private_headers();
        if (isset($_GET['edit']) && $_GET['edit'] === '1' && !tc_cms_user()) {
            header('Location: /admin/login/?return=' . rawurlencode(tc_cms_page($page)['path'] . '?edit=1'), true, 302);
            exit;
        }
        if (tc_cms_user() && ($_GET['edit'] ?? '') === '1') {
            $state = tc_cms_state($page, (int)tc_cms_user()['id']);
            $GLOBALS['tc_cms_preview'] = $state['draft']['changes'] ?? [];
        }
    }
}

function tc_cms_value(string $id): string {
    $field = tc_cms_field($id);
    if (array_key_exists($id, $GLOBALS['tc_cms_preview'] ?? [])) return $GLOBALS['tc_cms_preview'][$id];
    return tc_cms_public_snapshot()['documents'][$field['scope']]['values'][$id] ?? $field['seed'];
}

function tc_cms_content(string $id, string $variant = ''): string {
    $field = tc_cms_field($id);
    $value = tc_cms_value($id);
    if ($value === $field['seed'] && isset($field['variants'][$variant])) return $field['variants'][$variant];
    return $field['kind'] === 'rich' ? $value : tc_cms_escape($value);
}

function tc_cms_attribute(string $id): string {
    $field = tc_cms_field($id);
    $value = tc_cms_value($id);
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
        '<link rel="stylesheet" href="/styles/cms-editor.min.css?v=20261214-less-smog">' .
        '<script type="application/json" id="tc-cms-state">' . $json . '</script>' .
        '<script src="/scripts/cms-editor.min.js?v=20261214-less-smog" defer></script>' .
        '<div id="tc-cms-root" data-cms-ui="true"></div>';
}
