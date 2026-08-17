<?php
include("connection.php");
session_start();

// Redirect to previous page after login
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';

if(isset($_POST['btn']))
{
    $name = $_POST['name'];
    $pass = $_POST['pass'];

    $query = "SELECT * FROM login WHERE UserName='$name'";
    $run   = mysqli_query($con,$query);

    if(mysqli_num_rows($run)==1)
    {
        $row = mysqli_fetch_assoc($run);
        $dbPassword = $row['Password'];

        // support both hashed and old plain passwords
        if(password_verify($pass, $dbPassword) || $pass == $dbPassword)
        {
            $_SESSION["ID"]    = $row['ID'];
            $_SESSION["Uname"] = $row['UserName'];
            $_SESSION["Role"]  = $row['Role'];

            // ----- handle pending add-to-cart -----
            if(isset($_SESSION['pending_add']))
            {
                $pending_id = $_SESSION['pending_add'];
                unset($_SESSION['pending_add']);

                // redirect to cart.php with add parameter
                header("Location: cart.php?add=".$pending_id);
                exit();
            }

            // ----- redirect according to role if no pending add -----
            if($row['Role'] == 'Admin')
            {
                header("Location: admin/dashboard.php");
                exit();
            }
            else if($row['Role'] == 'patient')
            {
                header("Location: ".$redirect);
                exit();
            }
            else
            {
                echo "<script>alert('Invalid role');</script>";
            }
        }
        else
        {
            echo "<script>alert('Incorrect username or password');</script>";
        }
    }
    else
    {
        echo "<script>alert('Incorrect username or password');</script>";
    }
}
?>

<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" type="text/css" href="loginstyle.css">
</head>
<body>

<div class="login-box">
    <img src="images/avatar.png" class="avatar">
    <h1>Login Here</h1>

    <form method="post" action="login.php?redirect=<?php echo urlencode($redirect); ?>">

        <p>Username</p>
        <input type="text" name="name" placeholder="Enter Username" required>

        <p>Password</p>
        <input type="password" name="pass" placeholder="Enter Password" required>

        <input type="submit" name="btn" value="Login">
<p class="mt-2">
    <a href="forgot_password.php">Forgot Password?</a>
</p>
    </form>
</div>

</body>
</html>