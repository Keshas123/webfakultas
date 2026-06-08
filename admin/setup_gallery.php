<?php
// Memanggil file konfigurasi database dan otentikasi admin
require_once __DIR__ . '/../config.php';
require_once 'auth.php';
require_admin(); // Memastikan hanya admin yang bisa mengakses halaman ini

// Mengaktifkan laporan error untuk membantu debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<div style="font-family: sans-serif; padding: 20px;">';
echo "<h1>Setup Database Galeri</h1>";

// Perintah SQL untuk membuat tabel 'gallery_items' jika belum ada
// Tabel ini akan menyimpan informasi tentang setiap item galeri (foto/video)
$sql = "CREATE TABLE IF NOT EXISTS gallery_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    type ENUM('photo', 'video') NOT NULL, -- Tipe item: 'photo' atau 'video'
    file_path VARCHAR(255), -- Path file gambar atau URL video YouTube
    thumbnail_path VARCHAR(255), -- Path thumbnail untuk video atau gambar
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✅ Tabel 'gallery_items' berhasil dibuat atau sudah ada.</p>";
} else {
    die("<p style='color: red;'>❌ Gagal membuat tabel: " . $conn->error . "</p></div>");
}

echo "<h3>Selesai!</h3>";
echo "<p><a href='gallery.php' style='background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Kelola Galeri</a></p>";
echo "</div>";
?>