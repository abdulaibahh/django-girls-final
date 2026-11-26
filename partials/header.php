<?php
$pageTitle = $pageTitle ?? APP_NAME;
$activePage = $activePage ?? '';
$bodyClass = $bodyClass ?? '';
$headerUser = current_user();
if ($headerUser && isset($headerUser['id'])) {
    $headerStatement = db()->prepare('SELECT full_name, role, profile_picture FROM users WHERE id = ? LIMIT 1');
    $headerStatement->execute([$headerUser['id']]);
    $freshHeaderUser = $headerStatement->fetch();
    if ($freshHeaderUser) {
        $headerUser['name'] = $freshHeaderUser['full_name'];
        $headerUser['role'] = $freshHeaderUser['role'];
        $headerUser['profile_picture'] = $freshHeaderUser['profile_picture'] ?? '';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/styles.css?v=20261013-logo1">
</head>
<body class="<?= e($bodyClass) ?>">
    <header class="site-header">
        <div class="top-strip">
            <a class="brand" href="index.php" aria-label="<?= e(APP_NAME) ?> home">
                <img class="brand-logo" src="assets/images/django-girls-sierra-leone-logo.png" alt="Django Girls Sierra Leone logo">
            </a>
            <?php if ($headerUser): ?>
                <div class="header-user">
                    <strong><?= e(strtoupper($headerUser['name'])) ?></strong>
                    <?php $headerPhoto = $headerUser['profile_picture'] ?? ''; ?>
                    <?php if ($headerPhoto): ?><img class="header-avatar" src="<?= e($headerPhoto) ?>" alt="Profile picture"><?php else: ?><span class="header-avatar"><?= e(strtoupper(substr($headerUser['name'], 0, 1))) ?></span><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="language-link">En</div>
            <?php endif; ?>
        </div>
        <nav class="nav">
            <a class="home-tab" href="dashboard.php">Home</a>
            <?php if (current_user()): ?>
                <a class="<?= $activePage === 'dashboard' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
                <a href="support.php">Academy Support</a>
                <a href="resources.php">Django Library</a>
                <a href="schedule.php">Schedule</a>
                <a href="courses.php">My Courses</a>
                <a href="logout.php">Logout</a>
                <a href="profile.php">Profile</a>
                <a href="events.php">Events</a>
                <a href="resources.php">Resources</a>
                <a href="community.php">Community</a>
                <?php if (strtolower($headerUser['role'] ?? '') === 'admin'): ?><a class="admin-nav-link" href="admin.php">Admin Panel</a><a class="admin-nav-link" href="admin-members.php">Members</a><?php endif; ?>
                <form class="nav-search" action="search.php" method="get"><input name="q" placeholder="Search..." aria-label="Search"><button type="submit">⌕</button></form>
                <a class="admin-entry" href="admin-login.php">Admin Login</a>
            <?php else: ?>
                <a class="<?= $activePage === 'login' ? 'active' : '' ?>" href="login.php">Participants Login</a>
                <a class="<?= $activePage === 'register' ? 'active' : '' ?>" href="register.php">Create Account</a>
                <form class="nav-search" action="search.php" method="get"><input name="q" placeholder="Search..." aria-label="Search"><button type="submit">⌕</button></form>
            <?php endif; ?>
        </nav>
    </header>
    <main>

