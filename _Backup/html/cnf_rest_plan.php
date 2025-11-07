<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_rest_plan.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFRESTPLAN_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFRESTPLAN_BtnRefresh" ></div>';
echo '<div class="planBtn BtnSave"  id="CNFRESTPLAN_BtnSave" ></div>';

echo '<div class="planBtn BtnTable"  id="CNFRESTPLAN_BtnTable" style="left:50px;"></div>';
echo '<div class="planBtn BtnStand"  id="CNFRESTPLAN_BtnStand" style="left:120px;"></div>';
echo '<div class="planBtn BtnSunbed"  id="CNFRESTPLAN_BtnSunbed" style="left:190px;"></div>';

echo '</div>';



echo '<div id="CNFRESTPLAN_Content" class="GridDiv">';
echo '</div>';


echo '</body>';
echo '</html>';


?>