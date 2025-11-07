<?php

session_start();


ini_set('default_charset', 'utf-8');
$ok=0;
$lifetime=18000;

$currentusrid = '1';
$currCustomerId = '1';


$OriginFromAndroid = 0;


setcookie(session_name(),session_id(),time()+$lifetime);
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
    $currCustomerId = $_SESSION['cust_id'];
    $ok=1;
}


require ("RSfunctions.php");
$ok=1;
$DebugON = "0";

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
    
    //$serverIP = $_SERVER["SERVER_ADDR"];
    //$DebugText = "JDATAIN at $serverIP  POST  param:$param   DATA: ".json_encode($inParamsArr);;
    // send_debug_syslogFromNonSession($DebugText);
    
}







if( !isset($_POST["param"]) && $inDataArrSize>0){
    
    $OriginFromAndroid = 1;
    
    $inParamsArr = array();
    $inParamsArr[1] = array();
    $inParamsArr[2] = array();
    $inParamsArr[3] = array();
    $inParamsArr[4] = array();
    $inParamsArr[5] = array();
    
    //******************************
    $currKey="-1";
    $prevKey="-1";
    
    
    // $json_string = json_encode($MyJData, JSON_PRETTY_PRINT);
    // // send_debug_syslogFromNonSession("TLOG_MOB_SYNCUP_DATA ANDROID DATA : ".$json_string);
    
    
    
    $n=0;
    foreach($MyJData as $MyRec) {
        $thisKey = $MyRec->lnkey;
        
        
        //  $json_string = json_encode($MyRec, JSON_PRETTY_PRINT);
        //  // send_debug_syslogFromNonSession("TLOG_MOB_SYNCUP_DATA FROMANDROID RECORD $n is: ".$json_string);
        
        
        
        if($thisKey=="0"){
            $currKey="0";
            $param = $MyRec->param;
            $DevSN = $MyRec->devsn;
            $DevKEY = $MyRec->devkey;
            $DevPswd = $MyRec->pswd;
            $DevActvKEY = $MyRec->actvkey;
            $DevKprinterId = $MyRec->devkprinterid;
            $prevKey=$currKey;
            
            
            
            
        }
        
        
        if($thisKey=="1"){
            $currKey="1";
            $inRecord = array();
            $inRecord[0] = $MyRec->x0;
            $inRecord[1] = $MyRec->x1;
            $prevKey=$currKey;
            array_push(($inParamsArr[0]),$inRecord);
        }
        
        
        
        if($thisKey=="2"){
            $currKey="2";
            $inRecord = array();
            $inRecord[0] = $MyRec->x0;
            $inRecord[1] = $MyRec->x1;
            $inRecord[2] = $MyRec->x2;
            $inRecord[3] = $MyRec->x3;
            $inRecord[4] = $MyRec->x4;
            $inRecord[5] = $MyRec->x5;
            $prevKey=$currKey;
            array_push(($inParamsArr[1]),$inRecord);
        }
        
        
        
        if($thisKey=="3"){
            $currKey="3";
       
            
            $inRecord = array();
            $inRecord[0] = $MyRec->x0;
            $inRecord[1] = $MyRec->x1;
            $inRecord[2] = $MyRec->x2;
            $inRecord[3] = $MyRec->x3;
            $inRecord[4] = $MyRec->x4;
            $inRecord[5] = $MyRec->x5;
            $inRecord[6] = $MyRec->x6;
            $inRecord[7] = $MyRec->x7;
            $inRecord[8] =  $MyRec->x8;
            $inRecord[9] =  $MyRec->x9;
            $inRecord[10] =  $MyRec->x10;
            $inRecord[11] =  $MyRec->x11;
            $inRecord[12] =  $MyRec->x12;
            $inRecord[13] =  $MyRec->x13;
            $inRecord[14] =  $MyRec->x14;
            $inRecord[15] =  $MyRec->x15;
            $inRecord[16] =  $MyRec->x16;
            
            $prevKey=$currKey;
            array_push(($inParamsArr[2]),$inRecord);
            
        }
        
        
        if($thisKey=="4"){
            $currKey="4";
            $inRecord = array();
            $inRecord[0] = $MyRec->x0;
            $inRecord[1] = $MyRec->x1;
            $inRecord[2] = $MyRec->x2;
            $inRecord[3] = $MyRec->x3;
            $inRecord[4] = $MyRec->x4;
            $inRecord[5] = $MyRec->x5;
            $prevKey=$currKey;
            array_push(($inParamsArr[3]),$inRecord);
        }
        
        
        
        if($thisKey=="5"){
            $currKey="5";
            $inRecord = array();
            $inRecord[0] = $MyRec->x0;
            $inRecord[1] = $MyRec->x1;
            $inRecord[2] = $MyRec->x2;
            $inRecord[3] = $MyRec->x3;
            $prevKey=$currKey;
            array_push(($inParamsArr[4]),$inRecord);
        }
    }
    
    
    
    
    $n=$n+1;
    
    /*
     $checkArr =array();
     $checkArr = checkIfDeviceIsAllowed( $DevSN, $DevKEY, $DevActvKEY , $DevPswd );
     $ok = $checkArr[0];
     */
    
    $DebugText = "** param:$param  ok:$ok   DevSN:$DevSN DevKEY:$DevKEY   DevActvKEY:$DevActvKEY ";
    send_debug_toMySqlDb($DebugText);
    
    
}






if(isset($_GET["debugParam"]) ) {
    $param = $_GET["debugParam"];
    // $param = "TLOG_INIT_SYNC";
    $DevSN = "MOBT-0000000000";
    $DevKEY = "MOBT-0000000000";
    $DevPswd = "1234";
    $DevActvKEY = "MOBT-0000000000";
    $DevKprinterId = "-1";
    
    
    $DevSN = "TLGF-8312581360";
    $DevKEY = "AEUG28UXAY61FZHH4190";
    $DevActvKEY = "WKBP67KCZR51SJKQ4352";
    $DevKprinterId = "2";
    $ok=1;
}










if ($ok == 1 && $param == "RSYSTEM_MOB_ACTIVATION_DATA"){   //ACTIVATION  DATA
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
    $yesterdayDttm = getDateMinus24Hours($currDttm);
    
    $DebugON = "1";
    
    
    
    
    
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
    
    
    $SerialNumExists = 0;
    $SerialNumExistsID="-1";
    $SerialNumExistsAPPKEY="NONE";
    
    $ReplyArr = array();
    $ReplyArr[0] = array();
    $ReplyArr[0][0] = array();
    $ReplyArr[0][0][0] = "CUSTOMER";
    $ReplyArr[0][0][1] = "DEMO_CUSTOMER";
    $ReplyArr[0][1]=array();
    $ReplyArr[0][1][0] = "SERIALNUM";
    $ReplyArr[0][1][1] =  $DevSN;
    $ReplyArr[0][2] = array();
    $ReplyArr[0][2][0] = "ACTIVKEY";
    $ReplyArr[0][2][1] = "RSTM-0000000000";
    $ReplyArr[0][3] = array();
    $ReplyArr[0][3][0] = "LIMITDTTM";
    $ReplyArr[0][3][1] = "2020-01-01 00:00:00";
    $ReplyArr[0][4] = array();
    $ReplyArr[0][4][0] = "ISDEMO";
    $ReplyArr[0][4][1] = "1";
    
    $ReplyArr[1] = array();
    $ReplyArr[1][0] = array();
    $ReplyArr[1][0][0] = "1";
    $ReplyArr[1][0][1] = "TESTPRINTER";
    
    
    
    
    
    if($DebugON=="1"){
        $DebugTxt = "RSYSTEM_MOB_ACTIVATION_DATA   GO!!!! ###############     inData:  DevSN:$DevSN   DevKEY:$DevKEY   DevActvKEY:$DevActvKEY";
        $DebugTxt = $conn->real_escape_string($DebugTxt);
        $DebugSql = "INSERT INTO `temp`  (`data`) VALUES ('$DebugTxt')";
        $conn->query($DebugSql);
    }
    
    
    
    // $sql05 = "UPDATE licences SET isok='0' WHERE limitdttm>'$currDttm' ";
    //$conn->query($sql05);
    
    
    
    $sql10 = "SELECT id,`name`,`dttm`,currkey FROM licences WHERE serialnum='$DevSN' ORDER BY id DESC LIMIT 1";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $SerialNumExists = 1;
        $SerialNumExistsID = $row10[0];
        $SerialNumExistsAPPKEY = $row10[3];
    }
    $rs10->free();
    
    
    $sql13 = "DELETE FROM licences WHERE id>1 AND id!='$SerialNumExistsID' AND  serialnum='$DevSN'";
    $conn->query($sql13);
    
    
    $currMobLicences =  "0";
    $sql14 = "SELECT count(id),'x' FROM licences WHERE id>1 AND isactive=1";
    $rs14 = $conn->query($sql14);
    while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
        $currMobLicences = $row14[0];
    }
    $rs14->free();
    
    
    // $DebugTxt = "RSYSTEM_MOB_ACTIVATION_DATA   CHECKPOINT 01";
    //send_debug_syslogFromNonSession($DebugTxt);
    
    
    $SerialNumIsValid = "0";
    $SerialNumIsValid = checkIfSeriaNumIsValid($DevSN);
    
    
    $isMobileSN =  CheckIfMobilesSNFirstPartIsValid($DevSN);
    
    
    if($DebugON=="1"){
        $DebugTxt = " SerialNumExists:$SerialNumExists currMobLicences: $currMobLicences  Val_MaxMobLicences:$Val_MaxMobLicences  SerialNumIsValid:$SerialNumIsValid   isMobileSN:$isMobileSN   ";
        $DebugTxt .= " DevSN:$DevSN   DevKEY:$DevKEY  SerialNumExistsAPPKEY:$SerialNumExistsAPPKEY   SerialNumExistsID:$SerialNumExistsID";
        // send_debug_syslogFromNonSession($DebugTxt);
        //error_log($DebugTxt,1);
        
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    
    
    //if($SerialNumExists==0  __________________________________________________________________________________________
    
    
    if($SerialNumExists==0 && $SerialNumIsValid=="1" && $isMobileSN=="1" &&  $currMobLicences<=$Val_MaxMobLicences){
        
        
        if($DebugON=="1"){
            $DebugTxt = "If Case 01   ";
            // send_debug_syslogFromNonSession($DebugTxt);
            //error_log($DebugTxt,1);
            
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        
        
        
        $myActivationKEY = "NONE";
        
        $sql30 = "INSERT INTO licences (`name`,serialnum,dttm,currkey,limitdttm,isactive,isok,activationkey,activationdttm,actvaa)
               VALUES ('$DevSN','$DevSN','$currDttm','$DevKEY','2020-01-01 00:00:00','1','0','$myActivationKEY','$currDttm','0')";
        
        // send_debug_syslogFromNonSession("###RSYSTEM_MOB_ACTIVATION_DATA (NEW) sql30:  $sql30");
        $DebugTxt = "RSYSTEM_MOB_ACTIVATION_DATA  (NEW)  #######  sql30:  $sql30";
        send_debug_syslogFromNonSession($DebugTxt);
        
        $conn->query($sql30);
        $newLicId = $conn->insert_id;
        
        $sql40 = "INSERT INTO licencelog (dttm,reason,appkey,fk_licences,remarks,prevactvkey) VALUES ('$currDttm','NEW MOBILE ACTIVATION','$DevKEY','$newLicId','MobApp $DevSN $DevKEY','$DevActvKEY')";
        
        // send_debug_syslogFromNonSession("RSYSTEM_MOB_ACTIVATION_DATA  sql40:  $sql40");
        
        $conn->query($sql40);
        
        
        $sql02 = "SELECT `param`,`value` FROM generalparams WHERE `param` = 'CUSTOMER';";
        $rs02 = $conn->query($sql02);
        while ($row02 = $rs02->fetch_array(MYSQLI_NUM)) {
            $ReplyArr[0][0][1] = $row02[1];
        }
        $rs02->free();
        
        //$ReplyArr[0][1][1]  = $Val_Sn;
        
        $sql02 = "SELECT 'ACTIVKEY',`activationkey` FROM licences WHERE `serialnum` = '$Val_Sn';";
        $rs02 = $conn->query($sql02);
        while ($row02 = $rs02->fetch_array(MYSQLI_NUM)) {
            $ReplyArr[0][2][1] = $row02[1];
        }
        $rs02->free();
        
        //$ReplyArr[0][3][1] = $Val_LimitDt;
        
        $ReplyArr[0][4][1] = "0";   //isdemo
        
        
        
    }//end if serial num exists=0
    
    
    
    
    
    
    
    
    // IF SerialNum EXISTS AND DEVICE KEY IS THE SAME______________________________________________________________________
    
    if($SerialNumExists==1 && $SerialNumIsValid=="1" && $isMobileSN=="1" && $currMobLicences<=$Val_MaxMobLicences && $SerialNumExistsAPPKEY==$DevKEY ){
        
        if($DebugON=="1"){
            $DebugTxt = "If Case 02   ";
            // send_debug_syslogFromNonSession($DebugTxt);
            //error_log($DebugTxt,1);
            
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        
        
        $newLicId = "-1";
        $currLimitDttm = "2020-01-01 00:00:00";
        
        
        $sql30 = "SELECT id,`name`,`dttm`,limitdttm FROM licences WHERE serialnum='$DevSN'  AND isactive='1' ORDER BY id DESC LIMIT 1";
        
        // $DebugTxt = "RSYSTEM_MOB_ACTIVATION_DATA EXISTS!!!!   #####  sql30:  $sql30";
        // send_debug_syslogFromNonSession($DebugTxt);
        // error_log($DebugTxt,1);
        
        
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $newLicId = $row30[0];
            $currLimitDttm = $row30[3];
        }
        $rs30->free();
        
        // $myActivationKEY = generateNewKEYforApp();
        
        
        
        $sql32 = "UPDATE licences SET currkey='$DevKEY' WHERE id=$newLicId AND currkey!='$DevKEY' AND id>1";
        $conn->query($sql32);
        
        
        $sql40 = "INSERT INTO licencelog (dttm,reason,appkey,fk_licences,remarks,prevactvkey) VALUES ('$currDttm','EXISTING MOBILE ACTIVATION','$DevKEY','$newLicId','MobApp $DevSN $DevKEY','$DevActvKEY')";
        $conn->query($sql40);
        
        if($newLicId!="-1"){
            $sql42 = "DELETE FROM licences WHERE serialnum='$DevSN' AND id!='$newLicId' AND id>1";
            $conn->query($sql42);
        }
        
        
        $sql02 = "SELECT `param`,`value` FROM generalparams WHERE `param` = 'CUSTOMER';";
        $rs02 = $conn->query($sql02);
        while ($row02 = $rs02->fetch_array(MYSQLI_NUM)) {
            $ReplyArr[0][0][1] = $row02[1];
        }
        $rs02->free();
        
        
        
        $ReplyArr[0][1][1]  = $DevSN;
        
        
        $sql02 = "SELECT 'ACTIVKEY',`activationkey` FROM licences WHERE id=$newLicId ";
        $rs02 = $conn->query($sql02);
        while ($row02 = $rs02->fetch_array(MYSQLI_NUM)) {
            if($newLicId!="-1"){
                $ReplyArr[0][2][1] = $row02[1];
            }else{
                $ReplyArr[0][2][1] = "NONE";
            }
        }
        $rs02->free();
        
        
        
        $sql03 = "SELECT 'LIMITDTTM',`limitdttm` FROM licences WHERE id=$newLicId ";
        $rs03 = $conn->query($sql03);
        while ($row03 = $rs03->fetch_array(MYSQLI_NUM)) {
            if($newLicId!="-1"){
                $ReplyArr[0][3][1] = $row03[1];
            }else{
                $ReplyArr[0][3][1] = "2020-01-01 00:00:00";
            }
        }
        $rs03->free();
        
        
        
        
        /*
         if($newLicId!="-1"){
         $ReplyArr[0][3][1] = $currLimitDttm;
         }
         */
        
        
        $ReplyArr[0][4][1] = "0";   //isdemo
        
    }//end if serial num exists=1 anddevice is the same
    
    
    
    
    
    
    
    // IF SerialNum EXISTS AND DEVICE KEY IS A NEW ONE ___________________________________________________________________
    
    if($SerialNumExists==1 && $SerialNumIsValid=="1" && $isMobileSN=="1" && $currMobLicences<=$Val_MaxMobLicences && $SerialNumExistsAPPKEY!=$DevKEY ){
        
        if($DebugON=="1"){
            $DebugTxt = "If Case 03   ";
            // send_debug_syslogFromNonSession($DebugTxt);
            //error_log($DebugTxt,1);
            
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($sql_debug);
        }
        
        
        
        
        $myActivationKEY = "NONE";
        
        
        $newLicId = "-1";
        $currLimitDttm = "2020-01-01 00:00:00";
        
        
        $sql30 = "SELECT id,`name`,`dttm`,limitdttm FROM licences WHERE serialnum='$DevSN'  AND isactive='1' ORDER BY id DESC LIMIT 1";
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $newLicId = $row30[0];
            $currLimitDttm = $row30[3];
        }
        $rs30->free();
        
        
        $sql32 = "UPDATE licences SET currkey='$DevKEY',activationkey='NONE', limitdttm='$currLimitDttm' WHERE id=$newLicId  AND id>1";
        $conn->query($sql32);
        
        
        $sql40 = "INSERT INTO licencelog (dttm,reason,appkey,fk_licences,remarks,prevactvkey) VALUES ('$currDttm','CHANGED DEVICE MOBILE ACTIVATION','$DevKEY','$newLicId','MobApp $DevSN $DevKEY','$DevActvKEY')";
        $conn->query($sql40);
        
        
        if($newLicId!="-1"){
            $sql42 = "DELETE FROM licences WHERE serialnum='$DevSN' AND id!='$newLicId' AND id>1";
            $conn->query($sql42);
        }
        
        
        $sql02 = "SELECT `param`,`value` FROM generalparams WHERE `param` = 'CUSTOMER';";
        $rs02 = $conn->query($sql02);
        while ($row02 = $rs02->fetch_array(MYSQLI_NUM)) {
            $ReplyArr[0][0][1] = $row02[1];
        }
        $rs02->free();
        
        
        
        $ReplyArr[0][1][1]  = $DevSN;
        $ReplyArr[0][2][1] = "NONE";
        $ReplyArr[0][3][1] = "2020-01-01 00:00:00";
        $ReplyArr[0][4][1] = "0";   //isdemo
        
    }//end if serial num exists=1 anddevice is the same
    
    
    
    /*
     *  $ReplyArr[1] = array();
    $ReplyArr[1][0] = array();
    $ReplyArr[1][0][0] = "1";
    $ReplyArr[1][0][1] = "TESTPRINTER";
     */
    
    $ReplyArr[1] = array();
    $sql30 = "SELECT id,`name` FROM printers WHERE id>1 AND is_parast=0 AND fk_printertypes=2";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($ReplyArr[1], $row30);
    }
    $rs30->free();
    
    
    
    
    
    
    $conn->close();
    $DebugON = "0";
    
    echo json_encode($ReplyArr);
    
}











if($ok=='0'){
    $resultArr =  array();
    $resultArr[0] = "NO DATA";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}



?>