<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/pos_new.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="POSNEW_screen" class="POSDivContents">';


echo '<div id="POSNEW_LeftDiv" class="POSDivLeftDiv">';

    echo '<div id="POSNEW_TopDiv" class="POSDivLeftTopDiv">';
        echo '<div id="POSNEW_TopDivWaiters" class="POSDivLeftDivWaiters"></div>';
        echo '<div id="POSNEW_TopDivGroups" class="POSDivLeftDivGroups"></div>';
        echo '<div id="POSNEW_TopDivCategs" class="POSDivLeftDivCategs"></div>';
    echo '</div>'; //end POSDivLeftTopDiv
    
    echo '<div id="POSNEW_ItemsDiv" class="POSDivLeftBottomDiv">';
    echo '</div>'; //end POSDivLeftBottomDiv
    
echo '</div>'; //end POSDivLeftDiv




echo '<div id="POSNEW_RightDiv" class="POSDivRightDiv">';
    echo '<div id="POSNEW_TopDivTotals" class="POSDivRightDivTotal"><div id="POSNEW_TopDivTotalsNum" class="POSDivRightDivTotalNum">0.00</div></div>';
    echo '<div id="POSNEW_DivOrderlines" class="POSDivRightDivOrderlines"></div>';
echo '</div>'; //end POSDivRightDiv




echo '<div id="POSNEW_BottomControls" class="POSDivBottomControls">';


    echo '<div class="planBtn BtnParGroup"  id="POSNEW_BtnSelectParGroup" style="left:180px;"></div>';


    echo '<div class="planBtn BtnExtras"  id="POSNEW_BtnExtras" ></div>';
    echo '<div class="planBtn BtnQtyPlus"  id="POSNEW_BtnQtyPlus" ></div>';
    echo '<div class="planBtn BtnQtyMinus"  id="POSNEW_BtnQtyMinus" ></div>';
    echo '<div class="planBtn BtnTrash"  id="POSNEW_BtnTrash" ></div>';
    
    echo '<div class="planBtn BtnChangePrice"  id="POSNEW_BtnChangePrice" ></div>';
    echo '<div class="planBtn BtnChangeQty"  id="POSNEW_BtnChangeQtyPrice" ></div>';
    echo '<div class="planBtn BtnOrder"  id="POSNEW_BtnChangeOrder" ></div>';
    echo '<div class="planBtn BtnPricelist"  id="POSNEW_BtnPriceList" ></div>';
    //echo '<div class="planBtn BtnChCustomerBottom"  id="POSNEW_BtnCustomerBottom" ></div>';
    
    echo '<div class="planBtn BtnClockBottom"  id="POSNEW_BtnClockBottom" ></div>';
    echo '<div class="planBtn BtnPickedByWhom"  id="POSNEW_BtnPickedByWhom" ></div>';
    
    echo '<div class="planBtn BtnNotesBottom"  id="POSNEW_BtnOrderNotesBottom" ></div>';
    
    echo '<div class="planBtn BtnLastCustomerOrder"  id="POSNEW_BtnLastCustomerOrder" ></div>';
    
    echo '<div id="POSNEW_ChosenCustomerName" style="left:10px;top20px;width:150px;font-color:white;font-size: 14px; "></div>';
    
    
    
    
echo '<div id="POSNEW_CancelBtn" class="planBtn BtnPOScancel"></div>';
echo '<div id="POSNEW_OkBtn" class="planBtn BtnPOSok"></div>';
echo '</div>'; //end POSDivBottomControls




echo '</div>'; //end POSNEW_screen





//  echo '<div id="POSNEW_LeftDiv" class="POSDivLeftDiv"></div>';



//-------------POP UP Window  --------------------------------------------------------
echo '<div id="POSNEW_PopUpWindow" class="PopUpWindowPOSBig" style="height:220px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSNEW_PUP_TopTitle" >Price</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSNEW_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowPOSBigFormLine" style="height:20px;">';
echo '</div>';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSNEW_PUP_InputTitle" >Νέα Αξία:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSNEW_PUP_inputval" style="text-align:center"/></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSNEW_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEW_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //OSNEWREMARKS_PUP_
//-------------POP UP Window   END ----------------------------------------------------




//-------------POP UP Window  --------------------------------------------------------
echo '<div id="POSNEW_PUP_QTYWindow" class="PopUpWindowPOSBig" style="height:350px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSNEW_PUP_QTYTopTitle" >Qty-Price</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSNEW_PUP_QTYTopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSNEW_PUP_QTYInputTitle" >Ποσότητα:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSNEW_PUP_QTYqtyval" style="text-align:center"/></div>';
echo '</div>';

echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSNEW_PUP_QTYInputTitle" >Τιμή Μονάδας:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSNEW_PUP_QTYitemval" style="text-align:center"/></div>';
echo '</div>';

echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSNEW_PUP_QTYInputTitle" >Αξία:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSNEW_PUP_QTYtotalval" style="text-align:center"/></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSNEW_PUP_QTYCancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEW_PUP_QTYOkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //OSNEWREMARKS_PUP_
//-------------POP UP Window   END ----------------------------------------------------



//-------------SELECT UP  Window  --------------------------------------------------------
echo '<div id="POSNEW_PUP_BottomSELECTWindow" class="BottomSelectionContainer">';
echo '</div>';   //


echo '<div id="POSNEW_PUP_BottomSELECTWindowParGroup" class="BottomSelectionContainer"  style="left:180px;">';
echo '</div>';   //
//-------------SELECT UP  END  --------------------------------------------------------








//-------------POP UP Window  Notes --------------------------------------------------------
echo '<div id="POSNEW_PopUpOrderNotesWindow" class="PopUpWindowPOSBig" style="height:320px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSNEW_PUPOrderNotes_TopTitle" >Order Remarks</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSNEW_PUPOrderNotes_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowPOSBigFormLine" style="height:20px;">';
echo '</div>';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSNEW_PUPOrderNotes_InputTitle" >Order Remarks:</div>';
echo  '<textarea class="PopUpWindowFormLineTextArea4" id="POSNEW_PUPOrderNotes_Notes"  rows="6" cols="45"  value="" style="font-size:16px;height:100px;"></textarea>' ;
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSNEW_PUPOrderNotes_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEW_PUPOrderNotes_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //OSNEWREMARKS_PUP_
//-------------POP UP Window   END ----------------------------------------------------













//-------------POP UP Window  SCEDULE ORDER --------------------------------------------------
echo '<div id="POSNEW_PopUpWindowFutureOrder" class="PopUpWindowPOSBig" style="height:350px;">';

    echo  '<div class="PopUpWindowDataTop">';
    echo  '<div class="PopUpWindowDataTopTitle" id="POSNEW_PUP_FutureOrderTopTitle" >Price</div>';
    echo  '<div class="PopUpWindowDataTopClose" id="POSNEW_PUP_FutureOrderTopCloseID"></div>';
    echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSNEW_PUP_FURUTEDATE" >Ημερομηνία:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSNEW_PUP_FURUTEDATE_inputval" style="text-align:center"/></div>';
echo '</div>';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="POSNEW_PUP_FURUTETIME" >Ώρα:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSNEW_PUP_FURUTETIME_inputval" style="text-align:center"/></div>';
echo '</div>';


echo '<div class="PopUpWindowPOSBigFormLine" >';
echo '<div class="PopUpWindowPOSBigFormLineTitle">Επιβεβαίωση:</div>';
echo'<label class="switch"><input type="checkbox" id="ITEMS_PUP_FUTURECHECKOK"><span class="slider round"></span></label>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSNEW_PUP_FutureOrdeCancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEW_PUP_FutureOrdeOkBtn" class="PopUpWindowOK"></div>';
echo '</div>';




echo '</div>';   //

//***************************************************************









//-------------POP UP Window  Picked By --------------------------------------------------------
echo '<div id="POSNEW_PopUpOrderPickedByWindow" class="PopUpWindowPOSBig" style="height:240px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSNEW_PUPOrderPickedBy_TopTitle" >ΠΑΡΑΛΑΒΗ</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSNEW_PUPOrderPickedBy_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowPOSBigFormLine" style="height:20px;">';
echo '</div>';



echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle">Παραλαβή:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT"><SELECT id="POSNEW_SELECT_PUPOrderPickedBy"><option value="0" SELECTED>Delivery boy</option><option value="1">ΑΠΟ ΠΕΛΑΤΗ</option></SELECT></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSNEW_PUPOrderPickedBy_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEW_PUPOrderPickedBy_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //OSNEWREMARKS_PUP_
//-------------POP UP Window   END ----------------------------------------------------













echo '</body>';
echo '</html>';


?>