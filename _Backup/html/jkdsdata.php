<?php



session_start();

$ok=0;
$lifetime=18000;

setcookie(session_name(),session_id(),time()+$lifetime);

if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
    $currCustomerId = $_SESSION['cust_id'];
    $ok=1;
}



require ("RSfunctions.php");

$DebugON = "0";
$ok=0;


$mypost = file_get_contents('php://input');
$MyJData = json_decode(stripslashes($mypost));
$inDataArrSize = sizeof($MyJData);




if(isset($_POST["param"]) ) {
    $param = $_POST["param"];
    $DevSN = $_POST["devsn"];
    $DevMAC = $_POST["devmac"];
    $DevPswd = $_POST["pswd"];
    $ok=1;
}



if( !isset($_POST["param"]) && $inDataArrSize>0){
    
    $OriginFromAndroid = 1;
    $inParamsArr[0] = array();
    $inParamsArr[1] = array();
    $inParamsArr[2] = array();
    $inParamsArr[3] = array();
    $inParamsArr[4] = array();
    $inParamsArr[5] = array();
    
    //******************************
    $currKey="-1";
    $prevKey="-1";
    
    
    
    
    foreach($MyJData as $MyRec) {
        $thisKey = $MyRec->lnkey;
        $thisNumOfFields = $MyRec->ArrSize;
        
        
        if($thisKey=="0"){
            $currKey="0";
            $param = $MyRec->param;
            $DevSN = $MyRec->devsn;
            $DevKEY = $MyRec->devkey;
            $DevPswd = $MyRec->pswd;
            $DevActvKEY = $MyRec->actvkey;
            $DevKprinterId = $MyRec->devkprinterid;
            $DevLastPrJobID = $MyRec->devlastjobid;
            $prevKey=$currKey;
            $ok=1;
            
            
            
            
            
        }
        
        
        if($thisKey=="1"){
            $currKey="1";
            $inRecord = array();
            for ($i=0; $i< intval($thisNumOfFields); $i++){
                $RecordLabel = "x".$i;
                $inRecord[$i] =   $MyRec->$RecordLabel;
                
            }
            $prevKey=$currKey;
            array_push($inParamsArr[0],$inRecord);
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
            array_push($inParamsArr[1],$inRecord);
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
            array_push($inParamsArr[2],$inRecord);
            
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
            array_push($inParamsArr[3],$inRecord);
        }
        
        
        
        if($thisKey=="5"){
            $currKey="5";
            $inRecord = array();
            $inRecord[0] = $MyRec->x0;
            $inRecord[1] = $MyRec->x1;
            $inRecord[2] = $MyRec->x2;
            $inRecord[3] = $MyRec->x3;
            $prevKey=$currKey;
            array_push($inParamsArr[4],$inRecord);
        }
    }
    
    
    // $checkArr =array();
    // $checkArr = checkIfDeviceIsAllowed($DevSN, $DevKEY, $DevActvKEY , $DevPswd );
    // $ok = $checkArr[0];
    
    if($DebugON=="1"){
        $DebugText = "jKDSData BEGIN   ** param:$param   ok:$ok  DevSN:$DevSN DevKEY:$DevKEY    ";
        send_debug_toMySqlDb($DebugText);
    }
    
    
    
    
}



if(isset($_GET["debugParam"]) ) {
    $param = $_GET["debugParam"];
    // $param = "TLOG_INIT_SYNC";
    $DevSN = "RKDS-0000000000";
    $DevKEY = "RKDS-0000000000";
    $DevPswd = "1234";
    $DevActvKEY = "RKDS-0000000000";
    $DevKprinterId = "-1";
    
    
    $DevSN = "TLGF-8312581360";
    $DevKEY = "AEUG28UXAY61FZHH4190";
    $DevActvKEY = "WKBP67KCZR51SJKQ4352";
    $DevKprinterId = "4";
    $DevLastPrJobID="0";
    $ok=1;
}












if ($ok == 1 && $param == "RKDS_SYNCDOWN_DATA"){     //Sync Data Down To Andoid App
    
    
    $DebugText = "RKDS_SYNCDOWN_DATA     GO!============================";
    //send_debug_syslogFromNonSession($DebugText);
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $YesterdayDttm  = getDateMinus24Hours($currDttm);
    
    
    $DebugTxt = "########  RKDS_SYNCDOWN_DATA  DevSN:$DevSN    DevKEY:$DevKEY   DevActvKEY:$DevActvKEY";
    
    if($DebugON=="1"){
        $DebugTxt = "########  RKDS_SYNCDOWN_DATA  DevSN:$DevSN    DevKEY:$DevKEY   DevActvKEY:$DevActvKEY";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    $ThisDeviceIsAccepted = "0";
    $ThisDeviceIsAcceptedID = "-1";
    $sql05 = "SELECT id,`name` FROM licences WHERE serialnum='$DevSN' AND currkey='$DevKEY' AND activationkey='$DevActvKEY' AND limitdttm>='$currDttm' AND activationkey!='NONE'";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $ThisDeviceIsAccepted = "1";
        $ThisDeviceIsAcceptedID = $row05[0];
    }
    $rs05->free();
    
    
    
    
    //TO BE FIXED TEST ONLY!!!!!!!
    $ThisDeviceIsAccepted = "1";
    
    
    /*
     *
     $DebugTxt = "########  TLOG_INIT_SYNC  DevSN:$DevSN    DevKEY:$DevKEY   DevActvKEY:$DevActvKEY";
     send_debug_syslogFromNonSession($DebugTxt);
     
     
     $ThisDeviceIsAccepted = "0";
     $sql05 = "SELECT id,`name` FROM licences WHERE serialnum='$DevSN' AND currkey='$DevKEY' AND activationkey='$DevActvKEY' AND limitdttm<='$currDttm' AND activationkey!='NONE'";
     $rs05 = $conn->query($sql05);
     while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
     $ThisDeviceIsAccepted = "1";
     }
     $rs05->free();
     */
    
    
    
    
    
    
    
    $DevLastPrJobID = $conn->real_escape_string($DevLastPrJobID);
    $NEWDevLastPrJobID = "1";
    
    
    $PrintJobsIDsSTR = "(-1,";
    
    $PrintJobsArr = array();
    $sql10 = "SELECT id,dttm,fk_printers,isdone,id FROM printerjob WHERE id>$DevLastPrJobID AND dttm>='$YesterdayDttm' AND isdone=0 ORDER BY id LIMIT 200";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $PrintJobsArr, $row10);
        $NEWDevLastPrJobID = $row10[0];
        $PrintJobsIDsSTR .=  $row10[0].",";
    }
    $rs10->free();
    $PrintJobsIDsSTR .= "-2)";
    
    $PrLinesArr = array();
    $sql12 = "SELECT id,linetxt,feature,fk_printerjob,id  FROM printerjobline WHERE fk_printerjob IN  $PrintJobsIDsSTR  ORDER BY id ";
   
    
    
    if($DebugON=="1"){
        $DebugTxt = "jkdsdata  sql12:$sql12";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    $rs12 = $conn->query($sql12);
    
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push( $PrLinesArr, $row12);
    }
    $rs12->free();
    
 
    
    //----------------------------------------------------------
    
    $genParamsArr = array();
    
    $sql02 = "SELECT `param`,`value` FROM generalparams WHERE `param` = 'CUSTOMER';";
    $rs02 = $conn->query($sql02);
    while ($row02 = $rs02->fetch_array(MYSQLI_NUM)) {
        array_push($genParamsArr, $row02);
    }
    $rs02->free();
    
    
    $DevActKeyArr = array("ACTIVKEY","RKDS-0000000000");
    $sql02 = "SELECT 'ACTIVKEY',`activationkey` FROM licences WHERE `serialnum` = '$DevSN';";
    $rs02 = $conn->query($sql02);
    while ($row02 = $rs02->fetch_array(MYSQLI_NUM)) {
        $DevActKeyArr =$row02;
    }
    $rs02->free();
    array_push($genParamsArr, $DevActKeyArr);
    
    $DelLimitDttmArr = array("LIMITDTTM","2020-01-01 00:00:00");
    $sql02 = "SELECT 'LIMITDTTM', DATE_ADD('$currDttm', INTERVAL 20 DAY)  FROM licences WHERE `serialnum` = '$DevSN' AND  limitdttm>'$currDttm' ";
    $rs02 = $conn->query($sql02);
    while ($row02 = $rs02->fetch_array(MYSQLI_NUM)) {
        $DelLimitDttmArr =$row02;
    }
    $rs02->free();
    array_push($genParamsArr, $DelLimitDttmArr);
    
    
    
    $DevLastPrJobIDArr = array("DEVLASTPRINTJOBID",$NEWDevLastPrJobID);
    array_push($genParamsArr, $DevLastPrJobIDArr);
    
    
    $conn->close();
    
    
    $resultArr =  array();
    $resultArr[0] = array();
    $resultArr[1] = array();
    $resultArr[2] = array();
    //$resultArr[3] = array();
    
    
    if($ThisDeviceIsAccepted == "1"){
        $resultArr[0] = $PrintJobsArr;
        $resultArr[1] = $PrLinesArr;
        $resultArr[2] = $genParamsArr;
    }
    
    echo json_encode($resultArr);
    
}




















//**********************************************************************************************************




if ($ok == 1 && $param == "RKDS_INIT_SYNC"){     //INIT Sync Data Down To Andoid App
    
    
    $DebugText = "RKDS_INITSYNC_DATA     GO!============================";
    //send_debug_syslogFromNonSession($DebugText);
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $YesterdayDttm  = getDateMinus24Hours($currDttm);
    
    
    $DebugTxt = "########  RKDS_INITSYNC_DATA  DevSN:$DevSN    DevKEY:$DevKEY   DevActvKEY:$DevActvKEY";
    
    if($DebugON=="1"){
        $DebugTxt = "########  RKDS_INITSYNC_DATA  DevSN:$DevSN    DevKEY:$DevKEY   DevActvKEY:$DevActvKEY";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    $ThisDeviceIsAccepted = "0";
    $ThisDeviceIsAcceptedID = "-1";
    $sql05 = "SELECT id,`name` FROM licences WHERE serialnum='$DevSN' AND currkey='$DevKEY' AND activationkey='$DevActvKEY' AND limitdttm>='$currDttm' AND activationkey!='NONE'";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $ThisDeviceIsAccepted = "1";
        $ThisDeviceIsAcceptedID = $row05[0];
    }
    $rs05->free();
    
    
    
    
    //TO BE FIXED TEST ONLY!!!!!!!
    $ThisDeviceIsAccepted = "1";
    
    
    
    
    $userArr = array();
    $sql10 = "SELECT id,`name`,uname,pswd,'8' FROM waiters WHERE isactive=1 AND tomobiles=1 AND id>1"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $userArr, $row10);
    }
    $rs10->free();
    
    
    
    $kprintersArr = array();
    $sql10 = "SELECT id,`name` FROM printers WHERE isactive=1 AND is_parast=0 AND id>1"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $kprintersArr, $row10);
    }
    $rs10->free();
    
    
    //----------------------------------------------------------
    
    $genParamsArr = array();
    
    $sql02 = "SELECT `param`,`value` FROM generalparams WHERE `param` = 'CUSTOMER';";
    $rs02 = $conn->query($sql02);
    while ($row02 = $rs02->fetch_array(MYSQLI_NUM)) {
        array_push($genParamsArr, $row02);
    }
    $rs02->free();
    
    
    if($DevSN!="RKDS-0248163264"){
        $DevActKeyArr = array("ACTIVKEY","RKDS-0000000000");
        $sql02 = "SELECT 'ACTIVKEY',`activationkey` FROM licences WHERE `serialnum` = '$DevSN';";
        $rs02 = $conn->query($sql02);
        while ($row02 = $rs02->fetch_array(MYSQLI_NUM)) {
            $DevActKeyArr =$row02;
        }
        $rs02->free();
        array_push($genParamsArr, $DevActKeyArr);
    }
   
    
    
    
    $DelLimitDttmArr = array("LIMITDTTM","2020-01-01 00:00:00");
    $sql02 = "SELECT 'LIMITDTTM', DATE_ADD('$currDttm', INTERVAL 20 DAY)  FROM licences WHERE `serialnum` = '$DevSN' AND  limitdttm>'$currDttm' ";
    $rs02 = $conn->query($sql02);
    while ($row02 = $rs02->fetch_array(MYSQLI_NUM)) {
        $DelLimitDttmArr =$row02;
    }
    $rs02->free();
    
    
    if($DevSN=="RKDS-0248163264"){$DelLimitDttmArr[1] = getCurrentMysqlDateTimePlus24Hours();}
    array_push($genParamsArr, $DelLimitDttmArr);
    
  
    
    $conn->close();
    
    
    $resultArr =  array();
    $resultArr[0] = array();
    $resultArr[1] = array();
    $resultArr[2] = array();
    //$resultArr[3] = array();
    
    
    if($ThisDeviceIsAccepted == "1"){
        $resultArr[0] = $userArr;
        $resultArr[1] = $kprintersArr;
        $resultArr[2] = $genParamsArr;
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




