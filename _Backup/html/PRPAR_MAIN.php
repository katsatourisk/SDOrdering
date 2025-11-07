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




$debugONPrintParast="0";









$parId = "NONE";
$inParId ="-1";
$isOriginalOrReprint ="0";    //1 Original  0 Reprint 
$inArr = array();
try {
    //var_dump($argv);
    $parId = $argv[1];
} catch (Exception $e) {
    //DO NOTHING
}

try {
    $isOriginalOrReprint = $argv[2];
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



if($debugONPrintParast=="1" ){
    // $conn->query("DELETE FROM `temp`");
    $debugTXT = "PRINTparastatika php BEGIN  inParId:$inParId   ########################################### ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}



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

$CurrParTypeIsTameiaki = "0";
$CurrParGroupID = "1";
$CurrParGroupNAME = "1";
$CurrParTableID = "1";

$directMyData="0";
$currParMark = "0";
$currParQurl = "NONE";

$CurrParTameiakiTableNum ="1";


$CurrParMyDataType = "0.0";

$Paroxos="0";
$Signature="";
$ParoxosError="0";
$isMyData="0";
$isParoxos="0";
$currParMyDataUid="NONE";


$sql15="SELECT t2.id, t3.id, t1.`name`, t1.`parnum`, t1.dttm, t1.relevant, t1.fk_customers, t1.cust_name, t1.cust_prof, t1.cust_address, t1.cust_afm, t1.cust_doy,
               UPPER(t1.tblname), t1.waitername , t3.isinvoice,  t1.cust_city , t3.eafdssparcode ,t2.seirastr  , t1.postid , t3.salesjournal,
               t3.is_tameiaki , t4.id, t4.`name`  , t1.fk_accounts , t2.directmydata  , t1.mydatamark  , IFNULL(t1.mydataqurl,'NONE') AS mydataQurl ,
               t1.fk_tables AS parTableId , t3.mydatatype AS InvMyDataType, t2.paroxos ,IFNULL(t1.signature,''), t1.par_connerror  , t1.mydata , t2.paroxos AS SeiraIsParoxos,
               t1.mydatauid 
               FROM (parastatika t1 LEFT JOIN parseires t2 ON  t1.fk_parseires=t2.id ) LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id LEFT JOIN pargroups t4 ON t2.fk_pargroups=t4.id
               WHERE t1.id=$inParId";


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
    $CurrParTypeIsTameiaki = $row15[20];
    $CurrParGroupID = $row15[21];
    $CurrParGroupNAME = $row15[22];
    $currParAccId =  $row15[23];
    $directMyData  =  $row15[24];
    $currParMark =  $row15[25];
    // if($currParMark=="0"){$currParMark = "Απώλεια Διασύνδεσης";}
    $currParQurl =  $row15[26];
    $CurrParTableID=  $row15[27];
    $CurrParMyDataType =  $row15[28];
    $Paroxos =  $row15[29];
    $Signature =  $row15[30];
    $ParoxosError =  $row15[31];
    $isMyData =  $row15[32];
    $isParoxos =  $row15[33];
    $currParMyDataUid =  $row15[34];
}
$rs15->free();






$PAROXOSID = "1";   //1  =NONE
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
$rs100->free();












//$CurrParRelevant  New Table------------------------------------------------------
$RelParArray = array("0");

$sql18 = "SELECT id,relparid FROM parastrelevant WHERE fk_parastatika= $inParId ";
$rs18 = $conn->query($sql18);
while ($row18 = $rs18->fetch_array(MYSQLI_NUM)) {
    array_push($RelParArray, $row18[1]);
}
$rs18->free();

$RelParArraySTR = implode(',', $RelParArray);

$RelParShortNamesArr = array("0");
$sql19 = "SELECT t1.id, CONCAT(t2.shortname,'-',t1.parnum)
            FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id
            WHERE t1.id IN ($RelParArraySTR)";

$rs19 = $conn->query($sql19);
while ($row19 = $rs19->fetch_array(MYSQLI_NUM)) {
    array_push($RelParShortNamesArr, $row19[1]);
}
$rs19->free();

$CurrParRelevant = implode(',', $RelParShortNamesArr);
$CurrParRelevant = substr($CurrParRelevant, 2);





if($debugONPrintParast=="1" ){
    $debugTXT = "PRINTparastatiko   directMyData:$directMyData   currParMark:$currParMark  currParQurl:$currParQurl  ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}






$currPrinterId = "0";
$printerTypeId="1";
$address = "0.0.0.0";
$port = "9100";
$sql40 = "SELECT t1.id, t2.`name` ,t2.ip,t2.port, t2.fk_printertypes ,t2.id AS printerId
                FROM con_parastprinters t1 LEFT JOIN printers t2 ON (t1.fk_printers = t2.id)
                WHERE t1.fk_parseires='$currParSeiraId' AND t1.fk_posts='$CurrParPostId' AND t2.isactive=1;";

$rs40 = $conn->query($sql40);
while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
    $address = $row40[2];
    $port =$row40[3];
    $printerTypeId = $row40[4];
    $currPrinterId = $row40[5];
}
$rs40->free();




if( $debugONPrintParast == "1"){
    $debugTXT = "PRINT_PARASTATIKA  id: $inParId  printerTypeId:$printerTypeId  CurrIsTameiaki:$CurrParTypeIsTameiaki   CurrParGroupNAME:$CurrParGroupNAME ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}




$TAMEIAKH_PRINTCOMMENTS = "1";
if($CurrParTypeIsTameiaki=="1"){
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'TAMEIAKH_PRINTCOMMENTS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $TAMEIAKH_PRINTCOMMENTS = $row100[1];     }
    $rs100->free();
    
}






//IF PRINTING ARE HANDLED BY ANDROID DEVICE.....
if($printerTypeId=="5"){
    
    if($debugONPrintParast=="1" ){
        $debugTXT = "PRINTparastatiko   printerTypeId:$printerTypeId   EXITING SCRIPT !!!!!!!  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    $conn->close();
    exit();
}







if($isOriginalOrReprint=="0"){
    //Reprint Of Anything
    $CurrParTypeIsTameiaki = "0";
    $printerTypeId = "1";
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'PROXEIRO_PRINTER_IP'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $address = $row100[1];     }
    $rs100->free();
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'PROXEIRO_PRINTER_PORT'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $port = $row100[1];     }
    $rs100->free();
    
   
}






//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

if($CurrParTypeIsTameiaki=="0" || $isOriginalOrReprint=="0"){
    require_once("PRPAR_POSPRINTERS.php");
}

if($CurrParTypeIsTameiaki=="1" && ($printerTypeId=="21" || $printerTypeId=="26") ){
    require_once("PRPAR_RBS.php");
}


if($CurrParTypeIsTameiaki=="1" && ($printerTypeId=="20") ){
    require_once("PRPAR_FISLINK.php");
}

if($CurrParTypeIsTameiaki=="1" && $printerTypeId!="21" && $printerTypeId!="26"  && $printerTypeId!="20"  ){
    require_once("PRPAR_OTHER.php");
    require_once("PRPAR_OLD.php");
}









//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++



/*
 $HELPPRINTERIP="0.0.0.0";
 $HELPPRINTERPORT="9100";
 if($CurrParTypeIsTameiaki=="1" && $CurrParGroupNAME=="ΣΥΝΔ.ΤΑΜΕΙΑΚΗ" && $printerTypeId=="9" ){
 $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'PROXEIRO_PRINTER_IP'";
 $rs100 = $conn->query($sql100);
 while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $HELPPRINTERIP = $row100[1];     }
 $rs100->free();
 
 $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'PROXEIRO_PRINTER_ADDRESS'";
 $rs100 = $conn->query($sql100);
 while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $HELPPRINTERPORT = $row100[1];     }
 $rs100->free();
 
 
 }
 */




$MIRROR_PARPRINTER_IP = "0.0.0.0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'MIRROR_PARPRINTER_IP'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $MIRROR_PARPRINTER_IP = $row100[1];     }
$rs100->free();

$MIRROR_PARPRINTER_PORT = "9100";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'MIRROR_PARPRINTER_PORT'";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $MIRROR_PARPRINTER_PORT = $row100[1];     }
$rs100->free();





//if( $debugONlog == "1"){   error_log("PRINT_PARASTATIKA  Send To Socket:  $address  port: $port    ",0);  }





if($debugONPrintParast=="1" ){
    $debugTXT = "RSF PRINTparastatiko   Send To Socket:  $address  port: $port   ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}





//#### IF DATABASE
if($printerTypeId=="6"){
    $currDttm = getCurrentMysqlDateTime();
    $currPrintData = $conn->real_escape_string($newStr4);
    $sql10 = "INSERT INTO printjobscloud (fk_printers,data,ip,port,dttm) VALUES ('$currPrinterId','$currPrintData','$address','$port','$currDttm')";
    $conn->query($sql10);
    $newPrintJobId = $conn->insert_id;
    
    $PRINTJOB_HISTORYREC_MIN = "0";
    $PRINTJOB_HISTORYREC_MIN = intval($newPrintJobId) - intval($PRINTJOB_HISTORYREC);
    
    $sqlDeletePrintJobs = "DELETE FROM printjobscloud WHERE id<$PRINTJOB_HISTORYREC_MIN AND isactive=0";
    $conn->query($sqlDeletePrintJobs);
    
    
    
}//END if($printerTypeId=="6"){






$conn->close();








//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
//OK MAIN PRINT COMMAND FOR ALL TYPES ---------------------------------------------------------------------------


if($printerTypeId!="6"){
    
    usleep(300);
    if($address!="" && $address!="0.0.0.0"){
        //if( $debugONlog == "1"){   error_log("___PARAST PRINT TCP SOCKET GO   addr: $address  port: $port    ",0);  }
        try {
            
            
            $fp=pfsockopen($address,$port,$errno, $errstr, 15);
            stream_set_timeout($fp, 30);
            if (!$fp) {
                error_log("PARAST PRINT TCP SOCKET ERROR ".$errstr,0);
            }else{
                fputs($fp,$newStr4);
            }
            fclose($fp);
            
            
        } catch (Exception $e) {
            // $debugTXT = "SOCKET PROBLEM_>   ".$e->getMessage() . "\n";
            error_log("PARAST PRINT TCP SOCKET PROBLEM ".$e->getMessage(),0);
        }
    }
}//END IF


//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
//+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++





if($MIRROR_PARPRINTER_IP!="" && $MIRROR_PARPRINTER_IP!="0.0.0.0"){
    usleep(300);
    // if( $debugONlog == "1"){   error_log("___MIRROR PARAST PRINT TCP SOCKET GO   addr: $MIRROR_PARPRINTER_IP  port: $MIRROR_PARPRINTER_PORT    ",0);  }
    try {
        
        
        $fp=pfsockopen($MIRROR_PARPRINTER_IP,$MIRROR_PARPRINTER_PORT,$errno, $errstr2, 15);
        stream_set_timeout($fp, 30);
        if (!$fp) {
            error_log("PARAST PRINT TCP SOCKET ERROR ".$errstr2,0);
        }else{
            fputs($fp,$newStr4);
        }
        fclose($fp);
        
        
    } catch (Exception $e) {
        // $debugTXT = "SOCKET PROBLEM_>   ".$e->getMessage() . "\n";
        error_log("PARAST PRINT TCP SOCKET PROBLEM ".$e->getMessage(),0);
    }
}








/*
 *
 * DEPRICIATED
 
 if($CurrParTypeIsTameiaki=="1" && $CurrParGroupNAME=="ΣΥΝΔ.ΤΑΜΕΙΑΚΗ" && $printerTypeId=="9" && $ONCASHREG_PRINTPAPERTOO=="1" && $AUTO_APODEIXI=="1"){
 sleep(1);
 if($HELPPRINTERIP!="" && $HELPPRINTERIP!="0.0.0.0"){
 try {
 $fp2=pfsockopen($HELPPRINTERIP,$HELPPRINTERPORT,$errno, $errstr, 15);
 stream_set_timeout($fp2, 30);
 if (!$fp2) {
 error_log("PARAST PRINT TCP SOCKET ERROR ".$errstr,0);
 }else{
 fputs($fp2,$newStr4PR);
 }
 fclose($fp2);
 } catch (Exception $e) {
 error_log("PARAST PRINT TCP SOCKET PROBLEM ".$e->getMessage(),0);
 }
 }
 
 
 
 
 }
 
 */









?>