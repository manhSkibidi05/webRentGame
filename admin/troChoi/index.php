<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            background: #f8fafc;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }
        div{
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            max-width: 1200px;
            margin: 24px auto;
            padding: 0 24px;
        }
        h1 {
            font-size: 26px;
        }
        a.btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 6px;
            background: #2563eb;
            color: #fff;
            text-decoration: none;
        }
        a.btn-update,
        a.btn-delete {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 5px;
            background: #f3f4f6;
            color: #374151;
            text-decoration: none;
        }
        a.btn-update:hover {
            background: #6ee68c;
            color : #fff;
        }
        a.btn-delete:hover {
            background: #ef4444;
            color: #fff;
        }
        a:hover {
            opacity: 0.8;
        }
        table {
            width: calc(100% - 48px);
            max-width: 1200px;
            margin: 0 auto 32px;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }
        th {
            background: #f3f4f6;
            color: #374151;
        }
        td img {
            max-width: 100px;
            height: auto;
            border-radius: 6px;
        }
        @media (max-width: 700px) {
            div {
                align-items: flex-start;
                flex-direction: column;
            }
            table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Danh sách Trò Chơi</h1>
        <a class="btn" href="index.php?page_layout=themTroChoi.php">Thêm Trò chơi</a>
    </div>
    <table>
        <tr>
            <th>Thể loại</th>
            <th>Game Name</th>
            <th>Ảnh bìa</th>
            <th>Mô tả</th>
            <th>Giá thuê / Ngày</th>
            <th>Hành động</th>
        </tr>
        <tr>
            <?php
                $sql = "SELECT 
                            tc.id,
                            tc.ten_tro_choi,
                            tc.mo_ta,
                            tc.anh_bia,
                            tc.gia_thue_ngay,
                            tl.ten_the_loai
                        FROM tro_choi tc
                        JOIN the_loai tl
                        ON tc.id_the_loai = tl.id
                        ";
                $result = mysqli_query($conn,$sql);
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
            ?>
            <tr>
                <td><?php echo $row['ten_the_loai']; ?></td>
                <td><?php echo $row['ten_tro_choi']; ?></td>
                <td><img src="<?php echo $row['anh_bia'] ?>" width="150"></td>
                <td><?php echo $row['mo_ta']; ?></td>
                <td><?php echo $row['gia_thue_ngay']; ?></td>
                <td>
                    <a class="btn-update" href="index.php?page_layout=suaTroChoi.php&id=<?php echo $row['id']; ?>">Sửa</a> |
                    <a class="btn-delete" href="index.php?page_layout=xoaTroChoi.php&id=<?php echo $row['id']; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa game này?')">Xóa</a>
                </td>
            </tr>
            
            <?php
                    }
                } else {
                    echo "<tr><td colspan='5'>No accounts found</td></tr>";
                }
            ?>
        </tr>
    </table>
    <!-- chuyển trang -->

</body>
</html>