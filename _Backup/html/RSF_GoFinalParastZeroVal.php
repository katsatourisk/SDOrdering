<?php



//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO

// OPEN TABLES FINAL PARASTATIKO  ZERO VALUES 

function GoFinalParastZeroVal($inFromParId , $inRemarks=""){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $DebugOnZeroPar="0";
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    //array_push($inFromParIdsArr, "0");
    
    
    $TAMEIAKH_CONNECTED = "1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='TAMEIAKH_CONNECTED';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $TAMEIAKH_CONNECTED = $row100[1];     }
    $rs100->free();
    
    if($TAMEIAKH_CONNECTED == "1"){
        return false;
    }
    
    
      
    
    
    if($DebugOnZeroPar=="1"){
        $debugTXT = "RSF GoFinalParastZeroVal ########   inFromParId: $inFromParId  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    $PRINT_ZEROLINES = "1";
    
    
    
    
    
    //XXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX 
        
    
    $curPostId = "0";
    $currAccountId = "0";
    $relorderids = "0";
    $RelParastatika = "";
    $relevantIds = "-1";
    $accIds = "-1,";
    $currOrderTblName = "NONE";
    
    $currCustId = "1";
    $currOrderTblID = "1";
    
    $newTotalNetVal = 0;
    $newTotalVatVal = 0;
    $newTotalGrossVal = 0;
    $currOrderWaiter="";
    $PayWaiterId = "2";
    
    
    
    $sql100 = "SELECT t1.id, t1.postid, t1.fk_accounts, t1.order_ids, t2.id AS parseiraId, t2.fk_pargroups AS pargrpId , t1.shortname , t1.tblname ,
                 t1.waitername , t1.fk_customers ,
                 t1.totalnetval , t1.totalvatammount, t1.totalgrossval , t1.fk_tables 
                 FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id  WHERE t1.id = $inFromParId";
    
    
    
    if($DebugOnZeroPar=="1"){
        $debugTXT = "RSF GoFinalParastZeroVal sql100: $sql100  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $prevParSeiraId = $row100[0];
        $curPostId = $row100[1];
        $currAccountId = $row100[2];
        $relorderids = $row100[3];
        
        $RelParastatika .= $row100[6] . " ";
        $relevantIds .= ",". $row100[0];
        $accIds .= ",". $row100[2];
        
        $currOrderTblName = $row100[7];
        $currCustId  = $row100[9]; 
        $newTotalNetVal  +=  $row100[10]  ;
        $newTotalVatVal +=  $row100[11]  ;
        
        $currOrderTblID = $row100[13];
        $currParGroup = $row100[5];
        
        $currOrderWaiter = $row100[8];
    }
    $rs100->free();
    
    $newTotalNetVal = "0";
    $newTotalVatVal = "0";
    
    $newTotalGrossVal = "0";
    $newTotalGrossVal  = "0";
    
    
    
    
    $parSeiraId = "-1";
    $parNAME = "NO PARASTATIKO";
    $parnum = "0";
    $shortnamenum = "NONE";
    $isMyData ="0";
    $MyDataType ="0";
    $parSeiraName = "ΑΝΕΥ";
    $parEsodoExodo ="1";
    $PAROXOSID = "1";   //1  =NONE
    $isOpenTable = "1";
    $ParSeiraIsParoxos = "0";
    $isECR = "1";
    
    
    $CurrCustomerType = "1";
    
    if($currCustId>1){
        $sql200 = "SELECT id, fk_customertypes FROM customers WHERE id=$currCustId";
        $rs200 = $conn->query($sql200);
        while ($row200 = $rs200->fetch_array(MYSQLI_NUM)) {
            $CurrCustomerType = $row200[1];
        }
        $rs200->free();
    }
    
    
    
    
    $sql100= "SELECT  t1.id, LEFT(t1.`name`,44), t1.lastnum, t1.shortname,  t1.seirastr, t1.directmydata,
                      t2.id AS tId, t2.valmult AS tMult, t2.mydata AS tMydata, t2.mydatatype AS tMydataType, t2.mydataXarakt AS tMydataXar,
                      t2.mydatarelevation AS tMydataRevation, t2.esex AS tEsex ,
                      t3.id AS grpId, t3.`name` AS grpName  , t3.opentables AS grpOpentables, t1.paroxos AS parSeiraParoxos,
                      t3.isECR 
                  FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id LEFT JOIN pargroups t3 ON t1.fk_pargroups=t3.id
                  WHERE t3.id='$currParGroup' AND t2.stage=3  AND t1.isactive=1 AND t2.isactive=1 AND t3.isactive=1";
    
    if($CurrCustomerType=="2"){
        $sql100 .= "  AND t2.isinvoice=1 ";
    }else{
        $sql100 .= "  AND t2.isinvoice=0 ";
    }
    
    
    if($DebugOnZeroPar=="1"){
        $debugTXT = "RSF GoFinalParastZeroVal sql100: $sql100  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {
        $parSeiraId  = $row100[0];
        $parNAME = $row100[1];
        $parnum  = $row100[2];
        $parShortName = $row100[3];
        $isMyData = $row100[8];
        if($isMyData=="1"){$MyDataType=$row100[9];}
        
        $parSeiraName  = $row100[4];
        $parEsodoExodo = $row100[11];
        $isOpenTable = $row100[15];
        $ParSeiraIsParoxos = $row100[16];
        $isECR = $row100[17];
    }
    $rs100->free();
    
    
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    if($ParSeiraIsParoxos=="1" && $PAROXOSID>1){$isMyData ="0";}
    
    if($ParSeiraIsParoxos=="0"){$PAROXOSID="1";}
    
  
    
    $parNewNum = $parnum+1;
    $shortnamenum =$parShortName."-".$parNewNum;
    $sql28 = "UPDATE parseires SET lastnum='$parNewNum' WHERE id='$parSeiraId'";
    $conn->query($sql28);
    
    
    
    $custName ="ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ";
    $custIsInvoice="0";
    $custAFM ="000000000";
    $custDOY ="NONE";
    $custprof="ΙΔΙΩΤΗΣ";
    $custaddress="NONE";
    $relorderids = "-1,".$InOrdId;
    $custCity ="";
    $custaddressNum="0";
    $custCountry = "GR";
    $custBranch="0";
    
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
    
    
    $currAccRemarks=".";
    
    //$newParastIdsArr = array("-1");
    
    $sql30="INSERT INTO parastatika (dttm,fk_parseires, parnum,`name`, relevant, cust_name,
                                    cust_afm, cust_prof, cust_address, cust_doy, relevant_ids, account_ids,
                                    tblname, waitername,fk_customers,postid,shortname,cust_city,
                                    remarks , fk_accounts ,  order_ids, mydata, mydatatype,  cust_country ,
                                    cust_branch , seiraname , issuedate , issuetime, totalnetval , totalvatammount ,
                                    totalgrossval, esodo , extuid , paroxosok,fk_tables)
                    VALUES ('$currDttm','$parSeiraId','$parNewNum','$parNAME','$RelParastatika','$custName',
                            '$custAFM','$custprof','$custaddress','$custDOY','$relevantIds','$accIds',
                            '$currOrderTblName', '$currOrderWaiter','$currCustId','$curPostId','$shortnamenum','$custCity',
                            '$currAccRemarks','$currAccountId','$relorderids','$isMyData','$MyDataType','$custCountry',
                            '$custBranch','$parSeiraName',DATE('$currDttm'),TIME('$currDttm'),'0','0',
                             '0','$parEsodoExodo','','0','$currOrderTblID')";
    
    
    if($DebugOnZeroPar=="1"){
        $myDebugData = "GoFinalParastZeroVal sql30 ".$conn->real_escape_string($sql30);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    $conn->query($sql30);
    $newParastId = $conn->insert_id;
    //array_push($newParastIdsArr, $newParastId);
    
    
    
    
    
    $ParLinesSQL = "INSERT INTO parlines (fk_parastatika,fk_orderlines,itemname,qty,price,fk_vat,vatclass,vatammount,isextra,vatval,fk_itemgroups,
                                        mydataitemcat, mydatavatcat,mydatammcat, cashdep , fk_items,
                                        linenum, linetype, esodo, netval,fk_remarks,parlineopen)
                                  SELECT '$newParastId',fk_orderlines,itemname,qty,'0',fk_vat,vatclass,'0',isextra,vatval,fk_itemgroups,
                                        mydataitemcat, mydatavatcat,mydatammcat, cashdep , fk_items,
                                        linenum, linetype, esodo, '0', fk_remarks ,'0'
                                  FROM parlines WHERE iscanceled=0  ";
    $ParLinesSQL .="  AND fk_parastatika = $inFromParId";
    
    
    
    if($DebugOnZeroPar=="1"){
        $debugTXT = "RSF GoFinalParastZeroVal ParLinesSQL: $ParLinesSQL  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $conn->query($ParLinesSQL);
    
    // FIX MYDATA XARAKTIRISMOYS oooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooo  
    
    
    $newParLinesArr = array();
    $sql35 = "SELECT id,fk_items, fk_remarks FROM parlines WHERE fk_parastatika = $newParastId ";
    
    if($DebugOnZeroPar=="1"){
        $debugTXT = "RSF GoFinalParastZeroVal sql35: $sql35  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    $rs35 = $conn->query($sql35);
    while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
        array_push($newParLinesArr, $row35);
    }
    $rs35->free();
    
    $newParLinesArrSize = sizeof($newParLinesArr);
    for ($n=0; $n< $newParLinesArrSize; $n++){
        $currCategory = "category1_1";
        $CurrItemLineId = $newParLinesArr[$n][0];
        $currItemId = $newParLinesArr[$n][1];
        $currRemarkId = $newParLinesArr[$n][2];
        if($n==0){$prevCategory = $currCategory;}
        
        if($currItemId=="1"){
            $currCategory = $prevCategory;
        }else{
            $sql36 = "SELECT t1.id, t2.`mydata` AS itemMyDataCat FROM items t1 LEFT JOIN mydataitemcats t2 ON t1.fk_mydataitemcats=t2.id WHERE t1.id=$currItemId";
            $rs36 = $conn->query($sql36);
            while ($row36 = $rs36->fetch_array(MYSQLI_NUM)) {
                $currCategory = $row36[1];
            }
            $rs36->free();
            
        }
        $sql37 = "UPDATE parlines SET mydataitemcat='$currCategory' WHERE id=$CurrItemLineId";
        $conn->query($sql37);
        $prevCategory = $currCategory;
    }//end for
    
    
    
    //Fix parlineopen  On old Parastatika
    $sql39 = "UPDATE parlines SET parlineopen=0 WHERE fk_parastatika = $inFromParId ";
    $conn->query($sql39);
    
    
    
    
    //OK Fix Totals
    $sql52 = "UPDATE parastatika t1 SET
                      totalgrossval = (SELECT SUM(price) FROM parlines WHERE fk_parastatika=t1.id),
                      totalvatammount = (SELECT SUM(vatammount) FROM parlines WHERE fk_parastatika=t1.id)
                  WHERE t1.id=$newParastId   ";
    
    $conn->query($sql52);
    
    $sql53 = "UPDATE parastatika t1 SET  totalnetval = totalgrossval-totalvatammount
                  WHERE t1.id=$newParastId   ";
    
    $conn->query($sql53);
    
    
    
    
    //ooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooooo
    
    
    //Payments
    $sql40 = "INSERT INTO payments (dttm,fk_waiters,fk_accounts,parastatika_ids,ol_ids,fk_customers,fk_parastatika)
               VALUES ('$currDttm','$PayWaiterId','$currAccountId','$newParastId','0','$currCustId','$newParastId')";
    $conn->query($sql40);
    $newPaymentId = $conn->insert_id;
    
    
    $sql45 = "INSERT INTO paymentlines (ammount,fk_payments,fk_paytypes,tips) VALUES ('0','$newPaymentId','1','0')";
    $conn->query($sql45);
    
    //Relevant
    $sql50 = "INSERT INTO parastrelevant  (fk_parastatika,relparid,relparnum)
              SELECT '$newParastId', id, shortname FROM parastatika
              WHERE id = $inFromParId  AND iscanceled=0   ";
    
   if($DebugOnZeroPar=="1"){
        $myDebugData = "GoFinalParastZeroVal sql50 ".$conn->real_escape_string($sql50);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    $conn->query($sql50);
    
    
    //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
    //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
    
    if($DebugOnZeroPar=="1"){
        $debugTXT = "RSF GoFinalParastZeroVal RESULTS   newParastId:$newParastId  isMyData:$isMyData   PAROXOSID:$PAROXOSID   XXXXXXXXXXXX";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    $conn->close();
    
    if($PAROXOSID>1){$isMyData="0";}
    
    
    
    $replyParArr  =array();
    $replyParArr[0] = $newParastId;
    $replyParArr[1] = $isMyData;
    $replyParArr[2] = $PAROXOSID;
    $replyParArr[3] = $isECR;
    
    return $replyParArr;
    
}
//require ("morefunctions.php");









?>