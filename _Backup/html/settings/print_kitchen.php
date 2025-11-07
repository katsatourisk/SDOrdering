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


$ordId = "NONE";
$InOrdId ="-1";
$inArr = array();
try {
    //var_dump($argv);
    $ordId = $argv[1];
} catch (Exception $e) {
    //DO NOTHING
}

if($ordId!='' && $ordId!="NONE" && $ordId>0){
    $InOrdId = $ordId;
}




$DB_ARRAY = getGlobalDbSettings();
$DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
$conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
if ($conn->connect_error) {
    trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
}
$sql1 = "SET NAMES 'utf8'";
$conn->query($sql1);


/*
 myPrintArr=aray();
 myPrintArr[n][0] printer id
 myPrintArr[n][1] printer name
 myPrintArr[n][2] printer ip
 myPrintArr[n][3] printer port
 myPrintArr[n][4] = 0    //NO PRINTOUT TEXT
 myPrintArr[n][5]  --array  serveorder
 myPrintArr[n][6]   order Time
 
 
 myPrintArr[n][5][so][0]  serveorderId
 myPrintArr[n][5][so][1]  serveorderName
 
 
 myPrintArr[n][5][so][3]  ARRAY ORDERLINES
 myPrintArr[n][5][so][3][ol][0]  olId
 myPrintArr[n][5][so][3][ol][1]  itemid
 myPrintArr[n][5][so][3][ol][2]  olName
 myPrintArr[n][5][so][3][ol][3]  olQty
 myPrintArr[n][5][so][3][ol][4]  olPrice
 
 myPrintArr[n][5][so][3][ol][4]  ARRAY ORDELNREMARKS
 myPrintArr[n][5][so][3][ol][4][remln][0]  remln id
 myPrintArr[n][5][so][3][ol][4][remln][1]  remln Name
 myPrintArr[n][5][so][3][ol][4][remln][2]  remln Price
 
 */


$curPostId = "-1";
$currOrderTime = "00:00:00";
$currOrderTblName = "...";
$isDelivery = "0";
$currCustId = "1";
$sql05 = "SELECT  t1.id,t3.fk_posts,TIME(t1.dttm),t2.`name`,t4.isdelivery, t2.fk_customers FROM  ((orders t1 LEFT JOIN `accounts` t2 ON t1.fk_accounts=t2.id) LEFT JOIN  `tables` t3 ON t2.fk_tables=t3.id)
                LEFT JOIN posts t4 ON t3.fk_posts=t4.id  WHERE t1.id='$InOrdId'  ;";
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
    $sql07 = "SELECT t1.id,t1.`name` , t2.address FROM customers t1 LEFT JOIN custdetails t2 ON t2.fk_customers=t1.id WHERE t1.id='$currCustId'";
    $rs07 = $conn->query($sql07);
    while ($row07 = $rs07->fetch_array(MYSQLI_NUM)) {
        $currCustName = $row07[1];
        $currCustPlace = $row07[2];
    }
    $rs07->free();
}


//**********************
$myPrintsArr = array();
$sql10 = "SELECT id,`name`,ip,port FROM printers WHERE isactive=1 AND ip!='0.0.0.0'";
$rs10 = $conn->query($sql10);
while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
    $row10[4]="0";
    $row10[5]=array();
    $row10[6]=$currOrderTime;
    array_push($myPrintsArr, $row10);
}
$rs10->free();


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
for ($pr=0; $pr< $myPrintsArrSize; $pr++){
    $myPrintsArr[$pr][5] = $srvOrderArr;
    $SrvOrderSize =  sizeof($myPrintsArr[$pr][5]);
    for ($srvord=0; $srvord< $SrvOrderSize; $srvord++){
        $currPrinterId = $myPrintsArr[$pr][0];
        $currSrvOrder = $myPrintsArr[$pr][5][$srvord][0];
        $sql14 = "SELECT t1.id, t2.id AS itemId, t2.`name` AS itemName, t1.qty
                FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id) LEFT JOIN `con_kitchenprinters` t3 ON t3.fk_items=t2.id
                WHERE t1.fk_orders = '$InOrdId'  AND  t2.fk_serveorder='$currSrvOrder' AND t3.fk_printers='$currPrinterId' AND t3.fk_posts='$curPostId'
                ORDER BY t2.reppr,t2.`name`  ";
        
        /*
         $myDebugData = $conn->real_escape_string($sql14);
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


$LINES_AFTERITEMLINE = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='LINES_AFTERITEMLINE';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $LINES_AFTERITEMLINE = $row100[1];     }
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
    $outText  .= "       ΝΕΑ ΠΑΡΑΓΓΕΛΙΑ  - NEW ORDER!       "."\n";
    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= "-----------------------------------------"."\n";
    if($KITCHENPRINTS_NOTIME=="0"){
        $outText  .= 'A/A:'.sprintf("%-6s",fixUTF8StringFor437Printer($InOrdId)).' ΗΜΝΙΑ-ΩΡΑ:'.sprintf("%-14s",fixUTF8StringFor437Printer($currOrderTime)). "\n";
    }
    $outText  .= chr(27).chr(33).chr(16);
    $outText  .= fixUTF8StringFor437Printer("Τραπεζι: "). sprintf("%-31s",fixUTF8StringFor437Printer($currOrderTblName))."\n";
    $outText  .= 'Σερβ:'.sprintf("%-10s",fixUTF8StringFor437Printer($currOrderWaiter)). "\n";
    $outText  .= chr(27).chr(33).chr(0);
    if($isDelivery =="1"){
        $outText  .= "Πελάτης: ". sprintf("%-31s",fixUTF8StringFor437Printer($currCustName))."\n";
        $outText  .= "Παράδοση: ".fixUTF8StringFor437Printer($currCustPlace)."\n";
    }
    $outText  .= '------------------------------------------'."\n";
    $outText  .= '     ΠΟΣΟΤ          ΕΙΔΟΣ                 '."\n";
    $outText  .= '------------------------------------------'."\n";
    
    
    $currSrvOrderSize = sizeof($myPrintsArr[$myPrintsArrIDX][5]);
    
    
    for ($so=0; $so< $currSrvOrderSize; $so++){
        $ItemlinesToPrintSize = sizeof($myPrintsArr[$myPrintsArrIDX][5][$so][3]);
        if($ItemlinesToPrintSize>0){
            $currSrvOrderName =  $myPrintsArr[$myPrintsArrIDX][5][$so][1];
            //$outText  .= fixUTF8StringFor437Printer($currSrvOrderName)."\n";
            $outText  .= "  "."\n";
            $outText  .= $currSrvOrderName."\n";
            $outText  .= '-------------------------'."\n";
        }
        for ($ol=0; $ol< $ItemlinesToPrintSize; $ol++){
            $currItemQty = $myPrintsArr[$myPrintsArrIDX][5][$so][3][$ol][3];
            $currItemName = $myPrintsArr[$myPrintsArrIDX][5][$so][3][$ol][2];
            //$currItemPrice = $myPrintsArr[$myPrintsArrIDX][5][$so][3][$ol][4];
            
            
            if($KITCHENPR_DOUBLEWIDTH=="0"){
                $outText  .= chr(27).chr(33).chr(16);
            }else{
                $outText  .= chr(27).chr(33).chr(48);
            }
            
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
            
            
            for ($zln=0; $zln< $LINES_AFTERITEMLINE; $zln++){
                $outText  .="   "."\n";
            }
            
            
        } //end for ol
        
       
        
        //$LINES_AFTERITEMLINE
        //*/*/*/*/*/*/*/
        
        
        
    }//end for $so
    $outText  .= '------------------------------------------'."\n";
    $outText  .= '       ΤΕΛΟΣ ΠΑΡΑΓΓΕΛΙΑΣ - ΕΥΧΑΡΙΣΤΩ!     '."\n";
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
    sleep(1);
    if($address!="" && $address!="0.0.0.0"){
        try {
            $sock = socket_create(AF_INET, SOCK_STREAM, 0);
            socket_connect($sock , $address , $port);
            $message = $newStr4;
            socket_send ( $sock , $message , strlen($message) , 0);
            socket_close($sock);
        } catch (Exception $e) {
            //$debugTxt .= "SOCKET PROBLEM_>   ".$e->getMessage() . "\n";
            // $myDebugData =  mysql_real_escape_string("ERROR SOCKET ->>>>"  .$e->getMessage()  );
            // $sql99="INSERT INTO temp (`data`) VALUES ('PRINT TEXT  --->>>>    $myDebugData');";
            // mysql_query($sql99, $userdb);
            
        }
        
        
    }
}













?>