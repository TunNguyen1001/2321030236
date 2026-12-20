<?php
    if(
        isset($_POST['maNhanDien']) &&
        isset($_POST['tenXe']) && 
        isset($_POST['khuVucPhucVu']) &&
        isset($_POST['thongTinHoatDong']) &&
        isset($_POST['thoiGianTao']) &&
        isset($_POST['chucNang'])){
            $maNhanDien = $_POST['maNhanDien'];
            $tenXe = $_POST['tenXe'];
            $khuVucPhucVu = $_POST['khuVucPhucVu'];
            $thongTinHoatDong = $_POST['thongTinHoatDong'];
            $thoiGianTao = $_POST['thoiGianTao'];
            if(!empty($tenXe) &&
            !empty($khuVucPhucVu) &&
            !empty($thongTinHoatDong) &&
            !empty($thoiGianTao)){
            
                $sql = "INSERT INTO `quan_ly_xe_bus`(`ma_nhan_dien`, `ten_xe`, `khu_vuc_phuc_vu`, `thong_tin_hoat_dong`, `thoi_gian_tao`, `chuc_nang`) VALUES ('$maNhanDien','$tenXe','$khuVucPhucVu','$thongTinHoatDong','$thoiGianTao','$chucNang')";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=quanlyxe");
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
    <h1>Thêm mới xe buýt</h1>
    <form action="index.php?trang=themmoixebus" method="POST">
        <div>
            <p>Tên xe</p>
            <input name="tenXe" type="text">
        </div>
        <div>
            <p>Khu vực phục vụ</p>
            <input name="khuVucPhucVu" type="text">
        </div>
        <div>
            <p>Thông tin hoạt động</p>
            <input name="thongTinHoatDong" type="text">
        </div>
        <div>
            <p>Thời gian tạo</p>
            <input name="thoiGianTao" type="text">
        </div>
        
            
      
        <div>
           <button>Thêm</button>
        </div>
    </form>
</body>
</html>