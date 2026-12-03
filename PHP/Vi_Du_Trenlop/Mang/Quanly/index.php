<?php
session_start();

if (!isset($_SESSION['sanPham'])) {
    $_SESSION['sanPham'] = array();
}

$thongBao = "";

if (isset($_POST['them'])) {

    $ten = $_POST['ten'];
    $gia = $_POST['gia'];
    $hinh = $_POST['hinh'];

    if ($ten != "" && $gia != "" && $hinh != "") {

        $sp = array(
            "ten" => $ten,
            "gia" => $gia,
            "hinh" => "images/" . $hinh
        );

        array_push($_SESSION['sanPham'], $sp);

        $thongBao = "Thêm sản phẩm thành công!";

    } else {
        $thongBao = "Vui lòng nhập đầy đủ thông tin!";
    }
}

$sanPham = $_SESSION['sanPham'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Quản lý sản phẩm</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f5f5f5;
        }

        .product-img {
            height: 220px;
            object-fit: cover;
        }

        .card {
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
    </style>
</head>

<body>

<div class="container py-4">

    <h3 class="text-center mb-4">Quản lý sản phẩm</h3>

    <!-- FORM NHẬP SẢN PHẨM -->
    <div class="card p-4 mb-5">

        <h5 class="mb-3">Thêm sản phẩm mới</h5>

        <?php if ($thongBao != "") { ?>
            <div class="alert alert-info">
                <?php echo $thongBao; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Tên sản phẩm</label>
                <input type="text" name="ten"
                       class="form-control"
                       placeholder="Nhập tên sản phẩm">
            </div>

            <div class="mb-3">
                <label class="form-label">Giá sản phẩm</label>
                <input type="number" name="gia"
                       class="form-control"
                       placeholder="Nhập giá sản phẩm">
            </div>

            <div class="mb-3">
                <label class="form-label">Tên file ảnh</label>
                <input type="text" name="hinh"
                       class="form-control"
                       placeholder="Ví dụ: aodai1.jpg">
            </div>

            <button type="submit" name="them" class="btn btn-primary">
                Thêm sản phẩm
            </button>

        </form>
    </div>

    <!-- DANH SÁCH SẢN PHẨM -->
    <h4 class="mb-4">Danh sách sản phẩm</h4>

    <div class="row g-4">

        <?php foreach ($sanPham as $sp) { ?>

            <div class="col-6 col-md-4 col-lg-3">

                <div class="card h-100">

                    <img src="<?php echo $sp['hinh']; ?>"
                         class="card-img-top product-img"
                         alt="<?php echo $sp['ten']; ?>">

                    <div class="card-body text-center">

                        <h6 class="card-title">
                            <?php echo $sp['ten']; ?>
                        </h6>

                        <p class="text-danger fw-bold">
                            <?php echo number_format($sp['gia'], 0, ',', '.'); ?> VNĐ
                        </p>

                    </div>

                </div>

            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>