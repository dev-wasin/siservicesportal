<?php 
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
$info_service = $db->get_infoservice(); 
?>
<!doctype html>
<html lang="en">
 
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Service Online</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../../../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="../../../assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="../../../assets/libs/css/style.css">
    <link rel="stylesheet" href="../../../assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="//cdn.datatables.net/buttons/1.4.1/css/buttons.dataTables.min.css">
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
                <a class="navbar-brand" href="https://siservicesportal.slimupcenter.co.th/service-online">Service Online</a>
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
                                                        <a class="nav-link" href="../../../data-pos/customer/suc/">ข้อมูลลูกค้า</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="#" data-toggle="collapse" aria-expanded="false" data-target="#submenu-1-3" aria-controls="submenu-1-3">TSD</a>
                                            <div id="submenu-1-3" class="collapse submenu" style="">
                                                <ul class="nav flex-column">
                                                    <li class="nav-item">
                                                        <a class="nav-link" href="../../../data-pos/customer/tsd/">ข้อมูลลูกค้า</a>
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
                            <h2 class="pageheader-title">รายการ</h2>
                            <!-- <p class="pageheader-text">Proin placerat ante duiullam scelerisque a velit ac porta, fusce sit amet vestibulum mi. Morbi lobortis pulvinar quam.</p> -->
                            <div class="page-breadcrumb">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">Dashboard</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">ข้อมูลลูกค้า</li>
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
                            <h5 class="mb-0">คำร้องขอบริการ</h5>
                                <!-- <p>This example shows DataTables and the Buttons extension being used with the Bootstrap 4 framework providing the styling.</p> -->
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="info_service" class="table table-striped table-bordered second" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>วันที่บันทึกรายการ</th>
                                                <th>ชื่อ-นามสกุล</th>
                                                <th>หมวหมู่</th>
                                                <th>รายละเอียด</th>
                                                <th>ความสำคัญ</th>
                                                <th>ผู้รับงาน</th>
                                                <th>สถานะ</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                       <tbody>
                                                <?php while($row = $info_service->fetch(PDO::FETCH_ASSOC)) {?>
                                                    <tr>
                                                         <td><?=$row["adddate"]?></td>
                                                        <td><?=$row["name_emp"]?></td>
                                                        <td><?=$row["service_catgory"].'/'.$row["service_subcatgory"]?></td>
                                                        <td><?=$row["service_detailP"]?></td>
                                                        <td><?=$row["service_priority"]?></td>
                                                        <td><?=$row["name_technician"]?></td>
                                                        <td><span class="badge-dot badge-warning mr-1"></span><?=$row["service_status"]?></td>
                                                        <td> <button class="btn btn-block btn-primary" onclick="loadAndShowModal('<?=$row['service_ref_code']?>');">รายละเอียด</button></td>
                                                    </tr>
                                                   <?php } ?>
                                                </tbody>
                                        <tfoot>
                                            <tr>
                                                  <th>วันที่บันทึกรายการ</th>
                                                <th>ชื่อ-นามสกุล</th>
                                                <th>หมวหมู่</th>
                                                <th>รายละเอียด</th>
                                                <th>ความสำคัญ</th>
                                                <th>ผู้รับงาน</th>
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
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <div class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                            Copyright © 2022 Service Online. All rights reserved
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
    <script src="../../../assets/font/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
    <script src="//cdn.datatables.net/buttons/1.4.1/js/buttons.html5.min.js"></script>
    <script src="//cdn.datatables.net/buttons/1.4.1/js/buttons.print.min.js"></script>
    <script src="//cdn.datatables.net/buttons/1.4.1/js/dataTables.buttons.min.js"></script>
  <!-- <script src="//https://code.jquery.com/jquery-3.5.1.js"></script>
 <script src="//https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script> -->
 <script src="//cdn.datatables.net/searchpanes/2.0.2/js/dataTables.searchPanes.min.js"></script>
 <script src="//cdn.datatables.net/select/1.4.0/js/dataTables.select.min.js"></script>
 <!-- <script src="//https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script> -->
    <script>
        $(document).ready(function () {
    $('#info_service').DataTable({
        order: [[0, 'asc']],
    });
});
 function loadAndShowModal(ref_code){
    var post = new Object(); 
    post.ref_code = ref_code;
    $('#contianer_modals').load('/modal/view-service',post,function(){
            $("#modal").modal('show');
        });

}
//         pdfMake.fonts = {
//    THSarabun: {
//      normal: 'THSarabun.ttf',
//      bold: 'THSarabun-Bold.ttf',
//      italics: 'THSarabun-Italic.ttf',
//      bolditalics: 'THSarabun-BoldItalic.ttf'
//    }
// }
//     // $(document).ready(function () {
//         var data_all = $('#example').DataTable({
//             "processing": true,
//             "serverSide": true,
//             //"bPaginate"  : false,
//             "ajax": {
//                 'url':'../../../server-site/server_processing.php',
//                 'type': 'POST',
//                 'data': { 
//                     'brand': '<?=$company?>', 
//                 },
//             },
//             "columnDefs": [{"targets": [5],"data":null,
//                 "render": function (data, type, row, meta) {
//                  return `<button  type="button"  class="View_detail btn btn-info">ดูรายละเอียด</button>`;
//             }
//         }
//     ],
//     "dom": 'Bfrtip',
//         "buttons": [ 'searchPanes',
//             'copy', 'excel',
//             { // กำหนดพิเศษเฉพาะปุ่ม pdf
//                 "extend": 'pdf', // ปุ่มสร้าง pdf ไฟล์
//                 "text": 'PDF', // ข้อความที่แสดง
//                 "pageSize": 'A4',   // ขนาดหน้ากระดาษเป็น A4            
//                 "customize":function(doc){ // ส่วนกำหนดเพิ่มเติม ส่วนนี้จะใช้จัดการกับ pdfmake
//                     // กำหนด style หลัก
//                     doc.defaultStyle = {
//                         font:'THSarabun',
//                         fontSize:16                                 
//                     };
//                     // กำหนดความกว้างของ header แต่ละคอลัมน์หัวข้อ
//                     // doc.content[1].table.widths = [ 50, 'auto', '*', '*' ];
//                     // doc.styles.tableHeader.fontSize = 16; // กำหนดขนาด font ของ header
//                     // var rowCount = doc.content[1].table.body.length; // หาจำนวนแะวทั้งหมดในตาราง
//                     // // วนลูปเพื่อกำหนดค่าแต่ละคอลัมน์ เช่นการจัดตำแหน่ง
//                     // for (i = 1; i < rowCount; i++) { // i เริ่มที่ 1 เพราะ i แรกเป็นแถวของหัวข้อ
//                     //     doc.content[1].table.body[i][0].alignment = 'center'; // คอลัมน์แรกเริ่มที่ 0
//                     //     doc.content[1].table.body[i][1].alignment = 'center';
//                     //     doc.content[1].table.body[i][2].alignment = 'left';
//                     //     doc.content[1].table.body[i][3].alignment = 'right';
//                     // };                                  
//                     // console.log(doc); // เอาไว้ debug ดู doc object proptery เพื่ออ้างอิงเพิ่มเติม
//                 }
//             }, // สิ้นสุดกำหนดพิเศษปุ่ม pdf
//             'print' , 'pageLength'
//         ]          
//         });
//     // });
 $('#example tbody').on("click", ".View_detail", function() { 
   var datarow = data_all.row($(this).parent()).data();
    var post = new Object(); 
    post.id_cus = datarow[0];
    post.brand = '<?=$company?>';
    runmodal(post);
  });
   $('.type_customer').on("click", function() { 
    data_all.search(this.value).draw();
  });
  function runmodal(post){
    $('#contianer_modals').load('../../../modal/view',post,function(){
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