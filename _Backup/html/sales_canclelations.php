<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/sales_canclelations.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="SALESCANCEL_TopControls" class="GraphTopControls">';


echo '<div class="GraphTopControlsHalfInput"  style="left:10px; top:2px;"><input type="text" id="SALESCANCEL_DateAsked" placeholder="Date From"/></div>';
echo '<div class="GraphTopControlsHalfInput"  style="left:140px;  top:2px;"><input type="text" id="SALESCANCEL_ToDateAsked" placeholder="Date To"/></div>';
echo '<div class="MainPlanSelect" id="SALESCANCEL_ParSeiraBox" style="left:10px;top:30px"> <SELECT id="SALESCANCEL_ParSeira">  <option value="%">ALL</option> </SELECT></div>';
echo '<div class="MainPlanSelect" id="SALESCANCEL_postsBox" style="left:140px; top:30px;"> <SELECT id="SALESCANCEL_posts">  <option value="%">ALL</option> </SELECT></div>';
echo '<div class="MainPlanSelect" id="SALESCANCEL_tblBox" style="left:270px; top:30px;"> <SELECT id="SALESCANCEL_tbl">  <option value="%">ALL</option> </SELECT></div>';



echo '<div class="GraphTopControlsLabel"  style="left:450px; top:35px;width:100px;">Ακύρωση Αρ.Απόδ:</div>';
echo '<div class="GraphTopControlsHalfInput"  style="left:555px; top:30px;"><input type="text" id="SALESCANCEL_APLtoCancel" placeholder="0"/></div>';



echo  '<div class="GraphTopControlsSELECTBox" id="SALESCANCEL_ActionBox" style="left:950px;">
    <SELECT id="SALESCANCEL_Action"><option value="0" SELECTED>NO ACTION</option>
    <option value="1">ΕΚΔ.ΑΚΥΡ.-ΠΙΣΤΩΤΙΚΟΥ</option></SELECT></div>';


echo '<div class="planBtn BtnTrash"  id="SALESCANCEL_BtnTrash" style="left:1150px;"></div>';


echo '<div class="planBtn BtnRefresh"  id="SALESCANCEL_BtnRefresh" ></div>';




//echo '<div class="planBtn BtnPrint"  id="SALESCANCEL_BtnPrint" style="left:200px"></div>';




//echo '<div class="planBtn BtnAdd"  id="SALESCANCEL_BtnAdd" ></div>';
//echo '<div class="planBtn BtnReceipt"  id="SALESCANCEL_BtnReceipt" ></div>';
//echo '<div class="planBtn BtnPayment"  id="SALESCANCEL_BtnPayment" ></div>';

//echo '<div class="planBtn BtnPerson"  id="SALESCANCEL_BtnCustomer" style="left:100px"></div>';
//echo '<div class="planBtn BtnMoveTbl"  id="SALESCANCEL_BtnMoveTbl" ></div>';
//echo '<div class="planBtn BtnNote"  id="SALESCANCEL_BtnNote" style="left:300px"></div>';
//echo '<div class="planBtn BtnReceiptAll"  id="SALESCANCEL_BtnReceiptall"></div>';
//echo '<div class="planBtn BtnPayall"  id="SALESCANCEL_BtnPayAll" ></div>';
//echo '<div class="planBtn BtnPayall"  id="SALESCANCEL_BtnPayAll" ></div>';
//echo '<div class="planBtn BtnChangeWaiter"  id="SALESCANCEL_ChangeWaiter" ></div>';

//echo '<div class="planBtn BtnSend"  id="SALESCANCEL_BtnSend" ></div>';

//echo '<div class="planBtn BtnSelectNone"  id="SALESCANCEL_BtnSelectNone" style="left:400px;"></div>';
//echo '<div class="planBtn BtnSelectAll"  id="SALESCANCEL_BtnSelectAll" style="left:460px;"></div>';




//echo  '<div class="GraphTopControlsSELECTBox" id="SALESCANCEL_postsBox" style="left:650px;"><SELECT id="SALESCANCEL_posts"><option value="0" SELECTED>ΟΛΑ ΤΑ ΠΟΣΤΑ</option></SELECT></div>';

echo '</div>';




echo '<div id="SALESCANCEL_Content" class="GridDiv" style="right:0px;">';
echo '</div>'; //end SALESCANCEL_Content



echo '</body>';
echo '</html>';


?>