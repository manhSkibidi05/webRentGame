<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản trị GameVault</title>
    <style>
        * { 
            box-sizing: border-box; 
        }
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
        .eyebrow {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #7b5cd6;
            margin: 0 0 6px;
        }
        h1 {
            font-size: 32px;
            margin: 0 0 22px;
        }
        .btn-add {
            display: inline-block;
            background-color: #7b5cf5;
            padding: 12px 17px;
            border-radius: 10px;
            color: white;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            margin-bottom: 18px;
        }
        .btn-add:hover { 
            background-color: #6a4be0; 
        }
        .card {
            background: #fff;
            border: 1px solid #e8e8f0;
            border-radius: 14px;
            overflow: hidden;
        }
        table {
            width: 100%;
            font-size: 12px;
        }
        th {
            text-align: left;
            font-size: 11px;
            font-weight: normal;
            color: #666;
            padding: 16px 14px;
            background: #fcfcfe;
        }
        td {
            padding: 14px;
            background: #f6f6fb;
            font-weight: bold;
        }
        td.email, td.ngay_sinh { 
            font-weight: normal; 
        }
        .capnhat, .xoa {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
        }
        .capnhat { 
            background-color: #7b5cf5; 
            color: white; 
        }
        .xoa { 
            background-color: #ece8fd; 
            color: #5a3fc0; 
        }
    </style>
</head>
<body>
<div class="container">
    <p class="eyebrow">Quản lý khách hàng</p>
    <h1>Tài khoản người dùng</h1>

    <a class="btn-add" href="index.php?page_layout=them.php">Thêm tài khoản khách hàng</a>

    <?php
    $sql = "select * from nguoi_dung";
    $result = mysqli_query($conn, $sql);
    ?>

    <div class="card">
        <table>
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Ngày sinh</th>
                <th>Vai trò</th>
                <th>Thao tác</th>
            </tr>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?php echo $row['id'] ?></td>
                <td><?php echo $row['ho_ten'] ?></td>
                <td class="email"><?php echo $row['email'] ?></td>
                <td class="ngay_sinh"><?php echo $row['ngay_sinh'] ?></td>
                <td>
                    <?php
                    if (isset($_SESSION['id']) && $_SESSION['id'] == $row['id']) {
                        echo 'Admin hiện tại';
                    } else {
                        echo $row['vai_tro'];
                    }
                    ?>
                </td>
                <td>
                    <?php if (!isset($_SESSION['id']) || $_SESSION['id'] != $row['id']) { ?>
                        <a href="index.php?page_layout=capNhat.php&id=<?php echo $row['id'] ?>" class="capnhat">Cập nhật</a>
                        <a href="index.php?page_layout=xoa.php&id=<?php echo $row['id'] ?>" class="xoa" onclick="return confirm('Bạn có chắc muốn xóa tài khoản này?')">Xóa</a>
                    <?php } ?>
                </td>
            </tr>
            <?php
            }
            ?>
        </table>
    </div>
</div>
</body>
</html>