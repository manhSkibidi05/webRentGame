<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        div {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .khoi {
            display: block;
            margin: 0 auto;
            width: min(100%, 580px);
            background-color: ;
            padding: 20px;
            border: 1px solid gray;
            border-radius: 10px;
        }
        .the {
            display: block;
            width: 100%;
            margin: 8px auto;
            border: 1px solid gray;
            border-radius: 6px;
            padding: 10px 12px;
            background-color:;
        }
    </style>
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Thêm Trò Chơi</h1>
    </div>

    <form class="khoi" action="index.php?page_layout=themTroChoi.php" method="POST" enctype="multipart/form-data">
        <div>
            <input class="the" type="text" name="tenTC" id="" placeholder="Tên Game">
        </div>
        <div>
            <textarea class="the" type="text" name="moTa" id="" placeholder="Mô Tả"></textarea>
        </div>
        <div>
            <input class="the" type="file" name="fileToUpload" id="" placeholder="Ảnh Bìa">
        </div>
        <div>
            <input class="the" type="number" name="giaThue" id="" placeholder="Giá Thuê/Ngày">
        </div>
        <div class="the">
            <select name="theLoai">
                <option value="">Chọn thể loại</option>
                <?php
                    $sqlTheLoai = "SELECT * FROM `the_loai`";
                    $resultTheLoai = mysqli_query($conn, $sqlTheLoai);
                    while ($rowTL = mysqli_fetch_assoc($resultTheLoai)) {
                ?>
                    <option value="<?php echo $rowTL['id']; ?>">
                        <?php echo $rowTL['ten_the_loai']; ?>
                    </option>
                <?php
                    }
                ?>
            </select>
        </div>
        
        <button class="the" type="submit" name="submit">Thêm trò chơi</button>
    </form>

    <?php
        if(isset($_POST['tenTC']) && 
           isset($_POST['moTa']) && 
           isset($_POST['giaThue']) &&
           isset($_POST['theLoai'])  )
        {
            $tenTC = $_POST['tenTC'];
            $moTa = $_POST['moTa'];
            $giaThue = $_POST['giaThue'];
            $theLoai = $_POST['theLoai'];
            $anhBia = $_FILES['fileToUpload']['name'];
            
            if(!empty($tenTC) && 
                !empty($moTa) &&
                !empty($giaThue) &&
                !empty($theLoai) && 
                !empty($anhBia)
                ){

        #########Bắt đầu xử lý thêm ảnh
                // Xử lý ảnh
                $target_dir = "troChoi/images/";
                $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);

                $uploadOk = 1;
                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                // Kiểm tra xem file ảnh có hợp lệ không
                if(isset($_POST["submit"])) {
                    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
                    if($check !== false) {
                        $uploadOk = 1;
                    } else {
                        echo "File không phải là ảnh.";
                        $uploadOk = 0;
                    }
                }

                // Kiểm tra nếu file đã tồn tại
                if (file_exists($target_file)) {
                    echo "File này đã tồn tại trên hệ thông";
                    $uploadOk = 2;
                }

                // Kiểm tra kích thước file
                // if ($_FILES["fileToUpload"]["size"] > 500000) {
                //     echo "File quá lớn";
                //     $uploadOk = 0;
                // }

                // Cho phép các định dạng file ảnh nhất định
                if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
                && $imageFileType != "gif" && $imageFileType != "webp") {
                    echo "Chỉ những file JPG, JPEG, PNG, GIF & WEBP mới được chấp nhận.";
                    $uploadOk = 0;
                }
                
                #########Kết thúc xử lý ảnh
                if($uploadOk == 0){
                    echo "File của bạn chưa được tải lên";
                }
                else{
                    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                 
                    }
                }

                //người dùng nhập đủ thông tin
                $sql ="INSERT INTO `tro_choi`(`ten_tro_choi`, `mo_ta`, `anh_bia`, `gia_thue_ngay`, `id_the_loai`)
                                         VALUES ('$tenTC','$moTa','$target_file','$giaThue','$theLoai')";
                
                $result = mysqli_query($conn,$sql);

            if($result){
                    header("Location:index.php?page_layout=troChoi.php");
                    exit;
            } else {
                echo "Thêm trò chơi thất bại!";
            }
            }
            else{
                //người dùng nhập thiếu thông tin
                echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
            }
        }
    ?>
</body>
</html>