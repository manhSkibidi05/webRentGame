<?php
    $id = $_GET['id'];
    $sql = "DELETE FROM `tro_choi` WHERE id = '$id'";
    mysqli_query($conn,$sql);
    header("Location:index.php?page_layout=troChoi.php");
?>