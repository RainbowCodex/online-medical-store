<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION["Uname"]) || $_SESSION["Role"] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

include("../connection.php");

include_once('template/head.php');
include_once('template/header.php');
include_once('template/sidebar.php');
$dateCondition = "";

/* ---------------- summary ---------------- */

$summary = mysqli_query($con,"
    SELECT 
        COUNT(*) AS total_orders,
        IFNULL(SUM(o.total_amount),0) AS total_sales
    FROM orders o
    WHERE o.status IN ('Approved','Shipped','Delivered')
    $dateCondition
");

$sum = mysqli_fetch_assoc($summary);


/* ---------------- best selling ---------------- */

$best = mysqli_query($con,"
    SELECT 
        oi.medicine_name,
        SUM(oi.quantity) AS sold_qty
    FROM order_items oi
    JOIN orders o ON o.id = oi.order_id
    GROUP BY oi.medicine_id
    ORDER BY sold_qty DESC
    LIMIT 10
");


/* ---------------- inventory (with supplier) ---------------- */

$inventory = mysqli_query($con,"
    SELECT 
        m.id,
        m.name,
        m.brand,
        m.stock,
        m.expiry,
        s.name AS supplier_name
    FROM medicines m
    LEFT JOIN suppliers s 
        ON m.preferred_supplier_id = s.id
    ORDER BY m.stock ASC
");


/* ---------------- low stock ---------------- */

$low_stock = mysqli_query($con,"
    SELECT id,name,brand,stock
    FROM medicines
    WHERE stock <= 10
    ORDER BY stock ASC
");


/* ---------------- expiry alert ---------------- */

$expiry = mysqli_query($con,"
    SELECT name,brand,expiry
    FROM medicines
    WHERE expiry IS NOT NULL
      AND expiry <= DATE_ADD(CURDATE(),INTERVAL 30 DAY)
    ORDER BY expiry ASC
");
?>

<aside class="right-side">

<section class="content-header">
    <h1>Reports & Inventory</h1>
</section>

<section class="content">
<form method="get" class="form-inline" style="margin-bottom:15px;">
    <label>Sales Filter:</label>
    <select name="period" class="form-control" onchange="this.form.submit()">
        <option value="">All Time</option>
        <option value="week"  <?php if(@$_GET['period']=='week')  echo 'selected'; ?>>This Week</option>
        <option value="month" <?php if(@$_GET['period']=='month') echo 'selected'; ?>>This Month</option>
        <option value="year"  <?php if(@$_GET['period']=='year')  echo 'selected'; ?>>This Year</option>
    </select>
</form>
<?php
$period = isset($_GET['period']) ? $_GET['period'] : '';

$dateCondition = "";

if($period == 'week'){
    $dateCondition = " AND DATE(o.order_date) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
}
elseif($period == 'month'){
    $dateCondition = " AND MONTH(o.order_date)=MONTH(CURDATE()) 
                       AND YEAR(o.order_date)=YEAR(CURDATE())";
}
elseif($period == 'year'){
    $dateCondition = " AND YEAR(o.order_date)=YEAR(CURDATE())";
}
?>
<!-- summary -->
<div class="row">
    <div class="col-md-6">
        <div class="box box-success">
            <div class="box-body">
                <h4>Total Orders</h4>
                <h3><?php echo $sum['total_orders']; ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="box box-primary">
            <div class="box-body">
                <h4>Total Sales</h4>
                <h3>Rs <?php echo number_format($sum['total_sales'],2); ?></h3>
            </div>
        </div>
    </div>
</div>


<!-- best selling -->
<div class="box">
<div class="box-header">
<h3 class="box-title">Best Selling Medicines</h3>
</div>

<div class="box-body table-responsive">
<table class="table table-bordered">
<tr>
<th>Medicine</th>
<th>Total Sold</th>
</tr>

<?php while($b = mysqli_fetch_assoc($best)){ ?>
<tr>
<td><?php echo $b['medicine_name']; ?></td>
<td><?php echo $b['sold_qty']; ?></td>
</tr>
<?php } ?>
</table>
</div>
</div>


<!-- inventory -->
<div class="box">
<div class="box-header">
<h3 class="box-title">Inventory Levels</h3>
</div>

<div class="box-body table-responsive">
<table class="table table-bordered">
<tr>
<th>Name</th>
<th>Brand</th>
<th>Stock</th>
<th>Expiry</th>
<th>Supplier</th>
</tr>

<?php while($i = mysqli_fetch_assoc($inventory)){ ?>
<tr <?php if($i['stock']<=10) echo 'style="background:#f2dede"'; ?>>
<td><?php echo $i['name']; ?></td>
<td><?php echo $i['brand']; ?></td>
<td><?php echo $i['stock']; ?></td>
<td><?php echo $i['expiry']; ?></td>
<td><?php echo !empty($i['supplier_name']) ? $i['supplier_name'] : 'Not assigned'; ?></td>
</tr>
<?php } ?>
</table>
</div>
</div>


<!-- low stock -->
<div class="box box-danger">
<div class="box-header">
<h3 class="box-title">Low Stock Alerts</h3>
</div>

<div class="box-body table-responsive">
<table class="table table-bordered">
<tr>
<th>Medicine</th>
<th>Brand</th>
<th>Stock</th>
</tr>

<?php while($l = mysqli_fetch_assoc($low_stock)){ ?>
<tr>
<td><?php echo $l['name']; ?></td>
<td><?php echo $l['brand']; ?></td>
<td><?php echo $l['stock']; ?></td>
</tr>
<?php } ?>
</table>
</div>
</div>


<!-- expiry -->
<div class="box box-warning">
<div class="box-header">
<h3 class="box-title">Expiry Alerts (Next 30 Days)</h3>
</div>

<div class="box-body table-responsive">
<table class="table table-bordered">
<tr>
<th>Medicine</th>
<th>Brand</th>
<th>Expiry Date</th>
</tr>

<?php while($e = mysqli_fetch_assoc($expiry)){ ?>
<tr>
<td><?php echo $e['name']; ?></td>
<td><?php echo $e['brand']; ?></td>
<td><?php echo $e['expiry']; ?></td>
</tr>
<?php } ?>
</table>
</div>
</div>

</section>
</aside>