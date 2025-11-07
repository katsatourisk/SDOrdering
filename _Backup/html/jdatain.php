<?php
session_start();

//mHeaders.put("Content-Type", "application/json");

ini_set('default_charset', 'utf-8');
ini_set('max_execution_time', 300);

$ok=0;
$lifetime=18000;

//$currentusrid = '1';
//$currCustomerId = '1';

$LogSrv_Host = "0.0.0.0";
$LogSrv_Prt ="514";



$OriginFromAndroid = 0;


$_SESSION['data']   = array();
$_SESSION['data']['Command'] = "NONE";
$_SESSION['data']['FromTableId'] = "0";
$_SESSION['data']['ToTableId'] = "0";
$_SESSION['data']['FromTableNum'] = "0";
$_SESSION['data']['ToTableNum'] = "0";
$_SESSION['data']['FromEcrParId'] = "0";
$_SESSION['data']['ToEcrParId'] = "0";






setcookie(session_name(),session_id(),time()+$lifetime);
if (isset($_SESSION['sessionactive'])){
   // $currentusrid = $_SESSION['usr_id'];
   // $currCustomerId = $_SESSION['cust_id'];
    $ok=1;
   // $LogSrv_Host = $_SESSION['LogSrvHost'];
   // $LogSrv_Prt = $_SESSION['LogSrvPort'];
}

require ("RSfunctions.php");





$DebugON = "0";
$debugParam = "001_94xxxx";
//420_00






$ok=1;

$param = "NONE";
$inParamsArr = array();
$resultArr =  array();

//$inParamsArrParLineIds
$inParamsArrParLineIds=array();

$mypost = file_get_contents('php://input');
$MyJData = json_decode(stripslashes($mypost));

$inDataArrSize=0;
try {
    $inDataArrSize = sizeof($MyJData);
}catch(Exception $e) {
    // echo 'Message: ' .$e->getMessage();
}




if( isset($_POST["param"]) ) {
    $param = $_POST['param'];
    $inParamsArr = $_POST['jDataArr'];
    if($param!='' && $param!="NONE" && sizeof($inParamsArr)>0){
        $ok=1;
        ////LogDebugData("OK TO GO!!!! " + $param);
    }
    
    $serverIP = $_SERVER["SERVER_ADDR"];
    //$DebugText = "JDATAIN at $serverIP  POST  param:$param   DATA: ".json_encode($inParamsArr);;
    //send_debug_syslogFromNonSession($DebugText);
    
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
    $inParamsArr[2]= array();
    $inParamsArr[2][0]="0";
    $inParamsArr[3] = array();
    $inParamsArr[4] = array();
    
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
            $inParamsArr[0][9] =  $MyRec->x9;
            $inParamsArr[0][10] =  $MyRec->x10;
            $inParamsArr[0][11] =  $MyRec->x11;
            $inParamsArr[0][12] =  $MyRec->x12;
            $inParamsArr[0][13] =  $MyRec->x13;
            $inParamsArr[0][14] =  $MyRec->x14;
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
            $currORDER[5] = $MyRec->x5;
            $currORDER[6] = $MyRec->x6;
            $currORDER[7] = array();
            $currORDER[8] = $MyRec->x8;
            $currORDER[9] = $MyRec->x9;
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
            $currOL[9] = $MyRec->x9;
            $currOL[10] = array();
            $currOL[11] = $MyRec->x11;
            $currOL[12] = $MyRec->x12;
            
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
            $mycurrOLRemark[7] = $MyRec->x7;
            $mycurrOLRemark[8] = $MyRec->x8;
            $mycurrOLRemark[9] = $MyRec->x9;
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
            $currPayRec[4] = $MyRec->x4;
            $currPayRec[5] = $MyRec->x5;
            array_push(($inParamsArr[3]), $currPayRec);
            $prevKey=$currKey;
        }
        
        
        if($thisKey=="5a"){
            $currKey="5a";
            $MyDebugData .=" KEY ($prevKey-> $thisKey) |";            //$prevKey=$currKey;
            $currPayRec=array();
            $inParamsArr[4] = $MyRec->x0;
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
        
        
        
        if($thisKey=="5z"){
            $currKey="5z";
            $MyDebugData .=" KEY ($prevKey-> $thisKey) |";            //$prevKey=$currKey;
            $currPayRec=array();
            $inParamsArr[2] =array();
            $inParamsArr[2][0] = $MyRec->x0;
            $prevKey=$currKey;
        }
        
        
        
        //Delivery Boy Barcode Assigmnet   DeliveryBoyId
        if($thisKey=="5e"){
            $currKey="5e";
            
            $MyDebugData .=" KEY ($prevKey-> $thisKey) |";            //$prevKey=$currKey;
            $inParamsArr[0] ="-1";
            $inParamsArr[1] ="-2";
            $inParamsArr[2] = array();
            $inParamsArr[3] = $MyRec->x3;
            $prevKey=$currKey;
        }
        

        //Delivery Boy Barcode Assigmnet  ArrList accIds
        if($thisKey=="5f"){
            $currKey="5f";
            $MyDebugData .=" KEY ($prevKey-> $thisKey) |";            //$prevKey=$currKey;
            $currAccId = $MyRec->x0;         
            array_push(($inParamsArr[2]), $currAccId);
            $prevKey=$currKey;
        }
        
        
        
        
        if($thisKey=="5g"){
            $currKey="5g";    //WaiterCallMessage From Sender
            
            $MyDebugData .=" KEY ($prevKey-> $thisKey) |";            //$prevKey=$currKey;
            $inParamsArr[0] = $MyRec->x0;
            $inParamsArr[1] = $MyRec->x1;
            $inParamsArr[2] = $MyRec->x2;
            $inParamsArr[3] = $MyRec->x3;
            $prevKey=$currKey;
        }
        
        
        if($thisKey=="5h"){
            $currKey="5h";    //WAITER_CALLS_140_MARK_AS_READ 
            
            $MyDebugData .=" KEY ($prevKey-> $thisKey) |";            //$prevKey=$currKey;
            $inParamsArr[0] = $MyRec->x0;
            $inParamsArr[1] = $MyRec->x1;
            $prevKey=$currKey;
        }
        
        
        
        if($thisKey=="parGroup"){
            $currKey="parGroup";    //SetParGroup
            
            $MyDebugData .=" KEY ($prevKey-> $thisKey) |";            //$prevKey=$currKey;
            $inParamsArr[2][0] = $MyRec->x0;
            $prevKey=$currKey;
        }
        
        //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
        if($thisKey=="parIds"){
            $currKey="parIds";    
            
            $MyDebugData .=" KEY ($prevKey-> $thisKey) |";            //$prevKey=$currKey;
            $currParId = $MyRec->x0;
            array_push(($inParamsArr[1]), $currParId);
            $prevKey=$currKey;
            
            $inParamsArr[2] = array();
            $inParamsArr[2][0] = "0";
            $inParamsArr[2][1] = "1";
        }
        
        
        //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
        // array_push($ParLineIdsArr, $ParastArr[$i][11][$pl]);
        
        if($thisKey=="parlineIds"){
            $currKey="parlineIds";
                      
            $MyDebugData .=" KEY ($prevKey-> $thisKey) |";            //$prevKey=$currKey;
            $currParLineId = $MyRec->x0;
            
            array_push($inParamsArrParLineIds, $currParLineId);
            $prevKey=$currKey;
            
        }
        
        
        
        
        
        
        if($thisKey=="payArr"){
            $currKey="payArr";
            $MyDebugData .=" KEY r ($prevKey-> $thisKey) |";
            $currRecord = array();
            $currRecord[0] = $MyRec->x0;
            $currRecord[1] = $MyRec->x1;
            $currRecord[2] = $MyRec->x2;
            $currRecord[3] = $MyRec->x3;
            $currRecord[4] = $MyRec->x4;
            $currRecord[5] = $MyRec->x5;
            $currRecord[6] = $MyRec->x6;
            array_push(($inParamsArr[3]), $currRecord);
            // $MyDebugData .=" INSERT_OLREMARK! on itemid:$currOL[0]   remarkId: $currRecord[1]    |";            
            $prevKey=$currKey;
            
        }
 
        
        /*
        if($thisKey=="99"){
            $currKey="99";
            
            $MyDebugData .=" KEY ($prevKey-> $thisKey) |";            //$prevKey=$currKey;
            $currPayRec=array();
            $inParamsArr[3] = $MyRec->x0;
            $prevKey=$currKey;
        }
        */
        
        $MyDebugData .=" .. EOL ..| ";
        
    }
    
    
    
    
    
    
    
    
    //LAST ITEM001
    $MyDebugData .=" #LAST ITEM KEY# ($prevKey-> $thisKey) |";
    
    if(($prevKey=="3" && $currKey=="4") || ($prevKey=="4" && $currKey=="4") || ($prevKey=="4" && $currKey=="3")  || ($prevKey=="3" && $currKey=="3")  || ($prevKey=="2" && $currKey=="3") 
        || ($prevKey=="3" && $currKey=="5")|| ($prevKey=="4" && $currKey=="5") || ($prevKey=="5" && $currKey=="5") || ($prevKey=="2" && $currKey=="3")
        || ($prevKey=="3" && $currKey=="6")|| ($prevKey=="4" && $currKey=="6") || ($prevKey=="5" && $currKey=="6") 
        ||  $currKey=="5a"  ||  $currKey=="5b" || $currKey=="5z"  || $currKey=="5e" || $currKey=="5f" || $currKey=="5g" || $currKey=="5h" || $currKey=="parGroup" 
        || $currKey=="parIds" || $currKey=="payArr" || $currKey=="parlineIds"){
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









// if ($ok == 1 && $param == "001_10"){   //PUT NEW ORDER IN SYSTEM
// if ($ok == 1 && $param == "001_12"){  //FIX FUTURE ORDERS
// if ($ok == 1 && $param == "001_16"){  //UPDATE Future
// if ($ok == 1 && $param == "001_20"){     //ISSUE  PROSORINO  INVOICE  OR receipt
// if ($ok == 1 && $param == "001_22_InsideTables"){       //  Mass Issue Stage 2 (TEMP) Parastastatika on Tables
// if ($ok == 1 && $param == "001_23_Delivery"){
// if ($ok == 1 && $param == "001_24_Delivery"){     //Delivery Change Chosen ParGroup   (Delivery ParGroup BTN)
// if ($ok == 1 && $param == "001_30"){     // GET PAYED AND issue Final PArastatiko  2024-2025
// if ($ok == 1 && $param == "001_31"){     // GET PAYED AND issue Final PArastatiko  2024-2025   TAMEIAKH MAT AUTO MOVE TBL IF PARTIAL RECEIPT

// if ($ok==1 && $param == "001_50"){   //MOVE TABLE
// if ($ok == 1 && $param == "001_90_DELTIOPARAGGELIAS"){     //AKYROTIKO DELTIOY PARAGGELIAS
// if ($ok == 1 && $param == "001_92"){     //AKYROSI PARAGGELIAS DELIVERY (DEN EINAI TRAPEZI KAI DEN EXEI EKDOTHEI DELTIO PARAGGELIAS)
// if ($ok == 1 && $param == "001_94"){     //AKYROTIKO - ΠΙΣΤΩΤΙΚΟ ΠΑΡΑΣΤΑΤΙΚΟΥ
// if ($ok == 1 && $param == "001_96"){     //REPRINT DELIVERY NOTE
// if ($ok == 1 && $param == "WAITER_CALLS_FROM_SENDER"){
// if ($ok == 1 && $param == "WAITER_CALLS_140_DELIVERIES"){
//if ($ok == 1 && $param == "WAITER_CALLS_140_MARK_AS_READ"){
// if ($ok == 1 && $param == "105_00"){     //TIMOLOGIO APO APODEIXI LIANIKIS
// if ($ok == 1 && $param == "420_00"){     // PRINT PARASTATIKA



// if ($ok == 1 && $param == "600_10"){     // RESEND POS - NEW SIGNATURE
// if ($ok == 1 && $param == "600_20"){     // RESEND POS - Check Payment Status




// if ($ok == 1 && $param == "850_10"){     // GET PENDING DELTIA PARAGGELIAS FROM PAROXO
// if ($ok == 1 && $param == "850_20"){     // ISSUE PENDING DELTIA PARAGGELIAS FROM PAROXO




// if ($ok == 1 && $param == "888_10"){     // AUTOMATION_OFF
// if ($ok == 1 && $param == "888_11"){     // AUTOMATION_ON
// if ($ok == 1 && $param == "889_10"){     // SUPERADMIN ON;
// if ($ok == 1 && $param == "889_30"){     // SUPERADMIN OFF
// if ($ok == 1 && $param == "910_00"){     // TEST PRINTERS









if($DebugON=="1"){
    $debugTXT = "JDATAIN BEGIN ##################  $param  inParamsArr:".json_encode($inParamsArr);
    LogDebugDataInTempTable($debugTXT);
}








//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
/*
 * 
 *     if($DebugON=="1" && $debugParam==$param){
        $conn->query("DELETE FROM `temp`");
        $currDttm = getCurrentMysqlDateTime
        
        
 if($DebugON=="1" && $debugParam==$param){
 $debugTXT = "JDATAIN $param  sqlCHECK: $sqlCHECK ";
 $debugTXT = $conn->real_escape_string($debugTXT);
 $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
 $conn->query($debugSQL);
 }
 */
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO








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
    
    
    //$DebugON="0";
    $SalesMode="INSIDE";
    
    $InitOrderIdFromMobApp = "-1";
    
    $INaccId = $conn->real_escape_string($inParamsArr[0][0]);
    $accId =  $conn->real_escape_string($inParamsArr[0][0]);
    $accName =  $conn->real_escape_string($inParamsArr[0][1]);
    $accStage =  $conn->real_escape_string($inParamsArr[0][2]);
    $accTblId =  $conn->real_escape_string($inParamsArr[0][4]);
    $ordwaiterId =  $conn->real_escape_string($inParamsArr[0][5]);
    
    $PARGROUP = "0";
    try {
        $PARGROUP =  $conn->real_escape_string($inParamsArr[2][0]);
    } catch (Exception $e11) {
        $PARGROUP = "0";
    }
    
    if($accId>0){ $PARGROUP = "0";}  //Follow Older ParGroup Selection
    
       
    
    
    
    
    $currUSER_ID = "1";
    try {
        $currUSER_ID =  $conn->real_escape_string($inParamsArr[0][15]);
    } catch (Exception $e) {
        //DO NOTHING
    }
    if($currUSER_ID==""){$currUSER_ID="1";}
    if($ordwaiterId<1){$ordwaiterId="1";}
    if($accTblId=="-1"){$accTblId="1";}

    $currCUSTOMER_ID =  $conn->real_escape_string($inParamsArr[0][8]);
    if($currCUSTOMER_ID==""){$currCUSTOMER_ID="1";}

    $inOrderDTTM =  $conn->real_escape_string($inParamsArr[0][3]);
    
    $currUserTypedNotes =  $conn->real_escape_string($inParamsArr[0][10]);
    
    $currIsFutureOrder ="0";
    $currPickedByCustomer ="0";
    $currFutureDttm = $currDttm;
    
    $PaymentsArr = array();
    
    try{
        $PaymentsArr = $inParamsArr[3];
        $PaymentsArrSize =  sizeof($PaymentsArr);
        for ($n=0; $n< $PaymentsArrSize; $n++){
            $PaymentsArr[$n][0] = $conn->real_escape_string($PaymentsArr[$n][0]);
            $PaymentsArr[$n][1] = $conn->real_escape_string($PaymentsArr[$n][1]);
            $PaymentsArr[$n][2] = $conn->real_escape_string($PaymentsArr[$n][2]);
            $PaymentsArr[$n][3] = $conn->real_escape_string($PaymentsArr[$n][3]);
        }
    }catch (Exception $e1) {
        //DO NOTHING
    } catch (\Throwable $e2) {
        //do something when Throwable is thrown
    }
    
    
    
            
    
    
    if($DebugON=="1" && $debugParam==$param){
        
        $conn->query("DELETE FROM `temp`");
        
        $currDttm = getCurrentMysqlDateTime();
        
        $DebugTxt = "JDATAIN $param BEGIN #############################################################";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
        
        /*
        $DebuggArrToTxt = json_encode($inParamsArr);
         // $DebuggArrToTxt = convertArrayToString($inParamsArr);
        $DebugTxt = "JDATAIN  $param   DebuggArrToTxt:  $DebuggArrToTxt  ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
        */
        
        
        $ordlnArrSize = sizeof($inParamsArr[1][0][7]);
        $DebugTxt = "JDATAIN $param ordlnArrSize: $ordlnArrSize";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
        
        
        
        
        
        
        
        
        
        $DebuggArrToTxt = json_encode($inParamsArr[1][0][7]);
        // $DebuggArrToTxt = convertArrayToString($inParamsArr);
        $DebugTxt = "JDATAIN  $param   DebuggArrToTxt:  $DebuggArrToTxt  ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
        
        
        
  }
        
    
    $OK_TO_GO = 0;
    try{
        $firstOlId = $inParamsArr[1][0][7][0][0];
        //$DebugTxt = "JDATAIN $param firstOlId: $firstOlId";
        //$DebugTxt=  $conn->real_escape_string($DebugTxt);
        //$sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        //$conn->query($sql_debug);
        if($firstOlId=="-1"){ $OK_TO_GO = 1;}
        
    }
    catch (Exception $ex){
        $DebugTxt = "JDATAIN $param firstOlId: NOT FOUND!!!!!";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
   
       
    
    
    
    
    //************************************************  CHECK IF DOUBLE COMMAND  *******************
    $TestDttm = getCurrentMysqlDateTime();
    $TodayBeginDttm = getTodayBeginDttm();
    $LastOrderDttm = $inOrderDTTM;
    $LastAccId = "-99";
    $LastTblId = "-99";
    $DtDiffinSeconds="9999";
    $sqlCHECK = "SELECT '0', UNIX_TIMESTAMP('$TestDttm') - UNIX_TIMESTAMP(dttm) AS dtdiff , indttm, fk_accounts, fk_tables 
                   FROM comlog WHERE dttm> '$TodayBeginDttm' AND fk_tables='$accTblId' AND  `comm`='001_10' ORDER BY id DESC LIMIT 1;";
    
    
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
     
     //Check If There Are OrderLines
     
     
     
     
     
    
    //************************************************  CHECK IF DOUBLE COMMAND  END  *******************
    
     
     $newSTAGE = "1";
     $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='AUTO_APODEIXI';";
     $rs100 = $conn->query($sql100);
     while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
         if($row100[1]=="1" && $SalesMode!="DELIVERY"){  $newSTAGE = "2"; }
     }
     $rs100->free();
     
     
     
    
    
    //   if delivery -------------------------------------
    if($accId=="-2"){
        
        $newSTAGE = "1";
        
        $sql06="SELECT t1.id,t1.`name` FROM `tables` t1 LEFT JOIN posts t2 ON t1.fk_posts=t2.id WHERE t2.isdelivery='1' AND t2.isactive=1 AND t1.isactive=1";
        $rs06 = $conn->query($sql06);
        while ($row06 = $rs06->fetch_array(MYSQLI_NUM)) {
            $accTblId = $row06[0];
        }
        $rs06->free();
        if($accName==""){$accName="DELIVERY";}
        $SalesMode="DELIVERY";
        
        $currIsFutureOrder="0";
        $currPickedByCustomer="0";
        $currFutureDttm=$currDttm;
        
        //Delivery
        try {
            $currIsFutureOrder =  $conn->real_escape_string($inParamsArr[0][11]);
            $currPickedByCustomer =  $conn->real_escape_string($inParamsArr[0][12]);
            $currFutureDttm =  $conn->real_escape_string($inParamsArr[0][13]);
        } catch(Exception $e) {
            $currIsFutureOrder ="0";
            $currPickedByCustomer ="0";
            $currFutureDttm = $currDttm;
        }
        
        if($currIsFutureOrder==""){$currIsFutureOrder="0";  $currFutureDttm = $currDttm;}
        if($currPickedByCustomer==""){$currPickedByCustomer="0";}
        if($currFutureDttm=="0"){
            $currFutureDttm=$currDttm;
        }
        //Delivery end
        
    }//end  if delivery ----
    
    

    
    //   if takeaway   
    if($accId == "-3"  || $accId == "-6" ){
        $newSTAGE = "3";
        $sql07="SELECT t1.id,t1.`name` FROM `tables` t1 LEFT JOIN posts t2 ON t1.fk_posts=t2.id WHERE t2.istakeaway='1' AND t2.isactive=1 AND t1.isactive=1";
        $rs07 = $conn->query($sql07);
        while ($row07 = $rs07->fetch_array(MYSQLI_NUM)) {
            $accTblId = $row07[0];
        }
        $rs07->free();
        if($accName == ""){$accName= "TAKEAWAY";}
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

    
    $PRINT_DELIVERYNOTE = "0";
    
    
    
  
    
    
    
    
    if($OK_TO_GO==1){
        //########################################################################
        
        if($PARGROUP=="0"){
            $sql100 = "SELECT t1.id,t2.fk_pargroups  FROM `tables` t1 LEFT JOIN posts t2 ON t1.fk_posts=t2.id WHERE t1.id='$accTblId'";
            $rs100 = $conn->query($sql100);
            while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
                $PARGROUP =  $row100[1];
            }
            $rs100->free();
        }
        
        
         $InitInAccId = $accId;
        //     in             delivery       takeaway         New From Android       New AndroidTakeAway
        if($accId=="-1" || $accId=="-2" || $accId =="-3" || $accId =="-5" || $accId =="-6"){   
            $sql10 = "INSERT INTO `accounts` (`name`,dttm,stage,fk_customers,fk_tables,remarks,isfuture,pickedbycust,begindttm, pargroupid) 
                    VALUES ('$accName','$currFutureDttm','$newSTAGE','$currCUSTOMER_ID','$accTblId','$currUserTypedNotes','$currIsFutureOrder','$currPickedByCustomer',
                    '$currDttm', '$PARGROUP' )";
            $conn->query($sql10);
            $accId = $conn->insert_id;
        }
         
        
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
        
        
        if($InitInAccId>0){
            $ExistingUserTypesNotes = "";
            $sql18 = "SELECT id,IFNULL(remarks,'..') FROM accounts WHERE id='$InitInAccId'";
            $rs18 = $conn->query($sql18);
            while ($row18 = $rs18->fetch_array(MYSQLI_NUM)) {
                $ExistingUserTypesNotes = $row18[1];
            }
            $rs18->free();
            
            if(strlen($currUserTypedNotes)>1){
                $newUserTypedNotes = $ExistingUserTypesNotes."  ".$currUserTypedNotes;
                $sql19 = "UPDATE accounts SET remarks='$newUserTypedNotes' WHERE id='$InitInAccId'";
                $conn->query($sql19);
            }
        }
       
        
        
        
        
        
        if($DebugON=="1"){
            $currDttm = getCurrentMysqlDateTime();
            $DebugTxt = "JDATAIN  $param  $currDttm   BEGIN INSERT OF ORDERS *****  ";
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        
        
        
        
        
        $ordlnIDsArr = array();
        $orderIDsArr = array();
        $currTotal = 0;
        for ($ord=0; $ord< $OrderArrSize; $ord++){
            $InitOrderIdFromMobApp = $conn->real_escape_string($inParamsArr[1][$ord][0]);
            
            $ordStage = $conn->real_escape_string($inParamsArr[1][$ord][2]);
            $ordwaiterId = $conn->real_escape_string($inParamsArr[1][$ord][3]);
            if($ordwaiterId<1){$ordwaiterId="1";}
            $sql20 = "INSERT INTO `orders` (dttm,stage,fk_accounts,fk_waiters,userid) VALUES ('$currDttm','$newSTAGE','$accId','$ordwaiterId','$currUSER_ID')";
            $conn->query($sql20);
            $ordId = $conn->insert_id;
            array_push($orderIDsArr, $ordId);
            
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
                
                $sql30 = "INSERT INTO orderlines (fk_orders,fk_items,qty,price,fk_pricelists,fk_serveorder,stage) 
                        VALUES ('$ordId','$olItemId','$olQty','$olPrice','$olPrlistId','$olSrvorderId','$newSTAGE')";
                $conn->query($sql30);
                $olId = $conn->insert_id;
                array_push($ordlnIDsArr, $olId);
                $currTotal += floatval($olPrice);
                
                $sql32 = "UPDATE items SET portions=IF(portions>=$olQty,  portions-$olQty, 0) WHERE portions>0 AND id=$olItemId";
                $conn->query($sql32);

                $ConOrderLineRemarksQTYfollowsItemQty = "1";
                //$ConOrderLineRemarksQTYfollowsItemQty =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][11]);

                $RemarksExistInOrderline="YES";
                $remlnArrSize=0;
                try {
                    $TryReadTextNoneInsteadOfarray="";
                    $TryReadTextNoneInsteadOfarray = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10]);
                    if($TryReadTextNoneInsteadOfarray=="NONE"){
                        $RemarksExistInOrderline = "NO";
                        $remlnArrSize=0;
                    }
                }
                catch(Exception $e) {
                    //echo 'Message: ' .$e->getMessage();
                    $RemarksExistInOrderline="YES";
                    $remlnArrSize = sizeof($inParamsArr[1][$ord][7][$ol][10]);
                }
                
                
                
                if($RemarksExistInOrderline=="YES"){
                    $remlnArrSize = sizeof($inParamsArr[1][$ord][7][$ol][10]);
                }else{
                    $remlnArrSize=0;
                }
               
                
                if($remlnArrSize>20){$remlnArrSize=2;}
              
                
                for ($remln=0; $remln< $remlnArrSize; $remln++){
                    $remlnId = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][0]);
                    $remlnName = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][1]);
                    $remlnQty = $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][10][$remln][2]);
                    $remlnQty = preg_replace( '/,/', '.', $remlnQty);
                    $remlnQty = str_replace(",",".",$remlnQty);
                    
                    if($ConOrderLineRemarksQTYfollowsItemQty=="0"){$remlnQty=1;}
                    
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
                    $currTotal += floatval($remlnPrice);
                }//end fro $remln
            }//end for ol
        }//end for ord
        
        
        
        
        $OLinesArrSTR   = implode (",", $ordlnIDsArr);
        
        
        
        if($DebugON=="1"){
            $currDttm = getCurrentMysqlDateTime();
            $DebugTxt = "JDATAIN  $param  $currDttm   BEGIN INSERT OF PAYMENTS *****  ";
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        
        
        
        
        //PAYMENTS   IF ANY   --------------------------------
        
        $PaymentsArrSize = sizeof($PaymentsArr);
        $PayTotal = 0;
        try{
            for ($p=0; $p< floatval($PaymentsArrSize); $p++){
                if($PaymentsArr[$p][2]>0){
                    $PayTotal += floatval($PaymentsArr[$p][2]);
                }
            }
        }catch (Exception $e) {
            //Do Something
        }
        
        
        if($PaymentsArrSize>0  && $PayTotal>0){
            
            //$PayWaiterId = $PaymentsArr[0][4];
            $sql40 = "INSERT INTO accpayments (dttm,fk_waiters,fk_accounts,fk_customers)
               VALUES ('$currDttm','$ordwaiterId','$accId','$currCUSTOMER_ID')";
            /*
            $debugTXT = "JDATAIN $param  sql40: $sql40 ";
            $debugTXT = $conn->real_escape_string($debugTXT);
            $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
            $conn->query($debugSQL);
            */
            
            $conn->query($sql40);
            $newPaymentId = $conn->insert_id;
            
            for ($p=0; $p< $PaymentsArrSize; $p++){
                $currPaytypeId = $PaymentsArr[$p][0];
                $currAmmount = $PaymentsArr[$p][2];
                $currTips = $PaymentsArr[$p][3];
                if($currAmmount>0){
                    $sql45 = "INSERT INTO accpaymentlines (ammount,fk_accpayments,fk_paytypes,tips) VALUES ('$currAmmount','$newPaymentId','$currPaytypeId','$currTips')";
                    $conn->query($sql45);
                    
                    
                    $cashCardCredit  = "0"; 
                    $sql50 = "SELECT id,cashcardcredit FROM paytypes WHERE id=$currPaytypeId";
                    $rs50 = $conn->query($sql50);
                    while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
                        $cashCardCredit =  $row50[1];
                    }
                    $rs50->free();
                    
                    if($cashCardCredit=="3" && $currCUSTOMER_ID>1){
                          $sql60 = "INSERT INTO cust_kiniseis (dttm,fk_customers,fk_cust_kintypes,aitologia,ammount,remarks, fk_parastatika, fk_paytypes) 
                              VALUES ('$currDttm','$currCUSTOMER_ID','2','RSYSTEM CREDIT','$currAmmount','','1','$currPaytypeId')";
                          $conn->query($sql60);
                    }  
                }
                
                
                
                
                
            }
            
            
            
            
            
        }//end  if($PayArrSize>0){
        
        
        /*
        //----------------------------------------------  PREDEFINED PAYMENTS
         * 
   
        
        if($AccPaymentsArrSize>0  && $PayTotal>0){
            
            $PayWaiterId = $AccPaymentsArr[0][4];
            $sql40 = "INSERT INTO accpayments (dttm,fk_waiters,fk_accounts,fk_customers)
               VALUES ('$currDttm','$PayWaiterId','$accId','$currCUSTOMER_ID')";
            $conn->query($sql40);
            $newPaymentId = $conn->insert_id;
            
            for ($p=0; $p< $AccPaymentsArrSize; $p++){
                $currPaytypeId = $AccPaymentsArr[$p][0];
                $currAmmount = $AccPaymentsArr[$p][2];
                $currTips = $AccPaymentsArr[$p][3];
                if($currAmmount>0){
                    $sql45 = "INSERT INTO accpaymentlines (ammount,fk_payments,fk_paytypes,tips) VALUES ('$currAmmount','$newPaymentId','$currPaytypeId','$currTips')";
                    $conn->query($sql45);
                }
            }
            
            
            
        }//end  if($PayArrSize>0){
        
        
        */
        
        
      
        
        
        
        /*
        //***BEFORE 2024 STYLE  ---- DEPRICIATED -------
        
        if( $SalesMode=="TAKEAWAY"){
            if($ordwaiterId<1){$ordwaiterId="1";}
            $sql50 = "INSERT INTO payments (dttm,fk_waiters,fk_accounts,parastatika_ids,ol_ids)
                        VALUES ('$currDttm','$ordwaiterId','$accId','','$OLinesArrSTR');";
            $conn->query($sql50);
            $NewPayId = $conn->insert_id;
            $sql55 = "INSERT INTO paymentlines (ammount,fk_payments,fk_paytypes) VALUES ('$currTotal','$NewPayId','1');";
            $conn->query($sql55);
        }
        */
        
        //************************************
        
        
        
        
        
        if($DebugON=="1"){
            $currDttm = getCurrentMysqlDateTime();
            $DebugTxt = "JDATAIN  $param  $currDttm   BEGIN FIX STAGE *****  ";
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        
        
        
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
        
        
        
        
        if($DebugON=="1"){
            $currDttm = getCurrentMysqlDateTime();
            $DebugTxt = "JDATAIN  $param  $currDttm   BEGIN reading generalparams settings *****  ";
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        
        
        
        $PRINT_DELIVERYNOTE = "0";
        if($SalesMode=="DELIVERY"){
            $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PRINT_DELIVERYNOTE';";
            $rs100 = $conn->query($sql100);
            while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_DELIVERYNOTE = $row100[1];     }
            $rs100->free();
        }
        
        
        
        $DELIVERYNOTE_PRINTER2 = "0.0.0.0";
        $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='DELIVERYNOTE_PRINTER2'";
        $rs101 = $conn->query($sql101);
        while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {    $DELIVERYNOTE_PRINTER2 = $row101[1];     }
        $rs101->free();
        
        
        $PRINT_2NDDELIVERYNOTE = "0";
        $sql102 = "SELECT id,`value` FROM generalparams WHERE `param`='DLVRYNOTE_2NDPRINT'";
        $rs102 = $conn->query($sql102);
        while ($row102 = $rs102->fetch_array(MYSQLI_NUM)) {    $PRINT_2NDDELIVERYNOTE = $row102[1];     }
        $rs102->free();
        
  
        
    
    //######################################################################## 
    }//end IF OK TO GO
    
    /*
     *   if($DebugON=="1"){
        $DebugTxt = "JDATAIN  $param  sqlCHECK: $sqlCHECK  ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
     */
    
    
    
    if($DebugON=="1"){
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = "JDATAIN  $param  $currDttm   CON-CLOSE, Begin Making Parastatika *****  ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    $conn->close();
    
    //  GoMakeKitchenPrints($ordId);
    
    ////send_debug_syslogFromNonSession("ORDER T:$currTotal   acc:$accId   W:$ordwaiterId   END");
    
    
    if($DebugON=="1"){
        $currDttm = getCurrentMysqlDateTime();
       // error_log("JDATAIN  param:$param  $currDttm BEGIN MakingParastatika    OK_TO_GO:$OK_TO_GO  ",0);
    }
    
    if($OK_TO_GO==1){
        
        $passedOredlinesArr= array();
        if($newSTAGE=="2" ||  ($newSTAGE=="1" && $accName!="DELIVERY") || ($newSTAGE=="3" && $accName=="TAKEAWAY")  ){
            
            
            if($DebugON=="1"){
                $currDttm = getCurrentMysqlDateTime();
                error_log("JDATAIN  param:$param  $currDttm BEGIN GoMakeParastatiko",0);
            }

            $resultParArr = array();
            $resultParArr = GoMakeParastatiko("-1",$ordId, $passedOredlinesArr, $PaymentsArr);
            $newParId = $resultParArr[0];
            $ISMYDATA = $resultParArr[1];
            $PAROXOSID = $resultParArr[2];
            
            
            
            
            if($DebugON=="1"){
                $currDttm = getCurrentMysqlDateTime();
                error_log("JDATAIN  param:$param  $currDttm BEGIN print_parastatika",0);
            }

            $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
           // if($ISMYDATA=="1" && $PAROXOSID=="1"){  $PrintParastatikoCommand="php print_parastmydata.php ".$newParId." > /dev/null &";    }
           // if($PAROXOSID > 1 && $ISMYDATA=="0"){  $PrintParastatikoCommand="php print_paroxos.php ".$newParId." > /dev/null &";    }
            if($newParId>0){             
                exec($PrintParastatikoCommand);
                usleep(100000);
            }
        }

       

        if($currIsFutureOrder!="1"){
            
            if($DebugON=="1"){
                $currDttm = getCurrentMysqlDateTime();
                error_log("JDATAIN  param:$param  $currDttm BEGIN print_kitchen",0);
            }
            
            
            $PrintKitchenPrintsCommand="php print_kitchen.php ".$ordId." > /dev/null &";
            exec($PrintKitchenPrintsCommand); 
            usleep(100000);
        }
       
        //999999
        //1000000
        

        
        //$ordlnIDsArr
        if($PRINT_DELIVERYNOTE=="1"){
            
            if($DebugON=="1"){
                $currDttm = getCurrentMysqlDateTime();
                error_log("JDATAIN  param:$param  $currDttm BEGIN print_deliverynote",0);
            }
            
            
          
            $PrintDeliveryNoteCommand="php print_deliverynote.php ".$ordId." 0 0 0> /dev/null &";
            exec($PrintDeliveryNoteCommand);
            usleep(100000);
        }
        
        
        if($PRINT_DELIVERYNOTE=="1" && $PRINT_2NDDELIVERYNOTE=="1"){
            $WHAT_DELIVERYPRINTER = "0";
            if($DELIVERYNOTE_PRINTER2!="0.0.0.0"){ $WHAT_DELIVERYPRINTER = "1";}
            
            if($DebugON=="1"){
                $currDttm = getCurrentMysqlDateTime();
                error_log("JDATAIN  param:$param  $currDttm BEGIN print_deliverynote2",0);
            }
            
            $PrintDeliveryNoteCommand="php print_deliverynote.php ".$ordId." 0 ".$WHAT_DELIVERYPRINTER." 0> /dev/null &";
            exec($PrintDeliveryNoteCommand);
            usleep(100000);
        }
        
       
        
        
    }//END IF OK TO GO 2
    
    
    
    if($DebugON=="1"){
        $currDttm = getCurrentMysqlDateTime();
        error_log("JDATAIN  param:$param  $currDttm END parastatika",0);
    }
    
    
    
    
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
    
    echo json_encode($resultArr);
}























//--------------------------------------------------------------------------------------------

if ($ok == 1 && $param == "001_12"){  //FIX FUTURE ORDERS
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
    
    $CurrFutueOrderIds = array();
    
  
    $inAccIds = array();
    $inAccIds = $inParamsArr[1];
    $inAccIdsSTR = implode(',', $inAccIds);
    
    $sql10 = "SELECT DISTINCT(id),dttm FROM orders WHERE fk_accounts IN ($inAccIdsSTR)";
    $rs10 = $conn->query($sql10);
    while ($row10   = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($CurrFutueOrderIds,$row10[0]);
    }
    $rs10->free();
        
    
    $inAccIdsSize = sizeof($inAccIds);
    for ($n=0; $n< $inAccIdsSize; $n++){
        $currAccId = $inAccIds[$n];
        $sql20 = "UPDATE accounts SET isfuture=0 WHERE id=$currAccId";
        $conn->query($sql20);
    }
    
    
    $conn->close();
    
    
    
    $CurrFutueOrderIdsArrSize = sizeof($CurrFutueOrderIds);
    for ($i=0; $i< $CurrFutueOrderIdsArrSize; $i++){
        $currOrderId = $CurrFutueOrderIds[$i];
        $PrintKitchenPrintsCommand="php print_kitchen.php ".$currOrderId." > /dev/null &";
        error_log("JDATAIN  param:$param  $PrintKitchenPrintsCommand",0);
        exec($PrintKitchenPrintsCommand);     
    }
    
    
    $RequestServed = 1;   
    echo json_encode($CurrFutueOrderIds);
}







//$conn->real_escape_string($inParamsArr[0][0]);











if ($ok == 1 && $param == "001_14"){  //UPDATE PickedBy
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $resultArr = array();

    $accId =  $conn->real_escape_string($inParamsArr[1]);
    $accPickedBy =  $conn->real_escape_string($inParamsArr[2]);
    
    $sql20 = "UPDATE accounts SET pickedbycust=$accPickedBy WHERE id=$accId";
    $conn->query($sql20);
    
    $conn->close();

    $resultArr[0] = "SUCCESS";
    $RequestServed = 1;
    echo json_encode($CurrFutueOrderIds);
}








if ($ok == 1 && $param == "001_16"){  //UPDATE Future
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $resultArr = array();
    
    
    
    $accId =  $conn->real_escape_string($inParamsArr[1]);
    $accFutureDttm =  $conn->real_escape_string($inParamsArr[2]);
    
    $sql20 = "UPDATE accounts SET isfuture=1, dttm='$accFutureDttm' WHERE id=$accId";
    $conn->query($sql20);
    
    
    $conn->close();
    
    
    $resultArr[0] = "SUCCESS";
    $RequestServed = 1;
    echo json_encode($CurrFutueOrderIds);
}




































//================================================================================================================
//ISSUE INVOICE  OR receipt    (PROSORINO NEW 2024) ==============================================================
//================================================================================================================


if ($ok == 1 && $param == "001_20"){     //ISSUE  PROSORINO  INVOICE  OR receipt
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
    $inOrderDTTM =  $conn->real_escape_string($inParamsArr[0][3]);
    $accTblId =  $conn->real_escape_string($inParamsArr[0][4]);
    $ordwaiterId =  $conn->real_escape_string($inParamsArr[0][5]);
    if($ordwaiterId<1){$ordwaiterId="1";}
    $currUSER_ID = "1";
    
    if($accTblId=="-1"){$accTblId="1";}

    
    
    $UserParGroupSelection = "0";
    try {          
        $UserParGroupSelection = $inParamsArr[2][0];
    } catch (Exception $e) {
       //nothing
    }
    
    
    $currUSER_ID="1";
    try {
        $currUSER_ID =  $conn->real_escape_string($inParamsArr[2][1]);
    } catch (Exception $e1) {
        //nothing
    }
    
    
    
    
    
    
    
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

    //************************************************  CHECK IF DOUBLE COMMAND  END  *******************
    
       
    
    $newSTAGE = "2";
    
    
    /*
     * 2024 Depriciated
    $AUTO_PAYMENT = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='AUTO_PAYMENT';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $AUTO_PAYMENT = $row100[1];
        if($row100[1]=="1"){  $newSTAGE = "3"; }
    }
    $rs100->free();
    */
    
    
    //    if($UserParGroupSelection!="99"){
    
    
    $ordId = "-1";
    $OrderArrSize = sizeof(($inParamsArr[1]));
    
    
   // && $UserParGroupSelection!="99"
    

    if($OK_TO_GO==1){

        $OL_ids_Arr =array();  $OL_ids_Arr[0]="-1";
    
        for ($ord=0; $ord< $OrderArrSize; $ord++){
            $ordId =  $conn->real_escape_string($inParamsArr[1][$ord][0]);
            $ordwaiterId = $conn->real_escape_string($inParamsArr[1][$ord][3]);
            if($ordwaiterId<1){$ordwaiterId="1";}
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
                
                array_push($OL_ids_Arr,$olId);
                
                
                $sql30 = "UPDATE orderlines SET qty='$olQty',price='$olPrice',fk_pricelists='$olPrlistId',stage='$newSTAGE' WHERE id='$olId'";
                if($UserParGroupSelection=="99"){
                    $sql30 = "UPDATE orderlines SET qty='$olQty',price='$olPrice',fk_pricelists='$olPrlistId' WHERE id='$olId'";
                }
                
                
                $conn->query($sql30);
              
                $remlnArrSize=0;
                try {
                    $remlnArrSize = sizeof($inParamsArr[1][$ord][7][$ol][10]);
                }
                catch(Exception $e) {
                    //echo 'Message: ' .$e->getMessage();
                    $remlnArrSize=0;
                }
                
                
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
            
            //++++++++++++++++++++++++++++++++
            $OL_ids_ArrSTR = "(".implode(',', $OL_ids_Arr).")";
            $FoundMinStageInOrder = "1";
            $sql32 = "SELECT count(id), MIN(stage) FROM orderlines WHERE id IN $OL_ids_ArrSTR";
            $rs32 = $conn->query($sql32);
            while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
                $FoundMinStageInOrder = $row32[1];
            }
            $rs32->free();
            
            if($ordwaiterId<1){$ordwaiterId="1";}
            $sql222 = "UPDATE orders SET stage='$FoundMinStageInOrder',fk_waiters='$ordwaiterId' WHERE id=$ordId";
            $conn->query($sql222);
            //++++++++++++++++++++++++++++++++
    
        }//end for ord
    
    
    
    
    //++++++++++++++++++++++++++++++++  Fix Stage
    $FoundMinStageInAccount = "1";
    $sql34 = "SELECT count(id), min(stage) from orders WHERE fk_accounts=$accId";
    $rs34 = $conn->query($sql34);
    while ($row34 = $rs34->fetch_array(MYSQLI_NUM)) {
        $FoundMinStageInAccount = $row34[1];
    }
    $rs34->free();
    
    $sql233 = "UPDATE `accounts` SET stage='$FoundMinStageInAccount' WHERE id='$accId'";
    $conn->query($sql233);
    //++++++++++++++++++++++++++++++++
    

    
    
    
    
    //************************************
    
   
    if($UserParGroupSelection=="99"){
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
    }
    
    if($UserParGroupSelection!="99" && $UserParGroupSelection!="0"){
        $sql12 = "UPDATE `accounts` SET pargroupid='$UserParGroupSelection' WHERE id='$accId'";
        $conn->query($sql12);
    } //end if($UserParGroupSelection=="99"){

    
    
    
    
    
    }   // END OG okToGo==1  No1

    
    //+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    
    
    
    $iHostURL = "0.0.0.0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'IHOST_URL'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $iHostURL = $row100[1];     }
    $rs100->free();
    
    
 
    //************************************
    $conn->close();
        
    
    if($OK_TO_GO==1){
        $resultParArr = array();
        $resultParArr = GoMakeParastatiko("-1","-1",$OLidsWorkedArray);
        $newParId = $resultParArr[0];
        $ISMYDATA = $resultParArr[1];
        $PAROXOSID = $resultParArr[2];
        $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
       // if($ISMYDATA=="1"){  $PrintParastatikoCommand="php print_parastmydata.php ".$newParId." > /dev/null &";    }
        //if($PAROXOSID > 1){  $PrintParastatikoCommand="php print_paroxos.php ".$newParId." > /dev/null &";    }
        if($newParId>0){             exec($PrintParastatikoCommand);   }
        usleep(500000);
        
    }
    
  
    //Depriciated  must be moved to payments
    /*
    if($OK_TO_GO==1 && $iHostURL!="0.0.0.0"){
        $PrintToIHOSTCommand="php print_ihost.php  1000  $accId  $newParId  0 > /dev/null &";
        if($newParId>0){   exec($PrintToIHOSTCommand);  }
      
    }
    */         

    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
    
}











































//========================================    Mass Issue Stage 2 (TEMP) Parastastatika on Tables  =================================
if ($ok == 1 && $param == "001_22_InsideTables"){       //  Mass Issue Stage 2 (TEMP) Parastastatika on Tables  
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
    
  
    
    //=============================================================================================
    //Issue Parastatika If Not Already Issued      ---------------------------------------------
    $newSTAGE = "2";
    $openAccountsIdsArr = array();
    $sql10 = "SELECT t1.id,t1.`name`,t3.id AS postId  FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id LEFT JOIN posts t3 ON t2.fk_posts=t3.id 
                WHERE t1.dttm>='$TodayBeginDttm' AND t1.stage='1'  ";
    if($postFLT!="%"){$sql10 .= "  AND t3.id='$postFLT'";}
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($openAccountsIdsArr, $row10[0]);
    }
    $rs10->free();
    
    $ParastatikaToIssueArray = array();
    $openAccountsIdsArrSize = sizeof($openAccountsIdsArr);
    for ($acc=0; $acc< $openAccountsIdsArrSize; $acc++){
        
        $currAccId =  $openAccountsIdsArr[$acc];
        
        $ParastatikaToIssueArrayRecord = array();
        $ParastatikaToIssueArrayRecord[0] = $currAccId;
        $ParastatikaToIssueArrayRecord[1] = array();
            
        $sql20 = "UPDATE accounts SET stage='$newSTAGE' WHERE id='$currAccId' AND stage=1";
        $conn->query($sql20);
        $sql21 = "UPDATE orders SET stage='$newSTAGE' WHERE fk_accounts='$currAccId' AND stage=1";
        $conn->query($sql21);
        $sql22 = "UPDATE orderlines SET stage='$newSTAGE' WHERE stage=1 AND fk_orders IN (SELECT id FROM orders WHERE fk_accounts='$currAccId')";
        $conn->query($sql21);
        
        
        $currPayArr = array();
        $sql25 = "SELECT t1.id,t1.ammount,t1.tips,'$currWaiterId' AS wId , '$currWaiterName'  AS wName
                  FROM accpaymentlines t1 LEFT JOIN paytypes t2 ON t1.fk_paytypes=t2.id  LEFT JOIN accpayments t3 ON t1.fk_accpayments=t3.id
                  WHERE t3.fk_accounts='$currAccId'";
        $rs25 = $conn->query($sql25);
        while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
            array_push($currPayArr, $row25);
        }
        $rs25->free();
        $ParastatikaToIssueArrayRecord[1] = $currPayArr;
        array_push($ParastatikaToIssueArray, $ParastatikaToIssueArrayRecord);
        
    }//end for acc  1
    
    $conn->close();
    
    
    
    $ParastatikaToIssueArraySize = sizeof($ParastatikaToIssueArray);
    
    for ($acc=0; $acc< $ParastatikaToIssueArraySize; $acc++){
        
        $currAccId = $ParastatikaToIssueArray[$acc][0];
        $currPayArr = array();
        $currPayArr = $ParastatikaToIssueArray[$acc][1];
        
        $resultParArr = array();
        $resultParArr =  GoMakeParastatiko($currAccId,"-1",array());
        $newParId = $resultParArr[0];
        $ISMYDATA = $resultParArr[1];
        $PAROXOSID = $resultParArr[2];
        
        $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
       // if($ISMYDATA=="1"){  $PrintParastatikoCommand="php print_parastmydata.php ".$newParId." > /dev/null &";    }
       // if($PAROXOSID > 1){  $PrintParastatikoCommand="php print_paroxos.php ".$newParId." > /dev/null &";    }
        exec($PrintParastatikoCommand);
        usleep(500000);
    }
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
    
}






































//========================================    MAss Send Delivery AWAY  (OK BTN)    =================================
if ($ok == 1 && $param == "001_22_Delivery"){       // MAss Send Delivery AWAY  (OK BTN)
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
    
    if($DebugON=="1" && $debugParam==$param){
        $conn->query("DELETE FROM `temp`");
        $DebugTxt = "JDATAIN  $param   BEGIN ###################################################";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    
    $postFLT =  $conn->real_escape_string($inParamsArr[1]);
    if($postFLT==""){$postFLT="%";}
    
    $inAccIdsArr =array();
    $inAccIdsArr =  $inParamsArr[2];
    $newWaiterID =  $conn->real_escape_string($inParamsArr[3]);
    
    $inAccIdsArrSTR = implode (",", $inAccIdsArr);
    
    //=============================================================================================   
    //Issue Parastatika If Not Already Issued      ---------------------------------------------
    $newSTAGE = "3";
    $openAccountsIdsArr = array();
    $sql10 = "SELECT t1.id,t1.`name` FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id
                WHERE t1.dttm>='$TodayBeginDttm' AND t1.stage='1' AND t1.id IN ($inAccIdsArrSTR)";
    
    
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($openAccountsIdsArr, $row10[0]);
    }
    $rs10->free();
    
    $ParastatikaToIssueArray = array();
    $openAccountsIdsArrSize = sizeof($openAccountsIdsArr);
    for ($acc=0; $acc< $openAccountsIdsArrSize; $acc++){
        
        $currAccId =  $openAccountsIdsArr[$acc];
        
        $ParastatikaToIssueArrayRecord = array();
        $ParastatikaToIssueArrayRecord[0] = $currAccId;
        $ParastatikaToIssueArrayRecord[1] = array();
        
        $currWaiterId = $newWaiterID;
        $currWaiterName = "NONE";
        $sql20 = "SELECT id,`name` FROM waiters WHERE id='$currWaiterId'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $currWaiterId =  $row20[0];
            $currWaiterName=  $row20[1];
        }
        $rs20->free();

        $sql20 = "UPDATE accounts SET stage='$newSTAGE' WHERE id='$currAccId' AND stage=1";
        $conn->query($sql20);
        $sql21 = "UPDATE orders SET stage='$newSTAGE' WHERE fk_accounts='$currAccId' AND stage=1";
        $conn->query($sql21);
        $sql22 = "UPDATE orderlines SET stage='$newSTAGE' WHERE stage=1 AND fk_orders IN (SELECT id FROM orders WHERE fk_accounts='$currAccId')";
        $conn->query($sql21);
        
       
        $currPayArr = array();
        /*
        $sql25 = "SELECT t1.id,t1.ammount,t1.tips,'$currWaiterId' AS wId , '$currWaiterName'  AS wName
                  FROM accpaymentlines t1 LEFT JOIN paytypes t2 ON t1.fk_paytypes=t2.id  LEFT JOIN accpayments t3 ON t1.fk_accpayments=t3.id
                  WHERE t3.fk_accounts='$currAccId'";
                  */
        $sql25 = "SELECT t2.id AS paytypeId,  t2.`name` AS paytypeName,  t1.ammount,t1.tips,'$currWaiterId' AS wId , '$currWaiterName'  AS wName
                  FROM accpaymentlines t1 LEFT JOIN paytypes t2 ON t1.fk_paytypes=t2.id  LEFT JOIN accpayments t3 ON t1.fk_accpayments=t3.id
                  WHERE t3.fk_accounts='$currAccId'";
        
        
        if($DebugON=="1" && $debugParam==$param){
            $DebugTxt = "JDATAIN  $param   sql25 : $sql25";
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        
        $rs25 = $conn->query($sql25);
        while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
            array_push($currPayArr, $row25);
        }
        $rs25->free();
        $ParastatikaToIssueArrayRecord[1] = $currPayArr;
        array_push($ParastatikaToIssueArray, $ParastatikaToIssueArrayRecord);
    }//end for acc  1
    

    
    //Issue Parastatika If Not Already Issued  END ---------------------------------------------
    //=============================================================================================   
    
    
    
    
    
    
    
    //oooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooo
    //Set Stage 4 To All Selected Accounts If Not Already Issued      ----------------------------
    $newSTAGE = "4";
    
    $openAccountsIdsArr = array();
    $sql10 = "SELECT t1.id,t1.`name` FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id
                WHERE t1.dttm>='$TodayBeginDttm' AND t1.stage='3' AND t1.id IN ($inAccIdsArrSTR)";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($openAccountsIdsArr, $row10[0]);
    }
    $rs10->free();
    
    
    
    $openAccountsIdsArrSize = sizeof($openAccountsIdsArr);
    for ($acc=0; $acc< $openAccountsIdsArrSize; $acc++){
        
        $currAccId =  $openAccountsIdsArr[$acc];
        
        $currWaiterId = $newWaiterID;
        $currWaiterName = "NONE";
        $sql20 = "SELECT id,`name` FROM waiters WHERE id='$currWaiterId'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $currWaiterId =  $row20[0];
            $currWaiterName=  $row20[1];
        }
        $rs20->free();
        
        
        
        $sql20 = "UPDATE accounts SET stage='$newSTAGE' WHERE id='$currAccId' AND stage=3";
        $conn->query($sql20);
        $sql21 = "UPDATE orders SET stage='$newSTAGE', fk_waiters='$currWaiterId' WHERE fk_accounts='$currAccId' AND stage=3";
        $conn->query($sql21);
        $sql22 = "UPDATE orderlines SET stage='$newSTAGE' WHERE stage=3 AND fk_orders IN (SELECT id FROM orders WHERE fk_accounts='$currAccId')";
        $conn->query($sql21);
        
        
        
        
        $sql25 = "UPDATE parastatika SET  waitername='$currWaiterName' WHERE fk_accounts='$currAccId'";
        $conn->query($sql25);
        
        
        
        $sql26 = "UPDATE payments SET fk_waiters='$currWaiterId' WHERE fk_parastatika IN (SELECT id FROM parastatika WHERE fk_accounts='$currAccId')";
        $conn->query($sql26);
        
        
        
    }//end for acc  1

    //Set Stage 4 To All Selected Accounts If Not Already Issued   END END END   ------------------
    //oooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooo
 
    
    $PRINT_DELIVERYNOTE_END = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PRINT_ENDDELIVERYNOTE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_DELIVERYNOTE_END = $row100[1];     }
    $rs100->free();
    
    
    
    $conn->close();
    

    
    $ParastatikaToIssueArraySize = sizeof($ParastatikaToIssueArray);
    
    for ($acc=0; $acc< $ParastatikaToIssueArraySize; $acc++){
        
        $currAccId = $ParastatikaToIssueArray[$acc][0];
        $currPayArr = array();
        $currPayArr = $ParastatikaToIssueArray[$acc][1];
        
        $resultParArr = array();
        $resultParArr =  GoDeliveryParastatiko($currAccId,$currPayArr);
        $newParId = $resultParArr[0];
        $ISMYDATA = $resultParArr[1];
        $PAROXOSID = $resultParArr[2];
        
        $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
       // if($ISMYDATA=="1"){  $PrintParastatikoCommand="php print_parastmydata.php ".$newParId." > /dev/null &";    }
       // if($PAROXOSID > 1){  $PrintParastatikoCommand="php print_paroxos.php ".$newParId." > /dev/null &";    }
        exec($PrintParastatikoCommand);
        usleep(500000);
    }
    

    
    for ($acc=0; $acc< $openAccountsIdsArrSize; $acc++){
        $currAccId =  $openAccountsIdsArr[$acc];
        if($PRINT_DELIVERYNOTE_END=="1"){
            $PrintDeliveryNoteCommand="php print_deliverynote.php 0 ".$currAccId." 0> /dev/null &";
            exec($PrintDeliveryNoteCommand);
            usleep(500000);
        }
        
    }
   
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
    
}

















// ====================     DELIVERY  MASS ISSUE INVOICE  OR receipt   (Delivery Receipt BTN)   ==============================
if ($ok == 1 && $param == "001_23_Delivery"){    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$DebugON="0";
    
    if($DebugON=="1" && $debugParam==$param){
        $conn->query("DELETE FROM temp");
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = "JDATAIN  $param  $currDttm   BEGIN  **********************************  ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    
    $currDttm = getCurrentMysqlDateTime();
    $TodayBeginDttm = getTodayBeginDttm();
 
    $inAccIdsArr =array();
    $inAccIdsArr = $inParamsArr[2];
 
    $newSTAGE = "3";
         
    $openAccountsIdsArr = array();
    $inAccIdsArrSTR = implode (",", $inAccIdsArr);
    $sql10 = "SELECT t1.id,t1.`name` FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id
                WHERE t1.dttm>='$TodayBeginDttm' AND t1.stage='1' AND t1.id IN ($inAccIdsArrSTR)";
   
    
    
    if($DebugON=="1" && $debugParam==$param){
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = "JDATAIN  $param  sql10: $sql10  ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($openAccountsIdsArr, $row10[0]);
    }
    $rs10->free();
    
    
    $ParastatikaToIssueArray = array();
    
    
    $openAccountsIdsArrSize = sizeof($openAccountsIdsArr);
    
    
    if($DebugON=="1" && $debugParam==$param){
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = "JDATAIN  $param  openAccountsIdsArrSize: $openAccountsIdsArrSize";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    
   
    for ($acc=0; $acc< $openAccountsIdsArrSize; $acc++){
       
        $currAccId =  $openAccountsIdsArr[$acc];
       
        $ParastatikaToIssueArrayRecord = array();
        $ParastatikaToIssueArrayRecord[0] = $currAccId;
        $ParastatikaToIssueArrayRecord[1] = array(); 
        
        $currWaiterId = "0";
        $currWaiterName = "NONE";
        $sql20 = "SELECT t1.id,t1.dttm,t2.id AS wIs, t2.`name` AS wName  
                        FROM `orders` t1 LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id  
                        WHERE t1.fk_accounts='$currAccId' AND t1.stage='1'";
        
        if($DebugON=="1" && $debugParam==$param){
            $DebugTxt = "JDATAIN  $param  sql20: $sql20  ";
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        
        
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $currWaiterId =  $row20[2];
            $currWaiterName=  $row20[3];
        }
        $rs20->free();
        
        
        
        
        $sql20 = "UPDATE accounts SET stage='$newSTAGE' WHERE id='$currAccId' AND stage=1";
        $conn->query($sql20);
        $sql21 = "UPDATE orders SET stage='$newSTAGE' WHERE fk_accounts='$currAccId' AND stage=1";
        $conn->query($sql21);
        $sql22 = "UPDATE orderlines SET stage='$newSTAGE' WHERE stage=1 AND fk_orders IN (SELECT id FROM orders WHERE fk_accounts='$currAccId')";
        $conn->query($sql21);
        

        
        $currPayArr = array();
        $sql25 = "SELECT t2.id AS paytypeId,  t2.`name` AS paytypeName,  t1.ammount,t1.tips,'$currWaiterId' AS wId , '$currWaiterName'  AS wName  
                  FROM accpaymentlines t1 LEFT JOIN paytypes t2 ON t1.fk_paytypes=t2.id  LEFT JOIN accpayments t3 ON t1.fk_accpayments=t3.id  
                  WHERE t3.fk_accounts='$currAccId'";
        
        
        if($DebugON=="1" && $debugParam==$param){
            $DebugTxt = "JDATAIN  $param  sql25: $sql25  ";
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        
        $rs25 = $conn->query($sql25);
        while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
            array_push($currPayArr, $row25);
        }
        $rs25->free();
        $ParastatikaToIssueArrayRecord[1] = $currPayArr;
        
        array_push($ParastatikaToIssueArray, $ParastatikaToIssueArrayRecord);
        
    }//end for acc  1
    
    
    if($DebugON=="1" && $debugParam==$param){
        $ParastatikaToIssueArraySize = sizeof($ParastatikaToIssueArray);
        $DebugTxt = "JDATAIN  $param   CON-CLOSE  ParastatikaToIssueArraySize:$ParastatikaToIssueArraySize************";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    
    $conn->close();
    
    
    
    $ParastatikaToIssueArraySize = sizeof($ParastatikaToIssueArray);
    
    for ($acc=0; $acc< $ParastatikaToIssueArraySize; $acc++){
        
        $currAccId = $ParastatikaToIssueArray[$acc][0];
        $currPayArr = array();
        $currPayArr = $ParastatikaToIssueArray[$acc][1];
        
        $resultParArr = array();
        $resultParArr =  GoDeliveryParastatiko($currAccId,$currPayArr);
        $newParId = $resultParArr[0];
        $ISMYDATA = $resultParArr[1];
        $PAROXOSID = $resultParArr[2];
        
        $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
       // if($ISMYDATA=="1"){  $PrintParastatikoCommand="php print_parastmydata.php ".$newParId." > /dev/null &";    }
       // if($PAROXOSID > 1){  $PrintParastatikoCommand="php print_paroxos.php ".$newParId." > /dev/null &";    }
        exec($PrintParastatikoCommand);
        usleep(500000);
    }
    
   
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $OLidsWorkedArray;
    $resultArr[2] = $openAccountsIdsArr;
    echo json_encode($resultArr);
    
}














if ($ok == 1 && $param == "001_24_Delivery"){     //Delivery Change Chosen ParGroup   (Delivery ParGroup BTN)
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
    
    $inAccIdsArr =array();
    $inAccIdsArr = $inParamsArr[2];
    $newGroupId = $conn->real_escape_string($inParamsArr[3]);
    
    
    $openAccountsIdsArr = array();
    $inAccIdsArrSTR = implode (",", $inAccIdsArr);
    $sql10 = "SELECT t1.id,t1.`name` FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id
                WHERE t1.dttm>='$TodayBeginDttm' AND t1.stage='1' AND t1.id IN ($inAccIdsArrSTR)";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($openAccountsIdsArr, $row10[0]);
    }
    $rs10->free();
    
    $OLidsWorkedArray = array();
    $openAccountsIdsArrSize = sizeof($openAccountsIdsArr);
    for ($acc=0; $acc< $openAccountsIdsArrSize; $acc++){
        $currAccId =  $openAccountsIdsArr[$acc];
        $sql46= "UPDATE accounts SET pargroupid='$newGroupId' WHERE id='$currAccId' AND stage='1'";
        $conn->query($sql46);
        
        
    }//end for acc  1
    
    
    $conn->close();
    

    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $openAccountsIdsArr;
    echo json_encode($resultArr);
    
}


















//#########################################################################################################################
//#########################################################################################################################
//#########################################################################################################################
//#########################################################################################################################

/*
 * 	
	var myPostArr= [];	
	myPostArr[0]= POSNEWPAY_ARRAY[0];	
	myPostArr[1]=[];
	
	var POSNEWPAY_ARRAY1_Length = POSNEWPAY_ARRAY[1].length;
	for(var par=0; par<POSNEWPAY_ARRAY1_Length; par++){
		(myPostArr[1]).push(POSNEWPAY_ARRAY[1][par][0]);
	}
	myPostArr[2] =[];
	myPostArr[2][0] = '0';            //group id
	myPostArr[2][1] = USER_ID;
	
	myPostArr[3]= POSNEWPAY_PAYMENTS_ARRAY;
	
	
    $resultArr =  array();
    $resultArr[0] =  array();     //general data
    $resultArr[1] =  array();    //parastatika
        
    $resultArr[0][0] =  "-1";    //accId
    $resultArr[0][1] =  "NONE";  //AccName
    $resultArr[0][2] =  "-1";     //AccStage
    $resultArr[0][3] =  "-1";       // AccTblId
    $resultArr[0][4] =  "----/--/-- --:--:--";  // AccDttm
    $resultArr[0][5] = "1";    //AccWaiterId
    $resultArr[0][6] = "0.00";    //AccTotal
    $resultArr[0][7] = "0.00";     //AccBallance
    $resultArr[0][8] = "1";    //AccCustId
    $resultArr[0][9] = "NONE";    //AccCustName
    $resultArr[0][10] = "x";    //no use yet
    $resultArr[0][11] = "0";  //FutureDttm
    $resultArr[0][12] =  "0";  //PickedByCust
    $resultArr[0][13] =  "0"; //  Future Dttm
    $resultArr[0][14] ='-1' ;  //   Future Dttm??????        ???????/chargeWaiterName
    
    
 */












//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
//+++++++++++++++++++++++++++++++++++++++++++ TAKEAWAY   OR FINAL PARASTATIKO  ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++



if ($ok == 1 && $param == "001_30"){     // GET PAYED AND issue Final PArastatiko  2024-2025
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    
    //DEBUG---------------------
    if($DebugON=="1" && $debugParam==$param){
        $conn->query("DELETE FROM temp");
        $myDebugData = "JDATA IN  001_30   GO!!!  _____________________________________________";
        $myDebugData2 = $conn->real_escape_string($myDebugData);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData2')";
        $conn->query($mydebugsql);
        
        $DebuggArrToTxt = json_encode($inParamsArr);
        $DebugTxt = "JDATAIN  $param  DebuggArrToTxt:  $DebuggArrToTxt  ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
        
        
    }
    
    
    
    
    
    $TAMEIAKH_CONNECTED="1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='TAMEIAKH_CONNECTED'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $TAMEIAKH_CONNECTED = $row100[1];     }
    $rs100->free();
    
    
    
    $TAMEIAKH_MAT="0";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='TAMEIAKH_MAT'";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {    $TAMEIAKH_MAT = $row101[1];     }
    $rs101->free();
    
    
    if($TAMEIAKH_MAT=="1"){$TAMEIAKH_CONNECTED="0";}
    
    
    
    $ParIdsArr = array();
    $ParLineIdsArr = array();
    $ParastArr = array();
    
    
    $DoubleCheckOkToGo = "0";
    
    
    
    $accId =  $conn->real_escape_string($inParamsArr[0][0]);
    $payWaiterId = $conn->real_escape_string($inParamsArr[0][5]);
    
    $currUSER_ID="1";
    $UserParGroupSelection = "0";
    try {
        $UserParGroupSelection =  $conn->real_escape_string($inParamsArr[2][0]);
    } catch (Exception $e) {
        //nothing
    }
    try {
        $currUSER_ID =  $conn->real_escape_string($inParamsArr[2][1]);
    } catch (Exception $e1) {
        //nothing
    }
    
    
    
    $PayArr = array();
    $PayArr = $inParamsArr[3];
    
    $newSTAGE = "3";
    $CurrCustomerId="1";
    $CurrCustomerType="1";   //1  apodeixi   2 timologio
    
    $sql200 = "SELECT t1.id,t2.id, t2.fk_customertypes AS custType
               FROM accounts t1 LEFT JOIN customers t2 ON t1.fk_customers=t2.id
               WHERE t1.id=$accId AND t1.stage<3";
    $rs200 = $conn->query($sql200);
    while ($row200 = $rs200->fetch_array(MYSQLI_NUM)) {
        $CurrCustomerId = $row200[1];
        $CurrCustomerType = $row200[2];
        $DoubleCheckOkToGo = "1";
    }
    $rs200->free();
    
    
    
    $ParIdsArrSize = 0;
    $ParastArrSize = 0;
    
    //XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
    if($TAMEIAKH_CONNECTED=="1" && $DoubleCheckOkToGo=="1"){
        $ParIdsArr = $inParamsArr[1];
        $ParIdsArrSize = sizeof($ParIdsArr);
        
        
        if($UserParGroupSelection!="99"){
            $sql10 = "UPDATE accounts SET stage=3 WHERE id='$accId'";
            $conn->query($sql10);
            
            $sql12 = "UPDATE orders SET stage=3 WHERE fk_accounts='$accId' AND stage<3";
            $conn->query($sql12);
            
            $sql14 = "UPDATE orderlines SET stage=3 WHERE fk_orders IN
                  (SELECT id FROM orders WHERE fk_accounts='$accId')
                  AND stage<3";
            
            $conn->query($sql14);
        }
        

        //end   if($TAMEIAKH_CONNECTED=="1")
    }
    
    
    
    
    
    
    //XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
    if(  $TAMEIAKH_CONNECTED=="0"  && $DoubleCheckOkToGo=="1"){
        
        if($OriginFromAndroid=="0"){
            $ParastArr =  $inParamsArr[1];
            $ParastArrSize = sizeof($ParastArr);
            for ($i=0; $i< $ParastArrSize; $i++){
                $ParLinesArrSize = sizeof($ParastArr[$i][11]);
                for ($pl=0; $pl< $ParLinesArrSize; $pl++){
                    array_push($ParLineIdsArr, $ParastArr[$i][11][$pl]);
                }
                
            }
        }else{
            $ParLineIdsArr = $inParamsArrParLineIds;
        }
        
        
        
        
        
        
        
        
        //  $ParLineIdsArr


        $ParLineIdsArrSTR = implode (",", $ParLineIdsArr);
        
        
        
        
        if($DebugON=="1" && $debugParam==$param){
            $DebugTxt = "JDATAIN  ParLineIdsArrSTR : $ParLineIdsArrSTR    UserParGroupSelection:  $UserParGroupSelection  ";
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        
        
        
        
        
        
        if($UserParGroupSelection!="99"){
            $sql10="UPDATE orderlines t1 SET t1.stage=3 WHERE t1.stage<3 AND t1.id IN (
                SELECT t2.fk_orderlines FROM parlines t2 WHERE t2.id IN ($ParLineIdsArrSTR) 
            )";
            
            
            if($DebugON=="1" && $debugParam==$param){
                $DebugTxt = "JDATAIN  TAMEIAKH_CONNECTED : $TAMEIAKH_CONNECTED  sql10:  $sql10  ";
                $DebugTxt=  $conn->real_escape_string($DebugTxt);
                $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
                $conn->query($sql_debug);
            }
            
            $conn->query($sql10);
        }//end    if($UserParGroupSelection!="99"){
        
        
        
        /*
        $ParastArr =  $inParamsArr[1];
        $ParastArrSize = sizeof($ParastArr);
        
        $OrderLineidsArr = array("0");
        
        for ($i=0; $i< $ParastArrSize; $i++){
            array_push($ParIdsArr, $ParastArr[$i][0]);
            
            $ParLinesArrSize = sizeof($ParastArr[$i][11]);
            for ($pl=0; $pl< $ParLinesArrSize; $pl++){
                array_push($ParLineIdsArr, $ParastArr[$i][11][$pl][0]);
                array_push($OrderLineidsArr, $ParastArr[$i][11][$pl][9] );
            }
            
        }
        $OrderLineidsArrSTR = implode (",", $OrderLineidsArr);
        if($UserParGroupSelection!="99"){
            $sql10 = "UPDATE orderlines SET stage=3 WHERE id IN ($OrderLineidsArrSTR)  AND stage<3";
            $conn->query($sql10);
        }
        */
        
        

    }//end if($TAMEIAKH_CONNECTED=="0"){
    
    
    
    
    //#########################################################################################
    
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
    
    
    
   
    $ParIdsArrSize = sizeof($ParIdsArr);
    for ($p=0; $p< $ParIdsArrSize; $p++){
        $ParIdsArr[$p] =  $conn->real_escape_string($ParIdsArr[$p]);
    }
    
    //$ParLineIdsArr
    
    $ParLineIdsArrSize = sizeof($ParLineIdsArr);
    for ($p=0; $p< $ParLineIdsArrSize; $p++){
        $ParLineIdsArr[$p] =  $conn->real_escape_string($ParLineIdsArr[$p]);
    }
    

    

    
    
    $PayArrSize = sizeof($PayArr);
    
    
    
    
    //DEBUG---------------------
    if($DebugON=="1" && $debugParam==$param){
        $myDebugData = "JDATA IN  001_30    accId:$accId   ParIdsArrSize:$ParIdsArrSize    PayArrSize:$PayArrSize   ParLineIdsArrSize:$ParLineIdsArrSize   UserParGroupSelection:$UserParGroupSelection    ";
        $myDebugData2 = $conn->real_escape_string($myDebugData);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData2')";
        $conn->query($mydebugsql);
    }
    
    
   
    // $ParIds = implode(',', $ParIdsArr);
    
    $iHostURL = "0.0.0.0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'IHOST_URL'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $iHostURL = $row100[1];     }
    $rs100->free();
    

    
    $conn->close();
    
    
    //$ParIdsArrSize = 0;
    //$ParastArrSize = 0;
    
    
    if(($ParIdsArrSize>0 || $ParLineIdsArrSize>0) && $DoubleCheckOkToGo=="1"){
        $resultParArr = array();
        $resultParArr = GoFinalParastatiko($ParIdsArr, $PayArr, $UserParGroupSelection, $CurrCustomerId, $ParLineIdsArr);
        $newParId = $resultParArr[0];
        $ISMYDATA = $resultParArr[1];
        $PAROXOSID = $resultParArr[2];
        $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
        
        if($DebugON=="1" && $debugParam==$param){
            LogDebugDataInTempTable("PrintParastatikoCommand:  $PrintParastatikoCommand" );
        }
       // if($ISMYDATA=="1"){  $PrintParastatikoCommand="php print_parastmydata.php ".$newParId." > /dev/null &";    }
       // if($PAROXOSID > 1){  $PrintParastatikoCommand="php print_paroxos.php ".$newParId." > /dev/null &";    }
        if($newParId>0){
            exec($PrintParastatikoCommand);
            usleep(500000);
        }
        
    }else{
        error_log("001_30    No PArastatika Or Parlines",0);
    }
    
    //end  if($ParIdsArrSize>0 || $ParastArrSize>0){
    
   
     
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $newParId;
    echo json_encode($resultArr);
    
}






















//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
//              TAMEIAKH MAT AUTO MOVE TBL ON PARTIAL FINAL PAYMENT 
//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX





if ($ok == 1 && $param == "001_31"){     // GET PAYED AND issue Final Parastatiko  2024-2025  TAMEIAKH MAT AUTO MOVE TBL ON PARTIAL FINAL PAYMENT 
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

    //DEBUG---------------------
    if($DebugON=="1" && $debugParam==$param){
        $conn->query("DELETE FROM temp");
        $myDebugData = "JDATA IN  001_31   GO!!!  _____________________________________________";
        $myDebugData2 = $conn->real_escape_string($myDebugData);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData2')";
        $conn->query($mydebugsql);
        
        $myDebugData = "inParamsArr:  ".json_encode($inParamsArr);
        $myDebugData2 = $conn->real_escape_string($myDebugData);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData2')";
        $conn->query($mydebugsql);
        
        
        
    }

    /*
    $PartialPaymentCommandDelay = "10";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='TAMEIKH_MAT_PARTIALDELAY'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {   $PartialPaymentCommandDelay = $row100[1];     }
    $rs100->free();
    */
    
    
    
    $PayArr = array();
    $PayArr = $inParamsArr[3];
    $ParLineIdsArr = array();
    $ParastArr = array();
    
    
    if($OriginFromAndroid=="0"){
        $ParastArr =  $inParamsArr[1];
        $ParastArrSize = sizeof($ParastArr);
        for ($i=0; $i< $ParastArrSize; $i++){
            $ParLinesArrSize = sizeof($ParastArr[$i][11]);
            for ($pl=0; $pl< $ParLinesArrSize; $pl++){
                array_push($ParLineIdsArr, $ParastArr[$i][11][$pl]);
            }
            
        }
    }else{
        $ParLineIdsArr = $inParamsArrParLineIds;
       
    }
  
   
    


    $conn->close();

    
    $resultParArr = array();
    $resultParArr = GoMakeEcrPartialFinalPar($ParLineIdsArr,$PayArr);
    $NewParastId = $resultParArr[0];
    $InitTableId = $resultParArr[1];
    $NewTableId = $resultParArr[2];
    
    
  
    $PrintParastatikoCommand="php print_ecrmovetable.php $InitTableId  $NewTableId  $NewParastId   0   ENDOFCOMMAND > /dev/null &";
    LogDebugDataInTempTable($PrintParastatikoCommand);
    if($InitTableId>0 && $NewTableId>0){
        exec($PrintParastatikoCommand);
        sleep(15);
        //usleep(8000000);
    }
    
    //sleep(15);
    
    $PrintParastatikoCommand="php print_parastatika.php ".$NewParastId."  1 1 > /dev/null &";
    LogDebugDataInTempTable($PrintParastatikoCommand);
    if($NewParastId>0){
        exec($PrintParastatikoCommand);
        usleep(500000);
    }

    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $NewParastId;
    echo json_encode($resultArr);
    
}//END 001_31


























































if ($ok == 1 && $param == "001_32_InsideTables"){     //MASS PAY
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
    
    //$DebugDataTxt = json_encode($inParamsArr);
    //////send_debug_syslogFromNonSession("001_32", "-99", "-99", "-99", $DebugDataTxt);
    
    $newSTAGE = "3";
    
    
    
    $openAccountsIdsArr = array();
    $sql10 = "SELECT t1.id,t1.`name`,t1.fk_customers FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id
                WHERE t1.dttm>='$TodayBeginDttm' AND t1.stage='2'";
    if($postFLT!="%"){$sql10 .= "  AND t2.fk_posts='$postFLT'";}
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
            if($ordwaiterId<1){$ordwaiterId="1";}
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
        
        //send_debug_syslogFromNonSession("PAY: $acc   V:$currAccTotal   acc:$currAccId      W:$ordwaiterId   currCustomerId:$currCustomerId    END");
        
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
        
        $sql12 = "UPDATE `accounts` SET stage='$newSTAGEaccount' WHERE id='$currAccId'";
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
    ////send_debug_syslogFromNonSession("001_40", $accId, $accTblId, "-99", $DebugDataTxt);
    
    
    
    $ordId = "-1";
    $OrderArrSize = sizeof($inParamsArr[1]);
    for ($ord=0; $ord< $OrderArrSize; $ord++){
        $ordId =  $conn->real_escape_string($inParamsArr[1][$ord][0]);
        $ordwaiterId = $conn->real_escape_string($inParamsArr[1][$ord][3]);
        if($ordwaiterId<1){$ordwaiterId="1";}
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
    
    
    //send_debug_syslogFromNonSession("PROXEIRO:$OLinesToPrinCOMMAdataArr    END");
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $OLinesToPrinJSONArr;
    $resultArr[2] = $PrintProxeiroCommand;
    $resultArr[3] = $OLidsWorkedArray;
    
    echo json_encode($resultArr);
    
}





//------------------------------------------------------------------------------------------------------------------------------------
//------------------------------------------------------------------------------------------------------------------------------------
//------------------------------------------------------------------------------------------------------------------------------------



 
if ($ok == 1 && $param == "001_42"){     //PRINT PROXEIRO   TO CASHREG OR PROXEIRO PRINTER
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
    
    
    
    
    $BILLREP_TOCASHREG = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'BILLREP_TOCASHREG'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {  $BILLREP_TOCASHREG = $row100[1];     }
    $rs100->free();
    
    
    
    $DebugDataTxt = json_encode($inParamsArr);
    ////send_debug_syslogFromNonSession("001_40", $accId, $accTblId, "-99", $DebugDataTxt);
    
    
    
    $ordId = "-1";
    $OrderArrSize = sizeof($inParamsArr[1]);
    for ($ord=0; $ord< $OrderArrSize; $ord++){
        $ordId =  $conn->real_escape_string($inParamsArr[1][$ord][0]);
        $ordwaiterId = $conn->real_escape_string($inParamsArr[1][$ord][3]);
        if($ordwaiterId<1){$ordwaiterId="1";}
        $ordlnArrSize = sizeof($inParamsArr[1][$ord][7]);
        for ($ol=0; $ol< $ordlnArrSize; $ol++){
            $olId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][0]);
            
            array_push($OLidsWorkedArray,$olId);
        }//end for ol
        
        
    }//end for ord
    
    
    $conn->close();
    
    $OLinesToPrinCOMMAdataArr = implode(',', $OLidsWorkedArray);
    $PrintProxeiroCommand="php print_proxeiro.php ".$OLinesToPrinCOMMAdataArr." > /dev/null &";
    if($BILLREP_TOCASHREG=="1"){
        $PrintProxeiroCommand="php print_tempcashreg.php 0 ".$OLinesToPrinCOMMAdataArr." > /dev/null &";
    }
    exec($PrintProxeiroCommand);
    
    
    //send_debug_syslogFromNonSession("PROXEIRO:$OLinesToPrinCOMMAdataArr    END");
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $OLinesToPrinJSONArr;
    $resultArr[2] = $PrintProxeiroCommand;
    $resultArr[3] = $OLidsWorkedArray;
    
    echo json_encode($resultArr);
    
}










//------------------------------------------------------------------------------------------------------------------------------------
//------------------------------------------------------------------------------------------------------------------------------------
//------------------------------------------------------------------------------------------------------------------------------------

































































//==============================================================================================================
//==============================================================================================================
//==============================================================================================================
//==============================================================================================================
//==============================================================================================================
//MOVE TABLE  ==================================================================================================
//==============================================================================================================

if ($ok==1 && $param == "001_50"){   //MOVE TABLE
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    
    
    //DEBUG---------------------
    if($DebugON=="1" && $debugParam==$param){
        $conn->query("DELETE FROM `temp`");
        
        $myDebugData = "JDATA IN  001_50   GO!!!  _____________________________________________";
        $myDebugData2 = $conn->real_escape_string($myDebugData);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData2')";
        $conn->query($mydebugsql);
        
        $myDebugData = "inParamsArr : ".json_encode($inParamsArr);
        $myDebugData2 = $conn->real_escape_string($myDebugData);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData2')";
        $conn->query($mydebugsql);
    }
    
    
    
    $currDttm = getCurrentMysqlDateTime();
    $TodayBeginDttm = getTodayBeginDttm();
    $NewTableId =  $conn->real_escape_string($inParamsArr[4]);
        
    
    $oldOLidsArr = array();
    $newOLidsArr = array();
    
    $accId =  $conn->real_escape_string($inParamsArr[0][0]);
    $accName =  $conn->real_escape_string($inParamsArr[0][1]);
    $accStage =  $conn->real_escape_string($inParamsArr[0][2]);
    $accOriginalDttm =  $conn->real_escape_string($inParamsArr[0][3]);
    $accTblId =  $conn->real_escape_string($inParamsArr[0][4]);
    $currUSER_ID = "2";
    try {
        $currUSER_ID =  $conn->real_escape_string($inParamsArr[2]);
    } catch (Exception $e) {
        //Do Something
    }
    $currWaiterId = $conn->real_escape_string($inParamsArr[0][5]);
    
    if(!($currUSER_ID>1)){$currUSER_ID="2";}
    
    
    
    $currUserName = "Undefined";
 
    if($accTblId=="-1"){$accTblId="1";}
    if($currWaiterId==""){$currWaiterId="1";}
    $currUserSetWaiter="1";
    
        
    $sql104a = "SELECT id,fk_waiters,uname FROM users WHERE id=$currUSER_ID";   
    $rs104a = $conn->query($sql104a);
    while ($row104a = $rs104a->fetch_array(MYSQLI_NUM)) {    
        $currUserSetWaiter = $row104a[1];  
        if($currUserSetWaiter!="1"){
            $currWaiterId = $currUserSetWaiter;
            $currWaiterName = $row104a[2];  
        }
        
    }
    $rs104a->free();
    
  
    
    if($currUserSetWaiter=="1"){
        $currWaiterName = "NONE";     //THE WAITER WHO SENT THE COMMAND NOT THE ONE CHARGED!!!!!!!!!!!
        $sql104 = "SELECT id,`name` FROM waiters WHERE id=$currWaiterId";
        $rs104 = $conn->query($sql104);
        while ($row104 = $rs104->fetch_array(MYSQLI_NUM)) {    $currWaiterName = $row104[1];     }
        $rs104->free();
    }
    
    
    if($DebugON=="1" && $debugParam==$param){
        $RemarksTXT = "MOVE_TABLE FROM    accId:$accId  accName:$accName  accStage:$accStage accTblId:$accTblId   OF dttm:$accOriginalDttm ON $currDttm";
        $myDebugData = "JDATA IN  $param  $RemarksTXT ";
        $myDebugData2 = $conn->real_escape_string($myDebugData);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData2')";
        $conn->query($mydebugsql);
    }
    
    
    
    
    $NewAccId = "-1";
    $NewAccName = "NONE";
    $NewAccStage = "0";
   
    
    
    $sql05 = "SELECT id,`name`,stage,fk_customers,pargroupid FROM accounts WHERE dttm>'$TodayBeginDttm' AND stage<3 AND id>1 AND fk_tables='$NewTableId' AND fk_tables>0";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $NewAccId =  $row05[0];
        $NewAccName =  $row05[1];
       
    }
    $rs05->free();
    
    
    $newCustomerId="0";
    $NewParGroup = "0";
    
    //$accId
    $sql06 = "SELECT id,`name`,stage,fk_customers,pargroupid FROM accounts WHERE id='$accId'";
    $rs06 = $conn->query($sql06);
    while ($row06 = $rs06->fetch_array(MYSQLI_NUM)) {
        $NewAccStage = $row06[2];
        $newCustomerId = $row06[3];
        $NewParGroup = $row06[4];
    }
    $rs06->free();
    
    
    
    if($NewAccId=="-1"){
        $sql06 = "SELECT id,`name` FROM `tables` WHERE id='$NewTableId'";
        $rs06 = $conn->query($sql06);
        while ($row06 = $rs06->fetch_array(MYSQLI_NUM)) {
            $NewAccName =  $row06[1];
        }
        $rs06->free();
        
        $sql10 = "INSERT INTO `accounts` (`name`,dttm,stage,fk_customers,fk_tables,remarks,
                                            isfuture,pickedbycust,begindttm, pargroupid) 
                    VALUES ('$NewAccName','$accOriginalDttm','$NewAccStage','$newCustomerId','$NewTableId','$RemarksTXT',
                            '0','0','$currDttm','$NewParGroup')"; 
        $conn->query($sql10);
        $NewAccId = $conn->insert_id;
    }
    

    if($DebugON=="1" && $debugParam==$param){
        $RemarksTXT = "MOVE_TABLE TO     NewAccId:$NewAccId  NewAccName:$NewAccName  NewTableId:$NewTableId   CommandWaiterName:$currWaiterName   currWaiterId:$currWaiterId currWaiterName:$currWaiterName   END";
        $myDebugData = "JDATA IN  $param  $RemarksTXT ";
        $myDebugData2 = $conn->real_escape_string($myDebugData);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData2')";
        $conn->query($mydebugsql);
    }
    
    
   
    $NEWordId = "-1";
    $OrderArrSize = sizeof($inParamsArr[1]);
    
    $inOLsArrayStage2 = array();  
    $newOLsArrayStage2 = array();  
    $newOLsArrayStage2Ids = array();
    
    $inOrdersIdsArr = array();
    $inOrderLinesIdsArr = array();
    
    $inOLsArrayStage2Ids = array();
    
    
    
    $TotalNumOfInitialOrderLines = 0;
    
    
    
    for ($ord=0; $ord< $OrderArrSize; $ord++){
        $ordId = $conn->real_escape_string($inParamsArr[1][$ord][0]);
        array_push($inOrdersIdsArr, $ordId);
        $ordStage = $conn->real_escape_string($inParamsArr[1][$ord][2]);
        $ordwaiterId = $conn->real_escape_string($inParamsArr[1][$ord][3]);
        if($ordwaiterId<1){$ordwaiterId="1";}
        $ordDttm = $conn->real_escape_string($inParamsArr[1][$ord][1]);
      
        
        $ordlnArrSize = sizeof($inParamsArr[1][$ord][7]);
        $TotalNumOfInitialOrderLines += $ordlnArrSize;
        
        if($ordlnArrSize>0){
            $sql20 = "INSERT INTO `orders` (dttm,stage,fk_accounts,fk_waiters,userid) VALUES ('$ordDttm','$ordStage','$NewAccId','$ordwaiterId','$currUSER_ID')";
            /*
            if($DebugON=="1" && $debugParam==$param){
                $debugTXT = "JDATAIN $param  sql20: $sql20 ";
                $debugTXT = $conn->real_escape_string($debugTXT);
                $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                $conn->query($debugSQL);
            }
            */
            $conn->query($sql20);
            $NEWordId = $conn->insert_id;
        }
        
        
        for ($ol=0; $ol< $ordlnArrSize; $ol++){
            $tempDebugTxt = array();
            $currOLArr = $inParamsArr[1][$ord][7][$ol];
            
            
            if($DebugON=="1" && $debugParam==$param){
                $tempDebugTxt = json_encode($currOLArr);
                $debugTXT = "JDATAIN $param  OL   currOLArr:$tempDebugTxt ";
                $debugTXT = $conn->real_escape_string($debugTXT);
                $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                $conn->query($debugSQL);
            }
            
            
            
            $olId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][0]);
            array_push($inOrderLinesIdsArr, $olId);
            $olItemId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][1]);
            $olItemName =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][2]);
            $olQty =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][3]);
            $olPrice =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][4]);
            $olPrice = preg_replace( '/,/', '.', $olPrice);
            $olPrice = str_replace(",",".",$olPrice);
                       
            $olStage =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][5]);
            $olSrvorderId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][6]);
            $olPrlistId =  $conn->real_escape_string($inParamsArr[1][$ord][7][$ol][8]);
            
            
            $sql30 = "INSERT INTO orderlines (fk_orders,fk_items,qty,price,stage,fk_pricelists,fk_serveorder,extid,ecrid)  
                           SELECT '$NEWordId',fk_items,qty,price,stage,fk_pricelists,fk_serveorder,id,ecrid FROM orderlines WHERE id='$olId' ";
            /*
            if($DebugON=="1" && $debugParam==$param){
                $debugTXT = "JDATAIN $param  sql30: $sql30 ";
                $debugTXT = $conn->real_escape_string($debugTXT);
                $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                $conn->query($debugSQL);
            }
            */
            
            $conn->query($sql30);
            $newOLineId = $conn->insert_id;
                        
            $sql40 = "INSERT INTO con_ol_remarks (qty,price,fk_remarkmults,fk_orderlines,fk_remarks,`name`,extid,ecrid)  
                        SELECT qty,price,fk_remarkmults,'$newOLineId',fk_remarks,`name`,id,ecrid FROM con_ol_remarks WHERE fk_orderlines='$olId'";
            /*
            if($DebugON=="1" && $debugParam==$param){
                $debugTXT = "JDATAIN $param  sql40: $sql40 ";
                $debugTXT = $conn->real_escape_string($debugTXT);
                $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                $conn->query($debugSQL);
            }
            */
            
            $conn->query($sql40);
            
            
            array_push($oldOLidsArr,$olId);
            array_push($newOLidsArr,$newOLineId);
            if($olStage=="2"){
                array_push($inOLsArrayStage2, $currOLArr);
                array_push($newOLsArrayStage2Ids, $newOLineId);
                array_push($inOLsArrayStage2Ids, $olId);
            }
            
            
        }//end for ol
    }//end for ord
   
    
    //------------------------------
    
    
    $newOLsArray = array();
    $newOLidsArrSTR = implode (", ", $newOLidsArr);
    $sql50 = "SELECT t1.id, t2.id AS itemId, t2.`name` AS itemName, t1.qty, t1.price,t1.stage, t3.id AS srvOrdId, t3.`name` AS srvOrdName, fk_pricelists ,
                    t4.id AS mmId, '' AS arrOLREMS , t4.multsremarks
                FROM orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id  LEFT JOIN  serveorder t3 ON t1.fk_serveorder=t3.id
                     LEFT JOIN mm t4 ON t2.fk_mm=t4.id
                WHERE t1.id IN($newOLidsArrSTR)";
    $rs50 = $conn->query($sql50);
    
    /*
    if($DebugON=="1" && $debugParam==$param){
        $debugTXT = "JDATAIN $param  sql50: $sql50 ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    */
    
    while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
        $row50[10] = array();
        array_push($newOLsArray, $row50);
    }
    $rs50->free();
    
    
    $newOLsArraySize = sizeof($newOLsArray);
    for ($ol=0; $ol< $newOLsArraySize; $ol++){
        $currOLid = $newOLsArray[$ol][0];
        $currMMid = $newOLsArray[$ol][9];
        $sql55 = "SELECT t1.id,t1.`name`,t1.qty,t1.price, t2.id AS rmultId, t2.`name` AS rmultName, t1.fk_remarks, (t1.price/t1.qty) AS priceOfOne,
                    '$currMMid' AS mmId, t2.multprice
                    FROM con_ol_remarks t1 LEFT JOIN remarkmults t2 ON t1.fk_remarkmults=t2.id
                    WHERE t1.fk_orderlines='$currOLid'";
        /*
        if($DebugON=="1" && $debugParam==$param){
            $debugTXT = "JDATAIN $param  sql55: $sql55 ";
            $debugTXT = $conn->real_escape_string($debugTXT);
            $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
            $conn->query($debugSQL);
        }
        */
        
        $rs55 = $conn->query($sql55);
        while ($row55 = $rs55->fetch_array(MYSQLI_NUM)) {
            array_push($newOLsArray[$ol][10], $row55);
        }
        $rs55->free();
    
    
    }//end  for ($ol=0; 
    
    //STAGE2NEWORDERLINES
    
    
    $newOLsArrayStage2IdsSTR = implode (", ", $newOLsArrayStage2Ids);
    $newOLsArrayStage2IdsSTRtemp = $newOLsArrayStage2IdsSTR;
    if($newOLsArrayStage2IdsSTR==""){    $newOLsArrayStage2IdsSTRtemp = "-1"; }
    $sql50a = "SELECT t1.id, t2.id AS itemId, t2.`name` AS itemName, t1.qty, t1.price,t1.stage, t3.id AS srvOrdId, t3.`name` AS srvOrdName, fk_pricelists ,
                    t4.id AS mmId, '' AS arrOLREMS , t4.multsremarks
                FROM orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id  LEFT JOIN  serveorder t3 ON t1.fk_serveorder=t3.id
                     LEFT JOIN mm t4 ON t2.fk_mm=t4.id
                WHERE t1.id IN($newOLsArrayStage2IdsSTRtemp)";
    
    /*
    if($DebugON=="1" && $debugParam==$param){
        $debugTXT = "JDATAIN $param  sql50a: $sql50a ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    */
    
    
    $rs50a = $conn->query($sql50a);
    while ($row50a = $rs50a->fetch_array(MYSQLI_NUM)) {
        $row50a[10] = array();
        array_push($newOLsArrayStage2, $row50a);
    }
    $rs50a->free();
    
    $newOLsArrayStage2Size = sizeof($newOLsArrayStage2);
    for ($ol=0; $ol< $newOLsArrayStage2Size; $ol++){
        $currOLid = $newOLsArrayStage2[$ol][0];
        $currMMid = $newOLsArrayStage2[$ol][9];
        $sql55 = "SELECT t1.id,t1.`name`,t1.qty,t1.price, t2.id AS rmultId, t2.`name` AS rmultName, t1.fk_remarks, (t1.price/t1.qty) AS priceOfOne,
                    '$currMMid' AS mmId, t2.multprice
                    FROM con_ol_remarks t1 LEFT JOIN remarkmults t2 ON t1.fk_remarkmults=t2.id
                    WHERE t1.fk_orderlines='$currOLid'";
        
        /*
        if($DebugON=="1" && $debugParam==$param){
            $debugTXT = "JDATAIN $param  sql55: $sql55 ";
            $debugTXT = $conn->real_escape_string($debugTXT);
            $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
            $conn->query($debugSQL);
        }
        */
        
        
        $rs55 = $conn->query($sql55);
        while ($row55 = $rs55->fetch_array(MYSQLI_NUM)) {
            array_push($newOLsArrayStage2[$ol][10], $row55);
        }
        $rs55->free(); 
    }
    

    
    
    
    
    //OK Do Some cleanup
    
    $inOrdersIdsArrSTR = implode(",",  $inOrdersIdsArr);
    $inOrderLinesIdsArrSTR = implode(",", $inOrderLinesIdsArr);
    $sql60 = "UPDATE orderlines SET stage='7' WHERE id IN ($inOrderLinesIdsArrSTR)";
    
   
    if($DebugON=="1" && $debugParam==$param){
        $debugTXT = "JDATAIN $param  sql60: $sql60 ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
   
    $conn->query($sql60);
    
    
    
    
    //ΜΕΤΑΦΟΡΑ 
    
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
        $newSTAGEorder  =  "7";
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

    $newSTAGEaccount  =  "7";
    $sql10 = "SELECT count(id),min(stage) from `orders` WHERE fk_accounts='$accId'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $newSTAGEaccount = $row10[1];
    }
    $rs10->free();
    $sql12 = "UPDATE `accounts` SET stage='$newSTAGEaccount' WHERE id='$accId'";
    $conn->query($sql12);
    
     
    
  
    /*
    if($DebugON=="1" && $debugParam==$param){
        $sizeofinOLsArrayStage2Ids = sizeof($inOLsArrayStage2Ids);
        $sizeofnewOLsArrayStage2Ids = sizeof($newOLsArrayStage2Ids);
        $debugTXT = "JDATAIN $param  END ===   sizeofinOLsArrayStage2Ids:$sizeofinOLsArrayStage2Ids  sizeofnewOLsArrayStage2Ids:$sizeofnewOLsArrayStage2Ids  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    */
    
    
    //FINAL DEBUG SECTION****************************
    
    
    if($DebugON=="1" && $debugParam==$param){
        
        $tempDebugTxt = json_encode($inOLsArrayStage2Ids);
        
        
        $debugTXT = "JDATAIN $param  FINAL DEBUG  GoMakePistAkyrOnOpenAccounts  inOLsArrayStage2Ids:$tempDebugTxt ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
        
        
        
        /*
        $debugTXT = "JDATAIN $param  FINAL DEBUG  Akyrotiko  NewAccName:$NewAccName  newParId:$newParId   inOLsArrayStage2Ids:$inOLsArrayStage2Ids";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
        
        $debugTXT = "JDATAIN $param  FINAL DEBUG  TempApodeixi   newParId:$newParId    FromTblECRParId:$FromTblECRParId   ToTblECRParId:$ToTblECRParId";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
        //
        $debugTXT = "JDATAIN $param  FINAL DEBUG  PrintMoveTable  TBLID-ACCTBLID-OLidstoPrint-Wid  $NewTableId $accTblId $OLinesToPrinCOMMAdataArr $currWaiterId";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
        */
    
    }
    
    
    
    //************************************
    
    $conn->close();
    
    
    
    
    
    
    
    $AkyrotikoID = "0";
    //OK Create New Akyrotiko   ...................
    $currRemark = "ΜΕΤΑΦΟΡΑ ΑΠΟ $accName ΣΕ ΤΡΑΠΕΖΙ $NewAccName";
    //$PistParIdsArray = array();
    
    $IsIssuedToTameiaki = "0";
    $FromTblECRParId = "0";
    $ToTblECRParId ="0";
    
    $NewDeltParaggRelParrArray = array();
    
    if(sizeof($inOLsArrayStage2Ids)>0){
        $resultParArr = array();
        $resultParArr = GoMakePistAkyrOnOpenAccounts("-1","-1", $inOLsArrayStage2Ids ,"9", $currRemark);
        $newParId = $resultParArr[0];
        $ISMYDATA = $resultParArr[1];
        $PAROXOSID = $resultParArr[2];
        $IsIssuedToTameiaki = $resultParArr[3];
        //$newAccountId = $resultParArr[4];
        array_push($NewDeltParaggRelParrArray, $newParId);
        
        if($IsIssuedToTameiaki=="0"){
            $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
           // if($ISMYDATA=="1"){  $PrintParastatikoCommand="php print_parastmydata.php ".$newParId." > /dev/null &";    }
           // if($PAROXOSID > 1){  $PrintParastatikoCommand="php print_paroxos.php ".$newParId." > /dev/null &";    }
            if($newParId>0){
                exec($PrintParastatikoCommand);
                
            }
        }
        
        
        if($IsIssuedToTameiaki=="1"){
            //$FromTblECRParId = $newParId;
            //Do Nothing more here
        }
        
        
        $AkyrotikoID = $newParId;
        //error_log("JDATAIN pisakyr: $newParId ",0);
        
        
        
    }
    sleep(1);
    
    
    
    
    
    
    $NOTNEEDEDFOR_BUSINESSCLOUD_PAROXO = "1";
    //OK Create New Zero Apodeixi ..................................................
    if($newParId>0  && $NOTNEEDEDFOR_BUSINESSCLOUD_PAROXO=="0"){
        $resultParArr = array();
        $resultParArr = GoFinalParastZeroVal($newParId , $currRemark );
        $newZeroParId = $resultParArr[0];
        $ISMYDATA = $resultParArr[1];
        $PAROXOSID = $resultParArr[2];
        $IsIssuedToTameiaki = $resultParArr[3];
        
        array_push($NewDeltParaggRelParrArray, $newZeroParId);
        
        LogDebugDataInTempTable("JDATAIN $param Create New Zero Apodeixi $newZeroParId   IsIssuedToTameiaki:$IsIssuedToTameiaki ");
        
        
        if($IsIssuedToTameiaki=="0"){
            $PrintParastatikoCommand="php print_parastatika.php ".$newZeroParId." > /dev/null &";
           // if($ISMYDATA=="1"){  $PrintParastatikoCommand="php print_parastmydata.php ".$newZeroParId." > /dev/null &";    }
          //  if($PAROXOSID > 1){  $PrintParastatikoCommand="php print_paroxos.php ".$newZeroParId." > /dev/null &";    }
            if($newZeroParId>0){
                exec($PrintParastatikoCommand);
                //sleep(1);
            }
        }
        
        if($IsIssuedToTameiaki=="1"){
            //$FromTblECRParId = $newZeroParId;
            //Do Nothing more here
        }
        
        //error_log("JDATAIN Zero Apod: $newZeroParId ",0);
        
    }
    
   
    
    sleep(1);
    
    
    
    
    //OK Create New Temp Apodeixi---------------------------
    if($NewAccId>0){
        $PayArr=array();
        $currParGroup = "0";
        $OLidsArray = array();
        
        
       
        $resultParArr = array();
        //function GoMakeParastatiko($inAccountId, $InOrdId, $inOLidsArray, $PayArr=array(), $currParGroup = "0", $inRelParIdsArr=array() , $inRemark="" ){
        
        $resultParArr = GoMakeParastatiko($NewAccId,"-1", array(), array(),"0" ,  $NewDeltParaggRelParrArray , $currRemark ,"1");
        
        $newParId2 = $resultParArr[0];
        $ISMYDATA = $resultParArr[1];
        $PAROXOSID = $resultParArr[2];
        $IsIssuedToTameiaki = $resultParArr[3];
        $ParLinesArrSize =  $resultParArr[4];
        
        
        
        LogDebugDataInTempTable("JDATAIN $param  Create New Temp Apodeixi  $newParId2   IsIssuedToTameiaki:$IsIssuedToTameiaki ");
        
        
        
        
        if($IsIssuedToTameiaki=="0"){
            $PrintParastatikoCommand="php print_parastatika.php ".$newParId2." > /dev/null &";
            //if($ISMYDATA=="1"){  $PrintParastatikoCommand="php print_parastmydata.php ".$newParId2." > /dev/null &";    }
            //if($PAROXOSID > 1){  $PrintParastatikoCommand="php print_paroxos.php ".$newParId2." > /dev/null &";    }
            if($newParId2>0){
                exec($PrintParastatikoCommand);
                sleep(1);
            }
        }
        
        
        
        if($IsIssuedToTameiaki=="1"){
            $ToTblECRParId =$newParId2;
            
            $PrintParastatikoCommand="php print_ecrmovetable.php $accTblId  $NewTableId  $newParId2   $accId   ENDOFCOMMAND > /dev/null &";

            
            LogDebugDataInTempTable("JDATAIN $param PrintParastatikoCommand: $PrintParastatikoCommand ");
            
            
            
            if($accTblId>0 && $NewTableId>0){
                exec($PrintParastatikoCommand);
                sleep(1);
            }
        }
        
        //error_log("JDATAIN New Apod: $newParId2 ",0);
    }
    
    
    
    
    
    /*
    $OLinesToPrinCOMMAdataArr = implode(',', $oldOLidsArr);
    $PrintMOVECommand="php print_movetbl.php  $NewTableId $accTblId $OLinesToPrinCOMMAdataArr $currWaiterId ENDOFCOMMAND > /dev/null &";
    //error_log($PrintMOVECommand,0);
    exec($PrintMOVECommand);
    usleep(500000);
    */
    
    
    
    // $accTblId   $NewTableId
    
    
  
    ////send_debug_syslogFromNonSession("MOVETBL:$accTblId    TO:$NewTableId    END");
    
    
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
    
        
    if($PrinterFTL==""){$PrinterFTL="%";}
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
    
    
    $sql10 = "UPDATE orders SET fk_waiters='$NewWaiterId' WHERE fk_accounts='$AccId'";
    $conn->query($sql10);
    
    
    $conn->close();
    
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
    
    
    $currX= "230";
    $currY= "230";
       
    $sql10 = "INSERT INTO accounts (`name`, dttm, stage, fk_customers, xpos, ypos, fk_tables) VALUES ('$AccName','$currDttm','0','1','$currX','$currY','1')";
    $conn->query($sql10);
    
    
    $conn->close();
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $sql10;
    echo json_encode($resultArr);
    
    
}













if ($ok == 1 && $param == "001_90"){     //AKYROTIKO ORDER   BEFORE DELTIO PARAGGELIAS 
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
        
    $newSTAGE = "4";
    
    $ordId = "-1";
    $OrderArrSize = sizeof($inParamsArr[1]);
    for ($ord=0; $ord< $OrderArrSize; $ord++){
        $ordId =  $conn->real_escape_string($inParamsArr[1][$ord][0]);
        $ordwaiterId = $conn->real_escape_string($inParamsArr[1][$ord][3]);
        if($ordwaiterId<1){$ordwaiterId="1";}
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
    
    /*
    $resultParArr = array();
    $resultParArr = GoMakeParastatiko("-1","-1",$OLidsWorkedArray);
    $newParId = $resultParArr[0];
    $ISMYDATA = $resultParArr[1];
    $PAROXOSID = $resultParArr[2];
    $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
    if($ISMYDATA=="1"){  $PrintParastatikoCommand="php print_parastmydata.php ".$newParId." > /dev/null &";    }
    if($PAROXOSID > 1){  $PrintParastatikoCommand="php print_paroxos.php ".$newParId." > /dev/null &";    }
    exec($PrintParastatikoCommand);
    usleep(500000);
    */
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
    
}











//  PROSOXI PROSOXI PROSOXI  YET TO BE DEBBUGED

if ($ok == 1 && $param == "001_90_DELTIOPARAGGELIAS"){     //AKYROTIKO DELTIOY PARAGGELIAS  EKDOMENOY KAI ME SIMANSI
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    //DEBUG---------------------
    if($DebugON=="1" && $debugParam==$param){
        $conn->query("DELETE FROM temp");
        
        $myDebugData = "JDATA IN  $param   GO!!!  _____________________________________________";
        $myDebugData2 = $conn->real_escape_string($myDebugData);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData2')";
        $conn->query($mydebugsql);
    }
    
    if($DebugON=="1" && $debugParam==$param){
        $DebuggArrToTxt = json_encode($inParamsArr);
        //$DebuggArrToTxt = convertArrayToString($inParamsArr);
        $DebugTxt = "JDATAIN  $param  DebuggArrToTxt:  $DebuggArrToTxt  ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    $TAMEIAKH_CONNECTED="1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='TAMEIAKH_CONNECTED'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $TAMEIAKH_CONNECTED = $row100[1];     }
    $rs100->free();
    
    /*
    if($TAMEIAKH_CONNECTED=="1"){
        error_log("ERRRRRRRRRRORRRRRRRRRR:   Cannot Execute O TAMEIAKH",0);
        exit();
    }
    */
    
    
    
    $ParIdsArr = array();
    $ParLineIdsArr = array();
    $ParastArr = array();
    
    
    $accId =  $conn->real_escape_string($inParamsArr[0][0]);
    $payWaiterId = $conn->real_escape_string($inParamsArr[0][5]);
    
    $currUSER_ID="1";
    $UserParGroupSelection = "0";
    try {
        $UserParGroupSelection =  $conn->real_escape_string($inParamsArr[2][0]);
    } catch (Exception $e) {
        //nothing
    }
    try {
        $currUSER_ID =  $conn->real_escape_string($inParamsArr[2][1]);
    } catch (Exception $e1) {
        //nothing
    }
    
    $PayArr = array();
    $PayArr = $inParamsArr[3];
    
    $newSTAGE = "7";
    $CurrCustomerId="1";
    $CurrCustomerType="1";   //1  apodeixi   2 timologio
    
    $sql200 = "SELECT t1.id,t2.id, t2.fk_customertypes AS custType
               FROM accounts t1 LEFT JOIN customers t2 ON t1.fk_customers=t2.id
               WHERE t1.id=$accId";
    $rs200 = $conn->query($sql200);
    while ($row200 = $rs200->fetch_array(MYSQLI_NUM)) {
        $CurrCustomerId = $row200[1];
        $CurrCustomerType = $row200[2];
    }
    $rs200->free();
    
    $ParIdsArrSize = 0;
    $ParastArrSize = 0;
    
    if($TAMEIAKH_CONNECTED=="0"){
        
        //  $ParLineIdsArr
        $ParastArr =  $inParamsArr[1];
        $ParastArrSize = sizeof($ParastArr);
        for ($i=0; $i< $ParastArrSize; $i++){
            $ParLinesArrSize = sizeof($ParastArr[$i][11]);
            for ($pl=0; $pl< $ParLinesArrSize; $pl++){
                array_push($ParLineIdsArr, $ParastArr[$i][11][$pl]);
            }
            
        }
        $ParLineIdsArrSTR = implode (",", $ParLineIdsArr);
        
        if($UserParGroupSelection!="99"){
            $sql10="UPDATE orderlines t1 SET t1.stage='$newSTAGE' WHERE t1.stage<3 AND t1.id IN (
                SELECT t2.fk_orderlines FROM parlines t2 WHERE t2.id IN ($ParLineIdsArrSTR)
            )";
            
            
            if($DebugON=="1" && $debugParam==$param){
                $DebugTxt = "JDATAIN  TAMEIAKH_CONNECTED : $TAMEIAKH_CONNECTED  sql10:  $sql10  ";
                $DebugTxt=  $conn->real_escape_string($DebugTxt);
                $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
                $conn->query($sql_debug);
            }
            
            $conn->query($sql10);
        }//end    if($UserParGroupSelection!="99"){
        
        
        
        
        
    }//end  if($TAMEIAKH_CONNECTED=="0")
        
    
    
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
    
    
    $ParIdsArrSize = sizeof($ParIdsArr);
    for ($p=0; $p< $ParIdsArrSize; $p++){
        $ParIdsArr[$p] =  $conn->real_escape_string($ParIdsArr[$p]);
    }
    $ParLineIdsArrSize = sizeof($ParLineIdsArr);
    for ($p=0; $p< $ParLineIdsArrSize; $p++){
        $ParLineIdsArr[$p] =  $conn->real_escape_string($ParLineIdsArr[$p]);
    }
    $PayArrSize = sizeof($PayArr);
    
    //DEBUG---------------------
    /*
    if($DebugON=="1" && $debugParam==$param){
        $myDebugData = "JDATA IN $param   accId:$accId   ParIdsArrSize:$ParIdsArrSize    PayArrSize:$PayArrSize   ParLineIdsArrSize:$ParLineIdsArrSize   UserParGroupSelection:$UserParGroupSelection    ";
        $myDebugData2 = $conn->real_escape_string($myDebugData);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData2')";
        $conn->query($mydebugsql);
    }
    */
    
    
    if($DebugON=="1" && $debugParam==$param){
        $myDebugData = "JDATA IN $param   END xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx    ";
        $myDebugData2 = $conn->real_escape_string($myDebugData);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData2')";
        $conn->query($mydebugsql);
    }
    
    
    
     $conn->close();
    
    //function   GoMakeAkyrotikoOnDeltPar($InParastIdArr, $inParlinesIdArr = array(), $inPayArr=array(), $inStage="7",  $inRemarks=""){
    
 
    if($ParIdsArrSize>0 || $ParLineIdsArrSize>0){
        $resultParArr = array();
        $resultParArr = GoMakeAkyrotikoOnDeltPar(array(), $ParLineIdsArr,  $PayArr, "7", "" );
        $newParId = $resultParArr[0];
        $ISMYDATA = $resultParArr[1];
        $PAROXOSID = $resultParArr[2];
        $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
        //if($ISMYDATA=="1"){  $PrintParastatikoCommand="php print_parastmydata.php ".$newParId." > /dev/null &";    }
        //if($PAROXOSID > 1){  $PrintParastatikoCommand="php print_paroxos.php ".$newParId." > /dev/null &";    }
        if($newParId>0){
            exec($PrintParastatikoCommand);
        }
        
        
        //error_log("$param  GoMakeAkyrotikoOnDeltPar  arrsize:  $ParLineIdsArrSize  newParId:$newParId  ISMYDATA:$ISMYDATA  PAROXOSID:$PAROXOSID",0);
        
        
    }else{
        error_log("$param    No PArastatika Or Parlines",0);
    }
    
    sleep(1);
  
    //OK Create New Zero Apodeixi ..................................................
    if($newParId>0){
        $resultParArr2 = array();
        $resultParArr2 = GoFinalParastZeroVal($newParId , "ΑΚΥΡΩΣΗ-ΕΠΙΣΤΡΟΦΗ" );
        $newZeroParId = $resultParArr2[0];
        $ISMYDATA2 = $resultParArr2[1];
        $PAROXOSID2 = $resultParArr2[2];
        $IsIssuedToTameiaki2 = $resultParArr2[3];

        $PrintParastatikoCommand="php print_parastatika.php ".$newZeroParId." > /dev/null &";
        //if($ISMYDATA2=="1"){  $PrintParastatikoCommand="php print_parastmydata.php ".$newZeroParId." > /dev/null &";    }
        //if($PAROXOSID2 > 1){  $PrintParastatikoCommand="php print_paroxos.php ".$newZeroParId." > /dev/null &";    }
        if($newZeroParId>0){
            exec($PrintParastatikoCommand);
            //sleep(1);
        }
    }
   
    
        
     
     
     $resultArr =  array();
     $resultArr[0] = "SUCCESS";
     $resultArr[1] = $newParId;
     echo json_encode($resultArr);
    
    
    
    


}//end if ($ok == 1 && $param == "001_90_DELTIOPARAGGELIAS")
    











/*
if ($ok == 1 && $param == "001_90_DELTIOPARAGGELIAS"){     //AKYROTIKO DELTIOY PARAGGELIAS  EKDOMENOY KAI ME SIMANSI
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $parLnIdArray = array();
    
    $accId =  $conn->real_escape_string($inParamsArr[0][0]);
    $accName =  $conn->real_escape_string($inParamsArr[0][1]);
    $accStage =  $conn->real_escape_string($inParamsArr[0][2]);
    $accTblId =  $conn->real_escape_string($inParamsArr[0][4]);
    
    
    $parwaiterId =  $conn->real_escape_string($inParamsArr[0][5]);
    if($accTblId=="-1"){$accTblId="1";}
    
    $UserParGroupSelection = "0";
    try {
        $UserParGroupSelection = $inParamsArr[2][0];
    } catch (Exception $e) {
        //nothing
    }
    $currUSER_ID="1";
    try {
        $currUSER_ID =  $conn->real_escape_string($inParamsArr[2][1]);
    } catch (Exception $e1) {
        //nothing
    }

    
    
    
    if($DebugON=="1" && $debugParam==$param){
        
        $conn->query("DELETE FROM `temp`");
        
        $currDttm = getCurrentMysqlDateTime();
        
        $DebugTxt = "JDATAIN $param BEGIN #############################################################";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
        
        $DebuggArrToTxt = json_encode($inParamsArr);
        // $DebuggArrToTxt = convertArrayToString($inParamsArr);
        $DebugTxt = "JDATAIN  $param   DebuggArrToTxt:  $DebuggArrToTxt  ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    
    
    $newSTAGE = "7";
    
    
    $parId = "-1";
   $ParastArrSize = sizeof($inParamsArr[1]);
    for ($par=0; $par<$ParastArrSize; $par++){
        $parId =  $conn->real_escape_string($inParamsArr[1][$par][0]);
        $parwaiterId = $conn->real_escape_string($inParamsArr[1][$par][3]);
        if($parwaiterId<1){$parwaiterId="1";}
        $parlnArrSize = sizeof($inParamsArr[1][$par][11]);
        for ($parln=0; $parln< $parlnArrSize; $parln++){
            $parlnId =  $conn->real_escape_string($inParamsArr[1][$par][11][$parln][0]);
            array_push($parLnIdArray,$parlnId);
        }//end for ol
    }//end for par
    
    $parLnIdArraySTR = implode(',', $parLnIdArray);
    
    
    $OLinesArr = array();
    
    
    
    $sql20 = "UPDATE orderlines SET stage='$newSTAGE' WHERE id IN (
               SELECT fk_orderlines FROM parlines WHERE id IN ($parLnIdArraySTR) 
            )";
    $conn->query($sql20);
    
    
    
    
    
    
    
    //OK NOW TAKE CARE OF ACCOUNT STAGES  (WHATS LEFT) ##########################
    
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
    
    
    
    //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
    

    $newParId = "0";
    
    if(sizeof($parLnIdArray)>0){
        $resultParArr = GoMakePistAkyrOnOpenAccounts("-1","-1",$parLnIdArray,"7","");
        $newParId = $resultParArr[0];
        $ISMYDATA = $resultParArr[1];
        $PAROXOSID = $resultParArr[2];
        $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
        if($ISMYDATA=="1"){  $PrintParastatikoCommand="php print_parastmydata.php ".$newParId." > /dev/null &";    }
        if($PAROXOSID > 1){  $PrintParastatikoCommand="php print_paroxos.php ".$newParId." > /dev/null &";    }
        exec($PrintParastatikoCommand);
        sleep(1);
        
    }
    
    
    
    
    
    //OK Create New Zero Apodeixi ..................................................
    if($newParId>0){
        $resultParArr = array();
        $resultParArr = GoFinalParastZeroVal($newParId , "" );
        $newZeroParId = $resultParArr[0];
        $ISMYDATA = $resultParArr[1];
        $PAROXOSID = $resultParArr[2];
        $IsIssuedToTameiaki = $resultParArr[3];

        if($IsIssuedToTameiaki=="0"){
            $PrintParastatikoCommand="php print_parastatika.php ".$newZeroParId." > /dev/null &";
            if($ISMYDATA=="1"){  $PrintParastatikoCommand="php print_parastmydata.php ".$newZeroParId." > /dev/null &";    }
            if($PAROXOSID > 1){  $PrintParastatikoCommand="php print_paroxos.php ".$newZeroParId." > /dev/null &";    }
            if($newZeroParId>0){
                exec($PrintParastatikoCommand);
                //sleep(1);
            }
        }

        
    }
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
    
}
*/






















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
    ////send_debug_syslogFromNonSession("001_92", $accId, "-99", "-99", $DebugDataTxt);
    
    
    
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
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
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
    
    
    $inParId =  $conn->real_escape_string($inParamsArr[1]);
    $ApodeixiTameikisToCancelNo =  $conn->real_escape_string($inParamsArr[2]);
    if($ApodeixiTameikisToCancelNo==""){$ApodeixiTameikisToCancelNo="0";}
    
    $currParGroup = "0";
    $currParStage= "0";
    $PAROXOSID ="1";
    $isInvoice="0";
    $isECR = "0";
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    //                  0        1           2               3        4            5                 6         7
    $sql10 = "SELECT t1.id, t1.dttm, t1.shortname, t1.relevant, t3.isinvoice, t3.stage , t4.id AS parGid, t4.isECR 
                FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id
                   LEFT JOIN `pargroups` t4 ON t2.fk_pargroups=t4.id 
                WHERE t1.id=$inParId   ";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $Sxetiko =  $row10[2]." ".$row10[3];
        $isInvoice =  $row10[4];
        $currParStage = $row10[5];
        $currParGroup = $row10[6];
        $isECR = $row10[7];
        
    }
    $rs10->free();
    
    
    
    $newSTAGE = "9";
    
    //if  paroxos+deltio paraggelias   ->Epistr Delt Par
    if($currParStage=="2"){
        $ParastIdArr = array();
        array_push($ParastIdArr, $inParId);
        
        $CancelInvoiceArr = array();
        $CancelInvoiceId = "0";
        $CancelInvoiceArr = GoMakeAkyrotikoOnDeltPar($ParastIdArr);
        $CancelInvoiceId = $CancelInvoiceArr[0];
        $CancelInvoiceIsMydata  = $CancelInvoiceArr[1];
        $CancelInvoiceParoxosId  = $CancelInvoiceArr[2];
        
        $PrintParastatikoCommand="php print_parastatika.php ".$CancelInvoiceId." > /dev/null &";
        if($CancelInvoiceIsMydata=="1" && $CancelInvoiceParoxosId=="1" ){  $PrintParastatikoCommand="php print_parastmydata.php ".$CancelInvoiceId." > /dev/null &";    }
        if($CancelInvoiceParoxosId > 1 && $CancelInvoiceIsMydata=="0" ){  $PrintParastatikoCommand="php print_paroxos.php ".$CancelInvoiceId." > /dev/null &";    }
        if($CancelInvoiceId>0){
            exec($PrintParastatikoCommand);
            sleep(1);
        }
        
        
    }  
    
    
    
    //if  paroxos+apodeixi lianikis   -> Pist Lianikis   -- PROSOXH SXETIKA DELTIA PARAGG.
    if($currParStage=="3"){ 
        $newSTAGE = "8";
        
              
        $CancelInvoiceArr = array();
        $CancelInvoiceId = "0";
        $CancelInvoiceArr = GoMakeAkyrotikoOnIssuedParast($inParId, "8","ΑΚΥΡΩΣΗ-ΠΙΣΤΩΣΗ ΑΠΟ ΧΡΗΣΤΗ");
        $CancelInvoiceId = $CancelInvoiceArr[0];
        $CancelInvoiceIsMydata  = $CancelInvoiceArr[1];
        $CancelInvoiceParoxosId  = $CancelInvoiceArr[2];
        
        $PrintParastatikoCommand="php print_parastatika.php ".$CancelInvoiceId." > /dev/null &";
        if($CancelInvoiceIsMydata=="1" && $CancelInvoiceParoxosId=="1" ){  $PrintParastatikoCommand="php print_parastmydata.php ".$CancelInvoiceId." > /dev/null &";    }
        if($CancelInvoiceParoxosId > 1 && $CancelInvoiceIsMydata=="0" ){  $PrintParastatikoCommand="php print_paroxos.php ".$CancelInvoiceId." > /dev/null &";    }
        if($CancelInvoiceId>0){
            exec($PrintParastatikoCommand);
            sleep(1);
        }
    }   //if  paroxos+deltio paraggelias   -> Pist Lianikis   -- PROSOXH SXETIKA DELTIA PARAGG.
    
    
    
    
    

    //***********************************************************************************************************************
    
    
  
    
    /*
    $parSeiraId = "-1";
    $parNAME = "NO PARASTATIKO";
    $parnum = "0";
    $shortnamenum = "NONE";
    $sql25 = "SELECT t1.id,t1.`name`,t1.lastnum,t1.shortname FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id
                WHERE t1.isactive=1 AND t2.isactive=1 AND t2.stage='$newSTAGE' AND t1.fk_pargroups='$currParGroup' ";
    $parShortName = "...";
    
    
    if($DebugON=="1" && $debugParam==$param){
        $debugTXT = "JDATAIN $param  sql25: $sql25 ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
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
     //           13          14                 15
    $sql29 = "SELECT id, cust_name,cust_afm, cust_prof, cust_address, cust_doy, relevant_ids, account_ids, tblname, waitername,fk_customers,postid,shortname,
              totalnetval,totalvatammount,totalgrossval 
            FROM parastatika WHERE id='$inParId'";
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
        
        $TotNetV =  $row29[13];
        $TotVatV =  $row29[14];
        $TotGrossV =  $row29[15];
        
    }
    $rs29->free();
    
    $newParastId="-1";
    $sql30="INSERT INTO parastatika (dttm,fk_parseires, parnum,`name`, relevant, cust_name,cust_afm, cust_prof, cust_address, cust_doy, relevant_ids, account_ids, tblname,
           waitername,fk_customers,postid,shortname,issuedate,issuetime,totalnetval,totalvatammount,totalgrossval)
            VALUES ('$currDttm','$parSeiraId','$parNewNum','$parNAME','$Sxetiko','$custName','$custAFM','$custprof','$custaddress','$custDOY','$relevantIds','$accIds','$currOrderTblName',
            '$currOrderWaiter','$currCustId','$curPostId','$shortnamenum',DATE('$currDttm'),TIME('$currDttm'),'$TotNetV','$TotVatV','$TotGrossV')";
    
    if($DebugON=="1" && $debugParam==$param){
        $debugTXT = "JDATAIN $param  sql30: $sql30 ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
        
    $conn->query($sql30);
    $newParastId = $conn->insert_id;
    
       
    
    $sql40 = "INSERT INTO parlines (fk_parastatika, fk_orderlines, itemname, qty, price, fk_vat, vatclass, vatammount, isextra, vatval,  
                fk_itemgroups, mydataitemcat, mydatavatcat,mydatammcat, cashdep, isticket, fk_items, linenum, linetype, netval)
	         (SELECT '$newParastId',  fk_orderlines, itemname, qty, price, fk_vat, vatclass, vatammount, isextra, vatval,
                fk_itemgroups, mydataitemcat, mydatavatcat,mydatammcat, cashdep, isticket, fk_items, linenum, linetype, netval
             FROM parlines WHERE fk_parastatika='$inParId' AND iscanceled='0' );";
    
    if($DebugON=="1" && $debugParam==$param){
        $debugTXT = "JDATAIN $param  sql35: $sql35 ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    $conn->query($sql40);
    
    
    $sql50 = "UPDATE orderlines SET stage='$newSTAGE' WHERE id IN (SELECT fk_orderlines FROM parlines WHERE fk_parastatika='$inParId') ";
    $conn->query($sql50);
    
    $sql60 = "UPDATE parastatika SET iscanceled='1' WHERE id='$inParId'";
    $conn->query($sql60);
    
    $sql61 = "UPDATE parlines SET iscanceled='1' WHERE fk_parastatika='$inParId'";
    $conn->query($sql61);
    
    $sql62 = "UPDATE paymentlines SET remarks=CONCAT('CANCELED was:',ammount), ammount='0' WHERE fk_payments=(SELECT id FROM payments WHERE fk_parastatika = '$inParId')";
    if($DebugON=="1" && $debugParam==$param){
        $debugTXT = "JDATAIN $param  sql62: $sql62 ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    $conn->query($sql62);
    
    
    
    
    $conn->close();
    
    
    $PrintParastatikoCommand="php print_parastatika.php ".$newParastId." > /dev/null &";
    if($newParastId>0){
        exec($PrintParastatikoCommand);
    }
    
    
    if($ApodeixiTameikisToCancelNo>0){
        //TO DO
    }
    
    */
    
    
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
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
    
    $DebugON="0";
    
    
    $accId =  $conn->real_escape_string($inParamsArr[1]);

    $PRINT_DELIVERYNOTE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PRINT_DELIVERYNOTE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_DELIVERYNOTE = $row100[1];     }
    $rs100->free();
    
    $PRINT_ENDDELIVERYNOTE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PRINT_ENDDELIVERYNOTE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_ENDDELIVERYNOTE = $row100[1];     }
    $rs100->free();

    $conn->close();
    

    if($PRINT_DELIVERYNOTE=="1" ||  $PRINT_ENDDELIVERYNOTE=="1"){
        $PrintDeliveryNoteCommand="php print_deliverynote.php 0 ".$accId." 0> /dev/null &";
        exec($PrintDeliveryNoteCommand);
        
    }

    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $accId;
   
    echo json_encode($resultArr);
    
}























if ($ok == 1 && $param == "WAITER_CALLS_FROM_SENDER"){     
    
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
    
    $sendTimeStr =  $conn->real_escape_string($inParamsArr[0]);
    $WaiterId =  $conn->real_escape_string($inParamsArr[1]);
    $MsgId =  $conn->real_escape_string($inParamsArr[2]);
    $wcallsPostId =  $conn->real_escape_string($inParamsArr[3]);
    
    
    if($DebugON=="1" && $debugParam==$param){
        $DebugTxt = "JDATAIN  $param  sendTimeStr:$sendTimeStr   WaiterId:$WaiterId   MsgId:$MsgId   wcallsPostId:$wcallsPostId";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    $wPostTxt = "NONE";
    $sql10 = "SELECT id,`name` FROM wcallposts WHERE id='$wcallsPostId'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $wPostTxt= $row10[1];
    }
    $rs10->free();
    
    
    $MsgTxt = "NONE";
    $sql10 = "SELECT id,`name` FROM wcallmsgs WHERE id='$MsgId'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $MsgTxt= $row10[1];
    }
    $rs10->free();
    
    $currMessageTXT = $MsgTxt;
    
    $sql30 = "INSERT INTO wcalls (dttm,fk_wcallposts,fk_waiters,fk_wcallmsgs,fk_tables,msg,isactive,isdelivered,fk_wcallstatus,remarks) 
                VALUES ('$currDttm','$wcallsPostId','$WaiterId','$MsgId','1','$currMessageTXT','1','0','2','$sendTimeStr')";
    
    if($DebugON=="1" && $debugParam==$param){
        $DebugTxt = "JDATAIN  $param sql30:$sql30";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    $conn->query($sql30);
 
    $resultArr[0] = array();
    $resultArr[0][0] = "SUCCESS";
    $conn->close();
    
    echo json_encode($resultArr);
    
}










if ($ok == 1 && $param == "WAITER_CALLS_140_DELIVERIES"){    
    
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
    
    $MobileId =  $conn->real_escape_string($inParamsArr[0]);
    $WaiterId =  $conn->real_escape_string($inParamsArr[1]);
    $callRepliesArr = array();
    $callRepliesArr = $inParamsArr[1];
    
    $callRepliesArrSize = sizeof($callRepliesArr);
    for ($n=0; $n< $callRepliesArrSize; $n++){
        $currReplyMsgId =  $conn->real_escape_string($callRepliesArr[$n][0]);
        $currReplyMsgCode =  $conn->real_escape_string($callRepliesArr[$n][1]);
        
    }
    
    $resultArr = array();
    
    //$sql10 = "SELECT id,`name`,catName,islianiki, IFNULL(address,''),IFNULL(afm,'0') FROM customers WHERE isactive=1 ORDER BY islianiki DESC,`name`"  ;
    
    $sql10 = "SELECT t1.id,t1.dttm, t1.msg,t2.`name` AS postName
              FROM wcalls t1 LEFT JOIN wcallposts t2 ON t1.fk_wcallposts=t2.id
              WHERE t1.dttm >= '$TodayBeginDttm' AND t1.isdelivered=0 AND t1.fk_waiters='$WaiterId'
              ORDER BY t1.dttm";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $custArr, $row10);
    }
    $rs10->free();
    
    $resultArr[0] = array();
    $resultArr[0] = $custArr;
    $conn->close();
    
    echo json_encode($resultArr);
    
}















if ($ok == 1 && $param == "WAITER_CALLS_140_MARK_AS_READ"){
    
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
    
    $MobileId =  $conn->real_escape_string($inParamsArr[0]);
    $MsgIds =  $conn->real_escape_string($inParamsArr[1]);

    $resultArr = array();
    
    $sql10 = "UPDATE wcalls SET isactive=0 WHERE id IN $MsgIds";
    
    if($DebugON=="1" && $debugParam==$param){
        $DebugTxt = "JDATAIN  $param  sql10:$sql10  ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    $conn->query($sql10);
   
    
    $resultArr[0] = array();
    $resultArr[0] = "SUCCESS";
    $conn->close();
    
    echo json_encode($resultArr);
    
}























if ($ok == 1 && $param == "105_00"){     //TIMOLOGIO APO APODEIXI LIANIKIS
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
    
    $parId =  $conn->real_escape_string($inParamsArr[1]);
    $NewCustomerId=  $conn->real_escape_string($inParamsArr[2]);
    $ECRApNumToCancel =  $conn->real_escape_string($inParamsArr[3]);
    if($ECRApNumToCancel=="-1"){$ECRApNumToCancel="1";}
    
    
    
    
    
   
    $conn->close();
    
    
    
    //Step1 -----------   Create Invoice
    $NewInvoiceArr = array();
    $newInvoiceId = "0";
    $NewInvoiceArr = TimologioApoApodeixiLianikis($parId,$NewCustomerId,$ECRApNumToCancel);
    $newInvoiceId = $NewInvoiceArr[0];
    $newInvoiceIsMydata  = $NewInvoiceArr[1];
    $newInvoiceParoxosId  = $NewInvoiceArr[2];
    
    
    
    
    //Step2  -----------   Cancel Old Parastatiko
    $CancelInvoiceArr = array();
    $CancelInvoiceId = "0";
    $CancelInvoiceArr = GoMakeAkyrotikoOnIssuedParast($parId,"8","ΛΟΓΩ ΕΚΔΟΣΗΣ ΤΙΜΟΛΟΓΙΟΥ ΣΕ ΑΝΤΙΚΑΤΑΣΤΑΣΗ ΑΠΟΔΕΙΞΗΣ ΛΙΑΝΙΚΗΣ");
    $CancelInvoiceId = $CancelInvoiceArr[0];
    $CancelInvoiceIsMydata  = $CancelInvoiceArr[1];
    $CancelInvoiceParoxosId  = $CancelInvoiceArr[2];
    
    
    
    // TO DO
   
    
    
    
    $PrintParastatikoCommand="php print_parastatika.php ".$newInvoiceId." > /dev/null &";
    //if($newInvoiceIsMydata=="1" && $newInvoiceParoxosId=="1"){  $PrintParastatikoCommand="php print_parastmydata.php ".$newInvoiceId." > /dev/null &";    }
    //if($newInvoiceParoxosId > 1  && $newInvoiceIsMydata=="0"){  $PrintParastatikoCommand="php print_paroxos.php ".$newInvoiceId." > /dev/null &";    }
    if($newInvoiceId>0){
        exec($PrintParastatikoCommand);
        //usleep(500000);
        sleep(1);
    }
    
    
    //GoMakeAkyrotikoOnIssuedParast
    $PrintAkyrotikoParastatikoCommand="php print_parastatika.php ".$CancelInvoiceId." > /dev/null &";
    if($CancelInvoiceIsMydata=="1" && $CancelInvoiceParoxosId=="1" ){  $PrintParastatikoCommand="php print_parastmydata.php ".$CancelInvoiceId." > /dev/null &";    }
    if($CancelInvoiceParoxosId > 1 && $CancelInvoiceIsMydata=="0" ){  $PrintParastatikoCommand="php print_paroxos.php ".$CancelInvoiceId." > /dev/null &";    }
    if($newInvoiceId>0){
        exec($PrintAkyrotikoParastatikoCommand);
        //usleep(500000);
        sleep(1);
    }
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";

    
    echo json_encode($resultArr);
    
}







































//   REPORTS - PRINT PARASTATIKA   ===========================================================================================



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
    $TargetPr = $conn->real_escape_string($inParamsArr[2]);
    
    $ISMYDATA = "0";
    $PAROXOSID = "0";
    $ParSeiraIsParoxos = "0";
 
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    $sql105 = "SELECT  t1.id,t2.directmydata,t2.paroxos
               FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id
                WHERE t1.id=$newParId ";
    $rs105 = $conn->query($sql105);
    while ($row105 = $rs105->fetch_array(MYSQLI_NUM)) {    
        $ISMYDATA = $row105[1];
        $ParSeiraIsParoxos = $row105[2];    
    }
    $rs105->free();
        
    
    if($PAROXOSID>1 && $ParSeiraIsParoxos=="1"){$ISMYDATA ="0";}
    if($ParSeiraIsParoxos=="0"){$PAROXOSID="1";}
    
    //*************************************************************************
    
    
    
   
    //DEBUG---------------------
    if($DebugON=="1" && $debugParam==$param){
        $myDebugData = "JDATA IN  $param  TargetPr: $TargetPr     ISMYDATA: $ISMYDATA     PAROXOSID:$PAROXOSID      newParId:$newParId";
        $myDebugData2 = $conn->real_escape_string($myDebugData);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData2')";
        $conn->query($mydebugsql);
    }
    
    $conn->close();
    
    
    //---------------------------------------------
    if($TargetPr=="1"){
        //If Reprint To Orgiginal
        $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
       // if($ISMYDATA=="1" && $PAROXOSID=="1"){  $PrintParastatikoCommand="php print_parastmydata.php ".$newParId." > /dev/null &";    }
       /*
        if($PAROXOSID > 1 && $ISMYDATA=="0"){  
            $PrintParastatikoCommand="php print_paroxos.php ".$newParId." > /dev/null &";           
        }
        */

    }else{
        //If Copy
        $PrintParastatikoCommand="php print_parastatika.php ".$newParId." 0   > /dev/null &";
    }
    
   
    
    
    
    
    //-----------------------------------------
    /*
    if($TargetPr=="0"){
        $PrintParastatikoCommand="php print_parcopy.php ".$newParId." > /dev/null &";
    }else{
        $PrintParastatikoCommand="php print_parastatika.php ".$newParId." > /dev/null &";
    }
    */
    if($newParId>0){
        exec($PrintParastatikoCommand);
        usleep(100000);
    }

    
 
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
    
}












if ($ok == 1 && $param == "REPRINT_ORDER"){     //TAKE AWAY PAYMENT   (ALTER CASH)
    
    
    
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
    ////send_debug_syslogFromNonSession("422_00", "-99", "-99", "-99", $DebugDataTxt);
    
   
    $conn->close();
    
    
    $PrintKitchenPrintsCommand="php print_kitchen.php ".$ordId." > /dev/null &";
    exec($PrintKitchenPrintsCommand);
    
   
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}


























if ($ok == 1 && $param == "600_10"){     //RESEND POS COMMAND  
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $paymentLineId = $conn->real_escape_string($inParamsArr[1]);
    
    
    $curPosVendorId = "0";
    $currPosDevId = "1";
    
    $sql10 = "SELECT t1.id, t3.id AS posdevId, t4.id AS vendorId   
            FROM paymentlines t1 LEFT JOIN paytypes t2 ON t1.fk_paytypes=t2.id LEFT JOIN posdevices t3 ON t2.fk_posdevices=t3.id 
            LEFT JOIN posvendors t4 ON t3.fk_posvendors=t4.id 
            WHERE t1.id=$paymentLineId ";
    
    if($DebugON=="1" && $debugParam==$param){
        $debugTXT = "JDATAIN $param  sql10: $sql10 ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currPosDevId = $row10[1];
        $curPosVendorId = $row10[2];
    }
    $rs10->free();
    $conn->close();
    
    
    $posVendorPhpFile = "eftpos_1155.php";
    if($curPosVendorId=="2"){ $posVendorPhpFile = "eftpos_epay.php"; }
    if($curPosVendorId=="3"){ $posVendorPhpFile = "eftpos_viva.php"; }
    if($curPosVendorId=="5"){ $posVendorPhpFile = "eftpos_CloudPosDriver.php"; }
    
    
    if($curPosVendorId!="1"){
        $GetKeyCommand="php ".$posVendorPhpFile."  CREATEPAYMENTREQUESTS  $currPosDevId  $paymentLineId   > /dev/null &";
        exec($GetKeyCommand);
        sleep(3);
    }
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}












if ($ok == 1 && $param == "600_20"){     //Check POS Payment status 
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $paymentLineId = $conn->real_escape_string($inParamsArr[1]);
    
    
    $curPosVendorId = "0";
    $currPosDevId = "1";
    
    $sql10 = "SELECT t1.id, t3.id AS posdevId, t4.id AS vendorId
            FROM paymentlines t1 LEFT JOIN paytypes t2 ON t1.fk_paytypes=t2.id LEFT JOIN posdevices t3 ON t2.fk_posdevices=t3.id
            LEFT JOIN posvendors t4 ON t3.fk_posvendors=t4.id
            WHERE t1.id=$paymentLineId ";
    
    if($DebugON=="1" && $debugParam==$param){
        $debugTXT = "JDATAIN $param  sql10: $sql10 ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currPosDevId = $row10[1];
        $curPosVendorId = $row10[2];
    }
    $rs10->free();
    $conn->close();
    
    
    $posVendorPhpFile = "eftpos_1155.php";
    if($curPosVendorId=="2"){ $posVendorPhpFile = "eftpos_epay.php"; }
    if($curPosVendorId=="3"){ $posVendorPhpFile = "eftpos_viva.php"; }
    if($curPosVendorId=="5"){ $posVendorPhpFile = "eftpos_CloudPosDriver.php"; }
    
    
    if($curPosVendorId!="1"){
        $GetKeyCommand="php ".$posVendorPhpFile."  CHECKPAYMENTSTATUS  $currPosDevId  $paymentLineId   > /dev/null &";
        exec($GetKeyCommand);
        sleep(5);
    }
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}






















if ($ok == 1 && $param == "850_10"){     //PENDING DELTIA PARAGELIAS GET DATA FROM PAROXO
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $ReqTblId = $conn->real_escape_string($inParamsArr[1]);
    if($ReqTblId==""){$ReqTblId="%";}
    if($ReqTblId=="%"){$ReqTblId="0";}
    
    $curPosVendorId = "0";
    $currPosDevId = "1";
    
    $sql90 = "DELETE FROM jsonvault WHERE `param`='PAROXOS_PENDIG_DELTIA'";
    $conn->query($sql90);
    
    
    $PAROXOSID="1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
  
    $conn->close();
    
  
    
    
    if($PAROXOSID!="1"){
        $CurrCommand="php paroxos_invportal.php  GETPENDINGDELTIAPAR  $ReqTblId  0   > /dev/null &";
        exec($CurrCommand);
        sleep(10);
    }
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "850_20"){     //ISSUE PENDING DELTIA PARAGELIAS STON PAROXO
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $ReqTblId = $conn->real_escape_string($inParamsArr[1]);
    if($ReqTblId==""){$ReqTblId="%";}
    if($ReqTblId=="%"){$ReqTblId="0";}
    
    $curPosVendorId = "0";
    $currPosDevId = "1";
    
    //$sql90 = "DELETE FROM jsonvault WHERE `param`='PAROXOS_PENDIG_DELTIA'";
    //$conn->query($sql90);
    
    
    $PAROXOSID="1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    $conn->close();
    
    
    
    
    if($PAROXOSID!="1"){
        $CurrCommand="php paroxos_invportal.php  ISSUEPENDINGDELTIAPAR  $ReqTblId  0   > /dev/null &";
        exec($CurrCommand);
        sleep(10);
    }
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}























//************-------------------**********************-----------------------************************-------------------






if ($ok == 1 && $param == "888_10"){     // AUTOMATION_OFF
    
   
    
    /*
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    $BILLREP_TOCASHREG = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'BILLREP_TOCASHREG'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $BILLREP_TOCASHREG = $row100[1];     }
    $rs100->free();
    
    //Normal Auto Tameiaki
    if($BILLREP_TOCASHREG=="0"){
        
        $AUTOMATIONOFF_AUTOPAYMENT = "0";
        $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='AUTOMATIONOFF_AUTOPAYMENT'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
            $AUTOMATIONOFF_AUTOPAYMENT = $row100[1];
        }
        $rs100->free();
        
        
        
        $sql10 = "UPDATE generalparams SET `value`='0' WHERE `param`='AUTO_APODEIXI' ";
        $conn->query($sql10);
        
        $sql20 = "UPDATE generalparams SET `value`='$AUTOMATIONOFF_AUTOPAYMENT' WHERE `param`='AUTO_PAYMENT' ";
        $conn->query($sql20);
        
    }//end   if($BILLREP_TOCASHREG=="0")
    
    
    if($BILLREP_TOCASHREG=="1"){
        $sql20 = "UPDATE generalparams SET `value`='0' WHERE `param`='BILLREP_CASHREGAUTO' ";
        $conn->query($sql20);
    }
    
    
    
    $conn->close();
    */
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
 
    
}





if ($ok == 1 && $param == "888_11"){     // AUTOMATION_ON
    
    /*
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
    trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    
    $BILLREP_TOCASHREG = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'BILLREP_TOCASHREG'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $BILLREP_TOCASHREG = $row100[1];     }
    $rs100->free();
    
    if($BILLREP_TOCASHREG=="0"){
        
        $AUTO_PAYMENT = "0";
        $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='AUTO_PAYMENT';";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
            $AUTO_PAYMENT = $row100[1];
        }
        $rs100->free();
        
        
        $sql10 = "UPDATE generalparams SET `value`='1' WHERE `param`='AUTO_APODEIXI' ";
        $conn->query($sql10);
        
        if($AUTO_PAYMENT=="1"){
            $sql20 = "UPDATE generalparams SET `value`='0' WHERE `param`='AUTO_PAYMENT' ";
            $conn->query($sql20);
        }
        
    }//end  if($BILLREP_TOCASHREG=="0")
        
    
    
    if($BILLREP_TOCASHREG=="1"){
        $sql20 = "UPDATE generalparams SET `value`='1' WHERE `param`='BILLREP_CASHREGAUTO' ";
        $conn->query($sql20);
    }
    
   
    
    
    $conn->close();
    */
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
    
    
}










if ($ok == 1 && $param == "889_10"){     // SUPERADMIN ON;
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $SUPERADMIN_FEATURE_ID = "0";
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE_ID = $row100[0];
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    
    if($SUPERADMIN_FEATURE=="1"){   
        $sql10 = "UPDATE generalparams SET `value`='1' WHERE `param`='SUPERADMIN_ACTIVATED' ";
        $conn->query($sql10);  
    }
    
  
    
    $conn->close();
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
    
}












if ($ok == 1 && $param == "889_30"){     // SUPERADMIN OFF
    
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    
    $SUPERADMIN_FEATURE_ID = "0";
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE_ID = $row100[0];
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    
    if($SUPERADMIN_FEATURE=="1"){
        $sql10 = "UPDATE generalparams SET `value`='0' WHERE `param`='SUPERADMIN_ACTIVATED' ";
        $conn->query($sql10);
    }
    
    
    
    $conn->close();
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
    
}










































if ($ok == 1 && $param == "910_00"){     // TEST PRINTERS
    
    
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
    $sql10="SELECT id,`name` FROM printers WHERE isactive=1 AND ip!='0.0.0.0' AND fk_printertypes IN (1,2,3,6,7)";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    //$DebugDataTxt = json_encode($inParamsArr);
    //////send_debug_syslogFromNonSession("420_00", "-99", "-99", "-99", $DebugDataTxt);
    
    $conn->close();
    
    $ArrSize = sizeof($resultArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currPrinterId = $resultArr[$i][0];
        $PrintPTestCommand="php print_testprint.php ".$currPrinterId." > /dev/null &";
        exec($PrintPTestCommand);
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














/*

if ($ok == 1 && $param == "001_20a___OLD"){     //print preview INVOICE  OR receipt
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


////send_debug_syslogFromNonSession("jdatain 001_20a ============ accId:$accId  accTblId:$accTblId ");

$PRINT_ZEROLINES = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'PRINT_ZEROLINES'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_ZEROLINES = $row100[1];     }
$rs100->free();





$outText  = "\n";

$LOGO_ONPRINTS = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'LOGO_ONPRINTS'";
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

////send_debug_syslogFromNonSession("jdatain 001_20a  OrderArrSize:$OrderArrSize ");



for ($ord=0; $ord< $OrderArrSize; $ord++){
$ordId =  $conn->real_escape_string($inParamsArr[1][$ord][0]);
$ordwaiterId = $conn->real_escape_string($inParamsArr[1][$ord][3]);
if($ordwaiterId<1){$ordwaiterId="1";}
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

//send_debug_syslogFromNonSession("jdatain 001_20a  address:$address     outText:$outText ");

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



////send_debug_syslogFromNonSession("001_20a Preview  AccName:$accName   Tot:$CurrTotal   ", 5 );


$resultArr =  array();
$resultArr[0] = "SUCCESS";
echo json_encode($resultArr);

}




*/



?>