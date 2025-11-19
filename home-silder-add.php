<?php
include "layout/heaider.php";
include "layout/saidbar.php";
?>
<?php
require_once "conn.php";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_FILES['image']) && $_FILES['image']['name']) {

        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($image_tmp, "home-silder/" . $image_name);
    }

    $id = $_POST['id'] ?? "";
    $SubTitle = $_POST['SubTitle'] ?? '';
    $Title = $_POST['Title'] ?? '';
    $Description = $_POST['Description'] ?? '';
    $Url = $_POST['Url'] ?? '';


    $status = isset($_POST['status']) ? 1 : 0;

    $sql = "INSERT INTO `home-silder`(`image`,`SubTitle`, `Title`, `Description`,`Url`, `status`)
     VALUES ('$image_name','$SubTitle','$Title','$Description','$Url','$status')";

    if (mysqli_query($conn, $sql)) {

        echo "register sucessfully";
        echo "<script>location.href='home-sailadar.php';</script>";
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
                    <h1 class="m-0 text-dark">Home-silder</h1>

                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="font-weight-bold">Home</a></li>
                        <li class="breadcrumb-item active"><a href="home-sailadar.php" class="font-weight-bold">Home-Silder-List</a></li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <div class="row">
        <div class="col-md-12">
            <button class="btn btn-success float-right mr-2"><a href="home-Silder-add.php" class="text-white font-weight-bold">Home Silder Add</a></button>
        </div>
    </div>
    <div class="container-fluid">

        <div class="row d-flex justify-content-center mt-4">

            <div class="col-md-12">

                <div class="card">
                 
                    <div class="card-body">

                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" id="myform" enctype="multipart/form-data">


                            <img src="./home-silder/2 (4).jpg"  style="width:100%;height:310px;" class="img-thumbnail" id="product1" alt="">

                            <input type="file" name="image" class="d-none product">
<br><br>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="categoryName">
                                            <h4 class="font-weight-bold">SubTitle<span class="text-danger">*</span>:</h4>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter SubTile" name="SubTitle">

                                    </div>


                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="categoryName">
                                            <h4 class="font-weight-bold">Title<span class="text-danger">*</span>:</h4>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter Title" name="Title">

                                    </div>
                                </div>


                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="categoryName">
                                            <h4 class="font-weight-bold">Description<span class="text-danger">*</span>:</h4>
                                        </label>
                                        <textarea type="text" class="form-control" placeholder="Enter Description" name="Description"></textarea>

                                    </div>


                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="categoryName">
                                            <h4 class="font-weight-bold">Url<span class="text-danger">*</span>:</h4>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter Url" name="Url">

                                    </div>
                                </div>


                            </div>

                            <label for="categoryName">
                                <h4 class="font-weight-bold">Status<span class="text-danger">*</span>:</h4>
                            </label>
                            <br>



                            <input type="checkbox"
                                name="status" value="1" checked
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


        $("#myform").validate({

            rules: {


                SubTitle: {

                    required: true,
                },

                Title: {

                    required: true,
                },
                Description: {

                    required: true,
                },

                Url: {

                    required: true,
                },


            },
            messages: {

                SubTile: "Enter your SubTile ",
                Title: "Enter your Title",
                Description: "Enter your Description ",
                Url: "Enter your Url",



            },

            submitHandler: function(form) {

                form.submit();

            }

        });

    });
</script>