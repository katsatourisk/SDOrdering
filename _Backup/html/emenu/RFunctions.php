<?php
session_start();
require ("0-DbConn.php");




function CheckUserFromDB($tryusername,$trypassword){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    
    $ResultArray = array();
    $ResultArray[0]="1";       //id
    $ResultArray[1]="Demo";    //name
    $ResultArray[2]="0";        //level
    $ResultArray[3] =  "-1";     //App active
    $ResultArray[4] =  "-1";   //sessionid
 
    $tryusername = $conn->real_escape_string($tryusername);
    $trypassword = $conn->real_escape_string($trypassword);
    $sql10 = "SELECT `id`,`name`, `ulevel`  FROM users WHERE uname='$tryusername' AND pswd='$trypassword' AND isactive='1'";
    $rs10 = $conn->query($sql10);
    //echo '<script language="JavaScript">window.alert("sql:'.$sql.'        pswd'.$trypassword.'");</script>';
    while ($newarray = $rs10->fetch_array(MYSQLI_NUM)) {
        $ResultArray[0] =  $newarray[0];
        $ResultArray[1] =  $newarray[1];
        $ResultArray[2] =  $newarray[2];
        $ResultArray[3] =  "1";    
        $ResultArray[4] =  "-1";
     
    }
    $rs10->free();
    
    
    $conn->close();
    return $ResultArray;
}



function regainuserdatabase($currentusrid){
    $DB_ARRAY = getGlobalDbSettings();
    $DB_HOST = $DB_ARRAY[0]; $DB_USERNAME=$DB_ARRAY[2]; $DB_PSWD = $DB_ARRAY[3]; $DB_NAME=$DB_ARRAY[1];
    $conn = new mysqli($DB_HOST, $DB_USERNAME, $DB_PSWD, $DB_NAME);
    if ($conn->connect_error) {
        trigger_error('Database connection failed: '  . $conn->connect_error, E_USER_ERROR);
    }
    $sql1 = "SET NAMES 'utf8'";
    $conn->query($sql1);
    $ResultArray = array();
    
    //$tryusername = $conn->real_escape_string($tryusername);
    //$trypassword = $conn->real_escape_string($trypassword);
    
    
    $ResultArray = array();
    $ResultArray[0]="1";       //id
    $ResultArray[1]="Demo";    //name
    $ResultArray[2]="0";        //level
    $ResultArray[3] =  "-1";   //app active
    $ResultArray[4] =  "-1";   //sessionid
   
    
    $sql = "SELECT  `id`,`name`, `ulevel`  FROM users WHERE id='$currentusrid' AND isactive='1';";
    //echo '<script language="JavaScript">window.alert("sql:'.$sql.'");</script>';
    $rs = $conn->query($sql);
    while ($newarray = $rs->fetch_array(MYSQLI_NUM)) {
        $ResultArray[0] =  $newarray[0];
        $ResultArray[1] =  $newarray[1];
        $ResultArray[2] =  $newarray[2];
        $ResultArray[3] =  "-1";
        $ResultArray[4] =  "-1";
    
    }
    $rs->free();
       
    $conn->close();
    return $ResultArray;
}





function validate_Fix_Input($myInput){
    $result = "none";
    if (strlen($myInput)==0) {
        $myInput = "none";
    }
    if (strlen($myInput)> 30) {
        $myInput = substr($myInput, 0, 29);
    }
    $myInput= rtrim($myInput);
    $myInput= ltrim($myInput);
    $dangerous = array("'", "\"", ";", "=", "http", "/","<",">", "\\");
    $result = str_replace($dangerous, "_", $myInput);
    $dangerous2 = array(",");
    $result = str_replace($dangerous2, ".", $result);
    return $result;
}



function getCurrentMysqlDateTime(){
    $unixDtm = time();
    $mysqldtm = date('Y-m-d H:i:s',$unixDtm);
    return $mysqldtm;
}



function is_ajax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
}





?>