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






//function GoMakeParastatiko($inAccountId, $InOrdId, $inOLidsArray, $currParGroup = "0", $PayArr=array()){


//                                                                                    $currParGroup   USE ONLY FOR DUMMY 99
function GoMakeParastatiko($inAccountId, $InOrdId, $inOLidsArray, $PayArr=array(), $currParGroup = "0", $inRelParIdsArr=array() , $inRemark="" , $isFromMoveTbl="0" ){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $DebugOnMkPar="0";
    
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    $inAccountId = $conn->real_escape_string($inAccountId );
    $InOrdId = $conn->real_escape_string($InOrdId );
    
    $askedJobType = "doNothing";
    $sizeOfOLArr = sizeof($inOLidsArray);
    if( sizeof($inOLidsArray)>0 && $inAccountId=="-1" && $InOrdId=="-1"){   $askedJobType = "doOLArray";  }
    if($InOrdId!="-1"){ $askedJobType = "doOrder";}
    if($inAccountId!="-1"){ $askedJobType = "doAccount";}
    
    
    
    
    
    if($DebugOnMkPar=="1"){
        $debugTXT = "RSF GoMakeParastatiko ##################  ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
        
        
        $debugTXT = "inAccountId:$inAccountId  InOrdId:$InOrdId  currParGroup:$currParGroup    askedJobType: $askedJobType   sizeOfOLArr:$sizeOfOLArr";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    $PAPASTATIKA_PER_USER = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PAPASTATIKA_PER_USER';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAPASTATIKA_PER_USER = $row100[1];     }
    $rs100->free();
    
    
    
    $PRINT_ZEROLINES = "1";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='PRINT_ZEROLINES';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PRINT_ZEROLINES = $row100[1];     }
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
    $currOrderTblID = "1";
    
    
    $sql05 = "SELECT id,`name` FROM accounts WHERE id='-9999'";  //NOTHING
    
    
    $currAccountChosenParGroup = "0";
    if($askedJobType!="doNothing"){
        //                     0    1          2          3         4               5              6          7       8         9         10             11                 12
        $sql05 = "SELECT  t1.id,t3.fk_posts,t1.dttm,t2.`name`,t4.isdelivery, t2.fk_customers , t1.stage, t1.userid,t2.id,t1.fk_waiters,t2.remarks, t2.pargroupid  , t3.id AS tblId
            FROM  ((orders t1 LEFT JOIN `accounts` t2 ON t1.fk_accounts=t2.id) LEFT JOIN  `tables` t3 ON t2.fk_tables=t3.id)
                LEFT JOIN posts t4 ON t3.fk_posts=t4.id ";
        if($askedJobType == "doAccount"){  $sql05 .= " WHERE t2.id='$inAccountId'";}
        if($askedJobType == "doOrder"){  $sql05 .= " WHERE t1.id='$InOrdId'";}
        if($askedJobType == "doOLArray"){
            $inOLArraySTR = implode(",", $inOLidsArray);
            $sql05 = "SELECT  t1.id,t3.fk_posts,t1.dttm,t2.`name`,t4.isdelivery, t2.fk_customers , t5.stage, t1.userid,t2.id,t1.fk_waiters, t2.remarks , t2.pargroupid , t3.id AS tblId
                  FROM  (((orderlines t5 LEFT JOIN orders t1 ON t5.fk_orders=t1.id) LEFT JOIN `accounts` t2 ON t1.fk_accounts=t2.id) LEFT JOIN  `tables` t3 ON t2.fk_tables=t3.id)
                LEFT JOIN posts t4 ON t3.fk_posts=t4.id  WHERE t5.id IN ($inOLArraySTR)";
        }
        
    }  //end    if($askedJobType!="doNothing")
    
    
    if($DebugOnMkPar=="1"){
        $myDebugData = "GoMakeParast sql05 ".$conn->real_escape_string($sql05);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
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
        $currOrderTblID = $row05[12];
    }
    $rs05->free();
    
    
    //*******************************************************************************************************************
    //
    
    
    if($currParGroup!="99" && $currAccountChosenParGroup!="0"){$currParGroup = $currAccountChosenParGroup;}
    
    
    if($DebugOnMkPar=="1"){
        $debugTXT = "RSF GoMakeParastatiko  step2 currAccountChosenParGroup:$currAccountChosenParGroup  currParGroup:$currParGroup ";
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
    
    
    
    
    if($DebugOnMkPar=="1"){
        $debugTXT = "RSF GoMakeParastatiko   step 3  PAPASTATIKA_PER_USER:$PAPASTATIKA_PER_USER  currParGroup:$currParGroup ";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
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
    
    
    
    $AUTO_APODEIXI = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='AUTO_APODEIXI';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $AUTO_APODEIXI = $row100[1];     }
    $rs100->free();
    
    $CONCNTRTREMS_INPARAST = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='CONCNTRTREMS_INPARAST';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $CONCNTRTREMS_INPARAST = $row100[1];     }
    $rs100->free();
    
    
    
    
    
    
    $parSeiraId = "-1";
    $parNAME = "NO PARASTATIKO";
    $parnum = "0";
    $shortnamenum = "NONE";
    $isMyData ="0";
    $MyDataType ="0";
    $parSeiraName = "ΑΝΕΥ";
    $parEsodoExodo ="1";
    $PAROXOSID = "1";   //1  =NONE
    $isEcr = "0";
    
    $ParSeiraIsParoxos = "0";
    
    
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    //   if($currStage=="3"){$currStage="2";}
    
    
    
    $sql25 = "SELECT t1.id,LEFT(t1.`name`,44),t1.lastnum,t1.shortname , t2.mydata AS typeMyData , t2.mydatatype AS typeMyDataType ,
                t1.seirastr , t2.esex  ,  t3.opentables , t1.paroxos AS parSeiraParoxos , t3.isECR 
              FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id  LEFT JOIN pargroups t3 ON t1.fk_pargroups=t3.id
                WHERE t1.isactive=1 AND t2.isactive=1  AND t3.isactive=1 AND t2.stage='$currStage' AND t1.fk_pargroups='$currParGroup'  ";
    if($currStage=="3" && $custIsInvoice=="1"){
        $sql25 .= "AND t2.isinvoice='1'";
    }else{
        $sql25 .= "AND t2.isinvoice='0'";
    }
    $sql25 .= " ORDER BY t1.id LIMIT 1";
    
    
     if($DebugOnMkPar=="1"){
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
        $ParSeiraIsParoxos = $row25[9];
        $isEcr = $row25[10];
        
    }
    $rs25->free();
    
    if($ParSeiraIsParoxos=="1" && $PAROXOSID>1){$isMyData ="0";}
    
    if($ParSeiraIsParoxos=="0"){$PAROXOSID="1";}
    
    
    
    
    if($DebugOnMkPar=="1"){
        $debugTXT = "RSF GoMakeParastatiko parSeiraId:$parSeiraId    currStage:$currStage   custIsInvoice:$custIsInvoice";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
    }
    
    
    
    //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
    //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
    if($parSeiraId>0){
        
        
        
        $parNewNum = $parnum+1;
        $shortnamenum =$parShortName."-".$parNewNum;
        $sql28 = "UPDATE parseires SET lastnum='$parNewNum' WHERE id='$parSeiraId'";
        $conn->query($sql28);
        
        $TAMEIAKH_PRINTCOMMENTS = "0";
        $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'TAMEIAKH_PRINTCOMMENTS'";
        $rs100 = $conn->query($sql100);
        while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $TAMEIAKH_PRINTCOMMENTS = $row100[1];     }
        $rs100->free();
        
        
        
        $currParRemarks   = $currAccRemarks." ".$inRemark;
        
        
        /*
         *     $custCountry = "GR";
         $custBranch="0";
         */
        
        $sql30="INSERT INTO parastatika (dttm,fk_parseires, parnum,`name`, relevant, cust_name,cust_afm, cust_prof, cust_address, cust_doy, relevant_ids, account_ids, tblname,
                   waitername,fk_customers,postid,shortname,cust_city, remarks , fk_accounts ,
                    order_ids, mydata, mydatatype,
                    cust_country , cust_branch , seiraname , issuedate , issuetime, totalnetval , totalvatammount , totalgrossval, esodo , extuid , paroxosok, fk_tables)
                    VALUES ('$currDttm','$parSeiraId','$parNewNum','$parNAME','','$custName','$custAFM','$custprof','$custaddress','$custDOY','$relevantIds','$accIds','$currOrderTblName',
                    '$currOrderWaiter','$currCustId','$curPostId','$shortnamenum','$custCity','$currParRemarks','$currAccountId',
                    '$relorderids','$isMyData','$MyDataType',
                    '$custCountry','$custBranch','$parSeiraName',DATE('$currOrderDttm'),TIME('$currOrderDttm'),'0','0','0','1','$parEsodoExodo','0','$currOrderTblID')";
        
        
         if($DebugOnMkPar=="1"){
         $myDebugData = "GoMakeParast sql30 ".$conn->real_escape_string($sql30);
         $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
         $conn->query($mydebugsql);
         }
         
        $conn->query($sql30);
        $newParastId = $conn->insert_id;
        
        
        //$inOLidsArray
        $OLsArr = array();
        //                   0      1         2        3                4         5                                                     6                  7          8                9
        //           10                           11               12                         13
        //                                                          14                
        //  15       16     17    18   19 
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
                        t4.id AS itemId  , '1' AS Remarkid ,   '0' AS fk_con_olremarks , t3.ecrid AS OLecrId , 'X' AS futureuse3 
                        FROM accounts t1 LEFT JOIN  orders t2 ON t2.fk_accounts=t1.id LEFT JOIN  orderlines t3 ON t3.fk_orders=t2.id LEFT JOIN items t4 ON t3.fk_items=t4.id
                        LEFT JOIN itemprices t5 ON (t3.fk_items=t5.fk_items AND  t3.fk_pricelists = t5.fk_pricelists) LEFT JOIN vat t6 ON t5.fk_vat=t6.id
                        LEFT JOIN itemcats t7 ON t4.fk_itemcats=t7.id LEFT JOIN itemgroups t8 ON t7.fk_itemgroups=t8.id
                        LEFT JOIN mm t9 ON t4.fk_mm=t9.id LEFT JOIN mydataitemcats t10 ON t4.fk_mydataitemcats=t10.id
                        LEFT JOIN tameiakideps t11 ON t5.fk_tameiakideps=t11.id  LEFT JOIN vat t12 ON t11.fk_vat=t12.id  ";
        if($askedJobType == "doOLArray"){  $sql35 .=" WHERE t3.id IN ($inOLArraySTR)";}
        if($askedJobType == "doOrder"){ $sql35 .=" WHERE t2.id='$InOrdId'";}
        if($askedJobType == "doAccount"){ $sql35 .=" WHERE t1.id='$inAccountId'";}
        
        if($isFromMoveTbl=="1"){ $sql35 .=" AND  t3.extid>0"; }
        
        //  if($PRINT_ZEROLINES=="0" || $PAROXOSID>1){$sql35 .="  AND t3.price!=0 ";   }
        
  
        $sql35 .=" AND t4.isticket='0'   ORDER BY t3.id ";
        
        
        // IF(t5.fk_tameiakideps='1', t6.fk_tameiakideps, t11.id) AS LineCashDepId   ,
        
       
         if($DebugOnMkPar=="1"){
         $myDebugData = "GoMakeParast sql35 ".$conn->real_escape_string($sql35);
         $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
         $conn->query($mydebugsql);
         }
       
        
        $rs35 = $conn->query($sql35);
        while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
            $row35[20] = array();
            array_push($OLsArr, $row35);
        }
        $rs35->free();
        
        // if( $DEBUG_ON_log=="1"){        error_log("RF GoMakeParastatiko  sql35:  $sql35 ",0);    }
        
        
        
        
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
            $currLineItemID = $OLsArr[$ol][15];
            /*
             $currLineCashDepId = $OLsArr[$ol][14];
             $sql36 = "SELECT id,depno FROM tameiakideps WHERE id=$currLineCashDepId";
             $rs36 = $conn->query($sql36);
             while ($row36 = $rs36->fetch_array(MYSQLI_NUM)) {
             $currLineCashDep = $row36[1];
             }
             $rs36->free();
             */
            
            
            
            
            
            $sql37 = "SELECT '$currOLId' AS currOLId,t1.`name`,t1.qty,t1.price,'$currVatId' as vatId, '$currVatClass' as vatClass, ROUND(((price*$currVatVal)/(100+$currVatVal)),2) AS vatAmmount, '1' AS isextra,
                                   '$currVatVal' AS vatVal, '$currItemGrouId',
                                   '$currMydataMMid','999', t3.mydata AS remarkMydata, '$currMydataVatid'  ,  '$currLineCashDep'   , '1' AS itemId , t2.id AS RemarkId ,
                                        t1.id AS fk_con_olremarks , t1.ecrid AS conOlRemEcrId , 'X' AS futureuse3 
                            FROM con_ol_remarks  t1 LEFT JOIN remarks t2 ON t1.fk_remarks=t2.id   LEFT JOIN mydataitemcats t3 ON t2.fk_mydataitemcats=t3.id
                            WHERE t1.fk_orderlines='$currOLId'  ";
            
            if($PRINT_ZEROLINES=="0"){$sql37 .="  AND t1.price!=0 ";   }
            
            $OLsArr[$ol][20] = array();
            
            
            
            
             if($DebugOnMkPar=="1"){
             $debugTXT = "RSF GoMakeParastatiko sql37: $sql37  ";
             $debugTXT = $conn->real_escape_string($debugTXT);
             $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
             $conn->query($debugSQL);
             }
            
            
            
            $rs37 = $conn->query($sql37);
            while ($row37 = $rs37->fetch_array(MYSQLI_NUM)) {
                array_push(($OLsArr[$ol][20]), $row37);
            }
            $rs37->free();
        }
        
        
        
        
        $OLsArrSize = sizeof($OLsArr);
        $ParLinesArr = array();
        
        
        // if($RSDebugON=="1"){         error_log("CONCNTRTREMS_INPARAST :  $CONCNTRTREMS_INPARAST",0);     }
        
        if($CONCNTRTREMS_INPARAST=="0"){
            //IF REMARKS AS SEPERATE LINES IN PARASTATIKO
            for ($ol=0; $ol< $OLsArrSize; $ol++){
                array_push($ParLinesArr, $OLsArr[$ol]);
                
                $olRemArrSize = sizeof($OLsArr[$ol][20]);
                for ($remln=0; $remln< $olRemArrSize; $remln++){              
                    array_push($ParLinesArr, $OLsArr[$ol][20][$remln]);
                }
            }//end for ol2
            
        }else{
            //IF REMARKS CONCENTRATE IN PARLINE WITH ITEM
            for ($ol=0; $ol< $OLsArrSize; $ol++){
                $cullParLine= array();
                $cullParLine = $OLsArr[$ol];
                
                $currParLineDescription = $OLsArr[$ol][1];
                $currParLinePrice = $OLsArr[$ol][3];
                
                $olRemArrSize = sizeof($OLsArr[$ol][20]);
                for ($remln=0; $remln< $olRemArrSize; $remln++){
                    $currParLineDescription .= mb_substr($OLsArr[$ol][20][$remln][1],0,6);
                    $currParLinePrice += $OLsArr[$ol][10][$remln][3];
                }
                $cullParLine[1] = $currParLineDescription;
                $cullParLine[3] = $currParLinePrice;
                // error_log("$currParLineDescription :  $currParLineDescription",0);
                array_push($ParLinesArr, $cullParLine);
            }//end for ol2
            
            
        }  //end if($CONCNTRTREMS_INPARAST=="0")
        
        
        
        
        
        $OLsArr= array();
        
        
        $CurrParTotalBeforeDiscount = 0;
        $CurrParShortItemsDescription = "";
        
        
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
            
            $currItemMyDataItemCat = $ParLinesArr[$pl][12];
            if($currStage=="2"){
                $currItemMyDataItemCat = "category1_95";
            }
            
            
            $currItemMyDataVatCat = $ParLinesArr[$pl][13];
            $currLineCashDep = $ParLinesArr[$pl][14];
            $currItemId = $ParLinesArr[$pl][15];
            $currRemarkId = $ParLinesArr[$pl][16];
            $currConOLRemarksId = $ParLinesArr[$pl][17];
            
            $currEcrId = $ParLinesArr[$pl][18];
            
            $currLineNum = $pl+1;
            $currLineNetVal = $pOLprice - $pOLvatammount;
            
            
            $ParLinesInsertSqlSTR ="INSERT INTO parlines (fk_parastatika,fk_orderlines,itemname,qty,price,fk_vat,vatclass,vatammount,isextra,vatval,fk_itemgroups,
                                        mydataitemcat, mydatavatcat,mydatammcat, cashdep , fk_items,
                                        linenum, linetype, esodo, netval, fk_remarks,fk_con_olremarks,parlineopen , ecrid) VALUES
                                        ('$newParastId','$pOLid','$pOLname','$pOLqty','$pOLprice','$pOLvatid','$pOLvatclass','$pOLvatammount','$pOLisextra','$pOLvatval','$currItemGrouId',
                                        '$currItemMyDataItemCat','$currItemMyDataVatCat','$currItemMyDataMMCat', '$currLineCashDep' ,'$currItemId',
                                        '$currLineNum','1','$parEsodoExodo','$currLineNetVal','$currRemarkId','$currConOLRemarksId','1','$currEcrId')" ;
            
            
            if($DebugOnMkPar=="1"){
                $debugTXT = "RSF GoMakeParastatiko ParLinesInsertSqlSTR: $ParLinesInsertSqlSTR  ";
                $debugTXT = $conn->real_escape_string($debugTXT);
                $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                $conn->query($debugSQL);
            }
            
            
            
            
            $conn->query($ParLinesInsertSqlSTR);
            $CurrParTotalBeforeDiscount += $pOLprice;
            $CurrParShortItemsDescription .= mb_substr($pOLname,0,12)."|";
        }
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        //--------TICKETS DISCOUNT IF EXISTS----------------
        
        
        $CurrParTicketsDiscount = 0;
        $CurrParTicketsDiscountQTY = 0;
        $TicketsOLid = "-1";
        $TicketsOLvatId ="4";
        $TicketsOLvatClass ="Γ";
        $TicketsOLvatClass ="Γ";
        $TicketsOLvatAmmount =0;
        $TicketsOLvatVal =0;
        $TicketsOLGroupId ="-1";
        $TicketsOLMyDataVatCat ="-1";
        
        //                   0      1         2        3                4         5                                                     6                  7          8                9
        //           10                           11               12                         13
        //                                                          14                   15
        
        $sql40 = "SELECT t3.id,t4.`name`, t3.qty, t3.price,  t6.id AS vatId, t6.vatclass, ROUND(((t3.price*t6.val)/(100+t6.val)),2) AS vatAmmount,'0' AS isextra, t6.val AS vatVal, t8.id AS gId  ,
                        t9.mydata AS mmMyData, t9.multsremarks,  t10.mydata AS itemMyData, t6.mydatacat AS vatMyData  ,
                        IF(t5.fk_tameiakideps='1', (SELECT depno from tameiakideps WHERE id=t6.fk_tameiakideps), (SELECT depno from tameiakideps WHERE id=t5.fk_tameiakideps)) AS LineCashDepId   ,
                         'NODATA'
                        FROM accounts t1 LEFT JOIN  orders t2 ON t2.fk_accounts=t1.id LEFT JOIN  orderlines t3 ON t3.fk_orders=t2.id LEFT JOIN items t4 ON t3.fk_items=t4.id
                        LEFT JOIN itemprices t5 ON (t3.fk_items=t5.fk_items AND  t3.fk_pricelists = t5.fk_pricelists) LEFT JOIN vat t6 ON t5.fk_vat=t6.id
                        LEFT JOIN itemcats t7 ON t4.fk_itemcats=t7.id LEFT JOIN itemgroups t8 ON t7.fk_itemgroups=t8.id
                        LEFT JOIN mm t9 ON t4.fk_mm=t9.id LEFT JOIN mydataitemcats t10 ON t4.fk_mydataitemcats=t10.id ";
        if($askedJobType == "doOLArray"){  $sql40 .=" WHERE t3.id IN ($inOLArraySTR)";}
        if($askedJobType == "doOrder"){ $sql40 .=" WHERE t2.id='$InOrdId'";}
        if($askedJobType == "doAccount"){ $sql40 .=" WHERE t1.id='$inAccountId'";}
        $sql40 .=" AND t4.isticket='1'   ORDER BY t3.id ";
        
        
        
        if($DebugOnMkPar=="1"){
            $debugTXT = "RSF GoMakeParastatiko sql40:$sql40";
            $debugTXT = $conn->real_escape_string($debugTXT);
            $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
            $conn->query($debugSQL);
            $currLineNum = $pl+1;
            $currLineNetVal = $pOLprice - $pOLvatammount;
            
            
        }
        
        $rs40 = $conn->query($sql40);
        while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
            $CurrParTicketsDiscount += $row40[3];
            $CurrParTicketsDiscountQTY += $row40[2];
            $TicketsOLid =  $row40[0];
            $TicketsOLvatId =  $row40[4];
            $TicketsOLvatClass =  $row40[5];
            $TicketsOLvatAmmount += $row40[6];
            $TicketsOLvatVal  += $row40[8];
            $TicketsOLGroupId=  $row40[9];
            $TicketsOLMyDataVatCat=  $row40[13];
            
            
        }
        $rs40->free();
        
        
        /*
         if($DebugOnMkPar=="1"){
         $debugTXT = "RSF GoMakeParastatiko CurrParTicketsDiscount:$CurrParTicketsDiscount   CurrParTicketsDiscountQTY:$CurrParTicketsDiscountQTY  ";
         $debugTXT = $conn->real_escape_string($debugTXT);
         $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
         $conn->query($debugSQL);
         }
         */
        
        if(abs($CurrParTicketsDiscount)>0 && $CurrParTicketsDiscountQTY>0){
            if(abs($CurrParTicketsDiscount) >$CurrParTotalBeforeDiscount){ $CurrParTicketsDiscount = $CurrParTotalBeforeDiscount*(-1) + 0.01;}
            
            $currLineNum += 1;
            $currLineNetVal = $CurrParTicketsDiscount - $TicketsOLvatAmmount;
            
            
            
            $ParLinesInsertTicketsDiscSQL ="INSERT INTO parlines (fk_parastatika,fk_orderlines,itemname,qty,price,fk_vat,vatclass,vatammount,isextra,vatval,fk_itemgroups,
                                        mydataitemcat, mydatavatcat,mydatammcat, cashdep,isticket,
                                        linenum, linetype, esodo, netval) VALUES
                                        ('$newParastId','$TicketsOLid','ΜΕΙΟΝ ΕΙΣΙΤΗΡΙΑ','$CurrParTicketsDiscountQTY','$CurrParTicketsDiscount','$TicketsOLvatId','$TicketsOLvatClass',
                                            '$TicketsOLvatAmmount','0','$TicketsOLvatVal','$TicketsOLGroupId',
                                        '99','$TicketsOLMyDataVatCat','1', '-1' ,'1' ,
                                         '$currLineNum','1','$parEsodoExodo','$currLineNetVal')" ;
            
            // if( $DEBUG_ON_log=="1"){        error_log("RF GoMakeParastatiko  ParLinesInsertSqlSTR:  $ParLinesInsertSqlSTR ",0);    }
            /*
             if($DebugOnMkPar=="1"){
             $debugTXT = "RSF GoMakeParastatiko ParLinesInsertTicketsDiscSQL: $ParLinesInsertTicketsDiscSQL";
             $debugTXT = $conn->real_escape_string($debugTXT);
             $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
             $conn->query($debugSQL);
             }
             */
            $conn->query($ParLinesInsertTicketsDiscSQL);
            
            
        }
        
        //-----END TICKETS DISCOUNT IF EXISTS----------------
        
        
        
        
        
        
        
        
        
        $relevantArr = array();
        $relevantParIdsArr = array();
        $sql50 = "SELECT DISTINCT(shortname),t1.id FROM parastatika t1 LEFT JOIN parlines t2 ON t2.fk_parastatika=t1.id
                    WHERE t1.id!=$newParastId AND t2.fk_orderlines IN( SELECT fk_orderlines FROM parlines WHERE fk_parastatika=$newParastId )";
        $rs50 = $conn->query($sql50);
        while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
            array_push($relevantArr, $row50[0]);
            array_push($relevantParIdsArr, $row50[1]);
        }
        $rs50->free();
        $relevantArrSTR = implode(",", $relevantArr);
        
        $sql55 = "UPDATE parastatika SET relevant='$relevantArrSTR' WHERE id='$newParastId'";
        $conn->query($sql55);
        
        $relevantParIdsArrSTR = implode(",", $relevantParIdsArr);
        $sql56 = "UPDATE parastatika SET relevantparids='$relevantParIdsArrSTR' WHERE id='$newParastId'";
        $conn->query($sql56);
        
        
        
        //$inRelParIdsArr
        $inRelParIdsArrSize = sizeof($inRelParIdsArr);
        
        for ($i=0; $i< $inRelParIdsArrSize; $i++){
            $currRelId = $inRelParIdsArr[$i];
            array_push($relevantParIdsArr, $currRelId);
        }
        
        $NewRelevantArray  = array();
        $NewRelevantArray = array_unique($relevantParIdsArr, SORT_NUMERIC) ;
        
        $NewRelevantArraySize = sizeof($NewRelevantArray);
        for ($i=0; $i< $NewRelevantArraySize; $i++){
            $currRelParId =   $NewRelevantArray[$i];
            $sql58 = "INSERT INTO parastrelevant (fk_parastatika,relparid) VALUES ('$newParastId','$currRelParId')";
            $conn->query($sql58);
            
        }
        /*
        
        if($DebugOnMkPar=="1"){
        $debugTXT = "RSF GoMakeParastatiko END: RETURN newParastId: $newParastId";
        $debugTXT = $conn->real_escape_string($debugTXT);
        $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
        $conn->query($debugSQL);
        }
        */
        
        
        //UPDATE TOTALS IN PARASTATIKO
        
        $parTotalNet = "0";
        $parTotalVat = "0";
        $parTotalGross = "0";
        $sql60 = "SELECT SUM(price),SUM(vatammount),SUM(netval) FROM parlines WHERE fk_parastatika='$newParastId' AND iscanceled=0";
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
        
    }

    
    
    
    
    //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
    //xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
    
    //PAYMENTS   IF ANY   --------------------------------
    
    $PayArrSize = sizeof($PayArr);
    $PayTotal = 0;
    for ($p=0; $p< $PayArrSize; $p++){
        $PayTotal += $PayArr[$p][2];
    }
    
    
    if($PayArrSize>0  && $PayTotal>0){
        
        $PayWaiterId = $PayArr[0][4];
        $sql40 = "INSERT INTO payments (dttm,fk_waiters,fk_accounts,parastatika_ids,ol_ids,fk_customers,fk_parastatika)
               VALUES ('$currOrderDttm','$PayWaiterId','$currAccountId','$newParastId','0','$currCustId','$newParastId')";
        $conn->query($sql40);
        $newPaymentId = $conn->insert_id;
        
        for ($p=0; $p< $PayArrSize; $p++){
            $currPaytypeId = $PayArr[$p][0];
            $currAmmount = $PayArr[$p][2];
            $currTips = $PayArr[$p][3];
            if($currAmmount>0){
                $sql45 = "INSERT INTO paymentlines (ammount,fk_payments,fk_paytypes,tips) VALUES ('$currAmmount','$newPaymentId','$currPaytypeId','$currTips')";
                $conn->query($sql45);
            }
        }
        
             
        
        $CustKintType = "0";
        $sql42 = "SELECT id,cashcardcredit,custkintype FROM paytypes WHERE id=$currPaytypeId";
        
        
        if($DebugOnMkPar=="1"){
            $myDebugData = "GoMakeParast sql42 ".$conn->real_escape_string($sql42);
            $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
            $conn->query($mydebugsql);
        }
        
        
        
        $rs42 = $conn->query($sql42);
        while ($row42 = $rs42->fetch_array(MYSQLI_NUM)) {
            $CustKintType =  $row42[2];
        }
        $rs42->free();
        
        if($CustKintType!="0"){
            $sql44 = "INSERT INTO cust_kiniseis (dttm,fk_customers,fk_cust_kintypes,aitiologia, ammount, remarks,fk_parastatika,fk_paytypes,extid) 
                    VALUES ('$currOrderDttm','$currCustId','$CustKintType','CHARGE','$currAmmount','$CurrParShortItemsDescription','$newParastId','$currPaytypeId','0')";
            
            if($DebugOnMkPar=="1"){
                $myDebugData = "GoMakeParast sql44 ".$conn->real_escape_string($sql44);
                $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
                $conn->query($mydebugsql);
            }
            
            
            $conn->query($sql44);
        }
    
        
        
    }//end  if($PayArrSize>0){
    
    
    
    
    
    
    
    
    
    $conn->close();
    
    //$DebugOnMkPar="0";
    
    
    if($PAROXOSID>1){$isMyData="0";}
    //return $newParastId;
    
    $replyParArr  =array();
    $replyParArr[0] = $newParastId;
    $replyParArr[1] = $isMyData;
    $replyParArr[2] = $PAROXOSID;
    $replyParArr[3] = $isEcr;
    $replyParArr[4] = $ParLinesArrSize;
    
    
    
    return $replyParArr;
    
}
//require ("morefunctions.php");










?>