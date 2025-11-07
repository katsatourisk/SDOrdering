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


echo '<div class="planBtn BtnAdd"  id="SALES2_BtnAdd" ></div>';
echo '<div class="planBtn BtnPerson"  id="SALES2_BtnCustomer" style="left:100px"></div>';
echo '<div class="planBtn BtnAddMany"  id="SALES2_BtnAddExtraOrder" style="left:170px;" ></div>';

echo '<div class="planBtn BtnPrint"  id="SALES2_BtnPrint" style="left:260px"></div>';
echo '<div class="planBtn BtnPrintDeliveryNote"  id="SALES2_BtnPrintDeliveryNote" style="left:330px;"></div>';

echo '<div class="planBtn BtnClockBottom"  id="SALES2_BtnClock" style="left:420px;"></div>';
echo '<div class="planBtn BtnPickedByWhom"  id="SALES2_BtnPickedByWhom" style="left:490px;"></div>';

echo '<div class="planBtn BtnSelectNone"  id="SALES2_BtnSelectNone" style="left:600px;"></div>';
echo '<div class="planBtn BtnSelectAll"  id="SALES2_BtnSelectAll" style="left:670px;"></div>';

echo '<div class="planBtn BtnTrash"  id="SALES2_BtnTrash" style="left:770px;"></div>';
echo '<div class="planBtn BtnNote"  id="SALES2_BtnNote" style="left:840px"></div>';

echo '<div class="planBtn BtnNote"  id="SALES2_BtnNote" style="left:840px"></div>';

echo '<div class="planBtn BtnPayment"  id="SALES2_BtnPayment" style="left:910px"></div>';

echo '<div class="GraphTopControlsInput"  style="left:990px;"><input type="text" id="SALES2_SearchFilter" placeholder="Search Filter"/></div>';

echo '<div class="planBtn BtnRefresh"  id="SALES2_BtnRefresh" style="right:20px;"></div>';








echo '</div>';




echo '<div id="SALES2_Content" class="GridDiv" style="right:255px;">';
echo '</div>'; //end SALES2_Content



echo '<div id="SALES2_Content2" class="GridDivRight" style="width:250px;">';


echo '<div class="GridDivRightTitle" style="top:0px;">Delivery Boy:</div>';
echo '<div class="GridDivRightBox"  id="SALES2_Waiters" style="top:30px;bottom:80px"></div>';
//echo '<div class="GridDivRightBox"  id="SALES2_GoBox" style="top:0px; height:70px;bottom:5px;"></div>';

//echo '<div id="SALES2_CancelBtn" class="PopUpWindowCancel"></div>';


echo '<div style="position:absolute; bottom:0px; height:70px; left:10px; right:10px;">';
echo '<div class="planBtn BtnReceipt"  id="SALES2_BtnReceipt" style="left:10px;"></div>';
echo '<div class="planBtn BtnParGroup"  id="SALES2_BtnSelectParGroup" style="left:90px;"></div>';
echo '<div id="SALES2_OkBtn" class="planBtn BtnPOSok" style="right:10px;"></div>';
echo '</div>';



//echo '<div id="SALES2_OkBtn" class="PopUpWindowOK" style="right:10px;"></div>';

echo '</div>';  //end SALES2_Content2







//***************************************************************************



//-------------POP UP Window  SCEDULE ORDER --------------------------------------------------
echo '<div id="SALES2_PopUpWindowFutureOrder" class="PopUpWindowPOSBig" style="height:350px;">';

echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="SALES2_PUP_FutureOrderTopTitle" >Price</div>';
echo  '<div class="PopUpWindowDataTopClose" id="SALES2_PUP_FutureOrderTopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="SALES2_PUP_FURUTEDATE" >Ημερομηνία:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="SALES2_PUP_FURUTEDATE_inputval" style="text-align:center"/></div>';
echo '</div>';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle" id="SALES2_PUP_FURUTETIME" >Ώρα:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="SALES2_PUP_FURUTETIME_inputval" style="text-align:center"/></div>';
echo '</div>';


echo '<div class="PopUpWindowPOSBigFormLine" >';
echo '<div class="PopUpWindowPOSBigFormLineTitle">Επιβεβαίωση:</div>';
echo'<label class="switch"><input type="checkbox" id="SALES2_PUP_FUTURECHECKOK"><span class="slider round"></span></label>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="SALES2_PUP_FutureOrdeCancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="SALES2_PUP_FutureOrdeOkBtn" class="PopUpWindowOK"></div>';
echo '</div>';




echo '</div>';   //

//***************************************************************



//-------------SELECT UP  Window  --------------------------------------------------------
echo '<div id="SALES2_PUP_BottomSELECTWindowParGroup" class="BottomSelectionContainer"  style="right:100px;">';
echo '</div>'; 




//-------------POP UP Window  Picked By --------------------------------------------------------
echo '<div id="SALES2_PopUpOrderPickedByWindow" class="PopUpWindowPOSBig" style="height:240px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="SALES2_PUPOrderPickedBy_TopTitle" >ΠΑΡΑΛΑΒΗ</div>';
echo  '<div class="PopUpWindowDataTopClose" id="SALES2_PUPOrderPickedBy_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowPOSBigFormLine" style="height:20px;">';
echo '</div>';



echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle">Παραλαβή:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT"><SELECT id="SALES2_SELECT_PUPOrderPickedBy"><option value="0" SELECTED>Delivery boy</option><option value="1">ΑΠΟ ΠΕΛΑΤΗ</option></SELECT></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="SALES2_PUPOrderPickedBy_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="SALES2_PUPOrderPickedBy_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //OSNEWREMARKS_PUP_
//-------------POP UP Window   END ----------------------------------------------------






//***************************************************************************


echo '</body>';
echo '</html>';


?>