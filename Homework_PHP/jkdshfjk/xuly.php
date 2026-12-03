
<?php

// 1. Lấy dữ liệu từ form
$year = $_POST["year"] ?? "";
$diem1 = $_POST["diem1"] ?? "";
$diem2 = $_POST["diem2"] ?? "";
$email = trim($_POST["email"] ?? "");

// 2. Khởi tạo thông báo lỗi
$errYear = "";
$errDiem1 = "";
$errDiem2 = "";
$errEmail = "";

// 3. Khởi tạo kết quả
$diemTB = 0;
$hocLuc = "";
$valid = true;

// 4. Kiểm tra năm học
if ($year == "") {
    $errYear = "Vui lòng chọn năm học!";
    $valid = false;
} elseif (!in_array($year, ["1", "2"], true)) {
    $errYear = "Năm học không hợp lệ!";
    $valid = false;
}

// 5. Kiểm tra điểm học kỳ 1
if ($diem1 === "") {
    $errDiem1 = "Không được để trống điểm học kỳ 1!";
    $valid = false;
} elseif (!is_numeric($diem1)) {
    $errDiem1 = "Điểm phải là số!";
    $valid = false;
} elseif ($diem1 < 0 || $diem1 > 10) {
    $errDiem1 = "Điểm phải từ 0 đến 10!";
    $valid = false;
}

// 6. Kiểm tra điểm học kỳ 2
if ($diem2 === "") {
    $errDiem2 = "Không được để trống điểm học kỳ 2!";
    $valid = false;
} elseif (!is_numeric($diem2)) {
    $errDiem2 = "Điểm phải là số!";
    $valid = false;
} elseif ($diem2 < 0 || $diem2 > 10) {
    $errDiem2 = "Điểm phải từ 0 đến 10!";
    $valid = false;
}

// 7. Kiểm tra Email
if ($email == "") {
    $errEmail = "Email không được để trống!";
    $valid = false;
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errEmail = "Email không đúng định dạng!";
    $valid = false;
}

// 8. Nếu dữ liệu hợp lệ thì tính điểm
if ($valid == true) {

    $diem1 = (float)$diem1;
    $diem2 = (float)$diem2;

    // Tính điểm trung bình theo năm
    switch ($year) {
        case "1":
            $diemTB = ($diem1 + $diem2) / 2;
            break;

        case "2":
            $diemTB = ($diem1 + $diem2*2) / 3;
            break;
    }

    // Xếp loại học lực
    switch (true) {
        case ($diemTB >= 9):
            $hocLuc = "Xuất sắc";
            break;

        case ($diemTB >= 8):
            $hocLuc = "Giỏi";
            break;

        case ($diemTB >= 6.5):
            $hocLuc = "Khá";
            break;

        case ($diemTB >= 5):
            $hocLuc = "Trung bình";
            break;

        default:
            $hocLuc = "Yếu";
            break;
    }
}

// 9. Gọi lại giao diện và truyền dữ liệu sang
include "index.php";

?>
