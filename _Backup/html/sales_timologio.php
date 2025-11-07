<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/sales_timologio.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="SLTIMOL_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="SLTIMOL_BtnRefresh" ></div>';




//-----------------------------------------------------------------------------------------------------



//10-140
echo '<div class="GraphTopControlsHalfInput"  style="left:10px; top:2px;"><input type="text" id="SLTIMOL_DateAsked" placeholder="Date From"/></div>';
echo '<div class="GraphTopControlsHalfInput"  style="left:140px;  top:2px;"><input type="text" id="SLTIMOL_ToDateAsked" placeholder="Date To"/></div>';


echo '<div class="MainPlanSelect" id="SLTIMOL_PartypeBox" style="left:10px;top:30px"> <SELECT id="SLTIMOL_Partype">  <option value="%">ALL</option> </SELECT></div>';
echo '<div class="MainPlanSelect" id="SLTIMOL_postsBox" style="left:140px; top:30px;"> <SELECT id="SLTIMOL_posts">  <option value="%">ALL</option> </SELECT></div>';
echo '<div class="MainPlanSelect" id="SLTIMOL_tblBox" style="left:270px; top:30px;"> <SELECT id="SLTIMOL_tbl">  <option value="%">ALL</option> </SELECT></div>';



echo '<div class="GraphTopControlsLabel"  style="left:450px; top:5px; width:100px;">Πελάτης:</div>';
echo '<div class="GraphTopControlsLabel"  style="left:450px; top:35px;width:100px;">Ακύρωση Αρ.Απόδ:</div>';

echo '<div class="MainPlanSelect" id="SLTIMOL_CustomerBox" style="left:555px;top:2px; width:240px;"> <SELECT id="SLTIMOL_Customer" style="width:240px;">  <option value="%">ALL</option> </SELECT></div>';
echo '<div class="GraphTopControlsHalfInput"  style="left:555px; top:30px;"><input type="text" id="SLTIMOL_APLtoCancel" placeholder="0"/></div>';


//-----------------------------------------------------------------------------------------------------
//echo '<div class="planBtn BtnPrint"  id="SLTIMOL_BtnPrint" style="left:200px"></div>';



echo  '<div class="GraphTopControlsSELECTBox" id="SLTIMOL_ActionBox" style="left:950px;"><SELECT id="SLTIMOL_Action"><option value="0" SELECTED>NO ACTION</option><option value="1">ΕΚΔ.ΤΙΜΟΛΟΓΙΟΥ</option></SELECT></div>';


echo '<div class="planBtn BtnPrint"  id="SLTIMOL_BtnPrint" style="left:1150px;"></div>';

echo '</div>';




echo '<div id="SLTIMOL_Content" class="GridDiv" style="right:0px;">';
echo '</div>'; //end SLTIMOL_Content



echo '</body>';
echo '</html>';


?>