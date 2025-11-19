 <?php
ob_start();
session_start();
require_once "conn.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  ob_clean();
  header('Content-Type: application/json');

  $email = trim($_POST['email'] ?? '');
  $password = trim($_POST['password'] ?? '');
  $password1 = password_hash($password, PASSWORD_DEFAULT);

  // print_r($password1);
  // exit();


  if (empty($email) || empty($password1)) {
    echo json_encode(["status" => "error", "message" => "Please enter your Email and Password"]);
    exit;
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "error", "message" => "Invalid Email format"]);
    exit;
  }

  


  $stmt = $conn->prepare("SELECT id, roleid, username, email, password,Status FROM admin_users WHERE email = ?");


  $stmt->bind_param("s", $email);
  $stmt->execute();
  $res = $stmt->get_result();

  // print_r($stmt);
  // exit();

  if ($res->num_rows === 1) {
    $user = $res->fetch_assoc();

    if ($user['Status'] == 0) {
      echo json_encode(["status" => "error", "message" => "Account inactive. Please contact admin."]);
      exit;
    }

    if (password_verify($password, $user['password'])) {
      $_SESSION['admin'] = $user['username'];
      $_SESSION['email'] = $user['email'];

      $_SESSION['roleid'] = $user['roleid'];

      // print_r($_SESSION);
      // exit();

      echo json_encode(["status" => "success", "message" => "Login successful! Redirecting..."]);
      exit;
    } else {
      echo json_encode(["status" => "error", "message" => "Wrong password"]);
      exit;
    }
  } else {
    echo json_encode(["status" => "error", "message" => "Email not found"]);
    exit;
  }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <title>Login Form</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- jQuery Validation plugin -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.21.0/jquery.validate.min.js"></script>

  <style>
    #toast-container {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 9999;
    }

    .error {
      color: red;
      font-size: 14px;
      margin-top: 5px;
    }
  </style>
</head>

<body>

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card shadow">
          <div class="card-header text-center bg-primary text-white">
            <h4 class="mb-0 font-weight-bold">Admin Login</h4>
          </div>
          <div class="card-body">
            <form id="loginForm" novalidate>
              <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your Email">
              </div>

              <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your Password">
              </div>

              <button type="submit" class="btn btn-primary btn-block font-weight-bold">Login</button>
              <a href="Registration1.php" class="btn btn-danger btn-block text-white font-weight-bold">Register</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Toast Container -->
  <div id="toast-container"></div>

  <script>
    // 🔹 Toast message function
    function showToast(message, type = 'info') {
      let bg = type === 'success' ? 'bg-success' :
        type === 'error' ? 'bg-danger' :
        type === 'warning' ? 'bg-warning' : 'bg-info';

      let toast = $(`
      <div class="toast ${bg} text-white border-0" role="alert" aria-live="assertive" aria-atomic="true" data-delay="3000">
        <div class="toast-body font-weight-bold">
          ${message}
        </div>
      </div>
    `);

      $("#toast-container").append(toast);
      toast.toast('show');
      toast.on('hidden.bs.toast', function() {
        $(this).remove();
      });
    }

    // 🔹 Form Validation + AJAX Submit
    $(document).ready(function() {
      $("#loginForm").validate({
        rules: {
          email: {
            required: true,
            email: true
          },
          password: {
            required: true,
            minlength: 4
          }
        },
        messages: {
          email: {
            required: "Please enter your Email",
            email: "Please enter a valid Email"
          },
          password: {
            required: "Please enter your Password",
            minlength: "Password must be at least 4 characters long"
          }
        },
        errorPlacement: function(error, element) {
          error.insertAfter(element);
        },
        submitHandler: function(form) {
          $.ajax({
            url: "login.php",
            type: "POST",
            data: $(form).serialize(),
            dataType: "json",
            success: function(response) {
              showToast(response.message, response.status);
              if (response.status === "success") {
                setTimeout(() => {
                  window.location.href = "deshborad.php";
                }, 2000);
              }
            },
            error: function() {
              showToast("Something went wrong. Please try again.", "error");
            }
          });
        }
      });
    });
  </script>

</body>

</html>