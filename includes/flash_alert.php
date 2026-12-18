<?php
require_once __DIR__ . '/../config/alert.php';

$alerts = [];

$flash = get_flash();
if ($flash !== null) {
    $alerts[] = $flash;
}

if (isset($pesanSukses) && is_string($pesanSukses) && $pesanSukses !== '') {
    $alerts[] = [
        'type'    => 'success',
        'message' => $pesanSukses,
    ];
}

if (isset($pesanError) && is_string($pesanError) && $pesanError !== '') {
    $alerts[] = [
        'type'    => 'error',
        'message' => $pesanError,
    ];
}
?>
<?php if (!empty($alerts)): ?>
    <div class="flash-container" aria-live="polite">
        <?php foreach ($alerts as $item): ?>
            <?php
            $isSuccess = $item['type'] === 'success';
            $modifier  = $isSuccess ? 'flash-alert--success' : 'flash-alert--error';
            $prefix    = $isSuccess ? 'Berhasil: ' : 'Gagal: ';
            ?>
            <div class="flash-alert <?= $modifier ?>" role="alert">
                <div class="flash-alert__text">
                    <strong><?= htmlspecialchars($prefix, ENT_QUOTES, 'UTF-8') ?></strong><?= htmlspecialchars($item['message'], ENT_QUOTES, 'UTF-8') ?>
                </div>
                <button type="button" class="flash-alert__close" aria-label="Tutup notifikasi" onclick="this.parentElement.remove();">&times;</button>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>