-- Dữ liệu sản phẩm mẫu - Mỗi loại 5 sản phẩm
-- Bạn chỉ cần sửa tên, giá, mô tả và đường dẫn ảnh

USE shop_db;

-- ============================================
-- ÁO KHOÁC NAM (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'ao-khoac-nam' LIMIT 1), 'Áo khoác nam phao dù', 500000, 'Áo khoác phao dù chống nước, ấm áp', 'images/aokhoacnam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-khoac-nam' LIMIT 1), 'Áo khoác nam bomber', 450000, 'Áo khoác bomber phong cách trẻ trung', 'images/aokhoacnam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-khoac-nam' LIMIT 1), 'Áo khoác nam denim', 400000, 'Áo khoác denim cổ điển', 'images/aokhoacnam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-khoac-nam' LIMIT 1), 'Áo khoác nam len', 550000, 'Áo khoác len ấm áp mùa đông', 'images/aokhoacnam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-khoac-nam' LIMIT 1), 'Áo khoác nam thể thao', 350000, 'Áo khoác thể thao năng động', 'images/aokhoacnam1.png', 'nam', 1);

-- ============================================
-- ÁO HOODIE NAM (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'ao-hoodie-nam' LIMIT 1), 'Áo hoodie nam basic', 350000, 'Áo hoodie nam cơ bản, dễ phối đồ', 'images/aohoodienam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-hoodie-nam' LIMIT 1), 'Áo hoodie nam có túi', 380000, 'Áo hoodie có túi phía trước', 'images/aohoodienam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-hoodie-nam' LIMIT 1), 'Áo hoodie nam zip', 400000, 'Áo hoodie có khóa kéo', 'images/aohoodienam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-hoodie-nam' LIMIT 1), 'Áo hoodie nam oversize', 360000, 'Áo hoodie oversize phong cách', 'images/aohoodienam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-hoodie-nam' LIMIT 1), 'Áo hoodie nam graphic', 390000, 'Áo hoodie có hình in', 'images/aohoodienam1.png', 'nam', 1);

-- ============================================
-- ÁO SWEATER NAM (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'ao-sweater-nam' LIMIT 1), 'Áo sweater nam cổ tròn', 320000, 'Áo sweater cổ tròn ấm áp', 'images/aohoodienam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-sweater-nam' LIMIT 1), 'Áo sweater nam cổ cao', 340000, 'Áo sweater cổ cao giữ ấm', 'images/aohoodienam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-sweater-nam' LIMIT 1), 'Áo sweater nam len', 360000, 'Áo sweater len mềm mại', 'images/aohoodienam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-sweater-nam' LIMIT 1), 'Áo sweater nam cardigan', 380000, 'Áo sweater cardigan thanh lịch', 'images/aohoodienam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-sweater-nam' LIMIT 1), 'Áo sweater nam zip', 350000, 'Áo sweater có khóa kéo', 'images/aohoodienam1.png', 'nam', 1);

-- ============================================
-- ÁO THUN NAM (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'ao-thun-nam' LIMIT 1), 'Áo thun nam basic', 180000, 'Áo thun nam cơ bản, dễ mặc', 'images/aothunnam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-thun-nam' LIMIT 1), 'Áo thun nam polo', 250000, 'Áo thun polo thanh lịch', 'images/aothunnam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-thun-nam' LIMIT 1), 'Áo thun nam sọc', 200000, 'Áo thun sọc ngang trẻ trung', 'images/aothunnam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-thun-nam' LIMIT 1), 'Áo thun nam graphic', 220000, 'Áo thun có hình in độc đáo', 'images/aothunnam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-thun-nam' LIMIT 1), 'Áo thun nam cổ tròn', 190000, 'Áo thun cổ tròn thoải mái', 'images/aothunnam1.png', 'nam', 1);

-- ============================================
-- QUẦN NAM (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'quan-nam' LIMIT 1), 'Quần jean nam', 350000, 'Quần jean nam phong cách', 'images/quannam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'quan-nam' LIMIT 1), 'Quần kaki nam', 300000, 'Quần kaki nam công sở', 'images/quannam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'quan-nam' LIMIT 1), 'Quần jogger nam', 280000, 'Quần jogger nam thể thao', 'images/quannam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'quan-nam' LIMIT 1), 'Quần short nam', 200000, 'Quần short nam mùa hè', 'images/quannam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'quan-nam' LIMIT 1), 'Quần thể thao nam', 250000, 'Quần thể thao nam năng động', 'images/quannam1.png', 'nam', 1);

-- ============================================
-- ÁO KHOÁC NỮ (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'ao-khoac-nu' LIMIT 1), 'Áo khoác nữ phao', 480000, 'Áo khoác phao nữ ấm áp', 'images/aokhoacnam1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-khoac-nu' LIMIT 1), 'Áo khoác nữ dạ', 450000, 'Áo khoác dạ nữ thanh lịch', 'images/aokhoacnam1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-khoac-nu' LIMIT 1), 'Áo khoác nữ denim', 400000, 'Áo khoác denim nữ phong cách', 'images/aokhoacnam1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-khoac-nu' LIMIT 1), 'Áo khoác nữ len', 520000, 'Áo khoác len nữ ấm áp', 'images/aokhoacnam1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-khoac-nu' LIMIT 1), 'Áo khoác nữ blazer', 550000, 'Áo khoác blazer nữ công sở', 'images/aokhoacnam1.png', 'nu', 1);

-- ============================================
-- ÁO HOODIE NỮ (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'ao-hoodie-nu' LIMIT 1), 'Áo hoodie nữ basic', 330000, 'Áo hoodie nữ cơ bản', 'images/aohoodienam1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-hoodie-nu' LIMIT 1), 'Áo hoodie nữ oversize', 350000, 'Áo hoodie nữ oversize phong cách', 'images/aohoodienam1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-hoodie-nu' LIMIT 1), 'Áo hoodie nữ zip', 370000, 'Áo hoodie nữ có khóa kéo', 'images/aohoodienam1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-hoodie-nu' LIMIT 1), 'Áo hoodie nữ crop', 340000, 'Áo hoodie nữ crop ngắn', 'images/aohoodienam1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-hoodie-nu' LIMIT 1), 'Áo hoodie nữ graphic', 360000, 'Áo hoodie nữ có hình in', 'images/aohoodienam1.png', 'nu', 1);

-- ============================================
-- ÁO SWEATER NỮ (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'ao-sweater-nu' LIMIT 1), 'Áo sweater nữ cổ tròn', 300000, 'Áo sweater nữ cổ tròn ấm áp', 'images/aohoodienam1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-sweater-nu' LIMIT 1), 'Áo sweater nữ cổ cao', 320000, 'Áo sweater nữ cổ cao', 'images/aohoodienam1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-sweater-nu' LIMIT 1), 'Áo sweater nữ len', 340000, 'Áo sweater nữ len mềm mại', 'images/aohoodienam1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-sweater-nu' LIMIT 1), 'Áo sweater nữ cardigan', 360000, 'Áo sweater nữ cardigan', 'images/aohoodienam1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-sweater-nu' LIMIT 1), 'Áo sweater nữ tay dài', 310000, 'Áo sweater nữ tay dài', 'images/aohoodienam1.png', 'nu', 1);

-- ============================================
-- ÁO THUN NỮ (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'ao-thun-nu' LIMIT 1), 'Áo thun nữ basic', 170000, 'Áo thun nữ cơ bản', 'images/aothunnu1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-thun-nu' LIMIT 1), 'Áo thun nữ sọc', 190000, 'Áo thun nữ sọc ngang', 'images/aothunnu1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-thun-nu' LIMIT 1), 'Áo thun nữ crop', 200000, 'Áo thun nữ crop ngắn', 'images/aothunnu1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-thun-nu' LIMIT 1), 'Áo thun nữ graphic', 210000, 'Áo thun nữ có hình in', 'images/aothunnu1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-thun-nu' LIMIT 1), 'Áo thun nữ cổ tròn', 180000, 'Áo thun nữ cổ tròn', 'images/aothunnu1.png', 'nu', 1);

-- ============================================
-- QUẦN NỮ (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'quan-nu' LIMIT 1), 'Quần jean nữ', 340000, 'Quần jean nữ phong cách', 'images/quannu1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'quan-nu' LIMIT 1), 'Quần ống rộng nữ', 320000, 'Quần ống rộng nữ thoải mái', 'images/quannu1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'quan-nu' LIMIT 1), 'Quần legging nữ', 250000, 'Quần legging nữ thể thao', 'images/quannu1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'quan-nu' LIMIT 1), 'Quần short nữ', 190000, 'Quần short nữ mùa hè', 'images/quannu1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'quan-nu' LIMIT 1), 'Quần jogger nữ', 270000, 'Quần jogger nữ năng động', 'images/quannu1.png', 'nu', 1);

-- ============================================
-- ÁO THỂ THAO NAM (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'ao-the-thao-nam' LIMIT 1), 'Áo thể thao nam chạy bộ', 280000, 'Áo thể thao nam chạy bộ', 'images/aothethaonam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-the-thao-nam' LIMIT 1), 'Áo thể thao nam gym', 300000, 'Áo thể thao nam tập gym', 'images/aothethaonam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-the-thao-nam' LIMIT 1), 'Áo thể thao nam bóng đá', 320000, 'Áo thể thao nam bóng đá', 'images/aothethaonam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-the-thao-nam' LIMIT 1), 'Áo thể thao nam yoga', 260000, 'Áo thể thao nam yoga', 'images/aothethaonam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-the-thao-nam' LIMIT 1), 'Áo thể thao nam tennis', 290000, 'Áo thể thao nam tennis', 'images/aothethaonam1.png', 'nam', 1);

-- ============================================
-- ÁO THỂ THAO NỮ (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'ao-the-thao-nu' LIMIT 1), 'Áo thể thao nữ chạy bộ', 270000, 'Áo thể thao nữ chạy bộ', 'images/aothethaonam1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-the-thao-nu' LIMIT 1), 'Áo thể thao nữ gym', 290000, 'Áo thể thao nữ tập gym', 'images/aothethaonam1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-the-thao-nu' LIMIT 1), 'Áo thể thao nữ yoga', 250000, 'Áo thể thao nữ yoga', 'images/aothethaonam1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-the-thao-nu' LIMIT 1), 'Áo thể thao nữ tennis', 280000, 'Áo thể thao nữ tennis', 'images/aothethaonam1.png', 'nu', 1),
((SELECT id FROM categories WHERE slug = 'ao-the-thao-nu' LIMIT 1), 'Áo thể thao nữ bơi lội', 310000, 'Áo thể thao nữ bơi lội', 'images/aothethaonam1.png', 'nu', 1);

-- ============================================
-- ÁO POLO NAM (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'ao-polo-nam' LIMIT 1), 'Áo polo nam basic', 240000, 'Áo polo nam cơ bản, thanh lịch', 'images/aothunnam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-polo-nam' LIMIT 1), 'Áo polo nam sọc', 260000, 'Áo polo nam sọc ngang', 'images/aothunnam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-polo-nam' LIMIT 1), 'Áo polo nam cổ bẻ', 280000, 'Áo polo nam cổ bẻ phong cách', 'images/aothunnam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-polo-nam' LIMIT 1), 'Áo polo nam thể thao', 250000, 'Áo polo nam thể thao', 'images/aothunnam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-polo-nam' LIMIT 1), 'Áo polo nam dài tay', 300000, 'Áo polo nam dài tay', 'images/aothunnam1.png', 'nam', 1);

-- ============================================
-- ÁO SƠ MI NAM (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'ao-so-mi-nam' LIMIT 1), 'Áo sơ mi nam trắng', 320000, 'Áo sơ mi nam trắng công sở', 'images/aothunnam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-so-mi-nam' LIMIT 1), 'Áo sơ mi nam kẻ sọc', 340000, 'Áo sơ mi nam kẻ sọc thanh lịch', 'images/aothunnam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-so-mi-nam' LIMIT 1), 'Áo sơ mi nam cổ bẻ', 350000, 'Áo sơ mi nam cổ bẻ', 'images/aothunnam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-so-mi-nam' LIMIT 1), 'Áo sơ mi nam dài tay', 360000, 'Áo sơ mi nam dài tay', 'images/aothunnam1.png', 'nam', 1),
((SELECT id FROM categories WHERE slug = 'ao-so-mi-nam' LIMIT 1), 'Áo sơ mi nam ngắn tay', 300000, 'Áo sơ mi nam ngắn tay', 'images/aothunnam1.png', 'nam', 1);

-- ============================================
-- PHỤ KIỆN (5 sản phẩm)
-- ============================================
INSERT INTO products (category_id, name, price, description, main_image, gender, status) VALUES
((SELECT id FROM categories WHERE slug = 'phu-kien-nam' LIMIT 1), 'Túi đeo chéo', 200000, 'Túi đeo chéo phong cách', 'images/tuideo1.png', 'unisex', 1),
((SELECT id FROM categories WHERE slug = 'phu-kien-nam' LIMIT 1), 'Mũ lưỡi trai', 150000, 'Mũ lưỡi trai thời trang', 'images/tuideo1.png', 'unisex', 1),
((SELECT id FROM categories WHERE slug = 'phu-kien-nam' LIMIT 1), 'Tất thể thao', 80000, 'Tất thể thao chất lượng', 'images/tuideo1.png', 'unisex', 1),
((SELECT id FROM categories WHERE slug = 'phu-kien-nam' LIMIT 1), 'Balo', 350000, 'Balo du lịch', 'images/tuideo1.png', 'unisex', 1),
((SELECT id FROM categories WHERE slug = 'phu-kien-nam' LIMIT 1), 'Ví da', 250000, 'Ví da nam cao cấp', 'images/tuideo1.png', 'unisex', 1);

