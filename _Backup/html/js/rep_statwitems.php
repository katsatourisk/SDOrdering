<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/rep_statwitems.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REPSTATITWS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="REPSTATITWS_BtnRefresh" ></div>';

echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="REPSTATITWS_DateAsked" placeholder="Date"/></div>';
echo '<div class="GraphTopControlsInput"  style="left:170px;"><input type="text" id="REPSTATITWS_DateTo" placeholder="Date"/></div>';


echo  '<div class="GraphTopControlsSELECTBox" id="REPSTATITWS_waitersBox" style="left:380px;"><SELECT id="REPSTATITWS_waiters"><option value="0" SELECTED>None</option></SELECT></div>';


echo '<div class="planBtn BtnPrint"  id="REPSTATITWS_BtnPrint" style="left:700px;"></div>';
echo '<div class="planBtn BtnDownload"  id="REPSTATITWS_BtnDownload" style="left:760px;"></div>';



/*
 echo '<div class="planBtn BtnAdd"  id="REPSTATITWS_BtnAdd" ></div>';
 echo '<div class="planBtn BtnEdit"  id="REPSTATITWS_BtnEdit" ></div>';
 echo '<div class="planBtn BtnDelete"  id="REPSTATITWS_BtnDelete" ></div>';
 */

echo '</div>';

echo '<div class="GridDiv">';

echo '<div id="REPSTATITWS_Content" class="GridDivWhiteParerRoll">';
echo '</div>';


echo '</div>';







echo '</body>';
echo '</html>';


?>