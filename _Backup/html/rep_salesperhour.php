<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/rep_salesperhour.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REPSLPERH_TopControls" class="GraphTopControls">';


//echo '<div class="planBtn BtnEdit"  id="REPSLPERH_BtnEdit" style="left:600px;" ></div>';


echo '<div class="planBtn BtnRefresh"  id="REPSLPERH_BtnRefresh" ></div>';

echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="REPSLPERH_DateAsked" placeholder="Date"/></div>';
echo '<div class="GraphTopControlsInput"  style="left:170px;"><input type="text" id="REPSLPERH_DateTo" placeholder="Date"/></div>';




echo  '<div class="GraphTopControlsSELECTBox" id="REPSLPERH_ValTypeBox" style="left:450px;"><SELECT id="REPSLPERH_ValType">';
echo  '<option value="1" SELECTED>Αξίες</option>';
echo  '<option value="2" >Ποσότητες</option>';
echo  '</SELECT></div>';



echo  '<div class="GraphTopControlsSELECTBox" id="REPSLPERH_GroupsBox" style="left:650px;"><SELECT id="REPSLPERH_Groups">';
echo  '<option value="1" SELECTED>Αναλυτικά</option>';
echo  '<option value="2" >Όλα</option>';
echo  '</SELECT></div>';




//echo '<div class="GraphTopControlsInput"  style="left:400px; width:100px;"><input type="text" id="REPSLPERH_MinInSearch" placeholder="Min:0"/></div>';
//echo '<div class="GraphTopControlsInput"  style="left:530px; width:100px;"><input type="text" id="REPSLPERH_MaxInSearch" placeholder="Max:9999"/></div>';

/*
echo  '<div class="GraphTopControlsSELECTBox" id="REPSLPERH_SlotBox" style="left:650px;"><SELECT id="REPSLPERH_Slot">';
echo  '<option value="30" >per 30min</option>';
echo  '<option value="15" SELECTED>per 15min</option>';
echo  '<option value="10" >per 10min</option>';
echo  '</SELECT></div>';
*/


echo '<div class="planBtn BtnStats"  id="REPSLPERH_BtnStats" style="left:900px;"></div>';


echo '</div>';

echo '<div id="REPSLPERH_Content" class="GridDiv">';

echo '</div>';









//-------------popup Window  --------------------------------------------------------
echo '<div id="REPSLPERH_PopUpWindow" class="PopUpWindowData" style="top:50px; left:50px; width:1100px; height:800px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="REPSLPERH_PUP_TopTitle" >Chart</div>';
echo  '<div class="PopUpWindowDataTopClose" id="REPSLPERH_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div id="REPSLPERH_PopUpWindowContents"  class="PopUpWindowDataContents" style="bottom:10px;">';


echo '</div>';  //contents

/*
 echo '<div class="PopUpWindowDataBottom">';
 //echo '<div id="REPSLPERH_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
 echo '<div id="REPSLPERH_PUP_OkBtn" class="PopUpWindowOK"></div>';
 echo '</div>';
 */

echo '</div>';







/*
 //-------------popup Window  --------------------------------------------------------
 echo '<div id="REPSLPERH_PopUpWindow" class="PopUpWindowData" style="height:350px;">';
 
 
 echo  '<div class="PopUpWindowDataTop">';
 echo  '<div class="PopUpWindowDataTopTitle" id="REPSLPERH_PUP_TopTitle" >REPSLPERH</div>';
 echo  '<div class="PopUpWindowDataTopClose" id="REPSLPERH_PUP_TopCloseID"></div>';
 echo  '</div>';
 
 echo  '<div class="PopUpWindowDataContents" id="REPSLPERH_PUP_PopUpWindowDataContents" >';
 
 
 
 echo '</div>';  //contents
 
 echo '<div class="PopUpWindowDataBottom">';
 echo '<div id="REPSLPERH_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
 echo '<div id="REPSLPERH_PUP_OkBtn" class="PopUpWindowOK"></div>';
 echo '</div>';
 
 
 echo '</div>';   //REPSLPERH_PUP_
 //-------------poup Window   END ----------------------------------------------------
 */









echo '</body>';
echo '</html>';


?>