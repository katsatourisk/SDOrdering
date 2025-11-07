<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_print_parast.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFPARASTPRINTERS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFPARASTPRINTERS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="CNFPARASTPRINTERS_BtnAdd" ></div>';
echo '<div class="planBtn BtnDelete"  id="CNFPARASTPRINTERS_BtnDelete" style="left:80px;"></div>';

echo  '<div class="GraphTopControlsSELECTBox" id="CNFPARASTPRINTERS_parseiresBox" style="left:200px;"><SELECT id="CNFPARASTPRINTERS_parseires"><option value="0" SELECTED>None</option></SELECT></div>';
echo  '<div class="GraphTopControlsSELECTBox" id="CNFPARASTPRINTERS_postsBox" style="left:400px;"><SELECT id="CNFPARASTPRINTERS_posts"><option value="0" SELECTED>None</option></SELECT></div>';
echo  '<div class="GraphTopControlsSELECTBox" id="CNFPARASTPRINTERS_printersBox" style="left:600px;"><SELECT id="CNFPARASTPRINTERS_printers"><option value="0" SELECTED>None</option></SELECT></div>';
//echo  '<div class="planBtn BtnSearch"  id="CNFPARASTPRINTERS_BtnSearch" style="left:800px;></div>';



echo '</div>';

echo '<div id="CNFPARASTPRINTERS_Content" class="GridDiv">';

echo '</div>';



//-------------Sensor Window  --------------------------------------------------------
echo '<div id="CNFPARASTPRINTERS_PopUpWindow" class="PopUpWindowData" style="height:320px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFPARASTPRINTERS_PUP_TopTitle" >Παραστατικά Σε Εκτυπωτές</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFPARASTPRINTERS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σειρά:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFPARASTPRINTERS_PUP_parseiresBox"><SELECT  id="CNFPARASTPRINTERS_PUP_parseires"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Από Ποστο:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFPARASTPRINTERS_PUP_postsBox"><SELECT  id="CNFPARASTPRINTERS_PUP_posts"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σε Εκτυπωτή</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFPARASTPRINTERS_PUP_printersBox"><SELECT  id="CNFPARASTPRINTERS_PUP_printers"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFPARASTPRINTERS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFPARASTPRINTERS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFPARASTPRINTERS_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>