<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1';
$usercheckpoint = "1";
}


echo '<!DOCTYPE html>';

echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';

echo '<script src="js/qrcode.min.js" type="text/javascript"></script>';


echo '<script src="js/about.js" type="text/javascript"></script>';

/*
echo '<script type="text/javascript">     
$(document).ready(function(){
var aboutpageHeight = $("#MainArea").height();
var newContactDataTop = parseInt(  (aboutpageHeight-276)/2 +  276 + 10 )  ;
var newContactDataTopStr = newContactDataTop.toString()+"px";
$("#ABOUT_ContactData").css("top", newContactDataTopStr);
});	
 </script>';
*/

echo '</head>';

echo '<body>';

echo '<div id="ABOUT_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="ABOUT_BtnRefresh" ></div>';
//echo '<div class="planBtn BtnSave"  id="ABOUT_BtnSave" ></div>';

echo '</div>';


//echo '<div id="ABOUT_Content" class="MainPrgdiv">';
echo '<div id="ABOUT_Content" class="GridDiv">';




echo '<div style="position:absolute; top:180px;left:0px;right:0px; text-align:center;">';
echo '<div style="margin:auto; width: 500px; text-align:center; ">';
echo '<IMG SRC="img/RSystemLogo.png" ALT="logo">';
echo '</div>';
echo '</div>';





echo '<div id="ABOUT_Data" style="position:absolute; top:600px;left:10px; right:10px; height: 40px; font-size:12px; text-align:left;">';

echo '<div class="TextDiv8" style="top:5px;left:10px;">Installation:</div>';
echo '<div class="TextDiv10"  style="top:20px;left:10px;" id="ABOUT_installation">NONE</div>';

echo '<div class="TextDiv8"  style="top:5px;left:150px;">Serial Number:</div>';
echo '<div class="TextDiv10"  style="top:20px;left:150px;" id="ABOUT_SerialNumber">NONE</div>';

echo '<div class="TextDiv8"  style="top:5px;left:310px;">Version:</div>';
echo '<div class="TextDiv10"  style="top:20px;left:310px;" id="ABOUT_Version">NONE</div>';


echo '<div class="TextDiv10"  style="top:20px;left:460px;" id="ABOUT_Edition"></div>';

/*
echo '<div class="TextDiv8"  style="top:5px;left:460px;">Limit Date:</div>';
echo '<div class="TextDiv10"  style="top:20px;left:460px;" id="ABOUT_LimitDttm">NONE</div>';

echo '<div class="TextDiv8"  style="top:5px;left:610px;">Mobile App:</div>';
echo '<div class="TextDiv10"  style="top:20px;left:610px;" id="ABOUT_MobApp">NONE</div>';

echo '<div class="TextDiv8"  style="top:5px;left:760px;">Num Of Mobile Lic:</div>';
echo '<div class="TextDiv10"  style="top:20px;left:760px;" id="ABOUT_NumOfMobLic">NONE</div>';
echo '</div>';
*/



echo '<div id="ABOUT_MobAppQRcode" style="position:absolute; bottom:30px; right:20px; width:120px; height: 120px; ">';
echo '</div>';




echo '</div>';





////var newContactDataTop = parseInt(    (((aboutpageHeight-276)/2) + aboutpageLogoHeight)+ 20 )  ;
//var aboutpageLogoHeight = $("#ABOUT_Logo").height();
//echo '<div style="position:absolute; top:50px; left: 100px; width: 600px; height:400px; background:url(/img/RAbout.png) no-repeat  0 0;">';
//echo '</div>';


//echo '<div id="ABOUT_ContactData" style="position:absolute; top:80px;left:0px;right:0px;">';
//echo '<div id="ABOUT_Logo" style="margin:auto; width: 500px; text-align:center; top:50px; ">';

//echo '<h2> Developed by: </h2>';
//echo '<br></br>';
//echo '<IMG SRC="img/droggitis300.png" ALT="logo">';

//echo '<br></br>';
//echo '<h4 style="color:#566573;">Στραβοπόδη 13 Ζάκυνθος ΤΚ:29100 </br>';
//echo 'Τηλ: 2695029175, 6974966193  email:info@droggitis.gr</br></h4>';

//echo '<a href="http://www.droggitis.gr/" target="_blank"> web: http://www.droggitis.gr </a></br>';
//echo 'email: <a href="mailto:info@droggitis.gr?Subject=Info%20-RSystem">info@droggitis.gr</a></br></h6>';
//echo '</div>';
//echo '</div>';


echo '</body></html>';


?>
