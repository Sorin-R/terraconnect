<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/includes/cms/bootstrap.php';
require_once dirname(__DIR__) . '/view.php';
tc_cms_private_headers();
tc_cms_session();
$return = tc_cms_return_url(is_string($_REQUEST['return'] ?? null) ? $_REQUEST['return'] : '/admin/');
if (tc_cms_user()) { header('Location: ' . $return); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        tc_cms_check_csrf((string)($_POST['csrf'] ?? ''));
        tc_cms_login(substr((string)($_POST['email'] ?? ''), 0, 254), substr((string)($_POST['password'] ?? ''), 0, 1024));
        header('Location: ' . $return, true, 303);
        exit;
    } catch (TcCmsError $exception) {
        $error = $exception->getMessage();
        http_response_code($exception->status);
    } catch (Throwable $exception) {
        $error = 'The editor is not available yet. The website continues to work normally.';
        http_response_code(503);
    }
}
tc_cms_admin_top('Admin sign in');
?>
<div class="cms-admin-card cms-auth-card">
    <p class="cms-eyebrow">Website editor</p>
    <h1>Welcome back.</h1>
    <p>Sign in to edit your website, preview changes and publish.</p>
    <?php if ($error): ?><p role="alert" class="cms-error"><?= tc_cms_escape($error) ?></p><?php endif ?>
    <?php if (!tc_cms_config()): ?>
        <p class="cms-notice">Owner setup has not been completed. Use your protected setup link to connect the content database and create your password.</p>
    <?php else: ?>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= tc_cms_escape(tc_cms_csrf()) ?>">
        <input type="hidden" name="return" value="<?= tc_cms_escape($return) ?>">
        <label>Email address<input name="email" type="email" autocomplete="username" maxlength="254" required autofocus></label>
        <label>Password<input name="password" type="password" autocomplete="current-password" required></label>
        <button class="cms-button cms-primary" type="submit">Sign in</button>
    </form>
    <?php endif ?>
    <a class="cms-back-link" href="/">Back to the website ↗</a>
</div>
<?php tc_cms_admin_bottom(); ?>
