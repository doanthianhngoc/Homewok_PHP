<?php
session_start();
if (!isset($_SESSION['products'])) {

    $_SESSION['products'] = [
        [
            "name" => "Áo dài truyền thống",
            "price" => 400000,
            "image" => "aodai1.jpg"
        ],
        [
            "name" => "Áo dài thêu hoa",
            "price" => 650000,
            "image" => "aodai1.jpg"
        ],
        [
            "name" => "Áo dài cách tân",
            "price" => 550000,
            "image" => "aodai1.jpg"
        ],
        [
            "name" => "Áo dài màu đỏ",
            "price" => 800000,
            "image" => "aodai1.jpg"
        ]
    ];
}

// Lấy dữ liệu từ Session
$products = $_SESSION['products'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>

<body>
        <?php
        if (isset($products)) {

            // Duyệt mảng bằng foreach
            foreach ($products as $index => $item) {

                echo "Sản phẩm " . ($index + 1) . "<br>";
                echo "Tên: " . $item['name'] . "<br>";
                echo "Giá: " . number_format($item['price'], 0, ',', '.') . " VNĐ<br>";

                echo "<img src='" . $item['image'] . "' width='150'><br><br>";
            }

        }
        ?>

    </div>

</div>

</body>
</html>
