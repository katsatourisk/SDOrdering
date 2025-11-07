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


$DebugON="0";




require ("RSfunctions.php");

$CurrAccountID ="-1";
$InOrdId = "-1";
$inArr = array();
$WhatDeliveyNotePrinter="0";
try {
    //var_dump($argv);
    $InOrdId = $argv[1];
    $CurrAccountID = $argv[2];
    $WhatDeliveyNotePrinter = $argv[3];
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



if($DebugON=="1"  ){
    $currDttm = getCurrentMysqlDateTime();
    $DebugTxt = "PrintDeliveryNote BEGIN ========  $currDttm   InOrdId:$InOrdId  InOrdId:$InOrdId CurrAccountID:$CurrAccountID  WhatDeliveyNotePrinter:$WhatDeliveyNotePrinter ";
    $DebugTxt =  $conn->real_escape_string($DebugTxt);
    $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
    $conn->query($sql_debug);
}






$CurrAccountUSERTYPEDNOTES = "";
$PickedByCustomer = "0";

$currCustId = "1";

$currOrderTime = "2022-01-01 00:00:00";



if($CurrAccountID>0){
    $sql05 = "SELECT t1.id,t1.dttm, t2.fk_customers,t2.id,IFNULL(t2.remarks,''),t2.pickedbycust  FROM orders t1 LEFT JOIN accounts t2 ON t1.fk_accounts=t2.id WHERE t2.id=$CurrAccountID ORDER BY t1.id DESC";
}else{
    $CurrAccountID = "-1";
    $sql05 = "SELECT t1.id,t1.dttm, t2.fk_customers,t2.id,IFNULL(t2.remarks,''),t2.pickedbycust FROM orders t1 LEFT JOIN accounts t2 ON t1.fk_accounts=t2.id WHERE t1.id=$InOrdId";
}

$rs05 = $conn->query($sql05);
while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
    $currOrderTime  = $row05[1];
    $currCustId = $row05[2];
    $CurrAccountID = $row05[3];
    $CurrAccountUSERTYPEDNOTES = $row05[4];
    $PickedByCustomer =  $row05[5];
    
    if($CurrAccountID>0 && $InOrdId=="0"){$InOrdId = $row05[0];}
}
$rs05->free();



$currOrderTime = convertMysqlToHumanDateTime($currOrderTime);


if($DebugON=="1"  ){
    $currDttm = getCurrentMysqlDateTime();
    $DebugTxt = "PrintDeliveryNote $currDttm   ============= $currOrderTime:$currOrderTime   ";
    $DebugTxt =  $conn->real_escape_string($DebugTxt);
    $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
    $conn->query($sql_debug);
}







$ISEXTRAORDER = "0";
$numOfOrdesInAccount = "0";
$sql88 = "SELECT '0',COUNT(id) FROM orders WHERE fk_accounts=(SELECT fk_accounts FROM orders WHERE id=$InOrdId)";
$rs88 = $conn->query($sql88);
while ($row88 = $rs88->fetch_array(MYSQLI_NUM)) {    $numOfOrdesInAccount = $row88[1];     }
$rs88->free();


//if($CurrAccountID>0 ||  intval($numOfOrdesInAccount)>1 ){$ISEXTRAORDER = "1";}
if(intval($numOfOrdesInAccount)>1 ){$ISEXTRAORDER = "1";}




$DELIVERYNOTE_PRINTER = "0.0.0.0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'DELIVERYNOTE_PRINTER'";
if($WhatDeliveyNotePrinter=="1"){
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'DELIVERYNOTE_PRINTER2'";
}
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DELIVERYNOTE_PRINTER = $row100[1];     }
$rs100->free();





$DELIVERYNOTE_PRPORT = "9100";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'DELIVERYNOTE_PRPORT'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DELIVERYNOTE_PRPORT = $row100[1];     }
$rs100->free();


$QTY_FIRST = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'QTY_FIRST'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $QTY_FIRST = $row100[1];     }
$rs100->free();

$DELIVERYNOTE_BARCODE = "1";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'DELIVERYNOTE_BARCODE'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DELIVERYNOTE_BARCODE = $row100[1];     }
$rs100->free();




$DELIVERYNOTE_NOPRICES = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'DELIVERYNOTE_NOPRICES'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DELIVERYNOTE_NOPRICES = $row100[1];     }
$rs100->free();




$DELIVERYNOTE_DOUBLEHEIGHT = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'DLVRYNOTE_DBLHEIGHT'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DELIVERYNOTE_DOUBLEHEIGHT = $row100[1];     }
$rs100->free();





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
        //$outText  .= CenterStringToWidth($currLogoLine,40)."\n";
        $outText  .= $currLogoLine."\n";;
    }
}
$rs10->free();

$outText  .= chr(27).chr(33).chr(0);
//$outText  .= '------------------------------------------'."\n";




$currOrderSalesManName="...";


$sql06 = "SELECT t1.id,t2.id AS wId, t2.`name` AS wName FROM orders t1 LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id LEFT JOIN accounts t3 ON t1.fk_accounts=t3.id WHERE t3.id='$CurrAccountID'";
$rs06 = $conn->query($sql06);
while ($row06 = $rs06->fetch_array(MYSQLI_NUM)) {
    $currOrderSalesManName = $row06[2];
}
$rs06->free();

/*
$sql07="SELECT id,`name`,IFNULL(`address`,'..') FROM customers WHERE id='$currCustId'";
$rs07 = $conn->query($sql07);
while ($row07 = $rs07->fetch_array(MYSQLI_NUM)) {
    $currCustName = $row07[1];
    $DLVaddress = $row07[2];
}
$rs07->free();
*/



$sql92 = "SELECT id,person,`address`,area,city,deliveryremarks,floor,ringname, `name`,IFNULL(`address`,'..')  FROM customers WHERE id='$currCustId'";
    $rs92 = $conn->query($sql92);
    while ($row92 = $rs92->fetch_array(MYSQLI_NUM)) {
        $DLVperson= $row92[1];
        $DLVaddress= $row92[2];
        $DLVarea= $row92[3];
        $DLVcity = $row92[4];
        $DLVremarks= $row92[5];
        $DLVfloor= $row92[6];
        $DLVringname= $row92[7]; 
        $currCustName= $row92[8]; 
        $DLVaddress= $row92[9]; 
    }
    $rs92->free();
    
    $DLVPhonesStr = "";
    $sql93 = "SELECT id,`phone` FROM phones WHERE fk_customers='$currCustId';";
    $rs93 = $conn->query($sql93);
    while ($row93 = $rs93->fetch_array(MYSQLI_NUM)) {
        $DLVPhonesStr .= $row93[1]."  ";
    }
    $rs93->free();
    
    
    
    if($DLVfloor=="0"){$DLVfloor="ΙΣΟΓΕΙΟ";}
   
    IF($ISEXTRAORDER=="1"){
        $outText  .= chr(27).chr(33).chr(16);
        $outText  .= fixUTF8StringFor437Printer("ΣΥΜΠΛΗΡΩΜΑΤΙΚΗ ΠΑΡΑΓΓΕΛΙΑ - EXTRA ORDER ")."\n";
        $outText  .= chr(27).chr(33).chr(0);
        $outText  .= '------------------------------------------'."\n";
    }
    
    
    /*
     *   $outText  .= chr(27).chr(33).chr(16);
    $outText  .= fixUTF8StringFor437Printer("ΣΥΝΟΛΟ:").":               ".sprintf("%6.2f", $CurrTotal)."\n";
    $outText  .= chr(27).chr(33).chr(0);
    
     */
    
    
    if($DELIVERYNOTE_DOUBLEHEIGHT=="1"){
        $outText  .= chr(27).chr(33).chr(16);
    }
    
    
    
    $outText  .= fixUTF8StringFor437Printer("ΣΤΟΙΧΕΙΑ DELIVERY: ")."\n";
    
   
    
    
    $outText  .= "Επωνυμία: ". sprintf("%-30s",fixUTF8StringFor437Printer($currCustName))."\n";
    
    if($PickedByCustomer=="0"){
    
    
    $outText  .= "Διεύθ.  : ". sprintf("%-30s",fixUTF8StringFor437Printer($DLVaddress))."\n";
    if(mb_strlen($DLVperson, 'UTF-8')>1){
        $outText  .= fixUTF8StringFor437Printer($DLVperson)."\n";
    }
    if(mb_strlen($DLVarea, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer($DLVarea)."\n";  }
    if(mb_strlen($DLVcity, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer($DLVcity)."\n";}
    if(mb_strlen($DLVremarks, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer($DLVremarks)."\n";}
    if(mb_strlen($DLVfloor, 'UTF-8')>0){$outText  .= fixUTF8StringFor437Printer("Οροφος : ").fixUTF8StringFor437Printer($DLVfloor)."\n";}
    if(mb_strlen($DLVringname, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer("Κουδούνι: ").fixUTF8StringFor437Printer($DLVringname)."\n";}
    if(mb_strlen($DLVPhonesStr, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer("Τηλ : ").fixUTF8StringFor437Printer($DLVPhonesStr)."\n";}
    }else{
        $outText  .= fixUTF8StringFor437Printer("ΠΑΡΑΛΑΒΗ ΕΔΩ ΑΠΟ ΤΟΝ ΠΕΛΑΤΗ")."\n"; 
    }
    
    if(mb_strlen($CurrAccountUSERTYPEDNOTES, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer("Note : ").fixUTF8StringFor437Printer($CurrAccountUSERTYPEDNOTES)."\n";}
    
    
    $outText  .= '------------------------------------------'."\n";

    
    
    
    
    $CurrTotal = 0;
    //ITEMS DATA ----------------------------------------------------
    $outText  .= '------------------------------------------'."\n";
    if($QTY_FIRST=="0"){
        $outText  .= 'ΕΙΔΟΣ                         ΠΟΣ-ΑΞΙΑ    '."\n";
    }else{
        $outText  .= 'ΠΟΣ       ΕΙΔΟΣ                   ΑΞΙΑ    '."\n";
    }
    $outText  .= '------------------------------------------'."\n";
    
    
    
    
    $myNotelLinesPrintArr = array();
    
    $MyTotal = 0;
    

    $sql20 = "SELECT t1.id, t2.`name`, t1.qty, t1.price  FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id)  
                WHERE t1.fk_orders = '$InOrdId' ";
   
    if($DELIVERYNOTE_NOPRICES=="1"){
        $sql20 = "SELECT t1.id, t2.`name`, t1.qty, '0'  FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id)
                WHERE t1.fk_orders = '$InOrdId' ";
    }
    
    
    
    
    
    
    if($DebugON=="1"  ){
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = "DELIVERYNOTE  $currDttm    sql20:$sql20" ;
        $DebugTxt =  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }

    /*
    $sql20 = "SELECT t1.id, t2.`name`, 
                t1.qty , 
                t1.price  FROM (orders t10 LEFT JOIN orderlines t1 ON t1.fk_orders=t10.id LEFT JOIN items t2 ON t1.fk_items=t2.id)  
                WHERE t10.fk_accounts = '$CurrAccountID' ";
    */
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $row20[4] = array();
        array_push($myNotelLinesPrintArr, $row20);
    }
    $rs20->free();

    $myNotelLinesPrintArrSize = sizeof($myNotelLinesPrintArr);
    
    for ($ol=0; $ol< $myNotelLinesPrintArrSize; $ol++){
        $currOLid = $myNotelLinesPrintArr[$ol][0];
        $sql16 = "SELECT id,`name`,'0',price FROM con_ol_remarks WHERE fk_orderlines='$currOLid'";
        
        if($DELIVERYNOTE_NOPRICES=="1"){
            $sql16 = "SELECT id,`name`,'0','0' FROM con_ol_remarks WHERE fk_orderlines='$currOLid'";
        }
        
        $rs16 = $conn->query($sql16);
        while ($row16 = $rs16->fetch_array(MYSQLI_NUM)) {
            array_push($myNotelLinesPrintArr[$ol][4], $row16);
            
        }
        $rs16->free(); 
    }
    
    
    
    
    for ($ol=0; $ol< $myNotelLinesPrintArrSize; $ol++){
        $parlineItemName = $myNotelLinesPrintArr[$ol][1];
        $parlineQty = $myNotelLinesPrintArr[$ol][2];
        
        $qtyFormatString = "%7.3f";
        if(($parlineQty % 1)>0){
            $qtyFormatString = "%6.3f";
        }else{
            $qtyFormatString = "%6.0f";
        }
        
        
        
        
        
        $parlinePrice = $myNotelLinesPrintArr[$ol][3];
        if($QTY_FIRST=="0"){
            $outText  .=  sprintf("%-25s",fixUTF8StringFor437Printer($parlineItemName)) ." ".  sprintf($qtyFormatString, $parlineQty)."  ";
            $outText  .= sprintf("%6.2f", $parlinePrice) ."  ";
            $outText  .= "\n";
            
        }else{
            $outText  .=   sprintf($qtyFormatString, $parlineQty)."  ".sprintf("%-25s",fixUTF8StringFor437Printer($parlineItemName)) ." " ;
            $outText  .= sprintf("%6.2f", $parlinePrice) ."  ";
            $outText  .= "\n";
        }

        
        $CurrTotal += floatval($parlinePrice);
        
        $currRemLSize = sizeof($myNotelLinesPrintArr[$ol][4]);
        for ($rl=0; $rl< $currRemLSize; $rl++){
            $parlineRemarkmName = ">".$myNotelLinesPrintArr[$ol][4][$rl][1];
            $parlineRemarkPrice =  $myNotelLinesPrintArr[$ol][4][$rl][3];
            
            if($QTY_FIRST=="0"){
                $outText  .=  sprintf("%-25s",fixUTF8StringFor437Printer($parlineRemarkmName)) ." ".  sprintf("%7.3f", $parlineQty)." ";
            }else{
                $outText  .=  "          ".sprintf("%-25s",fixUTF8StringFor437Printer($parlineRemarkmName)) ." " ;       
            }
            
            
         
            
            
            $outText  .= sprintf("%6.2f", $parlineRemarkPrice) ."  ";
            $outText  .= "\n";
            
            $CurrTotal += floatval($parlineRemarkPrice);
        }
            
            
        
    }
    
    
    
    //Totals Part -------------------------------------------------------------------------
    
    $outText  .= '------------------------------------------'."\n";
    
    if($DELIVERYNOTE_NOPRICES=="0"){
        $outText  .= chr(27).chr(33).chr(16);
        $outText  .= fixUTF8StringFor437Printer("ΣΥΝΟΛΟ:").":               ".sprintf("%6.2f", $CurrTotal)."\n";
        $outText  .= chr(27).chr(33).chr(0);
    }
    
    
   // $outText  .= '------------------------------------------'."\n";
    
    
    
    
    $outText .= '------------------------------------------'."\n";
    $outText .= fixUTF8StringFor437Printer($currOrderTime)."\n";
    
    //====================================================================================================================
   
    if($ISEXTRAORDER=="1"){
        $outText .= 'ΣΥΜΠΛΗΡΩΝΕΙ ΤΑ ΠΑΡΑΚΑΤΩ:'."\n";
        
        
        $myNotelLinesPrintArr = array();
        $sql20 = "SELECT t1.id, t2.`name`,
                    t1.qty ,
                    t1.price  FROM (orders t10 LEFT JOIN orderlines t1 ON (t1.fk_orders=t10.id )  LEFT JOIN items t2 ON t1.fk_items=t2.id)
                    WHERE t10.fk_accounts = '$CurrAccountID' AND t10.id!='$InOrdId'";
        
        if($DELIVERYNOTE_NOPRICES=="1"){
            $sql20 = "SELECT t1.id, t2.`name`,
                    t1.qty ,  '0'
                      FROM (orders t10 LEFT JOIN orderlines t1 ON (t1.fk_orders=t10.id )  LEFT JOIN items t2 ON t1.fk_items=t2.id)
                    WHERE t10.fk_accounts = '$CurrAccountID' AND t10.id!='$InOrdId'";
            
        }
        
        
        
     
        
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $row20[4] = array();
            array_push($myNotelLinesPrintArr, $row20);
        }
        $rs20->free();
        
        $myNotelLinesPrintArrSize = sizeof($myNotelLinesPrintArr);
        
        for ($ol=0; $ol< $myNotelLinesPrintArrSize; $ol++){
            $currOLid = $myNotelLinesPrintArr[$ol][0];
            
            $sql16 = "SELECT id,`name`,'0',price FROM con_ol_remarks WHERE fk_orderlines='$currOLid'";
            
            if($DELIVERYNOTE_NOPRICES=="1"){
                $sql16 = "SELECT id,`name`,'0','0' FROM con_ol_remarks WHERE fk_orderlines='$currOLid'";
                
            }
            $rs16 = $conn->query($sql16);
            while ($row16 = $rs16->fetch_array(MYSQLI_NUM)) {
                array_push($myNotelLinesPrintArr[$ol][4], $row16);
                
            }
            $rs16->free();
        }
        
        
        
        
        for ($ol=0; $ol< $myNotelLinesPrintArrSize; $ol++){
            $parlineItemName = $myNotelLinesPrintArr[$ol][1];
            $parlineQty = $myNotelLinesPrintArr[$ol][2];
            
            $qtyFormatString = "%7.3f";
            if(($parlineQty % 1)>0){
                $qtyFormatString = "%6.3f";
            }else{
                $qtyFormatString = "%6.0f";
            }
            
            
            
            
            
            $parlinePrice = $myNotelLinesPrintArr[$ol][3];
            if($QTY_FIRST=="0"){
                $outText  .=  sprintf("%-25s",fixUTF8StringFor437Printer($parlineItemName)) ." ".  sprintf($qtyFormatString, $parlineQty)."  ";
                $outText  .= sprintf("%6.2f", $parlinePrice) ."  ";
                $outText  .= "\n";
                
            }else{
                $outText  .=   sprintf($qtyFormatString, $parlineQty)."  ".sprintf("%-25s",fixUTF8StringFor437Printer($parlineItemName)) ." " ;
                $outText  .= sprintf("%6.2f", $parlinePrice) ."  ";
                $outText  .= "\n";
            }
            
            
            $CurrTotal += floatval($parlinePrice);
            
            $currRemLSize = sizeof($myNotelLinesPrintArr[$ol][4]);
            for ($rl=0; $rl< $currRemLSize; $rl++){
                $parlineRemarkmName = ">".$myNotelLinesPrintArr[$ol][4][$rl][1];
                $parlineRemarkPrice =  $myNotelLinesPrintArr[$ol][4][$rl][3];
                
                if($QTY_FIRST=="0"){
                    $outText  .=  sprintf("%-25s",fixUTF8StringFor437Printer($parlineRemarkmName)) ." ".  sprintf("%7.3f", $parlineQty)." ";
                }else{
                    $outText  .=  "          ".sprintf("%-25s",fixUTF8StringFor437Printer($parlineRemarkmName)) ." " ;
                }
                
                
                
                
                
                $outText  .= sprintf("%6.2f", $parlineRemarkPrice) ."  ";
                $outText  .= "\n";
                
                $CurrTotal += floatval($parlineRemarkPrice);
            }
            
            
            
        }
        
    
   
    
    
    
    $outText .= '------------------------------------------'."\n";
    
    if($DELIVERYNOTE_NOPRICES=="0"){
        $outText  .= chr(27).chr(33).chr(16);
        $outText  .= fixUTF8StringFor437Printer("ΓΕΝΙΚΟ ΣΥΝΟΛΟ:").":           ".sprintf("%6.2f", $CurrTotal)."\n";
        $outText  .= chr(27).chr(33).chr(0);
        $outText  .= '------------------------------------------'."\n";
    }
     
    
    //DateTime----------------------------- 
    //$currOrderTime
    
   
    

        
    if($DELIVERYNOTE_DOUBLEHEIGHT=="1"){
        $outText  .= chr(27).chr(33).chr(0);
    }
    
    
    
    
    }
    //=====================================================================================================================
    
    $newStr3 = fixUTF8StringFor437Printer($outText);
    
    //$outText .= '------------------------------------------'."\n";
    
    if($DELIVERYNOTE_BARCODE=="1"){
        $newStr3 .= "\x1d\x77\x03";   # GS w 4
        $BarCodeCurrAccountID = "###".$CurrAccountID."###";
        $newStr3 .= "\x1d\x6b\x49".chr(strlen($BarCodeCurrAccountID)).$BarCodeCurrAccountID."\x00";   # GS k 2
    }
    
    
    
    
    /*
    
   // $newStr3 .= "--ACCOUNT ID--\n";
   // $newStr3 .= "\x1d\x77\x04";   # GS w 4
    $newStr3 .= "\x1d\x77\x03";   # GS w 4
    //$newStr3 .= "\x1d\x6b\x49\x0c";   # GS k 2
    //$newStr3 .= fixUTF8StringFor437Printer("2");
    //$newStr3 .= "888".$CurrAccountID."\x00";
    
    //$currAcc8bit = fixUTF8StringFor437Printer("888".$CurrAccountID);
    //$currBarCodeDataLength = strlen($currAcc8bit);
    
    
    //$newStr3 .= "\x1d\x6b\x49".dechex($currBarCodeDataLength);   # GS k 2dechex($currBarCodeDataLength)
    //$newStr3 .= "\x1d\x6b\x49\x06";
    
    //  chr(strlen($content))
    
   //  $newStr3 .= $CurrAccountID."\x00";
    
    $BarCodeCurrAccountID = "#".$CurrAccountID."#";
    
    $newStr3 .= "\x1d\x6b\x49".chr(strlen($BarCodeCurrAccountID)).$BarCodeCurrAccountID."\x00";   # GS k 2
    
    // $newStr3 .= "5901234123457\x00";  # [data] 00
    //$newStr3 .= "-end-\n";
    
    */
    
    
    
    
    $newStr3.= "\n"."\n";
    $newStr4 = $newStr3.chr(10).chr(10).chr(27).'i';
    
    /*
     * 

//formating the 2nd data
$string = "--test EAN-13 barcode wide--\n";
$string .= "\x1d\x77\x04";   # GS w 4
$string .= "\x1d\x6b\x02";   # GS k 2 
$string .= "111114123457\x00";  # [data] 00
$string .= "-end-\n";

     */
  
    
    
    

    
    
    if($DebugON=="1"){
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = "PrintDeliveryNote   $currDttm  DELIVERYNOTE_PRINTER:$DELIVERYNOTE_PRINTER  DELIVERYNOTE_PRPORT:$DELIVERYNOTE_PRPORT   ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
        
       // $DebugTxt = "PrintDeliveryNote   newStr4: $newStr4   ";
       // $DebugTxt=  $conn->real_escape_string($DebugTxt);
       // $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
       // $conn->query($sql_debug);
        
        
    }
    
    
    
    
    
    
    $conn->close();
    
    
    
    
    
    
    usleep(1000);
    if($DELIVERYNOTE_PRINTER!="" && $DELIVERYNOTE_PRINTER!="0.0.0.0"){
       // LogDebugData("___PARAST PRINT TCP SOCKET GO ".$DELIVERYNOTE_PRINTER."   ".$DELIVERYNOTE_PRPORT);
        try {
            $fp5=pfsockopen($DELIVERYNOTE_PRINTER,$DELIVERYNOTE_PRPORT,$errno, $errstr, 15);
            stream_set_timeout($fp5, 30);
            if (!$fp5) {
                error_log("PARAST PRINT TCP SOCKET ERROR ",0);
            }else{
                fputs($fp5,$newStr4);
            }
            fclose($fp5);

        } catch (Exception $e) {
            error_log("Print_DELIVERY_NOTE PRINT TCP SOCKET PROBLEM ".$e->getMessage(),0);
          
        }
    }
    












?>