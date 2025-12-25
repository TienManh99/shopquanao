-- Tạo bảng lưu đơn hàng và thông tin vận chuyển
USE shop_db;

-- Bảng đơn hàng (orders)
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL, -- NULL nếu khách hàng chưa đăng nhập
  order_code VARCHAR(20) NOT NULL UNIQUE, -- Mã đơn hàng (ví dụ: ORD20250101001)
  
  -- Thông tin vận chuyển
  shipping_full_name VARCHAR(100) NOT NULL,
  shipping_phone VARCHAR(20) NOT NULL,
  shipping_email VARCHAR(150) NOT NULL,
  shipping_address TEXT NOT NULL,
  shipping_province VARCHAR(100) DEFAULT NULL,
  shipping_note TEXT DEFAULT NULL,
  shipping_salutation VARCHAR(10) DEFAULT NULL, -- Anh/Chị, Ông, Bà
  
  -- Thông tin đơn hàng
  total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  payment_method VARCHAR(50) NOT NULL DEFAULT 'cod', -- cod, bank_transfer, etc.
  
  -- Trạng thái đơn hàng
  status ENUM('pending', 'confirmed', 'processing', 'shipping', 'completed', 'cancelled') 
    NOT NULL DEFAULT 'pending',
  
  -- Các tùy chọn
  call_other_recipient TINYINT(1) DEFAULT 0, -- Gọi người khác nhận hàng
  require_vat_invoice TINYINT(1) DEFAULT 0, -- Xuất hóa đơn VAT
  is_gift TINYINT(1) DEFAULT 0, -- Quà tặng
  use_coolcash TINYINT(1) DEFAULT 0, -- Sử dụng CoolCash
  coolcash_used DECIMAL(10,2) DEFAULT 0, -- Số CoolCash đã sử dụng
  coolcash_earned DECIMAL(10,2) DEFAULT 0, -- Số CoolCash được tích lũy
  
  referral_code VARCHAR(50) DEFAULT NULL, -- Mã giới thiệu bạn bè
  
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  CONSTRAINT fk_orders_user
    FOREIGN KEY (user_id) REFERENCES users(id)
      ON DELETE SET NULL ON UPDATE CASCADE,
  
  INDEX idx_user_id (user_id),
  INDEX idx_order_code (order_code),
  INDEX idx_status (status),
  INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bảng chi tiết đơn hàng (order_items)
CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  
  product_name VARCHAR(255) NOT NULL, -- Lưu tên sản phẩm tại thời điểm đặt hàng
  product_image VARCHAR(255) DEFAULT NULL, -- Lưu ảnh sản phẩm tại thời điểm đặt hàng
  product_price DECIMAL(10,2) NOT NULL, -- Lưu giá tại thời điểm đặt hàng
  
  quantity INT NOT NULL DEFAULT 1,
  size VARCHAR(20) DEFAULT NULL, -- Size sản phẩm (S, M, L, XL, etc.)
  
  subtotal DECIMAL(12,2) NOT NULL, -- quantity * product_price
  
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  CONSTRAINT fk_order_items_order
    FOREIGN KEY (order_id) REFERENCES orders(id)
      ON DELETE CASCADE ON UPDATE CASCADE,
      
  CONSTRAINT fk_order_items_product
    FOREIGN KEY (product_id) REFERENCES products(id)
      ON DELETE RESTRICT ON UPDATE CASCADE,
  
  INDEX idx_order_id (order_id),
  INDEX idx_product_id (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

