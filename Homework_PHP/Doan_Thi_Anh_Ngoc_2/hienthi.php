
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
    <link rel="stylesheet" href="hienthi.css">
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
