<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: text/html; charset=utf-8');
if (isset($conn->connect_error) && $conn->connect_error) {
    die('<p style="color:red">DB connection failed: ' . htmlspecialchars($conn->connect_error) . '</p>');
}
echo '<h2>Quick DB & Asset Checks</h2>';
$tables = ['berita','kegiatan','dekan','dosen','staff','fasilitas','program_studi','struktur','admins'];
echo '<ul>';
foreach ($tables as $t) {
    $res = $conn->query('SELECT COUNT(*) as c FROM ' . $conn->real_escape_string($t));
    $c = $res ? (int)$res->fetch_assoc()['c'] : 0;
    echo '<li>' . htmlspecialchars($t) . ': ' . $c . ' rows</li>';
}
echo '</ul>';
$assets = ['assets/kampus.jpeg','assets/wisuda.webp','assets/gedung.webp','assets/foto-dekan.jpeg'];
echo '<h3>Check asset files</h3><ul>';
foreach ($assets as $a) {
    $exists = file_exists(__DIR__ . '/../' . $a) ? 'exists' : 'missing';
    echo '<li>' . htmlspecialchars($a) . ': ' . $exists . '</li>';
}
echo '</ul>';

echo '<p><a href="index.php">Back to Admin</a></p>';
?>