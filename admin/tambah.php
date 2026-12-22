<?php

require __DIR__ . '/_init.php';

// Judul halaman
$adminTitle = 'Tambah Anime';

$error = '';

// Nilai awal formulir
$anime = [
    'title' => '',
    'genre' => '',
    'release_year' => date('Y'),
    'rating' => '8.0',
    'status' => in_array($_GET['status'] ?? '', ['Ongoing', 'Completed', 'Upcoming'], true) ? $_GET['status'] : 'Ongoing',
    'poster' => 'poster-1.svg',
    'video_url' => '',
    'synopsis' => ''
];

// Memproses formulir
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    // Mengambil data dari formulir
    $anime = [
        'title' => trim($_POST['title'] ?? ''),
        'genre' => trim($_POST['genre'] ?? ''),
        'release_year' => (int) ($_POST['release_year'] ?? date('Y')),
        'rating' => (float) ($_POST['rating'] ?? 0),
        'status' => $_POST['status'] ?? 'Ongoing',
        'poster' => basename($_POST['poster'] ?? 'poster-1.svg'),
        'video_url' => trim($_POST['video_url'] ?? ''),
        'synopsis' => trim($_POST['synopsis'] ?? '')
    ];

    try {

        // Memeriksa data wajib
        if ($anime['title'] === '' || $anime['genre'] === '') {
            throw new RuntimeException('Judul dan genre wajib diisi.');
        }

        if (
            $anime['release_year'] < 1950 ||
            $anime['release_year'] > 2100
        ) {
            throw new RuntimeException('Tahun rilis tidak valid.');
        }

        if ($anime['rating'] < 0 || $anime['rating'] > 10) {
            throw new RuntimeException('Rating harus antara 0 sampai 10.');
        }

        if (!in_array($anime['status'], ['Ongoing', 'Completed', 'Upcoming'], true)) {
            throw new RuntimeException('Status anime tidak valid.');
        }

        // Mengunggah poster apabila admin memilih file
        $uploadedPoster = upload_poster($_FILES['poster_file'] ?? []);

        if ($uploadedPoster !== null) {
            $anime['poster'] = $uploadedPoster;
        }

        // Menyimpan anime ke database
        $stmt = $pdo->prepare("
            INSERT INTO anime (
                title,
                genre,
                release_year,
                rating,
                status,
                poster,
                video_url,
                synopsis,
                is_featured
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0)
        ");

        $stmt->execute([
            $anime['title'],
            $anime['genre'],
            $anime['release_year'],
            $anime['rating'],
            $anime['status'],
            $anime['poster'],
            $anime['video_url'],
            $anime['synopsis']
        ]);

        header('Location: anime.php?success=added');
        exit;

    } catch (Throwable $e) {

        $error = $e->getMessage();

    }
}

// Memanggil header admin
include __DIR__ . '/_header.php';

?>

<div class="admin-heading">

    <div>

        <span class="eyebrow">KONTEN BARU</span>

        <h1>Tambah Anime</h1>

        <p>Isi informasi anime yang ingin ditampilkan.</p>

    </div>

</div>

<section class="admin-panel form-panel">

    <?php if ($error): ?>

        <div class="alert alert-error">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <form
        method="post"
        enctype="multipart/form-data"
        class="admin-form"
    >

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()) ?>"
        >

        <label>
            Judul Anime

            <input
                type="text"
                name="title"
                maxlength="150"
                value="<?= e($anime['title']) ?>"
                required
            >
        </label>

        <label>
            Genre

            <input
                type="text"
                name="genre"
                maxlength="100"
                placeholder="Action, Fantasy"
                value="<?= e($anime['genre']) ?>"
                required
            >
        </label>

        <div class="form-row">

            <label>
                Tahun Rilis

                <input
                    type="number"
                    name="release_year"
                    min="1950"
                    max="2100"
                    value="<?= e($anime['release_year']) ?>"
                    required
                >
            </label>

            <label>
                Rating

                <input
                    type="number"
                    name="rating"
                    min="0"
                    max="10"
                    step="0.1"
                    value="<?= e($anime['rating']) ?>"
                >
            </label>

        </div>

        <div class="form-row">

            <label>
                Status

                <select name="status">

                    <option value="Ongoing" <?= $anime['status'] === 'Ongoing' ? 'selected' : '' ?>>
                        Ongoing
                    </option>

                    <option value="Completed" <?= $anime['status'] === 'Completed' ? 'selected' : '' ?>>
                        Completed
                    </option>

                    <option value="Upcoming" <?= $anime['status'] === 'Upcoming' ? 'selected' : '' ?>>
                        Upcoming
                    </option>

                </select>
            </label>

            <label>
                Poster Bawaan

                <select name="poster">

                    <?php for ($i = 1; $i <= 6; $i++): ?>

                        <option
                            value="poster-<?= $i ?>.svg"
                            <?= $anime['poster'] === "poster-$i.svg" ? 'selected' : '' ?>
                        >
                            Poster <?= $i ?>
                        </option>

                    <?php endfor; ?>

                </select>

            </label>

        </div>

        <label>
            Upload Poster Sendiri

            <input
                type="file"
                name="poster_file"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <small>
                Format JPG, PNG, WEBP. Maksimal 3 MB.
                Jika tidak diunggah, poster bawaan akan digunakan.
            </small>
        </label>

        <label>
            URL Video Embed (opsional)

            <input
                type="url"
                name="video_url"
                placeholder="https://www.youtube.com/embed/..."
                value="<?= e($anime['video_url']) ?>"
            >
        </label>

        <label>
            Sinopsis

            <textarea name="synopsis" rows="5"><?= e($anime['synopsis']) ?></textarea>
        </label>

        <div class="form-actions">

            <a class="btn btn-outline" href="anime.php">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                Simpan Anime
            </button>

        </div>

    </form>

</section>

<?php include __DIR__ . '/_footer.php'; ?>