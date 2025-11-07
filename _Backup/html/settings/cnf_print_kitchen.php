<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_print_kitchen.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFKITCHENPRINTERS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFKITCHENPRINTERS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="CNFKITCHENPRINTERS_BtnAdd" ></div>';
echo '<div class="planBtn BtnDelete"  id="CNFKITCHENPRINTERS_BtnDelete" style="left:80px;"></div>';

echo  '<div class="GraphTopControlsSELECTBox140" id="CNFKITCHENPRINTERS_itemgroupsBox" style="left:200px;"><SELECT id="CNFKITCHENPRINTERS_itemgroups"><option value="0" SELECTED>None</option></SELECT></div>';
echo  '<div class="GraphTopControlsSELECTBox140" id="CNFKITCHENPRINTERS_itemcatsBox" style="left:350px;"><SELECT id="CNFKITCHENPRINTERS_itemcats"><option value="0" SELECTED>None</option></SELECT></div>';
echo  '<div class="GraphTopControlsSELECTBox140" id="CNFKITCHENPRINTERS_itemsBox" style="left:500px;"><SELECT id="CNFKITCHENPRINTERS_items"><option value="0" SELECTED>None</option></SELECT></div>';


echo  '<div class="GraphTopControlsSELECTBox140" id="CNFKITCHENPRINTERS_postsBox" style="left:650px;"><SELECT id="CNFKITCHENPRINTERS_posts"><option value="0" SELECTED>None</option></SELECT></div>';
echo  '<div class="GraphTopControlsSELECTBox140" id="CNFKITCHENPRINTERS_printersBox" style="left:800px;"><SELECT id="CNFKITCHENPRINTERS_printers"><option value="0" SELECTED>None</option></SELECT></div>';
//echo  '<div class="planBtn BtnSearch"  id="CNFKITCHENPRINTERS_BtnSearch" style="left:800px;></div>';



echo '</div>';

echo '<div id="CNFKITCHENPRINTERS_Content" class="GridDiv">';

echo '</div>';



//-------------Pop Up Window  --------------------------------------------------------
echo '<div id="CNFKITCHENPRINTERS_PopUpWindow" class="PopUpWindowData" style="height:480px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFKITCHENPRINTERS_PUP_TopTitle" >Είδη Σε Εκτυπωτές</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFKITCHENPRINTERS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Group Ειδών:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFKITCHENPRINTERS_PUP_itemgroupsBox"><SELECT  id="CNFKITCHENPRINTERS_PUP_itemgroups"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Κατηγορίες Ειδών:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFKITCHENPRINTERS_PUP_itemcatsBox"><SELECT  id="CNFKITCHENPRINTERS_PUP_itemcats"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Είδη:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFKITCHENPRINTERS_PUP_itemsBox"><SELECT  id="CNFKITCHENPRINTERS_PUP_items"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Από Ποστο:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFKITCHENPRINTERS_PUP_postsBox"><SELECT  id="CNFKITCHENPRINTERS_PUP_posts"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σε Εκτυπωτή</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFKITCHENPRINTERS_PUP_printersBox"><SELECT  id="CNFKITCHENPRINTERS_PUP_printers"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFKITCHENPRINTERS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFKITCHENPRINTERS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFKITCHENPRINTERS_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>