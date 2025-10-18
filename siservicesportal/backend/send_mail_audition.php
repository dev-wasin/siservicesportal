<?php

$logoimg = "https://media.jobthai.com/v1/images/logo-pic-map/126113_logo_20201104141642.png";

 $body = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Untitled Document</title>
	
		</head>
        <style>
        .style1 {color: #FFF;}
		</style>
		<style type="text/css">

		body {
		margin:0;
		padding:0;
		background:#fff;
		font-family:tahoma, Arial, Helvetica, sans-serif;
		font-size:12px;
		color: #000000;
		text-align: center;
		}
		.style7 {color: #333333}
		.style10 {font-weight: bold}
		.style13 {color: #000000}
		.tahoma_black_bold tr td table {
		text-align: center;
		}
		</style>
<body>
 เรียน ท่านผู้ประกอบการทุกท่าน <br><br>

ทางรายการ Shark Tank Thailand  บริหารงานโดยบริษัท มีเดีย แท็งค์ จำกัด (สำนักงานใหญ่) ขอขอบคุณผู้ประกอบการทุกท่าน ที่ให้ความสนใจ เข้าร่วมรายการ Shark Tank Thailand Seasons 3 <br>

รายการ Shark Tank Thailand เป็นรูปแบบรายการที่มีการนำผู้ประกอบการและนักธุรกิจหลากหลายมาเจอกับนักลงทุน โดยเรียกนักลงทุนในรายการฯว่า Shark  และผู้ประกอบการมีเวลาที่จะนำเสนอธุรกิจในรายการฯ เพื่อหาเงินลงทุนจากเหล่านักลงทุนนำไปต่อยอดธุรกิจ ขยายตลาด และขยายโอกาสสร้างการเติบโตในธุรกิจ โดยผู้ประกอบการจะยื่นข้อเสนอขอเงินลงทุน  เพื่อแลกกับ %ส่วนแบ่งให้แก่กลุ่มนักลงทุนพันล้านที่ประสบความสำเร็จในการเริ่มต้นธุรกิจและขยายธุรกิจมาแล้ว
<br><br>
นอกจากนี้เมื่อคุณได้เข้ามาเป็นส่วนหนึ่งของชาร์กแท็งค์ ธุรกิจของคุณจะเป็นที่รู้จัก และมีโอกาสที่สามารถสร้างยอดขายที่เติบโตได้
<br>
 <br><br>

<b>ถ้าคุณกำลังมองหาโอกาสทางธุรกิจ เพียงข้อมูลในลิงก์พร้อมแนบไฟล์ข้อมูลธุรกิจของท่าน link : https://siservicesportal.slimupcenter.co.th/audition</b><br>

ทั้งนี้ ทางรายการฯขอความร่วมมือท่านผู้ประกอบการทุกท่านกรอกรายละเอียดลิงก์รับสมัครให้ถูกต้อง และแนบเอกสารประกอบให้เรียบร้อย <br>

เพื่อการเข้าร่วมการคัดเลือกมาเป็นส่วนหนึ่งในสุดยอดผู้ประกอบการชั้นนำ  และเปิดโอกาสในการต่อยอดทางธุรกิจ ในรายการ Shark Tank Thailand <br><br> <br><br>


</body>
</html>';
		

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    $subject="test";
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                     
    $mail->isSMTP();  
    $mail->CharSet = "utf-8";                                           
    $mail->Host       = 'smtp.gmail.com';                   
    $mail->SMTPAuth   = true;                                   
    $mail->Username   = 'sharktankthailand@gmail.com';             
    $mail->Password   = 'sirfxmbxmxugbroc';                              
    $mail->SMTPSecure = 'tls';
	$mail->SMTPAutoTLS = true;                  
    $mail->Port       = 587;                                    

    $mail->setFrom('sharktankthailand@gmail.com', 'Team-SharkTank');
    $mail->addAddress('wasin.se.mi10@gmail.com', 'recipient'); 

    $mail->isHTML(true);                                  
    $mail->Subject  =  $subject;        
	$mail->Body = $body;

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
