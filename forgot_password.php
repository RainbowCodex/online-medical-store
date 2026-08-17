<?php
session_start();
include("connection.php");

$message = "";

// Step 1: User submits email to verify
if(isset($_POST['verify_email'])){
    $email = mysqli_real_escape_string($con, $_POST['email']);
    
    $query = "SELECT * FROM login WHERE Email='$email'";
    $res = mysqli_query($con, $query);
    
    if(mysqli_num_rows($res) > 0){
        // Email exists, show reset password form
        $message = "Email found. Please enter a new password.";
        $_SESSION['reset_email'] = $email; // store email in session
        $show_reset_form = true;
    } else {
        $message = "Email not found in our system.";
        $show_reset_form = false;
    }
}

// Step 2: User submits new password
if(isset($_POST['reset_password'])){
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if($new_password !== $confirm_password){
        $message = "Passwords do not match.";
        $show_reset_form = true;
    } else {
        if(isset($_SESSION['reset_email'])){
            $email = $_SESSION['reset_email'];
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            $update = "UPDATE login SET Password='$hashed_password' WHERE Email='$email'";
            if(mysqli_query($con, $update)){
                $message = "Password has been reset successfully! You can now <a href='login.php'>login</a>.";
                unset($_SESSION['reset_email']);
                $show_reset_form = false;
            } else {
                $message = "Error updating password. Try again.";
                $show_reset_form = true;
            }
        } else {
            $message = "Session expired. Please try again.";
            $show_reset_form = false;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<div class="container" style="max-width:500px;margin-top:50px;">
    <h3 class="text-center">Forgot Password</h3>
    <?php if($message != ""){ ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php } ?>
    
    <?php if(empty($show_reset_form)){ ?>
        <!-- Step 1: Enter Email -->
        <form method="post">
            <div class="form-group">
                <label>Enter your registered email:</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <button type="submit" name="verify_email" class="btn btn-primary">Verify Email</button>
        </form>
    <?php } else { ?>
        <!-- Step 2: Reset Password -->
        <form method="post">
            <div class="form-group">
                <label>New Password:</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Confirm Password:</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" name="reset_password" class="btn btn-success">Reset Password</button>
        </form>
    <?php } ?>
    
    <p class="mt-3"><a href="login.php">Back to Login</a></p>
</div>
</body>
</html>