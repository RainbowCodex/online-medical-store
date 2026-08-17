
<div class="wrapper row-offcanvas row-offcanvas-left">
            <!-- Left side column. contains the logo and sidebar -->
            <aside class="left-side sidebar-offcanvas">
                <!-- sidebar: style can be found in sidebar.less -->
                <section class="sidebar">
                    <!-- Sidebar user panel -->
                    <div class="user-panel">
                        <div class="pull-left image">
                            <img src="img/avatar3.png" class="img-circle" alt="User Image" />
                        </div>
                        <div class="pull-left info">
                            <p><?php echo "Welcome ".$_SESSION["Uname"]; ?></p>

                            <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
                        </div>
                    </div>
                    <!-- search form -->
                    
                    <!-- /.search form -->
                    <!-- sidebar menu: : style can be found in sidebar.less -->
                    <ul class="sidebar-menu">
                        <li class="active">
                            <a href="myorder.php">
                                <i class="fa fa-dashboard"></i> <span>My Orders</span>
                            </a>
                        </li>
					
                        
						
						
                      <li>
                            <a href="logout.php">
                                <i class="fa fa-edit"></i><span>LogOut </span> 
                            </a>
                        </li>

                       
                    </ul>
                </section>
                <!-- /.sidebar -->
            </aside>
			