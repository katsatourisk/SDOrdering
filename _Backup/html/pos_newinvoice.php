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
//echo '<div id="POSNEWINV_DivPricelists" class="POSDivLeftDivPricelists"></div>';
echo '<div id="POSNEWINV_DivOrderLines" class="POSDivOrderlinesGrid"></div>';
echo '</div>'; //end POSDivLeftDiv






echo '<div id="POSNEWINV_RightDiv" class="POSDivRightDiv">';
echo '<div id="POSNEWINV_TopDivTotals" class="POSDivRightDivTotal"><div id="POSNEWINV_TopDivTotalsNum" class="POSDivRightDivTotalNum">0.00</div></div>';

echo '<div id="POSNEWINV_DivCustName" class="POSDivLeftDivCustName"><a>ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ</a></div>';

echo '<div id="POSNEWINV_DivPricelists" class="POSDivLeftDivPricelists"></div>';

//echo '<div id="POSNEWINV_DivOrderlines2" class="POSDivRightDivOrderlines2"></div>';

/*
echo '<div id="POSNEWINV_DivPayments" class="POSDivRightDivPayments">';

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




echo '</div>'; //end POSNEWINV_DivPayments
*/

echo '</div>'; //end POSDivRightDiv




echo '<div id="POSNEWINV_BottomControls" class="POSDivBottomControls">';


echo '<div class="planBtn BtnCustomer"  id="POSNEWINV_BtnCustomer" style="left:10px;"></div>';
echo '<div class="planBtn BtnParGroup"  id="POSNEWINV_BtnSelectParGroup" style="left:80px;"></div>';
echo '<div class="planBtn BtnPrint"  id="POSNEWINV_BtnPrintPreview" style="left:150px;"></div>';

echo '<div class="planBtn BtnSelectAll"  id="POSNEWINV_BtnSelectAll" style="left:250px;"></div>';
echo '<div class="planBtn BtnSelectNone"  id="POSNEWINV_BtnSelectNone" style="left:310px;"></div>';


echo '<div class="planBtn BtnTrash"  id="POSNEWINV_BtnTrash" style="left:400px;"></div>';




echo '<div class="planBtn BtnChangePrice"  id="POSNEWINV_BtnChangePrice" style="left:530px;"></div>';
echo '<div class="planBtn BtnChangeQty"  id="POSNEWINV_BtnChangeQtyPrice" style="left:600px;"></div>';
echo '<div class="planBtn BtnSplit"  id="POSNEWINV_BtnSplit" style="left:670px;"></div>';



//echo '<div class="planBtn BtnPayCard"  id="POSNEWINV_BtnPayCard"></div>';
//echo '<div class="planBtn BtnPayCredit"  id="POSNEWINV_BtnPayCredit"></div>';


//echo '<div class="planBtn BtnSearch"  id="POSNEWINV_BtnSearch" style="left:790px;"></div>';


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
echo '<div id="POSNEWINV_PUP_BottomSELECTWindow" class="BottomSelectionContainer" style="left:10px;">';
echo '</div>';   //


//-------------SELECT UP  END  --------------------------------------------------------













//----------------PAYMENTS cards POP UP WINDOW --------------------------------------

echo '<div id="POSNEWINV_PUPPAYCARD_Window" class="PopUpWindowPOSBig" style="height:260px;">';

echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSNEWINV_PUPPAYCARD_TopTitle" >Payments</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSNEWINV_PUPPAYCARD_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Pay Device:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="POSNEWINV_PUPPAYCARD_PayDevBox"><SELECT id="POSNEWINV_PUPPAYCARD_PayDev"><option value="0" SELECTED>None</option></SELECT></div>';

echo '<div class="PopUpFormLineTotal"><div id="POSNEWINV_PUPPAYCARD_Total" class="PopUpFormLineTotalNum">0.00</div></div>';


echo '</div>';




/*
echo '<div class="PopUpWndFormLine">';

echo '<div class="PopUpWndFormLineBox2">';
echo '<div class="PopUpWndFormLineTitle2">Pay Device:</div>';
echo  '<div class="PopUpWndFormLineSELECT2" id="POSNEWINV_PUPPAYCARD_PayDevBox"><SELECT id="POSNEWINV_PUPPAYCARD_PayDev"><option value="1" SELECTED>ΕΜΠΟΡΕΥΜΑΤΑ</option></SELECT></div>';
echo  '</div>';  //PopUpWndFormLineBox


echo '<div class="PopUpWndFormLineBox2">';
echo '<div class="PopUpWndFormLineTitle2" style="left:180px;">POS Action:</div>';
echo  '<div class="PopUpWndFormLineSELECT2" id="POSNEWINV_PUPPAYCARD_PosActionBox" style="left:180px;"><SELECT id="POSNEWINV_PUPPAYCARD_PosAction"><option value="1" SELECTED>ΕΜΠΟΡΕΥΜΑΤΑ</option></SELECT></div>';
echo  '</div>';  //PopUpWndFormLineBox

echo  '</div>';  //PopUpWndFormLine
*/

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">Ποσό:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="POSNEWINV_PUPPAYCARD_Ammount" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">Tips:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type="text" id="POSNEWINV_PUPPAYCARD_Tips" /></div>';


echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">Round:</div>';
echo '<div class="planBtn4040  Btn40pxNum1"   id="POSNEWINV_PUPPAYCARD_RoundTipsTo1" ></div>';
echo '<div class="planBtn4040  Btn40pxNum2"   id="POSNEWINV_PUPPAYCARD_RoundTipsTo2" ></div>';
echo '<div class="planBtn4040  Btn40pxNum5"   id="POSNEWINV_PUPPAYCARD_RoundTipsTo5" ></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSNEWINV_PUPPAYCARD_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEWINV_PUPPAYCARD_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   
//----------------PAYMENTS CARDS POP UP WINDOW  END--------------------------------------







//----------------SE PISTOSI POP UP WINDOW --------------------------------------

echo '<div id="POSNEWINV_PUPPAYXREOSTIS_Window" class="PopUpWindowPOSBig" style="height:250px;">';

echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSNEWINV_PUPPAYXREOSTIS_TopTitle" >Payments</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSNEWINV_PUPPAYXREOSTIS_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">Ποσό:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="POSNEWINV_PUPPAYXREOSTIS_Ammount" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">Πελάτης (Χρεώστης):</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type="text" id="POSNEWINV_PUPPAYXREOSTIS_CustName"  readonly /></div>';
echo '</div>';

echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSNEWINV_PUPPAYXREOSTIS_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEWINV_PUPPAYXREOSTIS_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';
//----------------SE PISTOSI POP UP WINDOW end --------------------------------------








echo '</body>';
echo '</html>';


?>