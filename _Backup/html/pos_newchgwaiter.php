<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/pos_newchgwaiter.js" type="text/javascript"></script>';

echo '</head>';

echo '<body style="opacity:1;">';


echo '<div id="POSNEWCHWTR_Content" class="POSDivOverlapContents" style="opacity:1; height:200px;">';


//echo '<div id="POSNEWCHWTR_PopUpWindow" class="PopUpWindow" style="height:450px; top:0px; left:0px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSNEWCHWTR_PUP_TopTitle" >Αλλαγή Σερβιτόρου</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSNEWCHWTR_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σερβιτόρος:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="POSNEWCHWTR_PUP_postBox"><SELECT id="POSNEWCHWTR_PUP_post"><option value="0" SELECTED>ΟΛΑ</option></SELECT></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSNEWCHWTR_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEWCHWTR_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';



//echo '</div>';
echo '</div>';  //end POSDivOverlapContents



echo '</body>';
echo '</html>';


?>