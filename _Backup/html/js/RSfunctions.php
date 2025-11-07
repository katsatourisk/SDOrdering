<?php
session_start();

require ("0-DbConn.php");
require('syslog.php');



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



function CheckUserFromDB($tryusername,$trypassword){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $ResultArray = array();
    $ResultArray[0]="1";       //id
    $ResultArray[1]="Demo";    //name
    $ResultArray[2]="0";        //level
    $ResultArray[3] =  "0.0.0.0";
    $ResultArray[4] =  "-1";   //sessionid
    $ResultArray[5] =  "15";   //NUM OF LIST LINES 
    $ResultArray[6] =  "0";   //VOID ENABLED
    
    $tryusername = $conn->real_escape_string($tryusername);
    $trypassword = $conn->real_escape_string($trypassword);
    $sql10 = "SELECT `id`,`name`, `ulevel`  FROM users WHERE uname='$tryusername' AND pswd='$trypassword' AND isactive='1'";
    $rs10 = $conn->query($sql10);
    //echo '<script language="JavaScript">window.alert("sql:'.$sql.'        pswd'.$trypassword.'");</script>';
    while ($newarray = $rs10->fetch_array(MYSQLI_NUM)) {
        $ResultArray[0] =  $newarray[0];
        $ResultArray[1] =  $newarray[1];
        $ResultArray[2] =  $newarray[2];
        $ResultArray[3] =  "0.0.0.0";
        $ResultArray[4] =  "-1";
        $ResultArray[5] =  "15";
        $ResultArray[6] =  "0";
        $ResultArray[7] =  "0.0.0.0";
        $ResultArray[8] =  "0.0.0.0";
    }
    $rs10->free();
    
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='NUMOFLISTLINES'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ResultArray[5] = $row100[1];     }
    $rs100->free();
    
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
    $ResultArray[5] =  "15";   //NUM OF LIST LINES 
    $ResultArray[6] =  "0";   //VOID ENABLED
    $ResultArray[7] =  "0.0.0.0";   //MASTER SERVER IF ANY
    $ResultArray[8] =  "0.0.0.0";   //SUB SERVER IF ANY
    
    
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
    
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='NUMOFLISTLINES'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ResultArray[5] = $row100[1];     }
    $rs100->free();
    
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









function GoMakeParastatiko($inAccountId, $InOrdId, $inOLidsArray){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    
    
    $inAccountId = $conn->real_escape_string($inAccountId );
    $InOrdId = $conn->real_escape_string($InOrdId );
    
    $askedJobType = "doNothing";
    if( sizeof($inOLidsArray)>0 && $inAccountId=="-1" && $InOrdId=="-1"){   $askedJobType = "doOLArray";  }
    if($InOrdId!="-1"){ $askedJobType = "doOrder";}
    if($inAccountId!="-1"){ $askedJobType = "doAccount";}
    
  
    
    
    $curPostId = "-1";
    $currOrderDttm = "0000-00-00 00:00:00";
    $currOrderTblName = "...";
    $isDelivery = "0";
    $currCustId = "1";
    $currStage = "1";
    $currOrderUserId = "-1";
    $currAccountId = "-1";
    $currWaiterId="-1";
    $currAccRemarks="";
    $sql05 = "SELECT id,`name` FROM accounts WHERE id='-9999'";  //NOTHING 
    
    
    if($askedJobType!="doNothing"){
        //                     0    1          2          3         4               5              6          7       8         9         10
        $sql05 = "SELECT  t1.id,t3.fk_posts,t1.dttm,t2.`name`,t4.isdelivery, t2.fk_customers , t1.stage, t1.userid,t2.id,t1.fk_waiters,t2.remarks   
            FROM  ((orders t1 LEFT JOIN `accounts` t2 ON t1.fk_accounts=t2.id) LEFT JOIN  `tables` t3 ON t2.fk_tables=t3.id)
                LEFT JOIN posts t4 ON t3.fk_posts=t4.id ";
        if($askedJobType == "doAccount"){  $sql05 .= " WHERE t2.id='$inAccountId'";}
        if($askedJobType == "doOrder"){  $sql05 .= " WHERE t1.id='$InOrdId'";}
        if($askedJobType == "doOLArray"){
            $inOLArraySTR = implode(",", $inOLidsArray);
            $sql05 = "SELECT  t1.id,t3.fk_posts,t1.dttm,t2.`name`,t4.isdelivery, t2.fk_customers , t5.stage, t1.userid,t2.id,t1.fk_waiters, t2.remarks
                  FROM  (((orderlines t5 LEFT JOIN orders t1 ON t5.fk_orders=t1.id) LEFT JOIN `accounts` t2 ON t1.fk_accounts=t2.id) LEFT JOIN  `tables` t3 ON t2.fk_tables=t3.id)
                LEFT JOIN posts t4 ON t3.fk_posts=t4.id  WHERE t5.id IN ($inOLArraySTR)";
        }
        
    }  //end    if($askedJobType!="doNothing")

  
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $curPostId = $row05[1];
        $currOrderDttm  = $row05[2];
        $currOrderTime  = $row05[2];
        $currOrderTblName = $row05[3];
        $isDelivery = $row05[4];
        $currCustId = $row05[5];
        $currStage = $row05[6];
        $currOrderUserId= $row05[7];
        $currAccountId= $row05[8];
        $currWaiterId= $row05[9];
        $currAccRemarks = $row05[10];
    }
    $rs05->free();
    
    
        
    $currOrderWaiter="...";
    $sql06 = "SELECT id,`name` FROM waiters WHERE id='$currWaiterId'";
     // $sql06 = "SELECT t1.id,t2.id AS wId, t2.`name` AS wNameFROM orders t1 LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id WHERE t1.id='$InOrdId' ";
    $rs06 = $conn->query($sql06);
    while ($row06 = $rs06->fetch_array(MYSQLI_NUM)) {
        $currOrderWaiter = $row06[1];
    }
    $rs06->free();
    
    
      
    $custName ="ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ";
    $custIsInvoice="0";
    $custAFM ="";
    $custDOY ="";
    $custprof="";
    $custaddress="";
    $relevantIds = "ord:".$InOrdId;
    $custCity ="";
    
    
    if($askedJobType == "doOLArray"){ $relevantIds = "ol:".implode(",", $inOLidsArray);}
    
    $accIds =  "acc:".$currAccountId."-ord:".$InOrdId."|";
    $currCustPlace = "INSIDE";
    
    if($currCustId!="1"){
        /*
        $sql20="SELECT t1.id, t1.`name`, t2.isinvoice, t3.afm,t3.doy,t3.profession,t3.address 
            FROM (customers t1 LEFT JOIN customertypes t2 ON t1.fk_customertypes=t2.id) LEFT JOIN custdetails t3 ON t3.fk_customers=t1.id WHERE t1.id='$currCustId'";
        */
        $sql20="SELECT t1.id, t1.`name`, t2.isinvoice, IFNULL(t1.afm,''),IFNULL(t1.doy,''),IFNULL(t1.profession,''),IFNULL(t1.address,''), IFNULL(t1.city,'')  
            FROM (customers t1 LEFT JOIN customertypes t2 ON t1.fk_customertypes=t2.id) WHERE t1.id='$currCustId'";
        
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $custName  = $row20[1];
            $custIsInvoice = $row20[2];
            $custAFM  = $row20[3];
            $custDOY  = $row20[4];
            $custprof = $row20[5];
            $custaddress = $row20[6];
            $custCity  = $row20[7];
        }
        $rs20->free();
    }
    
    
    $PAPASTATIKA_PER_USER = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PAPASTATIKA_PER_USER';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAPASTATIKA_PER_USER = $row100[1];     }
    $rs100->free();
    
    $currParGroup = "1";
    if( $PAPASTATIKA_PER_USER == "1" && $currOrderUserId!="-1"){
        $sql10 = "SELECT id,`name`,fk_pargroups FROM `users` WHERE id='$currOrderUserId'";
    }else{          $sql10 = "SELECT id,`name`,fk_pargroups FROM posts WHERE id='$curPostId'";      }
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {    $currParGroup = $row10[2];     }
    $rs10->free();
            
    $parSeiraId = "-1";
    $parNAME = "NO PARASTATIKO";
    $parnum = "0";
    $shortnamenum = "NONE";
    if($currStage=="3"){$currStage="2";}
    $sql25 = "SELECT t1.id,t1.`name`,t1.lastnum,t1.shortname FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id 
                WHERE t1.isactive=1 AND t2.isactive=1 AND t2.stage='$currStage' AND t1.fk_pargroups='$currParGroup' ";
    if($currStage=="2" && $custIsInvoice=="1"){
        $sql25 .= "AND t2.isinvoice='1'";
    }else{  $sql25 .= "AND t2.isinvoice='0'"; }
 
    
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
    
      
    $sql30="INSERT INTO parastatika (dttm,fk_parseires, parnum,`name`, relevant, cust_name,cust_afm, cust_prof, cust_address, cust_doy, relevant_ids, account_ids, tblname, 
           waitername,fk_customers,postid,shortname,cust_city, remarks ) 
            VALUES ('$currOrderDttm','$parSeiraId','$parNewNum','$parNAME','','$custName','$custAFM','$custprof','$custaddress','$custDOY','$relevantIds','$accIds','$currOrderTblName',
            '$currOrderWaiter','$currCustId','$curPostId','$shortnamenum','$custCity','$currAccRemarks')";
    
    $conn->query($sql30);
    $newParastId = $conn->insert_id;
    
    
    
    
    //$inOLidsArray
    $OLsArr = array();
    //                   0      1         2        3                4         5                                                     6                  7          8                9
    $sql35 = "SELECT t3.id,t4.`name`, t3.qty, t3.price,  t6.id AS vatId, t6.vatclass, ROUND(((t3.price*t6.val)/(100+t6.val)),2) AS vatAmmount,'0' AS isextra, t6.val AS vatVal, t8.id AS gId     
                FROM accounts t1 LEFT JOIN  orders t2 ON t2.fk_accounts=t1.id LEFT JOIN  orderlines t3 ON t3.fk_orders=t2.id LEFT JOIN items t4 ON t3.fk_items=t4.id 
                LEFT JOIN itemprices t5 ON (t3.fk_items=t5.fk_items AND  t3.fk_pricelists = t5.fk_pricelists) LEFT JOIN vat t6 ON t5.fk_vat=t6.id  
                LEFT JOIN itemcats t7 ON t4.fk_itemcats=t7.id LEFT JOIN itemgroups t8 ON t7.fk_itemgroups=t8.id ";  
  
    
    
    if($askedJobType == "doOLArray"){  $sql35 .=" WHERE t3.id IN ($inOLArraySTR)";}
    if($askedJobType == "doOrder"){ $sql35 .=" WHERE t2.id='$InOrdId'";}
    if($askedJobType == "doAccount"){ $sql35 .=" WHERE t1.id='$inAccountId'";}
  
   
    $rs35 = $conn->query($sql35);
    while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
        $row35[10] = array();
        array_push($OLsArr, $row35);
    }
    $rs35->free();
    
    
    $OLsArrSize = sizeof($OLsArr);
    for ($ol=0; $ol< $OLsArrSize; $ol++){
        $currOLId = $OLsArr[$ol][0];
        $currVatId = $OLsArr[$ol][4];
        $currVatClass = $OLsArr[$ol][5];
        $currVatVal = $OLsArr[$ol][8];
        $currItemGrouId = $OLsArr[$ol][9];
        $sql37 = "SELECT id,`name`,qty,price,'$currVatId' as vatId,'$currVatClass' as vatClass, ROUND(((price*$currVatVal)/(100+$currVatVal)),2) AS vatAmmount, '1' AS isextra, '$currVatVal' AS vatVal,
                   '$currItemGrouId'   FROM con_ol_remarks WHERE fk_orderlines='$currOLId'";  
        $OLsArr[$ol][10] = array();
        $rs37 = $conn->query($sql37);  
        while ($row37 = $rs37->fetch_array(MYSQLI_NUM)) {
            //$OLsArr[$ol][9] = array();
            array_push(($OLsArr[$ol][10]), $row37);
        }
        $rs37->free();
    }
   
    
    
    
    $OLsArrSize = sizeof($OLsArr);
    $ParLinesArr = array();
    
    for ($ol=0; $ol< $OLsArrSize; $ol++){
        $cullParLine= array();
        for ($i=0; $i<10; $i++){  $cullParLine[$i] = $OLsArr[$ol][$i];  }  
        array_push($ParLinesArr, $cullParLine);
        
        $olRemArrSize = sizeof($OLsArr[$ol][10]);
        for ($remln=0; $remln< $olRemArrSize; $remln++){
            $cullParLine= array();
            for ($i=0; $i<10; $i++){  $cullParLine[$i] = $OLsArr[$ol][10][$remln][$i];  }
            array_push($ParLinesArr, $cullParLine);
        }
    }//end for ol2
    
    $OLsArr= array();
  
        
    
    $ParLinesArrSize = sizeof($ParLinesArr);
    for ($pl=0; $pl< $ParLinesArrSize; $pl++){
        $pOLid =  $ParLinesArr[$pl][0];
        $pOLname =  $ParLinesArr[$pl][1];
        $pOLqty =  $ParLinesArr[$pl][2];
        $pOLprice=  $ParLinesArr[$pl][3];
        $pOLvatid =  $ParLinesArr[$pl][4];
        $pOLvatclass =  $ParLinesArr[$pl][5];
        $pOLvatammount =  $ParLinesArr[$pl][6];
        $pOLisextra =  $ParLinesArr[$pl][7];
        $pOLvatval =  $ParLinesArr[$pl][8];
        $currItemGrouId = $ParLinesArr[$pl][9];
        $ParLinesInsertSqlSTR ="INSERT INTO parlines (fk_parastatika,fk_orderlines,itemname,qty,price,fk_vat,vatclass,vatammount,isextra,vatval,fk_itemgroups) VALUES ";
        $ParLinesInsertSqlSTR .="('$newParastId','$pOLid','$pOLname','$pOLqty','$pOLprice','$pOLvatid','$pOLvatclass','$pOLvatammount','$pOLisextra','$pOLvatval','$currItemGrouId')" ;
        
        $conn->query($ParLinesInsertSqlSTR);

        
    }
    
    
    
    
    $relevantArr = array();
    $sql50 = "SELECT DISTINCT(shortname),t1.id FROM parastatika t1 LEFT JOIN parlines t2 ON t2.fk_parastatika=t1.id  
            WHERE t1.id!=$newParastId AND t2.fk_orderlines IN( SELECT fk_orderlines FROM parlines WHERE fk_parastatika=$newParastId )";
    $rs50 = $conn->query($sql50);
    while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
        array_push($relevantArr, $row50[0]);
    }
    $rs50->free();
    $relevantArrSTR = implode(",", $relevantArr);
    
    $sql55 = "UPDATE parastatika SET relevant='$relevantArrSTR' WHERE id='$newParastId'";
    $conn->query($sql55);
    
  
    
    $conn->close();
    
    
    return $newParastId;
}
//require ("morefunctions.php");
































function  LogDebugData($inStrData){
    /*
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
    $myDebugData = " DEBUG:  $currDttm  ".  $conn->real_escape_string($inStrData);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    $conn->close();
    */
}







function  LogDebugDataComLog($inParam, $inAccId, $inTblId, $InWaitersId, $inStrData, $inOrderDttm){
   
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    if($inParam==""){$inParam="-99";}
    if($inAccId==""){$inAccId="-99";}
    if($inTblId==""){$inTblId="-99";}
    if($InWaitersId==""){$InWaitersId="-99";}
    if($inStrData==""){$inStrData="-99";}
    
    $inParam =  $conn->real_escape_string($inParam);
    $inAccId =  $conn->real_escape_string($inAccId);
    $inTblId =  $conn->real_escape_string($inTblId);
    $InWaitersId =  $conn->real_escape_string($InWaitersId);
    
    $inStrData =  $conn->real_escape_string($inStrData);
    
    
    
    $sql10 = "INSERT INTO comlog (dttm,`comm`,fk_accounts,fk_tables,fk_waiters,datain,indttm) VALUES ('$currDttm','$inParam','$inAccId','$inTblId','$InWaitersId','$inStrData','$inOrderDttm');";   
    $conn->query($sql10);  
    $conn->close();
    
    
    
   
    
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
    
    
    //send_debug_syslogFromNonSession("checkIfSeriaNumIsValid  inSN:$inSN    FirstPart:$FirstPart   CheckSumPart: $CheckSumPart    SecondCheckSumPart:$SecondCheckSumPart");
    
    
    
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
        
        //send_debug_syslogFromNonSession("generateNewKEYforApp n:$n  CheckSumNumber: $CheckSumNumber ");
        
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
    
    //send_debug_syslogFromNonSession("checkIfKEYisValid  inKEY:$inKEY  FirstPart:$FirstPart  CheckSumPart:$CheckSumPart    SecondCheckSumPart:$SecondCheckSumPart  ");
    
    
    if($SecondCheckSumPart==$CheckSumPart){
        $result="1";
    }
    
    return $result;
}





function generateRandomStringChars($length) {
    //return substr(str_shuffle(str_repeat($x='0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length/strlen($x)) )),1,$length)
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
    
  
    $conn->close();
    
    $resultArr = array();
    $resultArr[0] = $result;
   
    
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












//   send_debug_syslog     send_remote_syslog
//$severty emerg-0, alert-1, crit-2, err-3, warn-4, notice-5, info-6, debug-7.

function send_debug_syslog($msg,$severty=7){
    
    $LogSrv_HOSTNAME = $_SESSION['LogSrvHost'];
    $LogSrv_PORT =  $_SESSION['LogSrvPort'];
     
    //LogDebugData("OOOOOO send_debug_syslog  TO LOG:  ".$LogSrv_HOSTNAME." | ".$LogSrv_PORT." | ".$msg);
    
    if($LogSrv_HOSTNAME!="0.0.0.0"){
        $syslog = new Syslog();
        $syslog->SetFacility(23);
        $syslog->SetSeverity($severty);
        $syslog->SetHostname('RSYSTEM3');
        $syslog->SetMsg($msg);
        $syslog->SetServer($LogSrv_HOSTNAME);
        $syslog->SetPort($LogSrv_PORT);
        $syslog->Send();
    }
}





function send_debug_syslogFromOuterScripts($msg,$severty=7,$LogSrv_HOSTNAME="0.0.0.0", $LogSrv_PORT="5140"){
    /*
    LogDebugData("111111 send_debug_syslogFromOuterScripts  TO LOG:  ".$LogSrv_HOSTNAME." | ".$LogSrv_PORT." | ".$msg);
    
     
    if($LogSrv_HOSTNAME!="0.0.0.0"){
        $syslog = new Syslog();
        $syslog->SetFacility(23);
        $syslog->SetSeverity($severty);
        $syslog->SetHostname('RSYSTEM3');
        $syslog->SetMsg($msg);
        $syslog->SetServer($LogSrv_HOSTNAME);
        $syslog->SetPort($LogSrv_PORT);
        $syslog->Send();
    }
    */
}






function send_debug_syslogFromNonSession($msg,$severty=7){
    
    /*
   
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $LogSrv_HOSTNAME="0.0.0.0"; 
    $LogSrv_PORT="514";
    
    
    
    
    $LogSrv_HOSTNAME = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'LOGSERVER_HOST'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $LogSrv_HOSTNAME = $row100[1];     }
    $rs100->free();
    
    $LogSrv_PORT = "0";
    $sql102 = "SELECT id,`value` FROM generalparams WHERE `param` = 'LOGSERVER_PORT'";
    $rs102 = $conn->query($sql102);
    while ($row102 = $rs102->fetch_array(MYSQLI_NUM)) {    $LogSrv_PORT = $row102[1];     }
    $rs102->free();

    $conn->close();
    
  
    if($LogSrv_HOSTNAME!="0.0.0.0"){
        
        error_log($msg, 0);
        
        $syslog = new Syslog();
        $syslog->SetFacility(23);
        $syslog->SetSeverity($severty);
        $syslog->SetHostname('RSYSTEM3_OUT');
        $syslog->SetMsg($msg);
        $syslog->SetServer($LogSrv_HOSTNAME);
        $syslog->SetPort($LogSrv_PORT);
        $syslog->Send();
        
      
        
    }
    */
}




function send_debug_toMySqlDb($DebugTxt){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $DebugTxt=  $conn->real_escape_string($DebugTxt);
    
    $DebugTextToDb = "send_debug_toMySqlDb   ".$DebugTxt;
    
    $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTextToDb')";
    $conn->query($sql_debug);
    
    
    $conn->close();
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







?>