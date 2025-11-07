<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_datasync.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';





echo '<div id="CNFDATASYNC_TopControls" class="GraphTopControls">';
//echo '<div class="planBtn BtnRefresh"  id="CNFDATASYNC_BtnRefresh" ></div>';



echo '<div class="planBtn BtnCloudUp"  id="CNFDATASYNC_BtnCloudUp" style="left:20px;"></div>';
echo '<div class="planBtn BtnCloudDown"  id="CNFDATASYNC_BtnCloudDown"  style="left:300px;"></div>';

//echo '<div class="planBtn BtnEdit"  id="CNFDATASYNC_BtnEdit" ></div>';
//echo '<div class="planBtn BtnDelete"  id="CNFDATASYNC_BtnDelete" ></div>';

echo '</div>';

echo '<div id="CNFDATASYNC_Content" class="GridDiv">';


echo '<div style="position:absolute; top:80px;left:0px;right:0px; font-size:24px; text-align:center;">';
echo '<h6 style="color:red;">ΠΡΟΣΟΧΗ!!! Η εκτέλεση της εργασίας μπορεί να προκαλέσει απώλεια στοιχείων!</h6></br>';
echo '</div>';

echo '<div style="position:absolute; top:180px;left:0px;right:0px; text-align:center;">';
echo '<div style="margin:auto; width: 500px; text-align:center; ">';
echo '<IMG SRC="img/RSystemLogo.png" ALT="logo">';
echo '</div>';
echo '</div>';


echo '</div>';







//-------------popup Window  --------------------------------------------------------
echo '<div id="CNFDATASYNC_PopUpWindow" class="PopUpWindowData" style="height:300px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFDATASYNC_PUP_TopTitle" >Paremeters</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFDATASYNC_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Κωδ.Επιβεβαίωσης:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFDATASYNC_PUP_pswd" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Είστε Σίγουρος?:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFDATASYNC_PUP_sureBox"><SELECT id="CNFDATASYNC_PUP_sure">
                <option value="0" SELECTED>ΟΧΙ</option>
                <option value="1" >ΝΑΙ, Data Sync!</option>
                </SELECT></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFDATASYNC_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFDATASYNC_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFDATASYNC_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>