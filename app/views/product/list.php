<?php require_once 'app/views/shares/header.php'; ?>

<!-- Banner / Hero - LUXURY GOLD STYLE -->
<div style="background: linear-gradient(135deg, #FFD700 0%, #D4AF37 100%); border-radius:8px; padding:25px 35px; margin-bottom:25px; display:flex; align-items:center; justify-content:space-between; overflow:hidden; position:relative; box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);">
  <div style="position:absolute;right:-30px;top:-30px;width:180px;height:180px;background:rgba(255,255,255,0.15);border-radius:50%;"></div>
  <div style="position:absolute;right:60px;bottom:-50px;width:130px;height:130px;background:rgba(255,255,255,0.12);border-radius:50%;"></div>
  <div>
    <h1 style="color:#000;font-family:'Playfair Display', serif;font-size:2rem;font-weight:700;margin:0 0 6px;text-transform:uppercase;letter-spacing:2px;">BinGucci Store</h1>
    <p style="color:#222;margin:0;font-size:1rem;font-weight:500;">Thế giới Hàng Hiệu – Khẳng định Đẳng cấp – Giao hàng Toàn quốc</p>
  </div>
  <?php if (SessionHelper::isAdmin()): ?>
  <a href="/ChuNguyenGiaBao/Product/add"
     style="background:#000;color:#FFD700;font-weight:700;font-size:0.9rem;padding:12px 24px;border-radius:30px;text-decoration:none;white-space:nowrap;flex-shrink:0;transition:0.3s;box-shadow: 0 4px 10px rgba(0,0,0,0.2);"
     onmouseover="this.style.background='#222';this.style.transform='scale(1.05)'" onmouseout="this.style.background='#000';this.style.transform='scale(1)'">
    + NHẬP KHO MỚI
  </a>
  <?php endif; ?>
</div>

<!-- Promo strips (Fashion-style highlight bar) -->
<div style="display:flex;gap:12px;margin-bottom:25px;flex-wrap:wrap;">
  <div style="flex:1;min-width:180px;background:#fff;border:1px solid #eee;border-radius:8px;padding:15px;display:flex;align-items:center;gap:12px;box-shadow:0 2px 5px rgba(0,0,0,0.02);">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2"><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
    <div>
      <p style="margin:0;font-weight:700;font-size:0.85rem;color:#000;">Miễn phí vận chuyển</p>
      <p style="margin:0;font-size:0.75rem;color:#888;">Đơn hàng từ 500.000đ</p>
    </div>
  </div>
  <div style="flex:1;min-width:180px;background:#fff;border:1px solid #eee;border-radius:8px;padding:15px;display:flex;align-items:center;gap:12px;">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
    <div>
      <p style="margin:0;font-weight:700;font-size:0.85rem;color:#000;">Hàng hiệu chính hãng</p>
      <p style="margin:0;font-size:0.75rem;color:#888;">Cam kết 100% Authentic</p>
    </div>
  </div>
  <div style="flex:1;min-width:180px;background:#fff;border:1px solid #eee;border-radius:8px;padding:15px;display:flex;align-items:center;gap:12px;">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
    <div>
      <p style="margin:0;font-weight:700;font-size:0.85rem;color:#000;">Đổi trả 30 ngày</p>
      <p style="margin:0;font-size:0.75rem;color:#888;">Thủ tục nhanh chóng</p>
    </div>
  </div>
  <div style="flex:1;min-width:180px;background:#fff;border:1px solid #eee;border-radius:8px;padding:15px;display:flex;align-items:center;gap:12px;">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2"><path d="M20 7h-9l-2-2H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/></svg>
    <div>
      <p style="margin:0;font-weight:700;font-size:0.85rem;color:#000;">Đóng gói cao cấp</p>
      <p style="margin:0;font-size:0.75rem;color:#888;">Chuẩn phong cách Luxury</p>
    </div>
  </div>
</div>

<!-- Product list heading -->
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:8px;">
  <h2 style="font-size:1.1rem;font-weight:700;color:#000;margin:0;display:flex;align-items:center;gap:10px;text-transform:uppercase;">
    <span style="display:inline-block;width:5px;height:22px;background:#D4AF37;border-radius:2px;vertical-align:middle;"></span>
    Bộ Sưu Tập Mới Nhất
    <span style="font-size:0.85rem;font-weight:400;color:#888;text-transform:none;">
      (<span id="visibleCount">0</span>/<span id="totalCount">0</span> sản phẩm)
    </span>
  </h2>
  
  <select style="border:1px solid #ddd;border-radius:4px;padding:8px 15px;font-size:0.85rem;color:#333;outline:none;background:#fff;cursor:pointer;">
    <option>Sắp xếp: Mặc định</option>
    <option>Giá: Thấp đến Cao</option>
    <option>Giá: Cao đến Thấp</option>
    <option>Sản phẩm mới nhất</option>
  </select>
</div>

<!-- Hidden synced search input -->
<input type="hidden" id="searchInput" value="<?php echo htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES); ?>">

<?php if (!empty($products)): ?>
<div class="row" id="productGrid" style="margin:0 -8px;">
  <?php foreach ($products as $product): ?>
    <?php
      $cat   = $product->category_name ?? 'Xu hướng';
      $img   = !empty($product->image) ? "/ChuNguyenGiaBao/" . $product->image : "https://via.placeholder.com/400x500?text=BinGucci+Luxury";
      $name  = $product->name ?? '';
      $desc  = $product->description ?? '';
      $price = is_numeric($product->price ?? null) ? (float)$product->price : 0;
      $oldPrice = $price * 1.15; // demo discount
    ?>
    <div class="col-lg-4 col-md-6 mb-4 product-item" style="padding:0 8px;" data-search="<?php echo htmlspecialchars(mb_strtolower($name.' '.$desc.' '.$cat,'UTF-8'),ENT_QUOTES,'UTF-8'); ?>">
      <div style="background:#fff;border:1px solid #f2f2f2;border-radius:0;overflow:hidden;display:flex;flex-direction:column;height:100%;transition:0.3s;"
           onmouseover="this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';this.style.transform='translateY(-5px)'"
           onmouseout="this.style.boxShadow='none';this.style.transform='none'">

        <!-- Image Wrapper -->
        <div style="height:320px;overflow:hidden;background:#fcfcfc;position:relative;">
          <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($name,ENT_QUOTES,'UTF-8'); ?>"
               style="width:100%;height:100%;object-fit:cover;" />
          <span style="position:absolute;top:15px;left:15px;background:#000;color:#fff;font-size:0.7rem;font-weight:700;padding:4px 10px;text-transform:uppercase;letter-spacing:1px;">New Arrival</span>
        </div>

        <!-- Info -->
        <div style="padding:20px;flex:1;display:flex;flex-direction:column;text-align:center;">
          <p style="font-size:0.75rem;color:#D4AF37;margin:0 0 8px;text-transform:uppercase;letter-spacing:1.5px;font-weight:600;">
            <?php echo htmlspecialchars($cat,ENT_QUOTES,'UTF-8'); ?>
          </p>
          <a href="/ChuNguyenGiaBao/Product/show/<?php echo $product->id; ?>"
             style="font-family:'Playfair Display', serif;font-size:1.15rem;font-weight:700;color:#000;margin-bottom:8px;display:block;line-height:1.2;">
            <?php echo htmlspecialchars($name,ENT_QUOTES,'UTF-8'); ?>
          </a>
          <p style="font-size:0.85rem;color:#666;margin:0 0 15px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;flex:1;">
            <?php echo htmlspecialchars($desc,ENT_QUOTES,'UTF-8'); ?>
          </p>

          <div style="margin-bottom:15px;">
            <span style="font-size:1.1rem;font-weight:700;color:#000;">
              <?php echo number_format($price,0,',','.'); ?>₫
            </span>
            <span style="font-size:0.85rem;color:#bbb;text-decoration:line-through;margin-left:8px;">
              <?php echo number_format($oldPrice,0,',','.'); ?>₫
            </span>
          </div>

          <!-- Buttons -->
          <div style="display:flex;flex-direction:column;gap:8px;">
            <a href="/ChuNguyenGiaBao/Product/addToCart/<?php echo $product->id; ?>"
               style="background:#000;color:#fff;padding:12px;font-weight:700;font-size:0.85rem;text-transform:uppercase;letter-spacing:1px;transition:0.3s;"
               onmouseover="this.style.background='#D4AF37'" onmouseout="this.style.background='#000'">
              Thêm vào giỏ hàng
            </a>
            
            <?php if (SessionHelper::isAdmin()): ?>
            <div style="display:flex;gap:5px;">
              <a href="/ChuNguyenGiaBao/Product/edit/<?php echo $product->id; ?>"
                 style="flex:1;padding:8px;font-size:0.75rem;border:1px solid #ddd;color:#333;font-weight:600;">Sửa</a>
              <a href="/ChuNguyenGiaBao/Product/delete/<?php echo $product->id; ?>"
                 onclick="return confirm('Xóa sản phẩm này?')"
                 style="flex:1;padding:8px;font-size:0.75rem;border:1px solid #ffcccc;color:red;font-weight:600;">Xóa</a>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php else: ?>
  <div style="text-align:center;padding:100px 20px;background:#fcfcfc;border:1px solid #eee;">
    <p style="color:#aaa;font-size:1rem;margin:0;">Bộ sưu tập đang được cập nhật...</p>
  </div>
<?php endif; ?>

<script>
(function(){
  var items   = Array.prototype.slice.call(document.querySelectorAll('.product-item'));
  var visible = document.getElementById('visibleCount');
  var total   = document.getElementById('totalCount');
  if (!visible || !total) return;
  total.textContent = items.length;
  function filter(q){
    q = (q||'').toLowerCase().trim();
    var c = 0;
    items.forEach(function(el){
      var ok = !q || el.getAttribute('data-search').toLowerCase().indexOf(q) !== -1;
      el.style.display = ok ? '' : 'none';
      if(ok) c++;
    });
    visible.textContent = c;
  }
  filter(document.getElementById('searchInput').value);
})();
</script>

<?php require_once 'app/views/shares/footer.php'; ?>