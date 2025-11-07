<?php
session_start();

$ok=0;
$lifetime=18000;





$currentusrid = '1';
$currCustomerId = '1';
$LogSrv_Host = "0.0.0.0";
$LogSrv_Prt ="514";
setcookie(session_name(),session_id(),time()+$lifetime);
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
    $currCustomerId = $_SESSION['cust_id'];
    $ok=1;
    $LogSrv_Host = $_SESSION['LogSrvHost'];
    $LogSrv_Prt = $_SESSION['LogSrvPort'];
}

require ("RSfunctions.php");


$DebugON="0";

$ok=0;


$mypost = file_get_contents('php://input');
$MyJData = json_decode(stripslashes($mypost));

$inDataArrSize=0;
try {
    $inDataArrSize = sizeof($MyJData);
}catch(Exception $e) {
    // echo 'Message: ' .$e->getMessage();
}







if(isset($_POST["param"]) ) {
    $param = $_POST["param"];
    $DevSN = $_POST["devsn"];
    $DevMAC = $_POST["devmac"];
    $DevPswd = $_POST["pswd"];
    $ok=1;
    
    // LogDebugData("PARAM POST: param: $param   DevSN:$DevSN  DevMAC:$DevMAC    DevPswd:$DevPswd");
}



$currKey="0";
if( !isset($_POST["param"]) && $inDataArrSize>0 ) {
    
    // $obj = json_decode(stripslashes($_POST['PostData']));
    // $MyJData = $obj->rec;
    $MyDebugData ="";
    
        
    foreach($MyJData as $MyRec) {
        
        $thisKey = $MyRec->lnkey;
        if($thisKey=="0"){
            $prevKey=$currKey;
            $currKey="0";
            // $newKey="0";
            $MyDebugData .=" key:0  ";
            $param = $MyRec->param;
            $DevSN = $MyRec->{'devsn'};
            $DevMAC = $MyRec->devmac;
            $DevPswd = $MyRec->pswd;
        }
        
        
        if($thisKey=="1"){
            $prevKey=$currKey;
            $currKey="1";
            $MyDebugData .=" key:1  ";
            $IncomingArrSize = $MyRec->ArrSize+1;
            for ($i=0; $i< $IncomingArrSize; $i++){
                $currInputStr = "x".strval($i);
                $inParamsArr[$i] = $MyRec->$currInputStr;
                $MyDebugData .=" idx:$i  currInputStr:$currInputStr     inParamsArr[i]:$inParamsArr[$i]  ";
            }
        }
    }//end for
    
    
    
   // $ok= checkIfDeviceIsAllowed( $DevSN, $DevMAC, $param , $DevPswd );
   // LogDebugData("DIRECT_VOLLEY: param: $param     ok:$ok   DevSN:$DevSN  DevMAC:$DevMAC    DevPswd:$DevPswd");
    $checkArr =array();
    $checkArr = checkIfDeviceIsAllowed($DevSN, $DevMAC, $param , $DevPswd );
    $ok = $checkArr[0];
    $ok = 1;
    $LogSrv_Host =  $checkArr[1];
    $LogSrv_Prt =  $checkArr[2]; 
    //$DebugText = "VOLLEY TO jdataout: param: $param     ok:$ok   DevSN:$DevSN  DevMAC:$DevMAC    DevPswd:$DevPswd";
    //send_debug_syslogFromNonSession($DebugText,7,$LogSrv_Host,$LogSrv_Prt);
    
    
}





$debugParam="NONE";
$debugParam= $_GET['debugParam'];
if($debugParam=="GetNewData"){
    $ok=1;
    $param = "100_01";
    //$param = "100_02";
    
}
//CLOUD_PRINTJOBS_GETDATA

if($debugParam=="CLOUD_PRINTJOBS_GETDATA"){
    $ok=1;
    $param = "CLOUD_PRINTJOBS_GETDATA";
    //$param = "100_02";
    
}








if ($ok == 1 && $param == "100_01"){     //Sync Data To RSystem Andoid App
        
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    $DELIVERY_TOMOBILES = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='DELIVERY_TOMOBILES';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $DELIVERY_TOMOBILES = $row100[1];     }
    $rs100->free();
    
    
    
    $TAKEAWAY_TOMOBILES = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param`='TAKEAWAY_TOMOBILES';";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $TAKEAWAY_TOMOBILES = $row100[1];     }
    $rs100->free();
    
  
    
    $waitersArr = array();
    $sql10 = "SELECT id,`uname`,pswd,fk_posts,isdeliveryboy FROM waiters WHERE isactive=1 AND id>1 AND tomobiles=1"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $waitersArr, $row10);
    }
    $rs10->free();
    
    
    
    
    
    
    
    $postsArr = array();
    $sql10 = "SELECT id,`name`,isdelivery,istakeaway, reppr FROM posts WHERE isactive=1 ORDER BY reppr,`name`"  ;
    if($DELIVERY_TOMOBILES=="0"){$sql10 .=" AND isdelivery=0 ";}
    if($TAKEAWAY_TOMOBILES=="0"){$sql10 .=" AND istakeaway=0 ";}
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $postsArr, $row10);
    }
    $rs10->free();
    
    
    
    $tablesArr = array();
    $sql10 = "SELECT t1.id,t1.`name`,t1.icon,t2.id AS pId, t1.reppr   
                FROM `tables` t1 LEFT JOIN posts t2 ON t1.fk_posts=t2.id  
                WHERE ((t1.isactive=1 AND t1.xpos>0 AND t1.ypos>0)  OR t1.id=1) "  ;
    if($DELIVERY_TOMOBILES=="0"){$sql10 .=" AND t2.isdelivery=0 ";}
    if($TAKEAWAY_TOMOBILES=="0"){$sql10 .=" AND t2.istakeaway=0 ";}
    $sql10 .= "  ORDER BY t2.reppr,t1.reppr,(t1.`name`+1),t1.`name`" ;
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $tablesArr, $row10);
    }
    $rs10->free();
    
    /*
    if($DebugON=="1"){
        error_log("JDATAOUT   sql10:  $sql10",0);
    }
    */
    
    $srvOrderArr = array();
    $sql10 = "SELECT id,`name`,reppr FROM `serveorder`  ORDER BY reppr"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $srvOrderArr, $row10);
    }
    $rs10->free();
    
    
    $itemgroupsArr = array();
    $sql10 = "SELECT id,`name`,reppr FROM itemgroups WHERE isactive=1 AND id>1 ORDER BY reppr"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $itemgroupsArr, $row10);
    }
    $rs10->free();
    
    
    $itemcatsArr = array();
    $sql10 = "SELECT t1.id,t1.`name`,t1.reppr,t2.id ,t1.autoremarks  
                FROM itemcats t1 LEFT JOIN itemgroups t2 ON t1.fk_itemgroups=t2.id  
                WHERE t1.isactive=1 AND t2.isactive=1 AND t1.id>1 
                ORDER BY t2.reppr,t2.id, t1.reppr,t1.`name`"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $itemcatsArr, $row10);
    }
    $rs10->free();
    
    $itemsArr = array();
    $sql10 = "SELECT t1.id,t1.`name`,t1.reppr,t1.fk_itemcats,t1.fk_serveorder,t1.portions,t1.isforsale , t2.autoremarks, 
                    t4.id AS mmId , t4.multsremarks AS mmMultsRems ,  t5.id AS myDataId          
              FROM items  t1 LEFT JOIN itemcats t2 ON t1.fk_itemcats=t2.id LEFT JOIN itemgroups t3 ON t2.fk_itemgroups=t3.id   
                  LEFT JOIN mm t4 ON t1.fk_mm=t4.id LEFT JOIN mydataitemcats t5 ON t1.fk_mydataitemcats=t5.id 
              WHERE t1.isactive=1 AND t2.isactive=1 AND t3.isactive=1  
               ORDER BY t3.reppr,t3.id,t2.reppr,t2.`name`,t1.reppr,t1.`name` "; 
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $itemsArr, $row10);
    }
    $rs10->free();
    
    $remarkmultsArr = array();
    $sql10 = "SELECT id,`name`,reppr,multqty,multprice,isfundamental FROM remarkmults ORDER BY reppr"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $remarkmultsArr, $row10);
    }
    $rs10->free();
    
    $remarkcatsArr = array();
    $sql10 = "SELECT id,`name`,reppr FROM remarkcats WHERE isactive=1 ORDER BY reppr"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $remarkcatsArr, $row10);
    }
    $rs10->free();
    
    $remarksArr = array();
    //$sql10 = "SELECT id,`name`,reppr,fk_remarkcats FROM remarks WHERE isactive=1 ORDER BY fk_remarkcats,reppr,`name`"  ;
    $sql10 = "SELECT t1.id,t1.`name`,t1.reppr,t1.fk_remarkcats ,
                    t2.id AS mmId, t3.id AS myDataId , t1.pricemult    
                FROM remarks t1 LEFT JOIN mm t2 ON t1.fk_mm=t2.id LEFT JOIN mydataitemcats t3 ON t1.fk_mydataitemcats=t3.id 
                WHERE t1.isactive=1 
                ORDER BY t1.fk_remarkcats,t1.reppr,t1.`name`"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $remarksArr, $row10);
    }
    $rs10->free();
    
    $con_items_remarksArr = array();
    $sql10 = "SELECT id,`fk_remarks`,fk_items FROM con_items_remarks"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $con_items_remarksArr, $row10);
    }
    $rs10->free();
    
    
    $pricelistsIDSArr = array();
    $pricelistsArr = array();
    $sql10 = "SELECT id,`name`, isfirst, isdelivery, istakeaway FROM pricelists WHERE isactive=1 "  ;
    if($DELIVERY_TOMOBILES=="0"){$sql10 .=" AND isdelivery=0 ";}
    if($TAKEAWAY_TOMOBILES=="0"){$sql10 .=" AND istakeaway=0 ";}
    $sql10 .= " ORDER BY isfirst DESC,isdelivery,istakeaway, `name`";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $pricelistsArr, $row10);
        array_push( $pricelistsIDSArr, $row10[0]);
    }
    $rs10->free();
    
    
    
    
    $pricelistsIDSArrSTR = implode (", ", $pricelistsIDSArr);
    $itempricesArr = array();
    $sql10 = "SELECT id,`price`,fk_pricelists,fk_items FROM itemprices WHERE fk_pricelists IN ($pricelistsIDSArrSTR)  ORDER BY id"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $itempricesArr, $row10);
    }
    $rs10->free();
    
    $remarkpricesArr = array();
    $sql10 = "SELECT id,`price`,fk_pricelists,fk_remarks FROM remarkprices  WHERE fk_pricelists IN ($pricelistsIDSArrSTR) ORDER BY id"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $remarkpricesArr, $row10);
    }
    $rs10->free();
    
    $customersArr = array();
    //$sql10 = "SELECT id,`name`,catName,islianiki, IFNULL(address,''),IFNULL(afm,'0') FROM customers WHERE isactive=1 ORDER BY islianiki DESC,`name`"  ;
    
    $sql10 = "SELECT t1.id,t1.`name`,t2.`name`,t1.islianiki, IFNULL(t1.address,''),IFNULL(t1.afm,'0') 
            FROM customers t1 LEFT JOIN  customertypes t2 ON t1.fk_customertypes=t2.id 
             WHERE t1.isactive=1 AND tomobiles=1 ORDER BY t1.islianiki DESC,t1.`name`"  ;
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $customersArr, $row10);
    }
    $rs10->free();
    
    
    $payTypesArr = array();
    //$sql10 = "SELECT id,`name`,cashcardcredit FROM paytypes WHERE isactive=1  ORDER BY reppr,id "  ;
    
    $sql10 = "SELECT t1.id,t1.`name`,t1.cashcardcredit, t2.tid, t2.mid, t2.token, t3.url AS posvendurl  
              FROM paytypes t1 LEFT JOIN posdevices t2 ON t1.fk_posdevices=t2.id LEFT JOIN posvendors t3 ON t2.fk_posvendors=t3.id
              WHERE t1.isactive=1  AND t2.isactive=1 AND t3.isactive=1 
              ORDER BY  t1.reppr, t1.`name`,t1. cashcardcredit";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $payTypesArr, $row10);
    }
    $rs10->free();
    
    
    
    
    $printersArr = array();
    $sql10 = "SELECT id,`name`,ip,port,fk_printertypes FROM `printers` WHERE ip!='0.0.0.0' AND isactive=1 AND id>1 ORDER BY id"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $printersArr, $row10);
    }
    $rs10->free();
    
    
    
    
    
    $parGroupsArr = array();
    
    $USERDEFINEDSERIES = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'USERDEFINEDSERIES'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $USERDEFINEDSERIES = $row100[1];     }
    $rs100->free();
    
    $parGroupsArr[0] = array("0","ΠΡΟΕΠΙΛΟΓΗ","1");
    
    
    if($USERDEFINEDSERIES=="1"){
        $sql10 = "SELECT id,`name2`,opentables FROM pargroups WHERE isactive=1  AND opentables=1  ORDER BY id";
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
            array_push($parGroupsArr, $row10);
        }
        $rs10->free();
    }
    
    
    
    
    $wCallPostsArr = array();
    $sql10 = "SELECT id,`name` FROM wcallposts WHERE id>1 AND isactive=1"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $wCallPostsArr, $row10);
    }
    $rs10->free();
    
    
    
    $wCallMsgsArr = array();
    $sql10 = "SELECT id,`name`,reppr FROM wcallmsgs WHERE id>1 AND isactive=1"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $wCallMsgsArr, $row10);
    }
    $rs10->free();
    
    
    
    $parSeiresArr = array();
    $sql10 = "SELECT id,`name`,shortname FROM `parseires` WHERE isactive=1 ORDER BY fk_partypes, `name`"  ;
    //$sql10 = "SELECT id,`name`,shortname FROM `parseires` WHERE isactive=1 ORDER BY id"  ;
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $parSeiresArr, $row10);
    }
    $rs10->free();
    
    
  
    
    $conKithenPrintsArr = array();
    $conKithenPrintsArrFirstRecord = array("0","0","0","0");
    array_push( $conKithenPrintsArr, $conKithenPrintsArrFirstRecord);
   // $sql10 = "SELECT id,`fk_items`,fk_posts,fk_printers  FROM `con_kitchenprinters`";
    $sql10 = "SELECT t1.id, t2.id AS itemId, t3.id AS postId, t4.id AS prId   
              from con_kitchenprinters t1 LEFT JOIN items t2 ON t1.fk_items=t2.id LEFT JOIN posts t3 ON t1.fk_posts=t3.id LEFT JOIN printers t4 ON t1.fk_printers=t4.id 
              WHERE t2.isactive=1 AND t3.isactive=1 AND t4.isactive=1 AND t4.ip!='0.0.0.0' AND t4.fk_printertypes='5'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $conKithenPrintsArr, $row10);
    }
    $rs10->free();
    
    
    $generalparamsArr = array();
    $sql10 = "SELECT id,`param`,`value` FROM `generalparams` WHERE tomobiles=1 ORDER BY reppr,`param`"  ;
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $generalparamsArr, $row10);
    }
    $rs10->free();
    
    

    
  
    /*
    //DEBUG---------------------
    $inData = json_encode($obj);
    $myDebugData = "    injson is:  ".  $conn->real_escape_string($inData);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
     */
    
    
    $conn->close();
    
  
    $resultArr =  array();
    $resultArr[0] = $waitersArr;
    $resultArr[1] = $postsArr;
    $resultArr[2] = $tablesArr;
    $resultArr[3] = $srvOrderArr;
    $resultArr[4] = $itemgroupsArr;
    $resultArr[5] = $itemcatsArr;
    $resultArr[6] = $itemsArr;
    $resultArr[7] = $remarkmultsArr;
    $resultArr[8] = $remarkcatsArr;
    $resultArr[9] = $remarksArr;
    $resultArr[10] = $con_items_remarksArr;
    $resultArr[11] = $pricelistsArr;
    $resultArr[12] = $itempricesArr;
    $resultArr[13] = $remarkpricesArr;
    $resultArr[14] = $customersArr;
    $resultArr[15] = $payTypesArr;
    $resultArr[16] = $printersArr;
    $resultArr[17] = $parGroupsArr;
    $resultArr[18] = $wCallPostsArr;
    $resultArr[19] = $wCallMsgsArr;
    $resultArr[20] = $parSeiresArr;
    $resultArr[21] = $conKithenPrintsArr;
    $resultArr[22] = $generalparamsArr;
    //$EncapsulateResultArr =  array();
    //$EncapsulateResultArr["GetNewData"] = $resultArr;
   
    echo json_encode($resultArr);
    
}


















if ($ok == 1 && $param == "100_02"){   //SEND OPEN ACCOUNTS DATA
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    $postFilter="%";
    //$postFilter = $conn->real_escape_string($DevPostFilter);
    if($postFilter==""){$postFilter="%";}
    $TodayBeginDttm = getTodayBeginDttm();
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    $AccountsresultArr = array();
    /*
    $sql10 = "SELECT t1.id,t1.`name`,t1.dttm, t1.stage, t1.fk_tables,t1.fk_customers , t2.icon ,  t3.id  
                FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id LEFT JOIN posts t3 ON t2.fk_posts=t3.id 
                WHERE t1.dttm>'$TodayBeginDttm' AND t1.stage<3 AND t3.id LIKE '$postFilter' AND t3.isdelivery=0 AND t3.istakeaway=0 AND t2.isactive=1 AND t2.id>1";
    
    */
    
    $sql10 = "SELECT t1.id,t1.`name`,t1.dttm, t1.stage, t1.fk_tables,t1.fk_customers , t2.icon ,  t3.id
                FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id LEFT JOIN posts t3 ON t2.fk_posts=t3.id
                WHERE t1.dttm>'$TodayBeginDttm' AND t1.stage<3 AND t3.isdelivery=0 AND t3.istakeaway=0 AND t2.isactive=1";
    
    
    if($postFilter!="%"){
        $sql10 = "SELECT t1.id,t1.`name`,t1.dttm, t1.stage, t1.fk_tables,t1.fk_customers , t2.icon ,  t3.id
                FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id LEFT JOIN posts t3 ON t2.fk_posts=t3.id
                WHERE t1.dttm>'$TodayBeginDttm' AND t1.stage<3 AND t3.id='$postFilter' AND t3.isdelivery=0 AND t3.istakeaway=0 AND t2.isactive=1";
    }
    
    
    /*
    //DEBUG---------------------
    $myDebugData = "    sql10 is:  ".  $conn->real_escape_string($sql10);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($AccountsresultArr, $row10);
    }
    $rs10->free();

    
    $itemsPortionsArr = array();
    $itemsPortionsArrNODATA = array('-1','0');
    //array_push($itemsPortionsArr, $itemsPortionsArrNODATA);
    $sql20="SELECT id,portions FROM items WHERE isactive=1 AND portions>0";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($itemsPortionsArr, $row20);
    }
    $rs20->free();
    
    
    
    
    $itemsIsNotForSaleArr = array();
    $itemsIsNotForSaleArrNODATA = array('-1','NONE');
   // array_push($itemsIsNotForSaleArr, $itemsIsNotForSaleArrNODATA);
    $sql30="SELECT id,name FROM items WHERE isactive=1 AND isforsale=0";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($itemsIsNotForSaleArr, $row30);
    }
    $rs30->free();
    

    
    $resultArr[0] = $AccountsresultArr;
    $resultArr[1] = $itemsPortionsArr;
    $resultArr[2] = $itemsIsNotForSaleArr;

    $conn->close();
    echo json_encode($resultArr);
    
    
}











if ($ok == 1 && $param == "100_03"){     //Sync Data To RSystem Andoid App   CUSTOMERS on the fly
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    $resultArr = array();
    $custArr = array();
    
    //$sql10 = "SELECT id,`name`,catName,islianiki, IFNULL(address,''),IFNULL(afm,'0') FROM customers WHERE isactive=1 ORDER BY islianiki DESC,`name`"  ;
    
    $sql10 = "SELECT t1.id,t1.`name`,t2.`name`,t1.islianiki, IFNULL(t1.address,''),IFNULL(t1.afm,'0')
            FROM customers t1 LEFT JOIN  customertypes t2 ON t1.fk_customertypes=t2.id
             WHERE t1.isactive=1 AND tomobiles=1 ORDER BY t1.islianiki DESC,t1.`name`"  ; 
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $custArr, $row10);
    }
    $rs10->free();
    
    $resultArr[0] = array();
    $resultArr[0] = $custArr;
    $conn->close();
    
    echo json_encode($resultArr);
    
}























if ($ok==1 && $param == "WAITER_CALLS_140_GETDATA"){     //Sync Data To RSystem Andoid App   CUSTOMERS on the fly
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $TodayBeginDttm = getTodayBeginDttm();
    
    $MobileId =  $conn->real_escape_string($inParamsArr[0]);
    $WaiterId =  $conn->real_escape_string($inParamsArr[1]);
    
    $resultArr = array();
    $SentIds = array("-1");
    
    //$sql10 = "SELECT id,`name`,catName,islianiki, IFNULL(address,''),IFNULL(afm,'0') FROM customers WHERE isactive=1 ORDER BY islianiki DESC,`name`"  ;
    
    $sql10 = "SELECT t1.id,t1.dttm, t1.msg, t2.`name` AS postName   , '$WaiterId' AS currWaiterId 
              FROM wcalls t1 LEFT JOIN wcallposts t2 ON t1.fk_wcallposts=t2.id 
              WHERE t1.dttm >= '$TodayBeginDttm' AND t1.isdelivered=0 AND t1.isactive=1 AND t1.fk_waiters='$WaiterId' 
              ORDER BY t1.dttm";
    
    
    if($DebugON=="1"){
        $DebugStr = "jdataout $param   sql10:  $sql10";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $resultArr, $row10);
        array_push( $SentIds, $row10[0]);
    }
    $rs10->free();
    
    $SentIdsSTR = "(".implode(',', $SentIds).")";
    $sql20 = "UPDATE wcalls SET isdelivered='1',deliverydttm='$currDttm',fk_wcallstatus='3' WHERE id IN $SentIdsSTR";
    if($DebugON=="1"){
        $DebugStr = "jdataout $param   sql20:  $sql20";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $conn->query($sql20);
  
  
    
    //$resultArr[0] = array();
   // $resultArr[0] = $custArr;
    $conn->close();
    
    echo json_encode($resultArr);
    
}









if ($ok==1 && $param == "CLOUD_PRINTJOBS_GETDATA"){     //Sync Data To RSystem Andoid App   CUSTOMERS on the fly
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $TodayBeginDttm = getTodayBeginDttm();
    
    $MobileId =  $conn->real_escape_string($inParamsArr[0]);
    $WaiterId =  $conn->real_escape_string($inParamsArr[1]);
    
    $resultArr = array();
    $SentIds = array("-1");
    
    
    $sql10 = "SELECT id,dttm,ip,`port`,`data`   FROM printjobscloud WHERE isactive=1 ORDER BY id";
    //$sql10 = "SELECT id,dttm,ip,`port`,'XXXXXXX' FROM printjobscloud WHERE isactive=1 ORDER BY id";
 
    if($DebugON=="1"){
        $DebugStr = "jdataout $param   sql10:  $sql10";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        //$row10[4] = htmlspecialchars($row10[4], ENT_SUBSTITUTE);
        //$row10[4] = htmlspecialchars($row10[4], ENT_SUBSTITUTE,'UTF-8');
        //$row10[4] = htmlspecialchars($row10[4], ENT_QUOTES, 'UTF-8');      
        //$row10[4] = htmlspecialchars($row10[4], ENT_QUOTES);    
        $row10[4] = base64_encode($row10[4]);
        array_push( $resultArr, $row10);
        array_push( $SentIds, $row10[0]);
    }
    $rs10->free();
    
    
    
    
    
    
    $SentIdsSTR = "(".implode(',', $SentIds).")";
    $sql20 = "UPDATE printjobscloud SET isactive=0 WHERE id IN $SentIdsSTR";
    if($DebugON=="1"){
        $DebugStr = "jdataout $param   sql20:  $sql20";
        $DebugTxt = $conn->real_escape_string($DebugStr);
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
     $conn->query($sql20);
    
    
    
    $conn->close();
    
    echo json_encode($resultArr);
    
}













/*


if ($ok == 1 && $param == "RSYSTEMKDS_SYNCDOWN_DATA"){     //Sync Data Down To KDS
    
    
    $DebugText = "TLOG_MOB_SYNCDOWN_DATA     GO!============================";
    //send_debug_syslogFromNonSession($DebugText);
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    
    //$DebugTxt = "########  TLOG_MOB_SYNCDOWN_DATA  DevSN:$DevSN    DevKEY:$DevKEY   DevActvKEY:$DevActvKEY";
    ////send_debug_syslogFromNonSession($DebugTxt);
    
    
    $ThisDeviceIsAccepted = "0";
    $ThisDeviceIsAcceptedID = "-1";
    $sql05 = "SELECT id,`name` FROM licences WHERE serialnum='$DevSN' AND currkey='$DevKEY' AND activationkey='$DevActvKEY' AND limitdttm>='$currDttm' AND activationkey!='NONE'";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $ThisDeviceIsAccepted = "1";
        $ThisDeviceIsAcceptedID = $row05[0];
    }
    $rs05->free();
    
    
   
    
    
    
    
    
    $MaxSrvIdCustomers = $conn->real_escape_string($inParamsArr[0][0][1]);
    $MaxSrvIdProjects =  $conn->real_escape_string($inParamsArr[0][1][1]);
    $MaxSrvIdLogBook = $conn->real_escape_string($inParamsArr[0][2][1]);
    if($MaxSrvIdCustomers==""){$MaxSrvIdCustomers="1";}
    if($MaxSrvIdProjects==""){$MaxSrvIdProjects="1";}
    if($MaxSrvIdLogBook==""){$MaxSrvIdLogBook="1";}
    
    $DebugText = "TLOG_MOB_SYNCDOWN_DATA    MaxSrvIdCustomers:$MaxSrvIdCustomers    MaxSrvIdProjects:$MaxSrvIdProjects    MaxSrvIdLogBook:$MaxSrvIdLogBook ";
    //send_debug_syslogFromNonSession($DebugText);
    
    
    $customersArr = array();
    $sql10 = "SELECT id,`name`,contact, phones,email,afm, profession, address, `area`, isactive, id,'$currDttm'  FROM `customers`
                WHERE id>$MaxSrvIdCustomers AND isactive=1 ORDER BY id"  ;
    //send_debug_syslogFromNonSession("TLOG_MOB_SYNCDOWN_DATA  sql10   $sql10");
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $customersArr, $row10);
    }
    $rs10->free();
    
    
    
    $projectsArr = array();
    $sql10 = "SELECT id,`name`,begindttm,enddttm,fk_customers, fk_stage,'0',id FROM `projects` WHERE id>$MaxSrvIdProjects AND isactive=1 ORDER BY id"  ;
    //send_debug_syslogFromNonSession("TLOG_MOB_SYNCDOWN_DATA  sql10   $sql10");
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $projectsArr, $row10);
    }
    $rs10->free();
    
    
    
    
    $logbookArr = array();
    $sql10 = "SELECT t1.id,t1.dttm,t1.enddttm,IFNULL(t1.description,'.'),IFNULL(t1.remarks,''),t1.fk_stage,t1.hours,t1.price,t1.fk_projects,t1.fk_priority,t1.custperson,
                t1.fk_srvtypes,t1.isactive,t1.fk_customers,t1.id,'0'
             FROM `logbook`t1 LEFT JOIN con_techs_log t2 ON t2.fk_logbook=t1.id  WHERE t1.id>$MaxSrvIdLogBook
         AND t1.fk_stage=2 AND t1.isactive=1 AND t2.fk_techs='$DevTechId' ORDER BY t1.id"  ;
    
    ////send_debug_syslogFromNonSession("TLOG_MOB_SYNCDOWN_DATA  sql10   $sql10");
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push( $logbookArr, $row10);
    }
    $rs10->free();
    
    
    //----------------------------------------------------------
    
    
    
    $sql02 = "SELECT `param`,`value` FROM generalparams WHERE `param` = 'CUSTOMER';";
    $rs02 = $conn->query($sql02);
    while ($row02 = $rs02->fetch_array(MYSQLI_NUM)) {
        array_push($genParamsArr, $row02);
    }
    $rs02->free();
    
    
    $DevActKeyArr = array("ACTIVKEY","MOBT-0000000000");
    $sql02 = "SELECT 'ACTIVKEY',`activationkey` FROM licences WHERE `serialnum` = '$DevSN';";
    $rs02 = $conn->query($sql02);
    while ($row02 = $rs02->fetch_array(MYSQLI_NUM)) {
        $DevActKeyArr =$row02;
    }
    $rs02->free();
    array_push($genParamsArr, $DevActKeyArr);
    
    $DelLimitDttmArr = array("LIMITDTTM","2020-01-01 00:00:00");
    $sql02 = "SELECT 'LIMITDTTM', DATE_ADD('$currDttm', INTERVAL 20 DAY)  FROM licences WHERE `serialnum` = '$DevSN' AND  limitdttm>'$currDttm' ";
    $rs02 = $conn->query($sql02);
    while ($row02 = $rs02->fetch_array(MYSQLI_NUM)) {
        $DelLimitDttmArr =$row02;
    }
    $rs02->free();
    array_push($genParamsArr, $DelLimitDttmArr);
    
    
    
    
    
    $conn->close();
    
    
    $resultArr =  array();
    $resultArr[0] = array();
    $resultArr[1] = array();
    $resultArr[2] = array();
    $resultArr[3] = array();
    
    
    if($ThisDeviceIsAccepted == "1"){
        $resultArr[0] = $customersArr;
        $resultArr[1] = $projectsArr;
        $resultArr[2] = $logbookArr;
        $resultArr[3] = $genParamsArr;
    }
    
    echo json_encode($resultArr);
    
}



*/








if($ok=='0'){
    //echo "ERROR!!!!";
    $resultArr =  array();
    $resultArr[0] = "NO DATA";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}

?>