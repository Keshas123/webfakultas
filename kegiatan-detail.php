<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$kegiatan = null;

// Menentukan tombol "kembali" berdasarkan asal halaman (tanpa mengubah perilaku default dari Beranda)
$from = isset($_GET['from']) ? $_GET['from'] : '';

if ($from === 'informasi') {
    $back_url = 'informasi.php';
    $back_label = 'Kembali ke Informasi';
} elseif ($from === 'kegiatan') {
    $back_url = 'kegiatan.php';
    $back_label = 'Kembali ke Kegiatan Terbaru';
} else {
    $back_url = 'index.php#berita-kegiatan';
    $back_label = 'Kembali ke Beranda';
}

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM kegiatan WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $kegiatan = $result->fetch_assoc();
        // Update views counter
        $conn->query("UPDATE kegiatan SET views = views + 1 WHERE id = $id");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $kegiatan ? htmlspecialchars($kegiatan['title']) : 'Kegiatan Tidak Ditemukan'; ?> - FTI</title>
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
            <a href="gallery.php" class="hover:text-emas transition duration-300">Galeri</a>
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
          <a href="gallery.php" class="block hover:text-emas transition duration-300">Galeri</a>
          <a href="prestasi.php" class="block hover:text-emas transition duration-300">Prestasi</a>
          <a href="kontak.php" class="block hover:text-emas transition duration-300">Kontak</a>
        </div>
      </div>
    </nav>

    <!-- Content Section -->
    <div class="container mx-auto px-4 py-16">
      <div class="bg-[#dbeafe] rounded-lg shadow-lg p-8 relative overflow-hidden">
        <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
        <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div> 
        <div class="relative z-10">
        <a href="<?php echo htmlspecialchars($back_url); ?>" class="inline-flex items-center text-[#3b82f6] hover:text-hijautua font-semibold mb-8 transition-colors duration-300">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
          </svg>
          <?php echo htmlspecialchars($back_label); ?>
        </a>
        
        <?php if ($kegiatan): ?>
            <h1 class="text-2xl md:text-4xl font-bold text-[#3b82f6] mb-4"><?php echo htmlspecialchars($kegiatan['title']); ?></h1>
            <p class="text-gray-500 mb-6">Jadwal: <?php echo date('d F Y', strtotime($kegiatan['date'])); ?></p>
            
            <?php if (!empty($kegiatan['imageUrl'])): ?>
                <img src="<?php echo htmlspecialchars($kegiatan['imageUrl']); ?>" alt="<?php echo htmlspecialchars($kegiatan['title']); ?>" class="w-full h-auto object-cover rounded-lg mb-8 shadow-md">
            <?php endif; ?>
            
            <div class="prose max-w-none text-gray-700 whitespace-pre-wrap leading-relaxed">
                <?php echo nl2br(htmlspecialchars($kegiatan['description'])); ?>
            </div>

            <div class="mt-12 pt-6 border-t border-gray-100">
                <button class="like-button bg-white border border-gray-200 px-6 py-2 rounded-full shadow-sm text-gray-500 hover:text-red-500 transition duration-200 flex items-center" data-id="<?php echo $kegiatan['id']; ?>" data-type="kegiatan">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                  <span class="font-bold text-lg mr-1 like-count"><?php echo $kegiatan['likes'] ?? 0; ?></span> Suka
                </button>
            </div>
        <?php else: ?>
            <div class="text-center py-10">
                <h1 class="text-2xl font-bold text-gray-600 mb-4">Kegiatan Tidak Ditemukan</h1>
                <p class="text-gray-500">Maaf, kegiatan yang Anda cari tidak tersedia atau telah dihapus.</p>
            </div>
        <?php endif; ?>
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
      const btn = document.getElementById("mobile-menu-button");
      const menu = document.getElementById("mobile-menu");
      if (btn && menu) {
        btn.addEventListener("click", () => {
          menu.classList.toggle("hidden");
        });
      }

      // Like button functionality
      document.querySelectorAll('.like-button').forEach(button => {
          const itemId = button.dataset.id;
          const itemType = button.dataset.type;
          const sessionStorageKey = `liked_${itemType}_${itemId}`;

          if (sessionStorage.getItem(sessionStorageKey) === 'true') {
              button.classList.add('text-red-500');
          }

          button.addEventListener('click', async () => {
              try {
                  const response = await fetch('handle_like.php', {
                      method: 'POST',
                      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                      body: `id=${itemId}&type=${itemType}`
                  });
                  const data = await response.json();
                  if (data.success) {
                      button.querySelector('.like-count').textContent = data.likes;
                      if (data.liked) {
                          sessionStorage.setItem(sessionStorageKey, 'true');
                          button.classList.add('text-red-500');
                      } else {
                          sessionStorage.removeItem(sessionStorageKey);
                          button.classList.remove('text-red-500');
                      }
                  }
              } catch (error) {
                  console.error('Error:', error);
              }
          });
      });
    </script>
  </body>
</html>