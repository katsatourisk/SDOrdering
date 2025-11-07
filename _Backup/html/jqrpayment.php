<?php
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
//require_once 'HTTP/Request2.php';
$RequestServed = 0;

$DebugONqr="1";
$debugParamQR="qrpays_getqrcode";



if( isset($_POST["param"]) ) {
    $param = $_POST['param'];
    $inParamsArr = $_POST['jDataArr'];
    
    if($param!='' && $param!="NONE" && sizeof($inParamsArr)>0){
        $ok=1;
    }
    
    if (!is_ajax()) {
        $ok=0;
    }
    
}


/*
$debugParamIN="NONE";
$debugParamIN= $_GET['debugParam'];
if($debugParamIN=="TEST"){
    $ok=1;
    $param = "100_10_004";
    $inParamsArr[0]="-1";
    $inParamsArr[1]= $_GET['accId'];
    $inParamsArr[2]="2";
}
*/









if ($ok == 1 && $param == "qrpays_getqrcode"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $payTypeId= $conn->real_escape_string($inParamsArr[1]);
    $Ammount= $conn->real_escape_string($inParamsArr[2]);
    $Ammount = preg_replace( '/,/', '.', $Ammount);
    $Ammount = str_replace(",",".",$Ammount);
    
    // if($selRemCatFLT==""){$selRemCatFLT="%";}
    
    
    
    $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    
    
    if($DebugONqr=="1"  && $debugParamQR==$param){
        $conn->query("DELETE FROM temp");
        $DebugStr = "QRPAYMENTS   GO!!!!!!  $param  ==================================================";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        error_log("QRPAYMENTS--------------------------",0);
    }
    
    
    
    $url = "0.0.0.0";
    $apiKey ="NONE";
    
    
    $sql10 = "SELECT t1.id,t1.`name`,t1.cashcardcredit,'0','0',t1.ecr_paydevname ,
               t2.id AS posdevId,t2.token,
               t3.id AS posvendId, t3.url AS posvendurl
              FROM paytypes t1 LEFT JOIN posdevices t2 ON t1.fk_posdevices=t2.id LEFT JOIN posvendors t3 ON t2.fk_posvendors=t3.id
              WHERE t1.isactive=1 AND t1.cashcardcredit>1  AND t2.isactive=1 AND t3.isactive=1 AND t1.id='$payTypeId'
              ORDER BY  t1.reppr, t1.`name`,t1. cashcardcredit";
    
    if($DebugONqr=="1"  && $debugParamQR==$param){
        $DebugStr = "sql10: $sql10";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $url = "https://".$row10[9];
        $apiKey = $row10[7];
    }
    $rs10->free();
    
    
    $resultQrCode = "NONE";
    $ResultTransactionId = "0";
    
    /*
    $reqData = [
        "receiptContent" => "RSystem",
        "paymentAmount" => floatval($Ammount),
        "QRPaymentsSendOrder" => "56789"
    ];
   
    $reqData = [
        "receiptContent" => "RSystem",
        "paymentAmount" => 10,
        "QRPaymentsSendOrder" => "56789"
    ];
   
*/
    
    $reqData = array(
        "receiptContent" => "RSystem QrCode Payment",
        "paymentAmount" => $Ammount,
        "QRPaymentsSendOrder" => "56789"
    );
    $reqDataJSON = json_encode($reqData);
    
   
    if($DebugONqr=="1"  && $debugParamQR==$param){
        $DebugStr = "url:  $url      data: $reqDataJSON";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL,  'https://api.qr-pays.com/v1/QrScanning/PostDatafromEOrder' );
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); 
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_VERBOSE, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $reqDataJSON);    
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: */*',
        'Content-Type: application/json',
        'CustomerUniqueId: '.$apiKey
    ]);
    
    
    /*
 
        'CustomerUniqueId: 7FF30C054403D3AB6F65DE87CF1BBD7AB0A155C6FC24EC67B60750DB727CCFEFE4421BAD860EA3DBEAE51AF118FABA0CEF91A18A3630C660C164E13B91B918DCBE45FF3DB08867CC'

     */
    
    //$response = "NONE";
    $response = curl_exec($ch);
    $responseArr = array();
    $responseArr = json_decode($response,true);
    
    
    if (curl_errno($ch)) {
        $DebugStr = "CurlErrors: ". curl_error($ch);
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    } else {
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $DebugStr = "HTTP Code: $httpCode";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    

    
    curl_close($ch);
    
    $currQRcodeLink = "NO_DATA";
    $currTransactionId = "0";
    //$currQRcodeLink = $responseArr->newQRstring;
    $currQRcodeLink = $responseArr["newQRstring"];
    $currTransactionId= $responseArr["uniqueTransactionId"];
    
    $currQRcodeLink = $conn->real_escape_string($currQRcodeLink);
    
    
    $DebugStr = "currQRcodeLink: $currQRcodeLink  ";
    $DebugTxt = $conn->real_escape_string($DebugStr);
    $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    
    
    
   
  /*
    if($DebugONqr=="1"  && $debugParamQR==$param){
        $DebugStr = "response:   $response";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
  */

    $conn->close();
    
    
    $resultArr[0]=$currQRcodeLink;
    $resultArr[1] = "0";
    $resultArr[2] = $currTransactionId;
    $RequestServed = 1;
    echo json_encode($resultArr);
}

















if ($ok == 1 && $param == "qrpays_confirmQrPayment"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $payTypeId= $conn->real_escape_string($inParamsArr[1]);
    $paymentId= $conn->real_escape_string($inParamsArr[2]);
    
    
    $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $resultArr[0] = $paymentId;
    $resultArr[1] = "Pending";
    
    
    
    if($DebugONqr=="1"  && $debugParamQR==$param){
        $conn->query("DELETE FROM temp");
        $DebugStr = "qrpays_confirmQrPayment   GO!!!!!!  $param  ==================================================";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        error_log("QRPAYMENTS--------------------------",0);
    }
    
    
    
    $url = "0.0.0.0";
    $apiKey ="NONE";
    
    
    $sql10 = "SELECT t1.id,t1.`name`,t1.cashcardcredit,'0','0',t1.ecr_paydevname ,
               t2.id AS posdevId,t2.token,
               t3.id AS posvendId, t3.url AS posvendurl
              FROM paytypes t1 LEFT JOIN posdevices t2 ON t1.fk_posdevices=t2.id LEFT JOIN posvendors t3 ON t2.fk_posvendors=t3.id
              WHERE t1.isactive=1 AND t1.cashcardcredit>1  AND t2.isactive=1 AND t3.isactive=1 AND t1.id='$payTypeId'
              ORDER BY  t1.reppr, t1.`name`,t1. cashcardcredit";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $url = "https://".$row10[9];
        $apiKey = $row10[7];
    }
    $rs10->free();
    
    /*
    $reqData = array(
        "receiptContent" => "RSystem QrCode Payment",
        "GetTranactionStatus" => $paymentId 
    );
    $reqDataJSON = json_encode($reqData);
    */
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL,  'https://api.qr-pays.com/v1/QrScanning/GetTranactionStatus' );
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_VERBOSE, true);
    curl_setopt($ch, CURLOPT_GET, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: */*',
        'CustomerUniqueId: '.$apiKey,
        'TransactionId: '.$paymentId
    ]);
        
    
    $response = curl_exec($ch);
    $responseArr = array();
    $responseArr = json_decode($response,true);
    
    
    if (curl_errno($ch)) {
        $DebugStr = "CurlErrors: ". curl_error($ch);
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    } else {
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $DebugStr = "HTTP Code: $httpCode";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    $currQRcodeResult = $responseArr["results"];
    $resultArr[1] = $currQRcodeResult;
    
    if($DebugONqr=="1"  && $debugParamQR==$param){
        $DebugStr = "response:   $response";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    curl_close($ch);
    
    
    $conn->close();
    
  
    $RequestServed = 1;
    echo json_encode($resultArr);
}


















































//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXxx







if ($ok == 1 && $param == "004_70"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $conn->query("DELETE FROM temp");
        $DebugStr = "004_70   GO!!!!!!==================================================";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    $payTypeId= $conn->real_escape_string($inParamsArr[1]);
    $Ammount= $conn->real_escape_string($inParamsArr[2]);
    
    $url = "0.0.0.0";
    $apiKey ="NONE";
    
    
    $sql10 = "SELECT t1.id,t1.`name`,t1.cashcardcredit,'0','0',t1.ecr_paydevname ,
               t2.id AS posdevId,t2.token,
               t3.id AS posvendId, t3.url AS posvendurl
              FROM paytypes t1 LEFT JOIN posdevices t2 ON t1.fk_posdevices=t2.id LEFT JOIN posvendors t3 ON t2.fk_posvendors=t3.id
              WHERE t1.isactive=1 AND t1.cashcardcredit>1  AND t2.isactive=1 AND t3.isactive=1 AND t1.id='$payTypeId'
              ORDER BY  t1.reppr, t1.`name`,t1. cashcardcredit";
    
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $url = "https://".$row10[9];
        $apiKey = $row10[7];
    }
    $rs10->free();
    
    
    $resultQrCode = "NONE";
    $ResultTransactionId = "0";
    
    
    //**********
    //$tempRandormLocalKey = generateRandomStringNums(10);
    $tempRandormLocalKey = "1451419485710923457860192478569274650192345786190234867";
    
    
    
    $data = [
        "receiptContent" => "RSystem by Droggitis IT Systems",
        "paymentAmount" => $Ammount,
        "localAppId" => $tempRandormLocalKey,
    ];
    
    
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $DebugStr = "url: $url  Ammount: $Ammount ";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    $ch = curl_init($url);
    
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "accept: */*",
        "Content-Type: application/json",
        "CustomerUniqueId: $apiKey",
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    
    $response = curl_exec($ch);
    
    if (curl_errno($ch)) {
        
        $DebugStr = "curl ERROR:  curl_error($ch) ";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
        
    } else {
        $DebugStr = "curl SUCCESS!!!!: $response ";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
    }
    
    sleep(10);
    
    curl_close($ch);
    
    
    
    
    //*******
    
    
    
    
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}







if($ok=='0' || $RequestServed==0){
    //echo "ERROR!!!!";
    $resultArr =  array();
    $resultArr[0] = "NO DATA";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}

?>







