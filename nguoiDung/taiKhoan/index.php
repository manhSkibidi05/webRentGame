<?php
$idNguoiDung = (int) $_SESSION['id'];
$stmt = $conn->prepare(
    "SELECT ho_ten, user_name, email, ngay_sinh
     FROM nguoi_dung
     WHERE id = ?"
);
$stmt->bind_param("i", $idNguoiDung);
$stmt->execute();
$taiKhoan = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$taiKhoan) {
    die("Không tìm thấy thông tin tài khoản.");
}
?>
<style>
    .tai-khoan {
        max-width: 856px;
        margin: 36px auto;
        padding: 0 16px;
    }
    .tai-khoan h1 {
        margin: 0 0 20px;
        color: #f1faee;
        text-align: center;
        font-size: 34px;
        text-shadow: 3px 3px #b83b45;
    }
    .the-tai-khoan {
        padding: 22px;
        border: 3px solid #2ec4b6;
        background: #10172a;
        text-align: center;
    }
    .dong-thong-tin {
        width: fit-content;
        margin: 0 auto;
        text-align: left;
    }
    .dong-thong-tin div {
        display: grid;
        grid-template-columns: 220px minmax(0, 1fr);
        gap: 12px;
        padding: 14px 0;
        border-bottom: 2px dashed #30363d;
        color: #f1faee;
    }
    .nut-cap-nhat {
        display: inline-block;
        margin-top: 20px;
        padding: 12px 18px;
        border: 2px solid #ffd166;
        background: #e63946;
        color: #fff;
        font-weight: bold;
        text-decoration: none;
        box-shadow: 4px 4px 0 #7c292f;
    }
    .nut-cap-nhat:hover { background: #c92f3b; }
    @media (max-width: 600px) {
        .dong-thong-tin { width: 100%; }
        .dong-thong-tin div { grid-template-columns: 1fr; gap: 4px; }
    }
</style>

<main class="tai-khoan">
    <h1>Tài khoản của tôi</h1>
    <div class="the-tai-khoan">
        <div class="dong-thong-tin">
            <div><strong>Họ tên:</strong><span><?php echo htmlspecialchars($taiKhoan['ho_ten'], ENT_QUOTES, 'UTF-8'); ?></span></div>
            <div><strong>Tài khoản:</strong><span><?php echo htmlspecialchars($taiKhoan['user_name'], ENT_QUOTES, 'UTF-8'); ?></span></div>
            <div><strong>Email:</strong><span><?php echo htmlspecialchars($taiKhoan['email'], ENT_QUOTES, 'UTF-8'); ?></span></div>
            <div><strong>Ngày sinh:</strong><span><?php echo htmlspecialchars($taiKhoan['ngay_sinh'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span></div>
        </div>
        <a class="nut-cap-nhat" href="index.php?page_layout=capNhatTaiKhoan.php">Cập nhật thông tin</a>
    </div>
</main>
