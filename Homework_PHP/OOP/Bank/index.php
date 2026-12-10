
<?php
session_start();

if (!isset($_SESSION["balance"])) {
    $_SESSION["balance"] = 0;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Website bán áo dài</title>
</head>
<body>

<h1>WEBSITE BÁN ÁO DÀI</h1>

<h3>Số dư tài khoản:
    <?= number_format($_SESSION["balance"]) ?> VNĐ
</h3>

<hr>

<h2>1. Thanh toán đơn hàng</h2>

<form action="xuly.php" method="POST">

    <input type="hidden" name="action" value="payment">

    <label>Số tiền thanh toán:</label>
    <input type="number" name="amount" min="1" required>

    <br><br>

    <label>Phương thức thanh toán:</label>

    <select name="method" required>
        <option value="cod">Thanh toán khi nhận hàng</option>
        <option value="bank">Chuyển khoản</option>
        <option value="wallet">Ví điện tử</option>
    </select>

    <br><br>

    <button type="submit">Thanh toán</button>

</form>

<hr>

<h2>2. Nạp tiền vào tài khoản</h2>

<form action="xuly.php" method="POST">

    <input type="hidden" name="action" value="deposit">

    <label>Số tiền muốn nạp:</label>
    <input type="number" name="amount" min="1" required>

    <br><br>

    <button type="submit">Nạp tiền</button>

</form>

</body>
</html>
