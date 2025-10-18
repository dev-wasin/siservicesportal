<?php 
$date = date("Y-m-d H:m:s");
$ts=time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Slim Up Center - Complaint Channel</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script>
var ts = <?php echo $ts ?>;

function word(){

	document.getElementById('__code__').src='verify_code/' + ++ts;        

}
</script>
 <script
  src="https://code.jquery.com/jquery-3.6.0.min.js"
  integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4="
  crossorigin="anonymous"></script>
  <script  language="JavaScript"  type="text/javascript" src="assets/js/form.js?<?=$ts?>"></script>
  <script  language="JavaScript"  type="text/javascript" src="assets/js/form.js?<?=$ts?>"></script>
  <script src="https://unpkg.com/gijgo@1.9.13/js/gijgo.min.js" type="text/javascript"></script>
    <link href="https://unpkg.com/gijgo@1.9.13/css/gijgo.min.css" rel="stylesheet" type="text/css" />
  

  
</head>
<body>
<div class="container">
  <div class="card">
    <div class="card-header"><strong>แจ้งข้อร้องเรียนและข้อเสนอแนะ</strong><br>
<div class="form-group">
        <p>ท่านสามารถร้องเรียนหรือแจ้งเบาะแสเกี่ยวกับการกระทำผิดกฎหมาย หรือการไม่ปฏิบัติตามนโยบายของ บริษัท ซาวน่า อิตาเลีย (ประเทศไทย) จำกัด ในเรื่อง บรรษัทภิบาล จรรยาบรรณในการดำเนินธุรกิจการต่อต้านคอร์รัปชั่น/ทุจริต และจรรยาบรรณคู่ธุรกิจ โดยบริษัทจะรักษาข้อมูลของท่านเป็นอย่างดี และดำเนินการอย่างรัดกุมต่อไป ช่องทางนี้ไม่รับพิจารณาข้อร้องเรียนเรื่องคุณภาพสินค้าหรือการให้บริการ โปรดติดต่อผู้จำหน่ายหรือให้บริการโดยตรง ทั้งนี้ ผู้ร้องเรียนต้องแจ้งข้อมูลที่เป็นความจริง ไม่กล่าวหาผู้อื่นโดยไม่มีหลักฐานที่ชัดเจนเพียงพอ<br>
          <br>
        สำนักงานใหญ่<br>
        87 อาคารเอ็มไทย ออลซีซั่นเพรส ชั้น 10 ห้อง 5 ถนนวิทยุ แขวงลุมพินี เขตปทุมวัน กรุงเทพมหานคร<br>
        2 อาคาร มารีนเพลส ซ. ลาดปลาเค้า32 แขวง จรเข้บัว เขต ลาพร้าว กทม 10230        <br>
          <br>
          โทร : 02-696-2240<br>
        โทรสาร :02-696-2240</p>
</div>
    </div>
    <div class="card-body">
    <form id="formcomplain" name="formcomplain" method="post" autocomplete="off" onSubmit="return sendcomplaint();">
        <div class="form-group">
        <label for="pwd">วันที่แจ้ง</label>
        <input id="datepicker" placeholder="<?=$date?>"  plan width="276"  disabled/>
        <script>
            $('#datepicker').datepicker({
                uiLibrary: 'bootstrap4'
            });
        </script>
        </div>
        <div class="form-group">
        <label for="pwd">ประเภทการร้องเรียน</label>
        <select class="form-control" name="txtcategory" id="txtcategory">
        <option>ข้อเสนอแนะ/ข้อคิดเห็น/คำชมเชย</option>
        <option>สอบถามข้อมูล/ร้องเรียนการให้บริการต่างๆ</option>
    </select>
    </div>
    <div class="form-group">
        <label for="pwd">หน่วยงาน</label>
        <select class="form-control" name="txtcompany" id="txtcompany">
        <option>SAU - บริษัท ซาวน่า อิตาเลีย (ประเทศไทย) จำกัด</option>
    </select>
    </div>
    <div class="form-group">
        <label for="txtmessage">ปัญหาหรือข้อเสนอแนะ</label>
        <textarea class="form-control" rows="3" name="txtmessage" id="txtmessage" ></textarea>
    </div>
    
    <div id="call_back">
        <div class="form-group">
            <label for="txtcontact">ชื่อ-นามสกุล</label>
            <input type="text" class="form-control" name="txtname" id="txtname">
        </div>
        <div class="form-group">
            <label for="txtcontact">เบอร์ติดต่อ</label>
            <input type="text" class="form-control" name="txttel" id="txttel">
        </div>
        <div class="form-group">
            <label for="txtemail">อีเมลสำหรับการติดต่อกลับ</label>
            <input type="email" class="form-control" name="txtemail" id="txtemail">
        </div>
    </div>
    <!-- ***รองรับเฉพาะไฟล์ภาพ jpg,jpeg,png หรือไฟล์เอกสาร word excel pdf เท่านั้น
    <div class="form-group">
    <label for="pwd">ไฟล์แนบ</label>
    <div class="custom-file">
  <input type="file" class="custom-file-input" name="file" id="customFile">
  <label class="custom-file-label" for="customFile">Choose file</label>
</div>
        </div> -->
        <div class="form-group">
<div class="gov-com-form">
              <table border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td><img src="verify_code/<?php echo $ts; ?>" name="__code__"  id="__code__" /></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                  <td ><a style="cursor:pointer;" class="click" onClick="document.getElementById('__code__').src='verify_code/' + ++ts;" >
                  <div>คลิกเพื่อเปลี่ยนรหัสยืนยัน</div></a></td>
                </tr>
              </table>
            </div>
<div class="gov-com-topic">รหัสยืนยัน</div>
            <div class="gov-com-form">
              <table width="100%" border="0" cellspacing="0" cellpadding="0">
                <tr>
                  <td><input class="txtbox"  type="text" name="txtcode" id="txtcode" value="" /></td>
                  <td>&nbsp;</td>
                  <td valign="top"><div class="important">*</div></td>
                </tr>
              </table>
            </div>
        </div>
            <button type="submit" class="btn btn-primary" >บันทึก</button>
<button type="botton" class="btn btn-danger" >ยกเลิก</button>
</form>
        </div>

       
    </div>
  </div>
</div>

<script>
// Add the following code if you want the name of the file appear on select
   $(function () {
    $('#call_back').hide();
      $( "#txtcategory" ).change(function() {
      if($('#txtcategory').val() == "สอบถามข้อมูล/ร้องเรียนการให้บริการต่างๆ")
        $('#call_back').show();
      else
        $('#call_back').hide();
        
    });
   });
</script>
</body>
</html>
