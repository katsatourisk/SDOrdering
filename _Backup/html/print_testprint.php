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


$PrinterTypeId = "1";

$sql10 = "SELECT id,`name`,ip,port,fk_printertypes FROM printers WHERE isactive=1 AND ip!='0.0.0.0' AND id='$InPrinterId'";
$rs10 = $conn->query($sql10);
while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
    $PrName = $row10[1];
    $address = $row10[2];
    $port =  $row10[3];
    $PrinterTypeId =  $row10[4];
    
}
$rs10->free();




$conn->close();



$outText  ="\n"."\n"."\n"."\n";
$outText  .= chr(27)."!"."\x00";
$outText  .= "-----------------------------------------"."\n";
$outText  .= chr(27).chr(33).chr(16);
$outText  .= "                PRINTER TEST             "."\n";
$outText  .= chr(27).chr(33).chr(0);

$outText  .= "-----------------------------------------"."\n";


$outText  .= $PrName."\n";
$outText  .= $address." : ".$port."\n";
$outText  .= "-----------------------------------------"."\n";




$outText  .= chr(27)."!"."\x08";
$outText  .= "PRINTER TEST EMPH   "."\n";
$outText  .= chr(27)."!"."\x00";


$outText  .= chr(27)."!"."\x10";
$outText  .= "PRINTER TEST DOUBLEH   "."\n";
$outText  .= chr(27)."!"."\x00";


$outText  .= chr(27)."!"."\x20";
$outText  .= "PRINTER TEST DOUBLEW   "."\n";
$outText  .= chr(27)."!"."\x00";



$outText  .= '------------------------------------------'."\n";
$outText  .= '         ΤΗΑΝΚ YOU!  ΕΥΧΑΡΙΣΤΩ!           '."\n";
$outText  .= '------------------------------------------'."\n";




if($PrinterTypeId=="1" || $PrinterTypeId=="5"  || $PrinterTypeId=="6"){
    $newStr3 = fixUTF8StringFor437Printer($outText);
}elseif($PrinterTypeId=="3" || $PrinterTypeId=="7"){
    $newStr3 =   iconv("UTF-8", "CP1253", $outText);
}else{
    $newStr3 = $outText;
}




//===================================  BARCODE 1D ================================================================

$newStr3  .= '---------BARCODE 1D'."\n";

$CurrUserSTR = "1234567890";
$newStr3 .= "\x1d\x77\x03";   # GS w 4
$BarCodeCurrAccountID = "#".$CurrUserSTR."#";
$newStr3 .= "\x1d\x6b\x49".chr(strlen($BarCodeCurrAccountID)).$BarCodeCurrAccountID."\x00";   # GS k 2
$newStr3.= "\n"."\n";

$newStr3  .= "\n";
$newStr3  .= '------------------------------------------'."\n";





//===================================  QRCODE TEST 01 ================================================================

$newStr3  .= '---------QRCODE TRY SmallUrl'."\n";


$myQrCodeSTR = "https://www.menulite.gr";
$myQrCodeSTRurl = str_replace('', '%20', $myQrCodeSTR);
//$myQrCodeSTRurl = rawurlencode($myQrCodeSTR);
$newStr3  .= qrCode($myQrCodeSTRurl);
$newStr3  .= '------------------------------------------'."\n";
$newStr3  .= "\n";
$newStr3  .= '------------------------------------------'."\n";



//===================================  QRCODE TEST 02 ================================================================

$newStr3  .= '---------QRCODE TRY MediumUrl'."\n";

$myQrCodeSTR = "https://einvoiceportaluat.impact.gr/v/EL039482602-2985092-80F6DF780635626773ECB5DD4DF2D74FFC19E05C-0E9F623D4E254E4493985E159F17601D";
//$myQrCodeSTRurl = str_replace('', '%20', $myQrCodeSTR);
//$myQrCodeSTRurl = rawurlencode($myQrCodeSTR);
$newStr3  .= qrCode($myQrCodeSTRurl);
$newStr3  .= '------------------------------------------'."\n";
$newStr3  .= "\n";
$newStr3  .= '------------------------------------------'."\n";

//===================================  QRCODE TEST 02 ================================================================

$newStr3  .= '---------QRCODE TRY URL Bigger Than 256 chars'."\n";

$myQrCodeSTR = "https://einvoiceapiuat.impact.gr/TransmissionFailure?issuerTin=EL039482602&customerTin=&customerName=ΠΕΛΑΤΗΣ_ΛΙΑΝΙΚΗΣ&invoiceType=11.10&series=ANEY&number=144&dateIssued=20250206193609&totalAmount=8.50&totalNetAmount=6.86&totalVatAmount=1.64&internalId=1962&signature=e91084dc4b11efc92766e0e40ebd6a67b3d3e4db";
$myQrCodeSTRurl = str_replace(' ', '%20', $myQrCodeSTR);
//$myQrCodeSTRurl = rawurlencode($myQrCodeSTR);
$newStr3  .= "\n";
$newStr3  .= qrCode($myQrCodeSTRurl);
$newStr3  .= '------------------------------------------'."\n";
$newStr3  .= "\n";
$newStr3  .= '------------------------------------------'."\n";



//+++++++++++++++++++++++++++++++++++
$newStr3  .= '  ****  TEST END  **** '."\n";
$newStr3  .= '------------------------------------------'."\n";



$newStr3.= "\n"."\n";


//$newStr4 = $newStr3.chr(10).chr(10).chr(27).'i';
//$outText  .= chr(27)."i";
$newStr4 = $newStr3."\n\n". chr(27)."i";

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
















//===================================  QRCODE TEST 01 ================================================================

//--++++++++++++++++++++++++++++++++++++++++++
/*
 $newStr3  .="\x0a";
 $newStr3  .= "\x1c\x7d\x25";
 $newStr3  .= "\x1C";
 $newStr3  .="https://pyramidacceptors.com";
 $newStr3  .="\x0a";
 */



/*
 $newStr3  .= '---------QRCODE TRY 2'."\n";
 $newStr3  .=  "\x1d\x28\x6b\x04\x00\x31\x41\x32\x00";
 $newStr3  .=  "\x1d\x28\x6b\x03\x00\x31\x43\x03";
 $newStr3  .=  "\x1d\x28\x6b\x03\x00\x31\x45\x31";
 $newStr3  .=  "\x1d\x28\x6b\x03\x00\x31\x51\x30";
 */

/*
 GS "(k"  4 0 49 65 50 0
 GS "(k"  3 0 49 67  5
 GS "(k"  3 0 49 69 48
 GS "(k" 28 0 49 80 48 "https://stackoverflow.com/"
 GS "(k"  3 0 49 81 48
 
 */


/*
 $newStr3  .=  "\x1d\x6b"."4 0 49 65 50 0";
 $newStr3  .=  "\x1d\x6b"."3 0 49 67  5";
 $newStr3  .=  "\x1d\x6b"."3 0 49 69 48";
 $newStr3  .=  "\x1d\x6b"."28 0 49 80 48 https://stackoverflow.com/";
 $newStr3  .=  "\x1d\x6b"."3 0 49 81 48";
 */


/*
 *
 GS k   =   "\x1d\x6b"
 END OF TEXT  "x03"
 FS      \x1c
 NULL \x00
 I   \x49
 !   \x21
 (   \x28
 01  \x30\x31
 w   \x77
 k   \x6b
 
 
 
 //$qrcodeTestSTR = '\x1d(k\x04\x001A2\x00\x1d(k\x03\x001C\x04\x1d(k\x03\x001CQ\x1d(k=\x001P01111111111111111111111111111112222222222tyrytryryt12312312\x1d(k\x03\x001Q0';
//$outText  .= $qrcodeTestSTR;



 
 */
?>