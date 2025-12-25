<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สมัครสมาชิก</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f0e6; /* ครีมอ่อน */
            font-family: 'Kanit', sans-serif;
        }
        .card {
            background-color: #fffaf0; /* ขาวอมครีม */
            border: none;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.05);
        }
        .form-label {
            font-weight: 500;
            color: #7a5c40; /* น้ำตาลอ่อน */
        }
        .form-control {
            border: 1px solid #d6c6b8;
            border-radius: 8px;
            background-color: #fffaf0;
        }
        .btn-brown {
            background-color: #a67c52;
            color: white;
            border-radius: 50px;
            padding: 8px 30px;
            font-weight: 500;
            transition: 0.3s;
        }
        .btn-brown:hover {
            background-color: #8c6243;
        }
        h3 {
            color: #7a5c40;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card" style="width: 400px;">
        <h3 class="text-center mb-4">สมัครสมาชิก</h3>
        <form action="add_mem.php" method="post">
            <div class="mb-3">
                <label class="form-label">ชื่อ-นามสกุล</label>
                <input type="text" class="form-control" name="mem_name" placeholder="กรอกชื่อ-นามสกุล" required>
            </div>
            <div class="mb-3">
                <label class="form-label">ชื่อบัญชี</label>
                <input type="text" class="form-control" name="mem_username" placeholder="ตั้งชื่อบัญชี" required>
            </div>
            <div class="mb-3">
                <label class="form-label">รหัสผ่าน</label>
                <input type="password" class="form-control" name="mem_password" placeholder="กรอกรหัสผ่าน" required>
            </div>
            <div class="mb-3">
                <label class="form-label">อีเมล</label>
                <input type="email" class="form-control" name="mem_email" placeholder="example@email.com" required>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-brown">สมัครสมาชิก</button>
            </div>
        </div>
        </form>
    </div>
</div>

</body>
</html>
