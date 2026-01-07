<?php
session_start();

// Cek apakah ada kiriman mode dari tombol
if (isset($_GET['mode'])) {
    $mode = $_GET['mode'];
    
    // Simpan ke session (berlaku selama browser tidak ditutup)
    if ($mode == 'dark') {
        $_SESSION['theme'] = 'dark-mode';
    } else {
        $_SESSION['theme'] = 'light-mode';
    }
}

// Kembalikan user ke halaman sebelumnya
header("Location: " . $_SERVER['HTTP_REFERER']);
exit();