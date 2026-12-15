<?php

require __DIR__ . '/_init.php';

// Penghapusan hanya boleh dilakukan melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: anime.php');
    exit;
}

// Memeriksa token keamanan
verify_csrf();

// Mengambil ID anime
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: anime.php');
    exit;
}

// Mengambil nama poster sebelum menghapus data
$stmt = $pdo->prepare("
    SELECT poster
    FROM anime
    WHERE id = ?
");

$stmt->execute([$id]);

$anime = $stmt->fetch();

if ($anime) {

    // Menghapus data anime dari database
    $delete = $pdo->prepare("
        DELETE FROM anime
        WHERE id = ?
    ");

    $delete->execute([$id]);

    // Menghapus poster upload, bukan poster bawaan
    $posterFile = __DIR__ . '/../uploads/' . basename($anime['poster']);

    if (is_file($posterFile)) {
        unlink($posterFile);
    }
}

// Kembali ke daftar anime
header('Location: anime.php?success=deleted');
exit;