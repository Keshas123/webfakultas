<?php
require_once 'auth.php';
require_admin();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/utils.php';

// Cek tabel 'site_options'
$check_options_table = $conn->query("SHOW TABLES LIKE 'site_options'");
if (!$check_options_table || $check_options_table->num_rows == 0) {
    header("Location: setup_options.php"); // Buat file setup_options.php
    exit;
}

$action = $_GET['action'] ?? '';
$error = '';
$success = '';

// Logika: Menambah data bagan struktur baru
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_or_die($_POST['csrf_token'] ?? '');
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $img = upload_image($_FILES['image'] ?? null);
    
    $stmt = $conn->prepare('INSERT INTO struktur (title, content, image) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $title, $content, $img);
    
    if ($stmt->execute()) {
        $success = "Data ini berhasil diperbaharui.";
    } else {
        $error = "Gagal menyimpan: " . $conn->error;
    }
}

// Logika: Memperbarui teks deskripsi yang ada di halaman pimpinan
if ($action === 'update_desc' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_or_die($_POST['csrf_token'] ?? '');
    $desc = $_POST['pimpinan_description'] ?? '';
    // Menggunakan ON DUPLICATE KEY agar jika datanya sudah ada, dia otomatis mengupdate saja
    $stmt = $conn->prepare("INSERT INTO site_options (option_name, option_value) VALUES ('pimpinan_description', ?) ON DUPLICATE KEY UPDATE option_value = VALUES(option_value)");
    $stmt->bind_param('s', $desc);
    if ($stmt->execute()) {
        $success = "Data ini berhasil diperbaharui.";
    } else {
        $error = "Gagal memperbarui deskripsi: " . $conn->error;
    }
}

// Logika: Menghapus data struktur
if ($action === 'delete') {
    if (!verify_csrf_token($_GET['csrf'] ?? '')) { die('Invalid CSRF token'); }
    $id = (int)($_GET['id'] ?? 0);
    
    // Mencari nama file gambar lama agar bisa dihapus dari folder (biar tidak memenuhi penyimpanan)
    $q = $conn->query("SELECT image FROM struktur WHERE id=$id");
    if ($q && $row = $q->fetch_assoc()) {
        if ($row['image'] && file_exists(__DIR__ . '/../' . $row['image'])) {
            unlink(__DIR__ . '/../' . $row['image']);
        }
    }

    $stmt = $conn->prepare('DELETE FROM struktur WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: struktur.php'); exit;
}

// Mengambil data-data untuk ditampilkan di halaman admin ini:
// 1. Deskripsi Pimpinan
$pimpinan_desc_res = $conn->query("SELECT option_value FROM site_options WHERE option_name = 'pimpinan_description'");
$pimpinan_desc_row = $pimpinan_desc_res ? $pimpinan_desc_res->fetch_assoc() : null;
$pimpinan_desc = ($pimpinan_desc_row && isset($pimpinan_desc_row['option_value'])) ? $pimpinan_desc_row['option_value'] : '';

// 2. Mengambil info dekan (dari tabel dekan)
$dekan = null;
$res_dekan = $conn->query('SELECT * FROM dekan LIMIT 1');
if ($res_dekan) $dekan = $res_dekan->fetch_assoc();

// 3. Mengambil info Kaprodi (secara otomatis mencari dosen yang jabatannya ada kata 'Kaprodi')
$kaprodis = [];
$res_kaprodi = $conn->query("SELECT * FROM dosen WHERE title LIKE '%Kaprodi%' OR title LIKE '%Ketua Program Studi%' ORDER BY name ASC");
if ($res_kaprodi) $kaprodis = $res_kaprodi->fetch_all(MYSQLI_ASSOC);

// 4. Data Bagan Struktur
$struktur_rows = [];
$res_struktur = $conn->query('SELECT * FROM struktur ORDER BY id DESC');
if ($res_struktur) $struktur_rows = $res_struktur->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Struktur Organisasi - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { hijautua: "#3b82f6", krem: "#fffff0", emas: "#FBBF24" } } } };
  </script>
</head>
<body class="bg-krem min-h-screen p-6 font-sans text-gray-800">
  <div class="container mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-hijautua">Kelola Halaman Struktur Organisasi</h1>
      <div class="space-x-4">
        <a href="index.php" class="text-gray-600 hover:text-hijautua transition">Dashboard</a>
      </div>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded" role="alert">
            <p><?php echo htmlspecialchars($error); ?></p>
        </div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded" role="alert">
            <p><?php echo htmlspecialchars($success); ?></p>
        </div>
    <?php endif; ?>

    <!-- Bagian 1: Pimpinan Fakultas -->
    <div class="bg-white p-6 rounded-lg shadow-lg mb-8">
        <h2 class="text-xl font-bold mb-4 border-b pb-2 text-hijautua">1. Pimpinan Fakultas</h2>
        
        <!-- Form Deskripsi -->
        <form method="post" action="?action=update_desc" class="mb-6" onsubmit="return confirm('Simpan deskripsi ini?')">
            <?php echo csrf_input(); ?>
            <label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi Singkat Pimpinan</label>
            <textarea name="pimpinan_description" rows="2" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"><?php echo htmlspecialchars($pimpinan_desc); ?></textarea>
            <button type="submit" class="mt-2 bg-blue-500 text-white px-4 py-1 rounded hover:bg-blue-600 text-sm">Simpan Deskripsi</button>
        </form>

        <!-- Tampilan Jajaran Pimpinan -->
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Jajaran Pimpinan Saat Ini</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Kartu untuk Dekan -->
            <div class="bg-gray-50 p-4 rounded-lg border text-center">
                <?php if ($dekan): ?>
                    <img src="../<?php echo htmlspecialchars($dekan['photo'] ?? 'assets/placeholder.png'); ?>" class="w-24 h-24 mx-auto rounded-full object-cover mb-2 border-2 border-hijautua">
                    <h4 class="font-bold"><?php echo htmlspecialchars($dekan['name']); ?></h4>
                    <p class="text-sm text-gray-600"><?php echo htmlspecialchars($dekan['title']); ?></p>
                <?php else: ?>
                    <p class="text-sm text-gray-500">Data Dekan belum diisi.</p>
                <?php endif; ?>
                <a href="dekan.php" class="mt-2 inline-block bg-gray-200 text-gray-700 px-3 py-1 text-xs font-bold rounded hover:bg-gray-300">Edit Dekan</a>
            </div>

            <!-- Kartu untuk Kaprodi (diambil dari data dosen) -->
            <?php foreach ($kaprodis as $k): ?>
            <div class="bg-gray-50 p-4 rounded-lg border text-center">
                <img src="../<?php echo htmlspecialchars($k['photo'] ?? 'assets/placeholder.png'); ?>" class="w-24 h-24 mx-auto rounded-full object-cover mb-2 border-2 border-emas">
                <h4 class="font-bold"><?php echo htmlspecialchars($k['name']); ?></h4>
                <p class="text-sm text-gray-600"><?php echo htmlspecialchars($k['title']); ?></p>
                <a href="dosen.php" class="mt-2 inline-block bg-gray-200 text-gray-700 px-3 py-1 text-xs font-bold rounded hover:bg-gray-300">Kelola Data Dosen</a>
            </div>
            <?php endforeach; ?>

            <?php if (empty($kaprodis)): ?>
                <div class="bg-gray-50 p-4 rounded-lg border text-center">
                    <p class="text-sm text-gray-500 mb-2">Data Kaprodi belum diisi di halaman Dosen.</p>
                    <a href="dosen.php" class="mt-2 inline-block bg-gray-200 text-gray-700 px-3 py-1 text-xs font-bold rounded hover:bg-gray-300">Kelola Data Dosen</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bagian 2: Bagan Struktur Organisasi -->
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <div class="flex justify-between items-center mb-4 border-b pb-2">
            <h2 class="text-xl font-bold text-hijautua">2. Bagan Struktur Organisasi</h2>
            <a href="struktur.php?action=addform" class="bg-hijautua text-white px-4 py-2 rounded shadow hover:bg-blue-700 transition inline-flex items-center text-sm">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
              Tambah Bagan
            </a>
        </div>

    <?php if ($action === 'addform'): ?>
      <div class="bg-white p-6 rounded-lg shadow-lg max-w-2xl mx-auto">
        <h2 class="text-xl font-bold mb-4 border-b pb-2">Tambah Struktur Organisasi</h2>
        <form method="post" action="?action=add" enctype="multipart/form-data" class="space-y-4" onsubmit="return confirm('Simpan data struktur ini?')">
          <?php echo csrf_input(); ?>
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Judul Bagian</label>
            <input name="title" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua" placeholder="Contoh: Bagan Struktur Fakultas">
          </div>
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Keterangan</label>
            <textarea name="content" rows="4" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua" placeholder="Deskripsi singkat..."></textarea>
          </div>
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Gambar Bagan</label>
            <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, WEBP.</p>
          </div>
          <div class="pt-4">
            <button type="submit" class="bg-hijautua text-white px-6 py-2 rounded hover:bg-blue-700 transition font-bold">Simpan</button>
            <a href="struktur.php" class="ml-2 text-gray-500 hover:underline">Batal</a>
          </div>
        </form>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
        <?php foreach($struktur_rows as $r): ?>
          <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 hover:shadow-lg transition">
            <div class="h-48 bg-gray-200 overflow-hidden relative flex items-center justify-center">
              <?php if ($r['image']): ?>
                <img src="../<?php echo htmlspecialchars($r['image']); ?>" class="w-full h-full object-cover">
              <?php else: ?>
                <div class="text-gray-400 text-4xl">🏛️</div>
              <?php endif; ?>
            </div>
            <div class="p-4">
              <h3 class="font-bold text-lg text-gray-800 mb-2"><?php echo htmlspecialchars($r['title']); ?></h3>
              <p class="text-gray-600 text-sm mb-4 line-clamp-3"><?php echo htmlspecialchars($r['content']); ?></p>
              <a href="?action=delete&id=<?php echo $r['id']; ?>&csrf=<?php echo generate_csrf_token(); ?>" onclick="return confirm('Yakin ingin menghapus data ini?')" class="text-red-500 hover:text-red-700 inline-flex items-center text-sm">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                Hapus
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (empty($struktur_rows)): ?>
        <div class="text-center py-12 text-gray-500 bg-white rounded shadow border border-gray-200">
            <p class="text-lg mb-2">Belum ada data struktur organisasi.</p>
            <a href="struktur.php?action=addform" class="text-hijautua hover:underline">Tambah Data Baru</a>
        </div>
      <?php endif; ?>
    <?php endif; ?>
    </div>
  </div>
</body>
</html>