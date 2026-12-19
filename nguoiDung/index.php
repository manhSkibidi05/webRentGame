<?php
session_start();

include '../config/connect.php';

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

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: ../admin/index.php");
    exit();
}

$isLoggedIn = isset($_SESSION['username'], $_SESSION['role'])
    && $_SESSION['role'] === 'khach_hang';

$cacMuc = [
    'trangChu.php' => 'Trang chủ',
    'troChoi.php' => 'Trò chơi',
    'gioHang.php' => 'Giỏ hàng',
    'donHang.php' => 'Đơn hàng',
    'taiKhoan.php' => 'Tài khoản'
];

$trangHienTai = $_GET['page_layout'] ?? 'trangChu.php';
$cacTrangHopLe = [
    'trangChu.php',
    'troChoi.php',
    'chiTietTroChoi.php',
    'gioHang.php',
    'thanhToan.php',
    'donHang.php',
    'chiTietDonHang.php',
    'taiKhoan.php',
    'capNhatTaiKhoan.php'
];
if (!in_array($trangHienTai, $cacTrangHopLe, true)) {
    $trangHienTai = 'trangChu.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$isLoggedIn) {
    $action = $_POST['action'] ?? '';
    $idTroChoi = isset($_POST['id_tro_choi']) ? (int) $_POST['id_tro_choi'] : 0;
    $soNgay = isset($_POST['so_ngay']) ? (int) $_POST['so_ngay'] : 0;
    $tokenHopLe = isset($_POST['csrf_token'])
        && hash_equals($csrfToken, $_POST['csrf_token']);

    if ($tokenHopLe && $action === 'them_vao_gio' && $idTroChoi > 0 && $soNgay >= 1 && $soNgay <= 30) {
        $_SESSION['them_gio_sau_dang_nhap'] = [
            'id_tro_choi' => $idTroChoi,
            'so_ngay' => $soNgay
        ];
        $_SESSION['trang_sau_dang_nhap'] = 'gioHang.php';
        header("Location: ../auth/dangNhap.php");
        exit();
    }

    $_SESSION['thong_bao_nguoi_dung'] = 'Vui lòng đăng nhập để tiếp tục thao tác.';
    header("Location: ../auth/dangNhap.php");
    exit();
}

$cacTrangCongKhai = ['trangChu.php', 'troChoi.php', 'chiTietTroChoi.php'];
if (!$isLoggedIn && !in_array($trangHienTai, $cacTrangCongKhai, true)) {
    $_SESSION['trang_sau_dang_nhap'] = $trangHienTai;
    header("Location: ../auth/dangNhap.php");
    exit();
}

if ($isLoggedIn) {
    include 'xuLy.php';
} else {
    $thongBaoNguoiDung = $_SESSION['thong_bao_nguoi_dung'] ?? '';
    unset($_SESSION['thong_bao_nguoi_dung']);
}

$mucDangChon = [
    'chiTietTroChoi.php' => 'troChoi.php',
    'thanhToan.php' => 'gioHang.php',
    'chiTietDonHang.php' => 'donHang.php',
    'capNhatTaiKhoan.php' => 'taiKhoan.php'
];
$mucHienTai = $mucDangChon[$trangHienTai] ?? $trangHienTai;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thuê game</title>
    <style>
        * {
            box-sizing: border-box;
        }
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
            gap: 16px;
            padding: 8px 24px;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
        }
        nav ul {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        nav a {
            display: block;
            padding: 12px 14px;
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
        .dang-xuat {
            border: 1px solid #e5e7eb;
            white-space: nowrap;
        }
        .ten-nguoi-dung {
            color: #6b7280;
            font-size: 14px;
            white-space: nowrap;
        }
        .thong-tin-nguoi-dung {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        body {
            min-height: 100vh;
            background:
                radial-gradient(ellipse at 50% 0, rgba(28, 89, 63, .22), transparent 58%),
                linear-gradient(160deg, #07120f 0%, #101a18 52%, #11151d 100%);
            color: #e8eee9;
        }
        body::before,
        body::after {
            position: fixed;
            z-index: 20;
            inset: 0;
            content: "";
            pointer-events: none;
            background-repeat: repeat;
            animation: tuyet-roi-sau linear infinite;
        }
        body::before {
            position: fixed;
            z-index: 20;
            inset: 0;
            content: "";
            pointer-events: none;
            background-repeat: repeat;
            opacity: .48;
            background-image:
                radial-gradient(3px 3px at 40px 60px, #fff 98%, transparent),
                radial-gradient(2px 2px at 130px 160px, #fff 98%, transparent),
                radial-gradient(3px 3px at 220px 40px, #fff 98%, transparent),
                radial-gradient(2px 2px at 300px 220px, #fff 98%, transparent);
            background-size: 340px 280px;
            animation: tuyet-roi 24s linear infinite;
        }
        body::after {
            opacity: .3;
            background-image:
                radial-gradient(4px 4px at 70px 120px, #fff 98%, transparent),
                radial-gradient(3px 3px at 250px 250px, #fff 98%, transparent),
                radial-gradient(2px 2px at 180px 30px, #fff 98%, transparent);
            background-size: 390px 320px;
            animation-duration: 34s;
        }
        @keyframes tuyet-roi {
            from { background-position: 0 0; }
            to { background-position: 0 280px; }
        }
        @keyframes tuyet-roi-sau {
            from { background-position: 0 0; }
            to { background-position: 0 320px; }
        }
        nav {
            position: relative;
            z-index: 2;
            min-height: 72px;
            background: rgba(10, 20, 17, .92);
            border-bottom: 1px solid rgba(208, 170, 83, .4);
            box-shadow: 0 8px 28px rgba(0, 0, 0, .28);
            backdrop-filter: blur(12px);
        }
        nav::before {
            position: absolute;
            top: 0;
            right: 24px;
            left: 24px;
            height: 3px;
            content: "";
            background: linear-gradient(90deg, #b52335 0 25%, #f0c75e 25% 50%, #176b48 50% 75%, #b52335 75%);
            border-radius: 0 0 4px 4px;
        }
        nav a {
            color: #d7e1d9;
            transition: color .2s ease, background-color .2s ease, transform .2s ease;
        }
        nav a:hover {
            color: #f0d384;
            background: rgba(42, 91, 67, .45);
            transform: translateY(-1px);
        }
        nav a.active {
            color: #fff9e8;
            background: #8c2431;
            box-shadow: 0 4px 14px rgba(140, 36, 49, .28);
        }
        nav a.active:hover {
            color: #fff;
            background: #a52c3b;
        }
        .dang-xuat {
            border-color: rgba(222, 169, 116, .35);
            color: #eac6bc;
        }
        .dang-xuat:hover {
            color: #fff;
            background: #8c2431;
        }
        .ten-nguoi-dung {
            color: #e2c77f;
        }
        .thong-bao-nguoi-dung {
            max-width: 1200px;
            margin: 20px auto 0;
            padding: 12px 16px;
            border: 2px solid #2ec4b6;
            background: #10172a;
            color: #f1faee;
        }
        .trang-chu-giang-sinh {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            margin: 44px auto !important;
        }
        .trang-chu-giang-sinh section {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            min-height: 470px;
            padding: clamp(28px, 5vw, 60px) !important;
            border: 1px solid rgba(197, 164, 91, .22) !important;
            border-radius: 24px !important;
            background:
                radial-gradient(ellipse at 78% 48%, rgba(27, 105, 70, .2), transparent 38%),
                radial-gradient(circle at 8% 0, rgba(135, 35, 49, .17), transparent 34%),
                linear-gradient(135deg, #111b18 0%, #0c1513 54%, #15151b 100%) !important;
            box-shadow: 0 24px 70px rgba(0, 0, 0, .4), inset 0 1px rgba(255, 255, 255, .04);
        }
        .trang-chu-giang-sinh section > .loi-chao-giang-sinh {
            position: relative;
            z-index: 1;
            width: min(58%, 620px);
        }
        .khung-cay-thong {
            position: relative;
            flex: 0 0 40%;
            height: 390px;
            min-width: 260px;
            filter: drop-shadow(0 15px 32px rgba(0, 0, 0, .3));
        }
        .khung-cay-thong::before {
            position: absolute;
            inset: 12%;
            content: "";
            border-radius: 50%;
            background: radial-gradient(ellipse, rgba(210, 169, 79, .13), rgba(28, 115, 77, .08) 42%, transparent 72%);
            filter: blur(18px);
        }
        .loi-chao-giang-sinh > p:first-child {
            color: #e3c36f !important;
            letter-spacing: .16em;
        }
        .trang-chu-giang-sinh h1 {
            color: #f4f3e9;
            line-height: 1.2;
            text-wrap: balance;
        }
        .loi-chao-giang-sinh > p:not(:first-child) {
            color: #b8c5bd !important;
        }
        .loi-chao-giang-sinh > a {
            position: relative;
            z-index: 1;
            padding: 13px 20px !important;
            border-radius: 999px !important;
            background: #9c2938 !important;
            box-shadow: 0 8px 22px rgba(156, 41, 56, .28);
            transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease;
        }
        .loi-chao-giang-sinh > a:hover {
            background: #b43343 !important;
            box-shadow: 0 11px 26px rgba(181, 52, 67, .36);
            transform: translateY(-2px);
        }
        #cay-thong-noel {
            display: block;
            width: 100%;
            height: 100%;
        }
        a:focus-visible {
            outline: 3px solid #e6b94f;
            outline-offset: 3px;
        }
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
        @media (max-width: 700px) {
            nav {
                align-items: flex-start;
                flex-direction: column;
                padding: 8px 12px;
            }
            nav::before {
                right: 12px;
                left: 12px;
            }
            nav ul {
                gap: 0;
            }
            nav a {
                padding: 10px 8px;
            }
            .thong-tin-nguoi-dung {
                flex-wrap: wrap;
                padding: 0 8px 6px;
            }
            .trang-chu-giang-sinh {
                margin: 24px auto !important;
                padding: 0 16px !important;
            }
            .trang-chu-giang-sinh section {
                flex-direction: column;
                align-items: stretch;
                gap: 0;
                padding: 28px 24px 12px !important;
            }
            .trang-chu-giang-sinh section > .loi-chao-giang-sinh {
                width: 100%;
            }
            .trang-chu-giang-sinh h1 {
                font-size: clamp(27px, 8vw, 36px) !important;
            }
            .khung-cay-thong {
                flex-basis: auto;
                width: min(100%, 340px);
                height: 300px;
                min-width: 0;
                margin: -4px auto 0;
            }
        }
        body {
            min-height: 100vh;
            background: #0b1020;
            color: #f1faee;
            font-family: "Courier New", Consolas, monospace;
        }
        nav {
            z-index: 21;
            margin: 14px 20px;
            padding: 14px 18px;
            border: 3px solid #2ec4b6;
            border-radius: 0;
            background: #10172a;
            box-shadow: 6px 6px 0 rgba(0, 0, 0, .35);
            backdrop-filter: none;
        }
        nav::before {
            top: -3px;
            right: 0;
            left: 0;
            height: 3px;
            background: repeating-linear-gradient(
                90deg,
                #e63946 0 9px,
                #ffd166 9px 18px,
                #2ec4b6 18px 27px,
                #f1faee 27px 36px
            );
            border-radius: 0;
            animation: pixel-den-nhap-nhay 2.4s steps(2, end) infinite;
        }
        nav::after {
            position: absolute;
            right: 8px;
            bottom: -3px;
            width: 18px;
            height: 3px;
            content: "";
            background: #e63946;
        }
        nav ul {
            gap: 10px;
        }
        nav a {
            padding: 10px 12px;
            border: 2px solid #30363d;
            border-radius: 0;
            background: #161b22;
            color: #f1faee;
            font-size: 14px;
            font-weight: bold;
            box-shadow: 3px 3px 0 #070b16;
            transition: color .12s steps(2, end), background-color .12s steps(2, end), transform .12s steps(2, end), box-shadow .12s steps(2, end);
        }
        nav a:hover {
            border-color: #a8dadc;
            background: #1b7a6e;
            color: #fff3b0;
            box-shadow: 4px 4px 0 #070b16;
            transform: translate(-1px, -1px);
        }
        nav a.active {
            border-color: #ffd166;
            background: #e63946;
            color: #fff;
            box-shadow: 3px 3px 0 #641f2a;
        }
        nav a.active:hover {
            background: #c92f3b;
        }
        .dang-xuat {
            border: 2px solid #e63946;
            border-radius: 0;
            background: #161b22;
            color: #ffd166;
            box-shadow: 3px 3px 0 #070b16;
        }
        .dang-xuat:hover {
            border-color: #ffd166;
            background: #8c2431;
            color: #fff3b0;
            box-shadow: 4px 4px 0 #070b16;
        }
        .ten-nguoi-dung {
            color: #ffd166;
            font-family: "Courier New", Consolas, monospace;
            font-weight: bold;
        }
        body::before,
        body::after {
            background-repeat: no-repeat;
            animation: pixel-tuyet-roi linear infinite;
        }
        body::before {
            opacity: .8;
            background-image:
                linear-gradient(#f1faee 0 0),
                linear-gradient(#a8dadc 0 0),
                linear-gradient(#f1faee 0 0),
                linear-gradient(#ffd166 0 0);
            background-size: 4px 4px, 3px 3px, 4px 4px, 3px 3px;
            background-position: 12% -12px, 36% -80px, 67% -42px, 89% -120px;
            animation-duration: 14s;
        }
        body::after {
            opacity: .55;
            background-image:
                linear-gradient(#a8dadc 0 0),
                linear-gradient(#f1faee 0 0),
                linear-gradient(#ffd166 0 0);
            background-size: 3px 3px, 4px 4px, 3px 3px;
            background-position: 24% -50px, 56% -130px, 78% -20px;
            animation-duration: 19s;
            animation-delay: -7s;
            animation-name: pixel-tuyet-roi-lop-sau;
        }
        @keyframes pixel-tuyet-roi {
            from {
                background-position: 12% -12px, 36% -80px, 67% -42px, 89% -120px;
            }
            to {
                background-position: 12% 105vh, 36% 105vh, 67% 105vh, 89% 105vh;
            }
        }
        @keyframes pixel-tuyet-roi-lop-sau {
            from {
                background-position: 24% -50px, 56% -130px, 78% -20px;
            }
            to {
                background-position: 24% 105vh, 56% 105vh, 78% 105vh;
            }
        }
        @keyframes pixel-den-nhap-nhay {
            0%, 100% { opacity: 1; }
            50% { opacity: .65; }
        }
        a:focus-visible {
            outline: 3px solid #ffd166;
            outline-offset: 3px;
        }
        @media (max-width: 700px) {
            nav {
                margin: 10px;
                padding: 12px 10px;
            }
            nav ul {
                gap: 7px;
            }
            nav a {
                padding: 8px 9px;
                font-size: 12px;
            }
            .thong-tin-nguoi-dung {
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <nav>
        <ul>
            <?php foreach ($cacMuc as $maTrang => $tenMuc) { ?>
                <?php if (!$isLoggedIn && !in_array($maTrang, ['trangChu.php', 'troChoi.php'], true)) { continue; } ?>
                <li>
                    <a
                        href="index.php?page_layout=<?php echo urlencode($maTrang); ?>"
                        class="<?php echo $mucHienTai === $maTrang ? 'active' : ''; ?>"
                        <?php echo $mucHienTai === $maTrang ? 'aria-current="page"' : ''; ?>
                    ><?php echo htmlspecialchars($tenMuc, ENT_QUOTES, 'UTF-8'); ?></a>
                </li>
            <?php } ?>
        </ul>
        <?php if ($isLoggedIn) { ?>
            <div class="thong-tin-nguoi-dung">
                <span class="ten-nguoi-dung">
                    Xin chào, <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>
                </span>
                <a class="dang-xuat" href="../auth/dangXuat.php">Đăng xuất</a>
            </div>
        <?php } else { ?>
            <div class="thong-tin-nguoi-dung">
                <a class="dang-xuat" href="../auth/dangNhap.php">Đăng nhập</a>
                <a class="dang-xuat" href="../auth/dangKy.php">Đăng ký</a>
            </div>
        <?php } ?>
    </nav>

    <?php if ($thongBaoNguoiDung !== '') { ?>
        <p class="thong-bao-nguoi-dung"><?php echo htmlspecialchars($thongBaoNguoiDung, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php } ?>

    <?php
    switch ($trangHienTai) {
        case 'trangChu.php':
            include 'trangChu.php';
            break;
        case 'troChoi.php':
            include 'troChoi/index.php';
            break;
        case 'chiTietTroChoi.php':
            include 'troChoi/chiTiet.php';
            break;
        case 'gioHang.php':
            include 'gioHang/index.php';
            break;
        case 'thanhToan.php':
            include 'thanhToan/index.php';
            break;
        case 'donHang.php':
            include 'donHang/index.php';
            break;
        case 'chiTietDonHang.php':
            include 'donHang/chiTiet.php';
            break;
        case 'taiKhoan.php':
            include 'taiKhoan/index.php';
            break;
        case 'capNhatTaiKhoan.php':
            include 'taiKhoan/capNhat.php';
            break;
        default:
            include 'trangChu.php';
    }
    ?>
</body>
</html>