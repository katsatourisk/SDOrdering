<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/rep_orders.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REPORDERS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="REPORDERS_BtnRefresh" ></div>';

//echo '<div class="planBtn BtnPrint"  id="REPORDERS_BtnPrint" style="left:200px"></div>';

echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="REPORDERS_DateAsked" placeholder="Date"/></div>';



echo  '<div class="GraphTopControlsSELECTBox" id="REPORDERS_postsBox" style="left:550px;"><SELECT id="REPORDERS_posts"><option value="0" SELECTED>ΟΛΑ ΤΑ ΠΟΣΤΑ</option></SELECT></div>';
echo  '<div class="GraphTopControlsSELECTBox" id="REPORDERS_tblBox" style="left:750px;"><SELECT id="REPORDERS_tbl"><option value="0" SELECTED>ΟΛΑ ΤΑ ΤΡΑΠΕΖΙΑ</option></SELECT></div>';

echo  '<div class="GraphTopControlsSELECTBox" id="REPORDERS_WaiterBox" style="left:950px;"><SELECT id="REPORDERS_Waiter"><option value="0" SELECTED>ALL WAITERS</option></SELECT></div>';






//echo '<div class="planBtn BtnAdd"  id="REPORDERS_BtnAdd" ></div>';
//echo '<div class="planBtn BtnReceipt"  id="REPORDERS_BtnReceipt" ></div>';
//echo '<div class="planBtn BtnPayment"  id="REPORDERS_BtnPayment" ></div>';

//echo '<div class="planBtn BtnPerson"  id="REPORDERS_BtnCustomer" style="left:100px"></div>';
//echo '<div class="planBtn BtnMoveTbl"  id="REPORDERS_BtnMoveTbl" ></div>';
//echo '<div class="planBtn BtnNote"  id="REPORDERS_BtnNote" style="left:300px"></div>';
//echo '<div class="planBtn BtnReceiptAll"  id="REPORDERS_BtnReceiptall"></div>';
//echo '<div class="planBtn BtnPayall"  id="REPORDERS_BtnPayAll" ></div>';
//echo '<div class="planBtn BtnPayall"  id="REPORDERS_BtnPayAll" ></div>';
//echo '<div class="planBtn BtnChangeWaiter"  id="REPORDERS_ChangeWaiter" ></div>';

//echo '<div class="planBtn BtnSend"  id="REPORDERS_BtnSend" ></div>';

//echo '<div class="planBtn BtnSelectNone"  id="REPORDERS_BtnSelectNone" style="left:400px;"></div>';
//echo '<div class="planBtn BtnSelectAll"  id="REPORDERS_BtnSelectAll" style="left:460px;"></div>';

echo '<div class="planBtn BtnPrint"  id="REPORDERS_BtnPrint" style="left:1150px;"></div>';



//echo  '<div class="GraphTopControlsSELECTBox" id="REPORDERS_postsBox" style="left:650px;"><SELECT id="REPORDERS_posts"><option value="0" SELECTED>ΟΛΑ ΤΑ ΠΟΣΤΑ</option></SELECT></div>';

echo '</div>';




echo '<div id="REPORDERS_Content" class="GridDiv" style="right:0px;">';
echo '</div>'; //end REPORDERS_Content



echo '</body>';
echo '</html>';


?>