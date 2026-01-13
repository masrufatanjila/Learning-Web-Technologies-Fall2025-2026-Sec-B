<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login | MedVerify</title>
</head>
<body>
    <h2>Login</h2>
        <form action="../Controllers/loginCheck.php" method="post" >
            <fieldset>
            <legend>Login Page</legend>
            <table>
                <tr>
                    <td>Username</td>
                    <td><input type="text" name="username" value=""></td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td><input type="password" name="password" value=""></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" name="submit" value="Submit"></td>
                </tr>
            </table>
            </fieldset>
        </form>
</body>
</html>