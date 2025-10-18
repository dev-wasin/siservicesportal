
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Application Form - Shark tank thailand</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content=<?=$_SESSION['token']?>>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
  <link rel="icon" href="https://www.sharktankthailand.com/wp-content/uploads/2020/11/cropped-2563-11-06-16_01_44-SharkTankThailand.Guideline.pdf-and-9-more-pages-Personal-Microsoft​-Edge-1-32x32.png" sizes="32x32" />
<link rel="icon" href="https://www.sharktankthailand.com/wp-content/uploads/2020/11/cropped-2563-11-06-16_01_44-SharkTankThailand.Guideline.pdf-and-9-more-pages-Personal-Microsoft​-Edge-1-192x192.png" sizes="192x192" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300&display=swap" rel="stylesheet">
  <style>
  .bg { 
  /* The image used */
  background-image: url("https://www.sharktankthailand.com/wp-content/uploads/2020/11/B-scaled.jpg");

  /* Full height */
  height: 100%; 

  /* Center and scale the image nicely */
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
}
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
font-family: 'Roboto', sans-serif;;
}
</style>
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg">

<div class="container">
  <h2 class="text-center text-white my-5">Application Form</h2>
  <form id="application" class="needs-validation" enctype="multipart/form-data"  autocomplete="off" >
     <fieldset class="form-tab">
    <div class="card mb-3">
        <div class="card-header">
            ข้อมูลธุรกิจ
        </div>
        <div class="card-body">
                <div class="form-group">
                <label for="email" class="required-field">ชื่อธุรกิจ/ผลิตภัณฑ์/บริการ</label>
                <input type="text" class="form-control" id="business_name"  name="business_name" required>
                 <div class="invalid-feedback">
                    Doesn't look good!
                </div>
                </div>
             <div class="form-row">
                <div class="col">
                    <label for="exampleFormControlSelect1" class="required-field">สถานะทางธุรกิจ</label>
                    <select class="form-control" id="business_status" name="business_status" required>
                        <option value="" selected="selected">---โปรดเลือก---</option>
                        <option value="Prototype - ยังอยู่ในรูปแบบจำลอง หรือ ทดลองทำ">1.Prototype - ยังอยู่ในรูปแบบจำลอง หรือ ทดลองทำ</option>
                        <option value="Start up - เพิ่งเริ่มต้นทำธุรกิจ">2.Start up - เพิ่งเริ่มต้นทำธุรกิจ</option>
                        <option value="SMEs - ดำเนินธุรกิจได้ระยะหนึ่งแล้ว">3.SMEs - ดำเนินธุรกิจได้ระยะหนึ่งแล้ว </option>
                        <option value="ธุรกิจทั่วไป / ธุรกิจขนาดใหญ่">4. ธุรกิจทั่วไป / ธุรกิจขนาดใหญ่ </option>
                        <option value="อื่นๆ">5. อื่นๆ</option>
                    </select>
                </div>
                  <div class="col">
                    <label for="exampleFormControlSelect1" class="required-field">ประเภทธุรกิจ</label>
                    <select class="form-control" id="business_type" name="business_type" required>
                        <option value="" selected="selected">---โปรดเลือก---</option>
                        <option value="อาหาร">1. อาหาร</option>
                        <option value="นวัตกรรม สิ่งประดิษฐ หรือ เทคโนโลยี">2. นวัตกรรม สิ่งประดิษฐ์ หรือ เทคโนโลยี</option>
                        <option value="แอปพลิเคชัน ที่คิดขึ้นมาใหม่">3. แอปพลิเคชัน ที่คิดขึ้นมาใหม่</option>
                        <option value="การเงิน">4. การเงิน</option>
                        <option value="การบริการ">5. การบริการ</option>
                        <option value="การเกษตร">6. การเกษตร</option>
                        <option value="สุขภาพและความงาม">7. สุขภาพและความงาม</option>
                        <option value="อื่นๆ">8.อื่นๆ</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="exampleFormControlTextarea1" class="required-field" >อธิบายแนวความคิด</label>
                <textarea class="form-control" id="business_concept" rows="3" name="business_concept" required></textarea>
            </div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="email" class="required-field">จำนวนเงินลงทุนที่ต้องการ</label>
                <input type="number" class="form-control" id="investment"  name="investment" placeholder="(ล้านบาท)" required>
                </div>
                 <div class="form-group col-md-6">
                <label for="email" class="required-field">% หุ้นที่เสนอให้ชาร์ค</label>
                <input type="number" class="form-control" id="share" name="share" placeholder="เปอเซนต์ (%)" required>
                </div>
            </div>
    </div>
</div>
 <div class="card mb-3">
        <div class="card-header">
            ข้อมูลส่วนตัว
        </div>
        <div class="card-body">
             <div class="form-row">
            <div class="form-group col-md-6">
                    <label for="email" class="required-field">ชื่อนามสกุล</label>
                    <input type="text" class="form-control" id="entrepreneur_name"  name="entrepreneur_name" required>
                </div>
            <div class="form-group col-md-6">
                    <label for="email" class="required-field">อีเมล</label>
                    <input type="email" class="form-control" id="entrepreneur_email"  name="entrepreneur_email" required>
                </div>
            </div>
                <div class="form-row">
                 <div class="form-group col-md-4">
                    <label for="email" class="required-field">อายุ</label>
                    <input type="number" class="form-control" id="entrepreneur_age"  name="entrepreneur_age" required>
                </div>
               <div class="form-group col-md-4">
                    <label for="email" class="required-field">เบอร์โทรศัพท์</label>
                    <input type="number" class="form-control" id="entrepreneur_tell" name="entrepreneur_tell" required>
                </div>
                 <div class="form-group col-md-4">
                    <label for="email">ไอดีไลน์</label>
                    <input type="text" class="form-control" id="entrepreneur_line"  name="entrepreneur_line">
                </div>
                </div>
            </div>
    </div>
 <div class="card mb-3">
        <div class="card-header">
            ข้อมูลทั่วไป
        </div>
        <div class="card-body">
             <div class="form-group">
                <label for="your_personality" class="required-field">ให้ใช้พื้นที่นี้ในการบอกลักษณะตัวตนของคุณที่อยากจะบอกให้กับทางรายการทราบ</label>
                <textarea class="form-control" id="your_personality" name="your_personality" rows="3" required></textarea>
            </div>
            </div>
    </div>
     <div class="card mb-3">
        <div class="card-header">
           ยอดขายและกำไรย้อนหลัง ภายในระยะเวลา 3 ปี
        </div>
        <div class="card-body">
            <div class="form-row">
            <div class="form-group col-md-3">
                        <label for="email">ยอดขายปี พ.ศ.</label>
                        <select class="form-control sale_year" name="sale_year_1"></select>
                </div>
                <div class="form-group col-md-3">
                        <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                        <input type="number" class="form-control" id="sale_1"  name="sale_1">
                </div>
                <div class="form-group col-md-3">
                        <label for="email">คิดเป็นกำไร (หน่วย : %)</label>
                        <input type="number" class="form-control" id="profit_1"  name="profit_1" placeholder="เปอเซนต์ (%)">
                </div>
                <div class="form-group col-md-3">
                        <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                        <input type="number" class="form-control" id="profit_sale_1"  name="profit_sale_1">
                </div>
            </div>
             <hr/>
             <div class="form-row">
           <div class="form-group col-md-3">
                    <label for="email">ยอดขายปี พ.ศ.</label>
                    <select class="form-control sale_year" name="sale_year_2"></select>
            </div>
             <div class="form-group col-md-3">
                    <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                    <input type="number" class="form-control" id="sale_2"  name="sale_2">
            </div>
             <div class="form-group col-md-3">
                    <label for="email">คิดเป็นกำไร (หน่วย : %)</label>
                    <input type="number" class="form-control" id="profit_2"  name="profit_2" placeholder="เปอเซนต์ (%)">
            </div>
             <div class="form-group col-md-3">
                    <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                    <input type="number" class="form-control" id="profit_sale_2"  name="profit_sale_2">
            </div>
            </div>
             <hr/>
             <div class="form-row">
           <div class="form-group col-md-3">
                    <label for="email">ยอดขายปี พ.ศ.</label>
                    <select class="form-control sale_year" name="sale_year_3"></select>
            </div>
            <div class="form-group col-md-3">
                    <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                    <input type="number" class="form-control" id="sale_3"  name="sale_3">
            </div>
           <div class="form-group col-md-3">
                    <label for="email">คิดเป็นกำไร (หน่วย : %)</label>
                    <input type="number" class="form-control" id="profit_3"  name="profit_3" placeholder="เปอเซนต์ (%)">
            </div>
             <div class="form-group col-md-3">
                    <label for="email">เป็นจำนวนเงิน (หน่วย : บาท)</label>
                    <input type="number" class="form-control" id="profit_sale_3"  name="profit_sale_3" >
            </div>
            </div>
    </div>
  
</div>
<div class="card mb-3">
        <div class="card-header">
          
        </div>
        <div class="card-body">
           <p> 1.	ข้าพเจ้าขอยืนยันการให้ข้อมูลในแบบฟอร์มนี้และแบบฟอร์มใบเตรียมความพร้อมก่อนถ่ายทำ และใบอื่นๆ กับทาง Shark Tank Thailand เป็นข้อมูลที่ถูกต้องและเป็นความจริง </br>
2.	ผู้สมัครจะไม่เผยแพร่ข้อมูลของ Shark Tank Thailand ต่อสาธารณชนก่อนที่ทางรายการจะออกอากาศ </br>
3.	ผู้สมัครจะเคารพสิทธิ์ในเรื่องทรัพย์สินทางปัญญา โดยไม่นำผลิตภัณฑ์หรือบริการของผู้ประกอบการอื่น รวมถึงผลิตภัณฑ์หรือเลียนแบบบริการของผู้สมัครรายอื่น หรือนำไปกระทำการใดๆ ที่ก่อให้เกิดความเสียหายต่อเจ้าของผลิตภัณฑ์หรือบริการนั้นๆ </br>
4.	ทาง Shark Tank Thailand ขอสงวนสิทธิ์ในการนำการถ่ายทำผลิตภัณฑ์หรือบริการของผู้สมัครไปโปรโมทได้หลังจากรายการออกอากาศแล้ว  </br>
5.	เมื่อได้ตกลงทำการนัดหมายวันถ่ายทำรายการ ผู้สมัครจะต้องมาตามเวลาที่แจ้งไว้ หากไม่มาตามวันเวลาที่นัดหมาย โดยไม่มีการแจ้งล่วงหน้า ให้ถือว่าการนัดหมายนั้นเป็นโมฆะ </br>
</p>

    </div>
  
</div>
</fieldset>
    <fieldset class="form-tab">
    <div class="card mb-3">
        <div class="card-header">
            ข้อมูลผลิตภัณฑ์ / บริการ / ธุรกิจของคุณ
        </div>
        <div class="card-body">
                <div class="form-group" >
                <label for="email" class="required-field">ชื่อธุรกิจ</label>
                <input type="text" class="form-control" id="business_name_2"  name="business_name_2" required>
                </div>
                 <div class="form-group">
                <label for="email" class="required-field">ผลิตภัณฑ์ / ไอเดีย ได้จดสิทธิบัตรหรือไม่</label>
                <input type="text" class="form-control" id="patent"  name="patent" required>
                </div>
                 <div class="form-group">
                <label for="email">ใครคือคู่แข่งของคุณ</label>
                <input type="text" class="form-control" id="business_competitor"  name="business_competitor">
                </div>
                 <div class="form-group">
                <label for="email">อะไรเป็นจุดขายของคุณ</label>
                <input type="text" class="form-control" id="selling_point"  name="selling_point">
                </div>
                 <div class="form-group">
                <label for="email">หากมีคู่แข่ง คุณคิดว่าคุณจะได้สัดส่วนทางการตลาดเป็นอย่างไร</label>
                <input type="text" class="form-control" id="market_share"  name="market_share">
                </div>
    </div>
</div>
<div class="card mb-3">
        <div class="card-header">
            ข้อมูลบริษัท
        </div>
        <div class="card-body">
                <div class="form-group">
                <label for="email" class="required-field">คุณได้จดทะเบียนบริษัทแล้วหรือไม่ ถ้ามีโปรดระบุ</label>
                <input type="text" class="form-control" id="company_registration"  name="company_registration" required>
                </div>
                 <div class="form-group">
                <label for="email" class="required-field">ที่ตั้งของบริษัท</label>
                <input type="text" class="form-control" id="company_location"  name="company_location">
                </div>
                 <div class="form-group">
                <label for="email" class="required-field">บริษัทนี้เป็นบริษัทแรกของคุณหรือไม่  กรุณาระบุหากมีบริษัทอื่นด้วย</label>
                <input type="text" class="form-control" id="company_other"  name="company_other">
                </div>
                 <div class="form-group">
                <label for="email" class="required-field">ชื่อเจ้าของและหุ้นส่วนบริษัท</label>
                <input type="text" class="form-control" id="owner_name"  name="owner_name" required>
                </div>
                 <div class="form-group">
                <label for="email">บริษัทคุณได้เข้าตลาดหลักทรัพย์แล้วหรือไม่ ถ้าใช่ ระบุระยะเวลาที่เข้าตลาดหลักทรัพย์</label>
                <input type="text" class="form-control" id="period_exchange"  name="period_exchange">
                </div>
    </div>
</div>
<div class="card mb-3">
        <div class="card-header">
           ข้อมูลด้านการขาย
        </div>
        <div class="card-body">
                <div class="form-group">
                <label for="email">สินค้าของคุณจำหน่ายไปแล้วกี่ยูนิต</label>
                <input type="text" class="form-control" id="distribution"  name="distribution">
                </div>
                 <div class="form-group">
                <label for="email">คุณมีฐานลูกค้าในมือแล้วหรือยัง ถ้ามี กลุ่มลูกค้าของคุณคือใคร</label>
                <input type="text" class="form-control" id="customer_base"  name="customer_base">
                </div>
                 <div class="form-group">
                <label for="email">คุณมีคู่ค้าการติดต่อทางธุรกิจหรือมีการเซนต์สัญญาทางธุรกิจแล้วหรือไม่</label>
                <input type="text" class="form-control" id="partner"  name="partner">
                </div>
                 <div class="form-group">
                <label for="email">คุณมีลูกค้าเป้าหมายที่ต้องการทำสัญญาทางธุรกิจกับคุณหรือไม่ ถ้ามี โปรดระบุ</label>
                <input type="text" class="form-control" id="goal_customer"  name="goal_customer">
                </div>
    </div>
</div>
<div class="card mb-3">
        <div class="card-header">
           ข้อมูลด้านการผลิต
        </div>
        <div class="card-body">
                <div class="form-group">
                <label for="email">ใครคือผู้ผลิตหลักของผลิตภัณฑ์ของคุณ</label>
                <input type="text" class="form-control" id="manufacturer_main"  name="manufacturer_main">
                </div>
                 <div class="form-group">
                <label for="email">คุณมีสัญญาการผลิตกับผู้ผลิตหลักแล้วหรือใหม่ คือใคร</label>
                <input type="text" class="form-control" id="manufacturer_new"  name="manufacturer_new">
                </div>
                 <div class="form-group">
                <label for="email">ระยะเวลาที่ใช้ในการผลิตสินค้า</label>
                <input type="text" class="form-control" id="production_time"  name="production_time">
                </div>
    </div>
</div>

<div class="card mb-3">
        <div class="card-header">
           ข้อมูลด้านการเงิน
        </div>
        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">ต้นทุนการผลิตสินค้าต่อชิ้น / บริการ</label>
                        <input type="text" class="form-control" id="cost_per_piece"  name="cost_per_piece">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">ราคาขายส่งต่อชิ้น / บริการ</label>
                        <input type="text" class="form-control" id="wholesale_per_piece"  name="wholesale_per_piece">
                    </div>
                </div>
                  <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">ราคาขายปลีกต่อชิ้น / บริการ</label>
                        <input type="text" class="form-control" id="retail_per_piece"  name="retail_per_piece">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">มูลค่าการขาย (Turnover) 3 ปีย้อนหลังจนถึงปัจจุบัน</label>
                        <input type="text" class="form-control" id="turnover"  name="turnover">
                    </div>
                </div>
                 <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">กำไรขั้นต้น (Gross Profit) 3 ปีย้อนหลังจนถึงปัจจุบัน</label>
                        <input type="text" class="form-control" id="gross_profit"  name="gross_profit">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">กำไรสุทธิ (Net Profit) 3 ปีย้อนหลังจนถึงปัจจุบัน</label>
                        <input type="text" class="form-control" id="net_profit"  name="net_profitg">
                    </div>
                </div>
                 <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">คุณเคยได้รับการร่วมทุนมาก่อนหรือไม่</label>
                        <input type="text" class="form-control" id="ever_joint_venture"  name="ever_joint_venture">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">เงินลงทุนส่วนตัว จนถึงปัจจุบัน</label>
                        <input type="text" class="form-control" id="personal_investment"  name="personal_investment">
                    </div>
                </div>
                 <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">บริษัทของคุณมีหนี้สินหรือไม่ (ถ้ามีโปรดระบุ)</label>
                        <input type="text" class="form-control" id="debt"  name="debt">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">คุณพยากรณ์ยอดขายในแต่ละปี (3 ปี) ข้างหน้าอย่างไร</label>
                        <input type="text" class="form-control" id="sales_forecast"  name="sales_forecast">
                    </div>
                </div>
                 <div class="form-row">
                <div class="form-group col-md-6">
                        <label for="email">คุณพยากรณ์กำไรสุทธิในแต่ละปี (3 ปี) ข้างหน้าอย่างไร</label>
                        <input type="text" class="form-control" id="profit_forecast"  name="profit_forecast">
                    </div>
                <div class="form-group col-md-6">
                        <label for="email">คุณคิดว่าคุณจะได้รับเงินทุนสนับสนุนจากชาร์ค หรือไม่อย่างไร</label>
                        <input type="text" class="form-control" id="funding_shark"  name="funding_shark">
                    </div>
                </div>
    </div>
</div>
<div class="card mb-3">
        <div class="card-header">
           ข้อมูลทั่วไป
        </div>
        <div class="card-body">
                <div class="form-group">
                <label for="email">กรุณาแจ้งอุปกรณ์ต่างๆ ที่ใช้ในการประกอบการนำเสนอให้ทีมงานทราบ และ List รายการที่คุณจะนำมาในวันนำเสนอธุรกิจ เพื่อเตรียมความพร้อมเรื่องสถานที่</label>
                <input type="text" class="form-control" id="equipment"  name="equipment">
                </div>
                 <div class="form-group">
                <label for="email">Upload File แจ้งอุปกรณ์ต่างๆ ที่ใช้ในการประกอบการนำเสนอ (ถ้ามี)</label>
                <div class="custom-file">
                    <input type="file" class="custom-file-input" id="customFile" name="equipment_file">
                    <label class="custom-file-label" for="customFile">กรุณาอัปโหลดไฟล์ไม่เกิน 5mb และเป็นไฟล์ชนิด (jpg,jpeg,pdf,zip)</label>
                </div>
                </div>
                 <div class="form-group">
                <label for="email">คุณมีผู้ร่วมทีมที่จะร่วมในการนำเสนอหรือไม่, ถ้ามีกรุณาแจ้งชื่อและข้อมูลในการติดต่อ</label>
                <input type="text" class="form-control" id="teammates"  name="teammates">
                </div>
    </div>
</div>

</fieldset>
  <fieldset class="form-tab">
    <div class="card mb-3">
        <div class="card-header">
           ข้อมูลประวัติส่วนตัว
        </div>
        <div class="card-body">
                <div class="form-group">
                <label for="email">ข้อมูลเกี่ยวกับตัวคุณ ประวัติ และความใฝ่ฝันของคุณ</label>
                <input type="text" class="form-control" id="entrepreneur_about"  name="entrepreneur_about">
                </div>
                 <div class="form-group">
                <label for="email">อาชีพ / งานปัจจุบันของคุณ</label>
                <input type="text" class="form-control" id="entrepreneur_job"  name="entrepreneur_job">
                </div>
                 <div class="form-group">
                <label for="email">อะไรเป็นแรงบันดาลใจให้คุณเริ่มต้นเป็นนักธุรกิจ / นักลงทุนหน้าใหม่</label>
                <input type="text" class="form-control" id="entrepreneur_inspiration"  name="entrepreneur_inspiration">
                </div>
                 <div class="form-group">
                <label for="email">ความปรารถนา ความชอบ งานอดิเรกของคุณ</label>
                <input type="text" class="form-control" id="entrepreneur_hobbies"  name="entrepreneur_hobbies">
                </div>
                 <div class="form-group">
                <label for="email">อะไรเป็นสิ่งกระตุ้นและขับเคลื่อนให้คุณใช้ชีวิตในแต่ละวัน</label>
                <input type="text" class="form-control" id="entrepreneur_impulse"  name="entrepreneur_impulse">
                </div>
                  <div class="form-group">
                <label for="email">ใครมีอิทธิพลในชีวิตคุณมากที่สุด ในด้านใด</label>
                <input type="text" class="form-control" id="entrepreneur_influence"  name="entrepreneur_influence">
                </div>
                  <div class="form-group">
                <label for="email">อะไรที่เป็นเรื่องยากและเป็นอุปสรรคสำหรับคุณที่คุณได้เผชิญมา ก่อนจะมาถึงจุดนี้ได้ และอะไรเป็นสาเหตุให้คุณก้าวเดินในธุรกิจต่อไปได้</label>
                <input type="text" class="form-control" id="entrepreneur_obstacle"  name="entrepreneur_obstacle">
                </div>
                  <div class="form-group">
                <label for="email">คุณมีความทรงจำที่ดีอะไรบ้างที่นำพาคุณให้ประสบความสำเร็จจนถึงจุดนี้ได้</label>
                <input type="text" class="form-control" id="entrepreneur_memory"  name="entrepreneur_memory">
                </div>
                  <div class="form-group">
                <label for="email">กรุณาบอกข้อมูลด้านครอบครัวของคุณ สถานภาพสมรส จำนวนบุตรกี่คน</label>
                <input type="text" class="form-control" id="entrepreneur_status"  name="entrepreneur_status">
                </div>
                  <div class="form-group">
                <label for="email">คุณจะบอกถึงความเป็นตัวตนของคุณอย่างไรบ้าง</label>
                <input type="text" class="form-control" id="entrepreneur_individuality"  name="entrepreneur_individuality">
                </div>
                  <div class="form-group">
                <label for="email">คุณคิดว่าคุณจะมีความรู้สึกอย่างไรในวันนำเสนอนักลงทุนในวันถ่ายทำจริง</label>
                <input type="text" class="form-control" id="entrepreneur_feeling"  name="entrepreneur_feeling">
                </div>
                    <div class="form-group">
                <label for="email">ข้อมูลอื่นๆ ที่ต้องการบอกเรา</label>
                <input type="text" class="form-control" id="entrepreneur_other"  name="entrepreneur_other">
                </div>
    </div>
</div>

</fieldset>
 <fieldset class="form-tab">
    <div class="card mb-3">
        <div class="card-header">
            เอกสารประกอบ
        </div>
        <div class="card-body">
                 <div class="form-group">
                <label for="email" >หนังสือรับรองบริษัทฯ</label>
                <div class="custom-file">
                    <input type="file" class="custom-file-input" id="customFile" name="company_certificate">
                    <label class="custom-file-label" for="customFile">กรุณาอัปโหลดไฟล์ไม่เกิน 5mb และเป็นไฟล์ชนิด (jpg,jpeg,pdf,zip)</label>
                </div>
                </div>
                <div class="form-group">
                <label for="email">บอจ.5</label>
                <div class="custom-file">
                    <input type="file" class="custom-file-input" id="customFile" name="shareholders">
                    <label class="custom-file-label" for="customFile">กรุณาอัปโหลดไฟล์ไม่เกิน 5mb และเป็นไฟล์ชนิด (jpg,jpeg,pdf,zip)</label>
                </div>
                </div>
                <div class="form-group">
                <label for="email">งบการเงิน</label>
                <div class="custom-file">
                    <input type="file" class="custom-file-input" id="customFile" name="financial_statements">
                    <label class="custom-file-label" for="customFile">กรุณาอัปโหลดไฟล์ไม่เกิน 5mb และเป็นไฟล์ชนิด (jpg,jpeg,pdf,zip)</label>
                </div>
                </div>
                <div class="form-group">
                <label for="email" >สำเนาบัตรประชาชน 
                <p style="color:red" class="required-field">(เฉพาะด้านหน้า และ
                ขีดคร่อม /พร้อมระบุ 
                “ใช้เพื่อสมัครเข้าร่วมรายการชาร์คแท็งค์ไทยแลนด์เท่านั้น”)</p>
                </label>
                <div class="custom-file">
                    <input type="file" class="custom-file-input" id="customFile" name="entrepreneur_idcard" required>
                    <label class="custom-file-label" for="customFile">กรุณาอัปโหลดไฟล์ไม่เกิน 5mb และเป็นไฟล์ชนิด (jpg,jpeg,pdf,zip)</label>
                </div>
                </div>
                <div class="form-group">
                <label for="email">Business Model</label>
                <div class="custom-file">
                    <input type="file" class="custom-file-input" id="customFile" name="business_model">
                    <label class="custom-file-label" for="customFile">กรุณาอัปโหลดไฟล์ไม่เกิน 5mb และเป็นไฟล์ชนิด (jpg,jpeg,pdf,zip)</label>
                </div>
                </div>
                <div class="form-group">
                <label for="email">Business Plan</label>
                <div class="custom-file">
                    <input type="file" class="custom-file-input" id="customFile" name="business_plan">
                    <label class="custom-file-label" for="customFile">กรุณาอัปโหลดไฟล์ไม่เกิน 5mb และเป็นไฟล์ชนิด (jpg,jpeg,pdf,zip)</label>
                </div>
                </div>
                <div class="form-group">
                <label for="email">Pitch Deck</label>
                <div class="custom-file">
                    <input type="file" class="custom-file-input" id="customFile" name="pitch_deck">
                    <label class="custom-file-label" for="customFile">กรุณาอัปโหลดไฟล์ไม่เกิน 5mb และเป็นไฟล์ชนิด (jpg,jpeg,pdf,zip)</label>
                </div>
                </div>
    </div>
</div>

</fieldset>
 <div class="col text-center mb-3">
<!-- <button class="btn btn-primary align-center" class="next" >Next</button> -->
<button type="button"  class="btn btn-secondary" id="previous" >Previous</button>
<button type="button"  class="btn btn-primary" id="next" >Next</button>
<p id="error"></p>
</div>
</form>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script> var ref_code = "<?=$ref_code?>"; </script>
 <script src="js/sharktank"></script>
 <script>
    var javascript_array = <?=($json_applicant != "" ? $json_applicant : "")?>;
    var i = 0;
    for (var key in javascript_array) {
    console.log(javascript_array[key]);
    
    console.log(Object.keys(javascript_array)[i]);
    $('#'+Object.keys(javascript_array)[i]).val(javascript_array[key]);
    i += 1;
}
    </script>
</body>
</html>
