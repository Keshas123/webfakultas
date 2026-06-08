<?php
require_once __DIR__ . '/config.php';

$prodi = null;

if (isset($conn) && !$conn->connect_error) {
    $stmt = $conn->prepare("SELECT * FROM program_studi WHERE name = 'Sistem Informasi'");
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        $prodi = $res->fetch_assoc();
    }
} else {
    // Handle jika koneksi database gagal
    // Anda bisa menambahkan pesan error atau log di sini
    error_log("Koneksi database gagal di sistem-informasi.php: " . ($conn->connect_error ?? 'Tidak ada koneksi'));
}
?>
<!DOCTYPE html>
<html lang="id" class="h-100">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi - Fakultas Teknologi Informasi</title>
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
              emas: "#fbbf24",
            },
          },
        },
      };
    </script>
    <style>
      body { font-family: 'Poppins', sans-serif; }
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
             <button class="text-emas transition duration-300 flex items-center focus:outline-none">
               Program Studi
               <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
             </button>
             <div class="absolute left-0 top-full w-72 bg-hijautua rounded-md shadow-lg hidden group-hover:block z-50">
               <a href="sistem-informasi.php" class="block px-4 py-2 text-sm text-emas font-bold transition duration-300">Sistem Informasi</a>
               <a href="teknik-informatika.php" class="block px-4 py-2 text-sm text-krem hover:text-emas transition duration-300">Teknik Informatika</a>
             </div>
           </div>
           <a href="informasi.php" class="hover:text-emas transition duration-300">Informasi</a>
           <a href="karir.php" class="text-krem hover:text-emas transition duration-300">Karir Alumni</a>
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
             <a href="sistem-informasi.php" class="block text-sm text-emas font-bold">Sistem Informasi</a>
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
        <h1 class="text-4xl md:text-5xl font-bold mb-8 text-white">Sistem Informasi</h1>
        <div class="bg-[#dbeafe] rounded-lg shadow-lg p-8 relative overflow-hidden"> 
          <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
          <div class="relative z-10">
            <h2 class="text-2xl font-bold mb-4 text-hijautua border-b-2 border-hijautua inline-block pb-1">Profil Program Studi</h2>
            <p class="text-gray-700 leading-relaxed">
              <?php echo ($prodi && !empty($prodi['description'])) ? nl2br(strip_tags($prodi['description'], '<b><strong>')) : '<span class="italic text-gray-500">Deskripsi program studi belum tersedia.</span>'; ?>
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Content Section -->
    <div class="container mx-auto px-4 py-16">
        <!-- Akreditasi Section -->
        <section class="bg-[#dbeafe] rounded-lg shadow-lg p-8 mb-12 text-center relative overflow-hidden">
          <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
          <div class="relative z-10">
            <h2 class="text-3xl font-bold mb-6 text-hijautua">Akreditasi Program Studi</h2>
            <div class="max-w-2xl mx-auto">
              <?php if ($prodi && !empty($prodi['akreditasi_image'])): ?>
                <img src="<?php echo htmlspecialchars($prodi['akreditasi_image']); ?>" alt="Sertifikat Akreditasi" class="w-full h-auto rounded-xl shadow-xl border-4 border-white hover:scale-105 transition-transform duration-300 cursor-pointer" onclick="window.open(this.src, '_blank')">
                <p class="text-xs text-gray-500 mt-2">Klik gambar untuk memperbesar</p>
              <?php else: ?>
                <div class="w-full h-64 bg-gray-200 flex items-center justify-center rounded-lg text-gray-500 border-4 border-white">Sertifikat Akreditasi Belum Diupload</div>
              <?php endif; ?>
            </div>
          </div>
        </section>

        <section class="bg-[#dbeafe] rounded-lg shadow-lg p-8 mb-12 relative overflow-hidden">
          <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
          <div class="relative z-10">
            <h2 class="text-3xl font-bold mb-6 text-hijautua">Keunggulan Program Studi</h2>
            <div class="text-gray-700 leading-relaxed mb-8">
              <?php if ($prodi && !empty($prodi['keunggulan'])): ?>
                <?php echo nl2br(strip_tags($prodi['keunggulan'], '<b><strong>')); ?>
              <?php else: ?>
                <p class="italic text-gray-500">Data keunggulan untuk program studi ini belum diisi.</p>
              <?php endif; ?>
            </div>

            <h2 class="text-2xl font-bold mb-6 text-hijautua">Peluang Karir</h2>
            <div class="flex flex-col md:flex-row gap-8">
              <div class="w-full md:w-2/3">
                <p class="text-gray-700 leading-relaxed">
                  <?php echo ($prodi && !empty($prodi['karir_text'])) ? nl2br(htmlspecialchars($prodi['karir_text'])) : '<span class="italic text-gray-500">Data prospek karir belum tersedia.</span>'; ?>
                </p>
              </div>
              <div class="w-full md:w-1/3">
                <div class="bg-white p-2 rounded-lg shadow-md border border-gray-200">
                  <?php if ($prodi && !empty($prodi['karir_image'])): ?>
                    <img src="<?php echo htmlspecialchars($prodi['karir_image']); ?>" alt="Ilustrasi Karir" class="w-full h-auto rounded">
                  <?php else: ?>
                    <div class="w-full h-48 bg-gray-100 flex items-center justify-center rounded text-gray-400 text-center p-4">Gambar Ilustrasi Belum Tersedia</div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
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
      document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById("mobile-menu-button");
        const menu = document.getElementById("mobile-menu");
        if (btn && menu) {
          btn.addEventListener("click", () => menu.classList.toggle("hidden"));
        }
        
        // Mobile submenu toggles
        document.querySelectorAll('#mobile-menu button[onclick*="mobile-submenu"]').forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('onclick').match(/'([^']+)'/)[1];
                document.getElementById(targetId).classList.toggle('hidden');
            });
        });
      });
    </script>
  </body>
</html>