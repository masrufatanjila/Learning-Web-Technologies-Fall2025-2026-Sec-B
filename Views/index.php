<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedVerify | Home</title>
    <link rel="stylesheet" href="../Assets/style.css">
</head>
<body>

<header>
    <h1>MedVerify</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="hospitals.php">Find Hospitals</a>
        <a href="doctors.php">Doctors</a>
        <a href="../Views/appointments.php" class="btn">Book Appointment</a>
        <a href="logout.php">Logout</a>
       
       <!--<?php if ($isLoggedIn) { ?>
 <span>Welcome, <?php echo htmlspecialchars($_SESSION['email']); ?></span>
    <a href="logout.php">Logout</a>
<?php } else { ?>
    <a href="login.html">Login</a>
<?php } ?> -->

  <!-- <?php if ($isLoggedIn): ?>
    <a href="logout.php">Logout</a>
<?php else: ?>
    <a href="login.php">Login</a>
    <a href="../Controllers/register.php">Register</a>
<?php endif; ?> -->

    </nav>
</header>

<section class="panel">
    <h2>Verify Doctors. Find Hospitals. Book Appointments.</h2>
    <p>Your trusted medical service platform</p>

    <div class="home-buttons">
        <a href="hospitals.php" class="btn">Find Hospitals</a>
        <a href="doctors.php" class="btn">Verify Doctor</a>
        
    </div>
</section>

<footer>
    <p>📞 +880-123456789 | ✉️ medverify@gmail.com</p>
    <p>© 2025 MedVerify</p>
</footer>

</body>
</html>;
