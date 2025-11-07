//Copyright Droggitis IT Systems
var POSNEWRCPTALL_ARRAY = new Array();
var POSNEWRCPTALL_ARRAY_POS ='-1';
var POSNEWRCPTALL_POSTS_ARRAY = new Array();

var POSNEWRCPTALL_PSWD ='12341234';

$(document).ready(function(){
	//alert('YO!');
	
	
	$('#POSNEWRCPTALL_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#pos_newreceiptall').hide();
		});
	$('#POSNEWRCPTALL_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#pos_newreceiptall').hide();
		});	
	
	
	$('#POSNEWRCPTALL_PUP_OkBtn').dblclick(false);
	$('#POSNEWRCPTALL_PUP_OkBtn').unbind("click").click(function(event) {
		POSNEWRCPTALL_ARRAY_OKBtn();
		$('#pos_newreceiptall').hide();
		});	

});



function POSNEWRCPTALL_init(){
	POSNEWRCPTALL_POSTS_ARRAY_getJSON();
	$('#POSNEWRCPTALL_PopUpWindow').show();
	/*
	  $.when(POSNEWRCPTALL_POSTS_ARRAY_getJSON()).done(function(){
		  POSNEWRCPTALL_ARRAY_getJSON();
	   });  
	   */
}






function POSNEWRCPTALL_ARRAY_getJSON(){
	
}






function POSNEWRCPTALL_POSTS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_81",jDataArr:{}},
        success:function(data){
        POSNEWRCPTALL_POSTS_ARRAY =[];
        POSNEWRCPTALL_POSTS_ARRAY = data[0];
        POSNEWRCPTALL_PSWD = data[1];
        POSNEWRCPTALL_POSTS_ARRAY_BuildPOPUPSELECT(-1);
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function POSNEWRCPTALL_POSTS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="POSNEWRCPTALL_PUP_post">';
	myHtml +='<option value="%">Όλα τα Πόστα</option>';
	for (var i=0; i< POSNEWRCPTALL_POSTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+POSNEWRCPTALL_POSTS_ARRAY[i][0]+'">'+POSNEWRCPTALL_POSTS_ARRAY[i][1]+'</option>';
		if(POSNEWRCPTALL_POSTS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+POSNEWRCPTALL_POSTS_ARRAY[i][0]+'" SELECTED>'+POSNEWRCPTALL_POSTS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('POSNEWRCPTALL_PUP_postBox').innerHTML = myHtml;
  //	$( "#POSNEWRCPTALL_PUP_post" ).selectmenu();

	//$('#POSNEWRCPTALL_PUP_parseires').width(160);
	//$('#POSNEWRCPTALL_PUP_parseires').css({'width': 160});
	
}



function  POSNEWRCPTALL_ARRAY_OKBtn(){
	var typedpasscode = validatefix( $('#POSNEWRCPTALL_PUP_passcode').val() );
	if(POSNEWRCPTALL_PSWD=='NONE'){
		typedpasscode = 'NONE';
	}
	var accIds = [];
	if(typedpasscode!=POSNEWRCPTALL_PSWD ){
		alert('Λάθος κωδικός');
	}else{
		var myPostArr= new Array();	
		myPostArr[0] = '-1';
		myPostArr[1] =    $('#POSNEWRCPTALL_PUP_post').val();
		myPostArr[2] = [];
		
		return  $.ajax({
	        type:'POST',
	        url:'jdatain.php',
	        dataType: "json",
	        data:{param:"001_22_InsideTables",jDataArr:myPostArr},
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




