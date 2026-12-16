<?php
$id = isset($_GET['id']) && ctype_digit((string) $_GET['id']) ? (int) $_GET['id'] : 0;
$trangThai = isset($_POST['trang_thai']) ? $_POST['trang_thai'] : "";
$trangThaiHopLe = ['cho_thanh_toan', 'da_thanh_toan', 'da_huy'];

if ($id < 1 || $_SERVER['REQUEST_METHOD'] !== 'POST' || !in_array($trangThai, $trangThaiHopLe, true)) {
    echo "<p>Thông tin cập nhật đơn hàng không hợp lệ.</p>";
    return;
}

$stmt = mysqli_prepare($conn, "UPDATE don_hang SET trang_thai = ? WHERE id = ?");
if (!$stmt) {
    die("Không thể chuẩn bị truy vấn: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}
mysqli_stmt_bind_param($stmt, "si", $trangThai, $id);
$thanhCong = mysqli_stmt_execute($stmt);
$loi = mysqli_stmt_error($stmt);
mysqli_stmt_close($stmt);

if (!$thanhCong) {
    die("Cập nhật trạng thái đơn hàng thất bại: " . htmlspecialchars($loi, ENT_QUOTES, 'UTF-8'));
}

header("Location: index.php?page_layout=chiTietDonHang.php&id=" . $id . "&capnhat=thanh_cong");
exit;
?>
