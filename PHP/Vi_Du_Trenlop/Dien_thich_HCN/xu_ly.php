<?php

$chieuDai = "";
$chieuRong = "";
$dienTich = "";
$thongBao = "";

if (isset($_POST["tinh_dien_tich"])) {
    $chieuDai = $_POST["chieu_dai"];
    $chieuRong = $_POST["chieu_rong"];
    $dienTich = $chieuDai * $chieuRong;

//     if ($dienTich > 90) {
//         $thongBao = "Xuất Sắc";
//     } 
//     elseif($dienTich > 80){
//          $thongBao = "Giỏi";
//     }
//     elseif($dienTich>70){
//          $thongBao = "Khá";
//     }
//     elseif($dienTich>60){
//          $thongBao = "Trung Bình";
//     }
//     else{
//          $thongBao = "Yếu";
//     }

switch ($dienTich) {
        case $dienTich > 90:
            $thongBao = "Xuất Sắc";
            break;
        case $dienTich > 80:
            $thongBao = "Giỏi";
            break;
        case $dienTich > 70:
            $thongBao = "Khá";
            break;
        case $dienTich > 60:
            $thongBao = "Trung Bình";
            break;
        default:
            $thongBao = "Yếu";
    }

}
    
?>