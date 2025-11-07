<?php
ini_set('max_execution_time', 300);





//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO
//OOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO

// GoMakeEcrPartialFinalPar

//function GoMakeEcrPartialFinalPar($inParamsArr){




function GoMakeEcrPartialFinalPar($ParLineIdsArr,$PayArr){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    
    
    $DebugOnFinalPartial = "1";
    

    
    if($DebugOnFinalPartial=="1"){
        //$conn->query("DELETE FROM temp;");
        $debugTXT = "RSF GoMakeEcrPartialFinalPar FUNCTION  BEGIN --------  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
        
        $debugTXT = "ParLineIdsArr: ".json_encode($ParLineIdsArr);
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
        
        
        $debugTXT = "PayArr: ".json_encode($PayArr);
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
        
    }
    
    
    
    
   
    //$ParastArr = array();
    //$DoubleCheckOkToGo = "0";
    
    $currDttm = getCurrentMysqlDateTime();
    $TodayBeginDttm = getTodayBeginDttm();
    
    
    
    //$payWaiterId = $conn->real_escape_string($inParamsArr[0][5]);
    
    /*
    $PayArr = array();
    $PayArr = $inParamsArr[3];
    $PayArrSize = sizeof($PayArr);
    */
    $PayArrSize = sizeof($PayArr);
    $currParGroup = "0";
    
  
    
    
    //$ParIdsArr = array();
    //$ParLineIdsArr = array();
    //$ParIdsArrSize = 0;
    //$ParastArrSize = 0;
    
    //$ParIdsArr = $inParamsArr[1];
    //$ParIdsArrSize = sizeof($ParIdsArr);
    /*
    $ParastArr =  $inParamsArr[1];
    $ParastArrSize = sizeof($ParastArr);
    for ($i=0; $i< $ParastArrSize; $i++){
        $ParLinesArrSize = sizeof($ParastArr[$i][11]);
        for ($pl=0; $pl< $ParLinesArrSize; $pl++){
            array_push($ParLineIdsArr, $ParastArr[$i][11][$pl]);
        }
        
    }
    */
    
    
    
    
    $ParLineIdsArrSTR = implode (",", $ParLineIdsArr);
    
    $sql10="UPDATE orderlines t1 SET t1.stage=3 WHERE t1.stage<3 AND t1.id IN (
                SELECT t2.fk_orderlines FROM parlines t2 WHERE t2.id IN ($ParLineIdsArrSTR)
            )";
    
    
    if($DebugOnFinalPartial=="1" ){
        $DebugTxt = "JDATAIN   sql10:  $sql10  ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    $conn->query($sql10);
    

    
    $ParIdsArr = array();
    $sql12 = "SELECT DISTINCT(fk_parastatika) FROM parlines WHERE id IN($ParLineIdsArrSTR)";
    
    if($DebugOnFinalPartial=="1" ){
        $DebugTxt = "JDATAIN   sql12:  $sql12  ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($ParIdsArr,$row12);
    }
    $rs12->free();
    
    
 
    $ParIdsArrSize = sizeof($ParIdsArr);
    /*
    for ($p=0; $p< $ParIdsArrSize; $p++){
        $ParIdsArr[$p] =  $conn->real_escape_string($ParIdsArr[$p]);
        if($ParIdsArr[$p]==""){$ParIdsArr[$p]="-1";}
    }

    array_push($ParIdsArr, "-2");
    $ParIds = implode(',', $ParIdsArr);
   
    
    
    $ParLineIdsArrSize = sizeof($ParLineIdsArr);
    $ParLineIdsArrSTR = "-3,-2";
    if($ParLineIdsArrSize>0){
        for ($p=0; $p< $ParLineIdsArrSize; $p++){
            $ParLineIdsArr[$p] =  $conn->real_escape_string($ParLineIdsArr[$p]);
            if($ParLineIdsArr[$p]==""){$ParLineIdsArr[$p]="-1";}
        }
        $ParLineIdsArrSTR = implode(',', $ParLineIdsArr);
    }
   */
    
    
    
    
    if($DebugOnFinalPartial=="1" ){
        $DebugTxt = "JDATAIN   ParLineIdsArrSTR:  $ParLineIdsArrSTR  ";
        $DebugTxt=  $conn->real_escape_string($DebugTxt);
        $sql_debug = "INSERT INTO `temp` (`data`) VALUES ('$DebugTxt')";
        $conn->query($sql_debug);
    }
    
    
    
    
    
    
    
    ////********   $NewTableId  *****************************
    $NewTableId = "-1";
    $NewTableName = "NONE";
    $sql800 = "SELECT t1.id,t1.`name` FROM `tables` t1
                WHERE t1.isactive=1 AND t1.`name` LIKE 'TEMP-%'
                AND (SELECT count(id) FROM accounts WHERE dttm>='$TodayBeginDttm' AND fk_tables=t1.id AND (stage=1 OR stage=2))=0
                ORDER BY t1.id LIMIT 1";
    
    if($DebugOnFinalPartial=="1"){
        $debugTXT = "RSF GoPartialParastatiko sql800: $sql800  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $rs800 = $conn->query($sql800);
    while ($row800 = $rs800->fetch_array(MYSQLI_NUM)) {
        $NewTableId = $row800[0];
        $NewTableName = $row800[1];
    }
    $rs800->free();
    
    
    
    
    
    
    
    
    $currOrderWaiter = "NONE";
    $PayWaiterId = $PayArr[0][4];
    $sql80 = "SELECT id,`name` FROM waiters WHERE id='$PayWaiterId'";
    
    $rs80 = $conn->query($sql80);
    while ($row80 = $rs80->fetch_array(MYSQLI_NUM)) {
        $currOrderWaiter = $row80[1];
    }
    $rs80->free();
    
    
    $relParIdsCalFromParlineIDs="-1";
    $sql49 = "SELECT DISTINCT(fk_parastatika),'X' FROM parlines WHERE id IN ($ParLineIdsArrSTR) AND parlineopen=1";
    
    if($DebugOnFinalPartial=="1"){
        $myDebugData = "GoPartialParastatiko sql49 ".$conn->real_escape_string($sql49);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    $rs49 = $conn->query($sql49);
    while ($row49 = $rs49->fetch_array(MYSQLI_NUM)) {
        $relParIdsCalFromParlineIDs .= ",".$row49[0];
    }
    $rs49->free();
    
    
    
    $curPostId = "0";
    $currAccountId = "0";
    $relorderids = "0";
    $RelParastatika = "";
    $relevantIds = "-1";
    $accIds = "-1,";
    $currOrderTblName = "NONE";
    
    //$currCustId = "1";
    $currOrderTblID = "1";
    
    $newTotalNetVal = 0;
    $newTotalVatVal = 0;
    $newTotalGrossVal = 0;
    $currCustId = "1";
    $oldTableId = "1";
    
    
    
    $sql100 = "SELECT t1.id, t1.postid, t1.fk_accounts, t1.order_ids, t2.id AS parseiraId, t2.fk_pargroups AS pargrpId , t1.shortname , t1.tblname ,
                 t1.waitername , t1.fk_customers ,
                 t1.totalnetval , t1.totalvatammount, t1.totalgrossval , t1.fk_tables
                 FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id  WHERE t1.id IN (
                   SELECT DISTINCT fk_parastatika FROM parlines WHERE id IN ($ParLineIdsArrSTR)
                    )";
    
    
    if($DebugOnFinalPartial=="1"){
        $debugTXT = "RSF GoPartialParastatiko sql100: $sql100  ";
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
        //$currCustId  = $row100[9];   //depreciated   if choose new customer
        $currCustId  = $row100[9];
        $newTotalNetVal  +=  $row100[10]  ;
        $newTotalVatVal +=  $row100[11]  ;
        
        $currOrderTblID = $row100[13];
        $oldTableId  = $row100[13];
        
        
        if($currParGroup=="0"){  $currParGroup = $row100[5];  }
        
    }
    $rs100->free();
    
    $newTotalNetVal = round($newTotalNetVal, 2);
    $newTotalVatVal = round($newTotalVatVal, 2);
    
    $newTotalGrossVal = $newTotalNetVal  +  $newTotalVatVal;
    $newTotalGrossVal = round($newTotalGrossVal, 2);
    
    
    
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
                      t3.id AS grpId, t3.`name` AS grpName  , t3.opentables AS grpOpentables, t1.paroxos AS parSeiraParoxos
                  FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id LEFT JOIN pargroups t3 ON t1.fk_pargroups=t3.id
                  WHERE t3.id='$currParGroup' AND t2.stage=3  AND t1.isactive=1 AND t2.isactive=1 AND t3.isactive=1";
    
    if($CurrCustomerType=="2"){
        $sql100 .= "  AND t2.isinvoice=1 ";
    }else{
        $sql100 .= "  AND t2.isinvoice=0 ";
    }
    
    
    if($DebugOnFinalPartial=="1"){
        $debugTXT = "RSF GoPartialParastatiko sql100: $sql100  ";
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
    }
    $rs100->free();
    
    
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    if($ParSeiraIsParoxos=="1" && $PAROXOSID>1){$isMyData ="0";}
    
    if($ParSeiraIsParoxos=="0"){$PAROXOSID="1";}
    
    
    /*
    $TAMEIAKH_PRINTCOMMENTS = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'TAMEIAKH_PRINTCOMMENTS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $TAMEIAKH_PRINTCOMMENTS = $row100[1];     }
    $rs100->free();
    */
    
    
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
    
    $newParastIdsArr = array("-1");
    
    $sql30="INSERT INTO parastatika (dttm,fk_parseires, parnum,`name`, relevant, cust_name,
                                    cust_afm, cust_prof, cust_address, cust_doy, relevant_ids, account_ids,
                                    tblname, waitername,fk_customers,postid,shortname,cust_city,
                                    remarks , fk_accounts ,  order_ids, mydata, mydatatype,  cust_country ,
                                    cust_branch , seiraname , issuedate , issuetime, totalnetval , totalvatammount ,
                                    totalgrossval, esodo , extuid , paroxosok,fk_tables)
                    VALUES ('$currDttm','$parSeiraId','$parNewNum','$parNAME','$RelParastatika','$custName',
                            '$custAFM','$custprof','$custaddress','$custDOY','$relevantIds','$accIds',
                            '$NewTableName', '$currOrderWaiter','$currCustId','$curPostId','$shortnamenum','$custCity',
                            '$currAccRemarks','$currAccountId','$relorderids','$isMyData','$MyDataType','$custCountry',
                            '$custBranch','$parSeiraName',DATE('$currDttm'),TIME('$currDttm'),'$newTotalNetVal','$newTotalVatVal',
                             '$newTotalGrossVal','$parEsodoExodo','','0','$NewTableId')";
    
    
    if($DebugOnFinalPartial=="1"){
        $myDebugData = "GoMakeEcrPartialFinalPar sql30 ".$conn->real_escape_string($sql30);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    $conn->query($sql30);
    $newParastId = $conn->insert_id;
    array_push($newParastIdsArr, $newParastId);
    
    
    
    
    
    $ParLinesSQL = "INSERT INTO parlines (fk_parastatika,fk_orderlines,itemname,qty,price,fk_vat,vatclass,vatammount,isextra,vatval,fk_itemgroups,
                                        mydataitemcat, mydatavatcat,mydatammcat, cashdep , fk_items,
                                        linenum, linetype, esodo, netval,fk_remarks,parlineopen, ecrid)
                                  SELECT '$newParastId',fk_orderlines,itemname,qty,price,fk_vat,vatclass,vatammount,isextra,vatval,fk_itemgroups,
                                        mydataitemcat, mydatavatcat,mydatammcat, cashdep , fk_items,
                                        linenum, linetype, esodo, netval, fk_remarks ,'0',ecrid 
                                  FROM parlines WHERE iscanceled=0  ";
    $ParLinesSQL .="  AND id IN ($ParLineIdsArrSTR)  AND price!=0";
    
    
    
    if($DebugOnFinalPartial=="1"){
        $debugTXT = "RSF GoPartialParastatiko ParLinesSQL: $ParLinesSQL  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $conn->query($ParLinesSQL);
    
    
    
    //OK Fix Old Parastatiko
    $sql30 = "UPDATE parlines SET iscanceled=1 WHERE id IN  ($ParLineIdsArrSTR)";
    $conn->query($sql30);
    
    
    
    
    
    
    $newParLinesArr = array();
    $newParastIdsArrSTR = implode (",", $newParastIdsArr);
    $sql35 = "SELECT id,fk_items, fk_remarks FROM parlines WHERE fk_parastatika IN ($newParastIdsArrSTR) ";
    
    if($DebugOnFinalPartial=="1"){
        $debugTXT = "RSF GoPartialParastatiko sql35: $sql35  ";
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
    $sql39 = "UPDATE parlines SET parlineopen=0,ecrid=0 WHERE id IN ($ParLineIdsArrSTR) ";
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
    
    
    
    //Old Parastatrika $ParIdsArr
    $ParIdsArrSTR = implode (",", $ParIdsArr);
    
    
    
    $sql52 = "UPDATE parastatika t1 SET
                      totalgrossval = (SELECT SUM(price) FROM parlines WHERE fk_parastatika=t1.id AND iscanceled=0),
                      totalvatammount = (SELECT SUM(vatammount) FROM parlines WHERE fk_parastatika=t1.id  AND iscanceled=0)
                  WHERE t1.id IN ($ParIdsArrSTR)   ";
    
    $conn->query($sql52);
    
    $sql53 = "UPDATE parastatika t1 SET  totalnetval = totalgrossval-totalvatammount
                  WHERE t1.id IN ($ParIdsArrSTR)  ";
    
    $conn->query($sql53);
    
    
    
    
    
    
    
    //PAYMENTS--------------------------------
    
    $PayWaiterId = $PayArr[0][4];
    $sql40 = "INSERT INTO payments (dttm,fk_waiters,fk_accounts,parastatika_ids,ol_ids,fk_customers,fk_parastatika)
               VALUES ('$currDttm','$PayWaiterId','$currAccountId','$newParastId','0','$currCustId','$newParastId')";
    
    if($DebugOnFinalPartial=="1"){
        $myDebugData = "GoMakeEcrPartialFinalPar sql40 ".$conn->real_escape_string($sql40);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    $conn->query($sql40);
    $newPaymentId = $conn->insert_id;
    
    $PayArrSize = sizeof($PayArr);
    for ($p=0; $p< $PayArrSize; $p++){
        $currPaytypeId = $PayArr[$p][0];
        $currAmmount = $PayArr[$p][2];
        $currTips = $PayArr[$p][3];
        
        
        
        $currAmmount =  $conn->real_escape_string($currAmmount);
        $currAmmount = preg_replace( '/,/', '.', $currAmmount);
        
        $sql45 = "INSERT INTO paymentlines (ammount,fk_payments,fk_paytypes,tips) VALUES ('$currAmmount','$newPaymentId','$currPaytypeId','$currTips')";
        
        if($DebugOnFinalPartial=="1"){
            $myDebugData = "GoMakeEcrPartialFinalPar sql45 ".$conn->real_escape_string($sql45);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }
        
        
        
        $conn->query($sql45);
    }
    
    
    //Relevant parastatika
    //$newParastId
    $sql50 = "INSERT INTO parastrelevant  (fk_parastatika,relparid,relparmark,relparnum)
              SELECT '$newParastId', id, mydatamark, shortname FROM parastatika
              WHERE id IN ($ParIds) AND iscanceled=0   ";

    
    if($DebugOnFinalPartial=="1"){
        $myDebugData = "GoMakeEcrPartialFinalPar sql50 ".$conn->real_escape_string($sql50);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        
       
    }
    
    $conn->query($sql50);
    
    
    if($DebugOnFinalPartial=="1"){
        $myDebugData = "GoMakeEcrPartialFinalPar newParastId:$newParastId     oldTableId:$oldTableId   NewTableId:$NewTableId "    ;
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
    //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
    $conn->close();
    
    $replyParArr  =array();
    $replyParArr[0] = $newParastId;
    $replyParArr[1] = $oldTableId;
    $replyParArr[2] = $NewTableId;
    
    return $replyParArr;
}






?>