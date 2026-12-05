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
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
            height: 100vh;
        }
        h2{
            text-align:center;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        input[type="text"], input[type="password"], input[type="email"], input[type="date"] {
            /* width: 100%; */
            padding: 10px;
            margin: 5px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .message {
            margin-top: 15px;
            padding: 10px 15px;
            border-radius: 4px;
            font-weight: bold;
        }
        .success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        .error {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
        a.btn-login {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 20px;
            background-color: #007BFF;
            color: white;
            text-decoration: none;
            border-radius: 4px;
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