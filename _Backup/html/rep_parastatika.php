<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/rep_parastatika.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REPPARASTL_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="REPPARASTL_BtnRefresh" ></div>';

//echo '<div class="planBtn BtnPrint"  id="REPPARASTL_BtnPrint" style="left:200px"></div>';

echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="REPPARASTL_DateAsked" placeholder="Date"/></div>';
echo '<div class="GraphTopControlsInput"  style="left:170px;"><input type="text" id="REPPARASTL_ToDateAsked" placeholder="Date"/></div>';




echo  '<div class="GraphTopControlsSELECTBox" id="REPPARASTL_PartypeBox" style="left:350px;"><SELECT id="REPPARASTL_Partype"><option value="0" SELECTED>None</option></SELECT></div>';




echo  '<div class="GraphTopControlsSELECTBox" id="REPPARASTL_postsBox" style="left:550px;"><SELECT id="REPPARASTL_posts"><option value="0" SELECTED>ΟΛΑ ΤΑ ΠΟΣΤΑ</option></SELECT></div>';
echo  '<div class="GraphTopControlsSELECTBox" id="REPPARASTL_tblBox" style="left:750px;"><SELECT id="REPPARASTL_tbl"><option value="0" SELECTED>ΟΛΑ ΤΑ ΤΡΑΠΕΖΙΑ</option></SELECT></div>';


echo  '<div class="GraphTopControlsSELECTBox" id="REPPARASTL_TargetPrBox" style="left:950px;"><SELECT id="REPPARASTL_TargetPr"><option value="0" SELECTED>ΑΝΤΙΓΡΑΦΟ</option><option value="1">ΕΠΑΝΕΚΔΟΣΗ</option></SELECT></div>';


echo '<div class="planBtn BtnPrint"  id="REPPARASTL_BtnPrint" style="left:1150px;"></div>';

echo '</div>';




echo '<div id="REPPARASTL_Content" class="GridDiv" style="right:0px;">';
echo '</div>'; //end REPPARASTL_Content



echo '</body>';
echo '</html>';


?>