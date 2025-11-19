<?php
include "layout/heaider.php";
include "layout/saidbar.php";
?>
<?php
include "conn.php";

$data=[];

$sql = "SELECT * FROM `image-silder`";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {


    $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
?>



<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark font-weight-bold">Image-Silder-List</h1>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item"><a href="deshborad.php" class="text-decoration-none font-weight-bold">Home</a></li>
                      
                        <li class="breadcrumb-item active"><a href="Image-silder-add.php" class="text-decoration-none font-weight-bold">Image-Silder-Add</a></li>

                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <button class="btn btn float-right mr-3" style="background-color: green;"><a href="Image-silder-add.php" class="text-decoration-none font-weight-bold text-white">Image-Silder-Add</a></button>
        </div>
    </div>

    <div class="row p-2">
        <div class="col-md-12">



            <table class="table table-hover">

                <thead class="table table-bordered">
                    <tr>
                        <th style="width: 10px">Id</th>
                        <th>Image Silder</th>
                        <th>Title</th>

                        <th>Description</th>
                        <th>Status</th>


                        <th colspan="2" class="text-center">Action</th>
                    </tr>
                </thead>
                <?php
                foreach ($data as $key => $value) {
                ?>
                    <tbody class="table table-bordered">
                        <tr>
                            <td style="width: 20px;"><?php echo $value['id']; ?></td>
                            <td><img src="./image-silder/<?php echo $value['image']; ?>" height="100px" width="100px" alt=""></td>
                            <td><?php echo $value['Title'];?></td>
                            <td><?php echo $value['Description']; ?></td>
                            
                            <td><?php

                                if ($value['status'] == "1")
                                    echo "Active";
                                else
                                    echo "Inactive";
                                ?>
                            </td>


                            <td class="text-center"><a href="image-silder-update.php?id=<?php echo $value['id']; ?>"><button class="btn btn-success text-white font-weight-bold">Edit</button></a></td>
                            <td class="text-center"><a href="image-silder-delete.php?id=<?php echo $value['id']; ?>"><button class="btn btn-danger text-white font-weight-bold">Delete</button></a></td>
                        </tr>
                    </tbody>

                <?php
                }
                ?>  
            </table>



        </div>

    </div>




</div>


<?php
include "layout/footer.php";
?>