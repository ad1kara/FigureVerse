<?php
// admin/index.php — Admin Panel: Daftar Produk
$page_title = 'Admin Panel';
require_once '../config/db.php';
require_once '../includes/header.php';

// Flash message dari session (simulasi sederhana via URL param)
$success = isset($_GET['success']) ? htmlspecialchars($_GET['success']) : '';
$error   = isset($_GET['error'])   ? htmlspecialchars($_GET['error'])   : '';

// Filter & pagination
$search   = isset($_GET['search']) ? esc($conn, $_GET['search']) : '';
$page_num = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$per_page = 10;
$offset   = ($page_num - 1) * $per_page;

$where = $search ? "WHERE p.name LIKE '%$search%' OR p.brand LIKE '%$search%'" : '';

$total   = $conn->query("SELECT COUNT(*) as c FROM products p $where")->fetch_assoc()['c'];
$pages   = ceil($total / $per_page);

$sql = "SELECT p.*, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        $where
        ORDER BY p.created_at DESC
        LIMIT $per_page OFFSET $offset";
$result = $conn->query($sql);

// Summary stats
$stats = [
  'total'    => $conn->query("SELECT COUNT(*) c FROM products")->fetch_assoc()['c'],
  'featured' => $conn->query("SELECT COUNT(*) c FROM products WHERE is_featured=1")->fetch_assoc()['c'],
  'low_stock'=> $conn->query("SELECT COUNT(*) c FROM products WHERE stock <= 5")->fetch_assoc()['c'],
  'out'      => $conn->query("SELECT COUNT(*) c FROM products WHERE stock = 0")->fetch_assoc()['c'],
];
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

  <!-- Header -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div>
      <p class="font-heading text-maroon-500 text-xs tracking-widest uppercase mb-1">Management Panel</p>
      <h1 class="font-display text-3xl font-bold text-white">ADMIN PANEL</h1>
    </div>
    <a href="create.php"
       class="btn-maroon px-6 py-3 rounded-xl font-heading font-bold text-white text-sm tracking-wide inline-flex items-center gap-2 w-fit">
      <i class="fa-solid fa-plus"></i> Tambah Produk
    </a>
  </div>

  <!-- Alert messages -->
  <?php if ($success): ?>
  <div class="mb-6 flex items-center gap-3 bg-green-950 border border-green-800 text-green-400 rounded-xl px-4 py-3 text-sm font-body">
    <i class="fa-solid fa-circle-check"></i> <?= $success ?>
  </div>
  <?php endif; ?>
  <?php if ($error): ?>
  <div class="mb-6 flex items-center gap-3 bg-red-950 border border-red-800 text-red-400 rounded-xl px-4 py-3 text-sm font-body">
    <i class="fa-solid fa-circle-xmark"></i> <?= $error ?>
  </div>
  <?php endif; ?>

  <!-- Stats -->
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
    <?php
    $stat_items = [
      ['label' => 'Total Produk',  'value' => $stats['total'],    'icon' => 'fa-cubes',            'color' => 'text-blue-400',   'bg' => 'bg-blue-950 border-blue-900'],
      ['label' => 'Featured',      'value' => $stats['featured'], 'icon' => 'fa-star',             'color' => 'text-yellow-400', 'bg' => 'bg-yellow-950 border-yellow-900'],
      ['label' => 'Stok Menipis',  'value' => $stats['low_stock'],'icon' => 'fa-triangle-exclamation','color' => 'text-orange-400','bg' => 'bg-orange-950 border-orange-900'],
      ['label' => 'Habis',         'value' => $stats['out'],      'icon' => 'fa-circle-xmark',     'color' => 'text-red-400',    'bg' => 'bg-red-950 border-red-900'],
    ];
    foreach ($stat_items as $s):
    ?>
    <div class="rounded-2xl p-5 border <?= $s['bg'] ?>">
      <div class="flex items-center justify-between mb-2">
        <i class="fa-solid <?= $s['icon'] ?> <?= $s['color'] ?> text-lg"></i>
      </div>
      <div class="font-display text-2xl font-bold text-white"><?= $s['value'] ?></div>
      <div class="font-body text-gray-500 text-xs mt-1"><?= $s['label'] ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Search -->
  <form method="GET" class="flex gap-3 mb-6">
    <div class="flex-1 relative">
      <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm"></i>
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
             placeholder="Cari produk atau brand..."
             class="w-full bg-dark-700 border border-dark-500 text-white rounded-xl pl-10 pr-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition placeholder-gray-600">
    </div>
    <button type="submit" class="btn-maroon px-5 py-3 rounded-xl text-white font-heading font-semibold text-sm">
      Cari
    </button>
    <?php if ($search): ?>
    <a href="index.php" class="px-5 py-3 rounded-xl border border-dark-500 text-gray-400 hover:text-white font-heading text-sm transition">
      Reset
    </a>
    <?php endif; ?>
  </form>

  <!-- Table -->
  <div class="product-card rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="border-b border-dark-600">
            <th class="px-5 py-4 text-left font-heading text-xs text-gray-500 tracking-widest uppercase">Produk</th>
            <th class="px-5 py-4 text-left font-heading text-xs text-gray-500 tracking-widest uppercase hidden sm:table-cell">Kategori</th>
            <th class="px-5 py-4 text-left font-heading text-xs text-gray-500 tracking-widest uppercase">Harga</th>
            <th class="px-5 py-4 text-left font-heading text-xs text-gray-500 tracking-widest uppercase hidden md:table-cell">Stok</th>
            <th class="px-5 py-4 text-left font-heading text-xs text-gray-500 tracking-widest uppercase hidden lg:table-cell">Featured</th>
            <th class="px-5 py-4 text-right font-heading text-xs text-gray-500 tracking-widest uppercase">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && $result->num_rows > 0):
            while ($p = $result->fetch_assoc()):
          ?>
          <tr class="border-b border-dark-700 hover:bg-dark-700 transition">
            <!-- Produk -->
            <td class="px-5 py-4">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg overflow-hidden bg-dark-600 flex-shrink-0">
                  <img src="<?= htmlspecialchars($p['image_url'] ?: '') ?>"
                       class="w-full h-full object-cover"
                       onerror="this.parentElement.innerHTML='<div class=\'w-full h-full flex items-center justify-center\'><i class=\'fa-solid fa-image text-gray-700\'></i></div>'">
                </div>
                <div>
                  <div class="font-heading text-white text-sm font-semibold leading-tight">
                    <?= htmlspecialchars($p['name']) ?>
                  </div>
                  <div class="text-gray-600 text-xs font-body"><?= htmlspecialchars($p['brand'] ?? '') ?></div>
                </div>
              </div>
            </td>

            <!-- Kategori -->
            <td class="px-5 py-4 hidden sm:table-cell">
              <span class="text-maroon-500 text-xs font-heading tracking-wide">
                <?= htmlspecialchars($p['category_name'] ?? '-') ?>
              </span>
            </td>

            <!-- Harga -->
            <td class="px-5 py-4">
              <span class="font-display text-sm text-maroon-400 font-bold"><?= formatRupiah($p['price']) ?></span>
            </td>

            <!-- Stok -->
            <td class="px-5 py-4 hidden md:table-cell">
              <span class="font-body text-sm
                <?= $p['stock'] == 0 ? 'text-red-500' : ($p['stock'] <= 5 ? 'text-yellow-500' : 'text-green-500') ?>">
                <?= $p['stock'] ?> pcs
              </span>
            </td>

            <!-- Featured -->
            <td class="px-5 py-4 hidden lg:table-cell">
              <?php if ($p['is_featured']): ?>
                <span class="badge-featured text-white text-xs px-2 py-0.5 rounded-full">★ Yes</span>
              <?php else: ?>
                <span class="text-gray-600 text-xs font-body">—</span>
              <?php endif; ?>
            </td>

            <!-- Aksi -->
            <td class="px-5 py-4">
              <div class="flex items-center justify-end gap-2">
                <a href="../detail.php?id=<?= $p['id'] ?>" target="_blank"
                   class="w-8 h-8 rounded-lg bg-dark-600 border border-dark-500 flex items-center justify-center text-gray-400 hover:text-blue-400 hover:border-blue-800 transition"
                   title="Lihat">
                  <i class="fa-solid fa-eye text-xs"></i>
                </a>
                <a href="edit.php?id=<?= $p['id'] ?>"
                   class="w-8 h-8 rounded-lg bg-dark-600 border border-dark-500 flex items-center justify-center text-gray-400 hover:text-yellow-400 hover:border-yellow-800 transition"
                   title="Edit">
                  <i class="fa-solid fa-pen text-xs"></i>
                </a>
                <a href="delete.php?id=<?= $p['id'] ?>&name=<?= urlencode($p['name']) ?>"
                   class="w-8 h-8 rounded-lg bg-dark-600 border border-dark-500 flex items-center justify-center text-gray-400 hover:text-red-400 hover:border-red-800 transition"
                   title="Hapus"
                   onclick="return confirm('Yakin ingin menghapus produk ini?')">
                  <i class="fa-solid fa-trash text-xs"></i>
                </a>
              </div>
            </td>
          </tr>
          <?php endwhile; else: ?>
          <tr>
            <td colspan="6" class="px-5 py-16 text-center">
              <i class="fa-solid fa-box-open text-4xl text-gray-700 mb-3 block"></i>
              <p class="text-gray-500 font-body text-sm">Tidak ada produk ditemukan.</p>
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Table Footer -->
    <div class="px-5 py-4 border-t border-dark-600 flex flex-col sm:flex-row items-center justify-between gap-3">
      <p class="text-gray-500 text-xs font-body">
        Menampilkan <?= min($offset + $per_page, $total) ?> dari <?= $total ?> produk
      </p>

      <?php if ($pages > 1): ?>
      <div class="flex items-center gap-2">
        <?php if ($page_num > 1): ?>
        <a href="?search=<?= urlencode($search) ?>&page=<?= $page_num-1 ?>"
           class="w-8 h-8 rounded-lg bg-dark-600 border border-dark-500 flex items-center justify-center text-gray-400 hover:text-white hover:border-maroon-700 transition text-xs">
          <i class="fa-solid fa-chevron-left"></i>
        </a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a href="?search=<?= urlencode($search) ?>&page=<?= $i ?>"
           class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-heading font-semibold transition
                  <?= $i === $page_num ? 'bg-maroon-700 text-white' : 'bg-dark-600 border border-dark-500 text-gray-400 hover:text-white hover:border-maroon-700' ?>">
          <?= $i ?>
        </a>
        <?php endfor; ?>
        <?php if ($page_num < $pages): ?>
        <a href="?search=<?= urlencode($search) ?>&page=<?= $page_num+1 ?>"
           class="w-8 h-8 rounded-lg bg-dark-600 border border-dark-500 flex items-center justify-center text-gray-400 hover:text-white hover:border-maroon-700 transition text-xs">
          <i class="fa-solid fa-chevron-right"></i>
        </a>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>

</div>

<?php require_once '../includes/footer.php'; ?>