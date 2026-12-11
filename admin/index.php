<?php
    session_start();
    include '../config/connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box; 
        }
        nav {
            background-color: #333;
            overflow: hidden;
        }
        nav ul {
            list-style-type: none;
            margin: 0;
            padding: 10px;
        }
        nav ul li {
            float: left;
        }
        nav ul li a {
            display: block;
            color: white;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
        }
        nav ul li a:hover {
            background-color: #111;
        }
    </style>
    <title>Quản trị Game</title>
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php?page_layout=trangChu.php">Trang chủ</a></li>
            <li><a href="index.php?page_layout=taiKhoan.php">Tài khoản</a></li>
            <li><a href="index.php?page_layout=danhmuc.php">Danh mục</a></li>
        </ul>
    </nav>
    <?php 
        if(isset($_GET['page_layout'])) {
            switch($_GET['page_layout']) {
                case 'trangChu.php':
                    include 'trangChu.php';
                    break;
                case 'taiKhoan.php':
                    include './taiKhoan/index.php';
                    break;
                case 'danhmuc.php':
                    include './danhmuc/index.php';
                    break;
                case 'themdanhmuc.php':
                    include './danhmuc/themdanhmuc.php';
                    break;
                case 'capnhatdanhmuc.php':
                    include './danhmuc/capnhatdanhmuc.php';
                    break;
                case 'xoadanhmuc.php':
                    include './danhmuc/xoadanhmuc.php';
                    break;
                default:
                    include 'trangChu.php';
            }
        } else {
            include 'trangChu.php';
        }
    ?>
</body>
</html>