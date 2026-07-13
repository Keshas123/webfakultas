<?php
require_once __DIR__ . '/../config.php';
require_once 'auth.php';
require_admin();

echo '<div style="font-family: sans-serif; padding: 20px;">';
echo "<h1>Setup Database Pengaturan Tampilan</h1>";

$tables_to_update = ['berita', 'kegiatan'];
$old_col_name = 'tujuan_tampil'; // Kolom lama (ENUM)
$new_col_name = 'tampil_beranda'; // Kolom baru (BOOLEAN)
$new_col_type = "BOOLEAN NOT NULL DEFAULT 0"; // Tipe untuk kolom baru
$likes_col_name = 'likes'; // Kolom likes
$likes_col_type = "INT(11) NOT NULL DEFAULT 0"; // Tipe untuk kolom likes

echo "<ul>";
foreach ($tables_to_update as $table) {
    echo "<li><strong>Tabel: " . htmlspecialchars($table) . "</strong></li>";

    // --- 1. Pastikan Kolom 'likes' ada ---
    $check_likes_col = $conn->query("SHOW COLUMNS FROM $table LIKE '$likes_col_name'");
    if ($check_likes_col === false) {
        echo "<li style='color: red;'>❌ Gagal mengecek kolom '$likes_col_name' di tabel '$table': " . $conn->error . "</li>";
        continue;
    }
    if ($check_likes_col->num_rows == 0) {
        $sql_add_likes = "ALTER TABLE $table ADD COLUMN $likes_col_name $likes_col_type AFTER views";
        if ($conn->query($sql_add_likes)) {
            echo "<li style='color: green;'>✅ Kolom '<strong>$likes_col_name</strong>' berhasil ditambahkan ke tabel <strong>$table</strong>.</li>";
        } else {
            echo "<li style='color: red;'>❌ Gagal menambahkan kolom '$likes_col_name' ke tabel '$table': " . $conn->error . "</li>";
            continue; // Lanjutkan ke tabel berikutnya jika gagal menambahkan likes
        }
    } else {
        echo "<li style='color: blue;'>ℹ️ Kolom '<strong>$likes_col_name</strong>' sudah ada di tabel <strong>$table</strong>.</li>";
    }

    // --- 2. Penanganan Kolom Lama (tujuan_tampil) ---
    $check_old_col = $conn->query("SHOW COLUMNS FROM $table LIKE '$old_col_name'");
    $old_col_exists = ($check_old_col && $check_old_col->num_rows > 0);
    if ($old_col_exists) {
        echo "<li style='color: blue;'>ℹ️ Kolom lama '<strong>$old_col_name</strong>' ditemukan.</li>";
    }

    // --- 3. Penanganan Kolom Baru (tampil_beranda) ---
    $check_new_col = $conn->query("SHOW COLUMNS FROM $table LIKE '$new_col_name'");
    
    if ($check_new_col === false) {
        echo "<li style='color: red;'>❌ Gagal mengecek tabel '$table': " . $conn->error . "</li>";
        continue;
    }

    if ($check_new_col->num_rows == 0) {
        // Kolom baru belum ada, tambahkan
        $sql_add_new_col = "ALTER TABLE $table ADD COLUMN $new_col_name $new_col_type AFTER $likes_col_name"; // Setelah kolom 'likes'
        if ($conn->query($sql_add_new_col)) {
            echo "<li style='color: green;'>✅ Kolom <strong>$new_col_name</strong> berhasil ditambahkan ke tabel <strong>$table</strong>.</li>";
            
            // Migrasi data dari kolom lama ke kolom baru jika kolom lama ada
            if ($old_col_exists) {
                $conn->query("UPDATE $table SET $new_col_name = (CASE WHEN $old_col_name = 'beranda' THEN 1 ELSE 0 END)");
                echo "<li style='color: blue;'>ℹ️ Data dari '$old_col_name' telah dimigrasikan ke '$new_col_name'.</li>";
            } else {
                // Jika tidak ada kolom lama, set semua data yang ada ke 'beranda' (1) secara default
                $conn->query("UPDATE $table SET $new_col_name = 1");
                echo "<li style='color: orange;'>🔄 Semua data di tabel '$table' telah diatur ke 'beranda' (1) secara default.</li>";
            }
        } else {
            echo "<li style='color: red;'>❌ Gagal menambahkan kolom '$new_col_name' ke tabel '$table': " . $conn->error . "</li>";
        }
    } else {
        echo "<li style='color: blue;'>ℹ️ Kolom <strong>$new_col_name</strong> sudah ada di tabel <strong>$table</strong>.</li>";
    }
}
echo "</ul>";

echo "<h3>Selesai!</h3>";
echo "<p>Database telah diperbarui. Sekarang Anda bisa mengelola berita dan kegiatan.</p>";
echo "<p><a href='berita.php' style='background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Kembali ke Kelola Berita</a></p>";
echo "</div>";