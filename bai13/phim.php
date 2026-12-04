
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
    </style>
</head>
<body>
    <a href="index.php?trang=themmoiphim">Thêm mới</a>
    <h1>Danh sách phim</h1>
    <table>
        <tr>
            <th>id</th>
            <th>Tên phim</th>
            <th>Thời lượng</th>
            <th>Năm sản xuất</th>
            <th>Thể loại</th>
            <th>Đạo diễn id</th>
            <th>Chức năng</th>
        </tr>
        <?php
            $sql = "select * from phim";
            $ketQua = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($ketQua)){         
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten_phim'] ?></td>
            <td><?php echo $row['thoi_luong'] ?></td>
            <td><?php echo $row['nam_san_xuat'] ?></td>
            <td><?php echo $row['the_loai'] ?></td>
            <td><?php echo $row['dao_dien_id'] ?></td>
            <td>
                <a class="sua" href="index.php?trang=capnhatphim&id=<?php echo $row['id'] ?>">Sửa</a>
                <a class="xoa" href="index.php?trang=xoaphim&id=<?php echo $row['id'] ?>">Xóa</a>
            </td>
        </tr>
        <?php 
            }
        ?>
    </table>
</body>
</html>