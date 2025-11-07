<?php


$ok=0;
$lifetime=18000;

$currentusrid = '1';
$currCustomerId = '1';

session_start();
setcookie(session_name(),session_id(),time()+$lifetime);
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
    $currCustomerId = $_SESSION['cust_id'];
    $ok=1;
}

require ("RSfunctions.php");


$DebunOn="1";
$debugONsql="1";
$orderId = "0";
$OLinesCommaData = "-1";



try {
    $OLinesCommaData = $argv[1];
    $OLinesCommaData = $argv[2];
} catch (Exception $e) {
    //DO NOTHING
}

$OLinesArr = array();






$DB_ARRAY = getGlobalDbSettings();
$DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
$conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
if ($conn->connect_error) {
    trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
}
$sql1 = "SET NAMES 'utf8'";
$conn->query($sql1);

$outText  = "\n";
$currDttm = getCurrentMysqlDateTime();


//**********************************************************************
if($orderId=="0"){
    if($OLinesCommaData!='' && $OLinesCommaData!="-1"){
        $OLinesArr = explode(', ', $OLinesCommaData);
    }
}else{
    $sql10 = "SELECT id,`fk_items` FROM orderlines WHERE fk_orders='$orderId' ORDER BY id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($OLinesArr, $row10[0]);
    }
    $rs10->free();
    
}
//*****************************************




$printerTypeId = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'BILLREP_CASHREGTYPE'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $printerTypeId = $row100[1];     }
$rs100->free();


$address = "0.0.0.0";
$port = "9100";
$sql40 = "SELECT id,ip,port from printers WHERE fk_printertypes='$printerTypeId' AND isactive='1' ORDER BY id LIMIT 1";
$rs40 = $conn->query($sql40);
while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
    $address = $row40[1];
    $port =$row40[2];
}
$rs40->free();



$TAMEIAKH_PRINTCOMMENTS = "1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'TAMEIAKH_PRINTCOMMENTS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $TAMEIAKH_PRINTCOMMENTS = $row100[1];     }
    $rs100->free();
    

    
$CurrParTableName = "NO_TABLE";
$sql15 = "SELECT t1.id, t4.`name`
           FROM orderlines t1 LEFT JOIN orders t2 ON t1.fk_orders=t2.id LEFT JOIN accounts t3 ON t2.fk_accounts=t3.id LEFT JOIN tables t4 ON t3.fk_tables=t4.id
            WHERE t1.id IN($OLinesCommaData)";
$rs15 = $conn->query($sql15);
while ($row15 = $rs15->fetch_array(MYSQLI_NUM)) {
    $CurrParTableName = $row15[1];
}
$rs15->free();







if($debugONsql=="1" ){
    $debugTXT = "print_tempcasgreg BEGIN     +++++++++    printerTypeId:$printerTypeId  ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}






//###########################################################################################################
//################################ TAMEIAKH FISLINK DIRECT DEPARTMENTS AND TICKETS ##########################
//###########################################################################################################

    
    
    


if($printerTypeId=="10"){
    
    
    
    $TicketsVal = 0;
    $TicketsQTY = 0;
    
    
    $TopRemark01 = "-----------------------";
    $TopRemark02 = "  ΤΡΑΠ:".$CurrParTableName;
    $TopRemark03 = "-----------------------";

    $outText  = "";
    
    if($TAMEIAKH_PRINTCOMMENTS=="1"){
        $outText  .= "\"com\"";
        $outText  .= $TopRemark01;
        $outText  .="\r\n";
        
        $outText  .= "\"com\"";
        $outText  .= $TopRemark02;
        $outText  .="\r\n";
        
        $outText  .= "\"com\"";
        $outText  .= $TopRemark03;
        $outText  .="\r\n";
        
        $outText  .="\r\n";
    }
    
    
    
    
    //OK Try To pull together TheLines From orderlines and remarklines  BEGIN
    $MyOLinesPrinArr = array();
    
    $sql20 = "SELECT UPPER(LEFT(t4.`name`,20)), t3.qty, t3.price, TRUNCATE(t6.val, 1), t4.cashdep , t3.id    
                FROM accounts t1 LEFT JOIN  orders t2 ON t2.fk_accounts=t1.id LEFT JOIN  orderlines t3 ON t3.fk_orders=t2.id LEFT JOIN items t4 ON t3.fk_items=t4.id
                LEFT JOIN itemprices t5 ON (t3.fk_items=t5.fk_items AND  t3.fk_pricelists = t5.fk_pricelists) LEFT JOIN vat t6 ON t5.fk_vat=t6.id
                WHERE t3.id IN ($OLinesCommaData)";
    
    if($orderId!="0"){
        $sql20 = "SELECT UPPER(LEFT(t4.`name`,20)), t3.qty, t3.price, TRUNCATE(t6.val, 1), t4.cashdep , t3.id
                FROM accounts t1 LEFT JOIN  orders t2 ON t2.fk_accounts=t1.id LEFT JOIN  orderlines t3 ON t3.fk_orders=t2.id LEFT JOIN items t4 ON t3.fk_items=t4.id
                LEFT JOIN itemprices t5 ON (t3.fk_items=t5.fk_items AND  t3.fk_pricelists = t5.fk_pricelists) LEFT JOIN vat t6 ON t5.fk_vat=t6.id
                WHERE t2.id='$orderId'";
    }
    
    
    
    if($DebunOn=="1"){
        //DEBUG---------------------
        $myDebugData = "TEMPCASHREG    sql20 is:  ".  $conn->real_escape_string($sql20);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $row20[6] = array();
        array_push($MyOLinesPrinArr, $row20);
    }
    $rs20->free();
    
    
    $MyOLinesPrinArrArrSize = sizeof($MyOLinesPrinArr);
    for ($i=0; $i< $MyOLinesPrinArrArrSize; $i++){
        $parlineVatClass = $MyOLinesPrinArr[$i][3];
        $currOLId = $MyOLinesPrinArr[$i][5];
        $sql25 = "SELECT id,UPPER(LEFT(`name`,20)),qty,price,'$parlineVatClass' as vatId   FROM con_ol_remarks WHERE fk_orderlines='$currOLId'";
        $rs25 = $conn->query($sql25);
        while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
            array_push(($MyOLinesPrinArr[$i][6]), $row25);
        }
        $rs25->free();
        
        
    }//end for i

    
    
    
    //OK Try To pull together TheLines From orderlines and remarklines  END
    
    
    $CurrTotal = 0;
    for ($i=0; $i< $MyOLinesPrinArrArrSize; $i++){
        $parlineItemName = $MyOLinesPrinArr[$i][0];
        $parlineQty = $MyOLinesPrinArr[$i][1];
        $parlinePrice = $MyOLinesPrinArr[$i][2];
        $parlineVatval = $MyOLinesPrinArr[$i][3];
        $parlineCashDep = $MyOLinesPrinArr[$i][4];
        
        $parlineOneItemPrice =  $parlinePrice / $parlineQty ;
        $outText  .= mb_sprintfOEM("%-5s", "\"plu\"");
        $outText  .= mb_sprintfOEM("%-14s", " ");
        $outText  .= mb_sprintfOEM("%-24s", $parlineItemName);
        $outText  .= mb_sprintfOEM("%11.3f", $parlineQty);
        $outText  .= mb_sprintfOEM("%10.2f", $parlineOneItemPrice);
        $outText  .= mb_sprintfOEM("%9.2f", $parlineVatval);
        $outText  .= mb_sprintfOEM("%2.0f", $parlineCashDep);
        $outText  .="\r\n";
        $CurrTotal += floatval($parlinePrice);
        
        $MyREMlinesPrinArrArrSize = sizeof($MyOLinesPrinArr[$i][6]);
        for ($rmln=0; $rmln< $MyREMlinesPrinArrArrSize; $rmln++){
            
            $RemlnRemarkName = $MyOLinesPrinArr[$i][5][$rmln][1];
            $RemlnRemarkQty = $MyOLinesPrinArr[$i][5][$rmln][2];
            $RemlnRemarkPrice = $MyOLinesPrinArr[$i][5][$rmln][3];
            $RemlnRemarkVatClass = $MyOLinesPrinArr[$i][5][$rmln][4];
            
            $parlineOneItemPrice =  $RemlnRemarkPrice / $RemlnRemarkQty ;
            $outText  .= mb_sprintfOEM("%-5s", "\"plu\"");
            $outText  .= mb_sprintfOEM("%-14s", " ");
            $outText  .= mb_sprintfOEM("%-24s", $RemlnRemarkName);
            $outText  .= mb_sprintfOEM("%11.3f", $RemlnRemarkQty);
            $outText  .= mb_sprintfOEM("%10.2f", $parlineOneItemPrice);
            $outText  .= mb_sprintfOEM("%9.2f", $RemlnRemarkVatClass);
            $outText  .= mb_sprintfOEM("%2.0f", $parlineCashDep);
            $outText  .="\r\n";
            $CurrTotal += floatval($RemlnRemarkPrice);
        }
        
    }
    
  

    
    $outText  .="\r\n";
    //IF Tickets Exist

    $outText  .= sprintf("%-7s", "\"to1\"");
    $outText  .= "1";
    $outText  .= sprintf("%10.2f", $CurrTotal);
    
    $outText  .="\r\n";
    
    $newStr4 = iconv("UTF-8", "CP1253", $outText);
    
    
}//end if  printer id 10







//-----------------------------------------------------------------------------------------------------------
//-------------------------------- TAMEIAKH FISLINK DIRECT DEPARTMENTS AND TICKETS  END --------------------------
//-----------------------------------------------------------------------------------------------------------







/*

$address = "0.0.0.0";
$port = "9100";



$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'TEMPCASHREG_PRINTER_IP'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $address = $row100[1];     }
$rs100->free();

$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'TEMPCASHREG_PRINTER_ADDRESS'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $port = $row100[1];     }
$rs100->free();

*/


if($DebunOn=="1"){
    //DEBUG---------------------
    $myDebugData = "TEMPCASHREG   address: $address  port:$port  ";
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    $myDebugData = "TEMPCASHREG   newStr4: $newStr4  ";
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
}



/*
usleep(300);
if($address!="" && $address!="0.0.0.0"){
    try {
        $sock = socket_create(AF_INET, SOCK_STREAM, 0);
        socket_connect($sock , $address , $port);
        $message = $newStr4;
        socket_send ( $sock , $message , strlen($message) , 0);
        socket_close($sock);
    } catch (Exception $e) {
        $debugTxt = "SOCKET PROBLEM_>   ".$e->getMessage() . "\n";
    }
}
*/



usleep(300);
if($address!="" && $address!="0.0.0.0"){
    try {
        $fp=pfsockopen($address,$port,$errno, $errstr, 15);
        stream_set_timeout($fp, 30);
        if (!$fp) {
            error_log("TEMPCASHREG PRINT TCP SOCKET ERROR ".$errstr,0);
        }else{
            fputs($fp,$newStr4);
        }
        fclose($fp);
    }catch (Exception $e) {
        // $debugTxt = "SOCKET PROBLEM_>   ".$e->getMessage() . "\n";
        error_log("TEMPCASHREG PRINT TCP SOCKET PROBLEM ".$e->getMessage(),0);
    }
}









?>