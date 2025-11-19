<?php
include "layout/heaider.php";
include "layout/saidbar.php";
?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark font-weight-bold">Product-List</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="deshborad.php" class="text-decoration-none font-weight-bold">Home</a></li>
                        <li class="breadcrumb-item active"><a href="Product-add.php" class="text-decoration-none font-weight-bold">Product-Add</a></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Product Button -->
    <div class="row">
        <div class="col-md-12">
            <a href="Product-add.php" class="btn btn-success float-right mr-3 font-weight-bold text-white">Product-Add</a>
        </div>
    </div>

    <!-- Product Table -->
    <div class="row p-2">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Image</th>
                                <th>Category Name</th>
                                <th>Sub Category Name</th>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th>Description</th>
                                <th>Status</th>
                              
                                <th colspan="2">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            require_once "conn.php";
                            $sql = "SELECT * FROM `product`";
                            $result = mysqli_query($conn, $sql);
                            $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
                            $i = 1;
                            foreach ($data as $value) {
                            ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><img src="./product/<?= $value['file']; ?>" height="100px" width="100px" alt="Image"></td>
                                    <td><?= $value['Categoryname']; ?></td>
                                    <td><?= $value['SubCategoryName']; ?></td>
                                    <td><?= $value['ProductName']; ?></td>
                                    <td><?= $value['ProductPrice']; ?></td>
                                    <td><?= $value['ProductDescription']; ?></td>
                                    <td>
                                        <?php if ($value['Status'] == 1): ?>
                                            <span class="badge badge-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="updateproduct.php?id=<?= $value['id']; ?>" class="btn btn-warning btn-sm font-weight-bold text-white">Edit</a>
                                    </td>
                                    <td class="text-center">
                                        <a href="productdelete.php?id=<?= $value['id']; ?>" class="btn btn-danger btn-sm font-weight-bold text-white" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div> <!-- /.card-body -->
            </div> <!-- /.card -->
        </div> <!-- /.col-md-12 -->
    </div> <!-- /.row -->
</div> <!-- /.content-wrapper -->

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
                "targets": [1,8, 9] // Disable sorting on Edit and Delete buttons
            }]
        });
    });
</script>
