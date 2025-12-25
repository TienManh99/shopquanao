<?php
require_once __DIR__ . '/db.php';

$cat = $_GET['cat'] ?? 'ao-nam'; // ao-nam, quan-nam, phu-kien, ao-nu, quan-nu, the-thao-nam, the-thao-nu
$typeFilter = $_GET['type'] ?? ''; // ao-thun, ao-khoac, ao-hoodie, ao-sweater
$genderFilter = $_GET['gender'] ?? ''; // nam, nu, unisex (cho phụ kiện)

$titles = [
    'ao-nam'   => 'Áo Nam',
    'quan-nam' => 'Quần Nam',
    'phu-kien' => 'Phụ Kiện',
    'ao-nu'    => 'Áo Nữ',
    'quan-nu'  => 'Quần Nữ',
    'quan-lot-nam' => 'Quần Lót Nam',
    'quan-lot-nu'  => 'Quần Lót Nữ',
    'the-thao-nam' => 'Thể Thao Nam',
    'the-thao-nu'  => 'Thể Thao Nữ',
    'ao-thu-dong' => 'Áo Thu Đông',
];

$title = $titles[$cat] ?? 'Sản phẩm';

// Mapping loại sản phẩm theo cat để lọc DB
$filters = [
    'ao-nam' => [
        'types' => ['ao-thun', 'ao-khoac', 'ao', 'ao-hoodie', 'ao-sweater', 'ao-polo', 'ao-so-mi'],
        'genders' => ['nam', 'unisex']
    ],
    'quan-nam' => [
        'types' => ['quan'],
        'genders' => ['nam', 'unisex']
    ],
    'phu-kien' => [
        'types' => ['phu-kien'],
        'genders' => ['nam', 'nu', 'unisex']
    ],
    'ao-nu' => [
        'types' => ['ao-thun', 'ao-khoac', 'ao', 'ao-hoodie', 'ao-sweater'],
        'genders' => ['nu', 'unisex']
    ],
    'quan-nu' => [
        'types' => ['quan'],
        'genders' => ['nu', 'unisex']
    ],
    'quan-lot-nam' => [
        'types' => ['quan-lot'],
        'genders' => ['nam']
    ],
    'quan-lot-nu' => [
        'types' => ['quan-lot'],
        'genders' => ['nu']
    ],
    'the-thao-nam' => [
        'types' => ['the-thao'],
        'genders' => ['nam', 'unisex'],
        'use_like' => true  // Sử dụng LIKE '%the-thao%' thay vì LIKE 'the-thao%'
    ],
    'the-thao-nu' => [
        'types' => ['the-thao'],
        'genders' => ['nu', 'unisex'],
        'use_like' => true
    ],
    'ao-thu-dong' => [
        'types' => ['ao-khoac', 'ao-hoodie', 'ao-sweater'],
        'genders' => ['nam', 'nu', 'unisex']
    ],
];

$filter = $filters[$cat] ?? $filters['ao-nam'];

// Nếu có filter theo loại áo, chỉ lấy loại đó
if (!empty($typeFilter) && in_array($typeFilter, ['ao-thun', 'ao-khoac', 'ao-hoodie', 'ao-sweater', 'ao-polo', 'ao-so-mi'])) {
    $filter['types'] = [$typeFilter];
}

// Nếu có filter theo giới tính cho phụ kiện
if ($cat === 'phu-kien' && !empty($genderFilter) && in_array($genderFilter, ['nam', 'nu', 'unisex'])) {
    $filter['genders'] = [$genderFilter];
}

// Nếu có filter theo giới tính cho thể thao (chuyển đổi giữa the-thao-nam và the-thao-nu)
if (in_array($cat, ['the-thao-nam', 'the-thao-nu']) && !empty($genderFilter)) {
    if ($genderFilter === 'nam') {
        $cat = 'the-thao-nam';
        $filter = $filters['the-thao-nam'];
    } elseif ($genderFilter === 'nu') {
        $cat = 'the-thao-nu';
        $filter = $filters['the-thao-nu'];
    }
    $title = $titles[$cat] ?? 'Thể Thao';
}

// Xây chuỗi điều kiện slug theo types
$slugConds = [];
$params = [];
$useLike = isset($filter['use_like']) && $filter['use_like'];

// Xử lý đặc biệt cho quan-lot-nam và quan-lot-nu
if ($cat === 'quan-lot-nam') {
    $slugConds[] = "c.slug = ?";
    $params[] = 'quan-lot-nam';
} elseif ($cat === 'quan-lot-nu') {
    $slugConds[] = "c.slug = ?";
    $params[] = 'quan-lot-nu';
} else {
    foreach ($filter['types'] as $t) {
        if ($useLike) {
            // Cho thể thao: tìm slug chứa "the-thao" ở bất kỳ đâu
            $slugConds[] = "c.slug LIKE CONCAT('%', ?, '%')";
        } else {
            // Cho các loại khác: slug bắt đầu bằng type
            $slugConds[] = "c.slug LIKE CONCAT(?, '%')";
        }
        $params[] = $t;
    }
}
$slugWhere = '(' . implode(' OR ', $slugConds) . ')';

// gender IN (...)
$genderConds = [];
foreach ($filter['genders'] as $g) {
    $genderConds[] = 'c.gender = ?';
    $params[] = $g;
}
$genderWhere = '(' . implode(' OR ', $genderConds) . ')';

// Query DB
try {
    $conn = get_db_connection();
    $sql = "
        SELECT p.*, c.name AS category_name, c.slug, c.gender
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.status = 1
          AND $slugWhere
          AND $genderWhere
        ORDER BY p.id DESC
    ";

    // prepare dynamic bind
    // Tính số lượng params cho slug và gender
    $slugParamCount = count($slugConds);
    $genderParamCount = count($filter['genders']);
    $typesStr = str_repeat('s', $slugParamCount) . str_repeat('s', $genderParamCount);
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($typesStr, ...$params);
    $stmt->execute();
    $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} catch (Exception $e) {
    // Xử lý lỗi
    $products = [];
    error_log("Database error in products.php: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($title); ?> - WShop</title>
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
        <span style="color: #333; font-weight: 500;"><?php echo htmlspecialchars($title); ?></span>
        <?php if (!empty($typeFilter)): ?>
            <span style="color: #999;">/</span>
            <span style="color: #333;"><?php 
                $typeNames = [
                    'ao-thun' => 'Áo thun',
                    'ao-khoac' => 'Áo khoác',
                    'ao-hoodie' => 'Áo hoodie',
                    'ao-sweater' => 'Áo sweater',
                    'ao-polo' => 'Áo polo',
                    'ao-so-mi' => 'Sơ mi'
                ];
                echo htmlspecialchars($typeNames[$typeFilter] ?? $typeFilter);
            ?></span>
        <?php endif; ?>
    </nav>
</div>

<h2 class="products-title"><?php echo htmlspecialchars($title); ?></h2>

<?php if (in_array($cat, ['quan-lot-nam', 'quan-lot-nu'])): ?>
    <div style="margin: 20px 0; padding: 0 20px;">
        <a href="?cat=phu-kien" style="display: inline-block; padding: 10px 20px; background: #333; color: #fff; text-decoration: none; border-radius: 4px; font-size: 14px;">
            ← Trở lại Phụ kiện
        </a>
    </div>
<?php endif; ?>

<div class="products-page">
    <aside class="filter-sidebar">
        <h3>Bộ lọc</h3>
        <?php if ($cat === 'ao-nam'): ?>
            <div class="filter-group">
                <h4>Loại áo</h4>
                <ul class="filter-list">
                    <li>
                        <a href="?cat=<?php echo htmlspecialchars($cat); ?>" 
                           class="filter-link <?php echo empty($typeFilter) ? 'active' : ''; ?>">
                            Tất cả
                        </a>
                    </li>
                    <li>
                        <a href="?cat=<?php echo htmlspecialchars($cat); ?>&type=ao-thun" 
                           class="filter-link <?php echo $typeFilter === 'ao-thun' ? 'active' : ''; ?>">
                            Áo thun
                        </a>
                    </li>
                    <li>
                        <a href="?cat=<?php echo htmlspecialchars($cat); ?>&type=ao-khoac" 
                           class="filter-link <?php echo $typeFilter === 'ao-khoac' ? 'active' : ''; ?>">
                            Áo khoác
                        </a>
                    </li>
                    <li>
                        <a href="?cat=<?php echo htmlspecialchars($cat); ?>&type=ao-hoodie" 
                           class="filter-link <?php echo $typeFilter === 'ao-hoodie' ? 'active' : ''; ?>">
                            Áo hoodie
                        </a>
                    </li>
                    <li>
                        <a href="?cat=<?php echo htmlspecialchars($cat); ?>&type=ao-sweater" 
                           class="filter-link <?php echo $typeFilter === 'ao-sweater' ? 'active' : ''; ?>">
                            Áo sweater
                        </a>
                    </li>
                    <li>
                        <a href="?cat=<?php echo htmlspecialchars($cat); ?>&type=ao-polo" 
                           class="filter-link <?php echo $typeFilter === 'ao-polo' ? 'active' : ''; ?>">
                            Áo polo
                        </a>
                    </li>
                    <li>
                        <a href="?cat=<?php echo htmlspecialchars($cat); ?>&type=ao-so-mi" 
                           class="filter-link <?php echo $typeFilter === 'ao-so-mi' ? 'active' : ''; ?>">
                            Sơ mi
                        </a>
                    </li>
                </ul>
            </div>
        <?php elseif ($cat === 'ao-nu'): ?>
            <div class="filter-group">
                <h4>Loại áo</h4>
                <ul class="filter-list">
                    <li>
                        <a href="?cat=<?php echo htmlspecialchars($cat); ?>" 
                           class="filter-link <?php echo empty($typeFilter) ? 'active' : ''; ?>">
                            Tất cả
                        </a>
                    </li>
                    <li>
                        <a href="?cat=<?php echo htmlspecialchars($cat); ?>&type=ao-thun" 
                           class="filter-link <?php echo $typeFilter === 'ao-thun' ? 'active' : ''; ?>">
                            Áo thun
                        </a>
                    </li>
                    <li>
                        <a href="?cat=<?php echo htmlspecialchars($cat); ?>&type=ao-khoac" 
                           class="filter-link <?php echo $typeFilter === 'ao-khoac' ? 'active' : ''; ?>">
                            Áo khoác
                        </a>
                    </li>
                    <li>
                        <a href="?cat=<?php echo htmlspecialchars($cat); ?>&type=ao-hoodie" 
                           class="filter-link <?php echo $typeFilter === 'ao-hoodie' ? 'active' : ''; ?>">
                            Áo hoodie
                        </a>
                    </li>
                    <li>
                        <a href="?cat=<?php echo htmlspecialchars($cat); ?>&type=ao-sweater" 
                           class="filter-link <?php echo $typeFilter === 'ao-sweater' ? 'active' : ''; ?>">
                            Áo sweater
                        </a>
                    </li>
                </ul>
            </div>
        <?php elseif ($cat === 'phu-kien'): ?>
            <div class="filter-group">
                <h4>Giới tính</h4>
                <ul class="filter-list">
                    <li>
                        <a href="?cat=phu-kien" 
                           class="filter-link <?php echo empty($_GET['gender']) ? 'active' : ''; ?>">
                            Tất cả
                        </a>
                    </li>
                    <li>
                        <a href="?cat=phu-kien&gender=nam" 
                           class="filter-link <?php echo (isset($_GET['gender']) && $_GET['gender'] === 'nam') ? 'active' : ''; ?>">
                            Nam
                        </a>
                    </li>
                    <li>
                        <a href="?cat=phu-kien&gender=nu" 
                           class="filter-link <?php echo (isset($_GET['gender']) && $_GET['gender'] === 'nu') ? 'active' : ''; ?>">
                            Nữ
                        </a>
                    </li>
                    <li>
                        <a href="?cat=phu-kien&gender=unisex" 
                           class="filter-link <?php echo (isset($_GET['gender']) && $_GET['gender'] === 'unisex') ? 'active' : ''; ?>">
                            Unisex
                        </a>
                    </li>
                </ul>
            </div>
            <div class="filter-group">
                <h4>Danh mục</h4>
                <ul class="filter-list">
                    <li>
                        <a href="?cat=quan-lot-nam" 
                           class="filter-link <?php echo $cat === 'quan-lot-nam' ? 'active' : ''; ?>">
                            Quần lót nam
                        </a>
                    </li>
                    <li>
                        <a href="?cat=quan-lot-nu" 
                           class="filter-link <?php echo $cat === 'quan-lot-nu' ? 'active' : ''; ?>">
                            Quần lót nữ
                        </a>
                    </li>
                </ul>
            </div>
        <?php elseif (in_array($cat, ['the-thao-nam', 'the-thao-nu'])): ?>
            <div class="filter-group">
                <h4>Thể thao</h4>
                <ul class="filter-list">
                    <li>
                        <a href="?cat=the-thao-nam" 
                           class="filter-link <?php echo $cat === 'the-thao-nam' ? 'active' : ''; ?>">
                            Thể thao Nam
                        </a>
                    </li>
                    <li>
                        <a href="?cat=the-thao-nu" 
                           class="filter-link <?php echo $cat === 'the-thao-nu' ? 'active' : ''; ?>">
                            Thể thao Nữ
                        </a>
                    </li>
                </ul>
            </div>
        <?php elseif ($cat === 'ao-thu-dong'): ?>
            <div class="filter-group">
                <h4>Loại áo</h4>
                <ul class="filter-list">
                    <li>
                        <a href="?cat=<?php echo htmlspecialchars($cat); ?>" 
                           class="filter-link <?php echo empty($typeFilter) ? 'active' : ''; ?>">
                            Tất cả
                        </a>
                    </li>
                    <li>
                        <a href="?cat=<?php echo htmlspecialchars($cat); ?>&type=ao-khoac" 
                           class="filter-link <?php echo $typeFilter === 'ao-khoac' ? 'active' : ''; ?>">
                            Áo khoác
                        </a>
                    </li>
                    <li>
                        <a href="?cat=<?php echo htmlspecialchars($cat); ?>&type=ao-hoodie" 
                           class="filter-link <?php echo $typeFilter === 'ao-hoodie' ? 'active' : ''; ?>">
                            Áo hoodie
                        </a>
                    </li>
                    <li>
                        <a href="?cat=<?php echo htmlspecialchars($cat); ?>&type=ao-sweater" 
                           class="filter-link <?php echo $typeFilter === 'ao-sweater' ? 'active' : ''; ?>">
                            Áo sweater
                        </a>
                    </li>
                </ul>
            </div>
        <?php else: ?>
        <?php endif; ?>
    </aside>

    <main class="products-grid">
        <?php if (empty($products)): ?>
            <p>Chưa có sản phẩm cho danh mục này. Bạn hãy thêm sau.</p>
        <?php else: ?>
            <?php foreach ($products as $p): 
                // Giảm giá ngẫu nhiên từ 10% đến 50% (dựa trên ID sản phẩm để ổn định)
                $discountPercent = 10 + (($p['id'] * 7) % 41); // Tạo số ngẫu nhiên từ 10-50 dựa trên ID
                $originalPrice = $p['price'] / (1 - $discountPercent / 100);
                $discount = round($discountPercent);
            ?>
                <div class="product">
                    <a href="product_detail.php?id=<?php echo $p['id']; ?>" class="product-link">
                        <div class="img-box">
                            <img src="<?php echo htmlspecialchars($p['main_image'] ?: 'https://via.placeholder.com/600x600?text=No+Image'); ?>" alt="">
                            <?php if ($discount > 0): ?>
                                <span class="discount-badge">-<?php echo $discount; ?>%</span>
                            <?php endif; ?>
                        </div>
                        <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                        <div class="product-price">
                            <span class="current-price"><?php echo number_format($p['price'], 0, ',', '.'); ?>₫</span>
                            <span class="original-price"><?php echo number_format($originalPrice, 0, ',', '.'); ?>₫</span>
                        </div>
                    </a>
                    <button onclick="window.location.href='product_detail.php?id=<?php echo $p['id']; ?>'">Đặt mua</button>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</div>

<script>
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
    
    // Cập nhật khi có thay đổi trong localStorage (từ tab khác)
    window.addEventListener('storage', function(e) {
        if (e.key === 'cart') {
            updateCartDisplay();
        }
    });
    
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
});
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


