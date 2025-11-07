<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/rep_parastatika.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="REPPARASTL_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="REPPARASTL_BtnRefresh" ></div>';

//echo '<div class="planBtn BtnPrint"  id="REPPARASTL_BtnPrint" style="left:200px"></div>';

echo '<div class="GraphTopControlsInput"  style="left:10px;"><input type="text" id="REPPARASTL_DateAsked" placeholder="Date"/></div>';



//echo '<div class="planBtn BtnAdd"  id="REPPARASTL_BtnAdd" ></div>';
//echo '<div class="planBtn BtnReceipt"  id="REPPARASTL_BtnReceipt" ></div>';
//echo '<div class="planBtn BtnPayment"  id="REPPARASTL_BtnPayment" ></div>';

//echo '<div class="planBtn BtnPerson"  id="REPPARASTL_BtnCustomer" style="left:100px"></div>';
//echo '<div class="planBtn BtnMoveTbl"  id="REPPARASTL_BtnMoveTbl" ></div>';
//echo '<div class="planBtn BtnNote"  id="REPPARASTL_BtnNote" style="left:300px"></div>';
//echo '<div class="planBtn BtnReceiptAll"  id="REPPARASTL_BtnReceiptall"></div>';
//echo '<div class="planBtn BtnPayall"  id="REPPARASTL_BtnPayAll" ></div>';
//echo '<div class="planBtn BtnPayall"  id="REPPARASTL_BtnPayAll" ></div>';
//echo '<div class="planBtn BtnChangeWaiter"  id="REPPARASTL_ChangeWaiter" ></div>';

//echo '<div class="planBtn BtnSend"  id="REPPARASTL_BtnSend" ></div>';

//echo '<div class="planBtn BtnSelectNone"  id="REPPARASTL_BtnSelectNone" style="left:400px;"></div>';
//echo '<div class="planBtn BtnSelectAll"  id="REPPARASTL_BtnSelectAll" style="left:460px;"></div>';

echo '<div class="planBtn BtnPrint"  id="REPPARASTL_BtnPrint" style="left:650px;"></div>';



//echo  '<div class="GraphTopControlsSELECTBox" id="REPPARASTL_postsBox" style="left:650px;"><SELECT id="REPPARASTL_posts"><option value="0" SELECTED>ΟΛΑ ΤΑ ΠΟΣΤΑ</option></SELECT></div>';

echo '</div>';




echo '<div id="REPPARASTL_Content" class="GridDiv" style="right:0px;">';
echo '</div>'; //end REPPARASTL_Content



echo '</body>';
echo '</html>';


?>