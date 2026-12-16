<?php
// Biến lưu thông báo lỗi (nếu có) để hiển thị bên dưới trong phần HTML
$error_msg = "";

// Xử lý thêm trò chơi khi người dùng bấm Submit (Đặt trước mọi mã HTML)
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
    $anhBia = $_FILES['fileToUpload']['name'];

    if (
        !empty($tenTC) &&
        !empty($moTa) &&
        !empty($giaThue) &&
        !empty($theLoai) &&
        !empty($anhBia)
    ) {
        ######### Bắt đầu xử lý thêm ảnh
        $target_dir = "troChoi/images/";
        $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);

        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Kiểm tra xem file ảnh có hợp lệ không
        if (isset($_POST["submit"])) {
            $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
            if ($check === false) {
                $error_msg = "File không phải là ảnh.";
                $uploadOk = 0;
            }
        }

        // Kiểm tra nếu file đã tồn tại
        if ($uploadOk == 1 && file_exists($target_file)) {
            $error_msg = "File này đã tồn tại trên hệ thống.";
            $uploadOk = 0;
        }

        // Cho phép các định dạng file ảnh nhất định
        if (
            $uploadOk == 1 &&
            $imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
            && $imageFileType != "gif" && $imageFileType != "webp"
        ) {
            $error_msg = "Chỉ những file JPG, JPEG, PNG, GIF & WEBP mới được chấp nhận.";
            $uploadOk = 0;
        }
        ######### Kết thúc xử lý ảnh

        if ($uploadOk == 1) {
            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                // Chỉ thêm vào CSDL khi upload ảnh thành công
                $sql = "INSERT INTO `tro_choi`(`ten_tro_choi`, `mo_ta`, `anh_bia`, `gia_thue_ngay`, `id_the_loai`)
                        VALUES ('$tenTC', '$moTa', '$target_file', '$giaThue', '$theLoai')";

                $result = mysqli_query($conn, $sql);

                if ($result) {
                    header("Location: index.php?page_layout=troChoi.php");
                    exit;
                } else {
                    $error_msg = "Thêm trò chơi thất bại!";
                }
            } else {
                $error_msg = "File của bạn chưa được tải lên.";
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
    <title>Thêm Trò Chơi</title>
</head>
<body>
    <div>
        <h1>Thêm Trò Chơi</h1>
    </div>
    <a class="nut-quay-lai" href="index.php?page_layout=troChoi.php">← Quay lại danh sách trò chơi</a>

    <form class="khoi" action="index.php?page_layout=themTroChoi.php" method="POST" enctype="multipart/form-data">
        <?php if (!empty($error_msg)): ?>
            <p style="color: red; margin-top: 0;"><?php echo $error_msg; ?></p>
        <?php endif; ?>

        <div>
            <input class="the" type="text" name="tenTC" placeholder="Tên Game">
        </div>
        <div>
            <textarea class="the" name="moTa" placeholder="Mô Tả"></textarea>
        </div>
        <div>
            <input class="the" type="file" name="fileToUpload" placeholder="Ảnh Bìa">
        </div>
        <div>
            <input class="the" type="number" name="giaThue" placeholder="Giá Thuê/Ngày">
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
</body>
</html>