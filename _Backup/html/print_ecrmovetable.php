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



$debugONsqlMvTbl = "0";



$FromTableId = "0";
$ToTableId = "0";
$ToParId = "0";
$OldAccId = "0";


$inArr = array();



try {
    $FromTableId = $argv[1];
    $ToTableId = $argv[2];
    $ToParId = $argv[3];
    $OldAccId = $argv[4];
    
} catch (Exception $e) {
    //DO NOTHING
}



if($FromTableId=='' || $FromTableId=="NONE" || $FromTableId<1){
    $FromTableId = "0";
}

if($ToTableId=='' || $ToTableId=="NONE" || $ToTableId<1){
    $ToTableId = "0";
}





$CurrIsTameiaki = "1";




$DB_ARRAY = getGlobalDbSettings();
$DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
$conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
if ($conn->connect_error) {
    trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
}
$sql1 = "SET NAMES 'utf8'";
$conn->query($sql1);



if($debugONsqlMvTbl=="1" ){
    $conn->query("DELETE FROM temp;");
    $debugTXT = "RS ECTprintMoveTable  Begin  ########    TBL: $FromTableId to $ToTableId    PAR new:    $ToParId   ######################## ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}



$FromTableEcrNum = "0";
$sql12 = "SELECT id,tamnum FROM `tables` WHERE id=$FromTableId";
$rs12 = $conn->query($sql12);
while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
    $FromTableEcrNum=$row12[1];
}
$rs12->free();




$ToTableEcrNum = "0";
$sql12 = "SELECT id,tamnum FROM `tables` WHERE id=$ToTableId";
$rs12 = $conn->query($sql12);
while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
    $ToTableEcrNum=$row12[1];
}
$rs12->free();



/*
$_SESSION['data']['FromTableNum'] = $FromTableEcrNum;
$_SESSION['data']['ToTableNum'] = $ToTableEcrNum;

$PrintParastatikoCommand="php PRPAR_MATPROTOCOL.php ".$inParId." > /dev/null &";
*/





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
$CurrParTableID = "1";
$directMyData="0";
$currParMark = "0";
$currParQurl = "NONE";
$CurrParTameiakiTableNum ="1";

$sql15="SELECT t2.id, t3.id, t1.`name`, t1.`parnum`, t1.dttm, t1.relevant, t1.fk_customers, t1.cust_name, t1.cust_prof, t1.cust_address, t1.cust_afm, t1.cust_doy,
               UPPER(t1.tblname), t1.waitername , t3.isinvoice,  t1.cust_city , t3.eafdssparcode ,t2.seirastr  , t1.postid , t3.salesjournal,
               t4.isECR , t4.id, t4.`name`  , t1.fk_accounts , t2.directmydata  , t1.mydatamark  , IFNULL(t1.mydataqurl,'NONE') AS mydataQurl ,
               t1.fk_tables AS parTableId
               FROM (parastatika t1 LEFT JOIN parseires t2 ON  t1.fk_parseires=t2.id ) LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id LEFT JOIN pargroups t4 ON t2.fk_pargroups=t4.id
               WHERE t1.id=$ToParId AND t1.id>1";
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
    $directMyData  =  $row15[24];
    $currParMark =  $row15[25];
    // if($currParMark=="0"){$currParMark = "Απώλεια Διασύνδεσης";}
    $currParQurl =  $row15[26];
    $CurrParTableID=  $row15[27];
}
$rs15->free();





/*
if($debugONsqlMvTbl=="1" ){
    $debugTXT = "PRINTEcrMoveTable   directMyData:$directMyData   currParMark:$currParMark  currParQurl:$currParQurl  ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}

*/




$printerId="1";
$printerTypeId="1";
$address = "0.0.0.0";
$port = "9100";
$sql40 = "SELECT t1.id, t2.`name` ,t2.ip,t2.port, t2.fk_printertypes, t2.id 
                FROM con_parastprinters t1 LEFT JOIN printers t2 ON (t1.fk_printers = t2.id)
                WHERE t1.fk_parseires='$currParSeiraId' AND t1.fk_posts='$CurrParPostId' AND t2.isactive=1;";

$rs40 = $conn->query($sql40);
while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
    $address = $row40[2];
    $port =$row40[3];
    $printerTypeId = $row40[4];
    $printerId = $row40[5];
}
$rs40->free();


/*

if( $debugONsqlMvTbl == "1"){
    $debugTXT = "PRINT_ECRMOVETABLE  printerId: $printerId  printerTypeId:$printerTypeId  CurrIsTameiaki:$CurrIsTameiaki   CurrParGroupNAME:$CurrParGroupNAME ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}
*/
$newStr4 = "";




$ecrIdsArr = array();



if($OldAccId!="0"){
    $sql100 = "SELECT id,price,ecrid FROM orderlines WHERE stage=7 AND  ecrid>0 AND
        fk_orders IN (SELECT id FROM orders WHERE fk_accounts='$OldAccId' )";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        array_push($ecrIdsArr, $row100[2]);
    }
    $rs100->free();
    
    $sql110 = "SELECT id,price,ecrid FROM con_ol_remarks WHERE ecrid>0 AND
            fk_orderlines IN (
            SELECT id FROM orderlines WHERE stage=7 AND  ecrid>0 AND
              fk_orders IN (SELECT id FROM orders WHERE fk_accounts='$OldAccId' )
            )";
    $rs110 = $conn->query($sql110);
    while ($row110 = $rs110->fetch_array(MYSQLI_NUM)) {
        array_push($ecrIdsArr, $row110);
    }
    $rs110->free();
}else {
    $sql100 = "SELECT id,ecrid FROM parlines WHERE fk_parastatika=$ToParId AND iscanceled=0 ";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        array_push($ecrIdsArr, $row100[1]);
    }
    $rs100->free();
}










if($debugONsqlMvTbl=="1" ){
    $debugTXT = "RSF PRINTecrMoveTable   CurrIsTameiaki:$CurrIsTameiaki    printerTypeId:$printerTypeId ----------  ";
    $debugTXT = $conn->real_escape_string($debugTXT);
    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
    $conn->query($debugSQL);
}


//###########################################################################################################
//################################ TAMEIAKH RBS  ΕΣΤΙΑΣΗΣ                             #######################
//###########################################################################################################




if($CurrIsTameiaki=="1" && $printerTypeId=="21"){
    
    /*
    if($debugONsqlMvTbl=="1" ){
        $debugTXT = "RSF PRINTecrMoveTable RBS ESTIASHS  currParTypeId:$currParTypeId +++++++++++++++++++++  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    */
    
    $currDttm = getCurrentMysqlDateTime();
    $printJobId="0";
    $sql20 = "INSERT INTO prjobsMAT (dttm,fk_parastatika,fk_printers) VALUES ('$currDttm','$ToParId','$printerId')";

    if($debugONsqlMvTbl=="1" ){
        $debugTXT = "PRINTecrMoveTable php   sql20:$sql20  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    $conn->query($sql20);
    $printJobId = $conn->insert_id;
    
    
    
    
    
    
    
    
    
    $currCommand = "&/4/$FromTableEcrNum/$ToTableEcrNum/1/1///////////";
    $sql310 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,sent,done,retries,prbody,remarks)
                VALUES ('$printJobId','0','0','0','$currCommand','') ";
    $conn->query($sql310);
    
    
    $currCommand = "&/8/$FromTableEcrNum//////////////";
    $sql310 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,sent,done,retries,prbody,remarks)
                VALUES ('$printJobId','0','0','0','$currCommand','') ";
    $conn->query($sql310);
    
    
    $ecrIdsArrSize = sizeof($ecrIdsArr);
    for ($i=0; $i< $ecrIdsArrSize; $i++){
        $currEcrId = $ecrIdsArr[$i];
        $currCommand = "&/9/$FromTableEcrNum/$ToTableEcrNum/$currEcrId////////////";
        $sql310 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,sent,done,retries,prbody,remarks)
                VALUES ('$printJobId','0','0','0','$currCommand','') ";
        $conn->query($sql310);   
    }
    
    
    
    
    $currCommand = "&/9/$FromTableEcrNum/$ToTableEcrNum/0////////////";
    $sql240 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,sent,done,retries,prbody,remarks)
                    VALUES ('$printJobId','0','0','0','$currCommand','') ";
    $conn->query($sql240);
    
    
    $currCommand = "&/11/$ToTableEcrNum//0/1//1/////////";
    $sql240 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,sent,done,retries,prbody,remarks)
                    VALUES ('$printJobId','0','0','0','$currCommand','') ";
    $conn->query($sql240);
    
    
    
    
    
    /*
    $currCommand = "&/11/$ToTableEcrNum//1/1//1/////////";
    $sql240 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,sent,done,retries,prbody,remarks)
                    VALUES ('$printJobId','0','0','0','$currCommand','') ";
    $conn->query($sql240);
    */
    
    
    //XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX

    
    
    
    $socket = socket_create(AF_INET, SOCK_STREAM, 0);
    socket_connect($socket, $address, $port);
    
    
    $okToGo = "1";
    $RetryCounter = 0;
    do{
        $mycommand = chr(24);   //CAN  CANCEL
        $mycommand =   iconv("UTF-8", "CP1253", $mycommand);
        socket_write($socket, $mycommand);
        $data = socket_read($socket, 1024);
        $Received= $conn->real_escape_string($data);
        $ReceivedArr =array();
        $ReceivedArr = explode("/",$Received);
        if($ReceivedArr[0]!="05"){ $okToGo = "0";  }
        
        $mycommand = chr(5);
        $mycommand =   iconv("UTF-8", "CP1253", $mycommand);
        socket_write($socket, $mycommand);
        $data = socket_read($socket, 1024);
        $Received= $conn->real_escape_string($data);
        $ReceivedArr =array();
        $ReceivedArr = explode("/",$Received);
        if($ReceivedArr[0]!="05"){ $okToGo = "0";  }
        
        sleep(2);
        $RetryCounter += 1;
    }while($RetryCounter<30 && $okToGo == "0");
    
    
    
    
    
    $ecrPrintLinesArr = array();
    $sql520 = "SELECT id,prbody,fk_parlines  FROM prjobsMATlines WHERE fk_prjobsMAT=$printJobId  ORDER BY id";
    
    
    if($debugONsqlMvTbl=="1" ){
        $debugTXT = "RSF PRINTecrMoveTable   sql520:$sql520    ";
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
        $currParLineId = $ecrPrintLinesArr[$i][2];
        
        
        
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
        
        
        /*
        if($debugONsqlMvTbl=="1" ){
            $debugTXT = "PrintMATprotocol mycommand: $mycommand    Received:$ReceivedLine  ReceivedLineResult:$ReceivedLineResult";
            $debugTXT = $conn->real_escape_string($debugTXT);
            $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
            $conn->query($debugSQL);
        }
        */
        
        $sql520 = "UPDATE prjobsMATlines SET sent=1,done=1,retries=retries+1, remarks=CONCAT(remarks,' # ' ,'$ReceivedLine') WHERE id=$currPrjobLineId";
        if($ReceivedLineResult!="00"){
            $sql520 = "UPDATE prjobsMATlines SET sent=1,done=0,retries=retries+1, remarks=CONCAT(remarks,' # ' ,'$ReceivedLine') WHERE id=$currPrjobLineId";
        }
        $conn->query($sql520);
        
        
        /*
        if($debugONsqlMvTbl=="1" ){
            $debugTXT = "PrintMATprotocol MOVETBL currProtocolCommand:$currProtocolCommand     currProtocolSubCommand:$currProtocolSubCommand   ";
            $debugTXT = $conn->real_escape_string($debugTXT);
            $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
            $conn->query($debugSQL);
        }
        */
        
        //ANALYSE REPLY AND EXTRACT NEW ecrLINE IDs
        if ($currProtocolCommand=="&" && $currProtocolSubCommand=="11"){
            $itemLinesReplyArr = array();
            $ReceivedLineArrSize = sizeof($ReceivedLineArr);
            for ($i=0; $i< $ReceivedLineArrSize; $i++){
                $ReceivedLineArrCurrRecordWin1253 = $ReceivedLineArr[$i];
                $ReceivedLineArrCurrRecord = iconv("Windows-1253", "UTF-8//IGNORE", $ReceivedLineArrCurrRecordWin1253);
                
                if($debugONsqlMvTbl=="1" ){
                    $debugTXT = "PrintMATprotocol MOVETBL ReceivedLineArrCurrRecord:$ReceivedLineArrCurrRecord";
                    $debugTXT = $conn->real_escape_string($debugTXT);
                    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                    $conn->query($debugSQL);
                }
                
                if(strpos($ReceivedLineArrCurrRecord, "|") && !strpos($ReceivedLineArrCurrRecord, "||")  ){
                    array_push($itemLinesReplyArr, $ReceivedLineArrCurrRecord);
                }
            }
            
            /*
            if($debugONsqlMvTbl=="1" ){
                $debugTXT = "PrintMATprotocol MOVETBL itemLinesReplyArr:".json_encode($itemLinesReplyArr);
                $debugTXT = $conn->real_escape_string($debugTXT);
                $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                $conn->query($debugSQL);
            }
            */
            
            
            $newParLinesArr = array();
            $newParLinesUsedIdsArr = array("0");
            $newParLinesUsedArrIndexes = array();
            $sql550 = "SELECT id,  UPPER(LEFT(itemname,20)) AS itemName,qty,price,fk_orderlines,fk_con_olremarks FROM parlines WHERE fk_parastatika=$ToParId AND fk_parastatika>1";
            $rs550 = $conn->query($sql550);
            while ($row550 = $rs550->fetch_array(MYSQLI_NUM)) {
                array_push($newParLinesArr, $row550);
            }
            $rs550->free();
            $newParLinesArrSize = sizeof($newParLinesArr);
            
            

            
            $itemLinesReplyArrSize = sizeof($itemLinesReplyArr);
            if($itemLinesReplyArrSize>200){$itemLinesReplyArrSize=200;}
            for ($r=0; $r< $itemLinesReplyArrSize; $r++){
                $currItemDescription = "NONE";
                $currItemQty =  "0";
                $currItemPrice =  "0";
                $currItemLineID = "0";
                //--------------------------------
                $currItemRecorsArr  = array();
                $currItemRecorsArr = explode("|",$itemLinesReplyArr[$r]);
                $currItemDescription = $currItemRecorsArr[5];
                $currItemQty =   $currItemRecorsArr[3];
                $currItemPrice =  $currItemRecorsArr[4];
                $currItemLineID = $currItemRecorsArr[6];  
                
                
                /*
                $currItemIdOrderArr =  array();
                $currItemIdOrderArr = explode("/",$currItemRecorsArr[5]);
                $currItemLineID = $currItemIdOrderArr[0]; 
                */ 
                //---------------------------------
                /*
                if($debugONsqlMvTbl=="1" ){
                    
                    $debugTXT = "PrintMATprotocol MOVETBL ECR_NEWTEMPRECEIPTLINE: ".$itemLinesReplyArr[$r];
                    $debugTXT = $conn->real_escape_string($debugTXT);
                    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                    $conn->query($debugSQL);
                    
                    
                    $debugTXT = "PrintMATprotocol MOVETBL ECR_NEWTEMPRECEIPTLINE: ".json_encode($currItemRecorsArr);
                    $debugTXT = $conn->real_escape_string($debugTXT);
                    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                    $conn->query($debugSQL);
                    
                    
                    $debugTXT = "PrintMATprotocol MOVETBL FROM_ECR_NEWTEMPRECEIPTLINE: descr:$currItemDescription  qty:$currItemQty   price:$currItemPrice   id:$currItemLineID  ###########";
                    $debugTXT = $conn->real_escape_string($debugTXT);
                    $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                    $conn->query($debugSQL);
                }
                */
                
                
                for ($p=0; $p< $newParLinesArrSize; $p++){
                    $plItemId = $newParLinesArr[$p][0];
                    $plItemDescription = $newParLinesArr[$p][1];
                    $plItemQty = $newParLinesArr[$p][2];
                    $plItemPrice = $newParLinesArr[$p][3];
                    $plItemFkOL = $newParLinesArr[$p][4];
                    $plItemFk_ConOlRemarks = $newParLinesArr[$p][5];
                    $okToConnect=1;
                    
                    

                    
                    
                    
                    if($plItemDescription!=$currItemDescription){ $okToConnect=0;}
                    if($plItemQty!=$currItemQty){ $okToConnect=0;}
                    if($plItemPrice!=$currItemPrice){ $okToConnect=0;}
                    if(in_array($p, $newParLinesUsedArrIndexes) ){ $okToConnect=0;}
                    
                    if($debugONsqlMvTbl=="1" ){
                        $debugTXT = "COMPARE TO: $plItemDescription  $plItemQty   $plItemPrice   $currItemLineID  OK: $okToConnect   Indx: $p ###########";
                        $debugTXT = $conn->real_escape_string($debugTXT);
                        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                        $conn->query($debugSQL);
                    }
                    
                    
                    
                    if($okToConnect==1){
                        array_push($newParLinesUsedArrIndexes, $p);
                        $sql600 = "UPDATE parlines SET ecrid='$currItemLineID' WHERE id=$plItemId";
                        $conn->query($sql600);
                        
                        $sql620 = "UPDATE orderlines SET ecrid='$currItemLineID' WHERE id=$plItemFkOL";
                        if($plItemFk_ConOlRemarks>0){
                            $sql620 = "UPDATE con_ol_remarks SET ecrid='$currItemLineID' WHERE id=$plItemFk_ConOlRemarks";
                        }
                        $conn->query($sql620);
                        
                    }//end  if($okToConnect==1){
                    
                    
                    
                }//end for p
                
                
            }// end for r
            
            
            
        }//end if ($currProtocolCommand=="&" && $currProtocolSubCommand=="11"){

        usleep(500000);
    }//END FOR I
    
    
  
 
    
    socket_close($socket);
    
    
    
    
    
}//end if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΣΥΝΔ.ΤΑΜ.INFOCARINA"){



































if($CurrIsTameiaki=="1" && $printerTypeId=="21ALLTABLE"){
    
    if($debugONsqlMvTbl=="1" ){
        $debugTXT = "RSF PRINTecrMoveTable RBS ESTIASHS  currParTypeId:$currParTypeId +++++++++++++++++++++  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $currDttm = getCurrentMysqlDateTime();
    $printJobId="0";
    $sql20 = "INSERT INTO prjobsMAT (dttm,fk_parastatika,fk_printers) VALUES ('$currDttm','$ToParId','$printerId')";
    
    if($debugONsqlMvTbl=="1" ){
        $debugTXT = "PRINTecrMoveTable php   sql20:$sql20  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    $conn->query($sql20);
    $printJobId = $conn->insert_id;
    
    
    $currCommand = "&/4/$FromTableEcrNum/$ToTableEcrNum/0/1///////////";
    $sql310 = "INSERT INTO prjobsMATlines (fk_prjobsMAT,sent,done,retries,prbody,remarks)
                VALUES ('$printJobId','0','0','0','$currCommand','') ";
    $conn->query($sql310);
    
    
    
    $socket = socket_create(AF_INET, SOCK_STREAM, 0);
    socket_connect($socket, $address, $port);
    
    
    
    $mycommand = chr(24);
    $mycommand =   iconv("UTF-8", "CP1253", $mycommand);
    socket_write($socket, $mycommand);
    $data = socket_read($socket, 1024);
    //$Received = checkInitPacketReply($data);
    $Received= $conn->real_escape_string($data);
    
    $sql500 = "UPDATE prjobsMAT SET remarks='$Received' WHERE id=$printJobId";
    $conn->query($sql500);
    
    
    $ecrCommandsArr = array();
    $sql510 = "SELECT id,prbody  FROM prjobsMATlines WHERE fk_prjobsMAT=$printJobId  ORDER BY id";
    $rs510 = $conn->query($sql510);
    while ($row510 = $rs510->fetch_array(MYSQLI_NUM)) {
        array_push($ecrCommandsArr, $row510);
    }
    $rs510->free();
    
    $ecrCommandsArrSize = sizeof($ecrCommandsArr);
    for ($i=0; $i< $ecrCommandsArrSize; $i++){
        $cullEcrLineId = $ecrCommandsArr[$i][0];
        $cullEcrLineBody = $ecrCommandsArr[$i][1];
        $mycommand =   iconv("UTF-8", "CP1253", $cullEcrLineBody);
        socket_write($socket, $mycommand);
        $data = socket_read($socket, 1024);
        $Received= $conn->real_escape_string($data);
        $sql520 = "UPDATE prjobsMATlines SET remarks='$Received' WHERE id=$cullEcrLineId";
        $conn->query($sql520);
        
    }
    
    
    
    socket_close($socket);
    
    
    
    
        
}//end if($CurrIsTameiaki=="1" && $CurrParGroupNAME=="ΣΥΝΔ.ΤΑΜ.INFOCARINA"){










$conn->close();







//==========================================================================================================


/*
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

    */
    
    






?>