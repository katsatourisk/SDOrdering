 <?php
session_start();
if (isset($_SESSION['sessionactive'])){
    $currentusrid = $_SESSION['usr_id'];
}  else { $currentusrid = '1'; $usercheckpoint = "1";}

echo '<!DOCTYPE html>';
echo '<head>';
echo '<meta http-equiv="content-type" content="text/html; charset=utf-8" />';


echo '<script src="js/items_portions.js" type="text/javascript"></script>';

echo '</head>';

echo '<body>';

echo '<div id="ITEMPORTIONS_TopControls" class="GraphTopControls">';
echo '<div class="planBtn BtnRefresh"  id="ITEMPORTIONS_BtnRefresh" ></div>';

//echo '<div class="planBtn BtnAdd"  id="ITEMPORTIONS_BtnAdd" ></div>';
//echo '<div class="planBtn BtnEdit"  id="ITEMPORTIONS_BtnEdit" style="left:10px;"></div>';
//echo '<div class="planBtn BtnDelete"  id="ITEMPORTIONS_BtnDelete" ></div>';
//echo '<div class="planBtn BtnCarbonCopy"  id="ITEMPORTIONS_BtnCarbonCopy" ></div>';

echo  '<div class="GraphTopControlsSELECTBox140" id="ITEMPORTIONS_itemgroupsBox" style="left:80px;"><SELECT id="ITEMPORTIONS_itemgroups"><option value="0" SELECTED>None</option></SELECT></div>';
echo  '<div class="GraphTopControlsSELECTBox140" id="ITEMPORTIONS_itemcatsBox" style="left:230px;"><SELECT id="ITEMPORTIONS_itemcats"><option value="0" SELECTED>None</option></SELECT></div>';

echo  '<div class="GraphTopControlsSELECTBox140" id="ITEMPORTIONS_itemsactiveBox" style="left:380px;"><SELECT id="ITEMPORTIONS_itemsactive">
    <option value="%" >ΟΛΑ ΤΑ ΕΙΔΗ</option>
    <option value="1" SELECTED>Ενεργά Είδη</option>
    <option value="0" >Ανενεργά Είδη</option>
</SELECT></div>';



//echo  '<div class="GraphTopControlsSELECTBox140" id="ITEMPORTIONS_pricelistsBox" style="left:380px;"><SELECT id="ITEMPORTIONS_pricelists"><option value="0" SELECTED>None</option></SELECT></div>';

echo '<div class="planBtn BtnSave"  id="ITEMPORTIONS_BtnSave" ></div>';

echo '</div>';

echo '<div id="ITEMPORTIONS_Content" class="GridDiv">';

echo '</div>';






echo '</body>';
echo '</html>';


?>