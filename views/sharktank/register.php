<?php 
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
$info_applicants = $db->get_applicants(); 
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
    <title>Participants Apply</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/libs/css/style.css">
    <link rel="stylesheet" href="assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">
    <!-- <link rel="stylesheet" href="//cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css"> -->
    <link rel="stylesheet" href="//cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
    <link rel="icon" href="https://www.sharktankthailand.com/wp-content/uploads/2020/11/cropped-2563-11-06-16_01_44-SharkTankThailand.Guideline.pdf-and-9-more-pages-Personal-Microsoft​-Edge-1-32x32.png" sizes="32x32" />
<link rel="icon" href="https://www.sharktankthailand.com/wp-content/uploads/2020/11/cropped-2563-11-06-16_01_44-SharkTankThailand.Guideline.pdf-and-9-more-pages-Personal-Microsoft​-Edge-1-192x192.png" sizes="192x192" />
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
                            <h2 class="pageheader-title">ข้อมูลผู้ลงทะเบียน</h2>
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
                            <!-- <h5 class="mb-0">ข้อมูลผู้ลงทะเบียน</h5> -->
                               <button  type="button" value="" class="type_status btn btn-info">All</button>
                                <button  type="button" value="pending review" class="type_status btn btn-danger">Pending</button>
                                <button  type="button" value="waiting document" class="type_status btn btn-warning">Waiting</button>
                                <button  type="button" value="document submitted" class="type_status btn btn-success">Document submitted</button>

                                 <!-- <h5 class="mb-0 d-inline">กลุ่มผู้เข้าออดิชั่น</h5>  -->
                            <p class="d-inline float-right"><button type="button" class="btn btn-success" id="addgroup"><i class="fas fa-plus"></i> เพิ่มกลุ่ม</button></p>
                            </div>
                            <div class="card-body">
                               
                                <div class="table-responsive">
                                    <table id="example" class="table table-striped table-bordered second " style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>ลำดับที่</th>
                                                <th>วันที่</th>
                                                <th>ชื่อธุรกิจ/ไอเดีย</th>
                                                <th>ชื่อผู้สมัคร</th>
                                                <th>อีเมล</th>
                                                <th>เบอรโทรศัพท์ติดต่อ</th>
                                                <th>ประเภทธุรกิจ</th>
                                                <th>ประเภทการจดทะเบียนธุรกิจ</th>
                                                <th>สถานะธุรกิจ</th>
                                                <th>เงินลงทุน</th>
                                                <th>หุ้น</th>
                                                <th>อธิบายธุรกิจของคุณ</th>
                                                <th>สถานะ</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                                <?php while($row = $info_applicants->fetch(PDO::FETCH_ASSOC)) {?>
                                                    <tr>
                                                         <td><?=$row['id_audition']?></td>
                                                        <td><?=$row['date']?></td>
                                                        <td><?=$row['business_name']?></td>
                                                        <td><?=$row['entrepreneur_name']?></td>
                                                        <td><?=$row['entrepreneur_email']?></td>
                                                        <td><?=$row['entrepreneur_tell']?></td>
                                                        <td><?=$row['business_type']?></td>
                                                        <td><?=$row['businees_registration_type']?></td>
                                                        <td><?=$row['businees_status']?></td>
                                                        <td><?=$row['investment']?></td>
                                                        <td><?=$row['shares']?>%</td>
                                                        <td><?=$row['business_detail']?></td>
                                                        <td><span class="badge-dot <?=get_status($row['status'])?> mr-1"></span><?=$row['status']?></td>
                                                        <td><button class="btn btn-info View_detail"><i class="fas fa-eye"></i></button></td>
                                                    </tr>
                                                    <?php } ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>ลำดับที่</th>
                                                <th>วันที่</th>
                                                <th>ชื่อธุรกิจ/ไอเดีย</th>
                                                <th>ชื่อผู้สมัคร</th>
                                                <th>อีเมล</th>
                                                <th>เบอรโทรศัพท์ติดต่อ</th>
                                                <th>ประเภทธุรกิจ</th>
                                                <th>สถานะธุรกิจ</th>
                                                <th>เงินลงทุน</th>
                                                <th>หุ้น</th>
                                                <th>สถานะ</th>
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
            </div>
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <div class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 text-right">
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
    <script src="assets/vendor/slimscroll/jquery.slimscroll.js"></script>
    <script src="assets/vendor/multi-select/js/jquery.multi-select.js"></script>
    <script src="assets/libs/js/main-js.js"></script>
    <!-- <script src="/js/sharktank_admin"></script> -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
    <script src="assets/font/vfs_fonts.js"></script>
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
            { visible: false, targets: 0 }, 
            { width: 100, targets: 1 }, 
            { width: 200, targets: 2 } ,  
            { width: 150, targets: 3 } ,
            { visible: false, targets: 4 }, 
            { visible: false,searchable: false, targets: 5 },
            { visible: false,searchable: false, targets: 8 }, 
            { visible: false,searchable: false, targets: 9 },{ visible: false,searchable: false, targets: 10 }
        ],
             order: [[1, 'desc']],
    "dom": 'Bfrtip',
        "buttons": [ 'searchPanes',
            'copy',  {
            extend: 'excel',
            title: 'ข้อมูลผู้ลงทะเบียนเข้าแข่งขัน (อัปเดตล่าสุด <?=date('d/m/Y')?>)'
        },
          'print', 'pageLength'
        ]          
        });
        $('#addgroup').click(function () {
            const data_array = data_all.rows('.selected').data();
            const result = [];
            var data = new FormData();

            data_array.map((number) => {result.push(number[0])})
           // console.log(JSON.stringify(result));
      var json_arr = JSON.stringify(result);
       Swal.fire({
  title: 'กรุณากรอกชื่อกลุ่ม',
  input: 'text',
  inputAttributes: {
    autocapitalize: 'off'
  },
  showCancelButton: true,
  confirmButtonText: 'บันทึก',
  showLoaderOnConfirm: true,
  preConfirm: (group_name) => {
      data.append('group_name', group_name);
      data.append("en_id", json_arr);

    return fetch('/api/sharktank-insert/group',{
    method: 'POST', // *GET, POST, PUT, DELETE, etc.
    body: data,
})
      .then(response => {
        if (!response.ok) {
          throw new Error(response.statusText)
        }
        return response.json()
      })
      .catch(error => {
        Swal.showValidationMessage(
          `Request failed: ${error}`
        )
      })
  },
  allowOutsideClick: () => !Swal.isLoading()
}).then((response) => {
    console.log(response);
  if (response.isConfirmed) {
   if(response.value.status == "success"){
                  //  foreach(d)
                    // .en_id
                    // for (let key in response.value.data) {
                    //     // console.log(key, '=>', response.data[key].message)
                    //     output += response.value.data[key][0].message + '<br>';
                    // }
                    // console.log(JSON.stringify(output));
                    Swal.fire('บันทึกรายการสำเร็จ','','success').then(function(){ 
                    location.reload();
                       });
                }
                else{
                     Swal.fire('บันทึกรายการไม่สำเร็จสำเร็จ',response.value.message,'error').then(function(){ 
                    location.reload();
                       });
                }
  }
})
    });
    // });
    $('#example tbody').on('click', 'tr', function () {
        $(this).toggleClass('selected');
    });
 $('#example tbody').on("click", ".View_detail", function() { 
   var datarow = data_all.row($(this).parent()).data();
   var check_word = "EN4";
    var post = new Object(); 
    post.id = datarow[0];
    if(!datarow[10].includes("document submitted") && !datarow[10].includes("enrolled"))
        runmodal_register(post);
    else
        runmodal_audition(post);
  });
  $('.type_status').click(function (){
           data_all.search($(this).val()).draw();
       });
//audition ใส่ๆไว้หน้าเดียวกัน ทำปุ่ม reject สำรหับสงเมลใหม่และปุ่มโยทิ้งถัง
  function runmodal_register(post){
    $('#contianer_modals').load('modal/view-register',post,function(){
            $("#modal").modal('show');
        });
  }
   function runmodal_audition(post){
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