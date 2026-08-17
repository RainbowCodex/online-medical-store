<?php
session_start();
include("connection.php");

/* ---------- LOGIN CHECK ---------- */
if(!isset($_SESSION['ID']) || $_SESSION['Role'] != 'patient')
{
    // store pending product to add after login
    if(isset($_GET['add']))
    {
        $_SESSION['pending_add'] = intval($_GET['add']);
    }

    $redirect = urlencode($_SERVER['REQUEST_URI']);
    header("Location: login.php?redirect=".$redirect);
    exit();
}

$user_id = $_SESSION['ID'];

/* ---------- ADD TO CART ---------- */
if(isset($_GET['add']))
{
    $med_id = intval($_GET['add']);

    $check = mysqli_query($con,
        "SELECT * FROM cart_items 
         WHERE user_id='$user_id' AND medicine_id='$med_id'"
    );

    if(mysqli_num_rows($check) > 0)
    {
        mysqli_query($con,
            "UPDATE cart_items 
             SET quantity = quantity + 1 
             WHERE user_id='$user_id' AND medicine_id='$med_id'"
        );
    }
    else
    {
        mysqli_query($con,
            "INSERT INTO cart_items(user_id, medicine_id, quantity)
             VALUES('$user_id','$med_id',1)"
        );
    }

    // After adding, redirect to cart page without "add" parameter
    header("Location: cart.php");
    exit();
}

/* ---------- REMOVE ITEM ---------- */
if(isset($_GET['remove']))
{
    $id = intval($_GET['remove']);

    mysqli_query($con,
        "DELETE FROM cart_items 
         WHERE id='$id' AND user_id='$user_id'"
    );

    header("Location: cart.php");
    exit();
}

/* ---------- UPDATE CART ---------- */
if(isset($_POST['update_cart']))
{
    if(isset($_POST['qty']))
    {
        foreach($_POST['qty'] as $id => $qty)
        {
            $id  = intval($id);
            $qty = intval($qty);

            if($qty <= 0)
            {
                mysqli_query($con,
                    "DELETE FROM cart_items 
                     WHERE id='$id' AND user_id='$user_id'"
                );
            }
            else
            {
                mysqli_query($con,
                    "UPDATE cart_items 
                     SET quantity='$qty' 
                     WHERE id='$id' AND user_id='$user_id'"
                );
            }
        }
    }

    header("Location: cart.php");
    exit();
}

/* ---------- FETCH CART ITEMS ---------- */
$cart_items = mysqli_query($con, "
    SELECT 
        ci.id AS cart_id,
        ci.quantity,
        m.id,
        m.name,
        m.price,
        m.image
    FROM cart_items ci
    JOIN medicines m ON ci.medicine_id = m.id
    WHERE ci.user_id='$user_id'
");

include("head.php");
// include("header.php");
include("dashboard_header.php");
?>

<div class="container">
    <h2 class="mt-4 mb-4">My Cart</h2>

<?php if(mysqli_num_rows($cart_items) > 0) { ?>

<form method="post">

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Image</th>
            <th>Medicine Name</th>
            <th>Price</th>
            <th width="120">Quantity</th>
            <th>Subtotal</th>
            <th>Prescription</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
<?php
$total = 0;

while($row = mysqli_fetch_assoc($cart_items))
{
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;
?>
        <tr>
            <td>
                <?php if(!empty($row['image'])) { ?>
                    <img src="uploads/<?php echo $row['image']; ?>" width="60">
                <?php } ?>
            </td>

            <td><?php echo $row['name']; ?></td>

            <td><?php echo number_format($row['price'],2); ?></td>

            <td>
                <input type="number"
                       name="qty[<?php echo $row['cart_id']; ?>]"
                       value="<?php echo $row['quantity']; ?>"
                       min="1"
                       class="form-control">
            </td>

            <td><?php echo number_format($subtotal,2); ?></td>
            <td>
<?php
if(!empty($row['prescription_file'])){
    echo '<a target="_blank" href="uploads/prescriptions/'.$row['prescription_file'].'">View</a>';
}else{
    echo '-';
}
?>
</td>

            <td>
                <a href="cart.php?remove=<?php echo $row['cart_id']; ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Remove this item?')">
                    Remove
                </a>
            </td>
        </tr>
<?php } ?>

        <tr>
            <td colspan="4" class="text-right"><strong>Total</strong></td>
            <td colspan="2"><strong><?php echo number_format($total,2); ?></strong></td>
        </tr>

    </tbody>
</table>

<button type="submit" name="update_cart" class="btn btn-primary">
    Update Cart
</button>

<a href="checkout.php" class="btn btn-success">
    Checkout
</a>

</form>

<?php } else { ?>

    <div class="alert alert-info">
        Your cart is empty.
        <a href="index.php">Continue Shopping</a>
    </div>

<?php } ?>

</div>
</main>
</div>
</div>