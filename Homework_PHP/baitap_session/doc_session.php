<?php
session_start();

if (!isset($_SESSION['ho_ten'], $_SESSION['email'], $_SESSION['ten_dn'])) {
    header('Location: session.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kết quả Session</title>
<style>
body{
  font-family:Arial,sans-serif;
  color:#c00
}
.container{
  width:650px;
  max-width:95%;
  margin:25px auto;
  text-align:center
}
.banner{
  width:100%;
  height:auto;
  display:block;
  margin:15px auto
}
.info{line-height:1.9}
a{
  color:#06c
}
</style>
</head>
<body>
<div class="container">
<h3>Kết quả sau khi nhấn <em>Click here!</em> của trang session</h3>
<img class="banner" src="hinh_4.jpg" alt="Khoa Công nghệ Thông tin">
<div class="info">
Xin chào <strong><?= htmlspecialchars($_SESSION['ho_ten'], ENT_QUOTES, 'UTF-8') ?></strong><br>
Email: <strong><?= htmlspecialchars($_SESSION['email'], ENT_QUOTES, 'UTF-8') ?></strong><br>
Tên đăng nhập: <strong><?= htmlspecialchars($_SESSION['ten_dn'], ENT_QUOTES, 'UTF-8') ?></strong><br>
<a href="session.php">Quay về trang đăng nhập</a>
</div>
</div>
</body>
</html>
