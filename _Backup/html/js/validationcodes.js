//Copyright Droggitis IT Systems


var VALID_SN = '00000000';
var VALID_ITCATS = '0';
var VALID_ITEMS ='0';
var VALID_CLIENT='NONE';
var VALID_LASTDT = '20150101';
var VALID_DTTM = '2015-01-01 00:00:00';
var VALID_VERSION = '2015-01-01';
var VALID_CODE1 = '0000';

$(document).ready(function(){
	/*
	var VALID_ITEMS_currentHumanLocalDate = getCurrentLocalHumanDate();
	
	$('#VALID_ITEMSBtnSearch').unbind("click").click(function(event) {		   VALID_ITEMS_ARRAY_getAjax();		});
	$('#VALID_ITEMSBtnRefresh').unbind("click").click(function(event) { 		  VALID_ITEMS_Initial_getAjax(); VALID_ITEMS_ARRAY_getAjax();			});
	$('#VALID_ITEMSBtnAdd').unbind("click").click(function(event) {  		VALID_ITEMS_ARRAY_addBtn(); 		});		
	$('#VALID_ITEMSBtnDelete').unbind("click").click(function(event) {		VALID_ITEMS_ARRAY_DeleteBtn();	});
	$('#VALID_ITEMSBtnEdit').unbind("click").click(function(event){ VALID_ITEMS_ARRAY_EditBtn(); 	 });
	$('#VALID_ITEMSBtnCarbonCopy').unbind("click").click(function(event){   VALID_ITEMS_ARRAY_CarbonCopyBtn(); 	 });
	
	
	$('#VALID_ITEMS_PUP_PopupWindowCancelBox').unbind("click").click(function(event){  $("#VALID_ITEMS_PUP_PopUpWindow").hide(); VALID_ITEMS_Initial_getAjax();  });
	$('#VALID_ITEMS_PUP_PopUpWindowTopCloseID').unbind("click").click(function(event){  $("#VALID_ITEMS_PUP_PopUpWindow").hide(); VALID_ITEMS_Initial_getAjax();  });
	

	   VALID_ITEMS_Initial_getAjax();
	   VALID_ITEMS_ARRAY_getAjax();	
	   */
	
	
	   VALID_getAjax();
});


/*
 * echo "<xml1_Data  f0=\"$Val_Sn\"  f1=\"$Val_Dt\"  f2=\"$myItemCategs\"  f3=\"$myItems\"  f4=\"$myVersion\"  f5=\"$Val_Client\"    />\n";
 */



function VALID_getAjax(){

	return  $.ajax({
	    type: "POST",
	    data: {param:"0000"},
	    url: "validation_ajax.php",
	    dataType: "xml",
	    success: function(xml){
	    	VALID_ARRAY = [];
	        var my_ArrayLine1  = new Array();
	        $(xml).find('xml1_Data').each(function(){
	        	VALID_SN = $(this).attr("f0");
	        	VALID_DTTM = $(this).attr("f1");
	        	VALID_ITCATS = $(this).attr("f2");	
	        	VALID_ITEMS = $(this).attr("f3");	
	        	VALID_VERSION = $(this).attr("f4");
	        	VALID_CLIENT = $(this).attr("f5");	
	        	VALID_CODE1 = $(this).attr("f6");	
	        });
	        VALID_showPopup();
	  },
	  error: function() {
	    alert("An error occurred while processing XML file VALID_getAjax.");
	  }
	  });	
}


function VALID_showPopup(){
	
	$('#VALID_PUP_PopUpWindowTopTitle').html('Validation');
	$('#VALID_PUP_Serial').val(VALID_SN); 	
	$('#VALID_PUP_Cust').val(VALID_CLIENT); 
	$('#VALID_PUP_code1').val(VALID_CODE1); 
	$('#VALID_PUP_code2').val(''); 
	$("#VALID_PUP_PopUpWindow").show();
	$('#VALID_PUP_PopupWindowSubmitBox').unbind("click").click(function(event){ VALID_Save();  $("#VALID_PUP_PopUpWindow").hide();});
	
}






function VALID_Save(){
	 var sn = validatefix( $('#VALID_PUP_Serial').val() );	
	 var cust = validatefix( $('#VALID_PUP_Cust').val() );	
	 var code1 = validatefix( $('#VALID_PUP_code1').val() );	
	 var code2 = validatefix( $('#VALID_PUP_code2').val() );	
	
	 $.ajax({
		    type: "POST",
		    data: {param:'1010', sn:sn , cust:cust , code1:code1 , code2:code2  },
		    url: "validation_ajax.php",
		    success: function(msg){
		      //alert('Success!!!');
		    }
		 });

		// POSMAIN_RefreshPlan();
	 
	 
	
}





function validatefix(inUserInput){
	inUserInput = inUserInput + ' ';
	if(inUserInput==''){inUserInput=' ';} 
	var inStr = inUserInput.toString();
	inStr = $.trim(inStr);
	//inStr += ' ';
	// var cleanString = inStr.replace(/[\|&;\$%@"<>\(\)\+,]/g, "");
	var cleanString = inStr.replace(/[\|&;\$%"<>\(\)\+?=,]/g, " ");
	
	//alert ('pvalidatefix from->' + inUserInput + '    to->' + cleanString);
	return cleanString;	
}

