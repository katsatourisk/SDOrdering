//Copyright Droggitis IT Systems
var POSNEWNOTBLACC_ARRAY = new Array();
var POSNEWNOTBLACC_ARRAY_POS ='-1';
var POSNEWNOTBLACC_PRINTERS_ARRAY = new Array();


$(document).ready(function(){
	//alert('YO!');

	
	$('#POSNEWNOTBLACC_PUP_TopCloseID').unbind("click").click(function(event) {
		   $('#pos_newnotblacc').hide();
		});
	$('#POSNEWNOTBLACC_PUP_CancelBtn').unbind("click").click(function(event) {
	   	$('#pos_newnotblacc').hide();
		});	
	
	
	$('#POSNEWNOTBLACC_PUP_OkBtn').dblclick(false);
	$('#POSNEWNOTBLACC_PUP_OkBtn').unbind("click").click(function(event) {
		    POSNEWNOTBLACC_ARRAY_OKBtn();
		});	
	
	
	//$('#POSNEWNOTBLACC_PUP_title').unbind("keyboard").keyboard({ layout : 'Text' });
	$('#POSNEWNOTBLACC_PUP_title').unbind("keyboard").keyboard();


});



function POSNEWNOTBLACC_init(){
	$('#POSNEWNOTBLACC_PopUpWindow').show();
	$('#POSNEWNOTBLACC_PUP_title').html('');
	/*
	  $.when(POSNEWNOTBLACC_PRINTERS_ARRAY_getJSON()).done(function(){
		  POSNEWNOTBLACC_ARRAY_getJSON();
	   });  
	   */
}






function  POSNEWNOTBLACC_ARRAY_OKBtn(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#POSNEWNOTBLACC_PUP_title').val() );
	if((myPostArr[1]).length >2 ){
		$.ajax({
	        type:'POST',
	        url:'jdatain.php',
	        dataType: "json",
	        data:{param:"001_72",jDataArr:myPostArr},
	        success:function(data){
	        	//POSNEWNOTBLACC_ARRAY_getJSON();
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	    });
		
		$('#pos_newnotblacc').hide();
		 SALES1_ARRAY_getJSON();
	}else{
		alert('No Account Name!');
	}
	

}



