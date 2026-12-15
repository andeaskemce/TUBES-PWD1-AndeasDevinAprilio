<?php

// Memulai session apabila belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Memastikan hanya admin yang dapat membuka halaman admin
function admin_only(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

// Membuat token keamanan formulir
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Memeriksa token keamanan ketika formulir dikirim
function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Permintaan tidak valid. Muat ulang halaman.');
    }
}