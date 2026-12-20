<?php
    $id = $_GET['id'];
    $sqlPhim = "select * from quan_ly_xe_bus where ma_nhan_dien = $id";
    // echo $sqlPhim;
    $ketQua = mysqli_query($conn, $sqlPhim);
    $phim = mysqli_fetch_assoc($ketQua);
    if(isset($_POST['maNhanDien']) &&
        isset($_POST['tenXe']) && 
        isset($_POST['khuVucPhucVu']) &&
        isset($_POST['thongTinHoatDong']) &&
        isset($_POST['thoiGianTao'])){
            $maNhanDien = $_POST['maNhanDien'];
            $tenXe = $_POST['tenXe'];
            $khuVucPhucVu = $_POST['khuVucPhucVu'];
            $thongTinHoatDong = $_POST['thongTinHoatDong'];
            $thoiGianTao = $_POST['thoiGianTao'];
            if(!empty($tenXe) &&
            !empty($khuVucPhucVu) &&
            !empty($thongTinHoatDong) &&
            !empty($thoiGianTao)){
                $sql = "UPDATE `quan_ly_xe_bus` SET `ma_nhan_dien`='$maNhanDien',`ten_xe`='$tenXe',`khu_vuc_phuc_vu`='$khuVucPhucVu',`thong_tin_hoat_dong`='$thongTinHoatDong',`thoi_gian_tao`='$thoiGianTao' WHERE `ma_nhan_dien`='$id'";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=quan_ly_xe_bus");
                }
                else{
                    echo "cập nhật không thành công!";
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
    <?php
        
    ?>
    <h1>Cập nhật xe buýt</h1>
    <form action="index.php?trang=capnhatxebus&id=<?php echo $id ?>" method="POST">
        <div>
            <p>Mã nhận diện</p>
            <input name="maNhanDien" value="<?php echo $phim['ma_nhan_dien'] ?>" type="text">
        </div>
        <div>
            <p>Tên xe</p>
            <input name="tenXe" value="<?php echo $phim['ten_xe'] ?>" type="text">
        </div>
        <div>
            <p>Khu vực phục vụ</p>
            <input name="khuVucPhucVu" value="<?php echo $phim['khu_vuc_phuc_vu'] ?>" type="text">
        </div>
        <div>
            <p>Thông tin hoạt động</p>
            <input name="thongTinHoatDong" value="<?php echo $phim['thong_tin_hoat_dong'] ?>" type="text">
        </div>
        <div>
            <p>Thời gian tạo</p>
            <input name="thoiGianTao" value="<?php echo $phim['thoi_gian_tao'] ?>" type="text">
        </div>
        <div>
          
        <div>
           <button>Cập nhật</button>
        </div>
    </form>
</body>
</html>