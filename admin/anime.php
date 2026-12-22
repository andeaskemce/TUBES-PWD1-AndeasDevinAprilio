<?php

require __DIR__ . '/_init.php';

// Judul halaman admin
$adminTitle = 'Data Anime';

// Mengambil seluruh data anime
$allowedStatus = ['Ongoing', 'Completed', 'Upcoming'];
$filterStatus = in_array($_GET['status'] ?? '', $allowedStatus, true) ? $_GET['status'] : '';

if ($filterStatus !== '') {
    $stmt = $pdo->prepare("
        SELECT *
        FROM anime
        WHERE status = ?
        ORDER BY created_at DESC
    ");
    $stmt->execute([$filterStatus]);
    $rows = $stmt->fetchAll();
} else {
    $rows = $pdo->query("
        SELECT *
        FROM anime
        ORDER BY created_at DESC
    ")->fetchAll();
}

// Memanggil header admin
include __DIR__ . '/_header.php';

?>

<div class="admin-heading">

    <div>

        <span class="eyebrow">KELOLA KONTEN</span>

        <h1><?= $filterStatus === 'Upcoming' ? 'Segera Tayang' : 'Data Anime' ?></h1>

        <p>Tambah, ubah, dan hapus data anime.</p>

    </div>

    <a class="btn btn-primary" href="tambah.php<?= $filterStatus === 'Upcoming' ? '?status=Upcoming' : '' ?>">
        <?= $filterStatus === 'Upcoming' ? '＋ Tambah Upcoming' : '＋ Tambah Anime' ?>
    </a>

</div>

<?php if (isset($_GET['success'])): ?>

    <div class="alert alert-success">

        <?php
        $messages = [
            'added' => 'Anime berhasil ditambahkan.',
            'updated' => 'Anime berhasil diperbarui.',
            'deleted' => 'Anime berhasil dihapus.'
        ];

        echo e($messages[$_GET['success']] ?? 'Berhasil.');
        ?>

    </div>

<?php endif; ?>

<section class="admin-panel">

    <div class="table-wrap">

        <table>

            <thead>

                <tr>
                    <th>Poster</th>
                    <th>Judul</th>
                    <th>Genre</th>
                    <th>Tahun</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($rows as $row): ?>

                    <tr>

                        <td>

                            <img
                                class="table-poster"
                                src="<?= e(poster_url($row['poster'], true)) ?>"
                                alt="Poster <?= e($row['title']) ?>"
                            >

                        </td>

                        <td>
                            <b><?= e($row['title']) ?></b>
                        </td>

                        <td>
                            <?= e($row['genre']) ?>
                        </td>

                        <td>
                            <?= e($row['release_year']) ?>
                        </td>

                        <td>
                            <?= e($row['status']) ?>
                        </td>

                        <td class="actions">

                            <a
                                class="action-edit"
                                href="edit.php?id=<?= (int) $row['id'] ?>"
                            >
                                Edit
                            </a>

                            <form
                                method="post"
                                action="hapus.php"
                                data-confirm="Yakin ingin menghapus anime ini?"
                            >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= e(csrf_token()) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= (int) $row['id'] ?>"
                                >

                                <button
                                    type="submit"
                                    class="action-delete"
                                >
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (!$rows): ?>

                    <tr>
                        <td colspan="6">
                            Belum ada data anime.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<?php include __DIR__ . '/_footer.php'; ?>