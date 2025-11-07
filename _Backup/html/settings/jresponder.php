<?php
//mHeaders.put("Content-Type", "application/json");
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

require ("RSfunctions.php");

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





$debugParam= $_GET['debugParam'];
if($debugParam=="TEST"){
    $ok=1;
    $param = "100_10";
    $inParamsArr[0]="-1";
    $inParamsArr[1]="227";
    $inParamsArr[2]="1";      
}









if ($ok == 1 && $param == "0010"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $NeedToValidate="0";
    $NeedToValidateinDays="999";
    
    $ValidateFileName = "/var/www/html/exportfiles/RSystemVal.dat";
    $myfile = fopen($ValidateFileName, "r");
    $Val_Sn = fgets($myfile);
    $Val_Client = fgets($myfile);
    $Val_Dt = fgets($myfile);
    $Val_Logo = fgets($myfile);
    //$Val_Tries = fgets($myfile);
    fclose($myfile);
    
    
    $ValidateFileNameLimit = "/var/www/html/exportfiles/RSystemValLimitDt.dat";
    $myfile = fopen($ValidateFileNameLimit, "r");
    $Val_LimitDt = fgets($myfile);
    $Val_Tries = fgets($myfile);
    fclose($myfile);
    if($Val_Tries==""){$Val_Tries="0";}
    
    if($Val_Sn=="000000000000" || $Val_Sn==""){$NeedToValidate="1";}
    
    
    
    $myClientLogo ="";
    $sql20 = "SELECT id,`param`,`value` FROM generalparams WHERE `param`='LOGO_LINE_1' OR `param`='LOGO_LINE_2' ORDER BY `param`";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $myClientLogo .= $row20[2];
    }
    $rs20->free();
    if($myClientLogo ==""){$myClientLogo ="NONE";}
    if($myClientLogo!=$Val_Logo){$NeedToValidate="1";}
    
    $minDttm = "2014-01-01 00:00:00";
    $maxDttm = "2015-01-01 00:00:00";
    $sql54 = "SELECT min(dttm),max(dttm) FROM orders;";
    $rs54 = $conn->query($sql54);
    while ($row54 = $rs54->fetch_array(MYSQLI_NUM)) {
        $minDttm = $row54[0];
        $maxDttm = $row54[1];
    }
    $rs54->free();
    
    
    
    
    $myItemCategs = "0";
    $sql50 = "SELECT count(id) FROM itemcats WHERE isactive='1';";
    $rs50 = $conn->query($sql50);
    while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
        $myItemCategs = $row50[0];
    }
    $rs50->free();
    
    
     
    
    $myItems = "0";
    $sql52 = "SELECT count(id) FROM items WHERE isactive='1';";
    $rs52 = $conn->query($sql52);
    while ($row52 = $rs52->fetch_array(MYSQLI_NUM)) {
        $myItems = $row52[0];
    }
    $rs52->free();
    
      
    
    
    $currDttm = getCurrentMysqlDateTime();
    $lastWeekOrdersNum = "0";
    $sql56 = "SELECT count(id) FROM orders WHERE dttm > DATE_SUB('$currDttm', INTERVAL 1 WEEK);";
    $rs56 = $conn->query($sql56);
    while ($row56 = $rs56->fetch_array(MYSQLI_NUM)) {
        $lastWeekOrdersNum = $row56[0];
    }
    $rs56->free();
         
    
    $DaysFromLastValidation="999";
    $sql58= "SELECT DATEDIFF('$currDttm', '$Val_Dt');";
    $rs58 = $conn->query($sql58);
    while ($row58 = $rs58->fetch_array(MYSQLI_NUM)) {
        $DaysFromLastValidation = $row58[0];
    }
    $rs58->free();
    if($DaysFromLastValidation>380){$NeedToValidate="1";}
    
    
    $DaysUntilValidationLimit="999";
    $sql59= "SELECT DATEDIFF('$Val_LimitDt', '$currDttm');";
    $rs59 = $conn->query($sql59);
    while ($row59 = $rs59->fetch_array(MYSQLI_NUM)) {
        $DaysUntilValidationLimit = $row59[0];
    }
    $rs59->free();
    
    
    
    
    $myVersion = "UNKNOWN";
    $sql60 = "SELECT id,`param`,`value` FROM generalparams WHERE `param` = 'VERSION';";
    $rs60 = $conn->query($sql60);
    while ($row60 = $rs60->fetch_array(MYSQLI_NUM)) {
        $myVersion = $row60[2];
    }
    $rs60->free();
    
    
    $sendCurrSoftwareData="0";
    
    
    if($DaysFromLastValidation % 10==0){ 	   $sendCurrSoftwareData="1"; 	}
    if($DaysFromLastValidation > 300){ $NeedToValidate="1"; }
    if($NeedToValidate=="1" && $DaysFromLastValidation % 10==0){ 	   $sendCurrSoftwareData="1"; 	}
    
    $DoLock = "0";
    if($DaysFromLastValidation > 365){$DoLock = "1";}
    if($DaysUntilValidationLimit < 0){$DoLock = "1";}
    
    
    
    $myUserIP =$_SERVER['REMOTE_ADDR'];
    
    
    $resultArr=array();
    $resultArr[0] = $Val_Sn;
    $resultArr[1] = $Val_Dt;
    $resultArr[2] = $DaysUntilValidationLimit;
    $resultArr[3] = $myItemCategs;
    $resultArr[4] = $myItems;
    $resultArr[5] = $minDttm;
    $resultArr[6] = $maxDttm;
    $resultArr[7] = $lastWeekOrdersNum;
    $resultArr[8] = $myUserIP;
    $resultArr[9] = $DaysFromLastValidation;
    $resultArr[10] = $myVersion;
    $resultArr[11] = $myClientLogo;
    $resultArr[12] = $sendCurrSoftwareData;
    $resultArr[13] = $NeedToValidate;
    $resultArr[14] = $DoLock;
    $resultArr[15] = $Val_Client;
    $resultArr[16] = $Val_LimitDt;
    $resultArr[17] = $Val_Logo;
    
    
 
    
    $conn->close();
    echo json_encode($resultArr);
}










if ($ok == 1 && $param == "001_10"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM serveorder ORDER BY reppr,`name`,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}
    







if ($ok == 1 && $param == "001_20"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    if($inParamsArr[2]=="DELIVERY"){
        
        
    }
    
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM pricelists WHERE isactive=1 ORDER BY isfirst DESC,id;";
    if($inParamsArr[2]=="DELIVERY"){   $sql10="SELECT id,`name` FROM pricelists WHERE isactive=1 ORDER BY isdelivery DESC, isfirst DESC,id";   }
    if($inParamsArr[2]=="TAKEAWAY"){   $sql10="SELECT id,`name` FROM pricelists WHERE isactive=1 ORDER BY istakeaway DESC, isfirst DESC,id";   }
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "001_30"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $currUserId = $inParamsArr[1];
    if($currUserId==""){$currUserId="1";}
    $currWaiterLFT = "%";
    
    $sql10 = "SELECT id,`name`,fk_waiters FROM users WHERE id='$currUserId'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currWaiterLFT = $row10[2];
    }
    $rs10->free();
    
    if($currWaiterLFT=="1"){$currWaiterLFT="%";}
    
    $resultArr =  array();
    $sql20="SELECT id,`name` FROM waiters WHERE isactive=1 AND id LIKE '$currWaiterLFT' AND id>1 ORDER BY `id`;";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row20);
    }
    $rs20->free();
    
    $conn->close();
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "001_50"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $currUserId = $inParamsArr[1];
    if($currUserId==""){$currUserId="1";}
    $currGroupFilter = "%";
        
    $sql10 = "SELECT id,`name`,groupfilter FROM users WHERE id='$currUserId'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $currGroupFilter = $row10[2];
    }
    $rs10->free();
    
    if($currGroupFilter==""){$currWaiterLFT="%";}
    
    
    
    $resultArr =  array();
    $sql20="SELECT id,`name` FROM itemgroups WHERE isactive=1 AND id LIKE '$currGroupFilter' AND id>1 ORDER BY reppr,`name`;";
    if($currGroupFilter!='%'){     
        $sql20="SELECT id,`name` FROM itemgroups WHERE isactive=1 AND id IN ('$currGroupFilter') AND id>1 ORDER BY reppr,`name`;"; 
    }
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row20);
    }
    $rs20->free();
    
    $conn->close();
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "001_52"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $selGroupId = $inParamsArr[1];
    if($selGroupId==""){$selGroupId="-1";}
      
    $resultArr =  array();
    $sql10="SELECT id,`name`,IFNULL(btncolor,'#eeeeec') FROM itemcats WHERE isactive=1 AND fk_itemgroups='$selGroupId' AND id>1 ORDER BY reppr,`name`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "001_54"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $selCatId = $inParamsArr[1];
    $PriceListId = $inParamsArr[2];
    if($selCatId==""){$selCatId="-1";}
    if($PriceListId==""){$PriceListId="1";}
     
    $resultArr =  array();
    //$sql10="SELECT id,`name`,IFNULL(btncolor,'#eeeeec'),portions,fk_serveorder,'0' AS price FROM items WHERE isactive=1 AND fk_itemcats='$selCatId' AND id>1 ORDER BY reppr,`name`;";
    
    $sql10 = "SELECT t1.id, t1.`name`, IFNULL(t1.btncolor,'#eeeeec'), t1.portions, t1.fk_serveorder, t2.price  
            FROM items t1 LEFT JOIN itemprices t2 ON (t1.id=t2.fk_items AND t2.fk_pricelists='1') 
            WHERE t1.isactive=1 AND t1.fk_itemcats='$selCatId' AND t1.id>1 ORDER BY t1.reppr,t1.`name`;   ";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
  
    
    $conn->close();
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "002_10"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $selRemCatFLT = $inParamsArr[1];
    $selPriceListId = $inParamsArr[2];
    $selItemId = $inParamsArr[3];
    
    if($selRemCatFLT==""){$selRemCatFLT="%";}
    if($selRemCatFLT=="-1"){$selRemCatFLT="%";}
    if($selPriceListId==""){$selPriceListId="1";}
    if($selItemId==""){$selItemId="-1";}
   
    $resultArr =  array();

    $sql10=" SELECT t1.remId,t1.`remName` , IFNULL(t2.`price`,'0')
     FROM view_itemremarks t1  LEFT JOIN `remarkprices` t2 ON t1.remId = t2.fk_remarks
     WHERE t1.remcatId LIKE '$selRemCatFLT'  AND t2.fk_pricelists='$selPriceListId'  AND t1.itemId='$selItemId' ";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    if(sizeof($resultArr)==0){        
         $sql10=" SELECT t1.remId,t1.`remName` , IFNULL(t2.`price`,'0')
         FROM view_itemremarks t1  LEFT JOIN `remarkprices` t2 ON t1.remId = t2.fk_remarks
         WHERE t1.remcatId LIKE '$selRemCatFLT'  AND t2.fk_pricelists='1'  AND t1.itemId='$selItemId' ";
            
            $rs10 = $conn->query($sql10);
            while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
                array_push($resultArr, $row10);
            }
    }
    

    //$resultArr[0] = $sql10;
    $conn->close();
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "002_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
   
    $resultArr =  array();
    $sql10="SELECT id,`name`,multqty,multprice  FROM remarkmults ORDER BY reppr,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "002_30"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $resultArr =  array();
    array_push($resultArr, array("%","ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ"));
    $sql10="SELECT id,`name`  FROM remarkcats WHERE isactive=1 ORDER BY reppr,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}












if ($ok == 1 && $param == "003_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
  
    $NewPrlistID= $conn->real_escape_string($inParamsArr[1]);
   
    $resultArr = array();
    $resultArr = $inParamsArr[2];
    
    $TodayBeginDttm = getTodayBeginDttm();
    
        
    $OrdersArrSize =  sizeof($resultArr);
    for ($ord=0; $ord< $OrdersArrSize; $ord++){
        $currOrderId = $resultArr[$ord][0];
    
        $ordlinesArrSize = sizeof($resultArr[$ord][7]);
        for ($ol=0; $ol< $ordlinesArrSize; $ol++){
            $itemID =  $conn->real_escape_string($resultArr[$ord][7][$ol][1]); 
            $currItemQty = $conn->real_escape_string($resultArr[$ord][7][$ol][3]);
            $currItemPrice = $conn->real_escape_string($resultArr[$ord][7][$ol][4]);
            $currTimiMonadas= $currItemPrice/$currItemQty;
            $sql20 = "SELECT id,ifNULL(price,'$currTimiMonadas') FROM itemprices WHERE fk_items='$itemID' AND fk_pricelists='$NewPrlistID'";
            $rs20 = $conn->query($sql20);
            while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
                $newTimiMonadas = $row20[1];
                $newPrice= round(($currItemQty*$newTimiMonadas),2);
                $resultArr[$ord][7][$ol][4] = $newPrice;
            }
            $rs20->free();
            
            
            $olRemarksArrSize= sizeof($resultArr[$ord][7][$ol][10]);
            for ($olrem=0; $olrem< $olRemarksArrSize; $olrem++){
                $currRemarkID = $resultArr[$ord][7][$ol][10][$olrem][6];
                $currRemarkPrice = $resultArr[$ord][7][$ol][10][$olrem][3];
                $currRemTimiMonadas =  $currRemarkPrice/$currItemQty;
                $sql30 = "SELECT id,price FROM remarkprices WHERE fk_remarks='$currRemarkID' AND fk_pricelists='$NewPrlistID'";
                $rs30 = $conn->query($sql30);
                while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
                    $newTimiMonadas = $row30[1];
                    $newPrice= round(($currItemQty*$newTimiMonadas),2);
                    $resultArr[$ord][7][$ol][10][$olrem][3] = $newPrice;
                }
                $rs30->free();
                
                
            }//end for $olrem
            
            
        }//end for ol
    } // end for $ord
       
    $conn->close();
    //$resultArr[0] = $OrdersArrSize;
   // $resultArr[1] = $ordlinesArrSize;
   // $resultArr[2] = $sql20;
    
    
    echo json_encode($resultArr);
}










if ($ok == 1 && $param == "004_10"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,cashcardcredit,'0' FROM paytypes WHERE isactive=1 ORDER BY id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}









if ($ok == 1 && $param == "006_10"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $CurrAccountID = $inParamsArr[1];
    $TodayBeginDttm = getTodayBeginDttm();
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();    
    
    
    $FromTableID = "-1";
    $sql10 = "SELECT id,`name`,fk_tables FROM `accounts` WHERE id='$CurrAccountID'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $FromTableID = $row10[2];
    }
    $rs10->free();
    
    
    
    
    $TableDataArr =  array();
    //             0     1     2    3     4              5               6            7                        8               9
    $sql20="SELECT id,`name`,xpos,ypos,`icon`,'-1' AS accId,'NONE' AS accName,'0000-00-00 00:00:00','-1' AS accStage,'-1' AS accCustId
                FROM view_tables WHERE id>1 AND isactive=1 AND xpos>0 AND ypos>0 AND id!='$FromTableID' AND isdelivery!='1' AND istakeaway!='1' ORDER BY `name`+1,`name`";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($TableDataArr, $row20);
    }
    $rs20->free();
    
    //                 0     1       2   3    4           5   6     7    8       9
    $sql25 = "SELECT '-1',`name`,xpos,ypos,'person.png',id,`name`,dttm,stage,fk_customers FROM accounts WHERE dttm>'$TodayBeginDttm' AND fk_tables='1' AND stage<3 AND id>1;";
    $rs25 = $conn->query($sql25);
    while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
        array_push($TableDataArr, $row25);
    }
    $rs25->free();
    
    
    
    $TblArrSize = sizeof($TableDataArr);
    for ($t=0; $t< $TblArrSize; $t++){
        $currtblId = $TableDataArr[$t][0];
        if($currtblId!="-1"){
            //               0     1     2     3        4
            $sql30 = "SELECT id,`name`,dttm,stage,fk_customers FROM accounts WHERE stage<3 AND dttm>'$TodayBeginDttm' AND fk_tables='$currtblId' ORDER BY dttm DESC LIMIT 1";
            $rs30 = $conn->query($sql30);
            while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
                $TableDataArr[$t][5]=$row30[0];
                $TableDataArr[$t][6]=$row30[1];
                $TableDataArr[$t][7]=$row30[2];
                $TableDataArr[$t][8]=$row30[3];
                $TableDataArr[$t][9]=$row30[4];
            }
            $rs30->free();
            
        }
    }
    $resultArr = $TableDataArr;
    
    $conn->close();
    echo json_encode($resultArr);
}




















if ($ok == 1 && $param == "100_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    

    $postFilter = $conn->real_escape_string($inParamsArr[1]);
    if($postFilter==""){$postFilter="%";}
    $salesmode = $conn->real_escape_string($inParamsArr[2]);
    if($salesmode==""){$salesmode="INSIDE";}
    $TodayBeginDttm = getTodayBeginDttm();
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $resultArr[0] =  array();
    $resultArr[1] =  array();
    
    $sql10="SELECT min(xpos),max(xpos),min(ypos),max(ypos) FROM view_tables WHERE id>1 AND isactive=1 AND xpos>0 AND ypos>0 AND pId LIKE '$postFilter'";
    if($salesmode=="INSIDE"){
        $sql10="SELECT min(xpos),max(xpos),min(ypos),max(ypos) FROM view_tables WHERE id>1 AND isactive=1 AND xpos>0 AND ypos>0 AND pId LIKE '$postFilter' AND isdelivery=0 AND istakeaway=0";
    }
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $resultArr[0] = $row10;
        //array_push($resultArr[0], $row10);
    }
    $rs10->free();
    
    
    $TableDataArr =  array(); 
    //             0     1     2    3     4              5               6            7                        8               9          10
    $sql20="SELECT id,`name`,xpos,ypos,`icon`,'-1' AS accId,'NONE' AS accName,'0000-00-00 00:00:00','-1' AS accStage,'-1' AS accCustId, '-1' AS wId 
                FROM view_tables WHERE id>1 AND isactive=1 AND pId LIKE '$postFilter' AND xpos>0 AND ypos>0 AND isdelivery=0 AND istakeaway=0 ORDER BY `name`+1,`name`";
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($TableDataArr, $row20);
    }
    $rs20->free();
    
    //                 0     1       2   3    4         5   6     7    8       9            10
    $sql25 = "SELECT '-1',`name`,xpos,ypos,'person.png',id,`name`,dttm,stage,fk_customers,'-1' AS wId FROM accounts WHERE dttm>'$TodayBeginDttm' AND fk_tables='1' AND stage<3 AND id>1;";
    $rs25 = $conn->query($sql25);
    while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
        array_push($TableDataArr, $row25);
    }
    $rs25->free();
    
    
    $TblArrSize = sizeof($TableDataArr);
    for ($t=0; $t< $TblArrSize; $t++){
        $currtblId = $TableDataArr[$t][0];
        if($currtblId!="-1"){
            //               0     1     2     3        4    
            $sql30 = "SELECT id,`name`,dttm,stage,fk_customers FROM accounts WHERE stage<3 AND dttm>'$TodayBeginDttm' AND fk_tables='$currtblId' ORDER BY dttm DESC LIMIT 1";
            $rs30 = $conn->query($sql30);
            while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
                $TableDataArr[$t][5]=$row30[0];
                $TableDataArr[$t][6]=$row30[1];
                $TableDataArr[$t][7]=$row30[2];
                $TableDataArr[$t][8]=$row30[3];
                $TableDataArr[$t][9]=$row30[4];                
            }
            $rs30->free();
            
            
            $curAccId = $TableDataArr[$t][5];
            $sql35 = "SELECT id,fk_waiters FROM orders WHERE fk_accounts='$curAccId'";
            $rs35 = $conn->query($sql35);
            while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
                $TableDataArr[$t][10]=$row35[1];
            }
            $rs35->free();
            
        }
    }
    
    $resultArr[1] = $TableDataArr;

    $conn->close();
    echo json_encode($resultArr);
}












if ($ok == 1 && $param == "100_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    /*
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    */
    
    
    $AccId = $conn->real_escape_string($inParamsArr[1]);
    if($AccId==""){$AccId="-1";}
    $stageFLT = $conn->real_escape_string($inParamsArr[2]); 
    if($stageFLT==""){$stageFLT="%";}
    
    
    $TodayBeginDttm = getTodayBeginDttm();
       
   
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $resultArr[0] =  array();
    $resultArr[0][4] =  "----/--/-- --:--:--";
    $resultArr[0][5] = "-1"; 
    $resultArr[0][7] =  array();
    $resultArr[1] =  array();
    
    //                 0        1        2      3              4               5                6                    7               8 
    $sql10="SELECT t1.id,t1.`name`,t1.stage,t1.dttm,t2.id AS tblId, '-1' AS waiterId, '0.00' AS accTotal, '0.00' AS accBalance , t1.fk_customers 
            FROM `accounts` t1 LEFT JOIN tables t2 ON t1.fk_tables=t2.id  
            WHERE t1.id='$AccId'; ";
    
 
    
    //--------DEBUG  -------------
    $myDebugData = "100_10  AccId:$AccId  stageFLT:$stageFLT   sql10   ".$conn->real_escape_string($sql10);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $resultArr[0] = $row10;
        //array_push($resultArr[0], $row10);
    }
    $rs10->free();
    
    $sql20 = "SELECT t1.id,t1.dttm,t1.stage,t2.id AS wId,t2.`name` AS wName,'.','.'  FROM orders t1 LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id WHERE t1.fk_accounts='$AccId' ";
    if($stageFLT!="%"){$sql20.=" AND t1.stage='$stageFLT'";}
    
 
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $row20[7] = array();
        array_push($resultArr[1],$row20);
        $resultArr[0][5] = $row20[3];
    }
    $rs20->free();
    
 
    //--------DEBUG  -------------
    $myDebugData = "100_10   sql20   ".$conn->real_escape_string($sql20);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
        
    $OrdersArrSize =  sizeof($resultArr[1]);
    
    if($OrdersArrSize>0){
        $sql22 = "SELECT t2.fk_waiters,  IFNULL(SUM(t3.price),'0')+IFNULL(SUM(t4.price),'0') AS ordtot 
                    FROM accounts t1 LEFT JOIN orders t2 ON t2.fk_accounts=t1.id LEFT JOIN orderlines t3 ON t3.fk_orders=t2.id LEFT JOIN con_ol_remarks t4 ON t4.fk_orderlines=t3.id 
                    WHERE t1.id='$AccId' GROUP BY  t2.fk_waiters ORDER BY ordtot DESC LIMIT 1;";
    
        $rs22 = $conn->query($sql22);
        while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
            $resultArr[0][5] = $row22[0];
        $rs22->free();
    }
    }
    
    
    //--------DEBUG  -------------
    $myDebugData = "100_10   OrdersArrSize:$OrdersArrSize    sql22   ".$conn->real_escape_string($sql22);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    
    for ($ord=0; $ord< $OrdersArrSize; $ord++){
        $currOrderId = $resultArr[1][$ord][0];
        //                   0      1                           2            3    4           5             6                     7         8              9 
        $sql30 = "SELECT t1.id, t2.id AS itemId, t2.`name` AS itemName, t1.qty,t1.price, t1.stage, t3.id AS srvId, t3.`name` AS srvName,t1.fk_pricelists,'.' 
                FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id) LEFT JOIN serveorder t3 ON t1.fk_serveorder=t3.id 
                WHERE t1.fk_orders = '$currOrderId'";
        if($stageFLT!="%"){$sql30.=" AND t1.stage='$stageFLT' ";}
        $sql30 .=" ORDER BY t3.reppr, t2.`name`   ";
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $row30[10] = array();
            array_push($resultArr[1][$ord][7], $row30);
        }
        $rs30->free();
        
        
        
        $orderLinesArrSize = sizeof($resultArr[1][$ord]);
        for ($oline=0; $oline< $orderLinesArrSize; $oline++){
            $conOLId = $resultArr[1][$ord][7][$oline][0];
            //                  0        1         2       3               4                    5              6   
            $sql40 = "SELECT t1.id,t1.`name`, t1.qty, t1.price, t2.id AS multId, t2.`name` AS multName, t1.fk_remarks    
                FROM con_ol_remarks t1 LEFT JOIN remarkmults t2 ON t1.fk_remarkmults=t2.id WHERE t1.fk_orderlines = '$conOLId' ";
            $rs40 = $conn->query($sql40);
            while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
                array_push($resultArr[1][$ord][7][$oline][10], $row40);
            }
            $rs40->free();
        }
        
    } // end for $ord
    
    
    //--------DEBUG  -------------
    $myDebugData = "100_10   sql30   ".$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    //--------DEBUG  -------------
    $myDebugData = "100_10   sql40   ".$conn->real_escape_string($sql40);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    $currTotal = 0;
    $currBal = 0;
    for ($ord=0; $ord< $OrdersArrSize; $ord++){
        $orderLinesArrSize = sizeof($resultArr[1][$ord][7]);
        for ($oline=0; $oline< $orderLinesArrSize; $oline++){
            $currTotal += $resultArr[1][$ord][7][$oline][4];
            $currOLStage =  $resultArr[1][$ord][7][$oline][5];
            if($currOLStage=="1" || $currOLStage=="2"){ $currBal += $resultArr[1][$ord][7][$oline][4];}
        
            $olRemarksArrSize= sizeof($resultArr[1][$ord][7][$oline][10]);
            for ($olrem=0; $olrem< $olRemarksArrSize; $olrem++){
                $currTotal += $resultArr[1][$ord][7][$oline][10][$olrem][3];
                if($currOLStage=="1" || $currOLStage=="2"){ $currBal += $resultArr[1][$ord][7][$oline][10][$olrem][3];}
            }//end for $olrem
            
            
        }//end for $oline2
        
        
    }//end for ord 2
    
    $resultArr[0][6]= $currTotal;
    $resultArr[0][7]= $currBal;
    
    //$resultArr[0][8]= $sql22;
   // $resultArr[0][9]= $sql20;
   // $resultArr[0][10]= $sql30;
   // $resultArr[0][11]= $sql40;
        
    //$testArr = array();
    //$testArr[0] = "TEST1";
    //$testArr[1] = "TEST2";
    $conn->close();
   // echo stripslashes(json_encode($resultArr));
    echo json_encode($resultArr);
    
}











if ($ok == 1 && $param == "102_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    //$postFilter = $inParamsArr[1];
    //if($postFilter==""){$postFilter="%";}
    $stageFLT = $inParamsArr[2];
    if($stageFLT==""){$stageFLT="1";}
    
    $TodayBeginDttm = getTodayBeginDttm();
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $resultArr[0] =  array();
    $resultArr[1] =  array();
    $resultArr[2] =  array();
    $resultArr[3] =  array();
    
    $sql05 = "SELECT id,`name` FROM posts WHERE isdelivery=1 AND isactive=1";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $postFilter = $row05[0];
    }
    $rs05->free();
    
    $DelivTableId ="-1";
    $sql06 = "SELECT id,`name` FROM `tables` WHERE fk_posts='$postFilter' AND isactive=1";
    $rs06 = $conn->query($sql06);
    while ($row06 = $rs06->fetch_array(MYSQLI_NUM)) {
        $DelivTableId = $row06[0];
    }
    $rs06->free();
    
    //NOT SIGNIFICANT JUST TO KEEP DATA STRUCTURE
    $resultArr[0] = array("0", "1024", "0","768");
    
   
    
    $sql20="SELECT  t2.id as tblId, t2.`name` AS tblName, t2.xpos,t2.ypos, t2.icon, 
                    t1.id, t1.`name`, t1.dttm, t1.stage,t1.fk_customers, '-1' AS wId   
                    FROM accounts t1 LEFT JOIN `tables` t2 ON t1.fk_tables=t2.id 
                    WHERE fk_tables='$DelivTableId' AND t1.id>1 AND dttm>'$TodayBeginDttm' AND t1.stage='$stageFLT'";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push(($resultArr[1]), $row20);
    }
    $rs20->free();
    
    
    
    
    
    $DeliveryAccArrSize = sizeof($resultArr[1]);
    for ($t=0; $t< $DeliveryAccArrSize; $t++){
        $resultArr[2][$t] = array();
        $resultArr[3][$t] = array();
        
        $curAccId = $resultArr[1][$t][5];
        
       
        $sql35 = "SELECT t1.id,t1.dttm,t1.stage,t2.id AS wId,t2.`name` AS wName,'',''  FROM orders t1 LEFT JOIN waiters t2 ON t1.fk_waiters=t2.id WHERE t1.fk_accounts='$curAccId' ";
        $sql35.=" AND t1.stage='$stageFLT'";
        $rs35 = $conn->query($sql35);
        while ($row35 = $rs35->fetch_array(MYSQLI_NUM)) {
            $row35[7] = array();
            array_push(($resultArr[2][$t]),$row35);
            $resultArr[1][$t][10] =  $row35[3];;
        }
        $rs35->free();
        
        
        //---------------------
        
        
        $OrdersArrSize =  sizeof($resultArr[2][$t]);
        for ($ord=0; $ord< $OrdersArrSize; $ord++){
            $currOrderId = $resultArr[2][$t][$ord][0];
            //                   0      1                           2            3    4           5             6                     7
            $sql40 = "SELECT t1.id, t2.id AS itemId, t2.`name` AS itemName, t1.qty,t1.price, t1.stage, t3.id AS srvId, t3.`name` AS srvName,t1.fk_pricelists,''
                FROM (orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id) LEFT JOIN serveorder t3 ON t1.fk_serveorder=t3.id
                WHERE t1.fk_orders = '$currOrderId'";
            if($stageFLT!="%"){$sql40.=" AND t1.stage='$stageFLT' ";}
            $sql40 .=" ORDER BY t3.reppr, t2.`name`   ";
            $rs40 = $conn->query($sql40);
            while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
                $row40[10] = array();
                array_push($resultArr[2][$t][$ord][7], $row40);
            }
            $rs40->free();
            
            
            
            $orderLinesArrSize = sizeof($resultArr[2][$t][$ord]);
            for ($oline=0; $oline< $orderLinesArrSize; $oline++){
                $conOLId = $resultArr[2][$t][$ord][7][$oline][0];
                $sql40 = "SELECT t1.id,t1.`name`, t1.qty, t1.price, t2.id AS multId, t2.`name` AS multName
                FROM con_ol_remarks t1 LEFT JOIN remarkmults t2 ON t1.fk_remarkmults=t2.id WHERE t1.fk_orderlines = '$conOLId' ";
                $rs40 = $conn->query($sql40);
                while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
                    array_push($resultArr[2][$t][$ord][7][$oline][10], $row40);
                }
                $rs40->free();
            }
            
        } // end for $ord
        
        
        
        
        //---------------------
      
        $currCustId = $resultArr[1][$t][9];
        if($currCustId<0){$currCustId="1";}
        
        
        //OK now get customer Data
        $sql45 = "SELECT t1.id,t1.`name`,t2.address,t2.area,'0' FROM customers t1 LEFT JOIN custdetails t2 ON t2.fk_customers=t1.id WHERE t1.id ='$currCustId'";
        $rs45 = $conn->query($sql45);
        while ($row45 = $rs45->fetch_array(MYSQLI_NUM)) {
            $resultArr[3][$t][0] = $row45[0];
            $resultArr[3][$t][1] = $row45[1];
            $resultArr[3][$t][2] = $row45[2];
            $resultArr[3][$t][3] = $row45[3];
            $resultArr[3][$t][4] = $row45[4];
            //array_push(($resultArr[3][$t]), $row45);
        }
        $rs45->free();
        
        
        $currTotal = 0;
        $currBal = 0;
        for ($ord=0; $ord< $OrdersArrSize; $ord++){
            $orderLinesArrSize = sizeof($resultArr[2][$t][$ord][7]);
            for ($oline=0; $oline< $orderLinesArrSize; $oline++){
                $currTotal += $resultArr[2][$t][$ord][7][$oline][4];
                $currOLStage =  $resultArr[2][$t][$ord][7][$oline][5];
                if($currOLStage=="1" || $currOLStage=="2"){ $currBal += $resultArr[2][$t][$ord][7][$oline][4];}
                
                $olRemarksArrSize= sizeof($resultArr[2][$t][$ord][7][$oline][10]);
                for ($olrem=0; $olrem< $olRemarksArrSize; $olrem++){
                    $currTotal += $resultArr[2][$t][$ord][7][$oline][10][$olrem][3];
                    if($currOLStage=="1" || $currOLStage=="2"){ $currBal += $resultArr[2][$t][$ord][7][$oline][10][$olrem][3];}
                }//end for $olrem
                
                
            }//end for $oline2
            
            
        }//end for ord 2
        
        $resultArr[3][$t][4]= $currTotal;
        //--------------------2
        
       // $resultArr[3][$t][4]="0";
    }//end for t
    
    
   $resultArr[4] = $sql20;
   $resultArr[5] = $sql35;
   $resultArr[6] = $sql40;
    $conn->close();
    echo json_encode($resultArr);
}

























if ($ok == 1 && $param == "110_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
  
    $postFilter = $conn->real_escape_string($inParamsArr[1]);
    if($postFilter==""){$postFilter="%";}
    $TodayBeginDttm = getTodayBeginDttm();
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    //                 0        1      2         3       4            5                                                                                         6     7
    $sql10 = "SELECT t1.id, t2.id, t2.`name`, t1.dttm,t3.`name`, '' AS sxetika,(SELECT IFNULL(SUM(ammount),'0') FROM paymentlines WHERE fk_payments=t1.id) AS total , ol_ids 
                FROM payments t1 LEFT JOIN accounts t2 on t1.fk_accounts=t2.id LEFT JOIN `tables` t3 ON t2.fk_tables=t3.id  
                WHERE t1.dttm>='$TodayBeginDttm' AND t3.fk_posts LIKE '$postFilter'  ORDER BY t1.dttm;";
    
   
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $row10[8] = array();
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
   
    $resultArrSize = sizeof($resultArr);
    for ($n=0; $n< $resultArrSize; $n++){
        $currPayId = $resultArr[$n][0];
        $currOLids = $resultArr[$n][7];
        if($currOLids==","||$currOLids==",,"||$currOLids==",,,"||$currOLids==",,,,"||$currOLids==",,,,,"){$currOLids="-1";}
        
        $SxetikaArr = array();
        $sql20 = "SELECT  DISTINCT(t2.shortname), t2.id 
                  FROM parlines t1 LEFT JOIN parastatika t2 ON t1.fk_parastatika=t2.id LEFT JOIN parseires t3 ON t2.fk_parseires=t3.id LEFT JOIN partypes t4 ON t3.fk_partypes=t4.id 
                  WHERE t1.fk_orderlines IN ($currOLids) AND t4.stage>1";  
        
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            array_push($SxetikaArr, $row20[0]);
        }
        $rs20->free();
        
        $SxetikaArrSTR = implode(',', $SxetikaArr);
        $resultArr[$n][5] = $SxetikaArrSTR;
        
        
        
        $PayLinesArr = array();
        $sql30 = "SELECT IFNULL(t2.id,'-1'),t1.id,t1.`name`,IFNULL(t2.ammount,'0') FROM paytypes t1 LEFT JOIN paymentlines t2 ON t2.fk_paytypes=t1.id WHERE t2.fk_payments='$currPayId';";
        
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            array_push($PayLinesArr, $row30);
        }
        $rs30->free();
        
        $resultArr[$n][8] = $PayLinesArr;
        
    }//end for n
   
    //$resultArr[0] = $sql10;
   // $resultArr[1] = $sql20;
   // $resultArr[2] = $sql30;
    
   $conn->close();
   
    
    echo json_encode($resultArr);
}






















if ($ok == 1 && $param == "130_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    

    //$postFilter = $inParamsArr[1];
    //if($postFilter==""){$postFilter="%";}
    $stageFLT = $conn->real_escape_string($inParamsArr[2]);
    if($stageFLT==""){$stageFLT="2";}
    
    $TodayBeginDttm = getTodayBeginDttm();
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    
    $sql10 = "SELECT t1.id,t1.dttm,t1.shortname,t1.relevant,t1.cust_name,t1.tblname, t1.waitername, '0',' ',' ' 
                FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id 
                WHERE t1.dttm>='$TodayBeginDttm' AND t3.stage='$stageFLT'";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $row10[10]=array();
        array_push(($resultArr), $row10);
    }
    $rs10->free();
    
       
    $currTotal=0;
    
    
    $resultArrSize = sizeof($resultArr);
    for ($t=0; $t< $resultArrSize; $t++){
        $curParId = $resultArr[$t][0];
        $currTotal=0;
        //$ParLinesArr= array();
        $sql20 = "SELECT id,itemname,qty,price,isextra,fk_orderlines FROM parlines WHERE fk_parastatika='$curParId'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            array_push(($resultArr[$t][10]), $row20);
            $currTotal += $row20[3];
        }
        $rs20->free();
        
        $resultArr[$t][7] = $currTotal;
        
        
        } // end for t
     
        
        
    //$resultArr[0] = $sql10;
    
    $conn->close();
    echo json_encode($resultArr);
}






























if ($ok == 1 && $param == "200_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
     
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,reppr,isactive FROM itemgroups WHERE id>1 ORDER BY reppr,`name`,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}







if ($ok == 1 && $param == "202_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,reppr,isactive,btncolor,gId,gName,gActive FROM view_itemcats WHERE id>1 AND gId>1 ORDER BY gReppr,gName,reppr,`name`,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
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
    
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM itemgroups WHERE id>1 ORDER BY reppr,`name`,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}










if ($ok == 1 && $param == "204_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $id= $inParamsArr[0];
    $grpFilter = $inParamsArr[1];
    $catFilter = $inParamsArr[2];
    if($grpFilter==""){$grpFilter="%";}
    if($catFilter==""){$catFilter="%";}
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,name2,reppr,isactive,IFNULL(btncolor,''),IFNULL(longname,'#eeeeec'),erpcode,catId, catName,srvId,srvName FROM view_items 
            WHERE id>1 AND gId>1 AND catId>1 AND gId LIKE '$grpFilter' AND catId LIKE '$catFilter'  
            ORDER BY gReppr,gName,catReppr,catName, reppr,`name`,id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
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
    
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM serveorder ORDER BY reppr,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}









if ($ok == 1 && $param == "210_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,reppr,isactive FROM remarkcats WHERE id>1 ORDER BY reppr,`name`,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "212_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,name2, reppr,isactive, IFNULL(erpcode,id), remcatId,remcatName FROM view_remarks WHERE id>1";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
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
    
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM remarkcats WHERE isactive=1 ORDER BY reppr,`name`,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}










if ($ok == 1 && $param == "214_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
       
    $parGroupFLT= $conn->real_escape_string($inParamsArr[1]); 
    $parCatFLT= $conn->real_escape_string($inParamsArr[2]); 
    $parItemFLT=  $conn->real_escape_string($inParamsArr[3]); 

    if($parGroupFLT==""){$parGroupFLT="%";}
    if($parCatFLT==""){$parCatFLT="%";}
    if($parItemFLT==""){$parItemFLT="%";}

    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,itemId,itemName,remId,remName, itemcatId,itemcatName, itemgId, itemgName FROM view_itemremarks
            WHERE itemgId LIKE '$parGroupFLT' AND itemcatId LIKE '$parCatFLT' AND itemId LIKE '$parItemFLT'  AND itemId>1 
            ORDER BY itemgPr,itemgName,itemcarPr,itemcatName, itemPr, itemName, remPr,remName  LIMIT 1000";
    
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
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
    
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $id= $inParamsArr[0];
    $RemCatFilter = $inParamsArr[1];
    if($RemCatFilter==""){$RemCatFilter="%";}
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,remcatName FROM view_remarks WHERE isactive=1 AND remcatActive=1 AND remcatId LIKE '$RemCatFilter' AND id>1 ORDER BY remcatReppr,remcatName, reppr,`name`,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "220_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
 
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,isactive,tomobiles FROM pricelists WHERE id>3 ORDER BY id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}










if ($ok == 1 && $param == "222_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $id= $inParamsArr[0];
    $grpFilter = $inParamsArr[1];
    $catFilter = $inParamsArr[2];
    $prListId = $inParamsArr[3];
    if($grpFilter==""){$grpFilter="%";}
    if($catFilter==""){$catFilter="%";}
    
        
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT '-1',id,`name`,catId,catName,'0' AS Price,'4' AS vatId,'24.00' AS vatVal,'$prListId' AS prlId,'UDEFINED' AS prlName,'0' AS normalPrice FROM view_items
                WHERE gId LIKE '$grpFilter'   AND catId LIKE '$catFilter' AND isactive=1 AND id>1 ORDER BY gReppr,catReppr,reppr,`name`,id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $ArrSize = sizeof($resultArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currItemId = $resultArr[$i][1];
        $sql20 = "SELECT id,IFNULL(price,'0') AS myPrice, vatId,vatVal, prlName FROM view_itemprices WHERE itemId='$currItemId' AND prlId='$prListId'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $resultArr[$i][0] = $row20[0];
            $resultArr[$i][5] = $row20[1];
            $resultArr[$i][6] = $row20[2];
            $resultArr[$i][7] = $row20[3];
            $resultArr[$i][9] = $row20[4];
        }
        $rs20->free();
        
        $sql30 = "SELECT id,IFNULL(price,'0') AS myPrice FROM view_itemprices WHERE itemId='$currItemId' AND prlId='1'";
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $resultArr[$i][10] = $row30[1];
        }
        $rs30->free();   
    }
    $conn->close();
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
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM pricelists WHERE isactive=1 ORDER BY isfirst DESC,id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "222_20"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    $resultArr =  array();
    $sql10="SELECT id,val FROM vat WHERE isactive=1 ORDER BY id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}











if ($ok == 1 && $param == "224_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $id= $inParamsArr[0];
    $catFilter = $inParamsArr[1];
    $prListId = $inParamsArr[2];
    if($catFilter==""){$catFilter="%";}
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT '-1',id,`name`,remcatId,remcatName,'0' AS Price,'$prListId' AS prlId,'UDEFINED' AS prlName,'0' AS normalPrice FROM view_remarks
                WHERE remcatId LIKE '$catFilter'  AND id>1 ORDER BY remcatReppr,reppr,`name`";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $ArrSize = sizeof($resultArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currRemId = $resultArr[$i][1];
        $sql20 = "SELECT id,IFNULL(price,'0') AS myPrice, IFNULL(prlName,'UDEFINED') FROM view_remarkprices WHERE remId='$currRemId' AND prlId='$prListId'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $resultArr[$i][0] = $row20[0];
            $resultArr[$i][5] = $row20[1];
            $resultArr[$i][7] = $row20[2];
        }
        $rs20->free();
        
        $sql30 = "SELECT id,IFNULL(price,'0') AS myPrice FROM view_remarkprices WHERE remId='$currRemId' AND prlId='1'";
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            $resultArr[$i][8] = $row30[1];
        }
        $rs30->free();
    }
    $conn->close();
    //$resultArr[0]=$sql10;
    //$resultArr[1]=$sql20;
    //$resultArr[2]=$sql30;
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
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM remarkcats WHERE isactive=1 ORDER BY id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}
















if ($ok == 1 && $param == "230_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $id= $inParamsArr[0];
    $grpFilter = $inParamsArr[1];
    $catFilter = $inParamsArr[2];
    if($grpFilter==""){$grpFilter="%";}
    if($catFilter==""){$catFilter="%";}
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,reppr,catId, catName, portions FROM view_items
            WHERE id>1 AND gId>1 AND catId>1 AND gId LIKE '$grpFilter' AND catId LIKE '$catFilter'
            ORDER BY gReppr,gName,catReppr,catName, reppr,`name`,id";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}















if ($ok == 1 && $param == "300_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $id= $inParamsArr[0];
    $myFLT = $inParamsArr[1];
    $catFilter = $inParamsArr[2];
    $numOfRecords = $inParamsArr[3];
    $numOfRecPage = $inParamsArr[4];
    
    if($myFLT==""){$myFLT="%";}else{$myFLT="%".$myFLT."%";}
    if($catFilter==""){$catFilter="%";}
    
    if($numOfRecords<1){$numOfRecords="30";}
    if($numOfRecPage<1){$numOfRecPage="1";}
    
    $numOfRecPage = $numOfRecPage-1;
    $startRecord = $numOfRecPage * $numOfRecords;
   
    
    
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10 = "SELECT t1.id,t1.`name`,t1.isactive,t1.remarks,t1.catId,t1.catName 
              FROM view_customers t1 WHERE t1.catId LIKE '$catFilter' AND t1.id>1 AND 
              (t1.`name` LIKE '$myFLT' OR  
                t1.id IN(SELECT t2.fk_customers FROM phones t2 WHERE `phone` LIKE '$myFLT' AND t2.fk_customers=t1.id ) OR
                t1.id IN(SELECT t3.fk_customers FROM custdetails t3 WHERE t3.person LIKE '$myFLT' OR t3.profession LIKE '$myFLT' OR t3.address LIKE '$myFLT' OR t3.area LIKE '$myFLT' OR t3.afm LIKE '$myFLT'
                      AND t3.fk_customers=t1.id)
                ) ORDER BY t1.`name` LIMIT $startRecord,$numOfRecords";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    
    $FullDataSize = "0";
   
    $sql15= "SELECT count(id),min(id),max(id)  FROM view_customers t1 WHERE t1.catId LIKE '$catFilter' AND t1.id>1 AND
              (t1.`name` LIKE '$myFLT' 
                OR t1.id IN(SELECT t2.fk_customers FROM phones t2 WHERE `phone` LIKE '$myFLT' AND t2.fk_customers=t1.id ) 
                OR t1.id IN(SELECT t3.fk_customers FROM custdetails t3 WHERE t3.person LIKE '$myFLT' OR t3.profession LIKE '$myFLT' OR t3.address LIKE '$myFLT' 
                  OR t3.area LIKE '$myFLT' OR t3.afm LIKE '$myFLT')
                )";
   
    $rs15 = $conn->query($sql15);
    while ($row15 = $rs15->fetch_array(MYSQLI_NUM)) {
        $FullDataSize =  $row15[0];
    }
    $rs15->free();
        
    
    
    $ArrSize = sizeof($resultArr);
    for ($i=0; $i< $ArrSize; $i++){
        $currCustId = $resultArr[$i][0];
        $resultArr[$i][6]=array();
        $resultArr[$i][6]= array('','','','','','','','','','');
        $sql20 = "SELECT IFNULL(t1.id,'-1'),IFNULL(t1.person,''),IFNULL(t1.profession,''),IFNULL(t1.address,''),IFNULL(t1.area,''),
                IFNULL(t1.city,''),IFNULL(t1.afm,''),IFNULL(t1.doy,''),IFNULL(t1.deliveryremarks,''), IFNULL(t1.floor,''),IFNULL(t1.ringname,'')
                  FROM custdetails t1 WHERE  t1.fk_customers = '$currCustId' ";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            $resultArr[$i][6] =  $row20;
            //if($row20[1]==""){$row20[1]==$resultArr[1];}
        }
        $rs20->free();
        
        $resultArr[$i][7] = array();
        $resultArr[$i][8] = $FullDataSize;
        
        $sql30 = "SELECT id,`phone` FROM `phones` WHERE fk_customers='$currCustId' ORDER BY id";
        $rs30 = $conn->query($sql30);
        while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
            array_push($resultArr[$i][7], $row30);
        }
        $rs30->free(); 
    }
   
    
    $conn->close();
   // $resultArr[0]=$sql10;
   // $resultArr[1]=$sql15;
   // $resultArr[2]=$numOfRecPage;
    //$resultArr[1]=$sql15;
   // $resultArr[2]=$sql20;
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
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM customertypes WHERE isactive=1 ORDER BY id;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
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
    
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    $id= $inParamsArr[0];
    $phoneNum = $inParamsArr[1];
  
    $resultArr =  array();
    $resultArr[0] = "0";
    $sql10 = "SELECT id,custName,custActive FROM view_phones WHERE `phone`='$phoneNum' AND id!='$id';";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $resultArr[0] = "1";
        $resultArr[1] .= $row10[1];
        if($row10[1]=="0"){
            $resultArr[1] .="(Inactive)";
        }
        $resultArr[1] .=" ";
    }
    $rs10->free();
     
    $conn->close();
    //$resultArr[0]=$sql10;
    echo json_encode($resultArr);
}


















if ($ok == 1 && $param == "400_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedDate= $conn->real_escape_string($inParamsArr[2]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getTodayBeginDttm($askedDate);
    $ToDttm = getDatePlus24Hours($Fromdttm);
    
    $resultArr = array();
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "****  Z Report ****" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
   // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ; 
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ; 
    $RepBlockArr[2][2][0] =  "Ημ.Εκτύπωσης:" ; //Data Lines
    $RepBlockArr[2][2][1] =  convertMysqlToHumanDateTime($currDttm) ; 
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    

    
       
    //*********************   ΠΑΡΑΓΓΕΛΙΕΣ - ΠΑΡΑΣΤΑΤΙΚΑ  ********************
    
    
    $SynoloParaggelion = "0";
    $sql10 = "SELECT FORMAT((IFNULL( SUM(t2.price),'0')+IFNULL(SUM(t3.price),'0')) ,2) AS totals  FROM orders  t1 LEFT JOIN orderlines t2 ON t2.fk_orders=t1.id LEFT JOIN con_ol_remarks t3 ON t3.fk_orderlines=t2.id
              WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t2.stage IN(1,2,3);";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $SynoloParaggelion = $row10[0];
    }
    $rs10->free();
  
    /*
    //--------DEBUG  -------------
    $myDebugData = 'sql10   '.$conn->real_escape_string($sql10);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    
    
    $AkyroseisParaggelion = "0";
    $sql10 = "SELECT FORMAT((IFNULL( SUM(t2.price),'0')+IFNULL(SUM(t3.price),'0')) ,2) AS totals  FROM orders  t1 LEFT JOIN orderlines t2 ON t2.fk_orders=t1.id LEFT JOIN con_ol_remarks t3 ON t3.fk_orderlines=t2.id
              WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t2.stage = '4';";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $AkyroseisParaggelion = $row10[0];
    }
    $rs10->free();
    
    //--------DEBUG  -------------
    $myDebugData = 'sql10 a  '.$conn->real_escape_string($sql10);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
  
    
    $Ekdothenta = "0";
    $sql10 = "SELECT FORMAT( IFNULL(SUM(t1.price),'0'),2) AS totals
              FROM  parlines t1 LEFT JOIN parastatika t2 ON t1.fk_parastatika = t2.id LEFT JOIN parseires t3 ON t2.fk_parseires = t3.id LEFT JOIN partypes t4 ON t3.fk_partypes=t4.id
              WHERE t2.dttm>'$Fromdttm' AND t2.dttm<='$ToDttm' AND t4.stage='2'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $Ekdothenta = $row10[0];
    }
    $rs10->free();

    /*
    //--------DEBUG  -------------
    $myDebugData = 'sql10 b  '.$conn->real_escape_string($sql10);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    
    $akyrotika = "0";
    $sql10 = "SELECT FORMAT(IFNULL(SUM(t1.price),'0'),2) AS totals
              FROM  parlines t1 LEFT JOIN parastatika t2 ON t1.fk_parastatika = t2.id LEFT JOIN parseires t3 ON t2.fk_parseires = t3.id LEFT JOIN partypes t4 ON t3.fk_partypes=t4.id
              WHERE t2.dttm>'$Fromdttm' AND t2.dttm<='$ToDttm' AND t4.stage='4'";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $akyrotika = $row10[0];
    }
    $rs10->free();
    
 /*
    //--------DEBUG  -------------
    $myDebugData = 'sql10 c  '.$conn->real_escape_string($sql10);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΑΡΑΓΓΕΛΙΕΣ - ΠΑΡΑΣΤΑΤΙΚΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΥΠΟΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();      //DATA
   // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "ΣΥΝΟΛΟ ΠΑΡΑΓΓΕΛΙΩΝ:" ; //Data Lines
    $RepBlockArr[2][0][1] =  $SynoloParaggelion;
    $RepBlockArr[2][1][0] =  "ΑΚΥΡΩΣΕΙΣ ΠΑΡΑΓΓΕΛΙΩΝ:" ; //Data Lines
    $RepBlockArr[2][1][1] =  $AkyroseisParaggelion ;
    $RepBlockArr[2][2][0] =  "ΕΚΔΟΘΕΝΤΑ:" ; //Data Lines
    $RepBlockArr[2][2][1] =  $Ekdothenta ;
    $RepBlockArr[2][3][0] =  "ΑΚΥΡΩΤΙΚΑ:" ; //Data Lines
    $RepBlockArr[2][3][1] =  $akyrotika ;
    
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
      
    
    
    //*********************   EISPRAXEIS  ********************
    $paytypesArray = array();
    $sql20 = "SELECT id,`name`,'0' FROM paytypes WHERE isactive=1";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($paytypesArray, $row20);
    }
    $rs20->free();
    
     
    $paytypesArraySize = sizeof($paytypesArray);
    for ($i=0; $i< $paytypesArraySize; $i++){
        $currPayTypeId = $paytypesArray[$i][0];
        $sql25="SELECT FORMAT(IFNULL(SUM(t1.ammount),'0'),2) FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id WHERE t2.dttm>'$Fromdttm' AND t2.dttm <='$ToDttm' AND  t1.fk_paytypes='$currPayTypeId'";
        
        $rs25 = $conn->query($sql25);
        while ($row25 = $rs25->fetch_array(MYSQLI_NUM)) {
            $paytypesArray[$i][2] =  $row25[0];
        }
        $rs25->free();
        
    }
   
    /*
    //--------DEBUG  -------------
    $myDebugData = 'sql25   '.$conn->real_escape_string($sql25);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΙΣΠΡΑΞΕΙΣ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΥΠΟΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
   // $RepBlockArr[2][0] = array();
    for ($i=0; $i< $paytypesArraySize; $i++){
        $currRecord=array();
        $currRecord[0]= $paytypesArray[$i][1];
        $currRecord[1]= $paytypesArray[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    //*********************   POLISEIS ANA GROUP********************
    
    $GroupSalesArr = array();

    $sql30 = "SELECT  LEFT(t6.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1>0   ,  FORMAT(IFNULL(SUM(t1.qty),'0'),3)    ,  FORMAT(IFNULL(SUM(t1.qty),'0'),0)    ) AS  totqty,
		FORMAT( IFNULL(SUM(t1.price),'0') + IFNULL(SUM(t2.price),'0'),2)  AS TotalV
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id LEFT JOIN itemgroups t6 ON t5.fk_itemgroups=t6.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3)
              GROUP BY t6.id";
    
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($GroupSalesArr, $row30);
    }
    $rs30->free();
    
    /*
    //--------DEBUG  -------------
    $myDebugData = 'sql30   '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $GroupSalesArrSize = sizeof($GroupSalesArr);
    
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $TotalsArr[1] += $GroupSalesArr[$i][1];
        $TotalsArr[2] += $GroupSalesArr[$i][2];
    }
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ GROUP";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'GROUP';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
   // $RepBlockArr[2][0] = array();
   
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $GroupSalesArr[$i][0];
        $currRecord[1]= $GroupSalesArr[$i][1];
        $currRecord[2]= $GroupSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    //*********************   POLISEIS ANA ΚΑΤΗΓΟΡΙΑ ********************
    
    
    $CatSalesArr = array();
    $sql30 = "SELECT  LEFT(t5.`name`,18), 
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		FORMAT(IFNULL(SUM(t1.price),'0') + IFNULL(SUM(t2.price),'0'),2)  AS TotalV 
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id 
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3)
              GROUP BY t5.id";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($CatSalesArr, $row30);
    }
    $rs30->free();
    
    /*
    //--------DEBUG  -------------
    $myDebugData = 'sql30 cat  '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $TotalsArr[1] += $CatSalesArr[$i][1];
        $TotalsArr[2] += $CatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ ΚΑΤΗΓΟΡΙΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΚΑΤΗΓΟΡΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
   // $RepBlockArr[2][0] = array();
   
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $CatSalesArr[$i][0];
        $currRecord[1]= $CatSalesArr[$i][1];
        $currRecord[2]= $CatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    //********************* ΑΝΑ ΣΕΡΒΙΤΟΡΟ ΠΩΛΗΣΕΙΣ ΚΑΙ ΕΙΣΠΡΑΞΕΙΣ ****************************************
    $WaiterSalesArr = array();
    $sql45 = "SELECT  LEFT(t4.`name`,18), FORMAT(  (IFNULL(SUM(t1.price),'0') + IFNULL(SUM(t2.price),'0')),2)  AS  TotalSales, '0' AS TotalPayed , t4.id 
                FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id 
                LEFT JOIN waiters t4 ON t3.fk_waiters=t4.id 
                WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND t4.isactive=1 
                GROUP BY t4.id";
    
    $rs45 = $conn->query($sql45);
    while ($row45 = $rs45->fetch_array(MYSQLI_NUM)) {
        array_push($WaiterSalesArr, $row45);
    }
    $rs45->free();
   
  
    $WaiterSalesArrSize = sizeof($WaiterSalesArr);
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $currWaiterId = $WaiterSalesArr[$i][3];
        $sql47 = "SELECT FORMAT(IFNULL(SUM(t1.ammount),'0'),2) FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id 
                  WHERE t2.fk_waiters='$currWaiterId' AND  t2.dttm>'$Fromdttm' AND t2.dttm<='$ToDttm' ";
        
        
        //--------DEBUG  -------------
        $myDebugData = 'sql47   '.$conn->real_escape_string($sql47);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        
        
        
        $rs47 = $conn->query($sql47);
        while ($row47 = $rs47->fetch_array(MYSQLI_NUM)) {
            $WaiterSalesArr[$i][2] =  $row47[0];
        }
        $rs47->free();
        
        
    }
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";    
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $TotalsArr[1] += $WaiterSalesArr[$i][1];
        $TotalsArr[2] += $WaiterSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΑ ΣΕΡΒΙΤΟΡΟ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΣΕΡΒΙΤΟΡΟΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΠΩΛΗΣΕΙΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΕΙΣΠΡΑΞΕΙΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
   // $RepBlockArr[2][0] = array();
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $WaiterSalesArr[$i][0];
        $currRecord[1]= $WaiterSalesArr[$i][1];
        $currRecord[2]= $WaiterSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    //********************* ΑΝΑ ΩΡΑ ΠΩΛΗΣΕΙΣ ΚΑΙ ΕΙΣΠΡΑΞΕΙΣ ****************************************
    
    $HourSalesArr = array();
    $DateHours = array("0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23");
    for ($i=0; $i< 24; $i++){
        $HourSalesArr[$i] = array();
        $HourSalesArr[$i][0] = $i;
        $sql50 = "SELECT FORMAT( IFNULL(SUM(t1.price),'0')  +IFNULL(SUM(t2.price),'0') ,2) as TotalV  
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND HOUR(t3.dttm)='$i'";
        $rs50 = $conn->query($sql50);
        while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
            $HourSalesArr[$i][1] =  $row50[0];
        }
        $rs50->free();
     
        
        $sql32 = "SELECT FORMAT(IFNULL(SUM(t1.ammount),'0'),2) FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id 
                  WHERE t2.dttm>'$Fromdttm' AND t2.dttm<='$ToDttm' AND HOUR(t2.dttm)='$i'";
        
        
        
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $HourSalesArr[$i][2] =  $row32[0];
        }
        $rs32->free();
        
    }
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $HourSalesArrSize = sizeof($HourSalesArr);
    for ($i=0; $i< $HourSalesArrSize; $i++){
        $TotalsArr[1] += $HourSalesArr[$i][1];
        $TotalsArr[2] += $HourSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΑΛΥΣΗ ΑΝΑ ΩΡΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΩΡΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΠΩΛΗΣΕΙΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΕΙΣΠΡΑΞΕΙΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
   // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $HourSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $HourSalesArr[$i][0];
        $currRecord[1]= $HourSalesArr[$i][1];
        $currRecord[2]= $HourSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    //********************* ΑΠΟΔΟΣΗ ΦΠΑ  ********************
    $VatSalesArr = array();
    $sql40 = "SELECT CONCAT(t1.`name`,' (',t1.vatclass,')') AS vatTitle,  
              FORMAT((IFNULL(SUM(t2.price),'0')-IFNULL(SUM(t2.vatammount),'0')),2) AS FTEO    , 
              FORMAT( IFNULL(SUM(t2.vatammount),'0'),2) AS fpa
              FROM vat t1 LEFT JOIN parlines t2 ON t2.fk_vat=t1.id  LEFT JOIN parastatika t3 ON t2.fk_parastatika = t3.id
                 LEFT JOIN parseires t4 ON t3.fk_parseires=t4.id LEFT JOIN partypes t5 ON t4.fk_partypes=t5.id
                WHERE t1.isactive=1 AND t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t5.stage=2
                GROUP BY t1.id";
    
    $rs40 = $conn->query($sql40);
    while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
        array_push($VatSalesArr, $row40);
    }
    $rs40->free();
    
    /*
    //--------DEBUG  -------------
    $myDebugData = 'sql40   '.$conn->real_escape_string($sql40);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    */
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $VatSalesArrSize = sizeof($VatSalesArr);
    
    for ($i=0; $i< $VatSalesArrSize; $i++){
        $TotalsArr[1] += $VatSalesArr[$i][1];
        $TotalsArr[2] += $VatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΑΛΥΣΗ ΦΠΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΥΠΟΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΦΤΕΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΦΠΑ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    for ($i=0; $i< $VatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $VatSalesArr[$i][0];
        $currRecord[1]= $VatSalesArr[$i][1];
        $currRecord[2]= $VatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    $conn->close();
    echo json_encode($resultArr);
}























if ($ok == 1 && $param == "402_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedDate= $conn->real_escape_string($inParamsArr[2]);
    $askedWaiterId = $conn->real_escape_string($inParamsArr[3]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getTodayBeginDttm($askedDate);
    $ToDttm = getDatePlus24Hours($Fromdttm);
    
    $resultArr = array();
    
    
    $WaiterName = "NONE";
    $sql05 = "SELECT id,`name` FROM waiters WHERE id='$askedWaiterId'";
    $rs05 = $conn->query($sql05);
    while ($row05 = $rs05->fetch_array(MYSQLI_NUM)) {
        $WaiterName =  $row05[1];
    }
    $rs05->free();
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "****  Waiter Report ****" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ;
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[2][2][0] =  "Ημ.Εκτύπωσης:" ; //Data Lines
    $RepBlockArr[2][2][1] =  convertMysqlToHumanDateTime($currDttm) ;
    $RepBlockArr[2][3][0] =  "Σερβιτόρος:" ; //Data Lines
    $RepBlockArr[2][3][1] =  $WaiterName ;
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    //********************* ΑΝΑ ΣΕΡΒΙΤΟΡΟ ΠΩΛΗΣΕΙΣ  ****************************************
    $WaiterSalesArr = array();
   
    $sql10 = "SELECT  CONCAT(t2.`name`,'  (', DATE_FORMAT(t2.dttm, '%H:%i')  ,')' )   AS accNameTime ,
                DATE_FORMAT(t1.dttm, '%H:%i') AS tm,   FORMAT((IFNULL(SUM(t3.price),'0')  +IFNULL(SUM(t4.price) ,'0')),2) AS price 
                FROM   orders t1 LEFT JOIN accounts t2 ON t1.fk_accounts=t2.id   LEFT JOIN orderlines t3 ON t3.fk_orders=t1.id  
                LEFT JOIN con_ol_remarks t4 ON t4.fk_orderlines=t3.id 
                WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t3.stage IN (1,2,3)  AND t1.fk_waiters='$askedWaiterId' 
                GROUP BY t1.id;";
    
    
    

        
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($WaiterSalesArr, $row10);
    }
    $rs10->free();
  
    
  
    $WaiterSalesArrSize = sizeof($WaiterSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1] ="";
    $TotalsArr[2] = 0;
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $TotalsArr[2] += $WaiterSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΣΕΡΒΙΤΟΡΟΥ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΡΑΠ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΩΡΑ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $WaiterSalesArr[$i][0];
        $currRecord[1]= $WaiterSalesArr[$i][1];
        $currRecord[2]= $WaiterSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
  
    
    
    //********************* ΑΝΑ ΣΕΡΒΙΤΟΡΟ ΑΚΥΡΩΣΕΙΣ  ****************************************
    $WaiterSalesArr = array();
  
    
    $sql10 = "SELECT  CONCAT(t2.`name`,'  (', DATE_FORMAT(t2.dttm, '%H:%i')  ,')' )   AS accNameTime ,
                DATE_FORMAT(t1.dttm, '%H:%i') AS tm,   FORMAT((IFNULL(SUM(t3.price),'0')  +IFNULL(SUM(t4.price) ,'0')),2) AS price
                FROM   orders t1 LEFT JOIN accounts t2 ON t1.fk_accounts=t2.id   LEFT JOIN orderlines t3 ON t3.fk_orders=t1.id
                LEFT JOIN con_ol_remarks t4 ON t4.fk_orderlines=t3.id
                WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t3.stage=4  AND t1.fk_waiters='$askedWaiterId'
                GROUP BY t1.id;";
  
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($WaiterSalesArr, $row10);
    }
    $rs10->free();
    
  
   
    
    $WaiterSalesArrSize = sizeof($WaiterSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $TotalsArr[2] += $WaiterSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΚΥΡΩΣΕΙΣ ΣΕΡΒΙΤΟΡΟΥ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΡΑΠ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΩΡΑ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $WaiterSalesArr[$i][0];
        $currRecord[1]= $WaiterSalesArr[$i][1];
        $currRecord[2]= $WaiterSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    //********************* ΑΝΑ ΣΕΡΒΙΤΟΡΟ  ΕΙΣΠΡΑΞΕΙΣ ****************************************
    $WaiterSalesArr = array();
    
    $sql20 = "SELECT CONCAT(t4.`name`, '  (', DATE_FORMAT(t2.dttm, '%H:%i'),')') AS acctm, t3.`name`,  FORMAT(IFNULL((t1.ammount),'0'),2) 
                FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id  LEFT JOIN paytypes t3 ON t1.fk_paytypes=t3.id  
                LEFT JOIN accounts t4 ON t2.fk_accounts=t4.id  
                  WHERE t2.fk_waiters='$askedWaiterId' AND  t2.dttm>'$Fromdttm' AND t2.dttm<='$ToDttm' ";
    

    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($WaiterSalesArr, $row20);
    }
    $rs20->free();
    
    
    $WaiterSalesArrSize = sizeof($WaiterSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $TotalsArr[2] += $WaiterSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΙΣΠΡΑΞΕΙΣ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΡΑΠ-ΩΡΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΤΥΠΟΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $WaiterSalesArr[$i][0];
        $currRecord[1]= $WaiterSalesArr[$i][1];
        $currRecord[2]= $WaiterSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    
    //********************* ΑΝΑ ΤΥΠΟ ΣΥΝΟΛΑ ΕΙΣΠΡΑΞΕΩΝ   ****************************************
    $WaiterSalesArr = array();
    
    $sql30 = "SELECT  t3.`name` ,   FORMAT(IFNULL(SUM(t1.ammount),'0'),2)
                FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id  LEFT JOIN paytypes t3 ON t1.fk_paytypes=t3.id
                  WHERE t2.fk_waiters='$askedWaiterId' AND  t2.dttm>'$Fromdttm' AND t2.dttm<='$ToDttm' 
                  GROUP BY t3.id";
    
     
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($WaiterSalesArr, $row30);
    }
    $rs30->free();
    
    
    $WaiterSalesArrSize = sizeof($WaiterSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $TotalsArr[1] += $WaiterSalesArr[$i][1];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΑ ΤΥΠΟ ΕΙΣΠΡΑΞΗΣ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "1" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΥΠΟΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    for ($i=0; $i< $WaiterSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $WaiterSalesArr[$i][0];
        $currRecord[1]= $WaiterSalesArr[$i][1];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
        
 
    
    //*********************   POLISEIS ANA ΚΑΤΗΓΟΡΙΑ ********************
    
    
    $CatSalesArr = array();
    $sql30 = "SELECT  LEFT(t5.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		FORMAT(IFNULL(SUM(t1.price),'0') + IFNULL(SUM(t2.price),'0'),2)  AS TotalV
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND t3.fk_waiters='$askedWaiterId' 
              GROUP BY t5.id";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($CatSalesArr, $row30);
    }
    $rs30->free();
    
   
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]= 0;
    $TotalsArr[2]="ΣΥΝ";
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $TotalsArr[1] += $CatSalesArr[$i][1];
        $TotalsArr[2] += $CatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ ΚΑΤΗΓΟΡΙΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΚΑΤΗΓΟΡΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $CatSalesArr[$i][0];
        $currRecord[1]= $CatSalesArr[$i][1];
        $currRecord[2]= $CatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    //********************* ΑΝΑ ΩΡΑ ΠΩΛΗΣΕΙΣ ΚΑΙ ΕΙΣΠΡΑΞΕΙΣ ****************************************
    
    $HourSalesArr = array();
    $DateHours = array("0","1","2","3","4","5","6","7","8","9","10","11","12","13","14","15","16","17","18","19","20","21","22","23");
    for ($i=0; $i< 24; $i++){
        $HourSalesArr[$i] = array();
        $HourSalesArr[$i][0] = $i;
        $sql50 = "SELECT FORMAT( IFNULL(SUM(t1.price),'0')  +IFNULL(SUM(t2.price),'0') ,2) as TotalV
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3) AND HOUR(t3.dttm)='$i'  AND t3.fk_waiters='$askedWaiterId' ";
        $rs50 = $conn->query($sql50);
        while ($row50 = $rs50->fetch_array(MYSQLI_NUM)) {
            $HourSalesArr[$i][1] =  $row50[0];
        }
        $rs50->free();
        
        //--------DEBUG  -------------
        $myDebugData = 'sql50   '.$conn->real_escape_string($sql50);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        
        
        $sql32 = "SELECT FORMAT(IFNULL(SUM(t1.ammount),'0'),2) FROM paymentlines t1 LEFT JOIN payments t2 ON t1.fk_payments=t2.id
                  WHERE t2.dttm>'$Fromdttm' AND t2.dttm<='$ToDttm' AND HOUR(t2.dttm)='$i'  AND t2.fk_waiters='$askedWaiterId'";
        
        //--------DEBUG  -------------
        $myDebugData = 'sql32   '.$conn->real_escape_string($sql32);
        $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
        $conn->query($mydebugsql);
        
        
        $rs32 = $conn->query($sql32);
        while ($row32 = $rs32->fetch_array(MYSQLI_NUM)) {
            $HourSalesArr[$i][2] =  $row32[0];
        }
        $rs32->free();
        
    }
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $HourSalesArrSize = sizeof($HourSalesArr);
    for ($i=0; $i< $HourSalesArrSize; $i++){
        $TotalsArr[1] += $HourSalesArr[$i][1];
        $TotalsArr[2] += $HourSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΑΛΥΣΗ ΑΝΑ ΩΡΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΩΡΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΠΩΛΗΣΕΙΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΕΙΣΠΡΑΞΕΙΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $HourSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $HourSalesArr[$i][0];
        $currRecord[1]= $HourSalesArr[$i][1];
        $currRecord[2]= $HourSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    $conn->close();
    echo json_encode($resultArr);
}


















if ($ok == 1 && $param == "404_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedDate= $conn->real_escape_string($inParamsArr[2]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getTodayBeginDttm($askedDate);
    $ToDttm = getDatePlus24Hours($Fromdttm);
    
    $resultArr = array();
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΟΙΚΤΑ ΤΡΑΠ.- ΕΚΔΟΘ.ΠΑΡΑΣΤ" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ;
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[2][2][0] =  "Ημ.Εκτύπωσης:" ; //Data Lines
    $RepBlockArr[2][2][1] =  convertMysqlToHumanDateTime($currDttm) ;
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    //********************* ANOIXTA TRAPEZIA  ****************************************
    $BlockSalesArr = array();
    
    $sql10 = "SELECT LEFT(t2.`name`,18)   AS accNameTime ,
                DATE_FORMAT(t2.dttm, '%H:%i') AS tm,   
                FORMAT((IFNULL(SUM(t3.price),'0')  +IFNULL(SUM(t4.price) ,'0')),2) AS price
                FROM   accounts t2 LEFT JOIN orders t1 ON t1.fk_accounts=t2.id   LEFT JOIN orderlines t3 ON t3.fk_orders=t1.id
                LEFT JOIN con_ol_remarks t4 ON t4.fk_orderlines=t3.id
                WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t3.stage IN (1,2)  
                GROUP BY t2.id;";
    
    
    /*
    $sql10 = "SELECT  CONCAT(t2.`name`,'  (', DATE_FORMAT(t2.dttm, '%H:%i')  ,')' )   AS accNameTime ,
                DATE_FORMAT(t1.dttm, '%H:%i') AS tm,   FORMAT((IFNULL(SUM(t3.price),'0')  +IFNULL(SUM(t4.price) ,'0')),2) AS price
                FROM   orders t1 LEFT JOIN accounts t2 ON t1.fk_accounts=t2.id   LEFT JOIN orderlines t3 ON t3.fk_orders=t1.id
                LEFT JOIN con_ol_remarks t4 ON t4.fk_orderlines=t3.id
                WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm' AND t3.stage IN (1,2,3)  AND t1.fk_waiters='$askedWaiterId'
                GROUP BY t1.id;";
    */
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($BlockSalesArr, $row10);
    }
    $rs10->free();
    
    
    
    $BlockSalesArrSize = sizeof($BlockSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1] ="";
    $TotalsArr[2] = 0;
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $TotalsArr[2] += $BlockSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΟΙΚΤΑ ΤΡΑΠΕΖΙΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΡΑΠ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΕΝΑΡΞΗ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $BlockSalesArr[$i][0];
        $currRecord[1]= $BlockSalesArr[$i][1];
        $currRecord[2]= $BlockSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
       
    
    //********************* ΕΚΔΟΘΕΝΤΑ ΠΑΡΑΣΤΑΤΙΚΑ  ****************************************
    $BlockSalesArr = array();
    
    $sql20="SELECT CONCAT(t1.`shortname`,' (',t1.seirastr,')') AS parko,  
        	CONCAT(IFNULL(MIN(t3.parnum),'_'),'-' ,IFNULL(MAX(t3.parnum), '_')) AS fromto, 
        	FORMAT((IFNULL(SUM(t4.price),'0')*t2.salesjournal),2)  AS ptotal
            FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id LEFT JOIN parastatika t3 ON t3.fk_parseires=t1.id LEFT JOIN parlines t4 ON t4.fk_parastatika=t3.id 
            WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' 
            GROUP BY t1.id";
    
    
    
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($BlockSalesArr, $row20);
    }
    $rs20->free();
    
    
    
    
    $BlockSalesArrSize = sizeof($BlockSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $TotalsArr[2] += $BlockSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΚΔΟΘΕΝΤΑ ΠΑΡΑΣΤΑΤΙΚΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΠΑΡΑΣΤ-ΣΕΙΡΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΑΠΟ-ΕΩΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $BlockSalesArr[$i][0];
        $currRecord[1]= $BlockSalesArr[$i][1];
        $currRecord[2]= $BlockSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    $conn->close();
    echo json_encode($resultArr);
}


















if ($ok == 1 && $param == "410_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[2]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getTodayBeginDttm($askedFromDate);
    $ToDttmGiven = getTodayBeginDttm($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttmGiven);
    
    $resultArr = array();
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΛΟΓΙΣΤΙΚΗ ΚΑΤΑΣΤΑΣΗ" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ;
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[2][2][0] =  "Ημ.Εκτύπωσης:" ; //Data Lines
    $RepBlockArr[2][2][1] =  convertMysqlToHumanDateTime($currDttm) ;
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    //********************* ΕΚΔΟΘΕΝΤΑ ΠΑΡΑΣΤΑΤΙΚΑ  ΠΕΡΙΟΔΟΥ ****************************************
    $BlockSalesArr = array();
    
    $sql20="SELECT CONCAT(t1.`shortname`,' (',t1.seirastr,')') AS parko,
        	CONCAT(IFNULL(MIN(t3.parnum),'_'),'-' ,IFNULL(MAX(t3.parnum), '_')) AS fromto,
        	FORMAT((IFNULL(SUM(t4.price),'0')*t2.salesjournal),2)  AS ptotal
            FROM parseires t1 LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id LEFT JOIN parastatika t3 ON t3.fk_parseires=t1.id LEFT JOIN parlines t4 ON t4.fk_parastatika=t3.id
            WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm'
            GROUP BY t1.id";
    
       
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($BlockSalesArr, $row20);
    }
    $rs20->free();
    
      
    $BlockSalesArrSize = sizeof($BlockSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $TotalsArr[2] += $BlockSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΚΔΟΘ.ΠΑΡΑΣΤΑΤΙΚΑ ΠΕΡΙΟΔΟΥ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΠΑΡΑΣΤ-ΣΕΙΡΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΑΠΟ-ΕΩΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $BlockSalesArr[$i][0];
        $currRecord[1]= $BlockSalesArr[$i][1];
        $currRecord[2]= $BlockSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    //********************* ΕΚΔΟΘΕΝΤΑ ΠΑΡΑΣΤΑΤΙΚΑ  ΑΝΑ ΗΜΕΡΑ ****************************************
    $BlockSalesArr = array();
    
    $sql20="SELECT   DATE(t3.dttm),  CONCAT(t1.`shortname`,' (',t1.seirastr,')') AS parko,
            CONCAT(IFNULL(MIN(t3.parnum),'_'),'-' ,IFNULL(MAX(t3.parnum), '_')) AS fromto,
            FORMAT((IFNULL(SUM(t4.price),'0')*t2.salesjournal),2)  AS ptotal
            FROM parastatika t3 LEFT JOIN  parlines t4 ON t4.fk_parastatika=t3.id  LEFT JOIN parseires t1  ON t3.fk_parseires=t1.id LEFT JOIN partypes t2 ON t1.fk_partypes=t2.id 
            WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm'
            GROUP BY DATE(t3.dttm),t1.id";

    //--------DEBUG  -------------
    $myDebugData = 'sql20 Α  '.$conn->real_escape_string($sql20);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        $RowArr =array();
        $RowArr[0] = $row20[0]." ".$row20[1];
        $RowArr[1] = $row20[2];
        $RowArr[2] = $row20[3];
        array_push($BlockSalesArr, $RowArr);
    }
    $rs20->free();
    
    
    
    
    
    $BlockSalesArrSize = sizeof($BlockSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $TotalsArr[2] += $BlockSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΚΔ.ΠΑΡΑΣΤΑΤΙΚΑ ANA ΗΜΕΡΟΜΗΝΙΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΗΜ-ΠΑΡ-ΣΕΙΡΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΑΠΟ-ΕΩΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $BlockSalesArr[$i][0];
        $currRecord[1]= $BlockSalesArr[$i][1];
        $currRecord[2]= $BlockSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    //*********************   EISPRAXEIS  PERIODOY  ********************
    $BlockSalesArr = array();
    $sql30 = "SELECT   t1.`name` , FORMAT(IFNULL(SUM(t2.ammount),'0'),2) AS tot 
                FROM  paytypes t1 LEFT JOIN paymentlines t2 ON t2.fk_paytypes=t1.id LEFT JOIN payments t3 ON t2.fk_payments= t3.id 
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm'
              GROUP BY t1.id "; 
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($BlockSalesArr, $row30);
    }
    $rs30->free();
    
    
    //--------DEBUG  -------------
    $myDebugData = 'sql30   '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    
    $BlockSalesArrSize = sizeof($BlockSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $TotalsArr[1] += $BlockSalesArr[$i][1];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΙΣΠΡΑΞΕΙΣ ΠΕΡΙΟΔΟΥ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΥΠΟΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $BlockSalesArr[$i][0];
        $currRecord[1]= $BlockSalesArr[$i][1];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
  
    
    
    
    
    
    //*********************   EISPRAXEIS  ανα ημερα ********************
    $BlockSalesArr = array();
    $sql30 = "SELECT  DATE(t1.dttm) AS dt ,    t3.`name` ,  FORMAT(IFNULL(SUM(t2.ammount),'0'),2) AS tot 
              FROM payments t1 LEFT JOIN paymentlines t2 ON t2.fk_payments=t1.id LEFT JOIN paytypes t3 ON t2.fk_paytypes=t3.id 
              WHERE t1.dttm>'$Fromdttm' AND t1.dttm<='$ToDttm'
              GROUP BY DT, t3.id ";
   
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($BlockSalesArr, $row30);
    }
    $rs30->free();
    
    
    //--------DEBUG  -------------
    $myDebugData = 'sql30   '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    
           
    $BlockSalesArrSize = sizeof($BlockSalesArr);
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]="";
    $TotalsArr[2]=0;
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $TotalsArr[2] += $BlockSalesArr[$i][2];
    }
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΙΣΠΡΑΞΕΙΣ ΑΝΑ ΗΜEΡΟΜΗΝΙΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΗΜΕΡΟΜΗΝΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΤΥΠΟΣ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $BlockSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $BlockSalesArr[$i][0];
        $currRecord[1]= $BlockSalesArr[$i][1];
        $currRecord[2]= $BlockSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΕΙΣΠΡΑΞΕΙΣ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΥΠΟΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    for ($i=0; $i< $paytypesArraySize; $i++){
        $currRecord=array();
        $currRecord[0]= $paytypesArray[$i][1];
        $currRecord[1]= $paytypesArray[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    
    
    
    
    //*********************   POLISEIS ANA GROUP********************
    
    $GroupSalesArr = array();
    $sql30 = "SELECT  LEFT(t6.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1>0   ,  FORMAT(IFNULL(SUM(t1.qty),'0'),3)    ,  FORMAT(IFNULL(SUM(t1.qty),'0'),0)    ) AS  totqty,
		FORMAT( IFNULL(SUM(t1.price),'0') + IFNULL(SUM(t2.price),'0'),2)  AS TotalV
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id LEFT JOIN itemgroups t6 ON t5.fk_itemgroups=t6.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (2,3)
              GROUP BY t6.id";
   
    
    //--------DEBUG  -------------
    $myDebugData = 'sql30   '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($GroupSalesArr, $row30);
    }
    $rs30->free();
    
    
   
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $GroupSalesArrSize = sizeof($GroupSalesArr);
    
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $TotalsArr[1] += $GroupSalesArr[$i][1];
        $TotalsArr[2] += $GroupSalesArr[$i][2];
    }
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ GROUP";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'GROUP';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $GroupSalesArr[$i][0];
        $currRecord[1]= $GroupSalesArr[$i][1];
        $currRecord[2]= $GroupSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    //********************* ΑΠΟΔΟΣΗ ΦΠΑ  ********************
    $VatSalesArr = array();
    $sql40 = "SELECT CONCAT(t1.`name`,' (',t1.vatclass,')') AS vatTitle,
              FORMAT((IFNULL(SUM(t2.price),'0')-IFNULL(SUM(t2.vatammount),'0')),2) AS FTEO    ,
              FORMAT( IFNULL(SUM(t2.vatammount),'0'),2) AS fpa
              FROM vat t1 LEFT JOIN parlines t2 ON t2.fk_vat=t1.id  LEFT JOIN parastatika t3 ON t2.fk_parastatika = t3.id
                 LEFT JOIN parseires t4 ON t3.fk_parseires=t4.id LEFT JOIN partypes t5 ON t4.fk_partypes=t5.id
                WHERE t1.isactive=1 AND t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t5.stage=2
                GROUP BY t1.id";
    
    $rs40 = $conn->query($sql40);
    while ($row40 = $rs40->fetch_array(MYSQLI_NUM)) {
        array_push($VatSalesArr, $row40);
    }
    $rs40->free();
    
    
    //--------DEBUG  -------------
    $myDebugData = 'sql40   '.$conn->real_escape_string($sql40);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $VatSalesArrSize = sizeof($VatSalesArr);
    
    for ($i=0; $i< $VatSalesArrSize; $i++){
        $TotalsArr[1] += $VatSalesArr[$i][1];
        $TotalsArr[2] += $VatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΑΝΑΛΥΣΗ ΦΠΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΤΥΠΟΣ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'ΦΤΕΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΦΠΑ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    for ($i=0; $i< $VatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $VatSalesArr[$i][0];
        $currRecord[1]= $VatSalesArr[$i][1];
        $currRecord[2]= $VatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    $conn->close();
    echo json_encode($resultArr);
}









if ($ok == 1 && $param == "420_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    //$postFilter = $inParamsArr[1];
    //if($postFilter==""){$postFilter="%";}
    $stageFLT = $conn->real_escape_string($inParamsArr[2]);
    $askedDate= $conn->real_escape_string($inParamsArr[3]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getTodayBeginDttm($askedDate);
    $ToDttm = getDatePlus24Hours($Fromdttm);
    
    
    if($stageFLT==""){$stageFLT="2";}
    
    $TodayBeginDttm = getTodayBeginDttm();
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    
    $sql10 = "SELECT t1.id,t1.dttm,t1.shortname,t1.relevant,t1.cust_name,t1.tblname, t1.waitername, '0',' ',' '
                FROM parastatika t1 LEFT JOIN parseires t2 ON t1.fk_parseires=t2.id LEFT JOIN partypes t3 ON t2.fk_partypes=t3.id
                WHERE t1.dttm>'$Fromdttm' AND  t1.dttm<='$ToDttm'  AND t3.stage LIKE '$stageFLT'  ORDER BY t1.dttm DESC";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $row10[10]=array();
        array_push(($resultArr), $row10);
    }
    $rs10->free();
    
    
    $currTotal=0;
    
    
    $resultArrSize = sizeof($resultArr);
    for ($t=0; $t< $resultArrSize; $t++){
        $curParId = $resultArr[$t][0];
        $currTotal=0;
        //$ParLinesArr= array();
        $sql20 = "SELECT id,itemname,qty,price,isextra,fk_orderlines FROM parlines WHERE fk_parastatika='$curParId'";
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            array_push(($resultArr[$t][10]), $row20);
            $currTotal += $row20[3];
        }
        $rs20->free();
        
        $resultArr[$t][7] = $currTotal;
        
        
    } // end for t
    
    
    
    //$resultArr[0] = $sql10;
    
    $conn->close();
    echo json_encode($resultArr);
}









if ($ok == 1 && $param == "422_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $postFilter = $inParamsArr[1];
    if($postFilter==""){$postFilter="%";}
    $stageFLT = $conn->real_escape_string($inParamsArr[2]);
    $askedDate= $conn->real_escape_string($inParamsArr[3]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getTodayBeginDttm($askedDate);
    $ToDttm = getDatePlus24Hours($Fromdttm);
    
    
    if($stageFLT==""){$stageFLT="2";}
    
    $TodayBeginDttm = getTodayBeginDttm();
    
    $resultArr =  array();
    
       
    $sql10="SELECT t1.id,t1.dttm,'ΠΑΡΑΓΓΕΛΙΑ','_','ΠΕΛ',t2.`name`,t3.`name`,'0',' ',' '     
            FROM orders t1 LEFT JOIN accounts t2 on t1.fk_accounts=t2.id LEFT JOIN waiters t3 ON t1.fk_waiters=t3.id  
            WHERE   t1.dttm>'$Fromdttm' AND  t1.dttm<='$ToDttm'  ORDER BY t1.dttm DESC ";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        $row10[10]=array();
        array_push(($resultArr), $row10);
    }
    $rs10->free();
    
    
    $currTotal=0;
    
    
    $resultArrSize = sizeof($resultArr);
    for ($t=0; $t< $resultArrSize; $t++){
        $curOrdId = $resultArr[$t][0];
        $currTotal=0;
       
        $OrdLinesArr= array();
        $sql20  = "SELECT t1.id,t2.`name`,t1.qty,t1.price,'0',t1.id  FROM orderlines t1 LEFT JOIN items t2 ON t1.fk_items=t2.id WHERE t1.fk_orders='$curOrdId'";  
        $rs20 = $conn->query($sql20);
        while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
            //array_push(($resultArr[$t][10]), $row20);
            array_push($OrdLinesArr, $row20);
            $currTotal += $row20[3];
           
        }
        $rs20->free();
        
        
        
        $currOLid = "-1";
        $OrdLinesArrSize = sizeof($OrdLinesArr);
        for ($ol=0; $ol< $OrdLinesArrSize; $ol++){
            $currOLid = $OrdLinesArr[$ol][0];
            $currRemDescr = " (";
            $sql22 = "SELECT id,qty,price, `name` FROM con_ol_remarks WHERE fk_orderlines='$currOLid'";
            $rs22 = $conn->query($sql22);
            while ($row22 = $rs22->fetch_array(MYSQLI_NUM)) {
                $currRemDescr.= $row22[3].",";
                $currTotal += $row22[2];
                $OrdLinesArr[$ol][3] +=  $row22[2];   
            }
            $currRemDescr.=")";
            
            if(strlen($currRemDescr)>4){$OrdLinesArr[$ol][1].=$currRemDescr;}
            
        }
        
        
        $resultArr[$t][10] = $OrdLinesArr;
       
        $resultArr[$t][7] = $currTotal;
        
        
    } // end for t
    
    
    
    //$resultArr[0] = $sql10;
    
    $conn->close();
    
    //$resultArr = array();
    //$resultArr[0] = $sql10;
    //$resultArr[1] = $sql20;
   //$resultArr[2] = $sql22;
    
    
    echo json_encode($resultArr);
}





















if ($ok == 1 && $param == "440_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $USER_ID= $conn->real_escape_string($inParamsArr[1]);
    $askedFromDate= $conn->real_escape_string($inParamsArr[2]);
    $askedToDate= $conn->real_escape_string($inParamsArr[2]);
    
    $currDttm = getCurrentMysqlDateTime();
    
    $Fromdttm = getTodayBeginDttm($askedFromDate);
    $ToDttmGiven = getTodayBeginDttm($askedToDate);
    $ToDttm = getDatePlus24Hours($ToDttmGiven);
    
    $resultArr = array();
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "* ΣΤΑΤΙΣΤΙΚΑ ΕΙΔΩΝ  *" ;   //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "0" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "0" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = '';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = '';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    $RepBlockArr[2][0][0] =  "Από:" ; //Data Lines
    $RepBlockArr[2][0][1] =  convertMysqlToHumanDateTime($Fromdttm) ;
    $RepBlockArr[2][1][0] =  "Έως:" ; //Data Lines
    $RepBlockArr[2][1][1] =  convertMysqlToHumanDateTime($ToDttm) ;
    $RepBlockArr[2][2][0] =  "Ημ.Εκτύπωσης:" ; //Data Lines
    $RepBlockArr[2][2][1] =  convertMysqlToHumanDateTime($currDttm) ;
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3][0] = "0";
    $RepBlockArr[3][1] = "0";
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    //*********************   POLISEIS ANA GROUP********************
    
    $GroupSalesArr = array();
   
    $sql30 = "SELECT  LEFT(t6.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1>0   ,  FORMAT(IFNULL(SUM(t1.qty),'0'),3)    ,  FORMAT(IFNULL(SUM(t1.qty),'0'),0)    ) AS  totqty,
		FORMAT( IFNULL(SUM(t1.price),'0') + IFNULL(SUM(t2.price),'0'),2)  AS TotalV
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id LEFT JOIN itemgroups t6 ON t5.fk_itemgroups=t6.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3)
              GROUP BY t6.id";
    
    
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($GroupSalesArr, $row30);
    }
    $rs30->free();
    
    
    //--------DEBUG  -------------
    $myDebugData = 'sql30   '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $GroupSalesArrSize = sizeof($GroupSalesArr);
    
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $TotalsArr[1] += $GroupSalesArr[$i][1];
        $TotalsArr[2] += $GroupSalesArr[$i][2];
    }
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ GROUP";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'GROUP';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $GroupSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $GroupSalesArr[$i][0];
        $currRecord[1]= $GroupSalesArr[$i][1];
        $currRecord[2]= $GroupSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] = $TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    //*********************   POLISEIS ANA ΚΑΤΗΓΟΡΙΑ ********************
    
    
    $CatSalesArr = array();
    $sql30 = "SELECT  LEFT(t5.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		FORMAT(IFNULL(SUM(t1.price),'0') + IFNULL(SUM(t2.price),'0'),2)  AS TotalV
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3)
              GROUP BY t5.id ORDER BY TotalV DESC";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($CatSalesArr, $row30);
    }
    $rs30->free();
    
    
    //--------DEBUG  -------------
    $myDebugData = 'sql30 cat  '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $TotalsArr[1] += $CatSalesArr[$i][1];
        $TotalsArr[2] += $CatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ ΚΑΤΗΓΟΡΙΑ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΚΑΤΗΓΟΡΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $CatSalesArr[$i][0];
        $currRecord[1]= $CatSalesArr[$i][1];
        $currRecord[2]= $CatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] =$TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    //*********************   POLISEIS ANA ΕΙΔΟΣ ********************
    
    
    $CatSalesArr = array();
    $sql30 = "SELECT  LEFT(t4.`name`,18),
        IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
		FORMAT(IFNULL(SUM(t1.price),'0') + IFNULL(SUM(t2.price),'0'),2)  AS TotalV
              FROM orderlines t1 LEFT JOIN con_ol_remarks t2 ON t2.fk_orderlines=t1.id LEFT JOIN orders t3 ON t1.fk_orders=t3.id
              LEFT JOIN items t4 ON t1.fk_items=t4.id LEFT JOIN  itemcats t5 ON t4.fk_itemcats=t5.id
              WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t1.stage IN (1,2,3)
              GROUP BY t4.id ORDER BY TotalV DESC";
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($CatSalesArr, $row30);
    }
    $rs30->free();
    
    
    //--------DEBUG  -------------
    $myDebugData = 'sql30 cat  '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $TotalsArr[1] += $CatSalesArr[$i][1];
        $TotalsArr[2] += $CatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ ΕΙΔΟΣ";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'ΚΑΤΗΓΟΡΙΑ';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $CatSalesArr[$i][0];
        $currRecord[1]= $CatSalesArr[$i][1];
        $currRecord[2]= $CatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] =$TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    //*********************   POLISEIS ANA REMARK  ********************
    
    
    $CatSalesArr = array();
    $sql30 = "SELECT  LEFT(t1.`name`,18),  IF( IFNULL(SUM(t1.qty),'0') MOD 1 >0   , FORMAT(IFNULL(SUM(t1.qty),'0'),3)    , FORMAT(IFNULL(SUM(t1.qty),'0'),0)  ) AS totQty,
                FORMAT(IFNULL(SUM(t1.price),'0'),2) AS TotalV
              FROM con_ol_remarks t1 LEFT JOIN orderlines t2 ON t1.fk_orderlines=t2.id LEFT JOIN orders t3 ON t2.fk_orders=t3.id 
               WHERE t3.dttm>'$Fromdttm' AND t3.dttm<='$ToDttm' AND t2.stage IN (1,2,3) 
                GROUP BY t1.`name` ORDER BY TotalV DESC";
 
    $rs30 = $conn->query($sql30);
    while ($row30 = $rs30->fetch_array(MYSQLI_NUM)) {
        array_push($CatSalesArr, $row30);
    }
    $rs30->free();
    
    
    //--------DEBUG  -------------
    $myDebugData = 'sql30 cat  '.$conn->real_escape_string($sql30);
    $mydebugsql = "INSERT INTO `temp` (data) values ('$myDebugData')";
    $conn->query($mydebugsql);
    
    
    
    $TotalsArr=array();
    $TotalsArr[0]="ΣΥΝ";
    $TotalsArr[1]=0;
    $TotalsArr[2]=0;
    
    $CatSalesArrSize = sizeof($CatSalesArr);
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $TotalsArr[1] += $CatSalesArr[$i][1];
        $TotalsArr[2] += $CatSalesArr[$i][2];
    }
    
    
    
    $RepBlockArr = array();
    $RepBlockArr[0] = array();
    $RepBlockArr[0][0] = "ΠΩΛΗΣΕΙΣ ΑΝΑ REMARK-EXTRA";    //TITLE
    $RepBlockArr[0][1] = "1" ;                     //PRINT TITLE TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][2] = "1" ;                     //PRINT COLUMN TITLES    TYPE 1 TITLE TYPE 2 DATA
    $RepBlockArr[0][3] = "2" ;                     //PRINT TOTALS
    $RepBlockArr[1] = array();
    $RepBlockArr[1][0] = 'REMARK';   //COLUMN 0 NO TITLE
    $RepBlockArr[1][1] = 'TEM';   //COLUMN 1 NO TITLE
    $RepBlockArr[1][2] = 'ΠΟΣΟ';   //COLUMN 1 NO TITLE
    $RepBlockArr[2] = array();
    // $RepBlockArr[2][0] = array();
    
    for ($i=0; $i< $CatSalesArrSize; $i++){
        $currRecord=array();
        $currRecord[0]= $CatSalesArr[$i][0];
        $currRecord[1]= $CatSalesArr[$i][1];
        $currRecord[2]= $CatSalesArr[$i][2];
        array_push( $RepBlockArr[2], $currRecord);
    }
    $RepBlockArr[3] = array();      //TOTALS
    $RepBlockArr[3] =$TotalsArr;
    //array_push($RepBlockArr[3], $TotalsArr);
    array_push($resultArr, $RepBlockArr);
    
    
    
    
    
    
    
    
    $conn->close();
    echo json_encode($resultArr);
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










if ($ok == 1 && $param == "902_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,uname,pswd,ulevel, wId,wName,pgId, pgName, isactive, groupfilter FROM view_users WHERE id>1 ORDER BY `id`;";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}




if ($ok == 1 && $param == "902_10"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
   // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM waiters WHERE  isactive=1 AND id>1 ORDER BY `id`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
   
    $conn->close();   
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
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    
    $sql10="SELECT id,`name` FROM pargroups WHERE  isactive=1 ORDER BY `id`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}














if ($ok == 1 && $param == "910_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,ip,`port`,isactive FROM printers WHERE id>1 ORDER BY `id`;";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}





/*
if ($ok == 1 && $param == "914_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $parreiraFLT= $inParamsArr[1];
    $postFLT = $inParamsArr[2];
    $printerFLT= $inParamsArr[3];
    if($parreiraFLT==""){$parreiraFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,psName,postName,prName FROM view_parastprinters WHERE psId LIKE '$parreiraFLT' AND postId LIKE '$postFLT' AND prId LIKE '$printerFLT' ORDER BY psId,postId,prId;";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}
*/


/*

if ($ok == 1 && $param == "914_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    
    $parreiraFLT  = $conn->real_escape_string($inParamsArr[1]);
    $postFLT = $conn->real_escape_string($inParamsArr[2]);
    $printerFLT = $conn->real_escape_string($inParamsArr[3]);
    
    if($parreiraFLT==""){$parreiraFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr1 =  array();
    $sql10="SELECT id,psName,postName,prName,'_' FROM view_parastprinters WHERE psId LIKE '$parreiraFLT' AND postId LIKE '$postFLT' AND prId LIKE '$printerFLT' ORDER BY psId,postId,prId;";
    
    //$resultArr[0] =  $conn->real_escape_string($sql10);
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr1, $row10);
    }
    $rs10->free();
    
    $conn->close();
    
   // echo json_encode($resultArr1);
    $debugTxt = print_r($resultArr1);
    //echo  $debugTxt;
}

*/




















if ($ok == 1 && $param == "912_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $parGroupFLT= $inParamsArr[1];
    $parCatFLT= $inParamsArr[2];
    $parItemFLT= $inParamsArr[3];
    $postFLT = $inParamsArr[4];
    $printerFLT= $inParamsArr[5];
    if($parGroupFLT==""){$parGroupFLT="%";}
    if($parCatFLT==""){$parCatFLT="%";}
    if($parItemFLT==""){$parItemFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,gName,catName,itemName,postName,prName FROM view_kitchenprinters 
            WHERE gId LIKE '$parGroupFLT' AND catId LIKE '$parCatFLT' AND itemId LIKE '$parItemFLT' AND postId LIKE '$postFLT' AND prId LIKE '$printerFLT'
            ORDER BY gId,catId,itemId,postId,prId  LIMIT 1000;";
    
 
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    
    //$resultArr[0] = $sql10;
    $conn->close();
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
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM itemgroups WHERE  isactive=1 AND id>1 ORDER BY `id`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}





if ($ok == 1 && $param == "912_20"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $parGroupFLT= $inParamsArr[1];
    if($parGroupFLT==""){$parGroupFLT="%";}
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM itemcats WHERE  isactive=1 AND id>1 AND fk_itemgroups LIKE '$parGroupFLT' ORDER BY reppr,fk_itemgroups,`id`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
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
    
    
    $ArrSize = sizeof($inParamsArr);
    for ($i=0; $i< $ArrSize; $i++){
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    
    $parGroupFLT= $inParamsArr[1];
    if($parGroupFLT==""){$parGroupFLT="%";}
    
    $parCatFLT= $inParamsArr[2];
    if($parCatFLT==""){$parCatFLT="%";}
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT  t1.id,t1.`name` 
            FROM items t1 LEFT JOIN itemcats t2 ON t1.fk_itemcats = t2.id LEFT JOIN itemgroups t3 ON t2.fk_itemgroups=t3.id 
            WHERE t3.id LIKE '$parGroupFLT' AND t2.id LIKE '$parCatFLT' AND t1.isactive=1 AND t2.isactive=1 AND t3.isactive=1 AND t1.id>1 
            ORDER BY t3.id,t2.id,t1.`name`,t1.id";    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}













if ($ok == 1 && $param == "914_00"){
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
        $inParamsArr[$i]= $conn->real_escape_string($inParamsArr[$i]);
    }
    
    $parreiraFLT= $inParamsArr[1];
    $postFLT = $inParamsArr[2];
    $printerFLT= $inParamsArr[3];
    if($parreiraFLT==""){$parreiraFLT="%";}
    if($postFLT==""){$postFLT="%";}
    if($printerFLT==""){$printerFLT="%";}
    
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,psName,postName,prName FROM view_parastprinters WHERE psId LIKE '$parreiraFLT' AND postId LIKE '$postFLT' AND prId LIKE '$printerFLT' ORDER BY psId,postId,prId;";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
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
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM parseires WHERE  isactive=1 ORDER BY `id`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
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
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM printers WHERE  isactive=1 AND id>1 ORDER BY `id`;";
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}









if ($ok == 1 && $param == "920_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,isdelivery,istakeaway,isactive, reppr,pgId, pgName FROM view_posts WHERE id>0 ORDER BY reppr,`id`;";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}









if ($ok == 1 && $param == "922_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,isactive,xpos,ypos,icon,pId,pName FROM view_tables WHERE id>3 ORDER BY `id`;";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
    echo json_encode($resultArr);
}






if ($ok == 1 && $param == "924_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $resultArr[0] =  array();
    $resultArr[1] =  array();
    
    $sql10="SELECT min(xpos),max(xpos),min(ypos),max(ypos) FROM view_tables WHERE id>1 AND isactive=1 AND xpos>0 AND ypos>0";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr[0], $row10);
    }
    $rs10->free();
    
    $sql20="SELECT id,`name`,`icon`,xpos,ypos,pName FROM view_tables WHERE id>1 AND isactive=1 ORDER BY `name`+1,`name`";
    $rs20 = $conn->query($sql20);
    while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr[1], $row20);
    }
    $rs20->free();
    
    $conn->close();
    echo json_encode($resultArr);
}












if ($ok == 1 && $param == "930_00"){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name`,uname,pswd,erpcode,isactive, pId, pName, tomobiles  FROM view_waiters WHERE id>1 ORDER BY `id`;";
    
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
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
    
    $inPostFLT= $conn->real_escape_string($inParamsArr[1]);
    if($inPostFLT==""){$inPostFLT="ALL";}
    
    // $currDttm = getCurrentMysqlDateTime();
    $resultArr =  array();
    $sql10="SELECT id,`name` FROM posts WHERE  isactive=1 ORDER BY `id`;";
    if($inPostFLT=="INSIDE"){   $sql10="SELECT id,`name` FROM posts WHERE  isactive=1  AND isdelivery=0 AND istakeaway=0 ORDER BY `id`;"; }
    $rs10 = $conn->query($sql10);
    while ($row10 = $rs10->fetch_array(MYSQLI_NUM)) {
        array_push($resultArr, $row10);
    }
    $rs10->free();
    
    $conn->close();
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