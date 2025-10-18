<?php 
$en_id = $_POST["id"];
$info_applicant = $db->get_audition_all($en_id);
?>
<style>
    .modal-lg {
    max-width: 80% !important;
}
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
        <form id="info_applicant">
          <fieldset class="form-tab">
    <div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary">
            ข้อมูลธุรกิจ
        </h5>
        <div class="card-body">
                <div class="form-group">
                <label for="email">ชื่อธุรกิจ/ผลิตภัณฑ์/บริการ</label>
                <input type="text" class="form-control" id="business_name"  name="business_name" placeholder="<?=$info_applicant["business_name"]?>" >
                 <div class="invalid-feedback">
                    Doesn't look good!
                </div>
                </div>
             <div class="form-row">
                <div class="col">
                    <label for="exampleFormControlSelect1" class="required-field">สถานะทางธุรกิจ</label>
                    <input type="text" class="form-control" id="business_name"  name="business_name" placeholder="<?=$info_applicant["business_status"]?>" >
                </div>
                  <div class="col">
                    <label for="exampleFormControlSelect1" class="required-field">ประเภทธุรกิจ</label>
                    <input type="text" class="form-control" id="business_name"  name="business_name" placeholder="<?=$info_applicant["business_type"]?>" >
                </div>
            </div>
            <div class="form-group">
                <label for="exampleFormControlTextarea1" class="required-field" >อธิบายแนวความคิด</label>
                <textarea class="form-control" id="business_concept" rows="3"  placeholder="<?=$info_applicant["business_concept"]?>" ></textarea>
            </div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="email" class="required-field">จำนวนเงินลงทุนที่ต้องการ</label>
                <input type="number" class="form-control" id="investment"  placeholder="<?=$info_applicant["investment"]?>" >
                </div>
                 <div class="form-group col-md-6">
                <label for="email" class="required-field">% หุ้นที่เสนอให้ชาร์ค</label>
                <input type="number" class="form-control" id="share" name="share" placeholder="<?=$info_applicant["share"]?>" >
                </div>
            </div>
    </div>
</div>
 <div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary">
            ข้อมูลส่วนตัว
        </h5>
        <div class="card-body">
             <div class="form-row">
            <div class="form-group col-md-6">
                    <label for="email" class="required-field">ชื่อนามสกุล</label>
                    <input type="text" class="form-control" id="entrepreneur_name"  name="entrepreneur_name" placeholder="<?=$info_applicant["entrepreneur_name"]?>">
                </div>
            <div class="form-group col-md-6">
                    <label for="email" class="required-field">Email</label>
                    <input type="email" class="form-control" id="entrepreneur_email"  name="entrepreneur_email" placeholder="<?=$info_applicant["entrepreneur_email"]?>">
                </div>
            </div>
                <div class="form-row">
                 <div class="form-group col-md-4">
                    <label for="email" class="required-field">อายุ</label>
                    <input type="number" class="form-control" id="entrepreneur_age"  name="entrepreneur_age" placeholder="<?=$info_applicant["entrepreneur_age"]?>">
                </div>
               <div class="form-group col-md-4">
                    <label for="email" class="required-field">เบอร์โทรศัพท์</label>
                    <input type="number" class="form-control" id="entrepreneur_tell" name="entrepreneur_tell" placeholder="<?=$info_applicant["entrepreneur_tell"]?>">
                </div>
                 <div class="form-group col-md-4">
                    <label for="email">LINE ID</label>
                    <input type="text" class="form-control" id="entrepreneur_line"  name="entrepreneur_line"  placeholder="<?=$info_applicant["entrepreneur_line"]?>">
                </div>
                </div>
            </div>
</div>
 <div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary">
            ข้อมูลทั่วไป
        </h5>
        <div class="card-body">
             <div class="form-group">
                <label for="your_personality" class="required-field">ให้ใช้พื้นที่นี้ในการบอกลักษณะตัวตนของคุณที่อยากจะบอกให้กับทางรายการทราบ</label>
                <textarea class="form-control" id="your_personality" name="your_personality" rows="3" placeholder="<?=$info_applicant["your_personality"]?>"></textarea>
            </div>
            </div>
    </div>
     <div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary">
           ยอดขายและกำไรย้อนหลัง ภายในระยะเวลา 3 ปี
        </h5>
        <div class="card-body">
            <div class="form-row">
            <div class="form-group col-md-3">
                        <label for="email">ยอดขายปี พ.ศ.</label>
                        <input type="number" class="form-control" id="sale_year_1"  name="sale_year_1" placeholder="<?=$info_applicant["sale_year_1"]?>">
                </div>
                <div class="form-group col-md-3">
                        <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                        <input type="number" class="form-control" id="sale_1"  name="sale_1"  placeholder="<?=$info_applicant["sale_1"]?>">
                </div>
                <div class="form-group col-md-3">
                        <label for="email">คิดเป็นกำไร (หน่วย : %)</label>
                        <input type="number" class="form-control" id="profit_1"  name="profit_1" placeholder="เปอเซนต์ (%)" placeholder="<?=$info_applicant["profit_1"]?>">
                </div>
                <div class="form-group col-md-3">
                        <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                        <input type="number" class="form-control" id="profit_sale_1"  name="profit_sale_1" placeholder="<?=$info_applicant["profit_sale_1"]?>">
                </div>
            </div>
             <hr/>
             <div class="form-row">
           <div class="form-group col-md-3">
                    <label for="email">ยอดขายปี พ.ศ.</label>
                   <input type="number" class="form-control" id="sale_year_2"  name="sale_year_2" placeholder="<?=$info_applicant["sale_year_2"]?>">
            </div>
             <div class="form-group col-md-3">
                    <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                    <input type="number" class="form-control" id="sale_2"  name="sale_2" placeholder="<?=$info_applicant["sale_2"]?>">
            </div>
             <div class="form-group col-md-3">
                    <label for="email">คิดเป็นกำไร (หน่วย : %)</label>
                    <input type="number" class="form-control" id="profit_2"  name="profit_2" placeholder="เปอเซนต์ (%)" placeholder="<?=$info_applicant["profit_2"]?>">
            </div>
             <div class="form-group col-md-3">
                    <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                    <input type="number" class="form-control" id="profit_sale_2"  name="profit_sale_2" placeholder="<?=$info_applicant["profit_sale_2"]?>">
            </div>
            </div>
             <hr/>
             <div class="form-row">
           <div class="form-group col-md-3">
                    <label for="email">ยอดขายปี พ.ศ.</label>
                     <input type="number" class="form-control" id="sale_year_3"  name="sale_year_3" placeholder="<?=$info_applicant["sale_year_3"]?>">
            </div>
            <div class="form-group col-md-3">
                    <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                    <input type="number" class="form-control" id="sale_3"  name="sale_3" placeholder="<?=$info_applicant["sale_3"]?>">
            </div>
           <div class="form-group col-md-3">
                    <label for="email">คิดเป็นกำไร (หน่วย : %)</label>
                    <input type="number" class="form-control" id="profit_3"  name="profit_3" placeholder="เปอเซนต์ (%)" placeholder="<?=$info_applicant["profit_3"]?>">
            </div>
             <div class="form-group col-md-3">
                    <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                    <input type="number" class="form-control" id="profit_sale_3"  name="profit_sale_3" placeholder="<?=$info_applicant["profit_sale_3"]?>">
            </div>
            </div>
    </div>
  
</div>
</fieldset>
    <fieldset class="form-tab">
    <div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary">
            ข้อมูลผลิตภัณฑ์ / บริการ / ธุรกิจของคุณ
        </h5>
        <div class="card-body">
                <div class="form-group" >
                <label for="email" class="required-field">ชื่อธุรกิจ</label>
                <input type="text" class="form-control" id="business_name_2"  name="business_name_2" placeholder="<?=$info_applicant["business_name"]?>">
                </div>
                 <div class="form-group">
                <label for="email" class="required-field">ผลิตภัณฑ์ / ไอเดีย ได้จดสิทธิบัตรหรือไม่</label>
                <input type="text" class="form-control" id="patent"  name="patent" placeholder="<?=$info_applicant["patent"]?>">
                </div>
                 <div class="form-group">
                <label for="email">ใครคือคู่แข่งของคุณ</label>
                <input type="text" class="form-control" id="business_competitor"  name="business_competitor" placeholder="<?=$info_applicant["business_competitor"]?>">
                </div>
                 <div class="form-group">
                <label for="email">อะไรเป็นจุดขายของคุณ</label>
                <input type="text" class="form-control" id="selling_point"  name="selling_point" placeholder="<?=$info_applicant["selling_point"]?>">
                </div>
                 <div class="form-group">
                <label for="email">หากมีคู่แข่ง คุณคิดว่าคุณจะได้สัดส่วนทางการตลาดเป็นอย่างไร</label>
                <input type="text" class="form-control" id="market_share"  name="market_share" placeholder="<?=$info_applicant["market_share"]?>">
                </div>
    </div>
</div>
<div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary">
            ข้อมูลบริษัท
        </h5>
        <div class="card-body">
                <div class="form-group">
                <label for="email" class="required-field">คุณได้จดทะเบียนบริษัทแล้วหรือไม่ ถ้ามีโปรดระบุ</label>
                <input type="text" class="form-control" id="company_registration"  name="company_registration" placeholder="<?=$info_applicant["company_registration"]?>">
                </div>
                 <div class="form-group">
                <label for="email" class="required-field">ที่ตั้งของบริษัท</label>
                <input type="text" class="form-control" id="company_location"  name="company_location" placeholder="<?=$info_applicant["company_location"]?>">
                </div>
                 <div class="form-group">
                <label for="email" class="required-field">บริษัทนี้เป็นบริษัทแรกของคุณหรือไม่  กรุณาระบุหากมีบริษัทอื่นด้วย</label>
                <input type="text" class="form-control" id="company_other"  name="company_other" placeholder="<?=$info_applicant["company_other"]?>">
                </div>
                 <div class="form-group">
                <label for="email" class="required-field">ชื่อเจ้าของและหุ้นส่วนบริษัท</label>
                <input type="text" class="form-control" id="owner_name"  name="owner_name" placeholder="<?=$info_applicant["owner_name"]?>">
                </div>
                 <div class="form-group">
                <label for="email">บริษัทคุณได้เข้าตลาดหลักทรัพย์แล้วหรือไม่ ถ้าใช่ ระบุระยะเวลาที่เข้าตลาดหลักทรัพย์</label>
                <input type="text" class="form-control" id="period_exchange"  name="period_exchange" placeholder="<?=$info_applicant["period_exchange"]?>">
                </div>
    </div>
</div>
<div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary">
           ข้อมูลด้านการขาย
        </h5>
        <div class="card-body">
                <div class="form-group">
                <label for="email">สินค้าของคุณจำหน่ายไปแล้วกี่ยูนิต</label>
                <input type="text" class="form-control" id="distribution"  name="distribution" placeholder="<?=$info_applicant["distribution"]?>">
                </div>
                 <div class="form-group">
                <label for="email">คุณมีฐานลูกค้าในมือแล้วหรือยัง ถ้ามี กลุ่มลูกค้าของคุณคือใคร</label>
                <input type="text" class="form-control" id="customer_base"  name="customer_base" placeholder="<?=$info_applicant["customer_base"]?>">
                </div>
                 <div class="form-group">
                <label for="email">คุณมีคู่ค้าการติดต่อทางธุรกิจหรือมีการเซนต์สัญญาทางธุรกิจแล้วหรือไม่</label>
                <input type="text" class="form-control" id="partner"  name="partner" placeholder="<?=$info_applicant["partner"]?>">
                </div>
                 <div class="form-group">
                <label for="email">คุณมีลูกค้าเป้าหมายที่ต้องการทำสัญญาทางธุรกิจกับคุณหรือไม่ ถ้ามี โปรดระบุ</label>
                <input type="text" class="form-control" id="goal_customer"  name="goal_customer" placeholder="<?=$info_applicant["goal_customer"]?>">
                </div>
    </div>
</div>
<div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary">
           ข้อมูลด้านการผลิต
        </h5>
        <div class="card-body">
                <div class="form-group">
                <label for="email">ใครคือผู้ผลิตหลักของผลิตภัณฑ์ของคุณ</label>
                <input type="text" class="form-control" id="manufacturer_main"  name="manufacturer_main" placeholder="<?=$info_applicant["manufacturer_main"]?>">
                </div>
                 <div class="form-group">
                <label for="email">คุณมีสัญญาการผลิตกับผู้ผลิตหลักแล้วหรือใหม่ คือใคร</label>
                <input type="text" class="form-control" id="manufacturer_new"  name="manufacturer_new" placeholder="<?=$info_applicant["manufacturer_new"]?>">
                </div>
                 <div class="form-group">
                <label for="email">ระยะเวลาที่ใช้ในการผลิตสินค้า</label>
                <input type="text" class="form-control" id="production_time"  name="production_time" placeholder="<?=$info_applicant["production_time"]?>">
                </div>
    </div>
</div>

<div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary">
           ข้อมูลด้านการเงิน
        </h5>
        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">ต้นทุนการผลิตสินค้าต่อชิ้น / บริการ</label>
                        <input type="text" class="form-control" id="cost_per_piece"  name="cost_per_piece" placeholder="<?=$info_applicant["cost_per_piece"]?>">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">ราคาขายส่งต่อชิ้น / บริการ</label>
                        <input type="text" class="form-control" id="wholesale_per_piece"  name="wholesale_per_piece" placeholder="<?=$info_applicant["wholesale_per_piece"]?>">
                    </div>
                </div>
                  <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">ราคาขายปลีกต่อชิ้น / บริการ</label>
                        <input type="text" class="form-control" id="retail_per_piece"  name="retail_per_piece" placeholder="<?=$info_applicant["retail_per_piece"]?>">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">มูลค่าการขาย (Turnover) 3 ปีย้อนหลังจนถึงปัจจุบัน</label>
                        <input type="text" class="form-control" id="turnover"  name="turnover" placeholder="<?=$info_applicant["turnover"]?>">
                    </div>
                </div>
                 <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">กำไรขั้นต้น (Gross Profit) 3 ปีย้อนหลังจนถึงปัจจุบัน</label>
                        <input type="text" class="form-control" id="gross_profit"  name="gross_profit" placeholder="<?=$info_applicant["gross_profit"]?>">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">กำไรสุทธิ (Net Profit) 3 ปีย้อนหลังจนถึงปัจจุบัน</label>
                        <input type="text" class="form-control" id="net_profit"  name="net_profitg" placeholder="<?=$info_applicant["net_profitg"]?>">
                    </div>
                </div>
                 <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">คุณเคยได้รับการร่วมทุนมาก่อนหรือไม่</label>
                        <input type="text" class="form-control" id="ever_joint_venture"  name="ever_joint_venture" placeholder="<?=$info_applicant["ever_joint_venture"]?>">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">เงินลงทุนส่วนตัว จนถึงปัจจุบัน</label>
                        <input type="text" class="form-control" id="personal_investment"  name="personal_investment" placeholder="<?=$info_applicant["personal_investment"]?>">
                    </div>
                </div>
                 <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">บริษัทของคุณมีหนี้สินหรือไม่ (ถ้ามีโปรดระบุ)</label>
                        <input type="text" class="form-control" id="debt"  name="debt" placeholder="<?=$info_applicant["debt"]?>">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">คุณพยากรณ์ยอดขายในแต่ละปี (3 ปี) ข้างหน้าอย่างไร</label>
                        <input type="text" class="form-control" id="sales_forecast"  name="sales_forecast" placeholder="<?=$info_applicant["sales_forecast"]?>">
                    </div>
                </div>
                 <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">คุณพยากรณ์กำไรสุทธิในแต่ละปี (3 ปี) ข้างหน้าอย่างไร</label>
                        <input type="text" class="form-control" id="profit_forecast"  name="profit_forecast" placeholder="<?=$info_applicant["profit_forecast"]?>">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">คุณคิดว่าคุณจะได้รับเงินทุนสนับสนุนจากชาร์ค หรือไม่อย่างไร</label>
                        <input type="text" class="form-control" id="funding_shark"  name="funding_shark" placeholder="<?=$info_applicant["funding_shark"]?>">
                    </div>
                </div>
    </div>
</div>
<div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary">
           ข้อมูลทั่วไป
        </h5>
        <div class="card-body">
                <div class="form-group">
                <label for="email">กรุณาแจ้งอุปกรณ์ต่างๆ ที่ใช้ในการประกอบการนำเสนอให้ทีมงานทราบ และ List รายการที่คุณจะนำมาในวันนำเสนอธุรกิจ เพื่อเตรียมความพร้อมเรื่องสถานที่</label>
                <input type="text" class="form-control" id="equipment"  name="equipment" placeholder="<?=$info_applicant["equipment"]?>">
                </div>
                 <div class="form-group">
                <label for="email">คุณมีผู้ร่วมทีมที่จะร่วมในการนำเสนอหรือไม่, ถ้ามีกรุณาแจ้งชื่อและข้อมูลในการติดต่อ</label>
                <input type="text" class="form-control" id="teammates"  name="teammates" placeholder="<?=$info_applicant["teammates"]?>">
                </div>
    </div>
</div>

</fieldset>
  <fieldset class="form-tab">
    <div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary">
           ข้อมูลประวัติส่วนตัว
        </h5>
        <div class="card-body">
                <div class="form-group">
                <label for="email">ข้อมูลเกี่ยวกับตัวคุณ ประวัติ และความใฝ่ฝันของคุณ</label>
                <input type="text" class="form-control" id="entrepreneur_about"  name="entrepreneur_about" placeholder="<?=$info_applicant["entrepreneur_about"]?>">
                </div>
                 <div class="form-group">
                <label for="email">อาชีพ / งานปัจจุบันของคุณ</label>
                <input type="text" class="form-control" id="entrepreneur_job"  name="entrepreneur_job" placeholder="<?=$info_applicant["entrepreneur_job"]?>">
                </div>
                 <div class="form-group">
                <label for="email">อะไรเป็นแรงบันดาลใจให้คุณเริ่มต้นเป็นนักธุรกิจ / นักลงทุนหน้าใหม่</label>
                <input type="text" class="form-control" id="entrepreneur_inspiration"  name="entrepreneur_inspiration" placeholder="<?=$info_applicant["entrepreneur_inspiration"]?>">
                </div>
                 <div class="form-group">
                <label for="email">ความปรารถนา ความชอบ งานอดิเรกของคุณ</label>
                <input type="text" class="form-control" id="entrepreneur_hobbies"  name="entrepreneur_hobbies" placeholder="<?=$info_applicant["entrepreneur_hobbies"]?>">
                </div>
                 <div class="form-group">
                <label for="email">อะไรเป็นสิ่งกระตุ้นและขับเคลื่อนให้คุณใช้ชีวิตในแต่ละวัน</label>
                <input type="text" class="form-control" id="entrepreneur_impulse"  name="entrepreneur_impulse" placeholder="<?=$info_applicant["entrepreneur_impulse"]?>">
                </div>
                  <div class="form-group">
                <label for="email">ใครมีอิทธิพลในชีวิตคุณมากที่สุด ในด้านใด</label>
                <input type="text" class="form-control" id="entrepreneur_influence"  name="entrepreneur_influence" placeholder="<?=$info_applicant["entrepreneur_influence"]?>">
                </div>
                  <div class="form-group">
                <label for="email">อะไรที่เป็นเรื่องยากและเป็นอุปสรรคสำหรับคุณที่คุณได้เผชิญมา ก่อนจะมาถึงจุดนี้ได้ และอะไรเป็นสาเหตุให้คุณก้าวเดินในธุรกิจต่อไปได้</label>
                <input type="text" class="form-control" id="entrepreneur_obstacle"  name="entrepreneur_obstacle" placeholder="<?=$info_applicant["entrepreneur_obstacle"]?>">
                </div>
                  <div class="form-group">
                <label for="email">คุณมีความทรงจำที่ดีอะไรบ้างที่นำพาคุณให้ประสบความสำเร็จจนถึงจุดนี้ได้</label>
                <input type="text" class="form-control" id="entrepreneur_memory"  name="entrepreneur_memory" placeholder="<?=$info_applicant["entrepreneur_memory"]?>">
                </div>
                  <div class="form-group">
                <label for="email">กรุณาบอกข้อมูลด้านครอบครัวของคุณ สถานภาพสมรส จำนวนบุตรกี่คน</label>
                <input type="text" class="form-control" id="entrepreneur_status"  name="entrepreneur_status" placeholder="<?=$info_applicant["entrepreneur_status"]?>">
                </div>
                  <div class="form-group">
                <label for="email">คุณจะบอกถึงความเป็นตัวตนของคุณอย่างไรบ้าง</label>
                <input type="text" class="form-control" id="entrepreneur_individuality"  name="entrepreneur_individuality" placeholder="<?=$info_applicant["entrepreneur_individuality"]?>">
                </div>
                  <div class="form-group">
                <label for="email">คุณคิดว่าคุณจะมีความรู้สึกอย่างไรในวันนำเสนอนักลงทุนในวันถ่ายทำจริง</label>
                <input type="text" class="form-control" id="entrepreneur_feeling"  name="entrepreneur_feeling" placeholder="<?=$info_applicant["entrepreneur_feeling"]?>">
                </div>
                    <div class="form-group">
                <label for="email">ข้อมูลอื่นๆ ที่ต้องการบอกเรา</label>
                <input type="text" class="form-control" id="entrepreneur_other"  name="entrepreneur_other" placeholder="<?=$info_applicant["entrepreneur_other"]?>">
                </div>
    </div>
</div>

</fieldset>
 <fieldset class="form-tab">
    <div class="card mb-3 border-primary">
        <h5 class="card-header bg-primary">
            เอกสารประกอบ
        </h5>
        <div class="card-body">
           <div class="list-group">
            <a href="file/<?=$en_id."/".$info_applicant["equipment_file"]?>" class="list-group-item list-group-item-action <?=($info_applicant["equipment_file"] != null) ? "" : "disabled"?>">อุปกรณ์ต่างๆ ที่ใช้ในการประกอบการนำเสนอ</a>
            <a href="file/<?=$en_id."/".$info_applicant["company_certificate"]?>" class="list-group-item list-group-item-action <?=($info_applicant["company_certificate"] != null) ? "" : "disabled"?>">หนังสือรับรองบริษัทฯ</a>
            <a href="file/<?=$en_id."/".$info_applicant["shareholders"]?>" class="list-group-item list-group-item-action <?=($info_applicant["shareholders"] != null) ? "" : "disabled"?>">บอจ.5</a>
            <a href="file/<?=$en_id."/".$info_applicant["financial_statements"]?>" class="list-group-item list-group-item-action <?=($info_applicant["financial_statements"] != null) ? "" : "disabled"?>">งบการเงิน</a>
            <a href="file/<?=$en_id."/".$info_applicant["entrepreneur_idcard"]?>" class="list-group-item list-group-item-action <?=($info_applicant["entrepreneur_idcard"] != null) ? "" : "disabled"?>">สำเนาบัตรประชาชน</a>
            <a href="file/<?=$en_id."/".$info_applicant["business_model"]?>" class="list-group-item list-group-item-action <?=($info_applicant["business_model"] != null) ? "" : "disabled"?>">Business Model</a>
            <a href="file/<?=$en_id."/".$info_applicant["business_plan"]?>" class="list-group-item list-group-item-action <?=($info_applicant["business_plan"] != null) ? "" : "disabled"?>">Business Plan</a>
            <a href="file/<?=$en_id."/".$info_applicant["pitch_deck"]?>" class="list-group-item list-group-item-action <?=($info_applicant["pitch_deck"] != null) ? "" : "disabled"?>" >Pitch Deck</a>
            </div>
            <button type="button"  class="btn btn-info" id="export_pdf" >Export pdf</button>
    </div>
</div>

</fieldset>
 <div class="col text-center mb-3">
<button type="button"  class="btn btn-success" id="approved" <?=(isset($_POST["status"])) ? "disabled" : ""?>>Approved</button>
<button type="button"  class="btn btn-warning" id="rejected" <?=(isset($_POST["status"])) ? "disabled" : ""?>>Resend</button>
</div>
</div>
                                            </form>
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
                window.open(data.pathfile, '_blank');
}
});
});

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
            placeholder : 'กรุณากรอกเหตุผล'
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
                'remark' : messageP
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
</script>
                              
                              