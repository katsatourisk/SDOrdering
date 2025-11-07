<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/sales_inside.js" type="text/javascript"></script>';
echo '<script src="js/sales_toolbox.js" type="text/javascript"></script>';
echo '</head>';

echo '<body>';

echo '<div id="SALES1_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="SALES1_BtnRefresh" ></div>';




echo '<div class="planBtn BtnAdd"  id="SALES1_BtnAdd" ></div>';
echo '<div class="planBtn BtnReceipt"  id="SALES1_BtnReceipt" ></div>';
echo '<div class="planBtn BtnPayment"  id="SALES1_BtnPayment" ></div>';
echo '<div class="planBtn BtnPrint"  id="SALES1_BtnPrint" ></div>';


echo '<div class="planBtn BtnNoTblAcc"  id="SALES1_BtnNoTblAccount" ></div>';

echo '<div class="planBtn BtnMoveTbl"  id="SALES1_BtnMoveTbl" ></div>';
echo '<div class="planBtn BtnNote"  id="SALES1_BtnNote"></div>';
echo '<div class="planBtn BtnReceiptAll"  id="SALES1_BtnReceiptall"></div>';
echo '<div class="planBtn BtnPayall"  id="SALES1_BtnPayAll" ></div>';
//echo '<div class="planBtn BtnPayall"  id="SALES1_BtnPayAll" ></div>';
echo '<div class="planBtn BtnChangeWaiter"  id="SALES1_ChangeWaiter" ></div>';

//echo '<div class="planBtn BtnPerson"  id="SALES1_BtnCustomer" ></div>';
echo '<div class="planBtn BtnStats"  id="SALES1_BtnStats" ></div>';



//echo '<div class="planBtn BtnSend"  id="SALES1_BtnSend" ></div>';



echo  '<div class="GraphTopControlsSELECTBox" id="SALES1_postsBox" style="left:710px;"><SELECT id="SALES1_posts"><option value="0" SELECTED>ΟΛΑ ΤΑ ΠΟΣΤΑ</option></SELECT></div>';

echo '</div>';




echo '<div id="SALES1_Content" class="GridDiv" style="right:205px;">';
echo '</div>'; //end SALES1_Content


echo '<div id="SALES1_Content2" class="GridDivRight">';

echo '<div class="GridDivRightTitle" >Τραπέζι:</div>';
echo '<div class="GridDivRightBox"  id="SALES1_SelTblName" style="top:30px; height:40px; font-size:38px;">35</div>';
//echo '<div class="GridDivRightTitle" style="top:90px;">Σύνολα:</div>';

//echo '<div class="GridDivRightTotalsBox"  id="SALES1_SelTbltotal" style="top:90px; height:60px; font-size:30px; font-weight:bold; font-family: DigitalFont; ">142.58</div>';
echo '<div class="GridDivRightTotalsBox">';
echo '<div class="GridDivRightTotalsBoxTotalNum"  id="SALES1_SelTbltotal">342.58</div>';
echo '<div class="GridDivRightTotalsBoxTotalBeginTime"  id="SALES1_SelTbltotalBeginTime">15:45</div>';
echo '<div class="GridDivRightTotalsBoxTotalBalance"  id="SALES1_SelTbltotalBalance">342.58</div>';

echo '</div>';

echo '<div class="GridDivRightTitle" style="top:200px;">Ανάλυση:</div>';
echo '<div class="GridDivRightBox"  id="SALES1_SelTblAnalysis" style="top:220px;"></div>';



echo '</div>';  //end SALES1_Content2








//   POP UP WINDOWS  w +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

echo '<div id="SALES1_PopUpGeneralWindow" class="PopUpWindowData" style="height:300px;">';

echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="SALES1_PopUpWindowDataTopTitle" >Φίλτρο</div>';
echo  '<div class="PopUpWindowDataTopClose" id="SALES1_PopUpWindowDataTopClose"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents"  id="SALES1_PopUpWindowDataContents">';


echo  '<div class="PopUpWindowContentsFormLine">';
echo  '<div class="PopUpWindowContentsFormFieldTitle">Κατηγορία Ειδών:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT1" id="SALES1_ITEMGROUPS_ARRAY_SELECTBox">';
echo '<SELECT id=" SALES1_ITEMGROUPS_ARRAY_SELECT"><option value="%" SELECTED>ΟΛΑ ΤΑ GROUP</option></SELECT>';
echo '</div></div>';


echo  '</div>';

echo  '<div class="PopUpWindowDataBottom">';
echo '<div class="PopUpWindowCancel"  id="SALES1_PopUpGeneralWindowBtnCancel" ></div>';
echo '<div class="PopUpWindowOK"  id="SALES1_PopUpGeneralWindowBtnOK" ></div>';
echo  '</div>';

echo  '</div>';
//end popupwindow


echo '</body>';
echo '</html>';


?>