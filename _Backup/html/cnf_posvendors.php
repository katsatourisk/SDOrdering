<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_posvendors.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFPOSVEND_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFPOSVEND_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="CNFPOSVEND_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="CNFPOSVEND_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="CNFPOSVEND_BtnDelete" ></div>';






echo '<div class="planBtn BtnLink"  id="CNFPOSVEND_BtnRegisterCompany" style="left:500px;"></div>';

echo '<div class="planBtn BtnUnlink"  id="CNFPOSVEND_BtnUnRegisterCompany" style="left:580px;"></div>';

echo '<div class="planBtn BtnChangeWaiter"  id="CNFPOSVEND_BtnResetAPItoken" style="left:660px;"></div>';

echo '<div class="planBtn BtnNoTblAcc"  id="CNFPOSVEND_BtnCompLoginTest" style="left:720px;"></div>';

echo '<div class="planBtn BtnSearch"  id="CNFPOSVEND_BtnCompViewPosTerminals" style="left:850px;"></div>';



echo '</div>';

echo '<div id="CNFPOSVEND_Content" class="GridDiv">';

echo '</div>';
















//-------------Popup Window  --------------------------------------------------------
echo '<div id="CNFPOSVEND_PopUpWindow" class="PopUpWindowData" style="height:600px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFPOSVEND_PUP_TopTitle" >POS Vendors</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFPOSVEND_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Ονομασία:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPOSVEND_PUP_name" /></div>';
echo '</div>';


/*
echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Vendor:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFPOSVEND_PUP_vendorBox"><SELECT id="CNFPOSVEND_PUP_vendor"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';
*/

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">URL:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPOSVEND_PUP_url" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Test URL:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPOSVEND_PUP_testurl" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Acquirer ID:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPOSVEND_PUP_acquirerId" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Token:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPOSVEND_PUP_Token" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Password:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPOSVEND_PUP_DevKey" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Remarks:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPOSVEND_PUP_remarks" /></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFPOSVEND_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFPOSVEND_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   // CNFPOSVEND_PUP_
//-------------Login Window   END ----------------------------------------------------
































//*xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx


//-------------Popup Window  --------------------------------------------------------
echo '<div id="CNFPOSVEND2_PopUpWindow" class="PopUpWindowData" style="height:250px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFPOSVEND_PUP2_TopTitle" >LINK TO DEVICE</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFPOSVEND_PUP2_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">...</div>';
echo '<div class="PopUpWindowFormLineInputBorder">ΠΡΟΣΟΧΗ!!! EFT POS Sync!</div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">ΑΑΔΕ Password:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPOSVEND_PUP2_aadepswd" /></div>';
echo '</div>';






echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFPOSVEND_PUP2_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFPOSVEND_PUP2_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   // CNFPOSVEND_PUP2_
//-------------Login Window   END ----------------------------------------------------




//xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx










echo '</body>';
echo '</html>';


?>