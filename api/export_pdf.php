<?php
require_once __DIR__ . "/../config/auth.php";
require_role(["admin"]);

require_once __DIR__ . "/../config/koneksi.php";

$q = trim($_GET["q"] ?? "");
$sql = "SELECT id, nama_lengkap, email, no_hp, keperluan, pesan, dibuat_pada FROM pesan_kontak";
$params = [];
$types = "";

if ($q !== "") {
    $sql .= " WHERE nama_lengkap LIKE ? OR email LIKE ? OR no_hp LIKE ? OR keperluan LIKE ? OR pesan LIKE ?";
    $like = "%" . $q . "%";
    $params = [$like, $like, $like, $like, $like];
    $types = "sssss";
}

$sql .= " ORDER BY id DESC";
$stmt = mysqli_prepare($conn, $sql);
if ($q !== "") {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Pesan Kontak</title>
  <style>
    body { font-family: Arial, sans-serif; font-size: 12px; color: #222; }
    h2 { margin-bottom: 6px; }
    p { margin-top: 0; color: #555; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th, td { border: 1px solid #444; padding: 6px 8px; text-align: left; }
    th { background: #f2f2f2; }
    @media print { .no-print { display: none; } }
  </style>
</head>
<body>
  <div class="no-print" style="margin-bottom: 12px;">
    <button onclick="window.print()">Cetak / Simpan PDF</button>
    <a href="../index.php">Kembali</a>
  </div>
  <h2>Laporan Data Pesan Kontak</h2>
  <?php if ($q !== ""): ?>
    <p>Filter pencarian: <strong><?= htmlspecialchars($q) ?></strong></p>
  <?php endif; ?>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Nama Lengkap</th>
        <th>Email</th>
        <th>No HP</th>
        <th>Keperluan</th>
        <th>Pesan</th>
        <th>Dibuat Pada</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?= htmlspecialchars($row["id"]) ?></td>
          <td><?= htmlspecialchars($row["nama_lengkap"]) ?></td>
          <td><?= htmlspecialchars($row["email"]) ?></td>
          <td><?= htmlspecialchars($row["no_hp"]) ?></td>
          <td><?= htmlspecialchars($row["keperluan"]) ?></td>
          <td><?= htmlspecialchars($row["pesan"]) ?></td>
          <td><?= htmlspecialchars($row["dibuat_pada"]) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</body>
</html>