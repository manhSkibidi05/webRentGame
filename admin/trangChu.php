<?php
    $sqlTongQuan = "
        SELECT
            (SELECT COUNT(*) FROM the_loai) AS so_danh_muc,
            (SELECT COUNT(*) FROM tro_choi) AS so_tro_choi,
            (SELECT COUNT(*) FROM tai_khoan_game) AS so_tai_khoan_game,
            (SELECT COUNT(*) FROM tai_khoan_game WHERE trang_thai = 'dang_hoat_dong') AS so_tai_khoan_hoat_dong,
            (SELECT COUNT(*) FROM tai_khoan_game WHERE trang_thai = 'dang_thue') AS so_tai_khoan_dang_thue,
            (SELECT COUNT(*) FROM nguoi_dung WHERE vai_tro = 'khach_hang') AS so_khach_hang,
            (SELECT COUNT(*) FROM don_hang) AS so_don_hang,
            (SELECT COUNT(*) FROM don_hang WHERE trang_thai = 'cho_thanh_toan') AS so_don_cho_thanh_toan,
            (SELECT COALESCE(SUM(tong_tien), 0) FROM don_hang WHERE trang_thai = 'da_thanh_toan') AS doanh_thu
    ";
    $resultTongQuan = $conn->query($sqlTongQuan);

    if (!$resultTongQuan) {
        die("Không thể tải dữ liệu tổng quan: " . $conn->error);
    }

    $tongQuan = $resultTongQuan->fetch_assoc();

    $theThongKe = [
        ['Danh mục', $tongQuan['so_danh_muc'], 'Thể loại trò chơi'],
        ['Trò chơi', $tongQuan['so_tro_choi'], 'Trò chơi trong cửa hàng'],
        ['Tài khoản game', $tongQuan['so_tai_khoan_game'], 'Tổng tài khoản trong kho'],
        ['Đang hoạt động', $tongQuan['so_tai_khoan_hoat_dong'], 'Tài khoản sẵn sàng cho thuê'],
        ['Đang được thuê', $tongQuan['so_tai_khoan_dang_thue'], 'Tài khoản đang sử dụng'],
        ['Khách hàng', $tongQuan['so_khach_hang'], 'Tài khoản khách hàng'],
        ['Đơn hàng', $tongQuan['so_don_hang'], 'Tổng đơn hàng'],
        ['Chờ thanh toán', $tongQuan['so_don_cho_thanh_toan'], 'Đơn hàng cần xử lý'],
        ['Doanh thu', number_format((float) $tongQuan['doanh_thu'], 0, ',', '.') . ' đ', 'Từ đơn đã thanh toán']
    ];
?>
<style>
    .dashboard {
        max-width: 1200px;
        margin: 0 auto;
        padding: 32px 24px;
        color: #1f2937;
        font-family: Arial, sans-serif;
    }
    .dashboard h1 {
        margin-bottom: 8px;
        font-size: 30px;
    }
    .dashboard-intro {
        margin-bottom: 24px;
        color: #6b7280;
    }
    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
    }
    .dashboard-card {
        min-height: 132px;
        padding: 20px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
    }
    .dashboard-card h2 {
        margin: 0 0 14px;
        color: #4b5563;
        font-size: 16px;
        font-weight: 600;
    }
    .dashboard-value {
        margin-bottom: 8px;
        color: #111827;
        font-size: 28px;
        font-weight: 700;
    }
    .dashboard-note {
        color: #6b7280;
        font-size: 13px;
    }
</style>

<main class="dashboard">
    <h1>Tổng quan quản trị</h1>
    <p class="dashboard-intro">Theo dõi tình hình danh mục, trò chơi, tài khoản và đơn hàng.</p>

    <section class="dashboard-cards" aria-label="Thống kê tổng quan">
        <?php foreach ($theThongKe as $thongKe) { ?>
            <article class="dashboard-card">
                <h2><?php echo htmlspecialchars($thongKe[0], ENT_QUOTES, 'UTF-8'); ?></h2>
                <div class="dashboard-value"><?php echo htmlspecialchars((string) $thongKe[1], ENT_QUOTES, 'UTF-8'); ?></div>
                <div class="dashboard-note"><?php echo htmlspecialchars($thongKe[2], ENT_QUOTES, 'UTF-8'); ?></div>
            </article>
        <?php } ?>
    </section>
</main>
