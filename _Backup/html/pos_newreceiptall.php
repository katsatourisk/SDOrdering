<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/pos_newreceiptall.js" type="text/javascript"></script>';

echo '</head>';

echo '<body style="opacity:1;">';


echo '<div id="POSNEWRCPTALL_Content" class="POSDivOverlapContents" style="opacity:1; height:300px;">';


//echo '<div id="POSNEWRCPTALL_PopUpWindow" class="PopUpWindow" style="height:450px; top:0px; left:0px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSNEWRCPTALL_PUP_TopTitle" >Έκδοση Εκκρ.Προσωρινών Αποδείξεων</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSNEWRCPTALL_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Πόστο:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="POSNEWRCPTALL_PUP_postBox"><SELECT id="POSNEWRCPTALL_PUP_post"><option value="0" SELECTED>ΟΛΑ</option></SELECT></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Κωδικός:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="POSNEWRCPTALL_PUP_passcode" /></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSNEWRCPTALL_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEWRCPTALL_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';



//echo '</div>';
echo '</div>';  //end POSDivOverlapContents



echo '</body>';
echo '</html>';


?>