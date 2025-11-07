<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/sales_closeday.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';





echo '<div id="CLOSEDAY_TopControls" class="GraphTopControls">';
//echo '<div class="planBtn BtnRefresh"  id="CLOSEDAY_BtnRefresh" ></div>';

echo '<div class="planBtn BtnDataImport"  id="CLOSEDAY_BtnDataImport" ></div>';
//echo '<div class="planBtn BtnEdit"  id="CLOSEDAY_BtnEdit" ></div>';
//echo '<div class="planBtn BtnDelete"  id="CLOSEDAY_BtnDelete" ></div>';

echo '</div>';

echo '<div id="CLOSEDAY_Content" class="GridDiv">';


echo '<div style="position:absolute; top:80px;left:0px;right:0px; font-size:24px; text-align:center;">';
echo '<h6 style="color:red;">ΠΡΟΣΟΧΗ!!! Η εκτέλεση της εργασίας μπορεί να προκαλέσει απώλεια στοιχείων! ΜΗΝ ΠΡΟΧΩΡΗΣΕΤΕ ΑΝ ΔΕΝ ΕΧΕΤΕ ΑΝΤΙΓΡΑΦΟ ΤΩΝ ΔΕΔΟΜΕΝΩΝ</h6></br>';
echo '</div>';

echo '<div style="position:absolute; top:180px;left:0px;right:0px; text-align:center;">';
echo '<div style="margin:auto; width: 500px; text-align:center; ">';
echo '<IMG SRC="img/RSystemLogo.png" ALT="logo">';
echo '</div>';
echo '</div>';


echo '</div>';







//-------------popup Window  --------------------------------------------------------
echo '<div id="CLOSEDAY_PopUpWindow" class="PopUpWindowData" style="height:260px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CLOSEDAY_PUP_TopTitle" >CLOSE DATE</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CLOSEDAY_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';




echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Κωδ.Επιβεβαίωσης:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CLOSEDAY_PUP_pswd" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Είστε Σίγουρος?:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CLOSEDAY_PUP_sureBox"><SELECT id="CLOSEDAY_PUP_sure">
                <option value="0" SELECTED>ΟΧΙ, ΔΙΑΤΗΡΗΣΗ ΑΡΧΕΙΩΝ</option>
                <option value="1" >ΝΑΙ, Διαγραφή Ημέρας</option>
                </SELECT></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CLOSEDAY_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CLOSEDAY_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CLOSEDAY_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>