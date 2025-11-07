<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cust_karteles.js" type="text/javascript"></script>';
echo '</head>';

echo '<body>';

echo '<div id="CUSTKRTL_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CUSTKRTL_BtnRefresh" ></div>';


echo '<div class="GraphTopControlsInput"  style="left:10px;width:70px;"><input type="text" id="CUSTKRTL_CustFilter" placeholder="CustFilter"/></div>';
echo '<div class="planBtn BtnSearch"  id="CUSTKRTL_BtnSearch"  style="left:95px;"></div>';
echo  '<div class="GraphTopControlsSELECTBox" id="CUSTKRTL_CustomersBox" style="left:150px;"><SELECT id="CUSTKRTL_Customers"><option value="-1" SELECTED>Select Customer</option></SELECT></div>';

echo '<div class="GraphTopControlsInput"  style="left:400px;width:170px;"><input type="text" id="CUSTKRTL_DateAsked" placeholder="Date"/></div>';
echo '<div class="GraphTopControlsInput"  style="left:590px;width:170px;"><input type="text" id="CUSTKRTL_DateTo" placeholder="Date"/></div>';

echo '<div class="planBtn BtnPrint"  id="CUSTKRTL_BtnPrint" style="left:800px;"></div>';
echo '<div class="planBtn BtnDownload"  id="CUSTKRTL_BtnDownload" style="left:870px;"></div>';

echo '</div>';

echo '<div id="CUSTKRTL_Content" class="GridDiv">';

echo '</div>';



echo '</body>';
echo '</html>';


?>