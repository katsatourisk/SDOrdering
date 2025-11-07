<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/rep_stattables.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REPSTATTBLS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="REPSTATTBLS_BtnRefresh" ></div>';

echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="REPSTATTBLS_DateAsked" placeholder="Date"/></div>';
echo '<div class="GraphTopControlsInput"  style="left:170px;"><input type="text" id="REPSTATTBLS_DateTo" placeholder="Date"/></div>';


echo '<div class="planBtn BtnPrint"  id="REPSTATTBLS_BtnPrint" style="left:350px;"></div>';
echo '<div class="planBtn BtnDownload"  id="REPSTATTBLS_BtnDownload" style="left:430px;"></div>';



/*
 echo '<div class="planBtn BtnAdd"  id="REPSTATTBLS_BtnAdd" ></div>';
 echo '<div class="planBtn BtnEdit"  id="REPSTATTBLS_BtnEdit" ></div>';
 echo '<div class="planBtn BtnDelete"  id="REPSTATTBLS_BtnDelete" ></div>';
 */

echo '</div>';

echo '<div class="GridDiv">';

echo '<div id="REPSTATTBLS_Content" class="GridDivWhiteParerRoll">';
echo '</div>';


echo '</div>';







echo '</body>';
echo '</html>';


?>