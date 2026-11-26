<?php
require_once __DIR__ . '/auth.php';
if (current_user()) redirect_to(strtolower(current_user()['role'] ?? '') === 'admin' ? 'admin.php' : 'dashboard.php');
$pageTitle = 'Administrator Login'; $activePage = 'admin-login'; $message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = login_user($_POST['email'] ?? '', $_POST['password'] ?? '');
    if ($result['ok']) { if (strtolower(current_user()['role'] ?? '') === 'admin') redirect_to('admin.php'); logout_user(); $message = 'This login is for administrators only.'; } else $message = $result['message'];
}
require __DIR__ . '/partials/header.php'; ?>
<section class="admin-login-shell"><div class="admin-login-brand"><span class="admin-shield">A</span><p>DJANGO GIRLS</p><h1>Administration Portal</h1><small>Manage members, learning content and community activity.</small></div><form class="auth-card admin-login-card" method="post"><span class="eyebrow">Secure access</span><h2>Administrator Login</h2><p>Sign in with an account assigned the Admin role.</p><?php if($message): ?><div class="alert error"><?= e($message) ?></div><?php endif; ?><label for="email">Admin email</label><input id="email" name="email" type="email" required><label for="password">Password</label><input id="password" name="password" type="password" required><button type="submit">Enter Admin Panel</button><p class="form-link"><a href="login.php">Return to member login</a></p></form></section>
<?php require __DIR__ . '/partials/footer.php'; ?>
