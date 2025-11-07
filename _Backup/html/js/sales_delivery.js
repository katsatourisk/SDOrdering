//Copyright Droggitis IT Systems


var SALES2_ARRAY = [];
var SALES2_ARRAY_POS ='-1';
var SALES2_ARRAY_ACCID ='-2';
var SALES2_ARRAY_TBLID ='-2';



var SALES2_DETAIL_ARRAY = [];


var SALES2_WAITERS_ARRAY = [];
var SALES2_WAITERS_ARRAY_POS ='-1';
var SALES2_WAITERS_ARRAY_ID ='-1';


var ISDELIVERY_EXTRAORDER = '0';
var INTERVAL2_OKTOGO = 1;



var SALES2_PARGROUPS_ARRAY =[];
var SALES2_PARGROUPS_ARRAY_POS = '0';
var SALES2_PARGROUPS_ARRAY_ID = '0';



$(document).ready(function(){
	INTERVAL2_OKTOGO = 1;

	$('#SALES2_OkBtn').dblclick(false);
	$('#SALES2_OkBtn').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
			SALES2_PARGROUPS_ARRAY_POS = '0';
		    SALES2_PARGROUPS_ARRAY_ID = '0';
		    SALES2_ARRAY_OkBtn();
		});
		
	
	
	$('#SALES2_BtnSelectParGroup').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		SALES2_PARGROUPS_ARRAY_BuildGrid();
		 
	});
	
	
	
	$('#SALES2_BtnRefresh').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  $.when(SALES2_WAITERS_ARRAY_getJSON()).done(function(){
			    SALES2_ARRAY_FixFutureOrders();
		   });  
		});

	
	
	
	$('#SALES2_BtnReceipt').dblclick(false);
	$('#SALES2_BtnReceipt').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  SALES2_ARRAY_ReceiptBtn();
		});
	
	

	
	
	
	
	
	$('#SALES2_BtnAdd').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		    $('#CUSTDATA_SearchFilter').val('');
			POSNEW_PASSED_ACCID = SALES2_ARRAY_ACCID;
			POSNEW_PASSED_ACCNAME = 'DELIVERY';
			POSNEW_PASSED_TBLID	= SALES2_ARRAY_TBLID;
			ISDELIVERY_EXTRAORDER ='0';
			tab001_02();
		});
	
	
	
	$('#SALES2_BtnAddExtraOrder').unbind("click").click(function(event) {
			 var CurrClickTimeStamp = new Date().getTime();
			  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
			  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
			if(parseInt(SALES2_ARRAY[1][SALES2_ARRAY_POS][5])<1){
				alert('Επιλέξτε Παραγγελία!');
			}else{
				POSNEW_PASSED_ACCID = SALES2_ARRAY[1][SALES2_ARRAY_POS][5];
				POSNEW_PASSED_ACCNAME = 'DELIVERY';
				POSNEW_PASSED_TBLID	= SALES2_ARRAY_TBLID;
				
				POSNEW_PASSED_CUSTOMERID = SALES2_ARRAY[1][SALES2_ARRAY_POS][9];
				POSNEW_PASSED_CUSTOMERNAME = SALES2_ARRAY[3][SALES2_ARRAY_POS][1];
				ISDELIVERY_EXTRAORDER ='1';
				tab001_02();
			}
	});
	
	
	
	
	
	
	$('#SALES2_BtnPrintDeliveryNote').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
			if(parseInt(SALES2_ARRAY[1][SALES2_ARRAY_POS][5])<1){
				alert('Επιλέξτε Παραγγελία!');
			}else{
				SALES2_ARRAY_PrintDeliveryNoteBtn();
			}
	});
	
	
	
	
	$('#SALES2_BtnCustomer').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
	 	 $("#sales_inside").hide(); 	
		 RSYSTEM_REQUEST = "POSSALES2_CHANGECUSTOMER_ForDeliveryFromSalesDelivery";
		 tab300();
	});
	
	
	
	
	$('#SALES2_BtnSelectNone').unbind("click").click(function(event) {
		$('#SALES2_Content .DeliveryAcc').removeClass("DeliveryAccOkToGo");
	});
	
	$('#SALES2_BtnSelectAll').unbind("click").click(function(event) {
		$('#SALES2_Content .DeliveryAcc').addClass("DeliveryAccOkToGo");
	});
	

	$('#SALES2_BtnTrash').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  if(CURRUSERLEVEL>3){
		      SALES2_ARRAY_TrashBtn();
         	}
		});
	

	
	$('#SALES2_BtnPrint').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		POSNEWVIEW_PASSED_ACCID = SALES2_ARRAY[1][SALES2_ARRAY_POS][5];
		POSNEWVIEW_PASSED_ACCNAME = SALES2_ARRAY[1][SALES2_ARRAY_POS][1];
		POSNEWVIEW_PASSED_TBLID	= SALES2_ARRAY[1][SALES2_ARRAY_POS][0];
		ISDELIVERY_EXTRAORDER ='0';
		tab005();
	});
	
	
	/*
	$('#SALES2_BtnCustomer').unbind("click").click(function(event) {
		
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		$("#sales_delivery").hide(); 	
		RSYSTEM_REQUEST = "POSSALES2_SELECTCUSTOMER";
		tab300();
	});
	
	//$('#SALES2_OkBtn').val('');
	*/
	
	
	$('#SALES2_BtnNote').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		tab007();
	});
	

	
	$('#SALES2_BtnClock').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		if(parseInt(SALES2_ARRAY[1][SALES2_ARRAY_POS][5])<1){
			alert('Επιλέξτε Παραγγελία!');
		}else{
			SALES2_BtnClockBottom();
		}
	});
	
	
	$('#SALES2_BtnPickedByWhom').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		if(parseInt(SALES2_ARRAY[1][SALES2_ARRAY_POS][5])<1){
			alert('Επιλέξτε Παραγγελία!');
		}else{
			SALES2_BtnPickedByWhom();
		}
	});
	
	$('#SALES2_PUP_FURUTEDATE_inputval').unbind('datepicker').datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});
	$('#SALES2_PUP_FURUTETIME_inputval').unbind('timepicker').timepicker();
	
	 setInterval(SALES2_RefreshInterval, 30000);
	
});




function SALES2_RefreshInterval(){
	if(INTERVAL2_OKTOGO==1){SALES2_ARRAY_getJSON();}
}










function SALES2_Init(){
	//alert('SALES2 Init');
	
	  if(RSYSTEM_REQUEST == "POSSALES2_CHANGECUSTOMER_ForDeliveryFromSalesDelivery"){
		 // alert('Yo  POSSALES2_SELECTCUSTOMER:'+RSYSTEM_REQUEST_DATA);
		  SALES2_ARRAY[1][SALES2_ARRAY_POS][9] = RSYSTEM_REQUEST_DATA;		  
		  SALES2_ARRAY[1][SALES2_ARRAY_POS][9] = RSYSTEM_REQUEST_DATA;
		  SALES2_ARRAY[3][0][0][0] = RSYSTEM_REQUEST_DATA;
		  RSYSTEM_REQUEST = "NOREQUEST";
		  RSYSTEM_REQUEST_DATA="";
		  SALES2_ARRAY_JSONsetCustomerToDatabase();
		  tab001_02();
	  }else{
		  SALES2_ARRAY_ZeroInit(); 
		  $.when(SALES2_PARGROUPS_ARRAY_getJSON()).done(function(){
		  $.when(SALES2_ARRAY_getJSON()).done(function(){
			  $.when(SALES2_WAITERS_ARRAY_getJSON()).done(function(){
				    SALES2_ARRAY_FixFutureOrders();
			   });  
		   });  
		  });
		  
	  }
		 
}






function SALES2_WAITERS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;
	
	INTERVAL2_OKTOGO = 0;
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_30_Delivery",jDataArr:myPostArr},
        success:function(data){
        SALES2_WAITERS_ARRAY =[];
        SALES2_WAITERS_ARRAY_ID = "-1";
        SALES2_WAITERS_ARRAY = data;
        SALES2_WAITERS_ARRAY_BuildGrid();
        INTERVAL2_OKTOGO = 1;
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}


function SALES2_WAITERS_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#SALES2_Waiters').html(DivHtml);
	
	DivHtml = '';
	var currArrayLenght = SALES2_WAITERS_ARRAY.length;
	if(currArrayLenght>0){  SALES2_WAITERS_ARRAY_POS = 0; }
	
	for (var n=0; n< currArrayLenght; n++) {
		if( SALES2_WAITERS_ARRAY_ID == SALES2_WAITERS_ARRAY[n][0]){ 			SALES2_WAITERS_ARRAY_POS = n; 		}
		DivHtml += '<div class="POSDivItemBlock50" id="SALES2_WAITERS_Btn'+n+'"   onClick="SALES2_WAITERS_ARRAY_SetSelectedGridPos('+n+');" style="width:220px;">';
		DivHtml += '<a>'+SALES2_WAITERS_ARRAY[n][1]+'</a></div>';
		
	}	
	$('#SALES2_Waiters').html(DivHtml);
	
	SALES2_WAITERS_ARRAY_SetSelectedGridPos(SALES2_WAITERS_ARRAY_POS);
}



function SALES2_WAITERS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	SALES2_WAITERS_ARRAY_POS = inValint;
	SALES2_WAITERS_ARRAY_ID = SALES2_WAITERS_ARRAY[SALES2_WAITERS_ARRAY_POS][0];
	var SALES2_WAITERS_JQBtn = '#SALES2_WAITERS_Btn'+ inValStr; 
	$('#SALES2_Waiters  .POSDivItemBlock50').removeClass("POSDivItemBlock50Selected");
	$(SALES2_WAITERS_JQBtn).addClass( "POSDivItemBlock50Selected" );
	
	
	
	
	/*
	POSNEWINV_ARRAY[0][5] =  SALES2_WAITERS_ARRAY[SALES2_WAITERS_ARRAY_POS][0];
	var POSNEWINV_ARRAY_OrdersLength = POSNEWINV_ARRAY[1].length;
    for(var ord=0; ord<POSNEWINV_ARRAY_OrdersLength; ord++){
    	POSNEWINV_ARRAY[1][ord][3] = SALES2_WAITERS_ARRAY[SALES2_WAITERS_ARRAY_POS][0];
		POSNEWINV_ARRAY[1][ord][4] = SALES2_WAITERS_ARRAY[SALES2_WAITERS_ARRAY_POS][1];
    }//end for ord
    */
}




function SALES2_ARRAY_getJSON(){
	//SALES2_DETAIL_ARRAY_ZERO_Init();
	
	
	//alert ('SALES2_ARRAY_getJSON  102_00');
	
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =   "%";   //Acc Filter   NOT USED HERE
	myPostArr[2] =   "1";   //Stage Filter
	myPostArr[3] =   validatefix( $('#SALES2_SearchFilter').val() );
	
	INTERVAL2_OKTOGO = 0;
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"102_00",jDataArr:myPostArr},
        success:function(data){
        	SALES2_ARRAY_ZeroInit();
        	//SALES2_ARRAY =[];
        	
        	SALES2_ARRAY = data;
        	//alert(print_r(SALES2_ARRAY));
        	
        	if((data[1]).length >0){
        		//SALES2_ARRAY = data;
        		//SALES2_ARRAY_POS = data[1].length-1;	.
        		SALES2_ARRAY_POS = 0;
        	}else{
        		SALES2_ARRAY_ZeroInit();
        	}
        	
        	INTERVAL2_OKTOGO = 1;
        	SALES2_ARRAY_BuildGrid();
        	        	
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	        INTERVAL2_OKTOGO = 1;
	    }
    });
}












function SALES2_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#SALES2_Content').html(Div4Html)	
	
	//alert(print_r(SALES2_ARRAY));
	
	var currArrayLenght2 = SALES2_ARRAY[1].length;
	
	if(SALES2_ARRAY[1].length==1){
	 if(SALES2_ARRAY[1][0][0] == '-2'|| SALES2_ARRAY[1][0][0] == '' ){currArrayLenght2 = 0 ;  }
	}
	
	//alert('SALES2_ARRAY[1][0][0]:'+SALES2_ARRAY[1][0][0]+'   '+'currArrayLenght2:'+currArrayLenght2)
	// if(SALES2_ARRAY[1][0][1] = '-2';  //Table Id )
	
	
	
	var SALES2_ARRAY_Delay = 0;
	var SALES2_ARRAY_DelayYELLOW = 300;
	var SALES2_ARRAY_DelayORANGE = 600;
	var SALES2_ARRAY_DelayRED = 1800;
	
	
	
	for (var n=0; n< currArrayLenght2; n++) {
		var currStage = SALES2_ARRAY[1][n][8];
		
		
		 if(SALES2_ARRAY[3][n][5]=='1'){
			   //if future order 
				Div4Html += '<div class="DeliveryAcc  DeliveryAccFuture" id="SALES2_Acc_'+n+'" onClick="SALES2_SetSelectedGridPos('+n+');" >';  
		 }else{		Div4Html += '<div class="DeliveryAcc" id="SALES2_Acc_'+n+'" onClick="SALES2_SetSelectedGridPos('+n+');" >';   }  
		
		 
		Div4Html += '<div class="DeliveryAccTopIcons" >';  
		
		  
		    if(SALES2_ARRAY[1][n][12]=='1'){ Div4Html += '<div class="DeliveryAccIcon DeliveryAccIconCash" ></div>';  }  
		    if(SALES2_ARRAY[1][n][13]=='1'){Div4Html += '<div class="DeliveryAccIcon DeliveryAccIconCard" ></div>';  }
		    if(SALES2_ARRAY[1][n][14]=='1'){Div4Html += '<div class="DeliveryAccIcon DeliveryAccIconPayed" ></div>';  }
			if(currStage=='3'){  Div4Html += '<div class="DeliveryAccIcon DeliveryAccIconIssued" ></div>';  }  
			Div4Html += '<div class="DeliveryAccIconParGroup" >'+SALES2_ARRAY[1][n][15]+'</div>'; 
		Div4Html += '</div>';
		//DeliveryAccFuture
		
		
		SALES2_ARRAY_Delay = parseInt(SALES2_ARRAY[4][n][1]);
		SALES2_ARRAY_DelayYELLOW = parseInt(SALES2_ARRAY[4][n][2]);
		SALES2_ARRAY_DelayORANGE = parseInt(SALES2_ARRAY[4][n][3]);
		SALES2_ARRAY_DelayRED = parseInt(SALES2_ARRAY[4][n][4]);

		if(SALES2_ARRAY_Delay>SALES2_ARRAY_DelayRED){ 	
			Div4Html += '<div class="DeliveryAccName DeliveryAccNameRed">'+ SALES2_ARRAY[3][n][1]+'</div>'; 
		}
		if(SALES2_ARRAY_Delay>SALES2_ARRAY_DelayORANGE && SALES2_ARRAY_Delay<=SALES2_ARRAY_DelayRED){ 
			Div4Html += '<div class="DeliveryAccName DeliveryAccNameOrange">'+ SALES2_ARRAY[3][n][1]+'</div>'; 
		}
		if(SALES2_ARRAY_Delay>SALES2_ARRAY_DelayYELLOW && SALES2_ARRAY_Delay<=SALES2_ARRAY_DelayORANGE){ 
			Div4Html += '<div class="DeliveryAccName DeliveryAccNameYellow">'+ SALES2_ARRAY[3][n][1]+'</div>'; 
		}
		if(SALES2_ARRAY_Delay<SALES2_ARRAY_DelayYELLOW){ 
			Div4Html += '<div class="DeliveryAccName">'+ SALES2_ARRAY[3][n][1]+'</div>'; 
		}
				
		
		Div4Html += '<div class="DeliveryAccAdress">'+ SALES2_ARRAY[3][n][2]+'</div>';
		Div4Html += '<div class="DeliveryAccArea">'+ SALES2_ARRAY[3][n][3]+'</div>';
		Div4Html += '<div class="DeliveryLine4">'+ (SALES2_ARRAY[1][n][11]).substr(0, 45)+'</div>';
		//DeliveryLine4  .substr(1, 4); 
		
		Div4Html += '<div class="DeliveryAccOLinesBox">';
		
			
		var currOrdSize2 =  0;
		if(SALES2_ARRAY[2].length>0){
			currOrdSize2 =  SALES2_ARRAY[2][n].length;
		}
				
		for (var ord=0; ord< currOrdSize2; ord++) {
			var currAccOLSize =   SALES2_ARRAY[2][n][ord][7].length;
			for (var ol=0; ol< currAccOLSize; ol++) {
				Div4Html += '<div class="DeliveryAccOLinesBoxLine">';
				var currOLitemQTY = Math.round(( parseFloat( SALES2_ARRAY[2][n][ord][7][ol][3] ) )*1000)/1000
				Div4Html += '<div class="DeliveryAccOLinesQty">'+  currOLitemQTY+'</div>';
				Div4Html += '<div class="DeliveryAccOLinesItem">'+ SALES2_ARRAY[2][n][ord][7][ol][2]+'</div>';
				Div4Html += '</div>';
				
				
				
				var currOLremarksSize =  SALES2_ARRAY[2][n][ord][7][ol][10].length;
				var currShortRemarks = '';
				if(currOLremarksSize>0){
					for (var olrem=0; olrem< currOLremarksSize; olrem++) {
							currShortRemarks += ((SALES2_ARRAY[2][n][ord][7][ol][10][olrem][1]).toString()).substr(0, 12)
					}	
					Div4Html += '<div class="DeliveryAccOLinesBoxLine">';
					Div4Html += '<div class="DeliveryAccOLinesQty">'+  ' '+'</div>';
					Div4Html += '<div class="DeliveryAccOLinesItem">'+currShortRemarks +'</div>';
					Div4Html += '</div>';
				}
				
				
				
			}//end for ol
		}//end for ord
		Div4Html += '</div>';
		
		
		
		
		
		
		
		
		Div4Html += '<div class="DeliveryAccTimeFieldBotom">'+String (SALES2_ARRAY[1][n][7]).substr(11, 5)+'</div>';
		
		 if(SALES2_ARRAY[3][n][6]=='1'){
			// if picked by customer
				Div4Html += '<div class="DeliveryAccTotal DeliveryPickedByCustomer">'+ (parseFloat(SALES2_ARRAY[3][n][4])).toFixed(2).toString()+'</div>';
		 }else{
				Div4Html += '<div class="DeliveryAccTotal">'+ (parseFloat(SALES2_ARRAY[3][n][4])).toFixed(2).toString()+'</div>';
		 }
		
		

		Div4Html += '</div>';
	}
	$('#SALES2_Content').html(Div4Html)	
	
	
	if(currArrayLenght2>0){SALES2_ARRAY_POS = 0;}	
	
}





function SALES2_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	SALES2_ARRAY_POS = inValint;
	
	var JQcurrSelTblDivId = '#SALES2_Acc_'+inValStr;
	$('#SALES2_Content .DeliveryAcc').removeClass("DeliveryAccSelected");
	$(JQcurrSelTblDivId).addClass('DeliveryAccSelected');

	//SALES2_WAITERS_ARRAY_ID = SALES2_ARRAY[1][SALES2_ARRAY_POS][10];
	
	if(!$(JQcurrSelTblDivId).hasClass('DeliveryAccFuture')){
		if($(JQcurrSelTblDivId).hasClass('DeliveryAccOkToGo')){
			$(JQcurrSelTblDivId).removeClass('DeliveryAccOkToGo');
		}else{
			$(JQcurrSelTblDivId).addClass('DeliveryAccOkToGo');
		}
	}
		
	
	
}












function SALES2_ARRAY_FixFutureOrders(){

	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =   [];
	
	var currTimeToGo = 9999;
	 var SALES2_CurrDttm  =  getCurrentLocalMySqlDateTime(); 
	 var  SALES2_currDttmJS = new Date(SALES2_CurrDttm).getTime() / 1000;
	 
	 
	 
 	var currArrayLenght2 = SALES2_ARRAY[1].length;
	if(SALES2_ARRAY[1].length==1){
	    if(SALES2_ARRAY[1][0][0] == '-2'|| SALES2_ARRAY[1][0][0] == '' ){currArrayLenght2 = 0 ;  }
	}

	for (var n=0; n< currArrayLenght2; n++) {
		
		 if(SALES2_ARRAY[3][n][5]=='1'){
			   var SALES2_FutureOrderDttm  =  SALES2_ARRAY[1][n][7]; 
			   var  SALES2_FutureOrderDttmJS = new Date(SALES2_FutureOrderDttm).getTime() / 1000;
				currTimeToGo =  SALES2_FutureOrderDttmJS-SALES2_currDttmJS;
								
				if(currTimeToGo<FUTUREORDERPREPARETIME*60){
					  (myPostArr[1]).push(SALES2_ARRAY[1][n][5]);
				}
		 }
	}

	  var NumOfFutureOrderAccs=(myPostArr[1]).length;	  
	  if(NumOfFutureOrderAccs>0){
		  INTERVAL2_OKTOGO = 0;
		  return  $.ajax({
		        type:'POST',
		        url:'jdatain.php',
		        dataType: "json",
		        data:{param:"001_12",jDataArr:myPostArr},
		        success:function(data){
		           INTERVAL2_OKTOGO = 1;
		           SALES2_ARRAY_getJSON();
		           
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
	  
	  
  
  
  
  }
	
	
}//end SALES2_ARRAY_FixFutureOrders
















function SALES2_ARRAY_ZeroInit(){
	SALES2_ARRAY_POS = 0;
	SALES2_ARRAY[0]  =[];
	SALES2_ARRAY[0][1] ='0';
	SALES2_ARRAY[0][2] ='1024';
	SALES2_ARRAY[0][3] ='0';
	SALES2_ARRAY[0][4] ='768';

	SALES2_ARRAY[1]  =[];
	
	SALES2_ARRAY[1][0]  =[]; //TABLEs

	SALES2_ARRAY[1][0][0] = '-2';  //Table Id 
	SALES2_ARRAY[1][0][1] = '';  //Table Name 
	SALES2_ARRAY[1][0][2]  = ''; // Table xpos 
	SALES2_ARRAY[1][0][3]  = ''; // Table ypos 
	SALES2_ARRAY[1][0][4]  = '';  //Table icon 
	SALES2_ARRAY[1][0][5] = '-2';   //AccId 
	SALES2_ARRAY[1][0][6] = '';   //AccName
	SALES2_ARRAY[1][0][7] = '';  // AccDttm
	SALES2_ARRAY[1][0][8]  = ''; // AccStage
	SALES2_ARRAY[1][0][9]  = '1'; // AccCustomer
	SALES2_ARRAY[1][0][10] = '1'; // AccWaiterId

	
	
	 SALES2_ARRAY[2] =[]; // equal to SALES2_DETAIL_ARRAY[1] 
	 SALES2_ARRAY[2][0] =[];
	 SALES2_ARRAY[2][1] =[];
	 SALES2_ARRAY[2][2] =[];
	 
	 SALES2_ARRAY[2][3] =[];   //PAYMENTS ARR
	 SALES2_ARRAY[2][3][0] =[];  
	 SALES2_ARRAY[2][3] [0][0] = '1';      //id
	 SALES2_ARRAY[2][3] [0][1] = 'ΜΕΤΡΗΤΑ';      //name
	 SALES2_ARRAY[2][3] [0][2] = '0';      //ποσο
	 SALES2_ARRAY[2][3] [0][3] = '0';      //tip
	 	 
	 
	 SALES2_ARRAY[3] =[]; 
	 SALES2_ARRAY[3][0] = [] ; 
	 SALES2_ARRAY[3][0][0] =[];   //cust delivery data and other notes
	 SALES2_ARRAY[3][0][0][0] = '-1';  // cust id 
	 SALES2_ARRAY[3][0][0][1] = '';  // cust Name 
	 SALES2_ARRAY[3][0][0][2] = '';  // cust address
	 SALES2_ARRAY[3][0][0][3] = '';  // cust area
	 SALES2_ARRAY[3][0][0][4] = '0';  // isFutureOrder 	
	 SALES2_ARRAY[3][0][0][5] = '0';  // pickedByCustm
	 SALES2_ARRAY[3][0][0][6] = '';  // beginDttm
	 SALES2_ARRAY[3][0][0][7] = '9999';  // FutureOrder Seconds To Begin 
	 SALES2_ARRAY[3][0][0][8] = '0';  // accTotal
	 
	 SALES2_ARRAY[4] =[]; 
	 SALES2_ARRAY[5] =USER_ID;
	 SALES2_ARRAY[6] = '-1'; // AccCustomer
}










function SALES2_ARRAY_JSONsetCustomerToDatabase(){
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = SALES2_ARRAY[1][SALES2_ARRAY_POS][5];
	myPostArr[2] = SALES2_ARRAY[1][SALES2_ARRAY_POS][9];
	
	INTERVAL2_OKTOGO = 0;
	return  $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"003_30",jDataArr:myPostArr},
        success:function(data){
        	SALES2_Init();
        	INTERVAL2_OKTOGO = 1;
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	        INTERVAL2_OKTOGO = 1;
	    }
    });
	

}





function SALES2_ARRAY_OkBtn(){
	
	var ChosenAccIds = [];
	var currArrayLenght = SALES2_ARRAY[1].length;
	for (var n=0; n< currArrayLenght; n++) {
		var currJQAccId = '#SALES2_Acc_'+n.toString();
		if($(currJQAccId).hasClass('DeliveryAccOkToGo')){
			ChosenAccIds.push(SALES2_ARRAY[1][n][5])
		}
	}
	
		
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =   '-2';
	myPostArr[2] =  ChosenAccIds;
	myPostArr[3] =  SALES2_WAITERS_ARRAY_ID;
	
	INTERVAL2_OKTOGO = 0;
	
	if(ChosenAccIds.length==0){
		alert(' Πρέπει να διαλέξετε κάποια παραγγελία!');
		INTERVAL2_OKTOGO = 1;
		return false;
	}
	
	return  $.ajax({
        type:'POST',
        url:'jdatain.php',
        dataType: "json",
        data:{param:"001_22_Delivery",jDataArr:myPostArr},
        success:function(data){
        	SALES2_Init();
        	INTERVAL2_OKTOGO = 1;
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}







function SALES2_ARRAY_ReceiptBtn(){
	
	var ChosenAccIds = [];
	var currArrayLenght = SALES2_ARRAY[1].length;
	for (var n=0; n< currArrayLenght; n++) {
		var currJQAccId = '#SALES2_Acc_'+n.toString();
		if($(currJQAccId).hasClass('DeliveryAccOkToGo')){
			ChosenAccIds.push(SALES2_ARRAY[1][n][5])
		}
	}
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =   '-2';
	myPostArr[2] =  ChosenAccIds;
	
	INTERVAL2_OKTOGO = 0;
	
	if(ChosenAccIds.length==0){
		alert(' Πρέπει να διαλέξετε κάποια παραγγελία!');
		INTERVAL2_OKTOGO = 1;
		return false;
	}
	
	
	return  $.ajax({
        type:'POST',
        url:'jdatain.php',
        dataType: "json",
        data:{param:"001_23_Delivery",jDataArr:myPostArr},
        success:function(data){
        	SALES2_Init();
        	INTERVAL2_OKTOGO = 1;
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}




















function SALES2_ARRAY_TrashBtn(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =   SALES2_ARRAY[1][SALES2_ARRAY_POS][5];
	
	INTERVAL2_OKTOGO = 0;
	
	return  $.ajax({
        type:'POST',
        url:'jdatain.php',
        dataType: "json",
        data:{param:"001_92",jDataArr:myPostArr},
        success:function(data){
        	INTERVAL2_OKTOGO = 1;
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	        INTERVAL2_OKTOGO = 1;
	    }
    });
	
	
	
}





function SALES2_ARRAY_PrintDeliveryNoteBtn(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =   SALES2_ARRAY[1][SALES2_ARRAY_POS][5];
	
	INTERVAL2_OKTOGO = 0;
	
	return  $.ajax({
        type:'POST',
        url:'jdatain.php',
        dataType: "json",
        data:{param:"001_96",jDataArr:myPostArr},
        success:function(data){
        	INTERVAL2_OKTOGO = 1;
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	        INTERVAL2_OKTOGO = 1;
	    }
    });
	
	
	
}












//==================== CLOUD!!!! =============================================================



function SALES2_ARRAY_getRSystemCloudData(){
	//SALES2_DETAIL_ARRAY_ZERO_Init();
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =   "%";   //Acc Filter   NOT USED HERE
	myPostArr[2] =   "1";   //Stage Filter
	myPostArr[3] =   validatefix( $('#SALES2_SearchFilter').val() );
	
	INTERVAL2_OKTOGO = 0;
	
	return  $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"102_80",jDataArr:myPostArr},
        success:function(data){
        	SALES2_ARRAY_ZeroInit();
        	//SALES2_ARRAY =[];
        	
        	SALES2_ARRAY = data;
        	//alert(print_r(SALES2_ARRAY));
        	
        	if((data[1]).length >0){
        		//SALES2_ARRAY = data;
        		//SALES2_ARRAY_POS = data[1].length-1;	.
        		SALES2_ARRAY_POS = 0;
        	}else{
        		SALES2_ARRAY_ZeroInit();
        	}
        	
        	INTERVAL2_OKTOGO = 1;
        	SALES2_ARRAY_BuildGrid();
        	        	
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	        INTERVAL2_OKTOGO = 1;
	    }
    });
}







//=========================================================================



function SALES2_BtnClockBottom(){
	$('#SALES2_PUP_FutureOrderTopTitle').html('Προγραμματισμός  Παραγγελίας:');
	
	
	var SALES2_PUP_FutureOrderCurrDt  = getCurrentLocalHumanDate(); 
	var SALES2_PUP_FutureOrderCurrDttm  = getCurrentLocalHumanDateTime(); 
	var SALES2_PUP_FutureOrderCurrTm  = getCurrentLocalHumanTime();
	
	
	$('#SALES2_PUP_FURUTEDATE_inputval').val(SALES2_PUP_FutureOrderCurrDt);
	$('#SALES2_PUP_FURUTETIME_inputval').val(SALES2_PUP_FutureOrderCurrTm);
	$('#SALES2_PUP_FUTURECHECKOK').prop('checked', false);
	

	
	
	$('#SALES2_PopUpWindowFutureOrder').show();
	$('#SALES2_PUP_FutureOrdeCancelBtn').unbind("click").click(function(event){ $("#SALES2_PopUpWindowFutureOrder").hide();});
	$('#SALES2_PUP_FutureOrderTopCloseID').unbind("click").click(function(event){ $("#SALES2_PopUpWindowFutureOrder").hide();});
	$('#SALES2_PUP_FutureOrdeOkBtn').unbind("click").click(function(event){SALES2_BtnClockBottom_SaveToDatabase();  $("#SALES2_PopUpWindowFutureOrder").hide();});	
}



function SALES2_BtnClockBottom_SaveToDatabase(){
	
	SALES2_isFututeDttm='0';
	SALES2_FututeDttm = '0';
	
	
	var SALES2_PUP_FutureOrderCurrDttm  =  getCurrentLocalMySqlDateTime(); 
	var SALES2_PUP_FutureOrderUSERtypedDttm =   validatefix(  convertHumanToMySqlDateTime(  $('#SALES2_PUP_FURUTEDATE_inputval').val() + ' '+  $('#SALES2_PUP_FURUTETIME_inputval').val() + ':00' ));
	
	var currDttmJS = new Date(SALES2_PUP_FutureOrderCurrDttm).getTime() / 1000;
	var UserDttmJS = new Date(SALES2_PUP_FutureOrderUSERtypedDttm).getTime() / 1000;
	var TypedDttmDiff = UserDttmJS - currDttmJS;
	
	//alert('currDttmJS:'+currDttmJS+'       UserDttmJS:  '+UserDttmJS+'          TypedDttmDiff:'+TypedDttmDiff);
	
	if(TypedDttmDiff<=1){  alert('Λάθος Ώρα-Ημερομηνία!');  }
	
	
//	/SALES2_PUP_FUTURECHECKOK
	
	if($('#SALES2_PUP_FUTURECHECKOK').prop("checked") && TypedDttmDiff>600){
		INTERVAL2_OKTOGO = 0;
		var myPostArr= [];	
		myPostArr[0] = '-1';
		myPostArr[1] =     SALES2_ARRAY[4][SALES2_ARRAY_POS][0] ; 
		myPostArr[2] =      validatefix(  convertHumanToMySqlDateTime(  $('#SALES2_PUP_FURUTEDATE_inputval').val() + ' '+  $('#SALES2_PUP_FURUTETIME_inputval').val() + ':00' ));
		 
		  return  $.ajax({
		        type:'POST',
		        url:'jdatain.php',
		        dataType: "json",
		        data:{param:"001_16",jDataArr:myPostArr},
		        success:function(data){
		           INTERVAL2_OKTOGO = 1;
		           SALES2_ARRAY_getJSON();
		           
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
		
	}
	//alert(SALES2_UserTypedNotes);
}



//***********************************************************************************************

//   SALES2_BtnPickedByWhom();






function SALES2_BtnPickedByWhom(){
	//alert('SALES2_BtnPickedByWhom GO!');
	
	$('#SALES2_PopUpOrderPickedByWindow').show();
	//$('#SALES2_PopUpOrderNotesWindow').show();;
	$('#SALES2_PUPOrderPickedBy_CancelBtn').unbind("click").click(function(event){ $("#SALES2_PopUpOrderPickedByWindow").hide();});
	$('#SALES2_PUPOrderPickedBy_TopCloseID').unbind("click").click(function(event){ $("#SALES2_PopUpOrderPickedByWindow").hide();});
	$('#SALES2_PUPOrderPickedBy_OkBtn').unbind("click").click(function(event){SALES2_BtnPickedByWhom_SaveToDatabase();  $("#SALES2_PopUpOrderPickedByWindow").hide();});	
}


function SALES2_BtnPickedByWhom_SaveToDatabase(){
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =     SALES2_ARRAY[4][SALES2_ARRAY_POS][0] ; 
	myPostArr[2] =     $('#SALES2_SELECT_PUPOrderPickedBy').val();
	INTERVAL2_OKTOGO = 0;
	  return  $.ajax({
	        type:'POST',
	        url:'jdatain.php',
	        dataType: "json",
	        data:{param:"001_14",jDataArr:myPostArr},
	        success:function(data){
	           INTERVAL2_OKTOGO = 1;
	           SALES2_ARRAY_getJSON();
	           
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	    });

	
	
}






//*************************************************************************************************







//************************************************************************
//SALES2_PARGROUPS_ARRAY_getJSON

function SALES2_PARGROUPS_ARRAY_getJSON(){
	return  $.ajax({
type:'POST',
url:'jresponder.php',
dataType: "json",
data:{param:"001_85",jDataArr:{}},
success:function(data){
SALES2_PARGROUPS_ARRAY =[];
SALES2_PARGROUPS_ARRAY = data;
SALES2_PARGROUPS_ARRAY_POS = 0; 
SALES2_PARGROUPS_ARRAY_ID = '0';

//SALES2_PARGROUPS_ARRAY_BuildGrid();
},
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
});

}



function SALES2_PARGROUPS_ARRAY_BuildGrid(){
	var DivHtml = '';
	var currArrayLenght = SALES2_PARGROUPS_ARRAY.length;
	if(currArrayLenght>0){
		SALES2_PARGROUPS_ARRAY_POS=0;
		 SALES2_PARGROUPS_ARRAY_ID = '0';
		 }
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="BottomSelectionContainerBlock" id="SALES2_PARGROUPS_Btn'+n+'"   onClick="SALES2_PARGROUPS_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+SALES2_PARGROUPS_ARRAY[n][1]+'</a></div>';
	}	
	$('#SALES2_PUP_BottomSELECTWindowParGroup').html(DivHtml);
	
	var newDivHeight = (currArrayLenght+1)*50+10 + 'px';
	$('#SALES2_PUP_BottomSELECTWindowParGroup').css("height",newDivHeight);
	//$('#SALES2_PUP_BottomSELECTWindow').css("right",'180px;');
	$('#SALES2_PUP_BottomSELECTWindowParGroup').toggle() 
}





function  SALES2_PARGROUPS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	SALES2_PARGROUPS_ARRAY_POS = inValint;
	SALES2_PARGROUPS_ARRAY_ID = SALES2_PARGROUPS_ARRAY[SALES2_PARGROUPS_ARRAY_POS][0];
	$('#SALES2_PUP_BottomSELECTWindowParGroup').toggle() ;
	SALES2_ARRAY_ParGroupBtnBtn();
}







function SALES2_ARRAY_ParGroupBtnBtn(){
	
	var ChosenAccIds = [];
	ChosenAccIds.push('-1');
	var currArrayLenght = SALES2_ARRAY[1].length;
	for (var n=0; n< currArrayLenght; n++) {
		var currJQAccId = '#SALES2_Acc_'+n.toString();
		if($(currJQAccId).hasClass('DeliveryAccOkToGo')){
			ChosenAccIds.push(SALES2_ARRAY[1][n][5])
		}
	}
	
		
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =   '-2';
	myPostArr[2] =  ChosenAccIds;
	myPostArr[3]  = SALES2_PARGROUPS_ARRAY_ID;
		
		
	INTERVAL2_OKTOGO = 0;
	
	return  $.ajax({
        type:'POST',
        url:'jdatain.php',
        dataType: "json",
        data:{param:"001_24_Delivery",jDataArr:myPostArr},
        success:function(data){
        	SALES2_Init();
        	INTERVAL2_OKTOGO = 1;
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}




