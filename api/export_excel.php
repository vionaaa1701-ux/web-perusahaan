<?php
require_once __DIR__ . '/../config/auth.php';
require_role(['admin']);
require_once __DIR__ . '/../config/koneksi.php';

$db = $koneksi ?? ($conn ?? null);
if (!($db instanceof mysqli)) {
    http_response_code(500);
    die('Koneksi database tidak tersedia.');
}

$q = trim($_GET['q'] ?? '');

$sql = "SELECT id, nama_lengkap, email, no_hp, keperluan, pesan, dibuat_pada FROM pesan_kontak";
$params = [];
$types = '';

if ($q !== '') {
    $sql .= " WHERE nama_lengkap LIKE ? OR email LIKE ? OR no_hp LIKE ? OR keperluan LIKE ? OR pesan LIKE ?";
    $like = '%' . $q . '%';
    $params = [$like, $like, $like, $like, $like];
    $types = 'sssss';
}

$sql .= " ORDER BY id DESC";

$stmt = mysqli_prepare($db, $sql);
if (!$stmt) {
    http_response_code(500);
    die('Gagal menyiapkan query ekspor.');
}

if ($types !== '') {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="pesan_kontak.xls"');
header('Pragma: no-cache');
header('Expires: 0');

echo "\xEF\xBB\xBF";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #333; padding: 6px; text-align: left; vertical-align: top; }
th { background-color: #f0f0f0; }
.text-format { mso-number-format: "\@"; }
</style>
</head>
<body>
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
        <td><?= htmlspecialchars((string)$row['id'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string)$row['nama_lengkap'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string)$row['email'], ENT_QUOTES, 'UTF-8') ?></td>
        <td class="text-format"><?= htmlspecialchars((string)$row['no_hp'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string)$row['keperluan'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars((string)$row['pesan'], ENT_QUOTES, 'UTF-8') ?></td>
        <td class="text-format"><?= htmlspecialchars((string)$row['dibuat_pada'], ENT_QUOTES, 'UTF-8') ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
</body>
</html>
<?php
mysqli_stmt_close($stmt);
mysqli_close($db);