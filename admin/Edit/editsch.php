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
$ID=$_POST['reg'];
	$dept=$_POST['dept'];
	$arrival=$_POST['arrival'];
	$time=$_POST['time'];
	
	$query="INSERT INTO `Schedule`(`ID`, `Departure`,`Arrival`,`Time`)VALUES ('$ID','$dept','$arrival','$time')";
	
	$run=mysqli_query($con,$query);
	if($run==true)
	{
		echo "<script>alert('Schedule Added Successfully')</script>";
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
                        Add Bus Schedule
                        <small>Preview</small>
                    </h1>
                    <ol class="breadcrumb">
                        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                        <li><a href="#">Schedule</a></li>
                        
                    </ol>
                </section>

                <!-- Main content -->
                <section class="content">
                    <div class="row">
                        <!-- left column -->
                        <div class="col-md-12">
                            <!-- general form elements -->
                            <div class="box box-primary">
                               <?php
							   include("connection.php");
							   if(isset($_GET['id']))
							   {   
							
	$id=$_GET['id'];
	$query="select * from Schedule where ID='$id'";
	$run=mysqli_query($con,$query);
	$row=mysqli_fetch_assoc($run);
							   
							   ?>
                                <!-- form start -->
                                <form role="form" method="post" >
                                    <div class="box-body">
									
									<div class="row">
									<div class="col-md-12">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1"> ID
											</label>
										
												<input type="text" class="form-control" name="id" value="<?php echo $row['id'];?>">
												
											
											
                                            
                                        </div>
										</div>
										</div>
										
										<div class="row">
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1"> Departure</label>
                                            
											<select name="dept" class="form-control">
                                               
													

                                            		<option><?php echo $row['Departure'];?></option>

                                            	
										</select>
											
                                        </div>
                                        </div>
									</div>
										<div class="row">
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1"> Arrival</label>
                                            <select name="arrival" class="form-control">
                                                

                                            		<option><?php echo $row['Arrival']; ?></option>

                                            		
												</select>
                                        </div>
                                        </div>
									</div>
										<div class="row">
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1"> Time</label>
                                            <input type="text" class="form-control" name="time" value="<?php echo $row['Time'];?>">
                                        </div>
                                        </div>
									</div>
										
										
										

                                    </div><!-- /.box-body -->

                                    <div class="box-footer">
                                        <button type="submit" class="btn btn-primary" name="btn">Submit</button>
                                    </div>
                                </form>
								<?php
                                    }
                                     ?>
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
                                    <h3 class="box-title">Data Table With Full Features</h3>                                    
                                </div><!-- /.box-header -->
                                <div class="box-body table-responsive">
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Departure</th>
												<th>Arrival</th>
                                                <th>Time</th>
												
                                            </tr>
                                        </thead>
                                        <tbody>
										<?php
										include("connection.php");
										$select="select * from Schedule";
										$run=mysqli_query($con,$select);
										if($run==true)
										{
											while($row=mysqli_fetch_assoc($run))
											{
												echo "<tr><td>".$row['ID']."</td><td>".$row['Departure']."</td><td>".$row['Arrival']."</td><td>"
												.$row['Time']."</td>";
											
											
										
											
											
											echo "<td><a href='Dell/delsch.php?id={$row["ID"]}' class='btn btn-danger'>Delete</a></td>
											<td><a href='Edit/editsch.php?id={$row["ID"]}' class='btn btn-info'>Edit</a></td>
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
        
							 						
 
	