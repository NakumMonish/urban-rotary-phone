<?php
session_start();

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

require_once "conn.php";

// Session variables
$username = $_SESSION['admin'] ?? 'Admin';
$email = $_SESSION['email'] ?? 'admin@example.com';

// Fetch user image from database
$sql = "SELECT image FROM admin_users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Use default image if not set
$image_name = $user['image'] ?? 'default-avatar-icon-of-social-media-user-vector.jpg';
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>AdminLTE 3 | Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- CSS Libraries -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="plugins/summernote/summernote-bs4.css">
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
  <link
    href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css"
    rel="stylesheet" />



  <style>
    .error {
      color: red;
    }
  </style>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <!-- Left navbar links -->
      <ul class="navbar-nav w-100 d-flex justify-content-between">
        <div class="d-flex align-items-center">
          <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
              <i class="fas fa-bars"></i>
            </a>
          </li>
          <li class="nav-item d-none d-sm-inline-block">
            <a href="index3.html" class="nav-link">Home</a>
          </li>
          <li class="nav-item d-none d-sm-inline-block">
            <a href="#" class="nav-link">Contact</a>
          </li>
        </div>

        <!-- Right Side Profile Dropdown -->
        <li class="nav-item dropdown mr-4">
          <a class="nav-link" href="#" id="userDropdown" role="button" data-toggle="dropdown">
            <img src="Userimage/<?php echo htmlspecialchars($image_name); ?>"

              class="rounded-circle shadow"
              alt="User Image"
              height="30px" width="30px">
            <span class="ml-2 font-weight-bold"><?php echo htmlspecialchars($username); ?></span>
          </a>

          <div class="dropdown-menu dropdown-menu-right p-3" style="min-width: 300px;">
            <div class="text-center">
              <img src="Userimage/<?php echo htmlspecialchars($image_name); ?>"
                onerror="this.src='Userimage/default-avatar-icon-of-social-media-user-vector.jpg'"
                class="rounded-circle shadow mb-2 "
                alt="User Image"
                height="90px" width="90px">
              <h5 class="font-weight-bold mb-1"><?php echo htmlspecialchars($username); ?></h5>
              <p class="mb-2 text-muted"><?php echo htmlspecialchars($email); ?></p>
              <a href="logout2.php" class="btn btn-warning btn-block font-weight-bold text-white">Logout</a>
            </div>
          </div>
        </li>
      </ul>
    </nav>
    <!-- /.navbar -->