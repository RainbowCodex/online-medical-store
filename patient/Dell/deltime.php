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



