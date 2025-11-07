<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/pos_newnotblacc.js" type="text/javascript"></script>';

echo '</head>';

echo '<body style="opacity:1;">';


echo '<div id="POSNEWNOTBLACC_Content" class="POSDivOverlapContents" style="opacity:1;">';


//echo '<div id="POSNEWNOTBLACC_PopUpWindow" class="PopUpWindow" style="height:450px; top:0px; left:0px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSNEWNOTBLACC_PUP_TopTitle" >Λογαρ.Χωρίς Τραπέζι</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSNEWNOTBLACC_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Τίτλος:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="POSNEWNOTBLACC_PUP_title" /></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSNEWNOTBLACC_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEWNOTBLACC_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';



//echo '</div>';
echo '</div>';  //end POSDivOverlapContents



echo '</body>';
echo '</html>';


?>