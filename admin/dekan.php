<?php
require_once 'auth.php';
require_admin();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/utils.php';

// Cek apakah admin menekan tombol "Simpan Perubahan"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $title = $_POST['title'] ?? '';
    $message = $_POST['message'] ?? '';
    $photo = upload_image($_FILES['photo'] ?? null); // Jalankan fungsi upload jika ada file baru

    // Cek apakah sudah ada data dekan di database
    $res = $conn->query('SELECT id FROM dekan LIMIT 1');
    if ($res && $row = $res->fetch_assoc()) {
        // Jika sudah ada data, gunakan perintah UPDATE (Ubah)
        if ($photo) {
            $stmt = $conn->prepare('UPDATE dekan SET name=?, title=?, message=?, photo=? WHERE id=?');
            $stmt->bind_param('ssssi', $name, $title, $message, $photo, $row['id']);
        } else {
            $stmt = $conn->prepare('UPDATE dekan SET name=?, title=?, message=? WHERE id=?');
            $stmt->bind_param('sssi', $name, $title, $message, $row['id']);
        }
        $stmt->execute();
    } else {
        // Jika database masih kosong, gunakan perintah INSERT (Tambah Baru)
        $stmt = $conn->prepare('INSERT INTO dekan (name, title, message, photo) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $name, $title, $message, $photo);
        $stmt->execute();
    }
    header('Location: dekan.php?updated=1'); exit; // Segarkan halaman setelah simpan + tandai sukses
}

// Ambil data dekan yang ada saat ini untuk ditampilkan di dalam kotak input (form)
$res_dekan = $conn->query('SELECT * FROM dekan LIMIT 1');
$row = $res_dekan ? $res_dekan->fetch_assoc() : null;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sambutan Dekan - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { hijautua: "#3b82f6", krem: "#fffff0", emas: "#FBBF24" } } } };
  </script>
</head>
<body class="bg-krem min-h-screen p-6 font-sans text-gray-800">
  <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="p-8">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-hijautua">Edit Sambutan Dekan</h1>
        <a href="index.php" class="text-gray-600 hover:text-hijautua transition">Dashboard</a>
      </div>

      <?php if (isset($_GET['updated'])): ?>
        <div class="mb-5 flex items-center gap-2 bg-green-100 border border-green-300 text-green-800 text-sm font-semibold px-4 py-3 rounded">
          <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
          Data ini berhasil diperbaharui
        </div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data" class="space-y-5" onsubmit="return confirm('Simpan perubahan ini?')">
        <?php echo csrf_input(); ?>
        <div><label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap</label><input name="name" value="<?php echo htmlspecialchars($row['name'] ?? ''); ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"></div>
        <div><label class="block text-sm font-bold text-gray-700 mb-1">Jabatan</label><input name="title" value="<?php echo htmlspecialchars($row['title'] ?? ''); ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"></div>
        <div><label class="block text-sm font-bold text-gray-700 mb-1">Isi Sambutan</label><textarea name="message" rows="8" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"><?php echo htmlspecialchars($row['message'] ?? ''); ?></textarea></div>
        <div>
          <label class="block text-sm font-bold text-gray-700 mb-1">Foto Dekan</label>
          <?php if (!empty($row['photo'])): ?>
            <img src="../<?php echo htmlspecialchars($row['photo']); ?>" class="h-32 w-auto mb-3 rounded border">
          <?php endif; ?>
          <input type="file" name="photo" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
        </div>
        <div class="pt-4"><button type="submit" class="w-full bg-hijautua text-white font-bold py-3 rounded hover:bg-blue-700 transition shadow-md">Simpan Perubahan</button></div>
      </form>
    </div>
  </div>
</body>
</html>