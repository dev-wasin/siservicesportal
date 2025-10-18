<?php 
error_reporting(0);
$ss_business_type = $db->get_business_type();
$ss_channel_information = $db->get_channel_information();
$ss_dashboard = $db->get_dashboard();
$ss_applicants_age = $db->get_applicants_age();
// print_r($ss_applicants_age);
// echo implode($ss_applicants_age["entrepreneur_age"]);
// print_r($ss_dashboard);
// $suc_cus = $db->getdata_cus($table); 
// $tsd_income = $db->getdata_income($table); 
// $tsd_cus = $db->getdata_cus($table); 
// $suc_last = $db->getdata_last($table); 
// $quarter = $db->getdata_quarter($table,$year);
// $sales = $db->getdata_sales($table); 
// $promotion = $db->getdata_promotion($table);   
// $ss_business_type = $db->getdata_service($table);   
// $suc_allB = $db->getdatasum_test($table,$year); 
// $suc_cal_afbe = $db->getdatasum_compare_year_afbe($brand,$year); 
// $suc_cal_sort_D = $db->getdatasum_compare_sort($table,'DESC'); 
// $suc_cal_sort_A = $db->getdatasum_compare_sort($table,'ASC'); 
// if($year == "2022"){
//     $month = date("F");
// }
// else{
//     $month = "December";
// }
?>
<!doctype html>
<html lang="en">
 
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
     <link rel="icon" href="https://www.sharktankthailand.com/wp-content/uploads/2020/11/cropped-2563-11-06-16_01_44-SharkTankThailand.Guideline.pdf-and-9-more-pages-Personal-Microsoft​-Edge-1-32x32.png" sizes="32x32" />
<link rel="icon" href="https://www.sharktankthailand.com/wp-content/uploads/2020/11/cropped-2563-11-06-16_01_44-SharkTankThailand.Guideline.pdf-and-9-more-pages-Personal-Microsoft​-Edge-1-192x192.png" sizes="192x192" />
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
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
    <title>::Dashboard - Sharktank::</title>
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
                <a class="navbar-brand" href="/dashboard"><img src="./assets/images/logo/logoshark1.png" width="50px"> Applicant Selection System</a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse " id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-right-top">
                        <!-- <li class="nav-item">
                            <div id="custom-search" class="top-search-bar">
                                <input class="form-control" type="text" placeholder="Search..">
                            </div>
                        </li> -->
                        <li class="nav-item dropdown nav-user">
                            <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img src="assets/images/avatar.png" alt="" class="user-avatar-md rounded-circle"> <?=$_SESSION["name_emp"]?></a>
                            <div class="dropdown-menu dropdown-menu-right nav-user-dropdown" aria-labelledby="navbarDropdownMenuLink2">
                                <div class="nav-user-info">
                                    <h5 class="mb-0 text-white nav-user-name"> <?=$_SESSION["name_emp"]?></h5>
                                    <span class="status"></span><span class="ml-2">Available</span>
                                </div>
                                <a class="dropdown-item" href="logout"><i class="fas fa-power-off mr-2"></i>Logout</a>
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
                    <a class="d-xl-none d-lg-none" href="/dashboard">Dashboard</a>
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
                                            <a class="nav-link" href="#" data-toggle="collapse" aria-expanded="false" data-target="#submenu-1-2" aria-controls="submenu-1-2">Register</a>
                                            <div id="submenu-1-2" class="collapse submenu" style="">
                                                <ul class="nav flex-column">
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="/info_applicants">ข้อมูลผู้ลงทะเบียน</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#" data-toggle="collapse" aria-expanded="false" data-target="#submenu-1-3" aria-controls="submenu-1-3">Audition</a>
                                            <div id="submenu-1-3" class="collapse submenu" style="">
                                                <ul class="nav flex-column">
                                                     <li class="nav-item">
                                                        <a class="nav-link" href="/appointment">ตารางการนัดหมาย</a>
                                                    </li>
                                                     <li class="nav-item">
                                                        <a class="nav-link" href="/groups_audition">กลุ่มผู้เข้าออดิชั่น</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="/info_audition">ผู้ผ่านเข้ารับการคัดเลือก</a>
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
                                <h2 class="pageheader-title">Dashboard</h2>
                             
                                <!-- <p class="pageheader-text">Nulla euismod urna eros, sit amet scelerisque torton lectus vel mauris facilisis faucibus at enim quis massa lobortis rutrum.</p> -->
                                <div class="page-breadcrumb">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="/dashboard" class="breadcrumb-link">Dashboard</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">sharktank</li>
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
                                        <h5 class="text-muted">จำนวนผู้เข้าสมัครในปี 2022</h5>
                                        <div class="metric-value d-inline-block">
                                            <h1 class="mb-1"><?=$ss_dashboard["applicants_all"]?> คน</h1>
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
                                        <h5 class="text-muted">จำนวนผู้ผ่านการคัดเลือก</h5>
                                        <div class="metric-value d-inline-block">
                                            <h1 class="mb-1"><?=$ss_dashboard["applicants_pass"]?> คน</h1>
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
                                        <h5 class="text-muted">จำนวนผู้ได้ดิลจากชาร์ก</h5>
                                        <div class="metric-value d-inline-block">
                                            <h1 class="mb-1">86 คน</h1>
                                        </div>
                                    </div>
                                    <div id="sparkline-revenue3"></div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="text-muted">จำนวนผู้ปฏิเสธดิลจากชาร์ก</h5>
                                        <div class="metric-value d-inline-block">
                                            <h1 class="mb-1">39 คน</h1>
                                        </div>
                                    </div>
                                    <div id="sparkline-revenue4"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                     
              				                        <!-- product category  -->
                            <!-- ============================================================== -->
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <h5 class="card-header"> ประเภทธุรกิจของผู้ประกอบการ</h5>
                                    <div class="card-body">
                                        <div style="position: relative;  width:70vh"><canvas id="business_type"></canvas></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <h5 class="card-header"> ช่องทางที่รับข้อมูลข่าวสาร</h5>
                                    <div class="card-body">
                                         <div style="position: relative; width:70vh"><canvas id="channel_information"></canvas></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                           <div class="row">
                     
              				                        <!-- product category  -->
                            <!-- ============================================================== -->
                            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
                                <div class="card">
                                    <h5 class="card-header"> ช่วงอายุของผู้ประกอบการ</h5>
                                    <div class="card-body">
                                         <div style="position: relative; width:70vh"><canvas id="applicants_age"></canvas></div>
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
                             Copyright © 2022 Shark Thank Thailand. All rights reserved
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>

    //const myChart = new Chart(ctx, {...});
    (async function() {

  new Chart(
    document.getElementById('business_type'),
    {
     type: 'doughnut',
        data: {
  labels: [
   "<?=$ss_business_type[0]["business_type"].' ('.$ss_business_type[0]["num_business_type"].'%)'?> ", "<?=$ss_business_type[1]["business_type"].' ('.$ss_business_type[1]["num_business_type"].'%)'?>","<?=$ss_business_type[2]["business_type"].' ('.$ss_business_type[2]["num_business_type"].'%)'?>",
        "<?=$ss_business_type[3]["business_type"].' ('.$ss_business_type[3]["num_business_type"].'%)'?> ", "<?=$ss_business_type[4]["business_type"].' ('.$ss_business_type[4]["num_business_type"].'%)'?>","<?=$ss_business_type[5]["business_type"].' ('.$ss_business_type[5]["num_business_type"].'%)'?>",
        "<?=$ss_business_type[6]["business_type"].' ('.$ss_business_type[6]["num_business_type"].'%)'?> ", "<?=$ss_business_type[7]["business_type"].' ('.$ss_business_type[7]["num_business_type"].'%)'?>","<?=$ss_business_type[8]["business_type"].' ('.$ss_business_type[8]["num_business_type"].'%)'?>"
  ],
  datasets: [{
    label: 'My First Dataset',
    data: [<?=$ss_business_type[0]["num_business_type"]?>, <?=$ss_business_type[1]["num_business_type"]?>,<?=$ss_business_type[2]["num_business_type"]?>,
        <?=$ss_business_type[3]["num_business_type"]?>,<?=$ss_business_type[4]["num_business_type"]?>,<?=$ss_business_type[5]["num_business_type"]?>,
        <?=$ss_business_type[6]["num_business_type"]?>,<?=$ss_business_type[7]["num_business_type"]?>,<?=$ss_business_type[8]["num_business_type"]?>
        ],
    // backgroundColor: [
    //   'rgb(255, 99, 132)',
    //   'rgb(54, 162, 235)',
    //   'rgb(255, 205, 86)'
    // ],
    hoverOffset: 4
  }]
}
    }
  );
})();
       (async function() {

  new Chart(
    document.getElementById('applicants_age'),
    {
     type: 'doughnut',
        data: {
  labels:["<?=$ss_business_type[0]["entrepreneur_age"].' ('.$ss_applicants_age[0]["num"].' คน)'?> ", "<?=$ss_applicants_age[1]["entrepreneur_age"].' ('.$ss_applicants_age[1]["num"].' คน)'?>","<?=$ss_applicants_age[2]["entrepreneur_age"].' ('.$ss_applicants_age[2]["num"].' คน)'?>",
        "<?=$ss_applicants_age[3]["entrepreneur_age"].' ('.$ss_applicants_age[3]["num"].' คน)'?> ", "<?=$ss_applicants_age[4]["entrepreneur_age"].' ('.$ss_applicants_age[4]["num"].' คน)'?>","<?=$ss_applicants_age[5]["entrepreneur_age"].' ('.$ss_applicants_age[5]["num"].' คน)'?>"
    ],
  datasets: [{
    label: 'My First Dataset',
    data: [<?=$ss_applicants_age[0]["num"]?>, <?=$ss_applicants_age[1]["num"]?>,<?=$ss_applicants_age[2]["num"]?>,
        <?=$ss_applicants_age[3]["num"]?>,<?=$ss_applicants_age[4]["num"]?>,<?=$ss_applicants_age[5]["num"]?>
        ],
    // backgroundColor: [
    //   'rgb(255, 99, 132)',
    //   'rgb(54, 162, 235)',
    //   'rgb(255, 205, 86)'
    // ],
    hoverOffset: 4
  }]
}
    }
  );
})();
  (async function() {

  new Chart(
    document.getElementById('channel_information'),
    {
     type: 'doughnut',
        data: {
  labels:["<?=$ss_channel_information[0]["channel_information"].' ('.$ss_channel_information[0]["num_channel_information"].' คน)'?> ", "<?=$ss_channel_information[1]["channel_information"].' ('.$ss_channel_information[1]["num_channel_information"].' คน)'?>","<?=$ss_channel_information[2]["channel_information"].' ('.$ss_channel_information[2]["num_channel_information"].' คน)'?>",
        "<?=$ss_channel_information[3]["channel_information"].' ('.$ss_channel_information[3]["num_channel_information"].' คน)'?> ", "<?=$ss_channel_information[4]["channel_information"].' ('.$ss_channel_information[4]["num_channel_information"].' คน)'?>"],
  datasets: [{
    label: 'My First Dataset',
    data:[<?=$ss_channel_information[0]["num_channel_information"]?>, <?=$ss_channel_information[1]["num_channel_information"]?>,<?=$ss_channel_information[2]["num_channel_information"]?>,
        <?=$ss_channel_information[3]["num_channel_information"]?>,<?=$ss_channel_information[4]["num_channel_information"]?>
        ],
    // backgroundColor: [
    //   'rgb(255, 99, 132)',
    //   'rgb(54, 162, 235)',
    //   'rgb(255, 205, 86)'
    // ],
    hoverOffset: 4
  }]
}
    }
  );
})();
 var chart = new Chartist.Pie('.ct-chart-channel_information', {
        series: [<?=$ss_channel_information[0]["num_channel_information"]?>, <?=$ss_channel_information[1]["num_channel_information"]?>,<?=$ss_channel_information[2]["num_channel_information"]?>,
        <?=$ss_channel_information[3]["num_channel_information"]?>,<?=$ss_channel_information[4]["num_channel_information"]?>
        ],
        labels: ["<?=$ss_channel_information[0]["channel_information"].' ('.$ss_channel_information[0]["num_channel_information"].' คน)'?> ", "<?=$ss_channel_information[1]["channel_information"].' ('.$ss_channel_information[1]["num_channel_information"].' คน)'?>","<?=$ss_channel_information[2]["channel_information"].' ('.$ss_channel_information[2]["num_channel_information"].' คน)'?>",
        "<?=$ss_channel_information[3]["channel_information"].' ('.$ss_channel_information[3]["num_channel_information"].' คน)'?> ", "<?=$ss_channel_information[4]["channel_information"].' ('.$ss_channel_information[4]["num_channel_information"].' คน)'?>"]
       
    }, {
        labelInterpolationFnc: function(value) {
    return value[0]
  }

    },[
  ['screen and (min-width: 640px)', {
    chartPadding: 30,
    labelOffset: 100,
    labelDirection: 'explode',
    showLabel: true,
    labelInterpolationFnc: function(value) {
      return value;
    }
  }],
  ['screen and (min-width: 1024px)', {
    labelOffset: 80,
    chartPadding: 20
  }]
]);
//         if ($('#morris_bar').length) {
//             Morris.Bar({
//                 element: 'morris_bar',
//                 data: [
//                     { x: 'ม.ค', y: <?=$suc_allB[0][1]?> },
//                     { x: 'ก.พ', y: <?=$suc_allB[1][1]?> },
//                     { x: 'มี.ค', y: <?=$suc_allB[2][1]?> },
//                     { x: 'เม.ย', y: <?=$suc_allB[3][1]?> },
//                     { x: 'พ.ค', y: <?=$suc_allB[4][1]?> },
//                     { x: 'มิ.ย', y: <?=$suc_allB[5][1]?> },
//                     { x: 'ก.ค', y: <?=$suc_allB[6][1]?> },
//                     { x: 'ส.ค', y: <?=$suc_allB[7][1]?> },
//                     { x: 'ก.ย', y: <?=$suc_allB[8][1]?> },
//                     { x: 'ต.ค', y: <?=$suc_allB[9][1]?> },
//                     { x: 'พ.ย', y: <?=$suc_allB[10][1]?> },
//                     { x: 'ธ.ค', y: <?=$suc_allB[11][1]?> },
//                 ],
//                 xkey: 'x',
//                 ykeys: ['y'],
//                 labels: ['Y'],
//                    barColors: ['#5969ff'],
//                      resize: true,
//                         gridTextSize: '12px'

//             });
//         }
//         if ($('.ct-chart-multilines').length) {
//         new Chartist.Bar('.ct-chart-multilines', {
//             labels:  ['ม.ค','ก.พ','มี.ค','เม.ย','พ.ค','มิ.ย','ก.ค','ส.ค','ก.ย','ต.ค','พ.ย','ธ.ค' ],
//             series: [
//                 {
//                 name: 'previous year',
//                 data:[<?=$suc_cal_afbe["01"][1]["year_af"]?>,
//                 <?=$suc_cal_afbe["02"][1]["year_af"]?>,
//                 <?=$suc_cal_afbe["03"][1]["year_af"]?>,
//                 <?=$suc_cal_afbe["04"][1]["year_af"]?>,
//                 <?=$suc_cal_afbe["05"][1]["year_af"]?>,
//                 <?=$suc_cal_afbe["06"][1]["year_af"]?>,
//                 <?=$suc_cal_afbe["07"][1]["year_af"]?>,
//                 <?=$suc_cal_afbe["08"][1]["year_af"]?>,
//                 <?=$suc_cal_afbe["09"][1]["year_af"]?>,
//                 <?=$suc_cal_afbe["10"][1]["year_af"]?>,
//                 <?=$suc_cal_afbe["11"][1]["year_af"]?>,
//                 <?=$suc_cal_afbe["12"][1]["year_af"]?> 
//              ]
//                 },
//                 {
//                 name: 'current year',
//                 data:[<?=$suc_cal_afbe["01"][0]["year_be"]?>,
//                 <?=$suc_cal_afbe["02"][0]["year_be"]?>,
//                 <?=$suc_cal_afbe["03"][0]["year_be"]?>,
//                 <?=$suc_cal_afbe["04"][0]["year_be"]?>,
//                 <?=$suc_cal_afbe["05"][0]["year_be"]?>,
//                 <?=$suc_cal_afbe["06"][0]["year_be"]?>,
//                 <?=$suc_cal_afbe["07"][0]["year_be"]?>,
//                 <?=$suc_cal_afbe["08"][0]["year_be"]?>,
//                 <?=$suc_cal_afbe["09"][0]["year_be"]?>,
//                 <?=$suc_cal_afbe["10"][0]["year_be"]?>,
//                 <?=$suc_cal_afbe["11"][0]["year_be"]?>,
//                 <?=$suc_cal_afbe["12"][0]["year_be"]?>]
            
//                 },
//             ]}, {
//             seriesBarDistance: 10,
//             axisX: {
//                 offset: 80
//             },
//             axisY: {
//                 offset: 100,
//                 labelInterpolationFnc: function(value) {
//                     return value /10000 + ' KB'
//                 },
//                 scaleMinSpace: 20
//             }
//         });
// }
//  if ($('.ct-chart-horizontal').length) {
//             new Chartist.Bar('.ct-chart-horizontal', {
//                 labels: ['<?=$suc_cal_sort_D[2]['Branch']?>','<?=$suc_cal_sort_D[1]['Branch']?>','<?=$suc_cal_sort_D[0]['Branch']?>'],
//                 series: [
//                     [<?=$suc_cal_sort_D[2]['sum']?>, <?=$suc_cal_sort_D[1]['sum']?>, <?=$suc_cal_sort_D[0]['sum']?>]
//                 ]
//             }, {
//                 seriesBarDistance: 50,
//                 reverseData: true,
//                 horizontalBars: true,
//                 axisY: {
//                     offset: 70
//                 },
//                 axisX: {
//                     labelInterpolationFnc: function(value) {
//                     return value / 10000 + ' KB'
//                 },
//                 scaleMinSpace: 85
//                 }
//             });

//         }
//         if ($('.ct-chart-horizontal-ASC').length) {
//             new Chartist.Bar('.ct-chart-horizontal-ASC', {
//                 labels: ['<?=$suc_cal_sort_A[2]['Branch']?>','<?=$suc_cal_sort_A[1]['Branch']?>','<?=$suc_cal_sort_A[0]['Branch']?>'],
//                 series: [
//                     [<?=$suc_cal_sort_A[2]['sum']?>, <?=$suc_cal_sort_A[1]['sum']?>, <?=$suc_cal_sort_A[0]['sum']?>]
//                 ]
//             }, { 
//                 seriesBarDistance: 50,
//                 reverseData: true,
//                 horizontalBars: true,
//                 axisY: {
//                     offset: 70
//                 },
//                 axisX: {
//                     labelInterpolationFnc: function(value) {
//                     return value / 1000 + ' KB'
//                 },
//                 scaleMinSpace: 85
//                 }
//             });

//         }
    </script>
</body>
 
</html>