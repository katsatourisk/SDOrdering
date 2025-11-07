//Copyright Droggitis IT Systems


var CNFGENERAL_ARRAY = new Array();
var CNFGENERAL_ARRAY_POS ='-1';


$(document).ready(function(){
	
	$('#CNFGENERAL_BtnRefresh').unbind("click").click(function(event) {
		  CNFGENERAL_ARRAY_getJSON();
		});

	
	$('#CNFGENERAL_BtnSave').unbind("click").click(function(event) {
		CNFGENERAL_ARRAY_SaveToDatabase();
		});
	
	
	//CNFGENERAL_ARRAY_getJSON();
});



function CNFGENERAL_Init(){
	CNFGENERAL_ARRAY_getJSON();
	
	
}


function CNFGENERAL_ARRAY_getJSON(){
	
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#CNFGENERAL_Filter').val();
	myPostArr[2] = $('#CNFGENERAL_SearchStrFilter').val();
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"900_00" ,jDataArr:myPostArr},
        success:function(data){
        	CNFGENERAL_ARRAY =[];
        	CNFGENERAL_ARRAY = data;
        	CNFGENERAL_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}


function CNFGENERAL_ARRAY_BuildGrid(){
	
	
	
	document.getElementById('CNFGENERAL_Content').innerHTML = '';	
	myHtml = '';
	myHtml +='<div class="GridDivTable" style="width:1150px;">';
	 
	 myHtml +='<div class="GridDivTabletr">';
	  myHtml +='<div class="GGridDivTableth"  style="width:300px;">Παράμετρος</div>';
	  myHtml +='<div class="GGridDivTableth"  style="width:850px;">Τιμή</div>';
	  myHtml +='</div>';  //end tr
	
	
	for (var n=0; n< CNFGENERAL_ARRAY.length; n++) {
		  myHtml +='<div class="GridDivTabletr"  id="PAR_GENERAL_Vals_'+n+'"   onclick="CNFGENERAL_SetSelectedGridPos('+n+');" >';
		       myHtml +='<div class="GridDivTabletd" style="width:300px; text-align:left;" >'+ (CNFGENERAL_ARRAY[n][1]).toString().substr(0,30) +'</div>';
		       myHtml +='<div class="GridDivTabletd" style="width:850px; text-align:center;" >';   
		           myHtml +='<input type="text" class="CNFGENERAL_GridDivTableInput"   value="'+ (CNFGENERAL_ARRAY[n][2]).toString().substr(0,30)+'" ></input>';
		       myHtml += '</div>';  
		  myHtml +='</div>';  //end tr
	}
	
	myHtml += '</div>';  //end table
			
	document.getElementById('CNFGENERAL_Content').innerHTML = myHtml  ;
	
	
	
	$( ".CNFGENERAL_GridDivTableInput" ).unbind("blur").blur(function() {
		var oldVal = CNFGENERAL_ARRAY[CNFGENERAL_ARRAY_POS][2];
		var newVal = validatefix ($(this).val() );
		var newValStr =  newVal.toString();
		$(this).val(newValStr);
		CNFGENERAL_ARRAY[CNFGENERAL_ARRAY_POS][2] = newValStr;
		//alert('oldPrice->'+oldVal+'      newPrice-> ' +newValStr );
		});
	
	
	
	
}




function CNFGENERAL_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	CNFGENERAL_ARRAY_POS = inValint;
	CNFGENERAL_ARRAY_ID= CNFGENERAL_ARRAY[CNFGENERAL_ARRAY_POS][0];
}



function CNFGENERAL_ARRAY_SaveToDatabase(){
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"900_10",jDataArr:CNFGENERAL_ARRAY},
        success:function(data){
        	CNFGENERAL_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}

