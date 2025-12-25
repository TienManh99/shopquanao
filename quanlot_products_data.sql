-- Dữ liệu 5 sản phẩm quần lót nam và 5 sản phẩm quần lót nữ
USE shop_db;

-- ============================================
-- QUẦN LÓT NAM (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'quan-lot-nam' LIMIT 1), 'Quần lót nam Boxer Brief Cotton', 89000, 'Quần lót nam boxer brief chất liệu cotton mềm mại, thoáng khí, co giãn tốt. Thiết kế ôm vừa vặn, không gây khó chịu khi mặc.', 'images/quanlot/quanlot-nam-1.jpg', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'quan-lot-nam' LIMIT 1), 'Quần lót nam Brief Tam giác', 79000, 'Quần lót nam brief kiểu tam giác, chất liệu cotton pha spandex, co giãn tốt. Thiết kế gọn gàng, phù hợp mặc hàng ngày.', 'images/quanlot/quanlot-nam-2.jpg', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'quan-lot-nam' LIMIT 1), 'Quần lót nam Trunk Boxer', 99000, 'Quần lót nam trunk boxer dài đến đùi, chất liệu cotton cao cấp. Thiết kế hiện đại, thoải mái cho mọi hoạt động.', 'images/quanlot/quanlot-nam-3.jpg', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'quan-lot-nam' LIMIT 1), 'Quần lót nam Long Leg', 109000, 'Quần lót nam long leg dài đến đầu gối, chất liệu cotton mềm mại. Phù hợp cho các hoạt động thể thao và mặc hàng ngày.', 'images/quanlot/quanlot-nam-4.jpg', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'quan-lot-nam' LIMIT 1), 'Quần lót nam Seamless', 119000, 'Quần lót nam seamless không đường may, chất liệu microfiber cao cấp. Thiết kế tối giản, không để lại vết hằn, thoải mái tối đa.', 'images/quanlot/quanlot-nam-5.jpg', 'nam', 1);

-- ============================================
-- QUẦN LÓT NỮ (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'quan-lot-nu' LIMIT 1), 'Quần lót nữ Cotton Basic', 69000, 'Quần lót nữ cotton basic mềm mại, thoáng khí. Thiết kế đơn giản, phù hợp mặc hàng ngày. Chất liệu cotton 100% an toàn cho da.', 'images/quanlot/quanlot-nu-1.jpg', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'quan-lot-nu' LIMIT 1), 'Quần lót nữ Lace Viền ren', 89000, 'Quần lót nữ có viền ren lace tinh tế, chất liệu cotton mềm mại. Thiết kế nữ tính, sang trọng, phù hợp mặc hàng ngày.', 'images/quanlot/quanlot-nu-2.jpg', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'quan-lot-nu' LIMIT 1), 'Quần lót nữ Seamless Không đường may', 99000, 'Quần lót nữ seamless không đường may, chất liệu microfiber. Thiết kế tối giản, không để lại vết hằn, thoải mái khi mặc.', 'images/quanlot/quanlot-nu-3.jpg', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'quan-lot-nu' LIMIT 1), 'Quần lót nữ Thong', 79000, 'Quần lót nữ thong kiểu dáng hiện đại, chất liệu cotton co giãn. Phù hợp mặc với quần bó, không để lại vết hằn.', 'images/quanlot/quanlot-nu-4.jpg', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'quan-lot-nu' LIMIT 1), 'Quần lót nữ Hipster', 89000, 'Quần lót nữ hipster kiểu dáng rộng rãi, chất liệu cotton mềm mại. Thiết kế thoải mái, phù hợp mặc hàng ngày.', 'images/quanlot/quanlot-nu-5.jpg', 'nu', 1);

