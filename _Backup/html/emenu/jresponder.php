<?php
header('Content-Type: application/json');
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
$inRawData="";
$inParamsArr = array();
$resultArr =  array();



$mypost = file_get_contents('php://input');
//LogDebugData("POSTED DATA :  $mypost");
$MyJData = json_decode(stripslashes($mypost));
$inDataArrSize = sizeof($MyJData);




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
    
    
    $ok= checkIfDeviceIsAllowed( $DevSN, $DevMAC, $param , $DevPswd );
    LogDebugData("jresponder param:$param   PostData:  $MyDebugData        ok:$ok");
    
}





$debugParam="NONE";
$debugParam= $_GET['debugParam'];
if($debugParam=="TEST"){
    $ok=1;
    $param = "100_10";
    $inParamsArr[0]="-1";
    $inParamsArr[1]="227";
    $inParamsArr[2]="1";
}

































if ($ok == 1 && $param == "900_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    //$currentusrid = $conn->real_escape_string($currentusrid);
    //if($currentusrid==""){$currentusrid="1";}
    
    //$currDttm = getCurrentMysqlDateTime();
    
    $resultArr =  array();
    $sql10 ="SELECT id,`param`,IFNULL(`value`,'') FROM generalparams WHERE ispublic='1' ORDER BY reppr,`param`";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    $conn->close();
    //echo "</br>  gauges_jsondata  end!!!   $resultArr  </br>";
    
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