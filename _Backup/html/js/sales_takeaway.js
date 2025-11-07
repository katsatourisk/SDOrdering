//Copyright Droggitis IT Systems


var SALES3_ARRAY = [];
var SALES3_ARRAY_POS ='-1';
var SALES3_ARRAY_SELID =0;
var SALES3_ARRAY_ACCID ='-3';
var SALES3_ARRAY_TBLID ='-3';


var SALES3_CUSTOMERID = '1';
var SALES3_CUSTOMERNAME = 'ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ';



var SALES3_WAITERS_ARRAY = [];
var SALES3_WAITERS_ARRAY_POS =0;
SALES3_WAITERS_ARRAY[0] = [];
SALES3_WAITERS_ARRAY[0][0] = '0';
SALES3_WAITERS_ARRAY[0][1] = 'NONE..';



var SALES3_PRICELISTS_ARRAY = [];

var SALES3_GROUPS_ARRAY_POS ='-1';
var SALES3_CATS_ARRAY_POS ='-1';
var SALES3_ITEMS_ARRAY_POS ='-1';
var SALES3_PRICELISTS_ARRAY_POS ='0';


var SALES3_ARRAY_currTOTAL='0';

var SALES3_UserTypedNotes = '';

var SALES3_isFututeDttm = '0';
var SALES3_FututeDttm = '0';


var SALES3_CARDS_ARRAY = [];
var SALES3_CARDS_ARRAY_POS ='-1';



var SALES3_PARGROUPS_ARRAY =[];
var SALES3_PARGROUPS_ARRAY_POS = '0';
var SALES3_PARGROUPS_ARRAY_ID = '0';



var SALES3_PAYMENTS_ARRAY = [];
var SALES3_PAYMENTS_ARRAY_POS = 0;
var SALES3_TOTAL=0;
var SALES3_METRHTA = 0;






$(document).ready(function(){
	
	$("#SALES3_ChosenCustomerName").html(SALES3_CUSTOMERNAME);
	


	
	$('#SALES3_BtnSelectParGroup').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  SALES3_PARGROUPS_ARRAY_BuildGrid();
		 
	});
	
	
	
	$('#SALES3_CancelBtn').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
			
			SALES3_PASSED_CUSTOMERID = '1';
			SALES3_CUSTOMERNAME = 'ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ';
			$("#SALES3_ChosenCustomerName").html(SALES3_CUSTOMERNAME);
			SALES3_ARRAY_ZERO_Init();
			SALES3_PAYMENTS_ARRAY_Init();
			 SALES3_ARRAY_CalculateTotal();
			 SALES3_PAYMENTS_ARRAY_getPosoMetrita();
			 SALES3_PAYMENTS_ARRAY_BuildGrid();
			 SALES3_ARRAY_BuildGrid();
		});
	
	
	$('#SALES3_OkBtn').dblclick(false);
	$('#SALES3_OkBtn').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;

		  $.when(SALES3_ARRAY_OkBtnGoJSON()).done(function(){
			    ISDELIVERY_EXTRAORDER ='0';
				SALES3_PASSED_CUSTOMERID = '1';
				SALES3_CUSTOMERNAME = 'ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ';
				$("#SALES3_ChosenCustomerName").html(SALES3_CUSTOMERNAME);
				SALES3_CUSTOMERID = '1'
				ΣALES3_CUSTOMERNAME = 'ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ';
				SALES3_ARRAY_ZERO_Init();
				SALES3_PAYMENTS_ARRAY_Init();
				 SALES3_ARRAY_CalculateTotal();
				 SALES3_PAYMENTS_ARRAY_getPosoMetrita();
				 SALES3_PAYMENTS_ARRAY_BuildGrid();
				 SALES3_ARRAY_BuildGrid();
				
		   }); 
	});
	
	
	$('#SALES3_BtnCustomerBottom').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		  RSYSTEM_REQUEST = "POSSALES3_SELECTCUSTOMER_InsideOrder"; 
		 SALES3_UserTypedNotes = '';
	     tab300();
	});
	
	
	$('#SALES3_BtnPayCard').unbind("click").click(function(event) {
		SALES3_BtnPayCardBtn();
		});
	
	
	$('#SALES3_PUPPAYCARD_TopCloseID').unbind("click").click(function(event) {
		$('#SALES3_PUPPAYCARD_Window').hide();
		});
	$('#SALES3_PUPPAYCARD_CancelBtn').unbind("click").click(function(event) {
		$('#SALES3_PUPPAYCARD_Window').hide();
		});

	
	
	
	
	$('#SALES3_PUP_inputval').unbind("keyboard").keyboard({ layout : 'num' });
	$('#SALES3_PUP_QTYqtyval').unbind("keyboard").keyboard({ layout : 'num' });
	$('#SALES3_PUP_QTYitemval').unbind("keyboard").keyboard({ layout : 'num' });
	$('#SALES3_PUP_QTYtotalval').unbind("keyboard").keyboard({ layout : 'num' });
	$('#SALES3_PUPPAYCARD_Ammount').unbind("keyboard").keyboard({ layout : 'num' });
	$('#SALES3_PUPPAYCARD_Tips').unbind("keyboard").keyboard({ layout : 'num' });	
});










function SALES3_Init(){
	SALES3_ARRAY_ZERO_Init();
	SALES3_PAYMENTS_ARRAY_Init();
	$("#SALES3_ChosenCustomerName").html(SALES3_CUSTOMERNAME);
	
	$.when(SALES3_PARGROUPS_ARRAY_getJSON()).done(function(){
	  $.when(SALES3_CARDS_ARRAY_getJSON()).done(function(){
		  $.when(SALES3_PRICELISTS_ARRAY_getJSON()).done(function(){
			  $.when(SALES3_WAITERS_ARRAY_getJSON()).done(function(){
				  $.when(SALES3_GROUPS_ARRAY_getJSON()).done(function(){
					  $.when(SALES3_CATS_ARRAY_getJSON()).done(function(){
						  $.when(SALES3_ITEMS_ARRAY_getJSON()).done(function(){
							  		
								
							  

								$('#SALES3_BtnExtras').unbind("click").click(function(event) {
									var SALES3_ARRAY_LinesLength = SALES3_ARRAY[1][0][7].length;
									if(SALES3_ARRAY_LinesLength>0){
										$("#MenuContainer").hide();
										//$('#pos_new').hide();
										$('#pos_newremarks').show();
										RSYSTEM_REQUEST = "GET_REMARK_FOR_TAKEAWAY";
										POSNEWREMARKS_Init();
									}
									});
								
								
								$('#SALES3_BtnQtyPlus').unbind("click").click(function(event) {
									SALES3_ARRAY_QtyAdd();   
								});
								
								$('#SALES3_BtnQtyMinus').unbind("click").click(function(event) {
									SALES3_ARRAY_QtyMinus();   
								});
								
								$('#SALES3_BtnTrash').unbind("click").click(function(event) {
									SALES3_ARRAY_BtnTrash();
								});
								
								$('#SALES3_BtnChangePrice').unbind("click").click(function(event) {
									SALES3_BtnChangeItemLinePrice();
								});

								$('#SALES3_BtnChangeQtyPrice').unbind("click").click(function(event) {
									SALES3_BtnChangeItemLineQtyPrice();
								});
								
								$('#SALES3_BtnPriceList').unbind("click").click(function(event) {
									SALES3_PRICELISTS_ARRAY_BuildGrid();
								});
								
							  
								$('#SALES3_BtnOrderNotesBottom').unbind("click").click(function(event) {
									SALES3_BtnOrderNotesBottom();
								});
								
								$('#SALES3_BtnLastCustomerOrder').unbind("click").click(function(event) {
									SALES3_BtnLastCustomerOrder();
								});

							  
								SALES3_ARRAY_BuildGrid();
								
						  }); 
					   }); 
				   });  
			   });  
		   });  
	   });  
	 });  
	  
	  SALES3_UserTypedNotes = '';
	
}





//*****************************************************************************************

function SALES3_PRICELISTS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;
	myPostArr[2] = 'TAKEAWAY';

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_20",jDataArr:myPostArr},
        success:function(data){
        SALES3_PRICELISTS_ARRAY =[];
        SALES3_PRICELISTS_ARRAY = data;
        SALES3_PRICELISTS_ARRAY_POS = 0; 
        
        //SALES3_PRICELISTS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}


function SALES3_PRICELISTS_ARRAY_BuildGrid(){
	var DivHtml = '';
	var currArrayLenght = SALES3_PRICELISTS_ARRAY.length;
	if(currArrayLenght>0){SALES3_PRICELISTS_ARRAY_POS=0;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="BottomSelectionContainerBlock" id="SALES3_PRICELISTS_Btn'+n+'"   onClick="SALES3_PRICELISTS_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+SALES3_PRICELISTS_ARRAY[n][1]+'</a></div>';
	}	
	$('#SALES3_PUP_BottomSELECTWindow').html(DivHtml);
	
	var newDivHeight = (currArrayLenght+1)*50+10 + 'px';
	$('#SALES3_PUP_BottomSELECTWindow').css("height",newDivHeight);
	$('#SALES3_PUP_BottomSELECTWindow').toggle() ;
}





function  SALES3_PRICELISTS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	SALES3_PRICELISTS_ARRAY_POS = inValint;
	if(SALES3_ARRAY_POS>=0){
		SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][8] = SALES3_PRICELISTS_ARRAY[SALES3_PRICELISTS_ARRAY_POS][0];
	}
	$('#SALES3_PUP_BottomSELECTWindow').toggle() ;
	SALES3_ITEMS_ARRAY_getJSON();
}


//*********************************************************************************************


function SALES3_WAITERS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_30",jDataArr:myPostArr},
        success:function(data){
        SALES3_WAITERS_ARRAY =[];
        SALES3_WAITERS_ARRAY = data;
        SALES3_WAITERS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}


function SALES3_WAITERS_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#SALES3_TopDivWaiters').html(DivHtml);
	
	DivHtml = '';
	var currArrayLenght = SALES3_WAITERS_ARRAY.length;
	
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock50" id="SALES3_WAITERS_Btn'+n+'"   onClick="SALES3_WAITERS_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+SALES3_WAITERS_ARRAY[n][1]+'</a></div>';
	}	
	$('#SALES3_TopDivWaiters').html(DivHtml);
	if(currArrayLenght>0){  SALES3_WAITERS_ARRAY_SetSelectedGridPos(0) ; }
}



function SALES3_WAITERS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	SALES3_WAITERS_ARRAY_POS = inValint;
	var SALES3_WAITERS_JQBtn = '#SALES3_WAITERS_Btn'+ inValStr; 
	$('#SALES3_TopDivWaiters  .POSDivItemBlock50').removeClass("POSDivItemBlock50Selected");
	$(SALES3_WAITERS_JQBtn).addClass( "POSDivItemBlock50Selected" );
	
	
	
	SALES3_PAYMENTS_ARRAY[0][4]  = SALES3_WAITERS_ARRAY[SALES3_WAITERS_ARRAY_POS][0];
	SALES3_PAYMENTS_ARRAY[0][5]  = SALES3_WAITERS_ARRAY[SALES3_WAITERS_ARRAY_POS][1];
	
	SALES3_ARRAY[0][5] =  SALES3_WAITERS_ARRAY[SALES3_WAITERS_ARRAY_POS][0];
	SALES3_ARRAY[1][0][3]  = SALES3_WAITERS_ARRAY[SALES3_WAITERS_ARRAY_POS][0];
	SALES3_ARRAY[1][0][4]  = SALES3_WAITERS_ARRAY[SALES3_WAITERS_ARRAY_POS][1];
	
	 SALES3_PAYMENTS_ARRAY_getPosoMetrita();
     SALES3_PAYMENTS_ARRAY_BuildGrid();
	
}




//**************************************************************************************************



function SALES3_GROUPS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_50",jDataArr:myPostArr},
        success:function(data){
         SALES3_GROUPS_ARRAY =[];
         SALES3_GROUPS_ARRAY = data;
         SALES3_GROUPS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}


function  SALES3_GROUPS_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#SALES3_TopDivGroups').html(DivHtml);
	
	DivHtml = '';
	var currArrayLenght =  SALES3_GROUPS_ARRAY.length;
	if(currArrayLenght>0){ SALES3_GROUPS_ARRAY_POS=1;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock" id="SALES3_GROUPS_'+n+'" onClick="SALES3_GROUPS_ARRAY_SetSelectedGridPos('+n+');" style="height:55px;border-color:#3399FF">';
		DivHtml += '<a>'+ SALES3_GROUPS_ARRAY[n][1]+'</a></div>';
	}	
	
	$('#SALES3_TopDivGroups').html(DivHtml);
}





function  SALES3_GROUPS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	 SALES3_GROUPS_ARRAY_POS = inValint;
	 SALES3_CATS_ARRAY_getJSON();
}



//*************************************************************************************************


function SALES3_CATS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = SALES3_GROUPS_ARRAY[SALES3_GROUPS_ARRAY_POS][0];

	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_52",jDataArr:myPostArr},
        success:function(data){
         SALES3_CATS_ARRAY =[];
         SALES3_CATS_ARRAY = data;
           var currArrayLenghtCats =  SALES3_CATS_ARRAY.length;
     	   if(currArrayLenghtCats>0){ SALES3_CATS_ARRAY_POS=0;}
         SALES3_CATS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}



function  SALES3_CATS_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#SALES3_TopDivCategs').html(DivHtml);
	
	DivHtml = '';
	var currArrayLenght =  SALES3_CATS_ARRAY.length;
	if(currArrayLenght>0){ SALES3_CATS_ARRAY_POS=0;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock" id="SALES3_CATS_'+n+'"  onClick="SALES3_CATS_ARRAY_SetSelectedGridPos('+n+');" style="background-color:'+SALES3_CATS_ARRAY[n][2]+'">';
		DivHtml += '<a>'+ SALES3_CATS_ARRAY[n][1]+'</a></div>';
	}	
	$('#SALES3_TopDivCategs').html(DivHtml);
}



function  SALES3_CATS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	//if(inValint=''){inValint=0;}
	 SALES3_CATS_ARRAY_POS = inValint;
	 SALES3_ITEMS_ARRAY_getJSON();
}


//**************************************************************************************************************






function SALES3_ITEMS_ARRAY_getJSON(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = SALES3_CATS_ARRAY[SALES3_CATS_ARRAY_POS][0];
	myPostArr[2] = SALES3_PRICELISTS_ARRAY[SALES3_PRICELISTS_ARRAY_POS][0];
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_54",jDataArr:myPostArr},
        success:function(data){
         SALES3_ITEMS_ARRAY =[];
         SALES3_ITEMS_ARRAY = data;
         SALES3_ITEMS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}


function  SALES3_ITEMS_ARRAY_BuildGrid(){
	
	var DivHtml = '';
	$('#SALES3_ItemsDiv').html(DivHtml);
	
	var currItemPortions = 0;
	DivHtml = '';
	var currArrayLenght =  SALES3_ITEMS_ARRAY.length;
	if(currArrayLenght>0){ SALES3_ITEMS_ARRAY_POS=1;}
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock" id="SALES3_ITEMS_'+n+'"   onClick="SALES3_ITEMS_ARRAY_SetSelectedGridPos('+n+');"  style="background-color:'+SALES3_ITEMS_ARRAY[n][2]+'">';
		currItemPortions = parseInt(SALES3_ITEMS_ARRAY[n][3], 10);
		if(currItemPortions<5 && currItemPortions>0){
			DivHtml += '<a>'+ SALES3_ITEMS_ARRAY[n][1]+'</a><div class="POSDivItemBlockPortions" style="color:red;">'+SALES3_ITEMS_ARRAY[n][3]+'</div>';
		}else{
			DivHtml += '<a>'+ SALES3_ITEMS_ARRAY[n][1]+'</a><div class="POSDivItemBlockPortions">'+SALES3_ITEMS_ARRAY[n][3]+'</div>';
		}
		
		if(SALES3_ITEMS_ARRAY[n][6]=='0'){
			DivHtml += '<div class="POSDivItemBlockIsForSaleNo">.</div>';
		}
		
		DivHtml += '</div>';
		
	}	
	$('#SALES3_ItemsDiv').html(DivHtml);
	SALES3_ARRAY_POS = 0;
}





function  SALES3_ITEMS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	SALES3_ITEMS_ARRAY_POS = inValint;
	
	if(SALES3_ITEMS_ARRAY[SALES3_ITEMS_ARRAY_POS][6]=='1'){
	
	
	 var currOrderLine = [];
	 currOrderLine[0] =  '-1';
	 currOrderLine[1] =  SALES3_ITEMS_ARRAY[SALES3_ITEMS_ARRAY_POS][0];
	 currOrderLine[2] =  SALES3_ITEMS_ARRAY[SALES3_ITEMS_ARRAY_POS][1];
	 currOrderLine[3] =  '1';
	 currOrderLine[4] =  SALES3_ITEMS_ARRAY[SALES3_ITEMS_ARRAY_POS][5];
	 currOrderLine[5] =  '1';
	 currOrderLine[6] =  SALES3_ITEMS_ARRAY[SALES3_ITEMS_ARRAY_POS][4];	
	 currOrderLine[7] =  '5';    //OLA MAZI	 
	 currOrderLine[8] =  SALES3_PRICELISTS_ARRAY[SALES3_PRICELISTS_ARRAY_POS][0];
	 currOrderLine[9] = SALES3_ITEMS_ARRAY[SALES3_ITEMS_ARRAY_POS][8];
	 currOrderLine[10] =  [];
	 currOrderLine[11] = SALES3_ITEMS_ARRAY[SALES3_ITEMS_ARRAY_POS][9];
	 
	 
	 SALES3_ARRAY[1][0][7].push(currOrderLine);
	 
	 var SALES3_ARRAY_LinesLength = SALES3_ARRAY[1][0][7].length;
	 SALES3_ARRAY_POS = SALES3_ARRAY_LinesLength-1;
	 SALES3_ARRAY_SetSelectedGridPos(SALES3_ARRAY_POS);
	 
	 SALES3_ARRAY_BuildGrid();
	 $('#SALES3_DivOrderlines').scrollTop(2000);
	 
	 
	 if(SALES3_ITEMS_ARRAY[SALES3_ITEMS_ARRAY_POS][7]=='1'){
		 //Auto Open Remarks Screen
		 var SALES3_ARRAY_LinesLength = SALES3_ARRAY[1][0][7].length;
			if(SALES3_ARRAY_LinesLength>0){
				$("#MenuContainer").hide();
				//$('#pos_new').hide();
				RSYSTEM_REQUEST = "GET_REMARK_FOR_TAKEAWAY";
				POSNEWREMARKS_Init();
				$('#pos_newremarks').show();
				
			}
		 
	 }
	 
	 
	}//end if for sale
}





//******************************************************************************************



function SALES3_ARRAY_getJSON(){
	
}




function SALES3_ARRAY_BuildGrid(){

	   var DivHtml = '';

       DivHtml +='<div class="POSDivTable" >';

       var SALES3_ARRAY_LinesLength = SALES3_ARRAY[1][0][7].length;
       for(var n=0;n<SALES3_ARRAY_LinesLength;n++){
    	   
            DivHtml +='<div id="SALES3_DivOrderlines_Line'+n+'"  class="POSDivTabletr"  onclick="SALES3_ARRAY_SetSelectedGridPos('+n+');">';
            DivHtml +='<div class="POSDivTabletd"  style="text-align:center;" >'+ ((SALES3_ARRAY[1][0][7][n][3]).toString()) +'</div>';
            DivHtml +='<div class="POSDivTabletd"  style="text-align:left;" >'+((SALES3_ARRAY[1][0][7][n][2]).toString()) +'</div>';
            DivHtml +='<div class="POSDivTabletd"  style="text-align:right;" >'+((SALES3_ARRAY[1][0][7][n][4]).toString()) +'</div>';
            DivHtml += '</div>';  //end tr
            
            
            var  currRemLinesArrSize =  SALES3_ARRAY[1][0][7][n][10].length;
                   
            
            
            for(var rl=0;rl<currRemLinesArrSize;rl++){
	            DivHtml +='<div class="POSDivTabletr" >';
	            DivHtml +='<div class="POSDivTabletd"  style="text-align:center;" > </div>';
	            DivHtml +='<div class="POSDivTabletd"  style="text-align:left;" >'+((SALES3_ARRAY[1][0][7][n][10][rl][1]).toString()) +'</div>';
	            DivHtml +='<div class="POSDivTabletd"  style="text-align:right;" >'+((SALES3_ARRAY[1][0][7][n][10][rl][3]).toString()) +'</div>';
	            DivHtml += '</div>';  //end tr
            }//end for rl
              
        }//end for n
	     DivHtml += '</div>';  //end table
   
	   
	   $('#SALES3_DivOrderlines').html(DivHtml);
	   SALES3_ARRAY_SetSelectedGridPos(SALES3_ARRAY_POS);
	   
	   SALES3_ARRAY_CalculateTotal();
	   SALES3_PAYMENTS_ARRAY_getPosoMetrita();
	   SALES3_PAYMENTS_ARRAY_BuildGrid();
}





function SALES3_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	if(inValint>=0){
		inValStr = inVal.toString();
		SALES3_ARRAY_POS = inValint;
	
		var JQcurrSelTblDivId = '#SALES3_DivOrderlines_Line'+inValStr;
		$('#SALES3_DivOrderlines .POSDivTabletr').removeClass("POSDivTabletrSelected");
		$(JQcurrSelTblDivId).addClass('POSDivTabletrSelected');
		
	}
}







//*****************************************************************************************




function SALES3_ARRAY_CalculateTotal(){
	var currTotal =0;

	var currOLsArrLenght = SALES3_ARRAY[1][0][7].length;
	for (var ol=0; ol< currOLsArrLenght; ol++) {
		currTotal += parseFloat(SALES3_ARRAY[1][0][7][ol][4] );
		var currREMLsArrLenght = SALES3_ARRAY[1][0][7][ol][10].length;
		for (var reml=0; reml< currREMLsArrLenght; reml++) {
			currTotal += parseFloat(SALES3_ARRAY[1][0][7][ol][10][reml][3] );
		}
	}
	currTotal = currTotal.toFixed(2);
	
	$('#SALES3_TopDivTotalsNum').html(currTotal);
	SALES3_ARRAY_currTOTAL = currTotal;
	SALES3_TOTAL  = currTotal;
	SALES3_PAYMENTS_ARRAY_getPosoMetrita();
	SALES3_PAYMENTS_ARRAY_BuildGrid();
	
	//SALES3POPPAY_ARRAY_PASSED_Total = currTotal;
	
	
	
	
}




//*******************************************************************************


function SALES3_ARRAY_QtyAdd(){
	var currQty = SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][3];
	var newQty = parseFloat(currQty) +1;
	SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][3]=newQty.toString();

	 var currPrice = parseFloat(SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][4]).toFixed(2);
	 var newPrice = (parseFloat(newQty * currPrice/currQty)).toFixed(2);	 
	 SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][4]=newPrice.toString();

	 
	 
	 if(SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][11]=='1'){
		 var currREMLsArrLenght = SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][10].length;
			for (var reml=0; reml< currREMLsArrLenght; reml++) {
				var currRLPrice = parseFloat( SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][10][reml][3] );
				var newRLPrice = parseFloat(newQty * currRLPrice/currQty).toFixed(2);
				SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][10][reml][3] = newRLPrice;
				SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][10][reml][2] = newQty;
			}
	 }
	
	 
		
	 SALES3_ARRAY_BuildGrid();
	 SALES3_PAYMENTS_ARRAY_Init();
	 SALES3_PAYMENTS_ARRAY_getPosoMetrita();
	 SALES3_PAYMENTS_ARRAY_BuildGrid();
}



function SALES3_ARRAY_QtyMinus(){
	var currQty = parseFloat(SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][3]);
	var newQty = parseFloat(currQty) -1;
	if(newQty<1){newQty=1;}
	SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][3]=newQty.toString();
	
	 var currPrice = parseFloat(SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][4]).toFixed(2);
	 var newPrice = (parseFloat(newQty * currPrice/currQty)).toFixed(2);
	 SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][4]=newPrice.toString();
	 
	 
	 if(SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][11]=='1'){
		 var currREMLsArrLenght = SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][10].length;
			for (var reml=0; reml< currREMLsArrLenght; reml++) {
				var currRLPrice = parseFloat( SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][10][reml][3] );
				var newRLPrice = parseFloat(newQty * currRLPrice/currQty).toFixed(2);
				SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][10][reml][3] = newRLPrice;
				SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][10][reml][2] = newQty;
			}
	 }
		
	SALES3_ARRAY_BuildGrid();
	
	 SALES3_PAYMENTS_ARRAY_Init();
	 SALES3_PAYMENTS_ARRAY_getPosoMetrita();
	 SALES3_PAYMENTS_ARRAY_BuildGrid();
	 
}




function SALES3_ARRAY_BtnTrash(){
	SALES3_ARRAY[1][0][7].splice(SALES3_ARRAY_POS,1);
	
	 var SALES3_ARRAY_LinesLength = SALES3_ARRAY[1][0][7].length;
	 SALES3_ARRAY_POS = SALES3_ARRAY_LinesLength-1;
	 SALES3_ARRAY_SetSelectedGridPos(SALES3_ARRAY_POS);
	 
	SALES3_ARRAY_BuildGrid();
	SALES3_PAYMENTS_ARRAY_Init();
	 SALES3_PAYMENTS_ARRAY_getPosoMetrita();
	 SALES3_PAYMENTS_ARRAY_BuildGrid();
	
}


//**********************************************************************************************



function  SALES3_BtnChangeItemLinePrice(){
	$('#SALES3_PUP_TopTitle').html('Αλλαγή Αξίας Γραμμής');
	$('#SALES3_PUP_InputTitle').html('Νέα Αξίας Γραμμής');
	var currLinePrice = 0;
	currLinePrice = parseFloat(SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][4])
	var currREMLsArrLenght = SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][10].length;
		for (var reml=0; reml< currREMLsArrLenght; reml++) {
			currLinePrice += parseFloat( SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][10][reml][3] );
		}
	
	var currLinePriceSTR = currLinePrice.toFixed(2);
	$('#SALES3_PUP_inputval').val(currLinePriceSTR);


	$('#SALES3_PopUpWindow').show();;
	$('#SALES3_PUP_CancelBtn').unbind("click").click(function(event){ $("#SALES3_PopUpWindow").hide();;});
	$('#SALES3_PUP_TopCloseID').unbind("click").click(function(event){ $("#SALES3_PopUpWindow").hide();;});
	$('#SALES3_PUP_OkBtn').unbind("click").click(function(event){ SALES3_BtnChangeItemLinePrice_ToArray();  $("#SALES3_PopUpWindow").hide();;});
	
	SALES3_PAYMENTS_ARRAY_Init();
	 SALES3_PAYMENTS_ARRAY_getPosoMetrita();
	 SALES3_PAYMENTS_ARRAY_BuildGrid();

}



function SALES3_BtnChangeItemLinePrice_ToArray(){
	var OkToGo =1;
	var typedVal = validatefixNum( $('#SALES3_PUP_inputval').val() );
	var typedValFloat = parseFloat(typedVal);
	if(typedValFloat<0){ OkToGo =0;   alert("Λάθος Τιμή");}
	if(CURRUSERLEVEL<3){ OkToGo =0;   alert("User Rights NotSet!");}
	if(OkToGo==1){
		 var typedPrice = typedValFloat.toFixed(2);
		 SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][4] = typedPrice;
		 var currREMLsArrLenght = SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][10].length;
			for (var reml=0; reml< currREMLsArrLenght; reml++) {
				SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][10][reml][3] = '0';
			}
		 SALES3_ARRAY_BuildGrid();
	}
}





//******************************************************************************************************************




function SALES3_BtnOrderNotesBottom(){
	$('#SALES3_PUPOrderNotes_TopTitle').html('Σχόλια Παραγγελίας:');
	$('#SALES3_PUPOrderNotes_Notes').val('');
	

	$('#SALES3_PopUpOrderNotesWindow').show();;
	$('#SALES3_PUPOrderNotes_CancelBtn').unbind("click").click(function(event){ $("#SALES3_PopUpOrderNotesWindow").hide();});
	$('#SALES3_PUPOrderNotes_TopCloseID').unbind("click").click(function(event){ $("#SALES3_PopUpOrderNotesWindow").hide();});
	$('#SALES3_PUPOrderNotes_OkBtn').unbind("click").click(function(event){ SALES3_BtnOrderNotesBottom_ToArray();  $("#SALES3_PopUpOrderNotesWindow").hide();});
	
}



function SALES3_BtnOrderNotesBottom_ToArray(){
	SALES3_UserTypedNotes = validatefix( $('#SALES3_PUPOrderNotes_Notes').val() );
	//alert(SALES3_UserTypedNotes);
}


//*********************************************************************************************************



function SALES3_BtnChangeItemLineQtyPrice(){
	$('#SALES3_PUP_QTYTopTitle').html('Αλλαγή Αξίας Γραμμής');
	var currLineQty = 1;
	currLineQty = parseFloat(SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][3]);
	
	var currLinePrice = 0;
	currLinePrice = parseFloat(SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][4])
	var currREMLsArrLenght = SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][10].length;
		for (var reml=0; reml< currREMLsArrLenght; reml++) {
			currLinePrice += parseFloat( SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][10][reml][3] );
	}
	var currLineItemPrice = currLinePrice/currLineQty;	
		
	var currLineQtySTR = currLineQty.toFixed(3);
	$('#SALES3_PUP_QTYqtyval').val(currLineQtySTR);	
	var currLineItemPriceSTR = currLineItemPrice.toFixed(2);
	$('#SALES3_PUP_QTYitemval').val(currLineItemPriceSTR);
	var currLinePriceSTR = currLinePrice.toFixed(2);
	$('#SALES3_PUP_QTYtotalval').val(currLinePriceSTR);

	
	$('#SALES3_PUP_QTYqtyval').unbind('blur').blur(function(event) {
		currLineQty = parseFloat(  validatefixNum( $('#SALES3_PUP_QTYqtyval').val()  ));   
		if(currLineQty<=0){currLineQty = 1;}
		currLineQtySTR = currLineQty.toFixed(3);
		$('#SALES3_PUP_QTYqtyval').val(currLineQtySTR);
		
		currLineItemPrice =  parseFloat(  validatefixNum( $('#SALES3_PUP_QTYitemval').val()  )); 
		if(currLineItemPrice<=0){currLineItemPrice = 1;}
		currLineItemPriceSTR = currLineItemPrice.toFixed(2);
		
		currLinePrice =  currLineQty*currLineItemPrice;
		currLinePriceSTR = currLinePrice.toFixed(2);
		$('#SALES3_PUP_QTYtotalval').val(currLinePriceSTR);
	});
	

	$('#SALES3_PUP_QTYitemval').unbind('blur').blur(function(event) {
		currLineQty = parseFloat(  validatefixNum( $('#SALES3_PUP_QTYqtyval').val()  ));  
		if(currLineQty<=0){currLineQty = 1;}
		currLineQtySTR = currLineQty.toFixed(3);
			
		currLineItemPrice =  parseFloat(  validatefixNum( $('#SALES3_PUP_QTYitemval').val()  ));   
		if(currLineItemPrice<=0){currLineItemPrice = 1;}
		currLineItemPriceSTR = currLineItemPrice.toFixed(2);
		$('#SALES3_PUP_QTYitemval').val(currLineItemPriceSTR);
		
		currLinePrice =  currLineQty*currLineItemPrice;
		currLinePriceSTR = currLinePrice.toFixed(2);
		$('#SALES3_PUP_QTYtotalval').val(currLinePriceSTR);
	});
	
	
	
	$('#SALES3_PUP_QTYtotalval').unbind('blur').blur(function(event) {
		currLineQty = parseFloat(  validatefixNum( $('#SALES3_PUP_QTYqtyval').val()  ));  
		if(currLineQty<=0){currLineQty = 1;}
	
			
		currLineItemPrice =  parseFloat(  validatefixNum( $('#SALES3_PUP_QTYitemval').val()  )); 
		if(currLineItemPrice<=0){currLineItemPrice = 1;}
		currLineItemPriceSTR = currLineItemPrice.toFixed(2);
		
		currLinePrice = parseFloat(  validatefixNum( $('#SALES3_PUP_QTYtotalval').val()  )); 
		currLinePriceSTR = currLinePrice.toFixed(2);
		$('#SALES3_PUP_QTYtotalval').val(currLinePriceSTR);
		
		currLineQty = currLinePrice/currLineItemPrice ; 
		currLineQtySTR = currLineQty.toFixed(3);
		$('#SALES3_PUP_QTYqtyval').val(currLineQtySTR);
		
	});
	
	$('#SALES3_PUP_QTYWindow').show();;
	$('#SALES3_PUP_QTYCancelBtn').unbind("click").click(function(event){ $("#SALES3_PUP_QTYWindow").hide();});
	$('#SALES3_PUP_QTYTopCloseID').unbind("click").click(function(event){ $("#SALES3_PUP_QTYWindow").hide();});
	$('#SALES3_PUP_QTYOkBtn').unbind("click").click(function(event){ SALES3_BtnChangeItemLineQtyPrice_ToArray();  $("#SALES3_PUP_QTYWindow").hide();});
	
	
	SALES3_PAYMENTS_ARRAY_Init();
	 SALES3_PAYMENTS_ARRAY_getPosoMetrita();
	 SALES3_PAYMENTS_ARRAY_BuildGrid();

}



function SALES3_BtnChangeItemLineQtyPrice_ToArray(){
	var OkToGo = 1;
	var typedQTY = validatefixNum( $('#SALES3_PUP_QTYqtyval').val() );
	var typedTotalPrice = validatefixNum( $('#SALES3_PUP_QTYtotalval').val() );
	var typedQTYFLOAT = parseFloat(typedQTY);
	var typedTotalPriceFLOAT = parseFloat(typedTotalPrice);
	if(typedQTYFLOAT<0 || typedTotalPriceFLOAT<0){OkToGo = 0;  alert("Λάθος Τιμές");}
	if(CURRUSERLEVEL<3){OkToGo = 0;  alert("User Rights Not Set");}
	
	if(OkToGo == 1){
		 var userQTY = typedQTYFLOAT.toFixed(3);
		 var userPrice = typedTotalPriceFLOAT.toFixed(2);
		 SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][3] = userQTY;
		 SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][4] = userPrice;
		 var currREMLsArrLenght = SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][10].length;
			for (var reml=0; reml< currREMLsArrLenght; reml++) {
				SALES3_ARRAY[1][0][7][SALES3_ARRAY_POS][10][reml][3] = '0';
			}
		 SALES3_ARRAY_BuildGrid();
	}
}





//*************************************************************************************************************



function SALES3_ARRAY_OkBtnGoJSON(){
	
	 var SALES3_ARRAY_OrderLines_Length = SALES3_ARRAY[1][0][7].length;
	 if(SALES3_ARRAY_OrderLines_Length<1){  		 return false;   	 }
	 
	/*
	
	 for(var ol=0;ol<SALES3_ARRAY_OrderLines_Length;ol++){
		 var SALES3_ARRAY_OrderLineRemarks_Length = SALES3_ARRAY[1][0][7][ol][10].length;
		 if(SALES3_ARRAY_OrderLineRemarks_Length==0){ SALES3_ARRAY[1][0][7][ol][10]="NONE"}
	 }//end for ol
 	   */
	 
	 

	
	SALES3_ARRAY[0][5] =  SALES3_WAITERS_ARRAY[SALES3_WAITERS_ARRAY_POS][0];   //chargeWaiterId
	SALES3_ARRAY[0][8] = SALES3_CUSTOMERID;  //CustId
	SALES3_ARRAY[0][9] = SALES3_CUSTOMERNAME;  //CustName
	SALES3_ARRAY[0][10] = SALES3_UserTypedNotes;  //UserTypedNotes	
	
	
	SALES3_ARRAY[2] = [];    
	SALES3_ARRAY[2] [0] = SALES3_PARGROUPS_ARRAY_ID;
	
	
	SALES3_ARRAY[3] = SALES3_PAYMENTS_ARRAY;
	SALES3_ARRAY[0][14] = SALES3_WAITERS_ARRAY[SALES3_WAITERS_ARRAY_POS][1];   //chargeWaiterName
	SALES3_ARRAY[0][15] = USER_ID;      //added 2023-08-21
	
	
	
	
	var myPostArr= [];	
	myPostArr  = SALES3_ARRAY; 
	

    	 return  $.ajax({
		        type:'POST',
		        url:'jdatain.php',
		        dataType: "json",
		        data:{param:"001_10",jDataArr:myPostArr},
		        success:function(data){
		        	//SALES3_WAITERS_ARRAY =[];
		        	SALES3_CUSTOMERID = '1';
		        	SALES3_CUSTOMERNAME = 'ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ'
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error 001_10!');
			    }
		    });
		

}




//*******************************************************************************************************************
 
function SALES3_BtnLastCustomerOrder(){
	//alert('Under Construction!!!!')
	
	 $.when(SALES3_BtnLastCustomerOrder_getJSON()).done(function(){
			 // ITEMCATS_ARRAY_getJSON();
	   }); 
	
	
	
}




function SALES3_BtnLastCustomerOrder_getJSON(){
	

	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] = SALES3_PASSED_CUSTOMERID; 
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_60",jDataArr:myPostArr},
        success:function(data){
        	
        	//alert(print_r(SALES3_ARRAY[1][0][7]));
        	//alert(print_r(data));    	
        	//(SALES3_ARRAY[1][0][7]).push(data);
        	   var dataArrLength = data.length;
               for(var n=0;n<dataArrLength;n++){
            	   (SALES3_ARRAY[1][0][7]).push(data[n]);
               }
        	
        	//alert(print_r(SALES3_ARRAY[1][0][7]));
        	
        	
        	SALES3_ARRAY_BuildGrid();

        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error 001_10!');
	    }
    });
	
	
}

 







//**********************************************************************************


function SALES3_CARDS_ARRAY_getJSON(){
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"004_10",jDataArr:{}},
        success:function(data){
        SALES3_CARDS_ARRAY =[];
        SALES3_CARDS_ARRAY = data;
        SALES3_CARDS_ARRAY_POS = 0; 

        SALES3_CARDS_ARRAY_BuildSELECT('0');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}







function SALES3_CARDS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="SALES3_PUPPAYCARD_PayDev" >';
	//myHtml +='<option value="%">ΟΛΑ ΤΑ GROUP</option>';
	for (var i=0; i< SALES3_CARDS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SALES3_CARDS_ARRAY[i][0]+'">'+SALES3_CARDS_ARRAY[i][1]+'</option>';
		if(SALES3_CARDS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+SALES3_CARDS_ARRAY[i][0]+'" SELECTED>'+SALES3_CARDS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SALES3_PUPPAYCARD_PayDevBox').innerHTML = myHtml;	
}









//******************************************************************************************************************************************















function SALES3_PAYMENTS_ARRAY_Init(){
	SALES3_PAYMENTS_ARRAY = [];
	SALES3_PAYMENTS_ARRAY[0] = [];              //metrita  - cash
	SALES3_PAYMENTS_ARRAY[0][0] = '1';      //id
	SALES3_PAYMENTS_ARRAY[0][1] = 'ΜΕΤΡΗΤΑ';      //name
	SALES3_PAYMENTS_ARRAY[0][2] = '0';      //ποσο
	SALES3_PAYMENTS_ARRAY[0][3] = '0';      //tips
	//SALES3_PAYMENTS_ARRAY[0][4] = '1';      //Pay waiter Id
   //	SALES3_PAYMENTS_ARRAY[0][5] = 'NONE';      //Pay waiterName
	
	
	SALES3_PAYMENTS_ARRAY[0][4] = SALES3_WAITERS_ARRAY[SALES3_WAITERS_ARRAY_POS][0];
	SALES3_PAYMENTS_ARRAY[0][5] = SALES3_WAITERS_ARRAY[SALES3_WAITERS_ARRAY_POS][1];	
	
	SALES3_PAYMENTS_ARRAY_getPosoMetrita(); 
	SALES3_PAYMENTS_ARRAY_BuildGrid();
}







function SALES3_PAYMENTS_ARRAY_getPosoMetrita(){
	SALES3_METRHTA = parseFloat(SALES3_TOTAL);
	
	var currArrayLenght = SALES3_PAYMENTS_ARRAY.length;
	for (var n=1; n< currArrayLenght; n++) {
		SALES3_METRHTA  = SALES3_METRHTA -  parseFloat(  SALES3_PAYMENTS_ARRAY[n][2] ); 
	}
	SALES3_METRHTA =  parseFloat(SALES3_METRHTA).toFixed(2);
	SALES3_PAYMENTS_ARRAY[0][2] = SALES3_METRHTA;      
}






function SALES3_PAYMENTS_ARRAY_BuildGrid(){
	   var Div4Html = '';
	   
		var currArrayLenght = SALES3_PAYMENTS_ARRAY.length;
		for (var n=0; n< currArrayLenght; n++) {
			 Div4Html +='<div class="POSDivPayGridItem"  onclick="SALES3_PAYMENTS_ARRAY_DeleteGridComponent('+n+');">';
			 Div4Html +='<div class="POSDivPayGridItemName" >'+ (( SALES3_PAYMENTS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';

			 if(n==0){
				 Div4Html +='<div class="POSDivPayGridItemNotes" > w:  '+ SALES3_PAYMENTS_ARRAY[0][5] +'</div>';
			 }
			 
			 
			 if(n>0){
				 Div4Html +='<div class="POSDivPayGridItemNotes" > tips:'+parseFloat(  SALES3_PAYMENTS_ARRAY[n][3]  ).toFixed(2)   +'</div>';
			 }
			 Div4Html +='<div class="POSDivPayGridItemPrice" >'+parseFloat(  SALES3_PAYMENTS_ARRAY[n][2]  ).toFixed(2)   +'</div>';
			 Div4Html +='</div>';
		}//end for  n
	   
	   $('#SALES3_DivPayOptions').html(Div4Html);
	
}




function SALES3_PAYMENTS_ARRAY_DeleteGridComponent(inVal){
	inValint = parseInt(inVal);
	if(inValint>0){
		SALES3_PAYMENTS_ARRAY.splice(inValint, 1);
		SALES3_PAYMENTS_ARRAY_getPosoMetrita();
		SALES3_PAYMENTS_ARRAY_BuildGrid();
	}
}







function  SALES3_BtnPayCardBtn(){
	$('#SALES3_PUPPAYCARD_Ammount').val(SALES3_METRHTA);
	$('#SALES3_PUPPAYCARD_Total').html(SALES3_METRHTA);
	$('#SALES3_PUPPAYCARD_Tips').val('0,00');
	$('#SALES3_PUPPAYCARD_Window').show();
	
	
	$('#SALES3_PUPPAYCARD_RoundTipsTo1').unbind("click").click(function(event) {
		   var currTip = 0;
		   var currPoso =  validatefix( $('#SALES3_PUPPAYCARD_Ammount').val() );
		   currPoso = parseFloat(currPoso)+0.01;
		   currTip =  Math.ceil(currPoso)  -   currPoso ;  
		   currTip = parseFloat(currTip)+0.01;
		   currTip = parseFloat(currTip).toFixed(2);
		   $('#SALES3_PUPPAYCARD_Tips').val(currTip);
		   SALES3_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		
		});
	
	
	
	$('#SALES3_PUPPAYCARD_RoundTipsTo2').unbind("click").click(function(event) {
		   var currTip = 0;
		   var currPoso =  validatefix( $('#SALES3_PUPPAYCARD_Ammount').val() );
		   currPoso = parseFloat(currPoso)+0.01;
		   currTip = (Math.ceil(currPoso / 2) * 2) -   currPoso ; 
		   currTip = parseFloat(currTip)+0.01;
		   currTip = parseFloat(currTip).toFixed(2);
		   $('#SALES3_PUPPAYCARD_Tips').val(currTip);
		   SALES3_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		});
	
	
	
	
	
	
	$('#SALES3_PUPPAYCARD_RoundTipsTo5').unbind("click").click(function(event) {
		   var currTip = 0;
		   var currPoso =  validatefix( $('#SALES3_PUPPAYCARD_Ammount').val() );
		   currPoso = parseFloat(currPoso)+0.01;
		   //alert('currPoso: '+currPoso);
		   currTip =  (Math.ceil(currPoso / 5) * 5) -   currPoso ; 
		   currTip = parseFloat(currTip)+0.01;
		   currTip = parseFloat(currTip).toFixed(2);
		   $('#SALES3_PUPPAYCARD_Tips').val(currTip);
		   SALES3_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		});
	

	
	
	$('#SALES3_PUPPAYCARD_Ammount').unbind("change").change(function(event) {
		   SALES3_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		});
	
	$('#SALES3_PUPPAYCARD_Tips').unbind("change").change(function(event) {
		   SALES3_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		});
	
	
	
	
	$('#SALES3_PUPPAYCARD_Window').show();
	$('#SALES3_PUPPAYCARD_OkBtn').unbind("click").click(function(event){ SALES3_PAYMENTS_ARRAY_AddToPaymentsList();  $("#SALES3_PUPPAYCARD_Window").hide();});
	
}



function SALES3_PAYMENTS_CalculateCurrCardAmmountTipsTotal(){
	   var currTip =  validatefix( $('#SALES3_PUPPAYCARD_Tips').val() );
	   var currPoso =  validatefix( $('#SALES3_PUPPAYCARD_Ammount').val() );
	   var currTotal = parseFloat(currPoso)+ parseFloat(currTip);
	   currTotal = parseFloat(currTotal).toFixed(2);
	   $('#SALES3_PUPPAYCARD_Total').html(currTotal);
}






function SALES3_PAYMENTS_ARRAY_AddToPaymentsList(){
	
var currPoso = validatefix( $('#SALES3_PUPPAYCARD_Ammount').val() );

if(parseFloat(currPoso)>parseFloat(SALES3_METRHTA) ){currPoso = SALES3_METRHTA;}

//alert('Poso: '+ currPoso);


SALES3_PAYMENTS_ARRAY_getPosoMetrita();
	
	var myPostArr= [];	
	myPostArr[0] = validatefix( $('#SALES3_PUPPAYCARD_PayDev').val() );
	myPostArr[1]  = $("#SALES3_PUPPAYCARD_PayDev option:selected").text();
	//myPostArr[1] = SALES3_PAYMENTS_ARRAY[SALES3_PAYMENTS_ARRAY_POS][1];
	myPostArr[2] = validatefixNum( $('#SALES3_PUPPAYCARD_Ammount').val() );
	myPostArr[3] = validatefixNum( $('#SALES3_PUPPAYCARD_Tips').val() );
	
	myPostArr[2] =currPoso;
	myPostArr[3] = parseFloat(validatefix( $('#SALES3_PUPPAYCARD_Tips').val() )).toFixed(2);   ;
	
	

	if( currPoso  >0){
		SALES3_PAYMENTS_ARRAY.push(myPostArr);
	}
	
	SALES3_PAYMENTS_ARRAY_getPosoMetrita();
	SALES3_PAYMENTS_ARRAY_BuildGrid();
	
}








function SALES3_ARRAY_ZERO_Init(){
	SALES3_ARRAY_POS = 0;
	SALES3_ARRAY  = [];
	SALES3_ARRAY[0]  = [];
	
	SALES3_ARRAY[0][0] = '-3';     //AccId   TAKEAWAY
	SALES3_ARRAY[0][1] = 'TAKEAWAY';  //AccName
	SALES3_ARRAY[0][2] = '2';   //AccStage
	SALES3_ARRAY[0][3] ='----/--/-- --:--:--';  //AccDttm
	SALES3_ARRAY[0][4] = '3'; //TblId
	SALES3_ARRAY[0][5] = '-1'; //chargeWaiterId
	SALES3_ARRAY[0][6] = '0'; //AccTotal
	SALES3_ARRAY[0][7] = '0'; //AccBalance
	SALES3_ARRAY[0][8] = '-1'; //CustId
	SALES3_ARRAY[0][9] = 'NONE';  //CustName
	SALES3_ARRAY[0][10]  = '';  //UserTypedNotes
	SALES3_ARRAY[0][11] = '0';    //POSNEW_isFututeDttm
	SALES3_ARRAY[0][12] = '0'; //POSNEW_PickeByCustomer
	SALES3_ARRAY[0][13]  ='----/--/-- --:--:--';  //POSNEW_FututeDttm
	SALES3_ARRAY[0][14]  ='----/--/-- --:--:--'; //POSNEW_FututeDttm
	SALES3_ARRAY[0][15]  = USER_ID;   //  -->>  UserId 2023-08-21
	
	SALES3_ARRAY[1] = [] //orders ARRAY
	SALES3_ARRAY[1][0] = [] //current order  no more than one
	SALES3_ARRAY[1][0][0] = '-1';   //orderId                             
	SALES3_ARRAY[1][0][1] = '----/--/-- --:--:--';  // orderDttm
	SALES3_ARRAY[1][0][2]  ='2' //orderStage
	SALES3_ARRAY[1][0][3]  = '-1';   //orderWaiterId
	SALES3_ARRAY[1][0][4]  = 'NONE';  // orderWaiterName
	SALES3_ARRAY[1][0][5]    = '-1';    //null
	SALES3_ARRAY[1][0][6]    = '-1';   //nul
	SALES3_ARRAY[1][0][7]     = []   //orderlines 
	
	SALES3_ARRAY[2]   = [] //Custom Requests
	SALES3_ARRAY[2][0] = '0'  //Asked ParGroup Id
	
	SALES3_ARRAY[3]  = []  //PAYMENTS ARRAY
	
	
	
	
}





//************************************************************************
//SALES3_PARGROUPS_ARRAY_getJSON

function SALES3_PARGROUPS_ARRAY_getJSON(){
	return  $.ajax({
  type:'POST',
  url:'jresponder.php',
  dataType: "json",
  data:{param:"001_85",jDataArr:{}},
  success:function(data){
  SALES3_PARGROUPS_ARRAY =[];
  SALES3_PARGROUPS_ARRAY = data;
  SALES3_PARGROUPS_ARRAY_POS = 0; 
  SALES3_PARGROUPS_ARRAY_ID = '0';
  
  //SALES3_PARGROUPS_ARRAY_BuildGrid();
  },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
});

}



function SALES3_PARGROUPS_ARRAY_BuildGrid(){
	var DivHtml = '';
	var currArrayLenght = SALES3_PARGROUPS_ARRAY.length;
	if(currArrayLenght>0){
		SALES3_PARGROUPS_ARRAY_POS=0;
		 SALES3_PARGROUPS_ARRAY_ID = '0';
		 }
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="BottomSelectionContainerBlock" id="SALES3_PARGROUPS_Btn'+n+'"   onClick="SALES3_PARGROUPS_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+SALES3_PARGROUPS_ARRAY[n][1]+'</a></div>';
	}	
	$('#SALES3_PUP_BottomSELECTWindowParGroup').html(DivHtml);
	
	var newDivHeight = (currArrayLenght+1)*50+10 + 'px';
	$('#SALES3_PUP_BottomSELECTWindowParGroup').css("height",newDivHeight);
	//$('#SALES3_PUP_BottomSELECTWindow').css("right",'180px;');
	$('#SALES3_PUP_BottomSELECTWindowParGroup').toggle() 
}





function  SALES3_PARGROUPS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	SALES3_PARGROUPS_ARRAY_POS = inValint;
	SALES3_PARGROUPS_ARRAY_ID = SALES3_PARGROUPS_ARRAY[SALES3_PARGROUPS_ARRAY_POS][0];
	$('#SALES3_PUP_BottomSELECTWindowParGroup').toggle() 
}








