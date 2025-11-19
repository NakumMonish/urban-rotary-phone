<?php
include "layout/heaider.php";
include "layout/saidbar.php";
?>

<?php
require_once "conn.php";

$id = $_GET['id'] ?? null;

if ($id) {

    $sql = "SELECT * FROM `fashion` WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($result, MYSQLI_ASSOC);
}


$sql = "SELECT * FROM `fashion`";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {

    $subcategory = mysqli_fetch_all($result, MYSQLI_ASSOC);
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {



    $id = $_POST['id'];
    $sql = "SELECT * FROM `fashion` WHERE  id='$id'";
    $result = mysqli_query($conn, $sql);
    $m = mysqli_fetch_array($result, MYSQLI_ASSOC);

    if (isset($_FILES['Fashion_image']) && $_FILES['Fashion_image']['name']) {

        $image_name = $_FILES['Fashion_image']['name'];
        $image_tmp = $_FILES['Fashion_image']['tmp_name'];
        move_uploaded_file($image_tmp, "Fashion/" . $image_name);
    } else {

        $image_name = $m['Fashion_image'] ?? '';
    }
    $Fashion_Date = $_POST['Fashion_Date'] ?? '';
    $Fashion_Title = $_POST['Fashion_Title'] ?? '';
    $Fashion_Description = $_POST['Fashion_Description'] ?? '';
    $Status = $_POST['Status'] ? 1 : 0;





    $sql = "UPDATE `fashion` SET

     `Fashion_image`='$image_name',
     `Fashion_Date`='$Fashion_Date',
     `Fashion_Title`='$Fashion_Title',
     `Fashion_Description`='$Fashion_Description',
     `Status`='$Status'
      WHERE id='$id'";


    //  print_r($sql);
    //  exit;

    if (mysqli_query($conn, $sql)) {
        $_SESSION['toastr'] = ['type' => 'success', 'message' => 'Record updated successfully!'];
    } else {
        $_SESSION['toastr'] = ['type' => 'error', 'message' => 'Update failed!'];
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
                    <h4 class="m-0 text-dark font-weight-bold"> Fashion Update</h4>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="`Fashion-list.php" class="font-weight-bold text-decoration-none">Fashion-List</a></li>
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

                            <img src="./Fashion/<?php echo $data['Fashion_image'] ?>" height="170px" width="170px" class="d-block mx-auto rounded-circle img-thumbnail" id="product1" alt="">

                            <input type="file" name="Fashion_image" class=" d-none product">
                            <div class="row">

                                <div class="col-md-12">

                                    <div class="form-group">
                                        <h5><label for="Fashion_Date">Fashion Date<span class="text-danger">*</span>:</label></h5>
                                        <input type="text" class="form-control" placeholder="Enter Fashion_Date" value="<?php echo $data['Fashion_Date'] ?>" name="Fashion_Date">

                                    </div>

                                </div>
                            </div>

                            <div class="row mt-4">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <h5><label for="Fashion_Title">Fashion Title<span class="text-danger">*</span>:</label></h5>
                                        <input type="text" class="form-control" placeholder="Enter Fashion_Title" value="<?php echo $data['Fashion_Title'] ?>" name="Fashion_Title">

                                    </div>
                                </div>


                            </div>
                            <div class="row mt-4">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <h5><label for="Fashion_Description">Fashion Description<span class="text-danger">*</span>:</label></h5>
                                        <input type="text" class="form-control" placeholder="Enter Fashion_Description" value="<?php echo $data['Fashion_Description'] ?>" name="Fashion_Description">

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