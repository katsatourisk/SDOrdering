<?php
session_start();

require ("0-DbConn.php");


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
    
    
    
    
    
    //GLOBALS------------
    
    //$LogSrv_HOSTNAME = $GLOBALS['LogSrvHost'];
    //$LogSrv_PORT =  $GLOBALS['LogSrvPort'];
    
    $GLOBALS['LogSrvHost'] = "0.0.0.0";
    $sql105 = "SELECT id,`value` FROM generalparams WHERE `param`='LOGSERVER_HOST'";
    $rs105 = $conn->query($sql105);
    while ($row105 = $rs105->fetch_array(MYSQLI_NUM)) {   $GLOBALS['LogSrvHost'] = $row105[1];     }
    $rs105->free();
    
    $GLOBALS['LogSrvPort'] = "514";
    $sql106 = "SELECT id,`value` FROM generalparams WHERE `param`='LOGSERVER_PORT'";
    $rs106 = $conn->query($sql106);
    while ($row106 = $rs106->fetch_array(MYSQLI_NUM)) {   $GLOBALS['LogSrvPort'] = $row106[1];     }
    $rs106->free();
    
    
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
        $DayBeginTime = $row[1];
    }
    $rs10->free();
    $seth = substr($SetDayBeginTime,0,2);
    $setm = substr($SetDayBeginTime,3,2);
    $sets =  substr($SetDayBeginTime,6,2);
    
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



function CenterStringToWidth($inStr,$inWidth){
    // always ok
   // $inStr = trim($inStr);
    $inStringWidth = mb_strlen($inStr, "UTF-8");
    if($inStringWidth>$inWidth){
        $inStr = mb_strcut($inStr, 0, $inWidth, "UTF-8"); 
        $inStringWidth = $inWidth;
    }
    
    $resultStr = ""; 
    $NumOfScpaces = floor(($inWidth-$inStringWidth)/2);
    for ($i=0; $i< $NumOfScpaces; $i++){          $resultStr.=" ";      }
    $resultStr.=$inStr;
    for ($i=0; $i< $NumOfScpaces; $i++){          $resultStr.=" ";      }
    
    return $resultStr; 
}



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
    $sql05 = "SELECT id,`name` FROM accounts WHERE id='-9999'";  //NOTHING 
    
    if($askedJobType!="doNothing"){
        $sql05 = "SELECT  t1.id,t3.fk_posts,t1.dttm,t2.`name`,t4.isdelivery, t2.fk_customers , t1.stage, t1.userid,t2.id,t1.fk_waiters  FROM  ((orders t1 LEFT JOIN `accounts` t2 ON t1.fk_accounts=t2.id) LEFT JOIN  `tables` t3 ON t2.fk_tables=t3.id)
                LEFT JOIN posts t4 ON t3.fk_posts=t4.id ";
        if($askedJobType == "doAccount"){  $sql05 .= " WHERE t2.id='$inAccountId'";}
        if($askedJobType == "doOrder"){  $sql05 .= " WHERE t1.id='$InOrdId'";}
        if($askedJobType == "doOLArray"){
            $inOLArraySTR = implode(",", $inOLidsArray);
            $sql05 = "SELECT  t1.id,t3.fk_posts,t1.dttm,t2.`name`,t4.isdelivery, t2.fk_customers , t5.stage, t1.userid,t2.id,t1.fk_waiters 
                  FROM  (((orderlines t5 LEFT JOIN orders t1 ON t5.fk_orders=t1.id) LEFT JOIN `accounts` t2 ON t1.fk_accounts=t2.id) LEFT JOIN  `tables` t3 ON t2.fk_tables=t3.id)
                LEFT JOIN posts t4 ON t3.fk_posts=t4.id  WHERE t5.id IN ($inOLArraySTR)";
        }
        
    }  //end    if($askedJobType!="doNothing")

    
    //DEBUG---------------------
    $myDebugData = "GoMakeParastatiko    sql05 is:  ". $conn->real_escape_string($sql05 );
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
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
    if($askedJobType == "doOLArray"){ $relevantIds = "ol:".implode(",", $inOLidsArray);}
    
    $accIds =  "acc:".$currAccountId."-ord:".$InOrdId."|";
    $currCustPlace = "INSIDE";
    
    if($currCustId!="1"){
        $sql20="SELECT t1.id, t1.`name`, t2.isinvoice, t3.afm,t3.doy,t3.profession,t3.address 
            FROM (customers t1 LEFT JOIN customertypes t2 ON t1.fk_customertypes=t2.id) LEFT JOIN custdetails t3 ON t3.fk_customers=t1.id WHERE t1.id='$currCustId'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $custName  = $row20[1];
            $custIsInvoice = $row20[2];
            $custAFM  = $row20[3];
            $custDOY  = $row20[4];
            $custprof = $row20[5];
            $custaddress = $row20[6];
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
    
  
    //DEBUG---------------------
    $myDebugData = " GoMakeParastatiko   sql25 is:  ". $conn->real_escape_string($sql25 );
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
   
    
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
           waitername,fk_customers,postid,shortname) 
            VALUES ('$currOrderDttm','$parSeiraId','$parNewNum','$parNAME','','$custName','$custAFM','$custprof','$custaddress','$custDOY','$relevantIds','$accIds','$currOrderTblName',
            '$currOrderWaiter','$currCustId','$curPostId','$shortnamenum')";
    
    

    
    $conn->query($sql30);
    $newParastId = $conn->insert_id;
    
    
    
    
    //$inOLidsArray
    $OLsArr = array();
    //                   0      1         2        3                4         5                                                     6                  7          8 
    $sql35 = "SELECT t3.id,t4.`name`, t3.qty, t3.price,  t6.id AS vatId, t6.vatclass, ROUND(((t3.price*t6.val)/(100+t6.val)),2) AS vatAmmount,'0' AS isextra, t6.val AS vatVal    
                FROM accounts t1 LEFT JOIN  orders t2 ON t2.fk_accounts=t1.id LEFT JOIN  orderlines t3 ON t3.fk_orders=t2.id LEFT JOIN items t4 ON t3.fk_items=t4.id 
                LEFT JOIN itemprices t5 ON (t3.fk_items=t5.fk_items AND  t3.fk_pricelists = t5.fk_pricelists) LEFT JOIN vat t6 ON t5.fk_vat=t6.id  ";  
    if($askedJobType == "doOLArray"){  $sql35 .=" WHERE t3.id IN ($inOLArraySTR)";}
    if($askedJobType == "doOrder"){ $sql35 .=" WHERE t2.id='$InOrdId'";}
    if($askedJobType == "doAccount"){ $sql35 .=" WHERE t1.id='$inAccountId'";}
    
    
    //DEBUG---------------------
    $myDebugData = "    sql35 is:  ". $conn->real_escape_string($sql35 );
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    

    $rs35 = $conn->query($sql35);
    while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
        $row35[9] = array();
        array_push($OLsArr, $row35);
    }
    $rs35->free();
    
    
    $OLsArrSize = sizeof($OLsArr);
    for ($ol=0; $ol< $OLsArrSize; $ol++){
        $currOLId = $OLsArr[$ol][0];
        $currVatId = $OLsArr[$ol][4];
        $currVatClass = $OLsArr[$ol][5];
        $currVatVal = $OLsArr[$ol][8];
        $sql37 = "SELECT id,`name`,qty,price,'$currVatId' as vatId,'$currVatClass' as vatClass, ROUND(((price*$currVatVal)/(100+$currVatVal)),2) AS vatAmmount, '1' AS isextra, '$currVatVal' AS vatVal 
            FROM con_ol_remarks WHERE fk_orderlines='$currOLId'";
        
       /*
        //DEBUG---------------------
        $myDebugData = "    sql37 is:  ". $conn->real_escape_string($sql37 );
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        */
        
        
        $OLsArr[$ol][9] = array();
        $rs37 = $conn->query($sql37);  
        while ($row37 = $rs37->fetch_array(MYSQLI_NUM)) {
            //$OLsArr[$ol][9] = array();
            array_push(($OLsArr[$ol][9]), $row37);
        }
        $rs37->free();
    }
   
    
    
    
    $OLsArrSize = sizeof($OLsArr);
    $ParLinesArr = array();
    for ($ol=0; $ol< $OLsArrSize; $ol++){
        $cullParLine= array();
        for ($i=0; $i<9; $i++){  $cullParLine[$i] = $OLsArr[$ol][$i];  }  
        array_push($ParLinesArr, $cullParLine);
        
        $olRemArrSize = sizeof($OLsArr[$ol][9]);
        for ($remln=0; $remln< $olRemArrSize; $remln++){
            $cullParLine= array();
            for ($i=0; $i<9; $i++){  $cullParLine[$i] = $OLsArr[$ol][9][$remln][$i];  }
            array_push($ParLinesArr, $cullParLine);
        }
    }//end for ol2
    
    $OLsArr= array();
  
    
    
    
    
    
    
    //$newParastId
    $ParLinesInsertSql ="INSERT INTO parlines (fk_parastatika,fk_orderlines,itemname,qty,price,fk_vat,vatclass,vatammount,isextra,vatval) VALUES ";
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
        $ParLinesInsertSql .="('$newParastId','$pOLid','$pOLname','$pOLqty','$pOLprice','$pOLvatid','$pOLvatclass','$pOLvatammount','$pOLisextra','$pOLvatval')," ;
    }
    $ParLinesInsertSql =  substr($ParLinesInsertSql, 0, -1);
    
    if($ParLinesArrSize>0){
       $conn->query($ParLinesInsertSql);
    }
   
    //DEBUG---------------------
    $myDebugData = " GoMakeParastatiko newParastId:$newParastId  ParLinesInsertSql is:  ". $conn->real_escape_string($ParLinesInsertSql);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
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
    //$sql50 = "SELECT DISTICT(shortname),id FROM parastatika t1 LEFT JOIN parlines t2 ON t2.fk_parastatika=t1.id WHERE  "
    
    
    /*
    //DEBUG---------------------
    $myDebugData = "GoMakeParastatiko newParastId:$newParastId    sql55 is:  ". $conn->real_escape_string($sql55 );
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    $conn->close();
    
    
    return $newParastId;
}
//require ("morefunctions.php");

















/*
function PrintReportToPOSPrinter($inPrintArr){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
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
            $outText  .= CenterStringToWidth($currLogoLine,40)."\n";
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
        }//end if  to type
        
        
        $CurrNumOfDataLines = sizeof($inPrintArr[$n][2]);
        for ($d=0; $d< $CurrNumOfDataLines; $d++){
            if($CurrBlockNumOfColumns==2){
                $outText  .= CenterStringToWidth($inPrintArr[$n][2][$d][0],25);
                $outText  .= sprintf("%15s", $inPrintArr[$n][2][$d][1])."\n";
            }
            if($CurrBlockNumOfColumns==3){
                $outText  .= CenterStringToWidth($inPrintArr[$n][2][$d][0],18);
                $outText  .= sprintf("%11s", $inPrintArr[$n][2][$d][1]);
                $outText  .= sprintf("%11s", $inPrintArr[$n][2][$d][2])."\n";
            }
        }//end for d
        $outText  .= '------------------------------------------'."\n";
        
        
        if($currBlockTotalsPrType!="0"){
            if($CurrBlockNumOfColumns==2){
                $outText  .= CenterStringToWidth($inPrintArr[$n][3][0],25);
                $outText  .= CenterStringToWidth($inPrintArr[$n][3][1],15)."\n";
            }
            if($CurrBlockNumOfColumns==3){
                $outText  .= CenterStringToWidth($inPrintArr[$n][3][0],18);
                $outText  .= CenterStringToWidth($inPrintArr[$n][3][1],11);
                $outText  .= CenterStringToWidth($inPrintArr[$n][3][2],11)."\n";
            }
            $outText  .= '------------------------------------------'."\n";
            
        }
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
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $address = $row100[1];     }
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
    
 
}


*/





function  LogDebugData($inStrData){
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
    
    
    return $result;
}






//   send_debug_syslog     send_remote_syslog

function send_debug_syslog($message, $component = "rst", $program = "rsystem3") {
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $LogSrv_HOSTNAME = $GLOBALS['LogSrvHost'];
    $LogSrv_PORT =  $GLOBALS['LogSrvPort'];
    
    if($LogSrv_HOSTNAME!="0.0.0.0"){
    $sock0 = socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
    foreach(explode("\n", $message) as $line) {
        $syslog_message = "<22>" . date('M d H:i:s ') . $program . ' ' . $component . ': ' . $line;
        socket_sendto($sock0, $syslog_message, strlen($syslog_message), 0, $LogSrv_HOSTNAME, $LogSrv_PORT);
    }
    socket_close($sock0);
    }
}













?>