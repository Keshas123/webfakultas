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

$rows = [];
if (isset($conn) && !$conn->connect_error) {
    $res = $conn->query('SELECT * FROM staff ORDER BY id');
    if ($res) $rows = $res->fetch_all(MYSQLI_ASSOC);
}
?>
<!doctype html>
<html lang="id" class="h-100">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenaga Kependidikan - Fakultas Teknologi Informasi</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              hijautua: "#3b82f6", // Warna utama (Navbar, Tombol)
              krem: "#fffff0",     // Warna Background
              emas: "#fbbf24",     // Warna aksen (Hover)
            },
          },
        },
      };
    </script>
    <style>
      body { font-family: 'Poppins', sans-serif; }
      .scrollbar-hide::-webkit-scrollbar { display: none; }
      .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
      .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    </style>
  </head>
  <body class="bg-krem min-h-screen">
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
             <button class="hover:text-emas transition duration-300 flex items-center focus:outline-none">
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
        <h1 class="text-3xl md:text-5xl font-bold mb-8 text-white">Tenaga Kependidikan</h1>
        <div class="bg-[#dbeafe] rounded-lg shadow-lg p-8 relative overflow-hidden max-w-4xl mx-auto"> 
          <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
          <div class="relative z-10">
            <h2 class="text-2xl font-bold mb-4 text-hijautua">Staff & Administrasi</h2>
            <p class="text-gray-700 leading-relaxed"><?php echo htmlspecialchars($options['staff_header_desc'] ?? 'Deskripsi belum tersedia.'); ?></p>
          </div>
        </div>
      </div>
    </div>

    <!-- Content Section -->
    <div class="container mx-auto px-4 py-16">
      <a href="sumberdaya.php" class="inline-flex items-center text-hijautua hover:text-blue-700 font-semibold mb-8 transition-colors duration-300">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
        </svg>
        Kembali ke Sumber Daya
      </a>

      <?php if (empty($rows)): ?>
          <div class="text-center py-12 bg-[#dbeafe] rounded-lg shadow-lg">
            <p class="mb-0">Belum ada data tenaga kependidikan.</p>
          </div>
      <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
          <?php foreach($rows as $r): ?>
            <div class="bg-[#dbeafe] rounded-lg shadow-lg overflow-hidden group cursor-pointer transform hover:-translate-y-2 transition-all duration-300 border-t-4 border-emas relative" onclick='openModal(<?= json_encode($r); ?>)'>
              <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
              <div class="p-6 relative z-10 flex flex-col items-center text-center">
                <div class="w-32 h-32 mb-4 rounded-full overflow-hidden border-4 border-white shadow-md bg-krem">
                  <?php if (!empty($r['photo'])): ?>
                    <img src="<?php echo htmlspecialchars($r['photo']); ?>" alt="<?php echo htmlspecialchars($r['name']); ?>" class="w-full h-full object-cover">
                  <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center text-4xl text-gray-300">👤</div>
                  <?php endif; ?>
                </div>
                <h3 class="text-lg font-bold text-hijautua mb-1"><?php echo htmlspecialchars($r['name']); ?></h3>
                <p class="text-sm font-medium text-gray-600 mb-3"><?php echo htmlspecialchars($r['role']); ?></p>
                <div class="mt-auto">
                  <span class="text-xs font-bold text-hijautua uppercase tracking-wider group-hover:underline">Lihat Detail &rarr;</span>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-hijautua text-krem py-8">
      <div class="container mx-auto px-4 text-center">
        <p>&copy; <?php echo date('Y'); ?> Fakultas Teknologi Informasi Universitas Al-Ghifari. All rights reserved.</p>
      </div>
    </footer>

    <!-- Modal Detail Staff -->
    <div id="staffModal" class="fixed inset-0 z-[100] hidden overflow-y-auto" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeModal()"></div>
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:w-full sm:max-w-2xl border-t-8 border-emas">
                <div class="bg-white p-6 md:p-10">
                    <div class="md:flex items-start">
                        <div class="flex-shrink-0 mx-auto md:mx-0 w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden border-4 border-emas shadow-lg bg-gray-50">
                            <img id="modalPhoto" src="" alt="Foto Staff" class="w-full h-full object-cover">
                            <div id="modalNoPhoto" class="hidden h-full w-full flex items-center justify-center text-6xl text-gray-300">👤</div>
                        </div>
                        <div class="mt-6 md:mt-0 md:ml-8 text-center md:text-left flex-grow">
                            <h3 class="text-2xl font-bold text-gray-900" id="modalName"></h3>
                            <p class="text-lg font-medium text-hijautua mb-4" id="modalRole"></p>
                            <div class="mb-6">
                                <h4 class="text-sm font-bold text-gray-700 border-b pb-1 mb-2 uppercase tracking-wide">Deskripsi</h4>
                                <p class="text-gray-600 text-sm leading-relaxed text-justify" id="modalBio"></p>
                            </div>
                            <div id="contactSection">
                                <h4 class="text-sm font-bold text-gray-700 border-b pb-1 mb-3 uppercase tracking-wide">Kontak</h4>
                                <div class="flex flex-wrap gap-2" id="modalSocials"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-6 py-4 flex justify-end">
                    <button type="button" class="bg-white border border-gray-300 px-6 py-2 rounded-lg text-sm font-bold text-gray-700 hover:bg-gray-100 transition shadow-sm" onclick="closeModal()">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById("mobile-menu-button");
        const menu = document.getElementById("mobile-menu");
        if (btn && menu) {
          btn.addEventListener("click", () => menu.classList.toggle("hidden"));
        }
      });

      // Modal Logic
      function openModal(data) {
          document.getElementById('modalName').textContent = data.name;
          document.getElementById('modalRole').textContent = data.role;
          document.getElementById('modalBio').innerHTML = data.bio ? data.bio.replace(/\n/g, '<br>') : '<span class="italic text-gray-400">Belum ada deskripsi.</span>';
          
          const photoImg = document.getElementById('modalPhoto');
          const noPhoto = document.getElementById('modalNoPhoto');
          if (data.photo) {
              photoImg.src = data.photo;
              photoImg.classList.remove('hidden');
              noPhoto.classList.add('hidden');
          } else {
              photoImg.classList.add('hidden');
              noPhoto.classList.remove('hidden');
          }

          const socialContainer = document.getElementById('modalSocials');
          socialContainer.innerHTML = '';
          if (data.email) {
              socialContainer.innerHTML += `<a href="mailto:${data.email}" class="bg-gray-100 hover:bg-gray-200 px-3 py-1 rounded text-xs font-bold text-gray-700 transition">Email</a>`;
          }
          if (data.linkedin) {
              socialContainer.innerHTML += `<a href="${data.linkedin}" target="_blank" class="bg-blue-600 hover:bg-blue-700 px-3 py-1 rounded text-xs font-bold text-white transition">LinkedIn</a>`;
          }
          if (data.instagram) {
              socialContainer.innerHTML += `<a href="${data.instagram}" target="_blank" class="bg-pink-600 hover:bg-pink-700 px-3 py-1 rounded text-xs font-bold text-white transition">Instagram</a>`;
          }

          if (!data.email && !data.linkedin && !data.instagram) {
              socialContainer.innerHTML = '<span class="text-muted fst-italic">Tidak ada informasi kontak.</span>';
          }

          document.getElementById('staffModal').classList.remove('hidden');
          document.body.classList.add('overflow-hidden');
      }

      function closeModal() {
          document.getElementById('staffModal').classList.add('hidden');
          document.body.classList.remove('overflow-hidden');
      }
    </script>
  </body>
</html>