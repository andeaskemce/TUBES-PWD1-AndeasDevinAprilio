<?php

require __DIR__ . '/model/Connection.php';
require __DIR__ . '/model/helpers.php';

// Judul halaman
$pageTitle = 'Favorit — Tubes';

// Mengambil anime favorit milik pengunjung ini (yang sudah rilis)
$visitorId = visitor_id();
$favorites = [];

if ($visitorId !== null) {
    $stmt = $pdo->prepare("
        SELECT a.*
        FROM favorites f
        JOIN anime a ON a.id = f.anime_id
        WHERE f.visitor_id = ? AND a.status <> 'Upcoming'
        ORDER BY f.created_at DESC
    ");
    $stmt->execute([$visitorId]);
    $favorites = $stmt->fetchAll();
}

// Memanggil header
include __DIR__ . '/model/header.php';

?>

<style>
    .fav-remove {
        padding: 0 14px 14px;
    }

    .fav-remove button {
        width: 100%;
        border: 0;
        border-radius: 12px;
        padding: 9px;
        background: #eef4f2;
        color: #3d5a5c;
        font-weight: 700;
        cursor: pointer;
    }

    .fav-remove button:hover {
        background: #dfeae6;
    }
</style>

<section class="page-intro">

    <span class="eyebrow">FAVORIT SAYA</span>

    <h1>Anime yang kamu simpan.</h1>

    <p>
        Favorit disimpan di browser ini. Anime yang belum rilis belum bisa difavoritkan.
    </p>

</section>

<section class="content-section">

    <div class="anime-grid">

        <?php foreach ($favorites as $anime): ?>

            <div class="anime-card">

                <a href="detail.php?id=<?= (int) $anime['id'] ?>">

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

                        <h3><?= e($anime['title']) ?></h3>

                        <p>
                            <?= e($anime['genre']) ?>
                            <span>•</span>
                            <?= e($anime['release_year']) ?>
                        </p>

                    </div>

                </a>

                <form method="post" action="favorit_toggle.php" class="fav-remove">
                    <input type="hidden" name="id" value="<?= (int) $anime['id'] ?>">
                    <input type="hidden" name="back" value="favorit.php">
                    <button type="submit">♥ Hapus dari Favorit</button>
                </form>

            </div>

        <?php endforeach; ?>

        <?php if (!$favorites): ?>

            <div class="empty-state">
                Belum ada anime favorit.
                Buka detail anime lalu tekan "Tambah ke Favorit".
            </div>

        <?php endif; ?>

    </div>

</section>

<?php include __DIR__ . '/model/footer.php'; ?>
