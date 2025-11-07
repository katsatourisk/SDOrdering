<?php
session_start();
header('Content-Type: application/json');


$ok=0;
$CrossDomainData=0;
$lifetime=18000;




$currentusrid = '1';
$currCustomerId = '1';

$LogSrv_Host = "0.0.0.0";
$LogSrv_Prt ="514";

setcookie(session_name(),session_id(),time()+$lifetime);
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
    $currCustomerId = $_SESSION['cust_id'];
    $ok=1;
    $LogSrv_Host = $_SESSION['LogSrvHost'];
    $LogSrv_Prt = $_SESSION['LogSrvPort'];
}


require ("RSfunctions.php");


//Init   See later
$DebugONjc="0";
$debugParamJc="934_20xxxx";



$param = "NONE";
$inRawData="";
$inParamsArr = array();
$resultArr =  array();

$mypost = file_get_contents('php://input');
//LogDebugData("POSTED DATA :  $mypost");
$MyJData = json_decode(stripslashes($mypost));
$inDataArrSize = sizeof($MyJData);




if( isset($_POST["param"]) ) {
    $param = $_POST['param'];
    $inParamsArr = $_POST['jDataArr'];
    if($param!='' && $param!="NONE" && sizeof($inParamsArr)>0){
        $ok=1;
    }
    
    
    if (!is_ajax()) {
        //$ok=0;
        $CrossDomainData=1;
        
    }
    
    
   $serverIP = $_SERVER["SERVER_ADDR"];
   $DebugText = "jcommander at $serverIP  POST  param:$param      ok:$ok  CrossDomainData:$CrossDomainData";
   ////send_debug_syslogFromNonSession($DebugText);
    
    
   
}













if( !isset($_POST["param"]) && $inDataArrSize>0 ) {
    
    // $obj = json_decode(stripslashes($_POST['PostData']));
    // $MyJData = $obj->rec;
    $MyDebugData ="";
    
    
    
    foreach($MyJData as $MyRec) {
        
        $thisKey = $MyRec->lnkey;
        if($thisKey=="0"){
            $prevKey=$currKey;
            $currKey="0";
            // $newKey="0";
            $MyDebugData .=" key:0  ";
            $param = $MyRec->param;
            $DevSN = $MyRec->{'devsn'};
            $DevMAC = $MyRec->devmac;
            $DevPswd = $MyRec->pswd;
        }
        
        
        if($thisKey=="1"){
            $prevKey=$currKey;
            $currKey="1";
            $MyDebugData .=" key:1  ";
            $IncomingArrSize = $MyRec->ArrSize+1;
            for ($i=0; $i< $IncomingArrSize; $i++){
                $currInputStr = "x".strval($i);
                $inParamsArr[$i] = $MyRec->$currInputStr;
                $MyDebugData .=" idx:$i  currInputStr:$currInputStr     inParamsArr[i]:$inParamsArr[$i]  ";
            }
        }
    }//end for
    
    $checkArr =array();
    $checkArr = checkIfDeviceIsAllowed( $DevSN, $DevMAC, $param , $DevPswd );
    $ok = $checkArr[0];
    $LogSrv_Host =  $checkArr[1];
    $LogSrv_Prt =  $checkArr[2]; 
   // LogDebugData("jresponder param:$param   PostData:  $MyDebugData        ok:$ok");
    $DebugText = "VOLLEY TO jcommander param:$param   PostData:  $MyDebugData        ok:$ok";
    //send_debug_syslog($DebugText);
    //send_debug_syslogFromOuterScripts($DebugText,7,$LogSrv_Host,$LogSrv_Prt);
    
}








//*****************************************************************
//*****************************************************************
//*****************************************************************



$debugParamJc="NONE";
$debugParamJc= $_GET['debugParam'];
$debugParamJcPOST="NONE";
$debugParamJcPOST= $_POST['debugParam'];





if($debugParamJc=="TEST" || $debugParamJcPOST=="TEST" ||  $param == "TEST"){
    $ok=1;
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    $inTestData0 =  $conn->real_escape_string($inParamsArr[0]);
    $inTestData1 =  $conn->real_escape_string($inParamsArr[1]);
    $inTestData2 =  $conn->real_escape_string($inParamsArr[2]);
    
    $TestData = "TEST IN ".$currDttm . "  D0:".$inTestData0."  D1:".$inTestData1."  D2:".$inTestData2;
    
    
    ////send_debug_syslogFromNonSession($TestData);
    
        
    $sql10 = "INSERT INTO `temp` (data) VALUES ('$TestData')";
    $conn->query($sql10);
    $newTempID = $conn->insert_id;
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $newTempID;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}


//*****************************************************************
//*****************************************************************
//*****************************************************************






















if ($ok == 1 && $param == "003_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    $inOrderID =  $conn->real_escape_string($inParamsArr[1]);
    $inOlID =  $conn->real_escape_string($inParamsArr[2]);
    
    
    
    $origFkItems="-1";
    $origQty="0";
    $origPrice="-1";
    $origStage="-1";
    $origFkPrlist="-1";
    $origFkSrvOrder="-1";
    
    $sql10 = "SELECT id,fk_orders,fk_items,qty,price,stage,fk_pricelists,fk_serveorder FROM orderlines WHERE id='$inOlID'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $origFkItems = $row10[2];
        $origQty = $row10[3];
        $origPrice = $row10[4];
        $origStage = $row10[5];
        $origFkPrlist = $row10[6];
        $origFkSrvOrder = $row10[7];        
    }
    $rs10->free();
    
    
    $afterQty =  $origQty-1;
    $afterPrice = round((($origPrice/$origQty)*$afterQty),2);
    
    $sql15 = "UPDATE orderlines SET qty='$afterQty',price='$afterPrice' WHERE id='$inOlID'";
    $conn->query($sql15);
    
    $newPrice =  round(($origPrice/$origQty),2);
    $sql20 = "INSERT INTO orderlines (fk_orders,fk_items,qty,price,stage,fk_pricelists,fk_serveorder) VALUES ('$inOrderID','$origFkItems','1','$newPrice','$origStage','$origFkPrlist','$origFkSrvOrder')";
    $conn->query($sql20);
    $newOlID = $conn->insert_id;
    
    
    
    $OLRemarskArr = array();
    $sql30 = "SELECT id,qty,price,fk_remarkmults,fk_orderlines,fk_remarks,`name` FROM con_ol_remarks WHERE fk_orderlines='$inOlID'";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($OLRemarskArr, $row30);
    }
    $rs30->free();
     
    
    $ArrSize = sizeof($OLRemarskArr);
    for ($i=0; $i< $ArrSize; $i++){
        
        $afterRemPrice = round((($OLRemarskArr[2]/$OLRemarskArr[2])*$afterQty),2);
        $sql35="UPDATE con_ol_remarks SET qty='$afterQty',price='$afterRemPrice' WHERE id='$OLRemarskArr[0]'";
        $conn->query($sql35);
        
        $newRemarkPrice=round((($OLRemarskArr[2]/$OLRemarskArr[2])),2);
        $sql40 = "INSERT INTO con_ol_remarks (qty,price,fk_remarkmults,fk_orderlines,fk_remarks,`name`) VALUES ('1','$newRemarkPrice','$OLRemarskArr[3]','$OLRemarskArr[4]','$OLRemarskArr[5]','$OLRemarskArr[6]')";
        $conn->query($sql40);
        
    }
    
 
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $sql10;
    $resultArr[2] = $sql15;
    $resultArr[3] = $sql20;
    $resultArr[4] = $sql30;
    $resultArr[5] = $sql35;
    $resultArr[6] = $sql40;
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "003_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    $inAccID =  $conn->real_escape_string($inParamsArr[1]);
    $inCustD =  $conn->real_escape_string($inParamsArr[2]);
    
    $sql10 = "UPDATE `accounts` SET fk_customers='$inCustD' WHERE id='$inAccID'";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $sql10;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "003_40"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    $inOrderId =  $conn->real_escape_string($inParamsArr[1]);
    $inOLid =  $conn->real_escape_string($inParamsArr[2]);
    $inQty =  $conn->real_escape_string($inParamsArr[3]);
    $inPrice =  $conn->real_escape_string($inParamsArr[4]);
    
    
    $sql10 = "UPDATE `orderlines` SET qty='$inQty',price='$inPrice' WHERE id='$inOLid'";
    $conn->query($sql10);
    
    
    $OLRemarskArr = array();
    $sql30 = "SELECT id,qty,price,fk_remarkmults,fk_orderlines,fk_remarks,`name` FROM con_ol_remarks WHERE fk_orderlines='$inOLid'";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($OLRemarskArr, $row30);
    }
    $rs30->free();
    
    
    $ArrSize = sizeof($OLRemarskArr);
    for ($i=0; $i< $ArrSize; $i++){        
        $sql35="UPDATE con_ol_remarks SET price='0.00' WHERE id='$OLRemarskArr[0]'";
        $conn->query($sql35);
    }
    

    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    //$resultArr[1] = $sql10;
    echo json_encode($resultArr);
}








if ($ok == 1 && $param == "003_50"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    $inAccId =  $conn->real_escape_string($inParamsArr[1]);
       
    $sql10 = "UPDATE `accounts` SET stage='99' WHERE id='$inAccId';";
    $conn->query($sql10);
    
    $sql20 = "UPDATE `orders` SET stage='99' WHERE fk_accounts='$inAccId'";
    $conn->query($sql20);
    
    $sql30 = "UPDATE `orderlines` SET stage='99' WHERE fk_orders IN (SELECT id FROM orders WHERE fk_accounts='$inAccId')";
    $conn->query($sql30);
    
    $sql40 = "DELETE FROM orderlines WHERE stage='99'";
    $conn->query($sql40);
    $sql42 = "DELETE FROM orders WHERE stage='99'";
    $conn->query($sql42);
    $sql44 = "DELETE FROM accounts WHERE stage='99'";
    $conn->query($sql44);
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
   // $resultArr[1] = $sql10;
    echo json_encode($resultArr);
}













//================================================================================================================



if ($ok == 1 && $param == "120_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    $currDttm = getCurrentMysqlDateTime();
    $currBeginDttm = getBeginDttmOfDate($currDttm);

    
    
    
    $DELHISTORY_ONCLOSEDATE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'DELHISTORY_ONCLOSEDATE'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DELHISTORY_ONCLOSEDATE = $row100[1];     }
    $rs100->free();
    
    
    $DELALLDATA_ONCLOSEDATE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'DELALLDATA_ONCLOSEDATE'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DELALLDATA_ONCLOSEDATE = $row100[1];     }
    $rs100->free();
    
    
    if($DELALLDATA_ONCLOSEDATE=="0" && $DELHISTORY_ONCLOSEDATE=="1"){
        
        $sql10 = "DELETE FROM accounts WHERE dttm<'$currBeginDttm'";
        $conn->query($sql10);
        
        $sql12 = "DELETE FROM orders WHERE dttm<'$currBeginDttm'";
        $conn->query($sql12);
        
        $sql14 = "DELETE FROM orderlines WHERE fk_orders NOT IN (SELECT id FROM orders)";
        $conn->query($sql14);
        
        $sql16 = "DELETE FROM con_ol_remarks WHERE fk_orderlines NOT IN (SELECT id FROM orderlines)";
        $conn->query($sql16);
        
        
        $sql20 = "DELETE FROM payments WHERE dttm<'$currBeginDttm'";
        $conn->query($sql20);
        
        
        $sql22 = "DELETE FROM paymentlines WHERE fk_payments NOT IN (SELECT id FROM payments)";
        $conn->query($sql22);
        
        
        $sql30 = "DELETE FROM parastatika WHERE dttm<'$currBeginDttm'";
        $conn->query($sql30);
        
        $sql32 = "DELETE FROM parlines WHERE fk_parastatika NOT IN (SELECT id FROM parastatika)";
        $conn->query($sql32);
        
        
        
        
        
     
    }
    
    
    
    
    if($DELALLDATA_ONCLOSEDATE=="1"){
        $sql10 = "DELETE FROM con_ol_remarks WHERE id>1";
        $conn->query($sql10);
        
        $sql12 = "DELETE FROM orderlines WHERE id>1";
        $conn->query($sql12);
        
        $sql14 = "DELETE FROM orders WHERE id>1";
        $conn->query($sql14);
        
        $sql16 = "DELETE FROM accounts WHERE id>1";
        $conn->query($sql16);
        
        $sql18 = "DELETE FROM paymentlines WHERE id>1";
        $conn->query($sql18);
        
        $sql20 = "DELETE FROM payments WHERE id>1";
        $conn->query($sql20);
        
        
        $sql20 = "DELETE FROM payments WHERE id>1";
        $conn->query($sql20);
        
        $sql22 = "DELETE FROM parlines WHERE id>1";
        $conn->query($sql22);
        
        $sql24 = "DELETE FROM parastatika WHERE id>1";
        $conn->query($sql24);
        
        $sql26 = "UPDATE parseires SET lastnum='0'";
        $conn->query($sql26);
       }
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $sql10;
    echo json_encode($resultArr);
}














//===============================================================================================================



if ($ok == 1 && $param == "150_10"){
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
    $resultArr[0] = array();
    $resultArr[1] = array();
    $resultArr[2] = array();
    
    $DebugRecord=array();
    $DebugRecord[0]="-99";
    $DebugRecord[1]="-99";
    $DebugRecord[2]="-99";
    array_push($resultArr[0], $DebugRecord);
    array_push($resultArr[1], $DebugRecord);
    array_push($resultArr[2], $DebugRecord);
    
    
    
    
    
    
    //************NEW CUSTOMER _PHONE ******************************************************
    $inCustArrSize = sizeof($inParamsArr[1]);
    
    for ($cust=0; $cust< $inCustArrSize; $cust++){
        $incd =  $conn->real_escape_string($inParamsArr[1][$cust][0]);
        $incName =  $conn->real_escape_string($inParamsArr[1][$cust][1]);
        $incDelivRem =  $conn->real_escape_string($inParamsArr[1][$cust][2]);
        $incAddress =  $conn->real_escape_string($inParamsArr[1][$cust][3]);
        $incArea =  $conn->real_escape_string($inParamsArr[1][$cust][4]);
        $incCity =  $conn->real_escape_string($inParamsArr[1][$cust][5]);
        $incFloor =  $conn->real_escape_string($inParamsArr[1][$cust][6]);
        $incRingName =  $conn->real_escape_string($inParamsArr[1][$cust][6]);
        $incPassCode =  $conn->real_escape_string($inParamsArr[1][$cust][7]);
        $incRemarks =  $conn->real_escape_string($inParamsArr[1][$cust][8]);
        $incAfm =  $conn->real_escape_string($inParamsArr[1][$cust][9]);
        $incDoy =  $conn->real_escape_string($inParamsArr[1][$cust][10]);
        $incMail =  $conn->real_escape_string($inParamsArr[1][$cust][11]);
        
        
        $CustomerExists = "0";
        
        if($incd==""){$incd="-9";}
        $sql10 = "SELECT id,`name` FROM customers WHERE extid=$incd";
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
            $CustomerExists="1";
            $newCustId=$row10[0];
        }
        
        $inPhonesArrSize = sizeof($inParamsArr[2]);
        for ($ph=0; $ph< $inPhonesArrSize; $ph++){
            $phId =  $conn->real_escape_string($inParamsArr[2][$ph][0]);
            $phPhone =  $conn->real_escape_string($inParamsArr[2][$ph][1]);
            $phCloudCustExtId =  $conn->real_escape_string($inParamsArr[2][$ph][2]);
            $phCloudCustId =  $conn->real_escape_string($inParamsArr[2][$ph][3]);
            
            if($phCloudCustId==$incd){
                $sql12 = "SELECT id,`phone`,fk_customers FROM phones WHERE `phone`='$phPhone' AND isactive=1 ORDER BY id DESC LIMIT 1";
                $rs12 = $conn->query($sql12);
                while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
                    $CustomerExists="1";
                    $newCustId=$row12[2];
                    $inParamsArr[2][$ph][2] = $row12[0];
                }
            }  
        }
        
        
        if( $CustomerExists == "0"){
            $sql20 = "INSERT INTO customers (`name`,islianiki,isactive,remarks,fk_customertypes,person,profession,address,`area`,city,afm,doy,deliveryremarks,`floor`,
                        ringname,extId,tomobiles,  is_hotel,gpslat,gpslng) VALUES
                      ('$incName','0','1','$incRemarks','1','$incName','ΙΔΙΩΤΗΣ','$incAddress','$incArea','$incCity','$incAfm','$incDoy','$incDelivRem','$incFloor',
                            '$incRingName','$incd','0','0','0','0')";
            // error_log("JCOMMANDER  param:$param  sql20:$sql20",0);
            $conn->query($sql20);
            $newCustId = $conn->insert_id;
        }
        $currArrRecord = array();
        $currArrRecord[0] = $incd;
        $currArrRecord[1] = $newCustId;
        array_push($resultArr[1], $currArrRecord);
        
    }//end for cust
    
    
    
    
    
    $inPhonesArrSize = sizeof($inParamsArr[2]);
    for ($ph=0; $ph< $inPhonesArrSize; $ph++){
        $phId =  $conn->real_escape_string($inParamsArr[2][$ph][0]);
        $phPhone =  $conn->real_escape_string($inParamsArr[2][$ph][1]);
        $phCloudCustExtId =  $conn->real_escape_string($inParamsArr[2][$ph][2]);
        $phCloudCustId =  $conn->real_escape_string($inParamsArr[2][$ph][3]);
        
        $currCustId = "0";
        $sql30 = "SELECT id,`name` FROM customers WHERE extid=$phCloudCustId";
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $currCustId=$row30[0];
        }
        $rs30->free();
        
        
        $phoneExists = "0";
        $sql32 = "SELECT id,`phone`,fk_customers FROM phones WHERE `phone`='$phPhone' AND fk_customers='$currCustId' AND isactive=1 ORDER BY id DESC LIMIT 1";
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $phoneExists = "1";
            $newPhoneId=$row32[0];
        }
        $rs32->free();
        
        
        if($phoneExists=="0"){
            $sql34 = "INSERT INTO `phones` (`phone`,remarks,fk_customers,isactive,isconfirmed,extid) VALUES ('$phPhone','CLOUD','$currCustId','1','1','$phId')";
            //error_log("JCOMMANDER  param:$param  sql34:$sql34",0);
            $conn->query($sql34);
            $newPhoneId = $conn->insert_id;   
        }



    
        
        $currArrRecord = array();
        $currArrRecord[0] = $phId;
        $currArrRecord[1] = $newPhoneId;
        array_push($resultArr[2], $currArrRecord);
        
        
        
    }//end for phones
    
    
    
    
    
    
    
    $inOrdersArrSize = sizeof($inParamsArr[0]);
    for ($ord=0; $ord< $inOrdersArrSize; $ord++){
        $InOrdId =  $conn->real_escape_string($inParamsArr[0][$ord][0]);
        $ordDttm =  $conn->real_escape_string($inParamsArr[0][$ord][1]);
        $ordRemarks =  $conn->real_escape_string($inParamsArr[0][$ord][2]);
        $ordCustCloudId =  $conn->real_escape_string($inParamsArr[0][$ord][3]);
        $ordIsPayed =  $conn->real_escape_string($inParamsArr[0][$ord][4]);
        $ordgpsLat =  $conn->real_escape_string($inParamsArr[0][$ord][5]);
        $ordgpsLng =  $conn->real_escape_string($inParamsArr[0][$ord][6]);
        
        
        $ordDttm = UTCTimeToLocalTime($ordDttm);
        
        if(intval($InOrdId)<1){$InOrdId="-5";}
        if(intval($ordCustCloudId)<1){$ordCustCloudId="-5";}
        
        $currOrderTotal = "0";
        
        
        $OkToGo="1";
        //check If Double
        
        $sql40 = "SELECT id,`name` FROM accounts WHERE extid='$InOrdId'";
        // error_log("JCOMMANDER L668 ==  $sql40 ",0);
        $rs40 = $conn->query($sql40);
        while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
            $OkToGo="0";
        }
        $rs40->free();
        
        if($ordCustCloudId<2){
            $OkToGo="0";
        }
        
        
        
        if($OkToGo=="1"){
            $accTblId="0";
            $sql06="SELECT t1.id,t1.`name` FROM `tables` t1 LEFT JOIN posts t2 ON t1.fk_posts=t2.id WHERE t2.isdelivery='1' AND t2.isactive=1 AND t1.isactive=1";
            $rs06 = $conn->query($sql06);
            while ($row06 = $rs06->fetch_array(MYSQLI_NUM)) {
                $accTblId = $row06[0];
            }
            $rs06->free();
            
            $currCustId ="0";
            $sql42 = "SELECT id,`name` FROM customers WHERE extid=$ordCustCloudId";
            $rs42 = $conn->query($sql42);
            while ($row42 = $rs42->fetch_array(MYSQLI_NUM)) {
                $currCustId = $row42[0];
            }
            $rs42->free();
            
    
            $PRINT_DELIVERYNOTE = "0";
            
            $sql10 = "INSERT INTO `accounts` (`name`,dttm,stage,fk_customers,fk_tables,remarks,extid) VALUES ('DELIVERY','$ordDttm','1','$currCustId','$accTblId','$ordRemarks','$InOrdId')";
            $conn->query($sql10);
            $accId = $conn->insert_id;
            
            $sql20 = "INSERT INTO `orders` (dttm,stage,fk_accounts,fk_waiters,userid,extid) VALUES ('$ordDttm','1','$accId','1','1','$InOrdId')";
            $conn->query($sql20);
            $ordId = $conn->insert_id;
            
            
            $currArrRecord = array();
            $currArrRecord[0] = $InOrdId;
            $currArrRecord[1] = $ordId;
            $currArrRecord[2] = $currCustId;
            array_push(($resultArr[0]), $currArrRecord);
            
 
            $olPrlistId = "2";
            $sql24 = "SELECT id,`name` FROM pricelists WHERE isdelivery=1 AND isactive=1 ORDER BY id LIMIT 1";
                $rs24 = $conn->query($sql24);
                while ($row24 = $rs24->fetch_array(MYSQLI_NUM)) {
                    $olPrlistId = $row24[0];
                }
                $rs24->free();
            
                
                
                
                
            $inOLsArrSize = sizeof($inParamsArr[0][$ord][9]);
            for ($ordln=0; $ordln< $inOLsArrSize; $ordln++){
                $lnId =  $conn->real_escape_string($inParamsArr[0][$ord][9][$ordln][0]);
                $lnItemextId =  $conn->real_escape_string($inParamsArr[0][$ord][9][$ordln][1]);
                $lnQty =  $conn->real_escape_string($inParamsArr[0][$ord][9][$ordln][2]);
                $lnPrice =  $conn->real_escape_string($inParamsArr[0][$ord][9][$ordln][3]);
                $lnRemarks =  $conn->real_escape_string($inParamsArr[0][$ord][9][$ordln][4]);
               
                $lnQty = preg_replace( '/,/', '.', $lnQty);
                $lnQty = str_replace(",",".",$lnQty);
                $lnPrice = preg_replace( '/,/', '.', $lnPrice);
                $lnPrice = str_replace(",",".",$lnPrice);
                
                $currOrderTotal += $lnPrice;
                
                $sql30 = "INSERT INTO orderlines (fk_orders,fk_items,qty,price,fk_pricelists,fk_serveorder,stage,extid) VALUES 
                            ('$ordId','$lnItemextId','$lnQty','$lnPrice','$olPrlistId','1','1','$lnId')";
                $conn->query($sql30);
                $olId = $conn->insert_id;
                
                
                $sql32 = "UPDATE items SET portions=IF(portions>=$lnQty,  portions-$lnQty, 0) WHERE portions>0 AND id=$lnItemextId";
                $conn->query($sql32);
                
                
                $remlnArrSize = sizeof($inParamsArr[0][$ord][9][$ordln][7]);
                for ($rem=0; $rem< $remlnArrSize; $rem++){
                    $rlnId =  $conn->real_escape_string($inParamsArr[0][$ord][9][$ordln][7][$rem][0]);
                    $rlnRemCloudExtId =  $conn->real_escape_string($inParamsArr[0][$ord][9][$ordln][7][$rem][1]);
                    $rlnRemMultExtId =  $conn->real_escape_string($inParamsArr[0][$ord][9][$ordln][7][$rem][2]);
                    $rlnPrice =  $conn->real_escape_string($inParamsArr[0][$ord][9][$ordln][7][$rem][3]);
                    $rlnName =  $conn->real_escape_string($inParamsArr[0][$ord][9][$ordln][7][$rem][4]);
                    
                    $rlnPrice = preg_replace( '/,/', '.', $rlnPrice);
                    $rlnPrice = str_replace(",",".",$rlnPrice);
                    
                    $currOrderTotal += $rlnPrice;
                    
                    $sql40 = "INSERT INTO con_ol_remarks (qty,price,fk_remarkmults,fk_orderlines,fk_remarks,`name`,extid) VALUES
                               ('$lnQty','$rlnPrice','$rlnRemMultExtId','$olId','$rlnRemCloudExtId','$rlnName','$rlnId')";
                    $conn->query($sql40);
                }//end for $rem
                
                
            }//end for $ordln
            
            
            if($ordIsPayed=="1"){
                $sql50 = "INSERT INTO payments (dttm,fk_waiters,fk_accounts,parastatika_ids,ol_ids)
                        VALUES ('$ordDttm','1','$accId','','ALL_OLS');";
                $conn->query($sql50);
                $NewPayId = $conn->insert_id;
                $sql55 = "INSERT INTO paymentlines (ammount,fk_payments,fk_paytypes) VALUES ('$currOrderTotal','$NewPayId','2');";
                $conn->query($sql55);
            }
            
            
            
            
            
        }//end if ok to go
        
    }//end for ord
    
    
    $PRINT_DELIVERYNOTE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PRINT_DELIVERYNOTE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_DELIVERYNOTE = $row100[1];     }
    $rs100->free();
    
    
    
    $PRINT_2NDDELIVERYNOTE = "0";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='DLVRYNOTE_2NDPRINT'";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {    $PRINT_2NDDELIVERYNOTE = $row101[1];     }
    $rs101->free();
    
    
  
    
    $conn->close();
    
    
    //$DebugTextArr = json_encode($resultArr);
    // error_log("JCOMMANDER  param:$param  DebugTextArr:$DebugTextArr",0);
    
  
    
    echo json_encode($resultArr);
    
    
    //Take Care Of  Print Orders
    $OrdersInsArrSize = sizeof($resultArr[0]);
    for ($ord=0; $ord< $OrdersInsArrSize; $ord++){
        $currOrderId = $resultArr[0][$ord][1];
        $currOrderCustId = $resultArr[0][$ord][2];
        $PrintKitchenPrintsCommand="php print_kitchen.php ".$currOrderId." > /dev/null &";
        
        error_log("JCOMMANDER  param:$param  PrintKitchenPrintsCommand: $PrintKitchenPrintsCommand",0);
        
        exec($PrintKitchenPrintsCommand);
        usleep(300);
    }
    
    
    
    
    error_log("JCOMMANDER  param:$param  PRINT_DELIVERYNOTE: $PRINT_DELIVERYNOTE      PRINT_2NDDELIVERYNOTE:$PRINT_2NDDELIVERYNOTE   ",0);
    //Take Care Of  Prints  DeliveryNotes
    $OrdersInsArrSize = sizeof($resultArr[0]);
    for ($ord=0; $ord< $OrdersInsArrSize; $ord++){
        $currOrderId = $resultArr[0][$ord][1];
        $currOrderCustId = $resultArr[0][$ord][2];
             
        if($PRINT_DELIVERYNOTE=="1" && $currOrderCustId>1){
            $PrintDeliveryNoteCommand="php print_deliverynote.php ".$currOrderId." 0 0> /dev/null &";
            error_log("JCOMMANDER  param:$param  PrintDeliveryNoteCommand: $PrintDeliveryNoteCommand",0);
            exec($PrintDeliveryNoteCommand);
            usleep(300);
        }
        
        
        
        if($PRINT_2NDDELIVERYNOTE=="1" && $PRINT_DELIVERYNOTE=="1" && $currOrderCustId>1){
            usleep(300);
            $PrintDeliveryNoteCommand2="php print_deliverynote.php ".$currOrderId." 0 0> /dev/null &";        
            error_log("JCOMMANDER  param:$param  PrintDeliveryNoteCommandNO2: $PrintDeliveryNoteCommand",0);
            exec($PrintDeliveryNoteCommand2);
            usleep(300);
            
        }
        
        
        
    }
    
    
    
    error_log("JCOMMANDER  param:$param  END...........................",0);
    
   
   
}






























//-------------------------------------------------------------------------------------------------------



if ($ok == 1 && $param == "150_50"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    error_log("JCOMMANDER 150_50 GO!!!!  ================================== ",0);
    
    
    $currDttm = getCurrentMysqlDateTime();
    //$currBeginDttm = getBeginDttmOfDate($currDttm);
    
    
    $RSYSTEM3CLOUD_ADDRESS = "0.0.0.0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'RSYSTEM3CLOUD_ADDRESS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $RSYSTEM3CLOUD_ADDRESS = $row100[1];     }
    $rs100->free();
    
    if($RSYSTEM3CLOUD_ADDRESS != "0.0.0.0"){
        
        $RSYSTEM3CLOUD_SECRET = "abcdefghijklmn";
        $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'RSYSTEM3CLOUD_SECRET'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $RSYSTEM3CLOUD_SECRET = $row100[1];     }
        $rs100->free();
        
               
        
        $DataToServerArr = array();
        $DataToServerArr[0] = "REPLY_RSYSTEMCLOUD_DATA";
        $DataToServerArr[1] = $RSYSTEM3CLOUD_SECRET;
        $DataToServerArr[2] = $inParamsArr;
        
        $resultArr = array();
        
        $currURL = 'https://'.$RSYSTEM3CLOUD_ADDRESS.'/admin/jdataout.php';
        $ch = curl_init();
        //$ch = curl_init($currURL);
        
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt ($ch, CURLOPT_SSL_VERIFYHOST, false);
        
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $currURL);
        
        
        $jsonDataEncoded = json_encode($DataToServerArr);
        
        //error_log("905_60   jsonDataEncoded:$jsonDataEncoded",0);
        
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        
        
        $result = curl_exec($ch);
        sleep(1);
        if(curl_errno($ch)){
            error_log("CURL ERROR ".curl_error($ch),0);
            
        }else{
            //$JsonStrResult = substr(trim($result), -1);
            //$JsonStrResult2 = trim($JsonStrResult);
            $JsonStrResult = trim($result);
            
            error_log("CURL JsonStrResult: $JsonStrResult",0);
            echo($JsonStrResult);
        }
        
        curl_close($ch);
        
        
        
        
    }//end if ($RSYSTEM3CLOUD_ADDRESS != "0.0.0.0"){
    
    
    $conn->close();

}











if ($ok == 1 && $param == "180_40"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    $ParIdsToUpArr = array();
    $ParIdsToUpArr = $inParamsArr[1];
    $ParIdsToUp = implode(',', $ParIdsToUpArr);
    $ParIdsToUp= $conn->real_escape_string($ParIdsToUp);
    
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    $DebugTxt = $conn->real_escape_string("JCOMMANDER $param   ParIdsToUp:  $ParIdsToUp  ");
    $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    
    
    $ParIdsToUpArrSize = sizeof($ParIdsToUpArr);
    for ($p=0; $p< $ParIdsToUpArrSize; $p++){
        $currParId = $ParIdsToUpArr[$p];
        if($currParId>0){
            $PrintParastatikoCommand="php print_parastatika.php ".$currParId." > /dev/null &";
            exec($PrintParastatikoCommand);
            sleep(1);
        }
    }
    
    $conn->close();
   
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $ParIdsToUp;
    echo json_encode($resultArr);
    
    
    
}









//==============================================================================================================





if ($ok == 1 && $param == "200_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
   
    $id= $conn->real_escape_string($inParamsArr[0]);
    $sname= $conn->real_escape_string($inParamsArr[1]);
    $reppr= $conn->real_escape_string($inParamsArr[2]);
    $usualVatId= $conn->real_escape_string($inParamsArr[3]);
    $usualMyDataItemId= $conn->real_escape_string($inParamsArr[4]);
  
    $sql10 = "INSERT INTO `itemgroups` (`name`,reppr,isactive,extid,fk_vat,fk_mydataitemcats) VALUES ('$sname','$reppr','1','-1','$usualVatId','$usualMyDataItemId')";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "200_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $sname= $conn->real_escape_string($inParamsArr[1]);
    $reppr= $conn->real_escape_string($inParamsArr[2]);
    $usualVatId= $conn->real_escape_string($inParamsArr[3]);
    $usualMyDataItemId= $conn->real_escape_string($inParamsArr[4]);
    
    $sql10 = "UPDATE `itemgroups` SET `name`='$sname',reppr='$reppr',isactive='1',fk_vat='$usualVatId', fk_mydataitemcats='$usualMyDataItemId' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "200_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $sname= $conn->real_escape_string($inParamsArr[1]);
    $reppr= $conn->real_escape_string($inParamsArr[2]);
    $usualVatId= $conn->real_escape_string($inParamsArr[3]);
    $usualMyDataItemId= $conn->real_escape_string($inParamsArr[4]);

    $sql10 = "UPDATE `itemgroups` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}












if ($ok == 1 && $param == "202_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
   
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $sname = $conn->real_escape_string($inParamsArr[1]);
    $reppr = $conn->real_escape_string($inParamsArr[2]);
    $gId = $conn->real_escape_string($inParamsArr[3]);
    $color = $conn->real_escape_string($inParamsArr[4]);
    $ValtId = $conn->real_escape_string($inParamsArr[5]);
    $AutoRemarksOn = $conn->real_escape_string($inParamsArr[6]);
    $MyDataUsualItemCat = $conn->real_escape_string($inParamsArr[7]);
    
    
    $sql10 = "INSERT INTO `itemcats` (`name`,reppr,fk_itemgroups,btncolor,fk_vat,autoremarks,fk_mydataitemcats) 
                VALUES ('$sname','$reppr','$gId','$color','$ValtId','$AutoRemarksOn','$MyDataUsualItemCat')";
    
    //if($DebugONjc=="1"){ error_log("JCOMMANDER   $param   sql10: $sql10",0);  }
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "202_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $sname = $conn->real_escape_string($inParamsArr[1]);
    $reppr = $conn->real_escape_string($inParamsArr[2]);
    $gId = $conn->real_escape_string($inParamsArr[3]);
    $color = $conn->real_escape_string($inParamsArr[4]);
    $ValtId = $conn->real_escape_string($inParamsArr[5]);
    $AutoRemarksOn = $conn->real_escape_string($inParamsArr[6]);
    $MyDataUsualItemCat = $conn->real_escape_string($inParamsArr[7]);
    
    $sql10 = "UPDATE `itemcats` SET `name`='$sname',reppr='$reppr',fk_itemgroups='$gId',btncolor='$color',isactive='1',fk_vat='$ValtId', autoremarks='$AutoRemarksOn',
                fk_mydataitemcats='$MyDataUsualItemCat'  WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "202_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $sname = $conn->real_escape_string($inParamsArr[1]);
    $reppr = $conn->real_escape_string($inParamsArr[2]);
    $gId = $conn->real_escape_string($inParamsArr[3]);
    $color = $conn->real_escape_string($inParamsArr[4]);
    $ValtId = $conn->real_escape_string($inParamsArr[5]);
    $AutoRemarksOn = $conn->real_escape_string($inParamsArr[6]);
    $MyDataUsualItemCat = $conn->real_escape_string($inParamsArr[7]);
    
    $sql10 = "UPDATE `itemcats` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}






















if ($ok == 1 && $param == "204_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $itname = $conn->real_escape_string($inParamsArr[1]);
    $itname2= $conn->real_escape_string($inParamsArr[2]);
    $catid = $conn->real_escape_string($inParamsArr[3]);
    $srvpr = $conn->real_escape_string($inParamsArr[4]);
    $reppr = $conn->real_escape_string($inParamsArr[5]);
    $erpcode = $conn->real_escape_string($inParamsArr[6]);
    $itemnotes = $conn->real_escape_string($inParamsArr[7]);
    $color = $conn->real_escape_string($inParamsArr[8]);
    $tocloud = $conn->real_escape_string($inParamsArr[9]);
    if($itname2==""){$itname2=$itname;}
    if($itname2==""){$itname2=$itname;}
    
    
    $mydatacat = $conn->real_escape_string($inParamsArr[10]);
    $mmId = $conn->real_escape_string($inParamsArr[11]);
    $CashRegDep = $conn->real_escape_string($inParamsArr[12]);
    
    
    $TabPricesArr = array();
    $TabPrintersArr = array();
    $TabPricesArr = $inParamsArr[15];
    $TabPrintersArr = $inParamsArr[16];
    $TabRemarkPricesArr = $inParamsArr[17];
    $TabRemarksArr = $inParamsArr[18];
    $TabQRCodeArr = $inParamsArr[19];
    
    
    $EcrDepNo = "0";
    $sql05 = "SELECT id,depno FROM tameiakideps WHERE id='$CashRegDep'";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $EcrDepNo = $row05[1];
    }
    $rs05->free();
    
    
      
    $sql10 = "INSERT INTO `items` (`name`,name2,fk_itemcats,fk_serveorder,reppr,erpcode,longname,btncolor,tocloud,fk_mydataitemcats,fk_mm, cashdep,fk_tameiakideps) VALUES 
               ('$itname','$itname2','$catid','$srvpr','$reppr','$erpcode','$itemnotes','$color','$tocloud','$mydatacat','$mmId','$EcrDepNo','$CashRegDep')";
    $conn->query($sql10);
    $newItemId = $conn->insert_id;
    
    $priceListsIdArr = array();
    $sql15="SELECT id,`name` FROM pricelists;";
    $rs15 = $conn->query($sql15);
    while ($row15 = $rs15->fetch_array(MYSQLI_NUM)) {
        array_push($priceListsIdArr, $row15[0]);
    }
    $rs15->free();
    
    
    
    $newItemVatId="3";   //13%
    if($CashRegDep>1){
        $sql12 = "SELECT id,fk_vat FROM tameiakideps WHERE id='$CashRegDep'";
        $rs12 = $conn->query($sql12);
        while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
            $newItemVatId =  $row12[1];
        }
        $rs12->free();
        
    }
    
    
    $priceListsIdArrSize = sizeof($priceListsIdArr);
    for ($i=0; $i< $priceListsIdArrSize; $i++){
        $currPriceListId = $priceListsIdArr[$i];
        $sql20 = "INSERT INTO itemprices(fk_items,fk_pricelists,price,fk_vat) VALUES ('$newItemId','$currPriceListId','0','$newItemVatId')";
        $conn->query($sql20);
        
    }
    
    //$sql20 = "INSERT INTO itemprices(fk_items,fk_pricelists,price) VALUES ('$newItemId','1','0')";
    //$conn->query($sql20);
    
    $sql30 = "INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$newItemId','2')";
    $conn->query($sql30);
    
    
    
    
    
    //TABS NEW STUFF -----------------------
    $id = $newItemId;
    
    //Tabs-------Printers
    $SIMPLIFIED_KPRINTERS = "0";
    $sql37 = "SELECT id,`value` FROM generalparams WHERE `param`='SIMPLIFIED_KPRINTERS';";
    $rs37 = $conn->query($sql37);
    while ($row37 = $rs37->fetch_array(MYSQLI_NUM)) {
        $SIMPLIFIED_KPRINTERS = $row37[1];
    }
    $rs37->free();
    
    
    if($SIMPLIFIED_KPRINTERS=="1"){
        $postsArr = array();
        $sql35 = "SELECT id,`name` FROM posts WHERE isactive=1";
        $rs35 = $conn->query($sql35);
        while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
            array_push($postsArr, $row35);
        }
        $rs35->free();
        
        $postsArrSize = sizeof($postsArr);
        $TabPrintersArrSize = sizeof($TabPrintersArr);
        
        for ($p=0; $p< $TabPrintersArrSize; $p++){
            $currConId = $conn->real_escape_string($TabPrintersArr[$p][0]);
            $currPrinterId = $conn->real_escape_string($TabPrintersArr[$p][1]);
            $currPrinterON = $conn->real_escape_string($TabPrintersArr[$p][2]);
            
            if($currPrinterON=="0"){
                $sql36 = "DELETE FROM con_kitchenprinters WHERE fk_items='$id' AND fk_printers='$currPrinterId'"; 
                $conn->query($sql36);
            }//end if $currPrinterON=="0"
            
            if($currPrinterON=="1"){
                for  ($pst=0; $pst< $postsArrSize; $pst++){
                    $currPostId = $postsArr[$pst][0];
                    $sql36 = "INSERT INTO con_kitchenprinters(fk_items,fk_posts,fk_printers) VALUES ('$id','$currPostId','$currPrinterId')";
                    $conn->query($sql36);
                }//end for pst
                
            }//end if $currPrinterON=="1"
            
        }//end for p
        
    }//end $SIMPLIFIED_KPRINTERS
    
    
    
    //Tabs-------RemarkPrices     $TabRemarkPricesArr
    $TabRemarkPricesArrSize = sizeof($TabRemarkPricesArr);
    for ($r=0; $r< $TabRemarkPricesArrSize; $r++){
        $currConId = $conn->real_escape_string($TabRemarkPricesArr[$r][0]);
        $currRemPriceMult = $conn->real_escape_string($TabRemarkPricesArr[$r][4]);
        $currRemPrice = $conn->real_escape_string($TabRemarkPricesArr[$r][5]);
        
        $sql39 = "UPDATE remarkprices SET pricemult='$currRemPriceMult',price='$currRemPrice' WHERE id='$currConId'";
      
        
        $conn->query($sql39);
    }
    
    
    
    //Tabs-------Remarks   $TabRemarksArr
    $TabRemarksArrSize = sizeof($TabRemarksArr);
    
    for ($r=0; $r< $TabRemarksArrSize; $r++){
        $currConId = $conn->real_escape_string($TabRemarksArr[$r][0]);
        $currRemarkId = $conn->real_escape_string($TabRemarksArr[$r][1]);
        $currRemCatId = $conn->real_escape_string($TabRemarksArr[$r][2]);
        if ($currRemCatId==""){$currRemCatId="%";}
        $currRemarkON = $conn->real_escape_string($TabRemarksArr[$r][3]);
        if($currRemarkON=="1"){
            $sql38 = "INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$id','$currRemarkId')";
            $conn->query($sql38);
            $sql38a = "INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$id','2')";
            $conn->query($sql38a);
        }else{
            $OkToDelete = "0";
            
            $sql37 = "SELECT id,`name` FROM remarks WHERE id='$currRemarkId' ";
            if($currRemCatId!="%"){ $sql37.= "AND fk_remcats='$currRemCatId'"; }

            $rs37 = $conn->query($sql37);
            while ($row37 = $rs37->fetch_array(MYSQLI_NUM)) {
                $OkToDelete = "1";
            }
            $rs37->free();
            if($currRemCatId=="%"){$OkToDelete = "1";}
            if($OkToDelete == "1"){
                $sql38 = "DELETE FROM con_items_remarks WHERE fk_items='$id' AND fk_remarks='$currRemarkId' AND fk_remarks>2";
                $conn->query($sql38);
            }//end  if($OkToDelete == "1"){
        }//end else
    }//end for r
    
    
    
    
    
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}























if ($ok == 1 && $param == "204_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
  
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $itname = $conn->real_escape_string($inParamsArr[1]);
    $itname2= $conn->real_escape_string($inParamsArr[2]);
    $catid = $conn->real_escape_string($inParamsArr[3]);
    $srvpr = $conn->real_escape_string($inParamsArr[4]);
    $reppr = $conn->real_escape_string($inParamsArr[5]);
    $erpcode = $conn->real_escape_string($inParamsArr[6]);
    $itemnotes = $conn->real_escape_string($inParamsArr[7]);
    $color = $conn->real_escape_string($inParamsArr[8]);
    $tocloud = $conn->real_escape_string($inParamsArr[9]);
    if($itname2==""){$itname2=$itname;}
    
    $mydatacat = $conn->real_escape_string($inParamsArr[10]);
    $mmId = $conn->real_escape_string($inParamsArr[11]);
    $CashRegDep = $conn->real_escape_string($inParamsArr[12]);
    
    
    $TabPricesArr = array();
    $TabPrintersArr = array();
    $TabPricesArr = $inParamsArr[15];
    $TabPrintersArr = $inParamsArr[16];
    $TabRemarkPricesArr = $inParamsArr[17];
    $TabRemarksArr = $inParamsArr[18];
    $TabQRCodeArr = $inParamsArr[19];
    
    
    
    $EcrDepNo = "0";
    $sql05 = "SELECT id,depno FROM tameiakideps WHERE id='$CashRegDep'";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $EcrDepNo = $row05[1];
    }
    $rs05->free();
    
    
    
    $sql10 = "UPDATE `items` SET `name`='$itname' ,name2='$itname2' ,fk_itemcats='$catid' ,fk_serveorder='$srvpr' ,reppr='$reppr' ,erpcode='$erpcode' ,
                longname='$itemnotes' ,btncolor='$color' ,tocloud='$tocloud', fk_mydataitemcats='$mydatacat', fk_mm='$mmId',   isactive='1' ,
                cashdep='$EcrDepNo' ,  fk_tameiakideps='$CashRegDep'  WHERE id='$id'";  
    $conn->query($sql10); 
    
    
    
    $priceListsIdArr = array();
    $sql15="SELECT id,`name` FROM pricelists;";
    $rs15 = $conn->query($sql15);
    while ($row15 = $rs15->fetch_array(MYSQLI_NUM)) {
        array_push($priceListsIdArr, $row15[0]);
    }
    $rs15->free();
    

    
    $priceListsIdArrSize = sizeof($priceListsIdArr);
    for ($i=0; $i< $priceListsIdArrSize; $i++){
        $currPriceListId = $priceListsIdArr[$i];
        $currPriceListHasAPrice=0;
        $sql20="SELECT id,price,fk_vat FROM itemprices WHERE fk_pricelists='$currPriceListId' AND fk_items='$id'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $currPriceListHasAPrice=1;
        }
        $rs20->free();
        if($currPriceListHasAPrice==0){
            $sql22 = "INSERT INTO itemprices(fk_items,fk_pricelists,price,fk_vat) VALUES ('$id','$currPriceListId','0','3')";
            $conn->query($sql22);
        }   
    }
    
    $ItemCashRegDepVatId="3";
    if($CashRegDep>1){
        $sql12 = "SELECT id,fk_vat FROM tameiakideps WHERE id='$CashRegDep'";
        $rs12 = $conn->query($sql12);
        while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
            $newItemVatId =  $row12[1];
            $ItemCashRegDepVatId =  $row12[1];
        }
        $rs12->free();
        $sql14 = "UPDATE itemprices SET fk_vat='$newItemVatId' WHERE fk_items='$id'";
        $conn->query($sql12);
    }
    
    
    
    
    //Tabs-------Prices
    $TabPricesArrSize = sizeof($TabPricesArr);
    for ($p=0; $p< $TabPricesArrSize; $p++){
        $currPrListId = $conn->real_escape_string($TabPricesArr[$p][2]);
        $currVatId = $conn->real_escape_string($TabPricesArr[$p][3]);
        $currPrice = $conn->real_escape_string($TabPricesArr[$p][5]);
        $currPrListECRDepId  = $conn->real_escape_string($TabPricesArr[$p][6]);
        
        
        if($currPrListECRDepId>1){$currVatId = $ItemCashRegDepVatId;}
        
        $sql30 = "UPDATE itemprices SET price='$currPrice', fk_vat='$currVatId', fk_tameiakideps='$currPrListECRDepId' WHERE fk_items='$id' AND fk_pricelists='$currPrListId'";
       
        $conn->query($sql30);
    }
    
    
    
    
    
    //Tabs-------Printers
    $SIMPLIFIED_KPRINTERS = "0";
    $sql37 = "SELECT id,`value` FROM generalparams WHERE `param`='SIMPLIFIED_KPRINTERS';";
    $rs37 = $conn->query($sql37);
    while ($row37 = $rs37->fetch_array(MYSQLI_NUM)) {
        $SIMPLIFIED_KPRINTERS = $row37[1];
    }
    $rs37->free();
    
    
    if($SIMPLIFIED_KPRINTERS=="1"){
        $postsArr = array();
        $sql35 = "SELECT id,`name` FROM posts WHERE isactive=1";
        $rs35 = $conn->query($sql35);
        while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
            array_push($postsArr, $row35);
        }
        $rs35->free();
        
        
        $postsArrSize = sizeof($postsArr);
        $TabPrintersArrSize = sizeof($TabPrintersArr);
        
        for ($p=0; $p< $TabPrintersArrSize; $p++){
            $currConId = $conn->real_escape_string($TabPrintersArr[$p][0]);
            $currPrinterId = $conn->real_escape_string($TabPrintersArr[$p][1]);
            $currPrinterON = $conn->real_escape_string($TabPrintersArr[$p][2]);
            
            if($currPrinterON=="0"){
                $sql36 = "DELETE FROM con_kitchenprinters WHERE fk_items='$id' AND fk_printers='$currPrinterId'";

 
                
                $conn->query($sql36);
            }//end if $currPrinterON=="0"
            
            
            if($currPrinterON=="1"){
                for  ($pst=0; $pst< $postsArrSize; $pst++){
                    $currPostId = $postsArr[$pst][0];
                    $sql36 = "INSERT INTO con_kitchenprinters(fk_items,fk_posts,fk_printers) VALUES ('$id','$currPostId','$currPrinterId')";
                    

                    
                    $conn->query($sql36);
             }//end for pst
                
            }//end if $currPrinterON=="1"

        }//end for p
    
    }//end $SIMPLIFIED_KPRINTERS
    
   
    
    
    //Tabs-------RemarkPrices     $TabRemarkPricesArr
    $TabRemarkPricesArrSize = sizeof($TabRemarkPricesArr);
    for ($r=0; $r< $TabRemarkPricesArrSize; $r++){
        $currConId = $conn->real_escape_string($TabRemarkPricesArr[$r][0]);
        $currRemPriceMult = $conn->real_escape_string($TabRemarkPricesArr[$r][4]);
        $currRemPrice = $conn->real_escape_string($TabRemarkPricesArr[$r][5]);
        
        $sql39 = "UPDATE remarkprices SET pricemult='$currRemPriceMult',price='$currRemPrice' WHERE id='$currConId'";
        
              
        $conn->query($sql39);
    }
    
    
    
    
    //Tabs-------Remarks   $TabRemarksArr
    $TabRemarksArrSize = sizeof($TabRemarksArr);
    
    for ($r=0; $r< $TabRemarksArrSize; $r++){
        $currConId = $conn->real_escape_string($TabRemarksArr[$r][0]);
        $currRemarkId = $conn->real_escape_string($TabRemarksArr[$r][1]);
        $currRemCatId = $conn->real_escape_string($TabRemarksArr[$r][2]);
        if ($currRemCatId==""){$currRemCatId="%";}
        $currRemarkON = $conn->real_escape_string($TabRemarksArr[$r][3]);
        if($currRemarkON=="1"){            
            $sql38 = "INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$id','$currRemarkId')";
            $conn->query($sql38);  
            $sql38a = "INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$id','2')";
            $conn->query($sql38a); 
        }else{
            $OkToDelete = "0";
            
            $sql37 = "SELECT id,`name` FROM remarks WHERE id='$currRemarkId' ";
            if($currRemCatId!="%"){ $sql37.= "AND fk_remcats='$currRemCatId'"; }

            
            $rs37 = $conn->query($sql37);
            while ($row37 = $rs37->fetch_array(MYSQLI_NUM)) {
                $OkToDelete = "1";
            }   
            $rs37->free();
            if($currRemCatId=="%"){$OkToDelete = "1";}
            if($OkToDelete == "1"){
                $sql38 = "DELETE FROM con_items_remarks WHERE fk_items='$id' AND fk_remarks='$currRemarkId' AND fk_remarks>2";
                $conn->query($sql38);  
            }//end  if($OkToDelete == "1"){
        }//end else
    }//end for r
    
 
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}











if ($ok == 1 && $param == "204_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $itname = $conn->real_escape_string($inParamsArr[1]);
    $itname2= $conn->real_escape_string($inParamsArr[2]);
    $catid = $conn->real_escape_string($inParamsArr[3]);
    $srvpr = $conn->real_escape_string($inParamsArr[4]);
    $reppr = $conn->real_escape_string($inParamsArr[5]);
    $erpcode = $conn->real_escape_string($inParamsArr[6]);
    $itemnotes = $conn->real_escape_string($inParamsArr[7]);
    $color = $conn->real_escape_string($inParamsArr[8]);
    $tocloud = $conn->real_escape_string($inParamsArr[9]);
    if($itname2==""){$itname2=$itname;}
    if($itname2==""){$itname2=$itname;}
    $mydatacat = $conn->real_escape_string($inParamsArr[10]);
    $mmId = $conn->real_escape_string($inParamsArr[11]);
    $CashRegDep = $conn->real_escape_string($inParamsArr[12]);
    
    $sql10 = "UPDATE `items` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "204_40"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $itname = $conn->real_escape_string($inParamsArr[1]);
    $itname2= $conn->real_escape_string($inParamsArr[2]);
    $catid = $conn->real_escape_string($inParamsArr[3]);
    $srvpr = $conn->real_escape_string($inParamsArr[4]);
    $reppr = $conn->real_escape_string($inParamsArr[5]);
    $erpcode = $conn->real_escape_string($inParamsArr[6]);
    $itemnotes = $conn->real_escape_string($inParamsArr[7]);
    $color = $conn->real_escape_string($inParamsArr[8]);
    $tocloud = $conn->real_escape_string($inParamsArr[9]);
    if($itname2==""){$itname2=$itname;}
    if($itname2==""){$itname2=$itname;}
    
    $mydatacat = $conn->real_escape_string($inParamsArr[10]);
    $mmId = $conn->real_escape_string($inParamsArr[11]);
    $CashRegDep = $conn->real_escape_string($inParamsArr[12]);
    
    $OriginalId= $conn->real_escape_string($inParamsArr[13]);
    
    
    $EcrDepNo = "0";
    $sql05 = "SELECT id,depno FROM tameiakideps WHERE id='$CashRegDep'";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $EcrDepNo = $row05[1];
    }
    $rs05->free();
    
    
    
    
    
    

    $sql10 = "INSERT INTO `items` (`name`,name2,fk_itemcats,fk_serveorder,reppr,erpcode,longname,btncolor,tocloud,fk_mydataitemcats,fk_mm, cashdep,fk_tameiakideps) VALUES
               ('$itname','$itname2','$catid','$srvpr','$reppr','$erpcode','$itemnotes','$color','$tocloud','$mydatacat','$mmId','$EcrDepNo','$CashRegDep')";
    
    //if($DebugONjc=="1" && $debugParamJc==$param){error_log("JCOMMANDER $param  sql10: $sql10",0);    }
    $conn->query($sql10);
    $newItemId = $conn->insert_id;

    $priceListsIdArr = array();
    $sql15="SELECT id,`name` FROM pricelists;";
    $rs15 = $conn->query($sql15);
    while ($row15 = $rs15->fetch_array(MYSQLI_NUM)) {
        array_push($priceListsIdArr, $row15[0]);
    }
    $rs15->free();
    
    
    $priceListsIdArrSize = sizeof($priceListsIdArr);
    for ($i=0; $i< $priceListsIdArrSize; $i++){
        $currPriceListId = $priceListsIdArr[$i];
        
        $originalPrice="0";
        $originalVat="4";
        $sql19 = "SELECT id,IFNULL(price,'0'),fk_vat from itemprices WHERE fk_items='$OriginalId' AND fk_pricelists='$currPriceListId' ";
        $rs19 = $conn->query($sql19);
        while ($row19 = $rs19->fetch_array(MYSQLI_NUM)) {
            $originalPrice = $row19[1];
            $originalVat = $row19[2];
        }

        $rs19->free();   
        $sql20 = "INSERT INTO itemprices(fk_items,fk_pricelists,price,fk_vat) VALUES ('$newItemId','$currPriceListId','$originalPrice','$originalVat')";
        $conn->query($sql20); 
    }
    
    //$sql20 = "INSERT INTO itemprices(fk_items,fk_pricelists,price) VALUES ('$newItemId','1','0')";
    //$conn->query($sql20);
    
    $sql30 = "INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$newItemId','2')";
    $conn->query($sql30);
    
    $currRemsArr = array();
    $sql32 = "SELECT id,fk_remarks FROM con_items_remarks WHERE fk_items='$OriginalId';";
    $rs32 = $conn->query($sql32);
    while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
        array_push($currRemsArr, $row32[1]);
    }
    $rs32->free();
    
    $currRemsArrSize = sizeof($currRemsArr);
    for ($r=0; $r< $currRemsArrSize; $r++){
        $currRemId = $currRemsArr[$r];
        $sql34 = "INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$newItemId','$currRemId') ";
        $conn->query($sql34); 
    }
    
    
    
    
    $currPrintersArr = array();
    $sql42 = "SELECT fk_posts,fk_printers FROM con_kitchenprinters WHERE fk_items='$OriginalId';";
    $rs42 = $conn->query($sql42);
    while ($row42 = $rs42->fetch_array(MYSQLI_NUM)) {
        array_push($currPrintersArr, $row42);
    }
    $rs42->free();
    
    $currPrintersArrSize = sizeof($currPrintersArr);
    for ($p=0; $p< $currPrintersArrSize; $p++){
        $currpostId = $currPrintersArr[$r][0];
        $currPrinterId = $currPrintersArr[$r][1];
        $sql44 = "INSERT INTO con_kitchenprinters (fk_items,fk_posts,fk_printers) VALUES ('$newItemId','$currpostId','$currPrinterId') ";
        $conn->query($sql44);  
    }
    
    //TABS NEW STUFF -------------------------------------------------------------------------
    $id = $newItemId;
    
    
    
    
    //Tabs-------Printers
    $SIMPLIFIED_KPRINTERS = "0";
    $sql37 = "SELECT id,`value` FROM generalparams WHERE `param`='SIMPLIFIED_KPRINTERS';";
    $rs37 = $conn->query($sql37);
    while ($row37 = $rs37->fetch_array(MYSQLI_NUM)) {
        $SIMPLIFIED_KPRINTERS = $row37[1];
    }
    $rs37->free();
    
    
    if($SIMPLIFIED_KPRINTERS=="1"){
        $postsArr = array();
        $sql35 = "SELECT id,`name` FROM posts WHERE isactive=1";
        $rs35 = $conn->query($sql35);
        while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
            array_push($postsArr, $row35);
        }
        $rs35->free();
        
        
        $postsArrSize = sizeof($postsArr);
        $TabPrintersArrSize = sizeof($TabPrintersArr);
        
        for ($p=0; $p< $TabPrintersArrSize; $p++){
            $currConId = $conn->real_escape_string($TabPrintersArr[$p][0]);
            $currPrinterId = $conn->real_escape_string($TabPrintersArr[$p][1]);
            $currPrinterON = $conn->real_escape_string($TabPrintersArr[$p][2]);
            
            if($currPrinterON=="0"){
                $sql36 = "DELETE FROM con_kitchenprinters WHERE fk_items='$id' AND fk_printers='$currPrinterId'";
                
                
                
                $conn->query($sql36);
            }//end if $currPrinterON=="0"
            
            
            if($currPrinterON=="1"){
                for  ($pst=0; $pst< $postsArrSize; $pst++){
                    $currPostId = $postsArr[$pst][0];
                    $sql36 = "INSERT INTO con_kitchenprinters(fk_items,fk_posts,fk_printers) VALUES ('$id','$currPostId','$currPrinterId')";
                    
                    
                    
                    $conn->query($sql36);
                }//end for pst
                
            }//end if $currPrinterON=="1"
            
        }//end for p
        
    }//end $SIMPLIFIED_KPRINTERS
    
    
    
    
    //Tabs-------RemarkPrices     $TabRemarkPricesArr
    $TabRemarkPricesArrSize = sizeof($TabRemarkPricesArr);
    for ($r=0; $r< $TabRemarkPricesArrSize; $r++){
        $currConId = $conn->real_escape_string($TabRemarkPricesArr[$r][0]);
        $currRemPriceMult = $conn->real_escape_string($TabRemarkPricesArr[$r][4]);
        $currRemPrice = $conn->real_escape_string($TabRemarkPricesArr[$r][5]);
        
        $sql39 = "UPDATE remarkprices SET pricemult='$currRemPriceMult',price='$currRemPrice' WHERE id='$currConId'";
        
        $DebugTxt = "JCOMMANDER   param:$param   r:$r  sql39:$sql39       ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
        
        $conn->query($sql39);
    }
    
    
    
    
    //Tabs-------Remarks   $TabRemarksArr
    $TabRemarksArrSize = sizeof($TabRemarksArr);
    
    for ($r=0; $r< $TabRemarksArrSize; $r++){
        $currConId = $conn->real_escape_string($TabRemarksArr[$r][0]);
        $currRemarkId = $conn->real_escape_string($TabRemarksArr[$r][1]);
        $currRemCatId = $conn->real_escape_string($TabRemarksArr[$r][2]);
        if ($currRemCatId==""){$currRemCatId="%";}
        $currRemarkON = $conn->real_escape_string($TabRemarksArr[$r][3]);
        if($currRemarkON=="1"){
            $sql38 = "INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$id','$currRemarkId')";
            $conn->query($sql38);
            $sql38a = "INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$id','2')";
            $conn->query($sql38a);
        }else{
            $OkToDelete = "0";
            
            $sql37 = "SELECT id,`name` FROM remarks WHERE id='$currRemarkId' ";
            if($currRemCatId!="%"){ $sql37.= "AND fk_remcats='$currRemCatId'"; }
            
            
            $rs37 = $conn->query($sql37);
            while ($row37 = $rs37->fetch_array(MYSQLI_NUM)) {
                $OkToDelete = "1";
            }
            $rs37->free();
            if($currRemCatId=="%"){$OkToDelete = "1";}
            if($OkToDelete == "1"){
                $sql38 = "DELETE FROM con_items_remarks WHERE fk_items='$id' AND fk_remarks='$currRemarkId' AND fk_remarks>2";
                $conn->query($sql38);
            }//end  if($OkToDelete == "1"){
        }//end else
    }//end for r
    
    
    
    
    
    
    
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    //$resultArr[1] = $param;
    echo json_encode($resultArr);
}








if ($ok == 1 && $param == "204_50"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $sql10 = "UPDATE `items` SET isforsale='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "204_60"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $sql10 = "UPDATE `items` SET isforsale='1' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}





































if ($ok == 1 && $param == "210_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];
    
    
    $sql10 = "INSERT INTO `remarkcats` (`name`,reppr) VALUES ('$sname','$reppr')";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "210_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];
    
    
    $sql10 = "UPDATE `remarkcats` SET `name`='$sname',reppr='$reppr',isactive='1' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "210_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];
    
    $sql10 = "UPDATE `remarkcats` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}














if ($ok == 1 && $param == "212_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
  
    $id= $conn->real_escape_string($inParamsArr[0]);
    $rname = $conn->real_escape_string($inParamsArr[1]);
    $name2 = $conn->real_escape_string($inParamsArr[2]);
    $reppr = $conn->real_escape_string($inParamsArr[3]);
    $erpcode = $conn->real_escape_string($inParamsArr[4]);
    $remcatId = $conn->real_escape_string($inParamsArr[5]);
    if($name2==""){$name2 = $rname;}
    $myDataId = $conn->real_escape_string($inParamsArr[6]);
    $myPriceMult = $conn->real_escape_string($inParamsArr[7]);
    
    $sql10 = "INSERT INTO `remarks` (`name`,name2, reppr, erpcode, fk_remarkcats,fk_mydataitemcats,pricemult)  
            VALUES ('$rname','$name2','$reppr','$erpcode','$remcatId','$myDataId','$myPriceMult')";
    /*
    $DebugStr="JCOMMANDER $param  sql10: $sql10";
    $DebugTxt = $conn->real_escape_string($DebugStr);
    $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    */
    
    $conn->query($sql10);
    $newRemarkId = $conn->insert_id;
    
    
    
    $priceListsIdArr = array();
    $sql15="SELECT id,`name` FROM pricelists;";
    $rs15 = $conn->query($sql15);
    while ($row15 = $rs15->fetch_array(MYSQLI_NUM)) {
        array_push($priceListsIdArr, $row15[0]);
    }
    $rs15->free();
    
    $priceListsIdArrSize = sizeof($priceListsIdArr);
    for ($i=0; $i< $priceListsIdArrSize; $i++){
        $currPriceListId = $priceListsIdArr[$i];
        $sql20 = "INSERT INTO remarkprices (fk_remarks,fk_pricelists,price) VALUES ('$newRemarkId','$currPriceListId','0')";
        /*
        $DebugStr="JCOMMANDER $param  sql20: $sql20";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        */
        
        
        $conn->query($sql20);
        
    }
     
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "212_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $rname = $conn->real_escape_string($inParamsArr[1]);
    $name2 = $conn->real_escape_string($inParamsArr[2]);
    $reppr = $conn->real_escape_string($inParamsArr[3]);
    $erpcode = $conn->real_escape_string($inParamsArr[4]);
    $remcatId = $conn->real_escape_string($inParamsArr[5]);
    if($name2==""){$name2 = $rname;}
    $myDataId = $conn->real_escape_string($inParamsArr[6]);
    $myPriceMult = $conn->real_escape_string($inParamsArr[7]);
    
    
    $sql10 = "UPDATE `remarks` SET `name`='$rname',name2='$name2', reppr='$reppr', erpcode='$erpcode', fk_remarkcats='$remcatId',
                   fk_mydataitemcats='$myDataId', pricemult='$myPriceMult' , isactive='1' WHERE id='$id'";
    $conn->query($sql10);
    
    
    
    
    $priceListsIdArr = array();
    $sql15="SELECT id,`name` FROM pricelists;";
    $rs15 = $conn->query($sql15);
    while ($row15 = $rs15->fetch_array(MYSQLI_NUM)) {
        array_push($priceListsIdArr, $row15[0]);
    }
    $rs15->free();
    
    $priceListsIdArrSize = sizeof($priceListsIdArr);
    for ($i=0; $i< $priceListsIdArrSize; $i++){
        $currPriceListId = $priceListsIdArr[$i];
        $currPriceListHasAPrice=0;
        $sql20="SELECT id,price FROM remarkprices WHERE fk_pricelists='$currPriceListId' AND fk_remarks='$id'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $currPriceListHasAPrice=1;
        }
        $rs20->free();
        
        if($currPriceListHasAPrice==0){
            $sql22 = "INSERT INTO remarkprices (fk_remarks,fk_pricelists,price) VALUES ('$id','$currPriceListId','0')";
            $conn->query($sql22);
        }
        
        
    }
    
    
    
    
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "212_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $rname = $conn->real_escape_string($inParamsArr[1]);
    $name2 = $conn->real_escape_string($inParamsArr[2]);
    $reppr = $conn->real_escape_string($inParamsArr[3]);
    $erpcode = $conn->real_escape_string($inParamsArr[4]);
    $remcatId = $conn->real_escape_string($inParamsArr[5]);
    if($name2==""){$name2 = $rname;}
    $myDataId = $conn->real_escape_string($inParamsArr[6]);
    $myPriceMult = $conn->real_escape_string($inParamsArr[7]);
    
    
    $sql10 = "UPDATE `remarks` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}














if ($ok == 1 && $param == "214_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    /*
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    */
    $id= $inParamsArr[0];
    $groupFLT = $conn->real_escape_string($inParamsArr[1]);
    $catFLT = $conn->real_escape_string($inParamsArr[2]);
    $itemFLT =$conn->real_escape_string($inParamsArr[3]);
    if($groupFLT==""){$groupFLT = "%";}
    if($catFLT==""){$catFLT = "%";}
    if($itemFLT==""){$itemFLT = "%";}
    /*
    $ArrSize = sizeof($inParamsArr[4]);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[4][$i]= $conn->real_escape_string($inParamsArr[4][$i]);
    }
    */
    $SelRemIdsArr = array();
    $SelRemIdsArr = $inParamsArr[4];
    
    $SelItemsIdsArr = array();
   // $sql10 = "SELECT id,`name` FROM view_items WHERE gId LIKE '$groupFLT' AND catId LIKE '$catFLT' AND id LIKE '$itemFLT' AND id>1";
    
    $sql10 = "SELECT t1.id,t1.`name` 
                FROM items t1 LEFT JOIN itemcats t2 ON t1.fk_itemcats=t2.id LEFT JOIN itemgroups t3 ON t2.fk_itemgroups=t3.id  
              WHERE t1.id>1 ";
    
    if($groupFLT!="%"){$sql10.=" AND t3.id LIKE '$groupFLT' ";}
    if($catFLT!="%"){$sql10.=" AND t2.id LIKE '$catFLT' ";}
    if($itemFLT!="%"){$sql10.=" AND t1.id = '$itemFLT' ";}
    
    
                // WHERE t3 LIKE '$groupFLT' AND catId LIKE '$catFLT' AND id LIKE '$itemFLT' AND id>1";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($SelItemsIdsArr, $row10[0]);
    }
    $rs10->free();
    
    
    $ArrSizeRem = sizeof($SelRemIdsArr);
    $ArrSizeItems = sizeof($SelItemsIdsArr);
    for ($r=0; $r< $ArrSizeRem; $r++){
       // $currRemId = $SelRemIdsArr[$r];
        $currRemId = $conn->real_escape_string($SelRemIdsArr[$r]);
        for ($t=0; $t< $ArrSizeItems; $t++){
            $currItemId = $SelItemsIdsArr[$t];
            $sql20 = "INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$currItemId','$currRemId')";
            $conn->query($sql20);
        }//end for t
    }//end for r
   
    /*
    if($DebugONjc=="1" && $debugParamJc==$param){
        $DebugTxt =  $conn->real_escape_string("jresponder 214_10  sql10".$sql10);
        error_log($DebugTxt,0);
        $DebugTxt =  $conn->real_escape_string("jresponder 214_10  sql20".$sql20);
        error_log($DebugTxt,0);
        $DebugTxt =  $conn->real_escape_string("jresponder 214_10  ArrSizeRem:$ArrSizeRem"  );
        error_log($DebugTxt,0);
        
    }
    */
    
    $conn->close();
    
 
    
    
    // echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $ArrSizeRem;
    $resultArr[4] = $ArrSizeItems;
    $resultArr[5] = $sql20;
    echo json_encode($resultArr);
}









if ($ok == 1 && $param == "214_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    /*
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    */
    $id= $inParamsArr[0];
    $groupFLT = $conn->real_escape_string($inParamsArr[1]);
    $catFLT = $conn->real_escape_string($inParamsArr[2]);
    $itemFLT =$conn->real_escape_string($inParamsArr[3]);
    if($groupFLT==""){$groupFLT = "%";}
    if($catFLT==""){$catFLT = "%";}
    if($itemFLT==""){$itemFLT = "%";}
    
    
    /*
    $ArrSize = sizeof($inParamsArr[4]);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[4][$i]= $conn->real_escape_string($inParamsArr[4][$i]);
    }
    */
    
    
    $SelRemIdsArr = array();
    $SelRemIdsArr = $inParamsArr[4];
    
    $SelItemsIdsArr = array();
    // $sql10 = "SELECT id,`name` FROM view_items WHERE gId LIKE '$groupFLT' AND catId LIKE '$catFLT' AND id LIKE '$itemFLT' AND id>1";
    $sql10 = "SELECT t1.id,t1.`name` FROM items t1 LEFT JOIN itemcats t2 ON t1.fk_itemcats=t2.id LEFT JOIN itemgroups t3 ON t2.fk_itemgroups=t3.id  WHERE t1.id>1 ";
    if($groupFLT!="%"){   $sql10 .= " AND t3.id=$groupFLT "; }
    if($catFLT!="%"){   $sql10 .= " AND t2.id=$catFLT "; }
    if($itemFLT!="%"){   $sql10 .= " AND t1.id=$itemFLT "; }
   // error_log("sql10: $sql10",1);
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($SelItemsIdsArr, $row10[0]);
    }
    $rs10->free();
    
    $ArrSizeRem = sizeof($SelRemIdsArr);
    
    $ArrSizeItems = sizeof($SelItemsIdsArr);
    for ($r=0; $r< $ArrSizeRem; $r++){
        //$currRemId = $SelRemIdsArr[$r];
        $currRemId = $conn->real_escape_string($SelRemIdsArr[$r]);
        for ($t=0; $t< $ArrSizeItems; $t++){
            $currItemId = $SelItemsIdsArr[$t];
            $sql20 = "DELETE FROM con_items_remarks WHERE fk_items='$currItemId' AND fk_remarks='$currRemId'";
           // error_log($sql20,1);
            $conn->query($sql20);
        }//end for t
    }//end for r
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}




/*
if ($ok == 1 && $param == "214_40"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRemId = $inParamsArr[$i][2];
        $currItemId = $inParamsArr[$i][1];
        $sql20 = "DELETE FROM con_items_remarks WHERE fk_items='$currItemId' AND fk_remarks='$currRemId'";
        $conn->query($sql20);
    }

    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}

*/

/*
if ($ok == 1 && $param == "214_50"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $remarkdsArr=array();
    $catIdsArr=array();
    
    
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRemId = $inParamsArr[$i][2];
        $currCatId = $inParamsArr[$i][3];
        array_push($remarkdsArr, $currRemId);
        array_push($catIdsArr, $currCatId);
 
    }
    $remarkdsArr = array_unique($remarkdsArr);
    $catIdsArr = array_unique($catIdsArr);
    
    $catIdsSTR = "(".implode(',', $catIdsArr).")";
    $remarkIdsSTR = "(".implode(',', $remarkdsArr).")";
    
    $sql10 = "DELETE FROM con_items_remarks WHERE fk_remarks IN $remarkIdsSTR AND fk_items IN (SELECT id FROM view_items WHERE  catId IN $catIdsSTR )";
    $conn->query($sql10);
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}

*/





if ($ok == 1 && $param == "214_60"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $conid= $conn->real_escape_string($inParamsArr[1]);
    $sql10 = "DELETE FROM con_items_remarks WHERE id=$conid";
    $conn->query($sql10);
    
  

    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "214_65"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $remarkId = $conn->real_escape_string($inParamsArr[1]);
    $itemcatId = $conn->real_escape_string($inParamsArr[2]);
    
    $sql10 = "DELETE FROM con_items_remarks WHERE fk_remarks>1 AND fk_remarks=$remarkId AND fk_items IN (
        SELECT id FROM items WHERE id>1 AND fk_itemcats=$itemcatId
    )";
    $conn->query($sql10);
    
  
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}






















/*
 * 	myPostArr[1] = validatefix( $('#ITEMPRICELISTS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#ITEMPRICELISTS_PUP_erpCode').val() );
	myPostArr[3] = '0'
		if($('#ITEMPRICELISTS_PUP_ToMobiles').prop("checked")){myPostArr[3] = '1';}
	
	
 */






if ($ok == 1 && $param == "220_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
   
    $id= $conn->real_escape_string($inParamsArr[0]);
    $sname = $conn->real_escape_string($inParamsArr[1]);
    $erpCode = $conn->real_escape_string($inParamsArr[2]);
    $ToMobs = $conn->real_escape_string($inParamsArr[3]);
    
        
    $sql10 = "INSERT INTO `pricelists` (`name`,erpcode,tomobiles) VALUES ('$sname','$erpCode','$ToMobs')";
    $conn->query($sql10);
    $newPriceListId = $conn->insert_id;
    
    $itemsIdArr = array();
    $sql15="SELECT id,`name` FROM items;";
    $rs15 = $conn->query($sql15);
    while ($row15 = $rs15->fetch_array(MYSQLI_NUM)) {
        array_push($itemsIdArr, $row15[0]);
    }
    $rs15->free();
    
    
    $itemsIdArrSize = sizeof($itemsIdArr);
    for ($i=0; $i< $itemsIdArrSize; $i++){
        $currItemId = $itemsIdArr[$i];
        $sql20 = "INSERT INTO itemprices(fk_items,fk_pricelists,price) VALUES ('$currItemId','$newPriceListId','0')";
        $conn->query($sql20);
    }
    
   
    
    $remarksIdArr = array();
    $sql25="SELECT id,`name` FROM remarks;";
    $rs25 = $conn->query($sql25);
    while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
        array_push($remarksIdArr, $row25[0]);
    }
    $rs25->free();
    
    
    $remarksIdArrSize = sizeof($remarksIdArr);
    for ($i=0; $i< $remarksIdArrSize; $i++){
        $currRemarkId = $remarksIdArr[$i];
        $sql30 = "INSERT INTO remarkprices(fk_remarks,fk_pricelists,price) VALUES ('$currRemarkId','$newPriceListId','0')";
        $conn->query($sql30);
    }
    
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "220_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $sname = $conn->real_escape_string($inParamsArr[1]);
    $erpCode = $conn->real_escape_string($inParamsArr[2]);
    $ToMobs = $conn->real_escape_string($inParamsArr[3]);
    
    $sql10 = "UPDATE `pricelists` SET `name`='$sname',erpcode='$erpCode',tomobiles='$ToMobs' ,isactive='1' WHERE id='$id'";
    $conn->query($sql10);
    
    
    $itemsIdArr = array();
    $sql15="SELECT id,`name` FROM items;";
    $rs15 = $conn->query($sql15);
    while ($row15 = $rs15->fetch_array(MYSQLI_NUM)) {
        array_push($itemsIdArr, $row15[0]);
    }
    $rs15->free();
    
    
    $itemsIdArrSize = sizeof($itemsIdArr);
    for ($i=0; $i< $itemsIdArrSize; $i++){
        $currItemId = $itemsIdArr[$i];
        $currItemHasAPrice=0;
        $sql22="SELECT id,price FROM itemprices WHERE fk_items='$currItemId' AND fk_pricelists='$id'";
        $rs22 = $conn->query($sql22);
        while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
            $currItemHasAPrice=1;
        }
        $rs22->free();
        if($currItemHasAPrice==0){
            $sql20 = "INSERT INTO itemprices(fk_items,fk_pricelists,price) VALUES ('$currItemId','$id','0')";
            $conn->query($sql20);
        }
    }
    
    
    
    
    $remarksIdArr = array();
    $sql25="SELECT id,`name` FROM remarks;";
    $rs25 = $conn->query($sql25);
    while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
        array_push($remarksIdArr, $row25[0]);
    }
    $rs25->free();
    
    
    $remarksIdArrSize = sizeof($remarksIdArr);
    for ($i=0; $i< $remarksIdArrSize; $i++){
        $currRemarkId = $remarksIdArr[$i];
        $currRemarkHasAPrice=0;
        $sql32="SELECT id,price FROM remarkprices WHERE fk_remarks='$currRemarkId' AND fk_pricelists='$id'";
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $currItemHasAPrice=1;
        }
        $rs32->free();
        if($currItemHasAPrice==0){
            $sql30 = "INSERT INTO remarkprices(fk_remarks,fk_pricelists,price) VALUES ('$currRemarkId','$id','0')";
            $conn->query($sql30);
        }
    }
    
 
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "220_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
       
    $id =  $conn->real_escape_string($inParamsArr[0]);
      
    $sql10 = "UPDATE `pricelists` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}











if ($ok == 1 && $param == "220_50"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    
   
   
        $prListsArr= array();
        $sql10 = "SELECT id,`name` FROM pricelists order by id";
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
            array_push($prListsArr, $row10);
        }
        $rs10->free();
    
        
        $ItemsArr= array();
        $sql20 = "SELECT id,`name`,'0','3' FROM items order by id";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            array_push($ItemsArr, $row20);
        }
        $rs20->free();
        
        
        $RemarksArr= array();
        $sql30 = "SELECT id,`name` FROM remarks order by id";
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            array_push($RemarksArr, $row30);
        }
        $rs30->free();
        
        
        
        $prListsArrSize = sizeof($prListsArr);
        $ItemsArrSize = sizeof($ItemsArr);
        $RemarksArrSize = sizeof($RemarksArr);
        
        
        
        for ($i=0; $i< $ItemsArrSize; $i++){
            $itemsId = $ItemsArr[$i][0];
            //$sql32 = "SELECT id,IFNULL(price,'0'),IFNULL(fk_vat,'3') FROM itemprices WHERE fk_items='$itemsId' AND fk_pricelists='1' AND id>1";
            $sql32 = "SELECT id,price,fk_vat FROM itemprices WHERE fk_items='$itemsId' AND fk_pricelists='1' AND id>0";
            $rs32 = $conn->query($sql32);
            while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
                if($row32[1]>=0){$ItemsArr[$i][2]= $row32[1];}
                if($row32[2]>=0){$ItemsArr[$i][3]= $row32[2];}
            }
            $rs32->free();
        }
        
        
        
        
        for ($pr=0; $pr< $prListsArrSize; $pr++){
            $prListId = $prListsArr[$pr][0];
            
            for ($i=0; $i< $ItemsArrSize; $i++){
                $itemsId = $ItemsArr[$i][0];
                $itemsPrice = $ItemsArr[$i][2];
                $itemsVatId = $ItemsArr[$i][3];
                
                $priceExists=0;
                $sql40 = "SELECT id,price FROM itemprices WHERE fk_pricelists='$prListId' AND fk_items='$itemsId' AND price IS NOT NULL;";
                $rs40 = $conn->query($sql40);
                while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
                    $priceExists=1;
                }
                $rs40->free();
                
                
                if($priceExists==0){
                    $sql42 = "UPDATE itemprices SET price='0',fk_vat='$itemsVatId' WHERE  fk_pricelists='$prListId' AND fk_items='$itemsId' ";
                    $conn->query($sql42);
                    
                    $sql44 = "INSERT INTO itemprices (fk_pricelists,fk_items,price,fk_vat) VALUES ('$prListId','$itemsId','0','$itemsVatId')";
                    $conn->query($sql44);
                }//end if price exists
                
                
            }//end for i
            
            
            
            
            
            for ($r=0; $r< $RemarksArrSize; $r++){
                
                $RemId = $RemarksArr[$r][0];
                
                $priceExists=0;
                $sql50 = "SELECT id,price FROM remarkprices WHERE fk_pricelists='$prListId' AND fk_remarks='$RemId' AND price IS NOT NULL;";
                $rs50 = $conn->query($sql50);
                while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
                    $priceExists=1;
                }
                $rs50->free();
                
                
                if($priceExists==0){
                    $sql52 = "UPDATE remarkprices SET price='0' WHERE  fk_pricelists='$prListId' AND fk_remarks='$RemId' ";
                    $conn->query($sql52);
                    
                    $sql54 = "INSERT INTO remarkprices (fk_pricelists,fk_remarks,price) VALUES ('$prListId','$RemId','0')";
                    $conn->query($sql54);
                }//end if price exists
                
            }//end for r
            
            
            $dql61 = "DELETE FROM itemprices WHERE fk_items NOT IN (SELECT id from items)";
            $conn->query($dql61);
            
            $dql62 = "DELETE FROM itemprices WHERE fk_pricelists NOT IN (SELECT id from pricelists)";
            $conn->query($dql62);
            
            $dql64 = "DELETE FROM remarkprices WHERE fk_remarks NOT IN (SELECT id from remarks)";
            $conn->query($dql64);
            
            $dql66 = "DELETE FROM remarkprices WHERE fk_pricelists NOT IN (SELECT id from pricelists)";
            $conn->query($dql66);
            
            
            
        }//end for pr

        
        /*
        if($DebugONjc=="1" && $debugParamJc==$param){
            $DebugTxt =  $conn->real_escape_string("jresponder 220_50  sql32".$sql32);
            error_log($DebugTxt,0);
            $DebugTxt =  $conn->real_escape_string("jresponder 220_50  sql40".$sql40);
            error_log($DebugTxt,0);
            $DebugTxt =  $conn->real_escape_string("jresponder 220_50  sql42".$sql42);
            error_log($DebugTxt,0);
            $DebugTxt =  $conn->real_escape_string("jresponder 220_50  sql44".$sql44);
            error_log($DebugTxt,0);
            $DebugTxt =  $conn->real_escape_string("jresponder 220_50  sql50".$sql50);
            error_log($DebugTxt,0);
            $DebugTxt =  $conn->real_escape_string("jresponder 220_50  prListsArrSize:$prListsArrSize  ItemsArrSize:$ItemsArrSize    RemarksArrSize:$RemarksArrSize");
            error_log($DebugTxt,0);
            
        }
        */
     
        
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    //$resultArr[1] = $param;
   // $resultArr[2] = $sql40;
    echo json_encode($resultArr);
}




























if ($ok == 1 && $param == "220_60"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    
    $prListsArr= array();
    $sql10 = "SELECT id,`name` FROM pricelists order by id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($prListsArr, $row10);
    }
    $rs10->free();
    
    
    $ItemsArr= array();
    $sql20 = "SELECT id,`name`,'0','3' FROM items order by id";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($ItemsArr, $row20);
    }
    $rs20->free();
    
    
    $RemarksArr= array();
    $sql30 = "SELECT id,`name`,'0' FROM remarks order by id";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($RemarksArr, $row30);
    }
    $rs30->free();
    
    
    $prListsArrSize = sizeof($prListsArr);
    $ItemsArrSize = sizeof($ItemsArr);
    $RemarksArrSize = sizeof($RemarksArr);
    
    
    for ($i=0; $i< $ItemsArrSize; $i++){
        $itemsId = $ItemsArr[$i][0];
        $sql32 = "SELECT id,IFNULL(price,'0'),IFNULL(fk_vat,'3') FROM itemprices WHERE fk_items='$itemsId' AND fk_pricelists='1'";
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $ItemsArr[$i][2]= $row32[1];
            $ItemsArr[$i][3]= $row32[2];
        }
        $rs32->free();
    }
    
    
    
    for ($r=0; $r< $RemarksArrSize; $r++){   
        $RemId = $RemarksArr[$r][0];
        $sql34 = "SELECT id,IFNULL(price,'0') FROM remarkprices WHERE fk_remarks='$RemId' AND fk_pricelists='1'";
        $rs34 = $conn->query($sql34);
        while ($row34 = $rs34->fetch_array(MYSQLI_NUM)) {
            $RemarksArr[$r][2]= $row34[1];
        }
        $rs34->free();
    }
    
  
    
    for ($pr=1; $pr< $prListsArrSize; $pr++){
        $prListId = $prListsArr[$pr][0];
    
        
        
        
    for ($i=0; $i< $ItemsArrSize; $i++){
            $itemsId = $ItemsArr[$i][0];
            $itemsPrice = $ItemsArr[$i][2];
            $itemsVatId = $ItemsArr[$i][3];
            
            $sql42 = "UPDATE itemprices SET price='$itemsPrice',fk_vat='$itemsVatId' WHERE  fk_pricelists='$prListId' AND fk_items='$itemsId' ";
            $conn->query($sql42);
            
            $sql44 = "INSERT INTO itemprices (fk_pricelists,fk_items,price,fk_vat) VALUES ('$prListId','$itemsId','$itemsPrice','$itemsVatId')";
            $conn->query($sql44);
        }//end for i
        
        
        
        
        
        for ($r=0; $r< $RemarksArrSize; $r++){
            
            $RemId = $RemarksArr[$r][0];
            $RemPrice = $RemarksArr[$r][2];
            
            $sql52 = "UPDATE remarkprices SET price='$RemPrice' WHERE  fk_pricelists='$prListId' AND fk_remarks='$RemId' ";
            $conn->query($sql52);
            
            $sql54 = "INSERT INTO remarkprices (fk_pricelists,fk_remarks,price) VALUES ('$prListId','$RemId','$RemPrice')";
            $conn->query($sql54);
        }//end for r
        
        
        $sql60 = "DELETE FROM itemprices WHERE fk_items NOT IN (SELECT id from items)";
        $conn->query($sql60);
        
        $sql62 = "DELETE FROM itemprices WHERE fk_pricelists NOT IN (SELECT id from pricelists)";
        $conn->query($sql62);
        
        $sql64 = "DELETE FROM remarkprices WHERE fk_remarks NOT IN (SELECT id from remarks)";
        $conn->query($sql64);
        
        $sql66 = "DELETE FROM remarkprices WHERE fk_pricelists NOT IN (SELECT id from pricelists)";
        $conn->query($sql66);
        
        
        
    }//end for pr
    
    
    
    
    /*
    if($DebugONjc=="1" && $debugParamJc==$param){
        $DebugTxt =  $conn->real_escape_string("jresponder 220_60  sql32".$sql32);
        error_log($DebugTxt,0);
        $DebugTxt =  $conn->real_escape_string("jresponder 220_60  sql34".$sql34);
        error_log($DebugTxt,0);
        $DebugTxt =  $conn->real_escape_string("jresponder 220_60  sql42".$sql42);
        error_log($DebugTxt,0);
        $DebugTxt =  $conn->real_escape_string("jresponder 220_60  sql44".$sql44);
        error_log($DebugTxt,0);
        $DebugTxt =  $conn->real_escape_string("jresponder 220_60  sql50".$sql50);
        error_log($DebugTxt,0);
        $DebugTxt =  $conn->real_escape_string("jresponder 220_60  sql52".$sql52);
        error_log($DebugTxt,0);
        $DebugTxt =  $conn->real_escape_string("jresponder 220_60  sql54".$sql54);
        error_log($DebugTxt,0);
        $DebugTxt =  $conn->real_escape_string("jresponder 220_60  prListsArrSize:$prListsArrSize  ItemsArrSize:$ItemsArrSize    RemarksArrSize:$RemarksArrSize");
        error_log($DebugTxt,0);
        
    }
    */
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    //$resultArr[1] = $param;
    // $resultArr[2] = $sql40;
    echo json_encode($resultArr);
}



































































if ($ok == 1 && $param == "222_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currConId = $conn->real_escape_string($inParamsArr[$i][0]);
        $currItemId = $conn->real_escape_string($inParamsArr[$i][1]);
        $currPrListId = $conn->real_escape_string($inParamsArr[$i][2]);
        $currPrice = $conn->real_escape_string($inParamsArr[$i][3]);
        $currVatId = $conn->real_escape_string($inParamsArr[$i][4]);  
        $currTameiakiDepId = $conn->real_escape_string($inParamsArr[$i][5]);  
        $currPrice = preg_replace( '/,/', '.', $currPrice);
        $currPrice = str_replace(",",".",$currPrice);

        
        
       
        
        
        try {
            
            $currNumOfRows=0;
            //Check If there is any problem
            $sql100 = "SELECT id,price FROM itemprices WHERE fk_items='$currItemId' AND fk_pricelists='$currPrListId'";
            $rs100 = $conn->query($sql100);
            while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
                $currConId = $row100[0];
                $currNumOfRows++;
            }
            $rs100->free();
               
            if($currNumOfRows>1){
                $sql120 = "DELETE from itemprices WHERE fk_items='$currItemId' AND fk_pricelists='$currPrListId'";
                $conn->query($sql120);
                $currConId="-1";
            }
            
            
            /*
            //$currTameiakiDepId = "1";
            $sql150 = "SELECT t1.id, t1.`name`, t2.id AS depId, t2.fk_vat AS depVatId 
                        FROM items t1 LEFT JOIN tameiakideps t2 ON t1.fk_tameiakideps=t2.id 
                        WHERE t1.id='$currItemId'";
            $rs150 = $conn->query($sql150);
            while ($row150 = $rs150->fetch_array(MYSQLI_NUM)) {
                $currTameiakiDepId = $row150[2];
                if($currTameiakiDepId>1){ $currVatId = $row150[3];}
            }
            $rs150->free();
            */
            
            
            if($currTameiakiDepId>1){
                $sql150 = "SELECT id,fk_vat FROM tameiakideps WHERE id='$currTameiakiDepId'" ;
                $rs150 = $conn->query($sql150);
                while ($row150 = $rs150->fetch_array(MYSQLI_NUM)) {
                    $currVatId = $row150[1];
                }
                $rs150->free();
            }
            
       
            
            $sql10 = "UPDATE itemprices SET fk_items='$currItemId', fk_pricelists='$currPrListId', fk_vat='$currVatId',price='$currPrice',fk_tameiakideps='$currTameiakiDepId'   WHERE id='$currConId'";
            
            if($currConId=="-1"){
                $sql10="INSERT INTO itemprices (fk_items,fk_pricelists,fk_vat,price,fk_tameiakideps) VALUES ('$currItemId','$currPrListId','$currVatId','$currPrice','$currTameiakiDepId')";
            }
            
                       
            $conn->query($sql10);
            
            
            
            
            
        }
        catch (Exception $e) {
            $errorMsg = $e->getMessage();
            $DebugStr = "jcommander 222_10 sql10:$sql10   PHP PROBLEM: $errorMsg";
            error_log($DebugStr,0);
            //send_debug_syslogFromNonSession($DebugStr,7);
        }
        
        
    }
    
    
    $sql50 ="UPDATE itemprices t1
                SET t1.fk_vat= CASE 
                   WHEN t1.fk_tameiakideps>1 THEN (SELECT fk_vat From tameiakideps WHERE id=t1.fk_tameiakideps)
                   ELSE t1.fk_vat  
                END 
                WHERE t1.fk_pricelists='$currPrListId'";
    $conn->query($sql50);
    
 
      
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}














if ($ok == 1 && $param == "224_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        for ($r=0; $r< 5; $r++){
            $inParamsArr[$i][$r]= $conn->real_escape_string($inParamsArr[$i][$r]);
        }
    }
    
    
    for ($i=0; $i< $ArrSize; $i++){
        $currConId = $inParamsArr[$i][0];
        $currRemId = $inParamsArr[$i][1];
        $currPrListId = $inParamsArr[$i][2];
        $currPrice = $inParamsArr[$i][3];
        //$currPriceMult = $inParamsArr[$i][4];
        
        //if($currPrice>0){$currPriceMult="1";}
        
        
        $sql10 = "UPDATE remarkprices SET fk_remarks='$currRemId', fk_pricelists='$currPrListId', price='$currPrice'  WHERE id='$currConId'";
        if($currConId=="-1"){
            $sql10="INSERT INTO remarkprices (fk_remarks,fk_pricelists,price) VALUES ('$currRemId','$currPrListId','$currPrice')";
        }
        $conn->query($sql10);
        
    }
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $ArrSize;
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "230_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        for ($r=0; $r< 5; $r++){
            $inParamsArr[$i][$r]= $conn->real_escape_string($inParamsArr[$i][$r]);
        }
    }
    
    
    for ($i=0; $i< $ArrSize; $i++){
        $currItemId = $inParamsArr[$i][0];
        $currPortions = $inParamsArr[$i][1];
        
        $sql10 = "UPDATE items SET portions='$currPortions' WHERE id='$currItemId'";
       
        $conn->query($sql10);
        
    }
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $ArrSize;
    echo json_encode($resultArr);
}
















if ($ok == 1 && $param == "300_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    /*
    for ($i=0; $i< 14; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    */
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $cname = $conn->real_escape_string($inParamsArr[1]);
    $ctype = $conn->real_escape_string($inParamsArr[2]);
    $profession = $conn->real_escape_string($inParamsArr[3]);
    $contact = $conn->real_escape_string($inParamsArr[4]);
    $address = $conn->real_escape_string($inParamsArr[5]);
    $area = $conn->real_escape_string($inParamsArr[6]);
    $city = $conn->real_escape_string($inParamsArr[7]);
    $afm = $conn->real_escape_string($inParamsArr[8]);
    $doy = $conn->real_escape_string($inParamsArr[9]);
    $remarks = $conn->real_escape_string($inParamsArr[10]);
    $deliverynotes = $conn->real_escape_string($inParamsArr[11]);
    $floor = $conn->real_escape_string($inParamsArr[12]);
    $ringname = $conn->real_escape_string($inParamsArr[13]);
    /*
    $ArrSize = sizeof($inParamsArr[14]);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[14][$i]= $conn->real_escape_string($inParamsArr[14][$i]);
    }
    */
    $phonesArr = array();
    $phonesArr =  $inParamsArr[20];
    $toMobiles =$conn->real_escape_string($inParamsArr[15]);
    
    $extId =$conn->real_escape_string($inParamsArr[16]);
    $CoutryCode =$conn->real_escape_string($inParamsArr[17]);
    $BranchCode =$conn->real_escape_string($inParamsArr[18]);
    $TaxKod =$conn->real_escape_string($inParamsArr[19]);
    
    
    
    
    if($cname==""){$cname=="ΠΕΛΑΤΗΣ";}
    if($contact==""){$contact==$cname;}
    if($address==""){$address==null;}
    if($area==""){$area==null;}
    if($city==""){$city==null;}
    if($afm==""){$afm==null;}
    if($doy==""){$doy==null;}
    if($deliverynotes==""){$deliverynotes==null;}
    if($floor==""){$floor==null;}
    if($ringname==""){$ringname==null;}
    if($profession=="" && $ctype=="1"){$profession="ΙΔΙΩΤΗΣ";}
    if($profession=="" && $ctype=="2"){$profession="ΕΠΙΧΕΙΡΗΣΗ";}
    if($profession=="" && $ctype=="3"){$profession="ΑΥΤΟΠΑΡΑΔΟΣΗ";}
    
    //$host= gethostname();
    //$ip = gethostbyname($host);
    $serverIP = $_SERVER["SERVER_ADDR"];
    $DebugText = "jcommander 300_10 at  $serverIP | cname:$cname  | extId:$extId ";
    if($extId==""){$extId="0";}
    
    $sql10 = "INSERT INTO `customers` (`name`,remarks,fk_customertypes,person,profession,address,`area`,city,afm,doy,deliveryremarks,floor,ringname,tomobiles,
                extId, countrycode, ypokat, tk) VALUES 
            ('$cname','$remarks','$ctype','$contact','$profession','$address','$area','$city','$afm','$doy','$deliverynotes','$floor','$ringname','$toMobiles',  
                '$extId','$CoutryCode','$BranchCode','$TaxKod')";
    
   // if($DebugONjc=="1" && $debugParamJc==$param){      send_debug_toMySqlDb("JCOMMANDER sql10: $sql10" , $param,  $conn);     }

    $conn->query($sql10);
    $newCustomerId = $conn->insert_id;
    
    
    
    
   
    //$phonesArr
    $newPhoneIds = array();
    $PhonesArrSize = sizeof($phonesArr);
    
    //if($DebugONjc=="1" && $debugParamJc==$param){      send_debug_toMySqlDb("jcommander   param:$param    newCustomerId:$newCustomerId   PhonesArrSize:$PhonesArrSize " , $param,  $conn);     }
    
    
    
    
    for ($t=0; $t< $PhonesArrSize; $t++){
        $currPhoneId = $conn->real_escape_string($phonesArr[$t][0]);
        $currPhoneNum =  $conn->real_escape_string($phonesArr[$t][1]);
        if($currPhoneId=="-1"){
            $sql50 = "INSERT INTO phones (phone,fk_customers) VALUES ('$currPhoneNum','$newCustomerId')";
            $conn->query($sql50);
            $newPhonerecId = $conn->insert_id;
            array_push($newPhoneIds, $newPhonerecId);
        }else{
            $sql50 = "UPDATE phones SET phone='$currPhoneNum' WHERE id='$currPhoneId'";
            $conn->query($sql50);
            array_push($newPhoneIds, $currPhoneId);
        }
    }//end for t
    
   // $newPhoneIdsSTR = json_encode($newPhoneIds);
    $newPhoneIdsSTR = implode (", ", $newPhoneIds);
    $sql60 = "DELETE FROM phones WHERE fk_customers='$newCustomerId' AND id NOT IN ($newPhoneIdsSTR)";
    $conn->query($sql60);
    
    
    //if($DebugONjc=="1" && $debugParamJc==$param){      send_debug_toMySqlDb("JCOMMANDER sql50:$sql50      sql60:$sql60   " , $param,  $conn);     }
    
     
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $newCustomerId;
   //  $resultArr[2] = $sql10;
   // $resultArr[3] = $sql20;
  //  $resultArr[4] = $sql50;
   // $resultArr[5] = $sql60;
    echo json_encode($resultArr);
}









if ($ok == 1 && $param == "300_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
   
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $cname = $conn->real_escape_string($inParamsArr[1]);
    $ctype = $conn->real_escape_string($inParamsArr[2]);
    $profession = $conn->real_escape_string($inParamsArr[3]);
    $contact = $conn->real_escape_string($inParamsArr[4]);
    $address = $conn->real_escape_string($inParamsArr[5]);
    $area = $conn->real_escape_string($inParamsArr[6]);
    $city = $conn->real_escape_string($inParamsArr[7]);
    $afm = $conn->real_escape_string($inParamsArr[8]);
    $doy = $conn->real_escape_string($inParamsArr[9]);
    $remarks = $conn->real_escape_string($inParamsArr[10]);
    $deliverynotes = $conn->real_escape_string($inParamsArr[11]);
    $floor = $conn->real_escape_string($inParamsArr[12]);
    $ringname = $conn->real_escape_string($inParamsArr[13]);
    /*
    $ArrSize = sizeof($inParamsArr[14]);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[14][$i]= $conn->real_escape_string($inParamsArr[14][$i]);
    }
    */
    $phonesArr = array();
    $phonesArr =  $inParamsArr[20];
    $toMobiles = $conn->real_escape_string($inParamsArr[15]);
    $extId =$conn->real_escape_string($inParamsArr[16]);
    $CoutryCode =$conn->real_escape_string($inParamsArr[17]);
    $BranchCode =$conn->real_escape_string($inParamsArr[18]);
    $TaxKod =$conn->real_escape_string($inParamsArr[19]);
    
    
    if($cname==""){$cname=="ΠΕΛΑΤΗΣ";}
    if($contact==""){$contact==$cname;}
    if($address==""){$address==null;}
    if($area==""){$area==null;}
    if($city==""){$city==null;}
    if($afm==""){$afm==null;}
    if($doy==""){$doy==null;}
    if($deliverynotes==""){$deliverynotes==null;}
    if($floor==""){$floor==null;}
    if($ringname==""){$ringname==null;}
    if($profession=="" && $ctype=="1"){$profession="ΙΔΙΩΤΗΣ";}
    if($profession=="" && $ctype=="2"){$profession="ΕΠΙΧΕΙΡΗΣΗ";}
    if($profession=="" && $ctype=="3"){$profession="ΑΥΤΟΠΑΡΑΔΟΣΗ";}
    
    
    $serverIP = $_SERVER["SERVER_ADDR"];
   // $DebugText = "jcommander 300_20 at  $serverIP | cname:$cname  | extId:$extId   | CrossDomainData:$CrossDomainData ";
   // //send_debug_syslogFromNonSession($DebugText,7);
    
  
    $sql10 = "";
    if($CrossDomainData==1){
        
        $sql10 = "UPDATE customers SET  `name`='$cname' ,remarks='$remarks',fk_customertypes='$ctype', isactive='1' ,
            person='$contact',profession='$profession',address='$address',`area`='$area',city='$city',afm='$afm',doy='$doy',
             deliveryremarks='$deliverynotes',floor='$floor',ringname='$ringname' , tomobiles='$toMobiles' , countrycode='$CoutryCode' , ypokat ='$BranchCode' , tk='$TaxKod'    
         WHERE extId='$id' AND id>1;";
        
      
        
        
        $conn->query($sql10);
        $RowsAffected = $conn->affected_rows;
        $DebugText = "jcommander 300_20 at  $serverIP CrossDomainData| RowsAffected:$RowsAffected   | sql10:$sql10  ";
        //send_debug_syslogFromNonSession($DebugText,7);
        
        if($RowsAffected == 0){
          //  $DebugText = "jcommander 300_20 at  $serverIP | cname:$cname  | extId:$extId  EditedCustomerDoesNotExist! ";
          //  //send_debug_syslogFromNonSession($DebugText,7);
            /*
            $sql12 = "INSERT INTO `customers` (`name`,remarks,fk_customertypes,person,profession,address,`area`,city,afm,doy,deliveryremarks,`floor`,ringname,tomobiles,extId) VALUES
            ('$cname','$remarks','$ctype','$contact','$profession','$address','$area','$city','$afm','$doy','$deliverynotes','$floor','$ringname','$toMobiles','$id')";
           */
            $sql12 = "INSERT INTO `customers` (`name`,remarks,fk_customertypes,person,profession,address,`area`,city,afm,doy,deliveryremarks,floor,ringname,tomobiles,
                extId, countrycode, ypokat, tk) VALUES
            ('$cname','$remarks','$ctype','$contact','$profession','$address','$area','$city','$afm','$doy','$deliverynotes','$floor','$ringname','$toMobiles',
                '$extId','$CoutryCode','$BranchCode','$TaxKod')";
            
            
           // $DebugText = "jcommander 300_20 at  $serverIP  CrossDomainData| sql12:$sql12  ";
           // //send_debug_syslogFromNonSession($DebugText,7);
            
            $conn->query($sql12);
            //$newCustomerId = $conn->insert_id;
            
    
        }
        
    }else{
        $sql10 = "UPDATE customers SET  `name`='$cname' ,remarks='$remarks',fk_customertypes='$ctype', isactive='1' ,
            person='$contact',profession='$profession',address='$address',`area`='$area',city='$city',afm='$afm',doy='$doy',
             deliveryremarks='$deliverynotes',floor='$floor',ringname='$ringname' , tomobiles='$toMobiles',
            countrycode='$CoutryCode' , ypokat ='$BranchCode' , tk='$TaxKod' 
         WHERE id='$id' AND id>1";
        $conn->query($sql10);
        
    }
    
    //$DebugText = "jcommander  300_20  sql10:  $sql10";
    //send_debug_syslogFromOuterScripts($DebugText,7,$LogSrv_Host,$LogSrv_Prt);
    
    
    
 
    
    
      
    
    //$phonesArr
    $newPhoneIds = array();
    $PhonesArrSize = sizeof($phonesArr);
    for ($t=0; $t< $PhonesArrSize; $t++){
        $currPhoneId = $conn->real_escape_string($phonesArr[$t][0]);
        $currPhoneNum =  $conn->real_escape_string($phonesArr[$t][1]);
        if($currPhoneId=="-1"){
            $sql50 = "INSERT INTO phones (phone,fk_customers) VALUES ('$currPhoneNum','$id')";
            $conn->query($sql50);
            $newPhonerecId = $conn->insert_id;
            array_push($newPhoneIds, $newPhonerecId);
        }else{
            $sql50 = "UPDATE phones SET phone='$currPhoneNum' WHERE id='$currPhoneId'";
            $conn->query($sql50);
            array_push($newPhoneIds, $currPhoneId);
        }
    }//end for t
    
    //$newPhoneIdsSTR = json_encode($newPhoneIds);
    $newPhoneIdsSTR = implode (", ", $newPhoneIds);
    $sql60 = "DELETE FROM phones WHERE fk_customers='$id' AND id NOT IN ($newPhoneIdsSTR)";
    $conn->query($sql60);
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $id;
    //$resultArr[2] = $sql10;
  //  $resultArr[3] = $sql20;
  //  $resultArr[4] = $sql30;
   // $resultArr[5] = $sql40;
   // $resultArr[6] = $sql50;
   // $resultArr[7] = $sql60;
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "300_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $id=  $conn->real_escape_string($inParamsArr[0]);
    $sql10 = "UPDATE `customers` SET isactive='0' WHERE id='$id' AND id>1";
    if($CrossDomainData==1){
       $sql10 = "UPDATE `customers` SET isactive='0' WHERE extId='$id' AND id>1";
    }
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $id;
    echo json_encode($resultArr);
}






//*************************************


if ($ok == 1 && $param == "320_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $SystemDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $currDttm = $inParamsArr[1];
    $kintypeId = $inParamsArr[2];
    $customerId = $inParamsArr[3];
    $aitiologia = $inParamsArr[4];
    $ammount = $inParamsArr[5];
    $currUserId = $inParamsArr[5];
    
    $myRemarks = "ADD SystemDttm: $SystemDttm  User:$currUserId kintype:$kintypeId  Ammount:$ammount";
   
    $sql10 = "INSERT INTO `cust_kiniseis` (`dttm`,fk_customers,fk_cust_kintypes,aitiologia,ammount,remarks,fk_parastatika,fk_paytypes)
			  VALUES ('$currDttm','$customerId','$kintypeId','$aitiologia','$ammount','$myRemarks','-1','-1')";
    
    
    //$DebugText = "jcommander 320_10 sql10:  $sql10";
    //send_debug_syslogFromOuterScripts($DebugText,7,$LogSrv_Host,$LogSrv_Prt);
    
    
    $conn->query($sql10);
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}














if ($ok == 1 && $param == "320_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $SystemDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $currDttm = $inParamsArr[1];
    $kintypeId = $inParamsArr[2];
    $customerId = $inParamsArr[3];
    $aitiologia = $inParamsArr[4];
    $ammount = $inParamsArr[5];
    $currUserId = $inParamsArr[5];
    
    
    
    $oldRemarks = "";
    $sql90 = "SELECT id,`remarks` FROM `cust_kiniseis` WHERE `id` = '$id';";
    $rs90 = $conn->query($sql90);
    while ($row90 = $rs90->fetch_array(MYSQLI_NUM)) {
        $oldRemarks = $row90[1];
    }
    $rs90->free();
    
    
    
    $myRemarks = "EDIT SystemDttm:  $SystemDttm  User:$currUserId  kintype:$kintypeId ammount:$ammount   # $oldRemarks";
    
    
    $sql10 = "UPDATE `cust_kiniseis` SET `dttm`='$currDttm',fk_customers='$customerId',fk_cust_kintypes='$kintypeId',aitiologia='$aitiologia',ammount='$ammount',remarks='$myRemarks' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "320_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $SystemDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $currDttm = $inParamsArr[1];
    $kintypeId = $inParamsArr[2];
    $customerId = $inParamsArr[3];
    $aitiologia = $inParamsArr[4];
    $ammount = $inParamsArr[5];
    $currUserId = $inParamsArr[5];
    
    
    $oldRemarks = "";
    $sql90 = "SELECT id,`remarks` FROM `cust_kiniseis` WHERE `id` = '$id';";
    $rs90 = $conn->query($sql90);
    while ($row90 = $rs90->fetch_array(MYSQLI_NUM)) {
        $oldRemarks = $row90[1];
    }
    $rs90->free();
    
    
    
    $myRemarks = "ZERO SystemDttm:  $SystemDttm  User:$currUserId  kintype:$kintypeId ammount:0   # $oldRemarks";
    
       
    
    $sql10 = "UPDATE `cust_kiniseis` SET `dttm`='$currDttm',fk_customers='$customerId',fk_cust_kintypes='0',aitiologia='$aitiologia',ammount='0',remarks='$myRemarks' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}









//******************************************





if ($ok == 1 && $param == "340_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $currCustId = "1";
    $currCustId= $conn->real_escape_string($inParamsArr[1]);
    if($currCustId==""){$currCustId="1";}
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    $resultArr = array();
    
    $currTotal=0;
    
    
    $CustName = "_";
    $sql100 = "SELECT id,`name` FROM customers WHERE `id`='$currCustId'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $CustName = $row100[1];     }
    $rs100->free();
    
    
    //  id  dttm     kintype  Aitiologia    poso*factor   ypoloipo
    //Apo Metafora
    $sql10 = "SELECT '-1','$askedFromDate','_','ΑΠΟ ΜΕΤΑΦΟΡΑ',IFNULL( SUM(t1.ammount*t2.multfactor)   ,'0'),IFNULL( SUM(t1.ammount*t2.multfactor)   ,'0')
              FROM  cust_kiniseis t1 LEFT JOIN cust_kintypes t2 ON t1.fk_cust_kintypes=t2.id
              WHERE t1.fk_customers='$currCustId' AND t1.dttm<'$askedFromDate'
              ORDER BY dttm;";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currTotal += $row10[4];
        array_push($resultArr, $row10);
        
    }
    $rs10->free();
    
    
    $sql20 = "SELECT t1.id, t1.dttm,t2.`name`,t1.aitiologia, t1.ammount*t2.multfactor , '0'
               FROM  cust_kiniseis t1 LEFT JOIN cust_kintypes t2 ON t1.fk_cust_kintypes=t2.id
               WHERE t1.fk_customers='$currCustId' AND t1.dttm>='$askedFromDate' AND t1.dttm<='$askedToDate'
               ORDER BY dttm;";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $currTotal += $row20[4];
        $row20[5] = $currTotal;
        array_push($resultArr, $row20);
    }
    $rs20->free();
    
    $LastRow=array();
    $LastRow[0] = '-1';
    $LastRow[1] = $askedToDate;
    $LastRow[2] = 'ΣΥΝΟΛΑ';
    $LastRow[3] = ' ΣΕ ΜΕΤΑΦΟΡΑ';
    $LastRow[4] = $currTotal;
    $LastRow[5] = $currTotal;
    array_push($resultArr, $LastRow);
    
    
    
    
    $inPrintArrSize = sizeof($resultArr);
    
    
    
    $outText="";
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
    
    
       
    
      
    if($inPrintArrSize>0){    
    
    $outText  .= '------------------------------------------'."\n";
    $outText  .= chr(27).chr(33).chr(16);
    $outText  .= 'CUSTOMER REPORT...'."\n";
    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= '------------------------------------------'."\n";
    $outText  .= 'CUSTOMER: ';
    $outText  .=  LeftStringToWidth($CustName,30)."\n";
    $outText  .= '------------------------------------------'."\n";
    $outText  .= 'DATE         NOTE                  AMMOUNT'."\n";
    $outText  .= '------------------------------------------'."\n";
    
   
    
    // $foo = mb_substr($var,0,142, "utf-8");
    
    
        /*
            $outText  .= LeftStringToWidth("  ",12);
            $outText  .= LeftStringToWidth("ΑΠΟ ΜΕΤΑΦΟΡΑ",12);
            $outText  .= RightStringToWidth($resultArr[0][5],12)."\n";
            */
        
        
            for ($n=0; $n< $inPrintArrSize; $n++){
                
                //currDt =  mb_substr(  $resultArr[$n][1]  ,0,10, "utf-8")
                $outText  .= LeftStringToWidth($resultArr[$n][1],10);
                $outText  .= '  ';
                $outText  .= LeftStringToWidth($resultArr[$n][3],18);
                $outText  .= '  ';
                $outText  .= RightStringToWidth($resultArr[$n][4],10)."\n";
            }
            
            /*
            $outText  .= '------------------------------------------'."\n";
            $outText  .= 'TOTAL: ';
            $outText  .=  RightStringToWidth($resultArr[$n][5],30);
            $outText  .= '------------------------------------------'."\n";
            */
    }//end if
    $outText  .= '------------------------------------------'."\n";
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
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $port;
    $resultArr[2] = $address;
    //$resultArr[3] = $debugTxt;
    // $resultArr[4] = $outText;
    echo json_encode($resultArr);
}







//******************************************











if ($ok == 1 && $param == "400_10xxxxxxxxxxx"){
    
    /*
    usleep(500);
    $PrintReportCommand="php print_rep_zreport.php  > /dev/null &";
    //if($DebugONjc=="1" && $debugParamJc==$param){error_log("JDATAIN PrintParastatikoCommand : $PrintParastatikoCommand",0);}
    exec($PrintReportCommand);
    usleep(500);
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
    */
    
}







if ($ok == 1 && $param == "400_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
   
    
    $USERID= $inParamsArr[0];
    $inPrintArr= $inParamsArr[1];
    
    error_log("PRINT_Z_REPORT GO================= ",0);  
    
    
    //LOGO ------------------------------------------------------------------------------
    $outText  = "\n";
    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= '------------------------------------------'."\n";
    
    $outText  .= chr(27).chr(33).chr(16);
    
    $sql10 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'LOGO_LINE_%' order BY `param`";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currLogoLine = $row10[1];
        
        /*
        if(mb_strlen($currLogoLine, "UTF-8") >3){
            $outText  .= CenterStringToWidth($currLogoLine,40)."\n";
            
        }
        */
        
        if((strlen($currLogoLine))>2){
            //array_push($LogoArr, $row10);
           // $outText  .= CenterStringToWidth($currLogoLine,40)."\n";
            $outText  .= $currLogoLine."\n";
        }
       
    }
    $rs10->free();
    
    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= '------------------------------------------'."\n";
    
    
    $inPrintArrSize = sizeof($inPrintArr);
    
    
  /*
   * $DebugONjc="1";
$debugParamJc = "400_10";
   */  
    
    
    if($DebugONjc=="1" && $debugParamJc==$param){
        $myDebugText = "PRINT_Z_REPORT GO=================  inPrintArrSize: $inPrintArrSize";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    
    
    for ($n=0; $n< $inPrintArrSize; $n++){
        $currBlockTitle  =  $inPrintArr[$n][0][0];
        $currBlockTitlePrType = $inPrintArr[$n][0][1];
        $currBlockCOLUMNSPrType = $inPrintArr[$n][0][2];
        $currBlockTotalsPrType = $inPrintArr[$n][0][3];
        
        $outText  .= CenterStringToWidth($currBlockTitle,40)."\n";
        $outText  .= '------------------------------------------'."\n";
        
        //COLUMN TITLES
        $CurrBlockNumOfColumns = sizeof($inPrintArr[$n][1]);
        if($currBlockCOLUMNSPrType!="0"){
            if($CurrBlockNumOfColumns==2){
                $outText  .= CenterStringToWidth($inPrintArr[$n][1][0],25);
                $outText  .= CenterStringToWidth($inPrintArr[$n][1][1],15)."\n";
            }
            if($CurrBlockNumOfColumns==3){
                $outText  .= CenterStringToWidth($inPrintArr[$n][1][0],18);
                $outText  .= CenterStringToWidth($inPrintArr[$n][1][1],11);
                $outText  .= CenterStringToWidth($inPrintArr[$n][1][2],11)."\n";
            }
            $outText  .= '------------------------------------------'."\n";
            //            0123456789012345678901234567890123456789
        }//end if  to type
        
        
        
        //DATA LINES
        $CurrNumOfDataLines = sizeof($inPrintArr[$n][2]);
        for ($d=0; $d< $CurrNumOfDataLines; $d++){
            if($CurrBlockNumOfColumns==2){
                $outText  .= LeftStringToWidth($inPrintArr[$n][2][$d][0],25);
                $outText  .= RightStringToWidth($inPrintArr[$n][2][$d][1],15). "\n";
               // $outText  .= sprintf("%-25s", $inPrintArr[$n][2][$d][0]);
                //$outText  .= sprintf("%15s", $inPrintArr[$n][2][$d][1]) . "\n";
            }
            if($CurrBlockNumOfColumns==3){
                $outText  .= LeftStringToWidth($inPrintArr[$n][2][$d][0],22);
                $outText  .= RightStringToWidth($inPrintArr[$n][2][$d][1],9);
                $outText  .= RightStringToWidth($inPrintArr[$n][2][$d][2],8)."\n";
                
                //$outText  .= sprintf("%-18s", $inPrintArr[$n][2][$d][0]);
                //$outText  .= sprintf("%11s", $inPrintArr[$n][2][$d][1]);
                //$outText  .= sprintf("%11s", $inPrintArr[$n][2][$d][2])."\n";
            }
        }//end for d
        
        
        
        
        //TOTALS
        if($currBlockTotalsPrType!="0"){
            if($CurrBlockNumOfColumns==2){
                $outText  .= CenterStringToWidth($inPrintArr[$n][3][0],25);
                $outText  .= RightStringToWidth($inPrintArr[$n][3][1],15)."\n";
            }
            if($CurrBlockNumOfColumns==3){
                $outText  .= CenterStringToWidth($inPrintArr[$n][3][0],18);
                $outText  .= RightStringToWidth($inPrintArr[$n][3][1],11);
                $outText  .= RightStringToWidth($inPrintArr[$n][3][2],11)."\n";
            }
            //$outText  .= '------------------------------------------'."\n";
            
        }
        $outText  .= '------------------------------------------'."\n";
    }//end for n
    
    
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
    
    
    
    
    if($DebugONjc=="1" && $debugParamJc==$param){
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = $conn->real_escape_string("ZREPORT TEXT: $newStr4"  );
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    
    
    
    
    $conn->close();
    
    
   
    
    /*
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
            error_log($debugTxt,0);
        }
    }
    */
    
    
    
    
    
    usleep(300);
    
    error_log("PRINT_Z_REPORT TCP  IP:$address      port:  $port  ",0);
    
    
    
    if($address!="" && $address!="0.0.0.0"){
        try {
            $fp1=pfsockopen($address,$port,$errno, $errstr, 15);
            stream_set_timeout($fp1, 30);
            if (!$fp1) {
                error_log("PRINT_Z_REPORT TCP SOCKET ERROR ".$errstr,0);
            }else{
                fputs($fp1,$newStr4);
            }
            fclose($fp1);
        } catch (Exception $e) {
            error_log("PRINT_Z_REPORT ".$e->getMessage(),0);
        }
        
        
    }
    
    usleep(300);
    
   
    
    
    
    
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $port;
    $resultArr[2] = $address;
    //$resultArr[3] = $debugTxt;
   // $resultArr[4] = $outText;
    echo json_encode($resultArr);
}

















if ($ok == 1 && $param == "900_10"){
    //echo "</br>  gauge  go!!!  </br>";
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    //$currentusrid = $conn->real_escape_string($currentusrid);
    // if($currentusrid==""){$currentusrid="1";}
    
     // $currDttm = getCurrentMysqlDateTime();
    
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currId = $inParamsArr[$i][0];
        $currParam = $inParamsArr[$i][1];
        $currVal = $inParamsArr[$i][2];
        $currId = $conn->real_escape_string($currId);
        $currVal = $conn->real_escape_string($currVal);
     
        $sql10 = "UPDATE generalparams SET value='$currVal' WHERE id='$currId' AND editable='1'";
        $conn->query($sql10);
    }
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}











/*
 * myPostArr[1] = validatefix( $('#CNFUSERS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFUSERS_PUP_uname').val() );	
	myPostArr[3] = validatefix( $('#CNFUSERS_PUP_pswd').val() );
	myPostArr[4] = validatefixNum( $('#CNFUSERS_PUP_level').val() );
	myPostArr[5] = validatefixNum( $('#CNFUSERS_PUP_waiter').val() );	
	myPostArr[6] = validatefixNum( $('#CNFUSERS_PUP_pargroup').val() );	
 */




if ($ok == 1 && $param == "902_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);

    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $uname = $inParamsArr[2];
    $pswd = $inParamsArr[3];
    $ulevel = $inParamsArr[4];
    $waiterid = $inParamsArr[5];
    $pargroupid = $inParamsArr[6];
 
    $sql10 = "INSERT INTO users (`name`,uname,pswd,ulevel,fk_waiters,fk_pargroups)
			  VALUES ('$sname','$uname','$pswd','$ulevel','$waiterid','$pargroupid')";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "902_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $uname = $inParamsArr[2];
    $pswd = $inParamsArr[3];
    $ulevel = $inParamsArr[4];
    $waiterid = $inParamsArr[5];
    $pargroupid = $inParamsArr[6];
    $sql10 = "UPDATE `users` SET `name`='$sname',uname='$uname',pswd='$pswd',ulevel='$ulevel',fk_waiters='$waiterid',fk_pargroups='$pargroupid', isactive='1' WHERE id='$id' AND id>1";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "902_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $uname = $inParamsArr[2];
    $pswd = $inParamsArr[3];
    $ulevel = $inParamsArr[4];
    $waiterid = $inParamsArr[5];
    $pargroupid = $inParamsArr[6];
    $sql10 = "UPDATE `users` SET  isactive='0' WHERE id='$id' AND id>1";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}










//=============================================================









if ($ok == 1 && $param == "905_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    //$newLimitDttm = getDatePlus15Days($currDttm);
    $newLimitDttm = $currDttm;
    
    $okToGo=1;
    
    $id=  $conn->real_escape_string($inParamsArr[0]);
    $sname =  $conn->real_escape_string($inParamsArr[1]);
    $SerialNum =  $conn->real_escape_string($inParamsArr[2]);
    
    if($sname==""){$sname="DROGGITIS_DEMO";}
    if($SerialNum==""){$SerialNum="000000000000000";}
    
    
    if($sname=="DROGGITIS_DEMO" || $SerialNum=="000000000000000"){
        $okToGo=0;
    }else{
        $newLocalKEY = generateNewKEYforApp();
    }
    
    
    $isSNValid = "0";
    $isSNValid = checkIfSeriaNumIsValid($SerialNum);
    if($isSNValid == "0"){
        $okToGo=0;
    }
    
    $isMainSNFirstPartValid = "0";
    $isMainSNFirstPartValid = CheckIfMainSNFirstPartIsValid($SerialNum);
    if($isMainSNFirstPartValid=="0"){
        $okToGo=0;
    }
    
    ////send_debug_syslogFromNonSession("jcommander 905_10  okToGo: $okToGo  SN:$SerialNum   newLocalKEY:$newLocalKEY  validSN: $isSNValid");
    
    
    
    
    if($okToGo==1){
        
        $sql10 = "UPDATE licences SET `name`='$sname', serialnum='$SerialNum', currkey='$newLocalKEY',activationkey='NONE',
                dttm='$currDttm',limitdttm='$newLimitDttm',isok=0, actvaa='0' WHERE id=1";
        
        ////send_debug_syslogFromNonSession("jcommander 905_10  sql10:$sql10");
        
        $conn->query($sql10);
        
        $sql20 = "UPDATE generalparams SET value='$sname' WHERE `param`='CUSTOMER'";
        $conn->query($sql20);
        
        $sql20 = "UPDATE generalparams SET value='$sname' WHERE `param`='LOGO_LINE_1'";
        $conn->query($sql20);
        
        $sql30 = "DELETE FROM licences WHERE id>1";
        $conn->query($sql30);
        
       
        
        $ValidateFileName = "exportfiles/RSystemVal.dat";
        
        
        $Val_Sn = "RSTW-0000000000";
        $Val_AppKEY = "00000000000000000000";
        $Val_ActivKEY =  "00000000000000000000";
        $Val_Client =  "NOBODY";
        $Val_Dt = "2022-01-01";
        $Val_LimitDt = "2022-01-01";
        $Val_Logo = "NOBODY";
        $Val_ActivSRV = "167.71.248.187/swcontrol";
        $Val_MaxMobLicences = "5";
        $Val_ActvAA = "0";
        $Val_EmergencyActivExtensions = "0";
        $ValEndDataString = "DROGGITISOFFICEINSTALLATION";
          
        
        try {
            
            $myfile = fopen($ValidateFileName, "r");
            $Val_Sn = fgets($myfile);
            $Val_AppKEY = fgets($myfile);
            $Val_ActivKEY = fgets($myfile);
            $Val_Client = fgets($myfile);
            $Val_Dt = fgets($myfile);
            $Val_LimitDt = fgets($myfile);
            $Val_Logo = fgets($myfile);
            $Val_ActivSRV = fgets($myfile);
            $Val_MaxMobLicences = fgets($myfile);
            $Val_ActvAA = fgets($myfile);
            $Val_EmergencyActivExtensions = fgets($myfile);
            $ValEndDataString = fgets($myfile);
            fclose($myfile);
        }catch (Exception $e) {
            $errorMsg = $e->getMessage();
            $DebugStr = "jresponder $param   PHP PROBLEM: $errorMsg";
            
            
            if($DebugSqlON=="1"){
                //$currDttm = getCurrentMysqlDateTime();
                $DebugTxt = $conn->real_escape_string($DebugStr);
                $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
                $conn->query($debugSql);
            }
        }
        
        $Val_Sn = removeLineBrakes($Val_Sn);
        $Val_AppKEY = removeLineBrakes($Val_AppKEY);
        $Val_ActivKEY = removeLineBrakes($Val_ActivKEY);
        $Val_Client = removeLineBrakes($Val_Client);
        $Val_Dt = removeLineBrakes($Val_Dt);
        $Val_LimitDt = removeLineBrakes($Val_LimitDt);
        $Val_Logo = removeLineBrakes($Val_Logo);
        $Val_ActivSRV = removeLineBrakes($Val_ActivSRV);
        $Val_MaxMobLicences = removeLineBrakes($Val_MaxMobLicences);
        $Val_ActvAA = removeLineBrakes($Val_ActvAA);
        $Val_EmergencyActivExtensions = removeLineBrakes($Val_EmergencyActivExtensions);
        $ValEndDataString = removeLineBrakes($ValEndDataString);
        
        
       
        
        ////send_debug_syslogFromNonSession("jcommander 905_10  Val_Sn:$Val_Sn    Val_AppKEY:$Val_AppKEY   Val_ActivKEY:$Val_ActivKEY  Val_LimitDt:$Val_LimitDt   Val_ActivSRV:$Val_ActivSRV");
        
        
        $myfile = fopen($ValidateFileName, "w");
        
        $txt = removeLineBrakes($SerialNum)."\n";
        fwrite($myfile, $txt);
        
        $txt = removeLineBrakes($newLocalKEY)."\n";
        fwrite($myfile, $txt);
        
        $txt = "AAAA-0000000000"."\n";
        fwrite($myfile, $txt);
        
        $txt = removeLineBrakes($sname)."\n";
        fwrite($myfile, $txt);
        
        $txt = removeLineBrakes($currDttm)."\n";
        fwrite($myfile, $txt);
        
        $txt = removeLineBrakes($newLimitDttm)."\n";
        fwrite($myfile, $txt);
        
        
        $txt = removeLineBrakes($sname)."\n";
        fwrite($myfile, $txt);
        
        
        $txt = removeLineBrakes($Val_ActivSRV)."\n";
        fwrite($myfile, $txt);
        
        
        $txt = removeLineBrakes($Val_MaxMobLicences)."\n";
        fwrite($myfile, $txt);
        
        $txt = "0"."\n";
        fwrite($myfile, $txt);
        
        $txt = "0"."\n";
        fwrite($myfile, $txt);
        
        
        $txt = "END_DATA"."\n";
        fwrite($myfile, $txt);
        
        fclose($myfile);
        $currRESULT = "SUCCESS";
    }//end if ok to go
    
    
    
    $conn->close();
    
    
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = $currRESULT;
    $RequestServed = 1;    
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "905_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $id=  $conn->real_escape_string($inParamsArr[0]);
    
    
    
    $sql10 = "DELETE FROM licences WHERE id>1 AND id=$id";
    $conn->query($sql10);
    
    
    
    $conn->close();
    
    
    $resultArr =  array();
    $resultArr[0] = "DELETED";
    $RequestServed = 1;    echo json_encode($resultArr);
}


















//-------------------------------------------------------------------


if ($ok == 1 && $param == "905_40"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $currRESULT = "ERROR";
    //$newLimitDttm = getDatePlus15Days($currDttm);
    $newLimitDttm = $currDttm;
    
    $okToGo=1;
    
    $id=  $conn->real_escape_string($inParamsArr[0]);
    $SerialNum =  $conn->real_escape_string($inParamsArr[1]);
    $UserActCode =  $conn->real_escape_string($inParamsArr[2]);
    
    
    if($UserActCode==""){$UserActCode="000";}
    if($SerialNum==""){$SerialNum="000000000000000";}
    
    
    if($UserActCode=="000" || $SerialNum=="000000000000000"){
        $currRESULT = "ERROR-NO DATA INPUT";
        $okToGo=0;
    }
    
    $isSNValid = "0";
    $isSNValid = checkIfSeriaNumIsValid($SerialNum);
    if($isSNValid == "0"){
        $currRESULT = "ERROR-SERIAL NUM NOT VALID";
        $okToGo=0;
    }
    
    
    
    
    $isMainSNFirstPartValid = "0";
    $isMainSNFirstPartValid = CheckIfMainSNFirstPartIsValid($SerialNum);
    if($isMainSNFirstPartValid=="0"){
        $currRESULT = "ERROR-SERIAL NUM NOT VALID (2)";
        $okToGo=0;
    }
    
    ////send_debug_syslogFromNonSession("jcommander 905_10  okToGo: $okToGo  SN:$SerialNum   newLocalKEY:$newLocalKEY  validSN: $isSNValid");
   
    
    /*
    $SnLast4Digits="0000";
    try {
        $SnLast4Digits = mb_substr($SerialNum,-4);
    }catch (Exception $e) {
        $errorMsg = $e->getMessage();
        $DebugStr = "jresponder $param   PHP PROBLEM: $errorMsg";
    }
    if($SnLast4Digits == "0000"){
        $okToGo=0;
    }
    
    $SnDigit1 = mb_substr($SnLast4Digits,1,1);
    $SnDigit2 = mb_substr($SnLast4Digits,2,1);
    $SnDigit3 = mb_substr($SnLast4Digits,3,1);
    $NewCalculatedCheckSum = (3*$SnDigit1 + 2*$SnDigit2 + $SnDigit3 +1)*300;
    $CorrectPassCode = mb_substr($NewCalculatedCheckSum,-3);
    
    
    if($UserActCode!=$CorrectPassCode){
        $okToGo=0;
    }
    */
    
    
    if($UserActCode!="6974966193"){
        $currRESULT = "ERROR-PASSCODE NOT VALID";
        $okToGo=0;
    }
    
    
    
    if($okToGo==1){
             
        
        $ValidateFileName = "exportfiles/RSystemVal.dat";
        
        
        $Val_Sn = "RSTW-0000000000";
        $Val_AppKEY = "00000000000000000000";
        $Val_ActivKEY =  "00000000000000000000";
        $Val_Client =  "NOBODY";
        $Val_Dt = "2022-01-01";
        $Val_LimitDt = "2022-01-01";
        $Val_Logo = "NOBODY";
        $Val_ActivSRV = "167.71.248.187/swcontrol";
        $Val_MaxMobLicences = "1";
        $Val_ActvAA = "0";
        $Val_EmergencyActivExtensions = "10";
        $ValEndDataString = "DROGGITISOFFICEINSTALLATION";
        
        
        try {
            
            $myfile = fopen($ValidateFileName, "r");
            $Val_Sn = fgets($myfile);
            $Val_AppKEY = fgets($myfile);
            $Val_ActivKEY = fgets($myfile);
            $Val_Client = fgets($myfile);
            $Val_Dt = fgets($myfile);
            $Val_LimitDt = fgets($myfile);
            $Val_Logo = fgets($myfile);
            $Val_ActivSRV = fgets($myfile);
            $Val_MaxMobLicences = fgets($myfile);
            $Val_ActvAA = fgets($myfile);
            $Val_EmergencyActivExtensions = fgets($myfile);
            $ValEndDataString = fgets($myfile);
            fclose($myfile);
        }catch (Exception $e) {
            $errorMsg = $e->getMessage();
            $DebugStr = "jresponder $param   PHP PROBLEM: $errorMsg";
            if($DebugSqlON=="1"){
                $DebugTxt = $conn->real_escape_string($DebugStr);
                $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
                $conn->query($debugSql);
            }
        }
        
        $Val_Sn = removeLineBrakes($Val_Sn);
        $Val_AppKEY = removeLineBrakes($Val_AppKEY);
        $Val_ActivKEY = removeLineBrakes($Val_ActivKEY);
        $Val_Client = removeLineBrakes($Val_Client);
        $Val_Dt = removeLineBrakes($Val_Dt);
        $Val_LimitDt = removeLineBrakes($Val_LimitDt);
        $Val_Logo = removeLineBrakes($Val_Logo);
        $Val_ActivSRV = removeLineBrakes($Val_ActivSRV);
        $Val_MaxMobLicences = removeLineBrakes($Val_MaxMobLicences);
        $Val_ActvAA = removeLineBrakes($Val_ActvAA);
        $Val_EmergencyActivExtensions = removeLineBrakes($Val_EmergencyActivExtensions);
        $ValEndDataString = removeLineBrakes($ValEndDataString);
        
        $currRESULT = "ERROR-TOO MANY MANUAL ACTIVATIONS";
        
        if($Val_EmergencyActivExtensions<=2){
            $NewLimitDate = "2022-01-01 00:00:00";
            $DaysToadd = "5";
            if($Val_EmergencyActivExtensions==1){$DaysToadd="3";}
            if($Val_EmergencyActivExtensions==2){$DaysToadd="2";}
            $Val_EmergencyActivExtensions +=1;
            
            $sql50 = "SELECT DATE_ADD('$currDttm', INTERVAL $DaysToadd DAY)";
            $rs50 = $conn->query($sql50);
            while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
                $NewLimitDate = $row50[0];
            }
            $rs50->free();
            
            $sql10 = "UPDATE licences SET limitdttm='$NewLimitDate',isok=0, actvaa='$Val_EmergencyActivExtensions' WHERE id=1";
            $conn->query($sql10);
            
            
            $myfile = fopen($ValidateFileName, "w");
            
            $txt = removeLineBrakes($SerialNum)."\n";
            fwrite($myfile, $txt);
            
            $txt = removeLineBrakes($newLocalKEY)."\n";
            fwrite($myfile, $txt);
            
            $txt = "AAAA-0000000000"."\n";
            fwrite($myfile, $txt);
            
            $txt = removeLineBrakes($sname)."\n";
            fwrite($myfile, $txt);
            
            $txt = removeLineBrakes($currDttm)."\n";
            fwrite($myfile, $txt);
            
            $txt = removeLineBrakes($newLimitDttm)."\n";
            fwrite($myfile, $txt);
            
            
            $txt = removeLineBrakes($sname)."\n";
            fwrite($myfile, $txt);
            
            
            $txt = removeLineBrakes($Val_ActivSRV)."\n";
            fwrite($myfile, $txt);
            
            
            $txt = removeLineBrakes($Val_MaxMobLicences)."\n";
            fwrite($myfile, $txt);
            
            $txt = $Val_ActvAA."\n";
            fwrite($myfile, $txt);
            
            $txt = $Val_EmergencyActivExtensions."\n";
            fwrite($myfile, $txt);
            
            
            $txt = "END_DATA"."\n";
            fwrite($myfile, $txt);
            
            fclose($myfile);
            $currRESULT = "SUCCESS";
            
        }//end if($Val_EmergencyActivExtensions<=2){
        
       
    }//end if ok to go
    
    
    
    $conn->close();
    
    
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = $currRESULT;
    $RequestServed = 1;
    echo json_encode($resultArr);
}



//-------------------------------------------------------------------

















if ($ok == 1 && $param == "905_60"){
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $okToGo=1;
    $resultArr =  array();
    
    ////send_debug_syslogFromNonSession("jcommander  905_60  GO!!!!! ===========================================" );
    
    
    // $id=  $conn->real_escape_string($inParamsArr[0]);
    // $sname =  $conn->real_escape_string($inParamsArr[1]);
    // $SerialNum =  $conn->real_escape_string($inParamsArr[2]);
    
    
    
    $ValidateFileName = "exportfiles/RSystemVal.dat";
    $myfile = fopen($ValidateFileName, "r");
    $Val_Sn = fgets($myfile);
    $Val_AppKEY = fgets($myfile);
    $Val_ActivKEY = fgets($myfile);
    $Val_Client = fgets($myfile);
    $Val_Dt = fgets($myfile);
    $Val_LimitDt = fgets($myfile);
    $Val_Logo = fgets($myfile);
    $Val_ActivSRV = fgets($myfile);
    $Val_MaxMobLicences = fgets($myfile);
    $Val_ActvAA = fgets($myfile);
    $Val_EmergencyActivExtensions = fgets($myfile);
    fclose($myfile);
    
    
    $Val_Sn = removeLineBrakes($Val_Sn);
    $Val_AppKEY = removeLineBrakes($Val_AppKEY);
    $Val_ActivKEY = removeLineBrakes($Val_ActivKEY);
    $Val_Client = removeLineBrakes($Val_Client);
    $Val_Dt = removeLineBrakes($Val_Dt);
    $Val_LimitDt =removeLineBrakes($Val_LimitDt);
    $Val_Logo = removeLineBrakes($Val_Logo);
    $Val_ActivSRV = removeLineBrakes($Val_ActivSRV);
    $Val_MaxMobLicences = removeLineBrakes($Val_MaxMobLicences);
    $Val_ActvAA = removeLineBrakes($Val_ActvAA);
    $Val_EmergencyActivExtensions = removeLineBrakes($Val_EmergencyActivExtensions);
    
    
    $LocalFilaDataArr = array();
    $LocalFilaDataArr[0] = $Val_Sn;
    $LocalFilaDataArr[1] = $Val_AppKEY;
    $LocalFilaDataArr[2] = $Val_ActivKEY;
    $LocalFilaDataArr[3] = $Val_Client;
    $LocalFilaDataArr[4] = $Val_Dt;
    $LocalFilaDataArr[5] = $Val_LimitDt;
    $LocalFilaDataArr[6] = $Val_Logo;
    $LocalFilaDataArr[7] = $Val_ActivSRV;
    $LocalFilaDataArr[8] = $Val_MaxMobLicences;
    $LocalFilaDataArr[9] = $Val_ActvAA;
    $LocalFilaDataArr[10] = $Val_EmergencyActivExtensions;
    
    
    
    
    
    $SerialsArr = array();
    $sql10="SELECT id,`name`,serialnum,dttm,currkey,limitdttm, isactive,activationkey,activationdttm,actvaa  FROM licences WHERE id>0 AND isactive=1 ORDER BY `id`";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($SerialsArr, $row10);
    }
    $rs10->free();
    
    
    // $SerialsArr[0][5] = $Val_LimitDt;
    // $SerialsArr[0][9] = $Val_ActvAA;
    
    
    $DataToServerArr = array();
    $DataToServerArr[0] = "VALIDATE_CUSTOMER_KEYS";
    $DataToServerArr[1] = $SerialsArr;
    $DataToServerArr[2] = $LocalFilaDataArr;
    
    $resultArr = array();
    
    
    $currURL = 'http://'.$Val_ActivSRV.'/clientActivation.php';
    $ch = curl_init($currURL);
    $jsonDataEncoded = json_encode($DataToServerArr);
    
    //error_log("905_60   jsonDataEncoded:$jsonDataEncoded",0);
    
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    
    
    $result = curl_exec($ch);
    sleep(1);
    if(curl_errno($ch)){
        error_log("CURL ERROR ".curl_error($ch),0);
    }else{
        $JsonStrResult = substr(trim($result), -1);
        //$JsonStrResult = trim($result);
        $JsonStrResult2 = trim($JsonStrResult);
        error_log("CURL $result: $result",0);
        error_log("CURL JsonStrResult2: $JsonStrResult2",0);
    }
    
    curl_close($ch);
    
    
    $conn->close();
    
    
    //echo $result;
    $RequestServed = 1;
    // echo json_encode($resultArr);
}
















if ($ok == 1 && $param == "905_70"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $currRESULT = "NONE";
    
    $DebugONjc="0";
    
    
    $ActivationResultSTR =  $conn->real_escape_string($inParamsArr[0]);
    $ActivationCustNAME =  $conn->real_escape_string($inParamsArr[3]);
    
    
    $ActDetailsSTR = json_encode($inParamsArr[1]);
    $ActDetailsSTR =  $conn->real_escape_string($ActDetailsSTR);
    
    $MainAppSerialandAppKeys = $inParamsArr[2][0][1]."  ".$inParamsArr[2][0][2];
    $MainAppSerialandAppKeys =  $conn->real_escape_string($MainAppSerialandAppKeys);
    
    
    
    //error_log("jcommander 905_70  GO!!!!! ===========================================",0);
    
    //error_log("905_70   ActivationResultSTR:$ActivationResultSTR  MainAppSerialandAppKeys:$MainAppSerialandAppKeys  ActDetailsSTR:$ActDetailsSTR",0);
    
    $sql10 = "INSERT INTO licencelog (dttm,reason,appkey,fk_licences,remarks) VALUES ('$currDttm','WEB_ACTIVATION: $ActivationResultSTR','$MainAppSerialandAppKeys','1','$ActDetailsSTR')";
    
    // error_log("905_70   sql10: $sql10   ",0);
    
    
    $conn->query($sql10);
    
    
    
    
    
    // LicenceLog         0   1               2                         3                  4         5          6      7        8
    // $sql80 = "SELECT id,serialnum, IFNULL(localkey,'NONE'), IFNULL(actkey,'NONE'), isactive, limitdttm, maxdevs, actvaa,'$ClientLicenceID' FROM serialnums WHERE id='$currSerialNumID' ";
    
    
    if($ActivationResultSTR=="SUCCESS"){
        $sql10 = "UPDATE licences SET isactive='0' WHERE id>1;" ;
        $conn->query($sql10);
        
        
        $currDttm = getCurrentMysqlDateTime();
        
        //READ FROM File________________________________________________________________
        
        $ValidateFileName = "exportfiles/RSystemVal.dat";
        $myfile = fopen($ValidateFileName, "r");
        $Val_Sn = fgets($myfile);
        $Val_AppKEY = fgets($myfile);
        $Val_ActivKEY = fgets($myfile);
        $Val_Client = fgets($myfile);
        $Val_Dt = fgets($myfile);
        $Val_LimitDt = fgets($myfile);
        $Val_Logo = fgets($myfile);
        $Val_ActivSRV = fgets($myfile);
        $Val_MaxMobLicences = fgets($myfile);
        $Val_ActvAA = fgets($myfile);
        $Val_EmergencyActivExtensions = fgets($myfile);
        fclose($myfile);
        
        
        $Val_Sn = removeLineBrakes($Val_Sn);
        $Val_AppKEY = removeLineBrakes($Val_AppKEY);
        $Val_ActivKEY = removeLineBrakes($Val_ActivKEY);
        $Val_Client = removeLineBrakes($Val_Client);
        $Val_Dt = removeLineBrakes($Val_Dt);
        $Val_LimitDt =removeLineBrakes($Val_LimitDt);
        $Val_Logo = removeLineBrakes($Val_Logo);
        $Val_ActivSRV = removeLineBrakes($Val_ActivSRV);
        $Val_MaxMobLicences = removeLineBrakes($Val_MaxMobLicences);
        $Val_ActvAA = removeLineBrakes($Val_ActvAA);
        $Val_EmergencyActivExtensions = removeLineBrakes($Val_EmergencyActivExtensions);
        
        
        
        $NewMainAppActivationAA = $Val_ActvAA+1;
        
        
        
        
        
        if($DebugONjc=="1" && $debugParamJc==$param){
            $DebugTxt = "ACTIVATION SUCCESS  FIleData Val_Sn:$Val_Sn Val_AppKEY:$Val_AppKEY  Val_ActivKEY:$Val_ActivKEY  Val_LimitDt:$Val_LimitDt Val_MaxMobLicences:$Val_MaxMobLicences  Val_ActvAA:$Val_ActvAA";
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        
        
        
        
        //Make Changes For MainApp Sn____________________________________________________
     
        $srvMainId =  $conn->real_escape_string($inParamsArr[2][0][0]);
        $srvMainSerialNum =  $conn->real_escape_string($inParamsArr[2][0][1]);
        $srvMainLocalKey =  $conn->real_escape_string($inParamsArr[2][0][2]);
        $srvMainActivKey =  $conn->real_escape_string($inParamsArr[2][0][3]);
        $srvMainIsActive =  $conn->real_escape_string($inParamsArr[2][0][4]);
        $srvMainLimitDttm =  $conn->real_escape_string($inParamsArr[2][0][5]);
        $srvMainMaxDevs =  $conn->real_escape_string($inParamsArr[2][0][6]);
        $srvMainActAA =  $conn->real_escape_string($inParamsArr[2][0][7]);
        $localLicId =  $conn->real_escape_string($inParamsArr[2][0][8]);
        
        
        $sql20 = "UPDATE licences SET `name`='$ActivationCustNAME', limitdttm='$srvMainLimitDttm',isactive='$srvMainIsActive', isok='1',  activationdttm='$currDttm',
                    activationkey='$srvMainActivKey' , actvaa='$NewMainAppActivationAA'   WHERE id=1";
        
        
        if($DebugONjc=="1" && $debugParamJc==$param){
            $DebugTxt = "ACTIVATION SUCCESS  sql20:$sql20";
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        
        
        $conn->query($sql20);
        
        $sql25 = "UPDATE generalparams SET value='$ActivationCustNAME' WHERE `param`='CUSTOMER'";
        $conn->query($sql25);
        
        $sql26 = "UPDATE generalparams SET value='$ActivationCustNAME' WHERE `param`='LOGO_LINE_1'";
        $conn->query($sql26);
        
        
        
        //Take Care Of File_________________________________________________________________
        // //send_debug_syslogFromNonSession("jcommander 905_10  Val_Sn:$Val_Sn    Val_AppKEY:$Val_AppKEY   Val_ActivKEY:$Val_ActivKEY  Val_LimitDt:$Val_LimitDt   Val_ActivSRV:$Val_ActivSRV");
        
        
        if($DebugONjc=="1" && $debugParamJc==$param){
            $DebugTxt = "ACTIVATION SUCCESS  jcommander 905_10  srvMainSerialNum:$srvMainSerialNum    srvMainLocalKey:$srvMainLocalKey   srvMainActivKey:$srvMainActivKey  srvMainLimitDttm:$srvMainLimitDttm   srvMainMaxDevs:$srvMainMaxDevs";
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        
        
        
        
        $myfile = fopen($ValidateFileName, "w");
        
        $txt = removeLineBrakes($srvMainSerialNum)."\n";
        fwrite($myfile, $txt);
        
        $txt = removeLineBrakes($srvMainLocalKey)."\n";
        fwrite($myfile, $txt);
        
        $txt =  removeLineBrakes($srvMainActivKey)."\n";
        fwrite($myfile, $txt);
        
        $txt = removeLineBrakes($ActivationCustNAME)."\n";
        fwrite($myfile, $txt);
        
        $txt = removeLineBrakes($currDttm)."\n";
        fwrite($myfile, $txt);
        
        $txt = removeLineBrakes($srvMainLimitDttm)."\n";
        fwrite($myfile, $txt);
        
        
        $txt = removeLineBrakes($ActivationCustNAME)."\n";
        fwrite($myfile, $txt);
        
        
        $txt = removeLineBrakes($Val_ActivSRV)."\n";
        fwrite($myfile, $txt);
        
        
        $txt = removeLineBrakes($srvMainMaxDevs)."\n";
        fwrite($myfile, $txt);
        
        $txt = removeLineBrakes($NewMainAppActivationAA)."\n";
        fwrite($myfile, $txt);
        
        $txt = "0"."\n";
        fwrite($myfile, $txt);
        
        
        $txt = "END_DATA"."\n";
        fwrite($myfile, $txt);
        
        fclose($myfile);
        
        
        
        //Make Changes For The Rest SNs_____________________________________________________
        $inParamsArrSize = sizeof($inParamsArr[2]);
        
        for ($x=1; $x< $inParamsArrSize; $x++){
            $srvId =  $conn->real_escape_string($inParamsArr[2][$x][0]);
            $srvSerialNum =  $conn->real_escape_string($inParamsArr[2][$x][1]);
            $srvLocalKey =  $conn->real_escape_string($inParamsArr[2][$x][2]);
            $srvActivKey =  $conn->real_escape_string($inParamsArr[2][$x][3]);
            $srvIsActive =  $conn->real_escape_string($inParamsArr[2][$x][4]);
            $srvLimitDttm =  $conn->real_escape_string($inParamsArr[2][$x][5]);
            $srvMaxDevs =  $conn->real_escape_string($inParamsArr[2][$x][6]);
            $srvActAA =  $conn->real_escape_string($inParamsArr[2][$x][7]);
            $localLicId =  $conn->real_escape_string($inParamsArr[2][$x][8]);
            
            $sql22 = "UPDATE licences SET  limitdttm='$srvLimitDttm',isactive='$srvIsActive', isok='1',  activationdttm='$currDttm',
                    activationkey='$srvActivKey'
                    WHERE id='$localLicId'";
            
            //error_log("jcommander 905_70  loop x: $x  sql22:$sql22",0);
            
            $conn->query($sql22);
            
        }//end for x
        
        $currRESULT = "SUCCESS";
        
        
        
        
        
        
    }//end if SUCCESS
    
    
    
    
    
    $conn->close();
    
    
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = $currRESULT;
    $RequestServed = 1;
    echo json_encode($resultArr);
}

















//=============================================================






if ($ok == 1 && $param == "910_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
  
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $sname = $conn->real_escape_string($inParamsArr[1]);
    $ip = $conn->real_escape_string($inParamsArr[2]);
    $port = $conn->real_escape_string($inParamsArr[3]);
    $isParast = $conn->real_escape_string($inParamsArr[4]);
    $typeId = $conn->real_escape_string($inParamsArr[5]);
    
    
    $TypePrinterIsParast = "0";
    $sql05 = "SELECT id,`name`,is_parast FROM printertypes WHERE id='$typeId'";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $TypePrinterIsParast =  $row05[2];
    }
    $rs05->free();
    
    if($TypePrinterIsParast=="1"){$isParast="1";}
    
    
    
    $sql10 = "INSERT INTO printers (`name`,ip,`port`,is_parast,fk_printertypes) VALUES ('$sname','$ip','$port','$isParast','$typeId')";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "910_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    $id= $conn->real_escape_string($inParamsArr[0]);
    $sname = $conn->real_escape_string($inParamsArr[1]);
    $ip = $conn->real_escape_string($inParamsArr[2]);
    $port = $conn->real_escape_string($inParamsArr[3]);
    $isParast = $conn->real_escape_string($inParamsArr[4]);
    $typeId = $conn->real_escape_string($inParamsArr[5]);
    
    
    $TypePrinterIsParast = "0";
    $sql05 = "SELECT id,`name`,is_parast FROM printertypes WHERE id='$typeId'";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $TypePrinterIsParast =  $row05[2];
    }
    $rs05->free();
    
    if($TypePrinterIsParast=="1"){$isParast="1";}
    
    
    $sql10 = "UPDATE printers SET `name`='$sname', ip='$ip', `port`='$port', isactive='1', is_parast='$isParast', fk_printertypes='$typeId'  WHERE id='$id' AND id >1";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "910_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    //$currDttm = getCurrentMysqlDateTime();
    $id= $conn->real_escape_string($inParamsArr[0]);
    $sname = $conn->real_escape_string($inParamsArr[1]);
    $ip = $conn->real_escape_string($inParamsArr[2]);
    $port = $conn->real_escape_string($inParamsArr[3]);
    $isParast = $conn->real_escape_string($inParamsArr[4]);
    
    
    $sql10 = "UPDATE printers SET  isactive='0' WHERE id='$id' AND id >1";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}










if ($ok == 1 && $param == "912_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $itemgroupFLT= $inParamsArr[1];
    $itemcatFLT= $inParamsArr[2];
    $itemFLT= $inParamsArr[3];
    $postFLT = $inParamsArr[4];
    $printerFLT= $inParamsArr[5];
    
    if($itemgroupFLT==""){$itemgroupFLT="%";}
    if($itemcatFLT==""){$itemcatFLT="%";}
    if($itemFLT==""){$itemFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    $itemsArr =  array();
    //$sql10 = "SELECT id,`name` FROM view_items where isactive=1 AND catActive=1 AND gActive=1 AND id LIKE '$itemFLT' AND catId LIKE '$itemcatFLT' AND gId LIKE '$itemgroupFLT' ";
    
    $sql10 = " SELECT t1.id, t1.`name`  
               FROM items t1 LEFT JOIN itemcats t2 ON t1.fk_itemcats=t2.id LEFT JOIN itemgroups t3 ON t2.fk_itemgroups = t3.id 
               WHERE t1.isactive=1 AND t2.isactive=1 AND t3.isactive=1 ";
    if($itemgroupFLT!="%"){  $sql10 .= " AND t3.id='$itemgroupFLT'";}
    if($itemcatFLT!="%"){  $sql10 .= " AND t2.id='$itemcatFLT'";}
    if($itemFLT!="%"){  $sql10 .= " AND t1.id='$itemFLT'";}
    $sql10 .=" ORDER BY t1.id";
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($itemsArr, $row10);
    }
    $rs10->free();
    
    
    $postsArr =  array();
    $sql12 = "SELECT id,`name` FROM posts where isactive=1 AND id LIKE '$postFLT' ";
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($postsArr, $row12);
    }
    $rs12->free();
    
    $printersArr =  array();
    $sql14 = "SELECT id,`name` FROM printers where isactive=1 AND id LIKE '$printerFLT'";
    $rs14 = $conn->query($sql14);
    while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
        array_push($printersArr, $row14);
    }
    $rs14->free();
    
    
    
    $parItemsArrSize = sizeof($itemsArr);
    $postsArrSize = sizeof($postsArr);
    $printersArrArrSize = sizeof($printersArr);
    
    
    for ($s=0; $s< $parItemsArrSize; $s++){
        $currItemId = $itemsArr[$s][0];
        for ($p=0; $p< $postsArrSize; $p++){
            $currPostId = $postsArr[$p][0];
            for ($pr=0; $pr< $printersArrArrSize; $pr++){
                $currPrinterId = $printersArr[$pr][0];
                $sql100 = "INSERT INTO con_kitchenprinters (fk_items,fk_posts,fk_printers) VALUES ('$currItemId','$currPostId','$currPrinterId')";
                $conn->query($sql100);
            }//end for $pr
        }//end for p
    }//end for s
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $sql100;
    $resultArr[4] = $sql14;
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "912_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $itemgroupFLT= $inParamsArr[1];
    $itemcatFLT= $inParamsArr[2];
    $itemFLT= $inParamsArr[3];
    $postFLT = $inParamsArr[4];
    $printerFLT= $inParamsArr[5];
    
    if($itemgroupFLT==""){$itemgroupFLT="%";}
    if($itemcatFLT==""){$itemcatFLT="%";}
    if($itemFLT==""){$itemFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    if($DebugONjc=="1" && $debugParamJc==$param){
        $DebugTxt = "JDATAIN $param   itemgroupFLT:$itemgroupFLT    itemcatFLT:$itemcatFLT     itemFLT:$itemFLT   postFLT:$postFLT printerFLT:$printerFLT  ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        error_log($DebugTxt,0);
    }
    
    
    
    
    $itemsArr =  array();
    $sql10 = "SELECT  t1.id, t1.`name`  
              FROM items t1 LEFT JOIN itemcats t2 ON t1.fk_itemcats=t2.id LEFT JOIN itemgroups t3 ON t2.fk_itemgroups=t3.id 
              WHERE t3.isactive=1 AND t2.isactive=1 AND t1.isactive=1 ";
    if($itemgroupFLT!="%"){  $sql10 .= " AND t3.id=$itemgroupFLT  ";}
    if($itemcatFLT!="%"){  $sql10 .= " AND t2.id=$itemcatFLT  ";}
    if($itemFLT!="%"){  $sql10 .= " AND t1.id=$itemFLT  ";}
    // error_log("sql10:  $sql10");
    // $sql10 = "SELECT id,`name` FROM view_items where isactive=1 AND catActive=1 AND gActive=1 AND id LIKE '$itemFLT' AND catId LIKE '$itemcatFLT' AND gId LIKE '$itemgroupFLT' ";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($itemsArr, $row10);
    }
    $rs10->free();
    
    
    $postsArr =  array();
    //$sql12 = "SELECT id,`name` FROM posts where isactive=1 AND id LIKE '$postFLT' ";
    $sql12 = "SELECT id,`name` FROM posts where isactive=1  ";
    if($postFLT!="%"){  $sql12 .= " AND id=$postFLT  ";}
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($postsArr, $row12);
    }
    $rs12->free();
    
    $printersArr =  array();
    //$sql14 = "SELECT id,`name` FROM printers where isactive=1 AND id LIKE '$printerFLT'";
    $sql14 = "SELECT id,`name` FROM printers where isactive=1 ";
    if($printerFLT!="%"){  $sql14 .= " AND id=$printerFLT  ";}
    $rs14 = $conn->query($sql14);
    while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
        array_push($printersArr, $row14);
    }
    $rs14->free();
    
    
    
    $parItemsArrSize = sizeof($itemsArr);
    $postsArrSize = sizeof($postsArr);
    $printersArrArrSize = sizeof($printersArr);
    
    
    if($DebugONjc=="1" && $debugParamJc==$param){
        $DebugTxt = "JDATAIN $param   parItemsArrSize:$parItemsArrSize    postsArrSize:$postsArrSize     printersArrArrSize:$printersArrArrSize     ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        error_log($DebugTxt,0);
    }
    
    
    for ($s=0; $s< $parItemsArrSize; $s++){
        $currItemId = $itemsArr[$s][0];
        for ($p=0; $p< $postsArrSize; $p++){
            $currPostId = $postsArr[$p][0];
            for ($pr=0; $pr< $printersArrArrSize; $pr++){
                $currPrinterId = $printersArr[$pr][0];
                $sql100 = "DELETE FROM con_kitchenprinters WHERE fk_items='$currItemId' AND fk_posts='$currPostId' AND fk_printers='$currPrinterId' ";                
                $conn->query($sql100);
            }//end for $pr
        }//end for p
    }//end for s
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}







//---------------------------------



if ($ok == 1 && $param == "913_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $itemgroupFLT= $inParamsArr[1];
    $itemcatFLT= $inParamsArr[2];
    $itemFLT= $inParamsArr[3];
    $postFLT = $inParamsArr[4];
    $printerFLT= $inParamsArr[5];
    
    if($itemgroupFLT==""){$itemgroupFLT="%";}
    if($itemcatFLT==""){$itemcatFLT="%";}
    if($itemFLT==""){$itemFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    $itemsArr =  array();
   //$sql10 = "SELECT id,`name` FROM view_items where isactive=1 AND catActive=1 AND gActive=1 AND id LIKE '$itemFLT' AND catId LIKE '$itemcatFLT' AND gId LIKE '$itemgroupFLT' ";
   
    $sql10 = " SELECT t1.id, t1.`name`
               FROM items t1 LEFT JOIN itemcats t2 ON t1.fk_itemcats=t2.id LEFT JOIN itemgroups t3 ON t2.fk_itemgroups = t3.id
               WHERE t1.isactive=1 AND t2.isactive=1 AND t3.isactive=1 ";
    if($itemgroupFLT!="%"){  $sql10 .= " AND t3.id='$itemgroupFLT'";}
    if($itemcatFLT!="%"){  $sql10 .= " AND t2.id='$itemcatFLT'";}
    if($itemFLT!="%"){  $sql10 .= " AND t1.id='$itemFLT'";}
    $sql10 .=" ORDER BY t1.id";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($itemsArr, $row10);
    }
    $rs10->free();
    
    
    $postsArr =  array();
    $sql12 = "SELECT id,`name` FROM posts where isactive=1 AND id LIKE '$postFLT' ";
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($postsArr, $row12);
    }
    $rs12->free();
    
    $printersArr =  array();
    $sql14 = "SELECT id,`name` FROM printers where isactive=1 AND id LIKE '$printerFLT'";
    $rs14 = $conn->query($sql14);
    while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
        array_push($printersArr, $row14);
    }
    $rs14->free();
    
    
    
    $parItemsArrSize = sizeof($itemsArr);
    $postsArrSize = sizeof($postsArr);
    $printersArrArrSize = sizeof($printersArr);
    
    
    for ($s=0; $s< $parItemsArrSize; $s++){
        $currItemId = $itemsArr[$s][0];
        for ($p=0; $p< $postsArrSize; $p++){
            $currPostId = $postsArr[$p][0];
            for ($pr=0; $pr< $printersArrArrSize; $pr++){
                $currPrinterId = $printersArr[$pr][0];
                $sql100 = "INSERT INTO con_kitchenprinters2 (fk_items,fk_posts,fk_printers) VALUES ('$currItemId','$currPostId','$currPrinterId')";
                $conn->query($sql100);
            }//end for $pr
        }//end for p
    }//end for s
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $sql100;
    $resultArr[4] = $sql14;
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "913_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $itemgroupFLT= $inParamsArr[1];
    $itemcatFLT= $inParamsArr[2];
    $itemFLT= $inParamsArr[3];
    $postFLT = $inParamsArr[4];
    $printerFLT= $inParamsArr[5];
    if($itemgroupFLT==""){$itemgroupFLT="%";}
    if($itemcatFLT==""){$itemcatFLT="%";}
    if($itemFLT==""){$itemFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    $itemsArr =  array();
    //$sql10 = "SELECT id,`name` FROM view_items where isactive=1 AND catActive=1 AND gActive=1 AND id LIKE '$itemFLT' AND catId LIKE '$itemcatFLT' AND gId LIKE '$itemgroupFLT' ";
    
    $sql10 = " SELECT t1.id, t1.`name`
               FROM items t1 LEFT JOIN itemcats t2 ON t1.fk_itemcats=t2.id LEFT JOIN itemgroups t3 ON t2.fk_itemgroups = t3.id
               WHERE t1.isactive=1 AND t2.isactive=1 AND t3.isactive=1 ";
    if($itemgroupFLT!="%"){  $sql10 .= " AND t3.id='$itemgroupFLT'";}
    if($itemcatFLT!="%"){  $sql10 .= " AND t2.id='$itemcatFLT'";}
    if($itemFLT!="%"){  $sql10 .= " AND t1.id='$itemFLT'";}
    $sql10 .=" ORDER BY t1.id";
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($itemsArr, $row10);
    }
    $rs10->free();
    
    
    $postsArr =  array();
    $sql12 = "SELECT id,`name` FROM posts where isactive=1 AND id LIKE '$postFLT' ";
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($postsArr, $row12);
    }
    $rs12->free();
    
    $printersArr =  array();
    $sql14 = "SELECT id,`name` FROM printers where isactive=1 AND id LIKE '$printerFLT'";
    $rs14 = $conn->query($sql14);
    while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
        array_push($printersArr, $row14);
    }
    $rs14->free();
    
    
    
    $parItemsArrSize = sizeof($itemsArr);
    $postsArrSize = sizeof($postsArr);
    $printersArrArrSize = sizeof($printersArr);
    
    
    for ($s=0; $s< $parItemsArrSize; $s++){
        $currItemId = $itemsArr[$s][0];
        for ($p=0; $p< $postsArrSize; $p++){
            $currPostId = $postsArr[$p][0];
            for ($pr=0; $pr< $printersArrArrSize; $pr++){
                $currPrinterId = $printersArr[$pr][0];
                $sql100 = "DELETE FROM con_kitchenprinters2 WHERE fk_items='$currItemId' AND fk_posts='$currPostId' AND fk_printers='$currPrinterId' ";
                $conn->query($sql100);
            }//end for $pr
        }//end for p
    }//end for s
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $sql100;
    $resultArr[4] = $sql14;
    echo json_encode($resultArr);
}











//************************************












if ($ok == 1 && $param == "914_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $parreiraFLT= $inParamsArr[1];
    $postFLT = $inParamsArr[2];
    $printerFLT= $inParamsArr[3];
    if($parreiraFLT==""){$parreiraFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    $parSeiresArr =  array();
    $sql10 = "SELECT id,`name` FROM parseires where isactive=1 AND id LIKE '$parreiraFLT'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($parSeiresArr, $row10);
    }
    $rs10->free();
    
    
    $postsArr =  array();
    $sql12 = "SELECT id,`name` FROM posts where isactive=1 AND id LIKE '$postFLT' ";
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($postsArr, $row12);
    }
    $rs12->free();
    
    $printersArr =  array();
    $sql14 = "SELECT id,`name` FROM printers where isactive=1 AND id LIKE '$printerFLT'";
    $rs14 = $conn->query($sql14);
    while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
        array_push($printersArr, $row14);
    }
    $rs14->free();
    
    
    
    $parSeiresArrSize = sizeof($parSeiresArr);
    $postsArrSize = sizeof($postsArr);
    $printersArrArrSize = sizeof($printersArr);
    
    
    for ($s=0; $s< $parSeiresArrSize; $s++){
        $currSeiraId = $parSeiresArr[$s][0];
        for ($p=0; $p< $postsArrSize; $p++){
            $currPostId = $postsArr[$p][0];
            for ($pr=0; $pr< $printersArrArrSize; $pr++){
                $currPrinterId = $printersArr[$pr][0];
                $sql100 = "INSERT INTO con_parastprinters (fk_parseires,fk_posts,fk_printers) VALUES ('$currSeiraId','$currPostId','$currPrinterId')";
                $conn->query($sql100);
            }//end for $pr 
        }//end for p
    }//end for s
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $sql100;
    $resultArr[4] = $sql14;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "914_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    $id = $conn->real_escape_string($inParamsArr[0]);

    $parreiraFLT= $conn->real_escape_string($inParamsArr[1]);
    $postFLT =$conn->real_escape_string($inParamsArr[2]);
    $printerFLT= $conn->real_escape_string($inParamsArr[3]);
    if($parreiraFLT==""){$parreiraFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    

    $parSeiresArr =  array();
    $sql10 = "SELECT id,`name` FROM parseires where isactive=1 ";
    if($parreiraFLT!="%"){  $sql10 .=" AND id = '$parreiraFLT' ";}
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($parSeiresArr, $row10);
    }
    $rs10->free();
    
    
    $postsArr =  array();
    $sql12 = "SELECT id,`name` FROM posts where isactive=1  ";
    if($postFLT!="%"){  $sql12 .=" AND id = '$postFLT' ";}
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($postsArr, $row12);
    }
    $rs12->free();
    
    $printersArr =  array();
    $sql14 = "SELECT id,`name` FROM printers where isactive=1 ";
    if($printerFLT!="%"){  $sql14 .=" AND id = '$printerFLT' ";}
    $rs14 = $conn->query($sql14);
    while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
        array_push($printersArr, $row14);
    }
    $rs14->free();
    
    
    
    $parSeiresArrSize = sizeof($parSeiresArr);
    $postsArrSize = sizeof($postsArr);
    $printersArrSize = sizeof($printersArr);
    
    error_log("parSeiresArrSize:$parSeiresArrSize  postsArrSize:$postsArrSize      printersArrArrSize:$printersArrArrSize ",0);
    
    
    for ($s=0; $s< $parSeiresArrSize; $s++){
        $currSeiraId = $parSeiresArr[$s][0];
        for ($p=0; $p< $postsArrSize; $p++){
            $currPostId = $postsArr[$p][0];
            for ($pr=0; $pr< $printersArrSize; $pr++){
                $currPrinterId = $printersArr[$pr][0];
                $sql100 = "DELETE FROM con_parastprinters WHERE fk_parseires='$currSeiraId' AND fk_posts='$currPostId' AND fk_printers='$currPrinterId'";
                $conn->query($sql100);
            }//end for $pr
        }//end for p
    }//end for s
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}






























if ($ok == 1 && $param == "920_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $delivery = $inParamsArr[2];
    $takeaway = $inParamsArr[3];
    $reppr = $inParamsArr[4];
    $pargroupid = $inParamsArr[5];
    
    $sql10 = "INSERT INTO `posts` (`name`,isdelivery,istakeaway,reppr,fk_pargroups)
			  VALUES ('$sname','$delivery','$takeaway','$reppr','$pargroupid')";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "920_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $delivery = $inParamsArr[2];
    $takeaway = $inParamsArr[3];
    $reppr = $inParamsArr[4];
    $pargroupid = $inParamsArr[5];
    $sql10 = "UPDATE `posts` SET `name`='$sname',isdelivery='$delivery',istakeaway='$takeaway',reppr='$reppr', fk_pargroups='$pargroupid',isactive='1' WHERE id='$id' AND id>3";
    $conn->query($sql10);
    $sql10 = "UPDATE `posts` SET fk_pargroups='$pargroupid',isactive='1' WHERE id='$id'";
    $conn->query($sql10);
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "920_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $delivery = $inParamsArr[2];
    $takeaway = $inParamsArr[3];
    $reppr = $inParamsArr[4];
    $pargroupid = $inParamsArr[5];
    $sql10 = "UPDATE `posts` SET isactive='0' WHERE id='$id' AND id>3";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}









if ($ok == 1 && $param == "922_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $uptoTblNum= $inParamsArr[2];
    $postid = $inParamsArr[3];
    $TamNum = $inParamsArr[4];
    
    $isonetable=1;
    if($uptoTblNum>0 && $uptoTblNum>$sname){$isonetable=0;}
    
    if($isonetable==1){
    $sql10 = "INSERT INTO `tables` (`name`,fk_posts,tamnum) VALUES ('$sname','$postid','$TamNum')";
    $conn->query($sql10);
    }
    
    if($isonetable==0){
        for ($i=$sname; $i<= $uptoTblNum; $i++){
            $sql10 = "INSERT INTO `tables` (`name`,fk_posts,tamnum) VALUES ('$i','$postid','$TamNum')";
            $conn->query($sql10);
        }
    }
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "922_12"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currTblId = $conn->real_escape_string($inParamsArr[$i][0]);
        $currTblAlternTamNum = $conn->real_escape_string($inParamsArr[$i][7]);
        $sql10 = "UPDATE `tables` SET tamnum='$currTblAlternTamNum' WHERE id='$currTblId'";
        $conn->query($sql10);
    }
   
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
 
    echo json_encode($resultArr);
}
















if ($ok == 1 && $param == "922_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $uptoTblNum= $inParamsArr[2];
    $postid = $inParamsArr[3];
    $TamNum = $inParamsArr[4];
    
    $sql10 = "UPDATE `tables` SET `name`='$sname',fk_posts='$postid',tamnum='$TamNum' , isactive='1' WHERE id='$id' AND id>3";
    
    $conn->query($sql10);
  
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "922_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $uptoTblNum= $inParamsArr[2];
    $postid = $inParamsArr[3];
    
    $sql10 = "UPDATE `tables` SET isactive='0' WHERE id='$id' AND id>3";
    $conn->query($sql10);
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}
















if ($ok == 1 && $param == "922_40"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id=  $inParamsArr[0];
    $xpos = $inParamsArr[1];
    $ypos= $inParamsArr[2];
    
    $sql10 = "UPDATE `accounts` SET `xpos`='$xpos',ypos='$ypos' WHERE id='$id' AND id>1";
    
    $conn->query($sql10);
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "924_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    $ArrSize1 = sizeof($inParamsArr[0]);
    for ($i=0; $i< $ArrSize; $i++){
        for ($r=0; $r< $ArrSize1; $r++){
            $inParamsArr[$i][$r]= $conn->real_escape_string($inParamsArr[$i][$r]);
        }
    }
    
    
    
    for ($i=0; $i< $ArrSize; $i++){
        $currTblId = $inParamsArr[$i][0];
        $currTblX = $inParamsArr[$i][1];
        $currTblY = $inParamsArr[$i][2];
        $currTblImg = $inParamsArr[$i][3];      
        $sql10 = "UPDATE `tables` SET xpos='$currTblX',ypos='$currTblY',`icon`='$currTblImg' WHERE id='$currTblId'";
        if($currTblId=="2" || $currTblId=="3"){ 
            $sql10 = "UPDATE `tables` SET xpos='$currTblX',ypos='$currTblY' WHERE id='$currTblId'"; 
             }
        $conn->query($sql10);
    }

   
   
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}











if ($ok == 1 && $param == "930_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $uname = $inParamsArr[2];
    $pswd = $inParamsArr[3];
    $erpcode = $inParamsArr[4];
    $postid = $inParamsArr[5];
    $tomobiles = $inParamsArr[6];
    
    $sql10 = "INSERT INTO `waiters` (`name`,uname,pswd,erpcode,fk_posts,tomobiles)
			  VALUES ('$sname','$uname','$pswd','$erpcode','$postid','$tomobiles')";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "930_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $name = $inParamsArr[1];
    $uname = $inParamsArr[2];
    $pswd = $inParamsArr[3];
    $erpcode = $inParamsArr[4];
    $postid = $inParamsArr[5];
    $tomobiles = $inParamsArr[6];
    
    if($id>2){
    $sql10="UPDATE waiters SET `name`='$name',uname='$uname',pswd='$pswd',erpcode='$erpcode',fk_posts='$postid' , isactive='1', tomobiles='$tomobiles' WHERE id='$id' AND id>1";
  
    $conn->query($sql10);
    }
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "930_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $name = $inParamsArr[1];
    $uname = $inParamsArr[2];
    $pswd = $inParamsArr[3];
    $erpcode = $inParamsArr[4];
    $postid = $inParamsArr[5];
    $tomobiles = $inParamsArr[6];
    
    if($id>2){
    $sql10="UPDATE waiters SET  isactive='0' WHERE id='$id' AND id>1";
    
    $conn->query($sql10);
    }
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}









if ($ok == 1 && $param == "930_50"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    
    $USERID= $inParamsArr[0];
    $inPrintArr= $inParamsArr[1];
    
    
    
    //LOGO ------------------------------------------------------------------------------
    $outText  = "\n";
    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= '------------------------------------------'."\n";
    
    $outText  .= chr(27).chr(33).chr(16);
    $outText  .= '-           DELIVERY BOY ID              -'."\n";

    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= '------------------------------------------'."\n";
    
    
    $inPrintArrSize = sizeof($inPrintArr);
    for ($n=0; $n< $inPrintArrSize; $n++){
        $wId =  $inPrintArr[$n][0];
        $wName =  $inPrintArr[$n][1];
        $outText  .= fixUTF8StringFor437Printer($wName)."\n";
        $outText  .= '------------------------------------------'."\n";

        $outText .= "\x1d\x77\x03";   # GS w 4
        $BarCodeCurrWaiterID = "###".$wId."###";
        
        $newStr3 .= "\x1d\x6b\x49".chr(strlen($BarCodeCurrWaiterID)).$BarCodeCurrWaiterID."\x00";   # GS k 2
  
         $outText  .= '------------------------------------------'."\n";
         for ($ln=0; $ln<= 5; $ln++){
             $outText  .= "\n";
         }
            //            0123456789012345678901234567890123456789
        }//end if  to type
        
        
        
    $outText  .= chr(27).chr(33).chr(0);
    
    //$newStr3 = fixUTF8StringFor437Printer($outText);
    $newStr3 = $outText;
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
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $port;
    $resultArr[2] = $address;
  
    echo json_encode($resultArr);
}



//-------------------------------------------





/*
 * 	myPostArr[0] = CNFVAT_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFVAT_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFVAT_PUP_vatval').val() );	
	myPostArr[3] = validatefix( $('#CNFVAT_PUP_erpcode').val() );	
	myPostArr[4] = validatefix( $('#CNFVAT_PUP_vatclass').val() );	
	myPostArr[5] = validatefix( $('#CNFVAT_PUP_mydatacat').val() );	
	myPostArr[6] = validatefix( $('#CNFVAT_PUP_vatexccat').val() );	
	myPostArr[7] = validatefix( $('#CNFVAT_PUP_tamdeps').val() );	
	
 */


if ($ok == 1 && $param == "931_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $name = $inParamsArr[1];
    $vatval = $inParamsArr[2];
    $erpcode = $inParamsArr[3];
    $vatclass = $inParamsArr[4];
    $mydatacat = $inParamsArr[5];
    $exccat = $inParamsArr[6];
    $tamdep = $inParamsArr[7];
    
    $sql10="UPDATE vat SET `name`='$name',val='$vatval',erpcode='$erpcode',vatclass='$vatclass',mydatacat='$mydatacat' ,vatexceptioncat='$exccat', fk_tameiakideps='$tamdep', isactive='1'  WHERE id='$id'";
    
    $conn->query($sql10);
    
        
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "931_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
   
    $sql10="UPDATE vat SET  isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}















//------------------------------------------------------------

if ($ok == 1 && $param == "932_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
   
    $id= $conn->real_escape_string($inParamsArr[0]);
    $tname = $conn->real_escape_string($inParamsArr[1]);
    $tnum = $conn->real_escape_string($inParamsArr[2]);
    $vatid = $conn->real_escape_string($inParamsArr[3]);
    
    $sql10 = "INSERT INTO tameiakideps (`name`,depno,fk_vat,isactive) VALUES ('$tname','$tnum','$vatid','1')";
    $conn->query($sql10);
    
    $conn->close();
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;

    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "932_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $tname = $conn->real_escape_string($inParamsArr[1]);
    $tnum = $conn->real_escape_string($inParamsArr[2]);
    $vatid = $conn->real_escape_string($inParamsArr[3]);
    
    if($id>1){
        $sql10="UPDATE tameiakideps SET `name`='$tname',depno='$tnum',fk_vat='$vatid', isactive='1' WHERE id='$id' AND id>1";
        $conn->query($sql10);
    }
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "932_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $tname = $conn->real_escape_string($inParamsArr[1]);
    $tnum = $conn->real_escape_string($inParamsArr[2]);
    $vatid = $conn->real_escape_string($inParamsArr[3]);
    
    
    if($id>1){
        $sql10="UPDATE tameiakideps SET  isactive='0' WHERE id='$id' AND id>1";
        
        $conn->query($sql10);
    }
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "932_40"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $id= $conn->real_escape_string($inParamsArr[0]);
  
    
    $sql10 = "UPDATE itemprices t1 LEFT JOIN items t2 ON t1.fk_items=t2.id LEFT JOIN tameiakideps t3 ON t2.fk_tameiakideps=t3.id   
              SET t1.fk_vat = t3.fk_vat 
              WHERE t3.id>1;";
    $conn->query($sql10);
    
   
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}



//----------------------------------------------







//-------------------------------------------


/*
	myPostArr[0] = CNF_PAYTYPES_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNF_PAYTYPES_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNF_PAYTYPES_PUP_erpcode').val() );	
	myPostArr[3] = validatefix( $('#CNF_PAYTYPES_PUP_mydata').val() );	
	myPostArr[4] = validatefix( $('#CNF_PAYTYPES_PUP_reppr').val() );	
	myPostArr[5] = validatefix( $('#CNF_PAYTYPES_PUP_ecrpaycode').val() );	
	myPostArr[6] = validatefix( $('#CNF_PAYTYPES_PUP_ecrpaydevname').val() );	
	myPostArr[7] = validatefix( $('#CNF_PAYTYPES_PUP_paydev').val() );	
	
 */

if ($ok == 1 && $param == "934_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $pname = $conn->real_escape_string($inParamsArr[1]);
    $erpcode = $conn->real_escape_string($inParamsArr[2]);
    $mydatac = $conn->real_escape_string($inParamsArr[3]);
    $reppr = $conn->real_escape_string($inParamsArr[4]);
    $EcrPayCode = $conn->real_escape_string($inParamsArr[5]);
    $EcrPaydevname = $conn->real_escape_string($inParamsArr[6]);
    $EcrPosDevId = $conn->real_escape_string($inParamsArr[7]);
    
    $sql10 = "INSERT INTO paytypes (`name`,isactive,erpcode,cashcardcredit,custkintype,mydata,reppr,istip,ecr_paycode,ecr_paydevname, fk_posdevices) 
                VALUES ('$pname','1','$erpcode','2','0','$mydatac','$reppr','0','$EcrPayCode','$EcrPaydevname','$EcrPosDevId')";
    $conn->query($sql10);
    
    $conn->close();
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "934_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $pname = $conn->real_escape_string($inParamsArr[1]);
    $erpcode = $conn->real_escape_string($inParamsArr[2]);
    $mydatac = $conn->real_escape_string($inParamsArr[3]);
    $reppr = $conn->real_escape_string($inParamsArr[4]);
    $EcrPayCode = $conn->real_escape_string($inParamsArr[5]);
    $EcrPaydevname = $conn->real_escape_string($inParamsArr[6]);
    $EcrPosDevId = $conn->real_escape_string($inParamsArr[7]);
    
  
   $sql10="UPDATE paytypes SET `name`='$pname' ,isactive='1' ,erpcode='$erpcode' ,mydata='$mydatac' ,reppr='$reppr',
                ecr_paycode='$EcrPayCode',ecr_paydevname='$EcrPaydevname', fk_posdevices='$EcrPosDevId' WHERE id='$id' ";
        
   
   $DebugTxt = $conn->real_escape_string("JCOMMANDER $param    sql10:$sql10");
   $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
   $conn->query($debugSql);
   
        
   $conn->query($sql10);
  
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "934_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $pname = $conn->real_escape_string($inParamsArr[1]);
    $erpcode = $conn->real_escape_string($inParamsArr[2]);
    $mydatac = $conn->real_escape_string($inParamsArr[3]);
    $reppr = $conn->real_escape_string($inParamsArr[4]);
    $isDirect = $conn->real_escape_string($inParamsArr[5]);
    
    

        $sql10="UPDATE paytypes SET  isactive='0' WHERE id='$id' AND id>1";
        
        $conn->query($sql10);
 
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}
















//-----------------------------------------------------------------------------------------------------------------
//-****************************************************************************************************************


/*
 * 	var myPostArr= new Array();	
	
	
	myPostArr[0] =  CNFPOSDEV_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFPOSDEV_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPOSDEV_PUP_vendor').val() );
	myPostArr[3] = validatefix( $('#CNFPOSDEV_PUP_tid').val() );
	myPostArr[4] = validatefix( $('#CNFPOSDEV_PUP_mid').val() );
	myPostArr[5] = validatefix( $('#CNFPOSDEV_PUP_remarks').val() );
	myPostArr[6] = '0'
		if($('#CNFPOSDEV_PUP_TestSlider').prop("checked")){myPostArr[6] = '1';}
	myPostArr[7] = '0'
		if($('#CNFPOSDEV_PUP_TestSlider').prop("checked")){myPostArr[7] = '1';}
	myPostArr[8] = validatefix( $('#CNFPOSDEV_PUP_remarks').val() );
	myPostArr[9] = validatefix( $('#CNFPOSDEV_PUP_PosDevType').val() );
	
 */

if ($ok == 1 && $param == "936_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $pname = $conn->real_escape_string($inParamsArr[1]);
    $pvendor = $conn->real_escape_string($inParamsArr[2]);
    $tid = $conn->real_escape_string($inParamsArr[3]);
    $mid = $conn->real_escape_string($inParamsArr[4]);
    $token = $conn->real_escape_string($inParamsArr[5]);
    $key = $conn->real_escape_string($inParamsArr[6]);
    $isTest = $conn->real_escape_string($inParamsArr[7]);
    $remarks = $conn->real_escape_string($inParamsArr[8]);
    $PosDevTypeId = $conn->real_escape_string($inParamsArr[9]);
    
    $sql10 = "INSERT INTO posdevices (`name`,fk_posvendors,tid,mid,token,devkey,testmode,isactive,remarks,refreshtoken,fk_posdevtypes) 
            VALUES ('$pname','$pvendor','$tid','$mid','$token','$key','$isTest','1','$remarks','0','$PosDevTypeId')";
    $conn->query($sql10);
    
    $conn->close();
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "936_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $pname = $conn->real_escape_string($inParamsArr[1]);
    $pvendor = $conn->real_escape_string($inParamsArr[2]);
    $tid = $conn->real_escape_string($inParamsArr[3]);
    $mid = $conn->real_escape_string($inParamsArr[4]);
    $token = $conn->real_escape_string($inParamsArr[5]);   
    $key = $conn->real_escape_string($inParamsArr[6]);
    $isTest = $conn->real_escape_string($inParamsArr[7]);
    $remarks = $conn->real_escape_string($inParamsArr[8]);
    $PosDevTypeId = $conn->real_escape_string($inParamsArr[9]);
    
    $sql10="UPDATE posdevices SET `name`='$pname' ,fk_posvendors='$pvendor' ,tid='$tid' ,mid='$mid' ,token='$token' ,devkey='$key' ,testmode='$isTest',  
            isactive='1' ,remarks='$remarks' ,refreshtoken='0',fk_posdevtypes='$PosDevTypeId'  WHERE id='$id' ";
    
    
    $DebugTxt = $conn->real_escape_string("JCOMMANDER $param    sql10:$sql10");
    $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    
    
    $conn->query($sql10);
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "936_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $pname = $conn->real_escape_string($inParamsArr[1]);
    $pvendor = $conn->real_escape_string($inParamsArr[2]);
    $tid = $conn->real_escape_string($inParamsArr[3]);
    $mid = $conn->real_escape_string($inParamsArr[4]);
    $token = $conn->real_escape_string($inParamsArr[5]);
    $key = $conn->real_escape_string($inParamsArr[6]);
    $isTest = $conn->real_escape_string($inParamsArr[7]);
    $remarks = $conn->real_escape_string($inParamsArr[8]);
    
    
    $sql10="UPDATE posdevices SET  isactive='0' WHERE id='$id' AND id>1";
    
    $conn->query($sql10);
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}

















if ($ok == 1 && $param == "936_50"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $aadepswd = $conn->real_escape_string($inParamsArr[1]);
  
    $curVendorId = "1";
    
    $sql10="SELECT id,fk_posvendors FROM posdevices WHERE id=$id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $curVendorId = $row10[1];
    }
    $rs10->free();

    $posVendorPhpFile = "eftpos_1155.php";
    if($curVendorId=="2"){ $posVendorPhpFile = "eftpos_epay.php"; }
    if($curVendorId=="3"){ $posVendorPhpFile = "eftpos_viva.php"; }
    if($curVendorId=="4"){ $posVendorPhpFile = "eftpos_CloudPosDriver.php"; }
    
    
    if($curVendorId!="1"){
        $GetKeyCommand="php ".$posVendorPhpFile."  REDEEM ".$id." ".$aadepswd."     > /dev/null &";
        exec($GetKeyCommand);
        sleep(3);
    }
    
    
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}








if ($ok == 1 && $param == "936_55"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $aadepswd = $conn->real_escape_string($inParamsArr[1]);
    
    $curVendorId = "1";
    
    $sql10="SELECT id,fk_posvendors FROM posdevices WHERE id=$id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $curVendorId = $row10[1];
    }
    $rs10->free();
    
    $posVendorPhpFile = "eftpos_1155.php";
    if($curVendorId=="2"){ $posVendorPhpFile = "eftpos_epay.php"; }
    if($curVendorId=="3"){ $posVendorPhpFile = "eftpos_viva.php"; }
    if($curVendorId=="4"){ $posVendorPhpFile = "eftpos_CloudPosDriver.php"; }
    
    if($curVendorId!="1"){
        $GetKeyCommand="php ".$posVendorPhpFile."  GETTERMINALLIST ".$id." ".$aadepswd."     > /dev/null &";
        exec($GetKeyCommand);
        sleep(3);
    }
    
    
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}










if ($ok == 1 && $param == "936_60"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $currDevKey = "NONE";
    $PAROXOSID = "1";
    $curVendorId = "1";
    
    
    $sql10 = "SELECT id,devkey,testmode FROM posdevices WHERE isactive=1 AND id=$id";
     $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        //array_push($resultArr, $row10);
        $currDevKey = $row10[1];
    }
    $rs10->free();
    
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    

    $sql10="SELECT id,fk_posvendors FROM posdevices WHERE id=$id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $curVendorId = $row10[1];
    }
    $rs10->free();
    
    /*
    $posVendorPhpFile = "eftpos_1155.php";
    if($curVendorId=="2"){ $posVendorPhpFile = "eftpos_epay.php"; }
    if($curVendorId=="3"){ $posVendorPhpFile = "eftpos_viva.php"; }
    
    
    if($curVendorId!="1"){
        $GetKeyCommand="php ".$posVendorPhpFile."  REDEEM ".$id." ".$aadepswd."     > /dev/null &";
        exec($GetKeyCommand);
        sleep(3);
    }
    */
    
    
    
    if($PAROXOSID=="3"){
        $GetParoxosInitPosDeviceKeysCommand="php paroxos_impact.php EFTPOSINITCONN ".$id." > /dev/null &";
        exec($GetParoxosInitPosDeviceKeysCommand);
        sleep(3);
        
    }//end if directmydata
    
    
    //if($curVendorId=="4"){ $posVendorPhpFile = "eftpos_CloudPosDriver.php"; }
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}











if ($ok == 1 && $param == "936_80"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $aadepswd = $conn->real_escape_string($inParamsArr[1]);
    
    $curVendorId = "1";
    
    $sql10="SELECT id,fk_posvendors FROM posdevices WHERE id=$id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $curVendorId = $row10[1];
    }
    $rs10->free();
    
    $posVendorPhpFile = "eftpos_1155.php";
    if($curVendorId=="2"){ $posVendorPhpFile = "eftpos_epay.php"; }
    if($curVendorId=="3"){ $posVendorPhpFile = "eftpos_viva.php"; }
    if($curVendorId=="4"){ $posVendorPhpFile = "eftpos_CloudPosDriver.php"; }
    
    if($curVendorId!="1"){
        
        
        
        $PosDevCommand="php ".$posVendorPhpFile."  TESTDEVICE ".$id." 000     > /dev/null &";
        exec($PosDevCommand);
        sleep(3);
    }
    
    
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}





//*************************************************************************


/*
 * 	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFPOSVEND_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPOSVEND_PUP_url').val() );
	myPostArr[3] = validatefix( $('#CNFPOSVEND_PUP_testurl').val() );
	myPostArr[4] = validatefix( $('#CNFPOSVEND_PUP_acquirerId').val() );
	myPostArr[5] = validatefix( $('#CNFPOSVEND_PUP_Token').val() );
	myPostArr[6] = validatefix( $('#CNFPOSVEND_PUP_DevKey').val() );
	myPostArr[7] = validatefix( $('#CNFPOSVEND_PUP_remarks').val() );
	
	
	
 */


if ($ok == 1 && $param == "938_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $pname = $conn->real_escape_string($inParamsArr[1]);
    $pUrl = $conn->real_escape_string($inParamsArr[2]);
    $pTestUrl = $conn->real_escape_string($inParamsArr[3]);
    $acquirerId = $conn->real_escape_string($inParamsArr[4]);
    $token = $conn->real_escape_string($inParamsArr[5]);
    $key = $conn->real_escape_string($inParamsArr[6]);
    $remarks = $conn->real_escape_string($inParamsArr[7]);
    
    $sql10 = "INSERT INTO posvendors (`name`,url,testurl,isactive,remarks,aqcuirerid,vendortoken,vendorpswd) 
                VALUES ('$pname','$pUrl','$pTestUrl','1','$remarks','$acquirerId','$token','$key')";
    $conn->query($sql10);
    
    $conn->close();
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "938_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $pname = $conn->real_escape_string($inParamsArr[1]);
    $pUrl = $conn->real_escape_string($inParamsArr[2]);
    $pTestUrl = $conn->real_escape_string($inParamsArr[3]);
    $acquirerId = $conn->real_escape_string($inParamsArr[4]);
    $token = $conn->real_escape_string($inParamsArr[5]);
    $key = $conn->real_escape_string($inParamsArr[6]);
    $remarks = $conn->real_escape_string($inParamsArr[7]);
    
    $sql10 = "UPDATE  posvendors SET  `name`='$pname' ,url='$pUrl' ,testurl='$pTestUrl' ,isactive='1' ,remarks='$remarks' ,aqcuirerid='$acquirerId' ,
            vendortoken='$token' ,vendorpswd='$key'   WHERE id=$id";
    
    
    
    /*
    $DebugTxt = $conn->real_escape_string("JCOMMANDER $param    sql10:$sql10");
    $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    */
    
    $conn->query($sql10);
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "938_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $pname = $conn->real_escape_string($inParamsArr[1]);
    $pUrl = $conn->real_escape_string($inParamsArr[2]);
    $pTestUrl = $conn->real_escape_string($inParamsArr[3]);
    $acquirerId = $conn->real_escape_string($inParamsArr[4]);
    $token = $conn->real_escape_string($inParamsArr[5]);
    $key = $conn->real_escape_string($inParamsArr[6]);
    $remarks = $conn->real_escape_string($inParamsArr[7]);
    
    
    $sql10="UPDATE posvendors SET  isactive='0' WHERE id='$id' AND id>1";
    
    $conn->query($sql10);
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}













if ($ok == 1 && $param == "938_50"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$id= $conn->real_escape_string($inParamsArr[0]);
    //$aadepswd = $conn->real_escape_string($inParamsArr[1]);
    
    $curVendorId = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $curVendorId = $row100[1];     }
    $rs100->free();
    
    
    $posVendorPhpFile = "eftpos_1155.php";
    if($curVendorId=="2"){ $posVendorPhpFile = "eftpos_epay.php"; }
    if($curVendorId=="3"){ $posVendorPhpFile = "eftpos_viva.php"; }
    if($curVendorId=="4"){ $posVendorPhpFile = "eftpos_CloudPosDriver.php"; }
    
    if($curVendorId!="1"){
        
        //$conn->query("DELETE FROM temp");
        $PosDevCommand="php ".$posVendorPhpFile."  CLOUDPOSREGISTERCOMPANY 0 000     > /dev/null &";
        exec($PosDevCommand);
        sleep(3);
    }
    
 
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}








if ($ok == 1 && $param == "938_52"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$id= $conn->real_escape_string($inParamsArr[0]);
    //$aadepswd = $conn->real_escape_string($inParamsArr[1]);
    
    $curVendorId = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $curVendorId = $row100[1];     }
    $rs100->free();
    
    
    $posVendorPhpFile = "eftpos_1155.php";
    if($curVendorId=="2"){ $posVendorPhpFile = "eftpos_epay.php"; }
    if($curVendorId=="3"){ $posVendorPhpFile = "eftpos_viva.php"; }
    if($curVendorId=="4"){ $posVendorPhpFile = "eftpos_CloudPosDriver.php"; }
    
    if($curVendorId!="1"){
        
        //$conn->query("DELETE FROM temp");
        $PosDevCommand="php ".$posVendorPhpFile."  DELETEALLANDRESETCOMPANYTOKEN 0 000     > /dev/null &";
        exec($PosDevCommand);
        sleep(3);
    }
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}











if ($ok == 1 && $param == "938_55"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$id= $conn->real_escape_string($inParamsArr[0]);
    //$aadepswd = $conn->real_escape_string($inParamsArr[1]);
    
    $curVendorId = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $curVendorId = $row100[1];     }
    $rs100->free();
    
    
    $posVendorPhpFile = "eftpos_1155.php";
    if($curVendorId=="2"){ $posVendorPhpFile = "eftpos_epay.php"; }
    if($curVendorId=="3"){ $posVendorPhpFile = "eftpos_viva.php"; }
    if($curVendorId=="4"){ $posVendorPhpFile = "eftpos_CloudPosDriver.php"; }
    
    if($curVendorId!="1"){
        
        //$conn->query("DELETE FROM temp");
        $PosDevCommand="php ".$posVendorPhpFile."  RESETCOMPANYTOKEN 0 000     > /dev/null &";
        exec($PosDevCommand);
        sleep(3);
    }
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}










if ($ok == 1 && $param == "938_60"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    //$aadepswd = $conn->real_escape_string($inParamsArr[1]);
    
   
    
    
    
    $curVendorId = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $curVendorId = $row100[1];     }
    $rs100->free();
      
    $posVendorPhpFile = "eftpos_1155.php";
    if($curVendorId=="2"){ $posVendorPhpFile = "eftpos_epay.php"; }
    if($curVendorId=="3"){ $posVendorPhpFile = "eftpos_viva.php"; }
    if($curVendorId=="4"){ $posVendorPhpFile = "eftpos_CloudPosDriver.php"; }
    
    if($curVendorId!="1"){
        
        //$conn->query("DELETE FROM temp");
        $PosDevCommand="php ".$posVendorPhpFile."  TESTCOMPANYLOGIN $id 000     > /dev/null &";
        exec($PosDevCommand);
        sleep(3);
    }
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "938_65"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$id= $conn->real_escape_string($inParamsArr[0]);
    //$aadepswd = $conn->real_escape_string($inParamsArr[1]);
    
    
    
    
    
    $curVendorId = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $curVendorId = $row100[1];     }
    $rs100->free();
    
    $posVendorPhpFile = "eftpos_1155.php";
    if($curVendorId=="2"){ $posVendorPhpFile = "eftpos_epay.php"; }
    if($curVendorId=="3"){ $posVendorPhpFile = "eftpos_viva.php"; }
    if($curVendorId=="4"){ $posVendorPhpFile = "eftpos_CloudPosDriver.php"; }
    
    if($curVendorId!="1"){
        
        //$conn->query("DELETE FROM temp");
        $PosDevCommand="php ".$posVendorPhpFile."  VIEWPOSTERMINALS 0 000     > /dev/null &";
        exec($PosDevCommand);
        sleep(3);
    }
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}

















//-----------------------------------------






if ($ok == 1 && $param == "940_10"){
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
        
        $id= $conn->real_escape_string($inParamsArr[$i][0]);
        $extId =$conn->real_escape_string($inParamsArr[$i][13]);
       
        $sql10 = "UPDATE customers SET extId='$extId' WHERE id='$id'";
        
       // $DebugText = "SyncUpCustomersData at  $serverIP | sql10:$sql10  ";
        // //send_debug_syslogFromNonSession($DebugText,7);
        
        
        
        $conn->query($sql10);
    
        
    }
    
    
   // $serverIP = $_SERVER["SERVER_ADDR"];
   // $DebugText = "jcommander 300_10 at  $serverIP | cname:$cname  | extId:$extId ";
   // //send_debug_syslogFromNonSession($DebugText,7);
    
   
    $conn->close();
    
  
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";

    
    echo json_encode($resultArr);
}












if ($ok == 1 && $param == "940_12"){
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
        
        $id= $conn->real_escape_string($inParamsArr[$i][0]);
        $extId =$conn->real_escape_string($inParamsArr[$i][9]);
        
        $sql10 = "UPDATE cust_kiniseis SET extId='$extId' WHERE id='$id'";
        
        // $DebugText = "SyncUpCustomersData at  $serverIP | sql10:$sql10  ";
        // //send_debug_syslogFromNonSession($DebugText,7);

        $conn->query($sql10);
        
        
    }
    
    $conn->close();
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    
    
    echo json_encode($resultArr);
}

















if ($ok == 1 && $param == "940_80"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    /*
  
    $CurrArr = array();
    $CurrArr = $inParamsArr[1];      //serveorder
    
    $CurrArrSize = sizeof($CurrArr);
    if($CurrArrSize>0){
    $sql05 = "DELETE FROM serveorder WHERE id>0";
        $conn->query($sql05);
    }
    for ($i=0; $i< $CurrArrSize; $i++){
        $rid = $CurrArr[0];
        $rname= $CurrArr[1];
        $rprt= $CurrArr[2];
        $sql10 = "INSERT INTO serveorder (id,`name`,reppr) VALUES ('$rid','$rname','$rprt')";
        $conn->query($sql10);
        
    }
    */
    
    $conn->close();
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = "sql10: $sql10";
    
    echo json_encode($resultArr);
}














if ($ok == 1 && $param == "942_10"){
    //echo "</br>  gauge  go!!!  </br>";
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $serverIP = $_SERVER["SERVER_ADDR"];
    
    
    $iHostURL = "0.0.0.0";
    $iHostKEY = "0.0.0.0";
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='IHOST_URL';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $iHostURL = $row100[1];     }
    $rs100->free();

    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='IHOST_KEY';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $iHostKEY = $row100[1];     }
    $rs100->free();
    
    
    $ArrSize = sizeof($inParamsArr);
    
    $DebugText = "jcommander_924_100_iHost OK  at $serverIP   iHostURL:$iHostURL    iHostKEY:$iHostKEY      ArrSize: $ArrSize  ";
    //send_debug_syslogFromNonSession($DebugText);
    
    
    for ($i=0; $i< $ArrSize; $i++){
        $currId = $inParamsArr[$i];
        $currId = $conn->real_escape_string($currId);
        
        
        $sql10 = "SELECT id, bodypost,tblname FROM ihost_log WHERE id=$currId ";
        
        
        //$DebugText = "jcommander_924_100_iHost OK  at $serverIP   sql10: $sql10  ";
       // //send_debug_syslogFromNonSession($DebugText);
        
        
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {    $payload = $row10[1];  $accName=$row10[2];    }
        $rs10->free();
        
        
        $ch = curl_init($iHostURL);
        curl_setopt($ch, CURLOPT_POST, 1);
        
        $headers = array(
            'Content-Type: application/json',
            'Authorization: Basic '. $iHostKEY
        );
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FAILONERROR, true);
        $result = curl_exec($ch);
        $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        sleep(2);
        

        $currStatus = "UNKNOWN";
        $currErrorCode = "ERROR";
        $currErrorDescription =  "UNKNOWN ERROR ";
        
 
        if(curl_errno($ch)){
            $DebugJSONtxt .= " curlErrorNo:".curl_error($ch)."  ";
            
            $currErrorDescription.=$DebugJSONtxt;
            
            $DebugText = "jcommander_ihost FROM iHost ERROR  at $serverIP   data: $DebugJSONtxt   ";
            //send_debug_syslogFromNonSession($DebugText);
            
        }else{
            $DebugText = "jdatain FROM iHost OK  at $serverIP   result: $result   ";
            //send_debug_syslogFromNonSession($DebugText);
            
            
            $phpResultArr = array();
            $phpResultArr = json_decode($result);
            
            $currStatus = $phpResultArr->Status;
            $currErrorCode = $phpResultArr->ErrorCode;
            $currErrorDescription =  $phpResultArr->ErrorDescription;
            
            if (is_null($currErrorCode) && $currStatus=="true"){$currErrorCode="OK";}
            if (is_null($currErrorDescription) && $currStatus=="true"){$currErrorDescription="OK";}
            
            $DebugText = "jcommander_924_100_iHost OK  at $serverIP   currStatus: $currStatus   iHostErrorCode:$currErrorCode  iHostErrorDescription:$currErrorDescription ";
            //send_debug_syslogFromNonSession($DebugText);
            
            
        }
        
        
        curl_close($ch);
        
        $ihostErrorsId = "2";
        $sql10 = "SELECT id,errorcode from ihost_errors WHERE errorcode='$currErrorCode'";
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
            $ihostErrorsId = $row10[0];
        }
        $rs10->free();
        
        $errordescr = $http_status." ".$currErrorDescription;
        
        
        $sql20 = "INSERT INTO ihost_log (dttm,tblname,reason,bodypost,status,retries,errorcode,errordescr,fk_ihost_errors,transactionid)
                VALUES ('$currDttm','$accName','RESEND_BY_USER','$payload','$currStatus','2','$currErrorCode','$errordescr','$ihostErrorsId','-1')";
        
        
        $DebugText = "jcommander_924_100_iHost OK  at $serverIP   sql20: $sql20  ";
        //send_debug_syslogFromNonSession($DebugText);
        
        
        $conn->query($sql20);
    }
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}




























//*************************************************************





if ($ok == 1 && $param == "980_10"){
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $okToGo=1;
    $resultArr =  array();
    
    ////send_debug_syslogFromNonSession("jcommander  905_60  GO!!!!! ===========================================" );
    
    $DataToServerArr = array();
    
    
    $RS3CLOUDSRV_ADDRESS = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'RSYSTEM3CLOUD_ADDRESS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $RS3CLOUDSRV_ADDRESS = $row100[1];     }
    $rs100->free();
    
    $RS3CLOUDSRV_SECRET = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'RS3CLOUDSRV_SECRET'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $RS3CLOUDSRV_SECRET = $row100[1];     }
    $rs100->free();
    
    $DELIVERY_PRLISTID = "1";
    $sql100 = "SELECT id,`name` FROM pricelists WHERE `isdelivery`=1 ORDER BY id LIMIT 1";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DELIVERY_PRLISTID = $row100[0];     }
    $rs100->free();
    
    
    
    
    
    $ItemGroupsArr = array();
    $sql10 = "SELECT id,`name`,reppr,isactive FROM itemgroups WHERE id>1  ORDER BY reppr";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($ItemGroupsArr, $row10);
    }
    $rs10->free();
    
    
    $ItemCatsArr = array();
    $sql12 = "SELECT id,`name`,reppr,isactive,fk_itemgroups FROM itemcats WHERE id>0  ORDER BY reppr";
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($ItemCatsArr, $row12);
    }
    $rs12->free();
    
    
    $ItemsArr = array();
    $sql14 = "SELECT t1.id,t1.`name`,t1.reppr,t1.isactive,t1.fk_itemcats,IFNULL(t2.price,'0')     
            FROM items t1 LEFT JOIN itemprices t2 ON (t2.fk_items=t1.id AND t2.fk_pricelists=$DELIVERY_PRLISTID)    
            WHERE t1.id>0 AND t1.tocloud=1 ORDER BY t1.id";
    $rs14 = $conn->query($sql14);
    while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
        array_push($ItemsArr, $row14);
    }
    $rs14->free();
    
  
    
    $RemarkMultsArr = array();
    $sql16 = "SELECT id,`name`,reppr, multprice FROM remarkmults";
    $rs16 = $conn->query($sql16);
    while ($row16 = $rs16->fetch_array(MYSQLI_NUM)) {
        array_push($RemarkMultsArr, $row16);
    }
    $rs16->free();
    
       
    
    $RemarksArr = array();
    
    $sql18 = "SELECT  t1.id,t1.`name`, t1.reppr, t1.isactive,t2.price  
              FROM remarks t1 LEFT JOIN remarkprices t2 ON (t2.fk_remarks=t1.id AND t2.fk_pricelists= $DELIVERY_PRLISTID) LEFT JOIN remarkcats t3 on t1.fk_remarkcats=t3.id 
              WHERE t1.id!=2   
              ORDER BY t3.reppr,t3.id, t1.reppr, t1.id";
    $rs18 = $conn->query($sql18);
    while ($row18 = $rs18->fetch_array(MYSQLI_NUM)) {
        array_push($RemarksArr, $row18);
    }
    $rs18->free();
    
    
    
    
    
    
    $CustomersArr = array();
    $sql20 = "SELECT id,`name`,isactive,deliveryremarks, address,`area`,city,`floor`,ringname,gpslat,gpslng  FROM customers WHERE id>0 ORDER BY islianiki DESC, `name`,id";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($CustomersArr, $row20);
    }
    $rs20->free();
    
    
    
    $PhonesArr = array();
    $sql22 = "SELECT id,`phone`,isactive,isconfirmed, fk_customers  FROM phones WHERE id>0";
    $rs22 = $conn->query($sql22);
    while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
        array_push($PhonesArr, $row22);
    }
    $rs22->free();
    
    
    
    
    $ConItemsRemarksArr = array();
    $sql24 = "SELECT id,fk_items,fk_remarks  FROM con_items_remarks WHERE id>0";
    $rs24 = $conn->query($sql24);
    while ($row24 = $rs24->fetch_array(MYSQLI_NUM)) {
        array_push($ConItemsRemarksArr, $row24);
    }
    $rs24->free();
    
    
    
    $DataToServerArr = array();
    $DataToServerArr[0] = "RSYSTEM3_DATA";
    $DataToServerArr[1] = $RS3CLOUDSRV_SECRET;
    $DataToServerArr[2] = $ItemGroupsArr;
    $DataToServerArr[3] = $ItemCatsArr;
    $DataToServerArr[4] = $ItemsArr;
    $DataToServerArr[5] = $RemarkMultsArr;
    $DataToServerArr[6] = $RemarksArr;
    $DataToServerArr[7] = $CustomersArr;
    $DataToServerArr[8] = $PhonesArr;
    $DataToServerArr[9] = $ConItemsRemarksArr;
 
    
    
    $resultArr = array();
    
    
   // $currURL = 'http://'.$RS3CLOUDSRV_ADDRESS.'/getRsystemData.php';
    $currURL = 'http://67.205.134.248/rsystem3cloud/admin/getRsystemData.php';
    $ch = curl_init($currURL);
    $jsonDataEncoded = json_encode($DataToServerArr);
    
    //error_log("905_60   jsonDataEncoded:$jsonDataEncoded",0);
    
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    
    
    $result = curl_exec($ch);
    sleep(2);
    if(curl_errno($ch)){
        error_log("CURL ERROR ".curl_error($ch),0);
        
    }else{
        $JsonStrResult = substr(trim($result), -1);
        $JsonStrResult2 = trim($JsonStrResult);
        
        //error_log("CURL JsonStrResult2: $JsonStrResult2",0);
    }
    
    curl_close($ch);
    
    
    $conn->close();
    
    
    $resultArr = array();
    $resultArr[1] = $currURL;
    $resultArr[2] = $JsonStrResult2;
  
    
    //echo $result;
    $RequestServed = 1;
  //  echo json_encode($resultArr);
}






//####################################################################################################################################################3




if ($ok == 1 && $param == "950_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $currName= $conn->real_escape_string($inParamsArr[1]);
    $currName2= $conn->real_escape_string($inParamsArr[2]);
   
  
    
    $sql10 = "INSERT INTO `pargroups` (`name`,name2,isactive) VALUES ('$currName','$currName2','1')";
    $conn->query($sql10);
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "950_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $currName= $conn->real_escape_string($inParamsArr[1]);
    $currName2= $conn->real_escape_string($inParamsArr[2]);
    
    
    $sql10 = "UPDATE `pargroups` SET `name`='$currName',`name2`='$currName2',isactive='1' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";

    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "950_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $currName= $conn->real_escape_string($inParamsArr[1]);
    $currName2= $conn->real_escape_string($inParamsArr[2]);
    
    
    $sql10 = "UPDATE `pargroups` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}





/*
 myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFPARTYPES_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPARTYPES_PUP_Stage').val() );	
	myPostArr[3] = validatefix( $('#CNFPARTYPES_PUP_erpcode').val() );	
	myPostArr[4] = validatefix( $('#CNFPARTYPES_PUP_ValMult').val() );	
	myPostArr[5] = validatefix( $('#CNFPARTYPES_PUP_EafdssCode').val() );	
	myPostArr[6] = validatefix( $('#CNFPARTYPES_PUP_MyDataCode').val() );	
	
	myPostArr[7] = '0';
	if($('#CNFPARTYPES_PUP_isTameiaki').prop("checked")){myPostArr[7] = '1';}
	myPostArr[8] = '0';
	if($('#CNFPARTYPES_PUP_SalesIsMyData').prop("checked")){myPostArr[8] = '1';}
	myPostArr[9] = '0';
	if($('#CNFPARTYPES_PUP_SalesJournal').prop("checked")){myPostArr[9] = '1';}
	myPostArr[10] = '0';
	if($('#CNFPARTYPES_PUP_SalesIsInvoice').prop("checked")){myPostArr[10] = '1';}
 */



if ($ok == 1 && $param == "952_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $currName= $conn->real_escape_string($inParamsArr[1]);
    $stage= $conn->real_escape_string($inParamsArr[2]);
    $erpcode= $conn->real_escape_string($inParamsArr[3]);
    $ValMult= $conn->real_escape_string($inParamsArr[4]);
    $EafdssCode= $conn->real_escape_string($inParamsArr[5]);
    $MyDataCode= $conn->real_escape_string($inParamsArr[6]);
    $isTameiaki= $conn->real_escape_string($inParamsArr[7]);
    $isMyData= $conn->real_escape_string($inParamsArr[8]);
    $SalesJ= $conn->real_escape_string($inParamsArr[9]);
    $isInvoice= $conn->real_escape_string($inParamsArr[10]);
    $mydataXarakt= $conn->real_escape_string($inParamsArr[11]);
   
    
    
    $sql10 = "INSERT INTO `partypes` (`name`,isactive, salesjournal,valmult,isinvoice,erpcode,stage,eafdssparcode,is_tameiaki,mydata,mydatatype, mydataXarakt) 
                VALUES ('$currName','1','$SalesJ','$ValMult','$isInvoice','$erpcode','$stage','$EafdssCode','$isTameiaki','$isMyData','$MyDataCode', '$mydataXarakt')";
    $conn->query($sql10);
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "952_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $currName= $conn->real_escape_string($inParamsArr[1]);
    $stage= $conn->real_escape_string($inParamsArr[2]);
    $erpcode= $conn->real_escape_string($inParamsArr[3]);
    $ValMult= $conn->real_escape_string($inParamsArr[4]);
    $EafdssCode= $conn->real_escape_string($inParamsArr[5]);
    $MyDataCode= $conn->real_escape_string($inParamsArr[6]);
    $isTameiaki= $conn->real_escape_string($inParamsArr[7]);
    $isMyData= $conn->real_escape_string($inParamsArr[8]);
    $SalesJ= $conn->real_escape_string($inParamsArr[9]);
    $isInvoice= $conn->real_escape_string($inParamsArr[10]);
    $mydataXarakt= $conn->real_escape_string($inParamsArr[11]);
    
    
    $sql10 = "UPDATE `partype` SET `name`='$currName',isactive='1', salesjournal='$SalesJ',valmult='$ValMult',isinvoice='$isInvoice',erpcode='$erpcode',
                stage='$stage',eafdssparcode='$EafdssCode',is_tameiaki='$isTameiaki',mydata='$isMyData',mydatatype='$MyDataCode',mydataXarakt='$mydataXarakt'  WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "952_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $currName= $conn->real_escape_string($inParamsArr[1]);
    $stage= $conn->real_escape_string($inParamsArr[2]);
    $erpcode= $conn->real_escape_string($inParamsArr[3]);
    $ValMult= $conn->real_escape_string($inParamsArr[4]);
    $EafdssCode= $conn->real_escape_string($inParamsArr[5]);
    $MyDataCode= $conn->real_escape_string($inParamsArr[6]);
    $isTameiaki= $conn->real_escape_string($inParamsArr[7]);
    $isMyData= $conn->real_escape_string($inParamsArr[8]);
    $SalesJ= $conn->real_escape_string($inParamsArr[9]);
    $isInvoice= $conn->real_escape_string($inParamsArr[10]);
    
    
    $sql10 = "UPDATE `partypes` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}




/*
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFPARSEIRES_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPARSEIRES_PUP_ParGroup').val() );	
	myPostArr[3] = validatefix( $('#CNFPARSEIRES_PUP_ParType').val() );	
	myPostArr[4] = validatefix( $('#CNFPARSEIRES_PUP_ShortName').val() );	
	myPostArr[5] = validatefix( $('#CNFPARSEIRES_PUP_lastnum').val() );	
	myPostArr[6] = validatefix( $('#CNFPARSEIRES_PUP_Seira').val() );	
	myPostArr[7] = validatefix( $('#CNFPARSEIRES_PUP_erpcode').val() );	
 */




if ($ok == 1 && $param == "954_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $currName= $conn->real_escape_string($inParamsArr[1]);
    $parGroup= $conn->real_escape_string($inParamsArr[2]);
    $parType= $conn->real_escape_string($inParamsArr[3]);
    $shortName= $conn->real_escape_string($inParamsArr[4]);
    $lastNum= $conn->real_escape_string($inParamsArr[5]);
    $SeiraSTR = $conn->real_escape_string($inParamsArr[6]);
    $erpcode = $conn->real_escape_string($inParamsArr[7]);
    $MyDataParoxos = $conn->real_escape_string($inParamsArr[8]);
 
    $DirectMyData = "0";
    $Paroxos="0";
    if($MyDataParoxos=="1"){ $DirectMyData = "1"; $Paroxos="0"; }
    if($MyDataParoxos=="2"){ $DirectMyData = "0"; $Paroxos="1"; }
    
    
    
    
    $sql10 = "INSERT INTO `parseires` (`name`,isactive, lastnum,erpcode,fk_pargroups,fk_partypes,seirastr,shortname,directmydata,paroxos)
                VALUES ('$currName','1','$lastNum','$erpcode','$parGroup','$parType','$SeiraSTR','$shortName','$DirectMyData','$Paroxos')";
    $conn->query($sql10);
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "954_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $currName= $conn->real_escape_string($inParamsArr[1]);
    $parGroup= $conn->real_escape_string($inParamsArr[2]);
    $parType= $conn->real_escape_string($inParamsArr[3]);
    $shortName= $conn->real_escape_string($inParamsArr[4]);
    $lastNum= $conn->real_escape_string($inParamsArr[5]);
    $SeiraSTR = $conn->real_escape_string($inParamsArr[6]);
    $erpcode = $conn->real_escape_string($inParamsArr[7]);
    $MyDataParoxos = $conn->real_escape_string($inParamsArr[8]);
    
    $DirectMyData = "0";
    $Paroxos="0";
    if($MyDataParoxos=="1"){ $DirectMyData = "1"; $Paroxos="0"; }
    if($MyDataParoxos=="2"){ $DirectMyData = "0"; $Paroxos="1"; }
    
    $sql10 = "UPDATE `parseires` SET `name`='$currName',isactive='1', lastnum='$lastNum',erpcode='$erpcode',fk_pargroups='$parGroup',fk_partypes='$parType',
                seirastr='$SeiraSTR',shortname='$shortName', directmydata='$DirectMyData', paroxos='$Paroxos'   WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "954_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $currName= $conn->real_escape_string($inParamsArr[1]);
    $parGroup= $conn->real_escape_string($inParamsArr[2]);
    $parType= $conn->real_escape_string($inParamsArr[3]);
    $shortName= $conn->real_escape_string($inParamsArr[4]);
    $lastNum= $conn->real_escape_string($inParamsArr[5]);
    $SeiraSTR = $conn->real_escape_string($inParamsArr[6]);
    $erpcode = $conn->real_escape_string($inParamsArr[7]);
    
    $sql10 = "UPDATE `partypes` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);
}


























//##########################################################################################################################################################











if ($ok == 1 && $param == "990_10"){
    //PART ONE GET DATA FROM old Db===========================================================================================
    $resultArr =  array();
    $resultArr[0] =  array();
    
    $ItemGroupsARR = array();
    $ItemCatsARR = array();
    $ItemsArr = array();
    $remarkcatsArr = array();
    $remarksArr = array();
    $conItemsRemarksArr = array();   
    $prlistsArr = array();
    $itemPricesArr = array();
    $remarkpricesArr  = array();
    
    $tblPostsArr  = array();
    $tblArr = array();
    $custsArr = array();
    $custPhonesArr = array();
    
    
    
    $OLD_Database= $inParamsArr[1];
    if($OLD_Database==""){$OLD_Database="NO_DATABASE";}
    $resultArr[0][0] = $OLD_Database;
    
    
    
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$OLD_Database;
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $sql10 = "SELECT id,`name`,isactive,reppr,'-1' AS newId FROM itemgroups WHERE id>0 ORDER BY id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($ItemGroupsARR, $row10);
    }
    $rs10->free();
   
    
    $sql12 = "SELECT id,`name`,isactive,reppr,btncolor,fk_itemgroups,'-1' AS newId FROM itemcats WHERE id>0 ORDER BY id";
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($ItemCatsARR, $row12);
    }
    $rs12->free();
   
    
    $sql14 = "SELECT id,`name`,isactive,reppr,IFNULL(btncolor,'#eeeeec'),IFNULL(erpcode,id),fk_itemcats,fk_serveorder,name2,'-1' AS newId FROM items WHERE id>0 ORDER BY id";
    $rs14 = $conn->query($sql14);
    while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
        array_push($ItemsArr, $row14);
    }
    $rs14->free();
    
    $sql16 = "SELECT id,`name`,isactive,reppr,'-1' AS newId FROM remarkcats WHERE id>2 ORDER BY id";
    $rs16 = $conn->query($sql16);
    while ($row16 = $rs16->fetch_array(MYSQLI_NUM)) {
        array_push($remarkcatsArr, $row16);
    }
    $rs16->free();
    
    
    $sql18 = "SELECT id,`name`,isactive,reppr,erpcode,name2,fk_remarkcats,'-1' AS newId FROM remarks WHERE id>1 ORDER BY id";
    $rs18 = $conn->query($sql18);
    while ($row18 = $rs18->fetch_array(MYSQLI_NUM)) {
        array_push($remarksArr, $row18);
    }
    $rs18->free();
    
    
    $sql20 = "SELECT id,fk_items,fk_remarks,'-1' AS newId FROM con_items_remarks WHERE fk_items>1 AND fk_remarks>1 ORDER BY id";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($conItemsRemarksArr, $row20);
    }
    $rs20->free();
    
    $sql22 = "SELECT id,`name`,isactive,isfirst,isdelivery,istakeaway,'-1' AS newId FROM pricelists WHERE id>0 ORDER BY id";
    $rs22 = $conn->query($sql22);
    while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
        array_push($prlistsArr, $row22);
    }
    $rs22->free();
    
    
    $sql24 = "SELECT id,price,fk_pricelists,fk_items,'-1' AS newId FROM itemprices ORDER BY id";
    $rs24 = $conn->query($sql24);
    while ($row24 = $rs24->fetch_array(MYSQLI_NUM)) {
        array_push($itemPricesArr, $row24);
    }
    $rs24->free();
    
    
    
    $sql26 = "SELECT id,price,fk_pricelists,fk_remarks FROM remarkprices ORDER BY id";
    $rs26 = $conn->query($sql26);
    while ($row26 = $rs26->fetch_array(MYSQLI_NUM)) {
        array_push($remarkpricesArr, $row26);
    }
    $rs26->free();
    
    
    
       
    $sql28 = "SELECT id,`name`,isdelivery,istakeaway  FROM posts WHERE isactive=1 AND id>0 AND isdelivery=0 AND istakeaway=0 ORDER BY id";
    $rs28 = $conn->query($sql28);
    while ($row28 = $rs28->fetch_array(MYSQLI_NUM)) {
        array_push($tblPostsArr, $row28);
    }
    $rs28->free();
    
    
   // $sql30 = "SELECT id,`name`,xpos,ypos, fk_posts, icon  FROM `tables`  WHERE isactive=1 AND xpos>0 AND ypo >0 AND id>0 ORDER BY id";
    $sql30 = "SELECT t1.id,t1.`name`,t1.xpos,t1.ypos, t1.fk_posts, t1.icon  FROM `tables` t1 LEFT JOIN posts t2 ON t1.fk_posts=t2.id 
            WHERE t1.isactive=1 AND t1.xpos>0 AND t1.ypos >0 AND t1.id>0  AND t2.isdelivery=0  AND t2.istakeaway=0  ORDER BY t1.id";
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($tblArr, $row30);
    }
    $rs30->free();
    
    
    //               0    1      2       3         4       5          6          7   8   9             10       11              12   13   14       
    $sql32 = "SELECT id,IFNULL(`name`,''),IFNULL(person,''),IFNULL(profession,''),IFNULL(address,''),IFNULL(city,''),fk_customertypes,
            IFNULL(afm,''),IFNULL(doy,''),isfundamental,islianiki,IFNULL(deliveryremarks,''),IFNULL(area,''),IFNULL(floor,'0'),IFNULL(ringname,'')  
            FROM `customers`  WHERE isactive=1 AND id>1 ORDER BY  isfundamental DESC, id";
    $rs32 = $conn->query($sql32);
    while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
        $row32[15] = array();
        array_push($custsArr, $row32);
    }
    $rs30->free();
    
    
    
    $ArrSizeC = sizeof($custsArr);
    for ($ic=0; $ic< $ArrSizeC; $ic++){
        $currCustId = $custsArr[$ic][0];
        
        $sql30 = "SELECT id,`phone` FROM `phones` WHERE fk_customers='$currCustId' ORDER BY id";
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            array_push($custsArr[$ic][15], $row30);
        }
        $rs30->free(); 
    }
    
    
    
    
    $conn->close();
    
    
    
    $resultArr[1] = array();
    $resultArr[1][1] = "OLD itemgroups Size is : ".sizeof($ItemGroupsARR);   
    $resultArr[1][2] = "OLD itemcats Size is : ".sizeof($ItemCatsARR);   
    $resultArr[1][3] = "OLD items Size is : ".sizeof($ItemsArr);   
    $resultArr[1][4] = "OLD Remarks Size is : ".sizeof($remarksArr);   
    $resultArr[1][5] = "OLD ConItemsRemarks Size is : ".sizeof($conItemsRemarksArr);   
    $resultArr[1][6] = "OLD PriceLists Size is : ".sizeof($prlistsArr);   
    $resultArr[1][7] = "OLD itemPrices Size is : ".sizeof($itemPricesArr);   
    $resultArr[1][8] = "OLD RemarkPrices Size is : ".sizeof($remarkpricesArr); 
    $resultArr[1][9] = "OLD tblPostsArr Size is : ".sizeof($tblPostsArr);  
    $resultArr[1][10] = "OLD tblArr Size is : ".sizeof($tblArr);  
    $resultArr[1][11] = "OLD custsArr Size is : ".sizeof($custsArr);  
   
    
    
    //PART 2 put data IN NEW Db===========================================================================================
    $resultArr[2] = array();
    
    
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $sql10 = "DELETE FROM itemgroups WHERE id>1";
    $conn->query($sql10);
    $sql10 = "DELETE FROM itemcats WHERE id>1";
    $conn->query($sql10);
    $sql10 = "DELETE FROM items WHERE id>1";
    $conn->query($sql10);
    $sql10 = "DELETE FROM remarks WHERE id>2";
    $conn->query($sql10);
    $sql10 = "DELETE FROM con_items_remarks WHERE id>0";
    $conn->query($sql10);
    $sql10 = "DELETE FROM pricelists WHERE id>3";
    $conn->query($sql10);
    $sql10 = "DELETE FROM itemprices WHERE id>1";
    $conn->query($sql10);
    $sql10 = "DELETE FROM remarkprices WHERE id>1";
    $conn->query($sql10);
    $sql10 = "DELETE FROM `posts` WHERE id>3";
    $conn->query($sql10);
    $sql10 = "DELETE FROM `tables` WHERE id>3";
    $conn->query($sql10);
    $sql10 = "DELETE FROM customers WHERE id>1";
    $conn->query($sql10);
    $sql10 = "DELETE FROM phones WHERE id>1";
    $conn->query($sql10);
    
    
    $newId ="-1";
    $ArrSize = sizeof($ItemGroupsARR);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $ItemGroupsARR[$i];
        $sql20 = "INSERT INTO itemgroups (extid, `name`,isactive,reppr) VALUES ('$currRcd[0]','$currRcd[1]','$currRcd[2]','$currRcd[3]')";
        $conn->query($sql20); 
        $newId = $conn->insert_id;
        $ItemGroupsARR[$i][4] = $newId;
        $newId ="-1";
    }
    
    $resultArr[2][1] = "Last itemgroups SQL was : ".$sql20;  
    
    $ArrSize = sizeof($ItemCatsARR);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $ItemCatsARR[$i];
        $oldFKId = $currRcd[5];
        $newFKId = getNewFKId($oldFKId,4,$ItemGroupsARR);
        $sql20 = "INSERT INTO itemcats (extid, `name`,isactive,reppr,btncolor,fk_itemgroups) VALUES ('$currRcd[0]','$currRcd[1]','$currRcd[2]','$currRcd[3]','$currRcd[3]','$newFKId')";
        $conn->query($sql20);
        $newId = $conn->insert_id;
        $ItemCatsARR[$i][6] = $newId;
        $newId ="-1";
    }
    $resultArr[2][2] = "Last itemcats SQL was : ".$sql20;  
    
    
    $ArrSize = sizeof($ItemsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $ItemsArr[$i];
        $oldFKId = $currRcd[6];
        $newFKId = getNewFKId($oldFKId,6,$ItemCatsARR);
        $sql20 = "INSERT INTO items (extid, `name`,isactive,reppr,btncolor,erpcode,fk_itemcats,fk_serveorder,name2) 
                    VALUES ('$currRcd[0]','$currRcd[1]','$currRcd[2]','$currRcd[3]','$currRcd[4]','$currRcd[5]','$newFKId','$currRcd[7]','$currRcd[8]')";
        $conn->query($sql20);
        $newId = $conn->insert_id;
        $ItemsArr[$i][9] = $newId;
        
        $sql20a ="INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$newId','2')";
        $conn->query($sql20a);
        
        
        $newId ="-1";
    }
    $resultArr[2][3] = "Last items SQL was : ".$sql20;
    
    
    
    
    $ArrSize = sizeof($remarkcatsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $remarkcatsArr[$i];
        $sql20 = "INSERT INTO remarkcats (extid, `name`,isactive,reppr) VALUES ('$currRcd[0]','$currRcd[1]','$currRcd[2]','$currRcd[3]')";
        $conn->query($sql20);
        $newId = $conn->insert_id;
        $remarkcatsArr[$i][4] = $newId;
        $newId ="-1";
    }
    $resultArr[2][4] = "Last remarkcats SQL was : ".$sql20;
    
    
    
    
    
    $ArrSize = sizeof($remarksArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $remarksArr[$i];
        $oldFKId = $currRcd[6];
        $newFKId = getNewFKId($oldFKId,4,$remarkcatsArr);
        if($newFKId=="-1"){$newFKId="1";}
        $sql20 = "INSERT INTO remarks (extid, `name`,isactive,reppr,name2,fk_remarkcats) VALUES ('$currRcd[0]','$currRcd[1]','$currRcd[2]','$currRcd[3]','$currRcd[5]','$newFKId')";
        $conn->query($sql20);
        $newId = $conn->insert_id;
        $remarksArr[$i][7] = $newId;
        $newId ="-1";
    }
    $resultArr[2][5] = "Last remarks SQL was : ".$sql20;
    
    
    
    //       0    1        2         3
    //SELECT id,fk_items,fk_remarks,'-1' AS newId FROM con_items_remarks WHERE fk_items>1 AND fk_remarks>1 ORDER BY id";
    $ArrSize = sizeof($conItemsRemarksArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $conItemsRemarksArr[$i];
        $olditemsFKId = $currRcd[1];
        $NEWitemsFKId = getNewFKId($olditemsFKId,9,$ItemsArr);
        $oldremarksFKId = $currRcd[2];
        $NEWremarksFKId = getNewFKId($oldremarksFKId,7,$remarksArr);
        if($NEWitemsFKId!="-1" && $NEWremarksFKId!="-1"){
            $sql20 = "INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$NEWitemsFKId','$NEWremarksFKId')";
            $conn->query($sql20);
            $newId = $conn->insert_id;
            $remarksArr[$i][6] = $newId;
        }
        $newId ="-1";
    }
    $resultArr[2][6] = "Last con_items_remarks SQL was : ".$sql20;
    
    
    //                      0   1      2       3       4           5         6
    //    $sql22 = "SELECT id,`name`,isactive,isfirst,isdelivery,istakeaway,'-1' AS newId FROM pricelists WHEREE id>0 ORDER BY id";
    
    $newId ="-1";
    $ArrSize = sizeof($prlistsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $prlistsArr[$i];
        if($currRcd[5]=="1"){ $prlistsArr[$i][6] ="3";}
        if($currRcd[4]=="1"){ $prlistsArr[$i][6] ="2";}
        if($currRcd[3]=="1"){ $prlistsArr[$i][6] ="1";}
        if($prlistsArr[$i][6]=="-1"){
            $sql20 = "INSERT INTO pricelists (extid, `name`,isactive) VALUES ('$currRcd[0]','$currRcd[1]','$currRcd[2]')";
            $conn->query($sql20);
            $newId = $conn->insert_id;
            $prlistsArr[$i][6] = $newId;
        }
        $newId ="-1";
    }
    $resultArr[2][7] = "Last pricelist SQL was : ".$sql20;
    
    
    
    
    
    $ArrSize = sizeof($itemPricesArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $itemPricesArr[$i];
        $olditemsFKId = $currRcd[3];
        $NEWitemsFKId = getNewFKId($olditemsFKId,9,$ItemsArr);
        $oldprlistFKId = $currRcd[2];
        $NEWprlistFKId = getNewFKId($oldprlistFKId,6,$prlistsArr);
        if($NEWitemsFKId!="-1" && $NEWprlistFKId!="-1"){
            $sql20 = "INSERT INTO itemprices (price,fk_items,fk_pricelists,fk_vat) VALUES ('$currRcd[1]','$NEWitemsFKId','$NEWprlistFKId','4')";
            $conn->query($sql20);
            $newId = $conn->insert_id;
            $itemPricesArr[$i][4] = $newId;
        }
        $newId ="-1";
    }
    $resultArr[2][8] = "Last itemprices SQL was : ".$sql20;
    
        
    $ArrSize = sizeof($remarkpricesArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $remarkpricesArr[$i];
        $oldremarksFKId = $currRcd[3];
        $NEWremarksFKId = getNewFKId($oldremarksFKId,7,$remarksArr);
        $oldprlistFKId = $currRcd[2];
        $NEWprlistFKId = getNewFKId($oldprlistFKId,6,$prlistsArr);
        if($NEWremarksFKId!="-1" && $NEWprlistFKId!="-1"){
            $sql20 = "INSERT INTO remarkprices (price,fk_remarks,fk_pricelists) VALUES ('$currRcd[1]','$NEWremarksFKId','$NEWprlistFKId')";
            $conn->query($sql20);
            $newId = $conn->insert_id;
            $itemPricesArr[$i][4] = $newId;
        }
        $newId ="-1";
    }
    $resultArr[2][9] = "Last remarkprices SQL was : ".$sql20;
    
    
    
    $ArrSize = sizeof($tblPostsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $tblPostsArr[$i];
        $sql22 = "INSERT INTO posts (name,isactive,isdelivery,istakeaway,reppr,fk_pargroups,extid) VALUES ('$currRcd[1]','1','$currRcd[2]','$currRcd[3]','10','1','$currRcd[0]')";
        $conn->query($sql22);
        $newId = $conn->insert_id;
        $tblPostsArr[$i][4] = $newId;
        
    }
    $resultArr[2][10] = "Last tblposts SQL was : ".$sql22;
    
    
    $ArrSize = sizeof($tblArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $tblArr[$i];
        $oldtblPostsFKId = $currRcd[4];
        $NEWtblPostsFKId = getNewFKId($oldtblPostsFKId,4,$tblPostsArr);
        $sql24 = "INSERT INTO `tables`  (name,isactive,xpos,ypos,icon,fk_posts,extid) VALUES ('$currRcd[1]','1','$currRcd[2]','$currRcd[3]','$currRcd[5]','$NEWtblPostsFKId','$currRcd[0]')";
        $conn->query($sql24);
    }
    $resultArr[2][11] = "Last tblArr SQL was : ".$sql24;
    
    
    
    
    
    $ArrSize = sizeof($custsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $custsArr[$i];
        
        
        $cname = $currRcd[1];
        $ctype = $currRcd[6];
        $profession = $currRcd[3];
        $contact = $currRcd[2];
        $address = $currRcd[4];
        $area = $currRcd[12];
        $city = $currRcd[5];
        $afm = $currRcd[7];
        $doy = $currRcd[8];
        $remarks = "";
        $deliverynotes = $currRcd[11];
        $floor = $currRcd[13];
        $ringname = $currRcd[14];
        
      
        
        if($cname==""){$cname=="ΠΕΛΑΤΗΣ";}
        if($contact==""){$contact==$cname;}
        if($address==""){$address==null;}
        if($area==""){$area==null;}
        if($city==""){$city==null;}
        if($afm==""){$afm==null;}
        if($doy==""){$doy==null;}
        if($deliverynotes==""){$deliverynotes==null;}
        if($floor==""){$floor==null;}
        if($ringname==""){$ringname==null;}
        if($profession=="" && $ctype=="1"){$profession="ΙΔΙΩΤΗΣ";}
        if($profession=="" && $ctype=="2"){$profession="ΕΠΙΧΕΙΡΗΣΗ";}
        if($profession=="" && $ctype=="3"){$profession="ΑΥΤΟΠΑΡΑΔΟΣΗ";}
        
        
        $sql10 = "INSERT INTO `customers` (`name`,remarks,fk_customertypes,person,profession,address,`area`,city,afm,doy,deliveryremarks,floor,ringname) VALUES
            ('$cname','$remarks','$ctype','$contact','$profession','$address','$area','$city','$afm','$doy','$deliverynotes','$floor','$ringname')";
        $conn->query($sql10);
        $newCustomerId = $conn->insert_id;
        
        
        //$phonesArr
        $phonesArr = array();
        $phonesArr =  $currRcd[15];
        $PhonesArrSize = sizeof($phonesArr);
        for ($t=0; $t< $PhonesArrSize; $t++){
            //$currPhoneId = $conn->real_escape_string($phonesArr[$t][0]);
            //$currPhoneNum =  $conn->real_escape_string($phonesArr[$t][1]);
            $currPhoneNum = $phonesArr[$t][1];
            $sql50 = "INSERT INTO phones (phone,fk_customers) VALUES ('$currPhoneNum','$newCustomerId')";
            $conn->query($sql50);
        }//end for t
         
    }
    $resultArr[2][12] = "Last CustArr SQL was : ".$sql10;
    $resultArr[2][13] = "Last PhonesArr SQL was : ".$sql50;
    
    
    $conn->close();
    
    
    $ItemGroupsARR = array();
    $ItemCatsARR = array();
    $ItemsArr = array();
    $remarkcatsArr = array();
    $remarksArr = array();
    $conItemsRemarksArr = array();
    $prlistsArr = array();
    $itemPricesArr = array();
    $remarkpricesArr  = array();
    
    
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "999_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $sql10 = "DELETE FROM  `con_ol_remarks`    WHERE id>1";
    $conn->query($sql10);
    
    $sql10 = "DELETE FROM  orderlines    WHERE id>1";
    $conn->query($sql10);
    
    $sql10 = "DELETE FROM  orders   WHERE id>1";
    $conn->query($sql10);
    
    $sql10 = "DELETE FROM  accounts   WHERE id>1";
    $conn->query($sql10);
    
    $sql10 = "DELETE FROM  `paymentlines`   WHERE id>1";
    $conn->query($sql10);
    
    $sql10 = "DELETE FROM  `payments`  WHERE id>1";
    $conn->query($sql10);
    
    $sql10 = "DELETE FROM  `parastatika`  WHERE id>1";
    $conn->query($sql10);
    
    $sql10 = "DELETE FROM  `parlines`  WHERE id>1";
    $conn->query($sql10);
    
    $sql10 = "DELETE FROM  `cust_kiniseis`  WHERE id>1";
    $conn->query($sql10);
    
    $sql10 = "UPDATE parseires SET lastnum='0';";
    $conn->query($sql10);

    $sql10 = "ALTER TABLE con_ol_remarks AUTO_INCREMENT=10";
    $conn->query($sql10);    
    $sql10 = "ALTER TABLE orderlines AUTO_INCREMENT=10";
    $conn->query($sql10);
    $sql10 = "ALTER TABLE orders AUTO_INCREMENT=10";
    $conn->query($sql10);
    $sql10 = "ALTER TABLE accounts AUTO_INCREMENT=10";
    $conn->query($sql10);
    $sql10 = "ALTER TABLE paymentlines AUTO_INCREMENT=10";
    $conn->query($sql10);
    $sql10 = "ALTER TABLE parastatika AUTO_INCREMENT=10";
    $conn->query($sql10);
    $sql10 = "ALTER TABLE parlines AUTO_INCREMENT=10";
    $conn->query($sql10);
    $sql10 = "ALTER TABLE cust_kiniseis AUTO_INCREMENT=10";
    $conn->query($sql10);
  
   
    
    $conn->close();
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    
    echo json_encode($resultArr);
}










if ($ok == 1 && $param == "992_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $askedFileName =  $conn->real_escape_string($inParamsArr[1]);
    if($askedFileName==""){$askedFileName="RSystem3";}
    
    $myClientName ="NOCLIENT";
    $sql20 = "SELECT id,`param`,`value` FROM generalparams WHERE `param`='CUSTOMER'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $myClientName = $row20[2];
    }
    $rs20->free();
    
    
    $RSystemVersion = "v0";
    $sql20 = "SELECT id,`param`,`value` FROM generalparams WHERE `param`='VERSION'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $RSystemVersion = $row20[2];
    }
    $rs20->free();


    $RSystemSubVersion = "00";
    $sql20 = "SELECT id,`param`,`value` FROM generalparams WHERE `param`='VERSION_MINOR'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $RSystemSubVersion = $row20[2];
    }
    $rs20->free();
    
    
    $DateSTR = mb_substr($currDttm,0,10);
    
    
    $BackupResult = "ERROR";
    $FinalBackupFileName = "NONE";
    $currServerIP = $_SERVER['SERVER_ADDR'];   
    //$_SERVER['REMOTE_ADDR'];
    
    $BackupDbFileName = $askedFileName."_".$myClientName."_v".$RSystemVersion."-".$RSystemSubVersion."_".$DateSTR.".sql";
    
    $BackupCommand = "mysqldump RSystem3 --user=$DB_USERNAME --password=$DB_PSWD --single-transaction >/var/www/html/exportfiles/".$BackupDbFileName;
    
    exec($BackupCommand);
    $BackupResult = "Success!";
    $FinalBackupFileName = "exportfiles/".$BackupDbFileName;
    
    /*
    $result=exec($BackupCommand,$output);
    
    if(empty($output)){}
    else {
        $BackupResult = "Success!";
        $FinalBackupFileName = "/var/www/html/exportfiles/".$BackupDbFileName;
    }
    */

    $conn->close();
    sleep(5);
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = $BackupResult;
    $resultArr[1] = $FinalBackupFileName;
    $resultArr[2] = $currServerIP;
    echo json_encode($resultArr);
}


















//***************STRESS TEST*****************************************************************************************************


/*
 * 	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#SNFSTRESS_PUP_NumOfOrders').val() );
	myPostArr[2] = validatefix( $('#SNFSTRESS_PUP_MinOrderLines').val() );
	myPostArr[3] = validatefix( $('#SNFSTRESS_PUP_MaxOrderLines').val() );
	myPostArr[4] = validatefix( $('#SNFSTRESS_PUP_MaxRemarkLines').val() );
	myPostArr[5] = validatefix( $('#SNFSTRESS_PUP_SleepVal').val() );
	myPostArr[6] = validatefix( $('#SNFSTRESS_PUP_WhatToDo').val() );
 */

if ($ok == 1 && $param == "998_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $NumOfOrders= $conn->real_escape_string($inParamsArr[1]);
    $minOrdLns= $conn->real_escape_string($inParamsArr[2]);
    $maxnOrdLns= $conn->real_escape_string($inParamsArr[3]);
    $maxRemLines= $conn->real_escape_string($inParamsArr[4]);
    $sleepVal= $conn->real_escape_string($inParamsArr[5]);    //msec
    $WhatToDo= $conn->real_escape_string($inParamsArr[6]);
    
    if($NumOfOrders>100){$NumOfOrders=9;}
    if($NumOfOrders<1){$NumOfOrders=1;}
    if($minOrdLns<1){$minOrdLns=1;}
    if($minOrdLns>10){$minOrdLns=10;}
    if($maxnOrdLns>20){$maxnOrdLns=20;}
    if($maxnOrdLns<2){$maxnOrdLns=2;}
    if($minOrdLns>$maxnOrdLns){$maxnOrdLns=$minOrdLns+1;}
    if($maxRemLines<0){$maxRemLines=0;}
    if($maxRemLines>10){$maxRemLines=10;}
    if($maxRemLines>10){$maxRemLines=10;}
    if($sleepVal>900){$sleepVal=900;}
    if($sleepVal<100){$sleepVal=100;}
    
    $SleepMicroSecs = $sleepVal*1000;
    
    
    error_log("STRESSTEST  GO -------------",0);
    
    $resultArr = array();
    
    
    
    
    //######################READ INIT VALUES############################
    $waitersArr= array();
    $sql10 = "SELECT id,`name` FROM waiters WHERE id>2 AND isactive=1  AND tomobiles=1";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($waitersArr, $row10);
    }
    $rs10->free();
    $waitersArrSize = sizeof($waitersArr);
     
    $TablesArr= array();
    $sql10 = "SELECT t1.id,t1.`name` FROM `tables` t1 LEFT JOIN `posts` t2 ON t1.fk_posts=t2.id
                WHERE t1.id>1 AND t1.isactive=1 AND t2.isactive=1 AND t2.isdelivery=0 AND t2.istakeaway=0
                ORDER BY t1.`name`+1,t1.id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($TablesArr, $row10);
    }
    $rs10->free();
    $TablesArrSize = sizeof($TablesArr);
    
    
    $itemsArr = array();
    $sql10 = "SELECT  t1.id, t1.`name` , 
              (SELECT price FROM itemprices WHERE fk_items=t1.id AND fk_pricelists=1) AS itemprice , 
              t2.id AS srvordId , t2.`name` AS srvordName, 
              t3.id AS mmId 
              FROM items t1 LEFT JOIN serveorder t2 ON t1.fk_serveorder=t2.id LEFT JOIN mm t3 ON t1.fk_mm=t3.id 
              WHERE t1.id>1 AND t1.isactive=1 AND t1.isforsale=1 AND t1.isticket=0  ";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($itemsArr, $row10);
    }
    $rs10->free();
    $itemsArrSize = sizeof($itemsArr);

  
  
    
    
    
    //*********************  MAKE ORDERS *****************
    for ($o=0; $o< $NumOfOrders; $o++){
        
        
        
        $CurrwaitersIndex = rand(0,$waitersArrSize-1);
        $CurrTablesIndex = rand(0,$TablesArrSize-1);
        $currDttm = getCurrentMysqlDateTime();
        
        
        
        
        $myPostArr= array();
        
        $myPostArr[0] = array();
        
        $myPostArr[0][0] = "-1"; //accId
        $myPostArr[0][1] = $TablesArr[$CurrTablesIndex][1];   //accName
        $myPostArr[0][2] = '1';  //accStage
        $myPostArr[0][3] = $currDttm;  //accDttm
        $myPostArr[0][4] = $TablesArr[$CurrTablesIndex][0];    //TblId
        $myPostArr[0][5] = $waitersArr[$CurrwaitersIndex][0];   //chargeWaiterId
        $myPostArr[0][6] = '';  //AccTotal
        $myPostArr[0][7] = '';  //AccBal
        $myPostArr[0][8] = "1";  //CustId
        $myPostArr[0][9] = "ΠΕΛ.ΛΙΑΝΙΚΗΣ";  //CustName
        $myPostArr[0][10] = "";  //UserTypedNotes
        $myPostArr[0][11] = "0";  //UserTypedNotes
        $myPostArr[0][12] =  "0";
        $myPostArr[0][13]  = $currDttm;
        $myPostArr[0][14] = $waitersArr[$CurrwaitersIndex][1];     //chargeWaiterName
        $myPostArr[0][15] = "2";      //added 2023-08-21  
        
        $myPostArr[1] = array();
        $myPostArr[2] = array();
        $myPostArr[2][0] = "0";
        $myPostArr[2][1] = "-1";
        
        
       
        //PAYMENT
        $myPostArr[3] = array();
        $myPostArr[3][0] = [];
        $myPostArr[3][0][0] = "1";
        $myPostArr[3][0][1] = "ΜΕΤΡΗΤΑ";
        $myPostArr[3][0][2] = "0";
        $myPostArr[3][0][3] = "0";
        $myPostArr[3][0][4] = $waitersArr[$CurrwaitersIndex][0];
        $myPostArr[3][0][5] = $waitersArr[$CurrwaitersIndex][1];
        

        
        $myPostArr[4] = "NONE";
        $myPostArr[5] = "NONE";
        $myPostArr[6] = "1";  //CustId
        
        
        
        
        
        $myOrderArr = array();
        $myOrderArr[0] = "-1"; // orderId
        $myOrderArr[1] = $currDttm;  // orderDttm
        $myOrderArr[2] = '1';  // orderStage
        $myOrderArr[3] = $waitersArr[$CurrwaitersIndex][0];   // orderWaiterId
        $myOrderArr[4] = $waitersArr[$CurrwaitersIndex][1];     // orderWaiterName
        $myOrderArr[5] = "x";
        $myOrderArr[6] = "x";
        $myOrderArr[7] = array();  //orderlines
        $myOrderArr[8] = "NONE";
        $myOrderArr[9] = "1";  //CustId
        
        $currOrderTotal=0;
        
        $currNumOfOrderLines = rand($minOrdLns,$maxnOrdLns);
        for ($ordln=0; $ordln< $currNumOfOrderLines; $ordln++){
            $currOrderTotal=0;
            
            
            $CurrItemsIndex = rand(0,$itemsArrSize-1);
            
           // error_log("STRESSTEST  OL:$ordln size: $itemsArrSize    indx:$CurrItemsIndex  ",0);

            $currOrdLineArr = array() ;// Orderlines
            $currOrdLineArr[0] = "-1"; //  ordlnId
            $currOrdLineArr[1]  = $itemsArr[$CurrItemsIndex][0];  //   ordln itemId
            $currOrdLineArr[2]  =  $itemsArr[$CurrItemsIndex][1];  //ordln itemName
            $currOrdLineArr[3]  =  strval( rand(1,4) ); //  ordln qty
            $currOrdLineArr[4]  =  strval( $currOrdLineArr[3] * $itemsArr[$CurrItemsIndex][2]) ;  // ordln price
            $currOrdLineArr[5]  = "1"; // ordln stage
            $currOrdLineArr[6]  =  $itemsArr[$CurrItemsIndex][3];// ordln srvOrderId
            $currOrdLineArr[7]  =  $itemsArr[$CurrItemsIndex][4];//ordln srvOrderName
            $currOrdLineArr[8]  = "1"; //pricelistId
            $currOrdLineArr[9]  =  $itemsArr[$CurrItemsIndex][5]; //mmid                                                           
            $currOrdLineArr[10] =  array();  // Orderline Remarks
            $currOrdLineArr[11] = "0"; //  mm_mults_remarks                                 
            
            
            $currOrderTotal += floatval( $currOrdLineArr[4] );
           
            $CurrItemId = $itemsArr[$CurrItemsIndex][0]; 
            $CurrQty = $conn->real_escape_string($currOrdLineArr[3]); 
            $currNumOfRemarkLines = rand(0,$maxRemLines);
            
        
            for ($remln=0; $remln< $currNumOfRemarkLines; $remln++){
                $currItemRemarks = array();

                $sql12= "SELECT t1.id, t2.`name`, '$CurrQty' AS currqty,
                         (SELECT IFNULL(price,'0') FROM remarkprices WHERE fk_remarks=t2.id AND fk_pricelists='1') AS price,
                          t2.id AS remId  
                         FROM con_items_remarks t1 LEFT JOIN remarks t2 ON t1.fk_remarks=t2.id
                         WHERE t1.fk_items='$CurrItemId' AND t2.id IS NOT NULL";
                /*
                $DebugTxt = $conn->real_escape_string("JCOMMANDER $param   sql12:  $sql12  ");
                $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
                $conn->query($debugSql);
                */
                $rs12 = $conn->query($sql12);
                while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
                    array_push($currItemRemarks, $row12);
                }
                $rs12->free();
                
                $userRemark = array("-1","ΣΧΟΛΙΟ Νο1","1","0","1");
                array_push($currItemRemarks, $userRemark);
                $userRemark = array("-1","ΣΧΟΛΙΟ Νο2","1","0","1");
                array_push($currItemRemarks, $userRemark);
                $userRemark = array("-1","ΣΧΟΛΙΟ Νο3","1","0","1");
                array_push($currItemRemarks, $userRemark);
                
                
                try{
                $currItemRemarksSize = sizeof($currItemRemarks);
                $currItemRemarksIndex = rand(0,$currItemRemarksSize-1);
                
                
                $currRemLine = array();
                $currRemLine[0] = "-1" ;// con Id
                $currRemLine[1] = $currItemRemarks[$currItemRemarksIndex][1]; //con Name
                $currRemLine[2] = strval($CurrQty) ; // con qty
                $currRemLine[3] = strval( $CurrQty * $currItemRemarks[$currItemRemarksIndex][3] ); // con Price
                $currRemLine[4] = "1"; // con fk_RemarkMult
                $currRemLine[5] = "."; // con fk_RemarkMult NAME
                $currRemLine[6] = $currItemRemarks[$currItemRemarksIndex][4]; //con fk_Remarks ID
                $currRemLine[7] = $currItemRemarks[$currItemRemarksIndex][3];  //price of qty=1
                $currRemLine[8] ="1"; //mmid                                                         
                $currRemLine[9] ="1"; //pricemult    
                
                $currOrderTotal += floatval( $currRemLine[3] );
                
                
                // REMLINE END , PUSH TO POSITION
                array_push(($currOrdLineArr[10]), $currRemLine);
                }catch(Exception $e55) {
                   // echo 'Message: ' .$e55->getMessage();
                }
                
                /*
                //ooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooo
                $DebugTxt = $conn->real_escape_string("JCOMMANDER $param  currRemLine: ".json_encode($currRemLine));
                $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
                $conn->query($debugSql);
                //ooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooo
                */
                
            }//end for $remln
            
 
            //oRDERLINE end , PUSH TO POSITION 
            
            
            
            array_push(($myOrderArr[7]), $currOrdLineArr);
            
           
            
        }//end for $ordln   xxxxxxx
        
        /*
        //ooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooo
        $DebugTxt = $conn->real_escape_string("JCOMMANDER $param  myOrderArr: ".json_encode($myOrderArr));
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        //ooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooo
        */
        
        
        //ORDER END PUSH TO POSTITION 
        array_push(($myPostArr[1]), $myOrderArr);
        $myPostArr[3][0][2]   = strval( $currOrderTotal );

        
        
        //Only One Orde For this acc, so add to results
        array_push($resultArr, $myPostArr);
    }//End For each order  ********************************
    
    
    /*
    //ooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooo
    $DebugTxt = $conn->real_escape_string("JCOMMANDER $param  myPostArr: ".json_encode($myPostArr));
    $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    //ooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooo
    */
    
    $conn->close();
    echo json_encode($resultArr);
}











/*

function is_ajax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
}

*/




if($ok=='0'){
    //echo "ERROR!!!!";
    $resultArr =  array();
    $resultArr[0] = "NO DATA";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}





/*
 if(isset($_POST["PostData"]) ) {
 
 $obj = json_decode(stripslashes($_POST['PostData']));
 $MyJData = $obj->rec;
 $MyDebugData ="";
 
 
 
 foreach($MyJData as $MyRec) {
 
 $thisKey = $MyRec->lnkey;
 if($thisKey=="0"){
 $prevKey=$currKey;
 $currKey="0";
 // $newKey="0";
 $MyDebugData .=" key:0  ";
 $param = $MyRec->param;
 $DevSN = $MyRec->{'devsn'};
 $DevMAC = $MyRec->devmac;
 $DevPswd = $MyRec->pswd;
 }
 
 
 if($thisKey=="1"){
 $prevKey=$currKey;
 $currKey="1";
 $MyDebugData .=" key:1  ";
 $IncomingArrSize = $MyRec->ArrSize;
 for ($i=0; $i< $IncomingArrSize; $i++){
 $currInputStr = "x".strval($i);
 $inParamsArr[$i] = $MyRec->$currInputStr;
 }
 }
 }//end for
 
 $debugval0 = $inParamsArr[0];
 $debugval1 = $inParamsArr[1];
 $debugval2 = $inParamsArr[2];
 
 
 
 
 $ok= checkIfDeviceIsAllowed( $DevSN, $DevMAC, $param , $DevPswd );
 
 LogDebugData("jcommander FROM ANDROID:     param:$param    ok:$ok    Params0:$debugval0  Params1:$debugval1  Params2:$debugval2 ");
 
 }
 
 
 */








?>