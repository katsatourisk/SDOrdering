<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/pos_newpay.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="POSNEWPAY_screen" class="POSDivContents">';


echo '<div id="POSNEWPAY_LeftDiv" class="POSDivLeftDiv">';

echo '<div id="POSNEWPAY_DivWaiters" class="POSDivLeftDivWaiters"></div>';
echo '<div id="POSNEWPAY_DivOrderLines" class="POSDivOrderlinesGrid"></div>';

echo '</div>'; //end POSDivLeftDiv




echo '<div id="POSNEWPAY_RightDiv" class="POSDivRightDiv">';
echo '<div id="POSNEWPAY_TopDivTotals" class="POSDivRightDivTotal"><div id="POSNEWPAY_TopDivTotalsNum" class="POSDivRightDivTotalNum">0.00</div></div>';
echo '<div id="POSNEWPAY_DivPayOptions" class="POSDivRightDivOrderlines"></div>';
echo '</div>'; //end POSDivRightDiv




echo '<div id="POSNEWPAY_BottomControls" class="POSDivBottomControls">';

echo '<div class="planBtn BtnSelectAll"  id="POSNEWPAY_BtnSelectAll" style="left:210px;"></div>';
echo '<div class="planBtn BtnSelectNone"  id="POSNEWPAY_BtnSelectNone" style="left:270px;"></div>';

echo '<div class="planBtn BtnPayCredit"  id="POSNEWPAY_BtnPayCredit"></div>';
echo '<div class="planBtn BtnPayCard"  id="POSNEWPAY_BtnPayCard"></div>';
echo '<div class="planBtn BtnPayCash"  id="POSNEWPAY_BtnPayCash"></div>';

echo '<div class="planBtn BtnChCustomerBottom"  id="POSNEWPAY_BtnCustomerBottom" ></div>';

echo '<div class="planBtn BtnPrint"  id="POSNEWPAY_BtnPrintPreview" style="left:730px;"></div>';



echo '<div id="POSNEWPAY_CancelBtn" class="planBtn BtnPOScancel"></div>';
echo '<div id="POSNEWPAY_OkBtn" class="planBtn BtnPOSok"></div>';
echo '</div>'; //end POSDivBottomControls




echo '</div>'; //end POSNEWPAY_screen





//  echo '<div id="POSNEWPAY_LeftDiv" class="POSDivLeftDiv"></div>';



//-------------SELECT UP  END  --------------------------------------------------------


echo '</body>';
echo '</html>';


?>