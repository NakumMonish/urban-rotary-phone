<?php
include "layout/heaider.php";
include "layout/saidbar.php";
?>

<?php
require_once "conn.php";

$id = $_GET['id'] ?? null;

if ($id) {

    $sql = "SELECT * FROM `winter` WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($result, MYSQLI_ASSOC);
}


$sql = "SELECT * FROM `winter`";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {

    $subcategory = mysqli_fetch_all($result, MYSQLI_ASSOC);
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {



    $id = $_POST['id'];

    $sql = "SELECT * FROM `winter` WHERE  id='$id'";
    $result = mysqli_query($conn, $sql);
    $m = mysqli_fetch_array($result, MYSQLI_ASSOC);

    if (isset($_FILES['Winter_image']) && $_FILES['Winter_image']['name']) {

        $image_name = $_FILES['Winter_image']['name'];
        $image_tmp = $_FILES['Winter_image']['tmp_name'];
        move_uploaded_file($image_tmp, "winter/" . $image_name);
    } else {

        $image_name = $m['Winter_image'] ?? '';
    }
    $Winter_Date = $_POST['Winter_Date'] ?? '';
    $Winter_Title = $_POST['Winter_Title'] ?? '';
    $Winter_Description = $_POST['Winter_Description'] ?? '';
    $Status = $_POST['Status'] ? 1 : 0;

    $sql = "UPDATE `winter` SET

     `Winter_image`='$image_name',
     `Winter_Date`='$Winter_Date',
     `Winter_Title`='$Winter_Title',
     `Winter_Description`='$Winter_Description',
     `Status`='$Status'
      WHERE id='$id'";


    //  print_r($sql);
    //  exit;

    if (mysqli_query($conn, $sql)) {
        $_SESSION['toastr'] = ['type' => 'success', 'message' => 'Record updated successfully!'];
    } else {
        $_SESSION['toastr'] = ['type' => 'error', 'message' => 'Update failed!'];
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
                    <h4 class="m-0 text-dark font-weight-bold">Winter Update</h4>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="`Winter-list.php" class="font-weight-bold text-decoration-none">Winter-List</a></li>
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

                            <input type="hidden" name="id" value="<?php echo $id ?>">

                            <img src="./winter/<?php echo $data['Winter_image'] ?>" height="170px" width="170px" class="d-block mx-auto rounded-circle img-thumbnail" id="product1" alt="">

                            <input type="file" name="Winter_image" class=" d-none product">
                            <div class="row">

                                <div class="col-md-12">

                                    <div class="form-group">
                                        <h5><label for="Winter_Date">Winter_Date<span class="text-danger">*</span>:</label></h5>
                                        <input type="text" class="form-control" placeholder="Enter Winter_Date" value="<?php echo $data['Winter_Date'] ?>" name="Winter_Date">

                                    </div>

                                </div>
                            </div>

                            <div class="row mt-4">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <h5><label for="Winter_Title">Winter_Title<span class="text-danger">*</span>:</label></h5>
                                        <input type="text" class="form-control" placeholder="Enter Winter_Title" value="<?php echo $data['Winter_Title'] ?>" name="Winter_Title">

                                    </div>
                                </div>


                            </div>
                            <div class="row mt-4">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <h5><label for="Winter_Description">Winter_Description<span class="text-danger">*</span>:</label></h5>
                                        <input type="text" class="form-control" placeholder="Enter Winter_Description" value="<?php echo $data['Winter_Description'] ?>" name="Winter_Description">

                                    </div>
                                </div>


                            </div>
                            <label for="categoryName">
                                <h5 class="font-weight-bold">Status<span class="text-danger">*</span>:</h5>
                            </label>
                            <br>
                            <input type="checkbox"
                                name="Status"
                                value="1"
                                <?php echo $data['Status'] == '1' ? 'checked' : ''; ?>
                                data-toggle="toggle"
                                data-size="md" data-on="Active" data-off="Inactive"
                                data-onstyle="success" data-offstyle="danger">

                            <br><br>




                            <div class="row">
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

                ProductName: {

                    required: true,
                },
                ProductPrice: {

                    required: true,
                },
                ProductDescription: {

                    required: true,
                },
                PorductType: {

                    required: true
                }
            },
            messages: {

                ProductName: "Enter your ProductName",
                ProductPrice: "Enter your ProductPrice",
                ProductDescription: "Enter your ProductDescription",
                PorductType: "select your product"

            },

            submitHandler: function(form) {

                form.submit();

            }

        });

    });
</script>