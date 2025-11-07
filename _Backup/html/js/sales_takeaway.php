<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/sales_takeaway.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';




echo '<div id="SALES3_Content" class="GridDiv" style="right:0px;">';
echo '</div>'; //end SALES3_Content




echo '</body>';
echo '</html>';


?>