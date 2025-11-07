//Copyright Droggitis IT Systems
var ITEMREMARKCATS_ARRAY = new Array();
var ITEMREMARKCATS_ARRAY_POS ='-1';



$(document).ready(function(){
	
	$('#ITEMREMARKCATS_BtnRefresh').unbind("click").click(function(event) {
		   ITEMREMARKCATS_ARRAY_getJSON();
		});

	
	$('#ITEMREMARKCATS_BtnAdd').unbind("click").click(function(event) {
		ITEMREMARKCATS_ARRAY_AddBtn();
		});
	$('#ITEMREMARKCATS_BtnEdit').unbind("click").click(function(event) {
		ITEMREMARKCATS_ARRAY_EditBtn();
		});
	$('#ITEMREMARKCATS_BtnDelete').unbind("click").click(function(event) {
		ITEMREMARKCATS_ARRAY_DeleteBtn();
		});
	
	$('#ITEMREMARKCATS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#ITEMREMARKCATS_PopUpWindow').hide();
		});
	$('#ITEMREMARKCATS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#ITEMREMARKCATS_PopUpWindow').hide();
		});	
	
	//ITEMREMARKCATS_init();
});



function ITEMREMARKCATS_init(){
	ITEMREMARKCATS_ARRAY_getJSON();
	/*
	  $.when(ITEMREMARKCATS_WAITERS_ARRAY_getJSON()).done(function(){
		  ITEMREMARKCATS_PARGROUPS_ARRAY_getJSON();
	   });  
	   */
}






function ITEMREMARKCATS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"210_00",jDataArr:{}},
        success:function(data){
        	ITEMREMARKCATS_ARRAY =[];
        	ITEMREMARKCATS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	ITEMREMARKCATS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //              0    1     2    3       4   5     6    7   8         9         10
    $sql10="SELECT id,`name`,reppr,isactive FROM itemgroups WHERE id>1 ORDER BY reppr,`name`,id;";

*/

function ITEMREMARKCATS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="ITEMREMARKCATS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; ;
	       Div4Html +='<div class="GGridDivTableth" >Προ.Εκτ</div>';
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<ITEMREMARKCATS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="ITEMREMARKCATS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((ITEMREMARKCATS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+((ITEMREMARKCATS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				if (parseInt(ITEMREMARKCATS_ARRAY[n][3])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	         
	        
	            Div4Html += '</div>';  //end tr
	           
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#ITEMREMARKCATS_Content').html(Div4Html);

	
}


function ITEMREMARKCATS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var ITEMREMARKCATS_ARRAYΥ_JQGridLine = '#ITEMREMARKCATS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#ITEMREMARKCATS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(ITEMREMARKCATS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	ITEMREMARKCATS_ARRAY_POS = inValint;
	ITEMREMARKCATS_ARRAY_ID= ITEMREMARKCATS_ARRAY[ITEMREMARKCATS_ARRAY_POS][0];
	//alert('Selected POS' + ITEMREMARKCATS_ARRAY_POS + '     id: '+ ITEMREMARKCATS_ARRAY_ID);
}







function  ITEMREMARKCATS_ARRAY_AddBtn(){
	$('#ITEMREMARKCATS_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#ITEMREMARKCATS_PUP_name').val('');
	$('#ITEMREMARKCATS_PUP_reppr').val('10');
	$('#ITEMREMARKCATS_PopUpWindow').show();
	$('#ITEMREMARKCATS_PUP_OkBtn').unbind("click").click(function(event){ ITEMREMARKCATS_ARRAY_SaveNewRecordToDatabase();  $("#ITEMREMARKCATS_PopUpWindow").hide();});
}





function ITEMREMARKCATS_ARRAY_SaveNewRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#ITEMREMARKCATS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#ITEMREMARKCATS_PUP_reppr').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"210_10",jDataArr:myPostArr},
        success:function(data){
        	ITEMREMARKCATS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  ITEMREMARKCATS_ARRAY_EditBtn(){
	$('#ITEMREMARKCATS_PUP_TopTitle').html('Επεξεργασία Εγγραφής');
	$('#ITEMREMARKCATS_PUP_name').val(ITEMREMARKCATS_ARRAY[ITEMREMARKCATS_ARRAY_POS][1]);
	$('#ITEMREMARKCATS_PUP_reppr').val(ITEMREMARKCATS_ARRAY[ITEMREMARKCATS_ARRAY_POS][2]);
	$('#ITEMREMARKCATS_PopUpWindow').show();
	$('#ITEMREMARKCATS_PUP_OkBtn').unbind("click").click(function(event){ ITEMREMARKCATS_ARRAY_SaveEditedRecordToDatabase();  $("#ITEMREMARKCATS_PopUpWindow").hide();});
}


function ITEMREMARKCATS_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = ITEMREMARKCATS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#ITEMREMARKCATS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#ITEMREMARKCATS_PUP_reppr').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"210_20",jDataArr:myPostArr},
        success:function(data){
        	ITEMREMARKCATS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  ITEMREMARKCATS_ARRAY_DeleteBtn(){
	$('#ITEMREMARKCATS_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');

	$('#ITEMREMARKCATS_PUP_name').val(ITEMREMARKCATS_ARRAY[ITEMREMARKCATS_ARRAY_POS][1]);
	$('#ITEMREMARKCATS_PUP_reppr').val(ITEMREMARKCATS_ARRAY[ITEMREMARKCATS_ARRAY_POS][2]);
	$('#ITEMREMARKCATS_PopUpWindow').show();
	$('#ITEMREMARKCATS_PUP_OkBtn').unbind("click").click(function(event){ ITEMREMARKCATS_ARRAY_SaveDeletedRecordToDatabase();  $("#ITEMREMARKCATS_PopUpWindow").hide();});
}


function ITEMREMARKCATS_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] =ITEMREMARKCATS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#ITEMREMARKCATS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#ITEMREMARKCATS_PUP_reppr').val() );	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"210_30",jDataArr:myPostArr},
        success:function(data){
        	ITEMREMARKCATS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


