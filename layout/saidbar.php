<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "conn.php";

$currentPage = strtolower(basename($_SERVER['PHP_SELF']));

function isActive($name)
{
    global $currentPage;
    return (strpos($currentPage, strtolower($name)) !== false) ? 'active' : '';
}

$userRoleId = $_SESSION['roleid'] ?? null;
$userRole = strtolower($_SESSION['roles'] ?? '');

$allowedMenus = [];

if ($userRoleId) {
    $sql = "SELECT Manu FROM roles WHERE id = '$userRoleId'";
    $res = mysqli_query($conn, $sql);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $allowedMenus = explode(",", $row['Manu']);
        $allowedMenus = array_map('trim', $allowedMenus);
    }
}

$menuQuery = "SELECT Manu FROM roles ORDER BY id ASC";
$menuResult = mysqli_query($conn, $menuQuery);

?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="deshborad.php" class="brand-link">
        <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo"
            class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">AdminLTE 3</span>
    </a>

    <div class="sidebar">

        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="Userimage/<?php echo htmlspecialchars($image_name ?? 'default.png'); ?>"
                    class="img-circle" style="height:50px;width:50px;" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">
                    <?php echo htmlspecialchars($username ?? 'Guest'); ?>
                </a>
            </div>
        </div>


        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" role="menu" data-accordion="false">

                <?php if (in_array("Dashboard", $allowedMenus)): ?>
                    <li class="nav-item">
                        <a href="deshborad.php" class="nav-link <?= isActive('deshborad.php') ?>">
                            <i class="fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array("User", $allowedMenus)): ?>
                    <li class="nav-item">
                        <a href="user.php" class="nav-link <?= isActive('user') ?>">
                            <i class="ri-user-fill"></i>
                            <p>User</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array("CozaStoreHome-Slider", $allowedMenus)): ?>
                    <li class="nav-item">
                        <a href="CozaStore-list.php" class="nav-link <?= isActive('cozastore') ?>">
                            <i class="ri-image-fill"></i>
                            <p>CozaStoreHome-Slider</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array("Banner", $allowedMenus)): ?>
                    <li class="nav-item">
                        <a href="Banner-list.php" class="nav-link <?= isActive('banner') ?>">
                            <i class="ri-image-2-fill"></i>
                            <p>Banner</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array("Category", $allowedMenus)): ?>
                    <li class="nav-item">
                        <a href="Item-list.php" class="nav-link <?= isActive('item') ?>">
                            <i class="ri-menu-line"></i>
                            <p>Category</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array("SubCategory", $allowedMenus)): ?>
                    <li class="nav-item">
                        <a href="SubCategoryList.php" class="nav-link <?= isActive('subcategory') ?>">
                            <i class="ri-search-line"></i>
                            <p>SubCategory</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array("Product", $allowedMenus)): ?>
                    <li class="nav-item">
                        <a href="Product-list.php" class="nav-link <?= isActive('product') ?>">
                            <i class="ri-product-hunt-fill"></i>
                            <p>Product</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array("Block", $allowedMenus)): ?>
                    <li class="nav-item">
                        <a href="Block-list.php" class="nav-link <?= isActive('block') ?>">
                            <i class="ri-code-block"></i>
                            <p>Block</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array("Winter", $allowedMenus)): ?>
                    <li class="nav-item">
                        <a href="Winter-list.php" class="nav-link <?= isActive('winter') ?>">
                            <i class="ri-snowy-line"></i>
                            <p>Winter</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array("Holidays", $allowedMenus)): ?>
                    <li class="nav-item">
                        <a href="Holidays-list.php" class="nav-link <?= isActive('holidays') ?>">
                            <i class="ri-calendar-event-fill"></i>
                            <p>Holidays</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array("Fashion", $allowedMenus)): ?>
                    <li class="nav-item">
                        <a href="Fashion-list.php" class="nav-link <?= isActive('fashion') ?>">
                            <i class="ri-t-shirt-2-fill"></i>
                            <p>Fashion</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array("Our Story", $allowedMenus)): ?>
                    <li class="nav-item">
                        <a href="OurStory-list.php" class="nav-link <?= isActive('ourstory') ?>">
                            <i class="ri-book-open-fill"></i>
                            <p>Our Story</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array("Our Mission", $allowedMenus)): ?>
                    <li class="nav-item">
                        <a href="OurMission-list.php" class="nav-link <?= isActive('ourmission') ?>">
                            <i class="ri-flag-fill"></i>
                            <p>Our Mission</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array("Sales Information", $allowedMenus)): ?>
                    <li class="nav-item">
                        <a href="salesinformation-list.php" class="nav-link <?= isActive('salesinformation') ?>">
                            <i class="ri-information-fill"></i>
                            <p>Sales Information</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array("Role", $allowedMenus)): ?>
                    <li class="nav-item">
                        <a href="Roles-list.php" class="nav-link <?= isActive('roles') ?>">
                            <i class="ri-shield-user-fill"></i>
                            <p>Role</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array("userroles", $allowedMenus)): ?>
                    <li class="nav-item">
                        <a href="User-Roles.php" class="nav-link <?= isActive('User-Roles') ?>">
                            <i class="ri-shield-user-fill"></i>
                            <p>User-Roles</p>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</aside>

<style>
    .nav-link.active {
        background-color: red !important;
        color: white !important;
    }
</style>