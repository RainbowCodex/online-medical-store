<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION["Uname"]) || $_SESSION["Role"] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

include("../connection.php");

/* ---------- update preferred supplier ---------- */
if(isset($_POST['save_supplier'])){

    $medicine_id  = intval($_POST['medicine_id']);
    $supplier_id  = $_POST['supplier_id'];

    if($supplier_id == ''){
        $supplier_id = "NULL";
    }else{
        $supplier_id = intval($supplier_id);
    }

    mysqli_query($con,"
        UPDATE medicines
        SET preferred_supplier_id = $supplier_id
        WHERE id = '$medicine_id'
    ");
}

/* ---------- fetch medicines ---------- */
$medicines = mysqli_query($con,"
    SELECT id,name,brand,preferred_supplier_id
    FROM medicines
    ORDER BY name
");

/* ---------- fetch suppliers ---------- */
$suppliers = mysqli_query($con,"SELECT id,name FROM suppliers");

$supplierList = [];
while($s = mysqli_fetch_assoc($suppliers)){
    $supplierList[] = $s;
}

include_once('template/head.php');
include_once('template/header.php');
include_once('template/sidebar.php');
?>

<aside class="right-side">

<section class="content-header">
<h1>Medicine – Preferred Supplier</h1>
</section>

<section class="content">

<div class="box">

<div class="box-body table-responsive">

<table class="table table-bordered">
<tr>
<th>ID</th>
<th>Medicine</th>
<th>Brand</th>
<th>Preferred Supplier</th>
<th>Action</th>
</tr>

<?php while($m = mysqli_fetch_assoc($medicines)){ ?>

<tr>
<form method="post">
<td><?php echo $m['id']; ?></td>

<td><?php echo $m['name']; ?></td>

<td><?php echo $m['brand']; ?></td>

<td>
<select name="supplier_id" class="form-control">
<option value="">-- None --</option>

<?php foreach($supplierList as $sp){ ?>
<option value="<?php echo $sp['id']; ?>"
<?php if($m['preferred_supplier_id']==$sp['id']) echo 'selected'; ?>>
<?php echo $sp['name']; ?>
</option>
<?php } ?>

</select>
</td>

<td>
<input type="hidden" name="medicine_id" value="<?php echo $m['id']; ?>">
<button type="submit" name="save_supplier" class="btn btn-primary btn-sm">
Save
</button>
</td>
</form>
</tr>

<?php } ?>

</table>

</div>
</div>

</section>
</aside>