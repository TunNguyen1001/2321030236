<?php
    $id = $_GET['id'];
    $sql ="DELETE FROM `quan_ly_xe_bus` where ma_nhan_dien = '$id'";
    mysqli_query($conn, $sql);
    header("location: index.php?trang=quanlyxe");