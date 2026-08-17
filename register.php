<?php
session_start();
include("connection.php");
include("head.php");
include("header.php");

if(isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role']; // patient/doctor/pharmacist
	$email = mysqli_real_escape_string($con, $_POST['email']);

    // Check if username already exists
    $check = mysqli_query($con, "SELECT * FROM login WHERE UserName='$username'");
    if(mysqli_num_rows($check) > 0) {
        echo "<script>alert('Username already exists!');</script>";
    } else {
        mysqli_query($con, "INSERT INTO login (UserName, Password, Role,email) VALUES ('$username','$password','$role','$email')");
        echo "<script>alert('Registration successful! You can now login.'); window.location='login.php';</script>";
        exit();
    }
}
?>

<div class="container mt-5">
    <h2>Register</h2>
    <form method="post">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
<div class="form-group">
            <label>Email Address</label>
            <input type="text" name="email" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Role</label>
            <select name="role" class="form-control" required>
                <option value="patient">Patient</option>
                
            </select>
        </div>

        <button type="submit" name="register" class="btn btn-success">Register</button>
    </form>
</div>

