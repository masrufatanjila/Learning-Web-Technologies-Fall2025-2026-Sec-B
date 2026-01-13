<?php
include '../Models/db.php';
session_start();

$message = "";

if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password =$_POST['password'];

    // Check if username already exists
    //$check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    //if (!$check) {
       // die("Query failed: " . mysqli_error($conn));
    //}

$check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    
if (mysqli_num_rows($check) > 0) {
        $message = "Username already taken!";
    } else {
        // INSERT PLAIN PASSWORD (NO HASHING)
       $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";


        if (mysqli_query($conn, $sql)) {
            $message = "User registered successfully!";
        } else {
            $message = "Registration failed: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html >
<head>
    
    <title>Register | MedVerify</title>
</head>
<body>

<h2>Register</h2>
<p style="color:green;"><?php echo $message; ?></p>



<form method="post" action="">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <input type="submit" name="submit" value="Register">
</form>

<p>Already have an account? <a href="../Views/login.php">Login here</a></p>

</body>
</html>
