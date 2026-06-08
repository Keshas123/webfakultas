<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'config.php';

$db_available = false;
$db_error_message = '';
$site_options = [
    'contact_address' => '',
    'contact_email' => '',
    'contact_phone' => '',
    'contact_instagram' => '',
    'contact_tiktok' => '',
    'contact_map_embed' => ''
];

if (isset($conn) && !$conn->connect_error) {
    $db_available = true;
} else {
    $db_error_message = isset($conn->connect_error) ? $conn->connect_error : 'Koneksi database tidak tersedia';
}

if ($db_available) {
    $res_options = $conn->query("SELECT option_name, option_value FROM site_options WHERE option_name IN ('contact_address', 'contact_email', 'contact_phone', 'contact_instagram', 'contact_tiktok', 'contact_map_embed')");
    if ($res_options) {
        while ($row = $res_options->fetch_assoc()) {
            if (isset($site_options[$row['option_name']])) {
                $site_options[$row['option_name']] = $row['option_value'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Website Fakultas Teknologi Informasi Universitas Al-Ghifari</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: { // Edit kode HEX di bawah untuk ganti warna tema
              hijautua: '#3b82f6', // Warna utama (Navbar, Footer, Tombol)
              krem: '#fffff0',     // Warna teks terang & Background body
              emas: '#fbbf24',     // Warna aksen (Hover & Border)
              danger: '#ef4444'
            }
          }
        }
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

    <!-- Hero Section -->
    <div id="hero-section" class="relative text-krem py-40 md:py-60 overflow-hidden">
      <!-- Slideshow Container -->
      <div class="absolute inset-0 w-full h-full">
        <?php
        // Mengambil gambar-gambar slideshow yang sudah diupload admin
        $slides = [];
        if ($db_available) {
            $res_slides = $conn->query("SELECT image_path FROM hero_slides ORDER BY id DESC");
            if ($res_slides && $res_slides->num_rows > 0) {
                $slides = $res_slides->fetch_all(MYSQLI_ASSOC);
            }
        }
        foreach ($slides as $index => $slide) {
            $opacity = ($index === 0) ? 'opacity-100' : 'opacity-0';
            echo '<div class="hero-slide absolute inset-0 w-full h-full bg-cover bg-center transition-opacity duration-1000 ' . $opacity . '" style="background-image: url(\'' . htmlspecialchars($slide['image_path']) . '\');"></div>';
        }
        ?>
      </div>

      <!-- Overlay -->
      <div class="absolute inset-0 bg-black opacity-50"></div>

      <!-- Content -->
      <div class="container mx-auto px-4 text-center relative z-10 h-full flex flex-col justify-center items-center">
        <h1 class="text-3xl md:text-5xl font-bold mb-4 text-[#fffff0]">Selamat Datang di Fakultas Teknologi Informasi</h1>
        <p class="text-xl mb-8 text-[#fffff0]">Mencetak Generasi Unggul di Bidang Teknologi dan Informasi</p>
      </div>
    </div>

    <!-- Sambutan Dekan (dynamic) -->
    <div class="container mx-auto px-4 py-16">
        <div class="bg-[#dbeafe] rounded-lg shadow-lg p-6 relative overflow-hidden">
          <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
          <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div> 
          <div class="relative z-10">
          <h2 class="text-2xl font-bold text-center mb-6 text-[#3b82f6]">Sambutan Dekan</h2> <!-- Judul Sambutan -->
          <?php
            // Ambil data sambutan dekan jika tersedia
            $dekan_row = null;
            if ($db_available) {
              $res = $conn->query('SELECT * FROM dekan LIMIT 1');
              if ($res) $dekan_row = $res->fetch_assoc();
            }
          ?>
          <div class="flex flex-col md:flex-row items-center md:items-start space-y-4 md:space-y-0 md:space-x-6">
            <div class="w-40 h-40 rounded-full overflow-hidden flex-shrink-0 border-4 border-[#1d4ed8] shadow-md">
              <?php if (!empty($dekan_row['photo'])): ?>
                <img src="<?php echo htmlspecialchars($dekan_row['photo']); ?>" alt="Dekan" class="w-full h-full object-cover" onerror="this.style.display='none'; this.parentElement.innerHTML='<div class=\'w-full h-full bg-gray-300 flex items-center justify-center\'><span class=\'text-5xl text-gray-500\'>👤</span></div>'" />
              <?php else: ?>
                <div class="w-full h-full bg-gray-300 flex items-center justify-center"><span class="text-5xl text-gray-500">👤</span></div>
              <?php endif; ?>
            </div>
            <div class="text-center md:text-left">
              <h3 class="text-xl font-bold text-[#3b82f6] mb-1">
                <?php echo htmlspecialchars($dekan_row['name'] ?? 'Nama Dekan'); ?>
              </h3>
              <p class="text-base font-medium text-[#3b82f6] mb-3"><?php echo htmlspecialchars($dekan_row['title'] ?? 'Jabatan'); ?></p>
              <p class="text-gray-700 text-justify text-base font-serif italic leading-relaxed">
                <?php echo ($dekan_row && !empty($dekan_row['message'])) ? nl2br(htmlspecialchars($dekan_row['message'])) : '<span class="text-gray-500 not-italic font-sans">Sambutan belum tersedia.</span>'; ?>
              </p>
            </div>
          </div>
          </div>
        </div>
      </div>

    <!-- Berita dan Kegiatan Section -->
    <div id="berita-kegiatan" class="py-16 relative overflow-hidden">
      <div class="container mx-auto px-4 relative">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
          <!-- Berita Section -->
          <div class="bg-[#dbeafe] rounded-xl shadow-lg p-8 relative overflow-hidden">
            <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
            <!-- Anda bisa mengubah opacity (0.2) untuk mengatur seberapa transparan batiknya -->
            <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.2;"></div>
            <div class="relative z-10">
              <h2 class="text-3xl font-bold text-center mb-8 text-[#3b82f6]">Berita Terbaru</h2>
              <div class="overflow-x-auto pb-4 scrollbar-hide">
                <div id="berita-container" class="flex flex-nowrap space-x-6">
                  <?php
                  if ($db_available) {
                    $sql_berita = "SELECT id, title, description, imageUrl, date, views FROM berita WHERE tujuan_tampil = 'beranda' ORDER BY date DESC LIMIT 1"; // Mengambil 1 berita terbaru untuk beranda
                    $result_berita = $conn->query($sql_berita);
 
                    if ($result_berita && $result_berita->num_rows > 0) {
                      while($row = $result_berita->fetch_assoc()) {
                        echo '<a href="berita-detail.php?id=' . $row["id"] . '" class="flex w-[240px] transition-transform duration-300 hover:scale-105 active:scale-95">';
                        echo '  <div class="bg-[#fffff0] p-4 rounded-lg shadow-lg text-center flex flex-col h-full w-full">';
                        echo '    <img src="' . htmlspecialchars($row["imageUrl"]) . '" alt="' . htmlspecialchars($row["title"]) . '" class="w-full h-64 mx-auto rounded-lg object-contain bg-gray-50 mb-4 border-2 border-hijautua">';
                        echo '    <div class="flex-grow flex flex-col justify-start">'; 
                        echo '      <h3 class="text-base font-bold mb-2 text-[#3b82f6]">' . htmlspecialchars($row["title"]) . '</h3>';
                        echo '      <p class="text-xs text-gray-600 mb-3 line-clamp-3">' . htmlspecialchars($row["description"]) . '</p>';
                        echo '    </div>';
                        echo '    <p class="text-xs font-semibold text-[#3b82f6] mt-auto pt-2 border-t border-gray-100/50">Baca Selengkapnya &rarr;</p>';
                        echo '  </div>';
                        echo '</a>';
                      }
                    } else {
                      echo "<p>Tidak ada berita saat ini.</p>";
                    }
                  } else {
                    echo '<p class="text-sm text-gray-600">Berita tidak dapat dimuat: ' . htmlspecialchars($db_error_message) . '</p>';
                  }
                  ?>
                </div>
              </div>
            </div>
          </div>

          <!-- Kegiatan Section -->
          <div class="bg-[#dbeafe] rounded-xl shadow-lg p-8 relative overflow-hidden">
            <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
            <!-- Anda bisa mengubah opacity (0.2) untuk mengatur seberapa transparan batiknya -->
            <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.2;"></div>
            <div class="relative z-10">
              <h2 class="text-3xl font-bold text-center mb-8 text-[#3b82f6]">Kegiatan Mendatang</h2>
              <div class="overflow-x-auto pb-4 scrollbar-hide">
                <div id="kegiatan-container" class="flex flex-nowrap space-x-6">
                  <?php
                  if ($db_available) {
                    $sql_kegiatan = "SELECT id, title, description, imageUrl, date, views FROM kegiatan WHERE tujuan_tampil = 'beranda' ORDER BY date DESC LIMIT 3"; // Ambil 3 kegiatan terbaru untuk beranda
                    $result_kegiatan = $conn->query($sql_kegiatan);

                    if ($result_kegiatan && $result_kegiatan->num_rows > 0) {
                      while($row = $result_kegiatan->fetch_assoc()) {
                        echo '<a href="kegiatan-detail.php?id=' . $row["id"] . '" class="flex w-[240px] flex-shrink-0 transition-transform duration-300 hover:scale-105 active:scale-95">';
                        echo '  <div class="bg-[#fffff0] p-4 rounded-lg shadow-lg text-center flex flex-col h-full w-full">';
                        echo '    <img src="' . htmlspecialchars($row["imageUrl"]) . '" alt="' . htmlspecialchars($row["title"]) . '" class="w-full h-64 mx-auto rounded-lg object-contain bg-gray-50 mb-4 border-2 border-hijautua">';
                        echo '    <div class="flex-grow flex flex-col justify-start">'; 
                        echo '      <h3 class="text-base font-bold mb-2 text-[#3b82f6]">' . htmlspecialchars($row["title"]) . '</h3>';
                        echo '      <p class="text-xs text-gray-600 mb-3 line-clamp-3">' . htmlspecialchars($row["description"]) . '</p>';
                        echo '    </div>';
                        echo '    <p class="text-xs font-semibold text-[#3b82f6] mt-auto pt-2 border-t border-gray-100/50">Lihat Detail &rarr;</p>';
                        echo '  </div>';
                        echo '</a>';
                      }
                    } else {
                      echo "<p>Tidak ada kegiatan mendatang.</p>";
                    }
                  } else {
                    echo '<p class="text-sm text-gray-600">Kegiatan tidak dapat dimuat: ' . htmlspecialchars($db_error_message) . '</p>';
                  }
                  ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Program Highlights -->
    <div class="container mx-auto px-4 py-16">
      <h2 class="text-3xl font-bold text-center mb-12 text-[#3b82f6]">Link Layanan Digital</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <!-- Program 1 -->
        <a href="https://pmb.unfari.ac.id/" class="block hover:scale-105 transition-transform duration-300">
          <div class="bg-[#dbeafe] p-6 rounded-lg shadow-lg h-full relative overflow-hidden">
            <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
            <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div> 
            <div class="relative z-10">
            <div class="text-[#3b82f6] text-4xl mb-4">📝</div>
            <h3 class="text-xl font-bold mb-2 text-[#3b82f6]">Pendaftaran Mahasiswa Baru</h3>
            <p class="text-[#3b82f6]">
              Informasi dan pendaftaran bagi calon mahasiswa baru.
            </p>
            </div>
          </div>
        </a>
        <!-- Program 2 -->
        <a href="https://mhs.unfari.ac.id/login" class="block hover:scale-105 transition-transform duration-300">
          <div class="bg-[#dbeafe] p-6 rounded-lg shadow-lg h-full relative overflow-hidden">
            <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
            <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div> 
            <div class="relative z-10">
            <div class="text-[#3b82f6] text-4xl mb-4">💻</div>
            <h3 class="text-xl font-bold mb-2 text-[#3b82f6]">Portal E-Learning Mahasiswa</h3>
            <p class="text-[#3b82f6]">
              Akses materi perkuliahan dan pembelajaran daring.
            </p>
            </div>
          </div>
        </a>
        <!-- Program 3 -->
        <a href="https://docs.google.com/forms/d/e/1FAIpQLSdE-Zui4sGELZRAEFJW8IAZvJDbZasbCdhqq4eD3rHLuKIoZw/viewform" class="block hover:scale-105 transition-transform duration-300">
          <div class="bg-[#dbeafe] p-6 rounded-lg shadow-lg h-full relative overflow-hidden">
            <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
            <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div> 
            <div class="relative z-10">
            <div class="text-[#3b82f6] text-4xl mb-4">📄</div>
            <h3 class="text-xl font-bold mb-2 text-[#3b82f6]">Pengajuan Skripsi Online</h3>
            <p class="text-[#3b82f6]">
              Sistem pengajuan judul dan bimbingan skripsi.
            </p>
            </div>
          </div>
        </a>
         <!-- Program 4 -->
        <a href="https://kknunfari.com/2025/" class="block hover:scale-105 transition-transform duration-300">
          <div class="bg-[#dbeafe] p-6 rounded-lg shadow-lg h-full relative overflow-hidden">
            <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
            <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div> 
            <div class="relative z-10">
            <div class="text-[#3b82f6] text-4xl mb-4">🏘️</div>
            <h3 class="text-xl font-bold mb-2 text-[#3b82f6]">Kegiatan KKN</h3>
            <p class="text-[#3b82f6]">
              Informasi dan dokumentasi kegiatan Kuliah Kerja Nyata.
            </p>
            </div>
          </div>
        </a>
      </div>
    </div>

    <?php include 'footer.php'; ?>

<script>
  // Active Navbar Logic
  document.addEventListener('DOMContentLoaded', function () {
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    
    const navLinks = document.querySelectorAll('#desktop-nav .nav-link-custom, #mobile-menu .nav-link-custom');
    const dropdownItems = document.querySelectorAll('.dropdown-item-custom');

    const tentangPages = ['tentang.php', 'struktur.php', 'sumberdaya.php'];
    const programPages = ['sistem-informasi.php', 'teknik-informatika.php'];
    const informasiPages = ['berita.php', 'kegiatan.php'];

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
  });
  // --- END: Navbar Logic ---

  // Memuat konten saat halaman siap
  document.addEventListener('DOMContentLoaded', () => {
    // Hero Slideshow
    const slides = document.querySelectorAll('#hero-section .hero-slide');
    if (slides.length > 1) {
      let currentSlide = 0;

      setInterval(() => {
        // Sembunyikan slide saat ini
        slides[currentSlide].classList.remove('opacity-100');
        slides[currentSlide].classList.add('opacity-0');

        currentSlide = (currentSlide + 1) % slides.length;

        // Tampilkan slide selanjutnya
        slides[currentSlide].classList.remove('opacity-0');
        slides[currentSlide].classList.add('opacity-100');
      }, 5000); // Ganti gambar setiap 5 detik
    }
  });
</script>
</body>
</html>