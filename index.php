<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ระบบสมาชิก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f0e6;
            font-family: 'Kanit', sans-serif;
        }
        .card {
            background-color: #fffaf0;
            border: none;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.05);
        }
        .btn-brown {
            background-color: #a67c52;
            color: white;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 500;
            transition: 0.3s;
        }
        .btn-brown:hover {
            background-color: #8c6243;
        }
        h2 {
            color: #7a5c40;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card text-center" style="width: 400px;">
        <h2 class="mb-4">ระบบสมาชิก</h2>
        <div class="d-grid gap-3">
            <a href="formRegist.php" class="btn btn-brown">เพิ่มสมาชิกใหม่</a>
            <a href="showMem.php" class="btn btn-brown">แสดงสมาชิก</a>
        </div>
    </div>
</div>

</body>
</html>
