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





$DebugONInvPortal ="0";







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


$currDttm = getCurrentMysqlDateTime();














//FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFf
function paroxos_invportal_costructJSONdata($ParId, $DebugONInvPortal="1"){
    
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $ParId= $conn->real_escape_string($ParId);
    
       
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
    
    

    
    
    
    
    //------- PARASTATIKO ARRAY CONSTRUCTION ----------------------------------------------------------------------------------------------
    $ParArray = array();
    $ParArray["issue_date"] = "NONE";
    $ParArray["self_pricing"] = false;
    $ParArray["issue_date"] = "NONE";
  
    $ParArray["header"] = array();
    $ParArray["header"]["code"] = "NONE";
    $ParArray["header"]["serial_number"] = "0";
    $ParArray["header"]["series"] = "ΑΝΕΥ";
    
    
   /* 
    $ParArray["header"]["special_invoice_category"] = "0";
    $ParArray["header"]["is_cancel_order"] = false;
    $ParArray["header"]["table_name"] = "NONE";
    */
    
    
    $ParArray["currency"] = array();
    $ParArray["currency"]["code"] = "EUR";
    /*
    $ParArray["DocumentTypeCode"] = "NONE";
    $ParArray["series"] = "ΑΝΕΥ";
    $ParArray["number"] = "0";
    $ParArray["CurrencyCode"] = "EUR";
    $ParArray["header"]["code"] = "";
    */
    $ParArray["correlated"] = array();  //Correlated Invoices - AADE field  array[integer <int64>] or null
    $ParArray["relativeDocuments"] = array();
    
    
    
    
    //MINIMUM REQUIRED
    
    
/*    
    $ParArray["iaprSignPolicy"] = "DEFAULT";
    $ParArray["invoiceType"] = "";
    $ParArray["header"]["code"] = "";
    $ParArray["issuerFormatedInvoiceSeriesNumber"] = "XXX#000";
    $ParArray["correlated"] = array();
    $ParArray["InternalId"] = "";
    $ParArray["sendmethod"] = "A";
    $ParArray["AdditionalDetails"] = array();
    $ParArray["AdditionalDetails"]["TransmissionMethod"] = "A";
    $ParArray["DistributionDetails"] = array();
  */  
    
    
    $isCurrParastNegativeValues = "0";
    //                 0       1            2             3              4              5      6          7            8                               9
    $sql10 = "SELECT t1.id, t1.`name`, t3.mydatatype, t2.seirastr, t1.parnum, t1.shortname, t1.dttm , t1.tblname , t3.valmult , t2.specialinvcat AS SpInvCat, 
                  IFNULL(t1.remarks,'0') AS parRemarks
              FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires = t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id LEFT JOIN pargroups t4 ON t2.fk_pargroups=t4.id
              WHERE t1.id= $ParId AND t2.isactive=1 AND t3.isactive=1 AND t4.isactive=1";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        //$ParArray["InternalId"] =  $row10[0];
        //$ParArray["header"]["code"] =  $row10[1];
        //$ParArray["invoiceType"] =  $row10[1];
        $ParArray["header"]["code"] = $row10[2];
        $ParArray["header"]["series"] = array();
        $ParArray["header"]["series"]["code"] = $row10[3];
        $ParArray["header"]["serial_number"] = $row10[4];
        
        //$ParArray["issuerFormatedInvoiceSeriesNumber"] = $row10[5];
        $MysqlDttm = $row10[6];
        $MysqlUTCdttm = convertGreeklMysqlDateTimeToUTC($MysqlDttm);
        $ParArray["issue_date"] = $MysqlUTCdttm;
        
        if($row10[10]!="0"){
            $ParArray["comments"]=$row10[10];
        }
        
        if($ParArray["header"]["code"]=="8.6" || $row10[9]=="12"){
            $ParArray["header"]["table_name"] =  $row10[7];
            $ParArray["header"]["is_cancel_order"] = false;
            //$ParArray["tableId"] =  $row10[7];
        }
        
        if($row10[8]=='-1'){
            $isCurrParastNegativeValues = "1";
        } 
        

        if($row10[9]>0){
            //$ParArray["special_invoice_category"] = $row10[9];
            $ParArray["header"]["special_invoice_category"]  = $row10[9];
        }
      
        
        
        
        /*
        //$ParArray["DistributionDetails"]["InternalDocumentId"]=$row10[0];
        $noConnectionParArr["InternalId"] =$row10[0];
        $noConnectionParArr["Series"]  = $row10[3];
        $noConnectionParArr["Number"]  = $row10[4];
        $noConnectionParArrDateIssuedSTR  = preg_replace('/[\-\:]/', '', $MysqlDttm);
        $noConnectionParArrDateIssuedSTR = str_replace(' ', '', $noConnectionParArrDateIssuedSTR);
        $noConnectionParArr["DateIssued"]  = $noConnectionParArrDateIssuedSTR;
        $noConnectionParArr["InvoiceType"] = $row10[2];
        */
        
    }
    $rs10->free();
    
    
    
    
    
    
    $relativeDocuments = array();
    $correlated = array();
    
    
    $sql12 = "SELECT t1.id, CONCAT(t3.shortname,'-',t2.parnum) AS parShortName, t2.mydatamark
              FROM parastrelevant t1 LEFT JOIN parastatika t2 ON t1.relparid=t2.id  LEFT JOIN parseires t3 ON t2.fk_parseires=t3.id
              WHERE t1.fk_parastatika = $ParId";
    
    
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($relativeDocuments, $row12[1]);
        array_push($correlated, intval($row12[2]));
    }
    $rs12->free();
    $ParArray["relativeDocuments"] = $relativeDocuments;
    $ParArray["correlated"] = $correlated;
    
    
    
    
    
    
    
    //   $myParoxosApiUrlBASE
    //#############  OK SET INIT PARAMETERS  ###############################
    if($ParArray["header"]["code"]=="1.1" || $ParArray["header"]["code"]=="8.6" || $ParArray["header"]["code"]=="11.1"){
        //$ParArray["DocumentTypeCode"] = "INVOICE";
        $myParoxosApiUrl = $myParoxosApiUrlBASE."/api/v2/invoices/json";
        
        //$myParoxosApiUrl = "https://einvoiceapiuat.InvPortal.gr/Invoice/json";
        //$myParoxosApiUrlBase = "https://einvoiceapiuat.InvPortal.gr/";
        //$myParoxosApiUrlInv = "Invoice/json";
    }
    
    
    
    
    
    if($ParArray["header"]["code"]=="11.4" || $ParArray["header"]["code"]=="5.1"){
        //$ParArray["DocumentTypeCode"] = "INVOICE";
        $myParoxosApiUrl = $myParoxosApiUrlBASE."/api/v2/delivery-notes/cancel";
        
        //$myParoxosApiUrl = "https://einvoiceapiuat.InvPortal.gr/Invoice/credit";
        //$myParoxosApiUrlBase = "https://einvoiceapiuat.InvPortal.gr/";
        //$myParoxosApiUrlInv = "Invoice/credit";
    }
    
    
    
    
    
    
    
    //*****ISSUER  ############################################################
    $ParArray["issuer"] = array();
    $ParArray["issuer"]["name"] = "ΠΕΛΑΤΗΣ";
    $ParArray["issuer"]["vat_number"] = $myParoxosCompanyAFM;
    $ParArray["issuer"]["tax_office"] = "NONE";
    $ParArray["issuer"]["branch"] = 0;
    $ParArray["issuer"]["activity"] = "NONE";
    $ParArray["issuer"]["address"] = array();
    $ParArray["issuer"]["country"] = "GR";
    //$ParArray["issuer"]["address"]["countryCode"] = "GR";
    //$ParArray["issuer"]["registeredName"] = "";
    
    //MINIMUM REQUIRED
    
    
    //$ParArray["issuer"]["TaxRepresentativeName"] = "";
    //$ParArray["issuer"]["TaxRepresentativeVat"] = $myParoxosCompanyAFM;
    //$ParArray["issuer"]["TaxRepresentativeCountryCode"] = "GR";
    //IAPR  REQ
    
    
    
    //$ParArray["issuer"]["brandName"] = "";
    
    //$ParArray["issuer"]["address"]["postal"] = "";
   // $ParArray["issuer"]["address"]["branchCode"] = "0";
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_NAME'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["name"] = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_VATNUMBER'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["vat_number"] = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_TAXOFFICE'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["tax_office"] = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_ACTIVITIES'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["activity"] = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_TAXOFFICE'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["tax_office"] = $row20[1];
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
        $ParArray["issuer"]["address"]["postal_code"]  = $row20[1];
    }
    $rs20->free();
    
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_BRANCH'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["branch"]  = intval($row20[1]);
    }
    $rs20->free();
    
    
     if($DebugONInvPortal=="1"){
     $currDttm = getCurrentMysqlDateTime();
     $JsonParDataTemp  = json_encode($ParArray["issuer"]);
     $DebugTxt = $conn->real_escape_string("Parastatiko InvPortal issuer: ".$JsonParDataTemp);
     $DebugTxt=  $conn->real_escape_string($DebugTxt);
     $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
     $conn->query($debugSql);
     }
    
    
    
    
    
    //*****counterpart-  ####################################################################
    $ParArray["counterpart"] = array();
    $ParArray["counterpart"]["name"] = "ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ";
    $ParArray["counterpart"]["vat_number"] = "000000000";
    $ParArray["counterpart"]["country"] = "GR";
    
    //MINIMUM
    
    //$noConnectionParArr["CustomerName"] = "ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ";
    
    
    if($ParArray["header"]["code"]=="1.1"){
        
        $ParArray["counterpart"]["tax_office"] = "";
        $ParArray["counterpart"]["activity"] =  "ΕΠΑΓΓΕΛΜΑ";
        $ParArray["counterpart"]["branch"] = 0;
        
        //$ParArray["counterpart"]["brandName"] = "";
        $ParArray["counterpart"]["address"] = array();
        $ParArray["counterpart"]["address"]["postal_code"] = "29100";
        $ParArray["counterpart"]["address"]["city"] = "";
        $ParArray["counterpart"]["address"]["street"] = "";
        $ParArray["counterpart"]["address"]["number"] = "";
        
        //$ParArray["counterpart"]["address"]["municipality"] = "ΖΑΚΥΝΘΟΣ";
       
        
        
       
        $ParArray["counterpart"]["emails"] = array();
        $ParArray["counterpart"]["emails"][0] = "info@droggitis.gr";
        
        $sql30 = "SELECT t2.id , t2.`name`, t2.afm, t2.doy, t2.profession, 'GREECE' , t2.countrycode, t2.area, t2.city, t2.address,t2.`addressnum`, t2.tk,t2.ypokat
              FROM parastatika t1 LEFT JOIN customers t2 ON t1.fk_customers=t2.id
              WHERE t1.id = $ParId";
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $ParArray["counterpart"]["name"]  = $row30[1];
            $ParArray["counterpart"]["vat_number"]  = $row30[2];
            $ParArray["counterpart"]["tax_office"]  = $row30[3];
            $ParArray["counterpart"]["activity"]  = $row30[4];
            $ParArray["counterpart"]["branch"]  = intval($row30[11]);
            $ParArray["counterpart"]["country"]  = $row30[6];
            $ParArray["counterpart"]["address"]["city"]  = $row30[7];
            $ParArray["counterpart"]["address"]["street"]  = $row30[8];
            $ParArray["counterpart"]["address"]["number"]  = $row30[9];
            $ParArray["counterpart"]["address"]["postal_code"]  = $row30[10];
        }
        $rs30->free();
        
        
        
        //*****Receipient********  -----------------------------------
        $ParArray["Recipient"] = array();
        $ParArray["Recipient"]["address"] = array();
        $ParArray["Recipient"]["address"]["city"] = $ParArray["counterpart"]["address"]["city"] ;
        $ParArray["Recipient"]["address"]["postal"] = $ParArray["counterpart"]["address"]["postal"] ;
        $ParArray["Recipient"]["address"]["country"] = "GR";
        //IAPR MIN
        
        
        //----------
        
        
    }//end if($ParArray["header"]["code"]=="1.1"){
    
    
    
     if($DebugONInvPortal=="1"){
     $currDttm = getCurrentMysqlDateTime();
     $JsonParDataTemp  = json_encode($ParArray["counterpart"]);
     $DebugTxt = $conn->real_escape_string("Parastatiko InvPortal  counterpart: ".$JsonParDataTemp);
     $DebugTxt=  $conn->real_escape_string($DebugTxt);
     $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
     $conn->query($debugSql);
     }
     
    
    
    
    
    
    
    
    
    
    
    //################################################################################################################################
    //###################################################  PARLINES  #################################################################
    //################################################################################################################################
    $ParArray["details"] = array();
    
    
    
    $lineNo = 1 ;
    //                 0           1                    2             3            4       5          6            7               8
    //                      9                        10              11                 12
    $sql40 = "SELECT t1.id, t1.itemname, t3.`name` AS mmName, t1.mydatammcat, t1.qty, t1.price,  t1.netval , t1.vatammount , t1.mydatavatcat,
                      t6.mydataXarakt, t1.mydataitemcat, t3.measurementUnitCodeEN , t1.vatval 
              FROM parlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id LEFT JOIN mm t3 ON t2.fk_mm=t3.id
                LEFT JOIN parastatika t4 ON t1.fk_parastatika=t4.id LEFT JOIN parseires t5 ON t4.fk_parseires=t5.id LEFT JOIN partypes t6 ON t5.fk_partypes=t6.id  
              WHERE t1.fk_parastatika= $ParId  ORDER BY t1.id";
    
    
    if($DebugONInvPortal=="1"){
        $DebugTxt = $conn->real_escape_string("PAROXOS InvPortal  sql40:  $sql40");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $rs40 = $conn->query($sql40);
    while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
        $ParLine = array();
        $ParLine["line_number"]  = intval($lineNo);
        $ParLine["code"]  = $row40[0];
        $ParLine["name"]  = $row40[1];
        $ParLine["quantity"]  = floatval($row40[4]);
        if($row40[4]!=0){
            $ParLine["price_per_unit"]  = $row40[6]/$row40[4];
        }else {   $ParLine["price_per_unit"]  = "0"; }
        $ParLine["net_value"]  = floatval($row40[6]);
        $ParLine["paid_amount"]  = floatval($row40[5]);
        
     
        
        $ParLine["unit"] = array();
        $ParLine["unit"]["code"] = $row40[3];
        //$ParLine["unit"]["code"] = $row40[3];
        
        
        $ParLine["tax"] = array();
        $ParLine["tax"]["code"] =  $row40[8];
        $ParLine["tax"]["value"]  = $row40[7];
        $ParLine["tax"]["rate"]  = $row40[12];
        
        
        
        if($ParArray["header"]["code"] !="8.6"){
            
   
            $ParLine["income"] = array();
            $ParLine["income"]["type"] = $row40[9];
            $ParLine["income"]["category"] = $row40[10];
            $ParLine["income"]["amount"] = $row40[6];
            
            $ParLine["rec_type"]= null;
        }
        
        
        
        
        //MINIMUM REQUIREMENTS
        
        
        if($ParArray["header"]["code"]=="8.6"){
            $ParLine["income"]["category"] = "category1_95";
            $ParLine["income"]["type"] = null;
        }
        
  
        if($isCurrParastNegativeValues=='1' && $ParArray["header"]["code"]=="8.6"){
            $ParLine["rec_type"]  = "7";  // Negative invoice detail line
            //$ParArray["header"]["is_cancel_order"] = true;
        }
        
       //**************
        /*
        $ParLine["measurementUnitCode"]  = $row40[3];
        $ParLine["InvoiceDetailTypeCode"]  = "0";   // ???????????????????????????? WHAT IS THIS ?????????????????????????????????
        $ParLine["TotalNetValueBeforeTotalDiscount"] = $row40[6];
        $ParLine["VatExemptionCategoryCode"] = 0;        //---------LATER
        $ParLine["descriptions"] = array();
        $ParLine["descriptions"][0]  = $row40[1];
        $ParLine["measurementUnit"]  = $row40[2];
        $ParLine["Quantity"]  = $row40[4];
        $ParLine["Total"]  = $row40[5];
        */
        
        
        if($ParLine["paid_amount"]!=0){
            array_push($ParArray["details"], $ParLine);
            $lineNo += 1;
        }

      
        
        
    }
    $rs40->free();
    
    
     if($DebugONInvPortal=="1"){
     $currDttm = getCurrentMysqlDateTime();
     $JsonParDataTemp  = json_encode($ParArray["details"]);
     $DebugTxt = $conn->real_escape_string("Parastatiko InvPortal details: ".$JsonParDataTemp);
     $DebugTxt=  $conn->real_escape_string($DebugTxt);
     $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
     $conn->query($debugSql);
     }
    
    
    //################################################################################################################################
    //###################################################  PARLINES  END  #################################################################
    //################################################################################################################################
    
    
    
    
     
     /*
    //################################## SUMMARIES ##################################################################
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
    
    */

    
    
    
    
     if($ParArray["header"]["code"] !="8.6"){
             
         
         /*
           //############################################ VAT - TAXES TOTALS ###################################################
            $ParArray["taxes_totals"] = array();
          
            $sql60 = "SELECT t1.vatval, SUM(t1.vatammount) AS vAmmount, SUM(netval) AS netAmmount, SUM(price) AS grossAmmount ,    t1.mydatavatcat
              FROM  parlines t1 LEFT JOIN vat t2 ON t1.fk_vat=t2.id
              WHERE t1.fk_parastatika= $ParId
              GROUP BY t1.vatval ,  t1.mydatavatcat";
            $rs60 = $conn->query($sql60);
            while ($row60 = $rs60->fetch_array(MYSQLI_NUM)) {
                $VatLine = array();
                $VatLine["tax_type"] = $row60[4];
                $VatLine["tax_category"] = $row60[4];
                $VatLine["underlying_value"] = $row60[2];
                $VatLine["tax_amount"] = $row60[1];
               
                array_push($ParArray["taxes_totals"], $VatLine);
            }
            $rs60->free();
            
            
             if($DebugONInvPortal=="1"){
             $currDttm = getCurrentMysqlDateTime();
             $JsonParDataTemp  = json_encode($ParArray["taxes_totals"]);
             $DebugTxt = $conn->real_escape_string("Parastatiko InvPortal vatAnalysis: ".$JsonParDataTemp);
             $DebugTxt=  $conn->real_escape_string($DebugTxt);
             $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
             $conn->query($debugSql);
             }
             */
             
             
             //*************************paymentDetails
             //###################################################################### PAYMENT METHODS  ##########################################################
             $ParArray["payment_methods"] = array();
             
             
             //                   0                 1                       2                                     3                  4
             //                    5                 6            7
             $sql70 = "SELECT t1.id, t2.id AS payMethonId, t2.`name` AS paymentMethodType,  t2.mydata AS paymentMethodTypeCode, t1.ammount ,
                t4.id AS pdevId, t4.tid AS pdevTID,  t1.tips
              FROM paymentlines t1 LEFT JOIN paytypes t2 ON t1.fk_paytypes=t2.id   LEFT JOIN payments t3 ON t1.fk_payments=t3.id
                LEFT JOIN posdevices t4 ON t2.fk_posdevices=t4.id
                LEFT JOIN posvendors t5 ON t4.fk_posvendors=t5.id
              WHERE t3.fk_parastatika= $ParId   ORDER BY t1.id ";
             
             
             $rs70 = $conn->query($sql70);
             while ($row70 = $rs70->fetch_array(MYSQLI_NUM)) {
                 $ParPaymentMethod = array();
                 $ParPaymentMethod["code"] = $row70[3];
                 $ParPaymentMethod["amount"] = $row70[4];
                 //$ParPaymentMethod["tip"] = $row70[7];
                 array_push($ParArray["payment_methods"], $ParPaymentMethod);
             }
             $rs70->free();
             
             
            
             
     
     }//end if not 8.6
    
    
    
    
    if($DebugONInvPortal=="1"){
        $JsonParData  = json_encode($ParArray);
        $DebugTxt = $conn->real_escape_string("Parastatiko InvPortal JsonParData: ".$JsonParData);
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    /*
    //No Connection Validation Signature
    $NoConnValSngSTRING = $noConnectionParArr["IssuerTin"]."-".$noConnectionParArr["Series"]."-".$noConnectionParArr["Number"] ;
    $NoConnValSngSTRING .="-".$noConnectionParArr["DateIssued"]."-".$noConnectionParArr["TotalAmount"]."-".$noConnectionParArr["InternalId"];
    $NoConnValSngSTRING .="-".$myParoxosApiKEY;
    //String is Already utf8
    //$NoConnValSngSHA1 = md5(serialize($NoConnValSngSTRING));
    $NoConnValSngHEX = sha1($NoConnValSngSTRING,false) ;
    $noConnectionParArr["Signature"]  = $NoConnValSngHEX;
    */
    
    
    /*
     $noConnQrCode =  $myParoxosApiUrlBASE."/TransmissionFailure?issuerTin=".$noConnectionParArr["IssuerTin"]."&customerTin={customerTin}&customerNa
     me={customerName}&invoiceType={invoiceType}&series={documentSeries}&number={documentNum
     ber}&dateIssued={dateIssued}&totalAmount={totalAmount}&totalNetAmount={totalNetAmount}&
     totalVatAmount={totalVatAmount}&internalId={internalId}&signature={validationSignature}";
     */
    
    /*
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
    */
    
    

    
    //$noConnQrCodeSafeMysql = $conn->real_escape_string($noConnQrCode);
    //$noConnQrCodeSafeURI = rawurlencode($noConnQrCodeSafeMysql);
    
    
    /*
    $noConnQrCodeSafeURIMysql = $conn->real_escape_string($noConnQrCodeSafeURI);
    
    $noConnSignatureSafeMysql = $conn->real_escape_string($noConnectionParArr["Signature"]);

    $sql80 = "UPDATE parastatika SET mydataqurl='$noConnQrCodeSafeURIMysql',signature='$noConnSignatureSafeMysql',mydataok='0',paroxosok='0'  WHERE id=$ParId ";
    $conn->query($sql80);
    */
    
    
    if($DebugONInvPortal=="1"){
        $DebugTxt = "PARASTATIKO ParArray: ".json_encode($ParArray);
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    
    $conn->close();
    
    $replyArr  = array();
    $replyArr = $ParArray;
    //$replyArr[1] = $myParoxosApiUrl;
    
    return $replyArr;
}








//FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFf
function paroxos_invportal_costructJSONdataForLostPendindDeltioParaggelias($inParArray, $inParNum=1, $DebugONInvPortal="1"){
    
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);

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
    
      
    
    
    //------- PARASTATIKO ARRAY CONSTRUCTION ----------------------------------------------------------------------------------------------
    $ParArray = array();
    $ParArray["issue_date"] = convertGreeklMysqlDateTimeToUTC($currDttm);
    $ParArray["self_pricing"] = false;
    
    $ParArray["header"] = array();
    $ParArray["header"]["code"] = "11.1";
    $ParArray["header"]["serial_number"] = "0";
    $ParArray["header"]["series"] = array();
    $ParArray["header"]["series"]["code"] = "RECOVERY";
    $ParArray["header"]["serial_number"] = $inParNum;
    $ParArray["header"]["special_invoice_category"]  = "12";
    $ParArray["comments"]=  "ΕΙΠΕΙΓΟΥΣΑ ΕΚΔΟΣΗ ΤΕΛΙΚΗΣ ΑΠΟΔΕΙΞΗΣ ΕΚΚΡΕΜΩΝ ΔΕΛΤΙΩΝ ΠΑΡΑΓΓΕΛΙΑΣ ΒΑΣΕΙ ΣΤΟΙΧΕΙΩΝ ΠΑΡΟΧΟΥ ΛΟΓΩ ΑΠΩΛΕΙΑΣ ΔΕΔΟΜΕΝΩΝ";
    $ParArray["header"]["table_name"] =  $ParArray["table"];
    
   
    $ParArray["currency"] = array();
    $ParArray["currency"]["code"] = "EUR";
  
    $ParArray["correlated"] = array();  //Correlated Invoices - AADE field  array[integer <int64>] or null
    $ParArray["relativeDocuments"] = array();
    $isCurrParastNegativeValues = "0";
    
       
    $inParArrInvoices = array();
    $inParArrInvoices = $inParArray["invoices"];
    
    
    $inParArrInvoicesSize = sizeof($inParArrInvoices);
    for ($i=0; $i< $inParArrInvoicesSize; $i++){
        $currColeratedMark = $inParArrInvoices[$i]["mark"];
        array_push($ParArray["correlated"], $currColeratedMark);
        array_push($ParArray["relativeDocuments"], $currColeratedMark);
    }
    
    
    
    
    //*****ISSUER  ############################################################
    $ParArray["issuer"] = array();
    $ParArray["issuer"]["name"] = "ΠΕΛΑΤΗΣ";
    $ParArray["issuer"]["vat_number"] = $myParoxosCompanyAFM;
    $ParArray["issuer"]["tax_office"] = "NONE";
    $ParArray["issuer"]["branch"] = 0;
    $ParArray["issuer"]["activity"] = "NONE";
    $ParArray["issuer"]["address"] = array();
    $ParArray["issuer"]["country"] = "GR";
  
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_NAME'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["name"] = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_VATNUMBER'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["vat_number"] = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_TAXOFFICE'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["tax_office"] = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_ACTIVITIES'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["activity"] = $row20[1];
    }
    $rs20->free();
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_TAXOFFICE'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["tax_office"] = $row20[1];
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
        $ParArray["issuer"]["address"]["postal_code"]  = $row20[1];
    }
    $rs20->free();
    
    
    $sql20 = "SELECT id,value FROM generalparams WHERE `param`='ISR_BRANCH'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $ParArray["issuer"]["branch"]  = intval($row20[1]);
    }
    $rs20->free();
    
   
    
    //*****counterpart-  ####################################################################
    $ParArray["counterpart"] = array();
    $ParArray["counterpart"]["name"] = "ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ";
    $ParArray["counterpart"]["vat_number"] = "000000000";
    $ParArray["counterpart"]["country"] = "GR";
    
    //MINIMUM
    
    $noConnectionParArr["CustomerName"] = "ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ";
    
    
    if($ParArray["header"]["code"]=="1.1"){
        
        $ParArray["counterpart"]["tax_office"] = "";
        $ParArray["counterpart"]["activity"] =  "ΕΠΑΓΓΕΛΜΑ";
        $ParArray["counterpart"]["branch"] = 0;
        $ParArray["counterpart"]["address"] = array();
        $ParArray["counterpart"]["address"]["postal_code"] = "29100";
        $ParArray["counterpart"]["address"]["city"] = "";
        $ParArray["counterpart"]["address"]["street"] = "";
        $ParArray["counterpart"]["address"]["number"] = "";
        
        
        $sendParastMail = "none@none.gr";
        $sql20 = "SELECT id,value FROM generalparams WHERE `param`='DATA_GMAIL'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $sendParastMail = $row20[1];
        }
        $rs20->free();
        
        
        $ParArray["counterpart"]["emails"] = array();
        $ParArray["counterpart"]["emails"][0] = $sendParastMail;
        
        $sql30 = "SELECT t2.id , t2.`name`, t2.afm, t2.doy, t2.profession, 'GREECE' , t2.countrycode, t2.area, t2.city, t2.address,t2.`addressnum`, t2.tk,t2.ypokat
              FROM customers t2    WHERE t2.id = 1";

        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $ParArray["counterpart"]["name"]  = $row30[1];
            $ParArray["counterpart"]["vat_number"]  = $row30[2];
            $ParArray["counterpart"]["tax_office"]  = $row30[3];
            $ParArray["counterpart"]["activity"]  = $row30[4];
            $ParArray["counterpart"]["branch"]  = intval($row30[11]);
            $ParArray["counterpart"]["country"]  = $row30[6];
            $ParArray["counterpart"]["address"]["city"]  = $row30[7];
            $ParArray["counterpart"]["address"]["street"]  = $row30[8];
            $ParArray["counterpart"]["address"]["number"]  = $row30[9];
            $ParArray["counterpart"]["address"]["postal_code"]  = $row30[10];
        }
        $rs30->free();
        

        //*****Receipient********  -----------------------------------
        $ParArray["Recipient"] = array();
        $ParArray["Recipient"]["address"] = array();
        $ParArray["Recipient"]["address"]["city"] = $ParArray["counterpart"]["address"]["city"] ;
        $ParArray["Recipient"]["address"]["postal"] = $ParArray["counterpart"]["address"]["postal"] ;
        $ParArray["Recipient"]["address"]["country"] = "GR";
        //IAPR MIN
        
        
        //----------
        
        
    }//end if($ParArray["header"]["code"]=="1.1"){
    
    
    
    
        
    
    
    
    //################################################################################################################################
    //###################################################  PARLINES  #################################################################
    //################################################################################################################################
    $ParArray["details"] = array();
    $lineNo = 1 ;
    
    for ($i=0; $i< $inParArrInvoicesSize; $i++){
        $CurrPararstArr = $inParArrInvoices[$i]["invoices"];
        $CurrPararstArrSize = sizeof($CurrPararstArr);
        for ($p=0; $p< $CurrPararstArrSize; $p++){
            $currParLinesArr = array();
            $currParLinesArr = $CurrPararstArr[$p]["items"];
            
            $currParLinesArrSize = sizeof($currParLinesArr);
            for ($ln=0; $ln< $currParLinesArrSize; $ln++){
                //*********************
                
                $ParLine = array();
                $ParLine["line_number"]  = intval($lineNo);
                //$ParLine["code"]  = "0"
                $ParLine["name"]  = $currParLinesArr[$ln]["name"];
                $currQty = floatval($currParLinesArr[$ln]["quantity"]);
                $CurrTotal = floatval($currParLinesArr[$ln]["value"]);
                $currNetVal = round(($CurrTotal/1.24),2); 
                $ParLine["net_value"]  = $currNetVal;
                $ParLine["quantity"]  = $currQty;
                $ParLine["paid_amount"]  = $CurrTotal;
                
                if($currQty!=0){
                    $ParLine["price_per_unit"]  = $currNetVal/$currQty;
                }else {   $ParLine["price_per_unit"]  = "0"; }
                                
                $ParLine["unit"] = array();
                $ParLine["unit"]["code"] = "1";
                
                
                $sql300 = "SELECT t1.id, t2.id AS vatId, t2.val AS vatVal, t2.mydatavat AS MyDataVatCat,  
                            FROM itemprices t1 LEFT JOIN vat t2 ON t1.fk_vat=t2.id 
                           WHERE t2.isactive=1 ORDER BY t2.val DESC LIMIT 1";
                $rs300 = $conn->query($sql300);
                while ($row300 = $rs300->fetch_array(MYSQLI_NUM)) {
                    $ParLine["tax"] = array();
                    $ParLine["tax"]["code"] =  $row300[3];
                    $ParLine["tax"]["value"]  = $CurrTotal  - round(($CurrTotal/1.24),2); 
                    $ParLine["tax"]["rate"]  = $row300[2];
                }
                $rs300->free();
                
                
                $ParLine["income"] = array();
                $ParLine["income"]["type"] = "E3_561_001";
                $ParLine["income"]["category"] = "category1_1";
                $ParLine["income"]["amount"] = $currNetVal;
                
                $ParLine["rec_type"]= null;
                
                if($ParLine["paid_amount"]!=0){
                    array_push($ParArray["details"], $ParLine);
                    $lineNo += 1;
                }
                //********************
                
                
            }//end for ln
            
       
        }//end for p
        
        
        //*********************************
        
        
    }//end for i
    
    
    
    
    //################################################################################################################################
    //###################################################  PARLINES  END  #################################################################
    //################################################################################################################################
    
    $ParArray["payment_methods"] = array();
    
    $ParPaymentMethod = array();
    $ParPaymentMethod["code"] = "3";
    $ParPaymentMethod["amount"] = $CurrTotal;
    array_push($ParArray["payment_methods"], $ParPaymentMethod);
    
    
    
    $conn->close();
    
    $replyArr  = array();
    $replyArr = $ParArray;
    
    return $replyArr;
}












//FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFf
function paroxos_invPortal_getLoginData($DebugONInvPortal="1"){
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
    
    
    if($DebugONInvPortal=="1"){
       // $conn->query("DELETE FROM temp;");
        $DebugTxt = "########## PAROXOS INVOICEPORTAL  GO!!!!  ############################";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }

    
    
    //$tokenurl = "https://einvoiceapiuat.InvPortal.gr/Authentication/login";
    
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
    
    if($DebugONInvPortal=="1"){
        $DebugTxt = "sql110: $sql110";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $rs110 = $conn->query($sql110);
    while ($row110 = $rs110->fetch_array(MYSQLI_NUM)) {
        $myParoxosBaseApiUrl =  $row110[1];
        $myParoxosApiKEY = $row110[2];
        $myParoxosToken  = $row110[3];
        $myParoxosRefreshToken  = $row110[4];
        
    }
    $rs110->free();
    
    
    
    $logindata["vat"] = $myParoxosCompanyAFM;
    $logindata["key"] = $myParoxosApiKEY;
    
    $replyArr["url"] = $myParoxosBaseApiUrl;
    $replyArr["logindata"] = $logindata;
    $replyArr["parid"] = $PAROXOSID;
    $replyArr["token"] = $myParoxosToken;
    $replyArr["refreshtoken"] = $myParoxosRefreshToken;
    
    
    
    if($DebugONInvPortal=="1"){
        $DebugTxt = "replyArr: ".json_encode($replyArr);
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    $conn->close();
    
    
    return $replyArr;
    
}

















//FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFf
function paroxos_invpoprtal_TakeCareOfResponce($inResponceStatusCode, $inResponce, $ParastId , $DebugONInvPortal="1"){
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
    if($ParastId>0 && $inResponceStatusCode=="200"){
        $currMARK = $conn->real_escape_string($responseArr["mark"]);
        $currURL = $conn->real_escape_string($responseArr["url"]);
        $currUID = $conn->real_escape_string($responseArr["uid"]);
        $currAuthenticationCode = $conn->real_escape_string($responseArr["authentication_code"]);
        $currSignature = $conn->real_escape_string($responseArr["authentication_code"]);
        $currProviderQRCode = $conn->real_escape_string($responseArr["qr"]);
        
        
        $currParastConnError = "0";
        $currTrFailure = $conn->real_escape_string($responseArr["transmission_failure"]);
        if($currTrFailure=="2"){
            $currParastConnError = "2";
            $currMARK = "0";
            $currAuthenticationCode="";
            
        }
        
        $currRemainingInv = $conn->real_escape_string($responseArr["remaining_invoices"]);
        $currTotalInv = $conn->real_escape_string($responseArr["total_invoices"]);
       // $currQRCode = $conn->real_escape_string($responseArr["qr"]);
        //$currAADEgr = $conn->real_escape_string($responseArr["aade_qr"]);
        
        /*
        $currSignature = $conn->real_escape_string($responseArr["signature"]);
        $currIntegritySignature = $conn->real_escape_string($responseArr["integritySignature"]);
        $currTimeStampISO = $conn->real_escape_string($responseArr["dateIssued"]);
        */
        
        if($currTrFailure=="2"){
            // par_connerror
        }
        
        
        $currParoxosRemarks = "signature: ".$currSignature."  mark:".$currMARK."  authenticationCode:".$currAuthenticationCode;
        
        $sql00 = "UPDATE parastatika SET paroxosok='1',mydatamark='$currMARK',mydatauid='$currUID',mydataqurl='$currURL',paroxosremarks='$currParoxosRemarks',
                signature='$currSignature', par_connerror='$currParastConnError',authcodemydata='$currAuthenticationCode'  WHERE id=$ParastId";
        
        
        
        if($DebugONInvPortal=="1"){
            $DebugTxt = $conn->real_escape_string("PAROXOS InvPortal  sql00:  $sql00");
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
        $conn->query($sql00);
    }//END 201
    
    
    
    
    
    
    
    //Bad Request*************************************************************************************************************************
    if($ParastId>0 && $inResponceStatusCode!="200"){
        
        
        $responseArr = array();
        $responseArr = json_decode($inResponce,true);
       
        //$inResponceStatusCode= $conn->real_escape_string($inResponceStatusCode);
        
        $myRemark = "UNKNOWN ERROR!";
        $myConnError = "2";
        $currMessage = $conn->real_escape_string($responseArr["message"]);
        
              
        $inResponceStr= $conn->real_escape_string($inResponce);
        $sql100 = "INSERT INTO parasterrors (fk_parastatika, errorcode, dttm, errordetails,remarks ) VALUES ('$ParastId','$inResponceStatusCode','$currDttm','$inResponceStr','$myRemark')";
       
        $conn->query($sql100);
        
        
        
        $sql120 = "UPDATE parastatika SET paroxosok='0', par_connerror='$myConnError',signature='$currMessage'  WHERE id=$ParastId";
        $conn->query($sql120);
        
        if($DebugONInvPortal=="1"){
            $DebugTxt = $conn->real_escape_string("PAROXOS InvPortal  sql120:  $sql120");
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
        
        
        
        
    }//END Error Status Code
    
    
    
    
    $conn->close();
    
    return $currSignature;
}





















//FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFf
function paroxos_invpoprtal_TakeCareOfResponceNoConnectERROR($ParastId, $ex01, $responseBODYDebug, $tokenurl, $DebugONInvPortal="1"){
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
    
    
    if($DebugONInvPortal=="1"){
        $DebugTxt = $conn->real_escape_string("PAROXOS InvPortal  Guzzle ReplyError:  $ex01");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        $DebugTxt = $conn->real_escape_string("PAROXOS InvPortal  Guzzle ReplyError BODY:  $responseBODYDebug");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    $conn->close();
    
}




























function httpsReq_SendParastatiko_Guzzle($InInitParams, $inParId){
    
    $DebugONInvPortal="1";
    
    //LogDebugDataInTempTable("httpsReq_SendParastatiko  GO ..... $inParId ................");
    
    
    
    $Parastatiko = array();
    $Parastatiko = paroxos_invportal_costructJSONdata($inParId,"0");
    
    $myParoxosBaseUrl = $InInitParams["url"];
    $myParoxosApiUrl = "https://".$myParoxosBaseUrl."/api/v2/invoices/json";
    //LogDebugDataInTempTable("httpsReq_SendParastatiko  myParoxosApiUrl: $myParoxosApiUrl");
    
    
    $JsonParData  = json_encode($Parastatiko);
    
    //$myParoxosToken =  $InInitParams["token"];
    $myParoxosKEY =  $InInitParams["logindata"]["key"];
    // $myParoxosKEYBearer = "Bearer {".$myParoxosKEY."}";
    $myParoxosKEYBearer = "Bearer ".$myParoxosKEY;
    
    
    
    
    if($DebugONInvPortal=="1"){
        //LogDebugDataInTempTable("PAROXOS-InvPortal-PHP  myParoxosKEYBearer:____".$myParoxosKEYBearer."_____");
        LogDebugDataInTempTable("PAROXOS-InvPortal-PHP  JsonParData: $JsonParData ");
    }
    
    
    /*
    https://dev.invoiceportal.gr
    /api/v2/invoices/json
    */
    
    $client = new \GuzzleHttp\Client();
    
           
    $ResponceStatusCode = "NONE";
    
    $myParoxosSignatute = "NONE";
    
    
    try{
        $raw_response = $client->request ('POST', $myParoxosApiUrl, [
            'headers' => [
                'Authorization' => $myParoxosKEYBearer,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                
            ],
            'body' => $JsonParData,
            'http_errors' => false,
        ]);
        
       

        
        
        $ResponceStatusCode = $raw_response->getStatusCode();
        $response = $raw_response->getBody()->getContents();
        
        if($DebugONInvPortal=="1"){
            //LogDebugDataInTempTable("PAROXOS-InvPortal-PHP  ResponceStatusCode: $ResponceStatusCode ");
            LogDebugDataInTempTable("PAROXOS-InvPortal-PHP  response: $response ");
        }
        
       $myParoxosSignatute = paroxos_invpoprtal_TakeCareOfResponce($ResponceStatusCode,$response,$inParId, "0");
        
    }catch (Exception $ex01){
        //No Internet Or InvPortal Connection Scenario
        //LogDebugDataInTempTable("PAROXOS-InvPortal-PHP  Connection ERROR  ");
       //  paroxos_invpoprtal_TakeCareOfResponceNoConnectERROR($inParId,$ex01,"Seems No Connection",  "1");
    }
    
    
    ////LogDebugDataInTempTable("httpsReq_SendParastatiko  END  signature: $myParoxosSignatute");
    return $myParoxosSignatute;
    
}












function httpsReq_EmergencySendClosureOfPendingParastatika_Guzzle($Parastatiko){
    
    $DebugONInvPortal="1";
    
    //LogDebugDataInTempTable("httpsReq_EmergencySendClosureOfPendingParastatika_Guzzle  GO ................");
   
    $myParoxosApiUrl = "https://dev.invoiceportal.gr/api/v2/invoices/json";
    $JsonParData  = json_encode($Parastatiko);
    
    
    $myParoxosKEY = "NONE";
    $myParoxosKEYBearer = "NONE";
    $sql100 = "SELECT id,parkey  FROM paroxoi WHERE id=4";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $myParoxosKEY = $row100[1];
        $myParoxosKEYBearer = "Bearer ".$myParoxosKEY;
    }
    $rs100->free();
    
    
    
    if($DebugONInvPortal=="1"){
        //LogDebugDataInTempTable("PAROXOS-InvPortal-PHP  myParoxosKEYBearer:____".$myParoxosKEYBearer."_____");
        //LogDebugDataInTempTable("PAROXOS-InvPortal-PHP  JsonParData: $JsonParData ");
    }
    
    
   
    
    $client = new \GuzzleHttp\Client();
    
    $ResponceStatusCode = "NONE";
    $myParoxosSignatute = "NONE";
    
    
    try{
        $raw_response = $client->request ('POST', $myParoxosApiUrl, [
            'headers' => [
                'Authorization' => $myParoxosKEYBearer,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                
            ],
            'body' => $JsonParData,
            'http_errors' => false,
        ]);
        
        
        
        
        
        $ResponceStatusCode = $raw_response->getStatusCode();
        $response = $raw_response->getBody()->getContents();
        
        if($DebugONInvPortal=="1"){
            //LogDebugDataInTempTable("PAROXOS-InvPortal-PHP  ResponceStatusCode: $ResponceStatusCode ");
            //LogDebugDataInTempTable("PAROXOS-InvPortal-PHP  response: $response ");
        }
        
       // $myParoxosSignatute = paroxos_invpoprtal_TakeCareOfResponce($ResponceStatusCode,$response,$inParId, "1");
        
    }catch (Exception $ex01){
        //No Internet Or InvPortal Connection Scenario
        //LogDebugDataInTempTable("PAROXOS-InvPortal-PHP  Connection ERROR  ");
        //  paroxos_invpoprtal_TakeCareOfResponceNoConnectERROR($inParId,$ex01,"Seems No Connection",  "1");
    }
    
    
    ////LogDebugDataInTempTable("httpsReq_EmergencySendClosureOfPendingParastatika_Guzzle  END  signature: $myParoxosSignatute");
    return $myParoxosSignatute;
    
}










//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX
//XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX



function checkIfParastatikoHasPendingEftPosTransactions($inParId){
    //LogDebugDataInTempTable("PAROXOS BUSINESSCLOUD checkIfParastatikoHasPendingEftPosTransactions  GO! .... $inParId  .................");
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
    
    //LogDebugDataInTempTable("PAROXOS BUSINESSCLOUD checkIfParastatikoHasPendingEftPosTransactions  return:  $PosTransactionsExist ");
    
    return $PosTransactionsExist;
    
}












function paroxos_invpoprtal_processPendingEftPosTransactions($inParId,  $DebugONInvPortal="1"){
    //LogDebugDataInTempTable("PAROXOS BUSINESSCLOUD paroxos_BUSINESSCLOUD_processPendingEftPosTransactions  GO! ... $inParId  ..................");
    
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
    
    
    //                  0          1                  2             3                  4                   5
    $sql10 = "SELECT t1.id, t1.ammount, t5.id AS posDevId , t4.iseteroxr , t6.id AS vendorId , t6.id AS posVendorId
            FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id LEFT JOIN parastatika t3 ON t2.fk_parastatika=t3.id
            LEFT JOIN paytypes t4 ON t1.fk_paytypes=t4.id LEFT JOIN posdevices t5 ON t4.fk_posdevices=t5.id
            LEFT JOIN posvendors t6 ON t5.fk_posvendors=t6.id
            WHERE t3.id='$inParId' AND t4.id>1 AND t5.id>1 AND t6.id>1";
    
    
    
    if($DebugONInvPortal=="1"){
        $DebugTxt = $conn->real_escape_string("sql10:  $sql10");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {        
        array_push($EftPosTransactionsArr, $row10);
    }
    $rs10->free();
    $conn->close();
    
    
    $EftPosTransactionsArrSize = sizeof($EftPosTransactionsArr);
    for ($i=0; $i< $EftPosTransactionsArrSize; $i++){
        
        
        $currPosDevId = $EftPosTransactionsArr[$i][2];
        $curVendorId = $EftPosTransactionsArr[$i][4];
        $currPaymentLineId = $EftPosTransactionsArr[$i][0];
        $curPosVendorId = $EftPosTransactionsArr[$i][5];
        
 
        if($curVendorId!="1"){
            $GetKeyCommand="php eftpos_CloudPosDriver.php  CREATEPAYMENTREQUESTS  $currPosDevId  $currPaymentLineId   > /dev/null &";
            exec($GetKeyCommand);
            sleep(1);
        }
        
        
        
    }
    
    
    
}









function paroxos_invportal_RandomCheckPendinPosPaymentStatus($DebugONInvPortal="1"){
    //LogDebugDataInTempTable("PAROXOS BUSINESSCLOUD paroxos_BUSINESSCLOUD_processPendingEftPosTransactions  GO! ... $inParId  ..................");  
    $GetKeyCommand="php eftpos_CloudPosDriver.php  RANDOMCHECKPAYMENTSTATUS 0  0   > /dev/null &";
    exec($GetKeyCommand);
    sleep(1);
    
}



















function httpsReq_GetPendinDeltiaParaggelias_Guzzle($inTblId, $inDebug="1"){
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $replyID = "NONE";
    ////LogDebugDataInTempTable("httpsReq_RegisterNewCompanyToCloudPosDriver  GO ..................");
    
    
    if($inDebug=="1"){
        $DebugTxt = $conn->real_escape_string("httpsReq_GetPendinDeltiaParaggelias_Guzzle  GO ..................");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    $requestArr = array();
    //$requestArr["provider_data"] = array();
    //$requestArr["pos_options"]  = array();
    //$requestArr["customer"]  = array();
    
    
    
    $myCloudPosKEYBearer = "NONE";
   
    $sql100 = "SELECT id,  IF(testmode=0, par_key, test_parkey) AS myKey,
                token, refreshtoken, tokenlimitdttm   FROM paroxoi WHERE id=4";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $CurrISRkey = $row100[1];
        $myCloudPosKEYBearer = "Bearer ".$CurrISRkey;
    }
    $rs100->free();
    
    
    $CurrParoxosAFM = "1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_VATNUMBER'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $CurrParoxosAFM = $row100[1];     }
    $rs100->free();
    $requestArr["issuer"]  = $CurrParoxosAFM;
    
    
    
    $myParoxosCompanyBranch = "0";
    $sql105 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_BRANCH'";
    $rs105 = $conn->query($sql105);
    while ($row105 = $rs105->fetch_array(MYSQLI_NUM)) {
        $myParoxosCompanyBranch = $row105[1];
    }
    $rs105->free();
    
    $CurrTableName="NONE";
    if($inTblId!="0"){
        $sql110 = "SELECT id,`name` FROM `tables` WHERE id=$inTblId";
        $rs110 = $conn->query($sql110);
        while ($row110 = $rs110->fetch_array(MYSQLI_NUM)) {
            $CurrTableName = $row110[1];
        }
        $rs110->free();
    }
    
    

    
    $requestArr["vat_number"] = $CurrParoxosAFM; 
    $requestArr["branch"] = $myParoxosCompanyBranch; 
    
    if($CurrTableName!="NONE"){
        $requestArr["table"] = $CurrTableName; 
    }
    
    
   
    
        
    $JsonRequesData = json_encode($requestArr);
    
    
    
    
    
    
    
    if($inDebug=="1"){
        
        $DebugTxt = $conn->real_escape_string("httpsReq_GetPendinDeltiaParaggelias_Guzzle myCloudPosKEYBearer: $myCloudPosKEYBearer");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
        $DebugTxt = $conn->real_escape_string("httpsReq_GetPendinDeltiaParaggelias_Guzzle JsonRequesData: $JsonRequesData");
        $DebugTxt = "httpsReq_GetPendinDeltiaParaggelias_Guzzle JsonRequesData: $JsonRequesData";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    
    
    $myCloudPosUrl = "https://dev.invoiceportal.gr/api/v2/order-notes/pending";
    
    $client = new \GuzzleHttp\Client();
    
    
    $ResponceStatusCode = "NONE";
    $replySignature = "NONE";
    $replyData="NONE";
    $responseDataArr = array();
    $responseDataArrSize = 0;
    
    try{
        $raw_response = $client->request ('GET', $myCloudPosUrl, [
            'headers' => [
                'Authorization' => $myCloudPosKEYBearer,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                
            ],
            'body' => $JsonRequesData,
            'http_errors' => false,
        ]);
        
        $ResponceStatusCode = $raw_response->getStatusCode();
        $response = $raw_response->getBody()->getContents();
        $responseArr = array();
        $responseArr = json_decode($response,true);

        $responseDataArr = $responseArr["data"];
        $responseDataArrSize = sizeof($responseDataArr);
        
        
        
        if($inDebug=="1"){
            $DebugTxt = $conn->real_escape_string("GetPayed  ResponceStatusCode:$ResponceStatusCode  responseDataArrSize:$responseDataArrSize response: $response   ");
            $DebugTxt=  $conn->real_escape_string($DebugTxt);
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
            
        }
        
        //$replySignature = $conn->real_escape_string($responseArr["signature"]);
        //$replyData = $conn->real_escape_string($responseArr["data"]);
      
        
        
    }catch (Exception $ex01){
        //No Internet Or InvPortal Connection Scenario
        // //LogDebugDataInTempTable("PAROXOS-InvPortal-PHP  Connection ERROR  ");
        //  paroxos_invpoprtal_TakeCareOfResponceNoConnectERROR($inParId,$ex01,"Seems No Connection",  "1");
        $DebugTxt = $conn->real_escape_string("PAROXOS-InvPortal-PHP  Connection ERROR  ");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
    }
    
    
    
    if($responseDataArrSize>0){

       // $sql200 = "INSERT INTO `temp` (data) VALUES ($replyData)";
       // $conn->query($sql200);
       
        $currDttm = getCurrentMysqlDateTime();
        $replyData= json_encode($responseDataArr);
        $paramTxt = "PAROXOS_PENDIG_DELTIA";
        
        $stmt = $conn->prepare("INSERT INTO `jsonvault` (`param`,`data`,`dttm`) VALUES (?,?,NOW());");
        $stmt->bind_param("ss", $paramTxt, $replyData);
        
        
        //$stmt->bind_param("ss", $paramTxt ,  $replyData); // "s" = string; use "b" if truly binary
       // $stmt->send_long_data(2, $replyData); // good practice for long blobs
        
        
        

        
             
        //$stmt = $conn->prepare("INSERT INTO `jsonvault` (`param`,`dttm`,`data`) VALUES (:prm,:dttm,:jsondata);");
        //$stmt->bindParam(':prm', "PAROXOS_PENDIG_DELTIA");
        //$stmt->bindParam(':dttm', $currDttm);
        //$stmt->send_long_data(':jsondata', $replyData); // good practice for long blobs
        
        
        //$stmt = $conn->prepare("INSERT INTO `jsonvault` (`param`,`dttm`,`data`) VALUES (?,?,?);");
        
        
        //$stmt->bind_param(1, "PAROXOS_PENDIG_DELTIA");
        //$stmt->bind_param(2, $currDttm);
        
        
        
       // $stmt->bind_param("ssb","PAROXOS_PENDIG_DELTIA" ,$currDttm,  $NullReplyData); // "s" = string; use "b" if truly binary
        //$stmt->bind_param("s", $replyData); // "s" = string; use "b" if truly binary
        //$stmt->send_long_data(3, $replyData); // good practice for long blobs
        
        $stmt->execute();
        $stmt->close();
        
        /*
        $DebugTxt = $conn->real_escape_string("PAROXOS-InvPortal-PHP  sql200:  $sql200   ");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        
        $conn->query($sql200);
        */
        //$sql200 = "UPDATE posvendors SET remarks='$replyLink' WHERE id=$inPaymentLineId";
        //$conn->query($sql200);
    }
    
    
    
    
    
    $conn->close();
    
    
    
    return $replySignature;
    
}



















function httpsReq_IssuePendinDeltiaParaggelias_Guzzle($inDebug="1"){
    
    //function paroxos_invportal_costructJSONdataForLostPendindDeltioParaggelias($inParArray, $inParNum=1, $DebugONInvPortal="1"){
    
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $replyID = "NONE";
   
    
    if($inDebug=="1"){
        $DebugTxt = $conn->real_escape_string("httpsReq_IssuePendinDeltiaParaggelias_Guzzle  GO ..................");
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $pendingDeltiaArr = array();
    $pendingDeltiaJSON = "";
    $sql10 = "SELECT id,data FROM jsonvault WHERE `param`='PAROXOS_PENDIG_DELTIA' ORDER BY id DESC LIMIT 1";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $pendingDeltiaJSON = $row10[1];
        $pendingDeltiaArr = json_decode($pendingDeltiaJSON);
    }
    $rs10->free();
    
    
    $currParNum = 1;
    $pendingDeltiaArrSize = sizeof($pendingDeltiaArr);
    for ($i=0; $i< $pendingDeltiaArrSize; $i++){
        $CurrDeltio = array();
        $CurrDeltio = $pendingDeltiaArr[$i];
        $CurrParoxosFormatedParArr = array();
        $CurrParoxosFormatedParArr = paroxos_invportal_costructJSONdataForLostPendindDeltioParaggelias($CurrDeltio, $currParNum, "1");
        $currParNum+=1;
        $CurrTryTxt = httpsReq_EmergencySendClosureOfPendingParastatika_Guzzle($CurrParoxosFormatedParArr);
        sleep(2);
    }
    
    
    
    
    
    
    $conn->close();
    
    
    
    return "OK";
    
}








//################################################################################################################################
//################################################################################################################################
//################################################################################################################################
//################################################################################################################################
//          MAIN
//################################################################################################################################
//################################################################################################################################
//################################################################################################################################






if($param=="INVOICE" &&  $ok==1){
    ////LogDebugDataInTempTable("Paroxos InvPortal   INVOICE id: $id ............");
    //DELETEAllInfoFromTempTable();
    
    $InvPortalLoginData = array();
    $InvPortalLoginData = paroxos_invPortal_getLoginData($DebugONInvPortal);
    
    
    $ISPsingature = "NONE";
    $EftPosStuffToDo = 0;
    $ISPsingature = httpsReq_SendParastatiko_Guzzle($InvPortalLoginData, $id , $DebugONInvPortal);
    
    
        
    $EftPosStuffToDo = checkIfParastatikoHasPendingEftPosTransactions($id);
    
    //DELETEAllInfoFromTempTable();
    //LogDebugDataInTempTable("Paroxos InvPortal   Signature >>> $ISPsingature    EftPosStuffToDo:$EftPosStuffToDo");
    
    
    if($EftPosStuffToDo==1){
        paroxos_invpoprtal_processPendingEftPosTransactions($id,$DebugONInvPortal);
    }
    
    paroxos_invportal_RandomCheckPendinPosPaymentStatus();
 
}









if($param=="GETPENDINGDELTIAPAR" &&  $ok==1){
    //$InvPortalLoginData = array();
    //$InvPortalLoginData = paroxos_invPortal_getLoginData($DebugONInvPortal);
    
    $ISPreply = httpsReq_GetPendinDeltiaParaggelias_Guzzle($id, $DebugONInvPortal);
    //sleep(10);
    
}







if($param=="ISSUEPENDINGDELTIAPAR" &&  $ok==1){
    $ISPreply = httpsReq_IssuePendinDeltiaParaggelias_Guzzle($DebugONInvPortal);
    //sleep(10);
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
