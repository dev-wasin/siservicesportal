<?php 
error_reporting(0);
$suc_income = $db->getdata_income($table); 
$suc_cus = $db->getdata_cus($table); 
$tsd_income = $db->getdata_income($table); 
$tsd_cus = $db->getdata_cus($table); 
$suc_last = $db->getdata_last($table); 
$quarter = $db->getdata_quarter($table,$year);
$sales = $db->getdata_sales($table); 
$promotion = $db->getdata_promotion($table);   
$service = $db->getdata_service($table);   
$suc_allB = $db->getdatasum_test($table,$year); 
$suc_cal_afbe = $db->getdatasum_compare_year_afbe($brand,$year); 
$suc_cal_sort_D = $db->getdatasum_compare_sort($table,'DESC'); 
$suc_cal_sort_A = $db->getdatasum_compare_sort($table,'ASC'); 
if($year == "2022"){
    $month = date("F");
}
else{
    $month = "December";
}
?>
<!doctype html>
<html lang="en">
 
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../../../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="../../../assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="../../../assets/libs/css/style.css">
    <link rel="stylesheet" href="../../../assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" href="../../../assets/vendor/charts/chartist-bundle/chartist.css">
    <link rel="stylesheet" href="../../../assets/vendor/charts/morris-bundle/morris.css">
    <link rel="stylesheet" href="../../../assets/vendor/fonts/material-design-iconic-font/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../../../assets/vendor/charts/c3charts/c3.css">
    <link rel="stylesheet" href="../../../assets/vendor/fonts/flag-icon-css/flag-icon.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@500&display=swap" rel="stylesheet">
    <title>::CSMS::</title>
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
                <a class="navbar-brand" href="https://siservicesportal.slimupcenter.co.th/csms/tbl_suc/2021">CSMS</a>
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
                            <img src="../../../assets/images/avatar.png" alt="" class="user-avatar-md rounded-circle"> <?= $_SESSION['emp_name']?></a>
                            <div class="dropdown-menu dropdown-menu-right nav-user-dropdown" aria-labelledby="navbarDropdownMenuLink2">
                                <div class="nav-user-info">
                                    <h5 class="mb-0 text-white nav-user-name"><?=$_SESSION['emp_name']?></h5>
                                    <span class="status"></span><span class="ml-2">Available</span>
                                </div>
                                <a class="dropdown-item" href="../../../logout"><i class="fas fa-power-off mr-2"></i>Logout</a>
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
                                                        <a class="nav-link" href="../../data-pos/annual/tbl_suc_2021/">ยอดขายแบบรวม</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="../../data-pos/small/tbl_site_suc/">ยอดขายแบบย่อย</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="../../data-pos/customer/tbl_history_suc/">ยอดผู้ใช้บริการ</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#" data-toggle="collapse" aria-expanded="false" data-target="#submenu-1-3" aria-controls="submenu-1-3">TSD</a>
                                            <div id="submenu-1-3" class="collapse submenu" style="">
                                                <ul class="nav flex-column">
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="../../data-pos/annual/tbl_tsd/">ยอดขายแบบรวม</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="../../data-pos-small/small/tbl_site_tsd/">ยอดขายแบบย่อย</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="../../data-pos-cus.php/customer/tbl_history_tsd/">ยอดผู้ใช้บริการ</a>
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
                                <h2 class="pageheader-title">customer service management systems</h2>
                                <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <?=$brand." ".$year?> 
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="../tbl_suc/2020">SUC 2020</a>
                                        <a class="dropdown-item" href="../tbl_suc/2021">SUC 2021</a>
                                        <a class="dropdown-item" href="../tbl_suc/2022">SUC 2022</a>
                                    </div>
                                </div> 
                                <p class="pageheader-text">Nulla euismod urna eros, sit amet scelerisque torton lectus vel mauris facilisis faucibus at enim quis massa lobortis rutrum.</p>
                                <div class="page-breadcrumb">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">Dashboard</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">customer service management systems</li>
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
                            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="text-muted">ยอดขายประจำปี</h5>
                                        <div class="metric-value d-inline-block">
                                            <h1 class="mb-1"><?=intval($suc_income["income"]/1000000).' M'?></h1>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-success font-weight-bold">
                                            <span><i class="fa fa-fw fa-arrow-up"></i></span><span>5.86%</span>
                                        </div>
                                    </div>
                                    <div id="sparkline-revenue"></div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="text-muted">จำนวนลูกค้า SUC</h5>
                                        <div class="metric-value d-inline-block">
                                            <h1 class="mb-1"><?=$suc_cus["cusname"].' คน'?></h1>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-success font-weight-bold">
                                            <span><i class="fa fa-fw fa-arrow-up"></i></span><span>-5.86%</span>
                                        </div>
                                    </div>
                                    <div id="sparkline-revenue2"></div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="text-muted">ยอดขายประจำปี TSD</h5>
                                        <div class="metric-value d-inline-block">
                                            <h1 class="mb-1"><?=intval($tsd_income["income"]/1000000).' M'?></h1>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-primary font-weight-bold">
                                            <span>N/A</span>
                                        </div>
                                    </div>
                                    <div id="sparkline-revenue3"></div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="text-muted">จำนวนลูกค้า TSD</h5>
                                        <div class="metric-value d-inline-block">
                                            <h1 class="mb-1"><?=$tsd_cus["cusname"].' คน'?></h1>
                                        </div>
                                        <div class="metric-label d-inline-block float-right text-secondary font-weight-bold">
                                            <span>-2.00%</span>
                                        </div>
                                    </div>
                                    <div id="sparkline-revenue4"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <!-- ============================================================== -->
                      
                            <!-- ============================================================== -->

                                          <!-- recent orders  -->
                            <!-- ============================================================== -->
                            <div class="col-xl-9 col-lg-12 col-md-6 col-sm-12 col-12">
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
                            </div>
                            <!-- ============================================================== -->
                            <!-- end recent orders  -->

    
                            <!-- ============================================================== -->
                            <!-- ============================================================== -->
                            <!-- customer acquistion  -->
                            <!-- ============================================================== -->
                            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12">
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
                            </div>
                            <!-- ============================================================== -->
                            <!-- end customer acquistion  -->
                            <!-- ============================================================== -->
                        </div>
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="card">
                                <h5 class="card-header">ยอดขายรายเดือนของกิจการ (เทียบกับปีก่อนหน้า)</h5>
                                <div class="card-body">
                                    <?=(isset($suc_cal_afbe) ? "<div class='ct-chart-multilines ct-golden-section'></div>" : "<p>ไม่มีข้อมูล</p>")?>
                                   <span class="legend-item mr-3">
                                                    <span class="fa-xs text-primary mr-1 legend-tile"><i class="fa fa-fw fa-square-full "></i></span><span class="legend-text">ปีก่อนหน้า (<?=intval($year) - 1?>)</span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-secondary mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text">ปีปัจจุบัน (<?=$year?>)</span>
                                            </span>
                                </div>
                            </div>
                        </div>
                           <div class="col-xl-12 col-lg-6 col-md-6 col-sm-12 col-12">
                            <div class="card">
                                <h5 class="card-header">ยอดขายรายเดือนของกิจการประจำปี</h5>
                                <div class="card-body">
                                    <div id="morris_bar"></div>
                                </div>
                            </div>
                        </div>
                         <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                        <div class="card">
                            <h5 class="card-header">Top 3 branch in <?=$month." ".$year?> </h5>
                            <div class="card-body">
                                <div class="ct-chart-horizontal ct-golden-section"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                        <div class="card">
                            <h5 class="card-header">Bottom 3 branch in <?=$month." ".$year?></h5>
                            <div class="card-body">
                                <div class="ct-chart-horizontal-ASC ct-golden-section"></div>
                            </div>
                        </div>
                    </div>
                            <!-- ============================================================== -->
              				                        <!-- product category  -->
                            <!-- ============================================================== -->
                            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <h5 class="card-header"> บริการยอดนิยม</h5>
                                    <div class="card-body">
                                        <div class="ct-chart-service ct-golden-section" style="height: 315px;"></div>
                                        <div class="text-center m-t-40">
                                            <span class="legend-item mr-3">
                                                    <span class="fa-xs text-primary mr-1 legend-tile"><i class="fa fa-fw fa-square-full "></i></span><span class="legend-text"><?=$service[0]?></span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-secondary mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text"><?=$service[2]?></span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-info mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text"><?=$service[4]?></span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-warning mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text"><?=$service[6]?></span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs mr-1 legend-tile" style="color:#ffa47f"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text"><?=$service[8]?></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ============================================================== -->
                            <!-- end product category  -->
                                   <!-- product sales  -->
                            <!-- ============================================================== -->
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
                            <div class="col-xl-3 col-lg-12 col-md-6 col-sm-12 col-12">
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
    <script src="../../../assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <!-- bootstap bundle js -->
    <script src="../../../assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <!-- slimscroll js -->
    <script src="../../../assets/vendor/slimscroll/jquery.slimscroll.js"></script>
    <!-- main js -->
    <script src="../../../assets/libs/js/main-js.js"></script>
    <!-- chart chartist js -->
    <script src="../../../assets/vendor/charts/chartist-bundle/chartist.min.js"></script>
    <!-- sparkline js -->
    <script src="../../../assets/vendor/charts/sparkline/jquery.sparkline.js"></script>
    <!-- morris js -->
    <script src="../../../assets/vendor/charts/morris-bundle/raphael.min.js"></script>
    <script src="../../../assets/vendor/charts/morris-bundle/morris.js"></script>
    <!-- chart c3 js -->
    <script src="../../../assets/vendor/charts/c3charts/c3.min.js"></script>
    <script src="../../../assets/vendor/charts/c3charts/d3-5.4.0.min.js"></script>
    <script src="../../../assets/vendor/charts/c3charts/C3chartjs.js"></script>
    <script src="../../../assets/libs/js/dashboard-ecommerce.js"></script>
<script>
   //ct-chart-service
  

    var chart = c3.generate({
        bindto: "#c3chart_promotion",
        data: {
            columns: [
                ['<?=$promotion[0]?>', <?=$promotion[1]?>],
                ['<?=$promotion[2]?>', <?=$promotion[3]?>],
                ['<?=$promotion[4]?>', <?=$promotion[5]?>],
                ['<?=$promotion[6]?>', <?=$promotion[7]?>],
                ['<?=$promotion[8]?>', <?=$promotion[9]?>],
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
        if ($('.ct-chart-multilines').length) {
        new Chartist.Bar('.ct-chart-multilines', {
            labels:  ['ม.ค','ก.พ','มี.ค','เม.ย','พ.ค','มิ.ย','ก.ค','ส.ค','ก.ย','ต.ค','พ.ย','ธ.ค' ],
            series: [
                {
                name: 'previous year',
                data:[<?=$suc_cal_afbe["01"][1]["year_af"]?>,
                <?=$suc_cal_afbe["02"][1]["year_af"]?>,
                <?=$suc_cal_afbe["03"][1]["year_af"]?>,
                <?=$suc_cal_afbe["04"][1]["year_af"]?>,
                <?=$suc_cal_afbe["05"][1]["year_af"]?>,
                <?=$suc_cal_afbe["06"][1]["year_af"]?>,
                <?=$suc_cal_afbe["07"][1]["year_af"]?>,
                <?=$suc_cal_afbe["08"][1]["year_af"]?>,
                <?=$suc_cal_afbe["09"][1]["year_af"]?>,
                <?=$suc_cal_afbe["10"][1]["year_af"]?>,
                <?=$suc_cal_afbe["11"][1]["year_af"]?>,
                <?=$suc_cal_afbe["12"][1]["year_af"]?> 
             ]
                },
                {
                name: 'current year',
                data:[<?=$suc_cal_afbe["01"][0]["year_be"]?>,
                <?=$suc_cal_afbe["02"][0]["year_be"]?>,
                <?=$suc_cal_afbe["03"][0]["year_be"]?>,
                <?=$suc_cal_afbe["04"][0]["year_be"]?>,
                <?=$suc_cal_afbe["05"][0]["year_be"]?>,
                <?=$suc_cal_afbe["06"][0]["year_be"]?>,
                <?=$suc_cal_afbe["07"][0]["year_be"]?>,
                <?=$suc_cal_afbe["08"][0]["year_be"]?>,
                <?=$suc_cal_afbe["09"][0]["year_be"]?>,
                <?=$suc_cal_afbe["10"][0]["year_be"]?>,
                <?=$suc_cal_afbe["11"][0]["year_be"]?>,
                <?=$suc_cal_afbe["12"][0]["year_be"]?>]
            
                },
            ]}, {
            seriesBarDistance: 10,
            axisX: {
                offset: 80
            },
            axisY: {
                offset: 100,
                labelInterpolationFnc: function(value) {
                    return value /10000 + ' KB'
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
                    return value / 10000 + ' KB'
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
                    return value / 1000 + ' KB'
                },
                scaleMinSpace: 85
                }
            });

        }
    </script>
</body>
 
</html>