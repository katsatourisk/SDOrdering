<?php
session_start();

$ok=0;
$lifetime=18000;

$currentusrid = '1';


setcookie(session_name(),session_id(),time()+$lifetime);
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
    $ok=1;
}



require ("RSfunctions.php");
$DebugON="1";



$DataArr = array();
$DataArr = $_SESSION['data'];



error_log("PRINT_Z_REPORT GO================= ",0);   



$debugPar ="NONE";

try {
    $debugPar= $_GET['debugParam'];
    if($debugPar=="TEST"){
        $ok=1;
    }
}catch (Exception $e1) {
    //echo $e->errorMessage();
}





$DB_ARRAY = getGlobalDbSettings();
$DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
$conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
if ($conn->connect_error) {
    trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
}
$sql1 = "SET NAMES 'utf8'";
$conn->query($sql1);




if($DebugON=="1"){
    $myDebugText = "PRINT_Z_REPORT GO================= ";
    $myDebugData = $conn->real_escape_string($myDebugText);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
}





$USERID="1";

$inPrintArr = array();
$inPrintArr= $DataArr;



//LOGO ------------------------------------------------------------------------------
$outText  = "\n";
$outText  .= chr(27).chr(33).chr(0);
$outText  .= '------------------------------------------'."\n";

$outText  .= chr(27).chr(33).chr(16);

$sql10 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'LOGO_LINE_%' order BY `param`";
$rs10 = $conn->query($sql10);
while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
    $currLogoLine = $row10[1];
    
    /*
     if(mb_strlen($currLogoLine, "UTF-8") >3){
     $outText  .= CenterStringToWidth($currLogoLine,40)."\n";
     
     }
     */
    
    if((strlen($currLogoLine))>2){
        //array_push($LogoArr, $row10);
        // $outText  .= CenterStringToWidth($currLogoLine,40)."\n";
        $outText  .= $currLogoLine."\n";
    }
    
}
$rs10->free();

$outText  .= chr(27).chr(33).chr(0);
$outText  .= '------------------------------------------'."\n";


$inPrintArrSize = sizeof($inPrintArr);


if($DebugON=="1" ){
    $DebugTxt = $conn->real_escape_string("ZREPORT inPrintArrSize: $inPrintArrSize"  );
    $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    
}





for ($n=0; $n< $inPrintArrSize; $n++){
    $currBlockTitle  =  $inPrintArr[$n][0][0];
    $currBlockTitlePrType = $inPrintArr[$n][0][1];
    $currBlockCOLUMNSPrType = $inPrintArr[$n][0][2];
    $currBlockTotalsPrType = $inPrintArr[$n][0][3];
    
    $outText  .= CenterStringToWidth($currBlockTitle,40)."\n";
    $outText  .= '------------------------------------------'."\n";
    
    //COLUMN TITLES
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
        //            0123456789012345678901234567890123456789
    }//end if  to type
    
    
    
    //DATA LINES
    $CurrNumOfDataLines = sizeof($inPrintArr[$n][2]);
    for ($d=0; $d< $CurrNumOfDataLines; $d++){
        if($CurrBlockNumOfColumns==2){
            $outText  .= LeftStringToWidth($inPrintArr[$n][2][$d][0],25);
            $outText  .= RightStringToWidth($inPrintArr[$n][2][$d][1],15). "\n";
            // $outText  .= sprintf("%-25s", $inPrintArr[$n][2][$d][0]);
            //$outText  .= sprintf("%15s", $inPrintArr[$n][2][$d][1]) . "\n";
        }
        if($CurrBlockNumOfColumns==3){
            $outText  .= LeftStringToWidth($inPrintArr[$n][2][$d][0],22);
            $outText  .= RightStringToWidth($inPrintArr[$n][2][$d][1],9);
            $outText  .= RightStringToWidth($inPrintArr[$n][2][$d][2],8)."\n";
            
            //$outText  .= sprintf("%-18s", $inPrintArr[$n][2][$d][0]);
            //$outText  .= sprintf("%11s", $inPrintArr[$n][2][$d][1]);
            //$outText  .= sprintf("%11s", $inPrintArr[$n][2][$d][2])."\n";
        }
    }//end for d
    
    
    
    
    //TOTALS
    if($currBlockTotalsPrType!="0"){
        if($CurrBlockNumOfColumns==2){
            $outText  .= CenterStringToWidth($inPrintArr[$n][3][0],25);
            $outText  .= RightStringToWidth($inPrintArr[$n][3][1],15)."\n";
        }
        if($CurrBlockNumOfColumns==3){
            $outText  .= CenterStringToWidth($inPrintArr[$n][3][0],18);
            $outText  .= RightStringToWidth($inPrintArr[$n][3][1],11);
            $outText  .= RightStringToWidth($inPrintArr[$n][3][2],11)."\n";
        }
        //$outText  .= '------------------------------------------'."\n";
        
    }
    $outText  .= '------------------------------------------'."\n";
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
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $port = $row100[1];     }
$rs100->free();




if($DebugON=="1" ){
    $DebugTxt = $conn->real_escape_string("ZREPORT TEXT: $newStr4"  );
    $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
    $conn->query($debugSql);
    
}







$conn->close();



/*
 usleep(300);
 if($address!="" && $address!="0.0.0.0"){
 //LogDebugData("___PARAST PRINT TCP SOCKET GO ".$address."   ".$port);
 try {
 
 
 $fp=pfsockopen($address,$port,$errno, $errstr, 15);
 stream_set_timeout($fp, 30);
 if (!$fp) {
 LogDebugData("PARAST PRINT TCP SOCKET ERROR ".$errstr);
 }else{
 fputs($fp,$newStr4);
 }
 fclose($fp);
 
 } catch (Exception $e) {
 // $debugTxt = "SOCKET PROBLEM_>   ".$e->getMessage() . "\n";
 LogDebugData("ZPRINT TCP SOCKET PROBLEM ".$e->getMessage());
 }
 }
 */



/*
if($address!="" && $address!="0.0.0.0"){
    try {
        $sock = socket_create(AF_INET, SOCK_STREAM, 0);
        socket_connect($sock , $address , $port);
        $message = $newStr4;
        socket_send ( $sock , $message , strlen($message) , 0);
        socket_close($sock);
    } catch (Exception $e) {
        $debugTxt = "SOCKET PROBLEM_>   ".$e->getMessage() . "\n";
        error_log($debugTxt,0);
    }
}
*/





usleep(300);

error_log("PRINT_Z_REPORT TCP SOCKET ERROR   IP:$address      port:  $port  ",0);  



if($address!="" && $address!="0.0.0.0"){
    try {
        $fp1=pfsockopen($address,$port,$errno, $errstr, 15);
        stream_set_timeout($fp1, 30);
        if (!$fp1) {
            error_log("PRINT_Z_REPORT TCP SOCKET ERROR ".$errstr,0);   
        }else{
            fputs($fp1,$newStr4);
        }
        fclose($fp1);  
    } catch (Exception $e) {
        error_log("PRINT_Z_REPORT ".$e->getMessage(),0);   
    }
    
    
}

usleep(300);



?>