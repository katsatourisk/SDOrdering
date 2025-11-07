//Copyright Droggitis IT Systems



var POSNEWTBLMV_PASSED_ACCID = '-1';
var POSNEWTBLMV_PASSED_ACCNAME = '..';
var POSNEWTBLMV_PASSED_TBLID = '-1';



var POSNEWTBLMV_ARRAY = new Array();
POSNEWTBLMV_ARRAY_POS_ORD = -1;
POSNEWTBLMV_ARRAY_POS_OL = -1;

var POSNEWTBLMV_ARRAY_currTOTAL='0';
var POSNEWTBLMV_ARRAY_StageFlt='%';



var POSNEWTBLMV_TABLES_ARRAY = new Array();
var POSNEWTBLMV_TABLES_ARRAY_POS = 0;



$(document).ready(function(){
	
	$('#POSNEWTBLMV_CancelBtn').unbind("click").click(function(event) {
			//$("#pos_newpay").hide(); 
		    tab100();
		
		});
	
	$('#POSNEWTBLMV_OkBtn').dblclick(false);
	$('#POSNEWTBLMV_OkBtn').unbind("click").click(function(event) {
		 var CurrClickTimeStamp = new Date().getTime();
		  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
		  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
		  
		  $.when(POSNEWTBLMV_ARRAY_OkBtnGoJSON()).done(function(){
			  tab100();
			 // $("#pos_newpay").hide();
		   }); 
	});
	
	
	
});




function POSNEWTBLMV_Init(){
	//JOBNAME='Εξόφληση Λογαριασμού';
	//$('#JobName').html(JOBNAME);

	$.when( POSNEWTBLMV_TABLES_ARRAY_getJSON() ).done(function(){
			 $.when(POSNEWTBLMV_ARRAY_getJSON()).done(function(){
				 
					
					$('#POSNEWTBLMV_BtnSelectAll').unbind("click").click(function(event) {
						 var CurrClickTimeStamp = new Date().getTime();
						  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
						  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
						POSNEWTBLMV_BtnSelectALL();
					});
					$('#POSNEWTBLMV_BtnSelectNone').unbind("click").click(function(event) {
						 var CurrClickTimeStamp = new Date().getTime();
						  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
						  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
						POSNEWTBLMV_BtnSelectNONE();
					});
					
					/*
					$('#POSNEWTBLMV_BtnAccAll').unbind("click").click(function(event) {
						 var CurrClickTimeStamp = new Date().getTime();
						  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
						  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
						POSNEWTBLMV_ARRAY_StageFlt='%';
						POSNEWTBLMV_Init();
					});
					
					$('#POSNEWTBLMV_BtnAccIssued').unbind("click").click(function(event) {
						 var CurrClickTimeStamp = new Date().getTime();
						  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
						  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
						POSNEWTBLMV_ARRAY_StageFlt='2';
						POSNEWTBLMV_Init();
					});
					
					$('#POSNEWTBLMV_BtnAccOrdered').unbind("click").click(function(event) {
						 var CurrClickTimeStamp = new Date().getTime();
						  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
						  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
						POSNEWTBLMV_ARRAY_StageFlt='1';
						POSNEWTBLMV_Init();
					});
					*/
					
				  //POSNEWTBLMV_ARRAY_BuildGrid();
			 });
	 });
}


	

function  POSNEWTBLMV_TABLES_ARRAY_getJSON(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = POSNEWTBLMV_PASSED_ACCID;
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"006_10",jDataArr:myPostArr},
        success:function(data){
         POSNEWTBLMV_TABLES_ARRAY =[];
         POSNEWTBLMV_TABLES_ARRAY = data;
         POSNEWTBLMV_TABLES_ARRAY_POS = 0; 
         POSNEWTBLMV_TABLES_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}




function  POSNEWTBLMV_TABLES_ARRAY_BuildGrid(){
	
	var DivHtml = '';

	
	var currArrayLenght1 = POSNEWTBLMV_TABLES_ARRAY.length;
	for (var n=0; n< currArrayLenght1; n++){
		var currTblDivId = 'POSNEWTBLMV_Tbl_'+n;
		var currTblName = POSNEWTBLMV_TABLES_ARRAY[n][1];		
		DivHtml += '<div class="planTbl';
		if(POSNEWTBLMV_TABLES_ARRAY[n][8]=="1") {  DivHtml += ' planTblStage1 ';}
		if(POSNEWTBLMV_TABLES_ARRAY[n][8]=="2") {  DivHtml += ' planTblStage2 ';}
		

		DivHtml += '" id="'+currTblDivId+'" style="position:relative; float:left; margin:5px; background-image:url(../img/'+POSNEWTBLMV_TABLES_ARRAY[n][4]+'); ';
		DivHtml += ' background-size:50px 50px; background-repeat:no-repeat; background-position: top center;" '
		DivHtml +=	' onclick="POSNEWTBLMV_SetSelectedGridPos('+n+');"><a>'+currTblName+'</a></div>';
		//alert('currTblDivHtml  '+currTblDivHtml);
		//$("#POSNEWTBLMV_Content").append(currTblDivHtml);
	}
	
	
	$('#POSNEWTBLMV_DivMvToTbl').html(DivHtml);

	
}


function POSNEWTBLMV_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	POSNEWTBLMV_TABLES_ARRAY_POS = inValint;

	var JQcurrSelTblDivId = '#POSNEWTBLMV_Tbl_'+inValStr;
	$('#POSNEWTBLMV_DivMvToTbl .planTbl').removeClass("planTblSelected");
	$(JQcurrSelTblDivId).addClass('planTblSelected');	
}



	


function POSNEWTBLMV_ARRAY_getJSON(){
	
	//POSNEWTBLMV_ARRAY_ZERO_Init();
	//POSNEWTBLMV_ARRAY_DisplayTotalsData();
	
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] =   POSNEWTBLMV_PASSED_ACCID;
	myPostArr[2] = POSNEWTBLMV_ARRAY_StageFlt;  //stage asked
	//myPostArr[3] = 'MOVETBL';
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"100_10",jDataArr:myPostArr},
        success:function(data){
        	//POSNEWTBLMV_ARRAY_ZERO_Init();
        	if(data.length>0){
        		POSNEWTBLMV_ARRAY = data;
        	}else{   POSNEWTBLMV_ARRAY_ZERO_Init();  }
        	
        	//POSNEWTBLMV_ARRAY_DisplayTotalsData();
        	POSNEWTBLMV_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}





function POSNEWTBLMV_ARRAY_BuildGrid(){
		
	var DivHtml = '';
    
    var POSNEWTBLMV_ARRAY_OrdersLength = POSNEWTBLMV_ARRAY[1].length;
    for(var ord=0; ord<POSNEWTBLMV_ARRAY_OrdersLength; ord++){
        DivHtml +='<div class="POSDivOrderlinesGridOrder" onclick="POSNEWTBLMV_ARRAY_SetSelectedOrder('+ord+')">';  //style="background-color:#404040 ; color:#EBF5FF;"
        DivHtml +='<div class="POSDivOrderlinesGridOrderTime"  >'+ (POSNEWTBLMV_ARRAY[1][ord][1]).toString().substr(11,5) +'</div>';
        DivHtml +='<div class="POSDivOrderlinesGridOrderWaiter"  >'+ (POSNEWTBLMV_ARRAY[1][ord][4]).toString() +'</div>';
        DivHtml += '</div>';  //end tr
        
        var POSNEWTBLMV_ARRAY_CurrOrderOLsLentgh = POSNEWTBLMV_ARRAY[1][ord][7].length;
        for(var ol=0; ol<POSNEWTBLMV_ARRAY_CurrOrderOLsLentgh; ol++){
             DivHtml +='<div id="POSNEWTBLMV_DivOrderlines_Line_'+ord+'_'+ol+'"  class="POSDivOrderlinesGridItem"  onclick="POSNEWTBLMV_ARRAY_SetSelectedGridPos('+ord+','+ol+');">';
        	 var currOLitemQTY = Math.round(( parseFloat( POSNEWTBLMV_ARRAY[1][ord][7][ol][3] ) )*1000)/1000
        	 
             DivHtml +='<div class="POSDivOrderlinesGridItemItemName"  >'+((POSNEWTBLMV_ARRAY[1][ord][7][ol][2]).toString()) +'</div>';
             var  POSNEWTBLMV_thisitemblockPrice = parseFloat(POSNEWTBLMV_ARRAY[1][ord][7][ol][4]);
             var  POSNEWTBLMV_thisitemblockRemarks = '';
        	 
        	 var POSNEWTBLMV_ARRAY_CurrOrderREMOLsLentgh = POSNEWTBLMV_ARRAY[1][ord][7][ol][10].length;
        	 for(var remln=0; remln<POSNEWTBLMV_ARRAY_CurrOrderREMOLsLentgh; remln++){
        		POSNEWTBLMV_thisitemblockRemarks += ((POSNEWTBLMV_ARRAY[1][ord][7][ol][10][remln][1]).toString()) + ", ";
        		POSNEWTBLMV_thisitemblockPrice +=  parseFloat(POSNEWTBLMV_ARRAY[1][ord][7][ol][10][remln][3]);
        	 }//end for remln
             DivHtml +='<div class="POSDivOrderlinesGridItemQty"  >'+ currOLitemQTY.toString() +'</div>';
        	 DivHtml +='<div class="POSDivOrderlinesGridRemarksDescr"  >'+(POSNEWTBLMV_thisitemblockRemarks.toString()) +'</div>';
        	 DivHtml +='<div class="POSDivOrderlinesGridItemPrice"  >'+(POSNEWTBLMV_thisitemblockPrice.toFixed(2).toString()) +'</div>';
        	 
        	 DivHtml += '</div>';  //end item tr
        	 
        	 
        }//end for ol
        
    }//end for ord
	   
       
	$('#POSNEWTBLMV_DivOrderLines').html(DivHtml);
	
	POSNEWTBLMV_ARRAY_CalculateTotal();
	   
}


function POSNEWTBLMV_ARRAY_SetSelectedOrder(inOrd){
	inOrdint = parseInt(inOrd);
	inOrdStr= inOrd.toString();
	
	$('#POSNEWTBLMV_DivOrderLines .POSDivOrderlinesGridItem').removeClass("POSDivOrderlinesGridItemSelected");
	
	var POSNEWTBLMV_ARRAY_CurrOrderOLsLentgh = POSNEWTBLMV_ARRAY[1][inOrdint][7].length;
	for(var ol=0; ol<POSNEWTBLMV_ARRAY_CurrOrderOLsLentgh; ol++){
		var inValStr = ol.toString();
		var JQcurrSelTblDivId = '#POSNEWTBLMV_DivOrderlines_Line_'+inOrdStr+'_'+inValStr;
		if($(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
			$(JQcurrSelTblDivId).removeClass('POSDivOrderlinesGridItemDoNOTproceed');
		}else{
			$(JQcurrSelTblDivId).addClass('POSDivOrderlinesGridItemDoNOTproceed');
		} 
	 }
	  POSNEWTBLMV_ARRAY_CalculateTotal();
}







function POSNEWTBLMV_ARRAY_SetSelectedGridPos(inOrd,inVal){
	inOrdint = parseInt(inOrd);
	inValint = parseInt(inVal);
	if(inOrdint>=0 && inValint>=0){
		inValStr = inVal.toString();
		inOrdStr= inOrd.toString();
		
		// POSNEWTBLMV_ARRAY_POS = inValint;
		POSNEWTBLMV_ARRAY_POS_ORD = inOrd;
		POSNEWTBLMV_ARRAY_POS_OL = inVal;
		
		var JQcurrSelTblDivId = '#POSNEWTBLMV_DivOrderlines_Line_'+inOrdStr+'_'+inValStr;
		$('#POSNEWTBLMV_DivOrderLines .POSDivOrderlinesGridItem').removeClass("POSDivOrderlinesGridItemSelected");
		$(JQcurrSelTblDivId).addClass('POSDivOrderlinesGridItemSelected');
		
		if($(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
			$(JQcurrSelTblDivId).removeClass('POSDivOrderlinesGridItemDoNOTproceed');
		}else{
			$(JQcurrSelTblDivId).addClass('POSDivOrderlinesGridItemDoNOTproceed');
		}
		
		
	}
	  POSNEWTBLMV_ARRAY_CalculateTotal();
}











function POSNEWTBLMV_BtnSelectALL(){
	$('#POSNEWTBLMV_DivOrderLines .POSDivOrderlinesGridItem').removeClass("POSDivOrderlinesGridItemSelected");
	var POSNEWTBLMV_ARRAY_OrdersLength = POSNEWTBLMV_ARRAY[1].length;
    for(var ord=0; ord<POSNEWTBLMV_ARRAY_OrdersLength; ord++){
    	var OrdStr= ord.toString();
    	var POSNEWTBLMV_ARRAY_CurrOrderOLsLentgh = POSNEWTBLMV_ARRAY[1][ord][7].length;
    	for(var ol=0; ol<POSNEWTBLMV_ARRAY_CurrOrderOLsLentgh; ol++){
    		var OLStr= ol.toString();
    		var JQcurrSelTblDivId = '#POSNEWTBLMV_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
    		if($(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
    			$(JQcurrSelTblDivId).removeClass('POSDivOrderlinesGridItemDoNOTproceed');
    		}
    	}//end for ol
    }//end for ord
    POSNEWTBLMV_ARRAY_CalculateTotal();
}



function POSNEWTBLMV_BtnSelectNONE(){
	$('#POSNEWTBLMV_DivOrderLines .POSDivOrderlinesGridItem').removeClass("POSDivOrderlinesGridItemSelected");
	var POSNEWTBLMV_ARRAY_OrdersLength = POSNEWTBLMV_ARRAY[1].length;
    for(var ord=0; ord<POSNEWTBLMV_ARRAY_OrdersLength; ord++){
    	var OrdStr= ord.toString();
    	var POSNEWTBLMV_ARRAY_CurrOrderOLsLentgh = POSNEWTBLMV_ARRAY[1][ord][7].length;
    	for(var ol=0; ol<POSNEWTBLMV_ARRAY_CurrOrderOLsLentgh; ol++){
    		var OLStr= ol.toString();
    		var JQcurrSelTblDivId = '#POSNEWTBLMV_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
    		if(!$(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
    			$(JQcurrSelTblDivId).addClass('POSDivOrderlinesGridItemDoNOTproceed');
    		}
    	}//end for ol
    }//end for ord
    POSNEWTBLMV_ARRAY_CalculateTotal();
}





/*                      0       1        2      3             4                   5                   6                  7               8                9
 *   $sql10="SELECT t1.id,t1.`name`,t1.stage,t1.dttm,t2.id AS tblId, '-1' AS waiterId, '0.00' AS accTotal, '0.00' AS accBalance , t1.fk_customers , t3.`name` 
            FROM `accounts` t1 LEFT JOIN tables t2 ON t1.fk_tables=t2.id LEFT JOIN customers t3 ON t1.fk_customers=t3.id  
            WHERE t1.id='$AccId'; ";
 */

function POSNEWTBLMV_ARRAY_ZERO_Init(){
	POSNEWTBLMV_ARRAY_POS=0;
	POSNEWTBLMV_ARRAY  = [];
	POSNEWTBLMV_ARRAY[0] =[]  //    array() //GENERAL INFO
	POSNEWTBLMV_ARRAY[0][0] ='-1'; //AccId
	POSNEWTBLMV_ARRAY[0][1] ='';   //AccName
	POSNEWTBLMV_ARRAY[0][2] ='-1'   // AccStage
	POSNEWTBLMV_ARRAY[0][3] ='2020-01-01 00:00:00';   //AccDttm
	POSNEWTBLMV_ARRAY[0][4] ='-1'  //TblId
	POSNEWTBLMV_ARRAY[0][5] ='-1'  //chargeWaiterID
	POSNEWTBLMV_ARRAY[0][6] = '0.00'  ; //AccTotal
	POSNEWTBLMV_ARRAY[0][7]= '0.00'  ; //accbalance
	POSNEWTBLMV_ARRAY[0][8] = '1'  ; //accCustomer
	POSNEWTBLMV_ARRAY[0][8] = 'ΠΕΛΑΤΗΣ ΛΙΑΝΙΚΗΣ'  ; //accName

	POSNEWTBLMV_ARRAY[1]   =[] //    array() //Orders
	POSNEWTBLMV_ARRAY[1][0]   =[] 
	POSNEWTBLMV_ARRAY[1][0][0] = '-1';  //orderId
	POSNEWTBLMV_ARRAY[1][0][1] ='----/--/-- --:--:--'; //orderDttm
	POSNEWTBLMV_ARRAY[1][0][2] ='-1';   // orderStage
	POSNEWTBLMV_ARRAY[1][0][3] ='-1'; // orderWaiterId
	POSNEWTBLMV_ARRAY[1][0][4] ='NONE'; //orderWaiterName
	POSNEWTBLMV_ARRAY[1][0][5] =''; //NULL
	POSNEWTBLMV_ARRAY[1][0][6] =''; //NULL

	POSNEWTBLMV_ARRAY[1][0][7] =[];     
	POSNEWTBLMV_ARRAY[1][0][7][0] =[]; // array() // Orderlines
	POSNEWTBLMV_ARRAY[1][0][7][0][0] = '-1';   //ordlnId
	POSNEWTBLMV_ARRAY[1][0][7][0][1] = '-1';  // ordln itemId
	POSNEWTBLMV_ARRAY[1][0][7][0][2] = '';  //ordln itemName
	POSNEWTBLMV_ARRAY[1][0][7][0][3] = '0'; //ordln qty
	POSNEWTBLMV_ARRAY[1][0][7][0][4] = '0.00'; // ordln price
	POSNEWTBLMV_ARRAY[1][0][7][0][5] = '-1';  //ordln stage
	POSNEWTBLMV_ARRAY[1][0][7][0][6] = '-1';  //ordln srvOrderId
	POSNEWTBLMV_ARRAY[1][0][7][0][7] = '';  //ordln srvOrderName
	POSNEWTBLMV_ARRAY[1][0][7][0][8] = ''; // NULL
	POSNEWTBLMV_ARRAY[1][0][7][0][9] = ''; // NULL
	
	POSNEWTBLMV_ARRAY[1][0][7][0][10] =[] ;  //  array() // Orderline Remarks
	POSNEWTBLMV_ARRAY[1][0][7][0][10][0] =[] 
	POSNEWTBLMV_ARRAY[1][0][7][0][10][0][0] = '-1'; //con Id
	POSNEWTBLMV_ARRAY[1][0][7][0][10][0][1] = '';  //con Name
	POSNEWTBLMV_ARRAY[1][0][7][0][10][0][2] ='0'; //con qty
	POSNEWTBLMV_ARRAY[1][0][7][0][10][0][3] ='0.00'; //con Price
	POSNEWTBLMV_ARRAY[1][0][7][0][10][0][4] = '-1';  //con fk_RemarkMult
	POSNEWTBLMV_ARRAY[1][0][7][0][10][0][5] = '';   //con fk_RemarkMult NAME
}





function POSNEWTBLMV_ARRAY_CalculateTotal(){
	var currTotal =0;
	var POSNEWTBLMV_ARRAY_OrdersLength = POSNEWTBLMV_ARRAY[1].length;
	for(var ord=0; ord<POSNEWTBLMV_ARRAY_OrdersLength; ord++){
    	var OrdStr= ord.toString();
    	var POSNEWTBLMV_ARRAY_CurrOrderOLsLentgh = POSNEWTBLMV_ARRAY[1][ord][7].length;
    	for(var ol=0; ol<POSNEWTBLMV_ARRAY_CurrOrderOLsLentgh; ol++){
    		var OLStr = ol.toString();
    		var JQcurrSelTblDivId = '#POSNEWTBLMV_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
    		if(!$(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
	    		 currTotal += parseFloat(POSNEWTBLMV_ARRAY[1][ord][7][ol][4] ); 
	    		 var POSNEWTBLMV_ARRAY_CurrOrderREMOLsLentgh = POSNEWTBLMV_ARRAY[1][ord][7][ol][10].length;
	        	 for(var remln=0; remln<POSNEWTBLMV_ARRAY_CurrOrderREMOLsLentgh; remln++){
	        		 currTotal +=  parseFloat(POSNEWTBLMV_ARRAY[1][ord][7][ol][10][remln][3]);
	        	 }//end for remln
        	}//end if 

    	}//end for ol
    }//end for ord
	currTotal = currTotal.toFixed(2);
	POSNEWTBLMV_ARRAY_currTOTAL = currTotal;
	$('#POSNEWTBLMV_TopDivTotalsNum').html(currTotal);
	


}








function POSNEWTBLMV_ARRAY_OkBtnGoJSON(){
	
	
			var SelectedOrderlines=0;
			var TotalOrderlines=0;
			
			
			var myPostArr= [];	
			myPostArr[0] = POSNEWTBLMV_ARRAY[0];
			
			myPostArr[1] = [];
			var POSNEWTBLMV_ARRAY_OrdersLength = POSNEWTBLMV_ARRAY[1].length;
			for(var ord=0; ord<POSNEWTBLMV_ARRAY_OrdersLength; ord++){
				myPostArr[1][ord]=[];
				myPostArr[1][ord][0] = POSNEWTBLMV_ARRAY[1][ord][0];
				myPostArr[1][ord][1] = POSNEWTBLMV_ARRAY[1][ord][1];
				myPostArr[1][ord][2] = POSNEWTBLMV_ARRAY[1][ord][2];
				myPostArr[1][ord][3] = POSNEWTBLMV_ARRAY[1][ord][3];
				myPostArr[1][ord][4] = POSNEWTBLMV_ARRAY[1][ord][4];
				myPostArr[1][ord][5] = POSNEWTBLMV_ARRAY[1][ord][5];
				myPostArr[1][ord][6] = POSNEWTBLMV_ARRAY[1][ord][6];
				myPostArr[1][ord][7] =[];
		    	var OrdStr= ord.toString();
		    	var POSNEWTBLMV_ARRAY_CurrOrderOLsLentgh = POSNEWTBLMV_ARRAY[1][ord][7].length;
		    	for(var ol=0; ol<POSNEWTBLMV_ARRAY_CurrOrderOLsLentgh; ol++){
		    		TotalOrderlines+=1;
		    		var OLStr = ol.toString();
		    		var JQcurrSelTblDivId = '#POSNEWTBLMV_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
		    		if(!$(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
		    			(myPostArr[1][ord][7]).push(POSNEWTBLMV_ARRAY[1][ord][7][ol]);
		    			SelectedOrderlines += 1;
		        	}//end if 
		
		    	}//end for ol
		    }//end for ord	
			myPostArr[2] = USER_ID;
			myPostArr[3] = '-1';
			myPostArr[4] = POSNEWTBLMV_TABLES_ARRAY[POSNEWTBLMV_TABLES_ARRAY_POS][0];
			myPostArr[5] = 0;
			myPostArr[6] = 0;   //Is Whole Table
			if(SelectedOrderlines==TotalOrderlines){myPostArr[6] = 1;   }
			
			//alert(print_r(myPostArr));

			
			
				
			return  $.ajax({
		        type:'POST',
		        url:'jdatain.php',
		        dataType: "json",
		        data:{param:"001_50",jDataArr:myPostArr},
		        success:function(data){
		        	
		        // POSNEWTBLMV_SRVORDER_ARRAY_BuildGrid();
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
		    
		   
	
}






