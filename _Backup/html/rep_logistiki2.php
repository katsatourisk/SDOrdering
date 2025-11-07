<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/rep_logistiki2.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REPLOGIST2_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="REPLOGIST2_BtnRefresh" ></div>';

echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="REPLOGIST2_DateAsked" placeholder="Date"/></div>';
echo '<div class="GraphTopControlsInput"  style="left:170px;"><input type="text" id="REPLOGIST2_DateTo" placeholder="Date"/></div>';


echo '<div class="planBtn BtnPrint"  id="REPLOGIST2_BtnPrint" style="left:350px;"></div>';
echo '<div class="planBtn BtnDownload"  id="REPLOGIST2_BtnDownload" style="left:430px;"></div>';



/*
 echo '<div class="planBtn BtnAdd"  id="REPLOGIST2_BtnAdd" ></div>';
 echo '<div class="planBtn BtnEdit"  id="REPLOGIST2_BtnEdit" ></div>';
 echo '<div class="planBtn BtnDelete"  id="REPLOGIST2_BtnDelete" ></div>';
 */

echo '</div>';

echo '<div class="GridDiv">';

echo '<div id="REPLOGIST2_Content" class="GridDivWhiteParerRoll">';
echo '</div>';


echo '</div>';







echo '</body>';
echo '</html>';


?>