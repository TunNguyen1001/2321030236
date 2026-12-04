<?php
    if(isset($_POST['tenPhim']) && 
        isset($_POST['thoiLuong']) &&
        isset($_POST['namSanXuat']) &&
        isset($_POST['theLoai']) &&
        isset($_POST['daoDienId'])){
            $tenPhim = $_POST['tenPhim'];
            $thoiLuong = $_POST['thoiLuong'];
            $namSanXuat = $_POST['namSanXuat'];
            $theLoai = $_POST['theLoai'];
            $daoDienId = $_POST['daoDienId'];
            if(!empty($tenPhim) &&
            !empty($thoiLuong) &&
            !empty($namSanXuat) &&
            !empty($theLoai) &&
            !empty($daoDienId)){
                $sql = "INSERT INTO `phim`(`ten_phim`, `thoi_luong`, `nam_san_xuat`, `the_loai`, `dao_dien_id`) VALUES ('$tenPhim','$thoiLuong','$namSanXuat','$theLoai','$daoDienId')";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=phim");
                }
                else{
                    echo "thêm không thành công!";
                }
            }else{
                echo "Vui lòng nhập đầy đủ thông tin!";
            }
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Thêm mới phim</h1>
    <form action="index.php?trang=themmoiphim" method="POST">
        <div>
            <p>Tên phim</p>
            <input name="tenPhim" type="text">
        </div>
        <div>
            <p>Thời lượng</p>
            <input name="thoiLuong" type="text">
        </div>
        <div>
            <p>Năm sản xuất</p>
            <input name="namSanXuat" type="text">
        </div>
        <div>
            <p>Thể loại</p>
            <input name="theLoai" type="text">
        </div>
        <div>
            <p>Đạo diễn</p>
            <input name="daoDienId" type="number">
        </div>
        <div>
           <button>Thêm</button>
        </div>
    </form>
</body>
</html>