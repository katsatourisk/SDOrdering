<?php







function   GoMakeAkyrotikoOnIssuedParast($InParastId, $inStage="9",$inRemarks=""){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $DebugOnIssAcc="0";
    
    
    
    $InParastId =  $conn->real_escape_string($InParastId);
    $inStage=  $conn->real_escape_string($inStage);
    $inRemarks=  $conn->real_escape_string($inRemarks);
    
    
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    if($DebugOnIssAcc=="1"){
        $debugTXT = "RSF GoMakeAkyrotikoOnIssuedParast ########   ParId: $InParastId    ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    $RelParastatika = "NONE";
    $currParGroup = "0";
    
    $PAROXOSID = "1";   //1  =NONE
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    
    
    $sql10 = "SELECT t1.id, CONCAT(t1.shortname,'-',t1.parnum) AS parNum ,  t2.fk_pargroups AS pargroupId
        FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id
             WHERE t1.id='$InParastId'";    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $RelParastatika  = $row10[1];
        $currParGroup  = $row10[2];
    }
    $rs10->free();
    
    
    
    
    
    
    $parSeiraId = "-1";
    $parNAME = "NO PARASTATIKO";
    $parnum = "0";
    $shortnamenum = "NONE";
    $isMyData ="0";
    $MyDataType ="0";
    $parSeiraName = "ΑΝΕΥ";
    $parEsodoExodo ="1";
    $IsIssuedToTameiaki = "0";
    
    
    $sql25 = "SELECT t1.id,LEFT(t1.`name`,44),t1.lastnum,t1.shortname , t2.mydata AS typeMyData , t2.mydatatype AS typeMyDataType ,
                t1.seirastr , t2.esex  ,  t3.opentables ,  t3.isECR
              FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id  LEFT JOIN pargroups t3 ON t1.fk_pargroups=t3.id
              WHERE t1.isactive=1 AND t2.isactive=1  AND t3.isactive=1 AND t2.stage='8' AND t2.isinvoice=0 AND t1.fk_pargroups='$currParGroup' 
              ORDER BY t1.id LIMIT 1";
  
    
    if($PAROXOSID=="1"){
    $sql25 = "SELECT t1.id,LEFT(t1.`name`,44),t1.lastnum,t1.shortname , t2.mydata AS typeMyData , t2.mydatatype AS typeMyDataType ,
                t1.seirastr , t2.esex  ,  t3.opentables ,  t3.isECR
              FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id  LEFT JOIN pargroups t3 ON t1.fk_pargroups=t3.id
                WHERE t1.isactive=1 AND t2.isactive=1  AND t3.isactive=1 AND t2.stage='$inStage' AND t1.fk_pargroups='$currParGroup'  ";
    $sql25 .= " ORDER BY t1.id LIMIT 1";
    }
    
    
     if($DebugOnIssAcc=="1"){
     $myDebugData = "GoMakeAkyrotikoOnIssuedParast sql25 ".$conn->real_escape_string($sql25);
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
    
    
    if($DebugOnIssAcc=="1"){
        $debugTXT = "RSF GoMakeParastatiko parSeiraId:$parSeiraId    currStage:$inStage   custIsInvoice:$custIsInvoice";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $newParastId = "0";
    if($parSeiraId>0){
        $parNewNum = $parnum+1;
        $shortnamenum =$parShortName."-".$parNewNum;
        $sql28 = "UPDATE parseires SET lastnum='$parNewNum' WHERE id='$parSeiraId'";
        $conn->query($sql28);
        
        $newRemarks = $inRemarks."   ".$RelParastatika;
        
        
        $sql30="INSERT INTO parastatika (dttm,fk_parseires, parnum,`name`, relevant, cust_name,
                                    cust_afm, cust_prof, cust_address, cust_doy, relevant_ids, account_ids,
                                    tblname, waitername,fk_customers,postid,shortname,cust_city,
                                    remarks , fk_accounts ,  order_ids, mydata, mydatatype,  cust_country ,
                                    cust_branch , seiraname , issuedate , issuetime, totalnetval , totalvatammount ,
                                    totalgrossval, esodo , extuid , paroxosok,fk_tables)
                    SELECT '$currDttm','$parSeiraId','$parNewNum','$parNAME','$RelParastatika',cust_name,
                            cust_afm,cust_prof,cust_address,cust_doy,'$InParastId',account_ids,
                            tblname, waitername,fk_customers,postid,'$shortnamenum',cust_city,
                            '$newRemarks',fk_accounts,order_ids,'$isMyData','$MyDataType','$custCountry',
                            cust_branch,'$parSeiraName',DATE('$currDttm'),TIME('$currDttm'),totalnetval,totalvatammount,
                             totalgrossval,'$parEsodoExodo','','0',fk_tables
                              FROM parastatika WHERE id='$InParastId'";
        
        
        $conn->query($sql30);
        $newParastId = $conn->insert_id;
        
        
        $ParLinesSQL = "INSERT INTO parlines (fk_parastatika,fk_orderlines,itemname,qty,price,fk_vat,vatclass,vatammount,isextra,vatval,fk_itemgroups,
                                        mydataitemcat, mydatavatcat,mydatammcat, cashdep , fk_items,
                                        linenum, linetype, esodo, netval, fk_remarks)
                                  SELECT '$newParastId',fk_orderlines,itemname,qty,price,fk_vat,vatclass,vatammount,isextra,vatval,fk_itemgroups,
                                        mydataitemcat, mydatavatcat,mydatammcat, cashdep , fk_items,
                                        linenum, linetype, esodo, netval, fk_remarks 
                                  FROM parlines WHERE fk_parastatika='$InParastId' AND iscanceled=0  ";
        /*
         if($DebugOnIssAcc=="1"){
         $debugTXT = "RSF GoFinalParastatiko ParLinesSQL: $ParLinesSQL  ";
         $debugTXT = $conn->real_escape_string($debugTXT);
         $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
         $conn->query($debugSQL);
         }
         */
        
        
        $conn->query($ParLinesSQL);
        
        
        
        
        $sql40 = "UPDATE parastatika SET iscanceled='1' WHERE  id='$InParastId'";
        $conn->query($sql40);
        
        $sql45 = "UPDATE parlines SET iscanceled='1'  WHERE  fk_parastatika='$InParastId'";
        $conn->query($sql45);
        
        
    }//end if($parSeiraId>0){
    
    
    //***************************************************************************************
    
    
    
    //PAYMENTS--------------------------------
    
    //$PayWaiterId = $PayArr[0][4];
    /*
     $sql40 = "INSERT INTO payments (dttm,fk_waiters,fk_accounts,parastatika_ids,ol_ids,fk_customers,fk_parastatika)
     VALUES ('$currDttm','$PayWaiterId','$currAccountId','$newParastId','0','$currCustId','$newParastId')";
     */
    $sql40 = "INSERT INTO payments (dttm,fk_waiters,fk_accounts,parastatika_ids,ol_ids,fk_customers,fk_parastatika)
               SELECT '$currDttm',fk_waiters,fk_accounts,'$newParastId','0','1','$newParastId'
                FROM payments WHERE fk_parastatika='$InParastId'";
    
    if($DebugOnIssAcc=="1"){
        $debugTXT = "RSF GoMakeAkyrotikoOnIssuedParast sql40: $sql40  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $conn->query($sql40);
    $newPaymentId = $conn->insert_id;
    
    
    $inApodeixiPaymentId = "1";
    $sql48 = "SELECT id,dttm FROM payments WHERE fk_parastatika=$InParastId";
    $rs48 = $conn->query($sql48);
    while ($row48 = $rs48->fetch_array(MYSQLI_NUM)) {
        $inApodeixiPaymentId = $row48[0];
    }
    $rs48->free();
    
    
    
    
    
    
    $sql45 = "INSERT INTO paymentlines (ammount,fk_payments,fk_paytypes,tips,isactive)
              SELECT ammount,'$newPaymentId',fk_paytypes,tips,'1'  FROM paymentlines
                 WHERE fk_payments = $inApodeixiPaymentId";
    
    if($DebugOnIssAcc=="1"){
        $debugTXT = "RSF GoMakeAkyrotikoOnIssuedParast sql45: $sql45  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $conn->query($sql45);
    
    
    
    //*************************************************************************************
    
    
    
    
    
    
    $conn->close();
    
    
    //$DebugOnIssAcc="0";
    if($PAROXOSID>1){$isMyData="0";}
    
    $replyParArr  =array();
    $replyParArr[0] = $newParastId;
    $replyParArr[1] = $isMyData;
    $replyParArr[2] = $PAROXOSID;
    
    return $replyParArr;
    
}








?>