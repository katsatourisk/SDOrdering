<?php





//####################################################################################################
//####################################################################################################
//####################################################################################################
//####################################################################################################
//####################################################################################################
//####################################################################################################
//####################################################################################################
//####################################################################################################
//####################################################################################################
//####################################################################################################
//####################################################################################################
//####################################################################################################
//####################################################################################################



function GoMakePistAkyrOnOpenAccounts($inAccountId, $InOrdId, $inOLidsArray, $inStage="9", $inRemarks=""){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $DebugOnAkyrOpAcc="1";
    
    
    $IsIssuedToTameiaki = "0";
     
    $inAccountId = $conn->real_escape_string($inAccountId );
    $InOrdId = $conn->real_escape_string($InOrdId );
    
    $currOrderTblID = "1";
    
    $inRemarks= $conn->real_escape_string($inRemarks);
    
    $askedJobType = "doNothing";
    $sizeOfOLArr = sizeof($inOLidsArray);
    if( sizeof($inOLidsArray)>0 && $inAccountId=="-1" && $InOrdId=="-1"){   $askedJobType = "doOLArray";  }
    if($InOrdId!="-1"){ $askedJobType = "doOrder";}
    if($inAccountId!="-1"){ $askedJobType = "doAccount";}
    
    
    $currParGroup = "0";
    
    if($DebugOnAkyrOpAcc=="1"){
        $debugTXT = "RSF GoMakePistAkyrOnOpenAccounts ####################################  BEGIN"   ;
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
        
        
        $debugTXT = "inAccountId:$inAccountId  InOrdId:$InOrdId  currParGroup:$currParGroup    askedJobType: $askedJobType inStage:$inStage  sizeOfOLArr:$sizeOfOLArr";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $PAPASTATIKA_PER_USER = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PAPASTATIKA_PER_USER';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAPASTATIKA_PER_USER = $row100[1];     }
    $rs100->free();
    
    
    $inOLArraySTR = implode(",", $inOLidsArray);
    $ParLinesIdsArr = array();
   
    
    //$ParLinesIdsArr = array("-1");
    $sql10 = "SELECT id,fk_parastatika  FROM parlines WHERE fk_orderlines IN ($inOLArraySTR)";
    
     if($DebugOnAkyrOpAcc=="1"){
     $myDebugData = "GoMakePistAkyrOnOpenAccounts sql10 ".$conn->real_escape_string($sql10);
     $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
     $conn->query($mydebugsql);
     }
     
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($ParLinesIdsArr, $row10[0]);
    }
    $rs10->free();
    
    
    $ParIdsArr = array();
    $sql11 = "SELECT DISTINCT(fk_parastatika),'0'  FROM parlines WHERE fk_orderlines IN ($inOLArraySTR) AND iscanceled=0";
 
     if($DebugOnAkyrOpAcc=="1"){
     $myDebugData = "GoMakePistAkyrOnOpenAccounts sql11 ".$conn->real_escape_string($sql11);
     $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
     $conn->query($mydebugsql);
     }

    $rs11 = $conn->query($sql11);
    while ($row11 = $rs11->fetch_array(MYSQLI_NUM)) {
        array_push($ParIdsArr, $row11[0]);
    }
    $rs11->free();
    
    
    $ParLinesIdsArrSTR = implode(",", $ParLinesIdsArr);
    $ParIdsArrSTR = implode(",", $ParIdsArr);
    
   
    
    
    
    
    $InitParMARKsArr = array();
    
    $sql12 = "SELECT t1.id,  t2.fk_pargroups, t1.mydatamark 
               FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id
               WHERE t1.id IN ($ParIdsArrSTR)";
    
     if($DebugOnAkyrOpAcc=="1"){
     $myDebugData = "GoMakePistAkyrOnOpenAccounts sql12 ".$conn->real_escape_string($sql12);
     $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
     $conn->query($mydebugsql);
     }
     
    
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        $currParGroup = $row12[1];
        if($row12[2]!="0"){
            array_push($InitParMARKsArr, $row11[2]);
        }
      
        //array_push($ParIdsArr, $row12);
    }
    $rs12->free();
    
    
    $InitParMARKsArrSTR = implode(",", $InitParMARKsArr);
    
    
    if($DebugOnAkyrOpAcc=="1"){
        $debugTXT = "RSF GoMakePistAkyrOnOpenAccounts  ParIdsArrSTR:$ParIdsArrSTR    ParLinesIdsArrSTR:$ParLinesIdsArrSTR   currParGroup:$currParGroup";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $parSeiraId = "-1";
    $parNAME = "NO PARASTATIKO";
    $parnum = "0";
    $shortnamenum = "NONE";
    $isMyData ="0";
    $MyDataType ="0";
    $parSeiraName = "ΑΝΕΥ";
    $parEsodoExodo ="1";
    $PAROXOSID = "1";   //1  =NONE
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    $sql25 = "SELECT t1.id,LEFT(t1.`name`,44),t1.lastnum,t1.shortname , t2.mydata AS typeMyData , t2.mydatatype AS typeMyDataType ,
                t1.seirastr , t2.esex  ,  t3.opentables ,  t3.isECR
              FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id  LEFT JOIN pargroups t3 ON t1.fk_pargroups=t3.id
                WHERE t1.isactive=1 AND t2.isactive=1  AND t3.isactive=1 AND t2.isinvoice=0 AND t2.stage='$inStage' AND t1.fk_pargroups='$currParGroup'  ";
    $sql25 .= " ORDER BY t1.id LIMIT 1";
    
    
    if($DebugOnAkyrOpAcc=="1"){
        $myDebugData = "GoMakeParast sql25 ".$conn->real_escape_string($sql25);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    
    $parShortName = "...";
    $rs25 = $conn->query($sql25);
    while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
        $parSeiraId  = $row25[0];
        $parNAME = $row25[1];
        $parnum  = $row25[2];
        $parShortName = $row25[3];
        $isMyData = $row25[4];
        if($isMyData=="1"){$MyDataType=$row25[5];}
        $parSeiraName  = $row25[6];
        $parEsodoExodo = $row25[7];
        $isOpenTable = $row25[8];
        $IsIssuedToTameiaki = $row25[9];
        
    }
    $rs25->free();
    if($PAROXOSID>1){$isMyData ="0";}
    
    
    if($DebugOnAkyrOpAcc=="1"){
        $debugTXT = "RSF GoMakePistAkyrOnOpenAccounts parSeiraId:$parSeiraId    currStage:$inStage   custIsInvoice:$custIsInvoice";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    if( $PAPASTATIKA_PER_USER == "1" && $currOrderUserId!="-1" && $currParGroup!="99"){
        $sql10 = "SELECT t1.id, t1.`name`  FROM users t1 LEFT JOIN pargroups t2 ON t1.fk_pargroups=t2.id  WHERE t1.id='$currOrderUserId' "  ;
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {    $currParGroup = $row10[2];     }
        $rs10->free();
    }
    
    
    
    if($currParGroup=="0" && $PAPASTATIKA_PER_USER == "0"){
        $sql10 = "SELECT id,`name`,fk_pargroups FROM posts WHERE id='$curPostId' ";
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {    $currParGroup = $row10[2];     }
        $rs10->free();
    }
    
    
    
    
    $currOrderWaiter="...";
    $sql06 = "SELECT id,`name` FROM waiters WHERE id='$currWaiterId'";
    $rs06 = $conn->query($sql06);
    while ($row06 = $rs06->fetch_array(MYSQLI_NUM)) {
        $currOrderWaiter = $row06[1];
    }
    $rs06->free();
    
    
    
    
    
    
    $custName ="ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ";
    $custIsInvoice="0";
    $custAFM ="000000000";
    $custDOY ="NONE";
    $custprof="ΙΔΙΩΤΗΣ";
    $custaddress="NONE";
    $relevantIds = "-1";
    $relorderids = "-1,".$InOrdId;
    $custCity ="";
    if($askedJobType == "doOLArray"){ $relevantIds = "-1,".implode(",", $inOLidsArray);}
    $accIds =  "-1,".$currAccountId ;
    $custaddressNum="0";
    $custCountry = "GR";
    $custBranch="0";
    
    
    $currCustPlace = "INSIDE";
    
    if($currCustId!="1"){
        $sql20="SELECT t1.id, t1.`name`, t2.isinvoice, IFNULL(t1.afm,''),IFNULL(t1.doy,''),IFNULL(t1.profession,''),IFNULL(t1.address,''), IFNULL(t1.city,''),
            IFNULL(addressnum,'0'),  IFNULL(countrycode,'GR'), IFNULL(ypokat,'0')
            FROM (customers t1 LEFT JOIN customertypes t2 ON t1.fk_customertypes=t2.id) WHERE t1.id='$currCustId'";
        
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $custName  = $row20[1];
            $custIsInvoice = $row20[2];
            $custAFM  = $row20[3];
            $custDOY  = $row20[4];
            $custprof = $row20[5];
            $custaddress = $row20[6];
            $custCity  = $row20[7];
            $custaddressNum  = $row20[8];
            $custCountry  = $row20[9];
            $custBranch  = $row20[10];
        }
        $rs20->free();
    }
    
    
    
    
    $CONCNTRTREMS_INPARAST = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='CONCNTRTREMS_INPARAST';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $CONCNTRTREMS_INPARAST = $row100[1];     }
    $rs100->free();
    
    
    
    
    $curPostId = "-1";
    $isOpenTable = "1";
    $currOrderDttm = "0000-00-00 00:00:00";
    $currOrderTblName = "...";
    $isDelivery = "0";
    $currCustId = "1";
    $currStage = "1";
    $currOrderUserId = "-1";
    $currAccountId = "-1";
    $currWaiterId="-1";
    $currAccRemarks="";
    $sql05 = "SELECT id,`name` FROM accounts WHERE id='-9999'";  //NOTHING
    
    //                     0    1          2          3         4               5              6          7       8         9         10             11                12
    $sql05 = "SELECT  t1.id,t3.fk_posts,t1.dttm,t2.`name`,t4.isdelivery, t2.fk_customers , t1.stage, t1.userid,t2.id,t1.fk_waiters,t2.remarks, t2.pargroupid , t3.id AS tblId
        FROM  ((orders t1 LEFT JOIN `accounts` t2 ON t1.fk_accounts=t2.id) LEFT JOIN  `tables` t3 ON t2.fk_tables=t3.id)
            LEFT JOIN posts t4 ON t3.fk_posts=t4.id ";
    if($askedJobType == "doAccount"){  $sql05 .= " WHERE t2.id='$inAccountId'";}
    if($askedJobType == "doOrder"){  $sql05 .= " WHERE t1.id='$InOrdId'";}
    if($askedJobType == "doOLArray"){
        //$inOLArraySTR = implode(",", $inOLidsArray);
        $sql05 = "SELECT  t1.id,t3.fk_posts,t1.dttm,t2.`name`,t4.isdelivery, t2.fk_customers , t5.stage, t1.userid,t2.id,t1.fk_waiters, t2.remarks , t2.pargroupid, t3.id AS tblId
              FROM  (((orderlines t5 LEFT JOIN orders t1 ON t5.fk_orders=t1.id) LEFT JOIN `accounts` t2 ON t1.fk_accounts=t2.id) LEFT JOIN  `tables` t3 ON t2.fk_tables=t3.id)
            LEFT JOIN posts t4 ON t3.fk_posts=t4.id  WHERE t5.id IN ($inOLArraySTR)";
    }
    
    
    
    if($DebugOnAkyrOpAcc=="1"){
        $debugTXT = "RSF GoMakePistAkyrOnOpenAccounts sql05:$sql05 ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    
    
    
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $curPostId = $row05[1];
        $currOrderDttm  = $row05[2];
        $currOrderTime  = substr($row05[2],10,5);
        $currOrderTblName = $row05[3];
        $isDelivery = $row05[4];
        $currCustId = $row05[5];
        $currStage = $row05[6];
        $currOrderUserId= $row05[7];
        $currAccountId= $row05[8];
        $currWaiterId= $row05[9];
        $currAccRemarks = $row05[10];
        $currAccountChosenParGroup  = $row05[11];
        $currOrderTblID =  $row05[12];
    }
    $rs05->free();
    
    
    if($parSeiraId>0){
        $parNewNum = $parnum+1;
        $shortnamenum =$parShortName."-".$parNewNum;
        $sql28 = "UPDATE parseires SET lastnum='$parNewNum' WHERE id='$parSeiraId'";
        $conn->query($sql28);
        
        //$inRemarks
        $currAccRemarks = $inRemarks." # ".$currAccRemarks;
        $currDttm = getCurrentMysqlDateTime();
        
        $sql30="INSERT INTO parastatika (dttm,fk_parseires, parnum,`name`, relevant, cust_name,cust_afm, cust_prof, cust_address, cust_doy, relevant_ids, account_ids, tblname,
                   waitername,fk_customers,postid,shortname,cust_city, remarks , fk_accounts ,
                    order_ids, mydata, mydatatype,
                    cust_country , cust_branch , seiraname , issuedate , issuetime, totalnetval , totalvatammount , totalgrossval, esodo , extuid , paroxosok, fk_tables)
                    VALUES ('$currDttm','$parSeiraId','$parNewNum','$parNAME','','$custName','$custAFM','$custprof','$custaddress','$custDOY','$relevantIds','$accIds','$currOrderTblName',
                    '$currOrderWaiter','$currCustId','$curPostId','$shortnamenum','$custCity','$currAccRemarks','$currAccountId',
                    '$relorderids','$isMyData','$MyDataType',
                    '$custCountry','$custBranch','$parSeiraName',DATE('$currDttm'),TIME('$currDttm'),'0','0','0','1','$parEsodoExodo','0','$currOrderTblID')";
        
        
        if($DebugOnAkyrOpAcc=="1"){
            $debugTXT = "RSF GoMakePistAkyrOnOpenAccounts  sql30:$sql30  ";
            $debugTXT = $conn->real_escape_string($debugTXT);
            $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
            $conn->query($debugSQL);
        }

        $conn->query($sql30);
        $newParastId = $conn->insert_id;
        
    }//end if($parSeiraId>0){
    
    //OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
    //OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
    $sql300 = "UPDATE parlines SET iscanceled=1 WHERE id IN ($ParLinesIdsArrSTR) ";
    $conn->query($sql300);
    
    if($DebugOnAkyrOpAcc=="1"){
        $debugTXT = "RSF GoMakePistAkyrOnOpenAccounts  sql300: $sql300  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    

    $ParIdsArrArrSize = sizeof($ParIdsArr);
    for ($i=0; $i< $ParIdsArrArrSize; $i++){
        $currOldParId = $ParIdsArr[$i];
        $sql330 = "UPDATE parastatika t1 SET t1.iscanceled =
                SELECT MIN(iscanceled) FROM paralines WHERE fk_parastatika='$currOldParId'";
        
        
        if($DebugOnAkyrOpAcc=="1"){
            $debugTXT = "RSF GoMakePistAkyrOnOpenAccounts  sql330: $sql330  ";
            $debugTXT = $conn->real_escape_string($debugTXT);
            $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
            $conn->query($debugSQL);
        }
        
        
        $conn->query($sql330);
    }
    
    
    $ParLinesInsertSqlSTR ="INSERT INTO parlines (fk_parastatika,fk_orderlines,itemname,qty,price,fk_vat,vatclass,vatammount,isextra,vatval,fk_itemgroups,
                                        mydataitemcat, mydatavatcat,mydatammcat, cashdep , fk_items,
                                        linenum, linetype, esodo, netval, fk_remarks) 
                                SELECT '$newParastId',fk_orderlines,itemname,qty,price,fk_vat,vatclass,vatammount,isextra,vatval,fk_itemgroups,
                                        mydataitemcat, mydatavatcat,mydatammcat, cashdep , fk_items,
                                        linenum, linetype, esodo, netval, fk_remarks 
                                  FROM parlines WHERE fk_orderlines IN ($inOLArraySTR) AND iscanceled=1";
    if($DebugOnAkyrOpAcc=="1"){
        $debugTXT = "RSF GoMakePistAkyrOnOpenAccounts  ParLinesInsertSqlSTR:  $ParLinesInsertSqlSTR  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    $conn->query($ParLinesInsertSqlSTR);
    
    
    
    
    $relevantArr = array();
    $relevantParIdsArr = array();
    $sql50 = "SELECT DISTINCT(shortname),t1.id FROM parastatika t1 LEFT JOIN parlines t2 ON t2.fk_parastatika=t1.id
                    WHERE t1.id!=$newParastId AND t2.fk_orderlines IN( SELECT fk_orderlines FROM parlines WHERE fk_parastatika=$newParastId )";

    if($DebugOnAkyrOpAcc=="1"){
        $myDebugData = "GoMakePistAkyrOnOpenAccounts sql50 ".$conn->real_escape_string($sql50);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    $rs50 = $conn->query($sql50);
    while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
        array_push($relevantArr, $row50[0]);
        array_push($relevantParIdsArr, $row50[1]);
    }
    $rs50->free();
    $relevantArrSTR = implode(",", $relevantArr);
    $relevantParIdsArrSTR = implode(",", $relevantParIdsArr);
    $sql55 = "UPDATE parastatika SET relevant='$relevantArrSTR', relevantparids='$relevantParIdsArrSTR'  WHERE id='$newParastId'";
    
    if($DebugOnAkyrOpAcc=="1"){
        $myDebugData = "GoMakePistAkyrOnOpenAccounts sql55 ".$conn->real_escape_string($sql55);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    $conn->query($sql55);

    
    $sql60 = "INSERT INTO parastrelevant  (fk_parastatika,relparid,relparnum)
              SELECT '$newParastId', id, mydatamark  FROM parastatika
              WHERE id IN ($ParIdsArrSTR)   ";
    
    if($DebugOnAkyrOpAcc=="1"){
        $myDebugData = "GoMakeParast sql60 ".$conn->real_escape_string($sql60);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    $conn->query($sql60);
    
    
    
    //UPDATE TOTALS IN PARASTATIKO
    
    $parTotalNet = "0";
    $parTotalVat = "0";
    $parTotalGross = "0";
    $sql60 = "SELECT SUM(price),SUM(vatammount),SUM(netval) FROM parlines WHERE fk_parastatika='$newParastId'";
    $rs60 = $conn->query($sql60);
    while ($row60 = $rs60->fetch_array(MYSQLI_NUM)) {
        $parTotalGross=  $row60[0];
        $parTotalVat=  $row60[1];
        $parTotalNet=  $row60[2];
        $parTotalNet = $parTotalGross - $parTotalVat;
    }
    $rs60->free();
    
    $sql62 = "UPDATE parastatika SET  totalnetval ='$parTotalNet' , totalvatammount  ='$parTotalVat', totalgrossval ='$parTotalGross' WHERE id='$newParastId'";
    $conn->query($sql62);
    
    
        
    
    $conn->close();
    
    //$DebugOnAkyrOpAcc="0";
    
    if($PAROXOSID>1){$isMyData="0";}
    
    //return $newParastId;
    
    $replyParArr  =array();
    $replyParArr[0] = $newParastId;
    $replyParArr[1] = $isMyData;
    $replyParArr[2] = $PAROXOSID;
    $replyParArr[3] = $IsIssuedToTameiaki;
    //$replyParArr[4] = $ParLinesArrSize;
    
    return $replyParArr;
    
    
    //require ("morefunctions.php");
    
}





?>