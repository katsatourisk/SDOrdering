<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_delldata.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';





echo '<div id="CNFDELDATA_TopControls" class="GraphTopControls">';
//echo '<div class="planBtn BtnRefresh"  id="CNFDELDATA_BtnRefresh" ></div>';

echo '<div class="planBtn BtnDelete"  id="CNFDELDATA_BtnDelete" ></div>';


echo '</div>';

echo '<div id="CNFDELDATA_Content" class="GridDiv">';


echo '<div style="position:absolute; top:80px;left:0px;right:0px; font-size:24px; text-align:center;">';
echo '<h6 style="color:red;">ΠΡΟΣΟΧΗ!!! Η εκτέλεση της εργασίας θα προκαλέσει απώλεια στοιχείων!</h6></br>';
echo '</div>';

echo '<div style="position:absolute; top:180px;left:0px;right:0px; text-align:center;">';
echo '<div style="margin:auto; width: 500px; text-align:center; ">';
echo '<IMG SRC="img/RSystemLogo.png" ALT="logo">';
echo '</div>';
echo '</div>';


echo '</div>';







//-------------popup Window  --------------------------------------------------------
echo '<div id="CNFDELDATA_PopUpWindow" class="PopUpWindowData" style="height:300px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFDELDATA_PUP_TopTitle" >DELETE ALL DATA</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFDELDATA_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Κωδ.Επιβεβαίωσης:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFDELDATA_PUP_pswd" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Είστε Σίγουρος?:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFDELDATA_PUP_sureBox"><SELECT id="CNFDELDATA_PUP_sure">
                <option value="0" SELECTED>ΟΧΙ, ΔΙΑΤΗΡΗΣΗ ΑΡΧΕΙΩΝ</option>
                <option value="1" >ΝΑΙ, Διαγραφή Αρχείων</option>
                </SELECT></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFDELDATA_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFDELDATA_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFDELDATA_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>