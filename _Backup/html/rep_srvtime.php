<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/rep_srvtime.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REPSRVTIME_TopControls" class="GraphTopControls">';


//echo '<div class="planBtn BtnEdit"  id="REPSRVTIME_BtnEdit" style="left:600px;" ></div>';


echo '<div class="planBtn BtnRefresh"  id="REPSRVTIME_BtnRefresh" ></div>';

echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="REPSRVTIME_DateAsked" placeholder="Date"/></div>';
echo '<div class="GraphTopControlsInput"  style="left:170px;"><input type="text" id="REPSRVTIME_DateTo" placeholder="Date"/></div>';

echo '<div class="GraphTopControlsInput"  style="left:400px; width:100px;"><input type="text" id="REPSRVTIME_MinInSearch" placeholder="Min:0"/></div>';
echo '<div class="GraphTopControlsInput"  style="left:530px; width:100px;"><input type="text" id="REPSRVTIME_MaxInSearch" placeholder="Max:9999"/></div>';


echo  '<div class="GraphTopControlsSELECTBox" id="REPSRVTIME_SlotBox" style="left:650px;"><SELECT id="REPSRVTIME_Slot">';
echo  '<option value="30" >per 30min</option>';
echo  '<option value="15" SELECTED>per 15min</option>';
echo  '<option value="10" >per 10min</option>';
echo  '</SELECT></div>';

echo '<div class="planBtn BtnStats"  id="REPSRVTIME_BtnStats" style="left:900px;"></div>';


echo '</div>';

echo '<div id="REPSRVTIME_Content" class="GridDiv">';

echo '</div>';









//-------------popup Window  --------------------------------------------------------
echo '<div id="REPSRVTIME_PopUpWindow" class="PopUpWindowData" style="top:50px; left:50px; width:1100px; height:800px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="REPSRVTIME_PUP_TopTitle" >Chart</div>';
echo  '<div class="PopUpWindowDataTopClose" id="REPSRVTIME_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div id="REPSRVTIME_PopUpWindowContents"  class="PopUpWindowDataContents" style="bottom:10px;">';


echo '</div>';  //contents

/*
 echo '<div class="PopUpWindowDataBottom">';
 //echo '<div id="REPSRVTIME_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
 echo '<div id="REPSRVTIME_PUP_OkBtn" class="PopUpWindowOK"></div>';
 echo '</div>';
 */

echo '</div>';







/*
//-------------popup Window  --------------------------------------------------------
echo '<div id="REPSRVTIME_PopUpWindow" class="PopUpWindowData" style="height:350px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="REPSRVTIME_PUP_TopTitle" >REPSRVTIME</div>';
echo  '<div class="PopUpWindowDataTopClose" id="REPSRVTIME_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents" id="REPSRVTIME_PUP_PopUpWindowDataContents" >';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="REPSRVTIME_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="REPSRVTIME_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //REPSRVTIME_PUP_
//-------------poup Window   END ----------------------------------------------------
*/









echo '</body>';
echo '</html>';


?>