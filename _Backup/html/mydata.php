<?php

session_start();
header('Content-Type: application/json');


$ok=0;
$CrossDomainData=0;
$lifetime=18000;




$currentusrid = '1';
$currCustomerId = '1';

$LogSrv_Host = "0.0.0.0";
$LogSrv_Prt ="514";

setcookie(session_name(),session_id(),time()+$lifetime);
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
    $currCustomerId = $_SESSION['cust_id'];
    $ok=1;
    $LogSrv_Host = $_SESSION['LogSrvHost'];
    $LogSrv_Prt = $_SESSION['LogSrvPort'];
}


require ("RSfunctions.php");
require_once 'HTTP/Request2.php';



$DebugSqlON ="0";





$param = "NONE";
$inRawData="";
$inParamsArr = array();
$resultArr =  array();



$parId = "NONE";


$mypost = file_get_contents('php://input');
$MyJData = json_decode(stripslashes($mypost));
$inDataArrSize = sizeof($MyJData);


if( isset($_POST["param"]) ) {
    $param = $_POST['param'];
    $inParamsArr = $_POST['jDataArr'];
    if($param!='' && $param!="NONE" && sizeof($inParamsArr)>0){
        $ok=1;
    }
}else{
    //Direct php command
    $parId = "-1";
    try {
        $parId = $argv[1];
    } catch (Exception $e) {
        //DO NOTHING
    }
    
    
    if($parId!='' && $parId!="NONE" && $parId>0){
        $inParId = $parId;
        $inPArastIdaArr = array("0",$inParId);
        //$inParamsArr = array("-1",$inPArastIdaArr,"1");
        $inParamsArr = array();
        $inParamsArr[0] = "0";
        $inParamsArr[1] = $inPArastIdaArr;
        $inParamsArr[2] = "1";
        $param = "180_10";
        $ok=1;
    }
  
}//end else



    
    if (!is_ajax()) {
        //$ok=0;
        $CrossDomainData=1;
        //$serverIP = $_SERVER["SERVER_ADDR"];
        //$DebugText = "MYDATA-PHPander at $serverIP  POST  param:$param      ok:$ok  CrossDomainData:$CrossDomainData";
    }




    
    
    
if($DebugSqlON=="1"){
        $DB_ARRAY = getGlobalDbSettings();
        $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
        $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
        if ($conn->connect_error) {
            trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
        }
        $sql1 = "SET NAMES 'utf8'";
        $conn->query($sql1);
        
        $inParamsArrDebug = json_encode($inParamsArr);
        
       // $DebugSQL = "DELETE FROM `temp`";
       // $conn->query($DebugSQL);
        $DebugTxt = $conn->real_escape_string("MYDATA-PHP GO!!!! ##################  param: $param   inParamsArr:  $inParamsArrDebug  ");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
        
        $conn->close();
}


//---------------------------------------------------------------------------------



//-------------------------------------------------------------------------------------------------------------------------------------------------





if ($ok == 1 && $param == "180_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $id= $conn->real_escape_string($inParamsArr[0]);
    
    $ParIdsToUpArr = array();
    $ParIdsToUpArr = $inParamsArr[1];
    $ParIdsToUp = implode(',', $ParIdsToUpArr);
    $ParIdsToUp= $conn->real_escape_string($ParIdsToUp);
    
    
  
     if($DebugSqlON=="1"){
     $DebugTxt = $conn->real_escape_string("MYDATA-PHP GO!!!!   param: $param   ParIdsToUp:  $ParIdsToUp  ");
     $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
     $conn->query($debugSql);
     }
      
    
    
    $MyDataUser = "NONE";
    $MyDataKEY = "NONE";
    $MydataAFM = "0000000000";
    $MydataYpok = "1";
    $MydataIssuerCountryCode = "GR";
    
    
    
    
    
    
    $MYDATA_PRODUCTIVE_ENVIROMENT = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'MYDATA_PRODUCTIVE_ENVR'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $MYDATA_PRODUCTIVE_ENVIROMENT = $row100[1];     }
    $rs100->free();
    
    
    
    
    
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'MYDATA_USERNAME'";
    if($MYDATA_PRODUCTIVE_ENVIROMENT=="0"){
        $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'MYDATA_USERNAME_TEST'";
    }
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $MyDataUser = $row100[1];     }
    $rs100->free();
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'MYDATA_PSWD'";
    if($MYDATA_PRODUCTIVE_ENVIROMENT=="0"){
        $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'MYDATA_PSWD_TEST'";
    }
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $MyDataKEY = $row100[1];     }
    $rs100->free();
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'MYDATA_AFM'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $MydataAFM = $row100[1];     }
    $rs100->free();
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'MYDATA_YPOK'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $MydataYpok = $row100[1];     }
    $rs100->free();
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'MYDATA_COUNTRYCODE'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $MydataIssuerCountryCode = $row100[1];     }
    $rs100->free();
    
    
    
    if($DebugSqlON=="1"){
        $DebugTxt = $conn->real_escape_string("MYDATA   user:$MyDataUser   KEY:$MyDataKEY  AFM:$MydataAFM  Ypok:$MydataYpok    ");
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    $InvoicesArray = array();
    
    $sql20 = "SELECT t1.id,DATE(t1.dttm), t1.fk_customers , IFNULL(t1.relevantparids,'0') , t1.fk_accounts,'$MydataYpok' AS ypok, t2.shortname AS parSeira, parnum, t2.id AS parSeirId,   
                IFNULL(t1.mydatarelativemark,'NONE') , t1.tblname, t3.mydatatype 
              FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id  
                WHERE t1.id IN ($ParIdsToUp) AND t1.mydataok='0' ORDER BY t1.dttm,t1.id";
 
    /*
    if($DebugSqlON=="1"){
        $DebugTxt = $conn->real_escape_string("MYDATA $param   sql20:  $sql20  ");
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    */
    
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        
        $InvoiceArrRecord = createZeroMydataInvoiceRecordArray();
        $InvoiceArrRecord["rsystemdata"]["parastId"] = $row20[0];
        //$InvoiceArrRecord["rsystemdata"]["compId"] = $CompId;
        $InvoiceArrRecord["rsystemdata"]["custId"] = $row20[2];
        $InvoiceArrRecord["rsystemdata"]["accId"] = $row20[4];
        $InvoiceArrRecord["rsystemdata"]["slpointId"] = $row20[5];
        $InvoiceArrRecord["rsystemdata"]["relparId"] = $row20[3];
        $InvoiceArrRecord["rsystemdata"]["parseiraId"] =$row20[8];
        $InvoiceArrRecord["rsystemdata"]["relativemark"] =$row20[9];
        $InvoiceArrRecord["rsystemdata"]["multfactor"] =  "1";
        $InvoiceArrRecord["rsystemdata"]["counterparton"] =    "0";
        $InvoiceArrRecord["rsystemdata"]["relevation"] =    "0";
   
        $InvoiceArrRecord["invoiceHeader"]["aa"] =$row20[7]; //aa
        $InvoiceArrRecord["invoiceHeader"]["issueDate"] = $row20[1]; //issueDt
        
        if($currParMyDataType=="8.6"){
          $InvoiceArrRecord["invoiceHeader"]["tableAA"] =$row20[10]; //Table Name
        }
        
        $currParMyDataType =$row20[11];
        
        /*
        if($currParMyDataType=="8.6"){
            $InvoiceArrRecord["invoiceHeader"]["isDeliveryNote"] = "1"; //Table Name
            
        }
        */
        
        
        $currRelParId = $row20[3];
        $currRelParMARK = $row20[9];
        
        array_push($InvoicesArray, $InvoiceArrRecord);
        
        /*
         if($currRelParId=="0" || (  $currRelParId!="0" && $currRelParMARK!="NONE" )){
         array_push($InvoicesArray, $InvoiceArrRecord);
         }
         */
        
        
    }
    $rs20->free();
    
    
    
    
    
    
    //**************************for p
    $InvoicesArraySize = sizeof($InvoicesArray);
    for ($p=0; $p< $InvoicesArraySize; $p++){
        $currParId = $InvoicesArray[$p]["rsystemdata"]["parastId"];
        
        //issuer
        $currParSlPointId = $InvoicesArray[$p]["rsystemdata"]["slpointId"];
        $InvoicesArray[$p]["issuer"]["vatNumber"] = $MydataAFM;
        $InvoicesArray[$p]["issuer"]["branch"] = $MydataYpok;
        $InvoicesArray[$p]["issuer"]["country"] = $MydataIssuerCountryCode;
        
        
        
        //customer  -    counterpart
        $currParCustId = $InvoicesArray[$p]["rsystemdata"]["custId"];
        $sql32 = "SELECT id,`name`,afm,address,countrycode,ypokat,tk,IFNULL(city,'0') FROM customers WHERE id='$currParCustId'";
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $InvoicesArray[$p]["counterpart"]["vatNumber"] = $row32[2];
            $InvoicesArray[$p]["counterpart"]["country"] = $row32[4];
            $InvoicesArray[$p]["counterpart"]["branch"] = $row32[5];
            $InvoicesArray[$p]["counterpart"]["address"]["postalCode"] = $row32[6];
            $InvoicesArray[$p]["counterpart"]["address"]["city"] = $row32[7];
        }
        $rs32->free();
        
        
        
        //InvoiceHeader  etc
        $currParValMult=1;
        $currParSeiraId = $InvoicesArray[$p]["rsystemdata"]["parseiraId"];
        
        $sql34 = "SELECT t1.id, t1.seirastr, t2.id, t2.mydatatype, t2.valmult, t2.mydatacounterpart , mydatarelevation
                  FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id
                  WHERE t1.id ='$currParSeiraId'";
        
         if($DebugSqlON=="1"){
         $DebugTxt = $conn->real_escape_string("MYDATA-PHP $param   sql34:  $sql34  ");
         $debugSql = "INSERT INTO `temp` (dttm,bodypost,remarks) VALUES ('$currDttm','$DebugTxt','$param')";
         $conn->query($debugSql);
         }
        
        $rs34 = $conn->query($sql34);
        while ($row34 = $rs34->fetch_array(MYSQLI_NUM)) {
            $InvoicesArray[$p]["invoiceHeader"]["series"] = $row34[1];
            $InvoicesArray[$p]["invoiceHeader"]["invoiceType"] = $row34[3];
            $currParValMult = $row34[4];
            $InvoicesArray[$p]["rsystemdata"]["multfactor"] = "1";
            $InvoicesArray[$p]["rsystemdata"]["counterparton"] =  $row34[5];
            $InvoicesArray[$p]["rsystemdata"]["relevation"] =  $row34[6];
        }
        $rs34->free();
        
        if($InvoicesArray[$p]["rsystemdata"]["relevation"]=="1"){
            $InvoicesArray[$p]["invoiceHeader"]["correlatedInvoices"] = $InvoicesArray[$p]["rsystemdata"]["relativemark"] ;
        }
        
        
        
        //------------Payment Methods ------------------------------------
        
        $currAccId = $InvoicesArray[$p]["rsystemdata"]["accId"];
        $currTckMoneyPayedTotal = 0;
        $currParPaymentArr = array();
        
     
        $sql40 = "SELECT t1.id,  t1.ammount , IFNULL(t4.mydata,'3')   
                  FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id LEFT JOIN accounts t3 ON t2.fk_accounts=t3.id 
                  LEFT JOIN paytypes t4 ON t1.fk_paytypes=t4.id 
                  WHERE t3.id='$currAccId' AND t1.ammount!='0'  
                  ORDER BY t1.id ";
        
        
        
        
        if($DebugSqlON=="1"){
            $DebugTxt = $conn->real_escape_string("MYDATA-PHP $param   sql40:  $sql40  ");
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
   
        
        $rs40 = $conn->query($sql40);
        while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
            $currParPaymentArr = $row40;
            //array_push($currParPaymentArr, $row40);
            $currTckMoneyPayedTotal += $row40[1];
        }
        $rs40->free();
        
        
        $currTckMoneyPayedTotal = number_format($currTckMoneyPayedTotal, 2, '.', '');
        
        
        if(sizeof($currParPaymentArr)==0){
            $currPaymentlineArr = [
                "type" =>"5",
                "amount" => $currTckMoneyPayedTotal
            ];
        }else{
            $currPaymentlineArr = [
                "type" =>$currParPaymentArr[2],
                "amount" => $currTckMoneyPayedTotal
            ];
            
        }
        
        $currPaymentMethodDetailsArr =  ["paymentMethodDetails" => $currPaymentlineArr];
        $InvoicesArray[$p]["paymentMethods"] = $currPaymentMethodDetailsArr;
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        //Invoice Details--------------------------------------
        
        $currInvTotalAxia = 0;
        $currInvTotalVat = 0;
        
       
        
        $sql38 = "SELECT t1.id, (t1.price-t1.vatammount) AS vatnet, t1.mydatavatcat, t1.vatammount , t2.id AS parId, t3.id AS vatId, t3.val, t3.vatexceptioncat,
                       t1.mydataitemcat AS itemMyDataType, t5.mydataXarakt        
                FROM parlines t1 LEFT JOIN parastatika t2 on t1.fk_parastatika=t2.id LEFT JOIN vat t3 ON t1.fk_vat =t3.id 
                LEFT JOIN parseires t4 ON t2.fk_parseires=t4.id LEFT JOIN partypes t5 ON t4.fk_partypes=t5.id 
                WHERE t2.id='$currParId'  AND t1.price!='0' 
                ORDER BY t1.id";
        
        
         if($DebugSqlON=="1"){
         $DebugTxt = $conn->real_escape_string("MYDATA-PHP $param   sql38:  $sql38  ");
         $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
         $conn->query($debugSql);
         }
         
        
        
        $rs38 = $conn->query($sql38);
        $currLineNum=1;
        while ($row38 = $rs38->fetch_array(MYSQLI_NUM)) {
            
            $currDetailLineNetValue = $row38[1];
            if($currDetailLineNetValue>0){
                $currDetailLineNetValue = number_format($currDetailLineNetValue, 2, '.', '');
            }
            
                         
            $ParLineArr = array();
            $ParLineArr = [
                "lineNumber" =>$currLineNum,
                "netValue" => $currDetailLineNetValue,
                "vatCategory" => $row38[2],
                "vatAmount" => $row38[3]
            ];
            
            if($row38[6]=="0.00"){
                $ParLineArr["vatExemptionCategory"] = $row38[7];
            }
            
            
            $currMyDataLineItemType = $row38[8];
            $currMyDataLineXarakt = $row38[9];
            
            /*
            $ParLineArr["incomeClassification"] = [
                "classificationType" =>$currMyDataLineXarakt,
                "classificationCategory" =>$currMyDataLineItemType,
                "amount" => $currDetailLineNetValue
            ];
            */
            
        
           $currLineclassificationType = $row38[9];
           $currLineclassificationCategory = $row38[8];
            
           $ParLineArr["incomeClassification"] = [
               "classificationType" =>$currLineclassificationType,
               "classificationCategory" =>$currLineclassificationCategory,
                "amount" => $currDetailLineNetValue
               /*
                *  "classificationType" =>"E3_561_003",
                "classificationCategory" =>"category1_3",
                "amount" => $currDetailLineNetValue
                */
            ]; 
            
            
            
            
            
            $currInvTotalAxia += floatval($row38[1]);
            $currInvTotalVat += floatval($row38[3]);
            
            
            $ParLineArrCNTRRecord = array();
            $ParLineArrCNTRRecord = [
                "invoiceDetails" =>$ParLineArr 
            ];
                
                
            
            array_push($InvoicesArray[$p]["invoiceDetailsCONTAINER"], $ParLineArrCNTRRecord);
           // array_push($InvoicesArray[$p]["invoiceDetails"], $ParLineArr);
            $currLineNum+=1;
        }
        $rs38->free();
        
        
        
        
        
        //$inAmmount = number_format($inAmmount, 2, '.', '');
        
        //invoiceSummary---------------------------------------------------
        if($currInvTotalAxia!=0){
            $currInvTotalAxia = number_format($currInvTotalAxia, 2, '.', '');
        }
        if($currInvTotalVat!=0){
            $currInvTotalVat = number_format($currInvTotalVat, 2, '.', '');
        }
        
        $currParGrossValFlt = $currInvTotalAxia + $currInvTotalVat;
        if($currParGrossValFlt!=0){
            $currParGrossVal = number_format($currParGrossValFlt, 2, '.', '');
        }
        
        $InvoicesArray[$p]["invoiceSummary"]["totalNetValue"] = $currInvTotalAxia;
        $InvoicesArray[$p]["invoiceSummary"]["totalVatAmount"] = $currInvTotalVat;
        $InvoicesArray[$p]["invoiceSummary"]["totalGrossValue"] = $currParGrossVal;
        $InvoicesArray[$p]["invoiceSummary"]["incomeClassificationCONTAINER"] = $currParGrossVal;
        
        
        
        $incomeClassificationARR = array();
        
        $sql39 = "SELECT t5.mydataXarakt, t1.mydataitemcat AS itemMyDataType, SUM( (t1.price-t1.vatammount)) AS vatnet
                FROM parlines t1 LEFT JOIN parastatika t2 on t1.fk_parastatika=t2.id LEFT JOIN vat t3 ON t1.fk_vat =t3.id
                LEFT JOIN parseires t4 ON t2.fk_parseires=t4.id LEFT JOIN partypes t5 ON t4.fk_partypes=t5.id
                WHERE t2.id='$currParId'  
                GROUP BY t5.mydataXarakt, itemMyDataType
                ORDER BY t5.mydataXarakt, itemMyDataType";
            
        
        /*
        if($DebugSqlON=="1"){
            $DebugTxt = $conn->real_escape_string("MYDATA-PHP $param   sql39:  $sql39  ");
            $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
        */
        
        $rs39 = $conn->query($sql39);
        while ($row39 = $rs39->fetch_array(MYSQLI_NUM)) {
            $CurrNetVal = $row39[2];
            $CurrXarakt = $row39[0];
            $CurrCateg = $row39[1];
       
            $CurrInvoiceSummaryincomeClassificationData = [
                "classificationType" =>$CurrXarakt,
                "classificationCategory" =>$CurrCateg,
                "amount" =>$CurrNetVal
            ];
            /*
            $CurrInvoiceSummaryincomeClassificationRecord = [
                "incomeClassification" =>$CurrInvoiceSummaryincomeClassificationData 
            ];
            */
            array_push($incomeClassificationARR, $CurrInvoiceSummaryincomeClassificationData);
        }
        $rs39->free();
        
        $InvoicesArray[$p]["invoiceSummary"]["incomeClassificationCONTAINER"] = $incomeClassificationARR;
        
        
        
        
        
        
        //$InvoicesArray[$p]["invoiceSummary"]["incomeClassification"]["amount"] = $currInvTotalAxia;
        
        
        
        
        
        /*
         $DebugTxt1 = json_encode($InvoicesArray[$p]);
         $DebugTxt = $conn->real_escape_string("MYDATA-PHP $param   InvoicesArray[ $p ]:  $DebugTxt1");
         $debugSql = "INSERT INTO `temp` (dttm,bodypost,remarks) VALUES ('$currDttm','$DebugTxt','$param')";
         $conn->query($debugSql);
         */
        
        
        
    }//end for p
    
    
    
    if($DebugSqlON=="1"){
        $DebugTxt1 = json_encode($InvoicesArray);
        $DebugTxt = $conn->real_escape_string("MYDATA-PHP $param   InvoicesArray:  $DebugTxt1");
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
  //  if($DebugON=="1"){error_log("MYDATA-PHP  $param  UPLOAD GO!!!---------------",0);}
    
    //  InvoicesDoc-v1.0.5.xsd
    /*
     $xml_InvoicesDoc = new SimpleXMLElement("<InvoicesDoc xsi:schemaLocation=\"http://www.aade.gr/myDATA/invoice/v1.0/InvoicesDoc-v1.0.5.xsd\"></InvoicesDoc>");
     */
    
    
    /*
     * <InvoicesDoc    xmlns="http://www.aade.gr/myDATA/invoice/v1.0"
     *                  xmlns:icls="https://www.aade.gr/myDATA/incomeClassificaton/v1.0"
     *                  xmlns:ecls="https://www.aade.gr/myDATA/expensesClassificaton/v1.0"
     *                  xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
     *                  xsi:schemaLocation="http://www.aade.gr/myDATA/invoice/v1.0 schema.xsd">    <invoice>        <issuer>            <vatNumber>99*****</vatNumb
     */
    
    $SimpleXMLElementString = "<InvoicesDoc xmlns=\"http://www.aade.gr/myDATA/invoice/v1.0\" xmlns:icls=\"https://www.aade.gr/myDATA/incomeClassificaton/v1.0\" ";
    $SimpleXMLElementString .= " xmlns:ecls=\"https://www.aade.gr/myDATA/expensesClassificaton/v1.0\" ";
    $SimpleXMLElementString .= " xmlns:xsi=\"http://www.w3.org/2001/XMLSchema-instance\"  ";
    $SimpleXMLElementString .= " xsi:schemaLocation=\"http://www.aade.gr/myDATA/invoice/v1.0 schema.xsd\" ";
    $SimpleXMLElementString .= "></InvoicesDoc>";
    
    $xml_InvoicesDoc = new SimpleXMLElement($SimpleXMLElementString);
    
    
    
    MyDataArray_to_xml($InvoicesArray,$xml_InvoicesDoc);
    $xml_String = $xml_InvoicesDoc->asXML();
    
    /*
     $DebugTxt = $conn->real_escape_string("MYDATA-PHP $param   user: $MyDataUser    pswd:  $MyDataKEY");
     $debugSql = "INSERT INTO `temp` (dttm,bodypost,remarks) VALUES ('$currDttm','$DebugTxt','$param')";
     $conn->query($debugSql);
     */
    
    if($DebugSqlON=="1"){
        $DebugTxt = $conn->real_escape_string("MYDATA-PHP $param   XML_String:  $xml_String");
        $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }

    
    
    
    // $request = new Http_Request2('https://mydatapi.aade.gr/myDATA/SendInvoices');
    //$request = new Http_Request2('https://mydata-dev.azure-api.net/SendInvoices');
    
    /*
    // YEAR 2022 WORKING MYDATA LINKS
    $MyDataURL = 'https://mydata-dev.azure-api.net/SendInvoices';
    if($MYDATA_PRODUCTIVE_ENVIROMENT=="1"){
        $MyDataURL = 'https://mydatapi.aade.gr/myDATA/SendInvoices';
    }
    */
    
    
    // YEAR 2023 WORKING MYDATA LINKS
    $MyDataURL = 'https://mydataapidev.aade.gr/SendInvoices';
    if($MYDATA_PRODUCTIVE_ENVIROMENT=="1"){
        $MyDataURL = 'https://mydatapi.aade.gr/myDATA/SendInvoices';
    }
    
    
    
    
    $request = new Http_Request2($MyDataURL);
    $url = $request->getUrl();
    
    $headers = array(
        'aade-user-id' => $MyDataUser,
        'ocp-apim-subscription-key' => $MyDataKEY
    );
    /*
    $headers = array(
        'aade-user-id' => $MyDataUser,
        'Ocp-Apim-Subscription-Key' => $MyDataKEY,
        
    );
    */
    
    
    $request->setHeader($headers);
    
    
    $request->setMethod(HTTP_Request2::METHOD_POST);
    
    // Request body
    $request->setBody($xml_String);
    
    
    $ReplyArr = array();
    
    
    
    
    try{
        $response = $request->send();
        //echo $response->getBody();
        $data =  $response->getBody();
        if($DebugSqlON=="1"){
            $DebugTxt = $conn->real_escape_string("MYDATA-PHP $param   ReplyData:  $data");
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);  
        }
    }
    catch (HttpException $ex){
        if($DebugSqlON=="1"){
            $DebugTxt = $conn->real_escape_string("MYDATA-PHP $param   ReplyError:  $ex");
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
        //echo $ex;
    }
    
    if($data==""){$data="<noreply>nodata</noreply>";}
    
    try{
        $xmlReply = new SimpleXMLElement($data);
        $ReplyArr = (array)$xmlReply;
        $ReplyArrJSON = json_encode($ReplyArr);
        if($DebugSqlON=="1"){
            $DebugTxt = $conn->real_escape_string("MYDATA-PHP $param   ReplyArrJSON:  $ReplyArrJSON");
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
    }catch (HttpException $ex2){
        if($DebugSqlON=="1"){
            $DebugTxt = $conn->real_escape_string("MYDATA-PHP $param   XmlReplyError ex2:  $ex2");
            $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
            $conn->query($debugSql);
        }
    }
    
    
    
    $ReplyArrData = array();
    $ReplyArrData = $ReplyArr["response"];
    $ReplyArrDataSize = sizeof($ReplyArrData);
    
    if($ReplyArrDataSize>0){
        for ($i=0; $i< $ReplyArrDataSize; $i++){
            $ReplyArrDataLineArr = array();
            $ReplyArrDataLineArrXMLobj = $ReplyArrData[$i];
            $ReplyArrDataLineArr = json_decode(json_encode((array)$ReplyArrDataLineArrXMLobj), TRUE);
            
            $ReplyArrDataLineArrSize = sizeof($ReplyArrDataLineArr);
            
            /*
             $ReplyArrDataLineArrJSON = json_encode($ReplyArrDataLineArr);
             $DebugTxt = $conn->real_escape_string("MYDATA-PHP $param   line $i ReplyArrDataLineArrSize:$ReplyArrDataLineArrSize    ReplyArrDataLineArrJSON:  $ReplyArrDataLineArrJSON");
             $debugSql = "INSERT INTO `temp` (dttm,bodypost,remarks) VALUES ('$currDttm','$DebugTxt','$param')";
             $conn->query($debugSql);
             $DebugArrStr = print_r($ReplyArrDataLineArr, true);
             $DebugTxt = $conn->real_escape_string("MYDATA-PHP $param   REPLY DATA LINE $i  DebugArrStr: $DebugArrStr     ");
             $debugSql = "INSERT INTO `temp` (dttm,bodypost,remarks) VALUES ('$currDttm','$DebugTxt','$param')";
             $conn->query($debugSql);
             */
            
            
            $currParId = $InvoicesArray[$i]["rsystemdata"]["parastId"];
            
            $currXMLindex = $ReplyArrDataLineArr["index"];
            $currResult = $ReplyArrDataLineArr["statusCode"];
            $currMARK = "NONE";
            $currUID = "NONE";
            $currMyDataOK = "0";
            $currMessages = "NONE";
            $currQurl = "NONE";
            if($currResult=="Success"){
                $currMARK = $ReplyArrDataLineArr["invoiceMark"];
                $currUID = $ReplyArrDataLineArr["invoiceUid"];
                $currQurl = $ReplyArrDataLineArr["qrUrl"];
                $currMessages = "MyData OK";
                $currMyDataOK = "1";
            }else{
                $currMessages = json_encode($ReplyArrDataLineArr["errors"]);
                //$currMessages = implode($ReplyArrDataLineArr["errors"],"  ###  ");
                //$currMessages = json_decode(json_encode((array)$ReplyArrDataLineArrXMLobj), TRUE);
            }
            
            /*
             $DebugTxt = $conn->real_escape_string("MYDATA-PHP $param   REPLY DATA LINE $i  index: $currXMLindex   result: $currResult   currMessages:$currMessages  ");
             $debugSql = "INSERT INTO `temp` (dttm,bodypost,remarks) VALUES ('$currDttm','$DebugTxt','$param')";
             $conn->query($debugSql);
             */
            
            
            if($currParId>0){
                $currQurl =  $conn->real_escape_string($currQurl);
                $sql80 = "UPDATE parastatika SET mydataok='$currMyDataOK',mydatamark='$currMARK',mydatauid='$currUID',mydataremarks='$currMessages',mydataqurl='$currQurl' WHERE id='$currParId'";
               
                if($DebugSqlON=="1"){
                    $DebugTxt = $conn->real_escape_string("MYDATA-PHP $param   sql80:  $sql80");
                    $debugSql = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
                    $conn->query($debugSql);
                }
                $conn->query($sql80);
                
                $sql85 = "UPDATE parastatika SET mydatarelmark='$currMARK' WHERE relparid='$currParId'";
                $conn->query($sql85);
            }
            
            
        }//end for
        
        
    }
    
    
    
    
    $conn->close();
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $InvoicesArray;
    echo json_encode($resultArr);
}
























if ($ok == 1 && $param == "180_40"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $id= $conn->real_escape_string($inParamsArr[0]);
    $FromDttm= $conn->real_escape_string($inParamsArr[2]);
    $ToDttm= $conn->real_escape_string($inParamsArr[3]);
    
    $ParIdsToUpArr = array();
    $ParIdsToUpArr = $inParamsArr[1];
    $ParIdsToUp = implode(',', $ParIdsToUpArr);
    $ParIdsToUp= $conn->real_escape_string($ParIdsToUp);
    
    //Ok Reset isMyData Based ON ParSeires-ParTypes For All Pending In dates
    $sql05 = "UPDATE parastatika t1 SET 
              t1.mydata = (SELECT IFNULL(t11.mydata,'0') FROM parseires t10 LEFT JOIN partypes t11 ON t10.fk_partypes=t11.id WHERE t10.id=t1.fk_parseires), 
              t1.mydatatype = (SELECT t11.mydatatype FROM parseires t10 LEFT JOIN partypes t11 ON t10.fk_partypes=t11.id WHERE t10.id=t1.fk_parseires) 
              WHERE t1.mydataok=0 AND  t1.dttm>='$FromDttm' AND t1.dttm<='$ToDttm' ";
    
    if($DebugSqlON =="1"){ send_debug_toMySqlDb("MyData  sql05:$sql05" , $param,  $conn);}
    
    
    $conn->query($sql05);
    
    //OK now ReUpdate parlines
    
    $sql10 = "UPDATE parlines t1 LEFT JOIN parastatika t2 ON t1.fk_parastatika=t2.id SET
              t1.vatclass = (SELECT vatclass FROM vat WHERE id=t1.fk_vat),
              t1.mydatavatcat = (SELECT mydatacat FROM vat WHERE id=t1.fk_vat)   
            WHERE t2.mydataok=0 AND  t2.dttm>='$FromDttm' AND t2.dttm<='$ToDttm' ";
    if($DebugSqlON =="1"){ send_debug_toMySqlDb("MyData  sql10:$sql10" , $param,  $conn);}
    $conn->query($sql10);
    
    
    
    $sql12 = "UPDATE parlines t1 LEFT JOIN parastatika t2 ON t1.fk_parastatika=t2.id SET 
              t1.fk_items = CASE 
                                WHEN t1.isextra=0   
                                THEN   (SELECT fk_items FROM orderlines WHERE id=t1.fk_orderlines)  
                                ELSE (SELECT fk_remarks FROM con_ol_remarks WHERE id=t1.fk_orderlines) 
                            END 
            WHERE t2.mydataok=0 AND  t2.dttm>='$FromDttm' AND t2.dttm<='$ToDttm' ";
    
    if($DebugSqlON =="1"){ send_debug_toMySqlDb("MyData  sql12:$sql12" , $param,  $conn);}
    $conn->query($sql12);
    
    
    
    
    $sql14 = "UPDATE parlines t1 LEFT JOIN parastatika t2 ON t1.fk_parastatika=t2.id SET
                t1.mydataitemcat = CASE
                    WHEN  t1.isextra=0
                    THEN   (SELECT t11.mydata FROM items t14 LEFT JOIN mydataitemcats t11 ON t14.fk_mydataitemcats=t11.id  WHERE t14.id=t1.fk_items)
                    ELSE   (SELECT t11.mydata FROM remarks t14 LEFT JOIN mydataitemcats t11 ON t14.fk_mydataitemcats=t11.id  WHERE t14.id=t1.fk_items)
                END 
            WHERE t2.mydataok=0 AND  t2.dttm>='$FromDttm' AND t2.dttm<='$ToDttm' ";
    
    if($DebugSqlON =="1"){ send_debug_toMySqlDb("MyData  sql14:$sql14" , $param,  $conn);}
    $conn->query($sql14);
    
    
    
    $sql16 = "UPDATE parlines t1 LEFT JOIN parastatika t2 ON t1.fk_parastatika=t2.id SET
                t1.mydatammcat = CASE
                    WHEN t1.isextra=0
                    THEN     (SELECT t11.mydata FROM items t16 LEFT JOIN mm t11 ON t16.fk_mm=t11.id  WHERE t16.id=t1.fk_items)
                    ELSE    (SELECT t11.mydata FROM remarks t16 LEFT JOIN mm t11 ON t16.fk_mm=t11.id  WHERE t16.id=t1.fk_items)
                END
            WHERE t2.mydataok=0 AND  t2.dttm>='$FromDttm' AND t2.dttm<='$ToDttm' ";
    
    if($DebugSqlON =="1"){ send_debug_toMySqlDb("MyData  sql16:$sql16" , $param,  $conn);}
    $conn->query($sql16);
    
    
    
    
    //OK Fix Customers
    $sql15 = "UPDATE parastatika t1  SET
                t1.cust_name = (SELECT `name` FROM customers WHERE id=t1.fk_customers) ,
                t1.cust_afm = (SELECT `afm` FROM customers WHERE id=t1.fk_customers) ,
                t1.cust_prof = (SELECT `profession` FROM customers WHERE id=t1.fk_customers) ,
                t1.cust_address = (SELECT `address` FROM customers WHERE id=t1.fk_customers) ,
                t1.cust_city = (SELECT `city` FROM customers WHERE id=t1.fk_customers) ,
                t1.cust_doy = (SELECT `doy` FROM customers WHERE id=t1.fk_customers) 
             WHERE t1.mydata=1 AND t1.mydataok=0 AND  t1.dttm>='$FromDttm' AND t1.dttm<='$ToDttm' ";
    
    if($DebugSqlON =="1"){ send_debug_toMySqlDb("MyData  sql15:$sql15" , $param,  $conn);}
    
    
    $conn->query($sql15);
    
    
    
    
    
    $conn->close();
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $InvoicesArray;
    echo json_encode($resultArr);
}









if($ok=='0'){
    //echo "ERROR!!!!";
    $resultArr =  array();
    $resultArr[0] = "NO DATA";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}

?>
