<?php
require_once __DIR__ . '/config.php';

$options = [];
$message_status = ''; // For success/error messages

if (isset($conn) && !$conn->connect_error) {
    $res = $conn->query("SELECT option_name, option_value FROM site_options WHERE option_name IN ('contact_address', 'contact_email', 'contact_phone', 'contact_map_embed')");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $options[$row['option_name']] = $row['option_value'];
        }
    }
}

// Bagian ini berjalan saat pengunjung menekan tombol "Kirim Pesan"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Membersihkan teks input agar aman dari hacker (Sanitasi)
    $name = trim($_POST["name"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $subject = trim($_POST["subject"] ?? '');
    $message = trim($_POST["message"] ?? '');

    // Validasi: Pastikan email benar dan kolom tidak kosong
    if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($subject) || empty($message)) {
        $message_status = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded" role="alert"><p>Harap isi semua kolom dengan benar.</p></div>';
    } else {
        $to = $options['contact_email'] ?? 'admin@example.com'; // Email tujuan (diambil dari database)
        $email_subject = "Pesan dari Website FTI: " . htmlspecialchars($subject);
        
        $email_body = "Anda menerima pesan baru dari formulir kontak website.\n\n";
        $email_body .= "Nama: " . htmlspecialchars($name) . "\n";
        $email_body .= "Email: " . htmlspecialchars($email) . "\n\n";
        $email_body .= "Pesan:\n" . htmlspecialchars($message) . "\n";
        
        $headers = "From: " . htmlspecialchars($name) . " <" . htmlspecialchars($email) . ">";

        // Menyimpan salinan pesan ke database agar admin bisa melihatnya di dashboard
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");

        if ($stmt) {
            $stmt->bind_param("ssss", $name, $email, $subject, $message);
            if ($stmt->execute()) {
                @mail($to, $email_subject, $email_body, $headers); // Mencoba mengirim notifikasi email
                $message_status = '<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded" role="alert"><p>Pesan Anda berhasil terkirim. Terima kasih!</p></div>';
            } else {
                $message_status = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded" role="alert"><p>Maaf, terjadi kesalahan saat menyimpan pesan.</p></div>';
            }
            $stmt->close();
        } else {
            $message_status = '<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded" role="alert"><p>Maaf, terjadi kesalahan teknis. Tabel pesan belum tersedia di database.</p></div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kontak - Fakultas Teknologi Informasi</title>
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
    <style>
      /* Menghilangkan celah default pada iframe */
      #map-wrapper iframe {
        display: block;
        width: 100% !important;
        height: 100% !important;
        border: none;
      }
      body { font-family: 'Poppins', sans-serif; }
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
            <a href="kontak.php" class="font-bold text-emas transition duration-300">Kontak</a>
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
          <a href="kontak.php" class="block font-bold text-emas transition duration-300">Kontak</a>
        </div>
      </div>
    </nav>

    <!-- Header Section -->
    <div class="bg-hijautua text-krem py-16">
      <div class="container mx-auto px-4 text-center">
        <h1 class="text-3xl md:text-4xl font-bold mb-8 text-[#fffff0]">Kontak</h1>
        <div class="bg-[#dbeafe] rounded-lg shadow-lg p-8 relative overflow-hidden"> 
          <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
          <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
          <div class="relative z-10">
            <h2 class="text-2xl font-bold mb-4 text-hijautua">Hubungi Kami</h2>
            <p class="text-gray-600 mb-6">Hubungi kami untuk informasi lebih lanjut.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Contact Section -->
    <div class="container mx-auto px-4 py-16">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Contact Form -->
        <div class="bg-[#dbeafe] rounded-lg shadow-lg p-8 relative overflow-hidden"> 
          <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
          <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
          <div class="relative z-10">
            <h2 class="text-2xl font-bold text-[#3b82f6] mb-6">Kirim Pesan</h2>

            <?php echo $message_status; ?>

            <form method="POST" action="kontak.php">
              <div class="mb-4">
                <label for="name" class="block font-medium mb-2 text-[#3b82f6]">Nama</label>
                <input type="text" id="name" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-hijautua bg-[#fffff0] text-[#3b82f6]" />
              </div>
              <div class="mb-4">
                <label for="email" class="block font-medium mb-2 text-[#3b82f6]">Email</label>
                <input type="email" id="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-hijautua bg-[#fffff0] text-[#3b82f6]" />
              </div>
              <div class="mb-4">
                <label for="subject" class="block font-medium mb-2 text-[#3b82f6]">Subjek</label>
                <input type="text" id="subject" name="subject" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-hijautua bg-[#fffff0] text-[#3b82f6]" />
              </div>
              <div class="mb-6">
                <label for="message" class="block font-medium mb-2 text-[#3b82f6]">Pesan</label>
                <textarea id="message" name="message" rows="4" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-hijautua bg-[#fffff0] text-[#3b82f6]"></textarea>
              </div>
              <button type="submit" class="bg-emas text-hijautua px-6 py-3 rounded-lg hover:bg-krem hover:text-hijautua transition duration-300">Kirim Pesan</button>
            </form>
          </div>
        </div>

        <!-- Contact Info -->
        <div class="bg-[#dbeafe] rounded-lg shadow-lg p-8 mb-6 relative overflow-hidden"> 
          <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
          <div class="absolute inset-0" style="background-image: url('assets/batik-baru.jpg'); background-size: cover; opacity: 0.1;"></div>
          <div class="relative z-10">
            <h2 class="text-2xl font-bold text-[#3b82f6] mb-6">Informasi Kontak</h2>
            <div class="space-y-6">
              <div class="flex items-start space-x-4">
                <div class="text-2xl">📍</div>
                <div>
                  <h3 class="font-bold text-[#3b82f6]">Alamat</h3>
                  <a href="https://maps.app.goo.gl/yourmaplink" target="_blank" class="text-gray-600 hover:text-hijautua"><?php echo htmlspecialchars($options['contact_address'] ?? 'Alamat belum diatur.'); ?></a>
                </div>
              </div>
              <div class="flex items-start space-x-4">
                <div class="text-2xl">✉️</div>
                <div>
                  <h3 class="font-bold text-[#3b82f6]">Email</h3>
                  <p class="text-gray-600"><?php echo htmlspecialchars($options['contact_email'] ?? 'Email belum diatur.'); ?></p>
                </div>
              </div>
              <div class="flex items-start space-x-4">
                <div class="text-2xl">📞</div>
                <div>
                  <h3 class="font-bold text-[#3b82f6]">Telepon</h3>
                  <p class="text-gray-600"><?php echo htmlspecialchars($options['contact_phone'] ?? 'Nomor telepon belum diatur.'); ?></p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Map Section -->
      <div class="mt-16">
        <h2 class="text-3xl font-bold text-center mb-8 text-[#3b82f6]">Lokasi Kami</h2>
        <div id="map-wrapper" class="w-full h-80 md:h-[500px] overflow-hidden">
          <?php echo $options['contact_map_embed'] ?? '<div class="w-full h-full bg-gray-300 flex items-center justify-center text-gray-600">Peta belum diatur.</div>'; ?>
        </div>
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