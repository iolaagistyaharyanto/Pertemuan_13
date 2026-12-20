<?php
// config/flash.php - helper pesan flash
function set_flash($type, $message) {
    $_SESSION['flash_type']    = $type;     // 'success' atau 'error'
    $_SESSION['flash_message'] = $message;
}

function get_flash() {
    if (!isset($_SESSION['flash_message'])) {
        return null;
    }
    $flash = [
        'type' => $_SESSION['flash_type'] ?? 'success',
        'text' => $_SESSION['flash_message'],
    ];
    // Hapus setelah diambil, jadi hanya tampil sekali
    unset($_SESSION['flash_message'], $_SESSION['flash_type']);
    return $flash;
}