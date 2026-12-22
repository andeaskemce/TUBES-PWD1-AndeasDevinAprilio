<?php

require __DIR__ . '/model/helpers.php';

// Judul halaman
$pageTitle = 'Tentang — Tubes';

// Memanggil header
include __DIR__ . '/model/header.php';

?>

<style>
    .about-hero {
        max-width: 1100px;
        margin: 24px auto 0;
        padding: 48px 32px;
        border-radius: 24px;
        background: linear-gradient(135deg, #3d5a5c 0%, #5c7c78 55%, #8aa6a0 100%);
        color: #ffffff;
    }

    .about-hero .eyebrow {
        color: #cfe8e2;
        letter-spacing: 0.12em;
        font-size: 12px;
        font-weight: 700;
    }

    .about-hero h1 {
        margin: 10px 0 12px;
        font-size: clamp(28px, 4vw, 40px);
        line-height: 1.15;
    }

    .about-hero p {
        margin: 0;
        max-width: 640px;
        color: #e8f3f0;
        line-height: 1.7;
    }

    .about-grid {
        max-width: 1100px;
        margin: 28px auto 0;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 18px;
    }

    .about-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 8px 24px rgba(40, 60, 60, 0.08);
    }

    .about-card .icon {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        display: grid;
        place-items: center;
        background: #e4efec;
        font-size: 20px;
        margin-bottom: 14px;
    }

    .about-card h3 {
        margin: 0 0 8px;
        font-size: 17px;
    }

    .about-card p {
        margin: 0;
        color: #5b6b6e;
        line-height: 1.6;
        font-size: 14px;
    }

    .about-cta {
        max-width: 1100px;
        margin: 28px auto 40px;
        padding: 28px 32px;
        border-radius: 20px;
        background: #e4efec;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .about-cta h2 {
        margin: 0 0 6px;
        font-size: 20px;
    }

    .about-cta p {
        margin: 0;
        color: #5b6b6e;
    }

    @media (max-width: 680px) {
        .about-hero {
            padding: 32px 22px;
        }
    }
</style>

<section class="about-hero">

    <span class="eyebrow">TENTANG TUBES</span>

    <h1>Ruang santai untuk pecinta anime.</h1>

    <p>
        Tubes adalah katalog anime sederhana untuk menemukan tontonan baru,
        mengikuti anime yang akan segera tayang, dan menyimpan judul favoritmu.
        Dibuat sebagai proyek pembelajaran PHP, MySQL, HTML, CSS, dan JavaScript.
    </p>

</section>

<section class="about-grid">

    <div class="about-card">
        <div class="icon">📚</div>
        <h3>Katalog Lengkap</h3>
        <p>Jelajahi anime berdasarkan judul, genre, atau status tayangnya.</p>
    </div>

    <div class="about-card">
        <div class="icon">◷</div>
        <h3>Segera Tayang</h3>
        <p>Lihat anime terbaru yang akan rilis, lengkap dengan poster dan sinopsisnya.</p>
    </div>

    <div class="about-card">
        <div class="icon">♥</div>
        <h3>Favorit Pribadi</h3>
        <p>Simpan anime yang sudah tayang ke daftar favoritmu. Daftar ini tersimpan di browser yang kamu pakai.</p>
    </div>

</section>

<section class="about-cta">

    <div>
        <h2>Mulai jelajahi katalog.</h2>
        <p>Cari judul atau genre favoritmu sekarang.</p>
    </div>

    <a class="btn btn-primary" href="katalog.php">
        Lihat Katalog →
    </a>

</section>

<?php include __DIR__ . '/model/footer.php'; ?>
