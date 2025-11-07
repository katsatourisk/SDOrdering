<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/items_groups.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="ITEMGROUPS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="ITEMGROUPS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="ITEMGROUPS_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="ITEMGROUPS_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="ITEMGROUPS_BtnDelete" ></div>';

echo '</div>';

echo '<div id="ITEMGROUPS_Content" class="GridDiv">';

echo '</div>';






//-------------popup Window  --------------------------------------------------------
echo '<div id="ITEMGROUPS_PopUpWindow" class="PopUpWindowData" style="height:350px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="ITEMGROUPS_PUP_TopTitle" >ItemGroups</div>';
echo  '<div class="PopUpWindowDataTopClose" id="ITEMGROUPS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Όνομα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMGROUPS_PUP_name" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σύνηθες ΦΠΑ:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMGROUPS_PUP_VatBox"><SELECT id="ITEMGROUPS_PUP_Vat"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σύνηθες MyData:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMGROUPS_PUP_MyDataBox"><SELECT id="ITEMGROUPS_PUP_MyData"><option value="1" SELECTED>ΕΜΠΟΡΕΥΜΑΤΑ</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Πρ.Εκτ:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMGROUPS_PUP_reppr" /></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="ITEMGROUPS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="ITEMGROUPS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //ITEMGROUPS_PUP_
//-------------poup Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>