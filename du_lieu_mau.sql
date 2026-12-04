-- =====================================================================
--  DỮ LIỆU MẪU CHO CƠ SỞ DỮ LIỆU WEB THUÊ GAME
-- =====================================================================

USE web_rent_game;

-- 1. Thêm dữ liệu bảng NGUOI_DUNG (1 khách hàng, 1 admin)
-- Lưu ý: Mật khẩu mẫu ở đây đang để dạng plain-text ('123456'), 
-- khi tích hợp vào backend (PHP/NodeJS/Java...) bạn nên thay bằng chuỗi đã hash (Bcrypt/Argon2).
INSERT INTO nguoi_dung (id, ho_ten, user_name, email, mat_khau, ngay_sinh, vai_tro) VALUES
(1, 'Nguyễn Văn Khách', 'khachhang01', 'khachhang@gmail.com', '123456', '2000-05-15', 'khach_hang'),
(2, 'Trần Quản Trị', 'admin01', 'admin@rentgame.vn', 'admin123', '1995-10-20', 'admin');

-- 2. Thêm dữ liệu bảng THE_LOAI (Bắt buộc phải có vì tro_choi tham chiếu khóa ngoại tới bảng này)
INSERT INTO the_loai (id, ten_the_loai) VALUES
(1, 'Hành động - Phiêu lưu'),
(2, 'Nhập vai (RPG)'),
(3, 'Thể thao'),
(4, 'Kinh dị - Sinh tồn');

-- 3. Thêm dữ liệu bảng TRO_CHOI (5 trò chơi)
INSERT INTO tro_choi (id, ten_tro_choi, mo_ta, anh_bia, gia_thue_ngay, id_the_loai) VALUES
(1, 'Black Myth: Wukong', 'Tựa game hành động nhập vai lấy cảm hứng từ Tây Du Ký với đồ họa Unreal Engine 5 đỉnh cao.', '/images/wukong.jpg', 35000.00, 1),
(2, 'Elden Ring', 'Siêu phẩm nhập vai thế giới mở đầy thử thách được nhào nặn bởi FromSoftware và George R.R. Martin.', '/images/elden_ring.jpg', 25000.00, 2),
(3, 'EA SPORTS FC 25', 'Trải nghiệm bóng đá đỉnh cao với cơ chế FC IQ mới và chế độ Rush 5v5 đầy sôi động.', '/images/fc25.jpg', 30000.00, 3),
(4, 'God of War Ragnarök', 'Hành trình của Kratos và Atreus qua Cửu Giới đối mặt với tận thế Ragnarök.', '/images/gow_ragnarok.jpg', 25000.00, 1),
(5, 'Resident Evil 4 Remake', 'Tựa game kinh dị sinh tồn kinh điển được làm lại toàn diện với góc nhìn qua vai hiện đại.', '/images/re4_remake.jpg', 20000.00, 4);

-- 4. Thêm dữ liệu bảng TAI_KHOAN_GAME (2 tài khoản trò chơi)
INSERT INTO tai_khoan_game (id, id_tro_choi, ten_dang_nhap, mat_khau, trang_thai) VALUES
(1, 1, 'steam_wukong_vip01', 'Wukong@2026#Pass', 'dang_hoat_dong'),
(2, 2, 'steam_eldenring_01', 'EldenRing@999#', 'dang_hoat_dong');