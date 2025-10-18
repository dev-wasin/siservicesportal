<?php

class sqloperation_digital {

  private $consql;
  private $employee;
  private $checkin;
  private $absence;
  private $approver;
  function __construct() {
    $servername = "dbsql";
    $username = "sa";
    $password = "Wincom2564D1";
    $database = "db_digital_signage";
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
     //-------------------------------digital-------------------------------------------------//

 function get_hardware_content($hwid)
    {
    $result = $this->consql->prepare("exec getinfo_hwid ?");
      $result->bindParam(1, $hwid);
      $result->execute();
      $array = $result->fetch(PDO::FETCH_ASSOC);
      return $array;
    }
  }
?>
