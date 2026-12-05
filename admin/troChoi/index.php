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
        div{
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        a.btn{
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a.btn-update{
            display: inline-block;
            padding: 5px 10px;
            background-color: #2196F3;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a.btn-delete{
            display: inline-block;
            padding: 5px 10px;
            background-color: #f44336;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a:hover{
            opacity: 0.8;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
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
            <th>ID</th>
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
                <td><?php echo $row['id']; ?></td>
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