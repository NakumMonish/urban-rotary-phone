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
// }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // if (isset($_FILES['TeamImage']) && $_FILES['TeamImage']['name']) {

    //     $image_name = $_FILES['TeamImage']['name'];
    //     $image_tmp = $_FILES['TeamImage']['tmp_name'];
    //     move_uploaded_file($image_tmp, "Team-Update/" . $image_name);
    // }

    $id = $_POST['id'] ?? "";
    $Item_name = $_POST['Item_name'] ?? '';
    // $TeamPersonName = $_POST['TeamPersonName'] ?? '';
    // $TeamDescriptionName = $_POST['TeamDescriptionName'] ?? '';

    $Status = isset($_POST['Status']) ? 1 : 0;

    $sql = "INSERT INTO `category1`(`Item_name`,`Status`)
     VALUES ('$Item_name','$Status')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['toastr'] = ['type' => 'success', 'message' => 'Record insert successfully!'];
    } else {
        $_SESSION['toastr'] = ['type' => 'error', 'message' => 'Failed to insert record!'];
    }

    echo "<script>location.href='item-list.php';</script>";
    exit;
}
?>

<div class="content-wrapper">


    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h5 class="m-0 text-dark font-weight-bold">Add New Item-Add</h5>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="font-weight-bold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active"><a href="Item-list.php" class="font-weight-bold text-decoration-none">Item-List</a></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">

        <div class="row d-flex justify-content-center mt-4">

            <div class="col-md-12">

                <div class="card shadow mb-5 bg-white rounded">

                    <div class="card-body">

                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" id="myform" enctype="multipart/form-data">


                            <!-- <img src="./Team-Update/default-avatar-icon-of-social-media-user-vector.jpg" height="230px" width="230px" class="d-block mx-auto rounded-circle img-thumbnail" id="product1" alt="">

                            <input type="file" name="TeamImage" class=" d-none product"> -->

                            <div class="row">
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label for="Item_name">
                                            <h5 class="font-weight-bold">Item_name<span class="text-danger">*</span>:</h5>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter Item_name" name="Item_name">

                                    </div>


                                </div>
                                <div class="col-md-6 pl-4">
                                    <label for="categoryName">
                                        <h5 class="font-weight-bold">Status<span class="text-danger">*</span>:</h5>
                                    </label>
                                    <br>



                                    <input type="checkbox"
                                        name="Status" value="1" checked
                                        data-toggle="toggle"
                                        data-size="md" data-on="Active" data-off="Inactive"
                                        data-onstyle="success" data-offstyle="danger">
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-6">

                                    <button type="reset" class="btn btn-danger mt-2"><a href="Item-list.php" class="text-white font-weight-bold text-decoration-none">Close</a></button>
                                    <button type="submit" class="btn btn-success text-white font-weight-bold mt-2 submit">Save</button>

                                </div>


                            </div>

                            <!-- 
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="TeamPersonName">
                                            <h3 class="font-weight-bold">TeamPersonName<span class="text-danger">*</span>:</h3>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Enter TeamPersonName" name="TeamPersonName">

                                    </div>
                                </div>


                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="TeamDescriptionName">
                                            <h3 class="font-weight-bold">TeamDescriptionName<span class="text-danger">*</span>:</h3>
                                        </label>
                                        <input type="text" class="form-control" placeholder="$ 1,00,000" name="TeamDescriptionName">

                                    </div>
                                </div>


                            </div> -->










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

        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "2000"
        };

        // alert('sasasasas');
        $("#myform").validate({

            rules: {


                Item_name: {

                    required: true,
                },



            },
            messages: {

                Item_name: "Enter your Item_name ",



            },

            submitHandler: function(form) {

                form.submit();

            }

        });

    });
</script>