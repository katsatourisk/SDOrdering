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
//require_once 'HTTP/Request2.php';



$DebugON ="1";



$param = "NONE";
$inRawData="";
$inParamsArr = array();
$resultArr =  array();



$parId = "NONE";


$mypost = file_get_contents('php://input');
$MyJData = json_decode(stripslashes($mypost));
$inDataArrSize = sizeof($MyJData);

if( isset($_POST["param"]) ) {
    $param = $_POST['param'];
    $inParamsArr = $_POST['jDataArr'];
    if($param!='' && $param!="NONE" && sizeof($inParamsArr)>0){
        $ok=1;
    }
}else{
    //Direct php command
    $parId = "-1";
    try {
        $parId = $argv[1];
    } catch (Exception $e) {
        //DO NOTHING
    }
    
    
    if($parId!='' && $parId!="NONE" && $parId>0){
        $inParId = $parId;
        $inPArastIdaArr = array("0",$inParId);
        //$inParamsArr = array("-1",$inPArastIdaArr,"1");
        $inParamsArr = array();
        $inParamsArr[0] = "0";
        $inParamsArr[1] = $inPArastIdaArr;
        $inParamsArr[2] = "1";
        $param = "INVOICE";
        $ok=1;
        $PAROXOSID="2";
    }
}//end else




if (!is_ajax()) {
    //$ok=0;
    $CrossDomainData=1;
    /*
     $serverIP = $_SERVER["SERVER_ADDR"];
     $DebugText = "MYDATA-PHPander at $serverIP  POST  param:$param      ok:$ok  CrossDomainData:$CrossDomainData";
     */
}






if($DebugON=="1"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
        
    if($DebugON=="1"){
        $inParamsArrDebug = json_encode($inParamsArr);    
        $DebugTxt = $conn->real_escape_string("PAROXOS_TEASE.PHP GO!!!! ##################   ok:$ok  param:$param  inParamsArr:  $inParamsArrDebug  ");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    $conn->close();
    
}








//-------------------------------------------------------------------------------------------------------------------------------------------------
//-------------------------------------------------------------------------------------------------------------------------------------------------
//-------------------------------------------------------------------------------------------------------------------------------------------------
//-------------------------------------------------------------------------------------------------------------------------------------------------
//-------------------------------------------------------------------------------------------------------------------------------------------------


if ($ok == 1 && $param == "INVOICE"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    $id= $conn->real_escape_string($inParamsArr[1][1]);
    
    
    /*
    if($DebugON=="1"){
        // $DebugSQL = "DELETE FROM `temp`";
        // $conn->query($DebugSQL);
        $DebugTxt = $conn->real_escape_string("PAROXOS-PHP INVOICE_TESAE   parid: $id  ");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    */
    
    
    
    //-----------------CHECK LOGIN CREDENTIALS -------------------------------
    
    
    $myParoxosApiUrl = "none";
    $myParoxosApiKEY = "none";
    $myParoxosCompanyAFM  = "EL000000000";    //issuer_vat
    $myParoxosToken = "TOKEN_NONE";
    $myParoxosTokenExpires = "2020-01-01 00:00:01";
    $isMyTokenActive = "0";
    
    
    $sql105 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_VATNUMBER'";
    $rs105 = $conn->query($sql105);
    while ($row105 = $rs105->fetch_array(MYSQLI_NUM)) {
        $myParoxosCompanyAFM = $row105[1];
    }
    $rs105->free();
    
    $sql110 = "SELECT id,apiurl,par_key FROM paroxoi WHERE id=$PAROXOSID";
    $rs110 = $conn->query($sql110);
    while ($row110 = $rs110->fetch_array(MYSQLI_NUM)) {
        $myParoxosApiUrl =  "https://".$row110[1];
        $myParoxosApiKEY = $row110[2];
        
    }
    $rs110->free();
    
    
    
    $sql150 = "SELECT id,IFNULL(tokenexp,'2020-01-01 00:00:01') AS expDttm,
                        IFNULL(`token`,'TOKEN_NONE')  AS myToken ,
                        IFNULL(`token2`,'REFRESH_TOKEN_NONE') AS myRefreshToken ,
                        IF('$currDttm'>=IFNULL(tokenexp,'2020-01-01 00:00:01'),'0','1') AS tokenActive
                FROM paroxoi WHERE id=$PAROXOSID ";
    $rs150 = $conn->query($sql150);
    while ($row150 = $rs150->fetch_array(MYSQLI_NUM)) {
        $myParoxosToken =  $row150[2];
        $myParoxosTokenExpires = $row150[1];
        $isMyTokenActive = $row150[4];
    }
    $rs150->free();
    
    
    /*
    if($DebugON=="1"){
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = $conn->real_escape_string("myParoxosApiUrl: $myParoxosApiUrl     myParoxosApiKEY: $myParoxosApiKEY " );
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        $DebugTxt = $conn->real_escape_string("TokenActive:$isMyTokenActive   ExpiresOn: $myParoxosTokenExpires       Token: $myParoxosToken     myParoxosApiKEY: $myParoxosApiKEY " );
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
   
    
    
    
    if($DebugON=="1"){
        // $DebugSQL = "DELETE FROM `temp`";
        // $conn->query($DebugSQL);
        $DebugTxt = $conn->real_escape_string("PAROXOS-PHP INVOICE_TESAE   parid: $id   isMyTokenActive:$isMyTokenActive ---  CONSTRUCT PARAST DATA ");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    */
    
    
    
    //----------
    
    $Parastatiko = array();
    //$Parastatiko["ok"] = "1";
    //$Parastatiko["code"] = "1";
    $Parastatiko["authcode"] = $myParoxosToken;
    $Parastatiko["token"] = $myParoxosToken;
    $Parastatiko["data"] = array();
    
   
    //Stoixeia Parastatikoy - Top
    $Parastatiko["data"]["p00"] = "1";   //Esodo /Exodo
    $Parastatiko["data"]["series"] = "ΑΝΕΥ";
    $Parastatiko["data"]["aa"] = "1";
    $Parastatiko["data"]["issueDate"] = "1";
    $Parastatiko["data"]["issueTime"] = "1";
    $Parastatiko["data"]["invoiceType"] = "1";
    $Parastatiko["data"]["correlatedInvoices"] = "";  //ΜΑΡΚ συσχετιζομενα
    $Parastatiko["data"]["movePurpose"] = "ΠΩΛΗΣΗ";
    $Parastatiko["data"]["tableAA"] = "";

    $sql10 = "SELECT t1.id, t1.`name`, t3.mydatatype, t2.seirastr, t1.parnum, t1.shortname, DATE(t1.dttm), TIME(t1.dttm), IFNULL(tblname,'0') 
              FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires = t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id LEFT JOIN pargroups t4 ON t2.fk_pargroups=t4.id
              WHERE t1.id=$id AND t2.isactive=1 AND t3.isactive=1 AND t4.isactive=1";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $Parastatiko["data"]["invoiceType"] = $row10[2];
        $Parastatiko["data"]["series"] = $row10[3];
        $Parastatiko["data"]["aa"] = $row10[4];
        $Parastatiko["data"]["issueDate"] = $row10[6];
        $Parastatiko["data"]["issueTime"] = $row10[7];
        $Parastatiko["data"]["tableAA"] = $row10[8];        
    }
    $rs10->free();
    
    
    $correlatedInvoiceMARKS = array();
    $sql12 = "SELECT t1.id, t1.relparnum, t2.mydatamark
              FROM parastrelevant t1 LEFT JOIN parastatika t2 ON t1.relparid=t2.id
              WHERE t1.fk_parastatika = $id";
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($correlatedInvoiceMARKS, $row12[2]);
    }
    $rs12->free();
    $Parastatiko["data"]["correlatedInvoices"] = implode(', ', $correlatedInvoiceMARKS);;
    
    
    //*****ISSUER
    $Parastatiko["data"]["is_vatNumber"] = "EL00000000";
    $Parastatiko["data"]["is_country"] = "GREECE";
    $Parastatiko["data"]["is_branch"] = "0";
    $Parastatiko["data"]["is_name"] = "";
    $Parastatiko["data"]["is_address"] = "";
    $Parastatiko["data"]["is_address_num"] = "";
    $Parastatiko["data"]["is_city"] = "";
    $Parastatiko["data"]["is_zip"] = "";
    $Parastatiko["data"]["issuer_vat"] = "";
    

    //     $myParoxosCompanyAFM  = "EL000000000";    //issuer_vat
    
    
    
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_NAME'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $Parastatiko["data"]["is_name"] = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_VATNUMBER'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $Parastatiko["data"]["is_vatNumber"] = $row20[1];
        $Parastatiko["issuer_vat"] = $row20[1];
    }
    $rs20->free();
    

    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_ADDRESS'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $$Parastatiko["data"]["is_address"]  = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_ADDRESSNUM'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $$Parastatiko["data"]["is_address_num"]  = $row20[1];
    }
    $rs20->free();
    
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_CITY'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $$Parastatiko["data"]["is_city"]  = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_ZIP'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $Parastatiko["data"]["is_zip"] = $row20[1];
    }
    $rs20->free();
    
    
    
    
    
    //*****COUNTERPARTY
    $Parastatiko["data"]["cp_vatNumber"] = "000000000";
    $Parastatiko["data"]["cp_name"] = "";
    $Parastatiko["data"]["cp_country"] = "GREECE";
    $Parastatiko["data"]["cp_branch"] = "0";
    $Parastatiko["data"]["cp_address"] = "";
    $Parastatiko["data"]["cp_address_num"] = "";
    $Parastatiko["data"]["cp_city"] = "";
    $Parastatiko["data"]["cp_zip"] = "";
   
    $sql30 = "SELECT t2.id , t2.`name`, t2.afm, t2.doy, t2.profession, 'GREECE' , t2.countrycode, t2.area, t2.city, t2.address,t2.`addressnum`, t2.tk,t2.ypokat
              FROM parastatika t1 LEFT JOIN customers t2 ON t1.fk_customers=t2.id
              WHERE t1.id = $id";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        $Parastatiko["data"]["cp_name"]  = $row30[1];
        $Parastatiko["data"]["cp_vatNumber"]  = $row30[2];
        $Parastatiko["data"]["cp_zip"]  = $row30[10];
        $Parastatiko["data"]["cp_branch"]  = $row30[11];
        $Parastatiko["data"]["cp_address"]  = $row30[8];
        $Parastatiko["data"]["cp_address_num"]  = $row30[9];
        $Parastatiko["data"]["cp_country"]  = $row30[5];
        $Parastatiko["data"]["cp_city"]  = $row30[7];   
    }
    $rs30->free();
    
 
    
    
    //***$Parastatiko["data"] = array();
    $Parastatiko["data"]["totalNetValue"] = 0;
    $Parastatiko["data"]["totalVatAmount"] = 0;
    $Parastatiko["data"]["totalGrossValue"] = 0;
    
    $sql50 = "SELECT t1.id, t1.totalnetval , t1.totalvatammount, t1.totalgrossval
                FROM  parastatika t1
                WHERE t1.id = $id   ";
    $rs50 = $conn->query($sql50);
    while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
        $Parastatiko["data"]["totalNetValue"] = $row50[1];
        $Parastatiko["data"]["totalVatAmount"] = $row50[2];
        $Parastatiko["data"]["totalGrossValue"] = $row50[3];
    }
    $rs50->free();
    
    
  
    
    
    
    //################################################################################################################################
    //###################################################  PARLINES  #################################################################
    //################################################################################################################################
    $Parastatiko["einv02"] = array();
    
   
    
    $lineNo = 0 ;
    //                 0           1                    2             3            4       5          6            7               8
    //                 9                        10
    $sql40 = "SELECT t1.id, t1.itemname, t3.`name` AS mmName, t1.mydatammcat, t1.qty, t1.price,  t1.netval , t1.vatammount , t1.mydatavatcat,
                      t6.mydataXarakt, t1.mydataitemcat
              FROM parlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id LEFT JOIN mm t3 ON t2.fk_mm=t3.id
                LEFT JOIN parastatika t4 ON t1.fk_parastatika=t4.id LEFT JOIN parseires t5 ON t4.fk_parseires=t5.id LEFT JOIN partypes t6 ON t5.fk_partypes=t6.id
              WHERE t1.fk_parastatika= $id  ORDER BY t1.id";
    $rs40 = $conn->query($sql40);
    while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
        $ParLine = array();
        $ParLine["lineNo"]  = strval($lineNo);
        $ParLine["itemCode"] = $row40[0]; 
        $ParLine["itemdescr"] = $row40[1]; 
        $ParLine["p106"]  = $row40[1];  //pagasus description
        $ParLine["p105"]  = $row40[4];  //pegasus qty
        $ParLine["measurementUnit"]  = $row40[2];
        //$ParLine["measurementUnitCode"]  = $row40[3];
        $ParLine["quantity"]  = $row40[4];
        $ParLine["total"]  = $row40[5];
        $ParLine["netValue"]  = $row40[6];
        $ParLine["vatAmount"]  = $row40[7];
        $ParLine["vatCategory"] =  $row40[8];
        $ParLine["incomeClassification"] = array();
        $ParLine["classificationType"] = $row40[9];
        $ParLine["classificationCategory"] = $row40[10];
        $ParLine["class_amount"] = $row40[6];
        
        /*
         $ParLine["vatClassification"] = array();
         $ParLine["vatClassification"]["classificationTypeCode"] = "";
         $ParLine["vatClassification"]["classificationCategoryCode"] = "";
         $ParLine["vatClassification"]["amount"] = 0;
         */
        
        
        array_push($Parastatiko["einv02"], $ParLine);
        $lineNo += 1;
        
        
    }
    $rs40->free();
    
    /*
    if($DebugON=="1"){
        $currDttm = getCurrentMysqlDateTime();
        $JsonParDataTemp  = json_encode($Parastatiko["einv02"]);
        $DebugTxt = $conn->real_escape_string("Parastatiko einv02: ".$JsonParDataTemp);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    */
    
    //################################################################################################################################
    //###################################################  PARLINES  END  #################################################################
    //################################################################################################################################
    
    
    
    
    //*************************paymentDetails
    $Parastatiko["data"]["payments"] = array();
  
    
    $sql70 = "SELECT t1.id, t2.id AS payMethonId, t2.`name` AS paymentMethodType,  t2.mydata AS paymentMethodTypeCode, t1.ammount
              FROM paymentlines t1 LEFT JOIN paytypes t2 ON t1.fk_paytypes=t2.id   LEFT JOIN payments t3 ON t1.fk_payments=t3.id
              WHERE t3.fk_parastatika= $id   ORDER BY t1.id ";
    $rs70 = $conn->query($sql70);
    while ($row70 = $rs70->fetch_array(MYSQLI_NUM)) {
        $currParPayment = array();
        $currParPayment["paymentMethodId"] = $row70[1];
        $currParPayment["type"] = $row70[2];
        $currParPayment["amount"] = $row70[4];
        $currParPayment["amount_t"] = "0";
        $currParPayment["p_sign"] = "";
        $currParPayment["tid"] = "";
        $currParPayment["tidnsp"] = "";
        array_push($Parastatiko["data"]["payments"], $currParPayment);
    }
    $rs70->free();
    
    
    
    
    /*
    if($DebugON=="1"){
        $currDttm = getCurrentMysqlDateTime();
        $ParastatikodataJSON  = json_encode($Parastatiko);
        $DebugTxt = $conn->real_escape_string("PARASTATIKO  ".$ParastatikodataJSON);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    */
    
    

    
    
    //#########################################################################################
    $JsonParData  = json_encode($Parastatiko);
    $myParoxosTokenBearer = "Bearer ".$myParoxosToken;
    
    
    if($DebugON=="1"){
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = $conn->real_escape_string("Parastatiko TESAE JsonParData: ".$JsonParData);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        /*
         $DebugTxt = $conn->real_escape_string("Parastatiko TESAE myParoxosToken: ".$myParoxosToken);
         $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
         $conn->query($debugSql);
         */
    }
    
    
    
    
    $client = new \GuzzleHttp\Client();
    
    /*
    $response = $client->request('POST', 'http://httpbin.org/post', [
    'form_params' => [
        'field_name' => 'abc',
        'other_field' => '123',
        'nested_field' => [
            'nested' => 'hello'
        ]
    ]
]);


$client->get('http://httpbin.org', [
    'query' => ['foo' => 'bar']
]);
     
    */
    

    
    $raw_response = $client->request ('POST', $myParoxosApiUrl, [
        'body' => $JsonParData,
        'form_params' => $Parastatiko,
        'query' => $Parastatiko,
        'headers' => [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            'Authorization' => $myParoxosTokenBearer,
        ],
        'http_errors' => false,
    ]);
    

    
    try{
        $response = $raw_response->getBody()->getContents();
        
        if($DebugON=="1"){
            $DebugTxt = $conn->real_escape_string("PAROXOS-TESAE-PHP  response: $response ");
            $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
        
        /*
        $responseArr = array();
        $responseArr = json_decode($response,true);
        
        
        $currMARK = $conn->real_escape_string($responseArr["mark"]);
        $currURL = $conn->real_escape_string($responseArr["url"]);
        $currUID = $conn->real_escape_string($responseArr["uid"]);
        $currSignature = $conn->real_escape_string($responseArr["signature"]);
        $currIntegritySignature = $conn->real_escape_string($responseArr["integritySignature"]);
        $currAuthenticationCode = $conn->real_escape_string($responseArr["authenticationCode"]);
        
        $currParoxosRemarks = "signature: ".$currSignature."  integritySignature:".$currIntegritySignature."  authenticationCode:".$currAuthenticationCode;
        
        
        
        
        
        $sql00 = "UPDATE parastatika SET paroxosok='1',mydatamark='$currMARK',mydatauid='$currUID',mydataqurl='$currURL',paroxosremarks='$currParoxosRemarks',
                signature='$currSignature'  WHERE id=$id";
        if($DebugON=="1"){
            $DebugTxt = $conn->real_escape_string("PAROXOS TESAE  sql00:  $sql00");
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
        $conn->query($sql00);
        */
        
        
        
        
    }catch (Exception $ex01){
        

        
        
        if($DebugON=="1"){
            
            $responseBODYDebug = $raw_response->getBody();
                        
            $DebugTxt = $conn->real_escape_string("PAROXOS TESAE  Guzzle ReplyError:  $ex01");
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
            
            $DebugTxt = $conn->real_escape_string("PAROXOS TESAE  Guzzle ReplyError BODY:  $responseBODYDebug");
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
            
            
        }
        //echo $ex;
    }
    
    
    
    /*
     * 
     * 
     * 
     * 
     * 
     * 
    
    //#########################################################################################
    $JsonParData  = json_encode($Parastatiko);
    
    
    $curl = curl_init();
    
    $myParoxosApiKEYHeaderParam = array("Authorization: Bearer $myParoxosToken");
    //$myParoxosApiKEYHeaderParam["User-Agent"] =  "RSystem by Droggitis IT Systems";
    //$myParoxosApiKEYHeaderParam["Content-Type"] = "application/json";
    //$myParoxosApiKEYHeaderParam["Authorization"] = $myParoxosAuthorization;
    //["APIKey"] = $myParoxosApiKEY;
    
    
    
    curl_setopt_array($curl, array(
        CURLOPT_URL =>  $myParoxosApiUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $Parastatiko,
        CURLOPT_HTTPHEADER => $myParoxosApiKEYHeaderParam ,
        
    ));
    
    
    $response = curl_exec($curl);
    curl_close($curl);
    
    
    if($DebugON=="1"){
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = $conn->real_escape_string("RESPONSE:  ".$response);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    */
    
    
    //#######################################################################################
    
    /*
    $JsonParData  = json_encode($Parastatiko);
    
    $request = new Http_Request2();
    $request->setUrl($myParoxosApiUrl);
    $request->setMethod(HTTP_Request2::METHOD_POST);
    $request->setConfig(array(
        'follow_redirects' => TRUE
    ));
    

    
    $headers = array(
        'User-Agent' => 'RSystem3 by Droggitis IT Systems',
        'Content-Type' => 'application/json',
        'Authorization' => $AuthArray,
    );
    
    
    
    
    
    $request->setHeader($headers);
    //$ParastatikoSTR = serialize($Parastatiko);
    
    //$request->addPostParameter($Parastatiko);
    
    $request->setBody($JsonParData);
    //$request->addPostParameter()
    
    $JsonHeaderData  = json_encode($headers);
    if($DebugON=="1"){
        //$currDttm = getCurrentMysqlDateTime();
        $DebugTxt = $conn->real_escape_string("Header To Send: ".$JsonHeaderData);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    if($DebugON=="1"){
        //$currDttm = getCurrentMysqlDateTime();
        $DebugTxt = $conn->real_escape_string("Data To Send: ".$JsonParData);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    $ReplyArr = array();
    
    
    try{
        $response = $request->send();
        $data =  $response->getBody();
        if($DebugON=="1"){
            $DebugTxt = $conn->real_escape_string("PAROXOS $param   ReplyData:  $data");
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
    }
    catch (HttpException $ex){
        if($DebugON=="1"){
            $DebugTxt = $conn->real_escape_string("PAROXOS $param   ReplyError:  $ex");
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
        //echo $ex;
    }
    
    */
    
    //################################################################################
    
    /*
     $curl = curl_init();
     
     $myParoxosApiKEYHeaderParam = array();
     $myParoxosApiKEYHeaderParam["User-Agent"] =  "RSystem by Droggitis IT Systems";
     $myParoxosApiKEYHeaderParam["Content-Type"] = "application/json";
     $myParoxosApiKEYHeaderParam["Authorization"] = $myParoxosAuthorization;
     $myParoxosApiKEYHeaderParam["APIKey"] = $myParoxosApiKEY;
     
     
     
     curl_setopt_array($curl, array(
     CURLOPT_URL =>  $myParoxosApiUrl,
     CURLOPT_RETURNTRANSFER => true,
     CURLOPT_ENCODING => '',
     CURLOPT_MAXREDIRS => 10,
     CURLOPT_TIMEOUT => 0,
     CURLOPT_FOLLOWLOCATION => true,
     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
     CURLOPT_CUSTOMREQUEST => 'POST',
     CURLOPT_POSTFIELDS => $JsonParData,
     CURLOPT_HTTPHEADER => $myParoxosApiKEYHeaderParam ,
     ));
     
     
     $response = curl_exec($curl);
     curl_close($curl);
     
     
     if($DebugON=="1"){
     $currDttm = getCurrentMysqlDateTime();
     $DebugTxt = $conn->real_escape_string("RESPONSE:  ".$response);
     $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
     $conn->query($debugSql);
     }
     */
    
    
    
    
    
    
    //----------
    $conn->close();
    
    
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}






























if($ok=='0'){
    //echo "ERROR!!!!";
    $resultArr =  array();
    $resultArr[0] = "NO DATA";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}












?>