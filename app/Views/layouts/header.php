<?php
$base = htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8');
// Menu theo vai trò: [đường dẫn, nhãn, icon]
$menu = $role === 'Admin'
    ? [
        ['/admin/dashboard', 'Dashboard', 'fa-chart-pie'],
        ['/book', 'Books', 'fa-book'],
        ['/account', 'Accounts', 'fa-users'],
        ['/borrowing', 'Borrowings', 'fa-right-left'],
        ['/reservation', 'Reservations', 'fa-bookmark'],
    ]
    : [
        ['/catalog', 'Catalog', 'fa-magnifying-glass'],
        ['/member/account', 'My Account', 'fa-user'],
        ['/reservation/mine', 'My Reservations', 'fa-bookmark'],
    ];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Library', ENT_QUOTES, 'UTF-8') ?> | Eloria Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base ?>/public/assets/css/app.css">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand"><i class="fa-solid fa-book-open"></i> ELORIA</div>
        <nav>
            <?php foreach ($menu as [$url, $label, $icon]): ?>
                <a href="<?= $base . $url ?>" class="<?= ($active ?? '') === $url ? 'active' : '' ?>">
                    <i class="fa-solid <?= $icon ?>"></i> <?= $label ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <a href="<?= $base ?>/auth/logout" data-confirm="Are you sure you want to log out?">
            <i class="fa-solid fa-right-from-bracket"></i> Log Out
        </a>
    </aside>
    <div class="main">
        <header class="topbar">
            <h1><?= htmlspecialchars($title ?? '', ENT_QUOTES, 'UTF-8') ?></h1>
            <span class="who"><i class="fa-solid fa-circle-user"></i> <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?></span>
        </header>
        <main class="content">
