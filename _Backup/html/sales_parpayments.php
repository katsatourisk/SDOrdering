<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/sales_parpayments.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="SALESPARPAY_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="SALESPARPAY_BtnRefresh" ></div>';

//echo '<div class="planBtn BtnAdd"  id="SALESPARPAY_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="SALESPARPAY_BtnEdit" style="left:960px"></div>';



echo '<div class="GraphTopControlsHalfInput"  style="left:10px; top:2px;"><input type="text" id="SALESPARPAY_DateAsked" placeholder="Date From"/></div>';
echo '<div class="GraphTopControlsHalfInput"  style="left:140px;  top:2px;"><input type="text" id="SALESPARPAY_ToDateAsked" placeholder="Date To"/></div>';

echo '<div class="MainPlanSelect" id="SALESPARPAY_ParSeiraBox" style="left:10px;top:30px"> <SELECT id="SALESPARPAY_ParSeira">  <option value="%">ALL</option> </SELECT></div>';
echo '<div class="MainPlanSelect" id="SALESPARPAY_tblBox" style="left:140px; top:30px;"> <SELECT id="SALESPARPAY_tbl">  <option value="%">ALL</option> </SELECT></div>';

//echo '<div class="MainPlanSelect" id="SALESPARPAY_paytypeBox" style="left:140px; top:30px;"> <SELECT id="SALESPARPAY_paytype">  <option value="%">ALL</option> </SELECT></div>';
//echo '<div class="MainPlanSelect" id="SALESPARPAY_tblBox" style="left:270px; top:30px;"> <SELECT id="SALESPARPAY_tbl">  <option value="%">ALL</option> </SELECT></div>';

/*
echo '<div class="GraphTopControlsLabel"  style="left:450px; top:10px;width:100px;">Ποσό από:</div>';
echo '<div class="GraphTopControlsHalfInput"  style="left:555px; top:10px;"><input type="text" id="SALESPARPAY_minval" value="0"/></div>';
echo '<div class="GraphTopControlsLabel"  style="left:450px; top:35px;width:100px;">Ποσό έως:</div>';
echo '<div class="GraphTopControlsHalfInput"  style="left:555px; top:30px;"><input type="text" id="SALESPARPAY_maxval" value="9999"/></div>';
*/
//echo '<div class="planBtn BtnSend"  id="SALESPARPAY_BtnSend" ></div>';

echo '</div>';




echo '<div id="SALESPARPAY_Content" class="GridDiv" style="right:0px;">';
echo '</div>'; //end SALESPARPAY_Content








//-------------POP UP Window  --------------------------------------------------------
echo '<div id="SALESPARPAY_PopUpWindow" class="PopUpWindowPOSBig" style="height:450px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="SALESPARPAY_PUP_PayTypesTopTitle" >Πληρωμή</div>';
echo  '<div class="PopUpWindowDataTopClose" id="SALESPARPAY_PUP_PayTypesTopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents" id="SALESPARPAY_PopUpWindowContents">';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';

/*
echo  '<div style="position:absolute; left:0px;right:130px; bottom:20px;height:50px;">';
echo '<div class="planBtn BtnPayCredit"  id="SALESPARPAY_PUP_BtnPayCredit" style="left:130px; "></div>';
echo '<div class="planBtn BtnPayCard"  id="SALESPARPAY_PUP_BtnPayCard" style="left:70px;" ></div>';
echo '<div class="planBtn BtnPayCash"  id="SALESPARPAY_PUP_BtnPayCash" style="left:10px;"></div>';
echo '</div>';
*/

echo '<div id="SALESPARPAY_PUP_PayTypesCancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="SALESPARPAY_PUP_PayTypesOkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //
//-------------POP UP Window   END ----------------------------------------------------






echo '</body>';
echo '</html>';


?>