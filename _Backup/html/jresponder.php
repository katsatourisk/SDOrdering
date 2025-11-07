<?php
session_start();
//mHeaders.put("Content-Type", "application/json");
header('Content-Type: application/json');
$ok=0;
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
require_once 'HTTP/Request2.php';






$DebugON="1";
$debugParam = "320_20";






$param = "NONE";
$inRawData="";
$inParamsArr = array();
$resultArr =  array();




$mypost = file_get_contents('php://input');
//LogDebugData("POSTED DATA :  $mypost");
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
    }
    
    if (!is_ajax()) {
        $ok=0;
    }
    
}


$RequestServed = 0;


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
    
    
    //$ok= checkIfDeviceIsAllowed( $DevSN, $DevMAC, $param , $DevPswd );
    $checkArr = array();
    $checkArr = checkIfDeviceIsAllowed( $DevSN, $DevMAC, $param , $DevPswd );
    $ok = $checkArr[0];
    $LogSrv_Host =  $checkArr[1];
    $LogSrv_Prt =  $checkArr[2]; 
    
     // LogDebugData("JRESPONDER OK:$ok   LOGHOST:  $LogSrv_Host   LOGPORT:$LogSrv_Prt");
    
    //LogDebugData("jresponder param:$param   PostData:  $MyDebugData        ok:$ok");
    $DebugText = "VOLLEY TO jresponder param:$param   PostData:  $MyDebugData        ok:$ok";
    //send_debug_syslog($DebugText);
    //send_debug_syslogFromOuterScripts($DebugText,7,$LogSrv_Host,$LogSrv_Prt);
}







$debugParamIN="NONE";
$debugParamIN= $_GET['debugParam'];
if($debugParamIN=="TEST"){
    $ok=1;
    $param = "100_10_004";
    $inParamsArr[0]="-1";
   // $inParamsArr[1]="1320";
    $inParamsArr[1]= $_GET['accId'];
    $inParamsArr[2]="2";      
}
if($debugParamIN=="TEST2"){
    $ok=1;
    $param = "150_00";
    $inParamsArr[0]="-1";
    $inParamsArr[1]="-1";
    $inParamsArr[2]="1";
}






if ($ok == 1 && $param == "0010"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $currDttm = getCurrentMysqlDateTime();
    
    $NeedToValidate="0";
    $NeedToValidateinDays="999";
    
    
    $ValidateFileName = "exportfiles/RSystemVal.dat";
    $myfile = fopen($ValidateFileName, "r");
    
    $ValEndDataString = "END_DATA";
    
    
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
        $ValEndDataString = fgets($myfile);
        fclose($myfile);
    }catch (Exception $e) {
        $errorMsg = $e->getMessage();
        $DebugStr = "jresponder $param   PHP PROBLEM: $errorMsg";
        
        
        if($DebugON=="1"  && $debugParam==$param){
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
    
    
    //Init DO NOT LOCK VALUES
    $DoLock = "0";
    $DaysUntilValidationLimit="100";
    $NeedToValidate="0";
    //$Val_ActivSRV="167.71.248.187/swcontrol";
    //$Val_MaxMobLicences = "5";
    //$Val_EmergencyActivExtensions="0";
    ////send_debug_syslogFromNonSession("jresponder 0010  Val_Sn:$Val_Sn    Val_AppKEY:$Val_AppKEY   Val_ActivKEY:$Val_ActivKEY  Val_LimitDt:$Val_LimitDt   Val_ActivSRV:$Val_ActivSRV");
    
    
    
    if($ValEndDataString!="DROGGITISOFFICEINSTALLATION"){
        $sql15 = "UPDATE licences SET limitdttm='$Val_LimitDt' WHERE id=1;";
        $conn->query($sql15);
        
        if($Val_Sn=="" || $Val_Sn==""){$NeedToValidate="1";}
        

        $myClientLogo ="";
        $sql20 = "SELECT id,`param`,`value` FROM generalparams WHERE `param`='LOGO_LINE_1' OR `param`='LOGO_LINE_2' ORDER BY `param`";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $myClientLogo .= $row20[2];
        }
        $rs20->free();
        
        
        
        $myNumOfAccounts = "0";
        $sql50 = "SELECT count(id) FROM accounts;";
        $rs50 = $conn->query($sql50);
        while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
            $myNumOfAccounts = $row50[0];
        }
        $rs50->free();
        if($myNumOfAccounts>50 && $Val_Sn=="RSTW-0000000000"){$NeedToValidate="1";}
        
        
        
        $MyNumOfItems = "0";
        $sql52 = "SELECT count(id) FROM items WHERE isactive='1';";
        $rs52 = $conn->query($sql52);
        while ($row52 = $rs52->fetch_array(MYSQLI_NUM)) {
            $MyNumOfItems = $row52[0];
        }
        $rs52->free();
        if($MyNumOfItems>90  && $Val_Sn=="RSTW-0000000000"){$NeedToValidate="1";}
        
        
        
        
        $DaysFromLastValidation="999";
        $sql58= "SELECT DATEDIFF('$currDttm', '$Val_Dt');";
        
        
        
        if($DebugON=="1"  && $debugParam==$param){
            //$currDttm = getCurrentMysqlDateTime();
            $DebugTxt = $conn->real_escape_string("jresponder $param  sql58:$sql58");
            $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
        
        $rs58 = $conn->query($sql58);
        while ($row58 = $rs58->fetch_array(MYSQLI_NUM)) {
            $DaysFromLastValidation = $row58[0];
        }
        $rs58->free();
        if($DaysFromLastValidation>180){$NeedToValidate="1";}
        
        
        
        $DaysUntilValidationLimit="999";
        $sql59= "SELECT DATEDIFF('$Val_LimitDt', '$currDttm');";
        
        /*
        if($DebugON=="1"  && $debugParam==$param){
            //$currDttm = getCurrentMysqlDateTime();
            $DebugTxt = $conn->real_escape_string("jresponder $param  sql59:$sql59");
            $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
        */
        $rs59 = $conn->query($sql59);
        while ($row59 = $rs59->fetch_array(MYSQLI_NUM)) {
            $DaysUntilValidationLimit = $row59[0];
        }
        $rs59->free();
        
        
        $DoLock = "0";
        if($DaysFromLastValidation > 365){$DoLock = "1";}
        if($DaysUntilValidationLimit < 0){$DoLock = "1";}
        
        

        $myUserIP =$_SERVER['REMOTE_ADDR'];
        
        
        $FoundMobileLicences = "0";
        $sql60 = "SELECT count(id),IFNULL(max(id),'0') FROM licences WHERE id>1 AND isactive=1 ";
        $rs60 = $conn->query($sql60);
        while ($row60 = $rs60->fetch_array(MYSQLI_NUM)) {
            $FoundMobileLicences = $row60[0];
        }
        $rs60->free();
        
        if($FoundMobileLicences>$Val_MaxMobLicences){
            $NeedToValidate = "1";
        }
        
        
     
        
        
    }//end  if($ValEndDataString!="DROGGITISOFFICEINSTALLATION"){
  
    
  
    //if($myClientLogo ==""){$myClientLogo ="NONE";}
    //if($myClientLogo!=$Val_Logo){$NeedToValidate="1";}
    
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = $conn->real_escape_string("param: $param    Val_Client:$Val_Client  Val_Sn:$Val_Sn  NeedToValidate:$NeedToValidate   DoLock:$DoLock  DaysFromLastValidation:$DaysFromLastValidation  DaysUntilValidationLimit:$DaysUntilValidationLimit     FoundMobileLicences:$FoundMobileLicences ");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    if($NeedToValidate=="1" && $DaysUntilValidationLimit>15 && $ValEndDataString!="DROGGITISOFFICEINSTALLATION"){
        
        // $currDttm = getCurrentMysqlDateTime();
        $NewLimitDate = getDatePlus15Days($currDttm);
        
        $myfile = fopen($ValidateFileName, "w");
        $txt = $Val_Sn."\n";
        fwrite($myfile, $txt);
        
        $txt = $Val_AppKEY."\n";
        fwrite($myfile, $txt);
        
        $txt = $Val_ActivKEY."\n";
        fwrite($myfile, $txt);
        
        $txt = $Val_Client."\n";
        fwrite($myfile, $txt);
        
        $txt = $Val_Dt."\n";
        fwrite($myfile, $txt);
        
        $txt = $NewLimitDate."\n";
        fwrite($myfile, $txt);
        
        
        $txt = $Val_Logo."\n";
        fwrite($myfile, $txt);
        
        
        $txt = $Val_ActivSRV."\n";
        fwrite($myfile, $txt);
        
        $txt = $Val_MaxMobLicences."\n";
        fwrite($myfile, $txt);
        
        
        $txt = $Val_ActvAA."\n";
        fwrite($myfile, $txt);
        
        $txt = $Val_EmergencyActivExtensions."\n";
        fwrite($myfile, $txt);
        
        
        $txt = "END_DATA"."\n";
        fwrite($myfile, $txt);
        
        fclose($myfile);
    }
    
    
    
    
    $resultArr=array();
    $resultArr[0] = $Val_Sn;
    $resultArr[1] = $DoLock  ;
    $resultArr[2] = $DaysUntilValidationLimit;
    $resultArr[3] = $NeedToValidate;
    $resultArr[4] = $Val_ActivSRV ;
    $resultArr[5] = $Val_MaxMobLicences;
    $resultArr[6] = $Val_EmergencyActivExtensions;
    $resultArr[7] = "1";
    if($ValEndDataString=="DROGGITISOFFICEINSTALLATION"){
        $resultArr[7] = "0";
    }
    
    
    
    $conn->close(); 
    $RequestServed = 1;  
    echo json_encode($resultArr);
}























if ($ok == 1 && $param == "001_10"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM serveorder ORDER BY reppr,`name`,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}
    







if ($ok == 1 && $param == "001_20"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    if($inParamsArr[2]=="DELIVERY"){
        
        
    }
    
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM pricelists WHERE isactive=1 ORDER BY isfirst DESC,id;";
    if($inParamsArr[2]=="DELIVERY"){   $sql10="SELECT id,`name` FROM pricelists WHERE isactive=1 ORDER BY isdelivery DESC, isfirst DESC,id";   }
    if($inParamsArr[2]=="TAKEAWAY"){   $sql10="SELECT id,`name` FROM pricelists WHERE isactive=1 ORDER BY istakeaway DESC, isfirst DESC,id";   }
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}





if ($ok == 1 && $param == "001_30"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $currUserId = $inParamsArr[1];
    if($currUserId==""){$currUserId="1";}
    $currWaiterLFT = "%";
    
    $sql10 = "SELECT id,`name`,fk_waiters FROM users WHERE id='$currUserId'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currWaiterLFT = $row10[2];
    }
    $rs10->free();
    
    if($currWaiterLFT=="1"){$currWaiterLFT="%";}
    
    $resultArr =  array();
    $sql20="SELECT id,`name` FROM waiters WHERE isactive=1 AND id LIKE '$currWaiterLFT' AND id>1 ORDER BY `id`;";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row20);
    }
    $rs20->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}






if ($ok == 1 && $param == "001_30_Delivery"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $currUserId = $inParamsArr[1];
    if($currUserId==""){$currUserId="1";}
    $currWaiterLFT = "%";
    
    $sql10 = "SELECT id,`name`,fk_waiters FROM users WHERE id='$currUserId'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currWaiterLFT = $row10[2];
    }
    $rs10->free();
    
    if($currWaiterLFT=="1"){$currWaiterLFT="%";}
    
    $resultArr =  array();
    $sql20="SELECT id,`name` FROM waiters WHERE isactive=1 AND isdeliveryboy='1' AND id LIKE '$currWaiterLFT' AND id>1 ORDER BY `id`;";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row20);
    }
    $rs20->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}





if ($ok == 1 && $param == "001_50"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $currUserId = $inParamsArr[1];
    if($currUserId==""){$currUserId="1";}
    $currGroupFilter = "%";
        
    $sql10 = "SELECT id,`name`,groupfilter FROM users WHERE id='$currUserId'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currGroupFilter = $row10[2];
    }
    $rs10->free();
    
    if($currGroupFilter==""){$currWaiterLFT="%";}
    
    
    
    $resultArr =  array();
    $sql20="SELECT id,`name` FROM itemgroups WHERE isactive=1 AND id LIKE '$currGroupFilter' AND id>1 ORDER BY reppr,`name`;";
    if($currGroupFilter!='%'){     
        $sql20="SELECT id,`name` FROM itemgroups WHERE isactive=1 AND id IN ('$currGroupFilter') AND id>1 ORDER BY reppr,`name`;"; 
    }
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row20);
    }
    $rs20->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}





if ($ok == 1 && $param == "001_52"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $selGroupId = $inParamsArr[1];
    if($selGroupId==""){$selGroupId="-1";}
      
    $resultArr =  array();
    $sql10="SELECT id,`name`,IFNULL(btncolor,'#eeeeec') FROM itemcats WHERE isactive=1 AND fk_itemgroups='$selGroupId' AND id>1 ORDER BY reppr,`name`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}







if ($ok == 1 && $param == "001_54"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    /*
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    */
    $selCatId = $inParamsArr[1];
    $PriceListId = $inParamsArr[2];
    if($selCatId==""){$selCatId="-1";}
    if($PriceListId==""){$PriceListId="1";}
     
    $resultArr =  array();
    
    $sql10 = "SELECT t1.id, t1.`name`, IFNULL(t1.btncolor,'#eeeeec'), t1.portions, t1.fk_serveorder, IFNULL(t2.price,'0'), t1.isforsale , t3.autoremarks ,
                   t4.id AS mmId , t4.multsremarks AS  mmMultsRemarks   
            FROM items t1 LEFT JOIN itemprices t2 ON (t1.id=t2.fk_items AND t2.fk_pricelists='$PriceListId') LEFT JOIN itemcats t3 ON t1.fk_itemcats=t3.id  
                LEFT JOIN mm t4 ON t1.fk_mm=t4.id  
            WHERE t1.isactive=1 AND t1.fk_itemcats='$selCatId' AND t1.id>1 
            ORDER BY t1.reppr,t1.`name`;   ";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
  
    
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}



//******************************************

/*
 * 

SALES1_DETAIL_ARRAY[1][x][7]  array() // Orderlines
SALES1_DETAIL_ARRAY[1][x][7][ol][0]   ordlnId
SALES1_DETAIL_ARRAY[1][x][7][ol][1]   ordln itemId
SALES1_DETAIL_ARRAY[1][x][7][ol][2]   ordln itemName
SALES1_DETAIL_ARRAY[1][x][7][ol][3]   ordln qty
SALES1_DETAIL_ARRAY[1][x][7][ol][4]   ordln price
SALES1_DETAIL_ARRAY[1][x][7][ol][5]   ordln stage
SALES1_DETAIL_ARRAY[1][x][7][ol][6]   ordln srvOrderId
SALES1_DETAIL_ARRAY[1][x][7][ol][7]   ordln srvOrderName
SALES1_DETAIL_ARRAY[1][x][7][ol][8]   pricelist Id
SALES1_DETAIL_ARRAY[1][x][7][ol][9]   NULL
SALES1_DETAIL_ARRAY[1][x][7][ol][10]   array() // Orderline Remarks

SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][0]  con Id
SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][1]  con Name
SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][2]  con qty
SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][3]  con Price
SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][4]  con fk_RemarkMult
SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][5]  con fk_RemarkMult NAME
SALES1_DETAIL_ARRAY[1][x][7][ol][10][r][6]  con fk_Remarks ID
 */




if ($ok == 1 && $param == "001_60"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
     
    $CustomerId = $conn->real_escape_string($inParamsArr[1]);
    if($CustomerId==""){$CustomerId="-1";}
   
    $TodayBeginDttm = getTodayBeginDttm();
    // $currDttm = getCurrentMysqlDateTime();
    
    
    //$DebugON="0";
    
    $LastCustAccountId = "-1";
    $sql10 = "SELECT id,`name` FROM accounts WHERE fk_customers='$CustomerId' ORDER BY dttm DESC LIMIT 1";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $LastCustAccountId = $row10[0];
    }
    $rs10->free();
    
    $resultArr =  array();
    //                   0        1            2         3      4           5           6                7           8
    $sql20 = "SELECT t1.id, t1.fk_items, t2.`name`, t1.qty,  t1.price, t1.stage, t1.fk_serveorder, t3.`name`, t1.fk_pricelists, ''        
              FROM orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id LEFT JOIN serveorder t3 ON t1.fk_serveorder = t3.id 
                LEFT JOIN orders t4 ON t1.fk_orders=t4.id LEFT JOIN accounts t5 ON t4.fk_accounts=t5.id  
              WHERE t5.id='$LastCustAccountId'";
    
    /*
    if($DebugON=="1" && $debugParam==$param){
        $DebugTxt = "JResponder   param:$param  sql20:$sql20       ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    */
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $row20[10] = array();
        array_push($resultArr, $row20);
    }
    $rs20->free();
    
    $resultArrSize =  sizeof($resultArr);
    for ($ord=0; $ord< $resultArrSize; $ord++){
        $currOrderLineId = $resultArr[$ord][0];
        //                   0       1        2       3                4                    5             6
        $sql30 = "SELECT t1.id,t1.`name`, t1.qty, t1.price, t2.id AS multId, t2.`name` AS multName, t1.fk_remarks
                FROM con_ol_remarks t1 LEFT JOIN remarkmults t2 ON t1.fk_remarkmults=t2.id WHERE t1.fk_orderlines = '$currOrderLineId' ";
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            array_push( ($resultArr[$ord][10]), $row30);
        }
        $rs30->free();      
    }//end for ord
    
    
    for ($ord=0; $ord< $resultArrSize; $ord++){
        $currOrderLineId = $resultArr[$ord][0];
        $currItemId =  $resultArr[$ord][1];
        $currPriceListId =  $resultArr[$ord][8];
        
        $sql40="SELECT id,IFNULL(price,'0') from itemprices where fk_pricelists='$currPriceListId' AND fk_items='$currItemId'";
        $rs40 = $conn->query($sql40);
        while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
            $NewItemLnPrice = $resultArr[$ord][3]  * $row40[1];
            $resultArr[$ord][4] = number_format($NewItemLnPrice, 2);
        }
        $rs40->free();
        
        $OlRemarkstArrSize =  sizeof($resultArr[$ord][10]);
        for ($remln=0; $remln< $OlRemarkstArrSize; $remln++){
            $currRemarkId = $resultArr[$ord][10][$remln][6];
            $currRemarkMultId = $resultArr[$ord][10][$remln][4];
            
            $currRemPriceMult = "1";
            $sql50="SELECT id,multprice FROM remarkmults WHERE id='$currRemarkMultId'";
            $rs50 = $conn->query($sql50);
            while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
                $currRemPriceMult = $row50[1];
            }
            $rs50->free();
            
            
            
            $sql55 = "SELECT id,price FROM remarkprices WHERE fk_remarks='$currRemarkId' AND fk_pricelists='$currPriceListId'";
            $rs55 = $conn->query($sql55);
            while ($row55 = $rs55->fetch_array(MYSQLI_NUM)) {
                $newRemLnPrice= $currRemPriceMult*  $resultArr[$ord][3] * $row55[1];
                $resultArr[$ord][10][$remln][3] =  number_format($newRemLnPrice, 2);
            }
            $rs55->free();
            
            
        }//end for remln
        
    }//end for ord2
    
    
    
    

    
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
    
}




if ($ok == 1 && $param == "001_81"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $resultArr[0] =  array();
    $resultArr[1] =  array();
    $sql10 = "SELECT id,`name` FROM posts WHERE id>0 AND isdelivery=0 AND istakeaway=0 AND isactive=1 ORDER BY reppr,`id`";
   // $sql10="SELECT id,`name`,isdelivery,istakeaway,isactive, reppr,pgId, pgName FROM view_posts WHERE id>0 ORDER BY reppr,`id`;";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr[0], $row10);
    }
    $rs10->free();
    
    
    $ISSUEALL_PSWD = "12341234";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISSUEALL_PSWD'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {   
        $ISSUEALL_PSWD = $row100[1];   
        $resultArr[1] =$ISSUEALL_PSWD; }
    $rs100->free();
    
    
    
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}









//pargroups for open tables    
if ($ok == 1 && $param == "001_85"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $USERDEFINEDSERIES = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'USERDEFINEDSERIES'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $USERDEFINEDSERIES = $row100[1];     }
    $rs100->free();
    
    

    $resultArr =  array();
    $resultArr[0] = array("0","ΠΡΟΕΠΙΛΟΓΗ");
    
    if($USERDEFINEDSERIES!="0"){
        $sql10 = "SELECT id,`name2` FROM pargroups WHERE isactive=1 AND opentables=1 ORDER BY id";
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
            array_push($resultArr, $row10);
        }
        $rs10->free();
    }
    
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}









//pargroups for non open tables
if ($ok == 1 && $param == "001_85a"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $USERDEFINEDSERIES = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'USERDEFINEDSERIES'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $USERDEFINEDSERIES = $row100[1];     }
    $rs100->free();
    
    
    
    $resultArr =  array();
    $resultArr[0] = array("0","ΠΡΟΕΠΙΛΟΓΗ");
    
    if($USERDEFINEDSERIES!="0"){
        $sql10 = "SELECT id,`name2` FROM pargroups WHERE isactive=1 AND opentables=0 ORDER BY id";
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
            array_push($resultArr, $row10);
        }
        $rs10->free();
    }
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}

















if ($ok == 1 && $param == "002_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
  
    $inParamsArr[0]= $conn->real_escape_string($inParamsArr[0]);
    $inParamsArr[1]= $conn->real_escape_string($inParamsArr[1]);
    $inParamsArr[2]= $conn->real_escape_string($inParamsArr[2]);
    $inParamsArr[3]= $conn->real_escape_string($inParamsArr[3]);
    
    $selRemCatFLT = $inParamsArr[1];
    $selPriceListId = $inParamsArr[2];
    $selItemId = $inParamsArr[3];
    
    if($selRemCatFLT==""){$selRemCatFLT="%";}
    if($selRemCatFLT=="-1"){$selRemCatFLT="%";}
    if($selPriceListId==""){$selPriceListId="1";}
    if($selItemId==""){$selItemId="-1";}
   
    $resultArr =  array();
    

     //                          0                 1                                    2                   3                   4              5
    $sql10  = "SELECT t2.id AS remId, t2.`name` AS remName, IFNULL(t3.`price`,'-1') AS remPrice , t4.id AS mmId, t4.`name` AS mmName, t2.pricemult 
        FROM con_items_remarks t1 LEFT JOIN remarks t2 ON t1.fk_remarks=t2.id LEFT JOIN remarkprices t3 ON t1.fk_remarks=t3.fk_remarks  
              LEFT JOIN mm t4 ON t2.fk_mm=t4.id  
        WHERE t2.isactive=1 AND t3.fk_pricelists='$selPriceListId' AND t1.fk_items='$selItemId' ";
        if($selRemCatFLT!="%"){ $sql10 .= " AND t2.fkremarkcats='$selRemCatFLT'  "; }
        $sql10 .= " ORDER BY t2.reppr, t2.`name`, t2.id ";
 
        
        
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    if(sizeof($resultArr)==0){  
        $sql10  = "SELECT t2.id AS remId, t2.`name` AS remName, IFNULL(t3.`price`,'-99') AS remPrice , t2.id AS mmId, t4.`name` AS mmName , t2.pricemult     
        FROM con_items_remarks t1 LEFT JOIN remarks t2 ON t1.fk_remarks=t2.id LEFT JOIN remarkprices t3 ON t1.fk_remarks=t3.fk_remarks  
            LEFT JOIN mm t4 ON t2.fk_mm=t4.id  
        WHERE t2.isactive=1 AND t3.id='1' AND t1.fk_items='$selItemId' ";
        if($selRemCatFLT!="%"){ $sql10 .= " AND t2.fkremarkcats='$selRemCatFLT'  "; }
        $sql10 .= " ORDER BY t2.reppr, t2.`name`, t2.id ";  
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
            array_push($resultArr, $row10);
        }   
    }
    
    $resultArrSize = sizeof($resultArr);
    
    for ($n=0; $n< $resultArrSize; $n++){
        $currPrice = $resultArr[$n][2];
        if($currPrice=="-99" || $currPrice=="-1"){
            $currRemId = $resultArr[$n][0];
            $sql20 = "SELECT id,IFNULL(`price`,'0'),IFNULL(`pricemult`,'1') FROM remarkprices WHERE fk_pricelists='1' AND fk_remarks='$currRemId' ORDER BY id LIMIT 1";
            $rs20 = $conn->query($sql20);
            while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
                $resultArr[$n][2] =  $row20[1];
                $resultArr[$n][5] =  $row20[2];
            }    
        }
 
    }
    //$resultArr[0] = $sql10;
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}









if ($ok == 1 && $param == "002_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
   
    $resultArr =  array();
    $sql10="SELECT id,`name`,multqty,multprice  FROM remarkmults ORDER BY reppr,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}





if ($ok == 1 && $param == "002_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $resultArr =  array();
    array_push($resultArr, array("%","ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ"));
    $sql10="SELECT id,`name`  FROM remarkcats WHERE isactive=1 ORDER BY reppr,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}












if ($ok == 1 && $param == "003_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
  
    $NewPrlistID= $conn->real_escape_string($inParamsArr[1]);
   
    $resultArr = array();
    $resultArr = $inParamsArr[2];
    
    $TodayBeginDttm = getTodayBeginDttm();
    
        
    $OrdersArrSize =  sizeof($resultArr);
    for ($ord=0; $ord< $OrdersArrSize; $ord++){
        $currOrderId = $resultArr[$ord][0];
    
        $ordlinesArrSize = sizeof($resultArr[$ord][7]);
        for ($ol=0; $ol< $ordlinesArrSize; $ol++){
            $itemID =  $conn->real_escape_string($resultArr[$ord][7][$ol][1]); 
            $currItemQty = $conn->real_escape_string($resultArr[$ord][7][$ol][3]);
            $currItemPrice = $conn->real_escape_string($resultArr[$ord][7][$ol][4]);
            $currTimiMonadas= $currItemPrice/$currItemQty;
            $sql20 = "SELECT id,ifNULL(price,'$currTimiMonadas') FROM itemprices WHERE fk_items='$itemID' AND fk_pricelists='$NewPrlistID'";
            $rs20 = $conn->query($sql20);
            while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
                $newTimiMonadas = $row20[1];
                $newPrice= round(($currItemQty*$newTimiMonadas),2);
                $resultArr[$ord][7][$ol][4] = $newPrice;
            }
            $rs20->free();
            
            
            $olRemarksArrSize= sizeof($resultArr[$ord][7][$ol][10]);
            for ($olrem=0; $olrem< $olRemarksArrSize; $olrem++){
                $currRemarkID = $resultArr[$ord][7][$ol][10][$olrem][6];
                $currRemarkPrice = $resultArr[$ord][7][$ol][10][$olrem][3];
                $currRemTimiMonadas =  $currRemarkPrice/$currItemQty;
                $sql30 = "SELECT id,price FROM remarkprices WHERE fk_remarks='$currRemarkID' AND fk_pricelists='$NewPrlistID'";
                $rs30 = $conn->query($sql30);
                while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
                    $newTimiMonadas = $row30[1];
                    $newPrice= round(($currItemQty*$newTimiMonadas),2);
                    $resultArr[$ord][7][$ol][10][$olrem][3] = $newPrice;
                }
                $rs30->free();
                
                
            }//end for $olrem
            
            
        }//end for ol
    } // end for $ord
       
    $conn->close();
    //$resultArr[0] = $OrdersArrSize;
   // $resultArr[1] = $ordlinesArrSize;
   // $resultArr[2] = $sql20;
    
    
    $RequestServed = 1;   echo json_encode($resultArr);
}










if ($ok == 1 && $param == "004_10"){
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
    
    $sql10="SELECT id,`name`,cashcardcredit,'0','0',ecr_paydevname FROM paytypes WHERE isactive=1 AND cashcardcredit>1 ORDER BY reppr, `name`,cashcardcredit ";
    /*
    $sql10 = "SELECT t1.id,t1.`name`,t1.cashcardcredit,'0','0',t1.ecr_paydevname , 
               t2.id AS posdevId,t2.token,
               t3.id AS posvendId, t3.url AS posvendurl 
              FROM paytypes t1 LEFT JOIN posdevices t2 ON t1.fk_posdevices=t2.id LEFT JOIN posvendors t3 ON t2.fk_posvendors=t3.id 
              WHERE t1.isactive=1 AND t1.cashcardcredit>1  AND t2.isactive=1 AND t3.isactive=1    
              ORDER BY  t1.reppr, t1.`name`,t1. cashcardcredit";
    */
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;  
    echo json_encode($resultArr);
}



























if ($ok == 1 && $param == "204_05"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    // $currDttm = getCurrentMysqlDateTime();
    
    $parGroupFLT= $conn->real_escape_string($inParamsArr[1]);
    if($parGroupFLT==""){$parGroupFLT="%";}
    
    
    
    $resultArr =  array();
    $sql10="SELECT id,`name`,fk_vat,fk_mydataitemcats  FROM itemcats WHERE isactive=1 AND id>1 ";
    if($parGroupFLT!="%"){$sql10 .= " AND fk_itemgroups='$parGroupFLT' ";}
    $sql10 .="  ORDER BY id";
    
    //if($DebugON=="1"){  error_log("JRESPONDER 204_05   sql10   $sql10",0);}
    
    error_log("JRESPONDER 204_05   sql10   $sql10",0);
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    if($parGroupFLT!="%"){
        $sql20="SELECT id,`name`,fk_vat,fk_mydataitemcats  FROM itemcats WHERE isactive=1 AND id>1 ";
        $sql20 .= " AND fk_itemgroups!='$parGroupFLT' ";
        $sql20 .="  ORDER BY id";
        error_log("JRESPONDER 204_05   sql20   $sql20",0);
        
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            array_push($resultArr, $row20);
        }
        $rs20->free();
        
    }
    
    
    
    
    
    
    
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}





















//*******************************************************************************************************************************






if ($ok == 1 && $param == "006_10"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $CurrAccountID = $inParamsArr[1];
    $TodayBeginDttm = getTodayBeginDttm();
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();    
    
    
    $FromTableID = "-1";
    $sql10 = "SELECT id,`name`,fk_tables FROM `accounts` WHERE id='$CurrAccountID'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $FromTableID = $row10[2];
    }
    $rs10->free();
    
    
    
    
    $TableDataArr =  array();
    
    //             0             1     2        3          4              5               6            7                        8               9
    $sql20 = "SELECT t1.id,t1.`name`,t1.xpos,t1.ypos,t1.`icon`,'-1' AS accId,'NONE' AS accName,'0000-00-00 00:00:00','-1' AS accStage,'-1' AS accCustId
    FROM `tables` t1 LEFT JOIN posts t2 ON t1.fk_posts=t2.id
    WHERE t1.id>1 AND t1.isactive=1 AND t1.xpos>0 AND t1.ypos>0 AND t1.id!='$FromTableID'   AND t2.isdelivery!='1' AND t2.istakeaway!='1'
    ORDER BY t1.`name`+1,t1.`name`";
    
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($TableDataArr, $row20);
    }
    $rs20->free();
    
    //                 0     1       2   3    4           5   6     7    8       9
    $sql25 = "SELECT '-1',`name`,xpos,ypos,'person.png',id,`name`,dttm,stage,fk_customers FROM accounts WHERE dttm>'$TodayBeginDttm' AND fk_tables='1' AND stage<3 AND id>1;";
    $rs25 = $conn->query($sql25);
    while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
        array_push($TableDataArr, $row25);
    }
    $rs25->free();
    
    
    
    $TblArrSize = sizeof($TableDataArr);
    for ($t=0; $t< $TblArrSize; $t++){
        $currtblId = $TableDataArr[$t][0];
        if($currtblId!="-1"){
            //               0     1     2     3        4
            $sql30 = "SELECT id,`name`,dttm,stage,fk_customers FROM accounts WHERE stage<3 AND dttm>'$TodayBeginDttm' AND fk_tables='$currtblId' ORDER BY dttm DESC LIMIT 1";
            $rs30 = $conn->query($sql30);
            while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
                $TableDataArr[$t][5]=$row30[0];
                $TableDataArr[$t][6]=$row30[1];
                $TableDataArr[$t][7]=$row30[2];
                $TableDataArr[$t][8]=$row30[3];
                $TableDataArr[$t][9]=$row30[4];
            }
            $rs30->free();
            
        }
    }
    $resultArr = $TableDataArr;
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}




















if ($ok == 1 && $param == "100_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$DebugON="0";

    //$BeginDebugTime=time();
    
    $postFilter = $conn->real_escape_string($inParamsArr[1]);
    if($postFilter==""){$postFilter="%";}
    $salesmode = $conn->real_escape_string($inParamsArr[2]);
    if($salesmode==""){$salesmode="INSIDE";}
    $TodayBeginDttm = getTodayBeginDttm();
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    $resultArr =  array();
    $resultArr[0] =  array();
    $resultArr[1] =  array();

    
    
    $sql10 = "SELECT min(t1.xpos),max(t1.xpos),min(t1.ypos),max(t1.ypos)
                FROM  `tables` t1 LEFT JOIN `posts` t2 ON t1.fk_posts=t2.id  
               WHERE t1.id>1 AND t1.isactive=1 AND t1.xpos>1 AND t1.ypos>0 AND t2.isdelivery=0 AND t2.istakeaway=0  " ;
    if($postFilter!="%"){ $sql10.=" AND t2.id='$postFilter'  "; }
    
    if($DebugON=="1"  && $debugParam==$param){
        //$conn->query("DELETE FROM temp");
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = $conn->real_escape_string("jresponder $param  $currDttm  sql10:$sql10");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $resultArr[0] = $row10;
        //array_push($resultArr[0], $row10);
    }
    $rs10->free();
    
    
  
    
    
    
    $TableDataArr =  array(); 

    
    $sql20="SELECT t1.id,t1.`name`,t1.xpos,t1.ypos,t1.`icon`,'-1' AS accId,'NONE' AS accName,'0000-00-00 00:00:00','-1' AS accStage,'-1' AS accCustId, '-1' AS wId  
            FROM  `tables` t1 LEFT JOIN  `posts` t2 ON t1.fk_posts=t2.id   
            WHERE   t1.id>1 AND t1.isactive=1  AND t1.xpos>0 AND t1.ypos>0 AND t2.isdelivery=0 AND t2.istakeaway=0  
        ";
    if($postFilter!="%"){ $sql20 .= " AND t2.id ='$postFilter'   ";}
    $sql20 .= " ORDER BY t1.`name`+1,t1.`name` ";
    
    if($DebugON=="1"  && $debugParam==$param){
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = $conn->real_escape_string("jresponder $param   $currDttm  sql20:$sql20");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }

    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($TableDataArr, $row20);
    }
    $rs20->free();
    

    
    
    //                 0     1       2   3    4         5   6     7    8       9            10
    $sql25 = "SELECT '-1',`name`,xpos,ypos,'person.png',id,`name`,dttm,stage,fk_customers,'-1' AS wId FROM accounts WHERE dttm>'$TodayBeginDttm' AND fk_tables='1' AND stage<3 AND id>1;";
    
    if($DebugON=="1"  && $debugParam==$param){
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = $conn->real_escape_string("jresponder $param   $currDttm  sql25:$sql25");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    $rs25 = $conn->query($sql25);
    while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
        array_push($TableDataArr, $row25);
    }
    $rs25->free();

   // $DebugTime1 = time() - $BeginDebugTime ;
    
    
    
    $sql30TEMP = "CREATE TEMPORARY TABLE temp_accounts 
                  SELECT * FROM accounts WHERE dttm>'$TodayBeginDttm' AND stage<3
                  LIMIT 5000";
    $conn->query($sql30TEMP);
    
    
    
    $TblArrSize = sizeof($TableDataArr);
    for ($t=0; $t< $TblArrSize; $t++){
        $currtblId = $TableDataArr[$t][0];
        if($currtblId!="-1"){
            //               0     1     2     3        4    
            //$sql30 = "SELECT id,`name`,dttm,stage,fk_customers FROM accounts WHERE dttm>'$TodayBeginDttm' AND stage<3 AND fk_tables='$currtblId' ORDER BY dttm DESC LIMIT 1";
            //$sql30 = "SELECT id,`name`,dttm,stage,fk_customers FROM accounts WHERE fk_tables='$currtblId' AND dttm>'$TodayBeginDttm' AND stage<3  ORDER BY id DESC LIMIT 1";
            $sql30 = "SELECT id,`name`,dttm,stage,fk_customers FROM temp_accounts WHERE fk_tables='$currtblId' AND dttm>'$TodayBeginDttm' AND stage<3  ORDER BY id DESC LIMIT 1";
            
            
            if($DebugON=="1"  && $debugParam==$param){
                $currDttm = getCurrentMysqlDateTime();
                $DebugTxt = $conn->real_escape_string("jresponder $param  $currDttm  TblArrSize:$TblArrSize   sql30:$sql30");
                $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
                $conn->query($debugSql);
            }
            
            
            $rs30 = $conn->query($sql30);
            while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
                $TableDataArr[$t][5]=$row30[0];
                $TableDataArr[$t][6]=$row30[1];
                $TableDataArr[$t][7]=$row30[2];
                $TableDataArr[$t][8]=$row30[3];
                $TableDataArr[$t][9]=$row30[4];                
            }
            $rs30->free();
            
            
            $curAccId = $TableDataArr[$t][5];
            $sql35 = "SELECT id,fk_waiters FROM orders WHERE fk_accounts='$curAccId'";
            
            if($t==0 && $DebugON=="1"  && $debugParam==$param){
                $currDttm = getCurrentMysqlDateTime();
                $DebugTxt = $conn->real_escape_string("jresponder $param  $currDttm  sql35:$sql35");
                $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
                $conn->query($debugSql);
            }
            
            
            $rs35 = $conn->query($sql35);
            while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
                $TableDataArr[$t][10]=$row35[1];
            }
            $rs35->free();
            
        }
    }
    
    $resultArr[1] = $TableDataArr;
    
    $sql30TEMPEND = "DROP TEMPORARY TABLE temp_accounts";
    $conn->query($sql30TEMPEND);
    //$DebugTime2 = time() - $BeginDebugTime ;
    
   
    $PAROXOSID = "1";   //1  =NONE
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    
    $conn->close();
    
    if($PAROXOSID>1){
       $RetryMyDataParoxosCommand="php paroxos.php 0 RETRY_PARERRORS END_COMMAND> /dev/null &";
       exec($RetryMyDataParoxosCommand);
    }
    
    
    
    $RequestServed = 1;  
    echo json_encode($resultArr);
}




















if ($ok == 1 && $param == "100_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
   //$DebugON="0";
    
  
    
    $AccId = $conn->real_escape_string($inParamsArr[1]);
    if($AccId==""){$AccId="-1";}
    
    
    $stageFLT = $conn->real_escape_string($inParamsArr[2]); 
    if($stageFLT==""){$stageFLT="%";}
 
    
    
    
    if($DebugON=="1" && $debugParam==$param){
        $DebugTxt = "jresponder 100_10  param:$param    stageFLT: $stageFLT";
        $DebugTxt = $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    
    $TodayBeginDttm = getTodayBeginDttm();
       
    $currDttm = getCurrentMysqlDateTime();
    
    $resultArr110 =  array();
    $resultArr110[0] =  array();
    $resultArr110[1] =  array();
    
    
    $resultArr110[0][0] =  "-1";
    $resultArr110[0][1] =  "NONE";
    $resultArr110[0][2] =  "-1";
    $resultArr110[0][3] =  "-1";
    $resultArr110[0][4] =  "----/--/-- --:--:--";
    $resultArr110[0][5] = "1"; 
    $resultArr110[0][7] =  array();
    
   
    
    //                 0        1        2      3              4               5                6                    7               8               9
    $sql10="SELECT t1.id,t1.`name`,t1.stage,t1.dttm,t2.id AS tblId, '-1' AS waiterId, '0.00' AS accTotal, '0.00' AS accBalance , t1.fk_customers , t3.`name` 
            FROM `accounts` t1 LEFT JOIN tables t2 ON t1.fk_tables=t2.id LEFT JOIN customers t3 ON t1.fk_customers=t3.id  
            WHERE t1.id='$AccId'; ";
    
 
        /*
        if($DebugON=="1" && $debugParam==$param){
            $DebugTxt = "jresponder 100_10  param:$param    sql10:$sql10";
            error_log($DebugTxt,0);
        }
    */
    
    
   
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $resultArr110[0] = $row10;
        //array_push($resultArr110[0], $row10);
    }
    $rs10->free();
    
    /*
    $sql200 = "SELECT DISTINCT(t1.id),t1.dttm,t1.stage,t2.id AS wId,t2.`name` AS wName,'.','.'
                FROM orderlines t10 LEFT JOIN orders t1 ON t10.fk_orders=t1.id LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id WHERE t1.fk_accounts='$AccId'
              AND t10.stage IN (1,2) ";
    */
      
    $sql200 = "SELECT DISTINCT(t1.id),t1.dttm,t1.stage,t2.id AS wId,t2.`name` AS wName,'.','.'  
                FROM orderlines t10 LEFT JOIN orders t1 ON t10.fk_orders=t1.id LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id WHERE t1.fk_accounts='$AccId' 
                ";
   

    if($stageFLT=="12"){
        $sql200.=" AND t10.stage IN (1,2)";
    }
    if($stageFLT>0 &&  $stageFLT<10){
        $sql200.=" AND t10.stage='$stageFLT'";
    }
    
    
    
    /*
     * 
   $sql200 = "SELECT DISTINCT(t1.id),t1.dttm,t1.stage,t2.id AS wId,t2.`name` AS wName,'.','.'  
                FROM orderlines t10 LEFT JOIN orders t1 ON t10.fk_orders=t1.id LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id WHERE t1.fk_accounts='$AccId' 
              AND t10.stage IN (1,2) ";
              
              
    if($stageFLT=="%"){
       // $sql200.=" AND t10.stage LIKE '$stageFLT'";
        $sql200.=" ";
    }
    if($stageFLT=="12"){
        $sql200.=" AND t10.stage IN (1,2)";
    }
    if($stageFLT>0 &&  $stageFLT<10){
        $sql200.=" AND t10.stage='$stageFLT'";
    }
    */
    
    
    if($DebugON=="1" && $debugParam==$param){
        $DebugTxt = "jresponder 100_10  param:$param    sql200:$sql200";
        $DebugTxt = $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
 
    
    
    $rs200 = $conn->query($sql200);
    while ($row200 = $rs200->fetch_array(MYSQLI_NUM)) {
        $row200[7] = array();
        array_push($resultArr110[1],$row200);
        $resultArr110[0][5] = $row200[3];
    }
    $rs200->free();
    
 
    if($resultArr110[0][5]<1){$resultArr110[0][5]=="1";}
        
    $OrdersArrSize =  sizeof($resultArr110[1]);
    
     
    
    /*
    if($OrdersArrSize>0){
        $sql22 = "SELECT t2.fk_waiters,  IFNULL(SUM(t3.price),'0')+IFNULL(SUM(t4.price),'0') AS ordtot 
                    FROM accounts t1 LEFT JOIN orders t2 ON t2.fk_accounts=t1.id LEFT JOIN orderlines t3 ON t3.fk_orders=t2.id LEFT JOIN con_ol_remarks t4 ON t4.fk_orderlines=t3.id 
                    WHERE t1.id='$AccId' GROUP BY  t2.fk_waiters ORDER BY ordtot DESC LIMIT 1;";
    
        if($DebugON=="1" && $debugParam==$param){
            $DebugTxt = "jresponder 100_10  param:$param    sql22:$sql22";
            $DebugTxt = $conn->real_escape_string($DebugTxt);
            $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
    
       
        $rs22 = $conn->query($sql22);
        while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
            $resultArr110[0][5] = $row22[0];
        $rs22->free();
    }
    }
    */
    
  
    
    
    for ($ord=0; $ord< $OrdersArrSize; $ord++){
        $currOrderId = $resultArr110[1][$ord][0];
        //                   0      1                           2            3    4           5             6                     7         8              9 
        $sql30 = "SELECT t1.id, t2.id AS itemId, t2.`name` AS itemName, t1.qty,t1.price, t1.stage, t3.id AS srvId, t3.`name` AS srvName,t1.fk_pricelists,'.' 
                FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id) LEFT JOIN serveorder t3 ON t1.fk_serveorder=t3.id 
                WHERE t1.fk_orders = '$currOrderId'  AND  t1.stage IN (1,2) ";
        
        
        if($stageFLT=="%"){
            $sql30.=" AND   t1.stage IN (1,2) ";
        }elseif($stageFLT=="12"){
            $sql30.=" AND t1.stage IN (1,2) ";
        }else{
            $sql30.=" AND t1.stage='$stageFLT' ";
        }
        //if($stageISMOVETBL=="MOVETBL"){$sql30.=" AND t1.stage IN (1,2) ";}
        
        
        $sql30 .=" ORDER BY t3.reppr, t2.`name`   ";
        
        
        /*
        if($DebugON=="1" && $debugParam==$param){
            $DebugTxt = "jresponder 100_10  line 1461 ord:$ord    sql30:$sql30";
            error_log($DebugTxt,0);
        }
        */
        
        
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $row30[10] = array();
            array_push(($resultArr110[1][$ord][7]), $row30);
        }
        $rs30->free();
        
        
        $CurrOrderLinesArrSize = 0;
        $CurrOrderLinesArrSize = sizeof($resultArr110[1][$ord][7]);
        for ($oline=0; $oline< $CurrOrderLinesArrSize; $oline++){
            $conOLId = $resultArr110[1][$ord][7][$oline][0];
            //                  0        1         2       3               4                    5              6   
            $sql40 = "SELECT t1.id,t1.`name`, t1.qty, t1.price, t2.id AS multId, t2.`name` AS multName, t1.fk_remarks    
                FROM con_ol_remarks t1 LEFT JOIN remarkmults t2 ON t1.fk_remarkmults=t2.id WHERE t1.fk_orderlines = '$conOLId' ";
            
            /*
            if($DebugON=="1"  ){
                $DebugTxt = "jresponder 100_10  line 1488  ord:$ord  oline:$oline    sql40: $sql40";
                error_log($DebugTxt,0);
            }
            */
            
            
            
            $rs40 = $conn->query($sql40);
            while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
                array_push(($resultArr110[1][$ord][7][$oline][10]), $row40);
            }
            $rs40->free();
        }
        
    } // end for $ord
    
  
    
    
    //TOTALS  --------------------------------------------
    
    $OrdersArrSize =  sizeof($resultArr110[1]);
    
    /*
    if($DebugON=="1" && $debugParam==$param){
        $DebugTxt = "jresponder 100_10 TOTALS OrdersArrSize:$OrdersArrSize    ";
        error_log($DebugTxt,0);
    }
    */
    
    
    $currTotal = 0;
    $currBal = 0;
    for ($ord=0; $ord< $OrdersArrSize; $ord++){
        $orderLinesArrSize =0;
        $orderLinesArrSize = sizeof($resultArr110[1][$ord][7]);
        for ($oline=0; $oline< $orderLinesArrSize; $oline++){
            $currTotal += $resultArr110[1][$ord][7][$oline][4];
            $currOLStage =  $resultArr110[1][$ord][7][$oline][5];
            if($currOLStage=="1" || $currOLStage=="2"){ $currBal += $resultArr110[1][$ord][7][$oline][4];}
        
            $olRemarksArrSize= sizeof($resultArr110[1][$ord][7][$oline][10]);
            for ($olrem=0; $olrem< $olRemarksArrSize; $olrem++){
                $currTotal += $resultArr110[1][$ord][7][$oline][10][$olrem][3];
                if($currOLStage=="1" || $currOLStage=="2"){ $currBal += $resultArr110[1][$ord][7][$oline][10][$olrem][3];}
            }//end for $olrem
            
            
        }//end for $oline2
        
        
    }//end for ord 2
    
    $resultArr110[0][6]= $currTotal;
    $resultArr110[0][7]= $currBal;
    
    //$resultArr110[0][8]= $sql22;
   // $resultArr110[0][9]= $sql20;
   // $resultArr110[0][10]= $sql30;
   // $resultArr110[0][11]= $sql40;
        
    //$testArr = array();
    //$testArr[0] = "TEST1";
    //$testArr[1] = "TEST2";
    $conn->close();
   // echo stripslashes(json_encode($resultArr110));
    $RequestServed = 1;   
    echo json_encode($resultArr110);
    
}


























//****************************************

/*

if ($ok == 1 && $param == "100_10_002"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$DebugON="0";
    
    
    
    $AccId = $conn->real_escape_string($inParamsArr[1]);
    if($AccId==""){$AccId="-1";}
    
    
    $stageFLT = $conn->real_escape_string($inParamsArr[2]);
    if($stageFLT==""){$stageFLT="%";}
    
    
    
    
    if($DebugON=="1" && $debugParam==$param){
        $DebugTxt = "jresponder 100_10  param:$param    stageFLT: $stageFLT";
        $DebugTxt = $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    
    $TodayBeginDttm = getTodayBeginDttm();
    
    $currDttm = getCurrentMysqlDateTime();
    
    $resultArr110 =  array();
    $resultArr110[0] =  array();
    $resultArr110[1] =  array();
    
    
    $resultArr110[0][0] =  "-1";
    $resultArr110[0][1] =  "NONE";
    $resultArr110[0][2] =  "-1";
    $resultArr110[0][3] =  "-1";
    $resultArr110[0][4] =  "----/--/-- --:--:--";
    $resultArr110[0][5] = "1";
    $resultArr110[0][7] =  array();
    
    
    
    //                 0        1        2      3              4               5                6                    7               8               9
    $sql10="SELECT t1.id,t1.`name`,t1.stage,t1.dttm,t2.id AS tblId, '-1' AS waiterId, '0.00' AS accTotal, '0.00' AS accBalance , t1.fk_customers , t3.`name`
            FROM `accounts` t1 LEFT JOIN tables t2 ON t1.fk_tables=t2.id LEFT JOIN customers t3 ON t1.fk_customers=t3.id
            WHERE t1.id='$AccId'; ";
    
  
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $resultArr110[0] = $row10;
        //array_push($resultArr110[0], $row10);
    }
    $rs10->free();
    
    
    $sql200 = "SELECT DISTINCT(t1.id),t1.dttm,t1.stage,t2.id AS wId,t2.`name` AS wName,'.','.'
                FROM orderlines t10 LEFT JOIN orders t1 ON t10.fk_orders=t1.id LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id WHERE t1.fk_accounts='$AccId'
              AND t10.stage IN (1,2) ";
    
    
    if($stageFLT=="12"){
        $sql200.=" AND t10.stage IN (1,2)";
    }
    if($stageFLT>0 &&  $stageFLT<10){
        $sql200.=" AND t10.stage='$stageFLT'";
    }
    
    
  
    
    if($DebugON=="1" && $debugParam==$param){
        $DebugTxt = "jresponder 100_10  param:$param    sql200:$sql200";
        $DebugTxt = $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    
    $rs200 = $conn->query($sql200);
    while ($row200 = $rs200->fetch_array(MYSQLI_NUM)) {
        $row200[7] = array();
        array_push($resultArr110[1],$row200);
        $resultArr110[0][5] = $row200[3];
    }
    $rs200->free();
    
    
    if($resultArr110[0][5]<1){$resultArr110[0][5]=="1";}
    
    $OrdersArrSize =  sizeof($resultArr110[1]);
    
    
  
    
    
    for ($ord=0; $ord< $OrdersArrSize; $ord++){
        $currOrderId = $resultArr110[1][$ord][0];
        //                   0      1                           2            3    4           5             6                     7         8              9
        $sql30 = "SELECT t1.id, t2.id AS itemId, t2.`name` AS itemName, t1.qty,t1.price, t1.stage, t3.id AS srvId, t3.`name` AS srvName,t1.fk_pricelists,'.'
                FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id) LEFT JOIN serveorder t3 ON t1.fk_serveorder=t3.id
                WHERE t1.fk_orders = '$currOrderId'  AND  t1.stage IN (1,2) ";
        
     
        $sql30 .=" ORDER BY t3.reppr, t2.`name`   ";
        
     
        
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $row30[10] = array();
            array_push(($resultArr110[1][$ord][7]), $row30);
        }
        $rs30->free();
        
        
        $CurrOrderLinesArrSize = 0;
        $CurrOrderLinesArrSize = sizeof($resultArr110[1][$ord][7]);
        for ($oline=0; $oline< $CurrOrderLinesArrSize; $oline++){
            $conOLId = $resultArr110[1][$ord][7][$oline][0];
            //                  0        1         2       3               4                    5              6
            $sql40 = "SELECT t1.id,t1.`name`, t1.qty, t1.price, t2.id AS multId, t2.`name` AS multName, t1.fk_remarks
                FROM con_ol_remarks t1 LEFT JOIN remarkmults t2 ON t1.fk_remarkmults=t2.id WHERE t1.fk_orderlines = '$conOLId' ";
            
      
            
            
            
            $rs40 = $conn->query($sql40);
            while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
                array_push(($resultArr110[1][$ord][7][$oline][10]), $row40);
            }
            $rs40->free();
        }
        
    } // end for $ord
    
    
    
    
    //TOTALS  --------------------------------------------
    
    $OrdersArrSize =  sizeof($resultArr110[1]);
    
   
    
    $currTotal = 0;
    $currBal = 0;
    for ($ord=0; $ord< $OrdersArrSize; $ord++){
        $orderLinesArrSize =0;
        $orderLinesArrSize = sizeof($resultArr110[1][$ord][7]);
        for ($oline=0; $oline< $orderLinesArrSize; $oline++){
            $currTotal += $resultArr110[1][$ord][7][$oline][4];
            $currOLStage =  $resultArr110[1][$ord][7][$oline][5];
            if($currOLStage=="1" || $currOLStage=="2"){ $currBal += $resultArr110[1][$ord][7][$oline][4];}
            
            $olRemarksArrSize= sizeof($resultArr110[1][$ord][7][$oline][10]);
            for ($olrem=0; $olrem< $olRemarksArrSize; $olrem++){
                $currTotal += $resultArr110[1][$ord][7][$oline][10][$olrem][3];
                if($currOLStage=="1" || $currOLStage=="2"){ $currBal += $resultArr110[1][$ord][7][$oline][10][$olrem][3];}
            }//end for $olrem
            
            
        }//end for $oline2
        
        
    }//end for ord 2
    
    $resultArr110[0][6]= $currTotal;
    $resultArr110[0][7]= $currBal;
    
    //$resultArr110[0][8]= $sql22;
    // $resultArr110[0][9]= $sql20;
    // $resultArr110[0][10]= $sql30;
    // $resultArr110[0][11]= $sql40;
    
    //$testArr = array();
    //$testArr[0] = "TEST1";
    //$testArr[1] = "TEST2";
    $conn->close();
    // echo stripslashes(json_encode($resultArr110));
    $RequestServed = 1;
    echo json_encode($resultArr110);
    
}







*/




















//*****************************




if ($ok == 1 && $param == "100_10_004"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $DebugON="1";
    
    
    
    $AccId = $conn->real_escape_string($inParamsArr[1]);
    if($AccId==""){$AccId="-1";}
    $stageFLT = $conn->real_escape_string($inParamsArr[2]);
    if($stageFLT==""){$stageFLT="%";}
    
    
    $TodayBeginDttm = getTodayBeginDttm();
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    
     if($DebugON=="1" && $debugParam==$param){
     $DebugTxt = $conn->real_escape_string("JRESPONDER param:$param    AccId:$AccId     stageFLT:$stageFLT  ########################    ");
     $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
     $conn->query($debugSql);
     
     }
     
    
    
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
    $resultArr[0][15] = "NONE";    //AccWaiterName
    
    
    
    $AccWaiterId = "1";
    $AccWaiterName = "1";
    
    $AccStage = "-1";
    
   
    //                 0        1        2      3              4               5                6                    7               8               9
    $sql10="SELECT t1.id,t1.`name`,t1.stage,t1.dttm,t2.id AS tblId, '-1' AS waiterId, '0.00' AS accTotal, '0.00' AS accBalance , t1.fk_customers , t3.`name`
            FROM `accounts` t1 LEFT JOIN tables t2 ON t1.fk_tables=t2.id LEFT JOIN customers t3 ON t1.fk_customers=t3.id
            WHERE t1.id='$AccId'; ";
    /*
     if($DebugON=="1" && $debugParam==$param){
     $DebugTxt = "jresponder 100_10  param:$param    sql10:$sql10";
     error_log($DebugTxt,0);
     }
     */
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        //$resultArr[0] = $row10;
        $resultArr[0][0] = $row10[0];   //accid
        $resultArr[0][1] = $row10[1];    //accName
        $resultArr[0][2] = $row10[2];   //accStage
        $resultArr[0][4] = $row10[3];    //AccDttm
        $resultArr[0][6] = $row10[6];    //Acctotal
        $resultArr[0][7] = $row10[7];     //AccBalance
        $resultArr[0][8] = $row10[8];     //AccCustId
        $resultArr[0][9] = $row10[9];     //AccCustName
        $AccStage = $row10[2];
    }
    $rs10->free();
    
    
    $sql12 = "SELECT t1.id , t2.id, t2.`name`  
              FROM orders t1 LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id 
              WHERE t1.fk_accounts='$AccId' ORDER BY t1.dttm LIMIT 1  ";
      $rs12 = $conn->query($sql12);
      while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
          $AccWaiterId = $row12[1];
          $AccWaiterName = $row12[2];
          $resultArr[0][5] = $row12[1];
          $resultArr[0][15] = $row12[2];
      }
      $rs12->free();
      if($resultArr[0][5]<1){$resultArr[0][5]=="1";}
    
    /*
     *   
    $sql200 = "SELECT DISTINCT(t1.id),t1.dttm,t1.stage,t2.id AS wId,t2.`name` AS wName,'.','.'
                FROM orderlines t10 LEFT JOIN orders t1 ON t10.fk_orders=t1.id LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id WHERE t1.fk_accounts='$AccId' ";
     */
      
    $sql200 = "SELECT t1.id, t1.dttm, t3.stage AS parstage, '$AccWaiterId' AS wId, t1.waitername  ,t1.shortname, '.',
                 t1.fk_customers AS custId,  t1.cust_name  AS custName ,'0' As parTotal, '0' AS ParYpoloipo  
               FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id  
               WHERE t1.fk_accounts='$AccId' AND t3.stage=2    
             ";
    $sql200.=" ORDER BY  t1.dttm"; 
      
   
    $rs200 = $conn->query($sql200);
    while ($row200 = $rs200->fetch_array(MYSQLI_NUM)) {
        $row200[11] = array();
        array_push($resultArr[1],$row200);
    }
    $rs200->free();
    
    
    
    $ParastArrSize =  sizeof($resultArr[1]);
    for ($par=0; $par< $ParastArrSize; $par++){
        $currParId = $resultArr[1][$par][0];
        
        $sql30 = "SELECT t1.id , t1.fk_items, t1.itemname, t1.qty, t1.price, t2.stage AS currStage, t3.id AS srvId, t3.`name` AS srvName, 
                    t2.fk_pricelists AS prlistId , t1.fk_orderlines      
                  FROM parlines t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id LEFT JOIN serveorder t3 ON t2.fk_serveorder=t3.id 
                  WHERE t1.fk_parastatika='$currParId' AND t1.parlineopen=1 AND t1.iscanceled=0  
               ";

        if($DebugON=="1" && $debugParam==$param){
            $DebugTxt = $conn->real_escape_string("JRESPONDER param:$param    sql30:$sql30     ");
            $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
            
        }
        
        
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $row30[10] = array();
            array_push(($resultArr[1][$par][11]), $row30);
        }
        

        
        
        $rs30->free();
        
        
        $sql40 = "SELECT count(id),IFNULL(SUM(price),'0') FROM parlines WHERE fk_parastatika='$currParId' ";
        $rs40 = $conn->query($sql40);
        while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
            $resultArr[1][$par][9] = $row40[1] ;
        }
        $rs40->free();
        
        
        $sql50 = "SELECT count(t1.id), IFNULL(SUM(t1.`ammount`),'0') FROM 
                    paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id   
                    WHERE t2.fk_parastatika='$currParId'";
        $rs50 = $conn->query($sql50);
        while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
            $resultArr[1][$par][10] =  $resultArr[1][$par][9] - $row50[1] ;
        }
        $rs50->free();
        
    } // end for $par
    
    
    
    
    //TOTALS  --------------------------------------------
    
    $ParastArrSize =  sizeof($resultArr[1]);
 
    
    $currTotal = 0;
    $currBal = 0;
    for ($par=0; $par< $ParastArrSize; $par++){
        $parastLinesArrSize =0;
        $parastLinesArrSize = sizeof($resultArr[1][$par][11]);
        for ($oline=0; $oline< $parastLinesArrSize; $oline++){
            $currTotal += $resultArr[1][$par][11][$oline][4];
            $currOLStage =  $resultArr[1][$par][11][$oline][5];
            if($currOLStage=="1" || $currOLStage=="2"){ $currBal += $resultArr[1][$par][7][$oline][4];}

        }//end for $oline2
        
        
    }//end for ord 2
    
    $resultArr[0][6]= $currTotal;
    $resultArr[0][7]= $currBal;


    
    
    
    if($DebugON=="1" && $debugParam==$param){
        $DebugTxt1 = "JRESPONDER param:$param    resultArr:" . json_encode($resultArr);
        $DebugTxt = $conn->real_escape_string($DebugTxt1);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
    }
    
    $conn->close();
    
    
    $RequestServed = 1;
    echo json_encode($resultArr);
    
}












//*****************************







if ($ok == 1 && $param == "100_50"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    $groupsFilter = $conn->real_escape_string($inParamsArr[1]);
    if($groupsFilter==""){$groupsFilter="%";}
  
    $TodayBeginDttm = getTodayBeginDttm();
    
    // $currDttm = getCurrentMysqlDateTime();
      
    
    $TableDataArr =  array();
    //             0     1     2    3     4              5               6            7                        8               9          10
    

    
   //$sql20="SELECT id,`name`,'0','0','0' FROM view_tables WHERE id>1 AND isactive=1 AND xpos>0 AND ypos>0 AND isdelivery=0 AND istakeaway=0 ORDER BY `name`+1,`name`";
    
    $sql20 ="SELECT t1.id,t1.`name`,'0','0','0'   
    FROM `tables` t1 LEFT JOIN posts t2 ON t1.fk_posts=t2.id
    WHERE t1.id>1 AND t1.isactive=1 AND t1.xpos>0 AND t1.ypos>0  AND t2.isdelivery='0' AND t2.istakeaway='0'  
        ORDER BY t1.`name`+1,t1.`name`";
    
    
    
    
    
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($TableDataArr, $row20);
    }
    $rs20->free();
    
    $sql25 = "SELECT '99999',`name`,'0','0','0' FROM accounts WHERE dttm>'$TodayBeginDttm' AND fk_tables='1' AND id>1 LIMIT 1;";
    $rs25 = $conn->query($sql25);
    while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
        array_push($TableDataArr, $row25);
    }

    $TblArrSize = sizeof($TableDataArr);
    for ($t=0; $t< $TblArrSize; $t++){
        $currtblId = $TableDataArr[$t][0];
        
        $sql30 = "SELECT count(t1.id),  round( IFNULL(sum(t1.qty),'0'),0) 
                   FROM orderlines t1 left join items t2 ON t1.fk_items =t2.id LEFT JOIN itemcats t3 ON t2.fk_itemcats=t3.id 
                   LEFT JOIN itemgroups t4 ON t3.fk_itemgroups=t4.id 
                   LEFT join orders t5 on t1.fk_orders=t5.id LEFT JOIN accounts t6 ON t5.fk_accounts=t6.id LEFT JOIN `tables` t7 ON t6.fk_tables=t7.id 
                   WHERE t5.dttm>='$TodayBeginDttm'  AND t1.stage=1 ";
        if($currtblId!="99999"){  $sql30.=" AND t7.id='$currtblId'";}else{  $sql30.=" AND t7.id='1'";}
        if($groupsFilter!="%"){  $sql30.=" AND t4.id='$groupsFilter'";}
        $rs30 = $conn->query($sql30);
            while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
               $TableDataArr[$t][2]=$row30[1];
                }
        $rs30->free();
        
        /*
        case (number mod 1 > 0)
        when true then round(number, 2)
        else round(number, 0)
        end
        */
        
        $sql32 = "SELECT count(t1.id),  round( IFNULL(sum(t1.qty),'0'),0) 
                   FROM orderlines t1 left join items t2 ON t1.fk_items =t2.id LEFT JOIN itemcats t3 ON t2.fk_itemcats=t3.id
                   LEFT JOIN itemgroups t4 ON t3.fk_itemgroups=t4.id
                   LEFT join orders t5 on t1.fk_orders=t5.id LEFT JOIN accounts t6 ON t5.fk_accounts=t6.id LEFT JOIN `tables` t7 ON t6.fk_tables=t7.id
                   WHERE t5.dttm>='$TodayBeginDttm'  AND t1.stage=2 ";
        if($currtblId!="99999"){  $sql32.=" AND t7.id='$currtblId'";}else{  $sql32.=" AND t7.id='1'";}
        if($groupsFilter!="%"){  $sql32.=" AND t4.id='$groupsFilter'";}
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $TableDataArr[$t][3]=$row32[1];
        }
        $rs32->free();
            
            
        
        
        $sql34 = "SELECT count(t1.id),  round( IFNULL(sum(t1.qty),'0'),0) 
                   FROM orderlines t1 left join items t2 ON t1.fk_items =t2.id LEFT JOIN itemcats t3 ON t2.fk_itemcats=t3.id
                   LEFT JOIN itemgroups t4 ON t3.fk_itemgroups=t4.id
                   LEFT join orders t5 on t1.fk_orders=t5.id LEFT JOIN accounts t6 ON t5.fk_accounts=t6.id LEFT JOIN `tables` t7 ON t6.fk_tables=t7.id
                   WHERE t5.dttm>='$TodayBeginDttm'  AND t1.stage=3 ";
        if($currtblId!="99999"){  $sql34.=" AND t7.id='$currtblId'";}else{  $sql34.=" AND t7.id='1'";}
        if($groupsFilter!="%"){  $sql34.=" AND t4.id='$groupsFilter'";}
        $rs34 = $conn->query($sql34);
        while ($row34 = $rs34->fetch_array(MYSQLI_NUM)) {
            $TableDataArr[$t][4]=$row34[1];
        }
        $rs34->free();
     
    }
 
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($TableDataArr);
}


























if ($ok == 1 && $param == "102_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
   // $DebugON="0";
    
    
    
    /*
    if($DebugON=="1" && $debugParam==$param){
        $DebugTxt = "jresponder  param:$param    BEGIN==========================================";
        error_log($DebugTxt,0);
    }
    */
    
  
    $stageFLT = "3";

    
    $UserTypedFTL = $inParamsArr[3];
    if($UserTypedFTL==""){$UserTypedFTL="%";}
    
    
    
    $TodayBeginDttm = getTodayBeginDttm();
    $currDttm = getCurrentMysqlDateTime();
    
    $resultArr =  array();
    $resultArr[0] =  array();     //NOT SIGNIFICANT JUST TO KEEP DATA STRUCTURE
    $resultArr[1] =  array();     //account Data
    $resultArr[2] =  array();     //orders
    $resultArr[3] =  array();     //  cust delivery data and other notes
    $resultArr[4] =  array();     //time sensitive data
    
    
    $sql05 = "SELECT id,`name` FROM posts WHERE isdelivery=1 AND isactive=1";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $postFilter = $row05[0];
    }
    $rs05->free();
    
    $DelivTableId ="-1";
    $sql06 = "SELECT id,`name` FROM `tables` WHERE fk_posts='$postFilter' AND isactive=1";
    $rs06 = $conn->query($sql06);
    while ($row06 = $rs06->fetch_array(MYSQLI_NUM)) {
        $DelivTableId = $row06[0];
    }
    $rs06->free();
    
    
    //NOT SIGNIFICANT JUST TO KEEP DATA STRUCTURE
    $resultArr[0] = array("0", "1024", "0","768");
    
    
    
    $DELIVERYDELAY_YELLOW = "300";
    $sql100 = "SELECT id,`value`*60 as myDelay FROM generalparams WHERE `param` = 'DELIVERYDELAY_YELLOW'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DELIVERYDELAY_YELLOW = $row100[1];     }
    $rs100->free();
    
    $DELIVERYDELAY_ORANGE = "600";
    $sql100 = "SELECT id,`value`*60 as myDelay FROM generalparams WHERE `param` = 'DELIVERYDELAY_ORANGE'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DELIVERYDELAY_ORANGE = $row100[1];     }
    $rs100->free();
    
    $DELIVERYDELAY_RED = "1800";
    $sql100 = "SELECT id,`value`*60 as myDelay FROM generalparams WHERE `param` = 'DELIVERYDELAY_RED'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DELIVERYDELAY_RED = $row100[1];     }
    $rs100->free();
    
    
    
    
    
    
    $sql20="SELECT  t2.id as tblId, t2.`name` AS tblName, t2.xpos,t2.ypos, t2.icon,
                    t1.id, t1.`name`, t1.dttm, t1.stage,t1.fk_customers, '-1' AS wId  , IFNULL(t1.`remarks`,' ') AS accNotes ,
                    '0' AS isToPayCash, '0' AS isToPayCard, '0' AS isPayed, t1.pargroupid 
                    FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id
                    WHERE fk_tables='$DelivTableId' AND t1.id>1 AND dttm>'$TodayBeginDttm' AND t1.stage<4  
                    ";
    if($UserTypedFTL!="%"){ 
        $sql20 .= "   AND(
                    (t3.id IN (SELECT id FROM customers WHERE `name` LIKE '%$UserTypedFTL%'  OR  person LIKE '%$UserTypedFTL%')) OR
                    (t3.id IN (SELECT fk_customers FROM `phones` WHERE `phone` LIKE  '%$UserTypedFTL%'))
                    )   ";
    }
    $sql20.=  "ORDER BY t1.dttm ";
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = $conn->real_escape_string("param: $param    sql20:  $sql20");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
      
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push(($resultArr[1]), $row20);
    }
    $rs20->free();
    
  
    
    $DeliveryAccArrSize = sizeof($resultArr[1]);
    for ($t=0; $t< $DeliveryAccArrSize; $t++){
        $resultArr[2][$t] = array();
        $resultArr[3][$t] = array();
        $resultArr[4][$t] = array();
        
        $resultArr[3][$t][0] = '0';
        $resultArr[3][$t][1] = 'NONE';
        $resultArr[3][$t][2] = '0';
        $resultArr[3][$t][3] = '0';
        $resultArr[3][$t][4] = '0';
        $resultArr[3][$t][5] = '0';
        $resultArr[3][$t][6] = '0';
        $resultArr[3][$t][7] = $resultArr[1][$t][7];
        $resultArr[3][$t][8] = '0';
        
        
        $curAccId = $resultArr[1][$t][5];
        
        
        $sql31 = "SELECT IFNULL(count(t1.id),'0'), IFNULL(SUM(t1.ammount),'0') AS AccAmmount   
                  FROM accpaymentlines t1 LEFT JOIN accpayments t2 ON t1.fk_accpayments=t2.id   LEFT JOIN paytypes t3 ON  t1.fk_paytypes=t3.id 
                  WHERE t2.fk_accounts='$curAccId' AND t3.cashcardcredit=1";
        $rs31 = $conn->query($sql31);
        while ($row31   = $rs31->fetch_array(MYSQLI_NUM)) {
            if($row31[1]>0){  $resultArr[1][$t][12]="1";   }
        }
        $rs31->free();
        
        
        
        
        $sql32 = "SELECT IFNULL(count(t1.id),'0'), IFNULL(SUM(t1.ammount),'0') AS AccAmmount
                  FROM accpaymentlines t1 LEFT JOIN accpayments t2 ON t1.fk_accpayments=t2.id   LEFT JOIN paytypes t3 ON  t1.fk_paytypes=t3.id
                  WHERE t2.fk_accounts='$curAccId' AND t3.cashcardcredit=2";
        $rs32 = $conn->query($sql32);
        while ($row32   = $rs32->fetch_array(MYSQLI_NUM)) {
            if($row32[1]>0){  $resultArr[1][$t][13]="1";   }
        }
        $rs32->free();
        
        
        
        $sql32a = "SELECT IFNULL(count(t1.id),'0'), IFNULL(SUM(t1.ammount),'0') AS AccAmmount
                  FROM accpaymentlines t1 LEFT JOIN accpayments t2 ON t1.fk_accpayments=t2.id   LEFT JOIN paytypes t3 ON  t1.fk_paytypes=t3.id
                  WHERE t2.fk_accounts='$curAccId' AND t3.cashcardcredit=4";
        $rs32a = $conn->query($sql32a);
        while ($row32a   = $rs32a->fetch_array(MYSQLI_NUM)) {
            if($row32a[1]>0){  $resultArr[1][$t][14]="1";   }
        }
        $rs32a->free();
        
        

        
        $sql33 = "SELECT id,isfuture,pickedbycust,begindttm, TIMESTAMPDIFF(SECOND,'$currDttm',dttm) FROM accounts WHERE id=$curAccId";
        $rs33 = $conn->query($sql33);
        while ($row33   = $rs33->fetch_array(MYSQLI_NUM)) {
            $resultArr[3][$t][5] = $row33[1];
            $resultArr[3][$t][6]  = $row33[2];
            $resultArr[3][$t][7]  = $row33[3];
            $resultArr[3][$t][8]  = $row33[4];
        }
        $rs33->free();
        
        
        
        $sql35 = "SELECT t1.id,t1.dttm,t1.stage,t2.id AS wId,t2.`name` AS wName,'',''  FROM orders t1 LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id WHERE t1.fk_accounts='$curAccId' 
                 AND t1.stage<4 AND t1.dttm>'$TodayBeginDttm'";
        
        
        if($DebugON=="1" && $debugParam==$param){
            $DebugTxt = "jresponder  param:$param    sql35:$sql35";
            $DebugTxt =  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        
        
    
        $rs35 = $conn->query($sql35);
        while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
            $row35[7] = array();
            array_push(($resultArr[2][$t]),$row35);
            $resultArr[1][$t][10] =  $row35[3];;
        }
        $rs35->free();
        
        
        //$currAccNotes = ""; *******************************************
        $currAccNotes=" ";
        $sql36 = "SELECT id, IFNULL(`remarks`,'..') FROM accounts WHERE id=$curAccId";

        $rs36 = $conn->query($sql36);
        while ($row36 = $rs36->fetch_array(MYSQLI_NUM)) {
            $currAccNotes =  $row36[1];
        }
        $rs36->free();
        
        
        //---------------------
        
        
        $OrdersArrSize =  sizeof($resultArr[2][$t]);

        
        for ($ord=0; $ord< $OrdersArrSize; $ord++){
            $currOrderId = $resultArr[2][$t][$ord][0];
            //                   0      1                           2            3    4           5             6                     7
            $sql40 = "SELECT t1.id, t2.id AS itemId, t2.`name` AS itemName, t1.qty,t1.price, t1.stage, t3.id AS srvId, t3.`name` AS srvName,t1.fk_pricelists,''
                FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id) LEFT JOIN serveorder t3 ON t1.fk_serveorder=t3.id
                WHERE t1.fk_orders = '$currOrderId'  AND t1.stage<4 ";
            $sql40 .=" ORDER BY t3.reppr, t2.`name`   ";
            $rs40 = $conn->query($sql40);
            while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
                $row40[10] = array();
                array_push($resultArr[2][$t][$ord][7], $row40);
            }
            $rs40->free();
            
            
            
            $orderLinesArrSize = sizeof($resultArr[2][$t][$ord][7]);
            for ($oline=0; $oline< $orderLinesArrSize; $oline++){
                $conOLId = $resultArr[2][$t][$ord][7][$oline][0];
                $sql42 = "SELECT t1.id,t1.`name`, t1.qty, t1.price, t2.id AS multId, t2.`name` AS multName
                FROM con_ol_remarks t1 LEFT JOIN remarkmults t2 ON t1.fk_remarkmults=t2.id WHERE t1.fk_orderlines = '$conOLId' ";
                $rs42 = $conn->query($sql42);
                while ($row42 = $rs42->fetch_array(MYSQLI_NUM)) {
                    array_push($resultArr[2][$t][$ord][7][$oline][10], $row42);
                }
                $rs42->free();
            }
            
            
        } // end for $ord

        //---------------------
        
        $currCustId = $resultArr[1][$t][9];
        if($currCustId<0){$currCustId="1";}
        
        
        
        
        //OK now get customer Data
        // $sql45 = "SELECT t1.id,t1.`name`,t2.address,t2.area,'0' FROM customers t1 LEFT JOIN custdetails t2 ON t2.fk_customers=t1.id WHERE t1.id ='$currCustId'";
        
        $sql45 = "SELECT t1.id,t1.`name`,IFNULL(t1.address,''),IFNULL(t1.area,''), '0' FROM customers t1 WHERE t1.id ='$currCustId'";
        $rs45 = $conn->query($sql45);
        while ($row45 = $rs45->fetch_array(MYSQLI_NUM)) {
            $resultArr[3][$t][0] = $row45[0];
            $resultArr[3][$t][1] = $row45[1];
            $resultArr[3][$t][2] = $row45[2];
            $resultArr[3][$t][3] = $row45[3];
            $resultArr[3][$t][4] = $row45[4];
        }
        $rs45->free();
        
        
        
        
        
        
        if(sizeof($resultArr[3][$t]==0)){
            $resultArr[3][0][0] =[];   //cust delivery data and other notes
            $resultArr[3][0][0][0] = '-1';  // cust id
            $resultArr[3][0][0][1] = '';  // cust Name
            $resultArr[3][0][0][2] = '';  // cust address
            $resultArr[3][0][0][3] = '';  // cust area
            $resultArr[3][0][0][4] = '0.00';  // acc TOTAL
            $resultArr[3][0][0][5] = '0';
            $resultArr[3][0][0][6] = '0';
            $resultArr[3][0][0][7] = '0';
            $resultArr[3][0][0][8] = '0';
            
        }
        
        //$resultArr[4][$t]
        $resultArr[4][$t]  = array("-1","0",$DELIVERYDELAY_YELLOW,$DELIVERYDELAY_ORANGE,$DELIVERYDELAY_RED);
        
        
        $sql48 = "SELECT id,(UNIX_TIMESTAMP('$currDttm') - UNIX_TIMESTAMP(dttm)) AS myAccDelaySec,'$DELIVERYDELAY_YELLOW','$DELIVERYDELAY_ORANGE','$DELIVERYDELAY_RED' FROM accounts WHERE id=$curAccId";       
        $rs48 = $conn->query($sql48);
        while ($row48 = $rs48->fetch_array(MYSQLI_NUM)) {
            $resultArr[4][$t] = $row48;
        }
        $rs48->free();
        
        
        
        $currTotal = 0;
        $currBal = 0;
        for ($ord=0; $ord< $OrdersArrSize; $ord++){
            $orderLinesArrSize = sizeof($resultArr[2][$t][$ord][7]);
            for ($oline=0; $oline< $orderLinesArrSize; $oline++){
                $currTotal += $resultArr[2][$t][$ord][7][$oline][4];
                $currOLStage =  $resultArr[2][$t][$ord][7][$oline][5];
                if($currOLStage=="1" || $currOLStage=="2"){ $currBal += $resultArr[2][$t][$ord][7][$oline][4];}
                
                $olRemarksArrSize= sizeof($resultArr[2][$t][$ord][7][$oline][10]);
                for ($olrem=0; $olrem< $olRemarksArrSize; $olrem++){
                    $currTotal += $resultArr[2][$t][$ord][7][$oline][10][$olrem][3];
                    if($currOLStage=="1" || $currOLStage=="2"){ $currBal += $resultArr[2][$t][$ord][7][$oline][10][$olrem][3];}
                }//end for $olrem
                
                
            }//end for $oline2
            
            
        }//end for ord 2
        
        $resultArr[3][$t][4]= $currTotal;
        //--------------------2
        
        // $resultArr[3][$t][4]="0";
    }//end for t
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}













//================================================================================================================================

/*
 * 
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =  $( "#SLTIMOL_Partype" ).val();    //παρτυπε
	myPostArr[2] =   "3";   //Stage Filter
	myPostArr[3] =    convertHumanToMySqlDate( $('#SLTIMOL_DateAsked').val() );
	myPostArr[4] =   $( "#SLTIMOL_posts" ).val();   
	myPostArr[5] =   $( "#SLTIMOL_tbl" ).val();   
	myPostArr[6] =    convertHumanToMySqlDate( $('#SLTIMOL_ToDateAsked').val() );
 */






if ($ok == 1 && $param == "105_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    //$postFilter = $inParamsArr[1];
    //if($postFilter==""){$postFilter="%";}
    $parTypeFLT = $conn->real_escape_string($inParamsArr[1]);
    $stageFLT = $conn->real_escape_string($inParamsArr[2]);
    $askedDate= $conn->real_escape_string($inParamsArr[3]);
    $askedToDate= $conn->real_escape_string($inParamsArr[6]);
    
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedDate);
    // $ToDttm = getDatePlus24Hours($Fromdttm);
    $ToDttm1 = getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttm1);
    
    $postFLT = $conn->real_escape_string($inParamsArr[4]);
    $tableFLT = $conn->real_escape_string($inParamsArr[5]);
    
    
    
    if($stageFLT==""){$stageFLT="%";}
    if($parTypeFLT==""){$parTypeFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($tableFLT==""){$tableFLT="%";}
    
    $TodayBeginDttm = getTodayBeginDttm();
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
     
    $sql10 = "SELECT t1.id,t1.dttm,t1.shortname,t1.relevant,t1.cust_name,t1.tblname, t1.waitername, '0',' ',' '
                FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id
                WHERE t1.dttm>'$Fromdttm' AND  t1.dttm<='$ToDttm' AND t3.isactive=1  AND t1.iscanceled=0 AND t3.stage=3 
                AND t3.isactive=1 AND t3.isinvoice=0 AND t3.mydatatype='11.1' AND t3.stage=3";
    
    
    if($stageFLT!="%"){  $sql10.=" AND t3.stage ='$stageFLT'  "; }
    if($parTypeFLT!="%"){  $sql10.=" AND t3.`id`='$parTypeFLT'  "; }
    
    if($postFLT!="%"){  $sql10.=" AND t1.postid='$postFLT'  "; }
    if($tableFLT!="%"){  $sql10.=" AND t1.fktables='$tableFLT'  "; }
    
    
    $sql10.=" ORDER BY t1.dttm DESC";
    

    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $row10[10]=array();
        array_push(($resultArr), $row10);
    }
    $rs10->free();
    
    
    $currTotal=0;
    
    
    $resultArrSize = sizeof($resultArr);
    for ($t=0; $t< $resultArrSize; $t++){
        $curParId = $resultArr[$t][0];
        $currTotal=0;
        //$ParLinesArr= array();
        $sql20 = "SELECT id,itemname,qty,price,isextra,fk_orderlines FROM parlines WHERE fk_parastatika='$curParId'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            array_push(($resultArr[$t][10]), $row20);
            $currTotal += $row20[3];
        }
        $rs20->free();
        
        $resultArr[$t][7] = $currTotal;
        
        
    } // end for t
    
    
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    
    
    //$resultArr[0] = $sql10;
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}












if ($ok == 1 && $param == "105_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    //$sql10="SELECT id,`name` FROM partypes WHERE isactive=1 ORDER BY id;";
    
    /*
    $sql10 = "SELECT t1.id, t1.`name` 
              FROM partypes t1 LEFT JOIN pargroups t2 ON t1.fk_pargroups=t2.id 
              WHERE t1.isactive=1 AND t2.isactive=1 AND t2.isECR=1 AND t1.stage=3   
              ORDER BY t1.id";
    */
    $sql10 = "SELECT id,`name` 
              FROM partypes 
              WHERE isactive=1 AND isinvoice=0 AND mydatatype='11.1'  AND stage=3
              ORDER BY id";
        
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;  
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "105_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM posts WHERE isactive=1 ORDER BY reppr,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}






if ($ok == 1 && $param == "105_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $postFilter = $inParamsArr[1];
    if($postFilter==""){$postFilter="%";}
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM `tables` WHERE isactive=1 AND id>1 ";
    if($postFilter!="%"){  $sql10 .= "  AND fk_posts=$postFilter  ";  }
    $sql10 .= "  ORDER BY `name`+1,`name`";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}








if ($ok == 1 && $param == "105_40"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10 = "SELECT id, CONCAT(afm,'- ',`name`) AS custName 
              FROM customers 
              WHERE fk_customertypes=2 AND afm>1 AND isactive=1 
              ORDER BY `name`,afm,id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}













//================================================================================================================================

















if ($ok == 1 && $param == "110_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
  
    $postFilter = $conn->real_escape_string($inParamsArr[1]);
    if($postFilter==""){$postFilter="%";}
    $askedDate= $conn->real_escape_string($inParamsArr[2]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedDate);
    $ToDttm = getDatePlus24Hours($Fromdttm);
    

    $resultArr =  array();
    //                 0        1      2         3       4            5                                                                                         6   
    //               7           8                                9        10
    $sql10 = "SELECT t1.id, t2.id, t2.`name`, t1.dttm,t3.`name`, '' AS sxetika,(SELECT IFNULL(SUM(ammount),'0') FROM paymentlines WHERE fk_payments=t1.id) AS total , 
                IFNULL(t1.ol_ids, '...') , t1.fk_waiters, t2.fk_customers AS accCustId , t1.dttm 
                FROM payments t1 LEFT JOIN accounts t2 on t1.fk_accounts=t2.id LEFT JOIN `tables` t3 ON t2.fk_tables=t3.id  
                WHERE t1.dttm>='$Fromdttm' AND  t1.dttm<='$ToDttm' AND t3.fk_posts LIKE '$postFilter'  ORDER BY t1.dttm,t1.id;";
    
    
    /*
    if($DebugON=="1" && $debugParam==$param){
        $DebugTxt = "jresponder  param:$param    sql10:  $sql10";
        $DebugTxt =  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
*/
    
   
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $row10[11] = array();
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
   
    $resultArrSize = sizeof($resultArr);
    for ($n=0; $n< $resultArrSize; $n++){
        $currPayId = $resultArr[$n][0];
        $currOLids = $resultArr[$n][7];
        if($currOLids==""||$currOLids==","||$currOLids==",,"||$currOLids==",,,"||$currOLids==",,,,"||$currOLids==",,,,,"){$currOLids="-1";}
        
        //error_log("JREPONDER currOLids:  $currOLids", 0);
        
        $SxetikaArr = array();
        
        $sql20 = "SELECT  DISTINCT(t2.shortname), t2.id 
                  FROM parlines t1 LEFT JOIN parastatika t2 ON t1.fk_parastatika=t2.id LEFT JOIN parseires t3 ON t2.fk_parseires=t3.id LEFT JOIN partypes t4 ON t3.fk_partypes=t4.id 
                  WHERE t1.fk_orderlines IN ($currOLids) AND t4.stage>1";  
        
        
        
        //error_log("JRESPONDER 2451  sql20: $sql20", 0);
        
        
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            array_push($SxetikaArr, $row20[0]);
        }
        $rs20->free();
        
        $SxetikaArrSTR = implode(',', $SxetikaArr);
        $resultArr[$n][5] = $SxetikaArrSTR;
        
        
        
        $PayLinesArr = array();
        $sql30 = "SELECT IFNULL(t2.id,'-1'),t1.id,t1.`name`,IFNULL(t2.ammount,'0') FROM paytypes t1 LEFT JOIN paymentlines t2 ON t2.fk_paytypes=t1.id WHERE t2.fk_payments='$currPayId';";
        
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            array_push($PayLinesArr, $row30);
        }
        $rs30->free();
        
        $resultArr[$n][11] = $PayLinesArr;
        
    }//end for n
   
   
   $conn->close();  
    $RequestServed = 1;   echo json_encode($resultArr);
}




//--------------------------------------------------------------------------------------------




/*
 * 	myPostArr[0] = '-1';
	myPostArr[1] = $('#SALESPARPAY_paytype').val();
	myPostArr[2] =    convertHumanToMySqlDate( $('#SALESPARPAY_DateAsked').val() );
	myPostArr[3] =    convertHumanToMySqlDate( $('#SALESPARPAY_DateAsked').val() );
	myPostArr[4] = $('#SALESPARPAY_Partype').val();
	myPostArr[5] = $('#SALESPARPAY_tbl').val();
	myPostArr[6] = validatefixNum($('#SALESPARPAY_tbl').val());
	myPostArr[7] = validatefixNum($('#SALESPARPAY_tbl').val());
	
 */


if ($ok == 1 && $param == "112_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $paytypeFLT = $conn->real_escape_string($inParamsArr[1]);
    $parastSeiraFLT = $conn->real_escape_string($inParamsArr[4]);
    $tblFLT = $conn->real_escape_string($inParamsArr[5]);
    
    if($paytypeFLT==""){$paytypeFLT="%";}
    if($parastSeiraFLT==""){$parastSeiraFLT="%";}
    if($tblFLT==""){$tblFLT="%";}
    
    //$MinVal = $conn->real_escape_string($inParamsArr[6]);
    //$MaxVal = $conn->real_escape_string($inParamsArr[7]);
    
    //if($MinVal>$MaxVal){$MinVal=$MaxVal;}
   
    $askedDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    $Fromdttm = getBeginDttmOfDate($askedDate);
    $ToDttm12oclock = getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttm12oclock);
    
    
    $resultArr =  array();
    /*
    //                 0        1      2         3       4            5                                                                                         6
    //               7           8                                9        10
    $sql10 = "SELECT t1.id, t2.id, t2.`name`, t1.dttm,t3.`name`, '' AS sxetika,(SELECT IFNULL(SUM(ammount),'0') FROM paymentlines WHERE fk_payments=t1.id) AS total ,
                IFNULL(t1.ol_ids, '...') , t1.fk_waiters, t2.fk_customers AS accCustId , t1.dttm
                FROM payments t1 LEFT JOIN accounts t2 on t1.fk_accounts=t2.id LEFT JOIN `tables` t3 ON t2.fk_tables=t3.id
                WHERE t1.dttm>='$Fromdttm' AND  t1.dttm<='$ToDttm' AND t3.fk_posts LIKE '$postFilter'  ORDER BY t1.dttm,t1.id;";
    
    */
    
    //------------------------------------------------------
    
    //                  0      1         2              3        44          5                                                                                     6
    //               7                      8                                9             10 
    $sql10 = "SELECT t1.id, t2.id , t2.shortname, t1.dttm, t5.`name`, t2.shortname AS sxetika, (SELECT IFNULL(SUM(ammount),'0') FROM paymentlines WHERE fk_payments=t1.id) AS total ,
                  t2.cust_name,  t2.waitername ,  t2.fk_customers AS accCustId , t1.dttm 
              FROM payments t1  LEFT JOIN parastatika t2 ON t1.fk_parastatika=t2.id  LEFT JOIN parseires t3 ON t2.fk_parseires=t3.id 
                  LEFT JOIN `tables` t5 ON t2.fk_tables=t5.id 
              WHERE  t1.dttm>='$Fromdttm' AND  t1.dttm<='$ToDttm' ";
    
    if($parastSeiraFLT!="%"){  $sql10.=" AND t3.id='$parastSeiraFLT'  "; }
   
    if($tblFLT!="%"){  $sql10.=" AND t5.id='$tblFLT'  "; }
    $sql10 .=" ORDER BY t1.dttm DESC";
    
    
    
     if($DebugON=="1" && $debugParam==$param){
         $DebugTxt = "jresponder  param:$param    sql10:  $sql10";
         $DebugTxt =  $conn->real_escape_string($DebugTxt);
         $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
         $conn->query($sql_debug);
     }
     
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $row10[11] = array();
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    //    if($paytypeFLT!="%"){  $sql10.=" AND t4.id='$paytypeFLT'  "; }
    /*
     *  $MinVal = $conn->real_escape_string($inParamsArr[6]);
      $MaxVal = $conn->real_escape_string($inParamsArr[7]);
    
     */
    
 
    
    $resultArrSize = sizeof($resultArr);
    for ($n=0; $n< $resultArrSize; $n++){
        $currPayId = $resultArr[$n][0];
        
        $currPayTypesIds = array("0");
        $PayLinesArr = array();
        
        $sql30 = "SELECT t1.id,t2.id, t2.`name`,IFNULL(t1.ammount,'0')    
                FROM paymentlines t1 LEFT JOIN paytypes t2 ON t1.fk_paytypes=t2.id 
                WHERE t1.fk_payments='$currPayId' ORDER BY t1.id ";
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            array_push($PayLinesArr, $row30);
            array_push($currPayTypesIds, $row30[1]);
        }
        $rs30->free();
        
        
        $currPayTypesIdsSTR = implode (",", $currPayTypesIds);

        $sql35 = "SELECT '-1', id,`name`,'0'  FROM paytypes WHERE isactive=1 AND  id NOT IN($currPayTypesIdsSTR)";
        /*
        if($DebugON=="1"  && $debugParam==$param){
            $DebugTxt = $conn->real_escape_string("jresponder $param  sql35: $sql35");
            $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
        */
        
        $rs35 = $conn->query($sql35);
        while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
            array_push($PayLinesArr, $row35);
        }
        $rs35->free();
        
        
        
        $resultArr[$n][11] = $PayLinesArr;
    }//end for n
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}





/*
if ($ok == 1 && $param == "112_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();

    $sql10 = "SELECT id,`name`, cashcardcredit FROM paytypes WHERE isactive=1 ORDER BY id";
    
       
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}
*/








if ($ok == 1 && $param == "112_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();

  
    $sql10 = "SELECT t1.id,t2.`name`
              FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id 
              WHERE t1.isactive=1 AND t2.isactive=1 AND t2.stage=3 AND t2.salesjournal=1 
              ORDER BY t1.id";
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}



















//*************************************************************************************************
//114

/*
 * var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( USER_ID );
	myPostArr[2] = validatefix( $('#SLSPOSPAY_Waiter').val() );
	myPostArr[3] = validatefix( $('#SLSPOSPAY_Table').val() );
	myPostArr[4] = validatefix( $('#SLSPOSPAY_CommandStatus').val() );
	myPostArr[5] = convertHumanToMySqlDateTime( $('#SLSPOSPAY_IssueDateFrom').val()+' 00:00:00' );
	myPostArr[6] = convertHumanToMySqlDateTime( $('#SLSPOSPAY_IssueDateTo').val()+' 23:59:59' );
	myPostArr[7] = validatefix( $('#SLSPOSPAY_Paytype').val() );
 */




if ($ok == 1 && $param == "114_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $UserId= $conn->real_escape_string($inParamsArr[1]);
    $waiterId= $conn->real_escape_string($inParamsArr[2]);
    $TableId= $conn->real_escape_string($inParamsArr[3]);
    $myCommandStatus = $conn->real_escape_string($inParamsArr[4]);
    $issueFrom= $conn->real_escape_string($inParamsArr[5]);
    $issueTo= $conn->real_escape_string($inParamsArr[6]);
    $payTypeId= $conn->real_escape_string($inParamsArr[7]);
      
    if($waiterId==""){ $waiterId="%"; }
    if($TableId==""){ $TableId="%"; }
    if($myCommandStatus==""){ $myCommandStatus="%"; }
    if($payTypeId==""){ $payTypeId="%"; }
       // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    
    $RestBeginDate = getBeginDttmOfDate($issueFrom);
    $RestEndDttm01 = getBeginDttmOfDate($issueTo);
    $RestEndDttm  = getDatePlus24Hours($RestEndDttm01);
    
    
    
    $PAROXOSID = "1";   //1  =NONE
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    $sql10 = "SELECT  t1.id, t1.ammount, t1.psign, 
                    t2.id AS pmId, t2.dttm AS pmDttm, 
                    t3.id AS ptId, t3.`name` AS ptName, 
                    t4.id AS parId, CONCAT(t7.shortname,'-',t4.parnum) AS parNum, t4.mydatamark AS parMark,
                    t5.id AS wId, t5.`name` AS wName, 
                    t6.id AS tblId, t6.`name` AS tblName ,
                    t1.aadestatus , t1.aadetransactionid 
              FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id LEFT JOIN paytypes t3 ON t1.fk_paytypes=t3.id  
                LEFT JOIN parastatika t4 ON t2.fk_parastatika=t4.id  LEFT JOIN waiters t5 ON t2.fk_waiters=t5.id 
                LEFT JOIN `tables` t6 ON t4.fk_tables=t6.id  LEFT JOIN parseires t7 ON t4.fk_parseires=t7.id 
              WHERE t1.id>1  AND t2.id>1 AND t3.cashcardcredit=2 AND  t2.dttm>='$RestBeginDate' AND t2.dttm<='$RestEndDttm' 
                    AND t3.isactive=1 AND t5.isactive=1 AND  t6.isactive=1  
             ";
    if($waiterId!="%"){$sql10 .= " AND t5.id='$waiterId'   ";}
    if($TableId!="%"){$sql10 .= " AND t6.id='$TableId'   ";}
    if($payTypeId!="%"){$sql10 .= " AND t3.id='$payTypeId'   ";}
    
    if($myCommandStatus!="%" && $myCommandStatus=="1"){$sql10 .= " AND t1.aadestatus='success'   ";}
    if($myCommandStatus!="%" && $myCommandStatus=="0"){$sql10 .= " AND (t1.aadestatus='NONE' OR t1.aadestatus='pending')   ";}
    if($myCommandStatus!="%" && $myCommandStatus=="9"){$sql10 .= " AND t1.aadestatus='failure'   ";}
  
    
    
    
    $sql10 .= " ORDER BY t2.dttm DESC,t2.id DESC, t1.id DESC";
    

    if($DebugON=="1"  && $debugParam==$param){
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = $conn->real_escape_string("param: $param    sql10:  $sql10");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    

    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}










if ($ok == 1 && $param == "114_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $resultArr =  array();
    $sql10="SELECT id, `name` FROM waiters WHERE id>0 AND isactive=1 ORDER BY `name`,id";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}











if ($ok == 1 && $param == "114_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $resultArr =  array();
    $sql10="SELECT id, `name` FROM `tables` WHERE id>1 AND isactive=1 ORDER BY `name`+0,`name`,id";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "114_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $resultArr =  array();
    $sql10="SELECT id, `name` FROM `paytypes` WHERE id>1 AND isactive=1 AND cashcardcredit=2 ORDER BY `name`,id";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}







//*******************************************************************************




if ($ok == 1 && $param == "116_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$resultArr =  array();
    $resultStr = "";
    $sql10="SELECT id, `data` FROM `jsonvault` WHERE `param`='PAROXOS_PENDIG_DELTIA' ORDER BY id DESC LIMIT 1";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        //array_push($resultArr, $row10);
        $resultStr =  $row10[1];
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    //echo json_encode($resultStr);
    echo ($resultStr);
}










if ($ok == 1 && $param == "116_05"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $resultArr =  array();
    
    $PAROXOSID="1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    $myParoxosCompanyAFM="000000000";
    $sql105 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_VATNUMBER'";
    $rs105 = $conn->query($sql105);
    while ($row105 = $rs105->fetch_array(MYSQLI_NUM)) {
        $myParoxosCompanyAFM = $row105[1];
    }
    $rs105->free();
    
    
    $myParoxosCompanyBranch = "0";
    $sql105 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_BRANCH'";
    $rs105 = $conn->query($sql105);
    while ($row105 = $rs105->fetch_array(MYSQLI_NUM)) {
        $myParoxosCompanyBranch = $row105[1];
    }
    $rs105->free();
    
    
    $myParoxosApiKEY = "NONE";
    $sql110 = "SELECT id, IF(testmode=0, apiurl , test_apiurl) AS myUrl, IF(testmode=0, par_key, test_parkey) AS myKey FROM paroxoi WHERE id=$PAROXOSID";
    $rs110 = $conn->query($sql110);
    while ($row110 = $rs110->fetch_array(MYSQLI_NUM)) {
        $myParoxosApiUrlBASE =  "https://".$row110[1];
        $myParoxosApiKEY = "Bearer ".$row110[2];
    }
    $rs110->free();
    
    
    
    
    $resultArr[0] = $PAROXOSID;
    $resultArr[1] = $myParoxosCompanyAFM;
    $resultArr[2] = $myParoxosCompanyBranch;
    $resultArr[3] = $myParoxosApiKEY;
    

    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}










//-----------------------------------------------------------------------------------------------


if ($ok == 1 && $param == "130_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $askedDate= $conn->real_escape_string($inParamsArr[1]);
    $askedToDate= $conn->real_escape_string($inParamsArr[2]);
    
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedDate);
    $ToDttm1 = getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttm1);
    $postFLT = $conn->real_escape_string($inParamsArr[3]);
    $tableFLT = $conn->real_escape_string($inParamsArr[4]);
    $parSeiraFLT = $conn->real_escape_string($inParamsArr[5]);

    if($stageFLT==""){$stageFLT="3";}
    if($postFLT==""){$postFLT="%";}
    if($tableFLT==""){$tableFLT="%";}
    
    //$TodayBeginDttm = getTodayBeginDttm();
    
    $Fromdttm = getBeginDttmOfDate($askedDate);
    $ToDttm1 = getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttm1);

    if($parSeiraFLT==""){$parSeiraFLT="3";}
    
    if($postFLT==""){$postFLT="%";}
    if($tableFLT==""){$tableFLT="%";}
    
    $TodayBeginDttm = getTodayBeginDttm();
    
    
    $TodayBeginDttm = getTodayBeginDttm();
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    
    $sql10 = "SELECT t1.id,t1.dttm,t1.shortname,t1.relevant,t1.cust_name,t1.tblname, t1.waitername, '0',' ',' ' 
                FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id 
                   LEFT JOIN `tables` t4 ON t1.fk_tables=t4.id LEFT JOIN posts t5 ON t4.fk_posts=t5.id 
                WHERE t1.dttm>='$Fromdttm' AND t1.dttm<='$ToDttm'  AND t1.iscanceled='0'  
                AND t2.isactive=1 AND t3.isactive=1   ";
    
    
    if($parSeiraFLT!="%"){  $sql10.=" AND t2.`id`='$parSeiraFLT'  "; }
    
    
    if($postFLT!="%"){  $sql10.=" AND t5.id='$postFLT'  "; }
    if($tableFLT!="%"){  $sql10.=" AND t4.id='$tableFLT'  "; }
    
    
    $sql10.=" ORDER BY t1.dttm DESC";
    
    
    
    if($DebugON=="1" && $debugParam==$param){
        $DebugTxt = "jresponder  param:$param    sql10:  $sql10";
        $DebugTxt =  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $row10[10]=array();
        array_push(($resultArr), $row10);
    }
    $rs10->free();
    
       
    $currTotal=0;
    
    
    $resultArrSize = sizeof($resultArr);
    for ($t=0; $t< $resultArrSize; $t++){
        $curParId = $resultArr[$t][0];
        $currTotal=0;
        //$ParLinesArr= array();
        $sql20 = "SELECT id,itemname,qty,price,isextra,fk_orderlines FROM parlines WHERE fk_parastatika='$curParId'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            array_push(($resultArr[$t][10]), $row20);
            $currTotal += $row20[3];
        }
        $rs20->free();
        
        $resultArr[$t][7] = $currTotal;
        
        
        } // end for t
     
        
        
    //$resultArr[0] = $sql10;
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}









if ($ok == 1 && $param == "130_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $askedDate= $conn->real_escape_string($inParamsArr[1]);
    $askedToDate= $conn->real_escape_string($inParamsArr[2]);
    $Fromdttm = getBeginDttmOfDate($askedDate);
    $ToDttm1 = getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttm1);
    
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    //$sql10="SELECT id,`name` FROM partypes WHERE isactive=1 ORDER BY id;";
    
    
    $PAROXOSID = "1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    
    $TAMEIAKH_MAT = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'TAMEIAKH_MAT'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $TAMEIAKH_MAT = $row100[1];     }
    $rs100->free();

    
    
    $sql10 = "SELECT t1.id,t1.`name` FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id LEFT JOIN pargroups t3 ON t1.fk_pargroups=t3.id 
                    WHERE t1.isactive=1 AND t2.isactive=1 AND t3.isactive=1 AND  t1.lastnum>0  AND  t2.valmult=1 AND t2.stage<=4   ";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}




//-----------------------------------------------------------------------------------------------------




if ($ok == 1 && $param == "140_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $id=  $conn->real_escape_string($inParamsArr[0]);
    $DateAsked =  $conn->real_escape_string($inParamsArr[2]);
    $statusAsked =  $conn->real_escape_string($inParamsArr[1]);
    if($statusAsked==""){$statusAsked="%";}
    
    $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    $sql10 = "SELECT t1.id,t1.dttm, t1.msg, t1.isdelivered, t1.deliverydttm,
                        t2.id AS wcpostId, t2.`name` AS wcpostName,
                        t3.id AS wId, t3.`name` AS wname,
                        t4.id AS statusId, t4.`name` AS statusName       
              FROM wcalls t1 LEFT JOIN wcallposts t2 ON t1.fk_wcallposts=t2.id LEFT JOIN waiters t3 ON t1.fk_waiters=t3.id 
                LEFT JOIN wcallstatus t4 ON t1.fk_wcallstatus=t4.id   
              WHERE DATE(t1.dttm) = '$DateAsked'  AND fk_tables=1 ";
    if($statusAsked!="%"){ $sql10 .= " AND t4.id='$statusAsked'"; }
    $sql10 .= " ORDER BY t1.dttm DESC";
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = $conn->real_escape_string("param: $param    sql10:  $sql10");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
  
     
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    

    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}








if ($ok == 1 && $param == "140_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    /*
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    */
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM wcallstatus WHERE isactive=1 ORDER BY reppr,`name`,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}










//==================================================================================================

if ($ok == 1 && $param == "150_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    error_log("==CURL TO RSYSTEM3 CLOUD GO!!!!  == ",0);
    
    $currDttm = getCurrentMysqlDateTime();
    $currBeginDttm = getBeginDttmOfDate($currDttm);
    
    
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
        $DataToServerArr[0] = "DOWNLOAD_RSYSTEMCLOUD_DATA";
        $DataToServerArr[1] = $RSYSTEM3CLOUD_SECRET;
        
        $resultArr = array();
        
        /*
        if($DebugON=="1" && $debugParam==$param){
            $DebugTxt = "jresponder  param:$param  RSYSTEM3CLOUD_ADDRESS:$RSYSTEM3CLOUD_ADDRESS   RSYSTEM3CLOUD_SECRET:$RSYSTEM3CLOUD_SECRET ";
            $DebugTxt =  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        */
        
        
        
        $currURL = 'https://'.$RSYSTEM3CLOUD_ADDRESS.'/admin/jdataout.php';
        
        error_log("==CURL==  $currURL ",0);
        
       // $ch = curl_init($currURL);
        $ch = curl_init();
        //$ch = curl_init($currURL);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt ($ch, CURLOPT_SSL_VERIFYHOST, false);
        
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $currURL);
        
        $jsonDataEncoded = json_encode($DataToServerArr);
        
        
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonDataEncoded);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        
        
        $result = curl_exec($ch);
        sleep(1);
        if(curl_errno($ch)){
            error_log("CURL ERROR.. ".curl_error($ch),0);  
        }else{
           //$JsonStrResult = substr(trim($result),0, -1);
           $JsonStrResult = trim($result);
           // $JsonStrResult2 = trim($JsonStrResult);
           // error_log("CURL result: $result",0);
           // error_log("CURL JsonStrResult: $JsonStrResult",0);
           // error_log("CURL JsonStrResult2: $JsonStrResult2",0);
           echo($JsonStrResult);
        }
        
        curl_close($ch);
        
        
        
        
    }//end if ($RSYSTEM3CLOUD_ADDRESS != "0.0.0.0"){
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    // $resultArr =  array();
    // $resultArr[0] = "SUCCESS";
    // echo json_encode($resultArr);
    $RequestServed = 1;  
}







//****************************************************************************************************


//----------------180----------------------------------------------------------------------------------------------

/*
 *   
    TourSystem-----------------------
    $sql10 = "SELECT t1.id, t1.dttm, t1.parnum, t1.relparid, t1.relpar, t1.mydataok, IFNULL(t1.mydatamark,'NONE') AS mydatamark, IFNULL(t1.mydatarelmark,'') AS mydatarelmark,
                IFNULL(t1.remarks,'') AS remarks ,
                t2.id AS slpId, t2.`name` AS slpName, t2.ypokatastimacode AS slpypokcode,
                t3.id AS compId, t3.`name` AS compName, t3.mydatauname AS compMydatausername, t3.mydatapswd AS compMydataPswd, t3.afm AS compAFM,
                t4.id AS parsId, t4.`name` AS parsName , t4.seira AS parsSeira,
                t5.id AS custId, t5.`name` AS custName, t5.afm AS custAFM   ,
                '0' AS parAmmount ,
                t6.id AS ptId, t6.shortcode AS ptShortcode  , t6.mydata AS parMydata, t6.mydataxarakt AS porMyDataXarakt ,
                t1.mydatauid , t1.mydataremarks
                 FROM parastatika t1 LEFT JOIN salepoints t2 ON t1.fk_salepoints=t2.id  LEFT JOIN companies t3 ON t2.fk_companies=t3.id
                    LEFT JOIN parseires t4 ON t1.fk_parseires=t4.id  LEFT JOIN customers t5 ON t1.fk_customers=t5.id
                    LEFT JOIN partypes t6 ON t4.fk_partypes=t6.id
               WHERE t1.id>1 AND t3.ismydata=1 AND t1.dttm>='$issueFrom' AND t1.dttm<='$issueTo'  ";
 */



if ($ok == 1 && $param == "180_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $UserId= $conn->real_escape_string($inParamsArr[1]);
    $ParTypeFLT= $conn->real_escape_string($inParamsArr[2]);
    $ParGroupFLT= $conn->real_escape_string($inParamsArr[3]);
    $SeiraFLT= $conn->real_escape_string($inParamsArr[4]);
    $searchFlt= $conn->real_escape_string($inParamsArr[5]);
    $issueFrom= $conn->real_escape_string($inParamsArr[6]);
    $issueTo= $conn->real_escape_string($inParamsArr[7]);
    $myDataStatus = $conn->real_escape_string($inParamsArr[8]);
    $TableId = $conn->real_escape_string($inParamsArr[9]);
    
    
    if($SeiraFLT==""){ $SeiraFLT="%"; }
    if($ParTypeFLT==""){ $ParTypeFLT="%"; }
    if($ParGroupFLT==""){ $ParGroupFLT="%"; }
    if($searchFlt==""){ $searchFlt="%"; }
    if($myDataStatus==""){ $myDataStatus="%"; }
    if($TableId==""){ $TableId="%"; }

    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();

    
    $RestBeginDate = getBeginDttmOfDate($issueFrom);
    $RestEndDttm01 = getBeginDttmOfDate($issueTo);
    $RestEndDttm  = getDatePlus24Hours($RestEndDttm01);
    
    
    
    
    
    $PAROXOSID = "1";   //1  =NONE
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    
    
    
    
    
    $MYDATA_AFM = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='MYDATA_AFM';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $MYDATA_AFM = $row100[1];
    }
    $rs100->free();
    
    $MYDATA_YPOK = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='MYDATA_YPOK';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $MYDATA_YPOK = $row100[1];
    }
    $rs100->free();
    
    
    
    
    
    
    $sql10 = "SELECT  t1.id, t1.dttm, t1.shortname, '' AS relParNames, IFNULL(relevantparids,'0') AS relparid, 
                    IF((t1.mydataok='1' OR paroxosok='1'),'1','0') AS mydataParoxosOK, 
                    IFNULL(t1.mydatamark,'NONE') AS mydatamark,
 
                    '' AS mydatarelmark,

                    IFNULL(t1.remarks,'') AS remarks ,
                    t2.id AS seiraId, LEFT(t2.`name`,25) AS seiraName, 
                    t3.id AS ptypeId, t3.`name` AS ptypeName, 
                    t4.id AS pgroupId, t4.`name` AS pgroupName,
                    t5.id AS custid, t1.cust_name, t1.cust_afm ,  
                    t1.mydatauid , t1.mydataremarks, 
                    t1.totalgrossval AS parAmmount,
                    '$MYDATA_AFM' AS CompAFM, '$MYDATA_YPOK' AS CompYpok ,   
                    t5.ypokat AS CustYpokat, t5.countrycode AS CustCountryCode   , 
                    IFNULL(t1.mydatauid,'NONE') AS parastUid ,  IFNULL(t1.mydataremarks,'NONE') AS parasMydataRemarks ,
                    t6.id AS tblId, t6.`name` AS tblName , '' AS errorHistory 
            FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id LEFT JOIN pargroups t4 ON t2.fk_pargroups=t4.id 
                   LEFT JOIN customers t5 ON t1.fk_customers=t5.id  LEFT JOIN `tables` t6 ON t1.fk_tables=t6.id
            WHERE t1.id>1  AND (t2.directmydata=1 OR t2.paroxos=1)  AND t1.dttm>='$RestBeginDate' AND t1.dttm<='$RestEndDttm'  ";
    

    
  
    if($ParGroupFLT!="%"){$sql10 .= " AND t4.id='$ParGroupFLT'   ";}
    if($ParTypeFLT!="%"){$sql10 .= " AND t3.id='$ParTypeFLT'   ";}
    if($SeiraFLT!="%"){$sql10 .= " AND t2.id='$SeiraFLT'   ";}
    
    if($myDataStatus!="%"){
        
        if($PAROXOSID=="1"){  $sql10 .= " AND t1.mydataok='$myDataStatus'  AND t3.mydata!='0' ";   }
        if($PAROXOSID>"1"){  $sql10 .= " AND  t1.paroxosok='$myDataStatus' AND t3.mydata='0'  "; }
    
    }
    
    
    
    
    
    
    
    
    if($TableId!="%"){$sql10 .= " AND t6.id='$TableId'   ";}
    
      
    
    if($searchFlt!="%"){$sql10 .= " AND (t1.shortname LIKE '%$searchFlt%' OR t1.mydatamark  LIKE '%$searchFlt%') ";}
    $sql10 .= " ORDER BY t1.dttm, t1.id ";
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $currDttm = getCurrentMysqlDateTime();
        $DebugTxt = $conn->real_escape_string("param: $param    sql10:  $sql10");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
  
    
    
    
    $resultArrArrSize = sizeof($resultArr);
    for ($i=0; $i< $resultArrArrSize; $i++){
        $currParId = $resultArr[$i][0];
        
        $currParRel_MARKsArr = array();
        $currParRel_ParnamesArr = array();
        
        
        $RelParMarks = "";
        $sql25 = "SELECT t1.id, t2.id, t2.mydatamark, t2.shortname 
                  FROM parastrelevant t1 LEFT JOIN parastatika t2 ON t1.relparid=t2.id 
                  WHERE t1.fk_parastatika=$currParId ";
        $rs25 = $conn->query($sql25);
        while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
            array_push($currParRel_MARKsArr, $row25[2]);
            array_push($currParRel_ParnamesArr, $row25[3]);
           
        }
        $rs25->free();
        
        
        $currParRel_MARKsArrSize = sizeof($currParRel_MARKsArr);
        $currParRel_ParnamesArrSize = sizeof($currParRel_ParnamesArr);
        
        if($currParRel_MARKsArrSize>0){
            $resultArr[$i][7] =  implode (",", $currParRel_MARKsArr);
        }
        
        if($currParRel_ParnamesArrSize>0){
            $resultArr[$i][3] =  implode (",", $currParRel_ParnamesArr);
        }  
        
        
        
       //Error History:
       $errorHistoryText = "";
       $sql26 = "SELECT id, CONCAT(errorcode,'-',errordetails) FROM parasterrors WHERE fk_parastatika=$currParId ORDER BY id";
       $rs26 = $conn->query($sql26);
       while ($row26 = $rs26->fetch_array(MYSQLI_NUM)) {
           $errorHistoryText .= "   \n".$row26[1];
       }
       $rs26->free();
        
        
       $resultArr[$i][29] = $errorHistoryText;
    }
    
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}










if ($ok == 1 && $param == "180_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $resultArr =  array();
    $sql10="SELECT id, `name` FROM partypes WHERE id>0 AND isactive=1 AND mydata='1' AND is_tameiaki=0 ORDER BY stage,`name`,id";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "180_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $id= $conn->real_escape_string($inParamsArr[0]);
   // $CompFilter= $conn->real_escape_string($inParamsArr[1]);
   // if($CompFilter==""){$CompFilter="%";}
   // $UserId = $conn->real_escape_string($inParamsArr[2]);
    
    $resultArr =  array();
    $sql10="SELECT id, `name` FROM pargroups WHERE id>0 AND isactive=1 ";
    //if($CompFilter!="%"){ $sql10 .=" AND fk_companies='$CompFilter' ";}
    $sql10.="  ORDER BY id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}










if ($ok == 1 && $param == "180_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $ParTypeFLT = $conn->real_escape_string($inParamsArr[1]);
    if($ParTypeFLT==""){$ParTypeFLT="%";}
    $ParGroupFLT= $conn->real_escape_string($inParamsArr[2]);
    if($ParGroupFLT==""){$ParGroupFLT="%";}
    
    $UserId = $conn->real_escape_string($inParamsArr[3]);
    

    $resultArr =  array();
    
    $sql10 = "SELECT t1.id,CONCAT(t1.shortname,'-',t1.`name`)
              FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id  LEFT JOIN pargroups t3 ON t1.fk_pargroups=t3.id  
              WHERE t1.isactive=1 AND t2.isactive=1 AND t2.mydata=1  AND (t1.directmydata=1 OR t1.paroxos=1)";
    if($ParTypeFLT!="%"){ $sql10 .=" AND t1.fk_partypes='$ParTypeFLT' ";}
    if($ParGroupFLT!="%"){ $sql10 .=" AND t1.fk_pargroups='$ParGroupFLT' ";}
    $sql10.="  ORDER BY t1.id";
    
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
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
    
    $resultArr =  array();
    $sql10="SELECT id, `name` FROM `tables` WHERE id>1 AND isactive=1 ORDER BY `name`+0,`name`,id";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}






//****************************************************************************************************















if ($ok == 1 && $param == "200_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
     
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
   // $sql10="SELECT id,`name`,reppr,isactive,fk_vat FROM itemgroups WHERE id>1 ORDER BY reppr,`name`,id;";
    $sql10="SELECT t1.id,t1.`name`,t1.reppr,t1.isactive,t2.id AS vatId, t2.`val` AS vatVal  , t3.id AS mydataId, t3.`name` AS mydataName 
            FROM itemgroups t1 LEFT JOIN vat t2 ON t1.fk_vat=t2.id  LEFT JOIN mydataitemcats t3 ON t1.fk_mydataitemcats=t3.id  
            WHERE t1.id>1     
            ORDER BY t1.reppr,t1.`name`,t1.id;";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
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
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id, CONCAT(`name`,' ',val) FROM vat WHERE isactive=1 ORDER BY id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;  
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
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id, CONCAT(`name`,' - ',mydata) FROM mydataitemcats WHERE isactive=1 ORDER BY id";
    
     //  if($DebugON=="1" && $debugParam==$param){error_log("JRESPONDER 200_30  sql10: $sql10",0);}
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "200_40"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
   /*
    $sql10 = "SELECT t1.id, CONCAT(t1.`name`,'-(',t2.val,'%)') AS depName 
              FROM tameiakideps t1 LEFT JOIN vat t2 ON t1.fk_vat = t2.id
              WHERE t1.isactive=1";
    */
    
    $sql10 = "SELECT t1.id, 
              IF(t1.id>1,  CONCAT(t1.`name`,'-(',t2.val,'%)')  , t1.`name` )AS depName , t2.id AS vatId   
              FROM tameiakideps t1 LEFT JOIN vat t2 ON t1.fk_vat = t2.id  
              WHERE t1.isactive=1";
    

    //  if($DebugON=="1" && $debugParam==$param){error_log("JRESPONDER 200_30  sql10: $sql10",0);}
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}































if ($ok == 1 && $param == "202_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $itemGroupsFLT="%";
    $id= $conn->real_escape_string($inParamsArr[0]);
    $itemGroupsFLT= $conn->real_escape_string($inParamsArr[1]);
    
    if($itemGroupsFLT==""){$itemGroupsFLT="%";}
    
    
    $resultArr =  array();
    
    $sql10="SELECT t1.id, t1.`name`, t1.reppr, t1.isactive, t1.btncolor,
            t2.id,t2.`name`,t2.isactive,
            t1.fk_vat, t1.autoremarks,   
            t3.id, CONCAT(t3.`name`,' ',t3.val) AS vatName ,
            t1.fk_mydataitemcats  , t2.fk_mydataitemcats AS usualMydataCat  
            FROM itemcats t1 LEFT JOIN itemgroups t2 ON t1.fk_itemgroups=t2.id LEFT JOIN vat t3 ON t1.fk_vat=t3.id  
            WHERE t1.id>1 AND t2.Id>1  ";
    if($itemGroupsFLT!="%"){
        $sql10.= " AND t2.id = '$itemGroupsFLT' ";
    }


    $sql10.= "ORDER BY t2.reppr,t2.`name`,t1.reppr,t1.`name`,t1.id;";
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   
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
    
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,fk_vat,fk_mydataitemcats FROM itemgroups WHERE id>1 ORDER BY reppr,`name`,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}











if ($ok == 1 && $param == "204_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
   
    $id= $inParamsArr[0];
    
    
    $grpFilter =  $conn->real_escape_string($inParamsArr[1]);
    $catFilter =  $conn->real_escape_string($inParamsArr[2]);
    if($grpFilter==""){$grpFilter="%";}
    if($catFilter==""){$catFilter="%";}
    
    
    //$currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();

    
    $sql10 = "SELECT  t1.id,t1.`name`,t1.name2,t1.reppr,t1.isactive,IFNULL(t1.btncolor,'#eeeeec'),IFNULL(t1.longname,''),t1.erpcode,
                            t2.Id AS catId, t2.`name`AS catName,
                            t3.id AS srvId, t3.`name` AS srvName,
                            t1.isforsale,  t1.tocloud  ,
                            t5.id AS mydataId, t5.`name` AS mydataName , t6.id AS mmId, t6.`name` AS mmName , t2.fk_mydataitemcats AS catUsualMydata,
                            t1.cashdep ,
                            t4.id AS groupId , t4.`name` AS groupName  ,
                            t6.multsremarks AS mmMultsRems ,
                            IFNULL(t2.fk_vat,'3') AS vatId , 'NONE' AS temp1, 'NONE' AS temp2 , 'pricesarr' AS temp3 ,
                            t7.id AS tamdepId,  t7.`name` AS tamdepName      
              FROM  items t1 LEFT JOIN itemcats t2 ON t1.fk_itemcats=t2.id LEFT JOIN serveorder t3 ON t1.fk_serveorder=t3.id LEFT JOIN itemgroups t4 ON t2.fk_itemgroups=t4.id
                    LEFT JOIN mydataitemcats t5 ON t1.fk_mydataitemcats=t5.id  LEFT JOIN  mm t6 ON t1.fk_mm=t6.id   LEFT JOIN tameiakideps t7 ON t1.fk_tameiakideps=t7.id  
              WHERE t1.id>1 AND t2.id>1 AND t4.id>1 ";
    if($grpFilter!="%"){     $sql10 .= " AND t4.id=$grpFilter  ";    }
    if($catFilter!="%"){     $sql10 .= " AND t2.id=$catFilter  ";    }
    $sql10 .= " ORDER BY t3.reppr,t3.`name`, t2.reppr,t2.`name`, t1.reppr,t1.`name`, t1.id";
    
    
    
    
    
    
    
    
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $row10[26] = array();  //prices
        //$row10[24] = array();  //printer Simple
        //$row10[25] = array();  //qrcode
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    $pricelistsArr = array();
    $sql20 = "SELECT id,`name` FROM pricelists WHERE isactive=1 ORDER BY id;";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            array_push($pricelistsArr, $row20);
        }
        $rs20->free();
    $pricelistsArrSize = sizeof($pricelistsArr);
    
    
    /*
    $printersArr = array();
    $sql22 = "SELECT id,`name` FROM printers WHERE id>1 AND isactive=1 AND is_parast=0 ORDER BY id;";
    $rs22 = $conn->query($sql22);
    while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
        array_push($printersArr, $row22);
    }
    $rs22->free();
    $printersArrSize = sizeof($printersArr);
    */
  
    
    $resultArrSize = sizeof($resultArr);
    for ($i=0; $i< $resultArrSize; $i++){
        $currItemId = $resultArr[$i][0];
        $currItemVatId = $resultArr[$i][23];
        //$pricesArr=array();
        
    
        
        
        //item prices on every pricelist 
        for ($p=0; $p< $pricelistsArrSize; $p++){
            $currPrListId = $pricelistsArr[$p][0];
            $currPrListName = $pricelistsArr[$p][1];
            $currItemPricesRecord = array();
            $currItemPricesRecord[0] = "0";       //itempricesid
            $currItemPricesRecord[1] = $currItemId;       //$currItemId
            $currItemPricesRecord[2] = $currPrListId;       //$currPrListId
            $currItemPricesRecord[3] = $currItemVatId;       //vat id
            $currItemPricesRecord[4] = $currPrListName;       //pricelistName
            $currItemPricesRecord[5] = "0";       //price
            $currItemPricesRecord[6] = "1";       //priceListTamDep
            
            $sql32 = "SELECT id,fk_items,fk_pricelists,fk_vat,'$currPrListName',price, fk_tameiakideps FROM itemprices WHERE fk_items='$currItemId' AND fk_pricelists='$currPrListId' ORDER BY id LIMIT 1";
            $rs32 = $conn->query($sql32);
            while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
                $currItemPricesRecord =  $row32;
            }
            $rs32->free();
            array_push($resultArr[$i][26], $currItemPricesRecord);
            
          }//end for p
          
          
          
     
               
    }//end for i
    
    
    
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "204_05"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    // $currDttm = getCurrentMysqlDateTime();
    
    $parGroupFLT= $conn->real_escape_string($inParamsArr[1]);
    if($parGroupFLT==""){$parGroupFLT="%";}
    
    
    
    $resultArr =  array();
    $sql10="SELECT id,`name`,fk_vat,fk_mydataitemcats  FROM itemcats WHERE isactive=1 AND id>1 ";
    if($parGroupFLT!="%"){$sql10 .= " AND fk_itemgroups='$parGroupFLT' ";}
    $sql10 .="  ORDER BY id";
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    /*
    if($parGroupFLT!="%"){
        $sql20="SELECT id,`name`,fk_vat,fk_mydataitemcats  FROM itemcats WHERE isactive=1 AND id>1 ";
        $sql20 .= " AND fk_itemgroups!='$parGroupFLT' ";
        $sql20 .="  ORDER BY id";
        
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            array_push($resultArr, $row20);
        }
        $rs20->free();
    }  
   */
   
    
    $conn->close();
    $RequestServed = 1;
    //echo json_encode($resultArr);
    //echo json_encode($resultArr,JSON_UNESCAPED_UNICODE);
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
    
   
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM serveorder ORDER BY reppr,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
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
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM mm WHERE isactive=1 ORDER BY id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   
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
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,val,vatclass FROM vat WHERE isactive=1 ORDER BY val;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "204_35"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM remarkcats WHERE isactive=1  ORDER BY reppr,`name`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}





/*
if ($ok == 1 && $param == "204_40"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currItemId =  $conn->real_escape_string($inParamsArr[1]);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    $printersArr = array();
    $sql22 = "SELECT id,`name` FROM printers WHERE id>1 AND isactive=1 AND is_parast=0 ORDER BY id;";
    $rs22 = $conn->query($sql22);
    while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
        array_push($printersArr, $row22);
    }
    $rs22->free();
    $printersArrSize = sizeof($printersArr);
   
    
    for ($pr=0; $pr< $printersArrSize; $pr++){
        $currPrinterId = $printersArr[$pr][0];
        $currPrinterName = $printersArr[$pr][1];
        $currItemKprinterRec = array();
        $currItemKprinterRec[0] = "0";  // con kitchen printers id
        $currItemKprinterRec[1] = $currPrinterId;
        $currItemKprinterRec[2] = $currPrinterName;
        $currItemKprinterRec[3] = $currItemId;
        $currItemKprinterRec[4] = "0";    // is on or off
        
        $sql34 = "SELECT id,fk_printers,'$currPrinterName',fk_items,'1' FROM con_kitchenprinters WHERE fk_items='$currItemId' AND fk_printers='$currPrinterId' AND fk_posts=1
                        ORDER BY id LIMIT 1; ";
        $rs34 = $conn->query($sql34);
        while ($row34 = $rs34->fetch_array(MYSQLI_NUM)) {
            $currItemKprinterRec =  $row34;
        }
        $rs34->free();
        array_push($resultArr, $currItemKprinterRec);
    }//end for pr
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}

*/



if ($ok == 1 && $param == "204_40"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currItemId =  $conn->real_escape_string($inParamsArr[1]);
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    $printersArr = array();
    $sql22 = "SELECT id,`name` FROM printers WHERE id>1 AND isactive=1 AND is_parast=0 ORDER BY id;";
    $rs22 = $conn->query($sql22);
    while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
        array_push($printersArr, $row22);
    }
    $rs22->free();
    $printersArrSize = sizeof($printersArr);
    
    for ($pr=0; $pr< $printersArrSize; $pr++){
        $currPrinterId = $printersArr[$pr][0];
        $currPrinterName = $printersArr[$pr][1];
        $currItemKprinterRec = array();
        $currItemKprinterRec[0] = "0";  // con kitchen printers id
        $currItemKprinterRec[1] = $currPrinterId;
        $currItemKprinterRec[2] = $currPrinterName;
        $currItemKprinterRec[3] = $currItemId;
        $currItemKprinterRec[4] = "0";    // is on or off
        
        $sql34 = "SELECT id,fk_printers,'$currPrinterName',fk_items,'1' FROM con_kitchenprinters WHERE fk_items='$currItemId' AND fk_printers='$currPrinterId' AND fk_posts=1
                            ORDER BY id LIMIT 1; ";
        $rs34 = $conn->query($sql34);
        while ($row34 = $rs34->fetch_array(MYSQLI_NUM)) {
            $currItemKprinterRec =  $row34;
        }
        $rs34->free();
        array_push($resultArr, $currItemKprinterRec);
    }//end for pr
    
    
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}













if ($ok == 1 && $param == "204_45"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currItemId =  $conn->real_escape_string($inParamsArr[1]);
    $currRemarkCat =  $conn->real_escape_string($inParamsArr[2]);
    if ($currRemarkCat==""){$currRemarkCat="%";}
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    $remarksArr = array();
    $sql22 = "SELECT t1.id,t1.`name`,t1.reppr, 
            t2.id AS catId, t2.`name` AS catName, t2.reppr AS catRepPr   
            FROM remarks t1 LEFT JOIN remarkcats t2 ON t1.fk_remarkcats=t2.id 
            WHERE t1.id>1 AND t1.isactive=1 AND t2.isactive=1 ";
    if($currRemarkCat!="%"){  $sql22 .= " AND t2.id='$currRemarkCat' ";  }
    $sql22 .= "       ORDER BY t2.reppr,t2.`name`,t1.reppr,t1.`name`,t1.id ;";
    $rs22 = $conn->query($sql22);
    while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
        array_push($remarksArr, $row22);
    }
    $rs22->free();
    $remarksArrSize = sizeof($remarksArr);
    
    
    for ($rem=0; $rem< $remarksArrSize; $rem++){
        $currRemId = $remarksArr[$rem][0];
        $currRemName = $remarksArr[$rem][1];
        $currRemPrrt = $remarksArr[$rem][2];
        $currRemCatId = $remarksArr[$rem][3];
        $currRemCatName = $remarksArr[$rem][4];
        $currRemCatPrrt = $remarksArr[$rem][5];
        $currItemRemRec = array();
        $currItemRemRec[0] = "0";  // con items remarks id
        $currItemRemRec[1] = $currRemId;
        $currItemRemRec[2] = $currItemId;
        $currItemRemRec[3] = $currRemName;
        $currItemRemRec[4] = $currRemPrrt;
        $currItemRemRec[5] = $currRemCatId;
        $currItemRemRec[6] = $currRemCatName;
        $currItemRemRec[7] = $currRemCatPrrt;
        $currItemRemRec[8] = "0";    // is on or off
        
        $sql34 = "SELECT id,fk_remarks,fk_items,'$currRemName','$currRemPrrt','$currRemCatId','$currRemCatName','$currRemCatPrrt' 
                 FROM con_items_remarks WHERE fk_items='$currItemId' AND fk_remarks='$currRemId' ORDER BY id LIMIT 1 ";
        $rs34 = $conn->query($sql34);
        while ($row34 = $rs34->fetch_array(MYSQLI_NUM)) {
            $currItemRemRec =  $row34;
        }
        $rs34->free();
        array_push($resultArr, $currItemRemRec);
    }//end for pr
    

    $conn->close();
    $RequestServed = 1;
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
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM pricelists WHERE isactive=1  ORDER BY id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}






/*
if ($ok == 1 && $param == "204_52"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currItemId =  $conn->real_escape_string($inParamsArr[1]);
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    $printersArr = array();
    $sql22 = "SELECT id,`name` FROM printers WHERE id>1 AND isactive=1 AND is_parast=0 ORDER BY id;";
    $rs22 = $conn->query($sql22);
    while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
        array_push($printersArr, $row22);
    }
    $rs22->free();
    $printersArrSize = sizeof($printersArr);

    for ($pr=0; $pr< $printersArrSize; $pr++){
        $currPrinterId = $printersArr[$pr][0];
        $currPrinterName = $printersArr[$pr][1];
        $currItemKprinterRec = array();
        $currItemKprinterRec[0] = "0";  // con kitchen printers id
        $currItemKprinterRec[1] = $currPrinterId;
        $currItemKprinterRec[2] = $currPrinterName;
        $currItemKprinterRec[3] = $currItemId;
        $currItemKprinterRec[4] = "0";    // is on or off
        
        $sql34 = "SELECT id,fk_printers,'$currPrinterName',fk_items,'1' FROM con_kitchenprinters WHERE fk_items='$currItemId' AND fk_printers='$currPrinterId' AND fk_posts=1
                        ORDER BY id LIMIT 1; ";
        $rs34 = $conn->query($sql34);
        while ($row34 = $rs34->fetch_array(MYSQLI_NUM)) {
            $currItemKprinterRec =  $row34;
        }
        $rs34->free();
        array_push($resultArr, $currItemKprinterRec);
    }//end for pr
    

    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}

*/






if ($ok == 1 && $param == "204_55"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currItemId =  $conn->real_escape_string($inParamsArr[1]);
    $currRemarkCat =  $conn->real_escape_string($inParamsArr[2]);
    if ($currRemarkCat==""){$currRemarkCat="%";}
    $currPrlistId =  $conn->real_escape_string($inParamsArr[3]);
   
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    $remarksArr = array();
    $sql22 = "SELECT t2.id,t2.`name`,t2.reppr,
               t3.id AS catId, t3.`name` AS catName, t3.reppr AS catRepPr 
              FROM con_items_remarks t1 LEFT JOIN remarks t2 ON t1.fk_remarks=t2.id LEFT JOIN remarkcats t3 ON t2.fk_remarkcats=t3.id 
              WHERE t1.fk_items='$currItemId' AND  t2.id>1 AND t2.isactive=1 AND t3.isactive=1 ";
    if($currRemarkCat!="%"){  $sql22 .= " AND t3.id='$currRemarkCat' ";  }
    $sql22 .= "       ORDER BY t3.reppr,t3.`name`,t2.reppr,t2.`name`,t2.id ;";
    $rs22 = $conn->query($sql22);
    while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
        array_push($remarksArr, $row22);
    }
    $rs22->free();
    $remarksArrSize = sizeof($remarksArr);
    
    
    for ($rem=0; $rem< $remarksArrSize; $rem++){
        $currRemId = $remarksArr[$rem][0];
        $currRemName = $remarksArr[$rem][1];
        $currRemPrrt = $remarksArr[$rem][2];
        $currRemCatId = $remarksArr[$rem][3];
        $currRemCatName = $remarksArr[$rem][4];
        $currRemCatPrrt = $remarksArr[$rem][5];
        $currItemRemRec = array();
        $currItemRemRec[0] = "0";  // remark prices id
        $currItemRemRec[1] = $currRemId;
        $currItemRemRec[2] = $currItemId;
        $currItemRemRec[3] = $currRemName;
        $currItemRemRec[4] = $currRemCatId;
        $currItemRemRec[5] = $currRemCatName;
        $currItemRemRec[6] = $currPrlistId;
        $currItemRemRec[7] = "1"; //PriceMult
        $currItemRemRec[8] = "0";    // price
        
        $sql34 = "SELECT id, '$currRemId' ,'$currItemId', '$currRemName','$currRemCatId', '$currRemCatName', '$currPrlistId', pricemult, price  
                   FROM remarkprices   WHERE fk_remarks='$currRemId' AND fk_pricelists='$currPrlistId'  
                    ORDER BY id LIMIT 1 ";

        $rs34 = $conn->query($sql34);
        while ($row34 = $rs34->fetch_array(MYSQLI_NUM)) {
            $currItemRemRec =  $row34;
        }
        $rs34->free();
        array_push($resultArr, $currItemRemRec);
    }//end for pr
    
    
    $conn->close();
    $RequestServed = 1;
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
  
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM languages WHERE isactive=1  ORDER BY reppr,`name`";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "204_65"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $currItemId =  $conn->real_escape_string($inParamsArr[1]);
    $currLangId =  $conn->real_escape_string($inParamsArr[2]);
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $resultArr[0] = "0"; //con items id
    $resultArr[1] = $currItemId; 
    $resultArr[2] = $currLangId; 
    $resultArr[3] = "NONE"; //item Name
    $resultArr[4] = ""; //item Descr
    $resultArr[5] = "0"; //show on qrcode
    $resultArr[6] = "0"; // extid 
    
    $sql10 = "SELECT id,`name`,isqrcode FROM items WHERE id='$currItemId'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $resultArr[3] = $row10[1];
        $resultArr[5] = $row10[2];
    }
    $rs10->free();
    
    $currItemName = $resultArr[3];
    $currItemIsQr = $resultArr[5];
    
    $sql20 = "SELECT id,'$currItemId','$currLangId', IFNULL(menuname,'$currItemName'), IFNULL(menudetail,'') ,'$currItemIsQr' ,extid 
                FROM con_items_langs WHERE fk_items='$currItemId' AND fk_langs='$currLangId' ORDER BY id LIMIT 1;";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $resultArr =  $row20;
    }
    $rs20->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}








































if ($ok == 1 && $param == "210_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
  
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,reppr,isactive FROM remarkcats WHERE id>1 ORDER BY reppr,`name`,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}






if ($ok == 1 && $param == "212_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
   
    
    $inParamsArr[1]= $conn->real_escape_string($inParamsArr[1]);
    $remCatFlt=$inParamsArr[1];
    if ($remCatFlt==""){$remCatFlt="%";}
    //if ($remCatFlt=="1"){$remCatFlt="%";}
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    $sql10 = "SELECT t1.id, t1.`name`, t1.`name2`, t1.reppr, t1.isactive, IFNULL(erpcode,t1.id), 
              t2.id AS remcatId, t2.`name` AS remcatName, 
              t3.id AS mydataId, t3.`name` AS mydataName ,
                t1.pricemult  
              FROM remarks t1 LEFT JOIN remarkcats t2 on t1.fk_remarkcats=t2.id LEFT JOIN mydataitemcats t3 ON t1.fk_mydataitemcats=t3.id
              WHERE t1.id >2 ";
    if($remCatFlt!="%"){ $sql10 .=" AND t2.id='$remCatFlt' ";}
    $sql10 .=" ORDER BY t2.reppr, t2.`name`, t1.reppr, t1.`name`";
    
    
    
    
    //$sql10="SELECT id,`name`,name2, reppr,isactive, IFNULL(erpcode,id), remcatId,remcatName FROM view_remarks WHERE id>1 AND remCatId LIKE '$remCatFlt'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   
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
    
    /*
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    */
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM remarkcats WHERE isactive=1 ORDER BY reppr,`name`,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}










if ($ok == 1 && $param == "214_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
       
    $parGroupFLT= $conn->real_escape_string($inParamsArr[1]); 
    $parCatFLT= $conn->real_escape_string($inParamsArr[2]); 
    $parItemFLT=  $conn->real_escape_string($inParamsArr[3]); 

    if($parGroupFLT==""){$parGroupFLT="%";}
    if($parCatFLT==""){$parCatFLT="%";}
    if($parItemFLT==""){$parItemFLT="%";}

    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    /*
    $sql10="SELECT id,itemId,itemName,remId,remName, itemcatId,itemcatName, itemgId, itemgName FROM view_itemremarks
            WHERE itemgId LIKE '$parGroupFLT' AND itemcatId LIKE '$parCatFLT' AND itemId LIKE '$parItemFLT'  AND itemId>1 
            ORDER BY itemgPr,itemgName,itemcarPr,itemcatName, itemPr, itemName, remPr,remName  LIMIT 1000";
    */
    
    /*
    $sql10="SELECT id,itemId,itemName,remId,remName, itemcatId,itemcatName, itemgId, itemgName, remcatId, remcatName
         FROM view_itemremarks    WHERE itemId>1 ";
    if($parGroupFLT!="%"){ $sql10 .= " AND itemgId=$parGroupFLT ";}
    if($parCatFLT!="%"){ $sql10 .= " AND itemcatId=$parCatFLT ";}
    if($parItemFLT!="%"){ $sql10 .= " AND itemId=$parItemFLT ";}        
    $sql10 .= " ORDER BY itemgPr,itemgName,itemcarPr,itemcatName, itemPr, itemName, remPr,remName  LIMIT 1000";
    */
    
    $sql10 = "SELECT t1.id, t2.id AS itemId, t2.`name` AS itemName,  t5.id AS remId, t5.`name` AS remName,  
                    t3.id AS itemCatId, t3.`name` AS itemcatName, t4.id AS itemgId, t4.`name` AS itemgName ,
                     t6.id AS remcatIs, t6.`name` AS remcatName  
             FROM con_items_remarks t1 LEFT JOIN items t2 ON t1.fk_items=t2.id LEFT JOIN itemcats t3 ON t2.fk_itemcats=t3.id LEFT JOIN itemgroups t4 ON t3.fk_itemgroups=t4.id 
                LEFT JOIN remarks t5 ON t1.fk_remarks=t5.id LEFT JOIN remarkcats t6 ON t5.fk_remarkcats=t6.id 
             WHERE t2.id IS NOT NULL  AND t3.id IS NOT NULL  AND t4.id IS NOT NULL ";
    if($parGroupFLT!="%"){ $sql10 .= " AND t4.id=$parGroupFLT ";}
    if($parCatFLT!="%"){ $sql10 .= " AND t3.id=$parCatFLT ";}
    if($parItemFLT!="%"){ $sql10 .= " AND t2.id=$parItemFLT ";}        
    $sql10 .= "ORDER BY t2.reppr, t4.`name`, t3.reppr, t3.`name`, t2.reppr, t2.`name`, t5.reppr, t5.`name`";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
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
    
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $id= $inParamsArr[0];
    $RemCatFilter = $inParamsArr[1];
    if($RemCatFilter==""){$RemCatFilter="%";}
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    //$sql05="SELECT id,`name`,remcatName FROM view_remarks WHERE id=2;";
    
    $sql05 = "SELECT t1.id,t1.`name`,t2.`name` AS remcatName
            FROM remarks t1 LEFT JOIN remarkcats t2 ON t1.fk_remarkcats=t2.id  
            WHERE t1.id='2'";
    
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row05);
    }
    $rs05->free();
    
    
    
    
    
    //$sql10="SELECT id,`name`,remcatName FROM view_remarks WHERE isactive=1 AND remcatActive=1 AND remcatId LIKE '$RemCatFilter' AND id>2 ORDER BY remcatReppr,remcatName, reppr,`name`,id;";
    
    
    $sql10 = "SELECT t1.id,t1.`name`,t2.`name` AS remcatName
            FROM remarks t1 LEFT JOIN remarkcats t2 ON t1.fk_remarkcats=t2.id
            WHERE t1.isactive='1' AND t2.isactive='1' AND t1.id>2 ";
    if($RemCatFilter!="%"){   $sql10.=" AND t2.id='$RemCatFilter'  ";    }
    
    $sql10.="  ORDER BY t2.reppr, t2.`name`, t1.reppr,t1.`name`,t1.id ";
    
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;  
    echo json_encode($resultArr);
}









if ($ok == 1 && $param == "220_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
 
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,isactive,tomobiles,IFNULL(erpcode,' ') FROM pricelists WHERE id>3 ORDER BY id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}










if ($ok == 1 && $param == "222_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    

    $id= $inParamsArr[0];
    $grpFilter = $conn->real_escape_string($inParamsArr[1]);
    $catFilter =$conn->real_escape_string($inParamsArr[2]);
    $prListId = $conn->real_escape_string($inParamsArr[3]);
    if($grpFilter==""){$grpFilter="%";}
    if($catFilter==""){$catFilter="%";}
    
        
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
        
  
        
    $sql10 ="SELECT '-1', t1.id,t1.`name`, t2.id AS catId, t2.`name` AS catName, 
                (SELECT price FROM itemprices WHERE fk_items=t1.id AND fk_pricelists='$prListId') AS price, 
                (SELECT fk_vat FROM itemprices WHERE fk_items=t1.id AND fk_pricelists='$prListId') AS vatId, 
                (SELECT val FROM vat WHERE id=vatId)  AS vatVal, 
                '$prListId' AS prlId,
                IFNULL( (SELECT `name` FROM pricelists WHERE id='$prListId')   ,'UDEFINED') AS prlName,
                (SELECT price FROM itemprices WHERE fk_items=t1.id AND fk_pricelists=1) AS normalPrice , 
                (SELECT price FROM itemprices WHERE fk_items=t1.id AND fk_pricelists=2)  AS deliveryPrice, 
                (SELECT price FROM itemprices WHERE fk_items=t1.id AND fk_pricelists=3)  AS takeawayPrice,
                (SELECT fk_tameiakideps FROM itemprices WHERE fk_items=t1.id AND fk_pricelists='$prListId') AS tameiakiDepId    
             FROM items t1 LEFT JOIN itemcats t2 ON t1.fk_itemcats=t2.id LEFT JOIN itemgroups t3 ON t2.fk_itemgroups=t3.id 
             WHERE t3.id LIKE '$grpFilter'   AND t2.id LIKE '$catFilter' AND t1.isactive=1 AND t1.id>1
             ORDER BY t3.reppr,t2.reppr,t1.reppr,t1.`name` ";
    
    /*
    $DebugTxt = "JResponder   param:$param  sql10:$sql10       ";
    $DebugTxt=  $conn->real_escape_string($DebugTxt);
    $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
    $conn->query($sql_debug);
    */
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        
        $row10[5] = number_format((float)$row10[5], 2, '.', '');
        $row10[10] = number_format((float)$row10[10], 2, '.', '');
        $row10[11] = number_format((float)$row10[11], 2, '.', '');
        $row10[12] = number_format((float)$row10[12], 2, '.', '');
        
        
        
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    
   
    
    
    $conn->close();
    $RequestServed = 1;   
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
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM pricelists WHERE isactive=1 ORDER BY isfirst DESC,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}





if ($ok == 1 && $param == "222_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    $resultArr =  array();
     // $resultArr[0] = array("0","ΤΜΗΜΑ ΤΑΜΕΙΑΚΗΣ");

    $sql10="SELECT id,val FROM vat WHERE isactive=1 ORDER BY id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}







if ($ok == 1 && $param == "222_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    $resultArr =  array();
    // $resultArr[0] = array("0","ΤΜΗΜΑ ΤΑΜΕΙΑΚΗΣ");
    
    $sql10="SELECT id,`name`,fk_vat FROM tameiakideps WHERE isactive=1 ORDER BY id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}


























if ($ok == 1 && $param == "224_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $catFilter = $conn->real_escape_string($inParamsArr[1]);
    $prListId = $conn->real_escape_string($inParamsArr[2]);
    if($catFilter==""){$catFilter="%";}
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    

    /*
    $sql10 = "SELECT '-1',  t1.id,  t1.`name`, 
                t2.id AS catId, t2.`name` AS catName,
                '0' AS Price, '$prListId' AS prlId,'UDEFINED' AS prlName,  '0' AS normalPrice,  t1.pricemult          
                FROM remarks t1 LEFT JOIN remarkcats t2 ON t1.fk_remarkcats=t2.id 
                WHERE t1.id>1  ";
    */
    
    
    
    $sql10 = "SELECT IFNULL((SELECT id FROM remarkprices WHERE fk_remarks=t1.id AND fk_pricelists='$prListId'),'-1') AS rprId,  
                t1.id,  t1.`name`,
                t2.id AS catId, t2.`name` AS catName,
                IFNULL((SELECT price FROM remarkprices WHERE fk_remarks=t1.id AND fk_pricelists='$prListId'),'0')  AS Price, 
                '$prListId' AS prlId,
                IFNULL((SELECT `name` FROM pricelists WHERE id='$prListId'),'UDEFINED') AS prlName,  
                IFNULL((SELECT price FROM remarkprices WHERE fk_remarks=t1.id AND fk_pricelists='1'),'0')  AS normalPrice, 
                 t1.pricemult,
                IFNULL((SELECT price FROM remarkprices WHERE fk_remarks=t1.id AND fk_pricelists='1'),'0')  AS DeliveryPrice, 
                IFNULL((SELECT price FROM remarkprices WHERE fk_remarks=t1.id AND fk_pricelists='1'),'0')  AS TakeAwayPrice 
                FROM remarks t1 LEFT JOIN remarkcats t2 ON t1.fk_remarkcats=t2.id
                WHERE t1.id>1  ";
    
    /*
     * 
    $sql10 = "SELECT IFNULL((SELECT id FROM remarkprices WHERE fk_remarks='$currRemId' AND fk_pricelists='$prListId'),'-1') AS rprId,  
                t1.id,  t1.`name`,
                t2.id AS catId, t2.`name` AS catName,
                IFNULL((SELECT price FROM remarkprices WHERE fk_remarks=t1.id AND fk_pricelists='$prListId'),'0')  AS Price, 
                '$prListId' AS prlId,
                IFNULL((SELECT `name` FROM pricelists WHERE id='$prListId'),'UDEFINED') AS prlName,  
                IFNULL((SELECT price FROM remarkprices WHERE fk_remarks=t1.id AND fk_pricelists='1'),'0')  AS normalPrice, 
                 t1.pricemult,
                IFNULL((SELECT price FROM remarkprices WHERE fk_remarks=t1.id AND fk_pricelists='1'),'0')  AS DeliveryPrice, 
                IFNULL((SELECT price FROM remarkprices WHERE fk_remarks=t1.id AND fk_pricelists='1'),'0')  AS TakeAwayPrice 
                FROM remarks t1 LEFT JOIN remarkcats t2 ON t1.fk_remarkcats=t2.id
                WHERE t1.id>1  ";
    
     */
    
    if($catFilter!="%"){$sql10 .=" AND t2.id='$catFilter'  ";}
    $sql10 .=" ORDER BY t2.reppr,t1.reppr,t1.`name`,t1.id ";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    
    
    
    
    
    
    
    
    /*
    
    $ArrSize = sizeof($resultArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRemId = $resultArr[$i][1];
        
       //  $sql20 = "SELECT id,IFNULL(price,'0') AS myPrice, IFNULL(prlName,'UDEFINED') FROM view_remarkprices WHERE remId='$currRemId' AND prlId='$prListId'";
        
        $sql20 = "SELECT t1.id, IFNULL(t1.price,'0'), IFNULL(t3.`name`,'UDEFINED') AS prlistName  
                FROM remarkprices t1 LEFT JOIN remarks t2 ON t1.fk_remarks=t2.id LEFT JOIN pricelists t3 ON t1.fk_pricelists=t3.id     
                WHERE t2.id='$currRemId' AND t3.id='$prListId'";
        
        
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $resultArr[$i][0] = $row20[0];
            $resultArr[$i][5] = $row20[1];
            $resultArr[$i][7] = $row20[2];
            //$resultArr[$i][9] = $row20[3];
        }
        $rs20->free();
        
       //  $sql30 = "SELECT id,IFNULL(price,'0') AS myPrice FROM view_remarkprices WHERE remId='$currRemId' AND prlId='1'";
        
        $sql30 = "SELECT t1.id, IFNULL(t1.price,'0'), IFNULL(t3.`name`,'UDEFINED') AS prlistName  
                FROM remarkprices t1 LEFT JOIN remarks t2 ON t1.fk_remarks=t2.id LEFT JOIN pricelists t3 ON t1.fk_pricelists=t3.id
                WHERE t2.id='$currRemId' AND t3.id='1'";
        
  
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $resultArr[$i][8] = $row30[1];
        }
        $rs30->free();
    }
    
    */
    
    
    $conn->close();
   // $resultArr[0]=$sql10;
    //$resultArr[1]=$sql20;
    //$resultArr[2]=$sql30;
    $RequestServed = 1;  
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
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM remarkcats WHERE isactive=1 ORDER BY id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}
















if ($ok == 1 && $param == "230_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    $inParamsArr[0]= $conn->real_escape_string($inParamsArr[0]);
    $inParamsArr[1]= $conn->real_escape_string($inParamsArr[1]);
    $inParamsArr[2]= $conn->real_escape_string($inParamsArr[2]);
    $inParamsArr[3]= $conn->real_escape_string($inParamsArr[3]);
    
    $id= $inParamsArr[0];
    $grpFilter = $inParamsArr[1];
    $catFilter = $inParamsArr[2];
    $ItemActiveFilter = $inParamsArr[3];
    if($grpFilter==""){$grpFilter="%";}
    if($catFilter==""){$catFilter="%";}
    if($ItemActiveFilter==""){$ItemActiveFilter="%";}
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    /*
    $sql10="SELECT id,`name`,reppr,catId, catName, portions FROM view_items
            WHERE id>1 AND gId>1 AND catId>1 AND gId LIKE '$grpFilter' AND catId LIKE '$catFilter'
            ORDER BY gReppr,gName,catReppr,catName, reppr,`name`,id";
    */
    
    $sql10 = "SELECT t1.id,t1.`name`,t1.reppr,
              t2.id AS vatId, t2.`name` AS catName, 
              t1.portions 
              FROM  items t1 LEFT JOIN itemcats t2 ON t1.fk_itemcats=t2.id LEFT JOIN itemgroups t3 ON t2.fk_itemgroups=t3.id   
              WHERE t1.id>1 AND t2.id>1 AND t3.id>1 ";
    if($grpFilter!="%"){ $sql10 .= " AND t3.id='$grpFilter' ";}
    if($catFilter!="%"){ $sql10 .= " AND t2.id='$catFilter' ";}
    if($ItemActiveFilter=="1"){ $sql10 .= " AND t1.isactive='$ItemActiveFilter' AND t2.isactive='$ItemActiveFilter'  AND t3.isactive='$ItemActiveFilter'  ";}
    if($ItemActiveFilter=="0"){ $sql10 .= " AND t1.isactive='$ItemActiveFilter'   ";}
    $sql10 .= " ORDER BY t3.reppr,t3.`name`,t2.reppr,t2.`name`,t1.reppr,t1.`name`,t1.id";
    
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $DebugStr="JRESPONDER $param  sql10: $sql10";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}











/*
 * 	var myPostArr = new Array();
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CUSTDATA_SearchFilter').val() );
	myPostArr[2] = $('#CUSTDATA_custcat').val();
	myPostArr[3] = $('#CUSTDATA_Active').val();
	myPostArr[4] = $('#CUSTDATA_Hotel').val();
	
 */



if ($ok == 1 && $param == "300_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    

    $id= $conn->real_escape_string($inParamsArr[0]);
    $myFLT = $conn->real_escape_string($inParamsArr[1]);
    $catFilter = $conn->real_escape_string($inParamsArr[2]);
    $CustsActive = $conn->real_escape_string($inParamsArr[3]);
    $CustsHotel = $conn->real_escape_string($inParamsArr[4]);
    
    if($myFLT==""){$myFLT="%";}else{$myFLT="%".$myFLT."%";}
    if($catFilter==""){$catFilter="%";}
    if($CustsActive==""){$CustsActive="%";}
    if($CustsHotel==""){$CustsHotel="%";}
   
    $resultArr =  array();
    
    /*
    $sql10 = "SELECT t1.id,IFNULL(t1.`name`,IFNULL(t1.person,'')), t1.isactive,IFNULL(t1.remarks,' '),t1.fk_customertypes,'' AS catName, 
                IFNULL(t1.person,''),IFNULL(t1.profession,''),IFNULL(t1.address,''),IFNULL(t1.area,''),
                IFNULL(t1.city,''),IFNULL(t1.afm,''),IFNULL(t1.doy,''),IFNULL(t1.deliveryremarks,''), IFNULL(t1.floor,''),IFNULL(t1.ringname,'') , '$FullDataSize' ,
               IFNULL(t1.`tomobiles`,'0')  , IFNULL(t1.extId,'0') 
              FROM customers t1 WHERE t1.fk_customertypes LIKE '$catFilter' AND
              (t1.`name` LIKE '$myFLT' OR t1.`person`  LIKE '$myFLT' OR t1.profession LIKE '$myFLT' OR t1.address LIKE '$myFLT' OR t1.area LIKE '$myFLT' OR t1.afm LIKE '$myFLT' OR 
               t1.id IN (SELECT t2.fk_customers FROM phones t2 WHERE `phone` LIKE '$myFLT' AND t2.fk_customers=t1.id )) 
              ORDER BY  t1.islianiki DESC, t1.`name`  LIMIT $startRecord,$numOfRecords";
  */
    
    
    $sql10 = "SELECT t1.id,IFNULL(t1.`name`,IFNULL(t1.person,'')), t1.isactive,IFNULL(t1.remarks,' '),t1.fk_customertypes,'' AS catName,
                IFNULL(t1.person,''),IFNULL(t1.profession,''),IFNULL(t1.address,''),IFNULL(t1.area,''),
                IFNULL(t1.city,''),IFNULL(t1.afm,''),IFNULL(t1.doy,''),IFNULL(t1.deliveryremarks,''), IFNULL(t1.floor,''),IFNULL(t1.ringname,'') , 'xxx' ,
               IFNULL(t1.`tomobiles`,'0')  , IFNULL(t1.extId,'0'), t1.countrycode, t1.ypokat  , t1.tk , 'xxx1' 
              FROM customers t1 WHERE t1.id>1    
              ";
    
    
    if($myFLT!="%"){ $sql10 .= " AND   (t1.`name` LIKE '$myFLT' OR t1.`person`  LIKE '$myFLT' OR t1.profession LIKE '$myFLT' OR t1.address LIKE '$myFLT' OR t1.area LIKE '$myFLT' OR t1.afm LIKE '$myFLT' OR
               t1.id IN (SELECT t2.fk_customers FROM phones t2 WHERE `phone` LIKE '$myFLT' AND t2.fk_customers=t1.id ))  ";}
    if($catFilter!="%"){ $sql10 .= " AND  t1.fk_customertypes LIKE '$catFilter'   ";}
    if($CustsActive!="%"){ $sql10 .= " AND t1.isactive=$CustsActive  ";}
    if($CustsHotel!="%"){ $sql10 .= " AND t1.is_hotel=$CustsHotel  ";}
    
    $sql10 .= "ORDER BY  t1.islianiki DESC, t1.`name`  LIMIT 1000";
    
    
    /*
    if($DebugON=="1" && $debugParam==$param){
        $DebugTxt = "jresponder 300_00  param:$param    sql10:$sql10";
        $DebugTxt =  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    */
    
    
       
    
    
  
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $row10[23] = array();
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    

    $ArrSize = sizeof($resultArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currCustId = $resultArr[$i][0];
        $resultArr[$i][23]=array();
        $resultArr[$i][23][0][0] = "-99";
        $resultArr[$i][23][0][1] = "0";
 
        $sql30 = "SELECT id,`phone` FROM `phones` WHERE fk_customers='$currCustId' AND `phone`>1000 ORDER BY id";
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            array_push($resultArr[$i][23], $row30);
        }
        $rs30->free(); 
    }
   
    $conn->close();
   // $resultArr[0]=$sql10;
   // $resultArr[1]=$sql15;
   // $resultArr[2]=$numOfRecPage;
    //$resultArr[1]=$sql15;
   // $resultArr[2]=$sql20;
    $RequestServed = 1;   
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
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM customertypes WHERE isactive=1 ORDER BY id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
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
    
    /*
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    */
    
    
    $id=  $conn->real_escape_string($inParamsArr[0]);
    $phoneNum = $conn->real_escape_string($inParamsArr[1]);
  
    $resultArr =  array();
    $resultArr[0] = "0";
  //  $sql10 = "SELECT id,custName,custActive FROM view_phones WHERE `phone`='$phoneNum' AND id!='$id';";
    
    $sql10 = "SELECT t1.id, t2.`name` AS custName, t2.isactive AS custActive 
              FROM `phones` t1 LEFT JOIN customers t2 ON t1.fk_customers=t2.id  
              WHERE t1.`phone`='$phoneNum' AND t1.id!='$id';";
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $resultArr[0] = "1";
        $resultArr[1] .= $row10[1];
        if($row10[2]=="0"){
            $resultArr[1] .="(Inactive)";
        }
        $resultArr[1] .=" ";
    }
    $rs10->free();
     
    $conn->close();
    //$resultArr[0]=$sql10;
    $RequestServed = 1;   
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
    
    
    $resultArr =  array();
    $resultArr[0] = "0";
    $sql10 = "SELECT id,dttm,caller,ispicked FROM rings WHERE `ispicked`=0 ORDER BY dttm DESC LIMIT 1;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $resultArr = $row10;
        //array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    $callerId = $resultArr[0];
    $sql20 = "UPDATE rings SET ispicked=1 WHERE id='$callerId'";
    $conn->query($sql20);
    

    $conn->close();
    //$resultArr[0]=$sql10;
    $RequestServed = 1;   
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "300_40"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $IsPickedParam= $conn->real_escape_string($inParamsArr[1]);

    
    $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10 = "SELECT id,dttm,caller  FROM rings WHERE ispicked='$IsPickedParam' ORDER BY dttm DESC LIMIT 50";;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    
    $ArrSize = sizeof($resultArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currPhoneNum = $resultArr[$i][2];
        $currTime = substr($resultArr[$i][1],11,5);
        $resultArr[$i][2] .= "  (".$currTime.")  ";
        //0000-00-00 
       // $sql20 = "SELECT id,IFNULL(LEFT(custName,20),'NEW'),custActive FROM view_phones WHERE `phone`='$phoneNum' AND id!='$id';";
        //$sql20 = "SELECT id,IFNULL(LEFT(custName,20),'NEW'),custActive FROM view_phones WHERE `phone`='$currPhoneNum' ORDER BY id DESC LIMIT 1;";
        
        $sql20 = "SELECT t1.id,IFNULL(LEFT(t2.`name`,20),'NEW') AS custName, t2.isactive AS custActive
              FROM `phones` t1 LEFT JOIN customers t2 ON t1.fk_customers=t2.id
              WHERE t1.`phone`='$phoneNum'  ORDER BY t1.id DESC LIMIT 1;";
        
        
        $currName = "UNKNOWN";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $currName = $row20[1];
            if($row20[2]=="0"){
                $currName .="(Inactive)";
            }
            $resultArr[$i][2] .= $currName;
        }
        $rs20->free();
        
        
    }

    
    
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}











if ($ok == 1 && $param == "300_50"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $CustomerId = $conn->real_escape_string($inParamsArr[1]);
    if($CustomerId==""){$CustomerId="-1";}
    $stageFLT = $conn->real_escape_string($inParamsArr[2]);
    if($stageFLT==""){$stageFLT="%";}
    
      
    $TodayBeginDttm = getTodayBeginDttm();
    
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $resultArr[0] =  array();
    $resultArr[0][0] =  "-1";
    
    $resultArr[0][1] =  "NONE";
    $resultArr[0][2] =  "-1";
    $resultArr[0][3] =  "-1";
    
    $resultArr[0][4] =  "----/--/-- --:--:--";
    $resultArr[0][5] = "-1";
    $resultArr[0][7] =  array();
    $resultArr[1] =  array();
    
    
    
    $currAccIdsArray = array();
    //                 0        1        2      3              4               5                6                    7               8
    $sql10="SELECT t1.id,t1.`name`,t1.stage,t1.dttm,t2.id AS tblId, t3.fk_waiters AS waiterId, '0.00' AS accTotal, '0.00' AS accBalance , t1.fk_customers
            FROM `accounts` t1 LEFT JOIN tables t2 ON t1.fk_tables=t2.id LEFT JOIN orders t3 ON t3.fk_accounts = t1.id 
            WHERE t1.fk_customers='$CustomerId' ORDER BY t1.dttm DESC LIMIT 10; ";
    
    
    /*
     //--------DEBUG  -------------
     $myDebugData = "300_50  CustomerId:$CustomerId      sql10   ".$conn->real_escape_string($sql10);
     $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
     $conn->query($mydebugsql);
     */
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $resultArr[0] = $row10;
        $currAccId = "-1";
        $currAccId = $row10[0];
        array_push($currAccIdsArray, $currAccId);
    }
    $rs10->free();
    
    
    $currAccIdsArraySTR = implode (",", $currAccIdsArray);
    // $sql20 = "SELECT t1.id,t1.dttm,t1.stage,t2.id AS wId,t2.`name` AS wName,'.','.'  FROM orders t1 LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id WHERE t1.fk_accounts='$AccId' ";
    
    $sql20 = "SELECT DISTINCT(t1.id),t1.dttm,t1.stage,t2.id AS wId,t2.`name` AS wName,'.','.'
                FROM orderlines t10 LEFT JOIN orders t1 ON t10.fk_orders=t1.id LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id WHERE t1.fk_accounts IN ($currAccIdsArraySTR) ";
    
    /*
    //--------DEBUG  -------------
    $myDebugData = "300_50   sql20   ".$conn->real_escape_string($sql20);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    
    /*
    if($stageFLT=="%"){
        $sql20.=" AND t10.stage LIKE '$stageFLT'";
    }elseif($stageFLT=="12"){
        $sql20.=" AND t10.stage IN (1,2)";
    }else{
        $sql20.=" AND t10.stage='$stageFLT'";
    }
    */
    // if($stageISMOVETBL=="MOVETBL"){$sql20.=" AND t10.stage IN (1,2) ";}
    
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $row20[7] = array();
        array_push($resultArr[1],$row20);
        $resultArr[0][5] = $row20[3];
    }
    $rs20->free();
    

    
    $OrdersArrSize =  sizeof($resultArr[1]);
    /*
    if($OrdersArrSize>0){
        $sql22 = "SELECT t2.fk_waiters,  IFNULL(SUM(t3.price),'0')+IFNULL(SUM(t4.price),'0') AS ordtot
                    FROM accounts t1 LEFT JOIN orders t2 ON t2.fk_accounts=t1.id LEFT JOIN orderlines t3 ON t3.fk_orders=t2.id LEFT JOIN con_ol_remarks t4 ON t4.fk_orderlines=t3.id
                    WHERE t1.id='$AccId' GROUP BY  t2.fk_waiters ORDER BY ordtot DESC LIMIT 1;";
        
        $rs22 = $conn->query($sql22);
        while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
            $resultArr[0][5] = $row22[0];
            $rs22->free();
        }
    }
    */
    /*
     //--------DEBUG  -------------
     $myDebugData = "100_10   OrdersArrSize:$OrdersArrSize    sql22   ".$conn->real_escape_string($sql22);
     $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
     $conn->query($mydebugsql);
     */
    
    
    for ($ord=0; $ord< $OrdersArrSize; $ord++){
        $currOrderId = $resultArr[1][$ord][0];
        //                   0      1                           2            3    4           5             6                     7         8              9
        $sql30 = "SELECT t1.id, t2.id AS itemId, t2.`name` AS itemName, t1.qty,t1.price, t1.stage, t3.id AS srvId, t3.`name` AS srvName,t1.fk_pricelists,'.'
                FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id) LEFT JOIN serveorder t3 ON t1.fk_serveorder=t3.id
                WHERE t1.fk_orders = '$currOrderId'";
        /*
        if($stageFLT=="%"){
            $sql30.=" AND t1.stage LIKE '$stageFLT' ";
        }elseif($stageFLT=="12"){
            $sql30.=" AND t1.stage IN (1,2) ";
        }else{
            $sql30.=" AND t1.stage='$stageFLT' ";
        }
        */
        //if($stageISMOVETBL=="MOVETBL"){$sql30.=" AND t1.stage IN (1,2) ";}
        $sql30 .=" ORDER BY t3.reppr, t2.`name`   ";
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $row30[10] = array();
            array_push($resultArr[1][$ord][7], $row30);
        }
        $rs30->free();
        
        
        
        $orderLinesArrSize = sizeof($resultArr[1][$ord]);
        for ($oline=0; $oline< $orderLinesArrSize; $oline++){
            $conOLId = $resultArr[1][$ord][7][$oline][0];
            //                  0        1         2       3               4                    5              6
            $sql40 = "SELECT t1.id,t1.`name`, t1.qty, t1.price, t2.id AS multId, t2.`name` AS multName, t1.fk_remarks
                FROM con_ol_remarks t1 LEFT JOIN remarkmults t2 ON t1.fk_remarkmults=t2.id WHERE t1.fk_orderlines = '$conOLId' ";
            $rs40 = $conn->query($sql40);
            while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
                array_push($resultArr[1][$ord][7][$oline][10], $row40);
            }
            $rs40->free();
        }
        
    } // end for $ord
    
    /*
     //--------DEBUG  -------------
     $myDebugData = "100_10   sql30   ".$conn->real_escape_string($sql30);
     $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
     $conn->query($mydebugsql);
     
     //--------DEBUG  -------------
     $myDebugData = "100_10   sql40   ".$conn->real_escape_string($sql40);
     $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
     $conn->query($mydebugsql);
     */
    
    $currTotal = 0;
    $currBal = 0;
    
    
    /*
    for ($ord=0; $ord< $OrdersArrSize; $ord++){
        $orderLinesArrSize = sizeof($resultArr[1][$ord][7]);
        for ($oline=0; $oline< $orderLinesArrSize; $oline++){
            $currTotal += $resultArr[1][$ord][7][$oline][4];
            $currOLStage =  $resultArr[1][$ord][7][$oline][5];
            if($currOLStage=="1" || $currOLStage=="2"){ $currBal += $resultArr[1][$ord][7][$oline][4];}
            
            $olRemarksArrSize= sizeof($resultArr[1][$ord][7][$oline][10]);
            for ($olrem=0; $olrem< $olRemarksArrSize; $olrem++){
                $currTotal += $resultArr[1][$ord][7][$oline][10][$olrem][3];
                if($currOLStage=="1" || $currOLStage=="2"){ $currBal += $resultArr[1][$ord][7][$oline][10][$olrem][3];}
            }//end for $olrem
            
            
        }//end for $oline2
        
        
    }//end for ord 2
    
    */
    
    $resultArr[0][6]= $currTotal;
    $resultArr[0][7]= $currBal;
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
    
}








//EIDIKOI KODIKOI STOIXEIA APO MHTRVO 
if ($ok == 1 && $param == "300_80"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $DebugTxt = $conn->real_escape_string("JRESPONDER $param  GO!!! #####################################");
    $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    
    
    /*
     $ArrSize = sizeof($inParamsArr);
     for ($i=0; $i< $ArrSize; $i++){
     $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
     }
     */
    
    
    $id=  $conn->real_escape_string($inParamsArr[0]);
    $afm = $conn->real_escape_string($inParamsArr[1]);
    
    $resultArr =  array();
    $resultArr[0] = "ERROR";   //Status
    $resultArr[1] = $afm;   //Status
    $resultArr[2] = "NONE";   //Name
    $resultArr[3] = "NONE";   //prof
    $resultArr[4] = "NONE";   //address
    $resultArr[5] = "NONE";   //area
    $resultArr[6] = "NONE";   //city
    $resultArr[7] = "NONE";   //doy
    $resultArr[8] = "NONE";   //tk
    $resultArr[9] = "NONE";   //addressnum
    
    
    
    $EidKod_Uname = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='AADE_EIDKOD_UNAME';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $EidKod_Uname = $row100[1];
    }
    $rs100->free();
    
    
    $EidKod_Pswd = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='AADE_EIDKOD_PSWD';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $EidKod_Pswd = $row100[1];
    }
    $rs100->free();
  
  
    
    
    
    $reqHeaderArray = array();
    $reqHeaderArray["UsernameToken"]= array();
    $reqHeaderArray["UsernameToken"]["Username"] = $EidKod_Uname;
    $reqHeaderArray["UsernameToken"]["Password"] = $EidKod_Pswd;
    
    
    $reqBodyArray = array();
    $reqBodyArray["ns2:rgWsPublic2AfmMethod"] = array();
    $reqBodyArray["ns2:rgWsPublic2AfmMethod"]["ns2:INPUT_REC"]= array();
    $reqBodyArray["ns2:rgWsPublic2AfmMethod"]["ns2:INPUT_REC"]["ns3:afm_called_by"] = "";
    $reqBodyArray["ns2:rgWsPublic2AfmMethod"]["ns2:INPUT_REC"]["ns3:afm_called_for"] =$afm ;
    
    
    $soapUrl = 'https://www1.gsis.gr/wsaade/RgWsPublic2/RgWsPublic2';
    
    $xml_post_string = '<env:Envelope xmlns:env="http://www.w3.org/2003/05/soap-envelope" xmlns:ns1="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd" xmlns:ns2="http://rgwspublic2/RgWsPublic2Service" xmlns:ns3="http://rgwspublic2/RgWsPublic2">';
    $xml_post_string .=  '<env:Header>';
    $xml_post_string .=  '<ns1:Security>';
    $xml_post_string .=  '<ns1:UsernameToken>';
    $xml_post_string .=   '<ns1:Username>$EidKod_Uname</ns1:Username>';
    $xml_post_string .=   '<ns1:Password>$EidKod_Pswd</ns1:Password>';
    $xml_post_string .=  '</ns1:UsernameToken>';
    $xml_post_string .=  '</ns1:Security>';
    $xml_post_string .=  '</env:Header>';
    $xml_post_string .=  '<env:Body>';
    $xml_post_string .=  '<ns2:rgWsPublic2AfmMethod>';
    $xml_post_string .=  '<ns2:INPUT_REC>';
    $xml_post_string .=  '<ns3:afm_called_by/>';
    $xml_post_string .=  '<ns3:afm_called_for>$afm</ns3:afm_called_for>';
    $xml_post_string .= '</ns2:INPUT_REC>';
    $xml_post_string .= '</ns2:rgWsPublic2AfmMethod>';
    $xml_post_string .= '</env:Body>';
      
    
    $DebugTxt = $conn->real_escape_string("JRESPONDER $param      XML: ". $xml_post_string );
    $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    
    
 
    $headers = array();
    //$headers["Content-Type"] = "application/soap+xml; charset=utf-8";
    // $headers["Content-Length"] = strlen($xml_post_string);
   // $headers["Security"]= array();
   // $headers["Security"]["UsernameToken"]= array();
   // $headers["Security"]["UsernameToken"]["Username"] = $EidKod_Uname;
   // $headers["Security"]["UsernameToken"]["Password"] = $EidKod_Pswd;
    
    $headers["ns1:Security"]= array();
    $headers["ns1:Security"]["ns1:UsernameToken"]= array();
    $headers["ns1:Security"]["ns1:UsernameToken"]["ns1:Username"] = $EidKod_Uname;
    $headers["ns1:Security"]["ns1:UsernameToken"]["ns1:Password"] = $EidKod_Pswd;
    
    
    
    $url = $soapUrl;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $xml_post_string);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $response1 = str_replace("<env:Body>","",$response);
    $response2 = str_replace("</env:Body>","",$response1);
    
    $parser = simplexml_load_string($response2);
    
    $DebugTxt = $conn->real_escape_string("JRESPONDER $param     Reply:  $response");
    $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    
    
    /*
    $SimpleXMLElementString = '<env:Envelope xmlns:env="http://www.w3.org/2003/05/soap-envelope" xmlns:ns1="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd" xmlns:ns2="http://rgwspublic2/RgWsPublic2Service" xmlns:ns3="http://rgwspublic2/RgWsPublic2">';
    $SimpleXMLElementString .= '</env:Envelope>';
    
    
    $xml_Doc = new SimpleXMLElement($SimpleXMLElementString);
    array_walk_recursive($reqBodyArray, array ($xml_Doc, 'addChild'));
    
    
    $DebugTxt = $conn->real_escape_string("JRESPONDER $param      XML: ". $xml_Doc->asXML() );
    $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    
    
    
    //MyDataArray_to_xml($reqBodyArray,$xml_Doc);
    $xml_String = $xml_Doc->asXML();
    $MyAadeURL = 'https://www1.gsis.gr/wsaade/RgWsPublic2/RgWsPublic2';
    
    $request = new Http_Request2($MyAadeURL);
    $url = $request->getUrl();
    $headers = $reqHeaderArray;
    $request->setHeader($headers);
    $request->setMethod(HTTP_Request2::METHOD_POST);
    $request->setBody($xml_String);
    $ReplyArr = array();
    
    try{
        $response = $request->send();
        //echo $response->getBody();
        $data =  $response->getBody();
            $DebugTxt = $conn->real_escape_string("JRESPONDER $param      ReplyData:  $data");
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        
    }
    catch (HttpException $ex){
            $DebugTxt = $conn->real_escape_string("JRESPONDER $param     ReplyError:  $ex");
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        
        //echo $ex;
    }
    
    if($data==""){$data="<noreply>nodata</noreply>";}
    
    
    */
    
    
    
    
    $conn->close();
    
    
    //$resultArr[0]=$sql10;
    $RequestServed = 1;
    echo json_encode($resultArr);
}













//---------------------------------------------------------------------------------









if ($ok == 1 && $param == "310_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $StatusFLT = "%";
    $id= $conn->real_escape_string($inParamsArr[0]);
    $StatusFLT= $conn->real_escape_string($inParamsArr[1]);
    if($StatusFLT==""){$StatusFLT="%";}
    
    
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedFromDate);
    $ToDttmGiven = getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttmGiven);
    $resultArr = array();
    $sql10 = "SELECT id,dttm, caller, ispicked, 'UNKNOWN' FROM rings WHERE ispicked LIKE '$StatusFLT' AND dttm>'$Fromdttm' AND dttm<='$ToDttm' order by dttm DESC";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    
    $ArrSize = sizeof($resultArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currPhoneNum = $resultArr[$i][2];
        
        $sql20 = "SELECT t2.id,CONCAT(t2.`name`,' ', t2.`person`) FROM phones t1 LEFT JOIN customers t2 ON t1.fk_customers=t2.id WHERE t1.`phone`='$currPhoneNum' ";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $resultArr[$i][4] = $row20[1];
        }
        $rs20->free();
    
    
    }
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}

















if ($ok == 1 && $param == "320_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $CustFLT = "%";
    $CustFLT= $conn->real_escape_string($inParamsArr[1]);
    if($CustFLT==""){$CustFLT="%";}
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    //$Fromdttm = getBeginDttmOfDate($askedFromDate);
    //$ToDttmGiven = getBeginDttmOfDate($askedToDate);
    //$ToDttm = getDatePlus24Hours($ToDttmGiven);
    
    
    //                  0       1           2          3         4              5                6
    //           7                       8
    //          9                 10                    11
    
    $resultArr = array();
    $sql10 = "SELECT t1.id,t1.dttm, CONCAT(t1.aitiologia,'  ',t1.remarks) ,t1.ammount,t1.remarks,t1.fk_parastatika,t1.fk_paytypes,
                t2.id as custId, t2.`name` AS custName,
                t3.id AS ktId, t3.`name` as ktName, t3.multfactor AS ktFactor 
              FROM cust_kiniseis t1 LEFT JOIN customers t2 ON t1.fk_customers=t2.id LEFT JOIN cust_kintypes t3 ON t1.fk_cust_kintypes=t3.id 
              WHERE dttm>='$askedFromDate' AND dttm  <='$askedToDate' AND t2.id LIKE '$CustFLT' 
                AND t2.isactive=1 AND t3.isactive=1 
              ORDER BY t1.dttm,t1.id";
    
    //$DebugText = "jresponder 320_00 sql10:  $sql10";
    //send_debug_syslogFromOuterScripts($DebugText,7,$LogSrv_Host,$LogSrv_Prt);
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}





if ($ok == 1 && $param == "320_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
  
    $resultArr = array();
    
    $sql10 = "SELECT id,`name`,multfactor FROM cust_kintypes WHERE id>1 AND isactive=1 ORDER BY multfactor,id;";
   
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    $conn->close();
    $RequestServed = 1;  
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
    
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $CustFLT = "%";
    $CustFLT= $conn->real_escape_string($inParamsArr[1]);
    
    
    $customerIDfilter = "%";
    if(substr($CustFLT,0,3)=="id:"){
        $customerIDfilter = substr($CustFLT,3);
    }
    
    if($CustFLT==""){$CustFLT="%";}else {{$CustFLT="%".$CustFLT."%";}}
    
    
    
    
    
    
    $resultArr = array();
    
    $sql10 = "SELECT  id,`name`,CONCAT('(',id,') ',`name`) AS cName 
              FROM customers  
              WHERE isactive=1   ";
    
    if($customerIDfilter!="%"){        $sql10.= "  AND id=$customerIDfilter  ";    }
    if($customerIDfilter=="%" && $CustFLT!="%"){ 
        $sql10.= " AND (id like '$CustFLT' OR `name` LIKE '$CustFLT' OR person LIKE '$CustFLT' OR  profession LIKE '$CustFLT' OR address LIKE '$CustFLT' OR afm LIKE '$CustFLT')    ";    
    }
    
    $sql10.= "  ORDER BY `name`";


    
    if($DebugON=="1"  && $debugParam==$param){
        //$currDttm = getCurrentMysqlDateTime();
        $DebugTxt = $conn->real_escape_string("jresponder $param  sql10:$sql10");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}









if ($ok == 1 && $param == "330_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $RepParam = "1";
    $RepParam= $conn->real_escape_string($inParamsArr[1]);
    if($RepParam==""){$RepParam="1";}
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    
    $currDttm = getCurrentMysqlDateTime();
    $resultArr = array();
    
    $allCustArr = array();
    $sql10 = "SELECT id,`name`,
              '0.00' AS oldX, '0.00' AS oldP, '0.00' AS pX,  '0.00' AS pP,  '0.00' AS prY,  '0.00' AS newY      
              FROM customers 
              order by `name`,id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($allCustArr, $row10);
    }
    $rs10->free();
    
    
    
    
    $allCustArrSize = sizeof($allCustArr);
    for ($c=0; $c< $allCustArrSize; $c++){
        $currCustId = $allCustArr[$c][0];
        
        $ThisCustHasKiniseis="0";
        $sql20 = "SELECT id,dttm FROM cust_kiniseis WHERE fk_customers='$currCustId' ";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $ThisCustHasKiniseis="1";;
        }
        $rs20->free();
        
        
        if( $ThisCustHasKiniseis=="1"){
            
            //oldX
            $sql30 = "SELECT count(id),IFNULL(sum(ammount),'0') FROM cust_kiniseis WHERE fk_customers='$currCustId' AND dttm<'$askedFromDate' AND fk_cust_kintypes IN (2,3)";
            $rs30 = $conn->query($sql30);
            while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
                $allCustArr[$c][2]=$row30[1];
            }
            $rs30->free();
            
            
            //oldP
            $sql32 = "SELECT count(id),IFNULL(sum(ammount),'0') FROM cust_kiniseis WHERE fk_customers='$currCustId' AND dttm<'$askedFromDate' AND fk_cust_kintypes =4";
            $rs32 = $conn->query($sql32);
            while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
                $allCustArr[$c][3]=$row32[1];
            }
            $rs32->free();
            
            
            //currX
            $sql34 = "SELECT count(id),IFNULL(sum(ammount),'0') FROM cust_kiniseis WHERE fk_customers='$currCustId' AND dttm>='$askedFromDate' AND dttm<='$askedToDate' AND fk_cust_kintypes IN (2,3)";
            $rs34 = $conn->query($sql34);
            while ($row34 = $rs34->fetch_array(MYSQLI_NUM)) {
                $allCustArr[$c][4]=$row34[1];
            }
            $rs34->free();

            //currP
            $sql34 = "SELECT count(id),IFNULL(sum(ammount),'0') FROM cust_kiniseis WHERE fk_customers='$currCustId' AND dttm>='$askedFromDate' AND dttm<='$askedToDate' AND fk_cust_kintypes =4";
            $rs34 = $conn->query($sql34);
            while ($row34 = $rs34->fetch_array(MYSQLI_NUM)) {
                $allCustArr[$c][5]=$row34[1];
            }
            $rs34->free();
            
            
            $allCustArr[$c][6] = $allCustArr[$c][4]-$allCustArr[$c][5];
            
            $allCustArr[$c][7] = $allCustArr[$c][2]-$allCustArr[$c][3] + $allCustArr[$c][6] ;
            
            
            
            if($RepParam=="1"){
                if($allCustArr[$c][7]!=0){
                    array_push($resultArr, $allCustArr[$c]);
                }                
            }
            
            
            if($RepParam=="2"){
                array_push($resultArr, $allCustArr[$c]);
            }
            
            
            if($RepParam=="3"){
                if($allCustArr[$c][4]!=0 || $allCustArr[$c][5]!=0 ){
                    array_push($resultArr, $allCustArr[$c]);
                }
            }
            
            
            
            
             
        }//end if has kiniseis

    }//end for customers
    

    $allCustArr = array();

    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}











if ($ok == 1 && $param == "340_00"){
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
    
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}














//=========================================================================================================


if ($ok == 1 && $param == "400_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedDate= $conn->real_escape_string($inParamsArr[2]);
    
    $currDttm = getCurrentMysqlDateTime();
    $Fromdttm = getBeginDttmOfDate($askedDate);
    $ToDttm = getDatePlus24Hours($Fromdttm);
    
  
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param  askedDate:$askedDate  From $Fromdttm  To $ToDttm   ==================================";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    
    $resultArr = array();
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "****  Z Report ****" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
   // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ; 
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ; 
    $RepBlockArr[2][2][0] =  "Ημ.Εκτύπωσης:" ; //Data Lines
    $RepBlockArr[2][2][1] =  convertMysqlToHumanDateTime($currDttm) ; 
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    

    
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param   *********************   ΠΑΡΑΓΓΕΛΙΕΣ - ΠΑΡΑΣΤΑΤΙΚΑ  ********************";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    
       
    //*********************   ΠΑΡΑΓΓΕΛΙΕΣ - ΠΑΡΑΣΤΑΤΙΚΑ  ********************
    /*
         $sql10 = "SELECT FORMAT((IFNULL( SUM(t2.price),'0')+IFNULL(SUM(t3.price),'0')) ,2) AS totals  FROM orders  t1 LEFT JOIN orderlines t2 ON t2.fk_orders=t1.id LEFT JOIN con_ol_remarks t3 ON t3.fk_orderlines=t2.id
              WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t2.stage IN(1,2,3);";
     */
    
    $SynoloParaggelion = "0";
    $sql10 = "SELECT ROUND(IFNULL( SUM(t2.price),'0') ,2) AS totals,'0'  FROM orders  t1 LEFT JOIN orderlines t2 ON t2.fk_orders=t1.id 
              WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t2.stage IN(1,2,3);";
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param    sql10  $sql10";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $SynoloParaggelion = $row10[0];
    }
    $rs10->free();
    
    
    
  
    
    
    
    $sql11 = "SELECT ROUND(IFNULL(SUM(t3.price),'0') ,2) AS totals,'0'  FROM orders  t1 LEFT JOIN orderlines t2 ON t2.fk_orders=t1.id LEFT JOIN con_ol_remarks t3 ON t3.fk_orderlines=t2.id
              WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t2.stage IN(1,2,3);";
    
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param    sql11  $sql11";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    $rs11 = $conn->query($sql11);
    while ($row11 = $rs11->fetch_array(MYSQLI_NUM)) {
        $SynoloParaggelion += $row11[0];
    }
    $rs11->free();
    
   
    
    $SynoloParaggelion = floatval($SynoloParaggelion);
    $SynoloParaggelion = number_format((float)$SynoloParaggelion, 2, '.', '');
  
    /*
    //--------DEBUG  -------------
    $myDebugData = "ZREPORTS    SynoloParaggelion:$SynoloParaggelion    ";
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
 
       
    //---$AkyroseisParaggelion
    
    $AkyroseisParaggelion = "0";
    $sql10 = "SELECT ROUND(IFNULL( SUM(t2.price),'0') ,2) AS totals,'0'  FROM orders  t1 LEFT JOIN orderlines t2 ON t2.fk_orders=t1.id 
              WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t2.stage IN (8,9);";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $AkyroseisParaggelion = $row10[0];
    }
    $rs10->free();
    
    
    
    $sql10 = "SELECT ROUND(IFNULL(SUM(t3.price),'0') ,2) AS totals,'0'  FROM orders  t1 LEFT JOIN orderlines t2 ON t2.fk_orders=t1.id LEFT JOIN con_ol_remarks t3 ON t3.fk_orderlines=t2.id
              WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t2.stage IN (8,9);";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $AkyroseisParaggelion += $row10[0];
    }
    $rs10->free();
    
    $AkyroseisParaggelion = floatval($AkyroseisParaggelion);
    $AkyroseisParaggelion = number_format((float)$AkyroseisParaggelion, 2, '.', '');
    
  
  
    
    $Ekdothenta = "0";
    $sql10 = "SELECT ROUND( IFNULL(SUM(t1.price),'0'),2) AS totals,'0'  
              FROM  parlines t1 LEFT JOIN parastatika t2 ON t1.fk_parastatika = t2.id LEFT JOIN parseires t3 ON t2.fk_parseires = t3.id LEFT JOIN partypes t4 ON t3.fk_partypes=t4.id
              WHERE t2.dttm>'$Fromdttm' AND t2.dttm<='$ToDttm' AND t4.stage='2'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $Ekdothenta = $row10[0];
    }
    $rs10->free();

   
    
    $akyrotika = "0";
    $sql10 = "SELECT ROUND(IFNULL(SUM(t1.price),'0'),2) AS totals,'0' 
              FROM  parlines t1 LEFT JOIN parastatika t2 ON t1.fk_parastatika = t2.id LEFT JOIN parseires t3 ON t2.fk_parseires = t3.id LEFT JOIN partypes t4 ON t3.fk_partypes=t4.id
              WHERE t2.dttm>'$Fromdttm' AND t2.dttm<='$ToDttm' AND t4.stage IN (8,9)";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $akyrotika = $row10[0];
    }
    $rs10->free();
    
 
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΑΡΑΓΓΕΛΙΕΣ - ΠΑΡΑΣΤΑΤΙΚΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΥΠΟΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();      //DATA
   // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "ΣΥΝΟΛΟ ΠΑΡΑΓΓΕΛΙΩΝ:" ; //Data Lines
    $RepBlockArr[2][0][1] =  $SynoloParaggelion;
    $RepBlockArr[2][1][0] =  "ΑΚΥΡΩΣΕΙΣ ΠΑΡΑΓΓΕΛΙΩΝ:" ; //Data Lines
    $RepBlockArr[2][1][1] =  $AkyroseisParaggelion ;
    $RepBlockArr[2][2][0] =  "ΕΚΔΟΘΕΝΤΑ:" ; //Data Lines
    $RepBlockArr[2][2][1] =  $Ekdothenta ;
    $RepBlockArr[2][3][0] =  "ΑΚΥΡΩΤΙΚΑ:" ; //Data Lines
    $RepBlockArr[2][3][1] =  $akyrotika ;
    
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
      
    
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param   *********************   EISPRAXEIS  ********************";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    //*********************   EISPRAXEIS  ********************
    $paytypesArray = array();
    $sql20 = "SELECT id,`name`,'0' FROM paytypes WHERE isactive=1";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($paytypesArray, $row20);
    }
    $rs20->free();
    
     
    $paytypesArraySize = sizeof($paytypesArray);
    for ($i=0; $i< $paytypesArraySize; $i++){
        $currPayTypeId = $paytypesArray[$i][0];
        $sql25="SELECT ROUND(IFNULL(SUM(t1.ammount),'0'),2),'0'   FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id WHERE t2.dttm>'$Fromdttm' AND t2.dttm <='$ToDttm' AND  t1.fk_paytypes='$currPayTypeId'";
        
        $rs25 = $conn->query($sql25);
        while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
            $paytypesArray[$i][2] =  $row25[0];
        }
        $rs25->free();
        
    }
   
    /*
    //--------DEBUG  -------------
    $myDebugData = 'ZREPORTS sql25   '.$conn->real_escape_string($sql25);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΙΣΠΡΑΞΕΙΣ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΥΠΟΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
   // $RepBlockArr[2][0] = array();
    for ($i=0; $i< $paytypesArraySize; $i++){
        $currRecord=array();
        $currRecord[0]= $paytypesArray[$i][1];
        $currRecord[1]= $paytypesArray[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param   *********************    POLISEIS ANA GROUP  *******************";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    //*********************   POLISEIS ANA GROUP********************
    
    $GroupSalesArr = array();
  
    $sql30 = "SELECT  LEFT(t6.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1>0   ,  ROUND(IFNULL(SUM(t1.qty),'0'),3)    ,  ROUND(IFNULL(SUM(t1.qty),'0'),0)    ) AS  totqty,
		ROUND( IFNULL(SUM(t1.price),'0'), 2)  AS TotalV , t6.id  
              FROM orderlines t1 LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id LEFT JOIN itemgroups t6 ON t5.fk_itemgroups=t6.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3)
              GROUP BY t6.id";
    
    
    //--------DEBUG  -------------
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param    sql30  $sql30";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($GroupSalesArr, $row30);
    }
    $rs30->free();
    
    
    
    $GroupSalesArrArrSize = sizeof($GroupSalesArr);
    for ($i=0; $i< $GroupSalesArrArrSize; $i++){
        $currArrId = $GroupSalesArr[$i][3];
        $sql32 = "SELECT  '0', IFNULL(SUM(t1.price),'0') ,'0'  
            FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id LEFT JOIN orders t22 ON t2.fk_orders=t22.id LEFT JOIN items t3 ON t2.fk_items=t3.id 
            LEFT JOIN itemcats t4 ON t3.fk_itemcats=t4.id LEFT JOIN itemgroups t5 on t4.fk_itemgroups=t5.id 
        WHERE t5.id = '$currArrId'  AND  t22.dttm>'$Fromdttm' AND t22.dttm<='$ToDttm'";
        
        
        if($DebugON=="1" && $i==0){
            $myDebugText = "param $param    sql32  $sql32";
            $myDebugData = $conn->real_escape_string($myDebugText);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }
        
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $GroupSalesArr[$i][2] += $row32[1];
            $GroupSalesArr[$i][2]  = floatval($GroupSalesArr[$i][2] );
            $GroupSalesArr[$i][2]  = number_format((float)$GroupSalesArr[$i][2] , 2, '.', '');
           
        }
        $rs32->free();
        
    }
    
    /*
    $myDebugData = 'GroupSalesArr :'.$conn->real_escape_string(json_encode($GroupSalesArr));
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
   */
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    $GroupSalesArrSize = sizeof($GroupSalesArr);
    
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $TotalsArr[1] += $GroupSalesArr[$i][1];
        $TotalsArr[2] += $GroupSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ GROUP";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'GROUP';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
   // $RepBlockArr[2][0] = array();
   
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $GroupSalesArr[$i][0];
        $currRecord[1]= $GroupSalesArr[$i][1];
        $currRecord[2]= $GroupSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param   *********************    POLISEIS ANA ΚΑΤΗΓΟΡΙΑ  *******************";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    //*********************   POLISEIS ANA ΚΑΤΗΓΟΡΙΑ ********************
    

    $CatSalesArr = array();
    $sql30 = "SELECT  LEFT(t5.`name`,18), 
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , ROUND(IFNULL(SUM(t1.qty),'0'),3)    , ROUND(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		ROUND(IFNULL(SUM(t1.price),'0') ,2)  AS TotalV , t5.id
              FROM orderlines t1 LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id 
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3)
              GROUP BY t5.id";
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param  Category  sql30  $sql30";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($CatSalesArr, $row30);
    }
    $rs30->free();
    
  
    
    
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currArrId = $CatSalesArr[$i][3];
        $sql32 = "SELECT  '0', IFNULL(SUM(t1.price),'0')
            FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id   LEFT JOIN orders t22 ON t2.fk_orders=t22.id  LEFT JOIN items t3 ON t2.fk_items=t3.id
            LEFT JOIN itemcats t4 ON t3.fk_itemcats=t4.id 
        WHERE t4.id = '$currArrId'  AND  t22.dttm>'$Fromdttm' AND t22.dttm<='$ToDttm' ";
        
        if($DebugON=="1" && $i==0){
            $myDebugText = "param $param  Category  sql32  $sql32";
            $myDebugData = $conn->real_escape_string($myDebugText);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }
        
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $CatSalesArr[$i][2] += $row32[1];
            $CatSalesArr[$i][2]  = floatval($CatSalesArr[$i][2] );
            $CatSalesArr[$i][2]  = number_format((float)$CatSalesArr[$i][2] , 2, '.', '');
            
        }
        $rs32->free();
        
    }
    
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $TotalsArr[1] += $CatSalesArr[$i][1];
        $TotalsArr[2] += $CatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ ΚΑΤΗΓΟΡΙΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΚΑΤΗΓΟΡΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
   // $RepBlockArr[2][0] = array();
   
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $CatSalesArr[$i][0];
        $currRecord[1]= $CatSalesArr[$i][1];
        $currRecord[2]= $CatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param   *********************    ΑΝΑ ΣΕΡΒΙΤΟΡΟ ΠΩΛΗΣΕΙΣ ΚΑΙ ΕΙΣΠΡΑΞΕΙΣ   *******************";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    
    //********************* ΑΝΑ ΣΕΡΒΙΤΟΡΟ ΠΩΛΗΣΕΙΣ ΚΑΙ ΕΙΣΠΡΑΞΕΙΣ ****************************************
    $WaiterSalesArr = array();
 
    $sql40 = "SELECT  LEFT(`name`,18),'0','0',id FROM waiters WHERE id>1 AND isactive=1 ORDER BY isdeliveryboy,`name`" ;
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param    sql40  $sql40";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    $rs40 = $conn->query($sql40);
    while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
        array_push($WaiterSalesArr, $row40);
    }
    $rs40->free();
    
    
    
    
    
    
    
    $WaiterSalesArrSize = sizeof($WaiterSalesArr);
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        
        
        //poliseis
        $currWaiterId = $WaiterSalesArr[$i][3];
        $currOrderId="-1";
        
        $sql41 = "SELECT  t1.id, t2.id, 
                FORMAT((IFNULL(SUM(t3.price),'0') ),2) AS price , t1.id
                FROM   orders t1 LEFT JOIN accounts t2 ON t1.fk_accounts=t2.id   LEFT JOIN orderlines t3 ON t3.fk_orders=t1.id
                WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t3.stage IN (1,2,3)  AND t1.fk_waiters='$currWaiterId'
                GROUP BY t1.id;";
        
        if($DebugON=="1" && $i==0){
            $myDebugText = "param $param    sql41  $sql41";
            $myDebugData = $conn->real_escape_string($myDebugText);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }
        
        
        $rs41 = $conn->query($sql41);
        while ($row41 = $rs41->fetch_array(MYSQLI_NUM)) {
            $WaiterSalesArr[$i][1] += $row41[2];
        }
        $rs41->free();
        
        
        
        $sql42 = "SELECT '0',IFNULL(SUM(t1.price),'0') 
                  FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id
                   LEFT JOIN orders t3 ON t2.fk_orders=t3.id 
                   WHERE t3.fk_waiters='$currWaiterId' 
                    AND t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t2.stage IN (1,2,3)";
        
        /*
         *  
        $sql42 = "SELECT '0',IFNULL(SUM(t1.price),'0') 
                  FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id
                   LEFT JOIN orders t3 ON t2.fk_orders=t3.id 
                   WHERE t3.fk_waiters='$currWaiterId' AND 
                   t3.id='$currOrderId'";
         */
        if($DebugON=="1" && $i==0){
            $myDebugText = "param $param    sql42  $sql42";
            $myDebugData = $conn->real_escape_string($myDebugText);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }
        
        
        $rs42 = $conn->query($sql42);
        while ($row42 = $rs42->fetch_array(MYSQLI_NUM)) {
            $WaiterSalesArr[$i][1] += $row42[1];            
        }
        $rs42->free();
        
        
 
        $WaiterSalesArr[$i][1]  = floatval($WaiterSalesArr[$i][1] );
        $WaiterSalesArr[$i][1]  = number_format((float)$WaiterSalesArr[$i][1] , 2, '.', '');
        
        //eispraxeis
        
        $sql47 = "SELECT ROUND(IFNULL(SUM(t1.ammount),'0'),2),'0'   FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id
                  WHERE t2.fk_waiters='$currWaiterId' AND  t2.dttm>'$Fromdttm' AND t2.dttm<='$ToDttm' ";
        
        if($DebugON=="1" && $i==0){
            $myDebugText = "param $param    sql47  $sql47";
            $myDebugData = $conn->real_escape_string($myDebugText);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }
        
        
        $rs47 = $conn->query($sql47);
        while ($row47 = $rs47->fetch_array(MYSQLI_NUM)) {
            $WaiterSalesArr[$i][2] =  $row47[0];
        }
        $rs47->free();
        $WaiterSalesArr[$i][2]  = floatval($WaiterSalesArr[$i][2] );
        $WaiterSalesArr[$i][2]  = number_format((float)$WaiterSalesArr[$i][2] , 2, '.', '');
        
        
        
    }//end for i
    
    
    
    
    
    
    
    $TotalsArr=array();
    
    $TotalsArr[0]="ΣΥΝ"; 
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $TotalsArr[1] += $WaiterSalesArr[$i][1];
        $TotalsArr[2] += $WaiterSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΑ ΣΕΡΒΙΤΟΡΟ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΣΕΡΒΙΤΟΡΟΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΠΩΛΗΣΕΙΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΕΙΣΠΡΑΞΕΙΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
   // $RepBlockArr[2][0] = array();
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $WaiterSalesArr[$i][0];
        $currRecord[1]= $WaiterSalesArr[$i][1];
        $currRecord[2]= $WaiterSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    
    
    
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param   *********************   ΑΝΑ ΩΡΑ ΠΩΛΗΣΕΙΣ ΚΑΙ ΕΙΣΠΡΑΞΕΙΣ  *******************";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    //********************* ΑΝΑ ΩΡΑ ΠΩΛΗΣΕΙΣ ΚΑΙ ΕΙΣΠΡΑΞΕΙΣ ****************************************
    
    $HourSalesArr = array();
    $DateHours = array("0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23");
    for ($i=0; $i< 24; $i++){
        $HourSalesArr[$i] = array();
        $HourSalesArr[$i][0] = $i;
        /*
         *         $sql50 = "SELECT FORMAT( IFNULL(SUM(t1.price),'0')  +IFNULL(SUM(t2.price),'0') ,2) as TotalV  
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND HOUR(t3.dttm)='$i'";
         */
        $sql50 = "SELECT ROUND( IFNULL(SUM(t1.price),'0') ,2) as TotalV  ,'0'  
              FROM orderlines t1  LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND HOUR(t3.dttm)='$i'";
        
        
        if($DebugON=="1" ){
            $myDebugText = "param $param    sql50  $sql50";
            $myDebugData = $conn->real_escape_string($myDebugText);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }
        
        
        $rs50 = $conn->query($sql50);
        while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
            $HourSalesArr[$i][1] =  $row50[0];
        }
        $rs50->free();
     
        
        $sql52 = "SELECT '0',SUM(t1.price) FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id 
                  LEFT JOIN orders t3 ON t2.fk_orders=t3.id   
                  WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t2.stage IN (1,2,3) AND HOUR(t3.dttm)='$i'";
        $rs52 = $conn->query($sql52);
        while ($row52 = $rs52->fetch_array(MYSQLI_NUM)) {
            $HourSalesArr[$i][1] += $row52[1];
            $HourSalesArr[$i][1]  = floatval($HourSalesArr[$i][1] );
            $HourSalesArr[$i][1]  = number_format((float)$HourSalesArr[$i][1] , 2, '.', '');
            
        }
        $rs52->free();
        
        
        
        
        $sql32 = "SELECT ROUND(IFNULL(SUM(t1.ammount),'0'),2),'0'   FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id 
                  WHERE t2.dttm>'$Fromdttm' AND t2.dttm<='$ToDttm' AND HOUR(t2.dttm)='$i'";
        
        
        
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $HourSalesArr[$i][2] =  $row32[0];
        }
        $rs32->free();
        
    }
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    $HourSalesArrSize = sizeof($HourSalesArr);
    for ($i=0; $i< $HourSalesArrSize; $i++){
        $TotalsArr[1] += $HourSalesArr[$i][1];
        $TotalsArr[2] += $HourSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΑΛΥΣΗ ΑΝΑ ΩΡΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΩΡΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΠΩΛΗΣΕΙΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΕΙΣΠΡΑΞΕΙΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
   // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $HourSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $HourSalesArr[$i][0];
        $currRecord[1]= $HourSalesArr[$i][1];
        $currRecord[2]= $HourSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param   *********************   ΑΠΟΔΟΣΗ ΦΠΑ   *******************";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    
    //********************* ΑΠΟΔΟΣΗ ΦΠΑ  ********************
    $VatSalesArr = array();
    $sql40 = "SELECT CONCAT(t1.`name`,' (',t1.vatclass,')') AS vatTitle,  
              ROUND((IFNULL(SUM(t2.price),'0')-IFNULL(SUM(t2.vatammount),'0')),2) AS FTEO    , 
              ROUND( IFNULL(SUM(t2.vatammount),'0'),2) AS fpa
              FROM vat t1 LEFT JOIN parlines t2 ON t2.fk_vat=t1.id  LEFT JOIN parastatika t3 ON t2.fk_parastatika = t3.id
                 LEFT JOIN parseires t4 ON t3.fk_parseires=t4.id LEFT JOIN partypes t5 ON t4.fk_partypes=t5.id
                WHERE t1.isactive=1 AND t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t5.stage=3 
                GROUP BY t1.id";
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param  VAT  sql40  $sql40";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    $rs40 = $conn->query($sql40);
    while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
        array_push($VatSalesArr, $row40);
    }
    $rs40->free();
    
    /*
    //--------DEBUG  -------------
    $myDebugData = 'sql40   '.$conn->real_escape_string($sql40);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    $VatSalesArrSize = sizeof($VatSalesArr);
    
    for ($i=0; $i< $VatSalesArrSize; $i++){
        $TotalsArr[1] += $VatSalesArr[$i][1];
        $TotalsArr[2] += $VatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΑΛΥΣΗ ΦΠΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΥΠΟΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΦΤΕΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΦΠΑ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    for ($i=0; $i< $VatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $VatSalesArr[$i][0];
        $currRecord[1]= $VatSalesArr[$i][1];
        $currRecord[2]= $VatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param   *********************   POLISEIS ANA TIMOKATALOGO   *******************";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    //*********************   POLISEIS ANA TIMOKATALOGO ********************

    $PrListSalesArr = array();
    /*
    $sql55 = "SELECT  LEFT(t5.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , ROUND(IFNULL(SUM(t1.qty),'0'),3)    , ROUND(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		ROUND(IFNULL(SUM(t1.price),'0') ,2)  AS TotalV , t5.id
              FROM orderlines t1 LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3)
              GROUP BY t5.id";
    */
    
    $sql55 = "SELECT  LEFT(t5.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , ROUND(IFNULL(SUM(t1.qty),'0'),3)    , ROUND(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		ROUND(IFNULL(SUM(t1.price),'0') ,2)  AS TotalV , t5.id
              FROM orderlines t1 LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  pricelists t5 ON t1.fk_pricelists=t5.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3)
              GROUP BY t5.id";
    
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param   sql55  $sql55";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    $rs55 = $conn->query($sql55);
    while ($row55 = $rs55->fetch_array(MYSQLI_NUM)) {
        array_push($PrListSalesArr, $row55);
    }
    $rs55->free();
    
    /*
     //--------DEBUG  -------------
     $myDebugData = 'sql55 cat  '.$conn->real_escape_string($sql55);
     $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
     $conn->query($mydebugsql);
     */
    
    
    $PrListSalesArrSize = sizeof($PrListSalesArr);
    for ($i=0; $i< $PrListSalesArrSize; $i++){
        $currArrId = $PrListSalesArr[$i][3];
        $sql32 = "SELECT  '0', IFNULL(SUM(t1.price),'0')
            FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id   LEFT JOIN orders t22 ON t2.fk_orders=t22.id  LEFT JOIN items t3 ON t2.fk_items=t3.id
            LEFT JOIN itemcats t4 ON t3.fk_itemcats=t4.id
        WHERE t4.id = '$currArrId'  AND  t22.dttm>'$Fromdttm' AND t22.dttm<='$ToDttm' ";
        
        
        if($DebugON=="1" && $i==0){
            $myDebugText = "param $param   sql32  $sql32";
            $myDebugData = $conn->real_escape_string($myDebugText);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }
        
        
        
        
        /*
         //--------DEBUG  -------------
         $myDebugData = 'sql32   '.$conn->real_escape_string($sql32);
         $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
         $conn->query($mydebugsql);
         */
        
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $PrListSalesArr[$i][2] += $row32[1];
            $PrListSalesArr[$i][2]  = floatval($PrListSalesArr[$i][2] );
            $PrListSalesArr[$i][2]  = number_format((float)$PrListSalesArr[$i][2] , 2, '.', '');
            
        }
        $rs32->free();
        
    }
    
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $PrListSalesArrSize = sizeof($PrListSalesArr);
    for ($i=0; $i< $PrListSalesArrSize; $i++){
        $TotalsArr[1] += $PrListSalesArr[$i][1];
        $TotalsArr[2] += $PrListSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ ΤΙΜΟΚΑΤΑΛΟΓΟ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΚΑΤΗΓΟΡΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $PrListSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $PrListSalesArr[$i][0];
        $currRecord[1]= $PrListSalesArr[$i][1];
        $currRecord[2]= $PrListSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    
    
    
    
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugText = "param $param   *********************   $param   END  $SUPERADMIN_FEATURE  $SUPERADMIN_ACTIVATED  *******************";
        $myDebugData = $conn->real_escape_string($myDebugText);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    
    
    
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}





















if ($ok == 1 && $param == "402_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedDate= $conn->real_escape_string($inParamsArr[2]);
    $askedWaiterId = $conn->real_escape_string($inParamsArr[3]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedDate);
    $ToDttm = getDatePlus24Hours($Fromdttm);
    
    $resultArr = array();
    
    
    $WaiterName = "NONE";
    $sql05 = "SELECT id,`name` FROM waiters WHERE id='$askedWaiterId'";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $WaiterName =  $row05[1];
    }
    $rs05->free();
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "****  Waiter Report ****" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ;
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[2][2][0] =  "Ημ.Εκτύπωσης:" ; //Data Lines
    $RepBlockArr[2][2][1] =  convertMysqlToHumanDateTime($currDttm) ;
    $RepBlockArr[2][3][0] =  "Σερβιτόρος:" ; //Data Lines
    $RepBlockArr[2][3][1] =  $WaiterName ;
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    //********************* ΑΝΑ ΣΕΡΒΙΤΟΡΟ ΠΩΛΗΣΕΙΣ  ****************************************
    $WaiterSalesArr = array();
   /*
    $sql10 = "SELECT  CONCAT(t2.`name`,'  (', DATE_FORMAT(t2.dttm, '%H:%i')  ,')' )   AS accNameTime ,
                DATE_FORMAT(t1.dttm, '%H:%i') AS tm,   FORMAT((IFNULL(SUM(t3.price),'0')  +IFNULL(SUM(t4.price) ,'0')),2) AS price 
                FROM   orders t1 LEFT JOIN accounts t2 ON t1.fk_accounts=t2.id   LEFT JOIN orderlines t3 ON t3.fk_orders=t1.id  
                LEFT JOIN con_ol_remarks t4 ON t4.fk_orderlines=t3.id 
                WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t3.stage IN (1,2,3)  AND t1.fk_waiters='$askedWaiterId' 
                GROUP BY t1.id;";
    
    */
    $sql10 = "SELECT  CONCAT(t2.`name`,'  (', DATE_FORMAT(t2.dttm, '%H:%i')  ,')' )   AS accNameTime ,
                DATE_FORMAT(t1.dttm, '%H:%i') AS tm,   
                FORMAT((IFNULL(SUM(t3.price),'0') ),2) AS price , t1.id 
                FROM   orders t1 LEFT JOIN accounts t2 ON t1.fk_accounts=t2.id   LEFT JOIN orderlines t3 ON t3.fk_orders=t1.id
                WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t3.stage IN (1,2,3)  AND t1.fk_waiters='$askedWaiterId'
                GROUP BY t1.id;";
    

        
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($WaiterSalesArr, $row10);
    }
    $rs10->free();
  
    
    $WaiterSalesArrSize = sizeof($WaiterSalesArr);
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $currOrderId = $WaiterSalesArr[$i][3];
        
        
        $sql32 = "SELECT '0',IFNULL(SUM(t1.price),'0') FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id 
                   LEFT JOIN orders t3 ON t2.fk_orders=t3.id WHERE t3.fk_waiters='$askedWaiterId' AND 
                   t3.id='$currOrderId'";
        /*
        //--------DEBUG  -------------
        $myDebugData = 'sql32   size:$WaiterSalesArrSize  i: $i  sql: '.$conn->real_escape_string($sql32);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        */
        
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $WaiterSalesArr[$i][2] += $row32[1];
            $WaiterSalesArr[$i][2]  = floatval($WaiterSalesArr[$i][2] );
            $WaiterSalesArr[$i][2]  = number_format((float)$WaiterSalesArr[$i][2] , 2, '.', '');
            
        }
        $rs32->free();
      
    }
    
       
    
    
  
    $WaiterSalesArrSize = sizeof($WaiterSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1] ="";
    $TotalsArr[2] = 0;
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $TotalsArr[2] += $WaiterSalesArr[$i][2];
    }
    
    $TotalsArr[2] = number_format($TotalsArr[2],2);
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΣΕΡΒΙΤΟΡΟΥ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΡΑΠ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΩΡΑ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $WaiterSalesArr[$i][0];
        $currRecord[1]= $WaiterSalesArr[$i][1];
        $currRecord[2]= $WaiterSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
  
    
    
    //********************* ΑΝΑ ΣΕΡΒΙΤΟΡΟ ΑΚΥΡΩΣΕΙΣ  ****************************************
    $WaiterSalesArr = array();
  
    
    $sql10 = "SELECT  CONCAT(t2.`name`,'  (', DATE_FORMAT(t2.dttm, '%H:%i')  ,')' )   AS accNameTime ,
                DATE_FORMAT(t1.dttm, '%H:%i') AS tm,   FORMAT((IFNULL(SUM(t3.price),'0') ),2) AS price , t1.id  
                FROM   orders t1 LEFT JOIN accounts t2 ON t1.fk_accounts=t2.id   LEFT JOIN orderlines t3 ON t3.fk_orders=t1.id
                LEFT JOIN con_ol_remarks t4 ON t4.fk_orderlines=t3.id
                WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t3.stage=4  AND t1.fk_waiters='$askedWaiterId'
                GROUP BY t1.id;";
  
    /*
     *     $sql10 = "SELECT  CONCAT(t2.`name`,'  (', DATE_FORMAT(t2.dttm, '%H:%i')  ,')' )   AS accNameTime ,
                DATE_FORMAT(t1.dttm, '%H:%i') AS tm,   FORMAT((IFNULL(SUM(t3.price),'0')  +IFNULL(SUM(t4.price) ,'0')),2) AS price
                FROM   orders t1 LEFT JOIN accounts t2 ON t1.fk_accounts=t2.id   LEFT JOIN orderlines t3 ON t3.fk_orders=t1.id
                LEFT JOIN con_ol_remarks t4 ON t4.fk_orderlines=t3.id
                WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t3.stage=4  AND t1.fk_waiters='$askedWaiterId'
                GROUP BY t1.id;";
     */
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($WaiterSalesArr, $row10);
    }
    $rs10->free();
    
  
    
    $WaiterSalesArrSize = sizeof($WaiterSalesArr);
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $currOrderId = $WaiterSalesArr[$i][3];
        
        
        $sql32 = "SELECT '0',IFNULL(SUM(t1.price),'0') FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id
                   LEFT JOIN orders t3 ON t2.fk_orders=t3.id WHERE t3.fk_waiters='$askedWaiterId' AND t3.stage=4  AND 
                   t3.id='$currOrderId'";
        /*
         //--------DEBUG  -------------
         $myDebugData = "sql32   size:$WaiterSalesArrSize  i: $i  sql: ".$conn->real_escape_string($sql32);
         $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
         $conn->query($mydebugsql);
         */
        
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $WaiterSalesArr[$i][2] += $row32[1];
            $WaiterSalesArr[$i][2]  = floatval($WaiterSalesArr[$i][2] );
            $WaiterSalesArr[$i][2]  = number_format((float)$WaiterSalesArr[$i][2] , 2, '.', '');
            
        }
        $rs32->free();
        
    }
    
    
    
    
    $WaiterSalesArrSize = sizeof($WaiterSalesArr);
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $TotalsArr[2] += $WaiterSalesArr[$i][2];
    }
    $TotalsArr[2] = number_format($TotalsArr[2],2);
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΚΥΡΩΣΕΙΣ ΣΕΡΒΙΤΟΡΟΥ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΡΑΠ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΩΡΑ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $WaiterSalesArr[$i][0];
        $currRecord[1]= $WaiterSalesArr[$i][1];
        $currRecord[2]= $WaiterSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    //*********************   ΕΙΣΠΡΑΞΕΙΣ ΣΕΡΒΙΤΟΡΟΥ - ΔΙΚΟΙ ΤΟΥ ΛΟΓΑΡΙΑΣΜΟΙ  ****************************************
    $WaiterSalesArr = array();
    
    $sql20 = "SELECT CONCAT(t4.`name`, '  (', DATE_FORMAT(t2.dttm, '%H:%i'),')') AS acctm, t3.`name`,  FORMAT(IFNULL((t1.ammount),'0'),2) 
                FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id  LEFT JOIN paytypes t3 ON t1.fk_paytypes=t3.id  
                LEFT JOIN accounts t4 ON t2.fk_accounts=t4.id  
                  WHERE t2.fk_waiters='$askedWaiterId' AND  t2.dttm>'$Fromdttm' AND t2.dttm<='$ToDttm' 
              ";
    

    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($WaiterSalesArr, $row20);
    }
    $rs20->free();
    
    
    $WaiterSalesArrSize = sizeof($WaiterSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $TotalsArr[2] += $WaiterSalesArr[$i][2];
    }
    $TotalsArr[2] = number_format($TotalsArr[2],2);
    
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΙΣΠΡΑΞΕΙΣ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΡΑΠ-ΩΡΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΤΥΠΟΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $WaiterSalesArr[$i][0];
        $currRecord[1]= $WaiterSalesArr[$i][1];
        $currRecord[2]= $WaiterSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    //********************* ΑΝΑ ΤΥΠΟ ΣΥΝΟΛΑ ΕΙΣΠΡΑΞΕΩΝ   ****************************************
    $WaiterSalesArr = array();
    
    $sql30 = "SELECT  t3.`name` ,   FORMAT(IFNULL(SUM(t1.ammount),'0'),2)
                FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id  LEFT JOIN paytypes t3 ON t1.fk_paytypes=t3.id
                  WHERE t2.fk_waiters='$askedWaiterId' AND  t2.dttm>'$Fromdttm' AND t2.dttm<='$ToDttm' 
                  GROUP BY t3.id";
    
     
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($WaiterSalesArr, $row30);
    }
    $rs30->free();
    
    
    $WaiterSalesArrSize = sizeof($WaiterSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $TotalsArr[1] += $WaiterSalesArr[$i][1];
    }
    $TotalsArr[1] = number_format($TotalsArr[1],2);
    
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΑ ΤΥΠΟ ΕΙΣΠΡΑΞΗΣ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "1" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΥΠΟΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $WaiterSalesArr[$i][0];
        $currRecord[1]= $WaiterSalesArr[$i][1];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
        
 
    
    //*********************   POLISEIS ANA ΚΑΤΗΓΟΡΙΑ ********************
    
    /*
     *     $sql30 = "SELECT  LEFT(t5.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		FORMAT(IFNULL(SUM(t1.price),'0') + IFNULL(SUM(t2.price),'0'),2)  AS TotalV
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND t3.fk_waiters='$askedWaiterId' 
              GROUP BY t5.id";
     */
    $CatSalesArr = array();
    $sql30 = "SELECT  LEFT(t5.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		FORMAT(IFNULL(SUM(t1.price),'0'),2)  AS TotalV , t5.id
              FROM orderlines t1 LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND t3.fk_waiters='$askedWaiterId' 
              GROUP BY t5.id";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($CatSalesArr, $row30);
    }
    $rs30->free();
    
    
    
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currArrId = $CatSalesArr[$i][3];
        $sql32 = "SELECT  '0', IFNULL(SUM(t1.price),'0')
            FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id LEFT JOIN orders t22 ON t2.fk_orders=t22.id   LEFT JOIN items t3 ON t2.fk_items=t3.id
            LEFT JOIN itemcats t4 ON t3.fk_itemcats=t4.id
        WHERE t4.id = '$currArrId'  AND  t22.dttm>'$Fromdttm' AND t22.dttm<='$ToDttm' ";
        /*
         //--------DEBUG  -------------
         $myDebugData = 'sql32   '.$conn->real_escape_string($sql32);
         $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
         $conn->query($mydebugsql);
         */
        
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $CatSalesArr[$i][2] += $row32[1];
            $CatSalesArr[$i][2]  = floatval($CatSalesArr[$i][2] );
            $CatSalesArr[$i][2]  = number_format((float)$CatSalesArr[$i][2] , 2, '.', '');
            
        }
        $rs32->free();
        
    }
   
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]= 0;
    $TotalsArr[2]="ΣΥΝ";
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $TotalsArr[1] += $CatSalesArr[$i][1];
        $TotalsArr[2] += $CatSalesArr[$i][2];
    }
    
    $TotalsArr[1] = number_format($TotalsArr[1],2);
    $TotalsArr[2] = number_format($TotalsArr[2],2);
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ ΚΑΤΗΓΟΡΙΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΚΑΤΗΓΟΡΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $CatSalesArr[$i][0];
        $currRecord[1]= $CatSalesArr[$i][1];
        $currRecord[2]= $CatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    //********************* ΑΝΑ ΩΡΑ ΠΩΛΗΣΕΙΣ ΚΑΙ ΕΙΣΠΡΑΞΕΙΣ ****************************************
    
    $HourSalesArr = array();
    $DateHours = array("0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23");
    for ($i=0; $i< 24; $i++){
        $HourSalesArr[$i] = array();
        $HourSalesArr[$i][0] = $i;
        /*
         *         $sql50 = "SELECT FORMAT( IFNULL(SUM(t1.price),'0')  +IFNULL(SUM(t2.price),'0') ,2) as TotalV
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND HOUR(t3.dttm)='$i'  AND t3.fk_waiters='$askedWaiterId' ";
         */
        $sql50 = "SELECT FORMAT( IFNULL(SUM(t1.price),'0') ,2) as TotalV
              FROM orderlines t1 LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND HOUR(t3.dttm)='$i'  AND t3.fk_waiters='$askedWaiterId' ";
        $rs50 = $conn->query($sql50);
        while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
            $HourSalesArr[$i][1] =  $row50[0];
        }
        $rs50->free();
        
        
        
        
        $sql52 = "SELECT '0',SUM(t1.price) FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id
                  LEFT JOIN orders t3 ON t2.fk_orders=t3.id
                  WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t2.stage IN (1,2,3) AND HOUR(t3.dttm)='$i'";
        $rs52 = $conn->query($sql52);
        while ($row52 = $rs52->fetch_array(MYSQLI_NUM)) {
            $HourSalesArr[$i][1] += $row52[1];
            $HourSalesArr[$i][1]  = floatval($HourSalesArr[$i][1] );
            $HourSalesArr[$i][1]  = number_format((float)$HourSalesArr[$i][1] , 2, '.', '');
            
        }
        $rs52->free();
        
        
        /*
        //--------DEBUG  -------------
        $myDebugData = 'sql50   '.$conn->real_escape_string($sql50);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        */
        
        
        
        
        
        $sql32 = "SELECT FORMAT(IFNULL(SUM(t1.ammount),'0'),2) FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id
                  WHERE t2.dttm>'$Fromdttm' AND t2.dttm<='$ToDttm' AND HOUR(t2.dttm)='$i'  AND t2.fk_waiters='$askedWaiterId'";
        /*
        //--------DEBUG  -------------
        $myDebugData = 'sql32   '.$conn->real_escape_string($sql32);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        */
        
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $HourSalesArr[$i][2] =  $row32[0];
        }
        $rs32->free();
        
    }
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $HourSalesArrSize = sizeof($HourSalesArr);
    for ($i=0; $i< $HourSalesArrSize; $i++){
        $TotalsArr[1] += $HourSalesArr[$i][1];
        $TotalsArr[2] += $HourSalesArr[$i][2];
    }
    
    
    $TotalsArr[1] = number_format($TotalsArr[1],2);
    $TotalsArr[2] = number_format($TotalsArr[2],2);
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΑΛΥΣΗ ΑΝΑ ΩΡΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΩΡΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΠΩΛΗΣΕΙΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΕΙΣΠΡΑΞΕΙΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $HourSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $HourSalesArr[$i][0];
        $currRecord[1]= $HourSalesArr[$i][1];
        $currRecord[2]= $HourSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    
    //*********************   POLISEIS ANA TIMOKATALOGO ********************

    $PrListSalesArr = array();
    $sql30 = "SELECT  LEFT(t5.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		FORMAT(IFNULL(SUM(t1.price),'0'),2)  AS TotalV , t5.id
              FROM orderlines t1 LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN pricelists t5 ON t1.fk_pricelists=t5.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND t3.fk_waiters='$askedWaiterId'
              GROUP BY t5.id";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($PrListSalesArr, $row30);
    }
    $rs30->free();
    
    
    
    $PrListSalesArrSize = sizeof($PrListSalesArr);
    for ($i=0; $i< $PrListSalesArrSize; $i++){
        $currArrId = $PrListSalesArr[$i][3];
        $sql32 = "SELECT  '0', IFNULL(SUM(t1.price),'0')
            FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id LEFT JOIN orders t22 ON t2.fk_orders=t22.id   LEFT JOIN items t3 ON t2.fk_items=t3.id
            LEFT JOIN itemcats t4 ON t3.fk_itemcats=t4.id
        WHERE t4.id = '$currArrId'  AND  t22.dttm>'$Fromdttm' AND t22.dttm<='$ToDttm' ";
        /*
         //--------DEBUG  -------------
         $myDebugData = 'sql32   '.$conn->real_escape_string($sql32);
         $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
         $conn->query($mydebugsql);
         */
        
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $PrListSalesArr[$i][2] += $row32[1];
            $PrListSalesArr[$i][2]  = floatval($PrListSalesArr[$i][2] );
            $PrListSalesArr[$i][2]  = number_format((float)$PrListSalesArr[$i][2] , 2, '.', '');
            
        }
        $rs32->free();
        
    }
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]= 0;
    $TotalsArr[2]="ΣΥΝ";
    $PrListSalesArrSize = sizeof($PrListSalesArr);
    for ($i=0; $i< $PrListSalesArrSize; $i++){
        $TotalsArr[1] += $PrListSalesArr[$i][1];
        $TotalsArr[2] += $PrListSalesArr[$i][2];
    }
    
    
    $TotalsArr[1] = number_format($TotalsArr[1],2);
    $TotalsArr[2] = number_format($TotalsArr[2],2);
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ ΤΙΜΟΚΑΤΑΛΟΓΟ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΚΑΤΗΓΟΡΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $PrListSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $PrListSalesArr[$i][0];
        $currRecord[1]= $PrListSalesArr[$i][1];
        $currRecord[2]= $PrListSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    
    
    
    
    
    $conn->close();
    
    $_SESSION['data']   = array();
    $_SESSION['data']   = $resultArr;
    
    
    $RequestServed = 1;   
    echo json_encode($resultArr);
}


















if ($ok == 1 && $param == "404_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedDate= $conn->real_escape_string($inParamsArr[2]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedDate);
    $ToDttm = getDatePlus24Hours($Fromdttm);
    
    $resultArr = array();
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΟΙΚΤΑ ΤΡΑΠ.- ΕΚΔΟΘ.ΠΑΡΑΣΤ" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ;
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[2][2][0] =  "Ημ.Εκτύπωσης:" ; //Data Lines
    $RepBlockArr[2][2][1] =  convertMysqlToHumanDateTime($currDttm) ;
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    //********************* ANOIXTA TRAPEZIA  ****************************************
    $BlockSalesArr = array();
    
    $sql10 = "SELECT LEFT(t2.`name`,18)   AS accNameTime ,
                DATE_FORMAT(t2.dttm, '%H:%i') AS tm,   
                FORMAT((IFNULL(SUM(t3.price),'0')  +IFNULL(SUM(t4.price) ,'0')),2) AS price
                FROM   accounts t2 LEFT JOIN orders t1 ON t1.fk_accounts=t2.id   LEFT JOIN orderlines t3 ON t3.fk_orders=t1.id
                LEFT JOIN con_ol_remarks t4 ON t4.fk_orderlines=t3.id
                WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t3.stage IN (1,2)  
                GROUP BY t2.id;";
    
    
    /*
    $sql10 = "SELECT  CONCAT(t2.`name`,'  (', DATE_FORMAT(t2.dttm, '%H:%i')  ,')' )   AS accNameTime ,
                DATE_FORMAT(t1.dttm, '%H:%i') AS tm,   FORMAT((IFNULL(SUM(t3.price),'0')  +IFNULL(SUM(t4.price) ,'0')),2) AS price
                FROM   orders t1 LEFT JOIN accounts t2 ON t1.fk_accounts=t2.id   LEFT JOIN orderlines t3 ON t3.fk_orders=t1.id
                LEFT JOIN con_ol_remarks t4 ON t4.fk_orderlines=t3.id
                WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t3.stage IN (1,2,3)  AND t1.fk_waiters='$askedWaiterId'
                GROUP BY t1.id;";
    */
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($BlockSalesArr, $row10);
    }
    $rs10->free();
    
    
    
    $BlockSalesArrSize = sizeof($BlockSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1] ="";
    $TotalsArr[2] = 0;
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $TotalsArr[2] += $BlockSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΟΙΚΤΑ ΤΡΑΠΕΖΙΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΡΑΠ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΕΝΑΡΞΗ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $BlockSalesArr[$i][0];
        $currRecord[1]= $BlockSalesArr[$i][1];
        $currRecord[2]= $BlockSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
       
    
    //********************* ΕΚΔΟΘΕΝΤΑ ΠΑΡΑΣΤΑΤΙΚΑ  ****************************************
    $BlockSalesArr = array();
    
    $sql20="SELECT CONCAT(t1.`shortname`,' (',t1.seirastr,')') AS parko,  
        	CONCAT(IFNULL(MIN(t3.parnum),'_'),'-' ,IFNULL(MAX(t3.parnum), '_')) AS fromto, 
        	FORMAT((IFNULL(SUM(t4.price),'0')*t2.salesjournal),2)  AS ptotal
            FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id LEFT JOIN parastatika t3 ON t3.fk_parseires=t1.id LEFT JOIN parlines t4 ON t4.fk_parastatika=t3.id 
            WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' 
            GROUP BY t1.id";
    
    
    
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($BlockSalesArr, $row20);
    }
    $rs20->free();
    
    
    
    
    $BlockSalesArrSize = sizeof($BlockSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $TotalsArr[2] += $BlockSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΚΔΟΘΕΝΤΑ ΠΑΡΑΣΤΑΤΙΚΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΠΑΡΑΣΤ-ΣΕΙΡΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΑΠΟ-ΕΩΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $BlockSalesArr[$i][0];
        $currRecord[1]= $BlockSalesArr[$i][1];
        $currRecord[2]= $BlockSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}


















if ($ok == 1 && $param == "410_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedFromDate);
   // $ToDttmGiven = getBeginDttmOfDate($askedToDate);
   
    $ToDttmGiven =  getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttmGiven);
    
    $resultArr = array();
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΛΟΓΙΣΤΙΚΗ ΚΑΤΑΣΤΑΣΗ" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ;
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[2][2][0] =  "Ημ.Εκτύπωσης:" ; //Data Lines
    $RepBlockArr[2][2][1] =  convertMysqlToHumanDateTime($currDttm) ;
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    //********************* ΕΚΔΟΘΕΝΤΑ ΠΑΡΑΣΤΑΤΙΚΑ  ΠΕΡΙΟΔΟΥ ****************************************
    $BlockSalesArr = array();
    
    $sql20="SELECT CONCAT(t1.`shortname`,' (',t1.seirastr,')') AS parko,
        	CONCAT(IFNULL(MIN(t3.parnum),'_'),'-' ,IFNULL(MAX(t3.parnum), '_')) AS fromto,
        	ROUND((IFNULL(SUM(t4.price),'0')*t2.salesjournal),2)  AS ptotal
            FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id LEFT JOIN parastatika t3 ON t3.fk_parseires=t1.id LEFT JOIN parlines t4 ON t4.fk_parastatika=t3.id
            WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm'
            GROUP BY t1.id";
    
       
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($BlockSalesArr, $row20);
    }
    $rs20->free();
    
      
    $BlockSalesArrSize = sizeof($BlockSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $TotalsArr[2] += $BlockSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΚΔΟΘ.ΠΑΡΑΣΤΑΤΙΚΑ ΠΕΡΙΟΔΟΥ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΠΑΡΑΣΤ-ΣΕΙΡΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΑΠΟ-ΕΩΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $BlockSalesArr[$i][0];
        $currRecord[1]= $BlockSalesArr[$i][1];
        $currRecord[2]= $BlockSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    $DAY_BEGIN_TIME = "05:00:00";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'DAY_BEGIN_TIME'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DAY_BEGIN_TIME = $row100[1];     }
    $rs100->free();
    
    
    
    
    //********************* ΕΚΔΟΘΕΝΤΑ ΠΑΡΑΣΤΑΤΙΚΑ  ΑΝΑ ΗΜΕΡΑ ****************************************
    $BlockSalesArr = array();
    
    $sql20="SELECT   DATE(SUBTIME(t3.dttm,'$DAY_BEGIN_TIME')) AS GrDT  ,  CONCAT(t1.`shortname`,' (',t1.seirastr,')') AS parko,
            CONCAT(IFNULL(MIN(t3.parnum),'_'),'-' ,IFNULL(MAX(t3.parnum), '_')) AS fromto,
            ROUND((IFNULL(SUM(t4.price),'0')*t2.salesjournal),2)  AS ptotal  
            FROM  parseires t1   LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id   LEFT JOIN  parastatika t3 ON t3.fk_parseires=t1.id   LEFT JOIN  parlines t4 ON t4.fk_parastatika=t3.id 
            WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm'
            GROUP BY GrDT,t1.id";
    
    
    // GROUP BY DATE(t3.dttm),t1.id";
/*
    //--------DEBUG  -------------
    $myDebugData = 'sql20 Α  '.$conn->real_escape_string($sql20);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $RowArr =array();
        $RowArr[0] = $row20[0]." ".$row20[1];
        $RowArr[1] = $row20[2];
        $RowArr[2] = $row20[3];
        array_push($BlockSalesArr, $RowArr);
    }
    $rs20->free();
    
    
    
    
    
    $BlockSalesArrSize = sizeof($BlockSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $TotalsArr[2] += $BlockSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΚΔ.ΠΑΡΑΣΤΑΤΙΚΑ ANA ΗΜΕΡΟΜΗΝΙΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΗΜ-ΠΑΡ-ΣΕΙΡΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΑΠΟ-ΕΩΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $BlockSalesArr[$i][0];
        $currRecord[1]= $BlockSalesArr[$i][1];
        $currRecord[2]= $BlockSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    //*********************   EISPRAXEIS  PERIODOY  ********************
    $BlockSalesArr = array();
    $sql30 = "SELECT   t1.`name` , ROUND(IFNULL(SUM(t2.ammount),'0'),2) AS tot 
                FROM  paytypes t1 LEFT JOIN paymentlines t2 ON t2.fk_paytypes=t1.id LEFT JOIN payments t3 ON t2.fk_payments= t3.id 
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm'
              GROUP BY t1.id "; 

    
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($BlockSalesArr, $row30);
    }
    $rs30->free();
    
    /*
    //--------DEBUG  -------------
    $myDebugData = 'sql30   '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    
    $BlockSalesArrSize = sizeof($BlockSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $TotalsArr[1] += $BlockSalesArr[$i][1];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΙΣΠΡΑΞΕΙΣ ΠΕΡΙΟΔΟΥ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΥΠΟΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $BlockSalesArr[$i][0];
        $currRecord[1]= $BlockSalesArr[$i][1];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
  
    
    
    
    
    
    //*********************   EISPRAXEIS  ανα ημερα ********************
    $BlockSalesArr = array();
    
    /*
    $sql30 = "SELECT  DATE(t1.dttm) AS dt ,    t3.`name` ,  ROUND(IFNULL(SUM(t2.ammount),'0'),2) AS tot 
              FROM payments t1 LEFT JOIN paymentlines t2 ON t2.fk_payments=t1.id LEFT JOIN paytypes t3 ON t2.fk_paytypes=t3.id 
              WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm'
              GROUP BY DT, t3.id ";
    */
    $sql30 = "SELECT DATE(SUBTIME(t1.dttm,'$DAY_BEGIN_TIME')) AS dt ,    t3.`name` ,  ROUND(IFNULL(SUM(t2.ammount),'0'),2) AS tot
              FROM payments t1 LEFT JOIN paymentlines t2 ON t2.fk_payments=t1.id LEFT JOIN paytypes t3 ON t2.fk_paytypes=t3.id
              WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm'
              GROUP BY dt, t3.id ";
    
   
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($BlockSalesArr, $row30);
    }
    $rs30->free();
    
    /*
    //--------DEBUG  -------------
    $myDebugData = 'sql30   '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    
           
    $BlockSalesArrSize = sizeof($BlockSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $TotalsArr[2] += $BlockSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΙΣΠΡΑΞΕΙΣ ΑΝΑ ΗΜEΡΟΜΗΝΙΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΗΜΕΡΟΜΗΝΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΤΥΠΟΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $BlockSalesArr[$i][0];
        $currRecord[1]= $BlockSalesArr[$i][1];
        $currRecord[2]= $BlockSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΙΣΠΡΑΞΕΙΣ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΥΠΟΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    for ($i=0; $i< $paytypesArraySize; $i++){
        $currRecord=array();
        $currRecord[0]= $paytypesArray[$i][1];
        $currRecord[1]= $paytypesArray[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    
    
    
    
    
    
    
    //*********************   POLISEIS ANA GROUP********************
    
    $GroupSalesArr = array();
    
    /*
    $sql30 = "SELECT  LEFT(t6.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1>0   ,  ROUND(IFNULL(SUM(t1.qty),'0'),3)    ,  ROUND(IFNULL(SUM(t1.qty),'0'),0)    ) AS  totqty,
		ROUND( IFNULL(SUM(t1.price),'0') + IFNULL(SUM(t2.price),'0'),2)  AS TotalV
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id LEFT JOIN itemgroups t6 ON t5.fk_itemgroups=t6.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (2,3)
              GROUP BY t6.id";
   */
    
    $sql30 = "SELECT LEFT(t3.`name`,18) AS gName,
              IF( IFNULL(SUM(t2.qty),'0') MOD 1>0   ,  ROUND(IFNULL(SUM(t2.qty),'0'),3)    ,  ROUND(IFNULL(SUM(t2.qty),'0'),0)    ) AS  totqty,
                ROUND( IFNULL(SUM(t2.price),'0'),2)  AS TotalV
              FROM  parastatika t1 LEFT JOIN parlines t2 ON t2.fk_parastatika=t1.id LEFT JOIN itemgroups t3 ON t2.fk_itemgroups=t3.id  
                 LEFT JOIN parseires t4 ON t1.fk_parseires=t4.id LEFT JOIN partypes t5 ON t4.fk_partypes=t5.id 
              WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm'   AND t2.price>0   AND t5.salesjournal=1 
              GROUP BY t3.id ";
    
    
    /*
    //--------DEBUG  -------------
    $myDebugData = 'sql30   '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($GroupSalesArr, $row30);
    }
    $rs30->free();
    
    
   
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $GroupSalesArrSize = sizeof($GroupSalesArr);
    
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $TotalsArr[1] += $GroupSalesArr[$i][1];
        $TotalsArr[2] += $GroupSalesArr[$i][2];
    }
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ GROUP";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'GROUP';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $GroupSalesArr[$i][0];
        $currRecord[1]= $GroupSalesArr[$i][1];
        $currRecord[2]= $GroupSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    //********************* ΑΠΟΔΟΣΗ ΦΠΑ  ********************
    $VatSalesArr = array();
    $sql40 = "SELECT CONCAT(t1.`name`,' (',t1.vatclass,')') AS vatTitle,
              ROUND((IFNULL(SUM(t2.price),'0')-IFNULL(SUM(t2.vatammount),'0')),2) AS FTEO    ,
              ROUND( IFNULL(SUM(t2.vatammount),'0'),2) AS fpa
              FROM vat t1 LEFT JOIN parlines t2 ON t2.fk_vat=t1.id  LEFT JOIN parastatika t3 ON t2.fk_parastatika = t3.id
                 LEFT JOIN parseires t4 ON t3.fk_parseires=t4.id LEFT JOIN partypes t5 ON t4.fk_partypes=t5.id
                WHERE t1.isactive=1 AND t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t5.stage=2
                GROUP BY t1.id";
    
    $rs40 = $conn->query($sql40);
    while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
        array_push($VatSalesArr, $row40);
    }
    $rs40->free();
    
    
    //--------DEBUG  -------------
    $myDebugData = 'sql40   '.$conn->real_escape_string($sql40);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $VatSalesArrSize = sizeof($VatSalesArr);
    
    for ($i=0; $i< $VatSalesArrSize; $i++){
        $TotalsArr[1] += $VatSalesArr[$i][1];
        $TotalsArr[2] += $VatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΑΛΥΣΗ ΦΠΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΥΠΟΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΦΤΕΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΦΠΑ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    for ($i=0; $i< $VatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $VatSalesArr[$i][0];
        $currRecord[1]= $VatSalesArr[$i][1];
        $currRecord[2]= $VatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}















if ($ok == 1 && $param == "410_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedFromDate);
    // $ToDttmGiven = getBeginDttmOfDate($askedToDate);
    
    $ToDttmGiven =  getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttmGiven);
    
    $resultArr = array();
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΛΟΓΙΣΤΙΚΗ ΚΑΤΑΣΤΑΣΗ" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ;
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[2][2][0] =  "Ημ.Εκτύπωσης:" ; //Data Lines
    $RepBlockArr[2][2][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
    $debugArr = array();
    
    //********************* ΕΚΔΟΘΕΝΤΑ ΠΑΡΑΣΤΑΤΙΚΑ  ΠΕΡΙΟΔΟΥ ****************************************
    $BlockSalesArr = array();
    
    $sql20="SELECT CONCAT(t1.`shortname`,' (',t1.seirastr,')') AS parko,
        	CONCAT(IFNULL(MIN(t3.parnum),'_'),'-' ,IFNULL(MAX(t3.parnum), '_')) AS fromto,
        	ROUND((IFNULL(SUM(t4.price),'0')*t2.salesjournal),2)  AS ptotal
            FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id LEFT JOIN parastatika t3 ON t3.fk_parseires=t1.id LEFT JOIN parlines t4 ON t4.fk_parastatika=t3.id
            WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm'
            GROUP BY t1.id";
    
    
    //array_push($debugArr, $sql20);
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($BlockSalesArr, $row20);
    }
    $rs20->free();
    
    
    $BlockSalesArrSize = sizeof($BlockSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $TotalsArr[2] += $BlockSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΚΔΟΘ.ΠΑΡΑΣΤΑΤΙΚΑ ΠΕΡΙΟΔΟΥ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΠΑΡΑΣΤ-ΣΕΙΡΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΑΠΟ-ΕΩΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $BlockSalesArr[$i][0];
        $currRecord[1]= $BlockSalesArr[$i][1];
        $currRecord[2]= $BlockSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    $DAY_BEGIN_TIME = "05:00:00";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'DAY_BEGIN_TIME'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DAY_BEGIN_TIME = $row100[1];     }
    $rs100->free();
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    //********************* ΕΚΔΟΘΕΝΤΑ ΠΑΡΑΣΤΑΤΙΚΑ  ΑΝΑ ΗΜΕΡΑ ****************************************************************************************************************
    $BlockSalesArr = array();
    
    $sql20="SELECT   DATE(SUBTIME(t3.dttm,'$DAY_BEGIN_TIME')) AS GrDT  ,  CONCAT(t1.`shortname`,' (',t1.seirastr,')') AS parko,
            CONCAT(IFNULL(MIN(t3.parnum),'_'),'-' ,IFNULL(MAX(t3.parnum), '_')) AS fromto,
            ROUND((IFNULL(SUM(t4.price),'0')*t2.salesjournal),2)  AS ptotal
            FROM  parseires t1   LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id   LEFT JOIN  parastatika t3 ON t3.fk_parseires=t1.id   LEFT JOIN  parlines t4 ON t4.fk_parastatika=t3.id
            WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm'
            GROUP BY GrDT,t1.id";
    
    //array_push($debugArr, $sql20);
   
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $RowArr =array();
        $RowArr[0] = $row20[0]." ".$row20[1];
        $RowArr[1] = $row20[2];
        $RowArr[2] = $row20[3];
        $RowArr[3] = array();    // Analisi FPA
        $RowArr[3][0] = $row20[0];    //Date
        $RowArr[3][1] = array();   //PerFpa
        //$RowArr[3][1][0] = 'FPA13%'
        //$RowArr[3][1][0] = Forologhteo
        //$RowArr[3][1][0] = poso FPA
        array_push($BlockSalesArr, $RowArr);
    }
    $rs20->free();
    
    
    
    
    
    $BlockSalesArrSize = sizeof($BlockSalesArr);
    
    //$DAY_BEGIN_TIME
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $CurrDt = $BlockSalesArr[$i][3][0];
        
        $currDttmFROM = getBeginDttmOfDate($CurrDt);
        $currDttmTo = getDatePlus24Hours($currDttmFROM);
        
        // $currDtVatSalesArr = array();
        $sql25 = "SELECT CONCAT('....>ΦΠΑ ',' (',t1.vatclass,')',' ',val) AS vatTitle,
              ROUND((IFNULL(SUM(t2.price),'0')-IFNULL(SUM(t2.vatammount),'0')),2) AS FTEO    ,
              ROUND( IFNULL(SUM(t2.vatammount),'0'),2) AS fpa
              FROM vat t1 LEFT JOIN parlines t2 ON t2.fk_vat=t1.id  LEFT JOIN parastatika t3 ON t2.fk_parastatika = t3.id
                 LEFT JOIN parseires t4 ON t3.fk_parseires=t4.id LEFT JOIN partypes t5 ON t4.fk_partypes=t5.id
                WHERE t1.isactive=1 AND t3.dttm>'$currDttmFROM' AND t3.dttm<='$currDttmTo' AND t5.stage=2
                GROUP BY t1.id";
        
        $rs25 = $conn->query($sql25);
        while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
            array_push(($BlockSalesArr[$i][3][1]), $row25);
        }
        $rs25->free();
        
        
        
        
    }
    
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $TotalsArr[2] += $BlockSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΚΔ.ΠΑΡΑΣΤΑΤΙΚΑ ANA ΗΜΕΡΟΜΗΝΙΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΗΜ-ΠΑΡ-ΣΕΙΡΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΑΠΟ-ΕΩΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $BlockSalesArr[$i][0];
        $currRecord[1]= $BlockSalesArr[$i][1];
        $currRecord[2]= $BlockSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
        //**************************
        if($BlockSalesArr[$i][2]>0){
            
            $VatLinesArrSize = sizeof($BlockSalesArr[$i][3][1]);
            for ($v=0; $v< $VatLinesArrSize; $v++){
                $currRecord=array();
                $currRecord[0]= $BlockSalesArr[$i][3][1][$v][0];
                $currRecord[1]= $BlockSalesArr[$i][3][1][$v][1];
                $currRecord[2]= $BlockSalesArr[$i][3][1][$v][2];
                array_push( $RepBlockArr[2], $currRecord);
            }  
            
        }
        
        //**************************
    }
    
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    //********************* ΑΠΟΔΟΣΗ ΦΠΑ  ********************
    $VatSalesArr = array();
    $sql40 = "SELECT CONCAT(t1.`name`,' (',t1.vatclass,')') AS vatTitle,
              ROUND((IFNULL(SUM(t2.price),'0')-IFNULL(SUM(t2.vatammount),'0')),2) AS FTEO    ,
              ROUND( IFNULL(SUM(t2.vatammount),'0'),2) AS fpa
              FROM vat t1 LEFT JOIN parlines t2 ON t2.fk_vat=t1.id  LEFT JOIN parastatika t3 ON t2.fk_parastatika = t3.id
                 LEFT JOIN parseires t4 ON t3.fk_parseires=t4.id LEFT JOIN partypes t5 ON t4.fk_partypes=t5.id
                WHERE t1.isactive=1 AND t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t5.stage=2
                GROUP BY t1.id";
    
    $rs40 = $conn->query($sql40);
    while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
        array_push($VatSalesArr, $row40);
    }
    $rs40->free();
    
    array_push($debugArr, $sql40);
   
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $VatSalesArrSize = sizeof($VatSalesArr);
    
    for ($i=0; $i< $VatSalesArrSize; $i++){
        $TotalsArr[1] += $VatSalesArr[$i][1];
        $TotalsArr[2] += $VatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΑΛΥΣΗ ΦΠΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΥΠΟΣ___________';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΦΤΕΟ_____';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΦΠΑ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    for ($i=0; $i< $VatSalesArrSize; $i++){
        $currRecord=array();
        
        $currRecord[0]= $VatSalesArr[$i][0];
        $currRecord[1]= $VatSalesArr[$i][1];
        $currRecord[2]= $VatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    
    
    
    
    
    
    
    
    
    
    //ΛΙΣΤΑ ΤΙΜΟΛΟΓΙΩΝ -------------------------------------------------------------
    
    
    $TimologiaArr = array();
    
    $sql20 = "SELECT t1.id, DATE(t1.dttm) AS GrDT, CONCAT(t1.cust_afm,' ',LEFT(t1.cust_name,45)) AS customer, CONCAT(t2.shortname,'-',t1.parnum) ,
                  ROUND(IFNULL((SELECT SUM(price) FROM parlines WHERE fk_parastatika=t1.id),'0'),2) AS ptotal
              FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id 
              WHERE  t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm'   AND t3.isinvoice=1 AND t3.salesjournal=1 
              ORDER BY t1.dttm,t1.parnum";
  
    
    
    /*
    $sql20="SELECT   DATE(SUBTIME(t3.dttm,'$DAY_BEGIN_TIME')) AS GrDT  ,  CONCAT(t1.`shortname`,' (',t1.seirastr,')') AS parko,
            CONCAT(IFNULL(MIN(t3.parnum),'_'),'-' ,IFNULL(MAX(t3.parnum), '_')) AS fromto,
            ROUND((IFNULL(SUM(t4.price),'0')*t2.salesjournal),2)  AS ptotal
            FROM  parseires t1   LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id   LEFT JOIN  parastatika t3 ON t3.fk_parseires=t1.id   LEFT JOIN  parlines t4 ON t4.fk_parastatika=t3.id
            WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm'
            GROUP BY GrDT,t1.id";
    */
    //array_push($debugArr, $sql20);
    
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        
        $RowArr =array();
        $RowArr[0] = convertMysqlToHumanDDMMYY($row20[1])." ". $row20[3];
        $RowArr[1] = "######";
        $RowArr[2] = "######";
        $RowArr[3] = array();
        $RowArr[3][0] = "0";
        array_push($TimologiaArr, $RowArr);
        
        
    
        $RowArr =array();
        $RowArr[0] =  $row20[2];
        $RowArr[1] = "";
        $RowArr[2] = $row20[4];
        $RowArr[3] = array(); 
        $RowArr[3][0] = $row20[0]; 
        $RowArr[3][1] = array();   //PerFpa
        array_push($TimologiaArr, $RowArr);
        
        
        
        /*
        $RowArr[0] = convertMysqlToHumanDDMMYY($row20[1])." ".$row20[3];
        $RowArr[1] = $row20[2];
        $RowArr[2] = $row20[4];
        $RowArr[3] = array();    // Analisi FPA
        $RowArr[3][0] = $row20[0];    //TimId
        $RowArr[3][1] = array();   //PerFpa
        //$RowArr[3][1][0] = 'FPA13%'
        //$RowArr[3][1][0] = Forologhteo
        //$RowArr[3][1][0] = poso FPA
        array_push($TimologiaArr, $RowArr);
        */
    }
    $rs20->free();
    
    $TimologiaArrSize = sizeof($TimologiaArr);
    
    //$DAY_BEGIN_TIME
    
    for ($i=0; $i< $TimologiaArrSize; $i++){
        $currTimId =  $TimologiaArr[$i][3][0];
        
        $currDttmFROM = getBeginDttmOfDate($CurrDt);
        $currDttmTo = getDatePlus24Hours($currDttmFROM);
        
        // $currDtVatSalesArr = array();
        
        $sql25 = "SELECT CONCAT('....>ΦΠΑ ',' (',t1.vatclass,')',' ',val) AS vatTitle,
              ROUND((IFNULL(SUM(t2.price),'0')-IFNULL(SUM(t2.vatammount),'0')),2) AS FTEO    ,
              ROUND( IFNULL(SUM(t2.vatammount),'0'),2) AS fpa
              FROM vat t1 LEFT JOIN parlines t2 ON t2.fk_vat=t1.id  LEFT JOIN parastatika t3 ON t2.fk_parastatika = t3.id
                 LEFT JOIN parseires t4 ON t3.fk_parseires=t4.id LEFT JOIN partypes t5 ON t4.fk_partypes=t5.id
                WHERE t1.isactive=1 AND t3.id='$currTimId' AND t5.stage=2 
                GROUP BY t1.id";
     
        
        
        $rs25 = $conn->query($sql25);
        while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
            array_push(($TimologiaArr[$i][3][1]), $row25);
        }
        $rs25->free();
        
        
        
        
    }

    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $TimologiaArrSize; $i++){
        $TotalsArr[2] += $TimologiaArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΤΙΜΟΛΟΓΙΑ ΠΕΡΙΟΔΟΥ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΗΜ-ΠΑΡ-ΠΕΛΑΤΗΣ____';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΦΤΕΟ______';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΣΥΝ-ΦΠΑ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $TimologiaArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $TimologiaArr[$i][0];
        $currRecord[1]= $TimologiaArr[$i][1];
        $currRecord[2]= $TimologiaArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
        //**************************
        if($TimologiaArr[$i][2]>0){
            
            $VatLinesArrSize = sizeof($TimologiaArr[$i][3][1]);
            for ($v=0; $v< $VatLinesArrSize; $v++){
                $currRecord=array();
                $currRecord[0]= $TimologiaArr[$i][3][1][$v][0];
                $currRecord[1]= $TimologiaArr[$i][3][1][$v][1];
                $currRecord[2]= $TimologiaArr[$i][3][1][$v][2];
                array_push( $RepBlockArr[2], $currRecord);
            }
            
        }
        
        //**************************
    }
    
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    
    //ΛΙΣΤΑ ΤΙΜΟΛΟΓΙΩΝ END -------------------------------------------------------------
    
    
    
    
    $conn->close();
   // $RequestServed = 1;   echo json_encode($debugArr);
     $RequestServed = 1;   echo json_encode($resultArr);
    
    
}


















/*
 
if ($ok == 1 && $param == "410_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedFromDate);
    // $ToDttmGiven = getBeginDttmOfDate($askedToDate);
    
    $ToDttmGiven =  getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttmGiven);
    
    $resultArr = array();
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΛΟΓΙΣΤΙΚΗ ΚΑΤΑΣΤΑΣΗ" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ;
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[2][2][0] =  "Ημ.Εκτύπωσης:" ; //Data Lines
    $RepBlockArr[2][2][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
    $debugArr = array();
    
    //********************* ΕΚΔΟΘΕΝΤΑ ΠΑΡΑΣΤΑΤΙΚΑ  ΠΕΡΙΟΔΟΥ ****************************************
    $BlockSalesArr = array();
    
    $sql20="SELECT CONCAT(t1.`shortname`,' (',t1.seirastr,')') AS parko,
        	CONCAT(IFNULL(MIN(t3.parnum),'_'),'-' ,IFNULL(MAX(t3.parnum), '_')) AS fromto,
        	ROUND((IFNULL(SUM(t4.price),'0')*t2.salesjournal),2)  AS ptotal
            FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id LEFT JOIN parastatika t3 ON t3.fk_parseires=t1.id LEFT JOIN parlines t4 ON t4.fk_parastatika=t3.id
            WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm'
            GROUP BY t1.id";
    
    
    array_push($debugArr, $sql20);
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($BlockSalesArr, $row20);
    }
    $rs20->free();
    
    
    $BlockSalesArrSize = sizeof($BlockSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $TotalsArr[2] += $BlockSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΚΔΟΘ.ΠΑΡΑΣΤΑΤΙΚΑ ΠΕΡΙΟΔΟΥ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΠΑΡΑΣΤ-ΣΕΙΡΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΑΠΟ-ΕΩΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $BlockSalesArr[$i][0];
        $currRecord[1]= $BlockSalesArr[$i][1];
        $currRecord[2]= $BlockSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    $DAY_BEGIN_TIME = "05:00:00";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'DAY_BEGIN_TIME'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DAY_BEGIN_TIME = $row100[1];     }
    $rs100->free();
    
    
    
    
    //********************* ΕΚΔΟΘΕΝΤΑ ΠΑΡΑΣΤΑΤΙΚΑ  ΑΝΑ ΗΜΕΡΑ ****************************************
    $BlockSalesArr = array();
    
    $sql20="SELECT   DATE(SUBTIME(t3.dttm,'$DAY_BEGIN_TIME')) AS GrDT  ,  CONCAT(t1.`shortname`,' (',t1.seirastr,')') AS parko,
            CONCAT(IFNULL(MIN(t3.parnum),'_'),'-' ,IFNULL(MAX(t3.parnum), '_')) AS fromto,
            ROUND((IFNULL(SUM(t4.price),'0')*t2.salesjournal),2)  AS ptotal
            FROM  parseires t1   LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id   LEFT JOIN  parastatika t3 ON t3.fk_parseires=t1.id   LEFT JOIN  parlines t4 ON t4.fk_parastatika=t3.id
            WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm'
            GROUP BY GrDT,t1.id";
    
    array_push($debugArr, $sql20);
   
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $RowArr =array();
        $RowArr[0] = $row20[0]." ".$row20[1];
        $RowArr[1] = $row20[2];
        $RowArr[2] = $row20[3];
        array_push($BlockSalesArr, $RowArr);
    }
    $rs20->free();
    
    
    
    
    
    $BlockSalesArrSize = sizeof($BlockSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $TotalsArr[2] += $BlockSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΚΔ.ΠΑΡΑΣΤΑΤΙΚΑ ANA ΗΜΕΡΟΜΗΝΙΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΗΜ-ΠΑΡ-ΣΕΙΡΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΑΠΟ-ΕΩΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $BlockSalesArr[$i][0];
        $currRecord[1]= $BlockSalesArr[$i][1];
        $currRecord[2]= $BlockSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    //********************* ΑΠΟΔΟΣΗ ΦΠΑ  ********************
    $VatSalesArr = array();
    $sql40 = "SELECT CONCAT(t1.`name`,' (',t1.vatclass,')') AS vatTitle,
              ROUND((IFNULL(SUM(t2.price),'0')-IFNULL(SUM(t2.vatammount),'0')),2) AS FTEO    ,
              ROUND( IFNULL(SUM(t2.vatammount),'0'),2) AS fpa
              FROM vat t1 LEFT JOIN parlines t2 ON t2.fk_vat=t1.id  LEFT JOIN parastatika t3 ON t2.fk_parastatika = t3.id
                 LEFT JOIN parseires t4 ON t3.fk_parseires=t4.id LEFT JOIN partypes t5 ON t4.fk_partypes=t5.id
                WHERE t1.isactive=1 AND t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t5.stage=2
                GROUP BY t1.id";
    
    $rs40 = $conn->query($sql40);
    while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
        array_push($VatSalesArr, $row40);
    }
    $rs40->free();
    
    array_push($debugArr, $sql40);
   
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $VatSalesArrSize = sizeof($VatSalesArr);
    
    for ($i=0; $i< $VatSalesArrSize; $i++){
        $TotalsArr[1] += $VatSalesArr[$i][1];
        $TotalsArr[2] += $VatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΑΛΥΣΗ ΦΠΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΥΠΟΣ___________';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΦΤΕΟ_____';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΦΠΑ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    for ($i=0; $i< $VatSalesArrSize; $i++){
        $currRecord=array();
        
        $currRecord[0]= $VatSalesArr[$i][0];
        $currRecord[1]= $VatSalesArr[$i][1];
        $currRecord[2]= $VatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    $conn->close();
   // $RequestServed = 1;   echo json_encode($debugArr);
     $RequestServed = 1;   echo json_encode($resultArr);
    
    
}

 */





if ($ok == 1 && $param == "420_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    //$postFilter = $inParamsArr[1];
    //if($postFilter==""){$postFilter="%";}
    $parTypeFLT = $conn->real_escape_string($inParamsArr[1]);
    $stageFLT = $conn->real_escape_string($inParamsArr[2]);
    $askedDate= $conn->real_escape_string($inParamsArr[3]);
    $askedToDate= $conn->real_escape_string($inParamsArr[6]);
    
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedDate);
   // $ToDttm = getDatePlus24Hours($Fromdttm);
    $ToDttm1 = getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttm1);
    
    $postFLT = $conn->real_escape_string($inParamsArr[4]);
    $tableFLT = $conn->real_escape_string($inParamsArr[5]);
    
    
    
    if($stageFLT==""){$stageFLT="2";}
    if($parTypeFLT==""){$parTypeFLT="2";}
    
    if($postFLT==""){$postFLT="%";}
    if($tableFLT==""){$tableFLT="%";}
    
    $TodayBeginDttm = getTodayBeginDttm();
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    
    $currTableName = "NO_TABLE";
    if($tableFLT!="%"){
        $sql100 = "SELECT id,`name` FROM `tables` WHERE id=$tableFLT";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
            $currTableName = $row100[1];
        }
        $rs100->free();
    
        
    }
    
    /*
    $sql10 = "SELECT t1.id,t1.dttm,t1.shortname,t1.relevant,t1.cust_name,t1.tblname, t1.waitername, '0',' ',' '
                FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id
                WHERE t1.dttm>'$Fromdttm' AND  t1.dttm<='$ToDttm'  AND t3.stage LIKE '$stageFLT'  AND t3.`id` LIKE '$parTypeFLT'  ORDER BY t1.dttm DESC";
    */
    
    $sql10 = "SELECT t1.id,t1.dttm,t1.shortname,t1.relevant,t1.cust_name,t1.tblname, t1.waitername, '0',' ',' '
                FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id
                WHERE t1.dttm>'$Fromdttm' AND  t1.dttm<='$ToDttm'  ";
    
    if($stageFLT!="%"){  $sql10.=" AND t3.stage ='$stageFLT'  "; } 
    if($parTypeFLT!="%"){  $sql10.=" AND t3.`id`='$parTypeFLT'  "; } 

    if($postFLT!="%"){  $sql10.=" AND t1.postid='$postFLT'  "; } 
    if($tableFLT!="%"){  $sql10.=" AND t1.tblname='$currTableName'  "; } 


    $sql10.=" ORDER BY t1.dttm DESC,t1.id DESC";
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $row10[10]=array();
        array_push(($resultArr), $row10);
    }
    $rs10->free();
    
    
    $currTotal=0;
    
    
    $resultArrSize = sizeof($resultArr);
    for ($t=0; $t< $resultArrSize; $t++){
        $curParId = $resultArr[$t][0];
        $currTotal=0;
        //$ParLinesArr= array();
        $sql20 = "SELECT id,itemname,qty,price,isextra,fk_orderlines FROM parlines WHERE fk_parastatika='$curParId'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            array_push(($resultArr[$t][10]), $row20);
            $currTotal += $row20[3];
        }
        $rs20->free();
        
        $resultArr[$t][7] = $currTotal;
        
        
    } // end for t
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    
    
    //$resultArr[0] = $sql10;
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}












if ($ok == 1 && $param == "420_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
 
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM partypes WHERE isactive=1 ORDER BY id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}







if ($ok == 1 && $param == "420_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM posts WHERE isactive=1 ORDER BY reppr,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}






if ($ok == 1 && $param == "420_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $postFilter = $inParamsArr[1];
    if($postFilter==""){$postFilter="%";}
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM `tables` WHERE isactive=1 AND id>1 ";
    if($postFilter!="%"){  $sql10 .= "  AND fk_posts=$postFilter  ";  }
    $sql10 .= "  ORDER BY `name`+1,`name`";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}












/*
 * 	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] =   "%";   //Acc Filter   NOT USED HERE
	myPostArr[2] =   "%";   //Stage Filter
	myPostArr[3] =    convertHumanToMySqlDate( $('#REPORDERS_DateAsked').val() );
	myPostArr[4] =   $('#REPORDERS_posts').val();
	myPostArr[5] =   $('#REPORDERS_tbl').val();
	myPostArr[6] =   $('#REPORDERS_Waiter').val();
 */




if ($ok == 1 && $param == "422_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $postFilter = $inParamsArr[1];
    if($postFilter==""){$postFilter="%";}
    $stageFLT = $conn->real_escape_string($inParamsArr[2]);
    $askedDate= $conn->real_escape_string($inParamsArr[3]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedDate);
    $ToDttm = getDatePlus24Hours($Fromdttm);
    
    $postsFLT = $conn->real_escape_string($inParamsArr[4]);
    $tblFLT = $conn->real_escape_string($inParamsArr[5]);
    $waiterFLT = $conn->real_escape_string($inParamsArr[6]);
    
    if($stageFLT==""){$stageFLT="2";}
    if($postsFLT==""){$postsFLT="%";}
    if($tblFLT==""){$tblFLT="%";}
    if($waiterFLT==""){$waiterFLT="%";}
    
    
    
    $TodayBeginDttm = getTodayBeginDttm();
    
    $resultArr =  array();
    
       
    $sql10="SELECT t1.id,t1.dttm,'ΠΑΡΑΓΓΕΛΙΑ','_','ΠΕΛ',t2.`name`,t3.`name`,'0',' ',' '    
            FROM orders t1 LEFT JOIN accounts t2 on t1.fk_accounts=t2.id LEFT JOIN waiters t3 ON t1.fk_waiters=t3.id  
                LEFT JOIN `tables` t4 ON t2.fk_tables=t4.id LEFT JOIN posts t5 ON t4.fk_posts =t5.id  
            WHERE   t1.dttm>'$Fromdttm' AND  t1.dttm<='$ToDttm'  ";
    
    if($postsFLT!="%"){$sql10 .= " AND t5.id='$postsFLT'   ";}
    if($tblFLT!="%"){$sql10 .= " AND t4.id='$tblFLT'   ";}
    if($waiterFLT!="%"){$sql10 .= " AND t3.id='$waiterFLT'   ";}
    
    
    $sql10 .= "   ORDER BY t1.dttm DESC ";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $row10[10]=array();
        array_push(($resultArr), $row10);
    }
    $rs10->free();
    
    
    $currTotal=0;
    
    
    $resultArrSize = sizeof($resultArr);
    for ($t=0; $t< $resultArrSize; $t++){
        $curOrdId = $resultArr[$t][0];
        $currTotal=0;
       
        $OrdLinesArr= array();
        $sql20  = "SELECT t1.id,t2.`name`,t1.qty,t1.price,'0',t1.id  FROM orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id WHERE t1.fk_orders='$curOrdId'";  
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            //array_push(($resultArr[$t][10]), $row20);
            array_push($OrdLinesArr, $row20);
            $currTotal += $row20[3];
           
        }
        $rs20->free();
        
        
        
        $currOLid = "-1";
        $OrdLinesArrSize = sizeof($OrdLinesArr);
        for ($ol=0; $ol< $OrdLinesArrSize; $ol++){
            $currOLid = $OrdLinesArr[$ol][0];
            $currRemDescr = " (";
            $sql22 = "SELECT id,qty,price, `name` FROM con_ol_remarks WHERE fk_orderlines='$currOLid'";
            $rs22 = $conn->query($sql22);
            while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
                $currRemDescr.= $row22[3].",";
                $currTotal += $row22[2];
                $OrdLinesArr[$ol][3] +=  $row22[2];   
            }
            $currRemDescr.=")";
            
            if(strlen($currRemDescr)>4){$OrdLinesArr[$ol][1].=$currRemDescr;}
            
        }
        
        
        $resultArr[$t][10] = $OrdLinesArr;
       
        $resultArr[$t][7] = $currTotal;
        
        
    } // end for t
    
    
    
    //$resultArr[0] = $sql10;
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    
    
    $conn->close();
    
    //$resultArr = array();
    //$resultArr[0] = $sql10;
    //$resultArr[1] = $sql20;
   //$resultArr[2] = $sql22;
    
    
    $RequestServed = 1;  
    echo json_encode($resultArr);
}


























if ($ok == 1 && $param == "430_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    
           
    // $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    
    //$ReportDttm = convertMysqlToHumanDate($askedFromDate);
       
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedFromDate);
    $ToDttmGiven = getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($askedFromDate);
    
    
    $ReportDttm = $Fromdttm;
    
    
    
    $SHOPCODE = "000";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'STORE_ERP_CODE'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $SHOPCODE = $row100[1];     }
    $rs100->free();
    
    
    
    
    $STATITEMS_STAGE3ONLY = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='STATITEMS_STAGE3ONLY';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $STATITEMS_STAGE3ONLY = $row100[1];     }
    $rs100->free();
    
    $StagesSTRInc = "0,1,2,3";
    if($STATITEMS_STAGE3ONLY=="1"){
        $StagesSTRInc="0,3";
    }
    
    
    
    
    $sql110 = "DELETE FROM tempdata;";
    $conn->query($sql110);
    
    $resultArr = array();
    
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "* EXPORT DATA  *" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ;
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[2][2][0] =  "Ημ.Εκτύπωσης:" ; //Data Lines
    $RepBlockArr[2][2][1] =  convertMysqlToHumanDateTime($currDttm) ;
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
        
    
    //*********************   POLISEIS ANA ΕΙΔΟΣ ********************
    
    
    
    $STATS_REMARKSVALINITEMS = "1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='STATS_REMARKSVALINITEMS';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $STATS_REMARKSVALINITEMS = $row100[1];     }
    $rs100->free();
    
    
    
    $ItemSalesArr = array();
    
    
    $sql30 = "SELECT  LEFT(t4.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   ,     FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		IFNULL(SUM(t1.price),'0') AS TotalV  ,t4.erpcode 
              FROM orderlines t1 LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN ($StagesSTRInc)
              GROUP BY t4.id ORDER BY (IFNULL(SUM(t1.price),'0')+0) DESC";
    
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($ItemSalesArr, $row30);
    }
    $rs30->free();
    
    
    
    if($STATS_REMARKSVALINITEMS=="1"){
        $ItemSalesArrSize = sizeof($ItemSalesArr);
        for ($i=0; $i< $ItemSalesArrSize; $i++){
            $currItemid = $ItemSalesArr[$i][3];
            $sql32 = "SELECT  IFNULL(COUNT(t1.id) ,'0'),   IFNULL(SUM(t1.price),'0')
                    FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id LEFT JOIN orders t3 ON t2.fk_orders=t3.id
                    WHERE t2.fk_items=$currItemid AND  t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t2.stage IN ($StagesSTRInc) ";
            $rs32 = $conn->query($sql32);
            while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
                $ItemSalesArr[$i][2] += $row32[1];
            }
            $rs32->free();
        }
    }
    
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $ItemSalesArrSize = sizeof($ItemSalesArr);
    for ($i=0; $i< $ItemSalesArrSize; $i++){
        $TotalsArr[1] += $ItemSalesArr[$i][1];
        $TotalsArr[2] += $ItemSalesArr[$i][2];
        
        //********************************
        $currErpCode = $ItemSalesArr[$i][3];
        $currName = $ItemSalesArr[$i][0];
        $currQty=  $ItemSalesArr[$i][1];
        $currVal= $ItemSalesArr[$i][2];
        $sql200 = "INSERT INTO tempdata (erpcode,dttm,`name`,qty,ammount,shopcode) VALUES ('$currErpCode','$ReportDttm','$currName','$currQty','$currVal','$SHOPCODE')";
        $conn->query($sql200);
        //***********************************
        
        
    }
    
    
    
    
    
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ ΕΙΔΟΣ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΚΑΤΗΓΟΡΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $ItemSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $ItemSalesArr[$i][0];
        $currRecord[1]= $ItemSalesArr[$i][1];
        $currRecord[2]= $ItemSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] =$TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    //*********************   POLISEIS ANA REMARK  ********************
    
    $RemarksArr = array();
    $RemtSalesArr = array();
    
    $sql30 = "SELECT DISTINCT(t1.fk_remarks), t2.erpcode , LEFT(t2.`name`,18)   
              FROM con_ol_remarks t1 LEFT JOIN remarks t2 ON t1.fk_remarks=t2.id  
               LEFT JOIN orderlines t3 ON t1.fk_orderlines=t3.id LEFT JOIN orders t4 ON t3.fk_orders=t4.id  
	    WHERE t4.dttm>'$Fromdttm' AND t4.dttm<='$ToDttm' AND t3.stage IN ($StagesSTRInc)";
    

    if($DebugON=="1" && $debugParam==$param){error_log("JR $param  sql30: $sql30 ",0);}
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        $currRec = array();
        $currRec[0] = $row30[2];
        $currRec[1] = '0';
        $currRec[2] = '0';
        $currRec[3] =  $row30[0];
		$currRec[4] =  $row30[1];
		 $currRec[5] = '.';
		 array_push($RemarksArr, $currRec);
    }
    $rs30->free();

    $RemarksArrSize = sizeof($RemarksArr);
 
    for ($r=0; $r< $RemarksArrSize; $r++){
        $currRemId = $RemarksArr[$r][3];
        $currRemErpCode = $RemarksArr[$r][4];
        
        $sql30 = "SELECT count(t1.id) , 
                    IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
                    FORMAT(IFNULL(SUM(t1.price),'0'),2) AS TotalV
                  FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id LEFT JOIN orders t3 ON t2.fk_orders=t3.id
                  WHERE t1.fk_remarks='$currRemId'  AND t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t2.stage IN ($StagesSTRInc) "; 
        
       
        
        if($STATS_REMARKSVALINITEMS=="1"){
            
            $sql30 = "SELECT count(t1.id) ,
                    IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
                      '0' AS TotalV  
                  FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id LEFT JOIN orders t3 ON t2.fk_orders=t3.id
                  WHERE t1.fk_remarks='$currRemId'   AND t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t2.stage IN ($StagesSTRInc)   "; 

        }
        
        
       // if($DebugON=="1" && $debugParam==$param){error_log("JR $param  STATS_REMARKSVALINITEMS: $STATS_REMARKSVALINITEMS ",0);}
       // if($DebugON=="1" && $debugParam==$param){        error_log("JRESPONDER $param   sql30: $sql30   ",0);    }
        
 
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $RemarksArr[$r][1] = $row30[1];
            $RemarksArr[$r][2] = $row30[2];
            //$RemarksArr[$r][3] = $row30[2];
            array_push($RemtSalesArr, $RemarksArr[$r]);
        }
        $rs30->free();
        
    }//end for r


    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $RemtSalesArrSize = sizeof($RemtSalesArr);
    for ($i=0; $i< $RemtSalesArrSize; $i++){
        $TotalsArr[1] += $RemtSalesArr[$i][1];
        $TotalsArr[2] += $RemtSalesArr[$i][2];
        
        
        
        //********************************************************
        $currErpCode = $RemtSalesArr[$i][4];
        $currName = $RemtSalesArr[$i][0];
        $currQty=  $RemtSalesArr[$i][1];
        $currVal= $RemtSalesArr[$i][2];
        
        $sql200 = "INSERT INTO tempdata (erpcode,dttm,`name`,qty,ammount,shopcode) VALUES ('$currErpCode','$ReportDttm','$currName','$currQty','$currVal','$SHOPCODE')";
        $conn->query($sql200);

        //********************************************************
        
        
        
        
        
        
        
        
        
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ REMARK-EXTRA";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'REMARK';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $RemtSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $RemtSalesArr[$i][0];
        $currRecord[1]= $RemtSalesArr[$i][1];
        $currRecord[2]= $RemtSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] =$TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
 
    
    $conn->close();
    $RequestServed = 1;  
    echo json_encode($resultArr);
}


















if ($ok == 1 && $param == "440_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
   // $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    $groupFLT= $conn->real_escape_string($inParamsArr[4]);
    $catFLT= $conn->real_escape_string($inParamsArr[5]);
    if($groupFLT==""){$groupFLT="%";}
    if($catFLT==""){$catFLT="%";}
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedFromDate);
    $ToDttmGiven = getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttmGiven);
    
    
 
    
    
    $STATITEMS_STAGE3ONLY = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='STATITEMS_STAGE3ONLY';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $STATITEMS_STAGE3ONLY = $row100[1];     }
    $rs100->free();
    
    $StagesSTRInc = "0,1,2,3";
    if($STATITEMS_STAGE3ONLY=="1"){
        $StagesSTRInc="0,3";
    }
    
    
    
    if($DebugON=="1" && $debugParam==$param){
        $conn->query("DELETE FROM temp");
    }
    
    
    
    
    
    $resultArr = array();
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "* ΣΤΑΤΙΣΤΙΚΑ ΕΙΔΩΝ  *" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ;
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[2][2][0] =  "Ημ.Εκτύπωσης:" ; //Data Lines
    $RepBlockArr[2][2][1] =  convertMysqlToHumanDateTime($currDttm) ;
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    //*********************   POLISEIS ANA GROUP********************
    
    
    
    $GroupSalesArr = array();
 
    
    
    $sql30 = "SELECT  IFNULL(LEFT(t6.`name`,18),'NONE'),
        IFNULL(SUM(t1.qty),'0') AS  totqty,
		ROUND((IFNULL(SUM(t1.price),'0')),2)  AS TotalV  , IFNULL(t6.id,'0')
              FROM orderlines t1  LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id LEFT JOIN itemgroups t6 ON t5.fk_itemgroups=t6.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN ($StagesSTRInc) ";
    
    if($groupFLT!="%"){ $sql30 .= " AND t6.id='$groupFLT' ";}
    if($catFLT!="%"){ $sql30 .= " AND t5.id='$catFLT' ";}
    $sql30.=" GROUP BY t6.id  ORDER BY (IFNULL(SUM(t1.price),'0')+0)  DESC ";
    
    if($DebugON=="1" && $debugParam==$param){
            $debugTXT = "RSF $param sql30: $sql30  ";
            $debugTXT = $conn->real_escape_string($debugTXT);
            $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
            $conn->query($debugSQL);
    }
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        $row30[2] = round($row30[2],2);
        array_push($GroupSalesArr, $row30);
    }
    $rs30->free();
    
   
    $GroupSalesArrSize = sizeof($GroupSalesArr);
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $currGroupId = $GroupSalesArr[$i][3];
      
        
        
     /*   
        $sql30 = "SELECT  LEFT(t6.`name`,18),
        IFNULL(SUM(t1.qty),'0') AS  totqty,
		IFNULL(SUM(t1.price),'0')  AS TotalV  , IFNULL(t6.id,'0')
              FROM orderlines t1  LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id LEFT JOIN itemgroups t6 ON t5.fk_itemgroups=t6.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN ($StagesSTRInc) AND t6.id='$currGroupId' ";
        if($catFLT!="%"){ $sql30 .= " AND t5.id='$catFLT' ";}

        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $GroupSalesArr[$i][1] += $row32[1];
            $GroupSalesArr[$i][2] += $row32[2];
        }
        $rs30->free();
        */
        
        
        
        
        
        
        $sql32 = "SELECT  IFNULL(COUNT(t1.id) ,'0'),   ROUND((IFNULL(SUM(t1.price),'0')),2) AS olrPrice    
                FROM con_ol_remarks t1   LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id    LEFT JOIN orders t3 ON t2.fk_orders=t3.id    
                LEFT JOIN items t4 ON t2.fk_items=t4.id  LEFT JOIN itemcats t5 ON t4.fk_itemcats=t5.id      
                WHERE t5.fk_itemgroups=$currGroupId   AND  t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t2.stage IN ($StagesSTRInc) ";
       
        
        if($DebugON=="1" && $debugParam==$param){
            $debugTXT = "RSF $param sql32: $sql32  ";
            $debugTXT = $conn->real_escape_string($debugTXT);
            $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
            $conn->query($debugSQL);
        }
     
        
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $row32[1] = round($row32[1],2);
            $GroupSalesArr[$i][2] += $row32[1];
        }
        $rs32->free();
       
        
        
        
    }
    
    
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1] = 0;
    $TotalsArr[2] = 0;
    $GroupSalesArrSize = sizeof($GroupSalesArr);
    
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $TotalsArr[1] += $GroupSalesArr[$i][1];
        $TotalsArr[2] += round($GroupSalesArr[$i][2],2);
    }
    
    $TotalsArr[2] = round($TotalsArr[2],2);
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ GROUP";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'GROUP';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $GroupSalesArr[$i][0];
        $currRecord[1]= $GroupSalesArr[$i][1];
        $currRecord[2]= round($GroupSalesArr[$i][2],2);
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    //*********************   POLISEIS ANA ΚΑΤΗΓΟΡΙΑ ********************
    
    
    $CatSalesArr = array();
   
    
    $sql30 = "SELECT  IFNULL(LEFT(t5.`name`,18),'NONE'),  
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		ROUND((IFNULL(SUM(t1.price),'0.00')),2) AS TotalV  ,
                IFNULL(t5.id,'0')   
              FROM orderlines t1  LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id   LEFT JOIN itemgroups t6 ON t5.fk_itemgroups=t6.id   
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN ($StagesSTRInc)  ";
    if($groupFLT!="%"){ $sql30 .= " AND t6.id='$groupFLT' ";}
    if($catFLT!="%"){ $sql30 .= " AND t5.id='$catFLT' ";}
    $sql30 .= " GROUP BY t5.id ORDER BY (IFNULL(SUM(t1.price),'0')+0)  DESC  ";
   
   
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        $row30[2] = round($row30[2],2);
        array_push($CatSalesArr, $row30);
    }
    $rs30->free();
    
    
    
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $CurrCatId = $CatSalesArr[$i][3];
        
        $sql32 = "SELECT  IFNULL(COUNT(t1.id) ,'0'),   ROUND((IFNULL(SUM(t1.price),'0')),2) 
                FROM con_ol_remarks t1   LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id    LEFT JOIN orders t3 ON t2.fk_orders=t3.id    
                LEFT JOIN items t4 ON t2.fk_items=t4.id 
                WHERE t4.fk_itemcats=$CurrCatId   AND  t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t2.stage IN ($StagesSTRInc) ";
        
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $row32[1] = round($row32[1],2);
            $CatSalesArr[$i][2] += $row32[1];
        }
        $rs32->free();
        
   
    
    }

    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $TotalsArr[1] += $CatSalesArr[$i][1];
        $TotalsArr[2] += round($CatSalesArr[$i][2],2);
    }
    $TotalsArr[2] = round($TotalsArr[2],2);
    
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ ΚΑΤΗΓΟΡΙΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΚΑΤΗΓΟΡΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $CatSalesArr[$i][0];
        $currRecord[1]= $CatSalesArr[$i][1];
        $currRecord[2]= round($CatSalesArr[$i][2],2);
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] =$TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    //*********************   POLISEIS ANA ΕΙΔΟΣ ********************
    
    
    
    $STATS_REMARKSVALINITEMS = "1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='STATS_REMARKSVALINITEMS';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $STATS_REMARKSVALINITEMS = $row100[1];     }
    $rs100->free();
    
    
    
    $ItemSalesArr = array();

    
    $sql30 = "SELECT  IFNULL(LEFT(t4.`name`,18),'NONE') ,
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   ,     FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		ROUND((IFNULL(SUM(t1.price),'0')),2) AS TotalV  , IFNULL(t4.id,'0')   
              FROM orderlines t1 LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id  LEFT JOIN  itemgroups t6 ON t5.fk_itemgroups=t6.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN ($StagesSTRInc)
              ";
    if($groupFLT!="%"){ $sql30 .= " AND t6.id='$groupFLT' ";}
    if($catFLT!="%"){ $sql30 .= " AND t5.id='$catFLT' ";}
    $sql30 .= "  GROUP BY t4.id ORDER BY (IFNULL(SUM(t1.price),'0')+0) DESC";
    
    
    if($DebugON=="1" && $debugParam==$param){
        $debugTXT = "RSF $param sql30: $sql30  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        $row30[2] = round($row30[2],2);
        array_push($ItemSalesArr, $row30);
    }
    $rs30->free();
    
    
    if($DebugON=="1" && $debugParam==$param){
        error_log("JRESPONDER $param   sql30: $sql30   ",0);
    }
    
    
    
   
    if($STATS_REMARKSVALINITEMS=="1"){
        $ItemSalesArrSize = sizeof($ItemSalesArr);
        for ($i=0; $i< $ItemSalesArrSize; $i++){
            $currItemid = $ItemSalesArr[$i][3];
            $sql32 = "SELECT  IFNULL(COUNT(t1.id) ,'0'),   ROUND((IFNULL(SUM(t1.price),'0')),2)    
                    FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id LEFT JOIN orders t3 ON t2.fk_orders=t3.id   
                    WHERE t2.fk_items=$currItemid AND  t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t2.stage IN ($StagesSTRInc) ";
            $rs32 = $conn->query($sql32);
            while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
                $row32[1] = round($row32[1],2);
                $ItemSalesArr[$i][2] += $row32[1];
            }
            $rs32->free();
        }
    }
    
    

   
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $ItemSalesArrSize = sizeof($ItemSalesArr);
    for ($i=0; $i< $ItemSalesArrSize; $i++){
        $TotalsArr[1] += $ItemSalesArr[$i][1];
        $TotalsArr[2] += $ItemSalesArr[$i][2];
    }
    $TotalsArr[2] = round($TotalsArr[2],2);
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ ΕΙΔΟΣ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΚΑΤΗΓΟΡΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $ItemSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $ItemSalesArr[$i][0];
        $currRecord[1]= $ItemSalesArr[$i][1];
        $currRecord[2]= round($ItemSalesArr[$i][2],2);
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] =$TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    
    //*********************   POLISEIS ANA REMARK  ********************
    /*
    
    $CatSalesArr = array();
    $sql30 = "SELECT  LEFT(t1.`name`,18),  IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
              FORMAT(IFNULL(SUM(t1.price),'0'),2) AS TotalV
              FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id LEFT JOIN orders t3 ON t2.fk_orders=t3.id 
               LEFT JOIN items t4 ON t2.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id  LEFT JOIN  itemgroups t6 ON t5.fk_itemgroups=t6.id  
               WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t2.stage IN ($StagesSTRInc) 
                ";
    
    if($groupFLT!="%"){ $sql30 .= " AND t6.id='$groupFLT' ";}
    if($catFLT!="%"){ $sql30 .= " AND t5.id='$catFLT' ";}
    $sql30 .= "  GROUP BY t1.`name` ORDER BY TotalV DESC";
    
    
    
    
    
    if($STATS_REMARKSVALINITEMS=="1"){
        $sql30 = "SELECT  LEFT(t1.`name`,18),  IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
                '0' AS TotalV
              FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id LEFT JOIN orders t3 ON t2.fk_orders=t3.id  
                LEFT JOIN items t4 ON t2.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id  LEFT JOIN  itemgroups t6 ON t5.fk_itemgroups=t6.id
               WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t2.stage IN ($StagesSTRInc)     ";
        
        if($groupFLT!="%"){ $sql30 .= " AND t6.id='$groupFLT' ";}
        if($catFLT!="%"){ $sql30 .= " AND t5.id='$catFLT' ";}
        $sql30 .= "  GROUP BY t1.`name` ORDER BY totQty DESC";
        
        
        
    }
    
    if($DebugON=="1" && $debugParam==$param){
        $debugTXT = "RSF $param sql30: $sql30  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        if($row30[1]>0){
           array_push($CatSalesArr, $row30);
        }
    }
    $rs30->free();
   
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $TotalsArr[1] += $CatSalesArr[$i][1];
        $TotalsArr[2] += round($CatSalesArr[$i][2],2);
    }
    $TotalsArr[2] = round($TotalsArr[2],2);
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ REMARK-EXTRA";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'REMARK';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $conn->real_escape_string($CatSalesArr[$i][0]);  
        $currRecord[1]= $CatSalesArr[$i][1];
        $currRecord[2]= round($CatSalesArr[$i][2],2);
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] =$TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    */
    
    
    
    
    
    
    
    
    
    
    
    
    if($DebugON=="1" && $debugParam==$param){        error_log("JRESPONDER $param  CHECKPOINT END1  ",0);    }
    
    
    
    
    
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    if($DebugON=="1" && $debugParam==$param){        error_log("JRESPONDER $param  CHECKPOINT END2  ",0);    }
    
    
    
    $conn->close();
    
    $RequestServed = 1;  
    echo json_encode($resultArr);
}







































if ($ok == 1 && $param == "440_10"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,fk_vat,fk_mydataitemcats FROM itemgroups WHERE id>1 ORDER BY reppr,`name`,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "440_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    // $currDttm = getCurrentMysqlDateTime();
    
    $parGroupFLT= $conn->real_escape_string($inParamsArr[1]);
    if($parGroupFLT==""){$parGroupFLT="%";}
    
    
    
    $resultArr =  array();
    $sql10="SELECT id,`name`,fk_vat,fk_mydataitemcats  FROM itemcats WHERE isactive=1 AND id>1 ";
    if($parGroupFLT!="%"){$sql10 .= " AND fk_itemgroups='$parGroupFLT' ";}
    $sql10 .="  ORDER BY id";
    
    //if($DebugON=="1"){  error_log("JRESPONDER 204_05   sql10   $sql10",0);}
    
   
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    if($parGroupFLT!="%"){
        $sql20="SELECT id,`name`,fk_vat,fk_mydataitemcats  FROM itemcats WHERE isactive=1 AND id>1 ";
        $sql20 .= " AND fk_itemgroups!='$parGroupFLT' ";
        $sql20 .="  ORDER BY id";
        
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            array_push($resultArr, $row20);
        }
        $rs20->free();
        
    }
    
    
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}
















































if ($ok == 1 && $param == "442_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    // $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedFromDate);
    $ToDttmGiven = getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttmGiven);
    
    $resultArr = array();
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "* ΣΤΑΤΙΣΤΙΚΑ ΠΕΛΑΤΩΝ  *" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ;
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[2][2][0] =  "Ημ.Εκτύπωσης:" ; //Data Lines
    $RepBlockArr[2][2][1] =  convertMysqlToHumanDateTime($currDttm) ;
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
    
    //*********************   POLISEIS ANA CUSTOMER ********************
    
    $CustSalesArr = array();
    $sql30="SELECT  LEFT(t3.`name`,22), COUNT(t2.id) AS numOfPar, SUM(t1.`price`) AS Tot 
            FROM  parlines t1 LEFT JOIN parastatika t2 ON t1.fk_parastatika=t2.id LEFT JOIN customers t3 ON t2.fk_customers=t3.id 
                   LEFT JOIN parseires t4 ON t2.fk_parseires=t4.id LEFT JOIN partypes t5 ON t4.fk_partypes=t5.id 
            WHERE  t2.dttm>'$Fromdttm' AND t2.dttm<='$ToDttm' AND t5.stage='2'  
            GROUP BY t3.`name`  
            ORDER BY Tot DESC";
    
    
    //--------DEBUG  -------------
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugData = "JRESP $param sql30  ".$conn->real_escape_string($sql30);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($CustSalesArr, $row30);
    }
    $rs30->free();
    
  
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $CustSalesArrSize = sizeof($CustSalesArr);
    
    for ($i=0; $i< $CustSalesArrSize; $i++){
        $TotalsArr[1] += $CustSalesArr[$i][1];
        $TotalsArr[2] += $CustSalesArr[$i][2];
    }
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ ΠΕΛΑΤΗ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΠΕΛΑΤΗΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'Αρ.ΠΑΡ.';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $CustSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $CustSalesArr[$i][0];
        $currRecord[1]= $CustSalesArr[$i][1];
        $currRecord[2]= $CustSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    
    
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}















if ($ok == 1 && $param == "444_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    // $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedFromDate);
    $ToDttmGiven = getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttmGiven);
    
    $resultArr = array();
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "* ΣΤΑΤΙΣΤΙΚΑ ΤΡΑΠΕΖΙΩΝ  *" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ;
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[2][2][0] =  "Ημ.Εκτύπωσης:" ; //Data Lines
    $RepBlockArr[2][2][1] =  convertMysqlToHumanDateTime($currDttm) ;
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
    
    //*********************   POLISEIS ANA TABLE ********************
    
    $CustSalesArr = array();
    $sql30="SELECT  LEFT(t2.`tblname`,22), COUNT(t2.id) AS numOfPar, SUM(t1.`price`) AS Tot
            FROM  parlines t1 LEFT JOIN parastatika t2 ON t1.fk_parastatika=t2.id  LEFT JOIN parseires t4 ON t2.fk_parseires=t4.id LEFT JOIN partypes t5 ON t4.fk_partypes=t5.id
            WHERE  t2.dttm>'$Fromdttm' AND t2.dttm<='$ToDttm' AND t5.stage=2
            GROUP BY t2.`tblname`
            ORDER BY Tot DESC";
    
    /*
     //--------DEBUG  -------------
     $myDebugData = 'sql30   '.$conn->real_escape_string($sql30);
     $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
     $conn->query($mydebugsql);
     */
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($CustSalesArr, $row30);
    }
    $rs30->free();
    
    
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $CustSalesArrSize = sizeof($CustSalesArr);
    
    for ($i=0; $i< $CustSalesArrSize; $i++){
        $TotalsArr[1] += $CustSalesArr[$i][1];
        $TotalsArr[2] += $CustSalesArr[$i][2];
    }
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΤΡΑΠΕΖΙΩΝ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΡΑΠΕΖΙ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΓΕΜΙΣΜΑΤΑ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $CustSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $CustSalesArr[$i][0];
        $currRecord[1]= $CustSalesArr[$i][1];
        $currRecord[2]= $CustSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    
    
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}














if ($ok == 1 && $param == "446_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    // $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    $waiterId= $conn->real_escape_string($inParamsArr[4]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedFromDate);
    $ToDttmGiven = getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttmGiven);
    
    
    $WaiterName = "UNKNOWN";
    $sql05 = "SELECT id,`name` FROM waiters WHERE id='$waiterId'";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $WaiterName = $row05[1];
    }
    $rs05->free();
    
    
    
    $resultArr = array();
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "* ΣΤΑΤΙΣΤΙΚΑ ΣΕΡΒΙΤΟΡΩΝ-ΕΙΔΩΝ  *" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ;
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[2][2][0] =  "Σερβιτόρος:" ; //Data Lines
    $RepBlockArr[2][2][1] =  $WaiterName ;
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    //*********************   POLISEIS ANA GROUP********************
    
    $GroupSalesArr = array();
    
    $sql30 = "SELECT  LEFT(t6.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1>0   ,  FORMAT(IFNULL(SUM(t1.qty),'0'),3)    ,  FORMAT(IFNULL(SUM(t1.qty),'0'),0)    ) AS  totqty,
		FORMAT( IFNULL(SUM(t1.price),'0') + IFNULL(SUM(t2.price),'0'),2)  AS TotalV
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id LEFT JOIN itemgroups t6 ON t5.fk_itemgroups=t6.id 
                    LEFT JOIN waiters t7 ON t3.fk_waiters=t7.id 
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND t7.id='$waiterId'  
              GROUP BY t6.id";
    
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($GroupSalesArr, $row30);
    }
    $rs30->free();
    
    
    //--------DEBUG  -------------
    $myDebugData = 'sql30   '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $GroupSalesArrSize = sizeof($GroupSalesArr);
    
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $TotalsArr[1] += $GroupSalesArr[$i][1];
        $TotalsArr[2] += $GroupSalesArr[$i][2];
    }
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ GROUP";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'GROUP';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $GroupSalesArr[$i][0];
        $currRecord[1]= $GroupSalesArr[$i][1];
        $currRecord[2]= $GroupSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    //*********************   POLISEIS ANA ΚΑΤΗΓΟΡΙΑ ********************
    
    
    $CatSalesArr = array();
    $sql30 = "SELECT  LEFT(t5.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		FORMAT(IFNULL(SUM(t1.price),'0') + IFNULL(SUM(t2.price),'0'),2)  AS TotalV
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id  
                    LEFT JOIN waiters t7 ON t3.fk_waiters=t7.id 
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND t7.id='$waiterId'   
              GROUP BY t5.id ORDER BY TotalV DESC";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($CatSalesArr, $row30);
    }
    $rs30->free();
    
    
    //--------DEBUG  -------------
    $myDebugData = 'sql30 cat  '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $TotalsArr[1] += $CatSalesArr[$i][1];
        $TotalsArr[2] += $CatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ ΚΑΤΗΓΟΡΙΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΚΑΤΗΓΟΡΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $CatSalesArr[$i][0];
        $currRecord[1]= $CatSalesArr[$i][1];
        $currRecord[2]= $CatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] =$TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    //*********************   POLISEIS ANA ΕΙΔΟΣ ********************
    
    
    $CatSalesArr = array();
    $sql30 = "SELECT  LEFT(t4.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		FORMAT(IFNULL(SUM(t1.price),'0') + IFNULL(SUM(t2.price),'0'),2)  AS TotalV
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id  
                    LEFT JOIN waiters t7 ON t3.fk_waiters=t7.id 
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND t7.id='$waiterId'   
              GROUP BY t4.id ORDER BY TotalV DESC";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($CatSalesArr, $row30);
    }
    $rs30->free();
    
    
    //--------DEBUG  -------------
    $myDebugData = 'sql30 cat  '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $TotalsArr[1] += $CatSalesArr[$i][1];
        $TotalsArr[2] += $CatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ ΕΙΔΟΣ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΚΑΤΗΓΟΡΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $CatSalesArr[$i][0];
        $currRecord[1]= $CatSalesArr[$i][1];
        $currRecord[2]= $CatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] =$TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    //*********************   POLISEIS ANA REMARK  ********************
    
    
    $CatSalesArr = array();
    $sql30 = "SELECT  LEFT(t1.`name`,18),  IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
                FORMAT(IFNULL(SUM(t1.price),'0'),2) AS TotalV
              FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id LEFT JOIN orders t3 ON t2.fk_orders=t3.id  
                    LEFT JOIN waiters t7 ON t3.fk_waiters=t7.id 
               WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t2.stage IN (1,2,3) AND t7.id='$waiterId'   
                GROUP BY t1.`name` ORDER BY TotalV DESC";
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($CatSalesArr, $row30);
    }
    $rs30->free();
    
    
    //--------DEBUG  -------------
    $myDebugData = 'sql30 cat  '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $TotalsArr[1] += $CatSalesArr[$i][1];
        $TotalsArr[2] += $CatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ REMARK-EXTRA";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'REMARK';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $CatSalesArr[$i][0];
        $currRecord[1]= $CatSalesArr[$i][1];
        $currRecord[2]= $CatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] =$TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}





















//--------------ITEMS PER CUSTOMER -------------------------------

if ($ok == 1 && $param == "448_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    // $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    $customerId= $conn->real_escape_string($inParamsArr[4]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedFromDate);
    $ToDttmGiven = getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttmGiven);
    
    
    $custName = "UNKNOWN";
    $sql05 = "SELECT id,`name` FROM customers WHERE id='$customerId'";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $custName = $row05[1];
    }
    $rs05->free();
    
    
    
    $resultArr = array();
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "* ΣΤΑΤΙΣΤΙΚΑ ΕΙΔΩΝ ΑΝΑ ΠΕΛΑΤΗ  *" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ;
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[2][2][0] =  "Πελάτης:" ; //Data Lines
    $RepBlockArr[2][2][1] =  $custName ;
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    //*********************   POLISEIS ANA GROUP********************
    
    $GroupSalesArr = array();
    
    $sql30 = "SELECT  LEFT(t6.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1>0   ,  FORMAT(IFNULL(SUM(t1.qty),'0'),3)    ,  FORMAT(IFNULL(SUM(t1.qty),'0'),0)    ) AS  totqty,
		FORMAT( IFNULL(SUM(t1.price),'0') + IFNULL(SUM(t2.price),'0'),2)  AS TotalV
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id LEFT JOIN itemgroups t6 ON t5.fk_itemgroups=t6.id  
                    LEFT JOIN accounts t7 ON t3.fk_accounts=t7.id 
                    LEFT JOIN customers t8 ON t7.fk_customers=t8.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND t8.id='$customerId'
              GROUP BY t6.id";
    
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($GroupSalesArr, $row30);
    }
    $rs30->free();
    
    
    //--------DEBUG  -------------
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugData = 'sql30   '.$conn->real_escape_string($sql30);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }

    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $GroupSalesArrSize = sizeof($GroupSalesArr);
    
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $TotalsArr[1] += $GroupSalesArr[$i][1];
        $TotalsArr[2] += $GroupSalesArr[$i][2];
    }
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ GROUP";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'GROUP';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $GroupSalesArr[$i][0];
        $currRecord[1]= $GroupSalesArr[$i][1];
        $currRecord[2]= $GroupSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    //*********************   POLISEIS ANA ΚΑΤΗΓΟΡΙΑ ********************
    
    
    $CatSalesArr = array();
    $sql30 = "SELECT  LEFT(t5.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		FORMAT(IFNULL(SUM(t1.price),'0') + IFNULL(SUM(t2.price),'0'),2)  AS TotalV
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id
                     LEFT JOIN accounts t7 ON t3.fk_accounts=t7.id 
                    LEFT JOIN customers t8 ON t7.fk_customers=t8.id 
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND t8.id='$customerId'
              GROUP BY t5.id ORDER BY TotalV DESC";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($CatSalesArr, $row30);
    }
    $rs30->free();
    
    
    //--------DEBUG  -------------
    if($DebugON=="1"  && $debugParam==$param){
        $myDebugData = 'sql30 cat  '.$conn->real_escape_string($sql30);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $TotalsArr[1] += $CatSalesArr[$i][1];
        $TotalsArr[2] += $CatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ ΚΑΤΗΓΟΡΙΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΚΑΤΗΓΟΡΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $CatSalesArr[$i][0];
        $currRecord[1]= $CatSalesArr[$i][1];
        $currRecord[2]= $CatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] =$TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    //*********************   POLISEIS ANA ΕΙΔΟΣ ********************
    
    
    $CatSalesArr = array();
    $sql30 = "SELECT  LEFT(t4.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		FORMAT(IFNULL(SUM(t1.price),'0') + IFNULL(SUM(t2.price),'0'),2)  AS TotalV
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id
                      LEFT JOIN accounts t7 ON t3.fk_accounts=t7.id 
                    LEFT JOIN customers t8 ON t7.fk_customers=t8.id 
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND t8.id='$customerId'
              GROUP BY t4.id ORDER BY TotalV DESC";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($CatSalesArr, $row30);
    }
    $rs30->free();
    
    
    //--------DEBUG  -------------
    if($DebugON=="1"  && $debugParam==$param){
    $myDebugData = 'sql30 cat  '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    }
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $TotalsArr[1] += $CatSalesArr[$i][1];
        $TotalsArr[2] += $CatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ ΕΙΔΟΣ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΚΑΤΗΓΟΡΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $CatSalesArr[$i][0];
        $currRecord[1]= $CatSalesArr[$i][1];
        $currRecord[2]= $CatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] =$TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    //*********************   POLISEIS ANA REMARK  ********************
    
    
    $CatSalesArr = array();
    $sql30 = "SELECT  LEFT(t1.`name`,18),  IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
                FORMAT(IFNULL(SUM(t1.price),'0'),2) AS TotalV
              FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id LEFT JOIN orders t3 ON t2.fk_orders=t3.id
                     LEFT JOIN accounts t7 ON t3.fk_accounts=t7.id 
                    LEFT JOIN customers t8 ON t7.fk_customers=t8.id 
               WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t2.stage IN (1,2,3) AND t8.id='$customerId'
                GROUP BY t1.`name` ORDER BY TotalV DESC";
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($CatSalesArr, $row30);
    }
    $rs30->free();
    
    if($DebugON=="1"  && $debugParam==$param){
    //--------DEBUG  -------------
    $myDebugData = 'sql30 cat  '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    }
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $TotalsArr[1] += $CatSalesArr[$i][1];
        $TotalsArr[2] += $CatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ REMARK-EXTRA";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'REMARK';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $CatSalesArr[$i][0];
        $currRecord[1]= $CatSalesArr[$i][1];
        $currRecord[2]= $CatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] =$TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}













if ($ok == 1 && $param == "448_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $resultArr =  array();
    $sql10 = "SELECT id,`name` FROM customers WHERE isactive=1 AND id IN (SELECT fk_customers FROM accounts) ORDER BY `name`,id";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}














//---------------------------------------------------------------------------------------------------



if ($ok == 1 && $param == "450_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $StatusFLT = "0";
    $id= $conn->real_escape_string($inParamsArr[0]);
    $StatusFLT= $conn->real_escape_string($inParamsArr[1]);
    if($StatusFLT==""){$StatusFLT="%";}
    
    
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    
    
    $MinSearchVal= $conn->real_escape_string($inParamsArr[4]);
    $MaxSearchVal= $conn->real_escape_string($inParamsArr[5]);
    
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedFromDate);
    $ToDttmGiven = getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttmGiven);
    
    
    
    $resultArr = array();
    $sql10 = "SELECT t1.id ,t1.dttm , 
                (SELECT dttm FROM payments WHERE fk_accounts=t1.id  ORDER BY id DESC LIMIT 1) AS PayDttm ,
                TIMESTAMPDIFF(MINUTE, t1.dttm, (SELECT dttm FROM payments WHERE fk_accounts=t1.id  ORDER BY id DESC LIMIT 1) )  AS totalminutes ,
                '0' AS AVGtime, '0' AS AVGDiff  , 
                t1.`name` AS accName , '0' AS minval  , '0' AS maxval  
                FROM accounts t1 
                WHERE t1.dttm>='$Fromdttm' AND t1.dttm <'$ToDttm' AND (SELECT dttm FROM payments WHERE fk_accounts=t1.id  ORDER BY id DESC LIMIT 1) IS NOT NULL 
                ORDER BY t1.dttm        ";
    
    
    //if($DebugON =="1"){error_log("JRESPONDER $param  sql10:$sql10 ",0);}
    
    
    $NumOfRows = 0;
    $ReportTotalMinutes = 0; 
    $ReportAVGminutes=1;
    
    $ReportMin = 0;
    $ReportMax = 0;
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        if($NumOfRows==0){
            $ReportMin = $row10[3];
            $ReportMax = $row10[3];
        }
        if($row10[3]<$ReportMin) { $ReportMin = $row10[3];}
        if($row10[3]>$ReportMax) { $ReportMax = $row10[3];}
        
        
        
        $NumOfRows +=1;
        array_push($resultArr, $row10);
        $ReportTotalMinutes += $row10[3];
    }
    $rs10->free();
        $ReportAVGminutes =  $ReportTotalMinutes / $NumOfRows;
        $ReportAVGminutes = ROUND($ReportAVGminutes,0);
    
    
    
    if($ReportMin<$MinSearchVal){$ReportMin= $MinSearchVal;}
    if($ReportMax>$MaxSearchVal){$ReportMax= $MaxSearchVal;}
        
    $resultArr2 = array();
    
    $resultArrSize = sizeof($resultArr);
    for ($i=0; $i< $resultArrSize; $i++){
        
        $resultArr[$i][4] = $ReportAVGminutes;
        $resultArr[$i][5] = $resultArr[$i][3] - $ReportAVGminutes;
        $resultArr[$i][7] = $ReportMin;
        $resultArr[$i][8] = $ReportMax;
        
        
        $currTblTime = $resultArr[$i][3];
        if($currTblTime>=$MinSearchVal &&  $currTblTime<=$MaxSearchVal){
            array_push($resultArr2, $resultArr[$i]);
        }
        
    }
    
    
    /*
     *     $MinSearchVal= $conn->real_escape_string($inParamsArr[4]);
      $MaxSearchVal= $conn->real_escape_string($inParamsArr[5]);
     */
    
    
    
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr2);
}









//---------------------------------------------------------------------------------------------------
/*
 * 	myPostArr[0] = '-1';
	myPostArr[1] = $('#REPSLPERH_ValType').val();
	myPostArr[2] = convertHumanToMySqlDate( $('#REPSLPERH_DateAsked').val() );
	myPostArr[3] = convertHumanToMySqlDate( $('#REPSLPERH_DateTo').val() );
	myPostArr[4] = $('#REPSLPERH_Groups').val();;
 */


if ($ok == 1 && $param == "452_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $StatusFLT = "0";
    $id= $conn->real_escape_string($inParamsArr[0]);
    $typeVal= $conn->real_escape_string($inParamsArr[1]);
    if($typeVal==""){$typeVal="1";}
    
    
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    
    
    $GroupsSeperation= $conn->real_escape_string($inParamsArr[4]);
    if($GroupsSeperation==""){$GroupsSeperation="1";}
    
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedFromDate);
    $ToDttmGiven = getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttmGiven);
    
    
    $DateHours = array("5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23","0","1","2","3","4");
    
    $ItemGroups = array();
    if($GroupsSeperation=="1"){
        $sql10 = "SELECT `name`,'0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0',id FROM itemgroups WHERE isactive=1 ORDER BY id";
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
            array_push($ItemGroups, $row10);
        }
        $rs10->free();
    }else{
        $ItemGroups = array('ALL','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','ID');
    }
    
    
    
    $DateHoursSize = sizeof($DateHours);
    $ItemGroupsSize = sizeof($ItemGroups);
    for ($i=0; $i< $ItemGroupsSize; $i++){
        $currItemGroupId =  $ItemGroups[$i][25];
        $HoursArrayIndex=1;
        for ($h=0; $h< $DateHoursSize; $h++){
            $currHour = $DateHours[$h];
            
            $sql20 = "SELECT  LEFT(t6.`name`,18),
              IF( IFNULL(SUM(t1.qty),'0') MOD 1>0   ,  ROUND(IFNULL(SUM(t1.qty),'0'),3)    ,  ROUND(IFNULL(SUM(t1.qty),'0'),0)    ) AS  totqty,
		      ROUND( IFNULL(SUM(t1.price),'0'), 2)  AS TotalV , t6.id FROM orderlines t1 LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id LEFT JOIN itemgroups t6 ON t5.fk_itemgroups=t6.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND HOUR(t3.dttm)='$currHour' " ;
            if($GroupsSeperation=="1"){   $sql20 .="  AND t6.id='$currItemGroupId'  ";}
            $sql20 .=" GROUP BY t6.id ";
            
            
            if($DebugON=="1"  && $debugParam==$param  &&  $i==0 && $h==0){
                //$currDttm = getCurrentMysqlDateTime();
                //$conn->query("DELETE FROM temp;");
                $DebugTxt = $conn->real_escape_string($sql20);
                $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
                $conn->query($debugSql);
            }
            
            
            
            $rs20 = $conn->query($sql20);
            while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
                $FoundVal = $row20[2];
                if($typeVal=="2"){ $FoundVal = $row20[1];}
                $ItemGroups[$i][$HoursArrayIndex] = $FoundVal;
               
            }
            $rs20->free();
            $HoursArrayIndex = $HoursArrayIndex+1 ;

            
        }

    }//end for i itemgroups
    
    
    
    
    
    
    $resultArr = $ItemGroups;
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}










//-------------------------------------------------------------------------------------------------



if ($ok == 1 && $param == "470_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $currDttm = getCurrentMysqlDateTime();
    $askedDate= $conn->real_escape_string($inParamsArr[1]);
    
    $Fromdttm = getBeginDttmOfDate($askedDate);
    $ToDttm = getDatePlus24Hours($Fromdttm);
    
    
    
    $resultArr = array();
    
  
    
    
    
    
    $FoundAccIdsSTR = "(-1";
    $FoundParIdsSTR = "(-1";
    $FoundPayIdsSTR = "(-1";
    
    $sql10 = "SELECT id,dttm FROM accounts WHERE dttm>='$Fromdttm' AND dttm<='$ToDttm' ORDER BY id LIMIT 5000";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $foundAccArr = array();
        $foundAccArr[0] = $row10[0];
        $foundAccArr[1] = array();
        $foundAccArr[2] = array();
        $foundAccArr[3] = array();
        $foundAccArr[4] = array();
        $foundAccArr[5] = array();
        array_push($resultArr, $foundAccArr);
        $FoundAccIdsSTR .= ",".$row10[0];
    }
    $rs10->free();
    
    $FoundAccIdsSTR .= ")";
    
    
    
    
    $foundAccArr = array();
    $foundAccArr[0] = "0";
    $foundAccArr[1] = array("OTHER",$ToDttm,"0","0","OTHER","0","OTHER","NONE",'0','0');
    $foundAccArr[2] = array();
    $foundAccArr[3] = array();
    $foundAccArr[4] = array();
    $foundAccArr[5] = array();
    array_push($resultArr, $foundAccArr);
    
    
    
    
    
    
    
    // ACCOUNTS -------------------------------------------------------------------------
    $resultArrSize = sizeof($resultArr);
    for ($i=0; $i< $resultArrSize; $i++){
        $currAccountId = $resultArr[$i][0];
        
        
        //OK   AccDetails   -
        $sql20 = "SELECT t1.`name`, t1.dttm,t1.stage,
                    t2.id AS custId, t2.`name` AS custName, t3.id AS tblId, t2.`name` AS tblName, 
                    IFNULL(t1.remarks,' ') , '0' AS sumCharged ,  '0' AS sumCanceled ,  '0' AS sumPayed 
                  FROM accounts t1 LEFT JOIN customers t2 ON t1.fk_customers=t2.id LEFT JOIN `tables` t3 ON t1.fk_tables=t3.id  
                  WHERE t1.id='$currAccountId'";
        
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $resultArr[$i][1] =  $row20;
        }
        $rs20->free();
        
        
        
        //Orders Arr
        $sql30 = "SELECT t1.id,t1.dttm,t1.stage,
                    t2.id AS wId, t2.`name` AS wName , 
                    '0' AS orderSum , 'NOTUSED','NOTUSED','NOTUSED' 
                  FROM orders t1 LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id 
                  WHERE fk_accounts='$currAccountId'";
        
        if($currAccountId=="0"){
            $sql30 = "SELECT t1.id,t1.dttm,t1.stage,
                    t2.id AS wId, t2.`name` AS wName ,
                    '0' AS orderSum , 'NOTUSED','NOTUSED','NOTUSED'
                  FROM orders t1 LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id
                  WHERE  t1.dttm>='$Fromdttm' AND t1.dttm<='$ToDttm' AND t1.fk_accounts NOT IN $FoundAccIdsSTR    ";
        }
        
        
            $DebugTxt = $conn->real_escape_string("jresponder $param  sql30:$sql30");
            $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        
        
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $row30[10] = array();
            array_push($resultArr[$i][2], $row30);
        }
        $rs30->free();
        
        
        //Ordelines
        $OrdersArrSize = sizeof($resultArr[$i][2]);
        for ($o=0; $o< $OrdersArrSize; $o++){
            $currOrderId = $resultArr[$i][2][$o][0];
            
            //orderlines arr
            $sql32 = "SELECT t1.id,t2.id AS itemId, t2.`name` AS itemName, t1.qty, t1.price,t1.stage,
                        t3.id  AS prListId, t3.`name` AS prlistName, 'NOTUSED' , 'NOTUSED'     
                    FROM  orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id LEFT JOIN pricelists t3 ON t1.fk_pricelists=t3.id 
                    WHERE t1.fk_orders='$currOrderId' ";
            
            $rs32 = $conn->query($sql32);
            while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
                $row32[11] = array();
                array_push($resultArr[$i][2][$o][10], $row32);
            }
            $rs32->free();
            
            
            
            $OLnsArrSize = sizeof($resultArr[$i][2][$o][10]);
            for ($oln=0; $oln< $OLnsArrSize; $oln++){
                $currOLid = $resultArr[$i][2][$o][10][$oln][0];
                
                //olremarks
                /*
                $sql34 = "SELECT t1.id,t1.`name`, t3.id AS remId, t3.`name` AS remName, t1.qty, t1.price, t2.id AS rmultId, t2.`name` AS rmultName 
                          FROM con_ol_remarks t1 LEFT JOIN remarkmults t2 ON t1.fk_remarkmults-t2.id  LEFT JOIN remarks t3 ON t1.fk_remarks=t3.id   
                          WHERE t1.fk_orderlines='$currOLid'";
                */
                
                $sql34 = "SELECT t1.id,t1.`name`, t3.id AS remId, t3.`name` AS remName, t1.qty, t1.price, t2.id AS rmultId, t2.`name` AS rmultName
                          FROM con_ol_remarks t1 LEFT JOIN remarkmults t2 ON t1.fk_remarkmults=t2.id  LEFT JOIN remarks t3 ON t1.fk_remarks=t3.id
                          WHERE t1.fk_orderlines='$currOLid'";
                
                
                
                $rs34 = $conn->query($sql34);
                while ($row34 = $rs34->fetch_array(MYSQLI_NUM)) {
                    array_push($resultArr[$i][2][$o][10][$oln][11], $row34);
                }
                $rs34->free();
            }//end for oln  
        }//end for o
        
        
        
        
        
        //PARASTATIKA OF ACCOUNTS
        $sql40 = "SELECT t1.id, t1.dttm,t2.id AS seiraId, t2.`shortname` AS seiraName, t1.parnum, t1.relevant, t1.relevant_ids, t1.account_ids, t1.order_ids,
                    t1.waitername,  t1.iscanceled, t1.tblname,'0' , cust_name,'NOTUSED'
                  FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id 
                  WHERE t1.fk_accounts='$currAccountId'";
        
        
        
        if($currAccountId=="0"){
            $sql40 = "SELECT t1.id, t1.dttm,t2.id AS seiraId, t2.`shortname` AS seiraName, t1.parnum, t1.relevant, t1.relevant_ids, t1.account_ids, t1.order_ids,
                    t1.waitername,  t1.iscanceled, t1.tblname,'0' , cust_name,'NOTUSED'
                  FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id
                  WHERE  t1.dttm>='$Fromdttm' AND t1.dttm<='$ToDttm'  AND t1.fk_accounts  NOT IN $FoundAccIdsSTR";
        }
        
        
        
        $rs40 = $conn->query($sql40);
        while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
            $row40[15] = array();
            array_push($resultArr[$i][3], $row40);
            $FoundParIdsSTR .= $row40[0].",";
        }
        $rs40->free();
        $FoundParIdsSTR .= ")";
        
        
        
        $ParastatikaArrSize = sizeof($resultArr[$i][3]);
        for ($p=0; $p< $ParastatikaArrSize; $p++){
            $currParId = $resultArr[$i][3][$p][0];
            //parlines
            $sql42 = "SELECT id,itemname,qty,price,fk_vat,vatval, vatammount, fk_orderlines, cashdep,isticket,fk_items   
                    FROM parlines 
                    WHERE fk_parastatika='$currParId' 
                    ORDER BY id";
            
            $rs42 = $conn->query($sql42);
            while ($row42 = $rs42->fetch_array(MYSQLI_NUM)) {
                //$row42[15] = array();
                array_push($resultArr[$i][3][$p][15], $row42);
            }
            $rs42->free();
            
            
            
        }//end for p
        
       
        
        
        
        //PAYMENTS OF ACCOUNTS      $FoundPayIdsSTR
        $sql50 = "SELECT  t1.id, t1.dttm, t2.id AS wId, t2.`name` AS wName, t1.ol_ids, t3.id AS custId, t3.`name` AS custName, '0' , 'NOTUSED','NOTUSED'
                    FROM payments t1 LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id LEFT JOIN customers t3 ON t1.fk_customers=t3.id  
                    WHERE fk_accounts='$currAccountId' 
                    ORDER BY t1.id"; 
        
        if($currAccountId=="0"){
            $sql50 = "SELECT  t1.id, t1.dttm, t2.id AS wId, t2.`name` AS wName, t1.ol_ids, t3.id AS custId, t3.`name` AS custName, '0' , 'NOTUSED','NOTUSED'
                    FROM payments t1 LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id LEFT JOIN customers t3 ON t1.fk_customers=t3.id
                    WHERE  t1.dttm>='$Fromdttm' AND t1.dttm<='$ToDttm' AND t1.fk_accounts NOT IN $FoundAccIdsSTR
                    ORDER BY t1.id"; 
        }
        
        $rs50 = $conn->query($sql50);
        while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
            $row50[10] = array();
            array_push($resultArr[$i][4], $row50);
            $FoundPayIdsSTR .= $row50[0].",";
        }
        $rs50->free();
        $FoundPayIdsSTR .= ")";
        
        
        $PaymentsArrSize = sizeof($resultArr[$i][4]);
        for ($pm=0; $pm< $PaymentsArrSize; $pm++){
            $currPayId = $resultArr[$i][4][$pm][0];
            //paymentlines
            $sql52 = "SELECT  t1.id,  t1.ammount, t2.id AS ptId, t2.`name` AS ptName  
                        FROM  paymentlines t1 LEFT JOIN paytypes t2 ON t1.fk_paytypes = t2.id 
                        WHERE t1.fk_payments='$currPayId'";
            
            $rs52 = $conn->query($sql52);
            while ($row52 = $rs52->fetch_array(MYSQLI_NUM)) {
                array_push($resultArr[$i][4][$pm][10], $row52);
            }
            $rs52->free();
            
        }  //end for pm
        
        
    }//end for i  (for account)
        
    
    //CALCULATE SUMS ------------------------------------------
    
   
    
    $resultArrSize = sizeof($resultArr);
    for ($i=0; $i< $resultArrSize; $i++){
        $currAccSum = 0;
       
        $OrdersArrSize = sizeof($resultArr[$i][2]);
        for ($o=0; $o< $OrdersArrSize; $o++){
            $currOrderSum = 0;
            
            
            $OLnsArrSize = sizeof($resultArr[$i][2][$o][10]);
            for ($oln=0; $oln< $OLnsArrSize; $oln++){
                $currAccSum += $resultArr[$i][2][$o][10][$oln][4];
                $currOrderSum += $resultArr[$i][2][$o][10][$oln][4];
                
                $OLRemsArrSize = sizeof($resultArr[$i][2][$o][10][$ol][15]);
                for ($olnrem=0; $olnrem< $OLRemsArrSize; $olnrem++){
                    $currAccSum += $resultArr[$i][2][$o][10][$ol][15][$olnrem][5];
                    $currOrderSum += $resultArr[$i][2][$o][10][$ol][15][$olnrem][5];
                }
  
            }//end for oln
    
            $resultArr[$i][2][$o][5]=$currOrderSum;
        }//end for o
        $resultArr[$i][1][8] = $currAccSum;
        
        
        $ParArrSize = sizeof($resultArr[$i][3]);
        for ($p=0; $p< $ParArrSize; $p++){
            $currParSum = 0;
            
            $ParLinesArrSize =  sizeof($resultArr[$i][3][$p][15]);
            
            for ($pln=0; $pln< $ParLinesArrSize; $pln++){
                $currParSum+= $resultArr[$i][3][$p][15][$pln][3];
            }//end for pln
            
            $resultArr[$i][3][$p][12] = $currParSum;
        }//end for p
        
        
        
        $PayArrSize = sizeof($resultArr[$i][4]);
        for ($pm=0; $pm< $PayArrSize; $pm++){
            $currPaySum = 0;
            for ($paylines=0; $paylines< $PayArrSize; $paylines++){
                $currPaySum+= $resultArr[$i][4][$pm][10][$paylines][1];
            }
            $resultArr[$i][4][$pm][7] = $currPaySum;
        }
        
    }//end for i-2
  
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}





//--------------------------------------------------------------------













if ($ok == 1 && $param == "480_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $StatusFLT = "0";
    $id= $conn->real_escape_string($inParamsArr[0]);
    $StatusFLT= $conn->real_escape_string($inParamsArr[1]);
    if($StatusFLT==""){$StatusFLT="%";}
    
    
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[3]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getBeginDttmOfDate($askedFromDate);
    $ToDttmGiven = getBeginDttmOfDate($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttmGiven);
    
    
    $resultArr = array();
    
    $sql10 = "SELECT t1.id, t1.dttm, t1.shortname, t1.cust_name, t1.cust_afm, t1.mydatatype, t1.mydataok, t1.mydatamark, t1.mydatarelativemark, IFNULL(t1.mydataremarks,'-'),
              (SELECT SUM(price) FROM parlines WHERE fk_parastatika=t1.id) AS parSum   
              FROM  parastatika t1 
              WHERE  t1.mydata=1  AND t1.dttm>='$Fromdttm' AND t1.dttm<='$ToDttm' ";
    if($StatusFLT!="%"){ $sql10 .= " AND t1.mydataok='$StatusFLT' ";}
    $sql10 .=  " ORDER BY t1.dttm, t1.shortname LIMIT 1000;";
    
    
    if($DebugON =="1"){error_log("JRESPONDER $param  sql10:$sql10 ",0);}
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
   
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}











if ($ok == 1 && $param == "480_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $SelParId = "-1";
    $id= $conn->real_escape_string($inParamsArr[0]);
    $SelParId= $conn->real_escape_string($inParamsArr[1]);
      
    $resultArr = array();
    $resultArr[0] = array();
    $resultArr[1] = array();
    
    $sql10 = "SELECT id,dttm,shortname, cust_afm,mydatatype, mydatamark FROM parastatika WHERE id='$SelParId' ";
  
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr[0], $row10);
    }
    $rs10->free();
    
    
    
    $sql20 = "SELECT id,mydataitemcat, mydatavatcat, mydatammcat, qty,price,vatval FROM parlines WHERE fk_parastatika = $SelParId ";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr[1], $row20);
    }
    $rs20->free();
    
    
    
    //------------------SUPERADMIN REPORTS CHECK---------------------------------
    $SUPERADMIN_FEATURE = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_FEATURE = $row100[1];
    }
    $rs100->free();
    
    $SUPERADMIN_ACTIVATED = "1";
    $sql101 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED';";
    $rs101 = $conn->query($sql101);
    while ($row101 = $rs101->fetch_array(MYSQLI_NUM)) {
        $SUPERADMIN_ACTIVATED = $row101[1];
    }
    $rs101->free();
    
    if($SUPERADMIN_FEATURE=="1" && $SUPERADMIN_ACTIVATED=="0"){
        $resultArr=array();
    }
    //------------------ END  SUPERADMIN REPORTS CHECK---------------------------------
    
    
    
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}















/*
 * 
 * 
 *   $itemGroupsFLT="%";
    $id= $conn->real_escape_string($inParamsArr[0]);
    $itemGroupsFLT= $conn->real_escape_string($inParamsArr[1]);
    
    if($itemGroupsFLT==""){$itemGroupsFLT="%";}
    
    
    $resultArr =  array();
    
    $sql10="SELECT t1.id, t1.`name`, t1.reppr, t1.isactive, t1.btncolor,
            t2.id,t2.`name`,t2.isactive,
            t1.fk_vat, t1.autoremarks,   
            t3.id, CONCAT(t3.`name`,' ',t3.val) AS vatName ,
            t1.fk_mydataitemcats  , t2.fk_mydataitemcats AS usualMydataCat  
            FROM itemcats t1 LEFT JOIN itemgroups t2 ON t1.fk_itemgroups=t2.id LEFT JOIN vat t3 ON t1.fk_vat=t3.id  
            WHERE t1.id>1 AND t2.Id>1  ";
    if($itemGroupsFLT!="%"){
        $sql10.= " AND t2.id = '$itemGroupsFLT' ";
    }
 */







if ($ok == 1 && $param == "900_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $userFLT="%";
    $id= $conn->real_escape_string($inParamsArr[0]);
    $userFLT= $conn->real_escape_string($inParamsArr[1]);
    $SearchStrFLT= $conn->real_escape_string($inParamsArr[2]);
    
    if($userFLT==""){$userFLT="%";}
    if($SearchStrFLT==""){$SearchStrFLT="%";}
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $resultArr =  array();
    $sql10 ="SELECT id,`param`,IFNULL(`value`,'') FROM generalparams WHERE ispublic='1' ";
    if($userFLT!="%"){          $sql10.= " AND `param` LIKE '$userFLT%' ";      }
    if($SearchStrFLT!="%"){          $sql10.= " AND `param` LIKE '%$SearchStrFLT%' ";      }
    $sql10.= "  ORDER BY reppr,`param` ";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    $conn->close();
    
    $RequestServed = 1;   echo json_encode($resultArr);
}










if ($ok == 1 && $param == "902_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    //$sql10="SELECT id,`name`,uname,pswd,ulevel, wId,wName,pgId, pgName, isactive, groupfilter FROM view_users WHERE id>1 AND `name`!='Activation' ORDER BY `id`;";
    
    $sql10 = "SELECT   t1.id, t1.`name`, t1.uname , t1.pswd, t1.ulevel, t2.id AS wId,t2.`name` AS wName, t3.id AS pgId, t3.`name` AS pgName, t1.isactive, t1.groupfilter  
            FROM users t1 LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id  LEFT JOIN pargroups t3 ON t1.fk_pargroups=t3.id 
            WHERE t1.id>1 AND t1.`name`!='Activation' 
            ORDER BY t1.id";
    
    
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}





















if ($ok == 1 && $param == "902_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
   // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM waiters WHERE isactive=1 AND id>1 ORDER BY `id`";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
   
    $conn->close();   
    $RequestServed = 1;  
    echo json_encode($resultArr);
}

















if ($ok == 1 && $param == "902_11"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM waiters WHERE  isactive=1 ORDER BY `id`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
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
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    $sql10="SELECT id,`name` FROM pargroups WHERE  isactive=1 ORDER BY `id`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}
















if ($ok == 1 && $param == "905_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $id=  $conn->real_escape_string($inParamsArr[0]);
    $SearchFilter =  $conn->real_escape_string($inParamsArr[1]);
    if($SearchFilter==""){$SearchFilter="%";}
    $catFilter =  $conn->real_escape_string($inParamsArr[2]);
    if($catFilter==""){$catFilter="%";}
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    $SerialsArr = array();
    $sql10="SELECT id,`name`,serialnum,dttm,currkey,limitdttm, isactive,activationkey,activationdttm,actvaa,isok FROM licences WHERE id=1";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($SerialsArr, $row10);
    }
    $rs10->free();
    
    
    
    
    $sql12="SELECT id,`name`,serialnum,dttm,currkey,limitdttm, isactive,activationkey,activationdttm,actvaa,isok  FROM licences WHERE id>1 ORDER BY isactive DESC,serialnum, `id`";
    
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($SerialsArr, $row12);
    }
    $rs12->free();
    
    
    
    $resultArr[0] = $SerialsArr;
    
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
    
    
    
    
    
    
    $resultArr[1] = array();
    $resultArr[1][0] = $Val_ActivSRV;
    $resultArr[1][1] = $Val_Sn;
    $resultArr[1][2] = $Val_AppKEY;
    $resultArr[1][3] = $Val_ActivKEY;
    $resultArr[1][4] = $Val_Dt;
    $resultArr[1][5] = $Val_LimitDt;
    $resultArr[1][6] = $Val_Client;
    $resultArr[1][7] = $Val_Logo;
    $resultArr[1][8] = $Val_MaxMobLicences;
    $resultArr[1][9] = $Val_ActvAA;
    
    
    $conn->close();
    $RequestServed = 1;  
    echo json_encode($resultArr);
}



































if ($ok == 1 && $param == "910_00all"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
   // $sql10="SELECT id,`name`,ip,`port`,isactive,is_parast FROM printers WHERE id>1  ORDER BY `id`;";
    
    $sql10 = "SELECT t1.id,t1.`name`,t1.ip,t1.`port`,t1.isactive,t1.is_parast , 
                     t2.id AS typeId, t2.`name` AS typeName, t2.isactive AS typeActive, t2.is_parast AS typeParast 
            FROM printers t1 LEFT JOIN printertypes t2 ON t1.fk_printertypes=t2.id   
            WHERE t1.id>1 ORDER BY t1.id";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}







if ($ok == 1 && $param == "910_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,ip,`port`,isactive,is_parast FROM printers WHERE id>1 AND is_parast='0' ORDER BY `id`;";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}








if ($ok == 1 && $param == "910_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,isactive,is_parast FROM printertypes WHERE id>0 ORDER BY `id`";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}






















/*
if ($ok == 1 && $param == "914_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $parreiraFLT= $inParamsArr[1];
    $postFLT = $inParamsArr[2];
    $printerFLT= $inParamsArr[3];
    if($parreiraFLT==""){$parreiraFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,psName,postName,prName FROM view_parastprinters WHERE psId LIKE '$parreiraFLT' AND postId LIKE '$postFLT' AND prId LIKE '$printerFLT' ORDER BY psId,postId,prId;";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}
*/


/*

if ($ok == 1 && $param == "914_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $parreiraFLT  = $conn->real_escape_string($inParamsArr[1]);
    $postFLT = $conn->real_escape_string($inParamsArr[2]);
    $printerFLT = $conn->real_escape_string($inParamsArr[3]);
    
    if($parreiraFLT==""){$parreiraFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr1 =  array();
    $sql10="SELECT id,psName,postName,prName,'_' FROM view_parastprinters WHERE psId LIKE '$parreiraFLT' AND postId LIKE '$postFLT' AND prId LIKE '$printerFLT' ORDER BY psId,postId,prId;";
    
    //$resultArr[0] =  $conn->real_escape_string($sql10);
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr1, $row10);
    }
    $rs10->free();
    
    $conn->close();
    
   // $RequestServed = 1;   echo json_encode($resultArr1);
    $debugTxt = print_r($resultArr1);
    //echo  $debugTxt;
}

*/




















if ($ok == 1 && $param == "912_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $parGroupFLT= $inParamsArr[1];
    $parCatFLT= $inParamsArr[2];
    $parItemFLT= $inParamsArr[3];
    $postFLT = $inParamsArr[4];
    $printerFLT= $inParamsArr[5];
    if($parGroupFLT==""){$parGroupFLT="%";}
    if($parCatFLT==""){$parCatFLT="%";}
    if($parItemFLT==""){$parItemFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    /*
    $sql10="SELECT id,gName,catName,itemName,postName,prName FROM view_kitchenprinters 
            WHERE gId LIKE '$parGroupFLT' AND catId LIKE '$parCatFLT' AND itemId LIKE '$parItemFLT' AND postId LIKE '$postFLT' AND prId LIKE '$printerFLT'
            ORDER BY gId,catId,itemId,postId,prId  LIMIT 1000;";
    */
 
    $sql10 = "SELECT  t1.id ,t4.`name` AS tgName,  t3.`name` AS catName, t2.`name` AS itemName,  t5.`name` AS postName, t6.`name` AS prName 
              FROM  con_kitchenprinters t1 LEFT JOIN items t2 ON t1.fk_items=t2.id LEFT JOIN itemcats t3 ON t2.fk_itemcats=t3.id LEFT JOIN itemgroups t4 ON t3.fk_itemgroups=t4.id 
                   LEFT JOIN posts t5 ON t1.fk_posts=t5.id LEFT JOIN printers t6 ON t1.fk_printers=t6.id   
              WHERE t1.id>0 ";
    if($parGroupFLT!="%"){   $sql10 .=" AND t4.id='$parGroupFLT'    "; }
    if($parCatFLT!="%"){   $sql10 .=" AND t3.id='$parCatFLT'    "; }
    if($parItemFLT!="%"){   $sql10 .=" AND t2.id='$parItemFLT'    "; }
    if($postFLT!="%"){   $sql10 .=" AND t5.id='$postFLT'    "; }
    if($printerFLT!="%"){   $sql10 .=" AND t6.id='$printerFLT'    "; }
    
    $sql10 .=" ORDER BY t4.id,t3.id,t2.id,t5.id,t6.id";
    
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    //$resultArr[0] = $sql10;
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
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
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM itemgroups WHERE  isactive=1 AND id>1 ORDER BY `id`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}





if ($ok == 1 && $param == "912_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
       
    $parGroupFLT = $conn->real_escape_string($inParamsArr[1]);
    if($parGroupFLT==""){$parGroupFLT="%";}
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM itemcats WHERE  isactive=1 AND id>1 AND fk_itemgroups LIKE '$parGroupFLT' ORDER BY reppr,fk_itemgroups,`id`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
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
    
    $parGroupFLT= $conn->real_escape_string($inParamsArr[1]);
    if($parGroupFLT==""){$parGroupFLT="%";}
    
    $parCatFLT= $conn->real_escape_string($inParamsArr[2]);
    if($parCatFLT==""){$parCatFLT="%";}
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT  t1.id,t1.`name` 
            FROM items t1 LEFT JOIN itemcats t2 ON t1.fk_itemcats = t2.id LEFT JOIN itemgroups t3 ON t2.fk_itemgroups=t3.id 
            WHERE t3.id LIKE '$parGroupFLT' AND t2.id LIKE '$parCatFLT' AND t1.isactive=1 AND t2.isactive=1 AND t3.isactive=1 AND t1.id>1 
            ORDER BY t3.id,t2.id,t1.`name`,t1.id";    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}













if ($ok == 1 && $param == "913_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $parGroupFLT= $inParamsArr[1];
    $parCatFLT= $inParamsArr[2];
    $parItemFLT= $inParamsArr[3];
    $postFLT = $inParamsArr[4];
    $printerFLT= $inParamsArr[5];
    if($parGroupFLT==""){$parGroupFLT="%";}
    if($parCatFLT==""){$parCatFLT="%";}
    if($parItemFLT==""){$parItemFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    /*
    $sql10="SELECT id,gName,catName,itemName,postName,prName FROM view_kitchenprinters2 
            WHERE gId LIKE '$parGroupFLT' AND catId LIKE '$parCatFLT' AND itemId LIKE '$parItemFLT' AND postId LIKE '$postFLT' AND prId LIKE '$printerFLT'
            ORDER BY gId,catId,itemId,postId,prId  LIMIT 1000;";
    */
    
    
    $sql10 = "SELECT  t1.id ,t4.`name` AS tgName,  t3.`name` AS catName, t2.`name` AS itemName,  t5.`name` AS postName, t6.`name` AS prName
              FROM  con_kitchenprinters2 t1 LEFT JOIN items t2 ON t1.fk_items=t2.id LEFT JOIN itemcats t3 ON t2.fk_itemcats=t3.id LEFT JOIN itemgroups t4 ON t3.fk_itemgroups=t4.id
                   LEFT JOIN posts t5 ON t1.fk_posts=t5.id LEFT JOIN printers t6 ON t1.fk_printers=t6.id
              WHERE t1.id>0 ";
    if($parGroupFLT!="%"){   $sql10 .=" AND t4.id='$parGroupFLT'    "; }
    if($parCatFLT!="%"){   $sql10 .=" AND t3.id='$parCatFLT'    "; }
    if($parItemFLT!="%"){   $sql10 .=" AND t2.id='$parItemFLT'    "; }
    if($postFLT!="%"){   $sql10 .=" AND t5.id='$postFLT'    "; }
    if($printerFLT!="%"){   $sql10 .=" AND t6.id='$printerFLT'    "; }
    
    $sql10 .=" ORDER BY t4.id,t3.id,t2.id,t5.id,t6.id";
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    //$resultArr[0] = $sql10;
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}






























if ($ok == 1 && $param == "914_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $parreiraFLT= $inParamsArr[1];
    $postFLT = $inParamsArr[2];
    $printerFLT= $inParamsArr[3];
    if($parreiraFLT==""){$parreiraFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10 = "SELECT t1.id,    t2.`name`,    t3.`name`,    t4.`name`,   IFNULL((CONCAT('(',t5.id,') ',LEFT(t5.`name`,15))),'NONE') AS ptName,   
                 IFNULL((CONCAT('(',t6.id,') ',LEFT(IFNULL(t6.`name`,'NONE'),15))),'NONE') AS pgName 
              FROM con_parastprinters t1 LEFT JOIN parseires t2 on t1.fk_parseires = t2.id LEFT JOIN `posts` t3 ON t1.fk_posts=t3.id  
                 LEFT JOIN printers t4 ON t1.fk_printers=t4.id  
                LEFT join partypes t5 ON t2.fk_partypes=t5.id LEFT JOIN pargroups t6 ON t2.fk_pargroups=t6.id 
              WHERE  t1.id>0  ";
    
    if($parreiraFLT!="%"){  $sql10 .= "AND t2.id=$parreiraFLT  "; }
    if($postFLT!="%"){  $sql10 .= "AND t3.id=$postFLT  "; }
    if($printerFLT!="%"){  $sql10 .= "AND t4.id=$printerFLT  "; }
    $sql10 .= "ORDER BY t1.id,t2.id,t3.id";
    
    //error_log($sql10,0);
    //$sql10="SELECT id,psName,postName,prName FROM view_parastprinters WHERE psId LIKE '$parreiraFLT' AND postId LIKE '$postFLT' AND prId LIKE '$printerFLT' ORDER BY psId,postId,prId;";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}








if ($ok == 1 && $param == "914_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM parseires WHERE  isactive=1 ORDER BY `id`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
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
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM printers WHERE  isactive=1 AND id>1 AND is_parast='1' ORDER BY `id`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}




if ($ok == 1 && $param == "914_32"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM printers WHERE  isactive=1 AND id>1 AND is_parast='0' ORDER BY `id`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}













if ($ok == 1 && $param == "920_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10 = "SELECT t1.id,t1.`name`,t1.isdelivery,t1.istakeaway, t1.isactive, t1.reppr, 
                IFNULL(t2.id,'1') as pgId, IFNULL(t2.`name`,'NONE') AS pgName     
              FROM posts t1 LEFT JOIN pargroups t2 ON t1.fk_pargroups=t2.id
              WHERE t1.id>0
              ORDER BY t1.reppr,t1.id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}









if ($ok == 1 && $param == "922_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10 = "SELECT t1.id,t1.`name`,t1.isactive,t1.xpos,t1.ypos, 
                t2.id AS pId, t2.`name` AS pName ,
                t1.tamnum  
              FROM `tables` t1 LEFT JOIN posts t2 ON t1.fk_posts=t2.id 
              WHERE t1.id>3 
              ORDER BY t1.id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}






if ($ok == 1 && $param == "924_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $resultArr[0] =  array();
    $resultArr[1] =  array();
    
    $sql10="SELECT min(xpos),max(xpos),min(ypos),max(ypos) FROM `tables` WHERE id>1 AND isactive=1 AND xpos>0 AND ypos>0";
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr[0], $row10);
    }
    $rs10->free();
        
    $sql20 = "SELECT t1.id,  t1.`name`, t1.`icon`, t1.xpos,  t1.ypos,    t2.`name` AS pName 
              FROM `tables` t1 LEFT JOIN posts t2 ON t1.fk_posts=t2.id
              WHERE t1.id>1 AND t1.isactive=1 
              ORDER BY t1.`name`+1,t1.`name`";
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr[1], $row20);
    }
    $rs20->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}












if ($ok == 1 && $param == "930_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    $sql10 = "SELECT t1.id, t1.`name`,t1.uname, t1.pswd, t1.erpcode, t1.isactive,
               t2.id AS pId, t2.`name` AS pName ,
               t1.tomobiles 
             FROM  waiters t1 LEFT JOIN posts t2 ON t1.fk_posts=t2.id 
             WHERE t1.id >1 order by t1.id ";

    //$sql10="SELECT id,`name`,uname,pswd,erpcode,isactive, pId, pName, tomobiles  FROM view_waiters WHERE id>1 ORDER BY `id`;";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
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
    
    $inPostFLT= $conn->real_escape_string($inParamsArr[1]);
    if($inPostFLT==""){$inPostFLT="ALL";}
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM posts WHERE  isactive=1 ORDER BY `id`;";
    if($inPostFLT=="INSIDE"){   $sql10="SELECT id,`name` FROM posts WHERE  isactive=1  AND isdelivery=0 AND istakeaway=0 ORDER BY `id`"; }
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}




//*******






if ($ok == 1 && $param == "931_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();

    $sql10 = "SELECT t1.id, t1.`name`, t1.val, t1.erpcode,t1.vatclass, t1.mydatacat, t1.vatexceptioncat, t1.isactive , 
                       t2.id AS tdId , t2.`name` AS tdName  
              FROM vat t1 LEFT JOIN tameiakideps t2 ON t1.fk_tameiakideps=t2.id 
              WHERE t1.id>0 
              ORDER BY t1.id";
        
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}






if ($ok == 1 && $param == "931_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $inPostFLT= $conn->real_escape_string($inParamsArr[1]);
   // if($inPostFLT==""){$inPostFLT="ALL";}
    
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM tameiakideps WHERE isactive=1 ORDER BY `id`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}






//*************



if ($ok == 1 && $param == "932_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    $sql10 = "SELECT t1.id,t1.`name`,t1.depno,t1.isactive,
              t2.id AS vatId, CONCAT(t2.`name`,' (',t2.val,')') AS vatName 
              FROM tameiakideps t1 LEFT JOIN vat t2 ON t1.fk_vat=t2.id  
              ORDER BY t1.depno,t1.id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "932_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,CONCAT(`name`,' (',val,')') AS vatName FROM vat WHERE  isactive=1 ORDER BY `id`";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}









//*****






if ($ok == 1 && $param == "934_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    /*
    $sql10 = "SELECT id,`name`,isactive,erpcode,mydata,reppr, ecr_paycode, ecr_paydevname 
    
               FROM paytypes WHERE cashcardcredit=2 ORDER BY reppr,`name`,id ";
    */
    $sql10 = "SELECT  t1.id,t1.`name`,t1.isactive,t1.erpcode,t1.mydata,t1.reppr, t1.ecr_paycode, t1.ecr_paydevname ,
                       t2.id AS pdId, t2.`name` AS pdName 
                FROM  paytypes t1 LEFT JOIN posdevices t2 ON t1.fk_posdevices=t2.id  
                WHERE t1.id>1 
                ORDER BY t1.reppr,t1.`name`,t1.id ";
    
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "934_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    
    $sql10 = "SELECT id,`name` FROM posdevices WHERE isactive=1";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}











if ($ok == 1 && $param == "936_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    
    $sql10 = "SELECT t1.id, t1.`name`, ifNULL(t1.tid,'NONE'), IFNULL(t1.mid,'NONE'), IFNULL(t1.token,'NONE'), IFNULL(t1.devkey,'NONE'), t1.testmode,t1.isactive,
                t2.id AS vId, t2.`name` AS vName , IFNULL(t1.remarks,''), 
                t3.id AS podevtypeId, t3.`name` AS posdevtypeName 
            FROM posdevices t1 LEFT JOIN posvendors t2 ON t1.fk_posvendors=t2.id  LEFT JOIN posdevtypes t3 ON t1.fk_posdevtypes=t3.id 
            WHERE t1.id>1 AND t2.id>1 
            ORDER BY t1.`name`,t1.id ";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}






if ($ok == 1 && $param == "936_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $inPostFLT= $conn->real_escape_string($inParamsArr[1]);
    if($inPostFLT==""){$inPostFLT="ALL";}
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM posvendors WHERE  isactive=1  AND id>1 ORDER BY `id`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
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
    
    $inPostFLT= $conn->real_escape_string($inParamsArr[1]);
    if($inPostFLT==""){$inPostFLT="ALL";}
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`  FROM posdevtypes WHERE  isactive=1  AND id>1 ORDER BY reppr,`id`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}





//-----------------------------------






if ($ok == 1 && $param == "938_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    $sql10 = "SELECT id,`name`,url,testurl,isactive,remarks,aqcuirerid,IFNULL(vendortoken,'NONE'),IFNULL(vendorpswd,'NONE'),IFNULL(sysmsg,'NONE') FROM posvendors WHERE id>1 ORDER BY id ";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}






















































if ($ok == 1 && $param == "940_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    //$CustFLT = "%";
    //$CustFLT= $conn->real_escape_string($inParamsArr[1]);
    //if($CustFLT==""){$CustFLT="%";}
   
    $currDttm = getCurrentMysqlDateTime();

    $resultArr =  array();
    //                            
    $sql10 = "SELECT t1.id,IFNULL(t1.`name`,''), t1.isactive, t1.remarks, t1.fk_customertypes, 
                IFNULL(t1.person,''),IFNULL(t1.profession,''),IFNULL(t1.address,''),IFNULL(t1.area,''), IFNULL(t1.city,''),IFNULL(t1.afm,''),IFNULL(t1.doy,''),
               `tomobiles`  , extId 
                FROM customers t1 WHERE
                t1.extId='-1' AND t1.isactive='1' ORDER BY t1.id LIMIT 1000";

    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
  
    
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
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
    
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    //$CustFLT = "%";
    //$CustFLT= $conn->real_escape_string($inParamsArr[1]);
    //if($CustFLT==""){$CustFLT="%";}
    
    $currDttm = getCurrentMysqlDateTime();
    
    $resultArr =  array();
    
    
    $sql20 = "SELECT t1.id,t1.dttm,t2.extId AS extCustId, t1.fk_cust_kintypes,t1.aitiologia, t1.ammount, t1.remarks,
                   t1.fk_parastatika, t1.fk_paytypes,t1.extid
              FROM cust_kiniseis t1 LEFT JOIN customers t2 ON t1.fk_customers=t2.id 
              WHERE  t1.extid='-1' AND  t1.dttm >= DATE_ADD('$currDttm', INTERVAL -7 DAY)
              ORDER BY t1.dttm DESC";
    
    //$DebugText = "jresponder 320_00 sql20:  $sql20";
    //send_debug_syslogFromOuterScripts($DebugText,7,$LogSrv_Host,$LogSrv_Prt);
    
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row20);
    }
    $rs20->free();
 
    $conn->close();
    $RequestServed = 1;   echo json_encode($resultArr);
}









if ($ok == 1 && $param == "942_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $statusFilter = "%";
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $statusFilter =  $conn->real_escape_string($inParamsArr[1]);
    $FromDttm =  $conn->real_escape_string($inParamsArr[2]);
    $ToDttm =  $conn->real_escape_string($inParamsArr[3]);
    
    
   
    if($statusFilter==""){$statusFilter="%";}
    
    $currDttm = getCurrentMysqlDateTime();
    
    $resultArr =  array();
    
    $sql10 = "SELECT id, dttm, transactionid,tblname, `status`, retries, errorcode, errordescr   
              FROM ihost_log 
              WHERE dttm>='$FromDttm' AND dttm <='$ToDttm' AND `status` LIKE '$statusFilter' 
              ORDER BY dttm DESC LIMIT 1000";
    

    
    $serverIP = $_SERVER["SERVER_ADDR"];
    $DebugText = "JRESPONDER at $serverIP  POST  param:942_00   sql10: $sql10";
    //send_debug_syslogFromNonSession($DebugText);
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}







//*****************************************************************************************************************


if ($ok == 1 && $param == "950_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    //$CustFLT = "%";
    //$CustFLT= $conn->real_escape_string($inParamsArr[1]);
    //if($CustFLT==""){$CustFLT="%";}
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $resultArr =  array();
    $sql10 = "SELECT id,`name`,`name2`,isactive FROM pargroups ORDER BY id";
  
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    $conn->close();
    $RequestServed = 1;   
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "952_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
   
    
    $resultArr =  array();
    $sql10 = "SELECT id,`name`,isactive, salesjournal, valmult,isinvoice,IFNULL(erpcode,'0'),stage,eafdssparcode,is_tameiaki,mydata,mydatatype,mydataXarakt  FROM partypes ORDER BY id";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    $conn->close();
    $RequestServed = 1;  
    echo json_encode($resultArr);
}










if ($ok == 1 && $param == "954_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    $id= $conn->real_escape_string($inParamsArr[0]);
    $GroupFLT = "%";
    $GroupFLT= $conn->real_escape_string($inParamsArr[1]);
    if($GroupFLT==""){$GroupFLT="%";}
    
    
    
    
    $resultArr =  array();
    $sql10 = "SELECT  t1.id, t1.`name`, t1.isactive, t1.lastnum, IFNULL(t1.erpcode,'0'), t1.seirastr, t1.shortname ,
                t2.id AS groupId, t2.`name` AS groupName, 
                t3.id AS typeId,  t3.`name` AS typeName   , 
                t1.directmydata, t1.paroxos 
              FROM parseires t1 LEFT JOIN pargroups t2 ON t1.fk_pargroups=t2.id LEFT JOIN partypes t3 ON t1.fk_partypes=t3.id  
              WHERE t2.isactive='1' AND t3.isactive='1'  ";
    if($GroupFLT!="%"){  $sql10 .=" AND t2.id='$GroupFLT' ";}
    $sql10 .= " ORDER BY t2.id, t1.id, t3.id ";
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}




















if ($ok == 1 && $param == "954_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $resultArr =  array();
    $sql10="SELECT id, CONCAT(`name`,' - ',name2) FROM pargroups WHERE isactive=1 ORDER BY id";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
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
    
    
    $resultArr =  array();
    $sql10="SELECT id, `name` FROM partypes WHERE isactive=1 ORDER BY id";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    $RequestServed = 1;
    echo json_encode($resultArr);
}
















if ($ok == 1 && $param == "99_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    
    
    $ClientName = "NONE";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'CUSTOMER'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ClientName = $row100[1];     }
    $rs100->free();
    
    
    $Version = "00";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'VERSION'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $Version = $row100[1];     }
    $rs100->free();
    
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'VERSION_MINOR'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $Version .= "-".$row100[1];     }
    $rs100->free();
    
    $MaxMobiles = "1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'MAX_MOBILES'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $MaxMobiles = $row100[1];     }
    $rs100->free();
    
    $SerialNum = "0000000000";
    $sql100 = "SELECT id,`serialnum` FROM licences WHERE `id` = '1'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $SerialNum = $row100[1];     }
    $rs100->free();
    
    $LimitDateTime = "2022-01-01 00:00;00";
    $sql100 = "SELECT id,`limitdttm` FROM licences WHERE `id` = '1'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $LimitDateTime = $row100[1];     }
    $rs100->free();
    
    
    
    $MobAppFileName = "rsystem3v101.apk";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'MOBAPP_FILENAME'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $MobAppFileName = $row100[1];     }
    $rs100->free();
    
    
    

    
    $conn->close();
    
    $resultArr = array();
    $resultArr[0] = $ClientName;
    $resultArr[1] = $SerialNum;
    $resultArr[2] = $Version;
    $resultArr[3] = $MaxMobiles;
    $resultArr[4] = $LimitDateTime;
    $resultArr[5] = $MobAppFileName;
 
    
    $RequestServed = 1;   
    echo json_encode($resultArr);
}






























/*
function is_ajax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
}

*/


if($ok=='0' || $RequestServed==0){
    //echo "ERROR!!!!";
    $resultArr =  array();
    $resultArr[0] = "NO DATA";
    $resultArr[1] = $param;
     echo json_encode($resultArr);
}
?>