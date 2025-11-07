<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/sales_takeaway.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="SALES3_screen" class="POSDivContents">';


echo '<div id="SALES3_LeftDiv" class="POSDivLeftDiv">';

echo '<div id="SALES3_TopDiv" class="POSDivLeftTopDiv">';
echo '<div id="SALES3_TopDivWaiters" class="POSDivLeftDivWaiters"></div>';
echo '<div id="SALES3_TopDivGroups" class="POSDivLeftDivGroups"></div>';
echo '<div id="SALES3_TopDivCategs" class="POSDivLeftDivCategs"></div>';
echo '</div>'; //end POSDivLeftTopDiv

echo '<div id="SALES3_ItemsDiv" class="POSDivLeftBottomDiv">';
echo '</div>'; //end POSDivLeftBottomDiv

echo '</div>'; //end POSDivLeftDiv




echo '<div id="SALES3_RightDiv" class="POSDivRightDiv">';


echo '<div id="SALES3_TopDivTotals" class="POSDivRightDivTotal"><div id="SALES3_TopDivTotalsNum" class="POSDivRightDivTotalNum">0.00</div></div>';



echo '<div id="SALES3_DivOrderlines" class="POSDivRightDivOrderlines"  style="height:480px;"></div>';


echo '<div id="SALES3_DivPayOptions" class="POSDivRightDivOrderlines"  style="top:610px; overflow-y:auto">';

echo  '<div  class="POSDivPayGridItem">';
echo '<div class="POSDivPayGridItemName">ΜΕΤΡΗΤΑ</div>';
echo '<div class="POSDivPayGridItemNotes"></div>';
echo '<div class="POSDivPayGridItemPrice">300.00</div>';
echo '</div>';


echo '<div  class="POSDivPayGridItem">';
echo '<div class="POSDivPayGridItemName">ΚΑΡΤΑ 1</div>';
echo '<div class="POSDivPayGridItemNotes">Tips: 0.00</div>';
echo '<div class="POSDivPayGridItemPrice">350.00</div>';
echo '</div>';

echo '</div>'; //end SALES3_DivPayOptions




echo '</div>'; //end POSDivRightDiv








echo '<div id="SALES3_BottomControls" class="POSDivBottomControls">';

echo '<div id="SALES3_ChosenCustomerName" style="left:10px;top20px;width:150px;font-color:white;font-size: 14px; "></div>';


echo '<div class="planBtn BtnParGroup"  id="SALES3_BtnSelectParGroup" style="left:180px;"></div>';


echo '<div class="planBtn BtnLastCustomerOrder"  id="SALES3_BtnLastCustomerOrder" ></div>';
echo '<div class="planBtn BtnNotesBottom"  id="SALES3_BtnOrderNotesBottom" ></div>';

echo '<div class="planBtn BtnChCustomerBottom"  id="SALES3_BtnCustomerBottom" ></div>';
echo '<div class="planBtn BtnPricelist"  id="SALES3_BtnPriceList" ></div>';
//  echo '<div class="planBtn BtnOrder"  id="SALES3_BtnChangeOrder" ></div>';

echo '<div class="planBtn BtnChangePrice"  id="SALES3_BtnChangePrice" ></div>';
echo '<div class="planBtn BtnChangeQty"  id="SALES3_BtnChangeQtyPrice" ></div>';



echo '<div class="planBtn BtnTrash"  id="SALES3_BtnTrash" ></div>';
echo '<div class="planBtn BtnQtyPlus"  id="SALES3_BtnQtyPlus" ></div>';
echo '<div class="planBtn BtnQtyMinus"  id="SALES3_BtnQtyMinus" ></div>';
echo '<div class="planBtn BtnExtras"  id="SALES3_BtnExtras" style="right:260px;"></div>';


echo '<div class="planBtn BtnPayCard"  id="SALES3_BtnPayCard" style="right:180px; "></div>';


echo '<div id="SALES3_CancelBtn" class="planBtn BtnPOScancel" style="right:100px;"></div>';
echo '<div id="SALES3_OkBtn" class="planBtn BtnPOSok"></div>';
echo '</div>'; //end POSDivBottomControls




echo '</div>'; //end SALES3_screen
















//  echo '<div id="SALES3_LeftDiv" class="POSDivLeftDiv"></div>';






//-------------POP UP Window  --------------------------------------------------------
echo '<div id="SALES3_PopUpWindow" class="PopUpWindowPOSBig" style="height:220px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="SALES3_PUP_TopTitle" >Price</div>';
echo  '<div class="PopUpWindowDataTopClose" id="SALES3_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowPOSBigFormLine" style="height:20px;">';
echo '</div>';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="SALES3_PUP_InputTitle" >Νέα Αξία:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="SALES3_PUP_inputval" style="text-align:center"/></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="SALES3_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="SALES3_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //OSNEWREMARKS_PUP_
//-------------POP UP Window   END ----------------------------------------------------








//-------------POP UP Window  --------------------------------------------------------
echo '<div id="SALES3_PUP_QTYWindow" class="PopUpWindowPOSBig" style="height:350px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="SALES3_PUP_QTYTopTitle" >Qty-Price</div>';
echo  '<div class="PopUpWindowDataTopClose" id="SALES3_PUP_QTYTopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="SALES3_PUP_QTYInputTitle" >Ποσότητα:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="SALES3_PUP_QTYqtyval" style="text-align:center"/></div>';
echo '</div>';

echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="SALES3_PUP_QTYInputTitle" >Τιμή Μονάδας:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="SALES3_PUP_QTYitemval" style="text-align:center"/></div>';
echo '</div>';

echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="SALES3_PUP_QTYInputTitle" >Αξία:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="SALES3_PUP_QTYtotalval" style="text-align:center"/></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="SALES3_PUP_QTYCancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="SALES3_PUP_QTYOkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //OSNEWREMARKS_PUP_
//-------------POP UP Window   END ----------------------------------------------------













//-------------SELECT UP  Window  --------------------------------------------------------
echo '<div id="SALES3_PUP_BottomSELECTWindow" class="BottomSelectionContainer">';
echo '</div>';   //



echo '<div id="SALES3_PUP_BottomSELECTWindowParGroup" class="BottomSelectionContainer"  style="left:180px;">';
echo '</div>'; 
//
//-------------SELECT UP  END  --------------------------------------------------------











//-------------POP UP Window  Notes --------------------------------------------------------
echo '<div id="SALES3_PopUpOrderNotesWindow" class="PopUpWindowPOSBig" style="height:320px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="SALES3_PUPOrderNotes_TopTitle" >Order Remarks</div>';
echo  '<div class="PopUpWindowDataTopClose" id="SALES3_PUPOrderNotes_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowPOSBigFormLine" style="height:20px;">';
echo '</div>';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="SALES3_PUPOrderNotes_InputTitle" >Order Remarks:</div>';
echo  '<textarea class="PopUpWindowFormLineTextArea4" id="SALES3_PUPOrderNotes_Notes"  rows="6" cols="45"  value="" style="font-size:16px;height:100px;"></textarea>' ;
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="SALES3_PUPOrderNotes_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="SALES3_PUPOrderNotes_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //OSNEWREMARKS_PUP_
//-------------POP UP Window   END ----------------------------------------------------






















//##############################################################################3333






//----------------PAYMENTS cards POP UP WINDOW --------------------------------------

echo '<div id="SALES3_PUPPAYCARD_Window" class="PopUpWindowPOSBig" style="height:260px;">';

echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="SALES3_PUPPAYCARD_TopTitle" >Payments</div>';
echo  '<div class="PopUpWindowDataTopClose" id="SALES3_PUPPAYCARD_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Pay Device:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="SALES3_PUPPAYCARD_PayDevBox"><SELECT id="SALES3_PUPPAYCARD_PayDev"><option value="0" SELECTED>None</option></SELECT></div>';

echo '<div class="PopUpFormLineTotal"><div id="SALES3_PUPPAYCARD_Total" class="PopUpFormLineTotalNum">0.00</div></div>';


echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">Ποσό:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="SALES3_PUPPAYCARD_Ammount" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">Tips:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type="text" id="SALES3_PUPPAYCARD_Tips" /></div>';


echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">Round:</div>';
echo '<div class="planBtn4040  Btn40pxNum1"   id="SALES3_PUPPAYCARD_RoundTipsTo1" ></div>';
echo '<div class="planBtn4040  Btn40pxNum2"   id="SALES3_PUPPAYCARD_RoundTipsTo2" ></div>';
echo '<div class="planBtn4040  Btn40pxNum5"   id="SALES3_PUPPAYCARD_RoundTipsTo5" ></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="SALES3_PUPPAYCARD_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="SALES3_PUPPAYCARD_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';
//----------------PAYMENTS CARDS POP UP WINDOW  END--------------------------------------









echo '</body>';
echo '</html>';


?>