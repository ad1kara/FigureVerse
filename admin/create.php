<?php
// admin/create.php — Tambah Produk Baru
$page_title = 'Tambah Produk';
require_once '../config/db.php';

$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi & sanitasi input
    $name        = esc($conn, $_POST['name'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $price       = (float)($_POST['price'] ?? 0);
    $stock       = (int)($_POST['stock'] ?? 0);
    $description = esc($conn, $_POST['description'] ?? '');
    $image_url   = esc($conn, $_POST['image_url'] ?? '');
    $brand       = esc($conn, $_POST['brand'] ?? '');
    $scale       = esc($conn, $_POST['scale'] ?? '');
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    $old = compact('name','category_id','price','stock','description','image_url','brand','scale','is_featured');

    // Validasi
    if (!$name)        $errors[] = 'Nama produk wajib diisi.';
    if ($price <= 0)   $errors[] = 'Harga harus lebih dari 0.';
    if ($stock < 0)    $errors[] = 'Stok tidak boleh negatif.';

    if (empty($errors)) {
        $slug = makeSlug($name);

        // Cek slug duplikat
        $check = $conn->query("SELECT id FROM products WHERE slug = '$slug'");
        if ($check->num_rows > 0) $slug .= '-' . time();

        $sql = "INSERT INTO products (name, slug, category_id, price, stock, description, image_url, brand, scale, is_featured)
                VALUES ('$name', '$slug', $category_id, $price, $stock, '$description', '$image_url', '$brand', '$scale', $is_featured)";

        if ($conn->query($sql)) {
            header('Location: index.php?success=Produk berhasil ditambahkan!');
            exit;
        } else {
            $errors[] = 'Gagal menyimpan: ' . $conn->error;
        }
    }
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
require_once '../includes/header.php';
?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

  <!-- Header -->
  <div class="flex items-center gap-4 mb-8">
    <a href="index.php" class="w-9 h-9 rounded-xl bg-dark-700 border border-dark-500 flex items-center justify-center text-gray-400 hover:text-white hover:border-maroon-700 transition">
      <i class="fa-solid fa-arrow-left text-xs"></i>
    </a>
    <div>
      <p class="font-heading text-maroon-500 text-xs tracking-widest uppercase">Admin Panel</p>
      <h1 class="font-display text-2xl font-bold text-white">TAMBAH PRODUK</h1>
    </div>
  </div>

  <!-- Errors -->
  <?php if (!empty($errors)): ?>
  <div class="mb-6 bg-red-950 border border-red-800 rounded-xl px-4 py-3">
    <?php foreach ($errors as $e): ?>
    <p class="text-red-400 text-sm font-body flex items-center gap-2">
      <i class="fa-solid fa-circle-xmark text-xs"></i> <?= htmlspecialchars($e) ?>
    </p>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <!-- Form -->
  <form method="POST" action="create.php">
    <div class="product-card rounded-2xl p-6 space-y-5">

      <!-- Nama -->
      <div>
        <label class="block font-heading text-sm font-semibold text-gray-300 mb-2">
          Nama Produk <span class="text-maroon-500">*</span>
        </label>
        <input type="text" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>"
               required placeholder="Contoh: Iron Man MK50 Hot Toys"
               class="w-full bg-dark-700 border border-dark-500 text-white rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition placeholder-gray-600">
      </div>

      <!-- Brand & Scale -->
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block font-heading text-sm font-semibold text-gray-300 mb-2">Brand</label>
          <input type="text" name="brand" value="<?= htmlspecialchars($old['brand'] ?? '') ?>"
                 placeholder="Hot Toys, Bandai, dll"
                 class="w-full bg-dark-700 border border-dark-500 text-white rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition placeholder-gray-600">
        </div>
        <div>
          <label class="block font-heading text-sm font-semibold text-gray-300 mb-2">Skala</label>
          <input type="text" name="scale" value="<?= htmlspecialchars($old['scale'] ?? '') ?>"
                 placeholder="1/6, 1/12, 1/100"
                 class="w-full bg-dark-700 border border-dark-500 text-white rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition placeholder-gray-600">
        </div>
      </div>

      <!-- Kategori -->
      <div>
        <label class="block font-heading text-sm font-semibold text-gray-300 mb-2">Kategori</label>
        <select name="category_id"
                class="w-full bg-dark-700 border border-dark-500 text-gray-300 rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition">
          <option value="">— Pilih Kategori —</option>
          <?php
          if ($categories && $categories->num_rows > 0):
            while ($cat = $categories->fetch_assoc()):
          ?>
          <option value="<?= $cat['id'] ?>" <?= ($old['category_id'] ?? 0) == $cat['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($cat['name']) ?>
          </option>
          <?php endwhile; endif; ?>
        </select>
      </div>

      <!-- Harga & Stok -->
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block font-heading text-sm font-semibold text-gray-300 mb-2">
            Harga (Rp) <span class="text-maroon-500">*</span>
          </label>
          <input type="number" name="price" value="<?= $old['price'] ?? '' ?>"
                 required min="0" step="1000" placeholder="500000"
                 class="w-full bg-dark-700 border border-dark-500 text-white rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition placeholder-gray-600">
        </div>
        <div>
          <label class="block font-heading text-sm font-semibold text-gray-300 mb-2">Stok</label>
          <input type="number" name="stock" value="<?= $old['stock'] ?? 0 ?>"
                 min="0" placeholder="0"
                 class="w-full bg-dark-700 border border-dark-500 text-white rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition placeholder-gray-600">
        </div>
      </div>

      <!-- Image URL -->
      <div>
        <label class="block font-heading text-sm font-semibold text-gray-300 mb-2">URL Gambar</label>
        <input type="url" name="image_url" value="<?= htmlspecialchars($old['image_url'] ?? '') ?>"
               id="imageUrl" placeholder="https://..."
               class="w-full bg-dark-700 border border-dark-500 text-white rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition placeholder-gray-600"
               oninput="previewImg(this.value)">

        <!-- Preview -->
        <div id="imgPreview" class="mt-3 hidden">
          <img id="previewEl" src="" alt="Preview" class="h-32 rounded-xl object-cover border border-dark-500">
        </div>
      </div>

      <!-- Deskripsi -->
      <div>
        <label class="block font-heading text-sm font-semibold text-gray-300 mb-2">Deskripsi</label>
        <textarea name="description" rows="4" placeholder="Deskripsi detail produk..."
                  class="w-full bg-dark-700 border border-dark-500 text-white rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition placeholder-gray-600 resize-none"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
      </div>

      <!-- Featured -->
      <div class="flex items-center gap-3 p-4 rounded-xl bg-dark-700 border border-dark-600">
        <input type="checkbox" name="is_featured" id="is_featured" value="1"
               <?= ($old['is_featured'] ?? 0) ? 'checked' : '' ?>
               class="w-4 h-4 accent-red-700 rounded cursor-pointer">
        <label for="is_featured" class="font-heading text-sm text-gray-300 cursor-pointer">
          Tandai sebagai <span class="text-maroon-400 font-semibold">Featured Product</span>
          <span class="text-gray-600 text-xs ml-1">(tampil di halaman utama)</span>
        </label>
      </div>

    </div><!-- end card -->

    <!-- Buttons -->
    <div class="flex gap-3 mt-6">
      <button type="submit"
              class="flex-1 btn-maroon py-3 rounded-xl font-heading font-bold text-white text-sm tracking-wide">
        <i class="fa-solid fa-plus mr-2"></i>Simpan Produk
      </button>
      <a href="index.php"
         class="px-6 py-3 rounded-xl border border-dark-500 text-gray-400 hover:text-white font-heading text-sm transition">
        Batal
      </a>
    </div>
  </form>
</div>

<script>
function previewImg(url) {
  const preview = document.getElementById('imgPreview');
  const img = document.getElementById('previewEl');
  if (url) {
    img.src = url;
    img.onload  = () => preview.classList.remove('hidden');
    img.onerror = () => preview.classList.add('hidden');
  } else {
    preview.classList.add('hidden');
  }
}
// Trigger on load if value exists
window.addEventListener('DOMContentLoaded', () => {
  const u = document.getElementById('imageUrl').value;
  if (u) previewImg(u);
});
</script>

<?php require_once '../includes/footer.php'; ?>