<?php
session_start();

$ok=0;
$CrossDomainData=0;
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

$param = "NONE";

if( isset($_POST["param"]) ) {
    $param = $_POST['param'];
    $inParamsArr = $_POST['jDataArr'];
 
    
    if($param!='' && $param!="NONE" && sizeof($inParamsArr)>0){
        $ok=1;
    }
    
    
    $serverIP = $_SERVER["SERVER_ADDR"];
    $DebugText = "syncExtData at $serverIP  POST  param:$param ";
    send_debug_syslogFromNonSession($DebugText);
  
}




//-----------------SUNC UP ----------------------------------------------------------------------------------------


if ($ok == 1 && $param == "SyncUpCustomersData"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    
    $DebugText = "SyncUpCustomersData   at $serverIP ";
    send_debug_syslogFromNonSession($DebugText);
     
    $inParamsArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $inParamsArrSize; $i++){
        
        $id= $conn->real_escape_string($inParamsArr[0]);
        $cname = $conn->real_escape_string($inParamsArr[$i][1]);
        $remarks = $conn->real_escape_string($inParamsArr[$i][3]);
        $ctype = $conn->real_escape_string($inParamsArr[$i][4]);
        $contact = $conn->real_escape_string($inParamsArr[$i][5]);
        $profession = $conn->real_escape_string($inParamsArr[$i][6]);
        $address = $conn->real_escape_string($inParamsArr[$i][7]);
        $area = $conn->real_escape_string($inParamsArr[$i][8]);
        $city = $conn->real_escape_string($inParamsArr[$i][9]);
        $afm = $conn->real_escape_string($inParamsArr[$i][10]);
        $doy = $conn->real_escape_string($inParamsArr[$i][11]);
        $toMobiles =$conn->real_escape_string($inParamsArr[$i][12]);
        $extId =$conn->real_escape_string($inParamsArr[$i][13]);
        
        if($cname==""){$cname=="ΠΕΛΑΤΗΣ";}
        if($profession=="" && $ctype=="1"){$profession="ΙΔΙΩΤΗΣ";}
        if($profession=="" && $ctype=="2"){$profession="ΕΠΙΧΕΙΡΗΣΗ";}
        if($profession=="" && $ctype=="3"){$profession="ΑΥΤΟΠΑΡΑΔΟΣΗ";}
    
    
        
       
        
        $sql10 = "INSERT INTO `customers` (`name`,remarks,fk_customertypes,person,profession,address,`area`,city,afm,doy,tomobiles,extId) VALUES
                ('$cname','$remarks','$ctype','$contact','$profession','$address','$area','$city','$afm','$doy','$toMobiles','$extId')";
        
       // $DebugText = "SyncUpCustomersData at  $serverIP | sql10:$sql10  ";
      //  send_debug_syslogFromNonSession($DebugText,7);
        
        
        $conn->query($sql10);
        $newCustomerId = $conn->insert_id;
        $inParamsArr[$i][13] = $newCustomerId;
    }
    $conn->close();
    echo json_encode($inParamsArr);
}










if ($ok == 1 && $param == "SyncUpCustKiniseisData"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
   
    //        $sql120 = "SELECT id,`name`,remarks,person,profession,address,area,city,afm,doy,tomobiles FROM customers WHERE id='$customerId'";
    
    
    $DebugText = "SyncUpCustKiniseisData     at $serverIP  ";
    send_debug_syslogFromNonSession($DebugText);
    
    /*
     *    $sql20 = "SELECT t1.id,t1.dttm,t2.extId AS extCustId, t1.fk_custkin_types,t1.aitiologia, t1.ammount, t1.remarks,
                   t1.fk_parastatika, t1.fk_paytypes,t1.extid
              FROM cust_kiniseis t1 LEFT JOIN customers t2 ON t1.fk_customers=t2.id
              WHERE  t1.extid='-1' AND  t1.dttm >= DATE_ADD('$currDttm', INTERVAL -7 DAY)
              ORDER BY t1.dttm";
     */
    $inParamsArrSize = sizeof($inParamsArr);
    for ($p=0; $p< $inParamsArrSize; $p++){
        
        
        $id= $conn->real_escape_string($inParamsArr[$p][0]);
        $dttm = $conn->real_escape_string($inParamsArr[$p][1]);
        $custId = $conn->real_escape_string($inParamsArr[$p][2]);
        $kType = $conn->real_escape_string($inParamsArr[$p][3]);
        $aitiologia = $conn->real_escape_string($inParamsArr[$p][4]);
        $ammount = $conn->real_escape_string($inParamsArr[$p][5]);
        $remarks = $conn->real_escape_string($inParamsArr[$p][6]);
        $fkparastatika = $conn->real_escape_string($inParamsArr[$p][7]);
        $fkpaytypes = $conn->real_escape_string($inParamsArr[$p][8]);
        $extId = $conn->real_escape_string($inParamsArr[$p][9]);
        
        $sql20 = "INSERT INTO cust_kiniseis (dttm,fk_customers,fk_cust_kintypes,aitiologia,ammount,remarks,fk_parastatika,fk_paytypes,extId) 
                VALUES ('$dttm','$custId','$kType','$aitiologia','$ammount','$remarks',' $fkparastatika','$fkpaytypes','-1')";
        
       // $DebugText = "SyncUpCustKiniseisData     at $serverIP  sql20: $sql20";
      //  send_debug_syslogFromNonSession($DebugText);
        
        
        $conn->query($sql20);
        $newCustKinrId = $conn->insert_id;
        $inParamsArr[$p][9] = $newCustKinrId;
        
    }//end for 
    
    $conn->close();

    echo json_encode($inParamsArr);
}










//-----------------SUNC DOWN ----------------------------------------------------------------------------------------




if ($ok == 1 && $param == "SyncDownMasterTablesData"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $resultArr=array();
    $resultArr[0]=array();
    $resultArr[1]=array();
    $resultArr[2]=array();
    $resultArr[3]=array();
    $resultArr[4]=array();
    $resultArr[5]=array();
    $resultArr[6]=array();
    $resultArr[7]=array();
    $resultArr[8]=array();
    $resultArr[9]=array();
    $resultArr[10]=array();
    
    
    
    $DebugText = "SyncUpCustomersData   at $serverIP ";
    send_debug_syslogFromNonSession($DebugText);
    
    //  $id= $conn->real_escape_string($inParamsArr[0]);
    
    $currArr = array();
    $sql10 = "SELECT id,`name`,reppr FROM serveorder ORDER BY id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($currArr, $row10);
    }
    $rs10->free();
    $resultArr[1]= $currArr;
    
    
    $currArr = array();
    $sql10 = "SELECT id,`name`,isactive,reppr FROM itemgroups ORDER BY id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
      
        array_push($currArr, $row10);
    }
    $rs10->free();
    $resultArr[2]= $currArr;
    
    $currArr = array();
    $sql10 = "SELECT id,`name`,isactive,reppr,btncolor,fk_itemgroups FROM itemcats ORDER BY id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
      
        array_push($currArr, $row10);
    }
    $rs10->free();
    $resultArr[3]= $currArr;
    
    
    $currArr = array();
    $sql10 = "SELECT id,`name`,isactive,reppr,btncolor,longname,name2,erpcode,fk_itemcats,fk_serveorder  FROM items ORDER BY id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
      
        array_push($currArr, $row10);
    }
    $rs10->free();
    $resultArr[4]= $currArr;
    
    
    
    $currArr = array();
    $sql10 = "SELECT id,`name`,isactive,reppr FROM remarkcats ORDER BY id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
      
        array_push($currArr, $row10);
    }
    $rs10->free();
    $resultArr[5]= $currArr;
    
    
    
    $currArr = array();
    $sql10 = "SELECT id,`name`,isactive,reppr,erpcode,name2,fk_remarkcats FROM remarks ORDER BY id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
      
        array_push($currArr, $row10);
    }
    $rs10->free();
    $resultArr[6]= $currArr;
    
    
    
    $currArr = array();
    $sql10 = "SELECT id,`fk_items`,fk_remarks FROM con_items_remarks ORDER BY id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
      
        array_push($currArr, $row10);
    }
    $rs10->free();
    $resultArr[7]= $currArr;
    
    
        
    
    $currArr = array();
    $sql10 = "SELECT id,`name`,isactive,isfirst,isdelivery,istakeaway,tomobiles,erpcode FROM pricelists ORDER BY id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
      
        array_push($currArr, $row10);
    }
    $rs10->free();
    $resultArr[8]= $currArr;
    
    
   
    
    
    $currArr = array();
    $sql10 = "SELECT id,`price`,fk_items,fk_pricelists,fk_vat FROM itemprices ORDER BY id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
      
        array_push($currArr, $row10);
    }
    $rs10->free();
    $resultArr[9]= $currArr;
    
    
    
    $currArr = array();
    $sql10 = "SELECT id,`price`,fk_remarks,fk_pricelists FROM remarkprices ORDER BY id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($currArr, $row10);
    }
    $rs10->free();
    $resultArr[10]= $currArr;
    
    
    
    
    $conn->close();
    echo json_encode($resultArr);
}












if($ok=='0'){
    //echo "ERROR!!!!";
    $resultArr =  array();
    $resultArr[0] = "NO DATA";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}



?>