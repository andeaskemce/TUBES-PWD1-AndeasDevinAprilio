<?php

// Mengamankan teks sebelum ditampilkan
function e($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Mengambil alamat poster dari folder img atau uploads
function poster_url($poster, $admin = false): string
{
    $file = basename((string) $poster);

    $uploadPath = __DIR__ . '/../uploads/' . $file;
    $imagePath = __DIR__ . '/../img/' . $file;

    $prefix = $admin ? '../' : '';

    if ($file && is_file($uploadPath)) {
        return $prefix . 'uploads/' . rawurlencode($file);
    }

    if ($file && is_file($imagePath)) {
        return $prefix . 'img/' . rawurlencode($file);
    }

    return $prefix . 'img/poster-1.svg';
}

// Menyimpan poster yang diunggah admin
function upload_poster($file): ?string
{
    if (
        !isset($file['error']) ||
        $file['error'] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload poster gagal.');
    }

    if ($file['size'] > 3 * 1024 * 1024) {
        throw new RuntimeException('Ukuran poster maksimal 3 MB.');
    }

    $mimeTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $mime = mime_content_type($file['tmp_name']);

    if (!isset($mimeTypes[$mime])) {
        throw new RuntimeException('Poster harus JPG, PNG, atau WEBP.');
    }

    $folder = __DIR__ . '/../uploads/';

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $fileName = bin2hex(random_bytes(16)) . '.' . $mimeTypes[$mime];

    if (!move_uploaded_file(
        $file['tmp_name'],
        $folder . $fileName
    )) {
        throw new RuntimeException('Poster tidak berhasil disimpan.');
    }

    return $fileName;
}


// Mengambil nilai pengaturan dari tabel settings
function get_setting($pdo, string $key, string $default = ''): string
{
    try {
        $stmt = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = ? LIMIT 1');
        $stmt->execute([$key]);
        $value = $stmt->fetchColumn();

        return ($value === false || $value === null) ? $default : (string) $value;
    } catch (Throwable $e) {
        return $default;
    }
}

// Menyimpan nilai pengaturan ke tabel settings
function set_setting($pdo, string $key, string $value): void
{
    $stmt = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
    $stmt->execute([$key, $value]);
}

// Mengambil ID pengunjung dari cookie (null jika belum ada)
function visitor_id(): ?string
{
    $value = $_COOKIE['visitor_id'] ?? '';

    return preg_match('/^[a-f0-9]{32}$/', $value) ? $value : null;
}

// Membuat ID pengunjung baru bila belum ada. Harus dipanggil sebelum output HTML.
function ensure_visitor_id(): string
{
    $id = visitor_id();

    if ($id === null) {
        $id = bin2hex(random_bytes(16));
        setcookie('visitor_id', $id, [
            'expires' => time() + 60 * 60 * 24 * 365,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }

    return $id;
}
