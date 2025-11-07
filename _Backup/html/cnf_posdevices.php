<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_posdevices.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFPOSDEV_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="CNFPOSDEV_BtnRefresh" ></div>';

echo '<div class="planBtn BtnAdd"  id="CNFPOSDEV_BtnAdd" ></div>';
echo '<div class="planBtn BtnEdit"  id="CNFPOSDEV_BtnEdit" ></div>';
echo '<div class="planBtn BtnDelete"  id="CNFPOSDEV_BtnDelete" ></div>';




echo '<div class="planBtn BtnLink"  id="CNFPOSDEV_BtnLink" style="left:500px;"></div>';

echo '<div class="planBtn BtnCloudDown"  id="CNFPOSDEV_BtnGetTerminalsList" style="left:580px;"></div>';

echo '<div class="planBtn BtnCloudUp"  id="CNFPOSDEV_BtnProviderLink" style="left:660px;"></div>';

echo '<div class="planBtn BtnSearch"  id="CNFPOSDEV_BtnDevTest" style="left:850px;"></div>';



echo '</div>';

echo '<div id="CNFPOSDEV_Content" class="GridDiv">';

echo '</div>';



//-------------Popup Window  --------------------------------------------------------
echo '<div id="CNFPOSDEV_PopUpWindow" class="PopUpWindowData" style="height:660px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFPOSDEV_PUP_TopTitle" >POS Devices</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFPOSDEV_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Ονομασία:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPOSDEV_PUP_name" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Vendor:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFPOSDEV_PUP_vendorBox"><SELECT id="CNFPOSDEV_PUP_vendor"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">TID:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPOSDEV_PUP_tid" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">MID:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPOSDEV_PUP_mid" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Token:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPOSDEV_PUP_Token" /></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">DevKey:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPOSDEV_PUP_DevKey" /></div>';
echo '</div>';




echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle3">Normal or Test Mode:</div>';
echo'<label class="switch"><input type="checkbox" id="CNFPOSDEV_PUP_TestSlider"><span class="slider round"></span></label>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Remarks:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPOSDEV_PUP_remarks" /></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Type:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFPOSDEV_PUP_PosDevTypeBox"><SELECT id="CNFPOSDEV_PUP_PosDevType"><option value="0" SELECTED>None</option></SELECT></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFPOSDEV_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFPOSDEV_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   // CNFPOSDEV_PUP_
//-------------Login Window   END ----------------------------------------------------








//*xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx


//-------------Popup Window  --------------------------------------------------------
echo '<div id="CNFPOSDEV2_PopUpWindow" class="PopUpWindowData" style="height:250px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFPOSDEV_PUP2_TopTitle" >LINK TO DEVICE</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFPOSDEV_PUP2_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">...</div>';
echo '<div class="PopUpWindowFormLineInputBorder">ΠΡΟΣΟΧΗ!!! EFT POS Sync!</div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">ΑΑΔΕ Password:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFPOSDEV_PUP2_aadepswd" /></div>';
echo '</div>';






echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFPOSDEV_PUP2_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFPOSDEV_PUP2_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   // CNFPOSDEV_PUP2_
//-------------Login Window   END ----------------------------------------------------




//xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx










echo '</body>';
echo '</html>';


?>