//Copyright Droggitis IT Systems



var POSNEWVIEW_PASSED_ACCID = '-1';
var POSNEWVIEW_PASSED_ACCNAME = '..';
var POSNEWVIEW_PASSED_TBLID = '-1';



var POSNEWVIEW_ARRAY = new Array();
POSNEWVIEW_ARRAY_POS_ORD = -1;
POSNEWVIEW_ARRAY_POS_OL = -1;

var POSNEWVIEW_ARRAY_currTOTAL='0';
var POSNEWVIEW_ARRAY_StageFlt='1';


$(document).ready(function(){
	
	$('#POSNEWVIEW_CancelBtn').unbind("click").click(function(event) {
			//$("#pos_newpay").hide(); 
		    tab100();
		
		});
	
	$('#POSNEWVIEW_OkBtn').dblclick(false);
	
	
	

	$('#POSNEWVIEW_OkBtn').unbind("click").click(function(event) {
		
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		
		  $.when(POSNEWVIEW_ARRAY_OkBtnGoJSON()).done(function(){
			  tab100();
			 // $("#pos_newpay").hide();
		   }); 
	});
	
	
	
	$('#POSNEWVIEW_BtnPrintTo').unbind("click").click(function(event) {
		
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		
		  $.when(POSNEWVIEW_ARRAY_PrintTempCashRegBtnGoJSON()).done(function(){
			  tab100();
			 // $("#pos_newpay").hide();
		   }); 
	});
	
	//   POSNEWVIEW_ARRAY_PrintTempCashRegBtnGoJSON
	
	
	
});



function POSNEWVIEW_Init(){
	//JOBNAME='Εξόφληση Λογαριασμού';
	//$('#JobName').html(JOBNAME);


			 $.when(POSNEWVIEW_ARRAY_getJSON()).done(function(){
				 
					
					$('#POSNEWVIEW_BtnSelectAll').unbind("click").click(function(event) {
						POSNEWVIEW_BtnSelectALL();
					});
					$('#POSNEWVIEW_BtnSelectNone').unbind("click").click(function(event) {
						POSNEWVIEW_BtnSelectNONE();
					});
					
					
					$('#POSNEWVIEW_BtnAccAll').unbind("click").click(function(event) {
						POSNEWVIEW_ARRAY_StageFlt='%';
						POSNEWVIEW_Init();
					});
					
					$('#POSNEWVIEW_BtnAccIssued').unbind("click").click(function(event) {
						POSNEWVIEW_ARRAY_StageFlt='2';
						POSNEWVIEW_Init();
					});
					
					$('#POSNEWVIEW_BtnAccOrdered').unbind("click").click(function(event) {
						POSNEWVIEW_ARRAY_StageFlt='1';
						POSNEWVIEW_Init();
					});
					
				  //POSNEWVIEW_ARRAY_BuildGrid();
			 });
}






function POSNEWVIEW_ARRAY_getJSON(){
	
	//POSNEWVIEW_ARRAY_ZERO_Init();
	//POSNEWVIEW_ARRAY_DisplayTotalsData();
	
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] =   POSNEWVIEW_PASSED_ACCID;
	myPostArr[2] = POSNEWVIEW_ARRAY_StageFlt;  //stage asked
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"100_10",jDataArr:myPostArr},
        success:function(data){
        	//POSNEWVIEW_ARRAY_ZERO_Init();
        	if(data.length>0){
        		POSNEWVIEW_ARRAY = data;
        	}else{   POSNEWVIEW_ARRAY_ZERO_Init();  }
        	
        	//POSNEWVIEW_ARRAY_DisplayTotalsData();
        	POSNEWVIEW_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}





function POSNEWVIEW_ARRAY_BuildGrid(){
		
	var DivHtml = '';
    
    var POSNEWVIEW_ARRAY_OrdersLength = POSNEWVIEW_ARRAY[1].length;
    for(var ord=0; ord<POSNEWVIEW_ARRAY_OrdersLength; ord++){
        DivHtml +='<div class="POSDivOrderlinesGridOrder" onclick="POSNEWVIEW_ARRAY_SetSelectedOrder('+ord+')">';  //style="background-color:#404040 ; color:#EBF5FF;"
        DivHtml +='<div class="POSDivOrderlinesGridOrderTime"  >'+ (POSNEWVIEW_ARRAY[1][ord][1]).toString().substr(11,5) +'</div>';
        DivHtml +='<div class="POSDivOrderlinesGridOrderWaiter"  >'+ (POSNEWVIEW_ARRAY[1][ord][4]).toString() +'</div>';
        DivHtml += '</div>';  //end tr
        
        var POSNEWVIEW_ARRAY_CurrOrderOLsLentgh = POSNEWVIEW_ARRAY[1][ord][7].length;
        for(var ol=0; ol<POSNEWVIEW_ARRAY_CurrOrderOLsLentgh; ol++){
             DivHtml +='<div id="POSNEWVIEW_DivOrderlines_Line_'+ord+'_'+ol+'"  class="POSDivOrderlinesGridItem"  onclick="POSNEWVIEW_ARRAY_SetSelectedGridPos('+ord+','+ol+');">';
        	 var currOLitemQTY = Math.round(( parseFloat( POSNEWVIEW_ARRAY[1][ord][7][ol][3] ) )*1000)/1000
        	 
             DivHtml +='<div class="POSDivOrderlinesGridItemItemName"  >'+((POSNEWVIEW_ARRAY[1][ord][7][ol][2]).toString()) +'</div>';
             var  POSNEWVIEW_thisitemblockPrice = parseFloat(POSNEWVIEW_ARRAY[1][ord][7][ol][4]);
             var  POSNEWVIEW_thisitemblockRemarks = '';
        	 
        	 var POSNEWVIEW_ARRAY_CurrOrderREMOLsLentgh = POSNEWVIEW_ARRAY[1][ord][7][ol][10].length;
        	 for(var remln=0; remln<POSNEWVIEW_ARRAY_CurrOrderREMOLsLentgh; remln++){
        		POSNEWVIEW_thisitemblockRemarks += ((POSNEWVIEW_ARRAY[1][ord][7][ol][10][remln][1]).toString()) + ", ";
        		POSNEWVIEW_thisitemblockPrice +=  parseFloat(POSNEWVIEW_ARRAY[1][ord][7][ol][10][remln][3]);
        	 }//end for remln
             DivHtml +='<div class="POSDivOrderlinesGridItemQty"  >'+ currOLitemQTY.toString() +'</div>';
        	 DivHtml +='<div class="POSDivOrderlinesGridRemarksDescr"  >'+(POSNEWVIEW_thisitemblockRemarks.toString()) +'</div>';
        	 DivHtml +='<div class="POSDivOrderlinesGridItemPrice"  >'+(POSNEWVIEW_thisitemblockPrice.toFixed(2).toString()) +'</div>';
        	 
        	 DivHtml += '</div>';  //end item tr
        	 
        	 
        }//end for ol
        
    }//end for ord
	   
       
	$('#POSNEWVIEW_DivOrderLines').html(DivHtml);
	
	POSNEWVIEW_ARRAY_CalculateTotal();
	   
}


function POSNEWVIEW_ARRAY_SetSelectedGridPos(inOrd,inVal){
	inOrdint = parseInt(inOrd);
	inValint = parseInt(inVal);
	if(inOrdint>=0 && inValint>=0){
		inValStr = inVal.toString();
		inOrdStr= inOrd.toString();
		
		// POSNEWVIEW_ARRAY_POS = inValint;
		POSNEWVIEW_ARRAY_POS_ORD = inOrd;
		POSNEWVIEW_ARRAY_POS_OL = inVal;
		
		var JQcurrSelTblDivId = '#POSNEWVIEW_DivOrderlines_Line_'+inOrdStr+'_'+inValStr;
		$('#POSNEWVIEW_DivOrderLines .POSDivOrderlinesGridItem').removeClass("POSDivOrderlinesGridItemSelected");
		$(JQcurrSelTblDivId).addClass('POSDivOrderlinesGridItemSelected');
		
		if($(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
			$(JQcurrSelTblDivId).removeClass('POSDivOrderlinesGridItemDoNOTproceed');
		}else{
			$(JQcurrSelTblDivId).addClass('POSDivOrderlinesGridItemDoNOTproceed');
		}
		
		
	}
	  POSNEWVIEW_ARRAY_CalculateTotal();
}




function POSNEWVIEW_ARRAY_SetSelectedOrder(inOrd){
	inOrdint = parseInt(inOrd);
	inOrdStr= inOrd.toString();
	
	$('#POSNEWVIEW_DivOrderLines .POSDivOrderlinesGridItem').removeClass("POSDivOrderlinesGridItemSelected");
	
	var POSNEWVIEW_ARRAY_CurrOrderOLsLentgh = POSNEWVIEW_ARRAY[1][inOrdint][7].length;
	for(var ol=0; ol<POSNEWVIEW_ARRAY_CurrOrderOLsLentgh; ol++){
		var inValStr = ol.toString();
		var JQcurrSelTblDivId = '#POSNEWVIEW_DivOrderlines_Line_'+inOrdStr+'_'+inValStr;
		if($(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
			$(JQcurrSelTblDivId).removeClass('POSDivOrderlinesGridItemDoNOTproceed');
		}else{
			$(JQcurrSelTblDivId).addClass('POSDivOrderlinesGridItemDoNOTproceed');
		} 
	 }
	  POSNEWVIEW_ARRAY_CalculateTotal();
}










function POSNEWVIEW_BtnSelectALL(){
	$('#POSNEWVIEW_DivOrderLines .POSDivOrderlinesGridItem').removeClass("POSDivOrderlinesGridItemSelected");
	var POSNEWVIEW_ARRAY_OrdersLength = POSNEWVIEW_ARRAY[1].length;
    for(var ord=0; ord<POSNEWVIEW_ARRAY_OrdersLength; ord++){
    	var OrdStr= ord.toString();
    	var POSNEWVIEW_ARRAY_CurrOrderOLsLentgh = POSNEWVIEW_ARRAY[1][ord][7].length;
    	for(var ol=0; ol<POSNEWVIEW_ARRAY_CurrOrderOLsLentgh; ol++){
    		var OLStr= ol.toString();
    		var JQcurrSelTblDivId = '#POSNEWVIEW_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
    		if($(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
    			$(JQcurrSelTblDivId).removeClass('POSDivOrderlinesGridItemDoNOTproceed');
    		}
    	}//end for ol
    }//end for ord
    POSNEWVIEW_ARRAY_CalculateTotal();
}



function POSNEWVIEW_BtnSelectNONE(){
	$('#POSNEWVIEW_DivOrderLines .POSDivOrderlinesGridItem').removeClass("POSDivOrderlinesGridItemSelected");
	var POSNEWVIEW_ARRAY_OrdersLength = POSNEWVIEW_ARRAY[1].length;
    for(var ord=0; ord<POSNEWVIEW_ARRAY_OrdersLength; ord++){
    	var OrdStr= ord.toString();
    	var POSNEWVIEW_ARRAY_CurrOrderOLsLentgh = POSNEWVIEW_ARRAY[1][ord][7].length;
    	for(var ol=0; ol<POSNEWVIEW_ARRAY_CurrOrderOLsLentgh; ol++){
    		var OLStr= ol.toString();
    		var JQcurrSelTblDivId = '#POSNEWVIEW_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
    		if(!$(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
    			$(JQcurrSelTblDivId).addClass('POSDivOrderlinesGridItemDoNOTproceed');
    		}
    	}//end for ol
    }//end for ord
    POSNEWVIEW_ARRAY_CalculateTotal();
}




function POSNEWVIEW_ARRAY_ZERO_Init(){
	POSNEWVIEW_ARRAY_POS=0;
	POSNEWVIEW_ARRAY  = [];
	POSNEWVIEW_ARRAY[0] =[]  //    array() //GENERAL INFO
	POSNEWVIEW_ARRAY[0][1] ='-1'; //AccId
	POSNEWVIEW_ARRAY[0][2] ='';   //AccName
	POSNEWVIEW_ARRAY[0][3] ='-1'   // AccStage
	POSNEWVIEW_ARRAY[0][4] ='----/--/-- --:--:--';   //AccDttm
	POSNEWVIEW_ARRAY[0][5] ='-1'  //TblId
	POSNEWVIEW_ARRAY[0][6] ='-1'  //chargeWaiterName
	POSNEWVIEW_ARRAY[0][7] = '0.00'  ; //AccTotal
	POSNEWVIEW_ARRAY[0][8] = '0.00'  ; //accbalance

	POSNEWVIEW_ARRAY[1]   =[] //    array() //Orders
	POSNEWVIEW_ARRAY[1][0]   =[] 
	POSNEWVIEW_ARRAY[1][0][0] = '-1';  //orderId
	POSNEWVIEW_ARRAY[1][0][1] ='----/--/-- --:--:--'; //orderDttm
	POSNEWVIEW_ARRAY[1][0][2] ='-1';   // orderStage
	POSNEWVIEW_ARRAY[1][0][3] ='-1'; // orderWaiterId
	POSNEWVIEW_ARRAY[1][0][4] ='NONE'; //orderWaiterName
	POSNEWVIEW_ARRAY[1][0][5] =''; //NULL
	POSNEWVIEW_ARRAY[1][0][6] =''; //NULL

	POSNEWVIEW_ARRAY[1][0][7] =[];     
	POSNEWVIEW_ARRAY[1][0][7][0] =[]; // array() // Orderlines
	POSNEWVIEW_ARRAY[1][0][7][0][0] = '-1';   //ordlnId
	POSNEWVIEW_ARRAY[1][0][7][0][1] = '-1';  // ordln itemId
	POSNEWVIEW_ARRAY[1][0][7][0][2] = '';  //ordln itemName
	POSNEWVIEW_ARRAY[1][0][7][0][3] = '0'; //ordln qty
	POSNEWVIEW_ARRAY[1][0][7][0][4] = '0.00'; // ordln price
	POSNEWVIEW_ARRAY[1][0][7][0][5] = '-1';  //ordln stage
	POSNEWVIEW_ARRAY[1][0][7][0][6] = '-1';  //ordln srvOrderId
	POSNEWVIEW_ARRAY[1][0][7][0][7] = '';  //ordln srvOrderName
	POSNEWVIEW_ARRAY[1][0][7][0][8] = ''; // NULL
	POSNEWVIEW_ARRAY[1][0][7][0][9] = ''; // NULL
	
	POSNEWVIEW_ARRAY[1][0][7][0][10] =[] ;  //  array() // Orderline Remarks
	POSNEWVIEW_ARRAY[1][0][7][0][10][0] =[] 
	POSNEWVIEW_ARRAY[1][0][7][0][10][0][0] = '-1'; //con Id
	POSNEWVIEW_ARRAY[1][0][7][0][10][0][1] = '';  //con Name
	POSNEWVIEW_ARRAY[1][0][7][0][10][0][2] ='0'; //con qty
	POSNEWVIEW_ARRAY[1][0][7][0][10][0][3] ='0.00'; //con Price
	POSNEWVIEW_ARRAY[1][0][7][0][10][0][4] = '-1';  //con fk_RemarkMult
	POSNEWVIEW_ARRAY[1][0][7][0][10][0][5] = '';   //con fk_RemarkMult NAME
}





function POSNEWVIEW_ARRAY_CalculateTotal(){
	var currTotal =0;
	var POSNEWVIEW_ARRAY_OrdersLength = POSNEWVIEW_ARRAY[1].length;
	for(var ord=0; ord<POSNEWVIEW_ARRAY_OrdersLength; ord++){
    	var OrdStr= ord.toString();
    	var POSNEWVIEW_ARRAY_CurrOrderOLsLentgh = POSNEWVIEW_ARRAY[1][ord][7].length;
    	for(var ol=0; ol<POSNEWVIEW_ARRAY_CurrOrderOLsLentgh; ol++){
    		var OLStr = ol.toString();
    		var JQcurrSelTblDivId = '#POSNEWVIEW_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
    		if(!$(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
	    		 currTotal += parseFloat(POSNEWVIEW_ARRAY[1][ord][7][ol][4] ); 
	    		 var POSNEWVIEW_ARRAY_CurrOrderREMOLsLentgh = POSNEWVIEW_ARRAY[1][ord][7][ol][10].length;
	        	 for(var remln=0; remln<POSNEWVIEW_ARRAY_CurrOrderREMOLsLentgh; remln++){
	        		 currTotal +=  parseFloat(POSNEWVIEW_ARRAY[1][ord][7][ol][10][remln][3]);
	        	 }//end for remln
        	}//end if 

    	}//end for ol
    }//end for ord
	currTotal = currTotal.toFixed(2);
	POSNEWVIEW_ARRAY_currTOTAL = currTotal;
	$('#POSNEWVIEW_TopDivTotalsNum').html(currTotal);
	


}














function POSNEWVIEW_ARRAY_OkBtnGoJSON(){
	
	
			var myPostArr= [];	
			myPostArr[0] = POSNEWVIEW_ARRAY[0];
			
			myPostArr[1] = [];
			var POSNEWVIEW_ARRAY_OrdersLength = POSNEWVIEW_ARRAY[1].length;
			for(var ord=0; ord<POSNEWVIEW_ARRAY_OrdersLength; ord++){
				myPostArr[1][ord]=[];
				myPostArr[1][ord][0] = POSNEWVIEW_ARRAY[1][ord][0];
				myPostArr[1][ord][1] = POSNEWVIEW_ARRAY[1][ord][1];
				myPostArr[1][ord][2] = POSNEWVIEW_ARRAY[1][ord][2];
				myPostArr[1][ord][3] = POSNEWVIEW_ARRAY[1][ord][3];
				myPostArr[1][ord][4] = POSNEWVIEW_ARRAY[1][ord][4];
				myPostArr[1][ord][5] = POSNEWVIEW_ARRAY[1][ord][5];
				myPostArr[1][ord][6] = POSNEWVIEW_ARRAY[1][ord][6];
				myPostArr[1][ord][7] =[];
		    	var OrdStr= ord.toString();
		    	var POSNEWVIEW_ARRAY_CurrOrderOLsLentgh = POSNEWVIEW_ARRAY[1][ord][7].length;
		    	for(var ol=0; ol<POSNEWVIEW_ARRAY_CurrOrderOLsLentgh; ol++){
		    		var OLStr = ol.toString();
		    		var JQcurrSelTblDivId = '#POSNEWVIEW_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
		    		if(!$(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
		    			(myPostArr[1][ord][7]).push(POSNEWVIEW_ARRAY[1][ord][7][ol]);
		        	}//end if 
		
		    	}//end for ol
		    }//end for ord	
			myPostArr[2] = USER_ID;
		

				
			return  $.ajax({
		        type:'POST',
		        url:'jdatain.php',
		        dataType: "json",
		        data:{param:"001_40",jDataArr:myPostArr},
		        success:function(data){
		        	
		        // POSNEWVIEW_SRVORDER_ARRAY_BuildGrid();
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
	
}








function POSNEWVIEW_ARRAY_PrintTempCashRegBtnGoJSON(){
	
	
			var myPostArr= [];	
			myPostArr[0] = POSNEWVIEW_ARRAY[0];
			
			myPostArr[1] = [];
			var POSNEWVIEW_ARRAY_OrdersLength = POSNEWVIEW_ARRAY[1].length;
			for(var ord=0; ord<POSNEWVIEW_ARRAY_OrdersLength; ord++){
				myPostArr[1][ord]=[];
				myPostArr[1][ord][0] = POSNEWVIEW_ARRAY[1][ord][0];
				myPostArr[1][ord][1] = POSNEWVIEW_ARRAY[1][ord][1];
				myPostArr[1][ord][2] = POSNEWVIEW_ARRAY[1][ord][2];
				myPostArr[1][ord][3] = POSNEWVIEW_ARRAY[1][ord][3];
				myPostArr[1][ord][4] = POSNEWVIEW_ARRAY[1][ord][4];
				myPostArr[1][ord][5] = POSNEWVIEW_ARRAY[1][ord][5];
				myPostArr[1][ord][6] = POSNEWVIEW_ARRAY[1][ord][6];
				myPostArr[1][ord][7] =[];
		    	var OrdStr= ord.toString();
		    	var POSNEWVIEW_ARRAY_CurrOrderOLsLentgh = POSNEWVIEW_ARRAY[1][ord][7].length;
		    	for(var ol=0; ol<POSNEWVIEW_ARRAY_CurrOrderOLsLentgh; ol++){
		    		var OLStr = ol.toString();
		    		var JQcurrSelTblDivId = '#POSNEWVIEW_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
		    		if(!$(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
		    			(myPostArr[1][ord][7]).push(POSNEWVIEW_ARRAY[1][ord][7][ol]);
		        	}//end if 
		
		    	}//end for ol
		    }//end for ord	
			myPostArr[2] = USER_ID;
		

				
			return  $.ajax({
		        type:'POST',
		        url:'jdatain.php',
		        dataType: "json",
		        data:{param:"001_42",jDataArr:myPostArr},
		        success:function(data){
		        	
		        // POSNEWVIEW_SRVORDER_ARRAY_BuildGrid();
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
	
}




