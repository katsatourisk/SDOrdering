<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/sales_waitercalls.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="SLWCALLS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="SLWCALLS_BtnRefresh" ></div>';

//echo '<div class="planBtn BtnAdd"  id="SLWCALLS_BtnAdd" ></div>';
//echo '<div class="planBtn BtnEdit"  id="SLWCALLS_BtnEdit" ></div>';



echo '<div class="GraphTopControlsInput"  style="left:210px;"><input type="text" id="SLWCALLS_DateAsked" placeholder="Date"/></div>';



//echo '<div class="planBtn BtnSend"  id="SLWCALLS_BtnSend" ></div>';


echo  '<div class="GraphTopControlsSELECTBox" id="SLWCALLS_statusBox" style="left:650px;">
    <SELECT id="SLWCALLS_status">
        <option value="0" SELECTED>Any Status</option>
    </SELECT></div>';

echo '</div>';




echo '<div id="SLWCALLS_Content" class="GridDiv" style="right:0px;">';
echo '</div>'; //end SLWCALLS_Content






/*
//-------------POP UP Window  --------------------------------------------------------
echo '<div id="SLWCALLS_PopUpWindow" class="PopUpWindowPOSBig" style="height:350px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="SLWCALLS_PUP_PayTypesTopTitle" >Πληρωμή</div>';
echo  '<div class="PopUpWindowDataTopClose" id="SLWCALLS_PUP_PayTypesTopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents" id="SLWCALLS_PopUpWindowContents">';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';

echo  '<div style="position:absolute; left:0px;right:130px; bottom:20px;height:50px;">';
echo '<div class="planBtn BtnPayCredit"  id="SLWCALLS_PUP_BtnPayCredit" style="left:130px; "></div>';
echo '<div class="planBtn BtnPayCard"  id="SLWCALLS_PUP_BtnPayCard" style="left:70px;" ></div>';
echo '<div class="planBtn BtnPayCash"  id="SLWCALLS_PUP_BtnPayCash" style="left:10px;"></div>';
echo '</div>';


echo '<div id="SLWCALLS_PUP_PayTypesCancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="SLWCALLS_PUP_PayTypesOkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //
//-------------POP UP Window   END ----------------------------------------------------

*/




echo '</body>';
echo '</html>';


?>