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
	$name=$_POST['uname'];
	$pass=$_POST['pass'];
	$role=$_POST['role'];
	$query="INSERT INTO `login`(`ID`, `UserName`,`Password`,`Role`)VALUES ('$ID','$name','$pass','$role')";
	
	$run=mysqli_query($con,$query);
	if($run==true)
	{
		echo "<script>alert('User Added Successfully')</script>";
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
                        Add New User
                        <small>Preview</small>
                    </h1>
                    <ol class="breadcrumb">
                        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                        <li><a href="#">Add New User</a></li>
                        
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
                                            <label for="exampleInputEmail1">User ID
											</label>
										<?php
										
										$select1="select IFNULL(max(ID),0)+1 as RegNo from login";
										$run=mysqli_query($con,$select1);
										if($run==true)
										{
											while($row=mysqli_fetch_array($run))
											{
												?>
												<input type="text" class="form-control" name="reg" value="<?php echo $row['RegNo'];?>">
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
                                            <label for="exampleInputPassword1"> UserName</label>
                                            <input type="text" class="form-control" name="uname">
                                        </div>
                                        </div>
									<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1"> Password</label>
                                            <input type="text" class="form-control" name="pass">
                                        </div>
                                        </div>
										<div class="col-md-6">
                                        <div class="form-group">
                                            <label for="exampleInputPassword1"> Role</label>
                                            <select name="role">
											<option>Admin</option>
											<option>patient</option>
											</select>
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
                                                <th>UserID</th>
                                                <th>User Name</th>
                                                <th>Password</th>
												<th>Role</th>
												<th colspan="2">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
										<?php
										include("connection.php");
										$select="select * from login";
										$run=mysqli_query($con,$select);
										if($run==true)
										{
											while($row=mysqli_fetch_assoc($run))
											{
												echo "<tr><td>".$row['ID']."</td><td>".$row['UserName']."</td><td>".$row['Password']."</td><td>".
												$row['Role']."</td>";
											
											
											?>
											
											<?php
											echo "<td><a href='Dell/deluser.php?id={$row["ID"]}' class='btn btn-danger'>Delete</a></td>
											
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
        
							 						
 
	