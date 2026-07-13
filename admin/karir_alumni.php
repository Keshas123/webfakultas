<?php
require_once 'auth.php';
require_admin();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/utils.php';

// Cek tabel
$check_table = $conn->query("SHOW TABLES LIKE 'alumni'");
if (!$check_table || $check_table->num_rows == 0) {
    header("Location: setup_alumni.php");
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $year = $_POST['graduation_year'] ?? '';
    $major = $_POST['major'] ?? '';
    $desc = $_POST['description'] ?? '';
    $job = $_POST['job'] ?? '';
    $linkedin = $_POST['linkedin'] ?? '';
    $instagram = $_POST['instagram'] ?? '';
    $img = upload_image($_FILES['image'] ?? null);
    
    // Skema pada unfari_db.sql tidak memiliki kolom prodi_id di tabel alumni,
    // jadi simpan hanya field yang tersedia.
    $stmt = $conn->prepare('INSERT INTO alumni (name, graduation_year, major, description, job, linkedin, instagram, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('ssssssss', $name, $year, $major, $desc, $job, $linkedin, $instagram, $img);
    $stmt->execute();
    header('Location: karir_alumni.php'); exit;
}

if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = $_POST['name'] ?? '';
    $year = $_POST['graduation_year'] ?? '';
    $major = $_POST['major'] ?? '';
    $desc = $_POST['description'] ?? '';
    $job = $_POST['job'] ?? '';
    $linkedin = $_POST['linkedin'] ?? '';
    $instagram = $_POST['instagram'] ?? '';
    $img = upload_image($_FILES['image'] ?? null);

    if ($img) {
        $stmt = $conn->prepare('UPDATE alumni SET name=?, graduation_year=?, major=?, description=?, job=?, linkedin=?, instagram=?, image=? WHERE id=?');
        $stmt->bind_param('ssssssssi', $name, $year, $major, $desc, $job, $linkedin, $instagram, $img, $id);
    } else {
        $stmt = $conn->prepare('UPDATE alumni SET name=?, graduation_year=?, major=?, description=?, job=?, linkedin=?, instagram=? WHERE id=?');
        $stmt->bind_param('sssssssi', $name, $year, $major, $desc, $job, $linkedin, $instagram, $id);
    }
    $stmt->execute();
    header('Location: karir_alumni.php'); exit;
}

if ($action === 'delete') {
    if (!verify_csrf_token($_GET['csrf'] ?? '')) { die('Invalid CSRF token'); }
    $id = (int)($_GET['id'] ?? 0);
    $stmt = $conn->prepare('DELETE FROM alumni WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: karir_alumni.php'); exit;
}

$rows = [];
$res = $conn->query('SELECT * FROM alumni ORDER BY id DESC');
if ($res) $rows = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Karir Alumni - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { hijautua: "#3b82f6", krem: "#fffff0" } } } };
  </script>
</head>
<body class="bg-krem min-h-screen p-6 font-sans text-gray-800">
  <div class="container mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-hijautua">Kelola Karir Alumni</h1>
      <div class="space-x-4">
        <a href="index.php" class="text-gray-600 hover:text-hijautua transition">Dashboard</a>
        <a href="karir_alumni.php?action=addform" class="bg-hijautua text-white px-4 py-2 rounded shadow hover:bg-blue-700 transition inline-flex items-center">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
          Tambah Alumni
        </a>
      </div>
    </div>


    <?php if ($action === 'addform' || $action === 'editform'): 
      $isEdit = ($action === 'editform');
      $row = [];
      if ($isEdit) {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $conn->prepare('SELECT * FROM alumni WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute(); $row=$stmt->get_result()->fetch_assoc();
      }
    ?>
      <div class="bg-white p-6 rounded-lg shadow-lg max-w-2xl mx-auto">
        <h2 class="text-xl font-bold mb-4 border-b pb-2"><?php echo $isEdit ? 'Edit Data Alumni' : 'Tambah Alumni Baru'; ?></h2>
        <form method="post" action="?action=<?php echo $isEdit ? 'edit' : 'add'; ?>" enctype="multipart/form-data" class="space-y-4" onsubmit="return confirm('Simpan data alumni ini?')">
          <?php if ($isEdit): ?><input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>"><?php endif; ?>
          
          <div><label class="block text-sm font-bold text-gray-700 mb-1">Nama Alumni</label><input name="name" value="<?php echo htmlspecialchars($row['name'] ?? ''); ?>" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"></div>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block text-sm font-bold text-gray-700 mb-1">Tahun Lulus</label><input name="graduation_year" value="<?php echo htmlspecialchars($row['graduation_year'] ?? ''); ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua" placeholder="Contoh: 2023"></div>
            <div>
              <label class="block text-sm font-bold text-gray-700 mb-1">Program Studi</label>
              <?php
                $prodi_options = [];
                $prodi_res = $conn->query('SELECT id, name FROM program_studi ORDER BY id');
                if ($prodi_res) {
                  $prodi_options = $prodi_res->fetch_all(MYSQLI_ASSOC);
                }
              ?>
              <select name="prodi_id" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua" required>
                <option value="">-- Pilih Program Studi --</option>
                <?php foreach ($prodi_options as $p): ?>
                  <option value="<?php echo (int)$p['id']; ?>" <?php echo ((int)($row['prodi_id'] ?? 0) === (int)$p['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($p['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div><label class="block text-sm font-bold text-gray-700 mb-1">Pekerjaan Saat Ini</label><input name="job" value="<?php echo htmlspecialchars($row['job'] ?? ''); ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua" placeholder="Contoh: Software Engineer di Google"></div>
          <div><label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi / Testimoni</label><textarea name="description" rows="4" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"><?php echo htmlspecialchars($row['description'] ?? ''); ?></textarea></div>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="block text-sm font-bold text-gray-700 mb-1">LinkedIn</label><input name="linkedin" value="<?php echo htmlspecialchars($row['linkedin'] ?? ''); ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"></div>
            <div><label class="block text-sm font-bold text-gray-700 mb-1">Instagram</label><input name="instagram" value="<?php echo htmlspecialchars($row['instagram'] ?? ''); ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"></div>
          </div>
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Foto <?php echo $isEdit ? '(Biarkan kosong jika tidak diganti)' : ''; ?></label>
            <?php if ($isEdit && !empty($row['image'])): ?><img src="../<?php echo htmlspecialchars($row['image']); ?>" class="h-24 w-auto mb-2 rounded border"><?php endif; ?>
            <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
          </div>
          <div class="pt-4"><button type="submit" class="bg-hijautua text-white px-6 py-2 rounded hover:bg-blue-700 transition font-bold">Simpan</button><a href="karir_alumni.php" class="ml-2 text-gray-500 hover:underline">Batal</a></div>
        </form>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach($rows as $r): ?>
          <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200 hover:shadow-lg transition flex flex-col">
            <div class="h-48 bg-gray-200 overflow-hidden relative flex items-center justify-center">
              <?php if ($r['image']): ?><img src="../<?php echo htmlspecialchars($r['image']); ?>" class="w-full h-full object-cover"><?php else: ?><div class="flex items-center justify-center h-full text-gray-400 text-4xl">🎓</div><?php endif; ?>
            </div>
            <div class="p-4 flex-grow">
              <h3 class="font-bold text-lg text-gray-800 mb-1"><?php echo htmlspecialchars($r['name']); ?></h3>
              <p class="text-hijautua text-sm font-semibold mb-2"><?php echo htmlspecialchars($r['job']); ?></p>
              <div class="text-xs text-gray-500 mb-3"><span class="bg-gray-100 px-2 py-1 rounded"><?php echo htmlspecialchars($r['major']); ?></span><span class="bg-gray-100 px-2 py-1 rounded ml-2">Lulus <?php echo htmlspecialchars($r['graduation_year']); ?></span></div>
              <p class="text-gray-600 text-sm line-clamp-3"><?php echo htmlspecialchars($r['description']); ?></p>
            </div>
            <div class="p-4 border-t border-gray-100 flex justify-end space-x-3"><a href="?action=editform&id=<?php echo $r['id']; ?>" class="text-blue-600 hover:text-blue-800 inline-flex items-center text-sm">Edit</a><a href="?action=delete&id=<?php echo $r['id']; ?>&csrf=<?php echo generate_csrf_token(); ?>" onclick="return confirm('Hapus data alumni ini?')" class="text-red-500 hover:text-red-700 inline-flex items-center text-sm">Hapus</a></div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (empty($rows)): ?><div class="text-center py-12 text-gray-500 bg-white rounded shadow border border-gray-200"><p class="text-lg mb-2">Belum ada data alumni.</p><a href="karir_alumni.php?action=addform" class="text-hijautua hover:underline">Tambah Data Baru</a></div><?php endif; ?>
    <?php endif; ?>
  </div>
</body>
</html>