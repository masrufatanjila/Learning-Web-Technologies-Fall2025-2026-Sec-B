<?php
session_start();


session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Logout | MedVerify</title>
    <link rel="stylesheet" href="..Assets/style.css">
</head>

<body id="top">

<header>
    <center>
        <h1>MedVerify</h1>
    </center>
</header>

<nav>
    <center>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="hospitals.php">Find Hospitals</a></li>
            <li><a href="doctors.php">Verify Doctors</a></li>
            <li><a href="appointment.php">Book Appointment</a></li>
            <li><b>Logout</b></li>
        </ul>
    </center>
</nav>

<hr>

<main>

    <table width="100%">
        <tr>
            <td align="center">
                <h2>Logged out successfully!</h2>
                <br>
                <p><i>Thank you for using MedVerify</i></p>
            </td>
        </tr>
    </table>

    <br><br>

    <table border="0" width="100%">
        <tr>
            <td align="center">
                <h3>What would you like to do?</h3>
            </td>
        </tr>
    </table>

    <br>

    <table border="0" width="100%">
        <tr>
            <td align="center">
                <a href="login.php">
                    <button>Login Again</button>
                </a>
                &nbsp;&nbsp;
                <a href="index.php">
                    <button>Go to Homepage</button>
                </a>
            </td>
        </tr>
    </table>

    <br><br>

   
                
    <br>

    <table width="100%">
        <tr>
            <td align="center">
                <a href="#top">Back to Top</a>
            </td>
        </tr>
    </table>

</main>

<hr>

<footer>
    <center>
        <p>&copy; 2025 MedVerify | All Rights Reserved</p>
    </center>
</footer>

</body>
</html>
