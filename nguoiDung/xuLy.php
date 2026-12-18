<?php
function duongDanAnhTroChoi($duongDan)
{
    $duongDan = trim((string) $duongDan);
    if ($duongDan === '') {
        return '';
    }

    if (preg_match('/^https?:\/\//i', $duongDan)) {
        return $duongDan;
    }

    $tenTep = basename(str_replace('\\', '/', $duongDan));
    if ($tenTep === '' || $tenTep === '.' || $tenTep === '..') {
        return '';
    }

    return '../admin/troChoi/images/' . rawurlencode($tenTep);
}

if (!isset($_SESSION['id'])) {
    $stmt = $conn->prepare("SELECT id FROM nguoi_dung WHERE user_name = ?");
    $stmt->bind_param("s", $_SESSION['username']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user) {
        session_destroy();
        header("Location: ../auth/dangNhap.php");
        exit();
    }

    $_SESSION['id'] = (int) $user['id'];
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];
$thongBaoNguoiDung = $_SESSION['thong_bao_nguoi_dung'] ?? '';
unset($_SESSION['thong_bao_nguoi_dung']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $trangQuayLai = $_POST['trang_quay_lai'] ?? 'gioHang.php';
    $trangHopLe = ['troChoi.php', 'gioHang.php', 'thanhToan.php', 'donHang.php', 'chiTietDonHang.php'];
    if (!in_array($trangQuayLai, $trangHopLe, true)) {
        $trangQuayLai = 'gioHang.php';
    }

    if (!isset($_POST['csrf_token']) || !hash_equals($csrfToken, $_POST['csrf_token'])) {
        $_SESSION['thong_bao_nguoi_dung'] = 'Yêu cầu không hợp lệ. Vui lòng thử lại.';
        header("Location: index.php?page_layout=" . urlencode($trangQuayLai));
        exit();
    }

    $action = $_POST['action'] ?? '';
    $gioHang = $_SESSION['gio_hang'] ?? [];
    $thongBao = '';
    $trangChuyenDen = $trangQuayLai;

    if ($action === 'them_vao_gio') {
        $idTroChoi = isset($_POST['id_tro_choi']) ? (int) $_POST['id_tro_choi'] : 0;
        $soNgay = isset($_POST['so_ngay']) ? (int) $_POST['so_ngay'] : 1;

        if ($idTroChoi < 1 || $soNgay < 1 || $soNgay > 30) {
            $thongBao = 'Trò chơi hoặc số ngày thuê không hợp lệ.';
        } else {
            $stmt = $conn->prepare(
                "SELECT COUNT(*) AS so_luong
                 FROM tai_khoan_game
                 WHERE id_tro_choi = ? AND trang_thai = 'dang_hoat_dong'"
            );
            $stmt->bind_param("i", $idTroChoi);
            $stmt->execute();
            $coSan = (int) $stmt->get_result()->fetch_assoc()['so_luong'];
            $stmt->close();

            if ($coSan < 1) {
                $thongBao = 'Trò chơi hiện không có tài khoản sẵn sàng cho thuê.';
            } else {
                $gioHang[$idTroChoi] = $soNgay;
                $_SESSION['gio_hang'] = $gioHang;
                $thongBao = 'Đã thêm trò chơi vào giỏ hàng.';
            }
        }
        $trangChuyenDen = 'troChoi.php';
    } elseif ($action === 'cap_nhat_gio') {
        $soNgayMoi = $_POST['so_ngay'] ?? [];
        foreach ($gioHang as $idTroChoi => $soNgayCu) {
            if (isset($soNgayMoi[$idTroChoi])) {
                $soNgay = (int) $soNgayMoi[$idTroChoi];
                if ($soNgay >= 1 && $soNgay <= 30) {
                    $gioHang[$idTroChoi] = $soNgay;
                }
            }
        }
        $_SESSION['gio_hang'] = $gioHang;
        $thongBao = 'Đã cập nhật giỏ hàng.';
        $trangChuyenDen = 'gioHang.php';
    } elseif ($action === 'xoa_khoi_gio') {
        $idTroChoi = isset($_POST['id_tro_choi']) ? (int) $_POST['id_tro_choi'] : 0;
        unset($gioHang[$idTroChoi]);
        $_SESSION['gio_hang'] = $gioHang;
        $thongBao = 'Đã xóa trò chơi khỏi giỏ hàng.';
        $trangChuyenDen = 'gioHang.php';
    } elseif ($action === 'tao_don') {
        $trangChuyenDen = 'thanhToan.php';
        if (empty($gioHang)) {
            $thongBao = 'Giỏ hàng đang trống.';
        } else {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $conn->begin_transaction();

            try {
                ksort($gioHang);
                $cacTaiKhoanDat = [];
                $tongTienXuat = 0;

                foreach ($gioHang as $idTroChoi => $soNgay) {
                    $idTroChoi = (int) $idTroChoi;
                    $soNgay = (int) $soNgay;
                    if ($idTroChoi < 1 || $soNgay < 1 || $soNgay > 30) {
                        throw new DomainException('Giỏ hàng có thông tin không hợp lệ.');
                    }

                    $stmt = $conn->prepare("SELECT gia_thue_ngay FROM tro_choi WHERE id = ?");
                    $stmt->bind_param("i", $idTroChoi);
                    $stmt->execute();
                    $troChoi = $stmt->get_result()->fetch_assoc();
                    $stmt->close();

                    if (!$troChoi) {
                        throw new DomainException('Có trò chơi không còn tồn tại. Vui lòng cập nhật lại giỏ hàng.');
                    }

                    $stmt = $conn->prepare(
                        "SELECT id
                         FROM tai_khoan_game
                         WHERE id_tro_choi = ? AND trang_thai = 'dang_hoat_dong'
                         ORDER BY id
                         LIMIT 1
                         FOR UPDATE"
                    );
                    $stmt->bind_param("i", $idTroChoi);
                    $stmt->execute();
                    $taiKhoan = $stmt->get_result()->fetch_assoc();
                    $stmt->close();

                    if (!$taiKhoan) {
                        throw new DomainException('Một trò chơi trong giỏ vừa hết tài khoản sẵn sàng. Vui lòng quay lại giỏ hàng.');
                    }

                    $cacTaiKhoanDat[] = [
                        'id_tro_choi' => $idTroChoi,
                        'id_tai_khoan' => (int) $taiKhoan['id'],
                        'so_ngay' => $soNgay
                    ];
                    $tongTienXuat += (int) round((float) $troChoi['gia_thue_ngay'] * $soNgay * 100);
                }

                $tongTien = $tongTienXuat / 100;
                $idNguoiDung = (int) $_SESSION['id'];
                $phuongThuc = 'chuyen_khoan';
                $stmt = $conn->prepare(
                    "INSERT INTO don_hang (id_nguoi_dung, tong_tien, trang_thai, phuong_thuc_tt)
                     VALUES (?, ?, 'cho_thanh_toan', ?)"
                );
                $stmt->bind_param("ids", $idNguoiDung, $tongTien, $phuongThuc);
                $stmt->execute();
                $idDonHang = (int) $conn->insert_id;
                $stmt->close();

                $stmtCapNhatTaiKhoan = $conn->prepare(
                    "UPDATE tai_khoan_game
                     SET trang_thai = 'dang_thue'
                     WHERE id = ? AND trang_thai = 'dang_hoat_dong'"
                );

                foreach ($cacTaiKhoanDat as $dong) {
                    $idTaiKhoan = $dong['id_tai_khoan'];
                    $soNgay = (int) $dong['so_ngay'];

                    $stmtCapNhatTaiKhoan->bind_param("i", $idTaiKhoan);
                    $stmtCapNhatTaiKhoan->execute();
                    if ($stmtCapNhatTaiKhoan->affected_rows !== 1) {
                        throw new DomainException('Tài khoản game vừa được đặt bởi khách khác. Vui lòng thử lại.');
                    }

                    $stmtChiTiet = $conn->prepare(
                        "INSERT INTO chi_tiet_don_hang
                         (id_don_hang, id_tai_khoan_game, ngay_bat_dau, ngay_het_han)
                         VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL " . $soNgay . " DAY))"
                    );
                    $stmtChiTiet->bind_param("ii", $idDonHang, $idTaiKhoan);
                    $stmtChiTiet->execute();
                    $stmtChiTiet->close();
                }

                $stmtCapNhatTaiKhoan->close();
                $conn->commit();

                unset($_SESSION['gio_hang']);
                $_SESSION['thong_bao_nguoi_dung'] = 'Đã tạo đơn hàng. Đơn đang chờ admin xác nhận thanh toán.';
                header("Location: index.php?page_layout=chiTietDonHang.php&id=" . $idDonHang);
                exit();
            } catch (DomainException $loi) {
                $conn->rollback();
                $thongBao = $loi->getMessage();
            } catch (mysqli_sql_exception $loi) {
                $conn->rollback();
                error_log('Lỗi tạo đơn hàng: ' . $loi->getMessage());
                $thongBao = 'Không thể tạo đơn hàng lúc này. Vui lòng thử lại sau.';
            }
        }
    } elseif ($action === 'huy_don') {
        $idDonHang = isset($_POST['id_don_hang']) ? (int) $_POST['id_don_hang'] : 0;
        if ($idDonHang < 1) {
            $thongBao = 'Mã đơn hàng không hợp lệ.';
        } else {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $conn->begin_transaction();

            try {
                $idNguoiDung = (int) $_SESSION['id'];
                $stmt = $conn->prepare(
                    "UPDATE don_hang
                     SET trang_thai = 'da_huy'
                     WHERE id = ? AND id_nguoi_dung = ? AND trang_thai = 'cho_thanh_toan'"
                );
                $stmt->bind_param("ii", $idDonHang, $idNguoiDung);
                $stmt->execute();
                $donHangDaHuy = $stmt->affected_rows === 1;
                $stmt->close();

                if (!$donHangDaHuy) {
                    throw new DomainException('Chỉ có thể hủy đơn hàng đang chờ thanh toán của bạn.');
                }

                $stmt = $conn->prepare(
                    "UPDATE tai_khoan_game tk
                     JOIN chi_tiet_don_hang ct ON ct.id_tai_khoan_game = tk.id
                     SET tk.trang_thai = 'dang_hoat_dong'
                     WHERE ct.id_don_hang = ? AND tk.trang_thai = 'dang_thue'"
                );
                $stmt->bind_param("i", $idDonHang);
                $stmt->execute();
                $stmt->close();
                $conn->commit();

                $thongBao = 'Đã hủy đơn hàng và trả tài khoản game về kho.';
            } catch (DomainException $loi) {
                $conn->rollback();
                $thongBao = $loi->getMessage();
            } catch (mysqli_sql_exception $loi) {
                $conn->rollback();
                error_log('Lỗi hủy đơn hàng: ' . $loi->getMessage());
                $thongBao = 'Không thể hủy đơn hàng lúc này. Vui lòng thử lại sau.';
            }
        }
        $trangChuyenDen = 'donHang.php';
    } else {
        $thongBao = 'Thao tác không hợp lệ.';
    }

    $_SESSION['thong_bao_nguoi_dung'] = $thongBao;
    header("Location: index.php?page_layout=" . urlencode($trangChuyenDen));
    exit();
}
?>
