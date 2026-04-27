<?php
// detail.php — Halaman Detail Produk
require_once 'config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    header('Location: catalog.php');
    exit;
}

$sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.id = $id";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    header('Location: catalog.php');
    exit;
}

$p = $result->fetch_assoc();
$page_title = $p['name'];

// Produk related (same category, exclude current)
$related_sql = "SELECT p.*, c.name AS category_name FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.category_id = {$p['category_id']} AND p.id != $id
                LIMIT 4";
$related = $conn->query($related_sql);

require_once 'includes/header.php';
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

  <!-- Breadcrumb -->
  <nav class="flex items-center gap-2 text-sm font-body mb-8">
    <a href="index.php" class="text-gray-500 hover:text-maroon-400 transition">Home</a>
    <i class="fa-solid fa-chevron-right text-gray-700 text-xs"></i>
    <a href="catalog.php" class="text-gray-500 hover:text-maroon-400 transition">Katalog</a>
    <i class="fa-solid fa-chevron-right text-gray-700 text-xs"></i>
    <a href="catalog.php?category=<?= $p['category_slug'] ?>" class="text-gray-500 hover:text-maroon-400 transition">
      <?= htmlspecialchars($p['category_name'] ?? '') ?>
    </a>
    <i class="fa-solid fa-chevron-right text-gray-700 text-xs"></i>
    <span class="text-maroon-400"><?= htmlspecialchars($p['name']) ?></span>
  </nav>

  <!-- Product Detail -->
  <div class="grid lg:grid-cols-2 gap-10 mb-16">

    <!-- Image -->
    <div>
      <div class="rounded-3xl overflow-hidden bg-dark-700 border border-dark-600"
           style="box-shadow: 0 0 60px rgba(200,0,0,0.1);">
        <img src="<?= htmlspecialchars($p['image_url'] ?: 'https://via.placeholder.com/600x400/111118/c80000?text=No+Image') ?>"
             alt="<?= htmlspecialchars($p['name']) ?>"
             class="w-full h-80 sm:h-96 object-cover"
             onerror="this.src='https://via.placeholder.com/600x400/111118/c80000?text=FigureVerse'">
      </div>

      <?php if ($p['is_featured']): ?>
      <div class="mt-4 flex items-center gap-2 px-4 py-2 bg-maroon-950 border border-maroon-800 rounded-xl w-fit">
        <i class="fa-solid fa-star text-maroon-500 text-xs"></i>
        <span class="text-maroon-400 text-xs font-heading tracking-wide">Editor's Choice — Featured Product</span>
      </div>
      <?php endif; ?>
    </div>

    <!-- Info -->
    <div>
      <div class="text-maroon-500 text-xs font-heading tracking-widest uppercase mb-2">
        <?= htmlspecialchars($p['category_name'] ?? '') ?>
      </div>
      <h1 class="font-display text-2xl sm:text-3xl font-bold text-white leading-tight mb-2">
        <?= htmlspecialchars($p['name']) ?>
      </h1>
      <div class="text-gray-500 text-sm font-body mb-6">by <?= htmlspecialchars($p['brand'] ?? 'Unknown') ?></div>

      <!-- Price -->
      <div class="mb-6">
        <span class="font-display text-3xl font-bold text-maroon-400">
          <?= formatRupiah($p['price']) ?>
        </span>
      </div>

      <!-- Specs -->
      <div class="grid grid-cols-2 gap-3 mb-6">
        <?php
        $specs = [
          ['label' => 'Skala',     'value' => $p['scale'] ?: '-',   'icon' => 'fa-ruler'],
          ['label' => 'Brand',     'value' => $p['brand'] ?: '-',   'icon' => 'fa-tag'],
          ['label' => 'Stok',      'value' => $p['stock'].' pcs',   'icon' => 'fa-boxes-stacked'],
          ['label' => 'Kategori',  'value' => $p['category_name'],'icon' => 'fa-layer-group'],
        ];
        foreach ($specs as $s):
        ?>
        <div class="bg-dark-700 border border-dark-600 rounded-xl p-3">
          <div class="flex items-center gap-2 text-gray-500 text-xs font-body mb-1">
            <i class="fa-solid <?= $s['icon'] ?> text-maroon-700"></i>
            <?= $s['label'] ?>
          </div>
          <div class="font-heading font-semibold text-white text-sm">
            <?= htmlspecialchars($s['value'] ?? '-') ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Stock badge -->
      <div class="mb-6">
        <?php if ($p['stock'] > 10): ?>
          <span class="inline-flex items-center gap-1 text-green-500 text-sm font-heading">
            <i class="fa-solid fa-circle-check text-xs"></i> Stok Tersedia
          </span>
        <?php elseif ($p['stock'] > 0): ?>
          <span class="inline-flex items-center gap-1 text-yellow-500 text-sm font-heading">
            <i class="fa-solid fa-triangle-exclamation text-xs"></i> Sisa <?= $p['stock'] ?> unit
          </span>
        <?php else: ?>
          <span class="inline-flex items-center gap-1 text-red-600 text-sm font-heading">
            <i class="fa-solid fa-circle-xmark text-xs"></i> Stok Habis
          </span>
        <?php endif; ?>
      </div>

      <!-- Buttons -->
      <div class="flex flex-col sm:flex-row gap-3 mb-8">
        <?php if ($p['stock'] > 0): ?>
        <button onclick="alert('Fitur keranjang belanja akan segera hadir! 🛒')"
                class="flex-1 btn-maroon py-3 rounded-xl font-heading font-bold text-white text-sm tracking-wide">
          <i class="fa-solid fa-cart-plus mr-2"></i>Tambah ke Keranjang
        </button>
        <button onclick="alert('Fitur wishlist akan segera hadir! ❤️')"
                class="px-5 py-3 rounded-xl border border-dark-500 text-gray-300 hover:text-maroon-400 hover:border-maroon-700 font-heading text-sm transition">
          <i class="fa-regular fa-heart"></i>
        </button>
        <?php else: ?>
        <button disabled
                class="flex-1 py-3 rounded-xl font-heading font-bold text-gray-600 text-sm tracking-wide bg-dark-700 border border-dark-600 cursor-not-allowed">
          Stok Habis
        </button>
        <?php endif; ?>
      </div>

      <!-- Description -->
      <div class="border-t border-dark-600 pt-6">
        <h3 class="font-heading font-semibold text-white mb-3">Deskripsi Produk</h3>
        <p class="text-gray-400 font-body text-sm leading-relaxed">
          <?= nl2br(htmlspecialchars($p['description'] ?? 'Deskripsi belum tersedia.')) ?>
        </p>
      </div>
    </div>
  </div>

  <!-- Related Products -->
  <?php if ($related && $related->num_rows > 0): ?>
  <div>
    <div class="mb-6">
      <p class="font-heading text-maroon-500 text-xs tracking-widest uppercase mb-1">Koleksi Lainnya</p>
      <h2 class="font-display text-2xl font-bold text-white">PRODUK SERUPA</h2>
      <div class="section-line max-w-xs mt-3"></div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
      <?php while ($r = $related->fetch_assoc()): ?>
      <a href="detail.php?id=<?= $r['id'] ?>" class="product-card rounded-2xl overflow-hidden block group">
        <div class="h-36 overflow-hidden">
          <img src="<?= htmlspecialchars($r['image_url'] ?: 'https://via.placeholder.com/400x300/111118/c80000?text=FV') ?>"
               alt="<?= htmlspecialchars($r['name']) ?>"
               class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
               onerror="this.src='https://via.placeholder.com/400x300/111118/c80000?text=FV'">
        </div>
        <div class="p-3">
          <h4 class="font-heading text-white text-xs font-semibold mb-1 group-hover:text-maroon-400 transition line-clamp-2">
            <?= htmlspecialchars($r['name']) ?>
          </h4>
          <span class="font-display text-maroon-500 text-xs font-bold"><?= formatRupiah($r['price']) ?></span>
        </div>
      </a>
      <?php endwhile; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>