<?php
session_start();


$currentusrid = '1';
$currCustomerId = '1';
$ok=1;


require ("RSfunctions.php");


$debugON = "0";

$InParam = "NONE";
$InAccId = "-1";
$InParId ="-1";

$isRetry = "0";

$inArr = array();
try {
    $InParam = $argv[1];
    $InAccId = $argv[2];
    $InParId = $argv[3];
    $isRetry =  $argv[4];
} catch (Exception $e) {
    //DO NOTHING
}







$DB_ARRAY = getGlobalDbSettings();
$DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
$conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
if ($conn->connect_error) {
    trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
}
$sql1 = "SET NAMES 'utf8'";
$conn->query($sql1);

$currDttm = getCurrentMysqlDateTime();
$TodayBeginDttm = getTodayBeginDttm();

$serverIP = "127.0.0.1";

try {
    $serverIP = $_SERVER["SERVER_ADDR"];
}
catch(Exception $e) {
    //echo 'Message: ' .$e->getMessage();
    $serverIP = gethostbyname($_SERVER['SERVER_NAME']);
}


$iHostURL = "0.0.0.0";
$iHostKEY = "0.0.0.0";
$STORE_IHOST_CODE = "000";

$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='IHOST_URL';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $iHostURL = $row100[1];     }
$rs100->free();


$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='IHOST_STORE_CODE';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $STORE_IHOST_CODE = $row100[1];     }
$rs100->free();

$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='IHOST_KEY';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $iHostKEY = $row100[1];     }
$rs100->free();

$iHostRetryAfterSec = 15;
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='IHOST_RETRYSEC';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $iHostRetryAfterSec = intval(  $row100[1]  );     }
$rs100->free();


$accName = "NONE";
$LastOrderDttm ="2020-01-01 00:00:00";
$sql100 = "SELECT id,`name`,dttm FROM accounts WHERE `id`='$InAccId';";


$DebugText = "jdatain FROM iHost ERROR  at $serverIP   sql100: $sql100   ";
//send_debug_syslogFromNonSession($DebugText);  



$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    
    $accName = $row100[1];
    $LastOrderDttm = $row100[2];

}
$rs100->free();


    


//------------------------------------

    
    $ch = curl_init($iHostURL);
    
    
    $iHostItemRecArr = array("ItemUniqueId"=> '1', "Name"=>'IHOST_ITEM', "Quantity"=>1, "UnitPrice"=>'1', "ItemDiscountPercent"=>0,"ItemDiscountValue"=>0,"FinalValue"=>1,"Remarks"=>'',"SubItems"=>null);
    $iHostItemsArr = array($iHostItemRecArr);
    
    //$iHostDataArr = array( "StoreIdVat"=>$STORE_IHOST_CODE,"transactionId"=>$InParId, "TableCode"=>$accName, "OrderPayedTime"=>$currDttm, "OrderIssuedTime"=>$LastOrderDttm, "Items"=>$iHostItemsArr);
    $iHostDataArr = array( "StoreIdVat"=>$STORE_IHOST_CODE,"transactionId"=>$InParId, "TableCode"=>$accName, "OrderPayedTime"=>$currDttm, "Items"=>$iHostItemsArr);
        
    $payload = json_encode($iHostDataArr);
    

    $DebugText = "print_ihost TO iHost Go!  at $serverIP  POST  iHostURL:$iHostURL   iHostKEY:$iHostKEY  payload: $payload  ";
    //send_debug_syslogFromNonSession($DebugText);
    
    /*
    curl_setopt($ch, CURLOPT_POST, 1);
    //curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    //curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    curl_setopt($ch, CURLOPT_USERPWD, $iHostKEY);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    // curl_setopt($ch, CURLOPT_USERPWD, "$login:$password");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $result = curl_exec($ch);
    $DebugJSONtxt = "JSON: ";
    */
    
  
     curl_setopt($ch, CURLOPT_POST, 1);
     
     $headers = array(
     'Content-Type: application/json',
     'Authorization: Basic '. $iHostKEY
     );
     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
     curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
     curl_setopt($ch, CURLOPT_FAILONERROR, true);
     $result = curl_exec($ch);
     $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
     sleep(2);
     
     
     $DebugJSONtxt = "DEBUG: http_status:".$http_status."    ";
         
    
    
    /*
     * 
    $headers = array(
    'Content-Type: application/json',
    'Authorization: Basic '. base64_encode("$username:$password")
    );
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
     */
    
    
    
    
    
    
    $currStatus = "UNKNOWN";
    $currErrorCode = "ERROR";
    $currErrorDescription =  "UNKNOWN ERROR ";
    
    
    
    
    if(curl_errno($ch)){
        $DebugJSONtxt .= " curlErrorNo:".curl_error($ch)."  ";
        
        $currErrorDescription.=$DebugJSONtxt;
        
        $DebugText = "print_ihost FROM iHost ERROR  at $serverIP   data: $DebugJSONtxt   ";
        //send_debug_syslogFromNonSession($DebugText);  
        
    }else{
        $DebugText = "jdatain FROM iHost OK  at $serverIP   result: $result   ";
        //send_debug_syslogFromNonSession($DebugText);
        
        
        $phpResultArr = array();
        $phpResultArr = json_decode($result);
        
        $currStatus = $phpResultArr->Status;
        $currErrorCode = $phpResultArr->ErrorCode;
        $currErrorDescription =  $phpResultArr->ErrorDescription;
        
        if (is_null($currErrorCode) && $currStatus=="true"){$currErrorCode="OK";}
        if (is_null($currErrorDescription) && $currStatus=="true"){$currErrorDescription="OK";}
        

        
                
    }
    
    
    $DebugText = "print_ihost FROM iHost OK  at $serverIP   currStatus: $currStatus   iHostErrorCode:$currErrorCode  iHostErrorDescription:$currErrorDescription ";
    //send_debug_syslogFromNonSession($DebugText); 
    
    
    curl_close($ch);
    
    $ihostErrorsId = "2";
    $sql10 = "SELECT id,errorcode from ihost_errors WHERE errorcode='$currErrorCode'";
    
    //$DebugText = "print_ihost FROM iHost ERROR  at $serverIP   sql10: $sql10   ";
    ////send_debug_syslogFromNonSession($DebugText);  
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $ihostErrorsId = $row10[0];        
    }
    $rs10->free();
    
    $errordescr = $http_status." ".$currErrorDescription;
    
    
    $sql20 = "INSERT INTO ihost_log (dttm,tblname,reason,bodypost,status,retries,errorcode,errordescr,fk_ihost_errors,transactionid) 
                VALUES ('$currDttm','$accName','NEWREC','$payload','$currStatus','$isRetry','$currErrorCode','$errordescr','$ihostErrorsId','$InParId')";
    $conn->query($sql20);
    
    
$conn->close();










if($isRetry=="0" && ($http_status==503 || $http_status==500 || $http_status==404 || $currErrorCode=="2200000007"  ) ){   
    sleep($iHostRetryAfterSec);
    $PrintToIHOSTCommand="php print_ihost.php  1000  $InAccId  $InParId  1 > /dev/null &";
    exec($PrintToIHOSTCommand);
}











?>
