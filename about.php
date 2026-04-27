<?php
// about.php — Halaman About
$page_title = 'Tentang Kami';
require_once 'config/db.php';
require_once 'includes/header.php';

$total_products = $conn->query("SELECT COUNT(*) as c FROM products")->fetch_assoc()['c'];
$total_brands   = $conn->query("SELECT COUNT(DISTINCT brand) as c FROM products")->fetch_assoc()['c'];
?>

<!-- Hero About -->
<section class="relative py-20 overflow-hidden">
  <div class="absolute inset-0 opacity-5"
       style="background-image: linear-gradient(rgba(200,0,0,0.4) 1px, transparent 1px),
                                linear-gradient(90deg, rgba(200,0,0,0.4) 1px, transparent 1px);
              background-size: 60px 60px;">
  </div>
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
    <p class="font-heading text-maroon-500 text-sm tracking-widest uppercase mb-4">Maroon Company</p>
    <h1 class="font-display text-4xl sm:text-5xl font-black text-white mb-6 leading-tight">
      TENTANG <span class="text-maroon-500">FIGUREVERSE</span>
    </h1>
    <div class="section-line max-w-sm mx-auto mb-8"></div>
    <p class="font-body text-gray-400 text-lg leading-relaxed max-w-2xl mx-auto">
      FigureVerse adalah divisi e-commerce premium dari <strong class="text-white">Maroon Company</strong>,
      didirikan untuk memenuhi kebutuhan para kolektor action figure di seluruh Indonesia.
    </p>
  </div>
</section>

<!-- Story -->
<section class="py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid lg:grid-cols-2 gap-12 items-center">
      <div>
        <p class="font-heading text-maroon-500 text-xs tracking-widest uppercase mb-3">Cerita Kami</p>
        <h2 class="font-display text-3xl font-bold text-white mb-6">DARI HOBI<br>JADI BISNIS</h2>
        <div class="space-y-4 text-gray-400 font-body text-sm leading-relaxed">
          <p>Berawal dari komunitas kecil para penggemar action figure di Jakarta, FigureVerse hadir sebagai solusi bagi para kolektor yang kesulitan mendapatkan koleksi impian mereka dengan harga terjangkau dan jaminan keaslian.</p>
          <p>Kini kami telah berkembang menjadi salah satu platform e-commerce action figure terbesar di Indonesia, dengan ribuan produk dari ratusan brand ternama dunia — mulai dari Hot Toys, S.H.Figuarts, Bandai, hingga Marvel Legends.</p>
          <p>Setiap produk yang kami jual telah melalui proses verifikasi keaslian yang ketat, memastikan Anda hanya mendapatkan yang terbaik.</p>
        </div>
      </div>

      <!-- Stats Grid -->
      <div class="grid grid-cols-2 gap-4">
        <?php
        $stats = [
          ['number' => $total_products.'+', 'label' => 'Produk Tersedia', 'icon' => 'fa-cubes'],
          ['number' => $total_brands.'+',   'label' => 'Brand Partner',   'icon' => 'fa-handshake'],
          ['number' => '10K+',              'label' => 'Kolektor Happy',  'icon' => 'fa-face-smile'],
          ['number' => '2020',              'label' => 'Tahun Berdiri',   'icon' => 'fa-calendar'],
        ];
        foreach ($stats as $s):
        ?>
        <div class="product-card rounded-2xl p-6 text-center">
          <i class="fa-solid <?= $s['icon'] ?> text-maroon-600 text-2xl mb-3"></i>
          <div class="font-display text-3xl font-black text-maroon-400 mb-1"><?= $s['number'] ?></div>
          <div class="font-heading text-gray-400 text-sm"><?= $s['label'] ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Values -->
<section class="py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-10">
      <h2 class="font-display text-3xl font-bold text-white">NILAI KAMI</h2>
      <div class="section-line max-w-xs mx-auto mt-4"></div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
      <?php
      $values = [
        ['icon' => 'fa-gem', 'title' => 'Kualitas', 'desc' => 'Kami berkomitmen menyediakan hanya produk authentic berkualitas premium dari brand terpercaya di seluruh dunia.'],
        ['icon' => 'fa-people-group', 'title' => 'Komunitas', 'desc' => 'Lebih dari sekadar toko, kami membangun komunitas kolektor yang solid, passionate, dan saling mendukung.'],
        ['icon' => 'fa-lightbulb', 'title' => 'Inovasi', 'desc' => 'Terus berinovasi dalam pengalaman belanja, memudahkan Anda menemukan dan mendapatkan koleksi impian.'],
      ];
      foreach ($values as $v):
      ?>
      <div class="product-card rounded-2xl p-8 text-center">
        <div class="w-16 h-16 rounded-2xl bg-maroon-950 border border-maroon-800 flex items-center justify-center mx-auto mb-5">
          <i class="fa-solid <?= $v['icon'] ?> text-maroon-500 text-2xl"></i>
        </div>
        <h3 class="font-display text-lg font-bold text-white mb-3"><?= $v['title'] ?></h3>
        <p class="text-gray-400 text-sm font-body leading-relaxed"><?= $v['desc'] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Team -->
<section class="py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-10">
      <p class="font-heading text-maroon-500 text-xs tracking-widest uppercase mb-2">Orang di Balik FigureVerse</p>
      <h2 class="font-display text-3xl font-bold text-white">TIM KAMI</h2>
      <div class="section-line max-w-xs mx-auto mt-4"></div>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
      <?php
      $team = [
        ['name' => 'Andi Kurniawan', 'role' => 'CEO & Founder',     'avatar' => 'AK'],
        ['name' => 'Rina Safitri',   'role' => 'Head of Curation',  'avatar' => 'RS'],
        ['name' => 'Bima Pratama',   'role' => 'Tech Lead',         'avatar' => 'BP'],
        ['name' => 'Sari Dewi',      'role' => 'Customer Relations','avatar' => 'SD'],
      ];
      foreach ($team as $t):
      ?>
      <div class="product-card rounded-2xl p-5 text-center">
        <div class="w-16 h-16 rounded-full bg-gradient-to-br from-maroon-700 to-maroon-950 border-2 border-maroon-700 flex items-center justify-center mx-auto mb-3">
          <span class="font-display text-white font-bold text-sm"><?= $t['avatar'] ?></span>
        </div>
        <h4 class="font-heading font-semibold text-white text-sm mb-1"><?= $t['name'] ?></h4>
        <p class="text-gray-500 text-xs font-body"><?= $t['role'] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-16">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <div class="rounded-3xl p-10"
         style="background: linear-gradient(135deg, #111118, #1a1a24); border: 1px solid rgba(200,0,0,0.2);">
      <h2 class="font-display text-3xl font-bold text-white mb-4">SIAP MULAI KOLEKSI?</h2>
      <p class="text-gray-400 font-body text-sm mb-8">Temukan ribuan action figure premium yang menunggu untuk hadir dalam koleksi Anda.</p>
      <a href="catalog.php" class="btn-maroon px-10 py-4 rounded-xl font-heading font-bold text-white text-sm tracking-wide inline-block">
        <i class="fa-solid fa-rocket mr-2"></i>Mulai Belanja Sekarang
      </a>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>