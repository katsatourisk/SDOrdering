<?php


session_start();
header('Content-Type: application/json');


$ok=0;
$CrossDomainData=0;
$lifetime=18000;
$currentusrid = '1';
$currCustomerId = '1';


setcookie(session_name(),session_id(),time()+$lifetime);
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
    $currCustomerId = $_SESSION['cust_id'];
    $ok=1;
}


require ("RSfunctions.php");
require_once "/home/ddrg/vendor/autoload.php";



$DebugON_EFTCLOUD_POS ="0";



$currDttm = getCurrentMysqlDateTime();

$param = "NONE";
$inRawData="";
$inParamsArr = array();
$resultArr =  array();



$id = "NONE";


$mypost = file_get_contents('php://input');
$MyJData = json_decode(stripslashes($mypost));
$inDataArrSize = 0;
try{
    $inDataArrSize = sizeof($MyJData);
} catch (Exception $e) {
    //Do Something
}



$param = "NONE";
$posDevId = "0";
$paylineId = "0";



try {
    $param = $argv[1];
    $ok=1;
} catch (Exception $e) {
    //DO NOTHING
}


try {
    $posDevId = $argv[2];
    $paylineId = $argv[3];
} catch (Exception $e) {
    //DO NOTHING
}



$currDttm = getCurrentMysqlDateTime();




//**********************************************************************************************************
//**********************************************************************************************************
//**********************************************************************************************************







//*******************************************
function httpsReq_RegisterNewCompanyToCloudPosDriver($inDebug="1"){
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //LogDebugDataInTempTable("httpsReq_RegisterNewCompanyToCloudPosDriver  GO ..................");
    
    
    if($inDebug=="1"){
        $DebugTxt = $conn->real_escape_string("httpsReq_RegisterNewCompanyToCloudPosDriver  GO ..................");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }

    
    
  

    
    $CurrCompName = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_NAME'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $CurrCompName = $row100[1];     }
    $rs100->free();
    
    $CurrCompVatNum = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_VATNUMBER'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $CurrCompVatNum = $row100[1];     }
    $rs100->free();
    
    $CurrCompMail = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_EMAIL'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $CurrCompMail = $row100[1];     }
    $rs100->free();
    
    
    $myCloudPosKEYBearer = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'CLOUDPOS_TOKEN'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    
        $CurrISRkey = $row100[1];
        $myCloudPosKEYBearer = "Bearer ".$CurrISRkey;
    }
    $rs100->free();
    
    
    

    
    $requestArr =array();
    $requestArr["name"] = $CurrCompName;
    $requestArr["vat_number"] = $CurrCompVatNum;
    $requestArr["email"] = $CurrCompMail;
    $JsonRequesData = json_encode($requestArr);
    
    if($inDebug=="1"){
        
        $DebugTxt = $conn->real_escape_string("myParoxosKEYBearer: $myCloudPosKEYBearer.");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
        $DebugTxt = $conn->real_escape_string("JsonRequesData: $JsonRequesData.");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    
    $myCloudPosUrl = "https://billing-dev.businesscloud.gr/api/v2/register";
    
    $client = new \GuzzleHttp\Client();
    
    
    $ResponceStatusCode = "NONE";
    $replyToken = "NONE";
    $replyPswd="NONE";
    
    
    try{
        $raw_response = $client->request ('POST', $myCloudPosUrl, [
            'headers' => [
                'Authorization' => $myCloudPosKEYBearer,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                
            ],
            'body' => $JsonRequesData,
            'http_errors' => false,
        ]);
     
        $ResponceStatusCode = $raw_response->getStatusCode();
        $response = $raw_response->getBody()->getContents();
        $responseArr = array();
        $responseArr = json_decode($response,true);
        
        
        
        if($inDebug=="1"){
            $DebugTxt = $conn->real_escape_string("Register  ResponceStatusCode:$ResponceStatusCode  responseArr: $responseArr ");
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
      
        }
        
        $replyToken = $conn->real_escape_string($responseArr["token"]);
        $replyPswd = $conn->real_escape_string($responseArr["password"]);
        
        
        
    }catch (Exception $ex01){
        //No Internet Or InvPortal Connection Scenario
       // LogDebugDataInTempTable("PAROXOS-InvPortal-PHP  Connection ERROR  ");
        //  paroxos_invpoprtal_TakeCareOfResponceNoConnectERROR($inParId,$ex01,"Seems No Connection",  "1");
        $DebugTxt = $conn->real_escape_string("PAROXOS-InvPortal-PHP  Connection ERROR  ");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
    }
    
    
    if($replyToken!="NONE"){
        $sql200 = "UPDATE posvendors SET vendortoken='$replyToken' WHERE id=5";
        $conn->query($sql200);
        $sql200 = "UPDATE posvendors SET vendorpswd='$replyPswd' WHERE id=5";
        $conn->query($sql200);
    }
    

    
    $conn->close();
    
 
    
    return $replyToken;
}











//*******************************************
function httpsReq_ResetCompanyApiTokenToCloudPosDriver($inDebug="1"){
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //LogDebugDataInTempTable("httpsReq_ResetCompanyApiTokenToCloudPosDriver  GO ..................");
    
    
    if($inDebug=="1"){
        $DebugTxt = $conn->real_escape_string("httpsReq_ResetCompanyApiTokenToCloudPosDriver  GO ..................");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    
    
    
    $CurrCompVatNum = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_VATNUMBER'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $CurrCompVatNum = $row100[1];     }
    $rs100->free();
    
  
    $myCloudPosKEYBearer = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'CLOUDPOS_TOKEN'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $CurrISRkey = $row100[1];
        $myCloudPosKEYBearer = "Bearer ".$CurrISRkey;
    }
    $rs100->free();
    
    
    
    
    
    $requestArr =array();
    $requestArr["vat_number"] = $CurrCompVatNum;
    $requestArr["delete_existing"] = false;
    $JsonRequesData = json_encode($requestArr);
    
    if($inDebug=="1"){
        
        $DebugTxt = $conn->real_escape_string("myParoxosKEYBearer: $myCloudPosKEYBearer.");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
        $DebugTxt = $conn->real_escape_string("JsonRequesData: $JsonRequesData.");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    
    $myCloudPosUrl = "https://billing-dev.businesscloud.gr/api/v2/reset";
    
    $client = new \GuzzleHttp\Client();
    
    
    $ResponceStatusCode = "NONE";
    $replyToken = "NONE";
    $replyPswd="NONE";
    
    
    try{
        $raw_response = $client->request ('POST', $myCloudPosUrl, [
            'headers' => [
                'Authorization' => $myCloudPosKEYBearer,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                
            ],
            'body' => $JsonRequesData,
            'http_errors' => false,
        ]);
        
        $ResponceStatusCode = $raw_response->getStatusCode();
        $response = $raw_response->getBody()->getContents();
        $responseArr = array();
        $responseArr = json_decode($response,false);
        
        
        
        if($inDebug=="1"){
            $DebugTxt = $conn->real_escape_string("Register  ResponceStatusCode:$ResponceStatusCode  responseArr: $responseArr ");
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
            
        }
        
        $replyToken = $conn->real_escape_string($responseArr["token"]);
        
        
        
    }catch (Exception $ex01){
        //No Internet Or InvPortal Connection Scenario
        // LogDebugDataInTempTable("PAROXOS-InvPortal-PHP  Connection ERROR  ");
        //  paroxos_invpoprtal_TakeCareOfResponceNoConnectERROR($inParId,$ex01,"Seems No Connection",  "1");
        $DebugTxt = $conn->real_escape_string("PAROXOS-InvPortal-PHP  Connection ERROR  ");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
    }
    
    
    if($replyToken!="NONE"){
        $sql200 = "UPDATE posvendors SET vendortoken='$replyToken' WHERE id=5";
        $conn->query($sql200);
    }
    
    
    
    $conn->close();
    
    
    
    return $replyToken;
}









//*******************************************
function httpsReq_DeleteAllandResetCompanyApiTokenToCloudPosDriver($inDebug="1"){
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //LogDebugDataInTempTable("httpsReq_ResetCompanyApiTokenToCloudPosDriver  GO ..................");
    
    
    if($inDebug=="1"){
        $DebugTxt = $conn->real_escape_string("httpsReq_ResetCompanyApiTokenToCloudPosDriver  GO ..................");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    
    
    
    $CurrCompVatNum = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_VATNUMBER'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $CurrCompVatNum = $row100[1];     }
    $rs100->free();
    
    
    $myCloudPosKEYBearer = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'CLOUDPOS_TOKEN'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $CurrISRkey = $row100[1];
        $myCloudPosKEYBearer = "Bearer ".$CurrISRkey;
    }
    $rs100->free();
    
    
    
    
    
    $requestArr =array();
    $requestArr["vat_number"] = $CurrCompVatNum;
    $requestArr["delete_existing"] = true;
    $JsonRequesData = json_encode($requestArr);
    
    if($inDebug=="1"){
        
        $DebugTxt = $conn->real_escape_string("myParoxosKEYBearer: $myCloudPosKEYBearer.");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
        $DebugTxt = $conn->real_escape_string("JsonRequesData: $JsonRequesData.");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    
    $myCloudPosUrl = "https://billing-dev.businesscloud.gr/api/v2/reset";
    
    $client = new \GuzzleHttp\Client();
    
    
    $ResponceStatusCode = "NONE";
    $replyToken = "NONE";
    $replyPswd="NONE";
    
    
    try{
        $raw_response = $client->request ('POST', $myCloudPosUrl, [
            'headers' => [
                'Authorization' => $myCloudPosKEYBearer,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                
            ],
            'body' => $JsonRequesData,
            'http_errors' => false,
        ]);
        
        $ResponceStatusCode = $raw_response->getStatusCode();
        $response = $raw_response->getBody()->getContents();
        $responseArr = array();
        $responseArr = json_decode($response,false);
        
        
        
        if($inDebug=="1"){
            $DebugTxt = $conn->real_escape_string("Register  ResponceStatusCode:$ResponceStatusCode  responseArr: $responseArr ");
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
            
        }
        
        $replyToken = $conn->real_escape_string($responseArr["token"]);
        
        
        
    }catch (Exception $ex01){
        //No Internet Or InvPortal Connection Scenario
        // LogDebugDataInTempTable("PAROXOS-InvPortal-PHP  Connection ERROR  ");
        //  paroxos_invpoprtal_TakeCareOfResponceNoConnectERROR($inParId,$ex01,"Seems No Connection",  "1");
        $DebugTxt = $conn->real_escape_string("PAROXOS-InvPortal-PHP  Connection ERROR  ");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
    }
    
    
    if($replyToken!="NONE"){
        $sql200 = "UPDATE posvendors SET vendortoken='$replyToken' WHERE id=5";
        $conn->query($sql200);
    }
    
    
    
    $conn->close();
    
    
    
    return $replyToken;
}














//*******************************************
function httpsReq_TestCompanyLoginToCloudPosDriver($inID, $inDebug="1"){
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //LogDebugDataInTempTable("httpsReq_TestCompanyLoginToCloudPosDriver  GO ..................");
    
    
    if($inDebug=="1"){
        $DebugTxt = $conn->real_escape_string("httpsReq_TestCompanyLoginToCloudPosDriver  GO ..................");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $sql200 = "UPDATE posvendors SET sysmsg='' WHERE id=5";
    $conn->query($sql200);
    
   
    
    $myCloudPosKEYBearer = "NONE";
   // $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'CLOUDPOS_TOKEN'";
    
    $sql100 = "SELECT id,vendortoken FROM posvendors WHERE id=$inID";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $CurrISRkey = $row100[1];
        $myCloudPosKEYBearer = "Bearer ".$CurrISRkey;
    }
    $rs100->free();
    
    
    
    
    
    //$requestArr =array();
    //$requestArr["vat_number"] = $CurrCompVatNum;
    //$JsonRequesData = json_encode($requestArr);
    
   
    
    
    
    $myCloudPosUrl = "https://billing-dev.businesscloud.gr/api/v2/login";
    
    $client = new \GuzzleHttp\Client();
    
    
    $ResponceStatusCode = "NONE";
    $SrvReply="NONE";
    
    //  'body' => $JsonRequesData,
    
    
    try{
        $raw_response = $client->request ('POST', $myCloudPosUrl, [
            'headers' => [
                'Authorization' => $myCloudPosKEYBearer,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'http_errors' => false,
        ]);
        
        $ResponceStatusCode = $raw_response->getStatusCode();
        $response = $raw_response->getBody()->getContents();
        $responseArr = array();
        $responseArr = json_decode($response,false);
  
        
        
        if($inDebug=="1"){
            $DebugTxt = $conn->real_escape_string("Register  ResponceStatusCode:$ResponceStatusCode  responseArr: $responseArr ");
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
            
        }
        
        $SrvReply = $conn->real_escape_string($responseArr["link"]);
        
        
        
    }catch (Exception $ex01){
        $DebugTxt = $conn->real_escape_string("httpsReq_TestCompanyLoginToCloudPosDriver  Connection ERROR  ");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
    }
    
    
    if($SrvReply!="NONE"){
        $sql200 = "UPDATE posvendors SET sysmsg='$SrvReply' WHERE id=$inID";
        $conn->query($sql200);
    }
    
    
    
    $conn->close();
    
    
    
    return "OK";
}







//*******************************************
function httpsReq_ViewPosTerminalsFromCloudPosDriver($inDebug="1"){
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //LogDebugDataInTempTable("httpsReq_ViewPosTerminalsFromCloudPosDriver  GO ..................");
    
    
    if($inDebug=="1"){
        //$conn->query("DELETE FROM temp");
        $DebugTxt = $conn->real_escape_string("httpsReq_ViewPosTerminalsFromCloudPosDriver  GO ..................");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $sql200 = "UPDATE posvendors SET sysmsg='' WHERE id=5";
    $conn->query($sql200);
    
        
    $myCloudPosKEYBearer = "NONE";
    //$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'CLOUDPOS_TOKEN'";
    $sql100 = "SELECT id,vendortoken FROM posvendors WHERE id=5";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $CurrISRkey = $row100[1];
        $myCloudPosKEYBearer = "Bearer ".$CurrISRkey;
    }
    $rs100->free();
    

    
    
    $myCloudPosUrlterm = "https://billing-dev.businesscloud.gr/api/v2/terminals";
    
    
    
    
    $client = new \GuzzleHttp\Client();
    $ResponceStatusCode = "NONE";
    $SrvReply="NONE";
    
    
    
    try{
        

        
        $raw_response = $client->request ('GET', $myCloudPosUrlterm, [
            'headers' => [
                'Authorization' => $myCloudPosKEYBearer,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'http_errors' => false,
        ]);
      
        
        
        
        
       $ResponceStatusCode = $raw_response->getStatusCode();
       $response = $raw_response->getBody()->getContents();
        
       //$response = $raw_response->getBody();
        
        
        
        $responseArr = array();
        $responseArr = json_decode($response,false);
        
    
            //$DebugTxt = $conn->real_escape_string("Register  ResponceStatusCode:$ResponceStatusCode  responseArr: $responseArr ");.
            $DebugTxt = $conn->real_escape_string("Register  ResponceStatusCode:$ResponceStatusCode  response: $response ");
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
     
     
        
            
         $responseArrDATAarr = array();
         $responseArrDATAarr = json_encode($responseArr["data"]);
         $SrvReply = $conn->real_escape_string($responseArrDATAarr);
       // $SrvReply = $conn->real_escape_string($responseArr["data"]);
        //$SrvReply = $conn->real_escape_string("Response:  ".$response);
        
        
        
    }catch (Exception $ex01){
        $DebugTxt = $conn->real_escape_string("httpsReq_ViewPosTerminalsFromCloudPosDriver  Connection ERROR  ");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
    }
    
   
    
    if($SrvReply!="NONE"){
        $sql200 = "UPDATE posvendors SET sysmsg='$SrvReply' WHERE id=5";
        
        $DebugTxt = $conn->real_escape_string("sql200:  $sql200");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
        $conn->query($sql200);
    }
    
    
    
    $conn->close();
    
    
    
    return "OK";
}








function httpsReq_CloudPosDriverGetPayed($inPosDevId,  $inPaymentLineId,  $inDebug="1"){
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $replyID = "NONE";
    
    
    if($inDebug=="1"){
        $DebugTxt = $conn->real_escape_string("httpsReq_CloudPosDriverGetPayed  GO ...  dev: $inPosDevId  ln:$inPaymentLineId ...............");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    $requestArr = array();
    $requestArr["provider_data"] = array();
    $requestArr["pos_options"]  = array();
    $requestArr["customer"]  = array();
    

    $CurrParoxosId = "1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $CurrParoxosId = $row100[1];     }
    $rs100->free();
    
    
    $CurrISRCode = "000";
    $sql100 = "SELECT id,`aadeproviderid` FROM paroxoi WHERE `id` = '$CurrParoxosId'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $CurrISRCode = $row100[1];     }
    $rs100->free();
    $requestArr["provider_data"]["provider_id"] = $CurrISRCode;
    
    
    
    
    $PosDeviceName = "NONE";
    $sql100 = "SELECT id,`vdevname` FROM posdevices WHERE `id` = '$inPosDevId'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PosDeviceName = $row100[1];     }
    $rs100->free();
    $requestArr["terminal"] =$PosDeviceName;
    
    
    
    
    $sql10 = "SELECT t1.id, t1.ammount, t1.tips, t1.psign, t1.psignstring , 
                     t2.id AS pId, t2.dttm AS pdttm,
                     t3.id AS parId, t3.signature AS parSignature, t3.fk_customers AS parCustId, t3.cust_name AS parCustName
              FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id LEFT JOIN parastatika t3 ON t2.fk_parastatika=t3.id
              WHERE t1.id=$inPaymentLineId";
    
    if($inDebug=="1"){
        $DebugTxt = $conn->real_escape_string("sql10:  $sql10");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $requestArr["value"] = $row10[1];
        $requestArr["tip"] = $row10[2];
        $requestArr["internal_comments"] = "paymentLineId:".$row10[0];
        
        $requestArr["provider_data"]["signature"] = $row10[3];
        $requestArr["provider_data"]["data"] = $row10[4];
        
        $requestArr["pos_options"]["instalments"] = 1;
        $requestArr["pos_options"]["preload"] = true;
        $requestArr["customer"]["name"] =  $row10[10];
        $requestArr["customer"]["identifier"] =  $row10[9];
        
    }
    $rs10->free();
    
    
    
    $JsonRequesData = json_encode($requestArr);
    
    
    
    $myCloudPosKEYBearer = "NONE";
    $sql100 = "SELECT id,vendortoken FROM posvendors WHERE id=5";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $CurrISRkey = $row100[1];
        $myCloudPosKEYBearer = "Bearer ".$CurrISRkey;
    }
    $rs100->free();
    
    
    
    
    if($inDebug=="1"){
        $DebugTxt = $conn->real_escape_string("httpsReq_CloudPosDriverGetPayed myCloudPosKEYBearer: $myCloudPosKEYBearer");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        $DebugTxt = $conn->real_escape_string("httpsReq_CloudPosDriverGetPayed JsonRequesData: $JsonRequesData");
        $DebugTxt = "httpsReq_CloudPosDriverGetPayed JsonRequesData: $JsonRequesData";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    
    
    $myCloudPosUrl = "https://billing-dev.businesscloud.gr/api/v2/transactions";
    
    $client = new \GuzzleHttp\Client();
    
    
    $ResponceStatusCode = "NONE";
    $replyID = "NONE";
    $replyLink="NONE";
    
    
    try{
        $raw_response = $client->request ('POST', $myCloudPosUrl, [
            'headers' => [
                'Authorization' => $myCloudPosKEYBearer,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                
            ],
            'body' => $JsonRequesData,
            'http_errors' => false,
        ]);
        
        $ResponceStatusCode = $raw_response->getStatusCode();
        $response = $raw_response->getBody()->getContents();
        $responseArr = array();
        $responseArr = json_decode($response,true);
        
        
        
        if($inDebug=="1"){
            $DebugTxt = $conn->real_escape_string("GetPayed  ResponceStatusCode:$ResponceStatusCode  response: $response ");
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
            
        }
        
        $replyID = $conn->real_escape_string($responseArr["id"]);
        $replyLink = $conn->real_escape_string($responseArr["link"]);
        
        
        
    }catch (Exception $ex01){
        $DebugTxt = $conn->real_escape_string("PAROXOS-InvPortal-PHP  Connection ERROR  ");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
    }
    
    
    
    if($replyID!="NONE"){
        $currDttm = getCurrentMysqlDateTime();
        $currLineRemarks = $requestArr["terminal"]." ".$currDttm;
        $currLineRemarks = $conn->real_escape_string($currLineRemarks);
        $sql200 = "UPDATE paymentlines SET posid='$replyID',remarks='$currLineRemarks' WHERE id=$inPaymentLineId";
        $conn->query($sql200);
    }
    
    
    
    
    
    $conn->close();
    
    
    
    return $replyID;
    
}












//*****************************************************************************************

function httpsReq_CloudPosDriverCreateNewPOSpaymentRequest($inPosDevId,  $inPaymentLineId,  $inDebug="1"){

    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $replyID = "NONE";
    //LogDebugDataInTempTable("httpsReq_RegisterNewCompanyToCloudPosDriver  GO ..................");
    
    
    if($inDebug=="1"){
        $DebugTxt = $conn->real_escape_string("httpsReq_CloudPosDriverCreateNewPOSpaymentRequest  GO .....dev: $inPosDevId  ln: $inPaymentLineId .............");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    $requestArr = array();
         
    
    $myCloudPosKEYBearer = "NONE";
    
    $sql100 = "SELECT id,  IF(testmode=0, par_key, test_parkey) AS myKey,
                token, refreshtoken, tokenlimitdttm   FROM paroxoi WHERE id=4";

    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $CurrISRkey = $row100[1];
        $myCloudPosKEYBearer = "Bearer ".$CurrISRkey;
    }
    $rs100->free();
    
    
    
    $CurrParoxosAFM = "1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_VATNUMBER'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $CurrParoxosAFM = $row100[1];     }
    $rs100->free();
    $requestArr["issuer"]  = $CurrParoxosAFM;
    
    
    
    
    $PosTID = "NONE";
    $sql100 = "SELECT id,`tid` FROM posdevices WHERE `id` = '$inPosDevId'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PosTID = $row100[1];     }
    $rs100->free();
    $requestArr["terminal"] =$PosTID;
    
    
    
    $PosDevTypeName = "NONE";
    $sql100 = "SELECT t1.id,t2.`param`
               FROM posdevices t1 LEFT JOIN posdevtypes t2 ON t1.fk_posdevtypes=t2.id
              WHERE t1.id='$inPosDevId'";
    
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PosDevTypeName = $row100[1];     }
    $rs100->free();
    $requestArr["type"] =$PosDevTypeName;
    
    
    
    
    //                  0          1      2
    //                 3          4  
    //                            5          6                 7              8                    9             10
    //                          11                     12
    $sql10 = "SELECT t1.id, t1.ammount, t1.tips,  
                     t2.id AS pId, t2.dttm AS pdttm,  
                     t3.id AS parId,  t3.totalnetval,  t3.totalvatammount, t3.totalgrossval , t3.mydatauid, t3.mydatamark, 
                     t6.id AS pdtId, t6.`param` AS pdtParam  
              FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id LEFT JOIN parastatika t3 ON t2.fk_parastatika=t3.id  
                  LEFT JOIN paytypes t4 ON t1.fk_paytypes=t4.id LEFT JOIN posdevices t5 ON t4.fk_posdevices=t5.id 
                  LEFT JOIN posdevtypes t6 ON t5.fk_posdevtypes=t6.id  
              WHERE t1.id=$inPaymentLineId";
    
    if($inDebug=="1"){
        $DebugTxt = $conn->real_escape_string("httpsReq_CloudPosDriverCreateNewPOSpaymentRequest sql10:  $sql10");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $requestArr["payment_amount"] = $row10[1];
        //$requestArr["tip"] = $row10[2];
        $requestArr["net_value"] = $row10[6];
        $requestArr["vat_amount"] = $row10[7];
        $requestArr["gross_value"] = $row10[8];
        $requestArr["uid"] = $row10[9];
        
        $requestArr["type"] = $row10[12];
        $requestArr["mark"] = $row10[10];
    }
    $rs10->free();
    
   
    $JsonRequesData = json_encode($requestArr);
    
    
    
    if($inDebug=="1"){
        
        $DebugTxt = $conn->real_escape_string("httpsReq_CloudPosDriverCreateNewPOSpaymentRequest myCloudPosKEYBearer: $myCloudPosKEYBearer");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
        $DebugTxt = $conn->real_escape_string("httpsReq_CloudPosDriverCreateNewPOSpaymentRequest JsonRequesData: $JsonRequesData");
        $DebugTxt = "httpsReq_CloudPosDriverCreateNewPOSpaymentRequest JsonRequesData: $JsonRequesData";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    

    
    $myCloudPosUrl = "https://dev.invoiceportal.gr/api/v2/signature";
    
    $client = new \GuzzleHttp\Client();
    
    
    $ResponceStatusCode = "NONE";
    $replySignature = "NONE";
    $replyData="NONE";
    
    
    try{
        $raw_response = $client->request ('POST', $myCloudPosUrl, [
            'headers' => [
                'Authorization' => $myCloudPosKEYBearer,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                
            ],
            'body' => $JsonRequesData,
            'http_errors' => false,
        ]);
        
        $ResponceStatusCode = $raw_response->getStatusCode();
        $response = $raw_response->getBody()->getContents();
        $responseArr = array();
        $responseArr = json_decode($response,true);
        
        
        
        if($inDebug=="1"){
            $DebugTxt = $conn->real_escape_string("GetPayed  ResponceStatusCode:$ResponceStatusCode  response: $response ");
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
            
        }
        
        $replySignature = $conn->real_escape_string($responseArr["signature"]);
        $replyData = $conn->real_escape_string($responseArr["data"]);
        
        
        
    }catch (Exception $ex01){
        $DebugTxt = $conn->real_escape_string("PAROXOS-InvPortal-PHP  Connection ERROR  ");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
    }
    

    
    if($replySignature!="NONE"){
        $currDttm = getCurrentMysqlDateTime();
        $currLineRemarks = $requestArr["terminal"]." ".$currDttm;
        $currLineRemarks = $conn->real_escape_string($currLineRemarks);
        $sql200 = "UPDATE paymentlines SET psign='$replySignature',psignstring='$replyData'  WHERE id=$inPaymentLineId";
        
        $DebugTxt = $conn->real_escape_string("PAROXOS-InvPortal-PHP  sql200:  $sql200   ");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        $conn->query($sql200);
        //$sql200 = "UPDATE posvendors SET remarks='$replyLink' WHERE id=$inPaymentLineId";
        //$conn->query($sql200);
    }
     
    
    $conn->close();
    
    
    
    return $replySignature;
    
}




















function httpsReq_CloudPosDriverCheckPaymentStatus($inPosDevId,  $inPaymentLineId,  $inDebug="1"){
    
    
    $inDebug="1";
    
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $replyID = "NONE";
    //LogDebugDataInTempTable("httpsReq_RegisterNewCompanyToCloudPosDriver  GO ..................");
    
    
    if($inDebug=="1"){
        $DebugTxt = $conn->real_escape_string("httpsReq_CloudPosDriverCheckPaymentStatus  GO ..................");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    $requestArr = array();
   
    
    $CurrParoxosId = "1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $CurrParoxosId = $row100[1];     }
    $rs100->free();
    
    
    $CurrISRCode = "000";
    $sql100 = "SELECT id,`aadeproviderid` FROM paroxoi WHERE `id` = '$CurrParoxosId'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $CurrISRCode = $row100[1];     }
    $rs100->free();
    $requestArr["provider_data"]["provider_id"] = $CurrISRCode;
    
    
    
    
    $PosDeviceName = "NONE";
    $sql100 = "SELECT id,`vdevname` FROM posdevices WHERE `id` = '$inPosDevId'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PosDeviceName = $row100[1];     }
    $rs100->free();
    $requestArr["terminal"] =$PosDeviceName;
    
    
    $CurrPaymentUid = "0";
    $sql10 = "SELECT id,IFNULL(posid,'0') FROM paymentlines WHERE id=$inPaymentLineId";

    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $CurrPaymentUid = $row10[1];
    }
    $rs10->free();
    
    
       
    
    $myCloudPosKEYBearer = "NONE";
    //$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'CLOUDPOS_TOKEN'";
    $sql100 = "SELECT id,vendortoken FROM posvendors WHERE id=5";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $CurrISRkey = $row100[1];
        $myCloudPosKEYBearer = "Bearer ".$CurrISRkey;
    }
    $rs100->free();
    
    
    $myCloudPosUrl = "https://billing-dev.businesscloud.gr/api/v2/transactions/$CurrPaymentUid";
    
    if($inDebug=="1"){
        
        $DebugTxt = $conn->real_escape_string("httpsReq_CloudPosDriverCheckPaymentStatus myCloudPosKEYBearer: $myCloudPosKEYBearer");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        $DebugTxt = $conn->real_escape_string("httpsReq_CloudPosDriverCheckPaymentStatus url: $myCloudPosUrl");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
    }
    
    
    
    
    
    //+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    
    $client = new \GuzzleHttp\Client();
    
    
    $ResponceStatusCode = "NONE";
    $replyPosID = "NONE";
    $replyLink="NONE";
    $tipAmmount="0.00";
    
    try{
        $raw_response = $client->request ('GET', $myCloudPosUrl, [
            'headers' => [
                'Authorization' => $myCloudPosKEYBearer,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                
            ],
            'http_errors' => false,
        ]);
        
        $ResponceStatusCode = $raw_response->getStatusCode();
        $response = $raw_response->getBody()->getContents();
        $responseArr = array();
        $responseArr = json_decode($response,true);
        $responseArrJSON = json_encode($responseArr);
        
        
        
        
        if($inDebug=="1"){
            //$DebugTxt = $conn->real_escape_string("GetPayed  ResponceStatusCode:$ResponceStatusCode  response: $response ");
            $DebugTxt = "GetPayed  ResponceStatusCode:$ResponceStatusCode  response: $response ";
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
            
        }
        //oooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooo
        $replyPosID = $conn->real_escape_string($responseArr["id"]);
        $replyStatus = $conn->real_escape_string($responseArr["status"]);
        $tipAmmount=  $conn->real_escape_string($responseArr["tip"]);
        $aadeTransactionId = $conn->real_escape_string($responseArr["payment"]["aade_transaction_id"]);
        
        
        
    }catch (Exception $ex01){
        //No Internet Or InvPortal Connection Scenario
        // LogDebugDataInTempTable("PAROXOS-InvPortal-PHP  Connection ERROR  ");
        //  paroxos_invpoprtal_TakeCareOfResponceNoConnectERROR($inParId,$ex01,"Seems No Connection",  "1");
        $DebugTxt = $conn->real_escape_string("PAROXOS-InvPortal-PHP  Connection ERROR  ");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
    }
    
    
    
    if($ResponceStatusCode=="200"){
        $currDttm = getCurrentMysqlDateTime();
        //$currLineReply = $responseArrJSON;
        //$responseArrJSON ;
        
        $tempMsg = $currDttm."  Status: ".$replyStatus;
        $tempMsg = "Status: ".$replyStatus." at:".$currDttm;
         // $tempMsg = preg_replace('/\?\//', '?', $tempMsg);
        //$tempMsg = str_replace('\\', '_', $tempMsg);
        //$tempMsg= $conn->real_escape_string($tempMsg);
        
        
        $sql200 = "UPDATE paymentlines SET tempmsg='$tempMsg',aadestatus='$replyStatus' WHERE id=$inPaymentLineId";
        if($replyStatus=="success"){
           $sql200 = "UPDATE paymentlines SET tempmsg='$tempMsg',tips='$tipAmmount',aadetransactionid='$aadeTransactionId',aadestatus='$replyStatus' WHERE id=$inPaymentLineId";
        }
        if($replyStatus=="pending"){
            $sql200 = "UPDATE paymentlines SET tempmsg='$tempMsg',aadestatus='$replyStatus' WHERE id=$inPaymentLineId";
        }
        
        
        if($inDebug=="1"){
            $DebugTxt = $conn->real_escape_string("GetPayed  sql200:$sql200  ");
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
            
        }
        
        
        $conn->query($sql200);
        
        
        
        //$sql200 = "UPDATE posvendors SET remarks='$replyLink' WHERE id=$inPaymentLineId";
        //$conn->query($sql200);
    }

    
    $conn->close();
    
    
    
    
    if($ResponceStatusCode=="200" && $replyStatus=="success"){
        httpsReq_UpdateInvoicePayments($inPaymentLineId,$inDebug);
        
    }
    
    return $replyPosID;
    
}

















function httpsReq_UpdateInvoicePayments($inPaymentLineId,  $inDebug="1"){
    
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    if($inDebug=="1"){
        $DebugTxt = $conn->real_escape_string("httpsReq_UpdateInvoicePayments  GO ..................##############......................");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $parastId="0";
    $parMARK = "NONE";
    $plineSignature = "NONE";
    $plineTransactionId = "NONE";
    $plinePaidAmmount = "0";
    $plineTip = "0";
    $plinecode = "7";
    
    
    //                  0       1          2        3                 4                      5                        6
    $sql10 = "SELECT t1.id,t1.ammount,t1.tips, t1.psign, t1.aadetransactionid ,  t3.id AS parId, t3.mydatamark AS parMark  
              FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id LEFT JOIN parastatika t3 ON t2.fk_parastatika=t3.id 
              WHERE t1.id=$inPaymentLineId  AND aadestatus='success'";
    
    if($inDebug=="1"){
        $DebugTxt = "sql10: $sql10";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $parastId =  $row10[5];
        $parMARK = $row10[6];
        $plineSignature  = $row10[3];
        $plineTransactionId  = $row10[4];
        $plinePaidAmmount  = $row10[1];
        $plineTip  = $row10[2];
    }
    $rs10->free();
    
    
    
    $PAROXOSID = "1";
    $myParoxosBaseApiUrl = "0.0.0.0";
    $myParoxosApiKEY = "NONE";
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
     
    $sql110 = "SELECT id, IF(testmode=0, apiurl , test_apiurl) AS myUrl, IF(testmode=0, par_key, test_parkey) AS myKey,
                token, refreshtoken, tokenlimitdttm   FROM paroxoi WHERE id=$PAROXOSID";
    $rs110 = $conn->query($sql110);
    while ($row110 = $rs110->fetch_array(MYSQLI_NUM)) {
        $myParoxosBaseApiUrl =  $row110[1];
        $myParoxosApiKEY = $row110[2];        
    }
    $rs110->free();
    
    
    $myParoxosApiKEY = "Bearer ".$myParoxosApiKEY;
    
    
    $requestArr = array();
    $requestArr["mark"] = $parMARK;
    $requestArr["payments"]  = array();
    
    $currPaymentArr = array();
    $currPaymentArr["signature"] = $plineSignature;
    $currPaymentArr["transaction_id"] = $plineTransactionId;
    $currPaymentArr["tip"] = $plineTip;
    $currPaymentArr["paid_amount"] = $plinePaidAmmount;
    $currPaymentArr["code"] = $plinecode;
    
    array_push($requestArr["payments"], $currPaymentArr);
    $JsonRequesData = json_encode($requestArr);
    
    $myProviderUrl = "https://dev.invoiceportal.gr/api/v2/payments";
    $client = new \GuzzleHttp\Client();
    $ResponceStatusCode = "NONE";
    
    
    
    
    if($inDebug=="1"){

        //$DebugTxt = $conn->real_escape_string("JsonRequesData: $JsonRequesData");
        $DebugTxt = "httpsReq_CloudPosDriverGetPayed JsonRequesData: $JsonRequesData";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    
    try{
        $raw_response = $client->request ('POST', $myProviderUrl, [
            'headers' => [
                'Authorization' => $myParoxosApiKEY,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                
            ],
            'body' => $JsonRequesData,
            'http_errors' => false,
        ]);
        
        $ResponceStatusCode = $raw_response->getStatusCode();
        $response = $raw_response->getBody()->getContents();
        $responseArr = array();
        $responseArr = json_decode($response,true);
        
        
        
        if($inDebug=="1"){
            $DebugTxt = $conn->real_escape_string("httpsReq_UpdateInvoicePayments  ResponceStatusCode:$ResponceStatusCode  response: $response ");
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
            
        }
        
       // $replyID = $conn->real_escape_string($responseArr["id"]);
       // $replyLink = $conn->real_escape_string($responseArr["link"]);
        
        
        
    }catch (Exception $ex01){
        $DebugTxt = $conn->real_escape_string("PAROXOS-InvPortal-PHP  Connection ERROR  ");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
    }
  

    $conn->close();
    
    
}







function checkRandonPendingPosPaymentStatus($inDebug="1"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    if($inDebug=="1"){
        $DebugTxt = $conn->real_escape_string("checkRandonPendingPosPaymentStatus  GO ..................");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    $currDttm = getCurrentMysqlDateTime();
    $RestBeginDate = getBeginDttmOfDate($currDttm);


    $PendingPaymentsArr=array();
    
    $sql10 = "SELECT t1.id, t1.ammount, t3.id AS pdId, t3.vdevname AS pdName , t5.dttm AS pDttm  
              FROM paymentlines t1 LEFT JOIN paytypes t2 ON t1.fk_paytypes=t2.id LEFT JOIN posdevices t3 ON t2.fk_posdevices=t3.id  
                LEFT JOIN posvendors t4 ON t3.fk_posvendors=t4.id   LEFT JOIN payments t5 ON t1.fk_payments=t5.id 
                WHERE t4.id=5 AND t4.isactive=1 AND t3.isactive=1 AND t2.isactive=1 AND t2.mydata=7 AND 
                t1.dttm>='$RestBeginDate'  AND t1.ammount>0 AND t1.aadestatus!='success' 
                ORDER BY t1.id LIMIT 500";
    
     if($DebugON=="1"){
        $debugTXT = "sql10: $sql10 ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($PendingPaymentsArr, $row10);
    }
    $rs10->free();
    
    $PendingPaymentsArrSize = sizeof($PendingPaymentsArr);
    
  
    
    if($PendingPaymentsArrSize>0){
        $PendingPaymentsArrSizeToChooseFrom = round(($PendingPaymentsArrSize*70/100),0);
        $ChosenArrIndex = rand(0,$PendingPaymentsArrSizeToChooseFrom);
        $currPosDevId = $PendingPaymentsArr[$ChosenArrIndex][2];
        $currPaymentLineId = $PendingPaymentsArr[$ChosenArrIndex][0];
        
        httpsReq_CloudPosDriverCheckPaymentStatus($currPosDevId,$currPaymentLineId,$inDebug);
        //httpsReq_CloudPosDriverCheckPaymentStatus($currPosDevId,$currPaymentLineId,"1");
    }
    
    
    
    
    
    $conn->close();
    
}









//**********************************************************************************************************
//**********************************************************************************************************
//**********************************************************************************************************
//**********************************************************************************************************
//**********************************************************************************************************
//**********************************************************************************************************
//**********************************************************************************************************
//**********************************************************************************************************
//**********************************************************************************************************
//**********************************************************************************************************
// MAIN

if($DebugON_EFTCLOUD_POS=="1"){
    $DebugTxt = "EFTPOS CLOUD_POS param:$param   GO! ########################################################";
    LogDebugDataInTempTable($DebugTxt);
    
  //  $DebugTxt = "EFTPOS CLOUD_POS param:$param    ok:$ok  id:$id  pswd:$pswd    inDataArrSize:$inDataArrSize";
   // LogDebugDataInTempTable($DebugTxt);
}




if($param=="CLOUDPOSREGISTERCOMPANY" &&  $ok==1){
    LogDebugDataInTempTable("EFTPOS CLOUDPOSREGISTERCOMPANY GO----------");
    $currReplyToken = httpsReq_RegisterNewCompanyToCloudPosDriver($DebugON_EFTCLOUD_POS);
}



//RESETCOMPANYTOKEN
if($param=="RESETCOMPANYTOKEN" &&  $ok==1){
    LogDebugDataInTempTable("EFTPOS RESETCOMPANYTOKEN  GO----------");
    $currReplyToken = httpsReq_ResetCompanyApiTokenToCloudPosDriver($DebugON_EFTCLOUD_POS);
}



//DELETEALLANDRESETCOMPANYTOKEN
if($param=="RESETCOMPANYTOKENall" &&  $ok==1){
    LogDebugDataInTempTable("EFTPOS RESETCOMPANYTOKEN  GO----------");
    $currReplyToken = httpsReq_DeleteAllandResetCompanyApiTokenToCloudPosDriver($DebugON_EFTCLOUD_POS);
}




//TESTCOMPANYLOGIN
if($param=="TESTCOMPANYLOGIN" &&  $ok==1){
    LogDebugDataInTempTable("EFTPOS TESTCOMPANYLOGIN  GO----------");
    $currReplyToken = httpsReq_TestCompanyLoginToCloudPosDriver($id, $DebugON_EFTCLOUD_POS);
}


//VIEWPOSTERMINALS
if($param=="VIEWPOSTERMINALS" &&  $ok==1){
    //LogDebugDataInTempTable("EFTPOS VIEWPOSTERMINALS  GO----------");
    $currReplyToken = httpsReq_ViewPosTerminalsFromCloudPosDriver($DebugON_EFTCLOUD_POS);
}




//GETPAYED
if($param=="CREATEPAYMENTREQUESTS" &&  $ok==1){
    LogDebugDataInTempTable("EFTPOS CREATEPAYMENTREQUESTS  GO------  paylineId:$paylineId  posDevId:$posDevId   ");
    //httpsReq_CloudPosDriverCreateNewPOSpaymentRequest
    $currReplySignature = "NONE";
    $currReplySignature = httpsReq_CloudPosDriverCreateNewPOSpaymentRequest($posDevId, $paylineId, $DebugON_EFTCLOUD_POS);
    sleep(3);
    
    if($currReplySignature!="NONE"){
        $currReplyGetPayed = httpsReq_CloudPosDriverGetPayed($posDevId, $paylineId, $DebugON_EFTCLOUD_POS);
    }
    
}






//CHECKPAYMENTSTATUS
if($param=="CHECKPAYMENTSTATUS" &&  $ok==1){
    //LogDebugDataInTempTable("EFTPOS CHECKPAYMENTSTATUS  GO----------");
    $currReplyToken = httpsReq_CloudPosDriverCheckPaymentStatus($posDevId, $paylineId, $DebugON_EFTCLOUD_POS);
   // sleep(3);
}






//checkRandonPendingPosPaymentStatus
if($param=="RANDOMCHECKPAYMENTSTATUS" &&  $ok==1){
    LogDebugDataInTempTable("EFTPOS RANDOMCHECKPAYMENTSTATUS  GO----------");
    checkRandonPendingPosPaymentStatus($DebugON_EFTCLOUD_POS);
    // sleep(3);
}















//===================================================================================================================

if($ok=='0'){
    $resultArr =  array();
    $resultArr[0] = "NO DATA";
    echo json_encode($resultArr);
}else{
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
    
}

?>