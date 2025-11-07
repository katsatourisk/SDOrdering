<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_backupdatabase.js" type="text/javascript"></script>';
echo '</head>';

echo '<body>';








echo '<div id="CNFBACKUP_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnDataImport"  id="CNFBACKUP_BtnBackup" ></div>';
echo '</div>';



echo '<div id="CNFBACKUP_Content" class="GridDiv">';




echo '<div style="position:absolute; top:80px;left:0px;right:0px; font-size:24px; text-align:center;">';
echo '<h6 style="color:red;">ΠΡΟΣΟΧΗ!!! Η λανθασμένη εκτέλεση της εργασίας μπορεί να προκαλέσει απώλεια στοιχείων!</h6></br>';
echo '</div>';


echo '<div style="position:absolute; top:180px;left:0px;right:0px; text-align:center;">';
echo '<div style="margin:auto; width: 500px; text-align:center; ">';
echo '<IMG SRC="img/RSystemLogo.png" ALT="logo">';
echo '</div>';
echo '</div>';




echo '</div>';











//-------------popup Window  --------------------------------------------------------
echo '<div id="CNFBACKUP_PopUpWindow" class="PopUpWindowData" style="height:300px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFBACKUP_PUP_TopTitle" >Backup Database</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFBACKUP_PUP_TopCloseID"></div>';
echo  '</div>';




echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Παλαιά Database:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFBACKUP_PUP_Dbname" value="RSystem3"/></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Κωδ.Επιβεβαίωσης:</div>';
echo '<div class="PopUpWindowFormLineInputBorder"><input type="text" id="CNFBACKUP_PUP_pswd" /></div>';
echo '</div>';

echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Είστε Σίγουρος?:</div>';
echo  '<div class="PopUpWindowContentsFormFieldSELECT" id="CNFBACKUP_PUP_sureBox"><SELECT id="CNFBACKUP_PUP_sure">
                <option value="0" SELECTED>ΟΧΙ, Συνέχεια</option>
                <option value="1" >ΝΑΙ, Backup Database</option>
                </SELECT></div>';
echo '</div>';



echo '</div>';  //contents



echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFBACKUP_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="CNFBACKUP_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFBACKUP_PUP_
//-------------Login Window   END ----------------------------------------------------











//-------------popup Window 2 --------------------------------------------------------
echo '<div id="CNFBACKUP_PopUpWindow2" class="PopUpWindowData" style="height:300px;">';




echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="CNFBACKUP_PUP_TopTitle2" >Download Backup File</div>';
echo  '<div class="PopUpWindowDataTopClose" id="CNFBACKUP_PUP_TopCloseID2"></div>';
echo  '</div>';




echo  '<div class="PopUpWindowDataContents">';


echo '<div class="PopUpWindowFormLine">';
echo '<div class="PopUpWindowFormLineTitle">Click to Download:</div>';
echo '<div class="PopUpWindowGeneralSpace">';
echo '<div class="planBtn BtnDownload"  id="CNFBACKUP_BtnDownloadBackup" style="left:100px;top:20px;"></div>';
echo '</div>';
echo '</div>';

echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="CNFBACKUP_PUP_OkBtn2" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //CNFBACKUP_PUP_
//-------------Login Window 2  END ----------------------------------------------------








echo '</body>';
echo '</html>';


?>