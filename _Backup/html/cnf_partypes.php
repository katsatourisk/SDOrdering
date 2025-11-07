<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_partypes.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFPARTYPES_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFPARTYPES_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="CNFPARTYPES_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="CNFPARTYPES_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="CNFPARTYPES_BtnDelete" ></div>';

echo '</div>';

echo '<div id="CNFPARTYPES_Content" class="GridDiv">';

echo '</div>';



//-------------Sensor Window  --------------------------------------------------------
echo '<div id="CNFPARTYPES_PopUpWindow" class="PopUpWindowData" style="height:450px; width:470px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFPARTYPES_PUP_TopTitle" >CNFPARTYPES</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFPARTYPES_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Όνομα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPARTYPES_PUP_name" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">Stage:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="CNFPARTYPES_PUP_Stage" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">ERP Code:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type="text" id="CNFPARTYPES_PUP_erpcode" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">ΕΑΦΔΣΣ Κωδ.Παραστ:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="CNFPARTYPES_PUP_EafdssCode" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">Συντελεστής Χ:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type="text" id="CNFPARTYPES_PUP_ValMult" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">MyData Κωδ.Παραστ:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="CNFPARTYPES_PUP_MyDataCode" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">MyData Χαρακτηρισμός:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type="text" id="CNFPARTYPES_PUP_MyDataXarakt" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine" >';
echo '<div class="PopUpWindowFormLineTitle3">Συνδ.Ταμειακή:</div>';
echo'<label class="switch"><input type="checkbox" id="CNFPARTYPES_PUP_isTameiaki"><span class="slider round"></span></label>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;" >MyData Active:</div>';
echo'<label class="switch" style="left:180px;"><input type="checkbox" id="CNFPARTYPES_PUP_SalesIsMyData"><span class="slider round"></span></label>';
echo '</div>';




echo '<div class="PopUpWindowFormLine" >';
echo '<div class="PopUpWindowFormLineTitle3">Sales Journal:</div>';
echo'<label class="switch"><input type="checkbox" id="CNFPARTYPES_PUP_SalesJournal"><span class="slider round"></span></label>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;" >is Invoice:</div>';
echo'<label class="switch" style="left:180px;"><input type="checkbox" id="CNFPARTYPES_PUP_SalesIsInvoice"><span class="slider round"></span></label>';
echo '</div>';




echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFPARTYPES_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFPARTYPES_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFPARTYPES_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>