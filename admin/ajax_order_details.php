<?php
include '../connection.php';   // adjust path if needed

if(!isset($_GET['order_id'])){
    exit('Invalid request');
}

$order_id = intval($_GET['order_id']);

// prepare query
$sql = "
    SELECT 
        oi.medicine_name,
        oi.quantity,
        oi.price,
        m.dosage,
        m.brand
    FROM order_items oi
    JOIN medicines m ON m.id = oi.medicine_id
    WHERE oi.order_id = ?
";

$stmt = mysqli_prepare($con, $sql);
if(!$stmt){
    die("Prepare failed: " . mysqli_error($con));
}

// bind parameter
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$grand = 0;
?>

<table border="1" width="100%" cellpadding="6">
<tr>
    <th>Medicine</th>
    <th>Brand</th>
    <th>Dosage</th>
    <th>Quantity</th>
    <th>Price</th>
    <th>Total</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){
    $total = $row['price'] * $row['quantity'];
    $grand += $total;
?>
<tr>
    <td><?= htmlspecialchars($row['medicine_name']) ?></td>
    <td><?= htmlspecialchars($row['brand']) ?></td>
    <td><?= htmlspecialchars($row['dosage']) ?></td>
    <td><?= $row['quantity'] ?></td>
    <td><?= $row['price'] ?></td>
    <td><?= $total ?></td>
</tr>
<?php } ?>

<tr>
    <th colspan="5" style="text-align:right">Grand Total</th>
    <th><?= $grand ?></th>
</tr>
</table>