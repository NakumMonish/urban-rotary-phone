<?php
include "layout/heaider.php";
include "layout/saidbar.php";
?>

<?php
require_once "conn.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = $_POST['category_id'] ?? '';
    $subcategory_id = $_POST['subcategory_id'] ?? '';
    $ProductName = $_POST['ProductName'] ?? '';
    $ProductPrice = $_POST['ProductPrice'] ?? '';
    $ProductDescription = $_POST['ProductDescription'] ?? '';
    $Status = $_POST['Status'] ?? '';

    // ---------------- File Upload ----------------
    $image_name = "";
    if (!empty($_FILES['file']['name'])) {
        $image_name = time() . "_" . $_FILES['file']['name'];
        $target = "product/" . $image_name;
        move_uploaded_file($_FILES['file']['tmp_name'], $target);
    }

    // ---------------- Fetch Category & SubCategory Name ----------------
    $catname = "";
    $subname = "";

    if ($category_id) {
        $res = mysqli_query($conn, "SELECT categoryName FROM category WHERE id='$category_id'");
        if ($row = mysqli_fetch_assoc($res)) {
            $catname = $row['categoryName'];
        }
    }

    if ($subcategory_id) {
        $res = mysqli_query($conn, "SELECT SubCategoryName FROM subcategory WHERE id='$subcategory_id'");
        if ($row = mysqli_fetch_assoc($res)) {
            $subname = $row['SubCategoryName'];
        }
    }

    // ---------------- Insert Query ----------------
    $sql = "INSERT INTO `product`
    (`category_id`,`subcategory_id`,`Categoryname`,`SubCategoryName`,`file`,`ProductName`,`ProductPrice`,`ProductDescription`,`Status`) 
    VALUES 
    ('$category_id','$subcategory_id','$catname','$subname','$image_name','$ProductName','$ProductPrice','$ProductDescription','$Status')";

    if (mysqli_query($conn, $sql)) {
        echo "<div style='color:green; font-weight:bold;'>Product Added Successfully </div>";
    } else {
        echo "<div style='color:red; font-weight:bold;'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// ---------------- Fetch Category & SubCategory ----------------
$category_sql = "SELECT * FROM category";
$category_result = mysqli_query($conn, $category_sql);
$categoryname = mysqli_fetch_all($category_result, MYSQLI_ASSOC);

$subcategory_sql = "SELECT * FROM subcategory";
$subcategory_result = mysqli_query($conn, $subcategory_sql);
$data = mysqli_fetch_all($subcategory_result, MYSQLI_ASSOC);
?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Product</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="product list.php" class="font-weight-bold text-decoration-none">Product List</a></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row d-flex justify-content-center mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">

                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" id="myform" enctype="multipart/form-data">
                            <img src="./product/default-avatar-icon-of-social-media-user-vector.jpg" height="230px" width="230px" class="d-block mx-auto rounded-circle img-thumbnail" id="product1" alt="">
                            <input type="file" name="file" class=" d-none product">

                            <div class="row mt-3">
                                <div class="col-md-6">

                                    <!-- Category -->
                                    <div class="form-group">
                                        <label for="category">Category</label>
                                        <select class="form-control" name="category_id" required>
                                            <option value="">-- Select Category --</option>
                                            <?php foreach ($categoryname as $value) { ?>
                                                <option value="<?php echo $value['id']; ?>">
                                                    <?php echo $value['categoryName']; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- SubCategory -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="subcategory">SubCategory</label>
                                        <select class="form-control" name="subcategory_id" required>
                                            <option value="">-- Select SubCategory --</option>
                                            <?php foreach ($data as $value) { ?>
                                                <option value="<?php echo $value['id']; ?>">
                                                    <?php echo $value['SubCategoryName']; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                            </div>


                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Product Name<span class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" placeholder="Enter ProductName" name="ProductName">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Product Price<span class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" placeholder="Enter ProductPrice" name="ProductPrice">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Product Description<span class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" placeholder="Enter ProductDescription" name="ProductDescription">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label>Status<span class="text-danger">*</span>:</label><br>
                                    <input type="checkbox" name="Status" value="1" checked data-toggle="toggle" data-size="md" data-on="Active" data-off="Inactive" data-onstyle="success" data-offstyle="danger">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-success text-white font-weight-bold mt-2 submit">Save</button>
                                    <button type="reset" class="btn btn-danger mt-2"><a href="product list.php" class="text-white font-weight-bold text-decoration-none">Close</a></button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


</div>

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
                Categoryname: {

                    required: true,
                },
                SubCategoryName: {

                    required: true,
                },
                ProductName: {

                    required: true,
                },
                ProductPrice: {

                    required: true,
                },
                ProductDescription: {

                    required: true
                }
            },
            messages: {

                Categoryname: "Enter your Categoryname",
                SubCategoryName: "Enter your SubCategoryName",
                ProductName: "Enter your ProductName",
                ProductPrice: "Enter your ProductPrice",
                ProductDescription: "select your ProductDescription"

            },

            submitHandler: function(form) {

                form.submit();

            },

            errorPlacement: function(error, element) {

                if (element.attr("name") == "file[]") {

                    error.insertAfter(element.closest(".form-group"));

                } else {

                    error.insertAfter(element);
                }

            }



        });
        $(".image1").on("change", function(e) {


            let image = $(".image23").empty();

            for (let file of e.target.files) {
                let image2 = URL.createObjectURL(file);

                let m = $(`
                
                <div style="display:inline-block;position:relative;margin:5px;">
                
                         <img src="${image2}" height="100" width="100" style="border:1px solid black;">
                
                          <span class="remove btn btn-danger" 
                                 style="position:absolute;top:0;right:0;cursor:pointer;
                                ">✖</span>

                </div>
                
                `);


                image.append(m);
            }





        });

        $(document).on("click", ".remove", function() {

            $(this).parent().remove();


        });

    });
</script>