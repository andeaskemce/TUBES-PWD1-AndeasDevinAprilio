<?php

require __DIR__ . '/model/Connection.php';
require __DIR__ . '/model/helpers.php';

// Judul halaman
$pageTitle = 'Katalog Anime — Tubes';

// Mengambil kata pencarian
$q = trim($_GET['q'] ?? '');

// Mengambil genre yang dipilih
$genre = trim($_GET['genre'] ?? '');

// Mengambil pilihan pengurutan
$sort = $_GET['sort'] ?? 'latest';

// Membuat query dasar
$sql = "SELECT * FROM anime WHERE 1 = 1";
$params = [];

// Menambahkan pencarian judul
if ($q !== '') {
    $sql .= " AND title LIKE ?";
    $params[] = "%$q%";
}

// Menambahkan filter genre
if ($genre !== '') {
    $sql .= " AND genre LIKE ?";
    $params[] = "%$genre%";
}

// Menentukan pengurutan data
switch ($sort) {

    case 'popular':
        $order = 'rating DESC';
        break;

    case 'ongoing':
        $order = "status = 'Ongoing' DESC, created_at DESC";
        break;

    default:
        $order = 'created_at DESC';
        break;

}

// Menjalankan query
$sql .= " ORDER BY $order";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$animes = $stmt->fetchAll();

// Memanggil header
include __DIR__ . '/model/header.php';

?>

<section class="page-intro">

    <span class="eyebrow">
        JELAJAHI DUNIA ANIME
    </span>

    <h1>Katalog Anime</h1>

    <p>
        Pilih cerita yang ingin kamu ikuti hari ini.
    </p>

</section>

<section class="catalog-tools" id="search">

    <form class="search-form" method="get">

        <span>⌕</span>

        <input
            type="search"
            name="q"
            placeholder="Cari judul anime..."
            value="<?= e($q) ?>"
        >

        <input
            type="hidden"
            name="genre"
            value="<?= e($genre) ?>"
        >

        <input
            type="hidden"
            name="sort"
            value="<?= e($sort) ?>"
        >

        <button class="btn btn-primary">
            Cari
        </button>

    </form>

    <div class="filter-row">

        <a
            class="<?= $genre === '' ? 'filter-active' : '' ?>"
            href="katalog.php"
        >
            Semua
        </a>

        <?php foreach (
            ['Action', 'Adventure', 'Fantasy', 'Romance', 'Comedy', 'Drama']
            as $g
        ): ?>

            <a
                class="<?= $genre === $g ? 'filter-active' : '' ?>"
                href="katalog.php?genre=<?= urlencode($g) ?>"
            >
                <?= e($g) ?>
            </a>

        <?php endforeach; ?>

        <select
            onchange="location.href='katalog.php?sort='+this.value"
            aria-label="Urutkan anime"
        >

            <option value="latest" <?= $sort === 'latest' ? 'selected' : '' ?>>
                Terbaru
            </option>

            <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>
                Rating tertinggi
            </option>

            <option value="ongoing" <?= $sort === 'ongoing' ? 'selected' : '' ?>>
                Ongoing
            </option>

        </select>

    </div>

</section>

<section class="content-section">

    <div class="anime-grid">

        <?php foreach ($animes as $anime): ?>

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

        <?php if (!$animes): ?>

            <div class="empty-state">
                Anime tidak ditemukan.
                Coba kata kunci atau genre lain.
            </div>

        <?php endif; ?>

    </div>

</section>

<?php include __DIR__ . '/model/footer.php'; ?>