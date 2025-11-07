<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_ihostlogs.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFIHOSTLOG_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFIHOSTLOG_BtnRefresh" ></div>';

echo '<div class="GraphTopControlsInput"  style="left:10px;width:180px;"><input type="text" id="CNFIHOSTLOG_DateAsked" placeholder="Date"/></div>';
echo '<div class="GraphTopControlsInput"  style="left:210px;width:180px;"><input type="text" id="CNFIHOSTLOG_DateTo" placeholder="Date"/></div>';

echo  '<div class="GraphTopControlsSELECTBox140" id="CNFIHOSTLOG_StatusBox" style="left:420px;"><SELECT id="CNFIHOSTLOG_Status">';
echo '<option value="0" SELECTED>Error</option>';
echo '<option value="1" >OK</option>';
echo '<option value="%" >ALL</option>';
echo '</SELECT></div>';



echo '<div class="planBtn BtnSelectAll"  id="CNFIHOSTLOG_BtnSelectAll" style="left:600px;"></div>';
echo '<div class="planBtn BtnSelectNone"  id="CNFIHOSTLOG_BtnSelectNone" style="left:680px;"></div>';
echo '<div class="planBtn BtnCloudUp"  id="CNFIHOSTLOG_BtnResendSelected" style="left:800px;"></div>';
echo '<div class="planBtn BtnDownload"  id="CNFIHOSTLOG_BtnDownload" style="left:900px;"></div>';



echo '</div>';


echo '<div id="CNFIHOSTLOG_Content" class="GridDiv">';
echo '</div>';









echo '</body>';
echo '</html>';


?>