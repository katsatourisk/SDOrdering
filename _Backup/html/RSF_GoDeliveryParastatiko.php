<?php





//DDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDD
//DDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDD
//DDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDD
//DDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDD
//DDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDD
//DDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDD
//DDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDD
//DDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDD
//DDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDD
//DDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDD
//DDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDD
//DDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDD


function GoDeliveryParastatiko($accId, $PayArr, $currParGroup = "0"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $DebugOnDelivery="0";
    
    $currDttm = getCurrentMysqlDateTime();
    $accId = $conn->real_escape_string($accId );
    $PayArrSize = sizeof($PayArr);
    
    
    
    
    
    if($DebugOnDelivery=="1"){
        $currDttm = getCurrentMysqlDateTime();
        $debugTXT = "RSF GoDeliveryParastatiko ##################  $currDttm   accId: $accId";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $TAMEIAKH_CONNECTED = "1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='TAMEIAKH_CONNECTED';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $TAMEIAKH_CONNECTED = $row100[1];     }
    $rs100->free();
    
    
    
    $PAPASTATIKA_PER_USER = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PAPASTATIKA_PER_USER';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAPASTATIKA_PER_USER = $row100[1];     }
    $rs100->free();
    
    $CONCNTRTREMS_INPARAST = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='CONCNTRTREMS_INPARAST';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $CONCNTRTREMS_INPARAST = $row100[1];     }
    $rs100->free();
    
    
    $PRINT_ZEROLINES = "1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PRINT_ZEROLINES';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_ZEROLINES = $row100[1];     }
    $rs100->free();
    
    
    
    
    $PAROXOSID = "1";   //1  =NONE
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    
    $currCustId = "0";
    $currTableId = "0";
    $sql05 = "SELECT id,pargroupid,fk_customers,fk_tables FROM accounts WHERE id='$accId'";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        if($currParGroup!="99"){$currParGroup = $row05[1];}
        $currCustId = $row05[2];
        $currTableId = $row05[3];
    }
    $rs05->free();
    
    
    
    
    
    $currOrderWaiter = "NONE";
    $sql06 = "SELECT id,fk_waiters FROM orders WHERE fk_accounts='$accId'";
    $rs06 = $conn->query($sql06);
    while ($row06 = $rs06->fetch_array(MYSQLI_NUM)) {
        $currOrderWaiter = $row06[1];
    }
    $rs06->free();
    
    $curPostId = "0";
    $currTableName = "DELIVERY";
    $sql07 = "SELECT id,`name`,fk_posts FROM `tables` WHERE id='$currTableId'";
    $rs07 = $conn->query($sql07);
    while ($row07 = $rs07->fetch_array(MYSQLI_NUM)) {
        $currTableName = $row07[1];
        $curPostId = $row07[2];
    }
    $rs07->free();
    
    
    
    if($currParGroup=="0"){
        $sql10 = "SELECT id,`name`,fk_pargroups FROM posts WHERE id='$curPostId' ";
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {    $currParGroup = $row10[2];     }
        $rs10->free();
    }
    
    
    
    
    
    $custName ="ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ";
    $custIsInvoice="0";
    $custAFM ="000000000";
    $custDOY ="NONE";
    $custprof="ΙΔΙΩΤΗΣ";
    $custaddress="NONE";
    $relorderids = "-1,";
    $custCity ="";
    $custaddressNum="0";
    $custCountry = "GR";
    $custBranch="0";
    
    
    $CurrCustomerType = "1";
    
    if($currCustId>1){
        $sql200 = "SELECT id, fk_customertypes FROM customers WHERE id=$currCustId";
        $rs200 = $conn->query($sql200);
        while ($row200 = $rs200->fetch_array(MYSQLI_NUM)) {
            $CurrCustomerType = $row200[1];
        }
        $rs200->free();
    }
    
    
    if($TAMEIAKH_CONNECTED=="1"){ $CurrCustomerType="1";}
    
    
    
    
    if($currCustId!="1"){
        $sql20="SELECT t1.id, t1.`name`, t2.isinvoice, IFNULL(t1.afm,''),IFNULL(t1.doy,''),IFNULL(t1.profession,''),IFNULL(t1.address,''), IFNULL(t1.city,''),
            IFNULL(addressnum,'0'),  IFNULL(countrycode,'GR'), IFNULL(ypokat,'0')
            FROM (customers t1 LEFT JOIN customertypes t2 ON t1.fk_customertypes=t2.id) WHERE t1.id='$currCustId'";
        
        
        if($DebugOnDelivery=="1"){
            $currDttm = getCurrentMysqlDateTime();
            $debugTXT = "RSF GoDeliveryParastatiko $currDttm  sql20: $sql20";
            $debugTXT = $conn->real_escape_string($debugTXT);
            $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
            $conn->query($debugSQL);
        }
        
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
    
    
    $parSeiraId = "-1";
    $parNAME = "NO PARASTATIKO";
    $parnum = "0";
    $shortnamenum = "NONE";
    $isMyData ="0";
    $MyDataType ="0";
    $parSeiraName = "ΑΝΕΥ";
    $parEsodoExodo ="1";
    $PAROXOSID = "1";   //1  =NONE
    $isOpenTable = "0";
    $currOrderTblID = "2";
    $ParSeiraIsParoxos= "0";
    
    $sql100= "SELECT  t1.id, LEFT(t1.`name`,44), t1.lastnum, t1.shortname,  t1.seirastr, t1.directmydata,
                      t2.id AS tId, t2.valmult AS tMult, t2.mydata AS tMydata, t2.mydatatype AS tMydataType, t2.mydataXarakt AS tMydataXar,
                      t2.mydatarelevation AS tMydataRevation, t2.esex AS tEsex ,
                      t3.id AS grpId, t3.`name` AS grpName  , t3.opentables AS grpOpentables,  t1.paroxos AS parSeiraParoxos  
                  FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id LEFT JOIN pargroups t3 ON t1.fk_pargroups=t3.id
                  WHERE (t3.id='$currParGroup' OR t3.id='1') AND t2.stage=3 AND t2.isinvoice='$custIsInvoice' AND t1.isactive=1 AND t2.isactive=1 AND t3.isactive=1
                  ORDER BY id DESC LIMIT 1 ";
    
    if($DebugOnDelivery=="1"){
        $currDttm = getCurrentMysqlDateTime();
        $debugTXT = "RSF GoDeliveryParastatiko $currDttm  sql100: $sql100  ";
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
    
    
    
    
    $parNewNum = $parnum+1;
    $shortnamenum =$parShortName."-".$parNewNum;
    $sql28 = "UPDATE parseires SET lastnum='$parNewNum' WHERE id='$parSeiraId'";
    $conn->query($sql28);
    
    
    $newTotalNetVal = 0;
    $newTotalVatVal = 0;
    $newTotalGrossVal = 0;
    $newTotalNetVal = round($newTotalNetVal, 2);
    $newTotalVatVal = round($newTotalVatVal, 2);
    
    
    
    $RelParastatika = "";
    $relevantIds = "acc:".$accId;
    $accIds = $accId;
    // $curPostId =
    $currAccRemarks=".";
    
    $sql30="INSERT INTO parastatika (dttm,fk_parseires, parnum,`name`, relevant, cust_name,
                                    cust_afm, cust_prof, cust_address, cust_doy, relevant_ids, account_ids,
                                    tblname, waitername,fk_customers,postid,shortname,cust_city,
                                    remarks , fk_accounts ,  order_ids, mydata, mydatatype,  cust_country ,
                                    cust_branch , seiraname , issuedate , issuetime, totalnetval , totalvatammount ,
                                    totalgrossval, esodo , extuid , paroxosok,fk_tables)
                    VALUES ('$currDttm','$parSeiraId','$parNewNum','$parNAME','$RelParastatika','$custName',
                            '$custAFM','$custprof','$custaddress','$custDOY','$relevantIds','$accIds',
                            '$currTableName', '$currOrderWaiter','$currCustId','$curPostId','$shortnamenum','$custCity',
                            '$currAccRemarks','$accId','$relorderids','$isMyData','$MyDataType','$custCountry',
                            '$custBranch','$parSeiraName',DATE('$currDttm'),TIME('$currDttm'),'$newTotalNetVal','$newTotalVatVal',
                             '$newTotalGrossVal','$parEsodoExodo','','0','$currOrderTblID')";
    
    
    if($DebugOnDelivery=="1"){
        $currDttm = getCurrentMysqlDateTime();
        $myDebugData = "GoMakeParast $currDttm  sql30 ".$conn->real_escape_string($sql30);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    $conn->query($sql30);
    $newParastId = $conn->insert_id;
    
    $OLsArr = array();
    
    
    
    /*
     //                   0      1         2        3                4         5                                                     6                  7          8                9
     //           10                           11               12                         13
     //                                                          14                   15
     $sql35 = "SELECT t3.id,t4.`name`, t3.qty, t3.price,  t6.id AS vatId, t6.vatclass, ROUND(((t3.price*t6.val)/(100+t6.val)),2) AS vatAmmount,'0' AS isextra, t6.val AS vatVal, t8.id AS gId  ,
     t9.mydata AS mmMyData, t9.multsremarks,  t10.mydata AS itemMyData,   t6.mydatacat AS vatMyData  ,
     IF(t4.cashdep='0', t6.cashdep, t4.cashdep) AS LineCashDep   ,  t4.id AS itemId
     FROM accounts t1 LEFT JOIN  orders t2 ON t2.fk_accounts=t1.id LEFT JOIN  orderlines t3 ON t3.fk_orders=t2.id LEFT JOIN items t4 ON t3.fk_items=t4.id
     LEFT JOIN itemprices t5 ON (t3.fk_items=t5.fk_items AND  t3.fk_pricelists = t5.fk_pricelists) LEFT JOIN vat t6 ON t5.fk_vat=t6.id
     LEFT JOIN itemcats t7 ON t4.fk_itemcats=t7.id LEFT JOIN itemgroups t8 ON t7.fk_itemgroups=t8.id
     LEFT JOIN mm t9 ON t4.fk_mm=t9.id LEFT JOIN mydataitemcats t10 ON t4.fk_mydataitemcats=t10.id
     WHERE t1.id='$accId' AND t4.isticket='0'   ORDER BY t3.id  ";
     */
    
    
    
    //                   0      1         2        3                4         5                                                     6                  7          8                9
    //           10                           11               12                         13
    //                                                          14                   15
    $sql35 = "SELECT t3.id,   t4.`name`, t3.qty, t3.price,
                        IF(t5.fk_tameiakideps='1', t6.id,  t12.id) AS vatId ,
                        IF(t5.fk_tameiakideps='1',  t6.vatclass,  t12.vatclass) AS vatClass,
                        IF(t5.fk_tameiakideps='1',  ROUND(((t3.price*t6.val)/(100+t6.val)),2)  , ROUND(((t3.price*t12.val)/(100+t12.val)),2) )  AS vatAmmount,
                        '0' AS isextra,
                        IF(t5.fk_tameiakideps='1', t6.val ,t12.val) AS vatVal,
                        t8.id AS gId  ,
                        t9.mydata AS mmMyData, t9.multsremarks,  t10.mydata AS itemMyData,
                        IF(t5.fk_tameiakideps='1', t6.mydatacat, t12.mydatacat) AS vatMyData  ,
                        IF(t5.fk_tameiakideps='1', (SELECT depno from tameiakideps WHERE id=t6.fk_tameiakideps), (SELECT depno from tameiakideps WHERE id=t5.fk_tameiakideps)) AS LineCashDepNo   ,
                        t4.id AS itemId , '1' AS Remarkid ,   'X' AS futureuse1 , 'X' AS futureuse2 , 'X' AS futureuse3 
                        FROM accounts t1 LEFT JOIN  orders t2 ON t2.fk_accounts=t1.id LEFT JOIN  orderlines t3 ON t3.fk_orders=t2.id LEFT JOIN items t4 ON t3.fk_items=t4.id
                        LEFT JOIN itemprices t5 ON (t3.fk_items=t5.fk_items AND  t3.fk_pricelists = t5.fk_pricelists) LEFT JOIN vat t6 ON t5.fk_vat=t6.id
                        LEFT JOIN itemcats t7 ON t4.fk_itemcats=t7.id LEFT JOIN itemgroups t8 ON t7.fk_itemgroups=t8.id
                        LEFT JOIN mm t9 ON t4.fk_mm=t9.id LEFT JOIN mydataitemcats t10 ON t4.fk_mydataitemcats=t10.id
                        LEFT JOIN tameiakideps t11 ON t5.fk_tameiakideps=t11.id  LEFT JOIN vat t12 ON t11.fk_vat=t12.id
    WHERE t1.id='$accId'  ";
    
    if($PRINT_ZEROLINES=="0"){$sql35 .="  AND t3.price!=0 ";   }
    
    
    $sql35 .=" AND t4.isticket='0'   ORDER BY t3.id ";
    
    
    

    
    if($DebugOnDelivery=="1"){
        $currDttm = getCurrentMysqlDateTime();
        $myDebugData = "GoMakeParast $currDttm  sql35 ".$conn->real_escape_string($sql35);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    
    $rs35 = $conn->query($sql35);
    while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
        $row35[20] = array();
        array_push($OLsArr, $row35);
    }
    $rs35->free();
    
    
    //--------------------------
    
    $OLsArrSize = sizeof($OLsArr);
    for ($ol=0; $ol< $OLsArrSize; $ol++){
        $currOLId = $OLsArr[$ol][0];
        $currVatId = $OLsArr[$ol][4];   //new calc
        $currVatClass = $OLsArr[$ol][5];
        $currVatVal = $OLsArr[$ol][8];
        $currItemGrouId = $OLsArr[$ol][9];
        $currMydataMMid = $OLsArr[$ol][10];
        if($OLsArr[$ol][11]=="0"){$currMydataMMid="1";}
        $currMydataVatid = $OLsArr[$ol][13];
        $currLineCashDep = $OLsArr[$ol][14];
        
        $sql37 = "SELECT t1.id,t1.`name`,t1.qty,t1.price,'$currVatId' as vatId, '$currVatClass' as vatClass, ROUND(((price*$currVatVal)/(100+$currVatVal)),2) AS vatAmmount, '1' AS isextra,
                                   '$currVatVal' AS vatVal, '$currItemGrouId',
                                   '$currMydataMMid','999', t3.mydata AS remarkMydata, '$currMydataVatid'  ,  '$currLineCashDep'   ,'1' AS itemId,  t2.id AS RemarkId
                            FROM con_ol_remarks  t1 LEFT JOIN remarks t2 ON t1.fk_remarks=t2.id   LEFT JOIN mydataitemcats t3 ON t2.fk_mydataitemcats=t3.id
                            WHERE t1.fk_orderlines='$currOLId'";
        if($PRINT_ZEROLINES=="0"){$sql37 .="  AND t1.price!=0 ";   }
        $OLsArr[$ol][20] = array();
        
        
        if($DebugOnDelivery=="1"){
            $currDttm = getCurrentMysqlDateTime();
            $myDebugData = "GoMakeParast $currDttm  sql37 ".$conn->real_escape_string($sql37);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }
        
        
        $rs37 = $conn->query($sql37);
        while ($row37 = $rs37->fetch_array(MYSQLI_NUM)) {
            array_push(($OLsArr[$ol][20]), $row37);
        }
        $rs37->free();
    }
    
    
    
    
    
    //-----------------------
    
    
    $OLsArrSize = sizeof($OLsArr);
    $ParLinesArr = array();
    
    
    if($CONCNTRTREMS_INPARAST=="0"){
        //IF REMARKS AS SEPERATE LINES IN PARASTATIKO
        for ($ol=0; $ol< $OLsArrSize; $ol++){
            array_push($ParLinesArr, $OLsArr[$ol]);
            
            $olRemArrSize = sizeof($OLsArr[$ol][16]);
            for ($remln=0; $remln< $olRemArrSize; $remln++){
                array_push($ParLinesArr, $OLsArr[$ol][16][$remln]);
            }
        }//end for ol2
        
        
        
        
        if($DebugOnDelivery=="1"){
            $debugArr = json_encode($ParLinesArr);
            $myDebugData = "GoMakeParast $currDttm  $ParLinesArr ".$conn->real_escape_string($debugArr);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }
        
        
        
        
        
    }else{
        //IF REMARKS CONCENTRATE IN PARLINE WITH ITEM
        for ($ol=0; $ol< $OLsArrSize; $ol++){
            $cullParLine= array();
            $cullParLine = $OLsArr[$ol];
            
            $currParLineDescription = $OLsArr[$ol][1];
            $currParLinePrice = $OLsArr[$ol][3];
            
            $olRemArrSize = sizeof($OLsArr[$ol][16]);
            for ($remln=0; $remln< $olRemArrSize; $remln++){
                $currParLineDescription .= mb_substr($OLsArr[$ol][16][$remln][1],0,6);
                $currParLinePrice += $OLsArr[$ol][10][$remln][3];
            }
            $cullParLine[1] = $currParLineDescription;
            $cullParLine[3] = $currParLinePrice;
            array_push($ParLinesArr, $cullParLine);
        }//end for ol2
    }  //end if($CONCNTRTREMS_INPARAST=="0")
    $OLsArr= array();
    
    
    
    
    
    
    
    
    
    $ParLinesArrSize = sizeof($ParLinesArr);
    for ($pl=0; $pl< $ParLinesArrSize; $pl++){
        $pOLid =  $ParLinesArr[$pl][0];
        $pOLname =  mb_substr($ParLinesArr[$pl][1],0,44);
        $pOLqty =  $ParLinesArr[$pl][2];
        $pOLprice=  $ParLinesArr[$pl][3];
        $pOLvatid =  $ParLinesArr[$pl][4];
        $pOLvatclass =  $ParLinesArr[$pl][5];
        $pOLvatammount =  $ParLinesArr[$pl][6];
        $pOLisextra =  $ParLinesArr[$pl][7];
        $pOLvatval =  $ParLinesArr[$pl][8];
        $currItemGrouId = $ParLinesArr[$pl][9];
        
        $currItemMyDataMMCat = $ParLinesArr[$pl][10];
        if($pl==0){$prevItemMyDataMMCat = $currItemMyDataMMCat;}
        
        $currItemMyDataItemCat = $ParLinesArr[$pl][12];
        
        $currItemMyDataVatCat = $ParLinesArr[$pl][13];
        $currLineCashDep = $ParLinesArr[$pl][14];
        $currItemId = $ParLinesArr[$pl][15];
        $currRemarkId = $ParLinesArr[$pl][16];
        
        if($currItemId=="1"  && $currRemarkId>1){
            $currItemMyDataMMCat = $prevItemMyDataMMCat;
        }
        
        $currLineNum = $pl+1;
        $currLineNetVal = $pOLprice - $pOLvatammount;
        
        $ParLinesInsertSqlSTR ="INSERT INTO parlines (fk_parastatika,fk_orderlines,itemname,qty,price,fk_vat,vatclass,vatammount,isextra,vatval,fk_itemgroups,
                                        mydataitemcat, mydatavatcat,mydatammcat, cashdep , fk_items,
                                        linenum, linetype, esodo, netval,fk_remarks,parlineopen) VALUES
                                        ('$newParastId','$pOLid','$pOLname','$pOLqty','$pOLprice','$pOLvatid','$pOLvatclass','$pOLvatammount','$pOLisextra','$pOLvatval','$currItemGrouId',
                                        '$currItemMyDataItemCat','$currItemMyDataVatCat','$currItemMyDataMMCat', '$currLineCashDep' ,'$currItemId',
                                        '$currLineNum','1','$parEsodoExodo','$currLineNetVal','$currRemarkId','0')" ;
        
        $conn->query($ParLinesInsertSqlSTR);
        $prevItemMyDataMMCat = $currItemMyDataMMCat;
    }
    
    
    
    //UPDATE TOTALS IN PARASTATIKO
    
    $parTotalNet = "0";
    $parTotalVat = "0";
    $parTotalGross = "0";
    $sql60 = "SELECT SUM(price), SUM(vatammount), SUM(netval) FROM parlines WHERE fk_parastatika='$newParastId'";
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
    
    
    
    
    
    
    
    //PAYMENTS--------------------------------
    
    $PayWaiterId = $PayArr[0][4];
    $sql40 = "INSERT INTO payments (dttm,fk_waiters,fk_accounts,parastatika_ids,ol_ids,fk_customers,fk_parastatika)
               VALUES ('$currDttm','$PayWaiterId','$accId','$newParastId','0','$currCustId','$newParastId')";
    
    if($DebugOnDelivery=="1"){
        $debugTXT = "RSF GoDeliveryParastatiko sql40: $sql40  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $conn->query($sql40);
    $newPaymentId = $conn->insert_id;
    
    $PayArrSize = sizeof($PayArr);
    for ($p=0; $p< $PayArrSize; $p++){
        $currPaytypeId = $PayArr[$p][0];
        $currAmmount = $PayArr[$p][2];
        $currTips = $PayArr[$p][3];
        
        $sql45 = "INSERT INTO paymentlines (ammount,fk_payments,fk_paytypes,tips) VALUES ('$currAmmount','$newPaymentId','$currPaytypeId','$currTips')";
        if($DebugOnDelivery=="1"){
            $debugTXT = "RSF GoDeliveryParastatiko sql45: $sql45  ";
            $debugTXT = $conn->real_escape_string($debugTXT);
            $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
            $conn->query($debugSQL);
        }
        
        $conn->query($sql45);
    }
    
    
    //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
    //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
    
    if($DebugOnDelivery=="1"){
        $currDttm = getCurrentMysqlDateTime();
        $debugTXT = "RSF GoDeliveryParastatiko CON-CLOSE  $currDttm  newParastId:$newParastId   isMyData:$isMyData   PAROXOSID:$PAROXOSID ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    $conn->close();
    
   // $DebugOnDelivery="0";
    if($PAROXOSID>1){$isMyData="0";}
    
    $replyParArr  =array();
    $replyParArr[0] = $newParastId;
    $replyParArr[1] = $isMyData;
    $replyParArr[2] = $PAROXOSID;
    
    return $replyParArr;
    
}
//require ("morefunctions.php");








?>