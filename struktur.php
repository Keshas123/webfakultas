<?php
require_once __DIR__ . '/config.php';

$dekan = null;
$kaprodis = [];
$struktur_data = [];
$pimpinan_desc = '';

if (isset($conn) && !$conn->connect_error) {
    // 1. Ambil Data Dekan
    $res_dekan = $conn->query('SELECT * FROM dekan LIMIT 1');
    if ($res_dekan) $dekan = $res_dekan->fetch_assoc();

    // 2. Ambil Data Kaprodi (Dosen dengan jabatan mengandung 'Kaprodi' atau 'Ketua')
    $res_kaprodi = $conn->query("SELECT * FROM dosen WHERE title LIKE '%Kaprodi%' OR title LIKE '%Ketua Program Studi%' ORDER BY name ASC");
    if ($res_kaprodi) $kaprodis = $res_kaprodi->fetch_all(MYSQLI_ASSOC);

    // 3. Ambil Data Struktur Organisasi (Bagan/Gambar)
    $res_struktur = $conn->query('SELECT * FROM struktur ORDER BY id DESC');
    if ($res_struktur) $struktur_data = $res_struktur->fetch_all(MYSQLI_ASSOC);

    // 4. Ambil Deskripsi Pimpinan
    $res_desc = $conn->query("SELECT option_value FROM site_options WHERE option_name = 'pimpinan_description'");
    $pimpinan_desc = '';
    if ($res_desc) {
        $row_desc = $res_desc->fetch_assoc();
        $pimpinan_desc = $row_desc['option_value'] ?? '';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Struktur Organisasi - Fakultas Teknologi Informasi</title>
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { hijautua: "#3b82f6", krem: "#fffff0", emas: "#FBBF24" } } } };
  </script>
  <style>
    body { font-family: 'Poppins', sans-serif; }
    
    /* Custom Navbar Styling */
    .custom-navbar {
        background-color: #3b82f6; /* hijautua */
        padding: 0.5rem 0; /* Tinggi lebih proporsional */
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 15px rgba(0,0,0,0.1); /* Shadow tipis modern */
    }
    
    /* Logo & Brand Alignment */
    .navbar-brand-custom {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0;
    }
    .brand-text-custom { line-height: 1.2; }
    .brand-text-custom span { font-size: 1rem; letter-spacing: 0.3px; }
    .brand-text-custom small { font-size: 0.75rem; display: block; }

    /* Nav Link Spacing & Hover */
    .nav-link-custom {
        color: rgba(255, 255, 240, 0.9); /* Krem transparan */
        font-weight: 500;
        font-size: 0.88rem;
        padding: 0.5rem 0.8rem; /* Jarak antar menu lebih rapi */
        transition: all 0.25s ease;
        position: relative;
        display: flex; /* For dropdown arrow alignment */
        align-items: center;
    }
    
    .nav-link-custom:hover, .nav-link-custom.active {
        color: #fbbf24; /* Warna emas */
    }

    /* Hover Underline Effect */
    .nav-link-custom::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: 2px;
        left: 50%;
        background-color: #fbbf24;
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }
    .nav-link-custom:hover::after, .nav-link-custom.active::after { width: 60%; }

    /* Dropdown Modern & Smooth (Tailwind based) */
    .dropdown-menu-custom {
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        border-top: 3px solid #fbbf24;
        border-radius: 8px;
        margin-top: 10px;
        padding: 0.5rem 0;
        animation: navSlideIn 0.3s ease-out;
        background-color: #3b82f6; /* hijautua */
    }
    .dropdown-item-custom {
        padding: 0.7rem 1.5rem;
        font-size: 0.85rem;
        font-weight: 400;
        color: #fffff0; /* krem */
        transition: all 0.2s ease;
        display: block;
    }
    .dropdown-item-custom:hover {
        background-color: rgba(255, 255, 240, 0.1); /* krem sedikit transparan */
        color: #fbbf24;
        padding-left: 1.8rem;
    }

    /* Mobile Toggler */
    .navbar-toggler-icon-custom { 
        filter: brightness(0) invert(1); /* Ikon putih bersih */
    }

    /* Animation for dropdown */
    @keyframes navSlideIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body class="bg-[#fffff0]">
   <!-- Navbar -->
   <nav class="sticky top-0 bg-hijautua text-krem shadow-lg z-50">
     <div class="container mx-auto px-4">
       <div class="flex justify-between items-center h-16">
         <div class="flex items-center space-x-3">
           <img
             src="assets/logo-fti.jpeg"
             alt="Logo Fakultas Teknologi Informasi"
             class="h-10 w-10 rounded-full border-2 border-emas bg-krem"
           />
           <div class="flex flex-col"> 
             <a href="index.php" class="text-lg md:text-xl font-bold text-white leading-none">Fakultas Teknologi Informasi</a>
             <span class="text-sm text-white">Universitas Al-Ghifari</span> 
           </div>
         </div>
         <div class="hidden md:flex space-x-8"> 
           <a href="index.php" class="hover:text-emas transition duration-300">Beranda</a>
           <div class="relative group">
             <button class="hover:text-emas transition duration-300 flex items-center focus:outline-none">
               Tentang Kami
               <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
             </button>
             <div class="absolute left-0 top-full w-72 bg-hijautua rounded-md shadow-lg hidden group-hover:block z-50">
               <a href="tentang.php" class="block px-4 py-2 text-sm text-krem hover:text-emas transition duration-300">Sejarah dan Visi&Misi</a>
               <a href="struktur.php" class="block px-4 py-2 text-sm text-krem hover:text-emas transition duration-300">Pimpinan Fakultas dan Struktur Organisasi</a>
               <a href="sumberdaya.php" class="block px-4 py-2 text-sm text-krem hover:text-emas transition duration-300">Sumber Daya</a>
             </div>
           </div>
           <div class="relative group">
             <button id="btn-program-desktop" class="hover:text-emas transition duration-300 flex items-center focus:outline-none">
               Program Studi
               <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
             </button>
             <div class="absolute left-0 top-full w-72 bg-hijautua rounded-md shadow-lg hidden group-hover:block z-50">
               <a href="sistem-informasi.php" class="block px-4 py-2 text-sm text-krem hover:text-emas transition duration-300">Sistem Informasi</a>
               <a href="teknik-informatika.php" class="block px-4 py-2 text-sm text-krem hover:text-emas transition duration-300">Teknik Informatika</a>
             </div>
           </div>
           <a href="informasi.php" class="hover:text-emas transition duration-300">Informasi</a>
           <a href="karir.php" class="hover:text-emas transition duration-300">Karir Alumni</a>
           <a href="downloads.php" class="hover:text-emas transition duration-300">Unduhan</a>
           <a href="gallery.php" class="hover:text-emas transition duration-300">Galeri</a>
           <a href="prestasi.php" class="hover:text-emas transition duration-300">Prestasi</a>
           <a href="kontak.php" class="hover:text-emas transition duration-300">Kontak</a>
         </div>
         <div class="md:hidden">
           <button id="mobile-menu-button" class="text-krem hover:text-emas focus:outline-none">
             <svg class="h-6 w-6 text-[#f3e9d2]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
             </svg>
           </button>
         </div>
       </div>
       <!-- Mobile Menu -->
       <div id="mobile-menu" class="md:hidden hidden flex-col space-y-2 mt-2 bg-hijautua rounded-lg shadow-lg p-4">
         <a href="index.php" class="block hover:text-emas transition duration-300">Beranda</a>
         <div class="space-y-1">
           <button class="w-full text-left block hover:text-emas transition duration-300 flex justify-between items-center" onclick="document.getElementById('mobile-submenu-tentang').classList.toggle('hidden')">
             Tentang Kami
             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
           </button>
           <div id="mobile-submenu-tentang" class="hidden pl-4 space-y-2">
             <a href="tentang.php" class="block text-sm hover:text-emas transition duration-300">Sejarah dan Visi&Misi</a>
             <a href="struktur.php" class="block text-sm hover:text-emas transition duration-300">Pimpinan Fakultas dan Struktur Organisasi</a>
             <a href="sumberdaya.php" class="block text-sm hover:text-emas transition duration-300">Sumber Daya</a>
           </div>
         </div>
         <div class="space-y-1">
           <button class="w-full text-left block hover:text-emas transition duration-300 flex justify-between items-center" onclick="document.getElementById('mobile-submenu-program').classList.toggle('hidden')">
             Program Studi
             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
           </button>
           <div id="mobile-submenu-program" class="hidden pl-4 space-y-2">
             <a href="sistem-informasi.php" class="block text-sm hover:text-emas transition duration-300">Sistem Informasi</a>
             <a href="teknik-informatika.php" class="block text-sm hover:text-emas transition duration-300">Teknik Informatika</a>
           </div>
         </div>
         <a href="informasi.php" class="block hover:text-emas transition duration-300">Informasi</a>
         <a href="karir.php" class="block hover:text-emas transition duration-300">Karir Alumni</a>
         <a href="downloads.php" class="block hover:text-emas transition duration-300">Unduhan</a>
         <a href="gallery.php" class="block hover:text-emas transition duration-300">Galeri</a>
         <a href="prestasi.php" class="block hover:text-emas transition duration-300">Prestasi</a>
         <a href="kontak.php" class="block hover:text-emas transition duration-300">Kontak</a>
       </div>
     </div>
   </nav>

    <!-- Header Section -->
    <div class="bg-hijautua text-krem py-16">
      <div class="container mx-auto px-4 text-center">
        <h1 class="text-3xl md:text-4xl font-bold mb-8 text-[#fffff0]">Struktur Organisasi</h1>
        <div class="bg-[#dbeafe] rounded-lg shadow-lg p-8 relative overflow-hidden"> 
          <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
          <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
          <div class="relative z-10">
            <h2 class="text-2xl font-bold mb-4 text-hijautua">Pimpinan Fakultas</h2>
            <p class="text-gray-600 mb-6 text-base">
              <?php echo !empty($pimpinan_desc) ? htmlspecialchars($pimpinan_desc) : '<span class="italic text-gray-500">Deskripsi pimpinan belum tersedia.</span>'; ?>
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Content Section -->
    <div class="container mx-auto px-4 py-16">
      
      <!-- 1. Bagian Pimpinan Fakultas -->
      <div class="mb-16">
        <h2 class="text-3xl font-bold text-center mb-10 text-[#3b82f6]">Jajaran Pimpinan</h2>
        
        <!-- Grid Pimpinan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 justify-items-center">
          <?php if (!$dekan && empty($kaprodis)): ?>
            <div class="col-span-1 md:col-span-3 text-center py-8 bg-gray-50 rounded-lg w-full">
              <p class="text-gray-500">Data jajaran pimpinan belum tersedia.</p>
            </div>
          <?php else: ?>
            <!-- Kartu Dekan -->
            <?php if ($dekan): ?>
            <div class="bg-[#dbeafe] rounded-lg shadow-lg p-6 text-center w-full max-w-sm transform hover:scale-105 transition duration-300 border-t-4 border-hijautua relative overflow-hidden"> 
              <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
              <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
              <div class="relative z-10">
              <div class="w-32 h-32 mx-auto mb-4 rounded-full border-4 border-white overflow-hidden shadow-md">
                <?php if (!empty($dekan['photo'])): ?>
                  <img src="<?php echo htmlspecialchars($dekan['photo']); ?>" alt="<?php echo htmlspecialchars($dekan['name']); ?>" class="w-full h-full object-cover">
                <?php else: ?>
                  <div class="w-full h-full bg-gray-300 flex items-center justify-center text-4xl">👤</div>
                <?php endif; ?>
              </div>
              <h3 class="text-xl font-bold text-[#3b82f6] mb-1"><?php echo htmlspecialchars($dekan['name']); ?></h3>
              <p class="text-gray-600 font-medium"><?php echo htmlspecialchars($dekan['title']); ?></p>
              </div>
            </div>
            <?php endif; ?>

            <!-- Kartu Kaprodi (Looping dari database) -->
            <?php foreach ($kaprodis as $k): ?>
            <div class="bg-[#dbeafe] rounded-lg shadow-lg p-6 text-center w-full max-w-sm transform hover:scale-105 transition duration-300 border-t-4 border-emas relative overflow-hidden"> 
              <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
              <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
              <div class="relative z-10">
              <div class="w-32 h-32 mx-auto mb-4 rounded-full border-4 border-white overflow-hidden shadow-md">
                <?php if (!empty($k['photo'])): ?>
                  <img src="<?php echo htmlspecialchars($k['photo']); ?>" alt="<?php echo htmlspecialchars($k['name']); ?>" class="w-full h-full object-cover">
                <?php else: ?>
                  <div class="w-full h-full bg-gray-300 flex items-center justify-center text-4xl">👤</div>
                <?php endif; ?>
              </div>
              <h3 class="text-xl font-bold text-[#3b82f6] mb-1"><?php echo htmlspecialchars($k['name']); ?></h3>
              <p class="text-gray-600 font-medium"><?php echo htmlspecialchars($k['title']); ?></p>
              </div>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- 2. Bagian Struktur Organisasi (Memanjang) -->
      <h2 class="text-3xl font-bold text-center mb-10 text-[#3b82f6]">Bagan Struktur Organisasi</h2>
      <?php if (!empty($struktur_data)): ?>
        <?php foreach($struktur_data as $r): ?>
          <div class="w-full bg-[#dbeafe] rounded-xl shadow-lg p-8 mb-8 overflow-hidden relative"> 
            <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
            <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
            <div class="relative z-10">
            <h2 class="text-2xl font-bold mb-4 text-[#3b82f6]"><?php echo htmlspecialchars($r['title']); ?></h2>
            
            <?php if (!empty($r['image'])): ?>
              <div class="mb-6 flex justify-center bg-white rounded-lg p-4 shadow-inner">
                <!-- Gambar dibuat responsif dan memanjang -->
                <img src="<?php echo htmlspecialchars($r['image']); ?>" alt="<?php echo htmlspecialchars($r['title']); ?>" class="w-full h-auto object-contain max-h-[600px]">
              </div>
            <?php endif; ?>

            <div class="prose max-w-none text-gray-700 whitespace-pre-wrap leading-relaxed">
              <?php echo nl2br(htmlspecialchars($r['content'])); ?>
            </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="w-full bg-[#dbeafe] rounded-xl shadow-lg p-8 mb-8 text-center relative overflow-hidden"> 
          <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
          <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
          <div class="relative z-10">
            <p class="text-gray-500">Belum ada bagan struktur organisasi yang diupload.</p>
          </div>
        </div>
      <?php endif; ?>

    </div>

    <!-- Footer -->
    <footer class="bg-hijautua text-krem py-8">
      <div class="container mx-auto px-4">
        <div class="text-center">
          <p class="text-[#fffff0]">&copy; 2025 Fakultas Teknologi Informasi Universitas Al-Ghifari. All rights reserved.</p>
        </div>
      </div>
    </footer>

    <script>
      // Mobile menu toggle
      const mobileMenuButton = document.getElementById("mobile-menu-button");
      const mobileMenu = document.getElementById("mobile-menu");
      if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener("click", () => {
          mobileMenu.classList.toggle("hidden");
        });
      }

      // Mobile submenu toggles
      document.querySelectorAll('#mobile-menu button[onclick*="mobile-submenu"]').forEach(button => {
          button.addEventListener('click', function() {
              const targetId = this.getAttribute('onclick').match(/'([^']+)'/)[1];
              document.getElementById(targetId).classList.toggle('hidden');
          });
      });

      // Active Navbar Logic
      document.addEventListener('DOMContentLoaded', function () {
        const currentPage = window.location.pathname.split('/').pop() || 'index.php';
        
        const navLinks = document.querySelectorAll('#desktop-nav .nav-link-custom, #mobile-menu .nav-link-custom');
        const dropdownItems = document.querySelectorAll('.dropdown-item-custom');

        navLinks.forEach(link => {
          const linkPage = link.getAttribute('href');
          if (linkPage === currentPage) {
            link.classList.add('active', 'text-emas');
            link.classList.remove('hover:text-emas');
          }
        });

        dropdownItems.forEach(item => {
            const itemPage = item.getAttribute('href');
            if (itemPage === currentPage) {
                item.classList.add('active', 'text-emas');
                item.classList.remove('hover:text-emas');
                // Highlight parent dropdown toggle
                const parentGroup = item.closest('.group');
                if (parentGroup) {
                    const toggleButton = parentGroup.querySelector('.nav-link-custom');
                    if (toggleButton) {
                        toggleButton.classList.add('active', 'text-emas');
                        toggleButton.classList.remove('hover:text-emas');
                    }
                }
            }
        });
      });
    </script>
    <script>
    </script>
</body>
</html>