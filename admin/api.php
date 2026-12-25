<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/cms/bootstrap.php';
tc_cms_private_headers();
header('Content-Type: application/json; charset=utf-8');

try {
    $user = tc_cms_require_user();
    $page = is_string($_GET['page'] ?? null) ? $_GET['page'] : '';
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method === 'GET') {
        $action = $_GET['action'] ?? 'state';
        if ($action === 'pages') {
            $data = ['pages' => array_values(tc_cms_catalog()['pages']), 'email' => $user['email']];
        } elseif ($action === 'history') {
            $data = ['history' => tc_cms_history($page)];
        } elseif ($action === 'state') {
            $data = tc_cms_state($page, (int)$user['id']);
            $data['csrf'] = tc_cms_csrf();
        } else {
            throw new TcCmsError('Unknown editor action.', 404);
        }
    } elseif ($method === 'POST') {
        tc_cms_check_csrf($_SERVER['HTTP_X_CMS_CSRF'] ?? '');
        if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > TC_CMS_REQUEST_LIMIT) throw new TcCmsError('The change request is too large.', 413);
        $body = file_get_contents('php://input', false, null, 0, TC_CMS_REQUEST_LIMIT + 1);
        if ($body === false) throw new TcCmsError('Could not read the request.', 400);
        $input = tc_cms_change_request($_SERVER['CONTENT_TYPE'] ?? '', $body);
        $action = $input['action'];
        if ($action === 'logout') {
            tc_cms_logout();
            $data = ['ok' => true];
        } elseif ($action === 'draft') {
            $data = ['draftVersion' => tc_cms_save_draft($page, (int)$user['id'],
                $input['changes'], $input['bases'], $input['draftVersion'])];
        } elseif ($action === 'publish') {
            $data = tc_cms_publish($page, (int)$user['id'], $input['changes'], $input['bases'], 'publish', $input['draftVersion']);
        } elseif ($action === 'discard') {
            tc_cms_discard_draft($page, (int)$user['id'], $input['draftVersion']);
            $data = ['ok' => true];
        } elseif ($action === 'restore') {
            $data = tc_cms_restore($page, (int)$user['id'], $input['revisionId'], $input['bases'], $input['draftVersion']);
        } else {
            throw new TcCmsError('Unknown editor action.', 404);
        }
    } else {
        header('Allow: GET, POST');
        throw new TcCmsError('Method not allowed.', 405);
    }
    echo tc_cms_json(['ok' => true, 'data' => $data]);
} catch (TcCmsError $error) {
    http_response_code($error->status);
    echo tc_cms_json(['ok' => false, 'error' => $error->getMessage()]);
} catch (Throwable $error) {
    error_log('CMS API failed: ' . get_class($error));
    http_response_code(503);
    echo tc_cms_json(['ok' => false, 'error' => 'The editor could not complete this request. Your live content is preserved; reload to check publication status.']);
}
