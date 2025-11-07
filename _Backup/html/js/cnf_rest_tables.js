//Copyright Droggitis IT Systems
var CNFRESTTABLES_ARRAY = new Array();
var CNFRESTTABLES_ARRAY_POS ='-1';
var CNFRESTTABLES_POSTS_ARRAY = new Array();


$(document).ready(function(){
	//alert('YO!');
	$('#CNFRESTTABLES_BtnRefresh').unbind("click").click(function(event) {
		   CNFRESTTABLES_ARRAY_getJSON();
		});

	
	$('#CNFRESTTABLES_BtnAdd').unbind("click").click(function(event) {
		CNFRESTTABLES_PopUpOneTable();
		CNFRESTTABLES_ARRAY_AddBtn();
		});
	
	
	$('#CNFRESTTABLES_BtnAddMany').unbind("click").click(function(event) {
		CNFRESTTABLES_PopUpFromtoTable();
		CNFRESTTABLES_ARRAY_AddBtn();
		});
	
	$('#CNFRESTTABLES_BtnEdit').unbind("click").click(function(event) {
		CNFRESTTABLES_PopUpOneTable();
		CNFRESTTABLES_ARRAY_EditBtn();
		});
	$('#CNFRESTTABLES_BtnDelete').unbind("click").click(function(event) {
		CNFRESTTABLES_PopUpOneTable();
		CNFRESTTABLES_ARRAY_DeleteBtn();
		});
	
	
	
	$('#CNFRESTTABLES_BtnAutoAlternatives').unbind("click").click(function(event) {
		CNFRESTTABLES_PUP_AlterNumBnt();
		});
	
	
	$('#CNFRESTTABLES_BtnSave').unbind("click").click(function(event) {
		CNFRESTTABLES_BtnSaveBtn();
		});
	
	
	
	$('#CNFRESTTABLES_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#CNFRESTTABLES_PopUpWindow').hide();
		});
	$('#CNFRESTTABLES_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#CNFRESTTABLES_PopUpWindow').hide();
		});	
	
	//CNFRESTTABLES_init();
});



function CNFRESTTABLES_init(){
	  $.when(CNFRESTTABLES_POSTS_ARRAY_getJSON()).done(function(){
		   CNFRESTTABLES_ARRAY_getJSON();
	   });  
}


function CNFRESTTABLES_PopUpOneTable(){
	$('#CNFRESTTABLES_PUP_name2_TitleBox').hide();
	$('#CNFRESTTABLES_PUP_name2_inputBox').hide();
	$('#CNFRESTTABLES_PUP_name1_TitleBox').removeClass('PopUpWindowFormLineTitle2');
	$('#CNFRESTTABLES_PUP_name1_inputBox').removeClass('PopUpWindowFormLineInputBorder2');
	$('#CNFRESTTABLES_PUP_name1_TitleBox').addClass('PopUpWindowFormLineTitle');
	$('#CNFRESTTABLES_PUP_name1_inputBox').addClass('PopUpWindowFormLineInputBorder');
}

function CNFRESTTABLES_PopUpFromtoTable(){
	$('#CNFRESTTABLES_PUP_name1_TitleBox').removeClass('PopUpWindowFormLineTitle');
	$('#CNFRESTTABLES_PUP_name1_inputBox').removeClass('PopUpWindowFormLineInputBorder');
	$('#CNFRESTTABLES_PUP_name1_TitleBox').addClass('PopUpWindowFormLineTitle');
	$('#CNFRESTTABLES_PUP_name1_inputBox').addClass('PopUpWindowFormLineInputBorder2');
	$('#CNFRESTTABLES_PUP_name2_TitleBox').show();
	$('#CNFRESTTABLES_PUP_name2_inputBox').show();
}




function CNFRESTTABLES_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"922_00",jDataArr:{}},
        success:function(data){
        	CNFRESTTABLES_ARRAY =[];
        	CNFRESTTABLES_ARRAY = data;
       	 //var debugdata = print_r(data);
       	 //alert(debugdata);
        	CNFRESTTABLES_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}

/*
 *     //          0    1     2     3      4         5     6    7   
    $sql10="SELECT id,`name`,isactive,xpos,ypos,icon,pId,pName FROM view_tables WHERE id>0 ORDER BY `id`;";

*/

function CNFRESTTABLES_ARRAY_BuildGrid(){
	
	   var Div4Html = '';
	   Div4Html += '<div class="GridDiv" style="top:1px;">';
	   Div4Html += '<div class="GridDivData" id="CNFRESTTABLES_GridDivData" style="top:0px;bottom:50px;">';  

	       Div4Html +='<div class="GridDivTable" >';
	       Div4Html +='<div class="GridDivTabletr">';
	       Div4Html +='<div class="GGridDivTableth" >Όνομα</div>'; 
	       Div4Html +='<div class="GGridDivTableth" >Πόστο</div>'; ;  
	       Div4Html +='<div class="GGridDivTableth" >No Ταμειακής</div>'; ;  
	       Div4Html +='<div class="GGridDivTableth"  style="min-width:60px;">Active</div>'; 
	       Div4Html += '</div>';  //end tr
	       
	       
	       for(var n=0;n<CNFRESTTABLES_ARRAY.length;n++){
	    	   
	            Div4Html +='<div class="GridDivTabletr  GridDivTabletrData"  onclick="CNFRESTTABLES_ARRAY_SetSelectedGridPos('+n+');">';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFRESTTABLES_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFRESTTABLES_ARRAY[n][6]).toString()).substr(0, 30) +'</div>';
	            Div4Html +='<div class="GridDivTabletd"  style="text-align:center;" >'+ ((CNFRESTTABLES_ARRAY[n][7]).toString()).substr(0, 30) +'</div>';
	               myTempImg ='<IMG SRC="../img/no30.png"></IMG>';
				   if (parseInt(CNFRESTTABLES_ARRAY[n][2])=='1'){myTempImg ='<IMG SRC="../img/yes30.png"></IMG>';}
				Div4Html +='<div class="GridDivTabletd" style="min-width:60px; text-align:center;" >'+ myTempImg +'</div>';
	           
	            Div4Html += '</div>';  //end tr
	        }
		     Div4Html += '</div>';  //end table
	   
	   
	       Div4Html += '</div>';
	       Div4Html += '</div>';
	   
	      $('#CNFRESTTABLES_Content').html(Div4Html);

	
}


function CNFRESTTABLES_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	var CNFRESTTABLES_ARRAYΥ_JQGridLine = '#CNFRESTTABLES_Content  .GridDivTabletrData:eq('+ inValStr +')'; 
	$('#CNFRESTTABLES_Content  .GridDivTabletrData').removeClass("GridDivTabletrSelected");
	$(CNFRESTTABLES_ARRAYΥ_JQGridLine).addClass( "GridDivTabletrSelected" );
	CNFRESTTABLES_ARRAY_POS = inValint;
	CNFRESTTABLES_ARRAY_ID= CNFRESTTABLES_ARRAY[CNFRESTTABLES_ARRAY_POS][0];
	//alert('Selected POS' + CNFRESTTABLES_ARRAY_POS + '     id: '+ CNFRESTTABLES_ARRAY_ID);
}





function CNFRESTTABLES_PUP_AlterNumBnt(){
	var currTblNum=1;
	for(var n=0;n<CNFRESTTABLES_ARRAY.length;n++){
		CNFRESTTABLES_ARRAY[n][7] = currTblNum.toString();
		currTblNum=  currTblNum+1;
	}
	CNFRESTTABLES_ARRAY_BuildGrid();
	
}













function CNFRESTTABLES_POSTS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"930_10",jDataArr:{}},
        success:function(data){
        CNFRESTTABLES_POSTS_ARRAY =[];
        CNFRESTTABLES_POSTS_ARRAY = data;
        CNFRESTTABLES_POSTS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function CNFRESTTABLES_POSTS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="CNFRESTTABLES_PUP_posts">';
	//myHtml +='<option value="%">All </option>';
	for (var i=0; i< CNFRESTTABLES_POSTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+CNFRESTTABLES_POSTS_ARRAY[i][0]+'">'+CNFRESTTABLES_POSTS_ARRAY[i][1]+'</option>';
		if(CNFRESTTABLES_POSTS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+CNFRESTTABLES_POSTS_ARRAY[i][0]+'" SELECTED>'+CNFRESTTABLES_POSTS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('CNFRESTTABLES_PUP_postsBox').innerHTML = myHtml;	


}






function  CNFRESTTABLES_ARRAY_AddBtn(){
	$('#CNFRESTTABLES_PUP_TopTitle').html('Νέα Εγγραφή');
	$('#CNFRESTTABLES_PUP_name').val('');
	$('#CNFRESTTABLES_PUP_name2').val('0');
	CNFRESTTABLES_POSTS_ARRAY_BuildSELECT('-1');
	$('#CNFRESTTABLES_PUP_AlterNum').val('1');
	$('#CNFRESTTABLES_PopUpWindow').show();
	$('#CNFRESTTABLES_PUP_OkBtn').unbind("click").click(function(event){ CNFRESTTABLES_ARRAY_SaveNewRecordToDatabase();  $("#CNFRESTTABLES_PopUpWindow").hide();});
}


function CNFRESTTABLES_ARRAY_SaveNewRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#CNFRESTTABLES_PUP_name').val() );
	myPostArr[2] = validatefixNum( $('#CNFRESTTABLES_PUP_name2').val() );
	myPostArr[3] = validatefixNum( $('#CNFRESTTABLES_PUP_posts').val() );
	myPostArr[4] = validatefixNum( $('#CNFRESTTABLES_PUP_AlterNum').val() );
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"922_10",jDataArr:myPostArr},
        success:function(data){
        	CNFRESTTABLES_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}







function CNFRESTTABLES_BtnSaveBtn(){
	var myPostArr= new Array();	
	myPostArr =CNFRESTTABLES_ARRAY;

	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"922_12",jDataArr:myPostArr},
        success:function(data){
        	CNFRESTTABLES_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}








/*
 *     //          0    1     2     3      4         5     6    7   
    $sql10="SELECT id,`name`,isactive,xpos,ypos,icon,pId,pName FROM view_tables WHERE id>0 ORDER BY `id`;";

*/


function  CNFRESTTABLES_ARRAY_EditBtn(){
	$('#CNFRESTTABLES_PUP_TopTitle').html('Επεξεργασία Εγγραφής');

	$('#CNFRESTTABLES_PUP_name').val(CNFRESTTABLES_ARRAY[CNFRESTTABLES_ARRAY_POS][1]);
	CNFRESTTABLES_POSTS_ARRAY_BuildSELECT(CNFRESTTABLES_ARRAY[CNFRESTTABLES_ARRAY_POS][5]);
	$('#CNFRESTTABLES_PUP_AlterNum').val(CNFRESTTABLES_ARRAY[CNFRESTTABLES_ARRAY_POS][7]);
	$('#CNFRESTTABLES_PopUpWindow').show();
	$('#CNFRESTTABLES_PUP_OkBtn').unbind("click").click(function(event){ CNFRESTTABLES_ARRAY_SaveEditedRecordToDatabase();  $("#CNFRESTTABLES_PopUpWindow").hide();});
}


function CNFRESTTABLES_ARRAY_SaveEditedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CNFRESTTABLES_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFRESTTABLES_PUP_name').val() );
	myPostArr[2] = validatefixNum( $('#CNFRESTTABLES_PUP_name2').val() );
	myPostArr[3] = validatefixNum( $('#CNFRESTTABLES_PUP_posts').val() );
	myPostArr[4] = validatefixNum( $('#CNFRESTTABLES_PUP_AlterNum').val() );
	

	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"922_20",jDataArr:myPostArr},
        success:function(data){
        	CNFRESTTABLES_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}




function  CNFRESTTABLES_ARRAY_DeleteBtn(){
	$('#CNFRESTTABLES_PUP_TopTitle').html('Απενεργοποίηση Εγγραφής');

	$('#CNFRESTTABLES_PUP_name').val(CNFRESTTABLES_ARRAY[CNFRESTTABLES_ARRAY_POS][1]);
	CNFRESTTABLES_POSTS_ARRAY_BuildSELECT(CNFRESTTABLES_ARRAY[CNFRESTTABLES_ARRAY_POS][5]);
	$('#CNFRESTTABLES_PUP_AlterNum').val(CNFRESTTABLES_ARRAY[CNFRESTTABLES_ARRAY_POS][7]);
	$('#CNFRESTTABLES_PopUpWindow').show();
	$('#CNFRESTTABLES_PUP_OkBtn').unbind("click").click(function(event){ CNFRESTTABLES_ARRAY_SaveDeletedRecordToDatabase();  $("#CNFRESTTABLES_PopUpWindow").hide();});
}


function CNFRESTTABLES_ARRAY_SaveDeletedRecordToDatabase(){
	var myPostArr= new Array();	
	myPostArr[0] = CNFRESTTABLES_ARRAY_ID;
	myPostArr[1] = validatefix( $('#CNFRESTTABLES_PUP_name').val() );
	myPostArr[2] = validatefixNum( $('#CNFRESTTABLES_PUP_name2').val() );
	myPostArr[3] = validatefixNum( $('#CNFRESTTABLES_PUP_posts').val() );
	myPostArr[4] = validatefixNum( $('#CNFRESTTABLES_PUP_AlterNum').val() );
	
	$.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"922_30",jDataArr:myPostArr},
        success:function(data){
        	CNFRESTTABLES_ARRAY_getJSON();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


