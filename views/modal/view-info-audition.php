<?php 
$en_id = $_POST["id"];
$info_applicant = $db->get_audition_all($en_id);
?>
<style>
    /* .modal-lg {
    max-width: 80% !important;
} */
.disabled {
  color: currentColor;
  cursor: not-allowed;
  opacity: 0.5;
  text-decoration: none;
}
</style>
<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" id="modal" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
   <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">รหัสออดิชั่น : <?=$info_applicant["en_id"]?></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <!-- <form id="info_applicant"> -->
          <fieldset class="form-tab">
    <div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary text-white">
            ข้อมูลธุรกิจ
        </h5>
        <div class="card-body">
       
       
        <div class="form-group text-center">
                      <img src="<?=($info_applicant["entrepreneur_picture"] != "" ? "../sharktank_file/$en_id/".$info_applicant["entrepreneur_picture"] : "../assets/images/no_pic.png")?>"  width="150px">
                </div>
                <form id="form-upload_picture" method="post" enctype="multipart/form-data">
                <div class="row">
                <div class="mx-auto">
                        <div class="input-group mb-3">
                        <div class="custom-file">
                        <input type="file" class="custom-file-input" id="entrepreneur_picture" name="entrepreneur_picture">
                        <label class="custom-file-label" for="entrepreneur_picture" aria-describedby="inputGroupFileAddon02">Choose file</label>
                        </div>
                        <div class="input-group-append">
                        <span class="input-group-text" id="inputGroupFileAddon02">Upload</span>
                        </div>
                        <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">บันทึกข้อมูล</button>
                        </div>
                        </div>
    </div>
    
  </div>
</form>       
  <form id="form-edit">
                <div class="form-group">
                <label for="email">ชื่อธุรกิจ/ผลิตภัณฑ์/บริการ</label>
                <input type="text" class="form-control" id="business_name"  name="business_name" value="<?=$info_applicant["business_name"]?>" disabled>
                </div>
             <div class="form-row">
                <div class="col">
                    <label for="exampleFormControlSelect1" class="required-field">สถานะทางธุรกิจ</label>
                    <input type="text" class="form-control" id="business_name"  name="business_name" value="<?=$info_applicant["business_status"]?>" disabled>
                </div>
                  <div class="col">
                    <label for="exampleFormControlSelect1" class="required-field">ประเภทธุรกิจ</label>
                    <input type="text" class="form-control" id="business_name"  name="business_name" value="<?=$info_applicant["business_type"]?>" disabled>
                </div>
                <div class="col">
                    <label for="exampleFormControlSelect1" class="required-field">ประเภทการจดทะเบียนธุรกิจ</label>
                    <input type="text" class="form-control" id="business_register"  name="business_register" value="<?=$info_applicant["business_register"]?>" disabled>
                </div>
            </div>
            <div class="form-group">
             <div class="form-row">
                <div class="col">
                    <label for="exampleFormControlSelect1" class="required-field">ลิงก์แนบ</label>
                    <div class="input-group mb-2">
                    <input type="text" class="form-control" id="url_attach"  name="url_attach" value="<?=$info_applicant["url_attach"]?>" disabled>
                    <div class="input-group-prepend">
                    <button class="btn btn-primary" onclick="window.open('<?=$info_applicant['url_attach']?>','_blank')">เปิดลิงก์</button>
                    </div>
                </div>
                    
                </div>
            </div>
            </div>
            <div class="form-group">
                <label for="exampleFormControlTextarea1" class="required-field" >อธิบายแนวความคิด</label>
                <textarea class="form-control" id="business_concept" rows="3"><?=$info_applicant["business_concept"]?></textarea>
            </div>
            <!-- <form id="form-edit"> -->
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="email" class="required-field">จำนวนเงินลงทุนที่ต้องการ</label>
                <input type="number" class="form-control" id="investment" name="investment"  value="<?=$info_applicant["investment"]?>" >
                </div>
                 <div class="form-group col-md-6">
                <label for="email" class="required-field">% หุ้นที่เสนอให้ชาร์ค</label>
                <input type="number" class="form-control" id="share" name="share" name="share" value="<?=$info_applicant["share"]?>" step=any>
                </div>
                <div class="form-groups">
                    <button type="submit" class="btn btn-primary">บันทึกข้อมูล</button>
            </div>
            </form>
    </div>
</div>
 <div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary text-white">
            ข้อมูลส่วนตัว
        </h5>
        <div class="card-body">
             <div class="form-row">
            <div class="form-group col-md-6">
                    <label for="email" class="required-field">ชื่อนามสกุล</label>
                    <input type="text" class="form-control" id="entrepreneur_name"  name="entrepreneur_name" value="<?=$info_applicant["entrepreneur_name"]?>">
                </div>
            <div class="form-group col-md-6">
                    <label for="email" class="required-field">Email</label>
                    <input type="email" class="form-control" id="entrepreneur_email"  name="entrepreneur_email" value="<?=$info_applicant["entrepreneur_email"]?>">
                </div>
            </div>
                <div class="form-row">
                 <div class="form-group col-md-4">
                    <label for="email" class="required-field">อายุ</label>
                    <input type="text" class="form-control" id="entrepreneur_age"  name="entrepreneur_age" value="<?=$info_applicant["entrepreneur_age"]?>">
                </div>
               <div class="form-group col-md-4">
                    <label for="email" class="required-field">เบอร์โทรศัพท์</label>
                    <input type="text" class="form-control" id="entrepreneur_tell" name="entrepreneur_tell" value="<?=$info_applicant["entrepreneur_tell"]?>">
                </div>
                 <div class="form-group col-md-4">
                    <label for="email">LINE ID</label>
                    <input type="text" class="form-control" id="entrepreneur_line"  name="entrepreneur_line"  value="<?=$info_applicant["entrepreneur_line"]?>">
                </div>
                </div>
            </div>
</div>
 <div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary text-white">
            ข้อมูลทั่วไป
        </h5>
        <div class="card-body">
             <div class="form-group">
                <label for="your_personality" class="required-field">ให้ใช้พื้นที่นี้ในการบอกลักษณะตัวตนของคุณที่อยากจะบอกให้กับทางรายการทราบ</label>
                <textarea class="form-control" id="your_personality" name="your_personality" rows="3"><?=$info_applicant["your_personality"]?></textarea>
            </div>
            </div>
    </div>
     <div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary text-white">
           ยอดขายและกำไรย้อนหลัง ภายในระยะเวลา 3 ปี
        </h5>
        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-3">
                        <label for="email">ยอดขายปี ค.ศ.</label>
                        <input type="text" class="form-control" id="sale_year_1"  name="sale_year_1" value="<?=$info_applicant["sale_year_1"]?>">
                </div>
                <div class="form-group col-md-3">
                        <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                        <input type="text" class="form-control" id="sale_1"  name="sale_1" value="<?=$info_applicant["sale_1"]?>">
                </div>
                <div class="form-group col-md-3">
                        <label for="email">คิดเป็นกำไร (หน่วย : %)</label>
                        <input type="text" class="form-control" id="profit_1"  name="profit_1" value="<?=$info_applicant["profit_1"]?>">
                </div>
                <div class="form-group col-md-3">
                        <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                        <input type="text" class="form-control" id="profit_sale_1"  name="profit_sale_1" value="<?=$info_applicant["profit_sale_1"]?>">
                </div>
            </div>
            <hr/>
            <div class="form-row">
                <div class="form-group col-md-3">
                        <label for="email">ยอดขายปี ค.ศ.</label>
                        <input type="text" class="form-control" id="sale_year_2"  name="sale_year_2" value="<?=$info_applicant["sale_year_2"]?>">
                </div>
                <div class="form-group col-md-3">
                        <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                        <input type="text" class="form-control" id="sale_2"  name="sale_2" value="<?=$info_applicant["sale_2"]?>">
                </div>
                <div class="form-group col-md-3">
                        <label for="email">คิดเป็นกำไร (หน่วย : %)</label>
                        <input type="text" class="form-control" id="profit_2"  name="profit_2" value="<?=$info_applicant["profit_2"]?>">
                </div>
                <div class="form-group col-md-3">
                        <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                        <input type="text" class="form-control" id="profit_sale_2"  name="profit_sale_2" value="<?=$info_applicant["profit_sale_2"]?>">
                </div>
            </div>
            <hr/>
            <div class="form-row">
                <div class="form-group col-md-3">
                        <label for="email">ยอดขายปี ค.ศ.</label>
                        <input type="text" class="form-control" id="sale_year_3"  name="sale_year_3" value="<?=$info_applicant["sale_year_3"]?>">
                </div>
                <div class="form-group col-md-3">
                        <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                        <input type="text" class="form-control" id="sale_3"  name="sale_3" value="<?=$info_applicant["sale_3"]?>">
                </div>
                <div class="form-group col-md-3">
                        <label for="email">คิดเป็นกำไร (หน่วย : %)</label>
                        <input type="text" class="form-control" id="profit_3"  name="profit_3" value="<?=$info_applicant["profit_3"]?>">
                </div>
                <div class="form-group col-md-3">
                        <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                        <input type="text" class="form-control" id="profit_sale_3"  name="profit_sale_3" value="<?=$info_applicant["profit_sale_3"]?>">
                </div>
            </div>

</div>
<div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary text-white">
         ช่องทางการขาย ยอดขายและกำไรย้อนหลัง 3 ปี
        </h5>
        <div class="card-body">
        <form id="form-edit-sale">
                <div class="form-row">
                <div class="form-group col-md-3">
                                <label for="email">ยอดขายปี ค.ศ.</label>
                                <input type="text" class="form-control" id="sale_year_1"  name="sale_year_1" value="<?=$info_applicant["sale_year_1"]?>">
                        </div>
                </div>
                <div class="form-row">
                <div class="form-group col-md-3">
                                <label for="email">ช่องทางการจัดจำหน่าย 1</label>
                                <input type="text" class="form-control" id="channel1_1"  name="channel1_1"  value="<?=$info_applicant["channel1_1"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">ยอดขาย (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel1_sale_1"  name="channel1_sale_1"  value="<?=$info_applicant["channel1_sale_1"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของยอดขายรวม</label>
                                <input type="text" class="form-control" id="channel1_saleP_1"  name="channel1_saleP_1"  value="<?=$info_applicant["channel1_saleP_1"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">กำไร (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel1_profit_1"  name="channel1_profit_1" value="<?=$info_applicant["channel1_profit_1"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของกำไรรวม</label>
                                <input type="text" class="form-control" id="channel1_profit_sale_1"  name="channel1_profit_sale_1" value="<?=$info_applicant["channel1_profit_sale_1"]?>">
                        </div>
                </div>
                <div class="form-row">
                <div class="form-group col-md-3">
                                <label for="email">ช่องทางการจัดจำหน่าย 2</label>
                                <input type="text" class="form-control" id="channel2_1"  name="channel2_1"  value="<?=$info_applicant["channel2_1"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">ยอดขาย (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel2_sale_1"  name="channel2_sale_1"  value="<?=$info_applicant["channel2_sale_1"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของยอดขายรวม</label>
                                <input type="text" class="form-control" id="channel2_saleP_1"  name="channel2_saleP_1"  value="<?=$info_applicant["channel2_saleP_1"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">กำไร (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel2_profit_1"  name="channel2_profit_1" value="<?=$info_applicant["channel2_profit_1"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของกำไรรวม</label>
                                <input type="text" class="form-control" id="channel2_profit_sale_1"  name="channel2_profit_sale_1" value="<?=$info_applicant["channel2_profit_sale_1"]?>">
                        </div>
                </div>
                <div class="form-row">
                <div class="form-group col-md-3">
                                <label for="email">ช่องทางการจัดจำหน่าย 3</label>
                                <input type="text" class="form-control" id="channel3_1"  name="channel3_1"  value="<?=$info_applicant["channel3_1"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">ยอดขาย (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel3_sale_1"  name="channel3_sale_1"  value="<?=$info_applicant["channel3_sale_1"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของยอดขายรวม</label>
                                <input type="text" class="form-control" id="channel3_saleP_1"  name="channel3_saleP_1"  value="<?=$info_applicant["channel3_saleP_1"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">กำไร (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel3_profit_1"  name="channel3_profit_1" value="<?=$info_applicant["channel3_profit_1"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของกำไรรวม</label>
                                <input type="text" class="form-control" id="channel3_profit_sale_1"  name="channel3_profit_sale_1" value="<?=$info_applicant["channel3_profit_sale_1"]?>">
                        </div>
                </div>
                <div class="form-row">
                <div class="form-group col-md-3">
                                <label for="email">ช่องทางการจัดจำหน่าย 4</label>
                                <input type="text" class="form-control" id="channel4_1"  name="channel4_1"  value="<?=$info_applicant["channel4_1"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">ยอดขาย (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel4_sale_1"  name="channel4_sale_1"  value="<?=$info_applicant["channel4_sale_1"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของยอดขายรวม</label>
                                <input type="text" class="form-control" id="channel4_saleP_1"  name="channel4_saleP_1"  value="<?=$info_applicant["channel4_saleP_1"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">กำไร (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel4_profit_1"  name="channel4_profit_1" value="<?=$info_applicant["channel4_profit_1"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของกำไรรวม</label>
                                <input type="text" class="form-control" id="channel4_profit_sale_1"  name="channel4_profit_sale_1" value="<?=$info_applicant["channel4_profit_sale_1"]?>">
                        </div>
                </div>
                <hr/>
                <div class="form-row">
                <div class="form-group col-md-3">
                                <label for="email">ยอดขายปี ค.ศ.</label>
                                <input type="text" class="form-control" id="sale_year_2"  name="sale_year_2" value="<?=$info_applicant["sale_year_2"]?>">
                        </div>
                </div>
                <div class="form-row">
                <div class="form-group col-md-3">
                                <label for="email">ช่องทางการจัดจำหน่าย 1</label>
                                <input type="text" class="form-control" id="channel1_2"  name="channel1_2"  value="<?=$info_applicant["channel1_2"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">ยอดขาย (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel1_sale_2"  name="channel1_sale_2"  value="<?=$info_applicant["channel1_sale_2"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของยอดขายรวม</label>
                                <input type="text" class="form-control" id="channel1_saleP_2"  name="channel1_saleP_2"  value="<?=$info_applicant["channel1_saleP_2"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">กำไร (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel1_profit_2"  name="channel1_profit_2" value="<?=$info_applicant["channel1_profit_2"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของกำไรรวม</label>
                                <input type="text" class="form-control" id="channel1_profit_sale_2"  name="channel1_profit_sale_2" value="<?=$info_applicant["channel1_profit_sale_2"]?>">
                        </div>
                </div>
                <div class="form-row">
                <div class="form-group col-md-3">
                                <label for="email">ช่องทางการจัดจำหน่าย 2</label>
                                <input type="text" class="form-control" id="channel2_2"  name="channel2_2"  value="<?=$info_applicant["channel1_2"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">ยอดขาย (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel2_sale_2"  name="channel2_sale_2"  value="<?=$info_applicant["channel2_sale_2"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของยอดขายรวม</label>
                                <input type="text" class="form-control" id="channel2_saleP_2"  name="channel2_saleP_2"  value="<?=$info_applicant["channel2_saleP_2"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">กำไร (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel2_profit_2"  name="channel2_profit_2" value="<?=$info_applicant["channel2_profit_2"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของกำไรรวม</label>
                                <input type="text" class="form-control" id="channel2_profit_sale_2"  name="channel2_profit_sale_2" value="<?=$info_applicant["channel2_profit_sale_2"]?>">
                        </div>
                </div>
                <div class="form-row">
                <div class="form-group col-md-3">
                                <label for="email">ช่องทางการจัดจำหน่าย 3</label>
                                <input type="text" class="form-control" id="channel3_2"  name="channel3_2"  value="<?=$info_applicant["channel3_2"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">ยอดขาย (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel3_sale_2"  name="channel3_sale_2"  value="<?=$info_applicant["channel3_sale_2"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของยอดขายรวม</label>
                                <input type="text" class="form-control" id="channel3_saleP_2"  name="channel3_saleP_2"  value="<?=$info_applicant["channel3_saleP_2"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">กำไร (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel3_profit_2"  name="channel3_profit_2" value="<?=$info_applicant["channel3_profit_2"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของกำไรรวม</label>
                                <input type="text" class="form-control" id="channel3_profit_sale_2"  name="channel3_profit_sale_2" value="<?=$info_applicant["channel3_profit_sale_2"]?>">
                        </div>
                </div>
                <div class="form-row">
                <div class="form-group col-md-3">
                                <label for="email">ช่องทางการจัดจำหน่าย 4</label>
                                <input type="text" class="form-control" id="channel4_2"  name="channel4_2"  value="<?=$info_applicant["channel4_2"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">ยอดขาย (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel4_sale_2"  name="channel4_sale_2"  value="<?=$info_applicant["channel4_sale_2"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของยอดขายรวม</label>
                                <input type="text" class="form-control" id="channel4_saleP_2"  name="channel4_saleP_2"  value="<?=$info_applicant["channel4_saleP_2"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">กำไร (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel4_profit_2"  name="channel4_profit_2" value="<?=$info_applicant["channel4_profit_2"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของกำไรรวม</label>
                                <input type="text" class="form-control" id="channel4_profit_sale_2"  name="channel4_profit_sale_2" value="<?=$info_applicant["channel4_profit_sale_2"]?>">
                        </div>
                </div>
                <hr/>
                <div class="form-row">
                <div class="form-group col-md-3">
                                <label for="email">ยอดขายปี ค.ศ.</label>
                                <input type="text" class="form-control" id="sale_year_3"  name="sale_year_3" value="<?=$info_applicant["sale_year_3"]?>">
                        </div>
                </div>
                <div class="form-row">
                <div class="form-group col-md-3">
                                <label for="email">ช่องทางการจัดจำหน่าย 1</label>
                                <input type="text" class="form-control" id="channel1_3"  name="channel1_3"  value="<?=$info_applicant["channel1_3"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">ยอดขาย (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel1_sale_3"  name="channel1_sale_3"  value="<?=$info_applicant["channel1_sale_3"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของยอดขายรวม</label>
                                <input type="text" class="form-control" id="channel1_saleP_3"  name="channel1_saleP_3"  value="<?=$info_applicant["channel1_saleP_3"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">กำไร (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel1_profit_3"  name="channel1_profit_3" value="<?=$info_applicant["channel1_profit_3"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของกำไรรวม</label>
                                <input type="text" class="form-control" id="channel1_profit_sale_3"  name="channel1_profit_sale_3" value="<?=$info_applicant["channel1_profit_sale_3"]?>">
                        </div>
                </div>
                <div class="form-row">
                <div class="form-group col-md-3">
                                <label for="email">ช่องทางการจัดจำหน่าย 2</label>
                                <input type="text" class="form-control" id="channel2_3"  name="channel2_3"  value="<?=$info_applicant["channel1_3"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">ยอดขาย (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel2_sale_3"  name="channel2_sale_3"  value="<?=$info_applicant["channel2_sale_3"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของยอดขายรวม</label>
                                <input type="text" class="form-control" id="channel2_saleP_3"  name="channel2_saleP_3"  value="<?=$info_applicant["channel2_saleP_3"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">กำไร (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel2_profit_3"  name="channel2_profit_3" value="<?=$info_applicant["channel2_profit_3"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของกำไรรวม</label>
                                <input type="text" class="form-control" id="channel2_profit_sale_3"  name="channel2_profit_sale_3" value="<?=$info_applicant["channel2_profit_sale_3"]?>">
                        </div>
                </div>
                <div class="form-row">
                <div class="form-group col-md-3">
                                <label for="email">ช่องทางการจัดจำหน่าย 3</label>
                                <input type="text" class="form-control" id="channel3_3"  name="channel3_3"  value="<?=$info_applicant["channel3_3"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">ยอดขาย (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel3_sale_3"  name="channel3_sale_3"  value="<?=$info_applicant["channel3_sale_3"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของยอดขายรวม</label>
                                <input type="text" class="form-control" id="channel3_saleP_3"  name="channel3_saleP_3"  value="<?=$info_applicant["channel3_saleP_3"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">กำไร (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel3_profit_3"  name="channel3_profit_3" value="<?=$info_applicant["channel3_profit_3"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของกำไรรวม</label>
                                <input type="text" class="form-control" id="channel3_profit_sale_3"  name="channel3_profit_sale_3" value="<?=$info_applicant["channel3_profit_sale_3"]?>">
                        </div>
                </div>
                <div class="form-row">
                <div class="form-group col-md-3">
                                <label for="email">ช่องทางการจัดจำหน่าย 4</label>
                                <input type="text" class="form-control" id="channel4_3"  name="channel4_3"  value="<?=$info_applicant["channel4_3"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">ยอดขาย (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel4_sale_3"  name="channel4_sale_3"  value="<?=$info_applicant["channel4_sale_3"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของยอดขายรวม</label>
                                <input type="text" class="form-control" id="channel4_saleP_3"  name="channel4_saleP_3"  value="<?=$info_applicant["channel4_saleP_3"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">กำไร (หน่วย : บาท)</label>
                                <input type="text" class="form-control" id="channel4_profit_3"  name="channel4_profit_3" value="<?=$info_applicant["channel4_profit_3"]?>">
                        </div>
                        <div class="form-group col-md-3">
                                <label for="email">เป็นกี่ % ของกำไรรวม</label>
                                <input type="text" class="form-control" id="channel4_profit_sale_3"  name="channel4_profit_sale_3" value="<?=$info_applicant["channel4_profit_sale_3"]?>">
                        </div>
                </div>
                <div class="form-groups">
                    <button type="submit" class="btn btn-primary">บันทึกข้อมูล</button>
            </div>
        </form>
    </div>
  
</div>
</fieldset>
    <fieldset class="form-tab">
    <div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary text-white">
            ข้อมูลผลิตภัณฑ์ / บริการ / ธุรกิจของคุณ
        </h5>
        <div class="card-body">
                <div class="form-group" >
                <label for="email" class="required-field">ชื่อธุรกิจ</label>
                <input type="text" class="form-control" id="business_name_2"  name="business_name_2" value="<?=$info_applicant["business_name"]?>">
                </div>
                 <div class="form-group">
                <label for="email" class="required-field">ผลิตภัณฑ์ / ไอเดีย ได้จดสิทธิบัตรหรือไม่</label>
                <input type="text" class="form-control" id="patent"  name="patent" value="<?=$info_applicant["patent"]?>">
                </div>
                 <div class="form-group">
                <label for="email">ใครคือคู่แข่งของคุณ</label>
                <input type="text" class="form-control" id="business_competitor"  name="business_competitor" value="<?=$info_applicant["business_competitor"]?>">
                </div>
                 <div class="form-group">
                <label for="email">อะไรเป็นจุดขายของคุณ</label>
                <textarea class="form-control" id="selling_point" rows="3"  name="selling_point"><?=$info_applicant["selling_point"]?></textarea>
                </div>
                 <div class="form-group">
                <label for="email">หากมีคู่แข่ง คุณคิดว่าคุณจะได้สัดส่วนทางการตลาดเป็นอย่างไร</label>
                <input type="text" class="form-control" id="market_share"  name="market_share" value="<?=$info_applicant["market_share"]?>">
                </div>
    </div>
</div>
<div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary text-white">
            ข้อมูลบริษัท
        </h5>
        <div class="card-body">
                <div class="form-group">
                <label for="email" class="required-field">คุณได้จดทะเบียนบริษัทแล้วหรือไม่ ถ้ามีโปรดระบุ</label>
                <input type="text" class="form-control" id="company_registration"  name="company_registration" value="<?=$info_applicant["company_registration"]?>">
                </div>
                 <div class="form-group">
                <label for="email" class="required-field">ที่ตั้งของบริษัท</label>
                <input type="text" class="form-control" id="company_location"  name="company_location" value="<?=$info_applicant["company_location"]?>">
                </div>
                 <div class="form-group">
                <label for="email" class="required-field">บริษัทนี้เป็นบริษัทแรกของคุณหรือไม่  กรุณาระบุหากมีบริษัทอื่นด้วย</label>
                <input type="text" class="form-control" id="company_other"  name="company_other" value="<?=$info_applicant["company_other"]?>">
                </div>
                 <div class="form-group">
                <label for="email" class="required-field">ชื่อเจ้าของและหุ้นส่วนบริษัท</label>
                <input type="text" class="form-control" id="owner_name"  name="owner_name" value="<?=$info_applicant["owner_name"]?>">
                </div>
                 <div class="form-group">
                <label for="email">บริษัทคุณได้เข้าตลาดหลักทรัพย์แล้วหรือไม่ ถ้าใช่ ระบุระยะเวลาที่เข้าตลาดหลักทรัพย์</label>
                <input type="text" class="form-control" id="period_exchange"  name="period_exchange" value="<?=$info_applicant["period_exchange"]?>">
                </div>
                 <div class="form-group">
                <label for="email">ธุรกิจ หรือบริษัท มีทีมงานกี่คน</label>
                <input type="text" class="form-control" id="company_teams"  name="company_teams" value="<?=$info_applicant["company_teams"]?>">
                </div>
                 <div class="form-group">
                <label for="email">ธุรกิจ หรือบริษัท เปิดดำเนินการมีแล้วกี่ปี</label>
                <input type="text" class="form-control" id="company_year"  name="company_year" value="<?=$info_applicant["company_year"]?>">
                </div>
                 <div class="form-group">
                <label for="email">คุณมีบริษัทต้นแบบ หรือบริษัทในฝันที่อยากเติบโตเหมือนหรือไม่ (ถ้ามีโปรดระบุ)</label>
                <input type="text" class="form-control" id="company_modal"  name="company_modal" value="<?=$info_applicant["company_modal"]?>">
                </div>
    </div>
</div>
<div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary text-white">
           ข้อมูลด้านการขาย
        </h5>
        <div class="card-body">
                <div class="form-group">
                <label for="email">สินค้าของคุณจำหน่ายไปแล้วกี่ยูนิต</label>
                <input type="text" class="form-control" id="distribution"  name="distribution" value="<?=$info_applicant["distribution"]?>">
                </div>
                 <div class="form-group">
                <label for="email">คุณมีฐานลูกค้าในมือแล้วหรือยัง ถ้ามี กลุ่มลูกค้าของคุณคือใคร</label>
                <textarea class="form-control" rows="3"   id="customer_base"  name="customer_base"><?=$info_applicant["customer_base"]?></textarea>
                </div>
                 <div class="form-group">
                <label for="email">คุณมีคู่ค้าการติดต่อทางธุรกิจหรือมีการเซนต์สัญญาทางธุรกิจแล้วหรือไม่</label>
                <input type="text" class="form-control" id="partner"  name="partner" value="<?=$info_applicant["partner"]?>">
                </div>
                 <div class="form-group">
                <label for="email">คุณมีลูกค้าเป้าหมายที่ต้องการทำสัญญาทางธุรกิจกับคุณหรือไม่ ถ้ามี โปรดระบุ</label>
                <input type="text" class="form-control" id="goal_customer"  name="goal_customer" value="<?=$info_applicant["goal_customer"]?>">
                </div>
    </div>
</div>
<div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary text-white">
           ข้อมูลด้านการผลิต
        </h5>
        <div class="card-body">
                <div class="form-group">
                <label for="email">ใครคือผู้ผลิตหลักของผลิตภัณฑ์ของคุณ</label>
                <input type="text" class="form-control" id="manufacturer_main"  name="manufacturer_main" value="<?=$info_applicant["manufacturer_main"]?>">
                </div>
                 <div class="form-group">
                <label for="email">คุณมีสัญญาการผลิตกับผู้ผลิตหลักแล้วหรือใหม่ คือใคร</label>
                <input type="text" class="form-control" id="manufacturer_new"  name="manufacturer_new" value="<?=$info_applicant["manufacturer_new"]?>">
                </div>
                 <div class="form-group">
                <label for="email">ระยะเวลาที่ใช้ในการผลิตสินค้า</label>
                <input type="text" class="form-control" id="production_time"  name="production_time" value="<?=$info_applicant["production_time"]?>">
                </div>
    </div>
</div>

<div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary text-white">
           ข้อมูลด้านการเงิน
        </h5>
        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">ต้นทุนการผลิตสินค้าต่อชิ้น / บริการ</label>
                        <input type="text" class="form-control" id="cost_per_piece"  name="cost_per_piece" value="<?=$info_applicant["cost_per_piece"]?>">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">ราคาขายส่งต่อชิ้น / บริการ</label>
                        <input type="text" class="form-control" id="wholesale_per_piece"  name="wholesale_per_piece" value="<?=$info_applicant["wholesale_per_piece"]?>">
                    </div>
                </div>
                  <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">ราคาขายปลีกต่อชิ้น / บริการ</label>
                        <input type="text" class="form-control" id="retail_per_piece"  name="retail_per_piece" value="<?=$info_applicant["retail_per_piece"]?>">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">มูลค่าการขาย (Turnover) 3 ปีย้อนหลังจนถึงปัจจุบัน</label>
                        <input type="text" class="form-control" id="turnover"  name="turnover" value="<?=$info_applicant["turnover"]?>">
                    </div>
                </div>
                 <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">กำไรขั้นต้น (Gross Profit) 3 ปีย้อนหลังจนถึงปัจจุบัน</label>
                        <input type="text" class="form-control" id="gross_profit"  name="gross_profit" value="<?=$info_applicant["gross_profit"]?>">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">กำไรสุทธิ (Net Profit) 3 ปีย้อนหลังจนถึงปัจจุบัน</label>
                        <input type="text" class="form-control" id="net_profit"  name="net_profitg" value="<?=$info_applicant["net_profitg"]?>">
                    </div>
                </div>
                 <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">คุณเคยได้รับการร่วมทุนมาก่อนหรือไม่</label>
                        <input type="text" class="form-control" id="ever_joint_venture"  name="ever_joint_venture" value="<?=$info_applicant["ever_joint_venture"]?>">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">เงินลงทุนส่วนตัว จนถึงปัจจุบัน</label>
                        <input type="text" class="form-control" id="personal_investment"  name="personal_investment" value="<?=$info_applicant["personal_investment"]?>">
                    </div>
                </div>
                 <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">บริษัทของคุณมีหนี้สินหรือไม่ (ถ้ามีโปรดระบุ)</label>
                        <input type="text" class="form-control" id="debt"  name="debt" value="<?=$info_applicant["debt"]?>">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">คุณพยากรณ์ยอดขายในแต่ละปี (3 ปี) ข้างหน้าอย่างไร</label>
                        <input type="text" class="form-control" id="sales_forecast"  name="sales_forecast" value="<?=$info_applicant["sales_forecast"]?>">
                    </div>
                </div>
                 <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">คุณพยากรณ์กำไรสุทธิในแต่ละปี (3 ปี) ข้างหน้าอย่างไร</label>
                        <input type="text" class="form-control" id="profit_forecast"  name="profit_forecast" value="<?=$info_applicant["profit_forecast"]?>">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">คุณคิดว่าคุณจะได้รับเงินทุนสนับสนุนจากชาร์ค หรือไม่อย่างไร</label>
                        <input type="text" class="form-control" id="funding_shark"  name="funding_shark" value="<?=$info_applicant["funding_shark"]?>">
                    </div>
                </div>
    </div>
</div>
<div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary text-white">
           ข้อมูลทั่วไป
        </h5>
        <div class="card-body">
                <div class="form-group">
                <label for="email">กรุณาแจ้งอุปกรณ์ต่างๆ ที่ใช้ในการประกอบการนำเสนอให้ทีมงานทราบ และ List รายการที่คุณจะนำมาในวันนำเสนอธุรกิจ เพื่อเตรียมความพร้อมเรื่องสถานที่</label>
                <input type="text" class="form-control" id="equipment"  name="equipment" value="<?=$info_applicant["equipment"]?>">
                </div>
                 <div class="form-group">
                <label for="email">คุณมีผู้ร่วมทีมที่จะร่วมในการนำเสนอหรือไม่, ถ้ามีกรุณาแจ้งชื่อและข้อมูลในการติดต่อ</label>
                <input type="text" class="form-control" id="teammates"  name="teammates" value="<?=$info_applicant["teammates"]?>">
                </div>
    </div>
</div>

</fieldset>
  <fieldset class="form-tab">
    <div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary text-white">
           ข้อมูลประวัติส่วนตัว
        </h5>
        <div class="card-body">
                <div class="form-group">
                <label for="email">ข้อมูลเกี่ยวกับตัวคุณ ประวัติ และความใฝ่ฝันของคุณ</label>
                 <textarea class="form-control" id="business_concept" rows="3" disabled> <?=$info_applicant["entrepreneur_about"]?></textarea>
                </div>
                 <div class="form-group">
                <label for="email">อาชีพ / งานปัจจุบันของคุณ</label>
                <input type="text" class="form-control" id="entrepreneur_job"  name="entrepreneur_job" value="<?=$info_applicant["entrepreneur_job"]?>" disabled>
                </div>
                 <div class="form-group">
                <label for="email">อะไรเป็นแรงบันดาลใจให้คุณเริ่มต้นเป็นนักธุรกิจ / นักลงทุนหน้าใหม่</label>
                <input type="text" class="form-control" id="entrepreneur_inspiration"  name="entrepreneur_inspiration" value="<?=$info_applicant["entrepreneur_inspiration"]?>" disabled>
                </div>
                 <div class="form-group">
                <label for="email">ความปรารถนา ความชอบ งานอดิเรกของคุณ</label>
                <input type="text" class="form-control" id="entrepreneur_hobbies"  name="entrepreneur_hobbies" value="<?=$info_applicant["entrepreneur_hobbies"]?>" disabled>
                </div>
                 <div class="form-group">
                <label for="email">อะไรเป็นสิ่งกระตุ้นและขับเคลื่อนให้คุณใช้ชีวิตในแต่ละวัน</label>
                <input type="text" class="form-control" id="entrepreneur_impulse"  name="entrepreneur_impulse" value="<?=$info_applicant["entrepreneur_impulse"]?>" disabled>
                </div>
                  <div class="form-group">
                <label for="email">ใครมีอิทธิพลในชีวิตคุณมากที่สุด ในด้านใด</label>
                <input type="text" class="form-control" id="entrepreneur_influence"  name="entrepreneur_influence" value="<?=$info_applicant["entrepreneur_influence"]?>" disabled>
                </div>
                  <div class="form-group">
                <label for="email">อะไรที่เป็นเรื่องยากและเป็นอุปสรรคสำหรับคุณที่คุณได้เผชิญมา ก่อนจะมาถึงจุดนี้ได้ และอะไรเป็นสาเหตุให้คุณก้าวเดินในธุรกิจต่อไปได้</label>
                <textarea class="form-control" id="entrepreneur_obstacle" rows="3"  name="entrepreneur_obstacle" disabled>><?=$info_applicant["entrepreneur_obstacle"]?></textarea>
                </div>
                  <div class="form-group">
                <label for="email">คุณมีความทรงจำที่ดีอะไรบ้างที่นำพาคุณให้ประสบความสำเร็จจนถึงจุดนี้ได้</label>
                <input type="text" class="form-control" id="entrepreneur_memory"  name="entrepreneur_memory" value="<?=$info_applicant["entrepreneur_memory"]?>" disabled>
                </div>
                  <div class="form-group">
                <label for="email">กรุณาบอกข้อมูลด้านครอบครัวของคุณ สถานภาพสมรส จำนวนบุตรกี่คน</label>
                <input type="text" class="form-control" id="entrepreneur_status"  name="entrepreneur_status" value="<?=$info_applicant["entrepreneur_status"]?>" disabled>
                </div>
                  <div class="form-group">
                <label for="email">คุณจะบอกถึงความเป็นตัวตนของคุณอย่างไรบ้าง</label>
                <textarea class="form-control" rows="3"   id="entrepreneur_individuality"  name="entrepreneur_individuality" disabled><?=$info_applicant["entrepreneur_individuality"]?></textarea>
                </div>
                  <div class="form-group">
                <label for="email">คุณคิดว่าคุณจะมีความรู้สึกอย่างไรในวันนำเสนอนักลงทุนในวันถ่ายทำจริง</label>
                <textarea class="form-control" rows="3"   id="entrepreneur_feeling"  name="entrepreneur_feeling" disabled><?=$info_applicant["entrepreneur_feeling"]?></textarea>
                </div>
                    <div class="form-group">
                <label for="email">ข้อมูลอื่นๆ ที่ต้องการบอกเรา</label>
                <textarea class="form-control" rows="3"   id="entrepreneur_other"  name="entrepreneur_other" disabled><?=$info_applicant["entrepreneur_other"]?></textarea>
                </div>
    </div>
</div>

</fieldset>
 <fieldset class="form-tab">

    </fieldset>
    <div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary text-white">
            เอกสารประกอบ
        </h5>
        <div class="card-body">
           <div class="list-group mb-2" >
            <a href="<?=(isset($_POST["status"]) ? "../sharktank_file/$en_id/".$info_applicant["equipment_file"] : "file/$en_id/".$info_applicant["equipment_file"])?> " target="_blank" class="list-group-item list-group-item-action <?=($info_applicant["equipment_file"] != null) ? "text-white bg-success" : "disabled"?>">อุปกรณ์ต่างๆ ที่ใช้ในการประกอบการนำเสนอ</a>
            <a href="<?=(isset($_POST["status"]) ? "../sharktank_file/$en_id/".$info_applicant["company_certificate"] : "file/$en_id/".$info_applicant["company_certificate"])?>" target="_blank"class="list-group-item list-group-item-action <?=($info_applicant["company_certificate"] != null) ? "text-white bg-success" : "disabled"?>">หนังสือรับรองบริษัทฯ</a>
            <a href="<?=(isset($_POST["status"]) ? "../sharktank_file/$en_id/".$info_applicant["shareholders"] : "file/$en_id/".$info_applicant["shareholders"])?>"  target="_blank" class="list-group-item list-group-item-action <?=($info_applicant["shareholders"] != null) ? "text-white bg-success" : "disabled"?>">บอจ.5</a>
            <a href="<?=(isset($_POST["status"]) ? "../sharktank_file/$en_id/".$info_applicant["financial_statements"] : "file/$en_id/".$info_applicant["financial_statements"])?>" target="_blank" class="list-group-item list-group-item-action <?=($info_applicant["financial_statements"] != null) ? "text-white bg-success" : "disabled"?>">งบการเงิน</a>
            <a href="<?=(isset($_POST["status"]) ? "../sharktank_file/$en_id/".$info_applicant["entrepreneur_idcard"] : "file/$en_id/".$info_applicant["entrepreneur_idcard"])?>" target="_blank" class="list-group-item list-group-item-action <?=($info_applicant["entrepreneur_idcard"] != null) ? "text-white bg-success" : "disabled"?>">สำเนาบัตรประชาชน</a>
            <a href="<?=(isset($_POST["status"]) ? "../sharktank_file/$en_id/".$info_applicant["business_model"] : "file/$en_id/".$info_applicant["business_model"])?>" target="_blank" class="list-group-item list-group-item-action <?=($info_applicant["business_model"] != null) ? "text-white bg-success" : "disabled"?>">Business Model</a>
            <a href="<?=(isset($_POST["status"]) ? "../sharktank_file/$en_id/".$info_applicant["business_plan"] : "file/$en_id/".$info_applicant["business_plan"])?>" target="_blank" class="list-group-item list-group-item-action <?=($info_applicant["business_plan"] != null) ? "text-white bg-success" : "disabled"?>">Business Plan</a>
            <a href="<?=(isset($_POST["status"]) ? "../sharktank_file/$en_id/".$info_applicant["pitch_deck"] : "file/$en_id/".$info_applicant["pitch_deck"])?>" target="_blank" class="list-group-item list-group-item-action <?=($info_applicant["pitch_deck"] != null) ? "text-white bg-success" : "disabled"?>" >Pitch Deck</a>
            </div>
              <button type="button"  class="btn btn-info" id="export_pdf" >Export pdf</button>
              <button type="button"  class="btn btn-primary" id="export_excel" >Export excel</button>
    </div>
  
</div>

</fieldset>

 <div class="col text-center mb-3">
<button type="button"  class="btn btn-success" id="approved">Approved</button>
<button type="button"  class="btn btn-warning" id="rejected">Resend</button>
</div>
</div>
                                            <!-- </form> -->
                                       <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">ปิดหน้าต่าง</button>
        <div id="button-approved"></div>
      </div>

                                </div>
                                
        <script>

           

$.fn.modal.Constructor.prototype._enforceFocus = function() {};
    $('#export_pdf').click(function(){
            $.ajax({
            type: 'POST',
            url: '/pdf-export',
            dataType: "json",
            data: {data : <?=json_encode($info_applicant,JSON_UNESCAPED_UNICODE)?>},
            success: function(data){
                window.open('<?=(isset($_POST["status"]) ? "../" : "")?>'+data.pathfile, '_blank');
}
});
});
$('#export_excel').click(function(){
        var id_en = '<?=$en_id?>';
            $.ajax({
            type: 'POST',
            url: '/excel-export',
            dataType: "json",
            data: {en_id : id_en},
            success: function(data){
                window.open('<?=(isset($_POST["status"]) ? "../" : "")?>'+data.pathfile, '_blank');
}
});
});
function openfile(){
    window.open(data.pathfile, '_blank');
}
  $('#approved').click(function(){
     var id_en = '<?=$en_id?>';

      Swal.fire({
        title: 'ยืนยันข้อมูลและเอกสารผู้สมัคร',
        text: "คุณได้ตรวจสอบเอกสารผู้สมัครเรียบร้อยถูกต้องแล้วใช่หรือไม่ ?",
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
            data: {'id' : id_en,'status' : 'document submitted' },
            success: function(response){
                Swal.fire('บันทึกรายการสำเร็จ','รหัสออดิชั่น '+response.data.id_audition,'success').then(function(){ 
                    // send_mail(response.ref_code).then(function(){ 
                    location.reload();
                       });
               
    }
        });
}
});
});


$( document ).ready(function() {
const currentPath = window.location.pathname;
const pathSegments = currentPath.split('/')[1];

if(pathSegments == "audition" || pathSegments == "group" ){
$("#rejected").hide();
}
});

 $('#rejected').click(function(){
     var id_en = '<?=$en_id?>';
    var data = new FormData();
data.append( "id", id_en );
data.append( "status", "edit document" );
      Swal.fire({
        title: 'แก้ไขเอกสารผู้สมัคร',
        //html: "คุณต้องการส่งอีเมลให้ผู้สมัคร<br>เพื่อทำการแก้ไขข้อมูลใช่หรือไม่ ?",
        input: 'text',
        icon: 'warning',
        inputAttributes: {
            autocapitalize: 'off',
            value : 'กรุณากรอกเหตุผล'
        },
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ยืนยัน',
        cancelButtonText: 'ยกเลิก',
        showLoaderOnConfirm: true,
        preConfirm: (messageP) => {
            return fetch('/api/sharktank-update', { method: 'POST',body: data })
            .then((response) => response.json())
            .then((info_audition) => {
                       $.ajax({
            type: 'POST',
            url: '/sendmail/audition',
            dataType: "json",
            data: { 
                'ref_code': info_audition.data.ref_code, 
                'email': info_audition.data.entrepreneur_email,
                'remark' : messageP,
                'status' : "edit document"
            },
            success: function(response){
                    response.json();
                }
            });
                })
            .catch((error) => {
                console.error('Error:', error);
            });
        }
        }).then((result) => {
        if (result.isConfirmed){
             Swal.fire('บันทึกรายการสำเร็จ','ส่งอีเมลแจ้งการแก้ไขเรียบร้อยแล้ว','success').then(function(){ 
                    location.reload();
                       });
}
});
});
$(document).ready(function() {
$("#form-edit").submit(function(e) {
  var id_en = '<?=$en_id?>';
 var investment = $("#investment").val();
  var share =  $("#share").val();
  var business_name =  $("#business_name").val();
    e.preventDefault(); // avoid to execute the actual submit of the form.
 var data = new FormData();
data.append( "en_id", id_en );
data.append( "investment", investment );
data.append( "share", share);
data.append( "business_name", business_name);
    var formData = $(this).serialize()
    console.log(formData);
    Swal.fire({
      title: 'แก้ไขเอกสารผู้สมัคร',
        html: "คุณต้องการแก้ไขข้อมูลผู้สมัครใช่หรือไม่ ?",
        // input: 'text',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ยืนยัน',
        cancelButtonText: 'ยกเลิก',
        showLoaderOnConfirm: true,
        preConfirm: (messageP) => {
            return fetch('/api/sharktank-update/infoaudition', { method: 'POST',body: data })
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
}).then((result) => {
        if (result.isConfirmed){
             Swal.fire('บันทึกรายการสำเร็จ','แก้ไข้ข้อมูลผู้สมัครเรียบร้อยแล้ว','success').then(function(){ 
                    location.reload();
                       });
}
});

    // $.ajax({
    //     type: "POST",
    //     url: "/api/sharktank-update/infoaudition",
    //     data: form.serialize(), // serializes the form's elements.
    //     success: function(data)
    //     {
    //       alert(data); // show response from the php script.
    //     }
    // });
    
});
$(".custom-file-input").on("change", function() {
  var fileName = $(this).val().split("\\").pop();
  $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
});
$("#form-edit-sale").submit(function(e) {
        e.preventDefault(); // avoid to execute the actual submit of the form.
  var id_en = '<?=$en_id?>';
    var formData = new FormData($(this)[0]);
  
//     formData += formData + "&id_en=" + id_en;
        formData.append( "id_en", id_en);
    console.log(formData);
    Swal.fire({
      title: 'แก้ไขเอกสารผู้สมัคร',
        html: "คุณต้องการแก้ไขข้อมูลผู้สมัครใช่หรือไม่ ?",
        // input: 'text',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ยืนยัน',
        cancelButtonText: 'ยกเลิก',
        showLoaderOnConfirm: true,
        preConfirm: (messageP) => {
            return fetch('/api/sharktank-update/sale_chanel', { method: 'POST',body: formData })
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
}).then((result) => {
        if (result.isConfirmed){
             Swal.fire('บันทึกรายการสำเร็จ','แก้ไข้ข้อมูลผู้สมัครเรียบร้อยแล้ว','success').then(function(){ 
                    location.reload();
                       });
}
});

  
    
});
$("#form-upload_picture").submit(function(e) {
        e.preventDefault(); // avoid to execute the actual submit of the form.
  var id_en = '<?=$en_id?>';
    var formData = new FormData($(this)[0]);
  
//     formData += formData + "&id_en=" + id_en;
        formData.append( "id_en", id_en);
    Swal.fire({
      title: 'แก้ไขรูปผู้สมัคร',
        html: "คุณต้องการแก้ไขข้อมูลผู้สมัครใช่หรือไม่ ?",
        // input: 'text',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'ยืนยัน',
        cancelButtonText: 'ยกเลิก',
        showLoaderOnConfirm: true,
        preConfirm: (messageP) => {
            return fetch('/api/sharktank-update/picture', { method: 'POST',body: formData })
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
}).then((result) => {
        if (result.isConfirmed){
                if(result.value.status == "success"){
             Swal.fire('บันทึกรายการสำเร็จ','แก้ไข้ข้อมูลผู้สมัครเรียบร้อยแล้ว','success').then(function(){ 
                    location.reload();
                       });
                }
                else{
                        Swal.fire('บันทึกไม่สำเร็จ',result.value.message,'error').then(function(){ 
                    location.reload();
                       });
               
                }
}
});

  
    
});
});
</script>
                              
                              