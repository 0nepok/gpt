<?php
include "connect.php";
$sql = "SELECT * FROM member";
$result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สมาชิกทั้งหมด</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f0e6; font-family: 'Kanit', sans-serif; }
        .card { background-color: #fffaf0; border: none; border-radius: 15px; padding: 30px; box-shadow:0 6px 15px rgba(0,0,0,0.05); }
        .table thead { background-color: #a67c52; color: white; }
        .btn-brown { background-color: #a67c52; color: white; border-radius: 50px; padding: 5px 15px; font-weight: 500; transition:0.3s; }
        .btn-brown:hover { background-color: #8c6243; }
        h3 { color: #7a5c40; font-weight: 600; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="card">
        <h3 class="mb-4 text-center">สมาชิกทั้งหมด</h3>
        <table class="table table-bordered table-hover text-center">
            <thead>
                <tr>
                    <th>ลำดับ</th>
                    <th>ชื่อ-นามสกุล</th>
                    <th>ชื่อบัญชี</th>
                    <th>รหัสผ่าน</th>
                    <th>อีเมล</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
            <?php $i=1; while($row=mysqli_fetch_assoc($result)){ ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $row['mem_name']; ?></td>
                    <td><?php echo $row['mem_username']; ?></td>
                    <td><?php echo $row['mem_password']; ?></td>
                    <td><?php echo $row['mem_email']; ?></td>
                    <td>
                        <a href="edit_mem.php?mem_id=<?php echo $row['mem_id']; ?>" class="btn btn-brown btn-sm">แก้ไข</a>
                        <a href="del_mem.php?mem_id=<?php echo $row['mem_id']; ?>" class="btn btn-brown btn-sm" onclick="return confirm('ยืนยันการลบ?');">ลบ</a>
                    </td>
                </tr>
            <?php $i++; } ?>
            </tbody>
        </table>
        <div class="text-center mt-3">
            <a href="index.php" class="btn btn-brown">กลับหน้าแรก</a>
        </div>
    </div>
</div>
</body>
</html>
