<?php require_once __DIR__ . '/bootstrap.php'; refresh_user(); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle ?? 'Sursangeet') ?> · सुरसंगीत</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="topbar">
 <a class="brand" href="<?= BASE_URL ?>/index.php"><span class="brand-mark">♫</span><span>सुरसंगीत<small>NEPALI MUSIC</small></span></a>
 <nav><a href="<?= BASE_URL ?>/index.php">Discover</a><?php if (logged_in()): ?><a href="<?= BASE_URL ?>/library.php">My Library</a><a href="<?= BASE_URL ?>/premium.php">Premium</a><?php if (is_admin()): ?><a href="<?= BASE_URL ?>/admin.php">Admin</a><?php endif; ?><a href="<?= BASE_URL ?>/logout.php">Log out</a><?php else: ?><a href="<?= BASE_URL ?>/login.php">Log in</a><a class="nav-cta" href="<?= BASE_URL ?>/register.php">Get started</a><?php endif; ?></nav>
</header>
<main class="container">
