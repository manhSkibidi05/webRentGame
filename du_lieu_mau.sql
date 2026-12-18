USE web_rent_game;

-- 1. Thêm dữ liệu bảng NGUOI_DUNG (1 khách hàng, 1 admin)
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

-- 5. Thêm dữ liệu bảng DON_HANG
INSERT INTO don_hang (id, id_nguoi_dung, tong_tien, trang_thai, phuong_thuc_tt, ma_giao_dich, thoi_gian) VALUES
(1, 1, 70000.00, 'da_thanh_toan', 'momo', 'MOMO20260001', '2026-06-10 09:30:00'),
(2, 1, 50000.00, 'cho_thanh_toan', 'vnpay', 'VNPAY20260002', '2026-06-11 14:15:00'),
(3, 1, 70000.00, 'da_huy', 'chuyen_khoan', 'CK20260003', '2026-06-12 18:45:00');

-- 6. Thêm dữ liệu bảng CHI_TIET_DON_HANG
INSERT INTO chi_tiet_don_hang (id, id_don_hang, id_tai_khoan_game, ngay_bat_dau, ngay_het_han) VALUES
(1, 1, 1, '2026-06-10 10:00:00', '2026-06-12 10:00:00'),
(2, 2, 2, '2026-06-12 09:00:00', '2026-06-14 09:00:00'),
(3, 3, 1, '2026-06-15 08:00:00', '2026-06-17 08:00:00');

-- 7. thêm dữ liệu vào bảng tro_choi
INSERT INTO `tro_choi` (`id`, `ten_tro_choi`, `mo_ta`, `anh_bia`, `gia_thue_ngay`, `id_the_loai`) VALUES
(1, 'Black Myth: Wukong', 'Tựa game hành động nhập vai lấy cảm hứng từ Tây Du Ký với đồ họa Unreal Engine 5 đỉnh cao.', 'troChoi/images/wukong.jpg', 35000.00, 1),
(2, 'Elden Ring', 'Siêu phẩm nhập vai thế giới mở đầy thử thách được nhào nặn bởi FromSoftware và George R.R. Martin.', 'troChoi/images/elden_ring.jpg', 25000.00, 2),
(3, 'EA SPORTS FC 25', 'Trải nghiệm bóng đá đỉnh cao với cơ chế FC IQ mới và chế độ Rush 5v5 đầy sôi động.', 'troChoi/images/fc25.jpg', 30000.00, 3),
(4, 'God of War Ragnarök', 'Hành trình của Kratos và Atreus qua Cửu Giới đối mặt với tận thế Ragnarök.', 'troChoi/images/gow_ragnarok.jpg', 25000.00, 1),
(5, 'Resident Evil 4 Remake', 'Tựa game kinh dị sinh tồn kinh điển được làm lại toàn diện với góc nhìn qua vai hiện đại.', 'troChoi/images/re4_remake.jpg', 20000.00, 4),
(6, 'Call of Duty: Black Ops 6', 'Tựa game bắn súng góc nhìn thứ nhất kịch tính với chiến dịch điệp viên thập niên 90 và chế độ chơi mạng sôi động.', 'troChoi/images/game_6b12fbb7a84cd.jpg', 35000.00, 2),
(8, 'Genshin Impact', 'Phiêu lưu khám phá lục địa Teyvat rộng lớn với hệ thống chiến đấu kết hợp nguyên tố và cốt truyện anime đặc sắc.', 'troChoi/images/Genshin_Impact.jpg', 30000.00, 1),
(9, 'PlayerUnknowns Battlegrounds (PUBG)', 'Tựa game bắn súng góc nhìn thứ nhất kịch tính với chiến dịch điệp viên thập niên 90 và chế độ chơi mạng sôi động.', 'troChoi/images/PUBG.jpg', 35000.00, 2);