<?php
$idNguoiDung = (int) $_SESSION['id'];
$stmt = $conn->prepare(
    "SELECT id, tong_tien, trang_thai, phuong_thuc_tt, thoi_gian
     FROM don_hang
     WHERE id_nguoi_dung = ?
     ORDER BY thoi_gian DESC, id DESC"
);
$stmt->bind_param("i", $idNguoiDung);
$stmt->execute();
$donHangs = $stmt->get_result();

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
    .khung-don-hang { max-width: 1100px; margin: 32px auto; padding: 24px; border: 2px solid #2ec4b6; background: #10172a; color: #f1faee; box-shadow: 5px 5px 0 #070b16; }
    .khung-don-hang h1 { margin-top: 0; color: #ffd166; }
    .bang-don-hang { width: 100%; border-collapse: collapse; }
    .bang-don-hang th, .bang-don-hang td { padding: 12px; border-bottom: 1px solid #30363d; text-align: left; }
    .bang-don-hang th { color: #2ec4b6; }
    .nut-xem-don { display: inline-block; padding: 8px 11px; border: 2px solid #2ec4b6; background: #1b7a6e; color: #fff; font-weight: bold; text-decoration: none; }
    .nut-xem-don:hover { background: #176b60; }
    .nut-huy-don { padding: 8px 10px; border: 2px solid #e63946; background: #8c2431; color: #fff; font: inherit; cursor: pointer; }
    .nut-huy-don:hover { background: #a52c3b; }
    @media (max-width: 700px) {
        .khung-don-hang { margin: 20px 12px; padding: 14px; overflow-x: auto; }
        .bang-don-hang { min-width: 720px; }
    }
</style>

<main class="khung-don-hang">
    <h1>Đơn hàng của tôi</h1>
    <?php if ($donHangs->num_rows === 0) { ?>
        <p>Bạn chưa có đơn hàng nào.</p>
        <a class="nut-xem-don" href="index.php?page_layout=troChoi.php">Chọn trò chơi</a>
    <?php } else { ?>
        <div style="overflow-x: auto;">
            <table class="bang-don-hang">
                <thead>
                    <tr><th>Mã đơn</th><th>Ngày tạo</th><th>Trạng thái</th><th>Thanh toán</th><th>Tổng tiền</th><th>Thao tác</th></tr>
                </thead>
                <tbody>
                    <?php while ($donHang = $donHangs->fetch_assoc()) { ?>
                        <tr>
                            <td>#<?php echo (int) $donHang['id']; ?></td>
                            <td><?php echo htmlspecialchars($donHang['thoi_gian'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($tenTrangThai[$donHang['trang_thai']] ?? $donHang['trang_thai'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($tenPhuongThuc[$donHang['phuong_thuc_tt']] ?? 'Chưa chọn', ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo number_format((float) $donHang['tong_tien'], 0, ',', '.'); ?> đ</td>
                            <td>
                                <a class="nut-xem-don" href="index.php?page_layout=chiTietDonHang.php&id=<?php echo (int) $donHang['id']; ?>">Chi tiết</a>
                                <?php if ($donHang['trang_thai'] === 'cho_thanh_toan') { ?>
                                    <form method="POST" action="index.php?page_layout=donHang.php" style="display: inline;">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
                                        <input type="hidden" name="trang_quay_lai" value="donHang.php">
                                        <input type="hidden" name="action" value="huy_don">
                                        <input type="hidden" name="id_don_hang" value="<?php echo (int) $donHang['id']; ?>">
                                        <button class="nut-huy-don" type="submit" onclick="return confirm('Bạn có chắc muốn hủy đơn hàng này?')">Hủy</button>
                                    </form>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</main>
<?php $stmt->close(); ?>