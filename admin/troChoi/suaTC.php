<?php
// 1. Lấy dữ liệu trò chơi hiện tại trước
$id = $_GET['id'];
$sql = "SELECT * FROM `tro_choi` WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$tro_choi = mysqli_fetch_assoc($result);

$sql_TL = "SELECT `ten_the_loai` FROM `tro_choi`
    JOIN `the_loai` ON tro_choi.id_the_loai = the_loai.id
    WHERE tro_choi.id = '$id'";
$result_TL = mysqli_query($conn, $sql_TL);
$tro_choi_TL = mysqli_fetch_assoc($result_TL);

// Biến lưu thông báo lỗi (nếu có) để hiển thị bên dưới trong phần HTML
$error_msg = "";

// 2. Xử lý cập nhật khi người dùng bấm Submit (Phải đặt trước mọi mã HTML)
if (
    isset($_POST['tenTC']) &&
    isset($_POST['moTa']) &&
    isset($_POST['giaThue']) &&
    isset($_POST['theLoai'])
) {
    $tenTC = $_POST['tenTC'];
    $moTa = $_POST['moTa'];
    $giaThue = $_POST['giaThue'];
    $theLoai = $_POST['theLoai'];

    if (!empty($tenTC) && !empty($moTa) && !empty($giaThue) && !empty($theLoai)) {
        // Giữ nguyên ảnh cũ nếu không chọn ảnh mới
        $anhBia = $tro_choi['anh_bia'];
        $uploadOk = 1;

        // Nếu có chọn ảnh mới thì xử lý upload
        if (!empty($_FILES["fileToUpload"]["name"])) {
            $target_dir = "troChoi/images/";
            $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            // Kiểm tra xem file ảnh có hợp lệ không
            $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
            if ($check === false) {
                $error_msg = "File không phải là ảnh.";
                $uploadOk = 0;
            }

            // Cho phép các định dạng file ảnh nhất định
            if (
                $imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
                && $imageFileType != "gif" && $imageFileType != "webp"
            ) {
                $error_msg = "Chỉ những file JPG, JPEG, PNG, GIF & WEBP mới được chấp nhận.";
                $uploadOk = 0;
            }

            if ($uploadOk == 1) {
                if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                    $anhBia = $target_file;
                } else {
                    $uploadOk = 0;
                    $error_msg = "Tải ảnh thất bại.";
                }
            }
        }

        // Tiến hành cập nhật vào CSDL
        if ($uploadOk == 1) {
            $sql = "UPDATE `tro_choi` SET 
                `ten_tro_choi`='$tenTC',
                `mo_ta`='$moTa',
                `anh_bia`='$anhBia',
                `gia_thue_ngay`='$giaThue',
                `id_the_loai`='$theLoai' 
                WHERE `id` = '$id'";

            $result = mysqli_query($conn, $sql);

            if ($result) {
                header("Location: index.php?page_layout=troChoi.php");
                exit;
            } else {
                $error_msg = "Sửa trò chơi thất bại!";
            }
        }
    } else {
        $error_msg = "Vui lòng nhập đầy đủ thông tin";
    }
}
?>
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
        h1 {
            margin: 24px 16px;
            font-size: 26px;
            text-align: center;
        }
        .khoi {
            width: calc(100% - 32px);
            max-width: 560px;
            margin: 24px auto;
            padding: 24px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #fff;
        }
        .khoi > div {
            margin-bottom: 12px;
        }
        .the {
            display: block;
            width: 100%;
            margin: 0;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: #fff;
            color: #1f2937;
            font: inherit;
        }
        .khoi > div.the {
            padding: 0;
            border: 0;
            background: transparent;
        }
        .khoi textarea {
            min-height: 110px;
            resize: vertical;
        }
        .khoi select {
            width: 100%;
            margin-top: 8px;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: #fff;
            color: #1f2937;
            font: inherit;
        }
        .khoi button.the {
            border: 0;
            background: #2563eb;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }
        .khoi button.the:hover {
            background: #1d4ed8;
        }
        .khoi img {
            display: block;
            max-width: 150px;
            height: auto;
            margin: 8px 0;
        }
        .nut-quay-lai {
            display: table;
            margin: 0 auto 8px;
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: #fff;
            color: #374151;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }
        .nut-quay-lai:hover { background: #f3f4f6; color: #1f2937; }
    </style>
    <title>Sửa Trò Chơi</title>
</head>
<body>
    <div>
        <h1>Sửa Trò Chơi ID: <?php echo $tro_choi['id'] ?></h1>
    </div>
    <a class="nut-quay-lai" href="index.php?page_layout=troChoi.php">← Quay lại danh sách trò chơi</a>

    <form class="khoi" action="index.php?page_layout=suaTroChoi.php&id=<?php echo $id ?>" method="POST" enctype="multipart/form-data">
        <?php if (!empty($error_msg)): ?>
            <p style="color: red; margin-top: 0;"><?php echo $error_msg; ?></p>
        <?php endif; ?>

        <div>
            <input class="the" type="text" name="tenTC" value="<?php echo $tro_choi['ten_tro_choi'] ?>" placeholder="Tên Game">
        </div>
        <div>
            <textarea class="the" name="moTa" placeholder="Mô Tả"><?php echo $tro_choi['mo_ta'] ?></textarea>
        </div>
        <div class="the">
            <p><b>Ảnh hiện tại</b></p>
            <img src="<?php echo $tro_choi['anh_bia'] ?>" width="150">
            <input type="file" name="fileToUpload" placeholder="Ảnh Bìa">
        </div>
        <div>
            <input class="the" type="number" name="giaThue" value="<?php echo $tro_choi['gia_thue_ngay'] ?>" placeholder="Giá Thuê/Ngày">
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
</body>
</html>