<?php
// catalog.php — Halaman Katalog Produk
$page_title = 'Katalog';
require_once 'config/db.php';
require_once 'includes/header.php';

// Filter & Search
$search    = isset($_GET['search']) ? esc($conn, $_GET['search']) : '';
$category  = isset($_GET['category']) ? esc($conn, $_GET['category']) : '';
$sort      = isset($_GET['sort']) ? esc($conn, $_GET['sort']) : 'newest';
$page      = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$per_page  = 9;
$offset    = ($page - 1) * $per_page;

// Build WHERE clause
$where = "WHERE 1=1";
if ($search)   $where .= " AND p.name LIKE '%$search%'";
if ($category) $where .= " AND c.slug = '$category'";

// Sort
$order_by = match($sort) {
  'price_asc'  => 'p.price ASC',
  'price_desc' => 'p.price DESC',
  'name_asc'   => 'p.name ASC',
  default      => 'p.created_at DESC',
};

// Hitung total
$count_sql = "SELECT COUNT(*) as total FROM products p LEFT JOIN categories c ON p.category_id = c.id $where";
$total_count = $conn->query($count_sql)->fetch_assoc()['total'];
$total_pages = ceil($total_count / $per_page);

// Query produk
$sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        $where
        ORDER BY $order_by
        LIMIT $per_page OFFSET $offset";
$result = $conn->query($sql);

// Kategori untuk filter sidebar
$categories = $conn->query("SELECT c.*, COUNT(p.id) AS product_count FROM categories c LEFT JOIN products p ON p.category_id = c.id GROUP BY c.id");

// Build query string for pagination
$params = ['search' => $search, 'category' => $category, 'sort' => $sort];
$base_url = 'catalog.php?' . http_build_query(array_filter($params));
?>

<!-- Page Header -->
<div class="py-10" style="background: linear-gradient(180deg, rgba(200,0,0,0.05) 0%, transparent 100%);">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <p class="font-heading text-maroon-500 text-sm tracking-widest uppercase mb-1">Temukan Koleksimu</p>
    <h1 class="font-display text-4xl font-bold text-white">KATALOG PRODUK</h1>
    <div class="section-line max-w-xs mt-3"></div>
  </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">

  <!-- Search & Sort Bar -->
  <form method="GET" action="catalog.php" class="flex flex-col sm:flex-row gap-3 mb-8">
    <div class="flex-1 relative">
      <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm"></i>
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
             placeholder="Cari action figure..."
             class="w-full bg-dark-700 border border-dark-500 text-white rounded-xl pl-10 pr-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition placeholder-gray-600">
    </div>
    <?php if ($category): ?>
      <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
    <?php endif; ?>
    <select name="sort"
            class="bg-dark-700 border border-dark-500 text-gray-300 rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition">
      <option value="newest" <?= $sort==='newest' ? 'selected' : '' ?>>Terbaru</option>
      <option value="price_asc" <?= $sort==='price_asc' ? 'selected' : '' ?>>Harga Terendah</option>
      <option value="price_desc" <?= $sort==='price_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
      <option value="name_asc" <?= $sort==='name_asc' ? 'selected' : '' ?>>Nama A-Z</option>
    </select>
    <button type="submit" class="btn-maroon px-6 py-3 rounded-xl text-white font-heading font-semibold text-sm">
      <i class="fa-solid fa-filter mr-1"></i> Filter
    </button>
  </form>

  <div class="flex flex-col lg:flex-row gap-8">

    <!-- ===== SIDEBAR FILTER ===== -->
    <aside class="lg:w-56 flex-shrink-0">
      <div class="product-card rounded-2xl p-5 sticky top-20">
        <h3 class="font-heading font-semibold text-white text-sm tracking-widest uppercase mb-4">Kategori</h3>
        <ul class="space-y-1">
          <li>
            <a href="catalog.php<?= $sort ? '?sort='.$sort : '' ?>"
               class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition
                      <?= !$category ? 'bg-maroon-900 text-maroon-300 font-semibold' : 'text-gray-400 hover:text-white hover:bg-dark-600' ?>">
              <span>Semua</span>
              <span class="text-xs opacity-60"><?= $total_count ?></span>
            </a>
          </li>
          <?php
          if ($categories && $categories->num_rows > 0):
            $categories->data_seek(0);
            while ($cat = $categories->fetch_assoc()):
          ?>
          <li>
            <a href="catalog.php?category=<?= $cat['slug'] ?><?= $sort ? '&sort='.$sort : '' ?>"
               class="flex items-center justify-between px-3 py-2 rounded-lg text-sm transition
                      <?= $category === $cat['slug'] ? 'bg-maroon-900 text-maroon-300 font-semibold' : 'text-gray-400 hover:text-white hover:bg-dark-600' ?>">
              <span><?= htmlspecialchars($cat['name']) ?></span>
              <span class="text-xs opacity-60"><?= $cat['product_count'] ?></span>
            </a>
          </li>
          <?php endwhile; endif; ?>
        </ul>
      </div>
    </aside>

    <!-- ===== PRODUCT GRID ===== -->
    <div class="flex-1">
      <!-- Result info -->
      <div class="flex items-center justify-between mb-5">
        <p class="text-gray-500 text-sm font-body">
          Menampilkan <span class="text-white font-semibold"><?= $total_count ?></span> produk
          <?= $search ? 'untuk "<span class="text-maroon-400">'.htmlspecialchars($search).'</span>"' : '' ?>
          <?= $category ? 'di kategori "<span class="text-maroon-400">'.htmlspecialchars($category).'</span>"' : '' ?>
        </p>
        <?php if ($search || $category): ?>
        <a href="catalog.php" class="text-maroon-500 hover:text-maroon-400 text-xs font-body transition">
          <i class="fa-solid fa-xmark mr-1"></i>Reset Filter
        </a>
        <?php endif; ?>
      </div>

      <?php if ($result && $result->num_rows > 0): ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
        <?php while ($p = $result->fetch_assoc()): ?>
        <a href="detail.php?id=<?= $p['id'] ?>" class="product-card rounded-2xl overflow-hidden block group">
          <!-- Image -->
          <div class="relative h-48 overflow-hidden bg-dark-600">
            <img src="<?= htmlspecialchars($p['image_url'] ?: 'https://via.placeholder.com/600x400/111118/c80000?text=No+Image') ?>"
                 alt="<?= htmlspecialchars($p['name']) ?>"
                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                 onerror="this.src='https://via.placeholder.com/600x400/111118/c80000?text=FigureVerse'">

            <?php if ($p['is_featured']): ?>
            <div class="absolute top-2 left-2">
              <span class="badge-featured text-white text-xs px-2 py-0.5 rounded-full">★</span>
            </div>
            <?php endif; ?>

            <?php if ($p['stock'] == 0): ?>
            <div class="absolute inset-0 bg-dark-900 bg-opacity-70 flex items-center justify-center">
              <span class="font-heading font-bold text-gray-400 tracking-widest text-sm uppercase">Habis</span>
            </div>
            <?php endif; ?>

            <div class="absolute bottom-2 right-2 bg-dark-800 bg-opacity-80 text-gray-400 text-xs px-2 py-0.5 rounded-full">
              <?= htmlspecialchars($p['scale'] ?? '') ?>
            </div>
          </div>

          <!-- Info -->
          <div class="p-4">
            <div class="text-maroon-500 text-xs font-heading tracking-wide uppercase mb-1">
              <?= htmlspecialchars($p['category_name'] ?? '') ?>
            </div>
            <h3 class="font-heading font-semibold text-white text-sm mb-1 group-hover:text-maroon-300 transition leading-snug line-clamp-2">
              <?= htmlspecialchars($p['name']) ?>
            </h3>
            <div class="text-gray-500 text-xs mb-3 font-body"><?= htmlspecialchars($p['brand'] ?? '') ?></div>
            <div class="flex items-center justify-between">
              <span class="font-display text-maroon-400 font-bold text-sm"><?= formatRupiah($p['price']) ?></span>
              <span class="text-xs <?= $p['stock'] > 5 ? 'text-green-600' : ($p['stock'] > 0 ? 'text-yellow-600' : 'text-red-700') ?> font-body">
                <?= $p['stock'] > 5 ? 'Tersedia' : ($p['stock'] > 0 ? 'Sisa '.$p['stock'] : 'Habis') ?>
              </span>
            </div>
          </div>
        </a>
        <?php endwhile; ?>
      </div>

      <!-- Pagination -->
      <?php if ($total_pages > 1): ?>
      <div class="flex justify-center items-center gap-2 mt-10">
        <?php if ($page > 1): ?>
        <a href="<?= $base_url ?>&page=<?= $page-1 ?>"
           class="w-9 h-9 rounded-lg bg-dark-700 border border-dark-500 flex items-center justify-center text-gray-400 hover:text-white hover:border-maroon-700 transition">
          <i class="fa-solid fa-chevron-left text-xs"></i>
        </a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="<?= $base_url ?>&page=<?= $i ?>"
           class="w-9 h-9 rounded-lg flex items-center justify-center text-sm font-heading font-semibold transition
                  <?= $i === $page ? 'bg-maroon-700 text-white' : 'bg-dark-700 border border-dark-500 text-gray-400 hover:text-white hover:border-maroon-700' ?>">
          <?= $i ?>
        </a>
        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
        <a href="<?= $base_url ?>&page=<?= $page+1 ?>"
           class="w-9 h-9 rounded-lg bg-dark-700 border border-dark-500 flex items-center justify-center text-gray-400 hover:text-white hover:border-maroon-700 transition">
          <i class="fa-solid fa-chevron-right text-xs"></i>
        </a>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <?php else: ?>
      <div class="text-center py-20">
        <i class="fa-solid fa-box-open text-5xl text-gray-700 mb-4"></i>
        <h3 class="font-heading text-xl text-gray-400 mb-2">Produk Tidak Ditemukan</h3>
        <p class="text-gray-600 text-sm font-body mb-6">Coba kata kunci atau filter yang berbeda.</p>
        <a href="catalog.php" class="btn-maroon px-6 py-2 rounded-lg text-white font-heading text-sm inline-block">Reset</a>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>