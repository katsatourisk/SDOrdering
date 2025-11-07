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
echo '<div id="ITEMREMARKS_PopUpWindow" class="PopUpWindowData" style="height:500px;">';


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
echo '<div class="PopUpWindowFormLineTitle2">Προτ.Εκτύπωσης:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="ITEMREMARKS_PUP_reppr" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">PriceMult:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type=number min=0 max=2 step=0.1 id="ITEMREMARKS_PUP_pricemult" /></div>';
echo '</div>';




/*
 * echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">Προτ.Εκτύπωσης:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="ITEMS_PUP_reppr" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">ERP Code:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type="text" id="ITEMS_PUP_erpcode" /></div>';
echo '</div>';




echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Προτ.Εκτύπωσης:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMREMARKS_PUP_reppr" /></div>';
echo '</div>';



 */

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">ERP Code:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMREMARKS_PUP_erpcode" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Group:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMREMARKS_PUP_RemCatsBox"><SELECT id="ITEMREMARKS_PUP_RemCats"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">MyData:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMREMARKS_PUP_MyDataBox"><SELECT id="ITEMREMARKS_PUP_MyData"><option value="1" SELECTED>ΕΜΠΟΡΕΥΜΑΤΑ</option></SELECT></div>';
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