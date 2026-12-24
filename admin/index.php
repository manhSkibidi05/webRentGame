<?php
    session_start();
    include '../config/connect.php';

    if (!isset($_SESSION['username']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: ../auth/dangNhap.php");
        exit();
    }

    if (empty($_SESSION['csrf_admin_token'])) {
        $_SESSION['csrf_admin_token'] = bin2hex(random_bytes(32));
    }

    $pageLayout = $_GET['page_layout'] ?? 'trangChu.php';
    if ($pageLayout === 'xoaDanhGia.php') {
        include './danhGia/xoa.php';
        exit();
    }

    $navActive = [
        'trangChu.php' => 'Trang chủ',
        'taiKhoan.php' => 'Tài khoản',
        'them.php' => 'Tài khoản',
        'capNhat.php' => 'Tài khoản',
        'xoa.php' => 'Tài khoản',
        'danhmuc.php' => 'Danh mục',
        'themdanhmuc.php' => 'Danh mục',
        'capnhatdanhmuc.php' => 'Danh mục',
        'xoadanhmuc.php' => 'Danh mục',
        'troChoi.php' => 'Trò Chơi',
        'themTroChoi.php' => 'Trò Chơi',
        'suaTroChoi.php' => 'Trò Chơi',
        'xoaTroChoi.php' => 'Trò Chơi',
        'taiKhoanGame.php' => 'Tài khoản game',
        'themTaiKhoanGame.php' => 'Tài khoản game',
        'capNhatTaiKhoanGame.php' => 'Tài khoản game',
        'xoaTaiKhoanGame.php' => 'Tài khoản game',
        'donHang.php' => 'Đơn hàng',
        'chiTietDonHang.php' => 'Đơn hàng',
        'capNhatDonHang.php' => 'Đơn hàng',
        'danhGia.php' => 'Đánh giá',
        'xoaDanhGia.php' => 'Đánh giá'
    ];

    $activeLabel = $navActive[$pageLayout] ?? 'Trang chủ';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            background: #f8fafc;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }
        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 24px;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
        }
        nav ul {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        nav a {
            display: block;
            padding: 12px 16px;
            border-radius: 6px;
            color: #374151;
            text-decoration: none;
        }
        nav a:hover {
            background: #f3f4f6;
        }
        nav a.active {
            background: #2563eb;
            color: #fff;
        }
        nav a.btn-logout:hover {
            background: #ef4444;
            color : #fff;
        }
        nav > a {
            border: 1px solid #e5e7eb;
        }

        @media (max-width: 520px) {
            nav {
                padding: 8px 12px;
                align-items: flex-start;
                gap: 8px;
            }
            nav ul {
                gap: 0;
                flex-wrap: wrap;
            }
            nav a {
                padding: 10px 8px;
            }
        }
    </style>
    <title>Quản trị Game</title>
</head>
<body>
    <nav>
        <ul>
            <li><a class="<?php echo $activeLabel === 'Trang chủ' ? 'active' : ''; ?>" <?php echo $activeLabel === 'Trang chủ' ? 'aria-current="page"' : ''; ?> href="index.php?page_layout=trangChu.php">Trang chủ</a></li>
            <li><a class="<?php echo $activeLabel === 'Tài khoản' ? 'active' : ''; ?>" <?php echo $activeLabel === 'Tài khoản' ? 'aria-current="page"' : ''; ?> href="index.php?page_layout=taiKhoan.php">Tài khoản</a></li>
            <li><a class="<?php echo $activeLabel === 'Danh mục' ? 'active' : ''; ?>" <?php echo $activeLabel === 'Danh mục' ? 'aria-current="page"' : ''; ?> href="index.php?page_layout=danhmuc.php">Danh mục</a></li>
            <li><a class="<?php echo $activeLabel === 'Trò Chơi' ? 'active' : ''; ?>" <?php echo $activeLabel === 'Trò Chơi' ? 'aria-current="page"' : ''; ?> href="index.php?page_layout=troChoi.php">Trò Chơi</a></li>
            <li><a class="<?php echo $activeLabel === 'Tài khoản game' ? 'active' : ''; ?>" <?php echo $activeLabel === 'Tài khoản game' ? 'aria-current="page"' : ''; ?> href="index.php?page_layout=taiKhoanGame.php">Tài khoản game</a></li>
            <li><a class="<?php echo $activeLabel === 'Đơn hàng' ? 'active' : ''; ?>" <?php echo $activeLabel === 'Đơn hàng' ? 'aria-current="page"' : ''; ?> href="index.php?page_layout=donHang.php">Đơn hàng</a></li>
            <li><a class="<?php echo $activeLabel === 'Đánh giá' ? 'active' : ''; ?>" <?php echo $activeLabel === 'Đánh giá' ? 'aria-current="page"' : ''; ?> href="index.php?page_layout=danhGia.php">Đánh giá</a></li>
        </ul>
        <a class="btn-logout" href="../auth/dangXuat.php">Đăng xuất</a>
    </nav>
    <?php 
        if(isset($_GET['page_layout'])) {
            switch($_GET['page_layout']) {
                case 'trangChu.php':
                    include 'trangChu.php';
                    break;
                // tài khoản
                case 'taiKhoan.php':
                    include './taiKhoan/index.php';
                    break;
                case 'danhmuc.php':
                    include './danhmuc/index.php';
                    break;
                case 'themdanhmuc.php':
                    include './danhmuc/themdanhmuc.php';
                    break;
                case 'capnhatdanhmuc.php':
                    include './danhmuc/capnhatdanhmuc.php';
                    break;
                case 'xoadanhmuc.php':
                    include './danhmuc/xoadanhmuc.php';
                    break;
                case 'them.php':
                    include './taiKhoan/them.php';
                    break;
                case 'capNhat.php':
                    include './taiKhoan/capNhat.php';
                    break;
                case 'xoa.php':
                    include './taiKhoan/xoa.php';
                    break;
                // trò chơi
                case 'troChoi.php':
                    include './troChoi/index.php';
                    break;
                case 'themTroChoi.php':
                    include './troChoi/themTC.php';
                    break;
                case 'suaTroChoi.php':
                    include './troChoi/suaTC.php';
                    break;
                case 'xoaTroChoi.php':
                    include './troChoi/xoaTC.php';
                    break;          
                // tài khoản game
                case 'taiKhoanGame.php':
                    include './taiKhoanGame/index.php';
                    break;
                case 'themTaiKhoanGame.php':
                    include './taiKhoanGame/them.php';
                    break;
                case 'capNhatTaiKhoanGame.php':
                    include './taiKhoanGame/capNhat.php';
                    break;
                case 'xoaTaiKhoanGame.php':
                    include './taiKhoanGame/xoa.php';
                    break;
                // đơn hàng
                case 'donHang.php':
                    include './donHang/index.php';
                    break;
                case 'chiTietDonHang.php':
                    include './donHang/chiTiet.php';
                    break;
                case 'capNhatDonHang.php':
                    include './donHang/capNhat.php';
                    break;
                // đánh giá
                case 'danhGia.php':
                    include './danhGia/index.php';
                    break;
                default:
                    include 'trangChu.php';
            }
        } else {
            include 'trangChu.php';
        }
    ?>
</body>
</html>