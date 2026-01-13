<?php
$conn = mysqli_connect("localhost", "root", "", "medverify");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
