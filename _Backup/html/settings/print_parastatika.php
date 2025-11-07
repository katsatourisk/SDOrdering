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


$parId = "NONE";
$inParId ="-1";
$inArr = array();
try {
    //var_dump($argv);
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


$PRINT_ZEROLINES = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'PRINT_ZEROLINES'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_ZEROLINES = $row100[1];     }
$rs100->free();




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


//PARASTATIKO DATA ---------------------------------------------------
$currParSeiraId = "-1";
$currParTypeId = "-1";
$currParName = "";
$currParNum = "";
$currParDttm = "";
$CurrParRelevant="";
$CurrParCustId="-1";
$CurrParCustName="";
$CurrParCustProff="";
$CurrParCustAddress="";
$CurrParCustAFM="";
$CurrParCustDOY="";
$CurrParTableName ="";
$CurrParWaiterName="";
$CurrParIsInvoice = "0";
$CurrParCustCity="";
$CurrParEAFDSScode="0";
$CurrParSeiraStr = "ΑΝΕΥ";
$CurrParPostId = "1";
$CurrParSALESJOURNAL = "1";
/*
$sql15 = "SELECT t2.id, t3.id, t1.`name`, t1.`parnum`, t1.dttm, t1.relevant, t1.fk_customers, t1.cust_name, t1.cust_prof, t1.cust_address, t1.cust_afm, t1.cust_doy,
               t1.tblname, t1.waitername , t3.isinvoice,  t1.cust_city , t3.eafdssparcode ,t2.seirastr  , t1.postid , t3.salesjournal
               FROM parastatika t1 LEFT JOIN parseires t2 ON (t1.fk_parseires=t2.id AND t1.id='$inParId') LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id ";
*/
$sql15="SELECT t2.id, t3.id, t1.`name`, t1.`parnum`, t1.dttm, t1.relevant, t1.fk_customers, t1.cust_name, t1.cust_prof, t1.cust_address, t1.cust_afm, t1.cust_doy,
               t1.tblname, t1.waitername , t3.isinvoice,  t1.cust_city , t3.eafdssparcode ,t2.seirastr  , t1.postid , t3.salesjournal
               FROM (parastatika t1 LEFT JOIN parseires t2 ON  t1.fk_parseires=t2.id ) LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id  
               WHERE t1.id='$inParId'";

$rs15 = $conn->query($sql15);
while ($row15 = $rs15->fetch_array(MYSQLI_NUM)) {
    $currParSeiraId = $row15[0];
    $currParTypeId = $row15[1];
    $currParName = $row15[2];
    $currParNum = $row15[3];
    $currParDttm= $row15[4];
    $CurrParRelevant= $row15[5];
    $CurrParCustId= $row15[6];
    $CurrParCustName= $row15[7];
    $CurrParCustProff= $row15[8];
    $CurrParCustAddress= $row15[9];
    $CurrParCustAFM= $row15[10];
    $CurrParCustDOY= $row15[11];
    $CurrParTableName= $row15[12];
    $CurrParWaiterName = $row15[13];
    $CurrParIsInvoice = $row15[14];
    $CurrParCustCity = $row15[15];
    $CurrParEAFDSScode = $row15[16];  
    $CurrParSeiraStr = $row15[17];
    $CurrParPostId  = $row15[18];
    $CurrParSALESJOURNAL = $row15[19];
}
$rs15->free();



$outText  .=    sprintf("%-35s",$currParName)."\n";
$outText  .=    "Αρ:". sprintf("%8s",$currParNum)."   Σειρά:".sprintf("%-10s",$CurrParSeiraStr)."\n";
$outText  .=    "Ημνία-ώρα:". sprintf("%-18s",$currParDttm)."\n";

if($CurrParIsInvoice=="1"){
    $outText  .= "Επωνυμία: ". sprintf("%-30s",fixUTF8StringFor437Printer($CurrParCustName))."\n";
    $outText  .= "Επάγγ.  : ". sprintf("%-30s",fixUTF8StringFor437Printer($CurrParCustProff))."\n";
    $outText  .= "Διεύθ.  : ". sprintf("%-30s",fixUTF8StringFor437Printer($CurrParCustAddress))."\n";
    $outText  .= "Πόλη    : ". sprintf("%-30s",fixUTF8StringFor437Printer($CurrParCustCity))."\n";
    $outText  .= "ΑΦΜ     : ". sprintf("%-11s",fixUTF8StringFor437Printer($CurrParCustAFM)) ."  ΔΟΥ:".  sprintf("%-12s",fixUTF8StringFor437Printer($CurrParCustDOY))."\n";
}
if($CurrParIsInvoice=="0" && $CurrParCustId!="1"){
    $outText  .= "Επωνυμία: ". sprintf("%-30s",fixUTF8StringFor437Printer($CurrParCustName))."\n";
    $outText  .= "Διεύθ.  : ". sprintf("%-30s",fixUTF8StringFor437Printer($CurrParCustAddress))."\n";
}
$outText  .= fixUTF8StringFor437Printer("Τραπεζι: "). sprintf("%-31s",fixUTF8StringFor437Printer($CurrParTableName))."\n";
//$outText  .= "Σερβιτ:  ". sprintf("%-31s",fixUTF8StringFor437Printer($CurrParWaiterName))."\n";
$outText  .= "Σερβιτ:  ". $CurrParWaiterName."\n";

//$outText  .= "Σχετ Παρ: ". sprintf("%-31s",$CurrParRelevant)."\n";
$outText  .= "Σχετ Παρ: ". $CurrParRelevant."\n";

//ITEMS DATA ----------------------------------------------------
$outText  .= '------------------------------------------'."\n";
$outText  .= 'ΕΙΔΟΣ               ΠΟΣ     ΑΞΙΑ       ΦΠΑ'."\n";
$outText  .= '------------------------------------------'."\n";

$sql20 = "SELECT LEFT(itemname,18), qty, price,TRUNCATE(vatval, 1)  FROM parlines WHERE fk_parastatika='$inParId'";
if($PRINT_ZEROLINES=="0"){
    $sql20 = "SELECT LEFT(itemname,18), qty, price,TRUNCATE(vatval, 1)  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0";
    
}

/*
//DEBUG---------------------
$myDebugData = "    sql20 is:  ".  $conn->real_escape_string($sql20);
$mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
$conn->query($mydebugsql);
*/

$rs20 = $conn->query($sql20);
while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
    $parlineItemName = $row20[0];
    $parlineQty = $row20[1];
    $parlinePrice = $row20[2];
    $parlineVatval = $row20[3];
    $outText  .=  sprintf("%-18s",fixUTF8StringFor437Printer($parlineItemName)) ." ".  sprintf("%7.3f", $parlineQty)." ";
    $outText  .= sprintf("%6.2f", $parlinePrice) ."  ";
    $outText  .=  sprintf("%3.1f", $parlineVatval) ."%" ;
    $outText  .= "\n";
}
$rs20->free();


//Totals Part -------------------------------------------------------------------------

$ParastTotal = "0";
$sql25 = "SELECT count(id),sum(price) FROM parlines WHERE fk_parastatika = '$inParId'";
$rs25 = $conn->query($sql25);
while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
    $ParastTotal = $row25[1];
}
$rs25->free();
//$outText  .= $RECEIPT_FOOTER_TEXT."\n";




if($CurrParEAFDSScode!="188"){   //IF NOT DELTIO PARAGGELIAS
    $outText  .= '------------------------------------------'."\n";
    $outText  .= chr(27).chr(33).chr(16);
    $outText  .= fixUTF8StringFor437Printer("ΣΥΝΟΛΟ:").":               ".sprintf("%6.2f", $ParastTotal)."\n";
    $outText  .= chr(27).chr(33).chr(0);
}


$outText  .= '------------------------------------------'."\n";



// Analysi FPA Part -------------------------------------------------------------------------
if($CurrParIsInvoice=="1"){
    $outText  .= "ΑΝΑΛΥΣΗ ΦΠΑ (ΦΠΑ%-ΦΤΕΟ-ΦΠΑ)" ."\n";
    $sql30 = "SELECT vatval,(SUM(price) -SUM(vatammount)) AS fteo, SUM(vatammount) FROM parlines WHERE fk_parastatika='$inParId' GROUP BY vatval ORDER BY vatval";
    
    //DEBUG---------------------
    $myDebugData = "    sql30 is:  ".  $conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        $posostoFpa = $row30[0];
        $fteo =  $row30[1];
        $posoFPA = $row30[2];
        $outText  .=  sprintf("%3.1f", $posostoFpa) ."%" ;
        $outText  .= sprintf("%6.2f", $fteo) ."  ";
        $outText  .= sprintf("%6.2f", $posoFPA) ."  ";
        $outText  .= "\n";
    }
}


//FOOTER Part -------------------------------------------------------------------------
$RECEIPT_FOOTER_TEXT = "0";
$sql100 = "SELECT id,LEFT(`value`,40) FROM generalparams WHERE `param`='RECEIPT_FOOTER_TEXT'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $RECEIPT_FOOTER_TEXT = $row100[1];     }
$rs100->free();
$outText  .= $RECEIPT_FOOTER_TEXT."\n";


$outText  .= '------------------------------------------'."\n";
$sql90 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'FOOTER_REMARK_&' order BY `param`";
$rs90 = $conn->query($sql90);
while ($row90 = $rs90->fetch_array(MYSQLI_NUM)) {
    $currFotter= $row90[1];
    if((strlen($currFotter))>2){
        //array_push($FooterArr, $row90);
        $outText  .= $currFotter."\n";
    }
}
$rs90->free();




//EAFDSS  Part -------------------------------------------------------------------------
$ALGOBOX_SYMBOLS = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'ALGOBOX_SYMBOLS'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ALGOBOX_SYMBOLS = $row100[1];     }
$rs100->free();
if($ALGOBOX_SYMBOLS=="1"){
    $outText  .= "$*39"."\n";
    $outText  .= "$*38"."\n";
}



$EAFDSS_ETXT_ON = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'EAFDSS_ETXT_ON'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $EAFDSS_ETXT_ON = $row100[1];     }
$rs100->free();


if($EAFDSS_ETXT_ON=="1"){
    
    
    $EAFDSS_EXTXBEGIN = "[[";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'EAFDSS_EXTXBEGIN'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $EAFDSS_EXTXBEGIN = $row100[1];     }
    $rs100->free();
    
    $EAFDSS_EXTXEND = "]]";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'EAFDSS_EXTXEND'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $EAFDSS_EXTXEND = $row100[1];     }
    $rs100->free();
    
    $EAFDSS_ETXT_DELIMITER = ";";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'EAFDSS_ETXT_DELIMITER'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $EAFDSS_ETXT_DELIMITER = $row100[1];     }
    $rs100->free();
    
    $EAFDSS_AFM = ";";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'EAFDSS_AFM'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {   $EAFDSS_AFM = $row100[1];    }
    $rs100->free();
    
    $PELATIS_AFM = "000000000";
    if($CurrParCustId!="1"){$PELATIS_AFM = $CurrParCustAFM;}
    
    $EAFDSS_DTTM  = getEAFDSSDate($currParDttm);
    $EAFDSS_PARCODE =  $CurrParEAFDSScode;
    $EAFDSS_SEIRA = $CurrParSeiraStr;
    $EAFDSS_ARPARAST = $currParNum;
    
    $sql35 = "SELECT t1.vatclass, IFNULL((SUM(t2.price)-SUM(t2.vatammount)),'0') AS fteo, IFNULL(SUM(t2.vatammount),'0') AS fpa
                  FROM vat t1 LEFT JOIN parlines t2 ON (t2.fk_vat=t1.id AND t2.fk_parastatika='$inParId') GROUP BY t1.vatclass";
    $rs35 = $conn->query($sql35);
    while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
        $FoundVatClass = $row35[0];
        if($FoundVatClass=="Α"){$EAFDSS_POSOA = $row35[1] ;  $EAFDSS_AFPA= $row35[2];}
        if($FoundVatClass=="Β"){$EAFDSS_POSOB = $row35[1] ;  $EAFDSS_BFPA= $row35[2];}
        if($FoundVatClass=="Γ"){$EAFDSS_POSOC = $row35[1] ;  $EAFDSS_CFPA= $row35[2];}
        if($FoundVatClass=="Δ"){$EAFDSS_POSOD = $row35[1] ;  $EAFDSS_DFPA= $row35[2];}
        if($FoundVatClass=="Ε"){$EAFDSS_POSOE = $row35[1] ;}
        
        
        
    }
    $rs35->free();
    
    $EAFDSS_SYNOLO = $ParastTotal;
    
    if($CurrParEAFDSScode=="188"){
        $EAFDSS_POSOA = "0.00" ;  $EAFDSS_AFPA=  "0.00";
        $EAFDSS_POSOB =  "0.00" ;  $EAFDSS_BFPA=  "0.00";
        $EAFDSS_POSOC = "0.00" ;  $EAFDSS_CFPA=  "0.00";
        $EAFDSS_POSOD =  "0.00" ;  $EAFDSS_DFPA=  "0.00";
        $EAFDSS_POSOE = "0.00";
        $EAFDSS_SYNOLO =  "0.00";
    }
    
    
    $EAFDSS_NOMISMA = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'EAFDSS_NOMISMA'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {   $EAFDSS_NOMISMA = $row100[1];    }
    $rs100->free();
    
    //  $english_format_number = number_format($number, 2, '.', '');
    $EAFDSS_POSOA = number_format($EAFDSS_POSOA, 2, '.', '');
    $EAFDSS_POSOB = number_format($EAFDSS_POSOB, 2, '.', '');
    $EAFDSS_POSOC = number_format($EAFDSS_POSOC, 2, '.', '');
    $EAFDSS_POSOD = number_format($EAFDSS_POSOD, 2, '.', '');
    $EAFDSS_POSOE = number_format($EAFDSS_POSOE, 2, '.', '');
    $EAFDSS_AFPA = number_format($EAFDSS_AFPA, 2, '.', '');
    $EAFDSS_BFPA = number_format($EAFDSS_BFPA, 2, '.', '');
    $EAFDSS_CFPA = number_format($EAFDSS_CFPA, 2, '.', '');
    $EAFDSS_DFPA = number_format($EAFDSS_DFPA, 2, '.', '');
    $EAFDSS_SYNOLO = number_format($EAFDSS_SYNOLO, 2, '.', '');
    
    
    $dlm = $EAFDSS_ETXT_DELIMITER;
    $ETXT = $EAFDSS_EXTXBEGIN.$EAFDSS_AFM.$dlm.$PELATIS_AFM.$dlm.$dlm.$EAFDSS_DTTM.$dlm.$EAFDSS_PARCODE.$dlm.$EAFDSS_SEIRA.$dlm.$EAFDSS_ARPARAST.$dlm;
    $ETXT .= $EAFDSS_POSOA.$dlm.$EAFDSS_POSOB.$dlm.$EAFDSS_POSOC.$dlm.$EAFDSS_POSOD.$dlm.$EAFDSS_POSOE.$dlm.$EAFDSS_AFPA.$dlm.$EAFDSS_BFPA.$dlm.$EAFDSS_CFPA.$dlm.$EAFDSS_DFPA.$dlm;
    $ETXT .= $EAFDSS_SYNOLO.$dlm.$EAFDSS_NOMISMA.$EAFDSS_EXTXEND;
    
    
    /*
    //DEBUG---------------------
    $myDebugData = "    ETXT is:  ".  $conn->real_escape_string($ETXT);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    $outText  .= fixUTF8StringFor437Printer($ETXT)."\n";
    
}//end if $EAFDSS_ETXT_ON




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
$sql40 = "SELECT t1.id, t2.`name` ,t2.ip,t2.port FROM con_parastprinters t1 LEFT JOIN printers t2 ON (t1.fk_printers = t2.id)
                    WHERE t1.fk_parseires='$currParSeiraId' AND t1.fk_posts='$CurrParPostId' AND t2.isactive=1;";


$rs40 = $conn->query($sql40);
while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
    $address = $row40[2];
    $port =$row40[3];
}
$rs40->free();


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




?>