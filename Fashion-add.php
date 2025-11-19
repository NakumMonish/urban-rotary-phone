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

    if (isset($_FILES['Fashion_image']) && $_FILES['Fashion_image']['name']) {

        $image_name = $_FILES['Fashion_image']['name'];
        $image_tmp = $_FILES['Fashion_image']['tmp_name'];
        move_uploaded_file($image_tmp, "Fashion/" . $image_name);
    }

    $id = $_POST['id'] ?? "";
    $Fashion_Date = $_POST['Fashion_Date'] ?? '';
    $Fashion_Title = $_POST['Fashion_Title'] ?? '';
    $Fashion_Description = $_POST['Fashion_Description'] ?? '';

    $Status = isset($_POST['Status']) ? 1 : 0;

    $sql = "INSERT INTO `fashion`(`Fashion_image`, `Fashion_Date`, `Fashion_Title`, `Fashion_Description`, `Status`)
     VALUES ('$image_name','$Fashion_Date','$Fashion_Title','$Fashion_Description','$Status')";


    if (mysqli_query($conn, $sql)) {
        $_SESSION['toastr'] = ['type' => 'success', 'message' => 'Record inserted successfully!'];
    } else {
        $_SESSION['toastr'] = ['type' => 'error', 'message' => 'Failed to insert record!'];
    }

    echo "<script>location.href='Fashion-list.php';</script>";
    exit;
}
?>

<div class="content-wrapper">


    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h4 class="m-0 text-dark font-weight-bold">Add New Fashion-Add</h4>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="Fashion-list.php" class="font-weight-bold text-decoration-none">Fashion-List</a></li>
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


                            <img src="./Fashion/default-avatar-icon-of-social-media-user-vector.jpg" height="230px" width="230px" class="d-block mx-auto rounded-circle img-thumbnail" id="product1" alt="">

                            <input type="file" name="Fashion_image" class=" d-none product">

                            <div class="row mt-3">
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label for="Fashion_Date">
                                            <h5 class="font-weight-bold">Fashion_Date<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="Date" class="form-control" placeholder="Enter Fashion_Date" name="Fashion_Date">

                                    </div>


                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="Fashion_Title">
                                            <h5 class="font-weight-bold">Fashion_Title<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter Fashion_Title" name="Fashion_Title">

                                    </div>
                                </div>

                            </div>






                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="Fashion_Description">
                                            <h5 class="font-weight-bold">Fashion_Description<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter your Description" name="Fashion_Description">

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

                                    <button type="reset" class="btn btn-danger mt-2"><a href="Fashion-list.php" class="text-white font-weight-bold text-decoration-none">Close</a></button>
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


                Fashion_Date: {

                    required: true,
                },

                Fashion_Title: {

                    required: true,
                },
                Fashion_Description: {

                    required: true,
                },

            },
            messages: {

                Fashion_Date: "Enter your Fashion_Date ",
                Fashion_Title: "Select your Fashion_Title",
                Fashion_Description: "Select your Fashion_Description"


            },

            submitHandler: function(form) {

                form.submit();

            }

        });

    });
</script>