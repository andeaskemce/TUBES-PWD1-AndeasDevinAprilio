<?php

require_once __DIR__ . '/../model/auth.php';

// Menghapus seluruh data session
$_SESSION = [];

// Menghapus session admin
session_destroy();

// Kembali ke halaman login
header('Location: login.php');
exit;