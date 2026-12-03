<?php
session_start();

if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = array();
}

$products = $_SESSION['products'];

$editIndex = $_SESSION['edit_index'] ?? "";
$productEdit = null;

if ($editIndex !== "" && isset($products[$editIndex])) {
    $productEdit = $products[$editIndex];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
</head>
<body>

    <h1>Quản lý sản phẩm</h1>

    <!-- FORM NHẬP SẢN PHẨM -->
    <form action="session.php" method="POST">

        Tên sản phẩm:
        <input type="text" name="productname"
            value="<?php echo $productEdit != null ? htmlspecialchars($productEdit['name']) : ''; ?>"
            required>

        <br><br>

        Giá sản phẩm:
        <input type="number" name="productprice"
            value="<?php echo $productEdit != null ? $productEdit['price'] : ''; ?>"
            required>

        <br><br>

        <?php if ($productEdit != null) { ?>

            <button type="submit" name="update">
                Cập nhật
            </button>

        <?php } else { ?>

            <button type="submit" name="add">
                Thêm sản phẩm
            </button>

        <?php } ?>

    </form>

    <h2>Danh sách sản phẩm</h2>

    <ul>
        <?php foreach ($products as $index => $item) { ?>

            <li>
                <?php echo htmlspecialchars($item['name']); ?>
                -
                <?php echo number_format($item['price'], 0, ',', '.'); ?> VNĐ

                <form action="session.php" method="POST" style="display:inline;">

                    <input type="hidden" name="index"
                        value="<?php echo $index; ?>">

                    <button type="submit" name="edit">
                        Sửa
                    </button>

                    <button type="submit" name="delete">
                        Xóa
                    </button>

                </form>
            </li>

        <?php } ?>
    </ul>

</body>
</html>