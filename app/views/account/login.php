<?php include 'app/views/shares/header.php'; ?>

<div style="background: #fff; min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 40px 20px;">
    <div style="width: 100%; max-width: 450px; background: #fff; border: 1px solid #eee; border-radius: 8px; box-shadow: 0 15px 35px rgba(0,0,0,0.05); overflow: hidden;">
        
        <!-- Header Card -->
        <div style="background: #000; padding: 40px 20px; text-align: center;">
            <h2 style="font-family: 'Playfair Display', serif; color: #D4AF37; font-size: 2rem; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 3px;">Welcome Back</h2>
            <p style="color: #888; font-size: 0.85rem; letter-spacing: 1px;">ĐĂNG NHẬP VÀO BINGUCCI STORE</p>
        </div>

        <div style="padding: 40px 30px;">
            <?php if(isset($error)): ?>
                <div style="background: #fff5f5; color: #e53e3e; padding: 12px; border-radius: 4px; font-size: 0.85rem; margin-bottom: 25px; border-left: 4px solid #e53e3e;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="/ChuNguyenGiaBao/account/checklogin" method="post">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #333; margin-bottom: 8px;">Tên đăng nhập</label>
                    <input type="text" name="username" required
                           style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 0; outline: none; transition: 0.3s; font-size: 0.9rem;"
                           onfocus="this.style.borderColor='#D4AF37'" onblur="this.style.borderColor='#ddd'">
                </div>

                <div style="margin-bottom: 25px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <label style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #333; margin: 0;">Mật khẩu</label>
                        <a href="#" style="font-size: 0.7rem; color: #888; text-decoration: none;">Quên mật khẩu?</a>
                    </div>
                    <input type="password" name="password" required
                           style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 0; outline: none; transition: 0.3s; font-size: 0.9rem;"
                           onfocus="this.style.borderColor='#D4AF37'" onblur="this.style.borderColor='#ddd'">
                </div>

                <button type="submit" 
                        style="width: 100%; background: #000; color: #fff; border: none; padding: 15px; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 2px; cursor: pointer; transition: 0.3s;"
                        onmouseover="this.style.background='#D4AF37'" onmouseout="this.style.background='#000'">
                    Đăng nhập ngay
                </button>
            </form>

            <div style="margin-top: 30px; text-align: center; border-top: 1px solid #f0f0f0; padding-top: 25px;">
                <p style="font-size: 0.85rem; color: #666; margin: 0;">
                    Chưa có tài khoản? 
                    <a href="/ChuNguyenGiaBao/account/register" style="color: #000; font-weight: 700; text-decoration: none; border-bottom: 2px solid #D4AF37; padding-bottom: 2px;">Tham gia ngay</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>
