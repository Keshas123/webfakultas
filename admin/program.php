<?php
require_once 'auth.php';
require_admin();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/utils.php';

// Cek koneksi & kolom database, sekaligus isi data default jika tabel masih kosong
if ($conn) {
    $check_col = $conn->query("SHOW COLUMNS FROM program_studi LIKE 'keunggulan'");
    if ($check_col === false) {
        die("<h1>Error Database (Program Studi)</h1><p>Gagal mengecek kolom: " . htmlspecialchars($conn->error) . "</p><p>Penyebab umum: Tabel 'program_studi' belum ada di database 'unfari_db'.</p><p><a href='setup_program_fields.php'>Jalankan Setup Program Studi</a></p>");
    }
    if ($check_col->num_rows == 0) {
        header('Location: setup_program_fields.php'); exit;
    }

    $check_empty = $conn->query("SELECT COUNT(*) as c FROM program_studi")->fetch_assoc();
    if ($check_empty['c'] == 0) {
        $conn->query("INSERT INTO program_studi (name, description) VALUES ('Sistem Informasi', 'Program Studi Sistem Informasi...')");
        $conn->query("INSERT INTO program_studi (name, description) VALUES ('Teknik Informatika', 'Program Studi Teknik Informatika...')");
    }
}

$action = $_GET['action'] ?? '';

// Logika: Menambah Prodi baru
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $desc = $_POST['description'] ?? '';
    $keunggulan = $_POST['keunggulan'] ?? '';
    $karir_text = $_POST['karir_text'] ?? '';

    $img = upload_image($_FILES['image'] ?? null); // Foto Ikon
    $img_akred = upload_image($_FILES['akreditasi_image'] ?? null); // Foto Sertifikat Akreditasi
    $img_karir = upload_image($_FILES['karir_image'] ?? null); // Foto Ilustrasi Karir

    $stmt = $conn->prepare('INSERT INTO program_studi (name, description, keunggulan, karir_text, image, akreditasi_image, karir_image) VALUES (?, ?, ?, ?, ?, ?, ?)');
    if ($stmt === false) {
        die("<h1>Error Database (Add Program Studi)</h1><p>Gagal menyiapkan query: " . htmlspecialchars($conn->error) . "</p>");
    }
    $stmt->bind_param('sssssss', $name, $desc, $keunggulan, $karir_text, $img, $img_akred, $img_karir);
    $stmt->execute();
    header('Location: program.php'); exit;
}

// Handle Edit
if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $keunggulan = $_POST['keunggulan'];
    $karir_text = $_POST['karir_text'];

    // Logic dinamis: Membangun perintah SQL hanya untuk kolom yang gambarnya di-upload saja
    $updates = "name=?, description=?, keunggulan=?, karir_text=?";
    $types = "ssss";
    $params = [$name, $desc, $keunggulan, $karir_text];

    $img = upload_image($_FILES['image'] ?? null);
    if ($img) { $updates .= ", image=?"; $types .= "s"; $params[] = $img; }

    $img_akred = upload_image($_FILES['akreditasi_image'] ?? null);
    if ($img_akred) { $updates .= ", akreditasi_image=?"; $types .= "s"; $params[] = $img_akred; }

    $img_karir = upload_image($_FILES['karir_image'] ?? null);
    if ($img_karir) { $updates .= ", karir_image=?"; $types .= "s"; $params[] = $img_karir; }

    $updates .= " WHERE id=?";
    $types .= "i";
    $params[] = $id;

    $stmt = $conn->prepare("UPDATE program_studi SET $updates");
    if ($stmt === false) {
        die("<h1>Error Database (Edit Program Studi)</h1><p>Gagal menyiapkan query: " . htmlspecialchars($conn->error) . "</p>");
    }
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    header('Location: program.php'); exit;
}

if ($action === 'delete') {
    if (!verify_csrf_token($_GET['csrf'] ?? '')) { die('Invalid CSRF token'); }
    $id = (int)($_GET['id'] ?? 0);
    if ($conn === null) {
        die("<h1>Error Database (Delete Program Studi)</h1><p>Koneksi database tidak tersedia.</p>");
    }
    $stmt = $conn->prepare('DELETE FROM program_studi WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: program.php'); exit;
}

$rows = [];
$res = $conn->query('SELECT * FROM program_studi ORDER BY id DESC');
if ($res) $rows = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Program Studi - Admin</title>
  <style>
    :root {
      --primary: #3b82f6;
      --bg: #fffff0;
      --white: #ffffff;
    }
    * { box-sizing: border-box; }
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--bg); color: #333; margin: 0; padding: 20px; }
    .container { max-width: 1000px; margin: 0 auto; }
    .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .header h1 { color: var(--primary); margin: 0; }
    .btn { padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 14px; cursor: pointer; border: none; transition: 0.3s; }
    .btn-primary { background: var(--primary); color: white; }
    .btn-gray { background: #e5e7eb; color: #374151; }
    .btn-danger { color: #ef4444; background: none; padding: 5px; }
    .btn-lg { padding: 12px 30px; }

    .card-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
    .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top: 5px solid var(--primary); display: flex; flex-direction: column; overflow: hidden; transition: 0.3s; }
    .card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px rgba(0,0,0,0.1); }
    .card img { width: 100%; height: 350px; object-fit: cover; background: #80a9f9; }
    .card-img .placeholder { width: 100%; height: 350px; display: flex; align-items: center; justify-content: center; background: #eee; font-size: 50px; }
    .card-body { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; }
    .card-body h3 { margin: 0 0 10px 0; font-size: 20px; color: var(--primary); }
    .card-body p { font-size: 14px; color: #666; margin-bottom: 15px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; flex-grow: 1; }
    .card-actions { margin-top: auto; padding-top: 15px; border-top: 1px solid #f3f4f6; display: flex; justify-content: space-between; align-items: center; }

    .form-container { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    .form-title { margin: 0 0 25px 0; }
    .form-section { background: #f9fafb; padding: 20px; border-radius: 8px; border: 1px solid #e5e7eb; margin-bottom: 20px; }
    .form-section h3 { margin-top: 0; color: var(--primary); font-size: 16px; border-bottom: 1px solid #ddd; padding-bottom: 10px; margin-bottom: 15px; }
    .form-group { margin-bottom: 15px; }
    .form-group label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px; }
    .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; }
    .form-group img { display: block; margin-bottom: 5px; }
    .form-actions { margin-top: 20px; }
    .form-actions .cancel-link { margin-left: 15px; color: #888; text-decoration: none; }

    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .grid-21 { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; }
    .span-2 { grid-column: span 2; }

    .toolbar { background: #f3f4f6; padding: 5px; border-bottom: none; border-radius: 6px 6px 0 0; border: 1px solid #ddd; }
    .toolbar button { background: white; border: 1px solid #ccc; padding: 2px 8px; cursor: pointer; font-weight: bold; border-radius: 3px; }
    .toolbar-hint { font-size: 11px; color: #888; float: right; }

    .editor {
      width: 100%;
      min-height: 90px;
      padding: 10px;
      border: 1px solid #ddd;
      border-top: none;
      border-radius: 0 0 6px 6px;
      background: #fff;
      font-family: inherit;
      font-size: 14px;
      overflow-y: auto;
    }
    .editor:focus { outline: none; border-color: var(--primary); }

    @media (max-width: 640px) {
      .header { flex-direction: column; gap: 15px; align-items: flex-start; }
      .grid-2, .grid-21 { grid-template-columns: 1fr; }
      .span-2 { grid-column: span 1; }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Kelola Program Studi</h1>
      <div>
        <a href="index.php" class="btn btn-gray" style="margin-right: 10px;">Dashboard</a>
        <a href="program.php?action=addform" class="btn btn-primary">
          Tambah Prodi Lain
        </a>
      </div>
    </div>

    <?php if ($action === 'addform' || $action === 'editform'):
        $isEdit = ($action === 'editform');
        $row = [];
        if ($isEdit) {
            $id = (int)($_GET['id'] ?? 0);
            $stmt = $conn->prepare('SELECT * FROM program_studi WHERE id=?');
            if ($stmt === false) {
                die("<h1>Error Database (Edit Form Program Studi)</h1><p>Gagal menyiapkan query: " . htmlspecialchars($conn->error) . "</p>");
            }
            $stmt->bind_param('i',$id); $stmt->execute(); $row=$stmt->get_result()->fetch_assoc();
        }
    ?>
      <div class="form-container">
        <h2 class="form-title"><?php echo $isEdit ? 'Edit Program Studi' : 'Tambah Program Studi'; ?></h2>
        <form method="post" action="?action=<?php echo $isEdit ? 'edit' : 'add'; ?>" enctype="multipart/form-data" onsubmit="return confirmSave()">
          <?php if ($isEdit): ?><input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>"><?php endif; ?>

          <!-- Section 1: Identitas Utama -->
          <div class="form-section">
            <h3>1. Identitas Program Studi</h3>
            <div class="grid-21">
                <div class="form-group">
                    <label>Nama Program Studi</label>
                    <input name="name" value="<?php echo htmlspecialchars($row['name'] ?? ''); ?>" required placeholder="Contoh: Sistem Informasi">
                </div>
                <div class="form-group">
                    <label>Logo / Ikon</label>
                    <?php if ($isEdit && !empty($row['image'])): ?>
                        <img src="../<?php echo htmlspecialchars($row['image']); ?>" style="height: 50px;">
                    <?php endif; ?>
                    <input type="file" name="image" accept="image/*">
                </div>
            </div>
          </div>

          <!-- Section 2: Konten Deskriptif -->
          <div class="form-section">
            <h3>2. Profil & Keunggulan</h3>

            <!-- Deskripsi -->
            <div class="form-group">
                <label>Deskripsi Umum</label>
                <div class="toolbar">
                    <button type="button" onclick="document.execCommand('bold')">B</button>
                    <span class="toolbar-hint">Pilih teks lalu klik B untuk menebalkan.</span>
                </div>
                <div id="description_editor" class="editor" contenteditable="true" onkeydown="handleEditorEnter(event)"><?php echo $row['description'] ?? ''; ?></div>
                <textarea id="description" name="description" style="display:none;"></textarea>
            </div>

            <div class="form-group">
                <label>Keunggulan & Kompetensi</label>
                <div class="toolbar">
                    <button type="button" onclick="document.execCommand('bold')">B</button>
                </div>
                <div id="keunggulan_editor" class="editor" contenteditable="true" onkeydown="handleEditorEnter(event)"><?php echo $row['keunggulan'] ?? ''; ?></div>
                <textarea id="keunggulan" name="keunggulan" style="display:none;"></textarea>
            </div>
          </div>

          <!-- Section 3: Akreditasi & Karir -->
          <div class="form-section">
            <h3>3. Akreditasi & Prospek Karir</h3>
            <div class="grid-2">
                <div class="form-group">
                    <label>Sertifikat Akreditasi (Gambar)</label>
                    <?php if ($isEdit && !empty($row['akreditasi_image'])): ?><img src="../<?php echo htmlspecialchars($row['akreditasi_image']); ?>" style="height: 60px;"><?php endif; ?>
                    <input type="file" name="akreditasi_image" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Ilustrasi Karir (Gambar)</label>
                    <?php if ($isEdit && !empty($row['karir_image'])): ?><img src="../<?php echo htmlspecialchars($row['karir_image']); ?>" style="height: 60px;"><?php endif; ?>
                    <input type="file" name="karir_image" accept="image/*">
                </div>
                <div class="form-group span-2">
                    <label>Teks Prospek Karir</label>
                    <textarea name="karir_text" rows="2" placeholder="Contoh: Lulusan dapat bekerja sebagai System Analyst..."><?php echo htmlspecialchars($row['karir_text'] ?? ''); ?></textarea>
                </div>
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">Simpan</button>
            <a href="program.php" class="cancel-link">Batal</a>
          </div>
        </form>
      </div>
    <?php else: ?>
      <div class="card-grid">
        <?php foreach($rows as $r): ?>
          <div class="card">
            <div class="card-img">
              <?php if ($r['image']): ?>
                <img src="../<?php echo htmlspecialchars($r['image']); ?>" alt="Logo">
              <?php else: ?>
                <div class="placeholder">🎓</div>
              <?php endif; ?>
            </div>
            <div class="card-body">
              <h3><?php echo htmlspecialchars($r['name']); ?></h3>
              <p><?php echo htmlspecialchars($r['description']); ?></p>
              <div class="card-actions">
                  <a href="?action=editform&id=<?php echo $r['id']; ?>" class="btn btn-primary" style="padding: 5px 12px; font-size: 12px;">Edit Data</a>
                  <a href="?action=delete&id=<?php echo $r['id']; ?>&csrf=<?php echo generate_csrf_token(); ?>" onclick="return confirm('Hapus prodi ini?')" class="btn btn-danger" style="font-size: 12px; margin-left: 10px;">Hapus</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
  <script>
    // Saat tombol Enter ditekan di dalam editor, sisipkan <br> (baris baru sederhana)
    // supaya teks turun ke bawah dengan rapi, bukan membuat blok/paragraf baru
    function handleEditorEnter(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            document.execCommand('insertLineBreak');
        }
    }

    // Menyalin isi editor (WYSIWYG) ke textarea tersembunyi sebelum data dikirim ke server
    function syncEditors() {
        var descEditor = document.getElementById('description_editor');
        var descField = document.getElementById('description');
        if (descEditor && descField) descField.value = descEditor.innerHTML;

        var keunggulanEditor = document.getElementById('keunggulan_editor');
        var keunggulanField = document.getElementById('keunggulan');
        if (keunggulanEditor && keunggulanField) keunggulanField.value = keunggulanEditor.innerHTML;
    }

    // Dipanggil saat tombol "Simpan" ditekan: sinkronkan editor lalu tampilkan jendela konfirmasi
    function confirmSave() {
        syncEditors();
        return confirm('Simpan data Program Studi ini?');
    }
  </script>
</body>
</html>