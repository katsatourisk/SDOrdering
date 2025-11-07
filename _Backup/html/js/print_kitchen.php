<?php


$ok=0;
$lifetime=18000;

$currentusrid = '1';
$currCustomerId = '1';

session_start();
setcookie(session_name(),session_id(),time()+$lifetime);
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
   // $currCustomerId = $_SESSION['cust_id'];
    $ok=1;
}

require ("RSfunctions.php");


$DebugON="1";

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



if($DebugON=="1"){
    $DebugTxt = "print_kitchen InOrdId:$InOrdId";
    $DebugTxt = $conn->real_escape_string($DebugTxt);
    $DebugSql = "INSERT INTO temp (`data`) VALUES ('$DebugTxt')"; 
    $conn->query($DebugSql);
}


$newPrintJobId="0";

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

//$serverIP = $_SERVER["SERVER_ADDR"];

$PRLISTID = "1";
$PRLIST_TOKITCHEN = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PRLIST_TOKITCHEN';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRLIST_TOKITCHEN = $row100[1];     }
$rs100->free();


$KITCHENPRINT_ITEMCATS = "0";
$PRLIST_TOKITCHEN = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='KITCHENPRINT_ITEMCATS';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $KITCHENPRINT_ITEMCATS = $row100[1];     }
$rs100->free();



$PRINT_ACCNOTETOKITCHEN = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PRINT_ACCNOTETOKITCHEN'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_ACCNOTETOKITCHEN = $row100[1];     }
$rs100->free();





$NOTE_EXTRAORDERS = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='NOTE_EXTRAORDERS';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $NOTE_EXTRAORDERS = $row100[1];     }
$rs100->free();

$IS_EXTRAORDER="0";

if($NOTE_EXTRAORDERS == "1"){
    $numOfOrdersInAccount=0;
    $sql05 = "SELECT count(id),min(id),max(id) FROM orders WHERE fk_accounts=(SELECT fk_accounts FROM orders WHERE id='$InOrdId' LIMIT 1)";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {    $numOfOrdersInAccount = $row05[0];     }
    $rs05->free();

    if($numOfOrdersInAccount>1){$IS_EXTRAORDER="1";}
}




$curPostId = "-1";
$currOrderTime = "00:00:00";
$currOrderTblName = "...";
$isDelivery = "0";
$currCustId = "1";
$currAccountNote = "";

$sql05 = "SELECT  t1.id, t3.fk_posts, TIME(t1.dttm), t2.`name`, t4.isdelivery, t2.fk_customers , t2.remarks  
           FROM  ((orders t1 LEFT JOIN `accounts` t2 ON t1.fk_accounts=t2.id) LEFT JOIN  `tables` t3 ON t2.fk_tables=t3.id)
                LEFT JOIN posts t4 ON t3.fk_posts=t4.id  WHERE t1.id='$InOrdId'  ;";
$rs05 = $conn->query($sql05);
while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
    $curPostId = $row05[1];
    $currOrderTime  = $row05[2];
    $currOrderTblName = $row05[3];
    $isDelivery = $row05[4];
    $currCustId = $row05[5];
    $currAccountNote = $row05[6];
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
    $sql07 = "SELECT t1.id,t1.`name` , t1.address FROM customers t1   WHERE t1.id='$currCustId'";
    $rs07 = $conn->query($sql07);
    while ($row07 = $rs07->fetch_array(MYSQLI_NUM)) {
        $currCustName = $row07[1];
        $currCustPlace = $row07[2];
    }
    $rs07->free();
}






//***************************************  OK GO FOR NORMAL PRINTER IP - UTF8  ****************************************************
$myPrintersArr = array();
$sql10 = "SELECT id,`name`,ip,port FROM printers WHERE isactive=1 AND ip!='0.0.0.0' AND is_parast=0 AND fk_printertypes=1";
$rs10 = $conn->query($sql10);
while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
    $row10[4]="0";
    $row10[5]=array();
    $row10[6]=$currOrderTime;
    array_push($myPrintersArr, $row10);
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

//  array_push($myPrintersArr[5], $row12);


$myPrintersArrSize =  sizeof($myPrintersArr);
for ($pr=0; $pr< $myPrintersArrSize; $pr++){
    $myPrintersArr[$pr][5] = $srvOrderArr;
    $SrvOrderSize =  sizeof($myPrintersArr[$pr][5]);
    for ($srvord=0; $srvord< $SrvOrderSize; $srvord++){
        $currPrinterId = $myPrintersArr[$pr][0];
        $currSrvOrder = $myPrintersArr[$pr][5][$srvord][0];

        //$KITCHENPRINT_ITEMCATS
        
        $currPrItemIds = array();
        
        $sql14 = "SELECT t1.id, t2.id AS itemId, t2.`name` AS itemName, t1.qty, t1.fk_pricelists
                FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id) LEFT JOIN `con_kitchenprinters` t3 ON t3.fk_items=t2.id  LEFT JOIN itemcats t4 ON t2.fk_itemcats=t4.id 
                WHERE t1.fk_orders = '$InOrdId'  AND  t1.fk_serveorder='$currSrvOrder' AND t3.fk_printers='$currPrinterId' AND t3.fk_posts='$curPostId'
                ORDER BY t4.reppr,t4.`name`,t2.reppr,t2.`name`  ";
        
        if($KITCHENPRINT_ITEMCATS=="1"){
            $sql14 = "SELECT t1.id, t2.id AS itemId, CONCAT(  LEFT(t4.`name`,4), '> ', LEFT(t2.`name`,24))  AS itemName, t1.qty, t1.fk_pricelists
                FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id) LEFT JOIN `con_kitchenprinters` t3 ON t3.fk_items=t2.id  LEFT JOIN itemcats t4 ON t2.fk_itemcats=t4.id
                WHERE t1.fk_orders = '$InOrdId'  AND  t1.fk_serveorder='$currSrvOrder' AND t3.fk_printers='$currPrinterId' AND t3.fk_posts='$curPostId'
                ORDER BY t4.reppr,t4.`name`,t2.reppr,t2.`name`  ";   
        }
        
        //$DebugText = "print_kitchen.php at  $serverIP sql14: $sql14 ";
       // send_debug_syslogFromNonSession($DebugText,7);
        
        $rs14 = $conn->query($sql14);
        while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
            $PRLISTID = $row14[4];
            $row14[4]=array();
            array_push($myPrintersArr[$pr][5][$srvord][3], $row14);
            $myPrintersArr[$pr][4] = "1";  //flag that there is something to print
            
            array_push($currPrItemIds, $row14[1]);
        }
        $rs14->free();
        
        
        
        //*********extra kithen prints   ***************************
        $currPrItemIdsSize = sizeof($currPrItemIds);
        if($currPrItemIdsSize>0){
            $FoundItemIdsSTR = "(".implode(',', $currPrItemIds).")";
            
            $sql16 = "SELECT t1.id, t2.id AS itemId, t2.`name` AS itemName, t1.qty, t1.fk_pricelists
                    FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id) LEFT JOIN `con_kitchenprinters2` t3 ON t3.fk_items=t2.id  LEFT JOIN itemcats t4 ON t2.fk_itemcats=t4.id
                    WHERE t1.fk_orders = '$InOrdId'  AND  t1.fk_serveorder='$currSrvOrder' AND t3.fk_printers='$currPrinterId' AND t3.fk_posts='$curPostId' 
                       AND t2.id NOT IN $FoundItemIdsSTR  
                    ORDER BY t4.reppr,t4.`name`,t2.reppr,t2.`name`  ";
            
            if($KITCHENPRINT_ITEMCATS=="1"){
                $sql16 = "SELECT t1.id, t2.id AS itemId, CONCAT(  LEFT(t4.`name`,4), '> ', LEFT(t2.`name`,24))  AS itemName, t1.qty, t1.fk_pricelists
                    FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id) LEFT JOIN `con_kitchenprinters2` t3 ON t3.fk_items=t2.id  LEFT JOIN itemcats t4 ON t2.fk_itemcats=t4.id  
                    WHERE t1.fk_orders = '$InOrdId'  AND  t1.fk_serveorder='$currSrvOrder' AND t3.fk_printers='$currPrinterId' AND t3.fk_posts='$curPostId'  
                       AND t2.id NOT IN $FoundItemIdsSTR  
                    ORDER BY t4.reppr,t4.`name`,t2.reppr,t2.`name`  ";
            } 
            
            //$DebugText = "print_kitchen.php at  $serverIP sql16: $sql16 ";
            // send_debug_syslogFromNonSession($DebugText,7);
            
            
            $rs16 = $conn->query($sql16);
            while ($row16 = $rs16->fetch_array(MYSQLI_NUM)) {
                $row16[4]=array();
                array_push($myPrintersArr[$pr][5][$srvord][3], $row16);
            }
            $rs16->free();
        }
        //*********extra kithen prints  end ***************************
        
        
        


        
        
        //************************
        $currOLSize = sizeof($myPrintersArr[$pr][5][$srvord][3]);
        for ($ol=0; $ol< $currOLSize; $ol++){
            $currOLId=$myPrintersArr[$pr][5][$srvord][3][$ol][0];
            $sql16 = "SELECT id,`name`,price FROM con_ol_remarks WHERE fk_orderlines='$currOLId'";
            $rs16 = $conn->query($sql16);
            while ($row16 = $rs16->fetch_array(MYSQLI_NUM)) {
                array_push($myPrintersArr[$pr][5][$srvord][3][$ol][4], $row16);
                
            }
            $rs16->free();
            
        }//end for ol
        //************************
        
        
    }//end for srvord
}//end for pr



$PRLISTNAME = "";
$sql100 = "SELECT id,`name` FROM pricelists WHERE `id`='$PRLISTID';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRLISTNAME = $row100[1];     }
$rs100->free();




$myTxtToPrintArr = array();

for ($pr=0; $pr< $myPrintersArrSize; $pr++){
    if($myPrintersArr[$pr][4]=="1"){
        $curTxtPrRecord = array();
        $curTxtPrRecord[0] = $myPrintersArr[$pr][0];
        $curTxtPrRecord[1] = $myPrintersArr[$pr][2];
        $curTxtPrRecord[2] = $myPrintersArr[$pr][3];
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


for ($prtxt=0; $prtxt< $myTxtToPrintArrArrSize; $prtxt++){
    $myPrintersArrIDX = $myTxtToPrintArr[$prtxt][3];
    $outText  ="\n"."\n"."\n"."\n";
    $outText  .= "-----------------------------------------"."\n";
    $outText  .= chr(27).chr(33).chr(16);
    if($IS_EXTRAORDER=="0"){
         $outText  .= "       ΝΕΑ ΠΑΡΑΓΓΕΛΙΑ  - NEW ORDER!       "."\n";
    }else{  $outText  .= "       ΝΕΑ ΠΑΡΑΓΓΕΛΙΑ  - EXTRA ORDER!       "."\n"; }
    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= "-----------------------------------------"."\n";
    if($KITCHENPRINTS_NOTIME=="0"){
        $outText  .= 'A/A:'.sprintf("%-6s",fixUTF8StringFor437Printer($InOrdId)).' ΗΜΝΙΑ-ΩΡΑ:'.sprintf("%-14s",fixUTF8StringFor437Printer($currOrderTime)). "\n";
    }
    $outText  .= chr(27).chr(33).chr(16);
    $outText  .= fixUTF8StringFor437Printer("Τραπεζι: "). sprintf("%-31s",fixUTF8StringFor437Printer($currOrderTblName))."\n";
    $outText  .= 'Σερβ:'.sprintf("%-10s",fixUTF8StringFor437Printer($currOrderWaiter)). "\n";
    
    if($PRLIST_TOKITCHEN=="1"){
        $outText  .= 'NOTE:'.sprintf("%-31s",fixUTF8StringFor437Printer($PRLISTNAME)). "\n";    
    }
    
    
    
    $outText  .= chr(27).chr(33).chr(0);
    if($isDelivery =="1"){
        $outText  .= "Πελάτης: ". sprintf("%-31s",fixUTF8StringFor437Printer($currCustName))."\n";
        $outText  .= "Παράδοση: ".fixUTF8StringFor437Printer($currCustPlace)."\n";
    }
    
    if($PRINT_ACCNOTETOKITCHEN=="1"){
        $outText  .= "Remark: ". sprintf("%-31s",fixUTF8StringFor437Printer($currAccountNote))."\n";   
    }
    
    
    $outText  .= '------------------------------------------'."\n";
    $outText  .= '     ΠΟΣΟΤ          ΕΙΔΟΣ                 '."\n";
    $outText  .= '------------------------------------------'."\n";
    
    
    $currSrvOrderSize = sizeof($myPrintersArr[$myPrintersArrIDX][5]);
    
    
    for ($so=0; $so< $currSrvOrderSize; $so++){
        $ItemlinesToPrintSize = sizeof($myPrintersArr[$myPrintersArrIDX][5][$so][3]);
        if($ItemlinesToPrintSize>0){
            $currSrvOrderName =  $myPrintersArr[$myPrintersArrIDX][5][$so][1];
            //$outText  .= fixUTF8StringFor437Printer($currSrvOrderName)."\n";
            $outText  .= "  "."\n";
            $outText  .= $currSrvOrderName."\n";
            $outText  .= '-------------------------'."\n";
        }
        for ($ol=0; $ol< $ItemlinesToPrintSize; $ol++){
            $currItemQty = $myPrintersArr[$myPrintersArrIDX][5][$so][3][$ol][3];
            $currItemName = $myPrintersArr[$myPrintersArrIDX][5][$so][3][$ol][2];
            //$currItemPrice = $myPrintersArr[$myPrintersArrIDX][5][$so][3][$ol][4];
            
            
            if($KITCHENPR_DOUBLEWIDTH=="0"){
                $outText  .= chr(27).chr(33).chr(16);
            }else{
                $outText  .= chr(27).chr(33).chr(48);
            }
            
            if(is_decimal($currItemQty)){
                $outText  .=  sprintf("%7.3f", $currItemQty)."  ".sprintf("%-28s",fixUTF8StringFor437Printer($currItemName))   ."\n";
            }else { $outText  .=  sprintf("%7.0f", $currItemQty)."  ".sprintf("%-28s",fixUTF8StringFor437Printer($currItemName))   ."\n";  }
            
            
            $outText  .= chr(27).chr(33).chr(0);
            
            
            $currRemarkLinesSize =  sizeof($myPrintersArr[$myPrintersArrIDX][5][$so][3][$ol][4]);
            for ($remln=0; $remln< $currRemarkLinesSize; $remln++){
                $currRemLnName = $myPrintersArr[$myPrintersArrIDX][5][$so][3][$ol][4][$remln][1];
                if($REMARKS_DOUBLEHEIGTH=="1"){
                    $outText  .= chr(27).chr(33).chr(16);
                }elseif($KITCHENPR_DOUBLEWIDTH){  $outText  .= chr(27).chr(33).chr(48);  }
                $outText  .= "   >". sprintf("%-40s",fixUTF8StringFor437Printer($currRemLnName))   ."\n";
                $outText  .= chr(27).chr(33).chr(0);
                
                /*
                //DEBUG
                $inData = "KITCHENPRINT REMARK LINE  text: ".$currRemLnName;
                $myDebugData =  $conn->real_escape_string($inData);
                $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
                $conn->query($mydebugsql);
                */
                
                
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
$myPrintersArr = array();













//@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@
//@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@
//@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@
// @@@@@@  DATABASE RINTERS @@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@



$myTxtToPrintArrDATABASE = array();

$myPrintersArr = array();
$sql10 = "SELECT id,`name`,ip,port FROM printers WHERE isactive=1 AND ip!='0.0.0.0' AND is_parast=0 AND fk_printertypes=2";
$rs10 = $conn->query($sql10);
while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
    $row10[4]="0";
    $row10[5]=array();
    $row10[6]=$currOrderTime;
    array_push($myPrintersArr, $row10);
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



$myPrintersArrSize =  sizeof($myPrintersArr);

for ($pr=0; $pr< $myPrintersArrSize; $pr++){
    $myPrintersArr[$pr][5] = $srvOrderArr;
    $SrvOrderSize =  sizeof($myPrintersArr[$pr][5]);
    for ($srvord=0; $srvord< $SrvOrderSize; $srvord++){
        $currPrinterId = $myPrintersArr[$pr][0];
        $currSrvOrder = $myPrintersArr[$pr][5][$srvord][0];
        
        //$KITCHENPRINT_ITEMCATS
        
        $currPrItemIds = array();
        
        $sql14 = "SELECT t1.id, t2.id AS itemId, t2.`name` AS itemName, t1.qty, t1.fk_pricelists
                FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id) LEFT JOIN `con_kitchenprinters` t3 ON t3.fk_items=t2.id  LEFT JOIN itemcats t4 ON t2.fk_itemcats=t4.id
                WHERE t1.fk_orders = '$InOrdId'  AND  t1.fk_serveorder='$currSrvOrder' AND t3.fk_printers='$currPrinterId' AND t3.fk_posts='$curPostId'
                ORDER BY t4.reppr,t4.`name`,t2.reppr,t2.`name`  ";
        
        if($KITCHENPRINT_ITEMCATS=="1"){
            $sql14 = "SELECT t1.id, t2.id AS itemId, CONCAT(  LEFT(t4.`name`,4), '> ', LEFT(t2.`name`,24))  AS itemName, t1.qty, t1.fk_pricelists
                FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id) LEFT JOIN `con_kitchenprinters` t3 ON t3.fk_items=t2.id  LEFT JOIN itemcats t4 ON t2.fk_itemcats=t4.id
                WHERE t1.fk_orders = '$InOrdId'  AND  t1.fk_serveorder='$currSrvOrder' AND t3.fk_printers='$currPrinterId' AND t3.fk_posts='$curPostId'
                ORDER BY t4.reppr,t4.`name`,t2.reppr,t2.`name`  ";
        }
        
        //$DebugText = "print_kitchen.php at  $serverIP sql14: $sql14 ";
        // send_debug_syslogFromNonSession($DebugText,7);
        
        $rs14 = $conn->query($sql14);
        while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
            $PRLISTID = $row14[4];
            $row14[4]=array();
            array_push($myPrintersArr[$pr][5][$srvord][3], $row14);
            $myPrintersArr[$pr][4] = "1";  //flag that there is something to print
            array_push($currPrItemIds, $row14[1]);
        }
        $rs14->free();
        
        
        
        //*********extra kithen prints   ***************************
        $currPrItemIdsSize = sizeof($currPrItemIds);
        if($currPrItemIdsSize>0){
            $FoundItemIdsSTR = "(".implode(',', $currPrItemIds).")";
            
            $sql16 = "SELECT t1.id, t2.id AS itemId, t2.`name` AS itemName, t1.qty, t1.fk_pricelists
                    FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id) LEFT JOIN `con_kitchenprinters2` t3 ON t3.fk_items=t2.id  LEFT JOIN itemcats t4 ON t2.fk_itemcats=t4.id
                    WHERE t1.fk_orders = '$InOrdId'  AND  t1.fk_serveorder='$currSrvOrder' AND t3.fk_printers='$currPrinterId' AND t3.fk_posts='$curPostId'
                       AND t2.id NOT IN $FoundItemIdsSTR
                    ORDER BY t4.reppr,t4.`name`,t2.reppr,t2.`name`  ";
            
            if($KITCHENPRINT_ITEMCATS=="1"){
                $sql16 = "SELECT t1.id, t2.id AS itemId, CONCAT(  LEFT(t4.`name`,4), '> ', LEFT(t2.`name`,24))  AS itemName, t1.qty, t1.fk_pricelists
                    FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id) LEFT JOIN `con_kitchenprinters2` t3 ON t3.fk_items=t2.id  LEFT JOIN itemcats t4 ON t2.fk_itemcats=t4.id
                    WHERE t1.fk_orders = '$InOrdId'  AND  t1.fk_serveorder='$currSrvOrder' AND t3.fk_printers='$currPrinterId' AND t3.fk_posts='$curPostId'
                       AND t2.id NOT IN $FoundItemIdsSTR
                    ORDER BY t4.reppr,t4.`name`,t2.reppr,t2.`name`  ";
            }
            
            //$DebugText = "print_kitchen.php at  $serverIP sql16: $sql16 ";
            // send_debug_syslogFromNonSession($DebugText,7);
            
            
            $rs16 = $conn->query($sql16);
            while ($row16 = $rs16->fetch_array(MYSQLI_NUM)) {
                $row16[4]=array();
                array_push($myPrintersArr[$pr][5][$srvord][3], $row16);
            }
            $rs16->free();
        }
        //*********extra kithen prints  end ***************************
        
        
        
        
        
        
        
        //************************
        $currOLSize = sizeof($myPrintersArr[$pr][5][$srvord][3]);
        for ($ol=0; $ol< $currOLSize; $ol++){
            $currOLId=$myPrintersArr[$pr][5][$srvord][3][$ol][0];
            $sql16 = "SELECT id,`name`,price FROM con_ol_remarks WHERE fk_orderlines='$currOLId'";
            $rs16 = $conn->query($sql16);
            while ($row16 = $rs16->fetch_array(MYSQLI_NUM)) {
                array_push($myPrintersArr[$pr][5][$srvord][3][$ol][4], $row16);
                
            }
            $rs16->free();
            
        }//end for ol
        //************************
        
        
    }//end for srvord
}//end for pr





for ($pr=0; $pr< $myPrintersArrSize; $pr++){
    if($myPrintersArr[$pr][4]=="1"){
        $curTxtPrRecord = array();
        $curTxtPrRecord[0] = $myPrintersArr[$pr][0];
        $curTxtPrRecord[1] = $myPrintersArr[$pr][2];
        $curTxtPrRecord[2] = $myPrintersArr[$pr][3];
        $curTxtPrRecord[3] = $pr;   //IDX
        $curTxtPrRecord[4] = "";
        array_push($myTxtToPrintArrDATABASE, $curTxtPrRecord);
    }
}



$currDttm = getCurrentMysqlDateTime();




$myTxtToPrintArrDATABASEArrSize =  sizeof($myTxtToPrintArrDATABASE);

for ($prtxt=0; $prtxt< $myTxtToPrintArrDATABASEArrSize; $prtxt++){
    $myPrintersArrIDX = $myTxtToPrintArrDATABASE[$prtxt][3];
    $currPrinterId = $myTxtToPrintArrDATABASE[$prtxt][0];
    $newPrintJobId = "-1";
    
    $sqlprjob = "INSERT INTO printerjob (dttm,fk_printers,isdone) VALUES ('$currDttm','$currPrinterId','0')";
    $conn->query($sqlprjob);
    $newPrintJobId = $conn->insert_id;
    

    
    
    
    
    if($DebugON=="1"){
        $DebugTxt = "print_kitchen myTxtToPrintArrDATABASE   loop prtxt:$prtxt  currPrinterId:$currPrinterId  sqlprjob:$sqlprjob";
        $DebugTxt = $conn->real_escape_string($DebugTxt);
        $DebugSql = "INSERT INTO temp (`data`) VALUES ('$DebugTxt')";
        $conn->query($DebugSql);
    }
    
    
    
    
    
    
   // $outText  = "-----------------------------------------";
   // $outText = $conn->real_escape_string($outText);
    //$sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
   // $conn->query($sqlpr);
    
    /*
    if($IS_EXTRAORDER=="0"){
        $outText  = "       ΝΕΑ ΠΑΡΑΓΓΕΛΙΑ  - NEW ORDER!       "  ;   
    }else{  $outText  = "       ΝΕΑ ΠΑΡΑΓΓΕΛΙΑ  - EXTRA ORDER!       "  ; }
    $outText = $conn->real_escape_string($outText);
    $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
    $conn->query($sqlpr);
    */
    
    
    
    if($IS_EXTRAORDER!="0"){
        $outText  = "       ΝΕΑ ΠΑΡΑΓΓΕΛΙΑ  - EXTRA ORDER!       "  ;
        $outText = $conn->real_escape_string($outText);
        $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
        $conn->query($sqlpr);
    }
        
        
    

    //$outText  = "-----------------------------------------";
    //$outText = $conn->real_escape_string($outText);
    //$sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
    //$conn->query($sqlpr);
    

    if($KITCHENPRINTS_NOTIME=="0"){
        $outText  = 'No:'.sprintf("%-6s",$InOrdId)."   W: ". sprintf("%-10s", $currOrderWaiter)  ;
    }
    $outText = $conn->real_escape_string($outText);
    $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
    $conn->query($sqlpr);
    
    
    
    $outText  =  "Τραπεζι: ". sprintf("%-31s", $currOrderTblName)  ;
    $outText = $conn->real_escape_string($outText);
    $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
    $conn->query($sqlpr);
    
    
    
   // $outText  = 'Σερβ:'.sprintf("%-10s", $currOrderWaiter);
   // $outText = $conn->real_escape_string($outText);
   // $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
   // $conn->query($sqlpr);
    
    
    if($PRLIST_TOKITCHEN=="1"){
        $outText  = 'NOTE:'.sprintf("%-31s", $PRLISTNAME);
        $outText = $conn->real_escape_string($outText);
        $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
        $conn->query($sqlpr);
    }
    
    
    
    if($isDelivery =="1"){
        $outText  = "Πελάτης: ". sprintf("%-31s", $currCustName)  ;
        $outText = $conn->real_escape_string($outText);
        $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
        $conn->query($sqlpr);
        
        if(mb_strlen($currCustPlace, 'UTF-8')>2){    
            $outText  = "Παράδοση: ". $currCustPlace  ;
            $outText = $conn->real_escape_string($outText);
            $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
            $conn->query($sqlpr);
        }

    }

    
    
    if($PRINT_ACCNOTETOKITCHEN=="1" && mb_strlen($currAccountNote, 'UTF-8')>2){
        $outText  = $currAccountNote  ;
        $outText = $conn->real_escape_string($outText);
        $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
        $conn->query($sqlpr);  
    }
    
    
    
    $outText  = '------------------------------------------'  ;
    $outText = $conn->real_escape_string($outText);
    $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
    $conn->query($sqlpr);
    
    
    
    /*
    $outText  = '     ΠΟΣΟΤ          ΕΙΔΟΣ                 '  ;
    $outText = $conn->real_escape_string($outText);
    $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
    $conn->query($sqlpr);
    
    $outText  = '------------------------------------------'  ;
    $outText = $conn->real_escape_string($outText);
    $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
    $conn->query($sqlpr);
    */
    
    
    $currSrvOrderSize = sizeof($myPrintersArr[$myPrintersArrIDX][5]);
    
    
    for ($so=0; $so< $currSrvOrderSize; $so++){
        $ItemlinesToPrintSize = sizeof($myPrintersArr[$myPrintersArrIDX][5][$so][3]);
        if($ItemlinesToPrintSize>0){
            $currSrvOrderName =  $myPrintersArr[$myPrintersArrIDX][5][$so][1];
           
            
            //$outText  = "____  ".$currSrvOrderName."  ____"  ;
            //$outText = $conn->real_escape_string($outText);
            //$sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
            //$conn->query($sqlpr);
            
         
            
        }
        for ($ol=0; $ol< $ItemlinesToPrintSize; $ol++){
            $currItemQty = $myPrintersArr[$myPrintersArrIDX][5][$so][3][$ol][3];
            $currItemName = $myPrintersArr[$myPrintersArrIDX][5][$so][3][$ol][2];
            

            
            if(is_decimal($currItemQty)){
                $outText  =  sprintf("%7.3f", $currItemQty)."  ".sprintf("%-28s", $currItemName)     ;
            }else { $outText  =  sprintf("%7.0f", $currItemQty)."  ".sprintf("%-28s", $currItemName)     ;  }
            $outText = $conn->real_escape_string($outText);
            $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','1','$newPrintJobId')";
            $conn->query($sqlpr);
            
            
            
            $currRemarkLinesSize =  sizeof($myPrintersArr[$myPrintersArrIDX][5][$so][3][$ol][4]);
            for ($remln=0; $remln< $currRemarkLinesSize; $remln++){
                $currRemLnName = $myPrintersArr[$myPrintersArrIDX][5][$so][3][$ol][4][$remln][1];
                
           
                $outText  = " _". sprintf("%-40s", $currRemLnName)     ;
                $outText = $conn->real_escape_string($outText);
                $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','2','$newPrintJobId')";
                $conn->query($sqlpr);
             
            }//end for $remln
            
            /*
            for ($zln=0; $zln< $LINES_AFTERITEMLINE; $zln++){
                $outText  ="   "  ;
                $outText = $conn->real_escape_string($outText);
                $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
                $conn->query($sqlpr);
                
            }
            */
            
            
        } //end for ol
        
        
    
        
    }//end for $so
    /*
    $outText  = '------------------------------------------'  ;
    $outText = $conn->real_escape_string($outText);
    $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
    $conn->query($sqlpr);
    
    $outText  = '       ΤΕΛΟΣ ΠΑΡΑΓΓΕΛΙΑΣ - ΕΥΧΑΡΙΣΤΩ!     '  ;
    $outText = $conn->real_escape_string($outText);
    $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
    $conn->query($sqlpr);
    
    $outText  = '------------------------------------------'  ;
    $outText = $conn->real_escape_string($outText);
    $sqlpr = "INSERT INTO printerjobline (linetxt,feature,fk_printerjob) VALUES ('$outText','0','$newPrintJobId')";
    $conn->query($sqlpr);
    */
    
    
}//end for $prtxt
$myPrintersArr = array();












//@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@
//@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@
//@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@
//@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@




$PRINTJOB_HISTORYREC = "50";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PRINTJOB_HISTORYREC';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINTJOB_HISTORYREC = $row100[1];     }
$rs100->free();

$PRINTJOB_HISTORYREC_MIN = "0";
$PRINTJOB_HISTORYREC_MIN = intval($newPrintJobId) - intval($PRINTJOB_HISTORYREC);

$sqlDeletePrintJobs = "DELETE FROM printerjobline WHERE fk_printerjob<$PRINTJOB_HISTORYREC_MIN ";
$conn->query($sqlDeletePrintJobs);
$sqlDeletePrintJobs2 = "DELETE FROM printerjob WHERE id<$PRINTJOB_HISTORYREC_MIN";
$conn->query($sqlDeletePrintJobs2);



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
        //LogDebugData("KITCHEN PRINT TCP SOCKET GO ".$address);
        
        try {          
            $fp1=pfsockopen($address,$port,$errno, $errstr, 15);
            stream_set_timeout($fp1, 30);
            if (!$fp1) {
                LogDebugData("KITCHEN PRINT TCP SOCKET ERROR ".$errstr);
            }else{
                fputs($fp1,$newStr4);
            }
            fclose($fp1);
            
          
            
            
        } catch (Exception $e) {
            //LogDebugData("KITCHEN PRINT TCP SOCKET PROBLEM ".$e->getMessage()); 
            //$debugTxt .= "SOCKET PROBLEM_>   ".$e->getMessage() . "\n";
            // $myDebugData =  mysql_real_escape_string("ERROR SOCKET ->>>>"  .$e->getMessage()  );
            // $sql99="INSERT INTO temp (`data`) VALUES ('PRINT TEXT  --->>>>    $myDebugData');";
            // mysql_query($sql99, $userdb);
            
        }
        
        
    }
}






exit();






?>