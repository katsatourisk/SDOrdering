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


$InMsdId ="-1";
$InPrinterFLT ="-1";
$InTitle ="";
$InTxt = "";


try {
    $InMsdId = $argv[1];
} catch (Exception $e) {
    //DO NOTHING
}


//echo("InMsdId: ".$InMsdId);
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



$sql05 = "SELECT id,Title,msgtext,printerflt FROM kmessages WHERE id='$InMsdId'";
//echo($sql05);
//echo('</br>');


//DEBUG---------------------
$myDebugData = "sql05 size is: ".$sql05;
$mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
$conn->query($mydebugsql);


$rs05 = $conn->query($sql05);
while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
    $InPrinterFLT = $row05[3];
    $InTitle = $row05[1];
    $InTxt = $row05[2];
}
$rs05->free();



$myPrintsArr = array();
$sql10 = "SELECT id,`name`,ip,port FROM printers WHERE isactive=1 AND ip!='0.0.0.0' AND id LIKE '$InPrinterFLT'";

//DEBUG---------------------
$myDebugData = "sql10 size is: ".$sql10;
$mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
$conn->query($mydebugsql);


$rs10 = $conn->query($sql10);
while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
    $row10[4]=$InTitle;
    $row10[5]=$InTxt;
    $row10[6]="";
    array_push($myPrintsArr, $row10);
}
$rs10->free();






$KITCHENPRINTS_NOTIME = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='KITCHENPRINTS_NOTIME';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $KITCHENPRINTS_NOTIME = $row100[1];     }
$rs100->free();





$myPrintsArrSize =  sizeof($myPrintsArr);

for ($prtxt=0; $prtxt< $myPrintsArrSize; $prtxt++){
    $outText  ="\n"."\n"."\n"."\n";
    $outText  .= "-----------------------------------------"."\n";
    $outText  .= chr(27).chr(33).chr(16);
    $outText  .= "             ΣΗΜΕΙΩΣΗ  - NOTE!          "."\n";
    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= "-----------------------------------------"."\n";
    if($KITCHENPRINTS_NOTIME=="0"){
        $outText  .= ' ΗΜΝΙΑ-ΩΡΑ:'.sprintf("%-14s",fixUTF8StringFor437Printer($currOrderTime)). "\n";
    }
    $outText  .= '------------------------------------------'."\n";
    $outText  .= chr(27).chr(33).chr(16);
    $outText  .=  $myPrintsArr[$prtxt][4] .    "\n";
    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= '------------------------------------------'."\n";
    $outText  .=  $myPrintsArr[$prtxt][5] .    "\n";
    $outText  .= '------------------------------------------'."\n";
    $outText  .= '         ΤΗΑΝΚ YOU!  ΕΥΧΑΡΙΣΤΩ!           '."\n";
    $outText  .= '------------------------------------------'."\n";

    $myPrintsArr[$prtxt][6] = $outText;
}//end for $prtxt

$conn->close();


for ($prtxt=0; $prtxt< $myPrintsArrSize; $prtxt++){
    
    $newStr3 = fixUTF8StringFor437Printer($myPrintsArr[$prtxt][6]);
    $newStr3.= "\n"."\n";
    $newStr4 = $newStr3.chr(10).chr(10).chr(27).'i';
    $newStr4  .= chr(27).chr(66).chr(1).chr(2);    //beep!!!!
    
    $address = $myPrintsArr[$prtxt][2];
    $port =  $myPrintsArr[$prtxt][3];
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
}


?>