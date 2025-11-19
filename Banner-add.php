<?php
include "layout/heaider.php";
include "layout/saidbar.php";
?>

<?php
require_once "conn.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_FILES['image']) && $_FILES['image']['name']) {

        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($image_tmp, "Banner/" . $image_name);
    }

    $id = $_POST['id'] ?? "";
    $Banner_Name = $_POST['Banner_Name'] ?? '';
    $Banner_years = $_POST['Banner_years'] ?? '';
    $Status = isset($_POST['Status']) ? 1 : 0;


    $sql = "INSERT INTO `banner`(`image`, `Banner_Name`,`Banner_years`,`status`)
        VALUES ('$image_name','$Banner_Name','$Banner_years','$Status')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['toastr'] = ['type' => 'success', 'message' => 'Record inserted successfully!'];
    } else {
        $_SESSION['toastr'] = ['type' => 'error', 'message' => 'Failed to insert record!'];
    }

    echo "<script>location.href='Banner-list.php';</script>";
    exit;
}
?>

<div class="content-wrapper">


    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h4 class="m-0 text-dark font-weight-bold">Add New Banner</h4>

                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="Banner-list.php" class="font-weight-bold text-decoration-none">Banner-list</a></li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>

    <div class="container-fluid">

        <div class="row d-flex justify-content-center mt-4">

            <div class="col-md-12">

                <div class="card shadow mb-5 bg-white rounded">

                    <div class="card-body">

                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" id="myform" enctype="multipart/form-data">


                            <img src="./Banner/default-avatar-icon-of-social-media-user-vector.jpg" height="230px" width="230px" class="d-block mx-auto rounded-circle img-thumbnail" id="product1" alt="">

                            <input type="file" name="image" class=" d-none product">

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="Banner_Name">
                                            <h5 class="font-weight-bold">Banner Name<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter Banner_Name" name="Banner_Name">

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="Banner_years">
                                            <h5 class="font-weight-bold">Banner years<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter Banner_years" name="Banner_years">

                                    </div>
                                </div>


                            </div>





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
                            <div class="row ">
                                <div class="col-md-6">

                                    <button type="reset" class="btn btn-danger mt-2"><a href="Banner-list.php" class="text-white font-weight-bold text-decoration-none">Close</a></button>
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

                Banner_Name: {

                    required: true,
                },

                Banner_years: {

                    required: true,
                },

            },
            messages: {

                Banner_Name: "Enter your Banner_Name",
                Banner_years: "Enter your Banner_years"


            },

            submitHandler: function(form) {

                form.submit();

            }

        });

    });
</script>