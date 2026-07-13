<?php
require_once __DIR__ . '/config.php';
$options = [];
if (isset($conn) && !$conn->connect_error) {
    $res = $conn->query("SELECT option_name, option_value FROM site_options WHERE option_name IN ('prestasi_header_desc', 'himatif_desc', 'himasi_desc')");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $options[$row['option_name']] = $row['option_value'];
        }
    }

    // Ambil data prestasi
    $prestasi_list = [];
    $res_prestasi = $conn->query("SELECT * FROM prestasi ORDER BY id DESC");
    if ($res_prestasi) {
        $prestasi_list = $res_prestasi->fetch_all(MYSQLI_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Prestasi - Fakultas Teknologi Informasi</title>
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
    <!-- Navbar -->
    <nav class="sticky top-0 bg-hijautua text-krem shadow-lg z-50"> <!-- bg-hijautua dan text-krem mengatur warna navbar -->
      <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center space-x-3">
            <img
              src="assets/logo-fti.jpeg"
              alt="Logo Fakultas Teknologi Informasi"
              class="h-10 w-10 rounded-full border-2 border-emas bg-krem"
            />
            <div class="flex flex-col"> 
              <a href="index.php" class="text-lg md:text-xl font-bold text-white leading-none">Fakultas Teknologi Informasi</a> <!-- text-white bisa diganti text-krem jika krem bukan putih -->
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
        <h1 class="text-3xl md:text-4xl font-bold mb-8 text-[#fffff0]">Prestasi</h1>
        <div class="bg-[#dbeafe] rounded-lg shadow-lg p-8"> 
          <h2 class="text-2xl font-bold mb-4 text-hijautua">Prestasi Mahasiswa</h2>
          <p class="text-gray-600 mb-6"><?php echo htmlspecialchars($options['prestasi_header_desc'] ?? 'Deskripsi belum tersedia.'); ?></p>
        </div>
      </div>
    </div>

    <!-- Content Section -->
    <div class="container mx-auto px-4 py-16">
      <?php if (empty($prestasi_list)): ?>
        <div class="text-center py-12 bg-[#dbeafe] rounded-lg shadow-lg">
            <p class="text-gray-600 text-lg">Belum ada data prestasi yang ditambahkan.</p>
        </div>
      <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <?php foreach($prestasi_list as $p): ?>
            <div class="bg-[#dbeafe] rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-2 h-full border-t-4 border-emas relative cursor-pointer group" onclick='openModal(<?= json_encode($p); ?>)'>
                <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
                <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
                <div class="relative z-10 flex flex-col h-full">
                <div class="h-48 bg-gray-200 flex items-center justify-center overflow-hidden">
                  <?php if (!empty($p['image'])): ?>
                    <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                  <?php else: ?>
                    <div class="text-4xl text-gray-400">🏆</div>
                  <?php endif; ?>
                </div>
                <div class="p-6 flex-grow flex flex-col">
                  <h3 class="text-xl font-bold text-[#3b82f6] mb-2 group-hover:text-hijautua transition-colors"><?php echo htmlspecialchars($p['title']); ?></h3>
                  <p class="text-gray-600 text-sm line-clamp-4 mb-4"><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>
                  <div class="mt-auto">
                    <span class="text-xs text-hijautua font-semibold group-hover:underline">Lihat Detail &rarr;</span>
                  </div>
                </div>
                </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-hijautua text-krem py-8"> <!-- bg-hijautua dan text-krem mengatur warna footer -->
      <div class="container mx-auto px-4">
        <div class="text-center">
          <p class="text-[#fffff0]">&copy; 2025 Fakultas Teknologi Informasi Universitas Al-Ghifari. All rights reserved.</p> <!-- text-[#fffff0] adalah hex code langsung -->
        </div>
      </div>
    </footer>

    <!-- Modal Detail Prestasi -->
    <div id="prestasiModal" class="fixed inset-0 z-[100] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeModal()"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border-t-8 border-emas">
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="flex flex-col">
                        <div class="mx-auto w-full bg-gray-100 rounded-lg overflow-hidden border-2 border-gray-200 mb-4 shadow-md flex items-center justify-center">
                             <img id="modalImage" src="" alt="Foto Prestasi" class="w-full h-auto max-h-[500px] object-contain">
                             <div id="modalNoImage" class="hidden text-5xl text-gray-400 py-12">🏆</div>
                        </div>
                        <div class="mt-3 text-center sm:text-left w-full">
                            <h3 class="text-2xl font-bold leading-6 text-gray-900 mb-4" id="modalTitle">Judul Prestasi</h3>
                            
                            <div class="mt-2">
                                <h4 class="text-sm font-bold text-gray-700 border-b pb-1 mb-2">Deskripsi Lengkap</h4>
                                <p class="text-sm text-gray-600 text-justify leading-relaxed max-h-60 overflow-y-auto pr-2" id="modalDesc">
                                    Deskripsi...
                                </p>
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
          console.log('openModal (Prestasi) called with data:', data); // Debugging: Cek apakah fungsi ini dipanggil
          document.getElementById('modalTitle').textContent = data.title;
          document.getElementById('modalDesc').innerHTML = data.description ? data.description.replace(/\n/g, '<br>') : 'Belum ada deskripsi.';
          
          const photoImg = document.getElementById('modalImage');
          const noPhoto = document.getElementById('modalNoImage');
          if (data.image) {
              photoImg.src = data.image;
              photoImg.classList.remove('hidden');
              noPhoto.classList.add('hidden');
          } else {
              photoImg.classList.add('hidden');
              noPhoto.classList.remove('hidden');
          }

          document.getElementById('prestasiModal').classList.remove('hidden');
      }

      function closeModal() {
          document.getElementById('prestasiModal').classList.add('hidden');
      }
    </script>
  </body>
</html>