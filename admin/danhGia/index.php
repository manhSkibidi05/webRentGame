<?php
$sql = "SELECT dg.id, dg.so_sao, dg.binh_luan, dg.thoi_gian,
               nd.ho_ten, nd.email, tc.ten_tro_choi
        FROM danh_gia dg
        JOIN nguoi_dung nd ON nd.id = dg.id_nguoi_dung
        JOIN tro_choi tc ON tc.id = dg.id_tro_choi
        ORDER BY dg.thoi_gian DESC, dg.id DESC";
$result = $conn->query($sql);
if (!$result) {
    die("Không thể tải danh sách đánh giá: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}
$thongBaoAdmin = $_SESSION['thong_bao_admin'] ?? '';
unset($_SESSION['thong_bao_admin']);
?>
<style>
    .quan-ly-danh-gia { max-width: 1200px; margin: 32px auto; padding: 0 24px; color: #1f2937; font-family: Arial, sans-serif; }
    .bang-danh-gia { overflow-x: auto; }
    .bang-danh-gia table { width: 100%; border-collapse: collapse; background: #fff; }
    .bang-danh-gia th, .bang-danh-gia td { padding: 12px; border-bottom: 1px solid #e5e7eb; text-align: left; vertical-align: top; }
    .bang-danh-gia th { background: #f3f4f6; }
    .noi-dung-danh-gia { min-width: 240px; max-width: 480px; white-space: pre-wrap; overflow-wrap: anywhere; }
    .nut-xoa-danh-gia { padding: 8px 11px; border: 0; border-radius: 5px; background: #dc2626; color: #fff; font: inherit; cursor: pointer; }
    .thong-bao-danh-gia { padding: 12px; border: 1px solid #86efac; background: #f0fdf4; color: #166534; }
    @media (max-width: 700px) { .quan-ly-danh-gia { padding: 0 12px; } }
</style>

<main class="quan-ly-danh-gia">
    <h1>Quản lý đánh giá</h1>
    <p>Danh sách đánh giá do khách hàng gửi cho các trò chơi.</p>
    <?php if ($thongBaoAdmin !== '') { ?>
        <p class="thong-bao-danh-gia"><?php echo htmlspecialchars($thongBaoAdmin, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php } ?>
    <?php if ($result->num_rows === 0) { ?>
        <p>Chưa có đánh giá nào.</p>
    <?php } else { ?>
        <div class="bang-danh-gia">
            <table>
                <thead>
                    <tr>
                        <th>Trò chơi</th>
                        <th>Khách hàng</th>
                        <th>Đánh giá</th>
                        <th>Nội dung</th>
                        <th>Thời gian</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($danhGia = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($danhGia['ten_tro_choi'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <?php echo htmlspecialchars($danhGia['ho_ten'], ENT_QUOTES, 'UTF-8'); ?><br>
                                <small><?php echo htmlspecialchars($danhGia['email'], ENT_QUOTES, 'UTF-8'); ?></small>
                            </td>
                            <td><?php echo (int) $danhGia['so_sao']; ?>/5 sao</td>
                            <td class="noi-dung-danh-gia"><?php echo htmlspecialchars($danhGia['binh_luan'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($danhGia['thoi_gian'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <form method="POST" action="index.php?page_layout=xoaDanhGia.php">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_admin_token'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <input type="hidden" name="id_danh_gia" value="<?php echo (int) $danhGia['id']; ?>">
                                    <button class="nut-xoa-danh-gia" type="submit" onclick="return confirm('Bạn có chắc muốn xóa đánh giá này?')">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</main>
