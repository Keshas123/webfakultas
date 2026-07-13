<?php
// Memanggil file konfigurasi database
require_once __DIR__ . '/config.php';

// Mengambil semua item galeri dari database
$gallery_items = [];
if (isset($conn) && !$conn->connect_error) {
    $res = $conn->query("SELECT * FROM gallery_items WHERE type = 'photo' ORDER BY created_at DESC");
    if ($res) $gallery_items = $res->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Galeri Foto & Video - Fakultas Teknologi Informasi</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              hijautua: "#3b82f6",
              krem: "#fffff0",
              emas: "#FBBF24",
            },
          },
        },
      };
    </script>
    <style>
      body { font-family: 'Poppins', sans-serif; }
    </style>
    <style>
      /* Gaya untuk modal */
      .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.75);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1000;
      }
      .modal-content {
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        max-width: 90%;
        max-height: 90%;
        overflow: auto;
        position: relative;
      }
      .modal-close {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 24px;
        cursor: pointer;
        color: #333;
      }
      .modal-media {
        max-width: 100%;
        max-height: 70vh; /* Batasi tinggi media agar tidak terlalu besar */
        display: block;
        margin: 0 auto;
      }
    </style>
  </head>
  <body class="bg-[#fffff0]">

    <!-- BB Nav consistency + fade transition (fade saja, cepat) -->
    <style>
      #bb-page-overlay{pointer-events:none;position:fixed;inset:0;z-index:9999;background:rgba(59,130,246,0.25);opacity:0;transition:opacity .14s ease;}
      #bb-page-overlay.bb-show{opacity:1;}
      nav a, nav button{font-size:0.95rem;line-height:1.25rem;padding-top:0.5rem;padding-bottom:0.5rem;}
      nav a:hover{color:#fbbf24;}
    </style>
    <div id="bb-page-overlay"></div>
    <script>
      (function(){
        function shouldIntercept(el){
          if(!el||!el.closest)return false;
          if(!el.closest('nav'))return false;
          if(el.tagName==='BUTTON')return false;
          const href=el.getAttribute('href')||'';
          return !!href && !href.startsWith('#') && !href.startsWith('javascript:');
        }
        document.addEventListener('click',function(e){
          const a=e.target&&e.target.closest?e.target.closest('a'):null;
          if(!shouldIntercept(a))return;
          e.preventDefault();
          document.getElementById('bb-page-overlay').classList.add('bb-show');
          const href=a.getAttribute('href');
          setTimeout(function(){window.location.href=href;},140);
        },true);
      })();
    </script>

    <!-- Navbar -->
    <nav class="sticky top-0 bg-hijautua text-krem shadow-lg z-50">
      <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center space-x-3">
            <img src="assets/logo-fti.jpeg" alt="Logo" class="h-10 w-10 rounded-full border-2 border-emas bg-krem" />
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
                <a href="tentang.php" class="block px-4 py-2 text-sm text-krem hover:text-emas transition duration-300">Sejarah dan Visi Misi</a>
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
            <a href="gallery.php" class="hover:text-emas transition duration-300 font-bold text-emas">Galeri</a> <!-- Menandai Galeri sebagai halaman aktif -->
            <a href="prestasi.php" class="hover:text-emas transition duration-300">Prestasi</a>
            <a href="kontak.php" class="hover:text-emas transition duration-300">Kontak</a>
          </div>
          <!-- Mobile Menu Button -->
          <div class="md:hidden">
            <button id="mobile-menu-button" class="text-krem hover:text-emas focus:outline-none">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
            </button>
          </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="md:hidden hidden flex-col space-y-2 mt-2 bg-hijautua rounded-lg shadow-lg p-4 z-50">
          <a href="index.php" class="block hover:text-emas transition duration-300">Beranda</a>
          <div class="space-y-1">
            <button class="w-full text-left block hover:text-emas transition duration-300 flex justify-between items-center" onclick="document.getElementById('mobile-submenu-tentang').classList.toggle('hidden')">
              Tentang Kami
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div id="mobile-submenu-tentang" class="hidden pl-4 space-y-2">
              <a href="tentang.php" class="block text-sm text-krem hover:text-emas transition duration-300">Sejarah dan Visi Misi</a>
              <a href="struktur.php" class="block text-sm text-krem hover:text-emas transition duration-300">Pimpinan Fakultas dan Struktur Organisasi</a>
              <a href="sumberdaya.php" class="block text-sm text-krem hover:text-emas transition duration-300">Sumber Daya</a>
            </div>
          </div>
          <div class="space-y-1">
            <button class="w-full text-left block hover:text-emas transition duration-300 flex justify-between items-center" onclick="document.getElementById('mobile-submenu-program').classList.toggle('hidden')">
              Program Studi
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            <div id="mobile-submenu-program" class="hidden pl-4 space-y-2">
              <a href="sistem-informasi.php" class="block text-sm text-krem hover:text-emas transition duration-300">Sistem Informasi</a>
              <a href="teknik-informatika.php" class="block text-sm text-krem hover:text-emas transition duration-300">Teknik Informatika</a>
            </div>
          </div>
          <a href="informasi.php" class="block hover:text-emas transition duration-300">Informasi</a>
          <a href="karir.php" class="block hover:text-emas transition duration-300">Karir Alumni</a>
          <a href="downloads.php" class="block hover:text-emas transition duration-300">Unduhan</a>
          <a href="prestasi.php" class="block hover:text-emas transition duration-300">Prestasi</a>
          <a href="gallery.php" class="block hover:text-emas transition duration-300 font-bold text-emas">Galeri</a> <!-- Menandai Galeri sebagai halaman aktif -->
          <a href="kontak.php" class="block hover:text-emas transition duration-300">Kontak</a>
        </div>
      </div>
    </nav>

    <!-- Header Section -->
    <div class="bg-hijautua text-krem py-16">
      <div class="container mx-auto px-4 text-center">
        <h1 class="text-3xl md:text-4xl font-bold mb-8 text-[#fffff0]">Galeri Foto</h1>
        <p class="text-lg text-white">Jelajahi momen-momen terbaik dan kegiatan kami.</p>
      </div>
    </div>

    <!-- Gallery Content Section -->
    <div class="container mx-auto px-4 py-16">
      <?php if (empty($gallery_items)): ?>
        <div class="text-center py-12 bg-[#dbeafe] rounded-lg shadow-lg">
            <p class="text-gray-600 text-lg">Belum ada item di galeri.</p>
        </div>
      <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
          <?php foreach($gallery_items as $item): ?>
            <div class="bg-white rounded-lg shadow-lg overflow-hidden cursor-pointer hover:shadow-xl transition duration-300"
                 onclick='openModal(<?php echo json_encode($item); ?>)'>
                <div class="relative w-full h-48 bg-gray-200 flex items-center justify-center">
                    <?php if (!empty($item['file_path'])): ?>
                        <img src="<?php echo htmlspecialchars($item['file_path']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <span class="text-4xl text-gray-400">📸</span>
                    <?php endif; ?>
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-bold text-[#3b82f6] mb-1"><?php echo htmlspecialchars($item['title']); ?></h3>
                    <p class="text-gray-600 text-sm line-clamp-2"><?php echo htmlspecialchars($item['description']); ?></p>
                </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Modal untuk menampilkan detail foto/video -->
    <div id="galleryModal" class="modal-overlay hidden">
      <div class="modal-content">
        <span class="modal-close" onclick="closeModal()">&times;</span>
        <h3 id="modalTitle" class="text-xl font-bold mb-4 text-[#3b82f6]"></h3>
        <div id="modalMediaContainer" class="mb-4 text-center">
          <!-- Media (img atau iframe) akan dimuat di sini -->
        </div>
        <p id="modalDescription" class="text-gray-700 text-sm"></p>
      </div>
    </div>

    <!-- Footer -->
    <footer class="bg-hijautua text-krem py-8">
      <div class="container mx-auto px-4">
        <div class="text-center">
          <p class="text-[#fffff0]">&copy; <?php echo date('Y'); ?> Fakultas Teknologi Informasi Universitas Al-Ghifari. All rights reserved.</p>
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

      // Modal Logic
      function openModal(item) {
        console.log('openModal (Galeri) called with item:', item); // Debugging: Cek apakah fungsi ini dipanggil
        document.getElementById('modalTitle').textContent = item.title;
        document.getElementById('modalDescription').textContent = item.description;
        const mediaContainer = document.getElementById('modalMediaContainer');
        mediaContainer.innerHTML = ''; // Bersihkan konten sebelumnya

        const img = document.createElement('img');
        img.src = item.file_path;
        img.alt = item.title;
        img.classList.add('modal-media');
        mediaContainer.appendChild(img);

        document.getElementById('galleryModal').classList.remove('hidden');
      }

      function closeModal() {
        document.getElementById('galleryModal').classList.add('hidden');
        // Hentikan pemutaran video saat modal ditutup
        document.getElementById('modalMediaContainer').innerHTML = '';
      }
    </script>
  </body>
</html>