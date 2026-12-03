
<?php

$danhsachtrai = [
    "Cam", "Táo", "Xoài", "Dưa hấu", "Nho",
    "Dứa", "Mận", "Lê", "Chuối", "Bưởi"
];

if (isset($_POST['search'])) {

    $tukhoa = trim($_POST['search']);
    $ketqua = false;

    foreach ($danhsachtrai as $trai) {

        if (strtolower($tukhoa) == strtolower($trai)) {
            echo "Tìm thấy từ khóa: " . htmlspecialchars($trai);
            $ketqua = true;
            break;
        }
    }

    if (!$ketqua) {
        echo "Không tìm thấy từ khóa: " . htmlspecialchars($tukhoa);
    }
}
?>
