<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function set_flash(string $type, string $message): void
{
    $allowedTypes = ['success', 'error'];
    $safeType = in_array($type, $allowedTypes, true) ? $type : 'error';

    $_SESSION['flash_alert'] = [
        'type'    => $safeType,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash_alert']) || !is_array($_SESSION['flash_alert'])) {
        return null;
    }

    $flash = $_SESSION['flash_alert'];
    unset($_SESSION['flash_alert']);

    if (empty($flash['message']) || !is_string($flash['message'])) {
        return null;
    }

    $type = ($flash['type'] ?? '') === 'success' ? 'success' : 'error';

    return [
        'type'    => $type,
        'message' => $flash['message'],
    ];
}