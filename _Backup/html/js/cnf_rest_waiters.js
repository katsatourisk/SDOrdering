//Copyright Droggitis IT Systems
var CNFRESTWAITERS_ARRAY = new Array();
var CNFRESTWAITERS_ARRAY_POS ='-1';
var CNFRESTWAITERS_POSTS_ARRAY = new Array();


$(document).ready(function(){
	
	$('#CNFRESTWAITERS_BtnRefresh').unbind("click").click(function(event) {
		   CNFRESTWAITERS_ARRAY_getJSON();
		});

	
	$('#CNFRESTWAITERS_BtnAdd').unbind("click").click(function(event) {
		CNFRESTWAITERS_ARRAY_AddBtn();
		});
	$('#CNFRESTWAITERS_BtnEdit').unbind("click").click(function(event) {
		CNFRESTWAITERS_ARRAY_EditBtn();
		});
	$('#CNFRESTWAITERS_BtnDelete').unbind("click").click(function(event) {
		CNFRESTWAITERS_ARRAY_DeleteBtn();
		});
	
	$('#CNFRESTWAITERS_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFRESTWAITERS_PopUpWindow').hide();
		});
	$('#CNFRESTWAITERS_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFRESTWAITERS_PopUpWindow').hide();
		});	
	
	

	$('#CNFRESTWAITERS_BtnPrint').unbind("click").click(function(event) {
		CNFRESTWAITERS_PrintToPOSPrinter();
	});
	
	
	
	//CNFRESTWAITERS_init();
});


function CNFRESTWAITERS_init(){
	  $.when(CNFRESTWAITERS_POSTS_ARRAY_getJSON()).done(function(){
		  CNFRESTWAITERS_ARRAY_getJSON();
	   });  
}



function CNFRESTWAITERS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"930_00",jDataArr:{}},
        success:function(data){
        	CNFRESTWAITERS_ARRAY =[];
        	CNFRESTWAITERS_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CNFRESTWAITERS_ARRAY_BuildGrid();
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

function CNFRESTWAITERS_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CNFRESTWAITERS_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Username</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Password</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >ErpCode</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Post</div>';  
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">To Mobs</div>'; 
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNFRESTWAITERS_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNFRESTWAITERS_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFRESTWAITERS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFRESTWAITERS_ARRAY[n][2]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFRESTWAITERS_ARRAY[n][3]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFRESTWAITERS_ARRAY[n][4]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFRESTWAITERS_ARRAY[n][7]).toString()).substr(0, 30) +'</div>';
	               myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				   if (parseInt(CNFRESTWAITERS_ARRAY[n][8])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	            
	            
	               myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				   if (parseInt(CNFRESTWAITERS_ARRAY[n][5])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	           
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFRESTWAITERS_Content').html(Div4Html);

	
}


function CNFRESTWAITERS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNFRESTWAITERS_ARRAYΥ_JQGridLine = '#CNFRESTWAITERS_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFRESTWAITERS_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNFRESTWAITERS_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CNFRESTWAITERS_ARRAY_POS = inValint;
	CNFRESTWAITERS_ARRAY_ID= CNFRESTWAITERS_ARRAY[CNFRESTWAITERS_ARRAY_POS][0];
	//alert('Selected POS' + CNFRESTWAITERS_ARRAY_POS + '     id: '+ CNFRESTWAITERS_ARRAY_ID);
}






function CNFRESTWAITERS_POSTS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"930_10",jDataArr:{}},
        success:function(data){
        CNFRESTWAITERS_POSTS_ARRAY =[];
        CNFRESTWAITERS_POSTS_ARRAY = data;
        CNFRESTWAITERS_POSTS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function CNFRESTWAITERS_POSTS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFRESTWAITERS_PUP_posts">';
	//myHtml +='<option value="%">All </option>';
	for (var i=0; i< CNFRESTWAITERS_POSTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFRESTWAITERS_POSTS_ARRAY[i][0]+'">'+CNFRESTWAITERS_POSTS_ARRAY[i][1]+'</option>';
		if(CNFRESTWAITERS_POSTS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFRESTWAITERS_POSTS_ARRAY[i][0]+'" SELECTED>'+CNFRESTWAITERS_POSTS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFRESTWAITERS_PUP_postsBox').innerHTML = myHtml;	


}






function  CNFRESTWAITERS_ARRAY_AddBtn(){
	$('#CNFRESTWAITERS_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#CNFRESTWAITERS_PUP_name').val('');
	$('#CNFRESTWAITERS_PUP_uname').val('');
	$('#CNFRESTWAITERS_PUP_pswd').val('');
	$('#CNFRESTWAITERS_PUP_erp').val('');
	CNFRESTWAITERS_POSTS_ARRAY_BuildSELECT('-1');
	$('#CNFRESTWAITERS_PUP_ToMobiles').prop('checked', true);
	$('#CNFRESTWAITERS_PopUpWindow').show();
	$('#CNFRESTWAITERS_PUP_OkBtn').unbind("click").click(function(event){ CNFRESTWAITERS_ARRAY_SaveNewRecordToDatabase();  $("#CNFRESTWAITERS_PopUpWindow").hide();});
}





function CNFRESTWAITERS_ARRAY_SaveNewRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFRESTWAITERS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFRESTWAITERS_PUP_uname').val() );
	myPostArr[3] = validatefix( $('#CNFRESTWAITERS_PUP_pswd').val() );
	myPostArr[4] = validatefix( $('#CNFRESTWAITERS_PUP_erp').val() );
	myPostArr[5] = validatefixNum( $('#CNFRESTWAITERS_PUP_posts').val() );
	myPostArr[6] = '0'
		if($('#CNFRESTWAITERS_PUP_ToMobiles').prop("checked")){myPostArr[6] = '1';}
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"930_10",jDataArr:myPostArr},
        success:function(data){
        	CNFRESTWAITERS_ARRAY_getJSON();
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



function  CNFRESTWAITERS_ARRAY_EditBtn(){
	$('#CNFRESTWAITERS_PUP_TopTitle').html('Επεξεργασία Εγγραφής');

	$('#CNFRESTWAITERS_PUP_name').val(CNFRESTWAITERS_ARRAY[CNFRESTWAITERS_ARRAY_POS][1]);
	$('#CNFRESTWAITERS_PUP_uname').val(CNFRESTWAITERS_ARRAY[CNFRESTWAITERS_ARRAY_POS][2]);
	$('#CNFRESTWAITERS_PUP_pswd').val(CNFRESTWAITERS_ARRAY[CNFRESTWAITERS_ARRAY_POS][3]);
	$('#CNFRESTWAITERS_PUP_erp').val(CNFRESTWAITERS_ARRAY[CNFRESTWAITERS_ARRAY_POS][4]);
	CNFRESTWAITERS_POSTS_ARRAY_BuildSELECT(CNFRESTWAITERS_ARRAY[CNFRESTWAITERS_ARRAY_POS][6]);
	$('#CNFRESTWAITERS_PUP_ToMobiles').prop('checked', false);
	if(CNFRESTWAITERS_ARRAY[CNFRESTWAITERS_ARRAY_POS][8]=="1"){	$('#CNFRESTWAITERS_PUP_ToMobiles').prop('checked', true);}
	
	
	

	$('#CNFRESTWAITERS_PopUpWindow').show();
	$('#CNFRESTWAITERS_PUP_OkBtn').unbind("click").click(function(event){ CNFRESTWAITERS_ARRAY_SaveEditedRecordToDatabase();  $("#CNFRESTWAITERS_PopUpWindow").hide();});
}


function CNFRESTWAITERS_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CNFRESTWAITERS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFRESTWAITERS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFRESTWAITERS_PUP_uname').val() );
	myPostArr[3] = validatefix( $('#CNFRESTWAITERS_PUP_pswd').val() );
	myPostArr[4] = validatefix( $('#CNFRESTWAITERS_PUP_erp').val() );
	myPostArr[5] = validatefixNum( $('#CNFRESTWAITERS_PUP_posts').val() );
	myPostArr[6] = '0'
		if($('#CNFRESTWAITERS_PUP_ToMobiles').prop("checked")){myPostArr[6] = '1';}
	
	
	

	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"930_20",jDataArr:myPostArr},
        success:function(data){
        	CNFRESTWAITERS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  CNFRESTWAITERS_ARRAY_DeleteBtn(){
	$('#CNFRESTWAITERS_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');


	$('#CNFRESTWAITERS_PUP_name').val(CNFRESTWAITERS_ARRAY[CNFRESTWAITERS_ARRAY_POS][1]);
	$('#CNFRESTWAITERS_PUP_uname').val(CNFRESTWAITERS_ARRAY[CNFRESTWAITERS_ARRAY_POS][2]);
	$('#CNFRESTWAITERS_PUP_pswd').val(CNFRESTWAITERS_ARRAY[CNFRESTWAITERS_ARRAY_POS][3]);
	$('#CNFRESTWAITERS_PUP_erp').val(CNFRESTWAITERS_ARRAY[CNFRESTWAITERS_ARRAY_POS][4]);
	CNFRESTWAITERS_POSTS_ARRAY_BuildSELECT(CNFRESTWAITERS_ARRAY[CNFRESTWAITERS_ARRAY_POS][6]);
	$('#CNFRESTWAITERS_PUP_ToMobiles').prop('checked', false);
	if(CNFRESTWAITERS_ARRAY[CNFRESTWAITERS_ARRAY_POS][8]=="1"){	$('#CNFRESTWAITERS_PUP_ToMobiles').prop('checked', true);}

	$('#CNFRESTWAITERS_PopUpWindow').show();
	$('#CNFRESTWAITERS_PUP_OkBtn').unbind("click").click(function(event){ CNFRESTWAITERS_ARRAY_SaveDeletedRecordToDatabase();  $("#CNFRESTWAITERS_PopUpWindow").hide();});
}


function CNFRESTWAITERS_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CNFRESTWAITERS_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFRESTWAITERS_PUP_name').val() );
	myPostArr[2] = validatefix( $('#CNFRESTWAITERS_PUP_uname').val() );
	myPostArr[3] = validatefix( $('#CNFRESTWAITERS_PUP_pswd').val() );
	myPostArr[4] = validatefix( $('#CNFRESTWAITERS_PUP_erp').val() );
	myPostArr[5] = validatefixNum( $('#CNFRESTWAITERS_PUP_posts').val() );
	myPostArr[6] = '0'
		if($('#CNFRESTWAITERS_PUP_ToMobiles').prop("checked")){myPostArr[6] = '1';}
	
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"930_30",jDataArr:myPostArr},
        success:function(data){
        	CNFRESTWAITERS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}






function CNFRESTWAITERS_PrintToPOSPrinter(){
	//CNFRESTWAITERS_ARRAY_takeCareOfNumFields();
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = CNFRESTWAITERS_ARRAY;
	
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"930_50",jDataArr:myPostArr},
        success:function(data){
        	//CNFRESTWAITERS_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


