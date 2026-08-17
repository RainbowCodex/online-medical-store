<?php
include("head.php");
include("header.php");
include("connection.php");
?>

<!-- Slider -->
<div id="demo" class="carousel slide" data-ride="carousel">

  <!-- Indicators -->
  <ul class="carousel-indicators">
    <li data-target="#demo" data-slide-to="0" class="active"></li>
    <li data-target="#demo" data-slide-to="1"></li>
    <li data-target="#demo" data-slide-to="2"></li>
  </ul>

  <!-- The slideshow -->
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/sl1.jpg" alt="Los Angeles" class="d-block w-100" style="height:500px; object-fit:cover;">
    </div>
    <div class="carousel-item">
      <img src="images/sl2.jpg" alt="Chicago" class="d-block w-100" style="height:500px; object-fit:cover;">
    </div>
    <div class="carousel-item">
      <img src="images/sl3.jpg" alt="New York" class="d-block w-100" style="height:500px; object-fit:cover;">
    </div>
  </div>

  <!-- Left and right controls -->
  <a class="carousel-control-prev" href="#demo" data-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </a>
  <a class="carousel-control-next" href="#demo" data-slide="next">
    <span class="carousel-control-next-icon"></span>
  </a>

</div>
<!-- Slider end -->

<!-- Medicines Section -->
<div class="container mt-5 mb-5">
    <h3 class="text-center mb-4">Available Medicines</h3>
<!-- Live Search Input -->
    <div class="text-center mb-4">
        <input type="text" id="searchMedicine" placeholder="Search medicine by name"
               class="form-control d-inline-block" style="width:300px;">
    </div>

    <!-- Medicines Grid -->
    <div class="row" id="medicineResults">
        <!-- Medicines will be loaded here via AJAX -->
    </div>
    <div class="row">

        <?php
        $query = "SELECT * FROM medicines LIMIT 12";
        $result = mysqli_query($con, $query);

        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm">

                    <img src="uploads/<?php echo $row['image']; ?>"
                         class="card-img-top"
                         style="height:180px; object-fit:cover;">

                    <div class="card-body text-center">
                        <h6 class="card-title">
                            <?php echo $row['name']; ?>
                        </h6>

                        <p class="text-primary font-weight-bold">
                            Rs <?php echo $row['price']; ?>
                        </p>

                        <!-- Updated Add to Cart button and upload prescription -->
                        <?php if($row['requires_prescription'] == 1){ ?>

    <a href="upload_prescription.php?med_id=<?php echo $row['id']; ?>"
       class="btn btn-warning">
       Upload Prescription
    </a>

<?php } else { ?>

    <a href="cart.php?add=<?php echo $row['id']; ?>"
       class="btn btn-primary">
       Add to Cart
    </a>

<?php } ?>
                         
                    </div>

                </div>
            </div>
        <?php } ?>

    </div>
</div>


<?php include("footer.php"); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    // Load initial medicines
    $("#medicineResults").load("ajax_search_medicines.php");

    // Live search
    $("#searchMedicine").on("keyup", function(){
        var search = $(this).val();
        $.ajax({
            url: "ajax_search_medicines.php",
            type: "GET",
            data: { search: search },
            success: function(data){
                $("#medicineResults").html(data);
            }
        });
    });
});
</script>
</body>
</html>