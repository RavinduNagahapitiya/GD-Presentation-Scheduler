<?php
$pageTitle = $pageTitle ?? APP_NAME;
$flashMessage = get_flash();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | University of Peradeniya</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= e(url('assets/css/style1.css')) ?>">
</head>
<body>
<div class="topbar"><span><i class="fa-solid fa-building-columns"></i> University of Peradeniya</span><span><i class="fa-regular fa-clock"></i> Sri Lanka Standard Time · UTC +05:30</span></div>
<header class="site-header">
  <a class="brand" href="<?= e(url('index.php')) ?>"><img src="<?= e(url('assets/images/university-logo.png')) ?>" alt="University of Peradeniya"></a>
  <nav class="nav"><a href="<?= e(url('index.php#schedule')) ?>">Presentation schedule</a><a href="<?= e(url('index.php#how')) ?>">How it works</a><a class="admin" href="<?= e(url('admin/login.php')) ?>"><i class="fa-solid fa-lock"></i> Admin</a></nav>
</header>
<?php if ($flashMessage): ?>
<div class="flash <?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div>
<?php endif; ?>
