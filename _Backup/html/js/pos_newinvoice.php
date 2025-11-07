<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/pos_newinvoice.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="POSNEWINV_screen" class="POSDivContents">';


echo '<div id="POSNEWINV_LeftDiv" class="POSDivLeftDiv">';

echo '<div id="POSNEWINV_DivWaiters" class="POSDivLeftDivWaiters"></div>';
echo '<div id="POSNEWINV_DivOrderLines" class="POSDivOrderlinesGrid"></div>';

echo '</div>'; //end POSDivLeftDiv




echo '<div id="POSNEWINV_RightDiv" class="POSDivRightDiv">';
echo '<div id="POSNEWINV_TopDivTotals" class="POSDivRightDivTotal"><div id="POSNEWINV_TopDivTotalsNum" class="POSDivRightDivTotalNum">0.00</div></div>';
echo '<div id="POSNEWINV_DivOrderlines" class="POSDivRightDivOrderlines"></div>';
echo '</div>'; //end POSDivRightDiv




echo '<div id="POSNEWINV_BottomControls" class="POSDivBottomControls">';

echo '<div class="planBtn BtnSelectAll"  id="POSNEWINV_BtnSelectAll" style="left:210px;"></div>';
echo '<div class="planBtn BtnSelectNone"  id="POSNEWINV_BtnSelectNone" style="left:270px;"></div>';

echo '<div class="planBtn BtnTrash"  id="POSNEWINV_BtnTrash" style="left:350px;"></div>';

echo '<div class="planBtn BtnCustomer"  id="POSNEWINV_BtnCustomer" style="left:450px;"></div>';

echo '<div class="planBtn BtnChangePrice"  id="POSNEWINV_BtnChangePrice" style="left:550px;"></div>';
echo '<div class="planBtn BtnChangeQty"  id="POSNEWINV_BtnChangeQtyPrice" style="left:610px;"></div>';
echo '<div class="planBtn BtnSplit"  id="POSNEWINV_BtnSplit" style="left:670px;"></div>';
echo '<div class="planBtn BtnPrint"  id="POSNEWINV_BtnPrintPreview" style="left:730px;"></div>';


echo '<div id="POSNEWINV_CancelBtn" class="planBtn BtnPOScancel"></div>';
echo '<div id="POSNEWINV_OkBtn" class="planBtn BtnPOSok"></div>';
echo '</div>'; //end POSDivBottomControls




echo '</div>'; //end POSNEWINV_screen





//  echo '<div id="POSNEWINV_LeftDiv" class="POSDivLeftDiv"></div>';



//-------------POP UP Window  --------------------------------------------------------
echo '<div id="POSNEWINV_PopUpWindow" class="PopUpWindowPOSBig" style="height:220px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSNEWINV_PUP_TopTitle" >Price</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSNEWINV_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowPOSBigFormLine" style="height:20px;">';
echo '</div>';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSNEWINV_PUP_InputTitle" >Νέα Αξία:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSNEWINV_PUP_inputval" style="text-align:center"/></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSNEWINV_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEWINV_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //OSNEWREMARKS_PUP_
//-------------POP UP Window   END ----------------------------------------------------




//-------------POP UP Window  --------------------------------------------------------
echo '<div id="POSNEWINV_PUP_QTYWindow" class="PopUpWindowPOSBig" style="height:350px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSNEWINV_PUP_QTYTopTitle" >Qty-Price</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSNEWINV_PUP_QTYTopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSNEWINV_PUP_QTYInputTitle" >Ποσότητα:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSNEWINV_PUP_QTYqtyval" style="text-align:center"/></div>';
echo '</div>';

echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSNEWINV_PUP_QTYInputTitle" >Τιμή Μονάδας:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSNEWINV_PUP_QTYitemval" style="text-align:center"/></div>';
echo '</div>';

echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSNEWINV_PUP_QTYInputTitle" >Αξία:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSNEWINV_PUP_QTYtotalval" style="text-align:center"/></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSNEWINV_PUP_QTYCancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEWINV_PUP_QTYOkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //OSNEWREMARKS_PUP_
//-------------POP UP Window   END ----------------------------------------------------



//-------------SELECT UP  Window  --------------------------------------------------------
echo '<div id="POSNEWINV_PUP_BottomSELECTWindow" class="BottomSelectionContainer">';
echo '</div>';   //


//-------------SELECT UP  END  --------------------------------------------------------


echo '</body>';
echo '</html>';


?>