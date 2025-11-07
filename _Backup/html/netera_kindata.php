<?php
//mHeaders.put("Content-Type", "application/json");

ini_set('default_charset', 'utf-8');
$ok=0;
$lifetime=18000;
setcookie(session_name(),session_id(),time()+$lifetime);

require ("RSfunctions.php");

$param = "NONE";
$inParamsArr = array();
$resultArr =  array();

$mypost = file_get_contents('php://input');
$MyJData = json_decode(stripslashes($mypost));
$inParamsArrSize = sizeof($MyJData);

$DebugON="1";



/*
$serverIP = $_SERVER["SERVER_ADDR"];
$DebugText = "netera_kindata BEGIN at $serverIP  POST  param:$param   MyJData: ".json_encode($MyJData);;
send_debug_syslogFromNonSession($DebugText);
*/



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
        $inParamsRec = array();
        $inParamsRec[0] = $MyRec->Netera_Secret;
        $inParamsRec[1] = $MyRec->askedParam;
        $inParamsRec[2] = $MyRec->FromDttm;
        $inParamsRec[3] = $MyRec->ToDttm;
       // $inParamsRec[3] = $MyRec->ToDttm;
        array_push( $inParamsArr, $inParamsRec);
    }//end for each
    
    $ok=1;
  
}//end in external json data






$debugParam="NONE";
$debugParam= $_GET['debugParam'];
if($debugParam=="TEST"){
    $ok=1;
    
    $inParamsRec = array();
    $inParamsRec[0]="netera";
    $inParamsRec[1]="GETKINISEIS";
    $inParamsRec[2]="2020-07-14 00:00:00";
    $inParamsRec[3]="2020-07-20 23:59:59";
    array_push( $inParamsArr, $inParamsRec);
}


if($debugParam=="TEST2"){
    $ok=1;
    
    $inParamsRec = array();
    $inParamsRec[0]="netera";
    $inParamsRec[1]="GET_ENDOFDAY";
    $inParamsRec[2]="2020-07-14 00:00:00";
    $inParamsRec[3]="2020-07-20 23:59:59";
    array_push( $inParamsArr, $inParamsRec);
}




try {
    $param = $inParamsArr[0][1];
    
} catch (Exception $e) {
    $param = "NONE";
    
}




$serverIP = $_SERVER["SERVER_ADDR"];



if($DebugON==1){
    $DebugText = "netera_kindata ___________   at $serverIP  POST  param:$param  ok:$ok   inParamsArr: ".json_encode($inParamsArr);;
    error_log($DebugText,0);
}







if($ok==1 && $param=="GETKINISEIS"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    
    
    
    $inParamsArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $inParamsArrSize; $i++){
        $remoteSecret = $conn->real_escape_string($inParamsArr[$i][0]);
        $FromDttm = $conn->real_escape_string($inParamsArr[$i][2]);
        $ToDttm = $conn->real_escape_string($inParamsArr[$i][3]);
    }
  
    
    if($DebugON=="1"  && $debugParam==$param){
        $DebugText = "netera_kindata __GETKINISEIS remoteSecret:$remoteSecret  FromDttm:$FromDttm  ToDttm:$ToDttm ";
        $DebugTxt = $conn->real_escape_string($DebugText);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
   
    
    
    $MyNETERASECRET = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'NETERA_SECRET'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $MyNETERASECRET = $row100[1];     }
    $rs100->free();
    
    
    
    $resultArr = array();
    
    if($remoteSecret==$MyNETERASECRET){
        
        $RChargePaymentLinesArr = array();
        $sql10 = "SELECT t1.id,t2.ol_ids, t3.id AS custId, t3.extId AS custExtId 
              FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id  LEFT JOIN customers t3 ON t2.fk_customers=t3.id  
              WHERE t2.dttm>='$FromDttm' AND t2.dttm  <='$ToDttm' AND t1.fk_paytypes=4";
        
        
        
        if($DebugON=="1"  && $debugParam==$param){
            $DebugText = "netera_kindata __GETKINISEIS    sql10:  $sql10";
            $DebugTxt = $conn->real_escape_string($DebugText);
            $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
        
        
        
        
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
            array_push($RChargePaymentLinesArr, $row10);
        }
        $rs10->free();
        
        
        $RChargePaymentLinesArrSize = sizeof($RChargePaymentLinesArr);
        for ($i=0; $i< $RChargePaymentLinesArrSize; $i++){
            $paymentLineId = $RChargePaymentLinesArr[$i][0];
            $FoundOLIds = $RChargePaymentLinesArr[$i][1];
            $currCustExtId =  $RChargePaymentLinesArr[$i][3];

            
            $sql20 = "SELECT t2.parnum AS OrderId, t2.dttm AS Lastupdatedt, '$currCustExtId' AS Reservation_code, '0' AS PaymentType, t1.price AS Price,
                  t1.qty AS Quantity,  (t4.val/100) AS Tax,  t1.itemname   AS  `Name`
              FROM parlines t1 LEFT JOIN parastatika t2 ON t1.fk_parastatika=t2.id LEFT JOIN customers t3 ON t2.fk_customers=t3.id  LEFT JOIN vat t4 ON t1.fk_vat=t4.id
              WHERE t1.fk_orderlines IN ($FoundOLIds) 
              ORDER BY t2.dttm";
            
           // send_debug_syslogFromNonSession("netera_kindata __GETKINISEIS   loop: $i  sql20:  $sql20");
            
            $rs20 = $conn->query($sql20);
            
            while ($row20 = $rs20->fetch_array(MYSQLI_ASSOC)) {
                array_push($resultArr, $row20);
            }
            $rs20->free();
            
            
            
        }//end for i-----------
        
        
    }else{
        $resultRec = array("OrderId" => "0", "Lastupdatedt" => "2020-01-01 00:00:00", "Reservation_code" => "0", "PaymentType"=>"0", "Price"=>"0","Quantity"=>"0","Tax"=>"0", "Name"=>"NO_DATA",);
        array_push($resultArr, $resultRec);
    }
    $conn->close();
    echo json_encode($resultArr);
}




























if($ok==1 && $param=="GET_ENDOFDAY"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $resultArr=array();
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    
    
    
    $inParamsArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $inParamsArrSize; $i++){
        $remoteSecret = $conn->real_escape_string($inParamsArr[$i][0]);
        $FromDttm = $conn->real_escape_string($inParamsArr[$i][2]);
        $ToDttm = $conn->real_escape_string($inParamsArr[$i][3]);
    }//end for i
 
    if($DebugON=="1"  && $debugParam==$param){
        $DebugText = "netera_kindata ____GET_ENDOFDAY remoteSecret:$remoteSecret  FromDttm:$FromDttm  ToDttm:$ToDttm ";
        $DebugTxt = $conn->real_escape_string($DebugText);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    
    $MyNETERASECRET = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'NETERA_SECRET'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $MyNETERASECRET = $row100[1];     }
    $rs100->free();
    
    
    
    $resultArr = array();
    
    if($remoteSecret==$MyNETERASECRET){
        
        $DatesArr = array();
        $FromDt = substr($FromDttm, 0,10);
        $ToDt = substr($ToDttm, 0,10);
        
        $DatesArr =  createDateRangeArray($FromDt,$ToDt);
        
        
        $TodayBeginOfDayDttm =getTodayBeginDttm();
        $TodayEndOfDayDttm = getDatePlus24Hours($TodayBeginOfDayDttm);
        
        
        $DatesArrSize = sizeof($DatesArr);
        for ($d=0; $d< $DatesArrSize; $d++){
            $currDt = $DatesArr[$d];
            $currBeginOfDateDttm = getBeginDttmOfDate($currDt);
            $currEndOfDateDttm =  getDatePlus24Hours($currBeginOfDateDttm);
            
            
            
            if($DebugON=="1"  && $debugParam==$param){
                $DebugText = "netera_kindata ____GET_ENDOFDAY    currDt:$currDt  currBeginOfDateDttm:$currBeginOfDateDttm    currEndOfDateDttm:$currEndOfDateDttm";
                $DebugTxt = $conn->real_escape_string($DebugText);
                $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
                $conn->query($debugSql);
            }
            
            
            
            
            $sql10 = "SELECT DATE('$currBeginOfDateDttm') AS Dt, t3.erpcode AS Payment, SUM(t1.ammount) AS Price
                FROM   paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments = t2.id   LEFT JOIN paytypes t3 ON t1.fk_paytypes=t3.id
                WHERE t3.isactive=1   AND  t2.dttm>='$currBeginOfDateDttm' AND t2.dttm<'$currEndOfDateDttm'  AND   '$currEndOfDateDttm'<='$TodayEndOfDayDttm'       
                GROUP BY  t3.erpcode;";
            
            //send_debug_syslogFromNonSession("netera_kindata ____GET_ENDOFDAY    sql10:  $sql10");
            
            if($DebugON=="1"  && $debugParam==$param){
                $DebugText = "netera_kindata ____GET_ENDOFDAY    sql10:  $sql10";
                $DebugTxt = $conn->real_escape_string($DebugText);
                $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
                $conn->query($debugSql);
            }
            
            
            
            $rs10 = $conn->query($sql10);
            
            while ($row10 = $rs10->fetch_array(MYSQLI_ASSOC)) {
                array_push($resultArr, $row10);
            }
            $rs10->free();
            
            
            
            
        }//end for d
    }//end    if($remoteSecret==$MyNETERASECRET)
    
    
        
        $resultArrSize = sizeof($resultArr);
        if($resultArrSize==0){
            $resultRec = array("Payment" => "0", "Price" => "0");
            array_push($resultArr, $resultRec);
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


