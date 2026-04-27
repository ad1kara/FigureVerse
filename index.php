<?php
// index.php — Halaman Home FigureVerse
$page_title = 'Home';
require_once 'config/db.php';
require_once 'includes/header.php';

// Ambil produk featured
$featured_sql = "SELECT p.*, c.name AS category_name
                 FROM products p
                 LEFT JOIN categories c ON p.category_id = c.id
                 WHERE p.is_featured = 1
                 ORDER BY p.created_at DESC
                 LIMIT 6";
$featured_result = $conn->query($featured_sql);

// Ambil semua kategori + jumlah produk
$cat_sql = "SELECT c.*, COUNT(p.id) AS product_count
            FROM categories c
            LEFT JOIN products p ON p.category_id = c.id
            GROUP BY c.id";
$cat_result = $conn->query($cat_sql);

// Hitung statistik
$total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$total_categories = $conn->query("SELECT COUNT(*) as total FROM categories")->fetch_assoc()['total'];
$total_brands = $conn->query("SELECT COUNT(DISTINCT brand) as total FROM products")->fetch_assoc()['total'];
?>

<!-- ===== HERO SECTION ===== -->
<section class="relative min-h-screen flex items-center overflow-hidden">

  <!-- Background grid pattern -->
  <div class="absolute inset-0 opacity-5"
       style="background-image: linear-gradient(rgba(200,0,0,0.5) 1px, transparent 1px),
                                linear-gradient(90deg, rgba(200,0,0,0.5) 1px, transparent 1px);
              background-size: 50px 50px;">
  </div>

  <!-- Radial glow -->
  <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 rounded-full opacity-10"
       style="background: radial-gradient(circle, #c80000 0%, transparent 70%); filter: blur(60px);">
  </div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
    <div class="grid lg:grid-cols-2 gap-12 items-center">

      <!-- Text Content -->
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-maroon-950 border border-maroon-800 mb-6">
          <span class="w-2 h-2 rounded-full bg-maroon-500 animate-pulse"></span>
          <span class="text-maroon-400 text-xs font-heading tracking-widest uppercase">Maroon Company Official Store</span>
        </div>

        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-black leading-tight mb-6">
          <span class="text-white">YOUR</span><br>
          <span class="text-maroon-500">UNIVERSE</span><br>
          <span class="text-white">STARTS</span><br>
          <span style="background: linear-gradient(135deg, #ff5555, #c80000); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">HERE.</span>
        </h1>

        <p class="font-body text-gray-400 text-lg leading-relaxed mb-8 max-w-lg">
          Koleksi action figure premium dari Marvel, DC, Anime, Star Wars, hingga Gundam.
          Setiap figur adalah karya seni yang layak untuk dipajang.
        </p>

        <div class="flex flex-wrap gap-4">
          <a href="catalog.php"
             class="btn-maroon px-8 py-3 rounded-xl font-heading font-bold text-white tracking-wide text-sm uppercase">
            <i class="fa-solid fa-rocket mr-2"></i>Jelajahi Koleksi
          </a>
          <a href="about.php"
             class="px-8 py-3 rounded-xl font-heading font-bold text-gray-300 tracking-wide text-sm uppercase border border-dark-500 hover:border-maroon-700 hover:text-white transition">
            Tentang Kami
          </a>
        </div>

        <!-- Stats -->
        <div class="flex gap-8 mt-12 pt-8 border-t border-dark-600">
          <div>
            <div class="font-display text-2xl font-bold text-maroon-500"><?= $total_products ?>+</div>
            <div class="text-gray-500 text-xs font-heading tracking-wide mt-1">Produk</div>
          </div>
          <div>
            <div class="font-display text-2xl font-bold text-maroon-500"><?= $total_categories ?></div>
            <div class="text-gray-500 text-xs font-heading tracking-wide mt-1">Kategori</div>
          </div>
          <div>
            <div class="font-display text-2xl font-bold text-maroon-500"><?= $total_brands ?>+</div>
            <div class="text-gray-500 text-xs font-heading tracking-wide mt-1">Brand</div>
          </div>
        </div>
      </div>

      <!-- Hero Visual -->
      <div class="hidden lg:flex justify-center relative">
        <div class="relative w-80 h-80">
          <!-- Rotating ring -->
          <div class="absolute inset-0 rounded-full border border-maroon-900 animate-spin" style="animation-duration: 20s;"></div>
          <div class="absolute inset-4 rounded-full border border-maroon-800 animate-spin" style="animation-duration: 15s; animation-direction: reverse;"></div>

          <!-- Center display -->
          <div class="absolute inset-8 rounded-full bg-dark-700 flex items-center justify-center border border-dark-500"
               style="box-shadow: 0 0 60px rgba(200,0,0,0.2);">
            <div class="text-center">
              <i class="fa-solid fa-shield-halved text-maroon-500 text-6xl mb-3" style="filter: drop-shadow(0 0 20px rgba(200,0,0,0.6));"></i>
              <div class="font-display text-xs text-maroon-700 tracking-widest">FIGUREVERSE</div>
            </div>
          </div>

          <!-- Orbiting dots -->
          <div class="absolute top-2 left-1/2 w-3 h-3 rounded-full bg-maroon-600 -translate-x-1/2 animate-float"></div>
          <div class="absolute bottom-4 right-4 w-2 h-2 rounded-full bg-maroon-800" style="animation: float 4s ease-in-out infinite;"></div>
        </div>
      </div>

    </div>
  </div>

  <!-- Bottom gradient fade -->
  <div class="absolute bottom-0 left-0 right-0 h-32"
       style="background: linear-gradient(transparent, #0a0a0f);"></div>
</section>

<!-- ===== KATEGORI ===== -->
<section class="py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-10">
      <p class="font-heading text-maroon-500 text-sm tracking-widest uppercase mb-2">Browse by Universe</p>
      <h2 class="font-display text-3xl font-bold text-white">KATEGORI</h2>
      <div class="section-line max-w-xs mx-auto mt-4"></div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
      <?php
      $cat_icons = [
        'marvel'    => ['icon' => 'fa-m', 'color' => '#ed1d24'],
        'dc-comics' => ['icon' => 'fa-bolt', 'color' => '#0476f2'],
        'anime'     => ['icon' => 'fa-star', 'color' => '#ff9900'],
        'star-wars' => ['icon' => 'fa-jedi', 'color' => '#ffe81f'],
        'gundam'    => ['icon' => 'fa-robot', 'color' => '#00aaff'],
      ];
      if ($cat_result && $cat_result->num_rows > 0):
        while ($cat = $cat_result->fetch_assoc()):
          $meta = $cat_icons[$cat['slug']] ?? ['icon' => 'fa-cubes', 'color' => '#c80000'];
      ?>
      <a href="catalog.php?category=<?= $cat['slug'] ?>"
         class="product-card rounded-2xl p-5 text-center group cursor-pointer">
        <div class="w-14 h-14 rounded-xl mx-auto mb-3 flex items-center justify-center"
             style="background: <?= $meta['color'] ?>20; border: 1px solid <?= $meta['color'] ?>40;">
          <i class="fa-solid <?= $meta['icon'] ?> text-xl" style="color: <?= $meta['color'] ?>"></i>
        </div>
        <div class="font-heading font-semibold text-white text-sm group-hover:text-maroon-400 transition">
          <?= htmlspecialchars($cat['name']) ?>
        </div>
        <div class="text-gray-500 text-xs mt-1"><?= $cat['product_count'] ?> produk</div>
      </a>
      <?php endwhile; endif; ?>
    </div>
  </div>
</section>

<!-- ===== FEATURED PRODUCTS ===== -->
<section class="py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between mb-10">
      <div>
        <p class="font-heading text-maroon-500 text-sm tracking-widest uppercase mb-2">Pilihan Editor</p>
        <h2 class="font-display text-3xl font-bold text-white">FEATURED</h2>
        <div class="section-line max-w-xs mt-4"></div>
      </div>
      <a href="catalog.php" class="hidden sm:flex items-center gap-2 text-maroon-400 hover:text-maroon-300 font-heading text-sm transition">
        Lihat Semua <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php
      if ($featured_result && $featured_result->num_rows > 0):
        while ($p = $featured_result->fetch_assoc()):
      ?>
      <a href="detail.php?id=<?= $p['id'] ?>" class="product-card rounded-2xl overflow-hidden block group">
        <!-- Image -->
        <div class="relative h-52 overflow-hidden">
          <img src="<?= htmlspecialchars($p['image_url'] ?: 'https://via.placeholder.com/600x400/111118/c80000?text=No+Image') ?>"
               alt="<?= htmlspecialchars($p['name']) ?>"
               class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
               onerror="this.src='https://via.placeholder.com/600x400/111118/c80000?text=FigureVerse'">
          <div class="absolute top-3 left-3">
            <span class="badge-featured text-white text-xs px-2 py-1 rounded-full">
              ★ Featured
            </span>
          </div>
          <div class="absolute top-3 right-3 bg-dark-800 bg-opacity-80 text-gray-300 text-xs px-2 py-1 rounded-full font-body">
            <?= htmlspecialchars($p['scale'] ?? '') ?>
          </div>
        </div>

        <!-- Content -->
        <div class="p-5">
          <div class="text-maroon-500 text-xs font-heading tracking-wide uppercase mb-1">
            <?= htmlspecialchars($p['category_name'] ?? '') ?>
          </div>
          <h3 class="font-heading font-semibold text-white text-base mb-1 group-hover:text-maroon-300 transition leading-tight">
            <?= htmlspecialchars($p['name']) ?>
          </h3>
          <div class="text-gray-500 text-xs mb-3 font-body"><?= htmlspecialchars($p['brand'] ?? '') ?></div>

          <div class="flex items-center justify-between">
            <span class="font-display text-maroon-400 font-bold text-sm">
              <?= formatRupiah($p['price']) ?>
            </span>
            <span class="text-xs text-gray-500 font-body">
              Stok: <?= $p['stock'] ?>
            </span>
          </div>
        </div>
      </a>
      <?php endwhile; else: ?>
      <div class="col-span-3 text-center py-12 text-gray-500">
        <i class="fa-solid fa-box-open text-4xl mb-3"></i>
        <p>Belum ada produk featured.</p>
      </div>
      <?php endif; ?>
    </div>

    <!-- Mobile: lihat semua -->
    <div class="text-center mt-8 sm:hidden">
      <a href="catalog.php" class="btn-maroon px-6 py-2 rounded-lg font-heading text-white text-sm font-semibold inline-block">
        Lihat Semua Produk
      </a>
    </div>
  </div>
</section>

<!-- ===== WHY US ===== -->
<section class="py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="rounded-3xl p-8 sm:p-12"
         style="background: linear-gradient(135deg, #111118, #1a1a24); border: 1px solid rgba(200,0,0,0.15);">
      <div class="text-center mb-10">
        <h2 class="font-display text-3xl font-bold text-white mb-2">KENAPA FIGUREVERSE?</h2>
        <div class="section-line max-w-xs mx-auto"></div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
        $features = [
          ['icon' => 'fa-certificate', 'title' => '100% Authentic', 'desc' => 'Semua produk bersertifikat original dari distributor resmi'],
          ['icon' => 'fa-truck-fast', 'title' => 'Fast Shipping', 'desc' => 'Pengiriman aman dengan bubble wrap premium ke seluruh Indonesia'],
          ['icon' => 'fa-headset', 'title' => 'CS 24/7', 'desc' => 'Tim customer service siap membantu kapan saja'],
          ['icon' => 'fa-rotate-left', 'title' => 'Easy Return', 'desc' => '14 hari pengembalian jika produk tidak sesuai'],
        ];
        foreach ($features as $f):
        ?>
        <div class="text-center p-4">
          <div class="w-14 h-14 rounded-2xl bg-maroon-950 border border-maroon-800 flex items-center justify-center mx-auto mb-4">
            <i class="fa-solid <?= $f['icon'] ?> text-maroon-500 text-xl"></i>
          </div>
          <h3 class="font-heading font-bold text-white mb-2"><?= $f['title'] ?></h3>
          <p class="text-gray-500 text-sm font-body"><?= $f['desc'] ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>