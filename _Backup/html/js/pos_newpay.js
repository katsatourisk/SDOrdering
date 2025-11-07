//Copyright Droggitis IT Systems



var POSNEWPAY_PASSED_ACCID = '-1';
var POSNEWPAY_PASSED_ACCNAME = '..';
var POSNEWPAY_PASSED_TBLID = '-1';
var POSNEWPAY_PASSED_SALESMODE = '1';


var POSNEWPAY_ARRAY = [];
var POSNEWPAY_ARRAY_POS_par = -1;
var POSNEWPAY_ARRAY_POS_OL = -1;

var POSNEWPAY_ARRAY_currTOTAL='0';
//var POSNEWPAY_CashDiv = '';
//var POSNEWPAY_CardDiv = '';
//var POSNEWPAY_CreditDiv = '';


//var POSNEWPAY_CARDS_ARRAY = [];
//var POSNEWPAY_CARDS_ARRAY_POS ='-1';


var POSNEWPAY_PAYMENTS_ARRAY = [];


var POSNEWPAY_SELPARAST_TOTAL=0;
var POSNEWPAY_TOTAL = 0;
var POSNEWPAY_SELPARLINES_TOTAL = 0;
var POSNEWPAY_METRHTA = 0;

var POSNEWPAY_WAITERS_ARRAY =[];
var POSNEWPAY_WAITERS_ARRAY_POS=0;


var POSNEWPAY_QRCODEPAYMENTSID=0;
var POSNEWPAY_QRCODEPAYMENTSCONFIRMED=0;







$(document).ready(function(){
			
			$('#POSNEWPAY_PUPPAYCARD_Ammount').unbind("keyboard").keyboard({ layout : 'num' });
			$('#POSNEWPAY_PUPPAYCARD_Tips').unbind("keyboard").keyboard({ layout : 'num' });
			/*
			$('#POSNEWPAY_PAYTYPES_CASH').unbind("keyboard").keyboard({ layout : 'num' });
			$('#POSNEWPAY_PAYTYPES_CARDAMMOUNT').unbind("keyboard").keyboard({ layout : 'num' });
			$('#POSNEWPAY_PAYTYPES_Tips').unbind("keyboard").keyboard({ layout : 'num' });
			$('#POSNEWPAY_PAYTYPES_Credit').unbind("keyboard").keyboard({ layout : 'num' });
			$('#POSNEWPAY_PAYTYPES_inputGOT').unbind("keyboard").keyboard({ layout : 'num' });
			$('#POSNEWPAY_PAYTYPES_inputRESTA').unbind("keyboard").keyboard({ layout : 'num' });
			*/
			
			
			
			$('#POSNEWPAY_CancelBtn').unbind("click").click(function(event) {
				JOBNAME='Πωλήσεις Εντός';
				$('#JobName').html(JOBNAME);
					$("#pos_newpay").hide(); 
				    //tab100();
				
				});
			
			
			
			
			$('#POSNEWPAY_OkBtn').dblclick(false);
			
			
			$('#POSNEWPAY_OkBtn').unbind("click").click(function(event) {
			     //alert('Yo!');	
				 var CurrClickTimeStamp = new Date().getTime();
				  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
				  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
				
				
				
				if (confirm('Προσοχή!!! Θα κλείσει ο λογαριασμός!')) {
						  $.when(POSNEWPAY_ARRAY_OkBtnGoJSON()).done(function(){
							  //tab100();
								  if(POSNEWPAY_PASSED_SALESMODE == '1'){ SALES1_ARRAY_getJSON();}
									JOBNAME='Πωλήσεις Εντός';
									$('#JobName').html(JOBNAME);
								  $("#pos_newpay").hide();
						   }); 
					} else {
					  // Do nothing!
					 // console.log('Thing was not saved to the database.');
					}
				  
			});
			
			
	
					
				if(TAMEIAKH_CONNECTED=='0' && VOIDENABLED=='1'){
				
					$('#POSNEWPAY_BtnTrash').dblclick(false);
					$('#POSNEWPAY_BtnTrash').unbind("click").click(function(event) {
						
						 var CurrClickTimeStamp = new Date().getTime();
						  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
						  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
							
						
						if (confirm('Προσοχή!!! Θα Εκδοθούν Ακυρωτικά  Παραστατικά!')) {
								  $.when(POSNEWPAY_ARRAY_BtnTrashGoJSON()).done(function(){
									  //tab100();
									  if(POSNEWPAY_PASSED_SALESMODE == '1'){ SALES1_ARRAY_getJSON();}
										JOBNAME='Πωλήσεις Εντός';
										$('#JobName').html(JOBNAME);
									  $("#pos_newpay").hide();
								   }); 
							} else {
							  // Do nothing!
							 // console.log('Thing was not saved to the database.');
							}
						  
					});
					
						
				}//end if(TAMEIAKH_CONNECTED=='0'){

	
	
	
	
	
						
						
									
						
						$('#POSNEWPAY_BtnPrintPreview').unbind("click").click(function(event) {
							
							 var CurrClickTimeStamp = new Date().getTime();
							  if (CurrClickTimeStamp-RSYSTEM_CLICKTIME<RSYSTEM_CLICKDIFF){return false;} //you can set the number to any
							  RSYSTEM_CLICKTIME = CurrClickTimeStamp;
							  
							  
							  $.when(POSNEWPAY_ARRAY_PrintPreviewBtnGoJSON()).done(function(){
								  if(POSNEWPAY_PASSED_SALESMODE == '1'){ SALES1_ARRAY_getJSON();}
								  $("#pos_newpay").hide();
							   }); 
						});
						
						
						
						//$('#POSNEWPAY_PUP_inputval').unbind("keyboard").keyboard({ layout : 'num' });
						
						$('#POSNEWPAY_BtnCustomerBottom').unbind("click").click(function(event) {
							RSYSTEM_REQUEST = "POSSALES2_SELECTCUSTOMER_InsidePay";
							tab300();
						});
						
						
						
					
						$('#POSNEWPAY_BtnPayCard').unbind("click").click(function(event) {
							POSNEWPAY_BtnPayCardBtn();
							});
						
						
						$('#POSNEWPAY_PUPPAYCARD_TopCloseID').unbind("click").click(function(event) {
							$('#POSNEWPAY_PUPPAYCARD_Window').hide();
							});
						$('#POSNEWPAY_PUPPAYCARD_CancelBtn').unbind("click").click(function(event) {
							$('#POSNEWPAY_PUPPAYCARD_Window').hide();
							});
						
						
						
					/*
						$('#POSNEWPAY_PUPPAYXREOSTIS_TopCloseID').unbind("click").click(function(event) {
							$('#POSNEWPAY_PUPPAYXREOSTIS_Window').hide();
							});
						$('#POSNEWPAY_PUPPAYXREOSTIS_CancelBtn').unbind("click").click(function(event) {
							$('#POSNEWPAY_PUPPAYXREOSTIS_Window').hide();
							});
						
						*/
						

						
					//	 alert('Document Ready!!!');
});





function POSNEWPAY_Init(){
	//  JOBNAME='Κλείσιμο Λογαριασμού - Πληρωμές';
	//  $('#JobName').html(JOBNAME);
	POSNEWPAY_ARRAY_ZERO_Init(); 
	
	 $.when(POSNEWPAY_WAITERS_ARRAY_getJSON()).done(function(){
     POSNEWPAY_PAYMENTS_ARRAY_Init();
	   
	
	  $.when(POSNEWPAY_CARDS_ARRAY_getJSON()).done(function(){
			 $.when(POSNEWPAY_ARRAY_getJSON()).done(function(){
				
					
					 
					$('#POSNEWPAY_BtnSelectAll').unbind("click").click(function(event) {
						POSNEWPAY_BtnSelectALL();
					});
					$('#POSNEWPAY_BtnSelectNone').unbind("click").click(function(event) {
						POSNEWPAY_BtnSelectNONE();
					});
					
					
					/*
					$('#POSNEWPAY_BtnPayCash').unbind("click").click(function(event) {
						POSNEWPAY_BtnCash();
					});
					$('#POSNEWPAY_BtnPayCard').unbind("click").click(function(event) {
						POSNEWPAY_BtnCard();
					});
					$('#POSNEWPAY_BtnPayCredit').unbind("click").click(function(event) {
						POSNEWPAY_BtnCredit();
					});
					*/
					
					
					
					$('#POSNEWPAY_BtnPayCard').unbind("click").click(function(event) {
						POSNEWPAY_BtnPayCardBtn();
						});
					
					
					
					$('#POSNEWPAY_PUPPAYCARD_QrPaymentCheckIfPayedOk').unbind("click").click(function(event) {
						POSNEWPAY_CheckIfQRpaymentConfirmed();
						});
					
					
				   
					  if(RSYSTEM_REQUEST == "POSSALES2_SELECTCUSTOMER_InsidePay"){
						  //alert('RETURN FROM CUSTOMERS!!!!  data:'+RSYSTEM_REQUEST_DATA);
						  POSNEWPAY_ARRAY[0][8] = RSYSTEM_REQUEST_DATA;
						  RSYSTEM_REQUEST = "NOREQUEST";
						  RSYSTEM_REQUEST_DATA="";
						  
						  $.when(POSNEWPAY_ARRAY_JSONsetCustomerToDatabase()).done(function(){
							  POSNEWPAY_ARRAY_getJSON();
						  }); 
						  
						  //POSNEWPAY_ARRAY_JSONsetCustomerToDatabase();
						 // POSNEWPAY_ARRAY_getJSON();
					  }//end if
					  

					   POSNEWPAY_ARRAY_BuildGrid();
					  
			 }); 
			}); 
	   });  
}






function POSNEWPAY_ARRAY_JSONsetCustomerToDatabase(){
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = POSNEWPAY_ARRAY[0][0];
	myPostArr[2] = POSNEWPAY_ARRAY[0][8];
	return  $.ajax({
        type:'POST',
        url:'jcommander.php',
        dataType: "json",
        data:{param:"003_30",jDataArr:myPostArr},
        success:function(data){
        	//POSNEWPAY_ARRAY_ZERO_Init();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
}


//     $sql10="SELECT id,`name`,cashcardcredit,'0',istip,isdirect FROM paytypes WHERE isactive=1 AND cashcardcredit=2 parER BY cashcardcredit, reppr, `name` ;";



function POSNEWPAY_CARDS_ARRAY_getJSON(){
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"004_10",jDataArr:{}},
        success:function(data){
        POSNEWPAY_CARDS_ARRAY =[];
        POSNEWPAY_CARDS_ARRAY = data;
        POSNEWPAY_CARDS_ARRAY_POS = 0; 

        POSNEWPAY_CARDS_ARRAY_BuildSELECT('0');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}







function POSNEWPAY_CARDS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="POSNEWPAY_PUPPAYCARD_PayDev" >';
	//myHtml +='<option value="%">ΟΛΑ ΤΑ GROUP</option>';
	for (var i=0; i< POSNEWPAY_CARDS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+POSNEWPAY_CARDS_ARRAY[i][0]+'">'+POSNEWPAY_CARDS_ARRAY[i][1]+'</option>';
		if(POSNEWPAY_CARDS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+POSNEWPAY_CARDS_ARRAY[i][0]+'" SELECTED>'+POSNEWPAY_CARDS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('POSNEWPAY_PUPPAYCARD_PayDevBox').innerHTML = myHtml;	

	
	POSNEWPAY_CARDS_ARRAY_POS = $("#POSNEWPAY_PUPPAYCARD_PayDev option:selected").index();
	
	$("#POSNEWPAY_PUPPAYCARD_Window").css("height", "260px");
	$("#POSNEWPAY_PUPPAYCARDQRCODEPAYMENTCONTAINER").hide();
	$("#POSNEWPAY_PUPPAYCARDQRCODEPAYMENTCONTAINER").css("display", "none");
	
	
	$('#POSNEWPAY_PUPPAYCARD_PayDev').change(function() {
		POSNEWPAY_CARDS_ARRAY_POS = $("#POSNEWPAY_PUPPAYCARD_PayDev option:selected").index();
		
		if(POSNEWPAY_CARDS_ARRAY[POSNEWPAY_CARDS_ARRAY_POS][2]==4){
			$("#POSNEWPAY_PUPPAYCARD_Window").css("height", "560px");
			$("#POSNEWPAY_PUPPAYCARDQRCODEPAYMENTCONTAINER").show();
			POSNEWPAY_PAYMENTS_GetQrcode();
		}else{
			$("#POSNEWPAY_PUPPAYCARD_Window").css("height", "260px");
			$("#POSNEWPAY_PUPPAYCARDQRCODEPAYMENTCONTAINER").hide();
			$("#POSNEWPAY_PUPPAYCARDQRCODEPAYMENTCONTAINER").css("display", "none");
		}
	});
	
	
	
	

	
	
	if(POSNEWPAY_CARDS_ARRAY[POSNEWPAY_CARDS_ARRAY_POS][2]==4){
		$("#POSNEWPAY_PUPPAYCARD_Window").css("height", "560px");
		$("#POSNEWPAY_PUPPAYCARDQRCODEPAYMENTCONTAINER").show();
		POSNEWPAY_PAYMENTS_GetQrcode();
	}
	
	
	
}











function POSNEWPAY_ARRAY_getJSON(){
	
	//POSNEWPAY_ARRAY_ZERO_Init();
	//POSNEWPAY_ARRAY_DisplayTotalsData();
	
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =   POSNEWPAY_PASSED_ACCID;
	myPostArr[2] = "2";  //stage asked
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"100_10_004",jDataArr:myPostArr},
        success:function(data){
        	//POSNEWPAY_ARRAY_ZERO_Init();
        	if(data.length>0){
        		POSNEWPAY_ARRAY = data;
        	}else{   POSNEWPAY_ARRAY_ZERO_Init();  }
        	
        	//POSNEWPAY_ARRAY_DisplayTotalsData();
        	POSNEWPAY_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}





/*
 *    //                 0        1        2      3              4               5                6                    7               8               9
    $sql10="SELECT t1.id,t1.`name`,t1.stage,t1.dttm,t2.id AS tblId, '-1' AS waiterId, '0.00' AS accTotal, '0.00' AS accBalance , t1.fk_customers , t3.`name`
            FROM `accounts` t1 LEFT JOIN tables t2 ON t1.fk_tables=t2.id LEFT JOIN customers t3 ON t1.fk_customers=t3.id
            WHERE t1.id='$AccId'; ";
 
 * 
 * 
 * 
 */



function POSNEWPAY_ARRAY_BuildGrid(){
		
	var DivHtml = '';
    
    var POSNEWPAY_ARRAY_parersLength = POSNEWPAY_ARRAY[1].length;
    for(var par=0; par<POSNEWPAY_ARRAY_parersLength; par++){
    	
    	var parSTR=  par.toString();
    	
    	DivHtml +='<div class="POSDivOrderlinesGridParast   POSDivOrderlinesGridParastSELECTED"   id="POSNEWPAY_DivParlines_ParId_'+parSTR+'"    onclick="POSNEWPAY_ARRAY_SetSelectedParast('+par+')">';  
    
        DivHtml +='<div class="POSDivParastNumTime"  >'+  (POSNEWPAY_ARRAY[1][par][5]).toString()  +'  '+ (POSNEWPAY_ARRAY[1][par][1]).toString().substr(11,5) +'</div>';
        DivHtml +='<div class="POSDivParastValues"  >'+ parseFloat (POSNEWPAY_ARRAY[1][par][9]).toFixed(2)    +'</div>';
        DivHtml +='<div class="POSDivParastWaiter"  >'+ (POSNEWPAY_ARRAY[1][par][4]).toString() +'</div>';
        
        
        
        //DivHtml +='<div class="POSDivOrderlinesGridparerTime"  >'+  (POSNEWPAY_ARRAY[1][par][5]).toString()  +'  '+ (POSNEWPAY_ARRAY[1][par][1]).toString().substr(11,5) +'</div>';
        //DivHtml +='<div class="POSDivOrderlinesGridparerWaiter"  >'+ (POSNEWPAY_ARRAY[1][par][4]).toString() +'</div>';
        DivHtml += '</div>';  //end tr
        
        var POSNEWPAY_ARRAY_CurrparerOLsLentgh = POSNEWPAY_ARRAY[1][par][11].length;
        for(var ol=0; ol<POSNEWPAY_ARRAY_CurrparerOLsLentgh; ol++){
        	
        	
        	  DivHtml +='<div id="POSNEWPAY_Divparerlines_Line_'+par+'_'+ol+'"  class="POSDivOrderlinesGridItem"  onclick="POSNEWPAY_ARRAY_SetSelectedGridPos('+par+','+ol+');">';
        	  
        	 var currOLitemQTY = Math.round(( parseFloat( POSNEWPAY_ARRAY[1][par][11][ol][3] ) )*1000)/1000
        	 
             DivHtml +='<div class="POSDivOrderlinesGridItemItemName"  >'+((POSNEWPAY_ARRAY[1][par][11][ol][2]).toString()) +'</div>';
             var  POSNEWPAY_thisitemblockPrice = parseFloat(POSNEWPAY_ARRAY[1][par][11][ol][4]);
             var  POSNEWPAY_thisitemblockRemarks = '';
        	 
        	 var POSNEWPAY_ARRAY_CurrparerREMOLsLentgh = POSNEWPAY_ARRAY[1][par][11][ol][10].length;
        	 for(var remln=0; remln<POSNEWPAY_ARRAY_CurrparerREMOLsLentgh; remln++){
        		POSNEWPAY_thisitemblockRemarks += ((POSNEWPAY_ARRAY[1][par][11][ol][10][remln][1]).toString()) + ", ";
        		POSNEWPAY_thisitemblockPrice +=  parseFloat(POSNEWPAY_ARRAY[1][par][11][ol][10][remln][3]);
        	 }//end for remln
             DivHtml +='<div class="POSDivOrderlinesGridItemQty"  >'+ currOLitemQTY.toString() +'</div>';
        	 DivHtml +='<div class="POSDivOrderlinesGridRemarksDescr"  >'+(POSNEWPAY_thisitemblockRemarks.toString()) +'</div>';
        	 DivHtml +='<div class="POSDivOrderlinesGridItemPrice"  >'+(POSNEWPAY_thisitemblockPrice.toFixed(2).toString()) +'</div>';
        	 
        	 DivHtml += '</div>';  //end item tr
        	 
        	 
        }//end for ol
        
    }//end for par
	   
   // alert(DivHtml);
	$('#POSNEWPAY_DivParLines').html(DivHtml);
	var currCustNameHtml = '<a>'+(POSNEWPAY_ARRAY[0][9]).toString()+'</a>';
	$('#POSNEWPAY_ChosenCustomerName').html(currCustNameHtml);
	
	//if(POSNEWPAY_ARRAY_parersLength>0){     POSNEWPAY_ARRAY_SetSelectedParast(0);   	}
	
	POSNEWPAY_WAITERS_ARRAY_SetSelectedGridPosByRecordId(POSNEWPAY_ARRAY[0][5]);
	
	
	
	POSNEWPAY_ARRAY_CalculateTotal();
	   
}





//xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx

function POSNEWPAY_ARRAY_SetSelectedParast(inParast){
	
		inParastint = parseInt(inParast);
		inParastStr= inParast.toString();
		var JQcurrSelParastDivId = '#POSNEWPAY_DivParlines_ParId_'+inParastStr;
		var JQcurrSelParastDivIdItemLines =  '#POSNEWPAY_DivParlines_ParId_'+inParastStr + '  .POSDivOrderlinesGridItem';
		
		if($(JQcurrSelParastDivId).hasClass('POSDivOrderlinesGridParastSELECTED')){
			//   alert('Parast was Selected!');     //------------------------------------------------------------------------
			$(JQcurrSelParastDivId).removeClass("POSDivOrderlinesGridParastSELECTED");
			
			var POSNEWPAY_ARRAY_CurrparerOLsLentgh = POSNEWPAY_ARRAY[1][inParastint][11].length;
			 for(var ol=0; ol<POSNEWPAY_ARRAY_CurrparerOLsLentgh; ol++){
					var olStr = ol.toString();
					var JQcurrSelParastLineDivId = '#POSNEWPAY_Divparerlines_Line_' + inParastStr + '_' + olStr;
					$(JQcurrSelParastLineDivId).addClass("POSDivOrderlinesGridItemDoNOTproceed");
			 }
		}else{
			//  alert('Parast was NOT  Selected!');     //--------------------------------------------------------------------------------
			$(JQcurrSelParastDivId).addClass("POSDivOrderlinesGridParastSELECTED");
			var POSNEWPAY_ARRAY_CurrparerOLsLentgh = POSNEWPAY_ARRAY[1][inParastint][11].length;
			 for(var ol=0; ol<POSNEWPAY_ARRAY_CurrparerOLsLentgh; ol++){
					var olStr = ol.toString();
					var JQcurrSelParastLineDivId = '#POSNEWPAY_Divparerlines_Line_'+inParastStr+'_'+olStr;
					$(JQcurrSelParastLineDivId).removeClass("POSDivOrderlinesGridItemDoNOTproceed");
			 }
		}
		
		
	 if(TAMEIAKH_CONNECTED=='1'){
		 //DO SOMETHING IF NEEDED
	 } // end if 	 if(TAMEIAKH_CONNECTED=='1'){
	 
	 
	 
	 
	 if(TAMEIAKH_CONNECTED=='0'){
		 //DO SOMETHING IF NEEDED
		 
	 }//end	 if(TAMEIAKH_CONNECTED=='0'){
	
	
	
			
			

			  POSNEWPAY_ARRAY_CalculateTotal();
}

//xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx








function POSNEWPAY_ARRAY_SetSelectedGridPos(inParast,inVal){
	
	
		//TakeCareOfParastatiko
		var inParastint = parseInt(inParast);
		if(inParastint<0) {inParastint=0;}
		var inParastStr= inParast.toString();
		var inValint = parseInt(inVal);
		if(inValint<0) {inValint=0;}
		var inValStr = inVal.toString();
				
		var JQcurrSelParastDivId = '#POSNEWPAY_DivParlines_ParId_'+inParastStr;
		var JQcurrSelTblDivId ='#POSNEWPAY_Divparerlines_Line_'  + inParastStr +'_'+inValStr;
		
		
		
		if($(JQcurrSelParastDivId).hasClass('POSDivOrderlinesGridParastSELECTED')){
			//if selected -----------------------
			if($(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
				$(JQcurrSelTblDivId).removeClass('POSDivOrderlinesGridItemDoNOTproceed');
			}else{
				$(JQcurrSelTblDivId).addClass('POSDivOrderlinesGridItemDoNOTproceed');
			}
			//end if selected ----------------
		}else{
			POSNEWPAY_ARRAY_SetSelectedParast(inParast);
		} 
		
		
	
		 if(TAMEIAKH_CONNECTED=='1'){
			 //DO SOMETHING IF NEEDED
		 } // end if 	 if(TAMEIAKH_CONNECTED=='1'){
		 
		 
		 
		 
		 if(TAMEIAKH_CONNECTED=='0'){
			 //DO SOMETHING IF NEEDED
			 
		 }//end	 if(TAMEIAKH_CONNECTED=='0'){
			


		
			  POSNEWPAY_ARRAY_CalculateTotal();
	
}













function POSNEWPAY_WAITERS_ARRAY_getJSON(){
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = USER_ID;
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"001_30",jDataArr:myPostArr},
        success:function(data){
        POSNEWPAY_WAITERS_ARRAY =[];
        POSNEWPAY_WAITERS_ARRAY = data;
        POSNEWPAY_WAITERS_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}


function POSNEWPAY_WAITERS_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#POSNEWPAY_DivWaiters').html(DivHtml);
	
	DivHtml = '';
	var currArrayLenght = POSNEWPAY_WAITERS_ARRAY.length;
	if(currArrayLenght>0){  POSNEWPAY_WAITERS_ARRAY_POS = 0; }
	
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="POSDivItemBlock50" id="POSNEWPAY_WAITERS_Btn'+n+'"   onClick="POSNEWPAY_WAITERS_ARRAY_SetSelectedGridPos('+n+');">';
		DivHtml += '<a>'+POSNEWPAY_WAITERS_ARRAY[n][1]+'</a></div>';
		if(POSNEWPAY_ARRAY[0][5] == POSNEWPAY_WAITERS_ARRAY[n][0]){ POSNEWPAY_WAITERS_ARRAY_POS = n; 		}
	}	
	$('#POSNEWPAY_DivWaiters').html(DivHtml);

	POSNEWPAY_WAITERS_ARRAY_SetSelectedGridPos(POSNEWPAY_WAITERS_ARRAY_POS);
}



function POSNEWPAY_WAITERS_ARRAY_SetSelectedGridPos(inVal){
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	POSNEWPAY_WAITERS_ARRAY_POS = inValint;
	var POSNEWPAY_WAITERS_JQBtn = '#POSNEWPAY_WAITERS_Btn'+ inValStr; 
	$('#POSNEWPAY_DivWaiters  .POSDivItemBlock50').removeClass("POSDivItemBlock50Selected");
	$(POSNEWPAY_WAITERS_JQBtn).addClass( "POSDivItemBlock50Selected" );
	
	//POSNEWPAY_ARRAY[0][4] =  POSNEWPAY_WAITERS_ARRAY[POSNEWPAY_WAITERS_ARRAY_POS][0];
	POSNEWPAY_ARRAY[0][5] =  POSNEWPAY_WAITERS_ARRAY[POSNEWPAY_WAITERS_ARRAY_POS][0];
	POSNEWPAY_PAYMENTS_ARRAY_BuildGrid();
	
	
	/*
	var POSNEWPAY_ARRAY_parersLength = POSNEWPAY_ARRAY[1].length;
    for(var par=0; par<POSNEWPAY_ARRAY_parersLength; par++){
    	POSNEWPAY_ARRAY[1][par][3] = POSNEWPAY_WAITERS_ARRAY[POSNEWPAY_WAITERS_ARRAY_POS][0];
		POSNEWPAY_ARRAY[1][par][4] = POSNEWPAY_WAITERS_ARRAY[POSNEWPAY_WAITERS_ARRAY_POS][1];
    }//end for par
    */
}



function POSNEWPAY_WAITERS_ARRAY_SetSelectedGridPosByRecordId(inRecordId){
	
	var SelArrayIndex = 1;
	var currArrayLenght = POSNEWPAY_WAITERS_ARRAY.length; 
	for (var n=0; n< currArrayLenght; n++) {
		var CurrWaitersArrId = POSNEWPAY_WAITERS_ARRAY[n][0];
		if(CurrWaitersArrId==inRecordId){
			SelArrayIndex = n;
		}
	}
	POSNEWPAY_WAITERS_ARRAY_SetSelectedGridPos(SelArrayIndex);
	
	
}



















function POSNEWPAY_BtnSelectALL(){
	
	$('#POSNEWPAY_DivParLines   .POSDivOrderlinesGridParast').removeClass("POSDivOrderlinesGridParastSELECTED");
	$('#POSNEWPAY_DivParLines   .POSDivOrderlinesGridParast').addClass("POSDivOrderlinesGridParastSELECTED");
	
	
	$('#POSNEWPAY_DivParLines   .POSDivOrderlinesGridItem').addClass("POSDivOrderlinesGridItemDoNOTproceed");
	$('#POSNEWPAY_DivParLines   .POSDivOrderlinesGridItem').removeClass("POSDivOrderlinesGridItemDoNOTproceed");
	
    POSNEWPAY_ARRAY_CalculateTotal();
}



function POSNEWPAY_BtnSelectNONE(){
	

	$('#POSNEWPAY_DivParLines   .POSDivOrderlinesGridParast').removeClass("POSDivOrderlinesGridParastSELECTED");
	$('#POSNEWPAY_DivParLines   .POSDivOrderlinesGridItem').addClass("POSDivOrderlinesGridItemDoNOTproceed");
	

    POSNEWPAY_ARRAY_CalculateTotal();
}








function POSNEWPAY_ARRAY_ZERO_Init(){
	POSNEWPAY_ARRAY_POS=0;
	POSNEWPAY_ARRAY  = [];
	POSNEWPAY_ARRAY[0] =[]  //    array() //GENERAL INFO
	POSNEWPAY_ARRAY[0][0] ='-1'; //AccId
	POSNEWPAY_ARRAY[0][1] ='';   //AccName
	POSNEWPAY_ARRAY[0][2] ='-1'   // AccStage
	POSNEWPAY_ARRAY[0][3] ='----/--/-- --:--:--';   //AccDttm
	POSNEWPAY_ARRAY[0][4] ='-1'  //TblId
	POSNEWPAY_ARRAY[0][5] ='-1'  //chargeWaiterID
	POSNEWPAY_ARRAY[0][6] = '0.00'  ; //AccTotal
	POSNEWPAY_ARRAY[0][7] = '0.00'  ; //accbalance
	POSNEWPAY_ARRAY[0][8] =POSNEW_PASSED_CUSTOMERID;
	POSNEWPAY_ARRAY[0][9] = "NONE";  //custName
	POSNEWPAY_ARRAY[0][11] = "0";  //FutureDttm
	POSNEWPAY_ARRAY[0][12] = "0";  //PickedByCust
	POSNEWPAY_ARRAY[0][13] = "0"; //  Future Dttm
	POSNEWPAY_ARRAY[0][14] ='-1' ;  //   Future Dttm??????        ???????/chargeWaiterName
	POSNEWPAY_ARRAY[0][15] = "NONE";  //Waiter Name
	
	
	POSNEWPAY_ARRAY[1]   =[] //    array() //parers
	POSNEWPAY_ARRAY[1][0]   =[] 
	POSNEWPAY_ARRAY[1][0][0] = '-1';  //parerId
	POSNEWPAY_ARRAY[1][0][1] ='----/--/-- --:--:--'; //parerDttm
	POSNEWPAY_ARRAY[1][0][2] ='-1';   // parerStage
	POSNEWPAY_ARRAY[1][0][3] ='-1'; // parerWaiterId
	POSNEWPAY_ARRAY[1][0][4] ='NONE'; //parerWaiterName
	POSNEWPAY_ARRAY[1][0][5] ='ΝΟΝΕ-000';   // par shortname
	POSNEWPAY_ARRAY[1][0][6] =''; //NULL
	POSNEWPAY_ARRAY[1][0][7] ='0'; //custid
	POSNEWPAY_ARRAY[1][0][8] ='NOCUST'; //custname
	POSNEWPAY_ARRAY[1][0][9] ='0'; //total
	POSNEWPAY_ARRAY[1][0][10] ='0'; //not payed
	
	
	POSNEWPAY_ARRAY[1][0][11] =[];     
	POSNEWPAY_ARRAY[1][0][11][0] =[]; // array() // parerlines
	POSNEWPAY_ARRAY[1][0][11][0][0] = '-1';   //parlnId
	POSNEWPAY_ARRAY[1][0][11][0][1] = '-1';  // parln itemId
	POSNEWPAY_ARRAY[1][0][11][0][2] = '';  //parln itemName
	POSNEWPAY_ARRAY[1][0][11][0][3] = '0'; //parln qty
	POSNEWPAY_ARRAY[1][0][11][0][4] = '0.00'; // parln price
	POSNEWPAY_ARRAY[1][0][11][0][5] = '-1';  //parln stage
	POSNEWPAY_ARRAY[1][0][11][0][6] = '-1';  //parln srvparerId
	POSNEWPAY_ARRAY[1][0][11][0][7] = '';  //parln srvparerName
	POSNEWPAY_ARRAY[1][0][11][0][8] = ''; //pricelist id
		POSNEWPAY_ARRAY[1][0][11][0][9] = '0'; // orderlineid
	
	
	/*
	//Depreciated
	POSNEWPAY_ARRAY[1][0][11][0][10] =[] ;  //  array() // parerline Remarks
	POSNEWPAY_ARRAY[1][0][11][0][10][0] =[] 
	POSNEWPAY_ARRAY[1][0][11][0][10][0][0] = '-1'; //con Id
	POSNEWPAY_ARRAY[1][0][11][0][10][0][1] = '';  //con Name
	POSNEWPAY_ARRAY[1][0][11][0][10][0][2] ='0'; //con qty
	POSNEWPAY_ARRAY[1][0][11][0][10][0][3] ='0.00'; //con Price
	POSNEWPAY_ARRAY[1][0][11][0][10][0][4] = '-1';  //con fk_RemarkMult
	POSNEWPAY_ARRAY[1][0][11][0][10][0][5] = '';   //con fk_RemarkMult NAME
	POSNEWPAY_ARRAY[1][0][11][0][11] = '1'; // mm milts remarks
	*/
	

	POSNEWPAY_ARRAY[2] =[]  //    array() //CUSTOM REQ
	POSNEWPAY_ARRAY[2][0] = '0' ;   //SEL_PARGROUP - PRESELECTED HERE
	
	
}





function POSNEWPAY_ARRAY_CalculateTotal(){
	
	POSNEWPAY_TOTAL=0;
	POSNEWPAY_SELPARAST_TOTAL=0;
	POSNEWPAY_SELPARLINES_TOTAL =0;
	var currLinePrice = 0 ;
	
		
	var POSNEWPAY_ARRAY_parsLength = POSNEWPAY_ARRAY[1].length;
	for(var par=0; par<POSNEWPAY_ARRAY_parsLength; par++){
    	var parStr= par.toString();
    	var curParastJQId = '#POSNEWPAY_DivParlines_ParId_'+parStr;
    	
    	var POSNEWPAY_ARRAY_CurParLinesLentgh = POSNEWPAY_ARRAY[1][par][11].length;
    	for(var ol=0; ol<POSNEWPAY_ARRAY_CurParLinesLentgh; ol++){
    		var OLStr = ol.toString();
    		var JQcurrItemLineDivId = '#POSNEWPAY_Divparerlines_Line_'+parStr+'_'+OLStr;
    		
    		currLinePrice = parseFloat( POSNEWPAY_ARRAY[1][par][11][ol][4]  ); 
       		POSNEWPAY_TOTAL += currLinePrice;
       		//alert('LinePrice: '+currLinePrice + '     Total:'+POSNEWPAY_TOTAL );
       		
       		

    		if(!$(JQcurrItemLineDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
    			POSNEWPAY_SELPARLINES_TOTAL += currLinePrice;
    		}

    		if($(curParastJQId).hasClass('POSDivOrderlinesGridParastSELECTED')){
    			POSNEWPAY_SELPARAST_TOTAL += currLinePrice;
    		}
	    		 
        	
    	}//end for ol
    }//end for par
		

	     //if( POSNEWPAY_TOTAL  > POSNEWPAY_SELPARAST_TOTAL ){ POSNEWPAY_TOTAL = POSNEWPAY_SELPARAST_TOTAL ; }
		//if( POSNEWPAY_SELPARLINES_TOTAL  > POSNEWPAY_TOTAL ){ POSNEWPAY_SELPARLINES_TOTAL = POSNEWPAY_TOTAL ; }
		
		
		POSNEWPAY_TOTAL = parseFloat(POSNEWPAY_TOTAL).toFixed(2);
		POSNEWPAY_SELPARAST_TOTAL = parseFloat(POSNEWPAY_SELPARAST_TOTAL).toFixed(2);
		POSNEWPAY_SELPARLINES_TOTAL = parseFloat(POSNEWPAY_SELPARLINES_TOTAL).toFixed(2);
		
		
		
		
		$('#POSNEWPAY_TopDivSelectedTOTALNum').html(POSNEWPAY_TOTAL);
		$('#POSNEWPAY_TopDivSelParastTotalNum').html(POSNEWPAY_SELPARLINES_TOTAL);
		
		
		if(TAMEIAKH_CONNECTED=='1'){
			$('#POSNEWPAY_TopDivSelectedTOTALNum').html(POSNEWPAY_TOTAL);
			$('#POSNEWPAY_TopDivSelParastTotalNum').html(POSNEWPAY_SELPARLINES_TOTAL);
		}else{
			$('#POSNEWPAY_TopDivSelectedTOTALNum').html(POSNEWPAY_SELPARLINES_TOTAL);
			$('#POSNEWPAY_TopDivSelParastTotalNum').html(POSNEWPAY_TOTAL);
		}
		
		
		

		/*
		$('#POSNEWPAY_TopDivSelectedTOTALNum').html(POSNEWPAY_TOTAL);
		$('#POSNEWPAY_TopDivSelParLinesTotalNum').html(POSNEWPAY_SELPARLINES_TOTAL);
		$('#POSNEWPAY_TopDivSelParastTotalNum').html(POSNEWPAY_SELPARAST_TOTAL);
		*/
		
		
		POSNEWPAY_PAYMENTS_ARRAY_getPosoMetrita();
		POSNEWPAY_PAYMENTS_ARRAY_BuildGrid();

	
}














function POSNEWPAY_ARRAY_OkBtnGoJSON(){
	
	//alert('POSNEWPAY_ARRAY_OkBtnGoJSON  PRESSED');

	
	
	var okToGo=1;
	
	var myPostArr= [];	
	myPostArr[0]= POSNEWPAY_ARRAY[0];	
	myPostArr[1]=[];
	
	var POSNEWPAY_ARRAY1_Length = POSNEWPAY_ARRAY[1].length;
	
	//alert('POSNEWPAY_ARRAY1_Length: '+POSNEWPAY_ARRAY1_Length );
	//alert(print_r(POSNEWPAY_ARRAY));
	
	
	var currAccountTotalParlines = 0;
	var currAccountSelectedParlines = 0;
	for(var par=0; par<POSNEWPAY_ARRAY1_Length; par++){
		currParLinesArrLength = POSNEWPAY_ARRAY[1][par][11].length;		
		currAccountTotalParlines += currParLinesArrLength;
	}
	

	
	
	//   if(TAMEIAKH_CONNECTED=='1' && TAMEIAKH_MAT=='0'){

	//alert('TAMEIAKH_MAT:   '+TAMEIAKH_MAT+'    TAMEIAKH_CONNECTED:  '+TAMEIAKH_CONNECTED);
	
	if(TAMEIAKH_CONNECTED=='1'){
		for(var par=0; par<POSNEWPAY_ARRAY1_Length; par++){
			(myPostArr[1]).push(POSNEWPAY_ARRAY[1][par][0]);
		}
	}else{
		var currParInSelection = 0;
		var parlineIndexJQDiv = '#POSNEWPAY_Divparerlines_Line_';
		var currParIndexSTR = '0';
		var parlineIndexSTR = '0';
		var currParLinesArrLength = 0;
		
		for(var par=0;  par<POSNEWPAY_ARRAY1_Length;  par++){
			currParInSelection = 0;
			let currParArr = [].concat(POSNEWPAY_ARRAY[1][par]);
			currParArr[11]=[];
			currParIndexSTR = par.toString();
			currParLinesArrLength = POSNEWPAY_ARRAY[1][par][11].length;		
			for(var ln=0; ln<currParLinesArrLength; ln++){
				parlineIndexSTR = ln.toString();
				parlineIndexJQDiv = '#POSNEWPAY_Divparerlines_Line_'+currParIndexSTR+'_'+parlineIndexSTR;
				
				//alert('parlineIndexJQDiv:'+parlineIndexJQDiv+ '   ClassNotSelected: '+ $(parlineIndexJQDiv).hasClass('POSDivOrderlinesGridItemDoNOTproceed'))
				
				if(! ( $(parlineIndexJQDiv).hasClass('POSDivOrderlinesGridItemDoNOTproceed') )   ){
					currParInSelection=1;
					currParArr[11].push( POSNEWPAY_ARRAY[1][par][11][ln][0]);
					currAccountSelectedParlines +=1;
				}
			}//end for ln
			
			if(currParInSelection==1){
				myPostArr[1].push(currParArr);
			}
		}//end for par

	}//end ELSE
	
	myPostArr[2] =[];
	myPostArr[2][0] = '0';            //group id
	myPostArr[2][1] = USER_ID;
		
	myPostArr[3]= POSNEWPAY_PAYMENTS_ARRAY;
	
	//---------------------------------------------
	//alert('TAMEIAKH_MAT:'+TAMEIAKH_MAT+   '       currAccountTotalParlines:'+currAccountTotalParlines+ '      currAccountSelectedParlines: '+currAccountSelectedParlines);
	
	var currJdataInParam='001_30';
	if(TAMEIAKH_MAT=='1'  && currAccountTotalParlines!=currAccountSelectedParlines){
		currJdataInParam ='001_31';
	}
	
	
	
	//alert(print_r(myPostArr));

	if( myPostArr[1].length >0 ){
		return  $.ajax({
	        type:'POST',
	        url:'jdatain.php',
	        dataType: "json",
	        data:{param:   currJdataInParam ,jDataArr:myPostArr},
	        success:function(data){
	        	
	        // POSNEWPAY_SRVparER_ARRAY_BuildGrid();
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	    });
	}else{
		//alert('return false!');
		return false;
	}// end if( myPostArr[1].length >0 ){
		

}














function POSNEWPAY_ARRAY_BtnTrashGoJSON(){
	
	var okToGo=1;
	
	var myPostArr= [];	
	myPostArr[0]= POSNEWPAY_ARRAY[0];	
	myPostArr[1]=[];
	
	var POSNEWPAY_ARRAY1_Length = POSNEWPAY_ARRAY[1].length;

	if(TAMEIAKH_CONNECTED=='1'){
		return false;
	}
	
     	var currParInSelection = 0;
		
		var parlineIndexJQDiv = '#POSNEWPAY_Divparerlines_Line_';
		var currParIndexSTR = '0';
		var parlineIndexSTR = '0';
		var currParLinesArrLength = 0;
		
		for(var par=0;  par<POSNEWPAY_ARRAY1_Length;  par++){
			currParInSelection = 0;
			let currParArr = [].concat(POSNEWPAY_ARRAY[1][par]);
			currParArr[11]=[];
			currParIndexSTR = par.toString();
			currParLinesArrLength = POSNEWPAY_ARRAY[1][par][11].length;
			
			for(var ln=0; ln<currParLinesArrLength; ln++){
				parlineIndexSTR = ln.toString();
				parlineIndexJQDiv = '#POSNEWPAY_Divparerlines_Line_'+currParIndexSTR+'_'+parlineIndexSTR;	
				if(! ( $(parlineIndexJQDiv).hasClass('POSDivOrderlinesGridItemDoNOTproceed') )   ){
					currParInSelection=1;
					currParArr[11].push( POSNEWPAY_ARRAY[1][par][11][ln][0]);
				}
			}//end for ln

			if(currParInSelection==1){
				myPostArr[1].push(currParArr);
			}
		}//end for par
		
	myPostArr[2] =[];
	myPostArr[2][0] = '0';            //group id
	myPostArr[2][1] = USER_ID;

	myPostArr[3]= POSNEWPAY_PAYMENTS_ARRAY;

	//alert('FINAL POST ARRAY: ' + print_r(myPostArr));
	
	if( myPostArr[1].length >0 ){
		return  $.ajax({
	        type:'POST',
	        url:'jdatain.php',
	        dataType: "json",
	        data:{param:"001_90_DELTIOPARAGGELIAS",jDataArr:myPostArr},
	        success:function(data){
	        	
	        // POSNEWPAY_SRVparER_ARRAY_BuildGrid();
	        },
		    error: function( jqXhr, textStatus, errorThrown ){
		        alert('Ajax Data Error!');
		    }
	    });
	}else{
		//alert('return false!');
		return false;
	}// end if( myPostArr[1].length >0 ){
		
	

	
	
}





















function POSNEWPAY_ARRAY_PrintPreviewBtnGoJSON(){
	
	var myPostArr= [];	
	myPostArr[0] = POSNEWPAY_ARRAY[0];
	
	myPostArr[1] = [];
	var POSNEWPAY_ARRAY_parersLength = POSNEWPAY_ARRAY[1].length;
	for(var par=0; par<POSNEWPAY_ARRAY_parersLength; par++){
		myPostArr[1][par]=[];
		myPostArr[1][par][0] = POSNEWPAY_ARRAY[1][par][0];
		myPostArr[1][par][1] = POSNEWPAY_ARRAY[1][par][1];
		myPostArr[1][par][2] = POSNEWPAY_ARRAY[1][par][2];
		myPostArr[1][par][3] = POSNEWPAY_ARRAY[1][par][3];
		myPostArr[1][par][4] = POSNEWPAY_ARRAY[1][par][4];
		myPostArr[1][par][5] = POSNEWPAY_ARRAY[1][par][5];
		myPostArr[1][par][6] = POSNEWPAY_ARRAY[1][par][6];
		myPostArr[1][par][7] =[];
    	var parStr= par.toString();
    	var POSNEWPAY_ARRAY_CurrparerOLsLentgh = POSNEWPAY_ARRAY[1][par][7].length;
    	for(var ol=0; ol<POSNEWPAY_ARRAY_CurrparerOLsLentgh; ol++){
    		var OLStr = ol.toString();
    		var JQcurrSelTblDivId = '#POSNEWPAY_Divparerlines_Line_'+parStr+'_'+OLStr;
    		if(!$(JQcurrSelTblDivId).hasClass('POSDivparerlinesGridItemDoNOTproceed')){
    			(myPostArr[1][par][7]).push(POSNEWPAY_ARRAY[1][par][7][ol]);
        	}//end if 

    	}//end for ol
    }//end for par	
	
	myPostArr[2] =[];
	myPostArr[2][0] = '99';
	myPostArr[2][1] = USER_ID;
	
	return  $.ajax({
        type:'POST',
        url:'jdatain.php',
        dataType: "json",
        data:{param:"001_20",jDataArr:myPostArr},
        success:function(data){
        	
        // POSNEWPAY_SRVparER_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}












//******************************************************************************************************************************************




function POSNEWPAY_PAYMENTS_ARRAY_Init(){
	POSNEWPAY_PAYMENTS_ARRAY = [];
	POSNEWPAY_PAYMENTS_ARRAY[0] = [];              //metrita  - cash
	POSNEWPAY_PAYMENTS_ARRAY[0][0] = '1';      //id
	POSNEWPAY_PAYMENTS_ARRAY[0][1] = 'ΜΕΤΡΗΤΑ';      //name
	POSNEWPAY_PAYMENTS_ARRAY[0][2] = '0';      //ποσο
	POSNEWPAY_PAYMENTS_ARRAY[0][3] = '0';      //tips
	POSNEWPAY_PAYMENTS_ARRAY[0][4] = '1';      //Pay waiter Id
	POSNEWPAY_PAYMENTS_ARRAY[0][5] = 'NONE';      //Pay waiterName
	POSNEWPAY_PAYMENTS_ARRAY_getPosoMetrita(); 
	//POSNEWPAY_PAYMENTS_ARRAY_BuildGrid();
}







function POSNEWPAY_PAYMENTS_ARRAY_getPosoMetrita(){
	if(TAMEIAKH_CONNECTED=='1'){
		POSNEWPAY_METRHTA = parseFloat(POSNEWPAY_TOTAL);
	}else{
		POSNEWPAY_METRHTA = parseFloat(POSNEWPAY_SELPARLINES_TOTAL);
	}
	var currArrayLenght = POSNEWPAY_PAYMENTS_ARRAY.length;
	for (var n=1; n< currArrayLenght; n++) {
		POSNEWPAY_METRHTA  = POSNEWPAY_METRHTA -  parseFloat(  POSNEWPAY_PAYMENTS_ARRAY[n][2] ); 
	}
	POSNEWPAY_METRHTA =  parseFloat(POSNEWPAY_METRHTA).toFixed(2);
	POSNEWPAY_PAYMENTS_ARRAY[0][2] = POSNEWPAY_METRHTA;      
}






function POSNEWPAY_PAYMENTS_ARRAY_BuildGrid(){
	   var Div4Html = '';
	   
		var currArrayLenght = POSNEWPAY_PAYMENTS_ARRAY.length;
		for (var n=0; n< currArrayLenght; n++) {
			
			
			 POSNEWPAY_PAYMENTS_ARRAY[n][4] =    POSNEWPAY_WAITERS_ARRAY[POSNEWPAY_WAITERS_ARRAY_POS][0];
			 POSNEWPAY_PAYMENTS_ARRAY[n][5] =    POSNEWPAY_WAITERS_ARRAY[POSNEWPAY_WAITERS_ARRAY_POS][1];
					 
					 
			 Div4Html +='<div class="POSDivPayGridItem"  onclick="POSNEWPAY_PAYMENTS_ARRAY_DeleteGridComponent('+n+');">';
			 Div4Html +='<div class="POSDivPayGridItemName" >'+ (( POSNEWPAY_PAYMENTS_ARRAY[n][1]).toString()).substr(0, 30) +'</div>';

			 if(n==0){
				 Div4Html +='<div class="POSDivPayGridItemNotes" > w:  '+ POSNEWPAY_PAYMENTS_ARRAY[0][15] +'</div>';
			 }
			 
			 
			 if(n>0){
				 Div4Html +='<div class="POSDivPayGridItemNotes" > tips:'+parseFloat(  POSNEWPAY_PAYMENTS_ARRAY[n][3]  ).toFixed(2)   +'</div>';
			 }
			 Div4Html +='<div class="POSDivPayGridItemPrice" >'+parseFloat(  POSNEWPAY_PAYMENTS_ARRAY[n][2]  ).toFixed(2)   +'</div>';
			 Div4Html +='</div>';
		}//end for  n
	   
	   $('#POSNEWPAY_DivPayOptions').html(Div4Html);
	
}




function POSNEWPAY_PAYMENTS_ARRAY_DeleteGridComponent(inVal){
	inValint = parseInt(inVal);
	if(inValint>0){
		POSNEWPAY_PAYMENTS_ARRAY.splice(inValint, 1);
		POSNEWPAY_PAYMENTS_ARRAY_getPosoMetrita();
		POSNEWPAY_PAYMENTS_ARRAY_BuildGrid();
	}
}




function  POSNEWPAY_BtnPayCardBtn(){
	$('#POSNEWPAY_PUPPAYCARD_Ammount').val(POSNEWPAY_METRHTA);
	$('#POSNEWPAY_PUPPAYCARD_Total').html(POSNEWPAY_METRHTA);
	$('#POSNEWPAY_PUPPAYCARD_Tips').val('0,00');
	$('#POSNEWPAY_PUPPAYCARD_Window').show();
	
	
	$('#POSNEWPAY_PUPPAYCARD_RoundTipsTo1').unbind("click").click(function(event) {
		   var currTip = 0;
		   var currPoso =  validatefix( $('#POSNEWPAY_PUPPAYCARD_Ammount').val() );
		   currPoso = parseFloat(currPoso)+0.01;
		   currTip =  Math.ceil(currPoso)  -   currPoso ;  
		   currTip = parseFloat(currTip)+0.01;
		   currTip = parseFloat(currTip).toFixed(2);
		   $('#POSNEWPAY_PUPPAYCARD_Tips').val(currTip);
		   POSNEWPAY_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		
		});
	
	
	
	$('#POSNEWPAY_PUPPAYCARD_RoundTipsTo2').unbind("click").click(function(event) {
		   var currTip = 0;
		   var currPoso =  validatefix( $('#POSNEWPAY_PUPPAYCARD_Ammount').val() );
		   currPoso = parseFloat(currPoso)+0.01;
		   currTip = (Math.ceil(currPoso / 2) * 2) -   currPoso ; 
		   currTip = parseFloat(currTip)+0.01;
		   currTip = parseFloat(currTip).toFixed(2);
		   $('#POSNEWPAY_PUPPAYCARD_Tips').val(currTip);
		   POSNEWPAY_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		});
	
	
	
	
	
	
	$('#POSNEWPAY_PUPPAYCARD_RoundTipsTo5').unbind("click").click(function(event) {
		   var currTip = 0;
		   var currPoso =  validatefix( $('#POSNEWPAY_PUPPAYCARD_Ammount').val() );
		   currPoso = parseFloat(currPoso)+0.01;
		   //alert('currPoso: '+currPoso);
		   currTip =  (Math.ceil(currPoso / 5) * 5) -   currPoso ; 
		   currTip = parseFloat(currTip)+0.01;
		   currTip = parseFloat(currTip).toFixed(2);
		   $('#POSNEWPAY_PUPPAYCARD_Tips').val(currTip);
		   POSNEWPAY_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		});
	

	
	
	$('#POSNEWPAY_PUPPAYCARD_Ammount').unbind("change").change(function(event) {
		   POSNEWPAY_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		   //********
		   if(POSNEWPAY_CARDS_ARRAY[POSNEWPAY_CARDS_ARRAY_POS][2]==4){
				POSNEWPAY_PAYMENTS_GetQrcode();
			}	   
		   //******
		   
		});
	
	$('#POSNEWPAY_PUPPAYCARD_Tips').unbind("change").change(function(event) {
		   POSNEWPAY_PAYMENTS_CalculateCurrCardAmmountTipsTotal();
		   if(POSNEWPAY_CARDS_ARRAY[POSNEWPAY_CARDS_ARRAY_POS][2]==4){
				POSNEWPAY_PAYMENTS_GetQrcode();
			}	   
		});
	
	
	
	
	$('#POSNEWPAY_PUPPAYCARD_Window').show();
	$('#POSNEWPAY_PUPPAYCARD_OkBtn').unbind("click").click(function(event){ POSNEWPAY_PAYMENTS_ARRAY_AddToPaymentsList();  $("#POSNEWPAY_PUPPAYCARD_Window").hide();});
	
}



function POSNEWPAY_PAYMENTS_CalculateCurrCardAmmountTipsTotal(){
	   var currTip =  validatefix( $('#POSNEWPAY_PUPPAYCARD_Tips').val() );
	   var currPoso =  validatefix( $('#POSNEWPAY_PUPPAYCARD_Ammount').val() );
	   var currTotal = parseFloat(currPoso)+ parseFloat(currTip);
	   currTotal = parseFloat(currTotal).toFixed(2);
	   $('#POSNEWPAY_PUPPAYCARD_Total').html(currTotal);
}






function POSNEWPAY_PAYMENTS_ARRAY_AddToPaymentsList(){
	
	
	
  var currPoso = validatefix( $('#POSNEWPAY_PUPPAYCARD_Ammount').val() );
  
  if(parseFloat(currPoso)>parseFloat(POSNEWPAY_METRHTA) ){currPoso = POSNEWPAY_METRHTA;}
  
  //alert('Poso: '+ currPoso);
  
  
  POSNEWPAY_PAYMENTS_ARRAY_getPosoMetrita();
  	
	var myPostArr= [];	
	myPostArr[0] = validatefix( $('#POSNEWPAY_PUPPAYCARD_PayDev').val() );
	myPostArr[1]  = $("#POSNEWPAY_PUPPAYCARD_PayDev option:selected").text();
	//myPostArr[1] = POSNEWPAY_PAYMENTS_ARRAY[POSNEWPAY_PAYMENTS_ARRAY_POS][1];
	//myPostArr[2] = validatefixNum( $('#POSNEWPAY_PUPPAYCARD_Ammount').val() );
	//myPostArr[3] = validatefixNum( $('#POSNEWPAY_PUPPAYCARD_Tips').val() );
	
	myPostArr[2] =currPoso;
	myPostArr[3] = parseFloat(validatefix( $('#POSNEWPAY_PUPPAYCARD_Tips').val() )).toFixed(2);   ;
	
	
	
	
	
	if(    ( POSNEWPAY_CARDS_ARRAY[POSNEWPAY_CARDS_ARRAY_POS][2]!=4)  ||   (POSNEWPAY_CARDS_ARRAY[POSNEWPAY_CARDS_ARRAY_POS][2]==4 &&  POSNEWPAY_QRCODEPAYMENTSCONFIRMED==1 )  ){
		if( currPoso  >0){
			POSNEWPAY_PAYMENTS_ARRAY.push(myPostArr);
		}
		POSNEWPAY_PAYMENTS_ARRAY_getPosoMetrita();
		POSNEWPAY_PAYMENTS_ARRAY_BuildGrid();
	}else{
		alert('Error !');
	}

}






//**************************************************************************************************************

function POSNEWPAY_PAYMENTS_GetQrcode(){
	
	POSNEWPAY_QRCODEPAYMENTSCONFIRMED = 0;
	$("#POSNEWPAY_PUPPAYCARD_QrPaymentPaymentResultMessage").css(" background-color", "orange");
	$('#POSNEWPAY_PUPPAYCARD_QrPaymentPaymentResultMessage a').html('Payment Not Confirmed');
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =   $('#POSNEWPAY_PUPPAYCARD_PayDev').val();
	myPostArr[2] =    validatefixNum(	$('#POSNEWPAY_PUPPAYCARD_Ammount').val());
	

	return  $.ajax({
        type:'POST',
        url:'jqrpayment.php',
        dataType: "json",
        data:{param:"qrpays_getqrcode", jDataArr:myPostArr},
        success:function(data){
        	//alert(data);
        	//var qrcodepaymenttext = data['newQRstring'];
        	var qrcodepaymenttext = data[0];
        	POSNEWPAY_QRCODEPAYMENTSID =0;
        	POSNEWPAY_QRCODEPAYMENTSID = data[2];
        	
        	//alert('QRCODE PAYMENT ID: '+POSNEWPAY_QRCODEPAYMENTSID);

        	//alert(qrcodepaymenttext);
        	
        	//new QRCode(document.getElementById("POSNEWPAY_PUPPAYCARD_QrPaymentQrCodeContainer"), qrcodepaymenttext);
        	//var testqr =  "https://www.droggitis.gr";
        	/*
        	var qrcode = new QRCode(document.getElementById("POSNEWPAY_PUPPAYCARD_QrPaymentQrCodeContainer"), {
        		text: qrcodepaymenttext,
        		width: 240,
        		height: 240,
        		colorDark : "#000000",
        		colorLight : "#ffffff",
        		correctLevel : QRCode.CorrectLevel.H
        	});
        	*/
        	
        	$("#POSNEWPAY_PUPPAYCARD_QrPaymentQrCodeContainerIMG").attr("src" , "data:image/png;base64," + qrcodepaymenttext);
        	//$("#POSNEWPAY_PUPPAYCARD_QrPaymentQrCodeContainerIMG").attr("src" , "data:image/png;base64," + data.NewQRstring);
        	
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
	
	
	
}






function POSNEWPAY_CheckIfQRpaymentConfirmed(){
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =   $('#POSNEWPAY_PUPPAYCARD_PayDev').val();
	myPostArr[2] =   POSNEWPAY_QRCODEPAYMENTSID;
	

	return  $.ajax({
        type:'POST',
        url:'jqrpayment.php',
        dataType: "json",
        data:{param:"qrpays_confirmQrPayment", jDataArr:myPostArr},
        success:function(data){
        	var qrcodepaymentresulttxt = data[1];
        	POSNEWPAY_QRCODEPAYMENTSCONFIRMED = 0;
        	$("#POSNEWPAY_PUPPAYCARD_QrPaymentPaymentResultMessage").css(" background-color", "orange");
        	$('#POSNEWPAY_PUPPAYCARD_QrPaymentPaymentResultMessage a').html('Payment Not Confirmed');
        	if(qrcodepaymentresulttxt=='Completed'){
        		POSNEWPAY_QRCODEPAYMENTSCONFIRMED = 1;
        		  $("#POSNEWPAY_PUPPAYCARD_QrPaymentPaymentResultMessage").css(" background-color", "#00ff00");
        		  $('#POSNEWPAY_PUPPAYCARD_QrPaymentPaymentResultMessage a').html('OK!');
        		
        	}
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
	
	
	
	
}









/*
 * 
 * 



function POSNEWPAY_ARRAY_getJSON(){
	
	//POSNEWPAY_ARRAY_ZERO_Init();
	//POSNEWPAY_ARRAY_DisplayTotalsData();
	
	
	var myPostArr= [];	
	myPostArr[0] = '-1';
	myPostArr[1] =   POSNEWPAY_PASSED_ACCID;
	myPostArr[2] = "2";  //stage asked
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"100_10_004",jDataArr:myPostArr},
        success:function(data){
        	//POSNEWPAY_ARRAY_ZERO_Init();
        	if(data.length>0){
        		POSNEWPAY_ARRAY = data;
        	}else{   POSNEWPAY_ARRAY_ZERO_Init();  }
        	
        	//POSNEWPAY_ARRAY_DisplayTotalsData();
        	POSNEWPAY_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}


 */


/*
 * 

function SALES1_ARRAY_getJSON(){
	
	
	//alert ('SALES1_ARRAY_getJSON  100_00');
	
	SALES1_DETAIL_ARRAY_ZERO_Init();
	
	var myPostArr= new Array();	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#SALES1_posts').val();
	myPostArr[2] = 'INSIDE';
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"100_00",jDataArr:myPostArr},
        success:function(data){
        		SALES1_ARRAY =[];
        		SALES1_ARRAY = data;
        		SALES1_ARRAY_POS = 0;
        		SALES1_DETAIL_ARRAY_DisplayTotalsData();
        		SALES1_ARRAY_BuildGrid();
        	        	
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}



 */














































/*
function POSNEWPAY_CARDS_ARRAY_getJSON(){
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"004_10",jDataArr:{}},
        success:function(data){
        POSNEWPAY_CARDS_ARRAY =[];
        POSNEWPAY_CARDS_ARRAY = data;
        POSNEWPAY_CARDS_ARRAY_POS = 0; 

        POSNEWPAY_CARDS_ARRAY_BuildSELECT('0');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}




function POSNEWPAY_CARDS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="POSNEWPAY_PAYTYPES_CARDID" style="max-width:230px">';
	//myHtml +='<option value="%">ΟΛΑ ΤΑ GROUP</option>';
	for (var i=0; i< POSNEWPAY_CARDS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+POSNEWPAY_CARDS_ARRAY[i][0]+'">'+POSNEWPAY_CARDS_ARRAY[i][1]+'</option>';
		if(POSNEWPAY_CARDS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+POSNEWPAY_CARDS_ARRAY[i][0]+'" SELECTED>'+POSNEWPAY_CARDS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('POSNEWPAY_PAYTYPES_CARDIDBox').innerHTML = myHtml;	
	
	
	//$( "#ITEMCATS_ITEMGROUPS" ).selectmenu();
}

*/




/*

function POSNEWPAY_takecareOfNumericFields(){
	
	$(POSNEWPAY_CashDiv).unbind('blur').blur(function(event) {
		var typedCash = validatefixNum(   $(POSNEWPAY_CashDiv).val()  );
		if(typedCash>POSNEWPAY_ARRAY_currTOTAL){typedCash=POSNEWPAY_ARRAY_currTOTAL;  $(POSNEWPAY_CashDiv).val(POSNEWPAY_ARRAY_currTOTAL); }
		typedCash=typedCash.toFixed(2);
		var newCardValue = POSNEWPAY_ARRAY_currTOTAL-typedCash;
		newCardValue = newCardValue.toFixed(2);
		
		var currArrayLenght = POSNEWPAY_CARDS_ARRAY.length;
		for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#POSNEWPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
		
		$(POSNEWPAY_CashDiv).val(typedCash);
		$(POSNEWPAY_CardDiv).val(newCardValue);
		$('#POSNEWPAY_PAYTYPES_inputGOT').val(typedCash);
		$('#POSNEWPAY_PAYTYPES_inputRESTA').val('0.00');
	});
	
	$(POSNEWPAY_CardDiv).unbind('blur').blur(function(event) {
		var typedCard = validatefixNum(   $(POSNEWPAY_CardDiv).val()  );
		if(typedCard>POSNEWPAY_ARRAY_currTOTAL){typedCard=POSNEWPAY_ARRAY_currTOTAL;  $(POSNEWPAY_CardDiv).val(POSNEWPAY_ARRAY_currTOTAL); }
		typedCard=typedCard.toFixed(2);
		var newCashValue = POSNEWPAY_ARRAY_currTOTAL-typedCard;
		newCashValue = newCashValue.toFixed(2);
		var currArrayLenght = POSNEWPAY_CARDS_ARRAY.length;
		for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#POSNEWPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
		
		$(POSNEWPAY_CashDiv).val(newCashValue);
		$(POSNEWPAY_CardDiv).val(typedCard);
		$('#POSNEWPAY_PAYTYPES_inputGOT').val(newCashValue);
		$('#POSNEWPAY_PAYTYPES_inputRESTA').val('0.00');
	});

	
	$(POSNEWPAY_CreditDiv).unbind('blur').blur(function(event) {
		var typedCredit = validatefixNum(   $(POSNEWPAY_CreditDiv).val()  );
		if(typedCredit>POSNEWPAY_ARRAY_currTOTAL){typedCredit=POSNEWPAY_ARRAY_currTOTAL;  $(POSNEWPAY_CreditDiv).val(POSNEWPAY_ARRAY_currTOTAL); }
		typedCredit=typedCredit.toFixed(2);
		var newCashValue = POSNEWPAY_ARRAY_currTOTAL-typedCredit;
		newCashValue = newCashValue.toFixed(2);
		var currArrayLenght = POSNEWPAY_CARDS_ARRAY.length;
		for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#POSNEWPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
		$(POSNEWPAY_CreditDiv).val(typedCredit);
		$('#POSNEWPAY_PAYTYPES_inputGOT').val(newCashValue);
		$('#POSNEWPAY_PAYTYPES_inputRESTA').val('0.00');
	});
	
	
	$('#POSNEWPAY_PAYTYPES_inputGOT').unbind('blur').blur(function(event) {
		var typedGOT = validatefixNum(   $('#POSNEWPAY_PAYTYPES_inputGOT').val()  );
		var typedCash = validatefixNum(   $(POSNEWPAY_CashDiv).val()  );
		if(typedGOT<typedCash){typedGOT=typedCash;  $('#POSNEWPAY_PAYTYPES_inputGOT').val(typedCash); }
		var newRestaVal = typedGOT - typedCash ;
		newRestaVal = newRestaVal.toFixed(2);
		$('#POSNEWPAY_PAYTYPES_inputRESTA').val(newRestaVal);
	});
	
}

*/

 



 /*
 function POSNEWPAY_BtnCash(){
 	var currArrayLenght = POSNEWPAY_CARDS_ARRAY.length;
 	for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#POSNEWPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
 	$(POSNEWPAY_CashDiv).val(POSNEWPAY_ARRAY_currTOTAL);
 	$('#POSNEWPAY_PAYTYPES_inputGOT').val(POSNEWPAY_ARRAY_currTOTAL);
 	$('#POSNEWPAY_PAYTYPES_inputRESTA').val('0.00');
 }


 function POSNEWPAY_BtnCard(){
 	var currArrayLenght = POSNEWPAY_CARDS_ARRAY.length;
 	for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#POSNEWPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
 	$(POSNEWPAY_CardDiv).val(POSNEWPAY_ARRAY_currTOTAL);
 	$('#POSNEWPAY_PAYTYPES_inputGOT').val('0.00');
 	$('#POSNEWPAY_PAYTYPES_inputRESTA').val('0.00');
 }


 function POSNEWPAY_BtnCredit(){
 	var currArrayLenght = POSNEWPAY_CARDS_ARRAY.length;
 	for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#POSNEWPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
 	$(POSNEWPAY_CreditDiv).val(POSNEWPAY_ARRAY_currTOTAL);
 	$('#POSNEWPAY_PAYTYPES_inputGOT').val('0.00');
 	$('#POSNEWPAY_PAYTYPES_inputRESTA').val('0.00');
 }

 */
