<?php
include("connection.php");
if(isset($_GET['id']))
							   {   
							
	$id=$_GET['id'];
	$query="select * from appointment where ID='$id' ";
	$run=mysqli_query($con,$query);
	while($row=mysqli_fetch_array($run))
	{
?>
 <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
<table border=2  width="50%">
<tr>
<td style="text-align:center;border-width:0px " colspan="4">
<b style="font-size:30px">City Hospital</b></td>

</tr>
<tr>
<td><b style="font-size:20px">Bill No:
<?php echo $row["ID"]; ?></b></td>
<td align="right"><b style="font-size:20px">Date:
<?php echo $row["Date"]; ?></b></td>

</tr>

<tr>
<td>
<b style="font-size:20px">Patient Name:</b>
<span style="font-size:20px"><?php echo $row["PatientName"]; ?></span>
</td>

</tr>
<tr>
<td>
<b style="font-size:20px">CNIC:</b>
<span style="font-size:20px"><?php echo $row["CNIC"]; ?></span>
</td>

</tr>
<tr>
<td>
<b style="font-size:20px">Doctor Name:</b>
<span style="font-size:20px"><?php echo $row["DoctorName"]; ?></span>
</td>
<td>
<b style="font-size:20px">Speciality:</b>
<span style="font-size:20px"><?php echo $row["Speciality"]; ?></span>
</td>
</tr>

<tr>
<td>
<b style="font-size:20px">Time:</b>
<span style="font-size:20px"><?php echo $row["Time"]; ?></span>
</td>

</tr>

<tr>
<td>
<b style="font-size:20px">Number:</b>
<span style="font-size:20px"><?php echo $row["Number"]; ?></span>
</td>

</tr>

<tr>
<td>
<b style="font-size:20px">Fee:</b>
<span style="font-size:20px"><?php echo $row["Fee"]; ?></span>
</td>

</tr>

</table>
  
  
  <?php
	} } 
  ?>
  <a href="appointment.php" class="btn btn-success" ><button type="button" name="btn"  onclick="window.print()" style="margin-top:10px;background-color:#5CB85C;border:none" > Print</button></a>
  
 