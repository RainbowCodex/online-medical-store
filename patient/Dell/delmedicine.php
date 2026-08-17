
<?php
include("../connection.php");
$id=$_GET['id'];
mysqli_query($con,"DELETE FROM medicines WHERE id='$id'");
header("location:../medicine.php");
?>