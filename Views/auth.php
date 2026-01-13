<?php
// Start session for every page
session_start();

$isLoggedIn = false;
$username ='';

if (isset($_SESSION['isLoggedIn']) && $_SESSION['isLoggedIn'] === true) {
    $isLoggedIn = true;
    $username = $_SESSION['username'];
}
?>