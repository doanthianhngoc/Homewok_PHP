
<?php

if (isset($_POST["semester1"], $_POST["semester2"], $_POST["year"])) {

    // Nhận dữ liệu từ HTML
    $semester1 = $_POST["semester1"];
    $semester2 = $_POST["semester2"];
    $year = $_POST["year"];

    // Kiểm tra điểm
    if (
        !is_numeric($semester1) ||
        !is_numeric($semester2) ||
        $semester1 < 0 || $semester1 > 10 ||
        $semester2 < 0 || $semester2 > 10
    ) {
        die("Điểm phải nằm trong khoảng từ 0 đến 10!");
    }

    // Chuyển sang kiểu số
    $semester1 = (float)$semester1;
    $semester2 = (float)$semester2;

    // Tính điểm trung bình
    $diemTB = ($semester1 + $semester2) / 2;

    // Xếp loại
    if ($diemTB >= 8) {
        $ketQua = "Học sinh giỏi";
    } elseif ($diemTB >= 6.5) {
        $ketQua = "Học sinh khá";
    } elseif ($diemTB >= 5) {
        $ketQua = "Học sinh trung bình";
    } else {
        $ketQua = "Học sinh yếu";
    }

    // Hiển thị kết quả
    echo "<h2>KẾT QUẢ BẢNG ĐIỂM</h2>";
    echo "<p>Điểm trung bình: $diemTB</p>";
    echo "<h3>$ketQua</h3>";

} else {
    echo "Vui lòng nhập đầy đủ dữ liệu!";
}

?>
