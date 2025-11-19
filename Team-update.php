<?php
include "layout/heaider.php";
include "layout/saidbar.php";
?>

<?php
require_once "conn.php";

$id = $_GET['id']?? null;

if ($id) {

    $sql = "SELECT * FROM `teamworkname` WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($result, MYSQLI_ASSOC);
}


$sql = "SELECT * FROM `teamworkname`";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {

    $subcategory = mysqli_fetch_all($result, MYSQLI_ASSOC);
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {



    $id = $_POST['id'];

    $sql = "SELECT * FROM `teamworkname` WHERE  id='$id'";
    $result = mysqli_query($conn, $sql);
    $m = mysqli_fetch_array($result, MYSQLI_ASSOC);

    if (isset($_FILES['TeamImage']) && $_FILES['TeamImage']['name']) {

        $image_name = $_FILES['TeamImage']['name'];
        $image_tmp = $_FILES['TeamImage']['tmp_name'];
        move_uploaded_file($image_tmp, "Team-Update/" . $image_name);
    } else {

        $image_name = $m['TeamImage'] ?? '';
    }
    $TeamWorkName = $_POST['TeamWorkName'] ?? '';
    $TeamPersonName = $_POST['TeamPersonName'] ?? '';
    $TeamDescriptionName = $_POST['TeamDescriptionName'] ?? '';
    $Status = $_POST['Status'] ? 1 : 0;





    $sql = "UPDATE `teamworkname` SET

     `TeamImage`='$image_name',
     `TeamWorkName`='$TeamWorkName',
     `TeamPersonName`='$TeamPersonName',
     `TeamDescriptionName`='$TeamDescriptionName',
     `Status`='$Status'
      WHERE id='$id'";


    //  print_r($sql);
    //  exit;

    if (mysqli_query($conn, $sql)) {

        echo "update sucessfully";
        echo "<script>location.href='Team-list.php';</script>";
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
                    <h1 class="m-0 text-dark">Product-Update</h1>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="Team-list.php" class="font-weight-bold text-decoration-none">Team-List</a></li>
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

                            <img src="./Team-Update/<?php echo $data['TeamImage'] ?>" height="170px" width="170px" class="d-block mx-auto rounded-circle img-thumbnail" id="product1" alt="">

                            <input type="file" name="TeamImage" class=" d-none product">

                            <div class="col-md-12">

                                <div class="form-group">
                                    <label for="TeamWorkName">TeamWorkName<span class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" placeholder="Enter TeamWorkName" value="<?php echo $data['TeamWorkName'] ?>" name="TeamWorkName">

                                </div>

                            </div>

                            <div class="row mt-4">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="TeamPersonName">TeamPersonName<span class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" placeholder="Enter TeamPersonName" value="<?php echo $data['TeamPersonName'] ?>" name="TeamPersonName">

                                    </div>
                                </div>


                            </div>
                            <div class="row mt-4">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="TeamDescriptionName">TeamDescriptionName<span class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" placeholder="Enter TeamDescriptionName" value="<?php echo $data['TeamDescriptionName'] ?>" name="TeamDescriptionName">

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
                                <?php $data['Status'] == '1' ? 'checked' : ''; ?>
                                data-toggle="toggle"
                                data-size="md" data-on="Active" data-off="Inactive"
                                data-onstyle="success" data-offstyle="danger">

                            <br><br>




                            <div class="row">
                                <div class="col-md-6">

                                    <button type="reset" class="btn btn-danger mt-2"><a href="Team-list.php" class="text-white font-weight-bold text-decoration-none">Close</a></button>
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