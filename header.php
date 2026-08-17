<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<body>

<div class="row" style="background-color:#40BBC0;height:60px">
    <div class="col-sm-6 col">
        <h5 style="color:white;margin-left:40px;margin-top:10px;font-family:Times New Roman, Times, serif;">
            Monday-Saturday, 8am to 10pm
        </h5>
    </div>
    <div class="col-sm-4 col">
        <h5 style="color:white;margin-top:10px;font-family:Times New Roman, Times, serif;">
            Call us now - 042-9949039
        </h5>
    </div>
</div>

<!------------- navigation Start here --------------------------->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="index.php">Online Medical Store</a>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">

            <?php if(isset($_SESSION['ID']) && $_SESSION['Role'] == 'patient') { ?>

                <li class="nav-item">
                    <span class="nav-link" style="font-weight:bold;">
                        Welcome, <?php echo $_SESSION['Uname']; ?>
                    </span>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="my_orders.php">My Orders</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="cart.php">Cart</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>

            <?php } else if(isset($_SESSION['ID'])) { ?>

                <!-- Admin / Doctor logged in on main site -->
                <li class="nav-item">
                    <span class="nav-link" style="font-weight:bold;">
                        Welcome, <?php echo $_SESSION['Uname']; ?>
                    </span>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>

            <?php } else { ?>

                <li class="nav-item">
                    <a class="nav-link btn btn-primary text-white" href="login.php">
                        Login
                    </a>
                </li>
				<li class="nav-item">
                    <a class="nav-link btn btn-success text-white" href="register.php">
                        Register
                    </a>
                </li>

            <?php } ?>

        </ul>
    </div>
</nav>

<!-- navigation end here -->