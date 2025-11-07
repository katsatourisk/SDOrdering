<?php
session_start();
ini_set('max_execution_time', 300);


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



$debugONPrintParastatika = "0";



$parId = "NONE";
$inParId ="-1";
$inArr = array();
try {
    //var_dump($argv);
    $parId = $argv[1];
} catch (Exception $e) {
   //DO NOTHING
}


$isOriginalOrReprint ="0";    //1 Original  0 Reprint
try {
    $isOriginalOrReprint = $argv[2];
} catch (Exception $e) {
    //DO NOTHING
}


$skipTableTotalsCheck = "0";
try {
    $skipTableTotalsCheck = $argv[3];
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



if($debugONPrintParastatika=="1" ){
    //$conn->query("DELETE FROM `temp`");
    $debugTXT = "PRINTPARASTATIKA php BEGIN  inParId:$inParId   isOriginalOrReprint:$isOriginalOrReprint   skipTableTotalsCheck:$skipTableTotalsCheck   ########################################### ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}




//$ISMYDATA 
//$PAROXOSID
//ParGroupId- PrinterId - PrinterTypeId


$ISMYDATA= "0";
$ISPAROXOS = "0";
$PAROXOSID = "1";
$PARGROUP_ISECR = "0";
$currPrinterId = "1";
$printeTypeId = "1";

$sql10 = "SELECT  t1.id, t1.dttm, 
                t2.id AS parseiraId ,t2.`name` AS parseiraName, t2.directmydata AS parseiraIsMyData, t2.paroxos AS parseiraIsParoxos, 
                t3.id AS ptId, t3.`name` AS ptName, 
                t4.id as pgId, t4.`name` AS pgName, t4.isEcr AS ptIsEcr ,
                t6.id AS postId ,
                (SELECT fk_printers FROM con_parastprinters WHERE fk_parseires=t2.id AND fk_posts=t6.id) AS printersId 
          FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id 
            LEFT JOIN pargroups t4 ON t2.fk_pargroups=t4.id LEFT JOIN `tables` t5 ON t1.fk_tables=t5.id LEFT JOIN posts t6 ON t5.fk_posts=t6.id  
           WHERE t1.id='$inParId'";



if($debugONPrintParastatika=="1" ){
    // $conn->query("DELETE FROM `temp`");
    $debugTXT = "PRINTPARASTATIKA php  sql10:  $sql10 ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}




$rs10 = $conn->query($sql10);
while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
    $ISMYDATA = $row10[4];
    $ISPAROXOS = $row10[5];
    $PARGROUP_ISECR = $row10[10];
    $currPrinterId = $row10[12];
}
$rs10->free();


if($ISPAROXOS=="1"){   $ISMYDATA="0"; }
if($PARGROUP_ISECR=="1"){ $ISMYDATA="0";   $ISPAROXOS="0"; } 



$printeTypeId = "1";
if($ISPAROXOS=="0"){  
    
    $sql20 = "SELECT t1.id,t1.`name`,
                t2.id AS prtId, t2.`name` AS prtName
            FROM printers t1 LEFT JOIN printertypes t2 ON t1.fk_printertypes=t2.id
            WHERE t1.id=$currPrinterId";  
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $printeTypeId = $row20[2];
    }
    $rs20->free();
    
}








if($ISPAROXOS=="1"){    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
}







//###############################################################################################################3







$PrintParastatikoCommand="NOPRINTPARASTATIKOCOMMAND";
// Plain Paper Pos Printer 
if($ISPAROXOS=="0" &&  $ISMYDATA=="0" && $PARGROUP_ISECR=="0"){
    $PrintParastatikoCommand="php PRPAR_MAIN.php ".$inParId." > /dev/null &";
}


if($ISMYDATA=="1"){
    $PrintParastatikoCommand="php print_parastmydata.php ".$inParId." > /dev/null &"; 
}


if($ISPAROXOS=="1"){
    $PrintParastatikoCommand="php print_paroxos.php ".$inParId." > /dev/null &";  
}




if($PARGROUP_ISECR=="1"){
    if($printeTypeId=="21" || $printeTypeId=="26"){
        //IF MAT PROTOCOL
        //$PrintParastatikoCommand="php PRPAR_MATPROTOCOL.php ".$inParId." > /dev/null &";

        $PrintParastatikoCommand="php PRPAR_MATPROTOCOL.php $inParId  END > /dev/null &";
    }else{
        $PrintParastatikoCommand="php PRPAR_MAIN.php ".$inParId." 1 > /dev/null &";
    }  
}

   



if($isOriginalOrReprint=="0"){
    $PrintParastatikoCommand="php PRPAR_MAIN.php ".$inParId." 0  END> /dev/null &";
}
    




if($debugONPrintParastatika=="1" ){
    $debugTXT = "PRINTPARASTATIKA php   PrintParastatikoCommand:  $PrintParastatikoCommand ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}



$conn->close();
    
    
if($inParId>0){
    exec($PrintParastatikoCommand);
    usleep(100000);
}




?>