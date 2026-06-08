<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$kegiatan = null;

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
  </head>
  <body class="bg-[#fffff0]">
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
            <a href="tentang.html" class="hover:text-emas transition duration-300">Tentang Kami</a>
            <a href="program.php" class="hover:text-emas transition duration-300">Program Studi</a>
            <a href="karir.php" class="hover:text-emas transition duration-300">Karir Alumni</a>
            <a href="kemahasiswaan.html" class="hover:text-emas transition duration-300">Kemahasiswaan</a>
            <a href="kontak.html" class="hover:text-emas transition duration-300">Kontak</a>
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
          <a href="tentang.html" class="block hover:text-emas transition duration-300">Tentang Kami</a>
          <a href="program.php" class="block hover:text-emas transition duration-300">Program Studi</a>
          <a href="karir.php" class="block hover:text-emas transition duration-300">Karir Alumni</a>
          <a href="kemahasiswaan.html" class="block hover:text-emas transition duration-300">Kemahasiswaan</a>
          <a href="kontak.html" class="block hover:text-emas transition duration-300">Kontak</a>
        </div>
      </div>
    </nav>

    <!-- Content Section -->
    <div class="container mx-auto px-4 py-16">
      <div class="max-w-4xl mx-auto bg-[#dbeafe] rounded-lg shadow-lg p-8">
        <a href="index.php#berita-kegiatan" class="inline-flex items-center text-[#3b82f6] hover:text-hijautua font-semibold mb-8 transition-colors duration-300">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
          </svg>
          Kembali ke Beranda
        </a>
        
        <?php if ($kegiatan): ?>
            <h1 class="text-3xl md:text-4xl font-bold text-[#3b82f6] mb-4"><?php echo htmlspecialchars($kegiatan['title']); ?></h1>
            <p class="text-gray-500 mb-6">Jadwal: <?php echo date('d F Y', strtotime($kegiatan['date'])); ?></p>
            
            <?php if (!empty($kegiatan['imageUrl'])): ?>
                <img src="<?php echo htmlspecialchars($kegiatan['imageUrl']); ?>" alt="<?php echo htmlspecialchars($kegiatan['title']); ?>" class="w-full h-auto object-cover rounded-lg mb-8 shadow-md">
            <?php endif; ?>
            
            <div class="prose max-w-none text-gray-700 whitespace-pre-wrap leading-relaxed">
                <?php echo nl2br(htmlspecialchars($kegiatan['description'])); ?>
            </div>
        <?php else: ?>
            <div class="text-center py-10">
                <h1 class="text-2xl font-bold text-gray-600 mb-4">Kegiatan Tidak Ditemukan</h1>
                <p class="text-gray-500">Maaf, kegiatan yang Anda cari tidak tersedia atau telah dihapus.</p>
            </div>
        <?php endif; ?>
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
    </script>
  </body>
</html>