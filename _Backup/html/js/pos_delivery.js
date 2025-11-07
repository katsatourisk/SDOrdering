//Copyright Droggitis IT Systems



var POSDLVR_PASSED_ACCID = '-1';
//var POSNEW_PASSED_ACCNAME = '..';
var POSDLVR_PASSED_TBLID = '-1';


var POSNEW_PASSED_CUSTOMERID = '1';
var POSNEW_PASSED_CUSTOMERNAME = 'ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ';


var POSDLVR_ARRAY = [];
var POSDLVR_ARRAY_POS ='-1';
var POSDLVR_ARRAY_SELID ='-1';

var POSDLVR_ARRAY_currTOTAL='0';



var POSDLVR_WAITERS_ARRAY = [];
POSDLVR_WAITERS_ARRAY[0] = [];
POSDLVR_WAITERS_ARRAY[0][1] = '0';
POSDLVR_WAITERS_ARRAY[0][1] ='ΝΟΝΕ';
var POSDLVR_WAITERS_ARRAY_POS =0;


var POSDLVR_GROUPS_ARRAY = [];
var POSDLVR_CATS_ARRAY = [];
var POSDLVR_ITEMS_ARRAY = [];
//var POSDLVR_EXTRAS_ARRAY = [];

var POSDLVR_PRICELISTS_ARRAY = [];
var POSDLVR_SRVORDER_ARRAY = [];


var POSDLVR_GROUPS_ARRAY_POS ='-1';
var POSDLVR_CATS_ARRAY_POS ='-1';
var POSDLVR_ITEMS_ARRAY_POS ='-1';
//var POSDLVR_EXTRAS_ARRAY_POS ='-1';
var POSDLVR_PRICELISTS_ARRAY_POS ='0';
var POSDLVR_SRVORDER_ARRAY_POS ='-1';



var POSDLVR_PARGROUPS_ARRAY =[];
var POSDLVR_PARGROUPS_ARRAY_POS = '0';
var POSDLVR_PARGROUPS_ARRAY_ID = '0';



var POSDLVR_UserTypedNotes = '';

var POSDLVR_isFututeDttm = '0';
var POSDLVR_FututeDttm = '0';
var POSDLVR_PickeByCustomer = '0';


var POSDLVR_CARDS_ARRAY = [];
var POSDLVR_CARDS_ARRAY_POS ='-1';


var POSDLVR_PAYMENTS_ARRAY = [];
var POSDLVR_PAYMENTS_ARRAY_POS = 0;
var POSDLVR_TOTAL=0;
var POSDLVR_METRHTA = 0;



$(document).ready(function(){
	
	
	
	
	
	
	$("#POSDLVR_ChosenCustomerName").html(POSNEW_PASSED_CUSTOMERNAME);
	
	
	
	
	$('#POSDLVR_BtnSelectParGroup').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		POSDLVR_PARGROUPS_ARRAY_BuildGrid();
		 
	});
	
	
	
	
	
	$('#POSDLVR_CancelBtn').unbind("click").click(function(event) {
		
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		
		  ISDELIVERY_EXTRAORDER ='0'; 
		  POSNEW_PASSED_CUSTOMERID = '1';
		  POSNEW_PASSED_CUSTOMERNAME = 'ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ';
		  $("#POSDLVR_ChosenCustomerName").html(POSNEW_PASSED_CUSTOMERNAME);

		  POSDLVR_ARRAY_ZERO_Init();
		  POSDLVR_PAYMENTS_ARRAY_Init();
		  POSDLVR_ARRAY_CalculateTotal();
		  POSDLVR_PAYMENTS_ARRAY_getPosoMetrita();
		 // POSDLVR_PAYMENTS_ARRAY_BuildGrid();
		  //POSDLVR_ARRAY_BuildGrid();

		$("#pos_delivery").hide(); 
		SALES2_Init()
		});
		
	
	
	
	$('#POSDLVR_OkBtn').dblclick(false);
	$('#POSDLVR_OkBtn').unbind("click").click(function(event) {
		
		  var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		
		
		  $.when(POSDLVR_ARRAY_OkBtnGoJSON()).done(function(){
			  POSDLVR_ARRAY_ZERO_Init(); 
			  $("#pos_delivery").hide(); 
			  ISDELIVERY_EXTRAORDER ='0'; 
		
				POSDLVR_ARRAY_ZERO_Init();
				POSDLVR_PAYMENTS_ARRAY_Init();
				 POSDLVR_ARRAY_CalculateTotal();
				 POSDLVR_PAYMENTS_ARRAY_getPosoMetrita();
			  SALES2_Init();
			    ISDELIVERY_EXTRAORDER ='0';
				POSNEW_PASSED_CUSTOMERID = '1';
				POSNEW_PASSED_CUSTOMERNAME = 'ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ';
				$("#POSDLVR_ChosenCustomerName").html(POSNEW_PASSED_CUSTOMERNAME);

		   }); 
	});
	

	

	$('#POSDLVR_BtnPayCard').unbind("click").click(function(event) {
		POSDLVR_BtnPayCardBtn();
		});
	
	
	
	$('#POSDLVR_PUP_inputval').unbind("keyboard").keyboard({ layout : 'num' });
	$('#POSDLVR_PUP_QTYqtyval').unbind("keyboard").keyboard({ layout : 'num' });
	$('#POSDLVR_PUP_QTYitemval').unbind("keyboard").keyboard({ layout : 'num' });
	$('#POSDLVR_PUP_QTYtotalval').unbind("keyboard").keyboard({ layout : 'num' });
	$('#POSDLVR_PUPPAYCARD_Ammount').unbind("keyboard").keyboard({ layout : 'num' });
	$('#POSDLVR_PUPPAYCARD_Tips').unbind("keyboard").keyboard({ layout : 'num' });	
	
	

	$('#POSDLVR_BtnCustomerBottom').unbind("click").click(function(event) {
		
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		  RSYSTEM_REQUEST = "POSSALES2_SELECTCUSTOMER_ForDeliveryFromPosDelivery";
		  POSDLVR_UserTypedNotes = '';
	      tab300();
	});
	
	
	POSNEW_PASSED_CUSTOMERID = '1';
	POSNEW_PASSED_CUSTOMERNAME = 'ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ';
	$("#POSDLVR_ChosenCustomerName").html(POSNEW_PASSED_CUSTOMERNAME);
	

	
});


function POSDLVR_Init(){
	//alert('pos delivery init!');
	
	POSDLVR_ARRAY_ZERO_Init();
	POSDLVR_PAYMENTS_ARRAY_Init();

	$("#POSDLVR_ChosenCustomerName").html(POSNEW_PASSED_CUSTOMERNAME);
	
	JOBNAME='Νέα Παραγγελία';  
	$('#JobName').html(JOBNAME);
	
	 POSDLVR_ARRAY_ZERO_Init();
	 $.when(POSDLVR_PARGROUPS_ARRAY_getJSON()).done(function(){
	  $.when(POSDLVR_CARDS_ARRAY_getJSON()).done(function(){
		  $.when(POSDLVR_PRICELISTS_ARRAY_getJSON()).done(function(){
			  $.when(POSDLVR_WAITERS_ARRAY_getJSON()).done(function(){
				  $.when(POSDLVR_GROUPS_ARRAY_getJSON()).done(function(){
					  $.when(POSDLVR_CATS_ARRAY_getJSON()).done(function(){
						  $.when(POSDLVR_ITEMS_ARRAY_getJSON()).done(function(){
							  		
							  

								$('#POSDLVR_BtnExtras').unbind("click").click(function(event) {
									 var CurrClickTimeStamp = new Date().getTime();
									  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
									  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
	
									var POSDLVR_ARRAY_LinesLength = POSDLVR_ARRAY[7].length;
									if(POSDLVR_ARRAY_LinesLength>0){
										$("#MenuContainer").hide();
										//$('#pos_new').hide();
										RSYSTEM_REQUEST = 'GET_REMARK_FOR_DELIVERY';
										POSNEWREMARKS_Init();
										$('#pos_newremarks').show();
									}
									});
								
								
								$('#POSDLVR_BtnQtyPlus').unbind("click").click(function(event) {
									POSDLVR_ARRAY_QtyAdd();   
								});
								
								$('#POSDLVR_BtnQtyMinus').unbind("click").click(function(event) {
									POSDLVR_ARRAY_QtyMinus();   
								});
								
								$('#POSDLVR_BtnTrash').unbind("click").click(function(event) {
								//	alert('yo!');
									POSDLVR_ARRAY_BtnTrash();
								});
								
								$('#POSDLVR_BtnChangePrice').unbind("click").click(function(event) {
									 var CurrClickTimeStamp = new Date().getTime();
									  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
									  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
									POSDLVR_BtnChangeItemLinePrice();
								});

								$('#POSDLVR_BtnChangeQtyPrice').unbind("click").click(function(event) {
									 var CurrClickTimeStamp = new Date().getTime();
									  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
									  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
									POSDLVR_BtnChangeItemLineQtyPrice();
								});
								
								$('#POSDLVR_BtnChangeOrder').unbind("click").click(function(event) {
									 var CurrClickTimeStamp = new Date().getTime();
									  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
									  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
									POSDLVR_SRVORDER_ARRAY_BuildGrid();
								});
								
								$('#POSDLVR_BtnPriceList').unbind("click").click(function(event) {
									POSDLVR_PRICELISTS_ARRAY_BuildGrid();
								});
								
							  
								$('#POSDLVR_BtnOrderNotesBottom').unbind("click").click(function(event) {
									 var CurrClickTimeStamp = new Date().getTime();
									  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
									  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
									POSDLVR_BtnOrderNotesBottom();
								});
								
								
								$('#POSDLVR_BtnLastCustomerOrder').unbind("click").click(function(event) {
									 var CurrClickTimeStamp = new Date().getTime();
									  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
									  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
									POSDLVR_BtnLastCustomerOrder();
								});
								
								

									$('#POSDLVR_BtnClockBottom').show();
									$('#POSDLVR_BtnPickedByWhom').show();
									$('#POSDLVR_PUP_FURUTEDATE_inputval').unbind('datepicker').datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
									$('#POSDLVR_PUP_FURUTETIME_inputval').unbind('timepicker').timepicker();
									
									$('#POSDLVR_BtnClockBottom').unbind("click").click(function(event) {
										 var CurrClickTimeStamp = new Date().getTime();
										  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
										  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
									   	POSDLVR_BtnClockBottom();
									});
									
									$('#POSDLVR_BtnPickedByWhom').unbind("click").click(function(event) {
										 var CurrClickTimeStamp = new Date().getTime();
										  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
										  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
										 POSDLVR_BtnPickedByWhom();
									});

								
					
							  POSDLVR_ARRAY_BuildGrid();
							
								 if(ISDELIVERY_EXTRAORDER=="0"){
									 RSYSTEM_REQUEST = "POSSALES2_SELECTCUSTOMER_ForDeliveryFromPosDelivery";
										tab300();
								 }
								
  
						   }); 
					   }); 
				   });  
			   });  
		   });  
	   });  
	 });  
	  
	  POSDLVR_UserTypedNotes = '';
	  

		
}





function POSDLVR_SRVORDER_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_10",jDataArr:{}},
        success:function(data){
        	POSDLVR_WAITERS_ARRAY =[];
        POSDLVR_SRVORDER_ARRAY = data;
        // POSDLVR_SRVORDER_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function POSDLVR_SRVORDER_ARRAY_BuildGrid(){
	var DivHtml = '';
	var currArrayLenght = POSDLVR_SRVORDER_ARRAY.length;
	if(currArrayLenght>0){POSDLVR_SRVORDER_ARRAY_POS=1;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="BottomSelectionContainerBlock" id="POSDLVR_SRVORDER_Btn'+n+'"   onClick="POSDLVR_SRVORDER_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+POSDLVR_SRVORDER_ARRAY[n][1]+'</a></div>';
	}	
	$('#POSDLVR_PUP_BottomSELECTWindow').html(DivHtml);
	
	var newDivHeight = (currArrayLenght+1)*50+10 + 'px';
	$('#POSDLVR_PUP_BottomSELECTWindow').css("height",newDivHeight);
	$('#POSDLVR_PUP_BottomSELECTWindow').toggle() 
}



function  POSDLVR_SRVORDER_ARRAY_SetSelectedGridPos(inVal){
	
	
	
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	//alert('Yo! '+ inValStr);
	
	
	POSDLVR_SRVORDER_ARRAY_POS = inValint;
	POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][6] = POSDLVR_SRVORDER_ARRAY[POSDLVR_SRVORDER_ARRAY_POS][0];
	POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][7] = POSDLVR_SRVORDER_ARRAY[POSDLVR_SRVORDER_ARRAY_POS][1];
	
	
	// If OLA MAZI OR  OPOS VGAINOYN
	if(inValint>3){
		
		var currOLArrayLenght = POSDLVR_ARRAY[7].length;
		for (var n=0; n< currOLArrayLenght; n++) {
			POSDLVR_ARRAY[7][n][6] = POSDLVR_SRVORDER_ARRAY[POSDLVR_SRVORDER_ARRAY_POS][0];
			POSDLVR_ARRAY[7][n][7] = POSDLVR_SRVORDER_ARRAY[POSDLVR_SRVORDER_ARRAY_POS][1];
		}	
	}
	
	$('#POSDLVR_PUP_BottomSELECTWindow').toggle() 
}







function POSDLVR_PRICELISTS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;
	myPostArr[2] = POSNEW_PASSED_ACCNAME;
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_20",jDataArr:myPostArr},
        success:function(data){
        POSDLVR_PRICELISTS_ARRAY =[];
        POSDLVR_PRICELISTS_ARRAY = data;
        POSDLVR_PRICELISTS_ARRAY_POS = 0; 
        
        //POSDLVR_PRICELISTS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}





function POSDLVR_PRICELISTS_ARRAY_BuildGrid(){
	var DivHtml = '';
	var currArrayLenght = POSDLVR_PRICELISTS_ARRAY.length;
	if(currArrayLenght>0){POSDLVR_PRICELISTS_ARRAY_POS=0;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="BottomSelectionContainerBlock" id="POSDLVR_PRICELISTS_Btn'+n+'"   onClick="POSDLVR_PRICELISTS_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+POSDLVR_PRICELISTS_ARRAY[n][1]+'</a></div>';
	}	
	$('#POSDLVR_PUP_BottomSELECTWindow').html(DivHtml);
	
	var newDivHeight = (currArrayLenght+1)*50+10 + 'px';
	$('#POSDLVR_PUP_BottomSELECTWindow').css("height",newDivHeight);
	$('#POSDLVR_PUP_BottomSELECTWindow').toggle() ;
}





function  POSDLVR_PRICELISTS_ARRAY_SetSelectedGridPos(inVal){
	//alert('POSDLVR_PRICELISTS_ARRAY_SetSelectedGridPos    '+inVal);
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	POSDLVR_PRICELISTS_ARRAY_POS = inValint;
	//if there are orderlines in the order 
	if(POSDLVR_ARRAY_POS>=0){
		POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][8] = POSDLVR_PRICELISTS_ARRAY[POSDLVR_PRICELISTS_ARRAY_POS][0];
	}
	$('#POSDLVR_PUP_BottomSELECTWindow').toggle() ;
	POSDLVR_ITEMS_ARRAY_getJSON();
}






function POSDLVR_WAITERS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_30",jDataArr:myPostArr},
        success:function(data){
        POSDLVR_WAITERS_ARRAY =[];
        POSDLVR_WAITERS_ARRAY = data;
        POSDLVR_WAITERS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}


function POSDLVR_WAITERS_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#POSDLVR_TopDivWaiters').html(DivHtml);
	
	DivHtml = '';
	var currArrayLenght = POSDLVR_WAITERS_ARRAY.length;
	
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock50" id="POSDLVR_WAITERS_Btn'+n+'"   onClick="POSDLVR_WAITERS_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+POSDLVR_WAITERS_ARRAY[n][1]+'</a></div>';
	}	
	$('#POSDLVR_TopDivWaiters').html(DivHtml);
	if(currArrayLenght>0){  POSDLVR_WAITERS_ARRAY_SetSelectedGridPos(0) ; }
}



function POSDLVR_WAITERS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	POSDLVR_WAITERS_ARRAY_POS = inValint;
	var POSDLVR_WAITERS_JQBtn = '#POSDLVR_WAITERS_Btn'+ inValStr; 
	$('#POSDLVR_TopDivWaiters  .POSDivItemBlock50').removeClass("POSDivItemBlock50Selected");
	$(POSDLVR_WAITERS_JQBtn).addClass( "POSDivItemBlock50Selected" );
	
	POSDLVR_ARRAY[3] = POSDLVR_WAITERS_ARRAY[POSDLVR_WAITERS_ARRAY_POS][0];
	POSDLVR_ARRAY[4] = POSDLVR_WAITERS_ARRAY[POSDLVR_WAITERS_ARRAY_POS][1];
	
	 POSDLVR_PAYMENTS_ARRAY_getPosoMetrita();
     POSDLVR_PAYMENTS_ARRAY_BuildGrid();
	
}





function POSDLVR_GROUPS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_50",jDataArr:myPostArr},
        success:function(data){
         POSDLVR_GROUPS_ARRAY =[];
         POSDLVR_GROUPS_ARRAY = data;
         POSDLVR_GROUPS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}


function  POSDLVR_GROUPS_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#POSDLVR_TopDivGroups').html(DivHtml);
	
	DivHtml = '';
	var currArrayLenght =  POSDLVR_GROUPS_ARRAY.length;
	if(currArrayLenght>0){ POSDLVR_GROUPS_ARRAY_POS=1;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock" id="POSDLVR_GROUPS_'+n+'" onClick="POSDLVR_GROUPS_ARRAY_SetSelectedGridPos('+n+');" style="height:55px;border-color:#3399FF">';
		DivHtml += '<a>'+ POSDLVR_GROUPS_ARRAY[n][1]+'</a></div>';
	}	
	
	$('#POSDLVR_TopDivGroups').html(DivHtml);
}







function  POSDLVR_GROUPS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	 POSDLVR_GROUPS_ARRAY_POS = inValint;
	 POSDLVR_CATS_ARRAY_getJSON();
}




function POSDLVR_CATS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = POSDLVR_GROUPS_ARRAY[POSDLVR_GROUPS_ARRAY_POS][0];

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_52",jDataArr:myPostArr},
        success:function(data){
         POSDLVR_CATS_ARRAY =[];
         POSDLVR_CATS_ARRAY = data;
           var currArrayLenghtCats =  POSDLVR_CATS_ARRAY.length;
     	   if(currArrayLenghtCats>0){ POSDLVR_CATS_ARRAY_POS=0;}
         POSDLVR_CATS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}



function  POSDLVR_CATS_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#POSDLVR_TopDivCategs').html(DivHtml);
	
	DivHtml = '';
	var currArrayLenght =  POSDLVR_CATS_ARRAY.length;
	if(currArrayLenght>0){ POSDLVR_CATS_ARRAY_POS=0;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock" id="POSDLVR_CATS_'+n+'"  onClick="POSDLVR_CATS_ARRAY_SetSelectedGridPos('+n+');" style="background-color:'+POSDLVR_CATS_ARRAY[n][2]+'">';
		DivHtml += '<a>'+ POSDLVR_CATS_ARRAY[n][1]+'</a></div>';
	}	
	$('#POSDLVR_TopDivCategs').html(DivHtml);
}



function  POSDLVR_CATS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	//if(inValint=''){inValint=0;}
	 POSDLVR_CATS_ARRAY_POS = inValint;
	 POSDLVR_ITEMS_ARRAY_getJSON();
}









function POSDLVR_ITEMS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = POSDLVR_CATS_ARRAY[POSDLVR_CATS_ARRAY_POS][0];
	myPostArr[2] = POSDLVR_PRICELISTS_ARRAY[POSDLVR_PRICELISTS_ARRAY_POS][0];
	
	//alert('Chosen Prlistid:'+POSDLVR_PRICELISTS_ARRAY[POSDLVR_PRICELISTS_ARRAY_POS][0]+'   Name:'+POSDLVR_PRICELISTS_ARRAY[POSDLVR_PRICELISTS_ARRAY_POS][1])
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_54",jDataArr:myPostArr},
        success:function(data){
         POSDLVR_ITEMS_ARRAY =[];
         POSDLVR_ITEMS_ARRAY = data;
         POSDLVR_ITEMS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}

/*     
 * POSDLVR_ITEMS_ARRAY
 *                                      0                1                                  2                                           3                                4                  5                6                          7
     $sql10 = "SELECT t1.id, t1.`name`, IFNULL(t1.btncolor,'#eeeeec'), t1.portions, t1.fk_serveorder, t2.price, t1.isforsale , t3.autoremarks ,
                                          8                                                                   9
                   t4.id AS mmId , t4.multsremarks AS  mmMultsRemarks   
            FROM items t1 LEFT JOIN itemprices t2 ON (t1.id=t2.fk_items AND t2.fk_pricelists='$PriceListId') LEFT JOIN itemcats t3 ON t1.fk_itemcats=t3.id  
                LEFT JOIN mm t4 ON t1.fk_mm=t4.id  
            WHERE t1.isactive=1 AND t1.fk_itemcats='$selCatId' AND t1.id>1 
            ORDER BY t1.reppr,t1.`name`;   ";
 */






function  POSDLVR_ITEMS_ARRAY_BuildGrid(){
	
	var DivHtml = '';
	$('#POSDLVR_ItemsDiv').html(DivHtml);
	
	var currItemPortions = 0;
	DivHtml = '';
	var currArrayLenght =  POSDLVR_ITEMS_ARRAY.length;
	if(currArrayLenght>0){ POSDLVR_ITEMS_ARRAY_POS=1;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock" id="POSDLVR_ITEMS_'+n+'"   onClick="POSDLVR_ITEMS_ARRAY_SetSelectedGridPos('+n+');"  style="background-color:'+POSDLVR_ITEMS_ARRAY[n][2]+'">';
		currItemPortions = parseInt(POSDLVR_ITEMS_ARRAY[n][3], 10);
		if(currItemPortions<5 && currItemPortions>0){
			DivHtml += '<a>'+ POSDLVR_ITEMS_ARRAY[n][1]+'</a><div class="POSDivItemBlockPortions" style="color:red;">'+POSDLVR_ITEMS_ARRAY[n][3]+'</div>';
		}else{
			DivHtml += '<a>'+ POSDLVR_ITEMS_ARRAY[n][1]+'</a><div class="POSDivItemBlockPortions">'+POSDLVR_ITEMS_ARRAY[n][3]+'</div>';
		}
		
		if(POSDLVR_ITEMS_ARRAY[n][6]=='0'){
			DivHtml += '<div class="POSDivItemBlockIsForSaleNo">.</div>';
		}
		
		DivHtml += '</div>';
		
	}	
	$('#POSDLVR_ItemsDiv').html(DivHtml);
	POSDLVR_ARRAY_POS = -1;
}





function  POSDLVR_ITEMS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	POSDLVR_ITEMS_ARRAY_POS = inValint;
	
	if(POSDLVR_ITEMS_ARRAY[POSDLVR_ITEMS_ARRAY_POS][6]=='1'){
	
	
	 var currOrderLine = [];
	 currOrderLine[0] =  '-1';
	 currOrderLine[1] =  POSDLVR_ITEMS_ARRAY[POSDLVR_ITEMS_ARRAY_POS][0];
	 currOrderLine[2] =  POSDLVR_ITEMS_ARRAY[POSDLVR_ITEMS_ARRAY_POS][1];
	 currOrderLine[3] =  '1';
	 currOrderLine[4] =  POSDLVR_ITEMS_ARRAY[POSDLVR_ITEMS_ARRAY_POS][5];
	 currOrderLine[5] =  '1';
	 currOrderLine[6] =  POSDLVR_ITEMS_ARRAY[POSDLVR_ITEMS_ARRAY_POS][4];	
	 currOrderLine[7] =  '';
	 var POSDLVR_SRVORDER_ARRAY_length = POSDLVR_SRVORDER_ARRAY.length;
		 for (var srvOrdIdx=0; srvOrdIdx< POSDLVR_SRVORDER_ARRAY_length; srvOrdIdx++) {
			 if(POSDLVR_SRVORDER_ARRAY[srvOrdIdx][0] == POSDLVR_ITEMS_ARRAY[POSDLVR_ITEMS_ARRAY_POS][4]){
				 currOrderLine[7] =POSDLVR_SRVORDER_ARRAY[srvOrdIdx][1];
				 break;
			 }
		 }
	 currOrderLine[8] =  POSDLVR_PRICELISTS_ARRAY[POSDLVR_PRICELISTS_ARRAY_POS][0];
	 currOrderLine[9] = POSDLVR_ITEMS_ARRAY[POSDLVR_ITEMS_ARRAY_POS][8];
	 currOrderLine[10] =  [];
	 currOrderLine[11] = POSDLVR_ITEMS_ARRAY[POSDLVR_ITEMS_ARRAY_POS][9];
	 
	 
	 POSDLVR_ARRAY[7].push(currOrderLine);
	 
	 var POSDLVR_ARRAY_LinesLength = POSDLVR_ARRAY[7].length;
	 POSDLVR_ARRAY_POS = POSDLVR_ARRAY_LinesLength-1;
	 POSDLVR_ARRAY_SetSelectedGridPos(POSDLVR_ARRAY_POS);
	 
	// alert('POSDLVR_ARRAY_LinesLength:'+POSDLVR_ARRAY_LinesLength+'    POSDLVR_ARRAY_POS: '+POSDLVR_ARRAY_POS);
		
	 POSDLVR_ARRAY_BuildGrid();
	 $('#POSDLVR_DivOrderlines').scrollTop(2000);
	 
	 if(POSDLVR_ITEMS_ARRAY[POSDLVR_ITEMS_ARRAY_POS][7]=='1'){
		 //Auto Open Remarks Screen
		 var POSDLVR_ARRAY_LinesLength = POSDLVR_ARRAY[7].length;
			if(POSDLVR_ARRAY_LinesLength>0){
				$("#MenuContainer").hide();
				//$('#pos_new').hide();
				$('#pos_newremarks').show();
				RSYSTEM_REQUEST = 'GET_REMARK_FOR_DELIVERY';
				POSNEWREMARKS_Init();
			}
		 
	 }
	 
	 
	}//end if for sale
}
















function POSDLVR_ARRAY_getJSON(){
	/*
	POSDLVR_ARRAY_POS = (-1);
	POSDLVR_DETAIL_ARRAY_ZERO_Init();
	POSDLVR_DETAIL_ARRAY_DisplayData();
	
	
	POSDLVR_ARRAY_POS = (-1);
	$('#POSDLVR_SelTblName').html('');
	$('#POSDLVR_SelTbltotal').html('0.00');
	$('#POSDLVR_SelTbltotalBeginTime').html('--:--');
	$('#POSDLVR_SelTbltotalBalance').html('0.00');
	$('#POSDLVR_SelTblAnalysis').html('');
	
	
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#POSDLVR_posts').val();
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_00",jDataArr:myPostArr},
        success:function(data){
        	POSDLVR_ARRAY =[];
        	POSDLVR_ARRAY = data;
        	POSDLVR_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
    
    */
}






function POSDLVR_ARRAY_BuildGrid(){

	   var DivHtml = '';

       DivHtml +='<div class="POSDivTable" >';
       
       
       /*
       DivHtml +='<div class="POSDivTabletr">';
       DivHtml +='<div class="GPOSDivTableth" >'+   (POSDLVR_ARRAY[2]).substr(11, 5)  +'</div>'; ;
       DivHtml +='<div class="GPOSDivTableth" > </div>';
       DivHtml +='<div class="GPOSDivTableth" >'+POSDLVR_ARRAY[4]+'</div>';
       DivHtml +='<div class="GPOSDivTableth"  style="min-width:60px;">Active</div>'; 
       DivHtml += '</div>';  //end tr
       */
       
       var POSDLVR_ARRAY_LinesLength = POSDLVR_ARRAY[7].length;
       for(var n=0;n<POSDLVR_ARRAY_LinesLength;n++){
    	   
            DivHtml +='<div id="POSDLVR_DivOrderlines_Line'+n+'"  class="POSDivTabletr"  onclick="POSDLVR_ARRAY_SetSelectedGridPos('+n+');">';
            DivHtml +='<div class="POSDivTabletd"  style="text-align:center;" >'+ ((POSDLVR_ARRAY[7][n][3]).toString()) +'</div>';
            DivHtml +='<div class="POSDivTabletd"  style="text-align:left;" >'+((POSDLVR_ARRAY[7][n][2]).toString()) +'</div>';
            DivHtml +='<div class="POSDivTabletd"  style="text-align:right;" >'+((POSDLVR_ARRAY[7][n][4]).toString()) +'</div>';
            DivHtml += '</div>';  //end tr
            
            
            var  currRemLinesArrSize =  POSDLVR_ARRAY[7][n][10].length;
                   
          //  if(currRemLinesArrSize>0){  alert(print_r( POSDLVR_ARRAY[7][n][10]));  }
            
            
            for(var rl=0;rl<currRemLinesArrSize;rl++){
	            DivHtml +='<div class="POSDivTabletr" >';
	            DivHtml +='<div class="POSDivTabletd"  style="text-align:center;" > </div>';
	            DivHtml +='<div class="POSDivTabletd"  style="text-align:left;" >'+((POSDLVR_ARRAY[7][n][10][rl][1]).toString()) +'</div>';
	            DivHtml +='<div class="POSDivTabletd"  style="text-align:right;" >'+((POSDLVR_ARRAY[7][n][10][rl][3]).toString()) +'</div>';
	            DivHtml += '</div>';  //end tr
            }//end for rl
              
        }//end for n
	     DivHtml += '</div>';  //end table
   
	   
	   
	   $('#POSDLVR_DivOrderlines').html(DivHtml);
	   POSDLVR_ARRAY_SetSelectedGridPos(POSDLVR_ARRAY_POS);

	  POSDLVR_ARRAY_CalculateTotal();
	  POSDLVR_PAYMENTS_ARRAY_getPosoMetrita();
	  POSDLVR_PAYMENTS_ARRAY_BuildGrid();
}





function POSDLVR_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	if(inValint>=0){
		inValStr = inVal.toString();
		POSDLVR_ARRAY_POS = inValint;
	
		var JQcurrSelTblDivId = '#POSDLVR_DivOrderlines_Line'+inValStr;
		$('#POSDLVR_DivOrderlines .POSDivTabletr').removeClass("POSDivTabletrSelected");
		$(JQcurrSelTblDivId).addClass('POSDivTabletrSelected');
		
	}
}







function POSDLVR_ARRAY_CalculateTotal(){
	var currTotal =0;
	
	//alert(print_r(POSDLVR_ARRAY[7]));
	
	var currOLsArrLenght = POSDLVR_ARRAY[7].length;
	for (var ol=0; ol< currOLsArrLenght; ol++) {
		currTotal += parseFloat(POSDLVR_ARRAY[7][ol][4] );
		var currREMLsArrLenght = POSDLVR_ARRAY[7][ol][10].length;
		for (var reml=0; reml< currREMLsArrLenght; reml++) {
			currTotal += parseFloat(POSDLVR_ARRAY[7][ol][10][reml][3] );
		}
	}
	currTotal = currTotal.toFixed(2);
	//alert(currTotal);
	
	$('#POSDLVR_TopDivTotalsNum').html(currTotal);
	POSDLVR_ARRAY_currTOTAL = currTotal;
	POSDLVR_TOTAL = currTotal; 
	POSDLVRPOPPAY_ARRAY_PASSED_Total = currTotal;
}










function POSDLVR_ARRAY_QtyAdd(){
	var currQty = POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][3];
	var newQty = parseFloat(currQty) +1;
	POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][3]=newQty.toString();

	 var currPrice = parseFloat(POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][4]).toFixed(2);
	 var newPrice = (parseFloat(newQty * currPrice/currQty)).toFixed(2);	 
	 POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][4]=newPrice.toString();

	 
	 
	 if(POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][11]=='1'){
		 var currREMLsArrLenght = POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10].length;
			for (var reml=0; reml< currREMLsArrLenght; reml++) {
				var currRLPrice = parseFloat( POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10][reml][3] );
				var newRLPrice = parseFloat(newQty * currRLPrice/currQty).toFixed(2);
				POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10][reml][3] = newRLPrice;
				POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10][reml][2] = newQty;
			}
	 }
	
	 
	POSDLVR_ARRAY_BuildGrid();
	 POSDLVR_PAYMENTS_ARRAY_Init();
	 POSDLVR_PAYMENTS_ARRAY_getPosoMetrita();
	 POSDLVR_PAYMENTS_ARRAY_BuildGrid();
}



function POSDLVR_ARRAY_QtyMinus(){
	var currQty = parseFloat(POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][3]);
	var newQty = parseFloat(currQty) -1;
	if(newQty<1){newQty=1;}
	POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][3]=newQty.toString();
	
	 var currPrice = parseFloat(POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][4]).toFixed(2);
	 var newPrice = (parseFloat(newQty * currPrice/currQty)).toFixed(2);
	 POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][4]=newPrice.toString();
	 
	 
	 if(POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][11]=='1'){
		 var currREMLsArrLenght = POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10].length;
			for (var reml=0; reml< currREMLsArrLenght; reml++) {
				var currRLPrice = parseFloat( POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10][reml][3] );
				var newRLPrice = parseFloat(newQty * currRLPrice/currQty).toFixed(2);
				POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10][reml][3] = newRLPrice;
				POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10][reml][2] = newQty;
			}
	 }
		
	POSDLVR_ARRAY_BuildGrid();
	 POSDLVR_PAYMENTS_ARRAY_Init();
	 POSDLVR_PAYMENTS_ARRAY_getPosoMetrita();
	 POSDLVR_PAYMENTS_ARRAY_BuildGrid();
}




function POSDLVR_ARRAY_BtnTrash(){
	POSDLVR_ARRAY[7].splice(POSDLVR_ARRAY_POS,1);
	
	 var POSDLVR_ARRAY_LinesLength = POSDLVR_ARRAY[7].length;
	 POSDLVR_ARRAY_POS = POSDLVR_ARRAY_LinesLength-1;
	 POSDLVR_ARRAY_SetSelectedGridPos(POSDLVR_ARRAY_POS);
	 
	POSDLVR_ARRAY_BuildGrid();
	 POSDLVR_PAYMENTS_ARRAY_Init();
	 POSDLVR_PAYMENTS_ARRAY_getPosoMetrita();
	 POSDLVR_PAYMENTS_ARRAY_BuildGrid();
	
}





function  POSDLVR_BtnChangeItemLinePrice(){
	$('#POSDLVR_PUP_TopTitle').html('Αλλαγή Αξίας Γραμμής');
	$('#POSDLVR_PUP_InputTitle').html('Νέα Αξίας Γραμμής');
	var currLinePrice = 0;
	currLinePrice = parseFloat(POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][4])
	var currREMLsArrLenght = POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10].length;
		for (var reml=0; reml< currREMLsArrLenght; reml++) {
			currLinePrice += parseFloat( POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10][reml][3] );
		}
	
	var currLinePriceSTR = currLinePrice.toFixed(2);
	$('#POSDLVR_PUP_inputval').val(currLinePriceSTR);


	$('#POSDLVR_PopUpWindow').show();;
	$('#POSDLVR_PUP_CancelBtn').unbind("click").click(function(event){ $("#POSDLVR_PopUpWindow").hide();;});
	$('#POSDLVR_PUP_TopCloseID').unbind("click").click(function(event){ $("#POSDLVR_PopUpWindow").hide();;});
	$('#POSDLVR_PUP_OkBtn').unbind("click").click(function(event){ POSDLVR_BtnChangeItemLinePrice_ToArray();  $("#POSDLVR_PopUpWindow").hide();;});
	
	POSDLVR_ARRAY_BuildGrid();
	 POSDLVR_PAYMENTS_ARRAY_Init();
	 POSDLVR_PAYMENTS_ARRAY_getPosoMetrita();
	 POSDLVR_PAYMENTS_ARRAY_BuildGrid();

}



function POSDLVR_BtnChangeItemLinePrice_ToArray(){
	var OkToGo =1;
	var typedVal = validatefixNum( $('#POSDLVR_PUP_inputval').val() );
	var typedValFloat = parseFloat(typedVal);
	if(typedValFloat<0){ OkToGo =0;   alert("Λάθος Τιμή");}
	if(CURRUSERLEVEL<3){ OkToGo =0;   alert("User Rights NotSet!");}
	if(OkToGo==1){
		 var typedPrice = typedValFloat.toFixed(2);
		 POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][4] = typedPrice;
		 var currREMLsArrLenght = POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10].length;
			for (var reml=0; reml< currREMLsArrLenght; reml++) {
				POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10][reml][3] = '0';
			}
			POSDLVR_ARRAY_BuildGrid();
			 POSDLVR_PAYMENTS_ARRAY_Init();
			 POSDLVR_PAYMENTS_ARRAY_getPosoMetrita();
			 POSDLVR_PAYMENTS_ARRAY_BuildGrid();
	}
}





//*******************************************************  POSDLVR_BtnOrderNotesBottom(); 




function POSDLVR_BtnOrderNotesBottom(){
	$('#POSDLVR_PUPOrderNotes_TopTitle').html('Σχόλια Παραγγελίας:');
	$('#POSDLVR_PUPOrderNotes_Notes').val('');
	

	$('#POSDLVR_PopUpOrderNotesWindow').show();;
	$('#POSDLVR_PUPOrderNotes_CancelBtn').unbind("click").click(function(event){ $("#POSDLVR_PopUpOrderNotesWindow").hide();});
	$('#POSDLVR_PUPOrderNotes_TopCloseID').unbind("click").click(function(event){ $("#POSDLVR_PopUpOrderNotesWindow").hide();});
	$('#POSDLVR_PUPOrderNotes_OkBtn').unbind("click").click(function(event){ POSDLVR_BtnOrderNotesBottom_ToArray();  $("#POSDLVR_PopUpOrderNotesWindow").hide();});
	
}



function POSDLVR_BtnOrderNotesBottom_ToArray(){
	POSDLVR_UserTypedNotes = validatefix( $('#POSDLVR_PUPOrderNotes_Notes').val() );
	//alert(POSDLVR_UserTypedNotes);
}





//*******************************************************  POSDLVR_BtnClockBottom(); 




function POSDLVR_BtnClockBottom(){
	//alert('POSDLVR_BtnClockBottom GO!');
	$('#POSDLVR_PUP_FutureOrderTopTitle').html('Προγραμματισμός  Παραγγελίας:');
	
	
	var POSDLVR_PUP_FutureOrderCurrDt  = getCurrentLocalHumanDate(); 
	var POSDLVR_PUP_FutureOrderCurrDttm  = getCurrentLocalHumanDateTime(); 
	var POSDLVR_PUP_FutureOrderCurrTm  = getCurrentLocalHumanTime();
	
	
	$('#POSDLVR_PUP_FURUTEDATE_inputval').val(POSDLVR_PUP_FutureOrderCurrDt);
	$('#POSDLVR_PUP_FURUTETIME_inputval').val(POSDLVR_PUP_FutureOrderCurrTm);
	$('#ITEMS_PUP_FUTURECHECKOK').prop('checked', false);
	

	
	
	$('#POSDLVR_PopUpWindowFutureOrder').show();
	//$('#POSDLVR_PopUpOrderNotesWindow').show();;
	$('#POSDLVR_PUP_FutureOrdeCancelBtn').unbind("click").click(function(event){ $("#POSDLVR_PopUpWindowFutureOrder").hide();});
	$('#POSDLVR_PUP_FutureOrderTopCloseID').unbind("click").click(function(event){ $("#POSDLVR_PopUpWindowFutureOrder").hide();});
	$('#POSDLVR_PUP_FutureOrdeOkBtn').unbind("click").click(function(event){POSDLVR_BtnClockBottom_SaveToRAM();  $("#POSDLVR_PopUpWindowFutureOrder").hide();});	
}



function POSDLVR_BtnClockBottom_SaveToRAM(){
	POSDLVR_isFututeDttm='0';
	POSDLVR_FututeDttm = '0';
	
	
	var POSDLVR_PUP_FutureOrderCurrDttm  =  getCurrentLocalMySqlDateTime(); 
	var POSDLVR_PUP_FutureOrderUSERtypedDttm =   validatefix(  convertHumanToMySqlDateTime(  $('#POSDLVR_PUP_FURUTEDATE_inputval').val() + ' '+  $('#POSDLVR_PUP_FURUTETIME_inputval').val() + ':00' ));
	
	var currDttmJS = new Date(POSDLVR_PUP_FutureOrderCurrDttm).getTime() / 1000;
	var UserDttmJS = new Date(POSDLVR_PUP_FutureOrderUSERtypedDttm).getTime() / 1000;
	var TypedDttmDiff = UserDttmJS - currDttmJS;
	
	//alert('currDttmJS:'+currDttmJS+'       UserDttmJS:  '+UserDttmJS+'          TypedDttmDiff:'+TypedDttmDiff);
	
	if(TypedDttmDiff<=600){  alert('Λιγότερο από 10 Λεπτά!');  }
	
	if($('#ITEMS_PUP_FUTURECHECKOK').prop("checked") && TypedDttmDiff>600){
		POSDLVR_isFututeDttm='1';
		POSDLVR_FututeDttm =   validatefix(  convertHumanToMySqlDateTime(  $('#POSDLVR_PUP_FURUTEDATE_inputval').val() + ' '+  $('#POSDLVR_PUP_FURUTETIME_inputval').val() + ':00' ));
	}
	//alert(POSDLVR_UserTypedNotes);
}



//***********************************************************************************************

//   POSDLVR_BtnPickedByWhom();




function POSDLVR_BtnPickedByWhom(){
	//alert('POSDLVR_BtnPickedByWhom GO!');
	
	$('#POSDLVR_PopUpOrderPickedByWindow').show();
	//$('#POSDLVR_PopUpOrderNotesWindow').show();;
	$('#POSDLVR_PUPOrderPickedBy_CancelBtn').unbind("click").click(function(event){ $("#POSDLVR_PopUpOrderPickedByWindow").hide();});
	$('#POSDLVR_PUPOrderPickedBy_TopCloseID').unbind("click").click(function(event){ $("#POSDLVR_PopUpOrderPickedByWindow").hide();});
	$('#POSDLVR_PUPOrderPickedBy_OkBtn').unbind("click").click(function(event){POSDLVR_BtnPickedByWhom_SaveToRAM();  $("#POSDLVR_PopUpOrderPickedByWindow").hide();});	
}



function POSDLVR_BtnPickedByWhom_SaveToRAM(){
	POSDLVR_PickeByCustomer = '0';
	POSDLVR_PickeByCustomer =  $('#POSDLVR_SELECT_PUPOrderPickedBy').val();
}






//*************************************************************************************************


function POSDLVR_BtnChangeItemLineQtyPrice(){
	$('#POSDLVR_PUP_QTYTopTitle').html('Αλλαγή Αξίας Γραμμής');
	var currLineQty = 1;
	currLineQty = parseFloat(POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][3]);
	
	var currLinePrice = 0;
	currLinePrice = parseFloat(POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][4])
	var currREMLsArrLenght = POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10].length;
		for (var reml=0; reml< currREMLsArrLenght; reml++) {
			currLinePrice += parseFloat( POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10][reml][3] );
	}
	var currLineItemPrice = currLinePrice/currLineQty;	
		
	var currLineQtySTR = currLineQty.toFixed(3);
	$('#POSDLVR_PUP_QTYqtyval').val(currLineQtySTR);	
	var currLineItemPriceSTR = currLineItemPrice.toFixed(2);
	$('#POSDLVR_PUP_QTYitemval').val(currLineItemPriceSTR);
	var currLinePriceSTR = currLinePrice.toFixed(2);
	$('#POSDLVR_PUP_QTYtotalval').val(currLinePriceSTR);

	
	$('#POSDLVR_PUP_QTYqtyval').unbind('blur').blur(function(event) {
		currLineQty = parseFloat(  validatefixNum( $('#POSDLVR_PUP_QTYqtyval').val()  ));   
		if(currLineQty<=0){currLineQty = 1;}
		currLineQtySTR = currLineQty.toFixed(3);
		$('#POSDLVR_PUP_QTYqtyval').val(currLineQtySTR);
		
		currLineItemPrice =  parseFloat(  validatefixNum( $('#POSDLVR_PUP_QTYitemval').val()  )); 
		if(currLineItemPrice<=0){currLineItemPrice = 1;}
		currLineItemPriceSTR = currLineItemPrice.toFixed(2);
		
		currLinePrice =  currLineQty*currLineItemPrice;
		currLinePriceSTR = currLinePrice.toFixed(2);
		$('#POSDLVR_PUP_QTYtotalval').val(currLinePriceSTR);
	});
	

	$('#POSDLVR_PUP_QTYitemval').unbind('blur').blur(function(event) {
		currLineQty = parseFloat(  validatefixNum( $('#POSDLVR_PUP_QTYqtyval').val()  ));  
		if(currLineQty<=0){currLineQty = 1;}
		currLineQtySTR = currLineQty.toFixed(3);
			
		currLineItemPrice =  parseFloat(  validatefixNum( $('#POSDLVR_PUP_QTYitemval').val()  ));   
		if(currLineItemPrice<=0){currLineItemPrice = 1;}
		currLineItemPriceSTR = currLineItemPrice.toFixed(2);
		$('#POSDLVR_PUP_QTYitemval').val(currLineItemPriceSTR);
		
		currLinePrice =  currLineQty*currLineItemPrice;
		currLinePriceSTR = currLinePrice.toFixed(2);
		$('#POSDLVR_PUP_QTYtotalval').val(currLinePriceSTR);
	});
	
	
	
	$('#POSDLVR_PUP_QTYtotalval').unbind('blur').blur(function(event) {
		currLineQty = parseFloat(  validatefixNum( $('#POSDLVR_PUP_QTYqtyval').val()  ));  
		if(currLineQty<=0){currLineQty = 1;}
	
			
		currLineItemPrice =  parseFloat(  validatefixNum( $('#POSDLVR_PUP_QTYitemval').val()  )); 
		if(currLineItemPrice<=0){currLineItemPrice = 1;}
		currLineItemPriceSTR = currLineItemPrice.toFixed(2);
		
		currLinePrice = parseFloat(  validatefixNum( $('#POSDLVR_PUP_QTYtotalval').val()  )); 
		currLinePriceSTR = currLinePrice.toFixed(2);
		$('#POSDLVR_PUP_QTYtotalval').val(currLinePriceSTR);
		
		currLineQty = currLinePrice/currLineItemPrice ; 
		currLineQtySTR = currLineQty.toFixed(3);
		$('#POSDLVR_PUP_QTYqtyval').val(currLineQtySTR);
		
	});
	
	$('#POSDLVR_PUP_QTYWindow').show();;
	$('#POSDLVR_PUP_QTYCancelBtn').unbind("click").click(function(event){ $("#POSDLVR_PUP_QTYWindow").hide();});
	$('#POSDLVR_PUP_QTYTopCloseID').unbind("click").click(function(event){ $("#POSDLVR_PUP_QTYWindow").hide();});
	$('#POSDLVR_PUP_QTYOkBtn').unbind("click").click(function(event){ POSDLVR_BtnChangeItemLineQtyPrice_ToArray();  $("#POSDLVR_PUP_QTYWindow").hide();});
	

}



function POSDLVR_BtnChangeItemLineQtyPrice_ToArray(){
	var OkToGo = 1;
	var typedQTY = validatefixNum( $('#POSDLVR_PUP_QTYqtyval').val() );
	var typedTotalPrice = validatefixNum( $('#POSDLVR_PUP_QTYtotalval').val() );
	var typedQTYFLOAT = parseFloat(typedQTY);
	var typedTotalPriceFLOAT = parseFloat(typedTotalPrice);
	if(typedQTYFLOAT<0 || typedTotalPriceFLOAT<0){OkToGo = 0;  alert("Λάθος Τιμές");}
	if(CURRUSERLEVEL<3){OkToGo = 0;  alert("User Rights Not Set");}
	
	if(OkToGo == 1){
		 var userQTY = typedQTYFLOAT.toFixed(3);
		 var userPrice = typedTotalPriceFLOAT.toFixed(2);
		 POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][3] = userQTY;
		 POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][4] = userPrice;
		 var currREMLsArrLenght = POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10].length;
			for (var reml=0; reml< currREMLsArrLenght; reml++) {
				POSDLVR_ARRAY[7][POSDLVR_ARRAY_POS][10][reml][3] = '0';
			}
		 POSDLVR_ARRAY_BuildGrid();
			 POSDLVR_PAYMENTS_ARRAY_Init();
			 POSDLVR_PAYMENTS_ARRAY_getPosoMetrita();
			 POSDLVR_PAYMENTS_ARRAY_BuildGrid();
	}
}






function POSDLVR_ARRAY_OkBtnGoJSON(){
	
	 var POSDLVR_ARRAY_OrderLines_Length = POSDLVR_ARRAY[7].length;
	 if(POSDLVR_ARRAY_OrderLines_Length<1){  		 return false;   	 }

	var myPostArr= [];	
	myPostArr[0] = [];
	myPostArr[0][0] =  POSNEW_PASSED_ACCID ; //accId
	myPostArr[0][1] =  POSNEW_PASSED_ACCNAME;   //accName
	myPostArr[0][2] = '1';  //accStage
	myPostArr[0][3] = '';  //accDttm
	myPostArr[0][4] = POSNEW_PASSED_TBLID;  //TblId
	myPostArr[0][5] = POSDLVR_WAITERS_ARRAY[POSDLVR_WAITERS_ARRAY_POS][0];   //chargeWaiterId
	myPostArr[0][6] = '';  //AccTotal
	myPostArr[0][7] = '';  //AccBal
	myPostArr[0][8] = POSNEW_PASSED_CUSTOMERID;  //CustId
	myPostArr[0][9] = POSNEW_PASSED_CUSTOMERNAME;  //CustName
	myPostArr[0][10] = POSDLVR_UserTypedNotes;  //UserTypedNotes
	myPostArr[0][11] = POSDLVR_isFututeDttm;  //UserTypedNotes
	myPostArr[0][12] =  POSDLVR_PickeByCustomer;
	myPostArr[0][13]  = POSDLVR_FututeDttm;
	myPostArr[0][14] = POSDLVR_WAITERS_ARRAY[POSDLVR_WAITERS_ARRAY_POS][1];   //chargeWaiterName
	myPostArr[0][15] = USER_ID;      //added 2023-08-21
	
	myPostArr[1] = [];      //ORDERLINES 

	for(var ol=0;ol<POSDLVR_ARRAY_OrderLines_Length;ol++){
		 var POSDLVR_ARRAY_OrderLineRemarks_Length = POSDLVR_ARRAY[7][ol][10].length;
		 if(POSDLVR_ARRAY_OrderLineRemarks_Length==0){ POSDLVR_ARRAY[7][ol][10]="NONE"}
	 }//end for ol
 	   
	
	myPostArr[2] = [];    
	myPostArr[2] [0] = POSDLVR_PARGROUPS_ARRAY_ID;
	
	//alert('chosen ParGroupId:' + POSDLVR_PARGROUPS_ARRAY_ID);
	
	myPostArr[3] = [];
	myPostArr[3] = POSDLVR_PAYMENTS_ARRAY ; 
	myPostArr[4] = "NONE";
	myPostArr[5] = USER_ID;
	myPostArr[6] = POSNEW_PASSED_CUSTOMERID;

	
	 //IF THERE ARE ORDERLINES
	 if(POSDLVR_ARRAY_OrderLines_Length>0){
			(myPostArr[1]).push(POSDLVR_ARRAY);

			return  $.ajax({
		        type:'POST',
		        url:'jdatain.php',
		        dataType: "json",
		        data:{param:"001_10",jDataArr:myPostArr},
		        success:function(data){
		        	POSDLVRPOPPAY_ARRAY_PASSED_AccId = data[3];
		        	POSDLVRPOPPAY_ARRAY_PASSED_Total =  data[4];
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error 001_10!');
			    }
		    });
		 
		 
	 }else{
		 return false;
	 }


}










function POSDLVR_BtnLastCustomerOrder(){
	//alert('Under Construction!!!!')
	
	 $.when(POSDLVR_BtnLastCustomerOrder_getJSON()).done(function(){
			 // ITEMCATS_ARRAY_getJSON();
	   }); 
	
	
	
}




function POSDLVR_BtnLastCustomerOrder_getJSON(){
	

	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = POSNEW_PASSED_CUSTOMERID; 
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_60",jDataArr:myPostArr},
        success:function(data){
        	
        	//alert(print_r(POSDLVR_ARRAY[7]));
        	//alert(print_r(data));    	
        	//(POSDLVR_ARRAY[7]).push(data);
        	   var dataArrLength = data.length;
               for(var n=0;n<dataArrLength;n++){
            	   (POSDLVR_ARRAY[7]).push(data[n]);
               }
        	
        	//alert(print_r(POSDLVR_ARRAY[7]));
        	
        	
        	POSDLVR_ARRAY_BuildGrid();

        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error 001_10!');
	    }
    });
	
	
}







//----------------------------------------------------------------------------------------------------------------------------------------------------------------------




//**********************************************************************************


function POSDLVR_CARDS_ARRAY_getJSON(){
	
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"004_10",jDataArr:{}},
      success:function(data){
      POSDLVR_CARDS_ARRAY =[];
      POSDLVR_CARDS_ARRAY = data;
      POSDLVR_CARDS_ARRAY_POS = 0; 

      POSDLVR_CARDS_ARRAY_BuildSELECT('0');
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}







function POSDLVR_CARDS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="POSDLVR_PUPPAYCARD_PayDev" >';
	//myHtml +='<option value="%">ΟΛΑ ΤΑ GROUP</option>';
	for (var i=0; i< POSDLVR_CARDS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+POSDLVR_CARDS_ARRAY[i][0]+'">'+POSDLVR_CARDS_ARRAY[i][1]+'</option>';
		if(POSDLVR_CARDS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+POSDLVR_CARDS_ARRAY[i][0]+'" SELECTED>'+POSDLVR_CARDS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('POSDLVR_PUPPAYCARD_PayDevBox').innerHTML = myHtml;	
}









//******************************************************************************************************************************************















function POSDLVR_PAYMENTS_ARRAY_Init(){
	POSDLVR_PAYMENTS_ARRAY = [];
	POSDLVR_PAYMENTS_ARRAY[0] = [];              //metrita  - cash
	POSDLVR_PAYMENTS_ARRAY[0][0] = '1';      //id
	POSDLVR_PAYMENTS_ARRAY[0][1] = 'ΜΕΤΡΗΤΑ';      //name
	POSDLVR_PAYMENTS_ARRAY[0][2] = '0';      //ποσο
	POSDLVR_PAYMENTS_ARRAY[0][3] = '0';      //tips
	//POSDLVR_PAYMENTS_ARRAY[0][4] = '1';      //Pay waiter Id
 //	POSDLVR_PAYMENTS_ARRAY[0][5] = 'NONE';      //Pay waiterName
	
	
	POSDLVR_PAYMENTS_ARRAY[0][4] = POSDLVR_WAITERS_ARRAY[POSDLVR_WAITERS_ARRAY_POS][0];
	POSDLVR_PAYMENTS_ARRAY[0][5] = POSDLVR_WAITERS_ARRAY[POSDLVR_WAITERS_ARRAY_POS][1];	
	
	POSDLVR_PAYMENTS_ARRAY_getPosoMetrita(); 
	POSDLVR_PAYMENTS_ARRAY_BuildGrid();
}







function POSDLVR_PAYMENTS_ARRAY_getPosoMetrita(){
	POSDLVR_METRHTA = parseFloat(POSDLVR_TOTAL);
	
	var currArrayLenght = POSDLVR_PAYMENTS_ARRAY.length;
	for (var n=1; n< currArrayLenght; n++) {
		POSDLVR_METRHTA  = POSDLVR_METRHTA -  parseFloat(  POSDLVR_PAYMENTS_ARRAY[n][2] ); 
	}
	POSDLVR_METRHTA =  parseFloat(POSDLVR_METRHTA).toFixed(2);
	POSDLVR_PAYMENTS_ARRAY[0][2] = POSDLVR_METRHTA;      
}






function POSDLVR_PAYMENTS_ARRAY_BuildGrid(){
	   var Div4Html = '';
	   
		var currArrayLenght = POSDLVR_PAYMENTS_ARRAY.length;
		for (var n=0; n< currArrayLenght; n++) {
			 Div4Html +='<div class="POSDivPayGridItem"  onclick="POSDLVR_PAYMENTS_ARRAY_DeleteGridComponent('+n+');">';
			 Div4Html +='<div class="POSDivPayGridItemName" >'+ (( POSDLVR_PAYMENTS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';

			 if(n==0){
				 Div4Html +='<div class="POSDivPayGridItemNotes" > w:  '+ POSDLVR_PAYMENTS_ARRAY[0][5] +'</div>';
			 }
			 
			 
			 if(n>0){
				 Div4Html +='<div class="POSDivPayGridItemNotes" > tips:'+parseFloat(  POSDLVR_PAYMENTS_ARRAY[n][3]  ).toFixed(2)   +'</div>';
			 }
			 Div4Html +='<div class="POSDivPayGridItemPrice" >'+parseFloat(  POSDLVR_PAYMENTS_ARRAY[n][2]  ).toFixed(2)   +'</div>';
			 Div4Html +='</div>';
		}//end for  n
	   
	   $('#POSDLVR_DivPayOptions').html(Div4Html);
	
}




function POSDLVR_PAYMENTS_ARRAY_DeleteGridComponent(inVal){
	inValint = parseInt(inVal);
	if(inValint>0){
		POSDLVR_PAYMENTS_ARRAY.splice(inValint, 1);
		POSDLVR_PAYMENTS_ARRAY_getPosoMetrita();
		POSDLVR_PAYMENTS_ARRAY_BuildGrid();
	}
}







function  POSDLVR_BtnPayCardBtn(){
	$('#POSDLVR_PUPPAYCARD_Ammount').val(POSDLVR_METRHTA);
	$('#POSDLVR_PUPPAYCARD_Total').html(POSDLVR_METRHTA);
	$('#POSDLVR_PUPPAYCARD_Tips').val('0,00');
	$('#POSDLVR_PUPPAYCARD_Window').show();
	
	
	$('#POSDLVR_PUPPAYCARD_RoundTipsTo1').unbind("click").click(function(event) {
		   var currTip = 0;
		   var currPoso =  validatefix( $('#POSDLVR_PUPPAYCARD_Ammount').val() );
		   currPoso = parseFloat(currPoso)+0.01;
		   currTip =  Math.ceil(currPoso)  -   currPoso ;  
		   currTip = parseFloat(currTip)+0.01;
		   currTip = parseFloat(currTip).toFixed(2);
		   $('#POSDLVR_PUPPAYCARD_Tips').val(currTip);
		   POSDLVR_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		
		});
	
	
	
	$('#POSDLVR_PUPPAYCARD_RoundTipsTo2').unbind("click").click(function(event) {
		   var currTip = 0;
		   var currPoso =  validatefix( $('#POSDLVR_PUPPAYCARD_Ammount').val() );
		   currPoso = parseFloat(currPoso)+0.01;
		   currTip = (Math.ceil(currPoso / 2) * 2) -   currPoso ; 
		   currTip = parseFloat(currTip)+0.01;
		   currTip = parseFloat(currTip).toFixed(2);
		   $('#POSDLVR_PUPPAYCARD_Tips').val(currTip);
		   POSDLVR_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		});
	
	
	
	
	
	
	$('#POSDLVR_PUPPAYCARD_RoundTipsTo5').unbind("click").click(function(event) {
		   var currTip = 0;
		   var currPoso =  validatefix( $('#POSDLVR_PUPPAYCARD_Ammount').val() );
		   currPoso = parseFloat(currPoso)+0.01;
		   //alert('currPoso: '+currPoso);
		   currTip =  (Math.ceil(currPoso / 5) * 5) -   currPoso ; 
		   currTip = parseFloat(currTip)+0.01;
		   currTip = parseFloat(currTip).toFixed(2);
		   $('#POSDLVR_PUPPAYCARD_Tips').val(currTip);
		   POSDLVR_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		});
	

	
	
	$('#POSDLVR_PUPPAYCARD_Ammount').unbind("change").change(function(event) {
		   POSDLVR_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		});
	
	$('#POSDLVR_PUPPAYCARD_Tips').unbind("change").change(function(event) {
		   POSDLVR_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		});
	
	
	
	
	$('#POSDLVR_PUPPAYCARD_Window').show();
	$('#POSDLVR_PUPPAYCARD_OkBtn').unbind("click").click(function(event){ POSDLVR_PAYMENTS_ARRAY_AddToPaymentsList();  $("#POSDLVR_PUPPAYCARD_Window").hide();});
	
}



function POSDLVR_PAYMENTS_CalculateCurrCardAmmountTipsTotal(){
	   var currTip =  validatefix( $('#POSDLVR_PUPPAYCARD_Tips').val() );
	   var currPoso =  validatefix( $('#POSDLVR_PUPPAYCARD_Ammount').val() );
	   var currTotal = parseFloat(currPoso)+ parseFloat(currTip);
	   currTotal = parseFloat(currTotal).toFixed(2);
	   $('#POSDLVR_PUPPAYCARD_Total').html(currTotal);
}






function POSDLVR_PAYMENTS_ARRAY_AddToPaymentsList(){
	
	var currPoso = validatefix( $('#POSDLVR_PUPPAYCARD_Ammount').val() );
	if(parseFloat(currPoso)>parseFloat(POSDLVR_METRHTA) ){currPoso = POSDLVR_METRHTA;}
	POSDLVR_PAYMENTS_ARRAY_getPosoMetrita();
		
		var myPostArr= [];	
		myPostArr[0] = validatefix( $('#POSDLVR_PUPPAYCARD_PayDev').val() );
		myPostArr[1]  = $("#POSDLVR_PUPPAYCARD_PayDev  option:selected").text();
		myPostArr[2] = validatefixNum( $('#POSDLVR_PUPPAYCARD_Ammount').val() );
		myPostArr[3] = validatefixNum( $('#POSDLVR_PUPPAYCARD_Tips').val() );
		
		myPostArr[2] =currPoso;
		myPostArr[3] = parseFloat(validatefix( $('#POSDLVR_PUPPAYCARD_Tips').val() )).toFixed(2);   ;

		if( currPoso  >0){
			POSDLVR_PAYMENTS_ARRAY.push(myPostArr);
		}
		
		POSDLVR_PAYMENTS_ARRAY_getPosoMetrita();
		POSDLVR_PAYMENTS_ARRAY_BuildGrid();
		
}










function POSDLVR_ARRAY_ZERO_Init(){

	POSDLVR_ARRAY[0] = '-1';  //orderId
	POSDLVR_ARRAY[1] ='----/--/-- --:--:--'; //orderDttm
	POSDLVR_ARRAY[2] ='1';   // orderStage
	POSDLVR_ARRAY[3] ='-1'; // orderWaiterId
	POSDLVR_ARRAY[4] ='NONE'; //orderWaiterName
	POSDLVR_ARRAY[5] =''; //NULL
	POSDLVR_ARRAY[6] =''; //NULL
	POSDLVR_ARRAY[7] =[];
	POSDLVR_ARRAY[8] ='NONE';
	POSDLVR_ARRAY[9] =POSNEW_PASSED_CUSTOMERID;
	
	
	
	
	/*
	POSDLVR_ARRAY[8] ='1';   //CUSTID   
	POSDLVR_ARRAY[9] ='NONE';   //CUSTNAME     
	POSDLVR_ARRAY[10] ='';   //UserTypedNotes   
	POSDLVR_ARRAY[11] = '0';  // FutureDttm   
	POSDLVR_ARRAY[12] = '0';     //PickedByCustomer
	POSDLVR_ARRAY[13] = getCurrentLocalHumanDateTime();   
	*/
	
	POSDLVR_UserTypedNotes='';
	POSDLVR_isFututeDttm='0';

	var POSDLVR_PUP_FutureOrderCurrDt  = getCurrentLocalHumanDate(); 
	var POSDLVR_PUP_FutureOrderCurrDttm  = getCurrentLocalHumanDateTime(); 
	var POSDLVR_PUP_FutureOrderCurrTm  = getCurrentLocalHumanTime();
	$('#POSDLVR_PUP_FURUTEDATE_inputval').val(POSDLVR_PUP_FutureOrderCurrDt);
	$('#POSDLVR_PUP_FURUTETIME_inputval').val(POSDLVR_PUP_FutureOrderCurrTm);
	$('#ITEMS_PUP_FUTURECHECKOK').prop('checked', false);
	
	POSDLVR_FututeDttm = convertHumanToMySqlDateTime(POSDLVR_PUP_FutureOrderCurrDttm+':00');

	POSDLVR_PickeByCustomer = '0';
	$('#POSDLVR_SELECT_PUPOrderPickedBy').val('0');
	 
}


























//************************************************************************
//POSDLVR_PARGROUPS_ARRAY_getJSON

function POSDLVR_PARGROUPS_ARRAY_getJSON(){
	return  $.ajax({
    type:'POST',
    url:'jresponder.php',
    dataType: "json",
    data:{param:"001_85",jDataArr:{}},
    success:function(data){
    POSDLVR_PARGROUPS_ARRAY =[];
    POSDLVR_PARGROUPS_ARRAY = data;
    POSDLVR_PARGROUPS_ARRAY_POS = 0; 
    POSDLVR_PARGROUPS_ARRAY_ID = '0';
    
    //POSDLVR_PARGROUPS_ARRAY_BuildGrid();
    },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
});

}



function POSDLVR_PARGROUPS_ARRAY_BuildGrid(){
	var DivHtml = '';
	var currArrayLenght = POSDLVR_PARGROUPS_ARRAY.length;
	if(currArrayLenght>0){
		POSDLVR_PARGROUPS_ARRAY_POS=0;
		 POSDLVR_PARGROUPS_ARRAY_ID = '0';
		 }
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="BottomSelectionContainerBlock" id="POSDLVR_PARGROUPS_Btn'+n+'"   onClick="POSDLVR_PARGROUPS_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+POSDLVR_PARGROUPS_ARRAY[n][1]+'</a></div>';
	}	
	$('#POSDLVR_PUP_BottomSELECTWindowParGroup').html(DivHtml);
	
	var newDivHeight = (currArrayLenght+1)*50+10 + 'px';
	$('#POSDLVR_PUP_BottomSELECTWindowParGroup').css("height",newDivHeight);
	//$('#POSDLVR_PUP_BottomSELECTWindow').css("right",'180px;');
	$('#POSDLVR_PUP_BottomSELECTWindowParGroup').toggle() 
}





function  POSDLVR_PARGROUPS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	POSDLVR_PARGROUPS_ARRAY_POS = inValint;
	POSDLVR_PARGROUPS_ARRAY_ID = POSDLVR_PARGROUPS_ARRAY[POSDLVR_PARGROUPS_ARRAY_POS][0];
	$('#POSDLVR_PUP_BottomSELECTWindowParGroup').toggle() 
}












