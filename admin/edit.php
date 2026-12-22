<?php
require __DIR__ . '/_init.php';

$adminTitle = 'Edit Anime';
$error = '';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}
if (!$id) {
    header('Location: anime.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM anime WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$anime = $stmt->fetch();
if (!$anime) {
    header('Location: anime.php?error=notfound');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $form = [
        'title' => trim($_POST['title'] ?? ''),
        'genre' => trim($_POST['genre'] ?? ''),
        'release_year' => filter_var($_POST['release_year'] ?? null, FILTER_VALIDATE_INT),
        'rating' => filter_var($_POST['rating'] ?? '0', FILTER_VALIDATE_FLOAT),
        'status' => $_POST['status'] ?? '',
        'poster' => basename($_POST['poster'] ?? $anime['poster']),
        'video_url' => trim($_POST['video_url'] ?? ''),
        'synopsis' => trim($_POST['synopsis'] ?? '')
    ];

    try {
        if ($form['title'] === '' || $form['genre'] === '') {
            throw new RuntimeException('Judul dan genre wajib diisi.');
        }
        if ($form['release_year'] === false || $form['release_year'] < 1950 || $form['release_year'] > 2100) {
            throw new RuntimeException('Tahun rilis tidak valid.');
        }
        if ($form['rating'] === false || $form['rating'] < 0 || $form['rating'] > 10) {
            throw new RuntimeException('Rating harus antara 0 sampai 10.');
        }
        if (!in_array($form['status'], ['Ongoing', 'Completed', 'Upcoming'], true)) {
            throw new RuntimeException('Status anime tidak valid.');
        }
        $allowedBuiltinPosters = array_map(static fn($n) => "poster-$n.svg", range(1, 6));
        $isCurrentUploadedPoster = ($form['poster'] === basename($anime['poster']) && !in_array($form['poster'], $allowedBuiltinPosters, true));
        if (!in_array($form['poster'], $allowedBuiltinPosters, true) && !$isCurrentUploadedPoster) {
            throw new RuntimeException('Pilihan poster tidak valid.');
        }

        $oldPoster = $anime['poster'];
        $uploadedPoster = upload_poster($_FILES['poster_file'] ?? []);
        if ($uploadedPoster !== null) {
            $form['poster'] = $uploadedPoster;
        }

        $update = $pdo->prepare('UPDATE anime SET title=?, genre=?, release_year=?, rating=?, status=?, poster=?, video_url=?, synopsis=? WHERE id=?');
        $update->execute([
            $form['title'], $form['genre'], $form['release_year'], $form['rating'],
            $form['status'], $form['poster'], $form['video_url'], $form['synopsis'], $id
        ]);

        // Hapus file poster lama hanya jika file tersebut berada di folder uploads.
        if ($form['poster'] !== $oldPoster) {
            $oldPath = __DIR__ . '/../uploads/' . basename($oldPoster);
            if (is_file($oldPath)) {
                unlink($oldPath);
            }
        }
        header('Location: anime.php?success=updated');
        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
        $anime = array_merge($anime, $form);
    }
}

include __DIR__ . '/_header.php';
?>
<div class="admin-heading">
    <div><span class="eyebrow">PERBARUI KONTEN</span><h1>Edit Anime</h1><p>Ubah informasi anime yang dipilih.</p></div>
</div>
<section class="admin-panel form-panel">
    <?php if ($error !== ''): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="admin-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= (int) $id ?>">
        <label>Judul Anime<input type="text" name="title" maxlength="150" value="<?= e($anime['title']) ?>" required></label>
        <label>Genre<input type="text" name="genre" maxlength="100" value="<?= e($anime['genre']) ?>" required></label>
        <div class="form-row">
            <label>Tahun Rilis<input type="number" name="release_year" min="1950" max="2100" value="<?= e($anime['release_year']) ?>" required></label>
            <label>Rating<input type="number" name="rating" min="0" max="10" step="0.1" value="<?= e($anime['rating']) ?>"></label>
        </div>
        <div class="form-row">
            <label>Status<select name="status">
                <option value="Ongoing" <?= $anime['status'] === 'Ongoing' ? 'selected' : '' ?>>Ongoing</option>
                <option value="Completed" <?= $anime['status'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                <option value="Upcoming" <?= $anime['status'] === 'Upcoming' ? 'selected' : '' ?>>Upcoming</option>
            </select></label>
            <label>Poster Bawaan<select name="poster">
                <?php if (!preg_match('/^poster-[1-6]\.svg$/', $anime['poster'])): ?>
                    <option value="<?= e(basename($anime['poster'])) ?>" selected>Poster yang sedang digunakan</option>
                <?php endif; ?>
                <?php for ($i = 1; $i <= 6; $i++): $posterName = "poster-$i.svg"; ?>
                    <option value="<?= e($posterName) ?>" <?= $anime['poster'] === $posterName ? 'selected' : '' ?>>Poster <?= $i ?></option>
                <?php endfor; ?>
            </select></label>
        </div>
        <div class="poster-preview"><img class="table-poster" src="<?= e(poster_url($anime['poster'], true)) ?>" alt="Poster saat ini"><p>Poster saat ini. Upload poster baru jika ingin menggantinya.</p></div>
        <label>Upload Poster Baru<input type="file" name="poster_file" accept=".jpg,.jpeg,.png,.webp"><small>JPG, PNG, WEBP. Maksimal 3 MB.</small></label>
        <label>URL Video Embed (opsional)<input type="url" name="video_url" value="<?= e($anime['video_url']) ?>" placeholder="https://www.youtube.com/embed/..."></label>
        <label>Sinopsis<textarea name="synopsis" rows="5"><?= e($anime['synopsis']) ?></textarea></label>
        <div class="form-actions"><a class="btn btn-outline" href="anime.php">Batal</a><button type="submit" class="btn btn-primary">Simpan Perubahan</button></div>
    </form>
</section>
<?php include __DIR__ . '/_footer.php'; ?>
