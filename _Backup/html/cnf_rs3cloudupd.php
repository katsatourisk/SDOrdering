<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_rs3cloudupd.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';





echo '<div id="CNFCLOUDUPD_TopControls" class="GraphTopControls">';
//echo '<div class="planBtn BtnRefresh"  id="CNFCLOUDUPD_BtnRefresh" ></div>';



echo '<div class="planBtn BtnCloudUp"  id="CNFCLOUDUPD_BtnCloudUp" style="left:20px;"></div>';
//echo '<div class="planBtn BtnCloudDown"  id="CNFCLOUDUPD_BtnCloudDown"  style="left:300px;"></div>';

//echo '<div class="planBtn BtnEdit"  id="CNFCLOUDUPD_BtnEdit" ></div>';
//echo '<div class="planBtn BtnDelete"  id="CNFCLOUDUPD_BtnDelete" ></div>';

echo '</div>';

echo '<div id="CNFCLOUDUPD_Content" class="GridDiv">';


echo '<div style="position:absolute; top:80px;left:0px;right:0px; font-size:24px; text-align:center;">';
echo '<h6 style="color:blue;">ΠΡΟΣΟΧΗ!!! Ενημέρωση RSystem3 Cloud!</h6></br>';
echo '</div>';

echo '<div style="position:absolute; top:180px;left:0px;right:0px; text-align:center;">';
echo '<div style="margin:auto; width: 500px; text-align:center; ">';
echo '<IMG SRC="img/RSystemLogo.png" ALT="logo">';
echo '</div>';
echo '</div>';


echo '</div>';







//-------------popup Window  --------------------------------------------------------
echo '<div id="CNFCLOUDUPD_PopUpWindow" class="PopUpWindowData" style="height:300px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFCLOUDUPD_PUP_TopTitle" >RSystem3 Cloud Sync</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFCLOUDUPD_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Κωδ.Επιβεβαίωσης:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFCLOUDUPD_PUP_pswd" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Είστε Σίγουρος?:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFCLOUDUPD_PUP_sureBox"><SELECT id="CNFCLOUDUPD_PUP_sure">
                <option value="0" SELECTED>ΟΧΙ</option>
                <option value="1" >ΝΑΙ, Data Update!</option>
                </SELECT></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFCLOUDUPD_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFCLOUDUPD_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFCLOUDUPD_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>