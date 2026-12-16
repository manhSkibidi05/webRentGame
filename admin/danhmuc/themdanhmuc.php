<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .noidung{
            width: 700px;
            margin: 30px auto;
        }
        .quaylai{
            display: inline-block;
            margin-bottom: 16px;
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            color: #374151;
            background: #fff;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }
        .quaylai:hover { background: #f3f4f6; color: #1f2937; }
        .nhan{
            color: #2563eb;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 25px;
        }
        h1{
            margin: 5px 0 20px;
        }
        .khoi{
            background-color: white;
            border: 1px solid #e5e5ee;
            border-radius: 12px;
            padding: 24px;
        }
        .khoi label{
            font-size: 12px;
            font-weight: bold;
        }
        .i-text input{
            width: 100%;
            padding: 12px;
            margin: 8px 0 20px;
            border: 1px solid #e5e5ee;
            border-radius: 8px;
            box-sizing: border-box;
        }
        button{
            padding: 12px 18px;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
        }
        button:hover{
            background-color: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="noidung">
        <a class="quaylai" href="index.php?page_layout=danhmuc.php">← Quay lại danh mục</a>
        <div class="nhan">Danh mục</div>
        <h1>Thêm thể loại</h1>

        <form class="khoi" action="index.php?page_layout=themdanhmuc.php" method="POST">
            <div class="i-text">
                <label>Tên thể loại</label>
                <input type="text" name="tenTheLoai">
            </div>
            <button>Thêm thể loại</button>
        </form>

        <?php
            if(isset($_POST['tenTheLoai']))
            {
                $tenTheLoai = $_POST['tenTheLoai'];

                if(!empty($tenTheLoai)){
                    //người dùng nhập đủ thông tin
                    $sql="INSERT INTO `the_loai`(`ten_the_loai`) VALUES ('$tenTheLoai') ";

                    $result=mysqli_query($conn,$sql);
                    if($result){
                        header("Location:index.php?page_layout=danhmuc.php");
                        exit;
                    }else{
                        echo "Thêm thể loại thất bại!";
                    }
                }
                else{
                    //người dùng nhập thiếu thông tin
                    echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
                }
            }
        ?>
    </div>
</body>
</html>