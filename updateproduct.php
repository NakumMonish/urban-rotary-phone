<?php
include "layout/heaider.php";
include "layout/saidbar.php";
?>

<?php

require_once "conn.php";

$id = $_GET['id'];
if ($id) {

    $sql = "SELECT * FROM `product` WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($result, MYSQLI_ASSOC);
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {


    $id = $_POST['id'] ?? '';
    $SubCategoryName = $_POST['SubCategoryName'] ?? '';
    $Categoryname = $_POST['Categoryname'] ?? '';
    
    $sql = "SELECT * FROM `product` WHERE  id='$id'";
    $result = mysqli_query($conn, $sql);
    $m = mysqli_fetch_array($result, MYSQLI_ASSOC);


    if (isset($_FILES['file']) && $_FILES['file']['name']) {

        $image_name = $_FILES['file']['name'];
        $image_tmp = $_FILES['file']['tmp_name'];
        move_uploaded_file($image_tmp, "product/" . $image_name);
    } else {

        $image_name = $m['file'];
    }


    $ProductName = $_POST['ProductName'] ?? '';
    $ProductPrice = $_POST['ProductPrice'] ?? '';
    $ProductDescription = $_POST['ProductDescription'] ?? '';
    $Status = $_POST['Status'] ? 1 : 0;

    $sql = "UPDATE product 
        SET SubCategoryName='$SubCategoryName',
            Categoryname='$Categoryname',
            file='$image_name',
            ProductName='$ProductName',
            ProductPrice='$ProductPrice',
            ProductDescription='$ProductDescription',
            Status='$Status'
        WHERE id='$id'";

}

if (mysqli_query($conn, $sql)) {
    // echo "<script>alert('✅ Product saved successfully');location.href='product list.php';</script>";
    // exit;
} else {
    echo "Error: " . mysqli_error($conn);
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- jQuery library -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>

    <!-- Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .image1 {
            height: 27px;
            width: 36px;
            font-size: 10px;


        }
    </style>
</head>

<body>
    <div class="content-wrapper">

        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark">Product Upadate Form</h1>

                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">

                            <li class="breadcrumb-item"><a href="deshborad.php" class="text-decoration-none font-weight-bold">Home</a></li>
                            <li class="breadcrumb-item active"><a href="product list.php" class="text-decoration-none  font-weight-bold">Product</a></li>
                            <li class="breadcrumb-item active"><a href="product list.php" class="text-decoration-none font-weight-bold">Product List</a></li>

                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">

            <div class="card bg-light">

                <div class="card-body">

                    <form action="<?php $_SERVER['PHP_SELF']; ?>" method="POST" enctype="multipart/form-data" id="myform">

                        <input type="hidden" name="id" value="<?php echo $id; ?>">

                        <img src="./product/<?php echo $data['file']; ?>" height="170px" width="170px" class="d-block mx-auto rounded-circle img-thumbnail" id="product1" alt="">

                        <input type="file" name="file" class="d-none product">

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>ProductName</label>
                                    <input type="text" name="Categoryname" class="form-control" value="<?= $data['Categoryname'] ?? '' ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>ProductPrice</label>
                                    <input type="text" name="SubCategoryName" class="form-control" value="<?= $data['SubCategoryName'] ?? '' ?>" required>
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label>ProductName</label>
                                    <input type="text" name="ProductName" class="form-control" value="<?= $data['ProductName'] ?? '' ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>ProductPrice</label>
                                    <input type="text" name="ProductPrice" class="form-control" value="<?= $data['ProductPrice'] ?? '' ?>" required>
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>ProductDescription</label>
                                    <textarea type="text" name="ProductDescription" class="form-control" required><?= $data['ProductDescription'] ?? '' ?></textarea>
                                </div>

                            </div>
                            <div class="col-md-6 mt-4">
                                <label for="categoryName">
                                    Status<span class="text-danger">*</span>:
                                </label>
                                <br>



                                <input type="checkbox"
                                    name="Status" value="1"
                                    <?php $data['Status'] == '1' ? 'checked' : ''; ?>
                                    data-toggle="toggle"
                                    data-size="md" data-on="Active" data-off="Inactive"
                                    data-onstyle="success" data-offstyle="danger">
                            </div>
                        </div>



                        <button type="submit" class="btn btn-success">Save</button>
                        <a href="product list.php" class="btn btn-danger">Close</a>
                    </form>
                </div>
            </div>




        </div>
    </div>
    </div>


</body>

</html>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {

        $("#product1").click(function() {

            $(".product").trigger('click');

        });

        $(".product").change(function() {


            let m = URL.createObjectURL(event.target.files[0]);

            $("#product1").attr("src", m);

        });

        // alert('sasasasas');
        $("#myform").validate({

            rules: {

                ProductName: {

                    required: true,
                },
                ProductPrice: {

                    required: true,
                },
                ProductDescription: {

                    required: true,
                },
                PorductType: {

                    required: true
                }
            },
            messages: {

                ProductName: "Enter your ProductName",
                ProductPrice: "Enter your ProductPrice",
                ProductDescription: "Enter your ProductDescription",
                PorductType: "select your product"

            },

            submitHandler: function(form) {

                form.submit();

            }

        });

    });
</script>

<?php

include "layout/footer.php";

?>