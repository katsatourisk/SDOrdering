//Copyright Droggitis IT Systems

/*

POSNEW_ARRAY[1][x][0]  orderId
POSNEW_ARRAY[1][x][1]  orderDttm
POSNEW_ARRAY[1][x][2]  orderStage
POSNEW_ARRAY[1][x][3]  orderWaiterId
POSNEW_ARRAY[1][x][4]  orderWaiterName
POSNEW_ARRAY[1][x][5]  NULL
POSNEW_ARRAY[1][x][6]  NULL

POSNEW_ARRAY[1][x][7]  array() // Orderlines
POSNEW_ARRAY[1][x][7][ol][0]   ordlnId
POSNEW_ARRAY[1][x][7][ol][1]   ordln itemId
POSNEW_ARRAY[1][x][7][ol][2]   ordln itemName
POSNEW_ARRAY[1][x][7][ol][3]   ordln qty
POSNEW_ARRAY[1][x][7][ol][4]   ordln price
POSNEW_ARRAY[1][x][7][ol][5]   ordln stage
POSNEW_ARRAY[1][x][7][ol][6]   ordln srvOrderId
POSNEW_ARRAY[1][x][7][ol][7]   ordln srvOrderName
POSNEW_ARRAY[1][x][7][ol][8]   ordln PriceListId
POSNEW_ARRAY[1][x][7][ol][9]   NULL
POSNEW_ARRAY[1][x][7][ol][10]   array() // Orderline Remarks

POSNEW_ARRAY[1][x][7][ol][10][r][0]  con Id
POSNEW_ARRAY[1][x][7][ol][10][r][1]  con Name
POSNEW_ARRAY[1][x][7][ol][10][r][2]  con qty
POSNEW_ARRAY[1][x][7][ol][10][r][3]  con Price
POSNEW_ARRAY[1][x][7][ol][10][r][4]  con fk_RemarkMult
POSNEW_ARRAY[1][x][7][ol][10][r][5]  con fk_RemarkMult NAME
 */






var POSNEW_PASSED_ACCID = '-1';
//var POSNEW_PASSED_ACCNAME = '..';
var POSNEW_PASSED_TBLID = '-1';
var POSNEW_PASSED_SALESMODE = '1';


var POSNEW_PASSED_CUSTOMERID = '1';
var POSNEW_PASSED_CUSTOMERNAME = 'ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ';


var POSNEW_ARRAY = [];
var POSNEW_ARRAY_POS ='-1';
var POSNEW_ARRAY_SELID ='-1';

var POSNEW_ARRAY_currTOTAL='0';



var POSNEW_WAITERS_ARRAY = [];
var POSNEW_GROUPS_ARRAY = [];
var POSNEW_CATS_ARRAY = [];
var POSNEW_ITEMS_ARRAY = [];
//var POSNEW_EXTRAS_ARRAY = [];

var POSNEW_PRICELISTS_ARRAY = [];
var POSNEW_SRVORDER_ARRAY = [];

var POSNEW_WAITERS_ARRAY_POS ='-1';
var POSNEW_GROUPS_ARRAY_POS ='-1';
var POSNEW_CATS_ARRAY_POS ='-1';
var POSNEW_ITEMS_ARRAY_POS ='-1';
//var POSNEW_EXTRAS_ARRAY_POS ='-1';
var POSNEW_PRICELISTS_ARRAY_POS ='0';
var POSNEW_SRVORDER_ARRAY_POS ='-1';

var POSNEW_PAYTYPES_ARRAY = [];
var POSNEW_ARRAY_currTOTAL='0';
var POSNEW_PAYTYPES_CashDiv = '';
var POSNEW_PAYTYPES_CardDiv = '';
var POSNEW_PAYTYPES_CreditDiv = '';


var POSNEW_UserTypedNotes = '';

var POSNEW_isFututeDttm = '0';
var POSNEW_FututeDttm = '0';
var POSNEW_PickeByCustomer = '0';


var POSNEW_PARGROUPS_ARRAY =[];
var POSNEW_PARGROUPS_ARRAY_POS = '0';
var POSNEW_PARGROUPS_ARRAY_ID = '0';




$(document).ready(function(){
	
	$("#POSNEW_ChosenCustomerName").html(POSNEW_PASSED_CUSTOMERNAME);
	
	

	$('#POSNEW_BtnSelectParGroup').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		POSNEW_PARGROUPS_ARRAY_BuildGrid();
		 
	});
	
	
	
	$('#POSNEW_CancelBtn').unbind("click").click(function(event) {
		  if(POSNEW_PASSED_SALESMODE == '1'){ $("#pos_new").hide();  SALES1_ARRAY_getJSON();}
		  if(POSNEW_PASSED_SALESMODE == '2'){ $("#pos_new").hide(); ISDELIVERY_EXTRAORDER ='0'; SALES2_Init();}
		  if(POSNEW_PASSED_SALESMODE == '3'){   POSNEW_Init(); }

			POSNEW_PARGROUPS_ARRAY_POS = '0';
		    POSNEW_PARGROUPS_ARRAY_ID = '0';
		    
		    ISDELIVERY_EXTRAORDER ='0';
			POSNEW_PASSED_CUSTOMERID = '1';
			POSNEW_PASSED_CUSTOMERNAME = 'ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ';
			$("#POSNEW_ChosenCustomerName").html(POSNEW_PASSED_CUSTOMERNAME);
			
		 // if((POSNEW_PASSED_ACCID)!='-3'){ 			  $("#pos_new").hide();  }
		 // if((POSNEW_PASSED_ACCID)=='-3'){ 		  POSNEW_Init();  }
		});
		
	
	
	
	$('#POSNEW_OkBtn').dblclick(false);
	$('#POSNEW_OkBtn').unbind("click").click(function(event) {
		
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		  $.when(POSNEW_ARRAY_OkBtnGoJSON()).done(function(){
			  POSNEW_ARRAY_ZERO_Init();  
			  $("#pos_new").hide();  
			  
			  ISDELIVERY_EXTRAORDER ='0';
				POSNEW_PASSED_CUSTOMERID = '1';
				POSNEW_PASSED_CUSTOMERNAME = 'ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ';
				$("#POSNEW_ChosenCustomerName").html(POSNEW_PASSED_CUSTOMERNAME);
				
				
			  SALES1_ARRAY_getJSON();
			  
			  /*
			  if(POSNEW_PASSED_SALESMODE == '1'){   POSNEW_ARRAY_ZERO_Init();  $("#pos_new").hide();  SALES1_ARRAY_getJSON();}
			  if(POSNEW_PASSED_SALESMODE == '2'){  POSNEW_ARRAY_ZERO_Init(); $("#pos_new").hide(); ISDELIVERY_EXTRAORDER ='0'; SALES2_Init();}
			  if(POSNEW_PASSED_SALESMODE == '3'){
			 	//  POSNEW_ARRAY_CalculateTotal();
				  tab008c();	  
			  }
			  */
			  
			  
		
				
			  // if((POSNEW_PASSED_ACCID)!='-3'){ 			$("#pos_new").hide();  }
			  //if((POSNEW_PASSED_ACCID)=='-3'){ 		  	$('#POSNEW_PopUpWindow_PayTypesContents').show();  }
		   }); 
	});
	

	
	
	
	$('#POSNEW_PUP_inputval').unbind("keyboard").keyboard({ layout : 'num' });
	$('#POSNEW_PUP_QTYqtyval').unbind("keyboard").keyboard({ layout : 'num' });
	$('#POSNEW_PUP_QTYitemval').unbind("keyboard").keyboard({ layout : 'num' });
	$('#POSNEW_PUP_QTYtotalval').unbind("keyboard").keyboard({ layout : 'num' });
	
	

	
/*
	$('#POSNEW_BtnCustomerBottom').unbind("click").click(function(event) {
		
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		//$("#sales_inside").hide(); 	
		 if(POSNEW_PASSED_SALESMODE == '1'){RSYSTEM_REQUEST = 'POSCUSTDATA_SELECTCUSTOMER_FromNewOrder' }
		 if(POSNEW_PASSED_SALESMODE == '2'){RSYSTEM_REQUEST = "POSSALES2_SELECTCUSTOMER_InsideOrder";  }
		 if(POSNEW_PASSED_SALESMODE == '3'){RSYSTEM_REQUEST = "POSSALES3_SELECTCUSTOMER_InsideOrder";  }
		
		 
		//alert('pos_new  RSYSTEM_REQUEST: '+RSYSTEM_REQUEST);
		 POSNEW_UserTypedNotes = '';
		tab300();
	});
	*/
	
	
	
	
	POSNEW_PASSED_CUSTOMERID = '1';
	POSNEW_PASSED_CUSTOMERNAME = 'ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ';
	$("#POSNEW_ChosenCustomerName").html(POSNEW_PASSED_CUSTOMERNAME);

});






function POSNEW_Init(){
	//alert('POSNEW_Init');
	//POSNEW_PASSED_CUSTOMERID = '1';
	//POSNEW_PASSED_CUSTOMERNAME = 'ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ';
	$("#POSNEW_ChosenCustomerName").html(POSNEW_PASSED_CUSTOMERNAME);
	
	JOBNAME='Νέα Παραγγελία';  
	if((POSNEW_PASSED_ACCID)=='-3'){JOBNAME='TakeAway';}
	$('#JobName').html(JOBNAME);
	
	 POSNEW_ARRAY_ZERO_Init();
	 $.when(POSNEW_PARGROUPS_ARRAY_getJSON()).done(function(){
	  $.when(POSNEW_SRVORDER_ARRAY_getJSON()).done(function(){
		  $.when(POSNEW_PRICELISTS_ARRAY_getJSON()).done(function(){
			  $.when(POSNEW_WAITERS_ARRAY_getJSON()).done(function(){
				  $.when(POSNEW_GROUPS_ARRAY_getJSON()).done(function(){
					  $.when(POSNEW_CATS_ARRAY_getJSON()).done(function(){
						  $.when(POSNEW_ITEMS_ARRAY_getJSON()).done(function(){
							  		
							  

								$('#POSNEW_BtnExtras').unbind("click").click(function(event) {
									//DEBUG
									//var DebugTxt = print_r(POSNEW_ARRAY) ;
									//alert ('DebugTxt:  '+DebugTxt)
									
									
									var POSNEW_ARRAY_LinesLength = POSNEW_ARRAY[7].length;
									if(POSNEW_ARRAY_LinesLength>0){
										$("#MenuContainer").hide();
										//$('#pos_new').hide();
										$('#pos_newremarks').show();
										POSNEWREMARKS_Init();
									}
									});
								
								
								$('#POSNEW_BtnQtyPlus').unbind("click").click(function(event) {
									POSNEW_ARRAY_QtyAdd();   
								});
								
								$('#POSNEW_BtnQtyMinus').unbind("click").click(function(event) {
									POSNEW_ARRAY_QtyMinus();   
								});
								
								$('#POSNEW_BtnTrash').unbind("click").click(function(event) {
								//	alert('yo!');
									POSNEW_ARRAY_BtnTrash();
								});
								
								$('#POSNEW_BtnChangePrice').unbind("click").click(function(event) {
									POSNEW_BtnChangeItemLinePrice();
								});

								$('#POSNEW_BtnChangeQtyPrice').unbind("click").click(function(event) {
									POSNEW_BtnChangeItemLineQtyPrice();
								});
								
								$('#POSNEW_BtnChangeOrder').unbind("click").click(function(event) {
									POSNEW_SRVORDER_ARRAY_BuildGrid();
								});
								
								$('#POSNEW_BtnPriceList').unbind("click").click(function(event) {
									POSNEW_PRICELISTS_ARRAY_BuildGrid();
								});
								
							  
								$('#POSNEW_BtnOrderNotesBottom').unbind("click").click(function(event) {
									POSNEW_BtnOrderNotesBottom();
								});
								
								
								$('#POSNEW_BtnLastCustomerOrder').unbind("click").click(function(event) {
									POSNEW_BtnLastCustomerOrder();
								});
								
								
								
								if(POSNEW_PASSED_SALESMODE!='2'){
									$('#POSNEW_BtnClockBottom').hide();
									$('#POSNEW_BtnPickedByWhom').hide();
								}else{
									$('#POSNEW_BtnClockBottom').show();
									$('#POSNEW_BtnPickedByWhom').show();
									$('#POSNEW_PUP_FURUTEDATE_inputval').unbind('datepicker').datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
									$('#POSNEW_PUP_FURUTETIME_inputval').unbind('timepicker').timepicker();
									
									$('#POSNEW_BtnClockBottom').unbind("click").click(function(event) {
									   	POSNEW_BtnClockBottom();
									});
									
									$('#POSNEW_BtnPickedByWhom').unbind("click").click(function(event) {
										POSNEW_BtnPickedByWhom();
									});

								}
					
							  POSNEW_ARRAY_BuildGrid();
							/*
								 if(POSNEW_PASSED_SALESMODE == '2' && ISDELIVERY_EXTRAORDER=="0"){
									 RSYSTEM_REQUEST = "POSSALES2_SELECTCUSTOMER_InsideOrder";
										tab300();
								 }
								*/
  
						   }); 
					   }); 
				   });  
			   });  
		   });  
	   });  
	 });
	  POSNEW_UserTypedNotes = '';
	  

		
		
		
}












function POSNEW_SRVORDER_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_10",jDataArr:{}},
        success:function(data){
        	POSNEW_WAITERS_ARRAY =[];
        POSNEW_SRVORDER_ARRAY = data;
        // POSNEW_SRVORDER_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function POSNEW_SRVORDER_ARRAY_BuildGrid(){
	var DivHtml = '';
	var currArrayLenght = POSNEW_SRVORDER_ARRAY.length;
	if(currArrayLenght>0){POSNEW_SRVORDER_ARRAY_POS=1;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="BottomSelectionContainerBlock" id="POSNEW_SRVORDER_Btn'+n+'"   onClick="POSNEW_SRVORDER_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+POSNEW_SRVORDER_ARRAY[n][1]+'</a></div>';
	}	
	$('#POSNEW_PUP_BottomSELECTWindow').html(DivHtml);
	
	var newDivHeight = (currArrayLenght+1)*50+10 + 'px';
	$('#POSNEW_PUP_BottomSELECTWindow').css("height",newDivHeight);
	$('#POSNEW_PUP_BottomSELECTWindow').toggle() 
}



function  POSNEW_SRVORDER_ARRAY_SetSelectedGridPos(inVal){
	
	
	
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	
	//alert('Yo! '+ inValStr);
	
	
	POSNEW_SRVORDER_ARRAY_POS = inValint;
	POSNEW_ARRAY[7][POSNEW_ARRAY_POS][6] = POSNEW_SRVORDER_ARRAY[POSNEW_SRVORDER_ARRAY_POS][0];
	POSNEW_ARRAY[7][POSNEW_ARRAY_POS][7] = POSNEW_SRVORDER_ARRAY[POSNEW_SRVORDER_ARRAY_POS][1];
	
	
	// If OLA MAZI OR  OPOS VGAINOYN
	if(inValint>3){
		
		var currOLArrayLenght = POSNEW_ARRAY[7].length;
		for (var n=0; n< currOLArrayLenght; n++) {
			POSNEW_ARRAY[7][n][6] = POSNEW_SRVORDER_ARRAY[POSNEW_SRVORDER_ARRAY_POS][0];
			POSNEW_ARRAY[7][n][7] = POSNEW_SRVORDER_ARRAY[POSNEW_SRVORDER_ARRAY_POS][1];
		}	
	}
	
	$('#POSNEW_PUP_BottomSELECTWindow').toggle() 
}







function POSNEW_PRICELISTS_ARRAY_getJSON(){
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
        POSNEW_PRICELISTS_ARRAY =[];
        POSNEW_PRICELISTS_ARRAY = data;
        POSNEW_PRICELISTS_ARRAY_POS = 0; 
        
        //POSNEW_PRICELISTS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}





function POSNEW_PRICELISTS_ARRAY_BuildGrid(){
	var DivHtml = '';
	var currArrayLenght = POSNEW_PRICELISTS_ARRAY.length;
	if(currArrayLenght>0){POSNEW_PRICELISTS_ARRAY_POS=0;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="BottomSelectionContainerBlock" id="POSNEW_PRICELISTS_Btn'+n+'"   onClick="POSNEW_PRICELISTS_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+POSNEW_PRICELISTS_ARRAY[n][1]+'</a></div>';
	}	
	$('#POSNEW_PUP_BottomSELECTWindow').html(DivHtml);
	
	var newDivHeight = (currArrayLenght+1)*50+10 + 'px';
	$('#POSNEW_PUP_BottomSELECTWindow').css("height",newDivHeight);
	$('#POSNEW_PUP_BottomSELECTWindow').toggle() ;
}





function  POSNEW_PRICELISTS_ARRAY_SetSelectedGridPos(inVal){
	//alert('POSNEW_PRICELISTS_ARRAY_SetSelectedGridPos    '+inVal);
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	POSNEW_PRICELISTS_ARRAY_POS = inValint;
	//if there are orderlines in the order 
	if(POSNEW_ARRAY_POS>=0){
		POSNEW_ARRAY[7][POSNEW_ARRAY_POS][8] = POSNEW_PRICELISTS_ARRAY[POSNEW_PRICELISTS_ARRAY_POS][0];
	}
	$('#POSNEW_PUP_BottomSELECTWindow').toggle() ;
	POSNEW_ITEMS_ARRAY_getJSON();
}






function POSNEW_WAITERS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_30",jDataArr:myPostArr},
        success:function(data){
        POSNEW_WAITERS_ARRAY =[];
        POSNEW_WAITERS_ARRAY = data;
        POSNEW_WAITERS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}


function POSNEW_WAITERS_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#POSNEW_TopDivWaiters').html(DivHtml);
	
	DivHtml = '';
	var currArrayLenght = POSNEW_WAITERS_ARRAY.length;
	
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock50" id="POSNEW_WAITERS_Btn'+n+'"   onClick="POSNEW_WAITERS_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+POSNEW_WAITERS_ARRAY[n][1]+'</a></div>';
	}	
	$('#POSNEW_TopDivWaiters').html(DivHtml);
	if(currArrayLenght>0){  POSNEW_WAITERS_ARRAY_SetSelectedGridPos(0) ; }
}



function POSNEW_WAITERS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	POSNEW_WAITERS_ARRAY_POS = inValint;
	var POSNEW_WAITERS_JQBtn = '#POSNEW_WAITERS_Btn'+ inValStr; 
	$('#POSNEW_TopDivWaiters  .POSDivItemBlock50').removeClass("POSDivItemBlock50Selected");
	$(POSNEW_WAITERS_JQBtn).addClass( "POSDivItemBlock50Selected" );
	
	POSNEW_ARRAY[3] = POSNEW_WAITERS_ARRAY[POSNEW_WAITERS_ARRAY_POS][0];
	POSNEW_ARRAY[4] = POSNEW_WAITERS_ARRAY[POSNEW_WAITERS_ARRAY_POS][1];
}





function POSNEW_GROUPS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_50",jDataArr:myPostArr},
        success:function(data){
         POSNEW_GROUPS_ARRAY =[];
         POSNEW_GROUPS_ARRAY = data;
         POSNEW_GROUPS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}


function  POSNEW_GROUPS_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#POSNEW_TopDivGroups').html(DivHtml);
	
	DivHtml = '';
	var currArrayLenght =  POSNEW_GROUPS_ARRAY.length;
	if(currArrayLenght>0){ POSNEW_GROUPS_ARRAY_POS=1;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock" id="POSNEW_GROUPS_'+n+'" onClick="POSNEW_GROUPS_ARRAY_SetSelectedGridPos('+n+');" style="height:55px;border-color:#3399FF">';
		DivHtml += '<a>'+ POSNEW_GROUPS_ARRAY[n][1]+'</a></div>';
	}	
	
	$('#POSNEW_TopDivGroups').html(DivHtml);
}







function  POSNEW_GROUPS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	 POSNEW_GROUPS_ARRAY_POS = inValint;
	 POSNEW_CATS_ARRAY_getJSON();
}




function POSNEW_CATS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = POSNEW_GROUPS_ARRAY[POSNEW_GROUPS_ARRAY_POS][0];

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_52",jDataArr:myPostArr},
        success:function(data){
         POSNEW_CATS_ARRAY =[];
         POSNEW_CATS_ARRAY = data;
           var currArrayLenghtCats =  POSNEW_CATS_ARRAY.length;
     	   if(currArrayLenghtCats>0){ POSNEW_CATS_ARRAY_POS=0;}
         POSNEW_CATS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}



function  POSNEW_CATS_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#POSNEW_TopDivCategs').html(DivHtml);
	
	DivHtml = '';
	var currArrayLenght =  POSNEW_CATS_ARRAY.length;
	if(currArrayLenght>0){ POSNEW_CATS_ARRAY_POS=0;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock" id="POSNEW_CATS_'+n+'"  onClick="POSNEW_CATS_ARRAY_SetSelectedGridPos('+n+');" style="background-color:'+POSNEW_CATS_ARRAY[n][2]+'">';
		DivHtml += '<a>'+ POSNEW_CATS_ARRAY[n][1]+'</a></div>';
	}	
	$('#POSNEW_TopDivCategs').html(DivHtml);
}



function  POSNEW_CATS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	//if(inValint=''){inValint=0;}
	 POSNEW_CATS_ARRAY_POS = inValint;
	 POSNEW_ITEMS_ARRAY_getJSON();
}









function POSNEW_ITEMS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = POSNEW_CATS_ARRAY[POSNEW_CATS_ARRAY_POS][0];
	myPostArr[2] = POSNEW_PRICELISTS_ARRAY[POSNEW_PRICELISTS_ARRAY_POS][0];
	
	//alert('Chosen Prlistid:'+POSNEW_PRICELISTS_ARRAY[POSNEW_PRICELISTS_ARRAY_POS][0]+'   Name:'+POSNEW_PRICELISTS_ARRAY[POSNEW_PRICELISTS_ARRAY_POS][1])
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_54",jDataArr:myPostArr},
        success:function(data){
         POSNEW_ITEMS_ARRAY =[];
         POSNEW_ITEMS_ARRAY = data;
         POSNEW_ITEMS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}

/*     
 * POSNEW_ITEMS_ARRAY
 *                                      0                1                                  2                                           3                                4                  5                6                          7
     $sql10 = "SELECT t1.id, t1.`name`, IFNULL(t1.btncolor,'#eeeeec'), t1.portions, t1.fk_serveorder, t2.price, t1.isforsale , t3.autoremarks ,
                                          8                                                                   9
                   t4.id AS mmId , t4.multsremarks AS  mmMultsRemarks   
            FROM items t1 LEFT JOIN itemprices t2 ON (t1.id=t2.fk_items AND t2.fk_pricelists='$PriceListId') LEFT JOIN itemcats t3 ON t1.fk_itemcats=t3.id  
                LEFT JOIN mm t4 ON t1.fk_mm=t4.id  
            WHERE t1.isactive=1 AND t1.fk_itemcats='$selCatId' AND t1.id>1 
            ORDER BY t1.reppr,t1.`name`;   ";
 */






function  POSNEW_ITEMS_ARRAY_BuildGrid(){
	
	var DivHtml = '';
	$('#POSNEW_ItemsDiv').html(DivHtml);
	
	var currItemPortions = 0;
	DivHtml = '';
	var currArrayLenght =  POSNEW_ITEMS_ARRAY.length;
	if(currArrayLenght>0){ POSNEW_ITEMS_ARRAY_POS=1;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock" id="POSNEW_ITEMS_'+n+'"   onClick="POSNEW_ITEMS_ARRAY_SetSelectedGridPos('+n+');"  style="background-color:'+POSNEW_ITEMS_ARRAY[n][2]+'">';
		currItemPortions = parseInt(POSNEW_ITEMS_ARRAY[n][3], 10);
		if(currItemPortions<5 && currItemPortions>0){
			DivHtml += '<a>'+ POSNEW_ITEMS_ARRAY[n][1]+'</a><div class="POSDivItemBlockPortions" style="color:red;">'+POSNEW_ITEMS_ARRAY[n][3]+'</div>';
		}else{
			DivHtml += '<a>'+ POSNEW_ITEMS_ARRAY[n][1]+'</a><div class="POSDivItemBlockPortions">'+POSNEW_ITEMS_ARRAY[n][3]+'</div>';
		}
		
		if(POSNEW_ITEMS_ARRAY[n][6]=='0'){
			DivHtml += '<div class="POSDivItemBlockIsForSaleNo">.</div>';
		}
		
		DivHtml += '</div>';
		
	}	
	$('#POSNEW_ItemsDiv').html(DivHtml);
	POSNEW_ARRAY_POS = -1;
}





function  POSNEW_ITEMS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	POSNEW_ITEMS_ARRAY_POS = inValint;
	
	if(POSNEW_ITEMS_ARRAY[POSNEW_ITEMS_ARRAY_POS][6]=='1'){
	
	
	 var currOrderLine = [];
	 currOrderLine[0] =  '-1';
	 currOrderLine[1] =  POSNEW_ITEMS_ARRAY[POSNEW_ITEMS_ARRAY_POS][0];
	 currOrderLine[2] =  POSNEW_ITEMS_ARRAY[POSNEW_ITEMS_ARRAY_POS][1];
	 currOrderLine[3] =  '1';
	 currOrderLine[4] =  POSNEW_ITEMS_ARRAY[POSNEW_ITEMS_ARRAY_POS][5];
	 currOrderLine[5] =  '1';
	 currOrderLine[6] =  POSNEW_ITEMS_ARRAY[POSNEW_ITEMS_ARRAY_POS][4];	
	 currOrderLine[7] =  '';
	 var POSNEW_SRVORDER_ARRAY_length = POSNEW_SRVORDER_ARRAY.length;
		 for (var srvOrdIdx=0; srvOrdIdx< POSNEW_SRVORDER_ARRAY_length; srvOrdIdx++) {
			 if(POSNEW_SRVORDER_ARRAY[srvOrdIdx][0] == POSNEW_ITEMS_ARRAY[POSNEW_ITEMS_ARRAY_POS][4]){
				 currOrderLine[7] =POSNEW_SRVORDER_ARRAY[srvOrdIdx][1];
				 break;
			 }
		 }
	 currOrderLine[8] =  POSNEW_PRICELISTS_ARRAY[POSNEW_PRICELISTS_ARRAY_POS][0];
	 currOrderLine[9] = POSNEW_ITEMS_ARRAY[POSNEW_ITEMS_ARRAY_POS][8];
	 currOrderLine[10] =  [];
	 currOrderLine[11] = POSNEW_ITEMS_ARRAY[POSNEW_ITEMS_ARRAY_POS][9];
	 
	 
	 POSNEW_ARRAY[7].push(currOrderLine);
	 
	 var POSNEW_ARRAY_LinesLength = POSNEW_ARRAY[7].length;
	 POSNEW_ARRAY_POS = POSNEW_ARRAY_LinesLength-1;
	 POSNEW_ARRAY_SetSelectedGridPos(POSNEW_ARRAY_POS);
	 
	 
		
	 POSNEW_ARRAY_BuildGrid();
	 $('#POSNEW_DivOrderlines').scrollTop(2000);
	 
	 if(POSNEW_ITEMS_ARRAY[POSNEW_ITEMS_ARRAY_POS][7]=='1'){
		 //Auto Open Remarks Screen
		 var POSNEW_ARRAY_LinesLength = POSNEW_ARRAY[7].length;
			if(POSNEW_ARRAY_LinesLength>0){
				$("#MenuContainer").hide();
				//$('#pos_new').hide();
				$('#pos_newremarks').show();
				POSNEWREMARKS_Init();
			}
		 
	 }
	 
	 
	}//end if for sale
}
















function POSNEW_ARRAY_getJSON(){
	/*
	POSNEW_ARRAY_POS = (-1);
	POSNEW_DETAIL_ARRAY_ZERO_Init();
	POSNEW_DETAIL_ARRAY_DisplayData();
	
	
	POSNEW_ARRAY_POS = (-1);
	$('#POSNEW_SelTblName').html('');
	$('#POSNEW_SelTbltotal').html('0.00');
	$('#POSNEW_SelTbltotalBeginTime').html('--:--');
	$('#POSNEW_SelTbltotalBalance').html('0.00');
	$('#POSNEW_SelTblAnalysis').html('');
	
	
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#POSNEW_posts').val();
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_00",jDataArr:myPostArr},
        success:function(data){
        	POSNEW_ARRAY =[];
        	POSNEW_ARRAY = data;
        	POSNEW_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
    
    */
}






function POSNEW_ARRAY_BuildGrid(){

	   var DivHtml = '';

       DivHtml +='<div class="POSDivTable" >';
       
       
       /*
       DivHtml +='<div class="POSDivTabletr">';
       DivHtml +='<div class="GPOSDivTableth" >'+   (POSNEW_ARRAY[2]).substr(11, 5)  +'</div>'; ;
       DivHtml +='<div class="GPOSDivTableth" > </div>';
       DivHtml +='<div class="GPOSDivTableth" >'+POSNEW_ARRAY[4]+'</div>';
       DivHtml +='<div class="GPOSDivTableth"  style="min-width:60px;">Active</div>'; 
       DivHtml += '</div>';  //end tr
       */
       
       var POSNEW_ARRAY_LinesLength = POSNEW_ARRAY[7].length;
       for(var n=0;n<POSNEW_ARRAY_LinesLength;n++){
    	   
            DivHtml +='<div id="POSNEW_DivOrderlines_Line'+n+'"  class="POSDivTabletr"  onclick="POSNEW_ARRAY_SetSelectedGridPos('+n+');">';
            DivHtml +='<div class="POSDivTabletd"  style="text-align:center;" >'+ ((POSNEW_ARRAY[7][n][3]).toString()) +'</div>';
            DivHtml +='<div class="POSDivTabletd"  style="text-align:left;" >'+((POSNEW_ARRAY[7][n][2]).toString()) +'</div>';
            DivHtml +='<div class="POSDivTabletd"  style="text-align:right;" >'+((POSNEW_ARRAY[7][n][4]).toString()) +'</div>';
            DivHtml += '</div>';  //end tr
            
            
            var  currRemLinesArrSize =  POSNEW_ARRAY[7][n][10].length;
                   
          //  if(currRemLinesArrSize>0){  alert(print_r( POSNEW_ARRAY[7][n][10]));  }
            
            
            for(var rl=0;rl<currRemLinesArrSize;rl++){
	            DivHtml +='<div class="POSDivTabletr" >';
	            DivHtml +='<div class="POSDivTabletd"  style="text-align:center;" > </div>';
	            DivHtml +='<div class="POSDivTabletd"  style="text-align:left;" >'+((POSNEW_ARRAY[7][n][10][rl][1]).toString()) +'</div>';
	            DivHtml +='<div class="POSDivTabletd"  style="text-align:right;" >'+((POSNEW_ARRAY[7][n][10][rl][3]).toString()) +'</div>';
	            DivHtml += '</div>';  //end tr
            }//end for rl
              
        }//end for n
	     DivHtml += '</div>';  //end table
   
	   
	   
	   $('#POSNEW_DivOrderlines').html(DivHtml);
	   POSNEW_ARRAY_SetSelectedGridPos(POSNEW_ARRAY_POS);

	   
	   POSNEW_ARRAY_CalculateTotal();
}





function POSNEW_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	if(inValint>=0){
		inValStr = inVal.toString();
		POSNEW_ARRAY_POS = inValint;
	
		var JQcurrSelTblDivId = '#POSNEW_DivOrderlines_Line'+inValStr;
		$('#POSNEW_DivOrderlines .POSDivTabletr').removeClass("POSDivTabletrSelected");
		$(JQcurrSelTblDivId).addClass('POSDivTabletrSelected');
		
	}
}





function POSNEW_ARRAY_ZERO_Init(){

	POSNEW_ARRAY[0] = '-1';  //orderId
	POSNEW_ARRAY[1] ='----/--/-- --:--:--'; //orderDttm
	POSNEW_ARRAY[2] ='1';   // orderStage
	POSNEW_ARRAY[3] ='-1'; // orderWaiterId
	POSNEW_ARRAY[4] ='NONE'; //orderWaiterName
	POSNEW_ARRAY[5] =''; //NULL
	POSNEW_ARRAY[6] =''; //NULL
	POSNEW_ARRAY[7] =[];
	POSNEW_ARRAY[8] ='NONE';
	POSNEW_ARRAY[9] =POSNEW_PASSED_CUSTOMERID;
	
	/*
	POSNEW_ARRAY[8] ='1';   //CUSTID   
	POSNEW_ARRAY[9] ='NONE';   //CUSTNAME     
	POSNEW_ARRAY[10] ='';   //UserTypedNotes   
	POSNEW_ARRAY[11] = '0';  // FutureDttm   
	POSNEW_ARRAY[12] = '0';     //PickedByCustomer
	POSNEW_ARRAY[13] = getCurrentLocalHumanDateTime();   
	*/
	
	POSNEW_UserTypedNotes='';
	POSNEW_isFututeDttm='0';
	
	
	
	var POSNEW_PUP_FutureOrderCurrDt  = getCurrentLocalHumanDate(); 
	var POSNEW_PUP_FutureOrderCurrDttm  = getCurrentLocalHumanDateTime(); 
	var POSNEW_PUP_FutureOrderCurrTm  = getCurrentLocalHumanTime();
	$('#POSNEW_PUP_FURUTEDATE_inputval').val(POSNEW_PUP_FutureOrderCurrDt);
	$('#POSNEW_PUP_FURUTETIME_inputval').val(POSNEW_PUP_FutureOrderCurrTm);
	$('#ITEMS_PUP_FUTURECHECKOK').prop('checked', false);
	
	POSNEW_FututeDttm = convertHumanToMySqlDateTime(POSNEW_PUP_FutureOrderCurrDttm+':00');
	
	
	
	POSNEW_PickeByCustomer = '0';
	$('#POSNEW_SELECT_PUPOrderPickedBy').val('0');
	 
}




function POSNEW_ARRAY_CalculateTotal(){
	var currTotal =0;
	
	//alert(print_r(POSNEW_ARRAY[7]));
	
	var currOLsArrLenght = POSNEW_ARRAY[7].length;
	for (var ol=0; ol< currOLsArrLenght; ol++) {
		currTotal += parseFloat(POSNEW_ARRAY[7][ol][4] );
		var currREMLsArrLenght = POSNEW_ARRAY[7][ol][10].length;
		for (var reml=0; reml< currREMLsArrLenght; reml++) {
			currTotal += parseFloat(POSNEW_ARRAY[7][ol][10][reml][3] );
		}
	}
	currTotal = currTotal.toFixed(2);
	//alert(currTotal);
	
	$('#POSNEW_TopDivTotalsNum').html(currTotal);
	POSNEW_ARRAY_currTOTAL = currTotal;
	POSNEWPOPPAY_ARRAY_PASSED_Total = currTotal;
}





function POSNEW_ARRAY_QtyAdd(){
	var currQty = POSNEW_ARRAY[7][POSNEW_ARRAY_POS][3];
	var newQty = parseFloat(currQty) +1;
	POSNEW_ARRAY[7][POSNEW_ARRAY_POS][3]=newQty.toString();

	 var currPrice = parseFloat(POSNEW_ARRAY[7][POSNEW_ARRAY_POS][4]).toFixed(2);
	 var newPrice = (parseFloat(newQty * currPrice/currQty)).toFixed(2);	 
	 POSNEW_ARRAY[7][POSNEW_ARRAY_POS][4]=newPrice.toString();

	 
	 
	 if(POSNEW_ARRAY[7][POSNEW_ARRAY_POS][11]=='1'){
		 var currREMLsArrLenght = POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10].length;
			for (var reml=0; reml< currREMLsArrLenght; reml++) {
				var currRLPrice = parseFloat( POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10][reml][3] );
				var newRLPrice = parseFloat(newQty * currRLPrice/currQty).toFixed(2);
				POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10][reml][3] = newRLPrice;
				POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10][reml][2] = newQty;
			}
	 }
	
	 
		
	POSNEW_ARRAY_BuildGrid();
}



function POSNEW_ARRAY_QtyMinus(){
	var currQty = parseFloat(POSNEW_ARRAY[7][POSNEW_ARRAY_POS][3]);
	var newQty = parseFloat(currQty) -1;
	if(newQty<1){newQty=1;}
	POSNEW_ARRAY[7][POSNEW_ARRAY_POS][3]=newQty.toString();
	
	 var currPrice = parseFloat(POSNEW_ARRAY[7][POSNEW_ARRAY_POS][4]).toFixed(2);
	 var newPrice = (parseFloat(newQty * currPrice/currQty)).toFixed(2);
	 POSNEW_ARRAY[7][POSNEW_ARRAY_POS][4]=newPrice.toString();
	 
	 
	 if(POSNEW_ARRAY[7][POSNEW_ARRAY_POS][11]=='1'){
		 var currREMLsArrLenght = POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10].length;
			for (var reml=0; reml< currREMLsArrLenght; reml++) {
				var currRLPrice = parseFloat( POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10][reml][3] );
				var newRLPrice = parseFloat(newQty * currRLPrice/currQty).toFixed(2);
				POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10][reml][3] = newRLPrice;
				POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10][reml][2] = newQty;
			}
	 }
		
	POSNEW_ARRAY_BuildGrid();
}




function POSNEW_ARRAY_BtnTrash(){
	POSNEW_ARRAY[7].splice(POSNEW_ARRAY_POS,1);
	
	 var POSNEW_ARRAY_LinesLength = POSNEW_ARRAY[7].length;
	 POSNEW_ARRAY_POS = POSNEW_ARRAY_LinesLength-1;
	 POSNEW_ARRAY_SetSelectedGridPos(POSNEW_ARRAY_POS);
	 
	POSNEW_ARRAY_BuildGrid();
	
}





function  POSNEW_BtnChangeItemLinePrice(){
	$('#POSNEW_PUP_TopTitle').html('Αλλαγή Αξίας Γραμμής');
	$('#POSNEW_PUP_InputTitle').html('Νέα Αξίας Γραμμής');
	var currLinePrice = 0;
	currLinePrice = parseFloat(POSNEW_ARRAY[7][POSNEW_ARRAY_POS][4])
	var currREMLsArrLenght = POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10].length;
		for (var reml=0; reml< currREMLsArrLenght; reml++) {
			currLinePrice += parseFloat( POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10][reml][3] );
		}
	
	var currLinePriceSTR = currLinePrice.toFixed(2);
	$('#POSNEW_PUP_inputval').val(currLinePriceSTR);


	$('#POSNEW_PopUpWindow').show();;
	$('#POSNEW_PUP_CancelBtn').unbind("click").click(function(event){ $("#POSNEW_PopUpWindow").hide();;});
	$('#POSNEW_PUP_TopCloseID').unbind("click").click(function(event){ $("#POSNEW_PopUpWindow").hide();;});
	$('#POSNEW_PUP_OkBtn').unbind("click").click(function(event){ POSNEW_BtnChangeItemLinePrice_ToArray();  $("#POSNEW_PopUpWindow").hide();;});

}



function POSNEW_BtnChangeItemLinePrice_ToArray(){
	var OkToGo =1;
	var typedVal = validatefixNum( $('#POSNEW_PUP_inputval').val() );
	var typedValFloat = parseFloat(typedVal);
	if(typedValFloat<0){ OkToGo =0;   alert("Λάθος Τιμή");}
	if(CURRUSERLEVEL<3){ OkToGo =0;   alert("User Rights NotSet!");}
	if(OkToGo==1){
		 var typedPrice = typedValFloat.toFixed(2);
		 POSNEW_ARRAY[7][POSNEW_ARRAY_POS][4] = typedPrice;
		 var currREMLsArrLenght = POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10].length;
			for (var reml=0; reml< currREMLsArrLenght; reml++) {
				POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10][reml][3] = '0';
			}
		 POSNEW_ARRAY_BuildGrid();
	}
}





//*******************************************************  POSNEW_BtnOrderNotesBottom(); 




function POSNEW_BtnOrderNotesBottom(){
	$('#POSNEW_PUPOrderNotes_TopTitle').html('Σχόλια Παραγγελίας:');
	$('#POSNEW_PUPOrderNotes_Notes').val('');
	

	$('#POSNEW_PopUpOrderNotesWindow').show();;
	$('#POSNEW_PUPOrderNotes_CancelBtn').unbind("click").click(function(event){ $("#POSNEW_PopUpOrderNotesWindow").hide();});
	$('#POSNEW_PUPOrderNotes_TopCloseID').unbind("click").click(function(event){ $("#POSNEW_PopUpOrderNotesWindow").hide();});
	$('#POSNEW_PUPOrderNotes_OkBtn').unbind("click").click(function(event){ POSNEW_BtnOrderNotesBottom_ToArray();  $("#POSNEW_PopUpOrderNotesWindow").hide();});
	
}



function POSNEW_BtnOrderNotesBottom_ToArray(){
	POSNEW_UserTypedNotes = validatefix( $('#POSNEW_PUPOrderNotes_Notes').val() );
	//alert(POSNEW_UserTypedNotes);
}





//*******************************************************  POSNEW_BtnClockBottom(); 




function POSNEW_BtnClockBottom(){
	//alert('POSNEW_BtnClockBottom GO!');
	$('#POSNEW_PUP_FutureOrderTopTitle').html('Προγραμματισμός  Παραγγελίας:');
	
	
	var POSNEW_PUP_FutureOrderCurrDt  = getCurrentLocalHumanDate(); 
	var POSNEW_PUP_FutureOrderCurrDttm  = getCurrentLocalHumanDateTime(); 
	var POSNEW_PUP_FutureOrderCurrTm  = getCurrentLocalHumanTime();
	
	
	$('#POSNEW_PUP_FURUTEDATE_inputval').val(POSNEW_PUP_FutureOrderCurrDt);
	$('#POSNEW_PUP_FURUTETIME_inputval').val(POSNEW_PUP_FutureOrderCurrTm);
	$('#ITEMS_PUP_FUTURECHECKOK').prop('checked', false);
	

	
	
	$('#POSNEW_PopUpWindowFutureOrder').show();
	//$('#POSNEW_PopUpOrderNotesWindow').show();;
	$('#POSNEW_PUP_FutureOrdeCancelBtn').unbind("click").click(function(event){ $("#POSNEW_PopUpWindowFutureOrder").hide();});
	$('#POSNEW_PUP_FutureOrderTopCloseID').unbind("click").click(function(event){ $("#POSNEW_PopUpWindowFutureOrder").hide();});
	$('#POSNEW_PUP_FutureOrdeOkBtn').unbind("click").click(function(event){POSNEW_BtnClockBottom_SaveToRAM();  $("#POSNEW_PopUpWindowFutureOrder").hide();});	
}



function POSNEW_BtnClockBottom_SaveToRAM(){
	POSNEW_isFututeDttm='0';
	POSNEW_FututeDttm = '0';
	
	
	var POSNEW_PUP_FutureOrderCurrDttm  =  getCurrentLocalMySqlDateTime(); 
	var POSNEW_PUP_FutureOrderUSERtypedDttm =   validatefix(  convertHumanToMySqlDateTime(  $('#POSNEW_PUP_FURUTEDATE_inputval').val() + ' '+  $('#POSNEW_PUP_FURUTETIME_inputval').val() + ':00' ));
	
	var currDttmJS = new Date(POSNEW_PUP_FutureOrderCurrDttm).getTime() / 1000;
	var UserDttmJS = new Date(POSNEW_PUP_FutureOrderUSERtypedDttm).getTime() / 1000;
	var TypedDttmDiff = UserDttmJS - currDttmJS;
	
	//alert('currDttmJS:'+currDttmJS+'       UserDttmJS:  '+UserDttmJS+'          TypedDttmDiff:'+TypedDttmDiff);
	
	if(TypedDttmDiff<=600){  alert('Λιγότερο από 10 Λεπτά!');  }
	
	if($('#ITEMS_PUP_FUTURECHECKOK').prop("checked") && TypedDttmDiff>600){
		POSNEW_isFututeDttm='1';
		POSNEW_FututeDttm =   validatefix(  convertHumanToMySqlDateTime(  $('#POSNEW_PUP_FURUTEDATE_inputval').val() + ' '+  $('#POSNEW_PUP_FURUTETIME_inputval').val() + ':00' ));
	}
	//alert(POSNEW_UserTypedNotes);
}



//***********************************************************************************************

//   POSNEW_BtnPickedByWhom();




function POSNEW_BtnPickedByWhom(){
	//alert('POSNEW_BtnPickedByWhom GO!');
	
	$('#POSNEW_PopUpOrderPickedByWindow').show();
	//$('#POSNEW_PopUpOrderNotesWindow').show();;
	$('#POSNEW_PUPOrderPickedBy_CancelBtn').unbind("click").click(function(event){ $("#POSNEW_PopUpOrderPickedByWindow").hide();});
	$('#POSNEW_PUPOrderPickedBy_TopCloseID').unbind("click").click(function(event){ $("#POSNEW_PopUpOrderPickedByWindow").hide();});
	$('#POSNEW_PUPOrderPickedBy_OkBtn').unbind("click").click(function(event){POSNEW_BtnPickedByWhom_SaveToRAM();  $("#POSNEW_PopUpOrderPickedByWindow").hide();});	
}



function POSNEW_BtnPickedByWhom_SaveToRAM(){
	POSNEW_PickeByCustomer = '0';
	POSNEW_PickeByCustomer =  $('#POSNEW_SELECT_PUPOrderPickedBy').val();
}






//*************************************************************************************************


function POSNEW_BtnChangeItemLineQtyPrice(){
	$('#POSNEW_PUP_QTYTopTitle').html('Αλλαγή Αξίας Γραμμής');
	var currLineQty = 1;
	currLineQty = parseFloat(POSNEW_ARRAY[7][POSNEW_ARRAY_POS][3]);
	
	var currLinePrice = 0;
	currLinePrice = parseFloat(POSNEW_ARRAY[7][POSNEW_ARRAY_POS][4])
	var currREMLsArrLenght = POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10].length;
		for (var reml=0; reml< currREMLsArrLenght; reml++) {
			currLinePrice += parseFloat( POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10][reml][3] );
	}
	var currLineItemPrice = currLinePrice/currLineQty;	
		
	var currLineQtySTR = currLineQty.toFixed(3);
	$('#POSNEW_PUP_QTYqtyval').val(currLineQtySTR);	
	var currLineItemPriceSTR = currLineItemPrice.toFixed(2);
	$('#POSNEW_PUP_QTYitemval').val(currLineItemPriceSTR);
	var currLinePriceSTR = currLinePrice.toFixed(2);
	$('#POSNEW_PUP_QTYtotalval').val(currLinePriceSTR);

	
	$('#POSNEW_PUP_QTYqtyval').unbind('blur').blur(function(event) {
		currLineQty = parseFloat(  validatefixNum( $('#POSNEW_PUP_QTYqtyval').val()  ));   
		if(currLineQty<=0){currLineQty = 1;}
		currLineQtySTR = currLineQty.toFixed(3);
		$('#POSNEW_PUP_QTYqtyval').val(currLineQtySTR);
		
		currLineItemPrice =  parseFloat(  validatefixNum( $('#POSNEW_PUP_QTYitemval').val()  )); 
		if(currLineItemPrice<=0){currLineItemPrice = 1;}
		currLineItemPriceSTR = currLineItemPrice.toFixed(2);
		
		currLinePrice =  currLineQty*currLineItemPrice;
		currLinePriceSTR = currLinePrice.toFixed(2);
		$('#POSNEW_PUP_QTYtotalval').val(currLinePriceSTR);
	});
	

	$('#POSNEW_PUP_QTYitemval').unbind('blur').blur(function(event) {
		currLineQty = parseFloat(  validatefixNum( $('#POSNEW_PUP_QTYqtyval').val()  ));  
		if(currLineQty<=0){currLineQty = 1;}
		currLineQtySTR = currLineQty.toFixed(3);
			
		currLineItemPrice =  parseFloat(  validatefixNum( $('#POSNEW_PUP_QTYitemval').val()  ));   
		if(currLineItemPrice<=0){currLineItemPrice = 1;}
		currLineItemPriceSTR = currLineItemPrice.toFixed(2);
		$('#POSNEW_PUP_QTYitemval').val(currLineItemPriceSTR);
		
		currLinePrice =  currLineQty*currLineItemPrice;
		currLinePriceSTR = currLinePrice.toFixed(2);
		$('#POSNEW_PUP_QTYtotalval').val(currLinePriceSTR);
	});
	
	
	
	$('#POSNEW_PUP_QTYtotalval').unbind('blur').blur(function(event) {
		currLineQty = parseFloat(  validatefixNum( $('#POSNEW_PUP_QTYqtyval').val()  ));  
		if(currLineQty<=0){currLineQty = 1;}
	
			
		currLineItemPrice =  parseFloat(  validatefixNum( $('#POSNEW_PUP_QTYitemval').val()  )); 
		if(currLineItemPrice<=0){currLineItemPrice = 1;}
		currLineItemPriceSTR = currLineItemPrice.toFixed(2);
		
		currLinePrice = parseFloat(  validatefixNum( $('#POSNEW_PUP_QTYtotalval').val()  )); 
		currLinePriceSTR = currLinePrice.toFixed(2);
		$('#POSNEW_PUP_QTYtotalval').val(currLinePriceSTR);
		
		currLineQty = currLinePrice/currLineItemPrice ; 
		currLineQtySTR = currLineQty.toFixed(3);
		$('#POSNEW_PUP_QTYqtyval').val(currLineQtySTR);
		
	});
	
	$('#POSNEW_PUP_QTYWindow').show();;
	$('#POSNEW_PUP_QTYCancelBtn').unbind("click").click(function(event){ $("#POSNEW_PUP_QTYWindow").hide();});
	$('#POSNEW_PUP_QTYTopCloseID').unbind("click").click(function(event){ $("#POSNEW_PUP_QTYWindow").hide();});
	$('#POSNEW_PUP_QTYOkBtn').unbind("click").click(function(event){ POSNEW_BtnChangeItemLineQtyPrice_ToArray();  $("#POSNEW_PUP_QTYWindow").hide();});
	

}



function POSNEW_BtnChangeItemLineQtyPrice_ToArray(){
	var OkToGo = 1;
	var typedQTY = validatefixNum( $('#POSNEW_PUP_QTYqtyval').val() );
	var typedTotalPrice = validatefixNum( $('#POSNEW_PUP_QTYtotalval').val() );
	var typedQTYFLOAT = parseFloat(typedQTY);
	var typedTotalPriceFLOAT = parseFloat(typedTotalPrice);
	if(typedQTYFLOAT<0 || typedTotalPriceFLOAT<0){OkToGo = 0;  alert("Λάθος Τιμές");}
	if(CURRUSERLEVEL<3){OkToGo = 0;  alert("User Rights Not Set");}
	
	if(OkToGo == 1){
		 var userQTY = typedQTYFLOAT.toFixed(3);
		 var userPrice = typedTotalPriceFLOAT.toFixed(2);
		 POSNEW_ARRAY[7][POSNEW_ARRAY_POS][3] = userQTY;
		 POSNEW_ARRAY[7][POSNEW_ARRAY_POS][4] = userPrice;
		 var currREMLsArrLenght = POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10].length;
			for (var reml=0; reml< currREMLsArrLenght; reml++) {
				POSNEW_ARRAY[7][POSNEW_ARRAY_POS][10][reml][3] = '0';
			}
		 POSNEW_ARRAY_BuildGrid();
	}
}






function POSNEW_ARRAY_OkBtnGoJSON(){
	
	var myPostArr= [];	
	myPostArr[0] = [];
	myPostArr[0][0] = POSNEW_PASSED_ACCID; //accId
	myPostArr[0][1] = POSNEW_PASSED_ACCNAME;   //accName
	myPostArr[0][2] = '1';  //accStage
	myPostArr[0][3] = '';  //accDttm
	myPostArr[0][4] = POSNEW_PASSED_TBLID;  //TblId
	myPostArr[0][5] = POSNEW_WAITERS_ARRAY[POSNEW_WAITERS_ARRAY_POS][0];   //chargeWaiterId
	myPostArr[0][6] = '';  //AccTotal
	myPostArr[0][7] = '';  //AccBal
	myPostArr[0][8] = POSNEW_PASSED_CUSTOMERID;  //CustId
	myPostArr[0][9] = POSNEW_PASSED_ACCNAME;  //CustName
	myPostArr[0][10] = POSNEW_UserTypedNotes;  //UserTypedNotes
	myPostArr[0][11] = POSNEW_isFututeDttm;  //UserTypedNotes
	myPostArr[0][12] =  POSNEW_PickeByCustomer;
	myPostArr[0][13]  = POSNEW_FututeDttm;
	myPostArr[0][14] = POSNEW_WAITERS_ARRAY[POSNEW_WAITERS_ARRAY_POS][1];   //chargeWaiterName
	myPostArr[0][15] = USER_ID;      //added 2023-08-21
		
		
		
	myPostArr[1] = [];
	
	
	//alert('POSNEW_PARGROUPS_ARRAY_ID:'+POSNEW_PARGROUPS_ARRAY_ID) ;
	
	myPostArr[2] = [];    
	myPostArr[2][0] = POSNEW_PARGROUPS_ARRAY_ID;
	myPostArr[2][1] = '-1'
		
		
		
		
	//alert(print_r(POSNEW_ARRAY));
	//Fix If empty array on OrderlineRemarks
    	 var POSNEW_ARRAY_OrderLines_Length = POSNEW_ARRAY[7].length;
    	 for(var ol=0;ol<POSNEW_ARRAY_OrderLines_Length;ol++){
    		 var POSNEW_ARRAY_OrderLineRemarks_Length = POSNEW_ARRAY[7][ol][10].length;
    		 if(POSNEW_ARRAY_OrderLineRemarks_Length==0){ POSNEW_ARRAY[7][ol][10]="NONE"}
    	 }//end for ol
 	   
    	 
    	 //IF THERE ARE ORDERLINES
    	 if(POSNEW_ARRAY_OrderLines_Length>0){
    			(myPostArr[1]).push(POSNEW_ARRAY);
    			myPostArr[3] = "NONE";
    			myPostArr[4] = "NONE";
    			myPostArr[5] = USER_ID;
    			myPostArr[6] = POSNEW_PASSED_CUSTOMERID;
    			
    			//alert(print_r(myPostArr));
    			
    			return  $.ajax({
    		        type:'POST',
    		        url:'jdatain.php',
    		        dataType: "json",
    		        data:{param:"001_10",jDataArr:myPostArr},
    		        success:function(data){
    		        	//POSNEW_WAITERS_ARRAY =[];
    		        	//POSNEW_SRVORDER_ARRAY = data;
    		            // POSNEW_SRVORDER_ARRAY_BuildGrid();
    		        	POSNEWPOPPAY_ARRAY_PASSED_AccId = data[3];
    		        	POSNEWPOPPAY_ARRAY_PASSED_Total =  data[4];
    		        	
    		        	
    		        },
    			    error: function( jqXhr, textStatus, errorThrown ){
    			        alert('Ajax Data Error 001_10!');
    			    }
    		    });
    		 
    		 
    	 }else{
    		 return false;
    	 }
	
	


}










function POSNEW_BtnLastCustomerOrder(){
	//alert('Under Construction!!!!')
	
	 $.when(POSNEW_BtnLastCustomerOrder_getJSON()).done(function(){
			 // ITEMCATS_ARRAY_getJSON();
	   }); 
	
	
	
}




function POSNEW_BtnLastCustomerOrder_getJSON(){
	

	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = POSNEW_PASSED_CUSTOMERID; 
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_60",jDataArr:myPostArr},
        success:function(data){
        	
        	//alert(print_r(POSNEW_ARRAY[7]));
        	//alert(print_r(data));    	
        	//(POSNEW_ARRAY[7]).push(data);
        	   var dataArrLength = data.length;
               for(var n=0;n<dataArrLength;n++){
            	   (POSNEW_ARRAY[7]).push(data[n]);
               }
        	
        	//alert(print_r(POSNEW_ARRAY[7]));
        	
        	
        	POSNEW_ARRAY_BuildGrid();

        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error 001_10!');
	    }
    });
	
	
}












//************************************************************************
//POSNEW_PARGROUPS_ARRAY_getJSON

function POSNEW_PARGROUPS_ARRAY_getJSON(){
	return  $.ajax({
  type:'POST',
  url:'jresponder.php',
  dataType: "json",
  data:{param:"001_85",jDataArr:{}},
  success:function(data){
  POSNEW_PARGROUPS_ARRAY =[];
  POSNEW_PARGROUPS_ARRAY = data;
  POSNEW_PARGROUPS_ARRAY_POS = 0; 
  POSNEW_PARGROUPS_ARRAY_ID = '0';
  
  //POSNEW_PARGROUPS_ARRAY_BuildGrid();
  },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
});

}



function POSNEW_PARGROUPS_ARRAY_BuildGrid(){
	var DivHtml = '';
	var currArrayLenght = POSNEW_PARGROUPS_ARRAY.length;
	if(currArrayLenght>0){
		POSNEW_PARGROUPS_ARRAY_POS=0;
		 POSNEW_PARGROUPS_ARRAY_ID = '0';
		 }
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="BottomSelectionContainerBlock" id="POSNEW_PARGROUPS_Btn'+n+'"   onClick="POSNEW_PARGROUPS_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+POSNEW_PARGROUPS_ARRAY[n][1]+'</a></div>';
	}	
	$('#POSNEW_PUP_BottomSELECTWindowParGroup').html(DivHtml);
	
	var newDivHeight = (currArrayLenght+1)*50+10 + 'px';
	$('#POSNEW_PUP_BottomSELECTWindowParGroup').css("height",newDivHeight);
	//$('#POSNEW_PUP_BottomSELECTWindow').css("right",'180px;');
	$('#POSNEW_PUP_BottomSELECTWindowParGroup').toggle() 
}





function  POSNEW_PARGROUPS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	POSNEW_PARGROUPS_ARRAY_POS = inValint;
	POSNEW_PARGROUPS_ARRAY_ID = POSNEW_PARGROUPS_ARRAY[POSNEW_PARGROUPS_ARRAY_POS][0];
	
	
	
	
	$('#POSNEW_PUP_BottomSELECTWindowParGroup').toggle() 
}







