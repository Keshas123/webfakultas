<?php
require_once __DIR__ . '/../config.php';
require_once 'auth.php';
require_admin();

$cols = [
    'keunggulan' => 'TEXT',
    'akreditasi_image' => 'VARCHAR(255)',
    'karir_image' => 'VARCHAR(255)',
    'karir_text' => 'TEXT'
];

echo "<h3>Update Database Program Studi</h3><ul>";
foreach ($cols as $col => $type) {
    $check = $conn->query("SHOW COLUMNS FROM program_studi LIKE '$col'");
    if ($check->num_rows == 0) {
        $conn->query("ALTER TABLE program_studi ADD COLUMN $col $type");
        echo "<li>Kolom <strong>$col</strong> berhasil ditambahkan.</li>";
    } else {
        echo "<li>Kolom <strong>$col</strong> sudah ada.</li>";
    }
}
echo "</ul><p><a href='program.php'>Kembali ke Program Studi</a></p>";
?>