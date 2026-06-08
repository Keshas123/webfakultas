<?php
require_once 'auth.php';
require_admin();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/utils.php';

// Cek koneksi database dan keberadaan tabel
$db_error = null;
if (!isset($conn) || $conn->connect_error) {
    $db_error = isset($conn->connect_error) ? $conn->connect_error : 'Koneksi database tidak tersedia.';
}
$table_exists = !$db_error && $conn->query("SHOW TABLES LIKE 'hero_slides'")->num_rows > 0;

$action = $_GET['action'] ?? '';

// Handle Tambah Slide
if ($table_exists && $action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_or_die($_POST['csrf_token'] ?? '');
    $img = upload_image($_FILES['image'] ?? null);
    if ($img) {
        $stmt = $conn->prepare('INSERT INTO hero_slides (image_path) VALUES (?)');
        $stmt->bind_param('s', $img);
        $stmt->execute();
    }
    header('Location: slides.php'); exit;
}

// Handle Hapus Slide
if ($table_exists && $action === 'delete') {
    if (!verify_csrf_token($_GET['csrf'] ?? '')) { die('Invalid CSRF token'); }
    $id = (int)($_GET['id'] ?? 0);
    
    // Hapus file fisik
    $stmt_select = $conn->prepare("SELECT image_path FROM hero_slides WHERE id=?");
    $stmt_select->bind_param('i', $id);
    $stmt_select->execute();
    $res_select = $stmt_select->get_result();
    if ($row = $res_select->fetch_assoc()) {
        if (!empty($row['image_path']) && file_exists(__DIR__ . '/../' . $row['image_path'])) {
            unlink(__DIR__ . '/../' . $row['image_path']);
        }
    }

    $stmt = $conn->prepare('DELETE FROM hero_slides WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: slides.php'); exit;
}

$rows = [];
if ($table_exists) {
    $res = $conn->query('SELECT * FROM hero_slides ORDER BY id DESC');
    if ($res) $rows = $res->fetch_all(MYSQLI_ASSOC);
    else $db_error = "Gagal mengambil data slide: " . $conn->error;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Slide Show - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { hijautua: "#3b82f6", krem: "#fffff0", emas: "#FBBF24" } } } };
  </script>
</head>
<body class="bg-krem min-h-screen p-6 font-sans text-gray-800">
  <div class="container mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-hijautua">Kelola Slide Show</h1>
      <a href="index.php" class="text-gray-600 hover:text-hijautua transition">Dashboard</a>
    </div>

    <?php if ($db_error): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert"><p><strong>Error Database:</strong> <?php echo htmlspecialchars($db_error); ?></p></div>
    <?php elseif (!$table_exists): ?>
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-6" role="alert">
            <p class="font-bold">Tabel Belum Siap</p>
            <p>Tabel `hero_slides` tidak ditemukan. Silakan jalankan script setup terlebih dahulu.</p>
            <p class="mt-2"><a href="setup_slides.php" class="font-bold underline hover:text-yellow-800">Jalankan Setup Slides Sekarang</a></p>
        </div>
    <?php else: ?>
        <!-- Form Upload -->
        <div class="bg-white p-6 rounded-lg shadow-lg mb-8 border-t-4 border-hijautua">
            <h2 class="text-lg font-bold mb-4">Tambah Gambar Baru</h2>
            <form method="post" action="?action=add" enctype="multipart/form-data" class="flex items-end gap-4">
                <?php echo csrf_input(); ?>
                <div class="flex-grow">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Pilih Gambar (Landscape disarankan)</label>
                    <input type="file" name="image" required accept="image/*" class="w-full border border-gray-300 rounded px-3 py-2">
                </div>
                <button type="submit" class="bg-hijautua text-white px-6 py-2.5 rounded hover:bg-blue-700 transition font-bold">Upload</button>
            </form>
        </div>

        <!-- List Slides -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach($rows as $r): ?>
              <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 group relative">
                <img src="../<?php echo htmlspecialchars($r['image_path']); ?>" class="w-full h-48 object-cover">
                <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                    <a href="?action=delete&id=<?php echo $r['id']; ?>&csrf=<?php echo generate_csrf_token(); ?>" onclick="return confirm('Hapus slide ini?')" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Hapus Gambar</a>
                </div>
              </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($rows)): ?>
            <div class="text-center py-12 text-gray-500">Belum ada slide yang diupload. Website akan menggunakan gambar default.</div>
        <?php endif; ?>
    <?php endif; ?>
  </div>
</body>
</html>