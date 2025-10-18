<?php

class sqloperation_admin {

  private $consql;
  private $employee;
  private $checkin;
  private $absence;
  private $approver;
  function __construct() {
    $servername = "dbsql";
    $username = "sa";
    $password = "Wincom2564D1";
    $database = "db_admin";
    try {
        $conn = new PDO( "sqlsrv:Server=$servername;Database=$database", $username, $password);
        // set the PDO error mode to exception
        $conn->query("SET NOCOUNT ON");
        $conn->setAttribute(PDO::SQLSRV_ATTR_ENCODING, PDO::SQLSRV_ENCODING_UTF8);
        $this->consql = $conn;
      } catch(Exception $e){
	die(print_r($e->getMessage()));
}
  }
    //-------------------------------info admin-------------------------------------------------//
    function update_state_admin($state,$emp_id){
      //  $table = $table."_employee";
        $sql = "UPDATE tbl_admin_system SET status = '$state' WHERE id_emp = '$emp_id'";
        $result = $this->consql->query($sql);
        return $result;
    }
     //-------------------------------info admin-------------------------------------------------//
  }
?>
