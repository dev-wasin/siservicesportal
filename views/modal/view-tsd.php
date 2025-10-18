
<?php 
// $info_payment = $db->getdata_payment($_POST["id_cus"]); 
$info_cus = $db->getdata_customer_tsd($_POST["id_cus"]);
$info_cus_treatment = $db->getdata_tretment_tsd($_POST["id_cus"]);


// $info_history = $db->getdata_history($_POST["id_cus"]);
// $info_tb = $db->getdata_tretment_balace($_POST["id_cus"]);
// $info_payment_black = $db->getdata_payment_black($_POST["id_cus"]);
// $info_tretment_ksc = $db->getdata_treatment_ksc($_POST["id_cus"]);
?>
<style>
    .modal-lg {
    max-width: 80% !important;
}
</style>
<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" id="modal" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
   <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">INFO</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <div class="card">
                            <div class="card-header">
                            <h5 class="mb-0">ข้อมูลลูกค้า</h5>
                            </div>
                            <div class="card-body">
                                <form class="needs-validation" novalidate id="form_edit">
                                        <div class="form-row" >
                                              <div class="col-xl-6 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">รหัสลูกค้า</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="name_th" placeholder="<?=$info_cus["Code"]?>" aria-describedby="inputGroupPrepend" >
                                                    
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">ชื่อ-นามสกุลลูกค้า</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="name_th" placeholder="<?=$info_cus["FullName"]?>" aria-describedby="inputGroupPrepend" >
                                                    
                                                </div>
                                            </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="col-xl-6 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">สาขา</label>
                                                <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                        </div>
                                                        <input type="text" class="form-control" id="name_en" placeholder="<?=$info_cus["Branch"]?>" aria-describedby="inputGroupPrepend">
                                                       
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">เพศ</label>
                                                    <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="nickname" placeholder="<?=$info_cus["Genter"]?>" aria-describedby="inputGroupPrepend" >
                                                   
                                                    </div>
                                            </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom02">วัน/เดือน/ปีเกิด</label>
                                                   <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-hand-pointer"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="position" placeholder="<?=$info_cus["BirthDate"]?>"  aria-describedby="inputGroupPrepend" >
                                                    
                                                </div>
                                                   
                                                </div>
                                            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustomUsername">ที่อยู่</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-chart-area"></i></span>
                                                    </div>
                                                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="2" readonly><?=$info_cus["Address"]?></textarea>
                                                   
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-2">
                                                <label for="validationCustom03">อาชีพ</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-building"></i></span>
                                                    </div>
                                                <input type="text" class="form-control" id="part" placeholder="<?=(isset($info_cus["Career"]) ? $info_cus["Career"] : "-")?>" >
                                                </div>
                                            </div>
                                             <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-2">
                                                <label for="validationCustom03">เบอร์โทร</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-building"></i></span>
                                                    </div>
                                                <input type="text" class="form-control" id="part" placeholder="<?=$info_cus["tel"]?>" >
                                                </div>
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-2">
                                               <label for="exampleDataList" class="form-label">วันที่ลงทะเบียน</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-user"></i></span>
                                                    </div>
                                                <input type="text" class="form-control" id="name_approver" name="name_approvel" placeholder="<?=$info_cus["RegisterDate"]?>" readonly>
                                                </div>
                                             </div>
                                            </div>
                                             <div class="form-row">
                                            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-2">
                                                <label for="validationCustom03">used prepaid</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-user"></i></span>
                                                    </div>
                                                  <textarea class="form-control" id="exampleFormControlTextarea1" rows="2" readonly><?=$info_cus["comment"]?></textarea>
                                                </div>
                                            </div>
                                             <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-2">
                                                <label for="validationCustom03">สุขภาพ</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-building"></i></span>
                                                    </div>
                                                <input type="text" class="form-control" id="part" placeholder="<?=(isset($info_cus["Health"]) ? $info_cus["Health"] : "-")?>" >
                                                </div>
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-2">
                                               <label for="exampleDataList" class="form-label">ปัญหา</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-user"></i></span>
                                                    </div>
                                                <input type="text" class="form-control" id="name_approver" name="name_approvel" placeholder="<?=(isset($info_cus["Problem"]) ? $info_cus["Problem"] : "-")?>" readonly>
                                                </div>
                                             </div>
                                            </div>
                                            </form>
                                        </div>
                                </div>
                                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
  <li class="nav-item">
    <a class="nav-link active" id="history_payment-tab" data-toggle="pill" href="#history_payment" role="tab" aria-controls="pills-home" aria-selected="true">Treatment Balance</a>
  </li>
</ul>
<div class="tab-content" id="pills-tabContent">
  <div class="tab-pane fade show active" id="history_payment" role="tabpanel" aria-labelledby="history_payment-tab">
      <div class="card" id="paymeny_history">
                            <div class="card-header">
                            <h5 class="mb-0">Treatment Balance</h5>
                            </div>
                            <div class="card-body">
                                            <table id="history_tsd" class="table table-striped" style="width:100%">
                                                <thead >
                                                    <tr>
                                                       <th rowspan="2">No.</th>
                                                        <th rowspan="2">Treatment</th>
                                                        <th colspan="4" style="text-align:center">Balance</th>
                                                        <th rowspan="2">Create Date</th> 
                                                        <th rowspan="2">Expire Date</th> 
                                                        <th rowspan="2">Owner</th> 
                                                        <th rowspan="2">Receipt</th> 
                                                    </tr>
                                                    <tr>
                                                        <th>T</th>
                                                        <th>U.Price</th>
                                                        <th>F</th>
                                                        <th>E</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                 <?php while($info = $info_cus_treatment->fetch(PDO::FETCH_ASSOC)) {?>
                                                <tr>
                                                <td><?=$info["id"]?></td>
                                                <td><?=$info["treatment"]?></td>
                                                <td><?=$info["balance_T"]?></td>
                                                <td><?=number_format($info["UPrice"], 2 )?></td>
                                                <td><?=$info["balance_F"]?></td>
                                                <td><?=$info["balance_E"]?></td>
                                                <td><?=$info["CreateDate"]?></td>
                                                <td><?=$info["ExpiredDate"]?></td>
                                                <td><?=$info["Owner"]?></td>
                                                <td><?=$info["Receipt"]?></td>
                                            </tr>
                                            <?php } ?>
                                                </tbody>
                                                </table>
                                                 </div>
                                                 </div>
  </div>
</div>
                                        
                                                   
                                        
                                         
                                                 </div>
               
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">ปิดหน้าต่าง</button>
        <button type="button" class="btn btn-primary" id="submit">บันทึก</button>
      </div>
    </div>
  </div>
</div>

<script>
    $(document).ready(function () {
    $('#history_tsd').DataTable({
        order: [[0, 'desc']],
        dom: 'Bfrtip',
        buttons: [
            'copy', 'excel', {
            extend: 'print',
            text: 'Print',
            exportOptions: {
                columns: ':visible',
            },
            customize: function (win) {
               $(win.document.body).prepend('<h2>Treatment of <?=$info_cus["Code"]?>' + ' ' + '<?=$info_cus["FullName"]?></h2>');
               $(win.document.body).find('h1').text('');
            }
        },'pageLength'
        ]
    });

    // $('#history_tsd').DataTable({
    //     order: [[0, 'desc']],
    //        "dom": 'Bfrtip',
    //     "buttons": [ 
    //         'copy', 'excel',
    //         { // กำหนดพิเศษเฉพาะปุ่ม pdf
    //             "extend": 'pdf', // ปุ่มสร้าง pdf ไฟล์
    //             "text": 'PDF', // ข้อความที่แสดง
    //             "pageSize": 'A4',   // ขนาดหน้ากระดาษเป็น A4            
    //             "customize":function(doc){ // ส่วนกำหนดเพิ่มเติม ส่วนนี้จะใช้จัดการกับ pdfmake
    //                 // กำหนด style หลัก
    //                 doc.defaultStyle = {
    //                     font:'THSarabun',
    //                     fontSize:16                                 
    //                 };
    //             }
    //         }, // สิ้นสุดกำหนดพิเศษปุ่ม pdf
    //         'print' , 'pageLength'
    //     ]   
    // });
});


    </script>