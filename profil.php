<?php
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/koneksi.php';

$db = $koneksi ?? ($conn ?? null);
if (!($db instanceof mysqli)) {
    http_response_code(500);
    die('Koneksi database tidak tersedia.');
}

$userId = (int)($_SESSION['user_id'] ?? $_SESSION['id'] ?? 0);
if ($userId <= 0) {
    header('Location: login.php');
    exit;
}

$maxSize = 2 * 1024 * 1024; // 2 MB
$allowedMimeToExt = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];

$uploadDir = __DIR__ . '/upload_profil';
$uploadUrlBase = 'upload_profil';
$defaultAvatar = 'OIP.jpg';

$pesanSukses = '';
$pesanError = '';

$stmtUser = mysqli_prepare($db, "SELECT id, nama, email, role, foto_profil FROM users WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmtUser, 'i', $userId);
mysqli_stmt_execute($stmtUser);
$resUser = mysqli_stmt_get_result($stmtUser);
$user = mysqli_fetch_assoc($resUser);
mysqli_stmt_close($stmtUser);

if (!$user) {
    die('Data pengguna tidak ditemukan.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto_profil'])) {
    $file = $_FILES['foto_profil'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $pesanError = match ($file['error']) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ukuran file melebihi batas maksimum yang diizinkan server.',
            UPLOAD_ERR_NO_FILE => 'Silakan pilih file gambar terlebih dahulu.',
            default => 'Terjadi kesalahan saat mengunggah file (kode: ' . (int)$file['error'] . ').',
        };
    } elseif ($file['size'] <= 0 || $file['size'] > $maxSize) {
        $pesanError = 'Ukuran file gambar maksimal 2 MB.';
    } else {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = $finfo ? finfo_file($finfo, $file['tmp_name']) : false;
        if ($finfo) {
            finfo_close($finfo);
        }

        $imgInfo = @getimagesize($file['tmp_name']);

        if (!is_string($mimeType) || !isset($allowedMimeToExt[$mimeType]) || $imgInfo === false) {
            $pesanError = 'Tipe file tidak valid. Hanya diperbolehkan JPG, JPEG, PNG, atau WEBP.';
        } else {
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $ext = $allowedMimeToExt[$mimeType];
            $namaFileBaru = 'profil_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $tujuanPath = $uploadDir . '/' . $namaFileBaru;

            if (!move_uploaded_file($file['tmp_name'], $tujuanPath)) {
                $pesanError = 'Gagal menyimpan file foto ke folder server.';
            } else {
                $fotoLama = $user['foto_profil'] ?? '';

                $stmtUpdate = mysqli_prepare($db, "UPDATE users SET foto_profil = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmtUpdate, 'si', $namaFileBaru, $userId);

                if (mysqli_stmt_execute($stmtUpdate)) {
                    if (!empty($fotoLama) && $fotoLama !== $namaFileBaru) {
                        $pathLama = realpath($uploadDir . '/' . basename($fotoLama));
                        $realUploadDir = realpath($uploadDir);
                        if ($pathLama && $realUploadDir && str_starts_with($pathLama, $realUploadDir) && is_file($pathLama)) {
                            @unlink($pathLama);
                        }
                    }

                    $user['foto_profil'] = $namaFileBaru;
                    $pesanSukses = 'Foto profil berhasil diperbarui.';
                } else {
                    @unlink($tujuanPath);
                    $pesanError = 'Gagal memperbarui data foto profil di database.';
                }

                mysqli_stmt_close($stmtUpdate);
            }
        }
    }
}

$fotoTampil = (!empty($user['foto_profil']) && is_file($uploadDir . '/' . basename($user['foto_profil'])))
    ? $uploadUrlBase . '/' . rawurlencode(basename($user['foto_profil']))
    : $defaultAvatar;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil & Foto Profil - Web Perusahaan</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f8f6f2; margin: 0; padding: 30px; color: #222; }
    .card { max-width: 520px; margin: 0 auto; background: #fff; border: 1px solid #e2ddd5; border-radius: 8px; padding: 24px; }
    .avatar { width: 110px; height: 110px; border-radius: 50%; object-fit: cover; border: 2px solid #ccc; display: block; margin-bottom: 14px; }
    .alert-ok { background: #e8f5e9; color: #1b5e20; padding: 10px 12px; border-radius: 5px; margin-bottom: 14px; }
    .alert-err { background: #ffebee; color: #b71c1c; padding: 10px 12px; border-radius: 5px; margin-bottom: 14px; }
    .btn { background: #9c4a2b; color: #fff; border: none; padding: 9px 16px; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; }
    .btn-secondary { background: #666; }
    .hint { font-size: 13px; color: #555; margin-top: 6px; }
  </style>
</head>
<body>
  <div class="card">
    <h2>Foto Profil Akun</h2>

    <?php if ($pesanSukses !== ''): ?>
      <div class="alert-ok"><?= htmlspecialchars($pesanSukses, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($pesanError !== ''): ?>
      <div class="alert-err"><?= htmlspecialchars($pesanError, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <img src="<?= htmlspecialchars($fotoTampil, ENT_QUOTES, 'UTF-8') ?>" alt="Foto Profil" class="avatar">

    <p><strong>Nama:</strong> <?= htmlspecialchars((string)($user['nama'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars((string)($user['email'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Role:</strong> <?= htmlspecialchars((string)($user['role'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></p>

    <form method="POST" enctype="multipart/form-data">
      <label for="foto_profil"><strong>Pilih Foto Profil Baru:</strong></label><br><br>
      <input type="file" id="foto_profil" name="foto_profil" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
      <div class="hint">Format: JPG, JPEG, PNG, atau WEBP. Maksimal ukuran: 2 MB.</div>
      <br>
      <button type="submit" class="btn">Upload Foto</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</body>
</html>