<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}


echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_vat.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFVAT_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFVAT_BtnRefresh" ></div>';

//echo '<div class="planBtn BtnAdd"  id="CNFVAT_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="CNFVAT_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="CNFVAT_BtnDelete" ></div>';


//echo '<div class="planBtn BtnPrint"  id="CNFVAT_BtnPrint" style="left:650px;"></div>';

//echo '<div class="planBtn BtnFix"  id="CNFVAT_BtnFixFix" style="left:650px;"></div>';


echo '</div>';

echo '<div id="CNFVAT_Content" class="GridDiv">';

echo '</div>';



//------------- Window  --------------------------------------------------------
echo '<div id="CNFVAT_PopUpWindow2" class="PopUpWindowData" style="height:550px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFVAT_PUP_TopTitle" >ΦΠΑ</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFVAT_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Ονομασία:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFVAT_PUP_name" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Ποσοστο:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFVAT_PUP_vatval" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">ERP Code:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFVAT_PUP_erpcode" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">VatClass:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFVAT_PUP_vatclass" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Mydata Cat:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFVAT_PUP_mydatacat" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">VAT Exception Cat:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFVAT_PUP_vatexccat" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Τμήμα Ταμειακής:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFVAT_PUP_tamdepsBox"><SELECT id="CNFVAT_PUP_tamdeps"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';




echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFVAT_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFVAT_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFVAT_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>