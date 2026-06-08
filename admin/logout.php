<?php
// Memulai akses session
session_start();
// Mengosongkan semua data session (menghapus status login)
$_SESSION = [];
// Menghancurkan session di server
session_destroy();
// Memindahkan user kembali ke halaman login
header('Location: login.php');
exit;