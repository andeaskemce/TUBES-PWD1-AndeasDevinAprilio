<?php
// Halaman login berdiri sendiri: jangan memanggil _init.php karena
// _init.php memang mensyaratkan admin sudah login.
require_once __DIR__ . '/../model/Connection.php';
require_once __DIR__ . '/../model/helpers.php';
require_once __DIR__ . '/../model/auth.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password, name FROM admins WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_username'] = $admin['username'];
            // Token CSRF baru setelah autentikasi berhasil.
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Username atau password tidak sesuai.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Tubes Anime</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="login-page">
    <main class="login-card">
        <a class="brand login-brand" href="../index.php">
            <span class="brand-mark">T</span><span>Tubes<span class="brand-dot">.</span></span>
        </a>
        <div class="login-lock">⌑</div>
        <h1>Login Administrator</h1>
        <p>Masuk untuk mengelola katalog anime.</p>
        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post" class="admin-form" autocomplete="on">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label>Username
                <input type="text" name="username" value="<?= e($username) ?>" autocomplete="username" required autofocus>
            </label>
            <label>Password
                <input type="password" name="password" autocomplete="current-password" required>
            </label>
            <button type="submit" class="btn btn-primary btn-full">Masuk</button>
        </form>
        <a class="back-link centered" href="../index.php">← Kembali ke website</a>
    </main>
</body>
</html>
