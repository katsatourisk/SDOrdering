<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cust_kiniseis.js" type="text/javascript"></script>';
echo '</head>';

echo '<body>';

echo '<div id="CUSTKIN_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CUSTKIN_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="CUSTKIN_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="CUSTKIN_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="CUSTKIN_BtnDelete" ></div>';



echo '<div class="GraphTopControlsInput"  style="left:240px;width:70px;"><input type="text" id="CUSTKIN_CustFilter" placeholder="CustFilter"/></div>';
echo '<div class="planBtn BtnSearch"  id="CUSTKIN_BtnSearch"  style="left:325px;"></div>';
echo  '<div class="GraphTopControlsSELECTBox" id="CUSTKIN_CustomersBox" style="left:380px;"><SELECT id="CUSTKIN_Customers"><option value="%" SELECTED>ALL CUSTOMERS</option></SELECT></div>';

echo '<div class="GraphTopControlsInput"  style="left:600px;width:170px;"><input type="text" id="CUSTKIN_DateAsked" placeholder="Date"/></div>';
echo '<div class="GraphTopControlsInput"  style="left:790px;width:170px;"><input type="text" id="CUSTKIN_DateTo" placeholder="Date"/></div>';

//echo '<div class="planBtn BtnPrint"  id="CUSTKIN_BtnPrint" style="left:990px;"></div>';
echo '<div class="planBtn BtnDownload"  id="CUSTKIN_BtnDownload" style="left:1040px;"></div>';
//echo '<div class="planBtn BtnCloudUp"  id="CUSTKIN_BtnCloudUp" style="left:1120px;"></div>';
//echo '<div class="planBtn BtnCloudDown"  id="CUSTKIN_BtnClowdDown" style="left:1180px;"></div>';




echo '</div>';

echo '<div id="CUSTKIN_Content" class="GridDiv">';

echo '</div>';














//-------------pop up Window  --------------------------------------------------------
echo '<div id="CUSTKIN_PopUpWindow" class="PopUpWindowData" style="height:400px;width:460px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CUSTKIN_PUP_TopTitle" >Κινήσεις Πελατών</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CUSTKIN_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Ημερομηνία-Ώρα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CUSTKIN_PUP_Dttm" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Κίνηση:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CUSTKIN_PUP_kinTypeBox"><SELECT id="CUSTKIN_PUP_kinType"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Πελάτης:</div>';
echo '<div class="PopUpWindowFormLineInputBorder" style="left:0px; width:60px;" ><input type="text" id="CUSTKIN_PUP_SeacrhCust" /></div>';
echo '<div class="planBtn BtnSearch"  id="CUSTKIN_PUP_BtnSearch"  style=" top:10px; left:75px;"></div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CUSTKIN_PUP_CustomerBox" style="left:140px;"><SELECT id="CUSTKIN_PUP_Customer"><option value="-1" SELECTED>SELECT Customer</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Αιτολογία:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CUSTKIN_PUP_aitiologia" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Ποσό:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"  style="left:300px; width:90px;"><input type="text" id="CUSTKIN_PUP_ammount" style="text-align: right;"/></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CUSTKIN_PUP_ClearAllBtn" class="PopUpWindowClearAll" style="left:10px;"></div>';


echo '<div id="CUSTKIN_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CUSTKIN_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CUSTKIN_PUP_
//-------------popup Window   END ----------------------------------------------------



//  PopUpWndCancel









echo '</body>';
echo '</html>';


?>