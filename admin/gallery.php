<?php
// Memanggil file otentikasi admin, konfigurasi database, dan fungsi utilitas
require_once 'auth.php';
require_admin(); // Memastikan hanya admin yang bisa mengakses halaman ini
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/utils.php'; // Digunakan untuk fungsi upload

$check_table = $conn->query("SHOW TABLES LIKE 'gallery_items'"); // Check if table exists
if (!$check_table || $check_table->num_rows == 0) {
    // Jika belum ada, arahkan admin untuk menjalankan script setup
    header("Location: setup_gallery.php");
    exit;
}

// Mengambil aksi yang diminta dari URL (misal: add, edit, delete, addform, editform)
$action = $_GET['action'] ?? '';

// --- LOGIKA UNTUK MENAMBAH ITEM GALERI BARU ---
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengambil data dari form
    $title = $_POST['title'] ?? ''; // Title for the gallery item
    $description = $_POST['description'] ?? '';
    $type = 'photo';

    // Inisialisasi path yang akan disimpan
    $file_path_to_save = '';
    $thumbnail_path_to_save = '';

    $uploaded_file = upload_image($_FILES['image'] ?? null);
    if ($uploaded_file) {
        $file_path_to_save = $uploaded_file;
        $thumbnail_path_to_save = $uploaded_file;
    }

    // Masukkan data ke database
    $stmt = $conn->prepare('INSERT INTO gallery_items (title, description, type, file_path, thumbnail_path) VALUES (?, ?, ?, ?, ?)');
    $stmt->bind_param('sssss', $title, $description, $type, $file_path_to_save, $thumbnail_path_to_save);
    $stmt->execute();
    header('Location: gallery.php'); // Kembali ke halaman daftar galeri
    exit;
}

// --- LOGIKA UNTUK MENGEDIT ITEM GALERI ---
if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $type = 'photo';

    // 1. Ambil data item saat ini dari database untuk perbandingan dan penghapusan file lama
    $current_item = [];
    $stmt_current = $conn->prepare("SELECT type, file_path, thumbnail_path FROM gallery_items WHERE id = ?");
    $stmt_current->bind_param('i', $id);
    $stmt_current->execute();
    $res_current = $stmt_current->get_result();
    if ($row_current = $res_current->fetch_assoc()) {
        $current_item = $row_current;
    }
    $old_file_path = $current_item['file_path'] ?? '';
    $old_thumbnail_path = $current_item['thumbnail_path'] ?? '';

    // Inisialisasi path yang akan disimpan dengan nilai lama
    $file_path_to_save = $old_file_path;
    $thumbnail_path_to_save = $old_thumbnail_path;

    // Siapkan array untuk field dan parameter update
    $update_fields_arr = ["title=?", "description=?", "type=?"];
    $params = [$title, $description, $type];
    $types = "sss";

    $uploaded_image = upload_image($_FILES['image'] ?? null);
    if ($uploaded_image) {
        if (!empty($old_file_path) && strpos($old_file_path, 'assets/uploads/') !== false && file_exists(__DIR__ . '/../' . $old_file_path)) {
            unlink(__DIR__ . '/../' . $old_file_path);
        }
        if (!empty($old_thumbnail_path) && strpos($old_thumbnail_path, 'assets/uploads/') !== false && file_exists(__DIR__ . '/../' . $old_thumbnail_path)) {
            unlink(__DIR__ . '/../' . $old_thumbnail_path);
        }
        $file_path_to_save = $uploaded_image;
        $thumbnail_path_to_save = $uploaded_image;
    }

    // Tambahkan file_path dan thumbnail_path ke field update
    $update_fields_arr[] = "file_path=?";
    $params[] = $file_path_to_save;
    $types .= "s";
    $update_fields_arr[] = "thumbnail_path=?";
    $params[] = $thumbnail_path_to_save;
    $types .= "s";

    $update_fields = implode(', ', $update_fields_arr);
    $params[] = $id; // ID untuk klausa WHERE
    $types .= "i";

    $stmt = $conn->prepare("UPDATE gallery_items SET {$update_fields} WHERE id=?");
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    header('Location: gallery.php');
    exit;
}

if ($action === 'delete') {
    // Cek token CSRF untuk keamanan
    if (!verify_csrf_token($_GET['csrf'] ?? '')) { die('Invalid CSRF token'); }
    $id = (int)($_GET['id'] ?? 0);
    
    // Hapus file fisik jika itu foto atau video lokal
    $stmt_select = $conn->prepare("SELECT type, file_path, thumbnail_path FROM gallery_items WHERE id=?");
    $stmt_select->bind_param('i', $id);
    $stmt_select->execute();
    $res_select = $stmt_select->get_result();
    if ($row = $res_select->fetch_assoc()) {
        // Hapus file_path jika itu adalah unggahan lokal
        if (!empty($row['file_path']) && strpos($row['file_path'], 'assets/uploads/') !== false && file_exists(__DIR__ . '/../' . $row['file_path'])) {
            unlink(__DIR__ . '/../' . $row['file_path']);
        }
        // Hapus thumbnail_path jika itu adalah unggahan lokal
        if (!empty($row['thumbnail_path']) && strpos($row['thumbnail_path'], 'assets/uploads/') !== false && file_exists(__DIR__ . '/../' . $row['thumbnail_path'])) {
            unlink(__DIR__ . '/../' . $row['thumbnail_path']);
        }
    }

    // Hapus entri dari database
    $stmt = $conn->prepare('DELETE FROM gallery_items WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: gallery.php');
    exit;
}
// --- MENGAMBIL SEMUA DATA GALERI UNTUK DITAMPILKAN ---
$rows = [];
$res = $conn->query("SELECT * FROM gallery_items WHERE type = 'photo' ORDER BY created_at DESC");
if ($res) $rows = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id" class="h-100">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
  <title>Kelola Galeri - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: { hijautua: "#3b82f6", krem: "#fffff0", emas: "#FBBF24" } // Definisi warna kustom untuk Tailwind CSS
        }
      }
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; color: #212529; }
    .container-custom { max-width: 1200px; margin-top: 2rem; margin-bottom: 2rem; }
    .card-custom { border-radius: 0.75rem; box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08); border: none; }
    .card-header-custom { background-color: #3b82f6; color: white; border-top-left-radius: 0.75rem; border-top-right-radius: 0.75rem; padding: 1.5rem; }
    .form-control, .form-select { border-radius: 0.5rem; padding: 0.75rem 1rem; border: 1px solid #ced4da; }
    .form-control:focus, .form-select:focus { border-color: #3b82f6; box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25); }
    .btn-primary-custom { background-color: #3b82f6; border-color: #3b82f6; border-radius: 0.5rem; padding: 0.75rem 1.5rem; font-weight: 600; transition: all 0.2s ease-in-out; }
    .btn-primary-custom:hover { background-color: #2563eb; border-color: #2563eb; transform: translateY(-2px); box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1); }
    .alert-custom { border-radius: 0.5rem; }
    .text-hijautua { color: #3b82f6 !important; }
    .bg-krem { background-color: #fffff0 !important; }
    .border-hijautua { border-color: #3b82f6 !important; }
    .shadow-lg { box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important; }
    .hover-shadow-xl:hover { box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important; }
    .transition { transition: all 0.3s ease-in-out; }
    .transform { transform: translateY(0); }
    .hover-translate-y-2:hover { transform: translateY(-0.5rem); }
    .object-contain { object-fit: contain; }
    .object-cover { object-fit: cover; }
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
  </style>
</head>
<body class="bg-krem font-sans">
  <div class="container container-custom">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h3 mb-0 text-hijautua fw-bold">Kelola Galeri Foto</h1>
      <div class="d-flex gap-2">
        <a href="index.php" class="btn btn-sm btn-outline-secondary">Dashboard</a>
        <a href="gallery.php?action=addform" class="btn btn-sm btn-primary-custom d-inline-flex align-items-center">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-lg me-2" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2Z"/></svg>
          Tambah Item
        </a>
      </div>
    </div>

    <?php if ($action === 'addform' || $action === 'editform'): 
      $isEdit = ($action === 'editform');
      $row = []; // Initialize $row
      if ($isEdit) {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $conn->prepare('SELECT * FROM gallery_items WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute(); $row=$stmt->get_result()->fetch_assoc();
      }
      ?>
      <div class="card card-custom shadow-lg mx-auto" style="max-width: 700px;">
        <div class="card-header bg-primary text-white p-4">
          <h2 class="h5 mb-0"><?php echo $isEdit ? 'Edit Item Galeri' : 'Tambah Item Galeri Baru'; ?></h2>
        </div>
        <div class="card-body p-4 p-md-5">
        <form method="post" action="?action=<?php echo $isEdit ? 'edit' : 'add'; ?>" enctype="multipart/form-data" class="row g-3">
          <?php if ($isEdit): ?><input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>"><?php endif; ?>
          <?php if ($isEdit && !empty($row['thumbnail_path'])): ?><input type="hidden" name="current_thumbnail_path" value="<?php echo htmlspecialchars($row['thumbnail_path']); ?>"><?php endif; ?>
          
          <div class="col-12">
            <label for="title" class="form-label fw-bold">Judul</label>
            <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($row['title'] ?? ''); ?>" required class="form-control">
          </div>
          <div class="col-12">
            <label for="description" class="form-label fw-bold">Deskripsi</label>
            <textarea name="description" id="description" rows="3" class="form-control"><?php echo htmlspecialchars($row['description'] ?? ''); ?></textarea>
          </div>
          
          <div id="photoInput" class="col-12">
            <label for="image" class="form-label fw-bold">Upload Foto <?php echo $isEdit ? '(Biarkan kosong jika tidak diganti)' : ''; ?></label>
            <?php if ($isEdit && ($row['type'] ?? '') === 'photo' && !empty($row['file_path'])): ?>
              <img src="../<?php echo htmlspecialchars($row['file_path']); ?>" class="img-fluid mb-3 rounded border" style="max-height: 120px;">
            <?php endif; ?>
            <input type="file" name="image" id="image" accept="image/*" class="form-control">
          </div>

          <div class="col-12 pt-3 border-top">
            <button type="submit" class="btn btn-primary-custom me-2">Simpan Data</button>
            <a href="gallery.php" class="btn btn-secondary">Batal</a>
          </div>
        </form>
        </div>
      </div>
    <?php else: ?>
      
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach($rows as $r): ?>
          <div class="col">
            <div class="card h-100 shadow-sm border border-light overflow-hidden hover-shadow-xl transition d-flex flex-column">
            <div class="position-relative" style="height: 180px; background-color: #e9ecef;">
              <?php if ($r['thumbnail_path']): ?>
                <img src="<?php echo htmlspecialchars((strpos($r['thumbnail_path'], 'http') === 0) ? $r['thumbnail_path'] : '../' . $r['thumbnail_path']); ?>" alt="<?php echo htmlspecialchars($r['title']); ?>" class="w-100 h-100 object-cover">
              <?php else: ?>
                <div class="d-flex align-items-center justify-content-center w-100 h-100 text-muted fs-3"><?php echo $r['type'] === 'photo' ? '📸' : '▶️'; ?></div>
              <?php endif; ?>
              <span class="badge bg-primary position-absolute top-0 start-0 m-2 opacity-90">
                <?php echo $r['type'] === 'photo' ? 'Foto' : 'Video'; ?>
              </span>
            </div>
            <div class="card-body p-4 d-flex flex-column">
              <h3 class="h5 fw-bold text-dark mb-2 line-clamp-2"><?php echo htmlspecialchars($r['title']); ?></h3>
              <p class="text-muted small line-clamp-3"><?php echo htmlspecialchars($r['description']); ?></p>
            </div>
            <div class="card-footer bg-light border-top d-flex justify-content-end gap-2 p-3">
              <a href="?action=editform&id=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center" title="Edit">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square me-1" viewBox="0 0 16 16"><path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/><path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z"/></svg>
              </a>
              <a href="?action=delete&id=<?php echo $r['id']; ?>&csrf=<?php echo generate_csrf_token(); ?>" onclick="return confirm('Hapus item galeri ini?')" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center" title="Hapus">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash me-1" viewBox="0 0 16 16"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/><path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/></svg>
              </a>
            </div>
          </div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (empty($rows)): ?>
        <div class="alert alert-info text-center py-4 mt-4 animate__animated animate__fadeIn" role="alert">
          Belum ada item di galeri. Silakan tambah baru.
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>