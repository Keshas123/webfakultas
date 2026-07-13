<?php
require_once 'auth.php'; // Memastikan sesi login aktif
require_admin(); // Memastikan hanya admin yang bisa masuk
require_once __DIR__ . '/../config.php'; // Menghubungkan ke database
require_once __DIR__ . '/utils.php'; // Mengambil fungsi upload_image

// Menangkap aksi dari URL (tambah, edit, hapus)
$action = $_GET['action'] ?? '';

// Logika: Jika aksi adalah 'add' (Tambah Data)
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $desc = $_POST['description'] ?? '';
    $img = upload_image($_FILES['image'] ?? null); // Proses simpan gambar
    $stmt = $conn->prepare('INSERT INTO fasilitas (name, description, image) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $name, $desc, $img);
    $stmt->execute();
    header('Location: fasilitas.php'); exit; // Kembali ke daftar fasilitas
}

// Logika: Jika aksi adalah 'edit' (Simpan Perubahan)
if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = $_POST['name'] ?? '';
    $desc = $_POST['description'] ?? '';
    $img = upload_image($_FILES['image'] ?? null);
    
    if ($img) {
        // Jika ada upload gambar baru, ganti path gambarnya juga
        $stmt = $conn->prepare('UPDATE fasilitas SET name=?, description=?, image=? WHERE id=?');
        $stmt->bind_param('sssi', $name, $desc, $img, $id);
    } else {
        // Jika tidak ada gambar baru, biarkan gambar lama tersimpan
        $stmt = $conn->prepare('UPDATE fasilitas SET name=?, description=? WHERE id=?');
        $stmt->bind_param('ssi', $name, $desc, $id);
    }
    $stmt->execute();
    header('Location: fasilitas.php'); exit;
}

// Logika: Jika aksi adalah 'delete' (Hapus)
if ($action === 'delete') {
    if (!verify_csrf_token($_GET['csrf'] ?? '')) { die('Invalid CSRF token'); } // Cek keamanan token
    $id = (int)($_GET['id'] ?? 0);
    $stmt = $conn->prepare('DELETE FROM fasilitas WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: fasilitas.php'); exit;
}

$rows = [];
$res = $conn->query('SELECT * FROM fasilitas ORDER BY id DESC');
if ($res) $rows = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Fasilitas - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { hijautua: "#3b82f6", krem: "#fffff0" } } } };
  </script>
</head>
<body class="bg-krem min-h-screen p-6 font-sans text-gray-800">
  <div class="container mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-hijautua">Kelola Fasilitas</h1>
      <div class="space-x-4">
        <a href="index.php" class="text-gray-600 hover:text-hijautua transition">Dashboard</a>
        <a href="fasilitas.php?action=addform" class="bg-hijautua text-white px-4 py-2 rounded shadow hover:bg-blue-700 transition inline-flex items-center">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
          Tambah Fasilitas
        </a>
      </div>
    </div>

    <?php if ($action === 'addform' || $action === 'editform'): 
      $isEdit = ($action === 'editform');
      $row = [];
      if ($isEdit) {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $conn->prepare('SELECT * FROM fasilitas WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute(); $row=$stmt->get_result()->fetch_assoc();
        if (!$row) {
             echo "<div class='bg-red-100 p-4 text-red-700'>Data fasilitas tidak ditemukan. <a href='fasilitas.php' class='underline'>Kembali</a></div>";
             exit;
        }
      }
      $confirmMsg = $isEdit ? 'Simpan perubahan fasilitas ini?' : 'Tambah data fasilitas baru ini?';
    ?>
      <div class="bg-white p-6 rounded-lg shadow-lg max-w-2xl mx-auto">
        <h2 class="text-xl font-bold mb-4 border-b pb-2"><?php echo $isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas Baru'; ?></h2>
        <form method="post" action="?action=<?php echo $isEdit ? 'edit' : 'add'; ?>" enctype="multipart/form-data" class="space-y-4" onsubmit="return confirm('<?php echo $confirmMsg; ?>')">
          <?php if ($isEdit): ?><input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>"><?php endif; ?>
          <div><label class="block text-sm font-bold text-gray-700 mb-1">Nama Fasilitas</label><input name="name" value="<?php echo htmlspecialchars($row['name'] ?? ''); ?>" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"></div>
          <div><label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi</label><textarea name="description" rows="4" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"><?php echo htmlspecialchars($row['description'] ?? ''); ?></textarea></div>
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Gambar <?php echo $isEdit ? '(Biarkan kosong jika tidak diganti)' : ''; ?></label>
            <?php if ($isEdit && !empty($row['image'])): ?>
              <div class="flex items-center mb-2">
                <img src="../<?php echo htmlspecialchars($row['image']); ?>" alt="Gambar saat ini" class="w-24 h-24 rounded object-cover border-2 border-hijautua mr-3">
                <span class="text-xs text-gray-500">Gambar saat ini tersimpan. Pilih file baru hanya jika ingin menggantinya.</span>
              </div>
            <?php endif; ?>
            <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
          </div>
          <div class="pt-4"><button type="submit" class="bg-hijautua text-white px-6 py-2 rounded hover:bg-blue-700 transition font-bold">Simpan</button><a href="fasilitas.php" class="ml-2 text-gray-500 hover:underline">Batal</a></div>
        </form>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach($rows as $r): ?>
          <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 hover:shadow-lg transition flex flex-col">
            <div class="h-96 bg-gray-200 overflow-hidden relative flex items-center justify-center">
              <?php if ($r['image']): ?><img src="../<?php echo htmlspecialchars($r['image']); ?>" class="w-full h-full object-cover"><?php else: ?><div class="flex items-center justify-center h-full text-gray-400 text-4xl">🏢</div><?php endif; ?>
            </div>
            <div class="p-4 flex-grow">
              <h3 class="font-bold text-lg text-gray-800 mb-2"><?php echo htmlspecialchars($r['name']); ?></h3>
              <p class="text-gray-600 text-sm mb-4 line-clamp-3"><?php echo htmlspecialchars($r['description']); ?></p>
            </div>
            <div class="p-4 border-t border-gray-100 flex justify-between items-center">
              <button onclick='showDetail(<?php echo json_encode($r); ?>)' class="text-hijautua hover:underline text-sm font-semibold">Lihat Detail</button>
              <div class="flex space-x-3">
              <a href="?action=editform&id=<?php echo $r['id']; ?>" class="text-blue-600 hover:text-blue-800 inline-flex items-center text-sm">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Edit
              </a>
              <a href="?action=delete&id=<?php echo $r['id']; ?>&csrf=<?php echo generate_csrf_token(); ?>" onclick="return confirm('Hapus fasilitas ini?')" class="text-red-500 hover:text-red-700 inline-flex items-center text-sm">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                Hapus
              </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Modal Detail Fasilitas -->
  <div id="modal" class="fixed inset-0 bg-black/70 hidden flex items-center justify-center p-4 z-50 backdrop-blur-sm transition-all duration-300 overflow-y-auto">
    <div class="bg-white rounded-3xl shadow-2xl max-w-5xl w-full overflow-hidden flex flex-col md:flex-row items-stretch max-h-none md:max-h-[90vh] animate-in fade-in zoom-in duration-300 my-auto">
      <!-- Sisi Kiri: Gambar (Full Vertical Cover) -->
      <div class="w-full md:w-1/2 relative bg-gray-100 shrink-0 min-h-[350px] md:min-h-full">
        <img id="modal-img" src="" alt="Fasilitas" class="absolute inset-0 w-full h-full object-cover block">
        <div id="modal-placeholder" class="hidden absolute inset-0 flex items-center justify-center text-gray-400 text-7xl bg-gray-200">🏢</div>
      </div>
      <!-- Sisi Kanan: Konten (Menentukan Tinggi Modal) -->
      <div class="w-full md:w-1/2 p-10 flex flex-col bg-white md:min-h-[550px]">
        <h2 id="modal-title" class="text-4xl font-extrabold text-hijautua mb-6"></h2>
        <div id="modal-desc" class="text-gray-600 leading-relaxed overflow-y-auto pr-2 flex-grow whitespace-pre-wrap mb-6"></div>
        <div class="mt-auto pt-6 border-t border-gray-100 text-right shrink-0">
          <button onclick="closeModal()" class="bg-hijautua text-white px-8 py-2.5 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg">Tutup</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    function showDetail(data) {
      const modal = document.getElementById('modal');
      document.getElementById('modal-title').textContent = data.name;
      document.getElementById('modal-desc').textContent = data.description || 'Tidak ada deskripsi.';
      
      const img = document.getElementById('modal-img');
      const placeholder = document.getElementById('modal-placeholder');
      
      if (data.image) {
        img.src = '../' + data.image;
        img.classList.remove('hidden');
        placeholder.classList.add('hidden');
      } else {
        img.classList.add('hidden');
        placeholder.classList.remove('hidden');
      }
      
      modal.classList.remove('hidden');
      document.body.style.overflow = 'hidden'; // Kunci scroll background
    }

    function closeModal() {
      document.getElementById('modal').classList.add('hidden');
      document.body.style.overflow = 'auto'; // Aktifkan kembali scroll
    }

    // Close modal on click outside
    window.onclick = function(event) {
      const modal = document.getElementById('modal');
      if (event.target == modal) {
        closeModal();
      }
    }
  </script>
</body>
</html>