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

/*
echo '<div id="SALES3_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="SALES3_BtnRefresh" ></div>';
echo '<div class="planBtn BtnAdd"  id="SALES3_BtnAdd" ></div>';
echo '<div class="planBtn BtnPrint"  id="SALES3_BtnPrint" style="left:200px"></div>';
echo '<div class="planBtn BtnPerson"  id="SALES3_BtnCustomer" style="left:100px"></div>';
echo '<div class="planBtn BtnNote"  id="SALES3_BtnNote" style="left:300px"></div>';
echo '<div class="planBtn BtnSelectNone"  id="SALES3_BtnSelectNone" style="left:400px;"></div>';
echo '<div class="planBtn BtnSelectAll"  id="SALES3_BtnSelectAll" style="left:460px;"></div>';
echo '<div class="planBtn BtnTrash"  id="SALES3_BtnTrash" style="left:650px;"></div>';
echo '</div>';
*/



echo '<div id="SALES3_Content" class="GridDiv" style="right:0px;">';
echo '</div>'; //end SALES3_Content


/*
echo '<div id="SALES3_Content2" class="GridDivRight" style="width:250px;">';
echo '<div class="GridDivRightTitle" style="top:0px;">Delivery Boy:</div>';
echo '<div class="GridDivRightBox"  id="SALES3_Waiters" style="top:30px;bottom:80px"></div>';
echo '<div id="SALES3_OkBtn" class="PopUpWindowOK" style="right:100px;"></div>';
echo '</div>';  //end SALES3_Content2
*/




echo '</body>';
echo '</html>';


?>