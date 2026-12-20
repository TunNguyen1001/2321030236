<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
      <style>
        table{
            width: 100%;
        }
        tr,th,td{
            border: 1px solid black;
        }

        a{
            text-decoration: none;
        }

        .xoa{
            color: red;
        }

        img{
            width: 50%;
        }
    </style>
</head>
<body>
    <a href="index.php?trang=themmoixebus">Thêm mới</a>
    <h1>Danh sách xe buýt</h1>
    <table>
        <tr>
            <th>Mã nhận diện</th>
            <th>Tên xe</th>
            <th>Khu vực phục vụ</th>
            <th>Thông tin hoạt động</th>
            <th>Thời gian tạo</th>
            
            <th>Chức năng</th>
        </tr>
         <?php
            $sql = "select * from quan_ly_xe_bus";
            $ketQua = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($ketQua)){         
        ?>
        <tr>
            <td><?php echo $row['ma_nhan_dien'] ?></td>
            <td><?php echo $row['ten_xe'] ?></td>
            <td><?php echo $row['khu_vuc_phuc_vu'] ?></td>
            <td><?php echo $row['thong_tin_hoat_dong'] ?></td>
            <td><?php echo $row['thoi_gian_tao'] ?></td>
            <td>
                <a href="index.php?trang=capnhatxebus&id=<?php echo $row['ma_nhan_dien'] ?>">Cập nhật</a>
                <a class="xoa" href="index.php?trang=xoaxebus&id=<?php echo $row['ma_nhan_dien'] ?>">Xóa</a>
            </td>
        </tr>
        <?php 
            }
        ?>
    </table>
</body>
</html>