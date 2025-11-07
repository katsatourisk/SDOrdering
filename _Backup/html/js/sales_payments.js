//Copyright Droggitis IT Systems


var SALESPAY_ARRAY =[];
var SALESPAY_ARRAY_POS ='-1';

var SALESPAY_POSTS_ARRAY =[];
var SALESPAY_POSTS_ARRAY_POS = -1;
var SALESPAY_PAYTYPES_ARRAY =[];

var SALESPAY_PAYTYPES_CashDiv=''   ; 
var SALESPAY_PAYTYPES_CardDiv=''  ;
var SALESPAY_PAYTYPES_CreditDiv=''  ;



/*
 *     //                 0        1      2         3       4            5                                                                                         6   
    //               7           8                                9        10
    $sql10 = "SELECT t1.id, t2.id, t2.`name`, t1.dttm,t3.`name`, '' AS sxetika,(SELECT IFNULL(SUM(ammount),'0') FROM paymentlines WHERE fk_payments=t1.id) AS total , 
                t1.ol_ids , t1.fk_waiters, t2.fk_customers AS accCustId , t1.dttm 
                FROM payments t1 LEFT JOIN accounts t2 on t1.fk_accounts=t2.id LEFT JOIN `tables` t3 ON t2.fk_tables=t3.id  
                WHERE t1.dttm>='$Fromdttm' AND  t1.dttm<='$ToDttm' AND t3.fk_posts LIKE '$postFilter'  ORDER BY t1.dttm,t1.id;";
    
 * 
 * 
 * 
SALESPAY_ARRAY =[]
SALESPAY_ARRAY[n][0]  //payid
SALESPAY_ARRAY[n][1]  //accIdid
SALESPAY_ARRAY[n][2]  //accName
SALESPAY_ARRAY[n][3]  //dttm
SALESPAY_ARRAY[n][4]  //tblName
SALESPAY_ARRAY[n][5]  //Sxetika Parastatika
SALESPAY_ARRAY[n][6]  //Total
SALESPAY_ARRAY[n][7]  //OlIds
SALESPAY_ARRAY[n][8]   //wid
SALESPAY_ARRAY[n][9]   //Custid
SALESPAY_ARRAY[n][10]   //Dttm
SALESPAY_ARRAY[n][11] = []   //ANALYSI   based on paytypes
SALESPAY_ARRAY[n][11][x][0]   //payLineId
SALESPAY_ARRAY[n][11][x][1]   //paytypeId
SALESPAY_ARRAY[n][11][x][2]   //paytypeName
SALESPAY_ARRAY[n][11][x][3]   //paytypePoso

 */


$(document).ready(function(){
	
	var SALESPAY_currHumanDate = getCurrentLocalHumanDate();
	$('#SALESPAY_DateAsked').val(SALESPAY_currHumanDate);
	
	
	$('#SALESPAY_BtnRefresh').unbind("click").click(function(event) {
		  SALESPAY_ARRAY_getJSON();
		});

	$('#SALESPAY_BtnEdit').unbind("click").click(function(event) {
				SALESPAY_BtnEdit();
		});
	
	/*
	$('#SALESPAY_BtnPrint').unbind("click").click(function(event) {
		//Print
	});
	
	*/
	
	
	
	
	$('#SALESPAY_PUP_BtnPayCash').unbind("click").click(function(event) {
		SALESPAY_PAYTYPES_BtnCash();
	});
	$('#SALESPAY_PUP_BtnPayCard').unbind("click").click(function(event) {
		SALESPAY_PAYTYPES_BtnCard();
	});
	$('#SALESPAY_PUP_BtnPayCredit').unbind("click").click(function(event) {
		SALESPAY_PAYTYPES_BtnCredit();
	});
	
	
	
	$('#SALESPAY_PUP_PayTypesTopCloseID').unbind("click").click(function(event) {
		$('#SALESPAY_PopUpWindow').hide();
		});	
	
	
	$('#SALESPAY_PUP_PayTypesCancelBtn').unbind("click").click(function(event) {
		$('#SALESPAY_PopUpWindow').hide();
		});	
	
	
	
	
	$('#SALESPAY_PUP_PayTypesOkBtn').dblclick(false);
	$('#SALESPAY_PUP_PayTypesOkBtn').unbind("click").click(function(event) {
		SALESPAY_ARRAY_OKBtn();
		$('#SALESPAY_PopUpWindow').hide();
		});	
	
	$("#SALESPAY_DateAsked").datepicker({showButtonPanel: true, changeMonth: true, changeYear: true,dateFormat: DatePicker_DateFormat});

	
});




function SALESPAY_Init(){
	
	  $.when(SALESPAY_POSTS_ARRAY_getJSON()).done(function(){
		  $.when(SALESPAY_PAYTYPES_ARRAY_getJSON()).done(function(){
			  SALESPAY_ARRAY_getJSON();
		   });  
	   });  
	 
}


/*
 *   //                 0        1      2         3       4            5                                                                                         6     7           8
    //                  9
    $sql10 = "SELECT t1.id, t2.id, t2.`name`, t1.dttm,t3.`name`, '' AS sxetika,(SELECT IFNULL(SUM(ammount),'0') FROM paymentlines WHERE fk_payments=t1.id) AS total , t1.ol_ids , t1.fk_waiters, 
                t2.fk_customers AS accCustId 
                FROM payments t1 LEFT JOIN accounts t2 on t1.fk_accounts=t2.id LEFT JOIN `tables` t3 ON t2.fk_tables=t3.id  
                WHERE t1.dttm>='$TodayBeginDttm' AND t3.fk_posts LIKE '$postFilter'  ORDER BY t1.dttm;";
    
 */




function SALESPAY_ARRAY_getJSON(){
	
	var myPostArr=[];	
	myPostArr[0] = '-1';
	myPostArr[1] = $('#SALESPAY_posts').val();
	myPostArr[2] =    convertHumanToMySqlDate( $('#SALESPAY_DateAsked').val() );
	
	
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"110_00",jDataArr:myPostArr},
        success:function(data){
        	SALESPAY_ARRAY =[];
        
        		SALESPAY_ARRAY = data;
        		SALESPAY_ARRAY_BuildGrid();
        	        	
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });
}






function SALESPAY_ARRAY_BuildGrid(){
	var Div4Html = '';
	$('#SALESPAY_Content').html(Div4Html)	
	
	var currArrayLenght = SALESPAY_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {
		Div4Html += '<div class="DeliveryAcc" id="SALESPAY_Acc_'+n+'" onClick="SALESPAY_SetSelectedGridPos('+n+');"  style="height:130px;" >';  
		
		Div4Html += '<div class="DeliveryAccName">Acc: '+ SALESPAY_ARRAY[n][2]+'</div>';
		Div4Html += '<div class="DeliveryAccAdress">'+ SALESPAY_ARRAY[n][3]+'</div>';
		Div4Html += '<div class="DeliveryAccArea">'+ SALESPAY_ARRAY[n][5]+'</div>';
		
		
		Div4Html += '<div class="DeliveryAccOLinesBox">';
		
		var currArrSize =  SALESPAY_ARRAY[n][11].length;
		for (var x=0; x< currArrSize; x++) {
			Div4Html += '<div class="DeliveryAccOLinesBoxLine">';
			Div4Html += '<div class="DeliveryAccOLinesItem" style="left:2px; width:100px;">'+ SALESPAY_ARRAY[n][11][x][2]+'</div>';
			Div4Html += '<div class="DeliveryAccOLinesItem" style="left:105px; right:5px;">'+ SALESPAY_ARRAY[n][11][x][3]+'</div>';
			Div4Html += '</div>';

		}//end for ord
		
		Div4Html += '</div>';
		
		
		Div4Html += '<div class="DeliveryAccTotalTitle">Αξία:</div>';
		Div4Html += '<div class="DeliveryAccTotal">'+ (parseFloat(SALESPAY_ARRAY[n][6])).toFixed(2).toString()+'</div>';
		Div4Html += '</div>';
		//alert(Div4Html);
		//$("#SALESPAY_Content").append(Div4Html);
	}
	

	$('#SALESPAY_Content').html(Div4Html)	
	
	
	if(currArrayLenght>0){SALESPAY_ARRAY_POS =0;}	
}



function SALESPAY_SetSelectedGridPos(inVal){
	//alert('Yo! '+inVal);
	inValint = parseInt(inVal);
	inValStr = inVal.toString();
	SALESPAY_ARRAY_POS = inValint;
	
	var JQcurrSelTblDivId = '#SALESPAY_Acc_'+inValStr;
	$('#SALESPAY_Content .DeliveryAcc').removeClass("DeliveryAccSelected");
	$(JQcurrSelTblDivId).addClass('DeliveryAccSelected');	
}






function SALESPAY_POSTS_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"930_10",jDataArr:{}},
        success:function(data){
        SALESPAY_POSTS_ARRAY =[];
        SALESPAY_POSTS_ARRAY = data;
        SALESPAY_POSTS_ARRAY_BuildSELECT('-1');
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}



function SALESPAY_POSTS_ARRAY_BuildSELECT(inVal){
	var myHtml = '<SELECT id="SALESPAY_posts">';
	myHtml +='<option value="%">All </option>';
	for (var i=0; i< SALESPAY_POSTS_ARRAY.length; i++){
		var myLineHtml ='<option value="'+SALESPAY_POSTS_ARRAY[i][0]+'">'+SALESPAY_POSTS_ARRAY[i][1]+'</option>';
		if(SALESPAY_POSTS_ARRAY[i][0] == inVal){
			myLineHtml ='<option value="'+SALESPAY_POSTS_ARRAY[i][0]+'" SELECTED>'+SALESPAY_POSTS_ARRAY[i][1]+'</option>';
		}
		myHtml+=myLineHtml;
	}
	myHtml+='</SELECT>';
	document.getElementById('SALESPAY_postsBox').innerHTML = myHtml;	
	//$( "#SALESPAY_PUP_posts" ).selectmenu();

}






//**************************************************************************************************


//  $sql10="SELECT id,`name`,cashcardcredit,'0' FROM paytypes WHERE isactive=1 ORDER BY id;";


function SALESPAY_PAYTYPES_ARRAY_getJSON(){
	return  $.ajax({
        type:'POST',
        url:'jresponder.php',
        dataType: "json",
        data:{param:"004_10",jDataArr:{}},
        success:function(data){
        SALESPAY_PAYTYPES_ARRAY =[];
        SALESPAY_PAYTYPES_ARRAY = data;
        SALESPAY_PAYTYPES_ARRAY_POS = 0; 
        
        SALESPAY_PAYTYPES_ARRAY_BuildGrid();
        },
	    error: function( jqXhr, textStatus, errorThrown ){
	        alert('Ajax Data Error!');
	    }
    });

}




function SALESPAY_PAYTYPES_ARRAY_BuildGrid(){
	var DivHtml = '';
	$('#SALESPAY_PopUpWindowContents').html(DivHtml);
	
		
	DivHtml = '';
	var currArrayLenght = SALESPAY_PAYTYPES_ARRAY.length;
	
	for (var n=0; n< currArrayLenght; n++) {
		DivHtml += '<div class="PopUpWindowFormLine">';
		DivHtml += '<div class="PopUpWindowFormLineTitle">'+SALESPAY_PAYTYPES_ARRAY[n][1]+'</div>';
		DivHtml += '<div class="PopUpWindowFormLineInputBorder"><input type="text" class="SALESPAY_PAYTYPES_input" id="SALESPAY_PAYTYPES_input'+n+'" value="0.00" style="text-align:center;"/></div>';
		DivHtml += '</div>';
	}	
	
	
	
	$('#SALESPAY_PopUpWindowContents').html(DivHtml);
	
	$('.SALESPAY_PAYTYPES_input').unbind("keyboard").keyboard({ layout : 'num' });
	$('#SALESPAY_PAYTYPES_inputGOT').unbind("keyboard").keyboard({ layout : 'num' });
	

	for (var n=0; n< currArrayLenght; n++) {
		if(SALESPAY_PAYTYPES_ARRAY[n][2]=='1' && SALESPAY_PAYTYPES_CashDiv==''){SALESPAY_PAYTYPES_CashDiv = '#SALESPAY_PAYTYPES_input'+n;}
		if(SALESPAY_PAYTYPES_ARRAY[n][2]=='2' && SALESPAY_PAYTYPES_CardDiv==''){SALESPAY_PAYTYPES_CardDiv = '#SALESPAY_PAYTYPES_input'+n;}
		if(SALESPAY_PAYTYPES_ARRAY[n][2]=='3' && SALESPAY_PAYTYPES_CreditDiv==''){SALESPAY_PAYTYPES_CreditDiv = '#SALESPAY_PAYTYPES_input'+n;}
	}
	
	
	SALESPAY_takecareOfNumericFields();
	

}



function SALESPAY_BtnEdit(){
	$('#SALESPAY_PopUpWindowContents .SALESPAY_PAYTYPES_input').val('0.00');
	
	var currArrayLenght = (SALESPAY_ARRAY[SALESPAY_ARRAY_POS][11]).length;
	for (var n=0; n< currArrayLenght; n++) {
		var CurrJQ = '#SALESPAY_PAYTYPES_input'+n;
		$(CurrJQ).val(SALESPAY_ARRAY[SALESPAY_ARRAY_POS][11][n][3]);
	}

	$(SALESPAY_PopUpWindow).show();	
}



/*
 *   //                 0        1      2         3       4            5                                                                                         6     7           8
    //                  9
    $sql10 = "SELECT t1.id, t2.id, t2.`name`, t1.dttm,t3.`name`, '' AS sxetika,(SELECT IFNULL(SUM(ammount),'0') FROM paymentlines WHERE fk_payments=t1.id) AS total , t1.ol_ids , t1.fk_waiters, 
                t2.fk_customers AS accCustId 
                FROM payments t1 LEFT JOIN accounts t2 on t1.fk_accounts=t2.id LEFT JOIN `tables` t3 ON t2.fk_tables=t3.id  
                WHERE t1.dttm>='$TodayBeginDttm' AND t3.fk_posts LIKE '$postFilter'  ORDER BY t1.dttm;";
    
 */



function SALESPAY_ARRAY_OKBtn(){
	
	var okToGo=1;
	var currtypedNumbers = 0;
	var currArrayLenght = SALESPAY_PAYTYPES_ARRAY.length;
	
	for (var n=0; n< currArrayLenght; n++) {
		var currJQ = '#SALESPAY_PAYTYPES_input'+n;
		currtypedNumbers = currtypedNumbers +  parseFloat($(currJQ).val());
	}
	//alert('currtypedNumbers:'+currtypedNumbers+'    SALESPAY_ARRAY:'+ parseFloat(SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6]));
	
	if(parseFloat(currtypedNumbers) != parseFloat(SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6])) {okToGo=0;  alert('Check Pay Values!!! ');}
	
	
	if(okToGo==1){
			var myPostArr= [];
			myPostArr[0] = '-2';
			myPostArr[1] = SALESPAY_ARRAY[SALESPAY_ARRAY_POS][1];   //accId
			myPostArr[2] = SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6];   //Total
			myPostArr[3] =[];                                         //Lines Arr
			var currArrayLenght = SALESPAY_PAYTYPES_ARRAY.length;
			for (var n=0; n< currArrayLenght; n++) {
				myPostArr[3][n]=[];
				myPostArr[3][n][0] = SALESPAY_PAYTYPES_ARRAY[n][0];
				myPostArr[3][n][1] = SALESPAY_PAYTYPES_ARRAY[n][1];
				myPostArr[3][n][2] = SALESPAY_PAYTYPES_ARRAY[n][2];
				var currJQ = '#SALESPAY_PAYTYPES_input'+n;
				currtypedNumbers = parseFloat($(currJQ).val());
				myPostArr[3][n][3] = currtypedNumbers;
			}
			myPostArr[4] = [];
			myPostArr[4] =SALESPAY_ARRAY[SALESPAY_ARRAY_POS]  ;
			myPostArr[5] = USER_ID;
			
			
			
			return  $.ajax({
		        type:'POST',
		        url:'jdatain.php',
		        dataType: "json",
		        data:{param:"001_34",jDataArr:myPostArr},
		        success:function(data){
		        	$('#SALESPAY_PopUpWindow').hide();
		        	SALESPAY_Init();
		        // SALESPAY_SRVORDER_ARRAY_BuildGrid();
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
	}//end if ok
}






function SALESPAY_takecareOfNumericFields(){
	
	$(SALESPAY_PAYTYPES_CashDiv).unbind('blur').blur(function(event) {
		var typedCash = validatefixNum(   $(SALESPAY_PAYTYPES_CashDiv).val()  );
		if(typedCash>SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6]){typedCash=SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6];  $(SALESPAY_PAYTYPES_CashDiv).val(SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6]); }
		typedCash=typedCash.toFixed(2);
		var newCardValue = SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6]-typedCash;
		newCardValue = newCardValue.toFixed(2);
		
		var currArrayLenght = SALESPAY_PAYTYPES_ARRAY.length;
		for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#SALESPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
		
		$(SALESPAY_PAYTYPES_CashDiv).val(typedCash);
		$(SALESPAY_PAYTYPES_CardDiv).val(newCardValue);
	   //	$('#SALESPAY_PAYTYPES_inputGOT').val(typedCash);
		//$('#SALESPAY_PAYTYPES_inputRESTA').val('0.00');
	});
	
	$(SALESPAY_PAYTYPES_CardDiv).unbind('blur').blur(function(event) {
		var typedCard = validatefixNum(   $(SALESPAY_PAYTYPES_CardDiv).val()  );
		if(typedCard>SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6]){typedCard=SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6];  $(SALESPAY_PAYTYPES_CardDiv).val(SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6]); }
		typedCard=typedCard.toFixed(2);
		var newCashValue = SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6]-typedCard;
		newCashValue = newCashValue.toFixed(2);
		var currArrayLenght = SALESPAY_PAYTYPES_ARRAY.length;
		for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#SALESPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
		
		$(SALESPAY_PAYTYPES_CashDiv).val(newCashValue);
		$(SALESPAY_PAYTYPES_CardDiv).val(typedCard);
		//$('#SALESPAY_PAYTYPES_inputGOT').val(newCashValue);
		//$('#SALESPAY_PAYTYPES_inputRESTA').val('0.00');
	});

	
	$(SALESPAY_PAYTYPES_CreditDiv).unbind('blur').blur(function(event) {
		var typedCredit = validatefixNum(   $(SALESPAY_PAYTYPES_CreditDiv).val()  );
		if(typedCredit>SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6]){typedCredit=SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6];  $(SALESPAY_PAYTYPES_CreditDiv).val(SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6]); }
		typedCredit=typedCredit.toFixed(2);
		var newCashValue = SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6]-typedCredit;
		newCashValue = newCashValue.toFixed(2);
		var currArrayLenght = SALESPAY_PAYTYPES_ARRAY.length;
		for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#SALESPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
		$(SALESPAY_PAYTYPES_CreditDiv).val(typedCredit);
		$('#SALESPAY_PAYTYPES_inputGOT').val(newCashValue);
		$('#SALESPAY_PAYTYPES_inputRESTA').val('0.00');
	});
	
	/*
	$('#SALESPAY_PAYTYPES_inputGOT').unbind('blur').blur(function(event) {
		var typedGOT = validatefixNum(   $('#SALESPAY_PAYTYPES_inputGOT').val()  );
		var typedCash = validatefixNum(   $(SALESPAY_PAYTYPES_CashDiv).val()  );
		if(typedGOT<typedCash){typedGOT=typedCash;  $('#SALESPAY_PAYTYPES_inputGOT').val(typedCash); }
		var newRestaVal = typedGOT - typedCash ;
		newRestaVal = newRestaVal.toFixed(2);
		$('#SALESPAY_PAYTYPES_inputRESTA').val(newRestaVal);
	});
	*/
	
}




function SALESPAY_PAYTYPES_BtnCash(){
	var currArrayLenght = SALESPAY_PAYTYPES_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#SALESPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
	$(SALESPAY_PAYTYPES_CashDiv).val(SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6]);
	//$('#SALESPAY_PAYTYPES_inputGOT').val(SALESPAY_PAYTYPES_ARRAY_PASSED_Total);
	//$('#SALESPAY_PAYTYPES_inputRESTA').val('0.00');
}


function SALESPAY_PAYTYPES_BtnCard(){
	var currArrayLenght = SALESPAY_PAYTYPES_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#SALESPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
	$(SALESPAY_PAYTYPES_CardDiv).val(SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6]);
	//$('#SALESPAY_PAYTYPES_inputGOT').val('0.00');
	//$('#SALESPAY_PAYTYPES_inputRESTA').val('0.00');
}


function SALESPAY_PAYTYPES_BtnCredit(){
	var currArrayLenght = SALESPAY_PAYTYPES_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#SALESPAY_PAYTYPES_input'+n;  $(currJQ).val('0.00');		}
	$(SALESPAY_PAYTYPES_CreditDiv).val(SALESPAY_ARRAY[SALESPAY_ARRAY_POS][6]);
	//$('#SALESPAY_PAYTYPES_inputGOT').val('0.00');
	//$('#SALESPAY_PAYTYPES_inputRESTA').val('0.00');
}









/*
function SALESPAY_PAYTYPESARRAY_OkBtnGoJSON(){
	
	var okToGo=1;
	var currtypedNumbers = 0;
	var currArrayLenght = SALESPAYPAY_PAYTYPES_ARRAY.length;
	for (var n=0; n< currArrayLenght; n++) {
		var currJQ = '#SALESPAYPAY_PAYTYPES_input'+n;
		currtypedNumbers += parseFloat($(currJQ).val());
	}
	
	if(parseFloat(currtypedNumbers) != parseFloat(SALESPAYPAY_ARRAY_currTOTAL)) {okToGo=0;  alert('Check Pay Values!!! '+ currtypedNumbers + '  t:'+SALESPAYPAY_ARRAY_currTOTAL);}
	
	
	if(okToGo==1){
			var myPostArr= [];	
			myPostArr[0] = SALESPAYPAY_ARRAY[0];
			
			myPostArr[1] = [];
			var SALESPAYPAY_ARRAY_OrdersLength = SALESPAYPAY_ARRAY[1].length;
			for(var ord=0; ord<SALESPAYPAY_ARRAY_OrdersLength; ord++){
				myPostArr[1][ord]=[];
				myPostArr[1][ord][0] = SALESPAYPAY_ARRAY[1][ord][0];
				myPostArr[1][ord][1] = SALESPAYPAY_ARRAY[1][ord][1];
				myPostArr[1][ord][2] = SALESPAYPAY_ARRAY[1][ord][2];
				myPostArr[1][ord][3] = SALESPAYPAY_ARRAY[1][ord][3];
				myPostArr[1][ord][4] = SALESPAYPAY_ARRAY[1][ord][4];
				myPostArr[1][ord][5] = SALESPAYPAY_ARRAY[1][ord][5];
				myPostArr[1][ord][6] = SALESPAYPAY_ARRAY[1][ord][6];
				myPostArr[1][ord][7] =[];
		    	var OrdStr= ord.toString();
		    	var SALESPAYPAY_ARRAY_CurrOrderOLsLentgh = SALESPAYPAY_ARRAY[1][ord][7].length;
		    	for(var ol=0; ol<SALESPAYPAY_ARRAY_CurrOrderOLsLentgh; ol++){
		    		var OLStr = ol.toString();
		    		var JQcurrSelTblDivId = '#SALESPAYPAY_DivOrderlines_Line_'+OrdStr+'_'+OLStr;
		    		if(!$(JQcurrSelTblDivId).hasClass('POSDivOrderlinesGridItemDoNOTproceed')){
		    			(myPostArr[1][ord][7]).push(SALESPAYPAY_ARRAY[1][ord][7][ol]);
		        	}//end if 
		
		    	}//end for ol
		    }//end for ord	
			myPostArr[2] = USER_ID;
		
			var currArrayLenght = SALESPAYPAY_PAYTYPES_ARRAY.length;
			for (var n=0; n< currArrayLenght; n++) {	var currJQ = '#SALESPAYPAY_PAYTYPES_input'+n;  SALESPAYPAY_PAYTYPES_ARRAY[n][3]=  $(currJQ).val();		}
			
			myPostArr[3] = SALESPAYPAY_PAYTYPES_ARRAY;
			
			
			return  $.ajax({
		        type:'POST',
		        url:'jdatain.php',
		        dataType: "json",
		        data:{param:"001_30",jDataArr:myPostArr},
		        success:function(data){
		        	
		        // SALESPAYPAY_SRVORDER_ARRAY_BuildGrid();
		        },
			    error: function( jqXhr, textStatus, errorThrown ){
			        alert('Ajax Data Error!');
			    }
		    });
	}//end if ok
}

*/
