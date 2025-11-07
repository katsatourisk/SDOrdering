 <?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/cnf_general.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="CNFGENERAL_TopControls" class="GraphTopControls">';

echo  '<div class="GraphTopControlsSELECTBox" id="CNFGENERAL_FilterBox" style="left:250px;">
        <SELECT id="CNFGENERAL_Filter">
            <option value="%" SELECTED>ALL</option>
            <option value="LOGO_" >Logo</option>
            <option value="MYDATA" >MyData</option>
            <option value="ISR_" >Στ.Εκδότη</option>
       </SELECT></div>';


echo '<div class="GraphTopControlsInput"  style="left:650px; width:150px;"><input type="text" id="CNFGENERAL_SearchStrFilter" placeholder="Search Filter"/></div>';




echo '<div class="planBtn BtnRefresh"  id="CNFGENERAL_BtnRefresh" ></div>';
echo '<div class="planBtn BtnSave"  id="CNFGENERAL_BtnSave" ></div>';

echo '</div>';

echo '<div id="CNFGENERAL_Content" class="GridDiv">';

echo '</div>';



echo '</body>';
echo '</html>';


?>