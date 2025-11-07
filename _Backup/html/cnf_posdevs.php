<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_posdevs.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNF_POSDEVS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNF_POSDEVS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="CNF_POSDEVS_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="CNF_POSDEVS_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="CNF_POSDEVS_BtnDelete" ></div>';

echo '</div>';

echo '<div id="CNF_POSDEVS_Content" class="GridDiv">';

echo '</div>';






//-------------popup Window  --------------------------------------------------------
echo '<div id="CNF_POSDEVS_PopUpWindow" class="PopUpWindowData" style="height:500px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNF_POSDEVS_PUP_TopTitle" >CNF_POSDEVS</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNF_POSDEVS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Όνομα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNF_POSDEVS_PUP_name" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">ERP Code:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNF_POSDEVS_PUP_erpcode" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">MyData Def:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNF_POSDEVS_PUP_mydata" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Προτεραιότητα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNF_POSDEVS_PUP_reppr" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Κωδ.Πληρωμών ECR:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNF_POSDEVS_PUP_ecrpaycode" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">ECR Dev Name:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNF_POSDEVS_PUP_ecrpaydevname" /></div>';
echo '</div>';



/*
echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σύνηθης Ενέργεια</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNF_POSDEVS_PUP_isDirectBox">
        <SELECT id="CNF_POSDEVS_PUP_isDirect">
           <option value="1" SELECTED>Άμεση Εντολή</option>
           <option value="0" SELECTED>Φόρτωση στο POS</option>
        </SELECT></div>';
echo '</div>';
*/



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNF_POSDEVS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNF_POSDEVS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNF_POSDEVS_PUP_
//-------------poup Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>