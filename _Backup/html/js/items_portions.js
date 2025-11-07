//Copyright Droggitis IT Systems
var ITEMPORTIONS_ARRAY = new Array();
var ITEMPORTIONS_ARRAY_POS ='-1';
var ITEMPORTIONS_GROUPS_ARRAY = new Array();
var ITEMPORTIONS_CATS_ARRAY = new Array();
var ITEMPORTIONS_PRLIST_ARRAY = new Array();
var ITEMPORTIONS_VAT_ARRAY = new Array();



$(document).ready(function(){
	//alert('YO!');
	$('#ITEMPORTIONS_BtnRefresh').unbind("click").click(function(event) {
		   ITEMPORTIONS_ARRAY_getJSON();
		});



	
	$('#ITEMPORTIONS_BtnSave').unbind("click").click(function(event) {
		ITEMPORTIONS_ARRAY_SaveBtn();
		});
	
	
	
	$('#ITEMPORTIONS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#ITEMPORTIONS_PopUpWindow').hide();
		});
	$('#ITEMPORTIONS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#ITEMPORTIONS_PopUpWindow').hide();
		});	

});



function ITEMPORTIONS_init(){
	  
	  $.when(ITEMPORTIONS_GROUPS_ARRAY_getJSON()).done(function(){
		  $.when(ITEMPORTIONS_CATS_ARRAY_getJSON('%')).done(function(){
			  ITEMPORTIONS_ARRAY_getJSON();
		  }); 
	   });  
}





function ITEMPORTIONS_ARRAY_getJSON(){
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#ITEMPORTIONS_itemgroups').val();
	myPostArr[2] = $('#ITEMPORTIONS_itemcats').val();
	myPostArr[3] = $('#ITEMPORTIONS_itemsactive').val();
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"230_00",jDataArr:myPostArr},
        success:function(data){
        	ITEMPORTIONS_ARRAY =[];
        	ITEMPORTIONS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	ITEMPORTIONS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *                   0   1      2    3     4           5      6    7     8      9 
    $sql10="SELECT id,`name`,reppr,catId, catName, portions FROM view_items

 */


function ITEMPORTIONS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="ITEMPORTIONS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Είδος</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Κατηγορία</div>'; 
	       Div4Html +='<div class="GGridDivTableth"  style="max-width:100px;" >Μερίδες</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<ITEMPORTIONS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="ITEMPORTIONS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMPORTIONS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMPORTIONS_ARRAY[n][4]).toString()).substr(0, 30) +'</div>';
	            
	            Div4Html +='<div class="GridDivTabletd" style="max-width:100px;">';
	            	Div4Html +='<input type="number" class="GridDivTableInput"  id="ITEMPORTIONS_PortionsInput'+n+'" value="'+ parseFloat(ITEMPORTIONS_ARRAY[n][5]).toFixed(2)+'"  min="0" max="5000"></input>';
	            	Div4Html +='</div>';
	      
	           
	            
	            
	            //  myHtml +='<input type="number" class="GridDivTableInput"   id="PARTIMES_ITEMS_PricesInput_'+n+'" value="'+ parseFloat(PARTIMES_ITEMS_ARRAY[n][2]).toFixed(2)+'" onblur="PARTIMES_ITEMS_changeArrPrice('+n+');" min="0" max="5000"></input>';

	            /*
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
	            	if (parseInt(ITEMPORTIONS_ARRAY[n][4])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
				*/
				
				
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#ITEMPORTIONS_Content').html(Div4Html);
	     	
}


//		       var currPrice = parseFloat(PARTIMES_ITEMS_ARRAY[n][6]).toFixed(2);


function ITEMPORTIONS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var ITEMPORTIONS_ARRAYΥ_JQGridLine = '#ITEMPORTIONS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#ITEMPORTIONS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(ITEMPORTIONS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	ITEMPORTIONS_ARRAY_POS = inValint;
	ITEMPORTIONS_ARRAY_ID= ITEMPORTIONS_ARRAY[ITEMPORTIONS_ARRAY_POS][0];
	//alert('Selected POS' + ITEMPORTIONS_ARRAY_POS + '     id: '+ ITEMPORTIONS_ARRAY_ID);
}





function ITEMPORTIONS_GROUPS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"202_10",jDataArr:{}},
        success:function(data){
        ITEMPORTIONS_GROUPS_ARRAY =[];
        ITEMPORTIONS_GROUPS_ARRAY = data;
        ITEMPORTIONS_GROUPS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function ITEMPORTIONS_GROUPS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="ITEMPORTIONS_itemgroups">';
	myHtml +='<option value="%">ΟΛA TA GROUP</option>';
	for (var i=0; i< ITEMPORTIONS_GROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMPORTIONS_GROUPS_ARRAY[i][0]+'">'+ITEMPORTIONS_GROUPS_ARRAY[i][1]+'</option>';
		if(ITEMPORTIONS_GROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMPORTIONS_GROUPS_ARRAY[i][0]+'" SELECTED>'+ITEMPORTIONS_GROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMPORTIONS_itemgroupsBox').innerHTML = myHtml;	

	//$( "#ITEMPORTIONS_parseires" ).selectmenu();
	//$( "#ITEMPORTIONS_parseires" ).selectmenu( "option", "width", 180 );
	
	$('#ITEMPORTIONS_itemgroups').change(function() {
		var ITEMPORTIONS_itemgroups_NewVal = $( "#ITEMPORTIONS_itemgroups" ).val();
		ITEMPORTIONS_CATS_ARRAY_getJSON(ITEMPORTIONS_itemgroups_NewVal);
	});	
	
}








//---------------------------------------------------------------------
function ITEMPORTIONS_CATS_ARRAY_getJSON( inGroupFlt){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = inGroupFlt;
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"912_20",jDataArr:myPostArr},
        success:function(data){
        	ITEMPORTIONS_CATS_ARRAY =[];
        	ITEMPORTIONS_CATS_ARRAY = data;
        	ITEMPORTIONS_CATS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}




function ITEMPORTIONS_CATS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="ITEMPORTIONS_itemcats">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< ITEMPORTIONS_CATS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMPORTIONS_CATS_ARRAY[i][0]+'">'+ITEMPORTIONS_CATS_ARRAY[i][1]+'</option>';
		if(ITEMPORTIONS_CATS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMPORTIONS_CATS_ARRAY[i][0]+'" SELECTED>'+ITEMPORTIONS_CATS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMPORTIONS_itemcatsBox').innerHTML = myHtml;	
	
}



function ITEMPORTIONS_ARRAY_SaveBtn(){
	var myPostArr= new Array();	
	
	$('#ITEMPORTIONS_GridDivData  .GridDivTabletrData').each(function () {
		var currIndex=$( this ).index() - 1;
		var currRecord=[];
		currRecord[0]= ITEMPORTIONS_ARRAY[currIndex][0];   //itemId
		  var jqPriceInputId = '#ITEMPORTIONS_PortionsInput'+currIndex+'';
		currRecord[1]= validatefixNum( $(jqPriceInputId).val() ); //portions
		myPostArr.push(currRecord); 
	});
	


	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"230_10",jDataArr:myPostArr},
        success:function(data){
        	ITEMPORTIONS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}



