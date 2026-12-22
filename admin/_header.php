<?php

// Judul halaman admin
$adminTitle = $adminTitle ?? 'Dashboard';

?>

<!doctype html>
<html lang="id">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($adminTitle) ?> — Tubes Admin</title>

    <link rel="stylesheet" href="../css/style.css">

    <script defer src="../aset/app.js"></script>

</head>

<body class="admin-body">

<header class="admin-topbar">

    <a class="brand" href="../index.php">

        <span class="brand-mark">T</span>

        <span>
            Tubes<span class="brand-dot">.</span>
        </span>

    </a>

    <span class="admin-label">
        PANEL ADMIN
    </span>

    <a class="btn btn-outline btn-small" href="logout.php">
        Keluar
    </a>

</header>

<div class="admin-shell">

    <aside class="admin-sidebar">

        <span class="eyebrow">
            MENU ADMIN
        </span>

        <a href="dashboard.php">
            ▦ Dashboard
        </a>

        <a href="anime.php">
            ▣ Data Anime
        </a>

        <a href="anime.php?status=Upcoming">
            ◷ Segera Tayang
        </a>

        <a href="pengaturan.php">
            ✎ Pengaturan Tampilan
        </a>

        <a href="../index.php" target="_blank">
            ↗ Lihat Website
        </a>

    </aside>

    <main class="admin-content">