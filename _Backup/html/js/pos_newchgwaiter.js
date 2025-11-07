//Copyright Droggitis IT Systems
var POSNEWCHWTR_ARRAY = new Array();
var POSNEWCHWTR_ARRAY_POS ='-1';
var POSNEWCHWTR_WAITERS_ARRAY = new Array();


$(document).ready(function(){
	//alert('YO!');
	
	
	$('#POSNEWCHWTR_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#pos_newchgwaiter').hide();
		});
	$('#POSNEWCHWTR_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#pos_newchgwaiter').hide();
		});	
	
	$('#POSNEWCHWTR_PUP_OkBtn').unbind("click").click(function(event) {
		POSNEWCHWTR_ARRAY_OKBtn();
		$('#pos_newchgwaiter').hide();
		});	

});


function POSNEWCHWTR_init(){
	POSNEWCHWTR_WAITERS_ARRAY_getJSON();
	$('#POSNEWCHWTR_PopUpWindow').show();
	/*
	  $.when(POSNEWCHWTR_WAITERS_ARRAY_getJSON()).done(function(){
		  POSNEWCHWTR_ARRAY_getJSON();
	   });  
	   */
}






function POSNEWCHWTR_ARRAY_getJSON(){
	
}






function POSNEWCHWTR_WAITERS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_30",jDataArr:{}},
        success:function(data){
        POSNEWCHWTR_WAITERS_ARRAY =[];
        POSNEWCHWTR_WAITERS_ARRAY = data;
        POSNEWCHWTR_WAITERS_ARRAY_BuildPOPUPSELECT(   SALES1_ARRAY[1][SALES1_ARRAY_POS][10]   );
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function POSNEWCHWTR_WAITERS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="POSNEWCHWTR_PUP_post">';
	//myHtml +='<option value="%">Όλα τα Πόστα</option>';
	for (var i=0; i< POSNEWCHWTR_WAITERS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+POSNEWCHWTR_WAITERS_ARRAY[i][0]+'">'+POSNEWCHWTR_WAITERS_ARRAY[i][1]+'</option>';
		if(POSNEWCHWTR_WAITERS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+POSNEWCHWTR_WAITERS_ARRAY[i][0]+'" SELECTED>'+POSNEWCHWTR_WAITERS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('POSNEWCHWTR_PUP_postBox').innerHTML = myHtml;
	$( "#POSNEWCHWTR_PUP_post" ).selectmenu();

	//$('#POSNEWCHWTR_PUP_parseires').width(160);
	//$('#POSNEWCHWTR_PUP_parseires').css({'width': 160});
	
}




function  POSNEWCHWTR_ARRAY_OKBtn(){

		var myPostArr= new Array();	
		myPostArr[0] = '-1';
		myPostArr[1] =    $('#POSNEWCHWTR_PUP_post').val();
		myPostArr[2] =    SALES1_ARRAY[1][SALES1_ARRAY_POS][5];
		return  $.ajax({
	        type:'POST',
	        url:'jdatain.php',
	        dataType: "json",
	        data:{param:"001_70",jDataArr:myPostArr},
	        success:function(data){
	        		//NOTHING!!!!!
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	    });
	
}




