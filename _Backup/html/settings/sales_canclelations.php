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

echo '<div class="planBtn BtnTrash"  id="SALESCANCEL_BtnTrash" style="left:650px;"></div>';


//echo  '<div class="GraphTopControlsSELECTBox" id="SALESCANCEL_postsBox" style="left:650px;"><SELECT id="SALESCANCEL_posts"><option value="0" SELECTED>ΟΛΑ ΤΑ ΠΟΣΤΑ</option></SELECT></div>';

echo '</div>';




echo '<div id="SALESCANCEL_Content" class="GridDiv" style="right:0px;">';
echo '</div>'; //end SALESCANCEL_Content



echo '</body>';
echo '</html>';


?>