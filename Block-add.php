<?php
include "layout/heaider.php";
include "layout/saidbar.php";
require_once "conn.php";


$category_sql = "SELECT * FROM category1";
$category_result = mysqli_query($conn, $category_sql);
$categoryname = mysqli_fetch_all($category_result, MYSQLI_ASSOC);


if ($_SERVER['REQUEST_METHOD'] == 'POST') {


    $image_name = "";
    if (isset($_FILES['image']) && $_FILES['image']['name']) {
        $image_name = time() . "_" . basename($_FILES['image']['name']);
        $image_tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($image_tmp, "Block/" . $image_name);
    }

    $categoryid = $_POST['category_id'] ?? '';
    $Name       = $_POST['Name'] ?? '';
    $Price      = $_POST['Price'] ?? '';
    $Status     = isset($_POST['Status']) ? 1 : 0;


    $catname = "";
    if ($categoryid) {
        $res = mysqli_query($conn, "SELECT Item_name FROM category1 WHERE id='$categoryid'");
        if ($row = mysqli_fetch_assoc($res)) {
            $catname = $row['Item_name'];
        }
    }

    $sql = "INSERT INTO `block`(`category_id`, `image`, `Category_name`, `Name`, `Price`, `Status`) 
            VALUES ('$categoryid', '$image_name', '$catname', '$Name', '$Price', '$Status')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['toastr'] = ['type' => 'success', 'message' => 'Record inserted successfully!'];
    } else {
        $_SESSION['toastr'] = ['type' => 'error', 'message' => 'Failed to insert record!'];
    }


    echo "<script>location.href='Block-list.php';</script>";
    exit;
}
?>
<div class="content-wrapper">


    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5 class="m-0 text-dark font-weight-bold">Add New Product-Add</h5>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="Block-list.php" class="font-weight-bold text-decoration-none">Product-List</a></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">

        <div class="row d-flex justify-content-center mt-4">

            <div class="col-md-12">

                <div class="card shadow mb-5 bg-white rounded">

                    <div class="card-body">

                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" id="myform" enctype="multipart/form-data">


                            <img src="./Block/default-avatar-icon-of-social-media-user-vector.jpg" height="230px" width="230px" class="d-block mx-auto rounded-circle img-thumbnail" id="product1" alt="">

                            <input type="file" name="image" class=" d-none product">

                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <h5 class="font-weight-bold">Category<span class="text-danger">*</span>:</h5>
                                        <select name="category_id" class="form-control" style="background-color: lightgray;" required>
                                            <option value="">-- Select Category --</option>
                                            <?php foreach ($categoryname as $cat) { ?>
                                                <option value="<?php echo $cat['id']; ?>">
                                                    <?php echo $cat['Item_name']; ?>
                                                </option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label for="Name">
                                            <h5 class="font-weight-bold">Name<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter Name" name="Name">

                                    </div>


                                </div>
                            </div>





                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="Price">
                                            <h5 class="font-weight-bold">Price<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter Price" name="Price">

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="categoryName">
                                        <h5 class="font-weight-bold">Status<span class="text-danger">*</span>:</h5>
                                    </label>
                                    <br>
                                    <input type="checkbox"
                                        name="Status" value="1" checked
                                        data-toggle="toggle"
                                        data-size="md" data-on="Active" data-off="Inactive"
                                        data-onstyle="success" data-offstyle="danger">


                                </div>


                            </div>


                            <div class="row ">
                                <div class="col-md-6">

                                    <button type="reset" class="btn btn-danger mt-2"><a href="Block-list.php" class="text-white font-weight-bold text-decoration-none">Close</a></button>
                                    <button type="submit" class="btn btn-success text-white font-weight-bold mt-2 submit">Save</button>

                                </div>


                            </div>






                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>

</div>

<?php
include "layout/footer.php";
?>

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


                Name: {

                    required: true,
                },

                Price: {

                    required: true,
                },


            },
            messages: {

                Name: "Enter your Name ",
                Price: "Select your Price"



            },

            submitHandler: function(form) {

                form.submit();

            }

        });

    });
</script>