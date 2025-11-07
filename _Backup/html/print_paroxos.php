<?php
session_start();

$ok=1;
$lifetime=18000;

$currentusrid = '1';
$currCustomerId = '1';

setcookie(session_name(),session_id(),time()+$lifetime);
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
    // $currCustomerId = $_SESSION['cust_id'];
    $ok=1;
}

$outText="";
$outTextPR="";

require ("RSfunctions.php");

$debugONprPar = "0";



$parId = "NONE";
$inParId ="-1";
$inArr = array();
try {
    $parId = $argv[1];
} catch (Exception $e) {
    //DO NOTHING
}


if($parId!='' && $parId!="NONE" && $parId>0){
    $inParId = $parId;
}


$isOriginalOrReprint = "1";  // 1 Original  0 Reprint 





$DB_ARRAY = getGlobalDbSettings();
$DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
$conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
if ($conn->connect_error) {
    trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
}
$sql1 = "SET NAMES 'utf8'";
$conn->query($sql1);



if($debugONprPar=="1" ){
   // $conn->query("DELETE FROM temp;");
    $debugTXT = "#########     RS PRINT_PAROXOS Begin  ########   inParId:$inParId   ################################### ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}


$ParoxosOK="0";
$isMydata="0";
$directMyData="0";
$currParMark = "0";
$PAROXOSID = "1";   //1  =NONE

$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
$rs100->free();


$sql10 = "SELECT t1.id,t1.mydatamark, t2.id AS sId, t2.directmydata AS sDirectM  , t3.id AS tId, t3.mydata AS pMyData , t1.paroxosok 
            FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id  LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id
            WHERE t1.id='$inParId'";
$rs10 = $conn->query($sql10);
while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
    $isMydata =  $row10[5];
    $directMyData =  $row10[3];
    $currParMark =  $row10[1];
    $ParoxosOK = $row10[5];
    
}
$rs10->free();


if($isMydata=="0"){
    $directMyData="0";
}


if($PAROXOSID>1){
    $isMyData ="0";
    $directMyData="0";
}




if($debugONprPar=="1" ){
    //$conn->query("DELETE FROM temp;");
    $debugTXT = "#########     RS PRINT_PAROXOS   PAROXOSID:$PAROXOSID   ParoxosOK:$ParoxosOK  ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}




if($ParoxosOK=="1"){ 
    $isOriginalOrReprint="0";  // 1 Original  0 Reprint 
}






if($PAROXOSID=="2" && $ParoxosOK=="0"){
    if($debugONprPar=="1" ){
        $debugTXT = "RSF PRINT_PAROXOS TESAE  GetMyDataMARKCommand for parast id:  $inParId  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    $GetParoxosSignCommand="php paroxos_tesae.php ".$inParId." > /dev/null &";
    exec($GetParoxosSignCommand);
    sleep(3);
    
}//end if directmydata




if($PAROXOSID=="3"  && $ParoxosOK=="0"){
    if($debugONprPar=="1" ){
        $debugTXT = "RSF PRINT_PAROXOS IMPACT  GetMyDataMARKCommand for parast id:  $inParId  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    $GetParoxosSignCommand="php paroxos_impact.php INVOICE ".$inParId." > /dev/null &";
    exec($GetParoxosSignCommand);
    sleep(3);
    
}//end if directmydata





if($PAROXOSID=="4"  && $ParoxosOK=="0"){
    if($debugONprPar=="1" ){
        $debugTXT = "RSF PRINT_PAROXOS INVOICEPORTAL  for parast id:  $inParId  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    //$GetParoxosSignCommand="php paroxos_invportal.php INVOICE ".$inParId." > /dev/null &";
    $GetParoxosSignCommand="php paroxos_invportal.php INVOICE $inParId > /dev/null &";
    
    exec($GetParoxosSignCommand);
    sleep(3);
    
}//end if directmydata








$conn->close();








//$PrintParastatikoCommand="php PRPAR_MAIN.php ".$inParId." > /dev/null &";
$PrintParastatikoCommand="php PRPAR_MAIN.php  $inParId  $isOriginalOrReprint > /dev/null &";
exec($PrintParastatikoCommand);
usleep(500000);



?>