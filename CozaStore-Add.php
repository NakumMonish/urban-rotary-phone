<?php
include "layout/heaider.php";
include "layout/saidbar.php";
// session_start();
?>

<?php
require_once "conn.php";

// $sql = "SELECT * FROM  `category` ";

// $result = mysqli_query($conn, $sql);

// if (mysqli_num_rows($result) > 0) {

//     $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
// }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_FILES['image']) && $_FILES['image']['name']) {

        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($image_tmp, "CozaStoreImage/" . $image_name);
    }

    $id = $_POST['id'] ?? "";
    $SubTitle = $_POST['SubTitle'] ?? '';
    $Title = $_POST['Title'] ?? '';


    $Status = isset($_POST['Status']) ? 1 : 0;

    $sql = "INSERT INTO `cozastorehome_silder`(`image`, `SubTitle`, `Title`, `Status`)
     VALUES ('$image_name','$SubTitle','$Title','$Status')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['toastr'] = ['type' => 'success', 'message' => 'Record inserted successfully!'];
    } else {
        $_SESSION['toastr'] = ['type' => 'error', 'message' => 'Failed to insert record!'];
    }

    echo "<script>location.href='CozaStore-list.php';</script>";
    exit;
}
?>

<div class="content-wrapper">


    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h4 class="m-0 text-dark font-weight-bold">Add New Home-Silder</h4>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="CozaStore-list.php" class="font-weight-bold text-decoration-none">Cozastore-List</a></li>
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


                            <img src="./CozaStoreImage/default-avatar-icon-of-social-media-user-vector.jpg" style="width:100%;height:310px;" class="img-thumbnail" id="product1" alt="">

                            <input type="file" name="image" class=" d-none product">

                            <div class="row">
                                <div class="col-md-6 mt-3">


                                    <div class="form-group">
                                        <label for="SubTitle">
                                            <h5 class="font-weight-bold">SubTitle<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter SubTitle" name="SubTitle">

                                    </div>


                                </div>
                                <div class="col-md-6 mt-3">
                                    <div class="form-group">
                                        <label for="Title">
                                            <h5 class="font-weight-bold">Title<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter Title" name="Title">

                                    </div>



                                </div>

                            </div>
                            <div class="row">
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


                            <button type="reset" class="btn btn-danger mt-2"><a href="CozaStore-list.php" class="text-white font-weight-bold text-decoration-none">Close</a></button>
                            <button type="submit" class="btn btn-success text-white font-weight-bold mt-2 submit">Save</button>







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


                SubTitle: {

                    required: true,
                },

                Title: {

                    required: true,
                },


            },
            messages: {

                SubTitle: "Enter your SubTitle ",
                Title: "Select your Title"


            },

            submitHandler: function(form) {

                form.submit();

            }

        });

    });
</script>