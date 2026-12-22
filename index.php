<?php

require __DIR__ . '/model/Connection.php';
require __DIR__ . '/model/helpers.php';

// Judul halaman
$pageTitle = 'Beranda — Tubes';

// Mengambil anime yang sedang tayang (ongoing) untuk slider
$ongoing = $pdo->query("
    SELECT *
    FROM anime
    WHERE status = 'Ongoing'
    ORDER BY is_featured DESC, created_at DESC
    LIMIT 5
")->fetchAll();

// Mengambil anime yang akan segera tayang (upcoming)
$upcoming = $pdo->query("
    SELECT *
    FROM anime
    WHERE status = 'Upcoming'
    ORDER BY release_year ASC, created_at DESC
    LIMIT 5
")->fetchAll();

// Latar section Segera Tayang (bisa warna atau gambar dari admin)
$bgColor = get_setting($pdo, 'upcoming_bg_color', '#3f5d6b');
if (!preg_match('/^#[0-9a-fA-F]{6}$/', $bgColor)) {
    $bgColor = '#3f5d6b';
}
$bgImage = basename((string) get_setting($pdo, 'upcoming_bg_image', ''));
$bgStyle = "background: linear-gradient(135deg, {$bgColor} 0%, {$bgColor}cc 100%);";
if ($bgImage !== '' && is_file(__DIR__ . '/uploads/' . $bgImage)) {
    $bgStyle = "background: linear-gradient(rgba(20, 32, 38, 0.55), rgba(20, 32, 38, 0.55)), url('uploads/" . rawurlencode($bgImage) . "') center / cover no-repeat;";
}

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

<style>
    .ongoing-hero {
        position: relative;
        margin: 24px auto 0;
        max-width: 1100px;
        border-radius: 24px;
        overflow: hidden;
        background: linear-gradient(135deg, #3d5a5c 0%, #5c7c78 55%, #8aa6a0 100%);
        color: #ffffff;
        box-shadow: 0 18px 40px rgba(11, 37, 69, 0.25);
    }

    .ongoing-hero .ongoing-head {
        padding: 28px 32px 0;
    }

    .ongoing-hero .ongoing-head .eyebrow {
        color: #9ee6d6;
        letter-spacing: 0.12em;
        font-size: 12px;
        font-weight: 700;
    }

    .ongoing-hero .ongoing-head h1 {
        margin: 8px 0 0;
        font-size: clamp(26px, 4vw, 38px);
        line-height: 1.15;
    }

    .ongoing-hero .ongoing-head h1 span {
        color: #5fd4bd;
    }

    .ongoing-slider {
        position: relative;
        min-height: 340px;
        margin-top: 20px;
    }

    .ongoing-slide {
        position: absolute;
        inset: 0;
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        align-items: center;
        gap: 24px;
        padding: 16px 32px 72px;
        opacity: 0;
        transform: translateX(40px) scale(0.98);
        transition: opacity 0.6s ease, transform 0.6s ease;
        pointer-events: none;
    }

    .ongoing-slide.is-active {
        opacity: 1;
        transform: translateX(0) scale(1);
        pointer-events: auto;
        position: relative;
    }

    .ongoing-slide.is-leaving {
        opacity: 0;
        transform: translateX(-40px) scale(0.98);
    }

    .ongoing-count {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        font-size: 12px;
        font-weight: 700;
    }

    .ongoing-info h2 {
        margin: 14px 0 8px;
        font-size: clamp(24px, 3.4vw, 34px);
        line-height: 1.2;
    }

    .ongoing-meta {
        margin: 0 0 12px;
        color: #cfe9e4;
        font-size: 14px;
        font-weight: 600;
    }

    .ongoing-synopsis {
        margin: 0 0 20px;
        color: #e4f1ee;
        font-size: 15px;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .ongoing-poster {
        display: flex;
        justify-content: center;
    }

    .ongoing-poster img {
        width: 100%;
        max-width: 240px;
        aspect-ratio: 2 / 3;
        object-fit: cover;
        border-radius: 16px;
        box-shadow: 0 14px 30px rgba(0, 0, 0, 0.35);
        transform: rotate(2deg);
        transition: transform 0.6s ease;
    }

    .ongoing-slide.is-active .ongoing-poster img {
        animation: floatPoster 5s ease-in-out infinite;
    }

    @keyframes floatPoster {
        0%, 100% { transform: rotate(2deg) translateY(0); }
        50% { transform: rotate(-1deg) translateY(-8px); }
    }

    .ongoing-controls {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        z-index: 3;
    }

    .ongoing-arrow {
        width: 38px;
        height: 38px;
        border: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.15);
        color: #ffffff;
        font-size: 18px;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .ongoing-arrow:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .ongoing-dots {
        display: flex;
        gap: 8px;
    }

    .ongoing-dot {
        width: 10px;
        height: 10px;
        border: 0;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.35);
        cursor: pointer;
        transition: width 0.3s ease, background 0.3s ease;
        padding: 0;
    }

    .ongoing-dot.is-active {
        width: 28px;
        background: #5fd4bd;
    }

    .ongoing-hero .empty-state {
        margin: 24px 32px 32px;
        color: #e4f1ee;
    }

    @media (max-width: 680px) {
        .ongoing-hero .ongoing-head {
            padding: 22px 20px 0;
        }

        .ongoing-slide {
            grid-template-columns: 1fr;
            padding: 12px 20px 72px;
            text-align: left;
        }

        .ongoing-poster {
            display: none;
        }

        .ongoing-slider {
            min-height: 300px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .ongoing-slide,
        .ongoing-slide.is-active .ongoing-poster img {
            transition: none;
            animation: none;
        }
    }
    .upcoming-hero {
        background: linear-gradient(135deg, #3f5d6b 0%, #5f7f8c 100%);
        box-shadow: 0 18px 40px rgba(91, 31, 94, 0.3);
    }

    .upcoming-hero .ongoing-head .eyebrow {
        color: #ffc9a8;
    }

    .upcoming-hero .ongoing-head h1 span {
        color: #ffb36b;
    }

    .upcoming-hero .ongoing-dot.is-active {
        background: #ffb36b;
    }
    body {
        background: linear-gradient(160deg, #eef4f1 0%, #e8eff3 50%, #f4f1ec 100%);
    }
</style>

<?php if ($ongoing): ?>

<section class="ongoing-hero">

    <div class="ongoing-head">

        <span class="eyebrow">SEDANG TAYANG</span>

        <h1>Anime ongoing <span>yang lagi kamu tunggu.</span></h1>

    </div>

    <?php if ($ongoing): ?>

        <div class="ongoing-slider" data-ongoing-slider>

            <?php foreach ($ongoing as $i => $anime): ?>

                <article class="ongoing-slide<?= $i === 0 ? ' is-active' : '' ?>">

                    <div class="ongoing-info">

                        <span class="ongoing-count">
                            <?= $i + 1 ?> / <?= count($ongoing) ?>
                        </span>

                        <h2><?= e($anime['title']) ?></h2>

                        <p class="ongoing-meta">
                            <?= e($anime['genre']) ?>
                            • <?= e($anime['release_year']) ?>
                            • ★ <?= e($anime['rating']) ?>
                        </p>

                        <p class="ongoing-synopsis">
                            <?= e($anime['synopsis'] ?? '') ?>
                        </p>

                        <a class="btn btn-light" href="detail.php?id=<?= (int) $anime['id'] ?>">
                            Lihat Detail →
                        </a>

                    </div>

                    <div class="ongoing-poster">
                        <img
                            src="<?= e(poster_url($anime['poster'])) ?>"
                            alt="Poster <?= e($anime['title']) ?>"
                        >
                    </div>

                </article>

            <?php endforeach; ?>

            <?php if (count($ongoing) > 1): ?>

                <div class="ongoing-controls">

                    <button type="button" class="ongoing-arrow" data-prev aria-label="Sebelumnya">‹</button>

                    <div class="ongoing-dots">
                        <?php foreach ($ongoing as $i => $anime): ?>
                            <button
                                type="button"
                                class="ongoing-dot<?= $i === 0 ? ' is-active' : '' ?>"
                                data-dot="<?= $i ?>"
                                aria-label="Slide <?= $i + 1 ?>"
                            ></button>
                        <?php endforeach; ?>
                    </div>

                    <button type="button" class="ongoing-arrow" data-next aria-label="Berikutnya">›</button>

                </div>

            <?php endif; ?>

        </div>

    <?php endif; ?>

</section>

<?php endif; ?>

<?php if ($upcoming): ?>

<section class="ongoing-hero upcoming-hero" id="segera-tayang" style="<?= e($bgStyle) ?> margin-bottom: 32px;">

    <div class="ongoing-head">

        <span class="eyebrow">SEGERA TAYANG</span>

        <h1>Anime terbaru yang bakal rilis <span>sebentar lagi.</span></h1>

    </div>

    <div class="ongoing-slider" data-ongoing-slider>

        <?php foreach ($upcoming as $i => $anime): ?>

            <article class="ongoing-slide<?= $i === 0 ? ' is-active' : '' ?>">

                <div class="ongoing-info">

                    <span class="ongoing-count">
                        <?= $i + 1 ?> / <?= count($upcoming) ?>
                    </span>

                    <h2><?= e($anime['title']) ?></h2>

                    <p class="ongoing-meta">
                        Rilis <?= e($anime['release_year']) ?>
                        • <?= e($anime['genre']) ?>
                    </p>

                    <p class="ongoing-synopsis">
                        <?= e($anime['synopsis'] ?? '') ?>
                    </p>

                    <a class="btn btn-light" href="detail.php?id=<?= (int) $anime['id'] ?>">
                        Lihat Detail →
                    </a>

                </div>

                <div class="ongoing-poster">
                    <img
                        src="<?= e(poster_url($anime['poster'])) ?>"
                        alt="Poster <?= e($anime['title']) ?>"
                    >
                </div>

            </article>

        <?php endforeach; ?>

        <?php if (count($upcoming) > 1): ?>

            <div class="ongoing-controls">

                <button type="button" class="ongoing-arrow" data-prev aria-label="Sebelumnya">‹</button>

                <div class="ongoing-dots">
                    <?php foreach ($upcoming as $i => $anime): ?>
                        <button
                            type="button"
                            class="ongoing-dot<?= $i === 0 ? ' is-active' : '' ?>"
                            data-dot="<?= $i ?>"
                            aria-label="Slide <?= $i + 1 ?>"
                        ></button>
                    <?php endforeach; ?>
                </div>

                <button type="button" class="ongoing-arrow" data-next aria-label="Berikutnya">›</button>

            </div>

        <?php endif; ?>

    </div>

</section>

<?php endif; ?>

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

        <a class="quick-item" href="#segera-tayang">
            <span class="quick-icon orange">◷</span>
            <b>Upcoming</b>
        </a>

        <a class="quick-item" href="katalog.php">
            <span class="quick-icon teal">▦</span>
            <b>Semua Anime</b>
        </a>

        <a class="quick-item" href="katalog.php#search">
            <span class="quick-icon gray">⌕</span>
            <b>Cari Anime</b>
        </a>

        <a class="quick-item" href="favorit.php">
            <span class="quick-icon coral">♥</span>
            <b>Favorit</b>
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


<script>
(function () {
    var sliders = document.querySelectorAll('[data-ongoing-slider]');
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var DELAY = 5000;

    sliders.forEach(function (slider) {
        var slides = slider.querySelectorAll('.ongoing-slide');
        var dots = slider.querySelectorAll('[data-dot]');
        if (slides.length < 2) return;

        var current = 0;
        var timer = null;

        function show(index) {
            var next = (index + slides.length) % slides.length;
            slides[current].classList.remove('is-active');
            dots[current].classList.remove('is-active');
            current = next;
            slides[current].classList.add('is-active');
            dots[current].classList.add('is-active');
        }

        function stop() {
            if (timer) clearInterval(timer);
        }

        function start() {
            if (reduceMotion) return;
            stop();
            timer = setInterval(function () { show(current + 1); }, DELAY);
        }

        slider.querySelector('[data-next]').addEventListener('click', function () {
            show(current + 1);
            start();
        });

        slider.querySelector('[data-prev]').addEventListener('click', function () {
            show(current - 1);
            start();
        });

        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                show(parseInt(dot.getAttribute('data-dot'), 10));
                start();
            });
        });

        slider.addEventListener('mouseenter', stop);
        slider.addEventListener('mouseleave', start);

        start();
    });
})();
</script>

<?php include __DIR__ . '/model/footer.php'; ?>
