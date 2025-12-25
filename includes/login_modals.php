<!-- LOGIN MODAL -->
<div class="modal-overlay" id="loginModal">
    <div class="login-modal login-twoside">
        
        <div class="modal-image">
            <img src="images/logo4.png" alt="Đăng nhập để nhận ưu đãi">
            <div class="image-caption">
                <h3>Thành viên WShop</h3>
                <p>Mở khóa hàng ngàn ưu đãi độc quyền ngay!</p>
            </div>
        </div>

        <div class="modal-content">
            <button class="close-btn" onclick="closeModal()">&times;</button> 

            <div class="header-coolclub">
                <img src="images/logo4.png" alt="COOLCLUB Logo" class="logo">
                <h2>Rất nhiều đặc quyền và quyền lợi mua sắm đang chờ bạn</h2>
                <p>Quyền lợi chỉ dành cho bạn khi tham gia Coolclub</p>
            </div>

            <div class="benefits-row">
                <div class="benefit-item"><span class="icon">%</span><p><strong>Voucher</strong> ưu đãi</p></div>
                <div class="benefit-item"><span class="icon">🎁</span><p><strong>Quà tặng</strong> độc quyền</p></div>
                <div class="benefit-item"><span class="icon">💰</span><p><strong>Hoàn tiền</strong> CoolCash</p></div>
            </div>
            
            <div class="separator"></div>

            <form class="login-form">
                <div class="input-group">
                    <input type="text" id="email_phone" name="email_phone" placeholder="Email/SĐT của bạn">
                </div>
                <div class="input-group password-group">
                    <input type="password" id="password" name="password" placeholder="Mật khẩu">
                    <span class="password-toggle" onclick="togglePassword()">👁️</span> 
                </div>
                <button type="submit" class="login-btn">ĐĂNG NHẬP</button>
            </form>

            <div class="footer-links">
                <a href="#" class="register-link">Đăng ký tài khoản mới</a>
                <a href="#" class="forgot-link">Quên mật khẩu</a>
            </div>
        </div>
    </div>
</div>

<!-- REGISTER MODAL -->
<div class="modal-overlay" id="registerModal">
    <div class="login-modal register-form-container">
        <button class="close-btn" onclick="closeRegisterModal()">&times;</button>
        
        <div class="header-coolclub">
            <h2>ĐĂNG KÝ TÀI KHOẢN</h2>
        </div>
        
        <form class="register-form-fields" id="registerForm">
            
            <div class="input-row">
                <div class="input-group half-width">
                    <input type="text" id="full_name" name="full_name" placeholder="Họ và tên">
                </div>
                <div class="input-group half-width">
                    <input type="tel" id="phone_number" name="phone_number" placeholder="Số điện thoại">
                </div>
            </div>

            <div class="input-group full-width">
                <input type="email" id="register_email" name="email" placeholder="Email">
            </div>

            <div class="input-group full-width password-group">
                <input type="password" id="register_password" name="password" placeholder="Mật khẩu">
                <span class="password-toggle" onclick="toggleRegisterPassword()">👁️</span>
            </div>

            <button type="submit" class="login-btn register-btn">ĐĂNG KÝ TÀI KHOẢN</button>
        </div>

        <div class="footer-links">
            <a href="#" class="login-link" onclick="switchToLoginModal()">Đăng nhập</a>
            <a href="#" class="forgot-link">Quên mật khẩu</a>
        </div>
        </form>
    </div>
</div>

