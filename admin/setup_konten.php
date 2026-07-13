<?php
require_once __DIR__ . '/../config.php';
require_once 'auth.php';
require_admin();

echo '<div style="font-family: sans-serif; padding: 20px;">';
echo "<h1>Setup Konten Halaman</h1>";

// Pastikan tabel site_options ada
$conn->query("CREATE TABLE IF NOT EXISTS site_options (
    option_name VARCHAR(100) PRIMARY KEY,
    option_value TEXT
)");

$options = [
    'karir_alumni_header_desc' => 'Fakultas Teknologi Informasi Universitas Al-Ghifari menerapkan kurikulum berbasis kompetensi yang disesuaikan dengan kebutuhan industri teknologi masa kini. Kami berkomitmen untuk mencetak lulusan yang siap kerja, inovatif, dan berdaya saing global.',
    'kurikulum_desc' => 'Kurikulum disusun mengacu pada Kerangka Kualifikasi Nasional Indonesia (KKNI) dan Standar Nasional Pendidikan Tinggi (SN-Dikti). Mahasiswa dibekali dengan pengetahuan teoritis yang kuat serta keterampilan praktis melalui praktikum di laboratorium modern.',
    'kurikulum_points' => "Pemrograman Web & Mobile\nKecerdasan Buatan (AI)\nJaringan Komputer & Keamanan Siber\nSistem Informasi Manajemen",
    'mbkm_desc' => 'Fakultas Teknologi Informasi mendukung penuh program MBKM yang memberikan kesempatan bagi mahasiswa untuk mengasah kemampuan sesuai bakat dan minat dengan terjun langsung ke dunia kerja.',
    'mbkm_points' => "Magang Bersertifikat\nStudi Independen\nPertukaran Mahasiswa\nKampus Mengajar",
    'prestasi_header_desc' => 'Mahasiswa Fakultas Teknologi Informasi secara aktif berpartisipasi dan meraih berbagai pencapaian membanggakan di tingkat regional maupun nasional. Kami mendukung penuh setiap mahasiswa untuk berprestasi.',
    'sumberdaya_header_desc' => 'Fakultas Teknologi Informasi didukung oleh sumber daya manusia yang kompeten dan fasilitas yang memadai untuk menunjang proses pembelajaran.',
    'dosen_header_desc' => 'Daftar dosen Fakultas Teknologi Informasi yang kompeten dan berpengalaman.',
    'staff_header_desc' => 'Daftar tenaga kependidikan yang mendukung operasional Fakultas Teknologi Informasi.',
    'fasilitas_header_desc' => 'Fasilitas penunjang kegiatan akademik dan non-akademik di Fakultas Teknologi Informasi.',
    'contact_address' => 'Jl. Soekarno-Hatta No.777, Cisaranten Endah, Kec. Arcamanik, Kota Bandung, Jawa Barat 40292',
    'contact_email' => 'fti@unfari.ac.id',
    'contact_phone' => '(022)7335108',
    'contact_instagram' => 'https://www.instagram.com/ftiunfari/?hl=en',
    'contact_tiktok' => 'https://www.tiktok.com/@ftiunfari?is_from_webapp=1&sender_device=pc',
    'contact_map_embed' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.668839819475!2d107.6839543147729!3d-6.93004999499214!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68c238d56b1d4b%3A0x4a34b0ee97013562!2sUniversitas%20Al-Ghifari!5e0!3m2!1sen!2sid!4v1627549839181!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>'
];

$stmt = $conn->prepare("INSERT INTO site_options (option_name, option_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE option_value=VALUES(option_value)");

if (!$stmt) {
    die("<p style='color: red;'>❌ Gagal menyiapkan statement: " . $conn->error . "</p></div>");
}

echo "<ul>";
foreach ($options as $name => $value) {
    $stmt->bind_param('ss', $name, $value);
    if ($stmt->execute()) {
        echo "<li style='color: green;'>✅ Opsi '<strong>$name</strong>' berhasil ditambahkan/diperbarui.</li>";
    } else {
        echo "<li style='color: red;'>❌ Gagal menambahkan opsi '$name': " . $stmt->error . "</li>";
    }
}
echo "</ul>";

$stmt->close();

echo "<h3>Selesai!</h3>";
echo "<p>Database konten halaman telah diperbarui.</p>";
echo "<p><a href='konten_halaman.php' style='background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Mulai Kelola Konten</a></p>";
echo "</div>";
?>