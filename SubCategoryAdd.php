<?php
include "layout/heaider.php";
include "layout/saidbar.php";
?>

<?php
require_once "conn.php";

$sql = "SELECT * FROM  `category1` ";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {

    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_FILES['SubCategoryImage']) && $_FILES['SubCategoryImage']['name']) {

        $image_name = $_FILES['SubCategoryImage']['name'];
        $image_tmp = $_FILES['SubCategoryImage']['tmp_name'];
        move_uploaded_file($image_tmp, "SubCategory/" . $image_name);
    }

    $id = $_POST['id'] ?? "";
    $Categoryname = $_POST['Categoryname'] ?? '';
    $SubCategoryName = $_POST['SubCategoryName'] ?? '';

    $status = isset($_POST['Status']) ? 1 : 0;

    $category_id = $_POST['category_id'] ?? '';

    $sql = "INSERT INTO `subcategory`(`SubCategoryImage`, `Categoryname`, `SubCategoryName`, `Status`)
     VALUES ('$image_name','$Categoryname','$SubCategoryName','$status')";

    if (mysqli_query($conn, $sql)) {

        echo "register sucessfully";
        echo "<script>location.href='SubCategoryList.php';</script>";
    } else {
        echo " Error:";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .image3 {

            height: 200px;
            width: 200px;
        }
    </style>
</head>

<body>

    <div class="content-wrapper">


        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4 class="m-0 text-dark font-weight-bold">Add New Sub Category</h4>

                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">

                            <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                            <li class="breadcrumb-item active"><a href="SubCategoryList.php" class="font-weight-bold text-decoration-none">SubCategory List</a></li>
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


                                <img src="./SubCategory/default-avatar-icon-of-social-media-user-vector.jpg" class="d-block mx-auto rounded-circle img-thumbnail image3" id="product1" alt="">

                                <input type="file" name="SubCategoryImage" class=" d-none product">

                                <div class="row mt-3">
                                    <div class="col-md-6">

                                        <div class="form-group">
                                            <h5><label for="confrimpassword">CategoryName<span class="text-danger">*</span>:</label></h5>

                                            <select name="Categoryname" class="form-control" style="background-color: lightgray;">
                                                <option value="">!------Choose Your Category----!</option>
                                                <?php
                                                foreach ($data as $key => $value) {


                                                ?>

                                                    <option value="<?php echo $value['Item_name']; ?>"><?php echo $value['Item_name']; ?></option>

                                                <?php
                                                }
                                                ?>

                                            </select>

                                        </div>

                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="categoryName">
                                                <h5 class="font-weight-bold">Sub Category Name<span class="text-danger">*</span>:</h5>
                                            </label>
                                            <input type="text" class="form-control" placeholder="Enter Name" name="SubCategoryName">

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

                                        <button type="reset" class="btn btn-danger mt-2"><a href="SubCategoryList.php" class="text-white font-weight-bold text-decoration-none">Close</a></button>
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

</body>

</html>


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


                SubCategoryName: {

                    required: true,
                },

                Categoryname: {

                    required: true,
                },

            },
            messages: {

                SubCategoryName: "Enter your SubCategoryName ",
                Categoryname: "Select your SubCategory",


            },

            submitHandler: function(form) {

                form.submit();

            }

        });

    });
</script>