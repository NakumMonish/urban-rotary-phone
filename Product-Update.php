<?php
include "layout/heaider.php";
include "layout/saidbar.php";

require_once "conn.php";

$id = $_GET['id'] ?? null;

$data = [];
if ($id) {
    $sql = "SELECT * FROM `product_update` WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($result, MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    // Fetch existing product data for fallback image
    $sql = "SELECT * FROM `product_update` WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    $m = mysqli_fetch_array($result, MYSQLI_ASSOC);

    if (isset($_FILES['ProductImage']) && $_FILES['ProductImage']['name']) {
        $image_name = $_FILES['ProductImage']['name'];
        $image_tmp = $_FILES['ProductImage']['tmp_name'];
        move_uploaded_file($image_tmp, "Product-update/" . $image_name);
    } else {
        $image_name = $m['ProductImage'] ?? '';
    }

    $Categoryname = $_POST['Categoryname'] ?? '';
    $SubCategoryName = $_POST['SubCategoryName'] ?? '';
    $ProductName = $_POST['ProductName'] ?? '';
    $PorductDescription = $_POST['PorductDescription'] ?? '';
    $ProductPrice = $_POST['ProductPrice'] ?? '';
    $Status = isset($_POST['Status']) ? 1 : 0;

    $sql = "UPDATE `product_update` SET
        `ProductImage`='$image_name',
        `Categoryname`='$Categoryname',
        `SubCategoryName`='$SubCategoryName',
        `ProductName`='$ProductName',
        `PorductDescription`='$PorductDescription',
        `ProductPrice`='$ProductPrice',
        `Status`='$Status'
        WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['toast'] = ['type' => 'success', 'message' => 'Product updated successfully'];
        echo "<script>window.location.href='product-list.php';</script>";
        exit;
    } else {
        $_SESSION['toast'] = ['type' => 'error', 'message' => 'Update failed: ' . mysqli_error($conn)];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Product Update</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
    <style>
        #product1 {
            height: 200px;
            width: 200px;
            object-fit: cover;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark">Product-Update</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                            <li class="breadcrumb-item active"><a href="Product-list.php" class="font-weight-bold text-decoration-none">Product-List</a></li>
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
                            <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" id="myform" enctype="multipart/form-data">
                                <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>" />

                                <div class="form-group text-center">
                                    <img src="./Product-update/<?= htmlspecialchars($data['ProductImage'] ?? 'default-avatar-icon-of-social-media-user-vector.jpg') ?>" class="rounded-circle img-thumbnail" id="product1" alt="Product Image" />
                                    <input type="file" name="ProductImage" class="d-none product" accept="image/*" />
                                </div>

                                <div class="form-group">
                                    <label for="Categoryname">Categoryname<span class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" id="Categoryname" name="Categoryname" value="<?= htmlspecialchars($data['Categoryname'] ?? '') ?>" required />
                                </div>

                                <div class="form-group">
                                    <label for="SubCategoryName">SubCategoryName<span class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" id="SubCategoryName" name="SubCategoryName" value="<?= htmlspecialchars($data['SubCategoryName'] ?? '') ?>" required />
                                </div>

                                <div class="form-group">
                                    <label for="ProductName">ProductName<span class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" id="ProductName" name="ProductName" value="<?= htmlspecialchars($data['ProductName'] ?? '') ?>" required />
                                </div>

                                <div class="form-group">
                                    <label for="PorductDescription">PorductDescription<span class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" id="PorductDescription" name="PorductDescription" value="<?= htmlspecialchars($data['PorductDescription'] ?? '') ?>" required />
                                </div>

                                <div class="form-group">
                                    <label for="ProductPrice">ProductPrice<span class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" id="ProductPrice" name="ProductPrice" value="<?= htmlspecialchars($data['ProductPrice'] ?? '') ?>" required />
                                </div>


                                    <input type="checkbox"
                                        name="Status"
                                        value="1"
                                        <?php echo $data['Status'] == '1' ? 'checked' : ''; ?>
                                        data-toggle="toggle"
                                        data-size="md" data-on="Active" data-off="Inactive"
                                        data-onstyle="success" data-offstyle="danger">

                                    <br><br>
                         

                                <button type="submit" class="btn btn-success">Save</button>
                                <a href="Product-list.php" class="btn btn-danger">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div aria-live="polite" aria-atomic="true" style="position: fixed; top: 20px; right: 20px; z-index: 9999;">
        <div id="toastContainer"></div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/jquery.validate.min.js"></script>

    <script>
        // Image preview on click
        $('#product1').click(function() {
            $('.product').trigger('click');
        });

        $('.product').change(function(e) {
            const file = e.target.files[0];
            if (file) {
                const url = URL.createObjectURL(file);
                $('#product1').attr('src', url);
            }
        });

        // Form validation
        $('#myform').validate({
            rules: {
                Categoryname: 'required',
                SubCategoryName: 'required',
                ProductName: 'required',
                PorductDescription: 'required',
                ProductPrice: {
                    required: true,
                    number: true
                }
            },
            messages: {
                Categoryname: "Please enter category name",
                SubCategoryName: "Please enter subcategory name",
                ProductName: "Please enter product name",
                PorductDescription: "Please enter product description",
                ProductPrice: {
                    required: "Please enter product price",
                    number: "Please enter a valid number"
                }
            },
            errorElement: 'div',
            errorClass: 'text-danger',
            submitHandler: function(form) {
                form.submit();
            }
        });

        // Toast show function
        function showToast(message, type = 'success') {
            const bgClass = type === 'success' ? 'bg-success' : 'bg-danger';
            const toastHTML = `
                <div class="toast ${bgClass} text-white" role="alert" aria-live="assertive" aria-atomic="true" data-delay="4000">
                    <div class="toast-header ${bgClass} text-white">
                        <strong class="mr-auto">${type === 'success' ? 'Success' : 'Error'}</strong>
                        <button type="button" class="ml-2 mb-1 close text-white" data-dismiss="toast" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="toast-body">${message}</div>
                </div>
            `;
            $('#toastContainer').append(toastHTML);
            $('.toast').toast('show');
            $('.toast').on('hidden.bs.toast', function() {
                $(this).remove();
            });
        }

        // Display toast from PHP session
        <?php if (isset($_SESSION['toast'])):
            $toast = $_SESSION['toast'];
            unset($_SESSION['toast']);
        ?>
            $(function() {
                showToast(<?= json_encode($toast['message']) ?>, <?= json_encode($toast['type']) ?>);
            });
        <?php endif; ?>
    </script>
</body>

</html>

<?php
include "layout/footer.php";
?>