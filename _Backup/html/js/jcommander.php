<?php
session_start();

$ok=0;
$CrossDomainData=0;
$lifetime=18000;


$DebugON="0";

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
   send_debug_syslogFromNonSession($DebugText);
    
    
   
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

$debugParam="NONE";
$debugParam= $_GET['debugParam'];
$debugParamPOST="NONE";
$debugParamPOST= $_POST['debugParam'];

if($debugParam=="TEST" || $debugParamPOST=="TEST" ||  $param == "TEST"){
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
    
    
    send_debug_syslogFromNonSession($TestData);
    
        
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
    $resultArr[1] = $sql10;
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
   
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];
    $usualVatId = $inParamsArr[3];
    
    $sql10 = "INSERT INTO `itemgroups` (`name`,reppr,isactive,extid,fk_vat) VALUES ('$sname','$reppr','1','-1','$usualVatId')";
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
    
  
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];
    $usualVatId = $inParamsArr[3];
    
    $sql10 = "UPDATE `itemgroups` SET `name`='$sname',reppr='$reppr',isactive='1',fk_vat='$usualVatId' WHERE id='$id'";
    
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
    
  
    
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];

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
    
    
    $sql10 = "INSERT INTO `itemcats` (`name`,reppr,fk_itemgroups,btncolor,fk_vat,autoremarks) VALUES ('$sname','$reppr','$gId','$color','$ValtId','$AutoRemarksOn')";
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
    
    $sql10 = "UPDATE `itemcats` SET `name`='$sname',reppr='$reppr',fk_itemgroups='$gId',btncolor='$color',isactive='1',fk_vat='$ValtId', autoremarks='$AutoRemarksOn' WHERE id='$id'";
    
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
    if($itname2==""){$itname2=$itname;}
    if($itname2==""){$itname2=$itname;}
    
    $sql10 = "INSERT INTO `items` (`name`,name2,fk_itemcats,fk_serveorder,reppr,erpcode,longname,btncolor) VALUES 
               ('$itname','$itname2','$catid','$srvpr','$reppr','$erpcode','$itemnotes','$color')";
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
        $sql20 = "INSERT INTO itemprices(fk_items,fk_pricelists,price) VALUES ('$newItemId','$currPriceListId','0')";
        $conn->query($sql20);
        
    }
    
    //$sql20 = "INSERT INTO itemprices(fk_items,fk_pricelists,price) VALUES ('$newItemId','1','0')";
    //$conn->query($sql20);
    
    $sql30 = "INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$newItemId','2')";
    $conn->query($sql30);
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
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
    if($itname2==""){$itname2=$itname;}
    $sql10 = "UPDATE `items` SET `name`='$itname' ,name2='$itname2' ,fk_itemcats='$catid' ,fk_serveorder='$srvpr' ,reppr='$reppr' ,erpcode='$erpcode' ,
                longname='$itemnotes' ,btncolor='$color' ,isactive='1' WHERE id='$id'";  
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
        $sql20="SELECT id,price FROM itemprices WHERE fk_pricelists='$currPriceListId' AND fk_items='$id'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $currPriceListHasAPrice=1;
        }
        $rs20->free();
        
        if($currPriceListHasAPrice==0){
            $sql22 = "INSERT INTO itemprices(fk_items,fk_pricelists,price) VALUES ('$id','$currPriceListId','0')";
            $conn->query($sql22);
        }
        
        
    }
    
    
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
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
    if($itname2==""){$itname2=$itname;}
    if($itname2==""){$itname2=$itname;}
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
    
    $OriginalId= $conn->real_escape_string($inParamsArr[10]);
    
    
    if($itname2==""){$itname2=$itname;}
    if($itname2==""){$itname2=$itname;}
    
    
    
    
    $sql10 = "INSERT INTO `items` (`name`,name2,fk_itemcats,fk_serveorder,reppr,erpcode,longname,btncolor) VALUES
               ('$itname','$itname2','$catid','$srvpr','$reppr','$erpcode','$itemnotes','$color')";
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
    
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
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
    
    $sql10 = "INSERT INTO `remarks` (`name`,name2, reppr, erpcode, fk_remarkcats)  VALUES ('$rname','$name2','$reppr','$erpcode','$remcatId')";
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
        $conn->query($sql20);
        
    }
     
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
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
    
    
    $sql10 = "UPDATE `remarks` SET `name`='$rname',name2='$name2', reppr='$reppr', erpcode='$erpcode', fk_remarkcats='$remcatId', isactive='1' WHERE id='$id'";
    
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
    $resultArr[2] = $sql10;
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
    
    
    $sql10 = "UPDATE `remarks` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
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
   
    
    if($DebugON=="1"){
        $DebugTxt =  $conn->real_escape_string("jresponder 214_10  sql10".$sql10);
        error_log($DebugTxt,0);
        $DebugTxt =  $conn->real_escape_string("jresponder 214_10  sql20".$sql20);
        error_log($DebugTxt,0);
        $DebugTxt =  $conn->real_escape_string("jresponder 214_10  ArrSizeRem:$ArrSizeRem"  );
        error_log($DebugTxt,0);
        
    }
    
    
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
    $sql10 = "SELECT id,`name` FROM view_items WHERE gId LIKE '$groupFLT' AND catId LIKE '$catFLT' AND id LIKE '$itemFLT' AND id>1";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($SelItemsIdsArr, $row10[0]);
    }
    $rs10->free();
    
    $ArrSizeRem = sizeof($SelRemIdsArr);
    $ArrSizeItems = sizeof($SelItemsIdsArr);
    for ($r=0; $r< $ArrSizeRem; $r++){
        $currRemId = $SelRemIdsArr[$r];
        for ($t=0; $t< $ArrSizeItems; $t++){
            $currItemId = $SelItemsIdsArr[$t];
            $sql20 = "DELETE FROM con_items_remarks WHERE fk_items='$currItemId' AND fk_remarks='$currRemId'";
            $conn->query($sql20);
        }//end for t
    }//end for r
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $ArrSizeRem;
    $resultArr[4] = $ArrSizeItems;
    $resultArr[5] = $sql20;
    echo json_encode($resultArr);
}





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
    $resultArr[2] = $sql10;
    $resultArr[3] = $ArrSizeRem;
    $resultArr[4] = $ArrSizeItems;
    $resultArr[5] = $sql20;
    echo json_encode($resultArr);
}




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
    $resultArr[2] = $sql10;
    $resultArr[3] = $ArrSizeRem;
    $resultArr[4] = $ArrSizeItems;
    $resultArr[5] = $sql20;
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

        
        
        if($DebugON=="1"){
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
    
    
    
    
    
    if($DebugON=="1"){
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
    
    //$currDttm = getCurrentMysqlDateTime();

    $ArrSize = sizeof($inParamsArr);
    
  //  $DebugStr = "jcommander 222_10  BEGIN  ArrSize:$ArrSize ";
   // send_debug_syslogFromNonSession($DebugStr,7);  
    
    
    
    
    for ($i=0; $i< $ArrSize; $i++){
        $currConId = $conn->real_escape_string($inParamsArr[$i][0]);
        $currItemId = $conn->real_escape_string($inParamsArr[$i][1]);
        $currPrListId = $conn->real_escape_string($inParamsArr[$i][2]);
        $currPrice = $conn->real_escape_string($inParamsArr[$i][3]);
        $currVatId = $conn->real_escape_string($inParamsArr[$i][4]);  
        
        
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
                $currItemId="-1";
            }
            
            
            
            
            $sql10 = "UPDATE itemprices SET fk_items='$currItemId', fk_pricelists='$currPrListId', fk_vat='$currVatId',price='$currPrice' WHERE id='$currConId'";
            
            if($currConId=="-1"){
                $sql10="INSERT INTO itemprices (fk_items,fk_pricelists,fk_vat,price) VALUES ('$currItemId','$currPrListId','$currVatId','$currPrice')";
            }
            
            /*
            
            if($currItemId=="812"){
                $DebugStr = "jcommander 222_10  sql100:  $sql100";
                send_debug_syslogFromNonSession($DebugStr,7);
                
                $DebugStr = "jcommander 222_10 currNumOfRows:$currNumOfRows rec: $i of $ArrSize  sql10:  $sql10";
                send_debug_syslogFromNonSession($DebugStr,7);
            }
            */
            
            $conn->query($sql10);
            
            
        }
        catch (Exception $e) {
            $errorMsg = $e->getMessage();
            $DebugStr = "jcommander 222_10 sql10:$sql10   PHP PROBLEM: $errorMsg";
            send_debug_syslogFromNonSession($DebugStr,7);
        }
        
        
    }
    
    
   
    
    
      
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $inParamsArr;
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
        
        $sql10 = "UPDATE remarkprices SET fk_remarks='$currRemId', fk_pricelists='$currPrListId', price='$currPrice' WHERE id='$currConId'";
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
    $doy = $conn->real_escape_string($inParamsArr[0]);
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
    $phonesArr =  $inParamsArr[14];
    $toMobiles =$conn->real_escape_string($inParamsArr[15]);
    
    $extId =$conn->real_escape_string($inParamsArr[16]);
    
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
    send_debug_syslogFromNonSession($DebugText,7);
    
    $sql10 = "INSERT INTO `customers` (`name`,remarks,fk_customertypes,person,profession,address,`area`,city,afm,doy,deliveryremarks,floor,ringname,tomobiles,extId) VALUES 
            ('$cname','$remarks','$ctype','$contact','$profession','$address','$area','$city','$afm','$doy','$deliverynotes','$floor','$ringname','$toMobiles','$extId')";
    $conn->query($sql10);
    $newCustomerId = $conn->insert_id;
    
   
    //$phonesArr
    $newPhoneIds = array();
    $PhonesArrSize = sizeof($phonesArr);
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
    $doy = $conn->real_escape_string($inParamsArr[0]);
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
    $phonesArr =  $inParamsArr[14];
    $toMobiles = $conn->real_escape_string($inParamsArr[15]);
    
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
   // send_debug_syslogFromNonSession($DebugText,7);
    
  
    $sql10 = "";
    if($CrossDomainData==1){
        
        $sql10 = "UPDATE customers SET  `name`='$cname' ,remarks='$remarks',fk_customertypes='$ctype', isactive='1' ,
            person='$contact',profession='$profession',address='$address',`area`='$area',city='$city',afm='$afm',doy='$doy',
             deliveryremarks='$deliverynotes',floor='$floor',ringname='$ringname' , tomobiles='$toMobiles'
         WHERE extId='$id';";
        
      
        
        
        $conn->query($sql10);
        $RowsAffected = $conn->affected_rows;
        $DebugText = "jcommander 300_20 at  $serverIP CrossDomainData| RowsAffected:$RowsAffected   | sql10:$sql10  ";
        send_debug_syslogFromNonSession($DebugText,7);
        
        if($RowsAffected == 0){
          //  $DebugText = "jcommander 300_20 at  $serverIP | cname:$cname  | extId:$extId  EditedCustomerDoesNotExist! ";
          //  send_debug_syslogFromNonSession($DebugText,7);
            
            $sql12 = "INSERT INTO `customers` (`name`,remarks,fk_customertypes,person,profession,address,`area`,city,afm,doy,deliveryremarks,floor,ringname,tomobiles,extId) VALUES
            ('$cname','$remarks','$ctype','$contact','$profession','$address','$area','$city','$afm','$doy','$deliverynotes','$floor','$ringname','$toMobiles','$id')";
         
           // $DebugText = "jcommander 300_20 at  $serverIP  CrossDomainData| sql12:$sql12  ";
           // send_debug_syslogFromNonSession($DebugText,7);
            
            $conn->query($sql12);
            //$newCustomerId = $conn->insert_id;
            
    
        }
        
    }else{
        $sql10 = "UPDATE customers SET  `name`='$cname' ,remarks='$remarks',fk_customertypes='$ctype', isactive='1' ,
            person='$contact',profession='$profession',address='$address',`area`='$area',city='$city',afm='$afm',doy='$doy',
             deliveryremarks='$deliverynotes',floor='$floor',ringname='$ringname' , tomobiles='$toMobiles'
         WHERE id='$id';";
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
    $sql10 = "UPDATE `customers` SET isactive='0' WHERE id='$id'";
    if($CrossDomainData==1){
       $sql10 = "UPDATE `customers` SET isactive='0' WHERE extId='$id'";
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
                $outText  .= LeftStringToWidth($inPrintArr[$n][2][$d][0],18);
                $outText  .= RightStringToWidth($inPrintArr[$n][2][$d][1],11);
                $outText  .= RightStringToWidth($inPrintArr[$n][2][$d][2],11)."\n";
                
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
    
    
    $conn->close();
    
    
    
    /*
    usleep(300);
    if($address!="" && $address!="0.0.0.0"){
        //LogDebugData("___PARAST PRINT TCP SOCKET GO ".$address."   ".$port);
        try {
            
            
            $fp=pfsockopen($address,$port,$errno, $errstr, 15);
            stream_set_timeout($fp, 30);
            if (!$fp) {
                LogDebugData("PARAST PRINT TCP SOCKET ERROR ".$errstr);
            }else{
                fputs($fp,$newStr4);
            }
            fclose($fp);
                 
        } catch (Exception $e) {
            // $debugTxt = "SOCKET PROBLEM_>   ".$e->getMessage() . "\n";
            LogDebugData("ZPRINT TCP SOCKET PROBLEM ".$e->getMessage());
        }
    }
    */
    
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
    
    
    
    if($sname=="DROGGITIS_DEMO" || $SerialNum==""){
        $okToGo=0;
    }else{
        $newLocalKEY = generateNewKEYforApp();
    }
    
    
    $isSNValid = "0";
    $isSNValid = checkIfSeriaNumIsValid($SerialNum);
    if($isSNValid == "0"){
        $okToGo=0;
    }
    
    
    if(CheckIfMainSNFirstPartIsValid=="0"){
        $okToGo=0;
    }
    
    //send_debug_syslogFromNonSession("jcommander 905_10  okToGo: $okToGo  SN:$SerialNum   newLocalKEY:$newLocalKEY  validSN: $isSNValid");
    
    
    
    
    if($okToGo==1){
        
        $sql10 = "UPDATE licences SET `name`='$sname', serialnum='$SerialNum', currkey='$newLocalKEY',activationkey='NONE',
                dttm='$currDttm',limitdttm='$newLimitDttm',isok=0, actvaa='0' WHERE id=1";
        
        //send_debug_syslogFromNonSession("jcommander 905_10  sql10:$sql10");
        
        $conn->query($sql10);
        
        $sql20 = "UPDATE generalparams SET value='$sname' WHERE `param`='CUSTOMER'";
        $conn->query($sql20);
        
        $sql20 = "UPDATE generalparams SET value='$sname' WHERE `param`='LOGO_LINE_1'";
        $conn->query($sql20);
        
        
        
        $sql30 = "DELETE FROM licences WHERE id>1";
        $conn->query($sql30);
        
        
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
        
        
        //send_debug_syslogFromNonSession("jcommander 905_10  Val_Sn:$Val_Sn    Val_AppKEY:$Val_AppKEY   Val_ActivKEY:$Val_ActivKEY  Val_LimitDt:$Val_LimitDt   Val_ActivSRV:$Val_ActivSRV");
        
        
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
    
    //send_debug_syslogFromNonSession("jcommander  905_60  GO!!!!! ===========================================" );
    
    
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
        $JsonStrResult2 = trim($JsonStrResult);
        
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
    
    $DebugON="0";
    
    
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
        
        
        
        
        
        if($DebugON=="1"){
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
        
        
        if($DebugON=="1"){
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
        // send_debug_syslogFromNonSession("jcommander 905_10  Val_Sn:$Val_Sn    Val_AppKEY:$Val_AppKEY   Val_ActivKEY:$Val_ActivKEY  Val_LimitDt:$Val_LimitDt   Val_ActivSRV:$Val_ActivSRV");
        
        
        if($DebugON=="1"){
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
       
    
    $sql10 = "INSERT INTO printers (`name`,ip,`port`,is_parast) VALUES ('$sname','$ip','$port','$isParast')";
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
    
    
    $sql10 = "UPDATE printers SET `name`='$sname', ip='$ip', `port`='$port', isactive='1', is_parast='$isParast'  WHERE id='$id' AND id >1";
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
    $sql10 = "SELECT id,`name` FROM view_items where isactive=1 AND catActive=1 AND gActive=1 AND id LIKE '$itemFLT' AND catId LIKE '$itemcatFLT' AND gId LIKE '$itemgroupFLT' ";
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
    
    
    $itemsArr =  array();
    $sql10 = "SELECT id,`name` FROM view_items where isactive=1 AND catActive=1 AND gActive=1 AND id LIKE '$itemFLT' AND catId LIKE '$itemcatFLT' AND gId LIKE '$itemgroupFLT' ";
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
                $sql100 = "DELETE FROM con_kitchenprinters WHERE fk_items='$currItemId' AND fk_posts='$currPostId' AND fk_printers='$currPrinterId' ";                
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
    $sql10 = "SELECT id,`name` FROM view_items where isactive=1 AND catActive=1 AND gActive=1 AND id LIKE '$itemFLT' AND catId LIKE '$itemcatFLT' AND gId LIKE '$itemgroupFLT' ";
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
    $sql10 = "SELECT id,`name` FROM view_items where isactive=1 AND catActive=1 AND gActive=1 AND id LIKE '$itemFLT' AND catId LIKE '$itemcatFLT' AND gId LIKE '$itemgroupFLT' ";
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
    $sql14 = "SELECT id,`name` FROM posts where isactive=1 AND id LIKE '$printerFLT'";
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
                $sql100 = "DELETE FROM con_parastprinters WHERE fk_parseires='$currSeiraId' AND fk_posts='$currPostId' AND fk_printers='$currPrinterId'";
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
    $sql10 = "UPDATE `posts` SET `name`='$sname',isdelivery='$delivery',istakeaway='$takeaway',reppr='$reppr',fk_pargroups='$pargroupid',isactive='1' WHERE id='$id' AND id>3";
    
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
    
    $isonetable=1;
    if($uptoTblNum>0 && $uptoTblNum>$sname){$isonetable=0;}
    
    if($isonetable==1){
    $sql10 = "INSERT INTO `tables` (`name`,fk_posts) VALUES ('$sname','$postid')";
    $conn->query($sql10);
    }
    
    if($isonetable==0){
        for ($i=$sname; $i<= $uptoTblNum; $i++){
            $sql10 = "INSERT INTO `tables` (`name`,fk_posts) VALUES ('$i','$postid')";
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
    
    $sql10 = "UPDATE `tables` SET `name`='$sname',fk_posts='$postid', isactive='1' WHERE id='$id' AND id>3";
    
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
    $sql10="UPDATE waiters SET `name`='$name',uname='$uname',pswd='$pswd',erpcode='$erpcode',fk_posts='$postid' , isactive='1', tomobiles='$tomobiles' WHERE id='$id' AND id>1";
  
    $conn->query($sql10);
    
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
    $sql10="UPDATE waiters SET  isactive='0' WHERE id='$id' AND id>1";
    
    $conn->query($sql10);
    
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
        // send_debug_syslogFromNonSession($DebugText,7);
        
        
        
        $conn->query($sql10);
    
        
    }
    
    
   // $serverIP = $_SERVER["SERVER_ADDR"];
   // $DebugText = "jcommander 300_10 at  $serverIP | cname:$cname  | extId:$extId ";
   // send_debug_syslogFromNonSession($DebugText,7);
    
   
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
        // send_debug_syslogFromNonSession($DebugText,7);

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
    send_debug_syslogFromNonSession($DebugText);
    
    
    for ($i=0; $i< $ArrSize; $i++){
        $currId = $inParamsArr[$i];
        $currId = $conn->real_escape_string($currId);
        
        
        $sql10 = "SELECT id, bodypost,tblname FROM ihost_log WHERE id=$currId ";
        
        
        //$DebugText = "jcommander_924_100_iHost OK  at $serverIP   sql10: $sql10  ";
       // send_debug_syslogFromNonSession($DebugText);
        
        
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
            send_debug_syslogFromNonSession($DebugText);
            
        }else{
            $DebugText = "jdatain FROM iHost OK  at $serverIP   result: $result   ";
            send_debug_syslogFromNonSession($DebugText);
            
            
            $phpResultArr = array();
            $phpResultArr = json_decode($result);
            
            $currStatus = $phpResultArr->Status;
            $currErrorCode = $phpResultArr->ErrorCode;
            $currErrorDescription =  $phpResultArr->ErrorDescription;
            
            if (is_null($currErrorCode) && $currStatus=="true"){$currErrorCode="OK";}
            if (is_null($currErrorDescription) && $currStatus=="true"){$currErrorDescription="OK";}
            
            $DebugText = "jcommander_924_100_iHost OK  at $serverIP   currStatus: $currStatus   iHostErrorCode:$currErrorCode  iHostErrorDescription:$currErrorDescription ";
            send_debug_syslogFromNonSession($DebugText);
            
            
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
        send_debug_syslogFromNonSession($DebugText);
        
        
        $conn->query($sql20);
    }
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}




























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