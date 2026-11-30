
<?php
require_once "xuly.php";

$sanPham = docSanPham();
$thongBao = "";
$spSua = null;

// ================= THÊM SẢN PHẨ =================
if (isset($_POST["btnThem"])) {

    $ten = trim($_POST["ten"]);
    $gia = $_POST["gia"];
    $hinh = trim($_POST["hinh"]);

    if ($ten == "" || $gia == "" || $hinh == "") {
        $thongBao = "Vui lòng nhập đầy đủ thông tin!";
    } elseif ($gia < 0) {
        $thongBao = "Giá không được nhỏ hơn 0!";
    } else {
        themSanPham($ten, $gia, $hinh);
        header("Location: admin.php");
        exit;
    }
}

// ================= XÓA SẢN PHẨM =================
if (isset($_GET["xoa"])) {

    $id = $_GET["xoa"];

    xoaSanPham($id);

    header("Location: admin.php");
    exit;
}

// ================= LẤY SẢN PHẨM CẦN SỬA =================
if (isset($_GET["sua"])) {

    $id = $_GET["sua"];

    foreach ($sanPham as $sp) {
        if ($sp["id"] == $id) {
            $spSua = $sp;
            break;
        }
    }
}

// ================= CẬP NHẬT SẢN PHẨM =================
if (isset($_POST["btnCapNhat"])) {

    $id = $_POST["id"];
    $ten = trim($_POST["ten"]);
    $gia = $_POST["gia"];
    $hinh = trim($_POST["hinh"]);

    if ($ten == "" || $gia == "" || $hinh == "") {
        $thongBao = "Vui lòng nhập đầy đủ thông tin!";
    } elseif ($gia < 0) {
        $thongBao = "Giá không được nhỏ hơn 0!";
    } else {
        suaSanPham($id, $ten, $gia, $hinh);
        header("Location: admin.php");
        exit;
    }
}

// Lấy lại danh sách sau khi xử lý
$sanPham = docSanPham();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin sản phẩm</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <!-- TIÊU ĐỀ -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Quản lý sản phẩm</h3>

        <a href="index.php" class="btn btn-dark">
            Xem cửa hàng
        </a>
    </div>

    <!-- THÔNG BÁO LỖI -->
    <?php if ($thongBao != "") { ?>
        <div class="alert alert-danger">
            <?php echo $thongBao; ?>
        </div>
    <?php } ?>

    <!-- FORM THÊM / SỬA -->
    <div class="card mb-4">

        <div class="card-header">
            <h5>
                <?php
                if ($spSua != null) {
                    echo "Sửa sản phẩm";
                } else {
                    echo "Thêm sản phẩm";
                }
                ?>
            </h5>
        </div>

        <div class="card-body">

            <form method="POST">

                <!-- ID khi sửa -->
                <?php if ($spSua != null) { ?>
                    <input type="hidden" name="id"
                           value="<?php echo $spSua['id']; ?>">
                <?php } ?>

                <!-- TÊN -->
                <div class="mb-3">
                    <label class="form-label">Tên sản phẩm</label>

                    <input type="text"
                           name="ten"
                           class="form-control"
                           value="<?php echo $spSua != null ? htmlspecialchars($spSua['ten']) : ''; ?>"
                           placeholder="Nhập tên sản phẩm"
                           required>
                </div>

                <!-- GIÁ -->
                <div class="mb-3">
                    <label class="form-label">Giá sản phẩm</label>

                    <input type="number"
                           name="gia"
                           class="form-control"
                           min="0"
                           value="<?php echo $spSua != null ? $spSua['gia'] : ''; ?>"
                           placeholder="Nhập giá"
                           required>
                </div>

                <!-- ẢNH -->
                <div class="mb-3">
                    <label class="form-label">Tên đường dẫn ảnh</label>

                    <input type="text"
                           name="hinh"
                           class="form-control"
                           value="<?php echo $spSua != null ? htmlspecialchars($spSua['hinh']) : ''; ?>"
                           placeholder="Ví dụ: img/aodai1.jpg"
                           required>

                    <small class="text-muted">
                        Nhập đường dẫn ảnh có sẵn trong thư mục của bạn.
                    </small>
                </div>

                <!-- NÚT -->
                <?php if ($spSua != null) { ?>

                    <button type="submit" name="btnCapNhat"
                            class="btn btn-warning">
                        Cập nhật
                    </button>

                    <a href="admin.php" class="btn btn-secondary">
                        Hủy
                    </a>

                <?php } else { ?>

                    <button type="submit" name="btnThem"
                            class="btn btn-primary">
                        Thêm sản phẩm
                    </button>

                <?php } ?>

            </form>

        </div>
    </div>

    <!-- DANH SÁCH SẢN PHẨM -->
    <div class="card">

        <div class="card-header">
            <h5>Danh sách sản phẩm</h5>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Hình</th>
                        <th>Tên sản phẩm</th>
                        <th>Giá</th>
                        <th>Chức năng</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($sanPham as $sp) { ?>

                        <tr>

                            <td><?php echo $sp["id"]; ?></td>

                            <td>
                                <img src="<?php echo htmlspecialchars($sp["hinh"]); ?>"
                                     width="70" height="80"
                                     style="object-fit:cover"
                                     alt="Ảnh sản phẩm">
                            </td>

                            <td><?php echo htmlspecialchars($sp["ten"]); ?></td>

                            <td>
                                <?php echo number_format($sp["gia"], 0, ',', '.'); ?>đ
                            </td>

                            <td>
                                <a href="admin.php?sua=<?php echo $sp["id"]; ?>"
                                   class="btn btn-warning btn-sm mb-1">
                                    Sửa
                                </a>

                                <a href="admin.php?xoa=<?php echo $sp["id"]; ?>"
                                   class="btn btn-danger btn-sm mb-1"
                                   onclick="return confirm('Bạn có chắc muốn xóa sản phẩm?')">
                                    Xóa
                                </a>
                            </td>

                        </tr>

                    <?php } ?>

                    <?php if (count($sanPham) == 0) { ?>
                        <tr>
                            <td colspan="5" class="text-center">
                                Chưa có sản phẩm
                            </td>
                        </tr>
                    <?php } ?>

                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>
