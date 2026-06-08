<?php
require_once 'auth.php';
require_admin();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/utils.php';

// Cek apakah tabel sejarah sudah ada. Jika belum, arahkan ke setup.
$check_table = $conn->query("SHOW TABLES LIKE 'sejarah'");
if (!$check_table || $check_table->num_rows == 0) {
    header("Location: setup_sejarah.php");
    exit;
}

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_or_die($_POST['csrf_token'] ?? '');
    
    $desc = $_POST['description'] ?? '';
    $visi = $_POST['visi'] ?? '';
    $misi = $_POST['misi'] ?? '';
    $img = upload_image($_FILES['image'] ?? null);

    // Cek apakah data sudah ada
    $res = $conn->query('SELECT id FROM sejarah LIMIT 1');
    if ($res && $row = $res->fetch_assoc()) {
        // Update Data
        if ($img) {
            $stmt = $conn->prepare('UPDATE sejarah SET description=?, visi=?, misi=?, image=? WHERE id=?');
            $stmt->bind_param('ssssi', $desc, $visi, $misi, $img, $row['id']);
        } else {
            $stmt = $conn->prepare('UPDATE sejarah SET description=?, visi=?, misi=? WHERE id=?');
            $stmt->bind_param('sssi', $desc, $visi, $misi, $row['id']);
        }
        $stmt->execute();
    } else {
        // Insert Data Baru (jika belum ada sama sekali)
        $stmt = $conn->prepare('INSERT INTO sejarah (description, visi, misi, image) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $desc, $visi, $misi, $img);
        $stmt->execute();
    }
    
    $success = "Data Sejarah & Visi Misi berhasil diperbarui!";
}

// Ambil data saat ini untuk ditampilkan di form
$data = [];
$res_data = $conn->query('SELECT * FROM sejarah LIMIT 1');
if ($res_data && $res_data->num_rows > 0) {
    $data = $res_data->fetch_assoc();
}
?>
<!doctype html><html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Sejarah & Visi Misi - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { hijautua: "#3b82f6", krem: "#fffff0", emas: "#FBBF24" } } } };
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
    .container-custom { max-width: 960px; margin-top: 2rem; margin-bottom: 2rem; }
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
  </style>
</head>
<body class="bg-krem font-sans">
  <div class="container container-custom">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h3 mb-0 text-hijautua fw-bold">Kelola Sejarah & Visi Misi</h1>
      <a href="index.php" class="btn btn-sm btn-outline-secondary">Dashboard</a>
    </div>

    <?php if (isset($success)): ?>
      <div class="alert alert-success alert-custom animate__animated animate__fadeIn mb-4" role="alert">
        <?php echo htmlspecialchars($success); ?>
      </div>
    <?php endif; ?>

    <div class="card card-custom shadow-lg border-top border-4 border-hijautua">
      <div class="card-body p-4 p-md-5">
        <form method="post" enctype="multipart/form-data">
          <?php echo csrf_input(); ?>
          
          <div class="row g-4 mb-4">
            <div class="col-md-8">
              <h2 class="h5 mb-3 pb-2 border-bottom text-secondary-emphasis">1. Sejarah Fakultas</h2>
              <div class="mb-3">
                <label for="description" class="form-label fw-bold text-secondary-emphasis">Deskripsi Sejarah</label>
                <textarea name="description" id="description" rows="10" class="form-control"><?php echo htmlspecialchars($data['description'] ?? ''); ?></textarea>
              </div>
            </div>
            <div class="col-md-4">
              <h2 class="h5 mb-3 pb-2 border-bottom text-secondary-emphasis">Gambar / Ilustrasi</h2>
              <div class="mb-3">
                <label for="image" class="form-label fw-bold text-secondary-emphasis">Upload Gambar</label>
                <?php if (!empty($data['image'])): ?>
                  <img src="../<?php echo htmlspecialchars($data['image']); ?>" class="img-fluid mb-3 rounded border bg-light p-2" alt="Current Image">
                <?php endif; ?>
                <input type="file" name="image" id="image" accept="image/*" class="form-control">
                <small class="form-text text-muted mt-2">Biarkan kosong jika tidak ingin mengubah gambar.</small>
              </div>
            </div>
          </div>

          <div class="mb-4">
            <h2 class="h5 mb-3 pb-2 border-bottom text-secondary-emphasis">2. Visi & Misi</h2>
            <div class="row g-4">
              <div class="col-12">
                <label for="visi" class="form-label fw-bold text-secondary-emphasis">Visi</label>
                <textarea name="visi" id="visi" rows="3" class="form-control" placeholder="Masukkan Visi Fakultas..."><?php echo htmlspecialchars($data['visi'] ?? ''); ?></textarea>
              </div>
              <div class="col-12">
                <label for="misi" class="form-label fw-bold text-secondary-emphasis">Misi</label>
                <small class="d-block text-muted mb-2">Gunakan <strong>Enter</strong> (baris baru) untuk memisahkan setiap poin misi.</small>
                <textarea name="misi" id="misi" rows="6" class="form-control" placeholder="1. Misi pertama...&#10;2. Misi kedua..."><?php echo htmlspecialchars($data['misi'] ?? ''); ?></textarea>
              </div>
            </div>
          </div>

          <div class="pt-4 border-top">
            <button type="submit" class="btn btn-primary-custom w-100 w-md-auto">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>