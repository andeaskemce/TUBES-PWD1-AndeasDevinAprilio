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

// Memeriksa data anime
if (!$anime) {
    http_response_code(404);
    exit('Anime tidak ditemukan.');
}

// Judul halaman
$pageTitle = 'Nonton ' . $anime['title'] . ' — Tubes';

// Memanggil header
include __DIR__ . '/model/header.php';

// Mengambil URL video dari database
$url = $anime['video_url'];

?>

<section class="watch-page">

    <a
        class="back-link"
        href="detail.php?id=<?= (int) $anime['id'] ?>"
    >
        ← Kembali ke detail
    </a>

    <h1>
        <?= e($anime['title']) ?>
    </h1>

    <div class="video-frame">

        <?php if (
            $url &&
            preg_match(
                '~^https://(www\.)?(youtube\.com/embed/|player\.vimeo\.com/video/)~',
                $url
            )
        ): ?>

            <iframe
                src="<?= e($url) ?>"
                title="Pemutar video <?= e($anime['title']) ?>"
                allowfullscreen
                loading="lazy"
            ></iframe>

        <?php else: ?>

            <div class="video-placeholder">

                <span>▶</span>

                <p>
                    Video belum tersedia atau URL embed tidak valid.
                </p>

            </div>

        <?php endif; ?>

    </div>

    <p class="muted">
        Tubes hanya menampilkan tautan video yang dimasukkan administrator.
    </p>

</section>

<?php include __DIR__ . '/model/footer.php'; ?>