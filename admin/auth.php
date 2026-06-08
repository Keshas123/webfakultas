<?php
// Memulai fungsi session agar server bisa menyimpan data sementara (seperti status login)
session_start();

/**
 * FUNGSI: Cek Login
 * Menjaga halaman agar hanya bisa diakses setelah login berhasil.
 */
function require_admin() {
    // Cek apakah di "catatan" server (session) status login sudah bernilai TRUE
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        // Jika belum login, tendang balik ke halaman login
        header('Location: login.php');
        exit;
    }
}

/**
 * FUNGSI: CSRF Token (Anti-Hacker)
 * Membuat kode rahasia unik setiap kali form dimuat untuk mencegah serangan bajakan form.
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Memvalidasi apakah token yang dikirim user cocok dengan yang disimpan server
function verify_csrf_token($token) {
    // Menggunakan hash_equals untuk membandingkan teks rahasia dengan aman
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Fungsi bantuan untuk membuat input tersembunyi berisi token keamanan di dalam HTML form
function csrf_input() {
    return '<input type="hidden" name="csrf_token" value="' . generate_csrf_token() . '">';
}

// Jika validasi keamanan gagal, hentikan program
function require_csrf_or_die($token) {
    if (!verify_csrf_token($token)) {
        die('CSRF validation failed.');
    }
}