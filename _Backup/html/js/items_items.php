<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/items_items.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="ITEMS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="ITEMS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="ITEMS_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="ITEMS_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="ITEMS_BtnDelete" ></div>';
echo '<div class="planBtn BtnCarbonCopy"  id="ITEMS_BtnCarbonCopy" ></div>';
echo '<div class="planBtn BtnPause"  id="ITEMS_BtnPause" ></div>';
echo '<div class="planBtn BtnPlay"  id="ITEMS_BtnPlay" ></div>';


echo  '<div class="GraphTopControlsSELECTBox140" id="ITEMS_itemgroupsBox" style="left:300px;"><SELECT id="ITEMS_itemgroups"><option value="0" SELECTED>None</option></SELECT></div>';
echo  '<div class="GraphTopControlsSELECTBox140" id="ITEMS_itemcatsBox" style="left:450px;"><SELECT id="ITEMS_itemcats"><option value="0" SELECTED>None</option></SELECT></div>';


echo '</div>';

echo '<div id="ITEMS_Content" class="GridDiv">';

echo '</div>';



//-------------pop up Window  --------------------------------------------------------
echo '<div id="ITEMS_PopUpWindow" class="PopUpWindowData" style="height:580px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="ITEMS_PUP_TopTitle" >Items</div>';
echo  '<div class="PopUpWindowDataTopClose" id="ITEMS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Περιγραφή:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMS_PUP_name" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Περιγραφή2:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMS_PUP_name2" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Κατηγορία:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMS_PUP_itemCatsBox"><SELECT id="ITEMS_PUP_itemCats"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σειρά Σερβιρίσματος:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMS_PUP_itemSrvPrBox"><SELECT id="ITEMS_PUP_itemSrvPr"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">Προτ.Εκτύπωσης:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="ITEMS_PUP_reppr" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:160px;">ERP Code:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:160px;"><input type="text" id="ITEMS_PUP_erpcode" /></div>';
echo '</div>';




echo '<div class="PopUpWindowFormLine" style="height:80px;">';
echo '<div class="PopUpWindowFormLineTitle">Kitchen Notes:</div>';
//echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMS_PUP_erpcode" /></div>';
echo  '<textarea class="PopUpWindowFormLineTextArea4" id="ITEMS_PUP_Knotes"  rows="4" cols="48"  value="" ></textarea>' ;
//echo  '<textarea class="PopUpWindowFormLineTextArea4" id="ITEMS_PUP_Knotes"  rows="4" cols="160"  value=""  style="width:130px;"></textarea>' ;

echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Χρώμα Button:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMS_PUP_itemCatColorBtnBox"><SELECT id="ITEMS_PUP_itemCatColorBtn"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="ITEMS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="ITEMS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //ITEMS_PUP_
//-------------Login Window   END ----------------------------------------------------













echo '</body>';
echo '</html>';


?>