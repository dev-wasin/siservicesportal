<?php

class sqloperation_sharktank {

  private $consql;
  private $employee;
  private $checkin;
  private $absence;
  private $approver;
  function __construct() {
    $servername = "dbsql";
    $username = "sa";
    $password = "Wincom2564D1";
    $database = "db_sharktank";
    try {
        $conn = new PDO( "sqlsrv:Server=$servername;Database=$database", $username, $password);
        // set the PDO error mode to exception
        $conn->query("SET NOCOUNT ON");
        $conn->setAttribute(PDO::SQLSRV_ATTR_ENCODING, PDO::SQLSRV_ENCODING_UTF8);
        // $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        // $conn->setAttribute(PDO::ATTR_STRINGIFY_FETCHES, false);
        $this->consql = $conn;
      } catch(Exception $e){
	die(print_r($e->getMessage()));
}
  }
     //-------------------------------sharktank thailand-------------------------------------------------//
 function get_applicants()
    {
    $sql = "SELECT * FROM [dbo].[table_applicants]";
    $result = $this->consql->query($sql);
    return $result;
    }
    function get_applicants_age()
    {
    $sql = "SELECT [entrepreneur_age],[num] FROM [dbo].[entrepreneur_age]";
    $result = $this->consql->query($sql);
    $result = $result->fetchAll(PDO::FETCH_ASSOC);
    return $result;
    }
     function get_approved()
    {
    $sql = "SELECT * FROM [dbo].[table_approved]";
    $result = $this->consql->query($sql);
    return $result;
    }
      function get_noneaudition()
    {
    $sql = "SELECT * FROM [dbo].[get_noneaudition]";
    $result = $this->consql->query($sql);
    return $result;
    }
    
     function get_nonegroup()
    {
    $sql = "SELECT * FROM [dbo].[info_nonegroup]";
    $result = $this->consql->query($sql);
    return $result;
    }
      function get_audition_all($id)
    {
     $result = $this->consql->prepare("exec get_audition_detail ?");
      $result->bindParam(1, $id);
      $result->execute();
      $array = $result->fetch(PDO::FETCH_ASSOC);
      return $array;
    }
 function get_applicant_all($id)
    {
       $result = $this->consql->prepare("exec get_applicant_detail ?");
      $result->bindParam(1, $id);
      $result->execute();
      $array = $result->fetch(PDO::FETCH_ASSOC);
      return $array;
    }
     function get_enid($ref_code)
    {
        
       $result = $this->consql->prepare("exec get_enid ?");
      $result->bindParam(1, $ref_code);
      $result->execute();
      $array = $result->fetch(PDO::FETCH_ASSOC);
      return $array;
    }
     function update_infoaudition($id,$ref_code,$status)
    {
        $result = $this->consql->prepare("exec update_applicant ? , ? , ?");
        $result->bindParam(1,$id, PDO::PARAM_STR);
        $result->bindParam(2,$status, PDO::PARAM_STR);
        $result->bindParam(3,$ref_code, PDO::PARAM_STR);
        $result->execute();
        $array = $result->fetch(PDO::FETCH_ASSOC);
      return $array;
    }
      function edit_infoaudition_myself($en_id,$investment,$share,$businees_name)
    {
        $result = $this->consql->prepare("exec update_infoaudition ? , ? , ? , ?");
        $result->bindParam(1,$investment, PDO::PARAM_STR);
        $result->bindParam(2,$share, PDO::PARAM_STR);
        $result->bindParam(3,$en_id, PDO::PARAM_STR);
        $result->bindParam(4,$businees_name, PDO::PARAM_STR);
        $result->execute();
      return $result;
    }
    function update_picture($filename,$en_id)
    {
    $sql = "UPDATE [dbo].[info_audition] SET [entrepreneur_picture] = '$filename' WHERE [en_id] = '$en_id'";
    $result = $this->consql->query($sql);
    return $result;
    }
    function edit_infoaudition_salechanel($data)
    {
      $en_id = $data["id_en"];
        //------------------------year sale-----------------------//
      $sale_year_1 = $data["sale_year_1"];
      $sale_year_2 = $data["sale_year_2"];
      $sale_year_3 = $data["sale_year_3"];
      //------------------------year sale-----------------------//

      //------------------------channel----------------------------//
      $channel1_1 = $data["channel1_1"];
      $channel2_1 = $data["channel2_1"];
      $channel3_1 = $data["channel3_1"];
      $channel4_1 = $data["channel4_1"];

      $channel1_2 = $data["channel1_2"];
      $channel2_2 = $data["channel2_2"];
      $channel3_2 = $data["channel3_2"];
      $channel4_2 = $data["channel4_2"];

      $channel1_3 = $data["channel1_3"];
      $channel2_3 = $data["channel2_3"];
      $channel3_3 = $data["channel3_3"];
      $channel4_3 = $data["channel4_3"];
      //------------------------channel----------------------------//

      //-----------------------channel sale-------------------------//
      $channel1_sale_1 = $data["channel1_sale_1"];
      $channel2_sale_1 = $data["channel2_sale_1"];
      $channel3_sale_1 = $data["channel3_sale_1"];
      $channel4_sale_1 = $data["channel4_sale_1"];

      $channel1_sale_2 = $data["channel1_sale_2"];
      $channel2_sale_2 = $data["channel2_sale_2"];
      $channel3_sale_2 = $data["channel3_sale_2"];
      $channel4_sale_2 = $data["channel4_sale_2"];

      $channel1_sale_3 = $data["channel1_sale_3"];
      $channel2_sale_3 = $data["channel2_sale_3"];
      $channel3_sale_3 = $data["channel3_sale_3"];
      $channel4_sale_3 = $data["channel4_sale_3"];
      //-----------------------channel sale-------------------------//

       //-----------------------channel saleP-------------------------//
       $channel1_saleP_1 = $data["channel1_saleP_1"];
       $channel2_saleP_1 = $data["channel2_saleP_1"];
       $channel3_saleP_1 = $data["channel3_saleP_1"];
       $channel4_saleP_1 = $data["channel4_saleP_1"];

       $channel1_saleP_2 = $data["channel1_saleP_2"];
       $channel2_saleP_2 = $data["channel2_saleP_2"];
       $channel3_saleP_2 = $data["channel3_saleP_2"];
       $channel4_saleP_2 = $data["channel4_saleP_2"];

       $channel1_saleP_3 = $data["channel1_saleP_3"];
       $channel2_saleP_3 = $data["channel2_saleP_3"];
       $channel3_saleP_3 = $data["channel3_saleP_3"];
       $channel4_saleP_3 = $data["channel4_saleP_3"];
       //-----------------------channel sale-------------------------//

        //-----------------------channel profit-------------------------//
      $channel1_profit_1 = $data["channel1_profit_1"];
      $channel2_profit_1 = $data["channel2_profit_1"];
      $channel3_profit_1 = $data["channel3_profit_1"];
      $channel4_profit_1 = $data["channel4_profit_1"];

      $channel1_profit_2 = $data["channel1_profit_2"];
      $channel2_profit_2 = $data["channel2_profit_2"];
      $channel3_profit_2 = $data["channel3_profit_2"];
      $channel4_profit_2 = $data["channel4_profit_2"];

      $channel1_profit_3 = $data["channel1_profit_3"];
      $channel2_profit_3 = $data["channel2_profit_3"];
      $channel3_profit_3 = $data["channel3_profit_3"];
      $channel4_profit_3 = $data["channel4_profit_3"];
      //-----------------------channel profit-------------------------//

     //-----------------------channel profit_sale-------------------------//
            $channel1_profit_sale_1 = $data["channel1_profit_sale_1"];
            $channel2_profit_sale_1 = $data["channel2_profit_sale_1"];
            $channel3_profit_sale_1 = $data["channel3_profit_sale_1"];
            $channel4_profit_sale_1 = $data["channel4_profit_sale_1"];

            $channel1_profit_sale_2 = $data["channel1_profit_sale_2"];
            $channel2_profit_sale_2 = $data["channel2_profit_sale_2"];
            $channel3_profit_sale_2 = $data["channel3_profit_sale_2"];
            $channel4_profit_sale_2 = $data["channel4_profit_sale_2"];

            $channel1_profit_sale_3 = $data["channel1_profit_sale_3"];
            $channel2_profit_sale_3 = $data["channel2_profit_sale_3"];
            $channel3_profit_sale_3 = $data["channel3_profit_sale_3"];
            $channel4_profit_sale_3 = $data["channel4_profit_sale_3"];
           
    //-----------------------channel profit_sale-------------------------//
$sql = "
UPDATE [dbo].[info_business]
   SET 
      [sale_year_1] = ?
      ,[channel1_1] = ?
      ,[channel2_1] = ?
      ,[channel3_1] = ?
      ,[channel4_1] = ?
      ,[channel1_sale_1] = ?
      ,[channel2_sale_1] = ?
      ,[channel3_sale_1] = ?
      ,[channel4_sale_1] = ?
      ,[channel1_saleP_1] = ?
      ,[channel2_saleP_1] = ?
      ,[channel3_saleP_1] = ?
      ,[channel4_saleP_1] = ?
      ,[channel1_profit_1] = ?
      ,[channel2_profit_1] = ?
      ,[channel3_profit_1] = ?
      ,[channel4_profit_1] = ?
      ,[channel1_profit_sale_1] = ?
      ,[channel2_profit_sale_1] = ?
      ,[channel3_profit_sale_1] = ?
      ,[channel4_profit_sale_1] = ?
      ,[sale_year_2] = ?
      ,[channel1_2] = ?
      ,[channel2_2] = ?
      ,[channel3_2] = ?
      ,[channel4_2] = ?
      ,[channel1_sale_2] = ?
      ,[channel2_sale_2] = ?
      ,[channel3_sale_2] = ?
      ,[channel4_sale_2] = ?
      ,[channel1_saleP_2] = ?
      ,[channel2_saleP_2] = ?
      ,[channel3_saleP_2] = ?
      ,[channel4_saleP_2] = ?
      ,[channel1_profit_2] = ?
      ,[channel2_profit_2] = ?
      ,[channel3_profit_2] = ?
      ,[channel4_profit_2] = ?
      ,[channel1_profit_sale_2] = ?
      ,[channel2_profit_sale_2] = ?
      ,[channel3_profit_sale_2] = ?
      ,[channel4_profit_sale_2] = ?
      ,[sale_year_3] = ?
      ,[channel1_3] = ?
      ,[channel2_3] = ?
      ,[channel3_3] = ?
      ,[channel4_3] =?
      ,[channel1_sale_3] = ?
      ,[channel2_sale_3] = ?
      ,[channel3_sale_3] = ?
      ,[channel4_sale_3] = ?
      ,[channel1_saleP_3] = ?
      ,[channel2_saleP_3] = ?
      ,[channel3_saleP_3] = ?
      ,[channel4_saleP_3] = ?
      ,[channel1_profit_3] = ?
      ,[channel2_profit_3] = ?
      ,[channel3_profit_3] = ?
      ,[channel4_profit_3] = ?
      ,[channel1_profit_sale_3] = ?
      ,[channel2_profit_sale_3] = ?
      ,[channel3_profit_sale_3] = ?
      ,[channel4_profit_sale_3] = ?
      WHERE [en_id] = ?";

   $stmt= $this->consql->prepare($sql);
   $stmt->execute([ 
   $sale_year_1,
   $channel1_1,
   $channel2_1,
   $channel3_1,
   $channel4_1,
   $channel1_sale_1,
   $channel2_sale_1,
   $channel3_sale_1,
   $channel4_sale_1,
   $channel1_saleP_1,
   $channel2_saleP_1,
   $channel3_saleP_1,
   $channel4_saleP_1,
   $channel1_profit_1,
   $channel2_profit_1,
   $channel3_profit_1,
   $channel4_profit_1,
   $channel1_profit_sale_1,
   $channel2_profit_sale_1,
   $channel3_profit_sale_1,
   $channel4_profit_sale_1,
   $sale_year_2,
   $channel1_2,
   $channel2_2,
   $channel3_2,
   $channel4_2,
   $channel1_sale_2,
   $channel2_sale_2,
   $channel3_sale_2,
   $channel4_sale_2,
   $channel1_saleP_2,
   $channel2_saleP_2,
   $channel3_saleP_2,
   $channel4_saleP_2,
   $channel1_profit_2,
   $channel2_profit_2,
   $channel3_profit_2,
   $channel4_profit_2,
   $channel1_profit_sale_2,
   $channel2_profit_sale_2,
   $channel3_profit_sale_2,
   $channel4_profit_sale_2,
   $sale_year_3,
   $channel1_3,
   $channel2_3,
   $channel3_3,
   $channel4_3,
   $channel1_sale_3,
   $channel2_sale_3,
   $channel3_sale_3,
   $channel4_sale_3,
   $channel1_saleP_3,
   $channel2_saleP_3,
   $channel3_saleP_3,
   $channel4_saleP_3,
   $channel1_profit_3,
   $channel2_profit_3,
   $channel3_profit_3,
   $channel4_profit_3,
   $channel1_profit_sale_3,
   $channel2_profit_sale_3,
   $channel3_profit_sale_3,
   $channel4_profit_sale_3,
   $en_id]);
      // return $result;
    }
     function insert_infoaudition($data,$files,$en_id)
    {
        
      //------------------------------info entrepreneur---------------------------------//
      $entrepreneur_name = $data["entrepreneur_name"];
      $entrepreneur_nickname = $data["entrepreneur_nickname"];
      $entrepreneur_email = $data["entrepreneur_email"];
      $entrepreneur_age = $data["entrepreneur_age"];
      $entrepreneur_tell = $data["entrepreneur_tell"];
      $entrepreneur_line = $data["entrepreneur_line"];
      $your_personality = $data["your_personality"];
      $equipment = "-";
      $entrepreneur_file = "-";
      $teammates = $data["teammates"];
      $entrepreneur_about = $data["entrepreneur_about"];
      $entrepreneur_inspiration = $data["entrepreneur_inspiration"];
      $entrepreneur_hobbies = $data["entrepreneur_hobbies"];
      $entrepreneur_impulse = $data["entrepreneur_impulse"];
      $entrepreneur_influence = $data["entrepreneur_influence"];
      $entrepreneur_obstacle = $data["entrepreneur_obstacle"];
      $entrepreneur_memory = $data["entrepreneur_memory"];
      $entrepreneur_status = $data["entrepreneur_status"];
      $entrepreneur_individuality = $data["entrepreneur_individuality"];
      $entrepreneur_feeling = $data["entrepreneur_feeling"];
      $entrepreneur_idcard = $files["entrepreneur_idcard"]["name"];
      $entrepreneur_picture = $files["entrepreneur_picture"]["name"];
      $entrepreneur_other = $data["entrepreneur_other"];

      $sql = "INSERT INTO [dbo].[info_audition]
           ([en_id],[entrepreneur_name],
           [entrepreneur_nickname]
           ,[entrepreneur_email]
           ,[entrepreneur_age]
           ,[entrepreneur_tell]
           ,[entrepreneur_line]
           ,[your_personality]
           ,[equipment]
           ,[equipment_file]
           ,[teammates]
           ,[entrepreneur_about]
           ,[entrepreneur_job]
           ,[entrepreneur_inspiration]
           ,[entrepreneur_hobbies]
           ,[entrepreneur_impulse]
           ,[entrepreneur_influence]
           ,[entrepreneur_obstacle]
           ,[entrepreneur_memory]
           ,[entrepreneur_status]
           ,[entrepreneur_individuality]
           ,[entrepreneur_feeling]
           ,[entrepreneur_idcard]
           ,[entrepreneur_picture]
           ,[entrepreneur_other])
     VALUES
           (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
      $stmt= $this->consql->prepare($sql);
      $stmt->execute([ $en_id,$entrepreneur_name,$entrepreneur_nickname,$entrepreneur_email,$entrepreneur_age,$entrepreneur_tell,$entrepreneur_line,$your_personality,
      $equipment,$entrepreneur_file,$teammates,$entrepreneur_about,$entrepreneur_inspiration,$entrepreneur_hobbies,$entrepreneur_impulse,$entrepreneur_impulse,
      $entrepreneur_influence, $entrepreneur_obstacle,$entrepreneur_memory,$entrepreneur_status,$entrepreneur_individuality,$entrepreneur_feeling,$entrepreneur_idcard,$entrepreneur_picture,$entrepreneur_picture,$entrepreneur_other]);

      //------------------------------info entrepreneur---------------------------------//

       //------------------------------info business---------------------------------//
      
      $business_name = $data["business_name"];
      $business_status = $data["business_status"];
      $business_type = $data["business_type"];
      $business_concept = $data["business_concept"];
      $business_register = $data["business_register"];
      $investment = $data["investment"];
      $share = $data["share"];
      //------------------------year sale-----------------------//
      $sale_year_1 = $data["sale_year_1"];
      $sale_year_2 = $data["sale_year_2"];
      $sale_year_3 = $data["sale_year_3"];
      //------------------------year sale-----------------------//

      //-----------------------total sale---------------------------//
      $sale_1 = $data["sale_1"];
      $sale_2 = $data["sale_2"];
      $sale_3 = $data["sale_3"];

      $profit_1 = $data["profit_1"];
      $profit_2 = $data["profit_2"];
      $profit_3 = $data["profit_3"];

      $profit_sale_1 = $data["profit_sale_1"];
      $profit_sale_2 = $data["profit_sale_2"];
      $profit_sale_3 = $data["profit_sale_3"];

      //-----------------------total sale---------------------------//



      //------------------------channel----------------------------//
      $channel1_1 = $data["channel1_1"];
      $channel2_1 = $data["channel2_1"];
      $channel3_1 = $data["channel3_1"];
      $channel4_1 = $data["channel4_1"];

      $channel1_2 = $data["channel1_2"];
      $channel2_2 = $data["channel2_2"];
      $channel3_2 = $data["channel3_2"];
      $channel4_2 = $data["channel4_2"];

      $channel1_3 = $data["channel1_3"];
      $channel2_3 = $data["channel2_3"];
      $channel3_3 = $data["channel3_3"];
      $channel4_3 = $data["channel4_3"];
      //------------------------channel----------------------------//

      //-----------------------channel sale-------------------------//
      $channel1_sale_1 = $data["channel1_sale_1"];
      $channel2_sale_1 = $data["channel2_sale_1"];
      $channel3_sale_1 = $data["channel3_sale_1"];
      $channel4_sale_1 = $data["channel4_sale_1"];

      $channel1_sale_2 = $data["channel1_sale_2"];
      $channel2_sale_2 = $data["channel2_sale_2"];
      $channel3_sale_2 = $data["channel3_sale_2"];
      $channel4_sale_2 = $data["channel4_sale_2"];

      $channel1_sale_3 = $data["channel1_sale_3"];
      $channel2_sale_3 = $data["channel2_sale_3"];
      $channel3_sale_3 = $data["channel3_sale_3"];
      $channel4_sale_3 = $data["channel4_sale_3"];
      //-----------------------channel sale-------------------------//

       //-----------------------channel saleP-------------------------//
       $channel1_saleP_1 = $data["channel1_saleP_1"];
       $channel2_saleP_1 = $data["channel2_saleP_1"];
       $channel3_saleP_1 = $data["channel3_saleP_1"];
       $channel4_saleP_1 = $data["channel4_saleP_1"];

       $channel1_saleP_2 = $data["channel1_saleP_2"];
       $channel2_saleP_2 = $data["channel2_saleP_2"];
       $channel3_saleP_2 = $data["channel3_saleP_2"];
       $channel4_saleP_2 = $data["channel4_saleP_2"];

       $channel1_saleP_3 = $data["channel1_saleP_3"];
       $channel2_saleP_3 = $data["channel2_saleP_3"];
       $channel3_saleP_3 = $data["channel3_saleP_3"];
       $channel4_saleP_3 = $data["channel4_saleP_3"];
       //-----------------------channel sale-------------------------//

        //-----------------------channel profit-------------------------//
      $channel1_profit_1 = $data["channel1_profit_1"];
      $channel2_profit_1 = $data["channel2_profit_1"];
      $channel3_profit_1 = $data["channel3_profit_1"];
      $channel4_profit_1 = $data["channel4_profit_1"];

      $channel1_profit_2 = $data["channel1_profit_2"];
      $channel2_profit_2 = $data["channel2_profit_2"];
      $channel3_profit_2 = $data["channel3_profit_2"];
      $channel4_profit_2 = $data["channel4_profit_2"];

      $channel1_profit_3 = $data["channel1_profit_3"];
      $channel2_profit_3 = $data["channel2_profit_3"];
      $channel3_profit_3 = $data["channel3_profit_3"];
      $channel4_profit_3 = $data["channel4_profit_3"];
      //-----------------------channel profit-------------------------//

     //-----------------------channel profit_sale-------------------------//
            $channel1_profit_sale_1 = $data["channel1_profit_sale_1"];
            $channel2_profit_sale_1 = $data["channel2_profit_sale_1"];
            $channel3_profit_sale_1 = $data["channel3_profit_sale_1"];
            $channel4_profit_sale_1 = $data["channel4_profit_sale_1"];

            $channel1_profit_sale_2 = $data["channel1_profit_sale_2"];
            $channel2_profit_sale_2 = $data["channel2_profit_sale_2"];
            $channel3_profit_sale_2 = $data["channel3_profit_sale_2"];
            $channel4_profit_sale_2 = $data["channel4_profit_sale_2"];

            $channel1_profit_sale_3 = $data["channel1_profit_sale_3"];
            $channel2_profit_sale_3 = $data["channel2_profit_sale_3"];
            $channel3_profit_sale_3 = $data["channel3_profit_sale_3"];
            $channel4_profit_sale_3 = $data["channel4_profit_sale_3"];
    //-----------------------channel profit_sale-------------------------//

    //   $sale_year_1 = $data["sale_year_1"];
    //   $profit_1 = $data["profit_1"];
    //   $profit_sale_1 = $data["profit_sale_1"];

    //   $sale_year_2 = $data["sale_year_2"];
    //   $profit_2 = $data["profit_2"];
    //   $profit_sale_2 = $data["profit_sale_2"];

    //   $sale_year_3 = $data["sale_year_3"];
    //   $profit_3 = $data["profit_3"];
    //   $profit_sale_3 = $data["profit_sale_3"];

    //   ,[sale_year_1]
    //   ,[channel1_1]
    //   ,[channel2_1]
    //   ,[channel3_1]
    //   ,[channel4_1]
    //   ,[channel1_sale_1]
    //   ,[channel2_sale_1]
    //   ,[channel3_sale_1]
    //   ,[channel4_sale_1]
    //   ,[channel1_saleP_1]
    //   ,[channel2_saleP_1]
    //   ,[channel3_saleP_1]
    //   ,[channel4_saleP_1]
    //   ,[channel1_profit_1]
    //   ,[channel2_profit_1]
    //   ,[channel3_profit_1]
    //   ,[channel4_profit_1]
    //   ,[channel1_profit_sale_1]
    //   ,[channel2_profit_sale_1]
    //   ,[channel3_profit_sale_1]
    //   ,[channel4_profit_sale_1]
    //   ,[sale_year_2]
    //   ,[channel1_2]
    //   ,[channel2_2]
    //   ,[channel3_2]
    //   ,[channel4_2]
    //   ,[channel1_sale_2]
    //   ,[channel2_sale_2]
    //   ,[channel3_sale_2]
    //   ,[channel4_sale_2]
    //   ,[channel1_saleP_2]
    //   ,[channel2_saleP_2]
    //   ,[channel3_saleP_2]
    //   ,[channel4_saleP_2]
    //   ,[channel1_profit_2]
    //   ,[channel2_profit_2]
    //   ,[channel3_profit_2]
    //   ,[channel4_profit_2]
    //   ,[channel1_profit_sale_2]
    //   ,[channel2_profit_sale_2]
    //   ,[channel3_profit_sale_2]
    //   ,[channel4_profit_sale_2]
    //   ,[sale_year_3]
    //   ,[channel1_3]
    //   ,[channel2_3]
    //   ,[channel3_3]
    //   ,[channel4_3]
    //   ,[channel1_sale_3]
    //   ,[channel2_sale_3]
    //   ,[channel3_sale_3]
    //   ,[channel4_sale_3]
    //   ,[channel1_saleP_3]
    //   ,[channel2_saleP_3]
    //   ,[channel3_saleP_3]
    //   ,[channel4_saleP_3]
    //   ,[channel1_profit_3]
    //   ,[channel2_profit_3]
    //   ,[channel3_profit_3]
    //   ,[channel4_profit_3]
    //   ,[channel1_profit_sale_3]
    //   ,[channel2_profit_sale_3]
    //   ,[channel3_profit_sale_3]
    //   ,[channel4_profit_sale_3]

      $patent = $data["patent"];
      $business_competitor = $data["business_competitor"];
      $selling_point = $data["selling_point"];
      $market_share = $data["market_share"];
      $company_registration = $data["company_registration"];
      $company_location = $data["company_location"];
      $company_other = $data["company_other"];
      //--------------------------------------------//
      $company_teams = $data["company_teams"];
      $company_year = $data["company_year"];
      $company_modal = $data["company_modal"];
      //---------------------------------------------//
      $owner_name = $data["owner_name"];
      $period_exchange = $data["period_exchange"];
      $distribution = $data["distribution"];
      $customer_base = $data["customer_base"];
      $partner = $data["partner"];
      $goal_customer = $data["goal_customer"];
      $manufacturer_main = $data["manufacturer_main"];
      $manufacturer_new = $data["manufacturer_new"];
      $production_time = $data["production_time"];
      $cost_per_piece = $data["cost_per_piece"];
      $wholesale_per_piece = $data["wholesale_per_piece"];
      $retail_per_piece = $data["retail_per_piece"];
      $turnover = $data["turnover"];
      $gross_profit = $data["gross_profit"];
      $net_profitg = $data["net_profitg"];
      $ever_joint_venture = $data["ever_joint_venture"];
      $personal_investment = $data["personal_investment"];
      $debt = $data["debt"];
      $sales_forecast = $data["sales_forecast"];
      $profit_forecast = $data["profit_forecast"];
      $funding_shark = $data["funding_shark"];
      $company_certificate = $files["company_certificate"]["name"];
      $shareholders = $files["shareholders"]["name"];
      $financial_statements = $files["financial_statements"]["name"];
      $business_model =$files["business_model"]["name"];
      $business_plan =$files["business_plan"]["name"];
      $pitch_deck = $files["pitch_deck"]["name"];


      $sql = "INSERT INTO [dbo].[info_business]
           ([en_id]
           ,[business_name]
           ,[business_status]
           ,[business_type]
           ,[business_register]
           ,[business_concept]
           ,[investment]
           ,[share]

           ,[sale_year_1]
      ,[channel1_1]
      ,[channel2_1]
      ,[channel3_1]
      ,[channel4_1]
      ,[sale_1]
      ,[channel1_sale_1]
      ,[channel2_sale_1]
      ,[channel3_sale_1]
      ,[channel4_sale_1]
      ,[channel1_saleP_1]
      ,[channel2_saleP_1]
      ,[channel3_saleP_1]
      ,[channel4_saleP_1]
      ,[profit_1]
      ,[channel1_profit_1]
      ,[channel2_profit_1]
      ,[channel3_profit_1]
      ,[channel4_profit_1]
      ,[profit_sale_1]
      ,[channel1_profit_sale_1]
      ,[channel2_profit_sale_1]
      ,[channel3_profit_sale_1]
      ,[channel4_profit_sale_1]
      ,[sale_year_2]
      ,[channel1_2]
      ,[channel2_2]
      ,[channel3_2]
      ,[channel4_2]
      ,[sale_2]
      ,[channel1_sale_2]
      ,[channel2_sale_2]
      ,[channel3_sale_2]
      ,[channel4_sale_2]
      ,[channel1_saleP_2]
      ,[channel2_saleP_2]
      ,[channel3_saleP_2]
      ,[channel4_saleP_2]
      ,[profit_2]
      ,[channel1_profit_2]
      ,[channel2_profit_2]
      ,[channel3_profit_2]
      ,[channel4_profit_2]
      ,[profit_sale_2]
      ,[channel1_profit_sale_2]
      ,[channel2_profit_sale_2]
      ,[channel3_profit_sale_2]
      ,[channel4_profit_sale_2]
      ,[sale_year_3]
      ,[channel1_3]
      ,[channel2_3]
      ,[channel3_3]
      ,[channel4_3]
      ,[sale_3]
      ,[channel1_sale_3]
      ,[channel2_sale_3]
      ,[channel3_sale_3]
      ,[channel4_sale_3]
      ,[channel1_saleP_3]
      ,[channel2_saleP_3]
      ,[channel3_saleP_3]
      ,[channel4_saleP_3]
      ,[profit_3]
      ,[channel1_profit_3]
      ,[channel2_profit_3]
      ,[channel3_profit_3]
      ,[channel4_profit_3]
      ,[profit_sale_3]
      ,[channel1_profit_sale_3]
      ,[channel2_profit_sale_3]
      ,[channel3_profit_sale_3]
      ,[channel4_profit_sale_3]

           ,[patent]
           ,[business_competitor]
           ,[selling_point]
           ,[market_share]
           ,[company_registration]
           ,[company_location]
           ,[company_teams]
           ,[company_year]
           ,[company_modal]
           ,[company_other]
           ,[owner_name]
           ,[period_exchange]
           ,[distribution]
           ,[customer_base]
           ,[partner]
           ,[goal_customer]
           ,[manufacturer_main]
           ,[manufacturer_new]
           ,[production_time]
           ,[cost_per_piece]
           ,[wholesale_per_piece]
           ,[retail_per_piece]
           ,[turnover]
           ,[gross_profit]
           ,[net_profitg]
           ,[ever_joint_venture]
           ,[personal_investment]
           ,[debt]
           ,[sales_forecast]
           ,[profit_forecast]
           ,[funding_shark]
           ,[company_certificate]
           ,[shareholders]
           ,[financial_statements]
           ,[business_model]
           ,[business_plan]
           ,[pitch_deck])
           
     VALUES
           (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
      $stmt= $this->consql->prepare($sql);
      $stmt->execute([ $en_id,$business_name,$business_status,$business_type,$business_register,$business_concept,$investment,$share,

      $sale_year_1,
            $channel1_1,
            $channel2_1,
            $channel3_1,
            $channel4_1,
            $sale_1,
            $channel1_sale_1,
            $channel2_sale_1,
            $channel3_sale_1,
            $channel4_sale_1,
            $channel1_saleP_1,
            $channel2_saleP_1,
            $channel3_saleP_1,
            $channel4_saleP_1,
            $profit_1,
            $channel1_profit_1,
            $channel2_profit_1,
            $channel3_profit_1,
            $channel4_profit_1,
            $profit_sale_1,
            $channel1_profit_sale_1,
            $channel2_profit_sale_1,
            $channel3_profit_sale_1,
            $channel4_profit_sale_1,
            $sale_year_2,
            $channel1_2,
            $channel2_2,
            $channel3_2,
            $channel4_2,
            $sale_2,
            $channel1_sale_2,
            $channel2_sale_2,
            $channel3_sale_2,
            $channel4_sale_2,
            $channel1_saleP_2,
            $channel2_saleP_2,
            $channel3_saleP_2,
            $channel4_saleP_2,
            $profit_2,
            $channel1_profit_2,
            $channel2_profit_2,
            $channel3_profit_2,
            $channel4_profit_2,
            $profit_sale_2,
            $channel1_profit_sale_2,
            $channel2_profit_sale_2,
            $channel3_profit_sale_2,
            $channel4_profit_sale_2,
            $sale_year_3,
            $channel1_3,
            $channel2_3,
            $channel3_3,
            $channel4_3,
            $sale_3,
            $channel1_sale_3,
            $channel2_sale_3,
            $channel3_sale_3,
            $channel4_sale_3,
            $channel1_saleP_3,
            $channel2_saleP_3,
            $channel3_saleP_3,
            $channel4_saleP_3,
            $profit_3,
            $channel1_profit_3,
            $channel2_profit_3,
            $channel3_profit_3,
            $channel4_profit_3,
            $profit_sale_3,
            $channel1_profit_sale_3,
            $channel2_profit_sale_3,
            $channel3_profit_sale_3,
            $channel4_profit_sale_3,
      $patent,$business_competitor,$selling_point,$market_share,$company_registration,$company_location,$company_teams,$company_year,$company_modal,
  $company_other,$owner_name,$period_exchange,$distribution,$customer_base,$partner,$goal_customer,$manufacturer_main,$manufacturer_new,$production_time,$cost_per_piece,$wholesale_per_piece,
  $retail_per_piece,$turnover,$gross_profit,$net_profitg,$ever_joint_venture,$personal_investment,$debt,$sales_forecast,$profit_forecast,$funding_shark, $company_certificate,
  $shareholders,$financial_statements,$business_model,$business_plan,$pitch_deck]);

      //------------------------------info business---------------------------------//
      
    }

     function edit_infoaudition($data,$files,$en_id)
    {
      //------------------------------info entrepreneur---------------------------------//
      $entrepreneur_name = $data["entrepreneur_name"];
      $entrepreneur_nickname = $data["entrepreneur_nickname"];
      $entrepreneur_email = $data["entrepreneur_email"];
      $entrepreneur_age = $data["entrepreneur_age"];
      $entrepreneur_tell = $data["entrepreneur_tell"];
      $entrepreneur_line = $data["entrepreneur_line"];
      $your_personality = $data["your_personality"];
      $equipment = "-";
      $entrepreneur_file = "-";
      $teammates = $data["teammates"];
      $entrepreneur_about = $data["entrepreneur_about"];
      $entrepreneur_inspiration = $data["entrepreneur_inspiration"];
      $entrepreneur_hobbies = $data["entrepreneur_hobbies"];
      $entrepreneur_impulse = $data["entrepreneur_impulse"];
      $entrepreneur_influence = $data["entrepreneur_influence"];
      $entrepreneur_obstacle = $data["entrepreneur_obstacle"];
      $entrepreneur_memory = $data["entrepreneur_memory"];
      $entrepreneur_status = $data["entrepreneur_status"];
      $entrepreneur_individuality = $data["entrepreneur_individuality"];
      $entrepreneur_feeling = $data["entrepreneur_feeling"];
      $entrepreneur_idcard = $files["entrepreneur_idcard"]["name"];
      $entrepreneur_picture = $files["entrepreneur_picture"]["name"];
      $entrepreneur_other = $data["entrepreneur_other"];

      $sql = "UPDATE [dbo].[info_audition]
   SET [entrepreneur_name] = ?
   ,[entrepreneur_nickname] = ?
      ,[entrepreneur_email] =?
      ,[entrepreneur_age] = ?
      ,[entrepreneur_tell] = ?
      ,[entrepreneur_line] = ?
      ,[your_personality] = ?
      ,[equipment] = ?
      ,[equipment_file] = ?
      ,[teammates] = ?
      ,[entrepreneur_about] = ?
      ,[entrepreneur_job] = ?
      ,[entrepreneur_inspiration] = ?
      ,[entrepreneur_hobbies] = ?
      ,[entrepreneur_impulse] = ?
      ,[entrepreneur_influence] = ?
      ,[entrepreneur_obstacle] = ?
      ,[entrepreneur_memory] = ?
      ,[entrepreneur_status] = ?
      ,[entrepreneur_individuality] = ?
      ,[entrepreneur_feeling] = ?
      ,[entrepreneur_idcard] = ?
      ,[entrepreneur_picture] = ?
      ,[entrepreneur_other] = ?
 WHERE [en_id] = ?";

 
      $stmt= $this->consql->prepare($sql);
      $stmt->execute([ $entrepreneur_name,$entrepreneur_nickname,$entrepreneur_email,$entrepreneur_age,$entrepreneur_tell,$entrepreneur_line,$your_personality,
      $equipment,$entrepreneur_file,$teammates,$entrepreneur_about,$entrepreneur_inspiration,$entrepreneur_hobbies,$entrepreneur_impulse,$entrepreneur_impulse,
      $entrepreneur_influence, $entrepreneur_obstacle,$entrepreneur_memory,$entrepreneur_status,$entrepreneur_individuality,$entrepreneur_feeling,$entrepreneur_idcard,$entrepreneur_picture,$entrepreneur_other,$en_id]);

      //------------------------------info entrepreneur---------------------------------//

       //------------------------------info business---------------------------------//
      
      $business_name = $data["business_name"];
      $business_status = $data["business_status"];
      $business_type = $data["business_type"];
      $business_register = $data["business_register"];
      $business_concept = $data["business_concept"];
      $investment = $data["investment"];
      $share = $data["share"];

  //-----------------------total sale---------------------------//
  $sale_1 = $data["sale_1"];
  $sale_2 = $data["sale_2"];
  $sale_3 = $data["sale_3"];

  $profit_1 = $data["profit_1"];
  $profit_2 = $data["profit_2"];
  $profit_3 = $data["profit_3"];

  $profit_sale_1 = $data["profit_sale_1"];
  $profit_sale_2 = $data["profit_sale_2"];
  $profit_sale_3 = $data["profit_sale_3"];

  //-----------------------total sale---------------------------//
     
      $sale_year_1 = $data["sale_year_1"];
      $sale_year_2 = $data["sale_year_2"];
      $sale_year_3 = $data["sale_year_3"];

      //------------------------channel----------------------------//
      $channel1_1 = $data["channel1_1"];
      $channel2_1 = $data["channel2_1"];
      $channel3_1 = $data["channel3_1"];
      $channel4_1 = $data["channel4_1"];

      $channel1_2 = $data["channel1_2"];
      $channel2_2 = $data["channel2_2"];
      $channel3_2 = $data["channel3_2"];
      $channel4_2 = $data["channel4_2"];

      $channel1_3 = $data["channel1_3"];
      $channel2_3 = $data["channel2_3"];
      $channel3_3 = $data["channel3_3"];
      $channel4_3 = $data["channel4_3"];
      //------------------------channel----------------------------//

      //-----------------------channel sale-------------------------//
      $channel1_sale_1 = $data["channel1_sale_1"];
      $channel2_sale_1 = $data["channel2_sale_1"];
      $channel3_sale_1 = $data["channel3_sale_1"];
      $channel4_sale_1 = $data["channel4_sale_1"];

      $channel1_sale_2 = $data["channel1_sale_2"];
      $channel2_sale_2 = $data["channel2_sale_2"];
      $channel3_sale_2 = $data["channel3_sale_2"];
      $channel4_sale_2 = $data["channel4_sale_2"];

      $channel1_sale_3 = $data["channel1_sale_3"];
      $channel2_sale_3 = $data["channel2_sale_3"];
      $channel3_sale_3 = $data["channel3_sale_3"];
      $channel4_sale_3 = $data["channel4_sale_3"];
      //-----------------------channel sale-------------------------//

       //-----------------------channel saleP-------------------------//
       $channel1_saleP_1 = $data["channel1_saleP_1"];
       $channel2_saleP_1 = $data["channel2_saleP_1"];
       $channel3_saleP_1 = $data["channel3_saleP_1"];
       $channel4_saleP_1 = $data["channel4_saleP_1"];

       $channel1_saleP_2 = $data["channel1_saleP_2"];
       $channel2_saleP_2 = $data["channel2_saleP_2"];
       $channel3_saleP_2 = $data["channel3_saleP_2"];
       $channel4_saleP_2 = $data["channel4_saleP_2"];

       $channel1_saleP_3 = $data["channel1_saleP_3"];
       $channel2_saleP_3 = $data["channel2_saleP_3"];
       $channel3_saleP_3 = $data["channel3_saleP_3"];
       $channel4_saleP_3 = $data["channel4_saleP_3"];
       //-----------------------channel sale-------------------------//

        //-----------------------channel profit-------------------------//
      $channel1_profit_1 = $data["channel1_profit_1"];
      $channel2_profit_1 = $data["channel2_profit_1"];
      $channel3_profit_1 = $data["channel3_profit_1"];
      $channel4_profit_1 = $data["channel4_profit_1"];

      $channel1_profit_2 = $data["channel1_profit_2"];
      $channel2_profit_2 = $data["channel2_profit_2"];
      $channel3_profit_2 = $data["channel3_profit_2"];
      $channel4_profit_2 = $data["channel4_profit_2"];

      $channel1_profit_3 = $data["channel1_profit_3"];
      $channel2_profit_3 = $data["channel2_profit_3"];
      $channel3_profit_3 = $data["channel3_profit_3"];
      $channel4_profit_3 = $data["channel4_profit_3"];
      //-----------------------channel profit-------------------------//

     //-----------------------channel profit_sale-------------------------//
            $channel1_profit_sale_1 = $data["channel1_profit_sale_1"];
            $channel2_profit_sale_1 = $data["channel2_profit_sale_1"];
            $channel3_profit_sale_1 = $data["channel3_profit_sale_1"];
            $channel4_profit_sale_1 = $data["channel4_profit_sale_1"];

            $channel1_profit_sale_2 = $data["channel1_profit_sale_2"];
            $channel2_profit_sale_2 = $data["channel2_profit_sale_2"];
            $channel3_profit_sale_2 = $data["channel3_profit_sale_2"];
            $channel4_profit_sale_2 = $data["channel4_profit_sale_2"];

            $channel1_profit_sale_3 = $data["channel1_profit_sale_3"];
            $channel2_profit_sale_3 = $data["channel2_profit_sale_3"];
            $channel3_profit_sale_3 = $data["channel3_profit_sale_3"];
            $channel4_profit_sale_3 = $data["channel4_profit_sale_3"];
    //-----------------------channel profit_sale-------------------------//




      $patent = $data["patent"];
      $business_competitor = $data["business_competitor"];
      $selling_point = $data["selling_point"];
      $market_share = $data["market_share"];
      $company_registration = $data["company_registration"];
      $company_location = $data["company_location"];
      //----------------------------------------------------------///
      $company_teams = $data["company_teams"];
      $company_year = $data["company_year"];
      $company_modal = $data["company_modal"];
      //-----------------------------------------------------------//
      $company_other = $data["company_other"];
      $owner_name = $data["owner_name"];
      $period_exchange = $data["period_exchange"];
      $distribution = $data["distribution"];
      $customer_base = $data["customer_base"];
      $partner = $data["partner"];
      $goal_customer = $data["goal_customer"];
      $manufacturer_main = $data["manufacturer_main"];
      $manufacturer_new = $data["manufacturer_new"];
      $production_time = $data["production_time"];
      $cost_per_piece = $data["cost_per_piece"];
      $wholesale_per_piece = $data["wholesale_per_piece"];
      $retail_per_piece = $data["retail_per_piece"];
      $turnover = $data["turnover"];
      $gross_profit = $data["gross_profit"];
      $net_profitg = $data["net_profitg"];
      $ever_joint_venture = $data["ever_joint_venture"];
      $personal_investment = $data["personal_investment"];
      $debt = $data["debt"];
      $sales_forecast = $data["sales_forecast"];
      $profit_forecast = $data["profit_forecast"];
      $funding_shark = $data["funding_shark"];
      $company_certificate = $files["company_certificate"]["name"];
      $shareholders = $files["shareholders"]["name"];
      $financial_statements = $files["financial_statements"]["name"];
      $business_model =$files["business_model"]["name"];
      $business_plan =$files["business_plan"]["name"];
      $pitch_deck = $files["pitch_deck"]["name"];
        

    $sql = "UPDATE [dbo].[info_business]
   SET [business_name] = ?
      ,[business_status] = ?
      ,[business_type] = ?
      ,[business_register] = ?
      ,[business_concept] = ?
      ,[investment] = ?
      ,[share] = ?

      ,[sale_year_1] = ?
            ,[channel1_1] = ?
            ,[channel2_1] = ?
            ,[channel3_1] = ?
            ,[channel4_1] = ?
            ,[sale_1] = ?
            ,[channel1_sale_1] = ?
            ,[channel2_sale_1] = ?
            ,[channel3_sale_1] = ?
            ,[channel4_sale_1] = ?
            ,[channel1_saleP_1] = ?
            ,[channel2_saleP_1] = ?
            ,[channel3_saleP_1] = ?
            ,[channel4_saleP_1] = ?
            ,[profit_1] = ?
            ,[channel1_profit_1] = ?
            ,[channel2_profit_1] = ?
            ,[channel3_profit_1] = ?
            ,[channel4_profit_1] = ?
            ,[profit_sale_1] = ?
            ,[channel1_profit_sale_1] = ?
            ,[channel2_profit_sale_1] = ?
            ,[channel3_profit_sale_1] = ?
            ,[channel4_profit_sale_1] = ?
            ,[sale_year_2] = ?
            ,[channel1_2] = ?
            ,[channel2_2] = ?
            ,[channel3_2] = ?
            ,[channel4_2] = ?
            ,[sale_2] = ?
            ,[channel1_sale_2] = ?
            ,[channel2_sale_2] = ?
            ,[channel3_sale_2] = ?
            ,[channel4_sale_2] = ?
            ,[channel1_saleP_2] = ?
            ,[channel2_saleP_2] = ?
            ,[channel3_saleP_2] = ?
            ,[channel4_saleP_2] = ?
            ,[profit_2] = ?
            ,[channel1_profit_2] = ?
            ,[channel2_profit_2] = ?
            ,[channel3_profit_2] = ?
            ,[channel4_profit_2] = ?
            ,[profit_sale_2] = ?
            ,[channel1_profit_sale_2] = ?
            ,[channel2_profit_sale_2] = ?
            ,[channel3_profit_sale_2] = ?
            ,[channel4_profit_sale_2] = ?
            ,[sale_year_3] = ?
            ,[channel1_3] = ?
            ,[channel2_3] = ?
            ,[channel3_3] = ?
            ,[channel4_3] = ?
            ,[sale_3] = ?
            ,[channel1_sale_3] = ?
            ,[channel2_sale_3] = ?
            ,[channel3_sale_3] = ?
            ,[channel4_sale_3] = ?
            ,[channel1_saleP_3] = ?
            ,[channel2_saleP_3] = ?
            ,[channel3_saleP_3] = ?
            ,[channel4_saleP_3] = ?
            ,[profit_3] = ?
            ,[channel1_profit_3] = ?
            ,[channel2_profit_3] = ?
            ,[channel3_profit_3] = ?
            ,[channel4_profit_3] = ?
            ,[profit_sale_3] = ?
            ,[channel1_profit_sale_3] = ?
            ,[channel2_profit_sale_3] = ?
            ,[channel3_profit_sale_3] = ?
            ,[channel4_profit_sale_3] = ?
      ,[patent] = ?
      ,[business_competitor] = ?
      ,[selling_point] = ?
      ,[market_share] = ?
      ,[company_registration] = ?
      ,[company_location] = ?
      ,[company_teams] = ?
      ,[company_year] = ?
      ,[company_modal] = ?
      ,[company_other] = ?
      ,[owner_name] = ?
      ,[period_exchange] = ?
      ,[distribution] = ?
      ,[customer_base] = ?
      ,[partner] = ?
      ,[goal_customer] = ?
      ,[manufacturer_main] = ?
      ,[manufacturer_new] = ?
      ,[production_time] = ?
      ,[cost_per_piece] = ?
      ,[wholesale_per_piece] = ?
      ,[retail_per_piece] = ?
      ,[turnover] = ?
      ,[gross_profit] = ?
      ,[net_profitg] = ?
      ,[ever_joint_venture] = ?
      ,[personal_investment] = ?
      ,[debt] = ?
      ,[sales_forecast] = ?
      ,[profit_forecast] = ?
      ,[funding_shark] = ?
      ,[company_certificate] = ?
      ,[shareholders] = ?
      ,[financial_statements] = ?
      ,[business_model] = ?
      ,[business_plan] = ?
      ,[pitch_deck] = ?
 WHERE [en_id] = ?";

      $stmt= $this->consql->prepare($sql);
      $stmt->execute([ $business_name,$business_status,$business_type,$business_register,$business_concept,$investment,$share,
      $sale_year_1,
      $channel1_1,
      $channel2_1,
      $channel3_1,
      $channel4_1,
      $sale_1,
      $channel1_sale_1,
      $channel2_sale_1,
      $channel3_sale_1,
      $channel4_sale_1,
      $channel1_saleP_1,
      $channel2_saleP_1,
      $channel3_saleP_1,
      $channel4_saleP_1,
      $profit_1,
      $channel1_profit_1,
      $channel2_profit_1,
      $channel3_profit_1,
      $channel4_profit_1,
      $profit_sale_1,
      $channel1_profit_sale_1,
      $channel2_profit_sale_1,
      $channel3_profit_sale_1,
      $channel4_profit_sale_1,
      $sale_year_2,
      $channel1_2,
      $channel2_2,
      $channel3_2,
      $channel4_2,
      $sale_2,
      $channel1_sale_2,
      $channel2_sale_2,
      $channel3_sale_2,
      $channel4_sale_2,
      $channel1_saleP_2,
      $channel2_saleP_2,
      $channel3_saleP_2,
      $channel4_saleP_2,
      $profit_2,
      $channel1_profit_2,
      $channel2_profit_2,
      $channel3_profit_2,
      $channel4_profit_2,
      $profit_sale_2,
      $channel1_profit_sale_2,
      $channel2_profit_sale_2,
      $channel3_profit_sale_2,
      $channel4_profit_sale_2,
      $sale_year_3,
      $channel1_3,
      $channel2_3,
      $channel3_3,
      $channel4_3,
      $sale_3,
      $channel1_sale_3,
      $channel2_sale_3,
      $channel3_sale_3,
      $channel4_sale_3,
      $channel1_saleP_3,
      $channel2_saleP_3,
      $channel3_saleP_3,
      $channel4_saleP_3,
      $profit_3,
      $channel1_profit_3,
      $channel2_profit_3,
      $channel3_profit_3,
      $channel4_profit_3,
      $profit_sale_3,
      $channel1_profit_sale_3,
      $channel2_profit_sale_3,
      $channel3_profit_sale_3,
      $channel4_profit_sale_3,
      $patent,$business_competitor,$selling_point,$market_share,$company_registration,$company_location,$company_teams,$company_year,$company_modal,
  $company_other,$owner_name,$period_exchange,$distribution,$customer_base,$partner,$goal_customer,$manufacturer_main,$manufacturer_new,$production_time,$cost_per_piece,$wholesale_per_piece,
  $retail_per_piece,$turnover,$gross_profit,$net_profitg,$ever_joint_venture,$personal_investment,$debt,$sales_forecast,$profit_forecast,$funding_shark, $company_certificate,
  $shareholders,$financial_statements,$business_model,$business_plan,$pitch_deck,$en_id]);

      //------------------------------info business---------------------------------//
      
    }
    

    //-------------------------------sharktank thailand-------------------------------------------------//

 function get_business_type()
    {
    $sql = "SELECT * FROM [db_sharktank].[dbo].[business_type]";
    $result = $this->consql->query($sql);
    $result = $result->fetchAll(PDO::FETCH_ASSOC);
    return $result;
    }
     function get_channel_information()
    {
    $sql = "SELECT [channel_information],[num_channel_information] FROM [db_sharktank].[dbo].[channel_information]";
    $result = $this->consql->query($sql);
    $result = $result->fetchAll(PDO::FETCH_ASSOC);
    return $result;
    }
     function get_dashboard()
    {
    $sql = "SELECT [applicants_all],[applicants_pass] FROM [db_sharktank].[dbo].[dashboard]";
    $result = $this->consql->query($sql);
    $result = $result->fetch(PDO::FETCH_ASSOC);
    return $result;
    }

    function get_infoaudition_bydate($date)
    {
      $result = $this->consql->prepare("exec get_audition_bydate ?");
      $result->bindParam(1, $date,PDO::PARAM_STR);
      $result->execute();
      return $result;
    }
    
        function get_timetable_bydate()
    {
    $sql = "SELECT [title],[start],[constraint] FROM [db_sharktank].[dbo].[timetable_audition]";
    $result = $this->consql->query($sql);
    $result = $result->fetchAll(PDO::FETCH_ASSOC);
    return $result;
    }

    function insert_appointment($en_id,$date)
    {
      $result = $this->consql->prepare("exec insert_appointment ?, ?");
      $result->bindParam(1, $en_id,PDO::PARAM_STR);
      $result->bindParam(2, $date,PDO::PARAM_STR);
      $result->execute();
      $result = $result->fetchAll(PDO::FETCH_ASSOC);
      return $result;
    }
      function get_info_timetable($date)
    {
      $result = $this->consql->prepare("exec get_infotimetable ?");
      $result->bindParam(1, $date,PDO::PARAM_STR);
      $result->execute();
      return $result;
    }
    function update_appointment($id,$en_id,$date)
    {
      $result = $this->consql->prepare("exec update_appointment ?,?, ?");
      $result->bindParam(1, $id,PDO::PARAM_STR);
      $result->bindParam(2, $en_id,PDO::PARAM_STR);
      $result->bindParam(3, $date,PDO::PARAM_STR);
      $result->execute();
    //   $result = $result->fetchAll(PDO::FETCH_ASSOC);
      return $result;
    }
     function create_verifycode($code)
    {
      $result = $this->consql->prepare("exec create_verifycode ?");
      $result->bindParam(1, $code,PDO::PARAM_STR);
      $result->execute();
      return $result;
    }
    function get_veritycode($code)
    {
      $result = $this->consql->prepare("exec get_verity ?");
      $result->bindParam(1, $code,PDO::PARAM_STR);
      $result->execute();
      $result = $result->fetch(PDO::FETCH_ASSOC);
      return $result;
    }
    function get_groups_audition()
    {
    $sql = "SELECT [group_id]
      ,[group_name]
      ,[group_create]
      ,[groups_status]
  FROM [db_sharktank].[dbo].[view_group]";
    $result = $this->consql->query($sql);
    // $result = $result->fetchAll(PDO::FETCH_ASSOC);
    return $result;
    }
    function get_score($en_id)
    {
    $sql = "SELECT *
  FROM [db_sharktank].[dbo].[view_score] where en_id = '$en_id'";
    $result = $this->consql->query($sql);
    $result = $result->fetch(PDO::FETCH_ASSOC);
    return $result;
    }
    function get_bygroup($group_id)
    {
     $result = $this->consql->prepare("exec get_bygroup ?");
      $result->bindParam(1, $group_id,PDO::PARAM_STR);
      $result->execute();
      return $result;
    }
     function update_group($group_id,$en_id)
    {
      $result = $this->consql->prepare("exec update_group ?,?");
      $result->bindParam(1, $group_id,PDO::PARAM_STR);
      $result->bindParam(2, $en_id,PDO::PARAM_STR);
      $result->execute();
      $result = $result->fetchAll(PDO::FETCH_ASSOC);
      return $result;
    }
     function insert_group($list_enid,$group_name)
    {
      $result = $this->consql->prepare("exec insert_group ?,?");
      $result->bindParam(1, $list_enid,PDO::PARAM_STR);
      $result->bindParam(2, $group_name,PDO::PARAM_STR);
      $result->execute();
        $result = $result->fetch(PDO::FETCH_ASSOC);
      return $result;
    }
    function insert_rate($info_rate)
    {
      $result = $this->consql->prepare("exec insert_rate ?,?,?,?,?,?,?,?,?");
      $result->bindParam(1, $info_rate["en_id"],PDO::PARAM_STR);
      $result->bindParam(2, $info_rate["board_1"],PDO::PARAM_STR);
      $result->bindParam(3, $info_rate["score_1"],PDO::PARAM_STR);
      $result->bindParam(4, $info_rate["board_2"],PDO::PARAM_STR);
      $result->bindParam(5, $info_rate["score_2"],PDO::PARAM_STR);
      $result->bindParam(6, $info_rate["board_3"],PDO::PARAM_STR);
      $result->bindParam(7, $info_rate["score_3"],PDO::PARAM_STR);
      $result->bindParam(8, $info_rate["board_4"],PDO::PARAM_STR);
      $result->bindParam(9, $info_rate["score_4"],PDO::PARAM_STR);
      $result->execute();
        $result = $result->fetch(PDO::FETCH_ASSOC);
      return $result;
    }
     function check_group($list_enid)
    {
      $result = $this->consql->prepare("exec function_in ?");
      $result->bindParam(1, $list_enid,PDO::PARAM_STR);
      $result->execute();
      $result = $result->fetchAll(PDO::FETCH_ASSOC);
      return $result;
    }
       function edit_group($group_id,$before_en_id,$after_en_id)
    {
      $result = $this->consql->prepare("exec edit_group ?,?,?");
      $result->bindParam(1, $group_id,PDO::PARAM_STR);
      $result->bindParam(2, $before_en_id,PDO::PARAM_STR);
      $result->bindParam(3, $after_en_id,PDO::PARAM_STR);
      $result->execute();
      $result = $result->fetchAll(PDO::FETCH_ASSOC);
      return $result;
    }
function delete_enid_group($enid)
    {
      $result = $this->consql->prepare("exec delete_enid_group ?");
      $result->bindParam(1, $enid,PDO::PARAM_STR);
      $result->execute();
      $result = $result->fetch(PDO::FETCH_ASSOC);
      return $result;
    }
    function delete_enid_appointment($enid)
    {
      $result = $this->consql->prepare("exec delete_enid_appointment ?");
      $result->bindParam(1, $enid,PDO::PARAM_STR);
      $result->execute();
      $result = $result->fetch(PDO::FETCH_ASSOC);
      return $result;
    }
 function delete_date_appointment($enid)
    {
      $result = $this->consql->prepare("exec delete_date_appointment ?");
      $result->bindParam(1, $enid,PDO::PARAM_STR);
      $result->execute();
      $result = $result->fetch(PDO::FETCH_ASSOC);
      return $result;
    }
    
  }
?>
