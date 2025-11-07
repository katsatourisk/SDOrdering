<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_users.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFUSERS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFUSERS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="CNFUSERS_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="CNFUSERS_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="CNFUSERS_BtnDelete" ></div>';

echo '</div>';

echo '<div id="CNFUSERS_Content" class="GridDiv">';

echo '</div>';



//-------------Sensor Window  --------------------------------------------------------
echo '<div id="CNFUSERS_PopUpWindow" class="PopUpWindowData">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFUSERS_PUP_TopTitle" >Χρήστες</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFUSERS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Όνομα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFUSERS_PUP_name" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Username:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFUSERS_PUP_uname" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Password:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFUSERS_PUP_pswd" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Level:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFUSERS_PUP_level" /></div>';
echo '</div>';


//echo '<div class="PopUpWindowContentsFormLineSeperator"></div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σερβιτόρος:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFUSERS_PUP_waiterBox"><SELECT id="CNFUSERS_PUP_waiter"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Group Παραστατικών:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFUSERS_PUP_pargroupBox"><SELECT id="CNFUSERS_PUP_pargroup"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFUSERS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFUSERS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFUSERS_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>