<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/auth.php';

$keyword = trim($_GET['q'] ?? '');
$rows = [];
$queryError = null;

if ($keyword !== '') {
    $like = '%' . $keyword . '%';
    $stmt = $conn->prepare(
        'SELECT id, nama_lengkap, email, no_hp, keperluan, pesan, dibuat_pada
         FROM pesan_kontak
         WHERE nama_lengkap LIKE ? OR email LIKE ? OR no_hp LIKE ? OR keperluan LIKE ? OR pesan LIKE ?
         ORDER BY id DESC'
    );
    if ($stmt) {
        $stmt->bind_param('sssss', $like, $like, $like, $like, $like);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($res && ($row = $res->fetch_assoc())) {
            $rows[] = $row;
        }
        $stmt->close();
    } else {
        $queryError = 'Gagal memuat data pesan kontak.';
    }
} else {
    $res = $conn->query(
        'SELECT id, nama_lengkap, email, no_hp, keperluan, pesan, dibuat_pada
         FROM pesan_kontak
         ORDER BY id DESC'
    );
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $rows[] = $row;
        }
    } else {
        $queryError = 'Gagal memuat data pesan kontak.';
    }
}

$namaUser = $_SESSION['user_nama'] ?? 'Admin Perusahaan';
$roleUser = $_SESSION['user_role'] ?? 'admin';
$exportQuery = $keyword !== '' ? '?q=' . urlencode($keyword) : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pesan Kontak - Web Perusahaan</title>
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
        .container { max-width: 1080px; margin: 0 auto; }
        .card {
            background-color: #fffdf9;
            border: 1px solid #e3d8c6;
            border-radius: 8px;
            padding: 20px 24px;
            margin-bottom: 18px;
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .page-title { margin: 0 0 18px 0; font-size: 28px; color: #26211e; }
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .search-form {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            flex: 1 1 360px;
        }
        .search-form input[type="text"] {
            flex: 1 1 220px;
            padding: 9px 12px;
            font-size: 14px;
            border: 1px solid #cfc2ae;
            border-radius: 6px;
            background-color: #ffffff;
            color: #26211e;
        }
        .export-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .btn {
            display: inline-block;
            padding: 9px 15px;
            font-size: 14px;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            background-color: #b55a3c;
            color: #ffffff;
        }
        .btn-secondary { background-color: #6b635b; color: #ffffff; }
        .table-wrapper {
            background-color: #fffdf9;
            border: 1px solid #e3d8c6;
            border-radius: 8px;
            overflow-x: auto;
        }
        .data-table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .data-table th, .data-table td {
            padding: 12px 14px;
            text-align: left;
            vertical-align: top;
            border-bottom: 1px solid #ece3d5;
        }
        .data-table th { background-color: #f3ece0; color: #2b2623; font-weight: 700; }
        .data-table tbody tr:last-child td { border-bottom: none; }
        .empty-row { text-align: center; color: #6b635b; padding: 20px 14px !important; }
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
        .flash-alert--success { background-color: #e8f5e9; color: #1b5e20; border-color: #a5d6a7; }
        .flash-alert--error { background-color: #ffebee; color: #b71c1c; border-color: #ef9a9a; }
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
    <main class="container">
        <div class="card topbar">
            <span>Login sebagai: <strong><?= htmlspecialchars($namaUser, ENT_QUOTES, 'UTF-8') ?></strong> (Role: <strong><?= htmlspecialchars($roleUser, ENT_QUOTES, 'UTF-8') ?></strong>)</span>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>

        <h1 class="page-title">Data Pesan Kontak</h1>

        <?php require_once __DIR__ . '/includes/flash_alert.php'; ?>

        <?php if ($queryError !== null): ?>
            <div class="flash-container">
                <div class="flash-alert flash-alert--error" role="alert">
                    <div class="flash-alert__text">
                        <strong>Gagal: </strong><?= htmlspecialchars($queryError, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="card toolbar">
            <form method="GET" action="index.php" class="search-form">
                <input
                    type="text"
                    name="q"
                    value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Cari nama, email, no HP, keperluan, pesan..."
                >
                <button type="submit" class="btn">Cari</button>
                <?php if ($keyword !== ''): ?>
                    <a href="index.php" class="btn btn-secondary">Reset</a>
                <?php endif; ?>
            </form>

            <div class="export-actions">
                <a href="api/export_excel.php<?= htmlspecialchars($exportQuery, ENT_QUOTES, 'UTF-8') ?>" class="btn">Export Excel</a>
                <a href="api/export_pdf.php<?= htmlspecialchars($exportQuery, ENT_QUOTES, 'UTF-8') ?>" class="btn">Export PDF</a>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Keperluan</th>
                        <th>Pesan</th>
                        <th>Dibuat Pada</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="7" class="empty-row">Tidak ada data pesan kontak yang ditemukan.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; ?>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nama_lengkap'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['no_hp'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['keperluan'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['pesan'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['dibuat_pada'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>