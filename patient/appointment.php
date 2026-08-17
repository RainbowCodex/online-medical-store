<?php
session_start();
if(isset($_SESSION["Uname"]))
{
	echo "";
}
else
{
	 header ('location:../login.php');

			 exit();
}
include("connection.php");
include_once('template/head.php');
include_once('template/header.php');
include_once('template/sidebar.php');

if(isset($_POST['btn']))
{
$ID=$_POST['id'];
	$name=$_POST['name'];
	$cnic=$_POST['cnic'];
    $age=$_POST['age'];
	$dname=$_POST['dname'];
	$spe=$_POST['spe'];
	$fee=$_POST['fee'];
	$time=$_POST['time'];
	$date=$_POST['date'];
	$num=$_POST['num'];
	$query="INSERT INTO `appointment`(`ID`, `PatientName`, `CNIC`, `Age`, `DoctorName`, `Speciality`, `Fee`, `Time`, `Date`, `Number`)VALUES ('$ID','$name','$cnic','$age','$dname',
	'$spe','$fee','$time','$date','$num')";
	
	$run=mysqli_query($con,$query);
	if($run==true)
	{
		echo "<script>alert('Data Added Successfully')</script>";
	}
	else
	{
		echo "<script>alert('Error Occur')</script>";
	}	
}





?>
<script type="text/javascript" src="myjs/jquery.js"></script>
<script type="text/javascript" src="myjs/bootstrap.js"></script>

                  
  <script type="text/javascript">
  
function get()
{
	// alert(val);
	var val = $('#dname').val();
	
	// alert(val);
	// alert(new_val);
	$.ajax({
		type:"POST",
		url:"ajax.php",
		data:'d='+val,
		success:function(value)
		{
			var data = value.split(",");
			$('#spe').val(data[0]);
			$('#time').val(data[1]);
			$('#fee').val(data[2]);
			var time = $(".time").val();
			
			$.ajax({
		  type:'POST',
		 url:'ajax1.php',
		  data:'Dname='+val+'&time='+time,
		  success: function(response) 
		  {
		   // console.log(response);
		   var data = response.split(",");
		   //console.log(data[0]);
		     
          $("#num").html(data[0]);			 
		}
		});
		}
		
	});
}




</script>

  <aside class="right-side">
                <!-- Content Header (Page header) -->
                <section class="content-header">
                    <h1>
                        Appointment
                        <small>Preview</small>
                    </h1>
                    <ol class="breadcrumb">
                        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                        <li><a href="#">Appointment</a></li>
                        
                    </ol>
                </section>

                <!-- Main content -->
                <section class="content">
                    <div class="row">
                        <!-- left column -->
                        <div class="col-md-12">
                            <!-- general form elements -->
                            <div class="box box-primary">
                               
                                <!-- form start -->
                                <form role="form"  method="post">
                                    <div class="box-body">
									
									<div class="row">
									<div class="col-md-12">
                                        <div class="form-group">
                                             <label for="exampleInputEmail1"> Appointment No
											</label>
										<?php
										
										$select1="select IFNULL(max(ID),0)+1 as ID from appointment";
										$run=mysqli_query($con,$select1);
										if($run==true)
										{
											while($row=mysqli_fetch_array($run))
											{
												?>
												<input type="text" class="form-control" name="id" value="<?php echo $row['ID'];?>">
												<?php
											
										}
										}
										?>
												
											
											
                                            
                                        </div>
										</div>
										</div>
										<div class="row">
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Patient Name </label>
                                            
											<!-- <select class="form-control" name="bus_num" id="bus_num">
                                           		<option>Bus Number</option>

                                            		
                                           	</select> -->
											<input type="text" name="name"  class="form-control">
                                        </div>
                                        </div>
							
							
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">CNIC </label>
                                            
											<!-- <select class="form-control" name="bus_num" id="bus_num">
                                           		<option>Bus Number</option>

                                            		
                                           	</select> -->
											<input type="text" name="cnic"  class="form-control">
                                        </div>
                                        </div>
									</div>
										
										<div class="row">
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Date </label>
                                            
											<!-- <select class="form-control" name="bus_num" id="bus_num">
                                           		<option>Bus Number</option>

                                            		
                                           	</select> -->
											<input type="date" name="date"  class="form-control">
                                        </div>
                                        </div>
									</div>
										
										<div class="row">
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1"> Age</label>
                                            <input type="text" name="age"  class="form-control">
                                        </div>
                                        </div>
									
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Doctor Name</label>
                                            <select name="dname" class="form-control" OnChange="get();" id="dname">
<option>Name</option> 
<?php
                                                     include("connection.php");
													$query="select * from doctor";
													$run=mysqli_query($con,$query);
													while($row=mysqli_fetch_array($run)){
													?>

                                            		<option><?php echo $row[1]; ?></option>

                                            		<?php } ?>
</select>
                                        </div>
                                        </div>
									</div>
									
									<div class="row">
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1"> Speciality</label>
                                            <input type="" name="spe" id="spe"  class="form-control">
                                        </div>
                                        </div>
									
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Time </label>
                                            
											
											<input type="" name="time" id="time" class="form-control time">
                                        </div>
                                        </div>
										
									</div>
									<div class="row">
									<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Fee </label>
                                            
											
											<input type="" name="fee" id="fee" class="form-control">
                                        </div>
                                        </div>
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Number</label>
											
                                           <select name="num" class="form-control" id="num">
										   <option>Number</option>
										   
										   </select>
                                        </div>
                                        </div>
									</div>
									
									
									
									
									

                                    </div><!-- /.box-body -->

                                    <div class="box-footer">
									
                                        <button type="submit" class="btn btn-success" name="btn">Save</button>
										
                                    </div>
                                </form>
                            </div><!-- /.box -->
							</div>
							</div>
							
							</section>
							
							
							<!------------------- Tables Data--------------------->
							 <section class="content">
                    
							<!-- get data from database---->
							<div class="row">
                        <div class="col-xs-12">
						<div class="box">
                                <div class="box-header">
                                                                    
                                </div><!-- /.box-header -->
                                <div class="box-body table-responsive">
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
												<th>Patient Name</th>
												<th>CNIC</th>
                                                <th>Age</th>
												<th>Doctor Name</th>
												<th>Speciality</th>
                                                <th>Fee</th>
												<th>Time</th>
												<th>Date</th>
												<th>Number</th>
												
												
                                            </tr>
                                        </thead>
                                        <tbody>
										<?php
										include("connection.php");
										
											

										$select="select * from appointment order by ID desc";
										$run=mysqli_query($con,$select);
										if($run==true)
										{
											while($row=mysqli_fetch_assoc($run))
											{
												echo "<tr><td>".$row['ID']."</td><td>".$row['PatientName']."</td><td>".$row['CNIC']."</td><td>"
												.$row['Age']."</td><td>".$row['DoctorName']."</td><td>".$row['Speciality']."</td><td>".$row['Fee']."</td><td>".$row['Time']."</td><td>"
												.$row['Date']."</td><td>".$row['Number']."</td>";
											;
											
											?>
											
											<?php
											echo "<td><a href='Bill.php?id={$row["ID"]}' class='btn btn-info'>Print</a></td>
											
											
											</tr>"	;
										
											
											
											
											}
											echo "</tbody></table>";
										}
									
										
										?>
										</div><!-- /.box-body -->
                            </div><!-- /.box -->
							
							
							</div>
							</div>
							
							
							
							
							
						</section>	
							</aside>
										
											<script src="http://ajax.googleapis.com/ajax/libs/jquery/2.0.2/jquery.min.js"></script>
        <!-- Bootstrap -->
        <script src="js/bootstrap.min.js" type="text/javascript"></script>
        <!-- DATA TABES SCRIPT -->
        <script src="js/plugins/datatables/jquery.dataTables.js" type="text/javascript"></script>
        <script src="js/plugins/datatables/dataTables.bootstrap.js" type="text/javascript"></script>
        <!-- AdminLTE App -->
        <script src="js/AdminLTE/app.js" type="text/javascript"></script>

        <!-- page script -->
		 
        <script type="text/javascript">
            $(function() {
                $("#example1").dataTable();
                $('#example2').dataTable({
                    "bPaginate": true,
                    "bLengthChange": false,
                    "bFilter": false,
                    "bSort": true,
                    "bInfo": true,
                    "bAutoWidth": false
                });
            });
        </script>
		<script type="text/javascript" src="myjs/jquery.js"></script>
<script type="text/javascript" src="myjs/bootstrap.js"></script>
                 
                                
								
								
                 
  <!-- jQuery 2.0.2 -->
  <!-- jQuery 2.0.2 -->
        <script src="http://ajax.googleapis.com/ajax/libs/jquery/2.0.2/jquery.min.js"></script>
        <!-- Bootstrap -->
        <script src="../../js/bootstrap.min.js" type="text/javascript"></script>
        <!-- DATA TABES SCRIPT -->
        <script src="../../js/plugins/datatables/jquery.dataTables.js" type="text/javascript"></script>
        <script src="../../js/plugins/datatables/dataTables.bootstrap.js" type="text/javascript"></script>
        <!-- AdminLTE App -->
        <script src="../../js/AdminLTE/app.js" type="text/javascript"></script>
        <script type="text/javascript">

/*function gettime(time)
{
	var val = $('#dep_city').val();
	var new_val = $('#arr_city').val();
	//alert(arr_city);
	$.ajax({
		type:"POST",
		url:"new_file.php",
	 	data:'Tim='+val+'&arr='+new_val+'&time='+time,
	 	success:function(value)
	 	{
	 		var data = value.split(",");
	 		console.log(data);
	 		$("#bus_num").val(data[0]);
			$("#seat").html(data[1]);
	 	}
		
	 });
}
        </script>
        <!-- page script -->
        <script type="text/javascript">
            $(function() {
                $("#example1").dataTable();
                $('#example2').dataTable({
                    "bPaginate": true,
                    "bLengthChange": false,
                    "bFilter": false,
                    "bSort": true,
                    "bInfo": true,
                    "bAutoWidth": false
                });
            });
        </script>
                */
       

      

   

							
							 <!-- jQuery 2.0.2 -->
        
							 						
 
	