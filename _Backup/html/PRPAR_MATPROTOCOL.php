<?php
session_start();
setcookie(session_name(),session_id(),time()+18000);
ini_set('max_execution_time', 300);


//$WhatToDo = "ISSUE_RECEIPT";
$inSessionFromTableNum = "0";
$inSessionToTableNum = "0";

if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
    // $currCustomerId = $_SESSION['cust_id'];
   // $WhatToDo = $_SESSION['data']['Command'];
    $inSessionFromTableNum = $_SESSION['data']['FromTableNum'];
    $inSessionToTableNum = $_SESSION['data']['ToTableNum'];
   // $ok=1;
}


$ok=0;



$outText="";
$outTextPR="";

require ("RSfunctions.php");


$debugON_MAT="0";

$parId = "NONE";
$inParId ="-1";



try {
    $parId = $argv[1];
} catch (Exception $e) {
    //DO NOTHING
}


$skipTableTotalsCheck = "0";

try {
    $skipTableTotalsCheck = $argv[2];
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


$currDttm = getCurrentMysqlDateTime();





//#####################  STEP 1 Find Printer    #######################################################################


if($debugON_MAT=="1" ){
    //$conn->query("DELETE FROM `temp`");
    $debugTXT = "PrintMATprotocol php BEGIN  inParId:$inParId  skipTableTotalsCheck:$skipTableTotalsCheck  $currDttm   ########################################## ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}



$printerId = "1";
$parDttm = $currDttm;
$parGroupsId="0";
$stage="0";


$sql10 = "SELECT  t1.id, t1.dttm,
          t4.id AS pgId , t3.stage AS ptStage,
          (SELECT fk_printers FROM con_parastprinters WHERE fk_parseires=t2.id AND fk_posts=t6.id) AS printersId
          FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id
            LEFT JOIN pargroups t4 ON t2.fk_pargroups=t4.id LEFT JOIN `tables` t5 ON t1.fk_tables=t5.id LEFT JOIN posts t6 ON t5.fk_posts=t6.id
           WHERE t1.id='$inParId' ";
$rs10 = $conn->query($sql10);
while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
    
    $parDttm = $row10[1];
    $parGroupsId = $row10[2];
    $stage = $row10[3];
    $printerId = $row10[4];
}
$rs10->free();


$ECRip = "0.0.0.0";
$ECRport = "9101";

$sql12 = "SELECT id,ip,port FROM printers WHERE id='$printerId'";
$rs12 = $conn->query($sql12);
while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
    $ECRip = $row12[1];
    $ECRport = $row12[2];
}
$rs12->free();


$currTableId = "0";
$currTableRealName = "0";
$currTableECRnum = "0";
$sql200 = "SELECT  t1.id,
                t2.id AS tblId,  LEFT(t2.`name`,20)  AS tblName, t2.tamnum AS EcrTableNum
               FROM parastatika t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id
               WHERE  t1.id='$inParId'   ";

$rs200 = $conn->query($sql200);
while ($row200 = $rs200->fetch_array(MYSQLI_NUM)) {
    $currTableId =  $row200[1];
    $currTableRealName =  $row200[2];
    $currTableECRnum =  $row200[3];
}
$rs200->free();




if($debugON_MAT=="1" ){
    //$conn->query("DELETE FROM `temp`"); 
    $debugTXT = "PrintMATprotocol php BEGIN  ECRip:$ECRip     currTableId:$currTableId    currTableECRnum: $currTableECRnum  ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}



//***********************************************************************************************************





$socket = socket_create(AF_INET, SOCK_STREAM, 0);
socket_connect($socket, $ECRip, $ECRport);


$okToGo = "1";
$currPrintErrorCounter = 0;




//CHECK IN ECR IS READY 10times -------------------------------------------------------
$RetryCounter = 0;
do{
    $mycommand = chr(24);   //CAN  CANCEL
    $mycommand =   iconv("UTF-8", "CP1253", $mycommand);
    socket_write($socket, $mycommand);
    $data = socket_read($socket, 1024);
    $Received= $conn->real_escape_string($data);
    $ReceivedArr =array();
    $ReceivedArr = explode("/",$Received);
    if($ReceivedArr[0]!="05"){ $okToGo = "0"; usleep(500000);  }
    
    $mycommand = chr(5);
    $mycommand =   iconv("UTF-8", "CP1253", $mycommand);
    socket_write($socket, $mycommand);
    $data = socket_read($socket, 1024);
    $Received= $conn->real_escape_string($data);
    $ReceivedArr =array();
    $ReceivedArr = explode("/",$Received);
    if($ReceivedArr[0]!="05"){ $okToGo = "0";  usleep(500000);}
    
    if($debugON_MAT=="1" ){
        $currDttm = getCurrentMysqlDateTime();
        $debugTXT = "PrintMATprotocol CHECK IN ECR IS READY RetryCounter:$RetryCounter   Dttm: $currDttm ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    if($RetryCounter>1){sleep(2);}
    $RetryCounter += 1;
    
}while($RetryCounter<10 && $okToGo == "0");





$currParDttm = "2000-01-01 00:00:01";
$currParAccId = "0";
if($okToGo=="1"){
    $sql50 = "SELECT id,dttm,fk_accounts FROM parastatika WHERE id=$inParId";
    $rs50 = $conn->query($sql50);
    while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
        $currParAccId =  $row50[2];
        $currParDttm =  $row50[1];
    }
    $rs50->free();
}















//#######################################################################################################################
//#######################################################################################################################
//#######################################################################################################################
//#######################################################################################################################
//#######################################################################################################################
//#######################################################################################################################







//OK CHECK CURR ACCOUNT  PC AND ECR TOTALS AGGREEMENT  (BEFORE PRINTING CURR PARASTATIKO) -------------------------------------
$MyFinalReceiptCorrectionDiscount = "0";
if($okToGo=="1" && $currParAccId>0 && $skipTableTotalsCheck=="0"){
    
    
    if($debugON_MAT=="1" ){
        $debugTXT = "PrintMATprotocol php --  OK CHECK CURR ACCOUNT  PC AND ECR TOTALS AGGREEMENT  (BEFORE PRINTING CURR PARASTATIKO) ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    
    //1-Get ECR TABLE TOTAL
    $myECRTableStatus = "00";
    $myEcrTableTotal = "0";
    
    $mycommand = "&/12/$currTableECRnum//////////////";
    $mycommand =   iconv("UTF-8", "CP1253", $mycommand);
    socket_write($socket, $mycommand);
    $data = socket_read($socket, 1024);
    $Received= $conn->real_escape_string($data);
    $ReceivedArr =array();
    $ReceivedArr = explode("/",$Received);
    
    $myECRTableStatus = $ReceivedArr[0];
    $myEcrTableTotal = $ReceivedArr[3];
    
    
    
    //2-Get CurrAccountTotal Without Curr ParastatikoId 
    $MyRSystemNumOfTempParast = "0";
    $MyRSystemTableTotal = "0";
    /*
    $sql200 = "SELECT COUNT(t1.id), SUM(t1.totalgrossval) 
            FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id  
            WHERE t1.fk_accounts=$currParAccId AND t1.id!=$inParId AND t3.stage=2 AND t3.is_tameiaki=1 "; 
    */
    $sql200 = "SELECT COUNT(t2.id), SUM(t1.price)
            FROM parlines t1 LEFT JOIN parastatika t2 ON t1.fk_parastatika=t2.id  LEFT JOIN parseires t3 ON t2.fk_parseires=t3.id LEFT JOIN partypes t4 ON t3.fk_partypes=t4.id
            WHERE t1.iscanceled=0 AND t2.fk_accounts=$currParAccId AND t2.id!=$inParId AND t4.stage=2 AND t4.is_tameiaki=1 "; 
    
    
    
    $rs200 = $conn->query($sql200);
    while ($row200 = $rs200->fetch_array(MYSQLI_NUM)) {
        $MyRSystemNumOfTempParast = $row200[0];
        if($MyRSystemNumOfTempParast>0){
            $MyRSystemTableTotal = $row200[1];
        }
    }
    $rs200->free();
    
    
    
    if($debugON_MAT=="1" ){
        $debugTXT = "PrintMATprotocol php  CHECK TOTALS ECR:$myEcrTableTotal   RSystem:$MyRSystemTableTotal    ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $ECR_DIFF_DEPNO = "2";
    if($MyRSystemTableTotal != $myEcrTableTotal){
        $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ECR_DIFF_DEPNO'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $ECR_DIFF_DEPNO= $row100[1];     }
        $rs100->free();
        
    }
    
    
    
    if($MyRSystemTableTotal>$myEcrTableTotal){
        //PRINT ADDITIONAL TEMPORARY APODEIXI WITH DIFFERENCE
        $CurrTableTotalDiff = $MyRSystemTableTotal-$myEcrTableTotal;
        //ADD ammount to ecr With temp apodeixi
        $mycommand = chr(24);   //CAN  CANCEL
        $mycommand =   iconv("UTF-8", "CP1253", $mycommand);
        socket_write($socket, $mycommand);
        $data = socket_read($socket, 1024);
        $Received= $conn->real_escape_string($data);
        
        $currCommand = "&/0/$currTableECRnum//////////////";
        $mycommand =   iconv("UTF-8", "CP1253", $currCommand);
        socket_write($socket, $mycommand);
        $dataln = socket_read($socket, 1024);
        $ReceivedLine= $conn->real_escape_string($dataln);
        $ReceivedLineArr =array();
        $ReceivedLineArr = explode("/",$ReceivedLine);
        $ReceivedLineResult = $ReceivedLineArr[0];
        
        $currCommand = "3/S/ECR-RSYSTEM_DIFF//1/$CurrTableTotalDiff/$ECR_DIFF_DEPNO/////";
        $mycommand =   iconv("UTF-8", "CP1253", $currCommand);
        socket_write($socket, $mycommand);
        $dataln = socket_read($socket, 1024);
        $ReceivedLine= $conn->real_escape_string($dataln);
        $ReceivedLineArr =array();
        $ReceivedLineArr = explode("/",$ReceivedLine);
        $ReceivedLineResult = $ReceivedLineArr[0];
        
        $currCommand = "5/1/0.00//////";
        $mycommand =   iconv("UTF-8", "CP1253", $currCommand);
        socket_write($socket, $mycommand);
        $dataln = socket_read($socket, 1024);
        $ReceivedLine= $conn->real_escape_string($dataln);
        $ReceivedLineArr =array();
        $ReceivedLineArr = explode("/",$ReceivedLine);
        $ReceivedLineResult = $ReceivedLineArr[0];
              
        
    }//END   if($MyRSystemTableTotal>$myEcrTableTotal)
    
    
    
    
    if($MyRSystemTableTotal < $myEcrTableTotal){
        //Calculate discount for final apodeixi -------
        $CurrTableTotalDiff = $myEcrTableTotal - $MyRSystemTableTotal;
        $MyFinalReceiptCorrectionDiscount = $CurrTableTotalDiff;
    }
 
}//end if($okToGo=="1")No2 
    













//#################   STEP 3 CREATE printJob   ##############################################################
$printJobId="0";
$isReprint = "0";



$sql18 = "SELECT id,dttm FROM prjobsMAT WHERE fk_parastatika=$inParId";
$rs18 = $conn->query($sql18);
while ($row18 = $rs18->fetch_array(MYSQLI_NUM)) {
    $printJobId = $row18[0];
    $isReprint = "1";
}
$rs18->free();


if($printJobId=="0" || $skipTableTotalsCheck=="1"){
    $sql20 = "INSERT INTO prjobsMAT (dttm,fk_parastatika,fk_printers) VALUES ('$parDttm','$inParId','$printerId')";
    $conn->query($sql20);
    $printJobId = $conn->insert_id;
    $isReprint = "0";
}










//END INITIAL PRECHECKS------------------------------------------------------------------------------------------





if($debugON_MAT=="1" ){
    $debugTXT = "PrintMATprotocol END INITIAL PRECHECKS parGroupsId:$parGroupsId    stage:$stage   printJobId:$printJobId   isReprint:$isReprint ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}










//========================================================================================================
//====================TAKEAWAY============================================================================
//========================================================================================================



if($parGroupsId=="11" && $stage=="3" ){
    
    
    
    if($debugON_MAT=="1" ){
        $debugTXT = "PrintMATprotocol php ======TAKEAWAY========  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    
    //if directreceipt
    $parLinesArr = array();
    $sql100 = "SELECT id,UPPER(LEFT(itemname,20)) AS itemName ,qty,price,cashdep FROM parlines WHERE fk_parastatika='$inParId' AND price>0 ORDER BY id";
    
    if($debugON_MAT=="1" ){
        $debugTXT = "PrintMATprotocol php   sql100:$sql100  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        array_push($parLinesArr, $row100);
    }
    $rs100->free();
    
    //ParLines-------------------
    $parLinesArrSize = sizeof($parLinesArr);
    for ($i=0; $i< $parLinesArrSize; $i++){
        $currParLineId = $parLinesArr[$i][0];
        $currItemName = $parLinesArr[$i][1];
        $currQty = $parLinesArr[$i][2];
        if($currQty>0){
           $currPrice = $parLinesArr[$i][3] / $currQty;
        }
        $currPrice = number_format((float)$currPrice, 2, '.', '');
        $currCashDep =  $parLinesArr[$i][4];
        
        $currCommand = "3/S/$currItemName//$currQty/$currPrice/$currCashDep/";
        
        $sql110 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,fk_parlines,sent,done,retries,prbody,remarks) 
                VALUES ('$printJobId','$currParLineId','0','0','0','$currCommand','') ";
        $conn->query($sql110);
    }
    
    //Payment--------------------
    $PaymentsArr = array();
    $sql120 = "SELECT t1.id,t1.ammount, t3.ecr_paycode , t3.`name` AS ptName   
               FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id LEFT JOIN paytypes t3 ON t1.fk_paytypes=t3.id  
               WHERE t2.fk_parastatika='$inParId' AND t1.ammount>0  
               ORDER BY t3.ecr_paycode DESC";
    $rs120 = $conn->query($sql120);
    while ($row120 = $rs120->fetch_array(MYSQLI_NUM)) {
        array_push($PaymentsArr, $row120);
    }
    $rs120->free();
    $PaymentsArrSize = sizeof($PaymentsArr);
    for ($i=0; $i< $PaymentsArrSize; $i++){
        $currPayLineId = $PaymentsArr[$i][0];
        $currAmmount = $PaymentsArr[$i][1];
        $currPaycode = $PaymentsArr[$i][2];
        $currPaycodeName = $PaymentsArr[$i][3];
        
        //$currCommand = "5/$currPaycode/$currAmmount/$currPaycodeName/////";
        $currCommand = "5/$currPaycode/$currAmmount//////";
        $sql130 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,fk_paylines,sent,done,retries,prbody,remarks)
                VALUES ('$printJobId','$currPayLineId','0','0','0','$currCommand','') ";
        $conn->query($sql130);
    }
    
    
    
    //$sql900 = "UPDATE parastatika SET ecrok=1 WHERE id=$inParId";
    //$conn->query($sql900);
    
    
    
    /*
     if($MyFinalReceiptCorrectionDiscount>0){
     $currCommand = "4/$MyFinalReceiptCorrectionDiscount/RSYSTEM_DISC/ECR_RS_DIFFERCE/0/1/1/";
     $sql410 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,sent,done,retries,prbody,remarks)
     VALUES ('$printJobId','0','0','0','$currCommand','') ";
     $conn->query($sql410);
     }
     */
    
    
    

}//end if($parGroupsId=="11" && $stage=="3")
















//========================================================================================================
//====================PROSORINH APODEIXI==================================================================
//========================================================================================================
//$isReprint
    

if($parGroupsId=="10" && $stage=="2"   ){
    //OPEN TABLE
    
    
    
    
    if($debugON_MAT=="1" ){
        $debugTXT = "PrintMATprotocol php   ====PROSORINH APODEIXI======= ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    $currTableId = "0";
    $currTableRealName = "0";
    $currTableECRnum = "0";
    $curParDttm = "2000-01-01 00:00:01";
    $sql200 = "SELECT  t1.id, 
                t2.id AS tblId,  LEFT(t2.`name`,20)  AS tblName, t2.tamnum AS EcrTableNum ,
                t1.fk_accounts , t1.dttm 
               FROM parastatika t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id 
               WHERE  t1.id='$inParId'              ";
    
    if($debugON_MAT=="1" ){
        $debugTXT = "PrintMATprotocol php   sql200:$sql200  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $rs200 = $conn->query($sql200);
    while ($row200 = $rs200->fetch_array(MYSQLI_NUM)) {
        $currTableId =  $row200[0];
        $currTableRealName =  $row200[2];
        $currTableECRnum =  $row200[3];
        $curParDttm =  $row200[5];
    }
    $rs200->free();
    
    $isFirstTempApodeixi = "1"; 
    $sql300 = "SELECT id,dttm FROM parastatika WHERE fk_accounts='$currParAccId' AND id < $inParId ORDER by id";
    $rs300 = $conn->query($sql300);
    while ($row300 = $rs300->fetch_array(MYSQLI_NUM)) {
        $isFirstTempApodeixi = "0"; 
    }
    $rs300->free();
    
    $sql310 = "UPDATE prjobsMAT SET isFirstTemp='$isFirstTempApodeixi' WHERE id=$printJobId";
    $conn->query($sql310);

    
    
    
    
    if($isReprint=="0"){
        //Begin Normal Temp Apodeixi --------------------------------------------------------
        $currCommand = "j/ΤΡΑΠΕΖΙ-TABLE:/$currTableRealName/ECRnum:$currTableECRnum////0/";
        $sql210 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,sent,done,retries,prbody,remarks)
                    VALUES ('$printJobId','0','0','0','$currCommand','') ";
        $conn->query($sql210);
        
        
        
        
        $currCommand = "&/0/$currTableECRnum//////////////";
        $sql210 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,sent,done,retries,prbody,remarks)
                    VALUES ('$printJobId','0','0','0','$currCommand','') ";
        $conn->query($sql210);
    
    
        
        //ParLines-------------------
        $parLinesArr = array();
        $sql220 = "SELECT id,UPPER(LEFT(itemname,20)) AS itemName,qty,price,cashdep FROM parlines WHERE fk_parastatika='$inParId' ORDER BY id";  
        $rs220 = $conn->query($sql220);
        while ($row220 = $rs220->fetch_array(MYSQLI_NUM)) {
            array_push($parLinesArr, $row220);
        }
        $rs220->free();
        
        $parLinesArrSize = sizeof($parLinesArr);
        for ($i=0; $i< $parLinesArrSize; $i++){
            $currParLineId = $parLinesArr[$i][0];
            $currItemName = $parLinesArr[$i][1];
            $currQty = $parLinesArr[$i][2];
            
            if($currQty>0){
                $currPrice = $parLinesArr[$i][3] / $currQty;
            }
            $currPrice = number_format((float)$currPrice, 2, '.', '');
            
            
            $currCashDep =  $parLinesArr[$i][4];
            
            $currCommand = "3/S/$currItemName//$currQty/$currPrice/$currCashDep/////";
            
            $sql230 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,fk_parlines,sent,done,retries,prbody,remarks)
                    VALUES ('$printJobId','$currParLineId','0','0','0','$currCommand','') ";
            $conn->query($sql230);
        }
        
        
        $currCommand = "5/1/0.00//////";
        $sql240 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,sent,done,retries,prbody,remarks)
                    VALUES ('$printJobId','0','0','0','$currCommand','') ";
        $conn->query($sql240);

    }//End  if($isReprint=="0"){
 
}//ENA IF OPEN TABLE






















//========================================================================================================
//====================TELIKI APODEIXI=====================================================================
//========================================================================================================
if($parGroupsId=="10"   && $stage=="3" ){
    //CLOSE TABLE
    
    
    
    if($debugON_MAT=="1" ){
        $debugTXT = "PrintMATprotocol php  ====TELIKI APODEIXI======== ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    
    $currTableId = "0";
    $currTableRealName = "0";
    $currTableECRnum = "0";
    $sql300 = "SELECT  t1.id,
                t2.id AS tblId, LEFT(t2.`name`,20) AS tblName, t2.tamnum AS EcrTableNum
               FROM parastatika t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id
               WHERE  t1.id='$inParId'              ";
    $rs300 = $conn->query($sql300);
    while ($row300 = $rs300->fetch_array(MYSQLI_NUM)) {
        $currTableId =  $row300[0];
        $currTableRealName =  $row300[2];
        $currTableECRnum =  $row300[3];
    }
    $rs300->free();
    
    
    
    
    
    
    if($isReprint=="0"){
        
 
        //Receipt Comments
        $currCommand = "j/ΤΡΑΠΕΖΙ-TABLE:/$currTableRealName/ECRnum:$currTableECRnum////0/";
        $sql210 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,sent,done,retries,prbody,remarks)
                    VALUES ('$printJobId','0','0','0','$currCommand','') ";
        $conn->query($sql210);
         
        
        //Start Closure Procedure
        $currCommand = "&/1/$currTableECRnum//0////////////";
        if($MyFinalReceiptCorrectionDiscount>0){
            $currCommand = "&/1/$currTableECRnum//0///1/////$MyFinalReceiptCorrectionDiscount////";
         //                 &/1/ 1//0///1/////1//// ß κάνουμε έκπτωση αξιας 1 ευρώ στο τραπέζι 1
         //                 &/1/63//0///1/////5.8///
        }
        
        $sql310 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,sent,done,retries,prbody,remarks)
                    VALUES ('$printJobId','0','0','0','$currCommand','') ";
        $conn->query($sql310);
        
        

        
        $ParTotal = 0;
        $Paytotal = 0;
        $sql400 = "SELECT count(id),SUM(price) FROM parlines WHERE fk_parastatika=$inParId";
        $rs400 = $conn->query($sql400);
        while ($row400 = $rs400->fetch_array(MYSQLI_NUM)) {
            $ParTotal =  $row400[1];
        }
        $rs400->free();
    
        
        //Payment--------------------
        $PaymentsArr = array();
        $sql320 = "SELECT t1.id,t1.ammount, t3.ecr_paycode , t3.`name` AS ptName
                   FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id LEFT JOIN paytypes t3 ON t1.fk_paytypes=t3.id
                   WHERE t2.fk_parastatika='$inParId' AND t1.ammount>0  
                   ORDER BY t3.ecr_paycode DESC";
        $rs320 = $conn->query($sql320);
        while ($row320 = $rs320->fetch_array(MYSQLI_NUM)) {
            array_push($PaymentsArr, $row320);
        }
        $rs320->free();
        $PaymentsArrSize = sizeof($PaymentsArr);
        for ($i=0; $i< $PaymentsArrSize; $i++){
            $currAmmount = 0;
            $currPayLineId = $PaymentsArr[$i][0];
            $currAmmount = $PaymentsArr[$i][1];
            $currPaycode = $PaymentsArr[$i][2];
            $currPaycodeName = $PaymentsArr[$i][3];
            $currCommand = "&/3/$currTableECRnum//0/$currPaycode///////$currAmmount////";
            $sql330 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,fk_paylines,sent,done,retries,prbody,remarks)
                    VALUES ('$printJobId','$currPayLineId','0','0','0','$currCommand','') ";
            $conn->query($sql330);
            $Paytotal += $currAmmount;
        }
        
        //******
        if($ParTotal != $Paytotal){
            error_log("PrintMATprotocol TOTALS ERROR   parId:$inParId  ParTotal:$ParTotal   Paytotal:$Paytotal  ",0);
            $debugTXT = "PrintMATprotocol TOTALS ERROR   parId:$inParId  ParTotal:$ParTotal   Paytotal:$Paytotal  ";
            $debugTXT = $conn->real_escape_string($debugTXT);
            $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
            $conn->query($debugSQL);
            
            if($ParTotal>$Paytotal){
                $currDiffAmmount = $ParTotal - $Paytotal;
                $currCommand = "&/3/$currTableECRnum//0/1///////$currDiffAmmount////";
                $sql330 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,fk_paylines,sent,done,retries,prbody,remarks)
                    VALUES ('$printJobId','$currPayLineId','0','0','0','$currCommand','') ";
                $conn->query($sql330);  
            }
        }
        
        //****
  
 
    }//End if is reprint
    
}//END IF CLOSE TABLE

    
















//******************************************************************************************************************************
//******************************************************************************************************************************
//******************************************************************************************************************************
//******************************************************************************************************************************
//******************************************************************************************************************************
//******************************************************************************************************************************





if($debugON_MAT=="1" ){
    $debugTXT = "PrintMATprotocol php  GO FOR CUrrent PArastatiko  okToGo:$okToGo  ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}








//If ECR is ready to receive...............................................
if($okToGo=="1"){
    
    
    if($debugON_MAT=="1" ){
        $debugTXT = "PrintMATprotocol ----- ECR is ready to receive...........    ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    //RE-Check For previous unsent Parastatika To ECR For this account
    $DoPrintparastIds = array();
    $currParAccId = "0";
    $currParDttm = "2000-01-01 00:00:01";
    $sql50 = "SELECT id,dttm,fk_accounts FROM parastatika WHERE id=$inParId";
    $rs50 = $conn->query($sql50);
    while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
        $currParAccId =  $row50[2];
        $currParDttm =  $row50[1];
    }
    $rs50->free();
    
    $sql52 = "SELECT id,dttm FROM parastatika WHERE fk_accounts='$currParAccId'  AND ecrok=0  AND id=$inParId  ORDER BY dttm,id";
    $rs52 = $conn->query($sql52);
    while ($row52 = $rs52->fetch_array(MYSQLI_NUM)) {
        array_push($DoPrintparastIds, $row52[0]);
    }
    $rs52->free();
    $DoPrintparastIdsSTR = implode (",", $DoPrintparastIds);
    
       
    
    
    $DoPrJobsMATrecords = array();
    $sql54 = "SELECT id,dttm,isFirstTemp,fk_parastatika FROM prjobsMAT WHERE fk_parastatika IN($DoPrintparastIdsSTR)  AND `done`=0 ORDER BY id ASC";
    if($skipTableTotalsCheck=="1"){
        //$sql54 = "SELECT id,dttm,isFirstTemp,fk_parastatika FROM prjobsMAT WHERE fk_parastatika = $inParId   ORDER BY id ASC";
        
        
        $sql54 = "SELECT id,dttm,isFirstTemp,fk_parastatika FROM prjobsMAT WHERE id = $printJobId   ORDER BY id ASC";
    }
    
    if($debugON_MAT=="1" ){
        $debugTXT = "PrintMATprotocol sql54: $sql54   ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }

    $rs54 = $conn->query($sql54);
    while ($row54 = $rs54->fetch_array(MYSQLI_NUM)) {
        array_push($DoPrJobsMATrecords, $row54);
    }
    $rs54->free();
    
    
   
    
    //######## OK START PRINTING RECEIPTS ################<<<<<<<<<>>>>>>>>>>><<<<<<<<<>>>>>>>>><<<<<<<>>>>>>>>
    $DoPrJobsMATrecordsSize = sizeof($DoPrJobsMATrecords);
    for ($pr=0; $pr< $DoPrJobsMATrecordsSize; $pr++){
            usleep(500000); 
            $currPrintErrorCounter = 0;
            
            $currPrintJobId = $DoPrJobsMATrecords[$pr][0];
            $currIsFirstTemp = $DoPrJobsMATrecords[$pr][2];
            $currParastatikoId = $DoPrJobsMATrecords[$pr][3];
            
            
            if($debugON_MAT=="1" ){
                $debugTXT = "PrintMATprotocol ### START PRINTING RECEIPTS ### Loop:$pr  currPrintJobId:$currPrintJobId   currParastatikoId:$currParastatikoId skipTableTotalsCheck:$skipTableTotalsCheck ";
                $debugTXT = $conn->real_escape_string($debugTXT);
                $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                $conn->query($debugSQL);
            }
            
            
            
            //****CHECK IF FIRST TEMP THAT TABLE IS CLOSED IN ECR, IF NOT, CLOSE CASH******
            if($currIsFirstTemp=="1" && $skipTableTotalsCheck=="0"){
                     //Get TableStatus
                    $mycommand = "&/12/$currTableECRnum//////////////";
                    $mycommand =   iconv("UTF-8", "CP1253", $mycommand);
                    socket_write($socket, $mycommand);
                    $data = socket_read($socket, 1024);
                    $Received= $conn->real_escape_string($data);
                    $ReceivedArr =array();
                    $ReceivedArr = explode("/",$Received);
 
                    $myECRTableStatus = $ReceivedArr[0];
                    $myTableTotal = $ReceivedArr[3];
                    if($myECRTableStatus!="00" && $myTableTotal>0){
                        //Close NotClosedTable  in order to start a new logariasmo on ecr
                        $mycommand = "&/1/$currTableECRnum//0////////////";
                        $mycommand =   iconv("UTF-8", "CP1253", $mycommand);
                        socket_write($socket, $mycommand);
                        $data = socket_read($socket, 1024);
                        $Received= $conn->real_escape_string($data);
                        $ReceivedArr =array();
                        $ReceivedArr = explode("/",$Received);
                        
                        $mycommand = "&/3/$currTableECRnum//0/1///////$myTableTotal////";
                        $mycommand =   iconv("UTF-8", "CP1253", $mycommand);
                        socket_write($socket, $mycommand);
                        $data = socket_read($socket, 1024);
                        $Received= $conn->real_escape_string($data);
                        $ReceivedArr =array();
                        $ReceivedArr = explode("/",$Received);
                        usleep(500000); 
                    }//end  if($myECRTableStatus!="00" && $myTableTotal>0){
            }//END  if($currIsFirstTemp=="1"){
          
      
             
            //Init Set Everything is OK  -  we will see later
            $sql500 = "UPDATE prjobsMAT SET stage=1,done=1 WHERE id=$currPrintJobId";
            $conn->query($sql500);
            $sql501 = "UPDATE parastatika SET ecrok=1 WHERE id=$currParastatikoId";
            $conn->query($sql501);
            

            $ecrPrintLinesArr = array();
            $sql520 = "SELECT id,prbody  FROM prjobsMATlines WHERE fk_prjobsMAT=$currPrintJobId  ORDER BY id";
            
            if($debugON_MAT=="1" ){
                $debugTXT = "PrintMATprotocol sql520: $sql520   ";
                $debugTXT = $conn->real_escape_string($debugTXT);
                $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                $conn->query($debugSQL);
            }
            
            
            $rs520 = $conn->query($sql520);
            while ($row520 = $rs520->fetch_array(MYSQLI_NUM)) {
                array_push($ecrPrintLinesArr, $row520);
            }
            $rs520->free();
            
            $ecrPrintLinesArrSize = sizeof($ecrPrintLinesArr); 
            for ($i=0; $i< $ecrPrintLinesArrSize; $i++){
                $currPrjobLineId = $ecrPrintLinesArr[$i][0];
                $currEcrLineBody = $ecrPrintLinesArr[$i][1];
                
                
                $currProtocoloCommandArr = array();
                $currProtocoloCommandArr  = explode("/",$currEcrLineBody);
                $currProtocolCommand = $currProtocoloCommandArr[0];
                $currProtocolSubCommand = $currProtocoloCommandArr[1];
                
                
                $mycommand = chr(24);   //CAN  CANCEL
                $mycommand =   iconv("UTF-8", "CP1253", $mycommand);
                socket_write($socket, $mycommand);
                $data = socket_read($socket, 1024);
                $Received= $conn->real_escape_string($data);
                
                $mycommand =   iconv("UTF-8", "CP1253", $currEcrLineBody);
                socket_write($socket, $mycommand);
                $dataln = socket_read($socket, 1024);
                $ReceivedLine= $conn->real_escape_string($dataln);
                $ReceivedLineArr =array();
                $ReceivedLineArr = explode("/",$ReceivedLine);
                $ReceivedLineResult = $ReceivedLineArr[0];
                
                
                
                if($debugON_MAT=="1" ){
                    $debugTXT = "PrintMATprotocol mycommand: $mycommand    Received:$ReceivedLine  ReceivedLineResult:$ReceivedLineResult";
                    $debugTXT = $conn->real_escape_string($debugTXT);
                    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                    $conn->query($debugSQL);
                }
               
                
                //If Prosorini Apodeixi   *****************************************************
                if ($currProtocolCommand=="3" && $currProtocolSubCommand=="S"){
                    $ecrLineId = "0";
                    $ecrLineId = $ReceivedLineArr[3];
                    $parLineId="0";
                    $OrderLineId="0";
                    $isLineExtra="0";
                    $conOlRemarksId="0";
                    $sql300 = "SELECT t1.id, t2.id AS parlinesId, t3.id AS orderlinesId ,
                              t2.isextra, t2.fk_con_olremarks
                          FROM prjobsMATlines t1 LEFT JOIN parlines t2 ON t1.fk_parlines=t2.id LEFT JOIN orderlines t3 ON t2.fk_orderlines=t3.id
                        WHERE  t1.id=$currPrjobLineId";
                    $rs300 = $conn->query($sql300);
                    while ($row300 = $rs300->fetch_array(MYSQLI_NUM)) {
                        $parLineId = $row300[1];
                        $OrderLineId = $row300[2];
                        $isLineExtra = $row300[3];
                        $conOlRemarksId = $row300[4];
                    }
                    $rs300->free();
                    
                    $sql310 = "UPDATE parlines SET ecrid='$ecrLineId' WHERE id=$parLineId";
                    $conn->query($sql310);
                    
                    if($isLineExtra=="0"){
                        $sql312 = "UPDATE orderlines SET ecrid='$ecrLineId' WHERE id=$OrderLineId";
                        $conn->query($sql312);
                    }else{
                        $sql312 = "UPDATE con_ol_remarks SET ecrid='$ecrLineId' WHERE id=$conOlRemarksId";
                        $conn->query($sql312);
                    }
                } //END If Prosorini Apodeixi  **********************************************************
                
 
                
                if($ReceivedLineResult!="00"){
                    $currPrintErrorCounter += 1;
                }
                
            }//end for i  prontjoblines
            
            
            
           
            if($currPrintErrorCounter>0){
                $sql550 = "UPDATE prjobsMAT SET stage=0,sent=1,done=0,retries=retries+1, remarks=CONCAT(remarks,' # ' ,'$currPrintErrorCounter') WHERE id=$currPrintJobId";
                $conn->query($sql550);
                $sql551 = "UPDATE parastatika SET ecrok=0 WHERE id=$currParastatikoId";
                $conn->query($sql551);
            }else{
                $sql550 = "UPDATE prjobsMAT SET stage=9,sent=1,done=1,retries=retries+1, remarks=CONCAT(remarks,' # ' ,'$currPrintErrorCounter') WHERE id=$currPrintJobId";
                $conn->query($sql550);
                $sql551 = "UPDATE parastatika SET ecrok=1 WHERE id=$currParastatikoId";
                $conn->query($sql551);
                
            }

          
       
            usleep(500000);
            
            //$sql501 = "UPDATE appflags SET `val`='0' WHERE `param`='MATprintjobON'  ";
            //$conn->query($sql501);
 
        
    }//End For $pr.
    usleep(500000);
  
}else{
    error_log("MAT_ECR_NOT_READY___parastId: $inParId  okToGo=0");
    $debugTXT = "MAT_ECR_NOT_READY___parastId: $inParId  okToGo=0";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
    $currPrintErrorCounter = 0;
}

//END if($okToGo=="1")


//xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx





























//AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAaaaaa
//CHECK ALL TABLES----

if(5==4){
    $RSystemTablesArr = array();
    $sql700 = "SELECT id, LEFT(`name`,20)  AS tblName, tamnum FROM `tables` WHERE id>3 AND isactive=1 ORDER BY id;";
    $rs700 = $conn->query($sql700);
    while ($row700 = $rs700->fetch_array(MYSQLI_NUM)) {
        array_push($RSystemTablesArr,$row700);
    }
    $rs700->free();
    
    $RSystemTablesArrSize = sizeof($RSystemTablesArr);
    for ($tbl=0; $tbl< $RSystemTablesArrSize; $tbl++){
        $currTableId =  $RSystemTablesArr[$tbl][0];
        $currTableRealName =  $RSystemTablesArr[$tbl][2];
        $currTableECRnum =  $RSystemTablesArr[$tbl][3];
        
        
        
        
        
    }//end for tbl
    
    
    
    
    
    
    
    
    
    
}
//AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA










socket_close($socket);


$conn->close();







/*
 $MinECRtblNum = "1";
 $MaxECRtblNum = "299";
 $sql800 = "SELECT COUNT(id),MIN(tamnum),MAX(tamnum) FROM `tables` WHERE isactive=1 AND id>3 ";
 $rs800 = $conn->query($sql800);
 while ($row800 = $rs800->fetch_array(MYSQLI_NUM)) {
 $MinECRtblNum = $row800[1];
 $MaxECRtblNum = $row800[2];
 }
 $rs800->free();
 
 
 IF($MinECRtblNum<1){$MinECRtblNum="1";}
 IF($MaxECRtblNum>299){$MaxECRtblNum="299";}
 */







/*

//Get if Table Is Closed
$mycommand = "&/12/$currTableECRnum//////////////";
$mycommand =   iconv("UTF-8", "CP1253", $mycommand);
socket_write($socket, $mycommand);
$data = socket_read($socket, 1024);
$Received= $conn->real_escape_string($data);
$ReceivedArr =array();
$ReceivedArr = explode("/",$Received);

if($debugON_MAT=="1" ){
$debugTXT = "PrintMATprotocol mycommand: $mycommand    Received:$Received   ReceivedArr:".json_encode($ReceivedArr);
$debugTXT = $conn->real_escape_string($debugTXT);
$debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
$conn->query($debugSQL);
}




//Get Table Totals
$mycommand = "&/13/$currTableECRnum/$currTableECRnum/////////////";
$mycommand =   iconv("UTF-8", "CP1253", $mycommand);
socket_write($socket, $mycommand);
$data = socket_read($socket, 1024);
$Received= $conn->real_escape_string($data);
$ReceivedArr =array();
$ReceivedArr = explode("/",$Received);

if($debugON_MAT=="1" ){
$debugTXT = "PrintMATprotocol mycommand: $mycommand    Received:$Received   ReceivedArr:".json_encode($ReceivedArr);
$debugTXT = $conn->real_escape_string($debugTXT);
$debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
$conn->query($debugSQL);
}




//-----------------------------------------------------------------------------


//Get Detailed Report Of table items
$mycommand = "&/11/$currTableECRnum//0/1//1/////////";
$mycommand =   iconv("UTF-8", "CP1253", $mycommand);
socket_write($socket, $mycommand);
$data = socket_read($socket, 1024);
$Received= $conn->real_escape_string($data);
$ReceivedArr =array();
$ReceivedArr = explode("/",$Received);

if($debugON_MAT=="1" ){
$debugTXT = "PrintMATprotocol mycommand: $mycommand    Received:$Received   ReceivedArr:".json_encode($ReceivedArr);
$debugTXT = $conn->real_escape_string($debugTXT);
$debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
$conn->query($debugSQL);
}


*/















$_SESSION['data']   = array();
$_SESSION['data']['Command'] = "NONE";
$_SESSION['data']['FromTableId'] = "0";
$_SESSION['data']['ToTableId'] = "0";
$_SESSION['data']['FromTableNum'] = "0";
$_SESSION['data']['ToTableNum'] = "0";
$_SESSION['data']['FromEcrParId'] = "0";
$_SESSION['data']['ToEcrParId'] = "0";

















//@@@@@@@@@@@@@@@@@@@  STEP 2  CHECK FOR Previous Unsent Parastatika @@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@@
// New Version DO NOT CHECK FOR PREV PARASTATIKA!!!!!!  THERE ARE PROBLEMS OF REPRINTING!!!!



/*
 if($okToGo=="1"){
 //check For previous unsent Parastatika To ECR For this account
 $DoPrintparastIds = array("0");
 $currParDttm = "2000-01-01 00:00:01";
 $sql50 = "SELECT id,dttm,fk_accounts FROM parastatika WHERE id=$inParId";
 $rs50 = $conn->query($sql50);
 while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
 $currParAccId =  $row50[2];
 $currParDttm =  $row50[1];
 }
 $rs50->free();
 
 $sql52 = "SELECT id,dttm FROM parastatika WHERE fk_accounts='$currParAccId'  AND ecrok=0  AND id<$inParId  ORDER BY dttm,id";
 $rs52 = $conn->query($sql52);
 while ($row52 = $rs52->fetch_array(MYSQLI_NUM)) {
 array_push($DoPrintparastIds, $row52[0]);
 }
 $rs52->free();
 $DoPrintparastIdsSTR = implode (",", $DoPrintparastIds);
 
 $DoPrJobsMATrecords = array();
 $sql54 = "SELECT id,dttm,isFirstTemp,fk_parastatika FROM prjobsMAT WHERE fk_parastatika IN ($DoPrintparastIdsSTR) AND `done`=0 ORDER BY id ASC";
 
 $rs54 = $conn->query($sql54);
 while ($row54 = $rs54->fetch_array(MYSQLI_NUM)) {
 array_push($DoPrJobsMATrecords, $row54);
 }
 $rs54->free();
 
 $DoPrJobsMATrecordsSize = sizeof($DoPrJobsMATrecords);
 
 if($DoPrJobsMATrecordsSize>1){
 if($debugON_MAT=="1" ){
 //$conn->query("DELETE FROM `temp`");
 $debugTXT = "PrintMATprotocol php   PREVIOUS PARASTATIKA FOUND!!!!      ";
 $debugTXT = $conn->real_escape_string($debugTXT);
 $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
 $conn->query($debugSQL);
 }
 }
 
 
 
 for ($pr=0; $pr< $DoPrJobsMATrecordsSize; $pr++){
 usleep(500000);
 $currPrintErrorCounter = 0;
 
 $currPrintJobId = $DoPrJobsMATrecords[$pr][0];
 $currIsFirstTemp = $DoPrJobsMATrecords[$pr][2];
 $currParastatikoId = $DoPrJobsMATrecords[$pr][3];
 
 
 
 
 //****CHECK IF FIRST TEMP THAT TABLE IS CLOSED IN ECR, IF NOT, CLOSE CASH******
 if($currIsFirstTemp=="1"){
 //Get TableStatus
 $mycommand = "&/12/$currTableECRnum//////////////";
 $mycommand =   iconv("UTF-8", "CP1253", $mycommand);
 socket_write($socket, $mycommand);
 $data = socket_read($socket, 1024);
 $Received= $conn->real_escape_string($data);
 $ReceivedArr =array();
 $ReceivedArr = explode("/",$Received);
 
 $myECRTableStatus = $ReceivedArr[0];
 $myTableTotal = $ReceivedArr[3];
 if($myECRTableStatus!="00" && $myTableTotal>0){
 //Close NotClosedTable  in order to start a new logariasmo on ecr
 $mycommand = "&/1/$currTableECRnum//0////////////";
 $mycommand =   iconv("UTF-8", "CP1253", $mycommand);
 socket_write($socket, $mycommand);
 $data = socket_read($socket, 1024);
 $Received= $conn->real_escape_string($data);
 $ReceivedArr =array();
 $ReceivedArr = explode("/",$Received);
 
 $mycommand = "&/3/$currTableECRnum//0/1///////$myTableTotal////";
 $mycommand =   iconv("UTF-8", "CP1253", $mycommand);
 socket_write($socket, $mycommand);
 $data = socket_read($socket, 1024);
 $Received= $conn->real_escape_string($data);
 $ReceivedArr =array();
 $ReceivedArr = explode("/",$Received);
 usleep(500000);
 }//end  if($myECRTableStatus!="00" && $myTableTotal>0){
 }//END  if($currIsFirstTemp=="1"){
 
 
 
 $ecrPrintLinesArr = array();
 $sql520 = "SELECT id,prbody  FROM prjobsMATlines WHERE fk_prjobsMAT=$currPrintJobId  ORDER BY id";
 $rs520 = $conn->query($sql520);
 while ($row520 = $rs520->fetch_array(MYSQLI_NUM)) {
 array_push($ecrPrintLinesArr, $row520);
 }
 $rs520->free();
 
 $ecrPrintLinesArrSize = sizeof($ecrPrintLinesArr);
 for ($i=0; $i< $ecrPrintLinesArrSize; $i++){
 $currPrjobLineId = $ecrPrintLinesArr[$i][0];
 $currEcrLineBody = $ecrPrintLinesArr[$i][1];
 
 
 $currProtocoloCommandArr = array();
 $currProtocoloCommandArr  = explode("/",$currEcrLineBody);
 $currProtocolCommand = $currProtocoloCommandArr[0];
 $currProtocolSubCommand = $currProtocoloCommandArr[1];
 
 
 $mycommand = chr(24);   //CAN  CANCEL
 $mycommand =   iconv("UTF-8", "CP1253", $mycommand);
 socket_write($socket, $mycommand);
 $data = socket_read($socket, 1024);
 $Received= $conn->real_escape_string($data);
 
 $mycommand =   iconv("UTF-8", "CP1253", $currEcrLineBody);
 socket_write($socket, $mycommand);
 $dataln = socket_read($socket, 1024);
 $ReceivedLine= $conn->real_escape_string($dataln);
 $ReceivedLineArr =array();
 $ReceivedLineArr = explode("/",$ReceivedLine);
 $ReceivedLineResult = $ReceivedLineArr[0];
 
 
 //If Prosorini Apodeixi   *****************************************************
 if ($currProtocolCommand=="3" && $currProtocolSubCommand=="S"){
 $ecrLineId = "0";
 $ecrLineId = $ReceivedLineArr[3];
 $parLineId="0";
 $OrderLineId="0";
 $isLineExtra="0";
 $conOlRemarksId="0";
 $sql300 = "SELECT t1.id, t2.id AS parlinesId, t3.id AS orderlinesId ,
 t2.isextra, t2.fk_con_olremarks
 FROM prjobsMATlines t1 LEFT JOIN parlines t2 ON t1.fk_parlines=t2.id LEFT JOIN orderlines t3 ON t2.fk_orderlines=t3.id
 WHERE  t1.id=$currPrjobLineId";
 $rs300 = $conn->query($sql300);
 while ($row300 = $rs300->fetch_array(MYSQLI_NUM)) {
 $parLineId = $row300[1];
 $OrderLineId = $row300[2];
 $isLineExtra = $row300[3];
 $conOlRemarksId = $row300[4];
 }
 $rs300->free();
 
 $sql310 = "UPDATE parlines SET ecrid='$ecrLineId' WHERE id=$parLineId";
 $conn->query($sql310);
 
 if($isLineExtra=="0"){
 $sql312 = "UPDATE orderlines SET ecrid='$ecrLineId' WHERE id=$OrderLineId";
 $conn->query($sql312);
 }else{
 $sql312 = "UPDATE con_ol_remarks SET ecrid='$ecrLineId' WHERE id=$conOlRemarksId";
 $conn->query($sql312);
 }
 } //END If Prosorini Apodeixi  **********************************************************
 
 
 
 if($ReceivedLineResult!="00"){
 $currPrintErrorCounter += 1;
 }
 
 }//end for i  prontjoblines
 
 
 
 
 
 
 
 if($currPrintErrorCounter>0){
 $sql550 = "UPDATE prjobsMAT SET stage=0,sent=1,done=0,retries=retries+1, remarks=CONCAT(remarks,' # ' ,'$currPrintErrorCounter') WHERE id=$currPrintJobId";
 $conn->query($sql550);
 $sql551 = "UPDATE parastatika SET ecrok=0 WHERE id=$currParastatikoId";
 $conn->query($sql551);
 }else{
 $sql550 = "UPDATE prjobsMAT SET stage=9,sent=1,done=1,retries=retries+1, remarks=CONCAT(remarks,' # ' ,'$currPrintErrorCounter') WHERE id=$currPrintJobId";
 $conn->query($sql550);
 $sql551 = "UPDATE parastatika SET ecrok=1 WHERE id=$currParastatikoId";
 $conn->query($sql551);
 
 }
 
 usleep(500000);
 
 //$sql501 = "UPDATE appflags SET `val`='0' WHERE `param`='MATprintjobON'  ";
 //$conn->query($sql501);
 
 
 }//End For $pr.
 usleep(500000);
 
 
 }//End if($okToGo=="1"){
 
 
 
 
 
 if($debugON_MAT=="1" ){
 $debugTXT = "PrintMATprotocol php  END CHECKING PREVIOUS PARASTATIKA  ";
 $debugTXT = $conn->real_escape_string($debugTXT);
 $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
 $conn->query($debugSQL);
 }
 
 */











?>