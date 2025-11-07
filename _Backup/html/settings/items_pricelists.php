<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/items_pricelists.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="ITEMPRICELISTS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="ITEMPRICELISTS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="ITEMPRICELISTS_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="ITEMPRICELISTS_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="ITEMPRICELISTS_BtnDelete" ></div>';

echo '</div>';

echo '<div id="ITEMPRICELISTS_Content" class="GridDiv">';

echo '</div>';



//-------------Sensor Window  --------------------------------------------------------
echo '<div id="ITEMPRICELISTS_PopUpWindow" class="PopUpWindowData" style="height:250px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="ITEMPRICELISTS_PUP_TopTitle" >RemarkCats</div>';
echo  '<div class="PopUpWindowDataTopClose" id="ITEMPRICELISTS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Όνομα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMPRICELISTS_PUP_name" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Πρ.Εκτ:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMPRICELISTS_PUP_reppr" /></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="ITEMPRICELISTS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="ITEMPRICELISTS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //ITEMPRICELISTS_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>