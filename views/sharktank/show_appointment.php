
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Application Form - Shark tank thailand</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
  <link rel="icon" href="https://www.sharktankthailand.com/wp-content/uploads/2020/11/cropped-2563-11-06-16_01_44-SharkTankThailand.Guideline.pdf-and-9-more-pages-Personal-Microsoft​-Edge-1-32x32.png" sizes="32x32" />
<link rel="icon" href="https://www.sharktankthailand.com/wp-content/uploads/2020/11/cropped-2563-11-06-16_01_44-SharkTankThailand.Guideline.pdf-and-9-more-pages-Personal-Microsoft​-Edge-1-192x192.png" sizes="192x192" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">
 

  <style>
  /* .bg { 
  background-image: url("https://www.sharktankthailand.com/wp-content/uploads/2020/11/B-scaled.jpg");

  height: 100%; 

  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
} */
hr {
  margin-top: 1rem;
  margin-bottom: 1rem;
  border: 0;
  border-top: 1px solid rgba(0, 0, 0, 0.1);
}
.required-field::after {
    content: "*";
    color: red;
}
html,body{
font-family: 'Roboto', sans-serif;

  background: url("https://www.sharktankthailand.com/wp-content/uploads/2020/11/B-scaled.jpg") no-repeat center center fixed; 
  -webkit-background-size: cover;
  -moz-background-size: cover;
  -o-background-size: cover;
  background-size: cover;
}
/* Center the loader */
#loader {
  position: absolute;
  left: 50%;
  top: 100%;
  z-index: 1;
  width: 120px;
  height: 120px;
  margin: -76px 0 0 -76px;
  border: 16px solid #f3f3f3;
  border-radius: 50%;
  border-top: 16px solid #3498db;
  -webkit-animation: spin 2s linear infinite;
  animation: spin 2s linear infinite;
}

@-webkit-keyframes spin {
  0% { -webkit-transform: rotate(0deg); }
  100% { -webkit-transform: rotate(360deg); }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Add animation to "page content" */
.animate-bottom {
  position: relative;
  -webkit-animation-name: animatebottom;
  -webkit-animation-duration: 1s;
  animation-name: animatebottom;
  animation-duration: 1s
}

@-webkit-keyframes animatebottom {
  from { bottom:-100px; opacity:0 } 
  to { bottom:0px; opacity:1 }
}

@keyframes animatebottom { 
  from{ bottom:-100px; opacity:0 } 
  to{ bottom:0; opacity:1 }
}

</style>
</head>
<body class="bg">
<nav class="navbar navbar-expand-sm navbar-dark shadow-5-strong">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><img class="site-logo hidden-xs" src="https://www.sharktankthailand.com/wp-content/uploads/2022/11/SharkTankTH_Logo-1.png" alt="Shark Tank Thailand"></a>
  </div>
</nav>
<div class="container">
  <h2 class="text-center text-white mt-2 mb-3">ข้อมูลผู้ออดิชั่นวันที่ <?= date("d/m/Y", strtotime($date));  ?></h2>
    <div class="card mb-3">
        <div class="card-header">
            ข้อมูลผู้ออดิชั่น
        </div>
        <div class="card-body">
                   <div class="table-responsive">
                                    <table id="info_audition" class="table table-bordered nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                            <th>ลำดับ</th>
                                                <th>รหัสออดิชั่น</th>
                                                <th>ชื่อธุรกิจ/ไอเดีย</th>
                                                <th>ชื่อผู้สมัคร</th>
                                                <th>ดูรายละเอียด</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                                <?php while($row = $infoaudition_bydate->fetch(PDO::FETCH_ASSOC)) {?>
                                                    <tr>
                                                    <td><?=$row['id']?></td>
                                                         <td><?=$row['id_audition']?></td>
                                                        <td><?=mb_substr($row['business_name'],0,20).'...'?></td>
                                                        <td><?=$row['entrepreneur_name']?></td>
                                                        <td><button class="btn btn-info View_detail">ดูรายละเอียด</button></td>
                                                    </tr>
                                                    <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                </div>
    </div>

 <div id="contianer_modals"></div>
   <script src="../assets/vendor/jquery/jquery-3.3.1.min.js"></script>
     <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>

    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
    
    <script>
      var data_all = $('#info_audition').DataTable({
       responsive: true,
        });
    // });
 $('#info_audition tbody').on("click", ".View_detail", function() { 
   var datarow = data_all.row($(this).parent()).data();
    var post = new Object(); 
    post.id = datarow[1];
     post.status = "enrolled";
      $('#contianer_modals').load('../modal/view-audition',post,function(){
            $("#modal").modal('show');
        });
  });
   
  </script>
</body>
</html>
