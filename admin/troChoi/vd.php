<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

</head>
<body>
<?php

$id = $_GET['id'];

$sql = "SELECT * FROM `phim` WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$phim = mysqli_fetch_assoc($result);

$sql_p_tl = "SELECT the_loai_id FROM `phim_the_loai` WHERE phim_id = '$id'";
$result_p_tl = mysqli_query($conn, $sql_p_tl);
$phim_tl = mysqli_fetch_assoc($result_p_tl);
$current_theloai_id = $phim_tl ? $phim_tl['the_loai_id'] : '';

$sql_tl = "SELECT * FROM `the_loai`";
$result_tl = mysqli_query($conn, $sql_tl);

$sql_dd = "SELECT * FROM `dao_dien`";
$result_dd = mysqli_query($conn, $sql_dd);

if (
    isset($_POST['tenPhim']) &&
    isset($_POST['quocGia']) &&
    isset($_POST['daoDien']) &&
    isset($_POST['theLoai']) &&
    isset($_POST['nam']) &&
    isset($_POST['doTuoi']) &&
    isset($_POST['moTa']) &&
    isset($_POST['trailer'])
) {
    $tenPhim = $_POST['tenPhim'];
    $quocGia = $_POST['quocGia'];
    $daoDien = $_POST['daoDien'];
    $theLoai = $_POST['theLoai'];
    $nam     = $_POST['nam'];
    $doTuoi  = $_POST['doTuoi'];
    $moTa    = $_POST['moTa'];
    $trailer = $_POST['trailer'];

    if (
        !empty($tenPhim) &&
        !empty($quocGia) &&
        !empty($daoDien) &&
        !empty($theLoai) &&
        !empty($nam) &&
        !empty($doTuoi) &&
        !empty($moTa) &&
        !empty($trailer)
    ) {
        // Giữ nguyên ảnh poster cũ nếu người dùng không chọn ảnh mới
        $poster_url = $phim['poster_url'];
        $uploadOk = 1;

        // Nếu người dùng có chọn ảnh mới thì xử lý upload
        if (!empty($_FILES["fileToUpload"]["name"])) {
            $target_dir = "upload/";
            $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
            if ($check === false) {
                echo "File không phải là ảnh.";
                $uploadOk = 0;
            }

            // Kiểm tra kích thước file
            // if ($_FILES["fileToUpload"]["size"] > 500000) {
            //     echo "File quá lớn";
            //     $uploadOk = 0;
            // }

            // Cho phép các định dạng file ảnh nhất định
            if (
                $imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
                && $imageFileType != "gif"
            ) {
                echo "Chỉ những file JPG, JPEG, PNG & GIF mới được chấp nhận.";
                $uploadOk = 0;
            }

            if ($uploadOk == 1) {
                if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                    $poster_url = $target_file;
                } else {
                    $uploadOk = 0;
                    echo "Tải ảnh thất bại.";
                }
            }
        }

        if ($uploadOk == 1) {
            $sql_update = "UPDATE `phim` 
                           SET `ten_phim` = '$tenPhim',
                               `quoc_gia` = '$quocGia',
                               `dao_dien_id` = '$daoDien',
                               `nam` = '$nam',
                               `do_tuoi` = '$doTuoi',
                               `mo_ta` = '$moTa',
                               `trailer` = '$trailer',
                               `poster_url` = '$poster_url'
                           WHERE id = '$id'";
            $result_update = mysqli_query($conn, $sql_update);

            if ($phim_tl) {
                $sql_update_tl = "UPDATE `phim_the_loai` SET `the_loai_id` = '$theLoai' WHERE `phim_id` = '$id'";
            } else {
                $sql_update_tl = "INSERT INTO `phim_the_loai` (`phim_id`, `the_loai_id`) VALUES ('$id', '$theLoai')";
            }
            $result_update_tl = mysqli_query($conn, $sql_update_tl);

            if ($result_update && $result_update_tl) {
                header("Location: index.php?page_layout=phim");
                exit();
            } else {
                echo "<p style='color: red; text-align: center;'>Lỗi SQL: " . mysqli_error($conn) . "</p>";
            }
        }
    } else {
        echo "<p style='color: red; text-align: center;'>Vui lòng nhập đầy đủ thông tin</p>";
    }
}
?>

    
<h1>Cập nhật phim</h1>
    
    <form class="khoi" action="index.php?page_layout=capnhatphim&id=<?php echo $id ?>" method="POST" enctype="multipart/form-data">
        <div class="the">
            <p><b>Tên Phim</b></p>
            <input type="text" name="tenPhim" value="<?php echo $phim['ten_phim'] ?>" placeholder="Tên phim">
        </div>

        <div class="the">
            <p><b>Quốc Gia</b></p>
            <input type="text" name="quocGia" value="<?php echo $phim['quoc_gia'] ?>" placeholder="Quốc Gia">
        </div>

        <div class="the">
            <p><b>Đạo Diễn</b></p>
            <select name="daoDien">
                <option value="">Chọn đạo diễn</option>
                <?php
                while ($dd = mysqli_fetch_assoc($result_dd)) {
                    $selected = ($dd['id'] == $phim['dao_dien_id']) ? 'selected' : '';
                ?>
                    <option value="<?php echo $dd['id'] ?>" <?php echo $selected ?>>
                        <?php echo $dd['ho_ten'] ?>
                    </option>
                <?php
                }
                ?>
            </select>
        </div>

        <div class="the">
            <p><b>Thể loại</b></p>
            <select name="theLoai">
                <option value="">Chọn thể loại</option>
                <?php
                while ($tl = mysqli_fetch_assoc($result_tl)) {
                    $selected = ($tl['id'] == $current_theloai_id) ? 'selected' : '';
                ?>
                    <option value="<?php echo $tl['id'] ?>" <?php echo $selected ?>>
                        <?php echo $tl['ten_the_loai'] ?>
                    </option>
                <?php
                }
                ?>
            </select>
        </div>

        <div class="the">
            <p><b>Năm SX</b></p>
            <input type="date" name="nam" value="<?php echo date('Y-m-d', strtotime($phim['nam'])) ?>">
        </div>

        <div class="the">
            <p><b>Độ tuổi</b></p>
            <input type="number" name="doTuoi" value="<?php echo $phim['do_tuoi'] ?>" placeholder="Độ tuổi">
        </div>

        <div class="the">
            <p><b>Mô tả</b></p>
            <input type="text" name="moTa" value="<?php echo $phim['mo_ta'] ?>" placeholder="Mô tả">
        </div>

        <div class="the">
            <p><b>Trailer</b></p>
            <input type="text" name="trailer" value="<?php echo $phim['trailer'] ?>" placeholder="Trailer">
        </div>

        <div class="the">
            <p><b>Poster hiện tại</b></p>
            <?php if (!empty($phim['poster_url'])) { ?>
                <img src="<?php echo $phim['poster_url'] ?>" alt="Poster" width="100" style="display: block; margin-bottom: 8px;">
            <?php } ?>
            <input type="file" name="fileToUpload">
        </div>

        <div>
            <button class="the">Cập nhật phim</button>
        </div>
    </form>
</body>
</html>