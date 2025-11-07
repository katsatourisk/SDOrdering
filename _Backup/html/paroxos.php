<?php
session_start();
header('Content-Type: application/json');


//Mediator For sales_mydata etc mass send invoices to paroxo




$ok=0;
$CrossDomainData=0;
$lifetime=18000;
$currentusrid = '1';
$currCustomerId = '1';


setcookie(session_name(),session_id(),time()+$lifetime);
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
    $currCustomerId = $_SESSION['cust_id'];
    $ok=1;
}


require ("RSfunctions.php");
require_once 'HTTP/Request2.php';



$debugONPar ="0";



$param = "NONE";
$inRawData="";
$inParamsArr = array();
$resultArr =  array();



$parId = "NONE";


$mypost = file_get_contents('php://input');
$MyJData = json_decode(stripslashes($mypost));
$inDataArrSize = sizeof($MyJData);

if( isset($_POST["param"]) ) {
    $param = $_POST['param'];
    $inParamsArr = $_POST['jDataArr'];
    if($param!='' && $param!="NONE" && sizeof($inParamsArr)>0){
        $ok=1;
    }
}else{
    //Direct php command
    $parId = "-1";
    try {
        $parId = $argv[1];
        $param = $argv[2];
        $ok = 1; 
    } catch (Exception $e) {
        //DO NOTHING
    }
    
    
    if($parId!='' && $parId!="NONE" && $parId>0){
        $inParId = $parId;
        $inPArastIdaArr = array("0",$inParId);
        //$inParamsArr = array("-1",$inPArastIdaArr,"1");
        $inParamsArr = array();
        $inParamsArr[0] = "0";
        $inParamsArr[1] = $inPArastIdaArr;
        $inParamsArr[2] = "1";
        //$param = "180_10";    //New Invoice To paroxos
        $ok=1;
    }  
}//end else




if (!is_ajax()) {
    //$ok=0;
    $CrossDomainData=1;
    /*
    $serverIP = $_SERVER["SERVER_ADDR"];
    $DebugText = "MYDATA-PHPander at $serverIP  POST  param:$param      ok:$ok  CrossDomainData:$CrossDomainData";
    */
}




LogDebugDataInTempTable("PAROXOS.PHP GO ######### param:$param   parId: $parId   #######################");
error_log("PAROXOS.PHP GO ######### param:$param   parId: $parId   #######################",0);







if ($ok == 1 && $param == "180_10"){
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $id= $conn->real_escape_string($inParamsArr[0]);
    
    $ParIdsToUpArrArr = array();
    $ParIdsToUpArrArr = $inParamsArr[1];
    $ParIdsToUp = implode(',', $ParIdsToUpArr);
    $ParIdsToUp= $conn->real_escape_string($ParIdsToUp);
    
    
    
    if($debugONPar=="1"){
        $DebugTxt = $conn->real_escape_string("PAROXOS-PHP GO!!!!   param: $param   ParIdsToUp:  $ParIdsToUp  ");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    $PAROXOSID = "1";   //1  =NONE
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    
    
    $ParIdsToUpArrArrSize = sizeof($ParIdsToUpArrArr);
    for ($i=0; $i< $ParIdsToUpArrArrSize; $i++){
        $currParId = $ParIdsToUpArrArr[$i];
        
        
        if($PAROXOSID=="2"){
            if($debugONPar=="1" ){
                $debugTXT = "PAROXOS TESAE  GetMyDataMARKCommand for parast id:  $inParId  ";
                $debugTXT = $conn->real_escape_string($debugTXT);
                $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                $conn->query($debugSQL);
            }
            $GetParoxosSignCommand="php paroxos_tesae.php ".$currParId." > /dev/null &";
            exec($GetParoxosSignCommand);
            sleep(2);
            
        }//end if directmydata
        
        
        if($PAROXOSID=="3"){
            if($debugONPar=="1" ){
                $debugTXT = "PAROXOS IMPACT  GetMyDataMARKCommand for parast id:  $inParId  ";
                $debugTXT = $conn->real_escape_string($debugTXT);
                $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                $conn->query($debugSQL);
            }
            $GetParoxosSignCommand="php paroxos_impact.php ".$currParId." > /dev/null &";
            exec($GetParoxosSignCommand);
            sleep(2);
            
        }//end if directmydata
        
        
        
        
        if($PAROXOSID=="4"  && $ok==1){
            $GetParoxosSignCommand="php paroxos_invportal.php INVOICE ".$inParId." > /dev/null &";
            exec($GetParoxosSignCommand);
            sleep(3);
            
        }//end if directmydata
        
        
        
    }
    
    
    $conn->close();
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
    echo json_encode($resultArr);

}









if ($ok == 1 && $param == "RETRY_PARERRORS"){
    
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $currDttm = getCurrentMysqlDateTime();
    $id= $conn->real_escape_string($inParamsArr[0]);
    
    $ParIdsToUpArrArr = array();
    
    $sql10 = "SELECT id,par_connerror FROM parastatika WHERE DATE(dttm)=DATE('$currDttm') AND (par_connerror=1 OR par_connerror=2) 
                        AND paroxosok=0  
                        AND dttm < DATE_SUB('$currDttm', INTERVAL 5 MINUTE) ORDER BY id LIMIT 10";
    
    
    if($debugONPar=="1"){
        $DebugTxt = $conn->real_escape_string("PAROXOS-PHP  $param    sql10: $sql10  ");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {   
        array_push($ParIdsToUpArrArr, $row10[0]);
    }
    $rs10->free();
    
    //SELECT email FROM clients WHERE date_creation >= DATE_SUB(NOW(), INTERVAL 1 HOUR);
    
    
    $ParIdsToUp = implode(',', $ParIdsToUpArrArr);
    $ParIdsToUp= $conn->real_escape_string($ParIdsToUp);
    
    
    
    if($debugONPar=="1"){
        $DebugTxt = $conn->real_escape_string("PAROXOS-PHP GO!!!!   param: $param   ParIdsToUp:  $ParIdsToUp  ");
        $debugSql = "INSERT INTO `temp` (data) VALUES ('$DebugTxt')";
        $conn->query($debugSql);
    }
    
    $PAROXOSID = "1";   //1  =NONE
    
    $sql100 = "SELECT id,`value` FROM generalparams WHERE `param` = 'ISR_PAROXOS'";
    $rs100 = $conn->query($sql100);
    while ($row100 = $rs100->fetch_array(MYSQLI_NUM)) {    $PAROXOSID = $row100[1];     }
    $rs100->free();
    
    
    
    
    $ParIdsToUpArrArrSize = sizeof($ParIdsToUpArrArr);
    for ($i=0; $i< $ParIdsToUpArrArrSize; $i++){
        $currParId = $ParIdsToUpArrArr[$i];
        
        
        if($PAROXOSID=="2"){
            if($debugONPar=="1" ){
                $debugTXT = "PAROXOS TESAE  GetMyDataMARKCommand for parast id:  $inParId  ";
                $debugTXT = $conn->real_escape_string($debugTXT);
                $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                $conn->query($debugSQL);
            }
            $GetParoxosSignCommand="php paroxos_tesae.php ".$currParId." > /dev/null &";
           // exec($GetParoxosSignCommand);
            sleep(2);
            
        }//end if directmydata
        
        
        if($PAROXOSID=="3"){
            if($debugONPar=="1" ){
                $debugTXT = "PAROXOS IMPACT  GetMyDataMARKCommand for parast id:  $inParId  ";
                $debugTXT = $conn->real_escape_string($debugTXT);
                $debugSQL = "INSERT INTO `temp` (data) VALUES ('$debugTXT')";
                $conn->query($debugSQL);
            }
            $GetParoxosSignCommand="php paroxos_impact.php ".$currParId." > /dev/null &";
            //exec($GetParoxosSignCommand);
            sleep(2);
            
        }//end if directmydata
        
    }
    
    
    $conn->close();
    
    
    $resultArr =  array();
    $resultArr[0] = "SUCCESS";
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