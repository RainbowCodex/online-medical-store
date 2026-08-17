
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
                            <a href="medicine.php">
                                <i class="fa fa-dashboard"></i> <span>Medicine Detail</span>
                            </a>
                        </li>
						<li>
                            <a href="category.php">
                                <i class="fa fa-dashboard"></i> <span>Add Categories</span>
                            </a>
                        </li>
                        <li>
                            <a href="orders.php">
                                <i class="fa fa-th"></i> <span>Check Orders </span> 
                            </a>
                        </li>
                           <li>
                            <a href="sales_report.php">
                                <i class="fa fa-bar-chart-o"></i> <span>Reports & Inventory </span> 
                            </a>
                        </li>
						<li>
                            <a href="suppliers.php">
                                <i class="fa fa-table"></i> <span>Suppliers </span> 
                            </a>
                        </li>
						<li>
                            <a href="medicine_supplier.php">
                                <i class="fa fa-table"></i> <span>Medicine Suppliers </span> 
                            </a>
                        </li>
						<li>
                            <a href="adduser.php">
                                <i class="fa fa-table"></i> <span>Add Account </span> 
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
			