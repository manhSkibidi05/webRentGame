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
    }
    .dong-thong-tin {
        display: grid;
        grid-template-columns: 220px minmax(0, 1fr);
        gap: 12px;
        align-items: center;
        padding: 12px 0;
        border-bottom: 2px dashed #30363d;
        color: #f1faee;
    }
    .dong-thong-tin input {
        width: 100%;
        padding: 10px;
        border: 2px solid #2ec4b6;
        background: #f1faee;
        color: #10172a;
    }
    .nut-cap-nhat, .nut-quay-lai {
        display: inline-block;
        margin: 18px 8px 0 0;
        padding: 11px 16px;
        border: 2px solid #ffd166;
        background: #e63946;
        color: #fff;
        font-weight: bold;
        text-decoration: none;
        cursor: pointer;
    }
    .nut-cap-nhat:hover { background: #c92f3b; }
    .nut-quay-lai {
        border-color: #2ec4b6;
        background: transparent;
        color: #2ec4b6;
    }
    .nut-quay-lai:hover { background: #1b7a6e; color: #fff; }
    .ghi-chu-mat-khau { color: #ffd166; }
    @media (max-width: 600px) {
        .dong-thong-tin { grid-template-columns: 1fr; gap: 6px; }
    }
</style>

<main class="tai-khoan">
    <h1>Cập nhật tài khoản</h1>
    <div class="the-tai-khoan">
        <form action="index.php?page_layout=capNhatTaiKhoan.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="trang_quay_lai" value="capNhatTaiKhoan.php">
            <input type="hidden" name="action" value="cap_nhat_tai_khoan">

            <div class="dong-thong-tin">
                <label for="hoTen">Họ tên:</label>
                <input id="hoTen" type="text" name="hoTen" value="<?php echo htmlspecialchars($taiKhoan['ho_ten'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="dong-thong-tin">
                <label for="taiKhoan">Tài khoản:</label>
                <input id="taiKhoan" type="text" name="taiKhoan" value="<?php echo htmlspecialchars($taiKhoan['user_name'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="dong-thong-tin">
                <label for="email">Email:</label>
                <input id="email" type="email" name="email" value="<?php echo htmlspecialchars($taiKhoan['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="dong-thong-tin">
                <label for="ngaySinh">Ngày sinh:</label>
                <input id="ngaySinh" type="date" name="ngaySinh" value="<?php echo htmlspecialchars($taiKhoan['ngay_sinh'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <p class="ghi-chu-mat-khau">Để trống các ô mật khẩu nếu bạn không muốn đổi mật khẩu.</p>
            <div class="dong-thong-tin">
                <label for="matKhauCu">Mật khẩu hiện tại:</label>
                <input id="matKhauCu" type="password" name="matKhauCu" autocomplete="current-password">
            </div>
            <div class="dong-thong-tin">
                <label for="matKhauMoi">Mật khẩu mới:</label>
                <input id="matKhauMoi" type="password" name="matKhauMoi" autocomplete="new-password">
            </div>
            <div class="dong-thong-tin">
                <label for="xacNhanMatKhau">Nhập lại mật khẩu mới:</label>
                <input id="xacNhanMatKhau" type="password" name="xacNhanMatKhau" autocomplete="new-password">
            </div>

            <button type="submit" class="nut-cap-nhat">Lưu thay đổi</button>
            <a class="nut-quay-lai" href="index.php?page_layout=taiKhoan.php">Quay lại tài khoản</a>
        </form>
    </div>
</main>
