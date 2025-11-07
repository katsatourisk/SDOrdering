<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/items_itemremarks.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="ITEMSCONREMARKS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="ITEMSCONREMARKS_BtnRefresh" ></div>';

echo  '<div class="GraphTopControlsSELECTBox140" id="ITEMSCONREMARKS_remcatsBox" style="left:10px;"><SELECT id="ITEMSCONREMARKS_remcats"><option value="0" SELECTED>None</option></SELECT></div>';
//echo '<div class="planBtn BtnSearch"  id="ITEMSCONREMARKS_BtnSearch"></div>';
echo '<div class="planBtn BtnSelectAll"  id="ITEMSCONREMARKS_BtnSelAll"></div>';
echo '<div class="planBtn BtnSelectNone"  id="ITEMSCONREMARKS_BtnSelNone"></div>';
echo '<div class="planBtn BtnLink"  id="ITEMSCONREMARKS_BtnLink"></div>';
echo '<div class="planBtn BtnUnlink"  id="ITEMSCONREMARKS_BtnUnlink"></div>';

echo  '<div class="GraphTopControlsSELECTBox140" id="ITEMSCONREMARKS_itemgroupsBox" style="left:460px;"><SELECT id="ITEMSCONREMARKS_itemgroups"><option value="0" SELECTED>None</option></SELECT></div>';
echo  '<div class="GraphTopControlsSELECTBox140" id="ITEMSCONREMARKS_itemcatsBox" style="left:610px;"><SELECT id="ITEMSCONREMARKS_itemcats"><option value="0" SELECTED>None</option></SELECT></div>';
echo  '<div class="GraphTopControlsSELECTBox140" id="ITEMSCONREMARKS_itemsBox" style="left:760px;"><SELECT id="ITEMSCONREMARKS_items"><option value="0" SELECTED>None</option></SELECT></div>';

echo '<div class="planBtn BtnRemove"  id="ITEMSCONREMARKS_BtnRemove"></div>';
echo '<div class="planBtn BtnCatremove"  id="ITEMSCONREMARKS_BtnCatremove"></div>';


echo '</div>';


echo '<div id="ITEMSCONREMARKS_Content" class="GridDiv" style="width:450px;">';
echo '</div>';

echo '<div id="ITEMSCONREMARKS_Content2" class="GridDiv" style="left:460px;">';
echo '</div>';




//-------------Pop Up Window  --------------------------------------------------------
echo '<div id="ITEMSCONREMARKS_PopUpWindow" class="PopUpWindowData" style="height:370px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="ITEMSCONREMARKS_PUP_TopTitle" >Remarks σε Είδη</div>';
echo  '<div class="PopUpWindowDataTopClose" id="ITEMSCONREMARKS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Επιλεγμένα Remarks:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMSCONREMARKS_PUP_name" readonly/></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Για Group Ειδών:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMSCONREMARKS_PUP_itemgroupsBox"><SELECT  id="ITEMSCONREMARKS_PUP_itemgroups"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Για Κατηγορίες Ειδών:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMSCONREMARKS_PUP_itemcatsBox"><SELECT  id="ITEMSCONREMARKS_PUP_itemcats"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Για Είδη:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMSCONREMARKS_PUP_itemsBox"><SELECT  id="ITEMSCONREMARKS_PUP_items"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="ITEMSCONREMARKS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="ITEMSCONREMARKS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //ITEMSCONREMARKS_PUP_
//-------------popup  Window   END ----------------------------------------------------




//-------------Pop Up Window  --------------------------------------------------------
echo '<div id="ITEMSCONREMARKS_PopUpWindow2" class="PopUpWindowData" style="height:250px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="ITEMSCONREMARKS_PUP_TopTitle2" >Remarks από  Είδη</div>';
echo  '<div class="PopUpWindowDataTopClose" id="ITEMSCONREMARKS_PUP_TopCloseID2"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Διαγραφή Remarks:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMSCONREMARKS_PUP2_RemNames" readonly/></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Από Είδη:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMSCONREMARKS_PUP2_ItemNames" readonly/></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="ITEMSCONREMARKS_PUP_CancelBtn2" class="PopUpWindowCancel"></div>';
echo '<div id="ITEMSCONREMARKS_PUP_OkBtn2" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //ITEMSCONREMARKS_PUP_
//-------------popup  Window   END ----------------------------------------------------






echo '</body>';
echo '</html>';


?>