<?php
require_once 'auth.php';
require_admin();
require_once __DIR__ . '/../config.php';

// Cek apakah tabel contact_messages sudah ada
$check_table = $conn->query("SHOW TABLES LIKE 'contact_messages'");
if (!$check_table || $check_table->num_rows == 0) {
    header("Location: setup_pesan.php");
    exit;
}

$success = '';
$error = '';

// Handle Hapus Pesan
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $success = "Pesan berhasil dihapus.";
    } else {
        $error = "Gagal menghapus pesan.";
    }
}

// Ambil semua pesan
$res = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesan Masuk - Admin FTI</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { hijautua: "#3b82f6", krem: "#fffff0" } } } };
  </script>
</head>
<body class="bg-krem min-h-screen p-6">
  <div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-hijautua">Pesan Masuk</h1>
      <a href="index.php" class="text-gray-600 hover:text-hijautua">Dashboard</a>
    </div>

    <?php if ($success): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
      <table class="w-full text-left border-collapse">
        <thead class="bg-hijautua text-white">
          <tr>
            <th class="p-4">Tanggal</th>
            <th class="p-4">Pengirim</th>
            <th class="p-4">Subjek</th>
            <th class="p-4">Pesan</th>
            <th class="p-4">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($messages)): ?>
            <tr>
              <td colspan="5" class="p-8 text-center text-gray-500">Belum ada pesan masuk.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($messages as $m): ?>
              <tr class="border-b hover:bg-gray-50">
                <td class="p-4 text-sm whitespace-nowrap"><?php echo date('d/m/y H:i', strtotime($m['created_at'])); ?></td>
                <td class="p-4">
                  <div class="font-bold"><?php echo htmlspecialchars($m['name']); ?></div>
                  <div class="text-xs text-gray-500"><?php echo htmlspecialchars($m['email']); ?></div>
                </td>
                <td class="p-4 font-medium"><?php echo htmlspecialchars($m['subject']); ?></td>
                <td class="p-4">
                  <div class="text-sm text-gray-600 line-clamp-2 max-w-xs">
                    <?php echo htmlspecialchars($m['message']); ?>
                  </div>
                </td>
                <td class="p-4">
                   <div class="flex space-x-2">
                     <button onclick='showDetail(<?php echo json_encode($m); ?>)' class="text-blue-600 hover:underline">Lihat</button>
                     <a href="?delete=<?php echo $m['id']; ?>" class="text-red-600 hover:underline" onclick="return confirm('Hapus pesan ini?')">Hapus</a>
                   </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal Sederhana untuk Detail Pesan -->
  <div id="modal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg max-w-2xl w-full p-6 shadow-2xl">
      <h2 id="modal-subject" class="text-2xl font-bold text-hijautua mb-2"></h2>
      <div class="text-sm text-gray-500 mb-4">
        Dari: <span id="modal-sender" class="font-bold"></span> (<span id="modal-email"></span>)
      </div>
      <div id="modal-body" class="text-gray-700 bg-gray-50 p-4 rounded border whitespace-pre-wrap leading-relaxed max-h-96 overflow-y-auto"></div>
      <div class="mt-6 text-right">
        <button onclick="document.getElementById('modal').classList.add('hidden')" class="bg-hijautua text-white px-6 py-2 rounded">Tutup</button>
      </div>
    </div>
  </div>

  <script>
    function showDetail(data) {
      document.getElementById('modal-subject').textContent = data.subject;
      document.getElementById('modal-sender').textContent = data.name;
      document.getElementById('modal-email').textContent = data.email;
      document.getElementById('modal-body').textContent = data.message;
      document.getElementById('modal').classList.remove('hidden');
    }
  </script>
</body>
</html>