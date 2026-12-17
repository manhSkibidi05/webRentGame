<?php
$id = isset($_GET['id']) && ctype_digit((string) $_GET['id']) ? (int) $_GET['id'] : 0;
if ($id < 1) {
    header("Location: index.php?page_layout=taiKhoanGame.php&thongbao=xoa_that_bai");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT COUNT(*) FROM chi_tiet_don_hang WHERE id_tai_khoan_game = ?");
if (!$stmt) {
    die("Không thể chuẩn bị truy vấn: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $soDonHang);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if ($soDonHang > 0) {
    header("Location: index.php?page_layout=taiKhoanGame.php&thongbao=dang_duoc_thue");
    exit;
}

$stmt = mysqli_prepare($conn, "DELETE FROM tai_khoan_game WHERE id = ?");
if (!$stmt) {
    die("Không thể chuẩn bị truy vấn: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}
mysqli_stmt_bind_param($stmt, "i", $id);
$xoaThanhCong = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0;
mysqli_stmt_close($stmt);

header("Location: index.php?page_layout=taiKhoanGame.php&thongbao=" . ($xoaThanhCong ? "da_xoa" : "xoa_that_bai"));
exit;
?>
