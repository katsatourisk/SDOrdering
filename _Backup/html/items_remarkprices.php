<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/items_remarkprices.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REMARKPRICES_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="REMARKPRICES_BtnRefresh" ></div>';

//echo '<div class="planBtn BtnAdd"  id="REMARKPRICES_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="REMARKPRICES_BtnEdit" style="left:10px;"></div>';
//echo '<div class="planBtn BtnDelete"  id="REMARKPRICES_BtnDelete" ></div>';
//echo '<div class="planBtn BtnCarbonCopy"  id="REMARKPRICES_BtnCarbonCopy" ></div>';

echo  '<div class="GraphTopControlsSELECTBox140" id="REMARKPRICES_remcatsBox" style="left:80px;"><SELECT id="REMARKPRICES_remcats"><option value="0" SELECTED>None</option></SELECT></div>';
echo  '<div class="GraphTopControlsSELECTBox140" id="REMARKPRICES_pricelistsBox" style="left:230px;"><SELECT id="REMARKPRICES_pricelists"><option value="0" SELECTED>None</option></SELECT></div>';

echo '<div class="planBtn BtnSave"  id="REMARKPRICES_BtnSave" ></div>';

echo '</div>';

echo '<div id="REMARKPRICES_Content" class="GridDiv">';

echo '</div>';






//-------------pop up Window  --------------------------------------------------------
echo '<div id="REMARKPRICES_PopUpWindow" class="PopUpWindowData" style="height:300px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="REMARKPRICES_PUP_TopTitle" >Items</div>';
echo  '<div class="PopUpWindowDataTopClose" id="REMARKPRICES_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Τρόπος Μεταβολής:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="REMARKPRICES_PUP_howToChangeΒοχ"><SELECT id="REMARKPRICES_PUP_howToChange"><option value="0" SELECTED>Ποσοστό %</option><option value="1">Ποσό</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Μεταβολή:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="REMARKPRICES_PUP_changeVal" /></div>';
echo '</div>';
/*
echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σε Σχέση Με:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="REMARKPRICES_PUP_OnWhatBox"><SELECT id="REMARKPRICES_PUP_OnWhat"><option value="0" SELECTED>Κανονικό Τιμοκ.</option><option value="1">Τρέχων Τιμοκατ.</option></SELECT></div>';
echo '</div>';
*/


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σε Σχέση Με:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="REMARKPRICES_PUP_OnWhatBox">
    <SELECT id="REMARKPRICES_PUP_OnWhat">
    <option value="1" SELECTED>Κανονικό Τιμοκ.</option>
    <option value="2">Delivery Τιμοκατ.</option>
    <option value="3">Takeaway Τιμοκατ.</option>
    <option value="0">Τρέχων Τιμοκατ.</option>
    </SELECT></div>';
echo '</div>';





echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="REMARKPRICES_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="REMARKPRICES_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //REMARKPRICES_PUP_
//-------------Login Window   END ----------------------------------------------------













echo '</body>';
echo '</html>';


?>