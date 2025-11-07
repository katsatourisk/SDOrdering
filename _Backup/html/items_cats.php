<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/items_cats.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="ITEMCATS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="ITEMCATS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="ITEMCATS_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="ITEMCATS_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="ITEMCATS_BtnDelete" ></div>';

echo  '<div class="GraphTopControlsSELECTBox" id="ITEMCATS_ITEMGROUPSBox" style="left:250px;"><SELECT id="ITEMCATS_ITEMGROUPS"><option value="0" SELECTED>None</option></SELECT></div>';


echo '</div>';

echo '<div id="ITEMCATS_Content" class="GridDiv">';

echo '</div>';



//-------------pop up Window  --------------------------------------------------------
echo '<div id="ITEMCATS_PopUpWindow" class="PopUpWindowData" style="height:550px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="ITEMCATS_PUP_TopTitle" >ItemCats</div>';
echo  '<div class="PopUpWindowDataTopClose" id="ITEMCATS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Όνομα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMCATS_PUP_name" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Προτ.Εκτύπωσης:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMCATS_PUP_reppr" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Group:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMCATS_PUP_ITEMGROUPSBox"><SELECT id="ITEMCATS_PUP_ITEMGROUPS"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σύνηθες ΦΠΑ:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMCATS_PUP_VatBox"><SELECT id="ITEMCATS_PUP_Vat"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σύνηθες MyData:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMCATS_PUP_MyDataBox"><SELECT id="ITEMCATS_PUP_MyData"><option value="1" SELECTED>ΕΜΠΟΡΕΥΜΑΤΑ</option></SELECT></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle3">AutoRemarks:</div>';
echo'<label class="switch"><input type="checkbox" id="ITEMCATS_PUP_AutoRemarksOn"><span class="slider round"></span></label>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Χρώμα Button:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMCATS_PUP_itemCatColorBtnBox"><SELECT id="ITEMCATS_PUP_itemCatColorBtn">';
echo ' <option value="#F0F0F0">Default</option>';

echo ' <option value="#cc3300">Red</option>';
echo ' <option value="#cc6600">Red</option>';
echo ' <option value="#cc9900">Red</option>';

echo ' <option value="#00FF00">Green</option>';
echo ' <option value="#00e600">Green</option>';
echo ' <option value="#33ff33">Green</option>';
echo ' <option value="#b3ffb3">Green</option>';

echo ' <option value="#0000FF">Blue</option>';
echo ' <option value="#00bfff">Blue</option>';
echo ' <option value="#00ffff">Blue</option>';
echo ' <option value="#e6e6ff">Blue</option>';


echo ' <option value="#FFFF00">Yellow</option>';
echo ' <option value="#ffff99">Yellow</option>';
echo ' <option value="#ffffe6">Yellow</option>';


echo ' <option value="#FF6600">Orange</option>';
echo ' <option value="#FF99FF">Pink</option>';
echo ' <option value="#E8E8E8">Light Grey</option>';
echo ' <option value="#FFFFFF">White</option>';

echo ' <option value="#a6872b">Brown</option>';
echo  '</SELECT></div>';

echo '</div>';




echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="ITEMCATS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="ITEMCATS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //ITEMCATS_PUP_
//-------------Login Window   END ----------------------------------------------------













echo '</body>';
echo '</html>';


?>