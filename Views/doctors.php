
<?php
include 'auth.php';

/*if (!$isLoggedIn) {
    echo "<script>
        alert('Please login or register to continue');
        window.location.href='login.php';
    </script>";
    exit;
}*/


include '../Models/db.php';

$doctorData = null;
$searched = false;

if (isset($_GET['search'])) {
    $searched = true;
    $search = trim($_GET['doctor']);

    $sql = "SELECT * FROM doctors 
            WHERE name LIKE '%$search%' 
            OR bmdc_no LIKE '%$search%'";

    $query = mysqli_query($conn, $sql);

    if ($query && mysqli_num_rows($query) > 0) {
        $doctorData = mysqli_fetch_assoc($query);
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Doctor Verification</title>
    <link rel="stylesheet" href="../Assets/style.css">
</head>
<body>

<header>
    <h1>MedVerify</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="hospitals.php">Find Hospitals</a>
        <a href="doctors.php">Doctors</a>
        <a href="appointment.php">Appointment</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="content">
    <h2>Verify Doctor</h2>

    <form method="get">
        <input type="text" name="doctor" placeholder="Enter Doctor Name or BMDC ID" required>
        <button type="submit" name="search">Verify</button>
    </form>

   <div id="doctorResult">
<?php if ($searched): ?>
    <?php if ($doctorData): ?>
        <p style="color:green;">
            ✅ <strong><?php echo $doctorData['name']; ?></strong><br>
            BMDC No: <?php echo $doctorData['bmdc_no']; ?><br>
            Specialization: <?php echo $doctorData['specialization']; ?><br>
            Hospital: <?php echo $doctorData['hospital']; ?><br>
            Status: <?php echo $doctorData['status']; ?>
        </p>
    <?php else: ?>
        <p style="color:red;">❌ Doctor not registered</p>
    <?php endif; ?>
<?php endif; ?>
</div>

</section>

<footer>
    <p>BMDC Doctor Verification System</p>
</footer>

</body>
</html>
