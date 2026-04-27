<?php
// config/db.php — Koneksi + Helper Functions FigureVerse
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'figureverse_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('<div style="font-family:Arial;padding:40px;color:#ff4444;background:#1a0000;min-height:100vh;"><h2>Koneksi Database Gagal</h2><p>' . $conn->connect_error . '</p></div>');
}
$conn->set_charset('utf8mb4');

function esc($conn, $str) { return $conn->real_escape_string(trim($str)); }
function makeSlug($str) {
    $str = strtolower(trim($str));
    $str = preg_replace('/[^a-z0-9\s-]/', '', $str);
    $str = preg_replace('/[\s-]+/', '-', $str);
    return trim($str, '-');
}
function formatRupiah($angka) { return 'Rp ' . number_format($angka, 0, ',', '.'); }
function generateOrderCode() { return 'FV-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8)); }

// CART helpers
function cartAdd($product_id, $qty = 1) {
    $product_id = (int)$product_id;
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $qty;
    } else {
        $_SESSION['cart'][$product_id] = $qty;
    }
}
function cartRemove($product_id) { unset($_SESSION['cart'][(int)$product_id]); }
function cartUpdate($product_id, $qty) {
    $qty = (int)$qty;
    if ($qty <= 0) { cartRemove($product_id); return; }
    $_SESSION['cart'][(int)$product_id] = $qty;
}
function cartClear() { $_SESSION['cart'] = []; }
function cartCount() { if (!isset($_SESSION['cart'])) return 0; return array_sum($_SESSION['cart']); }
function cartItems($conn) {
    if (empty($_SESSION['cart'])) return [];
    $ids = implode(',', array_map('intval', array_keys($_SESSION['cart'])));
    $result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    $items = [];
    while ($p = $result->fetch_assoc()) {
        $qty = $_SESSION['cart'][$p['id']];
        $p['qty'] = $qty;
        $p['line_total'] = $p['price'] * $qty;
        $items[] = $p;
    }
    return $items;
}
function cartTotal($conn) {
    $total = 0;
    foreach (cartItems($conn) as $item) $total += $item['line_total'];
    return $total;
}

// WISHLIST helpers
function wishlistToggle($conn, $product_id) {
    $sid = session_id(); $pid = (int)$product_id;
    $check = $conn->query("SELECT id FROM wishlist WHERE session_id='$sid' AND product_id=$pid");
    if ($check->num_rows > 0) {
        $conn->query("DELETE FROM wishlist WHERE session_id='$sid' AND product_id=$pid");
        return false;
    } else {
        $conn->query("INSERT IGNORE INTO wishlist (session_id, product_id) VALUES ('$sid', $pid)");
        return true;
    }
}
function wishlistIds($conn) {
    $sid = session_id();
    $result = $conn->query("SELECT product_id FROM wishlist WHERE session_id='$sid'");
    $ids = [];
    while ($r = $result->fetch_assoc()) $ids[] = $r['product_id'];
    return $ids;
}
function isWishlisted($conn, $product_id) {
    $sid = session_id(); $pid = (int)$product_id;
    return $conn->query("SELECT id FROM wishlist WHERE session_id='$sid' AND product_id=$pid")->num_rows > 0;
}
function wishlistCount($conn) {
    $sid = session_id();
    return (int)$conn->query("SELECT COUNT(*) c FROM wishlist WHERE session_id='$sid'")->fetch_assoc()['c'];
}