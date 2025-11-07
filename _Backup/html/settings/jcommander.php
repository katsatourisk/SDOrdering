<?php

$ok=0;
$lifetime=18000;

$currentusrid = '1';
$currCustomerId = '1';

session_start();
setcookie(session_name(),session_id(),time()+$lifetime);
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
    $currCustomerId = $_SESSION['cust_id'];
    $ok=1;
}

require ("RSfunctions.php");

$param = "NONE";
$inRawData="";
$inParamsArr = array();
$resultArr =  array();


if( isset($_POST["param"]) ) {
    $param = $_POST['param'];
    $inParamsArr = $_POST['jDataArr'];
    if($param!='' && $param!="NONE" && sizeof($inParamsArr)>0){
        $ok=1;
    }
    
    if (!is_ajax()) {
        $ok=0;
    }
}





if(isset($_POST["PostData"]) ) {
    
    $obj = json_decode(stripslashes($_POST['PostData']));
    $MyJData = $obj->rec;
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
            $IncomingArrSize = $MyRec->ArrSize;
            for ($i=0; $i< $IncomingArrSize; $i++){
                $currInputStr = "x".strval($i);
                $inParamsArr[$i] = $MyRec->$currInputStr;
            }
        }
    }//end for
    
    $debugval0 = $inParamsArr[0];
    $debugval1 = $inParamsArr[1];
    $debugval2 = $inParamsArr[2];
    
    
    
    
    $ok= checkIfDeviceIsAllowed( $DevSN, $DevMAC, $param , $DevPswd );
    
    LogDebugData("jcommander FROM ANDROID:     param:$param    ok:$ok    Params0:$debugval0  Params1:$debugval1  Params2:$debugval2 ");
    
}










if ($ok == 1 && $param == "003_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    $inOrderID =  $conn->real_escape_string($inParamsArr[1]);
    $inOlID =  $conn->real_escape_string($inParamsArr[2]);
    
    
    
    $origFkItems="-1";
    $origQty="0";
    $origPrice="-1";
    $origStage="-1";
    $origFkPrlist="-1";
    $origFkSrvOrder="-1";
    
    $sql10 = "SELECT id,fk_orders,fk_items,qty,price,stage,fk_pricelists,fk_serveorder FROM orderlines WHERE id='$inOlID'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $origFkItems = $row10[2];
        $origQty = $row10[3];
        $origPrice = $row10[4];
        $origStage = $row10[5];
        $origFkPrlist = $row10[6];
        $origFkSrvOrder = $row10[7];        
    }
    $rs10->free();
    
    
    $afterQty =  $origQty-1;
    $afterPrice = round((($origPrice/$origQty)*$afterQty),2);
    
    $sql15 = "UPDATE orderlines SET qty='$afterQty',price='$afterPrice' WHERE id='$inOlID'";
    $conn->query($sql15);
    
    $newPrice =  round(($origPrice/$origQty),2);
    $sql20 = "INSERT INTO orderlines (fk_orders,fk_items,qty,price,stage,fk_pricelists,fk_serveorder) VALUES ('$inOrderID','$origFkItems','1','$newPrice','$origStage','$origFkPrlist','$origFkSrvOrder')";
    $conn->query($sql20);
    $newOlID = $conn->insert_id;
    
    
    
    $OLRemarskArr = array();
    $sql30 = "SELECT id,qty,price,fk_remarkmults,fk_orderlines,fk_remarks,`name` FROM con_ol_remarks WHERE fk_orderlines='$inOlID'";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($OLRemarskArr, $row30);
    }
    $rs30->free();
     
    
    $ArrSize = sizeof($OLRemarskArr);
    for ($i=0; $i< $ArrSize; $i++){
        
        $afterRemPrice = round((($OLRemarskArr[2]/$OLRemarskArr[2])*$afterQty),2);
        $sql35="UPDATE con_ol_remarks SET qty='$afterQty',price='$afterRemPrice' WHERE id='$OLRemarskArr[0]'";
        $conn->query($sql35);
        
        $newRemarkPrice=round((($OLRemarskArr[2]/$OLRemarskArr[2])),2);
        $sql40 = "INSERT INTO con_ol_remarks (qty,price,fk_remarkmults,fk_orderlines,fk_remarks,`name`) VALUES ('1','$newRemarkPrice','$OLRemarskArr[3]','$OLRemarskArr[4]','$OLRemarskArr[5]','$OLRemarskArr[6]')";
        $conn->query($sql40);
        
    }
    
 
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $sql10;
    $resultArr[2] = $sql15;
    $resultArr[3] = $sql20;
    $resultArr[4] = $sql30;
    $resultArr[5] = $sql35;
    $resultArr[6] = $sql40;
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "003_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    $inAccID =  $conn->real_escape_string($inParamsArr[1]);
    $inCustD =  $conn->real_escape_string($inParamsArr[2]);
    
    $sql10 = "UPDATE `accounts` SET fk_customers='$inCustD' WHERE id='$inAccID'";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $sql10;
    echo json_encode($resultArr);
}








if ($ok == 1 && $param == "120_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
        
    $sql10 = "DELETE FROM con_ol_remarks WHERE id>1";
    $conn->query($sql10);
    
    $sql12 = "DELETE FROM orderlines WHERE id>1";
    $conn->query($sql12);
    
    $sql14 = "DELETE FROM orders WHERE id>1";
    $conn->query($sql14);
    
    $sql16 = "DELETE FROM accounts WHERE id>1";
    $conn->query($sql16);
    
    $sql18 = "DELETE FROM paymentlines WHERE id>1";
    $conn->query($sql18);
    
    $sql20 = "DELETE FROM payments WHERE id>1";
    $conn->query($sql20);
    
    
    $sql20 = "DELETE FROM payments WHERE id>1";
    $conn->query($sql20);
    
    $sql22 = "DELETE FROM parlines WHERE id>1";
    $conn->query($sql22);
    
    $sql24 = "DELETE FROM parastatika WHERE id>1";
    $conn->query($sql24);
    
    $sql26 = "UPDATE parseires SET lastnum='0'";
    $conn->query($sql26);
   
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $sql10;
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "200_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];
   
    
    $sql10 = "INSERT INTO `itemgroups` (`name`,reppr) VALUES ('$sname','$reppr')";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "200_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];
  
    
    $sql10 = "UPDATE `itemgroups` SET `name`='$sname',reppr='$reppr',isactive='1' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "200_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];

    $sql10 = "UPDATE `itemgroups` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}












if ($ok == 1 && $param == "202_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];
    $gId = $inParamsArr[3];
    $color = $inParamsArr[4];
    
    $sql10 = "INSERT INTO `itemcats` (`name`,reppr,fk_itemgroups,btncolor) VALUES ('$sname','$reppr','$gId','$color')";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "202_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];
    $gId = $inParamsArr[3];
    $color = $inParamsArr[4];
    
    $sql10 = "UPDATE `itemcats` SET `name`='$sname',reppr='$reppr',fk_itemgroups='$gId',btncolor='$color',isactive='1' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "202_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];
    $gId = $inParamsArr[3];
    $color = $inParamsArr[4];
    $sql10 = "UPDATE `itemcats` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}






















if ($ok == 1 && $param == "204_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $itname = $inParamsArr[1];
    $itname2= $inParamsArr[2];
    $catid = $inParamsArr[3];
    $srvpr = $inParamsArr[4];
    $reppr = $inParamsArr[5];
    $erpcode = $inParamsArr[6];
    $itemnotes = $inParamsArr[7];
    $color = $inParamsArr[8];
    if($itname2==""){$itname2=$itname;}
    
    $sql10 = "INSERT INTO `items` (`name`,name2,fk_itemcats,fk_serveorder,reppr,erpcode,longname,btncolor) VALUES 
               ('$itname','$itname2','$catid','$srvpr','$reppr','$erpcode','$itemnotes','$color')";
    $conn->query($sql10);
    $newItemId = $conn->insert_id;
    
    $sql20 = "INSERT INTO itemprices(fk_items,fk_pricelists,price) VALUES ('$newItemId','1','0')";
    $conn->query($sql20);
    
    $sql30 = "INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$newItemId','2')";
    $conn->query($sql30);
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "204_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $id= $inParamsArr[0];
    $itname = $inParamsArr[1];
    $itname2= $inParamsArr[2];
    $catid = $inParamsArr[3];
    $srvpr = $inParamsArr[4];
    $reppr = $inParamsArr[5];
    $erpcode = $inParamsArr[6];
    $itemnotes = $inParamsArr[7];
    $color = $inParamsArr[8];
    if($itname2==""){$itname2=$itname;}
    $sql10 = "UPDATE `items` SET `name`='$itname' ,name2='$itname2' ,fk_itemcats='$catid' ,fk_serveorder='$srvpr' ,reppr='$reppr' ,erpcode='$erpcode' ,
                longname='$itemnotes' ,btncolor='$color' ,isactive='1' WHERE id='$id'";  
    $conn->query($sql10); 
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "204_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $id= $inParamsArr[0];
    $itname = $inParamsArr[1];
    $itname2= $inParamsArr[2];
    $catid = $inParamsArr[3];
    $srvpr = $inParamsArr[4];
    $reppr = $inParamsArr[5];
    $erpcode = $inParamsArr[6];
    $itemnotes = $inParamsArr[7];
    $color = $inParamsArr[8];
    if($itname2==""){$itname2=$itname;}
    $sql10 = "UPDATE `items` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}























if ($ok == 1 && $param == "210_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];
    
    
    $sql10 = "INSERT INTO `remarkcats` (`name`,reppr) VALUES ('$sname','$reppr')";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "210_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];
    
    
    $sql10 = "UPDATE `remarkcats` SET `name`='$sname',reppr='$reppr',isactive='1' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "210_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];
    
    $sql10 = "UPDATE `remarkcats` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}














if ($ok == 1 && $param == "212_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $rname = $inParamsArr[1];
    $name2 = $inParamsArr[2];
    $reppr = $inParamsArr[3];
    $erpcode = $inParamsArr[4];
    $remcatId = $inParamsArr[5];
    if($name2==""){$name2 = $rname;}
    
    $sql10 = "INSERT INTO `remarks` (`name`,name2, reppr, erpcode, fk_remarkcats)  VALUES ('$rname','$name2','$reppr','$erpcode','$remcatId')";
    $conn->query($sql10);
    $newRemarkId = $conn->insert_id;
    
    $sql20 = "INSERT INTO remarkprices (fk_remarks,fk_pricelists,price) VALUES ('$newRemarkId','1','0')";
    $conn->query($sql20);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "212_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $rname = $inParamsArr[1];
    $name2 = $inParamsArr[2];
    $reppr = $inParamsArr[3];
    $erpcode = $inParamsArr[4];
    $remcatId = $inParamsArr[5];
    if($name2==""){$name2 = $rname;}
    
    
    $sql10 = "UPDATE `remarks` SET `name`='$rname',name2='$name2', reppr='$reppr', erpcode='$erpcode', fk_remarkcats='$remcatId', isactive='1' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "212_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $rname = $inParamsArr[1];
    $name2 = $inParamsArr[2];
    $reppr = $inParamsArr[3];
    $erpcode = $inParamsArr[4];
    $remcatId = $inParamsArr[5];
    if($name2==""){$name2 = $rname;}
    
    
    $sql10 = "UPDATE `remarks` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}











if ($ok == 1 && $param == "214_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    /*
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    */
    $id= $inParamsArr[0];
    $groupFLT = $conn->real_escape_string($inParamsArr[1]);
    $catFLT = $conn->real_escape_string($inParamsArr[2]);
    $itemFLT =$conn->real_escape_string($inParamsArr[3]);
    if($groupFLT==""){$groupFLT = "%";}
    if($catFLT==""){$catFLT = "%";}
    if($itemFLT==""){$itemFLT = "%";}
    
    $ArrSize = sizeof($inParamsArr[4]);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[4][$i]= $conn->real_escape_string($inParamsArr[4][$i]);
    }
    
    $SelRemIdsArr = array();
    $SelRemIdsArr = $inParamsArr[4];
    
    $SelItemsIdsArr = array();
    $sql10 = "SELECT id,`name` FROM view_items WHERE gId LIKE '$groupFLT' AND catId LIKE '$catFLT' AND id LIKE '$itemFLT' AND id>1";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($SelItemsIdsArr, $row10[0]);
    }
    $rs10->free();
    
    
    $ArrSizeRem = sizeof($SelRemIdsArr);
    $ArrSizeItems = sizeof($SelItemsIdsArr);
    for ($r=0; $r< $ArrSizeRem; $r++){
        $currRemId = $SelRemIdsArr[$r];
        for ($t=0; $t< $ArrSizeItems; $t++){
            $currItemId = $SelItemsIdsArr[$t];
            $sql20 = "INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$currItemId','$currRemId')";
            $conn->query($sql20);
        }//end for t
    }//end for r
   
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $ArrSizeRem;
    $resultArr[4] = $ArrSizeItems;
    $resultArr[5] = $sql20;
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "214_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    /*
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    */
    $id= $inParamsArr[0];
    $groupFLT = $conn->real_escape_string($inParamsArr[1]);
    $catFLT = $conn->real_escape_string($inParamsArr[2]);
    $itemFLT =$conn->real_escape_string($inParamsArr[3]);
    if($groupFLT==""){$groupFLT = "%";}
    if($catFLT==""){$catFLT = "%";}
    if($itemFLT==""){$itemFLT = "%";}
    
    
    /*
    $ArrSize = sizeof($inParamsArr[4]);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[4][$i]= $conn->real_escape_string($inParamsArr[4][$i]);
    }
    */
    
    
    $SelRemIdsArr = array();
    $SelRemIdsArr = $inParamsArr[4];
    
    $SelItemsIdsArr = array();
    $sql10 = "SELECT id,`name` FROM view_items WHERE gId LIKE '$groupFLT' AND catId LIKE '$catFLT' AND id LIKE '$itemFLT' AND id>1";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($SelItemsIdsArr, $row10[0]);
    }
    $rs10->free();
    
    $ArrSizeRem = sizeof($SelRemIdsArr);
    $ArrSizeItems = sizeof($SelItemsIdsArr);
    for ($r=0; $r< $ArrSizeRem; $r++){
        $currRemId = $SelRemIdsArr[$r];
        for ($t=0; $t< $ArrSizeItems; $t++){
            $currItemId = $SelItemsIdsArr[$t];
            $sql20 = "DELETE FROM con_items_remarks WHERE fk_items='$currItemId' AND fk_remarks='$currRemId'";
            $conn->query($sql20);
        }//end for t
    }//end for r
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $ArrSizeRem;
    $resultArr[4] = $ArrSizeItems;
    $resultArr[5] = $sql20;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "214_40"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRemId = $inParamsArr[$i][2];
        $currItemId = $inParamsArr[$i][1];
        $sql20 = "DELETE FROM con_items_remarks WHERE fk_items='$currItemId' AND fk_remarks='$currRemId'";
        $conn->query($sql20);
    }

    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $ArrSizeRem;
    $resultArr[4] = $ArrSizeItems;
    $resultArr[5] = $sql20;
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "214_50"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $remarkdsArr=array();
    $catIdsArr=array();
    
    
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRemId = $inParamsArr[$i][2];
        $currCatId = $inParamsArr[$i][3];
        array_push($remarkdsArr, $currRemId);
        array_push($catIdsArr, $currCatId);
 
    }
    $remarkdsArr = array_unique($remarkdsArr);
    $catIdsArr = array_unique($catIdsArr);
    
    $catIdsSTR = "(".implode(',', $catIdsArr).")";
    $remarkIdsSTR = "(".implode(',', $remarkdsArr).")";
    
    $sql10 = "DELETE FROM con_items_remarks WHERE fk_remarks IN $remarkIdsSTR AND fk_items IN (SELECT id FROM view_items WHERE  catId IN $catIdsSTR )";
    $conn->query($sql10);
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $ArrSizeRem;
    $resultArr[4] = $ArrSizeItems;
    $resultArr[5] = $sql20;
    echo json_encode($resultArr);
}
































if ($ok == 1 && $param == "220_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];
    
    
    $sql10 = "INSERT INTO `pricelists` (`name`,reppr) VALUES ('$sname','$reppr')";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "220_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $reppr = $inParamsArr[2];
    
    
    $sql10 = "UPDATE `pricelists` SET `name`='$sname',reppr='$reppr',isactive='1' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "220_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
       
    $id =  $conn->real_escape_string($inParamsArr[0]);
      
    $sql10 = "UPDATE `pricelists` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}













if ($ok == 1 && $param == "222_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        for ($r=0; $r< 5; $r++){
            $inParamsArr[$i][$r]= $conn->real_escape_string($inParamsArr[$i][$r]);
        }
    }
    
    
    for ($i=0; $i< $ArrSize; $i++){
        $currConId = $inParamsArr[$i][0];
        $currItemId = $inParamsArr[$i][1];
        $currPrListId = $inParamsArr[$i][2];
        $currPrice = $inParamsArr[$i][3];
        $currVatId = $inParamsArr[$i][4];  
        
        $sql10 = "UPDATE itemprices SET fk_items='$currItemId', fk_pricelists='$currPrListId', fk_vat='$currVatId',price='$currPrice' WHERE id='$currConId'";
        if($currConId=="-1"){
            $sql10="INSERT INTO itemprices (fk_items,fk_pricelists,fk_vat,price) VALUES ('$currItemId','$currPrListId','$currVatId','$currPrice')";
        }
        $conn->query($sql10);
        /*
        //--------DEBUG  -------------
        $myDebugData = 'sql10   '.$conn->real_escape_string($sql10);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        */
        
    }
      
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $ArrSize;
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "224_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        for ($r=0; $r< 5; $r++){
            $inParamsArr[$i][$r]= $conn->real_escape_string($inParamsArr[$i][$r]);
        }
    }
    
    
    for ($i=0; $i< $ArrSize; $i++){
        $currConId = $inParamsArr[$i][0];
        $currRemId = $inParamsArr[$i][1];
        $currPrListId = $inParamsArr[$i][2];
        $currPrice = $inParamsArr[$i][3];
        
        $sql10 = "UPDATE remarkprices SET fk_remarks='$currRemId', fk_pricelists='$currPrListId', price='$currPrice' WHERE id='$currConId'";
        if($currConId=="-1"){
            $sql10="INSERT INTO remarkprices (fk_items,fk_pricelists,price) VALUES ('$currRemId','$currPrListId','$currPrice')";
        }
        $conn->query($sql10);
        
    }
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $ArrSize;
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "230_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        for ($r=0; $r< 5; $r++){
            $inParamsArr[$i][$r]= $conn->real_escape_string($inParamsArr[$i][$r]);
        }
    }
    
    
    for ($i=0; $i< $ArrSize; $i++){
        $currItemId = $inParamsArr[$i][0];
        $currPortions = $inParamsArr[$i][1];
        
        $sql10 = "UPDATE items SET portions='$currPortions' WHERE id='$currItemId'";
       
        $conn->query($sql10);
        
    }
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $ArrSize;
    echo json_encode($resultArr);
}
















if ($ok == 1 && $param == "300_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    /*
    for ($i=0; $i< 14; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    */
    $id= $inParamsArr[0];
    $cname = $inParamsArr[1];
    $ctype = $inParamsArr[2];
    $profession = $inParamsArr[3];
    $contact = $inParamsArr[4];
    $address = $inParamsArr[5];
    $area = $inParamsArr[6];
    $city = $inParamsArr[7];
    $afm = $inParamsArr[8];
    $doy = $inParamsArr[9];
    $remarks = $inParamsArr[10];
    $deliverynotes = $inParamsArr[11];
    $floor = $inParamsArr[12];
    $ringname = $inParamsArr[13];
   /*
    $ArrSize = sizeof($inParamsArr[14]);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[14][$i]= $conn->real_escape_string($inParamsArr[14][$i]);
    }
    */
    $phonesArr = array();
    $phonesArr =  $inParamsArr[14];
    
    if($cname==""){$cname=="ΠΕΛΑΤΗΣ";}
    if($contact==""){$contact==$cname;}
    if($address==""){$address==null;}
    if($area==""){$area==null;}
    if($city==""){$city==null;}
    if($afm==""){$afm==null;}
    if($doy==""){$doy==null;}
    if($deliverynotes==""){$deliverynotes==null;}
    if($floor==""){$floor==null;}
    if($ringname==""){$ringname==null;}
    if($profession=="" && $ctype=="1"){$profession="ΙΔΙΩΤΗΣ";}
    if($profession=="" && $ctype=="2"){$profession="ΕΠΙΧΕΙΡΗΣΗ";}
    if($profession=="" && $ctype=="3"){$profession="ΑΥΤΟΠΑΡΑΔΟΣΗ";}
    
    
    $sql10 = "INSERT INTO `customers` (`name`,remarks,fk_customertypes) VALUES ('$cname','$remarks','$ctype')";
    $conn->query($sql10);
    $newCustomerId = $conn->insert_id;
    
    
    $sql20 = "INSERT INTO custdetails (person,profession,address,`area`,city,afm,doy,deliveryremarks,floor,ringname,fk_customers) VALUES 
                                    ('$contact','$profession','$address','$area','$city','$afm','$doy','$deliverynotes','$floor','$ringname','$newCustomerId')";
    $conn->query($sql20);
    
    //$phonesArr
    $newPhoneIds = array();
    $PhonesArrSize = sizeof($phonesArr);
    for ($t=0; $t< $PhonesArrSize; $t++){
        $currPhoneId = $conn->real_escape_string($phonesArr[$t][0]);
        $currPhoneNum =  $conn->real_escape_string($phonesArr[$t][1]);
        if($currPhoneId=="-1"){
            $sql50 = "INSERT INTO phones (phone,fk_customers) VALUES ('$currPhoneNum','$newCustomerId')";
            $conn->query($sql50);
            $newPhonerecId = $conn->insert_id;
            array_push($newPhoneIds, $newPhonerecId);
        }else{
            $sql50 = "UPDATE phones SET phone='$currPhoneNum' WHERE id='$currPhoneId'";
            $conn->query($sql50);
            array_push($newPhoneIds, $currPhoneId);
        }
    }//end for t
    
   // $newPhoneIdsSTR = json_encode($newPhoneIds);
    $newPhoneIdsSTR = implode (", ", $newPhoneIds);
    $sql60 = "DELETE FROM phones WHERE fk_customers='$newCustomerId' AND id NOT IN ($newPhoneIdsSTR)";
    $conn->query($sql60);
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $sql20;
    $resultArr[4] = $sql50;
    $resultArr[5] = $sql60;
    echo json_encode($resultArr);
}









if ($ok == 1 && $param == "300_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    for ($i=0; $i< 14; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $cname = $inParamsArr[1];
    $ctype = $inParamsArr[2];
    $profession = $inParamsArr[3];
    $contact = $inParamsArr[4];
    $address = $inParamsArr[5];
    $area = $inParamsArr[6];
    $city = $inParamsArr[7];
    $afm = $inParamsArr[8];
    $doy = $inParamsArr[9];
    $remarks = $inParamsArr[10];
    $deliverynotes = $inParamsArr[11];
    $floor = $inParamsArr[12];
    $ringname = $inParamsArr[13];
    /*
    $ArrSize = sizeof($inParamsArr[14]);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[14][$i]= $conn->real_escape_string($inParamsArr[14][$i]);
    }
    */
    $phonesArr = array();
    $phonesArr =  $inParamsArr[14];
    
    if($cname==""){$cname=="ΠΕΛΑΤΗΣ";}
    if($contact==""){$contact==$cname;}
    if($address==""){$address==null;}
    if($area==""){$area==null;}
    if($city==""){$city==null;}
    if($afm==""){$afm==null;}
    if($doy==""){$doy==null;}
    if($deliverynotes==""){$deliverynotes==null;}
    if($floor==""){$floor==null;}
    if($ringname==""){$ringname==null;}
    if($profession=="" && $ctype=="1"){$profession="ΙΔΙΩΤΗΣ";}
    if($profession=="" && $ctype=="2"){$profession="ΕΠΙΧΕΙΡΗΣΗ";}
    if($profession=="" && $ctype=="3"){$profession="ΑΥΤΟΠΑΡΑΔΟΣΗ";}
    
    
    $sql10 = "UPDATE customers SET  `name`='$cname' ,remarks='$remarks',fk_customertypes='$ctype', isactive='1'  WHERE id='$id';";
    $conn->query($sql10);
    
    $DetailId = "-1";
    $sql20 = "SELECT id,person FROM custdetails WHERE fk_customers='$id'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $DetailId =  $row20[0];
    }
    $rs20->free();
    
    
    
    if($DetailId=="-1"){
        $sql30 = "INSERT INTO custdetails (person,profession,address,`area`,city,afm,doy,deliveryremarks,floor,ringname,fk_customers) VALUES
                                    ('$contact','$profession','$address','$area','$city','$afm','$doy','$deliverynotes','$floor','$ringname','$id')";
        $conn->query($sql30);
        $newDetailId = $conn->insert_id;
        
        $sql40 = "DELETE FROM custdetails WHERE fk_customers='$id' AND id!='$newDetailId'";
        $conn->query($sql40);
        
    }else{   
        $sql20 = "UPDATE custdetails SET person='$contact',profession='$profession',address='$address',`area`='$area',city='$city',afm='$afm',doy='$doy',
            deliveryremarks='$deliverynotes',floor='$floor',ringname='$ringname'  WHERE fk_customers='$id'";   
        $conn->query($sql20);
        $sql40 = "DELETE FROM custdetails WHERE fk_customers='$id' AND id!='$DetailId'";
        $conn->query($sql40);
        
    }

  
    
    //$phonesArr
    $newPhoneIds = array();
    $PhonesArrSize = sizeof($phonesArr);
    for ($t=0; $t< $PhonesArrSize; $t++){
        $currPhoneId = $conn->real_escape_string($phonesArr[$t][0]);
        $currPhoneNum =  $conn->real_escape_string($phonesArr[$t][1]);
        if($currPhoneId=="-1"){
            $sql50 = "INSERT INTO phones (phone,fk_customers) VALUES ('$currPhoneNum','$id')";
            $conn->query($sql50);
            $newPhonerecId = $conn->insert_id;
            array_push($newPhoneIds, $newPhonerecId);
        }else{
            $sql50 = "UPDATE phones SET phone='$currPhoneNum' WHERE id='$currPhoneId'";
            $conn->query($sql50);
            array_push($newPhoneIds, $currPhoneId);
        }
    }//end for t
    
    //$newPhoneIdsSTR = json_encode($newPhoneIds);
    $newPhoneIdsSTR = implode (", ", $newPhoneIds);
    $sql60 = "DELETE FROM phones WHERE fk_customers='$id' AND id NOT IN ($newPhoneIdsSTR)";
    $conn->query($sql60);
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $sql20;
    $resultArr[4] = $sql30;
    $resultArr[5] = $sql40;
    $resultArr[6] = $sql50;
    $resultArr[7] = $sql60;
    echo json_encode($resultArr);
}












if ($ok == 1 && $param == "300_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $id=  $conn->real_escape_string($inParamsArr[0]);
  
    
    $sql10 = "UPDATE `customers` SET isactive='0' WHERE id='$id'";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}













if ($ok == 1 && $param == "400_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
   
    
    $USERID= $inParamsArr[0];
    $inPrintArr= $inParamsArr[1];
    
    
    
    //LOGO ------------------------------------------------------------------------------
    $outText  = "\n";
    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= '------------------------------------------'."\n";
    
    $outText  .= chr(27).chr(33).chr(16);
    
    $sql10 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'LOGO_LINE_%' order BY `param`";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currLogoLine = $row10[1];
        if((strlen($currLogoLine))>2){
            //array_push($LogoArr, $row10);
            $outText  .= CenterStringToWidth($currLogoLine,40)."\n";
        }
    }
    $rs10->free();
    
    $outText  .= chr(27).chr(33).chr(0);
    $outText  .= '------------------------------------------'."\n";
    
    
    $inPrintArrSize = sizeof($inPrintArr);
    for ($n=0; $n< $inPrintArrSize; $n++){
        $currBlockTitle  =  $inPrintArr[$n][0][0];
        $currBlockTitlePrType = $inPrintArr[$n][0][1];
        $currBlockCOLUMNSPrType = $inPrintArr[$n][0][2];
        $currBlockTotalsPrType = $inPrintArr[$n][0][3];
        
        $outText  .= CenterStringToWidth($currBlockTitle,40)."\n";
        $outText  .= '------------------------------------------'."\n";
        
        //COLUMN TITLES
        $CurrBlockNumOfColumns = sizeof($inPrintArr[$n][1]);
        if($currBlockCOLUMNSPrType!="0"){
            if($CurrBlockNumOfColumns==2){
                $outText  .= CenterStringToWidth($inPrintArr[$n][1][0],25);
                $outText  .= CenterStringToWidth($inPrintArr[$n][1][1],15)."\n";
            }
            if($CurrBlockNumOfColumns==3){
                $outText  .= CenterStringToWidth($inPrintArr[$n][1][0],18);
                $outText  .= CenterStringToWidth($inPrintArr[$n][1][1],11);
                $outText  .= CenterStringToWidth($inPrintArr[$n][1][2],11)."\n";
            }
            $outText  .= '------------------------------------------'."\n";
            //            0123456789012345678901234567890123456789
        }//end if  to type
        
        
        
        //DATA LINES
        $CurrNumOfDataLines = sizeof($inPrintArr[$n][2]);
        for ($d=0; $d< $CurrNumOfDataLines; $d++){
            if($CurrBlockNumOfColumns==2){
                $outText  .= LeftStringToWidth($inPrintArr[$n][2][$d][0],25);
                $outText  .= RightStringToWidth($inPrintArr[$n][2][$d][1],15). "\n";
               // $outText  .= sprintf("%-25s", $inPrintArr[$n][2][$d][0]);
                //$outText  .= sprintf("%15s", $inPrintArr[$n][2][$d][1]) . "\n";
            }
            if($CurrBlockNumOfColumns==3){
                $outText  .= LeftStringToWidth($inPrintArr[$n][2][$d][0],18);
                $outText  .= RightStringToWidth($inPrintArr[$n][2][$d][1],11);
                $outText  .= RightStringToWidth($inPrintArr[$n][2][$d][2],11)."\n";
                
                //$outText  .= sprintf("%-18s", $inPrintArr[$n][2][$d][0]);
                //$outText  .= sprintf("%11s", $inPrintArr[$n][2][$d][1]);
                //$outText  .= sprintf("%11s", $inPrintArr[$n][2][$d][2])."\n";
            }
        }//end for d
        
        
        
        
        //TOTALS
        if($currBlockTotalsPrType!="0"){
            if($CurrBlockNumOfColumns==2){
                $outText  .= CenterStringToWidth($inPrintArr[$n][3][0],25);
                $outText  .= RightStringToWidth($inPrintArr[$n][3][1],15)."\n";
            }
            if($CurrBlockNumOfColumns==3){
                $outText  .= CenterStringToWidth($inPrintArr[$n][3][0],18);
                $outText  .= RightStringToWidth($inPrintArr[$n][3][1],11);
                $outText  .= RightStringToWidth($inPrintArr[$n][3][2],11)."\n";
            }
            //$outText  .= '------------------------------------------'."\n";
            
        }
        $outText  .= '------------------------------------------'."\n";
    }//end for n
    
    
    $LINES_AFTERPARAST = "0";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'LINES_AFTERPARAST'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $LINES_AFTERPARAST = $row100[1];     }
    $rs100->free();
    
    $LinesAfterParastInt = intval($LINES_AFTERPARAST);
    for ($ln=0; $ln<= $LinesAfterParastInt; $ln++){
        $outText  .= "\n";
    }
    
    $outText  .= chr(27).chr(33).chr(0);
    
    $newStr3 = fixUTF8StringFor437Printer($outText);
    $newStr3.= "\n"."\n";
    $newStr4 = $newStr3.chr(10).chr(10).chr(27).'i';
    
    $address = "0.0.0.0";
    $port = "9100";
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'PROXEIRO_PRINTER_IP'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $address = $row100[1];     }
    $rs100->free();
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` LIKE 'PROXEIRO_PRINTER_ADDRESS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $port = $row100[1];     }
    $rs100->free();
    
    
    $conn->close();
    
    
    sleep(1);
    if($address!="" && $address!="0.0.0.0"){
        try {
            $sock = socket_create(AF_INET, SOCK_STREAM, 0);
            socket_connect($sock , $address , $port);
            $message = $newStr4;
            socket_send ( $sock , $message , strlen($message) , 0);
            socket_close($sock);
        } catch (Exception $e) {
            $debugTxt = "SOCKET PROBLEM_>   ".$e->getMessage() . "\n";
        }
    }
    
    
    
    
    
    
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $port;
    $resultArr[2] = $debugTxt;
    $resultArr[3] = $debugTxt;
    $resultArr[4] = $outText;
    echo json_encode($resultArr);
}

















if ($ok == 1 && $param == "900_10"){
    //echo "</br>  gauge  go!!!  </br>";
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    //$currentusrid = $conn->real_escape_string($currentusrid);
    // if($currentusrid==""){$currentusrid="1";}
    
     // $currDttm = getCurrentMysqlDateTime();
    
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currId = $inParamsArr[$i][0];
        $currParam = $inParamsArr[$i][1];
        $currVal = $inParamsArr[$i][2];
        $currId = $conn->real_escape_string($currId);
        $currVal = $conn->real_escape_string($currVal);
     
        $sql10 = "UPDATE generalparams SET value='$currVal' WHERE id='$currId' AND editable='1'";
        $conn->query($sql10);
    }
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}











/*
 * myPostArr[1] = validatefix( $('#CNFUSERS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFUSERS_PUP_uname').val() );	
	myPostArr[3] = validatefix( $('#CNFUSERS_PUP_pswd').val() );
	myPostArr[4] = validatefixNum( $('#CNFUSERS_PUP_level').val() );
	myPostArr[5] = validatefixNum( $('#CNFUSERS_PUP_waiter').val() );	
	myPostArr[6] = validatefixNum( $('#CNFUSERS_PUP_pargroup').val() );	
 */




if ($ok == 1 && $param == "902_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);

    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $uname = $inParamsArr[2];
    $pswd = $inParamsArr[3];
    $ulevel = $inParamsArr[4];
    $waiterid = $inParamsArr[5];
    $pargroupid = $inParamsArr[6];
 
    $sql10 = "INSERT INTO users (`name`,uname,pswd,ulevel,fk_waiters,fk_pargroups)
			  VALUES ('$sname','$uname','$pswd','$ulevel','$waiterid','$pargroupid')";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "902_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $uname = $inParamsArr[2];
    $pswd = $inParamsArr[3];
    $ulevel = $inParamsArr[4];
    $waiterid = $inParamsArr[5];
    $pargroupid = $inParamsArr[6];
    $sql10 = "UPDATE `users` SET `name`='$sname',uname='$uname',pswd='$pswd',ulevel='$ulevel',fk_waiters='$waiterid',fk_pargroups='$pargroupid', isactive='1' WHERE id='$id' AND id>1";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "902_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $uname = $inParamsArr[2];
    $pswd = $inParamsArr[3];
    $ulevel = $inParamsArr[4];
    $waiterid = $inParamsArr[5];
    $pargroupid = $inParamsArr[6];
    $sql10 = "UPDATE `users` SET  isactive='0' WHERE id='$id' AND id>1";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}











if ($ok == 1 && $param == "910_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $ip = $inParamsArr[2];
    $port = $inParamsArr[3];
       
    $sql10 = "INSERT INTO printers (`name`,ip,`port`) VALUES ('$sname','$ip','$port')";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "910_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $ip = $inParamsArr[2];
    $port = $inParamsArr[3];
    $sql10 = "UPDATE printers SET `name`='$sname', ip='$ip', `port`='$port', isactive='1' WHERE id='$id' AND id >1";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "910_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $ip = $inParamsArr[2];
    $port = $inParamsArr[3];
    $sql10 = "UPDATE printers SET  isactive='0' WHERE id='$id' AND id >1";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}










if ($ok == 1 && $param == "912_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $itemgroupFLT= $inParamsArr[1];
    $itemcatFLT= $inParamsArr[2];
    $itemFLT= $inParamsArr[3];
    $postFLT = $inParamsArr[4];
    $printerFLT= $inParamsArr[5];
    
    if($itemgroupFLT==""){$itemgroupFLT="%";}
    if($itemcatFLT==""){$itemcatFLT="%";}
    if($itemFLT==""){$itemFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    $itemsArr =  array();
    $sql10 = "SELECT id,`name` FROM view_items where isactive=1 AND catActive=1 AND gActive=1 AND id LIKE '$itemFLT' AND catId LIKE '$itemcatFLT' AND gId LIKE '$itemgroupFLT' ";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($itemsArr, $row10);
    }
    $rs10->free();
    
    
    $postsArr =  array();
    $sql12 = "SELECT id,`name` FROM posts where isactive=1 AND id LIKE '$postFLT' ";
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($postsArr, $row12);
    }
    $rs12->free();
    
    $printersArr =  array();
    $sql14 = "SELECT id,`name` FROM printers where isactive=1 AND id LIKE '$printerFLT'";
    $rs14 = $conn->query($sql14);
    while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
        array_push($printersArr, $row14);
    }
    $rs14->free();
    
    
    
    $parItemsArrSize = sizeof($itemsArr);
    $postsArrSize = sizeof($postsArr);
    $printersArrArrSize = sizeof($printersArr);
    
    
    for ($s=0; $s< $parItemsArrSize; $s++){
        $currItemId = $itemsArr[$s][0];
        for ($p=0; $p< $postsArrSize; $p++){
            $currPostId = $postsArr[$p][0];
            for ($pr=0; $pr< $printersArrArrSize; $pr++){
                $currPrinterId = $printersArr[$pr][0];
                $sql100 = "INSERT INTO con_kitchenprinters (fk_items,fk_posts,fk_printers) VALUES ('$currItemId','$currPostId','$currPrinterId')";
                $conn->query($sql100);
            }//end for $pr
        }//end for p
    }//end for s
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $sql100;
    $resultArr[4] = $sql14;
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "912_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $itemgroupFLT= $inParamsArr[1];
    $itemcatFLT= $inParamsArr[1];
    $itemFLT= $inParamsArr[1];
    $postFLT = $inParamsArr[2];
    $printerFLT= $inParamsArr[3];
    if($itemgroupFLT==""){$itemgroupFLT="%";}
    if($itemcatFLT==""){$itemcatFLT="%";}
    if($itemFLT==""){$itemFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    $itemsArr =  array();
    $sql10 = "SELECT id,`name` FROM view_items where isactive=1 AND catActive=1 AND gActive=1 AND id LIKE '$itemFLT' AND catId LIKE '$itemcatFLT' AND gId LIKE '$itemgroupFLT' ";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($itemsArr, $row10);
    }
    $rs10->free();
    
    
    $postsArr =  array();
    $sql12 = "SELECT id,`name` FROM posts where isactive=1 AND id LIKE '$postFLT' ";
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($postsArr, $row12);
    }
    $rs12->free();
    
    $printersArr =  array();
    $sql14 = "SELECT id,`name` FROM printers where isactive=1 AND id LIKE '$printerFLT'";
    $rs14 = $conn->query($sql14);
    while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
        array_push($printersArr, $row14);
    }
    $rs14->free();
    
    
    
    $parItemsArrSize = sizeof($itemsArr);
    $postsArrSize = sizeof($postsArr);
    $printersArrArrSize = sizeof($printersArr);
    
    
    for ($s=0; $s< $parItemsArrSize; $s++){
        $currItemId = $itemsArr[$s][0];
        for ($p=0; $p< $postsArrSize; $p++){
            $currPostId = $postsArr[$p][0];
            for ($pr=0; $pr< $printersArrArrSize; $pr++){
                $currPrinterId = $printersArr[$pr][0];
                $sql100 = "DELETE FROM con_kitchenprinters WHERE fk_items='$currItemId' AND fk_posts='$currPostId' AND fk_printers='$currPrinterId' ";                
                $conn->query($sql100);
            }//end for $pr
        }//end for p
    }//end for s
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $sql100;
    $resultArr[4] = $sql14;
    echo json_encode($resultArr);
}




















if ($ok == 1 && $param == "914_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $parreiraFLT= $inParamsArr[1];
    $postFLT = $inParamsArr[2];
    $printerFLT= $inParamsArr[3];
    if($parreiraFLT==""){$parreiraFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    $parSeiresArr =  array();
    $sql10 = "SELECT id,`name` FROM parseires where isactive=1 AND id LIKE '$parreiraFLT'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($parSeiresArr, $row10);
    }
    $rs10->free();
    
    
    $postsArr =  array();
    $sql12 = "SELECT id,`name` FROM posts where isactive=1 AND id LIKE '$postFLT' ";
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($postsArr, $row12);
    }
    $rs12->free();
    
    $printersArr =  array();
    $sql14 = "SELECT id,`name` FROM printers where isactive=1 AND id LIKE '$printerFLT'";
    $rs14 = $conn->query($sql14);
    while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
        array_push($printersArr, $row14);
    }
    $rs14->free();
    
    
    
    $parSeiresArrSize = sizeof($parSeiresArr);
    $postsArrSize = sizeof($postsArr);
    $printersArrArrSize = sizeof($printersArr);
    
    
    for ($s=0; $s< $parSeiresArrSize; $s++){
        $currSeiraId = $parSeiresArr[$s][0];
        for ($p=0; $p< $postsArrSize; $p++){
            $currPostId = $postsArr[$p][0];
            for ($pr=0; $pr< $printersArrArrSize; $pr++){
                $currPrinterId = $printersArr[$pr][0];
                $sql100 = "INSERT INTO con_parastprinters (fk_parseires,fk_posts,fk_printers) VALUES ('$currSeiraId','$currPostId','$currPrinterId')";
                $conn->query($sql100);
            }//end for $pr 
        }//end for p
    }//end for s
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $sql100;
    $resultArr[4] = $sql14;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "914_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $parreiraFLT= $inParamsArr[1];
    $postFLT = $inParamsArr[2];
    $printerFLT= $inParamsArr[3];
    if($parreiraFLT==""){$parreiraFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    
    
    $parSeiresArr =  array();
    $sql10 = "SELECT id,`name` FROM parseires where isactive=1 AND id LIKE '$parreiraFLT'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($parSeiresArr, $row10);
    }
    $rs10->free();
    
    
    $postsArr =  array();
    $sql12 = "SELECT id,`name` FROM posts where isactive=1 AND id LIKE '$postFLT' ";
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($postsArr, $row12);
    }
    $rs12->free();
    
    $printersArr =  array();
    $sql14 = "SELECT id,`name` FROM posts where isactive=1 AND id LIKE '$printerFLT'";
    $rs14 = $conn->query($sql14);
    while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
        array_push($printersArr, $row14);
    }
    $rs14->free();
    
    
    
    $parSeiresArrSize = sizeof($parSeiresArr);
    $postsArrSize = sizeof($postsArr);
    $printersArrArrSize = sizeof($printersArr);
    
    
    for ($s=0; $s< $parSeiresArrSize; $s++){
        $currSeiraId = $parSeiresArr[$s][0];
        for ($p=0; $p< $postsArrSize; $p++){
            $currPostId = $postsArr[$p][0];
            for ($pr=0; $pr< $printersArrArrSize; $pr++){
                $currPrinterId = $printersArr[$pr][0];
                $sql100 = "DELETE FROM con_parastprinters WHERE fk_parseires='$currSeiraId' AND fk_posts='$currPostId' AND fk_printers='$currPrinterId'";
                $conn->query($sql100);
            }//end for $pr
        }//end for p
    }//end for s
    
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    $resultArr[3] = $sql100;
    echo json_encode($resultArr);
}






























if ($ok == 1 && $param == "920_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $delivery = $inParamsArr[2];
    $takeaway = $inParamsArr[3];
    $reppr = $inParamsArr[4];
    $pargroupid = $inParamsArr[5];
    
    $sql10 = "INSERT INTO `posts` (`name`,isdelivery,istakeaway,reppr,fk_pargroups)
			  VALUES ('$sname','$delivery','$takeaway','$reppr','$pargroupid')";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "920_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $delivery = $inParamsArr[2];
    $takeaway = $inParamsArr[3];
    $reppr = $inParamsArr[4];
    $pargroupid = $inParamsArr[5];
    $sql10 = "UPDATE `posts` SET `name`='$sname',isdelivery='$delivery',istakeaway='$takeaway',reppr='$reppr',fk_pargroups='$pargroupid',isactive='1' WHERE id='$id' AND id>3";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "920_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $delivery = $inParamsArr[2];
    $takeaway = $inParamsArr[3];
    $reppr = $inParamsArr[4];
    $pargroupid = $inParamsArr[5];
    $sql10 = "UPDATE `posts` SET isactive='0' WHERE id='$id' AND id>3";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}









if ($ok == 1 && $param == "922_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $uptoTblNum= $inParamsArr[2];
    $postid = $inParamsArr[3];
    
    $isonetable=1;
    if($uptoTblNum>0 && $uptoTblNum>$sname){$isonetable=0;}
    
    if($isonetable==1){
    $sql10 = "INSERT INTO `tables` (`name`,fk_posts) VALUES ('$sname','$postid')";
    $conn->query($sql10);
    }
    
    if($isonetable==0){
        for ($i=$sname; $i<= $uptoTblNum; $i++){
            $sql10 = "INSERT INTO `tables` (`name`,fk_posts) VALUES ('$i','$postid')";
            $conn->query($sql10);
        }
    }
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "922_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $uptoTblNum= $inParamsArr[2];
    $postid = $inParamsArr[3];
    
    $sql10 = "UPDATE `tables` SET `name`='$sname',fk_posts='$postid', isactive='1' WHERE id='$id' AND id>3";
    
    $conn->query($sql10);
  
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "922_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $uptoTblNum= $inParamsArr[2];
    $postid = $inParamsArr[3];
    
    $sql10 = "UPDATE `tables` SET isactive='0' WHERE id='$id' AND id>3";
    $conn->query($sql10);
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "922_40"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id=  $inParamsArr[0];
    $xpos = $inParamsArr[1];
    $ypos= $inParamsArr[2];
    
    $sql10 = "UPDATE `accounts` SET `xpos`='$xpos',ypos='$ypos' WHERE id='$id' AND id>1";
    
    $conn->query($sql10);
    
    $conn->close();
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "924_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    $ArrSize1 = sizeof($inParamsArr[0]);
    for ($i=0; $i< $ArrSize; $i++){
        for ($r=0; $r< $ArrSize1; $r++){
            $inParamsArr[$i][$r]= $conn->real_escape_string($inParamsArr[$i][$r]);
        }
    }
    
    
    
    for ($i=0; $i< $ArrSize; $i++){
        $currTblId = $inParamsArr[$i][0];
        $currTblX = $inParamsArr[$i][1];
        $currTblY = $inParamsArr[$i][2];
        $currTblImg = $inParamsArr[$i][3];      
        $sql10 = "UPDATE `tables` SET xpos='$currTblX',ypos='$currTblY',`icon`='$currTblImg' WHERE id='$currTblId'";
        if($currTblId=="2" || $currTblId=="3"){ 
            $sql10 = "UPDATE `tables` SET xpos='$currTblX',ypos='$currTblY' WHERE id='$currTblId'"; 
             }
        $conn->query($sql10);
    }

   
   
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}











if ($ok == 1 && $param == "930_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $sname = $inParamsArr[1];
    $uname = $inParamsArr[2];
    $pswd = $inParamsArr[3];
    $erpcode = $inParamsArr[4];
    $postid = $inParamsArr[5];
    $tomobiles = $inParamsArr[6];
    
    $sql10 = "INSERT INTO `waiters` (`name`,uname,pswd,erpcode,fk_posts,tomobiles)
			  VALUES ('$sname','$uname','$pswd','$erpcode','$postid','$tomobiles')";
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "930_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $name = $inParamsArr[1];
    $uname = $inParamsArr[2];
    $pswd = $inParamsArr[3];
    $erpcode = $inParamsArr[4];
    $postid = $inParamsArr[5];
    $tomobiles = $inParamsArr[6];
    $sql10="UPDATE waiters SET `name`='$name',uname='$uname',pswd='$pswd',erpcode='$erpcode',fk_posts='$postid' , isactive='1', tomobiles='$tomobiles' WHERE id='$id' AND id>1";
  
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}



if ($ok == 1 && $param == "930_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $id= $inParamsArr[0];
    $name = $inParamsArr[1];
    $uname = $inParamsArr[2];
    $pswd = $inParamsArr[3];
    $erpcode = $inParamsArr[4];
    $postid = $inParamsArr[5];
    $tomobiles = $inParamsArr[6];
    $sql10="UPDATE waiters SET  isactive='0' WHERE id='$id' AND id>1";
    
    $conn->query($sql10);
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    $resultArr[1] = $param;
    $resultArr[2] = $sql10;
    echo json_encode($resultArr);
}
















if ($ok == 1 && $param == "990_10"){
    //PART ONE GET DATA FROM old Db===========================================================================================
    $resultArr =  array();
    $resultArr[0] =  array();
    
    $ItemGroupsARR = array();
    $ItemCatsARR = array();
    $ItemsArr = array();
    $remarkcatsArr = array();
    $remarksArr = array();
    $conItemsRemarksArr = array();   
    $prlistsArr = array();
    $itemPricesArr = array();
    $remarkpricesArr  = array();
    
    $tblPostsArr  = array();
    $tblArr = array();
    $custsArr = array();
    
    
    
    $OLD_Database= $inParamsArr[1];
    if($OLD_Database==""){$OLD_Database="NO_DATABASE";}
    $resultArr[0][0] = $OLD_Database;
    
    
    
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$OLD_Database;
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $sql10 = "SELECT id,`name`,isactive,reppr,'-1' AS newId FROM itemgroups WHERE id>0 ORDER BY id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($ItemGroupsARR, $row10);
    }
    $rs10->free();
   
    
    $sql12 = "SELECT id,`name`,isactive,reppr,btncolor,fk_itemgroups,'-1' AS newId FROM itemcats WHERE id>0 ORDER BY id";
    $rs12 = $conn->query($sql12);
    while ($row12 = $rs12->fetch_array(MYSQLI_NUM)) {
        array_push($ItemCatsARR, $row12);
    }
    $rs12->free();
   
    
    $sql14 = "SELECT id,`name`,isactive,reppr,IFNULL(btncolor,'#eeeeec'),IFNULL(erpcode,id),fk_itemcats,fk_serveorder,name2,'-1' AS newId FROM items WHERE id>0 ORDER BY id";
    $rs14 = $conn->query($sql14);
    while ($row14 = $rs14->fetch_array(MYSQLI_NUM)) {
        array_push($ItemsArr, $row14);
    }
    $rs14->free();
    
    $sql16 = "SELECT id,`name`,isactive,reppr,'-1' AS newId FROM remarkcats WHERE id>2 ORDER BY id";
    $rs16 = $conn->query($sql16);
    while ($row16 = $rs16->fetch_array(MYSQLI_NUM)) {
        array_push($remarkcatsArr, $row16);
    }
    $rs16->free();
    
    
    $sql18 = "SELECT id,`name`,isactive,reppr,erpcode,name2,fk_remarkcats,'-1' AS newId FROM remarks WHERE id>1 ORDER BY id";
    $rs18 = $conn->query($sql18);
    while ($row18 = $rs18->fetch_array(MYSQLI_NUM)) {
        array_push($remarksArr, $row18);
    }
    $rs18->free();
    
    
    $sql20 = "SELECT id,fk_items,fk_remarks,'-1' AS newId FROM con_items_remarks WHERE fk_items>1 AND fk_remarks>1 ORDER BY id";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($conItemsRemarksArr, $row20);
    }
    $rs20->free();
    
    $sql22 = "SELECT id,`name`,isactive,isfirst,isdelivery,istakeaway,'-1' AS newId FROM pricelists WHERE id>0 ORDER BY id";
    $rs22 = $conn->query($sql22);
    while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
        array_push($prlistsArr, $row22);
    }
    $rs22->free();
    
    
    $sql24 = "SELECT id,price,fk_pricelists,fk_items,'-1' AS newId FROM itemprices ORDER BY id";
    $rs24 = $conn->query($sql24);
    while ($row24 = $rs24->fetch_array(MYSQLI_NUM)) {
        array_push($itemPricesArr, $row24);
    }
    $rs24->free();
    
    
    
    $sql26 = "SELECT id,price,fk_pricelists,fk_remarks FROM remarkprices ORDER BY id";
    $rs26 = $conn->query($sql26);
    while ($row26 = $rs26->fetch_array(MYSQLI_NUM)) {
        array_push($remarkpricesArr, $row26);
    }
    $rs26->free();
    
    
    
       
    $sql28 = "SELECT id,`name`,isdelivery,istakeaway  FROM posts WHERE isactive=1 AND id>0 AND isdelivery=0 AND istakeaway=0 ORDER BY id";
    $rs28 = $conn->query($sql28);
    while ($row28 = $rs28->fetch_array(MYSQLI_NUM)) {
        array_push($tblPostsArr, $row28);
    }
    $rs28->free();
    
    
   // $sql30 = "SELECT id,`name`,xpos,ypos, fk_posts, icon  FROM `tables`  WHERE isactive=1 AND xpos>0 AND ypo >0 AND id>0 ORDER BY id";
    $sql30 = "SELECT t1.id,t1.`name`,t1.xpos,t1.ypos, t1.fk_posts, t1.icon  FROM `tables` t1 LEFT JOIN posts t2 ON t1.fk_posts=t2.id 
            WHERE t1.isactive=1 AND t1.xpos>0 AND t1.ypos >0 AND t1.id>0  AND t2.isdelivery=0  AND t2.istakeaway=0  ORDER BY t1.id";
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($tblArr, $row30);
    }
    $rs30->free();
    
    $sql32 = "SELECT id,`name`,person,profession,address,city,fk_customertypes,afm,doy,isfundamental,islianiki,deliveryremarks,area,floor,ringname,mobphone,phone  
            FROM `customers`  WHERE isactive=1 AND id>1 ORDER BY  isfundamental DESC, id";
    $rs32 = $conn->query($sql32);
    while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
        array_push($custsArr, $row32);
    }
    $rs30->free();
    
    
    
    $conn->close();
    
    
    
    $resultArr[1] = array();
    $resultArr[1][1] = "OLD itemgroups Size is : ".sizeof($ItemGroupsARR);   
    $resultArr[1][2] = "OLD itemcats Size is : ".sizeof($ItemCatsARR);   
    $resultArr[1][3] = "OLD items Size is : ".sizeof($ItemsArr);   
    $resultArr[1][4] = "OLD Remarks Size is : ".sizeof($remarksArr);   
    $resultArr[1][5] = "OLD ConItemsRemarks Size is : ".sizeof($conItemsRemarksArr);   
    $resultArr[1][6] = "OLD PriceLists Size is : ".sizeof($prlistsArr);   
    $resultArr[1][7] = "OLD itemPrices Size is : ".sizeof($itemPricesArr);   
    $resultArr[1][8] = "OLD RemarkPrices Size is : ".sizeof($remarkpricesArr); 
    $resultArr[1][9] = "OLD tblPostsArr Size is : ".sizeof($tblPostsArr);  
    $resultArr[1][10] = "OLD tblArr Size is : ".sizeof($tblArr);  
    $resultArr[1][11] = "OLD custsArr Size is : ".sizeof($custsArr);  

    
    
    //PART 2 put data IN NEW Db===========================================================================================
    $resultArr[2] = array();
    
    
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $sql10 = "DELETE FROM itemgroups WHERE id>1";
    $conn->query($sql10);
    $sql10 = "DELETE FROM itemcats WHERE id>1";
    $conn->query($sql10);
    $sql10 = "DELETE FROM items WHERE id>1";
    $conn->query($sql10);
    $sql10 = "DELETE FROM remarks WHERE id>2";
    $conn->query($sql10);
    $sql10 = "DELETE FROM con_items_remarks WHERE id>0";
    $conn->query($sql10);
    $sql10 = "DELETE FROM pricelists WHERE id>3";
    $conn->query($sql10);
    $sql10 = "DELETE FROM itemprices WHERE id>1";
    $conn->query($sql10);
    $sql10 = "DELETE FROM remarkprices WHERE id>1";
    $conn->query($sql10);
    $sql10 = "DELETE FROM `posts` WHERE id>3";
    $conn->query($sql10);
    $sql10 = "DELETE FROM `tables` WHERE id>3";
    $conn->query($sql10);
    $sql10 = "DELETE FROM customers WHERE id>1";
    $conn->query($sql10);
    
    
    
    $newId ="-1";
    $ArrSize = sizeof($ItemGroupsARR);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $ItemGroupsARR[$i];
        $sql20 = "INSERT INTO itemgroups (extid, `name`,isactive,reppr) VALUES ('$currRcd[0]','$currRcd[1]','$currRcd[2]','$currRcd[3]')";
        $conn->query($sql20); 
        $newId = $conn->insert_id;
        $ItemGroupsARR[$i][4] = $newId;
        $newId ="-1";
    }
    
    $resultArr[2][1] = "Last itemgroups SQL was : ".$sql20;  
    
    $ArrSize = sizeof($ItemCatsARR);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $ItemCatsARR[$i];
        $oldFKId = $currRcd[5];
        $newFKId = getNewFKId($oldFKId,4,$ItemGroupsARR);
        $sql20 = "INSERT INTO itemcats (extid, `name`,isactive,reppr,btncolor,fk_itemgroups) VALUES ('$currRcd[0]','$currRcd[1]','$currRcd[2]','$currRcd[3]','$currRcd[3]','$newFKId')";
        $conn->query($sql20);
        $newId = $conn->insert_id;
        $ItemCatsARR[$i][6] = $newId;
        $newId ="-1";
    }
    $resultArr[2][2] = "Last itemcats SQL was : ".$sql20;  
    
    
    $ArrSize = sizeof($ItemsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $ItemsArr[$i];
        $oldFKId = $currRcd[6];
        $newFKId = getNewFKId($oldFKId,6,$ItemCatsARR);
        $sql20 = "INSERT INTO items (extid, `name`,isactive,reppr,btncolor,erpcode,fk_itemcats,fk_serveorder,name2) 
                    VALUES ('$currRcd[0]','$currRcd[1]','$currRcd[2]','$currRcd[3]','$currRcd[4]','$currRcd[5]','$newFKId','$currRcd[7]','$currRcd[8]')";
        $conn->query($sql20);
        $newId = $conn->insert_id;
        $ItemsArr[$i][9] = $newId;
        
        $sql20a ="INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$newId','2')";
        $conn->query($sql20a);
        
        
        $newId ="-1";
    }
    $resultArr[2][3] = "Last items SQL was : ".$sql20;
    
    
    
    
    $ArrSize = sizeof($remarkcatsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $remarkcatsArr[$i];
        $sql20 = "INSERT INTO remarkcats (extid, `name`,isactive,reppr) VALUES ('$currRcd[0]','$currRcd[1]','$currRcd[2]','$currRcd[3]')";
        $conn->query($sql20);
        $newId = $conn->insert_id;
        $remarkcatsArr[$i][4] = $newId;
        $newId ="-1";
    }
    $resultArr[2][4] = "Last remarkcats SQL was : ".$sql20;
    
    
    
    
    
    $ArrSize = sizeof($remarksArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $remarksArr[$i];
        $oldFKId = $currRcd[6];
        $newFKId = getNewFKId($oldFKId,4,$remarkcatsArr);
        if($newFKId=="-1"){$newFKId="1";}
        $sql20 = "INSERT INTO remarks (extid, `name`,isactive,reppr,name2,fk_remarkcats) VALUES ('$currRcd[0]','$currRcd[1]','$currRcd[2]','$currRcd[3]','$currRcd[5]','$newFKId')";
        $conn->query($sql20);
        $newId = $conn->insert_id;
        $remarksArr[$i][7] = $newId;
        $newId ="-1";
    }
    $resultArr[2][5] = "Last remarks SQL was : ".$sql20;
    
    
    
    //       0    1        2         3
    //SELECT id,fk_items,fk_remarks,'-1' AS newId FROM con_items_remarks WHERE fk_items>1 AND fk_remarks>1 ORDER BY id";
    $ArrSize = sizeof($conItemsRemarksArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $conItemsRemarksArr[$i];
        $olditemsFKId = $currRcd[1];
        $NEWitemsFKId = getNewFKId($olditemsFKId,9,$ItemsArr);
        $oldremarksFKId = $currRcd[2];
        $NEWremarksFKId = getNewFKId($oldremarksFKId,7,$remarksArr);
        if($NEWitemsFKId!="-1" && $NEWremarksFKId!="-1"){
            $sql20 = "INSERT INTO con_items_remarks (fk_items,fk_remarks) VALUES ('$NEWitemsFKId','$NEWremarksFKId')";
            $conn->query($sql20);
            $newId = $conn->insert_id;
            $remarksArr[$i][6] = $newId;
        }
        $newId ="-1";
    }
    $resultArr[2][6] = "Last con_items_remarks SQL was : ".$sql20;
    
    
    //                      0   1      2       3       4           5         6
    //    $sql22 = "SELECT id,`name`,isactive,isfirst,isdelivery,istakeaway,'-1' AS newId FROM pricelists WHEREE id>0 ORDER BY id";
    
    $newId ="-1";
    $ArrSize = sizeof($prlistsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $prlistsArr[$i];
        if($currRcd[5]=="1"){ $prlistsArr[$i][6] ="3";}
        if($currRcd[4]=="1"){ $prlistsArr[$i][6] ="2";}
        if($currRcd[3]=="1"){ $prlistsArr[$i][6] ="1";}
        if($prlistsArr[$i][6]=="-1"){
            $sql20 = "INSERT INTO pricelists (extid, `name`,isactive) VALUES ('$currRcd[0]','$currRcd[1]','$currRcd[2]')";
            $conn->query($sql20);
            $newId = $conn->insert_id;
            $prlistsArr[$i][6] = $newId;
        }
        $newId ="-1";
    }
    $resultArr[2][7] = "Last pricelist SQL was : ".$sql20;
    
    
    
    
    
    $ArrSize = sizeof($itemPricesArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $itemPricesArr[$i];
        $olditemsFKId = $currRcd[3];
        $NEWitemsFKId = getNewFKId($olditemsFKId,9,$ItemsArr);
        $oldprlistFKId = $currRcd[2];
        $NEWprlistFKId = getNewFKId($oldprlistFKId,6,$prlistsArr);
        if($NEWitemsFKId!="-1" && $NEWprlistFKId!="-1"){
            $sql20 = "INSERT INTO itemprices (price,fk_items,fk_pricelists,fk_vat) VALUES ('$currRcd[1]','$NEWitemsFKId','$NEWprlistFKId','4')";
            $conn->query($sql20);
            $newId = $conn->insert_id;
            $itemPricesArr[$i][4] = $newId;
        }
        $newId ="-1";
    }
    $resultArr[2][8] = "Last itemprices SQL was : ".$sql20;
    
        
    $ArrSize = sizeof($remarkpricesArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $remarkpricesArr[$i];
        $oldremarksFKId = $currRcd[3];
        $NEWremarksFKId = getNewFKId($oldremarksFKId,7,$remarksArr);
        $oldprlistFKId = $currRcd[2];
        $NEWprlistFKId = getNewFKId($oldprlistFKId,6,$prlistsArr);
        if($NEWremarksFKId!="-1" && $NEWprlistFKId!="-1"){
            $sql20 = "INSERT INTO remarkprices (price,fk_remarks,fk_pricelists) VALUES ('$currRcd[1]','$NEWremarksFKId','$NEWprlistFKId')";
            $conn->query($sql20);
            $newId = $conn->insert_id;
            $itemPricesArr[$i][4] = $newId;
        }
        $newId ="-1";
    }
    $resultArr[2][9] = "Last remarkprices SQL was : ".$sql20;
    
    
    
    $ArrSize = sizeof($tblPostsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $tblPostsArr[$i];
        $sql22 = "INSERT INTO posts (name,isactive,isdelivery,istakeaway,reppr,fk_pargroups,extid) VALUES ('$currRcd[1]','1','$currRcd[2]','$currRcd[3]','10','1','$currRcd[0]')";
        $conn->query($sql22);
        $newId = $conn->insert_id;
        $tblPostsArr[$i][4] = $newId;
        
    }
    $resultArr[2][10] = "Last tblposts SQL was : ".$sql22;
    
    
    $ArrSize = sizeof($tblArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRcd= array();
        $currRcd = $tblArr[$i];
        $oldtblPostsFKId = $currRcd[4];
        $NEWtblPostsFKId = getNewFKId($oldtblPostsFKId,4,$tblPostsArr);
        $sql24 = "INSERT INTO `tables`  (name,isactive,xpos,ypos,icon,fk_posts,extid) VALUES ('$currRcd[1]','1','$currRcd[2]','$currRcd[3]','$currRcd[5]','$NEWtblPostsFKId','$currRcd[0]')";
        $conn->query($sql24);
    }
    $resultArr[2][11] = "Last tblArr SQL was : ".$sql24;
    
    
    
    $conn->close();
    
    
    $ItemGroupsARR = array();
    $ItemCatsARR = array();
    $ItemsArr = array();
    $remarkcatsArr = array();
    $remarksArr = array();
    $conItemsRemarksArr = array();
    $prlistsArr = array();
    $itemPricesArr = array();
    $remarkpricesArr  = array();
    
    
    echo json_encode($resultArr);
}












/*

function is_ajax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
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