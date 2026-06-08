<?php
require_once __DIR__ . '/../config.php';
require_once 'auth.php';
require_admin();

// Cek koneksi
if (isset($conn->connect_error) && $conn->connect_error) {
    die("<h1>Koneksi Database Gagal</h1><p>Error: " . htmlspecialchars($conn->connect_error) . "</p>");
}

$sql = "CREATE TABLE IF NOT EXISTS hero_slides (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "<h3>Berhasil!</h3>";
    echo "<p>Tabel 'hero_slides' berhasil dibuat.</p>";
    echo "<p><a href='slides.php'>Klik di sini untuk kembali dan mulai mengelola Slide</a></p>";
} else {
    echo "Error creating table: " . $conn->error;
}
?>