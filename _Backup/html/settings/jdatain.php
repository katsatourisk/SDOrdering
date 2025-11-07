<?php
//mHeaders.put("Content-Type", "application/json");

ini_set('default_charset', 'utf-8');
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

$param = "NONE";
$inParamsArr = array();
$resultArr =  array();



$mypost = file_get_contents('php://input');
//LogDebugData("POSTED DATA :  $mypost");
$MyJData = json_decode(stripslashes($mypost));
$inDataArrSize = sizeof($MyJData);



//LogDebugData("POSTED decoded DATA : ". print_r($obj));

//$MyJData = $obj[0];
//LogDebugData("POSTED decoded 0 : ". print_r($MyJData));

//LogDebugData("POSTED inData Arr Size : $inDataArrSize");



if( isset($_POST["param"]) ) {
    $param = $_POST['param'];
    $inParamsArr = $_POST['jDataArr'];
    if($param!='' && $param!="NONE" && sizeof($inParamsArr)>0){
        $ok=1;
        LogDebugData("OK TO GO!!!! " + $param);
    }
    
    /*
    if (!is_ajax()) {
        $ok=0;
        LogDebugData("NOT AJAX REQUEST");
    }
    */
    
}






if( !isset($_POST["param"]) && $inDataArrSize>0){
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
    
    //******************************
    $currKey="-1";
    $prevKey="-1";
   // $newKey="-1";
    
    
    
    
    foreach($MyJData as $MyRec) {
        $thisKey = $MyRec->lnkey;
        
        if($thisKey=="0"){
            $currKey="0";
            $MyDebugData .=" KEY ($prevKey-> $thisKey) |";
            $param = $MyRec->param;
            $DevSN = $MyRec->devsn;
            $DevMAC = $MyRec->devmac;
            $DevPswd = $MyRec->pswd;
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
            $inParamsArr[0][5] = "NONE";
            $inParamsArr[0][6] = "NONE";
            $inParamsArr[0][7] = "NONE";
            $inParamsArr[0][8] = "NONE";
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
            
                       
            if($prevKey=="2" || $prevKey=="3" || $prevKey=="4"){
                $MyDebugData .=" INSERT_OL! olid:$currOL[0]   itemId: $currOL[1]    |";
                if($currOL[0]!=""){
                   array_push( ($currORDER[7]), $currOL);
                }
            }
            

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
    $MyDebugData .=" LAST ITEM KEY ($prevKey-> $thisKey) |"; 
    if(($prevKey=="3" && $currKey=="4") || ($prevKey=="4" && $currKey=="4") || ($prevKey=="4" && $currKey=="3")  || ($prevKey=="3" && $currKey=="3")
        || ($prevKey=="3" && $currKey=="5")|| ($prevKey=="4" && $currKey=="5") || ($prevKey=="5" && $currKey=="5") || ($prevKey=="2" && $currKey=="3")
        || ($prevKey=="3" && $currKey=="6")|| ($prevKey=="4" && $currKey=="6") || ($prevKey=="5" && $currKey=="6") ){
        $MyDebugData .=" LAST KEY ($prevKey-> $thisKey) |";
        //$MyDebugData .=" INSERT LAST OL!   olid:$currOL[0]   itemId: $currOL[1]    |";
        //array_push(($currORDER[7]), $currOL);
        $MyDebugData .=" INSERT LAST ORDER!   orderid:$currORDER[0]   itemId: $currOL[1]    |";
        array_push(($inParamsArr[1]), $currORDER);
        $MyDebugData .=" .. EOL ..| ";
        
        $OrdersArrSize =  sizeof($inParamsArr[1]);
        $MyDebugData .="OrdersArrSize:$OrdersArrSize .. EOL ..| ";
    }
    

  
    //******************************
  
    
    $ok=1;
    $DebugTxt = json_encode($inParamsArr);
    $DebugTxt1 = json_encode($inParamsArr[1]);
    //$DebugTxt = print_r($inParamsArr);
   // LogDebugData("FROM ANDROID:  param:".$param."    DevSN:$DevSN   DevMAC:$DevMAC DevPswd:$DevPswd ok:$ok   MyDebugData:$MyDebugData     inDataArr:$DebugTxt  ");
    LogDebugData("FROM ANDROID:  param:".$param."    DevSN:$DevSN   DevMAC:$DevMAC   DevPswd:$DevPswd    ok:$ok      ");
    LogDebugData("FROM ANDROID:     inDataArr:$DebugTxt  ");
    LogDebugData("FROM ANDROID param(1):  $DebugTxt1  ");
    LogDebugData("FROM ANDROID:     MyDebugData:$MyDebugData  ");
   
    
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
    
    
    
    
    
    //DEBUG---------------------
    $myDebugData = "JDATA IN  001_10   GO!!!  _____________________________________________";
    $myDebugData2 = $conn->real_escape_string($myDebugData);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData2')";
    $conn->query($mydebugsql);
    
    
    
    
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
    if($accId == "-3"){
        $sql07="SELECT t1.id,t1.`name` FROM `tables` t1 LEFT JOIN posts t2 ON t1.fk_posts=t2.id WHERE t2.istakeaway='1' AND t2.isactive=1 AND t1.isactive=1";
        $rs07 = $conn->query($sql07);
        while ($row07 = $rs07->fetch_array(MYSQLI_NUM)) {
            $accTblId = $row07[0];
        }
        $rs07->free();
        if($accName == ""){$accName= "TAKEAWAY";}
        $newSTAGE = "2";
        $SalesMode="TAKEAWAY";
    }
    
    
    
    
    //if from android check if account arready exists , thwen replace accId AND TODO (take Care Of stage)
    if($accId == "-5" || $accId == "-6"){
        $TodayBeginDttm = getTodayBeginDttm();
        $sql08 = "SELECT t1.id, t1.`name`   
                    FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id 
                    WHERE t1.dttm>'$TodayBeginDttm' AND t2.id='$accTblId' AND t1.stage<3 ORDER BY t1.id DESC LIMIT 1";
               
        
        $rs08 = $conn->query($sql08);
        while ($row08 = $rs08->fetch_array(MYSQLI_NUM)) {
            $accId = $row08[0];
        }
        $rs08->free();
       
        
        
        //DEBUG---------------------
        $myDebugData = "FROM ANDROID -------     accId: $accId       sql08 is:  ". $conn->real_escape_string($sql08);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        
        
        
    }
    
    
    
    
    
    //     in             delivery       takeaway         New From Android
    if($accId=="-1" || $accId=="-2" || $accId =="-3" || $accId =="-5" || $accId =="-6"){
        $sql10 = "INSERT INTO `accounts` (`name`,dttm,stage,fk_customers,fk_tables) VALUES ('$accName','$currDttm','$newSTAGE','1','$accTblId')";
        $conn->query($sql10);
        $accId = $conn->insert_id;
    }
    
   // echo $sql10;
    
    
    
    //DEBUG---------------------
    $myDebugData = "jDataIn  accTblId:$accTblId   accId: $accId  and sql10 is:  ". $conn->real_escape_string($sql10);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    
    $ordId = "-1";
    $OrderArrSize = sizeof($inParamsArr[1]);
    
    
    
    
    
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
        
        //DEBUG---------------------
        $myDebugData = "jDataIn..  ordId:$ordId    and sql20 is:  ". $conn->real_escape_string($sql20). "  and itemsArrSize is :  $ordlnArrSize   ";
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        
        
        
      
        for ($ol=0; $ol< $ordlnArrSize; $ol++){
            $olId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][0]);
            $olItemId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][1]);
            $olItemName =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][2]);
            $olQty =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][3]);
            $olPrice =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][4]);
            str_replace(",",".",$olPrice);
            $olStage =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][5]);
            $olSrvorderId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][6]);
            $olPrlistId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][8]);
            
            $sql30 = "INSERT INTO orderlines (fk_orders,fk_items,qty,price,fk_pricelists,fk_serveorder,stage) VALUES ('$ordId','$olItemId','$olQty','$olPrice','$olPrlistId','$olSrvorderId','$newSTAGE')";
            $conn->query($sql30);
            $olId = $conn->insert_id;
            array_push($ordlnIDsArr, $olId);
            $currTotal += floatval($olPrice);
            
            
            
          
            
            
            
            $remlnArrSize = sizeof($inParamsArr[1][$ord][7][$ol][10]);
            
            
            $myDebugData = "jDataIn..    olId:$olId     OLremsSIZE:$remlnArrSize      and sql30 is:  ". $conn->real_escape_string($sql30);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
            
            
            
            for ($remln=0; $remln< $remlnArrSize; $remln++){
                $remlnId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][0]);
                $remlnName = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][1]);
                $remlnQty = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][2]);
                $remlnPrice = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][3]);
                str_replace(",",".",$remlnPrice);
                $remlnRemMultId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][4]);
                $remlnRemarkId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][6]);
                
                $sql40 = "INSERT INTO con_ol_remarks (qty,price,fk_remarkmults,fk_orderlines,fk_remarks,`name`) VALUES 
                           ('$remlnQty','$remlnPrice','$remlnRemMultId','$olId','$remlnRemarkId','$remlnName')";
                $conn->query($sql40);
                
                $myDebugData = "jDataIn  sql40 is:  ". $conn->real_escape_string($sql40);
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
        $ordId = $CHECK_OrdersArr[$ord];
        $sql20 = "SELECT count(id), min(stage) FROM `orderlines` WHERE fk_orders='$ordId'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $newSTAGEorder = $row20[1];
        }
        $rs20->free();
        
        $sql22 = "UPDATE `orders` SET stage='$newSTAGEorder' WHERE id='$ordId'";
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
    
    
    
    
    
    $conn->close();
    
   //  GoMakeKitchenPrints($ordId);

    

    
    
    $passedOredlinesArr= array();
    if($newSTAGE=="2" ||  ($newSTAGE=="1" && $accName!="DELIVERY")  ){
        $newParId = GoMakeParastatiko("-1",$ordId,$passedOredlinesArr);
        $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
        exec($PrintParastatikoCommand);
        sleep(1);
    }
    
    
    
    $PrintKitchenPrintsCommand="php print_kitchen.php ".$ordId." > /dev/null &";
    if($INaccId!="-6"){     exec($PrintKitchenPrintsCommand);     }
    
    
    $resultArr =  array();
    if($ordId!="-1"){
        $resultArr[0] = "SUCCESS";
    }else { $resultArr[0] = "ERROR";}
    
       
    $resultArr[1] = $ordId;
    $resultArr[2] = $InitOrderIdFromMobApp;
    $resultArr[3] = $accId;
    $resultArr[4] = $currTotal;
    
    
    
   // send_debug_syslog($currTotal."   acc:".$accId."   dttm:".$currDttm,"order");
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
    

      
    $newSTAGE = "2";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='AUTO_PAYMENT';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        if($row100[1]=="1"){  $newSTAGE = "3"; }
    }
    $rs100->free();

    
    
    
    $ordId = "-1";
    $OrderArrSize = sizeof(($inParamsArr[1]));
    
    
    //DEBUG---------------------
    $inData = "001_20 accId:$accId    accName:$accName   accStage:$accStage    accTblId:$accTblId   currUSER_ID:$currUSER_ID  OrderArrSize:$OrderArrSize";
    $myDebugData = "001_20    inParams:  ".  $conn->real_escape_string($inData);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    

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
            str_replace(",",".",$olPrice);
            
            $olStage =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][5]);
            $olSrvorderId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][6]);
            $olPrlistId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][8]);
            
            $sql30 = "UPDATE orderlines SET qty='$olQty',price='$olPrice',fk_pricelists='$olPrlistId',stage='$newSTAGE' WHERE id='$olId'";            
            $conn->query($sql30);
            
            
            //DEBUG---------------------
            $myDebugData = "001_20    ord:$ord:  sql30:".  $conn->real_escape_string($sql30);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
            
            
            $remlnArrSize = sizeof($inParamsArr[1][$ord][7][$ol][10]);
            for ($remln=0; $remln< $remlnArrSize; $remln++){
                $remlnId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][0]);
                $remlnName = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][1]);
                $remlnQty = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][2]);
                $remlnPrice = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][3]);
                str_replace(",",".",$remlnPrice);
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
        
        //DEBUG---------------------
        $myDebugData = "001_20    ord:$ord:  sql222:".  $conn->real_escape_string($sql222);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        
    }//end for ord
    $sql233 = "UPDATE `accounts` SET stage='$newSTAGE' WHERE id='$accId'";
    $conn->query($sql233);
    
    //DEBUG---------------------
    $myDebugData = "001_20    ord:$ord:  sql233:".  $conn->real_escape_string($sql233);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
        
    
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
        $ordId = $CHECK_OrdersArr[$ord];
        $sql20 = "SELECT count(id), min(stage) FROM `orderlines` WHERE fk_orders='$ordId'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $newSTAGEorder = $row20[1];
        }
        $rs20->free();
                
        $sql22 = "UPDATE `orders` SET stage='$newSTAGEorder' WHERE id='$ordId'";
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
    
    
    
    $conn->close();
    
    $newParId = GoMakeParastatiko("-1","-1",$OLidsWorkedArray);
    $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
    exec($PrintParastatikoCommand);
   
    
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











if ($ok == 1 && $param == "001_22"){     //MASS ISSUE INVOICE  OR receipt   FROM INSIDE OR DELIVERY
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
    
    $postFLT =  $conn->real_escape_string($inParamsArr[1]);
    if($postFLT==""){$postFLT="%";}
   
    $inAccIdsArr =array();
    $inAccIdsArr = $inParamsArr[2];
    
           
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
    
    
    if($postFLT=="-2"){
        //DELIVERY
        $newSTAGE = "3";
        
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
    
    
    
    $OLidsWorkedArray = array();
    $openAccountsIdsArrSize = sizeof($openAccountsIdsArr);
    for ($acc=0; $acc< $openAccountsIdsArrSize; $acc++){
        $currAccId =  $openAccountsIdsArr[$acc];
        $OLidsWorkedArray[$acc] = array();
        $OrderIdArr = array();
        
        $currTotal = 0;
        $currWaiterId = "-1";
        
        $sql20 = "SELECT id,dttm,fk_waiters FROM `orders` WHERE fk_accounts='$currAccId' AND stage='1'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            array_push($OrderIdArr, $row20[0]);
            $currWaiterId =  $row20[2];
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
          
            $sql32 = "UPDATE `orders` SET stage='$newSTAGE' WHERE id='$ordId' AND stage='1' ";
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
            $ordId = $CHECK_OrdersArr[$ord];
            $sql20 = "SELECT count(id), min(stage) FROM `orderlines` WHERE fk_orders='$ordId'";
            $rs20 = $conn->query($sql20);
            while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
                $newSTAGEorder = $row20[1];
            }
            $rs20->free();
            
            $sql22 = "UPDATE `orders` SET stage='$newSTAGEorder' WHERE id='$ordId'";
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
        usleep(1850000);
        exec($PrintParastatikoCommand);
    }
     
    
 
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $OLidsWorkedArray;
    $resultArr[2] = $openAccountsIdsArr;
    $resultArr[3] = $sql10;
    // $resultArr[4] = $sql25;
    // $resultArr[5] = $sql30;
    // $resultArr[6] = $sql40;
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
    
    
    $DELTABLEDATA_ONPAY = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'DELTABLE_ONPAY'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DELTABLEDATA_ONPAY = $row100[1];     }
    $rs100->free();
 
    
    
    
    /*
    //DEBUG---------------------
    $inData = "001_30  accId:$accId    accName:$accName   accStage:$accStage    accTblId:$accTblId   currUSER_ID:$currUSER_ID  ";
    $myDebugData = "001_30    inParams:  ".  $conn->real_escape_string($inData);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    
    $newSTAGE = "3";
       
    $ordwaiterId = "-1";
    $ordId = "-1";
    $OrderArrSize = sizeof($inParamsArr[1]);
    for ($ord=0; $ord< $OrderArrSize; $ord++){
        $ordId =  $conn->real_escape_string($inParamsArr[1][$ord][0]);
        $ordwaiterId = $conn->real_escape_string($inParamsArr[1][$ord][3]);
        
        $ordlnArrSize = sizeof($inParamsArr[1][$ord][7]);
        
        
        /*
        //DEBUG---------------------
        $myDebugData = "001_30  OrderArrSize:$OrderArrSize   ordId:$ordId    ordlnArrSize:$ordlnArrSize    ";
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        */
        
        
        for ($ol=0; $ol< $ordlnArrSize; $ol++){
            $MYolId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][0]);
            $olItemId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][1]);
            $olItemName =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][2]);
            $olQty =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][3]);
            $olPrice =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][4]);
            str_replace(",",".",$olPrice);
            
            $olStage =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][5]);
            $olSrvorderId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][6]);
            $olPrlistId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][8]);
            
            
            
            if($DELTABLEDATA_ONPAY=="0"){
                $sql30 = "UPDATE orderlines SET stage='$newSTAGE' WHERE id='$MYolId'";
            }else{
                $sql30 = "DELETE FROM orderlines  WHERE id='$MYolId'";
            }
            $conn->query($sql30);
            
            
            
            /*
            //DEBUG---------------------
            $inData = "DEBUG  sql30:$sql30      ";
            $myDebugData = "001_20    inParams:  ".  $conn->real_escape_string($inData);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
            */
            
            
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
        $ordId = $CHECK_OrdersArr[$ord];
        $sql20 = "SELECT count(id), min(stage) FROM `orderlines` WHERE fk_orders='$ordId'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $newSTAGEorder = $row20[1];
        }
        $rs20->free();
        
        $sql22 = "UPDATE `orders` SET stage='$newSTAGEorder' WHERE id='$ordId'";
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
    $sql10 = "SELECT count(id),min(stage) from `orders` WHERE fk_accounts='$accId'";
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
      
    
    
    //********************************
    
  
    
    
     
    $olIds = implode(',', $OLidsWorkedArray);
    $sql50 = "INSERT INTO payments (dttm,fk_waiters,fk_accounts,parastatika_ids,ol_ids)
                    VALUES ('$currDttm','$payWaiterId','$accId','','$olIds');";
    send_debug_syslog($sql50,"payed");
    
    if($DELTABLEDATA_ONPAY=="0"){
        $conn->query($sql50);
        $NewPayId = $conn->insert_id;
    }
    
    $PayArrSize = sizeof($inParamsArr[3]);
    for ($p=0; $p< $PayArrSize; $p++){
        $payTypeId = $inParamsArr[3][$p][0];
        $payTypeVal = $inParamsArr[3][$p][3];
        if($payTypeVal>0){
            send_debug_syslog($payTypeId." - ". $payTypeVal,"pay");
            
            if($DELTABLEDATA_ONPAY=="0"){
                $sql55 = "INSERT INTO paymentlines (ammount,fk_payments,fk_paytypes) 
                        VALUES ('$payTypeVal','$NewPayId','$payTypeId');";
                $conn->query($sql55); 
            }
        }
        
    }
    
      
    
    $conn->close();
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $sql10;
    $resultArr[2] = $sql20;
    $resultArr[3] = $sql30;
    $resultArr[4] = $sql40;
    $resultArr[5] = $sql50;
    $resultArr[5] = $sql55;
    $resultArr[6] = $OLidsWorkedArray;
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
    
    
    $newSTAGE = "3";
     
    
    
    $openAccountsIdsArr = array();
    $sql10 = "SELECT t1.id,t1.`name` FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id
                WHERE t1.dttm>='$TodayBeginDttm' AND t1.stage='2' AND t2.fk_posts LIKE '$postFLT'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($openAccountsIdsArr, $row10[0]);
    }
    $rs10->free();
    
    
    
    $OLidsWorkedArray = array();
    $openAccountsIdsArrSize = sizeof($openAccountsIdsArr);
    for ($acc=0; $acc< $openAccountsIdsArrSize; $acc++){
        $ordwaiterId="-1";
        $currAccTotal = 0;
        $currAccId =  $openAccountsIdsArr[$acc];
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
        $sql55 = "INSERT INTO payments (dttm,fk_paytypes,fk_waiters,fk_accounts,ammount,parastatika_ids,ol_ids)
                    VALUES ('$currDttm','1','$ordwaiterId','$currAccId','$currAccTotal','','$olIds');";
        $conn->query($sql55);
        
        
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
            $ordId = $CHECK_OrdersArr[$ord];
            $sql20 = "SELECT count(id), min(stage) FROM `orderlines` WHERE fk_orders='$ordId'";
            $rs20 = $conn->query($sql20);
            while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
                $newSTAGEorder = $row20[1];
            }
            $rs20->free();
            
            $sql22 = "UPDATE `orders` SET stage='$newSTAGEorder' WHERE id='$ordId'";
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
        
        
        
        
        
        
        
        //+++++++++++++++++++++++++++++++++++++
        
        
    }//end for acc  1
    
    
    
    
    
    $conn->close();
    
    
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $OLidsWorkedArray;
    $resultArr[2] = $sql55;
    // $resultArr[3] = $sql20;
    // $resultArr[4] = $sql25;
    // $resultArr[5] = $sql30;
    // $resultArr[6] = $sql40;
    echo json_encode($resultArr);
    
}












if ($ok == 1 && $param == "001_34"){     //TAKE AWAY PAYMENT   (ALTER CASH)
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
    $currMode =  $conn->real_escape_string($inParamsArr[0]);   //-1  use account    -2   use payment id
    $accId =  $conn->real_escape_string($inParamsArr[1]);
    $accTotal =  $conn->real_escape_string($inParamsArr[2]);
       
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
        $payId =  $conn->real_escape_string($inParamsArr[4]);
        
    }
    
    
    $sql10 = "DELETE FROM paymentlines WHERE fk_payments='$payId'";
    $conn->query($sql10);
    
    $PayArrSize = sizeof($inParamsArr[3]);
    for ($x=0; $x< $PayArrSize; $x++){
        $currPayTypeId = $conn->real_escape_string(   $inParamsArr[3][$x][0]);
        $currPayTypeValue = $conn->real_escape_string($inParamsArr[3][$x][3]);
        str_replace(",",".",$currPayTypeValue);
        
        /*
        //DEBUG---------------------
        $myDebugData = " payId:$payId  accId:$accId  currPayTypeId:$currPayTypeId    currPayTypeValue:$currPayTypeValue ";
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        */
        
        if($currPayTypeValue>0){
            $sql20 = "INSERT INTO paymentlines (fk_payments,fk_paytypes, ammount) VALUES ('$payId','$currPayTypeId','$currPayTypeValue')";
            $conn->query($sql20);
        }
        
    }
    
    $conn->close();
    
    
    $inParamsArrSTR = implode(',', $inParamsArr);
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $sql05;
    $resultArr[2] = $sql20;
    $resultArr[3] = $inParamsArrSTR;
    $resultArr[4] = implode(',', $inParamsArr[3]);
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
    
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $OLinesToPrinJSONArr;
    $resultArr[2] = $PrintProxeiroCommand;
    $resultArr[3] = $OLidsWorkedArray;

    echo json_encode($resultArr);
    
}









if ($ok == 1 && $param == "001_50"){   //MOVE TABLE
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
    $NewTableId =  $conn->real_escape_string($inParamsArr[3]);
    
    $OLidsWorkedArray = array();
    
    $accId =  $conn->real_escape_string($inParamsArr[0][0]);
    $accName =  $conn->real_escape_string($inParamsArr[0][1]);
    $accStage =  $conn->real_escape_string($inParamsArr[0][2]);
    $accTblId =  $conn->real_escape_string($inParamsArr[0][4]);
    $currUSER_ID =  $conn->real_escape_string($inParamsArr[2]);
    if($accTblId=="-1"){$accTblId="1";}
    
    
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
        
        
        $sql10 = "INSERT INTO `accounts` (`name`,dttm,stage,fk_customers,fk_tables) VALUES ('$NewAccName','$currDttm','$accStage','1','$NewTableId')";
        $conn->query($sql10);
        $NewAccId = $conn->insert_id;
    }
      
    $ordId = "-1";
    $OrderArrSize = sizeof($inParamsArr[1]);
    for ($ord=0; $ord< $OrderArrSize; $ord++){
        $ordStage = $conn->real_escape_string($inParamsArr[1][$ord][2]);
        $ordwaiterId = $conn->real_escape_string($inParamsArr[1][$ord][3]);
        $sql20 = "INSERT INTO `orders` (dttm,stage,fk_accounts,fk_waiters,userid) VALUES ('$currDttm','$ordStage','$NewAccId','$ordwaiterId','$currUSER_ID')";
        $conn->query($sql20);
        $ordId = $conn->insert_id;
        
        $ordlnArrSize = sizeof($inParamsArr[1][$ord][7]);
        for ($ol=0; $ol< $ordlnArrSize; $ol++){
            $olId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][0]);
            $olItemId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][1]);
            $olItemName =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][2]);
            $olQty =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][3]);
            $olPrice =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][4]);
            str_replace(",",".",$olPrice);
            
            $olStage =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][5]);
            $olSrvorderId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][6]);
            $olPrlistId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][8]);
            
            $sql30 = "UPDATE orderlines SET fk_orders='$ordId'  WHERE id='$olId'   ";             
            $conn->query($sql30);
            array_push($OLidsWorkedArray,$olId);
        }//end for ol
    }//end for ord
    
    
    
    //OK Do Some cleanup
    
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
    
    
    
    
    $conn->close();
    
    // $accTblId   $NewTableId
    
    $OLinesToPrinCOMMAdataArr = implode(',', $OLidsWorkedArray);
    $PrintMOVECommand="php print_movetbl.php  $NewTableId $accTblId $OLinesToPrinCOMMAdataArr > /dev/null &";
    exec($PrintMsgCommand);
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $sql05;
    $resultArr[2] = $sql06;
    $resultArr[3] = $sql10;
    $resultArr[4] = $sql20;
    $resultArr[5] = $sql30;
    $resultArr[6] = $PrintMsgCommand;
    $resultArr[7] = $sql60;
    $resultArr[8] = $sql65;
    $resultArr[9] = $sql70;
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
   
    $sql10 = "UPDATE orders SET fk_waiters='$NewWaiterId' WHERE fk_accounts='$AccId'";
    $conn->query($sql10);
    
      
    $conn->close();
    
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
            str_replace(",",".",$olPrice);
            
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
    
    
    $sql10 = "SELECT t1.id,t2.fk_pargroups 
                FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id  
               WHERE t1.id='$ParId'"  ;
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
    
    
    
    
    $conn->close();
    
    
    $PrintParastatikoCommand="php print_parastatika.php ".$newParastId." > /dev/null &";
    exec($PrintParastatikoCommand);
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $sql10;
    $resultArr[2] = $sql20;
    $resultArr[3] = $sql30;
    $resultArr[4] = $sql40;
    $resultArr[5] = $newParId;
    $resultArr[6] = $sql50;
    echo json_encode($resultArr);
    
}











if ($ok == 1 && $param == "420_00"){     //TAKE AWAY PAYMENT   (ALTER CASH)
        
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $newParId = $conn->real_escape_string($inParamsArr[1]);
    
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
    
    $conn->close();
    
    
    $PrintKitchenPrintsCommand="php print_kitchen.php ".$ordId." > /dev/null &";
    exec($PrintKitchenPrintsCommand);
    
    
    
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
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