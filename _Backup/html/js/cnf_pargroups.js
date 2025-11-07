//Copyright Droggitis IT Systems
var CNFPARGROUPS_ARRAY = [];
var CNFPARGROUPS_ARRAY_POS ='-1';

var CNFPARGROUPS_VAT_ARRAY = [];

var CNFPARGROUPS_MYDATA_ARRAY = [];


$(document).ready(function(){
	
	$('#CNFPARGROUPS_BtnRefresh').unbind("click").click(function(event) {
		   CNFPARGROUPS_ARRAY_getJSON();
		});

	
	$('#CNFPARGROUPS_BtnAdd').unbind("click").click(function(event) {
		CNFPARGROUPS_ARRAY_AddBtn();
		});
	$('#CNFPARGROUPS_BtnEdit').unbind("click").click(function(event) {
		CNFPARGROUPS_ARRAY_EditBtn();
		});
	$('#CNFPARGROUPS_BtnDelete').unbind("click").click(function(event) {
		CNFPARGROUPS_ARRAY_DeleteBtn();
		});
	
	$('#CNFPARGROUPS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFPARGROUPS_PopUpWindow').hide();
		});
	$('#CNFPARGROUPS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFPARGROUPS_PopUpWindow').hide();
		});	
	
	//CNFPARGROUPS_init();
});



function CNFPARGROUPS_init(){
	 CNFPARGROUPS_ARRAY_getJSON();
}





function CNFPARGROUPS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"950_00",jDataArr:{}},
        success:function(data){
        	CNFPARGROUPS_ARRAY =[];
        	CNFPARGROUPS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CNFPARGROUPS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}





function CNFPARGROUPS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CNFPARGROUPS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Περιγραφή</div>'; ;
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNFPARGROUPS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNFPARGROUPS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARGROUPS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFPARGROUPS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(CNFPARGROUPS_ARRAY[n][3])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	       	       
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFPARGROUPS_Content').html(Div4Html);

	
}


function CNFPARGROUPS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNFPARGROUPS_ARRAYΥ_JQGridLine = '#CNFPARGROUPS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFPARGROUPS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNFPARGROUPS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CNFPARGROUPS_ARRAY_POS = inValint;
	CNFPARGROUPS_ARRAY_ID= CNFPARGROUPS_ARRAY[CNFPARGROUPS_ARRAY_POS][0];
	//alert('Selected POS' + CNFPARGROUPS_ARRAY_POS + '     id: '+ CNFPARGROUPS_ARRAY_ID);
}







function  CNFPARGROUPS_ARRAY_AddBtn(){
	$('#CNFPARGROUPS_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#CNFPARGROUPS_PUP_name').val('');
	$('#CNFPARGROUPS_PUP_name2').val('');
	$('#CNFPARGROUPS_PopUpWindow').show();
	$('#CNFPARGROUPS_PUP_OkBtn').unbind("click").click(function(event){ CNFPARGROUPS_ARRAY_SaveNewRecordToDatabase();  $("#CNFPARGROUPS_PopUpWindow").hide();});
}





function CNFPARGROUPS_ARRAY_SaveNewRecordToDatabase(){
	//CNFPARGROUPS_ARRAY_takeCareOfNumFields();
	var myPostArr= [];
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFPARGROUPS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPARGROUPS_PUP_name2').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"950_10",jDataArr:myPostArr},
        success:function(data){
        	CNFPARGROUPS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  CNFPARGROUPS_ARRAY_EditBtn(){
	$('#CNFPARGROUPS_PUP_TopTitle').html('Επεξεργασία Εγγραφής');
	$('#CNFPARGROUPS_PUP_name').val(CNFPARGROUPS_ARRAY[CNFPARGROUPS_ARRAY_POS][1]);
	$('#CNFPARGROUPS_PUP_name2').val(CNFPARGROUPS_ARRAY[CNFPARGROUPS_ARRAY_POS][2]);
	
	// 6
	$('#CNFPARGROUPS_PopUpWindow').show();
	$('#CNFPARGROUPS_PUP_OkBtn').unbind("click").click(function(event){ CNFPARGROUPS_ARRAY_SaveEditedRecordToDatabase();  $("#CNFPARGROUPS_PopUpWindow").hide();});
}


function CNFPARGROUPS_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= [];
	myPostArr[0] = CNFPARGROUPS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFPARGROUPS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPARGROUPS_PUP_name2').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"950_20",jDataArr:myPostArr},
        success:function(data){
        	CNFPARGROUPS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  CNFPARGROUPS_ARRAY_DeleteBtn(){
	$('#CNFPARGROUPS_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');
	$('#CNFPARGROUPS_PUP_name').val(CNFPARGROUPS_ARRAY[CNFPARGROUPS_ARRAY_POS][1]);
	$('#CNFPARGROUPS_PUP_name2').val(CNFPARGROUPS_ARRAY[CNFPARGROUPS_ARRAY_POS][2]);
	
	$('#CNFPARGROUPS_PopUpWindow').show();
	$('#CNFPARGROUPS_PUP_OkBtn').unbind("click").click(function(event){ CNFPARGROUPS_ARRAY_SaveDeletedRecordToDatabase();  $("#CNFPARGROUPS_PopUpWindow").hide();});
}


function CNFPARGROUPS_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= [];
	myPostArr[0] =CNFPARGROUPS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFPARGROUPS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFPARGROUPS_PUP_name2').val() );	
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"950_30",jDataArr:myPostArr},
        success:function(data){
        	CNFPARGROUPS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


