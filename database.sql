CREATE DATABASE web_rent_game
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE web_rent_game;

-- ---------------------------------------------------------------------
-- 1. NGUOI_DUNG: tài khoản đăng nhập vào website (khách hàng / admin)
-- ---------------------------------------------------------------------
CREATE TABLE nguoi_dung (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    ho_ten          VARCHAR(100) NOT NULL,
    user_name    VARCHAR(50) NOT NULL,
    email        VARCHAR(150) NOT NULL,
    mat_khau     VARCHAR(255) NOT NULL,
    ngay_sinh    DATE NULL,
    vai_tro      ENUM('khach_hang', 'admin') NOT NULL DEFAULT 'khach_hang',
    UNIQUE KEY uq_nguoi_dung_email (email)
);

-- ---------------------------------------------------------------------
-- 2. THE_LOAI: danh mục game (hành động, nhập vai, ...)
-- ---------------------------------------------------------------------
CREATE TABLE the_loai (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    ten_the_loai  VARCHAR(100) NOT NULL
);

-- ---------------------------------------------------------------------
-- 3. TRO_CHOI: thông tin game hiển thị trên web (sản phẩm khách nhìn thấy)
-- ---------------------------------------------------------------------
CREATE TABLE tro_choi (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    ten_tro_choi   VARCHAR(150) NOT NULL,
    mo_ta          TEXT NULL,
    anh_bia        VARCHAR(255) NULL COMMENT 'Đường dẫn / URL ảnh bìa',
    gia_thue_ngay  DECIMAL(10, 2) NOT NULL COMMENT 'Giá thuê mỗi ngày (VND)',
    id_the_loai    INT NOT NULL,
    FOREIGN KEY (id_the_loai) REFERENCES the_loai (id)
);

-- ---------------------------------------------------------------------
-- 4. TAI_KHOAN_GAME: kho tài khoản thật dùng để cho thuê
--    Một game có nhiều tài khoản.
-- ---------------------------------------------------------------------
CREATE TABLE tai_khoan_game (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    id_tro_choi    INT NOT NULL,
    ten_dang_nhap  VARCHAR(100) NOT NULL,
    mat_khau     VARCHAR(255) NOT NULL,
    trang_thai     ENUM('dang_hoat_dong', 'dang_thue', 'bao_tri') NOT NULL DEFAULT 'dang_hoat_dong',
    FOREIGN KEY (id_tro_choi) REFERENCES tro_choi (id)
);

-- ---------------------------------------------------------------------
-- 5. DON_HANG: một lần giao dịch của khách
-- ---------------------------------------------------------------------
CREATE TABLE don_hang (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    id_nguoi_dung   INT NOT NULL,
    tong_tien       DECIMAL(10, 2) NOT NULL,
    trang_thai      ENUM('cho_thanh_toan', 'da_thanh_toan', 'da_huy')
                    NOT NULL DEFAULT 'cho_thanh_toan',
    phuong_thuc_tt  VARCHAR(50) NULL COMMENT 'momo, vnpay, chuyen_khoan, ...',
    ma_giao_dich    VARCHAR(100) NULL COMMENT 'Mã giao dịch từ cổng thanh toán',
    thoi_gian       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_nguoi_dung) REFERENCES nguoi_dung (id)
);

-- ---------------------------------------------------------------------
-- 6. CHI_TIET_DON_HANG: mỗi dòng = 1 tài khoản game được thuê trong
--    một khoảng thời gian. Một đơn có thể thuê 1 game.
-- ---------------------------------------------------------------------
CREATE TABLE chi_tiet_don_hang (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    id_don_hang        INT NOT NULL,
    id_tai_khoan_game  INT NOT NULL,
    ngay_bat_dau       DATETIME NOT NULL,
    ngay_het_han       DATETIME NOT NULL,
    FOREIGN KEY (id_don_hang) REFERENCES don_hang (id),
    FOREIGN KEY (id_tai_khoan_game) REFERENCES tai_khoan_game (id)
);

-- ---------------------------------------------------------------------
-- 7. DANH_GIA: sao + bình luận của khách cho từng game
--    Mỗi người chỉ đánh giá 1 lần cho mỗi game.
-- ---------------------------------------------------------------------
CREATE TABLE danh_gia (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    id_nguoi_dung  INT NOT NULL,
    id_tro_choi    INT NOT NULL,
    so_sao         TINYINT NOT NULL,
    binh_luan      TEXT NULL,
    thoi_gian      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_danh_gia_so_sao CHECK (so_sao BETWEEN 1 AND 5),
    UNIQUE KEY uq_danh_gia_nguoi_dung_game (id_nguoi_dung, id_tro_choi),
    FOREIGN KEY (id_nguoi_dung) REFERENCES nguoi_dung (id),
    FOREIGN KEY (id_tro_choi) REFERENCES tro_choi (id)
);

-- ---------------------------------------------------------------------
-- 8. SỰ KIỆN: tự động cập nhật trạng thái tài khoản game khi hết hạn thuê
-- ---------------------------------------------------------------------
SET GLOBAL event_scheduler = ON;

CREATE EVENT IF NOT EXISTS dat_tai_khoan_game_bao_tri_khi_het_han
ON SCHEDULE EVERY 1 MINUTE
DO
    UPDATE tai_khoan_game AS tk
    SET tk.trang_thai = 'bao_tri'
    WHERE tk.trang_thai = 'dang_thue'
    AND EXISTS (
        SELECT 1
        FROM chi_tiet_don_hang AS ct
        JOIN don_hang AS dh ON dh.id = ct.id_don_hang
        WHERE ct.id_tai_khoan_game = tk.id
            AND dh.trang_thai = 'da_thanh_toan'
            AND ct.ngay_het_han <= NOW()
    )
    AND NOT EXISTS (
        SELECT 1
        FROM chi_tiet_don_hang AS ct
        JOIN don_hang AS dh ON dh.id = ct.id_don_hang
        WHERE ct.id_tai_khoan_game = tk.id
            AND dh.trang_thai = 'da_thanh_toan'
            AND NOW() >= ct.ngay_bat_dau
            AND NOW() < ct.ngay_het_han
    );