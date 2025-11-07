<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_printers.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFPRINTERS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFPRINTERS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="CNFPRINTERS_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="CNFPRINTERS_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="CNFPRINTERS_BtnDelete" ></div>';


echo '<div class="planBtn BtnPrint"  id="CNFPRINTERS_BtnPrint" style="left:650px;"></div>';


echo '</div>';

echo '<div id="CNFPRINTERS_Content" class="GridDiv">';

echo '</div>';



//------------- Window  --------------------------------------------------------
echo '<div id="CNFPRINTERS_PopUpWindow2" class="PopUpWindowData" style="height:450px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFPRINTERS_PUP_TopTitle" >Printers</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFPRINTERS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Όνομα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPRINTERS_PUP_name" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">IP address:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPRINTERS_PUP_ip" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Port Num:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPRINTERS_PUP_port" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Τύπος:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFPRINTERS_PUP_typeBox"><SELECT id="CNFPRINTERS_PUP_type"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle3">Εκτ.Παραστατικών:</div>';
echo'<label class="switch"><input type="checkbox" id="CNFPRINTERS_PUP_isParastatika"><span class="slider round"></span></label>';
echo '</div>';




echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFPRINTERS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFPRINTERS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFPRINTERS_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>