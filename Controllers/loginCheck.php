<?php
session_start();
include '../Models/db.php'; // Correct path to your database connection

if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; 

    
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // User exists → set session
        $_SESSION['isLoggedIn'] = true;
        $_SESSION['username'] = $username;

        
        header("Location: ../Views/index.php");
        exit;
    } else {
        // Invalid credentials → redirect back to login with alert
        echo "<script>
                alert('Invalid username or password!');
                window.location.href='../Views/login.php';
              </script>";
        exit;
    }
} else {
    // Form not submitted properly
    header("Location: ../Views/login.php");
    exit;
}
?>
