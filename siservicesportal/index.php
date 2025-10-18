<?php
use AltoRouter as Router;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
require __DIR__.'/vendor/autoload.php';
include 'dbconfig/config.php';
include 'dbconfig/config_mssql.php';
include 'dbconfig/config_service.php';
include 'dbconfig/config_sharktank.php';
include 'dbconfig/config_admin.php';
include_once 'backend/class/Marine_AES-Encrypt.php';
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$router = new Router();

$router->setBasePath('siservicesportal/');
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
$actual_link = "http://siservicesportal.slimupcenter.co.th";
// echo $actual_link;
header('Access-Control-Allow-Origin: https://record.slimupcenter.co.th,http://admin.sharktankthailand.com');
header("Access-Control-Allow-Headers: Content-Type, X-CSRF-TOKEN");
$router->map( "GET", "/", function() {
	
	$db = new sqloperation();
	require __DIR__ . "/views/homepage/home.php";
} );
$router->map( "GET", "/suc", function() {
	require __DIR__ . "/landingpage/index.html";
} );
$router->map( "GET", "/business_profile", function() {
	require __DIR__ . "/views/company_profile/index.html";
} );

$router->map( "GET", "/logout", function() {
	$db = new sqloperation();
	require __DIR__ . "/views/login/logout.php";
} );
$router->map( "GET", "/register", function() {
	if(isset($_SESSION["emp_id"]) && $_SESSION["status"] == "Register")
		require __DIR__ . "/views/login/register.php";
	else
		header('Location: /');

} );
$router->map( "GET", "/analystis", function() {
	require __DIR__ . "/data_analystis/index.php";
} );


//------------------------------SHARKTANKTHAILAND----------------------------------------------//
$router->map( "GET", "/admin_shark/register-admin", function() {
	// $db = new sqloperation();
	require __DIR__ . "/views/sharktank/register-admin.php";
} );

$router->map( "GET", "/admin_shark/info_applicants", function() {
    check_seesion();
	$db = new sqloperation_sharktank();
	require __DIR__ . "/views/sharktank/register.php";
} );
$router->map( "GET", "/admin_shark/info_audition", function() {
    check_seesion();
	$db = new sqloperation_sharktank();
	require __DIR__ . "/views/sharktank/applicants.php";
} );
// $router->map( "GET", "/info_dashboard", function() {
// 	$db = new sqloperation_sharktank();
// 	require __DIR__ . "/views/sharktank/dashboard.php";
// } );

// $router->map( "GET", "/admin_shark/.well-known/pki-validation/0E9909DA01CA67D958DB6F5DDE5AFEC0.txt", function() {
// 	//$db = new sqloperation_sharktank();
// 	require __DIR__ . "/0E9909DA01CA67D958DB6F5DDE5AFEC0.txt";
// } );
$router->map( "GET", "/admin_shark/", function() {
	$db = new sqloperation_sharktank();
    require __DIR__ . "/views/sharktank/login.php";
	
} );
// $router->map( "POST", "/admin_shark/check", function() {
// 	$db = new sqloperation();
// 	require __DIR__ . "/backend/check-login.php";
// } );
$router->map( "GET", "/admin_shark/dashboard", function() {
    check_seesion();
	$db = new sqloperation_sharktank();
	require __DIR__ . "/views/sharktank/dashboard.php";
} );
function check_seesion(){
	if(empty($_SESSION))
	{
		header("location: https://admin.sharktankthailand.com");
		exit();
	}
}
$router->map( "GET", "/admin_shark/logout", function() {
	$db = new sqloperation_admin();
	$db->update_state_admin(($_SESSION["status"]=='Register') ? 'Register' : 'Inactive','emp_id',$_SESSION["id_emp"]); 
	session_destroy();
	header('Location: /');
} );
$router->map( "POST", "/admin_shark/auth", function() {
	// $db = new sqloperation();
	$marine_encrypt = new marine_encrypt('c03c4a1a1251a96ef2973d1f8bcdb92caa0e5650f333977d08bed45175781e9a');
	$jsontoken = json_decode(get_token(),true);
	$url =  $_ENV['api_auth'];
	$username = $_POST['username'];
	$password = $marine_encrypt->encrypt($_POST['password']);
	$data = <<<DATA
	{
	"username": "$username",
	"password": "$password"
	}
	DATA;
	$response = json_decode(senddata_api($url,$jsontoken,$data),true);
	if($response["status"] == "success"){
		if($response["data"]["status"] == "Inactive"){
		 $_SESSION = $response["data"];
		 header( "location: /dashboard" );
		}
		else if($response["data"]["status"] == "Active"){
			echo "<script>
				alert('ชื่อผู้ใช้ที่ท่านล็อกอิน มีการใช้งานอยู่ ณ ขณะนี้');
				window.location.href='/';
				</script>";
		}
		else if($response["data"]["status"] == "Register"){
			$_SESSION = $response["data"];
			header('Location: /register-admin');
		}
	}
	else{
		$error_message = $response["message"];
		// echo "ttest";
		echo "<script>
		alert('".$error_message."');
		window.location.href='/';
		</script>";
	}
});
$router->map( "POST", "/admin_shark/new_register", function() {

$marine_encrypt = new marine_encrypt('c03c4a1a1251a96ef2973d1f8bcdb92caa0e5650f333977d08bed45175781e9a');
$id_emp = $_POST['id_emp'];
$username = $_POST['username'];
$password = $marine_encrypt->encrypt($_POST['ori_password']);
$password_new = $marine_encrypt->encrypt($_POST['new_password']);
$jsontoken = json_decode(get_token(),true);
$url =  $_ENV['api_auth'];
$url2 =  $_ENV['api_register'];
$data = <<<DATA
	{
	"id_emp": "$id_emp",
	"username": "$username",
	"password": "$password",
	"new_password":"$password_new"
	}
	DATA;
$response = json_decode(senddata_api($url,$jsontoken,$data),true);

	
// $row_infouser = $db->login($username,$password);
if($response["status"] == "success"){

  $response = json_decode(senddata_api($url2,$jsontoken,$data),true);
  $_SESSION = $response["data"];
  header('Location: /dashboard');
}
else
    echo "<script>alert('รหัสผ่านเดิมไม่ถูกต้อง'); window.location = '/';</script>";

});

function get_token(){
	$api_auth = $_ENV['api_auth'];
	$CURLOPT_URL = $_ENV['CURLOPT_URL'];
	$client_id = $_ENV['client_id'];
	$client_secret = $_ENV['client_secret'];
	// echo $api_auth;
	$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => $CURLOPT_URL,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => "{\"client_id\":\"$client_id\",\"client_secret\":\"$client_secret\",\"audience\":\"$api_auth\",\"grant_type\":\"client_credentials\"}",
  CURLOPT_HTTPHEADER => array(
    "content-type: application/json"
  ),
));

$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);

if ($err) {
  return "cURL Error #:" . $err;
} else {
  return $response;
}
}
function senddata_api($url,$token,$data){

	$curl = curl_init($url);
	curl_setopt($curl, CURLOPT_URL, $url);
	curl_setopt($curl, CURLOPT_POST, true);
	curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

	$headers = array(
	"authorization: Bearer ".$token['access_token'],
	"Content-Type: application/json",
	);
	// print_r($headers);
	curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);


	curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

	//for debug only!
	curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
	curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

	$resp = curl_exec($curl);
	curl_close($curl);
	// var_dump($resp);
	return $resp;
}

$router->map( "GET", "/audition/[*:ref_code]", function($ref_code) {
	$db = new sqloperation_sharktank();
    $info_applicants = $db->get_enid($ref_code);
	$_SESSION['token'] = md5(uniqid(mt_rand(), true));
    if(isset($info_applicants) && $info_applicants["status"] == "waiting document")
	    require __DIR__ . "/views/sharktank/audition.php";
    else if(isset($info_applicants) && $info_applicants["status"] == "waiting edit document"){
        $info_applicant_all = $db->get_audition_all($info_applicants["id_audition"]);
        $json_applicant = json_encode($info_applicant_all,JSON_UNESCAPED_UNICODE );
        require __DIR__ . "/views/sharktank/audition.php";
    }
    else
        header('Location: https://www.sharktankthailand.com/');
} );
// $router->map( "GET", "/edit-audition/[*:ref_code]", function($ref_code) {
// 	$db = new sqloperation_sharktank();
//     $info_applicants = $db->get_enid($ref_code);
// 	$_SESSION['token'] = md5(uniqid(mt_rand(), true));
//     if(isset($info_applicants) && $info_applicants["status"] == "waiting document")
// 	    require __DIR__ . "/views/sharktank/audition.php";
//     else if(isset($info_applicants) && $info_applicants["status"] == "waiting edit document"){
//         $info_applicant_all = $db->get_audition_all($info_applicants["id_audition"]);
//         require __DIR__ . "/views/sharktank/audition.php";
//     }
//     else
//         header('Location: https://www.sharktankthailand.com/');
// } );
$router->map( "GET", "/test", function() {

	// session_start();
// if (session_status() !== PHP_SESSION_NONE)
// {
// echo session_id();
// }
// $_SESSION['token'] = md5(uniqid(mt_rand(), true));
// echo $_SESSION['token'];
//     $headers = apache_request_headers();
// 	var_dump($headers);
} );
$router->map( "POST", "/api/sharktank-insert/[*:ref_code]", function($ref_code) {
	$headers = apache_request_headers();
	if(isset($headers["x-csrf-token"]) && isset($_SESSION['token']) && $headers["x-csrf-token"] == $_SESSION['token']){
	$db = new sqloperation_sharktank();
	$response = 0;
    $valid_extensions = array("jpg","jpeg","png","pdf","zip","rar","heif","heic");
    $info_applicants = $db->get_enid($ref_code);
	if(isset($info_applicants) && $info_applicants["status"] != "pending review"){
    if(isset($_FILES)){
	foreach($_FILES as $file){
        if ($file["name"] != null) {
            $extension  = strtolower(pathinfo( $file["name"], PATHINFO_EXTENSION ));
            $filename = "SS4".uniqid() . "-" . time().".".$extension;
            $pathfile = "sharktank_fileupload/".$info_applicants["id_audition"];
            if ($file["size"] > 5242880) {
                $response = array("status" => "error","message" => "fileupload มีขนาดใหญ่เกิน 5 mb");
                break;
            }
            if(!in_array(strtolower($extension), $valid_extensions)) {
                $response = array("status" => "error","message" => "fileupload มีชนิดไฟล์ผิดประเภทจากที่กำหนด");
                break;
            }
		    if (!file_exists($pathfile)) {
			    mkdir($pathfile, 0755, true);
		    }
            $file["name"] = $filename;
		    $dir_file = $pathfile.'/'.$filename;
	        if(!move_uploaded_file($file['tmp_name'],$dir_file)){
		        $response = array("status" => "error","message" => "upload file ผิดพลาด");
                break;
	        }else{
	            $response = array("status" => "upload file success","message" => "upload file success");
            }
        }
	}
	if($response["status"] == "upload file success"){
        if($info_applicants["status"] == "waiting edit document")
            $db->edit_infoaudition($_POST,$_FILES,$info_applicants["id_audition"]);
        else
            $db->insert_infoaudition($_POST,$_FILES,$info_applicants["id_audition"]);
        $db->update_infoaudition('',$ref_code,'waiting document');
		$response = array("status" => "success","message" => "insert data success");
	}
    }
}
   else{
        $response = array("status" => "error","message" => "no key");
    }
   echo json_encode($response,JSON_UNESCAPED_UNICODE );
}
else{
	 echo json_encode(array("status" => "error","message" => "key not match"),JSON_UNESCAPED_UNICODE );
}
} );
$router->map( "POST", "/admin_shark/api/sharktank-update", function() {
	$db = new sqloperation_sharktank();
	$response = 0;
    $id = $_POST["id"];
    $status = $_POST["status"];
    $ref_code = (isset($_POST["ref_code"]) ? $_POST["ref_code"] : gencode(10));
	$info_en = $db->update_infoaudition($id,$ref_code,$status);
 
    echo json_encode(array("status" => "success","data" => $info_en,"ref_code" => $ref_code));

} );
$router->map( "GET", "/admin_shark/file/[*:en_id]/[*:filename]", function($en_id,$filename) {

        $file = "sharktank_fileupload/$en_id/".urldecode($filename);
        if(file_exists($file)) {

        //Define header information
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="'.basename($file).'"');
        header('Content-Length: ' . filesize($file));
        header('Pragma: public');

        //Clear system output buffer
        flush();

        //Read the size of the file
        readfile($file,true);

        //Terminate from the script
        die();
        $response = array("status" => "success","message" => "download file success.");
        }
        else
            $response = array("status" => "error","message" => "File path does not exist.");
        
        echo json_encode($response);
} );
$router->map( "POST", "/admin_shark/pdf-export", function() {
echo create_html($_POST);
} );

function create_html($data){
	$defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
$fontData = $defaultFontConfig['fontdata'];
$mpdf = new \Mpdf\Mpdf(['tempDir' => __DIR__ . '/tmp',
    'fontdata' => $fontData + [
            'sarabun' => [ // ส่วนที่ต้องเป็น lower case ครับ
                'R' => 'THSarabunNew.ttf',
                'I' => 'THSarabunNewItalic.ttf',
                'B' =>  'THSarabunNewBold.ttf',
                'BI' => "THSarabunNewBoldItalic.ttf",
            ]
        ],[
	'mode' => 'utf-8',
    'default_fint_size' => 18,
	'margin_left' => 32,
	'margin_right' => 25,
	'margin_top' => 27,
	'margin_bottom' => 25,
	'margin_header' => 16,
	'margin_footer' => 13
]
]);

ob_start(); // Start get HTML code
require __DIR__ . "/backend/pdf.php";
return json_encode(array("status" => "success","pathfile" => $dir_file));

}
function gencode($length) {
    $characters = '0123456789abcdefghijklmnopqrs092u3tuvwxyzaskdhfhf9882323ABCDEFGHIJKLMNksadf9044OPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}
$router->map( "POST", "/admin_shark/sendmail/audition", function() {
	$db = new sqloperation_sharktank();
  
$ref_code = $_POST["ref_code"];
$email = $_POST["email"];
$remark = (isset($_POST["remark"]) ? '*กรุณาแก้ไขข้อมูลดังนี้ : '.$_POST["remark"] : '');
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
		text-align: left;
		}
		.style7 {color: #333333}
		.style10 {font-weight: bold}
		.style13 {color: #000000}
		.tahoma_black_bold tr td table {
		text-align: left;
		}
		</style>
<body>
 เรียน ท่านผู้ประกอบการทุกท่าน <br><br>

ทางรายการ Shark Tank Thailand บริหารงานโดยบริษัท มีเดีย แท็งค์ จำกัด (สำนักงานใหญ่) ขอขอบคุณผู้ประกอบการทุกท่าน ที่ให้ความสนใจ เข้าร่วมรายการ Shark Tank Thailand <br>

ซึ่งเป็นรายการเรียลลิตี้โชว์เชิงธุรกิจที่ออกอากาศมากกว่า 55 ประเทศทั่วโลก รวมถึงลิขสิทธิ์ในประเทศไทย รูปแบบรายการจะนำผู้ประกอบการและนักธุรกิจหลากหลายมาเจอกับนักลงทุน โดยเรียกนักลงทุนในรายการฯว่า Shark  และผู้ประกอบการมีเวลาที่จะนำเสนอธุรกิจในรายการฯ เพื่อหาเงินลงทุนจากเหล่านักลงทุนนำไปต่อยอดธุรกิจ ขยายตลาด และขยายโอกาสสร้างการเติบโตในธุรกิจ โดยผู้ประกอบการจะยื่นข้อเสนอขอเงินลงทุน เพื่อแลกกับ %ส่วนแบ่งให้กับกลุ่มนักลงทุนพันล้านที่ประสบความสำเร็จในการเริ่มต้นธุรกิจและขยายธุรกิจมาแล้ว
<br><br>
นอกจากนี้เมื่อคุณได้เข้ามาเป็นส่วนหนึ่งของชาร์คแท็งค์ ธุรกิจของคุณจะเป็นที่รู้จัก และมีโอกาสที่สามารถสร้างยอดขายที่เติบโตได้
<br>
 <br>
<b style="color:red">'.$remark.'</b><br>
<b>ถ้าคุณกำลังมองหาโอกาสทางธุรกิจ เพียงกรอกข้อมูลในลิงก์พร้อมแนบไฟล์ข้อมูลธุรกิจของท่าน link :  https://register.sharktankthailand.com/'.$ref_code.'</b><br>

ทั้งนี้ ทางรายการฯขอความร่วมมือท่านผู้ประกอบการทุกท่านกรอกรายละเอียดในลิงก์รับสมัครให้ถูกต้อง และแนบเอกสารประกอบให้เรียบร้อย <br>

เพื่อการเข้าร่วมการคัดเลือกมาเป็นส่วนหนึ่งในสุดยอดผู้ประกอบการชั้นนำ และเปิดโอกาสในการต่อยอดทางธุรกิจ ในรายการ Shark Tank Thailand <br><br>

<b>Shark Tank Thailand Team</b> <br>
ติดต่อ  คุณจอย    0661102768 <br>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;คุณด้า     0854853522 
</body>
</html>';
		

require __DIR__ . '/library/PHPMailer/src/Exception.php';
require __DIR__ . '/library/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/library/PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    $subject = (isset($_POST["remark"]) ? "ขอแจ้งให้ผู้ประกอบการแก้ไขข้อมูลการลงทะเบียนเข้าร่วมรายการ Shark Tank Thailand" : "กรอกใบสมัคร Shark Tank Thailand และส่งเอกสารประกอบ"); 
   // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                     
    $mail->isSMTP();  
    $mail->CharSet = "utf-8";                                           
    $mail->Host       = 'smtp.gmail.com';                   
    $mail->SMTPAuth   = true;                                   
    $mail->Username   = 'info@Sharktankthailand.com';             
    $mail->Password   = 'wbeqvfdhmyiwwboq';    
    $mail->SMTPSecure = 'tls';
	$mail->SMTPAutoTLS = true;                  
    $mail->Port       = 587;                                    

    $mail->setFrom('info@Sharktankthailand.com', 'Team-SharkTank');
    $mail->addAddress($email, 'applicant'); 

    $mail->isHTML(true);                                  
    $mail->Subject  =  $subject;      
	$mail->Body = $body;

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

} );

//-------------------------js/css sharktank-------------------------------------//
$router->map( "GET", "/js/sharktank", function() {
	require __DIR__ . "/assets/js/sharktank.js";
} );
$router->map( "GET", "/js/sharktank_admin", function() {
	require __DIR__ . "/assets/js/sharktank_admin.js";
} );
//-------------------------js/css sharktank-------------------------------------//


//------------------------------SHARKTANKTHAILAND----------------------------------------------//

//-------------------------complain-------------------------------------//
$router->map( "GET", "/complain", function() {
	require __DIR__ . "/views/complain/form_complain.php";
});

$router->map( "POST", "/save_complain", function() {
	$db = new sqloperation();
	require __DIR__ . "/backend/conplain_save.php";
});
$router->map( "GET", "/verify_code/[i:id]", function($id) {
	require __DIR__ . "/backend/verity_code/verify_image.php";
});
// $router->map( "GET", "/suc", function() {
// 	header("location: https://slimupcenter.co.th/");
// 	exit(0);
// });
//-------------------------complain-------------------------------------//
$router->map( "GET", "/hrm", function() {
	require __DIR__ . "/views/hr/hrm.php";
});
// $router->map( "GET", "/suc", function() {
// 	header("location: https://slimupcenter.co.th/");
// 	exit(0);
// });
//-------------------------complain-------------------------------------//
$router->map( "POST", "/check", function() {
	$db = new sqloperation();
	require __DIR__ . "/backend/check-login.php";
} );

$router->map( "POST", "/check-res", function() {
	$db = new sqloperation();
	require __DIR__ . "/backend/check-register.php";
} );
$router->map( "GET", "/data-pos/[*:site]/[*:company]", function( $site ,$company) {
				if(isset($_SESSION['permission'])){
					if(array_search('10002',$_SESSION['permission']))
						require __DIR__ . "/views/customer/info_customerall.php";
					else
						require __DIR__ . "/views/error/404.html";
				}
				else
					header('Location: http://siservicesportal.slimupcenter.co.th/');
		} );
		$router->map( "GET", "/report-summarize/[a:site]/[*:table]/", function() {
			$db = new sqloperation();
			require __DIR__ . "/backend/export_summarize.php";
		} );
		$router->map( "POST", "/report-site", function() {
			$db = new sqloperation();
			require __DIR__ . "/backend/export_site.php";
		} );
		$router->map( "POST", "/report-history", function() {
			$db = new sqloperation();
			require __DIR__ . "/backend/export_history.php";
		} );
		
		// $router->map( "GET", "/admin", function() {
		// 	$db = new sqloperation();
		// 	require __DIR__ . "/views/admin/dashboard.php";
		// } );
$router->map( "POST", "/modal/view", function() {
	$db = new sqloperation_mssql();
	if($_POST["brand"] == 'suc')
		require __DIR__ . "/views/modal/view.php";
	else if($_POST["brand"] == 'tsd')
		require __DIR__ . "/views/modal/view-tsd.php";
});
$router->map( "POST", "/modal/view-service", function() {
	$db = new sqloperation_service();
	require __DIR__ . "/views/modal/view-infoservice.php";
});
$router->map( "POST", "/modal/view-register", function() {
	$db = new sqloperation_sharktank();
	require __DIR__ . "/views/modal/view-info-register.php";
});
$router->map( "POST", "/modal/view-audition", function() {
	$db = new sqloperation_sharktank();
	require __DIR__ . "/views/modal/view-info-audition.php";
});
// $router->map( "GET", "/sales/[*:brand]/[i:year]", function($brand,$year) {
// 	$table = $brand.'_'.$year;
// 	$db = new sqloperation();
// 	if(isset($_SESSION["emp_id"]) && $_SESSION["status"] == "Register")
// 		echo "<script>alert('กรุณาเปลี่ยนรหัสผ่าน'); window.location = '/register';</script>";
// 	else
// 		require __DIR__ . "/views/sales/dashboard.php";
// } );
$router->map( "GET", "/sales/[*:brand]/[i:year]/[*:branch]", function($brand,$year,$branch) {
	$table = $brand.'_'.$year;
	$db = new sqloperation();
	if(isset($_SESSION["emp_id"]) && $_SESSION["status"] == "Register")
		echo "<script>alert('กรุณาเปลี่ยนรหัสผ่าน'); window.location = '/register';</script>";
	else
		require __DIR__ . "/views/sales/dashboard.php";
} );
$router->map( "GET", "/csms/[*:brand]/[i:year]", function($brand,$year) {
	$table = $brand.'_'.$year;
	$db = new sqloperation();
	if(isset($_SESSION["emp_id"]) && $_SESSION["status"] == "Register")
		echo "<script>alert('กรุณาเปลี่ยนรหัสผ่าน'); window.location = '/register';</script>";
	else
		require __DIR__ . "/views/csms/dashboard.php";
} );

$router->map( "GET", "/service-online", function() {
	$db = new sqloperation_service();
	require __DIR__ . "/views/serviceonline/dashboard.php";
} );
$router->map( "GET", "/service-list", function() {
	$db = new sqloperation_service();
	require __DIR__ . "/views/serviceonline/list_service.php";
} );

$router->map( "POST", "/api-pos/gethistory", function() {
		$db = new sqloperation();
		require __DIR__ . "/backend/api.php";
} );
$router->map( "POST", "/save_remark", function() {
		$db = new sqloperation_mssql();
		$remark = $_POST["remark"];
		$contract_id = $_POST["contract_id"];
		$result = $db->update_remark($contract_id,$remark); 
		echo "success";
		//echo $result;
		// require __DIR__ . "/backend/api.php";

} );
$router->map( "POST", "/upload_file", function() {
	//$size = GetimageSize($_FILES["file"]["name"]);
if(isset($_FILES['file']['name'])){
	
	$temp = explode(".", $_FILES["file"]["name"]);
	$filename = $_POST["id_emp"].'-'.time() . '.' . end($temp);
   $pathfile = "upload/".date("Y-m-d");
   if (!file_exists($pathfile)) {
		mkdir($pathfile, 0755, true);
	}
   $dir_file = $pathfile.'/'.$filename;
   $imageFileType = pathinfo( $dir_file,PATHINFO_EXTENSION);
   $imageFileType = strtolower($imageFileType);
   /* Valid extensions */
   $valid_extensions = array("jpg","jpeg","png","pdf","docx","pptx","xlsx");

   $response = 0;
   /* Check file extension */
   if(in_array(strtolower($imageFileType), $valid_extensions)) {
	
      if( move_uploaded_file($_FILES['file']['tmp_name'],$dir_file)){
		  $arr = array('status' => "success",'filename' => date("Y-m-d").'/'.$filename);
          $response = json_encode($arr);
      }
   }
   echo $response;
   exit;
}

echo json_encode(array("status" => "error","filename" => "null"));
});

$router->map( "POST", "/upload_file-base64", function() {

$data = json_decode(file_get_contents('php://input'), true);
$size = GetimageSize($data["file_content"]);
$data_base64 = preg_replace("~data:image/[a-zA-Z]*;base64,~", "", $data["file_content"]);
if(isset($data_base64)){
   $filename = str_replace('@slimupcenter.co.th','',$data["id_emp"],).'-'.time() . '.jpg';
   $pathfile = "upload/".date("Y-m-d");
   if (!file_exists($pathfile)) {
		mkdir($pathfile, 0755, true);
	}
   $dir_file = $pathfile.'/'.$filename;
   $imageFileType = pathinfo( $dir_file,PATHINFO_EXTENSION);
   $imageFileType = strtolower($imageFileType);
   /* Valid extensions */
   $valid_extensions = array("jpg","jpeg","png");
   $response = 0;
   /* Check file extension */
   if(in_array(strtolower($imageFileType), $valid_extensions)) {
	
      if(resize_image($data_base64,$dir_file,1000,$imageFileType,$size)){
		  $arr = array('status' => "success",'pathfile' => date("Y-m-d").'/'.$filename);
          $response = json_encode($arr);
      }
   }
   echo $response;
   exit;
}

echo json_encode(array("status" => "error","pathfile" => "null"));
});

  function resize_image($images,$new_images,$width,$type,$size){
    // $size=GetimageSize($images);
	$height=round($width*$size[1]/$size[0]);
	$images_orig = "";
	$bin = base64_decode($images);

	// Load GD resource from binary data
	$images_orig = imageCreateFromString($bin);
	$photoX = ImagesX($images_orig);
	$photoY = ImagesY($images_orig);
	$images_fin = ImageCreateTrueColor($width, $height);
	ImageCopyResampled($images_fin, $images_orig, 0, 0, 0, 0, $width+1, $height+1, $photoX, $photoY);
	ImageJPEG($images_fin,$new_images);
	ImageDestroy($images_orig);
	ImageDestroy($images_fin);
	return true;
    }

$match = $router->match();

if( is_array( $match ) && is_callable( $match['target'] ) ) {
  // เรียก callback เพื่อดึงหน้าที่ต้องการมาแสดง
  call_user_func_array( $match['target'], $match['params'] );
} else {
  // แสดงหน้า 404
  require __DIR__ . "/views/error/404.html";
}
