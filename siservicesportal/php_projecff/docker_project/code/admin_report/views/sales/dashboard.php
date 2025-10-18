<?php include 'dbconfig/config.php';
session_start();
$db = new sqloperation();
$conn = $db->connect();
$suc_income = $db->getdata_income($conn,'tbl_suc'); 
$suc_cus = $db->getdata_cus($conn,'tbl_suc'); 
$tsd_income = $db->getdata_income($conn,'tbl_tsd'); 
$tsd_cus = $db->getdata_cus($conn,'tbl_tsd'); 
$suc_last = $db->getdata_last($conn,'tbl_tsd'); 
$quarter = $db->getdata_quarter($conn,'tbl_tsd');
$sales = $db->getdata_sales($conn,'tbl_tsd'); 
$promotion = $db->getdata_promotion($conn,'tbl_tsd');   
$service = $db->getdata_service($conn,'tbl_tsd');   
$sp_type = $db->getdata_type_SP($conn,'tbl_tsd');   
$sp_name = $db->getdata_name_SP($conn,'tbl_tsd');   
$suc_avg = $db->getdata_avg($conn,'tbl_tsd'); 
$suc_max = $db->getdata_minmax_branch($conn,'tbl_suc','DESC'); 
$suc_min = $db->getdata_minmax_branch($conn,'tbl_suc','ASC'); 
$suc_allB = $db->getdatasum_test($conn,'tbl_suc'); 
$suc_cal_target = $db->getdatasum_compare_target($conn,'tbl_suc','2021'); 
$suc_cal_sort_D = $db->getdatasum_compare_sort($conn,'tbl_suc','DESC'); 
$suc_cal_sort_A = $db->getdatasum_compare_sort($conn,'tbl_suc','ASC'); 
?>
<!doctype html>
<html lang="en">
 
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/libs/css/style.css">
    <link rel="stylesheet" href="assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" href="assets/vendor/charts/chartist-bundle/chartist.css">
    <link rel="stylesheet" href="assets/vendor/charts/morris-bundle/morris.css">
    <link rel="stylesheet" href="assets/vendor/fonts/material-design-iconic-font/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendor/charts/c3charts/c3.css">
    <link rel="stylesheet" href="assets/vendor/fonts/flag-icon-css/flag-icon.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@500&display=swap" rel="stylesheet">
    <title>::SPR::</title>
    <style>
body {
    font-family: 'Prompt', sans-serif;
}
h5 {
    font-family: 'Prompt', sans-serif;
}
.table thead th, .table th{
    font-family: 'Prompt', sans-serif;
}

</style>
</head>

<body>
    <!-- ============================================================== -->
    <!-- main wrapper -->
    <!-- ============================================================== -->
    <div class="dashboard-main-wrapper">
        <!-- ============================================================== -->
        <!-- navbar -->
        <!-- ============================================================== -->
        <div class="dashboard-header">
            <nav class="navbar navbar-expand-lg bg-white fixed-top">
                <a class="navbar-brand" href="index.html">SPR</a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse " id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-right-top">
                        <li class="nav-item">
                            <div id="custom-search" class="top-search-bar">
                                <input class="form-control" type="text" placeholder="Search..">
                            </div>
                        </li>
                        <li class="nav-item dropdown nav-user">
                            <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img src="assets/images/avatar-1.jpg" alt="" class="user-avatar-md rounded-circle"> <?= $_SESSION['emp_name']?></a>
                            <div class="dropdown-menu dropdown-menu-right nav-user-dropdown" aria-labelledby="navbarDropdownMenuLink2">
                                <div class="nav-user-info">
                                    <h5 class="mb-0 text-white nav-user-name"><?=$_SESSION['emp_name']?></h5>
                                    <span class="status"></span><span class="ml-2">Available</span>
                                </div>
                                <a class="dropdown-item" href="#"><i class="fas fa-power-off mr-2"></i>Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
        <!-- ============================================================== -->
        <!-- end navbar -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- left sidebar -->
        <!-- ============================================================== -->
        <div class="nav-left-sidebar sidebar-dark">
            <div class="menu-list">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <a class="d-xl-none d-lg-none" href="#">Dashboard</a>
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav flex-column">
                            <li class="nav-divider">
                                Menu
                            </li>
                            <li class="nav-item ">
                                <a class="nav-link active" href="#" data-toggle="collapse" aria-expanded="false" data-target="#submenu-1" aria-controls="submenu-1"><i class="fa fa-fw fa-user-circle"></i>Dashboard <span class="badge badge-success">6</span></a>
                                <div id="submenu-1" class="collapse submenu" style="">
                                    <ul class="nav flex-column">
                                        <li class="nav-item">
                                            <a class="nav-link" href="#" data-toggle="collapse" aria-expanded="false" data-target="#submenu-1-2" aria-controls="submenu-1-2">SUC</a>
                                            <div id="submenu-1-2" class="collapse submenu" style="">
                                                <ul class="nav flex-column">
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="data-pos/annual/tbl_suc/">ยอดขายแบบรวม</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="data-pos/small/tbl_site_suc/">ยอดขายแบบย่อย</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="data-pos/customer/tbl_history_suc/">ยอดผู้ใช้บริการ</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#" data-toggle="collapse" aria-expanded="false" data-target="#submenu-1-3" aria-controls="submenu-1-3">TSD</a>
                                            <div id="submenu-1-3" class="collapse submenu" style="">
                                                <ul class="nav flex-column">
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="data-pos/annual/tbl_tsd/">ยอดขายแบบรวม</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="data-pos-small/small/tbl_site_tsd/">ยอดขายแบบย่อย</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="data-pos-cus.php/customer/tbl_history_tsd/">ยอดผู้ใช้บริการ</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-divider">
                                OTHER
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- end left sidebar -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- wrapper  -->
        <!-- ============================================================== -->
        <div class="dashboard-wrapper">
            <div class="dashboard-ecommerce">
                <div class="container-fluid dashboard-content ">
                    <!-- ============================================================== -->
                    <!-- pageheader  -->
                    <!-- ============================================================== -->
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="page-header">
                                <h2 class="pageheader-title">sales performance report</h2>
                                <p class="pageheader-text">Nulla euismod urna eros, sit amet scelerisque torton lectus vel mauris facilisis faucibus at enim quis massa lobortis rutrum.</p>
                                <div class="page-breadcrumb">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">Dashboard</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">sales performance report</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->
                    <!-- end pageheader  -->
                    <!-- ============================================================== -->
                    <div class="ecommerce-widget">

                        <div class="row">
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="text-muted">SALES AMOUNT</h5>
                                        <div class="metric-value d-inline-block">
                                            <h3 class="mb-1"><?=number_format($suc_income["income"]).' THB'?></h3>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-success font-weight-bold">
                                            <span><i class="fa fa-fw fa-arrow-up"></i></span><span>5.86%</span>
                                        </div>
                                    </div>
                                    <!-- <div id="sparkline-revenue"></div> -->
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="text-muted">REMAINING AMOUNT</h5>
                                        <div class="metric-value d-inline-block">
                                            <h3 class="mb-1"><?=number_format($suc_avg["avg"]).' THB'?></h3>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-success font-weight-bold">
                                            <span><i class="fa fa-fw fa-arrow-up"></i></span><span>-5.86%</span>
                                        </div>
                                    </div>
                                    <!-- <div id="sparkline-revenue2"></div> -->
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="text-muted">AVG. SALES PER BRANCH</h5>
                                        <div class="metric-value d-inline-block">
                                            <h3 class="mb-1"><?=number_format($suc_avg["avg"]).' THB'?></h3>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-primary font-weight-bold">
                                            <span>N/A</span>
                                        </div>
                                    </div>
                                    <!-- <div id="sparkline-revenue3"></div> -->
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="text-muted">DEC: MAX</h5>
                                        <div class="metric-value d-inline-block">
                                            <h3 class="mb-1"><?=number_format($suc_max["sum"]).' THB'?></h3>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-secondary font-weight-bold">
                                            <span>Branch: <?=$suc_max["Branch"]?></span>
                                        </div>
                                    </div>
                                    <!-- <div id="sparkline-revenue4"></div> -->
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="text-muted">DEC: MIN</h5>
                                        <div class="metric-value d-inline-block">
                                            <h3 class="mb-1"><?=number_format($suc_min["sum"]).' THB'?><</h3>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-secondary font-weight-bold">
                                            <span>Branch: <?=$suc_min["Branch"]?></span>
                                        </div>
                                    </div>
                                    <!-- <div id="sparkline-revenue4"></div> -->
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <!-- ============================================================== -->
                            

                            <!-- ============================================================== -->

                                          <!-- recent orders  -->
                            <!-- ============================================================== -->

                            <div class="col-xl-12 col-lg-6 col-md-6 col-sm-12 col-12">
                            <div class="card">
                                <h5 class="card-header">Sales amount by month</h5>
                                <div class="card-body">
                                    <div id="morris_bar"></div>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12 col-12">
                            <div class="card">
                                <h5 class="card-header">Gauge#1</h5>
                                <div class="card-body">
                                    <canvas id="gauge1"></canvas>
                                </div>
                            </div>
                        </div> -->
                            <!-- <div class="col-xl-9 col-lg-12 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <h5 class="card-header">ยอดการซื้อบริการล่าสุด</h5>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead class="bg-light">
                                                    <tr class="border-0">
                                                        <th class="border-0 custom-font">วันที่</th>
                                                        <th class="border-0">ชื่อ-นามสกุล ลูกค้า</th>
                                                        <th class="border-0">ชื่อบริการ</th>
                                                        <th class="border-0">สาขา</th>
                                                        <th class="border-0">สถานะ</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php while($row = $suc_last->fetch(PDO::FETCH_ASSOC)) {?>
                                                    <tr>
                                                        <td><?=$row['Date']?></td>
                                                        <td><?=$row['CustomerName']?></td>
                                                        <td><?=$row['ServiceName']?></td>
                                                        <td><?=$row['Branch']?></td>
                                                        <td><span class="badge-dot badge-success mr-1"></span><?=$row['Status']?></td>
                                                    </tr>
                                                    <?php } ?>
                                                    <tr>
                                                        <td colspan="9"><a href="#" class="btn btn-outline-light float-right">ดูรายละเอียด</a></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <!-- ============================================================== -->
                            <!-- end recent orders  -->

    
                            <!-- ============================================================== -->
                            <!-- ============================================================== -->
                            <!-- customer acquistion  -->
                            <!-- ============================================================== -->
                            <!-- <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <h5 class="card-header">ที่มาของลูกค้า</h5>
                                    <div class="card-body">
                                        <div class="ct-chart ct-golden-section" style="height: 354px;"></div>
                                        <div class="text-center">
                                            <span class="legend-item mr-2">
                                                    <span class="fa-xs text-primary mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text">Returning</span>
                                            </span>
                                            <span class="legend-item mr-2">

                                                    <span class="fa-xs text-secondary mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text">First Time</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <!-- ============================================================== -->
                            <!-- end customer acquistion  -->
                            <!-- ============================================================== -->
                        </div>
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="card">
                                <h5 class="card-header">Total sales by branch</h5>
                                <div class="card-body">
                                    <div class="ct-chart-multilines ct-golden-section"></div>
                                   <span class="legend-item mr-3">
                                                    <span class="fa-xs text-primary mr-1 legend-tile"><i class="fa fa-fw fa-square-full "></i></span><span class="legend-text">Actual</span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-secondary mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text">target</span>
                                            </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                        <div class="card">
                            <h5 class="card-header">Top 3 branch in December 2021 </h5>
                            <div class="card-body">
                                <div class="ct-chart-horizontal ct-golden-section"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                        <div class="card">
                            <h5 class="card-header">Bottom 3 branch in December 2021 </h5>
                            <div class="card-body">
                                <div class="ct-chart-horizontal-ASC ct-golden-section"></div>
                            </div>
                        </div>
                    </div>
                            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <!-- <div class="float-right">
                                                <select class="custom-select">
                                                    <option selected>Today</option>
                                                    <option value="1">Weekly</option>
                                                    <option value="2">Monthly</option>
                                                    <option value="3">Yearly</option>
                                                </select>
                                            </div> -->
                                        <h5 class="mb-0"> ยอดขายสูงสุดประจำสาขา (แต่ละไตรมาส)</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="ct-chart-sales-Q ct-golden-section"></div>
                                        <div class="text-center m-t-40">
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-primary mr-1 legend-tile"><span class="legend-text">Q1</span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                    <span class="fa-xs text-primary mr-1 legend-tile"><i class="fa fa-fw fa-square-full "></i></span><span class="legend-text">BN</span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-secondary mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text">HY</span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-info mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text">KR</span>
                                            </span>

                                            <span class="legend-item mr-3">
                                                    <span class="fa-xs text-primary mr-1 legend-tile"><span class="legend-text">Q2</span>
                                                    
                                            </span>
                                            <span class="fa-xs text-primary mr-1 legend-tile"><i class="fa fa-fw fa-square-full "></i></span><span class="legend-text">CL</span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-secondary mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text">CM</span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-info mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text">CK</span>
                                            </span>
                                        </div>
                                        <div class="text-center m-t-40">
                                        <span class="legend-item mr-3">
                                                    <span class="fa-xs text-primary mr-1 legend-tile"><span class="legend-text">Q3</span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                    <span class="fa-xs text-primary mr-1 legend-tile"><i class="fa fa-fw fa-square-full "></i></span><span class="legend-text">BP</span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-secondary mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text">BN</span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-info mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text">CK</span>
                                            </span>
                                            
                                            <span class="legend-item mr-3">
                                                    <span class="fa-xs text-primary mr-1 legend-tile"><span class="legend-text">Q4</span>
                                            </span>
                                            <span class="fa-xs text-primary mr-1 legend-tile"><i class="fa fa-fw fa-square-full "></i></span><span class="legend-text">FR</span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-secondary mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text">CJ</span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-info mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text">PK</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- ============================================================== -->
                            <!-- end product sales  -->
                            <!-- ============================================================== -->
                            <div class="col-xl-6 col-lg-12 col-md-6 col-sm-12 col-12">
                                <!-- ============================================================== -->
                                <!-- top perfomimg  -->
                                <!-- ============================================================== -->
                                <div class="card">
                                    <h5 class="card-header">อันดับบริการยอดนิยม</h5>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table no-wrap p-table">
                                                <thead class="bg-light">
                                                    <tr class="border-0">
                                                        <th class="border-0">บริการ</th>
                                                        <th class="border-0">จำนวน</th>
                                                        <th class="border-0">รายได้</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php while($row = $sales->fetch(PDO::FETCH_ASSOC)) {?>
                                                    <tr>
                                                        <td><?=$row["ServiceName"]?></td>
                                                        <td><?=$row["num_sale"]?></td>
                                                        <td><?=number_format($row["income"]);?></td>
                                                    </tr>
                                                   <?php } ?>
                                                    <tr>
                                                        <td colspan="3">
                                                            <a href="#" class="btn btn-outline-light float-right">Details</a>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!-- ============================================================== -->
                                <!-- end top perfomimg  -->
                                <!-- ============================================================== -->
                            </div>
                        </div>

                        <div class="row">
                            <!-- ============================================================== -->
                            <!-- sales  -->
                            <!-- ============================================================== -->
                            <!-- <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <div class="card border-3 border-top border-top-primary">
                                    <div class="card-body">
                                        <h5 class="text-muted">Sales</h5>
                                        <div class="metric-value d-inline-block">
                                            <h1 class="mb-1">$12099</h1>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-success font-weight-bold">
                                            <span class="icon-circle-small icon-box-xs text-success bg-success-light"><i class="fa fa-fw fa-arrow-up"></i></span><span class="ml-1">5.86%</span>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <!-- ============================================================== -->
                            <!-- end sales  -->
                            <!-- ============================================================== -->
                            <!-- ============================================================== -->
                            <!-- new customer  -->
                            <!-- ============================================================== -->
                            <!-- <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <div class="card border-3 border-top border-top-primary">
                                    <div class="card-body">
                                        <h5 class="text-muted">New Customer</h5>
                                        <div class="metric-value d-inline-block">
                                            <h1 class="mb-1">1245</h1>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-success font-weight-bold">
                                            <span class="icon-circle-small icon-box-xs text-success bg-success-light"><i class="fa fa-fw fa-arrow-up"></i></span><span class="ml-1">10%</span>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <!-- ============================================================== -->
                            <!-- end new customer  -->
                            <!-- ============================================================== -->
                            <!-- ============================================================== -->
                            <!-- visitor  -->
                            <!-- ============================================================== -->
                            <!-- <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <div class="card border-3 border-top border-top-primary">
                                    <div class="card-body">
                                        <h5 class="text-muted">Visitor</h5>
                                        <div class="metric-value d-inline-block">
                                            <h1 class="mb-1">13000</h1>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-success font-weight-bold">
                                            <span class="icon-circle-small icon-box-xs text-success bg-success-light"><i class="fa fa-fw fa-arrow-up"></i></span><span class="ml-1">5%</span>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <!-- ============================================================== -->
                            <!-- end visitor  -->
                            <!-- ============================================================== -->
                            <!-- ============================================================== -->
                            <!-- total orders  -->
                            <!-- ============================================================== -->
                            <!-- <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                                <div class="card border-3 border-top border-top-primary">
                                    <div class="card-body">
                                        <h5 class="text-muted">Total Orders</h5>
                                        <div class="metric-value d-inline-block">
                                            <h1 class="mb-1">1340</h1>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-danger font-weight-bold">
                                            <span class="icon-circle-small icon-box-xs text-danger bg-danger-light bg-danger-light "><i class="fa fa-fw fa-arrow-down"></i></span><span class="ml-1">4%</span>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <!-- ============================================================== -->
                            <!-- end total orders  -->
                            <!-- ============================================================== -->
                        </div>
                        <div class="row">
                            <!-- ============================================================== -->
                            <!-- total revenue  -->
                            <!-- ============================================================== -->
  
                            
                            <!-- ============================================================== -->
                            <!-- ============================================================== -->
                            <!-- category revenue  -->
                            <!-- ============================================================== -->
                            <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
                                <div class="card">
                                    <h5 class="card-header">โปรโมชั่นยอดนิยม</h5>
                                    <div class="card-body">
                                        <div id="c3chart_promotion" style="height: 420px;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
                                <div class="card">
                                    <h5 class="card-header">บริการยอดนิยม</h5>
                                    <div class="card-body">
                                        <div id="c3chart_servicename" style="height: 420px;"></div>
                                    </div>
                                </div>
                            </div>
                            <!-- ============================================================== -->
                            <!-- end category revenue  -->
                            <!-- ============================================================== -->

                            <div class="col-xl-7 col-lg-7 col-md-12 col-sm-12 col-12">
                                <div class="card">
                                    <h5 class="card-header">รายได้ในแต่ละปี</h5>
                                    <div class="card-body">
                                        <div id="morris_totalrevenue"></div>
                                    </div>
                                    <div class="card-footer">
                                        <p class="display-7 font-weight-bold"><span class="text-primary d-inline-block">195 M</span><span class="text-success float-right">+100%</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <div class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                             Copyright © 2022 CSRM. All rights reserved
                        </div>
                        <!-- <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                            <div class="text-md-right footer-links d-none d-sm-block">
                                <a href="javascript: void(0);">About</a>
                                <a href="javascript: void(0);">Support</a>
                                <a href="javascript: void(0);">Contact Us</a>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- end footer -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- end wrapper  -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- end main wrapper  -->
    <!-- ============================================================== -->
    <!-- Optional JavaScript -->
    <!-- jquery 3.3.1 -->
    <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <!-- bootstap bundle js -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <!-- slimscroll js -->
    <script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script>
    <!-- main js -->
    <script src="assets/libs/js/main-js.js"></script>
    <!-- chart chartist js -->
    <script src="assets/vendor/charts/chartist-bundle/chartist.min.js"></script>
    <!-- sparkline js -->
    <script src="assets/vendor/charts/sparkline/jquery.sparkline.js"></script>
    <!-- morris js -->
    <script src="assets/vendor/charts/morris-bundle/raphael.min.js"></script>
    <script src="assets/vendor/charts/morris-bundle/morris.js"></script>
    <!-- chart c3 js -->
    <script src="assets/vendor/charts/c3charts/c3.min.js"></script>
    <script src="assets/vendor/charts/c3charts/d3-5.4.0.min.js"></script>
    <script src="assets/vendor/charts/c3charts/C3chartjs.js"></script>
    <script src="assets/libs/js/dashboard-ecommerce.js"></script>

    <script src="assets/vendor/charts/morris-bundle/raphael.min.js"></script>
    <script src="assets/vendor/charts/morris-bundle/morris.js"></script>
    <script src="assets/vendor/charts/morris-bundle/Morrisjs.js"></script>

    <!-- <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script> -->
    <script src="assets/vendor/gauge/gauge.min.js"></script>
    <script src="assets/vendor/gauge/gauge.js"></script>
    <script src="assets/libs/js/main-js.js"></script>

    <!-- <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script> -->
    <!-- <script src="../assets/vendor/charts/chartist-bundle/chartist.min.js"></script> -->
    <script src="assets/vendor/charts/chartist-bundle/Chartistjs.js"></script>
    <!-- <script src="../assets/libs/js/main-js.js"></script> -->

<script>
   //ct-chart-service
    $(function() {
        "use strict";
 
        new Chartist.Bar('.ct-chart-sales-Q', {
            labels: ['Q1', 'Q2', 'Q3', 'Q4'],
            series: [
                [<?=floor($quarter[0])?>, <?=floor($quarter[3])?>, <?=floor($quarter[6])?>, <?=floor($quarter[9])?>],
                [<?=floor($quarter[1])?>, <?=floor($quarter[4])?>, <?=floor($quarter[7])?>, <?=floor($quarter[10])?>],
                [<?=floor($quarter[2])?>, <?=floor($quarter[5])?>, <?=floor($quarter[8])?>, <?=floor($quarter[11])?>]
            ]
        }, {
            stackBars: true,
            axisY: {
                labelInterpolationFnc: function(value) {
                    return (value / 1000) + 'k';
                }
            }
        }).on('draw', function(data) {
            if (data.type === 'bar') {
                data.element.attr({
                    style: 'stroke-width: 40px'
                });
            }
        });
    });

    var chart = c3.generate({
        bindto: "#c3chart_servicename",
        data: {
            columns: [
                ['<?=$sp_name[0]?>', <?=$sp_name[1]?>],
                ['<?=$sp_name[2]?>', <?=$sp_name[3]?>],
                ['<?=$sp_name[4]?>', <?=$sp_name[5]?>],
                ['<?=$sp_name[6]?>', <?=$sp_name[7]?>],
                ['<?=$sp_name[8]?>', <?=$sp_name[9]?>],
                ['<?=$sp_name[10]?>', <?=$sp_name[11]?>],
                ['<?=$sp_name[12]?>', <?=$sp_name[13]?>],
                ['<?=$sp_name[14]?>', <?=$sp_name[15]?>],
                ['<?=$sp_name[16]?>', <?=$sp_name[17]?>],
                ['<?=$sp_name[18]?>', <?=$sp_name[19]?>],
            ],
            type: 'donut',

            onclick: function(d, i) { console.log("onclick", d, i); },
            onmouseover: function(d, i) { console.log("onmouseover", d, i); },
            onmouseout: function(d, i) { console.log("onmouseout", d, i); },

            colors: {
                Men: '#5969ff',
                Women: '#ff407b',
                Accessories: '#25d5f2',
                Children: '#ffc750',
                Apperal: '#2ec551',



            }
        },
        donut: {
            label: {
                show: true
            }
        },



    });
    var chart = c3.generate({
        bindto: "#c3chart_promotion",
        data: {
            columns: [
                ['<?=$sp_type[0]?>', <?=$sp_type[1]?>],
                ['<?=$sp_type[2]?>', <?=$sp_type[3]?>],
                ['<?=$sp_type[4]?>', <?=$sp_type[5]?>],
                ['<?=$sp_type[6]?>', <?=$sp_type[7]?>],
            ],
            type: 'donut',

            onclick: function(d, i) { console.log("onclick", d, i); },
            onmouseover: function(d, i) { console.log("onmouseover", d, i); },
            onmouseout: function(d, i) { console.log("onmouseout", d, i); },

            colors: {
                Men: '#5969ff',
                Women: '#ff407b',
                Accessories: '#25d5f2',
                Children: '#ffc750',
                Apperal: '#2ec551',



            }
        },
        donut: {
            label: {
                show: true
            }
        },



    });
    var chart = new Chartist.Pie('.ct-chart-service', {
        series: [<?=$service[1]?>, <?=$service[3]?>, <?=$service[5]?>,<?=$service[7]?>,<?=$service[9]?>],
        labels: ['<?=$service[0]?>', '<?=$service[2]?>', '<?=$service[4]?>','<?=$service[6]?>','<?=$service[8]?>']
       
    }, {
        donut: true,
        showLabel: true,
        donutWidth: 40

    });

    if ($('.ct-chart-multilines').length) {
        new Chartist.Bar('.ct-chart-multilines', {
            labels:  ['<?=$suc_cal_target[0]["Branch"]?>','<?=$suc_cal_target[1]["Branch"]?>','<?=$suc_cal_target[2]["Branch"]?>','<?=$suc_cal_target[3]["Branch"]?>','<?=$suc_cal_target[4]["Branch"]?>','<?=$suc_cal_target[5]["Branch"]?>','<?=$suc_cal_target[6]["Branch"]?>','<?=$suc_cal_target[7]["Branch"]?>',
                '<?=$suc_cal_target[8]["Branch"]?>','<?=$suc_cal_target[9]["Branch"]?>','<?=$suc_cal_target[10]["Branch"]?>','<?=$suc_cal_target[11]["Branch"]?>','<?=$suc_cal_target[12]["Branch"]?>','<?=$suc_cal_target[13]["Branch"]?>','<?=$suc_cal_target[14]["Branch"]?>','<?=$suc_cal_target[15]["Branch"]?>',
                '<?=$suc_cal_target[16]["Branch"]?>','<?=$suc_cal_target[17]["Branch"]?>' ],
            series: [
                [<?=$suc_cal_target[0]["Actual"]?>,<?=$suc_cal_target[1]["Actual"]?>,<?=$suc_cal_target[2]["Actual"]?>,<?=$suc_cal_target[3]["Actual"]?>,<?=$suc_cal_target[4]["Actual"]?>,<?=$suc_cal_target[5]["Actual"]?>,<?=$suc_cal_target[6]["Actual"]?>,<?=$suc_cal_target[7]["Actual"]?>,
                <?=$suc_cal_target[8]["Actual"]?>,<?=$suc_cal_target[9]["Actual"]?>,<?=$suc_cal_target[10]["Actual"]?>,<?=$suc_cal_target[11]["Actual"]?>,<?=$suc_cal_target[12]["Actual"]?>,<?=$suc_cal_target[13]["Actual"]?>,<?=$suc_cal_target[14]["Actual"]?>,<?=$suc_cal_target[15]["Actual"]?>,
                <?=$suc_cal_target[16]["Actual"]?>,<?=$suc_cal_target[17]["Actual"]?> ],

                [<?=$suc_cal_target[0]["traget"]?>,<?=$suc_cal_target[1]["traget"]?>,<?=$suc_cal_target[2]["traget"]?>,<?=$suc_cal_target[3]["traget"]?>,<?=$suc_cal_target[4]["traget"]?>,<?=$suc_cal_target[5]["traget"]?>,<?=$suc_cal_target[6]["traget"]?>,<?=$suc_cal_target[7]["traget"]?>,
                <?=$suc_cal_target[8]["traget"]?>,<?=$suc_cal_target[9]["traget"]?>,<?=$suc_cal_target[10]["traget"]?>,<?=$suc_cal_target[11]["traget"]?>,<?=$suc_cal_target[12]["traget"]?>,<?=$suc_cal_target[13]["traget"]?>,<?=$suc_cal_target[14]["traget"]?>,<?=$suc_cal_target[15]["traget"]?>,
                <?=$suc_cal_target[16]["traget"]?>,<?=$suc_cal_target[17]["traget"]?> ]
            ]
        }, {
            seriesBarDistance: 10,
            axisX: {
                offset: 80
            },
            axisY: {
                offset: 100,
                labelInterpolationFnc: function(value) {
                    return value + ' THB'
                },
                scaleMinSpace: 20
            }
        });
    }
    if ($('.ct-chart-horizontal').length) {
            new Chartist.Bar('.ct-chart-horizontal', {
                labels: ['<?=$suc_cal_sort_D[2]['Branch']?>','<?=$suc_cal_sort_D[1]['Branch']?>','<?=$suc_cal_sort_D[0]['Branch']?>'],
                series: [
                    [<?=$suc_cal_sort_D[2]['sum']?>, <?=$suc_cal_sort_D[1]['sum']?>, <?=$suc_cal_sort_D[0]['sum']?>]
                ]
            }, {
                seriesBarDistance: 50,
                reverseData: true,
                horizontalBars: true,
                axisY: {
                    offset: 70
                },
                axisX: {
                    labelInterpolationFnc: function(value) {
                    return value / 100000 + ' KB'
                },
                scaleMinSpace: 85
                }
            });

        }
        if ($('.ct-chart-horizontal-ASC').length) {
            new Chartist.Bar('.ct-chart-horizontal-ASC', {
                labels: ['<?=$suc_cal_sort_A[2]['Branch']?>','<?=$suc_cal_sort_A[1]['Branch']?>','<?=$suc_cal_sort_A[0]['Branch']?>'],
                series: [
                    [<?=$suc_cal_sort_A[2]['sum']?>, <?=$suc_cal_sort_A[1]['sum']?>, <?=$suc_cal_sort_A[0]['sum']?>]
                ]
            }, { 
                seriesBarDistance: 50,
                reverseData: true,
                horizontalBars: true,
                axisY: {
                    offset: 70
                },
                axisX: {
                    labelInterpolationFnc: function(value) {
                    return value / 100000 + ' KB'
                },
                scaleMinSpace: 85
                }
            });

        }
    if ($('#morris_bar').length) {
            Morris.Bar({
                element: 'morris_bar',
                data: [
                    { x: 'ม.ค', y: <?=$suc_allB[0][1]?> },
                    { x: 'ก.พ', y: <?=$suc_allB[1][1]?> },
                    { x: 'มี.ค', y: <?=$suc_allB[2][1]?> },
                    { x: 'เม.ย', y: <?=$suc_allB[3][1]?> },
                    { x: 'พ.ค', y: <?=$suc_allB[4][1]?> },
                    { x: 'มิ.ย', y: <?=$suc_allB[5][1]?> },
                    { x: 'ก.ค', y: <?=$suc_allB[6][1]?> },
                    { x: 'ส.ค', y: <?=$suc_allB[7][1]?> },
                    { x: 'ก.ย', y: <?=$suc_allB[8][1]?> },
                    { x: 'ต.ค', y: <?=$suc_allB[9][1]?> },
                    { x: 'พ.ย', y: <?=$suc_allB[10][1]?> },
                    { x: 'ธ.ค', y: <?=$suc_allB[11][1]?> },
                ],
                xkey: 'x',
                ykeys: ['y'],
                labels: ['Y'],
                   barColors: ['#5969ff'],
                     resize: true,
                        gridTextSize: '12px'

            });
        }
        var opts = {
        angle: 0, // The span of the gauge arc
        lineWidth: 0.32, // The line thickness
        radiusScale: 1, // Relative radius
        pointer: {
            length: 0.6, // // Relative to gauge radius
            strokeWidth: 0.088, // The thickness
            color: '#2e2f39' // Fill color
        },
        limitMax: false, // If false, max value increases automatically if value > maxValue
        limitMin: false, // If true, the min value of the gauge will be fixed
        colorStart: '#e4e4ee', // Colors
        colorStop: '#5969ff', // just experiment with them
        strokeColor: '#e4e4ee', // to see which ones work best for you
        generateGradient: true,
        highDpiSupport: true, // High resolution support

    };
    var target = document.getElementById('gauge1'); // your canvas element
    var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
    gauge.maxValue = 420000000; // set max gauge value
    gauge.setMinValue(0); // Prefer setter over gauge.minValue = 0
    gauge.animationSpeed = 76; // set animation speed (32 is default value)
    gauge.set(194000000); // set actual value

    </script>
</body>
 
</html>