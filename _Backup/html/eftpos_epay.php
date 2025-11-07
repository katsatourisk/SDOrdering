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



$DebugONepay ="1";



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
$id = "0";
$pswd = "0";



try {
    $param = $argv[1];
    $id = $argv[2];
    $pswd = $argv[3];
    $ok=1;
} catch (Exception $e) {
    //DO NOTHING
}





$currDttm = getCurrentMysqlDateTime();

$InitPosParamsArr = array();
$baseURL = "0.0.0.0";
$currTID = "NONE";
$currMID= "NONE";
$currToken = "NONE";
$currRefreshToken = "NONE";
$currDevKey = "NONE";


if($DebugONepay=="1"){
    $DebugTxt = "EFTPOS EPAY param:$param   GO! ########################################################";
    LogDebugDataInTempTable($DebugTxt);
    
    $DebugTxt = "EFTPOS EPAY param:$param    ok:$ok  id:$id  pswd:$pswd    inDataArrSize:$inDataArrSize";
    LogDebugDataInTempTable($DebugTxt);
}








function getEftPosInitialParameters($inId){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $resultArray = array();
    $resultArray["tid"] = "NONE";
    $resultArray["mid"] = "NONE";
    $resultArray["token"] = "NONE";
    $resultArray["refreshtoken"] = "NONE";
    $resultArray["baseurl"] = "0.0.0.0";
    $resultArray["devkey"] = "NONE";
    $resultArray["posdevId"] = $inId;
    $resultArray["acquirerId"] = "000";
    
    
    $sql10 = "SELECT t1.id, t1.`tid`, t1.`mid`,
              IF(t1.testmode=0, t2.`url`, t2.testurl) AS PosUrl,
              IFNULL(t1.token,'0') AS devtoken, IFNULL(t1.refreshtoken,'0') AS devrefreshtoken , t1.devkey , 
              t2.aqcuirerid AS vendorAckrId    
              FROM posdevices t1 LEFT JOIN posvendors t2 ON t1.fk_posvendors=t2.id
              WHERE t1.id=$inId";
    
    //$conn->query("DELETE FROM temp;");
    /*
    $myDebugText = "EFTPOS EPAY    sql10:$sql10  ";
    $myDebugData = $conn->real_escape_string($myDebugText);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $resultArray["tid"] =  $row10[1];
        $resultArray["mid"] =  $row10[2];
        $resultArray["baseurl"] =  $row10[3];
        $resultArray["token"] =   $row10[4];
        $resultArray["refreshtoken"] =   $row10[5];
        $resultArray["devkey"] =   $row10[6];
        $resultArray["acquirerId"] = $row10[7];
    }
    $rs10->free();
    
    
    /*
    $myDebugText = "EFTPOS EPAY  getEftPosInitialParameters  Reply:  ".json_encode($resultArray);;
    $myDebugData = $conn->real_escape_string($myDebugText);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    $conn->close();
    
    
    
    return $resultArray;
    
}







function storeRefreshEftPosTokenToDatabase($inId, $inToken){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $sql10 = "UPDATE posdevices SET token='$inToken' WHERE id='$inId'";
    if($inToken=="NONE"){
        $sql10 = "UPDATE posdevices SET token='$inToken',refreshtoken='NONE' WHERE id='$inId'";
    }
    /*
    $myDebugText = "EFTPOS EPAY    sql10:$sql10  ";
    $myDebugData = $conn->real_escape_string($myDebugText);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    $conn->query($sql10);
    $conn->close();
}



function storeNewEftPosTokenToDatabase($inId, $inToken, $inRefreshToken){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $sql10 = "UPDATE posdevices SET token='$inToken',refreshtoken='$inRefreshToken' WHERE id='$inId'";
    
    /*
    $myDebugText = "EFTPOS EPAY    sql10:$sql10  ";
    $myDebugData = $conn->real_escape_string($myDebugText);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    $conn->query($sql10);
    $conn->close();
}





function storeNewDevKeyToDatabase($inId, $inDevKey){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $sql10 = "UPDATE posdevices SET devkey='$inDevKey' WHERE id='$inId'";
    
    /*
    $myDebugText = "EFTPOS EPAY    sql10:$sql10  ";
    $myDebugData = $conn->real_escape_string($myDebugText);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    $conn->query($sql10);
    $conn->close();
}





function prepareParastPayment($inPaymentLineId){
    
    $resultArr = array();
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $EftPosTransactionsArr = array();
 
    
    
    $DebugTxt = $conn->real_escape_string("prepareParastPayment  GO xxxxxxxxxxxxxxxxxxxxxxxxxxxxxx ");
    $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    
    
    
    
    /*
     *                  0         1
    $sql10 = "SELECT t1.id, t1.ammount,
                         2                                      3                 
              t3.id AS parId,  IFNULL(t3.signature,'NONE') AS parSignature, 
                           4                      5                             6
              t4.id AS paytypeId, t4.`name` AS paytypeName, t4.iseteroxr AS paytypeEteroxr,
                         7                     8                     9 
              t5.id AS podDevId, t5.tid AS posdevTID, t5.token AS posdevToken,
                           10                        11                                                    12  
              t6.id AS posVendorId, t6.`name` AS posvendorName, IF(t5.testmode=0, t6.url,t6.testurl) AS vendorUrl   
            FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id LEFT JOIN parastatika t3 ON t2.fk_parastatika=t3.id
            LEFT JOIN paytypes t4 ON t1.fk_paytypes=t4.id LEFT JOIN posdevices t5 ON t4.fk_posdevices=t5.id
            LEFT JOIN posvendors t6 ON t5.fk_posvendors=t6.id
            WHERE t1.id='$inPaymentLineId' AND t4.id>1 AND t5.id>1 AND t6.id>1";
     */
    
    
    $sql10 = "SELECT t1.id, t1.ammount,  
              t3.id AS parId,  IFNULL(t3.signature,'NONE') AS parSignature, 
              t4.id AS paytypeId, t4.`name` AS paytypeName, t4.iseteroxr AS paytypeEteroxr, 
              t5.id AS podDevId, t5.tid AS posdevTID, t5.token AS posdevToken,  
              t6.id AS posVendorId, t6.`name` AS posvendorName, IF(t5.testmode=0, t6.url,t6.testurl) AS vendorUrl  ,
              t3.signaturetimestamp AS parTimeISO   
            FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id LEFT JOIN parastatika t3 ON t2.fk_parastatika=t3.id
            LEFT JOIN paytypes t4 ON t1.fk_paytypes=t4.id LEFT JOIN posdevices t5 ON t4.fk_posdevices=t5.id
            LEFT JOIN posvendors t6 ON t5.fk_posvendors=t6.id
            WHERE t1.id='$inPaymentLineId' AND t4.id>1 AND t5.id>1 AND t6.id>1";
    

    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currPosTrArr = array();
        $currPosTrArr["myinfo"] = array();
        $currPosTrArr["trdata"] = array();
        
        
        $currPosTrArr["myinfo"]["tid"] = $row10[8];
        $currPosTrArr["myinfo"]["eteroxr"] = $row10[6];
        $currPosTrArr["myinfo"]["parid"] =  $row10[2];
        $currPosTrArr["myinfo"]["vendorid"] = $row10[10];
        $currPosTrArr["myinfo"]["paylineid"] = $row10[0];
        $currPosTrArr["myinfo"]["parsignature"] =  $row10[3];
        
        
        $currPosTrArr["trdata"]["TxnType"] = "0";   //sale
        $currPosTrArr["trdata"]["Ammount"] = $row10[1];
        $currPosTrArr["trdata"]["CurrencyCode"] = "978";   //euro
        $currPosTrArr["trdata"]["CustomerReference"] = $row10[0]; ;   //id
        //$currPosTrArr["trdata"]["EcrTokenData"] =  $row10[3];
        
        
        $currPosTrArr["trdata"]["ProviderData"] =  array();
        $currPosTrArr["trdata"]["ProviderData"]["Uid"] = $row10[2];
        $currPosTrArr["trdata"]["ProviderData"]["SignatureTimestamp"] = $row10[13];
        $currPosTrArr["trdata"]["ProviderData"]["NetAmmount"] = "0";
        $currPosTrArr["trdata"]["ProviderData"]["VatAmmount"] = "0";
        $currPosTrArr["trdata"]["ProviderData"]["TotalAmmount"] = $row10[1];
        $currPosTrArr["trdata"]["ProviderData"]["ProviderId"] = "0";
        $currPosTrArr["trdata"]["ProviderData"]["Signature"] =  $row10[3];
        
        
        
        
        if($currPosTrArr["myinfo"]["eteroxr"]=="1"){
            $currPosTrArr["trdata"]["PreloadTransaction"]=true;
            $currPosTrArr["trdata"]["PreloadExpiration"]="120";
        }else{
            $currPosTrArr["trdata"]["Timeout"] = "180";
        }
        
        $EftPosTransactionsArr = $currPosTrArr;
    }
    $rs10->free();
   
    
    
    
    $paroxosId = "1";
    $sql90 = "SELECT id,`value` FROM generalparams WHERE `param`='ISR_PAROXOS'";
    
    $DebugTxt = $conn->real_escape_string("sql90: $sql90");
    $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    
    
    $rs90 = $conn->query($sql90);
    while ($row90 = $rs90->fetch_array(MYSQLI_NUM)) {    $paroxosId = $row90[1];     }
    $rs90->free();
    
    

    
    
    $aadeParoxosId = "0";
    $sql110 = "SELECT id, IF(testmode=1,testaadeproviderid,aadeproviderid) AS aadeParId FROM paroxoi WHERE id=$paroxosId";
    
    $DebugTxt = $conn->real_escape_string("sql110: $sql110");
    $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    
    
    $rs110 = $conn->query($sql110);
    while ($row110 = $rs110->fetch_array(MYSQLI_NUM)) {    
        $aadeParoxosId = $row110[1];  
        $EftPosTransactionsArr["trdata"]["ProviderData"]["ProviderId"] = $aadeParoxosId;
    }
    $rs110->free();
    
    
    
    $currParId = $currPosTrArr["myinfo"]["parid"];
    $parastNetVal = "0";
    $parastVatVal = "0";
    $parastTotalVal = "0";
    $sql120 = "SELECT id,totalnetval, totalvatammount,totalgrossval FROM parastatika  WHERE id=$currParId";
    
    $DebugTxt = $conn->real_escape_string("sql120: $sql120");
    $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    
    
    $rs120 = $conn->query($sql120);
    while ($row120 = $rs120->fetch_array(MYSQLI_NUM)) {    
        $parastNetVal = $row120[1];  
        $parastVatVal =  $row120[2];  
        $parastTotalVal =  $row120[3];  
    }
    $rs120->free();
    
    if($EftPosTransactionsArr["trdata"]["Ammount"]==$parastTotalVal){
        $EftPosTransactionsArr["trdata"]["ProviderData"]["NetAmmount"] = $parastNetVal;
        $EftPosTransactionsArr["trdata"]["ProviderData"]["VatAmmount"] = $parastVatVal;
        
    }
    
    if($EftPosTransactionsArr["trdata"]["Ammount"]!=$parastTotalVal && $EftPosTransactionsArr["trdata"]["Ammount"]>0){
        $multfactor =   $currPosTrArr["trdata"]["Ammount"] / $parastTotalVal;
        $EftPosTransactionsArr["trdata"]["ProviderData"]["NetAmmount"] = $parastNetVal * $multfactor;
        //$currPosTrArr["trdata"]["ProviderData"]["VatAmmount"] = $parastVatVal * $multfactor;
        $EftPosTransactionsArr["trdata"]["ProviderData"]["NetAmmount"] = round($EftPosTransactionsArr["trdata"]["ProviderData"]["NetAmmount"],2);
        
        $EftPosTransactionsArr["trdata"]["ProviderData"]["VatAmmount"] =  $EftPosTransactionsArr["trdata"]["Ammount"] -$EftPosTransactionsArr["trdata"]["ProviderData"]["NetAmmount"];
        
        
        //$currPosTrArr["trdata"]["ProviderData"]["NetAmmount"] = round($currPosTrArr["trdata"]["ProviderData"]["NetAmmount"],2);
    }
    
    
    $conn->close();
    
    
    
    return $EftPosTransactionsArr;
    
    
    /*
    $EftPosTransactionsArrSize = sizeof($EftPosTransactionsArr);
    for ($i=0; $i< $EftPosTransactionsArrSize; $i++){
        
        $curVendorId = $EftPosTransactionsArr[$i]["myinfo"]["vendorid"];
        
        $posVendorPhpFile = "eftpos_1155.php";
        if($curVendorId=="2"){ $posVendorPhpFile = "eftpos_epay.php"; }
        if($curVendorId=="3"){ $posVendorPhpFile = "eftpos_viva.php"; }
        
        if($curVendorId!="1"){
            $GetKeyCommand="php ".$posVendorPhpFile."  GETPAYED ".$inParId." NONE     > /dev/null &";
            exec($GetKeyCommand);
            sleep(1);
        }
        
        
    }
    
    
    return $resultArr;
    */
}




//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
function httpsReq_RefreshToken($InInitParams){
    LogDebugDataInTempTable("httpsReq_RefreshToken  GO .......................");
    $currDeviceId =  $InInitParams["posdevId"];   
    $baseURL = $InInitParams["baseurl"];
    $myNewToken = "NONE";
    
    $FullUrl = "https://".$baseURL."/token/refresh/";
    
    $ReqArray = array();
    $ReqArray["refresh"] = $InInitParams["refreshtoken"];
    $Jsondata  = json_encode($ReqArray);
    
    $client1 = new \GuzzleHttp\Client();
    try{
        $raw_response1 = $client1->request ('POST', $FullUrl, [
            'body' => $Jsondata,
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'User-Agent' => 'RSystem3 by Droggitis IT Systems'
            ],
        ]);
        
        $response1 = $raw_response1->getBody()->getContents();
        LogDebugDataInTempTable("EFTPOS EPAY httpsReq_RefreshToken       response: $response1 ");
        
        $ReplyArr = json_decode($response1,true);
        $myNewToken =  $ReplyArr["access"];
       
       /* 
        if($statusCode=="200"){
            $myNewToken =  $ReplyArr["access"];
        }else{
            $ePayErrorReply = $ReplyArr["error"];
            LogDebugDataInTempTable("EFTPOS EPAY httpsReq_RefreshToken  ReplyError Inside:  $ePayErrorReply");
        }
         */
        storeRefreshEftPosTokenToDatabase($currDeviceId, $myNewToken);
       
    }catch (Exception $ex01){
        LogDebugDataInTempTable("EFTPOS EPAY httpsReq_RefreshToken ReplyError General:  $ex01");
    }
    
    
    return $myNewToken;
}




//******************************
function httpsReq_GetNewToken($InInitParams){
    LogDebugDataInTempTable("httpsReq_GetNewToken GO .......................");
    $currDeviceId =  $InInitParams["posdevId"];
    $baseURL = $InInitParams["baseurl"];
    $myToken = "NONE";
    $myRefreshToken = "NONE";
    
    $FullUrl = "https://".$baseURL."/token/";
    $ReqArray = array();
    $ReqArray["username"] = "vendor_droggitis";
    $ReqArray["password"] = "044ddefb-6529-4d6f-8d00-b9bd34a94d4a";
    $Jsondata  = json_encode($ReqArray);
    
    $client2 = new \GuzzleHttp\Client();
    try{
        $raw_response2 = $client2->request ('POST', $FullUrl, [
            'body' => $Jsondata,
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'User-Agent' => 'RSystem3 by Droggitis IT Systems'
            ],
        ]);
        
        $response2 = $raw_response2->getBody()->getContents();
        //$statusCode = $response2->getStatusCode();
        
        LogDebugDataInTempTable("EFTPOS EPAY httpsReq_GetNewToken    response: $response2 ");
        
        $ReplyArr = json_decode($response2,true);
        
        $myToken =  $ReplyArr["access"];
        $myRefreshToken =  $ReplyArr["refresh"];
        
        /*
        if($statusCode=="200"){
            $myToken =  $ReplyArr["access"];
            $myRefreshToken =  $ReplyArr["refresh"];
        }else{
            $ePayErrorReply = $ReplyArr["error"];
            LogDebugDataInTempTable("EFTPOS EPAY Guzzle ReplyError:  $ePayErrorReply");
        }
        */ 
        storeNewEftPosTokenToDatabase($currDeviceId, $myToken, $myRefreshToken);
        
    }catch (Exception $ex04){
        LogDebugDataInTempTable("EFTPOS EPAY Guzzle ReplyError:  $ex04");
    }
    



    return $myToken;
}







//*******************************************
function httpsReq_GetNewRedeemDevKey($InInitParams, $inPswd){
    LogDebugDataInTempTable("httpsReq_GetNewRedeemDevKey  GO ... $inPswd .................");
    $currDeviceId =  $InInitParams["posdevId"];
    $baseURL = $InInitParams["baseurl"];
    $myNewDevKey = "NONE";
    
    $FullUrl = "https://".$baseURL."/authorization/redeem/";
    $ReqArray = array();
    $ReqArray["Type"] = "webecr";
    $ReqArray["Code"] = $inPswd;
    
    $myTokenBearer = "Bearer ".$InInitParams["token"];
    
    $Jsondata  = json_encode($ReqArray);
    $client1 = new \GuzzleHttp\Client();
    try{
        $raw_response1 = $client1->request ('POST', $FullUrl, [
            'body' => $Jsondata,
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => $myTokenBearer,
                'User-Agent' => 'RSystem3 by Droggitis IT Systems'
            ],
        ]);
        
        $response1 = $raw_response1->getBody()->getContents();
        //$statusCode = $response1->getStatusCode();
        
        
        LogDebugDataInTempTable("EFTPOS EPAY REDEEM   response: $response1 ");
        
        $ReplyArr = json_decode($response1,true);
        $myNewDevKey =  $ReplyArr["Id"];
        
        /*
        if($statusCode=="200"){
            $myNewDevKey =  $ReplyArr["Id"];
        }else{
            $ePayErrorReply = $ReplyArr["error"];
            LogDebugDataInTempTable("EFTPOS EPAY Guzzle ReplyError:  $ePayErrorReply");
        }
        */

        storeNewDevKeyToDatabase($currDeviceId, $myNewDevKey);

    }catch (Exception $ex06){
        LogDebugDataInTempTable("EFTPOS EPAY Guzzle ReplyError:  $ex06");
    }
    
    return $myNewDevKey;
}
    








function  httpsReq_GetTerminalsList($InInitParams){
    
    LogDebugDataInTempTable("httpsReq_GetTerinalsList  GO .........................");
    $baseURL = $InInitParams["baseurl"];
    $myNewDevKey = "NONE";
    
    $FullUrl = "https://".$baseURL."/terminal/";
    
    $ReqArray = array();
    $ReqArray["id"] =  $InInitParams["posdevId"];;
    $ReqArray["TerminalID"] = $InInitParams["tid"];
    $ReqArray["Merchant"] = $InInitParams["mid"];
    $ReqArray["Aquirer"] = $InInitParams["acquirerId"];
    
    
    $myTokenBearer = "Bearer ".$InInitParams["token"];
    $myDeviceKey = $InInitParams["devkey"];
    
    
    
    LogDebugDataInTempTable("httpsReq_GetTerinalsList  token: ".$InInitParams["token"]);
    
    
    
    
    $Jsondata  = json_encode($ReqArray);
    $client1 = new \GuzzleHttp\Client();
    try{
        $raw_response1 = $client1->request ('POST', $FullUrl, [
            'body' => $Jsondata,
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => $myTokenBearer,
                'X-Api-Key' => $myDeviceKey,
                'User-Agent' => 'RSystem3 by Droggitis IT Systems'
            ],
        ]);
        
        $response1 = $raw_response1->getBody()->getContents();
        //$statusCode = $response1->getStatusCode();
        
        
        LogDebugDataInTempTable("EFTPOS EPAY GETTERMINALLIST   response: $response1 ");
        
        $ReplyArr = json_decode($response1,true);
        
        //$myNewDevKey =  $ReplyArr["Id"];
        
        /*
         if($statusCode=="200"){
         $myNewDevKey =  $ReplyArr["Id"];
         }else{
         $ePayErrorReply = $ReplyArr["error"];
         LogDebugDataInTempTable("EFTPOS EPAY Guzzle ReplyError:  $ePayErrorReply");
         }
         */
        
        //storeNewDevKeyToDatabase($currDeviceId, $myNewDevKey);
        
    }catch (Exception $ex06){
        LogDebugDataInTempTable("EFTPOS EPAY GETTERMINALLIST Guzzle ReplyError:  $ex06");
    }
    
    //return $myNewDevKey;
    
 
    
}








//  httpsReq_GetPayed($InitPosParamsArr, $currPaymentArr);
function httpsReq_GetPayed($InInitParams, $inPaymentArray){
    LogDebugDataInTempTable("httpsReq_GetPayed  GO ........................");
    $baseURL = $InInitParams["baseurl"];
    
    $myTID = $inPaymentArray["myinfo"]["tid"];
    
    $FullUrl = "https://".$baseURL."/terminal/".$myTID."/txninit/";
    
    
    $ReqArray = array();
    $ReqArray = $inPaymentArray["trdata"];
    
    $myTokenBearer = "Bearer ".$InInitParams["token"];
    $myDeviceKey = $InInitParams["devkey"];
    
    $myNewDevKey = "0";
    
 
    $Jsondata  = json_encode($ReqArray);
    
    LogDebugDataInTempTable("httpsReq_GetPayed   Jsondata: $Jsondata  ");
    
    
    $client1 = new \GuzzleHttp\Client();
    try{
        $raw_response1 = $client1->request ('POST', $FullUrl, [
            'body' => $Jsondata,
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => $myTokenBearer,
                'X-Api-Key' => $myDeviceKey,
                'User-Agent' => 'RSystem3 by Droggitis IT Systems'
            ],
        ]);
        
        $response1 = $raw_response1->getBody()->getContents();
        //$statusCode = $response1->getStatusCode();
        
        
        LogDebugDataInTempTable("EFTPOS EPAY httpsReq_GetPayed   response: $response1 ");
        
        $ReplyArr = json_decode($response1,true);
        $myNewDevKey =  $ReplyArr["Id"];
        
        /*
         if($statusCode=="200"){
         $myNewDevKey =  $ReplyArr["Id"];
         }else{
         $ePayErrorReply = $ReplyArr["error"];
         LogDebugDataInTempTable("EFTPOS EPAY Guzzle ReplyError:  $ePayErrorReply");
         }
         */
        
        //storeNewDevKeyToDatabase($currDeviceId, $myNewDevKey);
        
    }catch (Exception $ex08){
        LogDebugDataInTempTable("EFTPOS EPAY Guzzle ReplyError:  $ex08");
    }
    
    return $myNewDevKey;
    
    
}









//#############################################################################################################
//#############################################################################################################
//#############################################################################################################
//#############################################################################################################
//#############################################################################################################
//#############################################################################################################
//#############################################################################################################
//#############################################################################################################
//#############################################################################################################
//#############################################################################################################
//#############################################################################################################
//#############################################################################################################
// MAIN BEGIN





$InitPosParamsArr = getEftPosInitialParameters($id);


$baseURL =  $InitPosParamsArr["baseurl"];
$currTID = $InitPosParamsArr["tid"];
$currMID= $InitPosParamsArr["mid"];
$currToken = $InitPosParamsArr["token"];
$currRefreshToken = $InitPosParamsArr["refreshtoken"];
$currDevKey = $InitPosParamsArr["devkey"];





if($currRefreshToken=="NONE"){
    $currToken = httpsReq_GetNewToken($InitPosParamsArr);  
    $InitPosParamsArr["token"] = $currToken;
}else{
    $currToken = httpsReq_RefreshToken($InitPosParamsArr); 
    $InitPosParamsArr["token"] = $currToken;
}


if($currToken=="NONE"){
    $currToken = httpsReq_GetNewToken($InitPosParamsArr);
    $InitPosParamsArr["token"] = $currToken;
}


LogDebugDataInTempTable("EFTPOS EPAY  >>> TOKEN: ".$InitPosParamsArr["token"]);



if($currToken=="NONE"){
    $ok=0;
    LogDebugDataInTempTable("EFTPOS EPAY NO TOKEN---------");
}





if($param=="TESTDEVICE" &&  $ok==1){
    LogDebugDataInTempTable("EFTPOS EPAY TESTDEVICE GO----------");
    httpsReq_GetTerminalsList($InitPosParamsArr, $pswd);
    //httpsReq_GetTerminalsList($InitPosParamsArr, $pswd);
}




if($param=="REDEEM" &&  $ok==1){
    LogDebugDataInTempTable("EFTPOS EPAY REDEEM GO----------");
    $currDevKey = httpsReq_GetNewRedeemDevKey($InitPosParamsArr, $pswd);    
    $InitPosParamsArr["devkey"] = $currDevKey;
}



if($param=="GETTERMINALLIST" &&  $ok==1){
    LogDebugDataInTempTable("EFTPOS EPAY GETTERMINALLIST GO----------");
    httpsReq_GetTerminalsList($InitPosParamsArr, $pswd);
}





if($param=="GETPAYED" &&  $ok==1){
    LogDebugDataInTempTable("EFTPOS EPAY GETPAYED GO----------");
    $inPayLineId = $pswd;
    $currPaymentArr =array(); 
    $currPaymentArr = prepareParastPayment($inPayLineId);
    
    $DebugTxt = json_encode($currPaymentArr);
    LogDebugDataInTempTable("EFTPOS EPAY GETPAYED  currPaymentArr:".$DebugTxt   );
    
    httpsReq_GetPayed($InitPosParamsArr, $currPaymentArr);
}









//






LogDebugDataInTempTable("EFTPOS EPAY END =======================");



















/*
//##############################################################################################################


if($param=="REDEEM" &&  $ok==1){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $baseURL = "0.0.0.0";
    $currTID = "0";
    $currMID="0";
    $currToken = "0";
    
    $sql10 = "SELECT t1.id, t1.`tid`, t1.`mid`, t1.token ,
              IF(t1.testmode=0, t2.`url`, t2.testurl) AS PosUrl   
              FROM posdevices t1 LEFT JOIN posvendors t2 ON t1.fk_posvendors=t2.id    
              WHERE t1.id=$id";
    
    //$conn->query("DELETE FROM temp;");
    $myDebugText = "EFTPOS EPAY param:$param    sql10:$sql10  ";
    $myDebugData = $conn->real_escape_string($myDebugText);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currTID =  $row10[1];
        $currMID =  $row10[2];
        $currToken =  $row10[3];
        $baseURL =  $row10[4];
    }
    $rs10->free();
    
    
    $myAPIKey = "0";
    
    $ReqArray = array();
    $ReqArray["Type"] = "webecr";
    $ReqArray["Code"] = $pswd;
    
    $FullUrl = "https://".$baseURL."/authorization/redeem/";
    $myTokenBearer = "Bearer ".$currToken;
    
    
    $Jsondata  = json_encode($ReqArray);
    $client1 = new \GuzzleHttp\Client();
    try{
        $raw_response1 = $client1->request ('POST', $FullUrl, [
            'body' => $Jsondata,
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => $myTokenBearer,
                'User-Agent' => 'RSystem3 by Droggitis IT Systems'
            ],
        ]);
        
        $response1 = $raw_response1->getBody()->getContents();
       
        
        LogDebugDataInTempTable("EFTPOS EPAY REDEEM  response: $response1 ");
 
        $ReplyArr = json_decode($response1,true);
        $myAPIKey =  $ReplyArr["Id"];
        
        $sql20 = "UPDATE posdevices SET devkey='$myAPIKey' WHERE id=$id";
        
        $myDebugText = "EFTPOS EPAY param:$param    sql20:$sql20  ";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        
        
        $conn->query($sql20);
        
        
    }catch (Exception $ex01){
        if($DebugONepay=="1"){
            LogDebugDataInTempTable("EFTPOS EPAY Guzzle ReplyError:  $ex01");
        }
        //echo $ex;
    }
    
    
    
    $conn->close();
    
    
    
    
    
    // echo json_encode($resultArr,JSON_UNESCAPED_UNICODE);
    
}




















if($param=="TESTDEVKEY" &&  $ok==1){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $vendorURL = "0.0.0.0";
    $currTID = "0";
    $currMID="0";
    $currToken = "0";
    
    $sql10 = "SELECT t1.id, t1.tid, t1.mid, 
              IF(t1.testmode=0, t2.url, t2,testurl) AS PosUrl 
              FROM posdevices t1 LEFT JOIN posvendors t2 ON t1.fk_vendors=t2.id 
              WHERE t1.id=$id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currTID =  $row10[1];
        $currMID =  $row10[2];
        $vendorURL =  $row10[3];
    }
    $rs10->free();
    

    $conn->close();
    
    $ReqArray = array(); 
    $ReqArray["username"] = "vendor_droggitis";
    $ReqArray["password"] = "044ddefb-6529-4d6f-8d00-b9bd34a94d4a";
    
   
    
    
    
    
    
    
    
   // echo json_encode($resultArr,JSON_UNESCAPED_UNICODE);
    
}



*/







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