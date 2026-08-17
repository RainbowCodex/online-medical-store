<?php
session_start();
if(!isset($_SESSION["Uname"]))
{
    header('location:../login.php');
    exit();
}

include("connection.php");
include_once('template/head.php');
include_once('template/header.php');
include_once('template/sidebar.php');

/* ===========================
   HANDLE EDIT MODE
=========================== */
$edit_mode = false;
$row_edit = [];

if(isset($_GET['edit']))
{
    $edit_id = $_GET['edit'];
    $edit_mode = true;

    $sql = "SELECT * FROM medicines WHERE id='$edit_id'";
    $res = mysqli_query($con,$sql);
    $row_edit = mysqli_fetch_assoc($res);
}

/* ===========================
   HANDLE ADD / UPDATE
=========================== */
if(isset($_POST['btn']))
{
    $name   = $_POST['name'];
    $brand  = $_POST['brand'];
    $cat    = $_POST['cat'];
    $price  = $_POST['price'];
    $stock  = $_POST['stock'];
    $expiry = $_POST['expiry'];
    $rx     = $_POST['rx'];
    $dosage = $_POST['dosage'];
    $inter  = $_POST['interactions'];

    // Handle image upload
    $imgName = "";
    if(!empty($_FILES['image']['name']))
    {
        $imgName = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/".$imgName);
    }

    if(!empty($_POST['edit_id']))
    {
        // UPDATE
        $edit_id = $_POST['edit_id'];
        $update_sql = "UPDATE medicines SET 
            name='$name',
            brand='$brand',
            category_id='$cat',
            price='$price',
            stock='$stock',
            expiry='$expiry',
            requires_prescription='$rx',
            dosage='$dosage',
            interactions='$inter'";

        if($imgName != "")
        {
            $update_sql .= ", image='$imgName'";
        }

        $update_sql .= " WHERE id='$edit_id'";

        $run = mysqli_query($con,$update_sql);

        if($run)
            echo "<script>alert('Medicine Updated Successfully'); window.location='medicine.php';</script>";
        else
            echo "<script>alert('Error Occurred While Updating')</script>";
    }
    else
    {
        // INSERT
        $query = "INSERT INTO medicines
            (name,brand,category_id,price,stock,expiry,requires_prescription,dosage,interactions,image)
            VALUES
            ('$name','$brand','$cat','$price','$stock','$expiry','$rx','$dosage','$inter','$imgName')";

        $run = mysqli_query($con,$query);

        if($run)
            echo "<script>alert('Medicine Added Successfully')</script>";
        else
            echo "<script>alert('Error Occurred While Adding Medicine')</script>";
    }
}
?>

<aside class="right-side">
<section class="content-header">
<h1>Medicine Management <small>Add / Update Medicine</small></h1>
</section>

<section class="content">
<div class="row">
<div class="col-md-12">

<div class="box box-primary">

<form role="form" method="post" enctype="multipart/form-data">

<div class="box-body">

<div class="row">
<div class="col-md-6">
<div class="form-group">
<label>Medicine Name</label>
<input type="text" name="name" class="form-control" required
value="<?php if($edit_mode) echo $row_edit['name']; ?>">
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Brand</label>
<input type="text" name="brand" class="form-control"
value="<?php if($edit_mode) echo $row_edit['brand']; ?>">
</div>
</div>
</div>

<div class="row">
<div class="col-md-6">
<div class="form-group">
<label>Category</label>
<select name="cat" class="form-control" required>
<?php
$cats = mysqli_query($con,"SELECT * FROM categories");
while($c = mysqli_fetch_assoc($cats))
{
    $selected = "";
    if($edit_mode && $c['id'] == $row_edit['category_id']) $selected="selected";
    echo "<option value='{$c['id']}' $selected>{$c['name']}</option>";
}
?>
</select>
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Price</label>
<input type="number" name="price" class="form-control" required
value="<?php if($edit_mode) echo $row_edit['price']; ?>">
</div>
</div>
</div>

<div class="row">
<div class="col-md-6">
<div class="form-group">
<label>Stock</label>
<input type="number" name="stock" class="form-control"
value="<?php if($edit_mode) echo $row_edit['stock']; ?>">
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Expiry Date</label>
<input type="date" name="expiry" class="form-control"
value="<?php if($edit_mode) echo $row_edit['expiry']; ?>">
</div>
</div>
</div>

<div class="row">
<div class="col-md-6">
<div class="form-group">
<label>Requires Prescription</label>
<select name="rx" class="form-control">
<option value="0" <?php if($edit_mode && $row_edit['requires_prescription']==0) echo "selected"; ?>>No</option>
<option value="1" <?php if($edit_mode && $row_edit['requires_prescription']==1) echo "selected"; ?>>Yes</option>
</select>
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Medicine Image</label>
<input type="file" name="image" class="form-control">
<?php if($edit_mode && $row_edit['image']!="") { ?>
<img src="../uploads/<?php echo $row_edit['image']; ?>" width="60" style="margin-top:5px;">
<?php } ?>
</div>
</div>
</div>

<div class="row">
<div class="col-md-6">
<div class="form-group">
<label>Dosage</label>
<textarea name="dosage" class="form-control"><?php if($edit_mode) echo $row_edit['dosage']; ?></textarea>
</div>
</div>

<div class="col-md-6">
<div class="form-group">
<label>Interactions</label>
<textarea name="interactions" class="form-control"><?php if($edit_mode) echo $row_edit['interactions']; ?></textarea>
</div>
</div>
</div>

</div>

<div class="box-footer">
<?php if($edit_mode){ ?>
<input type="hidden" name="edit_id" value="<?php echo $row_edit['id']; ?>">
<button type="submit" class="btn btn-primary" name="btn">Update Medicine</button>
<a href="medicine.php" class="btn btn-default">Cancel</a>
<?php } else { ?>
<button type="submit" class="btn btn-success" name="btn">Add Medicine</button>
<?php } ?>
</div>

</form>
</div>
</div>
</div>
</section>

<!-- ================= TABLE ================= -->

<section class="content">
<div class="row">
<div class="col-xs-12">

<div class="box">
<div class="box-header">
<h3 class="box-title">Medicines List</h3>
</div>

<div class="box-body table-responsive">

<table id="example1" class="table table-bordered table-striped">

<thead>
<tr>
<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Brand</th>
<th>Category</th>
<th>Price</th>
<th>Stock</th>
<th>Expiry</th>
<th>Rx</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
$select = "SELECT m.*, c.name AS cname 
           FROM medicines m
           LEFT JOIN categories c ON m.category_id = c.id
           ORDER BY m.id DESC";

$run = mysqli_query($con,$select);

while($row = mysqli_fetch_assoc($run))
{
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php if($row['image']!=""){ ?><img src="../uploads/<?php echo $row['image']; ?>" width="60"><?php } ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['brand']; ?></td>
<td><?php echo $row['cname']; ?></td>
<td><?php echo $row['price']; ?></td>
<td><?php echo $row['stock']; ?></td>
<td><?php echo $row['expiry']; ?></td>
<td><?php echo $row['requires_prescription']==1?'Yes':'No'; ?></td>
<td>
<a href="medicine.php?edit=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
<a href="Dell/delmedicine.php?id=<?php echo $row['id']; ?>" 
   class="btn btn-danger btn-sm" 
   onclick="return confirm('Delete this medicine?')">Delete</a>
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

<script>
$(function () {
    $("#example1").dataTable();
});
</script>