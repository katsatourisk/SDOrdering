<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/cust_phonecalls.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CUSTCALLS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CUSTCALLS_BtnRefresh" ></div>';

echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="CUSTCALLS_DateAsked" placeholder="Date"/></div>';
echo '<div class="GraphTopControlsInput"  style="left:170px;"><input type="text" id="CUSTCALLS_DateTo" placeholder="Date"/></div>';


echo  '<div class="GraphTopControlsSELECTBox" id="CUSTCALLS_StatusBox" style="left:350px;"><SELECT id="CUSTCALLS_Status">';
echo  '<option value="%" SELECTED>ΟΛΕΣ ΟΙ ΚΛΗΣΕΙΣ</option>';
echo  '<option value="0" >ΑΝΑΠΑΝΤΗΤΕΣ</option>';
echo  '<option value="%" >ΑΠΑΝΤΗΘΗΚΑΝ</option>';

echo  '</SELECT></div>';


echo '</div>';

echo '<div id="CUSTCALLS_Content" class="GridDiv">';

echo '</div>';


echo '</body>';
echo '</html>';


?>