
<?php
if (isset($_COOKIE["information"])) {

    $information = $_COOKIE["information"];

    $data = explode("\n", $information);

    $fullname = str_replace("Fullname: ", "", $data[0]);
    $email = str_replace("Email: ", "", $data[1]);
    $address = str_replace("Address: ", "", $data[2]);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Customer</title>
</head>
<body>

    <?php
    if (isset($_COOKIE["information"])) {
    ?>

        <h2>Xin chào bạn: <?php echo htmlspecialchars($fullname); ?></h2>

        <p>Email: <?php echo htmlspecialchars($email); ?></p>

        <p>Address: <?php echo htmlspecialchars($address); ?></p>

    <?php
    } else {
        echo "Không tìm thấy thông tin khách hàng!";
    }
    ?>

    <a href="index.php">Quay lại</a>

</body>
</html>
