<?php
$sql = "SELECT dh.id, dh.tong_tien, dh.trang_thai, dh.phuong_thuc_tt, dh.thoi_gian,
               nd.ho_ten, nd.email
        FROM don_hang dh
        JOIN nguoi_dung nd ON dh.id_nguoi_dung = nd.id
        ORDER BY dh.thoi_gian DESC, dh.id DESC";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Không thể tải danh sách đơn hàng: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}
$tenTrangThai = [
    'cho_thanh_toan' => 'Chờ thanh toán',
    'da_thanh_toan' => 'Đã thanh toán',
    'da_huy' => 'Đã hủy'
];
?>
<style>
    .quan-ly-don-hang { max-width: 1200px; margin: 32px auto; padding: 0 24px; color: #1f2937; font-family: Arial, sans-serif; }
    .quan-ly-don-hang h1 { font-size: 26px; }
    .bang-don-hang { overflow-x: auto; }
    .bang-don-hang table { width: 100%; border-collapse: collapse; background: #fff; }
    .bang-don-hang th, .bang-don-hang td { padding: 12px; border-bottom: 1px solid #e5e7eb; text-align: left; }
    .bang-don-hang th { background: #f3f4f6; }
    .nut-xem { display: inline-block; padding: 7px 10px; border-radius: 5px; background: #2563eb; color: #fff; text-decoration: none; }
</style>
<main class="quan-ly-don-hang">
    <h1>Quản lý đơn hàng</h1>
    <p>Chọn một đơn hàng để xem chi tiết và cập nhật trạng thái thanh toán.</p>
    <div class="bang-don-hang">
        <table>
            <tr>
                <th>Mã đơn</th>
                <th>Khách hàng</th>
                <th>Email</th>
                <th>Tổng tiền</th>
                <th>Thanh toán</th>
                <th>Trạng thái</th>
                <th>Thời gian</th>
                <th>Thao tác</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td>#<?php echo (int) $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['ho_ten'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo number_format((float) $row['tong_tien'], 0, ',', '.'); ?> đ</td>
                    <td><?php echo htmlspecialchars($row['phuong_thuc_tt'] ?: 'Chưa có', ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($tenTrangThai[$row['trang_thai']], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row['thoi_gian'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><a class="nut-xem" href="index.php?page_layout=chiTietDonHang.php&id=<?php echo (int) $row['id']; ?>">Chi tiết</a></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</main>
