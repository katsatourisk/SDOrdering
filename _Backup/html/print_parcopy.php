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

$debugON = "0";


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




if($debugON=="1"){error_log("PRINT_PARCOPY GO!!!! ===================== id: $inParId",0);}




$DB_ARRAY = getGlobalDbSettings();
$DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
$conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
if ($conn->connect_error) {
    trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
}
$sql1 = "SET NAMES 'utf8'";
$conn->query($sql1);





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

$CurrIsTameiaki = "0";
$CurrParGroupID = "1";
$CurrParGroupNAME = "1";





$sql15="SELECT t2.id, t3.id, t1.`name`, t1.`parnum`, t1.dttm, t1.relevant, t1.fk_customers, t1.cust_name, t1.cust_prof, t1.cust_address, t1.cust_afm, t1.cust_doy,
               UPPER(t1.tblname), t1.waitername , t3.isinvoice,  t1.cust_city , t3.eafdssparcode ,t2.seirastr  , t1.postid , t3.salesjournal,
               t3.is_tameiaki , t4.id, t4.`name`  , t1.fk_accounts
               FROM (parastatika t1 LEFT JOIN parseires t2 ON  t1.fk_parseires=t2.id ) LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id LEFT JOIN pargroups t4 ON t2.fk_pargroups=t4.id
               WHERE t1.id=$inParId";




if( $debugON == "1"){ error_log("PRINT_PARCOPY  sql15:  $sql15 ",0); }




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
    
    $CurrIsTameiaki = $row15[20];
    $CurrParGroupID = $row15[21];
    $CurrParGroupNAME = $row15[22];
    
    $currParAccId =  $row15[23];
    
}
$rs15->free();




$printerTypeId="1";
$address = "0.0.0.0";
$port = "9100";


$PAPASTATIKA_PER_USER = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PROXEIRO_PRINTER_IP';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $address = $row100[1];     }
$rs100->free();


$PAPASTATIKA_PER_USER = "0";
$sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PROXEIRO_PRINTER_ADDRESS';";
$rs100 = $conn->query($sql100);
while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $port = $row100[1];     }
$rs100->free();




if( $debugON == "1"){     error_log("PRINT_PARCOPY  sql40:$sql40 ",0); }

if( $debugON == "1"){
    $DebugTxt = "PRINT_PARCOPY  id: $inParId  printerTypeId:$printerTypeId  CurrIsTameiaki:$CurrIsTameiaki   CurrParGroupNAME:$CurrParGroupNAME ";
    error_log($DebugTxt,0);
}












//###########################################################################################################
//################################ TAMEIAKH INFOCARINA ######################################################
//###########################################################################################################



if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΣΥΝΔ.ΤΑΜΕΙΑΚΗ" && $printerTypeId=="4"){
    if( $debugON == "1"){   error_log("INFOCARINA ++++++++++++++++++++++++",0);  }
    
    $outText  = "";
    
    
    $outText  .= "\"com\"";
    $outText  .= "-----------------------";
    $outText  .="\r\n";
    
    $outText  .= "\"com\"";
    $outText  .= "   ΤΡ:".$CurrParTableName;
    $outText  .="\r\n";
    
    $outText  .= "\"com\"";
    $outText  .= "-----------------------";
    $outText  .="\r\n";
    
    $outText  .="\r\n";
    //$CurrParTableName
    
    
    $sql20 = "SELECT UPPER(LEFT(itemname,20)), qty, price,TRUNCATE(vatval, 1), cashdep  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 ORDER BY id";
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $parlineItemName = $row20[0];
        $parlineQty = $row20[1];
        $parlinePrice = $row20[2];
        $parlineVatval = $row20[3];
        $parlineCashDep = $row20[4];
        
        if($parlinePrice>0){
            
            $parlineOneItemPrice =  $parlinePrice / $parlineQty ;
            // $parlineOneItemPrice2Dec = round($parlineOneItemPrice,2);
            
            $outText  .= mb_sprintfOEM("%-5s", "\"plu\"");
            $outText  .= mb_sprintfOEM("%-14s", " ");
            $outText  .= mb_sprintfOEM("%-24s", $parlineItemName);
            $outText  .= mb_sprintfOEM("%11.3f", $parlineQty);
            $outText  .= mb_sprintfOEM("%10.2f", $parlineOneItemPrice);
            $outText  .= mb_sprintfOEM("%9.2f", $parlineVatval);
            
            
            $parlineTMHMA = $parlineCashDep;
            /*
             $parlineTMHMA = "3";
             if($parlineVatval==6.5){$parlineTMHMA = "1";}
             if($parlineVatval==13){$parlineTMHMA = "2";}
             if($parlineVatval==36){$parlineTMHMA = "4";}
             if($parlineVatval==0){$parlineTMHMA = "5";}
             */
            
            $outText  .= mb_sprintfOEM("%2.0f", $parlineTMHMA);
            $outText  .="\r\n";
        }
        
        
    }
    $rs20->free();
    
    
    
    $ParastTotal = "0";
    $sql25 = "SELECT count(id),sum(price) FROM parlines WHERE fk_parastatika = '$inParId'";
    $rs25 = $conn->query($sql25);
    while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
        $ParastTotal = $row25[1];
    }
    $rs25->free();
    
    
    $outText  .="\r\n";
    //$outText  .= sprintf("%-11s", "\"to1\"");
    //$outText  .= sprintf("%7.2f", $ParastTotal);
    $outText  .= sprintf("%-7s", "\"to1\"");
    $outText  .= "1";
    $outText  .= sprintf("%10.2f", $ParastTotal);
    
    $outText  .="\r\n";
    // $outText  .="\r\n";
    
    //$newStr4 = $outText;
    $newStr4 = iconv("UTF-8", "CP1253", $outText);
    
    
}//end if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΣΥΝΔ.ΤΑΜ.INFOCARINA"){





















//###########################################################################################################
//################################  TAMEIAKH ELZAB     ######################################################
//###########################################################################################################



if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΣΥΝΔ.ΤΑΜΕΙΑΚΗ" && $printerTypeId=="5"){
    if( $debugON == "1"){   error_log("ELZAB ++++++++++++++++++++++++",0);  }
    
    $outText  = "";
    
    
    // $sql20 = "SELECT LEFT(itemname,20), qty, price,TRUNCATE(vatval, 1)  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 ORDER BY id";
    
    $sql20 = "SELECT UPPER(LEFT(t1.itemname,20)), t1.qty, t1.price, t1.cashdep AS cashDep, t2.val AS VatVal
                FROM parlines t1 LEFT JOIN vat t2 ON t1.fk_vat=t2.id
                WHERE t1.fk_parastatika='$inParId' AND t1.price!=0 ORDER BY t1.id";
    
    
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $parlineItemName = $row20[0];
        $parlineQty = $row20[1];
        $parlinePrice = $row20[2];
        $parlineCashDep = $row20[3];
        $parlineVatval = $row20[4];
        
        if($parlinePrice>0){
            
            $parlineOneItemPrice =  $parlinePrice / $parlineQty ;
            
            $outText  .=  "SL/";
            $outText  .=  $parlineItemName."//";
            $outText  .= mb_sprintfOEM("%.3f", $parlineQty)."/";
            $outText  .= mb_sprintfOEM("%.2f", $parlineOneItemPrice)."/";
            $outText  .=  $parlineCashDep."/";
            $outText  .=  $parlineVatval;
            $outText  .="\r\n";
        }
        
        
    }
    $rs20->free();
    
    $outText  .= "CM/-----------------------";
    $outText  .= "/ ΤΡ:".$CurrParTableName;
    $outText  .= "/-----------------------";
    $outText  .="\r\n";
    
    
    
    
    
    
    
    
    
    $outText  .="CR/1/0/CASH\r\n";
    
    //$newStr4 = $outText;
    $newStr4 = iconv("UTF-8", "CP1253", $outText);
    
    
}//end if($printerTypeId=="5"




















//###########################################################################################################
//################################ TAMEIAKH ADMATE_SETE     ######################################################
//###########################################################################################################


if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΣΥΝΔ.ΤΑΜΕΙΑΚΗ" && $printerTypeId=="6"){
    if( $debugON == "1"){   error_log("ADMATE_SETE ++++++++++++++++++++++++",0);  }
    
    
    $outText  = "K\r\n";
    
    
    // $sql20 = "SELECT LEFT(itemname,20), qty, price,TRUNCATE(vatval, 1)  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 ORDER BY id";
    
    $sql20 = "SELECT UPPER(LEFT(t1.itemname,20)), t1.qty, t1.price, t1.cashdep AS cashDep, t2.val AS VatVal ,t2.cashdep , t2.cashname
                FROM parlines t1 LEFT JOIN vat t2 ON t1.fk_vat=t2.id
                WHERE t1.fk_parastatika='$inParId' AND t1.price!=0 ORDER BY t1.id";
    
    if( $debugON == "1"){   error_log("sql20:  $sql20  ",0);  }
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $parlineItemName = $row20[0];
        $parlineQty = $row20[1];
        $parlinePrice = $row20[2]*100;
        $parlineCashDep = $row20[3];
        $parlineVatval = $row20[4];
        $parlineCashRegDep = $row20[5];
        $parlineCashRegName = $row20[4];
        
        $parlineTMHMA = "H".$parlineCashRegDep."R";
        
        
        if($parlinePrice>0){
            
            $parlineOneItemPrice =  $parlinePrice / $parlineQty ;
            
            
            
            
            $outText  .=  "\"".$parlineItemName."\"";
            $outText  .= mb_sprintfOEM("%.3f", $parlineQty)."*";
            $outText  .= mb_sprintfOEM("%.0f", $parlineOneItemPrice);
            
            /*
             $parlineTMHMA = "H2R";
             if($parlineVatval==6.5){$parlineTMHMA = "H1R";}
             if($parlineVatval==13){$parlineTMHMA = "H3R";}
             if($parlineVatval==36){$parlineTMHMA = "H4R";}
             */
            
            
            $outText  .=  $parlineTMHMA;
            $outText  .="\r\n";
        }
        
        
    }
    $rs20->free();
    
    $outText  .="1T\r\n";
    
    //$newStr4 = $outText;
    $newStr4 = iconv("UTF-8", "CP1253", $outText);
    
    
}//end if($printerTypeId=="5"



















//###########################################################################################################
//################################ TAMEIAKH TRIAS SAREMA     ################################################
//###########################################################################################################


if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΣΥΝΔ.ΤΑΜΕΙΑΚΗ" && $printerTypeId=="8"){
    if( $debugON == "1"){   error_log("SAREMA ++++++++++++++++++++++++",0);  }
    
    
    $outText  = "CLEAR\r\n";
    $outText  .=  "KEY REG\r\n";
    
    // $sql20 = "SELECT LEFT(itemname,20), qty, price,TRUNCATE(vatval, 1)  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 ORDER BY id";
    
    $sql20 = "SELECT UPPER(LEFT(t1.itemname,20)), t1.qty, t1.price, t1.cashdep AS cashDep, t2.val AS VatVal
                FROM parlines t1 LEFT JOIN vat t2 ON t1.fk_vat=t2.id
                WHERE t1.fk_parastatika='$inParId' AND t1.price!=0 ORDER BY t1.id";
    
    
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $parlineItemName = $row20[0];
        $parlineQty = $row20[1];
        $parlinePrice = $row20[2];
        $parlineCashDep = $row20[3];
        $parlineVatval = $row20[4];
        
        if($parlinePrice>0){
            
            $parlineOneItemPrice =  $parlinePrice / $parlineQty ;
            
            $outText  .=  "SALE ";
            $outText  .=  "DPT=$parlineCashDep , ";
            $outText  .=  "PRICE=$parlineOneItemPrice , ";
            $outText  .=  "DES='$parlineItemName' , ";
            $outText  .=  "QTY=$parlineQty ";
            $outText  .="\r\n";
            
        }
        
        
    }
    $rs20->free();
    
    
    $outText  .="FOOTER L1='-----------------------', L2='ΤΡΑΠ:".$CurrParTableName."'\r\n";
    
    
    
    $outText  .="CLOSE T=1\r\n";
    
    //$newStr4 = $outText;
    $newStr4 = iconv("UTF-8", "CP1253", $outText);
    
    
}//end if($printerTypeId=="5"





//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++















//###########################################################################################################
//################################     FISLINK TOTALS         ###############################################
//###########################################################################################################

if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΣΥΝΔ.ΤΑΜΕΙΑΚΗ" && $printerTypeId=="9" ){
    
    if( $debugON == "1"){   error_log("FISLINK_TOTALS   ++++++++++++++++++++++++",0);  }
    //*******************  PREPARE TEXT FOR TAMEIAKH ***************************************
    
    
    $outText  .= "\"com\"";
    $outText  .= "-----------------------";
    $outText  .="\r\n";
    
    $outText  .= "\"com\"";
    $outText  .= "   ΤΡ:".$CurrParTableName;
    $outText  .="\r\n";
    
    $outText  .= "\"com\"";
    $outText  .= "-----------------------";
    $outText  .="\r\n";
    
    $outText  .="\r\n";
    //$CurrParTableName
    
    
    $sql20 = "SELECT   UPPER(t2.cashname), '1', SUM(t1.price),TRUNCATE(t2.val, 1)  ,t2.id AS vatId, t1.cashdep
       FROM parlines t1 LEFT JOIN vat t2 ON t1.fk_vat=t2.id
       WHERE t1.fk_parastatika=$inParId
       GROUP BY  t2.id;
       ";
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $parlineItemName = $row20[0];
        $parlineQty = $row20[1];
        $parlinePrice = $row20[2];
        $parlineVatval = $row20[3];
        
        $parlineCashDep = $row20[5];
        
        if($parlinePrice>0){
            $parlineOneItemPrice =  $parlinePrice / $parlineQty ;
            $outText  .= mb_sprintfOEM("%-5s", "\"plu\"");
            $outText  .= mb_sprintfOEM("%-14s", " ");
            $outText  .= mb_sprintfOEM("%-24s", $parlineItemName);
            $outText  .= mb_sprintfOEM("%11.3f", $parlineQty);
            $outText  .= mb_sprintfOEM("%10.2f", $parlineOneItemPrice);
            $outText  .= mb_sprintfOEM("%9.2f", $parlineVatval);
            
            
            $parlineTMHMA = $parlineCashDep;
            /*
             $parlineTMHMA = "3";
             if($parlineVatval==6.5){$parlineTMHMA = "1";}
             if($parlineVatval==13){$parlineTMHMA = "2";}
             if($parlineVatval==36){$parlineTMHMA = "4";}
             if($parlineVatval==0){$parlineTMHMA = "5";}
             */
            $outText  .= mb_sprintfOEM("%2.0f", $parlineTMHMA);
            $outText  .="\r\n";
        }
        
        
    }
    $rs20->free();
    
    
    
    $ParastTotal = "0";
    $sql25 = "SELECT count(id),sum(price) FROM parlines WHERE fk_parastatika = '$inParId'";
    $rs25 = $conn->query($sql25);
    while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
        $ParastTotal = $row25[1];
    }
    $rs25->free();
    $outText  .="\r\n";
    $outText  .= sprintf("%-7s", "\"to1\"");
    $outText  .= "1";
    $outText  .= sprintf("%10.2f", $ParastTotal);
    $outText  .="\r\n";
    $newStr4 = iconv("UTF-8", "CP1253", $outText);
    
    
    
    $ONCASHREG_PRINTPAPERTOO = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ONCASHREG_PRINTPAPERTOO'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ONCASHREG_PRINTPAPERTOO = $row100[1];     }
    $rs100->free();
    
    
    $AUTO_APODEIXI = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'AUTO_APODEIXI'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $AUTO_APODEIXI = $row100[1];     }
    $rs100->free();
    
    
    
    
    $outTextPR="";
    if($ONCASHREG_PRINTPAPERTOO=="1" && $AUTO_APODEIXI=="1"){
        
        //*******************  PREPARE TEXT FOR PRINTER ***************************************
        
        $PRINT_ZEROLINES = "0";
        $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'PRINT_ZEROLINES'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_ZEROLINES = $row100[1];     }
        $rs100->free();
        
        $OPENTABLE_TOTAL = "1";
        $ANALYSIFPA_ONLIANIKI = "1";
        $NOTE_EXTRAORDERS = "1";
        $QTY_FIRST = "0";
        $BIG_VAT_ANALYSIS = "1";
        
        $BIGTBLNUM_ONPARAST = "0";
        $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'BIGTBLNUM_ONPARAST'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $BIGTBLNUM_ONPARAST = $row100[1];     }
        $rs100->free();
        
        
        $PARLINES_DOUBLEHEIGHT = "0";
        $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'PARLINES_DOUBLEHEIGHT'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PARLINES_DOUBLEHEIGHT = $row100[1];     }
        $rs100->free();
        
        $IS_EXTRAORDER="0";
        if($NOTE_EXTRAORDERS == "1"){
            $numOfOrdersInAccount=0;
            // $sql05 = "SELECT count(id), max(id) FROM parastatika WHERE fk_accounts>0 AND fk_accounts=$currParAccId AND fk_parseires=$currParSeiraId" ;
            $sql05 = "SELECT count(id), max(id) FROM parastatika WHERE fk_accounts>0 AND fk_accounts=$currParAccId" ;
            $rs05 = $conn->query($sql05);
            while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {    $numOfOrdersInAccount = $row05[0];     }
            $rs05->free();
            if($numOfOrdersInAccount>1){$IS_EXTRAORDER="1";}
        }
        
        
        
        
        if($BIGTBLNUM_ONPARAST=="1"){
            $outTextPR  .= "\n";
            $outTextPR  .= '------------------------------------------'."\n";
            $outTextPR  .= chr(27).chr(33).chr(255);
            $outTextPR  .= fixUTF8StringFor437Printer("Τραπ:    ".$CurrParTableName);
            if($IS_EXTRAORDER=="1"){
                $outTextPR  .= fixUTF8StringFor437Printer("    *****");
            }
            $outTextPR  .= "\n";
            $outTextPR  .= chr(27).chr(33).chr(0);
        }
        
        
        $sql10 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'LOGO_LINE_%' order BY `param`";
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
            $currLogoLine = $row10[1];
            if((strlen($currLogoLine))>2){
                $outTextPR  .= $currLogoLine."\n";;
            }
        }
        $rs10->free();
        
        
        //LOGO ------------------------------------------------------------------------------
        $outTextPR  .= "\n";
        $outTextPR  .= chr(27).chr(33).chr(0);
        $outTextPR  .= '------------------------------------------'."\n";
        
        $outTextPR  .= chr(27).chr(33).chr(16);
        $outTextPR  .= chr(27).chr(33).chr(0);
        $outTextPR  .= '------------------------------------------'."\n";
        
        $outTextPR  .=    sprintf("%-35s",".ΧΡΕΩΣΗ ΤΡΑΠΕΖΙΟΥ.")."\n";
        $outTextPR  .=    "Αρ:". sprintf("%8s",$currParNum)."   Σειρά:".sprintf("%-10s",$CurrParSeiraStr)."\n";
        
        if($CurrParEAFDSScode=="188" && $IS_EXTRAORDER=="1"){
            $outTextPR  .=  "Ημνία-ώρα:". sprintf("%-18s",$currParDttm)."   EXTRA\n";
        }else{
            $outTextPR  .=    "Ημνία-ώρα:". sprintf("%-18s",$currParDttm)."\n";
        }
        $outTextPR  .= chr(27).chr(33).chr(16);
        $outTextPR  .= fixUTF8StringFor437Printer("ΤΡΑΠΕΖΙ: "). sprintf("%-31s",fixUTF8StringFor437Printer($CurrParTableName))."\n";
        $outTextPR  .= chr(27).chr(33).chr(0);
        $outTextPR  .= "Σερβιτ:  ". $CurrParWaiterName."\n";
        $outTextPR  .= "Σχετ Παρ: ". $CurrParRelevant."\n";
        
        //ITEMS DATA ----------------------------------------------------
        $outTextPR  .= '------------------------------------------'."\n";
        $outTextPR  .= 'ΕΙΔΟΣ               ΠΟΣ     ΑΞΙΑ       ΦΠΑ'."\n";
        $outTextPR  .= '------------------------------------------'."\n";
        
        $sql20 = "SELECT LEFT(itemname,18), qty, price,TRUNCATE(vatval, 1)  FROM parlines WHERE fk_parastatika='$inParId' ORDER BY id";
        if($PRINT_ZEROLINES=="0"){
            $sql20 = "SELECT LEFT(itemname,18), qty, price,TRUNCATE(vatval, 1)  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 ORDER BY id";
        }
        $rs20 = $conn->query($sql20);
        
        if($PARLINES_DOUBLEHEIGHT=="1"){   $outTextPR  .= chr(27).chr(33).chr(16); }
        
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $parlineItemName = $row20[0];
            $parlineQty = $row20[1];
            $parlinePrice = $row20[2];
            $parlineVatval = $row20[3];
            
            $outTextPR  .=  sprintf("%-18s",fixUTF8StringFor437Printer($parlineItemName)) ." ".  sprintf("%7.3f", $parlineQty)." ";
            $outTextPR  .= sprintf("%6.2f", $parlinePrice) ."  ";
            $outTextPR  .=  sprintf("%3.1f", $parlineVatval) ."%" ;
            $outTextPR  .= "\n";
        }
        
        if($PARLINES_DOUBLEHEIGHT=="1"){  $outTextPR  .= chr(27).chr(33).chr(0); }
        
        $rs20->free();
        
        
        //Totals Part -------------------------------------------------------------------------
        $ParastTotal = "0";
        $sql25 = "SELECT count(id),sum(price) FROM parlines WHERE fk_parastatika = '$inParId'";
        $rs25 = $conn->query($sql25);
        while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
            $ParastTotal = $row25[1];
        }
        $rs25->free();
        $TOTAL_DESCR = "ΣΥΝΟΛΟ";
        $sql100 = "SELECT id,LEFT(`value`,40) FROM generalparams WHERE `param`='TOTAL_DESCR'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $TOTAL_DESCR = $row100[1];     }
        $rs100->free();
        if($CurrParEAFDSScode!="188" || $OPENTABLE_TOTAL=="1"){   //IF NOT DELTIO PARAGGELIAS
            $outTextPR  .= '------------------------------------------'."\n";
            $outTextPR  .= chr(27).chr(33).chr(16);
            $outTextPR  .= fixUTF8StringFor437Printer($TOTAL_DESCR).":               ".sprintf("%6.2f", $ParastTotal)."\n";
            $outTextPR  .= chr(27).chr(33).chr(0);
        }
        
        
        $outTextPR  .= '------------------------------------------'."\n";
        
        // Analysi FPA Part -------------------------------------------------------------------------
        if(  ($CurrParIsInvoice=="1" || ($ANALYSIFPA_ONLIANIKI=="1")) && $BIG_VAT_ANALYSIS=="0"){
            // if($CurrParIsInvoice=="1" || ($ANALYSIFPA_ONLIANIKI=="1" && $CurrParEAFDSScode=="188")){
            
            $outTextPR  .= "ΑΝΑΛΥΣΗ ΦΠΑ (ΦΠΑ%-ΦΤΕΟ-ΦΠΑ-ΣΥΝΟΛΟ)" ."\n";
            $sql30 = "SELECT vatval,(SUM(price) -SUM(vatammount)) AS fteo, SUM(vatammount) FROM parlines WHERE fk_parastatika='$inParId' GROUP BY vatval ORDER BY vatval";
            
            $rs30 = $conn->query($sql30);
            while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
                $posostoFpa = $row30[0];
                $fteo =  $row30[1];
                $posoFPA = $row30[2];
                $SynoloAnaFPA= $fteo+$posoFPA;
                $outTextPR  .=  sprintf("%3.1f", $posostoFpa) ."%" ;
                $outTextPR  .= sprintf("%6.2f", $fteo) ."  ";
                $outTextPR  .= sprintf("%6.2f", $posoFPA) ."  ";
                $outTextPR  .= sprintf("%6.2f", $SynoloAnaFPA) ."  ";
                $outTextPR  .= "\n";
            }
        }
        
        
        
        if($ANALYSIFPA_ONLIANIKI=="1" && $BIG_VAT_ANALYSIS=="1"){
            $outTextPR  .= "ΑΝΑΛΥΣΗ ΦΠΑ (ΦΠΑ% -> ΣΥΝΟΛΟ)" ."\n";
            $outTextPR  .= chr(27).chr(33).chr(16);
            
            $sql30 = "SELECT vatval,(SUM(price) -SUM(vatammount)) AS fteo, SUM(vatammount) FROM parlines WHERE fk_parastatika='$inParId' GROUP BY vatval ORDER BY vatval";
            
            $rs30 = $conn->query($sql30);
            while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
                $posostoFpa = $row30[0];
                $fteo =  $row30[1];
                $posoFPA = $row30[2];
                $SynoloAnaFPA= $fteo+$posoFPA;
                $outTextPR  .=  sprintf("%3.1f", $posostoFpa) ."%" ;
                $outTextPR  .=  "  ->  ";
                $outTextPR  .= sprintf("%6.2f", $SynoloAnaFPA) ."  ";
                $outTextPR  .= "\n";
            }
            $outTextPR  .= chr(27).chr(33).chr(0);
        }
        
        
        //FOOTER Part -------------------------------------------------------------------------
        $RECEIPT_FOOTER_TEXT = "_";
        $sql100 = "SELECT id,LEFT(`value`,40) FROM generalparams WHERE `param`='RECEIPT_FOOTER_TEXT'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $RECEIPT_FOOTER_TEXT = $row100[1];     }
        $rs100->free();
        $outTextPR  .= $RECEIPT_FOOTER_TEXT."\n";
        $outTextPR  .= '------------------------------------------'."\n";
        
        $outTextPR  .= chr(27).chr(33).chr(16);
        $sql90 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'FOOTER_REMARK_%' order BY `param`";
        $rs90 = $conn->query($sql90);
        while ($row90 = $rs90->fetch_array(MYSQLI_NUM)) {
            $currFotter= $row90[1];
            if((strlen($currFotter))>2){
                $outTextPR  .= $currFotter."\n";
            }
        }
        $rs90->free();
        $outTextPR  .= chr(27).chr(33).chr(0);
        
        $LINES_AFTERPARAST = "0";
        $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'LINES_AFTERPARAST'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $LINES_AFTERPARAST = $row100[1];     }
        $rs100->free();
        
        $LinesAfterParastInt = intval($LINES_AFTERPARAST);
        for ($ln=0; $ln<= $LinesAfterParastInt; $ln++){
            $outTextPR  .= "\n";
        }
        
        $outTextPR  .= chr(27).chr(33).chr(0);
        
        $newStr3PR = fixUTF8StringFor437Printer($outTextPR);
        $newStr3PR.= "\n"."\n";
        $newStr4PR = $newStr3PR.chr(10).chr(10).chr(27).'i';
        
        
    }//end uif $ONCASHREG_PRINTPAPERTOO
    
    
    /*
    
    
    
    */
    
    
    
}//end if(FISLINKTOTALS){






//###########################################################################################################









//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++














































//###########################################################################################################
//################################ NORMAL PARASTATIKA    737GREEK   #########################################
//###########################################################################################################

if($CurrIsTameiaki=="0"   && $printerTypeId=="1"  ){
    
    if( $debugON == "1"){   error_log("PARASTATIKA 737GREEK   ++++++++++++++++++++++++",0);  }
    
    $PRINT_ZEROLINES = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'PRINT_ZEROLINES'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_ZEROLINES = $row100[1];     }
    $rs100->free();
    
    
    
    $OPENTABLE_TOTAL = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'OPENTABLE_TOTAL'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $OPENTABLE_TOTAL = $row100[1];     }
    $rs100->free();
    
    
    
    
    $ANALYSIFPA_ONLIANIKI = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ANALYSIFPA_ONLIANIKI'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ANALYSIFPA_ONLIANIKI = $row100[1];     }
    $rs100->free();
    
    
    $NOTE_EXTRAORDERS = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='NOTE_EXTRAORDERS';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $NOTE_EXTRAORDERS = $row100[1];     }
    $rs100->free();
    
    
    
    $QTY_FIRST = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'QTY_FIRST'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $QTY_FIRST = $row100[1];     }
    $rs100->free();
    
    
    
    
    $BIG_VAT_ANALYSIS = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'BIG_VAT_ANALYSIS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $BIG_VAT_ANALYSIS = $row100[1];     }
    $rs100->free();
    
    
    
    $BIGTBLNUM_ONPARAST = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'BIGTBLNUM_ONPARAST'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $BIGTBLNUM_ONPARAST = $row100[1];     }
    $rs100->free();
    
    
    $PARLINES_DOUBLEHEIGHT = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'PARLINES_DOUBLEHEIGHT'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PARLINES_DOUBLEHEIGHT = $row100[1];     }
    $rs100->free();
    
    
    $ADVERT_QRCODE = "0";
    $QRCODE_CONTENT = "NONE";
    
    
    
    $IS_EXTRAORDER="0";
    
    
    if($NOTE_EXTRAORDERS == "1"){
        $numOfOrdersInAccount=0;
        $sql05 = "SELECT count(id), max(id) FROM parastatika WHERE fk_accounts>0 AND fk_accounts=$currParAccId AND fk_parseires=$currParSeiraId" ;
        $rs05 = $conn->query($sql05);
        while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {    $numOfOrdersInAccount = $row05[0];     }
        $rs05->free();
        
        if($numOfOrdersInAccount>1){$IS_EXTRAORDER="1";}
    }
    
    
    
    
    
    
    
    $outText="";
    
    
    
    
    if($BIGTBLNUM_ONPARAST=="1"){
        $outText  .= "\n";
        $outText  .= '------------------------------------------'."\n";
        
        
        $outText  .= chr(27).chr(33).chr(255);
        $outText  .= fixUTF8StringFor437Printer("Τραπ:    ".$CurrParTableName);
        if($IS_EXTRAORDER=="1"){
            $outText  .= fixUTF8StringFor437Printer("    *****");
        }
        $outText  .= "\n";
        $outText  .= chr(27).chr(33).chr(0);
        
    }
    
    
    
    
    $sql10 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'LOGO_LINE_%' order BY `param`";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currLogoLine = $row10[1];
        if((strlen($currLogoLine))>2){
            //array_push($LogoArr, $row10);
            //$outText  .= CenterStringToWidth($currLogoLine,40)."\n";
            $outText  .= $currLogoLine."\n";;
        }
    }
    $rs10->free();
    
    
    //LOGO ------------------------------------------------------------------------------
    $outText  .= "\n";
    $outText  .= chr(27).chr(33).chr(0);
    // $outText  .= '------------------------------------------'."\n";
    
    $outText  .= chr(27).chr(33).chr(16);
    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= '------------------------------------------'."\n";
    
    
    
    
    
    
    
    $outText  .=    sprintf("%-35s",$currParName)."\n";
    $outText  .=    "Αρ:". sprintf("%8s",$currParNum)."   Σειρά:".sprintf("%-10s",$CurrParSeiraStr)."\n";
    
    if($CurrParEAFDSScode=="188" && $IS_EXTRAORDER=="1"){
        $outText  .=  "Ημνία-ώρα:". sprintf("%-18s",$currParDttm)."   EXTRA\n";
    }else{
        $outText  .=    "Ημνία-ώρα:". sprintf("%-18s",$currParDttm)."\n";
    }
    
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
    
    $outText  .= chr(27).chr(33).chr(16);
    $outText  .= fixUTF8StringFor437Printer("ΤΡΑΠΕΖΙ: "). sprintf("%-31s",fixUTF8StringFor437Printer($CurrParTableName))."\n";
    $outText  .= chr(27).chr(33).chr(0);
    
    
    //$outText  .= "Σερβιτ:  ". sprintf("%-31s",fixUTF8StringFor437Printer($CurrParWaiterName))."\n";
    $outText  .= "Σερβιτ:  ". $CurrParWaiterName."\n";
    
    //$outText  .= "Σχετ Παρ: ". sprintf("%-31s",$CurrParRelevant)."\n";
    $outText  .= "Σχετ Παρ: ". $CurrParRelevant."\n";
    
    
    
    
    
    
    
    //ITEMS DATA ----------------------------------------------------
    $outText  .= '------------------------------------------'."\n";
    if($QTY_FIRST=="0"){
        $outText  .= 'ΕΙΔΟΣ               ΠΟΣ     ΑΞΙΑ       ΦΠΑ'."\n";
    }else{
        $outText  .= 'ΠΟΣ   ΕΙΔΟΣ                 ΑΞΙΑ       ΦΠΑ'."\n";
    }
    $outText  .= '------------------------------------------'."\n";
    
    $sql20 = "SELECT LEFT(itemname,18), qty, price,TRUNCATE(vatval, 1)  FROM parlines WHERE fk_parastatika='$inParId' ORDER BY id";
    if($PRINT_ZEROLINES=="0"){
        $sql20 = "SELECT LEFT(itemname,18), qty, price,TRUNCATE(vatval, 1)  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 ORDER BY id";
        
    }
    
    if( $debugON == "1"){   error_log("PARASTATIKA 737GREEK  sql20 : $sql20",0);  }
    
    $rs20 = $conn->query($sql20);
    
    if($PARLINES_DOUBLEHEIGHT=="1"){   $outText  .= chr(27).chr(33).chr(16); }
    
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $parlineItemName = $row20[0];
        $parlineQty = $row20[1];
        $parlinePrice = $row20[2];
        $parlineVatval = $row20[3];
        
        
        
        if($QTY_FIRST=="0"){
            $outText  .=  sprintf("%-18s",fixUTF8StringFor437Printer($parlineItemName)) ." ".  sprintf("%7.3f", $parlineQty)." ";
            $outText  .= sprintf("%6.2f", $parlinePrice) ."  ";
            $outText  .=  sprintf("%3.1f", $parlineVatval) ."%" ;
            $outText  .= "\n";
        }else{
            $outText  .=  sprintf("%7.3f", $parlineQty)." ".sprintf("%-18s",fixUTF8StringFor437Printer($parlineItemName)) ." ";
            $outText  .= sprintf("%6.2f", $parlinePrice) ."  ";
            $outText  .=  sprintf("%3.1f", $parlineVatval) ."%" ;
            $outText  .= "\n";
        }
        
        
        
    }
    
    if($PARLINES_DOUBLEHEIGHT=="1"){  $outText  .= chr(27).chr(33).chr(0); }
    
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
    
    
    
    $TOTAL_DESCR = "ΣΥΝΟΛΟ";
    $sql100 = "SELECT id,LEFT(`value`,40) FROM generalparams WHERE `param`='TOTAL_DESCR'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $TOTAL_DESCR = $row100[1];     }
    $rs100->free();
    
    
    
    
    
    if($CurrParEAFDSScode!="188" || $OPENTABLE_TOTAL=="1"){   //IF NOT DELTIO PARAGGELIAS
        $outText  .= '------------------------------------------'."\n";
        $outText  .= chr(27).chr(33).chr(16);
        $outText  .= fixUTF8StringFor437Printer($TOTAL_DESCR).":               ".sprintf("%6.2f", $ParastTotal)."\n";
        $outText  .= chr(27).chr(33).chr(0);
    }
    
    
    $outText  .= '------------------------------------------'."\n";
    
    
    
    // Analysi FPA Part -------------------------------------------------------------------------
    if(  ($CurrParIsInvoice=="1" || ($ANALYSIFPA_ONLIANIKI=="1")) && $BIG_VAT_ANALYSIS=="0"){
        // if($CurrParIsInvoice=="1" || ($ANALYSIFPA_ONLIANIKI=="1" && $CurrParEAFDSScode=="188")){
        
        $outText  .= "ΑΝΑΛΥΣΗ ΦΠΑ (ΦΠΑ%-ΦΤΕΟ-ΦΠΑ-ΣΥΝΟΛΟ)" ."\n";
        $sql30 = "SELECT vatval,(SUM(price) -SUM(vatammount)) AS fteo, SUM(vatammount) FROM parlines WHERE fk_parastatika='$inParId' GROUP BY vatval ORDER BY vatval";
        
        if( $debugON == "1"){   error_log("PARASTATIKA 737GREEK  sql30 : $sql30",0);  }
        
        
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $posostoFpa = $row30[0];
            $fteo =  $row30[1];
            $posoFPA = $row30[2];
            $SynoloAnaFPA= $fteo+$posoFPA;
            $outText  .=  sprintf("%3.1f", $posostoFpa) ."%" ;
            $outText  .= sprintf("%6.2f", $fteo) ."  ";
            $outText  .= sprintf("%6.2f", $posoFPA) ."  ";
            $outText  .= sprintf("%6.2f", $SynoloAnaFPA) ."  ";
            $outText  .= "\n";
        }
    }
    
    
    
    if($ANALYSIFPA_ONLIANIKI=="1" && $BIG_VAT_ANALYSIS=="1"){
        $outText  .= "ΑΝΑΛΥΣΗ ΦΠΑ (ΦΠΑ% -> ΣΥΝΟΛΟ)" ."\n";
        $outText  .= chr(27).chr(33).chr(16);
        
        $sql30 = "SELECT vatval,(SUM(price) -SUM(vatammount)) AS fteo, SUM(vatammount) FROM parlines WHERE fk_parastatika='$inParId' GROUP BY vatval ORDER BY vatval";
        
        if( $debugON == "1"){   error_log("PARASTATIKA 737GREEK  sql30 : $sql30",0);  }
        
        
        
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $posostoFpa = $row30[0];
            $fteo =  $row30[1];
            $posoFPA = $row30[2];
            $SynoloAnaFPA= $fteo+$posoFPA;
            $outText  .=  sprintf("%3.1f", $posostoFpa) ."%" ;
            $outText  .=  "  ->  ";
            $outText  .= sprintf("%6.2f", $SynoloAnaFPA) ."  ";
            $outText  .= "\n";
        }
        $outText  .= chr(27).chr(33).chr(0);
    }
    
    
    
    
    
    
    
    
    //FOOTER Part -------------------------------------------------------------------------
    $RECEIPT_FOOTER_TEXT = "_";
    $sql100 = "SELECT id,LEFT(`value`,40) FROM generalparams WHERE `param`='RECEIPT_FOOTER_TEXT'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $RECEIPT_FOOTER_TEXT = $row100[1];     }
    $rs100->free();
    $outText  .= $RECEIPT_FOOTER_TEXT."\n";
    
    
    $outText  .= '------------------------------------------'."\n";
    
    $outText  .= chr(27).chr(33).chr(16);
    $sql90 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'FOOTER_REMARK_%' order BY `param`";
    $rs90 = $conn->query($sql90);
    while ($row90 = $rs90->fetch_array(MYSQLI_NUM)) {
        $currFotter= $row90[1];
        if((strlen($currFotter))>2){
            //array_push($FooterArr, $row90);
            $outText  .= $currFotter."\n";
        }
    }
    $rs90->free();
    $outText  .= chr(27).chr(33).chr(0);
    
    
    
    if($CurrParTableName=="DELIVERY" && $CurrParCustId!="1"){
        
        $sql92 = "SELECT id,person,address,area,city,deliveryremarks,floor,ringname  FROM customers WHERE id='$CurrParCustId'";
        $rs92 = $conn->query($sql92);
        while ($row92 = $rs92->fetch_array(MYSQLI_NUM)) {
            $DLVperson= $row92[1];
            $DLVaddress= $row92[2];
            $DLVarea= $row92[3];
            $DLVcity = $row92[4];
            $DLVremarks= $row92[5];
            $DLVfloor= $row92[6];
            $DLVringname= $row92[7];
        }
        
        
        $rs92->free();
        
        $DLVPhonesStr = "";
        $sql93 = "SELECT id,`phone` FROM phones WHERE fk_customers='$CurrParCustId';";
        $rs93 = $conn->query($sql93);
        while ($row93 = $rs93->fetch_array(MYSQLI_NUM)) {
            $DLVPhonesStr .= $row93[1]."  ";
        }
        $rs93->free();
        
        
        $DLVParaggeliaRemarks = "";
        $sql94 = "SELECT id,remarks FROM parastatika WHERE  id = '$inParId'";
        $rs94 = $conn->query($sql94);
        while ($row94 = $rs94->fetch_array(MYSQLI_NUM)) {
            $DLVParaggeliaRemarks = $row94[1];
        }
        $rs94->free();
        
        if($DLVfloor=="0"){$DLVfloor="ΙΣΟΓΕΙΟ";}
        
        $outText  .= fixUTF8StringFor437Printer("ΣΤΟΙΧΕΙΑ DELIVERY: ")."\n";
        
        if(mb_strlen($DLVperson, 'UTF-8')>1){
            $outText  .= fixUTF8StringFor437Printer($DLVperson)."\n";
        }
        if(mb_strlen($DLVaddress, 'UTF-8')>1){     $outText  .= fixUTF8StringFor437Printer($DLVaddress)."\n";  }
        if(mb_strlen($DLVarea, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer($DLVarea)."\n";  }
        if(mb_strlen($DLVcity, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer($DLVcity)."\n";}
        if(mb_strlen($DLVremarks, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer($DLVremarks)."\n";}
        if(mb_strlen($DLVfloor, 'UTF-8')>0){$outText  .= fixUTF8StringFor437Printer("Οροφος : ").fixUTF8StringFor437Printer($DLVfloor)."\n";}
        if(mb_strlen($DLVringname, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer("Κουδούνι: ").fixUTF8StringFor437Printer($DLVringname)."\n";}
        if(mb_strlen($DLVPhonesStr, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer("Τηλ : ").fixUTF8StringFor437Printer($DLVPhonesStr)."\n";}
        if(mb_strlen($DLVParaggeliaRemarks, 'UTF-8')>1){$outText  .= fixUTF8StringFor437Printer($DLVParaggeliaRemarks)."\n";}
        
        $outText  .= '------------------------------------------'."\n";
        
        
        
        
    }//if delivery
    
    
    
    
    
    
    
    
    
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
        
        
        
        if( $debugON == "1"){   error_log("PARASTATIKA 737GREEK   ETXT is:  $ETXT",0);  }
        
        /*
         //DEBUG---------------------
         $myDebugData = "    ETXT is:  ".  $conn->real_escape_string($ETXT);
         $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
         $conn->query($mydebugsql);
         */
        
        $outText  .= fixUTF8StringFor437Printer($ETXT)."\n";
        
    }//end if $EAFDSS_ETXT_ON
    
    
    
    
    $outText  .= fixUTF8StringFor437Printer("COPY-COPY-COPY")."\n";
    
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
    
    
    $newStr3 = "";
    
    
    $newStr3 .= fixUTF8StringFor437Printer($outText);
    $newStr3.= "\n"."\n";
    $newStr4 = $newStr3.chr(10).chr(10).chr(27).'i';
    
    
    
}//end if($CurrIsTameiaki=="0"){

//###########################################################################################################











































//###########################################################################################################
//################################ NORMAL PARASTATIKA    typeid=3  #########################################
//###########################################################################################################





if($CurrIsTameiaki=="0"  && $printerTypeId=="3" ){
    if( $debugON == "1"){   error_log("PARASTATIKA CP1253   ++++++++++++++++++++++++",0);  }
    
    
    $PRINT_ZEROLINES = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'PRINT_ZEROLINES'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_ZEROLINES = $row100[1];     }
    $rs100->free();
    
    
    
    $OPENTABLE_TOTAL = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'OPENTABLE_TOTAL'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $OPENTABLE_TOTAL = $row100[1];     }
    $rs100->free();
    
    
    
    
    $ANALYSIFPA_ONLIANIKI = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'ANALYSIFPA_ONLIANIKI'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ANALYSIFPA_ONLIANIKI = $row100[1];     }
    $rs100->free();
    
    
    
    $BIG_VAT_ANALYSIS = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'BIG_VAT_ANALYSIS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $BIG_VAT_ANALYSIS = $row100[1];     }
    $rs100->free();
    
    
    
    $NOTE_EXTRAORDERS = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='NOTE_EXTRAORDERS';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $NOTE_EXTRAORDERS = $row100[1];     }
    $rs100->free();
    
    
    
    $QTY_FIRST = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'QTY_FIRST'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $QTY_FIRST = $row100[1];     }
    $rs100->free();
    
    
    $IS_EXTRAORDER="0";
    
    $outText="";
    
    $sql10 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'LOGO_LINE_%' order BY `param`";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currLogoLine = $row10[1];
        if((strlen($currLogoLine))>2){
            //array_push($LogoArr, $row10);
            //$outText  .= CenterStringToWidth($currLogoLine,40)."\n";
            $outText  .= $currLogoLine."\n";;
        }
    }
    $rs10->free();
    
    
    //LOGO ------------------------------------------------------------------------------
    $outText  .= "\n";
    $outText  .= '------------------------------------------'."\n";
    
    
    
    if($NOTE_EXTRAORDERS == "1"){
        $numOfOrdersInAccount=0;
        //  $CurrParTableName
        $sql05 = "SELECT count(t1.id),MAX(t1.id) FROM orders t1 LEFT JOIN accounts t2 ON t1.fk_accounts=t2.id LEFT JOIN `tables` t3 ON t2.fk_tables=t3.id
              WHERE t3.`name`='$CurrParTableName' ORDER BY t2.id DESC LIMIT 1";
        $rs05 = $conn->query($sql05);
        while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {    $numOfOrdersInAccount = $row05[0];     }
        $rs05->free();
        
        if($numOfOrdersInAccount>1){$IS_EXTRAORDER="1";}
    }
    
    
    
    
    
    $outText  .=    mb_sprintfOEM("%-35s",$currParName)."\n";
    $outText  .=    "Αρ:". mb_sprintfOEM("%8s",$currParNum)."   Σειρά:".mb_sprintfOEM("%-10s",$CurrParSeiraStr)."\n";
    
    if($CurrParEAFDSScode=="188" && $IS_EXTRAORDER=="1"){
        $outText  .=  "Ημνία-ώρα:". mb_sprintfOEM("%-18s",$currParDttm)."   EXTRA\n";
    }else{
        $outText  .=    "Ημνία-ώρα:". mb_sprintfOEM("%-18s",$currParDttm)."\n";
    }
    
    if($CurrParIsInvoice=="1"){
        $outText  .= "Επωνυμία: ". mb_sprintfOEM("%-30s",$CurrParCustName)."\n";
        $outText  .= "Επάγγ.  : ". mb_sprintfOEM("%-30s", $CurrParCustProff)."\n";
        $outText  .= "Διεύθ.  : ". mb_sprintfOEM("%-30s", $CurrParCustAddress)."\n";
        $outText  .= "Πόλη    : ". mb_sprintfOEM("%-30s", $CurrParCustCity)."\n";
        $outText  .= "ΑΦΜ     : ". mb_sprintfOEM("%-11s", $CurrParCustAFM) ."  ΔΟΥ:".  mb_sprintfOEM("%-12s", $CurrParCustDOY)."\n";
    }
    if($CurrParIsInvoice=="0" && $CurrParCustId!="1"){
        $outText  .= "Επωνυμία: ". mb_sprintfOEM("%-30s", $CurrParCustName)."\n";
        $outText  .= "Διεύθ.  : ". mb_sprintfOEM("%-30s", $CurrParCustAddress)."\n";
    }
    
    $outText  .=  "ΤΡΑΠΕΖΙ: ". mb_sprintfOEM("%-31s", $CurrParTableName)."\n";
    $outText  .= "Σερβιτ:  ". $CurrParWaiterName."\n";
    $outText  .= "Σχετ Παρ: ". $CurrParRelevant."\n";
    
    //ITEMS DATA ----------------------------------------------------
    $outText  .= '------------------------------------------'."\n";
    if($QTY_FIRST=="0"){
        $outText  .= 'ΕΙΔΟΣ               ΠΟΣ     ΑΞΙΑ       ΦΠΑ'."\n";
    }else{
        $outText  .= 'ΠΟΣ   ΕΙΔΟΣ                 ΑΞΙΑ       ΦΠΑ'."\n";
    }
    $outText  .= '------------------------------------------'."\n";
    
    $sql20 = "SELECT LEFT(itemname,18), qty, price,TRUNCATE(vatval, 1)  FROM parlines WHERE fk_parastatika='$inParId' ORDER BY id";
    if($PRINT_ZEROLINES=="0"){
        $sql20 = "SELECT LEFT(itemname,18), qty, price,TRUNCATE(vatval, 1)  FROM parlines WHERE fk_parastatika='$inParId' AND price!=0 ORDER BY id";
    }
    
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $parlineItemName = $row20[0];
        $parlineQty = $row20[1];
        $parlinePrice = $row20[2];
        $parlineVatval = $row20[3];
        if($QTY_FIRST=="0"){
            $outText  .=  mb_sprintfOEM("%-18s", $parlineItemName) ." ".  mb_sprintfOEM("%7.3f", $parlineQty)." ";
            $outText  .= mb_sprintfOEM("%6.2f", $parlinePrice) ."  ";
            $outText  .=  mb_sprintfOEM("%3.1f", $parlineVatval) ."%" ;
            $outText  .= "\n";
        }else{
            $outText  .=  mb_sprintfOEM("%7.3f", $parlineQty)." ".mb_sprintfOEM("%-18s", $parlineItemName) ." ";
            $outText  .= mb_sprintfOEM("%6.2f", $parlinePrice) ."  ";
            $outText  .=  mb_sprintfOEM("%3.1f", $parlineVatval) ."%" ;
            $outText  .= "\n";
        }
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
    
    
    
    $TOTAL_DESCR = "ΣΥΝΟΛΟ";
    $sql100 = "SELECT id,LEFT(`value`,40) FROM generalparams WHERE `param`='TOTAL_DESCR'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $TOTAL_DESCR = $row100[1];     }
    $rs100->free();
    
    
    
    
    
    if($CurrParEAFDSScode!="188" || $OPENTABLE_TOTAL=="1"){   //IF NOT DELTIO PARAGGELIAS
        $outText  .= '------------------------------------------'."\n";
        $outText  .=  $TOTAL_DESCR.":               ".mb_sprintfOEM("%6.2f", $ParastTotal)."\n";
    }
    
    
    $outText  .= '------------------------------------------'."\n";
    
    
    
    // Analysi FPA Part -------------------------------------------------------------------------
    if(  ($CurrParIsInvoice=="1" || ($ANALYSIFPA_ONLIANIKI=="1")) && $BIG_VAT_ANALYSIS=="0"){
        // if($CurrParIsInvoice=="1" || ($ANALYSIFPA_ONLIANIKI=="1" && $CurrParEAFDSScode=="188")){
        
        $outText  .= "ΑΝΑΛΥΣΗ ΦΠΑ (ΦΠΑ%-ΦΤΕΟ-ΦΠΑ-ΣΥΝΟΛΟ)" ."\n";
        $sql30 = "SELECT vatval,(SUM(price) -SUM(vatammount)) AS fteo, SUM(vatammount) FROM parlines WHERE fk_parastatika='$inParId' GROUP BY vatval ORDER BY vatval";
        
        
        
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $posostoFpa = $row30[0];
            $fteo =  $row30[1];
            $posoFPA = $row30[2];
            $SynoloAnaFPA= $fteo+$posoFPA;
            $outText  .=  mb_sprintfOEM("%3.1f", $posostoFpa) ."%" ;
            $outText  .= mb_sprintfOEM("%6.2f", $fteo) ."  ";
            $outText  .= mb_sprintfOEM("%6.2f", $posoFPA) ."  ";
            $outText  .= mb_sprintfOEM("%6.2f", $SynoloAnaFPA) ."  ";
            $outText  .= "\n";
        }
    }
    
    
    
    
    if($ANALYSIFPA_ONLIANIKI=="1" && $BIG_VAT_ANALYSIS=="1"){
        $outText  .= "ΑΝΑΛΥΣΗ ΦΠΑ (ΦΠΑ% -> ΣΥΝΟΛΟ)" ."\n";
        $outText  .= chr(27).chr(33).chr(16);
        
        $sql30 = "SELECT vatval,(SUM(price) -SUM(vatammount)) AS fteo, SUM(vatammount) FROM parlines WHERE fk_parastatika='$inParId' GROUP BY vatval ORDER BY vatval";
        
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $posostoFpa = $row30[0];
            $fteo =  $row30[1];
            $posoFPA = $row30[2];
            $SynoloAnaFPA= $fteo+$posoFPA;
            $outText  .=  mb_sprintfOEM("%3.1f", $posostoFpa) ."%" ;
            $outText  .= mb_sprintfOEM("  ->  ");
            $outText  .= mb_sprintfOEM("%6.2f", $SynoloAnaFPA) ."  ";
            $outText  .= "\n";
        }
        $outText  .= chr(27).chr(33).chr(0);
    }
    
    
    
    
    //FOOTER Part -------------------------------------------------------------------------
    $RECEIPT_FOOTER_TEXT = "_";
    $sql100 = "SELECT id,LEFT(`value`,40) FROM generalparams WHERE `param`='RECEIPT_FOOTER_TEXT'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $RECEIPT_FOOTER_TEXT = $row100[1];     }
    $rs100->free();
    $outText  .= $RECEIPT_FOOTER_TEXT."\n";
    
    
    $outText  .= '------------------------------------------'."\n";
    
    $sql90 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'FOOTER_REMARK_%' order BY `param`";
    $rs90 = $conn->query($sql90);
    while ($row90 = $rs90->fetch_array(MYSQLI_NUM)) {
        $currFotter= $row90[1];
        if((strlen($currFotter))>2){
            //array_push($FooterArr, $row90);
            $outText  .= $currFotter."\n";
        }
    }
    $rs90->free();
    
    
    
    if($CurrParTableName=="DELIVERY" && $CurrParCustId!="1"){
        
        $sql92 = "SELECT id,person,address,area,city,deliveryremarks,floor,ringname  FROM customers WHERE id='$CurrParCustId'";
        $rs92 = $conn->query($sql92);
        while ($row92 = $rs92->fetch_array(MYSQLI_NUM)) {
            $DLVperson= $row92[1];
            $DLVaddress= $row92[2];
            $DLVarea= $row92[3];
            $DLVcity = $row92[4];
            $DLVremarks= $row92[5];
            $DLVfloor= $row92[6];
            $DLVringname= $row92[7];
        }
        
        
        $rs92->free();
        
        $DLVPhonesStr = "";
        $sql93 = "SELECT id,`phone` FROM phones WHERE fk_customers='$CurrParCustId';";
        $rs93 = $conn->query($sql93);
        while ($row93 = $rs93->fetch_array(MYSQLI_NUM)) {
            $DLVPhonesStr .= $row93[1]."  ";
        }
        $rs93->free();
        
        
        $DLVParaggeliaRemarks = "";
        $sql94 = "SELECT id,remarks FROM parastatika WHERE  id = '$inParId'";
        $rs94 = $conn->query($sql94);
        while ($row94 = $rs94->fetch_array(MYSQLI_NUM)) {
            $DLVParaggeliaRemarks = $row94[1];
        }
        $rs94->free();
        
        if($DLVfloor=="0"){$DLVfloor="ΙΣΟΓΕΙΟ";}
        
        $outText  .=  "ΣΤΟΙΧΕΙΑ DELIVERY: "."\n";
        
        if(mb_strlen($DLVperson, 'UTF-8')>1){
            $outText  .=  $DLVperson."\n";
        }
        if(mb_strlen($DLVaddress, 'UTF-8')>1){     $outText  .=  $DLVaddress."\n";  }
        if(mb_strlen($DLVarea, 'UTF-8')>1){$outText  .=  $DLVarea."\n";  }
        if(mb_strlen($DLVcity, 'UTF-8')>1){$outText  .=  $DLVcity."\n";}
        if(mb_strlen($DLVremarks, 'UTF-8')>1){$outText  .=  $DLVremarks."\n";}
        if(mb_strlen($DLVfloor, 'UTF-8')>0){$outText  .=  "Οροφος : ". $DLVfloor."\n";}
        if(mb_strlen($DLVringname, 'UTF-8')>1){$outText  .=  "Κουδούνι: ". $DLVringname."\n";}
        if(mb_strlen($DLVPhonesStr, 'UTF-8')>1){$outText  .=  "Τηλ : ". $DLVPhonesStr."\n";}
        if(mb_strlen($DLVParaggeliaRemarks, 'UTF-8')>1){$outText  .=  $DLVParaggeliaRemarks."\n";}
        
        $outText  .= '------------------------------------------'."\n";
        
        
        
        
    }//if delivery
    
    
    
    
    
    
    
    
    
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
        
        
        
        $outText  .=  $ETXT."\n";
        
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
    
    $newStr3 =  $outText;
    $newStr3.= "\n"."\n";
    $newStr4 = $newStr3.chr(10).chr(10).chr(27).'i';
    
    $newStr4 =   iconv("UTF-8", "CP1253", $newStr4);
    
}//  NORMAL IP typeid=4

//###########################################################################################################




$HELPPRINTERIP="0.0.0.0";
$HELPPRINTERPORT="9100";
if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΣΥΝΔ.ΤΑΜΕΙΑΚΗ" && $printerTypeId=="9" ){
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'PROXEIRO_PRINTER_IP'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $HELPPRINTERIP = $row100[1];     }
    $rs100->free();
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'PROXEIRO_PRINTER_ADDRESS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $HELPPRINTERPORT = $row100[1];     }
    $rs100->free();
    
    
}


if( $debugON == "1"){   error_log("PRINT_PARCOPY  Send To Socket:  $address  port: $port    ",0);  }


$conn->close();





usleep(300);
if($address!="" && $address!="0.0.0.0"){
    if( $debugON == "1"){   error_log("___PARAST PRINT TCP SOCKET GO   addr: $address  port: $port    ",0);  }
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
        // $debugTxt = "SOCKET PROBLEM_>   ".$e->getMessage() . "\n";
        error_log("PARAST PRINT TCP SOCKET PROBLEM ".$e->getMessage(),0);
    }
}











if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΣΥΝΔ.ΤΑΜΕΙΑΚΗ" && $printerTypeId=="9" && $ONCASHREG_PRINTPAPERTOO=="1" && $AUTO_APODEIXI=="1"){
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









?>