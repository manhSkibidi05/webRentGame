<?php
$loi = "";
$id = $_GET['id'];
$sql = "SELECT * FROM `nguoi_dung` WHERE `id` = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['user_name']) &&
    isset($_POST['mat_khau']) &&
    isset($_POST['email']) &&
    isset($_POST['ho_ten']) &&
    isset($_POST['ngay_sinh']) &&
    isset($_POST['vai_tro']))
{
    $user_name = $_POST['user_name'];
    $mat_khau  = $_POST['mat_khau'];
    $email     = $_POST['email'];
    $ho_ten    = $_POST['ho_ten'];
    $ngay_sinh = $_POST['ngay_sinh'];
    $vai_tro   = $_POST['vai_tro'];

    if (!empty($user_name) && 
        !empty($mat_khau) && 
        !empty($email) && 
        !empty($ho_ten))
    {
        $sql = "UPDATE `nguoi_dung`
                SET `user_name` = '$user_name',
                    `mat_khau`  = '$mat_khau',
                    `email`     = '$email',
                    `ho_ten`    = '$ho_ten',
                    `ngay_sinh` = '$ngay_sinh',
                    `vai_tro`   = '$vai_tro'
                WHERE `id` = $id";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            header("location:index.php?page_layout=taiKhoan.php");
            exit;
        } else {
            $loi = "Cập nhật thất bại!";
        }
    } else {
        $loi = "Vui lòng nhập đầy đủ thông tin.";
    }

    // Giữ lại dữ liệu vừa nhập nếu bị lỗi
    $row['user_name'] = $user_name;
    $row['mat_khau']  = $mat_khau;
    $row['email']     = $email;
    $row['ho_ten']    = $ho_ten;
    $row['ngay_sinh'] = $ngay_sinh;
    $row['vai_tro']   = $vai_tro;
}
?>



</div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật tài khoản</title>
</head>
<style>
    * { box-sizing: border-box; }
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f6f6fb;
        color: #1a1a2e;
    }
    .container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 30px 24px;
    }
    .back {
        display: inline-block;
        margin-bottom: 28px;
        padding: 8px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        background: #fff;
        color: #374151;
        font-size: 13px;
        font-weight: bold;
        text-decoration: none;
    }
    .back:hover { background: #f3f4f6; color: #1f2937; }
    .eyebrow {
        font-size: 10px;
        font-weight: bold;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: #2563eb;
        margin: 0 0 6px;
    }
    h1 { font-size: 32px; margin: 0 0 20px; }
    .card {
        background: #fff;
        border: 1px solid #e8e8f0;
        border-radius: 16px;
        padding: 20px;
        max-width: 612px;
    }
    .nhan {
        font-size: 11px;
        font-weight: bold;
        margin: 0 0 8px;
    }
    input[type="text"],
    input[type="password"],
    input[type="email"],
    input[type="date"],
    select {
        display: block;
        width: 100%;
        height: 38px;
        padding: 0 12px;
        margin-bottom: 20px;
        border: 1px solid #e3e3ee;
        border-radius: 8px;
        background: #fff;
        font-size: 14px;
    }
    input:focus,
    select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px #e6defd;
    }
    button {
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 0 16px;
        height: 38px;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
    }
    button:hover { background: #1d4ed8; }
    .loi {
        background: #fdecec;
        color: #b42318;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 13px;
        margin-bottom: 20px;
    }
</style>

<body>
    <div class="container">
    <a class="back" href="index.php?page_layout=taiKhoan.php">← Quay lại danh sách tài khoản</a>
    <p class="eyebrow">Tài khoản khách hàng</p>
    <h1>Cập nhật tài khoản</h1>

    <div class="card">
        <?php if ($loi !== "") { ?>
            <div class="loi"><?php echo $loi ?></div>
        <?php } ?>

        <form action="index.php?page_layout=capNhat.php&id=<?php echo $id ?>" method="POST">
            <p class="nhan">Tên đăng nhập</p>
            <input type="text" name="user_name" value="<?php echo $row['user_name'] ?>" required>

            <p class="nhan">Mật khẩu</p>
            <input type="text" name="mat_khau" value="<?php echo $row['mat_khau'] ?>" required>

            <p class="nhan">Email</p>
            <input type="email" name="email" value="<?php echo $row['email'] ?>" required>

            <p class="nhan">Họ tên</p>
            <input type="text" name="ho_ten" value="<?php echo $row['ho_ten'] ?>" required>

            <p class="nhan">Ngày sinh</p>
            <input type="date" name="ngay_sinh" value="<?php echo $row['ngay_sinh'] ?>" required>

            <p class="nhan">Vai trò</p>
            <select name="vai_tro">
                <option value="khach_hang" <?php if ($row['vai_tro'] == 'khach_hang') echo 'selected' ?>>Khách hàng</option>
                <option value="admin" <?php if ($row['vai_tro'] == 'admin') echo 'selected' ?>>Admin</option>
            </select>

            <button type="submit">Cập nhật</button>
        </form>
    </div>
</body>
</html>