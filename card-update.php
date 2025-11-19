<?php
include "layout/heaider.php";
include "layout/saidbar.php";
?>

<?php
require_once "conn.php";

$id = $_GET['id'];

if ($id) {

    $sql = "SELECT * FROM `card-update` WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($result, MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {



    $id = $_POST['id'];

    // $sql = "SELECT * FROM `` WHERE  id='$id'";
    // $result = mysqli_query($conn, $sql);
    // $m = mysqli_fetch_array($result, MYSQLI_ASSOC);

    // if (isset($_FILES['file']) && $_FILES['file']['name']) {

    //     $image_name = $_FILES['file']['name'];
    //     $image_tmp = $_FILES['file']['tmp_name'];
    //     move_uploaded_file($image_tmp, "category/" . $image_name);
    // } else {

    //     $image_name = $m['file'] ?? '';
    // }
    $Title = $_POST['Title'] ?? '';
    $Description = $_POST['Description'] ?? '';
    $Status = $_POST['Status'] ? 1 : 0;



    $sql = "UPDATE `card-update` SET


     `Title`='$Title',
     `Description`='$Description',
     `status`='$status',
     `updated at`='[value-5]',
     `created at`='[value-6]'
      WHERE id='$id'";



    if (mysqli_query($conn, $sql)) {

        echo "update sucessfully";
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
                    <h1 class="m-0 text-dark">Category</h1>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="Category List.php" class="font-weight-bold text-decoration-none">Category List</a></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">

        <div class="row d-flex justify-content-center mt-4">

            <div class="col-md-12">

                <div class="card">
                    <!-- <div class="card-haider bg-light">
                        <div class="row p-3">

                            <div class="col-md-8">
                                <h4 class="mt-2 font-weight-bold text-black">Category</h4>
                            </div>

                        </div>

                    </div> -->
                    <div class="card-body">

                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" id="myform" enctype="multipart/form-data">

                            <input type="hidden" name="id" value="<?php echo $id ?>">



                            <div class="row mt-4">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="categoryName">Title<span class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" placeholder="Enter Title" value="<?php echo $data['Title'] ?>" name="Title">

                                    </div>
                                </div>


                            </div>
                            <div class="row mt-4">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="Description">Description<span class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" placeholder="Enter Description" value="<?php echo $data['Description'] ?>" name="Description">

                                    </div>
                                </div>


                            </div>
                            <label for="categoryName">
                                <h3 class="font-weight-bold">Status<span class="text-danger">*</span>:</h3>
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

                                    <button type="reset" class="btn btn-danger mt-2"><a href="card-update.php" class="text-white font-weight-bold text-decoration-none">Close</a></button>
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