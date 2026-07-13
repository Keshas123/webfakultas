<?php
require_once 'auth.php';
require_admin();
require_once __DIR__ . '/../config.php';

$option_keys = [
    'contact_address', 'contact_email', 'contact_phone', 'contact_instagram', 'contact_tiktok', 'contact_map_embed'
];

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_or_die($_POST['csrf_token'] ?? '');
    
    $stmt = $conn->prepare("INSERT INTO site_options (option_name, option_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE option_value = VALUES(option_value)");

    foreach ($option_keys as $key) {
        $value = $_POST[$key] ?? '';
        $stmt->bind_param('ss', $key, $value);
        $stmt->execute();
    }
    $success = "Informasi kontak berhasil diperbarui!";
}

// Fetch current values
$options = [];
$res = $conn->query("SELECT option_name, option_value FROM site_options");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $options[$row['option_name']] = $row['option_value'];
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Informasi Kontak - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { hijautua: "#3b82f6", krem: "#fffff0" } } } };
  </script>
</head>
<body class="bg-krem min-h-screen p-6 font-sans text-gray-800">
  <div class="max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-hijautua">Kelola Informasi Kontak</h1>
      <a href="index.php" class="text-gray-600 hover:text-hijautua transition">Dashboard</a>
    </div>

    <?php if ($success): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <div class="bg-white p-8 rounded-lg shadow-lg border-t-4 border-hijautua">
      <form method="post" class="space-y-6" onsubmit="return confirm('Simpan perubahan informasi kontak ini?')">
        <?php echo csrf_input(); ?>
        
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Alamat Lengkap</label>
            <textarea name="contact_address" rows="3" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua"><?php echo htmlspecialchars($options['contact_address'] ?? ''); ?></textarea>
        </div>
        
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Email Kontak</label>
            <input type="email" name="contact_email" value="<?php echo htmlspecialchars($options['contact_email'] ?? ''); ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua">
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Nomor Telepon</label>
            <input type="text" name="contact_phone" value="<?php echo htmlspecialchars($options['contact_phone'] ?? ''); ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua" placeholder="(022)7335108">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">URL Instagram</label>
                <input type="url" name="contact_instagram" value="<?php echo htmlspecialchars($options['contact_instagram'] ?? ''); ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua" placeholder="https://instagram.com/ftiunfari">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">URL TikTok</label>
                <input type="url" name="contact_tiktok" value="<?php echo htmlspecialchars($options['contact_tiktok'] ?? ''); ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua" placeholder="https://tiktok.com/@ftiunfari">
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Kode Semat Peta (Google Maps Embed HTML)</label>
            <textarea name="contact_map_embed" rows="5" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-hijautua font-mono text-sm" placeholder='<iframe src="..."></iframe>'><?php echo htmlspecialchars($options['contact_map_embed'] ?? ''); ?></textarea>
            <p class="text-xs text-gray-500 mt-1">Salin seluruh kode dari menu "Share" -> "Embed a map" di Google Maps.</p>
        </div>

        <div class="pt-4 border-t">
            <button type="submit" class="w-full md:w-auto bg-hijautua text-white px-8 py-3 rounded hover:bg-blue-700 transition font-bold shadow-lg">Simpan Informasi Kontak</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>