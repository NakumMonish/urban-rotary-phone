<?php
include "layout/heaider.php";
include "layout/saidbar.php";
?>
<?php
require_once "conn.php";

// Fetch categories
$sql = "SELECT * FROM category1";
$result = mysqli_query($conn, $sql);
$data = [];
if (mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $image_name = '';

    if (isset($_FILES['ProductImage']) && $_FILES['ProductImage']['name']) {
        $image_name = $_FILES['ProductImage']['name'];
        $image_tmp = $_FILES['ProductImage']['tmp_name'];
        move_uploaded_file($image_tmp, "Product-update/" . $image_name);
    }

    $Categoryname = $_POST['Categoryname'] ?? '';
    $SubCategoryName = $_POST['SubCategoryName'] ?? '';
    $ProductName = $_POST['ProductName'] ?? '';
    $PorductDescription = $_POST['PorductDescription'] ?? '';
    $ProductPrice = $_POST['ProductPrice'] ?? '';
    $status = isset($_POST['Status']) ? 1 : 0;

    $sql = "INSERT INTO `product_update`(`ProductImage`, `Categoryname`, `SubCategoryName`, `ProductName`, `PorductDescription`, `ProductPrice`, `Status`)
            VALUES ('$image_name','$Categoryname','$SubCategoryName','$ProductName','$PorductDescription','$ProductPrice','$status')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['toast'] = ['type' => 'success', 'message' => 'Product added successfully'];
        echo "<script>window.location.href='product-list.php';</script>";
        exit();
    } else {
        $_SESSION['toast'] = ['type' => 'error', 'message' => 'Error: ' . mysqli_error($conn)];
    }
}

// Get toast message from session (if any)
$toastMessage = '';
if (isset($_SESSION['toast'])) {
    $toastMessage = json_encode($_SESSION['toast']);
    unset($_SESSION['toast']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Add Product</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
    <style>
        .image2 {
            height: 200px;
            width: 200px;
            object-fit: cover;
        }

        .error {
            color: red;
            font-size: 15px;
        }
    </style>
</head>

<body>
    <div class="content-wrapper">
        <div class="container-fluid mt-4">
            <div class="card">
                <div class="card-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <h4 class="m-0 text-dark font-weight-bold">Add New Product-Add</h4>

                            </div>
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right bg-light">

                                    <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                                    <li class="breadcrumb-item active"><a href="Product-list.php" class="font-weight-bold text-decoration-none">Product-List</a></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" enctype="multipart/form-data" id="productForm">
                        <div class="form-group text-center">
                            <img src="./Product-update/default-avatar-icon-of-social-media-user-vector.jpg" class="rounded-circle img-thumbnail image2" id="productPreview" alt="Product Image" />
                            <input type="file" name="ProductImage" class="d-none" id="ProductImage" />
                        </div>

                        <div class="form-group">
                            <label>Category</label>
                            <select name="Categoryname" id="category" class="form-control" required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($data as $value): ?>
                                    <option value="<?= htmlspecialchars($value['Item_name']); ?>"><?= htmlspecialchars($value['Item_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Subcategory</label>
                            <select name="SubCategoryName" id="subcategory" class="form-control" required>
                                <option value="">-- Select Subcategory --</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Product Name</label>
                            <input type="text" name="ProductName" class="form-control" placeholder="Enter your Product Name" required />
                        </div>

                        <div class="form-group">
                            <label>Product Description</label>
                            <input type="text" name="PorductDescription" class="form-control" placeholder="Enter your Product Description" required />
                        </div>

                        <div class="form-group">
                            <label>Product Price</label>
                            <input type="text" name="ProductPrice" class="form-control" placeholder="Enter your Product Price" required />
                        </div>

                        
                            <input type="checkbox" value="1" checked data-toggle="toggle" data-on="Active" data-off="Inactive" data-onstyle="success" data-offstyle="danger">
                       <br><br>

                        <button type="submit" class="btn btn-success">Save</button>
                        <a href="Product-list.php" class="btn btn-danger">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div aria-live="polite" aria-atomic="true" style="position: relative;">
        <div id="toastContainer" style="position: fixed; top: 20px; right: 20px; z-index: 1055;"></div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/jquery.validate.min.js"></script>

    <script>
        // Image preview logic
        $("#productPreview").click(function() {
            $("#ProductImage").click();
        });

        $("#ProductImage").change(function() {
            const file = this.files[0];
            if (file) {
                const url = URL.createObjectURL(file);
                $("#productPreview").attr("src", url);
            }
        });

        // Load subcategories via AJAX
        $("#category").change(function() {
            const selectedCategory = $(this).val();
            if (selectedCategory !== "") {
                $.ajax({
                    url: 'get_subcategories.php',
                    type: 'POST',
                    data: {
                        category: selectedCategory
                    },
                    dataType: 'json',
                    success: function(data) {
                        $("#subcategory").html('<option value="">-- Select Subcategory --</option>');
                        $.each(data, function(index, item) {
                            $("#subcategory").append('<option value="' + item.SubCategoryName + '">' + item.SubCategoryName + '</option>');
                        });
                    },
                    error: function() {
                        showToast("Failed to load subcategories. Please try again.", "error");
                    }
                });
            } else {
                $("#subcategory").html('<option value="">-- Select Subcategory --</option>');
            }
        });

        // Form validation
        $("#productForm").validate({
            rules: {
                ProductImage: {
                    required: true,
                    extension: "jpg|jpeg|png|gif|webp"
                },
                Categoryname: "required",
                SubCategoryName: "required",
                ProductName: {
                    required: true,
                    minlength: 3
                },
                ProductDescription: {
                    required: true,
                    minlength: 5
                },
                ProductPrice: {
                    required: true,
                    number: true,
                    min: 1
                }
            },
            messages: {
                ProductImage: {
                    required: "Please upload a product image",
                    extension: "Only image files allowed (jpg, jpeg, png, gif, webp)"
                },
                Categoryname: "Please select a category",
                SubCategoryName: "Please select a subcategory",
                ProductName: {
                    required: "Enter a product name",
                    minlength: "At least 3 characters"
                },
                ProductDescription: {
                    required: "Enter a description",
                    minlength: "At least 5 characters"
                },
                ProductPrice: {
                    required: "Enter product price",
                    number: "Must be a number",
                    min: "Price must be at least 1"
                }
            },
            errorElement: "div",
            errorPlacement: function(error, element) {
                error.addClass("error");
                error.insertAfter(element);
            }
        });

        // Toast function
        function showToast(message, type = 'success') {
            const bgColor = type === 'success' ? 'bg-success' : 'bg-danger';

            const toastHTML = `
                <div class="toast ${bgColor} text-white" role="alert" aria-live="assertive" aria-atomic="true" data-delay="4000">
                    <div class="toast-header ${bgColor} text-white">
                        <strong class="mr-auto">${type === 'success' ? 'Success' : 'Error'}</strong>
                        <small>Now</small>
                        <button type="button" class="ml-2 mb-1 close text-white" data-dismiss="toast" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="toast-body">${message}</div>
                </div>
            `;

            $("#toastContainer").append(toastHTML);
            $(".toast").toast("show");

            $(".toast").on("hidden.bs.toast", function() {
                $(this).remove();
            });
        }

        // Show toast if set by PHP session
        <?php if (!empty($toastMessage)) : ?>
            const toastData = <?= $toastMessage ?>;
            showToast(toastData.message, toastData.type);
        <?php endif; ?>
    </script>
</body>

</html>

<?php include "layout/footer.php"; ?>