<?php
$pageTitle = $pageTitle ?? 'Student Portal';
$activeNav = $activeNav ?? '';
$flash = get_flash();
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#101b36">
<title><?= e($pageTitle) ?> | Student Portal</title>
<link rel="stylesheet" href="assets/css/style.css">
<script src="assets/js/app.js" defer></script>
</head><body>
<header class="site-header"><div class="nav-wrap">
<a class="brand" href="index.php"><span class="brand-mark">SP</span><span>Student<span class="brand-light">Portal</span></span></a>
<nav class="main-nav" aria-label="Main navigation">
<a class="<?= $activeNav === 'home' ? 'active' : '' ?>" href="index.php">Home</a>
<a class="<?= $activeNav === 'register' ? 'active' : '' ?>" href="register.php">Register</a>
<a class="<?= $activeNav === 'dashboard' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
</nav></div></header><main class="page-shell">
<?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div><?php endif; ?>
