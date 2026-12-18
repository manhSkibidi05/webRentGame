<?php
$id = isset($_GET['id']) && ctype_digit((string) $_GET['id']) ? (int) $_GET['id'] : 0;
$trangThaiMoi = $_POST['trang_thai'] ?? '';
$trangThaiHopLe = ['cho_thanh_toan', 'da_thanh_toan', 'da_huy'];

if ($id < 1 || $_SERVER['REQUEST_METHOD'] !== 'POST' || !in_array($trangThaiMoi, $trangThaiHopLe, true)) {
    echo "<p>Thông tin cập nhật đơn hàng không hợp lệ.</p>";
    return;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn->begin_transaction();

try {
    $stmt = $conn->prepare("SELECT trang_thai FROM don_hang WHERE id = ? FOR UPDATE");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $donHang = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$donHang) {
        throw new DomainException('Không tìm thấy đơn hàng.');
    }

    if ($donHang['trang_thai'] !== 'cho_thanh_toan' && $donHang['trang_thai'] !== $trangThaiMoi) {
        throw new DomainException('Chỉ có thể cập nhật đơn hàng đang chờ thanh toán.');
    }

    if ($donHang['trang_thai'] === 'cho_thanh_toan' && $trangThaiMoi === 'da_thanh_toan') {
        $stmtChiTiet = $conn->prepare(
            "SELECT id, ngay_bat_dau, ngay_het_han
             FROM chi_tiet_don_hang
             WHERE id_don_hang = ?"
        );
        $stmtChiTiet->bind_param("i", $id);
        $stmtChiTiet->execute();
        $chiTiet = $stmtChiTiet->get_result();

        if ($chiTiet->num_rows === 0) {
            $stmtChiTiet->close();
            throw new DomainException('Đơn hàng chưa có trò chơi nào.');
        }

        while ($dong = $chiTiet->fetch_assoc()) {
            $ngayCu = new DateTimeImmutable($dong['ngay_bat_dau']);
            $ngayHetHanCu = new DateTimeImmutable($dong['ngay_het_han']);
            $soNgay = max(1, (int) $ngayCu->diff($ngayHetHanCu)->days);
            $idChiTiet = (int) $dong['id'];
            $stmtCapNhatChiTiet = $conn->prepare(
                "UPDATE chi_tiet_don_hang
                 SET ngay_bat_dau = NOW(), ngay_het_han = DATE_ADD(NOW(), INTERVAL " . $soNgay . " DAY)
                 WHERE id = ?"
            );
            $stmtCapNhatChiTiet->bind_param("i", $idChiTiet);
            $stmtCapNhatChiTiet->execute();
            $stmtCapNhatChiTiet->close();
        }
        $stmtChiTiet->close();
    }

    $stmt = $conn->prepare("UPDATE don_hang SET trang_thai = ? WHERE id = ?");
    $stmt->bind_param("si", $trangThaiMoi, $id);
    $stmt->execute();
    $stmt->close();

    if ($donHang['trang_thai'] === 'cho_thanh_toan' && $trangThaiMoi === 'da_huy') {
        $stmt = $conn->prepare(
            "UPDATE tai_khoan_game tk
             JOIN chi_tiet_don_hang ct ON ct.id_tai_khoan_game = tk.id
             SET tk.trang_thai = 'dang_hoat_dong'
             WHERE ct.id_don_hang = ? AND tk.trang_thai = 'dang_thue'"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    $conn->commit();
} catch (DomainException $loi) {
    $conn->rollback();
    die(htmlspecialchars($loi->getMessage(), ENT_QUOTES, 'UTF-8'));
} catch (mysqli_sql_exception $loi) {
    $conn->rollback();
    error_log('Lỗi cập nhật đơn hàng: ' . $loi->getMessage());
    die("Cập nhật trạng thái đơn hàng thất bại.");
}

header("Location: index.php?page_layout=chiTietDonHang.php&id=" . $id . "&capnhat=thanh_cong");
exit;
?>
