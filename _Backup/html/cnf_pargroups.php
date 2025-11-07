<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_pargroups.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFPARGROUPS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFPARGROUPS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="CNFPARGROUPS_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="CNFPARGROUPS_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="CNFPARGROUPS_BtnDelete" ></div>';

echo '</div>';

echo '<div id="CNFPARGROUPS_Content" class="GridDiv">';

echo '</div>';



//-------------Sensor Window  --------------------------------------------------------
echo '<div id="CNFPARGROUPS_PopUpWindow" class="PopUpWindowData" style="height:250px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFPARGROUPS_PUP_TopTitle" >CNFPARGROUPS</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFPARGROUPS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Όνομα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPARGROUPS_PUP_name" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Επεξήγηση:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPARGROUPS_PUP_name2" /></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFPARGROUPS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFPARGROUPS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFPARGROUPS_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>