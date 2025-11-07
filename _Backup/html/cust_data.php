<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/cust_data.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CUSTDATA_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CUSTDATA_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="CUSTDATA_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="CUSTDATA_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="CUSTDATA_BtnDelete" ></div>';


echo '<div class="planBtn BtnPhonePicked"  id="CUSTDATA_BtnPhonePicked" ></div>';
echo '<div class="planBtn BtnPhoneList"  id="CUSTDATA_BtnPhoneList" ></div>';
echo '<div class="planBtn BtnPhoneLast"  id="CUSTDATA_BtnPhoneLast" ></div>';


echo '<div class="GraphTopControlsInput"  style="left:440px; width:150px;"><input type="text" id="CUSTDATA_SearchFilter" placeholder="Search Filter"/></div>';
echo  '<div class="GraphTopControlsSELECTBox" id="CUSTDATA_custcatBox" style="left:610px;width:120px"><SELECT id="CUSTDATA_custcat"><option value="0" SELECTED>None</option></SELECT></div>';


echo '<div class="planBtn BtnHistoryReport"  id="CUSTDATA_BtnCustomerHistory" ></div>';


echo  '<div class="GraphTopControlsSELECTBox" id="CUSTDATA_AvtiveBox" style="left:900px;width:140px;"><SELECT id="CUSTDATA_Active" style="width:140px;"><option value="0">NotActive</option><option value="1" SELECTED>Active</option><option value="%">ALL</option></SELECT></div>';
echo  '<div class="GraphTopControlsSELECTBox" id="CUSTDATA_HotelBox" style="left:1050px; width:140px;"><SELECT id="CUSTDATA_Hotel" style="width:140px;"><option value="%" SELECTED>ALL Customers</option><option value="1">Hotel Customers</option></SELECT></div>';



/*
echo '<div class="GraphTopControlsRecordPgdiv">';
echo '<div class="GraphTopControlsRecordPgInput" style="right:170px;"><div class="GraphTopControlsRecordPgTitle">Lines:</div><input type="text" id="CUSTDATA_RecRecors"/></div>';
echo '<div class="planBtn40 BtnGotoFirst"  id="CUSTDATA_BtnGotoFirst" ></div>';
echo '<div class="planBtn40 BtnGotoPrev"  id="CUSTDATA_BtnGotoPrev" ></div>';
echo '<div class="GraphTopControlsRecordPgInput"><div class="GraphTopControlsRecordPgTitle">Page:</div><input type="text" id="CUSTDATA_RecPage"/></div>';
echo '<div class="planBtn40 BtnGotoNext"  id="CUSTDATA_BtnGotoNext" ></div>';
echo '<div class="planBtn40 BtnGotoLast"  id="CUSTDATA_BtngotoLast" ></div>';
echo '</div>';
*/





echo '</div>';

echo '<div id="CUSTDATA_Content" class="GridDiv">';
echo '</div>';



echo '<div id="CUSTDATA_BottomControls" class="POSDivBottomControls" style="display:none;">';
    echo '<div id="CUSTDATA_CancelBtn" class="planBtn BtnPOScancel"></div>';
    echo '<div id="CUSTDATA_OkBtn" class="planBtn BtnPOSok"></div>';
echo '</div>';








//-------------pop up Window  --------------------------------------------------------
echo '<div id="CUSTDATA_PopUpWindow" class="PopUpWindowDataBig2" style="height:670px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CUSTDATA_PUP_TopTitle" >ItemCats</div>';

echo '<div class="planBtn BtnCloudDown"  id="CUSTDATA_BtnDownloadDataFromAFM" style="left:200px;"></div>';



echo  '<div class="PopUpWindowDataTopClose" id="CUSTDATA_PUP_TopCloseID"></div>';
echo  '</div>';


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

echo  '<div class="PopUpWindowDataContentsBig1">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Επωνυμία:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CUSTDATA_PUP_name" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Κατηγορία:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CUSTDATA_PUP_custcatBox"><SELECT id="CUSTDATA_PUP_custcat"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Επάγγελμα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CUSTDATA_PUP_profession" /></div>';
echo '</div>';




echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Διέυθυνση:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CUSTDATA_PUP_address" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">Περιοχή:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="CUSTDATA_PUP_area" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">Πόλη:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"  style="left:180px;"><input type="text" id="CUSTDATA_PUP_city" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">ΑΦΜ:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="CUSTDATA_PUP_afm" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">ΔΟΥ:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"  style="left:180px;"><input type="text" id="CUSTDATA_PUP_doy" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">CountryCode:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="CUSTDATA_PUP_countrycode" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">Αρ.Υποκ:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"  style="left:180px;"><input type="text" id="CUSTDATA_PUP_branch" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">Ταχ.Κώδικας:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="CUSTDATA_PUP_taxkod" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Παρατηρήσεις:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CUSTDATA_PUP_remarks" /></div>';
echo '</div>';


echo '</div>';  //contents


//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

echo  '<div class="PopUpWindowDataContentsBig2">';

echo '<div class="PopUpWindowFormLine" style="height:120px;">';
echo '<div class="PopUpWindowFormLineTitle">Delivery Notes:</div>';
echo  '<textarea class="PopUpWindowFormLineTextArea4" id="ITEMS_PUP_DeliveryNotes"  rows="6" cols="30"  value="" style="font-size:18px;height:100px;"></textarea>' ;
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Επαφή:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CUSTDATA_PUP_contact" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine" style="height:240px;">';
    echo '<div class="PopUpWindowFormLineTitle">Τηλέφωνα:</div>';
    
    echo '<div class="PopUpWindowFormLineListInputBox">';
         echo '<input type="text" id="CUSTDATA_PUP_NewPhone" placeholder="Εισάγετε Νέο Τηλέφωνο"/>';
         echo '<div class="PopUpWindowFormLineListInputBoxBtnAdd" id="CUSTDATA_PUP_newPhoneAddBtn" ></div>';
    echo '</div>';
    
    
    echo '<div class="PopUpWindowFormLineListRecordsBoxOuter" >';
    echo '<div class="PopUpWindowFormLineListRecordsBox" id="CUSTDATA_PUP_PopUpWindowFormLineListRecordsBox" >';
            
            echo '<div class="PopUpWindowFormLineListRecordsBoxDataBox" >';
                echo '<div class="PopUpWindowFormLineListRecordsBoxDataField">1234567890</div>';
                echo '<div class="PopUpWindowFormLineListInputBoxBtnTrash" id="CUSTDATA_PUP_PhoneTrashBtn1" ></div>';
            echo '</div>';
            echo '<div class="PopUpWindowFormLineListRecordsBoxDataBox" >';
                echo '<div class="PopUpWindowFormLineListRecordsBoxDataField">2695029175</div>';
                echo '<div class="PopUpWindowFormLineListInputBoxBtnTrash" id="CUSTDATA_PUP_PhoneTrashBtn2" ></div>';
            echo '</div>';
    
    
    echo '</div>';
    echo '</div>';

echo '</div>';




echo '<div class="PopUpWindowFormLine" >';
echo '<div class="PopUpWindowFormLineTitle2">Όροφος:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="CUSTDATA_PUP_floor" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">Κουδούνι:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"  style="left:180px;"><input type="text" id="CUSTDATA_PUP_ringname" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine" >';
echo '<div class="PopUpWindowFormLineTitle3">to Mobiles:</div>';
echo'<label class="switch"><input type="checkbox" id="CUSTDATA_PUP_toMobiles"><span class="slider round"></span></label>';
echo '</div>';




echo '</div>';  //contents2
//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CUSTDATA_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CUSTDATA_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CUSTDATA_PUP_
//-------------Login Window   END ----------------------------------------------------






//-------------phone SELECT UP  Window  --------------------------------------------------------
echo '<div id="CUSTDATA_PUP_TopSELECTWindow" class="TopSelectionContainer">';
echo '</div>';   //










echo '</body>';
echo '</html>';


?>