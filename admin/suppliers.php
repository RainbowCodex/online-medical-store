<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION["Uname"]) || $_SESSION["Role"] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

include("../connection.php");

/* ---------- add supplier ---------- */
if(isset($_POST['add_supplier'])){

    $name    = mysqli_real_escape_string($con,$_POST['name']);
    $phone   = mysqli_real_escape_string($con,$_POST['phone']);
    $email   = mysqli_real_escape_string($con,$_POST['email']);
    $address = mysqli_real_escape_string($con,$_POST['address']);

    mysqli_query($con,"
        INSERT INTO suppliers(name,phone,email,address)
        VALUES('$name','$phone','$email','$address')
    ");
}

/* ---------- delete supplier ---------- */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($con,"DELETE FROM suppliers WHERE id='$id'");
}

/* ---------- fetch ---------- */
$suppliers = mysqli_query($con,"SELECT * FROM suppliers ORDER BY id DESC");

include_once('template/head.php');
include_once('template/header.php');
include_once('template/sidebar.php');
?>

<aside class="right-side">

<section class="content-header">
<h1>Supplier Management</h1>
</section>

<section class="content">

<div class="row">

<div class="col-md-5">

<div class="box box-primary">
<div class="box-header">
<h3 class="box-title">Add Supplier</h3>
</div>

<form method="post">

<div class="box-body">

<div class="form-group">
<label>Supplier Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="form-group">
<label>Phone</label>
<input type="text" name="phone" class="form-control">
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="form-group">
<label>Address</label>
<textarea name="address" class="form-control"></textarea>
</div>

</div>

<div class="box-footer">
<button type="submit" name="add_supplier" class="btn btn-success">Save</button>
</div>

</form>
</div>
</div>



<div class="col-md-7">

<div class="box">
<div class="box-header">
<h3 class="box-title">Suppliers List</h3>
</div>

<div class="box-body table-responsive">

<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php while($s = mysqli_fetch_assoc($suppliers)){ ?>
<tr>
<td><?php echo $s['id']; ?></td>
<td><?php echo $s['name']; ?></td>
<td><?php echo $s['phone']; ?></td>
<td><?php echo $s['email']; ?></td>
<td>
<a class="btn btn-danger btn-sm"
   href="suppliers.php?delete=<?php echo $s['id']; ?>"
   onclick="return confirm('Delete supplier?')">
Delete
</a>
</td>
</tr>
<?php } ?>

</table>

</div>
</div>
</div>

</div>

</section>
</aside>