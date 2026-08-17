<?php
// Include session and connection
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("connection.php");

// Login check
if(!isset($_SESSION['ID']) || $_SESSION['Role'] != 'patient'){
    $redirect = urlencode($_SERVER['REQUEST_URI']);
    header("Location: login.php?redirect=".$redirect);
    exit();
}

$user_id = $_SESSION['ID'];

// Fetch patient name
$user_result = mysqli_query($con, "SELECT UserName FROM login WHERE ID='$user_id'");
$user = mysqli_fetch_assoc($user_result);
$username = $user['UserName'];
?>

<!-- Dashboard layout -->
<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
            <div class="sidebar-sticky pt-3">
                <h5 class="px-3">Welcome, <?php echo $username; ?></h5>
                <ul class="nav flex-column mt-4">
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">
                            My Cart
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="my_orders.php">
                            My Orders
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="account.php">
                            Account Settings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-danger" href="logout.php">
                            Logout
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">