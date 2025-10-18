<?php
use AltoRouter as Router;

require __DIR__.'/vendor/autoload.php';

$router = new Router();

$router->setBasePath('/admin_report');

$actual_link = "http://$_SERVER[HTTP_HOST]/admin_report";
// echo $actual_link;
$router->map( "GET", "/", function() {
	require __DIR__ . "/views/login/login.php";
} );

$router->map( "POST", "/check", function() {
	require __DIR__ . "/backend/check-login.php";
} );

$router->map( "GET", "/service/dbconfig", function() {
	require __DIR__ . "/backend/dbconfig/config.php";
} );

$router->map( "POST", "service/encrypt", function() {
	require __DIR__ . "/backend/class/Marine_AES-Encrypt.php";
} );

$router->map( "GET", "/data-pos/[*:site]/[*:table]/", function( $site,$table ) {

	$actual_link = "http://$_SERVER[HTTP_HOST]/admin_report";
	if($site == "annual")
		require __DIR__ . "/report/data-pos.php";
	else if($site == "small")
		require __DIR__ . "/report/data-pos-small.php";
	else if($site == "customer")
		require __DIR__ . "/report/data-pos-cus.php";
	if($site == "annual-report")
		require __DIR__ . "/backend/export_summarize.php";
	else if($site == "small-report")
		require __DIR__ . "/backend/export_site.php";
	else if($site == "customer-report")
		require __DIR__ . "/backend/export_history.php";
	else
		require __DIR__ . "/views/error/404.html";
	//Alert::success('Congrats', 'You\'ve Successfully Registered');
  } );
$router->map( "GET", "/report-summarize/[a:site]/[*:table]/", function() {
	require __DIR__ . "/backend/export_summarize.php";
  } );
$router->map( "POST", "/report-site", function() {
	require __DIR__ . "/backend/export_site.php";
  } );
$router->map( "POST", "/report-history", function() {
	require __DIR__ . "/backend/export_history.php";
  } );
  
$router->map( "GET", "/admin", function() {
	require __DIR__ . "/views/admin/dashboard.php";
} );
$router->map( "GET", "/sales", function() {
	require __DIR__ . "/views/sales/dashboard.php";
} );
$router->map( "POST", "/new-note", function() {
  echo "หน้าบันทึกโน้ต";
} );



$match = $router->match();

if( is_array( $match ) && is_callable( $match['target'] ) ) {
  // เรียก callback เพื่อดึงหน้าที่ต้องการมาแสดง
  call_user_func_array( $match['target'], $match['params'] );
} else {
  // แสดงหน้า 404
  require __DIR__ . "/views/error/404.html";
}