<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_rest_posts.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFRESTPOSTS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFRESTPOSTS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="CNFRESTPOSTS_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="CNFRESTPOSTS_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="CNFRESTPOSTS_BtnDelete" ></div>';

echo '</div>';

echo '<div id="CNFRESTPOSTS_Content" class="GridDiv">';

echo '</div>';



//-------------Sensor Window  --------------------------------------------------------
echo '<div id="CNFRESTPOSTS_PopUpWindow" class="PopUpWindowData" style="height:350px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFRESTPOSTS_PUP_TopTitle" >Πόστα</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFRESTPOSTS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Ονομασία:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFRESTPOSTS_PUP_name" /></div>';
echo '</div>';


echo '<div class="PopUpWindowContentsFormLineSeperator" ></div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle3">is Delivery:</div>';
echo'<label class="switch"><input type="checkbox" id="CNFRESTPOSTS_PUP_delivery"><span class="slider round"></span></label>';
echo '<div class="PopUpWindowFormLineTitle3" style="left:120px;">is Takeaway:</div>';
echo'<label class="switch"  style="left:55px;"><input type="checkbox" id="CNFRESTPOSTS_PUP_takeaway"><span class="slider round"></span></label>';
echo '<div class="PopUpWindowFormLineTitle3" style="left:240px;">Πρ.Εκτυπ.:</div>';
echo '<div class="PopUpWindowFormLineInputBorder3" style="left:240px;"><input type="text" id="CNFRESTPOSTS_PUP_reppr" /></div>';
echo '</div>';

echo '<div class="PopUpWindowContentsFormLineSeperator"></div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Group Παραστατικών:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFRESTPOSTS_PUP_pargroupBox"><SELECT id="CNFRESTPOSTS_PUP_pargroup"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFRESTPOSTS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFRESTPOSTS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFRESTPOSTS_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>