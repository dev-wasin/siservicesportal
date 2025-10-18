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
     function insert_infoaudition($data,$files,$en_id)
    {
      //------------------------------info entrepreneur---------------------------------//
      $entrepreneur_name = $data["entrepreneur_name"];
      $entrepreneur_email = $data["entrepreneur_email"];
      $entrepreneur_age = $data["entrepreneur_age"];
      $entrepreneur_tell = $data["entrepreneur_tell"];
      $entrepreneur_line = $data["entrepreneur_line"];
      $your_personality = $data["your_personality"];
      $equipment = $data["equipment"];
      $entrepreneur_file = $files["equipment_file"]["name"];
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
      $entrepreneur_other = $data["entrepreneur_other"];

      $sql = "INSERT INTO [dbo].[info_audition]
           ([en_id],[entrepreneur_name]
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
           ,[entrepreneur_other])
     VALUES
           (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
      $stmt= $this->consql->prepare($sql);
      $stmt->execute([ $en_id,$entrepreneur_name,$entrepreneur_email,$entrepreneur_age,$entrepreneur_tell,$entrepreneur_line,$your_personality,
      $equipment,$entrepreneur_file,$teammates,$entrepreneur_about,$entrepreneur_inspiration,$entrepreneur_hobbies,$entrepreneur_impulse,$entrepreneur_impulse,
      $entrepreneur_influence, $entrepreneur_obstacle,$entrepreneur_memory,$entrepreneur_status,$entrepreneur_individuality,$entrepreneur_feeling,$entrepreneur_idcard,$entrepreneur_other]);

      //------------------------------info entrepreneur---------------------------------//

       //------------------------------info business---------------------------------//
      
      $business_name = $data["business_name"];
      $business_status = $data["business_status"];
      $business_type = $data["business_type"];
      $business_concept = $data["business_concept"];
      $investment = $data["investment"];
      $share = $data["share"];
      $sale_year_1 = $data["sale_year_1"];
      $sale_1 = $data["sale_1"];
      $profit_1 = $data["profit_1"];
      $profit_sale_1 = $data["profit_sale_1"];
      $sale_year_2 = $data["sale_year_2"];
      $sale_2 = $data["sale_2"];
      $profit_2 = $data["profit_2"];
      $profit_sale_2 = $data["profit_sale_2"];
      $sale_year_3 = $data["sale_year_3"];
      $sale_3 = $data["sale_3"];
      $profit_3 = $data["profit_3"];
      $profit_sale_3 = $data["profit_sale_3"];
      $patent = $data["patent"];
      $business_competitor = $data["business_competitor"];
      $selling_point = $data["selling_point"];
      $market_share = $data["market_share"];
      $company_registration = $data["company_registration"];
      $company_location = $data["company_location"];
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
           ,[business_concept]
           ,[investment]
           ,[share]
           ,[sale_year_1]
           ,[sale_1]
           ,[profit_1]
           ,[profit_sale_1]
           ,[sale_year_2]
           ,[sale_2]
           ,[profit_2]
           ,[profit_sale_2]
           ,[sale_year_3]
           ,[sale_3]
           ,[profit_3]
           ,[profit_sale_3]
           ,[patent]
           ,[business_competitor]
           ,[selling_point]
           ,[market_share]
           ,[company_registration]
           ,[company_location]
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
           (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
      $stmt= $this->consql->prepare($sql);
      $stmt->execute([ $en_id,$business_name,$business_status,$business_type,$business_concept,$investment,$share,$sale_year_1,$sale_1,$profit_1,$profit_sale_1,
    $sale_year_2,$sale_2,$profit_2,$profit_sale_2,$sale_year_3,$sale_3,$profit_3,$profit_sale_3,$patent,$business_competitor,$selling_point,$market_share,$company_registration,$company_location,
  $company_other,$owner_name,$period_exchange,$distribution,$customer_base,$partner,$goal_customer,$manufacturer_main,$manufacturer_new,$production_time,$manufacturer_new,
  $production_time,$cost_per_piece,$retail_per_piece,$turnover,$gross_profit,$net_profitg,$ever_joint_venture,$personal_investment,$debt,$sales_forecast,$profit_forecast,$funding_shark, $company_certificate,
  $shareholders,$financial_statements,$business_model,$business_plan,$pitch_deck]);

      //------------------------------info business---------------------------------//
      
    }

     function edit_infoaudition($data,$files,$en_id)
    {
      //------------------------------info entrepreneur---------------------------------//
      $entrepreneur_name = $data["entrepreneur_name"];
      $entrepreneur_email = $data["entrepreneur_email"];
      $entrepreneur_age = $data["entrepreneur_age"];
      $entrepreneur_tell = $data["entrepreneur_tell"];
      $entrepreneur_line = $data["entrepreneur_line"];
      $your_personality = $data["your_personality"];
      $equipment = $data["equipment"];
      $entrepreneur_file = $files["equipment_file"]["name"];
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
      $entrepreneur_other = $data["entrepreneur_other"];


      $sql = "UPDATE [dbo].[info_audition]
   SET [entrepreneur_name] = ?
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
      ,[entrepreneur_other] = ?
 WHERE [en_id] = ?";

 
    //   $sql = "INSERT INTO [dbo].[info_audition]
    //        ([en_id],[entrepreneur_name]
    //        ,[entrepreneur_email]
    //        ,[entrepreneur_age]
    //        ,[entrepreneur_tell]
    //        ,[entrepreneur_line]
    //        ,[your_personality]
    //        ,[equipment]
    //        ,[equipment_file]
    //        ,[teammates]
    //        ,[entrepreneur_about]
    //        ,[entrepreneur_job]
    //        ,[entrepreneur_inspiration]
    //        ,[entrepreneur_hobbies]
    //        ,[entrepreneur_impulse]
    //        ,[entrepreneur_influence]
    //        ,[entrepreneur_obstacle]
    //        ,[entrepreneur_memory]
    //        ,[entrepreneur_status]
    //        ,[entrepreneur_individuality]
    //        ,[entrepreneur_feeling]
    //        ,[entrepreneur_idcard]
    //        ,[entrepreneur_other])
    //  VALUES
    //        (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
      $stmt= $this->consql->prepare($sql);
      $stmt->execute([ $entrepreneur_name,$entrepreneur_email,$entrepreneur_age,$entrepreneur_tell,$entrepreneur_line,$your_personality,
      $equipment,$entrepreneur_file,$teammates,$entrepreneur_about,$entrepreneur_inspiration,$entrepreneur_hobbies,$entrepreneur_impulse,$entrepreneur_impulse,
      $entrepreneur_influence, $entrepreneur_obstacle,$entrepreneur_memory,$entrepreneur_status,$entrepreneur_individuality,$entrepreneur_feeling,$entrepreneur_idcard,$entrepreneur_other,$en_id]);

      //------------------------------info entrepreneur---------------------------------//

       //------------------------------info business---------------------------------//
      
      $business_name = $data["business_name"];
      $business_status = $data["business_status"];
      $business_type = $data["business_type"];
      $business_concept = $data["business_concept"];
      $investment = $data["investment"];
      $share = $data["share"];
      $sale_year_1 = $data["sale_year_1"];
      $sale_1 = $data["sale_1"];
      $profit_1 = $data["profit_1"];
      $profit_sale_1 = $data["profit_sale_1"];
      $sale_year_2 = $data["sale_year_2"];
      $sale_2 = $data["sale_2"];
      $profit_2 = $data["profit_2"];
      $profit_sale_2 = $data["profit_sale_2"];
      $sale_year_3 = $data["sale_year_3"];
      $sale_3 = $data["sale_3"];
      $profit_3 = $data["profit_3"];
      $profit_sale_3 = $data["profit_sale_3"];
      $patent = $data["patent"];
      $business_competitor = $data["business_competitor"];
      $selling_point = $data["selling_point"];
      $market_share = $data["market_share"];
      $company_registration = $data["company_registration"];
      $company_location = $data["company_location"];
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


    //   $sql = "INSERT INTO [dbo].[info_business]
    //        ([en_id]
    //        ,[business_name]
    //        ,[business_status]
    //        ,[business_type]
    //        ,[business_concept]
    //        ,[investment]
    //        ,[share]
    //        ,[sale_year_1]
    //        ,[sale_1]
    //        ,[profit_1]
    //        ,[profit_sale_1]
    //        ,[sale_year_2]
    //        ,[sale_2]
    //        ,[profit_2]
    //        ,[profit_sale_2]
    //        ,[sale_year_3]
    //        ,[sale_3]
    //        ,[profit_3]
    //        ,[profit_sale_3]
    //        ,[patent]
    //        ,[business_competitor]
    //        ,[selling_point]
    //        ,[market_share]
    //        ,[company_registration]
    //        ,[company_location]
    //        ,[company_other]
    //        ,[owner_name]
    //        ,[period_exchange]
    //        ,[distribution]
    //        ,[customer_base]
    //        ,[partner]
    //        ,[goal_customer]
    //        ,[manufacturer_main]
    //        ,[manufacturer_new]
    //        ,[production_time]
    //        ,[cost_per_piece]
    //        ,[wholesale_per_piece]
    //        ,[retail_per_piece]
    //        ,[turnover]
    //        ,[gross_profit]
    //        ,[net_profitg]
    //        ,[ever_joint_venture]
    //        ,[personal_investment]
    //        ,[debt]
    //        ,[sales_forecast]
    //        ,[profit_forecast]
    //        ,[funding_shark]
    //        ,[company_certificate]
    //        ,[shareholders]
    //        ,[financial_statements]
    //        ,[business_model]
    //        ,[business_plan]
    //        ,[pitch_deck])
    //  VALUES
    //        (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
    $sql = "UPDATE [dbo].[info_business]
   SET [business_name] = ?
      ,[business_status] = ?
      ,[business_type] = ?
      ,[business_concept] = ?
      ,[investment] = ?
      ,[share] = ?
      ,[sale_year_1] = ?
      ,[sale_1] = ?
      ,[profit_1] = ?
      ,[profit_sale_1] = ?
      ,[sale_year_2] = ?
      ,[sale_2] = ?
      ,[profit_2] = ?
      ,[profit_sale_2] = ?
      ,[sale_year_3] = ?
      ,[sale_3] = ?
      ,[profit_3] = ?
      ,[profit_sale_3] = ?
      ,[patent] = ?
      ,[business_competitor] = ?
      ,[selling_point] = ?
      ,[market_share] = ?
      ,[company_registration] = ?
      ,[company_location] = ?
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
      $stmt->execute([ $business_name,$business_status,$business_type,$business_concept,$investment,$share,$sale_year_1,$sale_1,$profit_1,$profit_sale_1,
    $sale_year_2,$sale_2,$profit_2,$profit_sale_2,$sale_year_3,$sale_3,$profit_3,$profit_sale_3,$patent,$business_competitor,$selling_point,$market_share,$company_registration,$company_location,
  $company_other,$owner_name,$period_exchange,$distribution,$customer_base,$partner,$goal_customer,$manufacturer_main,$manufacturer_new,$production_time,$manufacturer_new,
  $production_time,$cost_per_piece,$retail_per_piece,$turnover,$gross_profit,$net_profitg,$ever_joint_venture,$personal_investment,$debt,$sales_forecast,$profit_forecast,$funding_shark, $company_certificate,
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

    
  }
?>
