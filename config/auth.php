<?php
require_once __DIR__ . '/alert.php';

function require_login(): void
{
    if (!isset($_SESSION['user_id'])) {
        set_flash('error', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
        header('Location: ../login.php');
        if (headers_sent() || !file_exists(__DIR__ . '/../login.php')) {
            header('Location: login.php');
        }
        exit;
    }
}

function require_role(string|array $roles): void
{
    require_login();

    $allowedRoles = is_array($roles) ? $roles : [$roles];
    $currentRole  = (string) ($_SESSION['user_role'] ?? '');

    if (!in_array($currentRole, $allowedRoles, true)) {
        set_flash('error', 'Anda tidak memiliki hak akses untuk fitur tersebut.');
        $target = file_exists(__DIR__ . '/../index.php') ? '../index.php' : 'index.php';
        header('Location: ' . $target);
        exit;
    }
}

// Otomatis cek login saat config/auth.php di-require langsung
if (!isset($_SESSION['user_id'])) {
    set_flash('error', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
    $loginTarget = file_exists(__DIR__ . '/../login.php') ? '../login.php' : 'login.php';
    header('Location: ' . $loginTarget);
    exit;
}