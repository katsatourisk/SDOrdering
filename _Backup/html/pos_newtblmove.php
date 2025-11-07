<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/pos_newtblmove.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="POSNEWTBLMV_screen" class="POSDivContents">';


echo '<div id="POSNEWTBLMV_LeftDiv" class="POSDivLeftDiv" style="right:395px;">';

//echo '<div id="POSNEWTBLMV_DivWaiters" class="POSDivLeftDivWaiters"></div>';
echo '<div id="POSNEWTBLMV_DivOrderLines" class="POSDivOrderlinesGrid" style="left:0px;"></div>';

echo '</div>'; //end POSDivLeftDiv




echo '<div id="POSNEWTBLMV_RightDiv" class="POSDivRightDiv" style="width:390px;">';
echo '<div id="POSNEWTBLMV_TopDivTotals" class="POSDivRightDivTotal"><div id="POSNEWTBLMV_TopDivTotalsNum" class="POSDivRightDivTotalNum">0.00</div></div>';
echo '<div id="POSNEWTBLMV_DivMvToTbl" class="POSDivRightDivOrderlines"></div>';
echo '</div>'; //end POSDivRightDiv




echo '<div id="POSNEWTBLMV_BottomControls" class="POSDivBottomControls">';

echo '<div class="planBtn BtnSelectAll"  id="POSNEWTBLMV_BtnSelectAll" style="left:210px;"></div>';
echo '<div class="planBtn BtnSelectNone"  id="POSNEWTBLMV_BtnSelectNone" style="left:270px;"></div>';

//echo '<div class="planBtn BtnPayAccAll"  id="POSNEWTBLMV_BtnAccAll"></div>';
//echo '<div class="planBtn BtnPayAccIssued"  id="POSNEWTBLMV_BtnAccIssued"></div>';
//echo '<div class="planBtn BtnPayAccOrdered"  id="POSNEWTBLMV_BtnAccOrdered"></div>';


echo '<div id="POSNEWTBLMV_CancelBtn" class="planBtn BtnPOScancel"></div>';
echo '<div id="POSNEWTBLMV_OkBtn" class="planBtn BtnPOSok"></div>';
echo '</div>'; //end POSDivBottomControls




echo '</div>'; //end POSNEWTBLMV_screen





//  echo '<div id="POSNEWTBLMV_LeftDiv" class="POSDivLeftDiv"></div>';



//-------------SELECT UP  END  --------------------------------------------------------


echo '</body>';
echo '</html>';


?>