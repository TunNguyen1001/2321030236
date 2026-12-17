<?php
    if(isset($_POST['tenPhim']) && 
        isset($_POST['thoiLuong']) &&
        isset($_POST['nam']) &&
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
                $sql = "INSERT INTO `phim`(`ten_phim`, `thoi_luong`, `nam_san_xuat`, `gioi_thieu`, `the_loai`, `dao_dien_id`) VALUES ('$tenPhim','$thoiLuong','$nam','$gioiThieu','$theLoai','$daoDienId')";

                if(mysqli_query($conn, $sql)){
                    $phimId = mysqli_insert_id($conn);
                    $sqlTheLoai = "INSERT INTO `phim_the_loai`(`phim_id`, `the_loai_id`) VALUES ('$phimId','$theLoai')";
                    mysqli_query($conn, $sqlTheLoai);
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
            <p>Năm</p>
            <input name="nam" type="number">
        </div>
        <div>
            <p>Giới thiệu</p>
            <textarea name="gioiThieu"></textarea>
        </div>
        <div>
            <p>Thể loại</p>
            <select name="theLoai" id="">
                 <?php
                    $sqlTheLoai = "select * from the_loai";
                    $ketQuaTheLoai = mysqli_query($conn, $sqlTheLoai);
                    while($row = mysqli_fetch_assoc($ketQuaTheLoai)){     
                ?>
                    <option value="<?php echo $row['id'] ?>"><?php echo $row['ten_the_loai'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <p>Đạo diễn</p>
            <select name="daoDienId" id="">
                 <?php
                    $sqlDaoDien = "select * from dao_dien";
                    $ketQuaDaoDien= mysqli_query($conn, $sqlDaoDien);
                    while($row = mysqli_fetch_assoc($ketQuaDaoDien)){     
                ?>
                    <option value="<?php echo $row['id'] ?>"><?php echo $row['ten_dao_dien'] ?></option>
                <?php } ?>
            </select>
        </div>
      
        <div>
           <button>Thêm</button>
        </div>
    </form>
</body>
</html>