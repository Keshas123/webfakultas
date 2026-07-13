<?php
require_once __DIR__ . '/config.php';

$berita_list = [];
$kegiatan_list = [];

if (isset($conn) && !$conn->connect_error) {
    // Ambil 6 berita terbaru (semua, tidak peduli tampil_beranda)
    $res_berita = $conn->query("SELECT * FROM berita ORDER BY date DESC LIMIT 6");
    if ($res_berita) $berita_list = $res_berita->fetch_all(MYSQLI_ASSOC);

    // Ambil 6 kegiatan terbaru (semua, tidak peduli tampil_beranda)
    $res_kegiatan = $conn->query("SELECT * FROM kegiatan ORDER BY date DESC LIMIT 6");
    if ($res_kegiatan) $kegiatan_list = $res_kegiatan->fetch_all(MYSQLI_ASSOC);

}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Informasi - Teknologi Informasi</title>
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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
      body { font-family: 'Poppins', sans-serif; }
      .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
      .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }

      /* BB Nav fade transition */
      #bb-page-overlay{pointer-events:none;position:fixed;inset:0;z-index:9999;background:rgba(59,130,246,0.25);opacity:0;transition:opacity .14s ease;}
      #bb-page-overlay.bb-show{opacity:1;}
    </style>
  </head>
  <body class="bg-krem min-h-screen">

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
           <img src="assets/logo-fti.jpeg" alt="Logo FTI" class="h-10 w-10 rounded-full border-2 border-emas bg-krem" />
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
           <a href="informasi.php" class="text-emas font-bold transition duration-300">Informasi</a>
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
         <a href="informasi.php" class="block text-emas font-bold">Informasi</a>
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
        <h1 class="text-4xl font-bold mb-4 text-white">Informasi</h1>
        <p class="text-lg">Kumpulan Berita dan Kegiatan Terbaru</p>
      </div>
    </div>

    <!-- Content Section -->
    <div class="container mx-auto px-4 py-16">
      <!-- Sub Judul: Berita -->
      <section class="mb-20">
        <div class="flex justify-between items-center mb-8 border-b-2 border-emas pb-2">
          <h2 class="text-3xl font-bold text-hijautua">Berita</h2>
          <a href="berita.php" class="text-sm font-semibold text-hijautua hover:underline">Lihat Semua Berita &rarr;</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <?php foreach($berita_list as $b): ?>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100 flex flex-col h-full transform hover:-translate-y-1 transition duration-300">
              <img src="<?php echo htmlspecialchars($b['imageUrl'] ?: 'assets/logo-fti.jpeg'); ?>" class="w-full h-52 object-cover object-top">
              <div class="p-6 flex-grow">
                <span class="text-xs text-gray-400 block mb-2"><?php echo date('d M Y', strtotime($b['date'])); ?></span>
                <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2"><?php echo htmlspecialchars($b['title']); ?></h3>
                <p class="text-gray-600 text-sm line-clamp-3"><?php echo strip_tags($b['description']); ?></p>
              </div>
              <div class="p-6 pt-0 flex justify-between items-center border-t border-gray-50 mt-auto">
                <button class="like-button text-gray-500 hover:text-red-500 transition duration-200" data-id="<?php echo $b['id']; ?>" data-type="berita">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                  <span class="like-count"><?php echo $b['likes'] ?? 0; ?></span>
                </button>
                <a href="berita-detail.php?id=<?php echo $b['id']; ?>" class="text-hijautua font-bold text-sm hover:underline">Baca Selengkapnya &rarr;</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Sub Judul: Kegiatan -->
      <section>
        <div class="flex justify-between items-center mb-8 border-b-2 border-emas pb-2">
          <h2 class="text-3xl font-bold text-hijautua">Kegiatan</h2>
          <a href="kegiatan.php" class="text-sm font-semibold text-hijautua hover:underline">Lihat Semua Kegiatan &rarr;</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <?php foreach($kegiatan_list as $k): ?>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100 flex flex-col h-full transform hover:-translate-y-1 transition duration-300">
              <img src="<?php echo htmlspecialchars($k['imageUrl'] ?: 'assets/logo-fti.jpeg'); ?>" class="w-full h-52 object-cover object-top">
              <div class="p-6 flex-grow">
                <span class="text-xs text-gray-400 block mb-2">Jadwal: <?php echo date('d M Y', strtotime($k['date'])); ?></span>
                <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2"><?php echo htmlspecialchars($k['title']); ?></h3>
                <p class="text-gray-600 text-sm line-clamp-3"><?php echo strip_tags($k['description']); ?></p>
              </div>
              <div class="p-6 pt-0 flex justify-between items-center border-t border-gray-50 mt-auto">
                <button class="like-button text-gray-500 hover:text-red-500 transition duration-200" data-id="<?php echo $k['id']; ?>" data-type="kegiatan">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                  <span class="like-count"><?php echo $k['likes'] ?? 0; ?></span>
                </button>
                <a href="kegiatan-detail.php?id=<?php echo $k['id']; ?>" class="text-hijautua font-bold text-sm hover:underline">Lihat Detail &rarr;</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </section>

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
      const btn = document.getElementById("mobile-menu-button");
      const menu = document.getElementById("mobile-menu");
      btn.addEventListener("click", () => menu.classList.toggle("hidden"));

      // Mobile submenu toggles
      document.querySelectorAll('#mobile-menu button[onclick*="mobile-submenu"]').forEach(button => {
          button.addEventListener('click', function() {
              const targetId = this.getAttribute('onclick').match(/'([^']+)'/)[1];
              document.getElementById(targetId).classList.toggle('hidden');
          });
      });

      // Like button functionality
      document.querySelectorAll('.like-button').forEach(button => {
          const itemId = button.dataset.id;
          const itemType = button.dataset.type;
          const sessionStorageKey = `liked_${itemType}_${itemId}`;

          if (sessionStorage.getItem(sessionStorageKey) === 'true') {
              button.classList.add('text-red-500');
              button.classList.remove('hover:text-red-500');
          }

          button.addEventListener('click', async (event) => {
              event.preventDefault();
              const likeCountSpan = button.querySelector('.like-count');
              try {
                  const response = await fetch('handle_like.php', {
                      method: 'POST',
                      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                      body: `id=${itemId}&type=${itemType}`
                  });
                  const data = await response.json();
                  if (data.success) {
                      likeCountSpan.textContent = data.likes;
                      if (data.liked) {
                          sessionStorage.setItem(sessionStorageKey, 'true');
                          button.classList.add('text-red-500');
                          button.classList.remove('hover:text-red-500');
                      } else {
                          sessionStorage.removeItem(sessionStorageKey);
                          button.classList.remove('text-red-500');
                          button.classList.add('hover:text-red-500');
                      }
                  }
              } catch (error) {
                  console.error('Error sending like request:', error);
              }
          });
      });

      // Active Navbar Logic (untuk menandai Informasi sebagai aktif)
      document.addEventListener('DOMContentLoaded', function () {
        const currentPage = window.location.pathname.split('/').pop() || 'index.php';
        const navLinks = document.querySelectorAll('.hidden.md\\:flex a, #mobile-menu a');

        navLinks.forEach(link => {
          if (link.getAttribute('href') === currentPage) {
            link.classList.add('text-emas', 'font-bold');
            link.classList.remove('hover:text-emas');
          }
        });
      });
    </script>
  </body>
</html>