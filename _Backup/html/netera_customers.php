<?php
session_start();

//mHeaders.put("Content-Type", "application/json");

ini_set('default_charset', 'utf-8');
$ok=0;
$lifetime=18000;
setcookie(session_name(),session_id(),time()+$lifetime);

require ("RSfunctions.php");

$param = "NONE";
$inParamsArr = array();
$resultArr =  array();


$DebugON="1";


$mypost = file_get_contents('php://input');
$MyJData = json_decode(stripslashes($mypost));
$inParamsArrSize = sizeof($MyJData);




$serverIP = $_SERVER["SERVER_ADDR"];

$DebugText = "netera_customers BEGIN at $serverIP  POST  param:$param   MyJData: ".json_encode($MyJData);;

if($DebugON==1){
    $DebugText = "netera_customers BEGIN at $serverIP  POST  param:$param   MyJData: ".json_encode($MyJData);;
    error_log($DebugText,0);
}





if( isset($_POST["param"]) ) {
    $param = $_POST['param'];
    $inParamsArr = $_POST['jDataArr'];
    if($param!='' && $param!="NONE" && sizeof($inParamsArr)>0){
        $ok=1;
        ////LogDebugData("OK TO GO!!!! " + $param);
    }   
}





if( !isset($_POST["param"]) && $inParamsArrSize>0){
       
    foreach($MyJData as $MyRec){
        $currCustArr = array();
        $currCustArr[0] = "-1";
        $currCustArr[1] = $MyRec->Reservation_code;
        $currCustArr[2] = $MyRec->Room_name;
        $currCustArr[3] = $MyRec->Customer_name;
        array_push( $inParamsArr, $currCustArr);   
    }//end for each
    
    $ok=1; 
}//end in external json data




//$serverIP = $_SERVER["SERVER_ADDR"];
if($DebugON==1){
    $DebugText = "netera_customers at $serverIP  POST  param:$param  ok:$ok   inParamsArr: ".json_encode($inParamsArr);;
    error_log($DebugText,0);
}




$debugParam="NONE";
$debugParam= $_GET['debugParam'];
if($debugParam=="TEST"){
    $ok=1;
    $inParamsArr[0]="-1";
    $inParamsArr[1]="NO ROOM";
    $inParamsArr[2]="NO CUSTOMER";
}





if($ok==1){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    if($DebugON=="1"  && $debugParam==$param){
        $DebugText = "netera customers   at $serverIP  on  $currDttm  BEGIN";
        $DebugTxt = $conn->real_escape_string($DebugText);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
   
    //send_debug_syslogFromNonSession($DebugText);
    
    $sql15 = "UPDATE customers SET isactive='0' WHERE is_hotel='1'";
    $conn->query($sql15);
    
    $inParamsArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $inParamsArrSize; $i++){
        
        $id = $conn->real_escape_string($inParamsArr[$i][0]);
        $RsvId = $conn->real_escape_string($inParamsArr[$i][1]);
        $RoomName = $conn->real_escape_string($inParamsArr[$i][2]);
        $CustName = $conn->real_escape_string($inParamsArr[$i][3]);
    
        
        $RsystemCustName = "R".$RoomName." ".$CustName;
        
        
        $CurrCustomerExists="0";
        $sql10 = "SELECT id,`name` FROM customers WHERE extId='$RsvId'";
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
            $CurrCustomerExists="1";
            $inParamsArr[$i][0] = $row10[0];
        }
        $rs10->free();
        
        if($DebugON=="1"  && $debugParam==$param){
            $DebugText = "netera_customers at $serverIP  LOOP: $i  sql10:$sql10   CurrCustomerExists:$CurrCustomerExists";
            $DebugTxt = $conn->real_escape_string($DebugText);
            $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
        
        
        if( $CurrCustomerExists=="1"){
            $sql20 = "UPDATE customers SET `name`='$RsystemCustName',remarks='', person='$RsystemCustName', isactive='1' WHERE extId='$RsvId' AND is_hotel='1'";
            $conn->query($sql20);
        }else{
            $sql20 = "INSERT INTO customers (`name`,person,isactive,extId,is_hotel,fk_customertypes) VALUES ('$RsystemCustName','$RsystemCustName','1','$RsvId','1','1')";
            $conn->query($sql20);
            $inParamsArr[$i][0] = $conn->insert_id;
        }
        
        
        
        if($DebugON=="1"  && $debugParam==$param){
            $DebugText = "netera_customers at $serverIP  LOOP: $i  sql20:$sql20   CurrCustomerExists:$CurrCustomerExists";
            $DebugTxt = $conn->real_escape_string($DebugText);
            $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
        
    }
    $conn->close();
  
    echo json_encode($resultArr);
    
    
}




if($ok=='0'){
    //echo "ERROR!!!!";
    $resultArr =  array();
    $resultArr[0] = "NO DATA";
    $resultArr[1] = "";
    echo json_encode($resultArr);
}




?>