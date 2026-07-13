<?php
require_once __DIR__ . '/config.php';

$options = [];
$alumni = [];

if (isset($conn) && !$conn->connect_error) {
    $res = $conn->query("SELECT option_name, option_value FROM site_options");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $options[$row['option_name']] = $row['option_value'];
        }
    }

    $res = $conn->query('SELECT * FROM alumni ORDER BY id DESC');
    if ($res) $alumni = $res->fetch_all(MYSQLI_ASSOC);
}
?><!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Karir Alumni - Fakultas Teknologi Informasi</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: { // Ganti kode hex di sini untuk mengubah warna tema
              hijautua: "#3b82f6", // Warna primer untuk navbar, footer, tombol, header section
              krem: "#fffff0",     // Warna teks di navbar/footer (ketika bg gelap), dan background body
              emas: "#FBBF24",     // Warna aksen untuk hover, border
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

    <!-- BB Nav fade transition -->
    <style>
      #bb-page-overlay{pointer-events:none;position:fixed;inset:0;z-index:9999;background:rgba(59,130,246,0.25);opacity:0;transition:opacity .14s ease;}
      #bb-page-overlay.bb-show{opacity:1;}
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
        <h1 class="text-3xl md:text-4xl font-bold mb-8 text-[#fffff0]">Karir Alumni</h1>
        <div class="bg-[#dbeafe] rounded-lg shadow-lg p-8 relative overflow-hidden"> 
          <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
          <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
          <div class="relative z-10">
            <h2 class="text-2xl font-bold mb-4 text-hijautua">Pengembangan Karir & Alumni</h2>
            <p class="text-gray-600 mb-6"><?php echo htmlspecialchars($options['karir_alumni_header_desc'] ?? 'Deskripsi belum tersedia.'); ?></p>
          </div>
        </div>
      </div>
    </div>

    <!-- Content Section -->
    <div class="container mx-auto px-4 py-16">
      <?php if (empty($alumni)): ?>
        <div class="text-center py-12 bg-[#dbeafe] rounded-lg shadow-lg">
            <p class="text-gray-600 text-lg">Belum ada data alumni.</p>
        </div>
      <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          <?php foreach($alumni as $a): ?>
            <div class="bg-[#dbeafe] rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition duration-300 transform hover:-translate-y-2 h-full border-t-4 border-hijautua relative overflow-hidden cursor-pointer group" onclick='openModal(<?= json_encode($a); ?>)'>
                <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
                <div class="relative z-10 flex flex-col h-full">
                <div class="w-32 h-32 mx-auto mb-4 rounded-full overflow-hidden border-4 border-white shadow-md">
                  <?php if (!empty($a['image'])): ?>
                    <img src="<?php echo htmlspecialchars($a['image']); ?>" alt="<?php echo htmlspecialchars($a['name']); ?>" class="w-full h-full object-cover">
                  <?php else: ?>
                    <div class="w-full h-full bg-gray-300 flex items-center justify-center text-4xl">🎓</div>
                  <?php endif; ?>
                </div>
                <h3 class="text-xl font-bold text-[#3b82f6] mb-1"><?php echo htmlspecialchars($a['name']); ?></h3>
                <p class="text-hijautua font-medium text-sm mb-1"><?php echo htmlspecialchars($a['job']); ?></p>
                <p class="text-gray-500 text-xs mb-3"><?php echo htmlspecialchars($a['major']); ?> - <?php echo htmlspecialchars($a['graduation_year']); ?></p>
                <p class="text-gray-600 text-sm line-clamp-3 mb-4"><?php echo nl2br(htmlspecialchars($a['description'])); ?></p>
                <div class="mt-auto">
                    <span class="text-xs text-hijautua font-semibold group-hover:underline">Lihat Profil Lengkap &rarr;</span>
                </div>
                </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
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

    <!-- Modal Detail Alumni -->
    <div id="alumniModal" class="fixed inset-0 z-[100] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeModal()"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border-t-8 border-hijautua">
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-32 w-32 flex-shrink-0 items-center justify-center rounded-full bg-gray-100 sm:mx-0 sm:h-40 sm:w-40 overflow-hidden border-4 border-hijautua shadow-lg">
                            <img id="modalPhoto" src="" alt="Foto Alumni" class="h-full w-full object-cover">
                            <div id="modalNoPhoto" class="hidden text-5xl">🎓</div>
                        </div>
                        <div class="mt-3 text-center sm:ml-6 sm:mt-0 sm:text-left w-full">
                            <h3 class="text-2xl font-bold leading-6 text-gray-900 mb-1" id="modalName">Nama Alumni</h3>
                            <p class="text-sm font-medium text-hijautua mb-1" id="modalJob">Pekerjaan</p>
                            <p class="text-xs text-gray-500 mb-4" id="modalMajorYear">Jurusan - Tahun</p>
                            
                            <div class="mt-2">
                                <h4 class="text-sm font-bold text-gray-700 border-b pb-1 mb-2">Testimoni / Deskripsi</h4>
                                <p class="text-sm text-gray-600 text-justify leading-relaxed max-h-60 overflow-y-auto pr-2" id="modalDesc">
                                    Deskripsi...
                                </p>
                            </div>

                            <div class="mt-6">
                                <h4 class="text-sm font-bold text-gray-700 border-b pb-1 mb-2">Kontak & Media Sosial</h4>
                                <div class="flex flex-wrap gap-3" id="modalSocials">
                                    <!-- Icons will be injected here -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                    <button type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto" onclick="closeModal()">Tutup</button>
                </div>
            </div>
        </div>
    </div>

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
      function openModal(data) {
          document.getElementById('modalName').textContent = data.name;
          document.getElementById('modalJob').textContent = data.job;
          document.getElementById('modalMajorYear').textContent = data.major + ' - Lulus ' + data.graduation_year;
          document.getElementById('modalDesc').innerHTML = data.description ? data.description.replace(/\n/g, '<br>') : 'Belum ada deskripsi.';
          
          const photoImg = document.getElementById('modalPhoto');
          const noPhoto = document.getElementById('modalNoPhoto');
          if (data.image) {
              photoImg.src = data.image;
              photoImg.classList.remove('hidden');
              noPhoto.classList.add('hidden');
          } else {
              photoImg.classList.add('hidden');
              noPhoto.classList.remove('hidden');
          }

          // Social Media Logic
          const socialContainer = document.getElementById('modalSocials');
          socialContainer.innerHTML = '';

          if (data.linkedin) {
              socialContainer.innerHTML += `<a href="${data.linkedin}" target="_blank" class="flex items-center text-sm text-blue-700 hover:text-blue-900 bg-white border rounded-full px-3 py-1 shadow-sm transition"><span class="mr-2">🔗</span>LinkedIn</a>`;
          }
          if (data.instagram) {
              socialContainer.innerHTML += `<a href="${data.instagram}" target="_blank" class="flex items-center text-sm text-pink-600 hover:text-pink-800 bg-white border rounded-full px-3 py-1 shadow-sm transition"><span class="mr-2">📸</span>Instagram</a>`;
          }
          if (!data.linkedin && !data.instagram) {
              socialContainer.innerHTML = '<span class="text-xs text-gray-400 italic">Tidak ada informasi kontak.</span>';
          }

          document.getElementById('alumniModal').classList.remove('hidden');
      }

      function closeModal() {
          document.getElementById('alumniModal').classList.add('hidden');
      }
    </script>
  </body>
</html>