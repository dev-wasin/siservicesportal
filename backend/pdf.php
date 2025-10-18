<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
?>

<?php 
$html ="
<style>
table {
  width: 100%;
}
@page {
     margin-top: 25px;
    }
</style>
<p style='margin:0in;font-size:15px;font-family:calibri,sans-serif;text-align:right;'>
<span style='width:147px;height:147px;'><img src='Picture1.jpg' alt='image' style='float: left; width: 116px; height: 116px;'></span>
    <br>
    <span style='width:147px;height:147px;'><img src='https://admin.sharktankthailand.com/sharktank_file/".$_POST["data"]["en_id"]."/".$_POST["data"]["entrepreneur_picture"]."' alt='image' style='margin-right:20px;  width: 94.488189px; height: 132.283465px;'></span>
    <br>
    <strong><span style='font-family:tahoma,sans-serif;color:#00B0F0;'><b>APPLICATION FORM</b> </span></strong><br>
<span style='font-size:21px;font-family: cordianew,sans-serif;'>ใบสมัครสำหรับผู้ประกอบการ</span></p>
<!-- <p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:cordia new,sans-serif;'><span style='font-family: sarabun,sans-serif;'>&nbsp;</span></p> -->


<table style='border-collapse:collapse;border:none;'>
    <tbody>
        <tr>
            <td colspan=4  style='width: 508pt;border: 1pt solid windowtext;background: rgb(0, 176, 240);padding: 6px 0;vertical-align: top;text-align:center;font-weight: bold;display: grid'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><strong><span style='font-size:19px;font-family:  cordianew,sans-serif;color:white;text-align:center;'>ข้อมูลธุรกิจ</span></strong></p>
            </td>
        </tr>
        <tr>
            <td style='width: 116.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ชื่อธุรกิจ/ผลิตภัณฑ์/บริการ</span></p>
            </td>
            <td colspan=1  style='width: 181.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["business_name"]."</span></p>
            </td>
             <td style='width: 116.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ประเภทการจดทะเบียนธุรกิจ</span></p>
            </td>
            <td colspan=1  style='width: 181.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["business_register"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 116.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>สถานะทางธุรกิจ</span></p>
            </td>
            <td style='width: 157.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["business_status"]."</span></p>
            </td>
            <td style='width: 72.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ประเภทธุรกิจ</span></p>
            </td>
            <td style='width: 141.75pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["business_type"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 116.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>อธิบายลักษณะธุรกิจของคุณใน 1 บรรทัด</span></p>
            </td>
            <td colspan=3  style='width: 391.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".mb_substr($_POST["data"]["business_concept"], 0, 180, 'UTF-8').'...'."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 116.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>จำนวนเงินลงทุนที่ต้องการ</span></p>
            </td>
            <td style='width: 137.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["investment"],2)."</span></p>
            </td>
            <td style='width: 92.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>%&nbsp;หุ้นที่เสนอให้ชาร์ค</span></p>
            </td>
            <td style='width: 161.75pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["share"]."%</span></p>
            </td>
        </tr>
    </tbody>
</table>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<table style='border-collapse:collapse;border:none;'>
    <tbody>
        <tr>
            <td colspan=4 style='width: 508pt;border: 1pt solid windowtext;background: rgb(0, 176, 240);padding: 6px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><strong><span style='font-size:19px;font-family:  cordianew,sans-serif;color:white;'>ข้อมูลส่วนตัว</span></strong></p>
            </td>
        </tr>
        <tr>
            <td style='width: 67.25pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ชื่อ-สกุล</span></p>
            </td>
           
            <td style='width: 186.75pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_name"]."</span></p>
            </td>

            <td style='width: 67.25pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ชื่อเล่น</span></p>
            </td>
            <td style='width: 186.75pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_nickname"]."</span></p>
            </td>
        </tr>
        <tr>

        <td style='width: 42.75pt;border-top: none;border-left: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>อายุ</span></p>
            </td>
            <td style='width: 211.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_age"]."</span></p>
            </td>
            <td style='width: 67.25pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>เบอร์โทรศัพท์</span></p>
            </td>
            <td style='width: 186.75pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_tell"]."</span></p>
            </td>
         
        </tr>
        <tr>

        <td style='width: 42.75pt;border-top: none;border-left:1pt solid windowtext;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>Email</span></p>
            </td>
            <td style='width: 211.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_email"]."</span></p>
            </td>

            <td style='width: 67.25pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>LINE ID</span></p>
            </td>
            <td style='width: 186.75pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.04in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_line"]."</span></p>
            </td>
          
           
        </tr>
    </tbody>
</table>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<table style='border-collapse:collapse;border:none;'>
    <tbody>
        <tr>
            <td style='width: 508pt;border: 1pt solid windowtext;background: rgb(0, 176, 240);padding: 6px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><strong><span style='font-size:19px;font-family:cordianew,sans-serif;color:white;'>ยอดขายและกำไรย้อนหลัง ภายในระยะเวลา 3 ปี</span></strong></p>
            </td>
        </tr>
        <tr>
            <td style='width: 508pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.02in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ยอดขายปี ค.ศ. ".$_POST["data"]["sale_year_1"]."</span><span style='font-size:17px;font-family:  cordianew,sans-serif;'>______ เป็นจำนวนเงิน&nbsp;".number_format($_POST["data"]["sale_1"],2)." บาท &nbsp; &nbsp; คิดเป็นกำไร&nbsp;".number_format($_POST["data"]["profit_1"],2)." % (เป็นจำนวนเงิน ".number_format($_POST["data"]["profit_sale_1"],2)." บาท)</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ยอดขายปี ค.ศ. ".$_POST["data"]["sale_year_2"]."</span><span style='font-size:17px;font-family:  cordianew,sans-serif;'>______ เป็นจำนวนเงิน&nbsp;".number_format($_POST["data"]["sale_2"],2)." บาท &nbsp; &nbsp; คิดเป็นกำไร&nbsp;".number_format($_POST["data"]["profit_2"],2)." % (เป็นจำนวนเงิน ".number_format($_POST["data"]["profit_sale_2"],2)." บาท)</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ยอดขายปี ค.ศ. ".$_POST["data"]["sale_year_3"]."</span><span style='font-size:17px;font-family:  cordianew,sans-serif;'>______ เป็นจำนวนเงิน&nbsp;".number_format($_POST["data"]["sale_3"],2)." บาท &nbsp; &nbsp; คิดเป็นกำไร&nbsp;".number_format($_POST["data"]["profit_3"],2)." % (เป็นจำนวนเงิน ".number_format($_POST["data"]["profit_sale_3"],2)." บาท)</span></p>
            </td>
        </tr>
    </tbody>
</table>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>


<table style='border-collapse:collapse;border:none;'>

    <tbody>
    <tr>
            <td colspan=5 style='width: 508pt;border: 1pt solid windowtext;background: rgb(0, 176, 240);padding: 6px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><strong><span style='font-size:19px;font-family:  cordianew,sans-serif;color:white;'>ช่องทางจัดจำหน่าย ปี ".$_POST["data"]["sale_year_1"]."</span></strong></p>
            </td>
        </tr>
        <tr>
            <td style='width: 93.35pt;border-top: 1pt solid windowtext;border-left: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;background: rgb(189, 214, 238);padding: 6px 0;vertical-align: top;text-align:center;s'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>ช่องทางจำหน่าย</span></p>
            </td>
            <td style='width: 78.9pt;border-top: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;border-left: none;background: rgb(189, 214, 238);padding: 6px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>ยอดขาย</span></p>
            </td>
            <td style='width: 109.6pt;border-top: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;border-left: none;background: rgb(189, 214, 238);padding: 6px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>เป็นกี่&nbsp;</span><span style='font-size:17px;font-family:cordianew,sans-serif;'>%&nbsp;</span><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>ของยอดขายรวม</span></p>
            </td>
            <td style='width: 83.95pt;border-top: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;border-left: none;background: rgb(189, 214, 238);padding: 6px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>กำไร</span></p>
            </td>
            <td style='width: 83.95pt;border-top: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;border-left: none;background: rgb(189, 214, 238);padding: 6px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>เป็นกี่&nbsp;</span><span style='font-size:17px;font-family:cordianew,sans-serif;'>%&nbsp;</span><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>ของกำไรรวม</span></p>
            </td>
        </tr>
        <tr>
         
            <td style='width: 93.35pt;border-top: none;border-left:  1pt solid;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["channel1_1"]."</span></p>
            </td>
            <td style='width: 78.9pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
            <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel1_sale_1"],2)."</span></p>
            </td>
            <td style='width: 109.6pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel1_saleP_1"],2)."%</span></p>
            </td>
            <td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel1_profit_1"],2)."</span></p>
            </td>
            <td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel1_profit_sale_1"],2)."%</span></p>
            </td>
        </tr>
        <tr>
         
        <td style='width: 93.35pt;border-top: none;border-left:  1pt solid;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
            <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["channel2_1"]."</span></p>
        </td>
        <td style='width: 78.9pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel2_sale_1"],2)."</span></p>
        </td>
        <td style='width: 109.6pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
            <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel2_saleP_1"],2)."%</span></p>
        </td>
        <td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
            <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel2_profit_1"],2)."</span></p>
        </td>
        <td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
            <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel2_profit_sale_1"],2)."%</span></p>
        </td>
    </tr>
    <tr>
         
    <td style='width: 93.35pt;border-top: none;border-left:  1pt solid;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["channel3_1"]."</span></p>
    </td>
    <td style='width: 78.9pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel3_sale_1"],2)."</span></p>
    </td>
    <td style='width: 109.6pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel3_saleP_1"],2)."%</span></p>
    </td>
    <td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel3_profit_1"],2)."</span></p>
    </td>
    <td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel3_profit_sale_1"],2)."%</span></p>
    </td>
</tr>
<tr>
         
<td style='width: 93.35pt;border-top: none;border-left:  1pt solid;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["channel4_1"]."</span></p>
</td>
<td style='width: 78.9pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel4_sale_1"],2)."</span></p>
</td>
<td style='width: 109.6pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel4_saleP_1"],2)."%</span></p>
</td>
<td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel4_profit_1"],2)."</span></p>
</td>
<td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel4_profit_sale_1"],2)."%</span></p>
</td>
</tr>
    </tbody>
</table>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<table style='border-collapse:collapse;border:none;'>

    <tbody>
    <tr>
            <td colspan=5 style='width: 508pt;border: 1pt solid windowtext;background: rgb(0, 176, 240);padding: 6px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><strong><span style='font-size:19px;font-family:  cordianew,sans-serif;color:white;'>ช่องทางจัดจำหน่าย ปี ".$_POST["data"]["sale_year_2"]."</span></strong></p>
            </td>
        </tr>
        <tr>
        <td style='width: 93.35pt;border-top: 1pt solid windowtext;border-left: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;background: rgb(189, 214, 238);padding: 6px 0;vertical-align: top;text-align:center;s'>
            <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>ช่องทางจำหน่าย</span></p>
        </td>
        <td style='width: 78.9pt;border-top: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;border-left: none;background: rgb(189, 214, 238);padding: 6px 0;vertical-align: top;text-align:center;'>
            <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>ยอดขาย</span></p>
        </td>
        <td style='width: 109.6pt;border-top: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;border-left: none;background: rgb(189, 214, 238);padding: 6px 0;vertical-align: top;text-align:center;'>
            <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>เป็นกี่&nbsp;</span><span style='font-size:17px;font-family:cordianew,sans-serif;'>%&nbsp;</span><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>ของยอดขายรวม</span></p>
        </td>
        <td style='width: 83.95pt;border-top: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;border-left: none;background: rgb(189, 214, 238);padding: 6px 0;vertical-align: top;text-align:center;'>
            <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>กำไร</span></p>
        </td>
        <td style='width: 83.95pt;border-top: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;border-left: none;background: rgb(189, 214, 238);padding: 6px 0;vertical-align: top;text-align:center;'>
            <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>เป็นกี่&nbsp;</span><span style='font-size:17px;font-family:cordianew,sans-serif;'>%&nbsp;</span><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>ของกำไรรวม</span></p>
        </td>
    </tr>
    <tr>
         
    <td style='width: 93.35pt;border-top: none;border-left:  1pt solid;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["channel1_2"]."</span></p>
    </td>
    <td style='width: 78.9pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel1_sale_2"],2)."</span></p>
    </td>
    <td style='width: 109.6pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel1_saleP_2"],2)."%</span></p>
    </td>
    <td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel1_profit_2"],2)."</span></p>
    </td>
    <td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel1_profit_sale_2"],2)."%</span></p>
    </td>
</tr>
<tr>
 
<td style='width: 93.35pt;border-top: none;border-left:  1pt solid;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["channel2_2"]."</span></p>
</td>
<td style='width: 78.9pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel2_sale_2"],2)."</span></p>
</td>
<td style='width: 109.6pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel2_saleP_2"],2)."%</span></p>
</td>
<td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel2_profit_2"],2)."</span></p>
</td>
<td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel2_profit_sale_2"],2)."%</span></p>
</td>
</tr>
<tr>
 
<td style='width: 93.35pt;border-top: none;border-left:  1pt solid;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["channel3_2"]."</span></p>
</td>
<td style='width: 78.9pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel3_sale_2"],2)."</span></p>
</td>
<td style='width: 109.6pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel3_saleP_2"],2)."%</span></p>
</td>
<td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel3_profit_2"],2)."</span></p>
</td>
<td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel3_profit_sale_2"],2)."%</span></p>
</td>
</tr>
<tr>
 
<td style='width: 93.35pt;border-top: none;border-left:  1pt solid;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["channel4_2"]."</span></p>
</td>
<td style='width: 78.9pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel4_sale_2"],2)."</span></p>
</td>
<td style='width: 109.6pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel4_saleP_2"],2)."%</span></p>
</td>
<td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel4_profit_2"],2)."</span></p>
</td>
<td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel4_profit_sale_2"],2)."%</span></p>
</td>
</tr>
    </tbody>
</table>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<table style='border-collapse:collapse;border:none;'>

    <tbody>
    <tr>
            <td colspan=5 style='width: 508pt;border: 1pt solid windowtext;background: rgb(0, 176, 240);padding: 6px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><strong><span style='font-size:19px;font-family:  cordianew,sans-serif;color:white;'>ช่องทางจัดจำหน่าย ปี ".$_POST["data"]["sale_year_3"]."</span></strong></p>
            </td>
        </tr>
        <tr>
            <td style='width: 93.35pt;border-top: 1pt solid windowtext;border-left: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;background: rgb(189, 214, 238);padding: 6px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>ช่องทางจำหน่าย</span></p>
               
            </td>
            <td style='width: 78.9pt;border-top: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;border-left: none;background: rgb(189, 214, 238);padding: 6px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>ยอดขาย</span></p>
            </td>
            <td style='width: 109.6pt;border-top: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;border-left: none;background: rgb(189, 214, 238);padding: 6px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>เป็นกี่&nbsp;</span><span style='font-size:17px;font-family:cordianew,sans-serif;'>%&nbsp;</span><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>ของยอดขายรวม</span></p>
            </td>
            <td style='width: 83.95pt;border-top: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;border-left: none;background: rgb(189, 214, 238);padding: 6px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>กำไร</span></p>
            </td>
            <td style='width: 83.95pt;border-top: 1pt solid windowtext;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-image: initial;border-left: none;background: rgb(189, 214, 238);padding: 6px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>เป็นกี่&nbsp;</span><span style='font-size:17px;font-family:cordianew,sans-serif;'>%&nbsp;</span><span style='font-size:19px;font-family:cordianew,sans-serif;color:black;'>ของกำไรรวม</span></p>
            </td>
        </tr>
        <tr>
         
    <td style='width: 93.35pt;border-top: none;border-left:  1pt solid;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["channel1_3"]."</span></p>
    </td>
    <td style='width: 78.9pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel1_sale_3"],2)."</span></p>
    </td>
    <td style='width: 109.6pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel1_saleP_3"],2)."%</span></p>
    </td>
    <td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel1_profit_3"],2)."</span></p>
    </td>
    <td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
        <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel1_profit_sale_3"],2)."%</span></p>
    </td>
</tr>
<tr>
 
<td style='width: 93.35pt;border-top: none;border-left:  1pt solid;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["channel2_3"]."</span></p>
</td>
<td style='width: 78.9pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel2_sale_3"],2)."</span></p>
</td>
<td style='width: 109.6pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel2_saleP_3"],2)."%</span></p>
</td>
<td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel2_profit_3"],2)."</span></p>
</td>
<td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
    <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel2_profit_sale_3"],2)."%</span></p>
</td>
</tr>
<tr>
 
<td style='width: 93.35pt;border-top: none;border-left:  1pt solid;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["channel3_3"]."</span></p>
</td>
<td style='width: 78.9pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel3_sale_3"],2)."</span></p>
</td>
<td style='width: 109.6pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel3_saleP_3"],2)."%</span></p>
</td>
<td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel3_profit_3"],2)."</span></p>
</td>
<td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel3_profit_sale_3"],2)."%</span></p>
</td>
</tr>
<tr>
 
<td style='width: 93.35pt;border-top: none;border-left:  1pt solid;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["channel4_3"]."</span></p>
</td>
<td style='width: 78.9pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel4_sale_3"],2)."</span></p>
</td>
<td style='width: 109.6pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel4_saleP_3"],2)."%</span></p>
</td>
<td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel4_profit_3"],2)."</span></p>
</td>
<td style='width: 83.95pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0in 5.4pt;height: 19.35pt;vertical-align: top;'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".number_format($_POST["data"]["channel4_profit_sale_3"],2)."%</span></p>
</td>
</tr>
    </tbody>
</table>

<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<table style='border-collapse:collapse;border:none;'>
    <tbody>
        <tr>
            <td colspan=4 style='width: 508pt;border: 1pt solid windowtext;background: rgb(0, 176, 240);padding: 6px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><strong><span style='font-size:19px;font-family:  cordianew,sans-serif;color:white;'>ข้อมูลทั่วไป</span></strong></p>
            </td>
        </tr>
        <tr>
            <td style='width: 130.25pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.15in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ให้ใช้พื้นที่นี้ในการบอกลักษณะตัวตนของคุณ <br>ที่อยากจะบอกให้กับทางรายการทราบ</span></p>
            </td>
            <td style='width: 377.75pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.15in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:17px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".mb_substr($_POST["data"]["your_personality"], 0, 180, 'UTF-8').'...(180 ตัวอักษร)'."</span></p>
            </td>
        </tr>
    </tbody>
</table> 
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<ol style='list-style-type: none;margin-left:12.5px;'>
    <li><span style='line-height:107%;font-family:cordianew,sans-serif;font-family:cordianew,sans-serif;font-size:16px;'>1. ข้าพเจ้าขอยืนยันการให้ข้อมูลในแบบฟอร์มนี้และแบบฟอร์มใบเตรียมความพร้อมก่อนถ่ายทำ และใบอื่นๆ กับทาง&nbsp;</span><span style='line-height:107%;font-family:cordianew,sans-serif;'>Shark Tank Thailand เป็นข้อมูลที่ถูกต้องและเป็นความจริง</span></li>
    <li><span style='line-height:107%;font-family:cordianew,sans-serif;font-family:cordianew,sans-serif;font-size:16px;'>2. ผู้สมัครจะไม่เผยแพร่ข้อมูลของ&nbsp;</span><span style='line-height:107%;font-family:cordianew,sans-serif;font-family:cordianew,sans-serif;font-size:13.0pt;'>Shark Tank Thailand ต่อสาธารณชนก่อนที่ทางรายการจะออกอากาศ</span></li>
    <li><span style='line-height:107%;font-family:cordianew,sans-serif;font-family:cordianew,sans-serif;font-size:16px;'>3. ผู้สมัครจะเคารพสิทธิ์ในเรื่องทรัพย์สินทางปัญญา โดยไม่นำผลิตภัณฑ์หรือบริการของผู้ประกอบการอื่น รวมถึงผลิตภัณฑ์หรือเลียนแบบบริการของผู้สมัครรายอื่น หรือนำไปกระทำการใดๆ ที่ก่อให้เกิดความเสียหายต่อเจ้าของผลิตภัณฑ์หรือบริการนั้นๆ</span></li>
    <li><span style='line-height:107%;font-family:cordianew,sans-serif;font-family:cordianew,sans-serif;font-size:16px;'>4. ทาง&nbsp;</span><span style='line-height:107%;font-family:cordianew,sans-serif;font-family:cordianew,sans-serif;font-size:13.0pt;'>Shark Tank Thailand ขอสงวนสิทธิ์ในการนำการถ่ายทำผลิตภัณฑ์หรือบริการของผู้สมัครไปโปรโมทได้หลังจากรายการออกอากาศแล้ว</span></li>
    <li><span style='line-height:107%;font-family:cordianew,sans-serif;font-family:cordianew,sans-serif;font-size:16px;'>5. เมื่อได้ตกลงทำการนัดหมายวันถ่ายทำรายการ ผู้สมัครจะต้องมาตามเวลาที่แจ้งไว้ หากไม่มาตามวันเวลาที่นัดหมาย โดยไม่มีการแจ้งล่วงหน้า ให้ถือว่าการนัดหมายนั้นเป็นโมฆะ</span></li>
</ol>
<!-- <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;line-height:107%;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'>&nbsp;</p> -->
<div style='text-align:right'>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;text-align:right;'><span style='font-size:17px;line-height:107%;font-family:cordianew,sans-serif;text-align:right;'>ลงชื่อ&nbsp;</span><span style='font-size:17px;line-height:107%;font-family:cordianew,sans-serif;'>______________________________________</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;text-align:right;'><span style='font-size:17px;line-height:107%;font-family:cordianew,sans-serif;text-align:right;'>&nbsp; &nbsp; &nbsp; &nbsp; ( &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;)</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;text-align:right;'><span style='font-size:17px;line-height:107%;font-family:cordianew,sans-serif;'>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; วันที่&nbsp;______/_______/________</span> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; </p>
</div>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='font-size:15px;font-family:cordianew,sans-serif;text-indent:.5in;'>กรุณากรอกข้อมูลในแบบฟอร์มนี้ข้อมูลนี้เป็นแบบถาม-ตอบที่คุณต้องเตรียมความพร้อมไว้สำหรับใช้เป็นข้อมูลเพื่อประกอบการพิจารณาคัดเลือก และเพื่อเป็นแนวทางการตอบคำถามของชาร์คแต่ละท่านที่อาจจะถามเพื่อการตัดสินใจในการร่วมทุนกับคุณ</p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><strong><span style='font-size:17px;line-height:107%;font-family:cordianew,sans-serif;'>**ข้อมูลนี้จะไม่ถูกนำส่งให้กับชาร์ค</span></strong><span style='font-size:17px;line-height:107%;font-family:cordianew,sans-serif;'>&nbsp;จะเป็นเพียงแนวทางเพื่อเป็นประโยชน์สำหรับคุณเพื่อเตรียมความพร้อมต่อการนำเสนอธุรกิจของคุณเท่านั้น</span></p>
<br>
<table style='border-collapse:collapse;border:none;'>
    <tbody>
        <tr>
            <td colspan=2 style='width: 508pt;border: 1pt solid windowtext;background: rgb(0, 176, 240);padding: 8px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><strong><span style='font-size:19px;font-family:  cordianew,sans-serif;color:white;'>ข้อมูลผลิตภัณฑ์ / บริการ / ธุรกิจของคุณ</span></strong></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ชื่อธุรกิจ</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["business_name"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ผลิตภัณฑ์ / ไอเดีย <br>ได้จดสิทธิบัตรหรือไม่</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["patent"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ใครคือคู่แข่งของคุณ</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["business_competitor"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>อะไรเป็นจุดขาย หรือข้อได้เปรียบของคุณ</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["selling_point"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>หากมีคู่แข่ง คุณคิดว่าคุณจะได้สัดส่วน<br>ทางการตลาดเป็นอย่างไร</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["market_share"]."</span></p>
            </td>
        </tr>
    </tbody>
</table>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;line-height:107%;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<table style='border-collapse:collapse;border:none;'>
    <tbody>
        <tr>
            <td colspan=2  style='width: 508pt;border: 1pt solid windowtext;background: rgb(0, 176, 240);padding: 8px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><strong><span style='font-size:19px;font-family:  cordianew,sans-serif;color:white;'>ข้อมูลบริษัท</span></strong></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>คุณได้จดทะเบียนบริษัทแล้วหรือไม่ ถ้ามีโปรดระบุ</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.12in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["company_registration"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ที่ตั้งของบริษัท</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.12in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["company_location"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>บริษัทนี้เป็นบริษัทแรกของคุณหรือไม่ &nbsp;กรุณาระบุหากมีบริษัทอื่นด้วย</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.12in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["company_other"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ชื่อเจ้าของและหุ้นส่วนบริษัท</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.12in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["owner_name"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>บริษัทคุณได้เข้าตลาดหลักทรัพย์แล้วหรือไม่ ถ้าใช่ ระบุระยะเวลาที่เข้าตลาดหลักทรัพย์</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.12in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["market_share"]."</span></p>
            </td>
        </tr>
         <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ธุรกิจ หรือบริษัท มีทีมงานกี่คน</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.12in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["company_teams"]."</span></p>
            </td>
        </tr>
         <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ธุรกิจ หรือบริษัท เปิดดำเนินการมีแล้วกี่ปี</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.12in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["company_year"]."</span></p>
            </td>
        </tr>
         <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>คุณมีบริษัทต้นแบบ หรือบริษัทในฝันที่อยากเติบโตเหมือนหรือไม่ (ถ้ามีโปรดระบุ)</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.12in 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["company_modal"]."</span></p>
            </td>
        </tr>
    </tbody>
</table>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;line-height:107%;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<table style='border-collapse:collapse;border:none;'>
    <tbody>
        <tr>
            <td colspan=2  style='width: 508pt;border: 1pt solid windowtext;background: rgb(0, 176, 240);padding: 8px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><strong><span style='font-size:19px;font-family:  cordianew,sans-serif;color:white;'>ข้อมูลด้านการขาย</span></strong></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>สินค้าของคุณจำหน่ายไปแล้วกี่ยูนิต</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["distribution"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>คุณมีฐานลูกค้าในมือแล้วหรือยัง <br>ถ้ามี กลุ่มลูกค้าของคุณคือใคร</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["customer_base"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>คุณมีคู่ค้าการติดต่อทางธุรกิจหรือมี<br>การเซนต์สัญญาทางธุรกิจแล้ว<br>หรือไม่</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["partner"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>คุณมีลูกค้าเป้าหมายที่ต้องการทำ<br>สัญญาทางธุรกิจกับคุณหรือไม่ <br>ถ้ามี โปรดระบุ</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["goal_customer"]."</span></p>
            </td>
        </tr>
    </tbody>
</table>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;line-height:107%;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;line-height:107%;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<table style='border-collapse:collapse;border:none;'>
    <tbody>
        <tr>
            <td colspan=2  style='width: 508pt;border: 1pt solid windowtext;background: rgb(0, 176, 240);padding: 8px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><strong><span style='font-size:19px;font-family:  cordianew,sans-serif;color:white;'>ข้อมูลด้านการผลิต</span></strong></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ใครคือผู้ผลิตหลักของผลิตภัณฑ์<br>ของคุณ</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["manufacturer_main"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>คุณมีสัญญาการผลิตกับผู้ผลิตหลัก<br>แล้วหรือใหม่ คือใคร</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["manufacturer_new"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 134.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ระยะเวลาที่ใช้ในการผลิตสินค้า</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
            </td>
            <td style='width: 373.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["production_time"]."</span></p>
            </td>
        </tr>
    </tbody>
</table>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;line-height:107%;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<table style='border-collapse:collapse;border:none;'>
    <tbody>
        <tr>
            <td colspan=4 style='width: 508pt;border: 1pt solid windowtext;background: rgb(0, 176, 240);padding: 8px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><strong><span style='font-size:19px;font-family:  cordianew,sans-serif;color:white;'>ข้อมูลด้านการเงิน</span></strong></p>
            </td>
        </tr>
        <tr>
            <td style='width: 107.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ต้นทุนการผลิตสินค้าต่อชิ้น <br>/ บริการ</span></p>
            </td>
            <td style='width: 153pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["cost_per_piece"]."</span></p>
            </td>
            <td style='width: 105.45pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ราคาขายส่งต่อชิ้น / บริการ</span></p>
            </td>
            <td style='width: 141.8pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["wholesale_per_piece"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 107.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ราคาขายปลีกต่อชิ้น /<br> บริการ</span></p>
            </td>
            <td style='width: 153pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["retail_per_piece"]."</span></p>
            </td>
            <td style='width: 105.45pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>มูลค่าการขาย&nbsp;</span><span style='font-size:17px;font-family:  cordianew,sans-serif;'>(Turnover) 3&nbsp;ปีย้อนหลังจนถึงปัจจุบัน</span></p>
            </td>
            <td style='width: 141.8pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["turnover"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 107.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>กำไรขั้นต้น (</span><span style='font-size:17px;font-family:  cordianew,sans-serif;'>Gross Profit) <br>3 ปีย้อนหลังจนถึงปัจจุบัน</span></p>
            </td>
            <td style='width: 153pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["gross_profit"]."</span></p>
            </td>
            <td style='width: 105.45pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>กำไรสุทธิ (</span><span style='font-size:17px;font-family:cordianew,sans-serif;'>Net Profit) 3<br> ปีย้อนหลังจนถึงปัจจุบัน</span></p>
            </td>
            <td style='width: 141.8pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["net_profitg"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 107.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>คุณเคยได้รับการร่วมทุนมา<br>ก่อนหรือไม่</span></p>
            </td>
            <td style='width: 153pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["ever_joint_venture"]."</span></p>
            </td>
            <td style='width: 105.45pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>เงินลงทุนส่วนตัว จนถึง<br>ปัจจุบัน</span></p>
            </td>
            <td style='width: 141.8pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["personal_investment"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 107.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>บริษัทของคุณมีหนี้สินหรือไม่<br> (ถ้ามีโปรดระบุ)</span></p>
            </td>
            <td style='width: 153pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["debt"]."</span></p>
            </td>
            <td style='width: 105.45pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>คุณพยากรณ์ยอดขายใน<br>แต่ละปี (3 ปี) ข้างหน้า<br>อย่างไร</span></p>
            </td>
            <td style='width: 141.8pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["sales_forecast"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 107.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>คุณพยากรณ์กำไรสุทธิใน<br>แต่ละปี (3 ปี) ข้างหน้า<br>อย่างไร</span></p>
            </td>
            <td style='width: 153pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["profit_forecast"]."</span></p>
            </td>
            <td style='width: 105.45pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>เงินลงทุนที่ต้องการใช้เพื่อทำอะไร</span></p>
            </td>
            <td style='width: 141.8pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>".$_POST["data"]["funding_shark"]."</span></p>
            </td>
        </tr>
    </tbody>
</table>
<p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;line-height:107%;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<table style='border-collapse:collapse;border:none;'>
    <tbody>
        <tr>
            <td colspan=2  style='width: 508pt;border: 1pt solid windowtext;background: rgb(0, 176, 240);padding: 8px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><strong><span style='font-size:19px;font-family:  cordianew,sans-serif;color:white;'>ข้อมูลทั่วไป</span></strong></p>
            </td>
        </tr>
        <tr>
            <td style='width: 161.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>คุณมีผู้ร่วมทีมที่จะร่วมในการนำเสนอ<br>หรือไม่, ถ้ามีกรุณาแจ้งชื่อและข้อมูลในการ<br>ติดต่อ</span></p>
            </td>
            <td style='width: 346.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["teammates"]."</span></p>
            </td>
        </tr>
    </tbody>
</table>
 <p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
 <p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
 <p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
 <p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
 <p style='margin-top:0in;margin-right:0in;margin-bottom:4.0pt;margin-left:0in;line-height:107%;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>&nbsp;</span></p>
<table style='border-collapse:collapse;border:none;'>
    <tbody>
        <tr>
            <td colspan=2  style='width: 508pt;border: 1pt solid windowtext;background: rgb(0, 176, 240);padding: 8px 0;vertical-align: top;text-align:center;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;text-align:center;'><strong><span style='font-size:19px;font-family:  cordianew,sans-serif;color:white;'>ข้อมูลประวัติส่วนตัว</span></strong></p>
            </td>
        </tr>
        <tr>
            <td style='width: 143.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ข้อมูลเกี่ยวกับตัวคุณ ประวัติ <br>และความใฝ่ฝันของคุณ</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
            </td>
            <td style='width: 364.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_about"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 143.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>อาชีพ / งานปัจจุบันของคุณ</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
            </td>
            <td style='width: 364.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_job"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 143.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>อะไรเป็นแรงบันดาลใจให้คุณเริ่มต้น<br>เป็นนักธุรกิจ / นักลงทุนหน้าใหม่</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
            </td>
            <td style='width: 364.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_inspiration"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 143.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ความปรารถนา ความชอบ งานอดิเรก<br>ของคุณ</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
            </td>
            <td style='width: 364.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_hobbies"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 143.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>อะไรเป็นสิ่งกระตุ้นและขับเคลื่อนให้คุณ<br>ใช้ชีวิตในแต่ละวัน</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
            </td>
            <td style='width: 364.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_impulse"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 143.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ใครมีอิทธิพลในชีวิตคุณมากที่สุด ใน<br>ด้านใด</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
            </td>
            <td style='width: 364.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_influence"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 143.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>อะไรที่เป็นเรื่องยากและเป็นอุปสรรค<br>สำหรับคุณที่คุณได้เผชิญมา ก่อนจ<br>ะมาถึงจุดนี้ได้ และอะไรเป็นสาเหตุให้<br>คุณก้าวเดินในธุรกิจต่อไปได้</span></p>
            </td>
            <td style='width: 364.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_obstacle"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 143.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>คุณมีความทรงจำที่ดีอะไรบ้างที่นำพา<br>คุณให้ประสบความสำเร็จจนถึงจุดนี้<br>ได้</span></p>
            </td>
            <td style='width: 364.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_memory"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 143.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>กรุณาบอกข้อมูลด้านครอบครัวของ<br>คุณ สถานภาพสมรส จำนวนบุตรกี่คน</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
            </td>
            <td style='width: 364.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_status"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 143.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>คุณจะบอกถึงความเป็นตัวตนของคุณ<br>อย่างไรบ้าง</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
            </td>
            <td style='width: 364.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_individuality"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 143.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>คุณคิดว่าคุณจะมีความรู้สึกอย่างไรใน<br>วันนำเสนอนักลงทุนในวันถ่ายทำจริง</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
            </td>
            <td style='width: 364.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_feeling"]."</span></p>
            </td>
        </tr>
        <tr>
            <td style='width: 143.75pt;border-right: 1pt solid windowtext;border-bottom: 1pt solid windowtext;border-left: 1pt solid windowtext;border-image: initial;border-top: none;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>ข้อมูลอื่นๆ ที่ต้องการบอกเรา</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-size:17px;font-family:cordianew,sans-serif;'>&nbsp;</span></p>
            </td>
            <td style='width: 364.25pt;border-top: none;border-left: none;border-bottom: 1pt solid windowtext;border-right: 1pt solid windowtext;padding: 0.1in 5.4pt 0 5.4pt;vertical-align: top;'>
                <p style='margin-top:0in;margin-right:0in;margin-bottom:0in;margin-left:0in;line-height:normal;font-size:15px;font-family:calibri,sans-serif;'><span style='font-family:cordianew,sans-serif;'>".$_POST["data"]["entrepreneur_other"]."</span></p>
            </td>
        </tr>
    </tbody>
</table>";


// $mpdf->SetDisplayMode('fullpage');

// $mpdf->list_indent_first_level = 0; // 1 or 0 - whether to indent the first level of a list
$filename = $_POST["data"]["en_id"].'-info_audition.pdf';
$pathfile = "sharktank_document/".date("Y-m-d");
   if (!file_exists($pathfile)) {
		mkdir($pathfile, 0755, true);
	}
   
$dir_file = $pathfile.'/'.$filename;
$mpdf->WriteHTML($html);
$mpdf->Output($dir_file);
ob_end_flush();

?>
