//Copyright Droggitis IT Systems
var POSNEWMSG_ARRAY = new Array();
var POSNEWMSG_ARRAY_POS ='-1';
var POSNEWMSG_PRINTERS_ARRAY = new Array();


$(document).ready(function(){
	//alert('YO!');

	$('#POSNEWMSG_PUP_title').val(''); 
	 $('#POSNEWMSG_PUP_notes').val('');
	$('#POSNEWMSG_PUP_TopCloseID').unbind("click").click(function(event) {
		$('#pos_newmsg').hide();
		});
	$('#POSNEWMSG_PUP_CancelBtn').unbind("click").click(function(event) {
		$('#pos_newmsg').hide();
		});	
	
	$('#POSNEWMSG_PUP_OkBtn').dblclick(false);
	$('#POSNEWMSG_PUP_OkBtn').unbind("click").click(function(event) {
		//$('#POSNEWMSG_PUP_OkBtn').unbind("click");
		POSNEWMSG_ARRAY_OKBtn();
		});	

});





function POSNEWMSG_init(){
	POSNEWMSG_PRINTERS_ARRAY_getJSON();
	$('#POSNEWMSG_PUP_title').val(''); 
	 $('#POSNEWMSG_PUP_notes').val('');
	$('#POSNEWMSG_PopUpWindow').show();
	/*
	  $.when(POSNEWMSG_PRINTERS_ARRAY_getJSON()).done(function(){
		  POSNEWMSG_ARRAY_getJSON();
	   });  
	  */
}


function POSNEWMSG_ARRAY_getJSON(){
	
}



function POSNEWMSG_PRINTERS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"910_00",jDataArr:{}},
        success:function(data){
        POSNEWMSG_PRINTERS_ARRAY =[];
        POSNEWMSG_PRINTERS_ARRAY = data;
        POSNEWMSG_PRINTERS_ARRAY_BuildPOPUPSELECT(-1);
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function POSNEWMSG_PRINTERS_ARRAY_BuildPOPUPSELECT(inVal){
	var myHtml = '<SELECT id="POSNEWMSG_PUP_destPr">';
	myHtml +='<option value="%">ALL PRINTERS</option>';
	for (var i=0; i< POSNEWMSG_PRINTERS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+POSNEWMSG_PRINTERS_ARRAY[i][0]+'">'+POSNEWMSG_PRINTERS_ARRAY[i][1]+'</option>';
		if(POSNEWMSG_PRINTERS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+POSNEWMSG_PRINTERS_ARRAY[i][0]+'" SELECTED>'+POSNEWMSG_PRINTERS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('POSNEWMSG_PUP_destPrBox').innerHTML = myHtml;
	//$( "#POSNEWMSG_PUP_destPr" ).selectmenu();

	$('#POSNEWMSG_PUP_title').val(''); 
	 $('#POSNEWMSG_PUP_notes').val('');

	
	//$('#POSNEWMSG_PUP_parseires').width(160);
	//$('#POSNEWMSG_PUP_parseires').css({'width': 160});
	
}




function  POSNEWMSG_ARRAY_OKBtn(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = validatefix( $('#POSNEWMSG_PUP_title').val() );
	myPostArr[2] = validatefix( $('#POSNEWMSG_PUP_notes').val() );
	myPostArr[3] =  $('#POSNEWMSG_PUP_destPr').val() ;
	myPostArr[4] =  $('#SALES1_posts').val() ;
	
	var MsgIsOK = checkIfMsgisOK(myPostArr);
	
	if(MsgIsOK==1){
		$.ajax({
	        type:'POST',
	        url:'jdatain.php',
	        dataType: "json",
	        data:{param:"001_60",jDataArr:myPostArr},
	        success:function(data){
	        	$('#POSNEWMSG_PUP_title').val(''); 
	       	    $('#POSNEWMSG_PUP_notes').val('');
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	    });
		
		$('#pos_newmsg').hide();
	
	}//end if
}






