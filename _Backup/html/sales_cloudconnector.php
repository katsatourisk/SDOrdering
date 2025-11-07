<?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/sales_cloudconnector.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="SLCLOUDCONN_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="SLCLOUDCONN_BtnRefresh" ></div>';


echo '<div class="planBtn BtnStop"  id="SLCLOUDCONN_BtnStop" ></div>';


//echo '<div class="planBtn BtnAdd"  id="SLCLOUDCONN_BtnAdd" ></div>';
//echo '<div class="planBtn BtnEdit"  id="SLCLOUDCONN_BtnEdit" ></div>';
//echo '<div class="planBtn BtnDelete"  id="SLCLOUDCONN_BtnDelete" ></div>';




echo '</div>';

echo '<div id="SLCLOUDCONN_Content" class="GridDiv">';
//---------------------------------------------------------------

echo '<div class="ProgressBarContainerBox">';

    echo '<div class="ProgressBarContainer"> ';
    echo '<div id="SLCLOUDCONN_ProgressBarTime" class="ProgressBarContainerMeter">10</div>  ';
    echo '</div>   ';

echo '</div>   ';


//---------------------------------------------------------------
echo '</div>';





echo '</body>';
echo '</html>';


?>