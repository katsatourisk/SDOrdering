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

require ("RFunctions.php");

$param = "NONE";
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










if($ok=='0'){
    //echo "ERROR!!!!";
    $resultArr =  array();
    $resultArr[0] = "NO DATA";
    $resultArr[1] = $param;
    echo json_encode($resultArr);
}


?>