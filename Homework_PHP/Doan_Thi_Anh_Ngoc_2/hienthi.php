
<?php
session_start();
$result = $_SESSION['result'] ?? '';

unset($_SESSION['result']);


if ($result == '') {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả thông báo</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #dbeafe, #ede9fe);
            padding: 20px;
        }

        .result-box {
            width: 100%;
            max-width: 480px;
            background: white;
            padding: 40px 30px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 10px 35px rgba(0,0,0,0.12);
        }

        .icon {
            width: 70px;
            height: 70px;
            line-height: 70px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: #dcfce7;
            color: #16a34a;
            font-size: 35px;
        }

        h1 {
            color: #166534;
            margin-bottom: 15px;
        }

        .message {
            background: #f1f5f9;
            padding: 20px;
            border-radius: 10px;
            color: #334155;
            font-size: 17px;
            overflow-wrap: anywhere;
            margin: 20px 0;
        }

        a {
            display: inline-block;
            padding: 13px 25px;
            background: #4f46e5;
            color: white;
            text-decoration: none;
            border-radius: 9px;
            font-weight: bold;
        }

        a:hover {
            background: #3730a3;
        }
    </style>
</head>

<body>

<div class="result-box">

    <div class="icon">&#10003;</div>

    <h1>Gửi thông báo thành công!</h1>

    <div class="message">
        <?= htmlspecialchars($result) ?>
    </div>

    <a href="index.php">Gửi thông báo khác</a>

</div>

</body>
</html>
