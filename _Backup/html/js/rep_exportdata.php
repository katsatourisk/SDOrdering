<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/rep_exportdata.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REPEXPRTDATA_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="REPEXPRTDATA_BtnRefresh" ></div>';

echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="REPEXPRTDATA_DateAsked" placeholder="Date"/></div>';
//echo '<div class="GraphTopControlsInput"  style="left:170px;"><input type="text" id="REPEXPRTDATA_DateTo" placeholder="Date"/></div>';


echo '<div class="planBtn BtnPrint"  id="REPEXPRTDATA_BtnPrint" style="left:350px;"></div>';
echo '<div class="planBtn BtnDownload"  id="REPEXPRTDATA_BtnDownload" style="left:430px;"></div>';



/*
 echo '<div class="planBtn BtnAdd"  id="REPEXPRTDATA_BtnAdd" ></div>';
 echo '<div class="planBtn BtnEdit"  id="REPEXPRTDATA_BtnEdit" ></div>';
 echo '<div class="planBtn BtnDelete"  id="REPEXPRTDATA_BtnDelete" ></div>';
 */

echo '</div>';

echo '<div class="GridDiv">';

echo '<div id="REPEXPRTDATA_Content" class="GridDivWhiteParerRoll">';
echo '</div>';


echo '</div>';







echo '</body>';
echo '</html>';


?>