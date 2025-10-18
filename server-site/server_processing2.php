<?php

/*
 * DataTables example server-side processing script.
 *
 * Please note that this script is intentionally extremely simple to show how
 * server-side processing can be implemented, and probably shouldn't be used as
 * the basis for a large complex system. It is suitable for simple use cases as
 * for learning.
 *
 * See http://datatables.net/usage/server-side for full details on the server-
 * side processing requirements of DataTables.
 *
 * @license MIT - http://datatables.net/license_mit
 */

/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * Easy set variables
 */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// DB table to use
$table = ($_POST["brand"]=="suc") ? 'customer_all(detail)' : 'customer_tsd';

// echo $table;
// Table's primary key
$primaryKey = 'customerid';

// Array of database columns which should be read and sent back to DataTables.
// The `db` parameter represents the column name in the database, while the `dt`
// parameter represents the DataTables column identifier. In this case simple
// indexes
$columns = array(
	array( 'db' => 'customerid', 'dt' => 0 ),
	array( 'db' => 'ref_code', 'dt' => 1 ),
	 
	array( 'db' => 'customer_name',  'dt' => 2 ),
	array( 'db' => 'branch',  'dt' => 3 ),
	array( 'db' => 'RegisterDate',  'dt' => 4 ),
	// array(
	// 	'db'        => 'RegisterDate',
	// 	'dt'        => 2,
	// 	'formatter' => function( $d, $row ) {
	// 		return date( 'Y-m-d', strtotime($d));
	// 	}
	// ),
	array( 'db' => 'CustomerType',  'dt' => 5 ),
	// array( 'db' => 'CustomerType',  'dt' => 4 ),
	//array( "defaultContent: <button  type='button' class='btn btn-info'>ดูรายละเอียด</button>",  'dt' => 5 ),
);

// SQL server connection information
$sql_details = array(
	'user' => 'sa',
	'pass' => 'Wincom2564D1',
	'db'   => 'db_customer_pos',
	'host' => '192.168.10.90,1401'
);


/* * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *
 * If you just want to use the basic configuration for DataTables with PHP
 * server-side, there is no need to edit below this line.
 */

require( 'ssp.class.php' );
echo json_encode(
	SSP::simple( $_POST, $sql_details, $table, $primaryKey, $columns),JSON_UNESCAPED_UNICODE 
);

