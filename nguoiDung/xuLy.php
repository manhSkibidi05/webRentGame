<?php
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
    $action = $_POST['action'] ?? '';
    $trangQuayLai = $_POST['trang_quay_lai'] ?? 'gioHang.php';
    $trangHopLe = ['troChoi.php', 'chiTietTroChoi.php', 'gioHang.php', 'thanhToan.php', 'donHang.php', 'chiTietDonHang.php', 'taiKhoan.php', 'capNhatTaiKhoan.php'];
    if (!in_array($trangQuayLai, $trangHopLe, true)) {
        $trangQuayLai = 'gioHang.php';
    }

    if (!isset($_POST['csrf_token']) || !is_string($_POST['csrf_token']) || !hash_equals($csrfToken, $_POST['csrf_token'])) {
        $_SESSION['thong_bao_nguoi_dung'] = 'Yêu cầu không hợp lệ. Vui lòng thử lại.';
        if ($action === 'gui_danh_gia' && isset($_POST['id_tro_choi']) && (int) $_POST['id_tro_choi'] > 0) {
            header("Location: index.php?page_layout=chiTietTroChoi.php&id=" . (int) $_POST['id_tro_choi']);
            exit();
        }
        header("Location: index.php?page_layout=" . urlencode($trangQuayLai));
        exit();
    }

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
    } elseif ($action === 'cap_nhat_tai_khoan') {
        $trangChuyenDen = 'capNhatTaiKhoan.php';
        $hoTen = trim($_POST['hoTen'] ?? '');
        $taiKhoan = trim($_POST['taiKhoan'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $ngaySinh = trim($_POST['ngaySinh'] ?? '');
        $matKhauCu = $_POST['matKhauCu'] ?? '';
        $matKhauMoi = $_POST['matKhauMoi'] ?? '';
        $xacNhanMatKhau = $_POST['xacNhanMatKhau'] ?? '';
        $idNguoiDung = (int) $_SESSION['id'];

        if ($hoTen === '' || $taiKhoan === '' || $email === '') {
            $thongBao = 'Vui lòng nhập họ tên, tài khoản và email.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $thongBao = 'Địa chỉ email không hợp lệ.';
        } elseif ($ngaySinh !== '' && !DateTime::createFromFormat('Y-m-d', $ngaySinh)) {
            $thongBao = 'Ngày sinh không hợp lệ.';
        } else {
            $stmt = $conn->prepare(
                "SELECT id FROM nguoi_dung
                 WHERE (user_name = ? OR email = ?) AND id <> ?
                 LIMIT 1"
            );
            $stmt->bind_param("ssi", $taiKhoan, $email, $idNguoiDung);
            $stmt->execute();
            $taiKhoanTrung = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($taiKhoanTrung) {
                $thongBao = 'Tên tài khoản hoặc email đã được sử dụng.';
            } elseif ($matKhauCu !== '' || $matKhauMoi !== '' || $xacNhanMatKhau !== '') {
                if ($matKhauCu === '' || $matKhauMoi === '' || $xacNhanMatKhau === '') {
                    $thongBao = 'Vui lòng nhập đủ mật khẩu cũ, mật khẩu mới và xác nhận mật khẩu.';
                } elseif ($matKhauMoi !== $xacNhanMatKhau) {
                    $thongBao = 'Mật khẩu mới và xác nhận mật khẩu không khớp.';
                } else {
                    $stmt = $conn->prepare("SELECT mat_khau FROM nguoi_dung WHERE id = ?");
                    $stmt->bind_param("i", $idNguoiDung);
                    $stmt->execute();
                    $thongTinMatKhau = $stmt->get_result()->fetch_assoc();
                    $stmt->close();

                    if (!$thongTinMatKhau || $matKhauCu !== $thongTinMatKhau['mat_khau']) {
                        $thongBao = 'Mật khẩu cũ không chính xác.';
                    } else {
                        $ngaySinhDb = $ngaySinh === '' ? null : $ngaySinh;
                        $stmt = $conn->prepare(
                            "UPDATE nguoi_dung
                             SET ho_ten = ?, user_name = ?, email = ?, ngay_sinh = ?, mat_khau = ?
                             WHERE id = ?"
                        );
                        $stmt->bind_param("sssssi", $hoTen, $taiKhoan, $email, $ngaySinhDb, $matKhauMoi, $idNguoiDung);
                        $stmt->execute();
                        $stmt->close();
                    }
                }
            } else {
                $ngaySinhDb = $ngaySinh === '' ? null : $ngaySinh;
                $stmt = $conn->prepare(
                    "UPDATE nguoi_dung
                     SET ho_ten = ?, user_name = ?, email = ?, ngay_sinh = ?
                     WHERE id = ?"
                );
                $stmt->bind_param("ssssi", $hoTen, $taiKhoan, $email, $ngaySinhDb, $idNguoiDung);
                $stmt->execute();
                $stmt->close();
            }
        }

        if ($thongBao === '') {
            $_SESSION['username'] = $taiKhoan;
            $_SESSION['thong_bao_nguoi_dung'] = 'Cập nhật thông tin tài khoản thành công.';
            header("Location: index.php?page_layout=taiKhoan.php");
            exit();
        }
    } elseif ($action === 'gui_danh_gia') {
        $idInput = $_POST['id_tro_choi'] ?? '';
        $idTroChoi = is_scalar($idInput) && ctype_digit((string) $idInput) ? (int) $idInput : 0;
        $soSaoInput = $_POST['so_sao'] ?? '';
        $soSao = is_scalar($soSaoInput) ? filter_var($soSaoInput, FILTER_VALIDATE_INT) : false;
        $binhLuanInput = $_POST['binh_luan'] ?? '';
        $binhLuan = is_string($binhLuanInput) ? trim($binhLuanInput) : '';
        $soKyTuBinhLuan = preg_match_all('/./us', $binhLuan);

        if ($idTroChoi < 1 || $soSao === false || $soSao < 1 || $soSao > 5
            || $binhLuan === '' || $soKyTuBinhLuan === false || $soKyTuBinhLuan > 5000) {
            $thongBao = 'Vui lòng chọn từ 1 đến 5 sao và nhập nội dung đánh giá không quá 5000 ký tự.';
        } else {
            $idNguoiDung = (int) $_SESSION['id'];
            $stmt = $conn->prepare(
                "SELECT COUNT(*) AS so_luot
                 FROM chi_tiet_don_hang ct
                 JOIN tai_khoan_game tk ON tk.id = ct.id_tai_khoan_game
                 JOIN don_hang dh ON dh.id = ct.id_don_hang
                 WHERE dh.id_nguoi_dung = ?
                   AND dh.trang_thai = 'da_thanh_toan'
                   AND tk.id_tro_choi = ?"
            );
            $stmt->bind_param("ii", $idNguoiDung, $idTroChoi);
            $stmt->execute();
            $daThueGame = (int) $stmt->get_result()->fetch_assoc()['so_luot'] > 0;
            $stmt->close();

            if (!$daThueGame) {
                $thongBao = 'Bạn cần có đơn đã thanh toán của trò chơi này mới được đánh giá.';
            } else {
                $stmt = $conn->prepare(
                    "SELECT id FROM danh_gia
                     WHERE id_nguoi_dung = ? AND id_tro_choi = ?
                     LIMIT 1"
                );
                $stmt->bind_param("ii", $idNguoiDung, $idTroChoi);
                $stmt->execute();
                $daDanhGia = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                if ($daDanhGia) {
                    $thongBao = 'Bạn đã đánh giá trò chơi này rồi.';
                } else {
                    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                    try {
                        $stmt = $conn->prepare(
                            "INSERT INTO danh_gia (id_nguoi_dung, id_tro_choi, so_sao, binh_luan)
                             VALUES (?, ?, ?, ?)"
                        );
                        $stmt->bind_param("iiis", $idNguoiDung, $idTroChoi, $soSao, $binhLuan);
                        $stmt->execute();
                        $stmt->close();
                        $thongBao = 'Đã gửi đánh giá của bạn.';
                    } catch (mysqli_sql_exception $loi) {
                        if ($loi->getCode() === 1062) {
                            $thongBao = 'Bạn đã đánh giá trò chơi này rồi.';
                        } else {
                            error_log('Lỗi gửi đánh giá: ' . $loi->getMessage());
                            $thongBao = 'Không thể gửi đánh giá lúc này. Vui lòng thử lại sau.';
                        }
                    }
                }
            }
        }

        $_SESSION['thong_bao_nguoi_dung'] = $thongBao;
        header("Location: index.php?page_layout=chiTietTroChoi.php&id=" . $idTroChoi);
        exit();
    } elseif ($action === 'tao_don') {
        $trangChuyenDen = 'thanhToan.php';
        $phuongThuc = $_POST['phuong_thuc_tt'] ?? '';
        $cacPhuongThucHopLe = ['momo', 'vnpay', 'chuyen_khoan'];
        if (empty($gioHang)) {
            $thongBao = 'Giỏ hàng đang trống.';
        } elseif (!in_array($phuongThuc, $cacPhuongThucHopLe, true)) {
            $thongBao = 'Vui lòng chọn phương thức thanh toán hợp lệ.';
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
