<?php

require __DIR__ . '/model/Connection.php';
require __DIR__ . '/model/helpers.php';

// Judul halaman
$pageTitle = 'Beranda — Tubes';

// Mengambil enam anime pilihan
$featured = $pdo->query("
    SELECT *
    FROM anime
    ORDER BY is_featured DESC, created_at DESC
    LIMIT 6
")->fetchAll();

// Mengambil empat anime populer
$popular = $pdo->query("
    SELECT *
    FROM anime
    ORDER BY rating DESC
    LIMIT 4
")->fetchAll();

// Memanggil header website
include __DIR__ . '/model/header.php';

?>

<section class="welcome-hero">

    <div class="hero-copy">

        <span class="eyebrow">
            SELAMAT DATANG DI TUBES
        </span>

        <h1>
            Satu tempat untuk
            <span>semua cerita anime.</span>
        </h1>

        <p>
            Jelajahi anime pilihan, temukan genre favorit,
            dan lanjutkan petualanganmu.
        </p>

        <a class="btn btn-light" href="katalog.php">
            Jelajahi Anime →
        </a>

    </div>

    <div class="hero-art" aria-hidden="true">

        <div class="orbit orbit-one"></div>

        <div class="orbit orbit-two"></div>

        <div class="hero-spark">✦</div>

        <div class="hero-letter">T</div>

    </div>

</section>

<section class="quick-section">

    <div class="section-heading">

        <div>

            <span class="eyebrow">AKSES CEPAT</span>

            <h2>Menu Utama</h2>

        </div>

    </div>

    <div class="quick-grid">

        <a class="quick-item" href="katalog.php?sort=popular">
            <span class="quick-icon coral">🔥</span>
            <b>Populer</b>
        </a>

        <a class="quick-item" href="katalog.php?sort=latest">
            <span class="quick-icon blue">✦</span>
            <b>Terbaru</b>
        </a>

        <a class="quick-item" href="katalog.php?genre=Action">
            <span class="quick-icon purple">⚔</span>
            <b>Action</b>
        </a>

        <a class="quick-item" href="katalog.php?genre=Romance">
            <span class="quick-icon pink">♡</span>
            <b>Romance</b>
        </a>

        <a class="quick-item" href="katalog.php?genre=Fantasy">
            <span class="quick-icon green">✧</span>
            <b>Fantasy</b>
        </a>

        <a class="quick-item" href="katalog.php?sort=ongoing">
            <span class="quick-icon orange">▶</span>
            <b>Ongoing</b>
        </a>

        <a class="quick-item" href="katalog.php">
            <span class="quick-icon teal">▦</span>
            <b>Semua Anime</b>
        </a>

        <a class="quick-item" href="katalog.php#search">
            <span class="quick-icon gray">⌕</span>
            <b>Cari Anime</b>
        </a>

    </div>

</section>

<section class="content-section">

    <div class="section-heading">

        <div>

            <span class="eyebrow">PILIHAN UNTUKMU</span>

            <h2>Anime Pilihan</h2>

        </div>

        <a class="text-link" href="katalog.php">
            Lihat semua →
        </a>

    </div>

    <div class="anime-grid">

        <?php foreach ($featured as $anime): ?>

            <a
                class="anime-card"
                href="detail.php?id=<?= (int) $anime['id'] ?>"
            >

                <div class="poster-wrap">

                    <img
                        src="<?= e(poster_url($anime['poster'])) ?>"
                        alt="Poster <?= e($anime['title']) ?>"
                    >

                    <span class="poster-rating">
                        ★ <?= e($anime['rating']) ?>
                    </span>

                </div>

                <div class="anime-card-info">

                    <h3>
                        <?= e($anime['title']) ?>
                    </h3>

                    <p>
                        <?= e($anime['genre']) ?>
                        <span>•</span>
                        <?= e($anime['release_year']) ?>
                    </p>

                </div>

            </a>

        <?php endforeach; ?>

        <?php if (!$featured): ?>

            <div class="empty-state">
                Belum ada anime.
                Admin bisa menambahkan anime melalui dashboard.
            </div>

        <?php endif; ?>

    </div>

</section>

<section class="promo-banner">

    <div>

        <span class="eyebrow">TEMUKAN FAVORITMU</span>

        <h2>Petualangan baru menunggumu.</h2>

        <p>
            Gunakan katalog untuk mencari anime
            berdasarkan judul atau genre.
        </p>

    </div>

    <a class="btn btn-primary" href="katalog.php">
        Buka Katalog →
    </a>

</section>

<?php include __DIR__ . '/model/footer.php'; ?>