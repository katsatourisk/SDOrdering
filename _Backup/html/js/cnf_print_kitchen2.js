//Copyright Droggitis IT Systems
var CNFKITCHENPRN2_ARRAY = new Array();
var CNFKITCHENPRN2_ARRAY_POS ='-1';
var CNFKITCHENPRN2_ITEMGROUPS_ARRAY = new Array();
var CNFKITCHENPRN2_ITEMCATS_ARRAY = new Array();
var CNFKITCHENPRN2_ITEMS_ARRAY = new Array();



var CNFKITCHENPRN2_POSTS_ARRAY = new Array();
var CNFKITCHENPRN2_PRINTERS_ARRAY = new Array();


$(document).ready(function(){
	
	$('#CNFKITCHENPRN2_BtnRefresh').unbind("click").click(function(event) {
		    CNFKITCHENPRN2_ARRAY_getJSON();
		});

	
	$('#CNFKITCHENPRN2_BtnAdd').unbind("click").click(function(event) {
		CNFKITCHENPRN2_ARRAY_AddBtn();
		});
	
	$('#CNFKITCHENPRN2_BtnDelete').unbind("click").click(function(event) {
		CNFKITCHENPRN2_ARRAY_DeleteBtn();
		});
	
	$('#CNFKITCHENPRN2_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFKITCHENPRN2_PopUpWindow').hide();
		});
	$('#CNFKITCHENPRN2_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFKITCHENPRN2_PopUpWindow').hide();
		});	
	
	//CNFKITCHENPRN2_init();
});



function CNFKITCHENPRN2_init(){
	  $.when(CNFKITCHENPRN2_ITEMGROUPS_ARRAY_getJSON('0')).done(function(){
		  $.when(CNFKITCHENPRN2_ITEMCATS_ARRAY_getJSON('0','%')).done(function(){
			  $.when(CNFKITCHENPRN2_ITEMS_ARRAY_getJSON('0','%','%')).done(function(){
				  $.when(CNFKITCHENPRN2_POSTS_ARRAY_getJSON()).done(function(){
					  $.when(CNFKITCHENPRN2_PRINTERS_ARRAY_getJSON()).done(function(){
							//OK!
					   }); 
				   }); 
			   }); 
		   }); 
	   });  
}






//-----------------------------------------------------------------------------------------
function CNFKITCHENPRN2_ITEMGROUPS_ARRAY_getJSON(inTarget){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"912_10",jDataArr:{}},
        success:function(data){
        	CNFKITCHENPRN2_ITEMGROUPS_ARRAY =[];
        	CNFKITCHENPRN2_ITEMGROUPS_ARRAY = data;
        	if(inTarget=='1'){
        		CNFKITCHENPRN2_ITEMGROUPS_ARRAY_BuildSELECT('-1');
        	}
            if(inTarget=='2'){
            	CNFKITCHENPRN2_ITEMGROUPS_ARRAY_BuildPOPUPSELECT('-1');
        	}
            if(inTarget=='0'){
            	CNFKITCHENPRN2_ITEMGROUPS_ARRAY_BuildSELECT('-1');
            	CNFKITCHENPRN2_ITEMGROUPS_ARRAY_BuildPOPUPSELECT('-1');
        	}
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}




function CNFKITCHENPRN2_ITEMGROUPS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRN2_itemgroups">';
	myHtml +='<option value="%">ΟΛA TA GROUP</option>';
	for (var i=0; i< CNFKITCHENPRN2_ITEMGROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRN2_ITEMGROUPS_ARRAY[i][0]+'">'+CNFKITCHENPRN2_ITEMGROUPS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRN2_ITEMGROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRN2_ITEMGROUPS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRN2_ITEMGROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRN2_itemgroupsBox').innerHTML = myHtml;	

	//$( "#CNFKITCHENPRN2_parseires" ).selectmenu();
	//$( "#CNFKITCHENPRN2_parseires" ).selectmenu( "option", "width", 180 );
	
	//$( "#CNFKITCHENPRN2_itemgroups" ).selectmenu();
	$('#CNFKITCHENPRN2_itemgroups').change(function() {
	//$('#CNFKITCHENPRN2_itemgroups').on('selectmenuchange', function() {
		var CNFKITCHENPRN2_itemgroups_NewVal = $( "#CNFKITCHENPRN2_itemgroups" ).val();
		CNFKITCHENPRN2_ITEMCATS_ARRAY_getJSON('1',CNFKITCHENPRN2_itemgroups_NewVal);
		CNFKITCHENPRN2_ITEMS_ARRAY_getJSON('1',CNFKITCHENPRN2_itemgroups_NewVal,'%');
	});	
	
}



function CNFKITCHENPRN2_ITEMGROUPS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRN2_PUP_itemgroups">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ GROUP</option>';
	for (var i=0; i< CNFKITCHENPRN2_ITEMGROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRN2_ITEMGROUPS_ARRAY[i][0]+'">'+CNFKITCHENPRN2_ITEMGROUPS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRN2_ITEMGROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRN2_ITEMGROUPS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRN2_ITEMGROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRN2_PUP_itemgroupsBox').innerHTML = myHtml;	

//	$("#CNFKITCHENPRN2_PUP_itemgroups").selectmenu();
	
	$('#CNFKITCHENPRN2_PUP_itemgroups').on('selectmenuchange', function() {
	//$('#CNFKITCHENPRN2_PUP_itemgroups').on('selectmenuchange', function() {
		var CNFKITCHENPRN2_PUP_itemgroups_NewVal = $( "#CNFKITCHENPRN2_PUP_itemgroups" ).val();
		//alert('itemgroup Chneged!!!!  to '+ CNFKITCHENPRN2_PUP_itemgroups_NewVal);
		CNFKITCHENPRN2_ITEMCATS_ARRAY_getJSON('2',CNFKITCHENPRN2_PUP_itemgroups_NewVal);
	});
	
	
	/*
	$("#CNFKITCHENPRN2_PUP_itemgroups").selectmenuchange(function() {
		var CNFKITCHENPRN2_PUP_itemgroups_NewVal = $( "#CNFKITCHENPRN2_PUP_itemgroups" ).val();
		alert('itemgroup Chneged!!!!  to '+ CNFKITCHENPRN2_PUP_itemgroups_NewVal);
		CNFKITCHENPRN2_ITEMCATS_ARRAY_getJSON('2',CNFKITCHENPRN2_PUP_itemgroups_NewVal);
	});	
	
    */

}






//---------------------------------------------------------------------
function CNFKITCHENPRN2_ITEMCATS_ARRAY_getJSON(inTarget, inGroupFlt){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = inGroupFlt;
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"912_20",jDataArr:myPostArr},
        success:function(data){
        	CNFKITCHENPRN2_ITEMCATS_ARRAY =[];
        	CNFKITCHENPRN2_ITEMCATS_ARRAY = data;
        	if(inTarget=='1'){
            	CNFKITCHENPRN2_ITEMCATS_ARRAY_BuildSELECT('-1');
        	}else if(inTarget=='2'){
            	CNFKITCHENPRN2_ITEMCATS_ARRAY_BuildPOPUPSELECT('-1');
        	}else{
            	CNFKITCHENPRN2_ITEMCATS_ARRAY_BuildSELECT('-1');
            	CNFKITCHENPRN2_ITEMCATS_ARRAY_BuildPOPUPSELECT('-1');
        	}
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}




function CNFKITCHENPRN2_ITEMCATS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRN2_itemcats">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< CNFKITCHENPRN2_ITEMCATS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRN2_ITEMCATS_ARRAY[i][0]+'">'+CNFKITCHENPRN2_ITEMCATS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRN2_ITEMCATS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRN2_ITEMCATS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRN2_ITEMCATS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRN2_itemcatsBox').innerHTML = myHtml;	

	
	//$('#CNFKITCHENPRN2_itemcats').selectmenu();
	//$('#CNFKITCHENPRN2_itemcats').on('selectmenuchange', function() {
	$('#CNFKITCHENPRN2_itemcats').change(function() {
		var CNFKITCHENPRN2_itemgroups_NewVal = $( "#CNFKITCHENPRN2_itemgroups" ).val();
		var CNFKITCHENPRN2_itemcats_NewVal = $( "#CNFKITCHENPRN2_itemcats" ).val();
		CNFKITCHENPRN2_ITEMS_ARRAY_getJSON('1',CNFKITCHENPRN2_itemgroups_NewVal,CNFKITCHENPRN2_itemcats_NewVal);
	});	
	
}





function CNFKITCHENPRN2_ITEMCATS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRN2_PUP_itemcats">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< CNFKITCHENPRN2_ITEMCATS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRN2_ITEMCATS_ARRAY[i][0]+'">'+CNFKITCHENPRN2_ITEMCATS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRN2_ITEMCATS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRN2_ITEMCATS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRN2_ITEMCATS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRN2_PUP_itemcatsBox').innerHTML = myHtml;
	
	//$( "#CNFKITCHENPRN2_PUP_itemcats").selectmenu();

	$('#CNFKITCHENPRN2_PUP_itemcats').on('selectmenuchange', function() {
	//$('#CNFKITCHENPRN2_PUP_itemcats').selectmenuchange(function() {
		var CNFKITCHENPRN2_itemgroups_NewVal = $( "#CNFKITCHENPRN2_PUP_itemgroups" ).val();
		var CNFKITCHENPRN2_itemcats_NewVal = $( "#CNFKITCHENPRN2_PUP_itemcats" ).val();
		CNFKITCHENPRN2_ITEMS_ARRAY_getJSON('2',CNFKITCHENPRN2_itemgroups_NewVal,CNFKITCHENPRN2_itemcats_NewVal);
	});	
	
}








//---------------------------------------------------------------------
function CNFKITCHENPRN2_ITEMS_ARRAY_getJSON(inTarget, inGroupFlt,inCatFlt){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = inGroupFlt;
	myPostArr[2] = inCatFlt;
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"912_30",jDataArr:myPostArr},
      success:function(data){
      	CNFKITCHENPRN2_ITEMS_ARRAY =[];
      	CNFKITCHENPRN2_ITEMS_ARRAY = data;
      	if(inTarget=='1'){
          	CNFKITCHENPRN2_ITEMS_ARRAY_BuildSELECT('-1');
      	}else if(inTarget=='2'){
          	CNFKITCHENPRN2_ITEMS_ARRAY_BuildPOPUPSELECT('-1');
      	}else{
          	CNFKITCHENPRN2_ITEMS_ARRAY_BuildSELECT('-1');
          	CNFKITCHENPRN2_ITEMS_ARRAY_BuildPOPUPSELECT('-1');
      	}

      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });
}




function CNFKITCHENPRN2_ITEMS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRN2_items">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΕΙΔΗ</option>';
	for (var i=0; i< CNFKITCHENPRN2_ITEMS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRN2_ITEMS_ARRAY[i][0]+'">'+CNFKITCHENPRN2_ITEMS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRN2_ITEMS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRN2_ITEMS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRN2_ITEMS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRN2_itemsBox').innerHTML = myHtml;	
}


function CNFKITCHENPRN2_ITEMS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRN2_PUP_items">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΕΙΔΗ</option>';
	for (var i=0; i< CNFKITCHENPRN2_ITEMS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRN2_ITEMS_ARRAY[i][0]+'">'+CNFKITCHENPRN2_ITEMS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRN2_ITEMS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRN2_ITEMS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRN2_ITEMS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRN2_PUP_itemsBox').innerHTML = myHtml;
	
//	$( "#CNFKITCHENPRN2_PUP_items" ).selectmenu();

}





function CNFKITCHENPRN2_POSTS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"930_10",jDataArr:{}},
        success:function(data){
        CNFKITCHENPRN2_POSTS_ARRAY =[];
        CNFKITCHENPRN2_POSTS_ARRAY = data;
        CNFKITCHENPRN2_POSTS_ARRAY_BuildSELECT('-1');
        CNFKITCHENPRN2_POSTS_ARRAY_BuildPOPUPSELECT('-1');

        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function CNFKITCHENPRN2_POSTS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRN2_posts">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΠΟΣΤΑ</option>';
	for (var i=0; i< CNFKITCHENPRN2_POSTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRN2_POSTS_ARRAY[i][0]+'">'+CNFKITCHENPRN2_POSTS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRN2_POSTS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRN2_POSTS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRN2_POSTS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRN2_postsBox').innerHTML = myHtml;	

	$( function() {
		//$( "#CNFKITCHENPRN2_posts" ).selectmenu( "option", "width", 180 );
	  } );
}



function CNFKITCHENPRN2_POSTS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRN2_PUP_posts">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΠΟΣΤΑ</option>';
	for (var i=0; i< CNFKITCHENPRN2_POSTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRN2_POSTS_ARRAY[i][0]+'">'+CNFKITCHENPRN2_POSTS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRN2_POSTS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRN2_POSTS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRN2_POSTS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRN2_PUP_postsBox').innerHTML = myHtml;	

}






function CNFKITCHENPRN2_PRINTERS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"914_32",jDataArr:{}},
        success:function(data){
        CNFKITCHENPRN2_PRINTERS_ARRAY =[];
        CNFKITCHENPRN2_PRINTERS_ARRAY = data;
        CNFKITCHENPRN2_PRINTERS_ARRAY_BuildSELECT('-1');
        CNFKITCHENPRN2_PRINTERS_ARRAY_BuildPOPUPSELECT('-1');

        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function CNFKITCHENPRN2_PRINTERS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRN2_printers">';
	myHtml +='<option value="%">All Printers</option>';
	for (var i=0; i< CNFKITCHENPRN2_PRINTERS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRN2_PRINTERS_ARRAY[i][0]+'">'+CNFKITCHENPRN2_PRINTERS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRN2_PRINTERS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRN2_PRINTERS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRN2_PRINTERS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRN2_printersBox').innerHTML = myHtml;	

	$( function() {
		//$( "#CNFKITCHENPRN2_printers" ).selectmenu( "option", "width", 180 );
	  } );
}



function CNFKITCHENPRN2_PRINTERS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRN2_PUP_printers">';
	//myHtml +='<option value="%">All </option>';
	for (var i=0; i< CNFKITCHENPRN2_PRINTERS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRN2_PRINTERS_ARRAY[i][0]+'">'+CNFKITCHENPRN2_PRINTERS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRN2_PRINTERS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRN2_PRINTERS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRN2_PRINTERS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRN2_PUP_printersBox').innerHTML = myHtml;	
//	$( "#CNFKITCHENPRN2_PUP_printers" ).selectmenu();
	
}














function CNFKITCHENPRN2_ARRAY_getJSON(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#CNFKITCHENPRN2_itemgroups').val();
	myPostArr[2] = $('#CNFKITCHENPRN2_itemcats').val();
	myPostArr[3] = $('#CNFKITCHENPRN2_items').val();
	myPostArr[4] = $('#CNFKITCHENPRN2_posts').val();
	myPostArr[5] = $('#CNFKITCHENPRN2_printers').val();
		
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"913_00",jDataArr:myPostArr},
        success:function(data){
        	CNFKITCHENPRN2_ARRAY =[];
        	CNFKITCHENPRN2_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CNFKITCHENPRN2_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //          0    1     2     3      4         5     6    7   
           SELECT id,gName,catName,itemName,pName,prName FROM view_kitchenprinters 
*/

function CNFKITCHENPRN2_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CNFKITCHENPRN2_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Είδος</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Κατηγορία</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Group</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Πόστο</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Εκτυπωτής</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNFKITCHENPRN2_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNFKITCHENPRN2_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFKITCHENPRN2_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFKITCHENPRN2_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFKITCHENPRN2_ARRAY[n][3]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFKITCHENPRN2_ARRAY[n][4]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFKITCHENPRN2_ARRAY[n][5]).toString()).substr(0, 30) +'</div>';
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFKITCHENPRN2_Content').html(Div4Html);

	
}


function CNFKITCHENPRN2_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNFKITCHENPRN2_ARRAYΥ_JQGridLine = '#CNFKITCHENPRN2_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFKITCHENPRN2_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNFKITCHENPRN2_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CNFKITCHENPRN2_ARRAY_POS = inValint;
	CNFKITCHENPRN2_ARRAY_ID= CNFKITCHENPRN2_ARRAY[CNFKITCHENPRN2_ARRAY_POS][0];
	//alert('Selected POS' + CNFKITCHENPRN2_ARRAY_POS + '     id: '+ CNFKITCHENPRN2_ARRAY_ID);
}






function  CNFKITCHENPRN2_ARRAY_AddBtn(){
	$('#CNFKITCHENPRN2_PUP_TopTitle').html('Νέα Εγγραφή');
	CNFKITCHENPRN2_ITEMGROUPS_ARRAY_BuildPOPUPSELECT('-1');
	CNFKITCHENPRN2_ITEMCATS_ARRAY_BuildPOPUPSELECT('-1');
	CNFKITCHENPRN2_ITEMS_ARRAY_BuildPOPUPSELECT('-1');
	CNFKITCHENPRN2_POSTS_ARRAY_BuildPOPUPSELECT('-1');
	CNFKITCHENPRN2_PRINTERS_ARRAY_BuildPOPUPSELECT('-1');
	$('#CNFKITCHENPRN2_PopUpWindow').show();
	$('#CNFKITCHENPRN2_PUP_OkBtn').unbind("click").click(function(event){ CNFKITCHENPRN2_ARRAY_SaveNewRecordToDatabase();  $("#CNFKITCHENPRN2_PopUpWindow").hide();});
}





function CNFKITCHENPRN2_ARRAY_SaveNewRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#CNFKITCHENPRN2_PUP_itemgroups').val();
	myPostArr[2] = $('#CNFKITCHENPRN2_PUP_itemcats').val();
	myPostArr[3] = $('#CNFKITCHENPRN2_PUP_items').val();
	myPostArr[4] = $('#CNFKITCHENPRN2_PUP_posts').val();
	myPostArr[5] = $('#CNFKITCHENPRN2_PUP_printers').val();
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"913_10",jDataArr:myPostArr},
        success:function(data){
        	//CNFKITCHENPRN2_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}

/*
 *     //          0    1     2     3      4         5     6    7   
    $sql10="SELECT id,`name`,uname,pswd,erpcode,isactive, pId, pName  FROM view_waiters WHERE id>1 ORDER BY `id`;";

*/



function  CNFKITCHENPRN2_ARRAY_DeleteBtn(){
	$('#CNFKITCHENPRN2_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');
	CNFKITCHENPRN2_ITEMGROUPS_ARRAY_BuildPOPUPSELECT('-1');
	CNFKITCHENPRN2_ITEMCATS_ARRAY_BuildPOPUPSELECT('-1');
	CNFKITCHENPRN2_ITEMS_ARRAY_BuildPOPUPSELECT('-1');
	CNFKITCHENPRN2_POSTS_ARRAY_BuildPOPUPSELECT('-1');
	CNFKITCHENPRN2_PRINTERS_ARRAY_BuildPOPUPSELECT('-1');
	$('#CNFKITCHENPRN2_PopUpWindow').show();
	$('#CNFKITCHENPRN2_PUP_OkBtn').unbind("click").click(function(event){ CNFKITCHENPRN2_ARRAY_SaveDeletedRecordToDatabase();  $("#CNFKITCHENPRN2_PopUpWindow").hide();});
}


function CNFKITCHENPRN2_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#CNFKITCHENPRN2_PUP_itemgroups').val();
	myPostArr[2] = $('#CNFKITCHENPRN2_PUP_itemcats').val();
	myPostArr[3] = $('#CNFKITCHENPRN2_PUP_items').val();
	myPostArr[4] = $('#CNFKITCHENPRN2_PUP_posts').val();
	myPostArr[5] = $('#CNFKITCHENPRN2_PUP_printers').val();
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"913_30",jDataArr:myPostArr},
        success:function(data){
        	//CNFKITCHENPRN2_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


