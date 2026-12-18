<?php
include '../config/connect.php';
$sql = "SELECT *
        FROM nguoi_dung
        WHERE user_name = '" . mysqli_real_escape_string($conn, $_SESSION['username']) . "'";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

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
        grid-template-columns: 300px 1fr;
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
    .nut-cap-nhat:hover {
        background: #c92f3b;
    }
</style>

<main class="tai-khoan">
    <h1>Tài khoản của tôi</h1>

    <div class="the-tai-khoan">
        <div class="dong-thong-tin">
            <div>Họ tên: <?php echo $row['ho_ten']; ?></div>
            <div>Tài khoản: <?php echo $row['user_name']; ?></div>
            <div>Email: <?php echo $row['email']; ?></div>
            <div>Ngày sinh: <?php echo $row['ngay_sinh']; ?></div>
        </div>    
            <a class="nut-cap-nhat" href="index.php?page_layout=capNhatTaiKhoan.php">Cập nhật thông tin</a>
    </div>
</main>