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


$DebugON="0";








$OLinesArr = array();

$InFromTblId ="-1";
$InToTblId ="-1";
$OLinesCommaData = "-1";
$commandWaiterId = "0";
$commandUserId = "0";

$ordId = "NONE";
$InOrdId ="-1";
$inArr = array();
try {
    $InToTblId = $argv[1];
    $InFromTblId = $argv[2];
    $OLinesCommaData = $argv[3];
    $commandWaiterId = $argv[4];
} catch (Exception $e) {
    //DO NOTHING
}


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





$commandWaiterName = "NONE";
$sql104 = "SELECT id,`name` FROM waiters WHERE id=$commandWaiterId";
$rs104 = $conn->query($sql104);
while ($row104 = $rs104->fetch_array(MYSQLI_NUM)) {    $commandWaiterName = $row104[1];     }
$rs104->free();



$ITEMS_ONMOVTBL = "1";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='ITEMS_ONMOVTBL';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ITEMS_ONMOVTBL = $row100[1];     }
$rs100->free();




$PROXEIRO_PRINTER_IP = "0.0.0.0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PROXEIRO_PRINTER_IP';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PROXEIRO_PRINTER_IP = $row100[1];     }
$rs100->free();



$MOVETABLE_PRINTERID = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='MOVETABLE_PRINTERID';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $MOVETABLE_PRINTERID = $row100[1];     }
$rs100->free();


if($MOVETABLE_PRINTERID!="0"){
    $MOVETABLE_PRINTERID = "(0,".$MOVETABLE_PRINTERID.")";
}


$ToTableName = "NONE";
$sql100 = "SELECT id,`name` FROM `tables` WHERE id='$InToTblId'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ToTableName = $row100[1];     }
$rs100->free();


$FROMTableName = "NONE";
$sql100 = "SELECT id,`name` FROM `tables` WHERE id='$InFromTblId'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $FROMTableName = $row100[1];     }
$rs100->free();

$ordersIdArr=array();
$sql04 = "SELECT DISTINCT(t2.id),'' FROM orderlines t1 LEFT JOIN orders t2 ON t1.fk_orders = t2.id WHERE t1.id  IN($OLinesCommaData)";


/*
//-----DEBUG
$myDebugData = 'sql04 is  '.$conn->real_escape_string($sql04);
$mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
$conn->query($mydebugsql);
*/

$rs04 = $conn->query($sql04);
while ($row04 = $rs04->fetch_array(MYSQLI_NUM)) {
    array_push($ordersIdArr, $row04[0]);
}
$rs04->free();

$ordersIdArrCOMMAdataArr = implode(',', $ordersIdArr);


/*
    //$currDttm = getCurrentMysqlDateTime();
    $DebugTxt = $conn->real_escape_string("PRMOVETBL commandWaiterId:$commandWaiterId    MOVETABLE_PRINTERID: $MOVETABLE_PRINTERID");
    $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    error_log($DebugTxt,0);
*/

















$curPostId = "-1";
$currOrderTime = "00:00:00";
$currOrderTblName = "...";
$isDelivery = "0";
$currCustId = "1";
$sql05 = "SELECT  t1.id,t3.fk_posts,TIME(t1.dttm),t2.`name`,t4.isdelivery, t2.fk_customers 
        FROM  ((orders t1 LEFT JOIN `accounts` t2 ON t1.fk_accounts=t2.id) LEFT JOIN  `tables` t3 ON t2.fk_tables=t3.id)   LEFT JOIN posts t4 ON t3.fk_posts=t4.id 
         WHERE t1.id IN ($ordersIdArrCOMMAdataArr)";

/*
//-------DEBUG
$myDebugData = 'sql05 is  '.$conn->real_escape_string($sql05);
$mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
$conn->query($mydebugsql);
*/

$rs05 = $conn->query($sql05);
while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
    $curPostId = $row05[1];
    $currOrderTime  = $row05[2];
    $currOrderTblName = $row05[3];
    $isDelivery = $row05[4];
    $currCustId = $row05[5];
}
$rs05->free();

$currOrderWaiter="...";
$sql06 = "SELECT t1.id,t2.id AS wId, t2.`name` AS wName FROM orders t1 LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id WHERE t1.id='$InOrdId'";
$rs06 = $conn->query($sql06);
while ($row06 = $rs06->fetch_array(MYSQLI_NUM)) {
    $currOrderWaiter = $row06[2];
}
$rs06->free();

$currCustName ="PELATIS";
$currCustPlace = "INSIDE";
if($isDelivery =="1"){
    $sql07 = "SELECT id,`name` , address FROM customers WHERE id='$currCustId'";
    $rs07 = $conn->query($sql07);
    while ($row07 = $rs07->fetch_array(MYSQLI_NUM)) {
        $currCustName = $row07[1];
        $currCustPlace = $row07[2];
    }
    $rs07->free();
}


//****************************************************************************************************************
$myPrintsArr = array();
$sql10 = "SELECT id,`name`,ip,port FROM printers WHERE isactive=1 AND ip!='0.0.0.0' AND fk_printertypes!='5'";
if($MOVETABLE_PRINTERID!="0"){
    $sql10 = "SELECT id,`name`,ip,port FROM printers WHERE isactive=1 AND ip!='0.0.0.0' AND id IN $MOVETABLE_PRINTERID  AND fk_printertypes!='5'";
}

/*
    $DebugTxt = $conn->real_escape_string("PRMOVETBL sql10: $sql10");
    $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    error_log($DebugTxt,0);
*/
$rs10 = $conn->query($sql10);
while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
    $row10[4]="0";
    $row10[5]=array();
    $row10[6]=$currOrderTime;
    array_push($myPrintsArr, $row10);
}
$rs10->free();



/*
if($PROXEIRO_PRINTER_IP!="0.0.0.0"){
    $prprinterData = array();
    $prprinterData[0] = "-1";
    $prprinterData[1] = "CHECK";
    $prprinterData[2] = $PROXEIRO_PRINTER_IP;
    $prprinterData[3] = "9100"; 
    $prprinterData[4]="1";
    $prprinterData[5]=array();
    $prprinterData[6]=$currOrderTime;
    array_push($myPrintsArr, $prprinterData); 
}
*/




$srvOrderArr=array();
$sql12 = "SELECT id,`name` FROM serveorder ORDER BY reppr;";
$rs12 = $conn->query($sql12);
while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
    $row12[3]=array();
    array_push($srvOrderArr, $row12);
}
$rs12->free();

//  array_push($myPrintsArr[5], $row12);


$myPrintsArrSize =  sizeof($myPrintsArr);

//error_log("PRMOVETBL  myPrintsArrSize:$myPrintsArrSize ",0);



for ($pr=0; $pr< $myPrintsArrSize; $pr++){
    $myPrintsArr[$pr][5] = $srvOrderArr;
    $SrvOrderSize =  sizeof($myPrintsArr[$pr][5]);
    for ($srvord=0; $srvord< $SrvOrderSize; $srvord++){
        $currPrinterId = $myPrintsArr[$pr][0];
        $currSrvOrder = $myPrintsArr[$pr][5][$srvord][0];
        $sql14 = "SELECT t1.id, t2.id AS itemId, t2.`name` AS itemName, t1.qty
                FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id) LEFT JOIN `con_kitchenprinters` t3 ON t3.fk_items=t2.id
                WHERE t1.fk_orders IN ($ordersIdArrCOMMAdataArr)  AND  t2.fk_serveorder='$currSrvOrder' AND t3.fk_printers='$currPrinterId' AND t3.fk_posts='$curPostId' 
                AND t1.id IN($OLinesCommaData) 
                ORDER BY t2.reppr,t2.`name`  ";
        /*
         //--------DEBUG  -------------
         $myDebugData = 'sql14   '.$conn->real_escape_string($sql14);
         $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
         $conn->query($mydebugsql);
        */
         $rs14 = $conn->query($sql14);
        while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
            $row14[4]=array();
            array_push($myPrintsArr[$pr][5][$srvord][3], $row14);
            $myPrintsArr[$pr][4] = "1";  //flag that there is something to print
        }
        $rs14->free();
        
        $currOLSize = sizeof($myPrintsArr[$pr][5][$srvord][3]);
        for ($ol=0; $ol< $currOLSize; $ol++){
            $currOLId=$myPrintsArr[$pr][5][$srvord][3][$ol][0];
            $sql16 = "SELECT id,`name`,price FROM con_ol_remarks WHERE fk_orderlines='$currOLId'";
            $rs16 = $conn->query($sql16);
            while ($row16 = $rs16->fetch_array(MYSQLI_NUM)) {
                array_push($myPrintsArr[$pr][5][$srvord][3][$ol][4], $row16);
                
            }
            $rs16->free();
            
        }//end for ol
        
        
    }//end for srvord
    
    
    if($MOVETABLE_PRINTERID!="0"){
        $myPrintsArr[$pr][4] = "1";  //flag that there is something to print
    }
}//end for pr

/*
 //DEBUG---------------------
 $myDebugData = "myPrintsArr size is: ".sizeof($myPrintsArr);
 $myDebugData .= "    and array is:  ".json_encode( $myPrintsArr, JSON_UNESCAPED_UNICODE );
 $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
 $conn->query($mydebugsql);
 */



$myTxtToPrintArr = array();

for ($pr=0; $pr< $myPrintsArrSize; $pr++){
    if($myPrintsArr[$pr][4]=="1"){
        $curTxtPrRecord = array();
        $curTxtPrRecord[0] = $myPrintsArr[$pr][0];
        $curTxtPrRecord[1] = $myPrintsArr[$pr][2];
        $curTxtPrRecord[2] = $myPrintsArr[$pr][3];
        $curTxtPrRecord[3] = $pr;   //IDX
        $curTxtPrRecord[4] = "";
        array_push($myTxtToPrintArr, $curTxtPrRecord);
    }
}





$KITCHENPRINTS_NOTIME = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='KITCHENPRINTS_NOTIME';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $KITCHENPRINTS_NOTIME = $row100[1];     }
$rs100->free();

$REMARKS_DOUBLEHEIGTH = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='REMARKS_DOUBLEHEIGTH';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $REMARKS_DOUBLEHEIGTH = $row100[1];     }
$rs100->free();

$KITCHENPR_DOUBLEWIDTH = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='KITCHENPR_DOUBLEWIDTH';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $REMARKS_DOUBLEHEIGTH = $row100[1];     }
$rs100->free();





$myTxtToPrintArrArrSize =  sizeof($myTxtToPrintArr);
/*
 //DEBUG---------------------
 $myDebugData = "myTxtToPrintArrArrSize size is: ".$myTxtToPrintArrArrSize;
 $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
 $conn->query($mydebugsql);
 */

for ($prtxt=0; $prtxt< $myTxtToPrintArrArrSize; $prtxt++){
    $myPrintsArrIDX = $myTxtToPrintArr[$prtxt][3];
    $outText  ="\n"."\n"."\n"."\n";
    $outText  .= "-----------------------------------------"."\n";
    $outText  .= chr(27).chr(33).chr(16);
    $outText  .= "    ΜΕΤΑΦΟΡΑ ΤΡΑΠΕΖΙΟΥ  - MOVE TABLE!    "."\n";
    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= "-----------------------------------------"."\n";
    if($KITCHENPRINTS_NOTIME=="0"){
        $outText  .= ' ΗΜΝΙΑ-ΩΡΑ:'.sprintf("%-14s",fixUTF8StringFor437Printer($currOrderTime)). "\n";
    }
    $outText  .= chr(27).chr(33).chr(16);
    $outText  .= fixUTF8StringFor437Printer("Από Τρ.: "). sprintf("%-31s",fixUTF8StringFor437Printer($FROMTableName))."\n";
    $outText  .= fixUTF8StringFor437Printer("Σε  Τρ.: "). sprintf("%-31s",fixUTF8StringFor437Printer($ToTableName))."\n";
    $outText  .= fixUTF8StringFor437Printer("command: "). sprintf("%-31s",fixUTF8StringFor437Printer($commandWaiterName))."\n";

    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= '------------------------------------------'."\n";
   // $outText  .= '     ΠΟΣΟΤ          ΕΙΔΟΣ                 '."\n";
   // $outText  .= '------------------------------------------'."\n";
    
    
    $currSrvOrderSize = sizeof($myPrintsArr[$myPrintsArrIDX][5]);
    
    if($ITEMS_ONMOVTBL=="1"){
        for ($so=0; $so< $currSrvOrderSize; $so++){
            $ItemlinesToPrintSize = sizeof($myPrintsArr[$myPrintsArrIDX][5][$so][3]);
            if($ItemlinesToPrintSize>0){
                $currSrvOrderName =  $myPrintsArr[$myPrintsArrIDX][5][$so][1];
                $outText  .= "  "."\n";
                $outText  .= $currSrvOrderName."\n";
                $outText  .= '-------------------------'."\n";
            }
            for ($ol=0; $ol< $ItemlinesToPrintSize; $ol++){
                $currItemQty = $myPrintsArr[$myPrintsArrIDX][5][$so][3][$ol][3];
                $currItemName = $myPrintsArr[$myPrintsArrIDX][5][$so][3][$ol][2];
                //$currItemPrice = $myPrintsArr[$myPrintsArrIDX][5][$so][3][$ol][4];
                
                $outText  .= chr(27).chr(33).chr(0);
                
                if(is_decimal($currItemQty)){
                    $outText  .=  sprintf("%7.3f", $currItemQty)."  ".sprintf("%-28s",fixUTF8StringFor437Printer($currItemName))   ."\n";
                }else { $outText  .=  sprintf("%7.0f", $currItemQty)."  ".sprintf("%-28s",fixUTF8StringFor437Printer($currItemName))   ."\n";  }
                
                
                $outText  .= chr(27).chr(33).chr(0);
                                
                $currRemarkLinesSize =  sizeof($myPrintsArr[$myPrintsArrIDX][5][$so][3][$ol][4]);
                for ($remln=0; $remln< $currRemarkLinesSize; $remln++){
                    $currRemLnName = $myPrintsArr[$myPrintsArrIDX][5][$so][3][$ol][4][$remln][1];
                    if($REMARKS_DOUBLEHEIGTH=="1"){
                        $outText  .= chr(27).chr(33).chr(16);
                    }elseif($KITCHENPR_DOUBLEWIDTH){  $outText  .= chr(27).chr(33).chr(48);  }
                    $outText  .= '   >'. sprintf("%-40s",$currRemLnName)   ."\n";
                    $outText  .= chr(27).chr(33).chr(0);
                }//end for $remln
                
                
            } //end for ol
            
        }//end for $so
    
    }//end IF
    
    $outText  .= '------------------------------------------'."\n";

    
    
    $myTxtToPrintArr[$prtxt][4] = $outText;
    //$myTxtToPrintArr[$prtxt][4] = strlen($outText);
}//end for $prtxt
$myPrintsArr = array();

$conn->close();





$myTxtToPrintArrArrSize =  sizeof($myTxtToPrintArr);
for ($prtxt=0; $prtxt< $myTxtToPrintArrArrSize; $prtxt++){
    
    $newStr3 = fixUTF8StringFor437Printer($myTxtToPrintArr[$prtxt][4]);
    $newStr3.= "\n"."\n";
    $newStr4 = $newStr3.chr(10).chr(10).chr(27).'i';
    $newStr4  .= chr(27).chr(66).chr(1).chr(2);    //beep!!!!
    
    $address = $myTxtToPrintArr[$prtxt][1];
    $port =  $myTxtToPrintArr[$prtxt][2];
    usleep(5000);
    //sleep(1);
    error_log("PRINTMOVE  loop:$prtxt address:$address  port:$port ",0);
    
    if($address!="" && $address!="0.0.0.0"){
        try {
            $sock = socket_create(AF_INET, SOCK_STREAM, 0);
            socket_connect($sock , $address , $port);
            $message = $newStr4;
            socket_send ( $sock , $message , strlen($message) , 0);
            socket_close($sock);
            //sleep(1);
            usleep(5000);
        } catch (Exception $e) {
            //$debugTxt .= "SOCKET PROBLEM_>   ".$e->getMessage() . "\n";
            // $myDebugData =  mysql_real_escape_string("ERROR SOCKET ->>>>"  .$e->getMessage()  );
            // $sql99="INSERT INTO temp (`data`) VALUES ('PRINT TEXT  --->>>>    $myDebugData');";
            // mysql_query($sql99, $userdb);
            
        }
        
        
    }
}













?>