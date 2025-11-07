<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/rep_opentables.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REPOPENTBL_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="REPOPENTBL_BtnRefresh" ></div>';

echo '<div class="planBtn BtnPrint"  id="REPOPENTBL_BtnPrint" ></div>';

echo '<div class="planBtn BtnDownload"  id="REPOPENTBL_BtnDownload" ></div>';



echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="REPOPENTBL_DateAsked" placeholder="Date"/></div>';

/*
 echo '<div class="planBtn BtnAdd"  id="REPOPENTBL_BtnAdd" ></div>';
 echo '<div class="planBtn BtnEdit"  id="REPOPENTBL_BtnEdit" ></div>';
 echo '<div class="planBtn BtnDelete"  id="REPOPENTBL_BtnDelete" ></div>';
 */

echo '</div>';

echo '<div class="GridDiv">';

echo '<div id="REPOPENTBL_Content" class="GridDivWhiteParerRoll">';
echo '</div>';


echo '</div>';







echo '</body>';
echo '</html>';


?>