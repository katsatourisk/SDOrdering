<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_tameiakideps.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFTAMDEPS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFTAMDEPS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="CNFTAMDEPS_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="CNFTAMDEPS_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="CNFTAMDEPS_BtnDelete" ></div>';


//echo '<div class="planBtn BtnPrint"  id="CNFTAMDEPS_BtnPrint" style="left:650px;"></div>';

echo '<div class="planBtn BtnFix"  id="CNFTAMDEPS_BtnFixFix" style="left:650px;"></div>';


echo '</div>';

echo '<div id="CNFTAMDEPS_Content" class="GridDiv">';

echo '</div>';



//------------- Window  --------------------------------------------------------
echo '<div id="CNFTAMDEPS_PopUpWindow2" class="PopUpWindowData" style="height:300px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFTAMDEPS_PUP_TopTitle" >Τμήματα Ταμειακής</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFTAMDEPS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Ονομασία:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFTAMDEPS_PUP_name" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Αριθμός τμήματος:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFTAMDEPS_PUP_DepNo" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">ΦΠΑ:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFTAMDEPS_PUP_vatBox"><SELECT id="CNFTAMDEPS_PUP_vat"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';




echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFTAMDEPS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFTAMDEPS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFTAMDEPS_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>