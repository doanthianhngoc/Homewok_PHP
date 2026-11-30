
<?php
// File lưu dữ liệu sản phẩm
$file = "data.json";

// Danh sách sản phẩm ban đầu
$sanPhamMau = array(
    array(
        "id" => 1,
        "ten" => "Áo dài thêu họa tiết VTC",
        "gia" => 1200000,
        "hinh" => "img/aodai1.jpg"
    ),
    array(
        "id" => 2,
        "ten" => "Áo dài truyền thống",
        "gia" => 400000,
        "hinh" => "img/aodai1.jpg"
    ),
    array(
        "id" => 3,
        "ten" => "Áo dài",
        "gia" => 350000,
        "hinh" => "img/aodai1.jpg"
    ),
    array(
        "id" => 4,
        "ten" => "Áo dài hiện đại",
        "gia" => 640000,
        "hinh" => "img/aodai1.jpg"
    ),
    array(
        "id" => 5,
        "ten" => "Áo dài hoa",
        "gia" => 640000,
        "hinh" => "img/aodai1.jpg"
    ),
    array(
        "id" => 6,
        "ten" => "Áo dài thanh lịch",
        "gia" => 640000,
        "hinh" => "img/aodai1.jpg"
    ),
    array(
        "id" => 7,
        "ten" => "Áo dài cách tân",
        "gia" => 640000,
        "hinh" => "img/aodai1.jpg"
    ),
    array(
        "id" => 8,
        "ten" => "Áo dài trắng",
        "gia" => 640000,
        "hinh" => "img/aodai1.jpg"
    )
);

// Nếu chưa có file dữ liệu thì tạo dữ liệu ban đầu
if (!file_exists($file)) {
    file_put_contents(
        $file,
        json_encode($sanPhamMau, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
}

// Hàm đọc danh sách sản phẩm
function docSanPham() {
    global $file;

    $data = file_get_contents($file);
    $sanPham = json_decode($data, true);

    if (!is_array($sanPham)) {
        return array();
    }

    return $sanPham;
}

// Hàm lưu danh sách sản phẩm
function luuSanPham($sanPham) {
    global $file;

    file_put_contents(
        $file,
        json_encode($sanPham, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
}

// Hàm thêm sản phẩm
function themSanPham($ten, $gia, $hinh) {
    $sanPham = docSanPham();

    // Tạo ID mới
    $id = 1;

    foreach ($sanPham as $sp) {
        if ($sp["id"] >= $id) {
            $id = $sp["id"] + 1;
        }
    }

    // Sản phẩm mới
    $spMoi = array(
        "id" => $id,
        "ten" => $ten,
        "gia" => $gia,
        "hinh" => $hinh
    );

    array_push($sanPham, $spMoi);

    luuSanPham($sanPham);
}

// Hàm sửa sản phẩm
function suaSanPham($id, $ten, $gia, $hinh) {
    $sanPham = docSanPham();

    foreach ($sanPham as $key => $sp) {
        if ($sp["id"] == $id) {
            $sanPham[$key]["ten"] = $ten;
            $sanPham[$key]["gia"] = $gia;
            $sanPham[$key]["hinh"] = $hinh;
            break;
        }
    }

    luuSanPham($sanPham);
}

// Hàm xóa sản phẩm
function xoaSanPham($id) {
    $sanPham = docSanPham();

    foreach ($sanPham as $key => $sp) {
        if ($sp["id"] == $id) {
            unset($sanPham[$key]);
            break;
        }
    }

    // Đánh lại key mảng
    $sanPham = array_values($sanPham);

    luuSanPham($sanPham);
}
?>
