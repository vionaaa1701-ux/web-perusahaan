<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/alert.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        set_flash('error', 'Email dan password wajib diisi.');
        header('Location: login.php');
        exit;
    }

    $stmt = $conn->prepare('SELECT id, nama, email, password, role FROM users WHERE email = ? LIMIT 1');
    if (!$stmt) {
        set_flash('error', 'Terjadi kesalahan sistem saat memproses login.');
        header('Location: login.php');
        exit;
    }

    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_nama'] = $user['nama'];
        $_SESSION['user_role'] = $user['role'];

        set_flash('success', 'Berhasil login. Selamat datang, ' . $user['nama'] . '!');
        header('Location: index.php');
        exit;
    }

    set_flash('error', 'Email atau password tidak sesuai.');
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Akun - Web Perusahaan</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/alert.css">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 24px 16px;
            font-family: Arial, sans-serif;
            background-color: #f9f6f0;
            color: #2b2623;
            line-height: 1.5;
        }
        .login-wrapper {
            max-width: 440px;
            margin: 48px auto;
        }
        .card {
            background-color: #fffdf9;
            border: 1px solid #e3d8c6;
            border-radius: 8px;
            padding: 24px;
        }
        .card-title {
            margin: 0 0 18px 0;
            font-size: 24px;
            color: #26211e;
        }
        .form-group {
            margin-bottom: 14px;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            color: #3a322d;
        }
        .form-group input {
            width: 100%;
            padding: 10px 12px;
            font-size: 14px;
            border: 1px solid #cfc2ae;
            border-radius: 6px;
            background-color: #ffffff;
            color: #26211e;
        }
        .form-group input:focus {
            outline: none;
            border-color: #b55a3c;
        }
        .btn {
            display: inline-block;
            padding: 10px 16px;
            font-size: 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            background-color: #b55a3c;
            color: #ffffff;
        }
        .btn-full { width: 100%; }
        .flash-container { margin: 0 0 16px 0; }
        .flash-alert {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 6px;
            font-size: 14px;
            border: 1px solid transparent;
        }
        .flash-alert--success {
            background-color: #e8f5e9;
            color: #1b5e20;
            border-color: #a5d6a7;
        }
        .flash-alert--error {
            background-color: #ffebee;
            color: #b71c1c;
            border-color: #ef9a9a;
        }
        .flash-alert__close {
            background: transparent;
            border: none;
            color: inherit;
            font-size: 18px;
            cursor: pointer;
            padding: 0 4px;
        }
    </style>
</head>
<body>
    <main class="login-wrapper">
        <div class="card">
            <h1 class="card-title">Login Akun</h1>

            <?php require_once __DIR__ . '/includes/flash_alert.php'; ?>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-full">Masuk</button>
            </form>
        </div>
    </main>
</body>
</html>