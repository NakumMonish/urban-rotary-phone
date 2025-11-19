<!-- aa code multiple  insert no chhe no chhe -->
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $uploaded_files = [];

    foreach ($_FILES['file']['name'] as $i => $file_name) {


        $file_tmp = $_FILES['file']['tmp_name'][$i];

        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
            $file_name = time() . "_" . rand(1000, 9999) . "." . $file_ext; // unique name
            // $path = "product/" . $file_name;
            if (move_uploaded_file($file_tmp, "product/" . $file_name)) {
                $uploaded_files[] = $file_name; // only file name save
            }
        }
    }
    $images_str = implode(",", $uploaded_files);

    $id = $_POST['id'] ?? "";
    $ProductName = $_POST['ProductName'] ?? '';
    $ProductPrice = $_POST['ProductPrice'] ?? '';
    $ProductDescription = $_POST['ProductDescription'] ?? '';
    $SubCategoryid = $_POST['producttype'] ?? '';
    $category_id = $_POST['category_id'] ?? '';



    $sql = "INSERT INTO `product`(`file`, `ProductName`, `ProductPrice`, `ProductDescription`)
        VALUES ('$images_str','$ProductName','$ProductPrice ','$ProductDescription')";

    // print_r($sql);
    // exit;
    if (mysqli_query($conn, $sql)) {

        echo "register sucessfully";
        echo "<script>location.href='product list.php';</script>";
    } else {
        echo " Error:";
    }
}
?>

<div class="form-group">
    <input type="file" placeholder="choose your image" name="file[]" class="image1" multiple>
</div>
     $(".image1").on("change", function(e) {


            let image = $(".image23").empty();

            for (let file of e.target.files) {
                let image2 = URL.createObjectURL(file);

                let m = $(`
                
                <div style="display:inline-block;position:relative;margin:5px;">
                
                         <img src="${image2}" height="100" width="100" style="border:1px solid black;">
                
                          <span class="remove btn btn-danger" 
                                 style="position:absolute;top:0;right:0;cursor:pointer;
                                ">✖</span>

                </div>
                
                `);


                image.append(m);
            }





        });

        $(document).on("click", ".remove", function() {

            $(this).parent().remove();


        });


        <!-- aa code multiple image update no chhe -->

        <?php
require_once "conn.php";

$id = $_GET['id'] ?? null;
$product = [];
$images = [];


$uploadDir = __DIR__ . "/product/";
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);


if ($id) {
    $sql = "SELECT * FROM product WHERE id='$id'";
    $res = mysqli_query($conn, $sql);
    $product = mysqli_fetch_assoc($res) ?? [];
    if (!empty($product['file'])) {
        $images = explode(',', $product['file']);
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = mysqli_real_escape_string($conn, $_POST['ProductName']);
    $price = mysqli_real_escape_string($conn, $_POST['ProductPrice']);
    $desc  = mysqli_real_escape_string($conn, $_POST['ProductDescription']);
    $deleted = $_POST['deleted_images'] ?? [];


    $oldImages = [];
    if ($id) {
        $res = mysqli_query($conn, "SELECT file FROM product WHERE id='$id'");
        $row = mysqli_fetch_assoc($res);
        $oldImages = !empty($row['file']) ? explode(',', $row['file']) : [];
    }

    foreach ($deleted as $delImg) {
        $path = $uploadDir . $delImg;
        if (file_exists($path)) {
            unlink($path);
        }
        $oldImages = array_diff($oldImages, [$delImg]);
    }


    $uploadedFiles = [];
    if (!empty($_FILES['file']['name'][0])) {
        foreach ($_FILES['file']['name'] as $i => $fileName) {
            if (!$fileName) continue;
            $tmpName = $_FILES['file']['tmp_name'][$i];
            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) continue;

            $newName = time() . "_" . rand(1000, 9999) . "." . $ext;
            $dest = $uploadDir . $newName;

            if (move_uploaded_file($tmpName, $dest)) {
                $uploadedFiles[] = $newName;
            }
        }
    }


    $finalImages = array_merge($oldImages, $uploadedFiles);
    $imagesStr = implode(',', $finalImages);

    if ($id) {

        $sql = "UPDATE product 
                   SET ProductName='$name',
                       ProductPrice='$price',
                       ProductDescription='$desc',
                       file='$imagesStr'
                 WHERE id='$id'";
    } else {

        $sql = "INSERT INTO product (file, ProductName, ProductPrice, ProductDescription) 
                VALUES ('$imagesStr','$name','$price','$desc')";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('✅ Product saved successfully');location.href='product list.php';</script>";
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

       <div class="image23">
                                    <?php foreach ($images as $img): ?>
                                        <div style="display:inline-block;position:relative;margin:5px;">
                                            <img src="product/<?= $img ?>" width="100" height="100" style="border:1px solid black;">

                                            <span class="remove-old btn btn-danger image1" data-img="<?= $img ?>"
                                                style="position:absolute;top:0;right:0;cursor:pointer;
                             ">✖</span>

                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <script>
    $(function() {
        $(".image2").on("change", function(e) {
            let imageBox = $(".image23");
            for (let file of e.target.files) {
                let url = URL.createObjectURL(file);
                let block = $(`
                <div style="display:inline-block;position:relative;margin:5px;">
                    <img src="${url}" width="100" height="100" style="border:1px solid black;">
                    <span class="remove" style="position:absolute;top:0;right:0;cursor:pointer;
                          background:red;color:#fff;border-radius:50%;padding:2px 5px;font-size:12px;">✖</span>
                </div>
            `);
                imageBox.append(block);
            }
        });

        // remove newly added preview
        $(document).on("click", ".remove", function() {
            $(this).parent().remove();
        });

        // remove old image (mark for delete)
        $(document).on("click", ".remove-old", function() {
            let img = $(this).data('img');
            $("<input>").attr({
                type: "hidden",
                name: "deleted_images[]",
                value: img
            }).appendTo("#myform");
            $(this).parent().remove();
        });
    });
</script>
