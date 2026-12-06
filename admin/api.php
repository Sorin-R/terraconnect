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
        } else {
            $data = tc_cms_state($page, (int)$user['id']);
            $data['csrf'] = tc_cms_csrf();
        }
    } elseif ($method === 'POST') {
        tc_cms_check_csrf($_SERVER['HTTP_X_CMS_CSRF'] ?? '');
        if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 1048576) throw new TcCmsError('The change request is too large.', 413);
        if (!str_starts_with(strtolower($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json')) throw new TcCmsError('Send a JSON change request.', 415);
        $input = json_decode(file_get_contents('php://input'), true, 32, JSON_THROW_ON_ERROR);
        if (!is_array($input)) throw new TcCmsError('Invalid change request.');
        foreach (['changes', 'bases'] as $key) {
            if (isset($input[$key]) && !is_array($input[$key])) throw new TcCmsError('Invalid content request.', 422);
        }
        $action = $input['action'] ?? '';
        if ($action === 'logout') {
            tc_cms_logout();
            $data = ['ok' => true];
        } elseif ($action === 'draft') {
            $data = ['draftVersion' => tc_cms_save_draft($page, (int)$user['id'],
                $input['changes'] ?? [], $input['bases'] ?? [], (int)($input['draftVersion'] ?? 0))];
        } elseif ($action === 'publish') {
            $data = tc_cms_publish($page, (int)$user['id'], $input['changes'] ?? [], $input['bases'] ?? [], 'publish', (int)($input['draftVersion'] ?? 0));
        } elseif ($action === 'discard') {
            tc_cms_page($page);
            tc_cms_locked(static function () use ($page, $user, $input) {
                $pdo = tc_cms_pdo();
                $query = $pdo->prepare('SELECT version FROM tc_cms_drafts WHERE user_id=? AND page=?');
                $query->execute([(int)$user['id'],$page]);
                $version = $query->fetchColumn();
                if (($version === false ? 0 : (int)$version) !== (int)($input['draftVersion'] ?? 0)) {
                    throw new TcCmsError('Another tab changed this draft. Reload before discarding it.', 409);
                }
                $pdo->prepare('DELETE FROM tc_cms_drafts WHERE user_id=? AND page=?')->execute([(int)$user['id'], $page]);
            });
            $data = ['ok' => true];
        } elseif ($action === 'restore') {
            $data = tc_cms_restore($page, (int)$user['id'], (int)($input['revisionId'] ?? 0), $input['bases'] ?? [], (int)($input['draftVersion'] ?? 0));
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
} catch (JsonException $error) {
    http_response_code(400);
    echo tc_cms_json(['ok' => false, 'error' => 'Invalid JSON content.']);
} catch (Throwable $error) {
    error_log('CMS API failed: ' . get_class($error));
    http_response_code(503);
    echo tc_cms_json(['ok' => false, 'error' => 'The editor could not complete this request. Your live content is preserved; reload to check publication status.']);
}
