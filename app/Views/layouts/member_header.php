<?php $base = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Books', ENT_QUOTES, 'UTF-8') ?> | Eloria Library</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base ?>/public/assets/css/member.css">
</head>
<body>
<header class="navbar">
    <a class="brand" href="<?= $base ?>/catalog"><?php if (is_file(BASE_PATH . '/public/assets/images/logo.png')): ?>
        <img src="<?= $base ?>/public/assets/images/logo.png" alt="">
    <?php else: ?>
        <i class="fa-solid fa-book-open"></i>
    <?php endif; ?> ELORIA</a>
    <nav>
        <a href="<?= $base ?>/catalog" class="<?= ($active ?? '') === '/catalog' ? 'active' : '' ?>">Books</a>
        <a href="<?= $base ?>/member/account" class="<?= ($active ?? '') === '/member/account' ? 'active' : '' ?>">Profile</a>
    </nav>
    <details class="user-menu">
        <summary>
            <span class="avatar"><i class="fa-solid fa-user"></i></span> <i class="fa-solid fa-chevron-down"></i>
        </summary>
        <a href="<?= $base ?>/auth/logout" data-confirm="Are you sure you want to log out?"><i class="fa-solid fa-right-from-bracket"></i> Log Out</a>
    </details>
</header>
<main class="page">
