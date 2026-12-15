<?php
    session_start();
    include '../config/connect.php';

    $message = '';
    $messageType = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username  = trim($_POST['username']);
        $email     = trim($_POST['email']);
        $full_name = trim($_POST['full_name']);
        $ngay_sinh = $_POST['ngay_sinh'];
        $password  = $_POST['password'];

        // 1. Dùng SQL WHERE để kiểm tra trực tiếp username hoặc email đã tồn tại chưa
        $checkSql = "SELECT user_name, email FROM nguoi_dung WHERE user_name = ? OR email = ? LIMIT 1";
        $stmtCheck = $conn->prepare($checkSql);
        $stmtCheck->bind_param("ss", $username, $email);
        $stmtCheck->execute();
        $result = $stmtCheck->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if ($row['user_name'] === $username) {
                $message = 'Username đã tồn tại';
            } else {
                $message = 'Email đã tồn tại';
            }
            $messageType = 'error';
        } else {
            // 2. Nếu không trùng thì mới tiến hành INSERT 
            $vai_tro = 'khach_hang';

            $insertSql = "INSERT INTO nguoi_dung (ho_ten, user_name, email, mat_khau, ngay_sinh, vai_tro) VALUES (?, ?, ?, ?, ?, ?)";
            $stmtInsert = $conn->prepare($insertSql);
            $stmtInsert->bind_param("ssssss", $full_name, $username, $email, $password, $ngay_sinh, $vai_tro);

            if ($stmtInsert->execute()) {
                $message = 'Đăng ký thành công';
                $messageType = 'success';
            } else {
                $message = 'Có lỗi xảy ra: ' . $conn->error;
                $messageType = 'error';
            }
            $stmtInsert->close();
        }
        $stmtCheck->close();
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
        input[type="password"],
        input[type="email"],
        input[type="date"] {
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
        a.btn-login {
            display: inline-block;
            margin-left: 8px;
            padding: 10px 12px;
            border-radius: 6px;
            background: #f3f4f6;
            color: #374151;
            text-decoration: none;
        }
    </style>
    <title>Đăng ký</title>
</head>
<body>
    <h2>Đăng ký</h2>
    <form action="" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username"  required><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>
        <label for="full_name">Họ tên:</label>
        <input type="text" id="full_name" name="full_name" required><br><br>
        <label for="ngay_sinh">Ngày sinh:</label>
        <input type="date" id="ngay_sinh" name="ngay_sinh" required><br><br>
        <input type="submit" value="Đăng ký">
        <a class="btn-login" href="dangNhap.php">Đăng nhập</a>
    </form>
    <?php if ($message !== ''): ?>
        <div class="message <?= htmlspecialchars($messageType) ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>
        
    
</body>
</html>