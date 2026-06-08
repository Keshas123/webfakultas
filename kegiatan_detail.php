<?php
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Update jumlah viewer
$conn->query("UPDATE kegiatan SET views = views + 1 WHERE id = $id");

// Ambil data kegiatan lengkap
$stmt = $conn->prepare("SELECT * FROM kegiatan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$activity = $result->fetch_assoc();

if (!$activity) {
    die("Kegiatan tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($activity['title']); ?> - FTI Unfari</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #fffff0; }
        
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
<body class="bg-[#fffff0] font-sans">
    <div class="container mx-auto px-4 py-16">
        <a href="kegiatan.php" class="text-blue-600 hover:underline mb-8 inline-block">
            &larr; Kembali ke Daftar Kegiatan
        </a>

        <article class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Header Gambar -->
            <?php if ($activity['imageUrl']): ?>
                <img src="<?php echo htmlspecialchars($activity['imageUrl']); ?>" class="w-full h-[400px] object-cover">
            <?php endif; ?>

            <div class="p-8 md:p-12">
                <!-- Meta Data -->
                <div class="flex items-center text-sm text-gray-500 mb-6 space-x-4">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <?php echo date('d F Y', strtotime($activity['date'])); ?>
                    </span>
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <?php echo $activity['views']; ?> Dilihat
                    </span>
                </div>

                <!-- Judul -->
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-8 leading-tight">
                    <?php echo htmlspecialchars($activity['title']); ?>
                </h1>

                <!-- Isi Konten -->
                <div class="prose prose-blue max-w-none text-gray-700 leading-relaxed space-y-4">
                    <?php echo nl2br(htmlspecialchars($activity['description'])); ?>
                </div>
            </div>
            
            <!-- Footer Artikel -->
            <div class="p-8 bg-gray-50 border-t flex justify-between items-center">
                <p class="text-sm text-gray-500">Bagikan kegiatan ini:</p>
                <div class="flex space-x-2">
                    <!-- Contoh link sosial media -->
                    <button class="p-2 bg-blue-100 text-blue-600 rounded-full hover:bg-blue-200 transition">FB</button>
                    <button class="p-2 bg-blue-100 text-blue-600 rounded-full hover:bg-blue-200 transition">WA</button>
                </div>
            </div>
        </article>
    </div>
</body>
</html>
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