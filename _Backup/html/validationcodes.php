<?php
echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';

echo '<script src="js/jquery-3.3.1.min.js" type="text/javascript"></script>';
echo '<script src="js/jquery-ui.min.js" type="text/javascript"></script>';
echo '<link rel="stylesheet" type="text/css" href="js/jquery-ui.min.css" />';
echo '<link rel="stylesheet" type="text/css" href="js/style.css" />';
echo '<script src="js/validationcodes.js" type="text/javascript"></script>';


echo '</head>';

echo '<body>';


echo '<div id="VALID_CATS_Screen" class="GraphScreen">';


echo '<div id="VALID_CATS_TopControls" class="GraphTopControls">';
echo 'RSystem  Validation Screen';
//echo '<div class="planBtn"  id="VALID_CATSBtnAdd" ></div>';
//echo '<div class="planBtn"  id="VALID_CATSBtnDelete" ></div>';
//echo '<div class="planBtn"  id="VALID_CATSBtnEdit" ></div>';

//echo '<input type="text"  id="VALID_CATSSearchVal"  placeholder="Εύρεση"></input>';
//echo '<div class="planBtn"  id="VALID_CATSBtnSearch" ></div>';

// echo '<div class="MainPlanSelect" id="VALID_CATSSelectItemGroupBox"> <SELECT id="VALID_CATSSelectItemGroup">  <option value="%">ΟΛΑ ΤΑ GROUP</option> </SELECT></div>';
//echo '<div class="MainPlanSelect" id="VALID_CATSSelectItemCatBox"> <SELECT id="VALID_CATSSelectItemCat">  <option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option> </SELECT></div>';
//echo '<div class="MainPlanSelect" id="VALID_CATSSelectItemsBox"> <SELECT id="VALID_CATSSelectItems">  <option value="&">ΟΛΑ ΤΑ ΕΙΔΗ</option> </SELECT></div>';

echo '<div class="planBtn"  id="VALID_CATSBtnRefresh" ></div>';

echo '</div>';




echo '<div id="VALID_CATS_GridLeft" class="GridDiv" >';
//echo '<div class="GridDivLabels"  id="VALID_CATS_Labels" ></div>';
echo '<div class="GridDivData"  id="VALID_CATS_Data" >CALL YOUR PROVIDER!!!!</div>';
echo '</div>';



echo '</div>';








//------------------Pop Up Window FORM ---------------------------------------------------------------------------

echo '<div id="VALID_PUP_PopUpWindow" class="PopUpWindow" style="top:70px;left:100px;width:600px;height:300px;">';


echo  '<div class="PopUpWindowTop">';
echo  '<div class="PopUpWindowTopTitle" id="VALID_PUP_PopUpWindowTopTitle" >Validation</div>';
echo  '<div class="PopUpWindowTopClose" id="VALID_PUP_PopUpWindowTopCloseID"></div>';
echo  '</div>';

echo  '<div class="PopUpWindowContents">';

echo  '<div class="PopUpWindowContentsFormLine">';
echo  '<div class="PopUpWindowContentsFormFieldTitle">Serial Num:</div>';
echo  '<input class="PopUpWindowContentsFormFieldValueBorder" id="VALID_PUP_Serial"  type="text"  value="" ></input>' ;
echo  '</div>';


echo  '<div class="PopUpWindowContentsFormLine">';
echo  '<div class="PopUpWindowContentsFormFieldTitle">Customer:</div>';
echo  '<input class="PopUpWindowContentsFormFieldValueBorder" id="VALID_PUP_Cust"  type="text"  value="" ></input>' ;
echo  '</div>';



echo  '<div class="PopUpWindowContentsFormLine">';
echo  '<div class="PopUpWindowContentsFormFieldTitle">Code-1:</div>';
echo  '<input class="PopUpWindowContentsFormFieldValueBorder" id="VALID_PUP_code1"  type="text"  value="" ></input>' ;
echo  '</div>';


echo  '<div class="PopUpWindowContentsFormLine">';
echo  '<div class="PopUpWindowContentsFormFieldTitle">Code-2:</div>';
echo  '<input class="PopUpWindowContentsFormFieldValueBorder" id="VALID_PUP_code2"  type="text"  value="" ></input>' ;
echo  '</div>';


echo  '</div>';

echo  '<div class="PopUpWindowBottom">';
//echo   '<a id="VALID_PUP_PopupWindowCancelBox" class="PopUpWindowBottomBtn150" style="right:170px;"><p>Ακύρωση</p></a>';
echo   '<a id="VALID_PUP_PopupWindowSubmitBox" class="PopUpWindowBottomBtn150" style="right:10px;"><p>Καταχώρηση</p></a>';
echo  '</div>';







echo  '</div>';

//End Of Pop Up Window





echo '</body></html>';

?>
