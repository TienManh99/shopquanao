<?php
require_once __DIR__ . '/db.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($productId <= 0) {
    header('Location: index.php');
    exit;
}

$conn = get_db_connection();
$stmt = $conn->prepare("
    SELECT p.*, c.name AS category_name, c.slug AS category_slug
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.id = ? AND p.status = 1
");
$stmt->bind_param('i', $productId);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    header('Location: index.php');
    exit;
}

// Tính giá giảm ngẫu nhiên từ 10% đến 50% (dựa trên ID sản phẩm để ổn định)
$originalPrice = (float)$product['price'];
$discountPercent = 10 + (($product['id'] * 7) % 41); // Tạo số ngẫu nhiên từ 10-50 dựa trên ID
$discountedPrice = $originalPrice * (1 - $discountPercent / 100);

// Các kích thước có sẵn
$sizes = ['M', 'L', 'XL', '2XL', '3XL'];
$selectedSize = $_GET['size'] ?? 'M';

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - WShop</title>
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
            <a href="#" id="cartIcon" class="cart-link">🛒</a>
            <span id="cartBadge" class="cart-badge" style="display: none;">0</span>
            <div id="cartDropdown" class="cart-dropdown">
                <div class="cart-dropdown-header">
                    <span class="cart-subtotal">Tạm tính: <strong id="cartTotal">0₫</strong> (<span id="cartItemCount">0</span> sản phẩm)</span>
                    <a href="cart.php" class="view-all-link">Xem tất cả</a>
                </div>
                <div id="cartItems" class="cart-items">
                    <div class="cart-empty">Giỏ hàng trống</div>
                </div>
            </div>
        </div>
    </div>
</header>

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

<!-- BREADCRUMB NAVIGATION -->
<div class="breadcrumb-container" style="max-width: 1400px; margin: 20px auto; padding: 0 20px;">
    <nav class="breadcrumb" style="display: flex; align-items: center; gap: 8px; font-size: 14px; color: #666;">
        <a href="index.php" style="color: #007bff; text-decoration: none;">Trang chủ</a>
        <span style="color: #999;">/</span>
        <a href="products.php?cat=<?php echo htmlspecialchars($product['category_slug']); ?>" style="color: #007bff; text-decoration: none;"><?php echo htmlspecialchars($product['category_name']); ?></a>
        <span style="color: #999;">/</span>
        <span style="color: #333; font-weight: 500;"><?php echo htmlspecialchars($product['name']); ?></span>
    </nav>
</div>

<div class="product-detail-container">
    <div class="product-detail-wrapper">
        <!-- PHẦN HÌNH ẢNH BÊN TRÁI -->
        <div class="product-images">
            <div class="main-image">
                <img id="mainProductImage" 
                     src="<?php echo htmlspecialchars($product['main_image'] ?: 'https://via.placeholder.com/600x600?text=No+Image'); ?>" 
                     alt="<?php echo htmlspecialchars($product['name'] . ' - ' . $product['category_name']); ?>"
                     loading="eager">
                <div class="promo-banner-bottom">
                    <span>MUA 2 GIẢM THÊM 15%</span>
                </div>
            </div>
        </div>

        <!-- PHẦN THÔNG TIN SẢN PHẨM BÊN PHẢI -->
        <div class="product-info">
            <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
            
            <div class="product-rating">
                <div class="stars">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <span class="star">★</span>
                    <?php endfor; ?>
                </div>
                <span class="rating-text">(5)</span>
                <a href="#" class="share-link">Chia sẻ</a>
            </div>

            <div class="product-pricing">
                <div class="price-row">
                    <span class="original-price"><?php echo number_format($originalPrice, 0, ',', '.'); ?>₫</span>
                    <span class="discounted-price"><?php echo number_format($discountedPrice, 0, ',', '.'); ?>₫</span>
                    <span class="discount-badge">Giảm <?php echo $discountPercent; ?>%</span>
                </div>
                <div class="discount-info">
                    <span class="discount-text">Bạn đã tiết kiệm: <strong><?php echo number_format($originalPrice - $discountedPrice, 0, ',', '.'); ?>₫</strong> (<?php echo $discountPercent; ?>%)</span>
                </div>
            </div>

            <div class="shipping-info">
                <span class="freeship-badge">Freeship</span>
            </div>

            <div class="promo-deal">
                <strong>DEAL HOT - Mua 2 giảm thêm 15%</strong>
            </div>

            <div class="discount-codes">
                <button class="discount-code-btn">Giảm 40K</button>
                <button class="discount-code-btn">Giảm 50K</button>
                <button class="discount-code-btn">Giảm 50K</button>
            </div>

            <div class="cashback-info">
                Được hoàn <strong>3.000 CoolCash.</strong>
            </div>

            <div class="product-options">
                <!-- CHỌN KÍCH THƯỚC -->
                <div class="option-group">
                    <label class="option-label">Kích thước: <span id="selectedSize"><?php echo $selectedSize; ?></span></label>
                    <div class="size-selector">
                        <?php foreach ($sizes as $size): ?>
                            <button class="size-option <?php echo $selectedSize === $size ? 'active' : ''; ?>" 
                                    data-size="<?php echo $size; ?>"
                                    onclick="selectSize('<?php echo $size; ?>')">
                                <?php echo $size; ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <a href="#" class="size-guide-link">Hướng dẫn chọn size</a>
                </div>

                <!-- CHỌN SỐ LƯỢNG VÀ THÊM VÀO GIỎ -->
                <div class="quantity-cart-row">
                    <div class="quantity-selector">
                        <button class="qty-btn minus" onclick="changeQuantity(-1)">−</button>
                        <input type="number" id="quantity" value="1" min="1" max="99" readonly>
                        <button class="qty-btn plus" onclick="changeQuantity(1)">+</button>
                    </div>
                    <button class="add-to-cart-btn" onclick="addToCart()">
                        <span class="cart-icon">🛒</span>
                        Thêm vào giỏ
                    </button>
                </div>
            </div>

            <div class="product-description-link">
                <a href="#description" onclick="toggleDescription()">Mô tả sản phẩm</a>
            </div>

            <div id="description" class="product-description" style="display: none;">
                <p><?php echo nl2br(htmlspecialchars($product['description'] ?: 'Chưa có mô tả cho sản phẩm này.')); ?></p>
            </div>

            <div class="service-info">
                <div class="service-item">
                    <span class="service-icon">↻</span>
                    <span>Đổi trả cực dễ chỉ cần số điện thoại</span>
                </div>
                <div class="service-item">
                    <span class="service-icon">📅</span>
                    <span>60 ngày đổi trả (sản phẩm chưa qua sử dụng và còn nguyên nhãn mác)</span>
                </div>
                <div class="service-item">
                    <span class="service-icon">📞</span>
                    <span>Hotline 1900.27.27.37 hỗ trợ từ 8h30 - 22h</span>
                </div>
                <div class="service-item">
                    <span class="service-icon">📍</span>
                    <span>Đến tận nơi nhận hàng trả, hoàn tiền trong 24h</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SẢN PHẨM TƯƠNG TỰ -->
<?php
// Lấy sản phẩm tương tự (cùng category, khác ID)
$relatedStmt = $conn->prepare("
    SELECT p.*, c.name AS category_name
    FROM products p
    JOIN categories c ON p.category_id = c.id
    WHERE p.category_id = ? AND p.id != ? AND p.status = 1
    ORDER BY RAND()
    LIMIT 4
");
$relatedStmt->bind_param('ii', $product['category_id'], $productId);
$relatedStmt->execute();
$relatedProducts = $relatedStmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<?php if (!empty($relatedProducts)): ?>
<div class="related-products-section" style="max-width: 1400px; margin: 60px auto; padding: 0 20px;">
    <h2 style="font-size: 24px; font-weight: 700; margin-bottom: 30px; text-align: center;">Sản phẩm tương tự</h2>
    <div class="related-products-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px;">
        <?php foreach ($relatedProducts as $rp): 
            $discountPercent = 10 + (($rp['id'] * 7) % 41);
            $originalPrice = $rp['price'] / (1 - $discountPercent / 100);
            $discount = round($discountPercent);
        ?>
            <div class="product-card">
                <a href="product_detail.php?id=<?php echo $rp['id']; ?>" class="product-link">
                    <div class="product-image-wrapper">
                        <img src="<?php echo htmlspecialchars($rp['main_image'] ?: 'https://via.placeholder.com/300x300?text=No+Image'); ?>" 
                             alt="<?php echo htmlspecialchars($rp['name']); ?>" 
                             class="product-image"
                             loading="lazy">
                        <?php if ($discount > 0): ?>
                            <span class="discount-badge">-<?php echo $discount; ?>%</span>
                        <?php endif; ?>
                    </div>
                    <h3 class="product-name"><?php echo htmlspecialchars($rp['name']); ?></h3>
                    <div class="product-price">
                        <span class="current-price"><?php echo number_format($rp['price'], 0, ',', '.'); ?>₫</span>
                        <span class="original-price"><?php echo number_format($originalPrice, 0, ',', '.'); ?>₫</span>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<script>
let quantity = 1;

function selectSize(size) {
    document.querySelectorAll('.size-option').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');
    document.getElementById('selectedSize').textContent = size;
}

function changeQuantity(delta) {
    const qtyInput = document.getElementById('quantity');
    let newQty = parseInt(qtyInput.value) + delta;
    if (newQty < 1) newQty = 1;
    if (newQty > 99) newQty = 99;
    qtyInput.value = newQty;
    quantity = newQty;
}

function toggleDescription() {
    const desc = document.getElementById('description');
    desc.style.display = desc.style.display === 'none' ? 'block' : 'none';
    event.preventDefault();
}

function addToCart() {
    const selectedSize = document.getElementById('selectedSize').textContent;
    const qty = document.getElementById('quantity').value;
    
    const productData = {
        id: <?php echo $product['id']; ?>,
        name: '<?php echo addslashes($product['name']); ?>',
        price: <?php echo $discountedPrice; ?>,
        image: '<?php echo addslashes($product['main_image']); ?>',
        size: selectedSize,
        quantity: parseInt(qty)
    };

    // Lấy giỏ hàng từ localStorage
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    
    // Kiểm tra xem sản phẩm đã có trong giỏ chưa (cùng id, size)
    const existingIndex = cart.findIndex(item => 
        item.id === productData.id && 
        item.size === productData.size
    );

    if (existingIndex >= 0) {
        // Cập nhật số lượng
        cart[existingIndex].quantity += productData.quantity;
    } else {
        // Thêm mới
        cart.push(productData);
    }

    // Lưu vào localStorage
    localStorage.setItem('cart', JSON.stringify(cart));

    // Hiển thị thông báo
    alert('Đã thêm sản phẩm vào giỏ hàng!');
    
    // Cập nhật giỏ hàng
    updateCartCount();
}

function updateCartCount() {
    updateCartDisplay();
}

// CART FUNCTIONALITY
function updateCartDisplay() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const cartBadge = document.getElementById('cartBadge');
    const cartItems = document.getElementById('cartItems');
    const cartTotal = document.getElementById('cartTotal');
    const cartItemCount = document.getElementById('cartItemCount');
    
    if (!cartBadge || !cartItems) return;
    
    // Cập nhật badge
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    if (totalItems > 0) {
        cartBadge.textContent = totalItems;
        cartBadge.style.display = 'flex';
    } else {
        cartBadge.style.display = 'none';
    }
    
    // Hiển thị sản phẩm trong dropdown
    if (cart.length === 0) {
        cartItems.innerHTML = '<div class="cart-empty">Giỏ hàng trống</div>';
        if (cartTotal) cartTotal.textContent = '0₫';
        if (cartItemCount) cartItemCount.textContent = '0';
    } else {
        let html = '';
        let total = 0;
        let itemCount = 0;
        
        cart.forEach((item, index) => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            itemCount += item.quantity;
            
            html += `
                <div class="cart-item">
                    <div class="cart-item-image">
                        <img src="${item.image}" alt="${item.name}">
                    </div>
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-details">Size: ${item.size}</div>
                        <div class="cart-item-price">
                            <span class="cart-item-price-current">${formatPrice(item.price)}₫</span>
                            <span class="cart-item-size">x${item.quantity}</span>
                        </div>
                    </div>
                    <button class="cart-item-remove" onclick="removeFromCart(${index})" title="Xóa">×</button>
                </div>
            `;
        });
        
        cartItems.innerHTML = html;
        if (cartTotal) cartTotal.textContent = formatPrice(total) + '₫';
        if (cartItemCount) cartItemCount.textContent = itemCount;
    }
}

function formatPrice(price) {
    return Math.round(price).toLocaleString('vi-VN');
}

function removeFromCart(index) {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartDisplay();
}

// Cập nhật giỏ hàng khi tải trang
document.addEventListener('DOMContentLoaded', function() {
    updateCartDisplay();
    
    // Xử lý hover cho cart dropdown để giữ hiển thị khi di chuột vào
    const cartWrapper = document.querySelector('.cart-icon-wrapper');
    const cartDropdown = document.getElementById('cartDropdown');
    
    if (cartWrapper && cartDropdown) {
        let hoverTimeout;
        
        cartWrapper.addEventListener('mouseenter', function() {
            clearTimeout(hoverTimeout);
            cartDropdown.style.display = 'block';
        });
        
        cartWrapper.addEventListener('mouseleave', function() {
            hoverTimeout = setTimeout(function() {
                cartDropdown.style.display = 'none';
            }, 200);
        });
        
        cartDropdown.addEventListener('mouseenter', function() {
            clearTimeout(hoverTimeout);
            cartDropdown.style.display = 'block';
        });
        
        cartDropdown.addEventListener('mouseleave', function() {
            cartDropdown.style.display = 'none';
        });
    }
    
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

<?php include __DIR__ . '/includes/account_panel.php'; ?>
<?php include __DIR__ . '/includes/login_modals.php'; ?>

<script src="includes/auth_script.js"></script>

<!-- BACK TO TOP BUTTON -->
<button id="backToTop" onclick="scrollToTop()" style="
    display: none;
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    background: #333;
    color: white;
    border: none;
    border-radius: 50%;
    font-size: 24px;
    cursor: pointer;
    z-index: 1000;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    transition: all 0.3s ease;
">
    ↑
</button>

<script>
// Back to Top Button
const backToTopBtn = document.getElementById('backToTop');

window.addEventListener('scroll', function() {
    if (window.pageYOffset > 300) {
        backToTopBtn.style.display = 'block';
    } else {
        backToTopBtn.style.display = 'none';
    }
});

backToTopBtn.addEventListener('mouseenter', function() {
    this.style.background = '#007bff';
    this.style.transform = 'scale(1.1)';
});

backToTopBtn.addEventListener('mouseleave', function() {
    this.style.background = '#333';
    this.style.transform = 'scale(1)';
});

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}
</script>

</body>
</html>

