<?php
$loi = "";

if (isset($_POST['user_name']) &&
    isset($_POST['mat_khau']) &&
    isset($_POST['email']) &&
    isset($_POST['ho_ten']) &&
    isset($_POST['ngay_sinh']))
{
    $user_name = $_POST['user_name'];
    $mat_khau  = $_POST['mat_khau'];
    $email     = $_POST['email'];
    $ho_ten    = $_POST['ho_ten'];
    $ngay_sinh = $_POST['ngay_sinh'];

    if (!empty($user_name) && !empty($mat_khau) && !empty($email) && !empty($ho_ten))
    {
        $sql = "INSERT INTO `nguoi_dung` (`user_name`, `mat_khau`, `email`, `ho_ten`, `ngay_sinh`)
                VALUES ('$user_name', '$mat_khau', '$email', '$ho_ten', '$ngay_sinh')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            header("location:index.php?page_layout=taiKhoan.php");
            exit;
        } else {
            $loi = "Thêm người dùng thất bại!";
        }
    } else {
        $loi = "Vui lòng nhập đầy đủ thông tin.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm tài khoản</title>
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
    p {
        display: block;
        font-size: 11px;
        font-weight: bold;
        margin: 0 0 8px;
    }
    input[type="text"],
    input[type="password"],
    input[type="email"],
    input[type="date"] {
        width: 100%;
        height: 38px;
        padding: 0 12px;
        border: 1px solid #e3e3ee;
        border-radius: 8px;
        background: #fff;
        font-size: 14px;
        margin-bottom: 20px;
    }
    input:focus {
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
    <h1>Thêm tài khoản</h1>

    <div class="card">
        <?php if ($loi !== "") { ?>
            <div class="loi"><?php echo htmlspecialchars($loi) ?></div>
        <?php } ?>

        <form action="index.php?page_layout=them.php" method="POST">
            <p>Tên đăng nhập</p>
            <input type="text" id="user_name" name="user_name" >

            <p>Mật khẩu</p>
            <input type="password" id="mat_khau" name="mat_khau" >

            <p>Email</p>
            <input type="email" id="email" name="email" >

            <p>Họ tên</p>
            <input type="text" id="ho_ten" name="ho_ten" >

            <p>Ngày sinh</p>
            <input type="date" id="ngay_sinh" name="ngay_sinh" >

            <button type="submit">Tạo tài khoản</button>
        </form>
    </div>
</body>
</html>


