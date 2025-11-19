<?php
include "layout/heaider.php";
include "layout/saidbar.php";
require_once "conn.php";

// Fetch total counts for small boxes
$userCount = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM admin_users"))['cnt'];
$catCount = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM category"))['cnt'];
$subcatCount = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM subcategory"))['cnt'];
$productCount = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM product_update"))['cnt'];

// Monthly data for chart
$currentYear = date('Y');

// Initialize arrays
$usersData = array_fill(0, 12, 0);
$catData = array_fill(0, 12, 0);
$subcatData = array_fill(0, 12, 0);
$productData = array_fill(0, 12, 0);

// Helper function to fetch monthly counts
function getMonthlyData($conn, $table)
{
    global $currentYear;
    $data = array_fill(0, 12, 0);
    $query = "SELECT MONTH(created_at) AS month, COUNT(*) AS cnt 
              FROM $table 
              WHERE YEAR(created_at) = $currentYear
              GROUP BY MONTH(created_at)";
    // print_r($query);
    // exit;         
    $result = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        $data[$row['month'] - 1] = (int)$row['cnt'];
    }
    return $data;
}

$usersData = getMonthlyData($conn, 'admin_users');

$catData = getMonthlyData($conn, 'category');
$subcatData = getMonthlyData($conn, 'subcategory');
$productData = getMonthlyData($conn, 'product_update');


$usersDataJS = json_encode($usersData);
$catDataJS = json_encode($catData);
$subcatDataJS = json_encode($subcatData);
$productDataJS = json_encode($productData);

?>

<div class="content-wrapper">
    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0 text-dark">Dashboard</h1>
        </div>
    </div>

    <!-- Small boxes -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Users -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?= $userCount ?></h3>
                            <p>Users</p>
                        </div>
                        <div class="icon"><i class="ion ion-person"></i></div>
                        <a href="user.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- Categories -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?= $catCount ?></h3>
                            <p>Categories</p>
                        </div>
                        <div class="icon"><i class="ion ion-stats-bars"></i></div>
                        <a href="item-list.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- Products -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?= $productCount ?></h3>
                            <p>Products</p>
                        </div>
                        <div class="icon"><i class="ion ion-bag"></i></div>
                        <a href="product-list.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- Subcategories -->
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3><?= $subcatCount ?></h3>
                            <p>Sub Categories</p>
                        </div>
                        <div class="icon"><i class="ion ion-pie-graph"></i></div>
                        <a href="SubCategoryList.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Chart -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card card-success">
                        <div class="card-header">
                            <h3 class="card-title">Database Counts Chart</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="dashboardChart" style="min-height:250px;"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Line Chart</h3>

                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart">
                        <canvas id="lineChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                    </div>
                </div>

            </div>

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Area Chart</h3>

                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart">
                        <canvas id="areaChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                    </div>
                </div>



            </div>

            <div class="card card-danger">
                <div class="card-header">
                    <h3 class="card-title">Donut Chart</h3>

                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="donutChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                </div>
                <!-- /.card-body -->
            </div>

            <div class="card card-danger">
                <div class="card-header">
                    <h3 class="card-title">Pie Chart</h3>

                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="pieChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                </div>

            </div>

            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Bar Chart</h3>

                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart">
                        <canvas id="barChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                    </div>
                </div>
                <!-- /.card-body -->
            </div>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('dashboardChart').getContext('2d');

    const myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                    label: 'Users',
                    backgroundColor: 'rgba(60,141,188,0.9)',
                    borderColor: 'rgba(60,141,188,0.8)',
                    data: <?= $usersDataJS ?>,
                },
                {
                    label: 'Categories',
                    backgroundColor: 'rgba(210, 214, 222, 1)',
                    borderColor: 'rgba(210, 214, 222, 1)',
                    data: <?= $catDataJS ?>,
                },
                {
                    label: 'Subcategories',
                    backgroundColor: 'rgba(0, 128, 0, 0.7)',
                    borderColor: 'rgba(0, 128, 0, 1)',
                    data: <?= $subcatDataJS ?>,
                },
                {
                    label: 'Products',
                    backgroundColor: 'rgba(255, 193, 7, 0.7)',
                    borderColor: 'rgba(255, 193, 7, 1)',
                    data: <?= $productDataJS ?>,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                title: {
                    display: true,
                    text: 'Monthly Counts for Users, Categories, Subcategories & Products'
                }
            },
            scales: {
                x: {
                    stacked: true
                },
                y: {
                    stacked: true,
                    beginAtZero: true
                }
            }

        }


    });

    const ctx2 = document.getElementById('lineChart').getContext('2d');

    const myChart2 = new Chart(ctx2, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [

                {
                    label: 'Users',
                    backgroundColor: 'rgba(60,141,188,0.9)',
                    borderColor: 'rgba(60,141,188,0.8)',
                    data: <?= $usersDataJS ?>,
                },
                {
                    label: 'Categories',
                    backgroundColor: 'rgba(210, 214, 222, 1)',
                    borderColor: 'rgba(210, 214, 222, 1)',
                    data: <?= $catDataJS ?>,
                },
                {
                    label: 'Subcategories',
                    backgroundColor: 'rgba(0, 128, 0, 0.7)',
                    borderColor: 'rgba(0, 128, 0, 1)',
                    data: <?= $subcatDataJS ?>,
                },
                {
                    label: 'Products',
                    backgroundColor: 'rgba(255, 193, 7, 0.7)',
                    borderColor: 'rgba(255, 193, 7, 1)',
                    data: <?= $productDataJS ?>,
                }

            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                title: {
                    display: true,
                    text: 'Monthly Counts for Users, Categories, Subcategories & Products'
                }
            },
            scales: {
                x: {
                    stacked: true
                },
                y: {
                    stacked: true,
                    beginAtZero: true
                }
            }

        }


    });


    const ctx3 = document.getElementById('areaChart').getContext('2d');


    const gradUsers = ctx3.createLinearGradient(0, 0, 0, 400);
    gradUsers.addColorStop(0, 'rgba(60,141,188,0.7)');
    gradUsers.addColorStop(1, 'rgba(60,141,188,0)');

    const gradCategories = ctx3.createLinearGradient(0, 0, 0, 400);
    gradCategories.addColorStop(0, 'rgba(210,214,222,0.7)');
    gradCategories.addColorStop(1, 'rgba(210,214,222,0)');

    const gradSubcats = ctx3.createLinearGradient(0, 0, 0, 400);
    gradSubcats.addColorStop(0, 'rgba(0,128,0,0.6)');
    gradSubcats.addColorStop(1, 'rgba(0,128,0,0)');

    const gradProducts = ctx3.createLinearGradient(0, 0, 0, 400);
    gradProducts.addColorStop(0, 'rgba(255,193,7,0.6)');
    gradProducts.addColorStop(1, 'rgba(255,193,7,0)');

    const myChart3 = new Chart(ctx3, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [

                {
                    label: 'Users',
                    data: <?= $usersDataJS ?>,
                    borderColor: 'rgba(60,141,188,1)',
                    backgroundColor: gradUsers,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2
                },
                {
                    label: 'Categories',
                    data: <?= $catDataJS ?>,
                    borderColor: 'rgba(210,214,222,1)',
                    backgroundColor: gradCategories,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2
                },
                {
                    label: 'Subcategories',
                    data: <?= $subcatDataJS ?>,
                    borderColor: 'rgba(0,128,0,1)',
                    backgroundColor: gradSubcats,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2
                },
                {
                    label: 'Products',
                    data: <?= $productDataJS ?>,
                    borderColor: 'rgba(255,193,7,1)',
                    backgroundColor: gradProducts,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2
                },


            ]
        },


        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                title: {
                    display: true,
                    text: 'Monthly Counts for Users, Categories, Subcategories & Products'
                }
            },
            scales: {
                x: {
                    stacked: true
                },
                y: {
                    stacked: true,
                    beginAtZero: true
                }
            }
        }

    });



    // ===== Get context =====
    const ctx4 = document.getElementById('donutChart').getContext('2d');

    // ===== Gradient Backgrounds =====
    const gradUsers1 = ctx4.createLinearGradient(0, 0, 0, 400);
    gradUsers.addColorStop(0, 'rgba(60,141,188,0.9)');
    gradUsers.addColorStop(1, 'rgba(60,141,188,0.5)');

    const gradCategories2 = ctx4.createLinearGradient(0, 0, 0, 400);
    gradCategories.addColorStop(0, 'rgba(210,214,222,0.9)');
    gradCategories.addColorStop(1, 'rgba(210,214,222,0.5)');

    const gradSubcats3 = ctx4.createLinearGradient(0, 0, 0, 400);
    gradSubcats.addColorStop(0, 'rgba(0,128,0,0.9)');
    gradSubcats.addColorStop(1, 'rgba(0,128,0,0.5)');

    const gradProducts4 = ctx4.createLinearGradient(0, 0, 0, 400);
    gradProducts.addColorStop(0, 'rgba(255,193,7,0.9)');
    gradProducts.addColorStop(1, 'rgba(255,193,7,0.5)');

    // ===== Prepare Data (sum of each dataset) =====
    const usersTotal = <?= array_sum(json_decode($usersDataJS)) ?>;
    const catTotal = <?= array_sum(json_decode($catDataJS)) ?>;
    const subcatTotal = <?= array_sum(json_decode($subcatDataJS)) ?>;
    const productTotal = <?= array_sum(json_decode($productDataJS)) ?>;

    // ===== Chart Config =====
    const myChart5 = new Chart(ctx4, {
        type: 'doughnut',
        data: {
            labels: ['Users', 'Categories', 'Subcategories', 'Products'],
            datasets: [{
                label: 'Total Counts',
                data: [usersTotal, catTotal, subcatTotal, productTotal],
                backgroundColor: [gradUsers, gradCategories, gradSubcats, gradProducts],
                borderColor: '#fff',
                borderWidth: 2,
                hoverOffset: 20
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#333',
                        font: {
                            size: 13,
                            weight: 'bold'
                        },
                        padding: 20
                    }
                },
                title: {
                    display: true,
                    text: '📊 Overall Distribution: Users, Categories, Subcategories & Products',
                    color: '#111',
                    font: {
                        size: 18,
                        weight: 'bold'
                    },
                    padding: {
                        top: 10,
                        bottom: 20
                    }
                },
                tooltip: {
                    backgroundColor: '#111',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    padding: 12,
                    cornerRadius: 8,
                    usePointStyle: true
                }
            },
            animation: {
                animateRotate: true,
                animateScale: true,
                duration: 1800,
                easing: 'easeOutQuart'
            }
        }
    });


    // ===== Get context =====
    const ctx5 = document.getElementById('pieChart').getContext('2d');

    // ===== Gradient Backgrounds =====
    const gradUsers2 = ctx5.createLinearGradient(0, 0, 0, 400);
    gradUsers1.addColorStop(0, 'rgba(60,141,188,0.9)');
    gradUsers1.addColorStop(1, 'rgba(60,141,188,0.5)');

    const gradCategories3 = ctx5.createLinearGradient(0, 0, 0, 400);
    gradCategories2.addColorStop(0, 'rgba(210,214,222,0.9)');
    gradCategories2.addColorStop(1, 'rgba(210,214,222,0.5)');

    const gradSubcats4 = ctx5.createLinearGradient(0, 0, 0, 400);
    gradSubcats3.addColorStop(0, 'rgba(0,128,0,0.9)');
    gradSubcats3.addColorStop(1, 'rgba(0,128,0,0.5)');

    const gradProducts5 = ctx5.createLinearGradient(0, 0, 0, 400);
    gradProducts4.addColorStop(0, 'rgba(255,193,7,0.9)');
    gradProducts4.addColorStop(1, 'rgba(255,193,7,0.5)');

    // ===== Prepare Data (sum of each dataset) =====
    const usersTotal2 = <?= array_sum(json_decode($usersDataJS)) ?>;
    const catTotal1 = <?= array_sum(json_decode($catDataJS)) ?>;
    const subcatTotal4 = <?= array_sum(json_decode($subcatDataJS)) ?>;
    const productTotal5 = <?= array_sum(json_decode($productDataJS)) ?>;

    // ===== Chart Config =====
    const myChart4 = new Chart(ctx5, {
        type: 'pie',
        data: {
            labels: ['Users', 'Categories', 'Subcategories', 'Products'],
            datasets: [{
                label: 'Total Counts',
                data: [usersTotal2, catTotal1, subcatTotal4, productTotal5],
                backgroundColor: [gradUsers1, gradCategories2, gradSubcats3, gradProducts4],
                borderColor: '#fff',
                borderWidth: 2,
                hoverOffset: 20
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#333',
                        font: {
                            size: 13,
                            weight: 'bold'
                        },
                        padding: 20
                    }
                },
                title: {
                    display: true,
                    text: '📊 Overall Distribution: Users, Categories, Subcategories & Products',
                    color: '#111',
                    font: {
                        size: 18,
                        weight: 'bold'
                    },
                    padding: {
                        top: 10,
                        bottom: 20
                    }
                },
                tooltip: {
                    backgroundColor: '#111',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    padding: 12,
                    cornerRadius: 8,
                    usePointStyle: true
                }
            },
            animation: {
                animateRotate: true,
                animateScale: true,
                duration: 1800,
                easing: 'easeOutQuart'
            }
        }
    });


    const ctx6 = document.getElementById('barChart').getContext('2d');

    const myChart6 = new Chart(ctx6, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                    label: 'Users',
                    backgroundColor: 'rgba(60,141,188,0.9)',
                    borderColor: 'rgba(60,141,188,0.8)',
                    fill: true,
                    tension: 0.4,
                    data: <?= $usersDataJS ?>,
                },
                {
                    label: 'Categories',
                    backgroundColor: 'rgba(210, 214, 222, 1)',
                    borderColor: 'rgba(210, 214, 222, 1)',
                    fill: true,
                    tension: 0.4,
                    data: <?= $catDataJS ?>,
                },
                {
                    label: 'Subcategories',
                    backgroundColor: 'rgba(0, 128, 0, 0.7)',
                    borderColor: 'rgba(0, 128, 0, 1)',
                    fill: true,
                    tension: 0.4,
                    data: <?= $subcatDataJS ?>,
                },
                {
                    label: 'Products',
                    backgroundColor: 'rgba(255, 193, 7, 0.7)',
                    borderColor: 'rgba(255, 193, 7, 1)',
                    fill: true,
                    tension: 0.4,
                    data: <?= $productDataJS ?>,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                title: {
                    display: true,
                    text: 'Monthly Counts for Users, Categories, Subcategories & Products'
                }
            },
            scales: {
                x: {
                     beginAtZero: true
                },
                y: {
                   beginAtZero: true
                }
            }

        }


    });
</script>

<?php include "layout/footer.php"; ?>