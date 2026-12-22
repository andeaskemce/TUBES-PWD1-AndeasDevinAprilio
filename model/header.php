<?php

// Judul halaman
$pageTitle = $pageTitle ?? 'Tubes — Dunia Anime';

// Mengetahui halaman yang sedang dibuka
$currentPage = basename($_SERVER['PHP_SELF']);

?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($pageTitle) ?></title>

    <link rel="stylesheet" href="css/style.css">

    <script defer src="aset/app.js"></script>
</head>

<body>

<header class="topbar">

    <a class="brand" href="index.php">
        <span class="brand-mark">T</span>

        <span>
            Tubes<span class="brand-dot">.</span>
        </span>
    </a>

    <nav class="desktop-nav">

        <a href="index.php">Beranda</a>

        <a href="katalog.php">Katalog</a>

        <a href="katalog.php?sort=popular">Populer</a>

        <a href="favorit.php">Favorit</a>

        <a href="tentang.php">Tentang</a>

    </nav>

    <a class="login-link" href="admin/login.php">
        <span>♙</span> Admin
    </a>

</header>

<main class="site-main">