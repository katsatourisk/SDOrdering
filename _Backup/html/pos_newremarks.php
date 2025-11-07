<?php

session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';
echo '<script src="js/pos_newremarks.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

//echo '<div id="POSNEWREMARKS_screen" class="POSDivContents" style="margin:15px; padding:15px; background-color:#33CC00;">';
echo '<div id="POSNEWREMARKS_screen" class="POSDivContents" style="margin:10px; padding:10px; background-color:#FF6600;">';


echo '<div id="POSNEWREMARKS_LeftDiv" class="POSDivLeftDiv">';

echo '<div id="POSNEWREMARKS_TopDiv" class="POSDivLeftTopDiv">';

    echo '<div id="POSNEWREMARKS_TopDivRemDescr" class="POSDivLeftDivRemarksItemName"></div>';
    
    
    
    echo '<div id="POSNEWREMARKS_TopDivRemCategs" class="POSDivLeftDivCategs" style="position:absolute; top:65px; left:5px;right:0px; bottom:65px;"></div>';
    echo '<div id="POSNEWREMARKS_TopDivRemMults"  style="position:absolute; bottom:0px; left:5px; right:0px;  height:60px; text-align:center; padding: 0px; margin:0px; overflow-x:hidden; 
                                    overflow-y:auto; background-color:#E0E0E0  ;  border-width: 2px; border-style: solid; 	border-color: #000080 ; 
                                    -webkit-border-radius: 3px;   -moz-border-radius: 3px;   border-radius: 3px;"></div>';


echo '</div>'; //end POSDivLeftTopDiv

echo '<div id="POSNEWREMARKS_RemarksDiv" class="POSDivLeftBottomDiv" style="left:5px;">';
echo '</div>'; //end POSDivLeftBottomDiv

echo '</div>'; //end POSDivLeftDiv


echo '<div id="POSNEWREMARKS_RightDiv" class="POSDivRightDiv">';
echo '<div id="POSNEWREMARKS_TopDivTotals" class="POSDivRightDivTotal"><div id="POSNEWREMARKS_TopDivTotalsNum" class="POSDivRightDivTotalNum">0.00</div></div>';
echo '<div id="POSNEWREMARKS_DivRemarklines" class="POSDivRightDivOrderlines"></div>';
echo '</div>'; //end POSDivRightDiv




//echo '<div id="POSNEWREMARKS_BottomControls" class="POSDivBottomControls" style="background-color:#33CC00;">';
echo '<div id="POSNEWREMARKS_BottomControls" class="POSDivBottomControls" style="background-color:#FF6600;">';


echo '<div class="planBtn BtnFreetext"  id="POSNEWREMARKS_BtnFreeText" ></div>';
echo '<div class="planBtn BtnTrash"  id="POSNEWREMARKS_BtnTrash" style="right:400px;"></div>';



echo '<div id="POSNEWREMARKS_CancelBtn" class="planBtn BtnPOScancel"></div>';
echo '<div id="POSNEWREMARKS_OkBtn" class="planBtn BtnPOSok"></div>';
echo '</div>'; //end POSDivBottomControls



echo '</div>'; //end POSNEWREMARKS_screen





//-------------POP UP Window  --------------------------------------------------------
echo '<div id="POSNEWREMARKS_PopUpWindow" class="PopUpWindowPOSBig" style="height:300px;">';


echo  '<div class="PopUpWindowDataTop">';
echo  '<div class="PopUpWindowDataTopTitle" id="POSNEWREMARKS_PUP_TopTitle" >Remarks - Extras</div>';
echo  '<div class="PopUpWindowDataTopClose" id="POSNEWREMARKS_PUP_TopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowDataContents">';

echo '<div class="PopUpWindowPOSBigFormLine" style="height:30px;">';
echo '</div>';


echo '<div class="PopUpWindowPOSBigFormLine">';
echo '<div class="PopUpWindowPOSBigFormLineTitle">Remark - Extra:</div>';
echo '<div class="PopUpWindowPOSBigFormLineInputBorder"><input type="text" id="POSNEWREMARKS_PUP_remark" /></div>';
echo '</div>';


echo '</div>';  //contents

echo '<div class="PopUpWindowDataBottom">';
echo '<div id="POSNEWREMARKS_PUP_CancelBtn" class="PopUpWindowCancel"></div>';
echo '<div id="POSNEWREMARKS_PUP_OkBtn" class="PopUpWindowOK"></div>';
echo '</div>';


echo '</div>';   //OSNEWREMARKS_PUP_
//-------------POP UP Window   END ----------------------------------------------------




echo '</body>';
echo '</html>';


?>