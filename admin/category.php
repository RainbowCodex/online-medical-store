<?php
session_start();
if(isset($_SESSION["Uname"]))
{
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
    $catname=$_POST['catname'];

    $query="INSERT INTO categories(id,name)
            VALUES('$ID','$catname')";

    $run=mysqli_query($con,$query);

    if($run)
        echo "<script>alert('Category Added Successfully')</script>";
    else
        echo "<script>alert('Error Occurred')</script>";
}
?>

<aside class="right-side">

<section class="content-header">
    <h1>
        Category Management
        <small>Medicine Categories</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Categories</a></li>
    </ol>
</section>

<section class="content">
<div class="row">
<div class="col-md-12">

<div class="box box-primary">

<form role="form" method="post">
<div class="box-body">

<div class="row">
<div class="col-md-12">
<div class="form-group">
<label>ID</label>

<?php
$select1="select IFNULL(max(id),0)+1 as ID from categories";
$run=mysqli_query($con,$select1);
$row=mysqli_fetch_assoc($run);
?>

<input type="text" class="form-control" style="width:400px"
       name="id" value="<?php echo $row['ID']; ?>" readonly>

</div>
</div>
</div>


<div class="row">
<div class="col-md-6">
<div class="form-group">
<label>Category Name</label>
<input type="text" class="form-control" name="catname" required>
</div>
</div>
</div>

</div>

<div class="box-footer">
<button type="submit" class="btn btn-success" name="btn">Submit</button>
</div>

</form>
</div>
</div>
</div>
</section>



<!------------------- Table --------------------->

<section class="content">
<div class="row">
<div class="col-xs-12">

<div class="box">
<div class="box-body table-responsive">

<table id="example1" class="table table-bordered table-striped">
<thead>
<tr>
<th>ID</th>
<th>Category Name</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php

$select="select * from categories";
$run=mysqli_query($con,$select);

while($row=mysqli_fetch_assoc($run))
{
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>

<td>
<a href="Dell/delcategory.php?id=<?php echo $row['id']; ?>"
   class="btn btn-danger"
   onclick="return confirm('Delete this category?')">
Delete
</a>
</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</div>
</div>
</section>

</aside>



<script src="http://ajax.googleapis.com/ajax/libs/jquery/2.0.2/jquery.min.js"></script>
<script src="js/bootstrap.min.js" type="text/javascript"></script>
<script src="js/plugins/datatables/jquery.dataTables.js" type="text/javascript"></script>
<script src="js/plugins/datatables/dataTables.bootstrap.js" type="text/javascript"></script>
<script src="js/AdminLTE/app.js" type="text/javascript"></script>

<script type="text/javascript">
$(function() {
    $("#example1").dataTable();
});
</script>