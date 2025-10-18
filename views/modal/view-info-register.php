<?php 
$info_applicant = $db->get_applicant_all($_POST["id"]);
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
                            <h5 class="mb-0">ข้อมูลผู้สมัคร</h5>
                            </div>
                            <div class="card-body">
                                <form class="needs-validation" novalidate id="form_edit">
                                      <input type="hidden" id="status" value="<?=$info_applicant["status"]?>">
                                      <input type="hidden" id="ref_code" value="<?=$info_applicant["ref_code"]?>">
                                        <input type="hidden" id="id" value="<?=$_POST["id"]?>">
                                        <div class="form-row" >
                                              <div class="col-xl-4 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">รหัสออดิชั่น</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-key"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="id_en" value="<?=$info_applicant["id_audition"]?>" aria-describedby="inputGroupPrepend" disabled>
                                                    
                                                </div>
                                            </div>
                                            <div class="col-xl-4 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">ชื่อ-นามสกุล</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="entrepreneur_name" value="<?=$info_applicant["entrepreneur_name"]?>" aria-describedby="inputGroupPrepend" disabled>
                                                    
                                                </div>
                                            </div>
                                             <div class="col-xl-4 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">อายุ</label>
                                                <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                        </div>
                                                        <input type="text" class="form-control" id="name_en" placeholder="<?=$info_applicant["entrepreneur_age"]?>" aria-describedby="inputGroupPrepend">
                                                       
                                                </div>
                                            </div>
                                            </div>
                                            <div class="form-row" >
                                              <div class="col-xl-4 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">อีเมล</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-envelope"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="entrepreneur_email" value="<?=$info_applicant["entrepreneur_email"]?>" aria-describedby="inputGroupPrepend" disabled>
                                                    
                                                </div>
                                            </div>
                                            <div class="col-xl-4 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">เบอร์โทรติดต่อ</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-phone"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="name_th" placeholder="<?=$info_applicant["entrepreneur_tell"]?>" aria-describedby="inputGroupPrepend" >
                                                    
                                                </div>
                                            </div>
                                             <div class="col-xl-4 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">ไลน์</label>
                                                <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                        </div>
                                                        <input type="text" class="form-control" id="name_en" value="<?=$info_applicant["entrepreneur_line"]?>" aria-describedby="inputGroupPrepend" disabled>
                                                       
                                                </div>
                                            </div>
                                            </div>
                                               <div class="form-row" >
                                              <div class="col-xl-6 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">ชื่อธุรกิจ</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-building"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="business_name" value="<?=$info_applicant["business_name"]?>" aria-describedby="inputGroupPrepend" disabled>
                                                    
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">รายละเอียดธุรกิจ</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-building"></i></span>
                                                    </div>
                                                   <textarea class="form-control" id="exampleFormControlTextarea1" rows="2" readonly><?=$info_applicant["business_detail"]?></textarea>
                                                    
                                                </div>
                                            </div>
                                           
                                            </div>
                                             <div class="form-row">
                                                <div class="col-xl-4 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">ประเภทธุรกิจ</label>
                                                <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-building"></i></span>
                                                        </div>
                                                        <input type="text" class="form-control" id="name_en" placeholder="<?=$info_applicant["business_type"]?>" aria-describedby="inputGroupPrepend">
                                                       
                                                </div>
                                            </div>
                                            <div class="col-xl-4 col-lg-6 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">สถานะธุรกิจ</label>
                                                    <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-building"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="nickname" placeholder="<?=$info_applicant["businees_status"]?>" aria-describedby="inputGroupPrepend" >
                                                   
                                                    </div>
                                            </div>
                                            <div class="col-xl-4 col-lg-6 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">ประเภทการจดทะเบียนธุรกิจ</label>
                                                    <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-building"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="nickname" placeholder="<?=$info_applicant["businees_registration_type"]?>" aria-describedby="inputGroupPrepend" >
                                                   
                                                    </div>
                                            </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="col-xl-6 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">เงินลงทุนที่ต้องการ</label>
                                                <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="fa fa-money"></i></span>
                                                        </div>
                                                        <input type="text" class="form-control" id="name_en" placeholder="<?=is_numeric($info_applicant["investment"]) ? number_format($info_applicant["investment"], 2) : $info_applicant["investment"];?>" aria-describedby="inputGroupPrepend">
                                                       
                                                </div>
                                            </div>
                                            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">เปอเซนต์หุ้น</label>
                                                    <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-percent"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="nickname" placeholder="<?=is_numeric($info_applicant["shares"]) ? number_format($info_applicant["shares"], 2).' %' : $info_applicant["shares"];?>" aria-describedby="inputGroupPrepend" >
                                                   
                                                    </div>
                                            </div>
                                            </div>
                                             <div class="form-row">
                                                 <div class="col-xl-4 col-lg-6 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">วันที่ลงทะเบียน</label>
                                                    <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-calendar"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="nickname" placeholder="<?=$info_applicant["date"]?>" aria-describedby="inputGroupPrepend" >
                                                   
                                                    </div>
                                            </div>
                                                <div class="col-xl-4 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">ลิงก์วิดีโอแนบ</label>
                                                <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-link"></i></span>
                                                        </div>
                                                        <input type="text" class="form-control" id="name_en" value="<?=$info_applicant["url_video"]?>" aria-describedby="inputGroupPrepend" disabled>
                                                       
                                                </div>
                                            </div>
                                            <div class="col-xl-4 col-lg-6 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">ช่องทางที่รับข้อมูลข่าวสาร</label>
                                                    <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-info-circle"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="nickname" placeholder="<?=$info_applicant["channel_information"]?>" aria-describedby="inputGroupPrepend" >
                                                   
                                                    </div>
                                            </div>
                                           
                                            </div>
                                            <div class="form-row">
                                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom02">อธิบายเกี่ยวกับตัวเอง</label>
                                                   <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="far fa-user"></i></span>
                                                    </div>
                                                     <textarea class="form-control" id="exampleFormControlTextarea1" rows="5" readonly><?=$info_applicant["explain_yourself"]?></textarea>
                                                </div>
                                                   
                                                </div>
                                              </div>
                                                <div class="form-row" >
                                              <div class="col-xl-3 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">พ.ศ</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-key"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="id_en" value="<?=$info_applicant["sale_year_1"]?>" aria-describedby="inputGroupPrepend" disabled>
                                                    
                                                </div>
                                            </div>
                                            <div class="col-xl-3 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">ยอดขายเป็นจำนวนเงิน</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="entrepreneur_name" value="<?=number_format($info_applicant["sale_1"])?> บาท" aria-describedby="inputGroupPrepend" disabled>
                                                    
                                                </div>
                                            </div>
                                             <div class="col-xl-3 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">คิดเป็นกำไร</label>
                                                <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                        </div>
                                                        <input type="text" class="form-control" id="name_en" placeholder="<?=$info_applicant["profit_1"]?> %" aria-describedby="inputGroupPrepend">
                                                       
                                                </div>
                                            </div>
                                            <div class="col-xl-3 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">คิดกำไรเป็นจำนวนเงิน</label>
                                                <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                        </div>
                                                        <input type="text" class="form-control" id="name_en" placeholder="<?=number_format($info_applicant["profit_sale_1"])?> บาท" aria-describedby="inputGroupPrepend">
                                                       
                                                </div>
                                            </div>
                                            </div>
                                            <div class="form-row" >
                                              <div class="col-xl-3 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">พ.ศ</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-key"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="id_en" value="<?=$info_applicant["sale_year_2"]?>" aria-describedby="inputGroupPrepend" disabled>
                                                    
                                                </div>
                                            </div>
                                            <div class="col-xl-3 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">ยอดขายเป็นจำนวนเงิน</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="entrepreneur_name" value="<?=number_format($info_applicant["sale_2"])?> บาท" aria-describedby="inputGroupPrepend" disabled>
                                                    
                                                </div>
                                            </div>
                                             <div class="col-xl-3 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">คิดเป็นกำไร</label>
                                                <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                        </div>
                                                        <input type="text" class="form-control" id="name_en" placeholder="<?=$info_applicant["profit_2"]?> %" aria-describedby="inputGroupPrepend">
                                                       
                                                </div>
                                            </div>
                                            <div class="col-xl-3 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">คิดกำไรเป็นจำนวนเงิน</label>
                                                <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                        </div>
                                                        <input type="text" class="form-control" id="name_en" placeholder="<?=number_format($info_applicant["profit_sale_2"])?> บาท" aria-describedby="inputGroupPrepend">
                                                       
                                                </div>
                                            </div>
                                            </div>
                                            <div class="form-row" >
                                              <div class="col-xl-3 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">พ.ศ</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-key"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="id_en" value="<?=$info_applicant["sale_year_3"]?>" aria-describedby="inputGroupPrepend" disabled>
                                                    
                                                </div>
                                            </div>
                                            <div class="col-xl-3 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                <label for="validationCustom01">ยอดขายเป็นจำนวนเงิน</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                    </div>
                                                    <input type="text" class="form-control" id="entrepreneur_name" value="<?=number_format($info_applicant["sale_3"])?> บาท" aria-describedby="inputGroupPrepend" disabled>
                                                    
                                                </div>
                                            </div>
                                             <div class="col-xl-3 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">คิดเป็นกำไร</label>
                                                <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                        </div>
                                                        <input type="text" class="form-control" id="name_en" placeholder="<?=$info_applicant["profit_3"]?> %" aria-describedby="inputGroupPrepend">
                                                       
                                                </div>
                                            </div>
                                            <div class="col-xl-3 col-lg-8 col-md-12 col-sm-12 col-12 ">
                                                    <label for="validationCustom01">คิดกำไรเป็นจำนวนเงิน</label>
                                                <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-user"></i></span>
                                                        </div>
                                                        <input type="text" class="form-control" id="name_en" placeholder="<?=number_format($info_applicant["profit_sale_3"])?> บาท" aria-describedby="inputGroupPrepend">
                                                       
                                                </div>
                                            </div>
                                            </div>
                                              <br><br>
                                               <div class="form-row">
                                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 ">
                                                    <div class="input-group"></div>
                                                </div>
                                              </div>
                                            </form>
                                       <div class="modal-footer">
         <button type="button" class="btn btn-info" id="hidden" ><i class="fa fa-eye-slash" aria-hidden="true"></i> ซ่อนผู้สมัคร</button>
        
        <div id="button-approved"></div>
       <button type="button" class="btn btn-secondary" data-dismiss="modal">ปิดหน้าต่าง</button>
      </div>
                                </div>
   
                              
                              
                              <script>
      
  var status = $("#status").val();
            if(status == "pending review")
                $("#button-approved").html('<button type="button" class="btn btn-success" id="approved">ผ่านการคัดเลือกรอบแรก</button>');
            else if(status == "waiting document")
                 $("#button-approved").html(' <button type="button" class="btn btn-primary" id="send_email"data-dismiss="modal">ส่งอีเมล</button>');

                 
$('#send_email').click(function(){
var ref_code = $("#ref_code").val();
var entrepreneur_name = $("#entrepreneur_name").val();
var business_name = $("#business_name").val();
var entrepreneur_email = $("#entrepreneur_email").val();
       

      Swal.fire({
        title: 'ยืนยันการส่งอีเมลใช่หรือไม่',
        html: "ข้อมูลผู้สมัคร  <br>  ชื่อ-สกุล : "+entrepreneur_name+"<br> ธุรกิจ : "+business_name+" <br> อีเมล : "+ entrepreneur_email ,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ยืนยัน',
        showLoaderOnConfirm: true,
        cancelButtonText: 'ยกเลิก'
        }).then((result) => {
        if (result.isConfirmed){
           $.ajax({
            type: 'POST',
            url: '/sendmail/audition',
            data: { 
                'ref_code': ref_code, 
                'email': entrepreneur_email,
                'status':'request document'
            },
    success: function(response){
       Swal.fire('ส่งอีเมลสำเร็จ','TO: ' +entrepreneur_email ,'success').then(function(){ 
        location.reload();
         });
    }
});
    }
     else{
         location.reload();
    }
        })
});
 $('#approved').click(function(){
     var id_en = $("#id").val();

   
      Swal.fire({
        title: 'ยืนยันการดำเนินการนี้หรือไม่',
        text: "อัปเดตสถานะผู้สมัครรายการ",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ยืนยัน',
        showLoaderOnConfirm: true,
        cancelButtonText: 'ยกเลิก'
        }).then((result) => {
        if (result.isConfirmed){
            $.ajax({
            type: 'POST',
            url: '/api/sharktank-update',
            dataType: "json",
            data: { 
                'id':id_en,'status':'pending review'
            },
            success: function(response){
                    Swal.fire('บันทึกรายการสำเร็จ','รหัสออดิชั่นคือ '+response.data.id_audition,'success').then(function(){ 
                    send_mail(response.ref_code).then(function(){ 
                    location.reload();
                       });
                  
        });
    }
        });
}
});
});
 $('#hidden').click(function(){
     var id_en = $("#id").val();

   
      Swal.fire({
        title: 'ยืนยันการดำเนินการนี้หรือไม่',
        text: "ซ่อนผู้สมัครเข้าแข่งขัน",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ยืนยัน',
        showLoaderOnConfirm: true,
        cancelButtonText: 'ยกเลิก'
        }).then((result) => {
        if (result.isConfirmed){
            $.ajax({
            type: 'POST',
            url: '/api/sharktank-update',
            dataType: "json",
            data: { 
                'id':id_en,'status':'inactive'
            },
            success: function(response){
                    Swal.fire('บันทึกรายการสำเร็จ','ระบบทำการปิดใช้งานผู้เข้าแข่งขันรายการนี้แล้ว','success').then(function(){ 
                          location.reload();
                  
        });
    }
        });
}
});
});
function send_mail(ref_code){
var entrepreneur_name = $("#entrepreneur_name").val();
var business_name = $("#business_name").val();
var entrepreneur_email = $("#entrepreneur_email").val();
       

      Swal.fire({
        title: 'ยืนยันการส่งอีเมลใช่หรือไม่',
        html: "ข้อมูลผู้สมัคร  <br>  ชื่อ-สกุล : "+entrepreneur_name+"<br> ธุรกิจ : "+business_name+" <br> อีเมล : "+ entrepreneur_email ,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ยืนยัน',
        showLoaderOnConfirm: true,
        cancelButtonText: 'ยกเลิก'
        }).then((result) => {
        if (result.isConfirmed){
           $.ajax({
            type: 'POST',
            url: '/sendmail/audition',
            data: { 
                'ref_code': ref_code, 
                'email': entrepreneur_email,
                'status':'request document'
            },
    success: function(response){
    Swal.fire('ส่งอีเมลสำเร็จ','TO: ' +entrepreneur_email ,'success').then(function(){ 
        location.reload();
         });
    }
});
    }
    else{
         location.reload();
    }
        })
}
</script>
                               