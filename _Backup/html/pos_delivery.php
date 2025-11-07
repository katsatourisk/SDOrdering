<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/pos_delivery.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="POSDLVR_screen" class="POSDivContents">';


echo '<div id="POSDLVR_LeftDiv" class="POSDivLeftDiv">';

echo '<div id="POSDLVR_TopDiv" class="POSDivLeftTopDiv">';
echo '<div id="POSDLVR_TopDivWaiters" class="POSDivLeftDivWaiters"></div>';
echo '<div id="POSDLVR_TopDivGroups" class="POSDivLeftDivGroups"></div>';
echo '<div id="POSDLVR_TopDivCategs" class="POSDivLeftDivCategs"></div>';
echo '</div>'; //end POSDivLeftTopDiv

echo '<div id="POSDLVR_ItemsDiv" class="POSDivLeftBottomDiv">';
echo '</div>'; //end POSDivLeftBottomDiv

echo '</div>'; //end POSDivLeftDiv




echo '<div id="POSDLVR_RightDiv" class="POSDivRightDiv">';
echo '<div id="POSDLVR_TopDivTotals" class="POSDivRightDivTotal"><div id="POSDLVR_TopDivTotalsNum" class="POSDivRightDivTotalNum">0.00</div></div>';

echo '<div id="POSDLVR_DivOrderlines" class="POSDivRightDivOrderlines" style="height:480px;"></div>';

echo '<div id="POSDLVR_DivPayOptions" class="POSDivRightDivOrderlines"  style="top:610px; overflow-y:auto">';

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

echo '</div>'; //end POSDLVR_DivPayOptions



echo '</div>'; //end POSDivRightDiv




echo '<div id="POSDLVR_BottomControls" class="POSDivBottomControls">';


echo '<div class="planBtn BtnParGroup"  id="POSDLVR_BtnSelectParGroup" style="left:180px;"></div>';



echo '<div class="planBtn BtnQtyPlus"  id="POSDLVR_BtnQtyPlus" ></div>';
echo '<div class="planBtn BtnQtyMinus"  id="POSDLVR_BtnQtyMinus" ></div>';
echo '<div class="planBtn BtnTrash"  id="POSDLVR_BtnTrash" ></div>';

echo '<div class="planBtn BtnChangePrice"  id="POSDLVR_BtnChangePrice" ></div>';
echo '<div class="planBtn BtnChangeQty"  id="POSDLVR_BtnChangeQtyPrice" ></div>';
echo '<div class="planBtn BtnOrder"  id="POSDLVR_BtnChangeOrder" ></div>';
echo '<div class="planBtn BtnPricelist"  id="POSDLVR_BtnPriceList" ></div>';
echo '<div class="planBtn BtnChCustomerBottom"  id="POSDLVR_BtnCustomerBottom" ></div>';

echo '<div class="planBtn BtnClockBottom"  id="POSDLVR_BtnClockBottom" ></div>';
echo '<div class="planBtn BtnPickedByWhom"  id="POSDLVR_BtnPickedByWhom" ></div>';

echo '<div class="planBtn BtnNotesBottom"  id="POSDLVR_BtnOrderNotesBottom" ></div>';

echo '<div class="planBtn BtnLastCustomerOrder"  id="POSDLVR_BtnLastCustomerOrder" ></div>';

echo '<div id="POSDLVR_ChosenCustomerName" style="left:10px;top20px;width:150px;font-color:white;font-size: 14px; "></div>';




echo '<div class="planBtn BtnExtras"  id="POSDLVR_BtnExtras"  style="right:260px;" ></div>';
echo '<div class="planBtn BtnPayCard"  id="POSDLVR_BtnPayCard" style="right:180px; "></div>';



echo '<div id="POSDLVR_CancelBtn" class="planBtn BtnPOScancel"></div>';
echo '<div id="POSDLVR_OkBtn" class="planBtn BtnPOSok"></div>';
echo '</div>'; //end POSDivBottomControls




echo '</div>'; //end POSDLVR_screen





//  echo '<div id="POSDLVR_LeftDiv" class="POSDivLeftDiv"></div>';



//-------------POP UP Window  --------------------------------------------------------
echo '<div id="POSDLVR_PopUpWindow" class="PopUpWindowPOSBig" style="height:220px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSDLVR_PUP_TopTitle" >Price</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSDLVR_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowPOSBigFormLine" style="height:20px;">';
echo '</div>';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSDLVR_PUP_InputTitle" >Νέα Αξία:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSDLVR_PUP_inputval" style="text-align:center"/></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSDLVR_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSDLVR_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //OSNEWREMARKS_PUP_
//-------------POP UP Window   END ----------------------------------------------------




//-------------POP UP Window  --------------------------------------------------------
echo '<div id="POSDLVR_PUP_QTYWindow" class="PopUpWindowPOSBig" style="height:350px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSDLVR_PUP_QTYTopTitle" >Qty-Price</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSDLVR_PUP_QTYTopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSDLVR_PUP_QTYInputTitle" >Ποσότητα:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSDLVR_PUP_QTYqtyval" style="text-align:center"/></div>';
echo '</div>';

echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSDLVR_PUP_QTYInputTitle" >Τιμή Μονάδας:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSDLVR_PUP_QTYitemval" style="text-align:center"/></div>';
echo '</div>';

echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSDLVR_PUP_QTYInputTitle" >Αξία:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSDLVR_PUP_QTYtotalval" style="text-align:center"/></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSDLVR_PUP_QTYCancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSDLVR_PUP_QTYOkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //OSNEWREMARKS_PUP_
//-------------POP UP Window   END ----------------------------------------------------



//-------------SELECT UP  Window  --------------------------------------------------------
echo '<div id="POSDLVR_PUP_BottomSELECTWindow" class="BottomSelectionContainer">';
echo '</div>';   //




echo '<div id="POSDLVR_PUP_BottomSELECTWindowParGroup" class="BottomSelectionContainer"  style="left:180px;">';
echo '</div>';   //
//-------------SELECT UP  END  --------------------------------------------------------








//-------------POP UP Window  Notes --------------------------------------------------------
echo '<div id="POSDLVR_PopUpOrderNotesWindow" class="PopUpWindowPOSBig" style="height:320px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSDLVR_PUPOrderNotes_TopTitle" >Order Remarks</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSDLVR_PUPOrderNotes_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowPOSBigFormLine" style="height:20px;">';
echo '</div>';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSDLVR_PUPOrderNotes_InputTitle" >Order Remarks:</div>';
echo  '<textarea class="PopUpWindowFormLineTextArea4" id="POSDLVR_PUPOrderNotes_Notes"  rows="6" cols="45"  value="" style="font-size:16px;height:100px;"></textarea>' ;
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSDLVR_PUPOrderNotes_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSDLVR_PUPOrderNotes_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //OSNEWREMARKS_PUP_
//-------------POP UP Window   END ----------------------------------------------------













//-------------POP UP Window  SCEDULE ORDER --------------------------------------------------
echo '<div id="POSDLVR_PopUpWindowFutureOrder" class="PopUpWindowPOSBig" style="height:350px;">';

echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSDLVR_PUP_FutureOrderTopTitle" >Price</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSDLVR_PUP_FutureOrderTopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSDLVR_PUP_FURUTEDATE" >Ημερομηνία:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSDLVR_PUP_FURUTEDATE_inputval" style="text-align:center"/></div>';
echo '</div>';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSDLVR_PUP_FURUTETIME" >Ώρα:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSDLVR_PUP_FURUTETIME_inputval" style="text-align:center"/></div>';
echo '</div>';


echo '<div class="PopUpWindowPOSBigFormLine" >';
echo '<div class="PopUpWindowPOSBigFormLineTitle">Επιβεβαίωση:</div>';
echo'<label class="switch"><input type="checkbox" id="ITEMS_PUP_FUTURECHECKOK"><span class="slider round"></span></label>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSDLVR_PUP_FutureOrdeCancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSDLVR_PUP_FutureOrdeOkBtn" class="PopUpWindowOK"></div>';
echo '</div>';




echo '</div>';   //

//***************************************************************









//-------------POP UP Window  Picked By --------------------------------------------------------
echo '<div id="POSDLVR_PopUpOrderPickedByWindow" class="PopUpWindowPOSBig" style="height:240px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSDLVR_PUPOrderPickedBy_TopTitle" >ΠΑΡΑΛΑΒΗ</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSDLVR_PUPOrderPickedBy_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowPOSBigFormLine" style="height:20px;">';
echo '</div>';



echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle">Παραλαβή:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT"><SELECT id="POSDLVR_SELECT_PUPOrderPickedBy"><option value="0" SELECTED>Delivery boy</option><option value="1">ΑΠΟ ΠΕΛΑΤΗ</option></SELECT></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSDLVR_PUPOrderPickedBy_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSDLVR_PUPOrderPickedBy_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //OSNEWREMARKS_PUP_
//-------------POP UP Window   END ----------------------------------------------------






//##############################################################################3333






//----------------PAYMENTS cards POP UP WINDOW --------------------------------------

echo '<div id="POSDLVR_PUPPAYCARD_Window" class="PopUpWindowPOSBig" style="height:260px;">';

echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSDLVR_PUPPAYCARD_TopTitle" >Payments</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSDLVR_PUPPAYCARD_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Pay Device:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="POSDLVR_PUPPAYCARD_PayDevBox"><SELECT id="POSDLVR_PUPPAYCARD_PayDev"><option value="0" SELECTED>None</option></SELECT></div>';

echo '<div class="PopUpFormLineTotal"><div id="POSDLVR_PUPPAYCARD_Total" class="PopUpFormLineTotalNum">0.00</div></div>';


echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">Ποσό:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="POSDLVR_PUPPAYCARD_Ammount" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">Tips:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type="text" id="POSDLVR_PUPPAYCARD_Tips" /></div>';


echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">Round:</div>';
echo '<div class="planBtn4040  Btn40pxNum1"   id="POSDLVR_PUPPAYCARD_RoundTipsTo1" ></div>';
echo '<div class="planBtn4040  Btn40pxNum2"   id="POSDLVR_PUPPAYCARD_RoundTipsTo2" ></div>';
echo '<div class="planBtn4040  Btn40pxNum5"   id="POSDLVR_PUPPAYCARD_RoundTipsTo5" ></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSDLVR_PUPPAYCARD_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSDLVR_PUPPAYCARD_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';
//----------------PAYMENTS CARDS POP UP WINDOW  END--------------------------------------











echo '</body>';
echo '</html>';


?>