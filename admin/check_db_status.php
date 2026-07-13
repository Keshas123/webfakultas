<?php
require_once __DIR__ . '/../config.php';
require_once 'auth.php';
require_admin();

echo '<div style="font-family: sans-serif; padding: 20px;">';
echo "<h1>Diagnostik Database: Berita & Kegiatan</h1>";

$tables = ['berita', 'kegiatan'];
$col = 'tujuan_tampil';

if (!isset($conn) || $conn->connect_error) {
    echo "<p style='color: red;'>❌ Koneksi database gagal: " . htmlspecialchars($conn->connect_error ?? 'Tidak ada koneksi') . "</p>";
    echo "</div>";
    exit;
}

// Kolom yang dicek selalu sama di setiap iterasi, jadi cukup di-escape sekali
$safe_col = $conn->real_escape_string($col);

echo "<ul>";
foreach ($tables as $table) {
    echo "<li><strong>Tabel: " . htmlspecialchars($table) . "</strong></li>";

    $safe_table = $conn->real_escape_string($table);

    // Cek keberadaan kolom tujuan_tampil
    $check_col_query = "SHOW COLUMNS FROM {$safe_table} LIKE '{$safe_col}'";
    $check_col_res = $conn->query($check_col_query);

    if ($check_col_res === false) {
        echo "<p style='color: red;'>❌ Gagal mengecek kolom '$col' di tabel '$table': " . htmlspecialchars($conn->error) . "</p>";
        echo "<p>Coba jalankan <a href='setup_tujuan_tampil.php'>setup_tujuan_tampil.php</a> lagi.</p>";
        continue;
    }

    if ($check_col_res->num_rows == 0) {
        echo "<p style='color: red;'>❌ Kolom <strong>'$col'</strong> TIDAK DITEMUKAN di tabel <strong>'$table'</strong>.</p>";
        echo "<p>Silakan jalankan <a href='setup_tujuan_tampil.php'>setup_tujuan_tampil.php</a> untuk memperbaikinya.</p>";
        continue;
    } else {
        echo "<p style='color: green;'>✅ Kolom <strong>'$col'</strong> DITEMUKAN di tabel <strong>'$table'</strong>.</p>";
    }

    // Hitung total data
    $total_query = "SELECT COUNT(*) as total FROM {$safe_table}";
    $total_res = $conn->query($total_query);
    $total_count = $total_res ? $total_res->fetch_assoc()['total'] : 0;
    echo "<p>Total data di tabel '$table': <strong>" . $total_count . "</strong></p>";

    // Hitung data yang tujuan_tampil='beranda'
    $beranda_query = "SELECT COUNT(*) as beranda_count FROM {$safe_table} WHERE {$safe_col} = 'beranda'";
    $beranda_res = $conn->query($beranda_query);
    $beranda_count = $beranda_res ? $beranda_res->fetch_assoc()['beranda_count'] : 0;
    echo "<p>Data dengan '$col' = 'beranda': <strong>" . $beranda_count . "</strong></p>";

    // Tampilkan 3 data terbaru beserta nilai tujuan_tampil
    echo "<p>3 data terbaru:</p>";
    $latest_query = "SELECT id, title, {$safe_col} FROM {$safe_table} ORDER BY date DESC LIMIT 3";
    $latest_res = $conn->query($latest_query);
    if ($latest_res && $latest_res->num_rows > 0) {
        while ($row = $latest_res->fetch_assoc()) {
            echo "<p>- ID: " . htmlspecialchars($row['id']) . ", Judul: " . htmlspecialchars($row['title']) . ", Tujuan: <strong>" . htmlspecialchars($row[$col]) . "</strong></p>";
        }
    } else {
        echo "<p>Tidak ada data terbaru.</p>";
    }
}
echo "</ul>";

echo "<p><a href='index.php' style='background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Kembali ke Dashboard Admin</a></p>";
echo "</div>";
?>