
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $address = $_POST["address"];

    $information = "Fullname: " . $fullname .
                   "\nEmail: " . $email .
                   "\nAddress: " . $address;

    setcookie("information", $information, time() + 30, "/");
}
?>
