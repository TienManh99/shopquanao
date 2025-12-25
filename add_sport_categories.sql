-- Thêm các danh mục thể thao, hoodie và sweater vào database
USE shop_db;

-- Thêm các category
INSERT INTO categories (name, slug, gender) VALUES
-- Thể thao Nam
('Áo thể thao nam',   'ao-the-thao-nam',   'nam'),
('Quần thể thao nam', 'quan-the-thao-nam', 'nam'),
-- Thể thao Nữ
('Áo thể thao nữ',   'ao-the-thao-nu',    'nu'),
('Quần thể thao nữ', 'quan-the-thao-nu',  'nu'),
-- Thể thao Unisex
('Áo thể thao unisex','ao-the-thao-unisex','unisex'),
('Quần thể thao unisex','quan-the-thao-unisex','unisex'),
-- Hoodie & Sweater Nam
('Áo hoodie nam', 'ao-hoodie-nam', 'nam'),
('Áo sweater nam','ao-sweater-nam','nam'),
-- Hoodie & Sweater Nữ
('Áo hoodie nữ',  'ao-hoodie-nu',  'nu'),
('Áo sweater nữ', 'ao-sweater-nu', 'nu'),
-- Hoodie & Sweater Unisex
('Áo hoodie unisex','ao-hoodie-unisex','unisex'),
('Áo sweater unisex','ao-sweater-unisex','unisex'),
-- Áo Polo & Sơ Mi Nam
('Áo polo nam', 'ao-polo-nam', 'nam'),
('Áo sơ mi nam', 'ao-so-mi-nam', 'nam')
ON DUPLICATE KEY UPDATE name = VALUES(name), gender = VALUES(gender);

