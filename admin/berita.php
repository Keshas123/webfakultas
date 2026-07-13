<?php
require_once 'auth.php'; // Pastikan hanya admin yang bisa akses
require_admin(); // Cek status login
require_once __DIR__ . '/../config.php'; // Koneksi DB
require_once __DIR__ . '/utils.php'; // Fungsi bantuan (seperti upload gambar)

// Cek apakah kolom 'tampil_beranda' sudah ada, jika belum arahkan ke setup
$check_col = $conn->query("SHOW COLUMNS FROM berita LIKE 'tampil_beranda'");
if (!$check_col || $check_col->num_rows == 0) {
    header('Location: setup_tujuan_tampil.php'); exit;
}
// Menangkap perintah apa yang ingin dilakukan (tambah, edit, hapus)
$action = $_GET['action'] ?? '';

// Logika Simpan Berita Baru
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengambil data dari inputan form
    $title = $_POST['title'] ?? '';
    $desc = $_POST['description'] ?? '';
    $tampil_beranda = isset($_POST['tampil_beranda']) ? 1 : 0; // Default ke 0 (false)
    $img = upload_image($_FILES['image'] ?? null); 
    
    // Menyiapkan perintah SQL untuk memasukkan data (INSERT)
    $stmt = $conn->prepare('INSERT INTO berita (title, description, imageUrl, date, tampil_beranda) VALUES (?, ?, ?, NOW(), ?)');
    if (!$stmt) { die("Gagal prepare (Add): " . $conn->error); }
    $stmt->bind_param('sssi', $title, $desc, $img, $tampil_beranda); // sssi berarti ada 3 string, 1 integer
    $stmt->execute(); // Jalankan perintah
    header('Location: berita.php'); exit; 
}

// Logika Simpan Perubahan Berita (Edit)
if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $title = $_POST['title'] ?? '';
    $desc = $_POST['description'] ?? '';
    $tampil_beranda = isset($_POST['tampil_beranda']) ? 1 : 0; // Default ke 0 (false)
    $img = upload_image($_FILES['image'] ?? null);
    
    // Jika ada gambar baru yang diupload, update kolom imageUrl juga
    if ($img) {
        $stmt = $conn->prepare('UPDATE berita SET title=?, description=?, imageUrl=?, tampil_beranda=? WHERE id=?');
        if (!$stmt) { die("Gagal prepare (Edit with Img): " . $conn->error); }
        $stmt->bind_param('sssii', $title, $desc, $img, $tampil_beranda, $id);
    } else {
        // Jika tidak upload gambar baru, biarkan gambar lama tetap ada
        $stmt = $conn->prepare('UPDATE berita SET title=?, description=?, tampil_beranda=? WHERE id=?');
        if (!$stmt) { die("Gagal prepare (Edit without Img): " . $conn->error); }
        $stmt->bind_param('ssii', $title, $desc, $tampil_beranda, $id);
    }
    $stmt->execute();
    header('Location: berita.php'); exit;
}

// Logika Hapus Berita
if ($action === 'delete') {
    // Cek keamanan token CSRF agar tidak asal hapus lewat URL
    if (!verify_csrf_token($_GET['csrf'] ?? '')) { die('Invalid CSRF token'); }
    $id = (int)($_GET['id'] ?? 0);
    $stmt = $conn->prepare('DELETE FROM berita WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: berita.php'); exit;
}

// Mengambil semua data berita untuk ditampilkan di tabel/grid
$rows = [];
$res = $conn->query('SELECT * FROM berita ORDER BY date DESC');
if ($res) $rows = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id" class="h-100">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
  <title>Kelola Berita - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { hijautua: "#3b82f6", krem: "#fffff0", emas: "#FBBF24" } } } };
  </script>
</head>
<body class="bg-krem min-h-screen p-6 font-sans text-gray-800">
  <div class="container mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-hijautua">Kelola Berita</h1>
      <div class="space-x-4">
        <a href="index.php" class="text-gray-600 hover:text-hijautua transition">Dashboard</a>
        <a href="berita.php?action=addform" class="bg-hijautua text-white px-4 py-2 rounded shadow hover:bg-blue-700 transition inline-flex items-center">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
          Tambah Berita
        </a>
      </div>
    </div>

    <?php if ($action === 'addform' || $action === 'editform'): 
      $isEdit = ($action === 'editform');
      $row = [];
      if ($isEdit) {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $conn->prepare('SELECT * FROM berita WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute(); $row=$stmt->get_result()->fetch_assoc();
      }
      ?>
      <div class="bg-white p-6 rounded-lg shadow-lg max-w-2xl mx-auto">
        <h2 class="text-xl font-bold mb-4 border-b pb-2"><?php echo $isEdit ? 'Edit Berita' : 'Tambah Berita Baru'; ?></h2>
        <form method="post" action="?action=<?php echo $isEdit ? 'edit' : 'add'; ?>" enctype="multipart/form-data" class="space-y-4" onsubmit="return confirm('Simpan data berita ini?')">
          <?php if ($isEdit): ?><input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>"><?php endif; ?>
          
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Judul Berita</label>
            <input name="title" value="<?php echo htmlspecialchars($row['title'] ?? ''); ?>" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua">
          </div>
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi</label>
            <textarea name="description" rows="5" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"><?php echo htmlspecialchars($row['description'] ?? ''); ?></textarea>
          </div>
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Gambar <?php echo $isEdit ? '(Biarkan kosong jika tidak diganti)' : ''; ?></label>
            <?php if ($isEdit && !empty($row['imageUrl'])): ?>
              <img src="../<?php echo htmlspecialchars($row['imageUrl']); ?>" class="h-24 w-auto mb-2 rounded border">
            <?php endif; ?>
            <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
          </div>
          <div>
            <label class="inline-flex items-center">
              <input type="checkbox" name="tampil_beranda" value="1" class="form-checkbox h-5 w-5 text-hijautua rounded" <?php echo (isset($row['tampil_beranda']) && $row['tampil_beranda'] == 1) ? 'checked' : ''; ?>>
              <span class="ml-2 text-sm font-bold text-gray-700">Tampilkan di Beranda</span>
            </label>
            <p class="text-xs text-gray-500 mt-1">Jika dicentang, berita ini akan muncul di bagian "Berita Terbaru" di halaman utama. Semua berita tetap akan tampil di halaman Informasi.</p>
          </div>
          <div class="pt-4">
            <button type="submit" class="bg-hijautua text-white px-6 py-2 rounded hover:bg-blue-700 transition font-bold">Simpan Data</button>
            <a href="berita.php" class="ml-2 text-gray-500 hover:underline">Batal</a>
          </div>
        </form>
      </div>
    <?php else: ?>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach($rows as $r): ?>
          <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 hover:shadow-xl transition duration-300 flex flex-col">
            <div class="h-48 bg-gray-200 overflow-hidden relative">
              <?php if ($r['imageUrl']): ?>
                <img src="../<?php echo htmlspecialchars($r['imageUrl']); ?>" alt="" class="w-full h-full object-cover">
              <?php else: ?>
                <div class="flex items-center justify-center h-full text-gray-400"><span class="text-4xl">📰</span></div>
              <?php endif; ?>
              <div class="absolute top-0 right-0 bg-hijautua text-white text-xs px-2 py-1 m-2 rounded opacity-90">
                <?php echo date('d M Y', strtotime($r['date'])); ?>
              </div>
            </div>
            <div class="p-4 flex-grow">
              <h3 class="font-bold text-lg text-gray-800 mb-2 line-clamp-2"><?php echo htmlspecialchars($r['title']); ?></h3>
              <p class="text-gray-600 text-sm line-clamp-3"><?php echo htmlspecialchars($r['description']); ?></p>
            </div>
            <div class="p-4 bg-gray-50 border-t flex justify-end space-x-2">
              <a href="?action=editform&id=<?php echo $r['id']; ?>" class="text-blue-600 hover:text-blue-800 p-2 rounded hover:bg-blue-100" title="Edit">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
              </a>
              <a href="?action=delete&id=<?php echo $r['id']; ?>&csrf=<?php echo generate_csrf_token(); ?>" onclick="return confirm('Hapus berita ini?')" class="text-red-600 hover:text-red-800 p-2 rounded hover:bg-red-100" title="Hapus">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (empty($rows)): ?>
        <div class="text-center py-12 text-gray-500 bg-white rounded shadow">Belum ada berita. Silakan tambah baru.</div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</body>
</html>