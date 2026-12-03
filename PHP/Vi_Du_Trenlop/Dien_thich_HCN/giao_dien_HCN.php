<?php
require_once 'xu_ly.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính diện tích HCN</title>
</head>
<body>

    <form action="" method="post">

        <label for="chieu_dai">Chiều dài:</label>
        <input type="number" id="chieu_dai" name="chieu_dai" required>
        <br>

        <label for="chieu_rong">Chiều rộng:</label>
        <input type="number" id="chieu_rong" name="chieu_rong" required>
        <br>

        <label for="dien_tich">Diện tích:</label>
        <input type="number" id="dien_tich" name="dien_tich" value="<?php echo $dienTich; ?>" readonly>
        <br>

        <button type="submit" name="tinh_dien_tich">
            Tính diện tích
        </button>

        <p>
            Kết quả: <?php echo $thongBao; ?>
        </p>

    </form>

</body>
</html>