<?php
include "layout/heaider.php";
include "layout/saidbar.php";
?>
<?php
include "conn.php";

$data = [];

$sql = "SELECT * FROM `winter`";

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

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h4 class="m-0 text-dark font-weight-bold">Winter List</h4>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="text-decoration-none font-weight-bold">Home</a></li>

                        <li class="breadcrumb-item active"><a href="Winter-add.php" class="text-decoration-none font-weight-bold">Winter-Add</a></li>

                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <?php if (in_array("Add", $allowedMenus["Winter"])): ?>
                <button class="btn btn float-right mr-3" style="background-color: green;"><a href="Winter-add.php" class="text-decoration-none font-weight-bold text-white">Add</a></button>

            <?php endif; ?>
        </div>
    </div>

    <div class="row p-2">
        <div class="col-md-12">



            <table id="example1" class="table table-hover">

                <thead class="table table-bordered">
                    <tr>
                        <th style="width: 10px">Id</th>
                        <th>Winter image</th>
                        <th>Winter Date</th>
                        <th>Winter Title</th>
                        <th>Winter Description</th>
                        <th>Status</th>
                        <?php if (in_array("Edit", $allowedMenus["Winter"]) || in_array("Delete", $allowedMenus["Winter"])): ?>

                            <th colspan="2" class="text-center">Action</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="table table-bordered">
                    <?php
                    foreach ($data as $key => $value) {
                    ?>
                        <tr>
                            <td style="width: 20px;"><?php echo $i++; ?></td>
                            <td><img src="./winter/<?php echo $value['Winter_image']; ?>" height="100px" width="100px" alt=""></td>
                            <td><?php echo $value['Winter_Date']; ?></td>
                            <td><?php echo $value['Winter_Title']; ?></td>
                            <td><?php echo $value['Winter_Description']; ?></td>

                            <td><?php

                                if ($value['Status'] == "1")
                                    echo "Active";
                                else
                                    echo "Inactive";
                                ?>
                            </td>

                            <?php if (in_array("Edit", $allowedMenus["Winter"]) || in_array("Delete", $allowedMenus["Winter"])): ?>
                                <?php if (in_array("Edit", $allowedMenus["Winter"])): ?>
                                    <td class="text-center"><a href="Winter-update.php?id=<?php echo $value['id']; ?>"><button class="btn btn-success text-white font-weight-bold">Edit</button></a>
                                    <?php endif; ?>
                                    <?php if (in_array("Delete", $allowedMenus["Winter"])): ?>
                                        <a href="Winter-delete.php?id=<?php echo $value['id']; ?>"
                                            class="btn btn-danger text-white font-weight-bold"
                                            onclick="return confirm('Are you sure you want to delete this record?');">
                                            Delete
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




</div>


<?php
include "layout/footer.php";
?>

<?php if (isset($_SESSION['toastr'])): ?>
    <script>
        $(document).ready(function() {
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "timeOut": "3000",
                "positionClass": "toast-top-right"
            };

            toastr["<?php echo $_SESSION['toastr']['type']; ?>"]("<?php echo $_SESSION['toastr']['message']; ?>");
        });
    </script>
<?php unset($_SESSION['toastr']);
endif; ?>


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
            "autoWidth": false,
            "ordering": true,
            "pageLength": 10,
            "info": true, // shows entry count
            "columnDefs": [{
                    orderable: false,
                    targets: [1,6]
                } // disable sorting for image & action columns
            ]
        });
    });
</script>