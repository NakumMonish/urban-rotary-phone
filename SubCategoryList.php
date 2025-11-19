<?php
include "layout/heaider.php";
include "layout/saidbar.php";
include "conn.php";

$data = [];

$sql = "SELECT * FROM `subcategory`";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

$i = 1;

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

<div class="content-wrapper">

    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark font-weight-bold">Sub Category</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="deshborad.php" class="text-decoration-none font-weight-bold">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            <a href="SubCategoryAdd.php" class="text-decoration-none font-weight-bold">Sub Category Add</a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Button -->
    <div class="row">
        <div class="col-md-12">
            <?php if (in_array("Add", $allowedMenus["SubCategory"])): ?>
                <a href="SubCategoryAdd.php" class="btn btn-success float-right mr-3 font-weight-bold text-white">
                    Add
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Subcategory Table -->
    <div class="row p-2">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <table id="example1" class="table table-hover">
                        <thead class="table-bordered">
                            <tr>
                                <th style="width: 10px">Id</th>
                                <th>SubCategory Image</th>
                                <th>SubCategory Name</th>
                                <th>Category Name</th>
                                <th>Status</th>
                                <?php if (in_array("Edit", $allowedMenus["SubCategory"]) || in_array("Delete", $allowedMenus["SubCategory"])): ?>
                                    <th colspan="2" class="text-center">Action</th>
                                <?php endif; ?>
                            </tr>
                        </thead>

                        <tbody class="table-bordered">
                            <?php foreach ($data as $key => $value) { ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td>
                                        <img src="./SubCategory/<?= $value['SubCategoryImage']; ?>" height="100" width="100" style="object-fit: cover;" alt="">
                                    </td>
                                    <td><?= $value['SubCategoryName']; ?></td>
                                    <td><?= $value['Categoryname']; ?></td>
                                    <td><?= $value['Status'] == "1" ? "Active" : "Inactive"; ?></td>
                                    <?php if (in_array("Edit", $allowedMenus["SubCategory"]) || in_array("Delete", $allowedMenus["SubCategory"])): ?>
                                        <td class="text-center">
                                            <?php if (in_array("Edit", $allowedMenus["SubCategory"])): ?>
                                                <a href="SubCategoryUpdate.php?id=<?= $value['id']; ?>">
                                                    <button class="btn btn-success text-white font-weight-bold">Edit</button>
                                                </a>
                                            <?php endif; ?>

                                            <?php if (in_array("Delete", $allowedMenus["SubCategory"])): ?>

                                                <a href="SubCategoryDelete.php?id=<?= $value['id']; ?>" onclick="return confirm('Are you sure you want to delete this subcategory?');">
                                                    <button class="btn btn-danger text-white font-weight-bold">Delete</button>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    <?php endif; ?>

                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php include "layout/footer.php"; ?>

        <!-- DataTables Scripts -->
        <script src="plugins/datatables/jquery.dataTables.min.js"></script>
        <script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
        <script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
        <script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
        <script src="dist/js/adminlte.min.js"></script>
        <script src="dist/js/demo.js"></script>

        <!-- DataTables Initialization -->
        <script>
            $(function() {
                $("#example1").DataTable({
                    "responsive": true,
                    "autoWidth": false,
                    "ordering": true,
                    "pageLength": 10,
                    "columnDefs": [{
                        "orderable": false,
                        "targets": [1, 5] // Disable sorting for image and action columns
                    }]
                });
            });
        </script>
    </div>
</div>