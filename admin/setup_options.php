<?php
require_once __DIR__ . '/../config.php';
require_once 'auth.php';
require_admin();

// 1. Buat Tabel site_options
$sql = "CREATE TABLE IF NOT EXISTS site_options (
    option_name VARCHAR(100) PRIMARY KEY,
    option_value TEXT
)";

if ($conn->query($sql) === TRUE) {
    echo "<h3>Berhasil!</h3><p>Tabel 'site_options' siap digunakan.</p>";
    
    // 2. Isi data default jika belum ada
    $option_name = 'pimpinan_description';
    $check = $conn->prepare("SELECT COUNT(*) as c FROM site_options WHERE option_name = ?");
    $check->bind_param('s', $option_name);
    $check->execute();
    $res = $check->get_result()->fetch_assoc();

    if ($res['c'] == 0) {
        $default_value = "Mengenal lebih dekat jajaran pimpinan dan struktur organisasi Fakultas Teknologi Informasi Universitas Al-Ghifari.";
        $stmt = $conn->prepare("INSERT INTO site_options (option_name, option_value) VALUES (?, ?)");
        $stmt->bind_param("ss", $option_name, $default_value);
        if ($stmt->execute()) {
            echo "<p>Opsi 'pimpinan_description' berhasil ditambahkan.</p>";
        }
    }
    echo "<p><a href='struktur.php'>Kembali ke Kelola Struktur Organisasi</a></p>";
} else {
    echo "Error creating table: " . $conn->error;
}
?>