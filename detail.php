<?php

require __DIR__ . '/model/Connection.php';
require __DIR__ . '/model/helpers.php';

// Mengambil ID anime
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Mengambil data anime
$stmt = $pdo->prepare("
    SELECT *
    FROM anime
    WHERE id = ?
");

$stmt->execute([$id ?: 0]);

$anime = $stmt->fetch();

// Memeriksa apakah anime ditemukan
if (!$anime) {
    http_response_code(404);
    exit('Anime tidak ditemukan. <a href="katalog.php">Kembali</a>');
}

// Judul halaman
$pageTitle = $anime['title'] . ' — Tubes';

// Mengecek apakah anime sudah difavoritkan oleh pengunjung ini
$isFavorite = false;
$visitorId = visitor_id();
if ($visitorId !== null && $anime['status'] !== 'Upcoming') {
    $favStmt = $pdo->prepare('SELECT 1 FROM favorites WHERE visitor_id = ? AND anime_id = ? LIMIT 1');
    $favStmt->execute([$visitorId, $anime['id']]);
    $isFavorite = (bool) $favStmt->fetchColumn();
}

// Memanggil header
include __DIR__ . '/model/header.php';

?>

<section class="detail-layout">

    <div class="detail-poster">

        <img
            src="<?= e(poster_url($anime['poster'])) ?>"
            alt="Poster <?= e($anime['title']) ?>"
        >

    </div>

    <div class="detail-copy">

        <span class="eyebrow">
            DETAIL ANIME
        </span>

        <h1>
            <?= e($anime['title']) ?>
        </h1>

        <div class="detail-meta">

            <span>
                ★ <?= e($anime['rating']) ?>
            </span>

            <span>
                <?= e($anime['release_year']) ?>
            </span>

            <span>
                <?= e($anime['status']) ?>
            </span>

        </div>

        <p class="genre-line">
            <?= e($anime['genre']) ?>
        </p>

        <p>
            <?= nl2br(e($anime['synopsis'])) ?>
        </p>

        <?php if ($anime['video_url']): ?>

            <a
                class="btn btn-primary"
                href="nonton.php?id=<?= (int) $anime['id'] ?>"
            >
                ▶ Tonton Anime
            </a>

        <?php else: ?>

            <p class="muted">
                Video belum ditambahkan oleh admin.
            </p>

        <?php endif; ?>

        <?php if ($anime['status'] !== 'Upcoming'): ?>

            <form method="post" action="favorit_toggle.php" class="fav-form">
                <input type="hidden" name="id" value="<?= (int) $anime['id'] ?>">
                <input type="hidden" name="back" value="detail.php?id=<?= (int) $anime['id'] ?>">
                <button type="submit" class="btn btn-primary">
                    <?= $isFavorite ? '♥ Hapus dari Favorit' : '♡ Tambah ke Favorit' ?>
                </button>
            </form>

        <?php else: ?>

            <p class="muted">Anime yang belum rilis belum bisa difavoritkan.</p>

        <?php endif; ?>

        <a class="back-link" href="katalog.php">
            ← Kembali ke katalog
        </a>

    </div>

</section>

<?php include __DIR__ . '/model/footer.php'; ?>