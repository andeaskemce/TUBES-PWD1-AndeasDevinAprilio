<?php

// Memanggil koneksi database
require_once __DIR__ . '/../model/Connection.php';

// Memanggil fungsi bantuan
require_once __DIR__ . '/../model/helpers.php';

// Memanggil sistem keamanan admin
require_once __DIR__ . '/../model/auth.php';

// Memastikan pengguna sudah login
admin_only();