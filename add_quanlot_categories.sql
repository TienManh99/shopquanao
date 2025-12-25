-- Thêm các danh mục quần lót nam và quần lót nữ vào database
USE shop_db;

-- Thêm các category
INSERT INTO categories (name, slug, gender) VALUES
-- Quần lót Nam
('Quần lót nam', 'quan-lot-nam', 'nam'),
-- Quần lót Nữ
('Quần lót nữ', 'quan-lot-nu', 'nu')
ON DUPLICATE KEY UPDATE name = VALUES(name), gender = VALUES(gender);

