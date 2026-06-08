<?php
require_once __DIR__ . '/../config.php';
require_once 'auth.php';
require_admin();

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<div style="font-family: sans-serif; padding: 20px;">';
echo "<h1>Setup Database Pesan Masuk</h1>";

$sql = "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✅ Tabel 'contact_messages' berhasil dibuat atau sudah ada.</p>";
} else {
    die("<p style='color: red;'>❌ Gagal membuat tabel: " . $conn->error . "</p></div>");
}

echo "<h3>Selesai!</h3>";
echo "<p><a href='pesan.php' style='background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Buka Pesan Masuk</a></p>";
echo "</div>";
?>