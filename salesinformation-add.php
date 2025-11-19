<?php
include "layout/heaider.php";
include "layout/saidbar.php";
?>

<?php
require_once "conn.php";

// $sql = "SELECT * FROM  `category` ";

// $result = mysqli_query($conn, $sql);

// if (mysqli_num_rows($result) > 0) {

//     $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
// }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // if (isset($_FILES['Winter_image']) && $_FILES['Winter_image']['name']) {

    //     $image_name = $_FILES['Winter_image']['name'];
    //     $image_tmp = $_FILES['Winter_image']['tmp_name'];
    //     move_uploaded_file($image_tmp, "winter/" . $image_name);
    // }

    $id = $_POST['id'] ?? "";
    $salesinformation_Address = $_POST['salesinformation_Address'] ?? '';
    $salesinformation_mobilenumber = $_POST['salesinformation_mobilenumber'] ?? '';
    $salesinformation_Email = $_POST['salesinformation_Email'] ?? '';

    $Status = isset($_POST['Status']) ? 1 : 0;

    $sql = "INSERT INTO `salesinformation`(`salesinformation_Address`, `salesinformation_mobilenumber`, `salesinformation_Email`, `Status`)
     VALUES ('$salesinformation_Address','$salesinformation_mobilenumber','$salesinformation_Email','$Status')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['toastr'] = ['type' => 'success', 'message' => 'Record inserted successfully!'];
    } else {
        $_SESSION['toastr'] = ['type' => 'error', 'message' => 'Failed to insert record!'];
    }

    echo "<script>location.href='salesinformation-list.php';</script>";
    exit;

}
?>

<div class="content-wrapper">


    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5 class="m-0 text-dark font-weight-bold">Add New SalesInformation Add</h5>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="salesinformation-list.php" class="font-weight-bold text-decoration-none">SalesInformation-List</a></li>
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


                            <!-- <img src="./winter/default-avatar-icon-of-social-media-user-vector.jpg" height="230px" width="230px" class="d-block mx-auto rounded-circle img-thumbnail" id="product1" alt="">

                            <input type="file" name="Winter_image" class=" d-none product"> -->

                            <div class="row">
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label for="salesinformation_Address">
                                            <h5 class="font-weight-bold">salesinformation Address<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter salesinformation_Address" name="salesinformation_Address">

                                    </div>


                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="salesinformation_mobilenumber">
                                            <h5 class="font-weight-bold">salesinformation mobilenumber<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter salesinformation_mobilenumber" name="salesinformation_mobilenumber">

                                    </div>
                                </div>

                            </div>

                            <div class="row">



                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="salesinformation_Email">
                                            <h5 class="font-weight-bold">salesinformation Email<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter your Description" name="salesinformation_Email">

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

                                    <br><br>
                                </div>


                            </div>

                            <div class="row ">
                                <div class="col-md-6">

                                    <button type="reset" class="btn btn-danger mt-2"><a href="salesinformation-list.php" class="text-white font-weight-bold text-decoration-none">Close</a></button>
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


                salesinformation_Address: {

                    required: true,
                },

                salesinformation_mobilenumber: {

                    required: true,
                },
                salesinformation_Email: {

                    required: true,
                },

            },
            messages: {

                salesinformation_Address: "Enter your salesinformation_Address ",
                salesinformation_mobilenumber: "Select your salesinformation_mobilenumber",
                salesinformation_Email: "Select your salesinformation_Email"


            },

            submitHandler: function(form) {

                form.submit();

            }

        });

    });
</script>