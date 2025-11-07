<?php
//session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/sales_pospayments.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="SLSPOSPAY_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="SLSPOSPAY_BtnRefresh" ></div>';



//echo '<div class="planBtn BtnAdd"  id="SLSPOSPAY_BtnAdd" ></div>';
//echo '<div class="planBtn BtnEdit"  id="SLSPOSPAY_BtnEdit" ></div>';
//echo '<div class="planBtn BtnDelete"  id="SLSPOSPAY_BtnDelete" ></div>';



//echo '<div class="planBtn BtnDelete"  id="SLSPOSPAY_BtnDelete" style="left:80px; " ></div>';


/*
 * echo '<div id="TRPICKUPLST_ExcSelectAllBtn" class="PicksDivBtn PicksBtnSelectAll"></div>';
 echo '<div id="TRPICKUPLST_ExcSelectNoneBtn" class="PicksDivBtn PicksBtnSelectNone"></div>';
 */


echo '<div class="planBtn BtnSelectAll"  id="SLSPOSPAY_BtnSelectAll" style="left:10px;"></div>';
echo '<div class="planBtn BtnSelectNone"  id="SLSPOSPAY_SelectNone" style="left:80px;"></div>';




echo '<div class="MainPlanSelect" id="SLSPOSPAY_WaiterBox" style="left:220px; top:2px;"> <SELECT id="SLSPOSPAY_Waiter">  <option value="&">ALLs</option> </SELECT></div>';

echo '<div class="MainPlanSelect" id="SLSPOSPAY_TableBox" style="left:350px; top:2px;"> <SELECT id="SLSPOSPAY_Table">  <option value="&">ALLs</option> </SELECT></div>';


//echo '<div class="GraphTopControlsHalfInput"  style="left:350px; top:2px;"><input type="text" id="SLSPOSPAY_SearchFLT" placeholder="Search"/></div>';



echo '<div class="MainPlanSelect" id="SLSPOSPAY_PaytypeBox" style="left:220px;top:30px"> <SELECT id="SLSPOSPAY_Paytype">  <option value="%">ALL</option> </SELECT></div>';
//echo '<div class="MainPlanSelect" id="SLSPOSPAY_SeriesBox" style="left:350px; top:30px;"> <SELECT id="SLSPOSPAY_Series">  <option value="%">ALL</option> </SELECT></div>';


//------------------------------------------------------------------


//500-630

echo '<div class="GraphTopControlsLabel"  style="left:475px; top:5px;">Ημ.Εκδ.:</div>';
echo '<div class="GraphTopControlsLabel"  style="left:475px; top:35px;">Status:</div>';

//530-660
echo '<div class="GraphTopControlsHalfInput"  style="left:530px; top:2px;"><input type="text" id="SLSPOSPAY_IssueDateFrom" placeholder="IssueFrom"/></div>';
echo '<div class="GraphTopControlsHalfInput"  style="left:660px;  top:2px;"><input type="text" id="SLSPOSPAY_IssueDateTo" placeholder="IssueTo"/></div>';

echo '<div class="MainPlanSelect" id="SLSPOSPAY_CommandStatusBox" style="left:530px; top:30px;"> <SELECT id="SLSPOSPAY_CommandStatus">
                <option value="%">ALL Records</option>
                <option value="0" SELECTED>Pending Only</option>
                <option value="1">Success Only</option>
                <option value="9">Failure Only</option>
                </SELECT>         </div>';





//echo '<div class="GraphTopControlsHalfInput"  style="left:660px; top:35px;"><input type="text" id="SLSPOSPAY_SearchFLT" placeholder="Search"/></div>';




//echo '<div class="GraphTopControlsHalfInput"  style="left:530px; top:32px;"><input type="text" id="SLSPOSPAY_GoDateFrom" placeholder="GoFrom"/></div>';
//echo '<div class="GraphTopControlsHalfInput"  style="left:660px;  top:32px;"><input type="text" id="SLSPOSPAY_GoDateTo" placeholder="GoTo"/></div>';


//echo '<div class="GraphTopControlsInput"  style="left:830px;"><input type="text" id="SLSPOSPAY_SearchFLT" placeholder="Search"/></div>';


echo '<div class="planBtn BtnAdd"  id="SLSPOSPAY_BtnNewSignature" style="left:820px;"></div>';
//echo '<div class="planBtn BtnCloudDown"  id="SLSPOSPAY_BtnDownloadData" style="left:890px;"></div>';

//echo '<div class="planBtn BtnRenewTck"  id="SLSPOSPAY_BtnReUploadData" style="left:960px;"></div>';

echo '<div class="planBtn BtnFreetext"  id="SLSPOSPAY_BtnViewDetails" style="left:900px;"></div>';

echo '<div class="planBtn BtnCloudUp"  id="SLSPOSPAY_UpdateAllPendingParast" style="left:980px;"></div>';




//echo '<div class="planBtn BtnDelete"  id="SLSPOSPAY_BtnDelete" style="left:980px;"></div>';

//echo '<div class="planBtn BtnRefactor"  id="SLSPOSPAY_BtnRefactor" style="left:1060px;"></div>';

echo '<div class="planBtn BtnPrint"  id="SLSPOSPAY_BtnpRrint" style="left:1140px;"></div>';

echo '<div class="planBtn BtnDownload"  id="SLSPOSPAY_BtnDownload" style="left:1220px;"></div>';






/*
 echo '<div class="planBtn BtnRenewTck"  id="SLSPOSPAY_BtnRenewTck" style="left:820px;"></div>';
 echo '<div class="planBtn BtnPrint"  id="SLSPOSPAY_BtnPrint" style="left:890px;"></div>';
 echo '<div class="planBtn BtnPayment"  id="SLSPOSPAY_BtnPayment" style="left:960px;"></div>';
 echo '<div class="planBtn BtnRefund"  id="SLSPOSPAY_BtnRefund" style="left:1030px;"></div>';
 */
/*
 echo '<div class="planBtn BtnPayment"  id="SLSPOSPAY_BtnPayment" style="left:820px;"></div>';
 echo '<div class="planBtn BtnRenewTck"  id="SLSPOSPAY_BtnRenewTck" style="left:890px;"></div>';
 echo '<div class="planBtn BtnRefund"  id="SLSPOSPAY_BtnRefund" style="left:960px;"></div>';
 
 echo '<div class="planBtn BtnPrint"  id="SLSPOSPAY_BtnPrint" style="left:1030px;"></div>';
 
 */

echo '</div>';

echo '<div id="SLSPOSPAY_Content" class="GridDiv">';

echo '</div>';









//-------------popup Window  --------------------------------------------------------
echo '<div id="SLSPOSPAY_PopUpWindow" class="PopUpWindowData" style="height:560px; width:600px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="SLSPOSPAY_PUP_TopTitle" >SalePoints</div>';
echo  '<div class="PopUpWindowDataTopClose" id="SLSPOSPAY_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents" id="SLSPOSPAY_PopUpWindowDataContents" style="color:black; overflow:auto; font-size:14px;">';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="SLSPOSPAY_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="SLSPOSPAY_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //SLSPOSPAY_PUP_
//-------------poup Window   END ----------------------------------------------------







/*

//-------------popup Window  --------------------------------------------------------
echo '<div id="SLSPOSPAY_PopUpWindow" class="PopUpWindowData" style="height:560px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="SLSPOSPAY_PUP_TopTitle" >SalePoints</div>';
echo  '<div class="PopUpWindowDataTopClose" id="SLSPOSPAY_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Όνομα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="SLSPOSPAY_PUP_name" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Διεύθυνση:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="SLSPOSPAY_PUP_address" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Τηλέφωνα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="SLSPOSPAY_PUP_phones" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">email:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="SLSPOSPAY_PUP_email" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">Company:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT2" id="SLSPOSPAY_PUP_CompanyBox"><SELECT id="SLSPOSPAY_PUP_Company"><option value="0" SELECTED>None</option></SELECT></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:280px;">Τύπος:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT2" style="left:280px;" id="SLSPOSPAY_PUP_SLPTypesBox" ><SELECT id="SLSPOSPAY_PUP_SLPTypes"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">TicketSeries:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT2" id="SLSPOSPAY_PUP_TckSeriesBox"><SELECT id="SLSPOSPAY_PUP_TckSeries"><option value="0" SELECTED>None</option></SELECT></div>';
//echo '<div class="PopUpWindowFormLineTitle2" style="left:280px;">Τύπος:</div>';
//echo  '<div class="PopUpWindowContentsFormFieldSELECT2" style="left:280px;" id="SLSPOSPAY_PUP_SLPTypesBox" ><SELECT id="SLSPOSPAY_PUP_SLPTypes"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle3">Προτ.Εκτυπ:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="SLSPOSPAY_PUP_reppr" /></div>';
echo '<div class="PopUpWindowFormLineTitle3" style="left:180px;">Κωδ.Υποκαταστήματος:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type="text" id="SLSPOSPAY_PUP_YpokCode" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Remarks:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="SLSPOSPAY_PUP_remarks" /></div>';
echo '</div>';




echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="SLSPOSPAY_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="SLSPOSPAY_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //SLSPOSPAY_PUP_
//-------------poup Window   END ----------------------------------------------------


*/





echo '</body>';
echo '</html>';


?>