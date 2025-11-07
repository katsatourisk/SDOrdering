<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_rest_waiters.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFRESTWAITERS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFRESTWAITERS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="CNFRESTWAITERS_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="CNFRESTWAITERS_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="CNFRESTWAITERS_BtnDelete" ></div>';

echo '<div class="planBtn BtnPrint"  id="CNFRESTWAITERS_BtnPrint" style="left:500px;"></div>';


echo '</div>';

echo '<div id="CNFRESTWAITERS_Content" class="GridDiv">';

echo '</div>';



//-------------Sensor Window  --------------------------------------------------------
echo '<div id="CNFRESTWAITERS_PopUpWindow" class="PopUpWindowData" style="height:520px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFRESTWAITERS_PUP_TopTitle" >Σερβιτόροι</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFRESTWAITERS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Ονομασία:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFRESTWAITERS_PUP_name" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Username:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFRESTWAITERS_PUP_uname" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Password:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFRESTWAITERS_PUP_pswd" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">ERP Code:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFRESTWAITERS_PUP_erp" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σύνηθες Ποστο:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFRESTWAITERS_PUP_postsBox"><SELECT id="CNFRESTWAITERS_PUP_posts"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle3">To Mobiles:</div>';
echo'<label class="switch"><input type="checkbox" id="CNFRESTWAITERS_PUP_ToMobiles"><span class="slider round"></span></label>';
echo '</div>';





echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFRESTWAITERS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFRESTWAITERS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFRESTWAITERS_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>