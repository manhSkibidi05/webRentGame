<?php
$idInput = $_POST['id_danh_gia'] ?? '';
$idDanhGia = is_scalar($idInput) && ctype_digit((string) $idInput)
    ? (int) $idInput
    : 0;
$tokenHopLe = isset($_POST['csrf_token'], $_SESSION['csrf_admin_token'])
    && is_string($_POST['csrf_token'])
    && hash_equals($_SESSION['csrf_admin_token'], $_POST['csrf_token']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $idDanhGia < 1 || !$tokenHopLe) {
    $_SESSION['thong_bao_admin'] = 'Yêu cầu xóa đánh giá không hợp lệ.';
    header("Location: index.php?page_layout=danhGia.php");
    exit();
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $stmt = $conn->prepare("DELETE FROM danh_gia WHERE id = ?");
    $stmt->bind_param("i", $idDanhGia);
    $stmt->execute();
    $daXoa = $stmt->affected_rows === 1;
    $stmt->close();

    $_SESSION['thong_bao_admin'] = $daXoa
        ? 'Đã xóa đánh giá.'
        : 'Không tìm thấy đánh giá cần xóa.';
} catch (mysqli_sql_exception $loi) {
    error_log('Lỗi xóa đánh giá: ' . $loi->getMessage());
    $_SESSION['thong_bao_admin'] = 'Không thể xóa đánh giá lúc này. Vui lòng thử lại sau.';
}

header("Location: index.php?page_layout=danhGia.php");
exit();
?>
