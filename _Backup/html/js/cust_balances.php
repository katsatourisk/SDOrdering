<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cust_balances.js" type="text/javascript"></script>';
echo '</head>';

echo '<body>';

echo '<div id="CUSTBAL_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CUSTBAL_BtnRefresh" ></div>';

echo '<div class="GraphTopControlsInput"  style="left:10px;width:170px;"><input type="text" id="CUSTBAL_DateAsked" placeholder="Date"/></div>';
echo '<div class="GraphTopControlsInput"  style="left:200px;width:170px;"><input type="text" id="CUSTBAL_DateTo" placeholder="Date"/></div>';


echo  '<div class="GraphTopControlsSELECTBox" id="CUSTBAL_ParamBox" style="left:420px;"><SELECT id="CUSTBAL_Param">';
echo  '<option value="1" SELECTED>Με Υπόλοιπο</option>';
echo  '<option value="2" >Με Κίνηση</option>';
echo  '<option value="3" >Με Κίνηση Περιόδου</option>';

echo  '</SELECT></div>';


//echo '<div class="planBtn BtnPrint"  id="CUSTBAL_BtnPrint" style="left:990px;"></div>';
echo '<div class="planBtn BtnDownload"  id="CUSTBAL_BtnDownload" style="left:1040px;"></div>';

echo '</div>';

echo '<div id="CUSTBAL_Content" class="GridDiv">';

echo '</div>';









echo '</body>';
echo '</html>';


?>