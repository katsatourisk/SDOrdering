<?php
session_start();
header('Content-Type: application/json');


$ok=0;
$CrossDomainData=0;
$lifetime=18000;
$currentusrid = '1';
$currCustomerId = '1';


setcookie(session_name(),session_id(),time()+$lifetime);
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
    $currCustomerId = $_SESSION['cust_id'];
    $ok=1;
}


require ("RSfunctions.php");
require_once "/home/ddrg/vendor/autoload.php";
//require_once 'HTTP/Request2.php';


$DebugONimpact ="0";



$currDttm = getCurrentMysqlDateTime();

$param = "NONE";
$inRawData="";
$inParamsArr = array();
$resultArr =  array();



$id = "NONE";


$mypost = file_get_contents('php://input');
$MyJData = json_decode(stripslashes($mypost));
$inDataArrSize = 0;
try{
    $inDataArrSize = sizeof($MyJData);
} catch (Exception $e) {
    //Do Something
}


try {
    $param = $argv[1];
    $id = $argv[2];
    //$pswd = $argv[3];
    $ok=1;
} catch (Exception $e) {
    //DO NOTHING
}





/*
if( isset($_POST["param"]) ) {
    $param = $_POST['param'];
    $inParamsArr = $_POST['jDataArr'];
    if($param!='' && $param!="NONE" && sizeof($inParamsArr)>0){
        $ok=1;
    }
}else{
    //Direct php command
    $id = "-1";
    try {
        $id = $argv[1];
    } catch (Exception $e) {
        //DO NOTHING
    }
    
    
    if($id!='' && $id!="NONE" && $id>0){
        $inParId = $id;
        $inPArastIdaArr = array("0",$inParId);
        //$inParamsArr = array("-1",$inPArastIdaArr,"1");
        $inParamsArr = array();
        $inParamsArr[0] = "0";
        $inParamsArr[1] = $inPArastIdaArr;
        $inParamsArr[2] = "1";
        $param = "INVOICE_IMPACT";
        $ok=1;
    }
}//end else
*/













if (!is_ajax()) {
    //$ok=0;
    $CrossDomainData=1;
    /*
     $serverIP = $_SERVER["SERVER_ADDR"];
     $DebugText = "MYDATA-PHPander at $serverIP  POST  param:$param      ok:$ok  CrossDomainData:$CrossDomainData";
     */
}

$currDttm = getCurrentMysqlDateTime();



//FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFf
function paroxos_impact_getLoginData(){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $replyArr = array();
    
    $logindata = array();
    
    //$tokenurl = "https://einvoiceapiuat.impact.gr/Authentication/login";
     
    $PAROXOSID = "1";
    $myParoxosBaseApiUrl = "0.0.0.0";
    $myParoxosApiKEY = "NONE";
    $myParoxosCompanyAFM  = "EL000000000";
    $myParoxosToken  = "NONE";
    $myParoxosRefreshToken  = "NONE";


    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    $sql105 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_VATNUMBER'";
    $rs105 = $conn->query($sql105);
    while ($row105 = $rs105->fetch_array(MYSQLI_NUM)) {
        $myParoxosCompanyAFM = $row105[1];
    }
    $rs105->free();
    $sql110 = "SELECT id, IF(testmode=0, apiurl , test_apiurl) AS myUrl, IF(testmode=0, par_key, test_parkey) AS myKey,
                token, refreshtoken, tokenlimitdttm   FROM paroxoi WHERE id=$PAROXOSID";
    $rs110 = $conn->query($sql110);
    while ($row110 = $rs110->fetch_array(MYSQLI_NUM)) {
        $myParoxosBaseApiUrl =  $row110[1];
        $myParoxosApiKEY = $row110[2];
        $myParoxosToken  = $row110[3];
        $myParoxosRefreshToken  = $row110[4];
        
    }
    $rs110->free();
    

    $conn->close();
    
    $logindata["vat"] = $myParoxosCompanyAFM;
    $logindata["key"] = $myParoxosApiKEY;
    
    //$replyArr[0] = $myParoxosBaseApiUrl."/Authentication/login";
    $replyArr["url"] = $myParoxosBaseApiUrl;
    $replyArr["logindata"] = $logindata;
    $replyArr["parid"] = $PAROXOSID;
    $replyArr["token"] = $myParoxosToken;
    $replyArr["refreshtoken"] = $myParoxosRefreshToken;
  
    
    
    return $replyArr;
    
}





function paroxos_impact_NewTokenToDatabase($inParoxosId, $inToken, $inRefresh, $inExpDate){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $inParoxosId= $conn->real_escape_string($inParoxosId);
    $inToken= $conn->real_escape_string($inToken);
    $inRefresh= $conn->real_escape_string($inRefresh);
    $inExpDate= $conn->real_escape_string($inExpDate);

    $sql10 = "UPDATE paroxoi SET token='$inToken',refreshtoken='$inRefresh',tokenlimitdttm='$inExpDate' WHERE id=$inParoxosId "; 
    $conn->query($sql10);
    
    $conn->close();
    
}






//FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFf
function paroxos_impact_costructJSONdata($ParId, $DebugONimpact="1"){ 
    
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $ParId= $conn->real_escape_string($ParId);
    
    
    if($DebugONimpact=="1"){
        //$conn->query("DELETE FROM temp");
        $inParamsArrDebug = json_encode($inParamsArr);
        $DebugTxt = $conn->real_escape_string("PAROXOS_IMPACT.PHP GO!!!! ##################   ok:$ok  param:$param  inParamsArr:  $inParamsArrDebug  ");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    
    $PAROXOSID = "1";
    $myParoxosCompanyAFM  = "EL000000000";
   
    $myParoxosApiUrlBASE = "0.0.0.0";
    $myParoxosApiKEY = "none";
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    $sql105 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_VATNUMBER'";
    $rs105 = $conn->query($sql105);
    while ($row105 = $rs105->fetch_array(MYSQLI_NUM)) {
        $myParoxosCompanyAFM = $row105[1];
    }
    $rs105->free();
    
    
    $sql110 = "SELECT id, IF(testmode=0, apiurl , test_apiurl) AS myUrl, IF(testmode=0, par_key, test_parkey) AS myKey FROM paroxoi WHERE id=$PAROXOSID";
    $rs110 = $conn->query($sql110);
    while ($row110 = $rs110->fetch_array(MYSQLI_NUM)) {
        $myParoxosApiUrlBASE =  "https://".$row110[1];  
        $myParoxosApiKEY = $row110[2];  
    }
    $rs110->free();
    
        
    //------- PARASTATIKO ARRAY NO CONNECTION SIGNATURE -------------------------------------------------------------------------------------
    $noConnectionParArr = array();
    $noConnectionParArr["Domain"] = "0.0.0.0";
    $noConnectionParArr["IssuerTin"] = $myParoxosCompanyAFM;
    $noConnectionParArr["CustomerTin"] = "";
    $noConnectionParArr["CustomerName"] = "";
    $noConnectionParArr["InvoiceType"] = "";
    $noConnectionParArr["Series"] = "";
    $noConnectionParArr["Number"] = "";
    $noConnectionParArr["DateIssued"] = "";
    $noConnectionParArr["TotalAmount"] = "0";
    $noConnectionParArr["TotalNetAmount"] = "0";
    $noConnectionParArr["TotalVatAmount"] = "0";
    $noConnectionParArr["InternalId"] = "0";
    $noConnectionParArr["Signature"] = "";
    
    
    
    
    //------- PARASTATIKO ARRAY CONSTRUCTION ----------------------------------------------------------------------------------------------
    $ParArray = array();
    $ParArray["DocumentTypeCode"] = "NONE";
    $ParArray["series"] = "ΑΝΕΥ";
    $ParArray["number"] = "0";
    $ParArray["CurrencyCode"] = "EUR";
    $ParArray["invoiceTypeCode"] = "";
    $ParArray["correlatedInvoices"] = array();  //Correlated Invoices - AADE field  array[integer <int64>] or null
    //MINIMUM REQUIRED
    
    
    $ParArray["currency"] = "EUR";
    $ParArray["iaprSignPolicy"] = "DEFAULT";
    $ParArray["invoiceType"] = "";
    $ParArray["DocumentType"] = "";
    $ParArray["issuerFormatedInvoiceSeriesNumber"] = "XXX#000";
    $ParArray["relativeDocuments"] = array();
    $ParArray["multipleConnectedMarks"] = array();
    $ParArray["InternalId"] = "";
    $ParArray["sendmethod"] = "A";
    $ParArray["AdditionalDetails"] = array();
    $ParArray["AdditionalDetails"]["TransmissionMethod"] = "A";
    
    $ParArray["DistributionDetails"] = array();
    
    
    
    $isCurrParastNegativeValues = "0";
    //                 0       1            2             3              4              5      6          7            8
    $sql10 = "SELECT t1.id, t1.`name`, t3.mydatatype, t2.seirastr, t1.parnum, t1.shortname, t1.dttm , t1.tblname , t3.valmult
              FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires = t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id LEFT JOIN pargroups t4 ON t2.fk_pargroups=t4.id
              WHERE t1.id= $ParId AND t2.isactive=1 AND t3.isactive=1 AND t4.isactive=1";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $ParArray["InternalId"] =  $row10[0];
        $ParArray["DocumentType"] =  $row10[1];
        $ParArray["invoiceType"] =  $row10[1];
        $ParArray["invoiceTypeCode"] = $row10[2];
        $ParArray["series"] = $row10[3];
        $ParArray["number"] = $row10[4];
        $ParArray["issuerFormatedInvoiceSeriesNumber"] = $row10[5];
        $MysqlDttm = $row10[6];
        $ISOdttm = date("Y-m-d\TH:i:sO",strtotime($MysqlDttm));
        $ParArray["DateIssued"] = $ISOdttm;
        
        if($ParArray["invoiceTypeCode"]=="8.6"){
            $ParArray["tableAA"] =  $row10[7];
            $ParArray["tableId"] =  $row10[7];
        }
        
        if($row10[8]=='-1'){
            $isCurrParastNegativeValues = "1";
        }
        
        $ParArray["DistributionDetails"]["InternalDocumentId"]=$row10[0];
        $noConnectionParArr["InternalId"] =$row10[0];
        $noConnectionParArr["Series"]  = $row10[3];
        $noConnectionParArr["Number"]  = $row10[4];
        
        $noConnectionParArrDateIssuedSTR  = preg_replace('/[\-\:]/', '', $MysqlDttm);
        $noConnectionParArrDateIssuedSTR = str_replace(' ', '', $noConnectionParArrDateIssuedSTR);
        $noConnectionParArr["DateIssued"]  = $noConnectionParArrDateIssuedSTR;
        
        $noConnectionParArr["InvoiceType"] = $row10[2];
        
        
    }
    $rs10->free();
    
    
    
    $relativeDocuments = array();
    $correlatedInvoices = array();
    $multipleConnectedMarks = array();
    
    
    $sql12 = "SELECT t1.id, CONCAT(t3.shortname,'-',t2.parnum) AS parShortName, t2.mydatamark
              FROM parastrelevant t1 LEFT JOIN parastatika t2 ON t1.relparid=t2.id  LEFT JOIN parseires t3 ON t2.fk_parseires=t3.id
              WHERE t1.fk_parastatika = $ParId";
    
    
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($relativeDocuments, $row12[1]);
        array_push($correlatedInvoices, $row12[2]);
        array_push($multipleConnectedMarks, $row12[2]);
    }
    $rs12->free();
    $ParArray["relativeDocuments"] = $relativeDocuments;
    $ParArray["multipleConnectedMarks"] = $correlatedInvoices;
    $ParArray["correlatedInvoices"] = $multipleConnectedMarks;
    
    
    
    
    
    //   $myParoxosApiUrlBASE
    //#############  OK SET INIT PARAMETERS  ###############################
    if($ParArray["invoiceTypeCode"]=="1.1" || $ParArray["invoiceTypeCode"]=="8.6" || $ParArray["invoiceTypeCode"]=="11.1"){
        $ParArray["DocumentTypeCode"] = "INVOICE";
        $myParoxosApiUrl = $myParoxosApiUrlBASE."/Invoice/json";
        
        //$myParoxosApiUrl = "https://einvoiceapiuat.impact.gr/Invoice/json";
        //$myParoxosApiUrlBase = "https://einvoiceapiuat.impact.gr/";
        //$myParoxosApiUrlInv = "Invoice/json";
    }
    
    if($ParArray["invoiceTypeCode"]=="11.4" || $ParArray["invoiceTypeCode"]=="5.1"){
        $ParArray["DocumentTypeCode"] = "INVOICE";
        $myParoxosApiUrl = $myParoxosApiUrlBASE."/Invoice/credit";
        
        //$myParoxosApiUrl = "https://einvoiceapiuat.impact.gr/Invoice/credit";
        //$myParoxosApiUrlBase = "https://einvoiceapiuat.impact.gr/";
        //$myParoxosApiUrlInv = "Invoice/credit";
    }
    
    
    
    
    
    
    
    //*****ISSUER  ############################################################
    $ParArray["issuer"] = array();
    $ParArray["issuer"]["vat"] = $myParoxosCompanyAFM;
    $ParArray["issuer"]["address"] = array();
    $ParArray["issuer"]["address"]["country"] = "GREECE";
    $ParArray["issuer"]["address"]["countryCode"] = "GR";
    $ParArray["issuer"]["registeredName"] = "";
    //MINIMUM REQUIRED
    
    
    //$ParArray["issuer"]["TaxRepresentativeName"] = "";
    //$ParArray["issuer"]["TaxRepresentativeVat"] = $myParoxosCompanyAFM;
    //$ParArray["issuer"]["TaxRepresentativeCountryCode"] = "GR";
    //IAPR  REQ
    
    
    
    //$ParArray["issuer"]["brandName"] = "";
    
    $ParArray["issuer"]["taxOffice"] = "";
    $ParArray["issuer"]["activities"] = array();
    $ParArray["issuer"]["activities"][0] = "ΙΔΙΩΤΗΣ";
    $ParArray["issuer"]["address"]["postal"] = "";
    $ParArray["issuer"]["address"]["branchCode"] = "0";
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_NAME'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["registeredName"] = $row20[1];
        $ParArray["issuer"]["TaxRepresentativeName"] = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_VATNUMBER'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["vat"] = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_TAXOFFICE'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["taxOffice"] = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_ACTIVITIES'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["activities"][0] = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_TAXOFFICE'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["taxOffice"] = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_ADDRESS'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["address"]["street"]  = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_ADDRESSNUM'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["address"]["number"]  = $row20[1];
    }
    $rs20->free();
    
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_CITY'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["address"]["city"]  = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_ZIP'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["address"]["postal"]  = $row20[1];
    }
    $rs20->free();
    
    
    /*
     if($DebugONimpact=="1"){
     $currDttm = getCurrentMysqlDateTime();
     $JsonParDataTemp  = json_encode($ParArray["issuer"]);
     $DebugTxt = $conn->real_escape_string("Parastatiko IMPACT issuer: ".$JsonParDataTemp);
     $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
     $conn->query($debugSql);
     }
     */
    
    
    
    
    //*****COUNTERPARTY-  ####################################################################
    $ParArray["counterParty"] = array();
    $ParArray["counterParty"]["registeredName"] = "ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ";
    $ParArray["counterParty"]["vat"] = "000000000";
    $ParArray["counterParty"]["address"] = array();
    $ParArray["counterParty"]["address"]["country"] = "GREECE";
    $ParArray["counterParty"]["address"]["countryCode"] = "GR";
    //MINIMUM
    
    $noConnectionParArr["CustomerName"] = "ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ";
    
    
    if($ParArray["DocumentType"]=="1.1"){
        
        //$ParArray["counterParty"]["brandName"] = "";
        
        $ParArray["counterParty"]["taxOffice"] = "";
        $ParArray["counterParty"]["activities"] = array();
        $ParArray["counterParty"]["activities"][0] =  "ΕΠΑΓΓΕΛΜΑ";
        
        //$ParArray["counterParty"]["address"]["municipality"] = "ΖΑΚΥΝΘΟΣ";
        $ParArray["counterParty"]["address"]["city"] = "";
        $ParArray["counterParty"]["address"]["street"] = "";
        $ParArray["counterParty"]["address"]["number"] = "";
        $ParArray["counterParty"]["address"]["postal"] = "";
        $ParArray["counterParty"]["address"]["branchCode"] = "";
        $ParArray["counterParty"]["emails"] = array();
        $ParArray["counterParty"]["emails"][0] = "info@droggitis.gr";
        
        $sql30 = "SELECT t2.id , t2.`name`, t2.afm, t2.doy, t2.profession, 'GREECE' , t2.countrycode, t2.area, t2.city, t2.address,t2.`addressnum`, t2.tk,t2.ypokat
              FROM parastatika t1 LEFT JOIN customers t2 ON t1.fk_customers=t2.id
              WHERE t1.id = $ParId";
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $ParArray["counterParty"]["registeredName"]  = $row30[1];
            $ParArray["counterParty"]["vat"]  = $row30[2];
            $ParArray["counterParty"]["taxOffice"]  = $row30[3];
            $ParArray["counterParty"]["activities"][0]  = $row30[4];
            $ParArray["counterParty"]["address"]["country"]  = $row30[5];
            $ParArray["counterParty"]["address"]["countryCode"]  = $row30[6];
            $ParArray["counterParty"]["address"]["city"]  = $row30[7];
            $ParArray["counterParty"]["address"]["street"]  = $row30[8];
            $ParArray["counterParty"]["address"]["number"]  = $row30[9];
            $ParArray["counterParty"]["address"]["postal"]  = $row30[10];
            $ParArray["counterParty"]["address"]["branchCode"]  = $row30[11];
            
            $noConnectionParArr["CustomerTin"]  = $row30[2];
            $noConnectionParArr["CustomerName"] = $row30[1];
            
        }
        $rs30->free();
        
        
        
        //*****Receipient********  -----------------------------------
        $ParArray["Recipient"] = array();
        $ParArray["Recipient"]["address"] = array();
        $ParArray["Recipient"]["address"]["city"] = $ParArray["counterParty"]["address"]["city"] ;
        $ParArray["Recipient"]["address"]["postal"] = $ParArray["counterParty"]["address"]["postal"] ;
        $ParArray["Recipient"]["address"]["countryCode"] = "GR";
        //IAPR MIN
        
               
        //----------

        
    }//end if($ParArray["DocumentType"]=="1.1"){
    
    
    /*
     if($DebugONimpact=="1"){
     $currDttm = getCurrentMysqlDateTime();
     $JsonParDataTemp  = json_encode($ParArray["counterParty"]);
     $DebugTxt = $conn->real_escape_string("Parastatiko IMPACT  counterParty: ".$JsonParDataTemp);
     $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
     $conn->query($debugSql);
     }
     */
    
    
    
    
    
    
    
    
    
    
    //################################################################################################################################
    //###################################################  PARLINES  #################################################################
    //################################################################################################################################
    $ParArray["details"] = array();
    
    
    
    $lineNo = 1 ;
    //                 0           1                    2             3            4       5          6            7               8
    //                      9                        10              11
    $sql40 = "SELECT t1.id, t1.itemname, t3.`name` AS mmName, t1.mydatammcat, t1.qty, t1.price,  t1.netval , t1.vatammount , t1.mydatavatcat,
                      t6.mydataXarakt, t1.mydataitemcat, t3.measurementUnitCodeEN
              FROM parlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id LEFT JOIN mm t3 ON t2.fk_mm=t3.id
                LEFT JOIN parastatika t4 ON t1.fk_parastatika=t4.id LEFT JOIN parseires t5 ON t4.fk_parseires=t5.id LEFT JOIN partypes t6 ON t5.fk_partypes=t6.id
              WHERE t1.fk_parastatika= $ParId  ORDER BY t1.id";
    $rs40 = $conn->query($sql40);
    while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
        $ParLine = array();
        $ParLine["lineNo"]  = strval($lineNo);
        $ParLine["code"]  = $row40[0];
        $ParLine["measurementUnitCode"]  = $row40[3];
        if($row40[4]!=0){
            $ParLine["unitPrice"]  = $row40[6]/$row40[4];
        }else {   $ParLine["unitPrice"]  = "0"; }
        $ParLine["netTotal"]  = $row40[6];
        $ParLine["vatCategoryCode"] =  $row40[8];
        $ParLine["vatTotal"]  = $row40[7];
        $ParLine["InvoiceDetailTypeCode"]  = "0";   // ???????????????????????????? WHAT IS THIS ?????????????????????????????????
        $ParLine["incomeClassification"] = array();
        $ParLine["incomeClassification"]["classificationTypeCode"] = $row40[9];
        $ParLine["incomeClassification"]["classificationCategoryCode"] = $row40[10];
        $ParLine["incomeClassification"]["amount"] = $row40[6];
        
        
        //MINIMUM REQUIREMENTS
        
        
        if($ParArray["invoiceTypeCode"]=="8.6"){
            $ParLine["incomeClassification"]["classificationTypeCode"] = "";
            $ParLine["incomeClassification"]["classificationCategoryCode"] = "category1_95";
        }
        
        
        $ParLine["measurementUnitCodeEN"] = $row40[11];
        $ParLine["TotalNetValueBeforeTotalDiscount"] = $row40[6];
        $ParLine["VatExemptionCategoryCode"] = 0;        //---------LATER
        
        
        $ParLine["descriptions"] = array();
        $ParLine["descriptions"][0]  = $row40[1];
        $ParLine["measurementUnit"]  = $row40[2];
        $ParLine["Quantity"]  = $row40[4];
        $ParLine["Total"]  = $row40[5];
        $ParLine["unitPrice"]  = $row40[4];  //----
        
        $ParLine["recordTypeCode"]  = "0";  // Normal invoice detail line
        if($isCurrParastNegativeValues=='1'){
            $ParLine["recordTypeCode"]  = "7";  // Negative invoice detail line
        }
        
        
        array_push($ParArray["details"], $ParLine);
        $lineNo += 1;
        
        
    }
    $rs40->free();
    
    /*
     if($DebugONimpact=="1"){
     $currDttm = getCurrentMysqlDateTime();
     $JsonParDataTemp  = json_encode($ParArray["details"]);
     $DebugTxt = $conn->real_escape_string("Parastatiko IMPACT details: ".$JsonParDataTemp);
     $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
     $conn->query($debugSql);
     }
     */
    
    //################################################################################################################################
    //###################################################  PARLINES  END  #################################################################
    //################################################################################################################################
    
    
    
    
    //***$ParArray["Summaries"] = array();
    $ParArray["Summaries"] = array();
    $ParArray["Summaries"]["totalNetAmount"] = 0;
    $ParArray["Summaries"]["totalVATAmount"] = 0;
    $ParArray["Summaries"]["totalGrossValue"] = 0;
    //MINIMUM REQUIREMENTS
    
    $sql50 = "SELECT t1.id, t1.totalnetval , t1.totalvatammount, t1.totalgrossval
                FROM  parastatika t1
                WHERE t1.id = $ParId   ";
    $rs50 = $conn->query($sql50);
    while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
        $ParArray["Summaries"]["totalNetAmount"] = $row50[1];
        $ParArray["Summaries"]["totalVATAmount"] = $row50[2];
        $ParArray["Summaries"]["totalGrossValue"] = $row50[3];
        
        $noConnectionParArr["TotalAmount"] = $row50[3];
        $noConnectionParArr["TotalNetAmount"] = $row50[1];
        $noConnectionParArr["TotalVatAmount"] = $row50[2];
        
    }
    $rs50->free();
    
    /*
     if($DebugONimpact=="1"){
     $currDttm = getCurrentMysqlDateTime();
     $JsonParDataTemp  = json_encode($ParArray["Summaries"]);
     $DebugTxt = $conn->real_escape_string("Parastatiko IMPACT Summaries: ".$JsonParDataTemp);
     $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
     $conn->query($debugSql);
     }
     */
    
    //*************************vatAnalysis
    
    $ParArray["vatAnalysis"] = array();
    /*
     $ParVatAnalysisLine = array();
     $ParVatAnalysisLine["name"] = "24%";
     $ParVatAnalysisLine["percentage"] = 24;
     $ParVatAnalysisLine["vatAmount"] = 0;
     $ParVatAnalysisLine["initialAmount"] = 0;
     $ParVatAnalysisLine["grossAmount"] = 0;
     $ParVatAnalysisLine["myDataCode"] = 0;
     $ParVatAnalysisLine["vatExemptionCode"] = 0;
     $ParVatAnalysisLine["vatExemption"] = "";
     underlyingValue
     */
    
    $sql60 = "SELECT t1.vatval, SUM(t1.vatammount) AS vAmmount, SUM(netval) AS netAmmount, SUM(price) AS grossAmmount ,    t1.mydatavatcat
      FROM  parlines t1 LEFT JOIN vat t2 ON t1.fk_vat=t2.id
      WHERE t1.fk_parastatika= $ParId
      GROUP BY t1.vatval ,  t1.mydatavatcat";
    $rs60 = $conn->query($sql60);
    while ($row60 = $rs60->fetch_array(MYSQLI_NUM)) {
        $VatLine = array();
        $VatLine["name"] = $row60[0]."%";
        $VatLine["percentage"] = $row60[0];
        $VatLine["vatAmount"] = $row60[1];
        $VatLine["initialAmount"] = $row60[2];
        $VatLine["underlyingValue"] = $row60[2];
        $VatLine["grossAmount"] = $row60[3];
        $VatLine["myDataCode"] = $row60[4];
        $VatLine["vatExemptionCode"] = "0";
        $VatLine["vatExemption"] = "";
        array_push($ParArray["vatAnalysis"], $VatLine);
    }
    $rs60->free();
    
    /*
     if($DebugONimpact=="1"){
     $currDttm = getCurrentMysqlDateTime();
     $JsonParDataTemp  = json_encode($ParArray["vatAnalysis"]);
     $DebugTxt = $conn->real_escape_string("Parastatiko IMPACT vatAnalysis: ".$JsonParDataTemp);
     $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
     $conn->query($debugSql);
     }
     */
    
    
    //*************************paymentDetails
    $ParArray["paymentDetails"] = array();
    $ParArray["paymentDetails"]["paymentMethods"] = array();
    
    
    /*
     //$ParArray["paymentDetails"]["transactionPaymentTerms"] = "ΣΕ ΠΙΣΤΩΣΗ";
     $ParArray["paymentDetails"]["paymentDate"] = "00/00/0000";
     $ParArray["paymentDetails"]["paymentMethods"] = array();
     $ParPaymentMethod = array();
     $ParPaymentMethod["paymentMethodId"] = "";
     $ParPaymentMethod["paymentMethodType"] = "ΚΑΤΑΘΕΣΗ ΣΕ ΤΡΑΠΕΖΑ";
     $ParPaymentMethod["paymentMethodTy $JsonParData  = json_encode($ParArray);
     
     if($DebugONimpact=="1"){
     $currDttm = getCurrentMysqlDateTime();
     $DebugTxt = $conn->real_escape_string("Data To Send: ".$JsonParData);
     $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
     $conn->query($debugSql);
     }peCode"] = "IAPR";
     $ParPaymentMethod["amount"] = 0;
     
     $ParPaymentMethod["transactionId"] = "";    //POS
     $ParPaymentMethod["cardNumber"] = "**** *** **** *** 1234";
     $ParPaymentMethod["stan"] = 0;   //System Trace Audit Number
     $ParPaymentMethod["rrn"] = "";  //Reference Retrieval Number
     $ParPaymentMethod["auth"] = 0;  //Card Authorization
     $ParPaymentMethod["applicationLabel"] = "Debit Mastercard";
     $ParPaymentMethod["tipAmount"] = 0;
     $ParPaymentMethod["providersSignature"] = "";  //Signature generated by the provider using PosInput as the raw input. Required by myData when PaymentMethodTypeCode is 7
     $ParPaymentMethod["ecrToken"] = "";  //Signature generated by the tax machine - ERP channel only
     $ParPaymentMethod["posInput"] = ""; //Raw data based on which the ProvidersSignature was generated. Required by myData when PaymentMethodTypeCode is 7
     $ParPaymentMethod["terminalId"] = ""; //POS TID required by myData when ProvidersSignature is provided.
     $ParPaymentMethod["paymentDate"] = "";
     */
    
    $sql70 = "SELECT t1.id, t2.id AS payMethonId, t2.`name` AS paymentMethodType,  t2.mydata AS paymentMethodTypeCode, t1.ammount , 
                t4.id AS pdevId, t4.tid AS pdevTID   
              FROM paymentlines t1 LEFT JOIN paytypes t2 ON t1.fk_paytypes=t2.id   LEFT JOIN payments t3 ON t1.fk_payments=t3.id  
                LEFT JOIN posdevices t4 ON t2.fk_posdevices=t4.id 
                LEFT JOIN posvendors t5 ON t4.fk_posvendors=t5.id   
              WHERE t3.fk_parastatika= $ParId   ORDER BY t1.id ";
    
    
    $rs70 = $conn->query($sql70);
    while ($row70 = $rs70->fetch_array(MYSQLI_NUM)) {
        $ParPaymentMethod = array();
        $ParPaymentMethod["paymentMethodId"] = $row70[1];
        $ParPaymentMethod["paymentMethodType"] = $row70[2];
        $ParPaymentMethod["paymentMethodTypeCode"] = $row70[3];
        $ParPaymentMethod["amount"] = $row70[4];
        
        $ParPaymentMethod["terminalid"]  = $row70[6];
        $ParPaymentMethod["applicationLabel"] =  $row70[2];    //Debit MasterCard

        //$ParPaymentMethod["providersSignature"] = "";     //Signature generated by the provider using PosInput as the raw input. Required by myData when PaymentMethodTypeCode is 7        
        
        array_push($ParArray["paymentDetails"]["paymentMethods"], $ParPaymentMethod);
    }
    $rs70->free();
    
    
    if($DebugONimpact=="1"){
        $JsonParData  = json_encode($ParArray);
        $DebugTxt = $conn->real_escape_string("Parastatiko IMPACT JsonParData: ".$JsonParData);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql); 
    }
    
    
    //No Connection Validation Signature
    $NoConnValSngSTRING = $noConnectionParArr["IssuerTin"]."-".$noConnectionParArr["Series"]."-".$noConnectionParArr["Number"] ;
    $NoConnValSngSTRING .="-".$noConnectionParArr["DateIssued"]."-".$noConnectionParArr["TotalAmount"]."-".$noConnectionParArr["InternalId"];
    $NoConnValSngSTRING .="-".$myParoxosApiKEY;
    //String is Already utf8
    //$NoConnValSngSHA1 = md5(serialize($NoConnValSngSTRING));
    $NoConnValSngHEX = sha1($NoConnValSngSTRING,false) ;
    $noConnectionParArr["Signature"]  = $NoConnValSngHEX;
    
    
    
    /*
    $noConnQrCode =  $myParoxosApiUrlBASE."/TransmissionFailure?issuerTin=".$noConnectionParArr["IssuerTin"]."&customerTin={customerTin}&customerNa
    me={customerName}&invoiceType={invoiceType}&series={documentSeries}&number={documentNum
    ber}&dateIssued={dateIssued}&totalAmount={totalAmount}&totalNetAmount={totalNetAmount}&
    totalVatAmount={totalVatAmount}&internalId={internalId}&signature={validationSignature}";
    */
    
    
    $noConnQrCode =  "TransmissionFailure?issuerTin=".$noConnectionParArr["IssuerTin"];
    $noConnQrCode .="&customerTin=".$noConnectionParArr["CustomerTin"];
       // $currCustomerNameURIsafe = rawurlencode($noConnectionParArr["CustomerName"]);
    $noConnQrCode .="&customerName=".$noConnectionParArr["CustomerName"];
    $noConnQrCode .= "&invoiceType=".$noConnectionParArr["InvoiceType"]."&series=".$noConnectionParArr["Series"];
    $noConnQrCode .= "&number=".$noConnectionParArr["Number"]."&dateIssued=".$noConnectionParArr["DateIssued"];
    $noConnQrCode .= "&totalAmount=".$noConnectionParArr["TotalAmount"]."&totalNetAmount=".$noConnectionParArr["TotalNetAmount"];
    $noConnQrCode .= "&totalVatAmount=".$noConnectionParArr["TotalVatAmount"]."&internalId=".$noConnectionParArr["InternalId"];
    $noConnQrCode .= "&signature=".$noConnectionParArr["Signature"];
    
    
    $noConnQrCodeFinal = $myParoxosApiUrlBASE."/".$noConnQrCode;
    $noConnQrCodeSafeURI = $myParoxosApiUrlBASE."/".rawurlencode($noConnQrCode);
    
    
    
    if($DebugONimpact=="1"){
        $DebugTxt = $conn->real_escape_string("Parastatiko IMPACT noConnQrCodeFinal: ".$noConnQrCodeFinal);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    if($DebugONimpact=="1"){
        $DebugTxt = $conn->real_escape_string("Parastatiko IMPACT noConnQrCodeSafeURI: $noConnQrCodeSafeURI");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    //$noConnQrCodeSafeMysql = $conn->real_escape_string($noConnQrCode);
    //$noConnQrCodeSafeURI = rawurlencode($noConnQrCodeSafeMysql);
   
   $noConnQrCodeSafeURIMysql = $conn->real_escape_string($noConnQrCodeSafeURI);
   
   $noConnSignatureSafeMysql = $conn->real_escape_string($noConnectionParArr["Signature"]);
    

   
   
   
   $sql80 = "UPDATE parastatika SET mydataqurl='$noConnQrCodeSafeURIMysql',signature='$noConnSignatureSafeMysql',mydataok='0',paroxosok='0'  WHERE id=$ParId ";
   $conn->query($sql80);
    
    
    
    $conn->close();
    
    $replyArr  = array();
    $replyArr = $ParArray;
    //$replyArr[1] = $myParoxosApiUrl;
    
    return $replyArr;
}







//FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFf
function paroxos_impact_TakeCareOfResponce($inResponceStatusCode, $inResponce, $ParastId , $DebugONimpact="1"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $ParastId= $conn->real_escape_string($ParastId);
    $responseArr = array();
    $responseArr = json_decode($inResponce,true);
    
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    $currSignature = "NONE";
    
    //Everything OK
    if($ParastId>0 && $inResponceStatusCode=="201"){
        $currMARK = $conn->real_escape_string($responseArr["mark"]);
        $currURL = $conn->real_escape_string($responseArr["url"]);
        $currUID = $conn->real_escape_string($responseArr["uid"]);
        $currSignature = $conn->real_escape_string($responseArr["signature"]);
        $currIntegritySignature = $conn->real_escape_string($responseArr["integritySignature"]);
        $currAuthenticationCode = $conn->real_escape_string($responseArr["authenticationCode"]);
        $currTimeStampISO = $conn->real_escape_string($responseArr["dateIssued"]);
        
        
        $currParoxosRemarks = "signature: ".$currSignature."  integritySignature:".$currIntegritySignature."  authenticationCode:".$currAuthenticationCode;
        
        $sql00 = "UPDATE parastatika SET paroxosok='1',mydatamark='$currMARK',mydatauid='$currUID',mydataqurl='$currURL',paroxosremarks='$currParoxosRemarks',
                signature='$currSignature',signaturetimestamp='$currTimeStampISO', par_connerror='0'  WHERE id=$ParastId";
        
        if($DebugONimpact=="1"){
            $DebugTxt = $conn->real_escape_string("PAROXOS IMPACT  sql00:  $sql00");
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
        $conn->query($sql00);
    }//END 201
    

    //Bar Request
    if($ParastId>0 && $inResponceStatusCode!="201"){
        
        $inResponce= $conn->real_escape_string($inResponce);   
        $inResponceStatusCode= $conn->real_escape_string($inResponceStatusCode);    
        
        $myRemark = "";
        $myConnError = "2";
        if( $inResponceStatusCode=="401"){$myRemark = "Impact - Bad Request";}
        if( $inResponceStatusCode=="401"){$myRemark = "Impact - Unauthorized"; $myConnError = "1";}
        if( $inResponceStatusCode=="408"){$myRemark = "Impact - Request Timeout"; $myConnError = "1";}
        if( $inResponceStatusCode=="409"){$myRemark = "Impact - Conflict"; $myConnError = "1";}
        if( $inResponceStatusCode=="500"){$myRemark = "Impact - Internal Server Error"; $myConnError = "1";}
        
        $sql100 = "INSERT INTO parasterrors (fk_parastatika, errorcode, dttm, errordetails,remarks ) VALUES ('$ParastId','$inResponceStatusCode','$currDttm','$inResponce','$myRemark')";
        if($DebugONimpact=="1"){
            $DebugTxt = $conn->real_escape_string("PAROXOS IMPACT  sql100:  $sql100");
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
        $conn->query($sql100);
        
        $sql120 = "UPDATE parastatika SET paroxosok='0', par_connerror='$myConnError' WHERE id=$ParastId";
        $conn->query($sql120);
        
        
    }//END Error Status Code
    

    $conn->close();
    
    return $currSignature;
}







//FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFf
function paroxos_impact_TakeCareOfResponceNoConnectERROR($ParastId, $ex01, $responseBODYDebug, $tokenurl, $DebugONimpact="1"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $ParastId= $conn->real_escape_string($ParastId);
    $responseBODYDebug= $conn->real_escape_string($responseBODYDebug);
    
    $sql110 = "INSERT INTO parasterrors (fk_parastatika, errorcode, dttm, errordetails,remarks ) VALUES ('$ParastId','0','$currDttm','$responseBODYDebug','NO CONNECTION:  $ex01')";
    $conn->query($sql110);
    
    $sql120 = "UPDATE parastatika SET paroxosok='0', par_connerror='1' WHERE id=$ParastId";
    $conn->query($sql120);
    
    
    if($DebugONimpact=="1"){
        $DebugTxt = $conn->real_escape_string("PAROXOS IMPACT  Guzzle ReplyError:  $ex01");
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        $DebugTxt = $conn->real_escape_string("PAROXOS IMPACT  Guzzle ReplyError BODY:  $responseBODYDebug");
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    $conn->close();
    
}








//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX



function checkIfParastatikoHasPendingEftPosTransactions($inParId){
    LogDebugDataInTempTable("PAROXOS IMPACT checkIfParastatikoHasPendingEftPosTransactions  GO! .... $inParId  .................");
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $PosTransactionsExist = 0;
    
    $sql10 = "SELECT t1.id, t1.ammount
            FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id LEFT JOIN parastatika t3 ON t2.fk_parastatika=t3.id
            LEFT JOIN paytypes t4 ON t1.fk_paytypes=t4.id LEFT JOIN posdevices t5 ON t4.fk_posdevices=t5.id
            LEFT JOIN posvendors t6 ON t5.fk_posvendors=t6.id
            WHERE t3.id='$inParId' AND t4.id>1 AND t5.id>1 AND t6.id>1";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        //array_push($resultArr, $row10);
        $PosTransactionsExist = 1;
    }
    $rs10->free();
    $conn->close();
    
    LogDebugDataInTempTable("PAROXOS IMPACT checkIfParastatikoHasPendingEftPosTransactions  return:  $PosTransactionsExist ");
    
    return $PosTransactionsExist;
    
}






function paroxos_impact_processPendingEftPosTransactions($inParId){
    LogDebugDataInTempTable("PAROXOS IMPACT paroxos_impact_processPendingEftPosTransactions  GO! ... $inParId  ..................");
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $EftPosTransactionsArr = array();
    
    
    
    $sql10 = "SELECT t1.id, t1.ammount, t5.id AS TID , t4.iseteroxr , t6.id AS vendorId , t5.id 
            FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id LEFT JOIN parastatika t3 ON t2.fk_parastatika=t3.id
            LEFT JOIN paytypes t4 ON t1.fk_paytypes=t4.id LEFT JOIN posdevices t5 ON t4.fk_posdevices=t5.id
            LEFT JOIN posvendors t6 ON t5.fk_posvendors=t6.id
            WHERE t3.id='$inParId' AND t4.id>1 AND t5.id>1 AND t6.id>1";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currPosTrArr = array();
        $currPosTrArr["myinfo"] = array();
        $currPosTrArr["trdata"] = array();
        
        
        $currPosTrArr["myinfo"]["tid"] = $row10[2];
        $currPosTrArr["myinfo"]["eteroxr"] = $row10[3];
        $currPosTrArr["myinfo"]["parid"] = $inParId;
        $currPosTrArr["myinfo"]["vendorid"] = $row10[4];
        $currPosTrArr["myinfo"]["paylineid"] = $row10[0];
        $currPosTrArr["myinfo"]["posdevid"] = $row10[5];
        
        
        $currPosTrArr["trdata"]["TxnType"] = "0";   //sale
        $currPosTrArr["trdata"]["Ammount"] = $row10[1];   
        $currPosTrArr["trdata"]["CurrencyCode"] = "978";   //euro
        $currPosTrArr["trdata"]["CustomerReference"] = $row10[0]; ;   //id
        $currPosTrArr["trdata"]["EcrTokenData"] = $inSignature;   
        
        if($currPosTrArr["myinfo"]["eteroxr"]=="1"){
            $currPosTrArr["trdata"]["PreloadTransaction"]=true;
            $currPosTrArr["trdata"]["PreloadExpiration"]="120";
        }else{
            $currPosTrArr["trdata"]["Timeout"] = "180"; 
        }
        
        
        array_push($EftPosTransactionsArr, $currPosTrArr);
    }
    $rs10->free();
    $conn->close();
    
    
    $EftPosTransactionsArrSize = sizeof($EftPosTransactionsArr);
    for ($i=0; $i< $EftPosTransactionsArrSize; $i++){
       
        
        $currPosDevId = $EftPosTransactionsArr[$i]["myinfo"]["posdevid"];
        $curVendorId = $EftPosTransactionsArr[$i]["myinfo"]["vendorid"];
        $currPaymentLineId = $EftPosTransactionsArr[$i]["myinfo"]["paylineid"];
                
        $posVendorPhpFile = "eftpos_1155.php";
        if($curVendorId=="2"){ $posVendorPhpFile = "eftpos_epay.php"; }
        if($curVendorId=="3"){ $posVendorPhpFile = "eftpos_viva.php"; }
                
        if($curVendorId!="1"){
            $GetKeyCommand="php ".$posVendorPhpFile."  GETPAYED  $currPosDevId  $currPaymentLineId   > /dev/null &";
            exec($GetKeyCommand);
            sleep(1);
        }
        
        
    }
    
    
    
}





//QQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQQ

function httpsReq_GetNewToken($InLoginData){
    
    $tokenurl = $InLoginData["url"];
    $logindata = $InLoginData["logindata"];
    
    $myParoxosToken = "NONE";
    $myRefreshToken = "NONE";
    $myRefreshTokenExpISO = "2000-01-01T01:01:01.000Z";
    
    
    
    
    $FullUrl = "https://".$tokenurl."/Authentication/login";
    $Jsonlogindata  = json_encode($logindata);
    
    $client1 = new \GuzzleHttp\Client();
    try{
        $raw_response1 = $client1->request ('POST', $FullUrl, [
            'body' => $Jsonlogindata,
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'User-Agent' => 'RSystem3 by Droggitis IT Systems'
            ],
        ]);
        
        $response1 = $raw_response1->getBody()->getContents();
        
        $ReplyArr = json_decode($response1,true);
        $myParoxosToken =  $ReplyArr["accessToken"];
        $myRefreshToken =  $ReplyArr["refreshToken"]["token"];
        $myRefreshTokenExpISO =  $ReplyArr["refreshToken"]["expires"];
        
    }catch (Exception $ex01){
        if($DebugONimpact=="1"){
            LogDebugDataInTempTable("PAROXOS IMPACT TOKEN Guzzle ReplyError:  $ex01");
        }
        //echo $ex;
    }
    
    
    $currParoxosId = $InLoginData["parid"];
    
    $localTimeZone = new DateTimeZone('Europe/Athens'); // Example: New York time
    $TokenLimitDtPHPdatetimeZULU = new DateTime($myRefreshTokenExpISO);
    $TokenLimitDtPHPdatetimeLocal = $TokenLimitDtPHPdatetimeZULU->setTimezone($localTimeZone);
    
    $myParoxosRefreshTokenDateTime =  $TokenLimitDtPHPdatetimeLocal->format('Y-m-d H:i:s.u');
    
    paroxos_impact_NewTokenToDatabase($currParoxosId, $myParoxosToken, $myRefreshToken, $myParoxosRefreshTokenDateTime);

    return  $myParoxosToken;

}













 
 
 
 function httpsReq_SendParastatiko($InInitParams, $inParId){
     LogDebugDataInTempTable("httpsReq_SendParastatiko  GO ..... $inParId ................");
        
     $Parastatiko = array();
     $Parastatiko = paroxos_impact_costructJSONdata($inParId,"0");
     
     $myParoxosBaseUrl = $InInitParams["url"];
     $myParoxosApiUrl = "https://".$myParoxosBaseUrl."/Invoice/json";
     
     $JsonParData  = json_encode($Parastatiko);
     
     $myParoxosToken =  $InInitParams["token"];
     

     $client = new \GuzzleHttp\Client();
     
     $myParoxosTokenBearer = "Bearer ".$myParoxosToken;
     
     //  $myParoxosTokenBearer = "DEBUG-DEBUG-DEBUG   ERROR TOKEN ON PURPOSE";
     //  $myParoxosApiUrl = "https://DEBURERRORONPURPOSEeinvoiceapiuat.impact.gr/Invoice/json";
     
     $ResponceStatusCode = "NONE";
     
     $myParoxosSignatute = "NONE";
     
     
     try{
         $raw_response = $client->request ('POST', $myParoxosApiUrl, [
             'body' => $JsonParData,
             'headers' => [
                 'Content-Type' => 'application/json',
                 'Accept' => 'application/json',
                 'Authorization' => $myParoxosTokenBearer,
                 'sendMethod' => 'A',
             ],
             'http_errors' => false,
         ]);
         
         
         $ResponceStatusCode = $raw_response->getStatusCode();
         $response = $raw_response->getBody()->getContents();
         
         if($DebugONimpact=="1"){
             LogDebugDataInTempTable("PAROXOS-IMPACT-PHP  ResponceStatusCode: $ResponceStatusCode ");
             LogDebugDataInTempTable("PAROXOS-IMPACT-PHP  response: $response ");
         }
         
         $myParoxosSignatute = paroxos_impact_TakeCareOfResponce($ResponceStatusCode,$response,$inParId, "1");
         
     }catch (Exception $ex01){
         //No Internet Or Impact Connection Scenario
         LogDebugDataInTempTable("PAROXOS-IMPACT-PHP  Connection ERROR  ");
         paroxos_impact_TakeCareOfResponceNoConnectERROR($inParId,$ex01,"Seems No Connection",  "1");
     }
     
     
     LogDebugDataInTempTable("httpsReq_SendParastatiko  END  signature: $myParoxosSignatute");
     return $myParoxosSignatute;
     
 }
 
 
 
 
 
 
 function httpsReq_EFTposReqInitConnection($InInitParams, $inPosDevId){
     $basenurl = $InInitParams["url"];
     
     
     
     
     
 }
 
 
 
 
 //################################################################################################################################
 //################################################################################################################################
 //################################################################################################################################
 //################################################################################################################################
 //          MAIN   
 //################################################################################################################################
 //################################################################################################################################
 //################################################################################################################################
 
 
 
 //$myParoxosToken = "NONE";
 //$tokenurl = "0.0.0.0";
 
 $logindata = array();
 $ImpactLoginData = array();
 $EftPosPendingResponcesArr = array();
 
 
 
 $ImpactLoginData = paroxos_impact_getLoginData();
 $ImpactLoginData["token"] =   httpsReq_GetNewToken($ImpactLoginData);
 
  
 
 
 
 
 
 if($param=="INVOICE" &&  $ok==1){
     LogDebugDataInTempTable("Paroxos Impact   INVOICE ............");
     $ISPsingature = "NONE";
     $EftPosStuffToDo = 0;
     $ISPsingature = httpsReq_SendParastatiko($ImpactLoginData, $id);
     
     LogDebugDataInTempTable("Paroxos Impact   Signature >>> $ISPsingature  ");
     
     $EftPosStuffToDo = checkIfParastatikoHasPendingEftPosTransactions($id);
     if($EftPosStuffToDo==1){
         paroxos_impact_processPendingEftPosTransactions($id);
     }
     
     
 }
  
 
 
 
 
 
 
 
 if($param=="EFTPOSINITCONN" &&  $ok==1){
     httpsReq_EFTposReqInitConnection($ImpactLoginData, $id);
 }
 
 
 
 
 
 
 
 
 
 if($ok=='0'){
     $resultArr =  array();
     $resultArr[0] = "NO DATA";
     echo json_encode($resultArr);
 }else{
     $resultArr =  array();
     $resultArr[0] = "SUCCESS";
     echo json_encode($resultArr);
     
 }
 


 

?>