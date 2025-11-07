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


$DebunOn="0";

$OLinesCommaData = "-1";

try {
    //var_dump($argv);
    $OLinesCommaData = $argv[1];
} catch (Exception $e) {
    //DO NOTHING
}

$OLinesArr = array();


if($OLinesCommaData!='' && $OLinesCommaData!="-1"){
    $OLinesArr = explode(', ', $OLinesCommaData);
    //$OLinesArr = $OLinesCommaData;
}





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

$LOGO_ONPRINTS = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'LOGO_ONPRINTS'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $LOGO_ONPRINTS = $row100[1];     }
$rs100->free();



$ANALYSIFPA_ONLIANIKI = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'ANALYSIFPA_ONLIANIKI'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ANALYSIFPA_ONLIANIKI = $row100[1];     }
$rs100->free();


if($LOGO_ONPRINTS=="1"){

        //LOGO ------------------------------------------------------------------------------
        $outText  = "\n";
        $outText  .= chr(27).chr(33).chr(0);
        $outText  .= '------------------------------------------'."\n";
        
        $outText  .= chr(27).chr(33).chr(16);
        
        $sql10 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'LOGO_LINE_%' order BY `param`";
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
            $currLogoLine = $row10[1];
            if((strlen($currLogoLine))>2){
                //array_push($LogoArr, $row10);
                $outText  .= $currLogoLine."\n";
            }
        }
        $rs10->free();
        
        $outText  .= chr(27).chr(33).chr(0);
}//end if $LOGO_ONPRINTS


$outText  .= '------------------------------------------'."\n";
$outText  .= chr(27).chr(33).chr(16);
$outText  .= 'BILL REPORT...'."\n";
$outText  .= chr(27).chr(33).chr(0);
$outText  .= '------------------------------------------'."\n";


$sql15 = "SELECT t1.id, t4.`name`
           FROM orderlines t1 LEFT JOIN orders t2 ON t1.fk_orders=t2.id LEFT JOIN accounts t3 ON t2.fk_accounts=t3.id LEFT JOIN tables t4 ON t3.fk_tables=t4.id 
            WHERE t1.id IN($OLinesCommaData)";


if($DebunOn=="1"){
    //DEBUG---------------------
    $myDebugData = " PROXEIRO GO --------------------------   sql15 is:  ".  $conn->real_escape_string($sql15);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
}



$CurrParTableName = "...";
$rs15 = $conn->query($sql15);
while ($row15 = $rs15->fetch_array(MYSQLI_NUM)) {
    $CurrParTableName = $row15[1];
}
$rs15->free();



$sql18 = "SELECT t1.id,t3.`name`   FROM orderlines t1 LEFT JOIN orders t2 ON t1.fk_orders=t2.id LEFT JOIN waiters t3 ON t2.fk_waiters=t3.id   WHERE t1.id IN($OLinesCommaData)";


/*
//DEBUG---------------------
$myDebugData = " PROXEIRO   sql18 is:  ".  $conn->real_escape_string($sql18);
$mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
$conn->query($mydebugsql);
*/

$rs18 = $conn->query($sql18);
while ($row18 = $rs18->fetch_array(MYSQLI_NUM)) {
    $CurrParWaiterName = $row18[1];
}
$rs18->free();




$outText  .=  fixUTF8StringFor437Printer("Ημνία-ώρα:"). sprintf("%-18s",$currDttm)."\n";
$outText  .= chr(27).chr(33).chr(16);
$outText  .= fixUTF8StringFor437Printer("Τραπεζι: "). sprintf("%-31s",fixUTF8StringFor437Printer($CurrParTableName))."\n";
$outText  .= chr(27).chr(33).chr(0);
$outText  .= "Σερβιτ:  ". $CurrParWaiterName."\n";



//ITEMS DATA ----------------------------------------------------
$outText  .= '------------------------------------------'."\n";
$outText  .= 'ΕΙΔΟΣ               ΠΟΣ     ΑΞΙΑ       ΦΠΑ'."\n";
$outText  .= '------------------------------------------'."\n";

//  $sql20 = "SELECT LEFT(itemname,18), qty, price,TRUNCATE(vatval, 1)  FROM parlines WHERE fk_parastatika='$inParId'";


$MyOLinesPrinArr = array();

$sql20 = "SELECT LEFT(t4.`name`,18), t3.qty, t3.price,  t6.val , t3.id 
                FROM accounts t1 LEFT JOIN  orders t2 ON t2.fk_accounts=t1.id LEFT JOIN  orderlines t3 ON t3.fk_orders=t2.id LEFT JOIN items t4 ON t3.fk_items=t4.id
                LEFT JOIN itemprices t5 ON (t3.fk_items=t5.fk_items AND  t3.fk_pricelists = t5.fk_pricelists) LEFT JOIN vat t6 ON t5.fk_vat=t6.id   
                WHERE t3.id IN ($OLinesCommaData)";

if($DebunOn=="1"){
    //DEBUG---------------------
    $myDebugData = "PROXEIRO    sql20 is:  ".  $conn->real_escape_string($sql20);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
}




$rs20 = $conn->query($sql20);
while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
    $row20[5] = array();
    array_push($MyOLinesPrinArr, $row20);
}
$rs20->free();


$MyOLinesPrinArrArrSize = sizeof($MyOLinesPrinArr);
for ($i=0; $i< $MyOLinesPrinArrArrSize; $i++){
    $OlineId = $MyOLinesPrinArr[$i][4];
    $parlineVatClass = $MyOLinesPrinArr[$i][3];
    
    
    $currOLId = $MyOLinesPrinArr[$i][4];
    $sql25 = "SELECT id,LEFT(`name`,18),qty,price,'$parlineVatClass' as vatId   FROM con_ol_remarks WHERE fk_orderlines='$currOLId'";
    $rs25 = $conn->query($sql25);
    while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
        array_push(($MyOLinesPrinArr[$i][5]), $row25);
    }
    $rs25->free();
    
    
}



$CurrTotal = 0;
for ($i=0; $i< $MyOLinesPrinArrArrSize; $i++){ 
    $parlineItemName = $MyOLinesPrinArr[$i][0];
    $parlineQty = $MyOLinesPrinArr[$i][1];
    $parlinePrice = $MyOLinesPrinArr[$i][2];
    $parlineVatval = $MyOLinesPrinArr[$i][3];
    
    $outText  .=  sprintf("%-18s",fixUTF8StringFor437Printer($parlineItemName)) ." ".  sprintf("%7.3f", $parlineQty)." ";
    $outText  .= sprintf("%6.2f", $parlinePrice) ."  ";
    $outText  .=  sprintf("%3.1f", $parlineVatval) ."%" ;
    $outText  .= "\n";
    
    $CurrTotal += floatval($parlinePrice);
    
    $MyREMlinesPrinArrArrSize = sizeof($MyOLinesPrinArr[$i][5]);
    for ($rmln=0; $rmln< $MyREMlinesPrinArrArrSize; $rmln++){
        $RemlnRemarkName = $MyOLinesPrinArr[$i][5][$rmln][1];
        $RemlnRemarkQty = $MyOLinesPrinArr[$i][5][$rmln][2];
        $RemlnRemarkPrice = $MyOLinesPrinArr[$i][5][$rmln][3];
        $RemlnRemarkVatClass = $MyOLinesPrinArr[$i][5][$rmln][4];
        $outText  .=  sprintf("%-18s",fixUTF8StringFor437Printer($RemlnRemarkName)) ." ".  sprintf("%7.3f", $RemlnRemarkQty)." ";
        $outText  .= sprintf("%6.2f", $RemlnRemarkPrice) ."  ";
        $outText  .=  sprintf("%3.1f", $RemlnRemarkVatClass) ."%" ;
        $outText  .= "\n";
        
        $CurrTotal += floatval($RemlnRemarkPrice);
    }
        
}


//Totals Part -------------------------------------------------------------------------

    $outText  .= '------------------------------------------'."\n";
    $outText  .= chr(27).chr(33).chr(16);
    $outText  .= fixUTF8StringFor437Printer("ΣΥΝΟΛΟ:").":               ".sprintf("%6.2f", $CurrTotal)."\n";
    $outText  .= chr(27).chr(33).chr(0);



$outText  .= '------------------------------------------'."\n";




// Analysi FPA Part -------------------------------------------------------------------------
if($ANALYSIFPA_ONLIANIKI=="1"){
    
    $anFpaArr= array();
    $sql30 = "SELECT val AS VatVal, '0' AS fteo, '0' AS PosoFpa, '0' AS Price,id FROM vat WHERE isactive=1 ORDER BY vatVal;";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($anFpaArr, $row30);
    }
    $rs30->free();

    
    $outText  .= "ΑΝΑΛΥΣΗ ΦΠΑ (ΦΠΑ%-ΦΤΕΟ-ΦΠΑ-ΣΥΝΟΛΟ)" ."\n";
    
    
    $anFpaArrArrSize = sizeof($anFpaArr);
    for ($f=0; $f< $anFpaArrArrSize; $f++){
        $currVatId = $anFpaArr[$f][4];
        
        $sql32 = " SELECT COUNT(t1.id), IFNULL(SUM(t1.price),'0') FROM orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id 
                    LEFT JOIN itemprices t3 ON (t3.fk_items=t2.id    AND  t1.fk_pricelists=t3.fk_pricelists)
                    WHERE t1.id IN($OLinesCommaData)  AND t3.fk_vat=$currVatId;"; 
        
         //DEBUG
         $inData = "PRINT PROXEIRO    sql32 $sql32 ";
         $myDebugData =  $conn->real_escape_string($inData);
         $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
         $conn->query($mydebugsql);
        
        
        
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $anFpaArr[$f][3] = round(floatval($row32[1]),2);
        }
        $rs32->free();
        
        $sql33 = " SELECT COUNT(t10.id), IFNULL(SUM(t10.price),'0') FROM con_ol_remarks t10 LEFT JOIN orderlines t1 ON t10.fk_orderlines=t1.id 
                    LEFT JOIN items t2 ON t1.fk_items=t2.id
                    LEFT JOIN itemprices t3 ON (t3.fk_items=t2.id    AND  t1.fk_pricelists=t3.fk_pricelists)
                    WHERE t1.id IN($OLinesCommaData)  AND t3.fk_vat=$currVatId;"; 
        
        /*
        //DEBUG
        $inData = "PRINT PROXEIRO    sql33 $sql33 ";
        $myDebugData =  $conn->real_escape_string($inData);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        */
        
        $rs33 = $conn->query($sql33);
        while ($row33 = $rs33->fetch_array(MYSQLI_NUM)) {
            $anFpaArr[$f][3] += round(floatval($row33[1]),2);
        }
        $rs33->free();
        
        
        $anFpaArr[$f][1] =  round( ($anFpaArr[$f][3] / ((100+ $anFpaArr[$f][0])/100)  ) , 2);
        //$anFpaArr[$f][1] =  round( ($anFpaArr[$f][3] * $anFpaArr[$f][0]/100) , 2);
        $anFpaArr[$f][2] =  $anFpaArr[$f][3] - $anFpaArr[$f][1];
        
        /*
        //DEBUG
        $inData = "PRINT PROXEIRO    anFpaArr0:    anFpaArr0     anFpaArr0    anFpaArr0 ";
        $myDebugData =  $conn->real_escape_string($inData);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        */
        if(floatval($anFpaArr[$f][3])>0){
        
        $outText  .= sprintf("%5.1f",  $anFpaArr[$f][0]) ."%" ;
        $outText  .= sprintf("%8.2f",  $anFpaArr[$f][1]) ."  ";
        $outText  .= sprintf("%8.2f",  $anFpaArr[$f][2]) ."  ";
        $outText  .= sprintf("%8.2f",  $anFpaArr[$f][3]) ."  ";
        $outText  .= "\n";
        }
        
        //round(153.751, 2);
        
    }
        
        
        
}

//round(520, 2);   floatval



//FOOTER Part -------------------------------------------------------------------------
$RECEIPT_FOOTER_TEXT = "";

if($LOGO_ONPRINTS=="1"){
        $sql100 = "SELECT id,LEFT(`value`,40) FROM generalparams WHERE `param`='RECEIPT_FOOTER_TEXT'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $RECEIPT_FOOTER_TEXT = $row100[1];     }
        $rs100->free();
        $outText  .= $RECEIPT_FOOTER_TEXT."\n";
        
        
        $outText  .= '------------------------------------------'."\n";
        $sql90 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'FOOTER_REMARK_&' order BY `param`";
        $rs90 = $conn->query($sql90);
        while ($row90 = $rs90->fetch_array(MYSQLI_NUM)) {
            $currFotter= $row90[1];
            if((strlen($currFotter))>2){
                //array_push($FooterArr, $row90);
                $outText  .= $currFotter."\n";
            }
        }
        $rs90->free();
}//end if if($LOGO_ONPRINTS=="1"){




$LINES_AFTERPARAST = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'LINES_AFTERPARAST'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $LINES_AFTERPARAST = $row100[1];     }
$rs100->free();

$LinesAfterParastInt = intval($LINES_AFTERPARAST);
for ($ln=0; $ln<= $LinesAfterParastInt; $ln++){
    $outText  .= "\n";
}

$outText  .= chr(27).chr(33).chr(0);

$newStr3 = fixUTF8StringFor437Printer($outText);
$newStr3.= "\n"."\n";
$newStr4 = $newStr3.chr(10).chr(10).chr(27).'i';


$address = "0.0.0.0";
$port = "9100";



$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'PROXEIRO_PRINTER_IP'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $address = $row100[1];     }
$rs100->free();

$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'PROXEIRO_PRINTER_ADDRESS'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $port = $row100[1];     }
$rs100->free();




if($DebunOn=="1"){
    //DEBUG---------------------
    $myDebugData = "PROXEIRO    address: $address  $port:$port";
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
}








sleep(1);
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




?>