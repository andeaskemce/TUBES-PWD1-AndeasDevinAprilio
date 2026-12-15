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