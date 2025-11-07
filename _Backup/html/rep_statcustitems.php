<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/rep_statcustitems.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REPSTATITCUST_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="REPSTATITCUST_BtnRefresh" ></div>';

echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="REPSTATITCUST_DateAsked" placeholder="Date"/></div>';
echo '<div class="GraphTopControlsInput"  style="left:170px;"><input type="text" id="REPSTATITCUST_DateTo" placeholder="Date"/></div>';


echo  '<div class="GraphTopControlsSELECTBox" id="REPSTATITCUST_customersBox" style="left:380px;"><SELECT id="REPSTATITCUST_customers"><option value="0" SELECTED>None</option></SELECT></div>';


echo '<div class="planBtn BtnPrint"  id="REPSTATITCUST_BtnPrint" style="left:700px;"></div>';
echo '<div class="planBtn BtnDownload"  id="REPSTATITCUST_BtnDownload" style="left:760px;"></div>';



/*
 echo '<div class="planBtn BtnAdd"  id="REPSTATITCUST_BtnAdd" ></div>';
 echo '<div class="planBtn BtnEdit"  id="REPSTATITCUST_BtnEdit" ></div>';
 echo '<div class="planBtn BtnDelete"  id="REPSTATITCUST_BtnDelete" ></div>';
 */

echo '</div>';

echo '<div class="GridDiv">';

echo '<div id="REPSTATITCUST_Content" class="GridDivWhiteParerRoll">';
echo '</div>';


echo '</div>';







echo '</body>';
echo '</html>';


?>