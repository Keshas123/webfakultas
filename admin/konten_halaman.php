<?php
require_once 'auth.php';
require_admin();
require_once __DIR__ . '/../config.php';

// Cek apakah tabel options ada, jika tidak, arahkan ke setup
$check_table = $conn->query("SHOW TABLES LIKE 'site_options'");
if (!$check_table || $check_table->num_rows == 0) {
    header("Location: setup_konten.php");
    exit;
}

// Daftar kunci (key) teks apa saja yang bisa diubah-ubah oleh admin di halaman ini
$option_keys = [
    'karir_alumni_header_desc',
    'prestasi_header_desc',
    'sumberdaya_header_desc', 'dosen_header_desc', 'staff_header_desc', 'fasilitas_header_desc'
];

$success = '';
// Logika: Menyimpan semua perubahan teks ke tabel site_options
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_or_die($_POST['csrf_token'] ?? '');
    
    $stmt = $conn->prepare("INSERT INTO site_options (option_name, option_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE option_value = VALUES(option_value)");
    foreach ($option_keys as $key) {
        $value = $_POST[$key] ?? '';
        $stmt->bind_param('ss', $key, $value);
        $stmt->execute();
    }
    $success = "Konten halaman berhasil diperbarui!";
}

// Mengambil semua teks yang sudah disimpan sebelumnya untuk ditampilkan di kotak input
$options = [];
$res = $conn->query("SELECT option_name, option_value FROM site_options");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $options[$row['option_name']] = $row['option_value'];
    }
}

// Fungsi bantuan: Membuat kotak textarea (input panjang) secara otomatis tanpa tulis HTML berulang
function render_textarea($key, $label, $desc, $options, $rows = 3) {
    $value = htmlspecialchars($options[$key] ?? '');
    echo "<div>";
    echo "<label class='block text-sm font-bold text-gray-700 mb-1'>$label</label>";
    echo "<p class='text-xs text-gray-500 mb-1'>$desc</p>";
    echo "<textarea name='$key' rows='$rows' class='w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua'>$value</textarea>";
    echo "</div>";
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Konten Halaman - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { hijautua: "#3b82f6", krem: "#fffff0" } } } };
  </script>
</head>
<body class="bg-krem min-h-screen p-6 font-sans text-gray-800">
  <div class="max-w-5xl mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-hijautua">Kelola Konten Halaman</h1>
      <a href="index.php" class="text-gray-600 hover:text-hijautua transition">Dashboard</a>
    </div>

    <?php if ($success): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <form method="post" class="space-y-8" onsubmit="return confirm('Simpan semua perubahan konten halaman ini?')">
        <?php echo csrf_input(); ?>

        <!-- Halaman Pendidikan -->
        <div class="bg-white p-6 rounded-lg shadow-lg border-t-4 border-hijautua">
            <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Halaman Karir Alumni</h2>
            <div class="space-y-4">
                <?php render_textarea('karir_alumni_header_desc', 'Deskripsi Header (Pengembangan Karir & Alumni)', 'Teks di bawah judul utama halaman Karir Alumni.', $options); ?>
            </div>
        </div>

        <!-- Halaman Kemahasiswaan -->
        <div class="bg-white p-6 rounded-lg shadow-lg border-t-4 border-hijautua">
            <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Halaman Prestasi</h2>
            <div class="space-y-4">
                <?php render_textarea('prestasi_header_desc', 'Deskripsi Header Prestasi Mahasiswa', 'Teks yang muncul di bawah judul utama pada halaman Prestasi.', $options); ?>
            </div>
        </div>

        <!-- Halaman Sumber Daya & Turunannya -->
        <div class="bg-white p-6 rounded-lg shadow-lg border-t-4 border-hijautua">
            <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Halaman Sumber Daya & Detail</h2>
            <div class="space-y-4">
                <?php render_textarea('sumberdaya_header_desc', 'Deskripsi Header (Sumber Daya)', 'Teks di bawah judul utama halaman Sumber Daya.', $options); ?>
                <?php render_textarea('dosen_header_desc', 'Deskripsi Header (Dosen)', 'Teks di bawah judul utama halaman Dosen.', $options); ?>
                <?php render_textarea('staff_header_desc', 'Deskripsi Header (Staff)', 'Teks di bawah judul utama halaman Tenaga Kependidikan.', $options); ?>
                <?php render_textarea('fasilitas_header_desc', 'Deskripsi Header (Fasilitas)', 'Teks di bawah judul utama halaman Fasilitas.', $options); ?>
            </div>
        </div>

        <div class="pt-6 border-t">
            <button type="submit" class="w-full md:w-auto bg-hijautua text-white px-8 py-3 rounded hover:bg-blue-700 transition font-bold shadow-lg">Simpan Semua Perubahan</button>
        </div>
    </form>
  </div>
</body>
</html>