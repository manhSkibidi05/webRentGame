<?php
$sql = "SELECT tk.id, tk.ten_dang_nhap, tk.trang_thai, tc.ten_tro_choi
        FROM tai_khoan_game tk
        JOIN tro_choi tc ON tk.id_tro_choi = tc.id
        ORDER BY tk.id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Không thể tải danh sách tài khoản game: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}

$tenTrangThai = [
    'dang_hoat_dong' => 'Đang hoạt động',
    'dang_thue' => 'Đang thuê',
    'bao_tri' => 'Bảo trì'
];

$thongBao = "";
if (isset($_GET['thongbao'])) {
    if ($_GET['thongbao'] === 'da_xoa') {
        $thongBao = "Đã xóa tài khoản game.";
    } elseif ($_GET['thongbao'] === 'dang_duoc_thue') {
        $thongBao = "Không thể xóa tài khoản game đã được sử dụng trong đơn hàng.";
    } elseif ($_GET['thongbao'] === 'xoa_that_bai') {
        $thongBao = "Xóa tài khoản game thất bại.";
    }
}
?>
<style>
    .quan-ly {
        max-width: 1200px;
        margin: 32px auto;
        padding: 0 24px;
        color: #1f2937;
        font-family: Arial, sans-serif;
    }
    .quan-ly h1 { margin-bottom: 20px; font-size: 26px; }
    .nut-them, .nut-sua, .nut-xoa {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 6px;
        text-decoration: none;
    }
    .nut-them { margin-bottom: 16px; background: #2563eb; color: #fff; }
    .nut-sua { background: #e5e7eb; color: #1f2937; }
    .nut-xoa { background: #fee2e2; color: #991b1b; }
    .thong-bao { padding: 12px; margin-bottom: 16px; border-radius: 6px; background: #eff6ff; }
    .bang { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; background: #fff; }
    th, td { padding: 12px; border-bottom: 1px solid #e5e7eb; text-align: left; }
    th { background: #f3f4f6; }
</style>

<main class="quan-ly">
    <h1>Quản lý tài khoản game</h1>
    <a class="nut-them" href="index.php?page_layout=themTaiKhoanGame.php">Thêm tài khoản game</a>

    <?php if ($thongBao !== "") { ?>
        <p class="thong-bao"><?php echo htmlspecialchars($thongBao, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php } ?>

    <div class="bang">
        <table>
            <tr>
                <th>ID</th>
                <th>Trò chơi</th>
                <th>Tên đăng nhập</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo (int) $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['ten_tro_choi'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row['ten_dang_nhap'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($tenTrangThai[$row['trang_thai']], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <a class="nut-sua" href="index.php?page_layout=capNhatTaiKhoanGame.php&id=<?php echo (int) $row['id']; ?>">Sửa</a>
                        <a class="nut-xoa" href="index.php?page_layout=xoaTaiKhoanGame.php&id=<?php echo (int) $row['id']; ?>"
                           onclick="return confirm('Bạn có chắc muốn xóa tài khoản game này?')">Xóa</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</main>
