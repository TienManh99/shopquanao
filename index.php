<?php
/**
 * CẤU HÌNH BANNER IMAGES
 * ========================
 * Để thay đổi ảnh banner, chỉ cần thay đổi đường dẫn trong mảng dưới đây:
 * 
 * Ví dụ: Thay banner 1 từ 'images/b1.png' thành 'images/banner_moi.png'
 * 
 * Lưu ý: Đảm bảo file ảnh đã được upload vào thư mục images/
 */
$banner_images = [
    'banner1' => 'images/1.png',      // Banner 1 - NEW COLLECTION (Dòng 240)
    'banner2' => 'images/new1.png',      // Banner 2 - ĐỒ THU ĐÔNG (Dòng 252)
    'banner_quanlot' => 'images/quanlot1.png',    // Banner Quần Lót Nam (giữa banner 2 và 3)
    'banner3' => 'images/bannertt.png',    // Banner 3 - ĐỒ THỂ THAO (Dòng 264)
    'banner4' => 'images/b4.png'       // Banner 4 - SẢN PHẨM MỚI (Dòng 276)
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MShop-Quần áo số 1 Đông nam á</title>
    <link rel="icon" type="image/png" href="images/logo4.png">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- HEADER -->
<header class="header">
    <a href="index.php" class="logo">
        <img src="images/logo4.png" alt="WShop">
    </a>

    <nav class="menu">

        <div class="nav-item has-mega">
            <a href="#">NAM</a>
            <!-- MEGA MENU NAM -->
            <div class="mega-menu mega-menu-5col">
                <div class="mega-content">
                    <div class="mega-left">
                        <div class="mega-col">
                            <h4>TẤT CẢ SẢN PHẨM</h4>
                            <a href="products.php?cat=ao-nam" style="color: #007bff;">Sản phẩm mới</a>
                            <a href="products.php?cat=ao-nam"><strong>Bán chạy nhất</strong></a>
                            <a href="products.php?cat=ao-thu-dong">Áo Thu Đông</a>
                        </div>
                        <div class="mega-col">
                            <h4>ÁO NAM →</h4>
                            <a href="products.php?cat=ao-nam&type=ao-thun">Áo thun</a>
                            <a href="products.php?cat=the-thao-nam">Áo Thể Thao</a>
                            <a href="products.php?cat=ao-nam&type=ao-polo">Áo Polo</a>
                            <a href="products.php?cat=ao-nam&type=ao-so-mi">Áo Sơ Mi</a>
                            <a href="products.php?cat=ao-nam&type=ao-sweater">Áo Sweater</a>
                            <a href="products.php?cat=ao-nam&type=ao-hoodie">Áo Hoodie</a>
                            <a href="products.php?cat=ao-nam&type=ao-khoac">Áo Khoác</a>
                        </div>
                        <div class="mega-col">
                            <h4>QUẦN NAM →</h4>
                            <a href="products.php?cat=quan-nam">Tất cả quần nam</a>
                        </div>
                        <div class="mega-col">
                            <h4>QUẦN LÓT NAM →</h4>
                            <a href="products.php?cat=quan-lot-nam">Tất cả quần lót nam</a>
                        </div>
                        <div class="mega-col">
                            <h4>PHỤ KIỆN →</h4>
                            <a href="products.php?cat=phu-kien">Tất cả phụ kiện</a>
                            <a href="products.php?cat=phu-kien">(Tất, mũ, túi...)</a>
                        </div>
                    </div>
                    <div class="mega-right">
                        <div class="promo-card">
                            <img src="images/banner1.png" alt="Đồ Thu Đông">
                            <div class="promo-text">Đồ Thu Đông</div>
                        </div>
                        <div class="promo-card">
                            <img src="images/banner2.png" alt="Pickleball Nam">
                            <div class="promo-text">Pickleball Nam</div>
                        </div>
                    </div>
                </div>
                <div class="mega-tabs">
                    <a href="#" class="tab-link active">THEO NHU CẦU</a>
                    <a href="#" class="tab-link">ĐỒ LÓT</a>
                    <a href="#" class="tab-link">ĐỒ THỂ THAO</a>
                    <a href="#" class="tab-link">MẶC HÀNG NGÀY</a>
                    <a href="#" class="tab-link">ĐỒ THU ĐÔNG</a>
                </div>
            </div>
        </div>

        <div class="nav-item has-mega">
            <a href="#">NỮ</a>
            <!-- MEGA MENU NỮ -->
            <div class="mega-menu mega-menu-5col">
                <div class="mega-content">
                    <div class="mega-left">
                        <div class="mega-col">
                            <h4>TẤT CẢ SẢN PHẨM</h4>
                            <a href="products.php?cat=ao-nu" style="color: #007bff;">Sản phẩm mới</a>
                            <a href="products.php?cat=ao-nu"><strong>Bán chạy nhất</strong></a>
                            <a href="products.php?cat=ao-thu-dong">Áo Thu Đông</a>
                        </div>
                        <div class="mega-col">
                            <h4>ÁO NỮ →</h4>
                            <a href="products.php?cat=ao-nu&type=ao-thun">Áo thun</a>
                            <a href="products.php?cat=the-thao-nu">Áo Thể Thao</a>
                            <a href="products.php?cat=ao-nu&type=ao-sweater">Áo Sweater</a>
                            <a href="products.php?cat=ao-nu&type=ao-hoodie">Áo Hoodie</a>
                            <a href="products.php?cat=ao-nu&type=ao-khoac">Áo Khoác</a>
                        </div>
                        <div class="mega-col">
                            <h4>QUẦN NỮ →</h4>
                            <a href="products.php?cat=quan-nu">Tất cả quần nữ</a>
                        </div>
                        <div class="mega-col">
                            <h4>PHỤ KIỆN →</h4>
                            <a href="products.php?cat=phu-kien">Tất cả phụ kiện</a>
                            <a href="products.php?cat=phu-kien">(Tất, mũ, túi...)</a>
                        </div>
                    </div>
                    <div class="mega-right">
                        <div class="promo-card">
                            <img src="images/banner1.png" alt="Đồ Thu Đông">
                            <div class="promo-text">Đồ Thu Đông</div>
                        </div>
                        <div class="promo-card">
                            <img src="images/banner2.png" alt="Thể Thao Nữ">
                            <div class="promo-text">Thể Thao Nữ</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="nav-item has-mega">
            <a href="products.php?cat=the-thao-nam">THỂ THAO</a>
            <!-- MEGA MENU THỂ THAO -->
            <div class="mega-menu">
                <div class="mega-col">
                    <h4>Thời trang thể thao</h4>
                    <a href="products.php?cat=the-thao-nam">Thể thao Nam</a>
                    <a href="products.php?cat=the-thao-nu">Thể thao Nữ</a>
                    <a href="products.php?cat=phu-kien">Phụ kiện thể thao</a>
                </div>
                <div class="mega-col">
                    <h4>Sản phẩm</h4>
                    <a href="products.php?cat=the-thao-nam">Áo thể thao nam</a>
                    <a href="products.php?cat=the-thao-nu">Áo thể thao nữ</a>
                    <a href="products.php?cat=the-thao-nam">Quần thể thao</a>
                </div>
                <div class="mega-col">
                    <h4>Bộ sưu tập</h4>
                    <a href="products.php?cat=the-thao-nam">Running</a>
                    <a href="products.php?cat=the-thao-nam">Gym</a>
                    <a href="products.php?cat=the-thao-nam">Outdoor</a>
                </div>
                <div class="mega-col highlight">
                    <h4>Ưu đãi</h4>
                    <p>Giảm giá cho combo áo + quần thể thao.</p>
                </div>
            </div>
        </div>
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

<!-- BANNER CAROUSEL -->
<section class="banner-carousel-section">
    <div class="banner-carousel-container">
        <button class="banner-arrow banner-arrow-prev" onclick="changeBannerSlide(-1)">&#10094;</button>
        <div class="banner-carousel-wrapper">
            <div class="banner-carousel-track" id="bannerCarouselTrack">
                <!-- Banner 1 -->
                <div class="banner-slide active">
                    <div class="banner-slide-content">
                        <div class="banner-slide-left">
                            <h1 class="banner-slide-title">NEW COLLECTION</h1>
                            <a href="products.php?cat=ao-nam" class="banner-slide-btn">KHÁM PHÁ</a>
                        </div>
                        <div class="banner-slide-right">
                            <img src="<?php echo htmlspecialchars($banner_images['banner1']); ?>" alt="New Collection">
                        </div>
                    </div>
                </div>
                <!-- Banner 2 -->
                <div class="banner-slide">
                    <div class="banner-slide-content">
                        <div class="banner-slide-left">
                            <h1 class="banner-slide-title">ĐỒ THU ĐÔNG</h1>
                            <a href="products.php?cat=ao-thu-dong" class="banner-slide-btn">MUA NGAY</a>
                        </div>
                        <div class="banner-slide-right">
                            <img src="<?php echo htmlspecialchars($banner_images['banner2']); ?>" alt="Đồ Thu Đông">
                        </div>
                    </div>
                </div>
                <!-- Banner Quần Lót Nam -->
                <div class="banner-slide">
                    <div class="banner-slide-content">
                        <div class="banner-slide-left">
                            <h1 class="banner-slide-title">QUẦN LÓT NAM</h1>
                            <a href="products.php?cat=quan-lot-nam" class="banner-slide-btn">MUA NGAY</a>
                        </div>
                        <div class="banner-slide-right">
                            <img src="<?php echo htmlspecialchars($banner_images['banner_quanlot']); ?>" alt="Quần Lót Nam">
                        </div>
                    </div>
                </div>
                <!-- Banner 3 -->
                <div class="banner-slide">
                    <div class="banner-slide-content">
                        <div class="banner-slide-left">
                            <h1 class="banner-slide-title">ĐỒ THỂ THAO</h1>
                            <a href="products.php?cat=the-thao-nam" class="banner-slide-btn">MUA NGAY</a>
                        </div>
                        <div class="banner-slide-right">
                            <img src="<?php echo htmlspecialchars($banner_images['banner3']); ?>" alt="Đồ Thể Thao">
                        </div>
                    </div>
                </div>
                <!-- Banner 4 -->
                <div class="banner-slide">
                    <div class="banner-slide-content">
                        <div class="banner-slide-left">
                            <h1 class="banner-slide-title">SẢN PHẨM MỚI</h1>
                            <a href="products.php?cat=ao-nu" class="banner-slide-btn">KHÁM PHÁ</a>
                        </div>
                        <div class="banner-slide-right">
                            <img src="<?php echo htmlspecialchars($banner_images['banner4']); ?>" alt="Sản phẩm mới">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button class="banner-arrow banner-arrow-next" onclick="changeBannerSlide(1)">&#10095;</button>
        <div class="banner-dots">
            <span class="banner-dot active" onclick="goToBannerSlide(0)"></span>
            <span class="banner-dot" onclick="goToBannerSlide(1)"></span>
            <span class="banner-dot" onclick="goToBannerSlide(2)"></span>
            <span class="banner-dot" onclick="goToBannerSlide(3)"></span>
            <span class="banner-dot" onclick="goToBannerSlide(4)"></span>
        </div>
    </div>
</section>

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

<!-- CHỌN GIỚI TÍNH -->
<section class="gender-selector">
    <button class="gender-btn active" data-gender="nam" onclick="filterByGender('nam')">NAM</button>
    <button class="gender-btn" data-gender="nu" onclick="filterByGender('nu')">NỮ</button>
</section>

<!-- DANH MỤC SẢN PHẨM VỚI ẢNH -->
<section class="categories-grid" id="categoriesGrid">
    <!-- Danh mục NAM -->
    <div class="category-card" data-gender="nam">
        <a href="products.php?cat=ao-nam&type=ao-khoac">
            <div class="category-image">
                <img src="images/aokhoacnam1.png" alt="Áo khoác">
            </div>
            <h3>ÁO KHOÁC</h3>
        </a>
    </div>
    
    <div class="category-card" data-gender="nam">
        <a href="products.php?cat=ao-nam&type=ao-hoodie">
            <div class="category-image">
                <img src="images/aohoodienam1.png" alt="Hoodie & Sweater">
            </div>
            <h3>HOODIE & SWEATER</h3>
        </a>
    </div>
    
    <div class="category-card" data-gender="nam">
        <a href="products.php?cat=ao-nam&type=ao-thun">
            <div class="category-image">
                <img src="images/aodaitaynam1.png" alt="Áo dài tay">
            </div>
            <h3>ÁO DÀI TAY</h3>
        </a>
    </div>
    
    <div class="category-card" data-gender="nam">
        <a href="products.php?cat=ao-nam&type=ao-polo">
            <div class="category-image">
                <img src="images/aopolo1.png" alt="Áo polo">
            </div>
            <h3>ÁO POLO</h3>
        </a>
    </div>
    
    <div class="category-card" data-gender="nam">
        <a href="products.php?cat=ao-nam&type=ao-so-mi">
            <div class="category-image">
                <img src="images/aosomi1.png" alt="Sơ mi">
            </div>
            <h3>SƠ MI</h3>
        </a>
    </div>
    
    <div class="category-card" data-gender="nam">
        <a href="products.php?cat=ao-nam&type=ao-thun">
            <div class="category-image">
                <img src="images/aothunnam1.png" alt="Áo thun">
            </div>
            <h3>ÁO THUN</h3>
        </a>
    </div>
    
    <div class="category-card" data-gender="nam">
        <a href="products.php?cat=the-thao-nam">
            <div class="category-image">
                <img src="images/aothethaonam1.png" alt="Thể Thao Nam">
            </div>
            <h3>THỂ THAO</h3>
        </a>
    </div>
    
    <div class="category-card" data-gender="nam">
        <a href="products.php?cat=phu-kien">
            <div class="category-image">
                <img src="images/tuideo1.png" alt="Phụ Kiện">
            </div>
            <h3>PHỤ KIỆN</h3>
        </a>
    </div>
    
    <!-- Danh mục NỮ -->
    <div class="category-card" data-gender="nu" style="display:none;">
        <a href="products.php?cat=ao-nu&type=ao-khoac">
            <div class="category-image">
                <img src="images/aokhoacnam1.png" alt="Áo khoác">
            </div>
            <h3>ÁO KHOÁC</h3>
        </a>
    </div>
    
    <div class="category-card" data-gender="nu" style="display:none;">
        <a href="products.php?cat=ao-nu&type=ao-hoodie">
            <div class="category-image">
                <img src="images/aohoodienam1.png" alt="Hoodie & Sweater">
            </div>
            <h3>HOODIE & SWEATER</h3>
        </a>
    </div>
    
    <div class="category-card" data-gender="nu" style="display:none;">
        <a href="products.php?cat=ao-nu&type=ao-thun">
            <div class="category-image">
                <img src="images/aothunnu1.png" alt="Áo dài tay">
            </div>
            <h3>ÁO DÀI TAY</h3>
        </a>
    </div>
    
    <div class="category-card" data-gender="nu" style="display:none;">
        <a href="products.php?cat=ao-nu&type=ao-thun">
            <div class="category-image">
                <img src="images/aopolonu1.png" alt="Áo polo">
            </div>
            <h3>ÁO POLO</h3>
        </a>
    </div>
    
    <div class="category-card" data-gender="nu" style="display:none;">
        <a href="products.php?cat=ao-nu&type=ao-thun">
            <div class="category-image">
                <img src="images/aosominu1.png" alt="Sơ mi">
            </div>
            <h3>SƠ MI</h3>
        </a>
    </div>
    
    <div class="category-card" data-gender="nu" style="display:none;">
        <a href="products.php?cat=ao-nu&type=ao-thun">
            <div class="category-image">
                <img src="images/aothunnu1.png" alt="Áo thun">
            </div>
            <h3>ÁO THUN</h3>
        </a>
    </div>
    
    <div class="category-card" data-gender="nu" style="display:none;">
        <a href="products.php?cat=the-thao-nu">
            <div class="category-image">
                <img src="images/aothethaonam1.png" alt="Thể Thao Nữ">
            </div>
            <h3>THỂ THAO</h3>
        </a>
    </div>
    
    <div class="category-card" data-gender="nu" style="display:none;">
        <a href="products.php?cat=phu-kien">
            <div class="category-image">
                <img src="images/tuideo1.png" alt="Phụ Kiện">
            </div>
            <h3>PHỤ KIỆN</h3>
        </a>
    </div>
</section>

<!-- BANNER PROMO 2 -->
<section class="promo-banner">
    <div class="promo-banner-content">
        <div class="promo-banner-left">
            <h1 class="promo-title">ĐỒ THU ĐÔNG</h1>
            <a href="products.php?cat=ao-thu-dong" class="promo-btn">MUA NGAY</a>
        </div>
        <div class="promo-banner-right">
            <img src="images/bthudong.png" alt="Đồ Thu Đông">
        </div>
    </div>
</section>

<!-- BANNER THỂ THAO -->
<section class="promo-banner promo-banner-running">
    <div class="promo-banner-content">
        <div class="promo-banner-left">
            <h1 class="promo-title">ĐỒ THỂ THAO</h1>
            <a href="products.php?cat=the-thao-nam" class="promo-btn">MUA NGAY</a>
        </div>
        <div class="promo-banner-right">
            <img src="images/bannertt.png" alt="Đồ Thể Thao">
        </div>
    </div>
</section>

<!-- DANH MỤC SẢN PHẨM -->
<?php
require_once __DIR__ . '/db.php';

try {
    $conn = get_db_connection();

    // Phân trang
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $perPage = 12; // Số sản phẩm mỗi trang
    $offset = ($page - 1) * $perPage;

    // Đếm tổng số sản phẩm
    $countQuery = "
        SELECT COUNT(*) as total 
        FROM products p 
        JOIN categories c ON p.category_id = c.id 
        WHERE p.status = 1
    ";
    $totalProducts = $conn->query($countQuery)->fetch_assoc()['total'];
    $totalPages = ceil($totalProducts / $perPage);

    // Lấy sản phẩm theo trang (ngẫu nhiên)
    $productsQuery = "
        SELECT p.*, c.name AS category_name 
        FROM products p 
        JOIN categories c ON p.category_id = c.id 
        WHERE p.status = 1 
        ORDER BY RAND() 
        LIMIT $perPage OFFSET $offset
    ";
    $products = $conn->query($productsQuery)->fetch_all(MYSQLI_ASSOC);

    // Lấy danh mục
    $categoriesQuery = "
        SELECT DISTINCT c.id, c.name, c.slug, c.gender
        FROM categories c
        JOIN products p ON c.id = p.category_id
        WHERE p.status = 1
        ORDER BY c.name
    ";
    $categories = $conn->query($categoriesQuery)->fetch_all(MYSQLI_ASSOC);
} catch (Exception $e) {
    // Xử lý lỗi - hiển thị thông báo thân thiện
    $products = [];
    $categories = [];
    $totalPages = 0;
    $totalProducts = 0;
    error_log("Database error in index.php: " . $e->getMessage());
}
?>

<section class="products-catalog-section" id="products-section">
    <div class="products-catalog-container">
        <!-- MENU DANH MỤC BÊN TRÁI -->
        <aside class="catalog-sidebar">
            <h3 class="sidebar-title">Danh mục</h3>
            <ul class="category-menu">
                <li><a href="products.php?cat=ao-nam" class="category-link">Tất cả sản phẩm</a></li>
                <li class="has-submenu">
                    <a href="products.php?cat=ao-nam" class="category-link">Áo Nam</a>
                    <ul class="submenu">
                        <li><a href="products.php?cat=ao-nam&type=ao-thun">Áo thun</a></li>
                        <li><a href="products.php?cat=ao-nam&type=ao-polo">Áo polo</a></li>
                        <li><a href="products.php?cat=ao-nam&type=ao-so-mi">Áo sơ mi</a></li>
                        <li><a href="products.php?cat=ao-nam&type=ao-khoac">Áo khoác</a></li>
                        <li><a href="products.php?cat=ao-nam&type=ao-hoodie">Áo hoodie</a></li>
                        <li><a href="products.php?cat=ao-nam&type=ao-sweater">Áo sweater</a></li>
                    </ul>
                </li>
                <li class="has-submenu">
                    <a href="products.php?cat=quan-nam" class="category-link">Quần Nam</a>
                    <ul class="submenu">
                        <li><a href="products.php?cat=quan-nam">Quần short</a></li>
                        <li><a href="products.php?cat=quan-nam">Quần dài</a></li>
                        <li><a href="products.php?cat=quan-nam">Quần jeans</a></li>
                    </ul>
                </li>
                <li class="has-submenu">
                    <a href="products.php?cat=ao-nu" class="category-link">Áo Nữ</a>
                    <ul class="submenu">
                        <li><a href="products.php?cat=ao-nu&type=ao-thun">Áo thun</a></li>
                        <li><a href="products.php?cat=ao-nu&type=ao-khoac">Áo khoác</a></li>
                        <li><a href="products.php?cat=ao-nu&type=ao-hoodie">Áo hoodie</a></li>
                    </ul>
                </li>
                <li class="has-submenu">
                    <a href="products.php?cat=quan-nu" class="category-link">Quần Nữ</a>
                    <ul class="submenu">
                        <li><a href="products.php?cat=quan-nu">Quần short</a></li>
                        <li><a href="products.php?cat=quan-nu">Quần dài</a></li>
                    </ul>
                </li>
                <li><a href="products.php?cat=the-thao-nam" class="category-link">Thể thao</a></li>
                <li class="has-submenu">
                    <a href="products.php?cat=ao-thu-dong" class="category-link">Áo Thu Đông</a>
                    <ul class="submenu">
                        <li><a href="products.php?cat=ao-thu-dong&type=ao-khoac">Áo khoác</a></li>
                        <li><a href="products.php?cat=ao-thu-dong&type=ao-hoodie">Áo hoodie</a></li>
                        <li><a href="products.php?cat=ao-thu-dong&type=ao-sweater">Áo sweater</a></li>
                    </ul>
                </li>
                <li><a href="products.php?cat=phu-kien" class="category-link">Phụ kiện</a></li>
            </ul>
        </aside>

        <!-- GRID SẢN PHẨM BÊN PHẢI -->
        <main class="catalog-main">
            <div class="catalog-header">
                <h2 class="catalog-title">Tất cả sản phẩm</h2>
                <div class="catalog-filters">
                    <select class="filter-select">
                        <option>Kích cỡ</option>
                        <option>S</option>
                        <option>M</option>
                        <option>L</option>
                        <option>XL</option>
                    </select>
                    <select class="filter-select">
                        <option>Màu sắc</option>
                        <option>Đen</option>
                        <option>Trắng</option>
                        <option>Xanh</option>
                        <option>Đỏ</option>
                    </select>
                    <select class="filter-select">
                        <option>Giá</option>
                        <option>Dưới 500k</option>
                        <option>500k - 1 triệu</option>
                        <option>Trên 1 triệu</option>
                    </select>
                    <div class="view-toggle">
                        <button class="view-btn active" data-view="grid">⊞</button>
                        <button class="view-btn" data-view="list">☰</button>
                    </div>
                </div>
            </div>

            <div class="products-grid-view" id="productsGrid">
                <?php if (empty($products)): ?>
                    <p class="no-products">Chưa có sản phẩm.</p>
                <?php else: ?>
                    <?php foreach ($products as $p): 
                        // Giảm giá ngẫu nhiên từ 10% đến 50% (dựa trên ID sản phẩm để ổn định)
                        $discountPercent = 10 + (($p['id'] * 7) % 41); // Tạo số ngẫu nhiên từ 10-50 dựa trên ID
                        $originalPrice = $p['price'] / (1 - $discountPercent / 100);
                        $discount = round($discountPercent);
                    ?>
                        <div class="product-card">
                            <a href="product_detail.php?id=<?php echo $p['id']; ?>" class="product-link">
                                <div class="product-image-wrapper">
                                    <img src="<?php echo htmlspecialchars($p['main_image'] ?: 'https://via.placeholder.com/300x300?text=No+Image'); ?>" 
                                         alt="<?php echo htmlspecialchars($p['name']); ?>" 
                                         class="product-image"
                                         loading="lazy">
                                    <?php if ($discount > 0): ?>
                                        <span class="discount-badge">-<?php echo $discount; ?>%</span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="product-name"><?php echo htmlspecialchars($p['name']); ?></h3>
                                <div class="product-price">
                                    <span class="current-price"><?php echo number_format($p['price'], 0, ',', '.'); ?>₫</span>
                                    <span class="original-price"><?php echo number_format($originalPrice, 0, ',', '.'); ?>₫</span>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- PAGINATION -->
            <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>#products-section" class="page-btn page-prev"><<</a>
                <?php endif; ?>
                
                <?php
                // Hiển thị các nút trang
                $startPage = max(1, $page - 2);
                $endPage = min($totalPages, $page + 2);
                
                if ($startPage > 1): ?>
                    <a href="?page=1#products-section" class="page-btn <?php echo $page == 1 ? 'active' : ''; ?>">1</a>
                    <?php if ($startPage > 2): ?>
                        <span class="page-ellipsis">...</span>
                    <?php endif; ?>
                <?php endif; ?>
                
                <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                    <a href="?page=<?php echo $i; ?>#products-section" class="page-btn <?php echo $page == $i ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
                
                <?php if ($endPage < $totalPages): ?>
                    <?php if ($endPage < $totalPages - 1): ?>
                        <span class="page-ellipsis">...</span>
                    <?php endif; ?>
                    <a href="?page=<?php echo $totalPages; ?>#products-section" class="page-btn <?php echo $page == $totalPages ? 'active' : ''; ?>"><?php echo $totalPages; ?></a>
                <?php endif; ?>
                
                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?>#products-section" class="page-btn page-next">>></a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </main>
    </div>
</section>

<!-- FOOTER -->
<footer>
    © 2025 Shop Quần Áo | Thiết kế bởi bạn
</footer>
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
                    <input type="text" id="full_name" name="full_name" placeholder="Họ và tên" required minlength="2">
                </div>
                <div class="input-group half-width">
                    <input type="tel" id="phone_number" name="phone_number" placeholder="Số điện thoại" required pattern="[0-9]{10,11}">
                </div>
            </div>

            <div class="input-group full-width">
                <input type="email" id="register_email" name="email" placeholder="Email" required>
            </div>

            <div class="input-group full-width password-group">
                <input type="password" id="register_password" name="password" placeholder="Mật khẩu (tối thiểu 6 ký tự)" required minlength="6">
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
    // 1. Lấy phần tử modal
    const loginModal = document.getElementById('loginModal');
    const registerModal = document.getElementById('registerModal');
    const loginLinkHeader = document.getElementById('loginLink'); // Nút "Đăng nhập" trên header
    const accountBtn = document.getElementById('accountBtn');
    const accountPanel = document.getElementById('accountPanel');
    const accName = document.getElementById('accName');
    const accEmail = document.getElementById('accEmail');
    const accPhone = document.getElementById('accPhone');
    const accLogout = document.getElementById('accLogout');
    const accAdminLink = document.getElementById('accAdminLink');

    // 1b. BANNER SLIDER ELEMENTS
    const slides = document.querySelectorAll('.banner-slide');
    const prevBtn = document.querySelector('.banner-arrow.prev');
    const nextBtn = document.querySelector('.banner-arrow.next');
    const dotsContainer = document.querySelector('.banner-dots');

    // Banner images đã được set từ PHP, không cần JavaScript set lại
    // Đã xóa code JavaScript ghi đè ảnh banner

    // 1c. LỌC SẢN PHẨM THEO 5 NÚT DANH MỤC
    // (Đã chuyển 5 nút danh mục sang link sang products.php, không cần JS lọc nữa)

    // 2. LOGIC CHO MODAL ĐĂNG NHẬP (#loginModal)

    function openLoginModal() {
        loginModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        registerModal.style.display = 'none'; // Đảm bảo form đăng ký ẩn
    }

    function closeModal() {
        loginModal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    loginLinkHeader.addEventListener('click', (e) => {
        e.preventDefault();
        openLoginModal();
    });
    
    // Xử lý chuyển từ Đăng nhập sang Đăng ký
    document.querySelector('.footer-links .register-link').addEventListener('click', (e) => {
        e.preventDefault();
        switchToRegisterModal();
    });

    // 3. LOGIC CHO MODAL ĐĂNG KÝ (#registerModal)
    
    function switchToRegisterModal() {
        loginModal.style.display = 'none';
        registerModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeRegisterModal() {
        registerModal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
    
    // Xử lý chuyển từ Đăng ký về Đăng nhập
    function switchToLoginModal() {
        registerModal.style.display = 'none';
        openLoginModal();
    }

    // 4. HÀM CHUNG

    function togglePassword() {
        const passwordField = document.getElementById('password');
        const toggleIcon = document.querySelector('.password-toggle');
        // ... (Giữ nguyên logic bật/tắt mật khẩu cho form đăng nhập)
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
        // Logic bật/tắt mật khẩu cho form đăng ký
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.textContent = '🔒'; 
        } else {
            passwordField.type = 'password';
            toggleIcon.textContent = '👁️'; 
        }
    }
const registerForm = document.querySelector('#registerModal #registerForm');

if (registerForm) {
    registerForm.addEventListener('submit', async (e) => {
        e.preventDefault(); 

        // Lấy giá trị từ các trường input
        const full_name = document.getElementById('full_name').value; 
        const phone_number = document.getElementById('phone_number').value;
        const email = document.getElementById('register_email').value; 
        const password = document.getElementById('register_password').value; 

        const registerData = {
            full_name: full_name,
            phone_number: phone_number,
            email: email,
            password: password
        };

        try {
            const response = await fetch('register.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(registerData)
            });

            const result = await response.json();

            if (result.success) {
                alert(result.message); 
                // Sử dụng hàm quản lý modal đã định nghĩa ở trên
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


// --------------------------------------------------------------------------------
// 4. XỬ LÝ FORM ĐĂNG NHẬP (Kết nối với login.php)
// --------------------------------------------------------------------------------
const loginForm = document.querySelector('#loginModal .login-form');

if (loginForm) {
    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault(); 

        const email_phone = document.getElementById('email_phone').value;
        const password = document.getElementById('password').value;

        const loginData = {
            email_phone: email_phone,
            password: password
        };

        try {
            const response = await fetch('login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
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

// Cập nhật giao diện sau đăng nhập
function updateUI(isLoggedIn, user = null) {
    if (isLoggedIn && user) {
        loginLinkHeader.style.display = 'none';
        accountBtn.style.display = 'inline-block';
        accName.textContent = user.full_name || '';
        accEmail.textContent = user.email || '';
        accPhone.textContent = user.phone_number || '';
        if (user.role === 'admin' && accAdminLink) {
            accAdminLink.style.display = 'block';
        } else if (accAdminLink) {
            accAdminLink.style.display = 'none';
        }
        // Lưu vào localStorage
        localStorage.setItem('isLoggedIn', 'true');
        localStorage.setItem('userData', JSON.stringify(user));
    } else {
        loginLinkHeader.style.display = 'inline-block';
        accountBtn.style.display = 'none';
        accountPanel.style.display = 'none';
        if (accAdminLink) accAdminLink.style.display = 'none';
        // Xóa localStorage
        localStorage.removeItem('isLoggedIn');
        localStorage.removeItem('userData');
    }
}

// Kiểm tra session khi load trang
async function checkSession() {
    try {
        const response = await fetch('check_session.php');
        const result = await response.json();
        
        if (result.success && result.user) {
            updateUI(true, result.user);
        } else {
            // Kiểm tra localStorage nếu session không có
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
        // Fallback: kiểm tra localStorage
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

// Gọi khi trang load
checkSession();

// Toggle panel tài khoản
accountBtn?.addEventListener('click', (e) => {
    e.preventDefault();
    accountPanel.style.display = accountPanel.style.display === 'none' ? 'block' : 'none';
});

// Đăng xuất
accLogout?.addEventListener('click', async (e) => {
    e.preventDefault();
    try {
        await fetch('logout.php');
        updateUI(false);
        accountPanel.style.display = 'none';
    } catch (error) {
        console.error('Lỗi đăng xuất:', error);
        updateUI(false);
        accountPanel.style.display = 'none';
    }
});

// Filter theo giới tính
function filterByGender(gender) {
    // Cập nhật nút active
    document.querySelectorAll('.gender-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    document.querySelector(`.gender-btn[data-gender="${gender}"]`).classList.add('active');
    
    // Hiển thị/ẩn category cards
    document.querySelectorAll('.category-card').forEach(card => {
        if (card.getAttribute('data-gender') === gender) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// Carousel functionality
let currentCarouselIndex = 0;
const carouselItems = document.querySelectorAll('.carousel-item');
const totalItems = carouselItems.length;
const itemsPerView = 3;

function moveCarousel(direction) {
    currentCarouselIndex += direction;
    
    if (currentCarouselIndex < 0) {
        currentCarouselIndex = 0;
    } else if (currentCarouselIndex > totalItems - itemsPerView) {
        currentCarouselIndex = totalItems - itemsPerView;
    }
    
    const track = document.getElementById('carouselTrack');
    const itemWidth = carouselItems[0].offsetWidth + 20; // width + gap
    track.style.transform = `translateX(-${currentCarouselIndex * itemWidth}px)`;
}

// BANNER CAROUSEL
let currentBannerSlide = 0;
const bannerSlides = document.querySelectorAll('.banner-slide');
const totalBannerSlides = bannerSlides.length;
let bannerAutoSlideInterval;

function showBannerSlide(index) {
    // Đảm bảo index trong phạm vi hợp lệ
    if (index >= totalBannerSlides) {
        currentBannerSlide = 0;
    } else if (index < 0) {
        currentBannerSlide = totalBannerSlides - 1;
    } else {
        currentBannerSlide = index;
    }
    
    // Ẩn tất cả slides
    bannerSlides.forEach((slide, i) => {
        slide.classList.remove('active');
        if (i === currentBannerSlide) {
            slide.classList.add('active');
        }
    });
    
    // Cập nhật dots
    const dots = document.querySelectorAll('.banner-dot');
    dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === currentBannerSlide);
    });
}

function changeBannerSlide(direction) {
    showBannerSlide(currentBannerSlide + direction);
    resetBannerAutoSlide();
}

function goToBannerSlide(index) {
    showBannerSlide(index);
    resetBannerAutoSlide();
}

function resetBannerAutoSlide() {
    clearInterval(bannerAutoSlideInterval);
    startBannerAutoSlide();
}

function startBannerAutoSlide() {
    bannerAutoSlideInterval = setInterval(() => {
        changeBannerSlide(1);
    }, 4000); // 4 giây
}

// Khởi động auto slide khi trang load
document.addEventListener('DOMContentLoaded', function() {
    if (totalBannerSlides > 0) {
        startBannerAutoSlide();
    }
    
    // SEARCH FUNCTIONALITY
    const searchInput = document.getElementById('searchInput');
    const searchModal = document.getElementById('searchModal');
    const searchClose = document.getElementById('searchClose');
    const searchResults = document.getElementById('searchResults');
    const viewAllResults = document.getElementById('viewAllResults');
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        
        if (query.length === 0) {
            searchModal.style.display = 'none';
            searchClose.style.display = 'none';
            return;
        }
        
        searchClose.style.display = 'block';
        searchModal.style.display = 'flex';
        
        // Debounce search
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
    
    searchClose.addEventListener('click', function() {
        searchInput.value = '';
        searchModal.style.display = 'none';
        this.style.display = 'none';
    });
    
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
    document.getElementById('searchModal').style.display = 'none';
    document.getElementById('searchInput').value = '';
    document.getElementById('searchClose').style.display = 'none';
}

// CART FUNCTIONALITY
function updateCartDisplay() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const cartBadge = document.getElementById('cartBadge');
    const cartItems = document.getElementById('cartItems');
    const cartTotal = document.getElementById('cartTotal');
    const cartItemCount = document.getElementById('cartItemCount');
    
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
        cartTotal.textContent = '0₫';
        cartItemCount.textContent = '0';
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
        cartTotal.textContent = formatPrice(total) + '₫';
        cartItemCount.textContent = itemCount;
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
            }, 200); // Delay 200ms trước khi ẩn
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

// Cập nhật giỏ hàng khi có sự kiện custom
window.addEventListener('cartUpdated', function() {
    updateCartDisplay();
});

// CATALOG MENU TOGGLE
document.addEventListener('DOMContentLoaded', function() {
    const categoryMenuItems = document.querySelectorAll('.category-menu > li.has-submenu');
    
    categoryMenuItems.forEach(item => {
        const link = item.querySelector('.category-link');
        link.addEventListener('click', function(e) {
            e.preventDefault();
            item.classList.toggle('active');
        });
    });
    
    // VIEW TOGGLE (Grid/List)
    const viewButtons = document.querySelectorAll('.view-btn');
    const productsGrid = document.getElementById('productsGrid');
    
    viewButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            viewButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const view = this.getAttribute('data-view');
            if (view === 'list') {
                productsGrid.style.gridTemplateColumns = '1fr';
                productsGrid.classList.add('list-view');
            } else {
                productsGrid.style.gridTemplateColumns = 'repeat(3, 1fr)';
                productsGrid.classList.remove('list-view');
            }
        });
    });
    
    // Scroll to products section when page parameter is present
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('page')) {
        const productsSection = document.getElementById('products-section');
        if (productsSection) {
            setTimeout(function() {
                productsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);
        }
    }
});
</script>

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
