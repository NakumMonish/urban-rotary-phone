<?php
include "layout/heaider.php";
include "layout/saidbar.php";
require_once "conn.php";

$id = $_GET['id'] ?? null;

if ($id) {
    $sql = "SELECT * FROM `admin_users` WHERE id='$id'";
    $result = mysqli_query($conn, $sql);

    $data = mysqli_fetch_array($result, MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = $_POST['id'];
    $Username = $_POST['username'];
    $Email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    // $confirmpassword = password_hash($_POST['confirmpassword'], PASSWORD_DEFAULT);

    $sql = "UPDATE `admin_users` SET 
        `username`='$Username',
        `email`='$Email',
        `password`='$password'
        -- `confirmpassword`='$confirmpassword'
        WHERE id='$id'";

    $result = mysqli_query($conn, $sql);

    if ($result) {

        echo "<script>location.href='user.php';</script>";
        echo "data update in to table";
    } else {
        echo "Data not updated.";
    }
}

?>

<div class="content-wrapper">
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <title>Bootstrap Example</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

        
        <style>
            label {

                color: black;
                font-size: 20px;
            }

            .error {

                color: red;
            }
        </style>
    </head>

    <body>

        <div class="container-fluid">
            <div class="content-header">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 text-dark">User </h1>

                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">

                            <li class="breadcrumb-item"><a href="deshborad.php" class="text-decoration-none font-weight-bold">Home</a></li>
                            <li class="breadcrumb-item active"><a href="user.php" class="text-decoration-none  font-weight-bold">User</a></li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div>

            <div class="row d-flex justify-content-center mt-4">

                <div class="col-md-12">

                    <div class="card">
                        <div class="card-haider bg-light">
                            <div class="row p-3">


                                <div class="col-md-6">
                                    <h5 class="font-weight-bold">Register Form</h5>
                                </div>

                            </div>

                        </div>
                        <div class="card-body">

                            <form action="<?php $_SERVER['PHP_SELF']; ?>" method="POST" class="image20">

                                <input type="hidden" name="id" value="<?php echo $id ?>">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="Username">Name <span class="text-danger" >*</span>:</label>
                                            <input type="text" class="form-control" value="<?php echo $data['username'] ?>" placeholder="Enter username" name="username">

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="Email">Email <span class="text-danger" >*</span>:</label>
                                            <input type="email" class="form-control" value="<?php echo $data['email'] ?>" placeholder="Enter Email" name="email">

                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="password">Password <span class="text-danger" >*</span>:</label>
                                            <input type="password" class="form-control" value="" placeholder="Enter password" name="password">

                                        </div>
                                    </div>
                                    <!-- <div class="col-md-6">

                                        <div class="form-group">
                                            <label for="confirmpassword"> Confrim Password <span class="text-danger" >*</span>:</label>
                                            <input type="password" class="form-control" value="" placeholder="Enter confirmpassword" name="confirmpassword">

                                        </div>
                                    </div> -->


                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <button class="btn btn-danger mt-2"><a href="user.php" class="text-white font-weight-bold text-decoration-none">Close</a></button>
                                        <button class="btn btn-success text-white font-weight-bold mt-2">Save</button>

                                    </div>


                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>


        </div>




    </body>

    </html>
</div>
<?php
include "layout/footer.php";
?>