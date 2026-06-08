<?php
require_once 'auth.php';
require_once __DIR__ . '/../config.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_or_die($_POST['csrf_token'] ?? '');
    
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Username dan password wajib diisi.';
    } elseif ($password !== $confirm_password) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password minimal harus 6 karakter.';
    } else {
        // Cek apakah username sudah ada
        $stmt = $conn->prepare('SELECT id FROM admins WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'Username sudah digunakan.';
        } else {
            // Hash password dan simpan
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
            $stmt->bind_param('ss', $username, $hash);
            if ($stmt->execute()) {
                $success = true;
            } else {
                $errors[] = 'Gagal mendaftarkan akun: ' . $conn->error;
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
  <title>Daftar Admin Baru - FTI</title>
  <style>
    :root { --primary: #3b82f6; --bg-krem: #fffff0; --emas: #FBBF24; }
    body { background-color: var(--bg-krem); font-family: 'Segoe UI', sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; }
    .register-container { background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 400px; border-top: 5px solid var(--primary); }
    .header { text-align: center; margin-bottom: 2rem; }
    .header h1 { color: var(--primary); margin: 0; font-size: 24px; }
    .error-box { background: #fee2e2; border-left: 4px solid #ef4444; color: #b91c1c; padding: 12px; margin-bottom: 20px; font-size: 14px; }
    .success-box { background: #dcfce7; border-left: 4px solid #22c55e; color: #15803d; padding: 12px; margin-bottom: 20px; font-size: 14px; }
    .form-group { margin-bottom: 1.2rem; }
    .form-group label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 5px; color: #555; }
    .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; outline: none; }
    .form-group input:focus { border-color: var(--primary); }
    .btn-reg { width: 100%; background: var(--primary); color: white; border: none; padding: 12px; border-radius: 6px; font-weight: bold; cursor: pointer; }
    .footer-links { text-align: center; margin-top: 1.5rem; font-size: 13px; color: #888; }
    .footer-links a { color: var(--primary); text-decoration: none; font-weight: bold; }
  </style>
</head>
<body>
  <div class="register-container">
    <div class="header">
        <h1>Daftar Akun Baru</h1>
        <p style="color: #666; font-size: 14px;">Buat akses Admin FTI</p>
    </div>

    <?php if ($errors): ?>
      <div class="error-box"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="success-box">
        Akun berhasil dibuat! <br>
        <a href="login.php" style="color: inherit; font-weight: bold; text-decoration: underline;">Klik di sini untuk Login</a>
      </div>
    <?php else: ?>
      <form method="post">
        <?php echo csrf_input(); ?>
        <div class="form-group">
          <label>Username</label>
          <input name="username" type="text" value="<?php echo htmlspecialchars($username ?? ''); ?>" required autofocus>
        </div>
        <div class="form-group">
          <label>Password</label>
          <div style="position: relative;">
            <input name="password" type="password" id="pass1" required style="padding-right: 40px;">
            <span style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #999;" onclick="togglePass('pass1', this)">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12.008a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
              </svg>
            </span>
          </div>
        </div>
        <div class="form-group">
          <label>Konfirmasi Password</label>
          <div style="position: relative;">
            <input name="confirm_password" type="password" id="pass2" required style="padding-right: 40px;">
            <span style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #999;" onclick="togglePass('pass2', this)">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12.008a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
              </svg>
            </span>
          </div>
        </div>
        <button type="submit" class="btn-reg">Daftar Sekarang</button>
      </form>
    <?php endif; ?>
    
    <div class="footer-links">
      <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
  </div>

  <script>
    function togglePass(id, el) {
      const input = document.getElementById(id);
      const icon = el.querySelector('svg');
      if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a1.052 1.052 0 0 1 0 .668 10.577 10.577 0 0 1-2.278 4.198m-3.958-3.958a3 3 0 1 1-4.243-4.243m4.242 4.242L9.88 9.88m-2.012-2.012L3.75 3.75m16.5 16.5l-2.012-2.012" />';
      } else {
        input.type = 'password';
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12.008a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />';
      }
    }
  </script>
</body>
</html>