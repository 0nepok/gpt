<?php
include "connect.php";

$mem_name = $_POST['mem_name'];
$mem_username = $_POST['mem_username'];
$mem_password = $_POST['mem_password'];
$mem_email = $_POST['mem_email'];

$sql = "INSERT INTO member (mem_name, mem_username, mem_password, mem_email)
        VALUES ('$mem_name','$mem_username','$mem_password','$mem_email')";
$result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ผลการบันทึก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f0e6; font-family: 'Kanit', sans-serif; }
        .card { background-color: #fffaf0; border: none; border-radius: 15px; padding: 30px; box-shadow:0 6px 15px rgba(0,0,0,0.05); text-align:center;}
        .btn-brown { background-color: #a67c52; color: white; border-radius: 50px; padding: 8px 25px; font-weight: 500; transition:0.3s; }
        .btn-brown:hover { background-color: #8c6243; }
        h3 { color: #7a5c40; font-weight: 600; }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card">
        <?php if($result){ ?>
            <h3>บันทึกข้อมูลเรียบร้อย ✅</h3>
            <a href="showMem.php" class="btn btn-brown mt-3">ดูสมาชิก</a>
        <?php }else{ ?>
            <h3>บันทึกข้อมูลไม่สำเร็จ ❌</h3>
            <p><?php echo mysqli_error($con); ?></p>
            <a href="formRegist.php" class="btn btn-brown mt-3">ลองใหม่</a>
        <?php } ?>
    </div>
</div>
</body>
</html>
