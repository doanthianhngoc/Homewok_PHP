
<?php
include("xuly.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Information Login</title>
</head>
<body>

    <form action="index.php" method="post">

        <p>INFORMATION LOGIN</p>

        <label>Fullname:</label>
        <input type="text" name="fullname" placeholder="Nhập fullname" required>
        <br><br>

        <label>Email:</label>
        <input type="email" name="email" placeholder="Nhập email" required>
        <br><br>

        <label>Address:</label>
        <input type="text" name="address" placeholder="Nhập address" required>
        <br><br>

        <button type="submit">Submit</button>

    </form>

    <?php
    if (isset($information)) {
    ?>

        <h3>Thông tin khách hàng:</h3>

        <?php
        echo "Fullname: " . htmlspecialchars($fullname) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Address: " . htmlspecialchars($address) . "<br>";
        ?>

        <a href="customer.php">Click here!</a>

    <?php
    }
    ?>

</body>
</html>
