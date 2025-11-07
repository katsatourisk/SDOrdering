<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/rep_waiters.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REPWAITERS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="REPWAITERS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnPrint"  id="REPWAITERS_BtnPrint" ></div>';

echo '<div class="planBtn BtnDownload"  id="REPWAITERS_BtnDownload" ></div>';



echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="REPWAITERS_DateAsked" placeholder="Date"/></div>';

echo  '<div class="GraphTopControlsSELECTBox" id="REPWAITERS_waitersBox" style="left:400px;"><SELECT id="REPWAITERS_waiters"><option value="0" SELECTED>None</option></SELECT></div>';

/*
 echo '<div class="planBtn BtnAdd"  id="REPWAITERS_BtnAdd" ></div>';
 echo '<div class="planBtn BtnEdit"  id="REPWAITERS_BtnEdit" ></div>';
 echo '<div class="planBtn BtnDelete"  id="REPWAITERS_BtnDelete" ></div>';
 */

echo '</div>';

echo '<div class="GridDiv">';

echo '<div id="REPWAITERS_Content" class="GridDivWhiteParerRoll">';
echo '</div>';


echo '</div>';







echo '</body>';
echo '</html>';


?>