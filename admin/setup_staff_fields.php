<?php
require_once __DIR__ . '/../config.php';
require_once 'auth.php';
require_admin();

// Aktifkan error reporting untuk debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo '<div style="font-family: sans-serif; padding: 20px;">';
echo "<h1>Setup Database Tenaga Kependidikan (Staff)</h1>";

// 1. Buat tabel staff jika belum ada
$sql_create = "CREATE TABLE IF NOT EXISTS staff (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255),
  role VARCHAR(255),
  bio TEXT,
  photo VARCHAR(255)
)";

if ($conn->query($sql_create) === TRUE) {
    echo "<p style='color: green;'>✅ Tabel 'staff' siap (dibuat atau sudah ada).</p>";
} else {
    die("<p style='color: red;'>❌ Error creating table: " . $conn->error . "</p></div>");
}

// 2. Tambahkan kolom media sosial jika belum ada
$cols = [
    'email' => 'VARCHAR(255)',
    'linkedin' => 'VARCHAR(255)',
    'instagram' => 'VARCHAR(255)'
];

echo "<ul>";
foreach ($cols as $col => $type) {
    $check = $conn->query("SHOW COLUMNS FROM staff LIKE '$col'");
    if ($check && $check->num_rows == 0) {
        if ($conn->query("ALTER TABLE staff ADD COLUMN $col $type")) {
            echo "<li style='color: green;'>✅ Kolom <strong>$col</strong> berhasil ditambahkan.</li>";
        } else {
            echo "<li style='color: red;'>❌ Gagal menambahkan kolom '$col': " . $conn->error . "</li>";
        }
    } else {
        echo "<li style='color: blue;'>ℹ️ Kolom <strong>$col</strong> sudah ada.</li>";
    }
}
echo "</ul>";

echo "<h3>Selesai!</h3><p>Database staff telah diperbarui.</p>";
echo "<p><a href='staff.php' style='background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Kembali ke Kelola Staff</a></p>";
echo "</div>";
?>