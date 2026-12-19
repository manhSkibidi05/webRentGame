<?php
$idDonHang = isset($_GET['id']) && ctype_digit((string) $_GET['id']) ? (int) $_GET['id'] : 0;
$idNguoiDung = (int) $_SESSION['id'];
$stmt = $conn->prepare(
    "SELECT id, tong_tien, trang_thai, phuong_thuc_tt, ma_giao_dich, thoi_gian
     FROM don_hang
     WHERE id = ? AND id_nguoi_dung = ?"
);
$stmt->bind_param("ii", $idDonHang, $idNguoiDung);
$stmt->execute();
$donHang = $stmt->get_result()->fetch_assoc();
$stmt->close();

$tenTrangThai = [
    'cho_thanh_toan' => 'Chờ thanh toán',
    'da_thanh_toan' => 'Đã thanh toán',
    'da_huy' => 'Đã hủy'
];
$tenPhuongThuc = [
    'momo' => 'MoMo',
    'vnpay' => 'VNPay',
    'chuyen_khoan' => 'Chuyển khoản'
];
?>
<style>
    .chi-tiet-don-nguoi-dung { max-width: 950px; margin: 32px auto; padding: 24px; border: 2px solid #2ec4b6; background: #10172a; color: #f1faee; box-shadow: 5px 5px 0 #070b16; }
    .chi-tiet-don-nguoi-dung h1, .chi-tiet-don-nguoi-dung h2 { color: #ffd166; }
    .thong-tin-don-nguoi-dung { margin: 18px 0; padding: 16px; border: 1px solid #30363d; background: #0b1020; line-height: 1.9; }
    .bang-chi-tiet-don { width: 100%; border-collapse: collapse; }
    .bang-chi-tiet-don th, .bang-chi-tiet-don td { padding: 12px; border-bottom: 1px solid #30363d; text-align: left; }
    .bang-chi-tiet-don th { color: #2ec4b6; }
    .thong-tin-dang-nhap { color: #ffd166; overflow-wrap: anywhere; }
    .nut-quay-lai-don { display: inline-block; margin-bottom: 8px; padding: 8px 11px; border: 2px solid #2ec4b6; color: #2ec4b6; text-decoration: none; font-weight: bold; }
    .nut-quay-lai-don:hover { background: #1b7a6e; color: #fff; }
    @media (max-width: 700px) {
        .chi-tiet-don-nguoi-dung { margin: 20px 12px; padding: 14px; overflow-x: auto; }
        .bang-chi-tiet-don { min-width: 620px; }
    }
</style>

<main class="chi-tiet-don-nguoi-dung">
    <a class="nut-quay-lai-don" href="index.php?page_layout=donHang.php">← Quay lại đơn hàng</a>
    <?php if (!$donHang) { ?>
        <h1>Không tìm thấy đơn hàng</h1>
        <p>Đơn hàng không tồn tại hoặc không thuộc tài khoản của bạn.</p>
    <?php } else { ?>
        <h1>Chi tiết đơn hàng #<?php echo (int) $donHang['id']; ?></h1>
        <section class="thong-tin-don-nguoi-dung">
            <strong>Ngày tạo:</strong> <?php echo htmlspecialchars($donHang['thoi_gian'], ENT_QUOTES, 'UTF-8'); ?><br>
            <strong>Trạng thái:</strong> <?php echo htmlspecialchars($tenTrangThai[$donHang['trang_thai']] ?? $donHang['trang_thai'], ENT_QUOTES, 'UTF-8'); ?><br>
            <strong>Phương thức thanh toán:</strong> <?php echo htmlspecialchars($tenPhuongThuc[$donHang['phuong_thuc_tt']] ?? 'Chưa chọn', ENT_QUOTES, 'UTF-8'); ?><br>
            <strong>Mã giao dịch:</strong> <?php echo htmlspecialchars($donHang['ma_giao_dich'] ?: 'Chưa có', ENT_QUOTES, 'UTF-8'); ?><br>
            <strong>Tổng tiền:</strong> <?php echo number_format((float) $donHang['tong_tien'], 0, ',', '.'); ?> đ
        </section>

        <?php
        $stmt = $conn->prepare(
            "SELECT tc.ten_tro_choi, tk.ten_dang_nhap, tk.mat_khau, ct.ngay_bat_dau, ct.ngay_het_han
             FROM chi_tiet_don_hang ct
             JOIN tai_khoan_game tk ON tk.id = ct.id_tai_khoan_game
             JOIN tro_choi tc ON tc.id = tk.id_tro_choi
             WHERE ct.id_don_hang = ?
             ORDER BY ct.id"
        );
        $stmt->bind_param("i", $idDonHang);
        $stmt->execute();
        $chiTiet = $stmt->get_result();
        ?>
        <h2>Trò chơi đã đặt</h2>
        <div style="overflow-x: auto;">
            <table class="bang-chi-tiet-don">
                <thead>
                    <tr><th>Trò chơi</th><th>Thời gian thuê</th><th>Thông tin tài khoản</th></tr>
                </thead>
                <tbody>
                    <?php while ($dong = $chiTiet->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($dong['ten_tro_choi'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <?php echo htmlspecialchars($dong['ngay_bat_dau'], ENT_QUOTES, 'UTF-8'); ?><br>
                                đến <?php echo htmlspecialchars($dong['ngay_het_han'], ENT_QUOTES, 'UTF-8'); ?>
                            </td>
                            <td>
                                <?php if ($donHang['trang_thai'] === 'da_thanh_toan') { ?>
                                    <span class="thong-tin-dang-nhap">
                                        Tên đăng nhập: <?php echo htmlspecialchars($dong['ten_dang_nhap'], ENT_QUOTES, 'UTF-8'); ?><br>
                                        Mật khẩu: <?php echo htmlspecialchars($dong['mat_khau'], ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                <?php } elseif ($donHang['trang_thai'] === 'cho_thanh_toan') { ?>
                                    Hiển thị sau khi admin xác nhận thanh toán
                                <?php } else { ?>
                                    Đơn hàng đã hủy
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php $stmt->close(); ?>
    <?php } ?>
</main>