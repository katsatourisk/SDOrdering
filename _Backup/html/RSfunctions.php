<?php
//session_start();

require ("0-DbConn.php");
//require('syslog.php');


$RSDebugON="0";
$FuncDebugOn = "0";
$DEBUG_ON_log="0";


require_once("RSF_GoMakeParastatiko.php");
require_once("RSF_GoFinalParastatiko.php");
require_once("RSF_GoDeliveryParastatiko.php");
require_once("RSF_GoMakePistAkyrOnOpenAccounts.php");
require_once("RSF_GoMakeAkyrotikoOnIssuedParast.php");
require_once("RSF_TimologioApoApodeixiLianikis.php");
require_once("RSF_MyData.php");
require_once("RSF_GoFinalParastZeroVal.php");
require_once("RSF_GoMakeAkyrotikoOnDeltPar.php");
require_once("RSF_GoMakeEcrPartialFinalPar.php");






function CheckIfMainSNFirstPartIsValid($inSN){
    $result = "0";
    $FirstPart = mb_substr($inSN,0,4);
    if($FirstPart=="RSTW"){ $result = "1";}
    return $result;
}



function CheckIfMobilesSNFirstPartIsValid($inSN){
    $result = "0";
    $FirstPart = mb_substr($inSN,0,4);
    if($FirstPart=="RSTM"){ $result = "1";}
    if($FirstPart=="RSKD"){ $result = "1";}
    return $result;
}


// /$DB_ARRAY = Array ($DB_HOST, $DB_NAME, $DB_USERNAME, $DB_PSWD );


function CheckUserFromDB($tryusername,$trypassword){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $sql2 = "DELETE FROM `temp`";
    $conn->query($sql2);
    
    $sql2 = "DELETE FROM `devlog`";
    $conn->query($sql2);
    
    
    $ResultArray = array();
    $ResultArray[0]="1";       //id
    $ResultArray[1]="Demo";    //name
    $ResultArray[2]="0";        //level
    $ResultArray[3] =  "0.0.0.0";
    $ResultArray[4] =  "-1";   //sessionid
    $ResultArray[5] =  "0";   //LiteEdition 
    $ResultArray[6] =  "0";   //VOID ENABLED
    $ResultArray[7] =  "0.0.0.0"; //MASTERSRVURL
    $ResultArray[8] =  "0.0.0.0";  //SUBSHOP URL
    $ResultArray[9] =  "10";   //$FUTUREORDERPREPARETIME
    $ResultArray[10] =  "0";   //SUPERADMIN_FEATURE
    $ResultArray[11] =  "0";   //SUPERADMIN_ACTIVATED
    $ResultArray[12] =  "0";   //AUTO_LOGIN
    $ResultArray[13] =  "NONE";   //AUTO_LOGIN_USERNAME
    $ResultArray[14] =  "NONE";   //AUTO_LOGIN_PSWD
    $ResultArray[15] =  "theeme_normal";   //  RSystem Theeme
    $ResultArray[16] =  "0";   // TAMEIAKH_CONNECTED
    $ResultArray[17] =  "1";   // PAROXOS ID NONE
    $ResultArray[18] =  "1";   // TAMEIAKH_MAT
    
    
    
    $tryusername = $conn->real_escape_string($tryusername);
    $trypassword = $conn->real_escape_string($trypassword);
    $sql10 = "SELECT `id`,`name`, `ulevel`  FROM users WHERE uname='$tryusername' AND pswd='$trypassword' AND isactive='1'";
    $rs10 = $conn->query($sql10);
    //echo '<script language="JavaScript">window.alert("sql:'.$sql.'        pswd'.$trypassword.'");</script>';
    while ($newarray = $rs10->fetch_array(MYSQLI_NUM)) {
        $ResultArray[0] =  $newarray[0];
        $ResultArray[1] =  $newarray[1];
        $ResultArray[2] =  $newarray[2];
        /*
        $ResultArray[3] =  "0.0.0.0";
        $ResultArray[4] =  "-1";
        $ResultArray[5] =  "0";
        $ResultArray[6] =  "0";
        $ResultArray[7] =  "0.0.0.0"; //MASTERSRVURL
        $ResultArray[8] =  "0.0.0.0"; //SUBSHOP URL
        $ResultArray[10] =  "0";   //SUPERADMIN_FEATURE
        $ResultArray[11] =  "0";   //SUPERADMIN_ACTIVATED
        */
    }
    $rs10->free();
    
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='LITE_EDITION'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ResultArray[5] = $row100[1];     }
    $rs100->free();
    if($ResultArray[2]=="90"){ $ResultArray[5] ="0";}
    
    
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='VOIDENABLED'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ResultArray[6] = $row100[1];     }
    $rs100->free();
    
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='POSOFFLINE_MASTERURL'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ResultArray[7] = $row100[1];     }
    $rs100->free();
    
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUBSHOP_URLS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ResultArray[8] = $row100[1];     }
    $rs100->free();
    
    $sql102 = "SELECT id,`value` FROM generalparams WHERE `param`='FUTUREORDER_PREPARETIME'";
    $rs102 = $conn->query($sql102);
    while ($row102 = $rs102->fetch_array(MYSQLI_NUM)) {     $ResultArray[9] = $row102[1];      }
    $rs102->free();
    
    $sql103 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_FEATURE'";
    $rs103 = $conn->query($sql103);
    while ($row103 = $rs103->fetch_array(MYSQLI_NUM)) {     $ResultArray[10] = $row103[1];      }
    $rs103->free();
    
    
    $sql104 = "SELECT id,`value` FROM generalparams WHERE `param`='SUPERADMIN_ACTIVATED'";
    $rs104 = $conn->query($sql104);
    while ($row104 = $rs104->fetch_array(MYSQLI_NUM)) {     $ResultArray[11] = $row104[1];      }
    $rs104->free();
    
    
    $sql108 = "SELECT id,`value` FROM generalparams WHERE `param`='AUTO_LOGIN'";
    $rs108 = $conn->query($sql108);
    while ($row108 = $rs108->fetch_array(MYSQLI_NUM)) {     $ResultArray[12] = $row108[1];      }
    $rs108->free();
    
    $sql109 = "SELECT id,`value` FROM generalparams WHERE `param`='AUTOLOGIN_USER'";
    $rs109 = $conn->query($sql109);
    while ($row109 = $rs109->fetch_array(MYSQLI_NUM)) {     $ResultArray[13] = $row109[1];      }
    $rs109->free();
    
    $sql110 = "SELECT id,`value` FROM generalparams WHERE `param`='AUTOLOGIN_PSWD'";
    $rs110 = $conn->query($sql110);
    while ($row110 = $rs110->fetch_array(MYSQLI_NUM)) {     $ResultArray[14] = $row110[1];      }
    $rs110->free();
    
    $sql111 = "SELECT id,`value` FROM generalparams WHERE `param`='HIGHCONTRAST_THEEME'";
    $rs111 = $conn->query($sql111);
    while ($row111 = $rs111->fetch_array(MYSQLI_NUM)) {  
            $currResult = $row111[1];   
            if($currResult=="1"){ $ResultArray[15] = "theeme_highcontrast";}
    
     }
    $rs111->free();
    
    $sql112 = "SELECT id,`value` FROM generalparams WHERE `param`='TAMEIAKH_CONNECTED'";
    $rs112 = $conn->query($sql112);
    while ($row112 = $rs112->fetch_array(MYSQLI_NUM)) {
        $ResultArray[16] = $row112[1]; 
    }
    $rs112->free();
    
    
    
    
    $sql114 = "SELECT id,`value` FROM generalparams WHERE `param`='ISR_PAROXOS'";
    $rs114 = $conn->query($sql114);
    while ($row114 = $rs114->fetch_array(MYSQLI_NUM)) {
        $ResultArray[17] = $row114[1]; 
        
    }
    $rs114->free();
    
    
    $sql115 = "SELECT id,`value` FROM generalparams WHERE `param`='TAMEIAKH_MAT'";
    $rs115 = $conn->query($sql115);
    while ($row115 = $rs115->fetch_array(MYSQLI_NUM)) {
        $ResultArray[18] = $row115[1];
        
    }
    $rs115->free();
    
    
    
    //GLOBALS------------
    
    //$LogSrv_HOSTNAME = $GLOBALS['LogSrvHost'];
    //$LogSrv_PORT =  $GLOBALS['LogSrvPort'];
    
    
   //$GLOBALS['LogSrvHost'] = "0.0.0.0";
    $sql105 = "SELECT id,`value` FROM generalparams WHERE `param`='LOGSERVER_HOST'";
    $rs105 = $conn->query($sql105);
    while ($row105 = $rs105->fetch_array(MYSQLI_NUM)) {   $_SESSION['LogSrvHost'] = $row105[1];     }
    $rs105->free();
    
    //$GLOBALS['LogSrvPort'] = "514";
    $sql106 = "SELECT id,`value` FROM generalparams WHERE `param`='LOGSERVER_PORT'";
    $rs106 = $conn->query($sql106);
    while ($row106 = $rs106->fetch_array(MYSQLI_NUM)) {   $_SESSION['LogSrvPort'] = $row106[1];     }
    $rs106->free();
    
    
    
    
    
    
    /*
     * $LogSrvHost= "0.0.0.0";
       $LogSrvPort="514";
     */
  
    
    
    /*
    $myDebugStr = "GLOBALS are:    ".$GLOBALS['LogSrvHost']."   ".    $GLOBALS['LogSrvPort']    ;
    $myDebugData = $conn->real_escape_string($myDebugStr);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
       */
    
    
    $conn->close();
    return $ResultArray;
}





function regainuserdatabase($currentusrid){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    $ResultArray = array();
    
    //$tryusername = $conn->real_escape_string($tryusername);
    //$trypassword = $conn->real_escape_string($trypassword);
    
    
    $ResultArray = array();
    $ResultArray[0]="1";       //id
    $ResultArray[1]="Demo";    //name
    $ResultArray[2]="0";        //level
    $ResultArray[3] =  "0.0.0.0";
    $ResultArray[4] =  "-1";   //sessionid
    $ResultArray[5] =  "0";   //LiteEdition 
    $ResultArray[6] =  "0";   //VOID ENABLED
    $ResultArray[7] =  "0.0.0.0";   //MASTER SERVER IF ANY
    $ResultArray[8] =  "0.0.0.0";   //SUB SERVER IF ANY
    $ResultArray[9] =  "10";
    
    
    $sql = "SELECT  `id`,`name`, `ulevel`  FROM users WHERE id='$currentusrid' AND isactive='1';";
    //echo '<script language="JavaScript">window.alert("sql:'.$sql.'");</script>';
    $rs = $conn->query($sql);
    while ($newarray = $rs->fetch_array(MYSQLI_NUM)) {
        $ResultArray[0] =  $newarray[0];
        $ResultArray[1] =  $newarray[1];
        $ResultArray[2] =  $newarray[2];
        $ResultArray[3] =  "0.0.0.0";
        $ResultArray[4] =  "-1";
        $ResultArray[5] =  "15";
        $ResultArray[6] =  "0";
    }
    $rs->free();
    
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='LITE_EDITION'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ResultArray[5] = $row100[1];     }
    $rs100->free();
    if($ResultArray[2]=="90"){ $ResultArray[5] ="0";}
    
    
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='VOIDENABLED'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ResultArray[6] = $row100[1];     }
    $rs100->free();
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='POSOFFLINE_MASTERURL'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ResultArray[7] = $row100[1];     }
    $rs100->free();
    
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='SUBSHOP_URLS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ResultArray[8] = $row100[1];     }
    $rs100->free();
    
    
    $sql102 = "SELECT id,`value` FROM generalparams WHERE `param`='FUTUREORDER_PREPARETIME'";
    $rs102 = $conn->query($sql102);
    while ($row102 = $rs102->fetch_array(MYSQLI_NUM)) {     $ResultArray[9] = $row102[1];      }
    $rs102->free();
    
    
    $currDttm = getCurrentMysqlDateTime();
    $YesterdayDttm = getDateMinus24Hours($currDttm);
    $sql900 = "DELETE FROM comlog WHERE dttm<'$YesterdayDttm'";
    $conn->query($sql900);
    
    
    
    $conn->close();
    return $ResultArray;
}











function validate_Fix_Input($myInput){
    $result = "none";
    if (strlen($myInput)==0) {
        $myInput = "none";
    }
    if (strlen($myInput)> 30) {
        $myInput = substr($myInput, 0, 29);
    }
    $myInput= rtrim($myInput);
    $myInput= ltrim($myInput);
    $dangerous = array("'", "\"", ";", "=", "http", "/","<",">", "\\");
    $result = str_replace($dangerous, "_", $myInput);
    $dangerous2 = array(",");
    $result = str_replace($dangerous2, ".", $result);
    return $result;
}





//        $newFKId = getNewFKId($oldFKId,"4",$ItemGroupsARR);


function getNewFKId($inOldId,$inNewIdRecIdx,$inSearchArr){
    $newFKid = "-1";
    
    $ArrSize = sizeof($inSearchArr);
    $i=0;
    while ($i<$ArrSize) {
        if ($inOldId == $inSearchArr[$i][0]) {
            $newFKid = $inSearchArr[$i][$inNewIdRecIdx];
            break;  
        }
       $i++;
    }
    return $newFKid;
}










function getCurrentMysqlDateTime(){
    $unixDtm = time();
    $mysqldtm = date('Y-m-d H:i:s',$unixDtm);
    return $mysqldtm;
}



function getCurrentMysqlDateTimeUTC(){
    $utcNow = new DateTime("now", new DateTimeZone("UTC"));
    $mysqlUtcDatetime = $utcNow->format("Y-m-d H:i:s");
    return $mysqlUtcDatetime;
}




function convertGreeklMysqlDateTimeToUTC($inDatetime){
    $localTimezone = new DateTimeZone("Europe/Athens");
    $dt = new DateTime($inDatetime, $localTimezone);
    $dt->setTimezone(new DateTimeZone("UTC"));
    $utcDatetime = $dt->format("Y-m-d H:i:s");
    return $utcDatetime;
}


function convertUTCMysqlDateTimeToGreek($inDatetime){
    $dt = new DateTime($inDatetime, new DateTimeZone("UTC"));
    $dt->setTimezone(new DateTimeZone("Europe/Athens"));
    $localDatetime = $dt->format("Y-m-d H:i:s");
    return $localDatetime;
}
    





/*
 * 

function getDatePlus24Hours($inDate){
    $inPhpDt = new DateTime( $inDate );
    $inPhpDtPlus24h = $inPhpDt->modify( '+1 day' );
    $outPhpDt = $inPhpDtPlus24h->format('Y-m-d H:i:s');
    return $outPhpDt;
    
}

 */



function getCurrentMysqlDateTimePlus24Hours(){
    
    $currDttm = getCurrentMysqlDateTime();
    $datetime = new DateTime($currDttm);
    $datetime->modify('+1 day');
    $new_time =  $datetime->format('Y-m-d H:i:s');
  
    return $new_time;
}





function getTodayBeginDttm(){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    $ResultArray = array();
    
    $unixDtm = time();
    $currMysqlDttm = date('Y-m-d H:i:s',$unixDtm);
    // "0000-00-00 00:00:00"
    //
    $currY = substr($currMysqlDttm,0,4);
    $currM = substr($currMysqlDttm,5,2);
    $currD = substr($currMysqlDttm,8,2);
    $currh = substr($currMysqlDttm,11,2);
    $currm = substr($currMysqlDttm,14,2);
    $currs = substr($currMysqlDttm,17,2);
    
    $SetDayBeginTime = "05:00:00";
    $sql10 = "SELECT id,`value` FROM generalparams WHERE `param`='DAY_BEGIN_TIME';";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $SetDayBeginTime = $row10[1];
    }
    $rs10->free();
    $seth = substr($SetDayBeginTime,0,2);
    $setm = substr($SetDayBeginTime,3,2);
    $sets = substr($SetDayBeginTime,6,2);
    
    $isAfterMidnight = 0;
    $secCurr = intval($currh)*3600+	 intval($currm)*60+ intval($currs) ;
    $secSet =  intval($seth)*3600+	 intval($setm)*60+ intval($sets) ;
    if($secCurr<=$secSet){ $isAfterMidnight = 1; }
    
    $TempDttmString = $currY ."-". $currM ."-". $currD ." ". $seth .":". $setm .":". $sets ;
    $tempUnixDttm = strtotime($TempDttmString);
    if($isAfterMidnight==1){$tempUnixDttm = $tempUnixDttm - 86400;}
    
    $NewDayBeginMysqlDttm = date('Y-m-d H:i:s',$tempUnixDttm);
    return $NewDayBeginMysqlDttm;
}




function getBeginDttmOfDate_NOMIDNIGHT($inDate){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $SetDayBeginTime = "05:00:00";
    $sql10 = "SELECT id,`value` FROM generalparams WHERE `param`='DAY_BEGIN_TIME';";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $SetDayBeginTime = $row10[1];
    }
    $rs10->free();
    
    $NewDayBeginMysqlDttm = $inDate." ".$SetDayBeginTime;
    
    return $NewDayBeginMysqlDttm;
    
}
    





function getBeginDttmOfDate($inDate){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    $ResultArray = array();
    
    $inDate = $inDate." 12:00:00  00:00:00";
    // $inDate = "2019-05-18 00:00:00"
   
    $currY = substr($inDate,0,4);
    $currM = substr($inDate,5,2);
    $currD = substr($inDate,8,2);
    $currh = substr($inDate,11,2);
    $currm = substr($inDate,14,2);
    $currs = substr($inDate,17,2);
    
    $SetDayBeginTime = "05:00:00";
    $sql10 = "SELECT id,`value` FROM generalparams WHERE `param`='DAY_BEGIN_TIME';";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $SetDayBeginTime = $row10[1];
    }
    $rs10->free();
    $seth = substr($SetDayBeginTime,0,2);
    $setm = substr($SetDayBeginTime,3,2);
    $sets = substr($SetDayBeginTime,6,2);
    
    $isAfterMidnight = 0;
    $secCurr = intval($currh)*3600+	 intval($currm)*60+ intval($currs) ;
    $secSet =  intval($seth)*3600+	 intval($setm)*60+ intval($sets) ;
    if($secCurr<=$secSet){ $isAfterMidnight = 1; }
    
    $TempDttmString = $currY ."-". $currM ."-". $currD ." ". $seth .":". $setm .":". $sets ;
    $tempUnixDttm = strtotime($TempDttmString);
    
    $tempUnixDttm = $tempUnixDttm -86400;
    
    
    if($isAfterMidnight==0){
        $tempUnixDttm = $tempUnixDttm +86400;
    }else{
        $tempUnixDttm = $tempUnixDttm ;
    }
   
    $NewDayBeginMysqlDttm = date('Y-m-d H:i:s',$tempUnixDttm);

    return $NewDayBeginMysqlDttm;
}























function getDatePlus24Hours($inDate){
    $inPhpDt = new DateTime( $inDate );
    $inPhpDtPlus24h = $inPhpDt->modify( '+1 day' );
    $outPhpDt = $inPhpDtPlus24h->format('Y-m-d H:i:s');
    return $outPhpDt;
    
}






function getDateMinus24Hours($inDate){
    $inPhpDt = new DateTime( $inDate );
    $inPhpDtMinus24h = $inPhpDt->modify( '-1 day' );
    $outPhpDt = $inPhpDtMinus24h->format('Y-m-d H:i:s');
    return $outPhpDt;
    
}


function getEAFDSSDate($inDate){
    $icsdtm = substr($inDate,0,4);
    $icsdtm.= substr($inDate,5,2);
    $icsdtm.= substr($inDate,8,2);
    $icsdtm.= substr($inDate,11,2);
    $icsdtm.= substr($inDate,14,2);
    return $icsdtm;
}


function getDatePlus15Days($inDate){
    $inPhpDt = new DateTime( $inDate );
    $inPhpDtPlus24h = $inPhpDt->modify( '+15 day' );
    $outPhpDt = $inPhpDtPlus24h->format('Y-m-d H:i:s');
    return $outPhpDt;
    
}



function convertMysqlToHumanDate($inDate){
    $mysqldtm = substr($inDate,8,2);
    $mysqldtm .="-";
    $mysqldtm .= substr($inDate,5,2);
    $mysqldtm .="-";
    $mysqldtm .= substr($inDate,0,4);
    return $mysqldtm;
}




function convertMysqlToHumanDDMMYY($inDtTm){
    $mysqldtm = substr($inDtTm,8,2);
    $mysqldtm .="-";
    $mysqldtm .= substr($inDtTm,5,2);
    $mysqldtm .="-";
    $mysqldtm .= substr($inDtTm,2,2);
    return $mysqldtm;
}






function convertMysqlToHumanDateTime($inDateTime){
    $mysqldtm = substr($inDateTime,8,2);
    $mysqldtm .="-";
    $mysqldtm .= substr($inDateTime,5,2);
    $mysqldtm .="-";
    $mysqldtm .= substr($inDateTime,0,4);
    $mysqldtm .=" ";
    $mysqldtm .= substr($inDateTime,11,2);
    $mysqldtm .=":";
    $mysqldtm .= substr($inDateTime,14,2);
    return $mysqldtm;
}



function createDateRangeArray($strDateFrom,$strDateTo){
    // takes two dates formatted as YYYY-MM-DD and creates an
    // inclusive array of the dates between the from and to dates.
    // could test validity of dates here but I'm already doing
    // that in the main script
    
    $aryRange=array();
    
    $iDateFrom=mktime(1,0,0,substr($strDateFrom,5,2),     substr($strDateFrom,8,2),substr($strDateFrom,0,4));
    $iDateTo=mktime(1,0,0,substr($strDateTo,5,2),     substr($strDateTo,8,2),substr($strDateTo,0,4));
    
    if ($iDateTo>=$iDateFrom)
    {
        array_push($aryRange,date('Y-m-d',$iDateFrom)); // first entry
        while ($iDateFrom<$iDateTo)
        {
            $iDateFrom+=86400; // add 24 hours
            array_push($aryRange,date('Y-m-d',$iDateFrom));
        }
    }
    return $aryRange;
}






function UTCTimeToLocalTime($time) {
    $resultDttm = $time;
    date_default_timezone_set('UTC');
    $new_date = new DateTime($time);
    $new_date->setTimeZone(new DateTimeZone('Europe/Athens'));
    $resultDttm =  $new_date->format("Y-m-d H:i:s");
    date_default_timezone_set('UTC');
    return $resultDttm;
}














function getrandomstring($inVal){
    $AcceptedChars=  array(1,2,3,4,5,6,7,8,9,a,b,c,d,e,f,g,h,j,k,m,n,p,q,r,s,t,u,v,w,x,y,z,A,B,C,D,E,F,G,H,J,K,L,M,N,P,Q,R,S,T,U,V,W,X,Y,Z);
    $AcceptedMiddleChars=  array(1,2,3,4,5,6,7,8,9,a,b,c,d,e,f,g,h,j,k,m,n,p,q,r,s,t,u,v,w,x,y,z,A,B,C,D,E,F,G,H,J,K,L,M,N,P,Q,R,S,T,U,V,W,X,Y,Z,_);
    // echo(rand(10,100))
    $AccLen= count($AcceptedChars);
    $AccMLen= count($AcceptedMiddleChars);
    $result = "";
    $myArrPos = rand(0, $AccLen);
    $result = $result . $AcceptedChars[$myArrPos];
    
    for ($n1=1 ; $n1<$inVal; $n1++){
        $myArrPos = rand(0, $AccMLen);
        $result = $result .  $AcceptedMiddleChars[$myArrPos];
    }
    $myArrPos = rand(0, $AccLen);
    $result = $result . $AcceptedChars[$myArrPos];
    return $result;
}



function encrypt($pure_string, $encryption_key) {
    $iv_size = mcrypt_get_iv_size(MCRYPT_BLOWFISH, MCRYPT_MODE_ECB);
    $iv = mcrypt_create_iv($iv_size, MCRYPT_RAND);
    $encrypted_string = mcrypt_encrypt(MCRYPT_BLOWFISH, $encryption_key, utf8_encode($pure_string), MCRYPT_MODE_ECB, $iv);
    return $encrypted_string;
}

/**
 * Returns decrypted original string
 */
function decrypt($encrypted_string, $encryption_key) {
    $iv_size = mcrypt_get_iv_size(MCRYPT_BLOWFISH, MCRYPT_MODE_ECB);
    $iv = mcrypt_create_iv($iv_size, MCRYPT_RAND);
    $decrypted_string = mcrypt_decrypt(MCRYPT_BLOWFISH, $encryption_key, $encrypted_string, MCRYPT_MODE_ECB, $iv);
    return $decrypted_string;
}



function is_ajax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
}






function is_decimal($inVal){
    $returnVal = false;
    $myFloafVal = floatval($inVal);
    $MyIntNum = intval($inVal);
    if($myFloafVal!=0 && $myFloafVal-$MyIntNum!=0){
        $returnVal = true;   
    }
    return $returnVal;
}





function fixUTF8ForPrinter($inStr){
    
    $utf8Str1 = array('Α','Β','Γ','Δ','Ε','Ζ','Η','Θ','Ι','Κ','Λ','Μ','Ν','Ξ','Ο','Π','Ρ','Σ','Τ','Υ','Φ','Χ','Ψ','Ω');
    $PC437tr1 = array(chr(193),chr(194),chr(195),chr(196),chr(197),chr(198),chr(199),chr(200),chr(201),chr(202),chr(203),chr(204),chr(205),chr(206),chr(207),chr(208),chr(209),chr(211),chr(212),chr(213),chr(214),chr(215),chr(216),chr(217));
    $newStr1 = str_replace($utf8Str1, $PC437tr1, $inStr);
    
    $utf8Str2 = array('α','β','γ','δ','ε','ζ','η','θ','ι','κ','λ','μ','ν','ξ','ο','π','ρ','σ','τ','υ','φ','χ','ψ','ω','ς');
    $PC437tr2 = array(chr(225),chr(226),chr(227),chr(228),chr(229),chr(230),chr(231),chr(232),chr(233),chr(234),chr(235),chr(236),chr(237),chr(238),chr(239),chr(240),chr(241),chr(243),chr(244),chr(245),chr(246),chr(247),chr(248),chr(249),chr(242));
    $newStr2 = str_replace($utf8Str2, $PC437tr2, $newStr1);
    
    $utf8Str3 = array('ά','έ','ή','ί','ό','ύ','ώ','Ά','Έ','Ί','Ή','Ό','Ύ','Ώ');
    $PC437tr3 = array(chr(220),chr(221),chr(222),chr(223),chr(239),chr(249),chr(193),chr(197),chr(201),chr(199),chr(207),chr(213),chr(217));
    $newStr3 = str_replace($utf8Str3, $PC437tr3, $newStr2);
    
    return $newStr3;
    
}




function fixUTF8StringFor437Printer($inStr){
    if($inStr==""){$inStr="   ";}
    
    $utf8Str1 = array('Α','Β','Γ','Δ','Ε','Ζ','Η','Θ','Ι','Κ','Λ','Μ','Ν','Ξ','Ο','Π','Ρ','Σ','Τ','Υ','Φ','Χ','Ψ','Ω');
    $PC437tr1 = array(chr(128),chr(129),chr(130),chr(131),chr(132),chr(133),chr(134),chr(135),chr(136),chr(137),chr(138),chr(139),chr(140),chr(141),chr(142),chr(143),chr(144),chr(145),chr(146),chr(147),chr(148),chr(149),chr(150),chr(151));
    //                    'Α',     'Β',     'Γ',      'Δ',    'Ε','     Ζ',     'Η',     'Θ',     'Ι',     'Κ',     'Λ',     'Μ',     'Ν',     'Ξ',     'Ο',     'Π',     'Ρ',    ' Σ',     'Τ',     'Υ',     'Φ',     'Χ',     'Ψ',     'Ω'
    $newStr1 = str_replace($utf8Str1, $PC437tr1, $inStr);
    
    $utf8Str2 = array('α','β','γ','δ','ε','ζ','η','θ','ι','κ','λ','μ','ν','ξ','ο','π','ρ','σ','τ','υ','φ','χ','ψ','ω','ς');
    $PC437tr2 = array(chr(152),chr(153),chr(154),chr(155),chr(156),chr(157),chr(158),chr(159),chr(160),chr(161),chr(162),chr(163),chr(164),chr(165),chr(166),chr(167),chr(168),chr(169),chr(171),chr(172),chr(173),chr(174),chr(175),chr(224),chr(170));
    //                  a        β          γ      δ        ε         ζ      'η',        'θ',      'ι',    'κ',     'λ',     'μ',     'ν',     'ξ',    ' ο',     'π',      'ρ',   'σ',      'τ',      'υ',    'φ',     'χ',     'ψ',      'ω',    'ς'
    $newStr2 = str_replace($utf8Str2, $PC437tr2, $newStr1);
    
    $utf8Str3 = array('ά','έ','ή','ί','ό','ύ','ώ','Ά','Έ','Ί','Ή','Ό','Ύ','Ώ');
    $PC437tr3 = array(chr(225),chr(226),chr(227),chr(229),chr(230),chr(231),chr(233),chr(234),chr(235),chr(237),chr(136),chr(138),chr(239),chr(240));
    //                    'ά',     'έ',      'ή',    'ί',     'ό',     'ύ',     'ώ',     'Ά',     'Έ',     'Ί',      'Ή',    'Ό',      'Ύ'     ,'Ώ'
    $newStr3 = str_replace($utf8Str3, $PC437tr3, $newStr2);
    
    return $newStr3;
    
}












/*
 //DEBUG---------------------
 $myDebugData = "myPrintsArr size is: ".sizeof($myPrintsArr);
 $myDebugData .= "    and array is:  ".json_encode( $myPrintsArr, JSON_UNESCAPED_UNICODE );
 $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
 $conn->query($mydebugsql);
 
 
     //DEBUG---------------------
     $myDebugData = "$askedJobType: ".$askedJobType;
     $myDebugData .= "    sql is:  ". $conn->real_escape_string($sql05 );
     $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
     $conn->query($mydebugsql);
    
    
    
 */



function CenterStringToWidthOLD($inStr,$inWidth){
    // always ok
    $inStr = preg_replace('/^[\pZ\pC]+|[\pZ\pC]+$/u', '', $inStr);
    $inStringWidth = mb_strlen($inStr, "UTF-8");
    if($inStringWidth>$inWidth){
        $inStr = mb_strcut($inStr, 0, $inWidth, "UTF-8"); 
        $inStringWidth = $inWidth;
    }
    
    $resultStr = ""; 
    $NumOfScpaces = intval( floor(($inWidth-$inStringWidth)/2)) ;
    for ($i=0; $i< $NumOfScpaces; $i++){          $resultStr.=" ";      }
    $resultStr.=$inStr;
    for ($i=0; $i< $NumOfScpaces; $i++){          $resultStr.=" ";      }
    
    return $resultStr; 
}




function CenterStringToWidth_MAYBE($inStr, $inWidth = 40){
    $inStringWidth = mb_strlen($inStr, "UTF-8");
    if($inStringWidth>$inWidth){
        $inStr = mb_strcut($inStr, 0, $inWidth, "UTF-8"); 
    }
    $resultStr = ""; 
    $NumOfScpaces = intval( floor(($inWidth-$inStringWidth)/2)) ;
    for ($i=0; $i< $NumOfScpaces; $i++){ $resultStr.=" ";   }
    $resultStr.=$inStr;
    return $resultStr;
}


function CenterStringToWidth($inStr, $inWidth = 40){
    $resultStr=$inStr;
    return $resultStr;
}



/*
function mb_trim($string, $charlist = null) {
    if (is_null($charlist)) {
        return trim($string);
    } else {
        $charlist = preg_quote($charlist, '/');
        return preg_replace("/(^[$charlist]+)|([$charlist]+$)/us", '', $string);
    }
}
*/


function LeftStringToWidth($inStr,$inWidth){
    // always ok
    //$inStr = trim($inStr);
    $inStringWidth = mb_strlen($inStr, "UTF-8");
    if($inStringWidth>$inWidth){
        $inStr = mb_strcut($inStr, 0, $inWidth, "UTF-8"); 
        $inStringWidth = $inWidth;
    }
    
    $resultStr = "";
    $resultStr .= $inStr; 
    $NumOfScpaces = $inWidth - $inStringWidth;
    for ($i=0; $i< $NumOfScpaces; $i++){          $resultStr.=" ";      }
    return $resultStr;
}



function RightStringToWidth($inStr,$inWidth){
    // always ok
   // $inStr = trim($inStr);
    $inStringWidth = mb_strlen($inStr, "UTF-8");
    if($inStringWidth>$inWidth){
        $inStr = mb_strcut($inStr, 0, $inWidth, "UTF-8"); 
        $inStringWidth = $inWidth;
    }
    
    $resultStr = "";
    $NumOfScpaces = $inWidth - $inStringWidth;
    for ($i=0; $i< $NumOfScpaces; $i++){          $resultStr.=" ";      }
    $resultStr .= $inStr;
    return $resultStr;
}













function checkIfSeriaNumIsValid($inSN){
    $result="0";
    //     12345678
    //012345678901234
    //TLGM-1974246760
    $FirstPart = mb_substr($inSN,5,8);
    $CheckSumPart = mb_substr($inSN,-2);
    
    
    $CheckSumNumber = 123987567;
    $pervCharNum = 33;
    $PrevCheckSumNumber = 387;
    
    $inRandomPartARR = str_split($FirstPart);
    
    foreach ($inRandomPartARR as $char) {
        $charNum = getDdrgNumValueOfChars($char);
        $CheckSumNumber = intval( $prevCheckSumNumber +  (($CheckSumNumber+23456)*$charNum)*($charNum-5)/($pervCharNum+3));
        $pervCharNum = $charNum;
        $prevCheckSumNumber = $CheckSumNumber;
    }
    
    $CheckSumNumString = strval($CheckSumNumber);
    $CheckSumNumString = "000000000000000".$CheckSumNumString;
    $SecondCheckSumPart = substr($CheckSumNumString,-2);
    
    
    ////send_debug_syslogFromNonSession("checkIfSeriaNumIsValid  inSN:$inSN    FirstPart:$FirstPart   CheckSumPart: $CheckSumPart    SecondCheckSumPart:$SecondCheckSumPart");
    
    
    
    if($SecondCheckSumPart==$CheckSumPart){
        $result="1";
    }
    
    return $result;
}










function generateNewKEYforApp(){
    $FirstRandomPart = generateRandomStringChars(4);
    $FirstRandomPart .= generateRandomStringNums(2);
    $FirstRandomPart .= generateRandomStringChars(4);
    $FirstRandomPart .= generateRandomStringNums(2);
    $FirstRandomPart .= generateRandomStringChars(4);
    
    $CheckSumNumber = 123987567;
    //$FirsKeyArray = str_split($FirstRandomPart);
    
    $pervCharNum = 33;
    $prevCheckSumNumber = 953;
    $n=0;
    
    $FirstRandomPartARR = str_split($FirstRandomPart);
    
    foreach ($FirstRandomPartARR as $char) {
        $charNum = getDdrgNumValueOfChars($char);
        
        $CheckSumNumber = intval( $prevCheckSumNumber+  (($CheckSumNumber+23456)*$charNum)*($charNum-3)/($pervCharNum+3));
        
        ////send_debug_syslogFromNonSession("generateNewKEYforApp n:$n  CheckSumNumber: $CheckSumNumber ");
        
        $pervCharNum = $charNum;
        
        $prevCheckSumNumber = $CheckSumNumber;
        
        $n=$n+1;
    }
    
    $CheckSumNumString = strval($CheckSumNumber);
    $CheckSumNumString = "000000000000000".$CheckSumNumString;
    $SecondCheckSumPart = substr($CheckSumNumString,-4);
    
    
    $NewKey = $FirstRandomPart.$SecondCheckSumPart;
    
    return $NewKey;
    
}







function checkIfKEYisValid($inKEY){
    $result="0";
    $FirstPart = mb_substr($inKEY,0,16);
    $CheckSumPart = mb_substr($inKEY,-4);
    
    
    $CheckSumNumber = 123987567;
    $pervCharNum = 33;
    $prevCheckSumNumber = 953;
    $n=0;
    
    $FirstRandomPartARR = str_split($FirstPart);
    
    foreach ($FirstRandomPartARR as $char) {
        $charNum = getDdrgNumValueOfChars($char);
        $CheckSumNumber = intval( $prevCheckSumNumber+  (($CheckSumNumber+23456)*$charNum)*($charNum-3)/($pervCharNum+3));
        $pervCharNum = $charNum;
        $prevCheckSumNumber = $CheckSumNumber;
        $n=$n+1;
    }
    
    $CheckSumNumString = strval($CheckSumNumber);
    $CheckSumNumString = "000000000000000".$CheckSumNumString;
    $SecondCheckSumPart = substr($CheckSumNumString,-4);
    
    ////send_debug_syslogFromNonSession("checkIfKEYisValid  inKEY:$inKEY  FirstPart:$FirstPart  CheckSumPart:$CheckSumPart    SecondCheckSumPart:$SecondCheckSumPart  ");
    
    
    if($SecondCheckSumPart==$CheckSumPart){
        $result="1";
    }
    
    return $result;
}





function generateRandomStringChars($length) {
    return substr(str_shuffle(str_repeat($x='ABCDEFGHJKLMNPQRSTUVWXYZ', ceil($length/strlen($x)) )),1,$length);
    
}


function generateRandomStringNums($length) {
    return substr(str_shuffle(str_repeat($x='123456789', ceil($length/strlen($x)) )),1,$length);
    
}





function getDdrgNumValueOfChars($inChar){
    $resultNumVal = 33;
    if($inChar=="1"){$resultNumVal = 58;}
    if($inChar=="2"){$resultNumVal = 74;}
    if($inChar=="3"){$resultNumVal = 12;}
    if($inChar=="4"){$resultNumVal = 26;}
    if($inChar=="5"){$resultNumVal = 17;}
    if($inChar=="6"){$resultNumVal = 63;}
    if($inChar=="7"){$resultNumVal = 59;}
    if($inChar=="8"){$resultNumVal = 81;}
    if($inChar=="9"){$resultNumVal = 27;}
    if($inChar=="A"){$resultNumVal = 11;}
    if($inChar=="B"){$resultNumVal = 78;}
    if($inChar=="C"){$resultNumVal = 65;}
    if($inChar=="D"){$resultNumVal = 99;}
    if($inChar=="E"){$resultNumVal = 91;}
    if($inChar=="F"){$resultNumVal = 71;}
    if($inChar=="G"){$resultNumVal = 63;}
    if($inChar=="H"){$resultNumVal = 21;}
    if($inChar=="J"){$resultNumVal = 19;}
    if($inChar=="K"){$resultNumVal = 39;}
    if($inChar=="L"){$resultNumVal = 77;}
    if($inChar=="M"){$resultNumVal = 87;}
    if($inChar=="N"){$resultNumVal = 47;}
    if($inChar=="P"){$resultNumVal = 57;}
    if($inChar=="Q"){$resultNumVal = 55;}
    if($inChar=="R"){$resultNumVal = 44;}
    if($inChar=="S"){$resultNumVal = 33;}
    if($inChar=="T"){$resultNumVal = 88;}
    if($inChar=="U"){$resultNumVal = 77;}
    if($inChar=="V"){$resultNumVal = 66;}
    if($inChar=="X"){$resultNumVal = 11;}
    if($inChar=="Y"){$resultNumVal = 23;}
    if($inChar=="Z"){$resultNumVal = 61;}
    return $resultNumVal;
}

















function checkIfDeviceIsAllowed( $deviceSN, $deviceMAC, $inParam, $inpswd){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    $result=0;
    
    /*
    $deviceSN = $conn->real_escape_string($deviceSN);
    $deviceMAC = $conn->real_escape_string($deviceMAC);
    $inParam = $conn->real_escape_string($inParam);
    $inpswd = $conn->real_escape_string($inpswd);
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    $sql05 = "INSERT INTO devlog (dttm,macaddr,serialnum,userip,useraction) VALUES ('$currDttm','$deviceMAC','$deviceSN','0.0.0.0','PING')";
    $conn->query($sql05);
    
        
    $sql10 = "SELECT id,`name` FROM mobdevices WHERE isactive=1 AND mcaddr='$deviceMAC' AND `serial`='$deviceSN' AND syncpswd='$inpswd'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $result=1;
    }
    $rs10->free();
    
    */
    $conn->close();
    
    
    $resultArr = array();
    /*
    $resultArr[0] = $result;
    
  
   */
    $resultArr[0] = "1";
    $resultArr[2]  = "1";
    
    return $resultArr;
}




function  checkIfDeviceIsAllowed________NEW($DevSN, $DevKEY, $DevActvKEY , $DevPswd ){
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    $ResultArray = array();
    
    $currDttm = getCurrentMysqlDateTime();
    
    $checkArr =array();
    $checkArr[0] = "0";
    $checkArr[1] = "-1";
    $checkArr[2] = "NOT_FOUND";
    

    $sql05 = "SELECT id,`name` FROM licences WHERE serialnum='$DevSN' AND currkey='$DevKEY' AND activationkey='$DevActvKEY' AND limitdttm>='$currDttm' AND activationkey!='NONE'";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $checkArr[0]  = "1";
        $checkArr[1] = $row05[0];
        $checkArr[2] = $row05[1];
    }
    $rs05->free();
    
    
    
    $conn->close();
    
    return $checkArr;
}



















function send_debug_toMySqlDb($DebugTxt , $Fromparam,  $DBconn){
    /*
    $currDttm = getCurrentMysqlDateTime();
    $DebugTxt=  $DBconn->real_escape_string($DebugTxt);
    $DebugTextToDb = "DEBUG $Fromparam    ".$DebugTxt;
    $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTextToDb')";
    $DBconn->query($sql_debug);
    */
}












function  removeLineBrakes($string){
    $string = str_replace("\r", "", $string);
    $string = str_replace("\n", "", $string);
    return $string;
}





function mb_sprintfOEM($format, ...$args) {
    $params = $args;
    
    $callback = function ($length) use (&$params) {
        $value = array_shift($params);
        return strlen($value) - mb_strlen($value) + $length[0];
    };
    
    $format = preg_replace_callback('/(?<=%|%-)\d+(?=s)/', $callback, $format);
    
    return sprintf($format, ...$args);
}




//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

/*
CONST NUL = "\x00";
CONST LF = "\x0a";
CONST ESC = "\x1b";
CONST FS = "\x1c";
CONST FF = "\x0c";
CONST GS = "\x1d";
CONST DLE = "\x10";
CONST EOT = "\x04";

CONST QR_ECLEVEL_L = 0;
CONST QR_ECLEVEL_M = 1;
CONST QR_ECLEVEL_Q = 2;
CONST QR_ECLEVEL_H = 3;

CONST QR_MODEL_1 = 1;
CONST QR_MODEL_2 = 2;
CONST QR_MICRO = 3;
*/






function intLowHigh($input, $length) {
    //$maxInput = (256 << ($length * 8) - 1);
    $outp = "";
    for($i = 0; $i < $length; $i++) {
        $outp .= chr($input % 256);
        $input = (int)($input / 256);
    }
    return $outp;
}




function wrapperSend2dCodeData($fn, $cn, $data = '', $m = '') {
    /*
    if(strlen($m) > 1 || strlen($cn) != 1 || strlen($fn) != 1) {
        throw new InvalidArgumentException("wrapperSend2dCodeData: cn and fn must be one character each.");
    }
    */
    $header = intLowHigh(strlen($data) + strlen($m) + 2, 2);
    $resultStr = "\x1d"."(k" . $header . $cn . $fn . $m . $data ;
    return $resultStr;
}



function qrCode($content, $ec = 1, $size = 5, $model = 2) {
    $ResultStr="";

    $cn = '1'; // Code type for QR code
    // Select model: 1, 2 or micro.
    $ResultStr = wrapperSend2dCodeData(chr(65), $cn, chr(48 + $model) . chr(0));
    $ResultStr.= wrapperSend2dCodeData(chr(67), $cn, chr($size));
    $ResultStr.= wrapperSend2dCodeData(chr(69), $cn, chr(48 + $ec));
    $ResultStr.= wrapperSend2dCodeData(chr(80), $cn, $content, '0');
    $ResultStr.= wrapperSend2dCodeData(chr(81), $cn, '', '0');
    return $ResultStr;
}


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
//QRCODE Big Content





//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++


function LogDebugDataInTempTable($inTxt){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $DebugTxt = $conn->real_escape_string("$inTxt   Dttm: $currDttm");
    $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    $conn->close();
    
}



function DELETEAllInfoFromTempTable(){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $conn->query("DELETE FROM temp;");

    $conn->close();
    
}



/*
 *  $InvoicesArray[$p]["invoiceSummary"]["incomeClassification"] = [
 "icls:classificationType" =>"category1_3",
 "icls:classificationCategory" =>"E3_561_003",
 "icls:amount" =>$currInvTotalAxia
 ]
 */





function LogDebugData($inTxt){
    //error_log($inTxt,0); 
}




function convertArrayToString($array) {
    return serialize($array);
}







//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++









function AFM_Request_Arr_ToXML($MyAFMArray, &$xml_DataString) {
    
    //$MyRequest = $xml_DataString->addChild("ns2:rgWsPublic2AfmMethod");
    //$MyRequest
    
    
}


























function getEcrMatReply($inData){
    //echo("------- checkInitPacketReply -----------\n");
    
    //LogDebugDataInTempTable("getEcrMatReply    $inData ");
    
    $replyArr = array();
    $replyArr[0] = "1";     // error  Not OK
    $replyArr[1] = "OK" ;   // Description
    $replyArr[2] = array();     // Detailed Analysis  DevStatus
    $replyArr[3] = array();     // Detailed Analysis  Fiscal Status
    
        
    $fromEcrArr = array();
    $fromEcrArr = explode("/", $inData);
    
    $DevStatusSTRbinary="11111111";
    $FiscalStatusSTRbinary="11111111";
    
    array_push($replyArr[2], "DevStatus: ");
    array_push($replyArr[3], "FiscalStatus: ");
    
    try {
        
        $DevStatusSTR = ($fromEcrArr[1]);
        $FiscalStatusSTR = ($fromEcrArr[2]);
 
        //LogDebugDataInTempTable("getEcrMatReply  DevStatusSTR:$DevStatusSTR   FiscalStatusSTR:$FiscalStatusSTR   fromEcrArr:".json_encode($fromEcrArr));
        
       // $DevStatusSTRascii = ord($DevStatusSTR);
       // $FiscalStatusSTRascii = ord($FiscalStatusSTR);
       
       //  $DevStatusSTRascii = decbin($DevStatusSTR);
       //  $FiscalStatusSTRascii = decbin($FiscalStatusSTR);
       
        //$DevStatusSTRdec = hexdec($DevStatusSTR);
        //$FiscalStatusSTRdec = hexdec($FiscalStatusSTR);
        
        
        $DevStatusSTRbinary = str_pad(base_convert($DevStatusSTR, 16, 2), 8, "0", STR_PAD_LEFT);
        $FiscalStatusSTRbinary = str_pad(base_convert($FiscalStatusSTR, 16, 2), 8, "0", STR_PAD_LEFT);
        
        
        //$DevStatusSTRbinary = str_pad(decbin($DevStatusSTRdec), 8, '0', STR_PAD_LEFT); // Convert to 8-bit binary string
        //$FiscalStatusSTRbinary = str_pad(decbin($FiscalStatusSTRdec), 8, '0', STR_PAD_LEFT); // Convert to 8-bit binary string
        
        
        
        //$DevStatusSTRbinary =  str_pad(decbin($DevStatusSTRascii), 8, '0', STR_PAD_LEFT);
        //$FiscalStatusSTRbinary = str_pad(decbin($FiscalStatusSTRascii), 8, '0', STR_PAD_LEFT);
        
        $DevStatusSTRascii = str_split($DevStatusSTRbinary);
        $FiscalStatusSTRascii = str_split($FiscalStatusSTRbinary);
        
        
        //LogDebugDataInTempTable("getEcrMatReply  DevStatusSTRbinary:$DevStatusSTRbinary   FiscalStatusSTRbinary:$FiscalStatusSTRbinary");
        
        
        if($DevStatusSTRascii[7]=="1"){ array_push($replyArr[2], " DEVICE_BUSY "); $replyArr[0] = "0"; }
        if($DevStatusSTRascii[6]=="1"){ array_push($replyArr[2], " EJREPORT_PRINTING "); $replyArr[0] = "0"; }
        if($DevStatusSTRascii[5]=="1"){ array_push($replyArr[2], " PRINTER_PARER_END "); $replyArr[0] = "0"; }
        if($DevStatusSTRascii[4]=="1"){ array_push($replyArr[2], " BATTERY_WARNING "); $replyArr[0] = "0"; }
        if($DevStatusSTRascii[3]=="1"){ array_push($replyArr[2], " PRINTER_OFFLINE "); $replyArr[0] = "0"; }
        if($DevStatusSTRascii[2]=="1"){ array_push($replyArr[2], " FISCAL_FULL "); $replyArr[0] = "0"; }
        if($DevStatusSTRascii[1]=="1"){ array_push($replyArr[2], " PRINTER_TIMEOUT "); $replyArr[0] = "0"; }
        if($DevStatusSTRascii[0]=="1"){ array_push($replyArr[2], " CUTTER_ERROR "); $replyArr[0] = "0"; }
        
        
        if($FiscalStatusSTRascii[7]=="1"){ array_push($replyArr[3], " DRAWER_OPEN ");  }   //OK
        if($FiscalStatusSTRascii[6]=="1"){ array_push($replyArr[3], " DAY_OPEN ");  }   //OK
        if($FiscalStatusSTRascii[5]=="1"){ array_push($replyArr[3], " TRANSACTION_OPEN "); $replyArr[0] = "0"; }
       // if($FiscalStatusSTRascii[4]=="1"){ array_push($replyArr[2], " DEVICE_BUSY "); }
        if($FiscalStatusSTRascii[3]=="1"){ array_push($replyArr[3], " PAYMENT_OPEN "); $replyArr[0] = "0"; }
        if($FiscalStatusSTRascii[2]=="1"){ array_push($replyArr[3], " CASHIN_OPEN "); $replyArr[0] = "0"; }
        if($FiscalStatusSTRascii[1]=="1"){ array_push($replyArr[3], " CASHOUT_OPEN "); $replyArr[0] = "0"; }
        if($FiscalStatusSTRascii[0]=="1"){ array_push($replyArr[3], " EJ_REPORT_OPEN "); $replyArr[0] = "0"; }
       
    }catch(Exception $e) {
        //echo 'Message: ' .$e->getMessage();
        $DevStatusSTRbinary="11111111";
        $FiscalStatusSTRbinary="11111111";
        $replyArr[0] = "0";     // error  Not OK
        $replyArr[1] = "GENERAL_ERROR" ;   // Description
    }
    
    if(  $replyArr[0] == "0"){
        $replyArr[1] = "ERROR";
    }
    
    
    
    //echo ("reply: $reply    \n\n");
    return $replyArr;
}












?>