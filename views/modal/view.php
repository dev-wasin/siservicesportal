<?php 
$info_payment = $db->getdata_payment($_POST["id_cus"]); 
$info_cus = $db->getdata_customer($_POST["id_cus"]);
$info_history = $db->getdata_history($_POST["id_cus"]);
$info_tb = $db->getdata_tretment_balace($_POST["id_cus"]);
$info_payment_black = $db->getdata_payment_black($_POST["id_cus"]);
$info_tretment_ksc = $db->getdata_treatment_ksc($_POST["id_cus"]);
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
                                                <input type="text" class="form-control" id="part" placeholder="<?=isset($info_cus["Career"]) ? $info_cus["Career"] : "-"?>" >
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
                                                <label for="validationCustom03">หมายเหตุ</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-building"></i></span>
                                                    </div>
                                                <input type="text" class="form-control" id="part" placeholder="<?=$info_cus["Comment"]?>" >
                                                </div>
                                            </div>
                                             <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-2">
                                                <label for="validationCustom03">สุขภาพ</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-building"></i></span>
                                                    </div>
                                                <input type="text" class="form-control" id="part" placeholder="<?=isset($info_cus["Health"]) ? $info_cus["Health"] : "-"?>" >
                                                </div>
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-2">
                                               <label for="exampleDataList" class="form-label">ปัญหา</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-user"></i></span>
                                                    </div>
                                                <input type="text" class="form-control" id="name_approver" name="name_approvel" placeholder="<?=isset($info_cus["Problem"]) ? $info_cus["Problem"] : "-"?>" readonly>
                                                </div>
                                             </div>
                                            </div>
                                            </form>
                                        </div>
                                </div>
                                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
  <li class="nav-item">
    <a class="nav-link active" id="history_payment-tab" data-toggle="pill" href="#history_payment" role="tab" aria-controls="pills-home" aria-selected="true">History Payment</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" id="tretment_balance-tab" data-toggle="pill" href="#tretment_balance" role="tab" aria-controls="pills-profile" aria-selected="false">Tretment Balance</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" id="history_customer-tab" data-toggle="pill" href="#history_customer" role="tab" aria-controls="pills-contact" aria-selected="false">History Customer</a>
  </li>
   <li class="nav-item">
    <a class="nav-link" id="history_payment_VAT-tab" data-toggle="pill" href="#history_payment_VAT" role="tab" aria-controls="pills-contact" aria-selected="false">History Payment (VAT)</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" id="tretment_balance_ksc-tab" data-toggle="pill" href="#tretment_balance_ksc" role="tab" aria-controls="pills-contact" aria-selected="false">Tretment Balance(ksc)</a>
  </li>
</ul>
<div class="tab-content" id="pills-tabContent">
  <div class="tab-pane fade show active" id="history_payment" role="tabpanel" aria-labelledby="history_payment-tab">
      <div class="card" id="paymeny_history">
                            <div class="card-header">
                            <h5 class="mb-0">History Payment</h5>
                            </div>
                            <div class="card-body">
                                            <table id="hp" class="table table-striped">
                                                <thead>
                                                    <tr>
                                                    <th scope="col">สาขา</th>
                                                    <th scope="col">เลขที่เอกสาร</th>
                                                    <th scope="col">วันที่</th>
                                                    <th scope="col">รหัสลูกค้า</th>
                                                    <th scope="col">ชื่อลูกค้า</th>
                                                    <th scope="col">ยอดคงเหลือ</th>
                                                    <th scope="col">ประเภท</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                 <?php while($info = $info_payment->fetch(PDO::FETCH_ASSOC)) {?>
                                                <tr>
                                                <td><?=$info["br"]?></td>
                                                <td><?=$info["docnum"]?></td>
                                                <td><?=$info["docdate"]?></td>
                                                <td><?=$info["cardcode"]?></td>
                                                <td><?=$info["cardname"]?></td>
                                                <td><?=$info["Amt"]?></td>
                                                <td><?=$info["Type"]?></td>
                                            </tr>
                                            <?php } ?>
                                                </tbody>
                                                </table>
                                                 </div>
                                                 </div>
  </div>
  <div class="tab-pane fade" id="history_customer" role="tabpanel" aria-labelledby="history_customer-tab"><div class="card" >
                                                    <div class="card-header">
                                                    <h5 class="mb-0">History Customer </h5>
                                                    </div>
                                                    <div class="card-body">
                                                <table id="history" class="table table-striped">
                                                <thead>
                                                    <tr>
                                                    <th scope="col">วันที่</th>
                                                    <th scope="col">บริการ</th>
                                                    <th scope="col">เลขที่เอกสาร</th>
                                                    <th scope="col">สถานะ</th>
                                                    <th scope="col">นักบำบัด</th>
                                                    <th scope="col">สาขา</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                 <?php while($info = $info_history->fetch(PDO::FETCH_ASSOC)) {?>
                                                <tr>
                                                <td><?=$info["Date"]?></td>
                                                <td><?=$info["TrName"]?></td>
                                                <td><?=$info["SlipNo"]?></td>
                                                <td><?=$info["Status"]?></td>
                                                <td><?=$info["Therapist"]?></td>
                                                <td><?=$info["Br"]?></td>
                                            </tr>
                                            <?php } ?>
                                                </tbody>
                                                </table>
                                                 </div>
                                        </div></div>
  <div class="tab-pane fade" id="tretment_balance" role="tabpanel" aria-labelledby="tretment_balance-tab">
    <div class="card" >
                                                    <div class="card-header">
                                                    <h5 class="mb-0">Tretment Balance</h5>
                                                    </div>
                                                    <div class="card-body">
                                                <table id="tb" class="table table-striped">
                                                <thead>
                                                    <tr>
                                                    <th scope="col">Tretment</th>
                                                    <th scope="col">T</th>
                                                    <th scope="col">Upice</th>
                                                    <th scope="col">F</th>
                                                    <th scope="col">E</th>
                                                    <th scope="col">Created</th>
                                                    <th scope="col">Expired</th>
                                                    <th scope="col">Owner</th>
                                                    <th scope="col">Receipt</th>
                                                    <th scope="col">Remark</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                 <?php while($info = $info_tb->fetch(PDO::FETCH_ASSOC)) {?>
                                                <tr>
                                                <td><?=$info["Pname"]?></td>
                                                <td><?=$info["Bal_T"]?></td>
                                                <td><?=$info["Uprice"]?></td>
                                                <td><?=$info["Bal_F"]?></td>
                                                <td><?=$info["Bal_E"]?></td>
                                                <td><?=$info["Created"]?></td>
                                                <td><?=$info["Expired"]?></td>
                                                <td><?=$info["Owner"]?></td>
                                                <td><?=$info["Receipt"]?></td>
                                                <td><?=$info["Remark"]?></td>
                                            </tr>
                                            <?php } ?>
                                                </tbody>
                                                </table>
                                                 </div>
                                        </div></div>
  <div class="tab-pane fade" id="history_payment_VAT" role="tabpanel" aria-labelledby="history_payment_VAT-tab">
                                            <div class="card" >
                                                    <div class="card-header">
                                                    <h5 class="mb-0">History Payment(VAT)</h5>
                                                    </div>
                                                    <div class="card-body">
                                                <table id="hpb" class="table table-striped">
                                                <thead>
                                                    <tr>
                                                    <th scope="col">Date</th>
                                                    <th scope="col">Receipt</th>
                                                    <th scope="col">Net</th>
                                                    <th scope="col">Vat</th>
                                                    <th scope="col">Total</th>
                                                    <th scope="col">Cash</th>
                                                    <th scope="col">Credit</th>
                                                    <th scope="col">CreditCard</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                 <?php while($info = $info_payment_black->fetch(PDO::FETCH_ASSOC)) {?>
                                                <tr>
                                                <td><?=$info["Date"]?></td>
                                                <td><?=$info["Receipt"]?></td>
                                                <td><?=$info["Net"]?></td>
                                                <td><?=$info["Vat"]?></td>
                                                <td><?=$info["Total"]?></td>
                                                <td><?=$info["Cash"]?></td>
                                                <td><?=$info["Credit"]?></td>
                                                <td><?=$info["CreditCard"]?></td>
                                            </tr>
                                            <?php } ?>
                                                </tbody>
                                                </table>
                                                 </div>
                                        </div></div>
                                          <div class="tab-pane fade "  id="tretment_balance_ksc" role="tabpanel" aria-labelledby="tretment_balance_ksc-tab" >
                                            <div class="card" >
                                                    <div class="card-header">
                                                    <h5 class="mb-0">Tretment Balance (KSC)</h5>
                                                    </div>
                                                    <div class="card-body">
                                                <table id="tbksc" class="table table-striped display nowrap" style="width:100%">
                                                <thead>
                                                    <tr>
                                                    <th scope="col">Contact_ID</th>
                                                    <th scope="col">Start</th>
                                                    <th scope="col">Expire</th>
                                                    <th scope="col">Contract_status</th>
                                                    <th scope="col">Contract_type</th>
                                                    <th scope="col">Package_name</th>
                                                    <th scope="col">Out_standing</th>
                                                    <th scope="col">Service_id</th>
                                                    <th scope="col">Service_Name</th>
                                                    <th scope="col">Service_type</th>
                                                    <th scope="col">Balance</th>
                                                    <th scope="col">QTY</th>
                                                    <th scope="col">remark</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                 <?php while($info = $info_tretment_ksc->fetch(PDO::FETCH_ASSOC)) {?>
                                                <tr>
                                                <td><?=$info["contract_id"]?></td>
                                                <td><?=$info["startdate"]?></td>
                                                <td><?=$info["expirydate"]?></td>
                                                <td><?=$info["status"]?></td>
                                                <td><?=$info["contract_type"]?></td>
                                                <td><?=$info["package_name"]?></td>
                                                <td><?=$info["outstanding"]?></td>
                                                <td><?=$info["product_code"]?></td>
                                                <td><?=$info["product_name"]?></td>
                                                <td><?=$info["item_type"]?></td>
                                                <td><?=$info["item_balace"]?></td>
                                                <td><?=$info["item_quantity"]?></td>
                                                <td><button type="button" class="btn btn-primary remark" id="remark_btn" data-params='<?=$info["payment_remark"]?>|?<?=$info["remark_new"]?>' >remark</button>
                                                 <!-- <button class="btn btn-primary remark"  value="<?=$info["payment_remark"]?>">remark</button> -->
                                                </td>
                                            </tr>
                                            <?php } ?>
                                                </tbody>
                                                </table>
                                                 </div>
                                        </div></div>
</div>
                                        
                                                   
                                        
                                         
                                                 </div>
               
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">ปิดหน้าต่าง</button>
        <button type="button" class="btn btn-primary" id="submit">บันทึก</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="remark_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">remark</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form >
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">remark payment(KSC) : </label>
            <textarea class="form-control" id="remark_ksc" readonly></textarea>
            <!-- <input type="text" class="form-control" id="remark_ksc" readonly> -->
          </div>
          <div class="form-group">
            <label for="message-text" class="col-form-label">remark : </label>
            <textarea class="form-control" id="remark_new"></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" id="save_remark" class="btn btn-primary">Save</button>
      </div>
    </div>
  </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

    var contract_id = "";
    var data_ksc = "";
    $(document).ready(function () {
    $('#history').DataTable({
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
     $('#tb').DataTable({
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
     $('#hpb').DataTable({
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
      $('#hp').DataTable({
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
      data_ksc =  $('#tbksc').DataTable({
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
        ],
        scrollX: true,
    });
});

// $(".remark").click(function () {
//                 alert("หมายเหตุ : " + $(this).attr("value"));
//             });


            //    $.post( "../../../save_remark", function({remark:remark_new}) {
            //        alert();
            //     });

         
 $('#tretment_balance_ksc tbody').on("click", ".remark", function() { 
// $('#remark').on('show.bs.modal', function (event) {
     
       var datarow = data_ksc.row($(this).parent()).data();
            contractid = datarow[0];
     $("#remark_modal").modal('show');
        //   var button = $(event.relatedTarget);
        //   var subjId = button.data('whatever');
        var remark = $(this).data('params').split('|?');
            // alert(remark[0] + remark[1]);
          //const remark = $('#remark_btn').val();
         $('#remark_ksc').val(remark[0]);
        $('#remark_new').val(remark[1]);
        })

        $("#save_remark").click(function () {
var remark_new = $("#remark_new").val();
 var post = new Object(); 
    post.remark = remark_new;
    post.contract_id = contractid;

$.post( "../../save_remark", post)
  .done(function( data ) {
    if(data == "success"){
            Swal.fire({
            position: 'center',
            icon: 'success',
            title: 'Your work has been saved',
            showConfirmButton: false,
            timer: 2500
            })
             $('#remark_modal').modal('hide');
             $('#modal').modal('hide');
             
    }
  });
   });
    </script>