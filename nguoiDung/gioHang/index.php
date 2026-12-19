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
         FROM tro_choi tc
         WHERE tc.id = ?"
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
    } else {
        unset($_SESSION['gio_hang'][$idTroChoi]);
    }
}
?>
<style>
    .khung-gio-hang { max-width: 1100px; margin: 32px auto; padding: 24px; border: 2px solid #2ec4b6; background: #10172a; color: #f1faee; box-shadow: 5px 5px 0 #070b16; }
    .khung-gio-hang h1 { margin-top: 0; color: #ffd166; }
    .bang-gio-hang { width: 100%; border-collapse: collapse; }
    .bang-gio-hang th, .bang-gio-hang td { padding: 12px; border-bottom: 1px solid #30363d; text-align: left; }
    .bang-gio-hang th { color: #2ec4b6; }
    .bang-gio-hang input[type="number"] { width: 76px; padding: 8px; border: 2px solid #30363d; background: #0b1020; color: #f1faee; }
    .nut-gio { display: inline-block; padding: 9px 12px; border: 2px solid #2ec4b6; background: #1b7a6e; color: #fff; font: inherit; font-weight: bold; text-decoration: none; cursor: pointer; }
    .nut-gio:hover { background: #176b60; }
    .nut-xoa-gio { border-color: #e63946; background: #8c2431; }
    .nut-xoa-gio:hover { background: #a52c3b; }
    .tong-gio { margin: 20px 0; color: #ffd166; font-size: 20px; font-weight: bold; text-align: right; }
    .canh-bao-gio { color: #ff9a9e; }
    @media (max-width: 700px) {
        .khung-gio-hang { margin: 20px 12px; padding: 14px; overflow-x: auto; }
        .bang-gio-hang { min-width: 620px; }
    }
</style>

<main class="khung-gio-hang">
    <h1>Giỏ hàng</h1>
    <?php if (empty($cacMonHang)) { ?>
        <p>Giỏ hàng đang trống.</p>
        <a class="nut-gio" href="index.php?page_layout=troChoi.php">Xem trò chơi</a>
    <?php } else { ?>
        <form method="POST" action="index.php?page_layout=gioHang.php">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="trang_quay_lai" value="gioHang.php">
            <input type="hidden" name="action" value="cap_nhat_gio">
            <div style="overflow-x: auto;">
                <table class="bang-gio-hang">
                    <thead>
                        <tr><th>Trò chơi</th><th>Giá / ngày</th><th>Số ngày</th><th>Thành tiền</th><th>Khả dụng</th><th></th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cacMonHang as $monHang) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($monHang['ten_tro_choi'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo number_format((float) $monHang['gia_thue_ngay'], 0, ',', '.'); ?> đ</td>
                                <td>
                                    <input type="number" name="so_ngay[<?php echo (int) $monHang['id']; ?>]"
                                           value="<?php echo (int) $monHang['so_ngay']; ?>" min="1" max="30" required>
                                </td>
                                <td><?php echo number_format($monHang['thanh_tien'], 0, ',', '.'); ?> đ</td>
                                <td>
                                    <?php if ((int) $monHang['so_tai_khoan'] > 0) { ?>
                                        Còn <?php echo (int) $monHang['so_tai_khoan']; ?>
                                    <?php } else { ?>
                                        <span class="canh-bao-gio">Hết tài khoản</span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <button class="nut-gio nut-xoa-gio" type="submit" form="xoa-<?php echo (int) $monHang['id']; ?>">Xóa</button>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <p class="tong-gio">Tổng cộng: <?php echo number_format($tongTien, 0, ',', '.'); ?> đ</p>
            <button class="nut-gio" style="margin: 10px 0;" type="submit">Cập nhật giỏ hàng</button>
        </form>

        <?php foreach ($cacMonHang as $monHang) { ?>
            <form id="xoa-<?php echo (int) $monHang['id']; ?>" method="POST" action="index.php?page_layout=gioHang.php" style="display: none;">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="trang_quay_lai" value="gioHang.php">
                <input type="hidden" name="action" value="xoa_khoi_gio">
                <input type="hidden" name="id_tro_choi" value="<?php echo (int) $monHang['id']; ?>">
            </form>
        <?php } ?>

        <?php
        $conHang = true;
        foreach ($cacMonHang as $monHang) {
            if ((int) $monHang['so_tai_khoan'] < 1) {
                $conHang = false;
                break;
            }
        }
        ?>
        <?php if ($conHang) { ?>
            <a class="nut-gio" href="index.php?page_layout=thanhToan.php">Tiến hành thanh toán</a>
        <?php } else { ?>
            <p class="canh-bao-gio">Vui lòng xóa trò chơi đã hết tài khoản trước khi thanh toán.</p>
        <?php } ?>
    <?php } ?>
</main>