<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<?php
include 'hello.php';
?>
<body>

    <form action="index.php" method="post" name="helloForm">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name">

        <input type="submit" value="Submit">

        <p>KQ:
            <?php
            chao($ten);
            ?>
        </p>
    </form>

</body>
</html>
