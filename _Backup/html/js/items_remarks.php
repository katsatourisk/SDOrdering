<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/items_remarks.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="ITEMREMARKS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="ITEMREMARKS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="ITEMREMARKS_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="ITEMREMARKS_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="ITEMREMARKS_BtnDelete" ></div>';

echo  '<div class="GraphTopControlsSELECTBox" id="ITEMREMARKS_RemCatsBox" style="left:250px;"><SELECT id="ITEMREMARKS_RemCats"><option value="0" SELECTED>None</option></SELECT></div>';


echo '</div>';

echo '<div id="ITEMREMARKS_Content" class="GridDiv">';

echo '</div>';



//-------------pop up Window  --------------------------------------------------------
echo '<div id="ITEMREMARKS_PopUpWindow" class="PopUpWindowData" style="height:430px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="ITEMREMARKS_PUP_TopTitle" >ItemCats</div>';
echo  '<div class="PopUpWindowDataTopClose" id="ITEMREMARKS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Περιγραφή:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMREMARKS_PUP_name" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Περιγραφή2:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMREMARKS_PUP_name2" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Προτ.Εκτύπωσης:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMREMARKS_PUP_reppr" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">ERP Code:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMREMARKS_PUP_erpcode" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Group:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMREMARKS_PUP_RemCatsBox"><SELECT id="ITEMREMARKS_PUP_RemCats"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';





echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="ITEMREMARKS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="ITEMREMARKS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //ITEMREMARKS_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>