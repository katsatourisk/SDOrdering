<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_stresstest.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';





echo '<div id="SNFSTRESS_TopControls" class="GraphTopControls">';
//echo '<div class="planBtn BtnRefresh"  id="SNFSTRESS_BtnRefresh" ></div>';

echo '<div class="planBtn BtnDataImport"  id="SNFSTRESS_BtnDataImport" ></div>';
//echo '<div class="planBtn BtnEdit"  id="SNFSTRESS_BtnEdit" ></div>';
//echo '<div class="planBtn BtnDelete"  id="SNFSTRESS_BtnDelete" ></div>';

echo '</div>';

echo '<div id="SNFSTRESS_Content" class="GridDiv">';


echo '<div style="position:absolute; top:80px;left:0px;right:0px; font-size:24px; text-align:center;">';
echo '<h6 style="color:red;">ΠΡΟΣΟΧΗ!!! Η εκτέλεση της εργασίας θα περάσει νέες εγγραφές στο σύστημα!</h6></br>';
echo '</div>';

echo '<div style="position:absolute; top:150px;left:0px;right:0px; font-size:24px; text-align:center;">';
echo '<h6 style="color:red;">ΜΗΝ ΤΟ ΔΟΚΙΜΑΣΕΤΕ ΣΕ ΚΑΝΟΝΙΚΗ ΛΕΙΤΟΥΡΓΙΑ</h6></br>';
echo '</div>';


echo '<div style="position:absolute; top:180px;left:0px;right:0px; text-align:center;">';
echo '<div style="margin:auto; width: 500px; text-align:center; ">';
echo '<IMG SRC="img/RSystemLogo.png" ALT="logo">';
echo '</div>';
echo '</div>';


echo '</div>';







//-------------popup Window  --------------------------------------------------------
echo '<div id="SNFSTRESS_PopUpWindow" class="PopUpWindowData" style="height:600px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="SNFSTRESS_PUP_TopTitle" >Paremeters</div>';
echo  '<div class="PopUpWindowDataTopClose" id="SNFSTRESS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Παραγγελίες:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="number" id="SNFSTRESS_PUP_NumOfOrders" value="30"/></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Min OrderLines:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="number" id="SNFSTRESS_PUP_MinOrderLines" value="2"/></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Max OrderLines:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="number" id="SNFSTRESS_PUP_MaxOrderLines" value="10"/></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Max ReamrkLines:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="number" id="SNFSTRESS_PUP_MaxRemarkLines" value="2"/></div>';
echo '</div>';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Sleep (msec):</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="number" id="SNFSTRESS_PUP_SleepVal" value="500"/></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Διαδικασία:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="SNFSTRESS_PUP_WhatToDoBox"><SELECT id="SNFSTRESS_PUP_WhatToDo">
                <option value="1" >Παραγγελίες</option>
                <option value="2" SELECTED>Παραγγ.+ Αποδείξεις</option>
                <option value="3" >Παραγγ.+Αποδ.+Εξοφλήσεις</option>
                </SELECT></div>';
echo '</div>';



echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Κωδ.Επιβεβαίωσης:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="SNFSTRESS_PUP_pswd" /></div>';
echo '</div>';




echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Είστε Σίγουρος?:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="SNFSTRESS_PUP_sureBox"><SELECT id="SNFSTRESS_PUP_sure">
                <option value="0" SELECTED>ΟΧΙ, ΔΙΑΤΗΡΗΣΗ ΑΡΧΕΙΩΝ</option>
                <option value="1" >ΝΑΙ, Εκτέλεση Stress Test</option>
                </SELECT></div>';
echo '</div>';



echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="SNFSTRESS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="SNFSTRESS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //SNFSTRESS_PUP_
//-------------Login Window   END ----------------------------------------------------





echo '</body>';
echo '</html>';


?>