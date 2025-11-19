<?php
include "layout/heaider.php";
include "layout/saidbar.php";

require_once "conn.php";


$demo = "SELECT * FROM `roles`";
$result = mysqli_query($conn, $demo);
$data1 = [];
if ($result && mysqli_num_rows($result) > 0) {
    $data1 = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

$searchTerm   = $_GET['search'] ?? '';
$statusFilter = $_GET['status'] ?? '';

$searchEsc   = mysqli_real_escape_string($conn, $searchTerm);
$statusEsc   = mysqli_real_escape_string($conn, $statusFilter);

$sql  = "SELECT * FROM `admin_users` WHERE (username LIKE '%{$searchEsc}%' OR email LIKE '%{$searchEsc}%')";

if ($statusEsc !== '') {
  $sql .= " AND Status = '{$statusEsc}'";
}
$sql .= " ORDER BY id DESC";

$result = mysqli_query($conn, $sql);
$data   = [];
if ($result && mysqli_num_rows($result) > 0) {
  $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
}




/* -------------------------
   Permissions from role
--------------------------*/
$userRoleId = $_SESSION['roleid'] ?? null;
$allowedMenus = [];

if ($userRoleId) {
  $sql = "SELECT Permission FROM roles WHERE id = '$userRoleId' LIMIT 1";
  $res = mysqli_query($conn, $sql);

  if ($res && mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);
    $allowedMenus = json_decode($row['Permission'], true) ?: [];
  }
}

/* helper to check permission safely */
function hasPermission($allowedMenus, $section, $action) {
    if (!is_array($allowedMenus)) return false;
    if (!isset($allowedMenus[$section]) || !is_array($allowedMenus[$section])) return false;
    return in_array($action, $allowedMenus[$section]);
}
?>

<div class="content-wrapper p-4">
  <div class="container">
    <div class="card">
      <div class="card-header">
        <div class="row align-items-center">
          <div class="col-md-6">
            <h1 class="m-0">User Form</h1>
          </div>
          <div class="col-md-6">
            <?php if (hasPermission($allowedMenus, "User", "Add")): ?>
              <button type="button" class="btn btn-primary float-right" id="openAddModal">Add</button>
            <?php endif; ?>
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
              <th>Image</th>
              <th>Username</th>
              <th>Email</th>
              <th>Status</th>

              <?php if (hasPermission($allowedMenus, "User", "Edit") || hasPermission($allowedMenus, "User", "Delete")): ?>
                <th>Action</th>
              <?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($data as $key => $row): ?>
              <tr>
                <td><?= htmlspecialchars($key + 1) ?></td>
                <td>
                  <img src="Userimage/<?= htmlspecialchars($row['image'] ?? 'default-avatar-icon-of-social-media-user-vector.jpg') ?>"
                    alt="User Image"
                    style="width:100px; height:100px; object-fit:cover;">
                </td>
                <td class="font-weight-bold text-capitalize"><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td>
                  <?php if ((int)$row['Status'] === 1): ?>
                    <span class="badge badge-success px-3 py-2 shadow-sm" style="font-size:0.9rem;">
                      <i class="fas fa-check-circle"></i> Active
                    </span>
                  <?php else: ?>
                    <span class="badge badge-danger px-3 py-2 shadow-sm" style="font-size:0.9rem;">
                      <i class="fas fa-times-circle"></i> Inactive
                    </span>
                  <?php endif; ?>
                </td>

                <?php if (hasPermission($allowedMenus, "User", "Edit") || hasPermission($allowedMenus, "User", "Delete")): ?>
                  <td class="d-flex">
                    <?php if (hasPermission($allowedMenus, "User", "Edit")): ?>
                      <button class="btn btn-info btn-sm editBtn font-weight-bold"
                        data-id="<?= htmlspecialchars($row['id']) ?>"
                        data-toggle="modal"
                        data-target="#UserModal">
                        <i class="fas fa-edit"></i> Edit
                      </button>
                    <?php endif; ?>
                    &nbsp;
                    <?php if (hasPermission($allowedMenus, "User", "Delete")): ?>
                      <button class="btn btn-danger btn-sm deleteBtn font-weight-bold"
                        data-id="<?= htmlspecialchars($row['id']) ?>">
                        <i class="fas fa-trash-alt"></i> Delete
                      </button>
                    <?php endif; ?>
                  </td>
                <?php endif; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- User Modal -->
    <div class="modal fade" id="UserModal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <form id="myform" enctype="multipart/form-data" method="POST">
            <div class="modal-header">
              <h5 class="modal-title">User Form</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <div class="modal-body">
              <input type="hidden" id="id" name="id">
              <div class="form-group text-center">
                <img src="Userimage/default-avatar-icon-of-social-media-user-vector.jpg"
                  id="image2"
                  class="rounded-circle img-thumbnail userimage1"
                  style="height:150px;width:150px;object-fit:cover;cursor:pointer;"
                  alt="User Image">
                <input type="file" name="image" class="d-none userimage2" accept="image/*">
              </div>

              <div class="form-group">
                <label>Username</label>
                <input type="text" id="Username" name="username" class="form-control" required>
              </div>

              <div class="form-group">
                <label>Email</label>
                <input type="email" id="email" name="email" class="form-control" required>
              </div>

              <div class="form-group">
                <label>Password</label>
                <!-- password will be populated with plain_password from DB -->
                <input type="text" id="password" name="password" class="form-control" placeholder="Leave blank to keep same">
                <small class="text-muted">If left blank, the user's password will not change.</small>
              </div>

              <div class="form-group">
                <label>Roles</label>
                <select class="form-control" name="roleid" id="sel1" required>
                  <option value="">Choose your Role</option>
                  <?php foreach ($data1 as $value1): ?>
                    <option value="<?= htmlspecialchars($value1['id']) ?>"><?= htmlspecialchars($value1['roles']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="form-group">
                <label>Status</label><br>
                <input type="checkbox" id="Status" name="Status" value="1" checked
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

  </div>
</div>

<?php include "layout/footer.php"; ?>

<!-- Plugins -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
<script src="dist/js/demo.js"></script>

<script>
  $(document).ready(function() {
    // Initialize DataTable
    var table = $("#example1").DataTable({
      responsive: true,
      autoWidth: false,
      ordering: true,
      pageLength: 10,
      columnDefs: [{
        orderable: false,
        targets: [1, 5]
      }],
    });

    // Search Filter
    $(".searchBtn").on("click", function() {
      var searchVal = $(".search").val();
      var statusVal = $(".statusSelect").val();
      window.location = window.location.pathname + "?search=" + encodeURIComponent(searchVal) + "&status=" + encodeURIComponent(statusVal);
    });

    $(".search").keypress(function(e) {
      if (e.which === 13) $(".searchBtn").click();
    });

    // Open Add Modal
    $("#openAddModal").on("click", function() {
      // reset form
      $("#myform")[0].reset();
      $("#id").val('');
      $("#image2").attr("src", "Userimage/default-avatar-icon-of-social-media-user-vector.jpg");
      $('#Status').bootstrapToggle('destroy').bootstrapToggle();
      $('#Status').bootstrapToggle('on');
      $("#UserModal").modal("show");
    });

    // Image click -> file input
    $("#image2").on("click", function() {
      $(".userimage2").click();
    });

    $(".userimage2").on("change", function(event) {
      if (event.target.files && event.target.files[0]) {
        let m = URL.createObjectURL(event.target.files[0]);
        $("#image2").attr("src", m);
      }
    });

    // Edit button
    $(document).on("click", ".editBtn", function() {
      let id = $(this).data("id");
      if (!id) return;

      $.ajax({
        url: "user2.php",
        type: "POST",
        data: { action: "fetch", id: id },
        dataType: "json",
        success: function(user) {
          $("#id").val(user.id || '');
          $("#sel1").val(user.roleid || '');
          $("#Username").val(user.username || '');
          $("#email").val(user.email || '');

          // populate password from plain_password column
          // use user.plain_password because backend stores it with that name
          $("#password").val(user.plain_password || '');

          // set status toggle (user.Status or user.status)
          var statusVal = (user.Status !== undefined) ? user.Status : (user.status !== undefined ? user.status : 0);
          $('#Status').bootstrapToggle('destroy').bootstrapToggle();
          if (parseInt(statusVal) === 1) {
            $('#Status').bootstrapToggle('on');
          } else {
            $('#Status').bootstrapToggle('off');
          }

          // image preview
          if (user.image) {
            $("#image2").attr("src", "Userimage/" + user.image);
          } else {
            $("#image2").attr("src", "Userimage/default-avatar-icon-of-social-media-user-vector.jpg");
          }

          $("#UserModal").modal("show");
        },
        error: function() {
          toastr.error("Failed to fetch user details.");
        }
      });
    });

    // Delete button
    $(document).on("click", ".deleteBtn", function() {
      let id = $(this).data("id");
      if (!confirm("Are you sure you want to delete this user?")) return;

      $.ajax({
        url: "userdelete.php",
        type: "POST",
        data: { id: id },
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
        }
      });
    });

    // Insert/Update Form Submit
    $("#myform").on("submit", function(e) {
      e.preventDefault();
      let formData = new FormData(this);
      formData.append("action", "save");

      $.ajax({
        url: "user2.php",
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
        }
      });
    });

    // Form Validation
    $("#myform").validate({
      rules: {
        username: { required: true },
        email: { required: true, email: true },
        // password is optional for edit: leave blank to keep old
        roleid: { required: true }
      },
      messages: {
        username: { required: "Username required" },
        email: { required: "Email required", email: "Enter valid email" },
        roleid: { required: "Select role" }
      },
      errorPlacement: function(error, element) {
        error.insertAfter(element);
      }
    });

  });
</script>
