
<?php

$mysqli = new mysqli("localhost", "root", "", "THOITRANG");

// Check connection
if ($mysqli === false) {
    die("ERROR: Could not connect. " . $mysqli->connect_error);
}

// Create table
$sql = "CREATE TABLE THOITRANG(
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    img VARCHAR(100) NOT NULL,
    names VARCHAR(50) NOT NULL,
    price VARCHAR(30) NOT NULL
)";

if ($mysqli->query($sql) === true) {
    echo "Table created successfully.";
} else {
    echo "ERROR: Could not able to execute $sql. " . $mysqli->error;
}

// Close connection
$mysqli->close();

?>
