<?php





function TimologioApoApodeixiLianikis($inApodeixiId, $inNewCustomerId, $ECRApNumToCancel){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $DebugOnTimApod="0";
    
    $currDttm = getCurrentMysqlDateTime();
    
    $inApodeixiId =  $conn->real_escape_string($inApodeixiId);
    $inNewCustomerId=  $conn->real_escape_string($inNewCustomerId);
    
    
    
    $PRINT_ZEROLINES = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PRINT_ZEROLINES';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_ZEROLINES = $row100[1];     }
    $rs100->free();
    
    
    $currParGroup = "0";
    $RelevantFromDB = "ΑΠΟΔ.ΛΙΑΝΙΚΗΣ";
    $sql10 = "SELECT t1.id, CONCAT(t2.shortname,'-',t1.parnum) AS ParNum, t3.id AS parGroupId 
             FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN pargroups t3 ON t2.fk_pargroups=t3.id
             WHERE t1.id=$inApodeixiId ";
    
    if($DebugOnTimApod=="1"){
        $debugTXT = "RSF TimologioApoApodeixiLianikis sql10: $sql10 ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currParGroup = $row10[2];
        $RelevantFromDB =  $row10[1];
    }
    $rs10->free();
    
    
    
    if($DebugOnTimApod=="1"){
        $debugTXT = "RSF TimologioApoApodeixiLianikis ########   ParId: $inApodeixiId     currParGroup:$currParGroup  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    $RelParastatika = $RelevantFromDB;
    if($currParGroup=="10" || $currParGroup=="11"){   $RelParastatika = "ΑΠ.ΤΑΜΕΙΑΚΗΣ ".$ECRApNumToCancel;  }
        
    
    
    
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
    $ParSeiraIsParoxos = "0";
    
    
    
    $sql100= "SELECT  t1.id, LEFT(t1.`name`,44), t1.lastnum, t1.shortname,  t1.seirastr, t1.directmydata,
                      t2.id AS tId, t2.valmult AS tMult, t2.mydata AS tMydata, t2.mydatatype AS tMydataType, t2.mydataXarakt AS tMydataXar,
                      t2.mydatarelevation AS tMydataRevation, t2.esex AS tEsex ,
                      t3.id AS grpId, t3.`name` AS grpName  , t3.opentables AS grpOpentables, t1.paroxos AS parSeiraParoxos
                  FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id LEFT JOIN pargroups t3 ON t1.fk_pargroups=t3.id
                  WHERE (t3.id='1' OR t3.id='$currParGroup') AND t2.stage=3 AND t2.isinvoice=1 AND t1.isactive=1 AND t2.isactive=1 AND t3.isactive=1
                  ORDER BY t1.id DESC LIMIT 1";
    
    if($DebugOnTimApod=="1"){
        $debugTXT = "RSF TimologioApoApodeixiLianikis sql100: $sql100  ";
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
    
    if($inNewCustomerId!="1"){
        $sql20="SELECT t1.id, t1.`name`, t2.isinvoice, IFNULL(t1.afm,''),IFNULL(t1.doy,''),IFNULL(t1.profession,''),IFNULL(t1.address,''), IFNULL(t1.city,''),
            IFNULL(addressnum,'0'),  IFNULL(countrycode,'GR'), IFNULL(ypokat,'0')
            FROM (customers t1 LEFT JOIN customertypes t2 ON t1.fk_customertypes=t2.id) WHERE t1.id='$inNewCustomerId'";
        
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
    
    
    $newRemarks = "ΤΙΜΟΛΟΓΙΟ ΣΕ ΑΝΤΙΚΑΤΑΣΤΑΣΗ ΑΠΟΔΕΙΞΗΣ ΛΙΑΝΙΚΗΣ ".$RelParastatika;
    $newParastId = "0";
    $sql30="INSERT INTO parastatika (dttm,fk_parseires, parnum,`name`, relevant, cust_name,
                                    cust_afm, cust_prof, cust_address, cust_doy, relevant_ids, account_ids,
                                    tblname, waitername,fk_customers,postid,shortname,cust_city,
                                    remarks , fk_accounts ,  order_ids, mydata, mydatatype,  cust_country ,
                                    cust_branch , seiraname , issuedate , issuetime, totalnetval , totalvatammount ,
                                    totalgrossval, esodo , extuid , paroxosok,fk_tables)
                    SELECT '$currDttm','$parSeiraId','$parNewNum','$parNAME','$RelParastatika','$custName',
                            '$custAFM','$custprof','$custaddress','$custDOY','0','0',
                            tblname, waitername,'$inNewCustomerId',postid,'$shortnamenum','$custCity',
                            '$newRemarks',fk_accounts,order_ids,'$isMyData','$MyDataType','$custCountry',
                            '$custBranch','$parSeiraName',DATE('$currDttm'),TIME('$currDttm'),totalnetval,totalvatammount,
                             totalgrossval,'$parEsodoExodo','','0',fk_tables
                              FROM parastatika WHERE id='$inApodeixiId'";
    

    if($DebugOnTimApod=="1"){
        $myDebugData = "GoMakeParast sql30 ".$conn->real_escape_string($sql30);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    $conn->query($sql30);
    $newParastId = $conn->insert_id;
    
    $ParLinesSQL = "INSERT INTO parlines (fk_parastatika,fk_orderlines,itemname,qty,price,fk_vat,vatclass,vatammount,isextra,vatval,fk_itemgroups,
                                        mydataitemcat, mydatavatcat,mydatammcat, cashdep , fk_items,
                                        linenum, linetype, esodo, netval,fk_remarks)
                                  SELECT '$newParastId',fk_orderlines,itemname,qty,price,fk_vat,vatclass,vatammount,isextra,vatval,fk_itemgroups,
                                        mydataitemcat, mydatavatcat,mydatammcat, cashdep , fk_items,
                                        linenum, linetype, esodo, netval, fk_remarks 
                                  FROM parlines WHERE fk_parastatika='$inApodeixiId' AND iscanceled=0  ";
    if($PRINT_ZEROLINES=="0"){$ParLinesSQL .="  AND price!=0 ";   }
    
    
    if($DebugOnTimApod=="1"){
        $debugTXT = "RSF TimologioApoApodeixiLianikis ParLinesSQL: $ParLinesSQL  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    $conn->query($ParLinesSQL);
    
    
    
    //PAYMENTS--------------------------------
    
    //$PayWaiterId = $PayArr[0][4];
    /*
     $sql40 = "INSERT INTO payments (dttm,fk_waiters,fk_accounts,parastatika_ids,ol_ids,fk_customers,fk_parastatika)
     VALUES ('$currDttm','$PayWaiterId','$currAccountId','$newParastId','0','$currCustId','$newParastId')";
     */
    $sql40 = "INSERT INTO payments (dttm,fk_waiters,fk_accounts,parastatika_ids,ol_ids,fk_customers,fk_parastatika)
               SELECT '$currDttm',fk_waiters,fk_accounts,'$newParastId','0','$inNewCustomerId','$newParastId'
                FROM payments WHERE fk_parastatika='$inApodeixiId'";
    
    if($DebugOnTimApod=="1"){
        $debugTXT = "RSF TimologioApoApodeixiLianikis sql40: $sql40  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $conn->query($sql40);
    $newPaymentId = $conn->insert_id;
    
    
    $inApodeixiPaymentId = "1";
    $sql48 = "SELECT id,dttm FROM payments WHERE fk_parastatika=$inApodeixiId";
    $rs48 = $conn->query($sql48);
    while ($row48 = $rs48->fetch_array(MYSQLI_NUM)) {
        $inApodeixiPaymentId = $row48[0];
    }
    $rs48->free();
    
    
    
    
    
    
    $sql45 = "INSERT INTO paymentlines (ammount,fk_payments,fk_paytypes,tips,isactive)
              SELECT ammount,'$newPaymentId',fk_paytypes,tips,'1'  FROM paymentlines  
                 WHERE fk_payments = $inApodeixiPaymentId";
    
    if($DebugOnTimApod=="1"){
        $debugTXT = "RSF TimologioApoApodeixiLianikis sql45: $sql45  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $conn->query($sql45);
    
    //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
    //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
    
    
    
    
    
    $sql50 = "INSERT INTO parastrelevant  (fk_parastatika,relparid,relparnum)
              SELECT '$newParastId', id,  shortname FROM parastatika
              WHERE id =$inApodeixiId    ";
    
    if($DebugOnTimApod=="1"){
        $myDebugData = "GoMakeParast sql50 ".$conn->real_escape_string($sql50);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
    
    $conn->query($sql50);
    
    
    
    
    
    $conn->close();
    
    //$DebugOnTimApod="0";
    if($PAROXOSID>1){$isMyData="0";}
    
    $replyParArr  =array();
    $replyParArr[0] = $newParastId;
    $replyParArr[1] = $isMyData;
    $replyParArr[2] = $PAROXOSID;
    
    return $replyParArr;
    
    
    
    
}








?>