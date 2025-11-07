//Copyright Droggitis IT Systems
var ITEMSCONREMARKS_ARRAY = [];
var ITEMSCONREMARKS_ARRAY_POS ='-1';
var ITEMSCONREMARKS_ITEMGROUPS_ARRAY = [];
var ITEMSCONREMARKS_ITEMCATS_ARRAY = [];
var ITEMSCONREMARKS_ITEMS_ARRAY = [];



var ITEMSCONREMARKS_REMCATS_ARRAY = [];
var ITEMSCONREMARKS_REMARKS_ARRAY = [];



var ITEMSCONREMARKS_ARRAY_ID = '-1';
var ITEMSCONREMARKS_ARRAY_itemID= '-1';
var ITEMSCONREMARKS_ARRAY_itemcatID= '-1';
var ITEMSCONREMARKS_ARRAY_remarkID= '-1';




$(document).ready(function(){
	
	$('#ITEMSCONREMARKS_BtnRefresh').unbind("click").click(function(event) {
		    ITEMSCONREMARKS_ARRAY_getJSON();
		});

	
	$('#ITEMSCONREMARKS_BtnLink').unbind("click").click(function(event) {
		ITEMSCONREMARKS_ARRAY_LinkBtn();
		});
	
	$('#ITEMSCONREMARKS_BtnUnlink').unbind("click").click(function(event) {
		ITEMSCONREMARKS_ARRAY_UnLinkBtn_ARRAY_LinkBtn();
		});
	
	$('#ITEMSCONREMARKS_BtnSelAll').unbind("click").click(function(event) {
		    $('#ITEMSCONREMARKS_GridDivData  .GridDivTabletr').removeClass("GridDivTabletrSelected");
			$('#ITEMSCONREMARKS_GridDivData  .GridDivTabletr').addClass("GridDivTabletrSelected");
		});
	$('#ITEMSCONREMARKS_BtnSelNone').unbind("click").click(function(event) {
			$('#ITEMSCONREMARKS_GridDivData  .GridDivTabletr').removeClass("GridDivTabletrSelected");
		});
	
	
	
	
	$('#ITEMSCONREMARKS_BtnRemove').unbind("click").click(function(event) {
		ITEMSCONREMARKS_ARRAY_RemoveBtn();
		});
	
	$('#ITEMSCONREMARKS_BtnCatremove').unbind("click").click(function(event) {
		ITEMSCONREMARKS_ARRAY_CatRemoveBtn();
		});
	
	
	
	$('#ITEMSCONREMARKS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#ITEMSCONREMARKS_PopUpWindow').hide();
		});
	$('#ITEMSCONREMARKS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#ITEMSCONREMARKS_PopUpWindow').hide();
		});	
	$('#ITEMSCONREMARKS_PUP_TopCloseID2').unbind("click").click(function(event) {
		$('#ITEMSCONREMARKS_PopUpWindow2').hide();
		});
	$('#ITEMSCONREMARKS_PUP_CancelBtn2').unbind("click").click(function(event) {
		$('#ITEMSCONREMARKS_PopUpWindow2').hide();
		});	
	//ITEMSCONREMARKS_init();
});





function ITEMSCONREMARKS_init(){
	
	  $.when(ITEMSCONREMARKS_ITEMGROUPS_ARRAY_getJSON('0')).done(function(){
		  $.when(ITEMSCONREMARKS_ITEMCATS_ARRAY_getJSON('0','%')).done(function(){
			  $.when(ITEMSCONREMARKS_ITEMS_ARRAY_getJSON('0','%','%')).done(function(){
				  $.when(ITEMSCONREMARKS_REMCATS_ARRAY_getJSON()).done(function(){
					  $.when(ITEMSCONREMARKS_REMARKS_ARRAY_getJSON()).done(function(){
							//OK!
					   }); 
				   }); 
			   }); 
		   }); 
	   });  
}






//-----------------------------------------------------------------------------------------
function ITEMSCONREMARKS_ITEMGROUPS_ARRAY_getJSON(inTarget){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"912_10",jDataArr:{}},
        success:function(data){
        	ITEMSCONREMARKS_ITEMGROUPS_ARRAY =[];
        	ITEMSCONREMARKS_ITEMGROUPS_ARRAY = data;
        	if(inTarget=='1'){
        		ITEMSCONREMARKS_ITEMGROUPS_ARRAY_BuildSELECT('-1');
        	}
            if(inTarget=='2'){
            	ITEMSCONREMARKS_ITEMGROUPS_ARRAY_BuildPOPUPSELECT('-1');
        	}
            if(inTarget=='0'){
            	ITEMSCONREMARKS_ITEMGROUPS_ARRAY_BuildSELECT('-1');
            	ITEMSCONREMARKS_ITEMGROUPS_ARRAY_BuildPOPUPSELECT('-1');
        	}
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}



function ITEMSCONREMARKS_ITEMGROUPS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="ITEMSCONREMARKS_itemgroups">';
	myHtml +='<option value="%">ΟΛA TA GROUP</option>';
	for (var i=0; i< ITEMSCONREMARKS_ITEMGROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMSCONREMARKS_ITEMGROUPS_ARRAY[i][0]+'">'+ITEMSCONREMARKS_ITEMGROUPS_ARRAY[i][1]+'</option>';
		if(ITEMSCONREMARKS_ITEMGROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMSCONREMARKS_ITEMGROUPS_ARRAY[i][0]+'" SELECTED>'+ITEMSCONREMARKS_ITEMGROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMSCONREMARKS_itemgroupsBox').innerHTML = myHtml;	

	//$( "#ITEMSCONREMARKS_parseires" ).selectmenu();
	//$( "#ITEMSCONREMARKS_parseires" ).selectmenu( "option", "width", 180 );
	
	$('#ITEMSCONREMARKS_itemgroups').change(function() {
		var ITEMSCONREMARKS_itemgroups_NewVal = $( "#ITEMSCONREMARKS_itemgroups" ).val();
		ITEMSCONREMARKS_ITEMCATS_ARRAY_getJSON('1',ITEMSCONREMARKS_itemgroups_NewVal);
		ITEMSCONREMARKS_ITEMS_ARRAY_getJSON('1',ITEMSCONREMARKS_itemgroups_NewVal,'%');
	});	
	
}



function ITEMSCONREMARKS_ITEMGROUPS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="ITEMSCONREMARKS_PUP_itemgroups">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ GROUP</option>';
	for (var i=0; i< ITEMSCONREMARKS_ITEMGROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMSCONREMARKS_ITEMGROUPS_ARRAY[i][0]+'">'+ITEMSCONREMARKS_ITEMGROUPS_ARRAY[i][1]+'</option>';
		if(ITEMSCONREMARKS_ITEMGROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMSCONREMARKS_ITEMGROUPS_ARRAY[i][0]+'" SELECTED>'+ITEMSCONREMARKS_ITEMGROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMSCONREMARKS_PUP_itemgroupsBox').innerHTML = myHtml;	

	//$( "#ITEMSCONREMARKS_PUP_itemgroups" ).selectmenu();
	
	//$('#ITEMSCONREMARKS_PUP_itemgroups').change(function() {
	//$("#ITEMSCONREMARKS_PUP_itemgroups").selectmenuchange(function() {
	$('#ITEMSCONREMARKS_PUP_itemgroups').on('selectmenuchange', function() {
		
		var ITEMSCONREMARKS_PUP_itemgroups_NewVal = $( "#ITEMSCONREMARKS_PUP_itemgroups" ).val();
		ITEMSCONREMARKS_ITEMCATS_ARRAY_getJSON('2',ITEMSCONREMARKS_PUP_itemgroups_NewVal);
	});	
	


}






//---------------------------------------------------------------------
function ITEMSCONREMARKS_ITEMCATS_ARRAY_getJSON(inTarget, inGroupFlt){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = inGroupFlt;
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"912_20",jDataArr:myPostArr},
        success:function(data){
        	ITEMSCONREMARKS_ITEMCATS_ARRAY =[];
        	ITEMSCONREMARKS_ITEMCATS_ARRAY = data;
        	if(inTarget=='1'){
            	ITEMSCONREMARKS_ITEMCATS_ARRAY_BuildSELECT('-1');
        	}else if(inTarget=='2'){
            	ITEMSCONREMARKS_ITEMCATS_ARRAY_BuildPOPUPSELECT('-1');
        	}else{
            	ITEMSCONREMARKS_ITEMCATS_ARRAY_BuildSELECT('-1');
            	ITEMSCONREMARKS_ITEMCATS_ARRAY_BuildPOPUPSELECT('-1');
        	}
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}




function ITEMSCONREMARKS_ITEMCATS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="ITEMSCONREMARKS_itemcats">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< ITEMSCONREMARKS_ITEMCATS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMSCONREMARKS_ITEMCATS_ARRAY[i][0]+'">'+ITEMSCONREMARKS_ITEMCATS_ARRAY[i][1]+'</option>';
		if(ITEMSCONREMARKS_ITEMCATS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMSCONREMARKS_ITEMCATS_ARRAY[i][0]+'" SELECTED>'+ITEMSCONREMARKS_ITEMCATS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMSCONREMARKS_itemcatsBox').innerHTML = myHtml;	

	
	$('#ITEMSCONREMARKS_itemcats').change(function() {
		var ITEMSCONREMARKS_itemgroups_NewVal = $( "#ITEMSCONREMARKS_itemgroups" ).val();
		var ITEMSCONREMARKS_itemcats_NewVal = $( "#ITEMSCONREMARKS_itemcats" ).val();
		ITEMSCONREMARKS_ITEMS_ARRAY_getJSON('1',ITEMSCONREMARKS_itemgroups_NewVal,ITEMSCONREMARKS_itemcats_NewVal);
	});	
	
}


function ITEMSCONREMARKS_ITEMCATS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="ITEMSCONREMARKS_PUP_itemcats">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< ITEMSCONREMARKS_ITEMCATS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMSCONREMARKS_ITEMCATS_ARRAY[i][0]+'">'+ITEMSCONREMARKS_ITEMCATS_ARRAY[i][1]+'</option>';
		if(ITEMSCONREMARKS_ITEMCATS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMSCONREMARKS_ITEMCATS_ARRAY[i][0]+'" SELECTED>'+ITEMSCONREMARKS_ITEMCATS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMSCONREMARKS_PUP_itemcatsBox').innerHTML = myHtml;
	
	//$( "#ITEMSCONREMARKS_PUP_itemcats" ).selectmenu();

	
	//$('#ITEMSCONREMARKS_PUP_itemcats').change(function() {
	//$("#ITEMSCONREMARKS_PUP_itemcats").selectmenuchange(function() {
		$('#ITEMSCONREMARKS_PUP_itemcats').on('selectmenuchange', function() {

		var ITEMSCONREMARKS_itemgroups_NewVal = $( "#ITEMSCONREMARKS_PUP_itemgroups" ).val();
		var ITEMSCONREMARKS_itemcats_NewVal = $( "#ITEMSCONREMARKS_PUP_itemcats" ).val();
		ITEMSCONREMARKS_ITEMS_ARRAY_getJSON('2',ITEMSCONREMARKS_itemgroups_NewVal,ITEMSCONREMARKS_itemcats_NewVal);
	});	
	
}








//---------------------------------------------------------------------
function ITEMSCONREMARKS_ITEMS_ARRAY_getJSON(inTarget, inGroupFlt,inCatFlt){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = inGroupFlt;
	myPostArr[2] = inCatFlt;
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"912_30",jDataArr:myPostArr},
      success:function(data){
      	ITEMSCONREMARKS_ITEMS_ARRAY =[];
      	ITEMSCONREMARKS_ITEMS_ARRAY = data;
      	if(inTarget=='1'){
          	ITEMSCONREMARKS_ITEMS_ARRAY_BuildSELECT('-1');
      	}else if(inTarget=='2'){
          	ITEMSCONREMARKS_ITEMS_ARRAY_BuildPOPUPSELECT('-1');
      	}else{
          	ITEMSCONREMARKS_ITEMS_ARRAY_BuildSELECT('-1');
          	ITEMSCONREMARKS_ITEMS_ARRAY_BuildPOPUPSELECT('-1');
      	}

      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });
}




function ITEMSCONREMARKS_ITEMS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="ITEMSCONREMARKS_items">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΕΙΔΗ</option>';
	for (var i=0; i< ITEMSCONREMARKS_ITEMS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMSCONREMARKS_ITEMS_ARRAY[i][0]+'">'+ITEMSCONREMARKS_ITEMS_ARRAY[i][1]+'</option>';
		if(ITEMSCONREMARKS_ITEMS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMSCONREMARKS_ITEMS_ARRAY[i][0]+'" SELECTED>'+ITEMSCONREMARKS_ITEMS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMSCONREMARKS_itemsBox').innerHTML = myHtml;	
}


function ITEMSCONREMARKS_ITEMS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="ITEMSCONREMARKS_PUP_items">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΕΙΔΗ</option>';
	for (var i=0; i< ITEMSCONREMARKS_ITEMS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMSCONREMARKS_ITEMS_ARRAY[i][0]+'">'+ITEMSCONREMARKS_ITEMS_ARRAY[i][1]+'</option>';
		if(ITEMSCONREMARKS_ITEMS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMSCONREMARKS_ITEMS_ARRAY[i][0]+'" SELECTED>'+ITEMSCONREMARKS_ITEMS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMSCONREMARKS_PUP_itemsBox').innerHTML = myHtml;
	
	//$( "#ITEMSCONREMARKS_PUP_items" ).selectmenu();

}














function ITEMSCONREMARKS_REMCATS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"212_10",jDataArr:{}},
        success:function(data){
        ITEMSCONREMARKS_REMCATS_ARRAY =[];
        ITEMSCONREMARKS_REMCATS_ARRAY = data;
        ITEMSCONREMARKS_REMCATS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function ITEMSCONREMARKS_REMCATS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="ITEMSCONREMARKS_remcats">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΚΑΤΗΓΟΡΙΕΣ</option>';
	for (var i=0; i< ITEMSCONREMARKS_REMCATS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+ITEMSCONREMARKS_REMCATS_ARRAY[i][0]+'">'+ITEMSCONREMARKS_REMCATS_ARRAY[i][1]+'</option>';
		if(ITEMSCONREMARKS_REMCATS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+ITEMSCONREMARKS_REMCATS_ARRAY[i][0]+'" SELECTED>'+ITEMSCONREMARKS_REMCATS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('ITEMSCONREMARKS_remcatsBox').innerHTML = myHtml;	

	$('#ITEMSCONREMARKS_remcats').change(function() {
		ITEMSCONREMARKS_REMARKS_ARRAY_getJSON();
	});	
}









function ITEMSCONREMARKS_REMARKS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#ITEMSCONREMARKS_remcats').val();
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"214_10",jDataArr:myPostArr},
        success:function(data){
        ITEMSCONREMARKS_REMARKS_ARRAY =[];
        ITEMSCONREMARKS_REMARKS_ARRAY = data;
        ITEMSCONREMARKS_REMARKS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}

//   $sql10="SELECT id,`name`,remcatName FROM view_remarks 

function ITEMSCONREMARKS_REMARKS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="ITEMSCONREMARKS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Remark</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Κατηγορία</div>'; 
	       Div4Html += '</div>';  //end tr
    
	       for(var n=0;n<ITEMSCONREMARKS_REMARKS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="ITEMSCONREMARKS_REMARKS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMSCONREMARKS_REMARKS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMSCONREMARKS_REMARKS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table  
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#ITEMSCONREMARKS_Content').html(Div4Html);

	
}


function ITEMSCONREMARKS_REMARKS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();

	var ITEMSCONREMARKS_REMARKS_ARRAYΥ_JQGridLine = '#ITEMSCONREMARKS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 

	
	if($(ITEMSCONREMARKS_REMARKS_ARRAYΥ_JQGridLine).hasClass( "GridDivTabletrSelected" )){   
		$(ITEMSCONREMARKS_REMARKS_ARRAYΥ_JQGridLine).removeClass("GridDivTabletrSelected");  
		}else{
			$(ITEMSCONREMARKS_REMARKS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
		}
	
	
	//$('#ITEMSCONREMARKS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	//$(ITEMSCONREMARKS_REMARKS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	
	
	
	ITEMSCONREMARKS_REMARKS_ARRAY_POS = inValint;
	ITEMSCONREMARKS_REMARKS_ARRAY_ID= ITEMSCONREMARKS_REMARKS_ARRAY[ITEMSCONREMARKS_REMARKS_ARRAY_POS][0];
	//alert('Selected POS' + ITEMSCONREMARKS_REMARKS_ARRAY_POS + '     id: '+ ITEMSCONREMARKS_REMARKS_ARRAY_ID);
}











//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

function ITEMSCONREMARKS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#ITEMSCONREMARKS_itemgroups').val();
	myPostArr[2] = $('#ITEMSCONREMARKS_itemcats').val();
	myPostArr[3] = $('#ITEMSCONREMARKS_items').val();

		
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"214_00",jDataArr:myPostArr},
        success:function(data){
        	ITEMSCONREMARKS_ARRAY =[];
        	ITEMSCONREMARKS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	ITEMSCONREMARKS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //           0    1           2                  3             4                5                6                         7                 8
    SELECT id,itemId,itemName,remId,remName, itemcatId,itemcatName, itemgId, itemgName, remcatId, remcatName
*/

function ITEMSCONREMARKS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="ITEMSCONREMARKS_GridDivData2" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Είδος</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Κατηγορία</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Remark</div>';  
	       Div4Html +='<div class="GGridDivTableth" >RemCat</div>';  
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<ITEMSCONREMARKS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="ITEMSCONREMARKS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMSCONREMARKS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMSCONREMARKS_ARRAY[n][6]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMSCONREMARKS_ARRAY[n][4]).toString()).substr(0, 30) +'</div>'
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMSCONREMARKS_ARRAY[n][10]).toString()).substr(0, 30) +'</div>';;
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#ITEMSCONREMARKS_Content2').html(Div4Html);

	
}


function ITEMSCONREMARKS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var ITEMSCONREMARKS_ARRAYΥ_JQGridLine = '#ITEMSCONREMARKS_Content2  .GridDivTabletrData:eq('+ inValStr +')'; 
	
	
	if($(ITEMSCONREMARKS_ARRAYΥ_JQGridLine).hasClass( "GridDivTabletrSelected" )){   
			$(ITEMSCONREMARKS_ARRAYΥ_JQGridLine).removeClass("GridDivTabletrSelected");  
		}else{
			$(ITEMSCONREMARKS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
		}

	//$('#ITEMSCONREMARKS_Content2  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	//$(ITEMSCONREMARKS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	ITEMSCONREMARKS_ARRAY_POS = inValint;
	ITEMSCONREMARKS_ARRAY_ID= ITEMSCONREMARKS_ARRAY[ITEMSCONREMARKS_ARRAY_POS][0];
	ITEMSCONREMARKS_ARRAY_itemID= ITEMSCONREMARKS_ARRAY[ITEMSCONREMARKS_ARRAY_POS][1];
	ITEMSCONREMARKS_ARRAY_itemcatID= ITEMSCONREMARKS_ARRAY[ITEMSCONREMARKS_ARRAY_POS][5];
	ITEMSCONREMARKS_ARRAY_remarkID= ITEMSCONREMARKS_ARRAY[ITEMSCONREMARKS_ARRAY_POS][3];
	//alert('Selected POS' + ITEMSCONREMARKS_ARRAY_POS + '     id: '+ ITEMSCONREMARKS_ARRAY_ID);
}








function  ITEMSCONREMARKS_ARRAY_LinkBtn(){
	$('#ITEMSCONREMARKS_PUP_TopTitle').html('Ανάθεση Remarks');
	
	var ITEMSCONREMARKS_remarkNamesSELECTED = ''; 
	var ITEMSCONREMARKS_remarkNUMBERSELECTED =0;
	var currIndex=0; 
	var CurrIndexFactor=0;
	
	
	$('#ITEMSCONREMARKS_GridDivData  .GridDivTabletr').each(function () {	
		 
			
		 if ( $( this ).hasClass("GridDivTabletrSelected")  )  {
			 currIndex=$( this ).index()-1;
			 if(currIndex< ITEMSCONREMARKS_REMARKS_ARRAY.length && currIndex>=0){
				 ITEMSCONREMARKS_remarkNamesSELECTED +=  (ITEMSCONREMARKS_REMARKS_ARRAY[currIndex][1]).substr(0, 8) + ':';
				// alert('indx:'+currIndex+'  remarkNUMBERSELECTED:'+ITEMSCONREMARKS_remarkNUMBERSELECTED +'   _ '  + (ITEMSCONREMARKS_REMARKS_ARRAY[currIndex][1]).substr(0, 8) );
				 ITEMSCONREMARKS_remarkNUMBERSELECTED += 1;
			 }
		 }
			 
	});
	
	
	
	ITEMSCONREMARKS_remarkNamesSELECTED = '('+ITEMSCONREMARKS_remarkNUMBERSELECTED+') '+ITEMSCONREMARKS_remarkNamesSELECTED;
	$('#ITEMSCONREMARKS_PUP_name').val(ITEMSCONREMARKS_remarkNamesSELECTED);
	
	
	
	
	ITEMSCONREMARKS_ITEMGROUPS_ARRAY_BuildPOPUPSELECT('-1');
	ITEMSCONREMARKS_ITEMCATS_ARRAY_BuildPOPUPSELECT('-1');
	ITEMSCONREMARKS_ITEMS_ARRAY_BuildPOPUPSELECT('-1');
	$('#ITEMSCONREMARKS_PopUpWindow').show();
	$('#ITEMSCONREMARKS_PUP_OkBtn').unbind("click").click(function(event){ ITEMSCONREMARKS_ARRAY_SaveNewRecordToDatabase();  $("#ITEMSCONREMARKS_PopUpWindow").hide();});
}





function ITEMSCONREMARKS_ARRAY_SaveNewRecordToDatabase(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#ITEMSCONREMARKS_PUP_itemgroups').val();
	myPostArr[2] = $('#ITEMSCONREMARKS_PUP_itemcats').val();
	myPostArr[3] = $('#ITEMSCONREMARKS_PUP_items').val();
	myPostArr[4] = [];
	
	var currIndex=0; 
	var CurrIndexFactor=0;
	
	var ITEMSCONREMARKS_remarkidsSELECTED = []; 
	$('#ITEMSCONREMARKS_GridDivData  .GridDivTabletr').each(function () {
		 if ( $( this ).hasClass("GridDivTabletrSelected")  )  {
			 currIndex=$( this ).index()-1;
			 if(currIndex< ITEMSCONREMARKS_REMARKS_ARRAY.length && currIndex>=0){
				   ITEMSCONREMARKS_remarkidsSELECTED.push(ITEMSCONREMARKS_REMARKS_ARRAY[currIndex][0]);
			 }
			
		 }
	});
	myPostArr[4] = ITEMSCONREMARKS_remarkidsSELECTED; 
	
	var ITEMSCONREMARKS_remarkidsSELECTED_ARRSIZE = ITEMSCONREMARKS_remarkidsSELECTED.length;
	if(ITEMSCONREMARKS_remarkidsSELECTED_ARRSIZE==0){
		alert('No Remark Selected!')
	}else{
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"214_10",jDataArr:myPostArr},
        success:function(data){
        	//ITEMSCONREMARKS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	}//end else
}

/*
 *     //          0    1     2     3      4         5     6    7   
    $sql10="SELECT id,`name`,uname,pswd,erpcode,isactive, pId, pName  FROM view_waiters WHERE id>1 ORDER BY `id`;";

*/






function  ITEMSCONREMARKS_ARRAY_UnLinkBtn_ARRAY_LinkBtn(){
	$('#ITEMSCONREMARKS_PUP_TopTitle').html('διαγραφή Αναθέσεων');
	
	
	var ITEMSCONREMARKS_remarkNamesSELECTED = ''; 
	var ITEMSCONREMARKS_remarkNUMBERSELECTED =0;
	var currIndex=0; 
	var CurrIndexFactor=0;
	
	$('#ITEMSCONREMARKS_GridDivData  .GridDivTabletr').each(function () {
		 if ( $( this ).hasClass("GridDivTabletrSelected")  )  {
			 currIndex=$( this ).index()-1;
			 
			 if(currIndex< ITEMSCONREMARKS_REMARKS_ARRAY.length && currIndex>=0){
				 ITEMSCONREMARKS_remarkNUMBERSELECTED += 1;
				 ITEMSCONREMARKS_remarkNamesSELECTED = ITEMSCONREMARKS_remarkNamesSELECTED + (ITEMSCONREMARKS_REMARKS_ARRAY[currIndex][1]).substr(0, 8) + ':'; 
			 }
			 
			
		 }
	});
	ITEMSCONREMARKS_remarkNamesSELECTED = '('+ITEMSCONREMARKS_remarkNUMBERSELECTED+') '+ITEMSCONREMARKS_remarkNamesSELECTED;
	$('#ITEMSCONREMARKS_PUP_name').val(ITEMSCONREMARKS_remarkNamesSELECTED);
	
	
	
	ITEMSCONREMARKS_ITEMGROUPS_ARRAY_BuildPOPUPSELECT('-1');
	ITEMSCONREMARKS_ITEMCATS_ARRAY_BuildPOPUPSELECT('-1');
	ITEMSCONREMARKS_ITEMS_ARRAY_BuildPOPUPSELECT('-1');
	$('#ITEMSCONREMARKS_PopUpWindow').show();
	$('#ITEMSCONREMARKS_PUP_OkBtn').unbind("click").click(function(event){ ITEMSCONREMARKS_ARRAY_SaveDeletedRecordToDatabase();  $("#ITEMSCONREMARKS_PopUpWindow").hide();});
}






function ITEMSCONREMARKS_ARRAY_SaveDeletedRecordToDatabase(){
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#ITEMSCONREMARKS_PUP_itemgroups').val();
	myPostArr[2] = $('#ITEMSCONREMARKS_PUP_itemcats').val();
	myPostArr[3] = $('#ITEMSCONREMARKS_PUP_items').val();
	myPostArr[4] = [];
	
	var currIndex=0; 
	var CurrIndexFactor=0;
	
	var ITEMSCONREMARKS_remarkidsSELECTED = []; 
	$('#ITEMSCONREMARKS_GridDivData  .GridDivTabletr').each(function () {
		 if ( $( this ).hasClass("GridDivTabletrSelected")  )  {
			 currIndex=$( this ).index()-1;
			 if(currIndex< ITEMSCONREMARKS_REMARKS_ARRAY.length && currIndex>=0){
				 ITEMSCONREMARKS_remarkidsSELECTED.push(ITEMSCONREMARKS_REMARKS_ARRAY[currIndex][0]);

			 }
		
		 }
	});
	myPostArr[4] = ITEMSCONREMARKS_remarkidsSELECTED; 
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"214_30",jDataArr:myPostArr},
        success:function(data){
        	//ITEMSCONREMARKS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}









function  ITEMSCONREMARKS_ARRAY_RemoveBtn(){
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = ITEMSCONREMARKS_ARRAY_ID;
	

	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"214_60",jDataArr:myPostArr},
        success:function(data){
        	ITEMSCONREMARKS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}




function  ITEMSCONREMARKS_ARRAY_CatRemoveBtn(){
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] =ITEMSCONREMARKS_ARRAY_remarkID;
	myPostArr[2] =ITEMSCONREMARKS_ARRAY_itemcatID;
	

	return $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"214_65",jDataArr:myPostArr},
        success:function(data){
        	ITEMSCONREMARKS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}









/*
function  ITEMSCONREMARKS_ARRAY_CatRemoveBtn(){
	$('#ITEMSCONREMARKS_PUP_TopTitle2').html('Αφαίρεση Remarks από Είδη');
	
	var ITEMSCONREMARKS_remarkNamesSELECTED = ''; 
	var ITEMSCONREMARKS_itemNamesSELECTED = ''; 
	var ITEMSCONREMARKS_remarkNUMBERSELECTED =0;
	var currIndex=0; 
	var CurrIndexFactor=0;
	$('#ITEMSCONREMARKS_GridDivData2  .GridDivTabletr').each(function () {
		 if ( $( this ).hasClass("GridDivTabletrSelected")  )  {
			 currIndex=$( this ).index()-1;
			 if(currIndex< ITEMSCONREMARKS_ARRAY.length && currIndex>=0){
				 ITEMSCONREMARKS_remarkNUMBERSELECTED += 1;
				 ITEMSCONREMARKS_remarkNamesSELECTED = ITEMSCONREMARKS_remarkNamesSELECTED + (ITEMSCONREMARKS_ARRAY[currIndex][4]).substr(0, 8) + ':'; 
				 ITEMSCONREMARKS_itemNamesSELECTED = ITEMSCONREMARKS_itemNamesSELECTED + (ITEMSCONREMARKS_ARRAY[currIndex][2]).substr(0, 8) + ':'; 
			 }
		 }
	});
	ITEMSCONREMARKS_remarkNamesSELECTED = '('+ITEMSCONREMARKS_remarkNUMBERSELECTED+') '+ITEMSCONREMARKS_remarkNamesSELECTED;
	ITEMSCONREMARKS_itemNamesSELECTED = '('+ITEMSCONREMARKS_remarkNUMBERSELECTED+') '+ITEMSCONREMARKS_itemNamesSELECTED;
	
	$('#ITEMSCONREMARKS_PUP2_RemNames').val(ITEMSCONREMARKS_remarkNamesSELECTED);
	$('#ITEMSCONREMARKS_PUP2_ItemNames').val(ITEMSCONREMARKS_itemNamesSELECTED);
	
	$('#ITEMSCONREMARKS_PopUpWindow').show();
	$('#ITEMSCONREMARKS_PUP_OkBtn').unbind("click").click(function(event){ ITEMSCONREMARKS_ARRAY_SaveCatRemoveBtnToDatabase();  $("#ITEMSCONREMARKS_PopUpWindow2").hide();});
}

*/




