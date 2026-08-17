<?php
include("connection.php");
$query="select * from doctor where Name='".$_POST["d"]."'";

$run=mysqli_query($con,$query);
while($row=mysqli_fetch_assoc($run))
{
	
	echo $row['Speciality'];
	echo ",";
	echo $row['Time'];
	echo ",";
	echo $row['Fee'];
}

?>