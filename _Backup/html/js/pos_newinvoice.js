//Copyright Droggitis IT Systems



var POSNEWINV_PASSED_ACCID = '-1';
var POSNEWINV_PASSED_ACCNAME = '..';
var POSNEWINV_PASSED_TBLID = '-1';
var POSNEWINV_PASSED_SALESMODE = '1';


var POSNEWINV_ARRAY =[];
POSNEWINV_ARRAY_POS_ORD = -1;
POSNEWINV_ARRAY_POS_OL = -1;

var POSNEWINV_ARRAY_SELID ='-1';

var POSNEWINV_WAITERS_ARRAY =[];



var POSNEWINV_PRICELISTS_ARRAY =[];

var POSNEWINV_WAITERS_ARRAY_POS ='-1';
var POSNEWINV_PRICELISTS_ARRAY_POS ='-1';

var POSNEWINV_PARGROUPS_ARRAY =[];
var POSNEWINV_PARGROUPS_ARRAY_POS = '0';
var POSNEWINV_PARGROUPS_ARRAY_ID = '0';

var POSNEWINV_CARDS_ARRAY = [];
var POSNEWINV_CARDS_ARRAY_POS ='-1';


//var POSNEWINV_PAYMENTS_ARRAY = [];


var POSNEWINV_TOTAL = 0;
var POSNEWINV_METRHTA = 0;



$(document).ready(function(){
	//JOBNAME='Έκδοση  Προσωρινών Παραστατικών';
	//$('#JobName').html(JOBNAME);
	
	
	$('#POSNEWINV_CancelBtn').unbind("click").click(function(event) {
		JOBNAME='Πωλήσεις Εντός';
		$('#JobName').html(JOBNAME);
			$("#pos_newinvoice").hide(); 
		});
	
	
	$('#POSNEWINV_OkBtn').dblclick(false);
	
	
	
	
	$('#POSNEWINV_OkBtn').unbind("click").click(function(event) {
		
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		
		  $.when(POSNEWINV_ARRAY_OkBtnGoJSON()).done(function(){
				POSNEWINV_PARGROUPS_ARRAY_POS = '0';
			    POSNEWINV_PARGROUPS_ARRAY_ID = '0';
				$('#POSNEWINV_BtnSearch').removeClass('planTblSelected');
				JOBNAME='Πωλήσεις Εντός';
				$('#JobName').html(JOBNAME);
			   $("#pos_newinvoice").hide();
			   SALES1_ARRAY_getJSON();
			  
		   }); 
		  
	});
	
	
	
	if(VOIDENABLED=='0' ){
		$('#POSNEWINV_BtnTrash').hide();
	}else{
		$('#POSNEWINV_BtnTrash').unbind("click").click(function(event) {
			 if(CURRUSERLEVEL>2){
				 
				 var CurrClickTimeStamp = new Date().getTime();
				  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
				  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
				  
				  
			  $.when(POSNEWINV_ARRAY_TrashBtnGoJSON()).done(function(){
				  //POSNEWINV_Init();
					POSNEWINV_PARGROUPS_ARRAY_POS = '0';
				    POSNEWINV_PARGROUPS_ARRAY_ID = '0';
					$('#POSNEWINV_BtnSearch').removeClass('planTblSelected');
					JOBNAME='Πωλήσεις Εντός';
					$('#JobName').html(JOBNAME);
				   $("#pos_newinvoice").hide();
				   SALES1_ARRAY_getJSON();
				   
			   }); 
			 }
		});
	}
	
	
	
	
	
	$('#POSNEWINV_BtnPrintPreview').unbind("click").click(function(event) {
		
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		
		  
		  $.when(POSNEWINV_ARRAY_PrintPreviewBtnGoJSON()).done(function(){
			  if(POSNEWINV_PASSED_SALESMODE == '1'){ SALES1_ARRAY_getJSON();}
			    JOBNAME='Πωλήσεις Εντός';
				$('#JobName').html(JOBNAME);
			  $("#pos_newinvoice").hide();
		   }); 
	});
	
	
	
	$('#POSNEWINV_BtnSelectParGroup').unbind("click").click(function(event) {
		
		POSNEWINV_PARGROUPS_ARRAY_BuildGrid();
		 
	});
	
	
	
	$('#POSNEWINV_BtnPayCard').unbind("click").click(function(event) {
		POSNEWINV_BtnPayCardBtn();
		});
	
	$('#POSNEWINV_PUPPAYCARD_TopCloseID').unbind("click").click(function(event) {
		$('#POSNEWINV_PUPPAYCARD_Window').hide();
		});
	$('#POSNEWINV_PUPPAYCARD_CancelBtn').unbind("click").click(function(event) {
		$('#POSNEWINV_PUPPAYCARD_Window').hide();
		});
	

	$('#POSNEWINV_PUPPAYXREOSTIS_TopCloseID').unbind("click").click(function(event) {
		$('#POSNEWINV_PUPPAYXREOSTIS_Window').hide();
		});
	$('#POSNEWINV_PUPPAYXREOSTIS_CancelBtn').unbind("click").click(function(event) {
		$('#POSNEWINV_PUPPAYXREOSTIS_Window').hide();
		});
	
	
	
	
	/*
	$('#POSNEWINV_BtnSearch').unbind("click").click(function(event) {
		if(POSNEWINV_PARGROUPS_ARRAY_POS=='1'){
			POSNEWINV_PARGROUPS_ARRAY_POS = '99';
			$('#POSNEWINV_BtnSearch').addClass("planTblSelected");
		}else{
			POSNEWINV_PARGROUPS_ARRAY_POS = '0';
			$('#POSNEWINV_BtnSearch').removeClass('planTblSelected');
		}
	});
	*/
	
	$('#POSNEWINV_PUP_inputval').unbind("keyboard").keyboard({ layout : 'num' });
	$('#POSNEWINV_PUP_QTYqtyval').unbind("keyboard").keyboard({ layout : 'num' });
	$('#POSNEWINV_PUP_QTYitemval').unbind("keyboard").keyboard({ layout : 'num' });
	$('#POSNEWINV_PUP_QTYtotalval').unbind("keyboard").keyboard({ layout : 'num' });
	$('#POSNEWINV_PUPPAYCARD_Ammount').unbind("keyboard").keyboard({ layout : 'num' });
	$('#POSNEWINV_PUPPAYCARD_Tips').unbind("keyboard").keyboard({ layout : 'num' });
	
	
	
	  
	
});













function POSNEWINV_Init(){
	//JOBNAME='Έκδοση  Προσωρινών Παραστατικών';
	//$('#JobName').html(JOBNAME);
	//if(inAccId!=''){ POSNEWINV_PASSED_ACCID = inAccId;  }
	//POSNEWINV_PASSED_ACCID = inAccId;
	 //POSNEWINV_ARRAY_ZERO_Init();
	$.when(POSNEWINV_CARDS_ARRAY_getJSON()).done(function(){
	$.when(POSNEWINV_PARGROUPS_ARRAY_getJSON()).done(function(){
	$.when(POSNEWINV_PRICELISTS_ARRAY_getJSON()).done(function(){
			 $.when(POSNEWINV_ARRAY_getJSON()).done(function(){
				  $.when(POSNEWINV_WAITERS_ARRAY_getJSON()).done(function(){
				 
								$('#POSNEWINV_BtnChangePrice').unbind("click").click(function(event) {
									POSNEWINV_BtnChangeItemLinePrice();
								});

								$('#POSNEWINV_BtnChangeQtyPrice').unbind("click").click(function(event) {
									POSNEWINV_BtnChangeItemLineQtyPrice();
								});
								
								$('#POSNEWINV_BtnSelectAll').unbind("click").click(function(event) {
									POSNEWINV_BtnSelectALL();
								});
								$('#POSNEWINV_BtnSelectNone').unbind("click").click(function(event) {
									POSNEWINV_BtnSelectNONE();
								});
								
								$('#POSNEWINV_BtnSplit').unbind("click").click(function(event) {
									POSNEWINV_BtnSelectSplit();
								});
								
								
								
								

								
								
							
								//-------------------------------
								$('#POSNEWINV_BtnCustomer').unbind("click").click(function(event) {
									POSNEWINV_BtnCustomer();
								});
								
								$('#POSNEWINV_DivCustName').unbind("click").click(function(event) {
									POSNEWINV_BtnCustomer();
								});
								
								
								POSNEWINV_PARGROUPS_ARRAY_POS = '0';
								 POSNEWINV_PARGROUPS_ARRAY_ID = '0';
								$('#POSNEWINV_BtnSearch').removeClass('planTblSelected');
							  
							  
								
								 
								  if(RSYSTEM_REQUEST == "POSNEWINV_SELECTCUSTOMER"){
									  POSNEWINV_ARRAY[0][8] = RSYSTEM_REQUEST_DATA;
									  RSYSTEM_REQUEST = "NOREQUEST";
									  RSYSTEM_REQUEST_DATA="";
									  POSNEWINV_ARRAY_JSONsetCustomerToDatabase();
								  }//end if
								
								

							//   POSNEWINV_PAYMENTS_ARRAY_Init();
								  
							  POSNEWINV_ARRAY_BuildGrid();
						   }); 
			  }); 
	   });  
	   });  
	   });  
}





//************************************************************************
//POSNEWINV_PARGROUPS_ARRAY_getJSON

function POSNEWINV_PARGROUPS_ARRAY_getJSON(){
	return  $.ajax({
      type:'POST',
      url:'jresponder.php',
      dataType: "json",
      data:{param:"001_85",jDataArr:{}},
      success:function(data){
      POSNEWINV_PARGROUPS_ARRAY =[];
      POSNEWINV_PARGROUPS_ARRAY = data;
      POSNEWINV_PARGROUPS_ARRAY_POS = 0; 
      POSNEWINV_PARGROUPS_ARRAY_ID = '0';
      
      //POSNEWINV_PARGROUPS_ARRAY_BuildGrid();
      },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
  });

}



function POSNEWINV_PARGROUPS_ARRAY_BuildGrid(){
	var DivHtml = '';
	var currArrayLenght = POSNEWINV_PARGROUPS_ARRAY.length;
	if(currArrayLenght>0){
		POSNEWINV_PARGROUPS_ARRAY_POS=0;
		 POSNEWINV_PARGROUPS_ARRAY_ID = '0';
		 }
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="BottomSelectionContainerBlock" id="POSNEWINV_PARGROUPS_Btn'+n+'"   onClick="POSNEWINV_PARGROUPS_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+POSNEWINV_PARGROUPS_ARRAY[n][1]+'</a></div>';
	}	
	$('#POSNEWINV_PUP_BottomSELECTWindow').html(DivHtml);
	
	var newDivHeight = (currArrayLenght+1)*50+10 + 'px';
	$('#POSNEWINV_PUP_BottomSELECTWindow').css("height",newDivHeight);
	$('#POSNEWINV_PUP_BottomSELECTWindow').toggle() 
}



function  POSNEWINV_PARGROUPS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	POSNEWINV_PARGROUPS_ARRAY_POS = inValint;
	POSNEWINV_PARGROUPS_ARRAY_ID = POSNEWINV_PARGROUPS_ARRAY[POSNEWINV_PARGROUPS_ARRAY_POS][0];
	$('#POSNEWINV_PUP_BottomSELECTWindow').toggle() 
}





//***********************************************************************

function POSNEWINV_PRICELISTS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_20",jDataArr:{}},
        success:function(data){
        POSNEWINV_PRICELISTS_ARRAY =[];
        POSNEWINV_PRICELISTS_ARRAY = data;
        POSNEWINV_PRICELISTS_ARRAY_POS = 0; 
        
        POSNEWINV_PRICELISTS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function POSNEWINV_PRICELISTS_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#POSNEWINV_DivOrderlines').html(DivHtml);
	
		
	DivHtml = '';
	var currArrayLenght = POSNEWINV_PRICELISTS_ARRAY.length;
	
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock50" id="POSNEWINV_PRICELISTS_Btn'+n+'"   style="width:230px;"  onClick="POSNEWINV_PRICELISTS_ARRAY_SetSelectedGridPos('+n+');" >';
		DivHtml += '<a>'+POSNEWINV_PRICELISTS_ARRAY[n][1]+'</a></div>';
	}	
	$('#POSNEWINV_DivPricelists').html(DivHtml);
	//alert(DivHtml);
	if(currArrayLenght>0){ 
		POSNEWINV_PRICELISTS_ARRAY_POS = 0;  
		var POSNEWINV_PRICELISTS_JQBtn = '#POSNEWINV_PRICELISTS_Btn0'; 
		$(POSNEWINV_PRICELISTS_JQBtn).addClass( "POSDivItemBlock50Selected" );
    }
	
	
}


function  POSNEWINV_PRICELISTS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	POSNEWINV_PRICELISTS_ARRAY_POS = inValint;
	
	var POSNEWINV_PRICELISTS_JQBtn = '#POSNEWINV_PRICELISTS_Btn'+ inValStr; 
	$('#POSNEWINV_DivPricelists  .POSDivItemBlock50').removeClass("POSDivItemBlock50Selected");
	$(POSNEWINV_PRICELISTS_JQBtn).addClass( "POSDivItemBlock50Selected" );
	POSNEWINV_PRICELISTS_ARRAY_GetNewPrices();
	//POSNEW_ARRAY[7][POSNEW_ARRAY_POS][8] = POSNEW_PRICELISTS_ARRAY[POSNEW_PRICELISTS_ARRAY_POS][0];
	//POSNEWINV_ARRAY[1][ord][3] = POSNEWINV_WAITERS_ARRAY[POSNEWINV_WAITERS_ARRAY_POS][0];
	
	//POSNEWINV_ARRAY[7][POSNEWINV_ARRAY_POS][6] = POSNEWINV_PRICELISTS_ARRAY[POSNEWINV_PRICELISTS_ARRAY_POS][0];
	//POSNEWINV_ARRAY[7][POSNEWINV_ARRAY_POS][7] = POSNEWINV_PRICELISTS_ARRAY[POSNEWINV_PRICELISTS_ARRAY_POS][1];
}




function POSNEWINV_PRICELISTS_ARRAY_GetNewPrices(){
	
	POSNEWINV_PRICELISTS_ARRAY_NewPricesArr=[];
	
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = POSNEWINV_PRICELISTS_ARRAY[POSNEWINV_PRICELISTS_ARRAY_POS][0];
	myPostArr[2] = POSNEWINV_ARRAY[1];
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"003_10",jDataArr:myPostArr},
        success:function(data){
        	POSNEWINV_PRICELISTS_ARRAY_NewPricesArr =[];
        	POSNEWINV_PRICELISTS_ARRAY_NewPricesArr = data;
       
        	POSNEWINV_PRICELISTS_ARRAY_NewPricesArr_ApplytoGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}


function POSNEWINV_PRICELISTS_ARRAY_NewPricesArr_ApplytoGrid(){
	
	var tempOrdersArrLenght = POSNEWINV_PRICELISTS_ARRAY_NewPricesArr.length;
	for (var n=0; n< tempOrdersArrLenght; n++) {
		
		var tempOLinesArrLenght = POSNEWINV_PRICELISTS_ARRAY_NewPricesArr[n][7].length;
		for (var ol=0; ol< tempOLinesArrLenght; ol++) {
			
			var JQcurrSelTblDivId = '#POSNEWINV_DivOrderlines_Line_'+n+'_'+ol;
			if(!$(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
				 POSNEWINV_ARRAY[1][n][7][ol][8] = POSNEWINV_PRICELISTS_ARRAY[POSNEWINV_PRICELISTS_ARRAY_POS][0];
				 POSNEWINV_ARRAY[1][n][7][ol][4] =  POSNEWINV_PRICELISTS_ARRAY_NewPricesArr[n][7][ol][4];
				 
				 var tempOLinesRemarksArrLenght = 0;
				 try { tempOLinesRemarksArrLenght = POSNEWINV_PRICELISTS_ARRAY_NewPricesArr[n][7][ol][10].length;	}
					catch(error) {		}
				 for (var remln=0; remln< tempOLinesRemarksArrLenght; remln++) {
					 POSNEWINV_ARRAY[1][n][7][ol][10][remln][3] =   POSNEWINV_PRICELISTS_ARRAY_NewPricesArr[n][7][ol][10][remln][3];
				 } 
					
			}//end if
		}//en for ol
	}//end for n 	
	
	POSNEWINV_ARRAY_BuildGrid();
}

// POSNEWINV_ARRAY[1][ord][7][ol][10][remln][3]




function POSNEWINV_CARDS_ARRAY_getJSON(){
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"004_10",jDataArr:{}},
        success:function(data){
        POSNEWINV_CARDS_ARRAY =[];
        POSNEWINV_CARDS_ARRAY = data;
        POSNEWINV_CARDS_ARRAY_POS = 0; 

        POSNEWINV_CARDS_ARRAY_BuildSELECT('0');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}







function POSNEWINV_CARDS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="POSNEWINV_PUPPAYCARD_PayDev" >';
	//myHtml +='<option value="%">ΟΛΑ ΤΑ GROUP</option>';
	for (var i=0; i< POSNEWINV_CARDS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+POSNEWINV_CARDS_ARRAY[i][0]+'">'+POSNEWINV_CARDS_ARRAY[i][1]+'</option>';
		if(POSNEWINV_CARDS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+POSNEWINV_CARDS_ARRAY[i][0]+'" SELECTED>'+POSNEWINV_CARDS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('POSNEWINV_PUPPAYCARD_PayDevBox').innerHTML = myHtml;	
	
	//$( "#POSNEWINV_ITEMGROUPS" ).selectmenu();
}













function POSNEWINV_WAITERS_ARRAY_getJSON(){
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_30",jDataArr:myPostArr},
        success:function(data){
        POSNEWINV_WAITERS_ARRAY =[];
        POSNEWINV_WAITERS_ARRAY = data;
        POSNEWINV_WAITERS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}


function POSNEWINV_WAITERS_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#POSNEWINV_DivWaiters').html(DivHtml);
	
	DivHtml = '';
	var currArrayLenght = POSNEWINV_WAITERS_ARRAY.length;
	if(currArrayLenght>0){  POSNEWINV_WAITERS_ARRAY_POS = 0; }
	
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock50" id="POSNEWINV_WAITERS_Btn'+n+'"   onClick="POSNEWINV_WAITERS_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+POSNEWINV_WAITERS_ARRAY[n][1]+'</a></div>';
		if(POSNEWINV_ARRAY[0][5] == POSNEWINV_WAITERS_ARRAY[n][0]){ POSNEWINV_WAITERS_ARRAY_POS = n; 		}
	}	
	$('#POSNEWINV_DivWaiters').html(DivHtml);
	
	
	
	
	POSNEWINV_WAITERS_ARRAY_SetSelectedGridPos(POSNEWINV_WAITERS_ARRAY_POS);
}



function POSNEWINV_WAITERS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	POSNEWINV_WAITERS_ARRAY_POS = inValint;
	var POSNEWINV_WAITERS_JQBtn = '#POSNEWINV_WAITERS_Btn'+ inValStr; 
	$('#POSNEWINV_DivWaiters  .POSDivItemBlock50').removeClass("POSDivItemBlock50Selected");
	$(POSNEWINV_WAITERS_JQBtn).addClass( "POSDivItemBlock50Selected" );
	
	POSNEWINV_ARRAY[0][5] =  POSNEWINV_WAITERS_ARRAY[POSNEWINV_WAITERS_ARRAY_POS][0];
	/*
	var POSNEWINV_ARRAY_OrdersLength = POSNEWINV_ARRAY[1].length;
    for(var ord=0; ord<POSNEWINV_ARRAY_OrdersLength; ord++){
    	POSNEWINV_ARRAY[1][ord][3] = POSNEWINV_WAITERS_ARRAY[POSNEWINV_WAITERS_ARRAY_POS][0];
		POSNEWINV_ARRAY[1][ord][4] = POSNEWINV_WAITERS_ARRAY[POSNEWINV_WAITERS_ARRAY_POS][1];
    }//end for ord
    */
}







function POSNEWINV_ARRAY_getJSON(){
	
	//POSNEWINV_ARRAY_ZERO_Init();
	//POSNEWINV_ARRAY_DisplayTotalsData();
	
	
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] =   POSNEWINV_PASSED_ACCID;
	myPostArr[2] = "1";  //stage asked
	myPostArr[3] = "NONE"; 
	
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"100_10",jDataArr:myPostArr},
        success:function(data){
        	//POSNEWINV_ARRAY_ZERO_Init();
        	if(data.length>0){
        		POSNEWINV_ARRAY = data;
        	}else{   POSNEWINV_ARRAY_ZERO_Init();  }
        	
        	//POSNEWINV_ARRAY_DisplayTotalsData();
        	POSNEWINV_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}






function POSNEWINV_ARRAY_BuildGrid(){
		
	var DivHtml = '';
    
    var POSNEWINV_ARRAY_OrdersLength = POSNEWINV_ARRAY[1].length;
    for(var ord=0; ord<POSNEWINV_ARRAY_OrdersLength; ord++){
    	
        DivHtml +='<div class="POSDivOrderlinesGridOrder" onclick="POSNEWINV_ARRAY_SetSelectedOrder('+ord+')">';  //style="background-color:#404040 ; color:#EBF5FF;"
        DivHtml +='<div class="POSDivOrderlinesGridOrderTime"  >'+ (POSNEWINV_ARRAY[1][ord][1]).toString().substr(11,5) +'</div>';
        DivHtml +='<div class="POSDivOrderlinesGridOrderWaiter"  >'+ (POSNEWINV_ARRAY[1][ord][4]).toString() +'</div>';
        DivHtml += '</div>';  //end tr
        
        var POSNEWINV_ARRAY_CurrOrderOLsLentgh = POSNEWINV_ARRAY[1][ord][7].length;
        for(var ol=0; ol<POSNEWINV_ARRAY_CurrOrderOLsLentgh; ol++){
             DivHtml +='<div id="POSNEWINV_DivOrderlines_Line_'+ord+'_'+ol+'"  class="POSDivOrderlinesGridItem"  onclick="POSNEWINV_ARRAY_SetSelectedGridPos('+ord+','+ol+');">';
        	 var currOLitemQTY = Math.round(( parseFloat( POSNEWINV_ARRAY[1][ord][7][ol][3] ) )*1000)/1000
        	 
             DivHtml +='<div class="POSDivOrderlinesGridItemItemName"  >'+((POSNEWINV_ARRAY[1][ord][7][ol][2]).toString()) +'</div>';
             var  POSNEWINV_thisitemblockPrice = parseFloat(POSNEWINV_ARRAY[1][ord][7][ol][4]);
             var  POSNEWINV_thisitemblockRemarks = '';
        	 
        	 var POSNEWINV_ARRAY_CurrOrderREMOLsLentgh = POSNEWINV_ARRAY[1][ord][7][ol][10].length;
        	 for(var remln=0; remln<POSNEWINV_ARRAY_CurrOrderREMOLsLentgh; remln++){
        		POSNEWINV_thisitemblockRemarks += ((POSNEWINV_ARRAY[1][ord][7][ol][10][remln][1]).toString()) + ", ";
        		POSNEWINV_thisitemblockPrice +=  parseFloat(POSNEWINV_ARRAY[1][ord][7][ol][10][remln][3]);
        	 }//end for remln
             DivHtml +='<div class="POSDivOrderlinesGridItemQty"  >'+ currOLitemQTY.toString() +'</div>';
        	 DivHtml +='<div class="POSDivOrderlinesGridRemarksDescr"  >'+(POSNEWINV_thisitemblockRemarks.toString()) +'</div>';
        	 DivHtml +='<div class="POSDivOrderlinesGridItemPrice"  >'+(POSNEWINV_thisitemblockPrice.toFixed(2).toString()) +'</div>';
        	 
        	 DivHtml += '</div>';  //end item tr
        	 
        	 
        }//end for ol
        
    }//end for ord
	   
       
	$('#POSNEWINV_DivOrderLines').html(DivHtml);
	
	POSNEWINV_ARRAY_CalculateTotal();
	   
}


function POSNEWINV_ARRAY_SetSelectedGridPos(inOrd,inVal){
	inOrdint = parseInt(inOrd);
	inValint = parseInt(inVal);
	if(inOrdint>=0 && inValint>=0){
		inValStr = inVal.toString();
		inOrdStr= inOrd.toString();
		
		// POSNEWINV_ARRAY_POS = inValint;
		POSNEWINV_ARRAY_POS_ORD = inOrd;
		POSNEWINV_ARRAY_POS_OL = inVal;
		
		var JQcurrSelTblDivId = '#POSNEWINV_DivOrderlines_Line_'+inOrdStr+'_'+inValStr;
		$('#POSNEWINV_DivOrderLines .POSDivOrderlinesGridItem').removeClass("POSDivOrderlinesGridItemSelected");
		$(JQcurrSelTblDivId).addClass('POSDivOrderlinesGridItemSelected');
		
		if($(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
			$(JQcurrSelTblDivId).removeClass('POSDivOrderlinesGridItemDoNOTproceed');
		}else{
			$(JQcurrSelTblDivId).addClass('POSDivOrderlinesGridItemDoNOTproceed');
		}
		
		
	}
	  POSNEWINV_ARRAY_CalculateTotal();
}




function POSNEWINV_ARRAY_SetSelectedOrder(inOrd){
	inOrdint = parseInt(inOrd);
	inOrdStr= inOrd.toString();
	
	$('#POSNEWINV_DivOrderLines .POSDivOrderlinesGridItem').removeClass("POSDivOrderlinesGridItemSelected");
	
	var POSNEWINV_ARRAY_CurrOrderOLsLentgh = POSNEWINV_ARRAY[1][inOrdint][7].length;
	for(var ol=0; ol<POSNEWINV_ARRAY_CurrOrderOLsLentgh; ol++){
		var inValStr = ol.toString();
		var JQcurrSelTblDivId = '#POSNEWINV_DivOrderlines_Line_'+inOrdStr+'_'+inValStr;
		if($(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
			$(JQcurrSelTblDivId).removeClass('POSDivOrderlinesGridItemDoNOTproceed');
		}else{
			$(JQcurrSelTblDivId).addClass('POSDivOrderlinesGridItemDoNOTproceed');
		} 
	 }
	  POSNEWINV_ARRAY_CalculateTotal();
}






function POSNEWINV_BtnSelectSplit(){
	var currQty = POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][3];
	if (currQty<2){ 
		alert('Cannot Split');
		}else{			
			  $.when(POSNEWINV_BtnSelectSplitGOJson()).done(function(){
				  POSNEWINV_Init();
				 // tab003();
			   });  
		}
}




function POSNEWINV_BtnSelectSplitGOJson(){
	
	var myPostArr=[];	
	myPostArr[0] = '-1';
	//myPostArr[1] =   POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL];
	//myPostArr[1] = POSNEWINV_ARRAY_POS_ORD;
	//myPostArr[2] = POSNEWINV_ARRAY_POS_OL;
	myPostArr[1] = POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][0];
	myPostArr[2] = POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][0];
	return  $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"003_20",jDataArr:myPostArr},
        success:function(data){
        	//POSNEWINV_ARRAY_ZERO_Init();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}





function POSNEWINV_ARRAY_JSONsetCustomerToDatabase(){
	
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = POSNEWINV_ARRAY[0][0];
	myPostArr[2] = POSNEWINV_ARRAY[0][8];
	return  $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"003_30",jDataArr:myPostArr},
        success:function(data){
        	//POSNEWINV_ARRAY_ZERO_Init();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
}








function POSNEWINV_BtnSelectALL(){
	$('#POSNEWINV_DivOrderLines .POSDivOrderlinesGridItem').removeClass("POSDivOrderlinesGridItemSelected");
	var POSNEWINV_ARRAY_OrdersLength = POSNEWINV_ARRAY[1].length;
    for(var ord=0; ord<POSNEWINV_ARRAY_OrdersLength; ord++){
    	var OrdStr= ord.toString();
    	var POSNEWINV_ARRAY_CurrOrderOLsLentgh = POSNEWINV_ARRAY[1][ord][7].length;
    	for(var ol=0; ol<POSNEWINV_ARRAY_CurrOrderOLsLentgh; ol++){
    		var OLStr= ol.toString();
    		var JQcurrSelTblDivId = '#POSNEWINV_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
    		if($(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
    			$(JQcurrSelTblDivId).removeClass('POSDivOrderlinesGridItemDoNOTproceed');
    		}
    	}//end for ol
    }//end for ord
    POSNEWINV_ARRAY_CalculateTotal();
}



function POSNEWINV_BtnSelectNONE(){
	$('#POSNEWINV_DivOrderLines .POSDivOrderlinesGridItem').removeClass("POSDivOrderlinesGridItemSelected");
	var POSNEWINV_ARRAY_OrdersLength = POSNEWINV_ARRAY[1].length;
    for(var ord=0; ord<POSNEWINV_ARRAY_OrdersLength; ord++){
    	var OrdStr= ord.toString();
    	var POSNEWINV_ARRAY_CurrOrderOLsLentgh = POSNEWINV_ARRAY[1][ord][7].length;
    	for(var ol=0; ol<POSNEWINV_ARRAY_CurrOrderOLsLentgh; ol++){
    		var OLStr= ol.toString();
    		var JQcurrSelTblDivId = '#POSNEWINV_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
    		if(!$(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
    			$(JQcurrSelTblDivId).addClass('POSDivOrderlinesGridItemDoNOTproceed');
    		}
    	}//end for ol
    }//end for ord
    POSNEWINV_ARRAY_CalculateTotal();
}




function POSNEWINV_BtnCustomer(){
	$("#pos_newinvoice").hide(); 	
	RSYSTEM_REQUEST = "POSNEWINV_SELECTCUSTOMER";
	tab300();
}








function POSNEWINV_ARRAY_ZERO_Init(){
	POSNEWINV_ARRAY_POS=0;
	POSNEWINV_ARRAY  = [];
	POSNEWINV_ARRAY[0] =[]  //    array() //GENERAL INFO
	POSNEWINV_ARRAY[0][1] ='-1'; //AccId
	POSNEWINV_ARRAY[0][2] ='';   //AccName
	POSNEWINV_ARRAY[0][3] ='-1'   // AccStage
	POSNEWINV_ARRAY[0][4] ='----/--/-- --:--:--';   //AccDttm
	POSNEWINV_ARRAY[0][5] ='-1'  //TblId
	POSNEWINV_ARRAY[0][6] ='-1'  //chargeWaiterName
	POSNEWINV_ARRAY[0][7] = '0.00'  ; //AccTotal
	POSNEWINV_ARRAY[0][8] = '0.00'  ; //accbalance
	POSNEWINV_ARRAY[0][9] =POSNEW_PASSED_CUSTOMERID;
	POSNEWINV_ARRAY[0][10] = "";
	POSNEWINV_ARRAY[0][11] = "0";
	POSNEWINV_ARRAY[0][12] = "0";
	POSNEWINV_ARRAY[0][13] = "0";
	POSNEWINV_ARRAY[0][14] ='-1'  //chargeWaiterName

	POSNEWINV_ARRAY[1]   =[] //    array() //Orders
	POSNEWINV_ARRAY[1][0]   =[] 
	POSNEWINV_ARRAY[1][0][0] = '-1';  //orderId
	POSNEWINV_ARRAY[1][0][1] ='----/--/-- --:--:--'; //orderDttm
	POSNEWINV_ARRAY[1][0][2] ='-1';   // orderStage
	POSNEWINV_ARRAY[1][0][3] ='-1'; // orderWaiterId
	POSNEWINV_ARRAY[1][0][4] ='NONE'; //orderWaiterName
	POSNEWINV_ARRAY[1][0][5] =''; //NULL
	POSNEWINV_ARRAY[1][0][6] =''; //NULL

	POSNEWINV_ARRAY[1][0][7] =[];     
	POSNEWINV_ARRAY[1][0][7][0] =[]; // array() // Orderlines
	POSNEWINV_ARRAY[1][0][7][0][0] = '-1';   //ordlnId
	POSNEWINV_ARRAY[1][0][7][0][1] = '-1';  // ordln itemId
	POSNEWINV_ARRAY[1][0][7][0][2] = '';  //ordln itemName
	POSNEWINV_ARRAY[1][0][7][0][3] = '0'; //ordln qty
	POSNEWINV_ARRAY[1][0][7][0][4] = '0.00'; // ordln price
	POSNEWINV_ARRAY[1][0][7][0][5] = '-1';  //ordln stage
	POSNEWINV_ARRAY[1][0][7][0][6] = '-1';  //ordln srvOrderId
	POSNEWINV_ARRAY[1][0][7][0][7] = '';  //ordln srvOrderName
	POSNEWINV_ARRAY[1][0][7][0][8] = ''; // NULL
	POSNEWINV_ARRAY[1][0][7][0][9] = ''; // NULL
	
	POSNEWINV_ARRAY[1][0][7][0][10] =[] ;  //  array() // Orderline Remarks
	POSNEWINV_ARRAY[1][0][7][0][10][0] =[] 
	POSNEWINV_ARRAY[1][0][7][0][10][0][0] = '-1'; //con Id
	POSNEWINV_ARRAY[1][0][7][0][10][0][1] = '';  //con Name
	POSNEWINV_ARRAY[1][0][7][0][10][0][2] ='0'; //con qty
	POSNEWINV_ARRAY[1][0][7][0][10][0][3] ='0.00'; //con Price
	POSNEWINV_ARRAY[1][0][7][0][10][0][4] = '-1';  //con fk_RemarkMult
	POSNEWINV_ARRAY[1][0][7][0][10][0][5] = '';   //con fk_RemarkMult NAME
	
	POSNEWINV_ARRAY[1][0][7][0][11] = '1'; 
	POSNEWINV_ARRAY[1][0][8] = "0";
	POSNEWINV_ARRAY[1][0][9] = POSNEW_PASSED_CUSTOMERID;
	
	POSNEWINV_ARRAY[2] =[];     
	POSNEWINV_ARRAY[2][0] = '0';
	
}





function POSNEWINV_ARRAY_CalculateTotal(){
	var currTotal =0;
	var POSNEWINV_ARRAY_OrdersLength = POSNEWINV_ARRAY[1].length;
	for(var ord=0; ord<POSNEWINV_ARRAY_OrdersLength; ord++){
    	var OrdStr= ord.toString();
    	var POSNEWINV_ARRAY_CurrOrderOLsLentgh = POSNEWINV_ARRAY[1][ord][7].length;
    	for(var ol=0; ol<POSNEWINV_ARRAY_CurrOrderOLsLentgh; ol++){
    		var OLStr = ol.toString();
    		var JQcurrSelTblDivId = '#POSNEWINV_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
    		if(!$(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
	    		 currTotal += parseFloat(POSNEWINV_ARRAY[1][ord][7][ol][4] ); 
	    		 var POSNEWINV_ARRAY_CurrOrderREMOLsLentgh = POSNEWINV_ARRAY[1][ord][7][ol][10].length;
	        	 for(var remln=0; remln<POSNEWINV_ARRAY_CurrOrderREMOLsLentgh; remln++){
	        		 currTotal +=  parseFloat(POSNEWINV_ARRAY[1][ord][7][ol][10][remln][3]);
	        	 }//end for remln
        	}//end if 

    	}//end for ol
    }//end for ord
	currTotal = parseFloat(currTotal).toFixed(2);
	
	//if(parseFloat(currTotal)<parseFloat(POSNEWINV_TOTAL)){POSNEWINV_PAYMENTS_ARRAY_Init();}
	POSNEWINV_TOTAL = parseFloat(currTotal).toFixed(2);
	
	
	$('#POSNEWINV_TopDivTotalsNum').html(currTotal);
}





/*
function POSNEWINV_ARRAY_BtnTrash(){
	POSNEWINV_ARRAY[7].splice(POSNEWINV_ARRAY_POS,1);
	
	 var POSNEWINV_ARRAY_LinesLength = POSNEWINV_ARRAY[7].length;
	 POSNEWINV_ARRAY_POS = POSNEWINV_ARRAY_LinesLength-1;
	 POSNEWINV_ARRAY_SetSelectedGridPos(POSNEWINV_ARRAY_POS);
	 
	POSNEWINV_ARRAY_BuildGrid();
	
}
*/




function  POSNEWINV_BtnChangeItemLinePrice(){
	$('#POSNEWINV_PUP_TopTitle').html('Αλλαγή Αξίας Γραμμής');
	$('#POSNEWINV_PUP_InputTitle').html('Νέα Αξίας Γραμμής');
	var currLinePrice = 0;
	currLinePrice = parseFloat(POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][4])
	var currREMLsArrLenght =POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][10].length;
		for (var reml=0; reml< currREMLsArrLenght; reml++) {
			currLinePrice += parseFloat( POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][10][reml][3] );
		}
	
	var currLinePriceSTR = currLinePrice.toFixed(2);
	$('#POSNEWINV_PUP_inputval').val(currLinePriceSTR);

	$('#POSNEWINV_PopUpWindow').show();
	$('#POSNEWINV_PUP_CancelBtn').unbind("click").click(function(event){ $("#POSNEWINV_PopUpWindow").hide();;});
	$('#POSNEWINV_PUP_TopCloseID').unbind("click").click(function(event){ $("#POSNEWINV_PopUpWindow").hide();;});
	$('#POSNEWINV_PUP_OkBtn').unbind("click").click(function(event){ POSNEWINV_BtnChangeItemLinePrice_ToDatabase();  $("#POSNEWINV_PopUpWindow").hide();;});

}


/*
function POSNEWINV_BtnChangeItemLinePrice_ToArray(){
	var typedVal = validatefixNum( $('#POSNEWINV_PUP_inputval').val() );
	var typedValFloat = parseFloat(typedVal);
	if(typedValFloat<0){alert("Λάθος Τιμή");
	}else{
		 var typedPrice = typedValFloat.toFixed(2);
		 POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][4] = typedPrice;
		 var currREMLsArrLenght  =POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][10].length;
			for (var reml=0; reml< currREMLsArrLenght; reml++) {
				POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][10][reml][3]= '0';
			}
		 POSNEWINV_ARRAY_BuildGrid();
	}
}
*/



function POSNEWINV_BtnChangeItemLinePrice_ToDatabase(){
	var okToGo = 1;
	
	var typedVal = validatefixNum( $('#POSNEWINV_PUP_inputval').val() );
	var typedValFloat = parseFloat(typedVal);
	if(typedValFloat<0 || typedValFloat>9999){alert("Λάθος Τιμή"); $('#POSNEWINV_PUP_inputval').val(POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][4]);}

	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][0];                              //order id
	myPostArr[2] = POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][0];   //ol id
	myPostArr[3] = POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][3];   //ol qty
	myPostArr[4] = typedVal;   //ol price
	
	return  $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"003_40",jDataArr:myPostArr},
        success:function(data){
        	POSNEWINV_Init();
        	//POSNEWINV_ARRAY_ZERO_Init();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}








function POSNEWINV_BtnChangeItemLineQtyPrice(){
	$('#POSNEWINV_PUP_QTYTopTitle').html('Αλλαγή Αξίας Γραμμής');
	var currLineQty = 1;
	currLineQty = parseFloat(POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][3]);
	
	var currLinePrice = 0;
	currLinePrice = parseFloat(POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][4])
var currREMLsArrLenght =POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][10].length;
		for (var reml=0; reml< currREMLsArrLenght; reml++) {
			currLinePrice += parseFloat( POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][10][reml][3] );
		}
	var currLineItemPrice = currLinePrice/currLineQty;	
		
	var currLineQtySTR = currLineQty.toFixed(3);
	$('#POSNEWINV_PUP_QTYqtyval').val(currLineQtySTR);	
	var currLineItemPriceSTR = currLineItemPrice.toFixed(2);
	$('#POSNEWINV_PUP_QTYitemval').val(currLineItemPriceSTR);
	var currLinePriceSTR = currLinePrice.toFixed(2);
	$('#POSNEWINV_PUP_QTYtotalval').val(currLinePriceSTR);

	
	$('#POSNEWINV_PUP_QTYqtyval').unbind('blur').blur(function(event) {
		currLineQty = parseFloat(  validatefixNum( $('#POSNEWINV_PUP_QTYqtyval').val()  ));   
		if(currLineQty<=0){currLineQty = 1;}
		currLineQtySTR = currLineQty.toFixed(3);
		$('#POSNEWINV_PUP_QTYqtyval').val(currLineQtySTR);
		
		currLineItemPrice =  parseFloat(  validatefixNum( $('#POSNEWINV_PUP_QTYitemval').val()  )); 
		if(currLineItemPrice<=0){currLineItemPrice = 1;}
		currLineItemPriceSTR = currLineItemPrice.toFixed(2);
		
		currLinePrice =  currLineQty*currLineItemPrice;
		currLinePriceSTR = currLinePrice.toFixed(2);
		$('#POSNEWINV_PUP_QTYtotalval').val(currLinePriceSTR);
	});
	

	$('#POSNEWINV_PUP_QTYitemval').unbind('blur').blur(function(event) {
		currLineQty = parseFloat(  validatefixNum( $('#POSNEWINV_PUP_QTYqtyval').val()  ));  
		if(currLineQty<=0){currLineQty = 1;}
		currLineQtySTR = currLineQty.toFixed(3);
			
		currLineItemPrice =  parseFloat(  validatefixNum( $('#POSNEWINV_PUP_QTYitemval').val()  ));   
		if(currLineItemPrice<=0){currLineItemPrice = 1;}
		currLineItemPriceSTR = currLineItemPrice.toFixed(2);
		$('#POSNEWINV_PUP_QTYitemval').val(currLineItemPriceSTR);
		
		currLinePrice =  currLineQty*currLineItemPrice;
		currLinePriceSTR = currLinePrice.toFixed(2);
		$('#POSNEWINV_PUP_QTYtotalval').val(currLinePriceSTR);
	});
	
	
	
	$('#POSNEWINV_PUP_QTYtotalval').unbind('blur').blur(function(event) {
		currLineQty = parseFloat(  validatefixNum( $('#POSNEWINV_PUP_QTYqtyval').val()  ));  
		if(currLineQty<=0){currLineQty = 1;}
	
			
		currLineItemPrice =  parseFloat(  validatefixNum( $('#POSNEWINV_PUP_QTYitemval').val()  )); 
		if(currLineItemPrice<=0){currLineItemPrice = 1;}
		currLineItemPriceSTR = currLineItemPrice.toFixed(2);
		
		currLinePrice = parseFloat(  validatefixNum( $('#POSNEWINV_PUP_QTYtotalval').val()  )); 
		currLinePriceSTR = currLinePrice.toFixed(2);
		$('#POSNEWINV_PUP_QTYtotalval').val(currLinePriceSTR);
		
		currLineQty = currLinePrice/currLineItemPrice ; 
		currLineQtySTR = currLineQty.toFixed(3);
		$('#POSNEWINV_PUP_QTYqtyval').val(currLineQtySTR);
		
	});
	
	
	
	$('#POSNEWINV_PUP_QTYWindow').show();;
	$('#POSNEWINV_PUP_QTYCancelBtn').unbind("click").click(function(event){ $("#POSNEWINV_PUP_QTYWindow").hide();});
	$('#POSNEWINV_PUP_QTYTopCloseID').unbind("click").click(function(event){ $("#POSNEWINV_PUP_QTYWindow").hide();});
	$('#POSNEWINV_PUP_QTYOkBtn').unbind("click").click(function(event){ POSNEWINV_BtnChangeItemLineQtyPrice_ToArray_ToDatabase();  $("#POSNEWINV_PUP_QTYWindow").hide();});

}






function POSNEWINV_BtnChangeItemLineQtyPrice_ToArray(){
	var typedQTY = validatefixNum( $('#POSNEWINV_PUP_QTYqtyval').val() );
	var typedTotalPrice = validatefixNum( $('#POSNEWINV_PUP_QTYtotalval').val() );
	var typedQTYFLOAT = parseFloat(typedQTY);
	var typedTotalPriceFLOAT = parseFloat(typedTotalPrice);
	if(typedQTYFLOAT<0 || typedTotalPriceFLOAT<0){alert("Λάθος Τιμές");
	}else{
		 var userQTY = typedQTYFLOAT.toFixed(3);
		 var userPrice = typedTotalPriceFLOAT.toFixed(2);
		 POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][3] = userQTY;
		 POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][4] = userPrice;
		 var currREMLsArrLenght  =POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][10].length;
			for (var reml=0; reml< currREMLsArrLenght; reml++) {
				POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][10][reml][3]= '0';
			}
		 POSNEWINV_ARRAY_BuildGrid();
	}
}



function POSNEWINV_BtnChangeItemLineQtyPrice_ToArray_ToDatabase(){
	var typedQTY = validatefixNum( $('#POSNEWINV_PUP_QTYqtyval').val() );
	var typedTotalPrice = validatefixNum( $('#POSNEWINV_PUP_QTYtotalval').val() );
	var typedQTYFLOAT = parseFloat(typedQTY);
	var typedTotalPriceFLOAT = parseFloat(typedTotalPrice);
	if(typedQTYFLOAT<0 || typedTotalPriceFLOAT<0){
		alert("Λάθος Τιμές");
	}else{
		var myPostArr=[];	
		myPostArr[0] = '-1';
		myPostArr[1] = POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][0];                              //order id
		myPostArr[2] = POSNEWINV_ARRAY[1][POSNEWINV_ARRAY_POS_ORD][7][POSNEWINV_ARRAY_POS_OL][0];   //ol id
		myPostArr[3] = typedQTY;   //ol qty
		myPostArr[4] = typedTotalPrice;   //ol price
		
		return  $.ajax({
	        type:'POST',
	        url:'jcommander.php',
	        dataType: "json",
	        data:{param:"003_40",jDataArr:myPostArr},
	        success:function(data){
	        	POSNEWINV_Init();
	        	//POSNEWINV_ARRAY_ZERO_Init();
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	    });
		
	}
	

	
}








function POSNEWINV_ARRAY_OkBtnGoJSON(){
	
	var myPostArr= [];	
	myPostArr[0] = POSNEWINV_ARRAY[0];
	
	myPostArr[1] = [];
	var POSNEWINV_ARRAY_OrdersLength = POSNEWINV_ARRAY[1].length;
	for(var ord=0; ord<POSNEWINV_ARRAY_OrdersLength; ord++){
		myPostArr[1][ord]=[];
		myPostArr[1][ord][0] = POSNEWINV_ARRAY[1][ord][0];
		myPostArr[1][ord][1] = POSNEWINV_ARRAY[1][ord][1];
		myPostArr[1][ord][2] = POSNEWINV_ARRAY[1][ord][2];
		myPostArr[1][ord][3] = POSNEWINV_ARRAY[1][ord][3];
		myPostArr[1][ord][4] = POSNEWINV_ARRAY[1][ord][4];
		myPostArr[1][ord][5] = POSNEWINV_ARRAY[1][ord][5];
		myPostArr[1][ord][6] = POSNEWINV_ARRAY[1][ord][6];
		myPostArr[1][ord][7] =[];
    	var OrdStr= ord.toString();
    	var POSNEWINV_ARRAY_CurrOrderOLsLentgh = POSNEWINV_ARRAY[1][ord][7].length;
    	for(var ol=0; ol<POSNEWINV_ARRAY_CurrOrderOLsLentgh; ol++){
    		var OLStr = ol.toString();
    		var JQcurrSelTblDivId = '#POSNEWINV_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
    		if(!$(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
    			(myPostArr[1][ord][7]).push(POSNEWINV_ARRAY[1][ord][7][ol]);
        	}//end if 

    	}//end for ol
    }//end for ord	
	
	
	//alert('POSNEWINV_PARGROUPS_ARRAY_ID: '+POSNEWINV_PARGROUPS_ARRAY_ID);
	
	myPostArr[2] = [];
	myPostArr[2][0] = POSNEWINV_PARGROUPS_ARRAY_ID;
	myPostArr[2][1] =  'NONE';
	
	
	/*
	myPostArr[3] = "NONE";
	myPostArr[4] = "NONE";
	myPostArr[5] = USER_ID;
	myPostArr[6] = POSNEW_PASSED_CUSTOMERID;
	*/
	
	
	return  $.ajax({
        type:'POST',
        url:'jdatain.php',
        dataType: "json",
        data:{param:"001_20",jDataArr:myPostArr},
        success:function(data){
        	
        // POSNEWINV_SRVORDER_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}







function POSNEWINV_ARRAY_PrintPreviewBtnGoJSON(){
	
	var myPostArr= [];	
	myPostArr[0] = POSNEWINV_ARRAY[0];
	
	myPostArr[1] = [];
	var POSNEWINV_ARRAY_OrdersLength = POSNEWINV_ARRAY[1].length;
	for(var ord=0; ord<POSNEWINV_ARRAY_OrdersLength; ord++){
		myPostArr[1][ord]=[];
		myPostArr[1][ord][0] = POSNEWINV_ARRAY[1][ord][0];
		myPostArr[1][ord][1] = POSNEWINV_ARRAY[1][ord][1];
		myPostArr[1][ord][2] = POSNEWINV_ARRAY[1][ord][2];
		myPostArr[1][ord][3] = POSNEWINV_ARRAY[1][ord][3];
		myPostArr[1][ord][4] = POSNEWINV_ARRAY[1][ord][4];
		myPostArr[1][ord][5] = POSNEWINV_ARRAY[1][ord][5];
		myPostArr[1][ord][6] = POSNEWINV_ARRAY[1][ord][6];
		myPostArr[1][ord][7] =[];
    	var OrdStr= ord.toString();
    	var POSNEWINV_ARRAY_CurrOrderOLsLentgh = POSNEWINV_ARRAY[1][ord][7].length;
    	for(var ol=0; ol<POSNEWINV_ARRAY_CurrOrderOLsLentgh; ol++){
    		var OLStr = ol.toString();
    		var JQcurrSelTblDivId = '#POSNEWINV_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
    		if(!$(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
    			(myPostArr[1][ord][7]).push(POSNEWINV_ARRAY[1][ord][7][ol]);
        	}//end if 

    	}//end for ol
    }//end for ord	
	
	myPostArr[2] =[];
	myPostArr[2][0] = '99';
	
	myPostArr[3] = [] ;  //PAyments
	myPostArr[4] = [];
	myPostArr[5] = '2';    //NEW STAGE  
	
	
	
	/*
	myPostArr[3] = "NONE";
	myPostArr[4] = "NONE";
	myPostArr[5] = USER_ID;
	myPostArr[6] = POSNEW_PASSED_CUSTOMERID;
	*/
	
	
	return  $.ajax({
        type:'POST',
        url:'jdatain.php',
        dataType: "json",
        data:{param:"001_20",jDataArr:myPostArr},
        success:function(data){
        	
        // POSNEWINV_SRVORDER_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}






/*
function POSNEWINV_ARRAY_PrintPreviewBtnGoJSON(){
	
	var myPostArr= [];	
	myPostArr[0] = POSNEWINV_ARRAY[0];
	
	myPostArr[1] = [];
	var POSNEWINV_ARRAY_OrdersLength = POSNEWINV_ARRAY[1].length;
	for(var ord=0; ord<POSNEWINV_ARRAY_OrdersLength; ord++){
		myPostArr[1][ord]=[];
		myPostArr[1][ord][0] = POSNEWINV_ARRAY[1][ord][0];
		myPostArr[1][ord][1] = POSNEWINV_ARRAY[1][ord][1];
		myPostArr[1][ord][2] = POSNEWINV_ARRAY[1][ord][2];
		myPostArr[1][ord][3] = POSNEWINV_ARRAY[1][ord][3];
		myPostArr[1][ord][4] = POSNEWINV_ARRAY[1][ord][4];
		myPostArr[1][ord][5] = POSNEWINV_ARRAY[1][ord][5];
		myPostArr[1][ord][6] = POSNEWINV_ARRAY[1][ord][6];
		myPostArr[1][ord][7] =[];
    	var OrdStr= ord.toString();
    	var POSNEWINV_ARRAY_CurrOrderOLsLentgh = POSNEWINV_ARRAY[1][ord][7].length;
    	for(var ol=0; ol<POSNEWINV_ARRAY_CurrOrderOLsLentgh; ol++){
    		var OLStr = ol.toString();
    		var JQcurrSelTblDivId = '#POSNEWINV_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
    		if(!$(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
    			(myPostArr[1][ord][7]).push(POSNEWINV_ARRAY[1][ord][7][ol]);
        	}//end if 

    	}//end for ol
    }//end for ord	
	//myPostArr[2] = USER_ID;
	
	myPostArr[2] =[];
	myPostArr[2][0] = '99';   //Special Group For Previews
	
	
	return  $.ajax({
        type:'POST',
        url:'jdatain.php',
        dataType: "json",
        data:{param:"001_20a",jDataArr:myPostArr},
        success:function(data){
        	
        // POSNEWINV_SRVORDER_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });


}

*/




function  POSNEWINV_ARRAY_TrashBtnGoJSON(){
	

	var myPostArr= [];	
	myPostArr[0] = POSNEWINV_ARRAY[0];
	
	myPostArr[1] = [];
	var POSNEWINV_ARRAY_ParastsLength = POSNEWINV_ARRAY[1].length;
	for(var par=0; par<POSNEWINV_ARRAY_ParastsLength; par++){
		myPostArr[1][par]=[];
		myPostArr[1][par][0] = POSNEWINV_ARRAY[1][par][0];
		myPostArr[1][par][1] = POSNEWINV_ARRAY[1][par][1];
		myPostArr[1][par][2] = POSNEWINV_ARRAY[1][par][2];
		myPostArr[1][par][3] = POSNEWINV_ARRAY[1][par][3];
		myPostArr[1][par][4] = POSNEWINV_ARRAY[1][par][4];
		myPostArr[1][par][5] = POSNEWINV_ARRAY[1][par][5];
		myPostArr[1][par][6] = POSNEWINV_ARRAY[1][par][6];
		myPostArr[1][par][7] =[];
    	var parStr= par.toString();
    	var POSNEWINV_ARRAY_CurrParastOLsLentgh = POSNEWINV_ARRAY[1][par][7].length;
    	for(var ol=0; ol<POSNEWINV_ARRAY_CurrParastOLsLentgh; ol++){
    		var OLStr = ol.toString();
    		var JQcurrSelTblDivId = '#POSNEWINV_DivParastlines_Line_'+parStr+'_'+OLStr;
    		if(!$(JQcurrSelTblDivId).hasClass('POSDivParastlinesGridItemDoNOTproceed')){
    			(myPostArr[1][par][7]).push(POSNEWINV_ARRAY[1][par][7][ol]);
        	}//end if 

    	}//end for ol
    }//end for par	
	varDebugTxt = 'Selected ParLines: '+  myPostArr[1][0][7].length;
	
	myPostArr[2] = [];
	myPostArr[2][0] = POSNEWINV_PARGROUPS_ARRAY_ID;
	myPostArr[2][1] = USER_ID;

	
	return  $.ajax({
        type:'POST',
        url:'jdatain.php',
        dataType: "json",
        data:{param:"001_90",jDataArr:myPostArr},
        success:function(data){
        // POSNEWINV_SRVParast_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
	
} 








//******************************************************************************************************************************************



/*
function POSNEWINV_PAYMENTS_ARRAY_Init(){
	POSNEWINV_PAYMENTS_ARRAY = [];
	POSNEWINV_PAYMENTS_ARRAY[0] = [];              //metrita  - cash
	POSNEWINV_PAYMENTS_ARRAY[0][0] = '1';      //id
	POSNEWINV_PAYMENTS_ARRAY[0][1] = 'ΜΕΤΡΗΤΑ';      //name
	POSNEWINV_PAYMENTS_ARRAY[0][2] = '0';      //ποσο
	POSNEWINV_PAYMENTS_ARRAY[0][3] = '0';      //tips
	POSNEWINV_PAYMENTS_ARRAY_getPosoMetrita(); 
	POSNEWINV_PAYMENTS_ARRAY_BuildGrid();
}







function POSNEWINV_PAYMENTS_ARRAY_getPosoMetrita(){
	POSNEWINV_METRHTA = parseFloat(POSNEWINV_TOTAL);
	
	var currArrayLenght = POSNEWINV_PAYMENTS_ARRAY.length;
	for (var n=1; n< currArrayLenght; n++) {
		POSNEWINV_METRHTA  = POSNEWINV_METRHTA -  parseFloat(  POSNEWINV_PAYMENTS_ARRAY[n][2] ); 
	}
	POSNEWINV_METRHTA =  parseFloat(POSNEWINV_METRHTA).toFixed(2);
	POSNEWINV_PAYMENTS_ARRAY[0][2] = POSNEWINV_METRHTA;      
}






function POSNEWINV_PAYMENTS_ARRAY_BuildGrid(){
	   var Div4Html = '';
	   
		var currArrayLenght = POSNEWINV_PAYMENTS_ARRAY.length;
		for (var n=0; n< currArrayLenght; n++) {
			 Div4Html +='<div class="POSDivPayGridItem"  onclick="POSNEWINV_PAYMENTS_ARRAY_DeleteGridComponent('+n+');">';
			 Div4Html +='<div class="POSDivPayGridItemName" >'+ (( POSNEWINV_PAYMENTS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';
			 if(n>0){
				 Div4Html +='<div class="POSDivPayGridItemNotes" > tips:'+parseFloat(  POSNEWINV_PAYMENTS_ARRAY[n][3]  ).toFixed(2)   +'</div>';
			 }
			 Div4Html +='<div class="POSDivPayGridItemPrice" >'+parseFloat(  POSNEWINV_PAYMENTS_ARRAY[n][2]  ).toFixed(2)   +'</div>';
			 Div4Html +='</div>';
		}//end for  n
	   
	   $('#POSNEWINV_DivPayments').html(Div4Html);
	
}




function POSNEWINV_PAYMENTS_ARRAY_DeleteGridComponent(inVal){
	inValint = parseInt(inVal);
	if(inValint>0){
		POSNEWINV_PAYMENTS_ARRAY.splice(inValint, 1);
		POSNEWINV_PAYMENTS_ARRAY_getPosoMetrita();
		POSNEWINV_PAYMENTS_ARRAY_BuildGrid();
	}
}




function  POSNEWINV_BtnPayCardBtn(){
	$('#POSNEWINV_PUPPAYCARD_Ammount').val(POSNEWINV_METRHTA);
	$('#POSNEWINV_PUPPAYCARD_Total').html(POSNEWINV_METRHTA);
	$('#POSNEWINV_PUPPAYCARD_Tips').val('0,00');
	$('#POSNEWINV_PUPPAYCARD_Window').show();
	
	
	$('#POSNEWINV_PUPPAYCARD_RoundTipsTo1').unbind("click").click(function(event) {
		   var currTip = 0;
		   var currPoso =  validatefix( $('#POSNEWINV_PUPPAYCARD_Ammount').val() );
		   currPoso = parseFloat(currPoso)+0.01;
		   currTip =  Math.ceil(currPoso)  -   currPoso ;  
		   currTip = parseFloat(currTip)+0.01;
		   currTip = parseFloat(currTip).toFixed(2);
		   $('#POSNEWINV_PUPPAYCARD_Tips').val(currTip);
		   POSNEWINV_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		
		});
	
	
	
	$('#POSNEWINV_PUPPAYCARD_RoundTipsTo2').unbind("click").click(function(event) {
		   var currTip = 0;
		   var currPoso =  validatefix( $('#POSNEWINV_PUPPAYCARD_Ammount').val() );
		   currPoso = parseFloat(currPoso)+0.01;
		   currTip = (Math.ceil(currPoso / 2) * 2) -   currPoso ; 
		   currTip = parseFloat(currTip)+0.01;
		   currTip = parseFloat(currTip).toFixed(2);
		   $('#POSNEWINV_PUPPAYCARD_Tips').val(currTip);
		   POSNEWINV_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		});
	
	
	
	
	
	
	$('#POSNEWINV_PUPPAYCARD_RoundTipsTo5').unbind("click").click(function(event) {
		   var currTip = 0;
		   var currPoso =  validatefix( $('#POSNEWINV_PUPPAYCARD_Ammount').val() );
		   currPoso = parseFloat(currPoso)+0.01;
		   //alert('currPoso: '+currPoso);
		   currTip =  (Math.ceil(currPoso / 5) * 5) -   currPoso ; 
		   currTip = parseFloat(currTip)+0.01;
		   currTip = parseFloat(currTip).toFixed(2);
		   $('#POSNEWINV_PUPPAYCARD_Tips').val(currTip);
		   POSNEWINV_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		});
	

	
	
	$('#POSNEWINV_PUPPAYCARD_Ammount').unbind("change").change(function(event) {
		   POSNEWINV_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		});
	
	$('#POSNEWINV_PUPPAYCARD_Tips').unbind("change").change(function(event) {
		   POSNEWINV_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		});
	
	
	
	
	$('#POSNEWINV_PUPPAYCARD_Window').show();
	$('#POSNEWINV_PUPPAYCARD_OkBtn').unbind("click").click(function(event){ POSNEWINV_PAYMENTS_ARRAY_AddToPaymentsList();  $("#POSNEWINV_PUPPAYCARD_Window").hide();});
	
}



function POSNEWINV_PAYMENTS_CalculateCurrCardAmmountTipsTotal(){
	   var currTip =  validatefix( $('#POSNEWINV_PUPPAYCARD_Tips').val() );
	   var currPoso =  validatefix( $('#POSNEWINV_PUPPAYCARD_Ammount').val() );
	   var currTotal = parseFloat(currPoso)+ parseFloat(currTip);
	   currTotal = parseFloat(currTotal).toFixed(2);
	   $('#POSNEWINV_PUPPAYCARD_Total').html(currTotal);
}






function POSNEWINV_PAYMENTS_ARRAY_AddToPaymentsList(){
	
    var currPoso = validatefix( $('#POSNEWINV_PUPPAYCARD_Ammount').val() );
    
    if(parseFloat(currPoso)>parseFloat(POSNEWINV_METRHTA) ){currPoso = POSNEWINV_METRHTA;}
    
    //alert('Poso: '+ currPoso);
    
    
    POSNEWINV_PAYMENTS_ARRAY_getPosoMetrita();
    	
	var myPostArr= [];	
	myPostArr[0] = validatefix( $('#POSNEWINV_PUPPAYCARD_PayDev').val() );
	myPostArr[1]  = $("#POSNEWINV_PUPPAYCARD_PayDev option:selected").text();
	//myPostArr[1] = POSNEWINV_PAYMENTS_ARRAY[POSNEWINV_PAYMENTS_ARRAY_POS][1];
	//myPostArr[2] = validatefixNum( $('#POSNEWINV_PUPPAYCARD_Ammount').val() );
	//myPostArr[3] = validatefixNum( $('#POSNEWINV_PUPPAYCARD_Tips').val() );
	
	myPostArr[2] =currPoso;
	myPostArr[3] = parseFloat(validatefix( $('#POSNEWINV_PUPPAYCARD_Tips').val() )).toFixed(2);   ;
	
	

	if( currPoso  >0){
		POSNEWINV_PAYMENTS_ARRAY.push(myPostArr);
	}
	
	POSNEWINV_PAYMENTS_ARRAY_getPosoMetrita();
	POSNEWINV_PAYMENTS_ARRAY_BuildGrid();
	
}
*/



/*
 * currTotal = currTotal.toFixed(2);
	
	if(currTotal<POSNEWINV_TOTAL){POSNEWINV_PAYMENTS_ARRAY_Init();}
	POSNEWINV_TOTAL = parseFloat(currTotal);
 */




