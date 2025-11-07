<?php
session_start();

//mHeaders.put("Content-Type", "application/json");

ini_set('default_charset', 'utf-8');
$ok=0;
$lifetime=18000;

//$currentusrid = '1';
//$currCustomerId = '1';

$LogSrv_Host = "0.0.0.0";
$LogSrv_Prt ="514";

$DebugON=="0";

$OriginFromAndroid = 0;


setcookie(session_name(),session_id(),time()+$lifetime);
if (isset($_SESSION['sessionactive'])){
   // $currentusrid = $_SESSION['usr_id'];
   // $currCustomerId = $_SESSION['cust_id'];
    $ok=1;
   // $LogSrv_Host = $_SESSION['LogSrvHost'];
   // $LogSrv_Prt = $_SESSION['LogSrvPort'];
}

require ("RSfunctions.php");
$ok=1;
$param = "NONE";
$inParamsArr = array();
$resultArr =  array();



$mypost = file_get_contents('php://input');
$MyJData = json_decode(stripslashes($mypost));
$inDataArrSize = sizeof($MyJData);



if( isset($_POST["param"]) ) {
    $param = $_POST['param'];
    $inParamsArr = $_POST['jDataArr'];
    if($param!='' && $param!="NONE" && sizeof($inParamsArr)>0){
        $ok=1;
        ////LogDebugData("OK TO GO!!!! " + $param);
    }
    
    $serverIP = $_SERVER["SERVER_ADDR"];
    $DebugText = "JDATAIN at $serverIP  POST  param:$param   DATA: ".json_encode($inParamsArr);;
    send_debug_syslogFromNonSession($DebugText);
    
    /*
     if (!is_ajax()) {
     $ok=0;
     //LogDebugData("NOT AJAX REQUEST");
     }
     */
    
}






if( !isset($_POST["param"]) && $inDataArrSize>0){
    
    $OriginFromAndroid = 1;
    //$MyJData = json_decode(stripslashes($_POST['PostData']));
    //$MyJData = $obj->PostData;
    //$MyJData = $obj->rec;
    $MyDebugData ="";
    
    $currOL = array();
    $currOL[10] = array();
    $currOLRemark=array();
    $inParamsArr[0] = array();
    $inParamsArr[1] = array();
    // $inParamsArr[1][0] = array();
    //$inParamsArr[1][0][7] = array();
    $inParamsArr[2]="1";
    $inParamsArr[3] = array();
    
    $currORDER = array();
    $currORDER[7] = array();
    $currORDER[7][10] = array();
    
    //******************************
    $currKey="-1";
    $prevKey="-1";
    // $newKey="-1";
    $MyDebugData .="RAW DATA IN BEGIN ########   | ";
    
    
    
    foreach($MyJData as $MyRec) {
        $thisKey = $MyRec->lnkey;
        
        if($thisKey=="0"){
            $currKey="0";
            $MyDebugData .=" KEY ($prevKey-> $thisKey) |";
            $param = $MyRec->param;
            $DevSN = $MyRec->devsn;
            $DevMAC = $MyRec->devmac;
            $DevPswd = $MyRec->pswd;
            $DevActvKEY = $MyRec->actvkey;
            $DevKprinterId = $MyRec->devkprinterid;
            $prevKey=$currKey;
        }
        
        
        if($thisKey=="1"){
            $MyDebugData .=" KEY ($prevKey-> $thisKey) |";
            $currKey="1";
            $inParamsArr[0][0] = $MyRec->x0;
            $inParamsArr[0][1] = $MyRec->x1;
            $inParamsArr[0][2] = $MyRec->x2;
            $inParamsArr[0][3] = $MyRec->x3;
            $inParamsArr[0][4] = $MyRec->x4;
            $inParamsArr[0][5] = $MyRec->x5;
            $inParamsArr[0][6] = $MyRec->x6;
            $inParamsArr[0][7] = $MyRec->x7;
            $inParamsArr[0][8] =  $MyRec->x8;
            $prevKey=$currKey;
        }
        
        
        
        if($thisKey=="2"){
            $currKey="2";
            $MyDebugData .=" KEY o ($prevKey-> $thisKey) |";
            
            
            if($prevKey=="3" || $prevKey=="4"){
                $MyDebugData .=" INSERT_ORDER! |";
                array_push( ($inParamsArr[1]), $currORDER);
            }
            
            $currORDER = array();
            $currORDER[0] = $MyRec->x0;
            $currORDER[1] = $MyRec->x1;
            $currORDER[2] = $MyRec->x2;
            $currORDER[3] = $MyRec->x3;
            $currORDER[4] = $MyRec->x4;
            $currORDER[5] = "NONE";
            $currORDER[6] = "NONE";
            $currORDER[7] = array();
            $currORDER[8] = "NONE";
            $prevKey=$currKey;
        }
        
        
        
        
        if($thisKey=="3"){
            $currKey="3";
            $MyDebugData .=" KEY ol ($prevKey-> $thisKey) |";
            
            
            
            if($prevKey=="3" || $prevKey=="4"|| $prevKey=="2"){
                $MyDebugData .=" INSERT_OL! olid:$currOL[0]   itemId: $currOL[1]    |";
                if($currOL[0]!=""){
                    array_push( ($currORDER[7]), $currOL);
                }
            }
            
            
            
            $currOL = array();
            $currOL[0] = $MyRec->x0;
            $currOL[1] = $MyRec->x1;
            $currOL[2] = $MyRec->x2;
            $currOL[3] = $MyRec->x3;
            $currOL[4] = $MyRec->x4;
            $currOL[5] = $MyRec->x5;
            $currOL[6] = $MyRec->x6;
            $currOL[7] = $MyRec->x7;
            $currOL[8] = $MyRec->x8;
            $currOL[9] = "NONE";
            $currOL[10] = array();
            $currOL[11] ="";
            
            /*
            if($prevKey=="2" || $prevKey=="3" || $prevKey=="4"){
                $MyDebugData .=" INSERT_OL! olid:$currOL[0]   itemId: $currOL[1]    |";
                if($currOL[0]!=""){
                    array_push( ($currORDER[7]), $currOL);
                }
            }
            */
            
            $prevKey=$currKey;
        }
        
        
        
        
        if($thisKey=="4"){
            $currKey="4";
            $MyDebugData .=" KEY r ($prevKey-> $thisKey) |";
            $mycurrOLRemark = array();
            $mycurrOLRemark[0] = $MyRec->x0;
            $mycurrOLRemark[1] = $MyRec->x1;
            $mycurrOLRemark[2] = $MyRec->x2;
            $mycurrOLRemark[3] = $MyRec->x3;
            $mycurrOLRemark[4] = $MyRec->x4;
            $mycurrOLRemark[5] = $MyRec->x5;
            $mycurrOLRemark[6] = $MyRec->x6;
            array_push(($currOL[10]), $mycurrOLRemark);
            
            $MyDebugData .=" INSERT_OLREMARK! on itemid:$currOL[0]   remarkId: $mycurrOLRemark[1]    |";
            
            
            $prevKey=$currKey;
            
            
        }
        
        
        
        if($thisKey=="5"){
            $currKey="5";
            
            $MyDebugData .=" KEY ($prevKey-> $thisKey) |";            //$prevKey=$currKey;
            $currPayRec=array();
            $currPayRec[0] = $MyRec->x0;
            $currPayRec[1] = $MyRec->x1;
            $currPayRec[2] = $MyRec->x2;
            $currPayRec[3] = $MyRec->x3;
            array_push(($inParamsArr[3]), $currPayRec);
            $prevKey=$currKey;
        }
        
        
        if($thisKey=="5a"){
            $currKey="5a";
            
            $MyDebugData .=" KEY ($prevKey-> $thisKey) |";            //$prevKey=$currKey;
            $currPayRec=array();
            $inParamsArr[3] = $MyRec->x0;
            $prevKey=$currKey;
        }
        
        
        
        if($thisKey=="5b"){
            $currKey="5b";
            
            $MyDebugData .=" KEY ($prevKey-> $thisKey) |";            //$prevKey=$currKey;
            $currPayRec=array();
            $inParamsArr[0] ="-1";
            $inParamsArr[1] = $MyRec->x1;
            $inParamsArr[2] = $MyRec->x2;
            $inParamsArr[3] = $MyRec->x3;
            $prevKey=$currKey;
        }
        
        
        $MyDebugData .=" .. EOL ..| ";
        
    }
    
    
    
    
    
    
    
    
    //LAST ITEM
    $MyDebugData .=" #LAST ITEM KEY# ($prevKey-> $thisKey) |";
    
    if(($prevKey=="3" && $currKey=="4") || ($prevKey=="4" && $currKey=="4") || ($prevKey=="4" && $currKey=="3")  || ($prevKey=="3" && $currKey=="3")  || ($prevKey=="2" && $currKey=="3") 
        || ($prevKey=="3" && $currKey=="5")|| ($prevKey=="4" && $currKey=="5") || ($prevKey=="5" && $currKey=="5") || ($prevKey=="2" && $currKey=="3")
        || ($prevKey=="3" && $currKey=="6")|| ($prevKey=="4" && $currKey=="6") || ($prevKey=="5" && $currKey=="6") 
        ||  $currKey=="5a"  ||  $currKey=="5b"){
            $MyDebugData .=" LAST KEY ($prevKey-> $thisKey) |";
            
            $MyDebugData .=" #INSERT LAST OL!   olid:$currOL[0]   itemId: $currOL[1]    |";
            array_push(($currORDER[7]), $currOL);
            
            
            $MyDebugData .=" #INSERT LAST ORDER!   orderid:$currORDER[0]   itemId: $currOL[1]    |";
            array_push(($inParamsArr[1]), $currORDER);
            $MyDebugData .=" .. EOL ..| ";
            
            $OrdersArrSize =  sizeof($inParamsArr[1]);
            $MyDebugData .="OrdersArrSize:$OrdersArrSize .. EOL ..| ";
    }
    
    
    
    //******************************
    
    
   // $ok=1;
   
    $checkArr =array();
    $checkArr = checkIfDeviceIsAllowed( $DevSN, $DevMAC, $param , $DevPswd );
    $ok = $checkArr[0];
    $LogSrv_Host =  $checkArr[1];
    $LogSrv_Prt =  $checkArr[2]; 
    
    
   // $DebugTxt = json_encode($inParamsArr);
    //$DebugTxt1 = json_encode($inParamsArr[1]);
    //$DebugTxt = print_r($inParamsArr);
    // //LogDebugData("FROM ANDROID:  param:".$param."    DevSN:$DevSN   DevMAC:$DevMAC DevPswd:$DevPswd ok:$ok   MyDebugData:$MyDebugData     inDataArr:$DebugTxt  ");
    
    ////LogDebugData("FROM ANDROID:  param:".$param."    DevSN:$DevSN   DevMAC:$DevMAC   DevPswd:$DevPswd    ok:$ok      ");
    ////LogDebugData("FROM ANDROID:     inDataArr:$DebugTxt  ");
    // //LogDebugData("FROM ANDROID param(1):  $DebugTxt1  ");
    // //LogDebugData("FROM ANDROID:     MyDebugData:$MyDebugData  ");
    
    
   //  $DebugText = "VOLLEY TO jdatain param:$param  | DevSN:$DevSN  | DevMAC:$DevMAC|  ok:$ok  | PostData:  $MyDebugData";
    // send_debug_syslogFromNonSessionFromOuterScripts($DebugText,7,$LogSrv_Host,$LogSrv_Prt);
 
    
    //$serverIP = $_SERVER["SERVER_ADDR"];
   // $DebugText = "JDATAIN Volley Data at $serverIP  POST  param:$param MyDebugData:$MyDebugData";
    //send_debug_syslogFromNonSession($DebugText);
  
    
    if($DebugON=="1"){
        $DebugTxt = "JDATAIN ======    param:$param  ok:$ok   DevSN:$DevSN DevKEY:$DevKEY    ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    
}






if(isset($_GET["debugParam"]) ) {
    $param = $_GET["debugParam"];
    // $param = "TLOG_INIT_SYNC";
    $DevSN = "RSTM-0000000000";
    $DevKEY = "RSTM-0000000000";
    $DevPswd = "1234";
    $DevActvKEY = "RSTM-0000000000";
    
    
    $DevSN = "TLGF-8312581360";
    $DevKEY = "AEUG28UXAY61FZHH4190";
    $DevActvKEY = "WKBP67KCZR51SJKQ4352";
    $ok=1;
}









if ($ok == 1 && $param == "001_10"){   //PUT NEW ORDER IN SYSTEM
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $ordId = "-1";
    
    
    $serverIP = $_SERVER["SERVER_ADDR"];
    $DebugText = "JDATAIN 001_10  at $serverIP  BEGIN======================";
    send_debug_syslogFromNonSession($DebugText);
    
    
    $SalesMode="INSIDE";
    
    $InitOrderIdFromMobApp = "-1";
    
    $INaccId = $conn->real_escape_string($inParamsArr[0][0]);
    $accId =  $conn->real_escape_string($inParamsArr[0][0]);
    $accName =  $conn->real_escape_string($inParamsArr[0][1]);
    $accStage =  $conn->real_escape_string($inParamsArr[0][2]);
    $accTblId =  $conn->real_escape_string($inParamsArr[0][4]);
    $currUSER_ID =  $conn->real_escape_string($inParamsArr[2]);
    if($accTblId=="-1"){$accTblId="1";}
    if($currUSER_ID==""){$currUSER_ID="1";}
    
    
    $currCUSTOMER_ID =  $conn->real_escape_string($inParamsArr[3]);
    if($currCUSTOMER_ID==""){$currCUSTOMER_ID="1";}
    
    
    $inOrderDTTM =  $conn->real_escape_string($inParamsArr[0][3]);
    
    $currUserTypedNotes =  $conn->real_escape_string($inParamsArr[0][10]);
    
    
    
    $OK_TO_GO = 1;
    
    
       
    
    //************************************************  CHECK IF DOUBLE COMMAND  *******************
    $TestDttm = getCurrentMysqlDateTime();
    $TodayBeginDttm = getTodayBeginDttm();
    $LastOrderDttm = $inOrderDTTM;
    $LastAccId = "-99";
    $LastTblId = "-99";
    $DtDiffinSeconds="9999";
    $sqlCHECK = "SELECT '0', UNIX_TIMESTAMP('$TestDttm') - UNIX_TIMESTAMP(dttm) AS dtdiff , indttm, fk_accounts, fk_tables 
                   FROM comlog WHERE dttm> '$TodayBeginDttm' AND fk_tables=$accTblId AND  `comm`='001_10' ORDER BY id DESC LIMIT 1;";
    
    
     $rsCHECK = $conn->query($sqlCHECK);
     while ($rowCHECK = $rsCHECK->fetch_array(MYSQLI_NUM)) {
         $DtDiffinSeconds = $rowCHECK[1];
         $LastOrderDttm = $rowCHECK[2];
         $LastAccId = $rowCHECK[3];
         $LastTblId = $rowCHECK[4];
     }
     $rsCHECK->free();
     
     if( ($LastOrderDttm == $inOrderDTTM) && $LastAccId==$accId && $LastTblId==$accTblId && $DtDiffinSeconds<20) {$OK_TO_GO = 0;} 
     
     $sql30 = "DELETE FROM comlog WHERE dttm<'$TodayBeginDttm'";
     $conn->query($sql30);
     
     
    
    //************************************************  CHECK IF DOUBLE COMMAND  END  *******************
    
    
    
     $DebugText = "JDATAIN 001_10  at $serverIP  OrigAndroid:$OriginFromAndroid  accId:$accId  accName:$accName   accStage:$accStage  accTblId:$accTblId";
     send_debug_syslogFromNonSession($DebugText);
     
         
 
    
    $newSTAGE = "1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='AUTO_APODEIXI';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        if($row100[1]=="1"){  $newSTAGE = "2"; }
    }
    $rs100->free();
    
    
    
    //   if delivery
    if($accId=="-2"){
        $sql06="SELECT t1.id,t1.`name` FROM `tables` t1 LEFT JOIN posts t2 ON t1.fk_posts=t2.id WHERE t2.isdelivery='1' AND t2.isactive=1 AND t1.isactive=1";
        $rs06 = $conn->query($sql06);
        while ($row06 = $rs06->fetch_array(MYSQLI_NUM)) {
            $accTblId = $row06[0];
        }
        $rs06->free();
        if($accName==""){$accName="DELIVERY";}
        $SalesMode="DELIVERY";
    }
    
    
    
    //   if takeaway   
    if($accId == "-3"  || $accId == "-6" ){

        
        $sql07="SELECT t1.id,t1.`name` FROM `tables` t1 LEFT JOIN posts t2 ON t1.fk_posts=t2.id WHERE t2.istakeaway='1' AND t2.isactive=1 AND t1.isactive=1";
        $rs07 = $conn->query($sql07);
        while ($row07 = $rs07->fetch_array(MYSQLI_NUM)) {
            $accTblId = $row07[0];
        }
        $rs07->free();
        if($accName == ""){$accName= "TAKEAWAY";}
        $newSTAGE = "3";
        $SalesMode="TAKEAWAY";
    }
    
    
    
    //if new from android check if account arready exists   so is an addon order  POS MODE
    if($accId == "-5" ){
        $TodayBeginDttm = getTodayBeginDttm();
        $sql09 = "SELECT t1.id, t1.`name` 
                    FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id
                    WHERE t1.dttm>'$TodayBeginDttm' AND t2.id='$accTblId' AND t1.stage<3 ORDER BY t1.id DESC LIMIT 1";
        
     
        $rs09 = $conn->query($sql09);
        while ($row09 = $rs09->fetch_array(MYSQLI_NUM)) {
            $CorrectAccId = $row09[0];
            if($CorrectAccId>0){$accId = $CorrectAccId;}
        }
        $rs09->free();
        
       
        
    }

    
    $DebugTxt = "jdatain 001_10   NEW accId:$accId  accName:$accName   accStage:$accStage  accTblId:$accTblId ";
    send_debug_syslogFromOuterScripts($DebugTxt);
    
    
    
    $PRINT_DELIVERYNOTE = "0";
    
    
 
    
    
    
    
    if($OK_TO_GO==1){
        //########################################################################
        
       // $DebugDataTxt = "DATAIN: ". json_encode($inParamsArr) ;
       // //send_debug_syslogFromNonSession("001_10", $accId, $accTblId, "-99", $DebugDataTxt,$inOrderDTTM);
        
        
        
        //     in             delivery       takeaway         New From Android       New AndroidTakeAway
        if($accId=="-1" || $accId=="-2" || $accId =="-3" || $accId =="-5" || $accId =="-6"){
            $sql10 = "INSERT INTO `accounts` (`name`,dttm,stage,fk_customers,fk_tables,remarks) VALUES ('$accName','$currDttm','$newSTAGE','$currCUSTOMER_ID','$accTblId','$currUserTypedNotes')";
            $conn->query($sql10);
            $accId = $conn->insert_id;
        }
        
        
        // echo $sql10;
        
        
        //Check If Repeate ON Delivery
        $CheckIfDelivey = "NONE";
        $sql16 = "SELECT id,`name` FROM accounts WHERE id=$accId";
        $rs16 = $conn->query($sql16);
        while ($row16 = $rs16->fetch_array(MYSQLI_NUM)) {
            $CheckIfDelivey = $row16[1];
        }
        $rs16->free();
        if($CheckIfDelivey=="DELIVERY"){$accName="DELIVERY";  $SalesMode="DELIVERY";}
        
    
        
        //Take Care Of Mistaken Data
        $ordId = "-1";
        $OrderArrSize = sizeof($inParamsArr[1]);
        if($OrderArrSize>199){$OrderArrSize=10;}
        
        
        
        
        $ordlnIDsArr = array();
        $currTotal = 0;
        for ($ord=0; $ord< $OrderArrSize; $ord++){
            $InitOrderIdFromMobApp = $conn->real_escape_string($inParamsArr[1][$ord][0]);
            
            $ordStage = $conn->real_escape_string($inParamsArr[1][$ord][2]);
            $ordwaiterId = $conn->real_escape_string($inParamsArr[1][$ord][3]);
            $sql20 = "INSERT INTO `orders` (dttm,stage,fk_accounts,fk_waiters,userid) VALUES ('$currDttm','$newSTAGE','$accId','$ordwaiterId','$currUSER_ID')";
            $conn->query($sql20);
            $ordId = $conn->insert_id;
            
            $ordlnArrSize = sizeof($inParamsArr[1][$ord][7]);
            if($ordlnArrSize>199){$ordlnArrSize=10;}
          
            
            
            for ($ol=0; $ol< $ordlnArrSize; $ol++){
                $olId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][0]);
                $olItemId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][1]);
                $olItemName =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][2]);
                $olQty =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][3]);
                $olQty = preg_replace( '/,/', '.', $olQty);
                $olQty = str_replace(",",".",$olQty);
                
                $olPrice =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][4]);
                $olPrice = preg_replace( '/,/', '.', $olPrice);
                $olPrice = str_replace(",",".",$olPrice);
                $olStage =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][5]);
                $olSrvorderId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][6]);
                $olPrlistId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][8]);
                
                $sql30 = "INSERT INTO orderlines (fk_orders,fk_items,qty,price,fk_pricelists,fk_serveorder,stage) VALUES ('$ordId','$olItemId','$olQty','$olPrice','$olPrlistId','$olSrvorderId','$newSTAGE')";
                $conn->query($sql30);
                $olId = $conn->insert_id;
                array_push($ordlnIDsArr, $olId);
                $currTotal += floatval($olPrice);
                
                
                //$sql32 = "UPDATE items SET portions=portions-$olQty WHERE portions>0 AND id=$olItemId";
                $sql32 = "UPDATE items SET portions=IF(portions>=$olQty,  portions-$olQty, 0) WHERE portions>0 AND id=$olItemId";
                $conn->query($sql32);
                
            
                $remlnArrSize = sizeof($inParamsArr[1][$ord][7][$ol][10]);
                if($remlnArrSize>20){$remlnArrSize=2;}
              
                
                for ($remln=0; $remln< $remlnArrSize; $remln++){
                    $remlnId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][0]);
                    $remlnName = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][1]);
                    $remlnQty = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][2]);
                    $remlnQty = preg_replace( '/,/', '.', $remlnQty);
                    $remlnQty = str_replace(",",".",$remlnQty);
                    
                    $remlnPrice = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][3]);
                    $remlnPrice = preg_replace( '/,/', '.', $remlnPrice);
                    $remlnPrice = str_replace(",",".",$remlnPrice);
                
                    $remlnRemMultId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][4]);
                    $remlnRemarkId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][6]);
                    
                 
                    
                    if($remlnPrice=="_"){$remlnPrice="0";}
                    
                    if($remlnRemarkId==""){$remlnRemarkId="1";}
                    $sql40 = "INSERT INTO con_ol_remarks (qty,price,fk_remarkmults,fk_orderlines,fk_remarks,`name`) VALUES
                               ('$remlnQty','$remlnPrice','$remlnRemMultId','$olId','$remlnRemarkId','$remlnName')";
                    $conn->query($sql40);
                    
                    
                    $myDebugData = "###jDataIn  sql40 is:  ". $conn->real_escape_string($sql40);
                    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
                    $conn->query($mydebugsql);
                    
                    
                    $currTotal += floatval($remlnPrice);
                }//end fro $remln
            }//end for ol
        }//end for ord
        
        
        
        
        $OLinesArrSTR   = implode (",", $ordlnIDsArr);
        
        
        
        
        if( $SalesMode=="TAKEAWAY"){
            $sql50 = "INSERT INTO payments (dttm,fk_waiters,fk_accounts,parastatika_ids,ol_ids)
                        VALUES ('$currDttm','$ordwaiterId','$accId','','$OLinesArrSTR');";
            $conn->query($sql50);
            $NewPayId = $conn->insert_id;
            $sql55 = "INSERT INTO paymentlines (ammount,fk_payments,fk_paytypes) VALUES ('$currTotal','$NewPayId','1');";
            $conn->query($sql55);
        }
        
        
        
        
        
        
        
        //************************************
        
        
        //OK CHECK AND FIX STAGE -----------------------------------
        $CHECK_OrdersArr = array();
        $sql100 = "SELECT id,stage FROM orders WHERE fk_accounts='$accId'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
            array_push($CHECK_OrdersArr,$row100[0]);
        }
        $rs100->free();
        $CHECK_OrdersArrSize = sizeof($CHECK_OrdersArr);
        
        
        
        for ($ord=0; $ord< $CHECK_OrdersArrSize; $ord++){
            $newSTAGEorder  =  $newSTAGE;
            $CurrordId = $CHECK_OrdersArr[$ord];
            $sql20 = "SELECT count(id), min(stage) FROM `orderlines` WHERE fk_orders='$CurrordId'";
            $rs20 = $conn->query($sql20);
            while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
                $newSTAGEorder = $row20[1];
            }
            $rs20->free();
            
            $sql22 = "UPDATE `orders` SET stage='$newSTAGEorder' WHERE id='$CurrordId'";
            $conn->query($sql22);
            
            
        }//end for ord 2
        
        
        
        $newSTAGEaccount  =  $newSTAGE;
        $sql10 = "SELECT count(id),min(stage) from `orders` WHERE fk_accounts='$accId'";
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
            $newSTAGEaccount = $row10[1];
        }
        
        
        $rs10->free();
        
        $sql12 = "UPDATE `accounts` SET stage='$newSTAGEaccount' WHERE id='$accId'";
        $conn->query($sql12);
        
        
        
        
        //************************************
        
        $PRINT_DELIVERYNOTE = "0";
        if($SalesMode=="DELIVERY"){
            $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PRINT_DELIVERYNOTE';";
            $rs100 = $conn->query($sql100);
            while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_DELIVERYNOTE = $row100[1];     }
            $rs100->free();
        }
        
        
        
    
    //######################################################################## 
}//end IF OK TO GO
    
    
    
    
    
    
    $conn->close();
    
    //  GoMakeKitchenPrints($ordId);
    
    //send_debug_syslogFromNonSession("ORDER T:$currTotal   acc:$accId   W:$ordwaiterId   END");
    
    if($OK_TO_GO==1){
    
        $passedOredlinesArr= array();
        if($newSTAGE=="2" ||  ($newSTAGE=="1" && $accName!="DELIVERY") || ($newSTAGE=="3" && $accName=="TAKEAWAY")  ){
            $newParId = GoMakeParastatiko("-1",$ordId,$passedOredlinesArr);
            $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
            exec($PrintParastatikoCommand);
            usleep(500);
            //sleep(1);
        }
        
        
        
        $PrintKitchenPrintsCommand="php print_kitchen.php ".$ordId." > /dev/null &";
        if($INaccId!="-6"){     exec($PrintKitchenPrintsCommand);     }
        
        
        
        
        if($DebugON=="1"){
            $DebugTxt = "JDATAIN PRINT_DELIVERYNOTE:$PRINT_DELIVERYNOTE  PrintKitchenPrintsCommand:$PrintKitchenPrintsCommand ";
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        
        
        
        
        if($PRINT_DELIVERYNOTE=="1"){
            $PrintDeliveryNoteCommand="php print_deliverynote.php ".$ordId." 0 > /dev/null &";
            
            
            if($DebugON=="1"){
                $DebugTxt = "JDATAIN PRINT_DELIVERYNOTE:$PRINT_DELIVERYNOTE  PrintDeliveryNoteCommand:$PrintDeliveryNoteCommand ";
                $DebugTxt=  $conn->real_escape_string($DebugTxt);
                $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
                $conn->query($sql_debug);
            }
            
            
            
            exec($PrintDeliveryNoteCommand);
            
        }
        
       
        
        
    }//END IF OK TO GO 2
    
    
    
    
    
    
    
    $resultArr =  array();
    
    
    if($ordId!="-1"){
        $resultArr[0] = "SUCCESS";
    }else { $resultArr[0] = "ERROR";}
    
    if($OK_TO_GO==0){$resultArr[0] = "DOUBLECOMMAND";}
    
    $resultArr[1] = $ordId;
    $resultArr[2] = $InitOrderIdFromMobApp;
    $resultArr[3] = $accId;
    $resultArr[4] = $currTotal;
    $resultArr[5] = $OK_TO_GO;
    
    
    
    if($DebugON=="1"){
        $DebugTxt = "JDATAIN  001_10  New Order In id:$ordId   AccId:$accId   Par:$newParId   Tot:$currTotal";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    /*
     $resultArr[2] = $OLinesArrSTR;
     $resultArr[3] = $newParId;
     $resultArr[4] = $ordId;
     $resultArr[5] = $currTotal;
     */
    echo json_encode($resultArr);
}












































if ($ok == 1 && $param == "001_20"){     //ISSUE INVOICE  OR receipt
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $OLidsWorkedArray = array();
    
    
    
    
    
    $accId =  $conn->real_escape_string($inParamsArr[0][0]);
    $accName =  $conn->real_escape_string($inParamsArr[0][1]);
    $accStage =  $conn->real_escape_string($inParamsArr[0][2]);
    $accTblId =  $conn->real_escape_string($inParamsArr[0][4]);
    $currUSER_ID =  $conn->real_escape_string($inParamsArr[2]);
    if($accTblId=="-1"){$accTblId="1";}
    
    
    $inOrderDTTM =  $conn->real_escape_string($inParamsArr[0][3]);
    
    $OK_TO_GO=1;
    
    
    //************************************************  CHECK IF DOUBLE COMMAND  *******************
    $TestDttm = getCurrentMysqlDateTime();
    $TodayBeginDttm = getTodayBeginDttm();
    $DtDiffinSeconds="9999";
    $LastOrderDttm = $inOrderDTTM;
    $LastAccId = "-99";
    $LastTblId = "-99";
    $sqlCHECK = "SELECT '0', UNIX_TIMESTAMP('$TestDttm') - UNIX_TIMESTAMP(dttm) AS dtdiff, indttm, fk_accounts, fk_tables 
                   FROM comlog WHERE dttm> '$TodayBeginDttm' AND fk_tables=$accTblId  AND  `comm`='001_20' ORDER BY id DESC LIMIT 1;";
    
    
    $rsCHECK = $conn->query($sqlCHECK);
    while ($rowCHECK = $rsCHECK->fetch_array(MYSQLI_NUM)) {
        $DtDiffinSeconds = $rowCHECK[1];
        $LastOrderDttm = $rowCHECK[2];
        $LastAccId = $rowCHECK[3];
        $LastTblId = $rowCHECK[4];
    }
    $rsCHECK->free();
    
    if( ($LastOrderDttm == $inOrderDTTM) && $LastAccId==$accId && $LastTblId==$accTblId && $DtDiffinSeconds<20) {$OK_TO_GO = 0;} 
    
    //i(intval($DtDiffinSeconds)<10  && $accId != "-3"){ $OK_TO_GO = 0;}
    
    
    //************************************************  CHECK IF DOUBLE COMMAND  END  *******************
    
       
    
    $newSTAGE = "2";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='AUTO_PAYMENT';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        if($row100[1]=="1"){  $newSTAGE = "3"; }
    }
    $rs100->free();
    
    
    
    
    $ordId = "-1";
    $OrderArrSize = sizeof(($inParamsArr[1]));

    
    if($OK_TO_GO==1){
        
        
        
       // $DebugDataTxt = json_encode($inParamsArr);
       // //send_debug_syslogFromNonSession("001_20", $accId, $accTblId, "-99", $DebugDataTxt,$inOrderDTTM);
        
        
    
    
    for ($ord=0; $ord< $OrderArrSize; $ord++){
        $ordId =  $conn->real_escape_string($inParamsArr[1][$ord][0]);
        $ordwaiterId = $conn->real_escape_string($inParamsArr[1][$ord][3]);
        
        $ordlnArrSize = sizeof($inParamsArr[1][$ord][7]);
        for ($ol=0; $ol< $ordlnArrSize; $ol++){
            $olId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][0]);
            $olItemId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][1]);
            $olItemName =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][2]);
            $olQty =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][3]);
            
            $olQty = preg_replace( '/,/', '.', $olQty);
            $olQty = str_replace(",",".",$olQty);
            
            $olPrice =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][4]);
            
            $olPrice = preg_replace( '/,/', '.', $olPrice);
            $olPrice = str_replace(",",".",$olPrice);
            
            $olStage =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][5]);
            $olSrvorderId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][6]);
            $olPrlistId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][8]);
            
            $sql30 = "UPDATE orderlines SET qty='$olQty',price='$olPrice',fk_pricelists='$olPrlistId',stage='$newSTAGE' WHERE id='$olId'";
            $conn->query($sql30);
            
            
            $remlnArrSize = sizeof($inParamsArr[1][$ord][7][$ol][10]);
            for ($remln=0; $remln< $remlnArrSize; $remln++){
                $remlnId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][0]);
                $remlnName = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][1]);
                $remlnQty = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][2]);
                
                $remlnQty = preg_replace( '/,/', '.', $remlnQty);
                $remlnQty = str_replace(",",".",$remlnQty);
                
                $remlnPrice = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][3]);
                $remlnPrice = preg_replace( '/,/', '.', $remlnPrice);
                $remlnPrice =  str_replace(",",".",$remlnPrice);
                $remlnRemMultId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][4]);
                $remlnRemarkId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][6]);
                $sql40 = "UPDATE con_ol_remarks SET qty='$remlnQty',price='$remlnPrice'  WHERE id='$remlnId'";
                $conn->query($sql40);
            }//end fro $remln
            if($olId!=""){
                array_push($OLidsWorkedArray,$olId);
            }
        }//end for ol
        
        
        $sql222 = "UPDATE orders SET stage='$newSTAGE',fk_waiters='$ordwaiterId' WHERE id=$ordId";
        $conn->query($sql222);
        

    }//end for ord
    $sql233 = "UPDATE `accounts` SET stage='$newSTAGE' WHERE id='$accId'";
    $conn->query($sql233);
    
    

    
    //************************************
    
    
    //OK CHECK AND FIX STAGE -----------------------------------
    $CHECK_OrdersArr = array();
    $sql100 = "SELECT id,stage FROM orders WHERE fk_accounts='$accId'";
    
       
    
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        array_push($CHECK_OrdersArr,$row100[0]);
    }
    $rs100->free();
    $CHECK_OrdersArrSize = sizeof($CHECK_OrdersArr);
    
    
    
    for ($ord=0; $ord< $CHECK_OrdersArrSize; $ord++){
        $newSTAGEorder  =  $newSTAGE;
        $CurrordId = $CHECK_OrdersArr[$ord];
        $sql20 = "SELECT count(id), min(stage) FROM `orderlines` WHERE fk_orders='$CurrordId'";
        
              
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $newSTAGEorder = $row20[1];
        }
        $rs20->free();
        
        $sql22 = "UPDATE `orders` SET stage='$newSTAGEorder' WHERE id='$CurrordId'";
        
      
        
       $conn->query($sql22);
        
        
    }//end for ord 2
    
    
    
    $newSTAGEaccount  =  $newSTAGE;
    $sql10 = "SELECT count(id),min(stage) from `orders` WHERE fk_accounts='$accId'";
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $newSTAGEaccount = $row10[1];
    }
    
    
    $rs10->free();
    
    }

    
    
    
    
    //************************************
   
    
    
    $conn->close();
    
    
    if($OK_TO_GO==1){
        $newParId = GoMakeParastatiko("-1","-1",$OLidsWorkedArray);
        $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
        exec($PrintParastatikoCommand);
    }
    
    
    
    //send_debug_syslogFromNonSession("PARAST:$newParId   acc:$accId   W:$ordwaiterId   END");
    
    //send_debug_syslogFromNonSession("001_20 Issue waiter:$ordwaiterId   AccId:$accId   Par:$newParId  ", 5 );
    
    
    
    if($OK_TO_GO==1 && $iHostURL!="0.0.0.0"){

        //$OLinesToPrinCOMMAdataArr = implode(',', $OLidsWorkedArray);
        $PrintToIHOSTCommand="php print_ihost.php  1000  $accId  $newParId  0 > /dev/null &";
        exec($PrintToIHOSTCommand);
      
    }
               
    
    
    
    
    
    
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    // $resultArr[1] = $sql10;
    // $resultArr[2] = $sql20;
    // $resultArr[3] = $sql30;
    // $resultArr[4] = $sql40;
    //$resultArr[5] = $newParId;
    // $resultArr[6] = $OLidsWorkedArray;
    echo json_encode($resultArr);
    
}








































if ($ok == 1 && $param == "001_20a"){     //print preview INVOICE  OR receipt
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $OLidsWorkedArray = array();
    
        
    $accId =  $conn->real_escape_string($inParamsArr[0][0]);
    $accName =  $conn->real_escape_string($inParamsArr[0][1]);
    $accStage =  $conn->real_escape_string($inParamsArr[0][2]);
    $accTblId =  $conn->real_escape_string($inParamsArr[0][4]);
    $currUSER_ID =  $conn->real_escape_string($inParamsArr[2]);
    if($accTblId=="-1"){$accTblId="1";}
    
    
    //send_debug_syslogFromNonSession("jdatain 001_20a ============ accId:$accId  accTblId:$accTblId ");
    
    $PRINT_ZEROLINES = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'PRINT_ZEROLINES'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_ZEROLINES = $row100[1];     }
    $rs100->free();
    
    
    
    
    
    $outText  = "\n";
    
    $LOGO_ONPRINTS = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'LOGO_ONPRINTS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $LOGO_ONPRINTS = $row100[1];     }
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
    $outText  .= 'BILL REPORT'."\n";
    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= '------------------------------------------'."\n";
    
    
    $outText  .= chr(27).chr(33).chr(16);
    $outText  .= fixUTF8StringFor437Printer("Τραπεζι: "). sprintf("%-31s",fixUTF8StringFor437Printer($accName))."\n";
    $outText  .= chr(27).chr(33).chr(0);
    
    
    //ITEMS DATA ----------------------------------------------------
    $outText  .= '------------------------------------------'."\n";
    $outText  .= 'ΕΙΔΟΣ               ΠΟΣ     ΑΞΙΑ       ΦΠΑ'."\n";
    $outText  .= '------------------------------------------'."\n";
    
    $CurrTotal = 0;
     
    
    $ordId = "-1";
    $OrderArrSize = sizeof(($inParamsArr[1]));
    
    //send_debug_syslogFromNonSession("jdatain 001_20a  OrderArrSize:$OrderArrSize ");
    
    
    
    for ($ord=0; $ord< $OrderArrSize; $ord++){
        $ordId =  $conn->real_escape_string($inParamsArr[1][$ord][0]);
        $ordwaiterId = $conn->real_escape_string($inParamsArr[1][$ord][3]);
        
        $ordlnArrSize = sizeof($inParamsArr[1][$ord][7]);
        for ($ol=0; $ol< $ordlnArrSize; $ol++){
            $olId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][0]);
            $olItemId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][1]);
            $olItemName =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][2]);
            $olQty =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][3]);
            
            $olQty = preg_replace( '/,/', '.', $olQty);
            $olQty = str_replace(",",".",$olQty);
            
            $olPrice =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][4]);
            
            $olPrice = preg_replace( '/,/', '.', $olPrice);
            $olPrice = str_replace(",",".",$olPrice);
            
            $olStage =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][5]);
            $olSrvorderId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][6]);
            $olPrlistId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][8]);
            
          
          
            $outText  .=  sprintf("%-18s",fixUTF8StringFor437Printer($olItemName)) ." ".  sprintf("%7.3f", $olQty)." ";
            $outText  .= sprintf("%6.2f", $olPrice) ."  ";
            $outText  .= "\n";
            $CurrTotal += floatval($olPrice);
            
            
            
            
            $remlnArrSize = sizeof($inParamsArr[1][$ord][7][$ol][10]);
            for ($remln=0; $remln< $remlnArrSize; $remln++){
                $remlnId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][0]);
                $remlnName = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][1]);
                $remlnQty = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][2]);
                
                $remlnQty = preg_replace( '/,/', '.', $remlnQty);
                $remlnQty = str_replace(",",".",$remlnQty);
                
                $remlnPrice = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][3]);
                $remlnPrice = preg_replace( '/,/', '.', $remlnPrice);
                $remlnPrice =  str_replace(",",".",$remlnPrice);
                $remlnRemMultId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][4]);
                $remlnRemarkId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][6]);
              
                if($PRINT_ZEROLINES=="1"){
                    $outText  .=  sprintf("%-18s",fixUTF8StringFor437Printer($remlnName)) ." ".  sprintf("%7.3f", $remlnQty)." ";
                    $outText  .= sprintf("%6.2f", $remlnPrice) ."  ";
                    $outText  .= "\n";
                    $CurrTotal += floatval($remlnPrice);
                }
                
                if($PRINT_ZEROLINES=="0" && $remlnPrice>0){
                    $outText  .=  sprintf("%-18s",fixUTF8StringFor437Printer($remlnName)) ." ".  sprintf("%7.3f", $remlnQty)." ";
                    $outText  .= sprintf("%6.2f", $remlnPrice) ."  ";
                    $outText  .= "\n";
                    $CurrTotal += floatval($remlnPrice);
                }
                
                
                
                
                
                
            }//end fro $remln
            if($olId!=""){
                array_push($OLidsWorkedArray,$olId);
            }
        }//end for ol
        
        
        
    }//end for ord
   
   
    
    //Totals Part -------------------------------------------------------------------------
    
    $outText  .= '------------------------------------------'."\n";
    $outText  .= chr(27).chr(33).chr(16);
    $outText  .= fixUTF8StringFor437Printer("Total:").":               ".sprintf("%6.2f", $CurrTotal)."\n";
    $outText  .= chr(27).chr(33).chr(0);
    
    
    
    $outText  .= '------------------------------------------'."\n";
    
    
    
    //************************************
    $ANALYSIFPA_ONLIANIKI = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'ANALYSIFPA_ONLIANIKI'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ANALYSIFPA_ONLIANIKI = $row100[1];     }
    $rs100->free();
    
    
    
    // Analysi FPA Part -------------------------------------------------------------------------
    if($ANALYSIFPA_ONLIANIKI=="1"){
        
        
        $OLinesCommaData = implode (",", $OLidsWorkedArray);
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
            
        
            
            $rs32 = $conn->query($sql32);
            while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
                $anFpaArr[$f][3] = round(floatval($row32[1]),2);
            }
            $rs32->free();
            
            $sql33 = " SELECT COUNT(t10.id), IFNULL(SUM(t10.price),'0') FROM con_ol_remarks t10 LEFT JOIN orderlines t1 ON t10.fk_orderlines=t1.id
                    LEFT JOIN items t2 ON t1.fk_items=t2.id
                    LEFT JOIN itemprices t3 ON (t3.fk_items=t2.id    AND  t1.fk_pricelists=t3.fk_pricelists)
                    WHERE t1.id IN($OLinesCommaData)  AND t3.fk_vat=$currVatId;";
           
            
            $rs33 = $conn->query($sql33);
            while ($row33 = $rs33->fetch_array(MYSQLI_NUM)) {
                $anFpaArr[$f][3] += round(floatval($row33[1]),2);
            }
            $rs33->free();
            
            
            $anFpaArr[$f][1] =  round( ($anFpaArr[$f][3] / ((100+ $anFpaArr[$f][0])/100)  ) , 2);
            //$anFpaArr[$f][1] =  round( ($anFpaArr[$f][3] * $anFpaArr[$f][0]/100) , 2);
            $anFpaArr[$f][2] =  $anFpaArr[$f][3] - $anFpaArr[$f][1];
           
            if(floatval($anFpaArr[$f][3])>0){
                
                $outText  .= sprintf("%5.1f",  $anFpaArr[$f][0]) ."%" ;
                $outText  .= sprintf("%8.2f",  $anFpaArr[$f][1]) ."  ";
                $outText  .= sprintf("%8.2f",  $anFpaArr[$f][2]) ."  ";
                $outText  .= sprintf("%8.2f",  $anFpaArr[$f][3]) ."  ";
                $outText  .= "\n";
            }
            
            //round(153.751, 2);
            
        }
        
        
        $outText  .= '------------------------------------------'."\n";
        
    }
    
    
    
    //************************************
    
    
   
 
   
    
 
       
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
    
    $conn->close();
    
    send_debug_syslogFromNonSession("jdatain 001_20a  address:$address     outText:$outText ");
   
    sleep(1);
    if($address!="" && $address!="0.0.0.0"){
        try {
            $sock = socket_create(AF_INET, SOCK_STREAM, 0);
            socket_connect($sock , $address , $port);
            $message = $newStr4;
            socket_send ( $sock , $message , mb_strlen($message) , 0);
            socket_close($sock);
        } catch (Exception $e) {
            $debugTxt = "SOCKET PROBLEM_>   ".$e->getMessage() . "\n";
        }
    }
    
    
    
    //send_debug_syslogFromNonSession("001_20a Preview  AccName:$accName   Tot:$CurrTotal   ", 5 );
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
    
}



































if ($ok == 1 && $param == "001_22"){     //MASS ISSUE INVOICE  OR receipt   FROM INSIDE OR DELIVERY
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $DebugON=="1";
    
    if($DebugON=="1"){
        $DebugTxt = "JDATAIN ======    param:$param  BEGIN =========================================    ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    
    
    $currDttm = getCurrentMysqlDateTime();
    $TodayBeginDttm = getTodayBeginDttm();
    
    $postFLT =  $conn->real_escape_string($inParamsArr[1]);
    if($postFLT==""){$postFLT="%";}
    
    $inAccIdsArr =array();
    $inAccIdsArr = $inParamsArr[2];
    
    
    $newWaiterID =  $conn->real_escape_string($inParamsArr[3]);
    
    
   // $DebugDataTxt = json_encode($inParamsArr);
    ////send_debug_syslogFromNonSession("001_22", "-99", "-99", $newWaiterID, $DebugDataTxt);
    
    
    
    
    $newSTAGE = "2";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='AUTO_PAYMENT';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        if($row100[1]=="1"){  $newSTAGE = "3";  $newPayType= "1";}
    }
    $rs100->free();
    
    
    
    
    
    $openAccountsIdsArr = array();
    $sql10 = "SELECT t1.id,t1.`name` FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id
                WHERE t1.dttm>='$TodayBeginDttm' AND t1.stage='1' AND t2.fk_posts LIKE '$postFLT'";
    
    $isDelivery = "0";
    if($postFLT=="-2"){
        //DELIVERY
        $newSTAGE = "3";
        
        $isDelivery="1";
        
        $inAccIdsArrSTR = implode (",", $inAccIdsArr);
        $sql10 = "SELECT t1.id,t1.`name` FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id
                WHERE t1.dttm>='$TodayBeginDttm' AND t1.stage='1' AND t1.id IN ($inAccIdsArrSTR)";
        
        $newPayType = "1";
        $sql11="SELECT id,`name` FROM paytypes WHERE cashcardcredit='3'";
        $rs11 = $conn->query($sql11);
        while ($row11 = $rs11->fetch_array(MYSQLI_NUM)) {
            $newPayType= $row11[0];
        }
        $rs11->free();
        
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($openAccountsIdsArr, $row10[0]);
    }
    $rs10->free();
    
    
    
    
    $PRINT_DELIVERYNOTE_END = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PRINT_ENDDELIVERYNOTE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_DELIVERYNOTE_END = $row100[1];     }
    $rs100->free();
    
    
    
    
    
    $OLidsWorkedArray = array();
    $openAccountsIdsArrSize = sizeof($openAccountsIdsArr);
    for ($acc=0; $acc< $openAccountsIdsArrSize; $acc++){
        $currAccId =  $openAccountsIdsArr[$acc];
        $OLidsWorkedArray[$acc] = array();
        $OrderIdArr = array();
        
        $currTotal = 0;
        $currWaiterId = $newWaiterID;
        
        $sql20 = "SELECT id,dttm,fk_waiters FROM `orders` WHERE fk_accounts='$currAccId' AND stage='1'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            array_push($OrderIdArr, $row20[0]);
            if($currWaiterId=="" || $currWaiterId<1){
                $currWaiterId =  $row20[2];
            }
           
        }
        $rs20->free();
        
        
        $OrderIdArrSize = sizeof($OrderIdArr);
        for ($ord=0; $ord< $OrderIdArrSize; $ord++){
            $ordId =  $OrderIdArr[$ord];
            
            $sql25 = "SELECT id,stage,price FROM orderlines WHERE fk_orders='$ordId' AND stage='1'";
            $rs25 = $conn->query($sql25);
            while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
                array_push(($OLidsWorkedArray[$acc]), $row25[0]);
                $currTotal += floatval($row25[2]);
            }
            $rs25->free();
            
            
            $OLinesArrSTR = implode($OLidsWorkedArray[$acc]);
            $sql26 = "SELECT SUM(price),count(id) FROM con_ol_remarks WHERE fk_orderlines IN($OLinesArrSTR)";
            $rs26 = $conn->query($sql26);
            while ($row26 = $rs26->fetch_array(MYSQLI_NUM)) {
                $currTotal += floatval($row26[0]);
            }
            $rs26->free();
            
            
            if($newSTAGE=="3"){
                $sql50 = "INSERT INTO payments (dttm,fk_waiters,fk_accounts,parastatika_ids,ol_ids)
                    VALUES ('$currDttm','$currWaiterId','$currAccId','','$OLinesArrSTR');";
                $conn->query($sql50);
                $NewPayId = $conn->insert_id;
                $sql55 = "INSERT INTO paymentlines (ammount,fk_payments,fk_paytypes) VALUES ('$currTotal','$NewPayId','$newPayType');";
                $conn->query($sql55);
            }
            
            
            
            
            
            $sql30 = "UPDATE orderlines SET stage='$newSTAGE' WHERE fk_orders='$ordId' AND stage='1'";
            $conn->query($sql30);
            
            $sql32 = "UPDATE `orders` SET stage='$newSTAGE',fk_waiters='$currWaiterId' WHERE id='$ordId' AND stage='1' ";
            $conn->query($sql32);
            
            
            
            
            
            
            /*
             $newSTAGEorder  =  $newSTAGE;
             $sql35 = "SELECT count(id), min(stage) FROM `orderlines` WHERE fk_orders='$ordId'";
             $rs35 = $conn->query($sql35);
             while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
             $newSTAGEorder = $row35[1];
             }
             $rs35->free();
             
             $sql40 = "UPDATE `orders` SET stage='$newSTAGEorder' WHERE id='$ordId'";
             $conn->query($sql40);
             */
            
        }//end for ord
        
        
        $sql46= "UPDATE accounts SET stage='$newSTAGE' WHERE id='$currAccId' AND stage='1'";
        $conn->query($sql46);
        
        
        /*
         $newSTAGEaccount  =  $newSTAGE;
         $sql50 = "SELECT count(id),min(stage) from `orders` WHERE fk_accounts='$currAccId'";
         $rs50 = $conn->query($sql50);
         while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
         $newSTAGEaccount = $row50[1];
         }
         $rs50->free();
         
         $sql52 = "UPDATE `accounts` SET stage='$newSTAGEaccount' WHERE id='$currAccId'";
         $conn->query($sql52);
         */
        
        
        
        //********-----------**************-------------**************-------------***********----------********
        
        
        //OK CHECK AND FIX STAGE -----------------------------------
        $CHECK_OrdersArr = array();
        $sql100 = "SELECT id,stage FROM orders WHERE fk_accounts='$currAccId'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
            array_push($CHECK_OrdersArr,$row100[0]);
        }
        $rs100->free();
        $CHECK_OrdersArrSize = sizeof($CHECK_OrdersArr);
        
        
        
        for ($ord=0; $ord< $CHECK_OrdersArrSize; $ord++){
            $newSTAGEorder  =  $newSTAGE;
            $CurrordId = $CHECK_OrdersArr[$ord];
            $sql20 = "SELECT count(id), min(stage) FROM `orderlines` WHERE fk_orders='$CurrordId'";
            $rs20 = $conn->query($sql20);
            while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
                $newSTAGEorder = $row20[1];
            }
            $rs20->free();
            
            $sql22 = "UPDATE `orders` SET stage='$newSTAGEorder' WHERE id='$CurrordId'";
            $conn->query($sql22);
            /*
             //DEBUG---------------------
             $inData = "DEBUG sql20:$sql20    sql22:$sql22   newSTAGEorder:$newSTAGEorder       ";
             $myDebugData = "001_20    inParams:  ".  $conn->real_escape_string($inData);
             $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
             $conn->query($mydebugsql);
             */
            
        }//end for ord 2
        
        
        
        $newSTAGEaccount  =  $newSTAGE;
        $sql10 = "SELECT count(id),min(stage) from `orders` WHERE fk_accounts='$currAccId'";
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
            $newSTAGEaccount = $row10[1];
        }
        
        
        $rs10->free();
        
        $sql12 = "UPDATE `accounts` SET stage='$newSTAGEaccount' WHERE id='$accId'";
        $conn->query($sql12);
        
        /*
         //DEBUG---------------------
         $inData = "DEBUG  sql10:$sql10  sql12:$sql12      newSTAGEaccount:$newSTAGEaccount       ";
         $myDebugData = "001_20    inParams:  ".  $conn->real_escape_string($inData);
         $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
         $conn->query($mydebugsql);
         */
        

        
    }//end for acc  1
    

    $conn->close();
    
    
    
    for ($acc=0; $acc< $openAccountsIdsArrSize; $acc++){
        $newParId = GoMakeParastatiko("-1","-1",$OLidsWorkedArray[$acc]);
        $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
        usleep(1500000);
        exec($PrintParastatikoCommand);
   
    }
    
    for ($acc=0; $acc< $openAccountsIdsArrSize; $acc++){
        $currAccId =  $openAccountsIdsArr[$acc];
        if($PRINT_DELIVERYNOTE_END=="1"  && $isDelivery=="1"){
            $PrintDeliveryNoteCommand="php print_deliverynote.php 0 ".$currAccId." > /dev/null &";
            exec($PrintDeliveryNoteCommand);
        }
        
    }
    
    
    
    
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $OLidsWorkedArray;
    $resultArr[2] = $openAccountsIdsArr;
    echo json_encode($resultArr);
    
}































if ($ok == 1 && $param == "001_30"){     //GET PAYED
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $OLidsWorkedArray = array();
    
    $accId =  $conn->real_escape_string($inParamsArr[0][0]);
    $accName =  $conn->real_escape_string($inParamsArr[0][1]);
    $accStage =  $conn->real_escape_string($inParamsArr[0][2]);
    $accTblId =  $conn->real_escape_string($inParamsArr[0][4]);
    $currUSER_ID =  $conn->real_escape_string($inParamsArr[2]);
    if($accTblId=="-1"){$accTblId="1";}
    
    $payWaiterId = $conn->real_escape_string($inParamsArr[0][5]);
    //if($payWaiterId=="NONE"){  $payWaiterId = $conn->real_escape_string($inParamsArr[0][3]);}
    
    $inOrderDTTM =  $conn->real_escape_string($inParamsArr[0][3]);
    $OK_TO_GO=1;
    
    $customerId =  $conn->real_escape_string($inParamsArr[0][8]);
    
    
    
    
    
    //************************************************  CHECK IF DOUBLE COMMAND  *******************
    $TestDttm = getCurrentMysqlDateTime();
    $TodayBeginDttm = getTodayBeginDttm();
    $LastOrderDttm = $inOrderDTTM;
    $LastAccId = "-99";
    $LastTblId = "-99";
    $DtDiffinSeconds="9999";
    $sqlCHECK = "SELECT '0', UNIX_TIMESTAMP('$TestDttm') - UNIX_TIMESTAMP(dttm) AS dtdiff, indttm, fk_accounts, fk_tables 
                   FROM comlog WHERE dttm> '$TodayBeginDttm' AND fk_tables=$accTblId  AND  `comm`='001_30' ORDER BY id DESC LIMIT 1;";
    
    
    $rsCHECK = $conn->query($sqlCHECK);
    while ($rowCHECK = $rsCHECK->fetch_array(MYSQLI_NUM)) {
        $DtDiffinSeconds = $rowCHECK[1];
    }
    $rsCHECK->free();
    // if(intval($DtDiffinSeconds)<10  && $accId != "-3"){ $OK_TO_GO = 0;}
    if( ($LastOrderDttm == $inOrderDTTM) && $LastAccId==$accId && $LastTblId==$accTblId && $DtDiffinSeconds<20) {$OK_TO_GO = 0;} 
    
    
 
    
    //************************************************  CHECK IF DOUBLE COMMAND  END  *******************
    
  
    $DELTABLEDATA_ONPAY = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'DELTABLE_ONPAY'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DELTABLEDATA_ONPAY = $row100[1];     }
    $rs100->free();
    
    
    
    
    if($OK_TO_GO==1){
    
   // $DebugDataTxt = json_encode($inParamsArr);
    ////send_debug_syslogFromNonSession("001_30", $accId, $accTblId, $payWaiterId, $DebugDataTxt);
    
    
    $newSTAGE = "3";
    
    $ordwaiterId = "-1";
    $ordId = "-1";
    $OrderArrSize = sizeof($inParamsArr[1]);
    for ($ord=0; $ord< $OrderArrSize; $ord++){
        $ordId =  $conn->real_escape_string($inParamsArr[1][$ord][0]);
        $ordwaiterId = $conn->real_escape_string($inParamsArr[1][$ord][3]);
        
        $ordlnArrSize = sizeof($inParamsArr[1][$ord][7]);
   
        
        for ($ol=0; $ol< $ordlnArrSize; $ol++){
            $MYolId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][0]);
            $olItemId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][1]);
            $olItemName =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][2]);
            $olQty =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][3]);
            $olPrice =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][4]);
            
            $olPrice = preg_replace( '/,/', '.', $olPrice);
            $olPrice = str_replace(",",".",$olPrice);
            
            $olStage =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][5]);
            $olSrvorderId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][6]);
            $olPrlistId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][8]);
            
            
            
            if($DELTABLEDATA_ONPAY=="0"){
                $sql30 = "UPDATE orderlines SET stage='$newSTAGE' WHERE id='$MYolId'";
            }else{
                $sql30 = "DELETE FROM orderlines  WHERE id='$MYolId'";
            }
            $conn->query($sql30);

            array_push($OLidsWorkedArray,$MYolId);
        }//end for ol
        
    }//end for ord
    
    //*****************************
    
    
    //OK CHECK AND FIX STAGE -----------------------------------
    $CHECK_OrdersArr = array();
    $sql100 = "SELECT id,stage FROM orders WHERE fk_accounts='$accId'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        array_push($CHECK_OrdersArr,$row100[0]);
    }
    $rs100->free();
    $CHECK_OrdersArrSize = sizeof($CHECK_OrdersArr);
    
    
    
    for ($ord=0; $ord< $CHECK_OrdersArrSize; $ord++){
        $newSTAGEorder  =  $newSTAGE;
        $CurrordId = $CHECK_OrdersArr[$ord];
        $sql20 = "SELECT count(id), min(stage) FROM `orderlines` WHERE fk_orders='$CurrordId'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $newSTAGEorder = $row20[1];
        }
        $rs20->free();
        
        $sql22 = "UPDATE `orders` SET stage='$newSTAGEorder' WHERE id='$CurrordId'";
        $conn->query($sql22);
  
    }//end for ord 2
    
    
    
    $newSTAGEaccount  =  $newSTAGE;
    $sql10 = "SELECT count(id),min(stage) from `orders` WHERE fk_accounts='$accId'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $newSTAGEaccount = $row10[1];
    }
    
    $rs10->free();
    
    $sql12 = "UPDATE `accounts` SET stage='$newSTAGEaccount' WHERE id='$accId'";
    $conn->query($sql12);
    
     
    
    //********************************
    
    
    
    
    
    $olIds = implode(',', $OLidsWorkedArray);
    $sql50 = "INSERT INTO payments (dttm,fk_waiters,fk_accounts,parastatika_ids,ol_ids,fk_customers)  VALUES ('$currDttm','$payWaiterId','$accId','','$olIds','$customerId');";
    $conn->query($sql50);
    $NewPayId2 = $conn->insert_id;
    
 
  
    
    $PayArrSize = sizeof($inParamsArr[3]);
    $CustKiniseisArrIds = array();
    for ($p=0; $p< $PayArrSize; $p++){
        $payTypeId = $inParamsArr[3][$p][0];
        $payTypeVal = $inParamsArr[3][$p][3];
        
        
        if($payTypeVal>0){
            
           // send_debug_syslogFromNonSession($payTypeId." - ". $payTypeVal,"pay");
            //send_debug_syslogFromNonSession("PAY:$payTypeId   V:$payTypeVal   acc:$accId      W:$payWaiterId   END",5);
            
            $payTypeVal = preg_replace( '/,/', '.', $payTypeVal);
            $payTypeVal = str_replace(",",".",$payTypeVal);
            $payTypeValFloat = floatval($payTypeVal);
            
            
            
            $CustKintypeId="1";
            $sql200 = "SELECT id,custkintype FROM paytypes WHERE id='$payTypeId'";
            $rs200 = $conn->query($sql200);
            while ($row200 = $rs200->fetch_array(MYSQLI_NUM)) {
                $CustKintypeId = $row200[1];
            }
            $rs200->free();
            
            
            if($CustKintypeId!="1"){
                
                $currRemarks = "RSYSTEM_CHARGE dttm:$currDttm    ITEMS: ";
                $sql54="SELECT  t1.id,ROUND(t1.qty,0),LEFT(t2.`name`,12)  FROM orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id WHERE t1.id IN ($olIds);";
                $rs54 = $conn->query($sql54); 
                while ($row54 = $rs54->fetch_array(MYSQLI_NUM)) {
                    $currRemarks .= $row54[1]."x".$row54[2].", ";
                }
                $rs54->free();
                
                $myAitiologia = "CHARGE Table: $accName";
                //$myRemarks = "RSYSTEM_CHARGE dttm:$currDttm   ktype:$CustKintypeId    ammount:$payTypeValFloat   wId:$payWaiterId   accId:$accId    olIds:$olIds";
                $sql56 = "INSERT INTO cust_kiniseis (dttm,fk_customers,fk_cust_kintypes,aitiologia,ammount,remarks,fk_parastatika,fk_paytypes)
                             VALUES ('$currDttm','$customerId','$CustKintypeId','$myAitiologia','$payTypeValFloat','$currRemarks','$NewPayId2','-1')";
                $conn->query($sql56); 
                $currCKid = $conn->insert_id;
                array_push($CustKiniseisArrIds,$currCKid);
               
               
            }
            
            
            if($DELTABLEDATA_ONPAY=="0"){
                $sql55 = "INSERT INTO paymentlines (ammount,fk_payments,fk_paytypes)  VALUES ('$payTypeValFloat','$NewPayId2','$payTypeId');";
                $conn->query($sql55);
               
            }
            
            
            
            
            
        }
        
    }
    }//end if ok to goto 
    
    
    
    /*

    //OK Sync UP If nessecary
    $SyncDataArr = array();
    $CustDataArr = array();
    $MASTERURL_HOSTNAME = "0.0.0.0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'POSOFFLINE_MASTERURL'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $MASTERURL_HOSTNAME = $row100[1];     }
    $rs100->free();
    
    
    if($MASTERURL_HOSTNAME != "0.0.0.0"){
       
        $sql120 = "SELECT id,`name`,remarks,person,profession,address,`area`,city,afm,doy,tomobiles FROM customers WHERE id='$customerId'";
        $rs120 = $conn->query($sql120);
        while ($row120 = $rs120->fetch_array(MYSQLI_NUM)) {
            $CustDataArr = $row120;
        }
        $rs120->free();
        
        $CustKiniseisArrIdsSTR = implode(',', $CustKiniseisArrIds);
        $sql110 = "SELECT id,dttm,fk_customers,fk_cust_kintypes,aitiologia,ammount,remarks,fk_parastatika,fk_paytypes FROM cust_kiniseis WHERE id IN ($CustKiniseisArrIdsSTR)" ;
        $rs110 = $conn->query($sql110);
        while ($row110 = $rs110->fetch_array(MYSQLI_NUM)) {
            array_push($SyncDataArr, $row110);
        }
        $rs110->free();
        
        send_debug_syslogFromNonSession("jdatain 001_30  sql110: $sql110 ");
        
    }//end If ($MASTERURL_HOSTNAME != "0.0.0.0")
    
    */
    
    
    $conn->close();
    
    
    //SyncDataToMasterSrv++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    
   /*
    if($MASTERURL_HOSTNAME != "0.0.0.0"){
        
        send_debug_syslogFromNonSession("jdatain SyncDataToMasterSrv Begin to ".$MASTERURL_HOSTNAME);
        
        try {
            
            $sdata = array(
                'param' => 'JDataIn_CustKinSyncUP',
                'MasterData' => $CustDataArr,
                'DetailData' => $SyncDataArr
            );
            
            $currURL = 'http://'.$MASTERURL_HOSTNAME.'/syncExtData.php';
            $ch = curl_init($currURL);
            $jsonDataEncoded = json_encode($sdata);
            
            send_debug_syslogFromNonSession("jdatain SyncDataToMasterSrv jsonDataEncoded: ".$jsonDataEncoded);
            
           // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
           // curl_setopt($ch, CURLINFO_HEADER_OUT, true);
           // curl_setopt($ch, CURLOPT_POST, true);
           
            
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $sresult = curl_exec($ch);
            if(curl_errno($ch)){
                $DebugJSONtxt = "JSON: ";
                $DebugJSONtxt .= curl_error($ch);
                send_debug_syslogFromNonSession($DebugJSONtxt);
            }
            
            
            curl_close($ch);
            
        }
        catch(Exception $e) {
           // echo 'Message: ' .$e->getMessage();
            $DebugTxt = $e->getMessage();
            send_debug_syslogFromNonSession($DebugTxt);
        }
    
    }//end If ($MASTERURL_HOSTNAME != "0.0.0.0") No2
    */
    
     
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
   // $resultArr[1] = $sql10;
   // $resultArr[2] = $sql20;
   // $resultArr[3] = $sql30;
   // $resultArr[4] = $sql40;
   // $resultArr[5] = $sql50;
   // $resultArr[5] = $sql55;
   // $resultArr[6] = $OLidsWorkedArray;
    echo json_encode($resultArr);
    
}





























if ($ok == 1 && $param == "001_32"){     //MASS PAY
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
    
    $postFLT =  $conn->real_escape_string($inParamsArr[0][1]);
    if($postFLT==""){$postFLT="%";}
    
    $DebugDataTxt = json_encode($inParamsArr);
    ////send_debug_syslogFromNonSession("001_32", "-99", "-99", "-99", $DebugDataTxt);
    
    $newSTAGE = "3";
    
    
    
    $openAccountsIdsArr = array();
    $sql10 = "SELECT t1.id,t1.`name`,t1.fk_customers FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id
                WHERE t1.dttm>='$TodayBeginDttm' AND t1.stage='2' AND t2.fk_posts LIKE '$postFLT'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($openAccountsIdsArr, $row10);
    }
    $rs10->free();
    
    
    
    $OLidsWorkedArray = array();
    $openAccountsIdsArrSize = sizeof($openAccountsIdsArr);
    for ($acc=0; $acc< $openAccountsIdsArrSize; $acc++){
        $ordwaiterId="-1";
      
        $currAccTotal = 0;
        $currAccId =  $openAccountsIdsArr[$acc][0];
        $currCustomerId = $openAccountsIdsArr[$acc][2];
        $OLidsWorkedArray[$acc] = array();
        $OrderIdArr = array();
        $sql20 = "SELECT id,dttm,fk_waiters FROM `orders` WHERE fk_accounts='$currAccId' AND stage='2'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            array_push($OrderIdArr, $row20[0]);
            $ordwaiterId = $row20[2];
        }
        $rs20->free();
        
        
        $OrderIdArrSize = sizeof($OrderIdArr);
        for ($ord=0; $ord< $OrderIdArrSize; $ord++){
            $ordId =  $OrderIdArr[$ord];
            
            $sql25 = "SELECT id,price FROM orderlines WHERE fk_orders='$ordId' AND stage='2'";
            $rs25 = $conn->query($sql25);
            while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
                array_push(($OLidsWorkedArray[$acc]), $row25[0]);
                $currAccTotal += floatval($row25[1]);
                
            }
            $rs25->free();
            
            $sql27="SELECT IFNULL(SUM(price),'0'),count(id) FROM con_ol_remarks WHERE fk_orderlines IN(SELECT id FROM orderlines WHERE fk_orders='$ordId' AND stage='2')";
            $rs27 = $conn->query($sql27);
            while ($row27 = $rs27->fetch_array(MYSQLI_NUM)) {
                $currAccTotal += floatval($row27[0]);
            }
            $rs27->free();
            
            
            $sql30 = "UPDATE orderlines SET stage='$newSTAGE' WHERE fk_orders='$ordId' AND stage='2'";
            $conn->query($sql30);
            
            $sql32 = "UPDATE `orders` SET stage='$newSTAGE' WHERE id='$ordId' AND stage='2' ";
            $conn->query($sql32);
            
            
            $newSTAGEorder  =  $newSTAGE;
            $sql35 = "SELECT count(id), min(stage) FROM `orderlines` WHERE fk_orders='$ordId'";
            $rs35 = $conn->query($sql35);
            while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
                $newSTAGEorder = $row35[1];
            }
            $rs35->free();
            
            $sql40 = "UPDATE `orders` SET stage='$newSTAGEorder' WHERE id='$ordId'";
            $conn->query($sql40);
            
            
        }//end for ord
        
        
        $sql46= "UPDATE accounts SET stage='$newSTAGE' WHERE id='$currAccId' AND stage='1'";
        $conn->query($sql46);
        
        
        
        $olIds = implode(',', $OLidsWorkedArray[$acc]);
        $sql55 = "INSERT INTO payments (dttm,fk_paytypes,fk_waiters,fk_accounts,ammount,parastatika_ids,ol_ids,fk_customers)
                    VALUES ('$currDttm','1','$ordwaiterId','$currAccId','$currAccTotal','','$olIds','$currCustomerId')";
        $conn->query($sql55);
        
        send_debug_syslogFromNonSession("PAY: $acc   V:$currAccTotal   acc:$currAccId      W:$ordwaiterId   currCustomerId:$currCustomerId    END");
        
        //++++++++++++++++++++++++++++++++++++
        
        //OK CHECK AND FIX STAGE -----------------------------------
        $CHECK_OrdersArr = array();
        $sql100 = "SELECT id,stage FROM orders WHERE fk_accounts='$currAccId'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
            array_push($CHECK_OrdersArr,$row100[0]);
        }
        $rs100->free();
        $CHECK_OrdersArrSize = sizeof($CHECK_OrdersArr);
        
        
        
        for ($ord=0; $ord< $CHECK_OrdersArrSize; $ord++){
            $newSTAGEorder  =  $newSTAGE;
            $CurrordId = $CHECK_OrdersArr[$ord];
            $sql20 = "SELECT count(id), min(stage) FROM `orderlines` WHERE fk_orders='$CurrordId'";
            $rs20 = $conn->query($sql20);
            while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
                $newSTAGEorder = $row20[1];
            }
            $rs20->free();
            
            $sql22 = "UPDATE `orders` SET stage='$newSTAGEorder' WHERE id='$CurrordId'";
            $conn->query($sql22);
           
            
        }//end for ord 2
        
        
        
        $newSTAGEaccount  =  $newSTAGE;
        $sql10 = "SELECT count(id),min(stage) from `orders` WHERE fk_accounts='$currAccId'";
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
            $newSTAGEaccount = $row10[1];
        }
        
        $rs10->free();
        
        $sql12 = "UPDATE `accounts` SET stage='$newSTAGEaccount' WHERE id='$accId'";
        $conn->query($sql12);
        
        //+++++++++++++++++++++++++++++++++++++
        
        
    }//end for acc  1
    
    
    
    
    
    $conn->close();
    
    
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    //$resultArr[1] = $OLidsWorkedArray;
    //$resultArr[2] = $sql55;
    // $resultArr[3] = $sql20;
    // $resultArr[4] = $sql25;
    // $resultArr[5] = $sql30;
    // $resultArr[6] = $sql40;
    echo json_encode($resultArr);
    
}










if ($ok == 1 && $param == "001_33"){     //TAKE AWAY PAYMENT   (ALTER CASH)
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    
    $currMode =  $conn->real_escape_string($inParamsArr[0]);     //-1  use account    -2   use payment id
    $accId =  $conn->real_escape_string($inParamsArr[1]);
    $currTotal =  $conn->real_escape_string($inParamsArr[2]);
    
    $currUSER_ID =  $conn->real_escape_string($inParamsArr[5]);
    
    $inDTTM = $currDttm;
    $payWaiterId = '-1';
    $customerId = '-1';
    $accName = '-1';
        
    $OLidsWorkedArray = array();
    $OK_TO_GO=1;
    
    $payId="-1";
    
    if($currMode=="-1"){
        $sql05= "SELECT id,dttm,fk_waiters FROM payments WHERE fk_accounts='$accId' ORDER BY id DESC LIMIT 1;";
        $rs05 = $conn->query($sql05);
        while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
            $payId = $row05[0];
            $inDTTM =  $row05[1];
            $payWaiterId =  $row05[2];
        }
        $rs05->free();
        
        $sql06 = "SELECT id,`name`,fk_customers FROM accounts WHERE id='$accId'";
        $rs06 = $conn->query($sql06);
        while ($row06 = $rs06->fetch_array(MYSQLI_NUM)) {
            $accName =  $row06[1];
            $customerId =  $row06[2];
        }
        $rs06->free();  
    }
    
   
    $sql09 = "UPDATE payments SET fk_customers='$customerId' WHERE id=$payId  ";
    $conn->query($sql09);
    
    $sql10 = "DELETE FROM paymentlines WHERE fk_payments='$payId'";
    $conn->query($sql10);
    
    
    
    $PayArrSize = sizeof($inParamsArr[3]);
    for ($x=0; $x< $PayArrSize; $x++){
        $currPayTypeId = $conn->real_escape_string(   $inParamsArr[3][$x][0]);
        $currPayTypeValue = $conn->real_escape_string($inParamsArr[3][$x][3]);
        
        $currPayTypeValue = preg_replace( '/,/', '.', $currPayTypeValue);
        $currPayTypeValue = str_replace(",",".",$currPayTypeValue);
        
        $CustKintypeId="1";
        $sql200 = "SELECT id,custkintype FROM paytypes WHERE id='$currPayTypeId'";
        $rs200 = $conn->query($sql200);
        while ($row200 = $rs200->fetch_array(MYSQLI_NUM)) {
            $CustKintypeId = $row200[1];
        }
        $rs200->free();
        
        if($CustKintypeId!="1" && $currPayTypeValue>0){
            $myAitiologia = "Table: $accName";
            $myRemarks = "RSYSTEM_CHARGE dttm:$inDTTM   ktype:$CustKintypeId    ammount:$currPayTypeValue ";
            $sql56 = "INSERT INTO cust_kiniseis (dttm,fk_customers,fk_cust_kintypes,aitiologia,ammount,remarks,fk_parastatika,fk_paytypes)
                             VALUES ('$inDTTM','$customerId','$CustKintypeId','$myAitiologia','$currPayTypeValue','$myRemarks','$payId','-1')";
            $conn->query($sql56);
            // $currCKid = $conn->insert_id;
            // array_push($CustKiniseisArrIds,$currCKid);
            
            
        }
        
        if($currPayTypeValue>0){
            $sql20 = "INSERT INTO paymentlines (fk_payments,fk_paytypes, ammount) VALUES ('$payId','$currPayTypeId','$currPayTypeValue')";
            $conn->query($sql20);
            
        }
        
        
        
    }
    
    $conn->close();
    
    
    //$inParamsArrSTR = implode(',', $inParamsArr);
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    // $resultArr[1] = $sql05;
    // $resultArr[2] = $sql20;
    // $resultArr[3] = $inParamsArrSTR;
    // $resultArr[4] = implode(',', $inParamsArr[3]);
    echo json_encode($resultArr);
    
}












if ($ok == 1 && $param == "001_34"){    //Payment Edit
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    
    $currMode =  $conn->real_escape_string($inParamsArr[0]);     //-1  use account    -2   use payment id
    $accId =  $conn->real_escape_string($inParamsArr[1]);
    $currTotal =  $conn->real_escape_string($inParamsArr[2]);
    
    $currUSER_ID =  $conn->real_escape_string($inParamsArr[5]);
    
    $inDTTM =  $conn->real_escape_string($inParamsArr[4][3]);
    $payWaiterId = $conn->real_escape_string($inParamsArr[4][8]);
    $customerId = $conn->real_escape_string($inParamsArr[4][9]);
    $accName = $conn->real_escape_string($inParamsArr[4][2]);
    
    $OLidsWorkedArray = array();
    $OK_TO_GO=1;
     
    $payId="-1";
    
    if($currMode=="-1"){
        $sql05= "SELECT id,dttm FROM payments WHERE fk_accounts='$accId' ORDER BY id DESC LIMIT 1;";
        $rs05 = $conn->query($sql05);
        while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
            $payId = $row05[0];
        }
        $rs05->free();
    }
    
    if($currMode=="-2"){
        $payId =   $conn->real_escape_string($inParamsArr[4][0]);
        $sql11 = "DELETE FROM cust_kiniseis WHERE fk_parastatika = '$payId' AND DATE(dttm)=DATE('$inDTTM')";
        $conn->query($sql11);
    }
    
    
    $sql10 = "DELETE FROM paymentlines WHERE fk_payments='$payId'";
    $conn->query($sql10);
   
   
    
    $PayArrSize = sizeof($inParamsArr[3]);
    for ($x=0; $x< $PayArrSize; $x++){
        $currPayTypeId = $conn->real_escape_string(   $inParamsArr[3][$x][0]);
        $currPayTypeValue = $conn->real_escape_string($inParamsArr[3][$x][3]);
        
        $currPayTypeValue = preg_replace( '/,/', '.', $currPayTypeValue);
        $currPayTypeValue = str_replace(",",".",$currPayTypeValue);
        
        $CustKintypeId="1";
        $sql200 = "SELECT id,custkintype FROM paytypes WHERE id='$currPayTypeId'";
        $rs200 = $conn->query($sql200);
        while ($row200 = $rs200->fetch_array(MYSQLI_NUM)) {
            $CustKintypeId = $row200[1];
        }
        $rs200->free();
        
        
        
        
        if($CustKintypeId!="1" && $currPayTypeValue>0){
            $myAitiologia = "Table: $accName";
            $myRemarks = "RSYSTEM_CHARGE dttm:$inDTTM   ktype:$CustKintypeId    ammount:$currPayTypeValue ";
            $sql56 = "INSERT INTO cust_kiniseis (dttm,fk_customers,fk_cust_kintypes,aitiologia,ammount,remarks,fk_parastatika,fk_paytypes)
                             VALUES ('$inDTTM','$customerId','$CustKintypeId','$myAitiologia','$currPayTypeValue','$myRemarks','$payId','-1')";
            $conn->query($sql56);
           // $currCKid = $conn->insert_id;
           // array_push($CustKiniseisArrIds,$currCKid);
            
            
        }
        
        if($currPayTypeValue>0){
            $sql20 = "INSERT INTO paymentlines (fk_payments,fk_paytypes, ammount) VALUES ('$payId','$currPayTypeId','$currPayTypeValue')";
            $conn->query($sql20);
                        
        }
        
        
        
    }
    
    $conn->close();
    
    
    //$inParamsArrSTR = implode(',', $inParamsArr);
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
   // $resultArr[1] = $sql05;
   // $resultArr[2] = $sql20;
   // $resultArr[3] = $inParamsArrSTR;
   // $resultArr[4] = implode(',', $inParamsArr[3]);
    echo json_encode($resultArr);
    
}
























if ($ok == 1 && $param == "001_40"){     //PRINT PROXEIRO
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $OLidsWorkedArray = array();
    
    $accId =  $conn->real_escape_string($inParamsArr[0][0]);
    $accName =  $conn->real_escape_string($inParamsArr[0][1]);
    $accStage =  $conn->real_escape_string($inParamsArr[0][2]);
    $accTblId =  $conn->real_escape_string($inParamsArr[0][4]);
    $currUSER_ID =  $conn->real_escape_string($inParamsArr[2]);
    if($accTblId=="-1"){$accTblId="1";}
    
    
    
    
    $DebugDataTxt = json_encode($inParamsArr);
    //send_debug_syslogFromNonSession("001_40", $accId, $accTblId, "-99", $DebugDataTxt);
    
    
    
    $ordId = "-1";
    $OrderArrSize = sizeof($inParamsArr[1]);
    for ($ord=0; $ord< $OrderArrSize; $ord++){
        $ordId =  $conn->real_escape_string($inParamsArr[1][$ord][0]);
        $ordwaiterId = $conn->real_escape_string($inParamsArr[1][$ord][3]);
        
        $ordlnArrSize = sizeof($inParamsArr[1][$ord][7]);
        for ($ol=0; $ol< $ordlnArrSize; $ol++){
            $olId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][0]);
            
            array_push($OLidsWorkedArray,$olId);
        }//end for ol
        
        
    }//end for ord
    
    
    $conn->close();
    
    //$OLinesToPrinCOMMAdataArr = json_encode($OLidsWorkedArray);
    $OLinesToPrinCOMMAdataArr = implode(',', $OLidsWorkedArray);
    // $newParId = GoMakeParastatiko("-1","-1",$OLidsWorkedArray);
    $PrintProxeiroCommand="php print_proxeiro.php ".$OLinesToPrinCOMMAdataArr." > /dev/null &";
    exec($PrintProxeiroCommand);
    
    
    send_debug_syslogFromNonSession("PROXEIRO:$OLinesToPrinCOMMAdataArr    END");
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $OLinesToPrinJSONArr;
    $resultArr[2] = $PrintProxeiroCommand;
    $resultArr[3] = $OLidsWorkedArray;
    
    echo json_encode($resultArr);
    
}












if ($ok==1 && $param == "001_50"){   //MOVE TABLE
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    
    /*
    //DEBUG---------------------
    $myDebugData = "JDATA IN  001_50   GO!!!  _____________________________________________";
    $myDebugData2 = $conn->real_escape_string($myDebugData);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData2')";
    $conn->query($mydebugsql);
    */
    
      
    
    $currDttm = getCurrentMysqlDateTime();
    $TodayBeginDttm = getTodayBeginDttm();
    $NewTableId =  $conn->real_escape_string($inParamsArr[3]);
    
    $OLidsWorkedArray = array();
    
    $accId =  $conn->real_escape_string($inParamsArr[0][0]);
    $accName =  $conn->real_escape_string($inParamsArr[0][1]);
    $accStage =  $conn->real_escape_string($inParamsArr[0][2]);
    $accOriginalDttm =  $conn->real_escape_string($inParamsArr[0][3]);
    $accTblId =  $conn->real_escape_string($inParamsArr[0][4]);
    $currUSER_ID =  $conn->real_escape_string($inParamsArr[2]);
    if($accTblId=="-1"){$accTblId="1";}
    
    
    
   // $DebugDataTxt = json_encode($inParamsArr);
    //send_debug_syslogFromNonSession("001_50", $accId, $accTblId, "-99", $DebugDataTxt);
    
    $RemarksTXT = "MOVE TABLE accId:$accId accName:$accName  accStage:$accStage accTblId:$accTblId  OF dttm:$accOriginalDttm ON $currDttm";
        
    
    
    
    
    $NewAccId = "-1";
    $NewAccName = "NONE";
    $sql05 = "SELECT id,`name` FROM accounts WHERE dttm>'$TodayBeginDttm' AND stage<3 AND id>1 AND fk_tables='$NewTableId'";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $NewAccId =  $row05[0];
        $NewAccName =  $row05[1];
    }
    $rs05->free();
    
    
   
    
    
    
    if($NewAccId=="-1"){
        
        $sql06 = "SELECT id,`name` FROM `tables` WHERE id='$NewTableId'";
        $rs06 = $conn->query($sql06);
        while ($row06 = $rs06->fetch_array(MYSQLI_NUM)) {
            $NewAccName =  $row06[1];
        }
        $rs06->free();
        
        
      //  $sql10 = "INSERT INTO `accounts` (`name`,dttm,stage,fk_customers,fk_tables) VALUES ('$NewAccName','$currDttm','$accStage','1','$NewTableId')";
        $sql10 = "INSERT INTO `accounts` (`name`,dttm,stage,fk_customers,fk_tables,remarks) VALUES ('$NewAccName','$accOriginalDttm','$accStage','1','$NewTableId','$RemarksTXT')";        
        $conn->query($sql10);
        $NewAccId = $conn->insert_id;
    }
    
    
    
    
    $ordId = "-1";
    $OrderArrSize = sizeof($inParamsArr[1]);
    for ($ord=0; $ord< $OrderArrSize; $ord++){
        $ordStage = $conn->real_escape_string($inParamsArr[1][$ord][2]);
        $ordwaiterId = $conn->real_escape_string($inParamsArr[1][$ord][3]);
        $ordDttm = $conn->real_escape_string($inParamsArr[1][$ord][1]);
      
        
        $ordlnArrSize = sizeof($inParamsArr[1][$ord][7]);
        
        if($ordlnArrSize>0){
            $sql20 = "INSERT INTO `orders` (dttm,stage,fk_accounts,fk_waiters,userid) VALUES ('$ordDttm','$ordStage','$NewAccId','$ordwaiterId','$currUSER_ID')";
            $conn->query($sql20);
            $ordId = $conn->insert_id;
        }
        
        for ($ol=0; $ol< $ordlnArrSize; $ol++){
            $olId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][0]);
            $olItemId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][1]);
            $olItemName =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][2]);
            $olQty =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][3]);
            $olPrice =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][4]);
            $olPrice = preg_replace( '/,/', '.', $olPrice);
            $olPrice = str_replace(",",".",$olPrice);
                       
            $olStage =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][5]);
            $olSrvorderId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][6]);
            $olPrlistId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][8]);
            
            $sql30 = "UPDATE orderlines SET fk_orders='$ordId'  WHERE id='$olId'   ";
            $conn->query($sql30);
            array_push($OLidsWorkedArray,$olId);
        }//end for ol
    }//end for ord
    
    
    
    
    
    //OK Do Some cleanup
    $NEW_OrdIds=array();
    $sql50 = "SELECT id,dttm FROM orders WHERE fk_accounts='$NewAccId'";
    $rs50 = $conn->query($sql50);
    while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
        array_push($NEW_OrdIds, $row50[0]);
    }
    $rs50->free();
    
    
    $$NEW_OrdIdsArrSize = sizeof($NEW_OrdIds);
    for ($i=0; $i< $NEW_OrdIdsArrSize; $i++){
        $NEWOLids = array();
        $currNEWOrderId = $NEW_OrdIds[$i];
        $sql55 = "SELECT id,qty FROM orderlines WHERE fk_orders='$currNEWOrderId'";
        $rs55 = $conn->query($sql55);
        while ($row55 = $rs55->fetch_array(MYSQLI_NUM)) {
            array_push($NEWOLids, $row55[0]);
        }
        $rs55->free();
        
        if(sizeof($NEWOLids)==0){
            $sql59 = "DELETE FROM orders WHERE id='$currNEWOrderId'";
            $conn->query($sql59);
        }
    }
    
    
    
    
    
    $oldAccId = $accId;
    $oldOrdIds = array();
    
    $sql60 = "SELECT id,dttm FROM orders WHERE fk_accounts='$oldAccId'";
    $rs60 = $conn->query($sql60);
    while ($row60 = $rs60->fetch_array(MYSQLI_NUM)) {
        array_push($oldOrdIds, $row60[0]);
    }
    $rs60->free();
    
    
    $oldOrdIdsArrSize = sizeof($oldOrdIds);
    for ($i=0; $i< $oldOrdIdsArrSize; $i++){
        $oldOLids = array();
        $currOldOrderId = $oldOrdIds[$i];
        $sql65 = "SELECT id,qty FROM orderlines WHERE fk_orders='$currOldOrderId'";
        $rs65 = $conn->query($sql65);
        while ($row65 = $rs65->fetch_array(MYSQLI_NUM)) {
            array_push($oldOLids, $row65[0]);
        }
        $rs65->free();
        
        if(sizeof($oldOLids)==0){
            $sql70 = "DELETE FROM orders WHERE id='$currOldOrderId'";
            $conn->query($sql70);
        }
    }
    
    
    $oldOrdIds=array();
    $sql60 = "SELECT id,dttm FROM orders WHERE fk_accounts='$oldAccId'";
    $rs60 = $conn->query($sql60);
    while ($row60 = $rs60->fetch_array(MYSQLI_NUM)) {
        array_push($oldOrdIds, $row60[0]);
    }
    $rs60->free();
    
    
    if(sizeof($oldOrdIds)==0){
        $sql70 = "DELETE FROM accounts WHERE id='$oldAccId'";
        $conn->query($sql70);
    }
    
    
    
    
    
    
    
    //************************************
    
    
    //OK CHECK AND FIX STAGE -----------------------------------
    $CHECK_OrdersArr = array();
    $sql100 = "SELECT id,stage FROM orders WHERE fk_accounts='$oldAccId'";
    
    
    
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        array_push($CHECK_OrdersArr,$row100[0]);
    }
    $rs100->free();
    $CHECK_OrdersArrSize = sizeof($CHECK_OrdersArr);
    
    
    
    for ($ord=0; $ord< $CHECK_OrdersArrSize; $ord++){
        $newSTAGEorder  =  $newSTAGE;
        $CurrordId = $CHECK_OrdersArr[$ord];
        $sql20 = "SELECT count(id), min(stage) FROM `orderlines` WHERE fk_orders='$CurrordId'";
        
        
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $newSTAGEorder = $row20[1];
        }
        $rs20->free();
        
        $sql22 = "UPDATE `orders` SET stage='$newSTAGEorder' WHERE id='$CurrordId'";
        
  
        $conn->query($sql22);
        
        
    }//end for ord 2
    
    
    
    $newSTAGEaccount  =  $newSTAGE;
    $sql10 = "SELECT count(id),min(stage) from `orders` WHERE fk_accounts='$oldAccId'";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $newSTAGEaccount = $row10[1];
    }
    
    
    $rs10->free();
    
    $sql12 = "UPDATE `accounts` SET stage='$newSTAGEaccount' WHERE id='$oldAccId'";
    $conn->query($sql12);
    

    //************************************
    
    
    
    
    
    
    
    
    
    
    $conn->close();
    
    // $accTblId   $NewTableId
    
    
    
    $OLinesToPrinCOMMAdataArr = implode(',', $OLidsWorkedArray);
    $PrintMOVECommand="php print_movetbl.php  $NewTableId $accTblId $OLinesToPrinCOMMAdataArr > /dev/null &";
    exec($PrintMOVECommand);
    
    //send_debug_syslogFromNonSession("MOVETBL:$accTblId    TO:$NewTableId    END");
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $NewTableId;
    $resultArr[2] = $accTblId;
   
  
    echo json_encode($resultArr);
    
    
}





















if ($ok == 1 && $param == "001_60"){   //PRINT NOTE
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    $okToProceed = "1";
    $currDttm = getCurrentMysqlDateTime();
    $TodayBeginDttm = getTodayBeginDttm();
    
    
    $Msgtitle =  $conn->real_escape_string($inParamsArr[1]);
    $MsgTxt =  $conn->real_escape_string($inParamsArr[2]);
    $PrinterFTL =  $conn->real_escape_string($inParamsArr[3]);
    $PostFTL =  $conn->real_escape_string($inParamsArr[4]);
    
    
    
    
    
    //$DebugDataTxt = json_encode($inParamsArr);
    //send_debug_syslogFromNonSession("001_60", "-99", "-99", "-99", $DebugDataTxt);
    
    
    
    if($PrinterFTL==""){$PrinterFTL="%";}
    //$okToProceed = checkIfMsgOkToProceed($Msgtitle,$MsgTxt,$PrinterFTL,$PostFTL);
    if($okToProceed=="1"){
        $sql10 = "INSERT INTO kmessages (dttm,Title,msgtext,printerflt) VALUES ('$currDttm','$Msgtitle','$MsgTxt','$PrinterFTL')";
        $conn->query($sql10);
        $newMsgId = $conn->insert_id;
    }
    
    
    $conn->close();
    
    // $accTblId   $NewTableId
    if($okToProceed=="1"){
        $PrintMsgCommand="php print_msg.php  $newMsgId > /dev/null &";
        exec($PrintMsgCommand);
        
        send_debug_syslogFromNonSession("PRINTNOTE:$newMsgId    END");
        
    }
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    //$resultArr[1] = $PrintMsgCommand;
    echo json_encode($resultArr);
    
    
}






if ($ok == 1 && $param == "001_70"){   //CHANGE WAITER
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
    $NewWaiterId =  $conn->real_escape_string($inParamsArr[1]);
    $AccId =  $conn->real_escape_string($inParamsArr[2]);
    
    
    
    $DebugDataTxt = json_encode($inParamsArr);
    //send_debug_syslogFromNonSession("001_70", $AccId, "-99", "-99", $DebugDataTxt);
    
    
    $sql10 = "UPDATE orders SET fk_waiters='$NewWaiterId' WHERE fk_accounts='$AccId'";
    $conn->query($sql10);
    
    
    $conn->close();
    
    
    send_debug_syslogFromNonSession("CHWAITER:$NewWaiterId  acc:$AccId  END");
    // $accTblId   $NewTableId
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $sql10;
    echo json_encode($resultArr);
    
    
}






if ($ok == 1 && $param == "001_72"){   //No Table Account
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
    $AccName =  $conn->real_escape_string($inParamsArr[1]);
    
    
    $DebugDataTxt = json_encode($inParamsArr);
    //send_debug_syslogFromNonSession("001_72", "-99", "-99", "-99", $DebugDataTxt);
    
    
    $currX= "230";
    $currY= "230";
    /*
     $sql05 = "SELECT (max(ypos)) AS myYpos FROM `tables` WHERE isactive=1";
     $rs05 = $conn->query($sql05);
     while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
     $currY =  $row05;
     }
     $rs05->free();
     
     
     $sql06 = "SELECT (max(xpos)) AS myXpos FROM `tables` WHERE isactive=1 AND ypos >= $currX ";
     $rs06 = $conn->query($sql06);
     while ($row06 = $rs06->fetch_array(MYSQLI_NUM)) {
     $currX =  $row06;
     }
     $rs06->free();
     
     $currX= $currX + 50;
     $currY= $currY + 50;
     */
    
    $sql10 = "INSERT INTO accounts (`name`, dttm, stage, fk_customers, xpos, ypos, fk_tables) VALUES ('$AccName','$currDttm','0','1','$currX','$currY','1')";
    $conn->query($sql10);
    
    
    $conn->close();
    
    send_debug_syslogFromNonSession("NOTBL ACCOUNT:$AccName    END");
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $sql10;
    echo json_encode($resultArr);
    
    
}










//001_62











if ($ok == 1 && $param == "001_90"){     //AKYROTIKO DELTIOY PARAGGELIAS
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $OLidsWorkedArray = array();
    
    $accId =  $conn->real_escape_string($inParamsArr[0][0]);
    $accName =  $conn->real_escape_string($inParamsArr[0][1]);
    $accStage =  $conn->real_escape_string($inParamsArr[0][2]);
    $accTblId =  $conn->real_escape_string($inParamsArr[0][4]);
    $currUSER_ID =  $conn->real_escape_string($inParamsArr[2]);
    if($accTblId=="-1"){$accTblId="1";}
    
    
    
    $DebugDataTxt = json_encode($inParamsArr);
    //send_debug_syslogFromNonSession("001_90", $accId, $accTblId, "-99", $DebugDataTxt);
    
    
    
    
    $newSTAGE = "4";
    
    
    $ordId = "-1";
    $OrderArrSize = sizeof($inParamsArr[1]);
    for ($ord=0; $ord< $OrderArrSize; $ord++){
        $ordId =  $conn->real_escape_string($inParamsArr[1][$ord][0]);
        $ordwaiterId = $conn->real_escape_string($inParamsArr[1][$ord][3]);
        
        $ordlnArrSize = sizeof($inParamsArr[1][$ord][7]);
        for ($ol=0; $ol< $ordlnArrSize; $ol++){
            $olId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][0]);
            $olItemId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][1]);
            $olItemName =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][2]);
            $olQty =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][3]);
            $olPrice =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][4]);
            $olPrice = preg_replace( '/,/', '.', $olPrice);
            $olPrice = str_replace(",",".",$olPrice);
            
            $olStage =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][5]);
            $olSrvorderId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][6]);
            $olPrlistId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][8]);
            
            $sql30 = "UPDATE orderlines SET stage='$newSTAGE' WHERE id='$olId'";
            $conn->query($sql30);
            
            /*
             $remlnArrSize = sizeof($inParamsArr[1][$ord][7][$ol][10]);
             for ($remln=0; $remln< $remlnArrSize; $remln++){
             $remlnId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][0]);
             $remlnName = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][1]);
             $remlnQty = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][2]);
             $remlnPrice = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][3]);
             $remlnRemMultId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][4]);
             $remlnRemarkId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][6]);
             $sql40 = "UPDATE con_ol_remarks SET qty='$remlnQty',price='$remlnPrice'  WHERE id='$remlnId'";
             $conn->query($sql40);
             }//end fro $remln
             */
            
            array_push($OLidsWorkedArray,$olId);
        }//end for ol
        
        $newSTAGEorder  =  $newSTAGE;
        $sql20 = "SELECT count(id), min(stage) FROM `orderlines` WHERE fk_orders='$ordId'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $newSTAGEorder = $row20[1];
        }
        $rs20->free();
        
        $sql22 = "UPDATE `orders` SET stage='$newSTAGEorder',fk_waiters='$ordwaiterId' WHERE id='$ordId'";
        $conn->query($sql22);
    }//end for ord
    
    
    $newSTAGEaccount  =  $newSTAGE;
    $sql10 = "SELECT count(id),min(stage) from `orders` WHERE fk_accounts='$accId'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $newSTAGEaccount = $row10[1];
    }
    $rs10->free();
    
    $sql12 = "UPDATE `accounts` SET stage='$newSTAGEaccount' WHERE id='$accId'";
    $conn->query($sql12);
    
    $conn->close();
    
    
    $newParId = GoMakeParastatiko("-1","-1",$OLidsWorkedArray);
    $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
    exec($PrintParastatikoCommand);
    
    send_debug_syslogFromNonSession("AKYR_DPAR:$newParId   acc:$accId   END");
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $sql10;
    $resultArr[2] = $sql20;
    $resultArr[3] = $sql30;
    $resultArr[4] = $sql40;
    $resultArr[5] = $newParId;
    $resultArr[6] = $OLidsWorkedArray;
    echo json_encode($resultArr);
    
}









if ($ok == 1 && $param == "001_92"){     //AKYROSI PARAGGELIAS DELIVERY (DEN EINAI TRAPEZI KAI DEN EXEI EKDOTHEI DELTIO PARAGGELIAS)
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $OLidsWorkedArray = array();
    
    $accId =  $conn->real_escape_string($inParamsArr[1]);
    
    
    $DebugDataTxt = json_encode($inParamsArr);
    //send_debug_syslogFromNonSession("001_92", $accId, "-99", "-99", $DebugDataTxt);
    
    
    
    $newSTAGE = "4";
    
    $sql10="UPDATE orderlines SET stage='$newSTAGE' WHERE fk_orders IN (SELECT id FROM orders WHERE fk_accounts='$accId')";
    $conn->query($sql10);
    
    $sql12="UPDATE orders SET stage='$newSTAGE' WHERE  fk_accounts='$accId'";
    $conn->query($sql12);
    
    
    $sql14="UPDATE accounts SET stage='$newSTAGE' WHERE  id='$accId'";
    $conn->query($sql14);
    
    
    
    $newSTAGEorder  =  $newSTAGE;
    $sql20 = "SELECT count(id), min(stage) FROM `orderlines`  WHERE fk_orders IN (SELECT id FROM orders WHERE fk_accounts='$accId')";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $newSTAGEorder = $row20[1];
    }
    $rs20->free();
    
    $sql22 = "UPDATE `orders` SET stage='$newSTAGEorder' WHERE id='$ordId'";
    $conn->query($sql22);
    
    
    
    
    $newSTAGEaccount  =  $newSTAGE;
    $sql10 = "SELECT count(id),min(stage) from `orders` WHERE fk_accounts='$accId'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $newSTAGEaccount = $row10[1];
    }
    $rs10->free();
    
    $sql12 = "UPDATE `accounts` SET stage='$newSTAGEaccount' WHERE id='$accId'";
    $conn->query($sql12);
    
    $conn->close();
    
    
    send_debug_syslogFromNonSession("AKYR_DELIVERY:   acc:$accId   END");
    
    
    // $newParId = GoMakeParastatiko("-1","-1",$OLidsWorkedArray);
    // $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
    // exec($PrintParastatikoCommand);
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    //$resultArr[1] = $sql10;
    // $resultArr[2] = $sql20;
    // $resultArr[3] = $sql30;
    //$resultArr[4] = $sql40;
    // $resultArr[5] = $newParId;
    // $resultArr[6] = $OLidsWorkedArray;
    echo json_encode($resultArr);
    
}











if ($ok == 1 && $param == "001_94"){     //AKYROTIKO  APODEIXIS OR TIMOLOGIOY
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $OLidsWorkedArray = array();
    
    $ParId =  $conn->real_escape_string($inParamsArr[1]);
    $Sxetiko =  $conn->real_escape_string($inParamsArr[2]);
    $newSTAGE = "4";
    
    
    $DebugDataTxt = json_encode($inParamsArr);
    //send_debug_syslogFromNonSession("001_94", "-99", "-99", "-99", $DebugDataTxt);
    
    
    $currParGroup="-1";
    $sql10 = "SELECT t1.id,t2.fk_pargroups
                FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id
               WHERE t1.id='$ParId' and iscanceled='0'"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currParGroup  = $row10[1];
    }
    $rs10->free();
    
    
    $parSeiraId = "-1";
    $parNAME = "NO PARASTATIKO";
    $parnum = "0";
    $shortnamenum = "NONE";
    $sql25 = "SELECT t1.id,t1.`name`,t1.lastnum,t1.shortname FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id
                WHERE t1.isactive=1 AND t2.isactive=1 AND t2.stage='$newSTAGE' AND t1.fk_pargroups='$currParGroup' ";
    $parShortName = "...";
    $rs25 = $conn->query($sql25);
    while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
        $parSeiraId  = $row25[0];
        $parNAME = $row25[1];
        $parnum  = $row25[2];
        $parShortName = $row25[3];
        
    }
    $rs25->free();
    
    $parNewNum = $parnum+1;
    $shortnamenum =$parShortName."-".$parNewNum;
    $sql28 = "UPDATE parseires SET lastnum='$parNewNum' WHERE id='$parSeiraId'";
    $conn->query($sql28);
    
    //               0      1          2        3         4            5           6             7          8         9          10             11   12
    $sql29 = "SELECT id, cust_name,cust_afm, cust_prof, cust_address, cust_doy, relevant_ids, account_ids, tblname, waitername,fk_customers,postid,shortname
            FROM parastatika WHERE id='$ParId'";
    $rs29 = $conn->query($sql29);
    while ($row29 = $rs29->fetch_array(MYSQLI_NUM)) {
        $custName  = $row29[1];
        $custAFM  = $row29[2];
        $custprof  = $row29[3];
        $custaddress  = $row29[4];
        $custDOY  = $row29[5];
        $relevantIds  = $row29[0];
        $accIds  = $row29[7];
        $currOrderTblName  = $row29[8];
        $currOrderWaiter  = $row29[9];
        $currCustId  = $row29[10];
        $curPostId  = $row29[11];
        
    }
    $rs29->free();
    
    $newParastId="-1";
    $sql30="INSERT INTO parastatika (dttm,fk_parseires, parnum,`name`, relevant, cust_name,cust_afm, cust_prof, cust_address, cust_doy, relevant_ids, account_ids, tblname,
           waitername,fk_customers,postid,shortname)
            VALUES ('$currDttm','$parSeiraId','$parNewNum','$parNAME','$Sxetiko','$custName','$custAFM','$custprof','$custaddress','$custDOY','$relevantIds','$accIds','$currOrderTblName',
            '$currOrderWaiter','$currCustId','$curPostId','$shortnamenum')";
    $conn->query($sql30);
    $newParastId = $conn->insert_id;
    
    
    
    
    $sql40 = "INSERT INTO parlines (fk_parastatika, fk_orderlines, itemname, qty, price, fk_vat, vatclass, vatammount, isextra, vatval)
	         (SELECT '$newParastId',  fk_orderlines, itemname, qty, price, fk_vat, vatclass, vatammount, isextra, vatval FROM parlines WHERE fk_parastatika='$ParId' );";
    $conn->query($sql40);
    
    
    $sql50 = "UPDATE orderlines SET stage='$newSTAGE' WHERE id IN (SELECT fk_orderlines FROM parlines WHERE fk_parastatika='$ParId') ";
    $conn->query($sql50);
    
    $sql60 = "UPDATE parastatika SET iscanceled='1' WHERE id='$ParId'";
    $conn->query($sql60);
    
    $conn->close();
    
    
    $PrintParastatikoCommand="php print_parastatika.php ".$newParastId." > /dev/null &";
    if($newParastId>0){
        exec($PrintParastatikoCommand);
    }
   // send_debug_syslogFromNonSession("AKYROTIKO:$newParastId   parast:$ParId   END");
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $newParId;
    echo json_encode($resultArr);
    
}
















if ($ok == 1 && $param == "001_96"){     //REPRINT DELIVERY NOTE
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $accId =  $conn->real_escape_string($inParamsArr[1]);
  
    
    //$DebugDataTxt = json_encode($inParamsArr);
    ////send_debug_syslogFromNonSession("001_96", $accId, "-99", "-99", $DebugDataTxt);
    
    
    
    
    $PRINT_DELIVERYNOTE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PRINT_DELIVERYNOTE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_DELIVERYNOTE = $row100[1];     }
    $rs100->free();
    
    /*
    //--------DEBUG  -------------
    $myDebugData = "001_96  Init accId:$accId    PRINT_DELIVERYNOTE: $PRINT_DELIVERYNOTE  ";
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    
    $conn->close();
    
    
    //send_debug_syslogFromNonSession("AKYR_DELIVERY:   acc:$accId   END");
    

    
    if($PRINT_DELIVERYNOTE=="1"){
        
       
        
        $PrintDeliveryNoteCommand="php print_deliverynote.php 0 ".$accId." > /dev/null &";
        exec($PrintDeliveryNoteCommand);
        
    }
    
    
    
    
    // $newParId = GoMakeParastatiko("-1","-1",$OLidsWorkedArray);
    // $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
    // exec($PrintParastatikoCommand);
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $accId;
   // $resultArr[2] = $PRINT_DELIVERYNOTE;
   
    echo json_encode($resultArr);
    
}
















if ($ok == 1 && $param == "420_00"){     // PRINT PARASTATIKA
    
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $newParId = $conn->real_escape_string($inParamsArr[1]);
    
    
    //$DebugDataTxt = json_encode($inParamsArr);
    ////send_debug_syslogFromNonSession("420_00", "-99", "-99", "-99", $DebugDataTxt);
    
    $conn->close();
    
    
    $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
    exec($PrintParastatikoCommand);
    sleep(1);
    
    
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
    
}




if ($ok == 1 && $param == "422_00"){     //TAKE AWAY PAYMENT   (ALTER CASH)
    
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $ordId = $conn->real_escape_string($inParamsArr[1]);
    
    $DebugDataTxt = json_encode($inParamsArr);
    //send_debug_syslogFromNonSession("422_00", "-99", "-99", "-99", $DebugDataTxt);
    
    
    
    $conn->close();
    
    
    $PrintKitchenPrintsCommand="php print_kitchen.php ".$ordId." > /dev/null &";
    exec($PrintKitchenPrintsCommand);
    
    
    
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
    
}

















if ($ok == 1 && $param == "910_00"){     // TWEST PRINTERS
    
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
   // $newParId = $conn->real_escape_string($inParamsArr[1]);
    
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM printers WHERE isactive=1 AND ip!='0.0.0.0';";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    //$DebugDataTxt = json_encode($inParamsArr);
    ////send_debug_syslogFromNonSession("420_00", "-99", "-99", "-99", $DebugDataTxt);
    
    $conn->close();
    
    $ArrSize = sizeof($resultArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currPrinterId = $resultArr[$i][0];
        $PrintParastatikoCommand="php print_testprint.php ".$currPrinterId." > /dev/null &";
        exec($PrintParastatikoCommand);
        sleep(1);
        
    }
    
   
    echo json_encode($resultArr);
    
}
































if($ok=='0'){
    //echo "ERROR!!!!";
    $resultArr =  array();
    $resultArr[0] = "NO DATA";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}





?>