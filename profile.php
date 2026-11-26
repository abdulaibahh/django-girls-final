<?php
require_once __DIR__ . '/auth.php';
$user = require_login(); $pageTitle = 'My Profile'; $activePage = 'profile'; $message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? ''); $phone = trim($_POST['phone'] ?? ''); $location = trim($_POST['location'] ?? ''); $bio = trim($_POST['bio'] ?? '');
    if ($name === '' || $phone === '') $message = 'Name and phone are required.';
    else { $photo = $user['profile_picture'] ?? ''; if (!empty($_FILES['profile_picture']['name']) && is_uploaded_file($_FILES['profile_picture']['tmp_name'])) { $ext = strtolower(pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION)); if (in_array($ext, ['jpg','jpeg','png','webp'], true) && $_FILES['profile_picture']['size'] <= 2000000) { $photo = 'uploads/' . uniqid('profile_', true) . '.' . $ext; if (!is_dir(__DIR__ . '/uploads')) mkdir(__DIR__ . '/uploads', 0775, true); move_uploaded_file($_FILES['profile_picture']['tmp_name'], __DIR__ . '/' . $photo); } }
        db()->prepare('UPDATE users SET full_name=?, phone=?, location=?, bio=?, profile_picture=? WHERE id=?')->execute([$name,$phone,$location,$bio,$photo,$user['id']]); $_SESSION['user']['name']=$name; $message='Profile updated successfully.'; $user=require_login(); }
}
require __DIR__ . '/partials/header.php'; ?>
<section class="page-heading"><h1>Member Profile</h1><p>Keep your membership details and profile picture up to date.</p></section>
<form class="auth-card profile-form" method="post" enctype="multipart/form-data"><div class="profile-photo"> <?php if (!empty($user['profile_picture'])): ?><img src="<?= e($user['profile_picture']) ?>" alt="Profile picture"><?php else: ?><span><?= e(strtoupper(substr($user['full_name'],0,1))) ?></span><?php endif; ?></div><?php if($message): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?><label>Full name<input name="name" value="<?= e($user['full_name']) ?>" required></label><label>Email<input value="<?= e($user['email']) ?>" disabled></label><label>Phone<input name="phone" value="<?= e($user['phone']) ?>" required></label><label>Location<input name="location" value="<?= e($user['location']) ?>"></label><label>Profile picture<input type="file" name="profile_picture" accept="image/png,image/jpeg,image/webp"></label><label>Short bio<textarea name="bio" rows="5"><?= e($user['bio'] ?? '') ?></textarea></label><button type="submit">Save Profile</button></form>
<?php require __DIR__ . '/partials/footer.php'; ?>
