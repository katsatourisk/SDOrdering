<?php
session_start();

$ok=0;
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

$debugONsql = "1";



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



$DB_ARRAY = getGlobalDbSettings();
$DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
$conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
if ($conn->connect_error) {
    trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
}
$sql1 = "SET NAMES 'utf8'";
$conn->query($sql1);



if($debugONsql=="1" ){
    //$conn->query("DELETE FROM temp");
    $debugTXT = "RS PRINT_PArMYDATA Begin  ########   inParId:$inParId   ######################## ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}



$doMydata="0";
$directMyData="0";
$currParMark = "0";
$PAROXOSID = "1";   //1  =NONE
$ParSeiraIsParoxos = "0";



$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
$rs100->free();



$sql10 = "SELECT t1.id, t1.mydatamark, t2.id AS sId, t2.directmydata AS sDirectM  , t3.id AS tId,  t3.mydata AS pMyData  ,  IFNULL(t3.mydata,'0') AS partMydata,
            t2.paroxos AS seiraIsParoxos 
            FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id  LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id   
            WHERE t1.id='$inParId'";
$rs10 = $conn->query($sql10);
while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
    $doMydata =  $row10[6];
    $directMyData =  $row10[3];
    $currParMark =  $row10[1];
    $ParSeiraIsParoxos =  $row10[7];
}
$rs10->free();



if($debugONsql=="1" ){
    $debugTXT = "RS PRINT_PArMYDATA AfterSQL10 isMyData: $doMydata   directMyData:$directMyData   currParMark:$currParMark ParSeiraIsParoxos:$ParSeiraIsParoxos";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}



if($doMydata=="0"){
    $directMyData="0";
}


if($PAROXOSID!="1" && $ParSeiraIsParoxos=="1"){
    $doMydata ="0";
    $directMyData="0";
}


if($debugONsql=="1" ){
    $debugTXT = "RS PRINT_PArMYDATA isMyData: $doMydata   directMyData:$directMyData   ParSeiraIsParoxos:$ParSeiraIsParoxos ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}



if($doMydata=="1" && $directMyData=="1" && $currParMark=="0"){
  
    /*
    if($debugONsql=="1" ){
        $debugTXT = "RSF PRINT_PArMYDATA   GetMyDataMARKCommand for parast id:  $inParId  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    */
    $GetMyDataMARKCommand="php mydata.php ".$inParId." > /dev/null &";
    exec($GetMyDataMARKCommand);
    sleep(4);
    
}//end if directmydata

$conn->close();




$PrintParastatikoCommand="php PRPAR_MAIN.php ".$inParId." > /dev/null &";
exec($PrintParastatikoCommand);
usleep(500000);



?>