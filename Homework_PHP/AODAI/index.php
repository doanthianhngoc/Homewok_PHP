
<?php
// Lấy danh sách sản phẩm từ file xử lý
require_once "xuly.php";

$sanPham = docSanPham();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sản phẩm bán chạy</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .product-img {
            height: 230px;
            width: 100%;
            object-fit: cover;
        }

        .product-card {
            transition: 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }

        .product-name {
            min-height: 45px;
        }

        .btn-cart {
            color: black;
            border: 1px solid #d8c35a;
            background-color: white;
        }

        .btn-cart:hover {
            background-color: #d8c35a;
            color: white;
        }
    </style>
</head>

<body>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Sản phẩm bán chạy</h4>
        <a href="admin.php" class="btn btn-outline-dark">
            Admin
        </a>
    </div>

    <div class="row g-4">

        <?php foreach ($sanPham as $sp) { ?>

            <div class="col-6 col-md-4 col-lg-3">

                <div class="card product-card h-100">

                    <!-- Hình sản phẩm -->
                    <img src="<?php echo htmlspecialchars($sp['hinh']); ?>"
                         class="card-img-top product-img"
                         alt="<?php echo htmlspecialchars($sp['ten']); ?>">

                    <div class="card-body text-center">

                        <!-- Tên sản phẩm -->
                        <h6 class="product-name">
                            <?php echo htmlspecialchars($sp['ten']); ?>
                        </h6>

                        <!-- Giá sản phẩm -->
                        <p class="text-muted mb-3">
                            <?php echo number_format($sp['gia'], 0, ',', '.'); ?>đ
                        </p>

                        <!-- Nút giỏ hàng -->
                        <button class="btn btn-cart btn-sm">
                            <i class="bi bi-cart-plus"></i>
                        </button>

                    </div>

                </div>

            </div>

        <?php } ?>

        <!-- Nếu chưa có sản phẩm -->
        <?php if (count($sanPham) == 0) { ?>

            <div class="col-12 text-center py-5">
                <h5 class="text-secondary">Chưa có sản phẩm nào</h5>
            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>
