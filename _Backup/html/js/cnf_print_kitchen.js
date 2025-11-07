//Copyright Droggitis IT Systems
var CNFKITCHENPRINTERS_ARRAY = new Array();
var CNFKITCHENPRINTERS_ARRAY_POS ='-1';
var CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY = new Array();
var CNFKITCHENPRINTERS_ITEMCATS_ARRAY = new Array();
var CNFKITCHENPRINTERS_ITEMS_ARRAY = new Array();



var CNFKITCHENPRINTERS_POSTS_ARRAY = new Array();
var CNFKITCHENPRINTERS_PRINTERS_ARRAY = new Array();


$(document).ready(function(){
	
	$('#CNFKITCHENPRINTERS_BtnRefresh').unbind("click").click(function(event) {
		    CNFKITCHENPRINTERS_ARRAY_getJSON();
		});

	
	$('#CNFKITCHENPRINTERS_BtnAdd').unbind("click").click(function(event) {
		CNFKITCHENPRINTERS_ARRAY_AddBtn();
		});
	
	$('#CNFKITCHENPRINTERS_BtnDelete').unbind("click").click(function(event) {
		CNFKITCHENPRINTERS_ARRAY_DeleteBtn();
		});
	
	$('#CNFKITCHENPRINTERS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFKITCHENPRINTERS_PopUpWindow').hide();
		});
	$('#CNFKITCHENPRINTERS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFKITCHENPRINTERS_PopUpWindow').hide();
		});	
	
	//CNFKITCHENPRINTERS_init();
});



function CNFKITCHENPRINTERS_init(){
	  $.when(CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY_getJSON('0')).done(function(){
		  $.when(CNFKITCHENPRINTERS_ITEMCATS_ARRAY_getJSON('0')).done(function(){
			  $.when(CNFKITCHENPRINTERS_ITEMS_ARRAY_getJSON('0')).done(function(){
				  $.when(CNFKITCHENPRINTERS_POSTS_ARRAY_getJSON()).done(function(){
					  $.when(CNFKITCHENPRINTERS_PRINTERS_ARRAY_getJSON()).done(function(){
							//OK!
					   }); 
				   }); 
			   }); 
		   }); 
	   });  
}






//-----------------------------------------------------------------------------------------
function CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY_getJSON(inTarget){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"912_10",jDataArr:{}},
        success:function(data){
        	CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY =[];
        	CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY = data;
        	if(inTarget=='1'){
        		CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY_BuildSELECT('-1');
        	}
            if(inTarget=='2'){
            	CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY_BuildPOPUPSELECT('-1');
        	}
            if(inTarget=='0'){
            	CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY_BuildSELECT('-1');
            	CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY_BuildPOPUPSELECT('-1');
        	}
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}




function CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRINTERS_itemgroups">';
	myHtml +='<option value="%">ΟΛA TA GROUP</option>';
	for (var i=0; i< CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY[i][0]+'">'+CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRINTERS_itemgroupsBox').innerHTML = myHtml;	
/*
	('#CNFKITCHENPRINTERS_itemgroups').on('selectmenuchange', function() {
		CNFKITCHENPRINTERS_ITEMS_ARRAY_getJSON('1');
	});	
*/
	
 $('#CNFKITCHENPRINTERS_itemgroups').change(function() {
	 CNFKITCHENPRINTERS_ITEMCATS_ARRAY_getJSON('1');
	});
	
}



function CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRINTERS_PUP_itemgroups">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ GROUP</option>';
	for (var i=0; i< CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY[i][0]+'">'+CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRINTERS_PUP_itemgroupsBox').innerHTML = myHtml;	
	/*
	$('#CNFKITCHENPRINTERS_PUP_itemgroups').on('selectmenuchange', function() {
		CNFKITCHENPRINTERS_ITEMCATS_ARRAY_getJSON('2');
	});
	*/
	$('#CNFKITCHENPRINTERS_PUP_itemgroups').change(function() {
		CNFKITCHENPRINTERS_ITEMCATS_ARRAY_getJSON('2');
	});
	
}






//---------------------------------------------------------------------
function CNFKITCHENPRINTERS_ITEMCATS_ARRAY_getJSON(inTarget){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $( "#CNFKITCHENPRINTERS_itemgroups" ).val();
	 if(inTarget=='2'){ myPostArr[1] =   $( "#CNFKITCHENPRINTERS_PUP_itemgroups" ).val();   }
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"912_20",jDataArr:myPostArr},
        success:function(data){
        	CNFKITCHENPRINTERS_ITEMCATS_ARRAY =[];
        	CNFKITCHENPRINTERS_ITEMCATS_ARRAY = data;
        	if(inTarget=='1'){
            	CNFKITCHENPRINTERS_ITEMCATS_ARRAY_BuildSELECT('-1');
        	}
        	if(inTarget=='2'){
            	CNFKITCHENPRINTERS_ITEMCATS_ARRAY_BuildPOPUPSELECT('-1');
        	}
        	if(inTarget=='0'){
            	CNFKITCHENPRINTERS_ITEMCATS_ARRAY_BuildPOPUPSELECT('-1');
            	CNFKITCHENPRINTERS_ITEMCATS_ARRAY_BuildSELECT('-1');
        	}
        	
        	
        	
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}




function CNFKITCHENPRINTERS_ITEMCATS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRINTERS_itemcats">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< CNFKITCHENPRINTERS_ITEMCATS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRINTERS_ITEMCATS_ARRAY[i][0]+'">'+CNFKITCHENPRINTERS_ITEMCATS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRINTERS_ITEMCATS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRINTERS_ITEMCATS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRINTERS_ITEMCATS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRINTERS_itemcatsBox').innerHTML = myHtml;	
/*
	$('#CNFKITCHENPRINTERS_itemcats').on('selectmenuchange', function() {
		CNFKITCHENPRINTERS_ITEMS_ARRAY_getJSON('1');
	});
	*/
	 $('#CNFKITCHENPRINTERS_itemcats').change(function() {
			CNFKITCHENPRINTERS_ITEMS_ARRAY_getJSON('1');
		});
		 
}





function CNFKITCHENPRINTERS_ITEMCATS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRINTERS_PUP_itemcats">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< CNFKITCHENPRINTERS_ITEMCATS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRINTERS_ITEMCATS_ARRAY[i][0]+'">'+CNFKITCHENPRINTERS_ITEMCATS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRINTERS_ITEMCATS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRINTERS_ITEMCATS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRINTERS_ITEMCATS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRINTERS_PUP_itemcatsBox').innerHTML = myHtml;
	
	 $('#CNFKITCHENPRINTERS_PUP_itemcats').change(function() {
		CNFKITCHENPRINTERS_ITEMS_ARRAY_getJSON('2');
	});	
	
}








//---------------------------------------------------------------------
function CNFKITCHENPRINTERS_ITEMS_ARRAY_getJSON(inTarget){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $( "#CNFKITCHENPRINTERS_itemgroups" ).val();  ;
	myPostArr[2] = $( "#CNFKITCHENPRINTERS_itemcats" ).val();  ;
	 if(inTarget=='2'){
		 myPostArr[1] =   $( "#CNFKITCHENPRINTERS_PUP_itemgroups" ).val();  
		 myPostArr[2] =   $( "#CNFKITCHENPRINTERS_PUP_itemcats" ).val();  
	 }
	
	
	
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"912_30",jDataArr:myPostArr},
      success:function(data){
      	CNFKITCHENPRINTERS_ITEMS_ARRAY =[];
      	CNFKITCHENPRINTERS_ITEMS_ARRAY = data;
      	if(inTarget=='1'){
          	CNFKITCHENPRINTERS_ITEMS_ARRAY_BuildSELECT('-1');
      	}
     	if(inTarget=='2'){
          	CNFKITCHENPRINTERS_ITEMS_ARRAY_BuildPOPUPSELECT('-1');
      	}
     	if(inTarget=='0'){
     		CNFKITCHENPRINTERS_ITEMS_ARRAY_BuildSELECT('-1');
          	CNFKITCHENPRINTERS_ITEMS_ARRAY_BuildPOPUPSELECT('-1');
      	}

      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });
}




function CNFKITCHENPRINTERS_ITEMS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRINTERS_items">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΕΙΔΗ</option>';
	for (var i=0; i< CNFKITCHENPRINTERS_ITEMS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRINTERS_ITEMS_ARRAY[i][0]+'">'+CNFKITCHENPRINTERS_ITEMS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRINTERS_ITEMS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRINTERS_ITEMS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRINTERS_ITEMS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRINTERS_itemsBox').innerHTML = myHtml;	
}


function CNFKITCHENPRINTERS_ITEMS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRINTERS_PUP_items">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΕΙΔΗ</option>';
	for (var i=0; i< CNFKITCHENPRINTERS_ITEMS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRINTERS_ITEMS_ARRAY[i][0]+'">'+CNFKITCHENPRINTERS_ITEMS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRINTERS_ITEMS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRINTERS_ITEMS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRINTERS_ITEMS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRINTERS_PUP_itemsBox').innerHTML = myHtml;
	
	//$( "#CNFKITCHENPRINTERS_PUP_items" ).selectmenu();

}





function CNFKITCHENPRINTERS_POSTS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"930_10",jDataArr:{}},
        success:function(data){
        CNFKITCHENPRINTERS_POSTS_ARRAY =[];
        CNFKITCHENPRINTERS_POSTS_ARRAY = data;
        CNFKITCHENPRINTERS_POSTS_ARRAY_BuildSELECT('-1');
        CNFKITCHENPRINTERS_POSTS_ARRAY_BuildPOPUPSELECT('-1');

        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function CNFKITCHENPRINTERS_POSTS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRINTERS_posts">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΠΟΣΤΑ</option>';
	for (var i=0; i< CNFKITCHENPRINTERS_POSTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRINTERS_POSTS_ARRAY[i][0]+'">'+CNFKITCHENPRINTERS_POSTS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRINTERS_POSTS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRINTERS_POSTS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRINTERS_POSTS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRINTERS_postsBox').innerHTML = myHtml;	

	$( function() {
		//$( "#CNFKITCHENPRINTERS_posts" ).selectmenu( "option", "width", 180 );
	  } );
}



function CNFKITCHENPRINTERS_POSTS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRINTERS_PUP_posts">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΠΟΣΤΑ</option>';
	for (var i=0; i< CNFKITCHENPRINTERS_POSTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRINTERS_POSTS_ARRAY[i][0]+'">'+CNFKITCHENPRINTERS_POSTS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRINTERS_POSTS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRINTERS_POSTS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRINTERS_POSTS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRINTERS_PUP_postsBox').innerHTML = myHtml;	
/*
	$( function() {
	//	$( "#CNFKITCHENPRINTERS_PUP_posts" ).selectmenu();
		//$( "#CNFKITCHENPRINTERS_PUP_posts" ).selectmenu( "option", "width", 180 );
	  } );
	  */
}






function CNFKITCHENPRINTERS_PRINTERS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"914_32",jDataArr:{}},
        success:function(data){
        CNFKITCHENPRINTERS_PRINTERS_ARRAY =[];
        CNFKITCHENPRINTERS_PRINTERS_ARRAY = data;
        CNFKITCHENPRINTERS_PRINTERS_ARRAY_BuildSELECT('-1');
        CNFKITCHENPRINTERS_PRINTERS_ARRAY_BuildPOPUPSELECT('-1');

        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function CNFKITCHENPRINTERS_PRINTERS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRINTERS_printers">';
	myHtml +='<option value="%">All Printers</option>';
	for (var i=0; i< CNFKITCHENPRINTERS_PRINTERS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRINTERS_PRINTERS_ARRAY[i][0]+'">'+CNFKITCHENPRINTERS_PRINTERS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRINTERS_PRINTERS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRINTERS_PRINTERS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRINTERS_PRINTERS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRINTERS_printersBox').innerHTML = myHtml;	

	$( function() {
		//$( "#CNFKITCHENPRINTERS_printers" ).selectmenu( "option", "width", 180 );
	  } );
}



function CNFKITCHENPRINTERS_PRINTERS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CNFKITCHENPRINTERS_PUP_printers">';
	//myHtml +='<option value="%">All </option>';
	for (var i=0; i< CNFKITCHENPRINTERS_PRINTERS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFKITCHENPRINTERS_PRINTERS_ARRAY[i][0]+'">'+CNFKITCHENPRINTERS_PRINTERS_ARRAY[i][1]+'</option>';
		if(CNFKITCHENPRINTERS_PRINTERS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFKITCHENPRINTERS_PRINTERS_ARRAY[i][0]+'" SELECTED>'+CNFKITCHENPRINTERS_PRINTERS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFKITCHENPRINTERS_PUP_printersBox').innerHTML = myHtml;	
	//$( "#CNFKITCHENPRINTERS_PUP_printers" ).selectmenu();
	
}














function CNFKITCHENPRINTERS_ARRAY_getJSON(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#CNFKITCHENPRINTERS_itemgroups').val();
	myPostArr[2] = $('#CNFKITCHENPRINTERS_itemcats').val();
	myPostArr[3] = $('#CNFKITCHENPRINTERS_items').val();
	myPostArr[4] = $('#CNFKITCHENPRINTERS_posts').val();
	myPostArr[5] = $('#CNFKITCHENPRINTERS_printers').val();
		
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"912_00",jDataArr:myPostArr},
        success:function(data){
        	CNFKITCHENPRINTERS_ARRAY =[];
        	CNFKITCHENPRINTERS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CNFKITCHENPRINTERS_ARRAY_BuildGrid();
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

function CNFKITCHENPRINTERS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CNFKITCHENPRINTERS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Είδος</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Κατηγορία</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Group</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Πόστο</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Εκτυπωτής</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNFKITCHENPRINTERS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNFKITCHENPRINTERS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFKITCHENPRINTERS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFKITCHENPRINTERS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFKITCHENPRINTERS_ARRAY[n][3]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFKITCHENPRINTERS_ARRAY[n][4]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFKITCHENPRINTERS_ARRAY[n][5]).toString()).substr(0, 30) +'</div>';
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFKITCHENPRINTERS_Content').html(Div4Html);

	
}


function CNFKITCHENPRINTERS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNFKITCHENPRINTERS_ARRAYΥ_JQGridLine = '#CNFKITCHENPRINTERS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFKITCHENPRINTERS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNFKITCHENPRINTERS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CNFKITCHENPRINTERS_ARRAY_POS = inValint;
	CNFKITCHENPRINTERS_ARRAY_ID= CNFKITCHENPRINTERS_ARRAY[CNFKITCHENPRINTERS_ARRAY_POS][0];
	//alert('Selected POS' + CNFKITCHENPRINTERS_ARRAY_POS + '     id: '+ CNFKITCHENPRINTERS_ARRAY_ID);
}





function  CNFKITCHENPRINTERS_ARRAY_AddBtn(){
	$('#CNFKITCHENPRINTERS_PUP_TopTitle').html('Νέα Εγγραφή');
	CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY_BuildPOPUPSELECT('-1');
	CNFKITCHENPRINTERS_ITEMCATS_ARRAY_BuildPOPUPSELECT('-1');
	CNFKITCHENPRINTERS_ITEMS_ARRAY_BuildPOPUPSELECT('-1');
	CNFKITCHENPRINTERS_POSTS_ARRAY_BuildPOPUPSELECT('-1');
	CNFKITCHENPRINTERS_PRINTERS_ARRAY_BuildPOPUPSELECT('-1');
	$('#CNFKITCHENPRINTERS_PopUpWindow').show();
	$('#CNFKITCHENPRINTERS_PUP_OkBtn').unbind("click").click(function(event){ CNFKITCHENPRINTERS_ARRAY_SaveNewRecordToDatabase();  $("#CNFKITCHENPRINTERS_PopUpWindow").hide();});
}





function CNFKITCHENPRINTERS_ARRAY_SaveNewRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#CNFKITCHENPRINTERS_PUP_itemgroups').val();
	myPostArr[2] = $('#CNFKITCHENPRINTERS_PUP_itemcats').val();
	myPostArr[3] = $('#CNFKITCHENPRINTERS_PUP_items').val();
	myPostArr[4] = $('#CNFKITCHENPRINTERS_PUP_posts').val();
	myPostArr[5] = $('#CNFKITCHENPRINTERS_PUP_printers').val();
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"912_10",jDataArr:myPostArr},
        success:function(data){
        	//CNFKITCHENPRINTERS_ARRAY_getJSON();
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



function  CNFKITCHENPRINTERS_ARRAY_DeleteBtn(){
	$('#CNFKITCHENPRINTERS_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');
	CNFKITCHENPRINTERS_ITEMGROUPS_ARRAY_BuildPOPUPSELECT('-1');
	CNFKITCHENPRINTERS_ITEMCATS_ARRAY_BuildPOPUPSELECT('-1');
	CNFKITCHENPRINTERS_ITEMS_ARRAY_BuildPOPUPSELECT('-1');
	CNFKITCHENPRINTERS_POSTS_ARRAY_BuildPOPUPSELECT('-1');
	CNFKITCHENPRINTERS_PRINTERS_ARRAY_BuildPOPUPSELECT('-1');
	$('#CNFKITCHENPRINTERS_PopUpWindow').show();
	$('#CNFKITCHENPRINTERS_PUP_OkBtn').unbind("click").click(function(event){ CNFKITCHENPRINTERS_ARRAY_SaveDeletedRecordToDatabase();  $("#CNFKITCHENPRINTERS_PopUpWindow").hide();});
}


function CNFKITCHENPRINTERS_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#CNFKITCHENPRINTERS_PUP_itemgroups').val();
	myPostArr[2] = $('#CNFKITCHENPRINTERS_PUP_itemcats').val();
	myPostArr[3] = $('#CNFKITCHENPRINTERS_PUP_items').val();
	myPostArr[4] = $('#CNFKITCHENPRINTERS_PUP_posts').val();
	myPostArr[5] = $('#CNFKITCHENPRINTERS_PUP_printers').val();
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"912_30",jDataArr:myPostArr},
        success:function(data){
        	//CNFKITCHENPRINTERS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


