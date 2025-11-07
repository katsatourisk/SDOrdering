//Copyright Droggitis IT Systems
var CNFPARASTPRINTERS_ARRAY = new Array();
var CNFPARASTPRINTERS_ARRAY_POS ='-1';
var CNFPARASTPRINTERS_PARSEIRES_ARRAY = new Array();
var CNFPARASTPRINTERS_POSTS_ARRAY = new Array();
var CNFPARASTPRINTERS_PRINTERS_ARRAY = new Array();


$(document).ready(function(){
	
	$('#CNFPARASTPRINTERS_BtnRefresh').unbind("click").click(function(event) {
		    CNFPARASTPRINTERS_ARRAY_getJSON();
		});

	
	$('#CNFPARASTPRINTERS_BtnAdd').unbind("click").click(function(event) {
		CNFPARASTPRINTERS_ARRAY_AddBtn();
		});
	
	$('#CNFPARASTPRINTERS_BtnDelete').unbind("click").click(function(event) {
		CNFPARASTPRINTERS_ARRAY_DeleteBtn();
		});
	
	$('#CNFPARASTPRINTERS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFPARASTPRINTERS_PopUpWindow').hide();
		});
	$('#CNFPARASTPRINTERS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFPARASTPRINTERS_PopUpWindow').hide();
		});	
	
	//CNFPARASTPRINTERS_init();
});


function CNFPARASTPRINTERS_init(){
	  $.when(CNFPARASTPRINTERS_PARSEIRES_ARRAY_getJSON()).done(function(){
		  $.when(CNFPARASTPRINTERS_POSTS_ARRAY_getJSON()).done(function(){
			  $.when(CNFPARASTPRINTERS_PRINTERS_ARRAY_getJSON()).done(function(){
				//$(".GraphTopControlsSELECTBoxSELECT" ).selectmenu( "option", "width", 180 );
				   CNFPARASTPRINTERS_ARRAY_getJSON();
			   }); 
		   }); 
	   });  
}


//$("#CNFPARASTPRINTERS_PUP_parseires" ).selectmenu( "option", "width", 160 );


function CNFPARASTPRINTERS_PARSEIRES_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"914_10",jDataArr:{}},
        success:function(data){
        	CNFPARASTPRINTERS_PARSEIRES_ARRAY =[];
        	CNFPARASTPRINTERS_PARSEIRES_ARRAY = data;
        	CNFPARASTPRINTERS_PARSEIRES_ARRAY_BuildSELECT('-1');
        	CNFPARASTPRINTERS_PARSEIRES_ARRAY_BuildPOPUPSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}


function CNFPARASTPRINTERS_PARSEIRES_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFPARASTPRINTERS_parseires">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΣΕΙΡΕΣ</option>';
	for (var i=0; i< CNFPARASTPRINTERS_PARSEIRES_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFPARASTPRINTERS_PARSEIRES_ARRAY[i][0]+'">'+CNFPARASTPRINTERS_PARSEIRES_ARRAY[i][1]+'</option>';
		if(CNFPARASTPRINTERS_PARSEIRES_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFPARASTPRINTERS_PARSEIRES_ARRAY[i][0]+'" SELECTED>'+CNFPARASTPRINTERS_PARSEIRES_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFPARASTPRINTERS_parseiresBox').innerHTML = myHtml;	

	$( function() {
		//$( "#CNFPARASTPRINTERS_parseires" ).selectmenu();
		//$( "#CNFPARASTPRINTERS_parseires" ).selectmenu( "option", "width", 180 );
	  } );
}


function CNFPARASTPRINTERS_PARSEIRES_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CNFPARASTPRINTERS_PUP_parseires">';
	myHtml +='<option value="%">ΟΛΕΣ ΟΙ ΣΕΙΡΕΣ</option>';
	for (var i=0; i< CNFPARASTPRINTERS_PARSEIRES_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFPARASTPRINTERS_PARSEIRES_ARRAY[i][0]+'">'+CNFPARASTPRINTERS_PARSEIRES_ARRAY[i][1]+'</option>';
		if(CNFPARASTPRINTERS_PARSEIRES_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFPARASTPRINTERS_PARSEIRES_ARRAY[i][0]+'" SELECTED>'+CNFPARASTPRINTERS_PARSEIRES_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFPARASTPRINTERS_PUP_parseiresBox').innerHTML = myHtml;	

	
	/*
	$( function() {
		$( "#CNFPARASTPRINTERS_PUP_parseires" ).selectmenu();
		//$( "#CNFPARASTPRINTERS_PUP_parseires" ).selectmenu( "option", "width", 180 );
	  } );
	*/
	
	//$('#CNFPARASTPRINTERS_PUP_parseires').width(160);
	//$('#CNFPARASTPRINTERS_PUP_parseires').css({'width': 160});
	
}








function CNFPARASTPRINTERS_POSTS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"930_10",jDataArr:{}},
        success:function(data){
        CNFPARASTPRINTERS_POSTS_ARRAY =[];
        CNFPARASTPRINTERS_POSTS_ARRAY = data;
        CNFPARASTPRINTERS_POSTS_ARRAY_BuildSELECT('-1');
        CNFPARASTPRINTERS_POSTS_ARRAY_BuildPOPUPSELECT('-1');

        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function CNFPARASTPRINTERS_POSTS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFPARASTPRINTERS_posts">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΠΟΣΤΑ</option>';
	for (var i=0; i< CNFPARASTPRINTERS_POSTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFPARASTPRINTERS_POSTS_ARRAY[i][0]+'">'+CNFPARASTPRINTERS_POSTS_ARRAY[i][1]+'</option>';
		if(CNFPARASTPRINTERS_POSTS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFPARASTPRINTERS_POSTS_ARRAY[i][0]+'" SELECTED>'+CNFPARASTPRINTERS_POSTS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFPARASTPRINTERS_postsBox').innerHTML = myHtml;	


}



function CNFPARASTPRINTERS_POSTS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CNFPARASTPRINTERS_PUP_posts">';
	myHtml +='<option value="%">ΟΛΑ ΤΑ ΠΟΣΤΑ</option>';
	for (var i=0; i< CNFPARASTPRINTERS_POSTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFPARASTPRINTERS_POSTS_ARRAY[i][0]+'">'+CNFPARASTPRINTERS_POSTS_ARRAY[i][1]+'</option>';
		if(CNFPARASTPRINTERS_POSTS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFPARASTPRINTERS_POSTS_ARRAY[i][0]+'" SELECTED>'+CNFPARASTPRINTERS_POSTS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFPARASTPRINTERS_PUP_postsBox').innerHTML = myHtml;	


}








function CNFPARASTPRINTERS_PRINTERS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"914_30",jDataArr:{}},
        success:function(data){
        CNFPARASTPRINTERS_PRINTERS_ARRAY =[];
        CNFPARASTPRINTERS_PRINTERS_ARRAY = data;
        CNFPARASTPRINTERS_PRINTERS_ARRAY_BuildSELECT('-1');
        CNFPARASTPRINTERS_PRINTERS_ARRAY_BuildPOPUPSELECT('-1');

        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function CNFPARASTPRINTERS_PRINTERS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFPARASTPRINTERS_printers">';
	myHtml +='<option value="%">All Printers</option>';
	for (var i=0; i< CNFPARASTPRINTERS_PRINTERS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFPARASTPRINTERS_PRINTERS_ARRAY[i][0]+'">'+CNFPARASTPRINTERS_PRINTERS_ARRAY[i][1]+'</option>';
		if(CNFPARASTPRINTERS_PRINTERS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFPARASTPRINTERS_PRINTERS_ARRAY[i][0]+'" SELECTED>'+CNFPARASTPRINTERS_PRINTERS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFPARASTPRINTERS_printersBox').innerHTML = myHtml;	


}



function CNFPARASTPRINTERS_PRINTERS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="CNFPARASTPRINTERS_PUP_printers">';
	//myHtml +='<option value="%">All </option>';
	for (var i=0; i< CNFPARASTPRINTERS_PRINTERS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFPARASTPRINTERS_PRINTERS_ARRAY[i][0]+'">'+CNFPARASTPRINTERS_PRINTERS_ARRAY[i][1]+'</option>';
		if(CNFPARASTPRINTERS_PRINTERS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFPARASTPRINTERS_PRINTERS_ARRAY[i][0]+'" SELECTED>'+CNFPARASTPRINTERS_PRINTERS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFPARASTPRINTERS_PUP_printersBox').innerHTML = myHtml;	


}








function CNFPARASTPRINTERS_ARRAY_getJSON(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#CNFPARASTPRINTERS_parseires').val();
	myPostArr[2] = $('#CNFPARASTPRINTERS_posts').val();
	myPostArr[3] = $('#CNFPARASTPRINTERS_printers').val();
		
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"914_00",jDataArr:myPostArr},
        success:function(data){
        	CNFPARASTPRINTERS_ARRAY =[];
        	CNFPARASTPRINTERS_ARRAY = data;
         	 //var debugdata = print_r(data);
             //alert(debugdata);
        	CNFPARASTPRINTERS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //          0    1     2     3      4         5     6    7   
    $sql10="SELECT id,psName,postName,prName FROM con_parastprinters WHERE psId LIKE '$parreiraFLT' AND postId LIKE '$postFLT' AND prId LIKE '$printerFLT' ORDER BY psId,postId,prId;";

*/

function CNFPARASTPRINTERS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CNFPARASTPRINTERS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Σειρά</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Τύπος Παρ</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Group Παρ</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Πόστο</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Εκτυπωτής</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNFPARASTPRINTERS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNFPARASTPRINTERS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARASTPRINTERS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARASTPRINTERS_ARRAY[n][4]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARASTPRINTERS_ARRAY[n][5]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARASTPRINTERS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARASTPRINTERS_ARRAY[n][3]).toString()).substr(0, 30) +'</div>';

	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFPARASTPRINTERS_Content').html(Div4Html);

	
}


function CNFPARASTPRINTERS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNFPARASTPRINTERS_ARRAYΥ_JQGridLine = '#CNFPARASTPRINTERS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFPARASTPRINTERS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNFPARASTPRINTERS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CNFPARASTPRINTERS_ARRAY_POS = inValint;
	CNFPARASTPRINTERS_ARRAY_ID= CNFPARASTPRINTERS_ARRAY[CNFPARASTPRINTERS_ARRAY_POS][0];
	//alert('Selected POS' + CNFPARASTPRINTERS_ARRAY_POS + '     id: '+ CNFPARASTPRINTERS_ARRAY_ID);
}





function  CNFPARASTPRINTERS_ARRAY_AddBtn(){
	$('#CNFPARASTPRINTERS_PUP_TopTitle').html('Νέα Εγγραφή');
	CNFPARASTPRINTERS_PARSEIRES_ARRAY_BuildPOPUPSELECT('-1');
	CNFPARASTPRINTERS_POSTS_ARRAY_BuildPOPUPSELECT('-1');
	CNFPARASTPRINTERS_PRINTERS_ARRAY_BuildPOPUPSELECT('-1');
	$('#CNFPARASTPRINTERS_PopUpWindow').show();
	$('#CNFPARASTPRINTERS_PUP_OkBtn').unbind("click").click(function(event){ CNFPARASTPRINTERS_ARRAY_SaveNewRecordToDatabase();  $("#CNFPARASTPRINTERS_PopUpWindow").hide();});
}





function CNFPARASTPRINTERS_ARRAY_SaveNewRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#CNFPARASTPRINTERS_PUP_parseires').val();
	myPostArr[2] = $('#CNFPARASTPRINTERS_PUP_posts').val();
	myPostArr[3] = $('#CNFPARASTPRINTERS_PUP_printers').val();
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"914_10",jDataArr:myPostArr},
        success:function(data){
        	//CNFPARASTPRINTERS_ARRAY_getJSON();
        	   CNFPARASTPRINTERS_ARRAY_getJSON();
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



function  CNFPARASTPRINTERS_ARRAY_DeleteBtn(){
	$('#CNFPARASTPRINTERS_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');
	CNFPARASTPRINTERS_PARSEIRES_ARRAY_BuildPOPUPSELECT('-1');
	CNFPARASTPRINTERS_POSTS_ARRAY_BuildPOPUPSELECT('-1');
	CNFPARASTPRINTERS_PRINTERS_ARRAY_BuildPOPUPSELECT('-1');

	$('#CNFPARASTPRINTERS_PopUpWindow').show();
	$('#CNFPARASTPRINTERS_PUP_OkBtn').unbind("click").click(function(event){ CNFPARASTPRINTERS_ARRAY_SaveDeletedRecordToDatabase();  $("#CNFPARASTPRINTERS_PopUpWindow").hide();});
}


function CNFPARASTPRINTERS_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#CNFPARASTPRINTERS_PUP_parseires').val();
	myPostArr[2] = $('#CNFPARASTPRINTERS_PUP_posts').val();
	myPostArr[3] = $('#CNFPARASTPRINTERS_PUP_printers').val();
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"914_30",jDataArr:myPostArr},
        success:function(data){
        	//CNFPARASTPRINTERS_ARRAY_getJSON();
        	   CNFPARASTPRINTERS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


