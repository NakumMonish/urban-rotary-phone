<?php
require_once "conn.php";
// include "layout/heaider.php";
// include "layout/saidbar.php";
$demo = "SELECT * FROM `roles`";
$result = mysqli_query($conn, $demo);
if (mysqli_num_rows($result) > 0) {

    $data1 = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? "";
    $roles = trim($_POST['roleid'] ?? '');
    $Username = $_POST['username'] ?? '';
    $Email = $_POST['email'] ?? '';
    
    $password = trim($_POST['password'] ?? '');

    $passwordhash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    // $confirmpassword = password_hash($_POST['confirmpassword'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO `admin_users`(`roleid`,`username`, `email`, `password`) 
            VALUES ('$roles','$Username','$Email','$passwordhash')";

    if (mysqli_query($conn, $sql)) {

        echo "register sucessfully";
        echo "<script>location.href='user.php';</script>";
    } else {
        echo " Error:";
    }
}
?>



<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>AdminLTE 3 | Registration Page</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
    <style>
        .error {
            color: red;
            font-size: 0.8em;
            padding-top: 5px;
        }
    </style>
</head>

<body class="hold-transition register-page">
    <div class="register-box">
        <div class="register-logo">
            <a href="../../index2.html">Registration</a>
        </div>

        <div class="card">
            <div class="card-body register-card-body">
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" class="myform">
                    <div class="input-group mb-3 username">
                        <input type="text" class="form-control" placeholder="Username" name="username">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="email" class="form-control" placeholder="Email" name="email">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="password" class="form-control" placeholder="Password" name="password">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>

                    <select class="form-control" name="roleid" id="sel1">
                        <option value="">Choose your Role</option>

                        <?php
               
                        foreach ($data1 as $value1) {
                          
                        ?>
                            <option value="<?= htmlspecialchars($value1['id']) ?>">
                                <?= htmlspecialchars($value1['roles']) ?>
                            </option>
                        <?php
                        }
                        ?>
                    </select>
                    <br>

                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-block font-weight-bold">Register</button>
                        </div>
                    </div>
                    <div class="social-auth-links text-center mt-3">

                        <a href="login.php" class="btn btn-block btn-danger font-weight-bold">
                            login
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="dist/js/adminlte.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/jquery.validate.min.js"></script>

    <script>
        $(document).ready(function() {
            $(".myform").validate({
                rules: {
                    username: {
                        required: true,
                        minlength: 3
                    },
                    email: {
                        required: true,
                        email: true
                    },
                    password: {
                        required: true,
                        minlength: 5
                    },
                    roleid: {

                        required: true,
                    }
                },
                messages: {
                    username: {
                        required: "Please enter your username",
                        minlength: "Your username must be at least 3 characters long"
                    },
                    email: {
                        required: "Please enter your email address",
                        email: "Please enter a valid email address"
                    },
                    password: {
                        required: "Please provide a password",
                        minlength: "Your password must be at least 5 characters long"
                    },
                    roleid: {

                        required: "Please select your roles",
                    }


                },
                submitHandler: function(form) {
                    form.submit();
                },

                errorPlacement: function(error, element) {
                    error.insertAfter(element.closest('.input-group'));
                }
            });
        });
    </script>
</body>

</html>