<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/rep_statitems.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REPSTATITEMS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="REPSTATITEMS_BtnRefresh" ></div>';

echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="REPSTATITEMS_DateAsked" placeholder="Date"/></div>';
echo '<div class="GraphTopControlsInput"  style="left:170px;"><input type="text" id="REPSTATITEMS_DateTo" placeholder="Date"/></div>';


echo '<div class="planBtn BtnPrint"  id="REPSTATITEMS_BtnPrint" style="left:350px;"></div>';
echo '<div class="planBtn BtnDownload"  id="REPSTATITEMS_BtnDownload" style="left:430px;"></div>';


echo  '<div class="GraphTopControlsSELECTBox140" id="REPSTATITEMS_itemgroupsBox" style="left:500px;"><SELECT id="REPSTATITEMS_itemgroups"><option value="0" SELECTED>None</option></SELECT></div>';
echo  '<div class="GraphTopControlsSELECTBox140" id="REPSTATITEMS_itemcatsBox" style="left:650px;"><SELECT id="REPSTATITEMS_itemcats"><option value="0" SELECTED>None</option></SELECT></div>';

/*
 echo '<div class="planBtn BtnAdd"  id="REPSTATITEMS_BtnAdd" ></div>';
 echo '<div class="planBtn BtnEdit"  id="REPSTATITEMS_BtnEdit" ></div>';
 echo '<div class="planBtn BtnDelete"  id="REPSTATITEMS_BtnDelete" ></div>';
 */

echo '</div>';

echo '<div class="GridDiv">';

echo '<div id="REPSTATITEMS_Content" class="GridDivWhiteParerRoll">';
echo '</div>';


echo '</div>';







echo '</body>';
echo '</html>';


?>