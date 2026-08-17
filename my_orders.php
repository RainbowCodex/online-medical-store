<?php
session_start();
include("connection.php");

/* ---------- LOGIN CHECK ---------- */
if(!isset($_SESSION['ID']) || $_SESSION['Role'] != 'patient') {
    $redirect = urlencode($_SERVER['REQUEST_URI']);
    header("Location: login.php?redirect=".$redirect);
    exit();
}

$user_id = $_SESSION['ID'];

include("head.php");
//include("header.php");
include("dashboard_header.php");
?>

<div class="container mt-5 mb-5">
    <h3 class="mb-4">My Orders</h3>

    <?php
    // Fetch all orders of the patient
    $orders = mysqli_query($con, "
        SELECT * FROM orders
        WHERE user_id='$user_id'
        ORDER BY order_date DESC
    ");

    if(mysqli_num_rows($orders) > 0) {
        while($order = mysqli_fetch_assoc($orders)) {
            $order_id = $order['id'];
            ?>
            <div class="card mb-4 shadow-sm">
                <div class="card-header">
                    <strong>Order #<?php echo $order_id; ?></strong> 
                    <span class="float-right"><?php echo date('d M Y, h:i A', strtotime($order['order_date'])); ?></span>
                </div>
                <div class="card-body">

                    <p><strong>Customer Name:</strong> <?php echo $order['customer_name']; ?></p>
                    <p><strong>Mobile:</strong> <?php echo $order['mobile_no']; ?></p>
                    <p><strong>City:</strong> <?php echo $order['city']; ?></p>
                    <p><strong>Address:</strong> <?php echo $order['address']; ?></p>
                    <p><strong>Payment Method:</strong> <?php echo $order['payment_method']; ?></p>
                    <p><strong>Order Status:</strong> <?php echo $order['status']; ?></p>
                    <h5 class="mt-3">Order Items:</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Medicine</th>
                                <th>Price (Rs)</th>
                                <th>Quantity</th>
                                <th>Subtotal (Rs)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $items = mysqli_query($con, "
                                SELECT * FROM order_items
                                WHERE order_id='$order_id'
                            ");

                            $order_total = 0;
                            while($item = mysqli_fetch_assoc($items)) {
                                $subtotal = $item['price'] * $item['quantity'];
                                $order_total += $subtotal;
                                ?>
                                <tr>
                                    <td><?php echo $item['medicine_name']; ?></td>
                                    <td><?php echo number_format($item['price'],2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><?php echo number_format($subtotal,2); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-right">Total Amount</th>
                                <th>Rs <?php echo number_format($order_total,2); ?></th>
                            </tr>
                        </tfoot>
                    </table>

                </div>
            </div>
        <?php }
    } else { ?>
        <div class="alert alert-info">
            You have not placed any orders yet. <a href="index.php">Shop Now</a>
        </div>
    <?php } ?>
</div>
</main>
</div>
</div>