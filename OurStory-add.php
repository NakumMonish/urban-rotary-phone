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

    if (isset($_FILES['OurStory_image']) && $_FILES['OurStory_image']['name']) {

        $image_name = $_FILES['OurStory_image']['name'];
        $image_tmp = $_FILES['OurStory_image']['tmp_name'];
        move_uploaded_file($image_tmp, "OurStory/" . $image_name);
    }

    $id = $_POST['id'] ?? "";
    $OurStory_Title = $_POST['OurStory_Title'] ?? '';
    $OurStory_Description = $_POST['OurStory_Description'] ?? '';


    $Status = isset($_POST['Status']) ? 1 : 0;

    $sql = "INSERT INTO `ourstory`(`OurStory_image`, `OurStory_Title`, `OurStory_Description`, `Status`)
     VALUES ('$image_name','$OurStory_Title','$OurStory_Description','$Status')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['toastr'] = ['type' => 'success', 'message' => 'Record inserted successfully!'];
    } else {
        $_SESSION['toastr'] = ['type' => 'error', 'message' => 'Failed to insert record!'];
    }

    echo "<script>location.href='OurStory-list.php';</script>";
    exit;
}
?>

<div class="content-wrapper">


    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h4 class="m-0 text-dark font-weight-bold">Add New OurStory Add</h4>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="OurStory-list.php" class="font-weight-bold text-decoration-none">OurStory-List</a></li>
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


                            <img src="./OurStory/default-avatar-icon-of-social-media-user-vector.jpg" height="230px" width="230px" class="d-block mx-auto rounded-circle img-thumbnail" id="product1" alt="">

                            <input type="file" name="OurStory_image" class=" d-none product">

                            <div class="row mt-3">
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label for="OurStory_Title">
                                            <h5 class="font-weight-bold">OurStory Title<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter OurStory_Title" name="OurStory_Title">

                                    </div>


                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="OurStory_Description">
                                            <h5 class="font-weight-bold">OurStory Description<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <textarea type="text" class="form-control" placeholder="Enter OurStory_Description" name="OurStory_Description"></textarea>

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


                            <div class="row">
                                <div class="col-md-12">

                                    <button type="reset" class="btn btn-danger mt-2"><a href="OurStory-list.php" class="text-white font-weight-bold text-decoration-none">Close</a></button>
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


                OurStory_Title: {

                    required: true,
                },

                OurStory_Description: {

                    required: true,
                }

            },
            messages: {

                OurStory_Title: "Enter your OurStory_Title ",
                OurStory_Description: "Select your OurStory_Description"



            },

            submitHandler: function(form) {

                form.submit();

            }

        });

    });
</script>