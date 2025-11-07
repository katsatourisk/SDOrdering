//Copyright Droggitis IT Systems
var POSNEWPAYALL_ARRAY = new Array();
var POSNEWPAYALL_ARRAY_POS ='-1';
var POSNEWPAYALL_POSTS_ARRAY = new Array();
var POSNEWPAYALL_PSWD = '12341234';

$(document).ready(function(){
	//alert('YO!');
	
	
	$('#POSNEWPAYALL_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#pos_newpayall').hide();
		});
	$('#POSNEWPAYALL_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#pos_newpayall').hide();
		});	
	
	
	$('#POSNEWPAYALL_PUP_OkBtn').dblclick(false);
	$('#POSNEWPAYALL_PUP_OkBtn').unbind("click").click(function(event) {
		POSNEWPAYALL_ARRAY_OKBtn();
		$('#pos_newpayall').hide();
		});	

});


function POSNEWPAYALL_init(){
	POSNEWPAYALL_POSTS_ARRAY_getJSON();
	$('#POSNEWPAYALL_PopUpWindow').show();
	/*
	  $.when(POSNEWPAYALL_POSTS_ARRAY_getJSON()).done(function(){
		  POSNEWPAYALL_ARRAY_getJSON();
	   });  
	   */
}






function POSNEWPAYALL_ARRAY_getJSON(){
	
}






function POSNEWPAYALL_POSTS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_81",jDataArr:{}},
        success:function(data){
        POSNEWPAYALL_POSTS_ARRAY =[];
        POSNEWPAYALL_POSTS_ARRAY = data[0];
        POSNEWPAYALL_PSWD = data[1];
        POSNEWPAYALL_POSTS_ARRAY_BuildPOPUPSELECT(-1);
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function POSNEWPAYALL_POSTS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="POSNEWPAYALL_PUP_post">';
	myHtml +='<option value="%">Όλα τα Πόστα</option>';
	for (var i=0; i< POSNEWPAYALL_POSTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+POSNEWPAYALL_POSTS_ARRAY[i][0]+'">'+POSNEWPAYALL_POSTS_ARRAY[i][1]+'</option>';
		if(POSNEWPAYALL_POSTS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+POSNEWPAYALL_POSTS_ARRAY[i][0]+'" SELECTED>'+POSNEWPAYALL_POSTS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('POSNEWPAYALL_PUP_postBox').innerHTML = myHtml;
	//$( "#POSNEWPAYALL_PUP_post" ).selectmenu();

	//$('#POSNEWPAYALL_PUP_parseires').width(160);
	//$('#POSNEWPAYALL_PUP_parseires').css({'width': 160});
	
}



function  POSNEWPAYALL_ARRAY_OKBtn(){
	var typedpasscode = validatefix( $('#POSNEWPAYALL_PUP_passcode').val() );
	if(POSNEWPAYALL_PSWD=='NONE'){
		typedpasscode = 'NONE';
	}
	var accIds = [];
	if(typedpasscode!=POSNEWPAYALL_PSWD){
		alert('Λάθος κωδικός');
	}else{
		var myPostArr= new Array();	
		myPostArr[0] = '-1';
		myPostArr[1] =    $('#POSNEWPAYALL_PUP_post').val();
		
		return  $.ajax({
	        type:'POST',
	        url:'jdatain.php',
	        dataType: "json",
	        data:{param:"001_32_InsideTables",jDataArr:myPostArr},
	        success:function(data){
	        		//NOTHING!!!!!
	        	SALES1_ARRAY_getJSON();
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	    });

	}	
}




