<?php
$id = isset($_GET['id']) && ctype_digit((string) $_GET['id']) ? (int) $_GET['id'] : 0;
if ($id < 1) {
    echo "<p>Mã đơn hàng không hợp lệ.</p>";
    return;
}

$stmt = mysqli_prepare($conn, "SELECT dh.id, dh.tong_tien, dh.trang_thai, dh.phuong_thuc_tt, dh.ma_giao_dich, dh.thoi_gian, nd.ho_ten, nd.email
                               FROM don_hang dh JOIN nguoi_dung nd ON dh.id_nguoi_dung = nd.id
                               WHERE dh.id = ?");
if (!$stmt) {
    die("Không thể chuẩn bị truy vấn: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$resultDonHang = mysqli_stmt_get_result($stmt);
$donHang = mysqli_fetch_assoc($resultDonHang);
mysqli_stmt_close($stmt);

if (!$donHang) {
    echo "<p>Không tìm thấy đơn hàng.</p>";
    return;
}

$stmt = mysqli_prepare($conn, "SELECT ct.id, tc.ten_tro_choi, tk.ten_dang_nhap, ct.ngay_bat_dau, ct.ngay_het_han
                               FROM chi_tiet_don_hang ct
                               JOIN tai_khoan_game tk ON ct.id_tai_khoan_game = tk.id
                               JOIN tro_choi tc ON tk.id_tro_choi = tc.id
                               WHERE ct.id_don_hang = ?");
if (!$stmt) {
    die("Không thể chuẩn bị truy vấn: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$chiTiet = mysqli_stmt_get_result($stmt);
?>
<style>
    .chi-tiet-don { max-width: 900px; margin: 32px auto; padding: 0 24px; color: #1f2937; font-family: Arial, sans-serif; }
    .thong-tin-don { margin: 18px 0; padding: 20px; border: 1px solid #e5e7eb; border-radius: 8px; background: #fff; line-height: 1.8; }
    .chi-tiet-don table { width: 100%; border-collapse: collapse; background: #fff; }
    .chi-tiet-don th, .chi-tiet-don td { padding: 12px; border: 1px solid #e5e7eb; text-align: left; }
    .chi-tiet-don th { background: #f3f4f6; }
    .chi-tiet-don select, .chi-tiet-don button { padding: 9px; }
    .chi-tiet-don button { border: 0; border-radius: 5px; background: #2563eb; color: #fff; cursor: pointer; }
    .thong-bao { color: #166534; }
    .nut-quay-lai {
        display: inline-block;
        margin-bottom: 8px;
        padding: 8px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        background: #fff;
        color: #374151;
        font-size: 13px;
        font-weight: bold;
        text-decoration: none;
    }
    .nut-quay-lai:hover { background: #f3f4f6; color: #1f2937; }
</style>
<main class="chi-tiet-don">
    <a class="nut-quay-lai" href="index.php?page_layout=donHang.php">← Quay lại danh sách đơn hàng</a>
    <h1>Chi tiết đơn hàng #<?php echo (int) $donHang['id']; ?></h1>
    <?php if (isset($_GET['capnhat']) && $_GET['capnhat'] === 'thanh_cong') { ?><p class="thong-bao">Đã cập nhật trạng thái đơn hàng.</p><?php } ?>
    <section class="thong-tin-don">
        <strong>Khách hàng:</strong> <?php echo htmlspecialchars($donHang['ho_ten'], ENT_QUOTES, 'UTF-8'); ?><br>
        <strong>Email:</strong> <?php echo htmlspecialchars($donHang['email'], ENT_QUOTES, 'UTF-8'); ?><br>
        <strong>Tổng tiền:</strong> <?php echo number_format((float) $donHang['tong_tien'], 0, ',', '.'); ?> đ<br>
        <strong>Phương thức thanh toán:</strong> <?php echo htmlspecialchars($donHang['phuong_thuc_tt'] ?: 'Chưa có', ENT_QUOTES, 'UTF-8'); ?><br>
        <strong>Mã giao dịch:</strong> <?php echo htmlspecialchars($donHang['ma_giao_dich'] ?: 'Chưa có', ENT_QUOTES, 'UTF-8'); ?><br>
        <strong>Thời gian đặt:</strong> <?php echo htmlspecialchars($donHang['thoi_gian'], ENT_QUOTES, 'UTF-8'); ?><br>
        <form method="POST" action="index.php?page_layout=capNhatDonHang.php&id=<?php echo (int) $donHang['id']; ?>">
            <label for="trang_thai">Trạng thái đơn hàng:</label>
            <select id="trang_thai" name="trang_thai">
                <option value="cho_thanh_toan" <?php if ($donHang['trang_thai'] === 'cho_thanh_toan') echo 'selected'; ?>>Chờ thanh toán</option>
                <option value="da_thanh_toan" <?php if ($donHang['trang_thai'] === 'da_thanh_toan') echo 'selected'; ?>>Đã thanh toán</option>
                <option value="da_huy" <?php if ($donHang['trang_thai'] === 'da_huy') echo 'selected'; ?>>Đã hủy</option>
            </select>
            <button type="submit">Cập nhật trạng thái</button>
        </form>
    </section>
    <h2>Tài khoản game trong đơn hàng</h2>
    <table>
        <tr><th>Trò chơi</th><th>Tên đăng nhập</th><th>Bắt đầu thuê</th><th>Hết hạn</th></tr>
        <?php while ($dong = mysqli_fetch_assoc($chiTiet)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($dong['ten_tro_choi'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($dong['ten_dang_nhap'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($dong['ngay_bat_dau'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($dong['ngay_het_han'], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
        <?php } ?>
    </table>
</main>
<?php mysqli_stmt_close($stmt); ?>
