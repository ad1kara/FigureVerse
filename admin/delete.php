<?php
// admin/delete.php — Hapus Produk
require_once '../config/db.php';

$id   = isset($_GET['id'])   ? (int)$_GET['id']                        : 0;
$name = isset($_GET['name']) ? htmlspecialchars($_GET['name'])          : 'Produk ini';

if (!$id) {
    header('Location: index.php?error=ID produk tidak valid');
    exit;
}

// Cek produk ada
$check = $conn->query("SELECT id, name FROM products WHERE id = $id");
if (!$check || $check->num_rows === 0) {
    header('Location: index.php?error=Produk tidak ditemukan');
    exit;
}

// Konfirmasi delete via halaman (double protection)
if (isset($_POST['confirm_delete'])) {
    if ($conn->query("DELETE FROM products WHERE id = $id")) {
        header('Location: index.php?success=Produk berhasil dihapus!');
    } else {
        header('Location: index.php?error=Gagal menghapus: ' . urlencode($conn->error));
    }
    exit;
}

// Tampilkan halaman konfirmasi
$page_title = 'Hapus Produk';
require_once '../includes/header.php';
$product = $check->fetch_assoc();
?>

<div class="max-w-lg mx-auto px-4 sm:px-6 py-20 text-center">
  <div class="product-card rounded-3xl p-10">
    <div class="w-20 h-20 rounded-full bg-red-950 border border-red-800 flex items-center justify-center mx-auto mb-6">
      <i class="fa-solid fa-trash text-red-500 text-3xl"></i>
    </div>
    <h2 class="font-display text-2xl font-bold text-white mb-3">HAPUS PRODUK?</h2>
    <p class="text-gray-400 font-body text-sm mb-2">Anda akan menghapus produk:</p>
    <p class="font-heading font-semibold text-maroon-400 text-base mb-6">
      "<?= htmlspecialchars($product['name']) ?>"
    </p>
    <p class="text-gray-600 text-xs font-body mb-8">Tindakan ini tidak dapat dibatalkan.</p>

    <form method="POST" class="flex gap-3 justify-center">
      <button type="submit" name="confirm_delete" value="1"
              class="px-8 py-3 rounded-xl font-heading font-bold text-white text-sm tracking-wide"
              style="background: linear-gradient(135deg, #b91c1c, #7f1d1d);">
        <i class="fa-solid fa-trash mr-2"></i>Ya, Hapus
      </button>
      <a href="index.php"
         class="px-8 py-3 rounded-xl border border-dark-500 text-gray-400 hover:text-white font-heading text-sm transition">
        Batal
      </a>
    </form>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>