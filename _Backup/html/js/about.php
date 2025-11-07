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
echo '<link rel="stylesheet" type="text/css" href="js/style.css" />';
echo '<script type="text/javascript">     
$(document).ready(function(){
var aboutpageHeight = $("#MainArea").height();
var newContactDataTop = parseInt(  (aboutpageHeight-276)/2 +  276 + 10 )  ;
var newContactDataTopStr = newContactDataTop.toString()+"px";
$("#ABOUT_ContactData").css("top", newContactDataTopStr);
});	
 </script>';


echo '</head>';

echo '<body>';
////var newContactDataTop = parseInt(    (((aboutpageHeight-276)/2) + aboutpageLogoHeight)+ 20 )  ;
//var aboutpageLogoHeight = $("#ABOUT_Logo").height();
//echo '<div style="position:absolute; top:50px; left: 100px; width: 600px; height:400px; background:url(/img/RAbout.png) no-repeat  0 0;">';
//echo '</div>';


echo '<div id="ABOUT_ContactData" style="position:absolute; top:80px;left:0px;right:0px;">';
echo '<div id="ABOUT_Logo" style="margin:auto; width: 500px; text-align:center; top:50px; ">';

//echo '<h2> Developed by: </h2>';
//echo '<br></br>';
//echo '<IMG SRC="img/droggitis300.png" ALT="logo">';

//echo '<br></br>';
//echo '<h4 style="color:#566573;">Στραβοπόδη 13 Ζάκυνθος ΤΚ:29100 </br>';
//echo 'Τηλ: 2695029175, 6974966193  email:info@droggitis.gr</br></h4>';

//echo '<a href="http://www.droggitis.gr/" target="_blank"> web: http://www.droggitis.gr </a></br>';
//echo 'email: <a href="mailto:info@droggitis.gr?Subject=Info%20-RSystem">info@droggitis.gr</a></br></h6>';
echo '</div>';
echo '</div>';


echo '</body></html>';


?>
