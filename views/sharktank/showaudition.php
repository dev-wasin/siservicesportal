
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Application Form - Shark tank thailand</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css"> -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
  <link rel="icon" href="https://www.sharktankthailand.com/wp-content/uploads/2020/11/cropped-2563-11-06-16_01_44-SharkTankThailand.Guideline.pdf-and-9-more-pages-Personal-Microsoft​-Edge-1-32x32.png" sizes="32x32" />
<link rel="icon" href="https://www.sharktankthailand.com/wp-content/uploads/2020/11/cropped-2563-11-06-16_01_44-SharkTankThailand.Guideline.pdf-and-9-more-pages-Personal-Microsoft​-Edge-1-192x192.png" sizes="192x192" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">

  <style>

html,body{
font-family: 'Roboto', sans-serif;

  background: url("https://www.sharktankthailand.com/wp-content/uploads/2020/11/B-scaled.jpg") no-repeat center center fixed; 
  -webkit-background-size: cover;
  -moz-background-size: cover;
  -o-background-size: cover;
  background-size: cover;
}

</style>
</head>
<body >
<nav class="navbar navbar-expand-sm navbar-dark shadow-5-strong">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><img class="site-logo hidden-xs" src="https://www.sharktankthailand.com/wp-content/uploads/2022/11/SharkTankTH_Logo-1.png" alt="Shark Tank Thailand"></a>
  </div>
</nav>
<div class="container">
  <h2 class="text-center text-white mt-2 mb-3">ข้อมูลผู้ออดิชั่น กลุ่ม <?=$groups_name?></h2>
    <div class="card mb-3">
        <div class="card-header">
            ข้อมูลผู้ออดิชั่น
        </div>
        <div class="card-body">
                   <div class="table-responsive">
                                    <table id="info_audition" class="table table-bordered nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>รหัสออดิชั่น</th>
                                                <th>ชื่อธุรกิจ/ไอเดีย</th>
                                                <th>รายละเอียดธุรกิจ</th>

                                                <th>ปีที่1 พ.ศ.</th>
                                                <th>ยอดขายเป็นจำนวนเงิน (บาท)</th>
                                                <th>คิดเป็นกำไร (%)</th>
                                                <th>คิดกำไรเป็นจำนวนเงิน (บาท)</th>

                                                <th>ปีที่2 พ.ศ.</th>
                                                <th>ยอดขายเป็นจำนวนเงิน (บาท)</th>
                                                <th>คิดเป็นกำไร (%)</th>
                                                <th>คิดกำไรเป็นจำนวนเงิน (บาท)</th>

                                                <th>ปีที่3 พ.ศ.</th>
                                                <th>ยอดขายเป็นจำนวนเงิน (บาท)</th>
                                                <th>คิดเป็นกำไร (%)</th>
                                                <th>คิดกำไรเป็นจำนวนเงิน (บาท)</th>

                                                <th>ชื่อผู้สมัคร</th>
                                                 <th>อีเมล</th>
                                                  <th>เบอร์โทรศัพท์</th>
                                                <th>เงินลงทุน</th>
                                                <th>หุ้น</th>
                                                 <th>ประเภทธุรกิจ</th>
                                                <th>สถานะธุรกิจ</th>
                                                 <th>ลักษณะธุรกิจ</th>
                                                 <th>สถานะ</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                                <?php while($row = $info_audition_group->fetch(PDO::FETCH_ASSOC)) {?>
                                                    <tr>
                                                         <td><?=$row['id_audition']?></td>
                                                        <td><?=mb_substr($row['business_name'],0,50).'....'?></td>
                                                        <td><?=$row['business_detail']?></td>
                                                        
                                                        <td><?=$row['sale_year_1']?></td>
                                                        <td><?=number_format($row['sale_1'])?></td>
                                                        <td><?=$row['profit_1']?></td>
                                                        <td><?=number_format($row['profit_sale_1'])?></td>

                                                        <td><?=$row['sale_year_2']?></td>
                                                        <td><?=number_format($row['sale_2'])?></td>
                                                        <td><?=$row['profit_2']?></td>
                                                        <td><?=number_format($row['profit_sale_2'])?></td>

                                                        <td><?=$row['sale_year_3']?></td>
                                                        <td><?=number_format($row['sale_3'])?></td>
                                                        <td><?=$row['profit_3']?></td>
                                                        <td><?=number_format($row['profit_sale_3'])?></td>

                                                        <td><?=$row['entrepreneur_name']?></td>
                                                         <td><?=$row['entrepreneur_email']?></td>
                                                          <td><?=$row['entrepreneur_tell']?></td>
                                                         <td><?=number_format($row['investment'])?></td>
                                                        <td><?=$row['shares']?></td>
                                                         <td><?=$row['business_type']?></td>
                                                        <td><?=$row['businees_status']?></td>
                                                        <td><?=$row['your_personality']?></td>
                                                         <td><?=$row['status']?></td>
                                                        <td><button class="btn btn-info View_detail"><i class="fas fa-eye"></i></button></td>
                                                    </tr>
                                                    <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                </div>
    </div>

 <div id="contianer_modals"></div>
   <script src="https://code.jquery.com/jquery-3.5.1.js"></script>

     <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
    <script src="//cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
        <script src="//cdn.datatables.net/buttons/1.4.1/js/buttons.html5.min.js"></script>
    <script src="//cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

    <script>
      var data_all = $('#info_audition').DataTable({
       responsive: true, "dom": 'Bfrtip',
        "buttons": [  {
            extend: 'excel',
            title: 'ข้อมูลผู้กลุ่มผู้เข้าออดิชั่น กลุ่มที่ <?=$groups_name.' ('.date('d/m/Y').')'?>'
        }],   columnDefs: [
            { width: 100, targets: 1 }, 
            { width: 200, targets: 2 ,visible: false,searchable: false} , 
            { width: 200, targets: 3 ,visible: false,searchable: false},
            { width: 200, targets: 4 ,visible: false,searchable: false},
            { width: 200, targets: 5 ,visible: false,searchable: false},
            { width: 200, targets: 6 ,visible: false,searchable: false},
            { width: 200, targets: 7 ,visible: false,searchable: false},
            { width: 200, targets: 8 ,visible: false,searchable: false},
            { width: 200, targets: 9 ,visible: false,searchable: false},
            { width: 200, targets: 10 ,visible: false,searchable: false},
            { width: 200, targets: 11 ,visible: false,searchable: false},
            { width: 200, targets: 12 ,visible: false,searchable: false},
            { width: 200, targets: 13 ,visible: false,searchable: false},
            { width: 200, targets: 14 ,visible: false,searchable: false},
            { width: 150, targets:15 } ,  
             { visible: false,searchable: false, targets: 16 },{ visible: false,searchable: false, targets: 17 }, { visible: false,searchable: false, targets: 18 }, 
            { visible: false,searchable: false, targets: 19 },{ visible: false,searchable: false, targets: 20} ,{visible: false,searchable: false, targets: 21 }
        ,{visible: false,searchable: false, targets: 22 },{visible: false,searchable: false, targets: 23 }]
        });
    // });
     </script>

       <script src="../../../assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
       <script>
 $('#info_audition tbody').on("click", ".View_detail", function() { 
   var datarow = data_all.row($(this).parent()).data();
    var post = new Object(); 
    post.id = datarow[0];
     post.status = "enrolled";
      $('#contianer_modals').load('../modal/view-audition',post,function(){
            $("#modal").modal('show');
        });
  });
   
  </script>
</body>
</html>
