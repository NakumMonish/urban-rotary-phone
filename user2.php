<?php
require_once "conn.php";
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

if ($action == 'fetch') {
    $id = intval($_POST['id']);
    $query = "SELECT * FROM admin_users WHERE id = $id";
    $res = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($res);
    echo json_encode($user);
    exit;
}

if($action == 'save') {

    $id= trim($_POST['id'] ?? '');
    $roleid= trim($_POST['roleid'] ?? '');
    $username= trim($_POST['username'] ?? '');
    $email= trim($_POST['email'] ?? '');
    $password= trim($_POST['password'] ?? '');
    $status = isset($_POST['Status']) ? 1 : 0;


    if ($username == '' || $email == '') {
        echo json_encode(['status' => 'error', 'message' => 'Username & Email are required']);
        exit;
    }


    $imageQuery = "";
    $image = "";

    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "Userimage/" . $image);
        $imageQuery = ", image='$image'";
    }


    if ($id == '') {

        if ($password == '') {
            echo json_encode(['status' => 'error', 'message' => 'Password required for new user']);
            exit;
        }


    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO admin_users 
                (roleid, username, email, password, plain_password, image, Status)
                VALUES ('$roleid', '$username', '$email', '$passwordHash', '$password', '$image', '$status')";

        if (mysqli_query($conn, $sql)) {
            echo json_encode(['status' => 'success', 'message' => 'User added successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Insert failed: ' . mysqli_error($conn)]);
        }

        exit;
    }

    $updatePasswordQuery = "";

    if ($password != "") {

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $updatePasswordQuery = ", password='$passwordHash', plain_password='$password'";
    }

    $update = "
        UPDATE admin_users SET 
            roleid='$roleid',
            username='$username',
            email='$email',
            Status='$status'
            $updatePasswordQuery
            $imageQuery
        WHERE id='$id'
    ";

    if (mysqli_query($conn, $update)) {
        echo json_encode(['status' => 'success', 'message' => 'User updated successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Update failed: ' . mysqli_error($conn)]);
    }
}
