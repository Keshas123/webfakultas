<?php
// footer.php

// Pastikan $site_options sudah ada, jika tidak, fetch dari DB.
// Ini untuk menghindari query berulang jika file yang meng-include sudah fetch data.
if (!isset($site_options)) {
    // Pastikan config di-include sekali saja
    if (!defined('CONFIG_INCLUDED')) {
        require_once __DIR__ . '/config.php';
        define('CONFIG_INCLUDED', true);
    }
    
    $site_options = [];
    if (isset($conn) && !$conn->connect_error) {
        $res_options = $conn->query("SELECT option_name, option_value FROM site_options WHERE option_name IN ('contact_address', 'contact_email', 'contact_phone', 'contact_instagram', 'contact_tiktok', 'contact_map_embed')");
        if ($res_options) {
            while ($row = $res_options->fetch_assoc()) {
                $site_options[$row['option_name']] = $row['option_value'];
            }
        }
    }
}
?>
<footer class="bg-hijautua text-krem py-8"> <!-- Ganti bg-hijautua & text-krem untuk warna Footer -->
      <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <!-- Kontak dan Media Sosial -->
          <div>
            <h4 class="text-xl font-bold mb-4 text-[#fffff0]">Kontak Kami</h4>
            <p class="text-[#fffff0] mb-2"><strong>Email:</strong> <?php echo htmlspecialchars($site_options['contact_email'] ?? 'email@unfari.ac.id'); ?></p>
            <p class="text-[#fffff0] mb-4"><strong>Telp:</strong> <?php echo htmlspecialchars($site_options['contact_phone'] ?? '(022) 123456'); ?></p>
            
            <h4 class="text-xl font-bold mb-4 text-[#fffff0]">Alamat</h4>
            <p class="text-[#fffff0] mb-4"><?php echo htmlspecialchars($site_options['contact_address'] ?? 'Alamat belum diatur.'); ?></p>
    
            <h4 class="text-xl font-bold mb-4 text-[#fffff0]">Media Sosial</h4>
            <div class="flex space-x-4">
              <a href="<?php echo htmlspecialchars($site_options['contact_instagram'] ?? '#'); ?>" target="_blank" class="text-[#fffff0] hover:text-emas transition duration-300">Instagram</a>
              <a href="<?php echo htmlspecialchars($site_options['contact_tiktok'] ?? '#'); ?>" target="_blank" class="text-[#fffff0] hover:text-emas transition duration-300">TikTok</a>
            </div>
          </div>
    
          <!-- Alamat dan Peta -->
          <div>
            <h4 class="text-xl font-bold mb-4 text-[#fffff0]">Lokasi Kami di Peta</h4>
            <div id="footer-map-wrapper" class="w-full h-48 overflow-hidden"> 
              <!-- Latar belakang batik. Ganti 'assets/batik-baru.jpg' dengan path gambar Anda. -->
              <?php echo $site_options['contact_map_embed'] ?? '<div class="w-full h-full bg-gray-300 flex items-center justify-center text-gray-600">Peta belum diatur.</div>'; ?>
            </div>
          </div>
        </div>
        <div class="border-t border-emas mt-8 pt-8 text-center">
          <p class="text-[#fffff0]">&copy; <?php echo date('Y'); ?> Fakultas Teknologi Informasi Universitas Al-Ghifari. All rights reserved.</p>
        </div>
      </div>
    </footer>