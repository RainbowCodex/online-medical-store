<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("connection.php");

/* login check */
if(!isset($_SESSION['ID']) || $_SESSION['Role']!='patient')
{
    $redirect = urlencode($_SERVER['REQUEST_URI']);
    header("Location: login.php?redirect=".$redirect);
    exit();
}

$user_id = $_SESSION['ID'];

if(!isset($_GET['med_id']))
{
    header("Location: index.php");
    exit();
}

$med_id = intval($_GET['med_id']);

/* check medicine really needs prescription */
$check = mysqli_query($con,"
    SELECT * FROM medicines 
    WHERE id='$med_id' AND requires_prescription = 1
");

if(!$check || mysqli_num_rows($check)==0)
{
    header("Location: cart.php?add=".$med_id);
    exit();
}

/* upload handling */
if(isset($_POST['upload']))
{
    $allowed = ['jpg','jpeg','png','pdf'];

    $file = $_FILES['prescription']['name'];
    $tmp  = $_FILES['prescription']['tmp_name'];

    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

    if(!in_array($ext,$allowed))
    {
        $error = "Only jpg, jpeg, png, pdf files allowed.";
    }
    else
    {
        $newname = time().'_'.$file;

        if(move_uploaded_file($tmp,"uploads/prescriptions/".$newname))
        {
            /* insert or update cart item */

            $checkCart = mysqli_query($con,"
                SELECT * FROM cart_items
                WHERE user_id='$user_id' AND medicine_id='$med_id'
            ");

            if(mysqli_num_rows($checkCart)>0)
            {
                mysqli_query($con,"
                    UPDATE cart_items
                    SET quantity = quantity + 1,
                        prescription_file='$newname'
                    WHERE user_id='$user_id' AND medicine_id='$med_id'
                ");
            }
            else
            {
                mysqli_query($con,"
                    INSERT INTO cart_items
                    (user_id,medicine_id,quantity,added_on,prescription_file)
                    VALUES
                    ('$user_id','$med_id',1,NOW(),'$newname')
                ");
            }

            header("Location: cart.php");
            exit();
        }
        else{
            $error="Upload failed.";
        }
    }
}

include("head.php");
include("header.php");
?>

<div class="container mt-4">

<h4>Upload Prescription</h4>

<?php if(!empty($error)){ ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="post" enctype="multipart/form-data">

    <div class="form-group">
        <label>Select prescription file</label>
        <input type="file" name="prescription" class="form-control" required>
    </div>

    <button type="submit" name="upload" class="btn btn-primary">
        Upload & Add To Cart
    </button>

</form>
</div>