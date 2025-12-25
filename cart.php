<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - WShop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <a href="index.php" class="logo">
        <img src="images/logo4.png" alt="WShop">
    </a>
    <nav class="menu">
        <div class="nav-item"><a href="index.php">Trang chủ</a></div>
        <div class="nav-item"><a href="products.php?cat=ao-nam">Áo Nam</a></div>
        <div class="nav-item"><a href="products.php?cat=quan-nam">Quần Nam</a></div>
        <div class="nav-item"><a href="products.php?cat=ao-nu">Áo Nữ</a></div>
        <div class="nav-item"><a href="products.php?cat=quan-nu">Quần Nữ</a></div>
        <div class="nav-item"><a href="products.php?cat=the-thao-nam">Thể Thao</a></div>
    </nav>
    <div class="actions">
        <div class="search-wrapper">
            <input type="text" id="searchInput" placeholder="Tìm kiếm..." autocomplete="off">
            <span class="search-icon">🔍</span>
            <button class="search-close" id="searchClose" style="display: none;">×</button>
        </div>
        <a href="#" id="loginLink">Đăng nhập</a>
        <button id="accountBtn" style="display:none;">👤</button>
        <div class="cart-icon-wrapper">
            <a href="cart.php" id="cartIcon" class="cart-link">🛒</a>
            <span id="cartBadge" class="cart-badge" style="display: none;">0</span>
        </div>
    </div>
</header>

<div id="accountPanel" style="display:none; position:fixed; top:80px; right:20px; background:#fff; border:1px solid #ccc; padding:16px; z-index:1000; min-width:260px; box-shadow:0 4px 16px rgba(0,0,0,0.15);">
    <h3 style="margin-top:0;">Tài khoản</h3>
    <div><strong>Họ tên:</strong> <span id="accName"></span></div>
    <div><strong>Email:</strong> <span id="accEmail"></span></div>
    <div><strong>Điện thoại:</strong> <span id="accPhone"></span></div>
    <hr>
    <div>Điểm Tích lũy của bạn:</div>
    <div>Cấp độ khách hàng: <strong>SILVER</strong></div>
    <div id="accAdminLink" style="margin-top:8px; display:none;">
        <a href="admin_products.php" style="color:#000; font-weight:bold;">Quản lý quần áo</a><br>
        <a href="admin_orders.php" style="color:#28a745; font-weight:bold; margin-top:5px; display:inline-block;">📋 Quản lý đơn hàng</a>
    </div>
    <div style="margin-top:8px;">
        <a href="orders.php" style="color:#007bff; font-weight:bold;">📦 Xem đơn đặt hàng</a>
    </div>
    <div style="margin-top:8px;"><a href="#" id="accLogout">Đăng xuất</a></div>
</div>

<!-- SEARCH MODAL -->
<div id="searchModal" class="search-modal">
    <div class="search-modal-content">
        <div class="search-modal-header">
            <h3>Kết quả tìm kiếm</h3>
            <button class="search-modal-close" onclick="closeSearchModal()">×</button>
        </div>
        <div id="searchResults" class="search-results">
            <div class="search-empty">Nhập từ khóa để tìm kiếm</div>
        </div>
        <div class="search-modal-footer">
            <a href="#" id="viewAllResults" class="view-all-btn" style="display: none;">XEM TẤT CẢ</a>
        </div>
    </div>
</div>

<div class="checkout-container">
    <div class="checkout-wrapper">
        <!-- PHẦN BÊN TRÁI: THÔNG TIN VẬN CHUYỂN -->
        <div class="checkout-left">
            <!-- THÔNG TIN VẬN CHUYỂN -->
            <div class="checkout-section">
                <h2>Thông tin vận chuyển</h2>
                
                <form class="shipping-form">
                    <div class="form-group">
                        <label>Họ tên</label>
                        <div class="name-input-group">
                            <select class="salutation-select">
                                <option>Anh/Chị</option>
                                <option>Ông</option>
                                <option>Bà</option>
                            </select>
                            <input type="text" id="fullName" placeholder="Nhập họ tên" value="">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Số điện thoại <span style="color: red;">*</span></label>
                        <input type="tel" id="phone" placeholder="Nhập số điện thoại" value="" required pattern="[0-9]{10,11}">
                        <small style="color: #666; font-size: 12px;">Ví dụ: 0901234567</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Email <span style="color: red;">*</span></label>
                        <input type="email" id="email" placeholder="Nhập email" value="" required>
                        <small style="color: #666; font-size: 12px;">Ví dụ: example@email.com</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Địa chỉ (trước sáp nhập)</label>
                        <input type="text" id="address" placeholder="Nhập địa chỉ" value="">
                    </div>
                    
                    <div class="form-group">
                        <label>Chọn tỉnh/thành phố</label>
                        <input type="text" id="province" placeholder="Chọn tỉnh/thành phố" value="">
                    </div>
                    
                    <div class="form-group">
                        <label>Ghi chú</label>
                        <input type="text" id="note" placeholder="Nhập ghi chú" value="">
                    </div>
                    
                    <div class="form-checkboxes">
                        <label class="checkbox-label">
                            <input type="checkbox" id="callOther">
                            <span>Gọi người khác nhận hàng (nếu có)</span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" id="vatInvoice">
                            <span>Xuất hoá đơn VAT</span>
                        </label>
                    </div>
                </form>
            </div>
            
            <!-- HÌNH THỨC THANH TOÁN -->
            <div class="checkout-section">
                <h2>Hình thức thanh toán</h2>
                <div class="payment-methods">
                    <label class="payment-option">
                        <input type="radio" name="payment" value="cod" checked>
                        <div class="payment-content">
                            <span class="payment-icon">🚚</span>
                            <span>Thanh toán khi nhận hàng</span>
                        </div>
                    </label>
                </div>
            </div>
        </div>
        
        <!-- PHẦN BÊN PHẢI: GIỎ HÀNG -->
        <div class="checkout-right">
            <!-- GIỎ HÀNG -->
            <div class="checkout-section">
                <div class="cart-header">
                    <label class="checkbox-label">
                        <input type="checkbox" id="selectAll" checked>
                        <span>Tất cả sản phẩm</span>
                    </label>
                    <button class="btn-delete-all" onclick="deleteAllItems()">Xóa tất cả</button>
                </div>
                
                <div id="cartItemsList" class="cart-items-list">
                    <!-- Sản phẩm sẽ được load từ localStorage -->
                </div>
                
                <!-- MÃ GIỚI THIỆU -->
                <div class="referral-section">
                    <label>Mã giới thiệu bạn bè</label>
                    <button class="btn-enter-code">Nhập mã</button>
                </div>
                
                <!-- CÁC TÙY CHỌN KHÁC -->
                <div class="other-options">
                    <label class="checkbox-label">
                        <input type="checkbox" id="giftOption">
                        <span>Quà tặng Người thân/Bạn bè</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" id="useCoolcash">
                        <span>Sử dụng Coolcash (Bạn đang có: <strong id="coolcashAmount">50.000</strong> CoolCash)</span>
                    </label>
                </div>
            </div>
            
            <!-- CHI TIẾT THANH TOÁN -->
            <div class="checkout-section payment-summary">
                <div class="payment-total">
                    <span>Tổng tiền:</span>
                    <strong id="finalTotal">0₫</strong>
                </div>
                <div class="payment-benefits">
                    Hoàn <strong id="coolcashEarn">0</strong> CoolCash Tiết kiệm <strong id="totalSavings">0₫</strong>
                </div>
                <button class="btn-place-order" onclick="placeOrder()">ĐẶT HÀNG</button>
            </div>
        </div>
    </div>
</div>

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

<script>
// LOGIN/SESSION MANAGEMENT
const loginModal = document.getElementById('loginModal');
const registerModal = document.getElementById('registerModal');
const loginLinkHeader = document.getElementById('loginLink');
const accountBtn = document.getElementById('accountBtn');
const accountPanel = document.getElementById('accountPanel');
const accName = document.getElementById('accName');
const accEmail = document.getElementById('accEmail');
const accPhone = document.getElementById('accPhone');
const accLogout = document.getElementById('accLogout');
const accAdminLink = document.getElementById('accAdminLink');

function openLoginModal() {
    loginModal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    registerModal.style.display = 'none';
}

function closeModal() {
    loginModal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

function switchToRegisterModal() {
    loginModal.style.display = 'none';
    registerModal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeRegisterModal() {
    registerModal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

function switchToLoginModal() {
    registerModal.style.display = 'none';
    openLoginModal();
}

function togglePassword() {
    const passwordField = document.getElementById('password');
    const toggleIcon = document.querySelector('.password-toggle');
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.textContent = '🔒';
    } else {
        passwordField.type = 'password';
        toggleIcon.textContent = '👁️';
    }
}

function toggleRegisterPassword() {
    const passwordField = document.getElementById('register_password');
    const toggleIcon = document.querySelector('#registerModal .password-toggle');
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.textContent = '🔒';
    } else {
        passwordField.type = 'password';
        toggleIcon.textContent = '👁️';
    }
}

// Login form handler
const loginForm = document.querySelector('#loginModal .login-form');
if (loginForm) {
    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const email_phone = document.getElementById('email_phone').value;
        const password = document.getElementById('password').value;
        const loginData = { email_phone, password };
        try {
            const response = await fetch('login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(loginData)
            });
            const result = await response.json();
            if (result.success) {
                alert(result.message);
                closeModal();
                updateUI(true, result.user);
            } else {
                alert('Lỗi Đăng nhập: ' + result.message);
            }
        } catch (error) {
            console.error('Lỗi khi gửi yêu cầu:', error);
            alert('Đã xảy ra lỗi kết nối với máy chủ.');
        }
    });
}

// Register form handler
const registerForm = document.querySelector('#registerModal #registerForm');
if (registerForm) {
    registerForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const registerData = {
            full_name: document.getElementById('full_name').value,
            phone_number: document.getElementById('phone_number').value,
            email: document.getElementById('register_email').value,
            password: document.getElementById('register_password').value
        };
        try {
            const response = await fetch('register.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(registerData)
            });
            const result = await response.json();
            if (result.success) {
                alert(result.message);
                closeRegisterModal();
                switchToLoginModal();
            } else {
                alert('Lỗi Đăng ký: ' + result.message);
            }
        } catch (error) {
            console.error('Lỗi kết nối server:', error);
            alert('Đã xảy ra lỗi kết nối với máy chủ.');
        }
    });
}

// Update UI after login
function updateUI(isLoggedIn, user = null) {
    if (isLoggedIn && user) {
        if (loginLinkHeader) loginLinkHeader.style.display = 'none';
        if (accountBtn) accountBtn.style.display = 'inline-block';
        if (accName) accName.textContent = user.full_name || '';
        if (accEmail) accEmail.textContent = user.email || '';
        if (accPhone) accPhone.textContent = user.phone_number || '';
        if (user.role === 'admin' && accAdminLink) {
            accAdminLink.style.display = 'block';
        } else if (accAdminLink) {
            accAdminLink.style.display = 'none';
        }
        localStorage.setItem('isLoggedIn', 'true');
        localStorage.setItem('userData', JSON.stringify(user));
        // Auto-fill user info in checkout form
        fillUserInfo(user);
    } else {
        if (loginLinkHeader) loginLinkHeader.style.display = 'inline-block';
        if (accountBtn) accountBtn.style.display = 'none';
        if (accountPanel) accountPanel.style.display = 'none';
        if (accAdminLink) accAdminLink.style.display = 'none';
        localStorage.removeItem('isLoggedIn');
        localStorage.removeItem('userData');
    }
}

// Fill user info into checkout form
function fillUserInfo(user) {
    if (user.full_name) {
        const fullNameInput = document.getElementById('fullName');
        if (fullNameInput) fullNameInput.value = user.full_name;
    }
    if (user.email) {
        const emailInput = document.getElementById('email');
        if (emailInput) emailInput.value = user.email;
    }
    if (user.phone_number) {
        const phoneInput = document.getElementById('phone');
        if (phoneInput) phoneInput.value = user.phone_number;
    }
}

// Check session on page load
async function checkSession() {
    try {
        const response = await fetch('check_session.php');
        const result = await response.json();
        if (result.success && result.user) {
            updateUI(true, result.user);
        } else {
            const savedLogin = localStorage.getItem('isLoggedIn');
            const savedUser = localStorage.getItem('userData');
            if (savedLogin === 'true' && savedUser) {
                try {
                    const user = JSON.parse(savedUser);
                    updateUI(true, user);
                } catch (e) {
                    updateUI(false);
                }
            } else {
                updateUI(false);
            }
        }
    } catch (error) {
        console.error('Lỗi kiểm tra session:', error);
        const savedLogin = localStorage.getItem('isLoggedIn');
        const savedUser = localStorage.getItem('userData');
        if (savedLogin === 'true' && savedUser) {
            try {
                const user = JSON.parse(savedUser);
                updateUI(true, user);
            } catch (e) {
                updateUI(false);
            }
        }
    }
}

// Event listeners
if (loginLinkHeader) {
    loginLinkHeader.addEventListener('click', (e) => {
        e.preventDefault();
        openLoginModal();
    });
}

const registerLink = document.querySelector('.footer-links .register-link');
if (registerLink) {
    registerLink.addEventListener('click', (e) => {
        e.preventDefault();
        switchToRegisterModal();
    });
}

if (accountBtn) {
    accountBtn.addEventListener('click', (e) => {
        e.preventDefault();
        if (accountPanel) {
            accountPanel.style.display = accountPanel.style.display === 'none' ? 'block' : 'none';
        }
    });
}

if (accLogout) {
    accLogout.addEventListener('click', async (e) => {
        e.preventDefault();
        try {
            await fetch('logout.php');
            updateUI(false);
            if (accountPanel) accountPanel.style.display = 'none';
        } catch (error) {
            console.error('Lỗi đăng xuất:', error);
            updateUI(false);
            if (accountPanel) accountPanel.style.display = 'none';
        }
    });
}

// Load giỏ hàng từ localStorage
function loadCart() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const cartItemsList = document.getElementById('cartItemsList');
    
    if (cart.length === 0) {
        cartItemsList.innerHTML = '<div class="cart-empty-message">Giỏ hàng trống. <a href="products.php">Tiếp tục mua sắm</a></div>';
        updateTotal();
        return;
    }
    
    let html = '';
    cart.forEach((item, index) => {
        // Giảm giá ngẫu nhiên từ 10% đến 50% (dựa trên ID sản phẩm để ổn định)
        const discountPercent = 10 + ((item.id * 7) % 41); // Tạo số ngẫu nhiên từ 10-50 dựa trên ID
        const originalPrice = item.price / (1 - discountPercent / 100);
        html += `
            <div class="cart-item-checkout">
                <label class="checkbox-label">
                    <input type="checkbox" class="item-checkbox" checked data-index="${index}">
                </label>
                <div class="cart-item-image">
                    <img src="${item.image}" alt="${item.name}">
                </div>
                <div class="cart-item-details">
                    <h4>${item.name}</h4>
                    <div class="item-options">
                        <select class="size-select" data-index="${index}">
                            <option value="${item.size}" selected>${item.size}</option>
                        </select>
                    </div>
                    <div class="item-actions">
                        <button class="btn-delete-item" onclick="removeItem(${index})">
                            🗑️ Xóa
                        </button>
                    </div>
                </div>
                <div class="cart-item-quantity">
                    <button class="qty-btn" onclick="changeQuantity(${index}, -1)">−</button>
                    <input type="number" class="qty-input" value="${item.quantity}" min="1" data-index="${index}" readonly>
                    <button class="qty-btn" onclick="changeQuantity(${index}, 1)">+</button>
                </div>
                <div class="cart-item-price">
                    <span class="current-price">${formatPrice(item.price)}₫</span>
                    <span class="original-price">${formatPrice(originalPrice)}₫</span>
                </div>
            </div>
        `;
    });
    
    cartItemsList.innerHTML = html;
    updateTotal();
}

function formatPrice(price) {
    return Math.round(price).toLocaleString('vi-VN');
}

function changeQuantity(index, delta) {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    if (cart[index]) {
        cart[index].quantity = Math.max(1, cart[index].quantity + delta);
        localStorage.setItem('cart', JSON.stringify(cart));
        loadCart();
    }
}

function removeItem(index) {
    if (confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        loadCart();
    }
}

function deleteAllItems() {
    if (confirm('Bạn có chắc muốn xóa tất cả sản phẩm?')) {
        localStorage.setItem('cart', '[]');
        loadCart();
    }
}

function updateTotal() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const checkedItems = document.querySelectorAll('.item-checkbox:checked');
    
    let total = 0;
    checkedItems.forEach(checkbox => {
        const index = parseInt(checkbox.dataset.index);
        if (cart[index]) {
            total += cart[index].price * cart[index].quantity;
        }
    });
    
    document.getElementById('finalTotal').textContent = formatPrice(total) + '₫';
    
    // Tính CoolCash và tiết kiệm (trung bình giảm giá ngẫu nhiên từ 10-50%)
    const coolcashEarn = Math.floor(total * 0.01); // 1% CoolCash
    const avgDiscount = 0.30; // Trung bình giảm giá 30% (từ 10-50%)
    const savings = total * avgDiscount / (1 - avgDiscount); // Tính tiết kiệm dựa trên giá gốc
    document.getElementById('coolcashEarn').textContent = formatPrice(coolcashEarn);
    document.getElementById('totalSavings').textContent = formatPrice(savings) + '₫';
}


async function placeOrder() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    if (cart.length === 0) {
        alert('Giỏ hàng trống!');
        return;
    }
    
    const fullName = document.getElementById('fullName').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const email = document.getElementById('email').value.trim();
    const address = document.getElementById('address').value.trim();
    
    if (!fullName || !phone || !email || !address) {
        alert('Vui lòng điền đầy đủ thông tin vận chuyển!');
        return;
    }
    
    // Validate email format
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Email không hợp lệ!');
        return;
    }
    
    // Validate phone format (ít nhất 10 chữ số)
    const phoneRegex = /^[0-9]{10,}$/;
    if (!phoneRegex.test(phone.replace(/\s+/g, ''))) {
        alert('Số điện thoại không hợp lệ!');
        return;
    }
    
    // Lấy các giá trị khác
    const salutationSelect = document.querySelector('.salutation-select');
    const salutation = salutationSelect ? salutationSelect.value : null;
    
    const orderData = {
        shipping: {
            fullName: fullName,
            phone: phone,
            email: email,
            address: address,
            province: document.getElementById('province').value.trim() || null,
            note: document.getElementById('note').value.trim() || null,
            salutation: salutation,
            callOther: document.getElementById('callOther') ? document.getElementById('callOther').checked : false,
            requireVatInvoice: document.getElementById('vatInvoice') ? document.getElementById('vatInvoice').checked : false
        },
        payment: document.querySelector('input[name="payment"]:checked') ? 
                 document.querySelector('input[name="payment"]:checked').value : 'cod',
        cart: cart,
        useCoolcash: document.getElementById('useCoolcash') ? document.getElementById('useCoolcash').checked : false,
        coolcashUsed: 0, // Có thể tính toán sau
        isGift: document.getElementById('giftOption') ? document.getElementById('giftOption').checked : false,
        referralCode: null // Có thể lấy từ input nếu có
    };
    
    // Disable button để tránh double submit
    const placeOrderBtn = document.querySelector('.btn-place-order');
    if (placeOrderBtn) {
        placeOrderBtn.disabled = true;
        placeOrderBtn.textContent = 'Đang xử lý...';
    }
    
    try {
        const response = await fetch('create_order.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(orderData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Xóa giỏ hàng sau khi đặt hàng thành công
            localStorage.setItem('cart', '[]');
            
            // Hiển thị thông báo thành công với mã đơn hàng
            alert(`Đặt hàng thành công!\nMã đơn hàng: ${result.order_code}\nTổng tiền: ${formatPrice(result.total_amount)}₫`);
            
            // Có thể chuyển đến trang xác nhận đơn hàng hoặc trang chủ
            window.location.href = 'index.php';
        } else {
            alert('Lỗi khi đặt hàng: ' + result.message);
            if (placeOrderBtn) {
                placeOrderBtn.disabled = false;
                placeOrderBtn.textContent = 'ĐẶT HÀNG';
            }
        }
    } catch (error) {
        console.error('Lỗi khi gửi đơn hàng:', error);
        alert('Đã xảy ra lỗi kết nối với máy chủ. Vui lòng thử lại!');
        if (placeOrderBtn) {
            placeOrderBtn.disabled = false;
            placeOrderBtn.textContent = 'ĐẶT HÀNG';
        }
    }
}

// Select all checkbox
document.addEventListener('DOMContentLoaded', function() {
    // Check session when page loads
    checkSession();
    
    loadCart();
    
    const selectAll = document.getElementById('selectAll');
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.item-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateTotal();
        });
    }
    
    // Update total when item checkboxes change
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('item-checkbox')) {
            updateTotal();
        }
    });
    
    // User info will be loaded by checkSession() function above
    
    // SEARCH FUNCTIONALITY
    const searchInput = document.getElementById('searchInput');
    const searchModal = document.getElementById('searchModal');
    const searchClose = document.getElementById('searchClose');
    const searchResults = document.getElementById('searchResults');
    const viewAllResults = document.getElementById('viewAllResults');
    let searchTimeout;
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.trim();
            
            if (query.length === 0) {
                searchModal.style.display = 'none';
                searchClose.style.display = 'none';
                return;
            }
            
            searchClose.style.display = 'block';
            searchModal.style.display = 'flex';
            
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                performSearch(query);
            }, 300);
        });
        
        searchInput.addEventListener('focus', function() {
            if (this.value.trim().length > 0) {
                searchModal.style.display = 'flex';
            }
        });
        
        if (searchClose) {
            searchClose.addEventListener('click', function() {
                searchInput.value = '';
                searchModal.style.display = 'none';
                this.style.display = 'none';
            });
        }
    }
    
    function performSearch(query) {
        if (query.length < 1) {
            searchResults.innerHTML = '<div class="search-empty">Nhập từ khóa để tìm kiếm</div>';
            viewAllResults.style.display = 'none';
            return;
        }
        
        fetch(`search.php?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.products.length > 0) {
                    displaySearchResults(data.products, query);
                    viewAllResults.href = `products.php?search=${encodeURIComponent(query)}`;
                    viewAllResults.style.display = 'block';
                } else {
                    searchResults.innerHTML = '<div class="search-empty">Không tìm thấy sản phẩm nào</div>';
                    viewAllResults.style.display = 'none';
                }
            })
            .catch(error => {
                console.error('Lỗi tìm kiếm:', error);
                searchResults.innerHTML = '<div class="search-empty">Đã xảy ra lỗi khi tìm kiếm</div>';
                viewAllResults.style.display = 'none';
            });
    }
    
    function displaySearchResults(products, query) {
        let html = '<div class="search-products-grid">';
        
        products.slice(0, 4).forEach(product => {
            // Giảm giá ngẫu nhiên từ 10% đến 50% (dựa trên ID sản phẩm để ổn định)
            const discountPercent = 10 + ((product.id * 7) % 41); // Tạo số ngẫu nhiên từ 10-50 dựa trên ID
            const originalPrice = product.price / (1 - discountPercent / 100);
            const discount = Math.round(discountPercent);
            
            html += `
                <div class="search-product-card">
                    <a href="product_detail.php?id=${product.id}">
                        <div class="search-product-image">
                            <img src="${product.main_image || 'https://via.placeholder.com/300x300?text=No+Image'}" alt="${product.name}">
                        </div>
                        <div class="search-product-info">
                            <h4 class="search-product-name">${highlightQuery(product.name, query)}</h4>
                            <div class="search-product-sku">SKU: ${product.id}</div>
                            <div class="search-product-price">
                                <span class="search-price-current">${formatPrice(product.price)}₫</span>
                                <span class="search-price-original">${formatPrice(originalPrice)}₫</span>
                                <span class="search-discount-badge">-${discount}%</span>
                            </div>
                        </div>
                    </a>
                </div>
            `;
        });
        
        html += '</div>';
        searchResults.innerHTML = html;
    }
    
    function highlightQuery(text, query) {
        if (!query) return text;
        const regex = new RegExp(`(${query})`, 'gi');
        return text.replace(regex, '<mark>$1</mark>');
    }
});

function closeSearchModal() {
    const modal = document.getElementById('searchModal');
    const input = document.getElementById('searchInput');
    const close = document.getElementById('searchClose');
    if (modal) modal.style.display = 'none';
    if (input) input.value = '';
    if (close) close.style.display = 'none';
}
</script>

</body>
</html>

