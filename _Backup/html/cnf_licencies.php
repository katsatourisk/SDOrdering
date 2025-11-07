<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_licencies.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFLICNC_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFLICNC_BtnRefresh" ></div>';


echo '<div class="planBtn BtnAdd"  id="CNFLICNC_BtnAdd" ></div>';
//echo '<div class="planBtn BtnEdit"  id="CNFLICNC_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="CNFLICNC_BtnDelete" ></div>';

echo '<div class="planBtn BtnKeybInput"  id="CNFLICNC_BtnKeybInput" ></div>';

echo '<div class="planBtn BtnCloudDown"  id="CNFLICNC_BtnCloudDown" ></div>';


echo '</div>';

echo '<div id="CNFLICNC_Content" class="GridDiv">';

echo '</div>';


//--- Dialog  ----

echo '';
echo '';
echo '';
echo '';
echo '';
echo '';
echo '';
echo '';




echo '<div id="CNFLICNC_PopUpWindow" class="PopUpWindowData"  style="height:250px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFLICNC_PUP_TopTitle" >Licence</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFLICNC_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Customer Name:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFLICNC_PUP_Name" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">SerialNum:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFLICNC_PUP_SN" /></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFLICNC_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFLICNC_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFLICNC_PUP_











echo '<div id="CNFLICNC_PopUpWindow2" class="PopUpWindowData"  style="height:250px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFLICNC_PUP_TopTitle2" >Licence</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFLICNC_PUP_TopCloseID2"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">SerialNum:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFLICNC_PUP_SN2" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">New Activation Code:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFLICNC_PUP_NewActCode2" /></div>';
echo '</div>';




echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFLICNC_PUP_CancelBtn2" class="PopUpWindowCancel"></div>';
echo '<div id="CNFLICNC_PUP_OkBtn2" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFLICNC_PUP2_













echo '</body>';
echo '</html>';


?>