<?php
include("connection.php");



	$dname=$_POST['Dname'];
	$time=$_POST['time'];
$query="select n.Number as Num from availabletime n where n.Number not in(select Number from appointment where DoctorName='$dname' and Time='$time' )";
$run2=mysqli_query($con,$query);
while($row2=mysqli_fetch_assoc($run2))
{
//echo '<option value='.$row2[0].'>'.$row2[0].'</option>';

?>
<option><?php echo $row2['Num'];?></option>
<?php } ?>