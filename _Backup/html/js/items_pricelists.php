<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/items_pricelists.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="ITEMPRICELISTS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="ITEMPRICELISTS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="ITEMPRICELISTS_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="ITEMPRICELISTS_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="ITEMPRICELISTS_BtnDelete" ></div>';

echo '<div class="planBtn BtnFixPrices"  id="ITEMPRICELISTS_BtnFixPrices" ></div>';
echo '<div class="planBtn BtnMainPricesToAll"  id="ITEMPRICELISTS_BtnMainPricesToAll" ></div>';


echo '</div>';

echo '<div id="ITEMPRICELISTS_Content" class="GridDiv">';

echo '</div>';



//-------------Pop Up Window  --------------------------------------------------------
echo '<div id="ITEMPRICELISTS_PopUpWindow" class="PopUpWindowData" style="height:350px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="ITEMPRICELISTS_PUP_TopTitle" >RemarkCats</div>';
echo  '<div class="PopUpWindowDataTopClose" id="ITEMPRICELISTS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Όνομα:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMPRICELISTS_PUP_name" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Erp Code:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMPRICELISTS_PUP_erpCode" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle3">To Mobiles:</div>';
echo'<label class="switch"><input type="checkbox" id="ITEMPRICELISTS_PUP_ToMobiles"><span class="slider round"></span></label>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="ITEMPRICELISTS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="ITEMPRICELISTS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //ITEMPRICELISTS_PUP_
//-------------Login Window   END ----------------------------------------------------









//-------------popup Window  --------------------------------------------------------
echo '<div id="ITEMPRICELISTSn2_PopUpWindow" class="PopUpWindowData" style="height:300px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="ITEMPRICELISTSn2_PUP_TopTitle" >Main Prices To All Pricelists</div>';
echo  '<div class="PopUpWindowDataTopClose" id="ITEMPRICELISTSn2_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Κωδ.Επιβεβαίωσης:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="ITEMPRICELISTSn2_PUP_pswd" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Είστε Σίγουρος?:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="ITEMPRICELISTSn2_PUP_sureBox"><SELECT id="ITEMPRICELISTSn2_PUP_sure">
                <option value="0" SELECTED>ΟΧΙ, ΔΙΑΤΗΡΗΣΗ ΤΙΜΩΝ</option>
                <option value="1" >ΝΑΙ, Αλλαγή Τιμών Τιμοκαταλόγων</option>
                </SELECT></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="ITEMPRICELISTSn2_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="ITEMPRICELISTSn2_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //ITEMPRICELISTSn2_PUP_
//-------------Login Window   END ----------------------------------------------------







echo '</body>';
echo '</html>';


?>