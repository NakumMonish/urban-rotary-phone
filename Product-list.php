<?php
include "layout/heaider.php";
include "layout/saidbar.php";
require_once "conn.php";

$data = [];
$sql = "SELECT * FROM `product_update`";
$res = mysqli_query($conn, $sql);
if ($res && mysqli_num_rows($res) > 0) {
    $data = mysqli_fetch_all($res, MYSQLI_ASSOC);
}

$toastMessage = '';
if (isset($_SESSION['toast'])) {
    $toastMessage = json_encode($_SESSION['toast']);
    unset($_SESSION['toast']);
}


$userRoleId = $_SESSION['roleid'] ?? null;
$allowedMenus = [];

if ($userRoleId) {
    $sql = "SELECT Permission FROM roles WHERE id = '$userRoleId'";
    $res = mysqli_query($conn, $sql);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);

        $allowedMenus = json_decode($row['Permission'], true);
    }
    // echo "<pre>";
    // print_r($allowedMenus);
    // echo "</pre>";
}





?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Product List</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

    <style>
        .btn-action {
            margin-right: 5px;
        }
    </style>
</head>

<body>
    <div class="content-wrapper">
        <div class="container-fluid mt-4">
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">
                        <h3 class="m-0">Product Listing</h3>

                        <?php if (in_array("Add", $allowedMenus["Product"])): ?>
                            <a href="Product-add.php" class="btn btn-success font-weight-bold">Add</a>
                        <?php endif; ?>
                    </div>

                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Category</th>
                                <th>Sub Category</th>
                                <th>Status</th>
                                <?php if (in_array("Edit", $allowedMenus["Product"]) || in_array("Delete", $allowedMenus["Product"])): ?>
                                    <th style="width:150px;">Actions</th>
                                <?php endif; ?>

                            </tr>
                        </thead>

                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($data as $row): ?>
                                <tr>
                                    <td><?= $i++; ?></td>

                                    <td>
                                        <?php if (!empty($row['ProductImage'])): ?>
                                            <img src="Product-update/<?= htmlspecialchars($row['ProductImage']); ?>" width="60" height="60" style="object-fit:cover;">
                                        <?php else: ?>
                                            No Image
                                        <?php endif; ?>
                                    </td>

                                    <td><?= htmlspecialchars($row['ProductName']); ?></td>

                                    <td><?= htmlspecialchars($row['ProductDescription'] ?? $row['PorductDescription'] ?? ''); ?></td>

                                    <td><?= htmlspecialchars($row['ProductPrice']); ?></td>
                                    <td><?= htmlspecialchars($row['Categoryname']); ?></td>
                                    <td><?= htmlspecialchars($row['SubCategoryName']); ?></td>

                                    <td><?= ($row['Status'] == 1) ? "Active" : "Inactive"; ?></td>
                                    <?php if (in_array("Edit", $allowedMenus["Product"]) || in_array("Delete", $allowedMenus["Product"])): ?>
                                        <td>
                                            <?php if (in_array("Edit", $allowedMenus["Product"])): ?>
                                                <a href="Product-Update.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm btn-action">Edit</a>
                                            <?php endif; ?>

                                            <?php if (in_array("Delete", $allowedMenus["Product"])): ?>
                                                <a href="Product-delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm btn-action"
                                                    onclick="return confirm('Are you sure you want to delete this product?');">
                                                    Delete
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    <?php endif; ?>

                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>

                </div>
            </div>
        </div>
    </div>

    <?php include "layout/footer.php"; ?>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script src="plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>

    <script src="dist/js/adminlte.min.js"></script>

    <!-- DataTable -->
    <script>
        $(function() {
            $("#example1").DataTable({
                responsive: true,
                autoWidth: false,
                ordering: true,
                pageLength: 10,
                columnDefs: [{
                    orderable: false,
                    targets: [1, 7]
                }],

  

            });
        });
    </script>

    <!-- Toast Show -->
    <script>
        function showToast(message, type = "success") {
            toastr.options = {
                closeButton: true,
                progressBar: true,
                positionClass: "toast-top-right",
                timeOut: "4000"
            };

            toastr[type](message);
        }

        <?php if (!empty($toastMessage)): ?>
            let t = <?= $toastMessage ?>;
            showToast(t.message, t.type);
        <?php endif; ?>
    </script>

</body>

</html>