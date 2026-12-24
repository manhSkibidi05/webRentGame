<?php
$idTroChoi = isset($_GET['id']) && ctype_digit((string) $_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $conn->prepare(
    "SELECT tc.id, tc.ten_tro_choi, tc.mo_ta, tc.anh_bia, tc.gia_thue_ngay,
            tl.ten_the_loai,
            (SELECT COUNT(*) FROM tai_khoan_game tk
             WHERE tk.id_tro_choi = tc.id AND tk.trang_thai = 'dang_hoat_dong') AS so_tai_khoan
     FROM tro_choi tc
     LEFT JOIN the_loai tl ON tl.id = tc.id_the_loai
     WHERE tc.id = ?"
);
$stmt->bind_param("i", $idTroChoi);
$stmt->execute();
$troChoi = $stmt->get_result()->fetch_assoc();
$stmt->close();

$danhSachDanhGia = [];
$tongSoDanhGia = 0;
$diemTrungBinh = 0;
$danhGiaCuaNguoiDung = null;
$duDieuKienDanhGia = false;

if ($troChoi) {
    $stmt = $conn->prepare(
        "SELECT COUNT(*) AS tong_so, COALESCE(AVG(so_sao), 0) AS diem_trung_binh
         FROM danh_gia
         WHERE id_tro_choi = ?"
    );
    $stmt->bind_param("i", $idTroChoi);
    $stmt->execute();
    $thongKeDanhGia = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $tongSoDanhGia = (int) $thongKeDanhGia['tong_so'];
    $diemTrungBinh = (float) $thongKeDanhGia['diem_trung_binh'];

    $stmt = $conn->prepare(
        "SELECT dg.so_sao, dg.binh_luan, dg.thoi_gian, nd.ho_ten
         FROM danh_gia dg
         JOIN nguoi_dung nd ON nd.id = dg.id_nguoi_dung
         WHERE dg.id_tro_choi = ?
         ORDER BY dg.thoi_gian DESC, dg.id DESC"
    );
    $stmt->bind_param("i", $idTroChoi);
    $stmt->execute();
    $ketQuaDanhGia = $stmt->get_result();
    while ($danhGia = $ketQuaDanhGia->fetch_assoc()) {
        $danhSachDanhGia[] = $danhGia;
    }
    $stmt->close();

    if ($isLoggedIn) {
        $idNguoiDung = (int) $_SESSION['id'];
        $stmt = $conn->prepare(
            "SELECT id FROM danh_gia
             WHERE id_nguoi_dung = ? AND id_tro_choi = ?
             LIMIT 1"
        );
        $stmt->bind_param("ii", $idNguoiDung, $idTroChoi);
        $stmt->execute();
        $danhGiaCuaNguoiDung = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $stmt = $conn->prepare(
            "SELECT COUNT(*) AS so_luot
             FROM chi_tiet_don_hang ct
             JOIN tai_khoan_game tk ON tk.id = ct.id_tai_khoan_game
             JOIN don_hang dh ON dh.id = ct.id_don_hang
             WHERE dh.id_nguoi_dung = ?
               AND dh.trang_thai = 'da_thanh_toan'
               AND tk.id_tro_choi = ?"
        );
        $stmt->bind_param("ii", $idNguoiDung, $idTroChoi);
        $stmt->execute();
        $duDieuKienDanhGia = (int) $stmt->get_result()->fetch_assoc()['so_luot'] > 0;
        $stmt->close();
    }
}
?>
<style>
    .chi-tiet-tro-choi { max-width: 1000px; margin: 32px auto; padding: 24px; border: 2px solid #2ec4b6; background: #10172a; color: #f1faee; box-shadow: 5px 5px 0 #070b16; }
    .chi-tiet-tro-choi h1 { margin-top: 0; color: #ffd166; }
    .noi-dung-chi-tiet { display: grid; grid-template-columns: minmax(0, 1fr) minmax(260px, 1fr); gap: 24px; }
    .anh-chi-tiet { display: block; width: 100%; max-height: 420px; object-fit: cover; background: #0b1020; }
    .mo-ta-chi-tiet { color: #c4d1ce; line-height: 1.7; white-space: pre-line; }
    .gia-chi-tiet { color: #2ec4b6; font-size: 20px; font-weight: bold; }
    .the-loai-chi-tiet { color: #ffd166; }
    .nut-quay-lai, .nut-them-gio-chi-tiet { display: inline-block; margin-top: 12px; padding: 10px 14px; border: 2px solid #2ec4b6; background: #1b7a6e; color: #fff; font: inherit; font-weight: bold; text-decoration: none; cursor: pointer; }
    .nut-quay-lai { margin: 0 0 18px; background: transparent; color: #2ec4b6; }
    .nut-quay-lai:hover, .nut-them-gio-chi-tiet:hover { background: #176b60; color: #fff; }
    .so-ngay-chi-tiet { width: 90px; margin-left: 6px; padding: 9px; border: 2px solid #30363d; background: #0b1020; color: #f1faee; }
    .het-hang-chi-tiet { color: #ff9a9e; font-weight: bold; }
    .khu-vuc-danh-gia { margin-top: 30px; padding-top: 20px; border-top: 1px solid #30363d; }
    .khu-vuc-danh-gia h2, .danh-gia-item strong { color: #ffd166; }
    .danh-gia-item, .form-danh-gia { margin: 14px 0; padding: 16px; border: 1px solid #30363d; background: #0b1020; }
    .danh-gia-item p { line-height: 1.6; white-space: pre-line; }
    .form-danh-gia label { display: block; margin: 12px 0 6px; color: #ffd166; }
    .form-danh-gia select, .form-danh-gia textarea { width: 100%; max-width: 600px; padding: 10px; border: 2px solid #30363d; background: #10172a; color: #f1faee; font: inherit; }
    .form-danh-gia textarea { min-height: 120px; resize: vertical; }
    .form-danh-gia button { margin-top: 12px; padding: 10px 14px; border: 2px solid #e63946; background: #e63946; color: #fff; font: inherit; font-weight: bold; cursor: pointer; }
    @media (max-width: 700px) {
        .chi-tiet-tro-choi { margin: 20px 12px; padding: 16px; }
        .noi-dung-chi-tiet { grid-template-columns: 1fr; }
    }
</style>

<main class="chi-tiet-tro-choi">
    <a class="nut-quay-lai" href="index.php?page_layout=troChoi.php">← Quay lại danh sách trò chơi</a>
    <?php if (!$troChoi) { ?>
        <h1>Không tìm thấy trò chơi</h1>
        <p>Trò chơi không tồn tại hoặc mã trò chơi không hợp lệ.</p>
    <?php } else { ?>
        <h1><?php echo htmlspecialchars($troChoi['ten_tro_choi'], ENT_QUOTES, 'UTF-8'); ?></h1>
        <section class="noi-dung-chi-tiet">
            <div>
                <?php $anhBia = duongDanAnhTroChoi($troChoi['anh_bia']); ?>
                <?php if ($anhBia !== '') { ?>
                    <img class="anh-chi-tiet" src="<?php echo htmlspecialchars($anhBia, ENT_QUOTES, 'UTF-8'); ?>"
                         alt="<?php echo htmlspecialchars($troChoi['ten_tro_choi'], ENT_QUOTES, 'UTF-8'); ?>">
                <?php } else { ?>
                    <p>Trò chơi chưa có ảnh bìa.</p>
                <?php } ?>
            </div>
            <div>
                <?php if (!empty($troChoi['ten_the_loai'])) { ?>
                    <p class="the-loai-chi-tiet">Thể loại: <?php echo htmlspecialchars($troChoi['ten_the_loai'], ENT_QUOTES, 'UTF-8'); ?></p>
                <?php } ?>
                <p class="mo-ta-chi-tiet"><?php echo htmlspecialchars($troChoi['mo_ta'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="gia-chi-tiet"><?php echo number_format((float) $troChoi['gia_thue_ngay'], 0, ',', '.'); ?> đ / ngày</p>
                <?php if ((int) $troChoi['so_tai_khoan'] > 0) { ?>
                    <p>Còn <?php echo (int) $troChoi['so_tai_khoan']; ?> tài khoản sẵn sàng cho thuê.</p>
                    <form method="POST" action="index.php?page_layout=chiTietTroChoi.php&id=<?php echo (int) $troChoi['id']; ?>">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="trang_quay_lai" value="troChoi.php">
                        <input type="hidden" name="action" value="them_vao_gio">
                        <input type="hidden" name="id_tro_choi" value="<?php echo (int) $troChoi['id']; ?>">
                        <label for="so_ngay">Số ngày thuê:</label>
                        <input class="so-ngay-chi-tiet" id="so_ngay" type="number" name="so_ngay" value="1" min="1" max="30" required>
                        <button class="nut-them-gio-chi-tiet" type="submit">
                            <?php echo $isLoggedIn ? 'Thêm vào giỏ hàng' : 'Đăng nhập để thêm vào giỏ'; ?>
                        </button>
                    </form>
                <?php } else { ?>
                    <p class="het-hang-chi-tiet">Hiện trò chơi đã hết tài khoản cho thuê.</p>
                <?php } ?>
            </div>
        </section>
        <section class="khu-vuc-danh-gia">
            <h2>Đánh giá của khách hàng</h2>
            <p>
                <?php if ($tongSoDanhGia > 0) { ?>
                    Điểm trung bình: <?php echo number_format($diemTrungBinh, 1); ?>/5
                    (<?php echo $tongSoDanhGia; ?> đánh giá)
                <?php } else { ?>
                    Chưa có đánh giá nào.
                <?php } ?>
            </p>
            <?php foreach ($danhSachDanhGia as $danhGia) { ?>
                <article class="danh-gia-item">
                    <strong><?php echo htmlspecialchars($danhGia['ho_ten'], ENT_QUOTES, 'UTF-8'); ?></strong>
                    <span><?php echo (int) $danhGia['so_sao']; ?>/5 sao</span>
                    <small><?php echo htmlspecialchars($danhGia['thoi_gian'], ENT_QUOTES, 'UTF-8'); ?></small>
                    <p><?php echo htmlspecialchars($danhGia['binh_luan'], ENT_QUOTES, 'UTF-8'); ?></p>
                </article>
            <?php } ?>

            <?php if (!$isLoggedIn) { ?>
                <p><a href="../auth/dangNhap.php">Đăng nhập</a> để gửi đánh giá sau khi thuê game.</p>
            <?php } elseif ($danhGiaCuaNguoiDung) { ?>
                <p>Bạn đã gửi đánh giá cho trò chơi này.</p>
            <?php } elseif ($duDieuKienDanhGia) { ?>
                <form class="form-danh-gia" method="POST" action="index.php?page_layout=chiTietTroChoi.php&id=<?php echo (int) $troChoi['id']; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="trang_quay_lai" value="chiTietTroChoi.php">
                    <input type="hidden" name="action" value="gui_danh_gia">
                    <input type="hidden" name="id_tro_choi" value="<?php echo (int) $troChoi['id']; ?>">
                    <label for="so_sao">Số sao</label>
                    <select id="so_sao" name="so_sao" required>
                        <option value="">Chọn số sao</option>
                        <option value="5">5 sao - Rất tốt</option>
                        <option value="4">4 sao - Tốt</option>
                        <option value="3">3 sao - Bình thường</option>
                        <option value="2">2 sao - Chưa tốt</option>
                        <option value="1">1 sao - Không hài lòng</option>
                    </select>
                    <label for="binh_luan">Nội dung đánh giá</label>
                    <textarea id="binh_luan" name="binh_luan" maxlength="5000" required></textarea>
                    <button type="submit">Gửi đánh giá</button>
                </form>
            <?php } else { ?>
                <p>Chỉ khách đã thuê trò chơi và có đơn đã thanh toán mới được gửi đánh giá.</p>
            <?php } ?>
        </section>
    <?php } ?>
</main>