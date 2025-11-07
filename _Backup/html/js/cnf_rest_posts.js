//Copyright Droggitis IT Systems
var CNFRESTPOSTS_ARRAY = new Array();
var CNFRESTPOSTS_ARRAY_POS ='-1';
var CNFRESTPOSTS_PARGROUPS_ARRAY = new Array();


$(document).ready(function(){
	
	$('#CNFRESTPOSTS_BtnRefresh').unbind("click").click(function(event) {
		   CNFRESTPOSTS_ARRAY_getJSON();
		});

	
	$('#CNFRESTPOSTS_BtnAdd').unbind("click").click(function(event) {
		CNFRESTPOSTS_ARRAY_AddBtn();
		});
	$('#CNFRESTPOSTS_BtnEdit').unbind("click").click(function(event) {
		CNFRESTPOSTS_ARRAY_EditBtn();
		});
	$('#CNFRESTPOSTS_BtnDelete').unbind("click").click(function(event) {
		CNFRESTPOSTS_ARRAY_DeleteBtn();
		});
	
	$('#CNFRESTPOSTS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFRESTPOSTS_PopUpWindow').hide();
		});
	$('#CNFRESTPOSTS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFRESTPOSTS_PopUpWindow').hide();
		});	
	
	//CNFRESTPOSTS_init();
});


function CNFRESTPOSTS_init(){
	  $.when(CNFRESTPOSTS_PARGROUPS_ARRAY_getJSON()).done(function(){
		  CNFRESTPOSTS_ARRAY_getJSON();
	   });  
}



function CNFRESTPOSTS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"920_00",jDataArr:{}},
        success:function(data){
        	CNFRESTPOSTS_ARRAY =[];
        	CNFRESTPOSTS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CNFRESTPOSTS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //              0    1     2           3         4         5     6    7   
       $sql10="SELECT id,`name`,isdelivery,istakeaway,isactive, reppr,pgId, pgName FROM view_posts WHERE id>0 ORDER BY reppr,`id`;";

*/

function CNFRESTPOSTS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CNFRESTPOSTS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; ;
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">is Delivery</div>';
    	   Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">is Takeaway</div>';
    	   Div4Html +='<div class="GGridDivTableth" >Πρ.Εκτ</div>';
           Div4Html +='<div class="GGridDivTableth" >group Παραστ.</div>'	;   
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNFRESTPOSTS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNFRESTPOSTS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFRESTPOSTS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	              var myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				  if (parseInt(CNFRESTPOSTS_ARRAY[n][2])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	              myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				  if (parseInt(CNFRESTPOSTS_ARRAY[n][3])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
				
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((CNFRESTPOSTS_ARRAY[n][5]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFRESTPOSTS_ARRAY[n][7]).toString()).substr(0, 30) +'</div>';

				
	        

	               myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				   if (parseInt(CNFRESTPOSTS_ARRAY[n][4])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	           
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFRESTPOSTS_Content').html(Div4Html);

	
}


function CNFRESTPOSTS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNFRESTPOSTS_ARRAYΥ_JQGridLine = '#CNFRESTPOSTS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFRESTPOSTS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNFRESTPOSTS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CNFRESTPOSTS_ARRAY_POS = inValint;
	CNFRESTPOSTS_ARRAY_ID= CNFRESTPOSTS_ARRAY[CNFRESTPOSTS_ARRAY_POS][0];
	//alert('Selected POS' + CNFRESTPOSTS_ARRAY_POS + '     id: '+ CNFRESTPOSTS_ARRAY_ID);
}






function CNFRESTPOSTS_PARGROUPS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"902_20",jDataArr:{}},
        success:function(data){
        CNFRESTPOSTS_PARGROUPS_ARRAY =[];
        CNFRESTPOSTS_PARGROUPS_ARRAY = data;
        CNFRESTPOSTS_PARGROUPS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function CNFRESTPOSTS_PARGROUPS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFRESTPOSTS_PUP_pargroup">';
	//myHtml +='<option value="%">All </option>';
	for (var i=0; i< CNFRESTPOSTS_PARGROUPS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFRESTPOSTS_PARGROUPS_ARRAY[i][0]+'">'+CNFRESTPOSTS_PARGROUPS_ARRAY[i][1]+'</option>';
		if(CNFRESTPOSTS_PARGROUPS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFRESTPOSTS_PARGROUPS_ARRAY[i][0]+'" SELECTED>'+CNFRESTPOSTS_PARGROUPS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFRESTPOSTS_PUP_pargroupBox').innerHTML = myHtml;	

}






function  CNFRESTPOSTS_ARRAY_AddBtn(){
	$('#CNFRESTPOSTS_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#CNFRESTPOSTS_PUP_name').val('');
	$('#CNFRESTPOSTS_PUP_delivery').prop('checked', false);
	$('#CNFRESTPOSTS_PUP_takeaway').prop('checked', false);
	$('#CNFRESTPOSTS_PUP_reppr').val('10');
	CNFRESTPOSTS_PARGROUPS_ARRAY_BuildSELECT('-1');
	$('#CNFRESTPOSTS_PopUpWindow').show();
	$('#CNFRESTPOSTS_PUP_OkBtn').unbind("click").click(function(event){ CNFRESTPOSTS_ARRAY_SaveNewRecordToDatabase();  $("#CNFRESTPOSTS_PopUpWindow").hide();});
}





function CNFRESTPOSTS_ARRAY_SaveNewRecordToDatabase(){
	//CNFRESTPOSTS_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFRESTPOSTS_PUP_name').val() );
	myPostArr[2] = '0'
		if($('#CNFRESTPOSTS_PUP_delivery').prop("checked")){myPostArr[2] = '1'}
	myPostArr[3] = '0'
		if($('#CNFRESTPOSTS_PUP_takeaway').prop("checked")){myPostArr[3] = '1'}
	myPostArr[4] = validatefixNum( $('#CNFRESTPOSTS_PUP_reppr').val() );
	myPostArr[5] = validatefixNum( $('#CNFRESTPOSTS_PUP_pargroup').val() );
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"920_10",jDataArr:myPostArr},
        success:function(data){
        	CNFRESTPOSTS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}

/*
 *     //              0    1     2           3         4         5     6    7   
       $sql10="SELECT id,`name`,isdelivery,istakeaway,isactive, reppr,pgId, pgName FROM view_posts WHERE id>0 ORDER BY reppr,`id`;";

*/



function  CNFRESTPOSTS_ARRAY_EditBtn(){
	$('#CNFRESTPOSTS_PUP_TopTitle').html('Επεξεργασία Εγγραφής');

	$('#CNFRESTPOSTS_PUP_name').val(CNFRESTPOSTS_ARRAY[CNFRESTPOSTS_ARRAY_POS][1]);
	$('#CNFRESTPOSTS_PUP_delivery').prop('checked', false);
	if(CNFRESTPOSTS_ARRAY[CNFRESTPOSTS_ARRAY_POS][2]=="1"){	$('#CNFRESTPOSTS_PUP_delivery').prop('checked', true);}
	$('#CNFRESTPOSTS_PUP_takeaway').prop('checked', false);
	if(CNFRESTPOSTS_ARRAY[CNFRESTPOSTS_ARRAY_POS][3]=="1"){	$('#CNFRESTPOSTS_PUP_takeaway').prop('checked', true);}
	$('#CNFRESTPOSTS_PUP_reppr').val(CNFRESTPOSTS_ARRAY[CNFRESTPOSTS_ARRAY_POS][5]);
	CNFRESTPOSTS_PARGROUPS_ARRAY_BuildSELECT(CNFRESTPOSTS_ARRAY[CNFRESTPOSTS_ARRAY_POS][6]);
	$('#CNFRESTPOSTS_PopUpWindow').show();
	$('#CNFRESTPOSTS_PUP_OkBtn').unbind("click").click(function(event){ CNFRESTPOSTS_ARRAY_SaveEditedRecordToDatabase();  $("#CNFRESTPOSTS_PopUpWindow").hide();});
}


function CNFRESTPOSTS_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CNFRESTPOSTS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFRESTPOSTS_PUP_name').val() );
	myPostArr[2] = '0'
		if($('#CNFRESTPOSTS_PUP_delivery').prop("checked")){myPostArr[2] = '1'}
	myPostArr[3] = '0'
		if($('#CNFRESTPOSTS_PUP_takeaway').prop("checked")){myPostArr[3] = '1'}
	myPostArr[4] = validatefixNum( $('#CNFRESTPOSTS_PUP_reppr').val() );
	myPostArr[5] = validatefixNum( $('#CNFRESTPOSTS_PUP_pargroup').val() );
	


	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"920_20",jDataArr:myPostArr},
        success:function(data){
        	CNFRESTPOSTS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  CNFRESTPOSTS_ARRAY_DeleteBtn(){
	$('#CNFRESTPOSTS_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');

	$('#CNFRESTPOSTS_PUP_name').val(CNFRESTPOSTS_ARRAY[CNFRESTPOSTS_ARRAY_POS][1]);3
	$('#CNFRESTPOSTS_PUP_delivery').prop('checked', false);
	if(CNFRESTPOSTS_ARRAY[CNFRESTPOSTS_ARRAY_POS][2]=="1"){	$('#CNFRESTPOSTS_PUP_delivery').prop('checked', true);}
	$('#CNFRESTPOSTS_PUP_takeaway').prop('checked', false);
	if(CNFRESTPOSTS_ARRAY[CNFRESTPOSTS_ARRAY_POS][3]=="1"){	$('#CNFRESTPOSTS_PUP_takeaway').prop('checked', true);}
	$('#CNFRESTPOSTS_PUP_reppr').val(CNFRESTPOSTS_ARRAY[CNFRESTPOSTS_ARRAY_POS][5]);
	CNFRESTPOSTS_PARGROUPS_ARRAY_BuildSELECT(CNFRESTPOSTS_ARRAY[CNFRESTPOSTS_ARRAY_POS][6]);
	$('#CNFRESTPOSTS_PopUpWindow').show();
	$('#CNFRESTPOSTS_PUP_OkBtn').unbind("click").click(function(event){ CNFRESTPOSTS_ARRAY_SaveDeletedRecordToDatabase();  $("#CNFRESTPOSTS_PopUpWindow").hide();});
}


function CNFRESTPOSTS_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CNFRESTPOSTS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFRESTPOSTS_PUP_name').val() );
	myPostArr[2] = '0'
		if($('#CNFRESTPOSTS_PUP_delivery').prop("checked")){myPostArr[2] = '1'}
	myPostArr[3] = '0'
		if($('#CNFRESTPOSTS_PUP_takeaway').prop("checked")){myPostArr[3] = '1'}
	myPostArr[4] = validatefixNum( $('#CNFRESTPOSTS_PUP_reppr').val() );
	myPostArr[5] = validatefixNum( $('#CNFRESTPOSTS_PUP_pargroup').val() );
	


	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"920_30",jDataArr:myPostArr},
        success:function(data){
        	CNFRESTPOSTS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


