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
	$time=$_POST['name'];
	
	$query="INSERT INTO `availabletime`(`ID`, `Number`)VALUES ('$ID','$time')";
	
	$run1=mysqli_query($con,$query);
	if($run1==true)
	{
		echo "<script>alert('Data Added Successfully')</script>";
		

	}
	else
	{
		echo "<script>alert('Error Occur')</script>";
	}
	
}


$select1 = "Select IFNULL(max(ID),0)+1 AS ID from availabletime";
											$run = mysqli_query($con,$select1);
?>

  
          <aside class="right-side">
                <!-- Content Header (Page header) -->
                <section class="content-header">
                    <h1>
					<b>
                    Time Slot
                        </b>
                    </h1>
                   
                </section>

                <!-- Main content -->
                <section class="content">
                    <div class="row">
                        <!-- left column -->
                        <div class="col-md-12">
                            <!-- general form elements -->
                            <div class="box box-primary">
                               
                                <!-- form start -->
                                <form role="form" method="post">
                                    <div class="box-body">
									
									<div class="row">
									<div class="col-md-12">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">ID</label>
											
											<?php
											include( 'connection.php');
											
											if($run==true)
											{
												while($row = mysqli_fetch_array($run))
												{
													?>

                                        <input type="text" name="id" value="<?php echo $row['ID'];?>" class="form-control" />
											
											<?php
												}
											}
											?>
											
											
                                        </div>
										</div>
										</div>
										
										<div class="row">
										
								<div class="col-sm-12">
                                        <div class="form-group">
                                           <label for="exampleInputPassword1" >Number</label> 
										    <input type="text" class="form-control" name="name" >
								
                                        </div>
                                        </div>
										</div>
										
										
                                    <!-- /.box-body -->

                                   
	<div class="box-footer">
	<div class = "row">
	<div class="col-sm-6">
	</div>
	<div class="col-sm-6">
                                   
                                     <button type="submit" class="btn btn-success" name="btn">Submit</button>
                                    </div>
                                </form>
                            </div><!-- /.box -->
							</div>
							</div>
							 </section>
							 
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
                                                
												<th colspan="2">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
										<?php
										include("connection.php");
										$select="select * from availabletime";
										$run=mysqli_query($con,$select);
										if($run==true)
										{
											while($row=mysqli_fetch_assoc($run))
											{
												echo "<tr><td>".$row['ID']."</td><td>".$row['Number']."</td>"
												;
											
											
											?>
											
											<?php
											echo "<td><a href='Dell/deltime.php?id={$row["ID"]}' class='btn btn-danger'>Delete</a></td>
											
											</tr>"	;
										
											
											
											
											}
											echo "</tbody></table>";
										}
									
										
										?>
										
                            
                   
                        </div>
                    </div>
					 
                        </div>
                    </div>
					    </div>
                  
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
        
							 						
 
	