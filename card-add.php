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


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // if (isset($_FILES['image']) && $_FILES['image']['name']) {

    //     $image_name = $_FILES['image']['name'];
    //     $image_tmp = $_FILES['image']['tmp_name'];
    //     move_uploaded_file($image_tmp, "image-silder/" . $image_name);
    // }

    $id = $_POST['id'] ?? "";
    $Title = $_POST['Title'] ?? '';
    $Description = $_POST['Description'] ?? '';

    $Status = isset($_POST['Status']) ? 1 : 0;

    // $category_id = $_POST['category_id'] ?? '';

    $sql = "INSERT INTO `card-update`(`Title`, `Description`, `Status`)
     VALUES ('$Title','$Description','$Status')";

    if (mysqli_query($conn, $sql)) {

        echo "register sucessfully";
        echo "<script>location.href='card-list.php';</script>";
    } else {
        echo " Error:";
    }
}
?>

<div class="content-wrapper">


    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Card-Add</h1>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="card-list.php" class="font-weight-bold text-decoration-none">card-List</a></li>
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

<!-- 
                            <img src="./image-silder/default-avatar-icon-of-social-media-user-vector.jpg" height="230px" width="230px" class="d-block mx-auto rounded-circle img-thumbnail" id="product1" alt="">


                            <input type="file" name="image" class="d-none product"> -->

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="categoryName">
                                            <h3 class="font-weight-bold">Title<span class="text-danger">*</span>:</h3>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter Title" name="Title">

                                    </div>


                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="categoryName">
                                            <h3 class="font-weight-bold">Description<span class="text-danger">*</span>:</h3>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter Description" name="Description">

                                    </div>
                                </div>


                            </div>

                            <label for="categoryName">
                                <h3 class="font-weight-bold">Status<span class="text-danger">*</span>:</h3>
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

                                    <button type="reset" class="btn btn-danger mt-2"><a href="image silder-list.php" class="text-white font-weight-bold text-decoration-none">Close</a></button>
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


                Title: {

                    required: true,
                },

                Description: {

                    required: true,
                },

            },
            messages: {

                Title: "Enter your Title ",
                Description: "Select your Description",


            },

            submitHandler: function(form) {

                form.submit();

            }

        });

    });
</script>