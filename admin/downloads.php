<?php
// Memanggil file otentikasi admin, konfigurasi database, dan fungsi utilitas
require_once 'auth.php';
require_admin(); // Memastikan hanya admin yang bisa mengakses halaman ini
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/utils.php'; // Digunakan untuk fungsi upload_document

// Cek apakah tabel 'downloads' sudah ada di database
$check_table = $conn->query("SHOW TABLES LIKE 'downloads'");
if (!$check_table || $check_table->num_rows == 0) {
    // Jika belum ada, arahkan admin untuk menjalankan script setup
    header("Location: setup_downloads.php");
    exit;
}

// Mengambil aksi yang diminta dari URL (misal: add, edit, delete, addform, editform)
$action = $_GET['action'] ?? '';

// --- LOGIKA UNTUK MENAMBAH FILE UNDUHAN BARU ---
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengambil data dari form
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $category = $_POST['category'] ?? '';
    $file_path = '';

    // Proses upload file
    $uploaded_file = upload_document($_FILES['document'] ?? null);
    if ($uploaded_file) {
        $file_path = $uploaded_file;
    } else {
        // Handle error jika upload gagal
        // Anda bisa menambahkan pesan error di sini
    }

    // Masukkan data ke database
    $stmt = $conn->prepare('INSERT INTO downloads (title, description, file_path, category) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $title, $description, $file_path, $category);
    $stmt->execute();
    header('Location: downloads.php'); // Kembali ke halaman daftar unduhan
    exit;
}

// --- LOGIKA UNTUK MENGEDIT FILE UNDUHAN ---
if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $category = $_POST['category'] ?? '';
    $current_file_path = $_POST['current_file_path'] ?? ''; // Path file lama

    // Siapkan bagian SQL untuk update
    $update_fields = "title=?, description=?, category=?";
    $params = [$title, $description, $category];
    $types = "sss";

    // Proses upload file baru jika ada
    $uploaded_file = upload_document($_FILES['document'] ?? null);
    if ($uploaded_file) {
        // Hapus file lama jika ada dan berhasil upload file baru
        if (!empty($current_file_path) && file_exists(__DIR__ . '/../' . $current_file_path)) {
            unlink(__DIR__ . '/../' . $current_file_path);
        }
        $update_fields .= ", file_path=?";
        $params[] = $uploaded_file;
        $types .= "s";
    }

    $update_fields .= " WHERE id=?";
    $params[] = $id;
    $types .= "i";

    $stmt = $conn->prepare("UPDATE downloads SET {$update_fields}");
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    header('Location: downloads.php');
    exit;
}

// --- LOGIKA UNTUK MENGHAPUS FILE UNDUHAN ---
if ($action === 'delete') {
    // Cek token CSRF untuk keamanan
    if (!verify_csrf_token($_GET['csrf'] ?? '')) { die('Invalid CSRF token'); }
    $id = (int)($_GET['id'] ?? 0);
    
    // Hapus file fisik
    $stmt_select = $conn->prepare("SELECT file_path FROM downloads WHERE id=?");
    $stmt_select->bind_param('i', $id);
    $stmt_select->execute();
    $res_select = $stmt_select->get_result();
    if ($row = $res_select->fetch_assoc()) {
        if (!empty($row['file_path']) && file_exists(__DIR__ . '/../' . $row['file_path'])) {
            unlink(__DIR__ . '/../' . $row['file_path']);
        }
    }

    // Hapus entri dari database
    $stmt = $conn->prepare('DELETE FROM downloads WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: downloads.php');
    exit;
}

// --- MENGAMBIL SEMUA DATA UNDUHAN UNTUK DITAMPILKAN ---
$rows = [];
$res = $conn->query('SELECT * FROM downloads ORDER BY created_at DESC');
if ($res) $rows = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
  <title>Kelola Unduhan - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { hijautua: "#3b82f6", krem: "#fffff0" } } } };
  </script>
</head>
<body class="bg-krem min-h-screen p-6 font-sans text-gray-800">
  <div class="container mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-hijautua">Kelola File Unduhan</h1>
      <div class="space-x-4">
        <a href="index.php" class="text-gray-600 hover:text-hijautua transition">Dashboard</a>
        <a href="downloads.php?action=addform" class="bg-hijautua text-white px-4 py-2 rounded shadow hover:bg-blue-700 transition inline-flex items-center">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
          Tambah File
        </a>
      </div>
    </div>

    <?php if ($action === 'addform' || $action === 'editform'): 
      $isEdit = ($action === 'editform');
      $row = [];
      if ($isEdit) {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $conn->prepare('SELECT * FROM downloads WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute(); $row=$stmt->get_result()->fetch_assoc();
      }
      $confirmMsg = $isEdit ? 'Simpan perubahan file unduhan ini?' : 'Tambah file unduhan baru ini?';
      ?>
      <div class="bg-white p-6 rounded-lg shadow-lg max-w-2xl mx-auto">
        <h2 class="text-xl font-bold mb-4 border-b pb-2"><?php echo $isEdit ? 'Edit File Unduhan' : 'Tambah File Unduhan Baru'; ?></h2>
        <form method="post" action="?action=<?php echo $isEdit ? 'edit' : 'add'; ?>" enctype="multipart/form-data" class="space-y-4" onsubmit="return confirm('<?php echo $confirmMsg; ?>')">
          <?php if ($isEdit): ?><input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>"><?php endif; ?>
          <?php if ($isEdit && !empty($row['file_path'])): ?><input type="hidden" name="current_file_path" value="<?php echo htmlspecialchars($row['file_path']); ?>"><?php endif; ?>
          
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Judul File</label>
            <input name="title" value="<?php echo htmlspecialchars($row['title'] ?? ''); ?>" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua">
          </div>
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"><?php echo htmlspecialchars($row['description'] ?? ''); ?></textarea>
          </div>
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Kategori</label>
            <input name="category" value="<?php echo htmlspecialchars($row['category'] ?? ''); ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua" placeholder="Contoh: Jadwal, Materi, Formulir">
          </div>
          
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Upload File <?php echo $isEdit ? '(Biarkan kosong jika tidak diganti)' : ''; ?></label>
            <?php if ($isEdit && !empty($row['file_path'])): ?>
              <p class="text-xs text-gray-500 mb-2">File saat ini: <a href="../<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank" class="text-hijautua hover:underline"><?php echo basename($row['file_path']); ?></a></p>
            <?php endif; ?>
            <input type="file" name="document" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            <p class="text-xs text-gray-500 mt-1">Format yang diizinkan: PDF, DOCX, XLSX, PPTX, ZIP, RAR.</p>
          </div>
          
          <div class="pt-4">
            <button type="submit" class="bg-hijautua text-white px-6 py-2 rounded hover:bg-blue-700 transition font-bold">Simpan Data</button>
            <a href="downloads.php" class="ml-2 text-gray-500 hover:underline">Batal</a>
          </div>
        </form>
      </div>
    <?php else: ?>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach($rows as $r): ?>
          <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 hover:shadow-xl transition duration-300 flex flex-col">
            <div class="p-4 flex-grow">
              <h3 class="font-bold text-lg text-gray-800 mb-2 line-clamp-2"><?php echo htmlspecialchars($r['title']); ?></h3>
              <p class="text-gray-600 text-sm line-clamp-3 mb-2"><?php echo htmlspecialchars($r['description']); ?></p>
              <p class="text-xs text-gray-500">Kategori: <span class="font-semibold"><?php echo htmlspecialchars($r['category']); ?></span></p>
              <p class="text-xs text-gray-500">Diunggah: <?php echo date('d M Y', strtotime($r['created_at'])); ?></p>
            </div>
            <div class="p-4 bg-gray-50 border-t flex justify-end space-x-2">
              <a href="../<?php echo htmlspecialchars($r['file_path']); ?>" target="_blank" class="text-hijautua hover:text-blue-800 p-2 rounded hover:bg-blue-100" title="Lihat/Unduh">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
              </a>
              <a href="?action=editform&id=<?php echo $r['id']; ?>" class="text-blue-600 hover:text-blue-800 p-2 rounded hover:bg-blue-100" title="Edit">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
              </a>
              <a href="?action=delete&id=<?php echo $r['id']; ?>&csrf=<?php echo generate_csrf_token(); ?>" onclick="return confirm('Hapus file ini?')" class="text-red-600 hover:text-red-800 p-2 rounded hover:bg-red-100" title="Hapus">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (empty($rows)): ?>
        <div class="text-center py-12 text-gray-500 bg-white rounded shadow">Belum ada file unduhan. Silakan tambah baru.</div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</body>
</html>