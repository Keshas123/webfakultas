<?php
require_once __DIR__ . '/../config.php';
require_once 'auth.php';
require_admin();

// Aktifkan error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<div style="font-family: sans-serif; padding: 20px;">';
echo "<h1>Setup Database Karir Alumni</h1>";

// Buat tabel alumni
$sql = "CREATE TABLE IF NOT EXISTS alumni (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    graduation_year VARCHAR(20),
    major VARCHAR(100),
    description TEXT,
    job VARCHAR(255),
    image VARCHAR(255),
    linkedin VARCHAR(255),
    instagram VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✅ Tabel 'alumni' siap digunakan.</p>";
} else {
    die("<p style='color: red;'>❌ Gagal membuat tabel: " . $conn->error . "</p></div>");
}

echo "<h3>Selesai!</h3>";
echo "<p><a href='karir_alumni.php' style='background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Kelola Karir Alumni</a></p>";
echo "</div>";
?>