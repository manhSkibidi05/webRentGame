<?php
    session_start();
    include '../config/connect.php';

    $message = '';
    $messageType = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $sql = "SELECT id, user_name , vai_tro FROM nguoi_dung
                WHERE user_name = ? AND mat_khau = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ss', $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $_SESSION['id'] = (int) $user['id'];
            $_SESSION['username'] = $user['user_name'];
            $_SESSION['role'] = $user['vai_tro'];
            if ($_SESSION['role'] === 'admin') {
                unset($_SESSION['them_gio_sau_dang_nhap'], $_SESSION['trang_sau_dang_nhap']);
                header("Location: ../admin/index.php");
            } else {
                $trangSauDangNhap = $_SESSION['trang_sau_dang_nhap'] ?? 'trangChu.php';
                $cacTrangKhachHopLe = [
                    'trangChu.php',
                    'troChoi.php',
                    'gioHang.php',
                    'thanhToan.php',
                    'donHang.php',
                    'chiTietDonHang.php',
                    'taiKhoan.php',
                    'capNhatTaiKhoan.php'
                ];
                if (!in_array($trangSauDangNhap, $cacTrangKhachHopLe, true)) {
                    $trangSauDangNhap = 'trangChu.php';
                }

                if (isset($_SESSION['them_gio_sau_dang_nhap'])) {
                    $yeuCauGioHang = $_SESSION['them_gio_sau_dang_nhap'];
                    unset($_SESSION['them_gio_sau_dang_nhap']);
                    $idTroChoi = (int) ($yeuCauGioHang['id_tro_choi'] ?? 0);
                    $soNgay = (int) ($yeuCauGioHang['so_ngay'] ?? 0);

                    if ($idTroChoi > 0 && $soNgay >= 1 && $soNgay <= 30) {
                        $stmtGame = $conn->prepare(
                            "SELECT COUNT(*) AS so_luong
                             FROM tai_khoan_game
                             WHERE id_tro_choi = ? AND trang_thai = 'dang_hoat_dong'"
                        );
                        $stmtGame->bind_param("i", $idTroChoi);
                        $stmtGame->execute();
                        $coSan = (int) $stmtGame->get_result()->fetch_assoc()['so_luong'];
                        $stmtGame->close();

                        if ($coSan > 0) {
                            $_SESSION['gio_hang'][$idTroChoi] = $soNgay;
                            $_SESSION['thong_bao_nguoi_dung'] = 'Đã thêm trò chơi vào giỏ hàng.';
                            $trangSauDangNhap = 'gioHang.php';
                        } else {
                            $_SESSION['thong_bao_nguoi_dung'] = 'Trò chơi hiện không còn tài khoản sẵn sàng cho thuê.';
                            $trangSauDangNhap = 'troChoi.php';
                        }
                    }
                }

                unset($_SESSION['trang_sau_dang_nhap']);
                header("Location: ../nguoiDung/index.php?page_layout=" . urlencode($trangSauDangNhap));
            }
            exit();
        } else {
            $message = 'Đăng nhập thất bại';
            $messageType = 'error';
        }

        $stmt->close();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #1f2937;
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            box-sizing: border-box;
        }
        h2 {
            margin: 0 0 16px;
            text-align: center;
        }
        form {
            width: 100%;
            max-width: 380px;
            padding: 24px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #fff;
        }
        label {
            display: block;
            margin-top: 12px;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            margin: 6px 0 12px;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            box-sizing: border-box;
            font: inherit;
        }
        input[type="submit"] {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: #fff;
            font: inherit;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background: #1d4ed8;
        }
        .message {
            width: 100%;
            max-width: 380px;
            margin-top: 16px;
            padding: 12px 16px;
            border-radius: 6px;
            box-sizing: border-box;
        }
        .success {
            color: #166534;
            background: #dcfce7;
        }
        .error {
            color: #991b1b;
            background: #fee2e2;
        }
        a.btn-register {
            display: inline-block;
            margin-left: 8px;
            padding: 10px 12px;
            border-radius: 6px;
            background: #f3f4f6;
            color: #374151;
            text-decoration: none;
        }
    </style>
    <link rel="stylesheet" href="admin.css">
    <title>Đăng nhập</title>
</head>
<body>
    <h2>Đăng nhập</h2>
    <form action="" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username"  required><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        <input type="submit" value="Đăng nhập">
        <a class="btn-register" href="dangKy.php">Đăng ký tài khoản</a>
    </form>
    <?php if ($message !== ''): ?>
        <div class="message <?= htmlspecialchars($messageType) ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>
</body>
</html>