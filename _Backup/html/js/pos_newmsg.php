<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/pos_newmsg.js" type="text/javascript"></script>';

echo '</head>';

echo '<body style="opacity:1;">';


echo '<div id="POSNEWMSG_Content" class="POSDivOverlapContents" style="opacity:1;">';


//echo '<div id="POSNEWMSG_PopUpWindow" class="PopUpWindow" style="height:450px; top:0px; left:0px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSNEWMSG_PUP_TopTitle" >Αποστολή Μηνύματος</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSNEWMSG_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Εκτυπωτής:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="POSNEWMSG_PUP_destPrBox"><SELECT id="POSNEWMSG_PUP_destPr"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Τίτλος:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="POSNEWMSG_PUP_title" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine" style="height:140px;">';
echo '<div class="PopUpWindowFormLineTitle">Κείμενο:</div>';
echo  '<textarea class="PopUpWindowFormLineTextArea4" id="POSNEWMSG_PUP_notes"  rows="7" cols="34"  value="" style="font-size:16px;height:110px;"></textarea>' ;
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSNEWMSG_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEWMSG_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';



//echo '</div>'; 
echo '</div>';  //end POSDivOverlapContents



echo '</body>';
echo '</html>';


?>