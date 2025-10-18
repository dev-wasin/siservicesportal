<?php

class sqloperation_mssql {

  private $consql;
  private $employee;
  private $checkin;
  private $absence;
  private $approver;
  function __construct() {
    $servername = "dbsql";
    $username = "sa";
    $password = "Wincom2564D1";
    $database = "db_customer_pos";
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

    function getdata_payment($id_customer){
       $result = $this->consql->prepare("exec select_payment ?");
      $result->bindParam(1, $id_customer);
      $result->execute();
      return $result;
    }
    function getdata_customer($id_customer){
      $result = $this->consql->prepare("exec get_customer ?");
      $result->bindParam(1, $id_customer);
      $result->execute();
      $array = $result->fetch(PDO::FETCH_ASSOC);
      return $array;
    }
    function  getdata_customer_tsd($id_customer){
      $result = $this->consql->prepare("exec get_customer_tsd ?");
      $result->bindParam(1, $id_customer);
      $result->execute();
      $array = $result->fetch(PDO::FETCH_ASSOC);
      return $array;
    }
    function getdata_tretment_tsd($id_customer){
      $result = $this->consql->prepare("exec get_customer_treatment_tsd ?");
      $result->bindParam(1, $id_customer);
      $result->execute();
      return $result;
    }
function getdata_history($id_customer){
      $result = $this->consql->prepare("exec get_history ?");
      $result->bindParam(1, $id_customer);
      $result->execute();
      return $result;
    }
    function getdata_tretment_balace($id_customer){
      $result = $this->consql->prepare("exec get_tre_bal ?");
      $result->bindParam(1, $id_customer);
      $result->execute();
      return $result;
    }
      function getdata_payment_black($id_customer){
      $result = $this->consql->prepare("exec get_payment_black ?");
      $result->bindParam(1, $id_customer);
      $result->execute();
      return $result;
    }
   function getdata_treatment_ksc($id_customer){
      $result = $this->consql->prepare("exec SP_contract_item_ksc ?");
      $result->bindParam(1, $id_customer);
      $result->execute();
      return $result;
    }
    function update_remark($contract_id,$remark)
    {
      $result = $this->consql->prepare("exec update_remark_ksc :remark , :contract_id");
      $result->execute(array(
    ':remark' =>  $remark,
    ':contract_id' => $contract_id,
));
      return $result;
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
    }
     //-------------------------------service online-------------------------------------------------//
  }
?>
