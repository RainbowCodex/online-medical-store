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
	$desig=$_POST['desig'];
    $spe=$_POST['spe'];
	$fee=$_POST['fee'];
	$time=$_POST['time'];
	$no=$_POST['no'];
	$query="INSERT INTO `doctor`(`ID`, `Name`,`Designation`,`Speciality`, `Fee`,`Time`,`ContactNo`)VALUES ('$ID','$name','$desig','$spe','$fee','$time','$no')";
	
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


  <aside class="right-side">
                <!-- Content Header (Page header) -->
                <section class="content-header">
                    <h1>
                        Doctor Portfolio
                        <small>Preview</small>
                    </h1>
                    <ol class="breadcrumb">
                        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                        <li><a href="#">Doctor</a></li>
                        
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
                                <form role="form" method="post" >
                                    <div class="box-body">
									
									<div class="row">
									<div class="col-md-12">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1"> ID
											</label>
										<?php
										
										$select1="select IFNULL(max(ID),0)+1 as ID from doctor";
										$run=mysqli_query($con,$select1);
										if($run==true)
										{
											while($row=mysqli_fetch_array($run))
											{
												?>
												<input type="text" style="width:400px" class="form-control" name="id" value="<?php echo $row['ID'];?>">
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
                                            <label for="exampleInputPassword1"> Name</label>
                                            
											<input type="text" class="form-control" name="name">
											
                                        </div>
                                        </div>
									
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1"> Designation</label>
                                            <input type="text" class="form-control" name="desig">
                                        </div>
                                        </div>
									</div>
										
										<div class="row">
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1"> Speciality</label>
                                            <select name="spe" class="form-control">
<option>Speciality</option> 
<?php
                                                     include("connection.php");
													$query="select * from speciality";
													$run=mysqli_query($con,$query);
													while($row=mysqli_fetch_array($run)){
													?>

                                            		<option><?php echo $row[1]; ?></option>

                                            		<?php } ?>
</select>
                                        </div>
                                        </div>
									
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Fee</label>
                                            <input type="text" class="form-control" name="fee">
                                        </div>
                                        </div>
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Time</label>
                                            <input type="text" class="form-control" name="time">
                                        </div>
                                        </div>
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Contact No</label>
                                            <input type="text" class="form-control" name="no">
                                        </div>
                                        </div>
									</div>
									
									
									
									

                                    </div><!-- /.box-body -->

                                    <div class="box-footer">
                                        <button type="submit" class="btn btn-success" name="btn">Submit</button>
                                    </div>
                                </form>
                            </div><!-- /.box -->
							</div>
							</div>
							
							</section>
							
							
							<!------------------- Tables Data--------------------->
							 <section class="content">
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
                                                <th>Name</th>
												<th>Designation</th>
                                                <th>Speciality</th>
                                                <th>Fee</th>
												<th>Time</th>
												<th>Contact No</th>
                                            </tr>
                                        </thead>
                                        <tbody>
										<?php
										include("connection.php");
										
											

										$select="select * from doctor";
										$run=mysqli_query($con,$select);
										if($run==true)
										{
											while($row=mysqli_fetch_assoc($run))
											{
												echo "<tr><td>".$row['ID']."</td><td>".$row['Name']."</td><td>".$row['Designation']."</td><td>"
												.$row['Speciality']."</td><td>".$row['Fee']."</td><td>".$row['Time']."</td><td>".$row['ContactNo']."</td>";
												
											
											
											?>
											
											<?php
											echo "<td><a href='Dell/deldoctor.php?id={$row["ID"]}' class='btn btn-danger'>Delete</a></td>
											
											</tr>"	;
										
											
											
											
											}
											echo "</tbody></table>";
										}
									
										
										?>
										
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
                                    
                                
								
								</div><!-- /.box-body -->
                            </div><!-- /.box -->
							
							
							</div>
							</div>
						</section>	
							</aside>
                  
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
                </section><!-- /.content -->
            </aside><!-- /.right-side -->
       

      

   

							
							 <!-- jQuery 2.0.2 -->
        
							 						
 
	