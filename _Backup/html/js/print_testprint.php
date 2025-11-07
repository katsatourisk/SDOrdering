<?php

$ok=0;
$lifetime=18000;

$currentusrid = '1';
$currCustomerId = '1';

session_start();
setcookie(session_name(),session_id(),time()+$lifetime);
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
    $currCustomerId = $_SESSION['cust_id'];
    $ok=1;
}

require ("RSfunctions.php");


$InPrinterId ="-1";


try {
    $InPrinterId = $argv[1];
} catch (Exception $e) {
    //DO NOTHING
}


//echo("InMsdId: ".$InPrinterId);
//echo('</br>');


$currOrderTime =  getCurrentMysqlDateTime();
//echo("currOrderTime: ".$currOrderTime);
//echo('</br>');

$DB_ARRAY = getGlobalDbSettings();
$DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
$conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
if ($conn->connect_error) {
    trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
}
$sql1 = "SET NAMES 'utf8'";
$conn->query($sql1);

$PrName = "NONE";
$address = "0.0.0.0";
$port =  "9100";



$sql10 = "SELECT id,`name`,ip,port FROM printers WHERE isactive=1 AND ip!='0.0.0.0' AND id='$InPrinterId'";
$rs10 = $conn->query($sql10);
while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
    $PrName = $row10[1];
    $address = $row10[2];
    $port =  $row10[3];
    
}
$rs10->free();




$conn->close();



$outText  ="\n"."\n"."\n"."\n";
$outText  .= "-----------------------------------------"."\n";
$outText  .= chr(27).chr(33).chr(16);
$outText  .= "                PRINTER TEST             "."\n";
$outText  .= chr(27).chr(33).chr(0);
$outText  .= "-----------------------------------------"."\n";
$outText  .= $PrName."\n";
$outText  .= '------------------------------------------'."\n";
$outText  .= '         ΤΗΑΝΚ YOU!  ΕΥΧΑΡΙΣΤΩ!           '."\n";
$outText  .= '------------------------------------------'."\n";



$newStr3 = fixUTF8StringFor437Printer($outText);
$newStr3.= "\n"."\n";
$newStr4 = $newStr3.chr(10).chr(10).chr(27).'i';
$newStr4  .= chr(27).chr(66).chr(1).chr(2);    //beep!!!!

sleep(1);
if($address!="" && $address!="0.0.0.0"){
    try {
        $sock = socket_create(AF_INET, SOCK_STREAM, 0);
        socket_connect($sock , $address , $port);
        $message = $newStr4;
        socket_send ( $sock , $message , strlen($message) , 0);
        socket_close($sock);
    } catch (Exception $e) {
        //$debugTxt .= "SOCKET PROBLEM_>   ".$e->getMessage() . "\n";
        // $myDebugData =  mysql_real_escape_string("ERROR SOCKET ->>>>"  .$e->getMessage()  );
        // $sql99="INSERT INTO temp (`data`) VALUES ('PRINT TEXT  --->>>>    $myDebugData');";
        // mysql_query($sql99, $userdb);
        
    }
    
    
}


?>