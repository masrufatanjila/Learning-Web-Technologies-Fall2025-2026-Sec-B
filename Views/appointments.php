<?php
include '../Models/db.php';
$message = "";

if(isset($_POST['book'])) {

    $name   = mysqli_real_escape_string($conn, $_POST['name']);
    $phone  = mysqli_real_escape_string($conn, $_POST['phone']);
    $doctor = mysqli_real_escape_string($conn, $_POST['doctor']);
    $date   = $_POST['date'];

    if ($name == "" || $phone == "" || $doctor == "" || $date == "") {
        $message = "All fields are required";
    } else {

        $sql = "INSERT INTO appointments (name, phone, doctor, `date`)
                VALUES ('$name', '$phone', '$doctor', '$date')";

        if (mysqli_query($conn,$sql)) {
            $message = "Appointment booked successfully!";
        } else {
            $message = "Error booking appointment".mysqli_error($conn)."<br>Query:".$sql;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment</title>
    <link rel="stylesheet" href="../Assets/style.css">
</head>
<body>

<header>
    <h1>MedVerify</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="hospitals.php">Find Hospitals</a>
        <a href="doctors.php">Doctors</a>
        <a href="appointments.php" class="btn">Book Appointment</a>
    </nav>
</header>

<section class="content">
    <h2>Book Appointment</h2>

    <?php if ($message != ""): ?>
        <p style="color:green;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="name" placeholder="Your Name"><br><br>
        <input type="text" name="phone" placeholder="Phone Number"><br><br>
        <input type="text" name="doctor" placeholder="Doctor Name"><br><br>
        <input type="date" name="date"><br><br>

        <button type="submit" name="book">Book</button>
    </form>
</section>

<footer>
    <p>Appointment confirmation via phone</p>
</footer>

<script src="../Assets/script.js"></script>
</body>
</html>
