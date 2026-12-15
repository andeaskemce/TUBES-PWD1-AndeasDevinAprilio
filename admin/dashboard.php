<?php

require __DIR__ . '/_init.php';

// Mengatur judul halaman
$adminTitle = 'Dashboard';

// Menghitung seluruh anime
$total = (int) $pdo
    ->query("SELECT COUNT(*) FROM anime")
    ->fetchColumn();

// Menghitung anime yang masih ongoing
$ongoing = (int) $pdo
    ->query("SELECT COUNT(*) FROM anime WHERE status = 'Ongoing'")
    ->fetchColumn();

// Mengambil lima anime terbaru
$latest = $pdo->query("
    SELECT id, title, genre, created_at
    FROM anime
    ORDER BY created_at DESC
    LIMIT 5
")->fetchAll();

// Memanggil header admin
include __DIR__ . '/_header.php';

?>

<div class="admin-heading">

    <div>

        <span class="eyebrow">
            RINGKASAN
        </span>

        <h1>Dashboard</h1>

        <p>
            Halo, <?= e($_SESSION['admin_name'] ?? 'Admin') ?>.
            Selamat bekerja!
        </p>

    </div>

    <a class="btn btn-primary" href="tambah.php">
        ＋ Tambah Anime
    </a>

</div>

<div class="stats-grid">

    <div class="stat-card">

        <span>Total Anime</span>

        <strong><?= $total ?></strong>

        <small>Data di database</small>

    </div>

    <div class="stat-card">

        <span>Anime Ongoing</span>

        <strong><?= $ongoing ?></strong>

        <small>Status tayang</small>

    </div>

    <div class="stat-card">

        <span>Administrator</span>

        <strong>1</strong>

        <small>Akun pengelola</small>

    </div>

</div>

<section class="admin-panel">

    <div class="panel-heading">

        <h2>Anime Terbaru</h2>

        <a class="text-link" href="anime.php">
            Kelola semua →
        </a>

    </div>

    <?php if ($latest): ?>

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>
                        <th>Judul</th>
                        <th>Genre</th>
                        <th>Ditambahkan</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($latest as $row): ?>

                        <tr>

                            <td>
                                <?= e($row['title']) ?>
                            </td>

                            <td>
                                <?= e($row['genre']) ?>
                            </td>

                            <td>
                                <?= e($row['created_at']) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <p class="muted">
            Belum ada data anime.
        </p>

    <?php endif; ?>

</section>

<?php include __DIR__ . '/_footer.php'; ?>