<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/items_items.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="ITEMS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="ITEMS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="ITEMS_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="ITEMS_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="ITEMS_BtnDelete" ></div>';
echo '<div class="planBtn BtnCarbonCopy"  id="ITEMS_BtnCarbonCopy" ></div>';
echo '<div class="planBtn BtnPause"  id="ITEMS_BtnPause" ></div>';
echo '<div class="planBtn BtnPlay"  id="ITEMS_BtnPlay" ></div>';


echo  '<div class="GraphTopControlsSELECTBox140" id="ITEMS_itemgroupsBox" style="left:300px;"><SELECT id="ITEMS_itemgroups"><option value="0" SELECTED>None</option></SELECT></div>';
echo  '<div class="GraphTopControlsSELECTBox140" id="ITEMS_itemcatsBox" style="left:450px;"><SELECT id="ITEMS_itemcats"><option value="0" SELECTED>None</option></SELECT></div>';


echo '</div>';

echo '<div id="ITEMS_Content" class="GridDiv">';

echo '</div>';







//***** POP UP WINDOWS TABS NEW  ************************************************
echo '<div id="ITEMS_PopUpWindow" class="PopUpWnd" style="top:5px; left:10px; height:630px;">';

echo  '<div class="PopUpWndTop">';
echo  '<div class="PopUpWndTopTitle" id="ITEMS_PUP_TopTitle" >Items</div>';
echo  '<div class="PopUpWndTopClose" id="ITEMS_PUP_TopCloseID"></div>';
echo  '</div>'; //end PopUpWndTop

//--------------
echo  '<div class="PopUpWndMainBody">';


echo  '<div class="PopUpWndTabsArea">';
echo  '<div class="PopUpWndTab" id="ITEMS_PUP_TabBtnItem"><a>General Data</a></div>';
echo  '<div class="PopUpWndTab" id="ITEMS_PUP_TabBtnPrices"><a>Price per Pricelist</a></div>';
echo  '<div class="PopUpWndTab" id="ITEMS_PUP_TabBtnPrinters"><a>Printers (simple)</a></div>';
echo  '<div class="PopUpWndTab" id="ITEMS_PUP_TabBtnRemarks"><a>Remarks</a></div>';
echo  '<div class="PopUpWndTab" id="ITEMS_PUP_TabBtnRemarkPrices"><a>Remark Prices</a></div>';
echo  '<div class="PopUpWndTab" id="ITEMS_PUP_TabBtnQR"><a>QRCode Menu</a></div>';
echo  '</div>';  //PopUpWndTabsArea




echo  '<div class="PopUpWndContents"  id="ITEMS_PUP_Tab01Item">';  //--------------------------


echo  '<div class="PopUpWndContentsColumn">';    //************************


echo '<div class="PopUpWndFormLine">';
echo '<div class="PopUpWndFormLineBox">';
echo '<div class="PopUpWndFormLineTitle">Περιγραφή:</div>';
echo '<div class="PopUpWndFormLineInputBorder"><input type="text" id="ITEMS_PUP_name" /></div>';
echo  '</div>';  //PopUpWndFormLineBox
echo  '</div>';  //PopUpWndFormLine



echo '<div class="PopUpWndFormLine">';
echo '<div class="PopUpWndFormLineBox">';
echo '<div class="PopUpWndFormLineTitle">Group:</div>';
echo  '<div class="PopUpWndFormLineSELECT" id="ITEMS_PUPitemgroupsBox"><SELECT id="ITEMS_PUPitemgroups"><option value="0" SELECTED>NONE</option></SELECT></div>';
echo  '</div>';  //PopUpWndFormLineBox
echo  '</div>';  //PopUpWndFormLine


echo '<div class="PopUpWndFormLine">';
echo '<div class="PopUpWndFormLineBox">';
echo '<div class="PopUpWndFormLineTitle">Κατηγορία:</div>';
echo  '<div class="PopUpWndFormLineSELECT" id="ITEMS_PUP_itemCatsBox"><SELECT id="ITEMS_PUP_itemCats"><option value="0" SELECTED>NONE</option></SELECT></div>';
echo  '</div>';  //PopUpWndFormLineBox
echo  '</div>';  //PopUpWndFormLine


echo '<div class="PopUpWndFormLine">';
echo '<div class="PopUpWndFormLineBox">';
echo '<div class="PopUpWndFormLineTitle">MyData:</div>';
echo  '<div class="PopUpWndFormLineSELECT" id="ITEMS_PUP_MyDataCatBox"><SELECT id="ITEMS_PUP_MyDataCat"><option value="1" SELECTED>ΕΜΠΟΡΕΥΜΑΤΑ</option></SELECT></div>';
echo  '</div>';  //PopUpWndFormLineBox
echo  '</div>';  //PopUpWndFormLine


echo '<div class="PopUpWndFormLine">';
echo '<div class="PopUpWndFormLineBox">';
echo '<div class="PopUpWndFormLineTitle">Μον.Μέτρησης:</div>';
echo  '<div class="PopUpWndFormLineSELECT" id="ITEMS_PUP_MMBox"><SELECT id="ITEMS_PUP_MM"><option value="1" SELECTED>TEMAXIA</option></SELECT></div>';
echo  '</div>';  //PopUpWndFormLineBox
echo  '</div>';  //PopUpWndFormLine



echo '<div class="PopUpWndFormLine">';
echo '<div class="PopUpWndFormLineBox" style="width:150px;">';
echo '<div class="PopUpWndFormLineTitle">Προτ.Εκτύπωσης:</div>';
echo '<div class="PopUpWndFormLineInputBorder"><input type="text" id="ITEMS_PUP_reppr" /></div>';
echo  '</div>';  //PopUpWndFormLineBox
echo '<div class="PopUpWndFormLineBox" style="width:150px;">';
echo '<div class="PopUpWndFormLineTitle">ERP Code:</div>';
echo '<div class="PopUpWndFormLineInputBorder"><input type="text" id="ITEMS_PUP_erpcode" /></div>';
echo  '</div>';  //PopUpWndFormLineBox
echo  '</div>';  //PopUpWndFormLine




echo '<div class="PopUpWndFormLine">';
echo '<div class="PopUpWndFormLineBox">';
echo '<div class="PopUpWndFormLineTitle">Τμήμα Ταμειακής:</div>';
echo  '<div class="PopUpWndFormLineSELECT" id="ITEMS_PUP_EcrDepBox"><SELECT id="ITEMS_PUP_EcrDep"><option value="1" SELECTED>ΕΜΠΟΡΕΥΜΑΤΑ</option></SELECT></div>';
echo  '</div>';  //PopUpWndFormLineBox
echo  '</div>';  //PopUpWndFormLine





echo  '</div>'; //PopUpWndContentsColumn   #01  ******














echo  '<div class="PopUpWndContentsColumn"  style="left:380px;">';    //************************


echo '<div class="PopUpWndFormLine">';
echo '<div class="PopUpWndFormLineBox">';
echo '<div class="PopUpWndFormLineTitle">Περιγραφή2:</div>';
echo '<div class="PopUpWndFormLineInputBorder"><input type="text" id="ITEMS_PUP_name2" /></div>';
echo  '</div>';  //PopUpWndFormLineBox
echo  '</div>';  //PopUpWndFormLine

echo '<div class="PopUpWndFormLine">';
echo '<div class="PopUpWndFormLineBox">';
echo '<div class="PopUpWndFormLineTitle">Σειρά Σερβιρίσματος:</div>';
echo  '<div class="PopUpWndFormLineSELECT" id="ITEMS_PUP_itemSrvPrBox"><SELECT id="ITEMS_PUP_itemSrvPr"><option value="0" SELECTED>None</option></SELECT></div>';
echo  '</div>';  //PopUpWndFormLineBox
echo  '</div>';  //PopUpWndFormLine



echo '<div class="PopUpWndFormLine" style="height:120px;">';
echo '<div class="PopUpWndFormLineBox" >';
echo '<div class="PopUpWndFormLineTitle">Kitchen Notes:</div>';
echo  '<textarea class="PopUpWndFormLineTextArea4" id="ITEMS_PUP_Knotes"  rows="4" cols="48"  value="" ></textarea>' ;
echo  '</div>';  //PopUpWndFormLineBox
echo  '</div>';  //PopUpWndFormLine




echo '<div class="PopUpWndFormLine" style="height:120px;">';
echo '<div class="PopUpWndFormLineBox">';
echo '<div class="PopUpWndFormLineTitle">Χρώμα Button:</div>';
echo  '<div class="PopUpWndFormLineSELECT" id="ITEMS_PUP_itemCatColorBtnBox"><SELECT id="ITEMS_PUP_itemCatColorBtn"><option value="0" SELECTED>None</option></SELECT></div>';
echo  '</div>';  //PopUpWndFormLineBox
echo  '</div>';  //PopUpWndFormLine


echo '<div class="PopUpWndFormLine" style="height:80px;">';
echo '<div class="PopUpWndFormLineBox" style="width:150px;">';
echo '<div class="PopUpWndFormLineTitle">to RSystem3 Cloud:</div>';
echo'<label class="switch"><input type="checkbox" id="ITEMS_PUP_toCloud"><span class="slider round"></span></label>';
echo  '</div>';  //PopUpWndFormLineBox

/*
echo '<div class="PopUpWndFormLineBox">';
echo '<div class="PopUpWndFormLineTitle">CashReg Dep:</div>';
echo '<div class="PopUpWndFormLineInputBorder"><input type="text" id="ITEMS_PUP_cashdep" /></div>';
echo  '</div>';  //PopUpWndFormLineBox
*/


echo  '</div>';  //PopUpWndFormLine



echo  '</div>'; //PopUpWndContentsColumn   #02 ******








echo  '</div>'; //PopUpWndContents  //--------------ITEMS_PUP_Tab01Item---------------------













//####################################################  TAB02

echo  '<div class="PopUpWndContents"  id="ITEMS_PUP_Tab02Prices">';  //--------------------------

echo '<div class="PopUpWndContentsTop">';
echo  '<div class="PopUpWndTopTitle" id="ITEMS_PUP_Tab02Prices_Title" >Item</div>';
echo  '</div>';  //PopUpWndContentsTop

echo '<div class="PopUpWndContentsBody" id="ITEMS_PUP_Tab02Prices_Body">';
echo  '</div>';  //PopUpWndContentsBody

echo  '</div>';  //-----------ITEMS_PUP_Tab02Prices----------------





//#################################################### TAB03

//echo '<div class="planBtn BtnAdd"  id="ITEMS_BtnAdd" ></div>';
echo  '<div class="PopUpWndContents"  id="ITEMS_PUP_Tab03Printers">';  //--------------------------

echo '<div class="PopUpWndContentsTop">';
echo  '<div class="PopUpWndTopTitle" id="ITEMS_PUP_Tab03Printers_Title" >Item</div>';
echo '<div class="PopUpWndBtn PopUpWndBtnSelectAll"  id="ITEMS_PUP_TAB03_SelectAll" ></div>';
echo '<div class="PopUpWndBtn PopUpWndBtnSelectNone"  id="ITEMS_PUP_TAB03_SelectNone" ></div>';
echo  '</div>';  //PopUpWndContentsTop

echo '<div class="PopUpWndContentsFullWidthColumn" id="ITEMS_PUP_Tab03Printers_Body">';
echo  '</div>';  //PopUpWndContentsColumn

echo  '</div>';  //-----------ITEMS_PUP_Tab03Printers----------------





//#################################################### TAB04

echo  '<div class="PopUpWndContents"  id="ITEMS_PUP_Tab04Remarks">';  //--------------------------

echo '<div class="PopUpWndContentsTop">';
echo  '<div class="PopUpWndTopTitle" id="ITEMS_PUP_Tab04Remarks_Title" >Item</div>';
echo '<div class="PopUpWndBtn PopUpWndBtnSelectAll"  id="ITEMS_PUP_TAB04_SelectAll" ></div>';
echo '<div class="PopUpWndBtn PopUpWndBtnSelectNone"  id="ITEMS_PUP_TAB04_SelectNone" ></div>';
echo  '<div class="GraphTopControlsSELECTBox140" id="ITEMS_PUP_TAB04_RemCatsBox" style="left:500px;"><SELECT id="ITEMS_PUP_TAB04_RemCats"><option value="0" SELECTED>None</option></SELECT></div>';

echo  '</div>';  //PopUpWndContentsTop

echo '<div class="PopUpWndContentsFullWidthColumn" id="ITEMS_PUP_Tab04Remarks_Body">';
echo  '</div>';  //PopUpWndContentsColumn

echo  '</div>';  //-----------ITEMS_PUP_Tab04Remarks----------------







//####################################################  TAB05

echo  '<div class="PopUpWndContents"  id="ITEMS_PUP_Tab05RemarkPrices">';  //--------------------------

echo '<div class="PopUpWndContentsTop">';
echo  '<div class="PopUpWndTopTitle" id="ITEMS_PUP_Tab05RemarkPrices_Title" >Item</div>';
echo  '<div class="GraphTopControlsSELECTBox140" id="ITEMS_PUP_TAB05_RemCatsBox" style="left:350px;"><SELECT id="ITEMS_PUP_TAB05_RemCats"><option value="0" SELECTED>None</option></SELECT></div>';
echo  '<div class="GraphTopControlsSELECTBox140" id="ITEMS_PUP_TAB05_RemPrlistsBox" style="left:500px;"><SELECT id="ITEMS_PUP_TAB05_RemPrlists"><option value="0" SELECTED>None</option></SELECT></div>';

echo  '</div>';  //PopUpWndContentsTop

echo '<div class="PopUpWndContentsBody" id="ITEMS_PUP_Tab05RemarkPrices_Body">';
echo  '</div>';  //PopUpWndContentsBody

echo  '</div>';  //-----------ITEMS_PUP_Tab05RemarkPrices----------------








//####################################################  TAB06

echo  '<div class="PopUpWndContents"  id="ITEMS_PUP_Tab06QrCode">';  //--------------------------

echo '<div class="PopUpWndContentsTop">';
echo  '<div class="PopUpWndTopTitle" id="ITEMS_PUP_Tab06QrCode_Title" >Item</div>';
echo  '<div class="GraphTopControlsSELECTBox140" id="ITEMS_PUP_Tab06QrCodeLangBox" style="left:350px;"><SELECT id="ITEMS_PUP_Tab06QrCodeLang"><option value="1" SELECTED>Ελληνικά</option><option value="2">English</option></SELECT></div>';
echo  '</div>';  //PopUpWndContentsTop

echo '<div class="PopUpWndContentsColumn" id="ITEMS_PUP_Tab06QrCode_Body">';

echo '<div class="PopUpWndFormLine">';
echo '<div class="PopUpWndFormLineBox">';
echo '<div class="PopUpWndFormLineTitle">Ονομασία:</div>';
echo '<div class="PopUpWndFormLineInputBorder"><input type="text" id="ITEMS_PUP_Tab06QrCodeName" /></div>';
echo  '</div>';  //PopUpWndFormLineBox
echo  '</div>';  //PopUpWndFormLine


echo '<div class="PopUpWndFormLine" style="height:120px;">';
echo '<div class="PopUpWndFormLineBox" >';
echo '<div class="PopUpWndFormLineTitle">Αναλυτική Περιγραφή:</div>';
echo  '<textarea class="PopUpWndFormLineTextArea4" id="ITEMS_PUP_Tab06QrCodeDetails"  rows="4" cols="48"  value="" ></textarea>' ;
echo  '</div>';  //PopUpWndFormLineBox
echo  '</div>';  //PopUpWndFormLine


echo '<div class="PopUpWndFormLine" style="height:80px;">';
echo '<div class="PopUpWndFormLineBox" style="width:150px;">';
echo '<div class="PopUpWndFormLineTitle">QRcode Menu:</div>';
echo'<label class="switch"><input type="checkbox" id="ITEMS_PUP_Tab06QrCodeQrCodeON"><span class="slider round"></span></label>';
echo  '</div>';  //PopUpWndFormLineBox
//echo '<div class="PopUpWndFormLineBox">';
//echo '<div class="PopUpWndFormLineTitle">Menu Priority:</div>';
//echo '<div class="PopUpWndFormLineInputBorder"><input type="text" id="ITEMS_PUP_Tab06QrCodeMenuPr" /></div>';
//echo  '</div>';  //PopUpWndFormLineBox
echo  '</div>';  //PopUpWndFormLine





echo  '</div>';  //ITEMS_PUP_Tab06QrCode_Body

echo  '</div>';  //-----------ITEMS_PUP_Tab06QrCode----------------










//#######################################################

echo  '</div>'; //PopUpWndMainBody
//--------------

echo '<div class="PopUpWndBottom">';
echo '<div id="ITEMS_PUP_CancelBtn" class="PopUpWndCancel"></div>';
echo '<div id="ITEMS_PUP_OkBtn" class="PopUpWndOK"></div>';
echo '</div>';  //end PopUpWndBottom


echo '</div>';  //end pou up
//***** POP UP WINDOWS TABS NEW  END   ************************************************



























/*


//-------------pop up Window  --------------------------------------------------------
echo '<div id="ITEMS_PopUpWindow" class="PopUpWindowData" style="top:5px; height:750px; width:420px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="ITEMS_PUP_TopTitle" >Items</div>';
echo  '<div class="PopUpWindowDataTopClose" id="ITEMS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Περιγραφή:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMS_PUP_name" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Περιγραφή2:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMS_PUP_name2" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Group:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMS_PUPitemgroupsBox"><SELECT id="ITEMS_PUPitemgroups"><option value="0" SELECTED>NONE</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Κατηγορία:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMS_PUP_itemCatsBox"><SELECT id="ITEMS_PUP_itemCats"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">MyData:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMS_PUP_MyDataCatBox"><SELECT id="ITEMS_PUP_MyDataCat"><option value="1" SELECTED>ΕΜΠΟΡΕΥΜΑΤΑ</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Μον.Μέτρησης:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMS_PUP_MMBox"><SELECT id="ITEMS_PUP_MM"><option value="1" SELECTED>TEMAXIA</option></SELECT></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Σειρά Σερβιρίσματος:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMS_PUP_itemSrvPrBox"><SELECT id="ITEMS_PUP_itemSrvPr"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle2">Προτ.Εκτύπωσης:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2"><input type="text" id="ITEMS_PUP_reppr" /></div>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">ERP Code:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type="text" id="ITEMS_PUP_erpcode" /></div>';
echo '</div>';




echo '<div class="PopUpWindowFormLine" style="height:80px;">';
echo '<div class="PopUpWindowFormLineTitle">Kitchen Notes:</div>';
//echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMS_PUP_erpcode" /></div>';
echo  '<textarea class="PopUpWindowFormLineTextArea4" id="ITEMS_PUP_Knotes"  rows="4" cols="48"  value="" ></textarea>' ;
//echo  '<textarea class="PopUpWindowFormLineTextArea4" id="ITEMS_PUP_Knotes"  rows="4" cols="160"  value=""  style="width:130px;"></textarea>' ;

echo '</div>';


echo '<div class="PopUpWindowFormLine" >';
echo '<div class="PopUpWindowFormLineTitle3">to RSystem3 Cloud:</div>';
echo'<label class="switch"><input type="checkbox" id="ITEMS_PUP_toCloud"><span class="slider round"></span></label>';
echo '<div class="PopUpWindowFormLineTitle2" style="left:180px;">CashReg Dep:</div>';
echo '<div class="PopUpWindowFormLineInputBorder2" style="left:180px;"><input type="text" id="ITEMS_PUP_cashdep" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Χρώμα Button:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMS_PUP_itemCatColorBtnBox"><SELECT id="ITEMS_PUP_itemCatColorBtn"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';







echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="ITEMS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="ITEMS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //ITEMS_PUP_
//-------------Login Window   END ----------------------------------------------------

*/











echo '</body>';
echo '</html>';


?>