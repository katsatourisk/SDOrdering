<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_parseires.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFPARSEIRES_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFPARSEIRES_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="CNFPARSEIRES_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="CNFPARSEIRES_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="CNFPARSEIRES_BtnDelete" ></div>';


echo  '<div class="GraphTopControlsSELECTBox140" id="CNFPARSEIRES_groupsBox" style="left:300px;"><SELECT id="CNFPARSEIRES_groups"><option value="0" SELECTED>None</option></SELECT></div>';




echo '</div>';

echo '<div id="CNFPARSEIRES_Content" class="GridDiv">';

echo '</div>';



//-------------popup Window  --------------------------------------------------------
echo '<div id="CNFPARSEIRES_PopUpWindow" class="PopUpWindowData" style="height:500px; width:420px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFPARSEIRES_PUP_TopTitle" >CNFPARSEIRES</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFPARSEIRES_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Όνομα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPARSEIRES_PUP_name" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Group:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFPARSEIRES_PUP_ParGroupBox"><SELECT id="CNFPARSEIRES_PUP_ParGroup"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Τύπος:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFPARSEIRES_PUP_ParTypeBox"><SELECT id="CNFPARSEIRES_PUP_ParType"><option value="1" SELECTED>ΕΜΠΟΡΕΥΜΑΤΑ</option></SELECT></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">Συντόμευση:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="CNFPARSEIRES_PUP_ShortName" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">Τελ.Εκδ.Παρ.:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type="text" id="CNFPARSEIRES_PUP_lastnum" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">Λεκτ.Σειράς:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="CNFPARSEIRES_PUP_Seira" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">ERP Code:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type="text" id="CNFPARSEIRES_PUP_erpcode" /></div>';
echo '</div>';




echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">MyData-Πάροχος:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFPARSEIRES_PUP_MydataParoxosBox"><SELECT id="CNFPARSEIRES_PUP_MydataParoxos">
        <option value="0" SELECTED>Χωρίς</option>
        <option value="1">Direct MyData</option>
        <option value="2">Πάροχος Ηλ.Τιμολόγησης</option>
    </SELECT></div>';
echo '</div>';




echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFPARSEIRES_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFPARSEIRES_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFPARSEIRES_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>