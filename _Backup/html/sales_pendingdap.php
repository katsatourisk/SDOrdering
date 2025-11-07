<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/sales_pendingdap.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="SLSPENDING_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="SLSPENDING_BtnRefresh" ></div>';


//echo '<div class="planBtn BtnSelectAll"  id="SLSPENDING_BtnSelectAll" style="left:10px;"></div>';
//echo '<div class="planBtn BtnSelectNone"  id="SLSPENDING_SelectNone" style="left:80px;"></div>';




//echo '<div class="planBtn BtnAdd"  id="SLSPENDING_BtnAdd" ></div>';
//echo '<div class="planBtn BtnEdit"  id="SLSPENDING_BtnEdit" ></div>';
//echo '<div class="planBtn BtnDelete"  id="SLSPENDING_BtnDelete" ></div>';

//echo  '<div class="GraphTopControlsSELECTBox" id="SLSPENDING_ITEMGROUPSBox" style="left:250px;"><SELECT id="SLSPENDING_ITEMGROUPS"><option value="0" SELECTED>None</option></SELECT></div>';

//echo  '<div class="GraphTopControlsSELECTBox" id="SLSPENDING_ITEMGROUPSBox" style="left:250px;"><SELECT id="SLSPENDING_ITEMGROUPS"><option value="0" SELECTED>None</option></SELECT></div>';


echo '<div class="MainPlanSelect" id="SLSPENDING_TableBox" style="left:350px; top:2px;"> <SELECT id="SLSPENDING_Table">  <option value="&">ALLs</option> </SELECT></div>';
echo '<div class="GraphTopControlsHalfInput"  style="left:350px; top:32px;"><input type="text" id="SLSPENDING_Password" placeholder="Password"/></div>';

echo '<div class="planBtn BtnReceiptAll"  id="SLSPENDING_BtnIssueSelected" style="left:600px;"></div>';
//echo '<div class="planBtn BtnTrash"  id="SLSPENDING_TrashSelected" style="left:700px;"></div>';




echo '</div>';

echo '<div id="SLSPENDING_Content" class="GridDiv">';

echo '</div>';



//-------------pop up Window  --------------------------------------------------------
echo '<div id="SLSPENDING_PopUpWindow" class="PopUpWindowData" style="height:550px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="SLSPENDING_PUP_TopTitle" >SLSPENDING</div>';
echo  '<div class="PopUpWindowDataTopClose" id="SLSPENDING_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Όνομα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="SLSPENDING_PUP_name" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Προτ.Εκτύπωσης:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="SLSPENDING_PUP_reppr" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Group:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="SLSPENDING_PUP_ITEMGROUPSBox"><SELECT id="SLSPENDING_PUP_ITEMGROUPS"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σύνηθες ΦΠΑ:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="SLSPENDING_PUP_VatBox"><SELECT id="SLSPENDING_PUP_Vat"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σύνηθες MyData:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="SLSPENDING_PUP_MyDataBox"><SELECT id="SLSPENDING_PUP_MyData"><option value="1" SELECTED>ΕΜΠΟΡΕΥΜΑΤΑ</option></SELECT></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle3">AutoRemarks:</div>';
echo'<label class="switch"><input type="checkbox" id="SLSPENDING_PUP_AutoRemarksOn"><span class="slider round"></span></label>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Χρώμα Button:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="SLSPENDING_PUP_itemCatColorBtnBox"><SELECT id="SLSPENDING_PUP_itemCatColorBtn">';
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
echo '<div id="SLSPENDING_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="SLSPENDING_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //SLSPENDING_PUP_
//-------------Login Window   END ----------------------------------------------------













echo '</body>';
echo '</html>';


?>