<?php 
$en_id = $_POST["id"];
$info_score = $db->get_score($en_id);
if($info_score)
    $info_applicant = $info_score;
else
    $info_applicant = $db->get_audition_all($en_id);
?>
<style>
    .modal-lg {
    max-width: 80% !important;
}
</style>
<div class="modal fade bd-example-modal-md" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" id="modal" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
   <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">ระบบการบันทึกคะแนนการออดิชั่น</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
                            <form class="needs-validation" id="form_rate" >
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>รหัสผู้ประกอบการ</label>
                                        <input type="text" class="form-control"  name="entrepreneur_name" id="entrepreneur_id" value="<?=$info_applicant["en_id"]?>" disabled/>
                                    </div>
                                    <div class="col-md-6">
                                        <label>ชื่อผู้ประกอบการ</label>
                                        <input type="text" class="form-control"  name="entrepreneur_name" id="entrepreneur_name" value="<?=$info_applicant["entrepreneur_name"]?>" disabled/>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <label>ชื่อธุรกิจ</label>
                                        <input type="text" class="form-control"  name="business_name" id="business_name" value="<?=$info_applicant["business_name"]?>" disabled/>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="validationCustom01" class="label_en">รายชื่อคณะกรรมการท่านที่ 1</label>
                                            <select class="form-control mb-2 select_board" id="board_1" name="board_1">
                                                <option value="">--เลิอกกรรมการ--</option>
                                                <option value="คุณนุ่น" selected>คุณนุ่น</option>
                                                <option value="คุณเรวัต">คุณเรวัต</option>
                                                <option value="คุณสวย">คุณสวย</option>
                                                <option value="คุณอ้อย">คุณอ้อย</option>
                                            </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="validationCustom01" class="label_en">เกรณการให้คะแนน</label>
                                            <select class="form-control mb-2 select_score" id="score_1" name="score_1">
                                                <option value="">--เลือกคะแนน--</option>
                                                <option value="100">A </option>
                                                <option value="75">B</option>
                                                <option value="50">C</option>
                                                <option value="25">D</option>
                                            </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="validationCustom01" class="label_en">รายชื่อคณะกรรมการท่านที่ 2</label>
                                            <select class="form-control mb-2 select_board" id="board_2" name="board_2">
                                                <option value="">--เลิอกกรรมการ--</option>
                                                <option value="คุณนุ่น">คุณนุ่น</option>
                                                <option value="คุณเรวัต" selected>คุณเรวัต</option>
                                                <option value="คุณสวย">คุณสวย</option>
                                                <option value="คุณอ้อย">คุณอ้อย</option>
                                            </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="validationCustom01" class="label_en">เกรณการให้คะแนน</label>
                                            <select class="form-control mb-2 select_score" id="score_2" name="score_2">
                                                <option value="">--เลือกคะแนน--</option>
                                                <option value="100">A </option>
                                                <option value="75">B</option>
                                                <option value="50">C</option>
                                                <option value="25">D</option>
                                            </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="validationCustom01" class="label_en">รายชื่อคณะกรรมการท่านที่ 3</label>
                                            <select class="form-control mb-2 select_board" id="board_3" name="board_3">
                                                <option value="">--เลิอกกรรมการ--</option>
                                                <option value="คุณนุ่น">คุณนุ่น</option>
                                                <option value="คุณเรวัต">คุณเรวัต</option>
                                                <option value="คุณสวย" selected>คุณสวย</option>
                                                <option value="คุณอ้อย">คุณอ้อย</option>
                                            </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="validationCustom01" class="label_en">เกรณการให้คะแนน</label>
                                            <select class="form-control mb-2 select_score" id="score_3" name="score_3">
                                                <option value="">--เลือกคะแนน--</option>
                                                <option value="100">A</option>
                                                <option value="75">B</option>
                                                <option value="50">C</option>
                                                <option value="25">D</option>
                                            </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="validationCustom01" class="label_en">รายชื่อคณะกรรมการท่านที่ 4</label>
                                            <select class="form-control mb-2 select_board" id="board_4" name="board_4">
                                                <option value="">--เลิอกกรรมการ--</option>
                                                <option value="คุณอ้อย">คุณอ้อย</option>
                                            </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="validationCustom01" class="label_en">เกรณการให้คะแนน</label>
                                            <select class="form-control mb-2 select_score" id="score_4" name="score_4">
                                                <option value="">--เลือกคะแนน--</option>
                                                <option value="100">A </option>
                                                <option value="75">B</option>
                                                <option value="50">C</option>
                                                <option value="25">D</option>
                                            </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>คะแนนประเมินเฉลี่ย</label>
                                        <input type="text" class="form-control"  name="entrepreneur_name" id="entrepreneur_id" value="<?=(isset($info_applicant["sum_score"]) ? $info_applicant["sum_score"] . ' คะแนน': '' )?>" disabled/>
                                    </div>
                                    <div class="col-md-6">
                                        <label>เกรดเฉลี่ยโดยรวม</label>
                                        <input type="text" class="form-control"  name="entrepreneur_name" id="entrepreneur_name" value="<?=(isset($info_applicant["Grade"]) ? $info_applicant["Grade"] : '')?>" disabled/>
                                    </div>
                                </div>
                                                       <div class="modal-footer">
        <button type="submit" class="btn btn-success" id="save" >บันทึก</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">ปิดหน้าต่าง</button>
      </div>
      </form>
                              <script>

var info_score = '<?=(isset($info_applicant["board1_id"]) ? $info_applicant["board1_id"] : '')?>';
    if(info_score){
        $('#board_1 option[value='+'<?=(isset($info_applicant["board1_id"]) ? $info_applicant["board1_id"] : '')?>'+']').attr('selected','selected')
        $('#board_2 option[value='+'<?=(isset($info_applicant["board2_id"]) ? $info_applicant["board2_id"] : '')?>'+']').attr('selected','selected');
        $('#board_3 option[value='+'<?=(isset($info_applicant["board3_id"]) ? $info_applicant["board3_id"] : '')?>'+']').attr('selected','selected');
        $('#board_4 option[value='+'<?=(isset($info_applicant["board4_id"]) ? $info_applicant["board4_id"] : '')?>'+']').attr('selected','selected');

        $('#score_1 option[value='+'<?=(isset($info_applicant["score_1"]) ? $info_applicant["score_1"] : '')?>'+']').attr('selected','selected');
        $('#score_2 option[value='+'<?=(isset($info_applicant["score_2"]) ? $info_applicant["score_2"] : '')?>'+']').attr('selected','selected');
        $('#score_3 option[value='+'<?=(isset($info_applicant["score_3"]) ? $info_applicant["score_3"] : '')?>'+']').attr('selected','selected');
        $('#score_4 option[value='+'<?=(isset($info_applicant["score_4"]) ? $info_applicant["score_4"] : '')?>'+']').attr('selected','selected');

        $('.select_board').prop('disabled', true);
        $('.select_score').prop('disabled', true);
        $("#save").hide();
    }
$( "#form_rate" ).submit(function( event ) {

  event.preventDefault();
  var formdata = new FormData(this);
  formdata.append("en_id","<?=$en_id?>");
    Swal.fire({
        title: 'ยืนยันการบันทึกคะแนน',
        text: "คุณได้ตรวจสอบการให้คะแนนถูกต้องแล้วใชหรือไม่ ?",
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
            url: '/api/sharktank-insert/rate',
            dataType: "json",
            processData: false,
   contentType: false,
            data: formdata,
            success: function(response){
                console.log(response);
                output = "";
                if(response.status == "success"){
                    Swal.fire('บันทึกรายการสำเร็จ','','success').then(function(){  //รอเติมไอคอน
                    location.reload();
                       });
                }
                else{
                     Swal.fire('บันทึกรายการไม่สำเร็จ','','error').then(function(){ 
                    location.reload();
                       });
                }
                
               
    }
        });
}
});

});
</script>
                               