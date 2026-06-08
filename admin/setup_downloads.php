<?php
// Memanggil file konfigurasi database dan otentikasi admin
require_once __DIR__ . '/../config.php';
require_once 'auth.php';
require_admin(); // Memastikan hanya admin yang bisa mengakses halaman ini

// Mengaktifkan laporan error untuk membantu debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<div style="font-family: sans-serif; padding: 20px;">';
echo "<h1>Setup Database Unduhan</h1>";

// Perintah SQL untuk membuat tabel 'downloads' jika belum ada
// Tabel ini akan menyimpan informasi tentang setiap file yang bisa diunduh
$sql = "CREATE TABLE IF NOT EXISTS downloads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    file_path VARCHAR(255) NOT NULL, -- Path file yang diupload
    category VARCHAR(100), -- Kategori file (misal: 'Jadwal', 'Materi', 'Formulir')
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✅ Tabel 'downloads' berhasil dibuat atau sudah ada.</p>";
} else {
    die("<p style='color: red;'>❌ Gagal membuat tabel: " . $conn->error . "</p></div>");
}

echo "<h3>Selesai!</h3>";
echo "<p><a href='downloads.php' style='background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Kelola Unduhan</a></p>";
echo "</div>";
?>