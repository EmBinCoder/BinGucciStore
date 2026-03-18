<?php include 'app/views/shares/header.php'; ?>

<div style="background: #fff; min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 40px 20px;">
    <div style="width: 100%; max-width: 600px; background: #fff; border: 1px solid #eee; border-radius: 8px; box-shadow: 0 15px 35px rgba(0,0,0,0.05); overflow: hidden;">
        
        <!-- Header Card -->
        <div style="background: #000; padding: 40px 20px; text-align: center;">
            <h2 style="font-family: 'Playfair Display', serif; color: #D4AF37; font-size: 2rem; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 3px;">Join Us</h2>
            <p style="color: #888; font-size: 0.85rem; letter-spacing: 1px;">TẠO TÀI KHOẢN BINGUCCI STORE</p>
        </div>

        <div style="padding: 40px 30px;">
            <?php if (isset($errors)): ?>
                <div style="background: #fff5f5; color: #e53e3e; padding: 15px; border-radius: 4px; font-size: 0.85rem; margin-bottom: 25px; border-left: 4px solid #e53e3e;">
                    <ul style="margin: 0; padding-left: 20px;">
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo $err; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="/ChuNguyenGiaBao/account/save" method="post">
                <div class="row">
                    <div class="col-md-6" style="margin-bottom: 20px;">
                        <label style="display: block; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #333; margin-bottom: 8px;">Tên đăng nhập</label>
                        <input type="text" name="username" placeholder="Ví dụ: bingucci_01" required
                               style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 0; outline: none; transition: 0.3s; font-size: 0.9rem;"
                               onfocus="this.style.borderColor='#D4AF37'" onblur="this.style.borderColor='#ddd'">
                    </div>
                    <div class="col-md-6" style="margin-bottom: 20px;">
                        <label style="display: block; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #333; margin-bottom: 8px;">Họ và Tên</label>
                        <input type="text" name="fullname" placeholder="Nguyễn Văn A" required
                               style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 0; outline: none; transition: 0.3s; font-size: 0.9rem;"
                               onfocus="this.style.borderColor='#D4AF37'" onblur="this.style.borderColor='#ddd'">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6" style="margin-bottom: 20px;">
                        <label style="display: block; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #333; margin-bottom: 8px;">Mật khẩu</label>
                        <input type="password" name="password" placeholder="••••••••" required
                               style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 0; outline: none; transition: 0.3s; font-size: 0.9rem;"
                               onfocus="this.style.borderColor='#D4AF37'" onblur="this.style.borderColor='#ddd'">
                    </div>
                    <div class="col-md-6" style="margin-bottom: 25px;">
                        <label style="display: block; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #333; margin-bottom: 8px;">Xác nhận mật khẩu</label>
                        <input type="password" name="confirmpassword" placeholder="••••••••" required
                               style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 0; outline: none; transition: 0.3s; font-size: 0.9rem;"
                               onfocus="this.style.borderColor='#D4AF37'" onblur="this.style.borderColor='#ddd'">
                    </div>
                </div>

                <button type="submit" 
                        style="width: 100%; background: #000; color: #fff; border: none; padding: 15px; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 2px; cursor: pointer; transition: 0.3s; margin-top: 10px;"
                        onmouseover="this.style.background='#D4AF37'" onmouseout="this.style.background='#000'">
                    Đăng ký tài khoản
                </button>
            </form>

            <div style="margin-top: 30px; text-align: center; border-top: 1px solid #f0f0f0; padding-top: 25px;">
                <p style="font-size: 0.85rem; color: #666; margin: 0;">
                    Đã có tài khoản? 
                    <a href="/ChuNguyenGiaBao/account/login" style="color: #000; font-weight: 700; text-decoration: none; border-bottom: 2px solid #D4AF37; padding-bottom: 2px;">Đăng nhập</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
