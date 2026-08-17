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

/* ---------- FETCH CART ITEMS ---------- */
$cart_items = mysqli_query($con, "
    SELECT ci.id AS cart_id, ci.quantity, m.id AS med_id, m.price, m.name
    FROM cart_items ci
    JOIN medicines m ON ci.medicine_id = m.id
    WHERE ci.user_id='$user_id'
");

$total_amount = 0;
$cart_array = [];
while($row = mysqli_fetch_assoc($cart_items)) {
    $subtotal = $row['price'] * $row['quantity'];
    $total_amount += $subtotal;
    $cart_array[] = $row; // save items for order_items insertion
}

/* ---------- HANDLE FORM SUBMISSION ---------- */
if(isset($_POST['save_order'])) {
    $customer_name = mysqli_real_escape_string($con, $_POST['customer_name']);
    $mobile_no     = mysqli_real_escape_string($con, $_POST['mobile_no']);
    $city          = mysqli_real_escape_string($con, $_POST['city']);
    $address       = mysqli_real_escape_string($con, $_POST['address']);
    $payment_method= "Cash on Delivery"; // default

    if($total_amount > 0 && !empty($cart_array)) {

        // Insert order into orders table
       $insert_order = mysqli_query($con, "
    INSERT INTO orders(user_id, customer_name, mobile_no, city, address, total_amount, payment_method, order_date, status)
    VALUES('$user_id','$customer_name','$mobile_no','$city','$address','$total_amount','$payment_method',NOW(),'Pending')
");

        if($insert_order) {
            $order_id = mysqli_insert_id($con);

$cart = mysqli_query($con,"
    SELECT 
        ci.medicine_id,
        ci.quantity,
        ci.prescription_file,
        m.name AS medicine_name,
        m.price
    FROM cart_items ci
    JOIN medicines m ON ci.medicine_id = m.id
    WHERE ci.user_id = '$user_id'
");

while($row = mysqli_fetch_assoc($cart))
{
    $mid   = $row['medicine_id'];
    $name  = $row['medicine_name'];
    $price = $row['price'];
    $qty   = $row['quantity'];
    $pres  = $row['prescription_file'];

    mysqli_query($con,"
        INSERT INTO order_items
        (order_id, medicine_id, medicine_name, price, quantity, prescription_file)
        VALUES
        ('$order_id','$mid','$name','$price','$qty','$pres')
    ");
}

            // Clear cart items
            mysqli_query($con, "DELETE FROM cart_items WHERE user_id='$user_id'");

            echo "<script>alert('Order placed successfully!'); window.location='index.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error placing order, try again.');</script>";
        }
    } else {
        echo "<script>alert('Your cart is empty!'); window.location='index.php';</script>";
        exit();
    }
}

include("head.php");
// include("header.php");
include("dashboard_header.php");
?>

<div class="container mt-5 mb-5">
    <h3 class="mb-4">Checkout</h3>

    <?php if($total_amount > 0) { ?>
        <form method="post">

            <div class="form-group">
                <label>Customer Name</label>
                <input type="text" name="customer_name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Mobile Number</label>
                <input type="text" name="mobile_no" class="form-control" required>
            </div>

            <div class="form-group">
                <label>City</label>
                <input type="text" name="city" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" class="form-control" rows="3" required></textarea>
            </div>

            <div class="form-group">
                <label>Payment Method</label><br>
                <input type="radio" name="payment_method" value="Cash on Delivery" checked> Cash on Delivery
            </div>

            <div class="form-group">
                <strong>Total Amount: Rs <?php echo number_format($total_amount,2); ?></strong>
            </div>

            <button type="submit" name="save_order" class="btn btn-success">Place Order</button>
        </form>
    <?php } else { ?>
        <div class="alert alert-info">
            Your cart is empty. <a href="index.php">Continue Shopping</a>
        </div>
    <?php } ?>
</div>
</main>
</div>
</div>