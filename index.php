<?php
// index.php - file test PHP cơ bản

// Thiết lập charset
header("Content-Type: text/html; charset=UTF-8");

// Lấy thời gian hiện tại
date_default_timezone_set("Asia/Ho_Chi_Minh");
$now = date("d/m/Y H:i:s");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Test PHP</title>
    <h1>Phạm Anh Dũng _ Ca cuối</h1>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .box {
            max-width: 500px;
            margin: 80px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        h1 {
            color: #2ecc71;
            margin-bottom: 10px;
        }
        p {
            color: #333;
            font-size: 16px;
        }
        .time {
            margin-top: 15px;
            color: #555;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="box">
    <h1>✅ PHP chạy OK</h1>
    <p>Project test PHP đơn giản</p>
    <div class="time">
        Thời gian hiện tại: <strong><?php echo $now; ?></strong>
    </div>
</div>

</body>
</html>
