<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/rep_mydata.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REPMYDATA_TopControls" class="GraphTopControls">';


echo '<div class="planBtn BtnEdit"  id="REPMYDATA_BtnEdit" style="left:600px;" ></div>';


echo '<div class="planBtn BtnRefresh"  id="REPMYDATA_BtnRefresh" ></div>';

echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="REPMYDATA_DateAsked" placeholder="Date"/></div>';
echo '<div class="GraphTopControlsInput"  style="left:170px;"><input type="text" id="REPMYDATA_DateTo" placeholder="Date"/></div>';


echo  '<div class="GraphTopControlsSELECTBox" id="REPMYDATA_StatusBox" style="left:350px;"><SELECT id="REPMYDATA_Status">';
echo  '<option value="0" SELECTED>ΕΚΚΡΕΜΗ</option>';
echo  '<option value="1" >ΑΠΕΣΤΑΛΜΕΝΑ</option>';
echo  '<option value="%" >ΟΛΑ</option>';

echo  '</SELECT></div>';


echo '</div>';

echo '<div id="REPMYDATA_Content" class="GridDiv">';

echo '</div>';















//-------------popup Window  --------------------------------------------------------
echo '<div id="REPMYDATA_PopUpWindow" class="PopUpWindowData" style="height:350px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="REPMYDATA_PUP_TopTitle" >REPMYDATA</div>';
echo  '<div class="PopUpWindowDataTopClose" id="REPMYDATA_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents" id="REPMYDATA_PUP_PopUpWindowDataContents" >';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="REPMYDATA_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="REPMYDATA_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //REPMYDATA_PUP_
//-------------poup Window   END ----------------------------------------------------










echo '</body>';
echo '</html>';


?>