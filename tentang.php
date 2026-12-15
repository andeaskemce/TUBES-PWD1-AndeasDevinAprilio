<?php

require __DIR__ . '/model/helpers.php';

// Judul halaman
$pageTitle = 'Tentang — Tubes';

// Memanggil header
include __DIR__ . '/model/header.php';

?>

<section class="page-intro">

    <span class="eyebrow">
        TENTANG KAMI
    </span>

    <h1>
        Tubes, ruang untuk pecinta anime.
    </h1>

    <p>
        Website katalog anime sederhana yang dibuat
        sebagai proyek pembelajaran PHP, MySQL,
        HTML, CSS, dan JavaScript.
    </p>

</section>

<section class="promo-banner">

    <div>

        <h2>
            Jelajahi cerita favoritmu.
        </h2>

        <p>
            Temukan anime berdasarkan judul dan genre melalui katalog.
        </p>

    </div>

    <a class="btn btn-primary" href="katalog.php">
        Lihat Katalog →
    </a>

</section>

<?php include __DIR__ . '/model/footer.php'; ?>