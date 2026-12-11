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
    <?php
        $id = $_GET['id'];
        $sql = "SELECT * FROM `tro_choi` WHERE id = '$id'";
        $result = mysqli_query($conn, $sql);
        $tro_choi = mysqli_fetch_assoc($result);

        $sql_TL = "SELECT `ten_the_loai` FROM `tro_choi`
            JOIN `the_loai` ON tro_choi.id_the_loai = the_loai.id
            WHERE tro_choi.id = '$id'";
        $result_TL = mysqli_query($conn, $sql_TL);
        $tro_choi_TL = mysqli_fetch_assoc($result_TL);

    ?>
    <div>
        <h1>Sửa Trò Chơi ID:<?php echo $tro_choi['id'] ?></h1>
    </div>

    <form class="khoi" action="index.php?page_layout=suaTroChoi.php&id=<?php echo $id ?>" method="POST" enctype="multipart/form-data">
        <div>
            <input class="the" type="text" name="tenTC" id="" value="<?php echo $tro_choi['ten_tro_choi'] ?>" placeholder="Tên Game">
        </div>
        <div>
            <textarea class="the" type="text" name="moTa" id="" placeholder="Mô Tả"><?php echo $tro_choi['mo_ta']?></textarea>
        </div>
        <div class="the">
            <p><b>Ảnh hiện tại</b></p>
            <img src="<?php echo $tro_choi['anh_bia'] ?>" width="150">
            <input  type="file" name="fileToUpload" id="" placeholder="Ảnh Bìa">
        </div>
        <div>
            <input class="the" type="number" name="giaThue" id="" value="<?php echo $tro_choi['gia_thue_ngay'] ?>" placeholder="Giá Thuê/Ngày">
        </div>

        <div class="the">
            <select name="theLoai">
                <option value="<?php echo $tro_choi['id_the_loai']; ?>" selected>
                    <?php echo $tro_choi_TL['ten_the_loai']; ?>
                </option>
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

        
        
        <button class="the" type="submit" name="submit">Sửa trò chơi</button>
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
            $anhBia = $tro_choi['anh_bia'];
            
            if(!empty($tenTC) && 
                !empty($moTa) &&
                !empty($giaThue) &&
                !empty($theLoai)
            ){

                // Giữ nguyên ảnh  cũ nếu không chọn ảnh mới
                $anhBia = $tro_choi['anh_bia'];
                $uploadOk = 1;

                // Nếu có chọn ảnh mới thì xử lý upload
                if (!empty($_FILES["fileToUpload"]["name"])) {
        #########Bắt đầu xử lý thêm ảnh
                // Xử lý ảnh
                $target_dir = "troChoi/images/";
                $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                // Kiểm tra xem file ảnh có hợp lệ không
                
                    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
                    if ($check === false) {
                        echo "File không phải là ảnh.";
                        $uploadOk = 0;
                    }
                

                // Kiểm tra nếu file đã tồn tại
                // if (file_exists($target_file)) {
                //     echo "File này đã tồn tại trên hệ thông";
                //     $uploadOk = 2;
                // }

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
                if ($uploadOk == 1) {
                    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                        $anhBia = $target_file;
                    } else {
                        $uploadOk = 0;
                        echo "Tải ảnh thất bại.";
                    }
                }
            }
                //người dùng nhập đủ thông tin
                if ($uploadOk == 1) {
                $sql ="UPDATE `tro_choi` SET 
                `ten_tro_choi`='$tenTC',
                `mo_ta`='$moTa',
                `anh_bia`='$anhBia',
                `gia_thue_ngay`='$giaThue',
                `id_the_loai`='$theLoai' 
                WHERE `id` = '$id'";
                
                $result = mysqli_query($conn,$sql);

            if($result){
                    header("Location:index.php?page_layout=troChoi.php");
                    exit;
            } else {
                echo "Sửa trò chơi thất bại!";
            }
        }
        }   else{
                //người dùng nhập thiếu thông tin
                echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
            }
        }
    ?>
</body>
</html>