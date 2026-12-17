<?php
    $id = $_GET['id'];
    $sqlPhim = "select * from phim where id = $id";
    // echo $sqlPhim;
    $ketQua = mysqli_query($conn, $sqlPhim);
    $phim = mysqli_fetch_assoc($ketQua);
    if(isset($_POST['tenPhim']) && 
        isset($_POST['thoiLuong']) &&
        isset($_POST['nam']) &&
        isset($_POST['gioiThieu']) &&
        isset($_POST['theLoai']) &&
        isset($_POST['daoDienId'])){
            $tenPhim = $_POST['tenPhim'];
            $thoiLuong = $_POST['thoiLuong'];
            $nam = $_POST['nam'];
            $gioiThieu = $_POST['gioiThieu'];
            $theLoai = $_POST['theLoai'];
            $daoDienId = $_POST['daoDienId'];
            if(!empty($tenPhim) &&
            !empty($thoiLuong) &&
            !empty($nam) &&
            !empty($gioiThieu) &&
            !empty($theLoai) &&
            !empty($daoDienId)){
                $sql = "UPDATE `phim` 
                SET `ten_phim`='$tenPhim',`thoi_luong`='$thoiLuong',`nam_san_xuat`='$nam',`gioi_thieu`='$gioiThieu',`the_loai`='$theLoai',`dao_dien_id`='$daoDienId' 
                WHERE `id`='$id'";

                if(mysqli_query($conn, $sql)){
                    $sqlTheLoai = "UPDATE `phim_the_loai` SET `the_loai_id`='$theLoai' WHERE `phim_id`='$id'";
                    mysqli_query($conn, $sqlTheLoai);
                    header("location: index.php?trang=phim");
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
    <h1>Cập nhật phim</h1>
    <form action="index.php?trang=capnhatphim&id=<?php echo $id ?>" method="POST">
        <div>
            <p>Tên phim</p>
            <input name="tenPhim" value="<?php echo $phim['ten_phim'] ?>" type="text">
        </div>
        <div>
            <p>Thời lượng</p>
            <input name="thoiLuong" value="<?php echo $phim['thoi_luong'] ?>" type="text">
        </div>
        <div>
            <p>Năm sản xuất</p>
            <input name="nam" value="<?php echo $phim['nam_san_xuat'] ?>" type="text">
        </div>
        <div>
            <p>Giới thiệu</p>
            <textarea name="gioiThieu"><?php echo $phim['gioi_thieu'] ?></textarea>
        </div>
        <div>
            <p>Thể loại</p>
            <input name="theLoai" value="<?php echo $phim['the_loai'] ?>" type="text">
        </div>
        <div>
            <p>Đạo diễn</p>
            <input name="daoDienId" value="<?php echo $phim['dao_dien_id'] ?>" type="text">
        </div>
        <div>
           <button>Cập nhật</button>
        </div>
    </form>
</body>
</html>