<?php
require_once 'auth.php';
require_admin();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/utils.php';

// Cek tabel
$check_table = $conn->query("SHOW TABLES LIKE 'prestasi'");
if (!$check_table || $check_table->num_rows == 0) {
    header("Location: setup_prestasi.php");
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $desc = $_POST['description'] ?? '';
    $img = upload_image($_FILES['image'] ?? null);
    $stmt = $conn->prepare('INSERT INTO prestasi (title, description, image) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $title, $desc, $img);
    $stmt->execute();
    header('Location: prestasi.php'); exit;
}

if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $title = $_POST['title'] ?? '';
    $desc = $_POST['description'] ?? '';
    $img = upload_image($_FILES['image'] ?? null);
    if ($img) {
        $stmt = $conn->prepare('UPDATE prestasi SET title=?, description=?, image=? WHERE id=?');
        $stmt->bind_param('sssi', $title, $desc, $img, $id);
    } else {
        $stmt = $conn->prepare('UPDATE prestasi SET title=?, description=? WHERE id=?');
        $stmt->bind_param('ssi', $title, $desc, $id);
    }
    $stmt->execute();
    header('Location: prestasi.php'); exit;
}

if ($action === 'delete') {
    if (!verify_csrf_token($_GET['csrf'] ?? '')) { die('Invalid CSRF token'); }
    $id = (int)($_GET['id'] ?? 0);
    $stmt = $conn->prepare('DELETE FROM prestasi WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: prestasi.php'); exit;
}

$rows = [];
$res = $conn->query('SELECT * FROM prestasi ORDER BY id DESC');
if ($res) $rows = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Prestasi - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { hijautua: "#3b82f6", krem: "#fffff0" } } } };
  </script>
</head>
<body class="bg-krem min-h-screen p-6 font-sans text-gray-800">
  <div class="container mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-hijautua">Kelola Prestasi Mahasiswa</h1>
      <div class="space-x-4">
        <a href="index.php" class="text-gray-600 hover:text-hijautua transition">Dashboard</a>
        <a href="prestasi.php?action=addform" class="bg-hijautua text-white px-4 py-2 rounded shadow hover:bg-blue-700 transition inline-flex items-center">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
          Tambah Prestasi
        </a>
      </div>
    </div>

    <?php if ($action === 'addform' || $action === 'editform'): 
      $isEdit = ($action === 'editform');
      $row = [];
      if ($isEdit) {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $conn->prepare('SELECT * FROM prestasi WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute(); $row=$stmt->get_result()->fetch_assoc();
      }
    ?>
      <div class="bg-white p-6 rounded-lg shadow-lg max-w-2xl mx-auto">
        <h2 class="text-xl font-bold mb-4 border-b pb-2"><?php echo $isEdit ? 'Edit Prestasi' : 'Tambah Prestasi Baru'; ?></h2>
        <form method="post" action="?action=<?php echo $isEdit ? 'edit' : 'add'; ?>" enctype="multipart/form-data" class="space-y-4" onsubmit="return confirm('Simpan data prestasi ini?')">
          <?php if ($isEdit): ?><input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>"><?php endif; ?>
          
          <div><label class="block text-sm font-bold text-gray-700 mb-1">Judul Prestasi</label><input name="title" value="<?php echo htmlspecialchars($row['title'] ?? ''); ?>" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"></div>
          <div><label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi</label><textarea name="description" rows="5" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"><?php echo htmlspecialchars($row['description'] ?? ''); ?></textarea></div>
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Foto <?php echo $isEdit ? '(Biarkan kosong jika tidak diganti)' : ''; ?></label>
            <?php if ($isEdit && !empty($row['image'])): ?><img src="../<?php echo htmlspecialchars($row['image']); ?>" class="h-24 w-auto mb-2 rounded border"><?php endif; ?>
            <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
          </div>
          <div class="pt-4"><button type="submit" class="bg-hijautua text-white px-6 py-2 rounded hover:bg-blue-700 transition font-bold">Simpan Data</button><a href="prestasi.php" class="ml-2 text-gray-500 hover:underline">Batal</a></div>
        </form>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach($rows as $r): ?>
          <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 hover:shadow-xl transition duration-300 flex flex-col">
            <div class="h-48 bg-gray-200 overflow-hidden relative flex items-center justify-center">
              <?php if ($r['image']): ?><img src="../<?php echo htmlspecialchars($r['image']); ?>" alt="" class="w-full h-full object-cover"><?php else: ?><div class="flex items-center justify-center h-full text-gray-400"><span class="text-4xl">🏆</span></div><?php endif; ?>
            </div>
            <div class="p-4 flex-grow">
              <h3 class="font-bold text-lg text-gray-800 mb-2 line-clamp-2"><?php echo htmlspecialchars($r['title']); ?></h3>
              <p class="text-gray-600 text-sm line-clamp-3"><?php echo htmlspecialchars($r['description']); ?></p>
            </div>
            <div class="p-4 bg-gray-50 border-t flex justify-end space-x-2">
              <a href="?action=editform&id=<?php echo $r['id']; ?>" class="text-blue-600 hover:text-blue-800 p-2 rounded hover:bg-blue-100" title="Edit"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg></a>
              <a href="?action=delete&id=<?php echo $r['id']; ?>&csrf=<?php echo generate_csrf_token(); ?>" onclick="return confirm('Hapus prestasi ini?')" class="text-red-600 hover:text-red-800 p-2 rounded hover:bg-red-100" title="Hapus"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (empty($rows)): ?><div class="text-center py-12 text-gray-500 bg-white rounded shadow">Belum ada data prestasi.</div><?php endif; ?>
    <?php endif; ?>
  </div>
</body>
</html>