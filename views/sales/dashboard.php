<?php 
error_reporting(0);
$suc_income = $db->getdata_income($table);
$suc_target = $db->getdata_target($table,$year);
$suc_target_branch = $db->getdata_branch_branch_target($table,$year);
$quarter = $db->getdata_quarter($table,$year);
$sales = $db->getdata_sales($table); 
$sales_promotion = $db->getdata_promotions_sales($table,$branch);
$best_seller_sp = $db->getdata_best_seller($table,$branch);
$promotion = $db->getdata_promotions($table);   //  
$sp_type = $db->getdata_type_SP($table);
$sp_target_sale = $db->getdata_target_sales($table,$year);      
$sp_name = $db->getdata_name_SP($table);   
$suc_avg = $db->getdata_avg($table); 
$suc_max = $db->getdata_minmax_branch($table,'DESC'); 
$suc_min = $db->getdata_minmax_branch($table,'ASC'); 
$suc_allB = $db->getdatasum_test($table,$year); 
$suc_cal_branch = $db->getdatasum_avg_branch($table,$year); 
$suc_cal_target = $db->getdatasum_compare_target($table,$year); 
$suc_cal_sort_D = $db->getdatasum_compare_sort($table,'DESC'); 
$suc_cal_sort_A = $db->getdatasum_compare_sort($table,'ASC'); 
$suc_cal_sort_service = $db->getdatasum_compare_sort_service($table,$year,'Massage'); 
$suc_cal_sort_service2 = $db->getdatasum_compare_sort_service($table,$year,'Facial treatment');
$suc_cal_sort_service3 = $db->getdatasum_compare_sort_service($table,$year,'Technology Treatment');  
// print_r($suc_cal_sort_service2);
$service = $db->getdata_service('tbl_tsd');   
$remaining_amount = $suc_income["income"] - $suc_target["target"];
if($remaining_amount < 0){
    $arrow = "down";
    $status = "danger";
}
else {
    $arrow = "up";
    $status = "success";
}
if($year == "2022"){
    $month = date('F', strtotime('-1 months'));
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
.ct-chart-horizontal-service-ft .ct-bar {
    stroke-width: 40px;
}
.ct-chart-horizontal-service-mt .ct-bar {
    stroke-width: 40px;
}
.ct-chart-horizontal-service-tt .ct-bar {
    stroke-width: 40px;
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
                                <!-- <div id="submenu-1" class="collapse submenu" style="">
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
                                </div> -->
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
                                <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                         <?=$brand." ".$year?> 
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="../../tbl_suc/2020/<?=$branch?>">SUC 2020</a>
                                        <a class="dropdown-item" href="../../tbl_suc/2021/<?=$branch?>">SUC 2021</a>
                                        <a class="dropdown-item" href="../../tbl_suc/2022/<?=$branch?>">SUC 2022</a>
                                        <a class="dropdown-item" href="../../tbl_tsd/2020/<?=$branch?>">TSD 2020</a>
                                        <a class="dropdown-item" href="../../tbl_tsd/2021/<?=$branch?>">TSD 2021</a>
                                        <a class="dropdown-item" href="../../tbl_tsd/2022/<?=$branch?>">TSD 2022</a>
                                    </div>
                                </div> 
                              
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
                                        <div class="metric-label d-inline-block float-right text-<?=$status?> font-weight-bold">
                                            <span>VS Sales target as of DEC <i class="fa fa-fw fa-arrow-<?=$arrow?>"></i></span><span><?=number_format(abs((($suc_income["income"] * 100) / ($remaining_amount))) - 100, 2, '.', '')?> %</span>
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
                                           <h3 class="mb-1 text-<?=$status?>"> <?= ($suc_target["target"] == "") ? "0" : number_format($remaining_amount)?> THB</h3>
                                        </div>
                                        <div class="metric-label d-inline-block float-right font-weight-bold">
                                           <span>From a total of <?=number_format($suc_target["target"]).' THB'?></span>
                                        </div>
                                        <!-- <div class="metric-label d-inline-block float-right text-success font-weight-bold">
                                            <span><i class="fa fa-fw fa-arrow-up"></i></span><span>-5.86%</span>
                                        </div> -->
                                    </div>
                                    </div>
                                    <!-- <div id="sparkline-revenue2"></div> -->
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
                                        <div class="metric-label d-inline-block float-right text-success font-weight-bold">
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
                                            <h3 class="mb-1"><?=number_format($suc_min["sum"]).' THB'?></h3>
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
                        </div>
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="card">
                                <h5 class="card-header">Total sales by branch</h5>
                                <div class="card-body">
                                    <?=(isset($suc_cal_target) ? "<div class='ct-chart-multilines ct-golden-section'></div>" : "<p>ไม่มีข้อมูล</p>")?>
                                   <span class="legend-item mr-3">
                                                    <span class="fa-xs text-primary mr-1 legend-tile"><i class="fa fa-fw fa-square-full "></i></span><span class="legend-text">Actual (<?=$year?>)</span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-secondary mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text">target (<?=$year?>)</span>
                                            </span>
                                </div>
                            </div>
                        </div>
                       <div class="col-xl-12 col-lg-6 col-md-6 col-sm-12 col-12">
                            <div class="card">
                                <h5 class="card-header">Sales amount by month (Avg.)</h5>
                                <div class="card-body">
                                    <div id="morris_bar-branch"></div>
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
                     <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                        <div class="card">
                            <h5 class="card-header">Top 3 Massage Therapy & Treatment <?=$month." ".$year?></h5>
                            <div class="card-body">
                                <div class="ct-chart-horizontal-service-mt ct-golden-section"></div>
                            </div>
                        </div>
                    </div>
                     <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                        <div class="card">
                            <h5 class="card-header">Top 3 Facial Treatment <?=$month." ".$year?></h5>
                            <div class="card-body">
                                <div class="ct-chart-horizontal-service-ft ct-golden-section"></div>
                            </div>
                        </div>
                    </div>
                     <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                        <div class="card">
                            <h5 class="card-header">Top 3 Technology Treatment <?=$month." ".$year?></h5>
                            <div class="card-body">
                                <div class="ct-chart-horizontal-service-tt ct-golden-section"></div>
                            </div>
                        </div>
                    </div>
                      <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                     <div class="card">
                                    <h5 class="card-header">อันดับบริการยอดนิยม</h5>
                                    <div class="card-body p-0">
                                        <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                         <?=$branch?> 
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                         <a class="dropdown-item" href="../../<?=$brand."/".$year."/All"?>">All</a>
                                        <a class="dropdown-item" href="../../<?=$brand."/".$year."/BN"?>">BN</a>
                                        <a class="dropdown-item" href="../../<?=$brand."/".$year."/BP"?>">BP</a>
                                        <a class="dropdown-item" href="../../<?=$brand."/".$year."/CB"?>">CB</a>
                                        <a class="dropdown-item" href="../../<?=$brand."/".$year."/CJ"?>">CJ</a>
                                        <a class="dropdown-item" href="../../<?=$brand."/".$year."/CK"?>">CK</a>
                                        <a class="dropdown-item" href="../../<?=$brand."/".$year."/CL"?>">CL</a>
                                         <a class="dropdown-item" href="../../<?=$brand."/".$year."/CM"?>">CM</a>
                                          <a class="dropdown-item" href="../../<?=$brand."/".$year."/FR"?>">FR</a>
                                           <a class="dropdown-item" href="../../<?=$brand."/".$year."/HY"?>">HY</a>
                                            <a class="dropdown-item" href="../../<?=$brand."/".$year."/KR"?>">KR</a>
                                             <a class="dropdown-item" href="../../<?=$brand."/".$year."/LP"?>">LP</a>
                                              <a class="dropdown-item" href="../../<?=$brand."/".$year."/PH"?>">PH</a>
                                              <a class="dropdown-item" href="../../<?=$brand."/".$year."/PN"?>">PN</a>
                                              <a class="dropdown-item" href="../../<?=$brand."/".$year."/QH"?>">QH</a>
                                              <a class="dropdown-item" href="../../<?=$brand."/".$year."/R3"?>">R3</a>
                                              <a class="dropdown-item" href="../../<?=$brand."/".$year."/RB"?>">RB</a>
                                              <a class="dropdown-item" href="../../<?=$brand."/".$year."/RM"?>">RM</a>
                                               <a class="dropdown-item" href="../../<?=$brand."/".$year."/RV"?>">RV</a>
                                    </div>
                                </div> 
                                        <div class="table-responsive">
                                            <table class="table no-wrap p-table">
                                                <thead class="bg-light">
                                                    <tr class="border-0">
                                                        <th class="border-0">ชื่อบริการ</th>
                                                        <th class="border-0">รายได้ปกติ</th>
                                                        <th class="border-0">รายได้โปรโมชั่น</th>
                                                         <th class="border-0">คำอธิบาย</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php foreach($sales_promotion as $row)  {?>
                                                    <tr>
                                                        <td><?=$row["service_name"]?></td>
                                                        <td><?=number_format($row["sumservice"])?></td>
                                                        <td><?=number_format($row["sum_promotion"]);?></td>
                                                        <td><?=$row["Explanation"];?></td>
                                                        <?php 
                                                        $best_seller += $row["sumservice"];
                                                        if($row["sum_promotion"] == 0) {
                                                            $non_promotion += $row["sumservice"];
                                                            $num_promotion += 1;
                                                        }
                                                        $cal = ($non_promotion * 100) / $best_seller;
                                                        ?>
                                                    
                                                    </tr>
                                                   <?php } ?>
                                                    <tr>
                                                        <td colspan="5">
                                                             <?="ยอดขาย 20 รายการเป็นเงิน ".number_format($best_seller)." บาท ไม่ได้มาจากการทำโปรโมชั่น ".$num_promotion." รายการ"."คิดเป็น ".floor($cal)." %"?>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                                </div>
                            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                     <div class="card">
                                    <h5 class="card-header">อันดับโปรโมชั่นส่งเสริมการขาย</h5>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table no-wrap p-table">
                                                <thead class="bg-light">
                                                    <tr class="border-0">
                                                        <th class="border-0">รหัส</th>
                                                        <th class="border-0">ชื่อโปรโมชั่น</th>
                                                        <th class="border-0">จำนวน</th>
                                                        <th class="border-0">ราคาโปรโมชั่น</th>
                                                        <th class="border-0">ยอดรวม</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php while($row = $promotion->fetch(PDO::FETCH_ASSOC)) {?>
                                                    <tr>
                                                        <td><?=$row["id"]?></td>
                                                        <td><?=$row["name_p"]?></td>
                                                        <td><?=$row["qty"]?></td>
                                                        <td><?=number_format($row["price_per_p"]);?></td>
                                                        <td><?=number_format($row["price_p"]);?></td>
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
                                                </div>
                                                
                            <!-- ============================================================== -->
                            <!-- end product sales  -->
                            <!-- ============================================================== -->
                            <div class="col-xl-6 col-lg-12 col-md-6 col-sm-12 col-12">
                                <!-- ============================================================== -->
                                <!-- top perfomimg  -->
                                <!-- ============================================================== -->
                                <div class="card">
                                    <h5 class="card-header">สรุปยอดขายรายสาขาเทียบตามเป้า</h5>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table no-wrap p-table">
                                                <thead class="bg-light">
                                                    <tr class="border-0">
                                                        <th class="border-0">สาขา</th>
                                                        <th class="border-0">Actual</th>
                                                        <th class="border-0">Target</th>
                                                        <th class="border-0">Remaning Balance</th>
                                                        <th class="border-0">% remaning balance</th>
                                                        <th class="border-0">Time left</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php while($row = $suc_target_branch->fetch(PDO::FETCH_ASSOC)) {?>
                                                    <tr>
                                                        <td><?=$row["Branch"]?></td>
                                                        <td><?=number_format($row["Actual"])?></td>
                                                        <td><?=number_format($row["Target"]);?></td>
                                                        <td><?=number_format($row["Remaning Balance"]);?></td>
                                                        <td><?=number_format($row["Remaning Balance Per"])." %";?></td>
                                                        <td><?="0 month"?></td>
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
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="card">
                                <h5 class="card-header">อับดับยอดขาย 10 รายการทั้งปี / แยกตามสาขา</h5>
                                <div class="card-body">
                                     <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                         <?=$branch?> 
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                           <a class="dropdown-item" href="../../<?=$brand."/".$year."/All"?>">All</a>
                                        <a class="dropdown-item" href="../../<?=$brand."/".$year."/BN"?>">BN</a>
                                        <a class="dropdown-item" href="../../<?=$brand."/".$year."/BP"?>">BP</a>
                                        <a class="dropdown-item" href="../../<?=$brand."/".$year."/CB"?>">CB</a>
                                        <a class="dropdown-item" href="../../<?=$brand."/".$year."/CJ"?>">CJ</a>
                                        <a class="dropdown-item" href="../../<?=$brand."/".$year."/CK"?>">CK</a>
                                        <a class="dropdown-item" href="../../<?=$brand."/".$year."/CL"?>">CL</a>
                                         <a class="dropdown-item" href="../../<?=$brand."/".$year."/CM"?>">CM</a>
                                          <a class="dropdown-item" href="../../<?=$brand."/".$year."/FR"?>">FR</a>
                                           <a class="dropdown-item" href="../../<?=$brand."/".$year."/HY"?>">HY</a>
                                            <a class="dropdown-item" href="../../<?=$brand."/".$year."/KR"?>">KR</a>
                                             <a class="dropdown-item" href="../../<?=$brand."/".$year."/LP"?>">LP</a>
                                              <a class="dropdown-item" href="../../<?=$brand."/".$year."/PH"?>">PH</a>
                                              <a class="dropdown-item" href="../../<?=$brand."/".$year."/PN"?>">PN</a>
                                              <a class="dropdown-item" href="../../<?=$brand."/".$year."/QH"?>">QH</a>
                                              <a class="dropdown-item" href="../../<?=$brand."/".$year."/R3"?>">R3</a>
                                              <a class="dropdown-item" href="../../<?=$brand."/".$year."/RB"?>">RB</a>
                                              <a class="dropdown-item" href="../../<?=$brand."/".$year."/RM"?>">RM</a>
                                               <a class="dropdown-item" href="../../<?=$brand."/".$year."/RV"?>">RV</a>
                                    </div>
                                </div> 
                                    <?=(isset($suc_cal_target) ? "<div class='ct-chart-bestseller ct-golden-section'></div>" : "<p>ไม่มีข้อมูล</p>")?>
                                   <span class="legend-item mr-3">
                                                    <span class="fa-xs text-primary mr-1 legend-tile"><i class="fa fa-fw fa-square-full "></i></span><span class="legend-text">อันดับบริการ</span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-secondary mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text">อันดับโปรโมชั่น</span>
                                            </span>
                                             <span class="legend-item mr-3">
                                              
                                            <span class="legend-text">Unit : MB</span>
                                            </span>
                                </div>
                            </div>
                        </div>
                           <div class="col-xl-7 col-lg-12 col-md-12 col-sm-12 col-12">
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
                                        <div class="ct-chart-sales-Q ct-golden-section" style="width:100%"></div>
                                        <div class="text-center m-t-40">
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-primary mr-1 legend-tile"><span class="legend-text">Q1</span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                    <span class="fa-xs text-primary mr-1 legend-tile"><i class="fa fa-fw fa-square-full "></i></span><span class="legend-text"><?=$quarter[0]["Branch"]?></span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-secondary mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text"><?=$quarter[1]["Branch"]?></span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-info mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text"><?=$quarter[2]["Branch"]?></span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-warning mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text"><?=floor($quarter[0]["q1_per"]).' %'?></span>
                                            </span>

                                            <span class="legend-item mr-3">
                                                    <span class="fa-xs text-primary mr-1 legend-tile"><span class="legend-text">Q2</span>
                                                    
                                            </span>
                                            <span class="fa-xs text-primary mr-1 legend-tile"><i class="fa fa-fw fa-square-full "></i></span><span class="legend-text"><?=$quarter[3]["Branch"]?></span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-secondary mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text"><?=$quarter[4]["Branch"]?></span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-info mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text"><?=$quarter[5]["Branch"]?></span>
                                            </span>
                                             <span class="legend-item mr-3">
                                                <span class="fa-xs text-warning mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text"><?=floor($quarter[3]["q2_per"]).' %'?></span>
                                            </span>
                                        </div>
                                        <div class="text-center m-t-40">
                                        <span class="legend-item mr-3">
                                                    <span class="fa-xs text-primary mr-1 legend-tile"><span class="legend-text">Q3</span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                    <span class="fa-xs text-primary mr-1 legend-tile"><i class="fa fa-fw fa-square-full "></i></span><span class="legend-text"><?=$quarter[6]["Branch"]?></span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-secondary mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text"><?=$quarter[7]["Branch"]?></span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-info mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text"><?=$quarter[8]["Branch"]?></span>
                                            </span>
                                             <span class="legend-item mr-3">
                                                <span class="fa-xs text-warning mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text"><?=floor($quarter[6]["q3_per"]).' %'?></span>
                                            </span>
                                            
                                            <span class="legend-item mr-3">
                                                    <span class="fa-xs text-primary mr-1 legend-tile"><span class="legend-text">Q4</span>
                                            </span>
                                            <span class="fa-xs text-primary mr-1 legend-tile"><i class="fa fa-fw fa-square-full "></i></span><span class="legend-text"><?=$quarter[9]["Branch"]?></span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-secondary mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text"><?=$quarter[9]["Branch"]?></span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-info mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text"><?=$quarter[11]["Branch"]?></span>
                                            </span>
                                            <span class="legend-item mr-3">
                                                <span class="fa-xs text-warning mr-1 legend-tile"><i class="fa fa-fw fa-square-full"></i></span>
                                            <span class="legend-text"><?=floor($quarter[9]["q4_per"]).' %'?></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div> 
                            <div class="col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
                                <div class="card">
                                    <h5 class="card-header">ยอดขายรวมเทียบเป้า</h5>
                                    <div class="card-body">
                                        <div id="c3chart_target" style="height: 420px;"></div>
                                    </div>
                                </div>
                            </div>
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
                                    <h5 class="card-header">ยอดขายแบ่งตามประเภท treatment</h5>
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
                             Copyright © 2022 SPR. All rights reserved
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
    <!-- <script src="../../../assets/libs/js/dashboard-ecommerce.js"></script> -->

    <script src="../../../assets/vendor/charts/morris-bundle/raphael.min.js"></script>
    <script src="../../../assets/vendor/charts/morris-bundle/morris.js"></script>
    <script src="../../../assets/vendor/charts/morris-bundle/Morrisjs.js"></script>

    <!-- <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script> -->
    <script src="../../../assets/vendor/gauge/gauge.min.js"></script>
    <script src="../../../assets/vendor/gauge/gauge.js"></script>
    <script src="../../../assets/libs/js/main-js.js"></script>

    <script src="../../../assets/vendor/charts/chartist-bundle/Chartistjs.js"></script>
<script src="../../../assets/vendor/chartist-bar-labels/chartist-bar-labels.js"></script>
<script>
   //ct-chart-service
    $(function() {
        "use strict";
 
        new Chartist.Bar('.ct-chart-sales-Q', {
            labels: ['Q1', 'Q2', 'Q3', 'Q4'],
            series: [
                [<?=floor($quarter[0]["q1"])?>, <?=floor($quarter[3]["q2"])?>, <?=floor($quarter[6]["q3"])?>, <?=floor($quarter[9]["q4"])?>],
                [<?=floor($quarter[1]["q1"])?>, <?=floor($quarter[4]["q2"])?>, <?=floor($quarter[7]["q3"])?>, <?=floor($quarter[10]["q4"])?>],
                [<?=floor($quarter[2]["q1"])?>, <?=floor($quarter[5]["q2"])?>, <?=floor($quarter[8]["q3"])?>, <?=floor($quarter[11]["q4"])?>],
                [<?=floor($quarter[0]["q1"]+$quarter[1]["q1"]+ $quarter[2]["q1"])?>, <?=floor($quarter[3]["q2"]+$quarter[4]["q2"]+ $quarter[5]["q2"])?>, <?=floor($quarter[6]["q3"]+$quarter[7]["q3"]+ $quarter[8]["q3"])?>, <?=floor($quarter[9]["q4"]+$quarter[10]["q4"]+ $quarter[11]["q4"])?>]
            ]
        }, {
            stackBars: true,
            axisY: {
                labelInterpolationFnc: function(value) {
                    return (value / 1000000) + 'M';
                }
            }
        }).on('draw', function(data) {
            var barHorizontalCenter, barVerticalCenter, label, value;
          if (data.type === "bar") {
            barHorizontalCenter = data.x1 + (data.element.width() * .5) + 40;
            barVerticalCenter = data.y1 + (data.element.height() * -1) + 10;
            value = data.element.attr('ct:value');
            if (value !== '0') {
              label = new Chartist.Svg('text');
              label.text(value);
              label.addClass("ct-barlabel");
              label.attr({
                x: barHorizontalCenter,
                y: barVerticalCenter,
                'text-anchor': 'middle'
              });
              return data.group.append(label);
            }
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
      var chart = c3.generate({
        bindto: "#c3chart_target",
        data: {
            columns: [
                ['Actual', <?=$sp_target_sale[0]["Actual"]?>],
                ['Target', <?=intval($sp_target_sale[1]["Target"] - $sp_target_sale[0]["Actual"])?>],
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

    Morris.Area({
        element: 'morris_totalrevenue',
        behaveLikeLine: true,
        data: [
            { x: '2016', y: 0, },
            { x: '2017', y: 0, },
            { x: '2018', y: 0, },
            { x: '2019', y: 0, },
            { x: '2020', y: 335189473, },
            { x: '2021', y: 178346923, },
            { x: '2022', y: 20232583, }
        ],
        xkey: 'x',
        ykeys: ['y'],
        labels: ['Y'],
        lineColors: ['#5969ff'],
        resize: true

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
                    return value /1000000 + ' MB'
                },
                scaleMinSpace: 20
            }
        });
    }
     if ($('.ct-chart-bestseller').length) {
        new Chartist.Bar('.ct-chart-bestseller', {
            labels:  ['1\n<?=$best_seller_sp[0]["service_name"].' /\n'.$best_seller_sp[10]["promotion_name"]?>',
                    '2\n<?=$best_seller_sp[1]["service_name"].' /\n'.$best_seller_sp[11]["promotion_name"]?>',
                    '3\n<?=$best_seller_sp[2]["service_name"].' /\n'.$best_seller_sp[12]["promotion_name"]?>',
                    '4\n<?=$best_seller_sp[3]["service_name"].' /\n'.$best_seller_sp[13]["promotion_name"]?>',
                    '5\n<?=$best_seller_sp[4]["service_name"].' /\n'.$best_seller_sp[14]["promotion_name"]?>'
                ],
            series:  [
                [<?=$best_seller_sp[0]["sum_service"]?>,<?=$best_seller_sp[1]["sum_service"]?>,<?=$best_seller_sp[2]["sum_service"]?>,<?=$best_seller_sp[3]["sum_service"]?>,<?=$best_seller_sp[4]["sum_service"]?>],

                [<?=$best_seller_sp[10]["sum_promotion"]?>,<?=$best_seller_sp[11]["sum_promotion"]?>,<?=$best_seller_sp[12]["sum_promotion"]?>,<?=$best_seller_sp[13]["sum_promotion"]?>,<?=$best_seller_sp[14]["sum_promotion"]?>]
            ]
        }, {
            seriesBarDistance: 10,
            axisX: {
                offset: 80
            },
            axisY: {
                offset: 100,
                labelInterpolationFnc: function(value) {
                    return value /1000000 + ' m'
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
                    return value / 1000 + ' KB'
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
        if ($('.ct-chart-horizontal-service-mt').length) {
            new Chartist.Bar('.ct-chart-horizontal-service-mt', {
                labels: ['<?=$suc_cal_sort_service[2]['sp_category'].'\n('.$suc_cal_sort_service[2]['sp_name'].')'?>','<?=$suc_cal_sort_service[1]['sp_category'].'\n('.$suc_cal_sort_service[1]['sp_name'].')'?>','<?=$suc_cal_sort_service[0]['sp_category'].'\n('.$suc_cal_sort_service[0]['sp_name'].')'?>'],
                series: [
                    [<?=$suc_cal_sort_service[2]['sum']?>, <?=$suc_cal_sort_service[1]['sum']?>, <?=$suc_cal_sort_service[0]['sum']?>]
                ]
            }, { 
                seriesBarDistance: 50,
                reverseData: true,
                horizontalBars: true,
                axisX: {
                    labelInterpolationFnc: function(value) {
                    return value / 1000000 ;
                    },
                    onlyInteger: true,
                },
                axisY: {
                    offset: 135,
                },
                scaleMinSpace: 100,
                 plugins: [
                    Chartist.plugins.ctBarLabels({
                    position: {
                        x: function (data) {
                        return data.x1 + 75
                        }
                    },
                    labelOffset: {
                        y: 7
                    },
                    labelInterpolationFnc: function (text) {
                        return text / 1000000 + ' m (' + ((text * 100) / <?=$suc_income["income"]?>).toFixed(2) +' %)' 
                    }
                    })
                ]
               });
        }
         if ($('.ct-chart-horizontal-service-ft').length) {
            new Chartist.Bar('.ct-chart-horizontal-service-ft', {
                labels: ['<?=$suc_cal_sort_service2[2]['sp_name']?>','<?=$suc_cal_sort_service2[1]['sp_name']?>','<?=$suc_cal_sort_service2[0]['sp_name']?>'],
                series: [
                    [<?=$suc_cal_sort_service2[2]['sum']?>, <?=$suc_cal_sort_service2[1]['sum']?>, <?=$suc_cal_sort_service2[0]['sum']?>]
                ]
            }, {
                chartPadding: {
                    right: 50
                },
                seriesBarDistance: 50,
                reverseData: true,
                horizontalBars: true,
                axisX: {
                    labelInterpolationFnc: function(value) {
                    return value / 1000000 ;
                    },
                    onlyInteger: true,
                },
                axisY: {
                    offset: 135,
                },
                scaleMinSpace: 85,
                plugins: [
                    Chartist.plugins.ctBarLabels({
                    position: {
                        x: function (data) {
                        return data.x1 + 75
                        }
                    },
                    labelOffset: {
                        y: 7
                    },
                    labelInterpolationFnc: function (text) {
                    return text / 1000000 + ' m (' + ((text * 100) / <?=$suc_income["income"]?>).toFixed(2) +' %)' 
                    }
                    })
                ]
               });
        }
        if ($('.ct-chart-horizontal-service-tt').length) {
            new Chartist.Bar('.ct-chart-horizontal-service-tt', {
              labels: ['<?=$suc_cal_sort_service3[2]['sp_name'] ?>','<?=$suc_cal_sort_service3[1]['sp_name']?>','<?=$suc_cal_sort_service3[0]['sp_name']?>'],
                series: [
                    [<?=$suc_cal_sort_service3[2]['sum']?>, <?=$suc_cal_sort_service3[1]['sum']?>, <?=$suc_cal_sort_service3[0]['sum']?>]
                ]
            }, { 
                seriesBarDistance: 50,
                reverseData: true,
                horizontalBars: true,
                axisX: {
                    labelInterpolationFnc: function(value) {
                    return value / 1000000 ;
                    },
                    onlyInteger: true,
                },
                axisY: {
                    offset: 135,
                },
                scaleMinSpace: 100,
                 plugins: [
                    Chartist.plugins.ctBarLabels({
                    position: {
                        x: function (data) {
                        return data.x1 + 75
                        }
                    },
                    labelOffset: {
                        y: 7
                    },
                    labelInterpolationFnc: function (text) {
                        return text / 1000000 + ' m (' + ((text * 100) / <?=$suc_income["income"]?>).toFixed(2) +' %)' 
                    }
                    })
                ]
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
          if ($('#morris_bar-branch').length) {
            Morris.Bar({
                element: 'morris_bar-branch',
                data: [
                    { x: '<?=$suc_cal_branch[0]['Branch']?>' , y: <?=$suc_cal_branch[0]['avg']?> },
                    { x: '<?=$suc_cal_branch[1]['Branch']?>', y: <?=$suc_cal_branch[1]['avg']?> },
                    { x: '<?=$suc_cal_branch[2]['Branch']?>', y: <?=$suc_cal_branch[2]['avg']?> },
                    { x: '<?=$suc_cal_branch[3]['Branch']?>', y: <?=$suc_cal_branch[3]['avg']?> },
                    { x: '<?=$suc_cal_branch[4]['Branch']?>', y: <?=$suc_cal_branch[4]['avg']?> },
                    { x: '<?=$suc_cal_branch[5]['Branch']?>', y: <?=$suc_cal_branch[5]['avg']?> },
                    { x: '<?=$suc_cal_branch[6]['Branch']?>', y: <?=$suc_cal_branch[6]['avg']?> },
                    { x: '<?=$suc_cal_branch[7]['Branch']?>', y: <?=$suc_cal_branch[7]['avg']?> },
                    { x: '<?=$suc_cal_branch[8]['Branch']?>', y: <?=$suc_cal_branch[8]['avg']?> },
                    { x: '<?=$suc_cal_branch[9]['Branch']?>', y: <?=$suc_cal_branch[9]['avg']?> },
                    { x: '<?=$suc_cal_branch[10]['Branch']?>', y: <?=$suc_cal_branch[10]['avg']?> },
                    { x: '<?=$suc_cal_branch[11]['Branch']?>', y: <?=$suc_cal_branch[11]['avg']?> },
                    { x: '<?=$suc_cal_branch[12]['Branch']?>', y: <?=$suc_cal_branch[12]['avg']?> },
                    { x: '<?=$suc_cal_branch[13]['Branch']?>', y: <?=(isset($suc_cal_branch[13]['avg'])) ? $suc_cal_branch[13]['avg'] : 0?> },
                    { x: '<?=$suc_cal_branch[14]['Branch']?>', y: <?=(isset($suc_cal_branch[14]['avg'])) ? $suc_cal_branch[14]['avg'] : 0?> },
                    { x: '<?=$suc_cal_branch[15]['Branch']?>', y: <?=(isset($suc_cal_branch[15]['avg'])) ? $suc_cal_branch[15]['avg'] : 0?> },
                    { x: '<?=$suc_cal_branch[16]['Branch']?>', y: <?=(isset($suc_cal_branch[16]['avg'])) ? $suc_cal_branch[16]['avg'] : 0?> },
                    { x: '<?=$suc_cal_branch[17]['Branch']?>', y: <?=(isset($suc_cal_branch[17]['avg'])) ? $suc_cal_branch[17]['avg'] : 0?> },
                    { x: '<?=$suc_cal_branch[18]['Branch']?>', y: <?=(isset($suc_cal_branch[18]['avg'])) ? $suc_cal_branch[18]['avg'] : 0?> },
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