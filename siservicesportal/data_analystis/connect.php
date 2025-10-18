<?php

class sqloperation2 {

  private $consql;
  private $employee;
  private $checkin;
  private $absence;
  private $approver;
  function __construct() {
    $servername = "192.168.10.90,1401";
    $username = "sa";
    $password = "Wincom2564D1";
    $database = "db_pos";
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

    function getdata($method,$value1,$value2){
      $result = $this->consql->prepare("exec select_data_all ?, ?, ?");
      $result->bindParam(1, $method,PDO::PARAM_STR);
      $result->bindParam(2, $value1,PDO::PARAM_STR);
      $result->bindParam(3, $value2,PDO::PARAM_STR);
      $result->execute();
      return $result;
    }
    function getdata_bycon($method){
      $result = $this->consql->prepare("exec select_data ?");
      $result->bindParam(1, $method);
      $result->execute();
      return $result;
    }

   function getsales_branch(){
        $sql = "SELECT branch as name ,[branch/per] as y,sales as drilldown FROM top_sales_by_branch";
        $result = $this->consql->query($sql);
         $array = $result->fetchAll(PDO::FETCH_ASSOC);
        return $array;
    }
    function getsales_treatment(){
        $sql = "SELECT service_name as name ,[service_per] as y,service_id as drilldown FROM top_sales_by_treatment";
        $result = $this->consql->query($sql);
         $array = $result->fetchAll(PDO::FETCH_ASSOC);
        return $array;
    }
     function getsales_infodashborad(){
        $sql = "SELECT [topic],[total_sale] FROM [db_pos].[dbo].[info_dashboard]";
        $result = $this->consql->query($sql);
        $arr = $result->fetchAll(PDO::FETCH_ASSOC);
        $array = array_column( $arr, 'total_sale','topic');
        return $array;
    }
     function getsales_mouth(){
        $sql = "SELECT [Month],[Total_Sales] FROM [db_pos].[dbo].[top_sales_month]";
        $result = $this->consql->query($sql);
        $array = $result->fetchAll(PDO::FETCH_ASSOC);
        return $array;
    }
 function getsales_target2022(){
        $sql = "SELECT TOP (1000) [branch],[sales],[target] FROM [db_pos].[dbo].[sales_target_2022] order by sales desc";
        $result = $this->consql->query($sql);
        $array = $result->fetchAll(PDO::FETCH_ASSOC);
        return $array;
    }
     function getcontact_listing(){
        $sql = "SELECT [date],[branch],[contract_id],[service_id],[service_name],[service_type],[customer_name],[total] FROM [db_pos].[dbo].[data_pos]";
        $result = $this->consql->query($sql);
        $array = $result->fetchAll(PDO::FETCH_ASSOC);
        return $array;
    }
     function getcustomer_sales(){
        $sql = "SELECT [customer_id],[customer_name],[sales],status FROM [db_pos].[dbo].[customer_payment_daily]";
        $result = $this->consql->query($sql);
        $array = $result->fetchAll(PDO::FETCH_ASSOC);
        return $array;
    }
     function getactual_target(){
        $sql = "SELECT [name_sales] as name,[per] as y,sales as drilldown FROM [db_pos].[dbo].[actual_traget(2022)]";
        $result = $this->consql->query($sql);
        $array = $result->fetchAll(PDO::FETCH_ASSOC);
        return $array;
    }
     function getservice_top(){
        $sql = "SELECT [service_type],[sales] FROM [db_pos].[dbo].[top5_type_service] ORDER BY sales DESC";
        $result = $this->consql->query($sql);
        $array = $result->fetchAll(PDO::FETCH_ASSOC);
        return $array;
    }
      function getservice_top5(){
        $sql = "SELECT [service_id]
      ,[service_name]
      ,[sales]
  FROM [db_pos].[dbo].[best_service_top5]";
        $result = $this->consql->query($sql);
        $array = $result->fetchAll(PDO::FETCH_ASSOC);
        return $array;
    }
       function getpackege_top5(){
        $sql = "SELECT  [id_promotion]
      ,[packagename]
      ,[sales]
  FROM [db_pos].[dbo].[best_packege_top5]";
        $result = $this->consql->query($sql);
        $array = $result->fetchAll(PDO::FETCH_ASSOC);
        return $array;
    }
      function getdaily_sales(){
        // $sql = "SELECT SUBSTRING(convert(varchar, [date], 103), 1, 2) as date
        // ,[sum]
        // FROM [db_pos].[dbo].[daily_sales(set)]  
        $sql = "SELECT [id_date],
          SUBSTRING(convert(varchar,a.[date] , 103), 1, 2) as date
	        ,isnull(b.sum,0) as sum
          FROM [db_pos].[dbo].[date_compare] a FULL OUTER JOIN [db_pos].[dbo].[daily_sales(set)] b on a.date = b.date order by date asc";
        $result = $this->consql->query($sql);
        $array = $result->fetchAll(PDO::FETCH_ASSOC);
        return $array;
    }
  }
?>
