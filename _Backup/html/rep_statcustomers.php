<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/rep_statcustomers.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REPSTATCUSTS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="REPSTATCUSTS_BtnRefresh" ></div>';

echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="REPSTATCUSTS_DateAsked" placeholder="Date"/></div>';
echo '<div class="GraphTopControlsInput"  style="left:170px;"><input type="text" id="REPSTATCUSTS_DateTo" placeholder="Date"/></div>';


echo '<div class="planBtn BtnPrint"  id="REPSTATCUSTS_BtnPrint" style="left:350px;"></div>';
echo '<div class="planBtn BtnDownload"  id="REPSTATCUSTS_BtnDownload" style="left:430px;"></div>';



/*
 echo '<div class="planBtn BtnAdd"  id="REPSTATCUSTS_BtnAdd" ></div>';
 echo '<div class="planBtn BtnEdit"  id="REPSTATCUSTS_BtnEdit" ></div>';
 echo '<div class="planBtn BtnDelete"  id="REPSTATCUSTS_BtnDelete" ></div>';
 */

echo '</div>';

echo '<div class="GridDiv">';

echo '<div id="REPSTATCUSTS_Content" class="GridDivWhiteParerRoll">';
echo '</div>';


echo '</div>';







echo '</body>';
echo '</html>';


?>