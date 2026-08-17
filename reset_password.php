<?php
include("connection.php");
$message = '';

if(isset($_GET['token'])){
    $token = mysqli_real_escape_string($con, $_GET['token']);

    $res = mysqli_query($con, "SELECT * FROM login WHERE reset_token='$token'");
    if(mysqli_num_rows($res) > 0){
        $row = mysqli_fetch_assoc($res);

        if(isset($_POST['reset'])){
            $new_pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

            mysqli_query($con, "UPDATE login SET Password='$new_pass', reset_token=NULL WHERE ID='".$row['ID']."'");

            $message = "Password reset successfully. <a href='login.php'>Login here</a>";
        }

    } else {
        die("Invalid or expired token.");
    }

} else {
    die("No token provided.");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>
</head>
<body>
<h3>Reset Password</h3>
<?php if($message != '') echo '<p>'.$message.'</p>'; ?>
<form method="post">
    <label>New Password:</label><br>
    <input type="password" name="password" required><br><br>
    <button type="submit" name="reset">Reset Password</button>
</form>
</body>
</html>