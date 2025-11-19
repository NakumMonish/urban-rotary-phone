<?php
include "layout/heaider.php";
include "layout/saidbar.php";
?>

<?php
require_once "conn.php";

$id = $_GET['id'];

if ($id) {

    $sql = "SELECT * FROM `banner` WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($result, MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {



    $id = $_POST['id'];

    $sql = "SELECT * FROM `banner` WHERE  id='$id'";
    $result = mysqli_query($conn, $sql);
    $m = mysqli_fetch_array($result, MYSQLI_ASSOC);

    if (isset($_FILES['image']) && $_FILES['image']['name']) {

        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($image_tmp, "Banner/" . $image_name);
    } else {

        $image_name = $m['image'] ?? '';
    }
    $Banner_Name = $_POST['Banner_Name'] ?? '';
    $Banner_years = $_POST['Banner_years'] ?? '';
    $Status = $_POST['Status'] ? 1 : 0;



    $sql = "UPDATE `banner` SET

     `image`='$image_name',
     `Banner_Name`='$Banner_Name',
     `Banner_years`='$Banner_years',
     `Status`='$Status',
     `updated at`='[value-5]',
     `created at`='[value-6]'
      WHERE id='$id'";


    //  print_r($sql);
    //  exit;

    if (mysqli_query($conn, $sql)) {
        $_SESSION['toastr'] = ['type' => 'success', 'message' => 'Record updated successfully!'];
    } else {
        $_SESSION['toastr'] = ['type' => 'error', 'message' => 'Update failed!'];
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
                    <h4 class="m-0 text-dark font-weight-bold">Banner Update</h4>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="Banner-list.php" class="font-weight-bold text-decoration-none">Banner List</a></li>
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

                            <img src="./Banner/<?php echo $data['image'] ?>" height="170px" width="170px" class="d-block mx-auto rounded-circle img-thumbnail" id="product1" alt="">

                            <input type="file" name="image" class=" d-none product">

                            <div class="row mt-4">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <h5><label for="Banner_Name">Banner Name<span class="text-danger">*</span>:</label></h5>
                                        <input type="text" class="form-control" placeholder="Enter Banner_Name" value="<?php echo $data['Banner_Name'] ?>" name="Banner_Name">

                                    </div>
                                </div>


                            </div>
                            <div class="row mt-4">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <h5><label for="Banner_years">Banner years<span class="text-danger">*</span>:</label></h5>
                                        <input type="text" class="form-control" placeholder="Enter Banner_years" value="<?php echo $data['Banner_years'] ?>" name="Banner_years">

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
                                <?php echo ($data['Status'] == 1) ? 'checked' : ''; ?>
                                data-toggle="toggle"
                                data-size="md" data-on="Active" data-off="Inactive"
                                data-onstyle="success" data-offstyle="danger">

                            <br><br>




                            <div class="row">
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