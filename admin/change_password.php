<?php
require_once 'auth.php';
require_admin();
require_once __DIR__ . '/../config.php';

$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_or_die($_POST['csrf_token'] ?? '');
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($new === '' || $confirm === '') {
        $errors[] = 'Password baru wajib diisi.';
    } elseif ($new !== $confirm) {
        $errors[] = 'Konfirmasi password tidak sama.';
    } else {
        // Get current admin username from session
        $username = $_SESSION['admin_username'] ?? '';
        if (!$username) { $errors[] = 'Tidak bisa menemukan pengguna aktif.'; }
        else {
            $stmt = $conn->prepare('SELECT id, password_hash FROM admins WHERE username = ? LIMIT 1');
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                if (!password_verify($current, $row['password_hash'])) {
                    $errors[] = 'Password saat ini salah.';
                } else {
                    $hash = password_hash($new, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare('UPDATE admins SET password_hash = ? WHERE id = ?');
                    $stmt->bind_param('si', $hash, $row['id']);
                    $stmt->execute();
                    $success = 'Password berhasil diubah.';
                }
            } else {
                $errors[] = 'Pengguna tidak ditemukan.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ubah Password - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { hijautua: "#3b82f6", krem: "#fffff0", emas: "#FBBF24" } } } };
  </script>
</head>
<body class="bg-krem min-h-screen p-6">
  <div class="max-w-md mx-auto bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-hijautua">
    <div class="p-6">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Ubah Password</h1>
        <a href="index.php" class="text-sm text-hijautua hover:underline">&larr; Dashboard</a>
      </div>

      <?php if ($errors): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 text-sm rounded">
          <?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?>
        </div>
      <?php endif; ?>
      
      <?php if ($success): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 text-sm rounded">
          <?php echo htmlspecialchars($success); ?>
        </div>
      <?php endif; ?>

      <form method="post" class="space-y-4">
        <?php echo csrf_input(); ?>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Password Saat Ini</label>
          <input type="password" name="current_password" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hijautua focus:border-hijautua outline-none">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
          <input type="password" name="new_password" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hijautua focus:border-hijautua outline-none">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
          <input type="password" name="confirm_password" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-hijautua focus:border-hijautua outline-none">
        </div>
        <button type="submit" class="w-full bg-hijautua text-white font-bold py-2 rounded-lg hover:bg-blue-700 transition shadow-md">Simpan Password Baru</button>
      </form>
    </div>
  </div>
</body>
</html>