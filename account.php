<?php
include("head.php");
include("dashboard_header.php");

// Fetch user info
$result = mysqli_query($con, "SELECT UserName FROM login WHERE ID='$user_id'");
$user = mysqli_fetch_assoc($result);

if(isset($_POST['update_account'])){
    $new_name = mysqli_real_escape_string($con, $_POST['username']);
    mysqli_query($con, "UPDATE login SET UserName='$new_name' WHERE ID='$user_id'");
    echo "<script>alert('Account updated successfully'); window.location='account.php';</script>";
}
?>

<h3 class="mt-4 mb-4">Account Settings</h3>
<form method="post">
    <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" class="form-control" value="<?php echo $user['UserName']; ?>" required>
    </div>
    <button type="submit" name="update_account" class="btn btn-primary">Update</button>
</form>

</main>
</div>
</div>