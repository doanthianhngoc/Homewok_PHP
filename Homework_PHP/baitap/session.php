<?php
session_start();

if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = array();
}

// THÊM SẢN PHẨM
if (isset($_POST['add'])) {

    $product = array(
        "name" => $_POST['productname'],
        "price" => $_POST['productprice']
    );

    array_push($_SESSION['products'], $product);

    header("Location: index.php");
    exit;
}

// CHỌN SẢN PHẨM ĐỂ SỬA
if (isset($_POST['edit'])) {

    $_SESSION['edit_index'] = $_POST['index'];

    header("Location: index.php");
    exit;
}

// CẬP NHẬT SẢN PHẨM
if (isset($_POST['update'])) {

    $index = $_SESSION['edit_index'];

    if (isset($_SESSION['products'][$index])) {

        $_SESSION['products'][$index]['name'] = $_POST['productname'];

        $_SESSION['products'][$index]['price'] = $_POST['productprice'];
    }

    unset($_SESSION['edit_index']);

    header("Location: index.php");
    exit;
}

// XÓA SẢN PHẨM
if (isset($_POST['delete'])) {

    $index = $_POST['index'];

    if (isset($_SESSION['products'][$index])) {

        unset($_SESSION['products'][$index]);

        $_SESSION['products'] = array_values($_SESSION['products']);
    }

    header("Location: index.php");
    exit;
}

?>