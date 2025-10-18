<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
echo $_POST["ref_code"];
$info_service = $db->get_full_infoservice($_POST["ref_code"]);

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
        <h5 class="modal-title" id="exampleModalLabel">ข้อมูลรายละเอียดบริการ</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <!-- <div class="card">
                            <div class="card-header">
                            <h5 class="mb-0">ข้อมูลรายละเอียดบริการ</h5>
                            </div>
                            <div class="card-body"> -->
                                <form class="needs-validation" novalidate id="form_edit">
                                        <div class="form-row" >
                                            <div class="col-xl-6 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">รหัสพนักงาน</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="name_th" placeholder="<?=$info_service["service_idemp"]?>" aria-describedby="inputGroupPrepend" >
                                                    
                                                </div>
                                            </div>
                                              <div class="col-xl-6 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">ชื่อ-นามสกุล</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="name_th" placeholder="<?=$info_service["name_emp"]?>" aria-describedby="inputGroupPrepend" >
                                                    
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">หมวดหมูบริการหลัก</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-file"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="name_th" placeholder="<?=$info_service["service_catgory"]?>" aria-describedby="inputGroupPrepend" >
                                                    
                                                </div>
                                            </div>
                                             <div class="col-xl-6 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">หมวดหมู่บริการย่อย</label>
                                                <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-file-alt"></i></span>
                                                        </div>
                                                        <input type="text" class="form-control" id="name_en" placeholder="<?=$info_service["service_subcatgory"]?>" aria-describedby="inputGroupPrepend">
                                                       
                                                </div>
                                            </div>
                                            </div>
                                            <div class="form-row">
                                               
                                            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">รายละเอียด</label>
                                                    <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-info-circle"></i></span>
                                                    </div>
                                                      <textarea class="form-control" id="exampleFormControlTextarea1" rows="2" readonly><?=$info_service["service_detailP"]?></textarea>
                                                   
                                                    </div>
                                            </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom02">ความสำคัญ</label>
                                                   <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-hand-pointer"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="position" placeholder="<?=$info_service["service_priority"]?>"  aria-describedby="inputGroupPrepend" >
                                                    
                                                </div>
                                                   
                                                </div>
                                            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustomUsername">วันที่ต้องการ</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-calendar"></i></span>
                                                    </div>
                                                   <input type="text" class="form-control" id="position" placeholder="<?=$info_service["service_date"]?>"  aria-describedby="inputGroupPrepend" >
                                                </div>
                                            </div>
                                              <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-2">
                                                <label for="validationCustom03">สถานะ</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-bell"></i></span>
                                                    </div>
                                                <input type="text" class="form-control" id="part" placeholder="<?=$info_service["service_status"]?>" >
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                             <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-2">
                                                <label for="validationCustom03">รหัสผู้รับงาน</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-user"></i></span>
                                                    </div>
                                                <input type="text" class="form-control" id="part" placeholder="<?=$info_service["service_id_technician"]?>" >
                                                </div>
                                            </div>
                                            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-2">
                                                <label for="validationCustom03">ชื่อผู้รับงาน</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-user"></i></span>
                                                    </div>
                                                <input type="text" class="form-control" id="part" placeholder="<?=$info_service["name_technician"]?>" >
                                                </div>
                                            </div>
                                           
                                            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-2">
                                               <label for="exampleDataList" class="form-label">สถานะการอนุมัติ</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-user"></i></span>
                                                    </div>
                                                <input type="text" class="form-control" id="name_approver" name="name_approvel" placeholder="<?=$info_service["service_approved"]?>" readonly>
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
                                                <input type="text" class="form-control" id="part" placeholder="<?=$info_service["service_remark"]?>" >
                                                </div>
                                            </div>
                                             <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-2">
                                                <label for="validationCustom03">วันที่บันทึกรายการ</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-calendar"></i></span>
                                                    </div>
                                                <input type="text" class="form-control" id="part" placeholder="<?=$info_service["service_adddate"]?>" >
                                                </div>
                                            </div>
                                            </div>
                                             <div class="form-row">
                                        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12 mb-2">
                                                <label for="validationCustom03">ไฟล์อัปโหลด</label>
                                                <div>
                                              <?php 
                                              $file = explode(".", $info_service["service_fileupload"]);
                                              if(end($file) == "pdf"){?>
                                                 <a href="../../../upload/<?=$info_service["service_fileupload"]?>"><img src="../../../assets/images/icon/pdf.png" width="100px"></a>
                                              <?php  }else{ ?>
                                            <a href="../../../upload/<?=$info_service["service_fileupload"]?>"><img src="../../../upload/<?=$info_service["service_fileupload"]?>"  width="150px"></a>
                                                <?php  }?>
                                                </div>
                                              </div>
                                            </div>
                                            </form>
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

//     var contract_id = "";
//     var data_ksc = "";
//     $(document).ready(function () {
//     $('#history').DataTable({
//         order: [[0, 'desc']],
//         dom: 'Bfrtip',
//         buttons: [
//             'copy', 'excel', 'print','pageLength'
//         ]
//     });
//      $('#tb').DataTable({
//         order: [[0, 'desc']],
//         dom: 'Bfrtip',
//         buttons: [
//             'copy', 'excel', 'print','pageLength'
//         ]
//     });
//      $('#hpb').DataTable({
//         order: [[0, 'desc']],
//         dom: 'Bfrtip',
//         buttons: [
//              'copy', 'excel', 'print','pageLength'
//         ]
//     });
//       $('#hp').DataTable({
//         order: [[0, 'desc']],
//         dom: 'Bfrtip',
//         buttons: [
//           'copy', 'excel', 'print','pageLength'
//         ]
//     });
//       data_ksc =  $('#tbksc').DataTable({
//         order: [[0, 'desc']],
//         dom: 'Bfrtip',
//         buttons: [
//            'copy', 'excel', 'print','pageLength'
//         ],
//         scrollX: true,
//     });
// });

// $(".remark").click(function () {
//                 alert("หมายเหตุ : " + $(this).attr("value"));
//             });


            //    $.post( "../../../save_remark", function({remark:remark_new}) {
            //        alert();
            //     });

         
//  $('#tretment_balance_ksc tbody').on("click", ".remark", function() { 
// // $('#remark').on('show.bs.modal', function (event) {
     
//        var datarow = data_ksc.row($(this).parent()).data();
//             contractid = datarow[0];
//      $("#remark_modal").modal('show');
//         //   var button = $(event.relatedTarget);
//         //   var subjId = button.data('whatever');
//         var remark = $(this).data('params').split('|?');
//             // alert(remark[0] + remark[1]);
//           //const remark = $('#remark_btn').val();
//          $('#remark_ksc').val(remark[0]);
//         $('#remark_new').val(remark[1]);
//         })

//         $("#save_remark").click(function () {
// var remark_new = $("#remark_new").val();
//  var post = new Object(); 
//     post.remark = remark_new;
//     post.contract_id = contractid;

// $.post( "../../save_remark", post)
//   .done(function( data ) {
//     if(data == "success"){
//             Swal.fire({
//             position: 'center',
//             icon: 'success',
//             title: 'Your work has been saved',
//             showConfirmButton: false,
//             timer: 2500
//             })
//              $('#remark_modal').modal('hide');
//              $('#modal').modal('hide');
             
//     }
//   });
//    });
    </script>