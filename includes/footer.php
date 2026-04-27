<?php // includes/footer.php ?>

<!-- ===== FOOTER ===== -->
<footer class="mt-20 border-t border-dark-600">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

      <!-- Brand -->
      <div class="md:col-span-1">
        <div class="flex items-center gap-2 mb-4">
          <div class="w-9 h-9 rounded-lg bg-maroon-700 flex items-center justify-center">
            <i class="fa-solid fa-shield-halved text-white text-sm"></i>
          </div>
          <span class="font-display text-lg font-bold text-white">Figure<span class="text-maroon-500">Verse</span></span>
        </div>
        <p class="text-gray-400 text-sm leading-relaxed font-body">
          Premium action figure store by Maroon Company. Koleksi terbaik untuk kolektor sejati.
        </p>
        <div class="flex gap-3 mt-4">
          <a href="#" class="w-8 h-8 rounded-full bg-dark-600 flex items-center justify-center text-gray-400 hover:text-maroon-400 hover:bg-dark-500 transition">
            <i class="fab fa-instagram text-xs"></i>
          </a>
          <a href="#" class="w-8 h-8 rounded-full bg-dark-600 flex items-center justify-center text-gray-400 hover:text-maroon-400 hover:bg-dark-500 transition">
            <i class="fab fa-twitter text-xs"></i>
          </a>
          <a href="#" class="w-8 h-8 rounded-full bg-dark-600 flex items-center justify-center text-gray-400 hover:text-maroon-400 hover:bg-dark-500 transition">
            <i class="fab fa-tiktok text-xs"></i>
          </a>
        </div>
      </div>

      <!-- Quick Links -->
      <div>
        <h4 class="font-heading font-semibold text-white text-sm tracking-widest uppercase mb-4">Navigasi</h4>
        <ul class="space-y-2">
          <li><a href="/figureverse/index.php" class="text-gray-400 hover:text-maroon-400 text-sm transition">Home</a></li>
          <li><a href="/figureverse/catalog.php" class="text-gray-400 hover:text-maroon-400 text-sm transition">Katalog Produk</a></li>
          <li><a href="/figureverse/about.php" class="text-gray-400 hover:text-maroon-400 text-sm transition">Tentang Kami</a></li>
          <li><a href="/figureverse/admin/index.php" class="text-gray-400 hover:text-maroon-400 text-sm transition">Admin Panel</a></li>
        </ul>
      </div>

      <!-- Kategori -->
      <div>
        <h4 class="font-heading font-semibold text-white text-sm tracking-widest uppercase mb-4">Kategori</h4>
        <ul class="space-y-2">
          <li><a href="/figureverse/catalog.php?category=marvel" class="text-gray-400 hover:text-maroon-400 text-sm transition">Marvel</a></li>
          <li><a href="/figureverse/catalog.php?category=dc-comics" class="text-gray-400 hover:text-maroon-400 text-sm transition">DC Comics</a></li>
          <li><a href="/figureverse/catalog.php?category=anime" class="text-gray-400 hover:text-maroon-400 text-sm transition">Anime</a></li>
          <li><a href="/figureverse/catalog.php?category=star-wars" class="text-gray-400 hover:text-maroon-400 text-sm transition">Star Wars</a></li>
          <li><a href="/figureverse/catalog.php?category=gundam" class="text-gray-400 hover:text-maroon-400 text-sm transition">Gundam</a></li>
        </ul>
      </div>

      <!-- Kontak -->
      <div>
        <h4 class="font-heading font-semibold text-white text-sm tracking-widest uppercase mb-4">Kontak</h4>
        <ul class="space-y-3">
          <li class="flex items-start gap-2 text-gray-400 text-sm">
            <i class="fa-solid fa-location-dot text-maroon-500 mt-0.5"></i>
            <span>Jl. Koleksi Utama No.42,<br>Jakarta Selatan, 12345</span>
          </li>
          <li class="flex items-center gap-2 text-gray-400 text-sm">
            <i class="fa-solid fa-phone text-maroon-500"></i>
            <span>+62 812-3456-7890</span>
          </li>
          <li class="flex items-center gap-2 text-gray-400 text-sm">
            <i class="fa-solid fa-envelope text-maroon-500"></i>
            <span>hello@figureverse.id</span>
          </li>
        </ul>
      </div>
    </div>

    <!-- Bottom bar -->
    <div class="section-line mt-8"></div>
    <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-2">
      <p class="text-gray-500 text-xs font-body">
        &copy; <?= date('Y') ?> FigureVerse · Maroon Company. All rights reserved.
      </p>
      <p class="text-gray-600 text-xs font-body">
        Teknologi Web — Universitas Teknologi Padang
      </p>
    </div>
  </div>
</footer>

</body>
</html>