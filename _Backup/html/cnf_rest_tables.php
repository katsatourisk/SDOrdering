<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_rest_tables.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFRESTTABLES_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFRESTTABLES_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="CNFRESTTABLES_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="CNFRESTTABLES_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="CNFRESTTABLES_BtnDelete" ></div>';
echo '<div class="planBtn BtnAddMany"  id="CNFRESTTABLES_BtnAddMany" ></div>';


echo '<div class="planBtn BtnPayAccAll"  id="CNFRESTTABLES_BtnAutoAlternatives" style="left:600px;"></div>';

echo '<div class="planBtn BtnSave"  id="CNFRESTTABLES_BtnSave" ></div>';


echo '</div>';

echo '<div id="CNFRESTTABLES_Content" class="GridDiv">';

echo '</div>';



//-------------pop up Window  --------------------------------------------------------
echo '<div id="CNFRESTTABLES_PopUpWindow" class="PopUpWindowData" style="height:300px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFRESTTABLES_PUP_TopTitle" >Τραπέζια</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFRESTTABLES_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div id="CNFRESTTABLES_PUP_name1_TitleBox" class="PopUpWindowFormLineTitle2" style="left:0px;">Ονομασία:</div>';
echo '<div id="CNFRESTTABLES_PUP_name1_inputBox" class="PopUpWindowFormLineInputBorder2" style="left:0px;"><input type="text" id="CNFRESTTABLES_PUP_name" /></div>';
echo '<div id="CNFRESTTABLES_PUP_name2_TitleBox" class="PopUpWindowFormLineTitle2" style="left:240px;display:block;">Έως:</div>';
echo '<div id="CNFRESTTABLES_PUP_name2_inputBox" class="PopUpWindowFormLineInputBorder2" style="left:150px;display:block;"><input type="text" id="CNFRESTTABLES_PUP_name2" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Πόστο:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFRESTTABLES_PUP_postsBox"><SELECT id="CNFRESTTABLES_PUP_posts"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Νο Ταμειακής:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFRESTTABLES_PUP_AlterNum" /></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFRESTTABLES_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFRESTTABLES_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFRESTTABLES_PUP_
//-------------Login Window   END ----------------------------------------------------













echo '</body>';
echo '</html>';


?>