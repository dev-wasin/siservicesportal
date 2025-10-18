<?php

class sqloperation_service {

  private $consql;
  private $employee;
  private $checkin;
  private $absence;
  private $approver;
  function __construct() {
    $servername = "dbsql";
    $username = "sa";
    $password = "Wincom2564D1";
    $database = "db_service_online";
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
    //-------------------------------service online-------------------------------------------------//
 function get_infoservice()
    {
    $sql = "SELECT * FROM [db_service_online].[dbo].[get_service]";
    $result = $this->consql->query($sql);
    return $result;
    }
     function get_full_infoservice($ref_code)
    {
       $result = $this->consql->prepare("exec getfull_service ?");
      $result->bindParam(1, $ref_code);
      $result->execute();
      $array = $result->fetch(PDO::FETCH_ASSOC);
      return $array;
    }
     //-------------------------------service online-------------------------------------------------//
  }
?>
