<?php
//include '../auth.php';
include '../Models/db.php';

$conn = mysqli_connect("localhost", "root", "", "medverify");

if (!$conn) {
    die("Database connection failed". mysqli_connect_error());
}

$results = [];

if (isset($_GET['search'])) {
    $hospital = trim($_GET['hospital']);
    

    $sql = "SELECT * FROM hospitals WHERE name LIKE '%$hospital%'";
    $query = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($query)) {
        $results[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Find Hospitals</title>
    <link rel="stylesheet" href="../Assets/style.css">
</head>
<body>

<header>
   <!-- <?php if ($isLoggedIn) { ?>
    <p>Welcome, User</p>
    <a href="logout.php">Logout</a>
<?php } else { ?>
    <a href="login.php">Login</a>
<?php } ?> -->

    <h1>MedVerify</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="hospitals.php">Find Hospitals</a>
        <a href="doctors.php">Doctors</a>
        <a href="appointment.php" class="btn">Book Appointment</a>

        <a href="login.php">Login</a>
        <a href="../Controllers/register.php">Register</a>
   
    <!--<?php if ($isLoggedIn) { ?> 
    <span>Welcome, <?php echo htmlspecialchars($_SESSION['email']); ?></span>
    <a href="logout.php">Logout</a>
<?php } else { ?>
    <a href="login.php">Login</a>
<?php } ?> -->

   
    </nav>
</header>

<section class="content">
    <h2>Find Hospitals</h2>

    <form method="get">
        <input type="text"
         name="hospital"
          placeholder="Enter hospital name"
          value="<?php echo isset($_COOKIE['last_hospital']) ? htmlspecialchars($_COOKIE['last_hospital']) : ''; ?>" 
               required>
          
        <button type="submit" name="search">Search</button>
    </form>

    <div id="hospitalResult">
        <?php
        if (!empty($results)) {
            foreach ($results as $h) {
                echo "<p><strong>{$h['name']}</strong><br>";
                echo "Address: {$h['address']}<br>";
                echo "Area: {$h['area']}</p><hr>";
            }
        } elseif (isset($_GET['search'])) {
            echo "<p>No hospital found.</p>";
        }
        ?>
    </div>
</section>

<footer>
    <p>Need help? Contact MedVerify Support</p>
</footer>

</body>
</html>


