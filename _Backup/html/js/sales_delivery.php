<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/sales_delivery.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="SALES2_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="SALES2_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="SALES2_BtnAdd" ></div>';
echo '<div class="planBtn BtnPerson"  id="SALES2_BtnCustomer" style="left:100px"></div>';
echo '<div class="planBtn BtnAddMany"  id="SALES2_BtnAddExtraOrder" style="left:180px;" ></div>';
echo '<div class="planBtn BtnPrint"  id="SALES2_BtnPrint" style="left:260px"></div>';
echo '<div class="planBtn BtnNote"  id="SALES2_BtnNote" style="left:330px"></div>';



//echo '<div class="planBtn BtnReceipt"  id="SALES2_BtnReceipt" ></div>';
//echo '<div class="planBtn BtnPayment"  id="SALES2_BtnPayment" ></div>';
//echo '<div class="planBtn BtnMoveTbl"  id="SALES2_BtnMoveTbl" ></div>';




//echo '<div class="planBtn BtnReceiptAll"  id="SALES2_BtnReceiptall"></div>';
//echo '<div class="planBtn BtnPayall"  id="SALES2_BtnPayAll" ></div>';
//echo '<div class="planBtn BtnPayall"  id="SALES2_BtnPayAll" ></div>';
//echo '<div class="planBtn BtnChangeWaiter"  id="SALES2_ChangeWaiter" ></div>';

//echo '<div class="planBtn BtnSend"  id="SALES2_BtnSend" ></div>';

echo '<div class="planBtn BtnSelectNone"  id="SALES2_BtnSelectNone" style="left:400px;"></div>';
echo '<div class="planBtn BtnSelectAll"  id="SALES2_BtnSelectAll" style="left:460px;"></div>';

echo '<div class="planBtn BtnTrash"  id="SALES2_BtnTrash" style="left:540px;"></div>';
echo '<div class="planBtn BtnPrintDeliveryNote"  id="SALES2_BtnPrintDeliveryNote" style="left:620px;"></div>';


echo '<div class="GraphTopControlsInput"  style="left:750px;"><input type="text" id="SALES2_SearchFilter" placeholder="Search Filter"/></div>';



//echo  '<div class="GraphTopControlsSELECTBox" id="SALES2_postsBox" style="left:650px;"><SELECT id="SALES2_posts"><option value="0" SELECTED>ΟΛΑ ΤΑ ΠΟΣΤΑ</option></SELECT></div>';

echo '</div>';




echo '<div id="SALES2_Content" class="GridDiv" style="right:255px;">';
echo '</div>'; //end SALES2_Content



echo '<div id="SALES2_Content2" class="GridDivRight" style="width:250px;">';

//echo '<div class="GridDivRightTitle" >Τραπέζι:</div>';
//echo '<div class="GridDivRightBox"  id="SALES2_SelTblName" style="top:30px; height:40px; font-size:38px;">35</div>';
//echo '<div class="GridDivRightTitle" style="top:90px;">Σύνολα:</div>';

//echo '<div class="GridDivRightTotalsBox"  id="SALES2_SelTbltotal" style="top:90px; height:60px; font-size:30px; font-weight:bold; font-family: DigitalFont; ">142.58</div>';

//echo '<div class="GridDivRightTotalsBox">';
//echo '<div class="GridDivRightTotalsBoxTotalNum"  id="SALES2_SelTbltotal">342.58</div>';
//echo '<div class="GridDivRightTotalsBoxTotalBeginTime"  id="SALES2_SelTbltotalBeginTime">15:45</div>';
//echo '<div class="GridDivRightTotalsBoxTotalBalance"  id="SALES2_SelTbltotalBalance">342.58</div>';
//echo '</div>';

echo '<div class="GridDivRightTitle" style="top:0px;">Delivery Boy:</div>';
echo '<div class="GridDivRightBox"  id="SALES2_Waiters" style="top:30px;bottom:80px"></div>';
//echo '<div class="GridDivRightBox"  id="SALES2_GoBox" style="top:0px; height:70px;bottom:5px;"></div>';

//echo '<div id="SALES2_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="SALES2_OkBtn" class="PopUpWindowOK" style="right:100px;"></div>';

echo '</div>';  //end SALES2_Content2

echo '</body>';
echo '</html>';


?>