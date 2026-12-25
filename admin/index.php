<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/cms/bootstrap.php';
require_once __DIR__ . '/view.php';
tc_cms_private_headers();
try { $user = tc_cms_require_user(); }
catch (TcCmsError $error) { header('Location: /admin/login/'); exit; }
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        tc_cms_check_csrf(tc_cms_form_field('csrf'));
        if (($_POST['action'] ?? '') === 'logout') {
            tc_cms_logout(); header('Location: /admin/login/', true, 303); exit;
        }
        if (($_POST['action'] ?? '') === 'password') {
            $pdo = tc_cms_pdo();
            $query = $pdo->prepare('SELECT password_hash FROM tc_cms_users WHERE id=?');
            $query->execute([(int)$user['id']]);
            if (!tc_cms_verify_password(tc_cms_form_field('current_password'), (string)$query->fetchColumn())) throw new TcCmsError('The current password is incorrect.');
            $new = tc_cms_form_field('new_password');
            if ($new !== tc_cms_form_field('confirm_password')) throw new TcCmsError('The new passwords do not match.');
            $hash = tc_cms_password_hash($new);
            $update = $pdo->prepare('UPDATE tc_cms_users SET password_hash=?,session_version=session_version+1 WHERE id=? AND active=1 AND session_version=?');
            $update->execute([$hash, (int)$user['id'], (int)$user['session_version']]);
            if ($update->rowCount() !== 1) throw new TcCmsError('Your account changed. Please sign in again.', 409);
            tc_cms_rotate_session();
            $_SESSION['session_version'] = (int)$user['session_version'] + 1;
            $message = 'Password updated. Other signed-in sessions have been revoked.';
        }
    } catch (TcCmsError $error) {
        $message = $error->getMessage();
        http_response_code($error->status);
    } catch (Throwable $error) {
        error_log('CMS account update failed: ' . get_class($error));
        $message = 'Could not confirm the account update. Please sign in again.';
        http_response_code(503);
    }
}
$pages = tc_cms_catalog()['pages'];
uasort($pages, static fn($a,$b) => strcmp($a['path'],$b['path']));
tc_cms_admin_top('Website pages');
?>
<div class="cms-dashboard-heading"><div><p class="cms-eyebrow">Your website</p><h1>Make it yours.</h1>
<p>Open a page to edit text. Preview privately, then save &amp; publish when ready.</p></div>
<form method="post"><input type="hidden" name="csrf" value="<?= tc_cms_escape(tc_cms_csrf()) ?>"><input type="hidden" name="action" value="logout"><button class="cms-button" type="submit">Sign out</button></form></div>
<p class="cms-account">Signed in as <?= tc_cms_escape($user['email']) ?></p>
<div class="cms-page-grid">
<?php foreach ($pages as $page): ?>
<a class="cms-page-card" href="<?= tc_cms_escape($page['path']) ?>?edit=1">
    <span class="cms-page-path"><?= tc_cms_escape($page['path']) ?></span>
    <strong><?= tc_cms_escape($page['title']) ?></strong><span>Edit page ↗</span>
</a>
<?php endforeach ?>
</div>
<details class="cms-admin-card cms-settings"<?= $message ? ' open' : '' ?>><summary>Account settings</summary>
<?php if ($message): ?><p role="status" class="cms-notice"><?= tc_cms_escape($message) ?></p><?php endif ?>
<h2>Change your password</h2>
<form method="post"><input type="hidden" name="csrf" value="<?= tc_cms_escape(tc_cms_csrf()) ?>"><input type="hidden" name="action" value="password">
<label>Current password<input type="password" name="current_password" autocomplete="current-password" required></label>
<label>New password<input type="password" name="new_password" autocomplete="new-password" minlength="14" required></label>
<label>Repeat new password<input type="password" name="confirm_password" autocomplete="new-password" minlength="14" required></label>
<button class="cms-button cms-primary" type="submit">Update password</button></form></details>
<?php tc_cms_admin_bottom(); ?>
