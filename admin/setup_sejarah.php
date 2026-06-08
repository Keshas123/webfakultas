<?php
require_once __DIR__ . '/../config.php';
require_once 'auth.php';
require_admin();

// 1. Buat Tabel Sejarah
$sql = "CREATE TABLE IF NOT EXISTS sejarah (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    description TEXT,
    visi TEXT,
    misi TEXT,
    image VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    // 2. Isi Data Default (Seeding) jika tabel kosong
    $check = $conn->query("SELECT COUNT(*) as c FROM sejarah")->fetch_assoc();
    if ($check['c'] == 0) {
        $desc = "Fakultas Teknologi Informasi merupakan bagian dari Universitas Al-Ghifari (UNFARI) yang berdiri di Kota Bandung pada tanggal 15 Agustus 2002 berdasarkan Surat Keputusan Menteri Pendidikan dan Kebudayaan Republik Indonesia Nomor 180/D/O/2002 Tahun 2002. Sejak awal berdirinya, fakultas ini terus berkomitmen untuk memajukan pendidikan di bidang teknologi informasi seiring dengan perkembangan zaman.";
        
        $visi = "Menjadi Perguruan Tinggi yang Unggul dalam bidang Teknologi Informasi dan Komunikasi yang fokus pada Rekayasa Perangkat Lunak di tingkat Regional pada tahun 2037";
        
        $misi = "Menyelenggarakan pendidikan bidang Teknologi Informasi dan Komunikasi yang profesional dan berkualitas dalam rekayasa perangkat lunak.\nMenyelenggarakan penelitian dalam bidang Teknologi Informasi dan Komunikasi yang mampu menyelesaikan masalah rekayasa perangkat lunak.\nMenyelenggarakan pengabdian pada masyarakat yang berkualitas dan mengaplikasikan ilmu Teknologi Informasi dan Komunikasi khususnya rekayasa perangkat lunak.";

        $stmt = $conn->prepare("INSERT INTO sejarah (description, visi, misi) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $desc, $visi, $misi);
        
        if ($stmt->execute()) {
            echo "<h3>Berhasil!</h3>";
            echo "<p>Tabel 'sejarah' berhasil dibuat dan data awal FTI telah ditambahkan.</p>";
        } else {
            echo "Gagal mengisi data: " . $stmt->error;
        }
    } else {
        echo "<h3>Siap!</h3><p>Tabel sudah ada.</p>";
    }
    echo "<p><a href='sejarah.php'>Klik di sini untuk masuk ke Halaman Admin Sejarah</a></p>";
} else {
    echo "Error creating table: " . $conn->error;
}
?>