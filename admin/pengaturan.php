<?php

require __DIR__ . '/_init.php';

// Judul halaman admin
$adminTitle = 'Pengaturan Tampilan';

$error = '';

// Memproses formulir
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    try {

        // Warna latar section Segera Tayang
        $color = trim($_POST['upcoming_bg_color'] ?? '');

        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
            throw new RuntimeException('Warna latar harus berformat #RRGGBB.');
        }

        set_setting($pdo, 'upcoming_bg_color', $color);

        // Gambar latar: upload baru atau hapus gambar lama
        $oldImage = basename((string) get_setting($pdo, 'upcoming_bg_image', ''));
        $removeRequested = isset($_POST['remove_bg']);
        $newImage = upload_poster($_FILES['bg_file'] ?? []);

        if ($newImage !== null || $removeRequested) {
            set_setting($pdo, 'upcoming_bg_image', $newImage ?? '');

            if ($oldImage !== '' && is_file(__DIR__ . '/../uploads/' . $oldImage)) {
                unlink(__DIR__ . '/../uploads/' . $oldImage);
            }
        }

        header('Location: pengaturan.php?success=1');
        exit;

    } catch (Throwable $e) {

        $error = $e->getMessage();

    }
}

// Nilai yang sedang dipakai
$currentColor = get_setting($pdo, 'upcoming_bg_color', '#3f5d6b');

if (!preg_match('/^#[0-9a-fA-F]{6}$/', $currentColor)) {
    $currentColor = '#3f5d6b';
}

$currentImage = basename((string) get_setting($pdo, 'upcoming_bg_image', ''));
$hasImage = $currentImage !== '' && is_file(__DIR__ . '/../uploads/' . $currentImage);

// Memanggil header admin
include __DIR__ . '/_header.php';

?>

<div class="admin-heading">

    <div>

        <span class="eyebrow">TAMPILAN BERANDA</span>

        <h1>Pengaturan Tampilan</h1>

        <p>Atur latar belakang section Segera Tayang di halaman depan.</p>

    </div>

</div>

<?php if (isset($_GET['success'])): ?>

    <div class="alert alert-success">Pengaturan berhasil disimpan.</div>

<?php endif; ?>

<?php if ($error !== ''): ?>

    <div class="alert alert-error"><?= e($error) ?></div>

<?php endif; ?>

<section class="admin-panel form-panel">

    <form method="post" enctype="multipart/form-data" class="admin-form">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()) ?>"
        >

        <label>
            Warna latar
            <input type="color" name="upcoming_bg_color" value="<?= e($currentColor) ?>">
            <small>Dipakai jika tidak ada gambar latar.</small>
        </label>

        <?php if ($hasImage): ?>

            <div class="poster-preview">
                <img class="table-poster" src="../uploads/<?= e(rawurlencode($currentImage)) ?>" alt="Latar saat ini">
                <p>Gambar latar yang sedang dipakai.</p>
            </div>

            <label>
                <input type="checkbox" name="remove_bg" value="1">
                Hapus gambar latar, kembali ke warna
            </label>

        <?php endif; ?>

        <label>
            Upload Gambar Latar
            <input type="file" name="bg_file" accept=".jpg,.jpeg,.png,.webp">
            <small>JPG, PNG, WEBP. Maksimal 3 MB. Gambar baru akan menggantikan yang lama.</small>
        </label>

        <div class="form-actions">

            <button type="submit" class="btn btn-primary">
                Simpan Pengaturan
            </button>

        </div>

    </form>

</section>

<?php include __DIR__ . '/_footer.php'; ?>
