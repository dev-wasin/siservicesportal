<?php
use AltoRouter as Router;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
require __DIR__.'/vendor/autoload.php';
include 'dbconfig/config.php';
include 'dbconfig/config_mssql.php';
include 'dbconfig/config_service.php';
include 'dbconfig/config_sharktank.php';
include 'dbconfig/config_admin.php';
include 'dbconfig/config_digital.php';
include_once 'backend/class/Marine_AES-Encrypt.php';

session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$router = new Router();
$spreadsheet = IOFactory::load("template_sale/template.xlsx");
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
$router->map( "GET", "/suc/reviews/perfect_reborn", function() {
	require __DIR__ . "/landingpage/perfect_reborn.html";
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

$router->map( "GET", "/testinfo", function() {
//     use PhpOffice\PhpSpreadsheet\IOFactory;
// use PhpOffice\PhpSpreadsheet\Spreadsheet;
// use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
// phpinfo();

// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Cell/Coordinate.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Cell/Cell.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Cell/IValueBinder.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Writer/Xlsx/WriterPart.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Writer/Xlsx/Chart.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Writer/Xlsx/ContentTypes.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Writer/Xlsx/DocProps.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Writer/Xlsx/Drawing.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Writer/Xlsx/Rels.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Writer/Xlsx/RelsRibbon.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Writer/Xlsx/RelsVBA.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Writer/Xlsx/StringTable.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Writer/Xlsx/Style.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Writer/Xlsx/Theme.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Writer/Xlsx/Workbook.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Writer/Xlsx/Worksheet.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Writer/Xlsx/DefinedNames.php';


// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/HashTable.php';

// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Writer/Xlsx/Comments.php';

// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Cell/DataType.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Cell/DefaultValueBinder.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Calculation/Functions.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Shared/XMLWriter.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Exception.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/IComparable.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Shared/StringHelper.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Collection/CellsFactory.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Collection/Cells.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Collection/Memory.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Worksheet/PageSetup.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Worksheet/PageMargins.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Worksheet/HeaderFooter.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Worksheet/SheetView.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Worksheet/Protection.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Worksheet/Dimension.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Worksheet/RowDimension.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Worksheet/ColumnDimension.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Worksheet/Iterator.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Document/Properties.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Shared/IntOrFloat.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Document/Security.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Reader/Xlsx/BaseParserClass.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Reader/Xlsx/SheetViewOptions.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Reader/Xlsx/ColumnAndRowAttributes.php';

// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Reader/Xlsx/Theme.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Reader/Xlsx/Properties.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Shared/Date.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Reader/Xlsx/SheetViews.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Reader/Xlsx/PageSetup.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Reader/Xlsx/Hyperlinks.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Reader/Xlsx/Styles.php';


// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Style/Supervisor.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Style/Font.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Style/Color.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Style/Fill.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Style/Borders.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Style/Border.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Style/Alignment.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Style/NumberFormat.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Style/Protection.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Style/Style.php';


// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Worksheet/AutoFilter/Column/Rule.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Worksheet/AutoFilter.php';

// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/IOFactory.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Spreadsheet.php';
// require __DIR__ . '/library/PhpSpreadsheet/src/PhpSpreadsheet/Writer/Xlsx.php';

// $spreadsheet = new Spreadsheet();
   $spreadsheet = IOFactory::load("template_sale/template.xlsx");

   $worksheet = $spreadsheet->getSheet(1); // Get the second sheet (Sheet2)

        // Access a cell value
        $cellValue = $worksheet->getCell('A1')->getValue();
        echo $cellValue;
        $db = new sqloperation_sharktank();
        $info_applicant = $db->get_audition_all("EN40024");
        // Write values to cells
       //-----------------YEAR-----------------------//
        $worksheet->setCellValue('A1', $info_applicant["sale_year_1"]);
        $worksheet->setCellValue('H1', $info_applicant["sale_year_2"]);
        $worksheet->setCellValue('O1', $info_applicant["sale_year_3"]);
        //-----------------YEAR-----------------------//

        //-----------------YEAR SALE/PROFIT-----------------------//
        $worksheet->setCellValue('B2', $info_applicant["sale_1"]); //SALE1
        $worksheet->setCellValue('I2', $info_applicant["sale_2"]); //SALE2
        $worksheet->setCellValue('P2', $info_applicant["sale_3"]); //SALE3
        $worksheet->setCellValue('B3', $info_applicant["profit_1"]); //PROFIT1
        $worksheet->setCellValue('I3', $info_applicant["profit_2"]); //PROFIT2
        $worksheet->setCellValue('P3', $info_applicant["profit_3"]); //PROFIT3
        $worksheet->setCellValue('B4', $info_applicant["profit_sale_1"]); //PER_PROFIT1
        $worksheet->setCellValue('I4', $info_applicant["profit_sale_2"]); //PER_PROFIT2
        $worksheet->setCellValue('P4', $info_applicant["profit_sale_3"]); //PER_PROFIT3
        //-----------------YEAR SALE/PROFIT-----------------------//

        //-----------------YEAR SALE/PROFIT-----------------------//
        $worksheet->setCellValue('A9', $info_applicant["business_name"]); //BUSINESS NAME 1 //YEAR1 CH1
        $worksheet->setCellValue('H9', '-'); //BUSINESS NAME 2 //YEAR1 CH2
        $worksheet->setCellValue('O9', '-'); //BUSINESS NAME 3 //YEAR1 CH3
        $worksheet->setCellValue('A27', $info_applicant["business_name"]); //BUSINESS NAME 1 //YEAR1 CH1
        $worksheet->setCellValue('H27', '-'); //BUSINESS NAME 2 //YEAR1 CH2
        $worksheet->setCellValue('O27', '-'); //BUSINESS NAME 3 //YEAR1 CH3
        $worksheet->setCellValue('A45', $info_applicant["business_name"]); //BUSINESS NAME 1 //YEAR1 CH1
        $worksheet->setCellValue('H45', '-'); //BUSINESS NAME 2 //YEAR1 CH2
        $worksheet->setCellValue('O45', '-'); //BUSINESS NAME 3 //YEAR1 CH3
        //-----------------YEAR SALE/PROFIT-----------------------//

        // Save the Excel file
        $writer = new Xlsx($spreadsheet);
        $writer->save('example.xlsx');
	// $spreadsheet = $reader->load("test.xlsx");
});
$router->map( "POST", "/admin_shark/excel-export", function() {
    $spreadsheet = IOFactory::load("template_sale/template.xlsx");

    $worksheet = $spreadsheet->getSheet(1); // Get the second sheet (Sheet2)
 
         // Access a cell value
         $cellValue = $worksheet->getCell('A1')->getValue();
         //echo $cellValue;
         $en_id = $_POST["en_id"];
         $db = new sqloperation_sharktank();
         $info_applicant = $db->get_audition_all($en_id);
         // Write values to cells
        //-----------------YEAR-----------------------//
         $worksheet->setCellValue('A1', $info_applicant["sale_year_1"]);
         $worksheet->setCellValue('H1', $info_applicant["sale_year_2"]);
         $worksheet->setCellValue('O1', $info_applicant["sale_year_3"]);
         //-----------------YEAR-----------------------//
 
         //-----------------YEAR SALE/PROFIT-----------------------//
         $worksheet->setCellValue('B2', $info_applicant["sale_1"]); //SALE1
         $worksheet->setCellValue('I2', $info_applicant["sale_2"]); //SALE2
         $worksheet->setCellValue('P2', $info_applicant["sale_3"]); //SALE3
         $worksheet->setCellValue('B3', $info_applicant["profit_1"]); //PROFIT1
         $worksheet->setCellValue('I3', $info_applicant["profit_2"]); //PROFIT2
         $worksheet->setCellValue('P3', $info_applicant["profit_3"]); //PROFIT3
         $worksheet->setCellValue('B4', $info_applicant["profit_sale_1"]); //PER_PROFIT1
         $worksheet->setCellValue('I4', $info_applicant["profit_sale_2"]); //PER_PROFIT2
         $worksheet->setCellValue('P4', $info_applicant["profit_sale_3"]); //PER_PROFIT3
         //-----------------YEAR SALE/PROFIT-----------------------//
 
         //-----------------YEAR SALE/PROFIT-----------------------//
         $worksheet->setCellValue('A9', $info_applicant["business_name"]); //BUSINESS NAME 1 //YEAR1 CH1
         $worksheet->setCellValue('H9', '-'); //BUSINESS NAME 2 //YEAR1 CH2
         $worksheet->setCellValue('O9', '-'); //BUSINESS NAME 3 //YEAR1 CH3
         $worksheet->setCellValue('A27', $info_applicant["business_name"]); //BUSINESS NAME 1 //YEAR1 CH1
         $worksheet->setCellValue('H27', '-'); //BUSINESS NAME 2 //YEAR1 CH2
         $worksheet->setCellValue('O27', '-'); //BUSINESS NAME 3 //YEAR1 CH3
         $worksheet->setCellValue('A45', $info_applicant["business_name"]); //BUSINESS NAME 1 //YEAR1 CH1
         $worksheet->setCellValue('H45', '-'); //BUSINESS NAME 2 //YEAR1 CH2
         $worksheet->setCellValue('O45', '-'); //BUSINESS NAME 3 //YEAR1 CH3
         //-----------------YEAR SALE/PROFIT-----------------------//
 
         // Save the Excel file
         $filename = $info_applicant["en_id"].'-info_audition.xlsx';
         $pathfile = "sharktank_document/".date("Y-m-d");
         if (!file_exists($pathfile)) {
                 mkdir($pathfile, 0755, true);
             }
         
         $dir_file = $pathfile.'/'.$filename;

         $writer = new Xlsx($spreadsheet);
         $writer->save($dir_file);
         ob_end_flush();
        
         echo json_encode(array("status" => "success","pathfile" => $dir_file));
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


$router->map( "GET", "/admin_shark/appointment", function() {
    check_seesion();
	$db = new sqloperation_sharktank();
	require __DIR__ . "/views/sharktank/audition_appointment.php";
} );
$router->map( "GET", "/admin_shark/groups_audition", function() {
    check_seesion();
	$db = new sqloperation_sharktank();
    $info_groups = $db->get_groups_audition();
	require __DIR__ . "/views/sharktank/groups_audition.php";
} );
$router->map( "GET", "/admin_shark/verify_infoaudition/[*:encode_date]", function($encode_date) {
   // check_seesion();
	$db = new sqloperation_sharktank();
	require __DIR__ . "/views/sharktank/verify_infoaudition.php";

    
//     $client = new Google_Client();
// // Enter your Client ID
// $client->setClientId('97923421548-t37ap1pcck1m03kj003diap5ebm0gvbd.apps.googleusercontent.com');
// // Enter your Client Secrect
// $client->setClientSecret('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');
// // Enter the Redirect URL
// $client->setRedirectUri('https://admin.sharktankthailand.com/audition/groups');
// // Adding those scopes which we want to get (email & profile Information)
// $client->addScope("email");
// $client->addScope("profile");

// if(isset($_GET['code'])){
//     $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
//     if(!isset($token["error"])){
//         $client->setAccessToken($token['access_token']);
//         // getting profile information
//         $google_oauth = new Google_Service_Oauth2($client);
//         $google_account_info = $google_oauth->userinfo->get();
    
//         // Storing data into database
//         $id = mysqli_real_escape_string($db_connection, $google_account_info->id);
//         $full_name = mysqli_real_escape_string($db_connection, trim($google_account_info->name));
//         $email = mysqli_real_escape_string($db_connection, $google_account_info->email);
//         $profile_pic = mysqli_real_escape_string($db_connection, $google_account_info->picture);
//         print_r($google_account_info);
    // }}
} );
$router->map( "GET", "/admin_shark/auth_google", function() {
    
   //echo $_GET["id"];
    $client = new Google_Client();
// Enter your Client ID
$client->setClientId('97923421548-t37ap1pcck1m03kj003diap5ebm0gvbd.apps.googleusercontent.com');
// Enter your Client Secrect
$client->setClientSecret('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');
// Enter the Redirect URL
$client->setRedirectUri('https://admin.sharktankthailand.com/auth_google');

// Adding those scopes which we want to get (email & profile Information)
$client->addScope("email");
$client->addScope("profile");
if(isset($_GET["code"])){
    $token = $client->fetchAccessTokenWithAuthCode($_GET["code"]);
    if(!isset($token["error"])){
        $client->setAccessToken($token['access_token']);
        // getting profile information
        $google_oauth = new Google_Service_Oauth2($client);
        $google_account_info = $google_oauth->userinfo->get();
        
        $_SESSION["info_google"] = $google_account_info;
        // Storing data into database
        // $id = mysqli_real_escape_string($db_connection, $google_account_info->id);
        // $full_name = mysqli_real_escape_string($db_connection, trim($google_account_info->name));
        // $email = mysqli_real_escape_string($db_connection, $google_account_info->email);
        // $profile_pic = mysqli_real_escape_string($db_connection, $google_account_info->picture);

        // if($google_account_info->email == "wasin.se.mi10@gmail.com"){
          $_SESSION["id_google"] = $google_account_info->id;
          $_SESSION["verify"] = true;
          header("Location: /groups_auditionP");
        // }
        
    
    }
        else{
               header("Location: https://sharktankthailand.com");
            }
    }
else{
    header("Location: ".$client->createAuthUrl());
}
} );
function base64UrlEncode(string $data): string
{
    $base64Url = strtr(base64_encode($data), '+/', '-_');

    return rtrim($base64Url, '=');
}
function base64UrlDecode(string $base64Url): string
{
    return base64_decode(strtr($base64Url, '-_', '+/'));
}
$router->map( "GET", "/admin_shark/auth_google2", function() {
    
   //echo $_GET["id"];
    $client = new Google_Client();
// Enter your Client ID
$client->setClientId('113074999760-mbrt63gdj7kkd88rpdgkjpuf62me1ov8.apps.googleusercontent.com');
// Enter your Client Secrect
$client->setClientSecret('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');
// Enter the Redirect URL
$client->setRedirectUri('https://admin.sharktankthailand.com/auth_google2');
// Adding those scopes which we want to get (email & profile Information)

$params = base64UrlEncode('{ "date" : '."dddd".' }');
$client->setState($_GET["date"]);

$client->addScope("email");
$client->addScope("profile");
if(isset($_GET["code"])){
    $token = $client->fetchAccessTokenWithAuthCode($_GET["code"]);
    if(!isset($token["error"])){
        $client->setAccessToken($token['access_token']);
        // getting profile information
        $google_oauth = new Google_Service_Oauth2($client);
        $google_account_info = $google_oauth->userinfo->get();
        
        $_SESSION["info_google"] = $google_account_info;
        // Storing data into database
        // $id = mysqli_real_escape_string($db_connection, $google_account_info->id);
        // $full_name = mysqli_real_escape_string($db_connection, trim($google_account_info->name));
        // $email = mysqli_real_escape_string($db_connection, $google_account_info->email);
        // $profile_pic = mysqli_real_escape_string($db_connection, $google_account_info->picture);

        // if($google_account_info->email == "wasin.se.mi10@gmail.com"){
          $_SESSION["id_google"] = $google_account_info->id;
          $_SESSION["verify"] = true;
          $date_encode = $_GET["state"];
          header("Location: /audition/".$date_encode);
        // }
        // echo $_GET["state"];
    }
        else{
               header("Location: https://sharktankthailand.com");
            }
    }
else{
    // header('Location : '.$client->createAuthUrl()); 
    // echo $client->createAuthUrl();
    header("Location: ".$client->createAuthUrl());
}
} );
$router->map( "POST", "/admin_shark/verify_code/[*:encode_date]", function($encode_date) {
	$db = new sqloperation_sharktank();
    $code = $_POST["code"];
    $query = $db->get_veritycode($code);
    if($query["status"] =="success"){
        $_SESSION["verify"] = true;
        header("location: https://admin.sharktankthailand.com/audition/".$encode_date);
    }
    else{
        echo "<script>
				alert('รหัสยืนยันไม่ถูกต้อง');
				window.location.href='/verify_infoaudition/".$encode_date."'
				</script>";
    }
//         require 'vendor/autoload.php';

//     $client = new Google_Client();
// // Enter your Client ID
// $client->setClientId('97923421548-t37ap1pcck1m03kj003diap5ebm0gvbd.apps.googleusercontent.com');
// // Enter your Client Secrect
// $client->setClientSecret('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');
// // Enter the Redirect URL
// $client->setRedirectUri('https://admin.sharktankthailand.com/audition/groups');
// // Adding those scopes which we want to get (email & profile Information)
// $client->addScope("email");
// $client->addScope("profile");

// if(isset($_GET['code'])){
//     $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
//     if(!isset($token["error"])){
//         $client->setAccessToken($token['access_token']);
//         // getting profile information
//         $google_oauth = new Google_Service_Oauth2($client);
//         $google_account_info = $google_oauth->userinfo->get();
    
//         // Storing data into database
//         $id = mysqli_real_escape_string($db_connection, $google_account_info->id);
//         $full_name = mysqli_real_escape_string($db_connection, trim($google_account_info->name));
//         $email = mysqli_real_escape_string($db_connection, $google_account_info->email);
//         $profile_pic = mysqli_real_escape_string($db_connection, $google_account_info->picture);
//         print_r($google_account_info);
        // // checking user already exists or not
        // $get_user = mysqli_query($db_connection, "SELECT `google_id` FROM `users` WHERE `google_id`='$id'");
        // if(mysqli_num_rows($get_user) > 0){
        //     $_SESSION['login_id'] = $id; 
        //     header('Location: home.php');
        //     exit;
        // }
        // else{
        //     // if user not exists we will insert the user
        //     $insert = mysqli_query($db_connection, "INSERT INTO `users`(`google_id`,`name`,`email`,`profile_image`) VALUES('$id','$full_name','$email','$profile_pic')");
        //     if($insert){
        //         $_SESSION['login_id'] = $id; 
        //         header('Location: home.php');
        //         exit;
        //     }
        //     else{
        //         echo "Sign up failed!(Something went wrong).";
        //     }
        // }
    // }
    // else{
    //     header('Location: login.php');
    //     exit;
    // }
// }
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
$router->map( "GET", "/test/[*:uid_hardware]", function($uid_hardware) {
$db = new sqloperation_digital();
$info_hardware = $db->get_hardware_content($uid_hardware); 
$file="views/digital/".$uid_hardware."/".$info_hardware["file_content"];
header('Content-Type: video/mp4'); #Optional if you'll only load it from other pages
header('Accept-Ranges: bytes');
header('Content-Length:'.filesize($file));

readfile($file);

	// require __DIR__ . "/views/digital/index.html";
} );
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
function check_login_getinfo($encode_date){
	if(empty($_SESSION))
	{
		header("location: https://admin.sharktankthailand.com/verify_infoaudition/".$encode_date);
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
    // print_r($response);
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
// $router->map( "POST", "/audition/image", function() {
//      $valid_extensions = array("jpg","jpeg","png","pdf","zip","rar","heif","heic");
// 	    foreach($_FILES as $file){
//             if ($file["name"] != null) {
//                 $extension  = strtolower(pathinfo( $file["name"], PATHINFO_EXTENSION ));
//                 $filename = "DSN".uniqid() . "-" . time().".".$extension;
//                 $pathfile = "test/"."wasin";
                 
//                 if ($file["size"] > 52428800) {
//                     $response = array("status" => "error","message" => "fileupload มีขนาดใหญ่เกิน 50 mb");
//                     break;
//                 }
//                 if(!in_array(strtolower($extension), $valid_extensions)) {
//                     $response = array("status" => "error","message" => "fileupload มีชนิดไฟล์ผิดประเภทจากที่กำหนด");
//                     break;
//                 }
//                 if (!file_exists($pathfile)) {
//                     mkdir($pathfile, 0755, true);
//                 }
//                 //$file["name"] = $filename;
//                 //$filename_all[array_keys($_FILES)[$i]] = $filename;
            
//                 $dir_file = $pathfile.'/'.$filename;
//                 if(!move_uploaded_file($file['tmp_name'],$dir_file)){
//                     $response = array("status" => "error","message" => "upload file ผิดพลาด");
//                     break;
//                 }else{
//                     $response = array("status" => "upload file success","message" => "upload file success");
//                 }
            
//             }
//          $i++;
// 	}
// 	echo json_encode($response);
// } );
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
// $router->map( "GET", "/admin_shark/audition/[*:groups_id]", function($groups_id) {
// 	$db = new sqloperation_sharktank();
//     check_login_getinfo($encode_date);
// 	// $_SESSION['token'] = md5(uniqid(mt_rand(), true));
//     // if(isset($info_applicants) && $info_applicants["status"] == "waiting document")
// 	$date = base64_decode($encode_date);
// 	if(preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/",$date))
// 		{
		
// 		$infoaudition = $db->get_infoaudition_bydate($date);

// 	    require __DIR__ . "/views/sharktank/showaudition.php";
// 		}
// 		else{
// 			 header('Location: https://www.sharktankthailand.com/');
// 		}
//     // else if(isset($info_applicants) && $info_applicants["status"] == "waiting edit document"){
//     //     $info_applicant_all = $db->get_audition_all($info_applicants["id_audition"]);
//     //     $json_applicant = json_encode($info_applicant_all,JSON_UNESCAPED_UNICODE );
//     //     require __DIR__ . "/views/sharktank/audition.php";
//     // }
//     // else
//     //     header('Location: https://www.sharktankthailand.com/');
// } );
$router->map( "GET", "/admin_shark/audition/[*:encode_date]", function($encode_date) {
	$db = new sqloperation_sharktank();
    // check_login_getinfo($encode_date);
	// $_SESSION['token'] = md5(uniqid(mt_rand(), true));
    // if(isset($info_applicants) && $info_applicants["status"] == "waiting document")
	$date = base64_decode($encode_date);
	if(preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/",$date))
		{
		if(isset($_SESSION["verify"]) && $_SESSION["verify"]){
       $infoaudition_bydate = $db->get_infoaudition_bydate($date);

	    require __DIR__ . "/views/sharktank/show_appointment.php";
    }
    else{
        header('Location: /auth_google2?date='.$encode_date);
    }

		// $infoaudition_bydate = $db->get_infoaudition_bydate($date);

	    // require __DIR__ . "/views/sharktank/show_appointment.php";
		}
		else{
			 header('Location: https://www.sharktankthailand.com/');
		}
    // else if(isset($info_applicants) && $info_applicants["status"] == "waiting edit document"){
    //     $info_applicant_all = $db->get_audition_all($info_applicants["id_audition"]);
    //     $json_applicant = json_encode($info_applicant_all,JSON_UNESCAPED_UNICODE );
    //     require __DIR__ . "/views/sharktank/audition.php";
    // }
    // else
    //     header('Location: https://www.sharktankthailand.com/');
} );
$router->map( "GET", "/admin_shark/group/[*:groups_id]", function($groups_id) {
	// $db = new sqloperation_sharktank();
    // check_login_getinfo($encode_date);
	// // $_SESSION['token'] = md5(uniqid(mt_rand(), true));
    // // if(isset($info_applicants) && $info_applicants["status"] == "waiting document")
	// $date = base64_decode($encode_date);
	// if(preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/",$date))
	// 	{
         if(isset($_SESSION["verify"]) && $_SESSION["verify"]){
        $db = new sqloperation_sharktank();
		$info_audition_group = $db->get_bygroup($groups_id);
        $groups_name = $groups_id;
	    require __DIR__ . "/views/sharktank/showaudition.php";
    }
    else{
        header('Location: /auth_google');
    }
		
		// }
		// else{
		// 	 header('Location: https://www.sharktankthailand.com/');
		// }
    // else if(isset($info_applicants) && $info_applicants["status"] == "waiting edit document"){
    //     $info_applicant_all = $db->get_audition_all($info_applicants["id_audition"]);
    //     $json_applicant = json_encode($info_applicant_all,JSON_UNESCAPED_UNICODE );
    //     require __DIR__ . "/views/sharktank/audition.php";
    // }
    // else
    //     header('Location: https://www.sharktankthailand.com/');
} );
$router->map( "GET", "/admin_shark/groups_auditionP", function() {


    if(isset($_SESSION["verify"]) && $_SESSION["verify"]){
        $db = new sqloperation_sharktank();
        $date = "2022-12-22";
        $info_groups = $db->get_groups_audition();

	    require __DIR__ . "/views/sharktank/main_showaudition.php";
    }
    else{
        header('Location: /auth_google');
    }
	
    // check_login_getinfo($encode_date);
	// // $_SESSION['token'] = md5(uniqid(mt_rand(), true));
    // // if(isset($info_applicants) && $info_applicants["status"] == "waiting document")
	// $date = base64_decode($encode_date);
	// if(preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/",$date))
	// 	{
		
	// 	$infoaudition = $db->get_infoaudition_bydate($date);

	//     require __DIR__ . "/views/sharktank/showaudition.php";
	// 	}
	// 	else{
	// 		 header('Location: https://www.sharktankthailand.com/');
	// 	}
    // else if(isset($info_applicants) && $info_applicants["status"] == "waiting edit document"){
    //     $info_applicant_all = $db->get_audition_all($info_applicants["id_audition"]);
    //     $json_applicant = json_encode($info_applicant_all,JSON_UNESCAPED_UNICODE );
    //     require __DIR__ . "/views/sharktank/audition.php";
    // }
    // else
    //     header('Location: https://www.sharktankthailand.com/');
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

$router->map( "POST", "/api/sharktank-insert/[*:ref_code]", function($ref_code) {
	$headers = apache_request_headers();
	if(isset($headers["x-csrf-token"]) && isset($_SESSION['token']) && $headers["x-csrf-token"] == $_SESSION['token']){
	$db = new sqloperation_sharktank();
	$response = 0;
    $i = 0;
    $valid_extensions = array("jpg","jpeg","png","pdf","zip","rar","heif","heic","mp4","avi");
    $info_applicants = $db->get_enid($ref_code);
	if(isset($info_applicants) && $info_applicants["status"] != "pending review"){
    // if(is_uploaded_file($_FILES[array_keys($_FILES)[$i]]['tmp_name'])){
	foreach($_FILES as $key => $file){
        if (is_uploaded_file($_FILES[array_keys($_FILES)[$i]]['tmp_name'])) {
            $extension  = strtolower(pathinfo( $file["name"], PATHINFO_EXTENSION ));
            $filename = "SS4".uniqid() . "-" . time().".".$extension;
            $pathfile = "sharktank_fileupload/".$info_applicants["id_audition"];
            if ($file["size"] > 26214400  && $key != "financial_statements") {
                $response = array("status" => "error","message" => "ไฟล์แนบ : ".$file["name"]." มีขนาดใหญ่เกิน 25 mb");
                break;
            }
            if(!in_array(strtolower($extension), $valid_extensions)) {
                $response = array("status" => "error","message" => "fileupload มีชนิดไฟล์ผิดประเภทจากที่กำหนด");
                break;
            }
		    if (!file_exists($pathfile)) {
			    mkdir($pathfile, 0755, true);
		    }
            //$file["name"] = $filename;
            //$filename_all[array_keys($_FILES)[$i]] = $filename;
           
		    $dir_file = $pathfile.'/'.$filename;
	        if(!move_uploaded_file($file['tmp_name'],$dir_file)){
		        $response = (isset($response["status"]) ? $response : array("status" => "error","message" => "upload file ผิดพลาด"));
                break;
	        }else{
	            $response = array("status" => "upload file success","message" => "upload file success");
            }
            $_FILES[array_keys($_FILES)[$i]]["name"] = $filename;
        }
        else{
            $_FILES[array_keys($_FILES)[$i]]["name"] = $_POST[array_keys($_FILES)[$i]."_name"];
            $response = array("status" => "upload file success","message" => "upload file success");
        }
         $i++;
	}
	if($response["status"] == "upload file success"){
        if($info_applicants["status"] == "waiting edit document")
            $db->edit_infoaudition($_POST,$_FILES,$info_applicants["id_audition"]);
        else
            $db->insert_infoaudition($_POST,$_FILES,$info_applicants["id_audition"]);
        $db->update_infoaudition('',$ref_code,'waiting document');
		$response = array("status" => "success","message" => "insert data success");
	}
    else
        $response = (isset($response["status"]) ? $response : array("status" => "error","message" => "upload file ผิดพลาด"));
    }
    else if($info_applicants["status"] == "waiting edit document")
    {
        $_FILES["company_certificate"]["name"] = $_POST["company_certificate_name"];
        $_FILES["shareholders"]["name"] =  $_POST["shareholders_name"];
        $_FILES["financial_statements"]["name"] = $_POST["financial_statements_name"];
        $_FILES["business_model"]["name"] = $_POST["business_model_name"];
        $_FILES["business_plan"]["name"] = $_POST["business_plan_name"];
        $_FILES["pitch_deck"]["name"] = $_POST["pitch_deck_name"];
        $_FILES["entrepreneur_idcard"]["name"] = $_POST["entrepreneur_idcard_name"];
        $_FILES["entrepreneur_picture"]["name"] = $_POST["entrepreneur_picture_name"];
        $_FILES["equipment_file"]["name"] = $_POST["equipment_file_name"];

        $db->edit_infoaudition($_POST,$_FILES,$info_applicants["id_audition"]);
        $db->update_infoaudition('',$ref_code,'waiting document');
		$response = array("status" => "success","message" => "update data success");
    }
    else
        $response = (isset($response["status"]) ? $response : array("status" => "error","message" => "upload file ผิดพลาด"));
}
   else{
        $response = array("status" => "error","message" => "no key");
    }
   echo json_encode($response,JSON_UNESCAPED_UNICODE );
// }
// else{
// 	 echo json_encode(array("status" => "error","message" => "key not match"),JSON_UNESCAPED_UNICODE );
// }
} );
// function isImage($image){
//     $extension = pathinfo($image, PATHINFO_EXTENSION);
//     $imgExtArr = ['jpg', 'jpeg', 'png'];
//     if(in_array($extension, $imgExtArr)){
//         return true;
//     }
//     return false;
// }
$router->map( "POST", "/admin_shark/api/sharktank-update", function() {
	$db = new sqloperation_sharktank();
	$response = 0;
    $id = $_POST["id"];
    $status = $_POST["status"];
    $ref_code = (isset($_POST["ref_code"]) ? $_POST["ref_code"] : gencode(10));
	$info_en = $db->update_infoaudition($id,$ref_code,$status);
 
    echo json_encode(array("status" => "success","data" => $info_en,"ref_code" => $ref_code));

} );
$router->map( "POST", "/admin_shark/api/sharktank-update/infoaudition", function() {
	$db = new sqloperation_sharktank();
	$response = 0;
    $investment = $_POST["investment"];
    $en_id = $_POST["en_id"];
    $share = $_POST["share"];
    $business_name = $_POST["business_name"];
    // $ref_code = (isset($_POST["ref_code"]) ? $_POST["ref_code"] : gencode(10));
	$info_en = $db->edit_infoaudition_myself($en_id,$investment,$share,$business_name);
 
    echo json_encode(array("status" => "success"));

} );
$router->map( "POST", "/admin_shark/api/sharktank-update/sale_chanel", function() {
	$db = new sqloperation_sharktank();
	$response = 0;
    $data = $_POST;
    // $ref_code = (isset($_POST["ref_code"]) ? $_POST["ref_code"] : gencode(10));
	$info_en = $db->edit_infoaudition_salechanel($data);
 
    echo json_encode(array("status" => "success"));

} );
$router->map( "POST", "/admin_shark/api/sharktank-update/picture", function() {
	$db = new sqloperation_sharktank();
	$response = 0;
    $valid_extensions = array("jpg","jpeg","png");
    $en_id = $_POST["id_en"];
    $response = 0;
    $i = 0;
    foreach($_FILES as $key => $file){
        if (is_uploaded_file($_FILES[array_keys($_FILES)[$i]]['tmp_name'])) {
            $extension  = strtolower(pathinfo( $file["name"], PATHINFO_EXTENSION ));
            $filename = "SS4".uniqid() . "-" . time().".".$extension;
            $pathfile = "sharktank_fileupload/".$en_id;
            // if ($file["size"] > 26214400  && $key != "financial_statements") {
            //     $response = array("status" => "error","message" => "ไฟล์แนบ : ".$file["name"]." มีขนาดใหญ่เกิน 25 mb");
            //     break;
            // }
            if(!in_array(strtolower($extension), $valid_extensions)) {
                $response = array("status" => "error","message" => "fileupload มีชนิดไฟล์ผิดประเภทจากที่กำหนด");
                break;
            }
		    if (!file_exists($pathfile)) {
			    mkdir($pathfile, 0755, true);
		    }
            //$file["name"] = $filename;
            //$filename_all[array_keys($_FILES)[$i]] = $filename;
           
		    $dir_file = $pathfile.'/'.$filename;
	        if(!move_uploaded_file($file['tmp_name'],$dir_file)){
		        $response = (isset($response["status"]) ? $response : array("status" => "error","message" => "upload file ผิดพลาด"));
                break;
	        }else{
	            $response = array("status" => "upload file success","message" => "upload file success");
            }
            $_FILES[array_keys($_FILES)[$i]]["name"] = $filename;
        }
        else{
            $_FILES[array_keys($_FILES)[$i]]["name"] = $_POST[array_keys($_FILES)[$i]."_name"];
            $response = array("status" => "upload file success","message" => "upload file success");
        }
         $i++;
	}
    if($response["status"] == "upload file success"){
        $db->update_picture($_FILES["entrepreneur_picture"]["name"],$en_id);
		$response = array("status" => "success","message" => "insert data success");
	}
    else
        $response = (isset($response["status"]) ? $response : array("status" => "error","message" => "upload file ผิดพลาด"));
    
    // $ref_code = (isset($_POST["ref_code"]) ? $_POST["ref_code"] : gencode(10));
	// $info_en = $db->edit_infoaudition_salechanel($data);
    echo json_encode($response,JSON_UNESCAPED_UNICODE );
    // echo json_encode(array("status" => "success"));

} );


$router->map( "POST", "/admin_shark/api/sharktank-insert/appointment", function() {
	$db = new sqloperation_sharktank();
	$response = 0;
    $en_id = $_POST["en_id"];
    $date = $_POST["date"];
    $info_status = array();
    // $status = $_POST["status"];
    // $ref_code = (isset($_POST["ref_code"]) ? $_POST["ref_code"] : gencode(10));
    foreach($en_id as $id){
	    array_push($info_status,$db->insert_appointment($id,$date));
    }
    // print_r($info_status);
    echo json_encode(array("status" => "success","data" => $info_status));

} );
// $router->map( "POST", "/admin_shark/api/sharktank-insert/into-appointment", function() {
// 	$db = new sqloperation_sharktank();
// 	$response = 0;
//     $en_id = $_POST["en_id"];
//     $date = $_POST["date"];
//     $info_status = array();
//     // $status = $_POST["status"];
//     // $ref_code = (isset($_POST["ref_code"]) ? $_POST["ref_code"] : gencode(10));
//     foreach($en_id as $id){
// 	    array_push($info_status,$db->insert_appointment($id,$date));
//     }
//     // print_r($info_status);
//     echo json_encode(array("status" => "success","data" => $info_status));

// } );
$router->map( "POST", "/admin_shark/api/sharktank-update/appointment", function() {
	$db = new sqloperation_sharktank();
	$response = 0;
    $id = $_POST["id"];
    $en_id = $_POST["en_id"];
    $date = $_POST["date"];
	$info_status = $db->update_appointment($id,$en_id,$date);
    echo json_encode(array("status" => "success","data" => $info_status));

} );
$router->map( "POST", "/admin_shark/api/sharktank-update/group", function() {
	$db = new sqloperation_sharktank();
	$response = 0;
    $after_en_id = $_POST["after_en_id"];
    $before_en_id = $_POST["before_en_id"];
    $group_id = $_POST["group_id"];
	$info_status = $db->edit_group($group_id,$before_en_id,$after_en_id);
    echo json_encode(array("status" => "success","data" => $info_status),JSON_UNESCAPED_UNICODE );

} );
$router->map( "POST", "/admin_shark/api/sharktank-delete/enid_group", function() {
	$db = new sqloperation_sharktank();
	$response = 0;
    $en_id = $_POST["en_id"];
	$info_status = $db->delete_enid_group($en_id);
    echo json_encode($info_status,JSON_UNESCAPED_UNICODE );

} );
$router->map( "POST", "/admin_shark/api/sharktank-delete/enid_appointment", function() {
	$db = new sqloperation_sharktank();
	$response = 0;
    $en_id = $_POST["en_id"];
	$info_status = $db->delete_enid_appointment($en_id);
    echo json_encode($info_status,JSON_UNESCAPED_UNICODE );

} );
$router->map( "POST", "/admin_shark/api/sharktank-delete/date_appointment", function() {
	$db = new sqloperation_sharktank();
	$response = 0;
    $date = $_POST["date"];
	$info_status = $db->delete_date_appointment($date);
    echo json_encode($info_status,JSON_UNESCAPED_UNICODE );

} );
$router->map( "POST", "/admin_shark/api/sharktank-insert/group", function() {
	$db = new sqloperation_sharktank();
	$response = 0;
    // print_r($_POST["en_id"]);
    // $en_idarray = json_decode($_POST["en_id"],true);
    $en_idarray = $_POST["en_id"];
    $en_id = array_filter($en_idarray);
    $group_name = $_POST["group_name"];
    $info_status = array();
    // $status = $_POST["status"];
    // $ref_code = (isset($_POST["ref_code"]) ? $_POST["ref_code"] : gencode(10));
    // print_r($en_id);
    $list_enid = "'".implode("','",$en_id)."'";
    $checklist = $db->check_group($list_enid);
    
    $filteredArray = array_filter(
    $checklist, 
    function($val){ 
      return $val["status"] === 'error';
   });
   if(empty($filteredArray)){
    $info_group =  $db->insert_group($list_enid,$group_name);


    if($info_group["status"] == "success"){
    foreach($en_id as $id){
	     array_push($info_status,$db->update_group($id,$info_group["group_id"]));
    }

    // print_r($info_status);
    echo json_encode(array("status" => "success","data" => $info_status));
    }
    else
        echo json_encode(array("status" => "error","message" => $info_group["message"] ),JSON_UNESCAPED_UNICODE );
   }
else{
    echo json_encode(array("status" => "error","message" => "ไม่สามารถสร้างกลุ่มได้ เนื่องจากมีผู้ประกอบการในรายการมีกลุ่มแล้ว" ),JSON_UNESCAPED_UNICODE ); //โชวคนที่มีกลุ่มแล้ว
}

} );
$router->map( "POST", "/admin_shark/api/sharktank-insert/rate", function() {
	$db = new sqloperation_sharktank();
	$response = 0;
//     $en_idarray = $_POST["en_id"];
//     $en_id = array_filter($en_idarray);
//     $group_name = $_POST["group_name"];
//     $info_status = array();
//     // $status = $_POST["status"];
//     // $ref_code = (isset($_POST["ref_code"]) ? $_POST["ref_code"] : gencode(10));
//     // print_r($en_id);
//     $list_enid = "'".implode("','",$en_id)."'";
//     $checklist = $db->check_group($list_enid);
    
//     $filteredArray = array_filter(
//     $checklist, 
//     function($val){ 
//       return $val["status"] === 'error';
//    });
//    if(empty($filteredArray)){
    // print_r($_POST);
    $info_rate = $_POST;
    $response_insert =  $db->insert_rate($info_rate);


    if($response_insert["status"] == "success"){
        echo json_encode(array("status" => "success","message" => $response_insert["message"] ),JSON_UNESCAPED_UNICODE );
    }
    else
        echo json_encode(array("status" => "error","message" => $response_insert["message"] ),JSON_UNESCAPED_UNICODE );
   
} );
$router->map( "POST", "/admin_shark/api/sharktank-insert/into_group", function() {
	$db = new sqloperation_sharktank();
	$response = 0;
    // print_r($_POST["en_id"]);
    // $en_idarray = json_decode($_POST["en_id"],true);
    $en_idarray = $_POST["en_id"];
    $group_id = $_POST["group_id"];
    $en_id = array_filter($en_idarray);
    $info_status = array();
    // $status = $_POST["status"];
    // $ref_code = (isset($_POST["ref_code"]) ? $_POST["ref_code"] : gencode(10));
    // print_r($en_id);
    $list_enid = "'".implode("','",$en_id)."'";
    $checklist = $db->check_group($list_enid);
    
    $filteredArray = array_filter(
    $checklist, 
    function($val){ 
      return $val["status"] === 'error';
   });
   if(empty($filteredArray)){
    // $info_group =  $db->insert_group($list_enid,$group_name);


    // if($info_group["status"] == "success"){
    foreach($en_id as $id){
	     array_push($info_status,$db->update_group($id,$group_id));
    }
    // print_r($info_status);
    echo json_encode(array("status" => "success","data" => $info_status),JSON_UNESCAPED_UNICODE);
    // }
    // else
    //     echo json_encode(array("status" => "error","message" => $info_group["message"] ),JSON_UNESCAPED_UNICODE );
   }
else{
    echo json_encode(array("status" => "error","message" => "ไม่สามารถสร้างกลุ่มได้ เนื่องจากมีผู้ประกอบการในรายการมีกลุ่มแล้ว" ),JSON_UNESCAPED_UNICODE ); //โชวคนที่มีกลุ่มแล้ว
}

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
    ini_set("memory_limit","200M");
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
    'default_fint_size' => 18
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
  
$ref_code = (isset($_POST["ref_code"]) ? $_POST["ref_code"] : '');
$email = $_POST["email"];
$remark = (isset($_POST["remark"]) ? '*กรุณาแก้ไขข้อมูลดังนี้ : '.$_POST["remark"] : '');
$content_to_entrepreneur = 'เรียน ท่านผู้ประกอบการทุกท่าน <br><br>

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

เอกสารที่ท่านผู้ประกอบการจะต้องกรอกข้อมูล พร้อมแนบเอกสารประกอบมีดังนี้<br>
1.     ชุดใบสมัคร (กรอกข้อมูลให้ครบถ้วนถูกต้อง)<br>
2.     แนบเอกสารประกอบ<br>
• หนังสือรับรองบริษัทฯ / ใบรับรองพาณิชย์<br>
• งบการเงิน  <br>
• บอจ.5<br>
• สำเนาบัตรประชาชน<br>
• Business Model <br>
• Business Plan <br>
• Pitch Deck<br>
***รบกวนกรอกข้อมูลและส่งกลับภายใน 15 วัน <br><br>';

$content_doc_submited = "เรียน ผู้ประกอบการ <br><br>

ทางทีมได้รับข้อมูลและเอกสารการสมัครเรียบร้อย และจะมีการพิจารณาจากคณะกรรมการของทางรายการฯ เพื่อคัดเลือกเข้าสู่รอบออดิชั่น หากผ่านการคัดเลือกทางทีมงานจะติดต่อกลับอีกครั้งค่ะ
<br><br>
ขอบคุณค่ะ";

$content = ($_POST["status"] == "request document" || $_POST["status"] == "edit document" ? $content_to_entrepreneur : $content_doc_submited);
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
'.$content.'
 <br><br>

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
    $subject = ($_POST["status"] == "document submitted" ? "ยืนยันการส่งเอกสารสมัครเข้าร่วมรายการ Shark Tank Thailand" : (isset($_POST["remark"]) ? "ขอแจ้งให้ผู้ประกอบการแก้ไขข้อมูลการลงทะเบียนเข้าร่วมรายการ Shark Tank Thailand" : "กรอกใบสมัคร Shark Tank Thailand และส่งเอกสารประกอบ")); 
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





$router->map( "POST", "/admin_shark/sendmail/director", function() {
	$db = new sqloperation_sharktank();
  
$code = uniqid();
$date = $_POST["date"];
$content = 'เรียน ท่านกรรมการผู้คัดเลือกผู้เข้าแข่งขันรายการรอบ final <br><br>

ทางทีมงานขออนุญาตส่งลิงก์การเข้าดูข้อมูลผู้เข้ารับการออดิชั่นประจำวันที่ 27/12/2565 (link : https://admin.sharktankthailand.com/audition/'.$date.') <br>

โดยในครั้งแรกเมื่อเปิดลิงก์ กรุณาใส่รหัส : <b style="color:red">'.$code. '</b> เพื่อเป็นการยืนยันตัวตนในการเข้าถึงข้อมูลผู้ประกอบการ <br>

ขอบคุณค่ะ';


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
'.$content.'
 <br><br>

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
    $subject = "ลิงก์สำหรับเข้าถึงข้อมูลผู้ประกอบการในวันที่ 27/12/2565"; 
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
    $mail->addAddress("wasin.se.flutter@gmail.com", 'กรรมการ'); 

    $mail->isHTML(true);                                  
    $mail->Subject  =  $subject;      
	$mail->Body = $body;

    $mail->send();

    $db->create_verifycode($code);
    $response = array("status" => "success","message" => "create code success");
    echo $response;
} catch (Exception $e) {
    $status_mail = array("status" => "error","message" => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
    echo $status_mail;
}

// if($status_mail["status"] == "success"){
//     $db->create_verifycode($code);
//     $response = array("status" => "success","message" => "create code success");
// }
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
$router->map( "POST", "/modal/view-audition-appointment", function() {
	$db = new sqloperation_sharktank();
	require __DIR__ . "/views/modal/view_appointment.php";
});
$router->map( "GET", "/modal/view-audition-appointment", function() {
	$db = new sqloperation_sharktank();
	require __DIR__ . "/views/modal/view_appointment.php";
});
$router->map( "POST", "/modal/edit-audition-appointment", function() {
	$db = new sqloperation_sharktank();
	require __DIR__ . "/views/modal/edit-appointment.php";
});
$router->map( "GET", "/modal/add_group", function() {
	$db = new sqloperation_sharktank();
	require __DIR__ . "/views/modal/add-group.php";
});
$router->map( "POST", "/modal/add_rate", function() {
	$db = new sqloperation_sharktank();
	require __DIR__ . "/views/modal/add_rate.php";
});
$router->map( "POST", "/modal/view_group", function() {
	$db = new sqloperation_sharktank();
	require __DIR__ . "/views/modal/view-group.php";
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
$router->map( "GET", "/payment", function() {
	//$table = $brand.'_'.$year;
	$db = new sqloperation();
	if(isset($_SESSION["emp_id"]) && $_SESSION["status"] == "Register")
		echo "<script>alert('กรุณาเปลี่ยนรหัสผ่าน'); window.location = '/register';</script>";
	else
		require __DIR__ . "/views/sales/payment.php";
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
		  $arr = array('status' => "success",'filename' => date("Y-m-d").'/'.$filename,'pathfile' => date("Y-m-d").'/'.$filename);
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
