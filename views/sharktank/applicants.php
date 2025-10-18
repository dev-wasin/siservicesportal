<?php 
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
$info_applicants = $db->get_approved(); 
 function get_grade($grade){
    if($grade == "D")
        return "badge-danger";
    else if($grade == "C")
        return "badge-warning";
    else if($grade == "B")
        return "badge-primary";
    else if($grade == "A")
        return "badge-success";
    else
        return "badge-secondary";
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
    <link rel="stylesheet" href="../../../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="../../../assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="../../../assets/libs/css/style.css">
    <link rel="stylesheet" href="../../../assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">
    <!-- <link rel="stylesheet" href="//cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css"> -->
    <link rel="stylesheet" href="//cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
   
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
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
                            <h2 class="pageheader-title">ข้อมูลผู้ออดิชั่น</h2>
                            <!-- <p class="pageheader-text">Proin placerat ante duiullam scelerisque a velit ac porta, fusce sit amet vestibulum mi. Morbi lobortis pulvinar quam.</p> -->
                            <div class="page-breadcrumb">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="/dashboard" class="breadcrumb-link">Dashboard</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">ข้อมูลผู้ลงทะเบียน</li>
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
                            <h5 class="mb-0">Audition</h5>
                                <!-- <p>This example shows DataTables and the Buttons extension being used with the Bootstrap 4 framework providing the styling.</p> -->
                            </div>
                            <div class="card-body">
                                <!-- <button  type="button" value="REG" class="type_customer btn btn-warning">Pending</button>
                                <button  type="button" value="PRO" class="type_customer btn btn-success">Waiting Doc</button>
                                <button  type="button" value="VIPL" class="type_customer btn btn-info">Approved</button>
                                <button  type="button" value="VIP05" class="type_customer btn btn-primary">Close</button>  -->
                                <div class="table-responsive">
                                    <table id="example" class="table table-striped table-bordered second " style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>รหัสออดิชั่น</th>
                                                <th>ชื่อธุรกิจ/ไอเดีย</th>
                                                <th>รายละเอียดธุรกิจ</th>
                                                <th>ชื่อผู้สมัคร</th>
                                                 <th>อีเมล</th>
                                                  <th>เบอร์โทรศัพท์</th>
                                                <th>วันที่นัดหมายออดิชั่น</th>
                                                <th>คะแนนประเมิน</th>
                                                <th>เงินลงทุน</th>
                                                <th>หุ้น</th>
                                                 <th>ประเภทธุรกิจ</th>
                                                <th>สถานะธุรกิจ</th>
                                                <th></th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                                <?php while($row = $info_applicants->fetch(PDO::FETCH_ASSOC)) {?>
                                                    <tr>
                                                         <td><?=$row['en_id']?></td>
                                                        <td><?=$row['business_name']?></td>
                                                        <td><?=$row['business_concept']?></td>
                                                        <td><?=$row['entrepreneur_name']?></td>
                                                         <td><?=$row['entrepreneur_email']?></td>
                                                          <td><?=$row['entrepreneur_tell']?></td>
                                                        <td><?=$row['date_appointment']?></td>
                                                        <td><span class="badge <?=get_grade($row['Grade'])?> mr-1"><?=$row['Grade']?></span></td>
                                                         <td><?=$row['investment']?></td>
                                                        <td><?=$row['share']?>%</td>
                                                         <td><?=$row['business_register']?></td>
                                                        <td><?=$row['business_status']?></td>
                                                        <td><button class="btn btn-info View_detail"><i class="fas fa-eye"></i></button></td>
                                                        <td><button class="btn btn-success add_rate"><i class="fas fa-star"></i></button></td>
                                                    </tr>
                                                    <?php } ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>รหัสออดิชั่น</th>
                                                <th>ชื่อธุรกิจ/ไอเดีย</th>
                                                <th>รายละเอียดธุรกิจ</th>
                                                <th>ชื่อผู้สมัคร</th>
                                                 <th>อีเมล</th>
                                                  <th>เบอร์โทรศัพท์</th>
                                                <th>วันที่นัดหมายออดิชั่น</th>
                                                <th>คะแนนประเมิน</th>
                                                <th>เงินลงทุน</th>
                                                <th>หุ้น</th>
                                                <th>ประเภทธุรกิจ</th>
                                                <th>สถานะธุรกิจ</th>
                                                <th></th>
                                                <th></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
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
  
    <script src="../../../assets/vendor/jquery/jquery-3.3.1.min.js"></script>
    <script src="../../../assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    <script src="../../../assets/vendor/slimscroll/jquery.slimscroll.js"></script>
    <script src="../../../assets/vendor/multi-select/js/jquery.multi-select.js"></script>
    <script src="../../../assets/libs/js/main-js.js"></script>
    <!-- <script src="/js/sharktank_admin"></script> -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
    <script src="../../../assets/font/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="//cdn.datatables.net/buttons/1.4.1/js/buttons.html5.min.js"></script>
    <script src="//cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <script src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
   
    <script>
     
    // $(document).ready(function () {
        var data_all = $('#example').DataTable({
       responsive: true,
       columnDefs: [
            { width: 100, targets: 1 },{ visible: false,searchable: false, targets: 2 },  { width: 200, targets: 3 } ,  { width: 150, targets: 4 } ,  
             { visible: false,searchable: false, targets: 8 }, 
            { visible: false,searchable: false, targets: 9 },{ visible: false,searchable: false, targets:10 },{ visible: false,searchable: false, targets:11 }
        ],
             order: [[0, 'desc']],
    "dom": 'Bfrtip',
        "buttons": [ 'searchPanes',
            'copy', {
            extend: 'excel',
            title: 'ข้อมูลผู้ออดิชั่น (อัปเดตล่าสุด <?=date('d/m/Y')?>)'
        },
          'print', 'pageLength'
        ]          
        });
    // });
 $('#example tbody').on("click", ".View_detail", function() { 
   var datarow = data_all.row($(this).parent()).data();
    var post = new Object(); 
    post.id = datarow[0];
    post.status = "enrolled";
    runmodal(post);
  });
  $('#example tbody').on("click", ".add_rate", function() { 
   var datarow = data_all.row($(this).parent()).data();
    var post = new Object(); 
    post.id = datarow[0];
    $('#contianer_modals').load('/modal/add_rate',post,function(){
            $("#modal").modal('show');
        });
  });
  function runmodal(post){
    $('#contianer_modals').load('/modal/view-audition',post,function(){
            $("#modal").modal('show');
        });
  }
  
// $( ".btn btn-info View_detail" ).click(function() {
//      //var datarow = data_all.row($(this).parent()).data();
//     alert("test");
//   // alert(JSON.stringify(datarow));
// });
     </script>
</body>
 
</html>