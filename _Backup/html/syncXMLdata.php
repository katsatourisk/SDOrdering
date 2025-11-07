<?php
header ('Content-Type: text/xml');

session_start();

$ok=0;

require ("RSfunctions.php");

$param = "NONE";



if( isset($_POST["param"]) ) {
    $param = $_POST['param'];
    $inDataArr = $_POST['DataArr'];
    if($param!='' && $param!="NONE" && sizeof($inDataArr)>0){
        $ok=1;
    }
 
    $serverIP = $_SERVER["SERVER_ADDR"];
    $DebugText = "syncExtData at $serverIP  POST  param:$param ";
    send_debug_syslogFromNonSession($DebugText);
    
}









if ($ok == 1 && $param == "CustomersDataFromFrontOffice"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $DebugText = "CustomersDataFromFrontOffice   at $serverIP  on  $currDttm";
    send_debug_syslogFromNonSession($DebugText);
    
    $inDataArrSize = sizeof($inDataArr);
    for ($i=0; $i< $inDataArrSize; $i++){
        
        $id= $conn->real_escape_string($inDataArr[0]);
        $cname = $conn->real_escape_string($inDataArr[$i][1]);
        $remarks = $conn->real_escape_string($inDataArr[$i][2]);
        $contact = $conn->real_escape_string($inDataArr[$i][3]);
        $isactive = $conn->real_escape_string($inDataArr[$i][4]);
        $afm = $conn->real_escape_string($inDataArr[$i][5]);
        $extId = "-1";
        
        $CurrCustomerExists="0";
        $sql10 = "SELECT id,`name` FROM customers WHERE extId='$id'";
        $rs10 = $conn->query($sql10);
        while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
            $CurrCustomerExists="1";
        }
        $rs10->free();
        
        
       $sql15 = "UPDATE customers SET isactive='0' WHERE ishotel='1'";
       $conn->query($sql15);
       
        
        if( $CurrCustomerExists=="1"){
            $sql20 = "UPDATE customers SET `name`='$cname',remarks='$remarks', contact='$contact', isactive='$isactive', afm='$afm' WHERE extId='$id' AND ishotel='1'";
            $conn->query($sql20);
        }else{
            $sql20 = "INSERT INTO customers (`name`,remarks,contact,isactive,afm,extId,ishotel) VALUES ('$cname','$remarks','$contact','$isactive','$afm','$id','1')";
            $conn->query($sql20);
            $newCustomerId = $conn->insert_id;
        }   
    }
    $conn->close();
    
    echo "<RSystem>\n";
    echo "<RSystem_Data  result=\"SUCCESS\"  />\n";
    echo "</RSystem>\n";
    
    
}











if ($ok == 1 && $param == "GetAllCustomerKiniseisFromFrontOffice"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    $currDttm = getCurrentMysqlDateTime();
    
    
    $resultArr =  array();
   
    $sql20 = "SELECT t1.id,t1.dttm,t2.extId AS extCustId, t1.fk_cust_kintypes,t1.aitiologia, t1.ammount, t1.remarks,
                   t1.fk_parastatika, t1.fk_paytypes, t1.extid
              FROM cust_kiniseis t1 LEFT JOIN customers t2 ON t1.fk_customers=t2.id
              WHERE  t1.extid='-1' AND  t1.dttm >= DATE_ADD('$currDttm', INTERVAL -2 DAY)
              ORDER BY t1.dttm";
    
    //$DebugText = "GetALLCustomerKiniseisFromFrontOffice sql20:  $sql20";
    //send_debug_syslogFromOuterScripts($DebugText,7,$LogSrv_Host,$LogSrv_Prt);
    
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row20);
    }
    $rs20->free();
    
    $conn->close();
    
    echo "<RSystem>\n";
    $resultArrSize = sizeof($resultArr);
    for ($i=0; $i< $resultArrSize; $i++){
        $rec = array();
        $rec = $resultArr[$i];
        echo "<RSystem_Data id=\"$rec[0]\"  dttm=\"$rec[1]\"   custId=\"$rec[2]\"   ktype=\"$rec[3]\"   aitiologia=\"$rec[4]\"   ammount=\"$rec[5]\"         />\n";
    }   
    echo "</RSystem>\n";
}










if  ($ok != 1){
    echo "<RSystem>\n";
    echo "<RSystem_Data  result=\"NONE\"  />\n";
    echo "</RSystem>\n";
}

?>