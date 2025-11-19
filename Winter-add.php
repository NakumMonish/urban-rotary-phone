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

    if (isset($_FILES['Winter_image']) && $_FILES['Winter_image']['name']) {

        $image_name = $_FILES['Winter_image']['name'];
        $image_tmp = $_FILES['Winter_image']['tmp_name'];
        move_uploaded_file($image_tmp, "winter/" . $image_name);
    }

    $id = $_POST['id'] ?? "";
    $Winter_Date = $_POST['Winter_Date'] ?? '';
    $Winter_Title = $_POST['Winter_Title'] ?? '';
    $Winter_Description = $_POST['Winter_Description'] ?? '';

    $Status = isset($_POST['Status']) ? 1 : 0;

    $sql = "INSERT INTO `winter`(`Winter_image`, `Winter_Date`, `Winter_Title`, `Winter_Description`, `Status`)
     VALUES ('$image_name','$Winter_Date','$Winter_Title','$Winter_Description','$Status')";


    if (mysqli_query($conn, $sql)) {
        $_SESSION['toastr'] = ['type' => 'success', 'message' => 'Record inserted successfully!'];
    } else {
        $_SESSION['toastr'] = ['type' => 'error', 'message' => 'Failed to insert record!'];
    }

    echo "<script>location.href='Winter-list.php';</script>";
    exit;
}
?>

<div class="content-wrapper">


    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h4 class="m-0 text-dark font-weight-bold">Add New Winter Add</h4>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="Winter-list.php" class="font-weight-bold text-decoration-none">Winter-List</a></li>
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


                            <img src="./winter/default-avatar-icon-of-social-media-user-vector.jpg" height="230px" width="230px" class="d-block mx-auto rounded-circle img-thumbnail" id="product1" alt="">

                            <input type="file" name="Winter_image" class=" d-none product">

                            <div class="row mt-3">
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label for="Winter_Date">
                                            <h5 class="font-weight-bold">Winter Date<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="Date" class="form-control" placeholder="Enter Winter_Date" name="Winter_Date" style="background-color:lightgray">

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="Winter_Title">
                                            <h5 class="font-weight-bold">Winter Title<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter Winter_Title" name="Winter_Title">

                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="Winter_Description">
                                            <h5 class="font-weight-bold">Winter Description<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter your Description" name="Winter_Description">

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

                                    <button type="reset" class="btn btn-danger mt-2"><a href="Winter-list.php" class="text-white font-weight-bold text-decoration-none">Close</a></button>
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


                Winter_Date: {

                    required: true,
                },

                Winter_Title: {

                    required: true,
                },
                Winter_Description: {

                    required: true,
                },

            },
            messages: {

                Winter_Date: "Enter your Winter_Date ",
                Winter_Title: "Select your Winter_Title",
                Winter_Description: "Select your Winter_Description"


            },

            submitHandler: function(form) {

                form.submit();

            }

        });

    });
</script>