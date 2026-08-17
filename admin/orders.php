<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION["Uname"]) || $_SESSION["Role"] != 'Admin')
{
    header("Location: ../login.php");
    exit();
}

include("../connection.php");

/* -----------------------------
   Update order status
------------------------------*/
if(isset($_POST['update_status']))
{
    $order_id   = intval($_POST['order_id']);
    $new_status = mysqli_real_escape_string($con, $_POST['status']);

    /* get current status first */
    $oldRes = mysqli_query($con,"SELECT status FROM orders WHERE id='$order_id'");
    $oldRow = mysqli_fetch_assoc($oldRes);
    $old_status = $oldRow['status'];

    /* update status */
    mysqli_query($con,"
        UPDATE orders 
        SET status='$new_status'
        WHERE id='$order_id'
    ");

    /* reduce stock ONLY when moving to Shipped */
    if($old_status != 'Shipped' && $new_status == 'Shipped')
    {
        $items = mysqli_query($con,"
            SELECT medicine_id, quantity
            FROM order_items
            WHERE order_id='$order_id'
        ");

        while($it = mysqli_fetch_assoc($items))
        {
            $mid = $it['medicine_id'];
            $qty = $it['quantity'];

            mysqli_query($con,"
                UPDATE medicines
                SET stock = stock - $qty
                WHERE id = '$mid'
            ");
        }
    }
}

/* -----------------------------
   Fetch all orders
------------------------------*/
$orders = mysqli_query($con,"
    SELECT *
    FROM orders
    ORDER BY id DESC
");

include_once('template/head.php');
include_once('template/header.php');
include_once('template/sidebar.php');
?>

<!-- Right side column -->
<aside class="right-side">

<section class="content-header">
    <h1>
        Orders Management
    </h1>
</section>

<section class="content">

<div class="box">
    <div class="box-header">
        <h3 class="box-title">All Orders</h3>
    </div>

    <div class="box-body table-responsive">

        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Mobile</th>
                <th>City</th>
                <th>Address</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Date</th>
                <th>Status</th>
                <th>Prescriptions</th>
                <th>Update</th>
            </tr>
            </thead>

            <tbody>
            <?php while($row = mysqli_fetch_assoc($orders)) { ?>

                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['customer_name']; ?></td>
                    <td><?php echo $row['mobile_no']; ?></td>
                    <td><?php echo $row['city']; ?></td>
                    <td><?php echo $row['address']; ?></td>
                    <td><?php echo number_format($row['total_amount'],2); ?></td>
                    <td><?php echo $row['payment_method']; ?></td>
                    <td><?php echo $row['order_date']; ?></td>

                    <td>
                        <form method="post" style="display:flex; gap:5px;">
                            <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">

                            <select name="status" class="form-control" required>
                                <option value="Pending"   <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
                                <option value="Approved"  <?php if($row['status']=='Approved') echo 'selected'; ?>>Approved</option>
                                <option value="Shipped"   <?php if($row['status']=='Shipped') echo 'selected'; ?>>Shipped</option>
                                <option value="Delivered" <?php if($row['status']=='Delivered') echo 'selected'; ?>>Delivered</option>
                            </select>
                    </td>
                      <td>
<?php
$pq = mysqli_query($con,"
    SELECT prescription_file
    FROM order_items
    WHERE order_id = '".$row['id']."'
      AND prescription_file IS NOT NULL
");

if(mysqli_num_rows($pq)==0){
    echo '-';
}else{
    while($p = mysqli_fetch_assoc($pq)){
        echo '<a target="_blank" href="../uploads/prescriptions/'.$p['prescription_file'].'">View</a><br>';
    }
}
?>
</td>
                    <td>
                            <button type="submit" name="update_status" class="btn btn-primary btn-sm">
                                Update
                            </button>
                            <button type="button"
        class="btn btn-success btn-sm"
        onclick="openOrderDetails(<?php echo $row['id']; ?>)">
    View Details
</button>
                        </form>
                    </td>

                </tr>

            <?php } ?>
            </tbody>
        </table>

    </div>
</div>

</section>
</aside>
<div id="orderModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,.5);">

    <div style="background:#fff; width:70%; margin:60px auto; padding:20px; position:relative">

        <h3>Order Details</h3>

        <div id="orderDetailsContent">
            Loading...
        </div>

        <button onclick="closeOrderDetails()">Close</button>

    </div>
</div>
<script>
function openOrderDetails(orderId)
{
    document.getElementById('orderModal').style.display = 'block';

    fetch("ajax_order_details.php?order_id=" + orderId)
        .then(res => res.text())
        .then(data => {
            document.getElementById('orderDetailsContent').innerHTML = data;
        });
}

function closeOrderDetails()
{
    document.getElementById('orderModal').style.display = 'none';
}
</script>