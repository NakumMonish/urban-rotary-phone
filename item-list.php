<!-- AA PAGE ITEM-LIST NU CHHE FULLY WORING CODE -->

<?php
include "layout/heaider.php";
include "layout/saidbar.php";
require_once "conn.php";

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
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h4 class="m-0 text-dark font-weight-bold">Category List</h4>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="deshborad.php" class="text-decoration-none font-weight-bold">Home</a></li>
                        <li class="breadcrumb-item active"><a href="Item-add.php" class="text-decoration-none font-weight-bold">Item-Add</a></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <button type="button" id="openConfirmModalBtn" class="btn btn-danger mb-3 ml-3" style="width:200px;">
                <i class="ri-delete-bin-6-line"></i> Remove Selected
            </button>
        </div>
        <div class="col-md-6">

            <?php if (in_array("Add", $allowedMenus["Category"])): ?>
                <button class="btn btn float-right mr-3" style="background-color: green;"><a href="item-add.php" class="text-decoration-none font-weight-bold text-white">Add</a></button>
            <?php endif; ?>
        </div>
    </div>


    <div class="row p-2">





        <div class="col-md-12">


            <form id="deleteForm" method="POST" action="multi-recored.php">
                <div class="card">
                    <div class="card-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="select_all"></th>
                                    <th>Sr No.</th>
                                    <th>Item Name</th>
                                    <th>Status</th>

                                    <?php if (in_array("Edit", $allowedMenus["Category"]) || in_array("Delete", $allowedMenus["Category"])): ?>
                                        <th>Action</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                require_once "conn.php";
                                $sql = "SELECT * FROM `category1`";
                                $result = mysqli_query($conn, $sql);
                                $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
                                $i = 1;
                                foreach ($data as $row) {
                                ?>
                                    <tr>
                                        <td><input type="checkbox" class="checkbox" name="ids[]" value="<?= $row['id']; ?>"></td>
                                        <td><?= $i++; ?></td>
                                        <td class="font-weight-bold text-capitalize"><?= htmlspecialchars($row['Item_name']); ?></td>
                                        <td>
                                            <?php if ($row['Status'] == 1): ?>
                                                <span class="badge badge-success px-3 py-2 shadow-sm" style="font-size:0.9rem;">
                                                    <i class="fas fa-check-circle"></i> Active
                                                </span>
                                            <?php else: ?>
                                                <span class="badge badge-danger px-3 py-2 shadow-sm" style="font-size:0.9rem;">
                                                    <i class="fas fa-times-circle"></i> Inactive
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <?php if (in_array("Edit", $allowedMenus["Category"]) || in_array("Delete", $allowedMenus["Category"])): ?>
                                            <td class="d-flex">

                                                <?php if (in_array("Edit", $allowedMenus["Category"])): ?>

                                                    <a href="Item-update.php?id=<?= $row['id']; ?>" class="btn btn-success btn-sm font-weight-bold text-white">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                <?php endif; ?>
                                                &nbsp;
                                                <?php if (in_array("Delete", $allowedMenus["Category"])): ?>
                                                    <a href="item-delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm font-weight-bold text-white" onclick="return confirm('Are you sure to delete this record?');">
                                                        <i class="fas fa-trash-alt"></i> Delete
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </form>

            <!-- Modal Confirmation -->
            <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to delete the selected records?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">No, Cancel</button>
                            <button type="button" id="confirmDeleteBtn" class="btn btn-danger">Yes, Delete</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Modal -->

        </div>
    </div>

</div>

<?php
include "layout/footer.php";
?>

<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
<script src="dist/js/demo.js"></script>
<script>
    $(function() {
        $("#example1").DataTable({
            "responsive": true,
            "autoWidth": true,
            "ordering": true,
            "columnDefs": [{
                "orderable": false,
                "targets": [0, 4]
            }],
            "pageLength": 10
        });

        $("#select_all").on("click", function() {

            $('.checkbox').prop('checked', this.checked);

        });
        $('#openConfirmModalBtn').on('click', function() {
            if ($('.checkbox:checked').length === 0) {
                alert("Please select at least one record to delete.");
                return false;
            }
            $('#confirmDeleteModal').modal('show');
        });

        $('#confirmDeleteBtn').on('click', function() {
            $('#deleteForm').submit();
        });

        <?php if (isset($_SESSION['toastr'])): ?>

            $(document).ready(function() {
                toastr.options = {
                    "closeButton": true,
                    "progressBar": true,
                    "timeOut": "3000",
                    "positionClass": "toast-top-right"
                };
                toastr["<?= $_SESSION['toastr']['type']; ?>"]("<?= $_SESSION['toastr']['message']; ?>");
            });

            <?php unset($_SESSION['toastr']); // clear after showing 
            ?>
        <?php endif; ?>


    });
</script>