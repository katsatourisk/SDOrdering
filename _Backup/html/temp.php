<?php
session_start();

//mHeaders.put("Content-Type", "application/json");

ini_set('default_charset', 'utf-8');
$ok=0;
$lifetime=18000;
setcookie(session_name(),session_id(),time()+$lifetime);

require ("RSfunctions.php");

$param = "NONE";
$inParamsArr = array();
$resultArr =  array();

$mypost = file_get_contents('php://input');
$MyJData = json_decode(stripslashes($mypost));







$ok=1;
$inParamsArr =  $MyJData;



if($ok==1){
 
    $myJsonData =  json_encode($inParamsArr);
    
    $serverIP = $_SERVER["SERVER_ADDR"];
    $DebugText = "RSystem_TEMP from iHost at $serverIP  POST  data:   $myJsonData ";
    send_debug_syslogFromNonSession($DebugText);
    
    
    echo $myJsonData;
}




if($ok=='0'){
    //echo "ERROR!!!!";
    $resultArr =  array();
    $resultArr[0] = "NO DATA";
    $resultArr[1] = "";
    echo json_encode($resultArr);
}




?>