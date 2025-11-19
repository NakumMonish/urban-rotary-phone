<?php
require_once "conn.php";

$sql = "SELECT * FROM `admin_users` ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);
$i = 1;

foreach ($data as $row) {
?>
  <tr>  
    <td><?= $i++; ?></td>
    <td class="font-weight-bold text-capitalize"><?= $row['username']; ?></td>
    <td><?= $row['email']; ?></td>
    <td>
      <?php if ($row['Status'] == 1): ?>
        <span class="badge badge-success px-3 py-2 shadow-sm" style="font-size: 0.9rem;">
          <i class="fas fa-check-circle"></i> Active
        </span>
      <?php else: ?>
        <span class="badge badge-danger px-3 py-2 shadow-sm" style="font-size: 0.9rem;">
          <i class="fas fa-times-circle"></i> Inactive
        </span>
      <?php endif; ?>
    </td>
    <td class="d-flex">
      <button class="btn btn-info btn-sm editBtn font-weight-bold"
        data-id="<?= $row['id']; ?>"
        data-toggle="modal"
        data-target="#UserModal">
        <i class="fas fa-edit"></i> Edit
      </button>
      &nbsp;
      <button class="btn btn-danger btn-sm deleteBtn font-weight-bold"
        data-id="<?= $row['id']; ?>">
        <i class="fas fa-trash-alt"></i> Delete
      </button>
    </td>
  </tr>
<?php
}
?>
