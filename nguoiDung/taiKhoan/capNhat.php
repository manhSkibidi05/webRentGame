
<?php
include '../config/connect.php';

$username = mysqli_real_escape_string($conn, $_SESSION['username']);

$sql = "SELECT *
        FROM nguoi_dung
        WHERE user_name = '$username'";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// Cập nhật tài khoản
if (isset($_POST['hoTen']) && 
    isset($_POST['taiKhoan']) && 
    isset($_POST['email']) && 
    isset($_POST['ngaySinh'])) {

    $hoTen = mysqli_real_escape_string($conn, $_POST['hoTen']);
    $taiKhoan = mysqli_real_escape_string($conn, $_POST['taiKhoan']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $ngaySinh = mysqli_real_escape_string($conn, $_POST['ngaySinh']);
    $matKhauCu = $_POST['matKhauCu'];
    $matKhauMoi = $_POST['matKhauMoi'];
    $xacNhanMatKhau = $_POST['xacNhanMatKhau'];

    if (!empty($hoTen) && 
        !empty($taiKhoan) && 
        !empty($email) && 
        !empty($ngaySinh)) {

        // Kiểm tra tài khoản hoặc email đã tồn tại chưa
        $sql_check = "SELECT *
                      FROM nguoi_dung
                      WHERE (user_name = '$taiKhoan' OR email = '$email')
                      AND user_name != '$username'";

        $result_check = mysqli_query($conn, $sql_check);

        if (mysqli_num_rows($result_check) > 0) {
            echo "<script>alert('Tên tài khoản hoặc email đã được sử dụng!');</script>";
        } else {
            if (!empty($matKhauCu) || !empty($matKhauMoi) || !empty($xacNhanMatKhau)) {

            if (empty($matKhauCu) || empty($matKhauMoi) || empty($xacNhanMatKhau)) {
                echo "<script>alert('Vui lòng nhập đầy đủ thông tin mật khẩu!');</script>";
            } 
            else if ($matKhauCu != $row['mat_khau']) {
                echo "<script>alert('Mật khẩu cũ không chính xác!');</script>";
            } 
            else if ($matKhauMoi != $xacNhanMatKhau) {
                echo "<script>alert('Mật khẩu mới không khớp!');</script>";
            } 
            else {
                $sql = "UPDATE nguoi_dung SET mat_khau = '$matKhauMoi'
                        WHERE user_name = '$username'";

                $result = mysqli_query($conn, $sql);

                if (!$result) {
                    echo "Cập nhật mật khẩu thất bại!";
                }
            }
        }

            $sql = "UPDATE `nguoi_dung` SET
                    `ho_ten`='$hoTen',
                    `user_name`='$taiKhoan',
                    `email`='$email',
                    `ngay_sinh`='$ngaySinh'
                    WHERE `user_name`='$username'";

            $result = mysqli_query($conn, $sql);

            if ($result) {
                $_SESSION['username'] = $taiKhoan;
                echo "<script>window.location.href = 'index.php?page_layout=taiKhoan.php';</script>";
                exit;
            } else {
                echo "Cập nhật tài khoản thất bại!";
            }
        }

    } else {
        echo "<p style='color:red'>Vui lòng nhập đầy đủ thông tin</p>";
    }
}
?>

<style>
    .tai-khoan {
        max-width: 856px;
        margin: 36px auto;
        padding: 0 16px;
    }

    .tai-khoan h1 {
        margin-bottom: 20px;
        color: #f1faee;
        text-align: center;
        font-size: 34px;
        text-shadow: 3px 3px #b83b45;
    }

    .the-tai-khoan {
        padding: 22px;
        border: 3px solid #2ec4b6;
        background-color: #10172a;
        text-align: center;
    }

    .dong-thong-tin {
        width: 100%;
    }

    .dong-thong-tin div {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 12px;
        align-items: center;
        padding: 14px 0;
        border-bottom: 2px dashed #30363d;
        color: #f1faee;
        text-align: left;
    }

    .dong-thong-tin label {
        font-weight: bold;
    }

    .dong-thong-tin input {
        width: 100%;
        padding: 10px;
        border: 2px solid #2ec4b6;
        border-radius: 5px;
        background-color: #f1faee;
        color: #10172a;
        outline: none;
    }

    .dong-thong-tin input:focus {
        border-color: #ffd166;
    }

    .nut-cap-nhat {
        display: inline-block;
        margin-top: 20px;
        padding: 12px 18px;
        border: 2px solid #ffd166;
        background-color: #e63946;
        color: #fff;
        font-weight: bold;
        text-decoration: none;
        cursor: pointer;
        box-shadow: 4px 4px 0 #7c292f;
    }

    .nut-cap-nhat:hover {
        background-color: #c92f3b;
    }
</style>

<main class="tai-khoan">
    <h1>Cập nhật tài khoản</h1>

    <div class="the-tai-khoan">
        <form action="index.php?page_layout=capNhatTaiKhoan.php" method="POST">

            <div class="dong-thong-tin">
                <div>
                    <label>Họ tên:</label>
                    <input type="text" name="hoTen"
                           value="<?php echo htmlspecialchars($row['ho_ten']); ?>">
                </div>

                <div>
                    <label>Tài khoản:</label>
                    <input type="text" name="taiKhoan"
                           value="<?php echo htmlspecialchars($row['user_name']); ?>">
                </div>

                <div>
                    <label>Email:</label>
                    <input type="email" name="email"
                           value="<?php echo htmlspecialchars($row['email']); ?>">
                </div>

                <div>
                    <label>Ngày sinh:</label>
                    <input type="date" name="ngaySinh"
                           value="<?php echo htmlspecialchars($row['ngay_sinh']); ?>">
                </div>
                <div>
                    <label>Mật khẩu cũ:</label>
                    <input type="password" name="matKhauCu">
                </div>

                <div>
                    <label>Mật khẩu mới:</label>
                    <input type="password" name="matKhauMoi">
                </div>

                <div>
                    <label>Nhập lại mật khẩu mới:</label>
                    <input type="password" name="xacNhanMatKhau">
                </div>
            </div>

            <button type="submit" class="nut-cap-nhat">Cập nhật</button>

        </form>
    </div>
</main>
