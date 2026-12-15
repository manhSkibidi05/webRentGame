<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .noidung{
            width: 900px;
            margin: 40px auto;
        }
        .nhan{
            color: #7c5cf0;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        h1{
            margin: 5px 0 20px;
        }
        .btn-add{
            padding: 12px 18px;
            background-color: #7c5cf0;
            color: white;
            border-radius: 8px;
            margin-bottom: 20px;
            display: inline-block;
            text-decoration: none;
            font-weight: bold;
        }
        table{
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #ddd;
        }
        th{
            text-align: left;
            padding: 14px;
            background-color: #fafafa;
            font-size: 13px;
            color: #666;
        }
        td{
            padding: 14px;
            border-top: 1px solid #eee;
            font-size: 14px;
        }
        .capnhat, .xoa{
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
        }
        .capnhat{
            background-color: #1f2233;
            color: white;
        }
        .xoa{
            background-color: #fdeeee;
            color: #b4343a;
        }
    </style>
</head>
<body>
    <div class="noidung">
        <div class="nhan">Thể loại game</div>
        <h1>Quản lý danh mục</h1>
        <a class="btn-add" href="index.php?page_layout=themdanhmuc.php">Thêm thể loại</a>

        <?php
        $sql = "SELECT * FROM the_loai ORDER BY id DESC";
        $result = mysqli_query($conn,$sql);
        ?>

        <table>
            <tr>
                <th>ID</th>
                <th>Tên thể loại</th>
                <th>Thao tác</th>
            </tr>
            <?php
            while($row = mysqli_fetch_assoc($result))
            {
            ?>
            <tr>
                <td><?php echo $row['id'] ?></td>
                <td><?php echo $row['ten_the_loai'] ?></td>
                <td>
                    <a class="capnhat" href="index.php?page_layout=capnhatdanhmuc.php&id=<?php echo $row['id']?>">Sửa</a>
                    <a class="xoa" href="index.php?page_layout=xoadanhmuc.php&id=<?php echo $row['id']?>">Xóa</a>
                </td>
            </tr>
            <?php
            }
            ?>
        </table>
    </div>
</body>
</html>