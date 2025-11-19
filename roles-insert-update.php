<?php
require_once "conn.php";
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';


if ($action == 'fetch') {
    $id = intval($_POST['id']);
    $query = "SELECT * FROM roles WHERE id=$id";
    $res = mysqli_query($conn, $query);

    if ($res && mysqli_num_rows($res) > 0) {
        $user = mysqli_fetch_assoc($res);

    
        $user['Permission'] = json_decode($user['Permission'], true);

        echo json_encode($user);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Role not found']);
    }
    exit;
}

if ($action == 'save') {

    $id     = intval($_POST['id'] ?? 0);
    $roles  = mysqli_real_escape_string($conn, $_POST['roles'] ?? '');
    $status = isset($_POST['status']) ? 1 : 0;


    $menuArr = $_POST['Manu'] ?? [];
    $menuStr = implode(',', $menuArr);


    $permArr = $_POST['Permission'] ?? [];
    $permJson = mysqli_real_escape_string($conn, json_encode($permArr));

    if (empty($roles)) {
        echo json_encode(['status' => 'error', 'message' => 'Role name is required']);
        exit;
    }

    if ($id > 0) {

        $sql = "UPDATE roles SET 
                    roles='$roles',
                    Manu='$menuStr',
                    Permission='$permJson',
                    status='$status'
                WHERE id='$id'";

        $msg = "Role updated successfully.";

    } else {
 
        $sql = "INSERT INTO roles (roles, Manu, Permission, status)
                VALUES ('$roles', '$menuStr', '$permJson', '$status')";

        $msg = "Role added successfully.";
    }

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => $msg]);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }

    exit;
}
