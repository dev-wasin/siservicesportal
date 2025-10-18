<?php
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;
	use PHPMailer\PHPMailer\SMTP;
	require 'library/PHPMailer/src/Exception.php';
	require 'library/PHPMailer/src/PHPMailer.php';
	require 'library/PHPMailer/src/SMTP.php';

$logoimg = "https://slimupcenter.co.th/wp-content/uploads/2020/06/logo-1.png";
if(md5(strtoupper($_POST['txtcode']))!= $_SESSION['__img_code__'])
{
	echo 1;		
}
else
{
	$db->insert_complain($_POST);
	if($_POST['txtmessage']!=''){ $message = $_POST['txtmessage']; }else{ $message = '-';}
	if($_POST['txtemail']!=''){ $email = $_POST['txtemail']; }else{ $email = '-';}
	if($_POST['txtname']!=''){ $name = $_POST['txtname']; }else{ $name = '-';}
	if($_POST['txttel']!=''){ $tel = $_POST['txttel']; }else{ $tel = '-';}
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
<body><table width="80%" height="406" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
	<td height="6" valign="top" bgcolor="#2d92f7"></td>
  </tr>
  <tr>
	<td height="370" valign="top" bgcolor="#2d92f7"><table width="99%" height="370"  border="0" align="center" cellpadding="3" cellspacing="0" bgcolor="#FFFFFF" class="tahoma_black_bold">
		<tr>
		<td width="9" height="112" align="left" valign="top" bgcolor="#FFFFFF" >&nbsp;</td>
		<td width="943" colspan="3" align="left" valign="top" bgcolor="#FFFFFF" ><table width="100%" border="0" cellspacing="0" cellpadding="0">
		<tr>
		<td>&nbsp;</td>
		</tr>
		<tr>
		<td width="93%" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
		  <tr>
		    <td width="50px" rowspan="5" align="center"><img src="'.$logoimg.'" /></td>
		    <td width="2%" align="left">&nbsp;</td>
		    <td width="84%" height="20" align="left"><strong>บริษัท ซาวน่า อิตาเลีย (ประเทศไทย) จำกัด</strong></td>
		    </tr>
		  <tr>
		    <td width="2%" align="left">&nbsp;</td>
		    <td width="84%" height="20" align="left">87 อาคารเอ็มไทย ออลซีซั่นเพรส ชั้น 10 ห้อง 5 ถนนวิทยุ แขวงลุมพินี เขตปทุมวัน กรุงเทพมหานคร</td>
		    </tr>
		  <tr>
		    <td width="2%" align="left">&nbsp;</td>
		    <td width="84%" height="20" align="left">โทร. : 02-696-2240</td>
		    </tr>
		  <tr>
		    <td width="2%" align="left">&nbsp;</td>
		    <td width="84%" height="20" align="left">แฟกซ์</td>
		    </tr>
		  </table></td>
		</tr>
		</table></td>
		</tr>
		<tr>
		  <td height="25" colspan="4" align="center" valign="middle" bgcolor="#2d92f7"  class="style1"><b>อีเมล์แจ้งการร้องเรียนจากหน้าเว็บไซต์บริษัท ซาวน่า อิตาเลีย (ประเทศไทย) จำกัด</b></td>
	    </tr>
		<tr>
		  <td align="left" valign="top" >&nbsp;</td>
		  <td colspan="3" align="left" valign="top" ><table border="0" align="left" cellpadding="0" cellspacing="0" width="100%">
		    <tr>
		      <td height="20" colspan="2" align="left" class="fieldform">&nbsp;</td>
		      </tr>
		    <tr>
		      <td height="20" colspan="2" align="left"><table width="100%" border="0" cellpadding="0" cellspacing="0">
		        <tr>
		          <td colspan="3" align="left" valign="top"><strong>ข้อมูลผู้ร้องเรียน</strong></td>
		          </tr>
		        <tr>
		          <td align="left" valign="top">&nbsp;</td>
		          <td align="center" valign="top">&nbsp;</td>
		          <td align="left" valign="top">&nbsp;</td>
		          </tr>
		        <tr>
		          <td align="left" valign="top">บุคคล / หน่วยงาน ระบบหรือกระบวนการ</td>
		          <td align="center" valign="top">:</td>
		          <td align="left" valign="top">'.$_POST['txtcompany'].'</td>
		          </tr>
		        <tr>
		          <td align="left" valign="top">ประเภทการร้องเรียน</td>
		          <td align="center" valign="top">:</td>
		          <td align="left" valign="top">'.$_POST['txtcategory'].'</td>
		          </tr>
		        <tr>
		          <td align="left" valign="top">ชื่อ-นามสกุล</td>
		          <td align="center" valign="top">:</td>
		          <td align="left">'.$name.'</td>
		          </tr>
				   <tr>
		          <td align="left" valign="top">เบอร์ติดต่อ</td>
		          <td align="center" valign="top">:</td>
		          <td align="left">'.$tel.'</td>
		          </tr>
				   <tr>
		          <td align="left" valign="top">อีเมลสำหรับติดต่อกลับ</td>
		          <td align="center" valign="top">:</td>
		          <td align="left">'.$email.'</td>
		          </tr>
		        <tr>
		          <td align="left" valign="top">ข้อความ</td>
		          <td align="center" valign="top">:</td>
		          <td align="left" valign="top">'.nl2br($message).'</td>
		          </tr>
		        </table></td>
		      </tr>
		    <tr>
		      <td height="20" colspan="2" align="left" >&nbsp;</td>
		      </tr>
		    <tr>
		      <td colspan="2" align="left" >&nbsp;</td>
		      </tr>
		    <tr>
		      <td colspan="2" align="left" >&nbsp;</td>
		      </tr>
		    <tr>
		      <td colspan="2" align="left" >&nbsp;</td>
		      </tr>
		    <tr>
		      <td colspan="2" align="left" >&nbsp;</td>
		      </tr>
		    <tr>
		      <td colspan="2" align="left" >&nbsp;</td>
		      </tr>
	      </table></td>
	    </tr>
	</table></td>
  </tr>
  <tr>
	<td height="25" align="center" valign="middle" bgcolor="#2d92f7" class="style1">COPYRIGHTS © 2016 <strong>SAUNA ITALIA (THAILAND) CO.,LTD.</strong>. ALL RIGHTS RESERVED.</td>
  </tr>
  </table>
</body>
</html>';
		
		
		$bodythank = '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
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
<body><table width="80%" height="406" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
	<td height="6" valign="top" bgcolor="#2d92f7"></td>
  </tr>
  <tr>
	<td height="370" valign="top" bgcolor="#2d92f7"><table width="99%" height="370"  border="0" align="center" cellpadding="3" cellspacing="0" bgcolor="#FFFFFF" class="tahoma_black_bold">
		<tr>
		<td width="9" height="112" align="left" valign="top" bgcolor="#FFFFFF" >&nbsp;</td>
		<td width="943" colspan="3" align="left" valign="top" bgcolor="#FFFFFF" ><table width="100%" border="0" cellspacing="0" cellpadding="0">
		<tr>
		<td>&nbsp;</td>
		</tr>
		<tr>
		<td width="93%" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
		  <tr>
		    <td width="50px" rowspan="5" align="center"><img src="'.$logoimg.'" /></td>
		    <td width="2%" align="left">&nbsp;</td>
		    <td width="84%" height="20" align="left"><strong>บริษัท ซาวน่า อิตาเลีย (ประเทศไทย) จำกัด</strong></td>
		    </tr>
		  <tr>
		    <td width="2%" align="left">&nbsp;</td>
		    <td width="84%" height="20" align="left">87 อาคารเอ็มไทย ออลซีซั่นเพรส ชั้น 10 ห้อง 5 ถนนวิทยุ แขวงลุมพินี เขตปทุมวัน กรุงเทพมหานคร</td>
		    </tr>
		  <tr>
		    <td width="2%" align="left">&nbsp;</td>	
		    <td width="84%" height="20" align="left">โทร. : 02-696-2240</td>
		    </tr>
		  <tr>
		    <td width="2%" align="left">&nbsp;</td>
		    <td width="84%" height="20" align="left">แฟกซ์</td>
		    </tr>
		  </table></td>
		</tr>
		</table></td>
		</tr>
		<tr>
		  <td height="29" colspan="4" align="center" valign="middle" bgcolor="#2d92f7"  class="style1"><b>อีเมล์แจ้งการร้องเรียนจากหน้าเว็บไซต์บริษัท ซาวน่า อิตาเลีย (ประเทศไทย) จำกัด</b></td>
	    </tr>
		<tr>
		  <td align="left" valign="top" >&nbsp;</td>
		  <td colspan="3" align="left" valign="top" ><table border="0" align="left" cellpadding="0" cellspacing="0" width="100%">
		    <tr>
		      <td height="20" colspan="2" align="left" class="fieldform">&nbsp;</td>
		      </tr>
		    <tr>
		      <td height="20" colspan="2" align="left"><table width="100%" border="0" cellpadding="0" cellspacing="0">
		        <tr>
		          <td colspan="3" align="left" valign="top"><strong>ข้อมูลของคุณ</strong></td>
		          </tr>
		        <tr>
		          <td align="left" valign="top">&nbsp;</td>
		          <td align="center" valign="top">&nbsp;</td>
		          <td align="left" valign="top">&nbsp;</td>
		          </tr>
		        <tr>
		          <td width="14%" align="left" valign="top">ชื่อ - นามสกุล</td>
		          <td width="1%" align="center" valign="top">:</td>
		          <td width="85%" align="left" valign="top">'.$name.'</td>
		          </tr>
				  <tr>
		          <td width="14%" align="left" valign="top">เบอร์ติดต่อ</td>
		          <td width="1%" align="center" valign="top">:</td>
		          <td width="85%" align="left" valign="top">'.$tel.'</td>
		          </tr>
		        <tr>
		          <td align="left" valign="top">อีเมล์</td>
		          <td align="center" valign="top">:</td>
		          <td align="left">'.$email.'</td>
		          </tr>
		        <tr>
		          <td align="left" valign="top">ข้อความ</td>
		          <td align="center" valign="top">:</td>
		          <td align="left" valign="top">'.nl2br($message).'</td>
		          </tr>
		        </table></td>
		      </tr>
		    <tr>
		      <td height="20" colspan="2" align="left" >&nbsp;</td>
		      </tr>
		    <tr>
		      <td colspan="2" align="left" >&nbsp;</td>
		      </tr>
		    <tr>
		      <td colspan="2" align="left" ><strong>บริษัทได้รับข้อร้องเรียนของคุณเรียบร้อยแล้ว ทางเราจะดำเนินการตรวจสอบและติดต่อกลับ โดยเราจะเก็บรักษาข้อมูลของท่านให้เป็นความลับและจะเก็บรักษาไว้เป็นอย่างดี</strong></td>
		      </tr>
			   <tr>
		      <td colspan="2" align="center" ><strong>ขอแสดงความนับถือ Slim Up Center</strong></td>
		      </tr>
		    <tr>
		      <td colspan="2" align="left" >&nbsp;</td>
		      </tr>
		    <tr>
		      <td colspan="2" align="left" >&nbsp;</td>
		      </tr>
		    <tr>
		      <td colspan="2" align="left" >&nbsp;</td>
		      </tr>
	      </table></td>
	    </tr>
	</table></td>
  </tr>
  <tr>
	<td height="30" align="center" valign="middle" bgcolor="#2d92f7" class="style1">COPYRIGHTS © 2016 <strong>COPYRIGHTS © 2016 <strong>SAUNA ITALIA (THAILAND) CO.,LTD.</strong>. ALL RIGHTS RESERVED.</td>
  </tr>
  </table>
</body>
</html>';
		
	
			
				$subject_admin = ($_POST['txtcategory'] == "ข้อเสนอแนะ/ข้อคิดเห็น/คำชมเชย") ? "👍 อีเมล์แจ้งข้อเสนอแนะ : ".$_POST['txtcategory'] : "⚠️ อีเมล์แจ้งการร้องเรียน : ".$_POST['txtcategory'];
				
				$mailuser = $_POST["txtemail"];
				$mailAdmin = new PHPMailer(true);
				$mailAdmin->IsSMTP();          
				$mailAdmin->CharSet = "utf-8";  
				$mailAdmin->Host     = "win02-mailpro.zth.netdesignhost.com"; //เมลเซริฟเวอร์
				$mailAdmin->SMTPSecure = 'ssl';
				$mailAdmin->Port = 465;
				$mailAdmin->SMTPAuth   = true;
				$mailAdmin->Username = "no-reply@slimupcenter.co.th";   //  account e-mail ของเราที่ต้องการจะส่ง
				$mailAdmin->Password = "Noslimup!2022";  //  รหัสผ่าน e-mail ของเราที่ต้องการจะส่ง
			 	$mailAdmin->SetFrom('no-reply@slimupcenter.co.th', 'no-reply');
				$mailAdmin->AddAddress("cs-hq@marinegroup.co.th",'cs'); // Email ปลายทางที่เราต้องการส่ง
				$mailAdmin->IsHTML(true);                  
				$mailAdmin->Subject  =  $subject_admin ;        
				$mailAdmin->Body = $body;                  
				$mailAdmin->Send();

				if($mailuser){
				//=============Send SMTP============
				$subject_user= "🌟 อีเมล์แจ้งการร้องเรียน : ".$_POST['txtcategory'];
				$mail = new PHPMailer(true);
				$mail->IsSMTP();  
				$mail->CharSet = "utf-8";    
				$mail->Host     = "win02-mailpro.zth.netdesignhost.com"; //  mail server ของเรา
				$mail->SMTPSecure = 'ssl';
				$mail->Port = 465;
				$mail->SMTPAuth   = true;
				$mail->Username = "no-reply@slimupcenter.co.th";   //  account e-mail ของเราที่ต้องการจะส่ง
				$mail->Password = "Noslimup!2022";  //  รหัสผ่าน e-mail ของเราที่ต้องการจะส่ง
				$mail->SetFrom('no-reply@slimupcenter.co.th', 'no-reply');
			
				$mail->AddAddress($mailuser,'whistleblower');   //สำหรับส่งเมลหาคนร้องขอ   
				$mail->IsHTML(true);                  
				$mail->Subject =  $subject_user;        
				$mail->Body = $bodythank;
				$mail->Send();
			}
				if($mailAdmin->Send())
				{
					echo 2;		
				}else{
					echo 3;
				}
}
?>
