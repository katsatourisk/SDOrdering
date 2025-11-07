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

$G_phone = $_GET['number'];
$P_phone= $_POST['number'];

$DB_ARRAY = getGlobalDbSettings();
$DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
$conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
if ($conn->connect_error) {
    trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
}
$sql1 = "SET NAMES 'utf8'";
$conn->query($sql1);

$G_phone = $conn->real_escape_string($G_phone);
$P_phone = $conn->real_escape_string($P_phone);


//$DebugStr = "G_phone:".$G_phone."          P_phone".$P_phone."        [END]";
//$sql10="INSERT INTO `temp` (`data`) VALUES ('$DebugStr')";
//echo  "<TestDataDetails>  <![CDATA[sql10 $sql10]]> </TestDataDetails>";
//$conn->query($sql10);
//$newItemsId =  $conn->insert_id;


$CurrDTTM = getCurrentMysqlDateTime();
$sql10="INSERT INTO `rings` (dttm,fk_mobdevices,caller,ispicked) VALUES ('$CurrDTTM','1','$G_phone','0')";
$conn->query($sql10);

$CallingName="UNKNOWN";
$sql20 = "SELECT t1.id,LEFT(t1.`name`,30) FROM customers t1 LEFT JOIN phones t2 ON t2.fk_customers=t1.id WHERE t2.phone='$G_phone' ORDER BY id LIMIT 1;";

//echo  "<TestDataDetails>  <![CDATA[sql20 $sql20]]> </TestDataDetails>";
$rs20 = $conn->query($sql20);
while ($row20 = $rs20->fetch_array(MYSQLI_NUM)) {
    $CallingName = $row20[1];
}
$rs20->free();



$conn->close();

echo $CallingName;


?>