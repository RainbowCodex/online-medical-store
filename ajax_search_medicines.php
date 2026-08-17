<?php
include("connection.php");

$search = '';
if(isset($_GET['search']) && $_GET['search'] != '') {
    $search = mysqli_real_escape_string($con, $_GET['search']);
}

$query = "SELECT * FROM medicines";
if($search != '') {
    $query .= " WHERE name LIKE '%$search%'";
} else {
    $query .= " LIMIT 8";
}

$result = mysqli_query($con, $query);

if(mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="uploads/<?php echo $row['image']; ?>"
                     class="card-img-top"
                     style="height:180px; object-fit:cover;">

                <div class="card-body text-center">
                    <h6 class="card-title"><?php echo $row['name']; ?></h6>
                    <p class="text-primary font-weight-bold">Rs <?php echo $row['price']; ?></p>

                    <?php if($row['requires_prescription'] == 1){ ?>
                        <a href="upload_prescription.php?med_id=<?php echo $row['id']; ?>" class="btn btn-warning">
                            Upload Prescription
                        </a>
                    <?php } else { ?>
                        <a href="cart.php?add=<?php echo $row['id']; ?>" class="btn btn-primary">
                            Add to Cart
                        </a>
                    <?php } ?>
                </div>
            </div>
        </div>
        <?php
    }
} else {
    echo '<div class="col-12"><p class="text-center">No medicines found.</p></div>';
}
?>