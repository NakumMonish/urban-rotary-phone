<?php
include "layout/heaider.php";
include "layout/saidbar.php";

require_once "conn.php";


$searchTerm   = $_GET['search'] ?? '';
$roles = $_GET['roles'] ?? '';
$statusFilter = $_GET['status'] ?? '';

$searchEsc = mysqli_real_escape_string($conn, $searchTerm);
$statusEsc = mysqli_real_escape_string($conn, $statusFilter);
$roles1 = mysqli_real_escape_string($conn, $roles);

$userQuery = mysqli_query($conn, "SELECT id, username FROM admin_users");
$users = mysqli_fetch_all($userQuery, MYSQLI_ASSOC);

$sql  = "SELECT * FROM `roles`";

if ($statusEsc !== '') {
    $sql .= " AND Status = '{$statusEsc}'";
}
$result = mysqli_query($conn, $sql);
$data   = [];
if ($result && mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>


    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>


    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>


    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .permission-section {
            background: #fff;
            border-radius: 15px;
            padding: 25px 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: 0.3s ease;
            max-width: 100%;


        }

        .permission-section:hover {
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        }

        .permission-title {
            font-size: 22px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #007bff;
            display: inline-block;
            padding-bottom: 5px;
        }

        .permission-group {

            gap: 15px;
        }

        .permission-group label {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 17px;
            color: #333;
            transition: 0.3s;
            cursor: pointer;
            display: block;
        }

        .permission-group label:hover {
            background: #007bff;
            color: #fff;
            border-color: #007bff;
            transform: translateY(-2px);
        }

        .permission-group input[type="checkbox"] {
            accent-color: #007bff;
            margin-right: 8px;
        }

        .modal-custom {
            max-width: 80%;

            width: 90%;
        }
    </style>

</head>

<body>

    <div class="content-wrapper p-4">

        <div class="container">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h1>Role Form</h1>
                            </div>
                            <div class="col-md-6">
                                <button type="button" class="btn btn-success float-right font-weight-bold" data-toggle="modal" data-target="#UserModal">Add</button>
                            </div>
                        </div>


                        <div class="row mt-3">
                            <div class="col-md-3">
                                <input type="text" name="search" placeholder="Enter your Search"
                                    class="form-control search" value="<?= htmlspecialchars($searchTerm) ?>">
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-control statusSelect">
                                    <option value="">All</option>
                                    <option value="1" <?= ($statusFilter === '1' ? 'selected' : '') ?>>Active</option>
                                    <option value="0" <?= ($statusFilter === '0' ? 'selected' : '') ?>>Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="button" class="btn btn-success searchBtn font-weight-bold">Search</button>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Roles</th>
                                    <th>Manu</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php foreach ($data as $key => $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($key + 1) ?></td>

                                        <td class="font-weight-bold text-capitalize"><?= htmlspecialchars($row['roles']) ?></td>

                                        <td class="font-weight-bold text-capitalize"><?= htmlspecialchars($row['Manu']) ?></td>

                                        <td>
                                            <?php if ($row['status'] == 1): ?>
                                                <span class="badge badge-success px-3 py-2 shadow-sm" style="font-size:0.9rem;">
                                                    <i class="fas fa-check-circle"></i> Active
                                                </span>
                                            <?php else: ?>
                                                <span class="badge badge-danger px-3 py-2 shadow-sm" style="fontss-size:0.9rem;">
                                                    <i class="fas fa-times-circle"></i> Inactive
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="d-flex">
                                            <button class="btn btn-info btn-sm editBtn font-weight-bold"
                                                data-id="<?= htmlspecialchars($row['id']) ?>"
                                                data-toggle="modal"
                                                data-target="#UserModal">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            &nbsp;
                                            <button class="btn btn-danger btn-sm deleteBtn font-weight-bold"
                                                data-id="<?= htmlspecialchars($row['id']) ?>">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>



        </div>
    </div>

    <div class="modal fade" id="UserModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-custom" role="document">

            <div class="modal-content">

                <form id="myform" enctype="multipart/form-data" method="POST">

                    <div class="modal-header">
                        <h5 class="modal-title font-weight-bold">Role Form</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">

                        <input type="hidden" id="id" name="id">



                        <div class="form-group">
                            <label>
                                <h5 class="font-weight-bold">Roles Name<span class="text-danger">*</span></h5>
                            </label>
                            <input type="text" id="roles" name="roles" class="form-control" placeholder="Enter your Roles" required>
                        </div>


                        <div class="form-group">
                            <label>
                                <h5>Select User</h5>
                            </label>
                            <select name="user_id" id="user_id" class="form-control" required>
                                <option value="">Select User</option>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?= $u['id'] ?>"><?= $u['username'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>


                        <table class="table table-bordered">




                            <thead class="table table-bordered">

                                <tr>

                                    <th>

                                        <input type="checkbox" id="select_all">

                                        <div class="permission-title">Menu</div>

                                    </th>
                                    <th>



                                        <div class="permission-title">Add</div>

                                    </th>
                                    <th>



                                        <div class="permission-title">Edit</div>

                                    </th>
                                    <th>



                                        <div class="permission-title">Delete</div>

                                    </th>



                                </tr>
                            </thead>



                            <tbody class="table table-bordered">
                                <tr>


                                    <td>
                                        <div class="permission-section">


                                            <div class="permission-group">
                                                <label><input type="checkbox" class="checkbox Menu1" value="Dashboard" name="Manu[]" id="Manu">Dashboard</label>
                                                <label><input type="checkbox" class="checkbox Menu1" value="User" name="Manu[]" id="Manu">User</label>
                                                <label><input type="checkbox" class="checkbox Menu1" value="CozaStoreHome-Slider" name="Manu[]" id="Manu">CozaStoreHome-Slider</label>
                                                <label><input type="checkbox" class="checkbox Menu1" value="Banner" name="Manu[]" id="Manu">Banner</label>
                                                <label><input type="checkbox" class="checkbox Menu1 " value="Category" name="Manu[]" id="Manu">Category</label>
                                                <label><input type="checkbox" class="checkbox Menu1 " value="SubCategory" name="Manu[]" id="Manu">SubCategory</label>
                                                <label><input type="checkbox" class="checkbox Menu1 " value="Product" name="Manu[]" id="Manu">Product</label>
                                                <label><input type="checkbox" class="checkbox Menu1 " value="Block" name="Manu[]" id="Manu">Block</label>
                                                <label><input type="checkbox" class="checkbox Menu1 " value="Winter" name="Manu[]" id="Manu">Winter</label>
                                                <label><input type="checkbox" class="checkbox Menu1 " value="Holidays" name="Manu[]" id="Manu">Holidays</label>
                                                <label><input type="checkbox" class="checkbox Menu1 " value="Fashion" name="Manu[]" id="Manu">Fashion</label>
                                                <label><input type="checkbox" class="checkbox Menu1 " value="Our Story" name="Manu[]" id="Manu">Our Story</label>
                                                <label><input type="checkbox" class="checkbox Menu1 " value="Our Mission" name="Manu[]" id="Manu">Our Mission</label>
                                                <label><input type="checkbox" class="checkbox Menu1 " value="Sales Information" name="Manu[]" id="Manu">Sales Information</label>
                                                <label><input type="checkbox" class="checkbox Menu1 " value="Role" name="Manu[]" id="Manu">Role</label>
                                            </div>

                                        </div>

                                    </td>


                                    <td>
                                        <div class="permission-section">


                                            <div class="permission-group">
                                                <label><input type="checkbox" class="actionChk" value="Add" name="Permission[Dashboard][]">Add</label>
                                                <label><input type="checkbox" class="actionChk" value="Add" name="Permission[User][]">Add</label>
                                                <label><input type="checkbox" class="actionChk" value="Add" name="Permission[CozaStoreHome-Slider][]">Add</label>
                                                <label><input type="checkbox" class="actionChk" value="Add" name="Permission[Banner][]">Add</label>
                                                <label><input type="checkbox" class="actionChk" value="Add" name="Permission[Category][]">Add</label>
                                                <label><input type="checkbox" class="actionChk" value="Add" name="Permission[SubCategory][]">Add</label>
                                                <label><input type="checkbox" class="actionChk" value="Add" name="Permission[Product][]">Add</label>
                                                <label><input type="checkbox" class="actionChk" value="Add" name="Permission[Block][]">Add</label>
                                                <label><input type="checkbox" class="actionChk" value="Add" name="Permission[Winter][]">Add</label>
                                                <label><input type="checkbox" class="actionChk" value="Add" name="Permission[Holidays][]">Add</label>
                                                <label><input type="checkbox" class="actionChk" value="Add" name="Permission[Fashion][]">Add</label>
                                                <label><input type="checkbox" class="actionChk" value="Add" name="Permission[Our Story][]">Add</label>
                                                <label><input type="checkbox" class="actionChk" value="Add" name="Permission[Our Mission][]">Add</label>
                                                <label><input type="checkbox" class="actionChk" value="Add" name="Permission[Sales Information][]">Add</label>
                                                <label><input type="checkbox" class="actionChk" value="Add" name="Permission[Role][]">Add</label>

                                            </div>

                                        </div>

                                    </td>

                                    <td>
                                        <div class="permission-section">

                                            <div class="permission-group">
                                                <label><input type="checkbox" class="actionChk" value="Edit" name="Permission[Dashboard][]">Edit</label>
                                                <label><input type="checkbox" class="actionChk" value="Edit" name="Permission[User][]">Edit</label>
                                                <label><input type="checkbox" class="actionChk" value="Edit" name="Permission[CozaStoreHome-Slider][]">Edit</label>
                                                <label><input type="checkbox" class="actionChk" value="Edit" name="Permission[Banner][]">Edit</label>
                                                <label><input type="checkbox" class="actionChk" value="Edit" name="Permission[Category][]">Edit</label>
                                                <label><input type="checkbox" class="actionChk" value="Edit" name="Permission[SubCategory][]">Edit</label>
                                                <label><input type="checkbox" class="actionChk" value="Edit" name="Permission[Product][]">Edit</label>
                                                <label><input type="checkbox" class="actionChk" value="Edit" name="Permission[Block][]">Edit</label>
                                                <label><input type="checkbox" class="actionChk" value="Edit" name="Permission[Winter][]">Edit</label>
                                                <label><input type="checkbox" class="actionChk" value="Edit" name="Permission[Holidays][]">Edit</label>
                                                <label><input type="checkbox" class="actionChk" value="Edit" name="Permission[Fashion][]">Edit</label>
                                                <label><input type="checkbox" class="actionChk" value="Edit" name="Permission[Our Story][]">Edit</label>
                                                <label><input type="checkbox" class="actionChk" value="Edit" name="Permission[Our Mission][]">Edit</label>
                                                <label><input type="checkbox" class="actionChk" value="Edit" name="Permission[Sales Information][]">Edit</label>
                                                <label><input type="checkbox" class="actionChk" value="Edit" name="Permission[Role][]">Edit</label>

                                            </div>


                                        </div>

                                    </td>
                                    <td>
                                        <div class="permission-section">


                                            <div class="permission-group">
                                                <label><input type="checkbox" class="actionChk" value="Delete" name="Permission[Dashboard][]">Delete</label>
                                                <label><input type="checkbox" class="actionChk" value="Delete" name="Permission[User][]">Delete</label>
                                                <label><input type="checkbox" class="actionChk" value="Delete" name="Permission[CozaStoreHome-Slider][]">Delete</label>
                                                <label><input type="checkbox" class="actionChk" value="Delete" name="Permission[Banner][]">Delete</label>
                                                <label><input type="checkbox" class="actionChk" value="Delete" name="Permission[Category][]">Delete</label>
                                                <label><input type="checkbox" class="actionChk" value="Delete" name="Permission[SubCategory][]">Delete</label>
                                                <label><input type="checkbox" class="actionChk" value="Delete" name="Permission[Product][]">Delete</label>
                                                <label><input type="checkbox" class="actionChk" value="Delete" name="Permission[Block][]">Delete</label>
                                                <label><input type="checkbox" class="actionChk" value="Delete" name="Permission[Winter][]">Delete</label>
                                                <label><input type="checkbox" class="actionChk" value="Delete" name="Permission[Holidays][]">Delete</label>
                                                <label><input type="checkbox" class="actionChk" value="Delete" name="Permission[Fashion][]">Delete</label>
                                                <label><input type="checkbox" class="actionChk" value="Delete" name="Permission[Our Story][]">Delete</label>
                                                <label><input type="checkbox" class="actionChk" value="Delete" name="Permission[Our Mission][]">Delete</label>
                                                <label><input type="checkbox" class="actionChk" value="Delete" name="Permission[Sales Information][]">Delete</label>
                                                <label><input type="checkbox" class="actionChk" value="Delete" name="Permission[Role][]">Delete</label>

                                            </div>


                                        </div>

                                    </td>
                                </tr>

                            </tbody>

                        </table>





                        <br>
                        <div class="form-group">
                            <label>Status</label><br>
                            <input type="checkbox" id="Status" name="status" value="1" checked
                                data-toggle="toggle"
                                data-width="100px"
                                data-on="Active"
                                data-off="Inactive"
                                data-onstyle="success"
                                data-offstyle="danger">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success submit">Save</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                    </div>

                </form>
            </div>
        </div>
    </div>





</body>

</html>

<?php include "layout/footer.php"; ?>

<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
<script src="dist/js/demo.js"></script>

<script>
    $(document).ready(function() {

        var table = $("#example1").DataTable({
            responsive: true,
            autoWidth: false,
            ordering: true,
            pageLength: 10,
            columnDefs: [{
                orderable: false,
                targets: [0, 4]
            }],
        });


        $(".searchBtn").on("click", function() {
            var searchVal = $(".search").val();
            var statusVal = $(".statusSelect").val();
            window.location =
                window.location.pathname +
                "?search=" +
                encodeURIComponent(searchVal) +
                "&status=" +
                encodeURIComponent(statusVal);
        });

        $(".search").keypress(function(e) {
            if (e.which === 13) $(".searchBtn").click();
        });

        $(document).on("click", ".editBtn", function() {

            let id = $(this).data("id");

            $.ajax({
                url: "roles-insert-update.php",
                type: "POST",
                data: {
                    action: "fetch",
                    id: id
                },
                dataType: "json",

                success: function(user) {

                    console.log(user);

                    $("#id").val(user.id);

                    $("#roles").val(user.roles);

                    $(".Menu1").prop("checked", false);

                    let menus = user.Manu ? user.Manu.split(",") : [];

                    $(".Menu1").each(function() {
                        if (menus.includes($(this).val().trim())) {
                            $(this).prop("checked", true);
                        }
                    });



                    $(".actionChk").prop("checked", false);

                    let permission = user.Permission || {};

                    $(".actionChk").each(function() {

                        let module = $(this).attr("name")
                            .replace("Permission[", "")
                            .replace("][]", "");

                        let action = $(this).val();

                        if (permission[module] && permission[module].includes(action)) {
                            $(this).prop("checked", true);
                        }

                    });


                    $('#Status').bootstrapToggle('destroy').bootstrapToggle();

                    if (user.status == "1") {
                        $('#Status').bootstrapToggle('on');
                    } else {
                        $('#Status').bootstrapToggle('off');
                    }
                },

                error: function() {
                    toastr.error("Failed to fetch user details.");
                },
            });

        });








        $(document).on("click", ".deleteBtn", function() {
            let id = $(this).data("id");
            if (!confirm("Are you sure you want to delete this user?")) return;

            $.ajax({
                url: "Rolesdelete.php",
                type: "POST",
                data: {
                    id: id
                },
                dataType: "json",
                success: function(res) {
                    if (res.status === "success") {
                        toastr.warning(res.message);
                        table.row($(`.deleteBtn[data-id='${id}']`).closest("tr")).remove().draw(false);
                    } else {
                        toastr.error(res.message);
                    }
                },
                error: function() {
                    toastr.error("Something went wrong while deleting.");
                },
            });
        });

        $("#myform").on("submit", function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            formData.append("action", "save"); // Add action flag

            $.ajax({
                url: "roles-insert-update.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function(res) {
                    if (res.status === "success") {
                        toastr.success(res.message);
                        $("#UserModal").modal("hide");
                        $("#myform")[0].reset();
                        setTimeout(() => window.location.reload(), 700);
                    } else {
                        toastr.error(res.message);
                    }
                },
                error: function() {
                    toastr.error("Something went wrong.");
                },
            });
        });



        $("#myform").validate({
            rules: {
                roles: {
                    required: true
                }

            },
        });


        $("#select_all").on("click", function() {

            $('.checkbox').prop('checked', this.checked);

        });
        $(".checkbox").on("click", function() {

            $('#select_all').prop('checked', this.checked);

        });

    });
</script>