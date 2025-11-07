<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/sales_payments.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="SALESPAY_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="SALESPAY_BtnRefresh" ></div>';

//echo '<div class="planBtn BtnAdd"  id="SALESPAY_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="SALESPAY_BtnEdit" ></div>';


//echo '<div class="planBtn BtnReceipt"  id="SALESPAY_BtnReceipt" ></div>';
//echo '<div class="planBtn BtnPayment"  id="SALESPAY_BtnPayment" ></div>';
//echo '<div class="planBtn BtnPrint"  id="SALESPAY_BtnPrint" ></div>';
//echo '<div class="planBtn BtnPerson"  id="SALESPAY_BtnCustomer" ></div>';
//echo '<div class="planBtn BtnMoveTbl"  id="SALESPAY_BtnMoveTbl" ></div>';
//echo '<div class="planBtn BtnNote"  id="SALESPAY_BtnNote"></div>';
//echo '<div class="planBtn BtnReceiptAll"  id="SALESPAY_BtnReceiptall"></div>';
//echo '<div class="planBtn BtnPayall"  id="SALESPAY_BtnPayAll" ></div>';
//echo '<div class="planBtn BtnPayall"  id="SALESPAY_BtnPayAll" ></div>';
//echo '<div class="planBtn BtnChangeWaiter"  id="SALESPAY_ChangeWaiter" ></div>';



//echo '<div class="planBtn BtnSend"  id="SALESPAY_BtnSend" ></div>';


echo  '<div class="GraphTopControlsSELECTBox" id="SALESPAY_postsBox" style="left:650px;"><SELECT id="SALESPAY_posts"><option value="0" SELECTED>ΟΛΑ ΤΑ ΠΟΣΤΑ</option></SELECT></div>';

echo '</div>';




echo '<div id="SALESPAY_Content" class="GridDiv" style="right:0px;">';
echo '</div>'; //end SALESPAY_Content







//-------------POP UP Window  --------------------------------------------------------
echo '<div id="SALESPAY_PopUpWindow" class="PopUpWindowPOSBig" style="height:350px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="SALESPAY_PUP_PayTypesTopTitle" >Πληρωμή</div>';
echo  '<div class="PopUpWindowDataTopClose" id="SALESPAY_PUP_PayTypesTopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents" id="SALESPAY_PopUpWindowContents">';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';

echo  '<div style="position:absolute; left:0px;right:130px; bottom:20px;height:50px;">';
echo '<div class="planBtn BtnPayCredit"  id="SALESPAY_PUP_BtnPayCredit" style="left:130px; "></div>';
echo '<div class="planBtn BtnPayCard"  id="SALESPAY_PUP_BtnPayCard" style="left:70px;" ></div>';
echo '<div class="planBtn BtnPayCash"  id="SALESPAY_PUP_BtnPayCash" style="left:10px;"></div>';
echo '</div>';


echo '<div id="SALESPAY_PUP_PayTypesCancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="SALESPAY_PUP_PayTypesOkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //
//-------------POP UP Window   END ----------------------------------------------------






echo '</body>';
echo '</html>';


?>