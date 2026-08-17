<?php
error_reporting (0);

include("../connection.php");

$del="Delete  from doctor where ID='{$_GET["id"]}'";
	$run=mysqli_query($con,$del);
if($run==true)
{
	echo "<script>alert('Data deleted')</script>";
	header('location:../doctor.php');
}
else
{
		echo "<script>alert('error')</script>";
	
}
?>



