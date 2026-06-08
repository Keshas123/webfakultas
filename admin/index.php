<?php
require_once 'auth.php';      // Cek apakah admin sudah login
require_admin();               // Jika belum, lempar ke login
require_once __DIR__ . '/../config.php'; // Koneksi database

// Membuat wadah (array) untuk menampung jumlah data tiap kategori
$stats = [
    'berita' => 0,
    'kegiatan' => 0,
    'dosen' => 0,
    'staff' => 0,
    'pesan' => 0
];

// --- MENGHITUNG JUMLAH DATA ---
if ($conn) { 
    $tables = ['berita', 'kegiatan', 'dosen', 'staff', 'contact_messages'];
    foreach ($tables as $table) {
        // Memastikan tabelnya ada di database sebelum dihitung agar tidak error
        $table_check_res = $conn->query("SHOW TABLES LIKE '" . $conn->real_escape_string($table) . "'");
        if ($table_check_res && $table_check_res->num_rows > 0) {
            $res = $conn->query("SELECT COUNT(*) as total FROM " . $conn->real_escape_string($table));
            if ($res) {
                $count = $res->fetch_assoc()['total'];
                if ($table === 'contact_messages') $stats['pesan'] = $count;
                else $stats[$table] = $count; // Simpan hasil hitungan ke variabel $stats
            } else {
                error_log("Gagal menghitung data dari tabel '$table': " . $conn->error);
                if ($table === 'contact_messages') $stats['pesan'] = 0;
                else $stats[$table] = 0;
            }
        } else {
            if ($table === 'contact_messages') $stats['pesan'] = 0;
            else $stats[$table] = 0;
        }
    }
}

// --- AMBIL DATA UNTUK GRAFIK ---
$visitor_labels = [];
$visitor_values = [];
$table_check_visitor = $conn->query("SHOW TABLES LIKE 'visitor_stats'");
if ($table_check_visitor && $table_check_visitor->num_rows > 0) {
    $res_visitor = $conn->query("SELECT visit_date, visit_count FROM visitor_stats ORDER BY visit_date DESC LIMIT 7");
    if ($res_visitor) {
        while ($row = $res_visitor->fetch_assoc()) {
            $visitor_labels[] = date('d M', strtotime($row['visit_date']));
            $visitor_values[] = (int)$row['visit_count'];
        }
        // Balik urutan agar dari tanggal terlama ke terbaru
        $visitor_labels = array_reverse($visitor_labels);
        $visitor_values = array_reverse($visitor_values);
    }
}
?>
<!doctype html><html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - FTI</title>
  <style>
    :root {
      /* Bagian ini untuk mengganti warna tema Dashboard */
      --primary: #3b82f6;  /* Biru Utama */
      --bg-krem: #fffff0; /* Background Krem */
      --white: #ffffff;   /* Putih Bersih */
      --emas: #FBBF24;    /* Kuning Emas (Garis atas kartu) */
      --danger: #ef4444;  /* Merah (Tombol Logout/Reset) */
    }
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: var(--bg-krem); margin: 0; color: #333; }
    
    /* Navbar */
    nav { background: var(--primary); color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 100; }
    .nav-brand { display: flex; align-items: center; gap: 12px; font-weight: bold; font-size: 1.2rem; }
    .nav-brand img { height: 40px; width: 40px; border-radius: 50%; border: 2px solid var(--emas); background: white; }
    .nav-user { display: flex; align-items: center; gap: 20px; font-size: 14px; }
    .nav-user a { color: white; text-decoration: none; }
    .nav-user a:hover { color: var(--emas); }
    .btn-logout { background: var(--danger); padding: 7px 15px; border-radius: 5px; font-weight: bold; }

    /* Layout */
    .container { max-width: 1200px; margin: 2.5rem auto; padding: 0 1.5rem; }
    .header-info { margin-bottom: 2rem; }
    .header-info h1 { color: var(--primary); margin: 0 0 5px 0; }
    .header-info p { color: #666; margin: 0; }

    /* Statistics Cards */
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 3rem; }
    .stat-card { background: var(--white); padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top: 4px solid var(--emas); }
    .stat-card h4 { margin: 0; color: #888; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
    .stat-card .count { font-size: 2.5rem; font-weight: bold; color: var(--primary); margin: 10px 0; }

    /* Chart Section */
    .chart-container { background: var(--white); padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 3rem; }
    .chart-header { margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center; }
    .chart-header h3 { margin: 0; color: var(--primary); }

    /* Menu Grid */
    .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; }
    .menu-item { background: var(--white); border-radius: 12px; padding: 1.5rem; text-decoration: none; color: inherit; border-left: 5px solid var(--primary); box-shadow: 0 2px 8px rgba(0,0,0,0.05); transition: transform 0.2s, box-shadow 0.2s; display: flex; flex-direction: column; }
    .menu-item:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
    .menu-icon { font-size: 2.5rem; margin-bottom: 1rem; }
    .menu-item h3 { margin: 0 0 0.5rem 0; font-size: 18px; color: #222; }
    .menu-item p { margin: 0; font-size: 14px; color: #666; line-height: 1.5; }

    .footer-link { text-align: center; margin-top: 4rem; padding-top: 2rem; border-top: 1px solid #ddd; }
    .footer-link a { color: var(--primary); font-weight: bold; text-decoration: none; }
  </style>
</head>
<body>
  <nav>
    <div class="nav-brand">
       <img src="../assets/logo-fti.jpeg" alt="Logo">
       <span>Admin Panel FTI</span>
    </div>
    <div class="nav-user">
      <span>Halo, <strong><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></strong></span>
      <a href="change_password.php">Ubah Password</a>
      <a href="logout.php" class="btn-logout">Logout</a> <!-- Tombol keluar dari sistem -->
    </div>
  </nav>

  <div class="container">
    <div class="header-info">
      <h1>Dashboard Konten</h1>
      <p>Terhubung ke database: <strong>unfari_db</strong></p> <!-- Pengingat nama database -->
    </div>

    <!-- Statistik Real-time dari Database -->
    <div class="stats-grid">
      <div class="stat-card">
        <h4>Berita</h4>
        <div class="count"><?php echo $stats['berita']; ?></div>
      </div>
      <div class="stat-card">
        <h4>Kegiatan</h4>
        <div class="count"><?php echo $stats['kegiatan']; ?></div>
      </div>
      <div class="stat-card">
        <h4>Dosen</h4>
        <div class="count"><?php echo $stats['dosen']; ?></div>
      </div>
      <div class="stat-card">
        <h4>Staff</h4>
        <div class="count"><?php echo $stats['staff']; ?></div>
      </div>
      <div class="stat-card" style="border-top-color: var(--primary);">
        <h4>Pesan Masuk</h4>
        <div class="count"><?php echo $stats['pesan']; ?></div>
      </div>
    </div>

    <div class="menu-grid">
      <?php
      /**
       * PANDUAN MENAMBAH MENU / HALAMAN BARU:
       * Untuk menambah menu baru di dashboard, tambahkan satu baris array di dalam variabel $menus di bawah.
       * Formatnya: ['title' => 'Judul Menu', 'desc' => 'Penjelasan singkat', 'link' => 'nama_file.php', 'icon' => 'Emoji/Ikon']
       * 
       * PANDUAN MENGGANTI IKON:
       * Ikon di sini menggunakan Emoji standar. Anda bisa menyalin emoji apa saja (seperti dari emojipedia.org) 
       * lalu tempelkan pada bagian 'icon'.
       */
      $menus = [
          ['title' => 'Kelola Berita', 'desc' => 'Tambah, edit, atau hapus berita terbaru.', 'link' => 'berita.php', 'icon' => '📰'],
          ['title' => 'Kelola Kegiatan', 'desc' => 'Atur jadwal kegiatan dan acara kampus.', 'link' => 'kegiatan.php', 'icon' => '📅'],
          ['title' => 'Sambutan Dekan', 'desc' => 'Perbarui foto dan pesan sambutan dekan.', 'link' => 'dekan.php', 'icon' => '👤'],
          ['title' => 'Sejarah & Visi Misi', 'desc' => 'Update sejarah, visi, dan misi fakultas.', 'link' => 'sejarah.php', 'icon' => '📜'],
          ['title' => 'Struktur Organisasi', 'desc' => 'Kelola bagan struktur organisasi.', 'link' => 'struktur.php', 'icon' => '🏛️'],
          ['title' => 'Data Dosen', 'desc' => 'Kelola profil dan informasi dosen.', 'link' => 'dosen.php', 'icon' => '👨‍🏫'],
          ['title' => 'Tenaga Kependidikan', 'desc' => 'Kelola data staff dan tenaga kependidikan.', 'link' => 'staff.php', 'icon' => '💼'],
          ['title' => 'Fasilitas Kampus', 'desc' => 'Update informasi fasilitas fakultas.', 'link' => 'fasilitas.php', 'icon' => '🏢'],
          ['title' => 'Program Studi', 'desc' => 'Kelola informasi program studi.', 'link' => 'program.php', 'icon' => '🎓'],
          ['title' => 'Kelola Prestasi', 'desc' => 'Kelola daftar prestasi mahasiswa.', 'link' => 'prestasi.php', 'icon' => '🏆'],
          ['title' => 'Konten Halaman', 'desc' => 'Kelola teks deskriptif di berbagai halaman.', 'link' => 'konten_halaman.php', 'icon' => '✍️'],
          ['title' => 'Karir Alumni', 'desc' => 'Kelola data alumni dan pekerjaan mereka.', 'link' => 'karir_alumni.php', 'icon' => '🎓'],
          ['title' => 'Pesan Masuk', 'desc' => 'Lihat pesan yang dikirim melalui form kontak.', 'link' => 'pesan.php', 'icon' => '📩'],
          ['title' => 'Kelola Slide Show', 'desc' => 'Atur gambar background halaman depan.', 'link' => 'slides.php', 'icon' => '🖼️'],
          ['title' => 'Kelola Galeri', 'desc' => 'Tambah, edit, hapus foto dan video galeri.', 'link' => 'gallery.php', 'icon' => '📸'],
          ['title' => 'Kelola Unduhan', 'desc' => 'Tambah, edit, hapus file dokumen untuk diunduh.', 'link' => 'downloads.php', 'icon' => '📥'],
          ['title' => 'Kelola Kontak', 'desc' => 'Ubah alamat dan email fakultas.', 'link' => 'kontak.php', 'icon' => '📞'],
          // Contoh tambah menu baru: ['title' => 'Menu Baru', 'desc' => 'Deskripsi menu baru.', 'link' => 'file_baru.php', 'icon' => '🚀'],
      ];

      foreach ($menus as $menu) {
        echo '
        <div class="col">
        <a href="' . $menu['link'] . '" class="card menu-item h-100 shadow-sm border-start border-5 border-primary text-decoration-none">
          <div class="card-body d-flex flex-column">
            <div class="menu-icon mb-3">' . $menu['icon'] . '</div>
            <h3 class="h5 card-title text-dark">' . $menu['title'] . '</h3>
            <p class="card-text text-muted small">' . $menu['desc'] . '</p>
          </div>
        </a>';
        echo '</div>';
      }
      ?>
    </div>
    
    <div class="text-center mt-5 pt-4 border-top border-light footer-link">
        <a href="../index.php" target="_blank" class="text-primary fw-bold text-decoration-none">
            Lihat Website Utama &rarr;
        </a>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>