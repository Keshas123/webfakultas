<?php
require_once __DIR__ . '/config.php';
$sejarah = null;
if (isset($conn) && !$conn->connect_error) {
    $res = $conn->query("SELECT * FROM sejarah LIMIT 1");
    if ($res) $sejarah = $res->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tentang Kami - Fakultas Teknologi Informasi</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: { // Edit kode HEX di bawah untuk ganti warna tema
              hijautua: "#3b82f6", // Warna utama
              krem: "#fffff0",     // Warna teks terang
              birulogo: "#3b82f6",
              emas: "#FBBF24",     // Warna aksen
            }, 
          },
        },
      };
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

      /* Hide scrollbar for Chrome, Safari and Opera */
      .scrollbar-hide {
          -ms-overflow-style: none; /* IE and Edge */
          scrollbar-width: none; /* Firefox */
      }
      .scrollbar-hide::-webkit-scrollbar {
          display: none;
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
          <h1 class="text-3xl md:text-4xl font-bold mb-8 text-[#fffff0]">Sejarah</h1> <!-- Judul Responsif -->
          <div class="bg-[#dbeafe] rounded-lg shadow-lg p-8 relative overflow-hidden"> 
            <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
            <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
            <div class="relative z-10">
            <?php if ($sejarah && !empty($sejarah['image'])): ?>
                <img src="<?php echo htmlspecialchars($sejarah['image']); ?>" alt="Ilustrasi Sejarah" class="h-32 w-auto mx-auto mb-6 rounded-lg shadow-md object-contain bg-white p-2">
            <?php else: ?>
                <img src="assets/logo-fti.jpeg" alt="Logo FTI" class="h-24 w-24 mx-auto mb-6 rounded-lg shadow-md">
            <?php endif; ?>
            <h2 class="text-2xl font-bold mb-4 text-hijautua">Fakultas Teknologi Informasi</h2>
          <p class="text-gray-600 mb-6">
            <?php echo ($sejarah && !empty($sejarah['description'])) ? nl2br(htmlspecialchars($sejarah['description'])) : '<span class="italic text-gray-500">Data sejarah belum tersedia.</span>'; ?>
          </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Content Section -->
          <div class="container mx-auto px-4 py-16">
        <div class="max-w-3xl mx-auto">
          <div class="bg-[#dbeafe] rounded-lg shadow-lg p-8 mb-8 relative overflow-hidden"> 
            <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
          <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
          <div class="relative z-10">
          <h2 class="text-2xl font-bold mb-4 text-[#3b82f6]">Visi Fakultas Teknologi Informasi</h2>
          <p class="text-gray-600 mb-6">
            <?php echo ($sejarah && !empty($sejarah['visi'])) ? nl2br(htmlspecialchars($sejarah['visi'])) : '<span class="italic text-gray-500">Visi belum tersedia.</span>'; ?>
          </p>

          <h2 class="text-2xl font-bold mb-4 text-[#3b82f6]">Misi</h2>
          <ul class="list-disc list-inside text-gray-600 mb-6 space-y-2">
            <?php 
            if ($sejarah && !empty($sejarah['misi'])) {
                // Memecah misi berdasarkan baris baru dan menampilkannya sebagai list item
                $misi_items = explode("\n", $sejarah['misi']);
                foreach ($misi_items as $item) {
                    if (trim($item) !== '') {
                        echo '<li>' . htmlspecialchars(trim($item)) . '</li>';
                    }
                }
            } else {
                echo '<li class="list-none italic text-gray-500">Misi belum tersedia.</li>';
            }
            ?>
          </ul>

          </div>
  
              
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="bg-hijautua text-krem py-8"> <!-- Warna Footer -->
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