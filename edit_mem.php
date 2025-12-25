<?php
include "connect.php";
$mem_id = $_GET['mem_id'];
$sql = "SELECT * FROM member WHERE mem_id='$mem_id'";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขสมาชิก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f0e6; font-family: 'Kanit', sans-serif; }
        .card { background-color: #fffaf0; border: none; border-radius: 15px; padding: 30px; box-shadow:0 6px 15px rgba(0,0,0,0.05); }
        .form-label { font-weight: 500; color: #7a5c40; }
        .form-control { border:1px solid #d6c6b8; border-radius: 8px; background-color:#fffaf0; }
        .btn-brown { background-color: #a67c52; color: white; border-radius: 50px; padding: 8px 25px; font-weight:500; transition:0.3s; }
        .btn-brown:hover { background-color: #8c6243; }
        h3 { color:#7a5c40; font-weight:600; }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card" style="width:400px;">
        <h3 class="mb-4 text-center">แก้ไขสมาชิก</h3>
        <form action="save_mem.php" method="post">
            <input type="hidden" name="mem_id" value="<?php echo $row['mem_id']; ?>">
            <div class="mb-3">
                <label class="form-label">ชื่อ-นามสกุล</label>
                <input type="text" name="mem_name" class="form-control" value="<?php echo $row['mem_name']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">ชื่อบัญชี</label>
                <input type="text" name="mem_username" class="form-control" value="<?php echo $row['mem_username']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">รหัสผ่าน</label>
                <input type="text" name="mem_password" class="form-control" value="<?php echo $row['mem_password']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">อีเมล</label>
                <input type="email" name="mem_email" class="form-control" value="<?php echo $row['mem_email']; ?>" required>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-brown">บันทึกการแก้ไข</button>
                <a href="showMem.php" class="btn btn-brown">ยกเลิก</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
