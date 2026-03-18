<?php include 'app/views/shares/header.php'; ?>

<div style="background: #fafafa; min-height: 80vh; padding: 50px 0;">
    <div class="container">
        <!-- Breadcrumb -->
        <nav style="margin-bottom: 30px;">
            <p style="font-size: 0.8rem; color: #888; text-transform: uppercase; letter-spacing: 1px;">
                <a href="/ChuNguyenGiaBao/Product/" style="color: #000; font-weight: 700;">Trang chủ</a> 
                <span style="margin: 0 10px;">/</span> 
                <a href="/ChuNguyenGiaBao/Product/cart" style="color: #888;">Giỏ hàng</a>
                <span style="margin: 0 10px;">/</span> 
                <span style="color: #D4AF37; font-weight: 700;">Thanh toán</span>
            </p>
        </nav>

        <form method="POST" action="/ChuNguyenGiaBao/Product/processCheckout">
            <div class="row">
                <!-- Left Column: Shipping Info -->
                <div class="col-lg-7">
                    <div style="background: #fff; padding: 40px; border: 1px solid #eee; border-radius: 4px;">
                        <h2 style="font-family: 'Playfair Display', serif; font-size: 1.8rem; margin-bottom: 30px; color: #000;">Thông tin giao hàng</h2>
                        
                        <div class="form-group mb-4">
                            <label style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #555; display: block; margin-bottom: 10px;">Họ và Tên người nhận</label>
                            <input type="text" name="name" class="form-control" required 
                                   style="border-radius: 0; padding: 12px 15px; border: 1px solid #ddd; outline: none; transition: 0.3s;"
                                   onfocus="this.style.borderColor='#D4AF37'" onblur="this.style.borderColor='#ddd'">
                        </div>

                        <div class="form-group mb-4">
                            <label style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #555; display: block; margin-bottom: 10px;">Số điện thoại</label>
                            <input type="text" name="phone" class="form-control" required
                                   style="border-radius: 0; padding: 12px 15px; border: 1px solid #ddd; outline: none; transition: 0.3s;"
                                   onfocus="this.style.borderColor='#D4AF37'" onblur="this.style.borderColor='#ddd'">
                        </div>

                        <div class="form-group mb-4">
                            <label style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #555; display: block; margin-bottom: 10px;">Địa chỉ nhận hàng (Số nhà, Tên đường...)</label>
                            <textarea name="address" class="form-control" rows="3" required
                                      style="border-radius: 0; padding: 12px 15px; border: 1px solid #ddd; outline: none; transition: 0.3s;"
                                      onfocus="this.style.borderColor='#D4AF37'" onblur="this.style.borderColor='#ddd'"></textarea>
                        </div>

                        <h2 style="font-family: 'Playfair Display', serif; font-size: 1.8rem; margin: 50px 0 30px; color: #000;">Phương thức thanh toán</h2>
                        
                        <div style="display: flex; flex-direction: column; gap: 15px;">
                            <!-- COD -->
                            <label style="display: block; cursor: pointer;">
                                <input type="radio" name="payment_method" value="cod" checked style="display: none;">
                                <div class="payment-option" style="display: flex; align-items: center; gap: 20px; padding: 25px; border: 2px solid #D4AF37; background: #fff; transition: 0.3s;">
                                    <div style="width: 45px; height: 45px; background: #f9f9f9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="#000" stroke-width="2" fill="none"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; font-size: 1rem; color: #000;">Thanh toán khi nhận hàng (COD)</div>
                                        <div style="font-size: 0.75rem; color: #888;">Trả tiền mặt khi nhân viên giao hàng tới</div>
                                    </div>
                                    <div style="margin-left: auto; width: 22px; height: 22px; border: 2px solid #D4AF37; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <div style="width: 12px; height: 12px; background: #D4AF37; border-radius: 50%;"></div>
                                    </div>
                                </div>
                            </label>

                            <!-- VISA -->
                            <label style="display: block; cursor: pointer;">
                                <input type="radio" name="payment_method" value="visa" style="display: none;">
                                <div class="payment-option" style="display: flex; align-items: center; gap: 20px; padding: 25px; border: 1px solid #eee; background: #fff; transition: 0.3s;">
                                    <div style="width: 45px; height: 45px; background: #f9f9f9; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="#000" stroke-width="2" fill="none"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; font-size: 1rem; color: #000;">Thẻ Visa / Mastercard</div>
                                        <div style="font-size: 0.75rem; color: #888;">Hỗ trợ thẻ ngân hàng quốc tế & nội địa</div>
                                    </div>
                                    <div style="margin-left: auto; width: 22px; height: 22px; border: 2px solid #ddd; border-radius: 50%;"></div>
                                </div>
                            </label>

                            <!-- MOMO -->
                            <label style="display: block; cursor: pointer;">
                                <input type="radio" name="payment_method" value="momo" style="display: none;">
                                <div class="payment-option" style="display: flex; align-items: center; gap: 20px; padding: 25px; border: 1px solid #eee; background: #fff; transition: 0.3s;">
                                    <div style="width: 45px; height: 45px; overflow: hidden; border-radius: 8px;">
                                        <img src="https://itop.website/storage/mo-mo-logo-1.png" style="width:100%; height:100%; object-fit:cover;">
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; font-size: 1rem; color: #000;">Ví Điện Tử MoMo</div>
                                        <div style="font-size: 0.75rem; color: #888;">Thanh toán siêu nhanh qua ứng dụng MoMo</div>
                                    </div>
                                    <div style="margin-left: auto; width: 22px; height: 22px; border: 2px solid #ddd; border-radius: 50%;"></div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Order Summary -->
                <div class="col-lg-5">
                    <div style="background: #000; color: #fff; padding: 40px; border-radius: 4px; position: sticky; top: 20px;">
                        <h2 style="font-family: 'Playfair Display', serif; font-size: 1.5rem; margin-bottom: 30px; color: #D4AF37; text-transform: uppercase; letter-spacing: 2px;">Đơn hàng của bạn</h2>
                        
                        <div style="margin-bottom: 30px;">
                            <?php 
                            $total = 0;
                            if (isset($_SESSION['cart'])):
                                foreach ($_SESSION['cart'] as $item): 
                                    $subtotal = $item['price'] * $item['quantity'];
                                    $total += $subtotal;
                            ?>
                                <div style="display: flex; justify-content: space-between; margin-bottom: 15px; border-bottom: 1px solid #333; padding-bottom: 10px;">
                                    <div style="flex: 1;">
                                        <p style="margin: 0; font-size: 0.9rem; font-weight: 600;"><?php echo htmlspecialchars($item['name']); ?></p>
                                        <p style="margin: 0; font-size: 0.75rem; color: #888;">Số lượng: <?php echo $item['quantity']; ?></p>
                                    </div>
                                    <div style="text-align: right;">
                                        <p style="margin: 0; font-size: 0.9rem; font-weight: 700; color: #D4AF37;"><?php echo number_format($subtotal, 0, ',', '.'); ?>₫</p>
                                    </div>
                                </div>
                            <?php endforeach; endif; ?>
                        </div>

                        <div style="border-top: 1px solid #444; padding-top: 20px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
                            <p style="font-size: 1.1rem; font-weight: 700; margin: 0; text-transform: uppercase; letter-spacing: 2px;">Tổng thanh toán</p>
                            <p style="font-size: 1.5rem; font-weight: 700; margin: 0; color: #D4AF37;"><?php echo number_format($total, 0, ',', '.'); ?>₫</p>
                        </div>

                        <button type="submit" 
                                style="width: 100%; background: #D4AF37; color: #000; border: none; padding: 18px; font-weight: 800; text-transform: uppercase; font-size: 1rem; letter-spacing: 2px; cursor: pointer; transition: 0.3s; margin-bottom: 15px;"
                                onmouseover="this.style.background='#fff';this.style.color='#000'" onmouseout="this.style.background='#D4AF37';this.style.color='#000'">
                            HOÀN TẤT ĐẶT HÀNG
                        </button>
                        <a href="/ChuNguyenGiaBao/Product/cart" style="display: block; text-align: center; color: #888; font-size: 0.8rem; text-decoration: none;"> Quay lại giỏ hàng</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    .payment-option:hover {
        border-color: #D4AF37 !important;
        transform: translateY(-2px);
    }
    input[type="radio"]:checked + .payment-option {
        border-color: #D4AF37 !important;
        background: #fffdf8 !important;
    }
    input[type="radio"]:checked + .payment-option div:last-child {
        border-color: #D4AF37 !important;
    }
</style>

<script>
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.payment-option').forEach(div => {
                div.style.borderColor = '#eee';
                div.style.background = '#fff';
                div.querySelector('div:last-child').innerHTML = '';
                div.querySelector('div:last-child').style.borderColor = '#ddd';
            });
            if (this.checked) {
                const parentDiv = this.nextElementSibling;
                parentDiv.style.borderColor = '#D4AF37';
                parentDiv.style.background = '#fffdf8';
                const circle = parentDiv.querySelector('div:last-child');
                circle.style.borderColor = '#D4AF37';
                circle.innerHTML = '<div style="width: 12px; height: 12px; background: #D4AF37; border-radius: 50%;"></div>';
            }
        });
    });
</script>

<?php include 'app/views/shares/footer.php'; ?>
