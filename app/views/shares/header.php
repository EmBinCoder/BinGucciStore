<?php
require_once 'app/helpers/SessionHelper.php';
$loggedIn  = SessionHelper::isLoggedIn();
$username  = $loggedIn ? htmlspecialchars($_SESSION['username']) : '';
$isAdmin   = SessionHelper::isAdmin();
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$cartCount = 0;
foreach($_SESSION['cart'] as $item) {
    if(isset($item['quantity'])) $cartCount += $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BinGucci Store | Thế giới Hàng Hiệu</title>
    <!-- Giao diện cao cấp mới -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { 
            --gold: #D4AF37; 
            --black: #000000; 
            --white: #ffffff; 
            --gray-light: #f8f8f8;
            --text-muted: #666;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--white); color: var(--black); font-size: 14px; line-height: 1.6; }
        a { color: inherit; text-decoration: none; transition: 0.2s; }
        a:hover { color: var(--gold); }

        /* TOP BAR */
        #top-bar { background: var(--black); color: var(--white); height: 40px; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }
        .tb-wrap { max-width: 1400px; margin: 0 auto; padding: 0 20px; height: 100%; display: flex; align-items: center; justify-content: space-between; }
        .promo-text { color: var(--gold); font-weight: 600; }

        /* HEADER MAIN */
        #header-main { background: var(--white); border-bottom: 1px solid #eee; padding: 25px 0; }
        .hm-wrap { max-width: 1400px; margin: 0 auto; padding: 0 20px; display: flex; align-items: center; gap: 40px; }
        
        .brand-logo { display: flex; align-items: center; gap: 15px; flex-shrink: 0; }
        .brand-logo img { height: 50px; }
        .brand-name { font-family: 'Playfair Display', serif; font-size: 1.8rem; letter-spacing: 2px; }

        .search-box { flex: 1; max-width: 600px; position: relative; }
        .search-box input { width: 100%; padding: 10px 45px 10px 20px; border: 1px solid #ddd; border-radius: 30px; outline: none; transition: 0.3s; }
        .search-box input:focus { border-color: var(--black); }
        .search-box button { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); border: none; background: none; color: var(--text-muted); cursor: pointer; }

        .user-actions { display: flex; align-items: center; gap: 20px; font-size: 0.8rem; font-weight: 600; }
        .ua-item { display: flex; flex-direction: column; align-items: center; gap: 3px; position: relative; }
        .ua-item svg { width: 22px; height: 22px; }
        .cart-count { position: absolute; top: -5px; right: -5px; background: var(--gold); color: white; border-radius: 50%; width: 18px; height: 18px; font-size: 0.65rem; display: flex; align-items: center; justify-content: center; }

        /* HORIZONTAL NAV */
        #nav-horizontal { background: var(--white); border-bottom: 1px solid #eee; }
        .nh-wrap { max-width: 1400px; margin: 0 auto; display: flex; justify-content: center; overflow-x: auto; scrollbar-width: none; }
        .nh-wrap::-webkit-scrollbar { display: none; }
        .nh-item { padding: 15px 18px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; white-space: nowrap; color: #333; }
        .nh-item:hover { color: var(--gold); }

        /* MAIN CONTENT LAYOUT */
        .main-layout { max-width: 1400px; margin: 30px auto; padding: 0 20px; display: flex; gap: 30px; }

        /* SIDEBAR FILTERS */
        .sidebar-filter { width: 260px; flex-shrink: 0; }
        .filter-section { border-bottom: 1px solid #eee; padding-bottom: 20px; margin-bottom: 20px; }
        .filter-title { font-weight: 700; font-size: 1rem; margin-bottom: 15px; color: var(--black); }
        .filter-list { list-style: none; }
        .filter-item { margin-bottom: 8px; font-size: 0.85rem; display: flex; align-items: center; gap: 10px; color: var(--text-muted); cursor: pointer; }
        .filter-item:hover { color: var(--black); }
        .filter-item input[type="checkbox"] { accent-color: var(--black); width: 16px; height: 16px; cursor: pointer; }
        .count-text { margin-left: auto; color: #999; font-size: 0.75rem; }

        .color-grid { display: flex; flex-wrap: wrap; gap: 10px; }
        .color-dot { width: 24px; height: 24px; border-radius: 50%; border: 1px solid #eee; cursor: pointer; }

        .price-inputs { display: flex; align-items: center; gap: 5px; }
        .price-inputs input { width: 45%; padding: 5px 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 0.8rem; }
        .price-btn { margin-top: 10px; width: 100%; background: var(--black); color: white; padding: 8px; border: none; border-radius: 4px; font-weight: 600; cursor: pointer; }

        /* CONTENT */
        .main-content { flex: 1; }
    </style>
</head>
<body>

<div id="top-bar">
  <div class="tb-wrap">
    <div>FREE SHIP MỌI ĐƠN HÀNG TỪ 500K - <span class="promo-text">CHỈ DÀNH CHO APP</span></div>
    <div style="display:flex; gap:20px;">
        <a href="#">BLOG</a>
        <a href="#">TÀI APP</a>
        <a href="#">ƯU ĐÃI 50%</a>
    </div>
  </div>
</div>

<div id="header-main">
  <div class="hm-wrap">
    <a href="/ChuNguyenGiaBao/Product/" class="brand-logo">
      <img src="/ChuNguyenGiaBao/uploads/logo.png" alt="Gucci Logo">
      <div class="brand-name">BINGUCCI STORE</div>
    </a>

    <div class="search-box">
      <form action="/ChuNguyenGiaBao/Product/" method="GET">
        <input type="text" name="q" placeholder="Tìm kiếm sản phẩm, thương hiệu..." autocomplete="off">
        <button type="submit">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </button>
      </form>
    </div>

    <div class="user-actions">
      <?php if ($loggedIn): ?>
        <a href="#" class="ua-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          <span><?php echo $username; ?></span>
        </a>
        <a href="/ChuNguyenGiaBao/account/logout" class="ua-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          <span>ĐĂNG XUẤT</span>
        </a>
      <?php else: ?>
        <a href="/ChuNguyenGiaBao/account/login" class="ua-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          <span>TÀI KHOẢN</span>
        </a>
      <?php endif; ?>
      <a href="/ChuNguyenGiaBao/Product/cart" class="ua-item">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        <span class="cart-count"><?php echo $cartCount; ?></span>
        <span>GIỎ HÀNG</span>
      </a>
      <?php if ($isAdmin): ?>
        <a href="/ChuNguyenGiaBao/Product/add" class="ua-item" style="color:var(--gold);">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
          <span>TẠO SHOP</span>
        </a>
      <?php endif; ?>
    </div>
  </div>
</div>

<nav id="nav-horizontal">
  <div class="nh-wrap">
    <a href="#" class="nh-item">Thương Hiệu</a>
    <a href="#" class="nh-item">Đồng Hồ</a>
    <a href="#" class="nh-item">Túi Xách</a>
    <a href="#" class="nh-item">Nước Hoa</a>
    <a href="#" class="nh-item">Mỹ Phẩm</a>
    <a href="#" class="nh-item">Giày</a>
    <a href="#" class="nh-item">Thời Trang</a>
    <a href="#" class="nh-item">Mũ Nón</a>
    <a href="#" class="nh-item">Kính Mắt</a>
    <a href="#" class="nh-item">Son Môi</a>
    <a href="#" class="nh-item">Trang Sức</a>
    <a href="#" class="nh-item">Trang Điểm</a>
  </div>
</nav>

<div class="main-layout">
  <aside class="sidebar-filter">
    <!-- GIỚI TÍNH -->
    <div class="filter-section">
      <div class="filter-title">Giới Tính</div>
      <div class="filter-list">
        <?php 
          $genders = ['nam' => 'Nam', 'nữ' => 'Nữ', 'unisex' => 'Unisex', 'trẻ em' => 'Trẻ em'];
          foreach($genders as $key => $label):
            $count = $filterCounts['gender'][$key] ?? 0;
        ?>
          <div class="filter-item">
            <input type="checkbox"> <?php echo $label; ?> 
            <span class="count-text">(<?php echo $count; ?>)</span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- KIỂU DÁNG -->
    <div class="filter-section">
      <div class="filter-title">Kiểu Dáng</div>
      <div class="filter-list">
        <?php 
          $styles = ['Áo khoác', 'Áo Polo', 'Áo sơ mi', 'Áo phông', 'Áo thun'];
          foreach($styles as $s):
            $count = $filterCounts['style'][$s] ?? 0;
            if ($count > 0 || in_array($s, ['Áo Polo', 'Áo sơ mi'])): // Show common styles even if 0
        ?>
          <div class="filter-item">
            <input type="checkbox"> <?php echo $s; ?> 
            <span class="count-text">(<?php echo $count; ?>)</span>
          </div>
        <?php endif; endforeach; ?>
      </div>
    </div>

    <!-- MÀU SẮC -->
    <div class="filter-section">
      <div class="filter-title">Màu Sắc</div>
      <div class="color-grid">
        <div class="color-dot" style="background:#000;" title="Đen"></div>
        <div class="color-dot" style="background:#fff; border:1px solid #ddd;" title="Trắng"></div>
        <div class="color-dot" style="background:pink;" title="Hồng"></div>
        <div class="color-dot" style="background:gold;" title="Vàng"></div>
      </div>
    </div>

    <!-- SIZE -->
    <div class="filter-section">
      <div class="filter-title">Size Thời Trang</div>
      <div class="filter-list">
        <?php 
          $sizes = ['S', 'M', 'L', 'XL', 'XXL'];
          foreach($sizes as $sz):
            $count = $filterCounts['size'][$sz] ?? 0;
        ?>
          <div class="filter-item">
            <input type="checkbox"> <?php echo $sz; ?> 
            <span class="count-text">(<?php echo $count; ?>)</span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- GIÁ -->
    <div class="filter-section">
      <div class="filter-title">Khoảng Giá</div>
      <div class="price-inputs">
        <input type="text" placeholder="₫ Từ">
        <span>-</span>
        <input type="text" placeholder="₫ Đến">
      </div>
      <button class="price-btn">ÁP DỤNG</button>
    </div>
  </aside>

  <div class="main-content">
