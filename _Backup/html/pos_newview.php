<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/pos_newview.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="POSNEWVIEW_screen" class="POSDivContents">';


echo '<div id="POSNEWVIEW_LeftDiv" class="POSDivLeftDiv">';

//echo '<div id="POSNEWVIEW_DivWaiters" class="POSDivLeftDivWaiters"></div>';
echo '<div id="POSNEWVIEW_DivOrderLines" class="POSDivOrderlinesGrid" style="left:0px;"></div>';

echo '</div>'; //end POSDivLeftDiv




echo '<div id="POSNEWVIEW_RightDiv" class="POSDivRightDiv">';
echo '<div id="POSNEWVIEW_TopDivTotals" class="POSDivRightDivTotal"><div id="POSNEWVIEW_TopDivTotalsNum" class="POSDivRightDivTotalNum">0.00</div></div>';
echo '<div id="POSNEWVIEW_DivPayOptions" class="POSDivRightDivOrderlines"></div>';
echo '</div>'; //end POSDivRightDiv




echo '<div id="POSNEWVIEW_BottomControls" class="POSDivBottomControls">';

echo '<div class="planBtn BtnSelectAll"  id="POSNEWVIEW_BtnSelectAll" style="left:210px;"></div>';
echo '<div class="planBtn BtnSelectNone"  id="POSNEWVIEW_BtnSelectNone" style="left:270px;"></div>';




echo '<div class="planBtn BtnPrint"  id="POSNEWVIEW_BtnPrintTo" style="left:400px;"></div>';




echo '<div class="planBtn BtnPayAccAll"  id="POSNEWVIEW_BtnAccAll"></div>';
echo '<div class="planBtn BtnPayAccIssued"  id="POSNEWVIEW_BtnAccIssued"></div>';
echo '<div class="planBtn BtnPayAccOrdered"  id="POSNEWVIEW_BtnAccOrdered"></div>';


echo '<div id="POSNEWVIEW_CancelBtn" class="planBtn BtnPOScancel"></div>';
echo '<div id="POSNEWVIEW_OkBtn" class="planBtn BtnPOSok"></div>';
echo '</div>'; //end POSDivBottomControls




echo '</div>'; //end POSNEWVIEW_screen





//  echo '<div id="POSNEWVIEW_LeftDiv" class="POSDivLeftDiv"></div>';



//-------------SELECT UP  END  --------------------------------------------------------


echo '</body>';
echo '</html>';


?>