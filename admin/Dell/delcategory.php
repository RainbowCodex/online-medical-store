<?php
error_reporting (0);

include("../connection.php");

$del="Delete  from availabletime where ID='{$_GET["id"]}'";
	$run=mysqli_query($con,$del);
if($run==true)
{
	echo "<script>alert('Data deleted')</script>";
	header('location:../time.php');
}
else
{
		echo "<script>alert('error')</script>";
	
}
?>



a<?php
session_start();
if(!isset($_SESSION["Uname"]) || $_SESSION["Role"] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

include("../connection.php");

if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    $query = "DELETE FROM categories WHERE id='$id'";
    $run = mysqli_query($con, $query);

    if($run){
        header("Location: ../category.php");
        exit();
    }else{
        die("Error deleting category: " . mysqli_error($con));
    }
}else{
    header("Location: ../category.php");
    exit();
}
?>