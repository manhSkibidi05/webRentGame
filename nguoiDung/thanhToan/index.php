<?php
$gioHang = $_SESSION['gio_hang'] ?? [];
$cacMonHang = [];
$tongTien = 0;

foreach ($gioHang as $idTroChoi => $soNgay) {
    $idTroChoi = (int) $idTroChoi;
    $stmt = $conn->prepare(
        "SELECT tc.id, tc.ten_tro_choi, tc.gia_thue_ngay,
                (SELECT COUNT(*) FROM tai_khoan_game tk
                 WHERE tk.id_tro_choi = tc.id AND tk.trang_thai = 'dang_hoat_dong') AS so_tai_khoan
         FROM tro_choi tc WHERE tc.id = ?"
    );
    $stmt->bind_param("i", $idTroChoi);
    $stmt->execute();
    $monHang = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($monHang) {
        $monHang['so_ngay'] = (int) $soNgay;
        $monHang['thanh_tien'] = (float) $monHang['gia_thue_ngay'] * (int) $soNgay;
        $tongTien += $monHang['thanh_tien'];
        $cacMonHang[] = $monHang;
    }
}

$conHang = !empty($cacMonHang);
foreach ($cacMonHang as $monHang) {
    if ((int) $monHang['so_tai_khoan'] < 1) {
        $conHang = false;
    }
}
?>
<style>
    .khung-thanh-toan { max-width: 850px; margin: 32px auto; padding: 24px; border: 2px solid #2ec4b6; background: #10172a; color: #f1faee; box-shadow: 5px 5px 0 #070b16; }
    .khung-thanh-toan h1 { margin-top: 0; color: #ffd166; }
    .dong-thanh-toan { display: flex; justify-content: space-between; gap: 16px; padding: 12px 0; border-bottom: 1px solid #30363d; }
    .tong-thanh-toan { color: #ffd166; font-size: 20px; font-weight: bold; text-align: right; }
    .ghi-chu-thanh-toan { padding: 12px; border-left: 3px solid #ffd166; background: #161b22; color: #d7e1d9; line-height: 1.6; }
    .chon-phuong-thuc { margin: 20px 0; padding: 14px; border: 1px solid #30363d; background: #0b1020; }
    .chon-phuong-thuc legend { padding: 0 6px; color: #ffd166; font-weight: bold; }
    .chon-phuong-thuc label { display: block; margin: 10px 0; color: #f1faee; }
    .chon-phuong-thuc input { margin-right: 8px; accent-color: #e63946; }
    .nut-xac-nhan { padding: 10px 14px; border: 2px solid #e63946; background: #e63946; color: #fff; font: inherit; font-weight: bold; cursor: pointer; }
    .nut-xac-nhan:hover { background: #c92f3b; }
    .link-gio-hang { display: inline-block; margin-right: 10px; color: #2ec4b6; }
    .thanh-toan-loi { color: #ff9a9e; }
    @media (max-width: 700px) { .khung-thanh-toan { margin: 20px 12px; padding: 16px; } }
</style>

<main class="khung-thanh-toan">
    <h1>Xác nhận đơn thuê</h1>
    <?php if (empty($cacMonHang)) { ?>
        <p>Giỏ hàng đang trống.</p>
        <a class="link-gio-hang" href="index.php?page_layout=troChoi.php">Chọn trò chơi</a>
    <?php } else { ?>
        <?php foreach ($cacMonHang as $monHang) { ?>
            <div class="dong-thanh-toan">
                <span>
                    <?php echo htmlspecialchars($monHang['ten_tro_choi'], ENT_QUOTES, 'UTF-8'); ?>
                    × <?php echo (int) $monHang['so_ngay']; ?> ngày
                </span>
                <strong><?php echo number_format($monHang['thanh_tien'], 0, ',', '.'); ?> đ</strong>
            </div>
        <?php } ?>
        <p class="tong-thanh-toan">Tổng tiền: <?php echo number_format($tongTien, 0, ',', '.'); ?> đ</p>
        <p class="ghi-chu-thanh-toan">
            Đơn sẽ ở trạng thái chờ thanh toán. Tài khoản được giữ trong kho nhưng thông tin đăng nhập
            chỉ hiển thị sau khi admin xác nhận thanh toán. Thời gian thuê bắt đầu từ lúc xác nhận.
        </p>
        <?php if ($conHang) { ?>
            <form method="POST" action="index.php?page_layout=thanhToan.php">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="trang_quay_lai" value="thanhToan.php">
                <input type="hidden" name="action" value="tao_don">
                <fieldset class="chon-phuong-thuc">
                    <legend>Chọn phương thức thanh toán</legend>
                    <label><input type="radio" name="phuong_thuc_tt" value="momo" required> MoMo</label>
                    <label><input type="radio" name="phuong_thuc_tt" value="vnpay" required> VNPay</label>
                    <label><input type="radio" name="phuong_thuc_tt" value="chuyen_khoan" required> Chuyển khoản</label>
                </fieldset>
                <a class="link-gio-hang" href="index.php?page_layout=gioHang.php">Quay lại giỏ hàng</a>
                <button class="nut-xac-nhan" type="submit">Tạo đơn hàng</button>
            </form>
        <?php } else { ?>
            <p class="thanh-toan-loi">Có trò chơi đã hết tài khoản. Vui lòng quay lại giỏ hàng để cập nhật.</p>
            <a class="link-gio-hang" href="index.php?page_layout=gioHang.php">Quay lại giỏ hàng</a>
        <?php } ?>
    <?php } ?>
</main>