//Copyright Droggitis IT Systems
var ITEMPRICES_ARRAY = [];
var ITEMPRICES_ARRAY_POS ='-1';
var ITEMPRICES_GROUPS_ARRAY = [];
var ITEMPRICES_CATS_ARRAY = [];
var ITEMPRICES_PRLIST_ARRAY = [];
var ITEMPRICES_VAT_ARRAY = [];

var ITEMPRICES_DEPCATS_ARRAY = [];



$(document).ready(function(){
	//alert('YO!');
	$('#ITEMPRICES_BtnRefresh').unbind("click").click(function(event) {
		   ITEMPRICES_ARRAY_getJSON();
		});


	$('#ITEMPRICES_BtnEdit').unbind("click").click(function(event) {
		ITEMPRICES_ARRAY_EditBtn();
		});
	
	$('#ITEMPRICES_BtnSave').unbind("click").click(function(event) {
		ITEMPRICES_ARRAY_SaveBtn();
		});
	
	
	
	$('#ITEMPRICES_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#ITEMPRICES_PopUpWindow').hide();
		});
	$('#ITEMPRICES_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#ITEMPRICES_PopUpWindow').hide();
		});	

});



function ITEMPRICES_init(){
	  
	  $.when(ITEMPRICES_GROUPS_ARRAY_getJSON()).done(function(){
		  $.when(ITEMPRICES_CATS_ARRAY_getJSON('%')).done(function(){
			  $.when(ITEMPRICES_PRLIST_ARRAY_getJSON()).done(function(){
				  $.when(ITEMPRICES_VAT_ARRAY_getJSON()).done(function(){
					  $.when(ITEMPRICES_DEPCATS_ARRAY_getJSON()).done(function(){
						  ITEMPRICES_ARRAY_getJSON();
					   });
				   });
			   }); 
		  }); 
	   });  
}





function ITEMPRICES_ARRAY_getJSON(){
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#ITEMPRICES_itemgroups').val();
	myPostArr[2] = $('#ITEMPRICES_itemcats').val();
	myPostArr[3] = $('#ITEMPRICES_pricelists').val();
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"222_00",jDataArr:myPostArr},
        success:function(data){
        	ITEMPRICES_ARRAY =[];
        	ITEMPRICES_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	ITEMPRICES_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *                   0   1       2        3     4      5      6    7     8      9 
 *  $sql10="SELECT '-1',id,`name`,catId,catName,'0' AS Price,'4' AS vatId,'24.00' AS vatVal,'$prListId' AS prlId,'UDEFINED' AS prlName,'0' AS normalPrice FROM view_items
                WHERE gId LIKE '$grpFilter'   AND catId LIKE '$catFilter' AND isactive=1 AND id>1 ORDER BY gReppr,catReppr,reppr,`name`,id";
    
 */


function ITEMPRICES_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="ITEMPRICES_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Είδος</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Κατηγορία</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Τιμή</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Τμήμα Ταμ.</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >ΦΠΑ</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Τιμοκ.</div>'; 
	       Div4Html += '</div>';  //end tr
	       	       
	       for(var n=0;n<ITEMPRICES_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="ITEMPRICES_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMPRICES_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMPRICES_ARRAY[n][4]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd" style="max-width:100px;">';
	            	//Div4Html +='<input type="number" class="GridDivTableInput"  id="ITEMPRICES_PriceInput'+n+'" value="'+ parseFloat(ITEMPRICES_ARRAY[n][5]).toFixed(2)+'"  min="0" max="5000"></input>';
	               ITEMPRICES_ARRAY[n][5] = ITEMPRICES_ARRAY[n][5].replace(/,/g, '.') ;
	            	Div4Html +='<input type="number" class="GridDivTableInput"  id="ITEMPRICES_PriceInput'+n+'" value="'+ parseFloat((ITEMPRICES_ARRAY[n][5]).toString()).toFixed(2)+'"  min="0" max="5000"></input>';
	            	Div4Html +='</div>';
	      
		            Div4Html +='<div class="GridDivTabletd" id="ITEMPRICES_TamDepBox_'+n+'" style="text-align:center;max-width:130px;">';
	            	Div4Html +='<SELECT id="ITEMPRICES_TamDep_'+n+'"></SELECT>';
	            	Div4Html +='</div>';
	            	
	                Div4Html +='<div class="GridDivTabletd" id="ITEMPRICES_VatValBox_'+n+'" style="text-align:center;max-width:130px;">';
	            	Div4Html +='<SELECT id="ITEMPRICES_VatVal_'+n+'"></SELECT>';
	            	Div4Html +='</div>';
	            	
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMPRICES_ARRAY[n][9]).toString()).substr(0, 30) +'</div>';
	      
	            	
	            /*
	             * 	            Div4Html +='<div class="GridDivTabletd" style="max-width:100px;">';
	            	Div4Html +='<input type="number" class="GridDivTableInput"  id="ITEMPRICES_PriceInput'+n+'" value="'+ parseFloat(ITEMPRICES_ARRAY[n][5]).toFixed(2)+'" onblur="ITEMPRICES_ARRAY_changeArrPrice('+n+');" min="0" max="5000"></input>';
	            	Div4Html +='</div>';
	             */
	            
	            //  myHtml +='<input type="number" class="GridDivTableInput"   id="PARTIMES_ITEMS_PricesInput_'+n+'" value="'+ parseFloat(PARTIMES_ITEMS_ARRAY[n][2]).toFixed(2)+'" onblur="PARTIMES_ITEMS_changeArrPrice('+n+');" min="0" max="5000"></input>';

	            /*
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	            	if (parseInt(ITEMPRICES_ARRAY[n][4])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
				*/
				
				
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#ITEMPRICES_Content').html(Div4Html);
	      
	      
	      for(var n=0;n<ITEMPRICES_ARRAY.length;n++){
	    	  
	    	  
	    	  jqVatSelBox = "#ITEMPRICES_VatValBox_"+n+"";
	    	  jqVatSelId = "#ITEMPRICES_VatVal_"+n+"";
	    	  var VatSelectHTML = '<SELECT id="ITEMPRICES_VatVal_'+n+'" style="max-width:130px;text-align:center;">';
	    	  
	    	  for (var i=0; i< ITEMPRICES_VAT_ARRAY.length; i++){
	    			var myLineHtml ='<option value="'+ITEMPRICES_VAT_ARRAY[i][0]+'">'+ITEMPRICES_VAT_ARRAY[i][1]+'</option>';
	    			if(ITEMPRICES_VAT_ARRAY[i][0] == ITEMPRICES_ARRAY[n][6]){
	    				myLineHtml ='<option value="'+ITEMPRICES_VAT_ARRAY[i][0]+'" SELECTED>'+ITEMPRICES_VAT_ARRAY[i][1]+'</option>';
	    			}
	    			VatSelectHTML+=myLineHtml;
	    		}
	    	  VatSelectHTML += '</SELECT>';
	    	  
	    	  $(jqVatSelBox).html(VatSelectHTML);
	    	  
	    	  
	    	  
	    	  //TameiakiDeps
	    	  jqTamDepSelBox = "#ITEMPRICES_TamDepBox_"+n+"";
	    	  jqTamDepSelId = "#ITEMPRICES_TamDep_"+n+"";
	    	  var TamDepSelectHTML = '<SELECT id="ITEMPRICES_TamDep_'+n+'" style="max-width:130px;text-align:center;">';
	    	  
	    	  for (var i=0; i< ITEMPRICES_DEPCATS_ARRAY.length; i++){
	    			var myLineHtml ='<option value="'+ITEMPRICES_DEPCATS_ARRAY[i][0]+'">'+ITEMPRICES_DEPCATS_ARRAY[i][1]+'</option>';
	    			if(ITEMPRICES_DEPCATS_ARRAY[i][0] == ITEMPRICES_ARRAY[n][13]){
	    				myLineHtml ='<option value="'+ITEMPRICES_DEPCATS_ARRAY[i][0]+'" SELECTED>'+ITEMPRICES_DEPCATS_ARRAY[i][1]+'</option>';
	    			}
	    			TamDepSelectHTML+=myLineHtml;
	    		}
	    	  TamDepSelectHTML += '</SELECT>';
	    	  
	    	  $(jqTamDepSelBox).html(TamDepSelectHTML);
	    	  
	    	 // $(jqVatSelId).selectmenu();
	      }//end for n select
	      
}




//		       var currPrice = parseFloat(PARTIMES_ITEMS_ARRAY[n][6]).toFixed(2);


function ITEMPRICES_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var ITEMPRICES_ARRAYΥ_JQGridLine = '#ITEMPRICES_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#ITEMPRICES_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(ITEMPRICES_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	ITEMPRICES_ARRAY_POS = inValint;
	ITEMPRICES_ARRAY_ID= ITEMPRICES_ARRAY[ITEMPRICES_ARRAY_POS][0];
	//alert('Selected POS' + ITEMPRICES_ARRAY_POS + '     id: '+ ITEMPRICES_ARRAY_ID);
}



/*
function ITEMPRICES_ARRAY_changeArrPrice(inVal){
	inValStr = inVal.toString();
	var jsInputId = "#ITEMPRICES_PriceInput"+inValStr;
	var newPriceStr = $(jsInputId).val() ;
	ITEMPRICES_ARRAY[inVal][5] = newPriceStr;
}
*/







function ITEMPRICES_GROUPS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"202_10",jDataArr:{}},
        success:function(data){
        ITEMPRICES_GROUPS_ARRAY =[];
        ITEMPRICES_GROUPS_ARRAY = data;
        ITEMPRICES_GROUPS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}

/*
 * var ITEMPRICES_GROUPS_ARRAY = [];
var ITEMPRICES_CATS_ARRAY = [];
var ITEMPRICES_PRLIST_ARRAY = [];

 */


function ITEMPRICES_GROUPS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="ITEMPRICES_itemgroups">';
	myHtml +='<option value="%">ΟΛA TA GROUP</option>';
	for (var i=0; i< ITEMPRICES_GROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMPRICES_GROUPS_ARRAY[i][0]+'">'+ITEMPRICES_GROUPS_ARRAY[i][1]+'</option>';
		if(ITEMPRICES_GROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMPRICES_GROUPS_ARRAY[i][0]+'" SELECTED>'+ITEMPRICES_GROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMPRICES_itemgroupsBox').innerHTML = myHtml;	

	//$( "#ITEMPRICES_parseires" ).selectmenu();
	//$( "#ITEMPRICES_parseires" ).selectmenu( "option", "width", 180 );
	
	$('#ITEMPRICES_itemgroups').change(function() {
		var ITEMPRICES_itemgroups_NewVal = $("#ITEMPRICES_itemgroups" ).val();
		ITEMPRICES_CATS_ARRAY_getJSON(ITEMPRICES_itemgroups_NewVal);
	});	
	
}








//---------------------------------------------------------------------
function ITEMPRICES_CATS_ARRAY_getJSON(inGroupFlt){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = inGroupFlt;
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"912_20",jDataArr:myPostArr},
        success:function(data){
        	ITEMPRICES_CATS_ARRAY =[];
        	ITEMPRICES_CATS_ARRAY = data;
        	ITEMPRICES_CATS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}




function ITEMPRICES_CATS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="ITEMPRICES_itemcats">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< ITEMPRICES_CATS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMPRICES_CATS_ARRAY[i][0]+'">'+ITEMPRICES_CATS_ARRAY[i][1]+'</option>';
		if(ITEMPRICES_CATS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMPRICES_CATS_ARRAY[i][0]+'" SELECTED>'+ITEMPRICES_CATS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMPRICES_itemcatsBox').innerHTML = myHtml;	
	
}



/*
 * var ITEMPRICES_GROUPS_ARRAY = [];
var ITEMPRICES_CATS_ARRAY = [];
var ITEMPRICES_PRLIST_ARRAY = [];

 */

//++++++++++++++++++++++++++++++++++++++++++++++++++++++


function ITEMPRICES_PRLIST_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"222_10",jDataArr:{}},
        success:function(data){
        ITEMPRICES_PRLIST_ARRAY =[];
        ITEMPRICES_PRLIST_ARRAY = data;
        ITEMPRICES_PRLIST_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}


function ITEMPRICES_PRLIST_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="ITEMPRICES_pricelists">';
	//myHtml +='<option value="%">ΟΛA TA GROUP</option>';
	for (var i=0; i< ITEMPRICES_PRLIST_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMPRICES_PRLIST_ARRAY[i][0]+'">'+ITEMPRICES_PRLIST_ARRAY[i][1]+'</option>';
		if(ITEMPRICES_PRLIST_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMPRICES_PRLIST_ARRAY[i][0]+'" SELECTED>'+ITEMPRICES_PRLIST_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMPRICES_pricelistsBox').innerHTML = myHtml;	

	$('#ITEMPRICES_pricelists').change(function() {
		ITEMPRICES_ARRAY_getJSON();
	});	
	
	
	//$("#ITEMPRICES_PUP_itemSrvPr").selectmenu();	
	
}




function ITEMPRICES_VAT_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"222_20",jDataArr:{}},
        success:function(data){
        	ITEMPRICES_VAT_ARRAY =[];
        	ITEMPRICES_VAT_ARRAY = data;
        
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}




/*
 *     $sql10="SELECT id,`name`,fk_vat FROM tameiakideps WHERE isactive=1 ORDER BY id;";

 */

function ITEMPRICES_DEPCATS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"222_30",jDataArr:{}},
        success:function(data){
        	ITEMPRICES_DEPCATS_ARRAY =[];
        	ITEMPRICES_DEPCATS_ARRAY = data;
        
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}






/*
 *                   0   1       2        3     4      5      6    7     8      9 
 *   $sql10="SELECT id,itemId,itemName,catId,catName,price,vatId,vatVal,prlId,prlName FROM view_itemprices WHERE prlId='$prListId' AND gId LIKE '$grpFilter' AND catId LIKE '$catFilter' ORDER BY gPr,catPr,itemPr,prlId,id;";

 */


function ITEMPRICES_ARRAY_SaveBtn(){
	
	var myPostArr= [];	
	
	$('#ITEMPRICES_GridDivData  .GridDivTabletrData').each(function () {
		var currIndex=$( this ).index() - 1;
		var currRecord=[];
		currRecord[0]= ITEMPRICES_ARRAY[currIndex][0];        //conId   itempricesId 
		currRecord[1]= ITEMPRICES_ARRAY[currIndex][1];        // itemId
		currRecord[2]=  $('#ITEMPRICES_pricelists').val();    //fk_pricelists
		  var jqPriceInputId = '#ITEMPRICES_PriceInput'+currIndex+'';
		currRecord[3]= validatefixNum( $(jqPriceInputId).val() ); //price
		  var jqVatSelectId = '#ITEMPRICES_VatVal_'+currIndex+'';
		currRecord[4]= $(jqVatSelectId).val();                    //fk_vat

		  var jqTamDepSelectId = '#ITEMPRICES_TamDep_'+currIndex+'';
			currRecord[5]= $(jqTamDepSelectId).val();                    //fk_tameDep

		myPostArr.push(currRecord); 
		
		
		//if( ITEMPRICES_ARRAY[currIndex][1]=='812'){alert('812 is on thew list!');}
	});
	
	
	//alert(print_r(myPostArr));
	//alert(myPostArr.length);

	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"222_10",jDataArr:myPostArr},
        success:function(data){
        	ITEMPRICES_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}









function  ITEMPRICES_ARRAY_EditBtn(){
	$('#ITEMPRICES_PUP_TopTitle').html('Αλλαγή Τιμών');
	$('#ITEMPRICES_PUP_changeVal').val('0');
	$('#ITEMPRICES_PopUpWindow').show();
	$('#ITEMPRICES_PUP_OkBtn').unbind("click").click(function(event){ ITEMPRICES_ARRAY_EditBtnCommit();  $("#ITEMPRICES_PopUpWindow").hide();});
}




function ITEMPRICES_ARRAY_EditBtnCommit(){
	
	var ITEMPRICES_PUP_HowToChange= $('#ITEMPRICES_PUP_howToChange').val();
	var ITEMPRICES_PUP_ChangeVal= validatefixNum( $('#ITEMPRICES_PUP_changeVal').val()  );
	var ITEMPRICES_PUP_ChangeOnWhat= $('#ITEMPRICES_PUP_OnWhat').val();
	
	
	
	$('#ITEMPRICES_GridDivData  .GridDivTabletrData').each(function () {
		var currIndex=$( this ).index() - 1;
		
		var beginPrice= ITEMPRICES_ARRAY[currIndex][5];
		if(ITEMPRICES_PUP_ChangeOnWhat=='1'){beginPrice= ITEMPRICES_ARRAY[currIndex][10]; }
		if(ITEMPRICES_PUP_ChangeOnWhat=='2'){beginPrice= ITEMPRICES_ARRAY[currIndex][11]; }
		if(ITEMPRICES_PUP_ChangeOnWhat=='3'){beginPrice= ITEMPRICES_ARRAY[currIndex][12]; }
		
		var newPrice = parseFloat( beginPrice*(100+ITEMPRICES_PUP_ChangeVal)/100).toFixed(2);
		if(ITEMPRICES_PUP_HowToChange=='1'){ newPrice = parseFloat(beginPrice + ITEMPRICES_PUP_ChangeVal  ).toFixed(2)  }
		
		
		
		var jqPriceInputId = '#ITEMPRICES_PriceInput'+currIndex+'';
		$(jqPriceInputId).val(newPrice) 
		
		//**************************************
		
		/*
		var currVatId = ITEMPRICES_ARRAY[currIndex][6];
		var JQitemVatSelect = '#ITEMPRICES_VatVal_'+currIndex;
		$(JQitemVatSelect).val(currVatId);
		alert (JQitemVatSelect+'   currVatId:'+currVatId);
		*/
		//var JQitemVatSelect = '#ITEMPRICES_VatVal_'+currIndex+'  option[value='+currVatId+']';
		
		//alert (JQitemVatSelect+'   currVatId:'+currVatId);
		
		//$(JQitemVatSelect).attr('selected','selected');
		
		//var JQitemVatSelect = '#ITEMPRICES_VatVal_'+currIndex;
		//$(JQitemVatSelect).val(currVatId);
		
	
		
	});
	
}




//	Div4Html +='<SELECT id="ITEMPRICES_VatVal_'+n+'"></SELECT>';


