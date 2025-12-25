-- Tạo database và bảng người dùng
CREATE DATABASE IF NOT EXISTS shop_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE shop_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  phone_number VARCHAR(20) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Nếu bảng users đã tồn tại và chưa có cột role, hãy chạy:
-- ALTER TABLE users ADD COLUMN role ENUM('user','admin') NOT NULL DEFAULT 'user' AFTER password_hash;

-- ================================
-- BẢNG DANH MỤC & SẢN PHẨM QUẦN ÁO
-- ================================

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  gender ENUM('nam','nu','unisex') NOT NULL DEFAULT 'unisex',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  description TEXT,
  main_image VARCHAR(255) DEFAULT NULL,
  gender ENUM('nam','nu','unisex') NOT NULL DEFAULT 'unisex',
  status TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_products_category
    FOREIGN KEY (category_id) REFERENCES categories(id)
      ON DELETE RESTRICT ON UPDATE CASCADE
);

-- Một vài danh mục mẫu
INSERT INTO categories (name, slug, gender) VALUES
-- Nam
('Áo thun nam',   'ao-thun-nam',   'nam'),
('Áo khoác nam',  'ao-khoac-nam',  'nam'),
('Áo hoodie nam', 'ao-hoodie-nam', 'nam'),
('Áo sweater nam','ao-sweater-nam','nam'),
('Áo polo nam',   'ao-polo-nam',   'nam'),
('Áo sơ mi nam',  'ao-so-mi-nam',  'nam'),
('Quần nam',      'quan-nam',      'nam'),
('Phụ kiện nam',  'phu-kien-nam',  'nam'),
-- Nữ
('Áo thun nữ',    'ao-thun-nu',    'nu'),
('Áo khoác nữ',   'ao-khoac-nu',   'nu'),
('Áo hoodie nữ',  'ao-hoodie-nu',  'nu'),
('Áo sweater nữ', 'ao-sweater-nu', 'nu'),
('Quần nữ',       'quan-nu',       'nu'),
('Phụ kiện nữ',   'phu-kien-nu',   'nu'),
-- Unisex
('Áo thun unisex','ao-thun-unisex','unisex'),
('Áo khoác unisex','ao-khoac-unisex','unisex'),
('Áo hoodie unisex','ao-hoodie-unisex','unisex'),
('Áo sweater unisex','ao-sweater-unisex','unisex'),
('Quần unisex',   'quan-unisex',   'unisex'),
('Phụ kiện unisex','phu-kien-unisex','unisex'),
-- Thể thao Nam
('Áo thể thao nam',   'ao-the-thao-nam',   'nam'),
('Quần thể thao nam', 'quan-the-thao-nam', 'nam'),
-- Thể thao Nữ
('Áo thể thao nữ',   'ao-the-thao-nu',    'nu'),
('Quần thể thao nữ', 'quan-the-thao-nu',  'nu'),
-- Thể thao Unisex
('Áo thể thao unisex','ao-the-thao-unisex','unisex'),
('Quần thể thao unisex','quan-the-thao-unisex','unisex')
ON DUPLICATE KEY UPDATE name = VALUES(name), gender = VALUES(gender);


