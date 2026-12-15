<?php
$id = $_GET['id'];

if (isset($_SESSION['id']) && $_SESSION['id'] == $id) {
    header("location:index.php?page_layout=taiKhoan.php");
    exit;
}

$sql = "DELETE FROM `nguoi_dung` WHERE `id` = $id";
$result = mysqli_query($conn, $sql);

if ($result) {
    header("location:index.php?page_layout=taiKhoan.php");
    exit;
} else {
    echo "<p style='color:red'>Xóa thất bại!</p>";
}
?>