<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/pos_newpay.js" type="text/javascript"></script>';

echo '<script src="js/qrcode.min.js" type="text/javascript"></script>';


echo '</head>';

echo '<body>';

echo '<div id="POSNEWPAY_screen" class="POSDivContents">';


echo '<div id="POSNEWPAY_LeftDiv" class="POSDivLeftDiv">';

echo '<div id="POSNEWPAY_DivWaiters" class="POSDivLeftDivWaiters"></div>';
echo '<div id="POSNEWPAY_DivParLines" class="POSDivOrderlinesGrid"></div>';

echo '</div>'; //end POSDivLeftDiv




echo '<div id="POSNEWPAY_RightDiv" class="POSDivRightDiv">';

echo '<div id="POSNEWPAY_TopDivTotals" class="POSDivRightDivTotal">
        <div id="POSNEWPAY_TopDivSelectedTOTALNum" class="POSDivRightDivToPayTotalNum">0.00</div>
        <div id="POSNEWPAY_TopDivSelParastTotalNum" class="POSDivRightDivParastTotalNum">0.00</div>
</div>';



//           <div id="POSNEWPAY_TopDivSelParLinesTotalNum" class="POSDivRightDivSelParLinesTotalNum">0.00</div>
//           //<div id="POSNEWPAY_TopDivToPayTotalNum" class="POSDivRightDivParastTotalNum">0.00</div>


echo '<div id="POSNEWPAY_DivPayOptions" class="POSDivRightDivOrderlines">';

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





echo '</div>'; //end POSNEWPAY_DivPayOptions





echo '</div>'; //end POSDivRightDiv




echo '<div id="POSNEWPAY_BottomControls" class="POSDivBottomControls">';



echo '<div id="POSNEWPAY_ChosenCustomerName" class="POSDivBottomCustName"><a>ΠΕΛΑΤΗΣ LIANIKHS</a></div>';

echo '<div class="planBtn BtnChCustomerBottom"  id="POSNEWPAY_BtnCustomerBottom"  style="left:210px;"></div>';


echo '<div class="planBtn BtnSelectAll"  id="POSNEWPAY_BtnSelectAll" style="left:300px;"></div>';
echo '<div class="planBtn BtnSelectNone"  id="POSNEWPAY_BtnSelectNone" style="left:370px;"></div>';



//echo '<div class="planBtn BtnParGroup"  id="POSNEWPAY_BtnSelectParGroup" style="left:400px;"></div>';

echo '<div class="planBtn BtnPrint"  id="POSNEWPAY_BtnPrintPreview" style="left:730px;"></div>';

echo '<div class="planBtn BtnTrash"  id="POSNEWPAY_BtnTrash" style="left:830px;"></div>';



//echo '<div class="planBtn BtnPayCredit"  id="POSNEWPAY_BtnPayCredit"></div>';
//echo '<div class="planBtn BtnPayCard"  id="POSNEWPAY_BtnPayCard"></div>';
//echo '<div class="planBtn BtnPayCash"  id="POSNEWPAY_BtnPayCash"></div>';

//echo '<div class="planBtn BtnPayCredit"  id="POSNEWPAY_BtnPayCredit"></div>';
echo '<div class="planBtn BtnPayCard"  id="POSNEWPAY_BtnPayCard"></div>';


echo '<div id="POSNEWPAY_CancelBtn" class="planBtn BtnPOScancel"></div>';
echo '<div id="POSNEWPAY_OkBtn" class="planBtn BtnPOSok"></div>';
echo '</div>'; //end POSDivBottomControls




echo '</div>'; //end POSNEWPAY_screen





//##############################################################################3333






//----------------PAYMENTS cards POP UP WINDOW --------------------------------------

echo '<div id="POSNEWPAY_PUPPAYCARD_Window" class="PopUpWindowPOSBig" style="height:260px;">';

//echo '<div id="POSNEWPAY_PUPPAYCARD_Window" class="PopUpWindowPOSBig" style="height:560px;">';

echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSNEWPAY_PUPPAYCARD_TopTitle" >Payments</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSNEWPAY_PUPPAYCARD_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Pay Device:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="POSNEWPAY_PUPPAYCARD_PayDevBox"><SELECT id="POSNEWPAY_PUPPAYCARD_PayDev"><option value="0" SELECTED>None</option></SELECT></div>';

echo '<div class="PopUpFormLineTotal"><div id="POSNEWPAY_PUPPAYCARD_Total" class="PopUpFormLineTotalNum">0.00</div></div>';


echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">Ποσό:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="POSNEWPAY_PUPPAYCARD_Ammount" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">Tips:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type="text" id="POSNEWPAY_PUPPAYCARD_Tips" /></div>';


echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">Round:</div>';
echo '<div class="planBtn4040  Btn40pxNum1"   id="POSNEWPAY_PUPPAYCARD_RoundTipsTo1" ></div>';
echo '<div class="planBtn4040  Btn40pxNum2"   id="POSNEWPAY_PUPPAYCARD_RoundTipsTo2" ></div>';
echo '<div class="planBtn4040  Btn40pxNum5"   id="POSNEWPAY_PUPPAYCARD_RoundTipsTo5" ></div>';
echo '</div>';





echo '<div class="PopUpWindowFormLine"  id="POSNEWPAY_PUPPAYCARDQRCODEPAYMENTCONTAINER"  style="display:none; height:350px;">';

//echo '<div class="PopUpWindowFormLine" style="display:none; height:100px;">';
//<img id="POSNEWPAY_PUPPAYCARD_QrPaymentQrCodeContainerIMG" alt="Scan To Pay" width="240" height="240"/>


echo '<div  class="QrPaymentQrCodeContainer"    id="POSNEWPAY_PUPPAYCARD_QrPaymentQrCodeContainer">
<img id="POSNEWPAY_PUPPAYCARD_QrPaymentQrCodeContainerIMG" alt="Scan To Pay" width="240"/>
</div>';
echo '<div  class="QrPaymentCheckIfPayedOk"    id="POSNEWPAY_PUPPAYCARD_QrPaymentCheckIfPayedOk"><a>Confirm Payment</a></div>';
//echo '<div  class="QrPaymentPaymentId"    id="POSNEWPAY_PUPPAYCARD_QrPaymentPaymentId"><a>PaymentId:0</a></div>';
echo '<div  class="QrPaymentPaymentResultMessage"    id="POSNEWPAY_PUPPAYCARD_QrPaymentPaymentResultMessage"><a>Payment Not Confirmed</a></div>';

echo '</div>';




echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSNEWPAY_PUPPAYCARD_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEWPAY_PUPPAYCARD_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';
//----------------PAYMENTS CARDS POP UP WINDOW  END--------------------------------------







//----------------SE PISTOSI POP UP WINDOW --------------------------------------

echo '<div id="POSNEWPAY_PUPPAYXREOSTIS_Window" class="PopUpWindowPOSBig" style="height:250px;">';

echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSNEWPAY_PUPPAYXREOSTIS_TopTitle" >Payments</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSNEWPAY_PUPPAYXREOSTIS_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">Ποσό:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="POSNEWPAY_PUPPAYXREOSTIS_Ammount" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">Πελάτης (Χρεώστης):</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type="text" id="POSNEWPAY_PUPPAYXREOSTIS_CustName"  readonly /></div>';
echo '</div>';

echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSNEWPAY_PUPPAYXREOSTIS_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEWPAY_PUPPAYXREOSTIS_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';
//----------------SE PISTOSI POP UP WINDOW end --------------------------------------


//####################################################################################


//  echo '<div id="POSNEWPAY_LeftDiv" class="POSDivLeftDiv"></div>';



//-------------SELECT UP  END  --------------------------------------------------------


echo '</body>';
echo '</html>';


?>