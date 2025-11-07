<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/rep_checkall.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REPCHKALL_TopControls" class="GraphTopControls">';


//echo '<div class="planBtn BtnEdit"  id="REPCHKALL_BtnEdit" style="left:600px;" ></div>';
//echo '<div class="planBtn BtnDownload"  id="REPCHKALL_BtnDownload" style="left:600px;"></div>';


echo '<div class="planBtn BtnRefresh"  id="REPCHKALL_BtnRefresh" ></div>';



echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="REPCHKALL_DateAsked" placeholder="Date"/></div>';
//echo '<div class="GraphTopControlsInput"  style="left:170px;"><input type="text" id="REPCHKALL_DateTo" placeholder="Date"/></div>';


/**
echo  '<div class="GraphTopControlsSELECTBox" id="REPCHKALL_StatusBox" style="left:350px;"><SELECT id="REPCHKALL_Status">';
echo  '<option value="0" SELECTED>ΕΚΚΡΕΜΗ</option>';
echo  '<option value="1" >ΑΠΕΣΤΑΛΜΕΝΑ</option>';
echo  '<option value="%" >ΟΛΑ</option>';

echo  '</SELECT></div>';
*/

echo '</div>';

echo '<div id="REPCHKALL_Content" class="GridDiv">';

echo '</div>';













/*

//-------------popup Window  --------------------------------------------------------
echo '<div id="REPCHKALL_PopUpWindow" class="PopUpWindowData" style="height:350px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="REPCHKALL_PUP_TopTitle" >REPCHKALL</div>';
echo  '<div class="PopUpWindowDataTopClose" id="REPCHKALL_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents" id="REPCHKALL_PUP_PopUpWindowDataContents" >';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="REPCHKALL_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="REPCHKALL_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //REPCHKALL_PUP_
//-------------poup Window   END ----------------------------------------------------


*/







echo '</body>';
echo '</html>';


?>