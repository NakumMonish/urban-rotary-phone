<?php
include "layout/heaider.php";
include "layout/saidbar.php";
?>


<?php
require_once "conn.php";

$id = $_GET['id'] ?? '';

if ($id) {

    $sql = "SELECT * FROM `home-silder` WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($result, MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {



    $id = $_POST['id'];

    $sql = "SELECT * FROM `home-silder` WHERE  id='$id'";
    $result = mysqli_query($conn, $sql);
    $m = mysqli_fetch_array($result, MYSQLI_ASSOC);

    if (isset($_FILES['image']) && $_FILES['image']['name']) {

        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($image_tmp, "home-silder/" . $image_name);
    } else {

        $image_name = $m['image'] ?? '';
    }





    $SubTitle = $_POST['SubTitle'] ?? '';
    $Title = $_POST['Title'] ?? '';
    $Description = $_POST['Description'] ?? '';
    $Url = $_POST['Url'] ?? '';
    $SubTitle = $_POST['SubTitle'] ?? '';
    $status = $_POST['status'] ? 1 : 0;





    $sql = "UPDATE `home-silder` SET

     `image`='$image_name',
     `SubTitle`='$SubTitle',
     `Title`='$Title',
     `Description`='$Description',
      `Url`='$Url',
     `SubTitle`='$SubTitle',
     `status`='$status'
 
      WHERE id='$id'";



    if (mysqli_query($conn, $sql)) {

        echo "update sucessfully";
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

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="home-sailadar.php" class="font-weight-bold text-decoration-none">Home-silder-List</a></li>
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

                            <img src="./home-silder/<?php echo $data['image'] ?>" style="width:100%;height:310px;" class="img-thumbnail" id="product1" alt="">

                            <input type="file" name="image" class=" d-none product">


                            <div class="row mt-4">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="SubCategoryName">SubTitle<span class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" value="<?php echo $data['SubTitle'] ?>" name="SubTitle">

                                    </div>
                                </div>

                            </div>

                            <div class="row mt-4">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="SubCategoryName">Title<span class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" value="<?php echo $data['Title'] ?>" name="Title">

                                    </div>
                                </div>

                            </div>
                            <div class="row mt-4">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="SubCategoryName">Description<span class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" value="<?php echo $data['Description'] ?>" name="Description">

                                    </div>
                                </div>

                            </div>
                            <div class="row mt-4">

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="SubCategoryName">Url<span class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" value="<?php echo $data['Url'] ?>" name="Url">

                                    </div>
                                </div>

                            </div>
                            <label for="categoryName">
                                <h3 class="font-weight-bold">Status<span class="text-danger">*</span>:</h3>
                            </label>
                            <br>

                            <input type="checkbox"
                                name="status"
                                value="1"
                                <?php echo ($data['status'] == 1) ? 'checked' : ''; ?>
                                data-toggle="toggle"
                                data-size="md" data-on="Active" data-off="Inactive"
                                data-onstyle="success" data-offstyle="danger">

                            <br><br>




                            <div class="row">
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


                SubTile: {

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