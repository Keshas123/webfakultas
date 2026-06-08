<?php
require_once 'auth.php';       // Memanggil sistem keamanan (cek login)
require_once __DIR__ . '/../config.php'; // Memanggil koneksi ke database

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? ''; 
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Username dan password wajib diisi.';
    } else {
        // Mencari data admin berdasarkan username yang diketik
        $stmt = $conn->prepare('SELECT id, username, password_hash FROM admins WHERE username = ? LIMIT 1');        
        if ($stmt === false) {
            die("<h1>Error Database (Login)</h1><p>Gagal menyiapkan query: " . htmlspecialchars($conn->error) . "</p><p>Penyebab umum: Tabel 'admins' belum ada atau nama kolom salah di database 'unfari_db'.</p>");
        }

        $stmt->bind_param('s', $username);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if ($user = $res->fetch_assoc()) {
            // Cek apakah password yang diketik cocok dengan kode rahasia di database
            if (password_verify($password, $user['password_hash'])) {
                // Jika cocok, buat 'catatan' di server bahwa admin sudah login
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $user['username'];
                header('Location: index.php');
                exit;
            } else {
                $errors[] = 'Kredensial salah.';
            }
        } else {
            $errors[] = 'Kredensial salah.';
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - FTI</title>
  <style>
    :root {
      /* --- BAGIAN WARNA --- */
      --primary: #3b82f6;  /* Warna Biru Utama (Tombol & Judul) */
      --bg-krem: #fffff0; /* Warna Background Halaman */
      --emas: #FBBF24;    /* Warna Kuning/Emas untuk aksen */
      --text: #333;
    }
    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--bg-krem);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 0;
      padding: 20px;
    }
    .login-container {
      background: #fff;
      padding: 2rem;
      border-radius: 0.75rem; /* 12px */
      box-shadow: 0 1rem 3rem rgba(0,0,0,0.175); /* shadow-lg */
      width: 100%;
      max-width: 420px;
      border-top: 5px solid var(--primary);
    }
    .header { text-align: center; margin-bottom: 2rem; }
    .header img { width: 80px; height: 80px; border-radius: 50%; border: 2px solid var(--emas); margin-bottom: 10px; }
    .header h1 { color: var(--primary); margin: 0; font-size: 24px; }
    .error-box { background: #fee2e2; border-left: 4px solid #ef4444; color: #b91c1c; padding: 12px; margin-bottom: 20px; font-size: 14px; }
    .form-group { margin-bottom: 1.5rem; }
    .form-group label { display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: #555; }
    .form-group input { width: 100%; padding: 0.75rem 1rem; border: 1px solid #ced4da; border-radius: 0.375rem; box-sizing: border-box; outline: none; transition: border-color 0.3s, box-shadow 0.3s; }
    .form-group input:focus { border-color: var(--primary); }
    /* Tampilan Tombol Login */
    .btn-login { width: 100%; background: var(--primary); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 0.375rem; font-weight: bold; cursor: pointer; transition: background 0.3s, transform 0.2s, box-shadow 0.2s; }
    .btn-login:hover { background: #2563eb; transform: translateY(-2px); box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.1); } /* Warna saat tombol disentuh mouse */
    .footer-links { text-align: center; margin-top: 1.5rem; font-size: 0.75rem; color: #888; }
    .footer-links a { color: var(--primary); text-decoration: none; }
    .footer-links a:hover { text-decoration: underline; }
    .form-control-icon-right { padding-right: 2.5rem; }
  </style>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
  <div class="login-container">
    <div class="header">
        <img src="../assets/logo-fti.jpeg" alt="Logo FTI">
        <h1>Login Admin</h1>
        <p style="color: #666; font-size: 14px;">Fakultas Teknologi Informasi</p>
    </div>

    <?php if ($errors): ?>
      <div class="error-box">
        <?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?>
      </div>
    <?php endif; ?>

    <form method="post">
      <?php echo csrf_input(); ?>
      <div class="form-group">
        <label>Username</label>
        <input name="username" type="text" required autofocus>
      </div>
      <div class="form-group">
        <label for="passwordInput">Password</label>
        <div style="position: relative;">
          <input name="password" type="password" id="passwordInput" required class="form-control form-control-icon-right">
          <span style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); display: flex; align-items: center;">
            <input type="checkbox" id="showPasswordToggle" style="display: none;">
            <label for="showPasswordToggle" style="cursor: pointer; color: #999; display: flex; align-items: center; z-index: 10;" title="Tampilkan/Sembunyikan Password">
              <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width: 20px; height: 20px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12.008a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
              </svg>
            </label>
          </span>
        </div>
      </div>
      <button type="submit" class="btn-login">
        Masuk Dashboard
      </button>
    </form>
    
    <div class="footer-links">
      <p style="margin-bottom: 10px;">Belum punya akun? <a href="register.php">Buat akun baru</a></p>
      <a href="../index.php">&larr; Kembali ke Website</a>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const passwordInput = document.getElementById('passwordInput');
      const showPasswordToggle = document.getElementById('showPasswordToggle');
      const eyeIcon = document.getElementById('eyeIcon');

      showPasswordToggle.addEventListener('change', function() {
        if (this.checked) {
          passwordInput.type = 'text';
          eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a1.052 1.052 0 0 1 0 .668 10.577 10.577 0 0 1-2.278 4.198m-3.958-3.958a3 3 0 1 1-4.243-4.243m4.242 4.242L9.88 9.88m-2.012-2.012L3.75 3.75m16.5 16.5l-2.012-2.012" />';
        } else {
          passwordInput.type = 'password';
          eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12.008a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />';
        }
      });
    });
  </script>
</body>
</html>