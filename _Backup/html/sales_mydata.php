<?php
//session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/sales_mydata.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="SLSMYDATA_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="SLSMYDATA_BtnRefresh" ></div>';



//echo '<div class="planBtn BtnAdd"  id="SLSMYDATA_BtnAdd" ></div>';
//echo '<div class="planBtn BtnEdit"  id="SLSMYDATA_BtnEdit" ></div>';
//echo '<div class="planBtn BtnDelete"  id="SLSMYDATA_BtnDelete" ></div>';



//echo '<div class="planBtn BtnDelete"  id="SLSMYDATA_BtnDelete" style="left:80px; " ></div>';


/*
 * echo '<div id="TRPICKUPLST_ExcSelectAllBtn" class="PicksDivBtn PicksBtnSelectAll"></div>';
 echo '<div id="TRPICKUPLST_ExcSelectNoneBtn" class="PicksDivBtn PicksBtnSelectNone"></div>';
 */


echo '<div class="planBtn BtnSelectAll"  id="SLSMYDATA_BtnSelectAll" style="left:10px;"></div>';
echo '<div class="planBtn BtnSelectNone"  id="SLSMYDATA_SelectNone" style="left:80px;"></div>';




echo '<div class="MainPlanSelect" id="SLSMYDATA_PArTypeBox" style="left:220px; top:2px;"> <SELECT id="SLSMYDATA_PArType">  <option value="&">ALLs</option> </SELECT></div>';

echo '<div class="MainPlanSelect" id="SLSMYDATA_TableBox" style="left:350px; top:2px;"> <SELECT id="SLSMYDATA_Table">  <option value="&">ALLs</option> </SELECT></div>';


//echo '<div class="GraphTopControlsHalfInput"  style="left:350px; top:2px;"><input type="text" id="SLSMYDATA_SearchFLT" placeholder="Search"/></div>';


echo '<div class="MainPlanSelect" id="SLSMYDATA_ParGroupBox" style="left:220px;top:30px"> <SELECT id="SLSMYDATA_ParGroup">  <option value="%">ALL</option> </SELECT></div>';
echo '<div class="MainPlanSelect" id="SLSMYDATA_SeriesBox" style="left:350px; top:30px;"> <SELECT id="SLSMYDATA_Series">  <option value="%">ALL</option> </SELECT></div>';


//------------------------------------------------------------------


//500-630

echo '<div class="GraphTopControlsLabel"  style="left:475px; top:5px;">Ημ.Εκδ.:</div>';
echo '<div class="GraphTopControlsLabel"  style="left:475px; top:35px;">MyData:</div>';

//530-660
echo '<div class="GraphTopControlsHalfInput"  style="left:530px; top:2px;"><input type="text" id="SLSMYDATA_IssueDateFrom" placeholder="IssueFrom"/></div>';
echo '<div class="GraphTopControlsHalfInput"  style="left:660px;  top:2px;"><input type="text" id="SLSMYDATA_IssueDateTo" placeholder="IssueTo"/></div>';

echo '<div class="MainPlanSelect" id="SLSMYDATA_MyDataStatusBox" style="left:530px; top:30px;"> <SELECT id="SLSMYDATA_MyDataStatus">
                <option value="%">ALL Records</option>
                <option value="1">Uploaded Only</option>
                <option value="0" SELECTED>Pending Only</option>
                </SELECT>         </div>';


echo '<div class="GraphTopControlsHalfInput"  style="left:660px; top:35px;"><input type="text" id="SLSMYDATA_SearchFLT" placeholder="Search"/></div>';




//echo '<div class="GraphTopControlsHalfInput"  style="left:530px; top:32px;"><input type="text" id="SLSMYDATA_GoDateFrom" placeholder="GoFrom"/></div>';
//echo '<div class="GraphTopControlsHalfInput"  style="left:660px;  top:32px;"><input type="text" id="SLSMYDATA_GoDateTo" placeholder="GoTo"/></div>';


//echo '<div class="GraphTopControlsInput"  style="left:830px;"><input type="text" id="SLSMYDATA_SearchFLT" placeholder="Search"/></div>';


echo '<div class="planBtn BtnCloudUp"  id="SLSMYDATA_BtnUploadData" style="left:820px;"></div>';
//echo '<div class="planBtn BtnCloudDown"  id="SLSMYDATA_BtnDownloadData" style="left:890px;"></div>';

//echo '<div class="planBtn BtnRenewTck"  id="SLSMYDATA_BtnReUploadData" style="left:960px;"></div>';

echo '<div class="planBtn BtnFreetext"  id="SLSMYDATA_BtnViewDetails" style="left:900px;"></div>';

echo '<div class="planBtn BtnDelete"  id="SLSMYDATA_BtnDelete" style="left:980px;"></div>';

echo '<div class="planBtn BtnRefactor"  id="SLSMYDATA_BtnRefactor" style="left:1060px;"></div>';

echo '<div class="planBtn BtnPrint"  id="SLSMYDATA_BtnpRrint" style="left:1140px;"></div>';

echo '<div class="planBtn BtnDownload"  id="SLSMYDATA_BtnDownload" style="left:1220px;"></div>';






/*
 echo '<div class="planBtn BtnRenewTck"  id="SLSMYDATA_BtnRenewTck" style="left:820px;"></div>';
 echo '<div class="planBtn BtnPrint"  id="SLSMYDATA_BtnPrint" style="left:890px;"></div>';
 echo '<div class="planBtn BtnPayment"  id="SLSMYDATA_BtnPayment" style="left:960px;"></div>';
 echo '<div class="planBtn BtnRefund"  id="SLSMYDATA_BtnRefund" style="left:1030px;"></div>';
 */
/*
 echo '<div class="planBtn BtnPayment"  id="SLSMYDATA_BtnPayment" style="left:820px;"></div>';
 echo '<div class="planBtn BtnRenewTck"  id="SLSMYDATA_BtnRenewTck" style="left:890px;"></div>';
 echo '<div class="planBtn BtnRefund"  id="SLSMYDATA_BtnRefund" style="left:960px;"></div>';
 
 echo '<div class="planBtn BtnPrint"  id="SLSMYDATA_BtnPrint" style="left:1030px;"></div>';
 
 */

echo '</div>';

echo '<div id="SLSMYDATA_Content" class="GridDiv">';

echo '</div>';









//-------------popup Window  --------------------------------------------------------
echo '<div id="SLSMYDATA_PopUpWindow" class="PopUpWindowData" style="height:560px; width:600px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="SLSMYDATA_PUP_TopTitle" >SalePoints</div>';
echo  '<div class="PopUpWindowDataTopClose" id="SLSMYDATA_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents" id="SLSMYDATA_PopUpWindowDataContents" style="color:black; overflow:auto; font-size:14px;">';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="SLSMYDATA_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="SLSMYDATA_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //SLSMYDATA_PUP_
//-------------poup Window   END ----------------------------------------------------







/*

//-------------popup Window  --------------------------------------------------------
echo '<div id="SLSMYDATA_PopUpWindow" class="PopUpWindowData" style="height:560px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="SLSMYDATA_PUP_TopTitle" >SalePoints</div>';
echo  '<div class="PopUpWindowDataTopClose" id="SLSMYDATA_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Όνομα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="SLSMYDATA_PUP_name" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Διεύθυνση:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="SLSMYDATA_PUP_address" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Τηλέφωνα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="SLSMYDATA_PUP_phones" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">email:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="SLSMYDATA_PUP_email" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">Company:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT2" id="SLSMYDATA_PUP_CompanyBox"><SELECT id="SLSMYDATA_PUP_Company"><option value="0" SELECTED>None</option></SELECT></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:280px;">Τύπος:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT2" style="left:280px;" id="SLSMYDATA_PUP_SLPTypesBox" ><SELECT id="SLSMYDATA_PUP_SLPTypes"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">TicketSeries:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT2" id="SLSMYDATA_PUP_TckSeriesBox"><SELECT id="SLSMYDATA_PUP_TckSeries"><option value="0" SELECTED>None</option></SELECT></div>';
//echo '<div class="PopUpWindowFormLineTitle2" style="left:280px;">Τύπος:</div>';
//echo  '<div class="PopUpWindowContentsFormFieldSELECT2" style="left:280px;" id="SLSMYDATA_PUP_SLPTypesBox" ><SELECT id="SLSMYDATA_PUP_SLPTypes"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle3">Προτ.Εκτυπ:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="SLSMYDATA_PUP_reppr" /></div>';
echo '<div class="PopUpWindowFormLineTitle3" style="left:180px;">Κωδ.Υποκαταστήματος:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type="text" id="SLSMYDATA_PUP_YpokCode" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Remarks:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="SLSMYDATA_PUP_remarks" /></div>';
echo '</div>';




echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="SLSMYDATA_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="SLSMYDATA_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //SLSMYDATA_PUP_
//-------------poup Window   END ----------------------------------------------------


*/





echo '</body>';
echo '</html>';


?>