<?php 
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
$time_table = $db->get_timetable_bydate(); 
$time_table = json_encode($time_table,JSON_UNESCAPED_UNICODE );
 function get_status($status){
    if($status == "pending review")
        return "badge-danger";
    else if($status == "waiting document")
        return "badge-warning";
    return "badge-success";
 }
?>
<!doctype html>
<html lang="en">
 
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
     <link rel="icon" href="https://www.sharktankthailand.com/wp-content/uploads/2020/11/cropped-2563-11-06-16_01_44-SharkTankThailand.Guideline.pdf-and-9-more-pages-Personal-Microsoft​-Edge-1-32x32.png" sizes="32x32" />
<link rel="icon" href="https://www.sharktankthailand.com/wp-content/uploads/2020/11/cropped-2563-11-06-16_01_44-SharkTankThailand.Guideline.pdf-and-9-more-pages-Personal-Microsoft​-Edge-1-192x192.png" sizes="192x192" />
    <title>Participants Apply</title>
    <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/libs/css/style.css">
    <link rel="stylesheet" href="assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src='vendor/fullcalendar/dist/index.global.js'></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/css/bootstrap-select.min.css">
    <link href="https://unpkg.com/gijgo@1.9.14/css/gijgo.min.css" rel="stylesheet" type="text/css" />
    <style>
         @page {
  margin: 5%;

  @top-center {
    font-family: sans-serif;
    font-weight: bold;
    font-size: 2em;
    content: counter(page);
  }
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
                 <a class="navbar-brand" href="/dashboard"><img src="./../../assets/images/logo/logoshark1.png" width="50px"> Applicant Selection System</a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse " id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-right-top">
                        <li class="nav-item dropdown nav-user">
                            <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img src="../../../assets/images/avatar.png" alt="" class="user-avatar-md rounded-circle">  <?=$_SESSION["name_emp"]?></a>
                            <div class="dropdown-menu dropdown-menu-right nav-user-dropdown" aria-labelledby="navbarDropdownMenuLink2">
                                <div class="nav-user-info">
                                    <h5 class="mb-0 text-white nav-user-name"> <?=$_SESSION["name_emp"]?></h5>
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
            <div class="container-fluid  dashboard-content">
                <!-- ============================================================== -->
                <!-- pageheader -->
                <!-- ============================================================== -->
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="page-header">
                            <h2 class="pageheader-title">นัดหมายผู้เข้าออดิชั่น</h2>
                            <!-- <p class="pageheader-text">Proin placerat ante duiullam scelerisque a velit ac porta, fusce sit amet vestibulum mi. Morbi lobortis pulvinar quam.</p> -->
                            <div class="page-breadcrumb">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="/dashboard" class="breadcrumb-link">Dashboard</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">นัดหมายผู้เข้าออดิชั่น</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ============================================================== -->
                <!-- end pageheader -->
                <!-- ============================================================== -->
                <div class="row">
                    <!-- ============================================================== -->
                    <!-- data table  -->
                    <!-- ============================================================== -->
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="card">
                            <div class="card-header">
                             <h5 class="mb-0 d-inline">ตารางการนัดหมาย</h5> 
                            <p class="d-inline float-right"><button type="button" class="btn btn-success" id="addtime"><i class="fas fa-plus"></i> เพิ่ม</button></p>
                                <!-- <p>This example shows DataTables and the Buttons extension being used with the Bootstrap 4 framework providing the styling.</p> -->
                            </div>
                            <div class="card-body">
                                <!-- <button  type="button" value="REG" class="type_customer btn btn-warning">Pending</button>
                                <button  type="button" value="PRO" class="type_customer btn btn-success">Waiting Doc</button>
                                <button  type="button" value="VIPL" class="type_customer btn btn-info">Approved</button>
                                <button  type="button" value="VIP05" class="type_customer btn btn-primary">Close</button>  -->
                              <div id='timetable' style="text-align:center"></div>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->
                    <!-- end data table  -->
                    <!-- ============================================================== -->
                </div>
               
            </div>

             <div id="contianer_modals"></div>
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <div class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                            Copyright © 2022 Shark Thank Thailand. All rights reserved
                        </div>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- end footer -->
            <!-- ============================================================== -->
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- end main wrapper -->
    <!-- ============================================================== -->
    <!-- Optional JavaScript -->
  
  <script src="assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <script src="assets/libs/js/main-js.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.14/dist/js/bootstrap-select.min.js"></script>
   <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script src="https://unpkg.com/gijgo@1.9.14/js/gijgo.min.js" type="text/javascript"></script>
     
    <script>
window.onload = function () {
    $('.fc-toolbar.fc-header-toolbar').addClass('row col-lg-12');
};
  document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('timetable');
    var today = new Date().toISOString().slice(0, 10);
    var calendar = new FullCalendar.Calendar(calendarEl, {
    // width: '100%',
    // expandRows: true,
      headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
      },
      initialDate: today,
      navLinks: true, // can click day/week names to navigate views
      businessHours: true, // display business hours
      editable: true,
      selectable: true,
      dateClick: function(info) {
               addtime(info.dateStr);
    //    alert('clicked ' + info.dateStr);
      },
    //    select: function(arg) {
    //     $('#addtime').click();
    // //    alert(JSON.stringify(arg.event));
    //     // var title = prompt('Event Title:');
    //     // if (title) {
    //     //   calendar.addEvent({
    //     //     title: title,
    //     //     start: arg.start,
    //     //     end: arg.end,
    //     //     allDay: arg.allDay
    //     //   })
    //     // }
    //     // calendar.unselect()
    //   },
      eventClick: function(arg) {
        edittime(arg.event.constraint);
      },
      events: <?=$time_table?>
    });

    calendar.render();
  });
 $('#addtime').click(function() { 
     $('#contianer_modals').load('/modal/view-audition-appointment',function(){
            $("#modal").modal('show');
        });
  });
   function addtime(date) { 
 var post = new Object(); 
    post.date = date;
     $('#contianer_modals').load('/modal/view-audition-appointment',post,function(){
            $("#modal").modal('show');
        });
  };
   function edittime(id) { 
 var post = new Object(); 
    post.id = id;
     $('#contianer_modals').load('/modal/edit-audition-appointment',post,function(){
            $("#modal").modal('show');
        });
  };
     </script>
</body>
 
</html>