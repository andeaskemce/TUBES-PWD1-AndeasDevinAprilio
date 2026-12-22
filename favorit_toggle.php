<?php

require __DIR__ . '/model/Connection.php';
require __DIR__ . '/model/helpers.php';

// Hanya menerima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: favorit.php');
    exit;
}

$animeId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

// Halaman tujuan setelah tombol ditekan (hanya path lokal yang diizinkan)
$back = (string) ($_POST['back'] ?? 'favorit.php');
if (!preg_match('/^[a-zA-Z0-9_.?=&\/-]+$/', $back) || strpos($back, '//') !== false) {
    $back = 'favorit.php';
}

if (!$animeId) {
    header('Location: ' . $back);
    exit;
}

// Anime yang belum rilis tidak bisa difavoritkan
$stmt = $pdo->prepare('SELECT status FROM anime WHERE id = ? LIMIT 1');
$stmt->execute([$animeId]);
$status = $stmt->fetchColumn();

if ($status === false || $status === 'Upcoming') {
    header('Location: ' . $back);
    exit;
}

$visitorId = ensure_visitor_id();

// Jika sudah ada, hapus (toggle off). Jika belum, tambahkan.
$del = $pdo->prepare('DELETE FROM favorites WHERE visitor_id = ? AND anime_id = ?');
$del->execute([$visitorId, $animeId]);

if ($del->rowCount() === 0) {
    $ins = $pdo->prepare('INSERT INTO favorites (visitor_id, anime_id) VALUES (?, ?)');
    $ins->execute([$visitorId, $animeId]);
}

header('Location: ' . $back);
exit;
