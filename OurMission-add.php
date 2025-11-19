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

    if (isset($_FILES['OurMission_image']) && $_FILES['OurMission_image']['name']) {

        $image_name = $_FILES['OurMission_image']['name'];
        $image_tmp = $_FILES['OurMission_image']['tmp_name'];
        move_uploaded_file($image_tmp, "OurMission/" . $image_name);
    }

    $id = $_POST['id'] ?? "";
    $OurMission_Title = mysqli_real_escape_string($conn, $_POST['OurMission_Title']);
    $OurMission_Description = mysqli_real_escape_string($conn, $_POST['OurMission_Description']);



    $Status = isset($_POST['Status']) ? 1 : 0;

    $sql = "INSERT INTO `ourmission`(`OurMission_image`,`OurMission_Title`,`OurMission_Description`,`Status`)
     VALUES ('$image_name','$OurMission_Title','$OurMission_Description','$Status')";


    if (mysqli_query($conn, $sql)) {
        $_SESSION['toastr'] = ['type' => 'success', 'message' => 'Record inserted successfully!'];
    } else {
        $_SESSION['toastr'] = ['type' => 'error', 'message' => 'Failed to insert record!'];
    }

    echo "<script>location.href='OurMission-list.php';</script>";
    exit;
}
?>

<div class="content-wrapper">


    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h4 class="m-0 text-dark font-weight-bold">Add-New OurMission Add</h4>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="OurMission-list.php" class="font-weight-bold text-decoration-none">OurMission List</a></li>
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


                            <img src="./OurMission/default-avatar-icon-of-social-media-user-vector.jpg" height="230px" width="230px" class="d-block mx-auto rounded-circle img-thumbnail" id="product1" alt="">

                            <input type="file" name="OurMission_image" class=" d-none product">

                            <div class="row mt-4">
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label for="OurMission_Title">
                                            <h5 class="font-weight-bold">OurMission Title<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter OurMission_Title" name="OurMission_Title">

                                    </div>


                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="OurMission_Description">
                                            <h5 class="font-weight-bold">OurMission Description<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <textarea type="text" class="form-control" placeholder="Enter OurMission_Description" name="OurMission_Description"></textarea>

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
                            <div class="row">
                                <div class="col-md-6">

                                    <button type="reset" class="btn btn-danger mt-2"><a href="OurMission-list.php" class="text-white font-weight-bold text-decoration-none">Close</a></button>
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


                OurMission_Title: {

                    required: true,
                },

                OurMission_Description: {

                    required: true,
                }


            },
            messages: {

                OurMission_Title: "Enter your OurMission_Title ",
                OurMission_Description: "Select your OurMission_Description"



            },

            submitHandler: function(form) {

                form.submit();

            }

        });

    });
</script>