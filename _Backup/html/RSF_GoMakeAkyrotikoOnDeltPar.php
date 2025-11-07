<?php



function   GoMakeAkyrotikoOnDeltPar($InParastIdArr, $inParlinesIdArr = array(), $inPayArr=array(), $inStage="7",  $inRemarks=""){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $DebugOnIssAkDpar="0";
    
    $currDttm = getCurrentMysqlDateTime();
    
    $InParastIdArrSize = sizeof($InParastIdArr);
    $inParlinesIdArrSize = sizeof($inParlinesIdArr);
    
    $InParastIdArrSTR = implode (",", $InParastIdArr);
    $inParlinesIdArrSTR = implode (",", $inParlinesIdArr);
    
    $inRemarks=  $conn->real_escape_string($inRemarks);
    
    
    if($DebugOnIssAkDpar=="1"){
        $debugTXT = "RSF GoMakeAkyrotikoOnDeltPar ########   InParastIdArrSize: $InParastIdArrSize      inParlinesArrSize: $inParlinesIdArrSize  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $RelParastatikaIdArr = array();
    $RelParastShortNames =  array();
    $currParGroup = "0";

    $sql10 = "SELECT t1.id, t1.shortname ,  t2.fk_pargroups AS pargroupId
        FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id
             WHERE ";
    
    if($InParastIdArrSize>0 && $inParlinesIdArrSize==0){
        $sql10 .= " t1.id IN ($InParastIdArrSTR) " ;
    }
    
    if($InParastIdArrSize==0 && $inParlinesIdArrSize>0){
        $sql10 .= " t1.id IN (  SELECT DISTINCT(fk_parastatika) FROM parlines WHERE id IN($inParlinesIdArrSTR) )   " ;
    }
    
    
    if($DebugOnIssAkDpar=="1"){
        $myDebugData = "GoMakeAkyrotikoOnDeltPar sql10 ".$conn->real_escape_string($sql10);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
    }
        
        
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($RelParastatikaIdArr, $row10[0]);
        array_push($RelParastShortNames, $row10[1]);
        $currParGroup  = $row10[2];
    }
    $rs10->free();
    
    $RelParastatikaIdArrSTR = implode (",", $RelParastatikaIdArr);
    $RelParastShortNamesSTR = implode (",", $RelParastShortNames);
    
    

    
    
    
    $parSeiraId = "-1";
    $parNAME = "NO PARASTATIKO";
    $parnum = "0";
    $shortnamenum = "NONE";
    $isMyData ="0";
    $MyDataType ="0";
    $parSeiraName = "ΑΝΕΥ";
    $parEsodoExodo ="1";
    $PAROXOSID = "1";   //1  =NONE
    $IsIssuedToTameiaki = "0";
    $custIsInvoice="0";
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    $sql25 = "SELECT t1.id,LEFT(t1.`name`,44),t1.lastnum,t1.shortname , t2.mydata AS typeMyData , t2.mydatatype AS typeMyDataType ,
                t1.seirastr , t2.esex  ,  t3.opentables ,  t3.isECR
              FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id  LEFT JOIN pargroups t3 ON t1.fk_pargroups=t3.id
                WHERE t1.isactive=1 AND t2.isactive=1  AND t3.isactive=1 AND t2.stage='$inStage' AND t1.fk_pargroups='$currParGroup'  ";
    $sql25 .= " ORDER BY t1.id LIMIT 1";
    
    
    
     if($DebugOnIssAkDpar=="1"){
     $myDebugData = "GoMakeAkyrotikoOnDeltPar sql25 ".$conn->real_escape_string($sql25);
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
    
    
    if($DebugOnIssAkDpar=="1"){
        $debugTXT = "RSF GoMakeAkyrotikoOnDeltPar parSeiraId:$parSeiraId    currStage:$inStage   custIsInvoice:$custIsInvoice";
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
        
        
        
        
        $sql30="INSERT INTO parastatika (dttm,fk_parseires, parnum,`name`, relevant, cust_name,
                                    cust_afm, cust_prof, cust_address, cust_doy, relevant_ids, account_ids,
                                    tblname, waitername,fk_customers,postid,shortname,cust_city,
                                    remarks , fk_accounts ,  order_ids, mydata, mydatatype,  cust_country ,
                                    cust_branch , seiraname , issuedate , issuetime, totalnetval , totalvatammount ,
                                    totalgrossval, esodo , extuid , paroxosok,fk_tables)
                    SELECT '$currDttm','$parSeiraId','$parNewNum','$parNAME','$RelParastShortNamesSTR',cust_name,
                            cust_afm,cust_prof,cust_address,cust_doy,'$RelParastatikaIdArrSTR',account_ids,
                            tblname, waitername,fk_customers,postid,'$shortnamenum',cust_city,
                            remarks,fk_accounts,order_ids,'$isMyData','$MyDataType','$custCountry',
                            cust_branch,'$parSeiraName',DATE('$currDttm'),TIME('$currDttm'),totalnetval,totalvatammount,
                             totalgrossval,'$parEsodoExodo','','0',fk_tables
                              FROM parastatika WHERE";
        if($InParastIdArrSize>0 && $inParlinesIdArrSize==0){
            $sql30 .= " id IN ($InParastIdArrSTR) LIMIT 1" ;
        }
        
        if($InParastIdArrSize==0 && $inParlinesIdArrSize>0){
            $sql30 .= " id IN (  SELECT DISTINCT(fk_parastatika) FROM parlines WHERE id IN($inParlinesIdArrSTR) )     LIMIT 1 " ;
        }
        
        
        if($DebugOnIssAkDpar=="1"){
            $myDebugData = "GoMakeAkyrotikoOnDeltPar sql30 ".$conn->real_escape_string($sql30);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }
        
        
        
        $conn->query($sql30);
        $newParastId = $conn->insert_id;
        
        
        $ParLinesSQL = "INSERT INTO parlines (fk_parastatika,fk_orderlines,itemname,qty,price,fk_vat,vatclass,vatammount,isextra,vatval,fk_itemgroups,
                                        mydataitemcat, mydatavatcat,mydatammcat, cashdep , fk_items,
                                        linenum, linetype, esodo, netval, fk_remarks)
                                  SELECT '$newParastId',fk_orderlines,itemname,qty,price,fk_vat,vatclass,vatammount,isextra,vatval,fk_itemgroups,
                                        mydataitemcat, mydatavatcat,mydatammcat, cashdep , fk_items,
                                        linenum, linetype, esodo, netval, fk_remarks
                                  FROM parlines WHERE  iscanceled=0 AND  ";
        
        if($InParastIdArrSize>0 && $inParlinesIdArrSize==0){
            $ParLinesSQL .= " fk_parastatika IN ($InParastIdArrSTR)" ;
        }
        
        if($InParastIdArrSize==0 && $inParlinesIdArrSize>0){
            $ParLinesSQL .= " id IN (  $inParlinesIdArrSTR  )  " ;
        }
        
        
        if($DebugOnIssAkDpar=="1"){
            $myDebugData = "GoMakeAkyrotikoOnDeltPar ParLinesSQL ".$conn->real_escape_string($ParLinesSQL);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }
        
        $conn->query($ParLinesSQL);
        
        
        
        
        //OK Fix Relevant
        
        if($InParastIdArrSize>0 && $inParlinesIdArrSize==0){
            $sql50 = "INSERT INTO parastrelevant  (fk_parastatika,relparid,relparnum)
              SELECT '$newParastId', id, shortname FROM parastatika
              WHERE id IN ($InParastIdArrSTR) AND iscanceled=0   ";
            
            
            if($DebugOnIssAkDpar=="1"){
                $myDebugData = "GoMakeAkyrotikoOnDeltPar sql50 ".$conn->real_escape_string($sql50);
                $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
                $conn->query($mydebugsql);
            }
            
            $conn->query($sql50);
        }
        
        
        
        if($InParastIdArrSize==0 && $inParlinesIdArrSize>0){
            
            $tempRelParIdsArr = array("0");
            $sql52 = "SELECT DISTINCT(fk_parastatika),count(id) FROM parlines WHERE id IN ($inParlinesIdArrSTR) ";
            $rs52 = $conn->query($sql52);
            while ($row52 = $rs52->fetch_array(MYSQLI_NUM)) {
                array_push($tempRelParIdsArr, $row52[0]);
            }
            $rs52->free();
            
            $tempRelParIdsArrSTR = implode(',', $tempRelParIdsArr);
            
            $sql50 = "INSERT INTO parastrelevant  (fk_parastatika,relparid,relparnum)
              SELECT '$newParastId', id, shortname FROM parastatika
              WHERE id IN ($tempRelParIdsArrSTR) AND iscanceled=0   ";
            
            if($DebugOnIssAkDpar=="1"){
                $myDebugData = "GoMakeAkyrotikoOnDeltPar sql50 ".$conn->real_escape_string($sql50);
                $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
                $conn->query($mydebugsql);
            }
            
            
            $conn->query($sql50);
        }

        
        
        
        
        /*
        $sql50 = "INSERT INTO parastrelevant  (fk_parastatika,relparid,relparnum)
              SELECT '$newParastId', id, shortname FROM parastatika
              WHERE id IN ($inParlinesIdArrSTR) AND iscanceled=0   ";
        $conn->query($sql50);
        
        
        if($DebugOnIssAkDpar=="1"){
            $myDebugData = "GoMakeAkyrotikoOnDeltPar sql50 ".$conn->real_escape_string($sql50);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }
        */
        
        //OK Fix Totals
        $sql52 = "UPDATE parastatika t1 SET 
                      totalgrossval = (SELECT SUM(price) FROM parlines WHERE fk_parastatika=t1.id),
                      totalvatammount = (SELECT SUM(vatammount) FROM parlines WHERE fk_parastatika=t1.id)
                  WHERE t1.id=$newParastId   ";
        
        $conn->query($sql52);
        
        $sql53 = "UPDATE parastatika t1 SET  totalnetval = totalgrossval-totalvatammount  
                  WHERE t1.id=$newParastId   ";
        
        $conn->query($sql53);
        
        
        
        
        /*
         if($DebugOnIssAkDpar=="1"){
         $debugTXT = "RSF GoFinalParastatiko ParLinesSQL: $ParLinesSQL  ";
         $debugTXT = $conn->real_escape_string($debugTXT);
         $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
         $conn->query($debugSQL);
         }
         */
        
        
       
        
        
                
        
        
        $sql40 = "UPDATE parlines SET iscanceled='1' WHERE id IN ($inParlinesIdArrSTR)";
        if($InParastIdArrSize>0 && $inParlinesIdArrSize==0){
            $sql40 = "UPDATE parlines SET iscanceled='1' WHERE fk_parastatika IN ($InParastIdArrSTR)";
        }
        
               
        if($DebugOnIssAkDpar=="1"){
            $myDebugData = "GoMakeAkyrotikoOnDeltPar sql40 ".$conn->real_escape_string($sql40);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }
        
        $conn->query($sql40);
        
        
        
        
        $sql45 = "UPDATE parastatika t1 SET t1.iscanceled= (SELECT MIN(t2.iscanceled) FROM parlines t2 WHERE t2.id IN ($inParlinesIdArrSTR)  AND t2.fk_parastatika=t1.id)  WHERE
                        t1.id IN ( SELECT DISTINCT(fk_parastatika)FROM parlines WHERE id IN ($inParlinesIdArrSTR) ";
        if($InParastIdArrSize>0 && $inParlinesIdArrSize==0){
            $sql45 = "UPDATE parastatika t1 SET t1.iscanceled=1 WHERE id IN ($InParastIdArrSTR)  ";
        }
        
        if($DebugOnIssAkDpar=="1"){
            $myDebugData = "GoMakeAkyrotikoOnDeltPar sql45 ".$conn->real_escape_string($sql45);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }
        
        
        $conn->query($sql45);
        
        
        
        if($DebugOnIssAkDpar=="1"){
            $myDebugData = "GoMakeAkyrotikoOnDeltPar sql40 ".$conn->real_escape_string($sql40);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }


        
    }//end if($parSeiraId>0){
    
    
    
    $conn->close();
    
    if($PAROXOSID>1){$isMyData="0";}
    //$DebugOnIssAkDpar="0";
    
    
    $replyParArr  =array();
    $replyParArr[0] = $newParastId;
    $replyParArr[1] = $isMyData;
    $replyParArr[2] = $PAROXOSID;
    
    return $replyParArr;
    
}








?>