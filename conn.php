<?php
// File: conn.php
$conn = mysqli_connect("localhost", "root", "", "shopingcart");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>