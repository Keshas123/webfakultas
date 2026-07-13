<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'auth.php';
require_admin();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/utils.php';

// Cek tabel dan kolom database. Arahkan ke setup jika belum lengkap.
$check_table = $conn->query("SHOW TABLES LIKE 'dosen'");
$table_exists = $check_table && $check_table->num_rows > 0;
$check_col = $table_exists ? $conn->query("SHOW COLUMNS FROM dosen LIKE 'email'") : false;

if (!$table_exists || !$check_col || $check_col->num_rows == 0) {
    if (!file_exists('setup_dosen_fields.php')) {
        die("File <strong>admin/setup_dosen_fields.php</strong> hilang. Silakan buat file tersebut terlebih dahulu.");
    }
    header('Location: setup_dosen_fields.php'); exit;
}

$action = $_GET['action'] ?? '';
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $title = $_POST['title'] ?? '';
    $bio = $_POST['bio'] ?? '';
    $email = $_POST['email'] ?? '';
    $linkedin = $_POST['linkedin'] ?? '';
    $instagram = $_POST['instagram'] ?? '';
    $photo = upload_image($_FILES['photo'] ?? null);
$photo_val = $photo ? $photo : ''; // Pastikan tidak null

    $prodi_id = (int)($_POST['prodi_id'] ?? 0);

    $stmt = $conn->prepare('INSERT INTO dosen (name, title, bio, email, linkedin, instagram, photo, prodi_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('ssssssssi', $name, $title, $bio, $email, $linkedin, $instagram, $photo_val, $prodi_id);
    $stmt->execute();
    header('Location: dosen.php'); exit;
}
if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = $_POST['name'] ?? '';
    $title = $_POST['title'] ?? '';
    $bio = $_POST['bio'] ?? '';
    $email = $_POST['email'] ?? '';
    $linkedin = $_POST['linkedin'] ?? '';
    $instagram = $_POST['instagram'] ?? '';
    $photo = upload_image($_FILES['photo'] ?? null);
    if ($photo) {
$stmt = $conn->prepare('UPDATE dosen SET name=?, title=?, bio=?, email=?, linkedin=?, instagram=?, photo=?, prodi_id=? WHERE id=?');
        $stmt->bind_param('sssssssis', $name, $title, $bio, $email, $linkedin, $instagram, $photo, $prodi_id, $id);
    } else {
        $stmt = $conn->prepare('UPDATE dosen SET name=?, title=?, bio=?, email=?, linkedin=?, instagram=? WHERE id=?');
        $stmt->bind_param('ssssssi', $name, $title, $bio, $email, $linkedin, $instagram, $id);
    }
    $stmt->execute();
    header('Location: dosen.php'); exit;
}
if ($action === 'delete') {
    if (!verify_csrf_token($_GET['csrf'] ?? '')) { die('Invalid CSRF token'); }
    $id = (int)($_GET['id'] ?? 0);
    $stmt = $conn->prepare('DELETE FROM dosen WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: dosen.php'); exit;
}

$rows = [];
$res = $conn->query('SELECT dosen.*, program_studi.name AS prodi_name FROM dosen LEFT JOIN program_studi ON dosen.prodi_id = program_studi.id ORDER BY dosen.id DESC');
if ($res) $rows = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dosen - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { hijautua: "#3b82f6", krem: "#fffff0" } } } };
  </script>
</head>
<body class="bg-krem min-h-screen p-6 font-sans text-gray-800">
  <div class="container mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-hijautua">Kelola Dosen</h1>
      <div class="space-x-4">
        <a href="index.php" class="text-gray-600 hover:text-hijautua transition">Dashboard</a>
        <a href="dosen.php?action=addform" class="bg-hijautua text-white px-4 py-2 rounded shadow hover:bg-blue-700 transition inline-flex items-center">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
          Tambah Dosen
        </a>
      </div>
    </div>

    <?php if ($action === 'addform' || $action === 'editform'): 
      $isEdit = ($action === 'editform');
      $row = [];
      if ($isEdit) {
        $id = (int)($_GET['id'] ?? 0);
        $stmt = $conn->prepare('SELECT * FROM dosen WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute(); $row=$stmt->get_result()->fetch_assoc();
        if (!$row) {
            echo "<div class='bg-red-100 p-4 text-red-700'>Data dosen tidak ditemukan. <a href='dosen.php' class='underline'>Kembali</a></div>";
            exit;
        }
      }
      $confirmMsg = $isEdit ? 'Simpan perubahan data dosen ini?' : 'Tambah data dosen baru ini?';
    ?>
      <div class="bg-white p-6 rounded-lg shadow-lg max-w-2xl mx-auto">
        <h2 class="text-xl font-bold mb-4 border-b pb-2"><?php echo $isEdit ? 'Edit Dosen' : 'Tambah Dosen Baru'; ?></h2>
        <form method="post" action="?action=<?php echo $isEdit ? 'edit' : 'add'; ?>" enctype="multipart/form-data" class="space-y-4" onsubmit="return confirm('<?php echo $confirmMsg; ?>')">
          <?php if ($isEdit): ?><input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>"><?php endif; ?>
          <div><label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap</label><input name="name" value="<?php echo htmlspecialchars($row['name'] ?? ''); ?>" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"></div>
          <div><label class="block text-sm font-bold text-gray-700 mb-1">Gelar/Jabatan</label><input name="title" value="<?php echo htmlspecialchars($row['title'] ?? ''); ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"></div>
          <div><label class="block text-sm font-bold text-gray-700 mb-1">Biografi Singkat</label><textarea name="bio" rows="4" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"><?php echo htmlspecialchars($row['bio'] ?? ''); ?></textarea></div>
          <div><label class="block text-sm font-bold text-gray-700 mb-1">Email</label><input name="email" value="<?php echo htmlspecialchars($row['email'] ?? ''); ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua" placeholder="contoh@unfari.ac.id"></div>
          <div><label class="block text-sm font-bold text-gray-700 mb-1">Link LinkedIn</label><input name="linkedin" value="<?php echo htmlspecialchars($row['linkedin'] ?? ''); ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua" placeholder="https://linkedin.com/in/..."></div>
<div><label class="block text-sm font-bold text-gray-700 mb-1">Link Instagram</label><input name="instagram" value="<?php echo htmlspecialchars($row['instagram'] ?? ''); ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua" placeholder="https://instagram.com/..."></div>

          <?php
$prodi_options = [];
            $prodi_res = $conn->query('SELECT id, name FROM program_studi ORDER BY id');
            if ($prodi_res) {
              $prodi_options = $prodi_res->fetch_all(MYSQLI_ASSOC);
            }
          ?>
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Program Studi</label>
            <select name="prodi_id" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua" required>
              <option value="">-- Pilih Program Studi --</option>
              <?php foreach ($prodi_options as $p): ?>
                <option value="<?php echo (int)$p['id']; ?>" <?php echo ((int)($row['prodi_id'] ?? 0) === (int)$p['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($p['name']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Foto <?php echo $isEdit ? '(Biarkan kosong jika tidak diganti)' : ''; ?></label>
            <?php if ($isEdit && !empty($row['photo'])): ?>
              <div class="flex items-center mb-2">
                <img src="../<?php echo htmlspecialchars($row['photo']); ?>" alt="Foto saat ini" class="w-16 h-16 rounded-full object-cover border-2 border-hijautua mr-3">
                <span class="text-xs text-gray-500">Foto saat ini tersimpan. Pilih file baru hanya jika ingin menggantinya.</span>
              </div>
            <?php endif; ?>
            <input type="file" name="photo" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
          </div>
          <div class="pt-4"><button type="submit" class="bg-hijautua text-white px-6 py-2 rounded hover:bg-blue-700 transition font-bold">Simpan</button><a href="dosen.php" class="ml-2 text-gray-500 hover:underline">Batal</a></div>
        </form>
      </div>
    <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach($rows as $r): ?>
          <div class="bg-white rounded-lg shadow-md p-6 text-center border border-gray-200 hover:shadow-lg transition">
            <div class="w-24 h-24 mx-auto mb-4 rounded-full overflow-hidden border-2 border-hijautua">
              <?php if ($r['photo']): ?>
                <img src="../<?php echo htmlspecialchars($r['photo']); ?>" class="w-full h-full object-cover">
              <?php else: ?>
                <div class="w-full h-full bg-gray-200 flex items-center justify-center text-2xl">👤</div>
              <?php endif; ?>
            </div>
            <h3 class="font-bold text-lg text-gray-800"><?php echo htmlspecialchars($r['name']); ?></h3>
            <p class="text-hijautua text-sm mb-2"><?php echo htmlspecialchars($r['title']); ?></p>
            <p class="text-gray-500 text-xs line-clamp-3 mb-4"><?php echo htmlspecialchars($r['bio']); ?></p>
            <a href="?action=editform&id=<?php echo $r['id']; ?>" class="text-blue-600 hover:text-blue-800 inline-flex items-center text-sm mr-3">
              <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
              Edit
            </a>
            <a href="?action=delete&id=<?php echo $r['id']; ?>&csrf=<?php echo generate_csrf_token(); ?>" onclick="return confirm('Hapus data dosen ini?')" class="text-red-500 hover:text-red-700 inline-flex items-center text-sm">
              <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
              Hapus
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>