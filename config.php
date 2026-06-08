<?php
// --- TAHAP 1: PENGATURAN ERROR ---
// Kode ini wajib ada saat pengembangan agar kita tahu baris mana yang salah jika terjadi error
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Informasi kartu akses (kredensial) untuk masuk ke database MySQL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "unfari_db"; // Nama database yang digunakan

// Menyiapkan variabel awal untuk menyimpan status koneksi
$conn = null;
$db_error = null;

// --- TAHAP 2: FUNGSI KONEKSI DATABASE ---
function get_db_connection() {
    global $servername, $username, $password, $dbname, $conn, $db_error;

    // Jika variabel $conn sudah berisi koneksi yang aktif, gunakan yang sudah ada (efisiensi)
    if ($conn !== null && !$conn->connect_error) {
        return $conn;
    }

    // Mematikan laporan error internal mysqli agar kita bisa mengendalikan pesan error-nya sendiri
    mysqli_report(MYSQLI_REPORT_OFF);

    // Blok Try-Catch digunakan untuk mencoba koneksi, jika gagal maka akan ditangkap oleh Catch
    try {
        // Membuat objek koneksi baru menggunakan MySQLi
        $conn = new mysqli($servername, $username, $password, $dbname);
        // Mengecek apakah ada kesalahan saat proses menyambungkan
        if ($conn->connect_error) {
            $db_error = $conn->connect_error;
            // Jika gagal konek, tampilkan pesan bantuan yang mudah dimengerti
            die("<h1>Koneksi Database Gagal!</h1><p>Pastikan XAMPP (MySQL) aktif dan database <b>'$dbname'</b> sudah dibuat melalui phpMyAdmin.</p><p>Error: " . htmlspecialchars($db_error) . "</p>");
        }
    } catch (Exception $e) {
        // Menangkap error jika server database mati atau nama database salah
        $db_error = $e->getMessage(); 
        die("<h1>Koneksi Database Gagal!</h1><p>Pastikan XAMPP (MySQL) aktif dan database <b>'$dbname'</b> sudah dibuat melalui phpMyAdmin.</p><p>Exception: " . htmlspecialchars($db_error) . "</p>");
    }

    return $conn;
}

 $conn = get_db_connection();
?>