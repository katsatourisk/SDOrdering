<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/pos_newpoppay.js" type="text/javascript"></script>';

echo '</head>';

echo '<body style="opacity:1;">';


echo '<div id="POSNEWPOPPAY_Content" class="POSDivOverlapContents" style="opacity:1;top:20px; height:550px;">';


//echo '<div id="POSNEWPOPPAY_PopUpWindow" class="PopUpWindow" style="height:450px; top:0px; left:0px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSNEWPOPPAY_PUP_TopTitle" >Εξόφληση</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSNEWPOPPAY_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div  id="POSNEWPOPPAY_PUP_PopUpWindowDataContents"   class="PopUpWindowDataContents">';







echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';

echo  '<div style="position:absolute; left:0px;right:130px; bottom:20px;height:50px;">';
echo '<div class="planBtn BtnPayCredit"  id="POSNEWPOPPAY_BtnPayCredit" style="left:130px; "></div>';
echo '<div class="planBtn BtnPayCard"  id="POSNEWPOPPAY_BtnPayCard" style="left:70px;" ></div>';
echo '<div class="planBtn BtnPayCash"  id="POSNEWPOPPAY_BtnPayCash" style="left:10px;"></div>';
echo '</div>';

echo '<div id="POSNEWPOPPAY_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEWPOPPAY_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';



//echo '</div>';
echo '</div>';  //end POSDivOverlapContents



echo '</body>';
echo '</html>';


?>