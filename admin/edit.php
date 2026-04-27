<?php
// admin/edit.php — Edit Produk
$page_title = 'Edit Produk';
require_once '../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: index.php'); exit; }

// Ambil data produk
$product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
if (!$product) { header('Location: index.php?error=Produk tidak ditemukan'); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = esc($conn, $_POST['name'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $price       = (float)($_POST['price'] ?? 0);
    $stock       = (int)($_POST['stock'] ?? 0);
    $description = esc($conn, $_POST['description'] ?? '');
    $image_url   = esc($conn, $_POST['image_url'] ?? '');
    $brand       = esc($conn, $_POST['brand'] ?? '');
    $scale       = esc($conn, $_POST['scale'] ?? '');
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    if (!$name)        $errors[] = 'Nama produk wajib diisi.';
    if ($price <= 0)   $errors[] = 'Harga harus lebih dari 0.';
    if ($stock < 0)    $errors[] = 'Stok tidak boleh negatif.';

    if (empty($errors)) {
        $slug = makeSlug($name);
        // Cek slug duplikat (exclude current)
        $check = $conn->query("SELECT id FROM products WHERE slug = '$slug' AND id != $id");
        if ($check->num_rows > 0) $slug .= '-' . $id;

        $sql = "UPDATE products SET
                  name='$name', slug='$slug', category_id=$category_id,
                  price=$price, stock=$stock, description='$description',
                  image_url='$image_url', brand='$brand', scale='$scale',
                  is_featured=$is_featured
                WHERE id = $id";

        if ($conn->query($sql)) {
            header('Location: index.php?success=Produk berhasil diperbarui!');
            exit;
        } else {
            $errors[] = 'Gagal update: ' . $conn->error;
        }
    }

    // Update product array untuk re-populate form
    $product = array_merge($product, compact('name','category_id','price','stock','description','image_url','brand','scale','is_featured'));
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
require_once '../includes/header.php';
?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

  <div class="flex items-center gap-4 mb-8">
    <a href="index.php" class="w-9 h-9 rounded-xl bg-dark-700 border border-dark-500 flex items-center justify-center text-gray-400 hover:text-white hover:border-maroon-700 transition">
      <i class="fa-solid fa-arrow-left text-xs"></i>
    </a>
    <div>
      <p class="font-heading text-maroon-500 text-xs tracking-widest uppercase">Admin Panel</p>
      <h1 class="font-display text-2xl font-bold text-white">EDIT PRODUK</h1>
    </div>
  </div>

  <?php if (!empty($errors)): ?>
  <div class="mb-6 bg-red-950 border border-red-800 rounded-xl px-4 py-3">
    <?php foreach ($errors as $e): ?>
    <p class="text-red-400 text-sm font-body flex items-center gap-2">
      <i class="fa-solid fa-circle-xmark text-xs"></i> <?= htmlspecialchars($e) ?>
    </p>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <form method="POST" action="edit.php?id=<?= $id ?>">
    <div class="product-card rounded-2xl p-6 space-y-5">

      <div>
        <label class="block font-heading text-sm font-semibold text-gray-300 mb-2">
          Nama Produk <span class="text-maroon-500">*</span>
        </label>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>"
               required
               class="w-full bg-dark-700 border border-dark-500 text-white rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition placeholder-gray-600">
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block font-heading text-sm font-semibold text-gray-300 mb-2">Brand</label>
          <input type="text" name="brand" value="<?= htmlspecialchars($product['brand'] ?? '') ?>"
                 class="w-full bg-dark-700 border border-dark-500 text-white rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition placeholder-gray-600">
        </div>
        <div>
          <label class="block font-heading text-sm font-semibold text-gray-300 mb-2">Skala</label>
          <input type="text" name="scale" value="<?= htmlspecialchars($product['scale'] ?? '') ?>"
                 class="w-full bg-dark-700 border border-dark-500 text-white rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition placeholder-gray-600">
        </div>
      </div>

      <div>
        <label class="block font-heading text-sm font-semibold text-gray-300 mb-2">Kategori</label>
        <select name="category_id"
                class="w-full bg-dark-700 border border-dark-500 text-gray-300 rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition">
          <option value="">— Pilih Kategori —</option>
          <?php
          if ($categories && $categories->num_rows > 0):
            while ($cat = $categories->fetch_assoc()):
          ?>
          <option value="<?= $cat['id'] ?>" <?= $product['category_id'] == $cat['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($cat['name']) ?>
          </option>
          <?php endwhile; endif; ?>
        </select>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block font-heading text-sm font-semibold text-gray-300 mb-2">Harga (Rp) <span class="text-maroon-500">*</span></label>
          <input type="number" name="price" value="<?= $product['price'] ?>" required min="0" step="1000"
                 class="w-full bg-dark-700 border border-dark-500 text-white rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition placeholder-gray-600">
        </div>
        <div>
          <label class="block font-heading text-sm font-semibold text-gray-300 mb-2">Stok</label>
          <input type="number" name="stock" value="<?= $product['stock'] ?>" min="0"
                 class="w-full bg-dark-700 border border-dark-500 text-white rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition placeholder-gray-600">
        </div>
      </div>

      <div>
        <label class="block font-heading text-sm font-semibold text-gray-300 mb-2">URL Gambar</label>
        <input type="url" name="image_url" id="imageUrl" value="<?= htmlspecialchars($product['image_url'] ?? '') ?>"
               class="w-full bg-dark-700 border border-dark-500 text-white rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition placeholder-gray-600"
               oninput="previewImg(this.value)">
        <div id="imgPreview" class="mt-3 <?= empty($product['image_url']) ? 'hidden' : '' ?>">
          <img id="previewEl" src="<?= htmlspecialchars($product['image_url'] ?? '') ?>" alt="Preview"
               class="h-32 rounded-xl object-cover border border-dark-500">
        </div>
      </div>

      <div>
        <label class="block font-heading text-sm font-semibold text-gray-300 mb-2">Deskripsi</label>
        <textarea name="description" rows="4"
                  class="w-full bg-dark-700 border border-dark-500 text-white rounded-xl px-4 py-3 text-sm font-body focus:outline-none focus:border-maroon-700 transition placeholder-gray-600 resize-none"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
      </div>

      <div class="flex items-center gap-3 p-4 rounded-xl bg-dark-700 border border-dark-600">
        <input type="checkbox" name="is_featured" id="is_featured" value="1"
               <?= $product['is_featured'] ? 'checked' : '' ?>
               class="w-4 h-4 accent-red-700 rounded cursor-pointer">
        <label for="is_featured" class="font-heading text-sm text-gray-300 cursor-pointer">
          Tandai sebagai <span class="text-maroon-400 font-semibold">Featured Product</span>
        </label>
      </div>

    </div>

    <div class="flex gap-3 mt-6">
      <button type="submit" class="flex-1 btn-maroon py-3 rounded-xl font-heading font-bold text-white text-sm tracking-wide">
        <i class="fa-solid fa-floppy-disk mr-2"></i>Simpan Perubahan
      </button>
      <a href="index.php" class="px-6 py-3 rounded-xl border border-dark-500 text-gray-400 hover:text-white font-heading text-sm transition">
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
</script>

<?php require_once '../includes/footer.php'; ?>