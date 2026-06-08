<?php
require_once __DIR__ . '/config.php';

$options = [];
if (isset($conn) && !$conn->connect_error) {
    $res = $conn->query("SELECT option_name, option_value FROM site_options");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $options[$row['option_name']] = $row['option_value'];
        }
    }
}

$dosen_preview = [];
$staff_preview = [];
$fasilitas_preview = [];

if (isset($conn) && !$conn->connect_error) {
    // Dosen
    $res_dosen = $conn->query('SELECT name, photo FROM dosen ORDER BY id DESC LIMIT 10');
    if ($res_dosen) $dosen_preview = $res_dosen->fetch_all(MYSQLI_ASSOC);

    // Staff
    $res_staff = $conn->query('SELECT name, photo FROM staff ORDER BY id DESC LIMIT 10');
    if ($res_staff) $staff_preview = $res_staff->fetch_all(MYSQLI_ASSOC);

    // Fasilitas
    $res_fasilitas = $conn->query('SELECT name, image FROM fasilitas ORDER BY id DESC LIMIT 10');
    if ($res_fasilitas) $fasilitas_preview = $res_fasilitas->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sumber Daya - Fakultas Teknologi Informasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              hijautua: "#3b82f6",
              krem: "#fffff0",
              birulogo: "#3b82f6",
              emas: "#FBBF24",
            },
          },
        },
      };
    </script>
    <style>
      /* Hide scrollbar for Chrome, Safari and Opera */
      .scrollbar-hide::-webkit-scrollbar {
        display: none;
      }
      /* Hide scrollbar for IE, Edge and Firefox */
      .scrollbar-hide {
        -ms-overflow-style: none; /* IE and Edge */
        scrollbar-width: none; /* Firefox */
      }
    </style>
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
        <h1 class="text-3xl md:text-4xl font-bold mb-8 text-[#fffff0]">Sumber Daya</h1>
        <div class="bg-[#dbeafe] rounded-lg shadow-lg p-8 relative overflow-hidden"> 
          <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
          <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
          <div class="relative z-10">
            <h2 class="text-2xl font-bold mb-4 text-hijautua">Fasilitas & SDM</h2>
            <p class="text-gray-600 mb-6"><?php echo htmlspecialchars($options['sumberdaya_header_desc'] ?? 'Deskripsi belum tersedia.'); ?></p>
          </div>
        </div>
      </div>
    </div>

    <!-- Content Section -->
    <div class="container mx-auto px-4 py-16">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Dosen Card -->
        <div class="bg-[#dbeafe] rounded-lg shadow-lg p-6 flex flex-col h-full border-t-4 border-hijautua relative overflow-hidden"> 
          <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
          <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
          <div class="relative z-10 flex flex-col h-full w-full">
          <div class="text-center mb-4">
            <h3 class="text-2xl font-bold text-[#3b82f6]">Dosen</h3>
            <p class="text-gray-600 text-sm">Tenaga pengajar profesional kami.</p>
          </div>
          <div class="flex-grow flex items-center min-h-[120px]">
            <div class="flex overflow-x-auto space-x-4 py-2 w-full scrollbar-hide">
              <?php if (empty($dosen_preview)): ?>
                <p class="text-sm text-gray-500 w-full text-center">Belum ada data dosen.</p>
              <?php else: ?>
                <?php foreach ($dosen_preview as $d): ?>
                  <div class="flex-shrink-0 w-24 text-center">
                    <div class="w-20 h-20 mx-auto rounded-full overflow-hidden border-2 border-white bg-krem shadow-md">
                      <?php if (!empty($d['photo'])): ?>
                        <img src="<?php echo htmlspecialchars($d['photo']); ?>" alt="<?php echo htmlspecialchars($d['name']); ?>" class="w-full h-full object-cover">
                      <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-3xl text-gray-400">👤</div>
                      <?php endif; ?>
                    </div>
                    <p class="text-xs mt-2 font-medium text-gray-700 truncate"><?php echo htmlspecialchars($d['name']); ?></p>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
          <div class="mt-4 text-center">
            <a href="dosen.php" class="text-hijautua font-semibold hover:text-emas transition duration-300 text-sm">Lihat Semua Dosen &rarr;</a>
          </div>
          </div>
        </div>

        <!-- Staff Card -->
        <div class="bg-[#dbeafe] rounded-lg shadow-lg p-6 flex flex-col h-full border-t-4 border-emas relative overflow-hidden"> 
          <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
          <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
          <div class="relative z-10 flex flex-col h-full w-full">
          <div class="text-center mb-4">
            <h3 class="text-2xl font-bold text-[#3b82f6]">Tenaga Kependidikan</h3>
            <p class="text-gray-600 text-sm">Staf administrasi dan teknisi.</p>
          </div>
          <div class="flex-grow flex items-center min-h-[120px]">
            <div class="flex overflow-x-auto space-x-4 py-2 w-full scrollbar-hide">
              <?php if (empty($staff_preview)): ?>
                  <p class="text-sm text-gray-500 w-full text-center">Belum ada data staff.</p>
              <?php else: ?>
                <?php foreach ($staff_preview as $s): ?>
                  <div class="flex-shrink-0 w-24 text-center">
                    <div class="w-20 h-20 mx-auto rounded-full overflow-hidden border-2 border-white bg-krem shadow-md">
                      <?php if (!empty($s['photo'])): ?>
                        <img src="<?php echo htmlspecialchars($s['photo']); ?>" alt="<?php echo htmlspecialchars($s['name']); ?>" class="w-full h-full object-cover">
                      <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-3xl text-gray-400">👤</div>
                      <?php endif; ?>
                    </div>
                    <p class="text-xs mt-2 font-medium text-gray-700 truncate"><?php echo htmlspecialchars($s['name']); ?></p>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
          <div class="mt-4 text-center">
            <a href="staff.php" class="text-hijautua font-semibold hover:text-emas transition duration-300 text-sm">Lihat Semua Staff &rarr;</a>
          </div>
          </div>
        </div>

        <!-- Fasilitas Card -->
        <div class="bg-[#dbeafe] rounded-lg shadow-lg p-6 flex flex-col h-full border-t-4 border-hijautua relative overflow-hidden"> 
          <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
          <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
          <div class="relative z-10 flex flex-col h-full w-full">
          <div class="text-center mb-4">
            <h3 class="text-2xl font-bold text-[#3b82f6]">Fasilitas</h3>
            <p class="text-gray-600 text-sm">Sarana penunjang akademik.</p>
          </div>
          <div class="flex-grow flex items-center min-h-[120px]">
            <div class="flex overflow-x-auto space-x-4 py-2 w-full scrollbar-hide">
              <?php if (empty($fasilitas_preview)): ?>
                  <p class="text-sm text-gray-500 w-full text-center">Belum ada data fasilitas.</p>
              <?php else: ?>
                <?php foreach ($fasilitas_preview as $f): ?>
                  <div class="flex-shrink-0 w-24 text-center">
                    <div class="w-20 h-20 mx-auto rounded-lg overflow-hidden border-2 border-white bg-krem shadow-md">
                      <?php if (!empty($f['image'])): ?>
                        <img src="<?php echo htmlspecialchars($f['image']); ?>" alt="<?php echo htmlspecialchars($f['name']); ?>" class="w-full h-full object-cover">
                      <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-3xl text-gray-400">🏢</div>
                      <?php endif; ?>
                    </div>
                    <p class="text-xs mt-2 font-medium text-gray-700 truncate"><?php echo htmlspecialchars($f['name']); ?></p>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
          <div class="mt-4 text-center">
            <a href="fasilitas.php" class="text-hijautua font-semibold hover:text-emas transition duration-300 text-sm">Lihat Semua Fasilitas &rarr;</a>
          </div>
          </div>
        </div>

      </div>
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